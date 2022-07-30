@extends('theme.nairobileo.layout')

@section("styles")

@endsection

@section( 'main_body')

<div class="row mt-4">
    <div class="col-12 col-md-8">
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="row">
                    @for ($i = 1; $i <= 2; $i++)
                        @if (isset($pinned_posts[$i]))
                            @php
                                $post = $pinned_posts[$i];
                                $permalink = get_permalink($post);
                            @endphp
                            <div class="col-12">
                                @if ($post->main_image)
                                    <div class="post-img">
                                        @if ($post->post_label)
                                            <div class="post-label rounded">{{ $post->post_label }}</div>
                                        @endif
                                        <a href="{{ $permalink }}" title="{!! $post->title !!}">
                                            <img class="w-100 rounded" src="{{ fetch_image($post->main_image->file_name, "md") }}" alt="{{ $post->main_image->alt_text }}">
                                        </a>
                                    </div>
                                @endif
                                <p class="mt-2">
                                    <span><a href="{{ $permalink }}" title="{!! $post->title !!}">{!! $post->title !!}</a></span></br>
                                    <small><span class="text-muted mt-2">{{ get_time_ago($post) }}</span></small>
                                </p>
                            </div>
                        @endif
                    @endfor
                </div>
            </div>
            @if (isset($pinned_posts[0]))
                @php
                    $post = $pinned_posts[0];
                    $permalink = get_permalink($post);
                @endphp
                <div class="col-12 col-md-8">
                    @if ($post->main_image)
                        <div class="post-img">
                            @if ($post->post_label)
                                <div class="post-label rounded">{{ $post->post_label }}</div>
                            @endif
                            <a href="{{ $permalink }}" title="{!! $post->title !!}">
                                <img class="w-100 rounded" src="{{ fetch_image($post->main_image->file_name, "md") }}" alt="{{ $post->main_image->alt_text }}">
                            </a>
                        </div>
                    @endif
                    <h3 class="mt-2 fw-bold"><a href="{{ $permalink }}" title="{!! $post->title !!}">{!! $post->title !!}</a></h3>
                    <p class="mt-2">
                        <small><span class="text-muted mt-2">{{ get_time_ago($post) }}</span> <i class="fa fa-circle text-muted text-separator "></i> <span>By {{ get_authors($post) }}</span></small>
                    </p>
                    <p class="text-muted font-14">
                        {!! substr(strip_tags($post->excerpt ?? $post->body), 0, 180)."..." !!}
                    </p>
                </div>
            @endif
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="row sticky-top">
            <div class="col-12 my-3">
                <div class="d-flex">
                    <h4 class="cat-title">Trending Stories</h4>
                </div>
            </div>
            <div class="col-12 mt-2">
                @php
                    $i = 0;
                @endphp
                @foreach (trending_posts(5) as $post)
                    @php
                        $permalink = get_permalink($post);
                        $i++;
                    @endphp
                    <div class="row mb-4">
                        <div class="col-1">
                            <h4 class="trending-label fw-bold fst-italic color-brand"><?= $i ?></h4>
                        </div>
                        <div class="col-11">
                            <a href="{{ $permalink }}" title="{!! $post->title !!}">{!! $post->title !!}</a>
                        </div>
                    </div>
                    <div class="bb-dashed mb-2"></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-12">
        <div class="my-2 ad py-2 text-center">
            {!! get_option('ak_default_more_stories') !!}
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-12 col-md-8">
        <div class="row">
            <div class="col-12 my-4">
                <div class="d-flex">
                    <h4 class="cat-title">More Stories</h4>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                @php
                    $i = 0;
                @endphp
                @if ($more_posts)
                    @foreach ($more_posts as $post)
                        @if ($i > 0 && ($i == 1 || $i%4 == 0))
                            <div class="row mb-4">
                                <div class="col-12 text-center">
                                    <!-- list_item_ad -->
                                    <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-fq-6c+c8+2k-kd" data-ad-client="ca-pub-1820752970258402" data-ad-slot="2802350630"></ins>
                                    <script>
                                    (adsbygoogle = window.adsbygoogle || []).push({});
                                    </script>
                                </div>
                            </div>
                        @endif
                        @include(load_template('more-posts'), ['post' => $post])
                        @php
                            $i++;
                        @endphp
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        @include('theme.nairobileo.includes.sidebar')
    </div>
</div>

@endsection

@section("scripts")

@endsection