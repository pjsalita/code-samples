@php
    $frontpage_7_title = carbon_get_post_meta(get_the_ID(), 'frontpage_7_title');
    $frontpage_7_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_7_subtitle');
    $frontpage_7_items = carbon_get_post_meta(get_the_ID(), 'frontpage_7_items');
    $secondRowCount = count($frontpage_7_items) < 8 ? 4 : ceil(count($frontpage_7_items) / 2);
    $faq_items = carbon_get_post_meta(get_the_ID(), 'faq_items');
@endphp

<div class="section7">
    <img src="@asset('images/path.png')" class="path path-top-reverse" alt="">
    @if (!count($faq_items))
        <img src="@asset('images/path.png')" class="path path-bottom-reverse" alt="">
    @endif
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_7_title) !!}</h2>
            <p>{{ $frontpage_7_subtitle }}</p>
        </div>

        <div class="slider relative max-w-full" data-aos="fade-up">
            <div class="swiper partners-slider">
                <div class="swiper-wrapper">
                    @foreach ($frontpage_7_items as $key => $item)
                        <div class="swiper-slide">
                            <div class="partner">
                                <img src="{{ $item['image'] }}" alt="">

                                <div
                                    class="partner-details {{ $key + 1 > $secondRowCount ? 'partner-bottom' : 'partner-top' }}">
                                    <div class="img">
                                        <img src="{{ $item['image'] }}" alt="">
                                    </div>
                                    @if (!empty($item['link']))
                                        <a href="{{ $item['link'] }}" class="name stretched-link" target="_blank">
                                            {{ $item['name'] }}
                                        </a>
                                    @else
                                        <p class="name">{{ $item['name'] }}</p>
                                    @endif
                                    <p class="description">{{ $item['description'] }}</p>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="partners-slider-pagination swiper-pagination"></div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        new Swiper('.partners-slider', {
            loop: false,
            spaceBetween: 10,
            pagination: {
                el: '.partners-slider-pagination',
                type: 'bullets',
                clickable: true
            },
            breakpoints: {
                961: {
                    slidesPerView: 4,
                    grid: {
                        rows: 2,
                        fill: "row"
                    },
                },
                768: {
                    slidesPerView: 2,
                    grid: {
                        rows: 2,
                        fill: "row"
                    },
                },
                320: {
                    slidesPerView: 1,
                    grid: {
                        rows: 2,
                        fill: "row"
                    },
                },
            },
        });
    </script>
@endpush
