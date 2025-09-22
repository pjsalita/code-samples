<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class RepairOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Solution Repair Options')
            ->where('post_template', 'IN', [
                'templates/solutions/repairs.blade.php',
            ])
            ->add_tab('Engines Serviced', $this->getSection1Fields())
            ->add_tab('Shop Tour Videos', $this->getVideoSectionFields())
            ->add_tab('Engineering Solutions', $this->getSection3Fields())
            ->add_tab('Shop Capabilities', $this->getSection2Fields());
        // ->add_tab('Section 4', $this->getSection4Fields());
    }

    private function getSection1Fields()
    {
        return [
            Field::make('text', 'repairs_1_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('textarea', 'repairs_1_subtitle', 'Subtitle'),
            Field::make('image', 'repairs_1_image', 'Image')->set_value_type('url'),
            Field::make('complex', 'repairs_1_items', 'Items')
                ->add_fields([
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                    Field::make('text', 'name', 'Name'),
                    Field::make('rich_text', 'content', 'Content'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }

    private function getVideoSectionFields()
    {
        return [
            Field::make('text', 'repairs_videos_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('textarea', 'repairs_videos_subtitle', 'Subtitle'),
            Field::make('complex', 'repairs_videos_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('image', 'thumb', 'Thumbnail')->set_value_type('url'),
                    Field::make('radio', 'video_type', 'Video Type')->add_options([
                        'file' => 'File',
                        'link' => 'Link',
                    ]),
                    Field::make('file', 'video_file', 'Video File')
                        ->set_type(['video'])
                        ->set_value_type('url')
                        ->set_conditional_logic([[
                            'field' => 'video_type',
                            'value' => 'file',
                        ]]),
                    Field::make('text', 'video_link', 'Link')
                        ->set_attribute('placeholder', 'eg: https://www.youtube.com/watch?v=dQw4w9WgXcQ')
                        ->set_conditional_logic([[
                            'field' => 'video_type',
                            'value' => 'link',
                        ]]),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }

    private function getSection2Fields()
    {
        return [
            Field::make('text', 'repairs_2_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('textarea', 'repairs_2_subtitle', 'Subtitle'),
            Field::make('complex', 'repairs_2_items', 'Items')
                ->add_fields([
                    Field::make('textarea', 'text', 'Text'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(text, { 'length': 20 }) %>"),
        ];
    }

    private function getSection3Fields()
    {
        return [
            Field::make('text', 'repairs_3_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'repairs_3_content', 'Content'),
            Field::make('image', 'repairs_3_image', 'Image')->set_value_type('url'),
        ];
    }

    private function getSection4Fields()
    {
        return [
            Field::make('text', 'repairs_4_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'repairs_4_subtitle', 'Subtitle'),
            Field::make('complex', 'repairs_4_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }
}
