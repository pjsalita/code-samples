<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class TechnologyOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Technology Options')
            ->where('post_template', 'IN', [
                'templates/technology/improvements.blade.php',
            ])
            ->add_fields([
                Field::make('complex', 'items', 'Items')
                    ->add_fields([
                        Field::make('text', 'name', 'Name'),
                        Field::make('image', 'icon', 'Icon')->set_value_type('url'),
                        Field::make('image', 'image', 'Image')->set_value_type('url'),
                    ])
                    ->set_layout('tabbed-vertical')
                    ->set_collapsed(true)
                    ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
            ]);
    }
}
