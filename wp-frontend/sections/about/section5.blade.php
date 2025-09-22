@php
$about_5_image = carbon_get_post_meta(get_the_ID(), 'about_5_image');
$about_5_title = carbon_get_post_meta(get_the_ID(), 'about_5_title');
$about_5_description = carbon_get_post_meta(get_the_ID(), 'about_5_description');
@endphp

<div class="section5">
    <div>
        <img src="{{ $about_5_image }}" alt="" data-aos="fade-up">
        <div data-aos="fade-up">
            <h2>{!! bold_text($about_5_title) !!}</h2>
            {!! wpautop($about_5_description) !!}
        </div>
    </div>
</div>
