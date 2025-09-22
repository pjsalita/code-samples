@php
    if ($block['cta_global']) {
        $contact_cta_logo = carbon_get_theme_option('contact_cta_logo');
        $contact_cta_title = carbon_get_theme_option('contact_cta_title');
        $contact_cta_button = carbon_get_theme_option('contact_cta_button');
        $contact_cta_button_type = carbon_get_theme_option('contact_cta_button_type');
        $contact_cta_button_link = carbon_get_theme_option("contact_cta_button_$contact_cta_button_type");
        if ($contact_cta_button_type === 'page' && count($contact_cta_button_link)) {
            $contact_cta_button_link = get_permalink($contact_cta_button_link[0]['id']);
        }
    } else {
        $contact_cta_logo = $block['cta_logo'];
        $contact_cta_title = $block['title'];
        $contact_cta_button = $block['cta_button'];
        $contact_cta_button_type = $block['cta_button_type'];
        $contact_cta_button_link = $block["cta_button_$contact_cta_button_type"];
        if ($contact_cta_button_type === 'page' && count($contact_cta_button_link)) {
            $contact_cta_button_link = get_permalink($contact_cta_button_link[0]['id']);
        }
    }
@endphp

<div class="bg-light pt-[200px] pb-[100px] text-center relative">
    <img src="@asset('images/path.png')" class="path path-bottom !top-0" alt="">
    <div class="max-w-3xl mx-auto">
        <img src="{{ $contact_cta_logo }}" class="mx-auto" alt="" data-aos="fade-up">
        <h2 data-aos="fade-up">{!! bold_text($contact_cta_title) !!}</h2>
        @if (!empty($contact_cta_button_link))
            <a href="{{ $contact_cta_button_link }}" data-aos="fade-up"
                class="btn btn-pill bg-primary-light hover:bg-primary hover:text-white">
                {{ $contact_cta_button }}
            </a>
        @endif
    </div>
</div>
