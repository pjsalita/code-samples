{{-- //
  Template Name: About Template
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="about">
            @include('partials.content')
            @include('sections.about.section1')
            @include('sections.about.section2')
            @include('sections.about.section3')
            @include('sections.about.section4')
            @include('sections.about.section5')
            @include('sections.about.section6')
        </div>
    @endwhile
@endsection
