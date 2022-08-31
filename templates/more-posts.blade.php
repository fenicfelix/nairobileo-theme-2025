<div class="row post mb-4">
    @php
        $permalink = get_permalink($post);
    @endphp
    <div class="col-12 col-md-4">
        @if ($post->main_image)
            <div class="post-img">
                @if ($post->post_label)
                    <div class="post-label rounded">{{ $post->post_label }}</div>
                @endif
                <a href="{{ $permalink }}" title="{!! $post->title !!}"><img class="w-100" src="{{ fetch_image($post->main_image->file_name, "md") }}" alt="{{ $post->main_image->alt_text }}"></a>
            </div>
        @endif
    </div>
    <div class="col-12 col-md-8">
        <h4 class="fw-bold"><a href="{{ get_permalink($post) }}" title="{!! $post->title !!}">{!! $post->title !!}</a></h4>
        <p class="mt-2">
            <small><span class="text-muted mt-2"> <i class="fa fa-calendar me-2"></i>{{ date('M d, Y', strtotime($post->published_at)) .' at '.date('h:i A', strtotime($post->published_at)) }}</span></small>
        </p>
        <p class="text-muted font-14">
            {!! substr(strip_tags($post->excerpt ?? $post->body), 0, 180)."..." !!}
        </p>
    </div>
</div>