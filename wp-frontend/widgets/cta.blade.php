@php
$cta_button = $instance['cta_button'];
$cta_button_type = $instance['cta_button_type'];
$cta_button_link = $instance["cta_button_$cta_button_type"];

if ($cta_button_type === 'page' && count($cta_button_link)) {
    $cta_button_link = get_permalink($cta_button_link[0]['id']);
}
@endphp

<div class="cta-block" style="background-image:url('{{ $instance['cta_image'] }}')">
    {!! $args['before_title'] . bold_text($instance['cta_title']) . $args['after_title'] !!}
    {!! wpautop($instance['cta_description']) !!}

    @if (!empty($cta_button_link))
        <a href="{{ $cta_button_link }}">
            {{ $cta_button }}
        </a>
    @endif
</div>
