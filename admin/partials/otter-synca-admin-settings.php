<?php
/**
 * Provide a admin area view for the plugin settings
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

?>

<div class="otter-synca-card">
    <div class="otter-synca-card-header">
        <h2 class="otter-synca-card-title"><?php esc_html_e('Plugin Settings', 'otter-synca'); ?></h2>
    </div>

    <?php settings_errors(); ?>

    <form method="post" action="options.php">
        <?php
        settings_fields('otter_synca_options');
        do_settings_sections('otter_synca_options');
        ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="otter_synca_github_token"><?php esc_html_e('GitHub Token', 'otter-synca'); ?></label>
                </th>
                <td>
                    <input type="password" 
                           id="otter_synca_github_token" 
                           name="otter_synca_github_token" 
                           value="<?php echo esc_attr(get_option('otter_synca_github_token')); ?>" 
                           class="regular-text"
                           autocomplete="off" />
                    <p class="description">
                        <?php esc_html_e('Optional for public repositories. For private repositories, use a fine-grained token with Contents: read-only access to the selected repository.', 'otter-synca'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="otter_synca_repository"><?php esc_html_e('Repository', 'otter-synca'); ?></label>
                </th>
                <td>
                    <input type="text" 
                           id="otter_synca_repository" 
                           name="otter_synca_repository" 
                           value="<?php echo esc_attr(get_option('otter_synca_repository')); ?>" 
                           class="regular-text" 
                           placeholder="username/repository"
                           required />
                    <p class="description">
                        <?php esc_html_e('Repository name in the format username/repository.', 'otter-synca'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="otter_synca_branch"><?php esc_html_e('Branch', 'otter-synca'); ?></label>
                </th>
                <td>
                    <input type="text" 
                           id="otter_synca_branch" 
                           name="otter_synca_branch" 
                           value="<?php echo esc_attr(get_option('otter_synca_branch', 'main')); ?>" 
                           class="regular-text"
                           required />
                    <p class="description">
                        <?php esc_html_e('Repository branch to deploy.', 'otter-synca'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="otter_synca_deploy_type"><?php esc_html_e('Deploy Type', 'otter-synca'); ?></label>
                </th>
                <td>
                    <select id="otter_synca_deploy_type" name="otter_synca_deploy_type">
                        <option value="plugin" <?php selected(get_option('otter_synca_deploy_type'), 'plugin'); ?>>
                            <?php esc_html_e('Plugin', 'otter-synca'); ?>
                        </option>
                        <option value="theme" <?php selected(get_option('otter_synca_deploy_type'), 'theme'); ?>>
                            <?php esc_html_e('Theme', 'otter-synca'); ?>
                        </option>
                    </select>
                    <p class="description">
                        <?php esc_html_e('Type of deployment to perform.', 'otter-synca'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="otter_synca_target_slug"><?php esc_html_e('Target Slug', 'otter-synca'); ?></label>
                </th>
                <td>
                    <input type="text" 
                           id="otter_synca_target_slug" 
                           name="otter_synca_target_slug" 
                           value="<?php echo esc_attr(get_option('otter_synca_target_slug')); ?>" 
                           class="regular-text"
                           pattern="[a-z0-9][a-z0-9_-]{0,99}"
                           required />
                    <p class="description">
                        <?php esc_html_e('Target plugin or theme slug.', 'otter-synca'); ?>
                    </p>
                </td>
            </tr>

        </table>

        <?php submit_button(esc_html__('Save Settings', 'otter-synca')); ?>
    </form>
</div> 