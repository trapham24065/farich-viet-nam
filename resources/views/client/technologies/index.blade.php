@extends('layouts.client')
@section('title', 'Công nghệ xử lý - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                / <span class="current">Công nghệ</span>
            </div>
        </div>
    </section>

    <section id="tech-list" style="padding: 30px 0;">
        <div class="container">
            <div class="title3">
                <h1 class="custom-detail"><p>Công nghệ xử lý</p></h1>
            </div>

            <div class="row" style="margin-top: 30px;">
                @foreach($technologies as $tech)
                    <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                        <div class="tech-item">
                            <a href="{{ route('client.technologies.detail', $tech->slug) }}" class="tech-thumb">
                                <img src="{{ asset('storage/' . $tech->image) }}" alt="{{ $tech->name }}">
                                <div class="overlay">
                                    <span class="read-more-btn">Xem chi tiết <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </a>
                            <div class="tech-info">
                                <h3>
                                    <a href="{{ route('client.technologies.detail', $tech->slug) }}">
                                        {{ $tech->name }}
                                    </a>
                                </h3>
                                <p class="desc">{{ Str::limit($tech->summary, 100) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Phân trang --}}
            <div class="text-center">
                {{ $technologies->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .tech-item {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
            height: 100%; /* Để các ô bằng nhau */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .tech-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #0077b3;
        }

        /* Ảnh thumbnail */
        .tech-thumb {
            display: block;
            height: 220px;
            position: relative;
            overflow: hidden;
        }
        .tech-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .tech-item:hover .tech-thumb img {
            transform: scale(1.1); /* Zoom ảnh khi hover */
        }

        /* Lớp phủ mờ khi hover */
        .tech-thumb .overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 119, 179, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .tech-item:hover .tech-thumb .overlay {
            opacity: 1;
        }
        .read-more-btn {
            color: #fff;
            border: 1px solid #fff;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }

        /* Thông tin text */
        .tech-info {
            padding: 20px;
        }
        .tech-info h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
            line-height: 1.4;
            height: 50px; /* Giới hạn chiều cao tiêu đề 2 dòng */
            overflow: hidden;
        }
        .tech-info h3 a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        .tech-item:hover .tech-info h3 a {
            color: #0077b3;
        }
        .tech-info .desc {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 0;
        }
    </style>
@endpush
