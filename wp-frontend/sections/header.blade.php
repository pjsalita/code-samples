@php
    $general_logo = carbon_get_theme_option('general_logo');
    $general_alt_logo = carbon_get_theme_option('general_alt_logo');
@endphp

<header id="main-header" class="{{ $singleImageBanner || $noBanner ? 'header-alt' : '' }}">
    <div class="mx-auto px-4 sm:px-6 max-w-7xl">
        <div id="main-header--wrapper">
            <div class="flex justify-start ">
                <a class="brand" href="{{ home_url('/') }}">
                    <span class="sr-only">{!! $siteName !!}</span>
                    <img class="logo" src="{{ $general_logo }}" alt="">
                    <img class="logo logo-alt" src="{{ $general_alt_logo }}" alt="">
                </a>
            </div>

            <div class="flex items-center justify-end flex-1 lg:w-0">
                <button class="menu-button">
                    <span></span>
                </button>
            </div>

            <div class="main-menu">
                @if (has_nav_menu('main_menu'))
                    {!! wp_nav_menu(['theme_location' => 'main_menu', 'menu_class' => 'nav']) !!}
                @endif
            </div>
        </div>
    </div>
</header>
