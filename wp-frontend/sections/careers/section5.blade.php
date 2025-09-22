@php
$careers_5_image = carbon_get_post_meta(get_the_ID(), 'careers_5_image');
$careers_5_title = carbon_get_post_meta(get_the_ID(), 'careers_5_title');
$careers_5_description = carbon_get_post_meta(get_the_ID(), 'careers_5_description');
@endphp

<div class="section5">
    <div>
        <div data-aos="fade-up">
            <img src="@asset('images/emblem.png')" alt="">
            <h2>{!! bold_text($careers_5_title) !!}</h2>
            {!! wpautop($careers_5_description) !!}
        </div>
        <img src="{{ $careers_5_image }}" class="image" alt="" data-aos="fade-up">
    </div>
</div>
