<header id="main-navigation">
    <div class="container">
        <nav class="desktop-menu">

            <div class="mobile-toggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars" style="font-size: 20px; margin-right: 10px;"></i>
                <span>DANH MỤC</span>
            </div>

            <ul class="main-nav">
                <li><a href="{{ route('client.home') }}">TRANG CHỦ</a></li>

                <li>
                    <a href="{{ route('client.about.overview') }}">GIỚI THIỆU <i class="fas fa-caret-down"></i></a>
                    <ul class="submenu">
                        <li class="{{ request()->routeIs('client.about') ? 'active' : '' }}">
                            <a href="{{ route('client.about.overview') }}"><i class="fas fa-angle-right"></i> Tổng quan
                                công
                                ty</a>
                        </li>
                        <li class="{{ request()->routeIs('client.about.leadership') ? 'active' : '' }}">
                            <a href="{{ route('client.about.leadership') }}"><i class="fas fa-angle-right"></i> Cơ cấu
                                tổ chức - Ban lãnh đạo</a>
                        </li>
                        <li class="{{ request()->routeIs('client.about.privacy') ? 'active' : '' }}">
                            <a href="{{ route('client.about.privacy') }}"><i class="fas fa-angle-right"></i> Chính sách
                                bảo mật</a>
                        </li>
                    </ul>
                </li>

                <li class="has-mega-menu">
                    <a href="{{ route('client.project') }}">DỰ ÁN <i class="fas fa-caret-down"></i></a>
                    <div class="mega-menu">
                        <div class="row">

                            {{-- CỘT 1: THEO LĨNH VỰC (Lấy tất cả Category) --}}
                            <div class="col-md-4 mega-column">
                                <h4>Theo lĩnh vực</h4>
                                <ul>
                                    @foreach($categories_global as $cat)
                                        <li>
                                            <a href="{{ route('client.project', ['category_id' => $cat->id]) }}">
                                                {{ $cat->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- CỘT 2: THEO THỜI GIAN (Lấy từ Database) --}}
                            <div class="col-md-4 mega-column">
                                <h4>Theo thời gian</h4>
                                <ul>
                                    @foreach($years_global as $key => $year)
                                        {{-- Chỉ hiện 5 năm gần nhất cho đẹp menu --}}
                                        @if($key < 5)
                                            <li>
                                                <a href="{{ route('client.project', ['year' => $year]) }}">
                                                    Dự án năm {{ $year }}
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Link xem tất cả --}}
                                    <li>
                                        <a href="{{ route('client.project') }}"
                                           style="color: #28a745; font-style: italic;">
                                            Xem tất cả...
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            {{-- CỘT 3: THEO VÙNG MIỀN (Link cứng có tham số lọc) --}}
                            <div class="col-md-4 mega-column">
                                <h4>Vùng miền</h4>
                                <ul>
                                    <li><a href="{{ route('client.project', ['region' => 'bac']) }}">Miền Bắc</a>
                                    </li>
                                    <li><a href="{{ route('client.project', ['region' => 'trung']) }}">Miền
                                            Trung</a></li>
                                    <li><a href="{{ route('client.project', ['region' => 'nam']) }}">Miền Nam</a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </li>
                <li>
                    <a href="#">DỊCH VỤ & SẢN PHẨM<i class="fas fa-caret-down"></i></a>
                    <ul class="submenu">
                        <li><a href="{{route('client.services')}}">Dịch vụ</a></li>
                        <li><a href="{{route('client.products')}}">Sản phẩm</a></li>
                    </ul>
                </li>
                <li class="{{ request()->routeIs('client.technologies*') ? 'active' : '' }}">
                    <a href="{{ route('client.technologies.index') }}">CÔNG NGHỆ <i class="fas fa-caret-down"></i></a>
                    <ul class="submenu">
                        {{-- Hiển thị danh sách công nghệ lấy từ AppServiceProvider --}}
                        @if(isset($technologies_menu) && count($technologies_menu) > 0)
                            @foreach($technologies_menu as $tech)
                                <li>
                                    <a href="{{ route('client.technologies.detail', $tech->slug) }}">
                                        {{ $tech->name }}
                                    </a>
                                </li>
                            @endforeach
                            <li style="border-top: 1px dashed #ddd;">
                                <a href="{{ route('client.technologies.index') }}"
                                   style="font-style: italic; color: #ffc107;">
                                    Xem tất cả công nghệ...
                                </a>
                            </li>
                        @else
                            {{-- Fallback nếu chưa có dữ liệu --}}
                            <li><a href="{{ route('client.technologies.index') }}">Xem danh sách công nghệ</a></li>
                        @endif
                    </ul>
                </li>

                <li><a href="{{ route('client.posts.index') }}">TIN TỨC</a></li>
                <li><a href="{{ route('client.recruitment') }}">TUYỂN DỤNG</a></li>
                <li><a href="{{route('client.contact')}}">LIÊN HỆ</a></li>
            </ul>
        </nav>
    </div>
</header>

<div id="overlay" onclick="closeMobileMenu()"></div>
<div id="mobile-drawer">
    <div class="drawer-header">
        <span>MENU FARICH</span>
        <i class="fas fa-times" onclick="closeMobileMenu()" style="cursor: pointer;"></i>
    </div>
    <ul class="mobile-list">
        <li><a href="{{ route('client.home') }}">TRANG CHỦ</a></li>
        <li><a href="{{ route('client.about.overview') }}">GIỚI THIỆU</a></li>
        <li><a href="{{ route('client.project') }}">DỰ ÁN TIÊU BIỂU</a></li>
        <li><a href="#">CÔNG NGHỆ</a></li>
        <li><a href="{{ route('client.posts.index') }}">TIN TỨC</a></li>
        <li><a href="{{ route('client.recruitment') }}">TUYỂN DỤNG</a></li>
        <li><a href="{{route('client.contact')}}">LIÊN HỆ</a></li>
    </ul>
</div>

<script>
    function toggleMobileMenu () {
        document.getElementById('mobile-drawer').classList.add('open')
        document.getElementById('overlay').classList.add('active')
    }

    function closeMobileMenu () {
        document.getElementById('mobile-drawer').classList.remove('open')
        document.getElementById('overlay').classList.remove('active')
    }
</script>

<style>

    /* --- CẤU TRÚC THANH MENU CHÍNH --- */
    #main-navigation {
        /* Nền màu Xanh dương đậm (Header Blue) */
        background: #0077b3;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        position: sticky;
        top: 0;
        z-index: 1000;
        height: 50px; /* Cố định chiều cao */
    }

    .container {
        height: 100%; /* Để nội dung căn giữa theo chiều cao menu */
    }

    .desktop-menu {
        height: 100%;
        display: flex;
        align-items: center;
    }

    /* --- LOGIC ẨN HIỆN (MOBILE/PC) --- */
    .mobile-toggle {
        display: flex;
        align-items: center;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        height: 100%;
    }

    .main-nav {
        display: none; /* Ẩn menu ngang trên mobile */
    }

    /* Màn hình máy tính (PC - Rộng hơn 992px) */
    @media (min-width: 992px) {
        .mobile-toggle {
            display: none !important;
        }
        .main-nav {
            display: flex !important;
            height: 100%;
            align-items: center;
            margin: 0;
            padding: 0;
            list-style: none;
        }
    }

    /* --- MENU PC (LEVEL 1) --- */
    .main-nav > li {
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 15px;
        position: relative;
        transition: background 0.3s;
    }

    /* Hiệu ứng Hover: Làm tối màu nền đi một chút */
    .main-nav > li:hover {
        background: #005c8a; /* Xanh đậm hơn #0077b3 */
    }

    .main-nav > li > a {
        color: #fff !important; /* Chữ trắng */
        text-transform: uppercase;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
    }

    .main-nav > li > a i {
        font-size: 10px;
        margin-left: 5px;
        opacity: 0.8;
    }

    /* --- SUBMENU (DROPDOWN) --- */
    .submenu {
        position: absolute;
        top: 100%;
        left: 0;
        background: #fff;
        min-width: 250px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        list-style: none;
        padding: 0;
        display: none;

        /* Viền trên màu Xanh Tươi (Primary Blue) thay vì màu vàng cũ */
        border-top: 3px solid #0099cc;
    }

    .main-nav > li:hover .submenu {
        display: block;
    }

    .submenu li a {
        display: block;
        padding: 10px 15px;
        color: #333 !important;
        border-bottom: 1px dashed #eee;
        font-size: 13px;
        font-weight: normal;
    }

    .submenu li a:hover {
        color: #0099cc !important; /* Chữ chuyển sang màu xanh tươi */
        background: #e6f7ff; /* Nền chuyển sang xanh siêu nhạt */
        padding-left: 20px;
    }

    /* --- MEGA MENU (CHO DỰ ÁN) --- */
    .has-mega-menu {
        position: static !important;
    }

    .mega-menu {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        display: none;

        /* Viền trên màu Xanh Tươi */
        border-top: 3px solid #0099cc;
    }

    .main-nav > li:hover .mega-menu {
        display: block;
    }

    .mega-column h4 {
        color: #0077b3; /* Tiêu đề cột màu Xanh Header */
        font-size: 14px;
        font-weight: bold;
        text-transform: uppercase;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .mega-column ul {
        list-style: none;
        padding: 0;
    }

    .mega-column ul li a {
        color: #555;
        text-decoration: none;
        line-height: 2;
        font-size: 13px;
        transition: color 0.2s;
    }

    .mega-column ul li a:hover {
        color: #0099cc; /* Hover link con màu Xanh Tươi */
        font-weight: bold;
    }

    /* --- MOBILE DRAWER (MENU ĐIỆN THOẠI) --- */
    #mobile-drawer {
        position: fixed;
        top: 0; right: -300px;
        width: 280px;
        height: 100vh;
        background: #fff;
        z-index: 9999;
        transition: right 0.3s ease;
        overflow-y: auto;
        box-shadow: -5px 0 15px rgba(0, 0, 0, 0.2);
    }

    #mobile-drawer.open {
        right: 0;
    }

    .drawer-header {
        background: #0077b3; /* Header mobile cũng màu xanh dương */
        color: #fff;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: bold;
    }

    .mobile-list {
        list-style: none;
        padding: 0;
    }

    .mobile-list li a {
        display: block;
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        color: #333;
        text-decoration: none;
        font-weight: 500;
    }

    .mobile-list li a:hover {
        color: #0099cc;
        background: #e6f7ff;
    }

    #overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9998;
        display: none;
    }
    #overlay.active { display: block; }
</style>
