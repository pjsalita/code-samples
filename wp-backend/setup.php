<?php

/**
 * Theme setup.
 */

namespace App;

use function Roots\bundle;

/**
 * Register the theme assets.
 *
 * @return void
 */
add_action('wp_enqueue_scripts', function () {
    bundle('app')->enqueue();
    wp_enqueue_style("swiper-css", "//cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css");
    wp_enqueue_script("swiper-js", "//cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js");
}, 100);

/**
 * Register the theme assets with the block editor.
 *
 * @return void
 */
add_action('enqueue_block_editor_assets', function () {
    bundle('editor')->enqueue();
}, 100);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Enable features from the Soil plugin if activated.
     *
     * @link https://roots.io/plugins/soil/
     */
    add_theme_support('soil', [
        'clean-up',
        'nav-walker',
        'nice-search',
        'relative-urls',
    ]);

    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'main_menu' => 'Main Menu',
        'footer_menu' => 'Footer Menu',
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embed support.
     *
     * @link https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/themes/advanced-topics/customizer-api/#theme-support-in-sidebars
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Sidebar', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});

/**
 * Register custom post types.
 *
 * @return void
 */
register_post_type('careers', [
    'labels' => [
        'name' => __('Careers'),
        'singular_name' => __('Career')
    ],
    'public' => true,
    'has_archive' => false,
    'rewrite' => ['slug' => 'careers'],
    'show_in_rest' => true,
    'capability_type' => 'post',
    'supports' => ['title', 'editor', 'page-attributes'],
]);

register_post_type('solutions', [
    'labels' => [
        'name' => __('Solutions'),
        'singular_name' => __('Solution')
    ],
    'public' => true,
    'has_archive' => true,
    'rewrite' => ['slug' => 'solutions'],
    'show_in_rest' => true,
    'hierarchical' => true,
    'capability_type' => 'post',
    'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
]);

register_post_type('technology', [
    'labels' => [
        'name' => __('Technology'),
        'singular_name' => __('Technology')
    ],
    'public' => true,
    'has_archive' => true,
    'rewrite' => ['slug' => 'technology'],
    'show_in_rest' => true,
    'hierarchical' => true,
    'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
]);

// register_post_type('products_services', [
//     'labels' => [
//         'name' => __('Products & Services'),
//         'singular_name' => __('Product/Service')
//     ],
//     'public' => true,
//     'has_archive' => true,
//     'rewrite' => ['slug' => 'products-services'],
//     'show_in_rest' => true,
//     'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
// ]);

// register_taxonomy(
//     'products_services_tag',
//     ['products_services'],
//     [
//         'hierarchical' => false,
//         'labels' => [
//             'name' => _x('Products & Services Tags', 'taxonomy general name'),
//             'singular_name' => _x('Tag', 'taxonomy singular name'),
//             'search_items' =>  __('Search Tags'),
//             'all_items' => __('All Tags'),
//             'edit_item' => __('Edit Tag'),
//             'update_item' => __('Update Tag'),
//             'add_new_item' => __('Add New Tag'),
//             'new_item_name' => __('New Tag Name'),
//             'menu_name' => __('Tags'),
//         ],
//         'show_ui' => true,
//         'query_var' => true,
//         'rewrite' => ['slug' => 'products_services_tag', 'with_front' => true],
//     ]
// );
