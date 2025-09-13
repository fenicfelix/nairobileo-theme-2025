<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

    @foreach ($posts as $post)
        @if ($post->category_id)
            @php
                $permalink = route('post', [$post->category->slug, $post->id, $post->slug]);
                $lastmod = gmdate('c', strtotime($post->last_updated_at ?? $post->published_at));
                $img = $post->featured_image ? fetch_image($post->main_image->file_name, 'sm') : null;
            @endphp
            <url>
                <loc>{{ $permalink }}</loc>
                @if ($img)
                <image:image>
                    <image:loc>{{ $img }}</image:loc>
                    <image:title>
                        <![CDATA[{{ $post->title }}]]>
                    </image:title>
                </image:image>
                @endif
                <lastmod>{{ $lastmod }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.8</priority>
            </url>
        @endif
    @endforeach

</urlset>