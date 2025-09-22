@php
$careers_2_title = carbon_get_post_meta(get_the_ID(), 'careers_2_title');
$careers_2_subtitle = carbon_get_post_meta(get_the_ID(), 'careers_2_subtitle');
$careers_2_items = carbon_get_post_meta(get_the_ID(), 'careers_2_items');
@endphp

<div class="section2">
    <div>
        <div class="w-full" data-aos="fade-up">
            <div class="max-w-2xl mx-auto">
                <h2>{!! bold_text($careers_2_title) !!}</h2>
                <p>{{ $careers_2_subtitle }}</p>
            </div>
        </div>

        <div class="items" data-aos="fade-up">
            @foreach ($careers_2_items as $item)
                <div class="item">
                    <img src="{{ $item['image'] }}" alt="">
                    <h2>{{ $item['name'] }}</h2>
                    <p>{{ $item['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
