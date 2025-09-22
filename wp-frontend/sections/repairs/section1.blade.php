@php
    $repairs_1_title = carbon_get_post_meta(get_the_ID(), 'repairs_1_title');
    $repairs_1_subtitle = carbon_get_post_meta(get_the_ID(), 'repairs_1_subtitle');
    $repairs_1_image = carbon_get_post_meta(get_the_ID(), 'repairs_1_image');
    $repairs_1_items = carbon_get_post_meta(get_the_ID(), 'repairs_1_items');
    $general_alt_logo = carbon_get_theme_option('general_alt_logo');
@endphp

<div class="section1">
    @if ($repairs_1_image)
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif
    <div class="@if ($repairs_1_image) pb-[100px] @endif">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($repairs_1_title) !!}</h2>
            <p>{{ $repairs_1_subtitle }}</p>
        </div>

        <div class="items-wrapper">
            <div class="items" data-aos="fade-up">
                @foreach ($repairs_1_items as $item)
                    <div class="item">
                        <img src="{{ $item['image'] ?: $general_alt_logo }}" alt="">
                        <h3 class="name">{{ $item['name'] }}</h3>
                        {!! wpautop($item['content']) !!}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if ($repairs_1_image)
    <div class="bg-primary-light w-full">
        <div class="max-w-5xl mx-auto">
            <img src="{{ $repairs_1_image }}" alt=""
                class="max-w-full mx-auto rounded-3xl relative -top-[100px] z-[2]">
        </div>
    </div>
@endif
