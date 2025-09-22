@php
$careers_1_image = carbon_get_post_meta(get_the_ID(), 'careers_1_image');
$careers_1_title = carbon_get_post_meta(get_the_ID(), 'careers_1_title');
$careers_1_description = carbon_get_post_meta(get_the_ID(), 'careers_1_description');
@endphp

@include('components.general-block', [
    'contentImage' => $careers_1_image,
    'contentTitle' => $careers_1_title,
    'contentDescription' => $careers_1_description,
    'showEmblem' => false,
])
