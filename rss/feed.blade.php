<?=
'<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL
?>
<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:sy="http://purl.org/rss/1.0/modules/syndication/" xmlns:slash="http://purl.org/rss/1.0/modules/slash/" xmlns:georss="http://www.georss.org/georss" xmlns:geo="http://www.w3.org/2003/01/geo/wgs84_pos#">

    <channel>
        <title>{{ $title ?? '' }}</title>
        <atom:link href="{{ $feed_url }}" rel="self" type="application/rss+xml" />
        <link>{{ route('/') }}</link>
        <description>{{ $page_description }}</description>
        <lastBuildDate>{{ date("D, d M Y H:i:s O") }}</lastBuildDate>
        <language>{{ $page_language }}</language>
        <dc:creator>{{ 'akika.digital@gmail.com' }}</dc:creator>
        <sy:updatePeriod>hourly</sy:updatePeriod>
        <sy:updateFrequency>1</sy:updateFrequency>
        <ttl>10</ttl>

        @if (($posts))
            @foreach ($posts as $post)
                @php
                    $permalink = get_permalink($post);
                @endphp
        
                <item>
                    <title>{{ ($post->title) }}</title>
                    <link>{{ $permalink }}</link>
                    <guid>{{ $permalink }}</guid>
                    <description>{{ $post->excerpt }}</description>
                    <image:image xmlns:image="{{ ($post->main_image) ? fetch_image($post->main_image->file_name, "original") : "" }}"></image:image>
                    {{-- <image>
                        <url>{{ ($post->main_image) ? fetch_image($post->main_image->file_name, "original") : "" }}</url>
                        <title>{{ ($post->main_image) ? $post->main_image->title : "" }}</title>
                        <link>{{ $permalink }}</link>
                    </image> --}}
                    <pubDate>{{ date("D, d M Y H:i:s O", strtotime($post->published_at)) }}</pubDate>
                </item>
            @endforeach
            
        @endif

    </channel>
</rss>