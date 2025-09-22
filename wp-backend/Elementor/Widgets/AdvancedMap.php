<?php

namespace App\Elementor\Widgets;

use \Elementor\Controls_Manager;
use function Roots\view;

class AdvancedMap extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'advanced-map';
    }

    public function get_title()
    {
        return 'Advanced Map';
    }

    public function get_icon()
    {
        return ' eicon-google-maps';
    }

    public function get_categories()
    {
        return ['bluecore-modules'];
    }

    protected function register_controls()
    {
        $this->start_controls_section('wysiwyg_content_section', [
            'label' => 'Map',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('zoom', [
            'label' => 'Zoom',
            'label_block' => true,
            'size_units' => ['%'],
            'default' => [
                'unit' => '%',
                'size' => 10,
            ],
            'type' => Controls_Manager::SLIDER,
        ]);

        $this->add_control('height', [
            'label' => 'Height',
            'label_block' => true,
            'size_units' => ['px'],
            'default' => [
                'unit' => 'px',
                'size' => 500,
            ],
            'type' => Controls_Manager::SLIDER,
        ]);

        $this->add_control(
            'items',
            [
                'label' => 'Map Items',
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'name',
                        'label' => 'Name',
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Map Item',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'type',
                        'label' => 'Type',
                        'type' => Controls_Manager::SELECT,
                        'label_block' => true,
                        'default' => 'address',
                        'options' => [
                            'address' => 'Address',
                            'coordinates' => 'Coordinates',
                        ],
                    ],
                    [
                        'name' => 'address',
                        'label' => 'Address',
                        'type' => Controls_Manager::TEXT,
                        'label_block' => true,
                        'condition' => [
                            'type' => 'address',
                        ],
                    ],
                    [
                        'name' => 'latitude',
                        'label' => 'Latitude',
                        'type' => Controls_Manager::TEXT,
                        'label_block' => true,
                        'condition' => [
                            'type' => 'coordinates',
                        ],
                    ],
                    [
                        'name' => 'longitude',
                        'label' => 'Longitude',
                        'type' => Controls_Manager::TEXT,
                        'label_block' => true,
                        'condition' => [
                            'type' => 'coordinates',
                        ],
                    ],
                    [
                        'name' => 'icon',
                        'label' => 'Map Icon',
                        'type' => Controls_Manager::MEDIA,
                    ],
                ],
                'title_field' => '{{{ name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $data = $this->get_settings_for_display();
        $zoom = $data['zoom'];
        $height = $data['height'];
        $items = $data['items'];
        $api_key = carbon_get_theme_option('general_gmap_api_key');
        $id = $this->get_id();

        echo view('elementor.advanced-map', compact(
            'id',
            'zoom',
            'height',
            'items',
            'api_key',
        ));
    }
}
