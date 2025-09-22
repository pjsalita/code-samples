@php
$about_6_title = carbon_get_post_meta(get_the_ID(), 'about_6_title');
$about_6_subtitle = carbon_get_post_meta(get_the_ID(), 'about_6_subtitle');
$about_6_items = carbon_get_post_meta(get_the_ID(), 'about_6_items');
@endphp

<div class="section6">
    <img src="@asset('images/path.png')" class="path path-top" alt="">
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($about_6_title) !!}</h2>
        </div>

        <div class="items" data-aos="fade-up">
            @foreach ($about_6_items as $item)
                <div class="item">
                    <img src="{{ $item['image'] }}" class="image" alt="">
                    <p class="name">{{ $item['name'] }}</p>
                    <p class="description">{{ $item['description'] }}</p>
                    <img src="@asset('images/bottom-light.png')" class="item-path" alt="">
                </div>
            @endforeach
        </div>
    </div>
</div>
