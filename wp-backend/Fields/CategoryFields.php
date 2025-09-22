<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class CategoryFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('term_meta', __('Header Title'))
            ->where('term_taxonomy', '=', 'category')
            ->add_fields(array(
                Field::make('text', 'banner_title', 'Banner Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                Field::make('image', 'banner_image', 'Banner Image')->set_value_type('url'),
            ));
    }
}
