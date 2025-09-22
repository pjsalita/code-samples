<form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
    <input type="search" placeholder="{!! esc_attr_x('Search &hellip;', 'placeholder', 'sage') !!}" value="{{ get_search_query() }}" name="s">
    <button><i class="fas fa-search"></i></button>
</form>
