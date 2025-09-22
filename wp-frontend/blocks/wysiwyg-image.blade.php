<section
    class="content-section {{ !isset($block['show_emblem_bg']) || (isset($block['show_emblem_bg']) && $block['show_emblem_bg']) ? 'bg-right-emblem' : '' }} "
    style="{{ getCustomStyles($block) }}">
    @if (isset($block['show_top_curve']) && $block['show_top_curve'])
        <img src="@asset('images/path.png')" class="path path-top" alt="">
    @endif

    @if (!isset($block['show_bottom_curve']) || (isset($block['show_bottom_curve']) && $block['show_bottom_curve']))
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif

    @if (isset($block['centered_title']) && $block['centered_title'])
        <div class="flex !pt-[80px]">
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($block['title']) !!}</h2>
            </div>
        </div>
    @endif

    <div>
        @if ($block['image'])
            <img src="{{ $block['image'] }}"
                class="{{ isset($block['image_position']) && $block['image_position'] === 'right' ? 'order-[1] lg:order-[2]' : '' }}"
                alt="" data-aos="fade-up">
        @endif

        <div class="w-full {{ isset($block['image_position']) && $block['image_position'] === 'right' ? 'order-[2] lg:order-[1]' : '' }}"
            data-aos="fade-up">
            @if (!(isset($block['centered_title']) && $block['centered_title']))
                <h2>{!! bold_text($block['title']) !!}</h2>
            @endif
            {!! wpautop($block['content']) !!}
        </div>
    </div>
</section>
