<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf('...');
});

/**
 * Add custom class and icon to nav menu items
 */
add_filter('walker_nav_menu_start_el', function ($output, $item, $depth, $args) {
    $nav_class = carbon_get_nav_menu_item_meta($item->ID, 'nav_class');
    $nav_icon = carbon_get_nav_menu_item_meta($item->ID, 'nav_icon');

    $atts = [];
    $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
    $atts['target'] = !empty($item->target) ? $item->target : '';
    $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
    $atts['href'] = !empty($item->url) ? $item->url : '';
    $atts['class'] = !empty($nav_class) ? $nav_class : '';

    $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

    $attributes = '';
    foreach ($atts as $attr => $value) {
        if (!empty($value)) {
            $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
            $attributes .= "$attr='$value'";
        }
    }

    $output = "<a $attributes>";
    if (!empty($nav_icon)) {
        $output .= "<i class='$nav_icon mr-3'></i>";
    }

    $output .= apply_filters('the_title', $item->title, $item->ID);
    $output .= '</a>';
    return $output;
}, 10, 4);

add_filter('widget_title', function ($title) {
    return bold_text($title);
});

/**
 * Allow svg uploads
 */
add_filter('upload_mimes', function ($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});

/**
 * Register google map api key
 *
 * @return string
 */
add_filter('carbon_fields_map_field_api_key', function ($key) {
    return carbon_get_theme_option('general_gmap_api_key');
});

/**
 * Hide meta boxes in screen options
 */
add_filter('hidden_meta_boxes', function ($hidden, $screen) {
    array_push($hidden, 'postcustom');
    array_push($hidden, 'heateor_sss_meta');
    array_push($hidden, 'slider_revolution_metabox');

    return $hidden;
}, 10, 2);

/**
 * Change title of archive pages
 *
 * @return string
 */
add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    }

    return $title;
});


add_filter("mce_buttons_3", function ($buttons) {

    $buttons[] = 'fontsizeselect';
    $buttons[] = 'styleselect';
    $buttons[] = 'backcolor';
    $buttons[] = 'forecolor';
    $buttons[] = 'cut';
    $buttons[] = 'copy';
    $buttons[] = 'charmap';

    return $buttons;
});


add_filter('request', function ($query_string) {
    if (($query_string['name'] ?? false) == 'page' && isset($query_string['page'])) {
        unset($query_string['name']);
        // JAM HACK
        $query_string['paged'] = $query_string['page'];
    }
    return $query_string;
});


add_filter('request', function ($qs) {
    if (isset($qs['category_name']) && isset($qs['paged'])) {
        $qs['post_type'] = get_post_types($args = array(
            'public' => true,
            '_builtin' => false
        ));
        array_push($qs['post_type'], 'post');
    }
    return $qs;
});

add_shortcode('sitemap', 'get_sitemap');

add_action('admin_init', function () {
    $post_id = $_GET['post'] ?? $_POST['post_ID'] ?? false;
    if (!isset($post_id)) return;

    if ($post_id == get_option('page_on_front')) {
        remove_post_type_support('page', 'editor');
    }
});

add_action('init', function () {
    if (!isset($_GET['post'])) return;

    $template = get_post_meta($_GET['post'], '_wp_page_template', true);
    switch ($template) {
        case 'templates/turbines.blade.php':
            remove_post_type_support('solution', 'editor');
            remove_post_type_support('technology', 'editor');
            remove_post_type_support('page', 'editor');
            break;
        default:
            break;
    }
});
