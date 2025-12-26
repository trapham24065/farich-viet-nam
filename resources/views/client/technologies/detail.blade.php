@extends('layouts.client')
@section('title', $technology->name . ' - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                / <a href="{{ route('client.technologies.index') }}">Công nghệ</a>
                / <span class="current">{{ $technology->name }}</span>
            </div>
        </div>
    </section>

    <section id="tech-detail" style="padding: 30px 0;">
        <div class="container">
            <div class="row">
                {{-- CỘT TRÁI: NỘI DUNG CHÍNH --}}
                <div class="col-md-8">
                    <div class="tech-content-wrapper">
                        <h1 class="tech-title">{{ $technology->name }}</h1>

                        <div class="tech-meta">
                            <i class="fas fa-calendar-alt"></i> Ngày
                            đăng: {{ $technology->created_at->format('d/m/Y') }}
                        </div>

                        {{-- Tóm tắt nổi bật --}}
                        @if($technology->summary)
                            <div class="tech-summary">
                                <strong><i class="fas fa-quote-left"></i></strong>
                                {{ $technology->summary }}
                            </div>
                        @endif

                        <div class="the-content mt-4">
                            {!! $technology->content !!}
                        </div>
                    </div>
                </div>

                {{-- CỘT PHẢI: SIDEBAR (CÔNG NGHỆ KHÁC) --}}
                <div class="col-md-4">
                    <div class="sidebar-widget">
                        <h4 class="widget-title">CÔNG NGHỆ KHÁC</h4>
                        <ul class="other-tech-list">
                            @foreach($others as $item)
                                <li>
                                    <a href="{{ route('client.technologies.detail', $item->slug) }}">
                                        <div class="thumb">
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                                        </div>
                                        <div class="text">
                                            {{ $item->name }}
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Tái sử dụng sidebar liên hệ ở trang trước --}}
                    @include('partials.client.sidebar-about')
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        /* Content Style */
        .tech-content-wrapper {
            background: #fff;
            padding-right: 20px;
        }
        .tech-title {
            font-size: 24px;
            font-weight: bold;
            color: #0077b3;
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        .tech-meta {
            font-size: 13px;
            color: #999;
            margin-bottom: 20px;
            font-style: italic;
        }
        .tech-summary {
            background: #f9fbff;
            border-left: 4px solid #0077b3;
            padding: 15px;
            font-style: italic;
            color: #555;
            margin-bottom: 20px;
        }

        /* Standardize Rich Text Content */
        .the-content img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 15px auto;
            border-radius: 4px;
        }
        .the-content h2, .the-content h3 {
            color: #333;
            font-weight: bold;
            margin-top: 25px;
        }

        /* Sidebar Styles */
        .sidebar-widget {
            margin-bottom: 30px;
            border: 1px solid #eee;
            border-radius: 4px;
            overflow: hidden;
        }
        .widget-title {
            background: #f4f4f4;
            padding: 12px 15px;
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            border-bottom: 1px solid #ddd;
        }
        .other-tech-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .other-tech-list li {
            border-bottom: 1px dashed #eee;
        }
        .other-tech-list li:last-child { border-bottom: none; }

        .other-tech-list a {
            display: flex;
            padding: 10px;
            text-decoration: none;
            align-items: center;
            transition: background 0.2s;
        }
        .other-tech-list a:hover {
            background: #f9f9f9;
        }
        .other-tech-list .thumb {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            margin-right: 10px;
            overflow: hidden;
            border-radius: 3px;
        }
        .other-tech-list .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .other-tech-list .text {
            font-size: 14px;
            color: #555;
            font-weight: 500;
            line-height: 1.4;
        }
        .other-tech-list a:hover .text {
            color: #0077b3;
        }
    </style>
@endpush
