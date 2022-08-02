@php
    $permalink = get_permalink($post);
@endphp
<div class="col-12">
    <div class="row post mb-4">
        @if ($post->main_image)
            <div class="col-4">
                <a href="{{ $permalink }}" title="{!! $post->title !!}"><img class="w-100 rounded" src="{{ fetch_image($post->main_image->file_name, "sm") }}" alt="{{ $post->main_image->alt_text }}"></a>
            </div>
        @endif
        <div class="col-8 ps-0">
            <p><a href="{{ $permalink }}" title="{!! $post->title !!}">{!! $post->title !!}</a></p>
        </div>
    </div>
</div>