@php
    $about_3_image = carbon_get_post_meta(get_the_ID(), 'about_3_image');
    $about_3_title = carbon_get_post_meta(get_the_ID(), 'about_3_title');
    $about_3_description = carbon_get_post_meta(get_the_ID(), 'about_3_description');
    $about_3_video_button = carbon_get_post_meta(get_the_ID(), 'about_3_video_button');
    $about_3_video_type = carbon_get_post_meta(get_the_ID(), 'about_3_video_type');
    $about_3_video = carbon_get_post_meta(get_the_ID(), "about_3_video_$about_3_video_type");
    $about_3_button = carbon_get_post_meta(get_the_ID(), 'about_3_button');
    $about_3_button_type = carbon_get_post_meta(get_the_ID(), 'about_3_button_type');
    $about_3_button_link = carbon_get_post_meta(get_the_ID(), "about_3_button_$about_3_button_type");
    
    if ($about_3_button_type === 'page' && count($about_3_button_link)) {
        $about_3_button_link = get_permalink($about_3_button_link[0]['id']);
    }
@endphp

<div class="section3">
    <div>
        <img src="{{ $about_3_image }}" alt="" data-aos="fade-up">
        <div data-aos="fade-up">
            <h2>{!! bold_text($about_3_title) !!}</h2>
            {!! wpautop($about_3_description) !!}
            <div class="flex items-center gap-[10px]">
                @if (!empty($about_3_button_link))
                    <a href="{{ $about_3_button_link }}"
                        class="btn btn-pill bg-primary hover:bg-primary-light hover:text-white">
                        {{ $about_3_button }}
                    </a>
                @endif
                @if (!empty($about_3_video_button) && !empty($about_3_video))
                    <a class="glightbox btn-play" href="{{ $about_3_video }}">{{ $about_3_video_button }}</a>
                @endif
            </div>
        </div>
    </div>
</div>
