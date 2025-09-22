<?php

namespace App\Elementor;

use Elementor\Widgets_Manager;

class RemoveWidgets
{
    public function __construct()
    {
        // Hide Pro Widgets
        add_action('elementor/editor/after_enqueue_styles', function () {
            echo '<style>.uc-notification-control, #elementor-panel-category-pro-elements, #elementor-panel-category-theme-elements, #elementor-panel-category-woocommerce-elements, #elementor-panel-get-pro-elements, .elementor-element--promotion {display:none;}</style>';
        });

        // Hide WP Widgets
        add_action('elementor/widgets/widgets_registered', function (Widgets_Manager $widgets_manager) {
            $widgets_to_unregister = [
                'wp-widget-pages',
                'wp-widget-calendar',
                'wp-widget-archives',
                'wp-widget-media_audio',
                'wp-widget-media_image',
                'wp-widget-media_gallery',
                'wp-widget-media_video',
                'wp-widget-meta',
                'wp-widget-search',
                'wp-widget-text',
                'wp-widget-categories',
                'wp-widget-recent-posts',
                'wp-widget-recent-comments',
                'wp-widget-rss',
                'wp-widget-tag_cloud',
                'wp-widget-nav_menu',
                'wp-widget-custom_html',
                'wp-widget-block',
                'wp-widget-carbon_fields_latest_posts_widget',
            ];

            foreach ($widgets_to_unregister as $widget) {
                $widgets_manager->unregister_widget_type($widget);
            }
        });
    }
}
