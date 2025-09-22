<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class CareerItemFields
{
    public function __construct()
    {
        add_action('carbon_fields_register_fields', [$this, 'register']);
    }

    public function register()
    {
        Container::make('post_meta', 'Career Options')
            ->where('post_type', '=', 'careers')
            ->add_fields([
                Field::make('text', 'career_department', 'Department')->set_width(50),
                Field::make('text', 'career_status', 'Status')->set_width(50),
                Field::make('text', 'career_address', 'Address')->set_width(33),
                Field::make('text', 'career_requisition_id', 'Requisition ID')->set_width(33),
                Field::make('text', 'career_link', 'Application Link')->set_width(33),
            ]);
    }
}
