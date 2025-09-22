@php
    $parts_featured_images = carbon_get_post_meta(get_the_ID(), 'parts_featured_images');
@endphp

@if ($parts_featured_images)
    <div class="section-featured-images">
        <div class="flex gap-[10px] max-w-7xl mx-auto">
            @foreach ($parts_featured_images as $item)
                <a href="{{ $item['image'] }}" class="glightbox featured-images" data-gallery="featured-images">
                    <img src="{{ $item['image'] }}" alt="image" />
                </a>
            @endforeach
        </div>
    </div>
@endif
