<div class="accordion">
    @foreach ($items as $key => $item)
        <div id="accordion-{{ $key }}" class="accordion-item {{ !$key ? 'show' : '' }}">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button">
                    {{ $item['question'] }}
                </button>
            </h2>
            <div class="accordion-collapse">
                <div class="accordion-body">
                    {!! $item['answer'] !!}
                </div>
            </div>
        </div>
    @endforeach
</div>
