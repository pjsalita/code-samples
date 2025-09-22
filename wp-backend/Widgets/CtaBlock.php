<?php

namespace App\Widgets;

use Carbon_Fields\Widget;
use Carbon_Fields\Field;

class CtaBlock extends Widget
{
    function __construct()
    {
        $this->setup('cta_widget', 'CTA Block', 'Displays a block for CTA', [
            Field::make('text', 'cta_title', 'Title'),
            Field::make('textarea', 'cta_description', 'Description'),
            Field::make('image', 'cta_image', 'Background Image')->set_value_type('url'),
            Field::make('text', 'cta_button', 'Button Text'),
            Field::make('radio', 'cta_button_type', 'Button Type')->set_options([
                "page" => "Page",
                "url" => "URL"
            ])->set_default_value("page"),
            Field::make('text', 'cta_button_url', 'Button URL')
                ->set_conditional_logic([[
                    'field' => 'cta_button_type',
                    'value' => "url",
                ]]),
            Field::make('association', 'cta_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([[
                    'field' => 'cta_button_type',
                    'value' => "page",
                ]]),
        ]);
    }

    function front_end($args, $instance)
    {
        echo \Roots\view('widgets.cta', compact('args', 'instance'));
    }
}
