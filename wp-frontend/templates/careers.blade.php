{{-- //
  Template Name: Careers Template
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="careers">
            @include('partials.content')
            @include('sections.careers.section1')
            @include('sections.careers.section2')
            @include('sections.careers.section3')
            @include('sections.careers.section7')
            @include('sections.careers.section5')
            @include('sections.careers.section6')
            @include('sections.careers.section4')
        </div>
    @endwhile
@endsection
