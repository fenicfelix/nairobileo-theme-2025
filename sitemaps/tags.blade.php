<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    @foreach ($tags as $tag)
    @php
    $loc = route('topics', $tag->slug);
    $lastPost = $tag->posts()->published()->latest('published_at')->first();
    $lastmod = $lastPost ? gmdate('c', strtotime($lastPost->published_at)) : gmdate('c');
    @endphp
    <url>
        <loc>{{ $loc }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach

</urlset>