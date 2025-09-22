@php
    $frontpage_6_title = carbon_get_post_meta(get_the_ID(), 'frontpage_6_title');
    $frontpage_6_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_6_subtitle');
    $frontpage_6_categories = carbon_get_post_meta(get_the_ID(), 'frontpage_6_categories');
    $posts = wp_get_recent_posts(
        [
            'numberposts' => 4,
            'post_status' => 'publish',
            'tax_query' => [
                [
                    'taxonomy' => 'category',
                    'field' => 'id',
                    'terms' => $frontpage_6_categories,
                    'operator' => 'IN',
                ],
            ],
        ],
        OBJECT,
    );
@endphp

<div class="section6">
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_6_title) !!}</h2>
            <p>{{ $frontpage_6_subtitle }}</p>
        </div>

        <div class="blog-posts" data-aos="fade-up">
            @foreach ($posts as $post)
                <div class="post">
                    <div class="image">
                        {!! get_the_post_thumbnail($post) !!}
                    </div>

                    <div class="details">
                        <p class="title">{{ $post->post_title }}</p>
                        <p class="description">{{ get_the_excerpt($post->ID) }}</p>
                        <a href="{{ get_permalink($post) }}">
                            Learn More<i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <img src="@asset('images/bottom-dark.png')" class="item-path" alt="">
                </div>
            @endforeach
        </div>
    </div>
</div>
