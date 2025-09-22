@php
$careers_3_image = carbon_get_post_meta(get_the_ID(), 'careers_3_image');
$careers_3_title = carbon_get_post_meta(get_the_ID(), 'careers_3_title');
$careers_3_description = carbon_get_post_meta(get_the_ID(), 'careers_3_description');
@endphp

<div class="section3">
    <div>
        <div data-aos="fade-right">
            <h2>{!! bold_text($careers_3_title) !!}</h2>
            {!! wpautop($careers_3_description) !!}
        </div>
        <img src="{{ $careers_3_image }}" alt="" data-aos="fade-left" data-aos-offset="300">
    </div>
</div>
