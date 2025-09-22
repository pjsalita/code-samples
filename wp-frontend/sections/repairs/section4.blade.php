@php
$repairs_4_title = carbon_get_post_meta(get_the_ID(), 'repairs_4_title');
$repairs_4_subtitle = carbon_get_post_meta(get_the_ID(), 'repairs_4_subtitle');
$repairs_4_items = carbon_get_post_meta(get_the_ID(), 'repairs_4_items');
@endphp

<div class="section4">
    <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    <div>
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($repairs_4_title) !!}</h2>
            <p>{{ $repairs_4_subtitle }}</p>
        </div>

        <div class="items" data-aos="fade-up">
            @foreach ($repairs_4_items as $item)
                <div class="item">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                </div>
            @endforeach
        </div>
    </div>
</div>
