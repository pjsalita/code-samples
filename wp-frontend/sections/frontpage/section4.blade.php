@php
$frontpage_4_title = carbon_get_post_meta(get_the_ID(), 'frontpage_4_title');
$frontpage_4_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_4_subtitle');
$frontpage_4_items = carbon_get_post_meta(get_the_ID(), 'frontpage_4_items');
@endphp

<div class="section4">
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_4_title) !!}</h2>
            <p>{{ $frontpage_4_subtitle }}</p>
        </div>

        <div class="flex flex-wrap" data-aos="fade-up">
            @foreach ($frontpage_4_items as $item)
                <div class="item">
                    <img src="{{ $item['image'] }}" alt="">
                    <h3>{{ $item['name'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
