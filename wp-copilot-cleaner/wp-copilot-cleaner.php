<?php
/**
 * Plugin Name: WP Copilot Cleaner
 * Description: Escanea wp-content, propone limpieza y pone en cuarentena (MVP).
 * Version: 0.1.0
 * Author: Calafate
 * Requires PHP: 8.1
 * Requires at least: 6.0
 */
if (!defined('ABSPATH')) { exit; }

define('WPCC_VERSION', '0.1.0');
define('WPCC_PATH', plugin_dir_path(__FILE__));
define('WPCC_URL', plugin_dir_url(__FILE__));

add_action('admin_menu', function () {
    if (!current_user_can('manage_options')) { return; }
    add_management_page(
        'Copilot Cleaner',
        'Copilot Cleaner',
        'manage_options',
        'wpcc-admin',
        'wpcc_render_admin'
    );
});

function wpcc_render_admin() {
    if (!current_user_can('manage_options')) { return; }
    echo '<div class="wrap"><h1>Copilot Cleaner</h1><p>MVP listo para empaquetar.</p></div>';
}
