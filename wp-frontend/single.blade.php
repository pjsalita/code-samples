@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        @if (is_singular('post'))
            <div id="post">
                @includeFirst(['partials.content-single-' . get_post_type(), 'partials.content-single'])
            </div>
        @else
            <div id="page">
                @includeFirst(['partials.content-page', 'partials.content'])
            </div>
        @endif
    @endwhile
@endsection
