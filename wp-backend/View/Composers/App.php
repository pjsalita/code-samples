<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'siteName' => $this->siteName(),
            'singleImageBanner' => $this->singleImageBanner(),
            'noBanner' => $this->noBanner(),
        ];
    }

    /**
     * Returns the site name.
     *
     * @return string
     */
    public function siteName()
    {
        return get_bloginfo('name', 'display');
    }

    public function singleImageBanner()
    {
        $id = is_home() ? get_option('page_for_posts') : ((is_search() || is_archive()) ? "" : get_the_ID());
        return carbon_get_post_meta($id, 'banner_type') === "single" || is_singular('post');
    }

    public function noBanner()
    {
        $id = is_home() ? get_option('page_for_posts') : ((is_search() || is_archive()) ? "" : get_the_ID());
        return (carbon_get_post_meta($id, 'banner_type') === "none") || (get_post_type() === 'post' && is_single());
    }
}
