<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Admin {

    public function __construct() {

        add_action(
            'admin_menu',
            array( $this, 'register_menu' )
        );

    }

    public function register_menu() {

        add_menu_page(
            __('EventSync','eventsync'),
            __('EventSync','eventsync'),
            'manage_options',
            'eventsync',
            array( 'ES_Dashboard', 'render' ),
            'dashicons-calendar-alt',
            25
        );

        add_submenu_page(
            'eventsync',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'eventsync',
            array( 'ES_Dashboard', 'render' )
        );

        add_submenu_page(
            'eventsync',
            'Events',
            'Events',
            'edit_posts',
            'edit.php?post_type=es_event'
        );

        add_submenu_page(
            'eventsync',
            'Venue',
            'Venue',
            'manage_options',
            'eventsync-venue',
            array( 'ES_Venue_Admin', 'render' )
        );

        add_submenu_page(
            'eventsync',
            'Organisation',
            'Organisation',
            'manage_options',
            'eventsync-organisation',
            array( 'ES_Organisation_Admin', 'render' )
        );

        add_submenu_page(
            'eventsync',
            'Settings',
            'Settings',
            'manage_options',
            'eventsync-settings',
            array( 'ES_Settings_Admin', 'render' )
        );

    }

}
