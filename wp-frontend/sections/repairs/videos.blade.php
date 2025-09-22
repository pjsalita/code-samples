@php
    $repairs_videos_title = carbon_get_post_meta(get_the_ID(), 'repairs_videos_title');
    $repairs_videos_subtitle = carbon_get_post_meta(get_the_ID(), 'repairs_videos_subtitle');
    $repairs_videos_items = carbon_get_post_meta(get_the_ID(), 'repairs_videos_items');
@endphp

@if (count($repairs_videos_items))
    <div class="section_videos">
        <div>
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($repairs_videos_title) !!}</h2>
                <p>{{ $repairs_videos_subtitle }}</p>
            </div>

            <div class="flex">
                @foreach ($repairs_videos_items as $item)
                    <a href="{{ $item["video_{$item['video_type']}"] }}" class="glightbox tour-video btn-play play-center"
                        data-gallery="tour-video" data-glightbox="title: {{ $item['name'] }}" data-aos="fade-in">
                        <img src="{{ $item['thumb'] }}" alt="image" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif
