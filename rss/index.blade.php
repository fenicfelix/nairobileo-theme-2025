@extends('theme.tv47.layout')

@section("styles")

@endsection

@section( 'main_body')
<section class="top my-3">
    <div class="container default py-3">
        <div class="px-3 w-100">
            <div class="row my-4">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb font-12">
                            <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">RSS Feeds</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-12 col-md-8">
                    <div class="row">
                        <div class="col-12">
                            <h1 class="my-3 mb-4 cattitle text-uppercase">RSS Feeds</h1>
                        </div>
                        <div class="col-12 mb-4">
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-striped table-rss">
                                <tr>
                                    <th>Category</th>
                                    <th>RSS Link</th>
                                </tr>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{!! ucwords(strtolower($category->name)) !!}</td>
                                        <td><a href="{{ route('category_rss', $category->slug) }}">{{ route('category_rss', $category->slug) }}</a></td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="row mb-4 sticky-top">
                        <div class="col-12 ad px-0 text-center">
                            <p class="ad-title small mt-2 text-muted">- Advertisement -</p>
                            <!-- default_square_ad -->
                            <ins class="adsbygoogle"
                                style="display:block"
                                data-ad-client="ca-pub-4273783127151650"
                                data-ad-slot="6120367160"
                                data-ad-format="auto"
                                data-full-width-responsive="true"></ins>
                            <script>
                                (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>
                        <div class="row my-4">
                            <div class="d-flex">
                                <h3 class="cattitle title-red mb-4"><i class="fas fa-angle-right red me-3"></i>Follow us on</h3>
                            </div>
                            {{ social_icons() }}
                        </div>
                        <div class="col-12 my-4">
                            @php
                            $trending_posts = trending_posts(5);
                            $i=0;
                        @endphp
                        @if ($trending_posts)
                            <div class="col-12 mt-4">
                                <div class="row sticky-top">
                                    <div class="col-12 px-md-3">
                                        <div class="d-flex">
                                            <h3 class="cattitle title-red mb-4"><i class="fas fa-fire red me-3"></i>Trending Stories</h3>
                                        </div>
                                        @foreach ($trending_posts as $post)
                                            @php
                                                $i++;
                                            @endphp
                                            @include('theme.tv47.templates.trending', ['post' => $post, 'i' => $i])
                                        @endforeach
                                    </div>
                                    <div class="col-12 ad px-0 text-center py-4">
                                        <!-- default_square_ad -->
                                        <ins class="adsbygoogle"
                                            style="display:block"
                                            data-ad-client="ca-pub-4273783127151650"
                                            data-ad-slot="6120367160"
                                            data-ad-format="auto"
                                            data-full-width-responsive="true"></ins>
                                        <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                        </script>
                                    </div>
                                </div>
                            </div>
                        @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section("scripts")

<script>

</script>

@endsection