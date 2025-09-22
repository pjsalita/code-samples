@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="frontpage">
            @include('sections.frontpage.section1')
            @include('sections.frontpage.section2')
            @include('sections.frontpage.section3')
            @include('sections.frontpage.section4')
            @include('sections.frontpage.section5')
            @include('sections.frontpage.section6')
            @include('sections.frontpage.section7')
            @include('components.faqs', ['show_path' => true])
            @include('sections.frontpage.section8')
        </div>
    @endwhile
@endsection
