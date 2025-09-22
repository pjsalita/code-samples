<?php

namespace App\Widgets;

use Carbon_Fields\Widget;
use Carbon_Fields\Field;

class About extends Widget
{
    function __construct()
    {
        $this->setup('about_widget', 'About', 'Displays a block with about details', [
            Field::make('text', 'about_title', 'Title')->set_attribute('placeholder', 'About Us'),
            Field::make('text', 'about_name', 'Name'),
            Field::make('text', 'about_role', 'Role'),
            Field::make('textarea', 'about_description', 'Description'),
            Field::make('image', 'about_image', 'Image')->set_value_type('url'),
            Field::make('checkbox', 'about_show_social_links', 'Show Social Links')->set_option_value('yes')
        ]);
    }

    function front_end($args, $instance)
    {
        echo \Roots\view('widgets.about', compact('args', 'instance'));
    }
}
