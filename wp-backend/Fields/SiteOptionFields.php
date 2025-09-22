<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class SiteOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        $theme_options_container = Container::make('theme_options', __('Theme Options'))
            ->add_tab('General', $this->getGeneralSettingsFields())
            ->add_tab('Footer', $this->getFooterSettingsFields());

        Container::make('theme_options', 'Social Links')
            ->set_page_parent($theme_options_container)
            ->add_fields($this->getSocialLinksFields());

        Container::make('theme_options', 'Contact CTA')
            ->set_page_parent($theme_options_container)
            ->add_fields($this->getContactCtaFields());
    }

    private function getGeneralSettingsFields()
    {
        return [
            Field::make('image', 'general_logo', 'Logo')->set_value_type('url'),
            Field::make('image', 'general_alt_logo', 'Alt Logo')->set_value_type('url'),
            Field::make('text', 'general_gmap_api_key', 'Google Maps API Key'),
        ];
    }

    private function getFooterSettingsFields()
    {
        return [
            Field::make('text', 'footer_copyright_text', 'Copyright Text'),
        ];
    }

    private function getSocialLinksFields()
    {
        return [
            Field::make('complex', 'social_links', 'Social Links')
                ->add_fields([
                    Field::make('text', 'name', 'Name')->set_attribute('placeholder', 'Facebook'),
                    Field::make('text', 'link', 'Link')->set_attribute('placeholder', 'https://facebook.com'),
                    Field::make('text', 'icon', 'Icon')->set_attribute('placeholder', 'fa-brands fa-facebook')->set_help_text('Search an icon from <a href="https://fontawesome.com/icons" target="_blank">here</a>'),
                ])
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(name, { 'length': 20 }) %>"),
        ];
    }

    private function getContactCtaFields()
    {
        return [
            Field::make('image', 'contact_cta_logo', 'Logo')->set_value_type('url'),
            Field::make('text', 'contact_cta_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'contact_cta_button', 'Button Text'),
            Field::make('radio', 'contact_cta_button_type', 'Button Type')->set_options([
                "page" => "Page",
                "url" => "URL"
            ])->set_default_value("page"),
            Field::make('text', 'contact_cta_button_url', 'Button URL')
                ->set_conditional_logic([[
                    'field' => 'contact_cta_button_type',
                    'value' => "url",
                ]]),
            Field::make('association', 'contact_cta_button_page', 'Button Page Link')
                ->set_types([[
                    'type'      => 'post',
                    'post_type' => 'page',
                ]])
                ->set_min(1)
                ->set_max(1)
                ->set_conditional_logic([[
                    'field' => 'contact_cta_button_type',
                    'value' => "page",
                ]]),
        ];
    }
}
