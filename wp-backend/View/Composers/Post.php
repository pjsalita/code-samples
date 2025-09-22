<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Post extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'components.banner',
        'partials.content',
        'partials.content-*',
        'partials.post',
    ];

    /**
     * Data to be passed to view before rendering, but after merging.
     *
     * @return array
     */
    public function override()
    {
        return [
            'title' => bold_text($this->title()),
        ];
    }

    /**
     * Returns the post title.
     *
     * @return string
     */
    public function title()
    {
        if (($banner_title = carbon_get_post_meta(get_the_ID(), 'banner_title')) && !is_archive()) {
            return $banner_title;
        }

        if (is_home()) {
            if ($home = get_option('page_for_posts', true)) {
                return carbon_get_post_meta($home, 'banner_title') ?: bold_first_word(get_the_title($home));
            }

            return bold_first_word(__('Latest Posts', 'sage'));
        }

        if (is_archive()) {
            if (is_post_type_archive()) {
                return bold_first_word(get_the_archive_title());
            }

            return carbon_get_term_meta(get_queried_object_id(), 'banner_title') ?: bold_first_word(get_the_archive_title());
        }

        if (is_search()) {
            return sprintf(
                __('Search Results for <strong>%s</strong>', 'sage'),
                get_search_query()
            );
        }

        if (is_404()) {
            return bold_first_word(__('Not Found', 'sage'));
        }

        return bold_first_word(get_the_title());
    }
}
