<div
    class="content-section {{ isset($classes) ? $classes : '' }} {{ !isset($showEmblem) || (isset($showEmblem) && $showEmblem) ? 'bg-right-emblem' : '' }} ">
    @if (isset($topPath) && $topPath)
        <img src="@asset('images/path.png')" class="path path-top" alt="">
    @endif

    @if (!isset($bottomPath) || (isset($bottomPath) && $bottomPath))
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif

    @if (isset($centeredTitle) && $centeredTitle)
        <div class="flex !pt-[80px]">
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
              @if (isset($contentTitleTag))
                <{{$contentTitleTag}} class="text-5xl">{!! bold_text($contentTitle) !!}</{{$contentTitleTag}}>
              @else
                <h2>{!! bold_text($contentTitle) !!}</h2>
              @endif
            </div>
        </div>
    @endif
    <div>
        @if ($contentImage)
            <img src="{{ $contentImage }}"
                class="{{ isset($imagePosition) && $imagePosition === 'right' ? 'order-[1] lg:order-[2]' : '' }}"
                alt="" data-aos="fade-up">
        @endif

        <div class="w-full {{ isset($imagePosition) && $imagePosition === 'right' ? 'order-[2] lg:order-[1]' : '' }}"
            data-aos="fade-up">
            @if (!(isset($centeredTitle) && $centeredTitle))
              @if (isset($contentTitleTag))
                <{{$contentTitleTag}} class="text-5xl">{!! bold_text($contentTitle) !!}</{{$contentTitleTag}}>
              @else
                <h2>{!! bold_text($contentTitle) !!}</h2>
              @endif
            @endif
            {!! wpautop($contentDescription) !!}
            @if (!empty($contentButtonLink) && !empty($contentButton))
                <a href="{{ $contentButtonLink }}" class="btn hover:bg-button-dark hover:text-white">
                    {{ $contentButton }}
                </a>
            @endif
        </div>
    </div>
</div>
