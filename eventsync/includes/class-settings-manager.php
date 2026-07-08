<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Settings_Manager {

    public static function init() {

        add_action(
            'admin_init',
            array(
                __CLASS__,
                'register'
            )
        );

    }

    public static function register() {

        /*
         * Venue
         */

        register_setting(
            'es_venue_group',
            'es_venue',
            array(
                'sanitize_callback' => array(
                    __CLASS__,
                    'sanitize_venue'
                )
            )
        );

        /*
         * Organisation
         */

        register_setting(
            'es_organisation_group',
            'es_organisation',
            array(
                'sanitize_callback' => array(
                    __CLASS__,
                    'sanitize_organisation'
                )
            )
        );

        /*
         * Defaults
         */

        register_setting(
            'es_defaults_group',
            'es_defaults',
            array(
                'sanitize_callback' => array(
                    __CLASS__,
                    'sanitize_defaults'
                )
            )
        );

    }

    /**
     * Venue
     */

    public static function sanitize_venue( $input ) {

        return array(

            'name'       => sanitize_text_field( $input['name'] ?? '' ),

            'address1'   => sanitize_text_field( $input['address1'] ?? '' ),

            'address2'   => sanitize_text_field( $input['address2'] ?? '' ),

            'town'       => sanitize_text_field( $input['town'] ?? '' ),

            'county'     => sanitize_text_field( $input['county'] ?? '' ),

            'postcode'   => sanitize_text_field( $input['postcode'] ?? '' ),

            'country'    => sanitize_text_field( $input['country'] ?? '' ),

            'lat'        => sanitize_text_field( $input['lat'] ?? '' ),

            'lng'        => sanitize_text_field( $input['lng'] ?? '' ),

            'w3w'        => sanitize_text_field( $input['w3w'] ?? '' ),

            'maps_url'   => esc_url_raw( $input['maps_url'] ?? '' ),

            'telephone'  => sanitize_text_field( $input['telephone'] ?? '' ),

            'email'      => sanitize_email( $input['email'] ?? '' ),

            'website'    => esc_url_raw( $input['website'] ?? '' ),

            'parking'    => sanitize_textarea_field( $input['parking'] ?? '' ),

            'accessible' => sanitize_textarea_field( $input['accessible'] ?? '' )

        );

    }

    /**
     * Organisation
     */

    public static function sanitize_organisation( $input ) {

        return array(

            'name' => sanitize_text_field(
                $input['name'] ?? ''
            ),

            'charity' => sanitize_text_field(
                $input['charity'] ?? ''
            ),

            'company' => sanitize_text_field(
                $input['company'] ?? ''
            ),

            'facebook' => esc_url_raw(
                $input['facebook'] ?? ''
            ),

            'instagram' => esc_url_raw(
                $input['instagram'] ?? ''
            ),

            'youtube' => esc_url_raw(
                $input['youtube'] ?? ''
            ),

            'contact_email' => sanitize_email(
                $input['contact_email'] ?? ''
            ),

            'contact_phone' => sanitize_text_field(
                $input['contact_phone'] ?? ''
            )

        );

    }

    /**
     * Defaults
     */

    public static function sanitize_defaults( $input ) {

        return array(

            'ticket_provider' => sanitize_text_field(
                $input['ticket_provider'] ?? 'skiddle'
            ),

            'default_category' => sanitize_text_field(
                $input['default_category'] ?? ''
            ),

            'default_ticket_type' => sanitize_text_field(
                $input['default_ticket_type'] ?? 'free'
            ),

            'default_duration' => absint(
                $input['default_duration'] ?? 3
            ),

            'timezone' => sanitize_text_field(
                $input['timezone'] ?? 'Europe/London'
            )

        );

    }

}

ES_Settings_Manager::init();
