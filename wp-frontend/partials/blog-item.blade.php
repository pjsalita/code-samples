<div class="blog-item">
    <div class="image">
        {!! the_post_thumbnail() !!}
    </div>
    <div class="details">
        <time class="date" datetime="{{ get_post_time('c', true) }}">{{ get_the_date() }}</time>
        <h3 class="title">{{ the_title() }}</h3>
        <p class="excerpt">{{ strip_tags(get_the_excerpt()) }}</p>
        <a href="{{ the_permalink() }}">
            Learn More <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="25px"
                height="14px">
                <path fill-rule="evenodd"
                    d="M-0.007,7.634 L22.638,7.634 L17.778,13.542 L19.339,13.542 L25.006,7.045 L19.339,0.548 L17.778,0.548 L22.638,6.455 L-0.007,6.455 L-0.007,7.634 Z" />
            </svg>
        </a>
    </div>
</div>
