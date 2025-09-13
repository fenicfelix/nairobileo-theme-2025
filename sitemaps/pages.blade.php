<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>{{ route('/') }}</loc>
        <priority>1.0</priority>
        <lastmod>{{ gmdate('Y-m-d\TH:i:s+00:00') }}</lastmod>
        <changefreq>daily</changefreq>
    </url>

    @foreach ($pages as $page)
        @php
            $loc = url($page->slug.'.html'); 
        @endphp
        <url>
            <loc>{{ $loc }}</loc>
            <lastmod>{{ gmdate('c', strtotime($page->updated_at)) }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach

</urlset>