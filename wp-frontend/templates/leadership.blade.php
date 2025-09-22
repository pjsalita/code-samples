{{-- //
  Template Name: Leadership Template
// --}}

@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php(the_post())
        <div id="leadership">
            @include('partials.content')

            @foreach (carbon_get_post_meta(get_the_ID(), 'leadership_sections') as $key => $section)
                <section class="py-[50px] even:bg-light">
                    <div class="max-w-7xl m-auto ">
                        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                            <h2>{!! bold_text($section['title']) !!}</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 {{ count($section['members']) < 4 ? '' : 'xl:grid-cols-4'}} gap-4" data-aos="fade-up">
                            @foreach ($section['members'] as $memberKey => $member)
                                @include('components.team-card',
                                    array_merge($member, compact('key', 'memberKey')))
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    @endwhile
@endsection
