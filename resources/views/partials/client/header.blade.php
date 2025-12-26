<header id="header">
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-12 text-md-start text-center">
                    <span class="welcome-text"><i class="fas fa-bullhorn mr-1"></i> Giải pháp môi trường tối ưu từ Farich VN</span>
                </div>
                <div class="col-md-6 col-sm-12 text-md-end text-center contact-list">
                    <span class="mr-3">
                        <i class="fas fa-phone-alt text-success"></i> KD: <a href="tel:{{ site_info('phone') }}"
                                                                             class="fw-bold">{{ site_info('phone') }}</a>
                    </span>
                    <span>
                        <i class="fas fa-tools text-success"></i> O&M: <a href="tel:{{ site_info('om_phone') }}"
                                                                          class="fw-bold">{{ site_info('om_phone') }}</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="main-header">
        <div class="container">
            <div class="row" style="height: 90px;">
                <div class="col-md-4 col-sm-4 col-xs-12 logo-container">
                    <a href="{{ url('/') }}" class="logo-link">
                        <img src="{{ asset('frontend/images/logo.png') }}" alt="logo Farich"
                             class="img-fluid logo-img">
                    </a>
                </div>

                <div class="col-md-8 col-sm-8 col-xs-12">
                    <div class="search-wrapper">
                        <form role="search" method="get" class="search-form-modern"
                              action="{{ route('client.search') }}">
                            <div class="input-group">
                                <input type="search" class="form-control" placeholder="Nhập từ khóa tìm kiếm..."
                                       name="keyword" required autocomplete="off">

                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>
<style>

    /* --- PHẦN MAIN HEADER --- */
    .main-header .row {
        /* Đảm bảo hàng ngang có chiều cao cố định để căn giữa */
        height: 90px;
        display: flex; /* Kích hoạt Flexbox cho cả hàng */
        align-items: center; /* QUAN TRỌNG: Căn giữa Logo và Search theo chiều dọc */
    }
    .top-bar {
        margin-top: 5px;
    }
    /* --- LOGO --- */
    .logo-container {
        display: flex;
        align-items: center; /* Căn giữa logo nếu logo nhỏ hơn 90px */
        height: 100%;
    }

    /* --- KHUNG BAO QUANH TÌM KIẾM --- */
    .search-wrapper {
        display: flex;
        height: 100%; /* Bắt buộc cao 100% (tức là 90px) để lệnh căn giữa có tác dụng */
        align-items: center; /* QUAN TRỌNG: Đẩy thanh tìm kiếm xuống giữa theo chiều dọc */
        justify-content: flex-end; /* Đẩy thanh tìm kiếm sang PHẢI (như ý bạn muốn ở lề phải) */
        /* Nếu bạn muốn nó nằm chính giữa khoảng trắng bên phải, đổi thành: justify-content: center; */
    }

    /* --- FORM TÌM KIẾM --- */
    .search-form-modern {
        width: 100%;
        max-width: 400px; /* Độ dài thanh tìm kiếm */
        margin-right: 15px; /* Cách lề phải màn hình một chút cho đẹp, không bị dính sát mép */
    }

    /* Các đoạn CSS input và button giữ nguyên như cũ */
    .search-form-modern .input-group {
        display: flex;
        flex-wrap: nowrap;
        width: 100%;
        border: 1px solid #e1e1e1;
        border-radius: 30px;
        background: #fff;
        overflow: hidden;
    }

    .search-form-modern input.form-control {
        flex-grow: 1;
        border: none !important;
        box-shadow: none !important;
        padding-left: 20px;
        height: 40px;
        outline: none;
        width: auto;
    }

    .search-form-modern .btn-success {
        flex-shrink: 0;
        width: 50px;
        height: 40px;
        border: none;
        background-color: #28a745;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin: 0;
    }

    /* --- MOBILE --- */
    @media (max-width: 768px) {
        .main-header .row {
            height: auto; /* Mobile thì để chiều cao tự do */
            display: block; /* Quay về dạng khối dọc */
            padding: 15px 0;
        }
        .search-wrapper {
            justify-content: center; /* Mobile thì căn giữa màn hình */
            margin-top: 10px;
        }
        .search-form-modern {
            margin-right: 0;
        }
    }
</style>
