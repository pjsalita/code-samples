{{-- //
  Template Name: Technology Improvements Template
  Template Post Type: technology
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="technology-improvements">
            @include('partials.content')

            <div class="items" data-aos="fade-up">
                @foreach (carbon_get_post_meta(get_the_ID(), 'items') as $item)
                    <div class="item" style="background-image: url('{{ $item['image'] }}')">
                        <img src="{{ $item['icon'] }}" alt="">
                        <p>{{ $item['name'] }}</p>
                    </div>
                @endforeach
            </div>

            @include('components.faqs')
        </div>
    @endwhile
@endsection
