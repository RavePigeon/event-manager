<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Log {

    public static function write( $message ) {

        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {

            error_log(
                '[EventSync] ' . print_r(
                    $message,
                    true
                )
            );

        }

    }

}
