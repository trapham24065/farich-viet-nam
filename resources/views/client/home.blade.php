@extends('layouts.client')

@section('content')
    <section id="home-slider">
        <div class="swiper mainSwiper">
            <div class="swiper-wrapper">
                @foreach($sliders as $slider)
                    <div class="swiper-slide">
                        <a href="{{ $slider->link ?? 'javascript:void(0)' }}" class="slider-link">
                            {{-- Ảnh Banner --}}
                            <img src="{{ $slider->image_url }}" alt="{{ $slider->name }}">

                            {{-- (Tùy chọn) Nếu muốn hiện tên Banner đè lên ảnh --}}
                            {{--
                            <div class="slide-content">
                                <h2 class="slide-title">{{ $slider->name }}</h2>
                            </div>
                            --}}
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <div class="swiper-pagination"></div>
        </div>

        <div class="marquee-bar">
            <div class="container">
                <marquee behavior="scroll" scrollamount="6" direction="left" onmouseover="this.stop();"
                         onmouseout="this.start();">
                    <div class="marquee-content">
                        <span style="font-weight: bold; color: #fff;">FARICH VN</span>
                        chuyên cung cấp các giải pháp xử lý nước thông minh. Dịch vụ trọn gói - An tâm hợp tác.
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="fas fa-phone-alt"></i> Hotline: <span
                            style="color: #ffeb3b; font-weight:bold;">{{ site_info('hotline') }}</span>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="fas fa-envelope"></i> Email: {{ site_info('email') }}
                    </div>
                </marquee>
            </div>
        </div>
    </section>
    <main>
        <section id="top_content" style="padding-top:13px;padding-bottom:8px; clear:both;">
            <div class="container">
                <h1 style="display: none;">Farich | CÔNG TY CỔ PHẦN CÔNG NGHỆ FARICH VIỆT NAM</h1>
                <h2 class="title_main text-upper"></h2>

                <div id="sl_duan" class="owl-carousel owl-theme">

                    @if(isset($projects) && count($projects) > 0)
                        @foreach($projects as $item)
                            <div class="wrap_duan">
                                <div class="box_duan pic">
                                    {{-- Link đến trang chi tiết --}}
                                    <a href="{{ route('client.projects.detail', ['slug' => $item->slug]) }}">
                                        {{-- Hiển thị ảnh: Kiểm tra nếu có ảnh thì load, không thì load ảnh mặc định --}}
                                        <img class="pic-image"
                                             src="{{ $item->thumbnail_url }}"
                                             alt="{{ $item->name }}">
                                    </a>
                                </div>
                                {{-- Link tiêu đề --}}
                                <a href="{{ route('client.projects.detail', ['slug' => $item->slug]) }}">
                                    <h3 style="text-transform:capitalize">
                                        <p>{{ $item->name }}</p>
                                    </h3>
                                </a>
                                <p class="mota">
                                    {{ Str::limit($item->description ?? '', 50) }}
                                </p>
                            </div>
                        @endforeach
                    @else
                        <p>Hiện chưa có dự án nào.</p>
                    @endif

                </div>
            </div>
        </section>
        {{-- 3. TIN TỨC & SIDEBAR (NEWS SECTION) --}}
        <section id="bottom_content" style="padding: 20px 0; background: #fff;">
            <div class="container">
                <div class="row">

                    <div id="col_blog" class="col-md-8">
                        <div class="title-underline">
                            <h3 class="text-uppercase"
                                style="color: #0077b3; font-weight: bold; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; position: relative;">
                                Tin tức mới
                                <span
                                    style="position: absolute; bottom: -2px; left: 0; width: 50px; height: 2px; background: #0099cc;"></span>
                            </h3>
                        </div>

                        @if($latestPosts->count() > 0)
                            @php $firstPost = $latestPosts->first(); @endphp
                            <div class="row">
                                {{--
                                    QUAN TRỌNG: Đã đổi tên ID từ 'blog_main' -> 'vip_news_block'
                                    để tránh bị JS cũ can thiệp
                                --}}
                                <div id="vip_news_block" class="col-md-7 col-sm-12">
                                    <a href="{{ route('client.posts.detail', $firstPost->slug) }}"
                                       class="vip-main-link">
                                        {{-- Ảnh lớn --}}
                                        <div class="vip-img-box">
                                            <img id="vip_main_image"
                                                 src="{{ $firstPost->image_url }}"
                                                 alt="{{ $firstPost->title }}">
                                        </div>
                                        <h3 id="vip_main_title">{{ $firstPost->title }}</h3>
                                    </a>
                                    <div class="post-date-main">
                                        <i class="fas fa-clock"></i>
                                        <span id="vip_main_time">{{ $firstPost->published_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="mota-hidden">
                                        <a href="{{ route('client.posts.detail', $firstPost->slug) }}"
                                           class="vip-main-link" style="text-decoration:none;">
                                            <p id="vip_main_desc">{{ Str::limit($firstPost->excerpt, 120) }}</p>
                                        </a>
                                    </div>
                                </div>

                                {{-- DANH SÁCH TIN NHỎ (LIST) --}}
                                <div id="vip_news_list_block" class="col-md-5 col-sm-12">
                                    <ul id="vip_news_list">
                                        @foreach($latestPosts as $post)
                                            <li class="news-item {{ $loop->first ? 'active' : '' }}"
                                                data-image="{{ $post->image_url }}"
                                                data-title="{{ $post->title }}"
                                                data-desc="{{ Str::limit($post->excerpt, 120) }}"
                                                data-link="{{ route('client.posts.detail', $post->slug) }}"
                                                data-time="{{ $post->published_at->format('d/m/Y') }}"
                                            >
                                                <a href="{{ route('client.posts.detail', $post->slug) }}">
                                                    <div class="thumb-box">
                                                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}">
                                                    </div>
                                                    <div class="info-box">
                                                        <h3>{{ Str::limit($post->title, 50) }}</h3>
                                                        <div class="small-date">
                                                            <i class="far fa-clock"></i> {{ $post->published_at->format('d/m/Y') }}
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a class="xemtatca pull-right"
                                       style="margin-top: 10px; color: #0099cc; font-weight: bold; font-size: 13px; text-decoration: none;"
                                       href="{{ route('client.posts.index') }}">
                                        Xem tất cả <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">Đang cập nhật tin tức...</div>
                        @endif
                    </div>

                    <div class="col-md-4">

                        {{-- 1. BOX HỢP TÁC (COOPERATION) --}}
                        <div class="sidebar-widget widget-coop">
                            <h4 class="widget-title">
                                <i class="fas fa-handshake"></i> HỢP TÁC CÙNG FARICH VN
                            </h4>
                            <div class="widget-content">
                                <p class="desc">
                                    Farich VN luôn mở rộng mạng lưới thầu phụ và nhà cung cấp dựa trên nền tảng tin cậy,
                                    hợp tác cùng phát triển.
                                </p>
                                <div class="btn-group-vertical w-100">
                                    <a href="{{route('client.contact')}}" class="btn btn-modern btn-warning-custom">
                                        <i class="fas fa-comment-dots"></i> Gửi góp ý
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- 2. BOX HOTLINE (NỔI BẬT) --}}
                        <div class="sidebar-widget widget-hotline">
                            <h4 class="widget-title text-danger">
                                <i class="fas fa-headset"></i> HOTLINE HỖ TRỢ
                            </h4>
                            <div class="widget-content">
                                {{-- Kinh doanh --}}
                                <div class="hotline-item">
                                    <div class="icon-box">
                                        <img src="{{ asset('frontend/images/icon-hotline.png') }}"
                                             alt="Hotline Kinh doanh">
                                    </div>
                                    <div class="info-box">
                                        <span class="label">Kinh doanh:</span>
                                        <a href="tel:{{ site_info('hotline') }}" class="phone-number text-red">
                                            {{ site_info('hotline') }}
                                        </a>
                                    </div>
                                </div>

                                <div class="divider"></div>

                                {{-- O&M --}}
                                <div class="hotline-item">
                                    <div class="icon-box">
                                        <i class="fas fa-tools text-blue"></i>
                                    </div>
                                    <div class="info-box">
                                        <span class="label">Dịch vụ O&M:</span>
                                        <a href="tel:{{ site_info('om_phone') }}" class="phone-number text-blue">
                                            {{ site_info('om_phone') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. BOX VIDEO --}}
                        <div class="sidebar-widget widget-video">
                            <h4 class="widget-title">
                                <i class="fab fa-youtube"></i> VIDEO NỔI BẬT
                            </h4>
                            <div class="widget-content p-0">
                                <div class="video-wrapper">
                                    <div class="video-thumb">
                                        <img
                                            src="{{ asset('frontend/images/2207-phim-gioi-thieu-nang-luc-ecobaent-final.png') }}"
                                            alt="Video Farich VN ">
                                        <a href="https://www.youtube.com/watch?v=2RanseVbtmQ" target="_blank"
                                           class="play-btn">
                                            <div class="play-circle">
                                                <i class="fas fa-play"></i>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="video-caption">
                                        <a href="https://www.youtube.com/watch?v=2RanseVbtmQ" target="_blank">
                                            PHIM GIỚI THIỆU | CÔNG TY CỔ PHẦN CÔNG NGHỆ FARICH VIỆT NAM
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section class="partners-section">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        {{-- Tiêu đề đẹp hơn --}}
                        <div class="title-underline text-center" style="margin-bottom: 30px;">
                            <h3 class="text-uppercase" style="color: #0077b3; font-weight: bold;">Khách hàng - Đối
                                tác</h3>
                            <div style="width: 50px; height: 3px; background: #0099cc; margin: 10px auto;"></div>
                        </div>

                        {{-- Vòng lặp hiển thị Logo --}}
                        <div id="owl-demo3" class="owl-carousel owl-theme partner-carousel">
                            @foreach($partners as $partner)
                                <div class="item partner-item">
                                    <a href="{{ $partner->link ?? 'javascript:void(0)' }}"
                                       target="{{ $partner->link ? '_blank' : '_self' }}"
                                       title="{{ $partner->name }}">
                                        <div class="logo-box">
                                            <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}">
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <style>
        /* --- CSS CHO PHẦN ĐỐI TÁC --- */
        .partners-section {
            padding: 40px 0;
            background: #f9f9f9; /* Nền xám nhẹ tách biệt */
        }

        /* Định dạng khung chứa Logo */
        .partner-item {
            padding: 10px;
        }

        .logo-box {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 8px; /* Bo tròn góc */
            height: 100px; /* Chiều cao cố định để các ô đều nhau */
            display: flex;
            align-items: center; /* Căn giữa dọc */
            justify-content: center; /* Căn giữa ngang */
            padding: 10px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        /* --- HIỆU ỨNG GRAYSCALE (QUAN TRỌNG) --- */
        .logo-box img {
            max-width: 90%;
            max-height: 80%;
            filter: grayscale(100%); /* Chuyển sang đen trắng */
            opacity: 0.7; /* Làm mờ nhẹ */
            transition: all 0.4s ease;
            object-fit: contain;
        }

        /* Khi di chuột vào: Hiện màu + Nổi lên */
        .partner-item:hover .logo-box {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: #0099cc;
            transform: translateY(-3px);
        }

        .partner-item:hover .logo-box img {
            filter: grayscale(0%); /* Trả lại màu gốc */
            opacity: 1;
            transform: scale(1.05); /* Phóng to nhẹ */
        }
    </style>
    {{-- CSS RIÊNG CHO SLIDER --}}
    <style>
        /* 1. Kích thước Slider */
        #home-slider {
            position: relative;
            width: 100%;
            margin-top: -14px; /* Fix khoảng hở nếu có */
        }

        .mainSwiper {
            width: 100%;
            height: 600px; /* CHIỀU CAO CỐ ĐỊNH TRÊN DESKTOP (Ảnh sẽ cực nét) */
        }

        /* 2. Xử lý ảnh (Quan trọng nhất để không mờ) */
        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Cắt ảnh thông minh, không bao giờ bị méo */
            object-position: center;
        }

        /* 3. Tùy chỉnh nút mũi tên sang trọng */
        .swiper-button-next, .swiper-button-prev {
            color: #fff; /* Màu mũi tên */
            background: rgba(0, 0, 0, 0.3); /* Nền mờ đen */
            width: 50px;
            height: 50px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
            font-weight: bold;
        }

        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: #0077b3;
        }

        /* 4. Chấm tròn bên dưới */
        .swiper-pagination-bullet {
            width: 12px;
            height: 12px;
            background: #fff;
            opacity: 0.5;
        }
        .swiper-pagination-bullet-active {
            opacity: 1;
            background: #0077b3;
        }

        /* 5. Thanh Marquee đẹp hơn */
        .marquee-bar {
            background: #0077b3; /* Nền xanh */
            color: #fff;
            padding: 10px 0;
            border-top: 4px solid #005f8f; /* Viền đậm phía trên */
            position: relative;
            z-index: 2;
            margin-top: -4px; /* Đẩy lên dính liền với slider */
        }
        .marquee-content {
            font-size: 16px;
            line-height: 30px;
            font-family: Arial, sans-serif;
        }

        /* --- RESPONSIVE (Di động) --- */
        @media (max-width: 768px) {
            .mainSwiper {
                height: 250px; /* Mobile thì cho slider thấp lại */
            }
            .swiper-button-next, .swiper-button-prev {
                display: none; /* Ẩn nút bấm trên mobile cho đỡ vướng */
            }
        }
        /* --- HIỆU ỨNG KEN BURNS (Zoom chậm bức ảnh) --- */
        /* Mặc định ảnh ở trạng thái bình thường */
        .swiper-slide img {
            transform: scale(1);
            transition: transform 6s linear; /* Thời gian zoom khớp với thời gian autoplay */
        }

        /* Khi slide được active (đang hiện), bắt đầu phóng to ảnh */
        .swiper-slide-active img {
            transform: scale(1.1); /* Phóng to lên 110% */
        }

        /* Tùy chỉnh lại nút bấm cho đẹp hơn */
        .swiper-button-next, .swiper-button-prev {
            background: rgba(255, 255, 255, 0.1); /* Nền trong suốt mờ */
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px); /* Hiệu ứng kính mờ */
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: #0077b3;
            border-color: #0077b3;
            transform: scale(1.1); /* Nút cũng phóng to khi di chuột */
        }
    </style>
    <style>
        /* --- Ô TIN LỚN (MAIN) --- */
        #vip_news_block .vip-img-box {
            width: 100%;
            height: 320px !important; /* Chiều cao cố định */
            overflow: hidden;
            border: 1px solid #eee;
            background: #f0f0f0;
            margin-bottom: 10px;
            position: relative;
        }

        #vip_news_block #vip_main_image {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block;
            transition: transform 0.5s ease;
        }

        #vip_news_block:hover #vip_main_image {
            transform: scale(1.05);
        }

        #vip_main_title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 5px 0;
            line-height: 1.4;
            height: 52px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .post-date-main { font-size: 13px; color: #999; margin-bottom: 10px; font-style: italic; }
        #vip_main_desc { color: #555; font-size: 14px; line-height: 1.6; text-align: justify; }

        /* --- DANH SÁCH TIN NHỎ --- */
        #vip_news_list { list-style: none; padding: 0; margin: 0; }

        .news-item { margin-bottom: 10px; padding: 8px; border-radius: 6px; cursor: pointer; transition: all 0.2s; border-bottom: 1px dashed #eee; background: #fff; }
        .news-item:hover, .news-item.active { background-color: #f0f9ff; border-left: 3px solid #0099cc; }
        .news-item a { display: flex; align-items: flex-start; text-decoration: none; color: #333; width: 100%; }

        .thumb-box { width: 90px; height: 65px; flex-shrink: 0; margin-right: 10px; overflow: hidden; border-radius: 3px; border: 1px solid #eee; }
        .thumb-box img { width: 100%; height: 100%; object-fit: cover; }

        .info-box h3 { font-size: 13px; font-weight: 600; margin: 0 0 5px 0; line-height: 1.4; color: #444; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .news-item:hover h3 { color: #0077b3; }
        .small-date { font-size: 11px; color: #aaa; }
    </style>
    <style>
        /* --- CSS SIDEBAR WIDGETS --- */

        /* Cấu trúc chung của Widget */
        .sidebar-widget {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); /* Đổ bóng nhẹ sang trọng */
            border: 1px solid #eef2f5;
            margin-bottom: 30px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .sidebar-widget:hover {
            transform: translateY(-5px); /* Nổi lên khi di chuột */
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Tiêu đề Widget */
        .widget-title {
            background: #f8fbff;
            margin: 0;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 700;
            color: #0077b3;
            text-transform: uppercase;
            border-bottom: 2px solid #eef2f5;
            letter-spacing: 0.5px;
        }
        .widget-title i { margin-right: 8px; }
        .widget-title.text-danger { color: #d9534f; }
        /* Riêng title hotline màu đỏ */

        .widget-content { padding: 20px; }

        /* 1. Widget Hợp tác */
        .widget-coop .desc {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: justify;
        }

        .btn-modern {
            display: block;
            width: 100%;
            padding: 10px;
            text-align: left;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            margin-bottom: 10px;
            border: none;
            transition: all 0.3s;
            color: #fff;
        }
        .btn-modern i { width: 20px; text-align: center; margin-right: 5px; }

        .btn-primary-custom {
            background: linear-gradient(45deg, #0077b3, #0099cc);
        }
        .btn-primary-custom:hover { background: linear-gradient(45deg, #005f8f, #0077b3); color: #fff; box-shadow: 0 4px 10px rgba(0, 119, 179, 0.3); }

        .btn-warning-custom {
            background: linear-gradient(45deg, #f0ad4e, #ffc107);
        }
        .btn-warning-custom:hover { background: linear-gradient(45deg, #ec971f, #f0ad4e); color: #fff; box-shadow: 0 4px 10px rgba(240, 173, 78, 0.3); }

        /* 2. Widget Hotline */
        .hotline-item {
            display: flex;
            align-items: center;
            padding: 5px 0;
        }
        .icon-box {
            width: 50px;
            height: 50px;
            background: #f4f6f8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        .icon-box img { width: 30px; }
        .icon-box i { font-size: 24px; }
        .text-blue { color: #0077b3; }

        .info-box .label {
            display: block;
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            font-weight: 600;
        }
        .info-box .phone-number {
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: 0.5px;
            font-family: Arial, sans-serif;
        }
        .phone-number.text-red { color: #d9534f; }
        .phone-number.text-blue { color: #0077b3; }

        .divider {
            height: 1px;
            background: #eee;
            margin: 15px 0;
            border-bottom: 1px dashed #ddd; /* Nét đứt ngăn cách 2 số */
        }

        /* 3. Widget Video */
        .widget-video .widget-content.p-0 { padding: 0; }
        .video-thumb {
            position: relative;
            overflow: hidden;
            height: 200px;
        }
        .video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .widget-video:hover .video-thumb img { transform: scale(1.1); }

        /* Nút Play đẹp */
        .play-btn {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
        }
        .play-circle {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d9534f;
            font-size: 20px;
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            animation: pulse-white 2s infinite;
        }
        .play-btn:hover .play-circle {
            background: #d9534f;
            color: #fff;
            transform: scale(1.1);
        }

        .video-caption {
            padding: 15px;
            background: #fff;
        }
        .video-caption a {
            color: #333;
            font-weight: 600;
            font-size: 14px;
            line-height: 1.4;
            text-decoration: none;
            display: block;
        }
        .video-caption a:hover { color: #0077b3; }

        /* Animation nút Play */
        @keyframes pulse-white {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
    </style>
    {{-- JAVASCRIPT CẤU HÌNH SWIPER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper('.mainSwiper', {
                spaceBetween: 0,

                // --- CẤU HÌNH HIỆU ỨNG CREATIVE (XỊN) ---
                effect: 'creative',
                creativeEffect: {
                    prev: {
                        shadow: true, // Tạo bóng đổ cho slide cũ
                        translate: ['-20%', 0, -1], // Slide cũ lùi lại và dịch sang trái 20%
                    },
                    next: {
                        translate: ['100%', 0, 0], // Slide mới trượt từ phải vào
                    },
                },

                speed: 1000, // Tốc độ chuyển cảnh: 1 giây (cho mượt)

                autoplay: {
                    delay: 5000, // 5 giây tự chuyển
                    disableOnInteraction: false, // Người dùng chạm vào vẫn tự chạy tiếp
                },

                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                    dynamicBullets: true, // Chấm tròn tự co giãn kích thước
                },

                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },

                loop: true, // Vòng lặp
            })
        })
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainImage = document.getElementById('vip_main_image')
            const mainTitle = document.getElementById('vip_main_title')
            const mainDesc = document.getElementById('vip_main_desc')
            const mainTime = document.getElementById('vip_main_time')
            const mainLinks = document.querySelectorAll('.vip-main-link')
            const listItems = document.querySelectorAll('.news-item')

            listItems.forEach(item => {
                item.addEventListener('mouseenter', function () {
                    // Xóa class active cũ
                    listItems.forEach(i => i.classList.remove('active'))
                    this.classList.add('active')

                    // Lấy dữ liệu
                    const newImg = this.getAttribute('data-image')
                    const newTitle = this.getAttribute('data-title')
                    const newDesc = this.getAttribute('data-desc')
                    const newLink = this.getAttribute('data-link')
                    const newTime = this.getAttribute('data-time')

                    // Hiệu ứng mờ
                    mainImage.style.opacity = 0.6

                    setTimeout(() => {
                        // Cập nhật nội dung
                        mainImage.src = newImg
                        mainTitle.innerText = newTitle
                        mainDesc.innerText = newDesc
                        mainTime.innerText = newTime
                        mainLinks.forEach(link => link.href = newLink)

                        // FORCE STYLE LẠI LẦN NỮA CHO CHẮC
                        mainImage.style.width = '100%'
                        mainImage.style.height = '100%'
                        mainImage.style.objectFit = 'cover'

                        mainImage.style.opacity = 1
                    }, 150)
                })
            })
        })
    </script>
@endsection
