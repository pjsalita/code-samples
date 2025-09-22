<article class="{{ implode(' ', get_post_class()) }} relative bg-right-emblem bg-no-repeat bg-[bottom_right] px-[20px]">
    <div class="entry-summary max-w-4xl m-auto p-[5px] text-gray" data-aos="fade-up">
        <h1 class="text-5xl !text-primary-light">{!! $title !!}</h1>
        {!! carbon_get_post_meta(get_the_ID(), 'turbine_intro_description') !!}

        <div
            class="flex md:divide-x divide-primary-light my-12 flex-wrap md:flex-nowrap">
            @foreach (carbon_get_post_meta(get_the_ID(), 'turbine_intro_features') as $item)
                <div class="p-4" style="flex-grow: 1; flex-basis: 0; text-align: {{ $text_align ?? 'center' }};">
                    <h3 class="m-0 text-xl !text-primary-light">{!! $item['title'] !!}</h3>
                    <p class="m-0 leading-none">{!! $item['description'] !!}</p>
                </div>
            @endforeach
        </div>

        <img src="{{ carbon_get_post_meta(get_the_ID(), 'turbine_intro_image') }}" class="max-w-[70%] mx-auto"
            alt="">
    </div>

    <img src="@asset('images/path.png')" class="path path-bottom max-w-full left-0" alt="">
</article>
