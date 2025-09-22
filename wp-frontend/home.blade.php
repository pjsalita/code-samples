@extends('layouts.app')

@section('content')
    <div id="blog">
        @if (!have_posts())
            <x-alert type="warning">
                {!! __('Sorry, no results were found.', 'sage') !!}
            </x-alert>
        @endif

        @while (have_posts())
            @php(the_post())
            @include('partials.blog-item')
        @endwhile

        {!! blog_pagination() !!}
    </div>
@endsection

@section('sidebar')
    @include('sections.sidebar')
@endsection
