@php
$frontpage_5_image = carbon_get_post_meta(get_the_ID(), 'frontpage_5_image');
$frontpage_5_title = carbon_get_post_meta(get_the_ID(), 'frontpage_5_title');
$frontpage_5_description = carbon_get_post_meta(get_the_ID(), 'frontpage_5_description');
$frontpage_5_button = carbon_get_post_meta(get_the_ID(), 'frontpage_5_button');
$frontpage_5_button_type = carbon_get_post_meta(get_the_ID(), 'frontpage_5_button_type');
$frontpage_5_button_link = carbon_get_post_meta(get_the_ID(), "frontpage_5_button_$frontpage_5_button_type");

if ($frontpage_5_button_type === 'page' && count($frontpage_5_button_link)) {
    $frontpage_5_button_link = get_permalink($frontpage_5_button_link[0]['id']);
}
@endphp

<div class="section5">
    <div>
        <div class="w-full lg:w-1/2" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_5_title) !!}</h2>
            {!! wpautop($frontpage_5_description) !!}
            <a href="{{ $frontpage_5_button_link }}" class="btn">{{ $frontpage_5_button }}</a>
        </div>
        <div class="w-full" data-aos="fade-up">
            <img src="{{ $frontpage_5_image }}" class="max-w-full" alt="">
        </div>
    </div>
</div>
