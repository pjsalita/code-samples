<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class TurbinesOptionFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Page Options')
            ->where('post_template', 'IN', [
                'templates/turbines.blade.php',
            ])
            ->add_tab('Introduction', $this->getIntroductionFields())
            ->add_tab('Features', $this->getFeaturesFields())
            ->add_tab('Further Reading', $this->getFurtherReadingFields())
            ->add_tab('Contact', $this->getContactFields())
            ->add_tab('Services', $this->getServicesFields());
        // Container::make('post_meta', 'Section Blocks')
        //     ->where('post_template', 'IN', [
        //         'templates/turbines.blade.php',
        //     ])
        //     ->add_fields([
        //         Field::make('checkbox', 'sections_on_bottom', 'Add sections on bottom'),
        //         Field::make('complex', 'sections', 'Sections')
        //             ->add_fields([
        //                 Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
        //                 Field::make('rich_text', 'description', 'Description'),
        //                 Field::make('image', 'image', 'Image')->set_value_type('url'),
        //                 Field::make('radio', 'image_position', 'Image Position')
        //                     ->set_options([
        //                         'left' => "Left",
        //                         'right' => 'Right',
        //                         // 'center' => "Center",
        //                     ])
        //                     ->set_width(50),
        //                 Field::make('radio', 'bg_color', 'Background Color')
        //                     ->set_options([
        //                         'white' => 'White',
        //                         'light' => "Light",
        //                     ])
        //                     ->set_width(50),
        //                 Field::make('checkbox', 'centered_title', 'Centered Title')->set_width(25)->set_option_value('yes'),
        //                 Field::make('checkbox', 'show_top_curve', 'Show Top Curve')->set_width(25)->set_option_value('yes'),
        //                 Field::make('checkbox', 'show_bottom_curve', 'Show Bottom Curve')->set_width(25)->set_option_value('yes'),
        //                 Field::make('checkbox', 'show_emblem_bg', 'Show Emblem Background')->set_width(25)->set_option_value('yes')
        //             ])
        //             ->set_layout('tabbed-vertical')
        //             ->set_collapsed(true)
        //             ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        //     ]);
    }

    public function getIntroductionFields()
    {
        $prefix = 'turbine_intro';
        return [
            Field::make('rich_text', "{$prefix}_description", 'Description'),
            Field::make('image', "{$prefix}_image", 'Image')->set_value_type('url'),
            Field::make('select', "{$prefix}_alignment", 'Features Text Alignment')
                ->set_options([
                    'center' => 'Center',
                    'left' => 'Left',
                    'right' => 'Right',
                ])->set_default_value('center'),
            Field::make('complex', "{$prefix}_features", 'Features')
                ->add_fields([
                    Field::make('text', 'title', 'Title'),
                    Field::make('text', 'description', 'Description'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ];
    }

    public function getFeaturesFields()
    {
        $prefix = 'turbine_features';
        return [
            Field::make('complex', "{$prefix}_items", 'Features')
                ->add_fields([
                    Field::make('text', "heading", 'Heading')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                    Field::make('text', "subheading", 'Subheading'),
                    Field::make('rich_text', "description", 'Description'),
                    Field::make('rich_text', "bottom_description", 'Bottom Description'),
                    Field::make('checkbox', "click_image", 'Click image to show text'),
                    Field::make('complex', "items", 'Items')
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
                        ])
                        ->set_layout('tabbed-vertical')
                        ->set_collapsed(true)
                        ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
                ])
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(heading, { 'length': 20 }) %>"),
        ];
    }

    public function getFurtherReadingFields()
    {
        $prefix = 'turbine_reading';
        return [
            Field::make('text', "{$prefix}_heading", 'Heading')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.')->set_default_value('**Further** Reading'),
            Field::make('text', "{$prefix}_subheading", 'Subheading')->set_default_value('Learn More'),
            Field::make('rich_text', "{$prefix}_description", 'Description'),
            Field::make('complex', "{$prefix}_items", 'Items')
                ->add_fields([
                    Field::make('text', 'title', 'Title'),
                    Field::make('text', 'link', 'Link'),
                    Field::make('text', 'link_text', 'Link Text')->set_default_value('Learn More'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ];
    }

    public function getContactFields()
    {
        $prefix = 'turbine_contact';
        return [
            Field::make('text', "{$prefix}_heading", 'Heading')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.')->set_default_value('**Contact** Us'),
            Field::make('rich_text', "{$prefix}_description", 'Description'),
            Field::make('text', "{$prefix}_link", 'Link'),
            Field::make('text', "{$prefix}_link_text", 'Link Text')->set_default_value('Contact Us Today'),
            Field::make('image', "{$prefix}_bg_image", 'Background Image')->set_value_type('url'),
        ];
    }

    public function getServicesFields()
    {
        $prefix = 'turbine_services';
        return [
            Field::make('text', "{$prefix}_heading", 'Heading')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.')->set_default_value('Services'),
            Field::make('text', "{$prefix}_subheading", 'Subheading'),
            Field::make('rich_text', "{$prefix}_description", 'Description'),
            Field::make('complex', "{$prefix}_items", 'Items')
                ->add_fields([
                    Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                    Field::make('text', 'description', 'Description'),
                    Field::make('text', 'link', 'Link'),
                    Field::make('text', 'link_text', 'Link Text')->set_default_value('Learn More'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ];
    }
}
