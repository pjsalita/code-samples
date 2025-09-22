{{-- //
  Template Name: Contact Us Template
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="contact">
            @include('partials.content')
            @include('sections.contact.section1')
            @include('sections.contact.section2')
        </div>
    @endwhile
@endsection
