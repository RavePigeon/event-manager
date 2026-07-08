<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Dashboard {

    public static function render() {

        include ES_PLUGIN_DIR . 'admin/views/dashboard.php';

    }

}
