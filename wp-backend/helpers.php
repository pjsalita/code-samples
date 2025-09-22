<?php

/**
 * Theme helpers.
 */

if (!function_exists('page_by_title')) {
    function page_by_title($title)
    {
        if ($title != '') {
            return get_permalink(get_page_by_title($title));
        }
    }
}

if (!function_exists('bold_text')) {
    function bold_text($string)
    {
        return preg_replace('#\*{2}(.*?)\*{2}#', '<strong>$1</strong>', $string);
    }
}

if (!function_exists('blog_pagination')) {
    function blog_pagination($args = [])
    {
        global $wp_query;

        $total_pages = $wp_query->max_num_pages;
        if ($total_pages > 1) {
            $current_page = max(1, get_query_var('paged'));
            echo '<div class="blog-pagination">';
            echo '<div class="line-left"></div>';
            echo paginate_links([
                'current' => $current_page,
                'total' => $total_pages,
                'mid_size' => 2,
                'prev_text' => '‹ Previous',
                'next_text' => 'Next ›'
            ]);
            echo '<div class="line-right"></div>';
            echo '</div>';
        }
    }
}


if (!function_exists('bold_first_word')) {
    function bold_first_word($string)
    {
        return preg_replace("/" . preg_quote(strtok($string, " "), "/") . "/", "**" . strtok($string, " ") . "**", $string);
    }
}

if (!function_exists('get_breadcrumb')) {
    function get_breadcrumb()
    {
        echo '<div class="breadcrumb">';
        echo '<i class="fa-solid fa-house-chimney"></i>';
        echo '<a href="' . home_url() . '" rel="nofollow">Home</a>';

        if (count(get_the_category())) {
            echo " / ";
            the_category(' • ');
        }

        $post_type = get_post_type();
        if ($post_type !== "post" && $post_type !== "page") {
            echo " / ";
            echo '<a href="' . get_post_type_archive_link($post_type) . '" rel="nofollow">' . ucwords(get_post_type_object($post_type)->label) . '</a>';
        }

        echo " / ";
        the_title();
        echo '</div>';
    }
}

if (!function_exists('get_custom_tags')) {
    function get_custom_tags()
    {
        $tags = get_the_term_list(get_the_ID(), get_post_type() . '_tag', '', ', ');

        if (is_wp_error($tags)) return '';

        return apply_filters('the_tags', $tags, '', '', '', get_the_ID());
    }
}

if (!function_exists('get_sitemap')) {
    function get_sitemap()
    {
        $heading = 'h2';
        $sitemap  = sprintf('<%2$s>%1$s</%2$s>', 'Pages:', $heading);
        $main_menu = wp_get_nav_menu_items(get_nav_menu_locations()['main_menu']);
        $pages = "";
        $count = 0;
        $submenu = false;
        foreach ($main_menu as $item) {
            if (str_starts_with($item->url, get_site_url()) || $item->url === "#") {
                if (!$item->menu_item_parent) {
                    $parent_id = $item->ID;
                    $pages .= "<li><a href='{$item->url}'>{$item->title}</a>";
                }

                if ($parent_id == $item->menu_item_parent) {
                    if (!$submenu) {
                        $submenu = true;
                        $pages .= "<ul class='children'>";
                    }
                    $pages .= "<li><a href='{$item->url}'>{$item->title}</a></li>";

                    if ($main_menu[$count + 1]->menu_item_parent != $parent_id && $submenu) {
                        $pages .= "</ul>";
                        $submenu = false;
                    }
                }

                if ($main_menu[$count + 1]->menu_item_parent != $parent_id) {
                    $pages .= "</li>";
                    $submenu = false;
                }
            }
            $count++;
        }
        $sitemap .= sprintf('<ul>%s</ul>', $pages);
        $post_counts = wp_count_posts();
        if ($post_counts->publish > 0) {
            $sitemap .= sprintf('<%2$s>%1$s</%2$s>', 'Categories:', $heading);
            $sitemap .= sprintf('<ul>%s</ul>', wp_list_categories('sort_column=name&title_li=&echo=0'));

            $sitemap .= sprintf('<%2$s>%1$s</%2$s>', 'Monthly:', $heading);
            $sitemap .= sprintf('<ul>%s</ul>', wp_get_archives('type=monthly&echo=0'));

            $sitemap .= sprintf('<%2$s>%1$s</%2$s>', 'Recent Posts:', $heading);
            $sitemap .= sprintf('<ul>%s</ul>', wp_get_archives('type=postbypost&limit=100&echo=0'));
        }

        return $sitemap;
    }
}

if (!function_exists('getCustomStyles')) {
    function getCustomStyles($block = [])
    {
        $styles = [];
        if (!empty($block['text_color'])) $styles[] = "color: {$block['text_color']}";
        if (!empty($block['bg_color'])) $styles[] = "background-color: {$block['bg_color']}";
        if (!empty($block['bg_image'])) $styles[] = "background: url('{$block['bg_image']}') center;background-size: cover";

        if (!empty($block['ml'])) $styles[] = "margin-left: {$block['ml']}px";
        if (!empty($block['mr'])) $styles[] = "margin-right: {$block['mr']}px";
        if (!empty($block['mt'])) $styles[] = "margin-top: {$block['mt']}px";
        if (!empty($block['mb'])) $styles[] = "margin-bottom: {$block['mb']}px";

        if (!empty($block['pl'])) $styles[] = "padding-left: {$block['pl']}px";
        if (!empty($block['pr'])) $styles[] = "padding-right: {$block['pr']}px";
        if (!empty($block['pt'])) $styles[] = "padding-top: {$block['pt']}px";
        if (!empty($block['pb'])) $styles[] = "padding-bottom: {$block['pb']}px";

        return implode(";", $styles);
    }
}
