<div class="content-section {{ !isset($showEmblem) || (isset($showEmblem) && $showEmblem) ? 'bg-right-emblem' : '' }}">
    @if (!isset($bottomPath) || (isset($bottomPath) && $bottomPath))
        <img src="@asset('images/path.png')" class="path path-bottom" alt="">
    @endif

    <div>
        <img src="{{ $contentImage }}" alt="">
        <div>
            <h2>{!! bold_text($contentTitle) !!}</h2>
            {!! wpautop($contentDescription) !!}
            @if (!empty($contentButtonLink) && !empty($contentButton))
                <a href="{{ $contentButtonLink }}" class="btn hover:bg-button-dark hover:text-white">
                    {{ $contentButton }}
                </a>
            @endif
        </div>
    </div>
</div>
