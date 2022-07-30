@php
    $also_read_utm_tag = "/?utm_source=website&utm_medium=Also+Read&utm_campaign=Also+Read&utm_id=Also+Read&utm_term=Also+Read&utm_content=Also+Read";
@endphp

<div class="mid-content-also-read">
    <h4 class="cat-title">Read More</h4>
    <ol>
        @foreach ($related_posts as $related_post)
            @php
                $permalink = get_permalink($related_post) . $also_read_utm_tag;
            @endphp
            <li><a target="blank" class="also-read-item" href="{{ $permalink }}" title="{!! $related_post->title !!}">{!! $related_post->title !!}</a></li>
        @endforeach
    </ol>
</div>