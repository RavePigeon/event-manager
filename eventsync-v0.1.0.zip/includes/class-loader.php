<?php
if(!defined('ABSPATH')) exit;
class ES_Loader{
 public static function run(){ require_once ES_PLUGIN_DIR.'includes/class-plugin.php'; ES_Plugin::instance(); }
 public static function activate(){ flush_rewrite_rules(); }
 public static function deactivate(){ flush_rewrite_rules(); }
}
