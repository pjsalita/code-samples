@php($icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" /></svg>')

<div class="p-[30px] max-w-7xl mx-auto flex flex-wrap items-center gap-2">
    <div>
        <a href="{{ home_url() }}">Home</a>
    </div>
    <div>{!! $icon !!}</div>

    @if (in_array(get_post_type(), ['solutions', 'technology']))
        <div>
            <a href="{!! get_post_type_archive_link(get_post_type()) !!}" class="capitalize" rel="nofollow">
                {!! get_post_type() !!}
            </a>
        </div>
        <div>{!! $icon !!}</div>
    @endif

    @foreach (array_reverse(get_post_ancestors(get_the_ID())) as $key => $parent)
        <div>
            <a href="{{ get_the_permalink($parent) }}">{!! get_the_title($parent) !!}</a>
        </div>
        <div>{!! $icon !!}</div>
    @endforeach

    <div>{!! wp_trim_words(get_the_title(), 4) !!}</div>
</div>
