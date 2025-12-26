@extends('layouts.client')

@section('title', 'Tuyển dụng - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="breadcrumb">
                <span><a href="{{ route('client.home') }}">Trang chủ</a></span> /
                <span class="current">Tuyển dụng</span>
            </div>
        </div>
    </section>

    <section class="recruitment-page" style="padding: 40px 0; background: #fff;">
        <div class="container">

            {{-- TIÊU ĐỀ TRANG --}}
            <div class="title3">
                <h1 class="custom-detail" style="text-transform: uppercase;">Cơ hội nghề nghiệp</h1>
            </div>

            {{-- CÁC BLOCK THÔNG TIN (Giữ nguyên phần này của bạn vì đã ổn) --}}
            <div class="row info-blocks" style="margin-bottom: 50px;">
                <div class="col-md-4">
                    <div class="rec-box">
                        <div class="rec-icon"><i class="fas fa-users"></i></div>
                        <h3>MÔI TRƯỜNG & CHÍNH SÁCH</h3>
                        <p> Farich VN cam kết mang lại môi trường làm việc chuyên nghiệp, năng động và cơ hội thăng tiến
                            cao.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rec-box">
                        <div class="rec-icon"><i class="fas fa-clipboard-list"></i></div>
                        <h3>QUY TRÌNH TUYỂN DỤNG</h3>
                        <ul class="process-list text-left">
                            <li><strong>B1:</strong> Tiếp nhận hồ sơ</li>
                            <li><strong>B2:</strong> Phỏng vấn chuyên môn</li>
                            <li><strong>B3:</strong> Thỏa thuận lương</li>
                            <li><strong>B4:</strong> Tiếp nhận công việc</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rec-box highlight">
                        <div class="rec-icon"><i class="fas fa-envelope-open-text"></i></div>
                        <h3>CÁCH THỨC ỨNG TUYỂN</h3>
                        <p class="email-highlight">{{ site_info('email')}}</p>
                        <p class="phone-highlight">{{ site_info('phone')}}</p>
                    </div>
                </div>
            </div>

            <hr style="border-top: 2px dashed #eee; margin-bottom: 50px;">

            <div class="row">
                <div class="col-md-12">
                    <h3 style="color: #0077b3; font-weight: bold; margin-bottom: 25px; border-left: 5px solid #0099cc; padding-left: 15px;">
                        CÁC VỊ TRÍ ĐANG TUYỂN DỤNG
                    </h3>

                    <div class="table-responsive shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <table class="table table-hover modern-table">
                            <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">STT</th>
                                <th>Vị trí tuyển dụng</th>
                                <th class="text-center" style="width: 150px;">Mức lương</th>
                                <th class="text-center" style="width: 100px;">Số lượng</th>
                                <th style="width: 150px;">Địa điểm</th>
                                <th class="text-center" style="width: 120px;">Hạn nộp</th>
                                <th class="text-center" style="width: 120px;"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(isset($recruitments) && $recruitments->count() > 0)
                                @foreach($recruitments as $key => $job)
                                    <tr>
                                        <td class="text-center align-middle text-muted">{{ $key + 1 }}</td>
                                        <td class="align-middle">
                                            <a href="{{ route('client.recruitment.detail', ['slug' => $job->slug]) }}"
                                               class="job-title-link">
                                                {{ $job->title }}
                                            </a>
                                            {{-- Nếu là Job HOT hoặc mới thì thêm badge nhỏ xinh ở đây --}}
                                            @if($loop->first)
                                                <span class="badge-new">Mới</span>
                                            @endif
                                        </td>

                                        {{-- CỘT LƯƠNG RIÊNG BIỆT --}}
                                        <td class="text-center align-middle">
                                            @if($job->salary)
                                                <span class="salary-text">{{ $job->salary }}</span>
                                            @else
                                                <span class="text-muted" style="font-size: 13px;">Thỏa thuận</span>
                                            @endif
                                        </td>

                                        <td class="text-center align-middle font-weight-bold" style="color: #555;">
                                            {{ $job->quantity }}
                                        </td>

                                        <td class="align-middle" style="font-size: 13px; color: #666;">
                                            <i class="fas fa-map-marker-alt"
                                               style="color: #0099cc; margin-right: 5px;"></i>
                                            {{ $job->location ?? 'Hà Nội' }}
                                        </td>

                                        <td class="text-center align-middle">
                                            <span class="deadline-badge">
                                                {{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        <td class="text-center align-middle">
                                            <a href="{{ route('client.recruitment.detail', ['slug' => $job->slug]) }}"
                                               class="btn-apply">
                                                Ứng tuyển <i class="fas fa-arrow-right"
                                                             style="font-size: 10px; margin-left: 3px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="60"
                                             style="opacity: 0.5; margin-bottom: 10px;"><br>
                                        Hiện tại chưa có vị trí nào đang tuyển dụng.
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <style>
        /* --- STYLE BẢNG TUYỂN DỤNG "XỊN" (PREMIUM TABLE) --- */

        /* 1. Cấu trúc bảng */
        .modern-table {
            background: #fff;
            border-collapse: separate; /* Để bo góc hoạt động */
            border-spacing: 0;
            border: 1px solid #eef2f5;
        }

        .modern-table thead th {
            background-color: #f4f8fb; /* Màu nền header xám xanh nhạt sang trọng */
            color: #0077b3; /* Chữ xanh đậm */
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            padding: 15px 10px;
            border-bottom: 2px solid #e1e8ed;
            border-top: none;
            white-space: nowrap; /* Không cho tiêu đề xuống dòng */
        }

        .modern-table tbody td {
            vertical-align: middle !important; /* Căn giữa theo chiều dọc */
            padding: 18px 10px; /* Tăng khoảng cách cho thoáng */
            border-top: 1px solid #f1f1f1;
            font-size: 14px;
            transition: all 0.2s;
        }

        /* Hiệu ứng hover cả dòng */
        .modern-table tbody tr:hover {
            background-color: #f9fcff;
            transform: scale(1.005); /* Phóng to cực nhẹ */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); /* Đổ bóng nổi lên */
            z-index: 2;
            position: relative;
        }

        /* 2. Tên công việc */
        .job-title-link {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            text-decoration: none;
            display: block;
            margin-bottom: 2px;
        }
        .job-title-link:hover {
            color: #0099cc;
        }

        /* Badge "Mới" */
        .badge-new {
            background: #ff4757;
            color: #fff;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            font-weight: bold;
            margin-left: 5px;
            vertical-align: text-top;
        }

        /* 3. Mức lương (Nổi bật) */
        .salary-text {
            color: #28a745; /* Màu xanh lá (tiền) */
            font-weight: 700;
            font-size: 14px;
            background: #e8f5e9;
            padding: 5px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* 4. Hạn nộp */
        .deadline-badge {
            color: #d9534f;
            font-weight: 500;
            background: #fff0f0;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 13px;
        }

        /* 5. Nút Ứng tuyển */
        .btn-apply {
            color: #0099cc;
            border: 1px solid #b3e0ff;
            padding: 6px 15px;
            border-radius: 30px; /* Bo tròn như hạt đậu */
            font-size: 12px;
            font-weight: 600;
            background: #fff;
            transition: all 0.3s;
            white-space: nowrap;
            display: inline-block;
            text-decoration: none;
        }

        .btn-apply:hover {
            background: #0099cc;
            color: #fff;
            border-color: #0099cc;
            box-shadow: 0 4px 10px rgba(0, 153, 204, 0.3);
        }

        /* --- CSS CŨ CỦA INFO BLOCKS (GIỮ NGUYÊN) --- */
        .rec-box { background: #f8f9fa; padding: 30px 20px; text-align: center; border: 1px solid #eee; border-radius: 4px; height: 100%; transition: all 0.3s; }
        .rec-box:hover { box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); transform: translateY(-5px); }
        .rec-box.highlight { background: #e6f7ff; border-color: #b3d9ff; }
        .rec-icon { font-size: 40px; color: #0099cc; margin-bottom: 20px; }
        .rec-box h3 { font-size: 16px; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; color: #333; }
        .rec-box p, .process-list li { font-size: 14px; color: #666; line-height: 1.6; }
        .process-list { list-style: none; padding: 0; text-align: left; display: inline-block; }
        .email-highlight { font-weight: bold; color: #0099cc !important; font-size: 16px !important; }
        .phone-highlight { font-weight: bold; color: #d9534f !important; font-size: 16px !important; }
    </style>
@endsection
