<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Venue
 */

function es_get_venue() {

    return get_option(
        'es_venue',
        array()
    );

}

/**
 * Organisation
 */

function es_get_organisation() {

    return get_option(
        'es_organisation',
        array()
    );

}

/**
 * Defaults
 */

function es_get_defaults() {

    return get_option(
        'es_defaults',
        array()
    );

}

/**
 * Logger
 */

function es_log( $message ) {

    ES_Log::write(
        $message
    );

}
