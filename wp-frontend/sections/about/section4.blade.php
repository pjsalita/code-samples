@php
$about_4_image = carbon_get_post_meta(get_the_ID(), 'about_4_image');
$about_4_title = carbon_get_post_meta(get_the_ID(), 'about_4_title');
$about_4_description = carbon_get_post_meta(get_the_ID(), 'about_4_description');
@endphp

<div class="section4">
    <div>
        <div data-aos="fade-up">
            <h2>{!! bold_text($about_4_title) !!}</h2>
            {!! wpautop($about_4_description) !!}
        </div>
        <img src="{{ $about_4_image }}" alt="" data-aos="fade-up">
    </div>
</div>
