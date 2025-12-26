@extends('layouts.client')

@section('title', 'Chính sách bảo mật - Farich VN')

@section('content')

    {{-- BREADCRUMB --}}
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                        / <span class="current">Chính sách bảo mật</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="project" id="product_detail">
        <div class="container">
            <div class="row">

                {{-- SIDEBAR --}}
                <div class="col-xs-12 col-sm-4 col-md-4 col_left">
                    @include('partials.client.sidebar-about')
                </div>

                {{-- NỘI DUNG CHÍNH --}}
                <div class="col-xs-12 col-sm-8 col-md-8 news_detail">
                    <div class="title3">
                        <h1 class="custom-detail"><p>Chính sách bảo mật</p></h1>
                    </div>

                    <div class="top20">
                        {{-- KHUNG NỘI DUNG VĂN BẢN --}}
                        <div class="policy-content-wrapper">
                            <div class="the-content">
                                {!! $about->privacy_policy ?? '<div class="alert alert-warning">Nội dung đang cập nhật...</div>' !!}
                            </div>
                        </div>

                        {{-- CHỮ KÝ HOẶC THÔNG TIN LIÊN HỆ CUỐI TRANG --}}
                        <div class="policy-footer mt-4">
                            <p><strong>{{site_info('company_name')}}</strong></p>
                            <p>Mọi thắc mắc về chính sách bảo mật, vui lòng liên hệ: <a
                                    href="mailto:{{ site_info('email') }}">{{ site_info('email') }}</a></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        /* CSS CHO TRANG NỘI DUNG ĐƠN (Privacy, Terms...) */

        .policy-content-wrapper {
            background: #fff;
            padding: 20px 0; /* Không cần padding ngang vì container đã lo */
        }

        /* Định dạng văn bản pháp lý */
        .the-content {
            font-family: Arial, sans-serif;
            color: #444;
            font-size: 15px;
            line-height: 1.8; /* Dãn dòng rộng hơn chút cho dễ đọc văn bản dài */
            text-align: justify;
        }

        .the-content h2, .the-content h3 {
            color: #0077b3; /* Màu xanh thương hiệu */
            font-weight: bold;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .the-content h2 { font-size: 22px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .the-content h3 { font-size: 18px; }

        .the-content ul {
            margin-bottom: 20px;
            padding-left: 20px;
        }
        .the-content li {
            margin-bottom: 10px;
        }

        .policy-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
            font-size: 14px;
            color: #666;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
        }
        .policy-footer a { color: #0077b3; font-weight: bold; }
    </style>
@endpush
