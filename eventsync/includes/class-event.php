<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ES_Event {

    public static function register() {

        register_post_type(

            'es_event',

            array(

                'labels' => array(

                    'name' => 'Events',

                    'singular_name' => 'Event'

                ),

                'public' => true,

                'show_in_menu' => false,

                'show_in_rest' => true,

                'has_archive' => true,

                'rewrite' => array(

                    'slug' => 'events'

                ),

                'menu_icon' => 'dashicons-calendar-alt',

                'supports' => array(

                    'title',

                    'editor',

                    'thumbnail',

                    'excerpt'

                )

            )

        );

    }

}
