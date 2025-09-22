<?php

namespace App\Elementor;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

final class Extension
{
    const MINIMUM_ELEMENTOR_VERSION = '2.0.0';
    const MINIMUM_PHP_VERSION = '7.0';
    private $THEME_NAME = "Blue Core Theme";
    private static $_instance = null;

    // Register widgets here
    private $widgets = [
        // 'AdvancedMap',
    ];

    public function __construct()
    {
        if ($this->is_compatible()) {
            new RemoveWidgets;
            add_action('elementor/init', [$this, 'init']);
        }
    }

    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }

    public function is_compatible()
    {
        // Check if Elementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
            return false;
        }

        // Check for required Elementor version
        if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return false;
        }

        // Check for required PHP version
        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
            return false;
        }

        return true;
    }

    public function init()
    {
        // Add Plugin actions
        add_action('elementor/elements/categories_registered', [$this, 'init_categories']);
        add_action('elementor/widgets/widgets_registered', [$this, 'init_widgets']);
    }

    public function init_categories($elements_manager)
    {
        $categories = [];
        $categories['bluecore-modules'] =
            [
                'title' => 'Blue Core Modules',
                'icon'  => 'eicon-wordart'
            ];

        $old_categories = $elements_manager->get_categories();
        $categories = array_merge($categories, $old_categories);

        $set_categories = function ($categories) {
            $this->categories = $categories;
        };

        $set_categories->call($elements_manager, $categories);
    }

    public function init_widgets()
    {
        $instance = \Elementor\Plugin::instance();
        $widgets_manager = $instance->widgets_manager;

        foreach ($this->widgets as $widget) {
            $namespace = '\\App\\Elementor\\Widgets';
            $class = "$namespace\\$widget";
            $widgets_manager->register_widget_type(new $class);
        }
    }

    public function admin_notice_missing_main_plugin()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);
        $message = "{$this->THEME_NAME} requires Elementor to be installed and activated.";
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_elementor_version()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);
        $version = self::MINIMUM_ELEMENTOR_VERSION;
        $message = "{$this->THEME_NAME} requires Elementor version $version or greater.";
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_php_version()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);
        $version = self::MINIMUM_PHP_VERSION;
        $message = "{$this->THEME_NAME} requires PHP version $version or greater.";
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }
}
