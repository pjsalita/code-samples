@if ($singleImageBanner)
    <div class="banner-single">
        <div style="{{ "background-image:url('$banner_image')" }}"></div>
    </div>
@elseif (!$noBanner)
    <div class="banner"
        style="{{ $banner_slider && $banner_slider_alias ? 'padding-bottom: 0;' : "background-image:url('$banner_image')" }}">
        @if ($banner_slider && $banner_slider_alias)
            <div class="relative z-[2]">
                {!! do_shortcode("[rev_slider alias='$banner_slider_alias'][/rev_slider]") !!}
            </div>
        @else
            <div class="banner-title">
                <div>
                    <h1>{!! $title !!}</h1>

                    @if ($banner_button_text && $banner_button_link)
                        <a href="{{ $banner_button_link }}" data-aos="fade-up"
                            class="btn btn-pill bg-primary-light hover:bg-primary hover:text-white">
                            {{ $banner_button_text }}
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if ($banner_social_links === 'yes')
            <ul class='banner-social-links'>
                @foreach (carbon_get_theme_option('social_links') as $social)
                    <li>
                        <a href="{{ $social['link'] }}" target="_blank">
                            <i class="{{ $social['icon'] }}"></i>
                        </a>
                    </li>
                @endforeach
                <li class="flex flex-col justify-center items-center text-gray text-[10px] gap-[15px]">
                    <div class="border-gray border-l-[2px] border-solid h-[80px] w-[2px] m-auto"></div>
                    <p class="scroller">Scroll Down</p>
                    <button class="scroll-arrow"></button>
                </li>
            </ul>
        @endif
    </div>
@endif
