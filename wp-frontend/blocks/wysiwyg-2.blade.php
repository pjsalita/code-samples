<section
    class="content-section {{ !isset($block['show_emblem_bg']) || (isset($block['show_emblem_bg']) && $block['show_emblem_bg']) ? 'bg-right-emblem' : '' }} "
    style="{{ getCustomStyles($block) }}">
    @if (isset($block['show_top_curve']) && $block['show_top_curve'])
        <img src="@asset('images/path.png')" class="path path-top" alt="">
    @endif

    @if (!isset($block['show_bottom_curve']) || (isset($block['show_bottom_curve']) && $block['show_bottom_curve']))
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif

    @if ($block['title'])
        <div class="flex !pt-[80px]">
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($block['title']) !!}</h2>
            </div>
        </div>
    @endif

    <div>
        <div class="w-full" data-aos="fade-up" style="color: {{ $block['text_color'] ?: '#0b0f15' }}">
            {!! wpautop($block['left_content']) !!}
        </div>
        <div class="w-full" data-aos="fade-up" style="color: {{ $block['text_color'] ?: '#0b0f15' }}">
            {!! wpautop($block['right_content']) !!}
        </div>
    </div>
</section>
