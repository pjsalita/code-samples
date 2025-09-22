@php
    $page_blocks = carbon_get_post_meta(get_the_ID(), 'page_blocks');
@endphp

@if (get_the_content())
    <article class="{{ implode(' ', get_post_class()) }} relative">
        <div class="entry-summary max-w-7xl m-auto p-[30px]" data-aos="fade-up">
            @php(the_content())
        </div>
    </article>
@endif

@foreach ($page_blocks as $block)
    @include("blocks.{$block['block_type']}", $block)
@endforeach

@include('components.faqs')