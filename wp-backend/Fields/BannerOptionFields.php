<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class BannerOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Banner Options')
            ->where('post_type', 'IN', ['page', 'solutions', 'technology'])
            ->add_fields([
                Field::make('radio', 'banner_type', 'Banner Type')->set_options([
                    "gradient" => "Gradient",
                    "slider" => "Slider",
                    "single" => "Single Image",
                    "none" => "None",
                ])->set_default_value("gradient"),
                Field::make('radio', 'banner_social_links', 'Show Social Links?')->set_options([
                    "yes" => "Yes",
                    "no" => "No"
                ])->set_conditional_logic([[
                    'field' => 'banner_type',
                    'compare' => 'NOT IN',
                    'value' => ['none'],
                ]])->set_default_value("no"),
                Field::make('text', 'banner_slider_alias', 'Slider Revolution Alias')
                    ->set_conditional_logic([[
                        'field' => 'banner_type',
                        'value' => "slider",
                    ]]),
                Field::make('text', 'banner_title', 'Title')
                    ->set_help_text('Use **double asterisk** to <strong>bold</strong> text.')
                    ->set_conditional_logic([[
                        'field' => 'banner_type',
                        'value' => ["gradient"],
                    ]]),
                Field::make('image', 'banner_image', 'Image')
                    ->set_value_type('url')
                    ->set_conditional_logic([[
                        'field' => 'banner_type',
                        'compare' => 'IN',
                        'value' => ["gradient", "single"],
                    ]]),
                Field::make('text', 'banner_button_text', 'Button Text')
                    ->set_conditional_logic([[
                        'field' => 'banner_type',
                        'value' => ["gradient"],
                    ]]),
                Field::make('text', 'banner_button_link', 'Button Link')
                    ->set_conditional_logic([[
                        'field' => 'banner_type',
                        'value' => ["gradient"],
                    ]]),
            ]);
    }
}
