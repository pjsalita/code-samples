<div class="newsletter">
    {!! $args['before_title'] . bold_text($instance['newsletter_title']) . $args['after_title'] !!}

    <p>{{ $instance['newsletter_description'] }}</p>
    <div>{!! do_shortcode("[contact-form-7 id='{$instance['newsletter_cf7_id']}']") !!}</div>

    @if ($instance['newsletter_show_social_links'])
        @php($social_links = carbon_get_theme_option('social_links'))
        <ul class='social-links'>
            @foreach ($social_links as $social)
                <li>
                    <a href='{{ $social['link'] }}' target="_blank">
                        <i class='{{ $social['icon'] }}'></i>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
