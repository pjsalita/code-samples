<div class="flex flex-col items-center justify-center bg-white p-4 shadow rounded-lg">
    @if (!!$image)
        <div class="inline-flex shadow-lg border border-gray-200 rounded-full overflow-hidden h-40 w-40">
            <img src="{{ $image }}" alt="" class="h-full w-full">
        </div>
    @endif
    <h2 class="m-0 font-bold text-xl">{{ $name }}</h2>
    <h6 class="mt-2 text-sm font-medium">{{ $position }}</h6>

    <a @if (!!$image) href="{{ $image }}" @endif
        class="glightbox cursor-pointer !no-underline !text-primary"
        data-glightbox="title: {{ $name }}; description: .member-{{ $key }}-{{ $memberKey }}">
        Read Bio »
    </a>

    <div class="glightbox-desc member-{{ $key }}-{{ $memberKey }}">
        <h6 class="mt-2 text-sm font-medium">{{ $position }}</h6>
        {!! wpautop($bio) !!}
    </div>

    <ul class="flex flex-row mt-4 space-x-2">
        @foreach ($socials as $social)
            <li class="!bg-none !p-0">
                <a href="{{ $social['link'] }}" target="_blank"
                    class="flex items-center justify-center h-8 w-8 border rounded-full !no-underline !text-dark border-slate-300 hover:!border-primary hover:!text-white hover:!bg-primary">
                    <i class="{{ $social['icon'] }}"></i>
                </a>
            </li>
        @endforeach
    </ul>
</div>
