<?php
/**
 * Plugin Name: EventSync
 * Plugin URI: https://example.com
 * Description: Venue-first Event Management System for WordPress.
 * Version: 0.2.0-A
 * Author: Your Organisation
 * License: GPL v2 or later
 * Text Domain: eventsync
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ES_VERSION', '0.2.0-A' );
define( 'ES_PLUGIN_FILE', __FILE__ );
define( 'ES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once ES_PLUGIN_DIR . 'includes/class-loader.php';

register_activation_hook( __FILE__, array( 'ES_Loader', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'ES_Loader', 'deactivate' ) );

ES_Loader::run();
