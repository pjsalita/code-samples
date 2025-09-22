@php
$about_1_image = carbon_get_post_meta(get_the_ID(), 'about_1_image');
$about_1_title = carbon_get_post_meta(get_the_ID(), 'about_1_title');
$about_1_description = carbon_get_post_meta(get_the_ID(), 'about_1_description');
@endphp

@include('components.general-block', [
    'contentImage' => $about_1_image,
    'contentTitle' => $about_1_title,
    'contentDescription' => $about_1_description,
])
