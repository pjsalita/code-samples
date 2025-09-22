{{-- //
  Template Name: Solutions Repairs Template
  Template Post Type: solutions
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="solutions-repairs">
            @include('partials.content')

            @if(!($onBottom = get_post_meta(get_the_ID(), '_sections_on_bottom', true)))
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
            @endif

            @include('sections.repairs.section1')
            @include('sections.repairs.videos')
            @include('sections.repairs.section3')
            {{-- @include('sections.repairs.section4') --}}
            @include('sections.repairs.section2')

            @if($onBottom)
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
            @endif

            @include('components.faqs')
            @include('partials.contact-cta')
        </div>
    @endwhile
@endsection
