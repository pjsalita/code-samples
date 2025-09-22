@php
    $frontpage_2_title = carbon_get_post_meta(get_the_ID(), 'frontpage_2_title');
    $frontpage_2_subtitle = carbon_get_post_meta(get_the_ID(), 'frontpage_2_subtitle');
    $frontpage_2_items = carbon_get_post_meta(get_the_ID(), 'frontpage_2_items');
@endphp

<div class="section2">
    <div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($frontpage_2_title) !!}</h2>
            <p>{{ $frontpage_2_subtitle }}</p>
        </div>

        <div class="slider relative max-w-full" data-aos="fade-up">
            <div class="swiper services-slider">
                <div class="swiper-wrapper">
                    @foreach ($frontpage_2_items as $product)
                        <div class="swiper-slide flex !h-auto">
                            <div class="service">
                                {!! get_the_post_thumbnail($product['id']) !!}
                                {{-- <p class="category">{!! strip_tags(get_the_term_list($product['id'], 'products_services_tag')) !!}</p> --}}
                                <a href="{{ get_permalink($product['id']) }}">
                                    {!! get_the_title($product['id']) !!}
                                </a>
                                <p class="description">{!! carbon_get_post_meta($product['id'], 'excerpt') ?: get_the_excerpt($product['id']) !!}</p>
                                <img src="@asset('images/bottom-light.png')" class="item-path" alt="">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="services-slider-button-prev swiper-button-prev"></div>
            <div class="services-slider-button-next swiper-button-next"></div>
            <div class="services-slider-pagination swiper-pagination"></div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        new Swiper('.services-slider', {
            loop: false,
            spaceBetween: 15,
            pagination: {
                el: '.services-slider-pagination',
                type: 'bullets',
                clickable: true
            },
            navigation: {
                nextEl: '.services-slider-button-next',
                prevEl: '.services-slider-button-prev',
            },
            breakpoints: {
                961: {
                    slidesPerView: 4
                },
                768: {
                    slidesPerView: 2
                },
                425: {
                    slidesPerView: 1
                },
            },
        });
    </script>
@endpush
