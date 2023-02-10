</main>

<footer class="bg-dark mt-5 pt-5">
    <div class="container text-center">
        <img src="{{ asset(get_template_url().'img/logo.png') }}" alt="">
        <h4 class="mt-4 text-white">
            SHARE YOUR STORY
        </h4>
        <div class="mt-4">
            <a href="mailto:{{ get_option('ak_email') }}"><i class="fa fa-envelope"></i> {{ get_option('ak_email') }}</a> <i class="fa fa-circle text-muted text-separator "></i>
            <a href="tel:{{ get_option('ak_phone_number') }}"><i class="fa fa-phone"></i> {{ get_option('ak_phone_number') }}</a></i>
        </div>
        <hr>
        <p class="text-muted small">&copy; {{ get_option('ak_app_title') }} <i class="fa fa-circle text-muted text-separator "></i> <span class="developer">Powered by <a href="https://akika.digital">akika.digital</a></span></p>
    </div>
</footer>

<div id="sticky-footer">
    <div class="row">
        <div class="col-12 text-center">
            {!! get_option('ak_default_sticky_footer') !!}
        </div>
    </div>
</div>

<div id="floating-ad">
    <!-- /22249745599/floating_banner -->
    <!-- Eskimi Floating Ad -->
    <div id='div-gpt-ad-1631629363093-0' style='min-width: 250px; min-height: 250px;'>
        <script>
            googletag.cmd.push(function() {
                googletag.display('div-gpt-ad-1631629363093-0');
            });
        </script>
    </div>
</div>

<script src="{{ asset(get_template_url().'js/jquery.min.js') }}"></script>
<script src="{{ asset(get_template_url().'js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset(get_template_url().'js/functions.js?v=1.0.2.1') }}"></script>
<script src="http://platform.twitter.com/widgets.js"></script>

@yield('scripts')

{!! get_option('ak_footer_js')  !!}


</body>

</html>