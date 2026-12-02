<?php
/**
 * Plugin Name: NewPostType
 * Plugin URI: https://atelier.staces.be/
 * Description: Dev tools to create easily a new post type with custom fields
 * Version: 3.4.0
 * Author: Cedric Staces
 * Author URI: https://staces.be/
 * Text Domain: staces-builder-theme
 */

if (!defined('ABSPATH')) { exit; }

use StacesBuilder\Inc\NPT\NewPostType;

// Plugin activation
register_activation_hook(__FILE__, function(){
    update_option('stacesbuilder_npt_activated', true);
});
// Deactivating the plugin
register_deactivation_hook(__FILE__, function(){
    if ( function_exists('as_unschedule_all_actions') ) {
        as_unschedule_all_actions( NPT_REVISIONS_HOOK );
    }
    delete_option('stacesbuilder_npt_activated');
});

require_once(__DIR__.'/custom-fields/custom-fields-manager.php');
require_once(__DIR__.'/new-post-type/cpt-registry.php');
require_once(__DIR__.'/new-post-type/setups.php');
require_once(__DIR__.'/revisions/revisions-manager.php');
require_once(__DIR__.'/new-post-type/npt.php');

add_action('after_setup_theme', function(){
    if(has_action('npt-setup')) do_action('npt-setup');
});
add_action('init', function(){
    if(has_action('cfm-setup')) do_action('cfm-setup');
}, 1000);


add_action('npt-setup', function(){
    /*$npt_test = new NewPostType("test_postype", "Test");
    $npt_test->run([[
        "name" => "multichecker",
        "label" => "Multi Checkers",
        "type" => "multicheck",
        "options" => [ "hello" => "Hello", "bonjour" => "Bonjour", "hola" => "Hola" ]
    ]]);*/
});