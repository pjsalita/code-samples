<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class PartsOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Solution Parts Options')
            ->where('post_template', 'IN', [
				'default',
                'templates/solutions/parts.blade.php',
            ])
            ->add_tab('Featured Images', $this->getFeaturedImages())
            // ->add_tab('Offers', $this->getOffersFields())
            ->add_tab('Part Sections', $this->getPartSectionsFields());
        // ->add_tab('Additional Sections', $this->getSectionBlocksFields());
    }

    private function getFeaturedImages()
    {
        return [
            Field::make('complex', 'parts_featured_images', 'Images')
                ->add_fields([
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
        ];
    }

    private function getPartSectionsFields()
    {
        return [
            Field::make('complex', 'parts_part_sections', 'Sections')
                ->add_fields([
                    Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                    Field::make('rich_text', 'description', 'Description'),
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
        ];
    }

    private function getOffersFields()
    {
        return [
            Field::make('text', 'part_offers_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('textarea', 'part_offers_subtitle', 'Subtitle'),
            Field::make('complex', 'part_offers_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('rich_text', 'content', 'Content'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }

    private function getSectionBlocksFields()
    {
        return [
            Field::make('complex', 'part_sections', 'Sections')
                ->add_fields([
                    Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                    Field::make('rich_text', 'description', 'Description'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                    Field::make('radio', 'image_position', 'Image Position')
                        ->set_options([
                            'left' => "Left",
                            'right' => 'Right',
                        ])
                        ->set_width(50),
                    Field::make('radio', 'bg_color', 'Background Color')
                        ->set_options([
                            'white' => 'White',
                            'light' => "Light",
                        ])
                        ->set_width(50),
                    Field::make('checkbox', 'centered_title', 'Centered Title')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_top_curve', 'Show Top Curve')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_bottom_curve', 'Show Bottom Curve')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_emblem_bg', 'Show Emblem Background')->set_width(25)->set_option_value('yes')
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ];
    }
}
