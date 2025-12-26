@extends('layouts.client')
{{-- Title động theo tên dịch vụ --}}
@section('title', $service->name . ' - Farich VN')
@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <span>
                            <a href="{{ route('client.home') }}">
                                <i class="glyphicon glyphicon-home"></i> Trang chủ
                            </a>
                        </span>
                        /
                        <span>
                            <a href="{{ route('client.services') }}">Dịch vụ</a>
                        </span>
                        / <span class="current">{{ $service->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project" id="product_detail">
        <div class="container">
            <div class="row custom-project-list">

                <div class="col-xs-12 col-sm-3 col-md-3 col_left">

                    <div class="box">
                        <div class="title">
                            <h3>Danh mục Dịch vụ</h3>
                        </div>
                        <div class="boxlink">
                            <ul class="list-unstyled">
                                @foreach($sidebar_services as $item)
                                    <li>
                                        {{-- Logic: Nếu đang xem bài này thì tô màu xanh và đậm --}}
                                        » <a href="{{ route('client.service.detail', ['slug' => $item->slug]) }}"
                                             style="{{ $service->id === $item->id ? 'color: #28a745; font-weight: bold;' : '' }}">
                                            {{ $item->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    @include('partials.client.sidebar-about')

                </div>

                <div class="col-xs-12 col-sm-9 col-md-9">

                    {{-- Tiêu đề Dịch vụ --}}
                    <div class="title3">
                        <h1 class="custom-detail"
                            style="font-size: 26px; font-weight: bold; margin-bottom: 25px; text-transform: uppercase; color: #333;">
                            {{ $service->name }}
                        </h1>
                    </div>

                    {{-- Nội dung bài viết (Rich Text) --}}
                    <div class="service-content" style="text-align: justify;">
                        @if($service->content)
                            {!! $service->content !!}
                        @else
                            <div class="alert alert-info">Nội dung đang được cập nhật...</div>
                        @endif
                    </div>

                    {{-- --- PHẦN MỚI: THƯ VIỆN ẢNH (GALLERY) --- --}}
                    @if(!empty($service->gallery) && count($service->gallery) > 0)
                        <div class="service-gallery mt-5"
                             style="margin-top: 40px; border-top: 1px dashed #ddd; padding-top: 30px;">
                            <h3 style="font-size: 20px; font-weight: bold; color: #006a32; margin-bottom: 20px; border-left: 4px solid #28a745; padding-left: 10px;">
                                HÌNH ẢNH HOẠT ĐỘNG
                            </h3>

                            <div class="row">
                                @foreach($service->gallery as $image)
                                    <div class="col-md-4 col-sm-6 col-xs-6" style="margin-bottom: 20px;">
                                        <div class="gallery-item">
                                            {{-- THAY ĐỔI Ở ĐÂY --}}
                                            <a href="{{ asset('storage/' . $image) }}"
                                               data-fancybox="gallery"
                                               data-caption="Hình ảnh hoạt động: {{ $service->name }}">

                                                <img src="{{ asset('storage/' . $image) }}"
                                                     alt="Ảnh hoạt động {{ $service->name }}"
                                                     class="img-responsive img-thumbnail"
                                                     style="width: 100%; height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Nút kêu gọi hành động (Call to Action) --}}
                    <div class="cta-box"
                         style="background: #f9f9f9; padding: 20px; border-left: 5px solid #28a745; margin-top: 30px;">
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Quý khách hàng có nhu cầu tư vấn về dịch vụ này?</strong>
                        </p>
                        <p style="margin-bottom: 15px; color: #666;">
                            Hãy liên hệ ngay với Farich VN để được hỗ trợ giải pháp tối ưu nhất.
                        </p>
                        <a href="tel:0901687788" class="btn btn-success" style="font-weight: bold;">
                            <i class="fa fa-phone"></i> 0901 68 7788
                        </a>
                        <a href="{{ url('/lien-he') }}" class="btn btn-default" style="margin-left: 10px;">
                            <i class="fa fa-envelope"></i> Gửi yêu cầu
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <style>
        /* --- CSS CHO TRANG CHI TIẾT DỊCH VỤ --- */

        /* 1. Xử lý ảnh trong bài viết (tránh bị tràn màn hình) */
        .service-content img {
            max-width: 100% !important;
            height: auto !important;
            display: block;
            margin: 15px auto; /* Căn giữa ảnh */
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1); /* Đổ bóng nhẹ */
        }

        .service-content h2,
        .service-content h3 {
            color: #006a32;
            margin-top: 25px;
            font-weight: bold;
        }

        .service-content ul,
        .service-content ol {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .service-content li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        /* 2. Hiệu ứng cho Gallery ảnh */
        .gallery-item img {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .gallery-item img:hover {
            transform: scale(1.03); /* Phóng to nhẹ khi di chuột */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border-color: #28a745;
        }
    </style>
@endsection

