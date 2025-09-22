@php
    $repairs_2_title = carbon_get_post_meta(get_the_ID(), 'repairs_2_title');
    $repairs_2_subtitle = carbon_get_post_meta(get_the_ID(), 'repairs_2_subtitle');
    $repairs_2_items = carbon_get_post_meta(get_the_ID(), 'repairs_2_items');
    $general_alt_logo = carbon_get_theme_option('general_alt_logo');
@endphp

@if ($repairs_2_title || $repairs_2_subtitle || count($repairs_2_items))
    <div class="section2">
        <div>
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($repairs_2_title) !!}</h2>
                <p>{{ $repairs_2_subtitle }}</p>
            </div>

            <div class="items" data-aos="fade-up">
                @foreach ($repairs_2_items as $item)
                    <div class="item">
                        <img src="{{ $general_alt_logo }}" alt="">
                        {!! wpautop($item['text']) !!}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
