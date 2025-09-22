<?php

namespace App\View\Components;

use Roots\Acorn\View\Component;

class Map extends Component
{
    /**
     * The map latitude.
     *
     * @var float
     */
    public $latitude;

    /**
     * The map longitude.
     *
     * @var float
     */
    public $longitude;

    /**
     * The map address.
     *
     * @var float
     */
    public $address;

    /**
     * Create the component instance.
     *
     * @param  float  $latitude
     * @param  float  $longitude
     * @return void
     */
    public function __construct($address = null, $latitude = null, $longitude = null)
    {
        $address = carbon_get_post_meta(get_the_ID(), 'contact_map_address');
        $location = carbon_get_post_meta(get_the_ID(), 'contact_map_location');
        $this->latitude = $latitude ?: $location['lat'];
        $this->longitude = $longitude ?: $location['lng'];
        $this->address = $address ?: $address;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.map');
    }
}
