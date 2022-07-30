@php
    $permalink = get_permalink($post);
@endphp
<div class="col-6 col-md-4">
    <div class="post">
        @if ($post->main_image)
            <a href="{{ $permalink }}" title="{!! $post->title !!}"><img class="rounded w-100" src="{{ fetch_image($post->main_image->file_name, "md") }}" alt=""></a>
        @endif
        <p class="mt-2">
            <span><a href="{{ $permalink }}" title="{!! $post->title !!}">{!! $post->title !!}</a></span>
        </p>
    </div>
</div>