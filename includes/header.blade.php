<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Home - '.config('cms.app_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset(get_template_url().'img/'.config('cms.app_favicon')) }}"/>

    @include('theme.nairobileo.includes.meta')

    <!-- Bootstrap core CSS -->
    <link href="{{ asset(get_template_url().'css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset(get_template_url().'css/fontawesome.min.css') }}" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset(get_template_url().'css/style.css?v=1.0.4') }}" rel="stylesheet">

    {!! get_option('ak_header_js') !!}

    {!! get_option('ak_default_header_js') !!}

    <!-- Facebook comments plugin -->
    @if (is_single_post_page())
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v8.0&appId=986190658718024&autoLogAppEvents=1" nonce="ZMY9Xd5o"></script>
    @endif
</head>

<body>

    <section>
        <nav class="navbar navbar-expand-md navbar-light bg-light fixed-top bb-solid">
            <div class="container">
                <a class="navbar-brand my-2" href="{{ route('/') }}"><img class="navbar-logo" src="{{ asset(get_template_url().'img/logo.png') }}" alt="NairobiLeo Logo"></a>
                <span>
                    <a class="navbar-toggler mx-2" href="#">
                        <i class="fa fa-search text-dark"></i>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon text-white"></span>
                    </button>
                </span>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ is_homepage() ? 'active' : ''}}" aria-current="page" href="{{ route('/') }}">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('news') ? 'active' : ''}}" href="{{ route('category', 'news') }}">NEWS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('business') ? 'active' : ''}}" href="{{ route('category', 'business') }}">BUSINESS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('entertainment') ? 'active' : ''}}" href="{{ route('category', 'entertainment') }}">ENTERTAINMENT</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('features') ? 'active' : ''}}" href="{{ route('category', 'features') }}">FEATURES</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('opinions') ? 'active' : ''}}" href="{{ route('category', 'opinions') }}">OPINION</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ page_is('videos') ? 'active' : ''}}" href="{{ route('category', 'videos') }}">VIDEOS</a>
                        </li>
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link no-decoration dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-user"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}" target="blank">Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('posts.index', 'all') }}" target="blank">Posts</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('profile') }}" target="blank">My Profile</a></li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                    <div id="header-search-form" class="action-search hidden-xs">
                        <form class="d-flex" action="{{ route('search') }}">
                            <input class="form-control me-2" name="query" type="search" placeholder="Search" aria-label="Search" value="{{ $_GET['query'] ?? '' }}">
                            <button class="btn btn-outline-danger" type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </section>

    @php
        $breaking_news = get_breaking_news($global_post ?? NULL);
    @endphp
    @if ($breaking_news)
        @php
            $breaking_news_utm_tag = "/?utm_source=website&utm_medium=Breaking+News&utm_campaign=Breaking+News&utm_id=Breaking+News&utm_term=Breaking+News&utm_content=Breaking+News";
            $permalink = get_permalink($breaking_news) . $breaking_news_utm_tag;
        @endphp
        <section>
            <div id="div-breaking-news" class="breaking-news py-2 px-4">
                <div class="container text-white my-4">
                    <h1 class="breaking-news-title fw-bold"> <i class="fas fa-microphone"></i> BREAKING NEWS <span class="ms-2">:</span></h1>
                    <hr>
                    <h2 class="breaking-news-body"><a href="{{ $permalink }}" title="{!! $breaking_news->title !!}">{!! $breaking_news->title !!}</a></h2>
                </div>
            </div>
        </section>
    @endif

    <main class="container">
        <div class="my-2 text-center">
            {!! get_option('ak_default_top') !!}
        </div>