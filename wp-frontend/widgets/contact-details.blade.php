{!! $args['before_title'] . bold_text($instance['contact_details_title']) . $args['after_title'] !!}

<ul class='contact-details'>
    <li>
        <i class='fas fa-phone'></i>
        Phone: <a href='tel:{{ $instance['contact_details_phone'] }}'>{{ $instance['contact_details_phone'] }}</a>
    </li>
    <li>
        <i class='fas fa-envelope'></i>
        Email: <a href='mailto:{{ $instance['contact_details_email'] }}'>{{ $instance['contact_details_email'] }}</a>
    </li>

    @foreach ($instance['contact_details_addresses'] as $address)
        <li>
            <i class='fas fa-location-dot'></i>
            @if ($address['link'])
                <a href="{{ $address['link'] }}">
                    {{ $address['address1'] }} <span class='block'>{{ $address['address2'] }}</span>
                </a>
            @else
                <p>
                    {{ $address['address1'] }} <span class='block'>{{ $address['address2'] }}</span>
                </p>
            @endif
        </li>
    @endforeach
</ul>
