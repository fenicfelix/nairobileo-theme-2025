@extends('theme.nairobileo.layout')

@section("styles")

@endsection

@section( 'main_body')

<div class="row mt-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('category', [$post->category->slug]) }}">{{ $post->category->name ?? '' }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{!! $post->title !!}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12 col-md-8">
        <h1 class="fw-bold">
            {!! $post->title !!}
        </h1>
        <div class="d-flex justify-content-start my-3">
            <div class="float-left ml-2  py-0 h-100">
                <div class="d-flex h-100 flex-column justify-content-between ms-2">
                    <small><span class="text-muted mt-2"> <i class="fa fa-calendar me-2"></i>{{ date('M d, Y', strtotime($post->published_at)).' at '.date('h:i A', strtotime($post->published_at)) }}</span> <i class="fa fa-circle text-muted text-separator "></i>
                        <span>By
                        @php
                            $authors = 0;
                        @endphp
                        @forelse ($post->authors as $author)
                            @php
                                if($authors++ > 0) echo '<span class="author-separator">, </span>';
                            @endphp
                            <a href="{{ route('author', $author->username) }}" title="Posts by {{ $author->display_name }}" class="author url fn" rel="author">{{ $author->display_name }}</a>
                            @empty
                            
                        @endforelse
                    </span>
                    </small>
                </div>
            </div>
        </div>
        <hr>
        @if (!is_null($post->main_image))
            <div class="col-12">
                <figure>
                    <img class="w-100" src="{{ fetch_image($post->main_image->file_name, "original") }}" alt="{{ $post->main_image->alt_text }}">
                    <figcaption>{{ $post->main_image->caption }}</figcaption>
                </figure>
            </div>
        @endif
        <hr>
        <div class="social-share">
            {{ social_share($post->title, route('post', [$post->category->slug, $post->id, $post->slug])) }}
        </div>
        <hr>

        <div class="post-content">
            <div class="in_summary my-4">
                <div class="row ad py-3">
                    <div class="col-12">
                        <div class="d-flex">
                            <h4 class="cat-title">Editor's Review</h4>
                        </div>
                    </div>
                    <div class="col-sm-12 mt-4">
                        {!! $post->in_summary !!}
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-12">
                        <div class="ad text-center">
                            {!! get_option('ak_default_summary') !!}
                             {{-- <div id="elm-esk-3835114571254-ghq">
                                <script>esadt.cmd.push({ render: ["esk-3835114571254-ghq", "elm-esk-3835114571254-ghq", {"macro": "%%CLICK_URL_UNESC%%"}] });</script>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
            {!! prepare_post_body($post, "ak_default_mid_content_1", "ak_default_mid_content_2") !!}
        </div>
        <div class="card">
            <div class="card-body">
                @php
                    $authors = 0;
                @endphp
                @forelse ($post->authors as $author)
                    @php
                        if($authors++ > 0) echo '<span class="author-separator">, </span>';
                    @endphp
                    <a href="{{ route('author', $author->username) }}" title="Posts by {{ $author->display_name }}" class="fw-bold" rel="author">
                        <h5 class="cat-title">{{ $author->display_name }}</h5>
                    </a>
                    <p class="mt-3 fst-italic text-muted">{{ $author->biography }}</p>
                @empty

                @endforelse
            </div>
        </div>


        <div class="row">
            <div class="col-12 mt-4">
                <div class="d-flex">
                    <h4 class="cat-title">Related Topics</h4>
                </div>
            </div>
            {{-- <div class="col-12">
                <div class="my-4 ad text-center">
                    {!! get_option('ak_default_related') !!}
                </div>
            </div> --}}
            <div class="col-12 mt-2">
                <ul class="list-inline">
                    @forelse ($post->tags as $tag)
                        <li class="list-inline-item tag bg-brand rounded text-white py-1 px-3 mb-2 font-14"><a href="{{ route('topics', $tag->slug) }}" title="Topic: {{ $tag->name }}">#{{ $tag->name }}</a></li>
                    @empty
                        
                    @endforelse
                </ul>
            </div>
            <hr>
            @if ($post->previous || $post->next)
                <div class="col-12">
                    <div class="row">
                        @if ($post->previous)
                            @php
                                $permalink = get_permalink($post->previous);
                            @endphp
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="prev-post-nav post-nav font-14"><a href="{{ $permalink }}" class="text-dark" title="{!! $post->previous->title !!}"><i class="fa fa-arrow-left mr-2"></i> Previous Post</a></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <h3 class="font-18 fw-bold"><a href="{{ $permalink }}" class="text-dark" title="{!! $post->previous->title !!}">{!! $post->previous->title !!}</a></h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if ($post->next)
                            @php
                                $permalink = get_permalink($post->next);
                            @endphp
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="next-post-nav post-nav fw text-end font-14"><a href="{{ $permalink }}" class="text-dark" title="{!! $post->next->title !!}">Next Post <i class="fa fa-arrow-right ml-2"></i></a></p>
                                    </div>
                                    <div class="col-12">
                                        <h3 class="font-18 fw-bold text-end"><a href="{{ $permalink }}" class="text-dark" title="{!! $post->next->title !!}">{!! $post->next->title !!}</a></h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <hr>
            @endif
            <div class="col-12">
                <div class="my-4 ad text-center">
                    {!! get_option('ak_default_related') !!}
                </div>
            </div>
            <div class="col-12 my-4">
                <div class="d-flex">
                    <ins style="width: 0px;height:0px" data-width="0" data-height="0" class="t536e43cf30" data-domain="//data852.click" data-affquery="/90811545ce50c5529bad/536e43cf30/?placementName=default"><script src="//data852.click/js/responsive.js" async></script></ins>
                    <h4 class="cat-title">Leave a comment</h4>
                </div>
            </div>
            <div class="col-12">
                <div class="fb-comments" data-href="{{ url()->current() }}" data-width="100%" data-numposts="5"></div>
            </div>
            <div class="col-12 my-4">
                <div class="d-flex">
                    <h4 class="cat-title">Related stories</h4>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    @php
                        $more_posts = fetch_posts_by_category($global_post->category->id, 6, 0);
                    @endphp
                    @if ($more_posts)
                        @each('theme.nairobileo.templates.tile', $more_posts, 'post')
                    @endif
                </div>
            </div>
        </div>

    </div>
    <div class="col-12 col-md-4">
        <div class="row sticky-top">
            <div class="col-12 mb-3">
                <div class="d-flex">
                    <h4 class="cat-title">Connect with Us</h4>
                </div>
            </div>
            <div class="col-12 mt-2">
                {{ social_icons() }}
            </div>
            <div class="col-12 text-center">
                <div class="ad py-2">
                    {!! get_option('ak_default_sidebar_1') !!}
                    {{-- <div id="elm-esk-23064231079-bfm">
                        <script>
                            esadt.cmd.push({
                                render: ['esk-23064231079-bfm', 'elm-esk-23064231079-bfm', {
                                    'macro': '%%CLICK_URL_UNESC%%'
                                }]
                            });
                        </script>
                    </div> --}}
                </div>
            </div>
            <div class="col-12 my-4">
                <div class="d-flex">
                    <h4 class="cat-title">Latest Stories</h4>
                </div>
            </div>
            @php
                $latest_posts = latest_stories(5);
            @endphp
            @if ($latest_posts)
                @each('theme.nairobileo.templates.sidebar-post', $latest_posts, 'post')
            @endif
        </div>
    </div>
</div>


@endsection

@section("scripts")

@endsection