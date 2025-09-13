<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"
    xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

    @if ($posts)
        @foreach ($posts as $post)
            @if ($post->category_id)
                @php
                    $permalink = route('post', [$post->category->slug, $post->id, $post->slug]);
                @endphp
                <url>
                    <loc>{{ $permalink }}</loc>
                    <news:news>
                        <news:publication>
                            <news:name>
                                <![CDATA[Nairobileo]]>
                            </news:name>
                            <news:language>en</news:language>
                        </news:publication>
                        <news:publication_date>{{ gmdate('Y-m-d\TH:i:s+00:00', strtotime($post->published_at)) }}</news:publication_date>
                        <news:title>
                            <![CDATA[{{ $post->title }}]]>
                        </news:title>
                    </news:news>
                    @if ($post->featured_image != null)
                        <image:image>
                            <image:loc>{{ fetch_image($post->main_image->file_name, 'sm') }}</image:loc>
                            <image:title>
                                <![CDATA[{{ $post->title }}]]>
                            </image:title>
                        </image:image>
                    @endif
                </url>
            @endif
        @endforeach
    @endif

</urlset>