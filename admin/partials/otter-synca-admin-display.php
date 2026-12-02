<?php
/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://github.com/fernandocyfer/otter-synca
 * @since      1.0.1
 *
 * @package    Otter_Synca
 * @subpackage Otter_Synca/admin/partials
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Get current tab - Use filter_input() instead of direct $_GET access (WordPress recommended practice).
$otter_synca_current_tab = filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_FULL_SPECIAL_CHARS ) ?: 'settings';
?>

<div class="wrap otter-synca-admin">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    <h3>
        <?php esc_html_e('Deploys from GitHub to WordPress.', 'otter-synca'); ?>
        <span><i><?php esc_html_e('Just like that.', 'otter-synca'); ?></i></span>
    </h3>

    <nav class="nav-tab-wrapper">
        <a href="?page=otter-synca&tab=settings" class="nav-tab <?php echo $otter_synca_current_tab === 'settings' ? 'nav-tab-active' : ''; ?>">
            <?php esc_html_e('Settings', 'otter-synca'); ?>
        </a>
        <a href="?page=otter-synca&tab=help" class="nav-tab <?php echo $otter_synca_current_tab === 'help' ? 'nav-tab-active' : ''; ?>">
            <?php esc_html_e('Help', 'otter-synca'); ?>
        </a>
        <a href="?page=otter-synca&tab=premium" class="nav-tab <?php echo $otter_synca_current_tab === 'premium' ? 'nav-tab-active' : ''; ?>">
            <?php esc_html_e('Premium', 'otter-synca'); ?>
        </a>
        <a href="?page=otter-synca&tab=coffee" class="nav-tab <?php echo $otter_synca_current_tab === 'coffee' ? 'nav-tab-active' : ''; ?>">
            <?php esc_html_e('Buy Me a Coffee', 'otter-synca'); ?>
        </a>
    </nav>

    <div class="otter-synca-admin-content">
        <div class="otter-synca-admin-main">
                <?php
            switch ($otter_synca_current_tab) {
                case 'settings':
                    include plugin_dir_path(__FILE__) . 'otter-synca-admin-settings.php';
                    break;
                case 'help':
                    include plugin_dir_path(__FILE__) . 'otter-synca-admin-help.php';
                    break;
                case 'premium':
                    include plugin_dir_path(__FILE__) . 'otter-synca-admin-premium.php';
                    break;
                case 'coffee':
                    include plugin_dir_path(__FILE__) . 'otter-synca-admin-coffee.php';
                    break;
                default:
                    include plugin_dir_path(__FILE__) . 'otter-synca-admin-settings.php';
            }
            ?>
        </div>

        <?php if ($otter_synca_current_tab === 'settings'): ?>
        <div class="otter-synca-admin-sidebar">
            <div class="otter-synca-card">
                <div class="otter-synca-card-header">
                    <h2 class="otter-synca-card-title"><?php esc_html_e('Deploy', 'otter-synca'); ?></h2>
                </div>

                <p><?php esc_html_e('Click the button below to deploy the latest version of the repository.', 'otter-synca'); ?></p>

                <button type="button" id="otter-synca-deploy" class="button button-primary">
                    <?php esc_html_e('Deploy Now', 'otter-synca'); ?>
                </button>

                <div id="otter-synca-deploy-status"></div>
            </div>

            <div class="otter-synca-card" id="otter-synca-last-deploy">
                <div class="otter-synca-card-header">
                    <h2 class="otter-synca-card-title"><?php esc_html_e('Last Deploy', 'otter-synca'); ?></h2>
                </div>
                <?php
                $otter_synca_last_deploy = get_option('otter_synca_last_deploy');
                if (!empty($otter_synca_last_deploy['status'])) {
                    $otter_synca_status_class = $otter_synca_last_deploy['status'] === 'success' ? 'otter-synca-status-success' : 'otter-synca-status-error';
                    ?>
                    <div class="otter-synca-status <?php echo esc_attr($otter_synca_status_class); ?>" data-otter-synca-last-status>
                        <?php echo esc_html($otter_synca_last_deploy['status'] === 'success' ? __('Success', 'otter-synca') : __('Error', 'otter-synca')); ?>
                    </div>
                    <p data-otter-synca-last-message><?php echo esc_html($otter_synca_last_deploy['message']); ?></p>
                    
                    <?php if (isset($otter_synca_last_deploy['branch'])): ?>
                        <p class="description">
                            <strong><?php esc_html_e('Branch:', 'otter-synca'); ?></strong> 
                            <?php echo esc_html($otter_synca_last_deploy['branch']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <p class="description" data-otter-synca-last-time>
                        <?php echo esc_html(sprintf(
                            /* translators: %s: date and time */
                            __('At: %s', 'otter-synca'),
                            date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($otter_synca_last_deploy['timestamp']))
                        )); ?>
                    </p>
                <?php } else { ?>
                    <div class="otter-synca-status" data-otter-synca-last-status></div>
                    <p data-otter-synca-last-message><?php esc_html_e('No deploy has been performed yet.', 'otter-synca'); ?></p>
                    <p class="description" data-otter-synca-last-time></p>
                <?php } ?>
                <p class="description" data-otter-synca-last-commit-row <?php if (empty($otter_synca_last_deploy['commit_sha'])) { echo 'hidden'; } ?>>
                    <strong><?php esc_html_e('Commit:', 'otter-synca'); ?></strong><br>
                    <code data-otter-synca-last-commit title="<?php echo esc_attr(isset($otter_synca_last_deploy['commit_sha']) ? $otter_synca_last_deploy['commit_sha'] : ''); ?>"><?php echo esc_html(isset($otter_synca_last_deploy['commit_sha']) ? substr($otter_synca_last_deploy['commit_sha'], 0, 12) : ''); ?></code>
                </p>
            </div>

        </div>
        <?php endif; ?>
    </div>
</div> 