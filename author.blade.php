@extends('theme.nairobileo.layout')

@section("styles")

@endsection

@section( 'main_body')

<div class="row mt-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
                <li class="breadcrumb-item">Author</li>
                <li class="breadcrumb-item active" aria-current="page">{{ $user->display_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12 col-md-8">
        <div class="row">
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-body">
                            @if ($user->avatar)
                                <div class="author-image float-start me-3">
                                    <img src="{{ $user->avatar }}" alt="{{ $user->display_name }}" class="img-fluid rounded-circle" width="100">
                                </div>
                            @endif
                        <h1 class="cat-title">{{ $user->display_name }}</h1>
                        <p class="text-muted">{{ $user->biography }}</p>
                        <p class="text-muted fw-bold fst-italic">Total Posts by {{ $user->display_name }}: {{ number_format($user->total_posts) }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 mb-3">
                <div class="d-flex">
                    <h4 class="cat-title">Stories By {{ $user->display_name }}</h4>
                </div>
            </div>
            <div class="col-12" id="more-stories">
                @php
                $i = 0;
                @endphp
                @if ($posts)
                @foreach ($posts as $post)
                @if ($i > 0 && ($i == 1 || $i%4 == 0))
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        {!! get_option('ak_default_list_items') !!}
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
            <div class="col-12" id="div-load-more">
                <a id="action-load-more" href="#" data-href="{{ route("load_more", ["type"=> "author", "value" =>
                    $user->username]) }}" class="btn btn-danger">Load More</a>
                <span id="ajax-load-more" class="form-text ms-2 hidden">
                    <i class="fas fa-spinner fa-spin"></i> <small>Please wait...</small>
                </span>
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

<script>
    var page = 2;
</script>

@endsection