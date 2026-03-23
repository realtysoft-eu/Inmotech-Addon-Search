<?php
/**
 * Plugin Name: Inmotech Addon Search
 * Plugin URI: https://innotech.com.es
 * Description: Inmotech addon Search + Map
 * Version: 1.0
 * Author: inmotech
 * Author URI: https://innotech.com.es
 */

// don't load directly
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

//check inmotech main plugin is active.. 
include_once ABSPATH . 'wp-admin/includes/plugin.php';

// check for plugin using plugin name
if ( !is_plugin_active( 'inmotech/wp-inmo-management.php' ) ) {
    echo 'Inmotech main plugin is deactivated, please active that plugin before.';
    exit;
} 

// Make sure we don't expose any info if called directly
if ( !function_exists( 'add_action' ) ) {
    echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
    exit;
}

if( !defined('PC_PLUGINLINK') ){
    $plugin_link = plugin_dir_url(__FILE__);
    define( 'PC_PLUGINLINK', $plugin_link );
}

if( !defined('PC_PLUGINPATH') ){
    define( 'PC_PLUGINPATH', __DIR__ );
}

if( !defined('INMO__PLUGIN_DIR') ){
    define( 'INMO__PLUGIN_DIR', ABSPATH . 'wp-content/plugins/inmotech/' );
}


//include files from parent plugin
require_once(INMO__PLUGIN_DIR . 'inmo-mgt.php');
require_once(INMO__PLUGIN_DIR . 'fetchlocation.php');
require_once(INMO__PLUGIN_DIR . 'fetchtype.php');
require_once(INMO__PLUGIN_DIR . 'fetchfeatures.php');
require_once(INMO__PLUGIN_DIR . 'fetchlabels.php');

//register menus
require  PC_PLUGINPATH . '/includes/functions.php';
require  PC_PLUGINPATH . '/includes/shortcode.php';