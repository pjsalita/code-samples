@php
    $footer_copyright_text = carbon_get_theme_option('footer_copyright_text');
@endphp

<footer id="main-footer">
    <div class="widgets">
        @php(dynamic_sidebar('sidebar-footer'))
    </div>

    <div class="copyright">
        <p>{!! $footer_copyright_text !!}</p>

        <div>
            @if (has_nav_menu('footer_menu'))
                @foreach (wp_get_nav_menu_items('footer-menu') as $key => $menu)
                    @if ($key !== 0)
                        <span> | </span>
                    @endif
                    <a href="{{ $menu->url }}" class="text-light hover:text-yellow text-[14px] leading-normal">
                        {{ $menu->title }}
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</footer>
