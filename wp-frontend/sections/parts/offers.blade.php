@php
    $part_offers_title = carbon_get_post_meta(get_the_ID(), 'part_offers_title');
    $part_offers_subtitle = carbon_get_post_meta(get_the_ID(), 'part_offers_subtitle');
    $part_offers_items = carbon_get_post_meta(get_the_ID(), 'part_offers_items');
@endphp

<div class="section-offers">
    <div>
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($part_offers_title) !!}</h2>
            <p>{{ $part_offers_subtitle }}</p>
        </div>

        <div class="items-wrapper">
            <div class="items" data-aos="fade-up">
                @foreach ($part_offers_items as $item)
                    <div class="item">
                        <h3 class="name">{{ $item['name'] }}</h3>
                        {!! wpautop($item['content']) !!}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
