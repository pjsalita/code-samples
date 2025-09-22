<a class="sr-only focus:not-sr-only" href="#main">
    {{ __('Skip to content') }}
</a>

@include('sections.header')

<x-banner />

@if (View::hasSection('sidebar') || carbon_get_post_meta(get_the_ID(), 'show_sidebar'))
    <div class="with-sidebar">
        @if (!$singleImageBanner || !$noBanner)
            <img src="@asset('images/path.png')" class="path path-top" alt="">
        @endif

        <div>
            <main id="main" class="main">
                @yield('content')
            </main>

            <aside id="sidebar" class="sidebar">
                @hasSection('sidebar')
                    @yield('sidebar')
                @else
                    @include('sections.sidebar')
                @endif
            </aside>
        </div>
    </div>
@else
    <main id="main" class="main {{ $noBanner ? 'pt-[100px]' : '' }}">
        @if (!$singleImageBanner || !$noBanner)
            <img src="@asset('images/path.png')" class="path path-top" alt="">
        @endif
        @yield('content')
    </main>
@endif

@include('sections.footer')

@stack('scripts')
