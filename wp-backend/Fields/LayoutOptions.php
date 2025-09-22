<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class LayoutOptions
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'General')
            ->where('post_type', 'IN', ['page', 'solutions', 'technology'])
            ->set_context('side')
            ->add_fields([
                Field::make('checkbox', 'show_sidebar', 'Show Sidebar')->set_option_value('yes'),
                Field::make('textarea', 'excerpt', 'Excerpt'),
            ]);
    }
}
