<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class FrontPageFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Front Page Options')
            ->where('post_id', '=', get_option('page_on_front'))
            ->add_tab('Section 1', $this->getSection1Fields())
            ->add_tab('Section 2', $this->getSection2Fields())
            ->add_tab('Section 3', $this->getSection3Fields())
            ->add_tab('Section 4', $this->getSection4Fields())
            ->add_tab('Section 5', $this->getSection5Fields())
            ->add_tab('Section 6', $this->getSection6Fields())
            ->add_tab('Section 7', $this->getSection7Fields())
            ->add_tab('Section 8', $this->getSection8Fields());
    }

    private function getSection1Fields()
    {
        return [
            Field::make('image', 'frontpage_1_image', 'Image')->set_value_type('url'),
            Field::make('text', 'frontpage_1_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('select', 'frontpage_1_title_tag', 'Title Tag')->set_options([
				'h1' => 'h1',
				'h2' => 'h2',
				'h3' => 'h3',
				'h4' => 'h4',
				'h5' => 'h5',
				'h6' => 'h6',
			]),
            Field::make('rich_text', 'frontpage_1_description', 'Description'),
            Field::make('text', 'frontpage_1_button', 'Button Text'),
            Field::make('radio', 'frontpage_1_button_type', 'Button Type')->set_options([
                "page" => "Page",
                "url" => "URL"
            ])->set_default_value("page"),
            Field::make('text', 'frontpage_1_button_url', 'Button URL')
                ->set_conditional_logic([[
                    'field' => 'frontpage_1_button_type',
                    'value' => "url",
                ]]),
            Field::make('association', 'frontpage_1_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([[
                    'field' => 'frontpage_1_button_type',
                    'value' => "page",
                ]]),
        ];
    }

    private function getSection2Fields()
    {
        return [
            Field::make('text', 'frontpage_2_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_2_subtitle', 'Subtitle'),
            Field::make('association', 'frontpage_2_items', 'Items')
                ->set_types([
                    ['type' => 'post', 'post_type' => 'page'],
                    ['type' => 'post', 'post_type' => 'solutions'],
                    ['type' => 'post', 'post_type' => 'technology'],
                ])
                ->set_min(1)
        ];
    }

    private function getSection3Fields()
    {
        return [
            Field::make('text', 'frontpage_3_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_3_subtitle', 'Subtitle'),
            Field::make('image', 'frontpage_3_thumb', 'Thumbnail')->set_value_type('url'),
            Field::make('radio', 'frontpage_3_video_type', 'Video Type')->add_options([
                'file' => 'File',
                'link' => 'Link',
            ]),
            Field::make('file', 'frontpage_3_video_file', 'Video File')
                ->set_type(['video'])
                ->set_value_type('url')
                ->set_conditional_logic([[
                    'field' => 'frontpage_3_video_type',
                    'value' => 'file',
                ]]),
            Field::make('text', 'frontpage_3_video_link', 'Link')
                ->set_attribute('placeholder', 'eg: https://www.youtube.com/watch?v=dQw4w9WgXcQ')
                ->set_conditional_logic([[
                    'field' => 'frontpage_3_video_type',
                    'value' => 'link',
                ]]),
        ];
    }

    private function getSection4Fields()
    {
        return [
            Field::make('text', 'frontpage_4_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_4_subtitle', 'Subtitle'),
            Field::make('complex', 'frontpage_4_items', 'Items')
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

    private function getSection5Fields()
    {
        return [
            Field::make('text', 'frontpage_5_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'frontpage_5_description', 'Description'),
            Field::make('image', 'frontpage_5_image', 'Image')->set_value_type('url'),
            Field::make('complex', 'frontpage_5_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('textarea', 'description', 'Description'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
            Field::make('text', 'frontpage_5_button', 'Button Text'),
            Field::make('radio', 'frontpage_5_button_type', 'Button Type')->set_options([
                "page" => "Page",
                "url" => "URL"
            ])->set_default_value("page"),
            Field::make('text', 'frontpage_5_button_url', 'Button URL')
                ->set_conditional_logic([[
                    'field' => 'frontpage_5_button_type',
                    'value' => "url",
                ]]),
            Field::make('association', 'frontpage_5_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([[
                    'field' => 'frontpage_5_button_type',
                    'value' => "page",
                ]]),
        ];
    }

    private function getSection6Fields()
    {
        return [
            Field::make('text', 'frontpage_6_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_6_subtitle', 'Subtitle'),
            Field::make('multiselect', 'frontpage_6_categories', 'Blog categories to show')->add_options($this->getCategories())
        ];
    }

    private function getCategories()
    {
        $categories = get_categories();
        $options = [];

        foreach ($categories as $category) {
            $options[$category->term_id] = $category->name;
        }

        return $options;
    }

    private function getSection7Fields()
    {
        return [
            Field::make('text', 'frontpage_7_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_7_subtitle', 'Subtitle'),
            Field::make('complex', 'frontpage_7_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('textarea', 'description', 'Description'),
                    Field::make('text', 'link', 'Link'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }

    private function getSection8Fields()
    {
        return [
            Field::make('text', 'frontpage_8_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'frontpage_8_subtitle', 'Subtitle')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('complex', 'frontpage_8_addresses', 'Addresses')
                ->add_fields([
                    Field::make('text', 'address', 'Address'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
            Field::make('text', 'frontpage_8_phone', 'Phone'),
            Field::make('text', 'frontpage_8_email', 'Email'),
            Field::make('text', 'frontpage_8_cf7_id', 'Contact Form 7 ID'),
        ];
    }
}
