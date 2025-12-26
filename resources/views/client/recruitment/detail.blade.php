@extends('layouts.client')

@section('title', $job->title . ' - Tuyển dụng Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="breadcrumb">
                <span><a href="{{ route('client.home') }}">Trang chủ</a></span> /
                <span><a href="{{ route('client.recruitment') }}">Tuyển dụng</a></span> /
                <span class="current">{{ $job->title }}</span>
            </div>
        </div>
    </section>

    <section class="recruitment-detail-page" style="padding: 40px 0; background: #fdfdfd;">
        <div class="container">
            <div class="row">

                <div class="col-md-8">

                    {{-- 1. HEADER CÔNG VIỆC --}}
                    <div class="job-header-box">
                        <h1 class="job-title-main">{{ $job->title }}</h1>

                        <div class="job-meta-grid">
                            <div class="meta-item">
                                <i class="fas fa-money-bill-wave"></i>
                                <div>
                                    <span class="meta-label">Mức lương</span>
                                    <span class="meta-value text-success">{{ $job->salary ?? 'Thỏa thuận' }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <span class="meta-label">Địa điểm</span>
                                    <span class="meta-value">{{ $job->location ?? 'Hà Nội' }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <div>
                                    <span class="meta-label">Số lượng</span>
                                    <span class="meta-value">{{ $job->quantity }} người</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-hourglass-half"></i>
                                <div>
                                    <span class="meta-label">Hạn nộp</span>
                                    <span
                                        class="meta-value text-danger">{{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. NỘI DUNG MÔ TẢ (JD) --}}
                    <div class="job-content-box mt-4">
                        <h3 class="section-title">CHI TIẾT CÔNG VIỆC</h3>
                        <div class="the-content">
                            {{-- Hiển thị nội dung từ Editor --}}
                            {!! $job->content !!}
                        </div>

                        {{-- Nút nộp hồ sơ dưới cùng --}}
                        <div class="text-center mt-5 mb-4">
                            {{-- Thay mailto cứng bằng site_info('email') --}}
                            <a href="mailto:{{ site_info('email') }}?subject=Ung_tuyen_{{ Str::slug($job->title) }}"
                               class="btn btn-apply-big">
                                <i class="fas fa-paper-plane"></i> NỘP HỒ SƠ NGAY
                            </a>
                        </div>
                    </div>

                </div>

                <div class="col-md-4">

                    {{-- BOX 1: THÔNG TIN LIÊN HỆ ỨNG TUYỂN --}}
                    <div class="sidebar-box contact-box">
                        <h3 class="sidebar-title">CÁCH THỨC ỨNG TUYỂN</h3>
                        <p>Ứng viên quan tâm vui lòng gửi CV về địa chỉ email:</p>

                        <div class="contact-highlight">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:{{ site_info('email') }}">{{ site_info('email') }}</a>
                        </div>

                        <div class="contact-highlight">
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:{{ site_info('phone') }}">{{ site_info('phone') }}</a>
                        </div>

                        <p class="note-text text-muted mt-3">
                            <small>* Tiêu đề email ghi rõ: <strong>[Vị trí ứng tuyển] - Họ tên</strong></small>
                        </p>
                    </div>

                    {{-- BOX 2: VIỆC LÀM KHÁC --}}
                    @if($otherJobs->count() > 0)
                        <div class="sidebar-box mt-4">
                            <h3 class="sidebar-title">VIỆC LÀM KHÁC</h3>
                            <ul class="other-jobs-list">
                                @foreach($otherJobs as $other)
                                    <li>
                                        <a href="{{ route('client.recruitment.detail', $other->slug) }}"
                                           class="other-job-link">
                                            {{ $other->title }}
                                        </a>
                                        <div class="other-job-meta">
                                            <span class="salary"><i class="fas fa-dollar-sign"></i> {{ $other->salary ?? 'Thỏa thuận' }}</span>
                                            <span class="date"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($other->deadline)->format('d/m/Y') }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

    <style>
        /* --- CSS TRANG CHI TIẾT TUYỂN DỤNG (BLUE THEME) --- */

        /* 1. HEADER BOX */
        .job-header-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #eee;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .job-title-main {
            font-size: 26px;
            font-weight: 700;
            color: #0077b3; /* Xanh đậm */
            margin-top: 0;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .job-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* Chia 2 cột */
            gap: 20px;
        }

        .meta-item {
            display: flex;
            align-items: center;
        }

        .meta-item i {
            width: 45px;
            height: 45px;
            line-height: 45px;
            text-align: center;
            background: #e6f7ff; /* Nền xanh nhạt */
            color: #0099cc; /* Icon xanh tươi */
            border-radius: 50%;
            font-size: 20px;
            margin-right: 15px;
        }

        .meta-label {
            display: block;
            font-size: 13px;
            color: #888;
        }

        .meta-value {
            font-weight: 700;
            font-size: 15px;
            color: #333;
        }
        .text-success { color: #28a745 !important; }
        /* Màu lương xanh lá */
        .text-danger { color: #d9534f !important; }
        /* Màu hạn nộp đỏ */

        /* 2. CONTENT BOX */
        .job-content-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Định dạng nội dung JD */
        .the-content h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0077b3;
            margin-top: 25px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .the-content ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .the-content li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        /* Nút nộp hồ sơ lớn */
        .btn-apply-big {
            background: #0099cc;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            padding: 15px 40px;
            border-radius: 30px;
            text-transform: uppercase;
            box-shadow: 0 5px 15px rgba(0, 153, 204, 0.3);
            transition: all 0.3s;
        }
        .btn-apply-big:hover {
            background: #0077b3;
            color: #fff;
            transform: translateY(-3px);
        }

        /* 3. SIDEBAR */
        .sidebar-box {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .contact-box {
            border-top: 4px solid #0099cc; /* Điểm nhấn trên đầu */
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 20px;
            color: #333;
            text-transform: uppercase;
        }

        .contact-highlight {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .contact-highlight i {
            color: #0099cc;
            font-size: 20px;
            margin-right: 10px;
        }

        .contact-highlight a {
            font-weight: 700;
            color: #333;
            font-size: 16px;
            text-decoration: none;
        }

        /* List việc làm khác */
        .other-jobs-list {
            list-style: none;
            padding: 0;
        }
        .other-jobs-list li {
            border-bottom: 1px dashed #eee;
            padding: 10px 0;
        }
        .other-jobs-list li:last-child { border-bottom: none; }

        .other-job-link {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            text-decoration: none;
            line-height: 1.4;
        }
        .other-job-link:hover { color: #0099cc; }

        .other-job-meta {
            font-size: 12px;
            color: #888;
        }
        .other-job-meta span { margin-right: 10px; }
        .other-job-meta i { color: #999; margin-right: 3px; }

        /* Responsive */
        @media (max-width: 768px) {
            .job-meta-grid { grid-template-columns: 1fr; }
            /* Mobile 1 cột */
        }
    </style>
@endsection
