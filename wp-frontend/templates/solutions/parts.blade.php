{{-- //
  Template Name: Solutions Parts Template
  Template Post Type: solutions
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="solutions-parts">
            @include('partials.content')
            @include('sections.parts.featured-images')

            @if ($parts = carbon_get_post_meta(get_the_ID(), 'parts_part_sections'))
                @foreach ($parts as $key => $part)
                    @include('sections.parts.part', ['key' => $key, 'part' => $part])
                @endforeach
            @endif

            @if ($sections = carbon_get_post_meta(get_the_ID(), 'part_sections'))
                @foreach ($sections as $section)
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
            @endif

            @include('components.faqs')
        </div>
    @endwhile
@endsection
