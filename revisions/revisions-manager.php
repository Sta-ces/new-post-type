<?php
namespace StacesBuilder\Inc\Revisions;

use StacesBuilder\Inc\CustomFields\CustomSettings;

if (!defined('ABSPATH')) { exit; }

define('NPT_REVISIONS_HOOK', 'npt_revisions_cleanup');
define('NPT_REVISIONS_ENABLED', 'npt_revisions_enabled');
define('NPT_REVISIONS_LIMIT', 'npt_revisions_limit');
define('NPT_REVISIONS_POST_TYPES', 'npt_revisions_post_types');

if ( ! defined('WP_POST_REVISIONS') && get_option(NPT_REVISIONS_ENABLED) ) {
    define( 'WP_POST_REVISIONS', max( 1, (int) get_option(NPT_REVISIONS_LIMIT, 15) ) );
}

add_action('init', function(){
    if ( ! class_exists('ActionScheduler_Versions') ) {
        require_once get_plugin_dir() . 'librairies/action-scheduler/action-scheduler.php';
    }
    if ( ! get_option(NPT_REVISIONS_ENABLED) ) return;
    if ( ! as_has_scheduled_action(NPT_REVISIONS_HOOK) ) {
        as_schedule_recurring_action( strtotime('tomorrow', current_time('timestamp')), DAY_IN_SECONDS, NPT_REVISIONS_HOOK );
    }
});

add_action('npt_revisions_cleanup', __NAMESPACE__ . '\run_cleanup');

add_action('init', function(){
    $revisions_settings = new CustomSettings(
        'npt_revisions',
        __('Automatic Versions Remover'),
        'writing'
    );
    
    $revisions_settings->add_fields([
        [
            'name'     => NPT_REVISIONS_ENABLED,
            'title'    => __('Automatic clean'),
            'type'     => 'checkbox',
            'label'    => __('Delete excess versions'),
            'container_style' => "flex-direction: row-reverse; justify-content: start; align-items: center; gap: 5px; margin: 0;"
        ],
        [
            'name'     => NPT_REVISIONS_LIMIT,
            'title'    => __('Versions to Keep'),
            'type'     => 'number',
            'default'  => 20,
            'attr'     => [ 'min' => '1' ],
            'container_style' => "max-width: 150px; margin: 0;"
        ],
        [
            'name'     => NPT_REVISIONS_POST_TYPES,
            'title'    => __('Types of Content Covered'),
            'type'     => 'multicheck',
            'options'  => npt_revisions_ui_post_types(),
            'adddefaultoption' => false,
            'container_style' => "margin: 0;"
        ],
    ]);
}, 100);

add_filter('sanitize_option_'.NPT_REVISIONS_LIMIT, fn($v) => max(1, (int) $v));
add_filter('sanitize_option_'.NPT_REVISIONS_POST_TYPES, fn($v) => array_map('sanitize_key', (array) $v));

function npt_revisions_ui_post_types(): array {
    $excluded = ['attachment', 'navigation_menu', 'wp_block', 'wp_template', 'wp_template_part'];
    $options  = [];
    foreach ( get_post_types(['public' => true, 'show_ui' => true], 'objects') as $pt ) {
        if ( in_array($pt->name, $excluded, true) ) continue;
        $options[ $pt->name ] = $pt->labels->name;
    }
    return $options;
}

function run_cleanup(): void {
    $post_types = (array) get_option(NPT_REVISIONS_POST_TYPES, []);
    $limit      = max(1, (int) get_option(NPT_REVISIONS_LIMIT, 15));

    foreach ( $post_types as $pt ) {
        $posts = get_posts([ 'post_type' => $pt, 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => -1 ]);
        foreach ( $posts as $post_id ) {
            $revisions = wp_get_post_revisions( $post_id, [ 'check_enabled' => false ] );
            foreach ( array_slice( $revisions, $limit ) as $revision ) {
                wp_delete_post_revision( $revision->ID );
            }
        }
    }
}