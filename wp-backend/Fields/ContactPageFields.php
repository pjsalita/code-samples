<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class ContactPageFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Contact Page Options')
            ->where('post_template', '=', 'templates/contact.blade.php')
            ->add_tab('Section 1', $this->getSection1Fields())
            ->add_tab('Section 2', $this->getSection2Fields());
    }

    private function getSection1Fields()
    {
        return [
            Field::make('text', 'contact_1_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'contact_1_subtitle', 'Subtitle'),
            Field::make('complex', 'contact_1_items', 'Items')
                ->add_fields([
                    Field::make('text', 'title', 'Title'),
                    Field::make('textarea', 'text', 'Text'),
                    Field::make('text', 'link', 'Link'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ];
    }

    private function getSection2Fields()
    {
        return [
            Field::make('text', 'contact_2_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'contact_2_subtitle', 'Subtitle'),
            Field::make('text', 'contact_2_cf7_id', 'Contact Form 7 ID'),
            Field::make('text', 'contact_map_address', 'Map Info Text'),
            Field::make('map', 'contact_map_location', 'Map Location'),
        ];
    }
}
