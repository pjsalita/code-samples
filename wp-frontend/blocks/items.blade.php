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
                <div>{!! wpautop($block['items_description']) !!}</div>
            </div>

            <div class="section-items-wrapper">
                <div class="items" data-aos="fade-up">
                    @if ($block['items_type'] === 'static')
                        @foreach ($block['items_items'] as $item)
                            <div class="item">
                                @if ($item['name'])
                                    <h3 class="title">{{ $item['name'] }}</h3>
                                @endif
                                {!! wpautop($item['content']) !!}
                            </div>
                        @endforeach
                    @elseif($block['items_type'] === 'static_with_image')
                        @foreach ($block['items_items_with_image'] as $item)
                            <div class="item-image min-h-[200px] {{ empty($block['items_alternating_position']) ? '!m-0 !top-0' : '' }}"
                                style="background-image: url('{{ $item['image'] }}')">
                                @if (!empty($item['icon']))
                                    <img src="{{ $item['icon'] }}" alt="">
                                @endif
                                @if ($item['name'])
                                    <p>{{ $item['name'] }}</p>
                                @endif
                                @if (!empty($item['content']))
                                    <div class="font-normal">
                                        {!! wpautop($item['content']) !!}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        @foreach ($block['items_links'] as $item)
                            @php($postItem = get_post($item['id']))
                            <div class="item text-center !pt-[20px]">
                                <a href="{{ get_permalink($postItem) }}" class="stretched-link title">
                                    {{ $postItem->post_title }}
                                </a>
                                {!! get_the_post_thumbnail($postItem) !!}
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
