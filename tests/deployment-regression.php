<?php
/**
 * Destructive deployment regression tests, restricted to an explicitly opted-in local site.
 * Run: OTTER_SYNCA_ALLOW_TESTS=1 wp eval-file tests/deployment-regression.php
 * Not included in the distribution ZIP.
 */
if (!defined('WP_CLI') || !WP_CLI || '1' !== getenv('OTTER_SYNCA_ALLOW_TESTS')) {
    exit("Local CLI test opt-in is required.\n");
}
if (!in_array(wp_parse_url(home_url(), PHP_URL_HOST), array('localhost', '127.0.0.1'), true)) {
    WP_CLI::error('These tests only run against a local site.');
}
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
WP_Filesystem();
$qa_filesystem = $GLOBALS['wp_filesystem'];
$qa_results = array();
$qa_suffix = substr(str_replace('-', '', wp_generate_uuid4()), 0, 10);
$qa_slug = 'otter-synca-qa-regression-' . $qa_suffix;
$qa_target = WP_PLUGIN_DIR . '/' . $qa_slug;
$qa_theme_slug = $qa_slug . '-theme';
$qa_theme_target = get_theme_root() . '/' . $qa_theme_slug;
$qa_work = trailingslashit(get_temp_dir()) . $qa_slug;
wp_mkdir_p($qa_work);
$qa_archive = '';
$qa_requests = 0;
$qa_public_authorization_seen = false;
$qa_token = (string) getenv('OTTER_SYNCA_QA_TOKEN');
$qa_filter = function ($preempt, $args, $url) use (&$qa_archive, &$qa_requests, &$qa_public_authorization_seen) {
    if (false === strpos($url, '/repos/otter-qa/fixture/zipball/')) {
        return $preempt;
    }
    $qa_requests++;
    $qa_public_authorization_seen = $qa_public_authorization_seen || !empty($args['headers']['Authorization']);
    copy($qa_archive, $args['filename']);
    return array('response' => array('code' => 200, 'message' => 'OK'), 'headers' => array(), 'body' => '', 'cookies' => array());
};
$qa_check = function ($condition, $name) use (&$qa_results) {
    $qa_results[] = array('test' => $name, 'passed' => (bool) $condition);
    if (!$condition) {
        throw new RuntimeException('Assertion failed: ' . $name);
    }
};
$qa_zip = function ($path, $entries, $symlink = false) {
    $zip = new ZipArchive();
    $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    foreach ($entries as $name => $content) {
        $zip->addFromString($name, $content);
        if ($symlink) {
            $zip->setExternalAttributesName($name, ZipArchive::OPSYS_UNIX, 0120777 << 16);
        }
    }
    $zip->close();
};
$qa_expect_rejection = function ($name, $type = 'plugin', $slug = null) use ($qa_check, $qa_slug) {
    $rejected = false;
    try {
        Otter_Synca_Deployer::deploy('otter-qa/fixture', str_repeat('a', 40), '', $type, $slug ? $slug : $qa_slug);
    } catch (Exception $exception) {
        $rejected = true;
    }
    $qa_check($rejected, $name);
};
class Otter_Synca_QA_Failing_Filesystem extends WP_Filesystem_Direct {
    public function move($source, $destination, $overwrite = false) {
        if (0 === strpos(basename($source), '.otter-synca-stage-')) {
            return false;
        }
        return parent::move($source, $destination, $overwrite);
    }
}
$qa_failure = null;
try {
    $qa_check(!class_exists('Otter_Synca_Webhook'), 'Free does not load the Pro webhook implementation');
    $qa_check(!file_exists(OTTER_SYNCA_PLUGIN_DIR . 'includes/class-otter-synca-webhook.php'), 'Distribution excludes the gated webhook source');
    $qa_secret = 'otter-local-regression-credential';
    $qa_encrypted = Otter_Synca_Deployer::encrypt_secret($qa_secret);
    $qa_check($qa_encrypted !== $qa_secret && Otter_Synca_Deployer::decrypt_secret($qa_encrypted) === $qa_secret, 'Stored credentials encrypt and decrypt correctly');
    $qa_check('' === Otter_Synca_Deployer::decrypt_secret(substr($qa_encrypted, 0, -5) . 'AAAAA'), 'Tampered encrypted credentials are rejected');

    $qa_repository = 'fernandocyfer/otter-synca-qa-fixtures';
    $qa_commit = Otter_Synca_Deployer::resolve_commit($qa_repository, 'main', $qa_token);
    $qa_check(1 === preg_match('/^[a-f0-9]{40}$/', $qa_commit), ('' === $qa_token ? 'Live public branch resolves without a token' : 'Live branch resolves with temporary CI credentials'));
    Otter_Synca_Deployer::deploy($qa_repository, $qa_commit, $qa_token, 'plugin', $qa_slug);
    $qa_check(is_file($qa_target . '/otter-synca-fixture.php'), 'Live GitHub archive installs as a real plugin directory');
    $qa_headers = get_plugin_data($qa_target . '/otter-synca-fixture.php', false, false);
    $qa_check('OtterSynca QA Fixture' === $qa_headers['Name'], 'WordPress recognizes the deployed plugin headers');
    $qa_theme_commit = Otter_Synca_Deployer::resolve_commit($qa_repository, 'theme', $qa_token);
    Otter_Synca_Deployer::deploy($qa_repository, $qa_theme_commit, $qa_token, 'theme', $qa_theme_slug);
    $qa_theme = wp_get_theme($qa_theme_slug);
    $qa_check('OtterSynca QA Theme' === $qa_theme->get('Name'), 'Live theme branch deploys and WordPress recognizes the theme');

    $qa_valid_archive = $qa_work . '/valid.zip';
    $qa_zip($qa_valid_archive, array('fixture-root/fixture.php' => "<?php\n/* Plugin Name: OtterSynca Local Regression */\n", 'fixture-root/marker.txt' => 'new-version'));
    $qa_archive = $qa_valid_archive;
    add_filter('pre_http_request', $qa_filter, 10, 3);
    file_put_contents($qa_target . '/marker.txt', 'old-version');
    $qa_filesystem->put_contents($qa_target . '/stale.txt', 'stale');
    Otter_Synca_Deployer::deploy('otter-qa/fixture', str_repeat('a', 40), '', 'plugin', $qa_slug);
    $qa_check('new-version' === file_get_contents($qa_target . '/marker.txt') && !file_exists($qa_target . '/stale.txt'), 'Replacement installs new files and removes stale files');
    $qa_check(!$qa_public_authorization_seen, 'Public deployment does not require or send an Authorization header');

    $qa_archive = $qa_work . '/bad-format.zip';
    file_put_contents($qa_archive, 'This is not a ZIP archive.');
    $qa_expect_rejection('Invalid ZIP is rejected');
    $qa_check('new-version' === file_get_contents($qa_target . '/marker.txt'), 'Invalid ZIP preserves the current target');

    $qa_archive = $qa_work . '/traversal.zip';
    $qa_zip($qa_archive, array('fixture-root/../../escape.txt' => 'inert test data'));
    $qa_expect_rejection('ZIP path traversal is rejected before extraction');
    $qa_check('new-version' === file_get_contents($qa_target . '/marker.txt'), 'Traversal archive preserves current files');

    $qa_archive = $qa_work . '/symlink.zip';
    $qa_zip($qa_archive, array('fixture-root/link' => '/tmp/inert-test'), true);
    $qa_expect_rejection('Symbolic links inside archives are rejected');

    $qa_archive = $qa_work . '/too-many.zip';
    $zip = new ZipArchive(); $zip->open($qa_archive, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    for ($i = 0; $i <= Otter_Synca_Deployer::MAX_ARCHIVE_FILES; $i++) { $zip->addFromString('fixture-root/' . $i . '.txt', ''); }
    $zip->close();
    $qa_expect_rejection('Archive file-count limit is enforced');

    $qa_archive = $qa_work . '/not-plugin.zip';
    $qa_zip($qa_archive, array('fixture-root/readme.txt' => 'No installable package here.'));
    $qa_expect_rejection('Repositories without a plugin header are rejected');
    $qa_check('new-version' === file_get_contents($qa_target . '/marker.txt'), 'Invalid package preserves the installed version');

    $qa_archive = $qa_valid_archive;
    $qa_expect_rejection('Plugin archive cannot be deployed as a theme', 'theme', $qa_theme_slug);
    $qa_check(is_file($qa_theme_target . '/style.css'), 'Wrong package type preserves the current theme');
    $qa_expect_rejection('Destination path traversal is rejected', 'plugin', '../escape');
    $qa_plugin_hash = hash_file('sha256', OTTER_SYNCA_PLUGIN_DIR . 'otter-synca.php');
    $qa_expect_rejection('Self-overwrite is rejected', 'plugin', basename(untrailingslashit(OTTER_SYNCA_PLUGIN_DIR)));
    $qa_check($qa_plugin_hash === hash_file('sha256', OTTER_SYNCA_PLUGIN_DIR . 'otter-synca.php'), 'Self-overwrite leaves OtterSynca unchanged');

    add_option(Otter_Synca_Deployer::LOCK_OPTION, time(), '', false);
    $qa_before = $qa_requests;
    $qa_expect_rejection('A concurrent deployment lock blocks a new deploy');
    $qa_check($qa_requests === $qa_before && (bool) get_option(Otter_Synca_Deployer::LOCK_OPTION), 'Concurrent rejection makes no download and preserves the existing lock');
    delete_option(Otter_Synca_Deployer::LOCK_OPTION);

    file_put_contents($qa_target . '/marker.txt', 'rollback-version');
    $GLOBALS['wp_filesystem'] = new Otter_Synca_QA_Failing_Filesystem(array());
    $qa_expect_rejection('A failed staged replacement reports an error');
    $GLOBALS['wp_filesystem'] = $qa_filesystem;
    $qa_check('rollback-version' === file_get_contents($qa_target . '/marker.txt'), 'Failed replacement restores the previous directory');
    $qa_check(!get_option(Otter_Synca_Deployer::LOCK_OPTION), 'Failed replacement releases its lock');
    $qa_check(!glob(WP_PLUGIN_DIR . '/.otter-synca-stage-*'), 'No staging directories remain after success and rejection');
} catch (Throwable $exception) {
    $qa_failure = $exception->getMessage();
} finally {
    remove_filter('pre_http_request', $qa_filter, 10);
    $GLOBALS['wp_filesystem'] = $qa_filesystem;
    delete_option(Otter_Synca_Deployer::LOCK_OPTION);
    foreach (array($qa_target, $qa_theme_target, $qa_work) as $qa_path) {
        $qa_filesystem->delete($qa_path, true);
    }
    wp_clean_plugins_cache(false);
    wp_clean_themes_cache(false);
}
echo wp_json_encode(array('wordpress' => get_bloginfo('version'), 'php' => PHP_VERSION, 'plugin' => OTTER_SYNCA_VERSION, 'passed' => count(array_filter($qa_results, function ($row) { return $row['passed']; })), 'total' => count($qa_results), 'tests' => $qa_results, 'failure' => $qa_failure), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
if ($qa_failure) { WP_CLI::error($qa_failure); }
