@php
    $faq_title = carbon_get_post_meta(get_the_ID(), 'faq_title');
    $faq_description = carbon_get_post_meta(get_the_ID(), 'faq_description');
    $faq_items = carbon_get_post_meta(get_the_ID(), 'faq_items');
@endphp

@if (count($faq_items))
    <div class="faqs">
        @if (isset($show_path) && $show_path)
            <img src="@asset('images/path.png')" class="path path-bottom-reverse" alt="">
        @endif
        <div>
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2>{!! bold_text($faq_title) !!}</h2>
                <p>{{ $faq_description }}</p>
            </div>
            <div>
                @include('components.accordion', ['items' => $faq_items])
            </div>
        </div>
    </div>
@endif
