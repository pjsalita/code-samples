@php
$about_2_image = carbon_get_post_meta(get_the_ID(), 'about_2_image');
$about_2_title = carbon_get_post_meta(get_the_ID(), 'about_2_title');
$about_2_description = carbon_get_post_meta(get_the_ID(), 'about_2_description');
@endphp

<div class="section2">
    <div>
        <div data-aos="fade-up">
            <h2>{!! bold_text($about_2_title) !!}</h2>
            {!! wpautop($about_2_description) !!}
        </div>
        <img src="{{ $about_2_image }}" alt="" data-aos="fade-up">
    </div>
</div>
