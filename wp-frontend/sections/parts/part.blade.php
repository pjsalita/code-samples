<div class="section-offers {{ $key % 2 ? 'bg-light' : 'bg-white' }}">
    <div>
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($part['title']) !!}</h2>
            <p>{!! $part['description'] !!}</p>
        </div>

        <div class="items-wrapper">
            <div class="items" data-aos="fade-up">
                @if ($part['items_type'] === 'static')
                    @foreach ($part['items'] as $item)
                        <div class="item">
                            @if ($item['name'])
                                <h3 class="title">{{ $item['name'] }}</h3>
                            @endif
                            {!! wpautop($item['content']) !!}
                        </div>
                    @endforeach
                @elseif($part['items_type'] === 'static_with_image')
                    @foreach ($part['items_with_image'] as $item)
                        <div class="item-image min-h-[200px] {{ !empty($even) ? '!m-0 !top-0' : '' }}"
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
                    @foreach ($part['links'] as $item)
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
