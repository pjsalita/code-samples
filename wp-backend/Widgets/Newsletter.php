<?php

namespace App\Widgets;

use Carbon_Fields\Widget;
use Carbon_Fields\Field;

class Newsletter extends Widget
{
    function __construct()
    {
        $this->setup('newsletter_widget', 'Newsletter Form', 'Displays a block with newsletter form', [
            Field::make('text', 'newsletter_title', 'Title')->set_default_value('Join Us'),
            Field::make('text', 'newsletter_cf7_id', 'CF7 ID'),
            Field::make('text', 'newsletter_description', 'Description')->set_default_value('Get the latest updates'),
            Field::make('checkbox', 'newsletter_show_social_links', 'Show Social Links')->set_option_value('yes')
        ]);
    }

    function front_end($args, $instance)
    {
        echo \Roots\view('widgets.newsletter', compact('args', 'instance'));
    }
}
