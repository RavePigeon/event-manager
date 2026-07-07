<?php
/**
 * Plugin Name: EventSync
 * Description: EventSync foundation.
 * Version: 0.1.0
 */
if(!defined('ABSPATH')) exit;
define('ES_PLUGIN_DIR', plugin_dir_path(__FILE__));
require_once ES_PLUGIN_DIR.'includes/class-loader.php';
register_activation_hook(__FILE__, ['ES_Loader','activate']);
register_deactivation_hook(__FILE__, ['ES_Loader','deactivate']);
ES_Loader::run();
