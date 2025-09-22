@php
$frontpage_1_image = carbon_get_post_meta(get_the_ID(), 'frontpage_1_image');
$frontpage_1_title = carbon_get_post_meta(get_the_ID(), 'frontpage_1_title');
$frontpage_1_title_tag = carbon_get_post_meta(get_the_ID(), 'frontpage_1_title_tag');
$frontpage_1_description = carbon_get_post_meta(get_the_ID(), 'frontpage_1_description');
$frontpage_1_button = carbon_get_post_meta(get_the_ID(), 'frontpage_1_button');
$frontpage_1_button_type = carbon_get_post_meta(get_the_ID(), 'frontpage_1_button_type');
$frontpage_1_button_link = carbon_get_post_meta(get_the_ID(), "frontpage_1_button_$frontpage_1_button_type");

if ($frontpage_1_button_type === 'page' && count($frontpage_1_button_link)) {
    $frontpage_1_button_link = get_permalink($frontpage_1_button_link[0]['id']);
}
@endphp

@include('components.general-block', [
    'contentImage' => $frontpage_1_image,
    'contentTitle' => $frontpage_1_title,
    'contentTitleTag' => $frontpage_1_title_tag,
    'contentDescription' => $frontpage_1_description,
    'contentButtonLink' => $frontpage_1_button_link,
    'contentButton' => $frontpage_1_button,
])
