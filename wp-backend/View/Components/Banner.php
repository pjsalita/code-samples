<?php

namespace App\View\Components;

use Roots\Acorn\View\Component;

class Banner extends Component
{
    public $single;
    public $banner_social_links;
    public $banner_type;
    public $banner_slider;
    public $banner_slider_alias;
    public $banner_image;
    public $banner_button_text;
    public $banner_button_link;

    /**
     * Create the component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $id = is_home() ? get_option('page_for_posts') : ((is_search() || is_archive()) ? "" : get_the_ID());
        $this->banner_social_links = carbon_get_post_meta($id, 'banner_social_links');
        $this->banner_type = carbon_get_post_meta($id, 'banner_type');
        $this->banner_slider = $this->banner_type === "slider";
        $this->banner_slider_alias = carbon_get_post_meta($id, 'banner_slider_alias');
        $this->banner_button_text = carbon_get_post_meta($id, 'banner_button_text');
        $this->banner_button_link = carbon_get_post_meta($id, 'banner_button_link');
        $this->banner_image = carbon_get_term_meta(get_queried_object_id(), 'banner_image') ?: carbon_get_post_meta($id, 'banner_image') ?: ($id ? get_the_post_thumbnail_url($id) : "");
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.banner');
    }
}
