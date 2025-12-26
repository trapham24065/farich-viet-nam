@extends('layouts.client')

@section('title', 'Liên hệ - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="breadcrumb">
                <span><a href="{{ route('client.home') }}">Trang chủ</a></span> /
                <span class="current">Liên hệ</span>
            </div>
        </div>
    </section>

    <section class="contact-page" style="padding: 40px 0; background: #fff;">
        <div class="container">

            {{-- Tiêu đề trang --}}
            <div class="row text-center" style="margin-bottom: 40px;">
                <div class="col-md-12">
                    <h1 class="text-uppercase" style="color: #0077b3; font-weight: bold; margin-bottom: 10px;">
                        Liên hệ với chúng tôi
                    </h1>
                    <p style="color: #666;">Hãy để lại thông tin, chúng tôi sẽ giải đáp mọi thắc mắc của bạn.</p>
                    <div style="width: 60px; height: 3px; background: #0099cc; margin: 10px auto;"></div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6" style="margin-bottom: 30px;">
                    <div class="contact-info-box">
                        <h3 class="contact-title">CÔNG TY CỔ PHẦN CÔNG NGHỆ FARICH VIỆT NAM</h3>

                        <ul class="list-unstyled info-list">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Địa chỉ:</strong><br>
                                    {{-- Thay bằng dữ liệu động --}}
                                    {{ site_info('address') }}
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <div>
                                    <strong>Điện thoại:</strong>
                                    <a href="tel:{{ site_info('phone') }}">{{ site_info('phone') }}</a> <br>

                                    <strong>Hotline Kinh doanh:</strong>
                                    <a href="tel:{{ site_info('hotline') }}" class="text-danger">
                                        {{ site_info('hotline') }}
                                    </a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-tools"></i>
                                <div>
                                    <strong>Dịch vụ O&M (Bảo trì & Vận hành):</strong> <br>
                                    @if(site_info('om_phone'))
                                        <a href="tel:{{ site_info('om_phone') }}"
                                           style="color: #0099cc; font-weight: bold;">
                                            {{ site_info('om_phone') }}
                                        </a>
                                    @else
                                        <span>Đang cập nhật</span>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email:</strong>
                                    <a href="mailto:{{ site_info('email') }}">{{ site_info('email') }}</a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-id-card"></i>
                                <div>
                                    <strong>Mã số thuế:</strong> {{ site_info('tax_id') }}
                                </div>
                            </li>
                        </ul>

                        {{-- MAP IFRAME ĐỘNG --}}
                        <div class="map-container mt-4" style="margin-top: 20px; border: 1px solid #ddd; padding: 5px;">
                            {{-- Dùng {!! !!} để render mã HTML iframe --}}
                            @if(site_info('map_iframe'))
                                {!! site_info('map_iframe') !!}
                            @else
                                <p class="text-center py-5">Bản đồ chưa được cập nhật.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="contact-form-box">
                        <h3 class="contact-title">GỬI TIN NHẮN</h3>
                        <p style="margin-bottom: 20px;">Vui lòng điền thông tin vào form dưới đây, chúng tôi sẽ liên hệ
                            lại sớm nhất.</p>

                        @if(session('success'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('client.contact.submit') }}" method="POST">
                            @csrf
                            {{-- Bẫy Honeypot chống spam --}}
                            <div style="display: none; opacity: 0; position: absolute; left: -9999px;">
                                <label>Nếu bạn là người, đừng điền vào ô này</label>
                                <input type="text" name="confirm_fax" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label>Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control input-lg"
                                       placeholder="Nhập họ tên của bạn" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control input-lg"
                                               placeholder="Email liên hệ" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Số điện thoại</label>
                                        <input type="text" name="phone" class="form-control input-lg"
                                               placeholder="Số điện thoại">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tiêu đề <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control input-lg"
                                       placeholder="Ví dụ: Cần tư vấn xử lý nước thải..." required>
                            </div>

                            <div class="form-group">
                                <label>Nội dung <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control input-lg" rows="5"
                                          placeholder="Nhập nội dung chi tiết..." required></textarea>
                            </div>

                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-success btn-lg px-5 font-weight-bold">
                                    <i class="fas fa-paper-plane"></i> GỬI LIÊN HỆ
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <style>
        /* --- TRANG LIÊN HỆ (BLUE THEME) --- */
        .contact-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
            position: relative;
        }

        /* Vạch xanh trang trí dưới tiêu đề (Màu xanh tươi) */
        .contact-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: #0099cc; /* Đổi từ #28a745 sang #0099cc */
        }

        /* Danh sách thông tin */
        .info-list li {
            display: flex;
            margin-bottom: 20px;
            font-size: 15px;
            color: #555;
        }

        /* Icon tròn */
        .info-list li i {
            width: 40px;
            height: 40px;
            background: #e6f7ff; /* Nền xanh siêu nhạt */
            color: #0099cc; /* Icon màu xanh tươi */
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            margin-right: 15px;
            flex-shrink: 0;
            font-size: 18px;
        }

        /* Form liên hệ */
        .contact-form-box {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .contact-form-box label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .contact-form-box .form-control {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: none;
            padding: 10px 15px;
            height: auto;
        }

        /* Hiệu ứng khi bấm vào ô nhập liệu */
        .contact-form-box .form-control:focus {
            border-color: #0099cc; /* Viền xanh tươi */
            box-shadow: 0 0 0 3px rgba(0, 153, 204, 0.1);
        }

        /* Nút Gửi */
        .contact-form-box .btn-success {
            background: #0099cc; /* Màu xanh tươi */
            border: none;
            padding: 12px 30px;
            text-transform: uppercase;
            transition: all 0.3s;
        }

        .contact-form-box .btn-success:hover {
            background: #0077b3; /* Đậm hơn khi di chuột */
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 153, 204, 0.3);
        }
        /* --- SỬA LỖI TRÀN BẢN ĐỒ --- */
        .map-container {
            width: 100%;
            height: 350px; /* Đặt chiều cao cố định cho khung bản đồ đẹp hơn */
            overflow: hidden; /* Cắt bỏ phần thừa nếu có */
            border: 1px solid #ddd;
            padding: 5px;
            background: #fff;
            border-radius: 4px;
        }

        .map-container iframe {
            width: 100% !important; /* Bắt buộc full chiều rộng */
            height: 100% !important; /* Bắt buộc full chiều cao */
            display: block;
            border: none;
        }
    </style>
@endsection
