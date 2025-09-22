@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="careers">
            @include('sections.careers.section1')
            @include('sections.careers.section2')
            @include('sections.careers.section3')
            @include('sections.careers.section4')
            @include('sections.careers.section5')
            @include('sections.careers.section6')
        </div>
    @endwhile
@endsection
