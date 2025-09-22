<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class FaqFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'FAQ Section')
            ->where('post_type', 'IN', ['solutions', 'technology'])
            ->where('post_template', 'NOT IN', [
                'templates/turbines.blade.php',
            ])
            ->or_where('post_id', '=', get_option('page_on_front'))
            ->add_fields([
                Field::make('text', 'faq_title', 'Section Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                Field::make('rich_text', 'faq_description', 'Section Description'),
                Field::make('complex', 'faq_items', 'FAQ Items')
                    ->add_fields([
                        Field::make('text', 'question', 'Question'),
                        Field::make('rich_text', 'answer', 'Answer'),
                    ])
                    ->set_layout('tabbed-vertical')
                    ->set_collapsed(true)
                    ->set_header_template("<%- _.truncate(question, { 'length': 20 }) %>"),
            ]);
    }
}
