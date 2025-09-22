@php
$posts = wp_get_recent_posts(
    [
        'post_type' => ['post'],
        'numberposts' => (int) $instance['latest_posts_limit'],
        'post_status' => 'publish',
    ],
    OBJECT,
);
@endphp

<div class="latest-posts">
    {!! $args['before_title'] . bold_text($instance['latest_posts_title']) . $args['after_title'] !!}

    <ul>
        @foreach ($posts as $post)
            <li>
                @if ($instance['latest_posts_show_thumb'])
                    <div class="image">
                        {!! get_the_post_thumbnail($post) !!}
                    </div>
                @endif

                <div class="details">
                    @if ($instance['latest_posts_show_date'] && get_the_date('', $post))
                        <time class="date" datetime="{{ get_post_time('c', true, $post) }}">
                            {{ get_the_date('', $post) }}
                        </time>
                    @endif

                    <a href="{{ get_permalink($post) }}">{{ $post->post_title }}</a>
                </div>
            </li>
        @endforeach
    </ul>
</div>
