@php($post_type = get_post_type())

<article class="{{ implode(' ', get_post_class()) }} relative">
    <header data-aos="fade-up">
        @if ($post_type !== 'page')
            <div class="pager">
                <div class="previous">
                    @if (!get_previous_post_link())
                        <img src="@asset('images/arrow-post-disabled.png')" class="-scale-[1]" />
                    @else
                        {{ previous_post_link('%link', '<img src="' . asset('images/arrow-post.png') . '" class="-scale-[1]"/>') }}
                    @endif
                </div>
                <div class="next">
                    @if (!get_next_post_link())
                        <img src="@asset('images/arrow-post-disabled.png')" />
                    @else
                        {{ next_post_link('%link', '<img src="' . asset('images/arrow-post.png') . '"/>') }}
                    @endif
                </div>
            </div>
        @endif
        <p class="category">Your Power Partner</p>
        {{-- <p class="category">{!! optional(optional(get_the_category())[0])->name !!}</p> --}}
        <h1 class="entry-title">{!! $title !!}</h1>
        @php(get_breadcrumb())
    </header>

    <div class="entry-content" data-aos="fade-up">
        @php(the_content())
    </div>

    @if ($post_type !== 'post' && $post_type !== 'page')
        <p class="text-copy-dark m-0">Filed Under: <a href="{{ get_post_type_archive_link($post_type) }}"
                rel="nofollow">{{ ucwords(get_post_type_object($post_type)->label) }}</a>
        </p>
    @endif

    @if (get_the_category(get_the_ID()))
        <p class="text-copy-dark m-0">Filed Under: @php(the_category(' • '))</p>
    @endif

    <p class="text-copy-dark">{!! get_custom_tags() ? 'Tags: ' . get_custom_tags() : '' !!}</p>

    @if ($post_type !== 'page')
        <div class="pager">
            <div class="previous">{{ previous_post_link('%link', '&laquo; %title') }}</div>
            <div class="next">{{ next_post_link('%link', '%title &raquo;') }}</div>
        </div>
    @endif

    {{-- <footer>
        {!! wp_link_pages([
            'echo' => 0,
            'before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'),
            'after' => '</p></nav>',
        ]) !!}
    </footer> --}}

    {{-- @php(comments_template()) --}}
</article>
