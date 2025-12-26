<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<footer id="main-footer">
    <div class="footer-overlay"></div>
    <div class="container">

        <div class="row top-footer">
            <div class="col-md-7 mb-4">
                <h4 class="footer-title">CÔNG TY CỔ PHẦN CÔNG NGHỆ FARICH VIỆT NAM</h4>
                <div class="contact-info">
                    <ul class="list-unstyled">
                        <li>
                            <i class="fas fa-map-marker-alt theme-icon"></i>
                            <span><strong>Trụ sở:</strong> Số nhà 1, Ngõ 271 Đường Lạc Long Quân, Phường Nghĩa Đô, Quận Cầu Giấy, Hà Nội, Việt Nam</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt theme-icon"></i>
                            <span><strong>Điện thoại:</strong> <a
                                    href="tel:{{ site_info('phone') }}">{{ site_info('phone') }}</a></span>
                        </li>
                        <li>
                            <i class="fas fa-headset theme-icon"></i>
                            <span><strong>Hotline KD:</strong> <a href="tel:{{ site_info('hotline') }}"
                                                                  class="highlight">{{ site_info('hotline') }}</a> </span>
                        </li>
                        <li>
                            <i class="fas fa-tools theme-icon"></i>
                            <span><strong>Dịch vụ O&M:</strong> <a
                                    href="tel:{{ site_info('om_phone') }}">{{ site_info('om_phone') }}</a></span>
                        </li>
                        <li>
                            <i class="fas fa-globe theme-icon"></i>
                            <span><strong>Website:</strong> <a href="{{ site_info('website') }}"
                                                               target="_blank">{{ site_info('website') }}</a></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope theme-icon"></i>
                            <span><strong>Email:</strong> <a
                                    href="mailto:{{ site_info('email') }}">{{ site_info('email') }}</a></span>
                        </li>
                    </ul>

                    <hr class="footer-divider" style="border-top: 1px solid rgba(255,255,255,0.1);">

                    <h5 class="sub-title">VĂN PHÒNG ĐẠI DIỆN MIỀN TRUNG</h5>
                    <ul class="list-unstyled contact-info">
                        <li>
                            <i class="fas fa-building theme-icon"></i>
                            <span>{{ site_info('office_address') }}</span>
                        </li>
                        <li>
                            <i class="fas fa-phone theme-icon"></i>
                            <span><a href="{{ site_info('hotline') }}">{{ site_info('hotline') }}</a></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="footer-box form-box">
                    <h4 class=" text-center" style="color: #0077b3; margin-bottom: 20px; font-weight: 700;">
                        ĐĂNG KÝ TƯ
                        VẤN</h4>
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group mb-2">
                            <input type="text" name="name" class="form-control" placeholder="Họ tên của bạn" required>
                        </div>
                        <div class="form-group mb-2">
                            <input type="text" name="phone" class="form-control" placeholder="Số điện thoại" required>
                        </div>
                        <div class="form-group mb-2">
                            <input type="email" name="email" class="form-control" placeholder="Email liên hệ" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 font-weight-bold"
                                style="border-radius: 4px;">GỬI YÊU CẦU
                        </button>
                    </form>
                </div>

                <div class="mt-4" style="width: 100%;">
                    <h4 class="footer-title">KẾT NỐI VỚI CHÚNG TÔI</h4>

                    {{-- Bọc trong thẻ div style width 100% để đảm bảo nó bung hết cỡ --}}
                    <div style="background: #fff; border-radius: 4px; overflow: hidden;">
                        <div class="fb-page"
                             data-href="{{ site_info('facebook') }}"
                             data-tabs="timeline"
                             data-width="500" {{-- MẸO: Đặt 500 để nó tự bung full chiều rộng cột --}}
                             data-height="320" {{-- Tăng chiều cao lên để bằng với Form đăng ký --}}
                             data-small-header="false" {{-- false = Hiện ảnh bìa to (Nhìn đẹp hơn) --}}
                             data-adapt-container-width="true"
                             data-hide-cover="false"
                             data-show-facepile="true">

                            <blockquote cite="{{ site_info('facebook') }}" class="fb-xfbml-parse-ignore">
                                <a href="{{ site_info('facebook') }}">Farich VN</a>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="footer-divider-long" style="border-top: 1px solid rgba(255,255,255,0.1);">

        <div class="row bottom-footer">
            <div class="col-md-4 col-sm-6 footer-col">
                <h4 class="footer-title">GIỚI THIỆU</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('client.about.overview') }}">Tổng quan công ty</a></li>
                    <li><a href="{{ route('client.about.leadership') }}">Cơ cấu tổ chức</a></li>
                    <li><a href="{{ route('client.project') }}">Dự án tiêu biểu</a></li>
                    <li><a href="{{ route('client.recruitment') }}">Tuyển dụng</a></li>
                    <li><a href="{{ route('client.contact') }}">Liên hệ</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-sm-6 footer-col">
                <h4 class="footer-title">CÔNG NGHỆ XỬ LÝ</h4>
                <ul class="footer-links">
                    {{-- Kiểm tra xem biến có tồn tại không (đã share ở AppServiceProvider) --}}
                    @if(isset($technologies_menu) && count($technologies_menu) > 0)
                        @foreach($technologies_menu as $tech)
                            <li>
                                <a href="{{ route('client.technologies.detail', $tech->slug) }}">
                                    {{ $tech->name }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><a href="#">Công nghệ AAO</a></li>
                        <li><a href="#">Công nghệ MBR</a></li>
                        <li><a href="#">Xử lý hóa lý</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-md-4 col-sm-6 footer-col">
                <h4 class="footer-title">HỖ TRỢ KHÁCH HÀNG</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('client.about.privacy') }}">Chính sách bảo mật</a></li>
                    <li><a href="#">Điều khoản sử dụng</a></li>
                </ul>

                <div class="social-links mt-3" style="margin-top: 20px;">
                    <h4 class="footer-title" style="font-size: 14px; border: none; margin-bottom: 10px;">KẾT NỐI VỚI
                        CHÚNG TÔI</h4>
                    <a href="{{ site_info('facebook') }}" target="_blank" class="social-btn fb"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn yt"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-btn li"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

    </div>
    <div class="copyright-bar" style="background: #111; padding: 15px 0; margin-top: 40px; border-top: 1px solid #333;">
        <div class="container text-center">
            <p style="margin: 0; color: #777; font-size: 13px;">
                Copyright © {{ date('Y') }} <strong>Farich VN</strong>. All Rights Reserved.
                <span class="hidden-xs">| Thiết kế và phát triển bởi Farich VN.</span>
            </p>
        </div>
    </div>
</footer>

<style>
    /* --- CẤU TRÚC CHUNG (BLUE THEME) --- */
    #main-footer {
        margin-top: 80px;
        /* Chuyển sang màu Xanh Than (Deep Navy) thay vì xám đen */
        background-color: #0f2b46;

        /* Ảnh nền mờ */
        background-image: url('https://www.ecobaent.vn/templates/images/ecoba-footer.png');
        background-repeat: no-repeat;
        background-position: bottom center;
        background-size: cover;

        color: #e6f7ff; /* Màu chữ trắng hơi xanh nhẹ */
        padding-top: 60px;
        font-size: 14px;

        /* Viền trên màu Xanh Tươi */
        border-top: 4px solid #0099cc;
    }

    /* --- TIÊU ĐỀ --- */
    .footer-title {
        color: #ffffff;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 20px;
        font-size: 16px;
        position: relative;
        padding-bottom: 10px;
    }

    /* Gạch chân dưới tiêu đề màu Xanh Tươi */
    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 3px;
        background-color: #0099cc;
    }

    .sub-title {
        color: #fff;
        font-weight: 600;
        font-size: 14px;
        margin-top: 25px;
        margin-bottom: 15px;
    }

    .footer-heading {
        color: #80d4ff; /* Màu xanh sáng cho tiêu đề cột */
        font-size: 14px;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 15px;
        margin-top: 10px;
    }

    /* --- ICON & LIÊN HỆ --- */
    .contact-info li {
        margin-bottom: 12px;
        line-height: 1.6;
        display: flex;
    }

    /* Class thay thế cho text-success */
    .theme-icon {
        width: 25px;
        color: #0099cc; /* Màu icon xanh tươi */
        margin-right: 10px;
        margin-top: 4px;
    }

    .contact-info a {
        color: #e6f7ff;
        text-decoration: none;
    }
    .contact-info a:hover {
        color: #0099cc;
    }

    .highlight {
        color: #ffcc00 !important; /* Hotline đổi sang màu vàng/cam cho nổi trên nền xanh */
        font-weight: bold;
    }

    /* --- FORM ĐĂNG KÝ --- */
    .form-box {
        background: #ffffff;
        padding: 25px;
        border-radius: 6px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    /* SỬA LỖI QUAN TRỌNG: Màu chữ trong input */
    .form-box input {
        background: #f0f8ff; /* Nền xanh siêu nhạt */
        border: 1px solid #b3d9ff;
        color: #333333; /* Chữ màu đen (Quan trọng) */
        height: 45px;
        border-radius: 4px;
    }
    .form-box input:focus {
        background: #fff;
        border-color: #0099cc;
        box-shadow: 0 0 0 3px rgba(0, 153, 204, 0.2);
        outline: none;
    }

    /* Nút Gửi màu xanh dương */
    .form-box button[type="submit"] {
        background-color: #0099cc;
        border: none;
        padding: 12px;
        font-size: 15px;
        text-transform: uppercase;
        color: #fff;
        transition: all 0.3s;
    }
    .form-box button[type="submit"]:hover {
        background-color: #0077b3;
        transform: translateY(-2px);
    }

    /* --- LINK LIÊN KẾT --- */
    .footer-links {
        list-style: none;
        padding: 0;
    }
    .footer-links li {
        margin-bottom: 10px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        padding-bottom: 10px;
    }
    .footer-links li:last-child {
        border-bottom: none;
    }
    .footer-links a {
        color: #e6f7ff;
        text-decoration: none;
        transition: padding-left 0.2s;
    }
    .footer-links a:hover {
        color: #0099cc;
        padding-left: 5px;
    }

    /* --- COPYRIGHT --- */
    .copyright {
        background-color: #081b2e; /* Màu xanh đen rất tối */
        color: #8899a6;
        margin-top: 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }
</style>
