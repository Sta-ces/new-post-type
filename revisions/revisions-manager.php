<?php
namespace StacesBuilder\Inc\Revisions;

use StacesBuilder\Inc\CustomFields\CustomSettings;

if (!defined('ABSPATH')) { exit; }

if ( ! defined('WP_POST_REVISIONS') && get_option('npt_revisions_enabled') ) {
    define( 'WP_POST_REVISIONS', max( 1, (int) get_option('npt_revisions_limit', 15) ) );
}

$revisions_settings = new CustomSettings(
    'npt_revisions',
    __('Automatic Reviews'),
    'writing'
);

$revisions_settings->add_fields([
    [
        'name'     => 'npt_revisions_enabled',
        'title'    => 'Nettoyage automatique',
        'type'     => 'checkbox',
        'label'    => __('Delete excess reviews'),
    ],
    [
        'name'     => 'npt_revisions_limit',
        'title'    => __('Reviews to Keep'),
        'type'     => 'number',
        'default'  => 15,
        'attr'     => [ 'min' => '1' ],
    ],
    [
        'name'     => 'npt_revisions_post_types',
        'title'    => 'Types de contenu concernés',
        'type'     => 'multicheck',
        'options'  => npt_revisions_ui_post_types(),
    ],
]);

function npt_revisions_ui_post_types(): array {
    $excluded = ['attachment', 'navigation_menu', 'wp_block', 'wp_template', 'wp_template_part'];
    $options  = [];
    foreach ( get_post_types(['show_ui' => true], 'objects') as $pt ) {
        if ( in_array($pt->name, $excluded, true) ) continue;
        $options[ $pt->name ] = $pt->labels->name;
    }
    return $options;
}