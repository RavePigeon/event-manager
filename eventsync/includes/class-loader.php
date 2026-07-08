<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Loader {

    public static function run() {

        require_once ES_PLUGIN_DIR . 'includes/class-install.php';
        require_once ES_PLUGIN_DIR . 'includes/class-logger.php';
        require_once ES_PLUGIN_DIR . 'includes/helpers.php';
        require_once ES_PLUGIN_DIR . 'includes/class-settings-manager.php';

        require_once ES_PLUGIN_DIR . 'admin/class-dashboard.php';
        require_once ES_PLUGIN_DIR . 'admin/class-settings.php';
        require_once ES_PLUGIN_DIR . 'admin/class-venue.php';
        require_once ES_PLUGIN_DIR . 'admin/class-organisation.php';
        require_once ES_PLUGIN_DIR . 'admin/class-admin.php';

        require_once ES_PLUGIN_DIR . 'includes/class-plugin.php';

        ES_Plugin::instance();

        new ES_Admin();

    }

    public static function activate() {

        ES_Install::activate();

        flush_rewrite_rules();

    }

    public static function deactivate() {

        flush_rewrite_rules();

    }

}
