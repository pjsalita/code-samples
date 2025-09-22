<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class AboutPageFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'About Page Options')
            ->where('post_template', '=', 'templates/about.blade.php')
            ->add_tab('Section 1', $this->getSection1Fields())
            ->add_tab('Section 2', $this->getSection2Fields())
            ->add_tab('Section 3', $this->getSection3Fields())
            ->add_tab('Section 4', $this->getSection4Fields())
            ->add_tab('Section 5', $this->getSection5Fields())
            ->add_tab('Section 6', $this->getSection6Fields());
    }

    private function getSection1Fields()
    {
        return [
            Field::make('image', 'about_1_image', 'Image')->set_value_type('url'),
            Field::make('text', 'about_1_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'about_1_description', 'Description'),
        ];
    }

    private function getSection2Fields()
    {
        return [
            Field::make('image', 'about_2_image', 'Image')->set_value_type('url'),
            Field::make('text', 'about_2_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'about_2_description', 'Description'),
        ];
    }

    private function getSection3Fields()
    {
        return [
            Field::make('image', 'about_3_image', 'Image')->set_value_type('url'),
            Field::make('text', 'about_3_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'about_3_description', 'Description'),
            Field::make('text', 'about_3_button', 'Button Text'),
            Field::make('radio', 'about_3_button_type', 'Button Type')->set_options([
                "page" => "Page",
                "url" => "URL"
            ])->set_default_value("page"),
            Field::make('text', 'about_3_button_url', 'Button URL')
                ->set_conditional_logic([[
                    'field' => 'about_3_button_type',
                    'value' => "url",
                ]]),
            Field::make('association', 'about_3_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([[
                    'field' => 'about_3_button_type',
                    'value' => "page",
                ]]),
            Field::make('text', 'about_3_video_button', 'Video Button Text'),
            Field::make('radio', 'about_3_video_type', 'Video Type')->add_options([
                'file' => 'File',
                'link' => 'Link',
            ]),
            Field::make('file', 'about_3_video_file', 'Video File')
                ->set_type(['video'])
                ->set_value_type('url')
                ->set_conditional_logic([[
                    'field' => 'about_3_video_type',
                    'value' => 'file',
                ]]),
            Field::make('text', 'about_3_video_link', 'Link')
                ->set_attribute('placeholder', 'eg: https://www.youtube.com/watch?v=dQw4w9WgXcQ')
                ->set_conditional_logic([[
                    'field' => 'about_3_video_type',
                    'value' => 'link',
                ]]),
        ];
    }

    private function getSection4Fields()
    {
        return [
            Field::make('image', 'about_4_image', 'Image')->set_value_type('url'),
            Field::make('text', 'about_4_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'about_4_description', 'Description'),
        ];
    }

    private function getSection5Fields()
    {
        return [
            Field::make('image', 'about_5_image', 'Image')->set_value_type('url'),
            Field::make('text', 'about_5_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'about_5_description', 'Description'),
        ];
    }

    private function getSection6Fields()
    {
        return [
            Field::make('text', 'about_6_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('complex', 'about_6_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('textarea', 'description', 'Description'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }
}
