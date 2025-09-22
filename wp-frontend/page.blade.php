@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="page">
            @includeFirst(['partials.content', 'partials.content'])
        </div>
    @endwhile
@endsection
