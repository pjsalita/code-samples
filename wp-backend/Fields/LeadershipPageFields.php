<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class LeadershipPageFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Leadership Page Options')
            ->where('post_template', '=', 'templates/leadership.blade.php')
            ->add_tab('Sections', [
                Field::make('complex', 'leadership_sections', 'Sections')
                    ->add_fields([
                        Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                        Field::make('complex', 'members', 'Members')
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
                    ])
                    ->set_layout('tabbed-vertical')
                    ->set_collapsed(true)
                    ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
            ]);
    }
}
