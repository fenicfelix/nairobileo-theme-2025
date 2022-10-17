<ul class="list-inline">
        @if (get_option('ak_facebook'))
            <li class="list-inline-item"><a href="{{ get_option('ak_facebook') }}" target="_blank" title="Facebook Page"><i class="fab social fa-2x fa-facebook-f facebook"></i></a></li>
        @endif
        @if (get_option('ak_twitter'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_twitter') }}" target="_blank" title="Twitter Page"><i class="fab social fa-2x fa-twitter twitter"></i></a></li>
        @endif
        @if (get_option('ak_instagram'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_instagram') }}" target="_blank" title="Instagram Page"><i class="fab social fa-2x fa-instagram instagram"></i></a></li>
        @endif
        @if (get_option('ak_youtube'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_youtube') }}" target="_blank" title="YouTube Page"><i class="fab social fa-2x fa-youtube youtube"></i></a></li>
        @endif
        @if (get_option('ak_linkedin'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_linkedin') }}" target="_blank" title="Linkedin"><i class="fab social fa-2x fa-linkedin linkedin"></i></a></li>
        @endif
        @if (get_option('ak_telegram'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_telegram') }}" target="_blank" title="Telegram"><i class="fab social fa-2x fa-telegram-plane telegram"></i></a></li>
        @endif
        @if (get_option('ak_tiktok'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_tiktok') }}" target="_blank" title="Tiktok"><i class="fab social fa-2x fa-tiktok tiktok"></i></a></li>
        @endif
        @if (get_option('ak_rss_feed'))
            <li class="list-inline-item ms-2"><a href="{{ get_option('ak_rss_feed') }}" target="_blank" title="RSS Feeds"><i class="fas social fa-2x fa-rss rss"></i></a></li>
        @endif
    </ul>