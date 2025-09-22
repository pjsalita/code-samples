@php
$careers_6_title = carbon_get_post_meta(get_the_ID(), 'careers_6_title');
$careers_6_subtitle = carbon_get_post_meta(get_the_ID(), 'careers_6_subtitle');
$careers_6_items = carbon_get_post_meta(get_the_ID(), 'careers_6_items');
@endphp

<div class="section6">
    <img src="@asset('images/path.png')" class="path path-top-reverse" alt="">
    <img src="@asset('images/path.png')" class="path path-bottom-reverse" alt="">

    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($careers_6_title) !!}</h2>
            <p>{{ $careers_6_subtitle }}</p>
        </div>

        <div class="flex flex-wrap" data-aos="fade-up">
            @foreach ($careers_6_items as $item)
                <div class="item">
                    <img src="{{ $item['image'] }}" alt="">
                    <h3>{{ $item['name'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
