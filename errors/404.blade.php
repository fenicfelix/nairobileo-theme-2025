@extends('theme.nairobileo.layout')

@section("styles")

@endsection

@section( 'main_body')

<section class="top-my-3">
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 mt-5 text-center">
                <h1>Page Not Found</h1>
                <h3 class="my-4 text-muted">The page you are looking for was not found.</h3>
                <a href="{{ route('/') }}" title="Back to homepage" class="btn btn-danger">Back to Home Page</a>
            </div>
        </div>
    </div>
</section>

<section class="top my-4">
    <div class="container default py-3">
        <div class="px-3 w-100">
            <div class="row my-4">
                <div class="col-12 col-md-8">
                    <div class="row">
                        <div class="col-12 mt-4">
                            <div class="d-flex">
                                <h4 class="cat-title">Latest Stories</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        @php
                            $latest_stories = latest_stories(12);
                        @endphp
                        
                        @each('theme.lnn.templates.col-4', $latest_stories, 'post')
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="row sticky-top">
                        <div class="col-12 my-4">
                            <div class="d-flex">
                                <h4 class="cat-title">Connect with Us</h4>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                        {{ social_icons() }}
                        </div>
                        {{-- <div class="col-12 ad text-center py-4">
                            <p class="ad-title small text-muted">- Advertisement -</p>
                            <img src="https://via.placeholder.com/336x280?text=Top Banner" alt="">
                        </div> --}}
                        @php
                            $trending_posts = trending_posts(5);
                        @endphp
                        @if ($trending_posts)
                            <div class="col-12 my-4">
                                <div class="d-flex">
                                    <h4 class="cat-title">Trending</h4>
                                </div>
                            </div>
                            <div class="row">
                                @each('theme.lnn.templates.simple-trending', $trending_posts, 'post')
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    
    
@endsection

@section("scripts")

@endsection