<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class CareersPageFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Careers Page Options')
            ->where('post_template', '=', 'templates/careers.blade.php')
            ->add_tab('Intro', $this->getSection1Fields())
            ->add_tab('Benefits', $this->getSection2Fields())
            ->add_tab('Mission', $this->getSection3Fields())
            ->add_tab('Jobs', $this->getSection7Fields())
            ->add_tab('Power Partner', $this->getSection5Fields())
            ->add_tab('Values', $this->getSection6Fields())
            ->add_tab('What we do best', $this->getSection4Fields());
    }

    private function getSection1Fields()
    {
        return [
            Field::make('image', 'careers_1_image', 'Image')->set_value_type('url'),
            Field::make('text', 'careers_1_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'careers_1_description', 'Description'),
        ];
    }

    private function getSection2Fields()
    {
        return [
            Field::make('text', 'careers_2_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'careers_2_subtitle', 'Subtitle'),
            Field::make('complex', 'careers_2_items', 'Items')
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

    private function getSection3Fields()
    {
        return [
            Field::make('image', 'careers_3_image', 'Image')->set_value_type('url'),
            Field::make('text', 'careers_3_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'careers_3_description', 'Description'),
        ];
    }

    private function getSection4Fields()
    {
        return [
            Field::make('image', 'careers_4_image', 'Image')->set_value_type('url'),
            Field::make('text', 'careers_4_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'careers_4_description', 'Description'),
        ];
    }

    private function getSection5Fields()
    {
        return [
            Field::make('image', 'careers_5_image', 'Image')->set_value_type('url'),
            Field::make('text', 'careers_5_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('rich_text', 'careers_5_description', 'Description'),
        ];
    }

    private function getSection6Fields()
    {
        return [
            Field::make('text', 'careers_6_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'careers_6_subtitle', 'Subtitle'),
            Field::make('complex', 'careers_6_items', 'Items')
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

    private function getSection7Fields()
    {
        return [
            Field::make('text', 'careers_7_title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
            Field::make('text', 'careers_7_subtitle', 'Subtitle'),
        ];
    }
}
