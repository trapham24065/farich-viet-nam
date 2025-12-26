@extends('layouts.client')

@section('title', $product->name . ' - Farich VN')

@section('content')

    {{-- 1. BREADCRUMB (Đồng bộ style) --}}
    <section>
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                / <a href="{{ route('client.products') }}">Sản phẩm</a>
                / <span class="current">{{ $product->name }}</span>
            </div>
        </div>
    </section>

    {{-- 2. MAIN CONTENT --}}
    <section class="product-detail-page" style="padding: 30px 0;">
        <div class="container">
            <div class="row">

                {{-- SIDEBAR TRÁI --}}
                <div class="col-md-3 col_left">
                    {{-- Widget Danh mục sản phẩm --}}
                    <div class="sidebar-widget">
                        <h3 class="widget-title">SẢN PHẨM NỔI BẬT</h3>
                        <ul class="sidebar-list">
                            @foreach($sidebar_products as $item)
                                <li class="{{ $product->id == $item->id ? 'active' : '' }}">
                                    <a href="{{ route('client.product.detail', ['slug' => $item->slug]) }}">
                                        <i class="fas fa-angle-right"></i> {{ $item->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Widget Liên hệ (Dùng lại của trang trước) --}}
                    @include('partials.client.sidebar-about')
                </div>

                {{-- NỘI DUNG SẢN PHẨM --}}
                <div class="col-md-9">

                    <div class="row product-top-info" style="margin-bottom: 40px;">

                        {{-- Cột Ảnh (Gallery) --}}
                        <div class="col-md-6 col-sm-6">
                            {{-- Ảnh chính --}}
                            <div class="main-image-container">
                                <a id="main-link" href="{{ $product->thumbnail_url }}" data-fancybox="product_gallery">
                                    <img id="main-img" src="{{ $product->thumbnail_url }}"
                                         alt="{{ $product->name }}">
                                </a>
                            </div>

                            {{-- Thumbnails Carousel --}}
                            @if(!empty($product->gallery) && count($product->gallery) > 0)
                                <div class="product-thumbnails mt-2">
                                    <div class="owl-carousel owl-theme" id="thumb-carousel">
                                        {{-- Thumb ảnh gốc --}}
                                        <div class="item thumb-item active"
                                             onclick="changeImage('{{ $product->thumbnail_url }}', this)">
                                            <img src="{{ $product->thumbnail_url }}" alt="">
                                        </div>
                                        {{-- Thumb ảnh gallery --}}
                                        @foreach($product->gallery as $img)
                                            <div class="item thumb-item"
                                                 onclick="changeImage('{{ asset('storage/'.$img) }}', this)">
                                                <img src="{{ asset('storage/'.$img) }}" alt="">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                {{-- Hidden links for Fancybox gallery --}}
                                <div style="display:none;">
                                    @foreach($product->gallery as $img)
                                        <a href="{{ asset('storage/'.$img) }}" data-fancybox="product_gallery"></a>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Cột Thông tin --}}
                        <div class="col-md-6 col-sm-6">
                            <h1 class="product-title">{{ $product->name }}</h1>
                            <div class="product-meta">
                                <span><i class="fas fa-tag"></i> Mã SP: <strong>{{ $product->id }}</strong></span> |
                                <span><i class="fas fa-check-circle"></i> Tình trạng: <strong>Còn hàng</strong></span>
                            </div>

                            <hr class="divider">

                            <div class="product-description">
                                @if($product->description)
                                    {!! nl2br(e($product->description)) !!}
                                @else
                                    <p class="text-muted">Đang cập nhật thông tin...</p>
                                @endif
                            </div>

                            <div class="cta-actions">
                                <a href="tel:{{ site_info('hotline') }}" class="btn btn-primary-custom btn-lg w-100">
                                    <i class="fa fa-phone-alt"></i> TƯ VẤN NGAY: {{ site_info('hotline') }}
                                </a>
                                <a href="#content-detail" class="btn btn-outline-custom w-100 mt-2">
                                    <i class="fa fa-info-circle"></i> Xem chi tiết kỹ thuật
                                </a>
                            </div>
                        </div>

                    </div>

                    {{-- TAB MÔ TẢ CHI TIẾT --}}
                    <div class="product-content-detail" id="content-detail">
                        <ul class="nav nav-tabs custom-tabs" role="tablist">
                            <li role="presentation" class="active">
                                <a href="#mota" aria-controls="mota" role="tab" data-toggle="tab">
                                    <i class="fas fa-file-alt"></i> MÔ TẢ CHI TIẾT
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content custom-tab-content">
                            <div role="tabpanel" class="tab-pane active" id="mota">
                                <div class="the-content">
                                    @if($product->content)
                                        {!! $product->content !!}
                                    @else
                                        <p class="text-center text-muted">Nội dung đang cập nhật...</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- SCRIPT --}}
    <script>
        function changeImage (src, element) {
            // 1. Đổi ảnh chính (Fade effect nhẹ)
            $('#main-img').fadeOut(200, function () {
                $(this).attr('src', src).fadeIn(200)
            })
            document.getElementById('main-link').href = src

            // 2. Active thumbnail
            $('.thumb-item').removeClass('active')
            element.classList.add('active')
        }

        $(document).ready(function () {
            $('#thumb-carousel').owlCarousel({
                margin: 10,
                nav: true,
                dots: false,
                items: 4,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
            })
        })
    </script>
@endsection

@push('styles')
    <style>
        /* --- SIDEBAR STYLE (Đồng bộ) --- */
        .sidebar-widget { margin-bottom: 30px; border: 1px solid #eee; border-radius: 4px; overflow: hidden; }
        .widget-title { background: #f4f4f4; padding: 12px 15px; margin: 0; font-size: 16px; font-weight: bold; color: #333; text-transform: uppercase; border-bottom: 1px solid #ddd; border-left: 4px solid #0077b3; }
        .sidebar-list { list-style: none; padding: 0; margin: 0; }
        .sidebar-list li { border-bottom: 1px dashed #eee; }
        .sidebar-list li a { display: block; padding: 10px 15px; color: #555; text-decoration: none; transition: all 0.2s; font-size: 14px; }
        .sidebar-list li a i { font-size: 12px; margin-right: 5px; color: #ccc; }
        .sidebar-list li:hover a, .sidebar-list li.active a { color: #0077b3; background: #f9fbff; font-weight: 600; padding-left: 20px; }
        .sidebar-list li:hover a i, .sidebar-list li.active a i { color: #0077b3; }

        /* --- PRODUCT IMAGES --- */
        .main-image-container {
            border: 1px solid #eee;
            padding: 5px;
            margin-bottom: 15px;
            border-radius: 4px;
            background: #fff;
        }
        #main-img {
            width: 100%;
            height: 350px;
            object-fit: contain; /* Giữ nguyên tỉ lệ ảnh */
            display: block;
        }

        .thumb-item {
            cursor: pointer;
            border: 2px solid #eee;
            border-radius: 4px;
            overflow: hidden;
            opacity: 0.6;
            transition: all 0.3s;
            height: 70px;
        }
        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .thumb-item:hover, .thumb-item.active {
            opacity: 1;
            border-color: #0077b3;
        }

        /* --- PRODUCT INFO --- */
        .product-title { font-size: 24px; font-weight: bold; color: #333; margin-top: 0; line-height: 1.3; }
        .product-meta { font-size: 13px; color: #888; margin-top: 10px; }
        .divider { margin: 15px 0; border-top: 1px solid #eee; }
        .product-description { color: #555; line-height: 1.6; margin-bottom: 25px; font-size: 15px; }

        /* Buttons */
        .btn-primary-custom {
            background: #0077b3;
            border: none;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            padding: 12px;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover { background: #005f8f; box-shadow: 0 4px 10px rgba(0, 119, 179, 0.3); color: #fff; }

        .btn-outline-custom {
            background: #fff;
            border: 1px solid #ddd;
            color: #666;
            padding: 10px;
            font-weight: 600;
        }
        .btn-outline-custom:hover { background: #f9f9f9; border-color: #ccc; color: #333; }
        .w-100 { width: 100%; display: block; }
        .mt-2 { margin-top: 10px; }

        /* --- TABS --- */
        .custom-tabs > li > a {
            font-weight: bold;
            color: #555;
            background: #f9f9f9;
            margin-right: 5px;
            border: 1px solid #ddd;
            border-bottom: none;
        }
        .custom-tabs > li.active > a {
            color: #0077b3;
            background: #fff;
            border-top: 3px solid #0077b3;
        }
        .custom-tab-content {
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
            background: #fff;
        }

        /* Content Style */
        .the-content img { max-width: 100%; height: auto; margin: 10px auto; display: block; }
        .the-content ul { padding-left: 20px; margin-bottom: 15px; }
        .the-content p { margin-bottom: 15px; line-height: 1.6; text-align: justify; }

        /* Carousel Nav */
        #thumb-carousel .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 25px;
            height: 25px;
            background: rgba(0, 0, 0, 0.5) !important;
            color: #fff !important;
            border-radius: 50%;
            display: flex !important;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        #thumb-carousel .owl-prev { left: -10px; }
        #thumb-carousel .owl-next { right: -10px; }
    </style>
@endpush
