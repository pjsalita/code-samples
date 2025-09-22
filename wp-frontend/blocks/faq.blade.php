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
        <div class="w-full">
            <div class="faqs">
                <div>
                    <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                        <h2>{!! bold_text($block['title']) !!}</h2>
                        <p>{{ $block['faq_description'] }}</p>
                    </div>
                    <div>
                        @include('components.accordion', ['items' => $block['faq_items']])
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
