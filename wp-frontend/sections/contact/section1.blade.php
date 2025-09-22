@php
$contact_1_title = carbon_get_post_meta(get_the_ID(), 'contact_1_title');
$contact_1_subtitle = carbon_get_post_meta(get_the_ID(), 'contact_1_subtitle');
$contact_1_items = carbon_get_post_meta(get_the_ID(), 'contact_1_items');
@endphp

<div class="section1">
    <div>
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($contact_1_title) !!}</h2>
            <p>{{ $contact_1_subtitle }}</p>
        </div>

        <div class="contacts" data-aos="fade-up">
            @foreach ($contact_1_items as $contact)
                <div class="contact-item">
                    <div class="image">
                        <img src="{{ $contact['image'] }}" alt="">
                    </div>

                    <div class="details">
                        <p class="title">{{ $contact['title'] }}</p>
                        @if ($contact['link'])
                            <a href="{{ $contact['link'] }}" class="description">{{ $contact['text'] }}</a>
                        @else
                            <p class="description">{!! $contact['text'] !!}</p>
                        @endif
                    </div>
                    <img src="@asset('images/bottom-dark-light.png')" class="item-path" alt="">
                </div>
            @endforeach
        </div>
    </div>
</div>
