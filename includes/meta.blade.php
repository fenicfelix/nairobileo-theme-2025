        <link rel="canonical" href="{{ url()->full() }}"/>
        <script type="application/ld+json">
            {
        
            "@context": "https://schema.org",
            "@type": "WebSite",
            "url": "{{ url()->full() }}",
            "name": "{{ get_option('ak_app_title') }}",
            "description": "{{ $description ?? '' }}",
            "potentialAction": [
                {
                    "@context": "https://schema.org",
                    "@type": "SearchAction",
                    "target": "{{ route('search') }}?query={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            ]
            }
        </script>
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "Organization",
                "url": "{{ config('cms.app_url') }}",
                "name": "{{ get_option('ak_app_title') }}",
                "description": "{{ $description ?? '' }}",
                "logo": "{{ $logo ?? asset(get_template_url().'img/'.config('cms.app_icon_dark')) }}"
            }
        </script>

        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "Person",
                "name": "{{ get_option('ak_app_title') }}",
                "url": "{{ config('cms.app_url') }}",
                "sameAs": [
                            "{{ get_option('ak_facebook') }}",
                            "{{ get_option('ak_twitter') }}",
                            "{{ get_option('ak_instagram') }}",
                            "{{ get_option('ak_youtube') }}"
                        ]
            }
        </script>

        {{-- <meta name="facebook-domain-verification" content="a6rrc728ohbxja8dxleyp2x92jes49" /> --}}
        <meta name="theme-color" content="#141313">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <meta http-equiv="Content-Type" content="text/html" charset="utf-8"/>
        {{-- <link rel="author" href="https://plus.google.com/u/2/b/114686037262219247919/" /> --}}
        <meta http-equiv="content-language" content="en-GB">
        <meta name="copyright" content="This is a product of {{ get_option('ak_app_title') }}"/>
        <meta name="description" content="{{ $description ?? '' }}"/>
        <meta name="keywords" content="{{ $keywords ?? '' }}"/>
        <meta name="robots" content="index/follow"/>
        <meta name="DC.title" content="{{ $title ?? '' ?? 'Home - '.get_option('ak_app_title') }}"/>
        <meta name="author" content="{{ get_option('ak_app_title') }}">
        <meta name="section" content="News"/>

        <meta content="{{ get_option('ak_app_title') }}" name="source"/>
        <meta content="{{ $pubdate ?? date("Y-m-d H:i:sP") }}" name="pubdate"/>
        <meta name="keywords" content="{{ $keywords ?? ''}}"/>
        <meta property="fb:app_id" content="{{ config('cms.facebook_id') }}"/>
        <meta property="fb:pages" content="{{ config('cms.facebook_pages') }}"/>
        <meta property="og:site_name" content="{{ get_option('ak_app_title') }}"/>
        <meta property="og:type" content="article"/>
        <meta property="og:title" content="{{ $title ?? '' ?? 'Home - '.get_option('ak_app_title')}}"/>
        <meta property="og:url" content="<{{ url()->full() }}"/>
        <meta property="og:description" content="{{ $description ?? '' }}"/>
        <meta property="og:image" content="{{ $image ?? asset(get_template_url().'img/'.config('cms.app_icon_dark')) }}"/>
        <meta property="og:image:secure_url" content="{{ $image ?? asset(get_template_url().'img/'.config('cms.app_icon_dark')) }}" />
        <meta property="og:image:type" content="{{ $image ?? asset(get_template_url().'img/'.config('cms.app_icon_dark')) }}" />
        <meta property="og:image:width" content="830" />
        <meta property="og:image:height" content="460" />
        <!-- <meta property="og:see_also" content="" /> -->
        <meta name="twitter:card" content="summary_large_image"/>
        <meta name="twitter:site" content="{{ get_option('ak_twitter_username') }}"/>
        <meta name="twitter:site:id" content="{{ get_option('ak_twitter_username') }}"/>
        <meta name="twitter:title" content="{{ $title ?? '' ?? ''}}"/>
        <meta name="twitter:description" content="{{ $description ?? '' }}"/>
        <meta name="twitter:image" content="{{ $image ?? asset(get_template_url().'img/'.config('cms.app_icon_dark')) }}"/>
        <meta name="twitter:image:alt" content="{{ $title ?? '' }}"/>
        <meta name="twitter:url" content="{{ url()->full() }}"/>
        <meta name="twitter:domain" content="{{ config('cms.app_url') }}"/>
        <meta name="developer" content="akika.digital">
        <meta name="developer:email" content="akika.digital@gmail.com">
