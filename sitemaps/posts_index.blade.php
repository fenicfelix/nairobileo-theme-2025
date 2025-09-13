<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @if ($pages)
        @for ($i = 0; $i < $pages; $i++)
            @php 
                $j=$i + 1;
                $permalink = route('posts_sitemap', $j);
            @endphp
            <sitemap>
                <loc>{{ $permalink }}</loc>
                <lastmod>{{ gmdate('Y-m-d\TH:i:s+00:00') }}</lastmod>
            </sitemap>
        @endfor
    @endif
</sitemapindex>
