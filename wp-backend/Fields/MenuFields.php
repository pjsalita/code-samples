<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class MenuFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('nav_menu_item', __('Menu Settings'))
            ->add_fields(array(
                Field::make('text', 'nav_class', __('CSS Classes')),
                Field::make('text', 'nav_icon', __('Icon'))->set_attribute('placeholder', 'eg: fa-solid fa-phone')->set_help_text('Search an icon from <a href="https://fontawesome.com/icons" target="_blank">here</a>'),
            ));
    }
}
