<?php

namespace App;

add_action('widgets_init', function () {
    register_widget(new Widgets\About);
    register_widget(new Widgets\ContactDetails);
    register_widget(new Widgets\CtaBlock);
    register_widget(new Widgets\LatestPosts);
    register_widget(new Widgets\Newsletter);
});
