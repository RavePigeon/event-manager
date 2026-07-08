<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Install {

    public static function activate() {

        if ( get_option( 'es_venue' ) === false ) {

            add_option(
                'es_venue',
                array()
            );

        }

        if ( get_option( 'es_organisation' ) === false ) {

            add_option(
                'es_organisation',
                array()
            );

        }

        if ( get_option( 'es_defaults' ) === false ) {

            add_option(
                'es_defaults',
                array()
            );

        }

        update_option(
            'es_version',
            ES_VERSION
        );

    }

}
