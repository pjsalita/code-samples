<?php

namespace App\Widgets;

use Carbon_Fields\Widget;
use Carbon_Fields\Field;

class ContactDetails extends Widget
{
    function __construct()
    {
        $this->setup('contact_details_widget', 'Contact Details', 'Displays a block with contact details', [
            Field::make('text', 'contact_details_title', 'Title')->set_default_value('Get In Touch'),
            Field::make('text', 'contact_details_phone', 'Phone')->set_default_value('281-444-3535'),
            Field::make('text', 'contact_details_email', 'Email')->set_default_value('sales@alliedpg.com'),
            Field::make('complex', 'contact_details_addresses', 'Addresses')
                ->add_fields([
                    Field::make('text', 'address1', 'Address')->set_attribute('placeholder', 'eg. 10131 Mills Road'),
                    Field::make('text', 'address2', 'City, State Zip')->set_attribute('placeholder', 'Houston, TX 77070'),
                    Field::make('text', 'link', 'Link')->set_attribute('placeholder', 'eg. https://google.com'),
                ])
                ->set_collapsed(true)
                ->set_header_template("<%- _.truncate(address1, { 'length': 20 }) %>"),
        ]);
    }

    function front_end($args, $instance)
    {
        echo \Roots\view('widgets.contact-details', compact('args', 'instance'));
    }
}
