@php
    $careers_7_title = carbon_get_post_meta(get_the_ID(), 'careers_7_title');
    $careers_7_subtitle = carbon_get_post_meta(get_the_ID(), 'careers_7_subtitle');
    $careers = get_posts([
        'post_type' => 'careers',
        'posts_per_page' => -1,
        'order' => 'ASC',
        'orderby' => 'menu_order',
    ]);
@endphp

<div class="section7" id="open-positions">
    <div>
        <div class="max-w-xl mx-auto" data-aos="fade-up">
            <h2>{!! bold_text($careers_7_title) !!}</h2>
            <p class="subtitle">{!! $careers_7_subtitle !!}</p>
        </div>

        <div class="items" data-aos="fade-up">
            @foreach ($careers as $item)
                <div class="item">
                    <h3>{{ $item->post_title }}</h3>
                    @if (carbon_get_post_meta($item->ID, 'career_department'))
                        <p class="department">{{ carbon_get_post_meta($item->ID, 'career_department') }}</p>
                    @endif

                    @if (carbon_get_post_meta($item->ID, 'career_status'))
                        <p class="status">{{ carbon_get_post_meta($item->ID, 'career_status') }}</p>
                    @endif

                    @if (carbon_get_post_meta($item->ID, 'career_address'))
                        <p class="address">{{ carbon_get_post_meta($item->ID, 'career_address') }}</p>
                    @endif

                    @if (carbon_get_post_meta($item->ID, 'career_requisition_id'))
                        <p class="requisition-id">Requisition ID:
                            {{ carbon_get_post_meta($item->ID, 'career_requisition_id') }}</p>
                    @endif

                    <p class="description">{!! get_the_excerpt($item) !!}</p>
                    <div class="buttons">
                        <a href="{{ get_permalink($item) }}" class="learn-more">
                            Learn More
                        </a>
                        @if (carbon_get_post_meta($item->ID, 'career_link'))
                            <a href="{{ carbon_get_post_meta($item->ID, 'career_link') }}" class="apply-now"
                                target="_blank">
                                Apply Now
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
