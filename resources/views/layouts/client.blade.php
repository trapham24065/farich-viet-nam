<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'FARICH  - CÔNG TY CỔ PHẦN FARICH VIỆT NAM')</title>

    <link rel="icon" type="image/x-icon" href="{{asset('frontend/images/logocongty.ico')}}">

    <meta name="description" content="@yield('description', 'Tổng thầu xử lý nước thải, nước cấp uy tín.')">

    {{--    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">--}}
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/css/front_end_style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/frontend.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/desktop_style.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/menu_mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style_media.css') }}">

    <link rel="stylesheet" href="{{ asset('frontend/css/jssor.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/prettyPhoto.css') }}">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    @stack('styles')

    <script src="{{ asset('frontend/js/jquery.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery-migrate.min.js') }}"></script>
    <script>
        if (typeof jQuery != 'undefined') { window.$ = window.jQuery = jQuery }
        var base_url = "{{ url('/') }}"
    </script>
</head>

<body class="home">

<div id="fb-root"></div>

@include('partials.client.header')
@include('partials.client.sidebar')

<main>
    @yield('content')
</main>

@include('partials.client.footer')

<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:99999;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <div>
                    <iframe width="100%" height="350" src="" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="fb-root"></div>
<script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v18.0"
        nonce="Farich"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.prettyPhoto.js') }}"></script>
<script src="{{ asset('frontend/js/owl.carousel.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.hc-sticky.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.slimscroll.min.js') }}"></script>
<script src="{{ asset('frontend/js/jssor.slider-24.1.5.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.form.min.js') }}"></script>
<script src="{{ asset('frontend/js/chosen.jquery.min.js') }}"></script>

<script src="{{ asset('frontend/js/myscript.js') }}"></script>
<script src="{{ asset('frontend/js/index.js') }}"></script>

<script>
    $(document).ready(function () {
        // Sticky Menu
        $('#menu_top').hcSticky({ top: -1, bottomEnd: 100, wrapperClassName: 'sidebar-sticky' })
        $('#menu_mobile').hcSticky({ top: 1, bottomEnd: 100, wrapperClassName: 'sidebar-sticky' })

        // Scroll ảo
        $('#inner-content-div').slimScroll({ height: '200px', wheelStep: 20, alwaysVisible: true })

        // Slider Banner (Kiểm tra tồn tại trước khi chạy)
        if (typeof jssor_1_slider_init === 'function' && document.getElementById('jssor_1')) {
            jssor_1_slider_init()
        }

        // Popup Video
        autoPlayYouTubeModal()

        function autoPlayYouTubeModal () {
            var trigger = $('body').find('[data-toggle="modal"]')
            trigger.click(function () {
                var theModal = $(this).data('target'),
                    videoSRC = $(this).attr('data-theVideo'),
                    videoSRCauto = videoSRC + '?autoplay=1'
                $(theModal + ' iframe').attr('src', videoSRCauto)
                $(theModal + ' button.close').click(function () {
                    $(theModal + ' iframe').attr('src', '')
                })
            })
        }
    })

    var read_more = 'Xem thêm'
</script>

@stack('scripts')

</body>
</html>
