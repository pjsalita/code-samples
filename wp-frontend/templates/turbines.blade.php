{{-- //
  Template Name: Turbines Template
  Template Post Type: solutions, technology, post
// --}}

@extends('layouts.app')

@php
    $features = carbon_get_post_meta(get_the_ID(), 'turbine_features_items');
@endphp

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="turbines">
            @include('partials.breadcrumbs')
            @include('partials.content-turbines', ['text_align' => carbon_get_post_meta(get_the_ID(), 'turbine_intro_alignment')])

            @foreach ($features as $index => $feature)
                <div class="bg-light {{ $loop->last ? 'pb-[150px]' : 'pb-[50px]' }}">
                    <div class="text-center max-w-3xl mx-auto {{ $loop->first ? 'pt-[200px]' : '' }} px-[20px]">
                        <h2 class="mb-2 leading-tight" data-aos="fade-up">{!! bold_text($feature['heading']) !!}</h2>
                        <h3 class="font-bold text-3xl" data-aos="fade-up">{!! $feature['subheading'] !!}</h3>
                        @if (!$feature['click_image'])
                            <p class="text-gray" data-aos="fade-up">{!! $feature['description'] !!}</p>
                        @endif
                    </div>

                    @if ($feature['click_image'])
                        <div class="flex items-start justify-center gap-4" data-aos="fade-up">
                            @foreach ($feature['items'] as $key => $item)
                                <div class="feat-img {{ !$loop->first ? 'opacity-75' : '' }} hover:opacity-100" data-feat="{{ $index }}-{{ $key }}" onclick="showText('{{ $index }}-{{ $key }}')">
                                    <img src="{{ $item['image'] }}" alt="" class="max-w-[150px] w-full h-auto cursor-pointer">
                                </div>
                            @endforeach
                        </div>

                        <div class="mx-auto my-[20px] max-w-5xl px-[30px] text-gray">
                            @foreach ($feature['items'] as $key => $item)
                                <div id="{{ $index }}-{{ $key }}" class="feat-item {{ !$loop->first ? 'hidden' : '' }} w-full h-full text-center" data-aos="fade-in">
                                    <div class="w-full">
                                        <h2 class="m-0 !text-2xl text-primary-light font-bold">{!! bold_text($item['title']) !!}</h2>
                                        <div class="text-gray">
                                            {!! wpautop($item['description']) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        @foreach ($feature['items'] as $key => $item)
                            <div class="content-section bg-light">
                                <div class="!max-w-5xl">
                                    @if ($item['image'])
                                        <div
                                            class="image-round-brand max-w-full w-[400px] lg:w-[500px] xl:w-[650px] z-[2] {{ isset($item['image_position']) && $item['image_position'] === 'right' ? 'order-[1] lg:order-[2]' : '' }}">
                                            <img src="{{ $item['image'] }}" class="border-light" alt=""
                                                data-aos="fade-in">
                                        </div>
                                    @endif

                                    <div class="w-full {{ isset($item['image_position']) && $item['image_position'] === 'right' ? 'order-[2] lg:order-[1]' : '' }}"
                                        data-aos="fade-up">
                                        <h2 class="m-0 !text-2xl text-primary-light font-bold">{!! bold_text($item['title']) !!}</h2>
                                        <div class="text-gray">
                                            {!! wpautop($item['description']) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if (!empty($feature['bottom_description']) && $feature['click_image'])
                        <div class="mx-auto my-[50px] max-w-5xl px-[30px]">
                            <p class="text-gray" data-aos="fade-up">{!! $feature['description'] !!}</p>
                        </div>
                    @endif


                    @if (!empty($feature['bottom_description']))
                        <div class="mx-auto my-[50px] max-w-5xl px-[30px] text-gray" data-aos="fade-up">
                            {!! $feature['bottom_description'] !!}
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="bg-white relative mb-[150px]">
                <img src="@asset('images/path.png')" class="path path-top path-top-reverse" alt="">

                <img src="@asset('images/path.png')" class="path path-bottom path-bottom-reverse" alt="">

                <div class="mx-auto max-w-5xl pb-12">
                    <div class="text-center max-w-3xl mx-auto">
                        <h2 class="mb-2 leading-tight" data-aos="fade-up">{!! bold_text(carbon_get_post_meta(get_the_ID(), 'turbine_reading_heading')) !!}</h2>
                        <h3 class="font-bold text-3xl" data-aos="fade-up">{!! carbon_get_post_meta(get_the_ID(), 'turbine_reading_subheading') !!}</h3>
                        <p class="text-gray px-8" data-aos="fade-up">{!! carbon_get_post_meta(get_the_ID(), 'turbine_reading_description') !!}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3">
                        @foreach (carbon_get_post_meta(get_the_ID(), 'turbine_reading_items') as $key => $item)
                            <div class="col-auto text-center py-8 px-16" data-aos="fade-up">
                                <h2 class="mb-4 !text-2xl text-black font-bold">{!! bold_text($item['title']) !!}</h2>
                                <a href="{{ $item['link'] }}" class="btn">
                                    {!! $item['link_text'] !!}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative text-center text-white bg-cover flex items-center justify-center min-h-[50vh] py-12"
                    style="background-image: url('{{ carbon_get_post_meta(get_the_ID(), 'turbine_contact_bg_image') }}')">
                    <div>
                        <h2 class="mb-4" data-aos="fade-up">{!! bold_text(carbon_get_post_meta(get_the_ID(), 'turbine_contact_heading')) !!}</h2>
                        <p class="font-bold text-3xl mb-10" data-aos="fade-up">{!! carbon_get_post_meta(get_the_ID(), 'turbine_contact_description') !!}</p>
                        <div>
                            <a href="{{ carbon_get_post_meta(get_the_ID(), 'turbine_contact_link') }}" class="btn"
                                data-aos="fade-up">
                                {!! carbon_get_post_meta(get_the_ID(), 'turbine_contact_link_text') !!}
                                <i class="fa fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mx-auto max-w-5xl py-12">
                    <div class="text-center max-w-3xl mx-auto">
                        <h2 class="mb-2 leading-tight" data-aos="fade-up">{!! bold_text(carbon_get_post_meta(get_the_ID(), 'turbine_services_heading')) !!}</h2>
                        <h3 class="font-bold text-3xl" data-aos="fade-up">{!! carbon_get_post_meta(get_the_ID(), 'turbine_services_subheading') !!}</h3>
                        <p class="text-gray px-8" data-aos="fade-up">{!! carbon_get_post_meta(get_the_ID(), 'turbine_services_description') !!}</p>
                    </div>

                    <div class="max-w-full m-auto text-center">
                        <div class="slider relative px-[50px] mt-[45px]" data-aos="fade-up">
                            <div class="swiper services-slider">
                                <div class="swiper-wrapper">
                                    @foreach (carbon_get_post_meta(get_the_ID(), 'turbine_services_items') as $item)
                                        <div class="swiper-slide flex !h-auto">
                                            <div class="p-[10px] relative">
                                                <img src="{{ $item['image'] }}" alt=""
                                                    class="rounded-full w-full aspect-square object-cover mb-[24px]">
                                                <a href="{{ $item['link'] }}" class="font-bold text-2xl mb-[10px]">
                                                    {!! $item['title'] !!}
                                                </a>
                                                <p class="text-gray text-sm px-[5px] mb-[15px]">
                                                    {!! wp_trim_words($item['description'], 20) !!}
                                                </p>
                                                <a href="{{ $item['link'] }}" class="font-bold">
                                                    {!! $item['link_text'] !!}
                                                    <i class="fa fa-arrow-right text-primary-light"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="services-slider-button-prev swiper-button-prev"></div>
                            <div class="services-slider-button-next swiper-button-next"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endwhile
@endsection

@push('scripts')
    <script>
        new Swiper('.services-slider', {
            loop: true,
            spaceBetween: 30,
            navigation: {
                nextEl: '.services-slider-button-next',
                prevEl: '.services-slider-button-prev',
            },
            breakpoints: {
                961: {
                    slidesPerView: 3
                },
                768: {
                    slidesPerView: 3
                },
                425: {
                    slidesPerView: 1
                },
            },
        });

        function showText(id) {
            document.querySelectorAll('.feat-img').forEach(e => e.classList.add('opacity-75'));
            document.querySelector('[data-feat="' + id + '"]')?.classList.remove('opacity-75');
            document.querySelectorAll('.feat-item').forEach(e => (e.classList.add('hidden'), e.classList.remove('aos-animate')));
            document.getElementById(id).classList.remove('hidden');
            setTimeout(() => {
              document.getElementById(id).classList.add('aos-animate');
            }, 100);
        }
    </script>
@endpush
