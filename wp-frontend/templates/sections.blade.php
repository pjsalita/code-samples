{{-- //
  Template Name: Sections & Parts Blocks Template
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="solutions-parts">
            @include('partials.content')

            @php($sections = carbon_get_post_meta(get_the_ID(), 'sections'))
            @foreach ($sections as $key => $section)
                @php($paddingTop = !empty($sections[$key - 1]) && $sections[$key - 1]['show_bottom_curve'] ? 'pt-[200px]' : '')
                @php($paddingBottom = !empty($sections[$key + 1]) && $sections[$key + 1]['show_top_curve'] ? 'pb-[200px]' : '')
                @include('components.general-block', [
                    'contentImage' => $section['image'],
                    'contentTitle' => $section['title'],
                    'contentDescription' => $section['description'],
                    'centeredTitle' => $section['centered_title'],
                    'imagePosition' => $section['image_position'],
                    'topPath' => $section['show_top_curve'],
                    'bottomPath' => $section['show_bottom_curve'],
                    'showEmblem' => $section['show_emblem_bg'],
                    'classes' => "bg-{$section['bg_color']} {$paddingTop} {$paddingBottom}",
                ])
            @endforeach

            @php($parts = carbon_get_post_meta(get_the_ID(), 'parts_sections'))
            @foreach ($parts as $key => $part)
                @include('sections.parts.part', ['key' => $key, 'part' => $part, 'even' => true])
            @endforeach

            @include('partials.contact-cta')
        </div>
    @endwhile
@endsection
