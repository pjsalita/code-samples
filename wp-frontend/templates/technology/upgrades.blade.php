{{-- //
  Template Name: Technology Upgrades Template
  Template Post Type: technology
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="technology-upgrades">
            {{-- @include('partials.content') --}}

            @foreach (carbon_get_post_meta(get_the_ID(), 'sections') as $section)
                @include('components.general-block', [
                    'contentImage' => $section['image'],
                    'contentTitle' => $section['title'],
                    'contentDescription' => $section['description'],
                    'centeredTitle' => $section['centered_title'],
                    'imagePosition' => $section['image_position'],
                    'topPath' => $section['show_top_curve'],
                    'bottomPath' => $section['show_bottom_curve'],
                    'showEmblem' => $section['show_emblem_bg'],
                    'classes' => "bg-{$section['bg_color']}",
                ])
            @endforeach

            @include('components.faqs')
            @include('partials.contact-cta')
        </div>
    @endwhile
@endsection
