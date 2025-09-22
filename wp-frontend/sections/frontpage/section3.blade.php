@php
    $frontpage_3_title = carbon_get_post_meta(get_the_ID(), 'frontpage_3_title');
    $frontpage_3_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_3_subtitle');
    $frontpage_3_thumb = carbon_get_post_meta(get_the_ID(), 'frontpage_3_thumb');
    $frontpage_3_video_type = carbon_get_post_meta(get_the_ID(), 'frontpage_3_video_type');
    $frontpage_3_video = carbon_get_post_meta(get_the_ID(), "frontpage_3_video_$frontpage_3_video_type");
@endphp

<div class="section3">
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_3_title) !!}</h2>
            <p>{{ $frontpage_3_subtitle }}</p>
        </div>
        <a href="{{ $frontpage_3_video }}" class="glightbox home-video btn-play play-center" data-gallery="home-video">
            <img src="{{ $frontpage_3_thumb }}" alt="image" />
        </a>
    </div>
</div>
