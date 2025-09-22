@php
$contact_2_title = carbon_get_post_meta(get_the_ID(), 'contact_2_title');
$contact_2_subtitle = carbon_get_post_meta(get_the_ID(), 'contact_2_subtitle');
$contact_2_cf7_id = carbon_get_post_meta(get_the_ID(), 'contact_2_cf7_id');
$contact_2_location = carbon_get_post_meta(get_the_ID(), 'contact_2_location');
@endphp

<div class="section2">
    <div>
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <h2>{!! bold_text($contact_2_title) !!}</h2>
            <p>{{ $contact_2_subtitle }}</p>
        </div>

        <div class="contact-form" data-aos="fade-up">
            <div class="w-full lg:w-1/2">
                {!! do_shortcode("[contact-form-7 id='{$contact_2_cf7_id}']") !!}
            </div>

            <div class="w-full rounded-full overflow-hidden aspect-square w-[500px] bg-primary-light pr-[10px]">
                <div class="rounded-full overflow-hidden aspect-square bg-white pr-[5px] -mt-[5px]">
                    <x-map class="aspect-square w-[500px] max-w-full rounded-full relative overflow-hidden" />
                </div>
            </div>
        </div>

    </div>
</div>
