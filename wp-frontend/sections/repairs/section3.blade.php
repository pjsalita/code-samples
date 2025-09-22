@php
    $repairs_3_title = carbon_get_post_meta(get_the_ID(), 'repairs_3_title');
    $repairs_3_content = carbon_get_post_meta(get_the_ID(), 'repairs_3_content');
    $repairs_3_image = carbon_get_post_meta(get_the_ID(), 'repairs_3_image');
@endphp

@if ($repairs_3_title || $repairs_3_content)
    <div class="section3">
        <div>
            <div data-aos="fade-up" class="z-[2]">
                <h2>{!! bold_text($repairs_3_title) !!}</h2>
                {!! wpautop($repairs_3_content) !!}
            </div>
            <div class="relative z-[1]">
                <img src="{{ $repairs_3_image }}" alt="" data-aos="fade-up" class="offset-image">
                <img src="{{ $repairs_3_image }}" alt="" data-aos="fade-up" class="invisible">
            </div>
        </div>
    </div>
@endif
