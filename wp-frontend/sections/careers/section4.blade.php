@php
$careers_4_image = carbon_get_post_meta(get_the_ID(), 'careers_4_image');
$careers_4_title = carbon_get_post_meta(get_the_ID(), 'careers_4_title');
$careers_4_description = carbon_get_post_meta(get_the_ID(), 'careers_4_description');
@endphp

<div class="section4">
    <div>
        <img src="{{ $careers_4_image }}" class="image" alt="" data-aos="fade-up">
        <div data-aos="fade-up">
            <h2>{!! bold_text($careers_4_title) !!}</h2>
            {!! wpautop($careers_4_description) !!}
        </div>
    </div>
</div>
