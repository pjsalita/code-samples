<?php

namespace App\Widgets;

use Carbon_Fields\Widget;
use Carbon_Fields\Field;

class LatestPosts extends Widget
{
    function __construct()
    {
        $this->setup('latest_posts_widget', 'Latest Posts', 'Displays a block with latest posts with thumbnail', [
            Field::make('text', 'latest_posts_title', 'Title')->set_default_value('Join Us'),
            Field::make('text', 'latest_posts_limit', 'Number of posts to show')->set_default_value('5'),
            Field::make('checkbox', 'latest_posts_show_thumb', 'Show Thumbnail')->set_option_value('yes'),
            Field::make('checkbox', 'latest_posts_show_date', 'Show Date')->set_option_value('yes')
        ]);
    }

    function front_end($args, $instance)
    {
        echo \Roots\view('widgets.latest-posts', compact('args', 'instance'));
    }
}
