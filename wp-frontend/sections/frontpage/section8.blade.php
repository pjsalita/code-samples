@php
    $frontpage_8_title = carbon_get_post_meta(get_the_ID(), 'frontpage_8_title');
    $frontpage_8_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_8_subtitle');
    $frontpage_8_addresses = carbon_get_post_meta(get_the_ID(), 'frontpage_8_addresses');
    $frontpage_8_phone = carbon_get_post_meta(get_the_ID(), 'frontpage_8_phone');
    $frontpage_8_email = carbon_get_post_meta(get_the_ID(), 'frontpage_8_email');
    $frontpage_8_cf7_id = carbon_get_post_meta(get_the_ID(), 'frontpage_8_cf7_id');
    $social_links = carbon_get_theme_option('social_links');
@endphp

<div class="section8">
    <div>
        <div class="w-full lg:w-1/2 mb-[50px]" data-aos="fade-up">
            <p class="m-0 uppercase tracking-[.2em]">{!! bold_text($frontpage_8_title) !!}</p>
            <p class="text-[70px] leading-[1]">{!! bold_text($frontpage_8_subtitle) !!}</p>
            <hr class="w-[50px] h-[2px] bg-white">
            <div class="contact-item">
                <img src="@asset('images/icon-location.png')" alt="">
                <div>
                    <p class="title">Location</p>
                    @foreach ($frontpage_8_addresses as $item)
                        <p>{{ $item['address'] }}</p>
                    @endforeach
                </div>
            </div>
            <div class="contact-item">
                <img src="@asset('images/icon-phone.png')" alt="">
                <div>
                    <p class="title">Call Us</p>
                    <p><a href="tel:{{ $frontpage_8_phone }}">{{ $frontpage_8_phone }}</a></p>
                </div>
            </div>
            <div class="contact-item">
                <img src="@asset('images/icon-email.png')" alt="">
                <div>
                    <p class="title">Email</p>
                    <p><a href="mailto:{{ $frontpage_8_email }}">{{ $frontpage_8_email }}</a></p>
                </div>
            </div>

            <ul class='social-links'>
                @foreach ($social_links as $social)
                    <li>
                        <a href='{{ $social['link'] }}' target="_blank">
                            <i class='{{ $social['icon'] }}'></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="w-full lg:w-[40%]" data-aos="fade-up">
            {!! do_shortcode("[contact-form-7 id='{$frontpage_8_cf7_id}']") !!}
        </div>
    </div>
</div>
