<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class PartBlocksFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Part Blocks')
            ->where('post_template', 'IN', [
                'templates/sections.blade.php',
            ])
            ->add_fields([
                Field::make('complex', 'parts_sections', 'Sections')
                    ->add_fields([
                        Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                        Field::make('textarea', 'description', 'Description'),
                        Field::make('radio', 'items_type', 'Items Type')
                            ->set_options([
                                'static' => "Static",
                                'static_with_image' => "Static with Image",
                                'associated' => 'Associated',
                            ]),
                        Field::make('association', 'links', 'Items')
                            ->set_types([[
                                'type'      => 'post',
                                'post_type' => 'page',
                            ]])
                            ->set_min(1)
                            ->set_max(3)
                            ->set_conditional_logic([[
                                'field' => 'items_type',
                                'value' => "associated",
                            ]]),
                        Field::make('complex', 'items', 'Items')
                            ->add_fields([
                                Field::make('text', 'name', 'Name'),
                                Field::make('rich_text', 'content', 'Content'),
                            ])
                            ->set_layout('tabbed-vertical')
                            ->set_collapsed(true)
                            ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>")
                            ->set_conditional_logic([[
                                'field' => 'items_type',
                                'value' => "static",
                            ]]),
                        Field::make('complex', 'items_with_image', 'Items')
                            ->add_fields([
                                Field::make('text', 'name', 'Name'),
                                Field::make('textarea', 'content', 'Content'),
                                Field::make('image', 'icon', 'Icon')->set_value_type('url'),
                                Field::make('image', 'image', 'Image')->set_value_type('url'),
                            ])
                            ->set_layout('tabbed-vertical')
                            ->set_collapsed(true)
                            ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>")
                            ->set_conditional_logic([[
                                'field' => 'items_type',
                                'value' => "static_with_image",
                            ]]),
                    ])
                    ->set_layout('tabbed-vertical')
                    ->set_collapsed(true)
                    ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
            ]);
    }
}
