<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class PageBlocksFields
{
    private $COLORS = [
        '#ffffff',
        '#f3f5f8',
        '#0b0f15',
        '#174da1',
        '#00aeef',
        '#04193c',
        '#727d92',
        '#4f4f4f',
        '#f0f0f0',
        '#353535',
        '#8d8d8d',
        '#292929',
        '#1d1d1d',
        '#f1f1eb',
    ];

    private $BLOCK_TYPES = [
        'wysiwyg' => "WYSIWYG",
        'wysiwyg-2' => "WYSIWYG 2-columns",
        'wysiwyg-image' => "WYSIWYG with Image",
        'people-grid' => 'People Grid',
        'capabilities' => 'Capabilities',
        'items' => 'Items',
        'faq' => 'FAQ',
        'cta' => 'Contact CTA',
    ];

    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Page Blocks')
            ->where('post_template', 'NOT IN', [
                'templates/turbines.blade.php',
            ])
            ->add_fields([
                Field::make('complex', 'page_blocks', 'Sections')
                    ->add_fields([
                        Field::make('select', 'block_type', 'Type')
                            ->set_options($this->BLOCK_TYPES),
                        Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                        ...$this->getWysiwygFields(),
                        ...$this->getWysiwyg2Fields(),
                        ...$this->getWysiwygImageFields(),
                        ...$this->getPeopleGridFields(),
                        ...$this->getFaqFields(),
                        ...$this->getContactCtaFields(),
                        ...$this->getCapabilitiesFields(),
                        ...$this->getItemsFields(),
                        ...$this->getCommonFields(),
                    ])
                    ->set_layout('tabbed-vertical')
                    ->set_collapsed(true)
                    ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
            ]);
    }

    public function getCondition($value, $field = 'block_type')
    {
        return ['field' => $field, 'value' => $value];
    }

    public function getCommonFields()
    {
        return [
            Field::make('separator', 'block_separator', 'Block Options'),
            Field::make('color', 'bg_color', 'Background Color')
                ->set_palette($this->COLORS)
                ->set_alpha_enabled(true)
                ->set_width(33),
            Field::make('color', 'text_color', 'Text Color')
                ->set_palette($this->COLORS)
                ->set_alpha_enabled(true)
                ->set_width(33),
            Field::make('image', 'bg_image', 'Background Image')->set_value_type('url')->set_width(33),
            Field::make('separator', 'margin_separator', 'Margin')->set_width(50),
            Field::make('separator', 'padding_separator', 'Padding')->set_width(50),
            Field::make('number', 'mt', 'Top')->set_width(25),
            Field::make('number', 'mb', 'Bottom')->set_width(25),
            Field::make('number', 'pt', 'Top')->set_width(25),
            Field::make('number', 'pb', 'Bottom')->set_width(25),
            Field::make('number', 'ml', 'Left')->set_width(25),
            Field::make('number', 'mr', 'Right')->set_width(25),
            Field::make('number', 'pl', 'Left')->set_width(25),
            Field::make('number', 'pr', 'Right')->set_width(25),
            Field::make('checkbox', 'show_top_curve', 'Show Top Curve')->set_width(25)->set_option_value('yes'),
            Field::make('checkbox', 'show_bottom_curve', 'Show Bottom Curve')->set_width(25)->set_option_value('yes'),
            Field::make('checkbox', 'show_emblem_bg', 'Show Emblem Background')->set_width(25)->set_option_value('yes'),
        ];
    }

    public function getWysiwygFields()
    {
        $condition = "wysiwyg";
        return [
            Field::make('rich_text', 'wysiwyg_content', 'Content')->set_conditional_logic([$this->getCondition($condition)]),
        ];
    }

    public function getWysiwyg2Fields()
    {
        $condition = "wysiwyg-2";
        return [
            Field::make('rich_text', 'left_content', 'Left Content')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('rich_text', 'right_content', 'Right Content')->set_conditional_logic([$this->getCondition($condition)]),
        ];
    }

    public function getWysiwygImageFields()
    {
        $condition = "wysiwyg-image";
        return [
            Field::make('rich_text', 'content', 'Content')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('image', 'image', 'Image')->set_value_type('url')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('radio', 'image_position', 'Image Position')
                ->set_options([
                    'left' => "Left",
                    'right' => 'Right',
                ])
                ->set_width(50)
                ->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('checkbox', 'centered_title', 'Centered Title')->set_width(50)->set_option_value('yes')->set_conditional_logic([$this->getCondition($condition)]),
        ];
    }

    public function getPeopleGridFields()
    {
        $condition = "people-grid";
        return [
            Field::make('complex', 'people_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('text', 'position', 'Position'),
                    Field::make('textarea', 'bio', 'Bio'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                    Field::make('complex', 'socials', 'Social Links')
                        ->add_fields([
                            Field::make('text', 'name', 'Name')->set_attribute('placeholder', 'Facebook'),
                            Field::make('text', 'link', 'Link')->set_attribute('placeholder', 'https://facebook.com'),
                            Field::make('text', 'icon', 'Icon')->set_attribute('placeholder', 'fa-brands fa-facebook')->set_help_text('Search an icon from <a href="https://fontawesome.com/icons" target="_blank">here</a>'),
                        ])
                        ->set_collapsed(true)
                        ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>")
                ->set_conditional_logic([$this->getCondition($condition)])
        ];
    }

    public function getFaqFields()
    {
        $condition = "faq";
        return [
            Field::make('rich_text', 'faq_description', 'Description')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('complex', 'faq_items', 'Items')
                ->add_fields([
                    Field::make('text', 'question', 'Question'),
                    Field::make('rich_text', 'answer', 'Answer'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(question, { 'length': 20 }) %>")
                ->set_conditional_logic([$this->getCondition($condition)]),
        ];
    }

    public function getContactCtaFields()
    {
        $condition = "cta";
        $global_conditions = [$this->getCondition($condition), $this->getCondition('', 'cta_global')];
        return [
            Field::make('checkbox', 'cta_global', 'Use Global')->set_default_value(true)->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('image', 'cta_logo', 'Logo')
                ->set_value_type('url')
                ->set_conditional_logic($global_conditions),
            Field::make('text', 'cta_button', 'Button Text')
                ->set_conditional_logic($global_conditions),
            Field::make('radio', 'cta_button_type', 'Button Type')
                ->set_options([
                    "page" => "Page",
                    "url" => "URL"
                ])
                ->set_default_value("page")
                ->set_conditional_logic($global_conditions),
            Field::make('text', 'cta_button_url', 'Button URL')
                ->set_conditional_logic([...$global_conditions, $this->getCondition('url', 'cta_button_type')]),
            Field::make('association', 'cta_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([...$global_conditions, $this->getCondition('page', 'cta_button_type')]),
        ];
    }

    public function getCapabilitiesFields()
    {
        $condition = "capabilities";
        return [
            Field::make('rich_text', 'cap_description', 'Description')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('complex', 'cap_items', 'Items')
                ->add_fields([
                    Field::make('textarea', 'text', 'Text'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(text, { 'length': 20 }) %>")
                ->set_conditional_logic([$this->getCondition($condition)]),
        ];
    }

    public function getItemsFields()
    {
        $condition = "items";
        return [
            Field::make('rich_text', 'items_description', 'Description')->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('radio', 'items_type', 'Items Type')
                ->set_options([
                    'static' => "Static",
                    'static_with_image' => "Static with Image",
                    'associated' => 'Associated',
                ])
                ->set_conditional_logic([$this->getCondition($condition)]),
            Field::make('checkbox', 'items_alternating_position', 'Alternating Position')->set_conditional_logic([$this->getCondition($condition), $this->getCondition("static_with_image", "items_type")]),
            Field::make('association', 'items_links', 'Items')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(3)
                ->set_conditional_logic([$this->getCondition($condition), $this->getCondition("associated", "items_type")]),
            Field::make('complex', 'items_items', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('rich_text', 'content', 'Content'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>")
                ->set_conditional_logic([$this->getCondition($condition), $this->getCondition("static", "items_type")]),
            Field::make('complex', 'items_items_with_image', 'Items')
                ->add_fields([
                    Field::make('text', 'name', 'Name'),
                    Field::make('textarea', 'content', 'Content'),
                    Field::make('image', 'icon', 'Icon')->set_value_type('url'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>")
                ->set_conditional_logic([$this->getCondition($condition), $this->getCondition("static_with_image", "items_type")]),
        ];
    }
}
