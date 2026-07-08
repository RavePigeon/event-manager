<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Plugin {

    private static $instance = null;

    public static function instance() {

        if ( self::$instance === null ) {

            self::$instance = new self();

        }

        return self::$instance;

    }

    private function __construct() {

        add_action(
            'plugins_loaded',
            array(
                $this,
                'init'
            )
        );

    }

    public function init() {

        ES_Log::write( 'EventSync Initialised' );

        require_once ES_PLUGIN_DIR . 'includes/class-event.php';

        ES_Event::register();

    }

}
