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
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($block['title']) !!}</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 text-dark"
                data-aos="fade-up">
                @foreach ($block['people_items'] as $memberKey => $member)
                    @include('components.team-card', array_merge($member, compact('key', 'memberKey')))
                @endforeach
            </div>
        </div>
    </div>
</section>
