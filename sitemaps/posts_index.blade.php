@php
echo '<?xml version="1.0" encoding="UTF-8"@endphp';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>{{ route('/') }}</loc>
        <priority>1.0</priority>
        <lastmod>{{ gmdate('Y-m-d\TH:i:s+00:00') }}</lastmod>
        <changefreq>daily</changefreq>
    </url>

    @if ($pages)
        @for ($i = 0; $i < $pages; $i++)
            @php
                $j = $i + 1;
            @endphp
            <url>
                @php
                    $permalink = route('posts_sitemap', $j);
                @endphp
                <loc>{{ $permalink }}</loc>
                <priority>1.0</priority>
                <lastmod>{{ gmdate('Y-m-d\TH:i:s+00:00') }}</lastmod>
                <changefreq>daily</changefreq>
            </url>
        @endfor
    @endif
</urlset>
