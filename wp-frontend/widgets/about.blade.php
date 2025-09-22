{!! $args['before_title'] . bold_text($instance['about_title']) . $args['after_title'] !!}

<div class="flex items-center gap-[10px] my-[24px]">
    <img src="{{ $instance['about_image'] }}"
        class="aspect-square rounded-full border border-primary-light border-solid p-[2px] max-w-[30%]" alt="">

    <div>
        <p class="text-primary-light font-bold m-0 text-[16px] uppercase">{{ $instance['about_name'] }}</p>
        <p class="text-copy-dark opacity-[.5] m-0 text-[14px]">{{ $instance['about_role'] }}</p>
    </div>
</div>

<p class="text-copy-dark text-[14px]">{{ $instance['about_description'] }}</p>

@if ($instance['about_show_social_links'])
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
