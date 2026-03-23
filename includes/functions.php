<?php 
if( !function_exists('add_jquery') ){
    function add_jquery() {
       wp_enqueue_script( 'jquery' );
    }
    add_action('init', 'add_jquery');
}

if( !function_exists('add_inmotech_adon_scripts') ){
    function add_inmotech_adon_scripts(){
        
        $cc = '<link rel="stylesheet" href="'.PC_PLUGINLINK.'/css/custom.css?v='.time().'" />
        <script src="'.PC_PLUGINLINK.'/js/custom.js?v='.time().'"></script>';
        echo $cc;

    }
    add_action('wp_footer', 'add_inmotech_adon_scripts');
}


add_action('admin_menu', 'menu_search_map_func');
function menu_search_map_func(){

    add_menu_page(
        __( 'Inmotech Addon Search', 'textdomain' ),
        __( 'Inmotech Addon Search', 'textdomain' ),
        'manage_options',
        'search-map-settings',
        'search_map_page_func',
        false,
        99
    );

}


function search_map_page_func(){

    ?><div class="wrap">
        <h1 class="wp-heading-inline">Inmotech Addon Search</h1><BR><BR>
        
        <p><strong>For using search, use shortcode below:</strong> <BR>
            [sm_search_shortcode]</p>

        <p><strong>For using map, use shortcode below:</strong> <BR>
            [sm_map_shortcode]</p>

    </div><?php

}
