<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class SectionBlocksFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        $container = Container::make('post_meta', 'Section Blocks')
            ->where('post_template', 'IN', [
                'templates/sections.blade.php',
                'templates/solutions/services.blade.php',
                'templates/solutions/repairs.blade.php',
                'templates/technology/upgrades.blade.php',
            ]);

        $template = get_post_meta($_GET['post'] ?? $_POST['post_ID'] ?? false, '_wp_page_template', true);

        if ($template === 'templates/solutions/repairs.blade.php') {
            $container->add_fields([Field::make('checkbox', 'sections_on_bottom', 'Add sections on bottom')]);
        }

        $container->add_fields([
            Field::make('complex', 'sections', 'Sections')
                ->add_fields([
                    Field::make('text', 'title', 'Title')->set_help_text('Use **double asterisk** to <strong>bold</strong> text.'),
                    Field::make('rich_text', 'description', 'Description'),
                    Field::make('image', 'image', 'Image')->set_value_type('url'),
                    Field::make('radio', 'image_position', 'Image Position')
                        ->set_options([
                            'left' => "Left",
                            'right' => 'Right',
                            // 'center' => "Center",
                        ])
                        ->set_width(50),
                    Field::make('radio', 'bg_color', 'Background Color')
                        ->set_options([
                            'white' => 'White',
                            'light' => "Light",
                        ])
                        ->set_width(50),
                    Field::make('checkbox', 'centered_title', 'Centered Title')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_top_curve', 'Show Top Curve')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_bottom_curve', 'Show Bottom Curve')->set_width(25)->set_option_value('yes'),
                    Field::make('checkbox', 'show_emblem_bg', 'Show Emblem Background')->set_width(25)->set_option_value('yes')
                ])
                ->set_layout('tabbed-vertical')
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(title, { 'length': 20 }) %>"),
        ]);
    }
}
