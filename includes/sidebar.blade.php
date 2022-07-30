<div class="row sticky-top">
    {{-- <div class="col-12 text-center">
        <div class="ad py-2">
            <img src="https://via.placeholder.com/300x250" alt="">
        </div>
    </div> --}}
    <div class="col-12 my-4">
        <div class="d-flex">
            <h4 class="cat-title">Connect with Us</h4>
        </div>
    </div>
    <div class="col-12 mt-2">
        {{ social_icons() }}
    </div>
    <div class="col-12 my-4">
        <div class="d-flex">
            <h4 class="cat-title">Featured Stories</h4>
        </div>
    </div>
    @php
        $featured_posts = featured_posts();
    @endphp
    @if ($featured_posts)
        @each('theme.nairobileo.templates.sidebar-post', $featured_posts, 'post')
    @endif
    {{-- <div class="col-12 text-center">
        <div class="ad py-2">
            <img src="https://via.placeholder.com/300x250" alt="">
        </div>
    </div> --}}
</div>