<section
    class="content-section {{ !isset($block['show_emblem_bg']) || (isset($block['show_emblem_bg']) && $block['show_emblem_bg']) ? 'bg-right-emblem' : '' }} "
    style="{{ getCustomStyles($block) }}">
    @if (isset($block['show_top_curve']) && $block['show_top_curve'])
        <img src="@asset('images/path.png')" class="path path-top" alt="">
    @endif

    @if (!isset($block['show_bottom_curve']) || (isset($block['show_bottom_curve']) && $block['show_bottom_curve']))
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif

    <div>
        <div class="capabilities">
            <div>
                <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                    <h2>{!! bold_text($block['title']) !!}</h2>
                    <div>{!! wpautop($block['cap_description']) !!}</div>
                </div>
                <div class="items" data-aos="fade-up">
                    @foreach ($block['cap_items'] as $item)
                        <div class="item">
                            <img src="{{ carbon_get_theme_option('general_alt_logo') }}" alt="">
                            {!! wpautop($item['text']) !!}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
