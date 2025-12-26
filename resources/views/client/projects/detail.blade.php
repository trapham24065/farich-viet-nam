@extends('layouts.client')

@php
    // Gộp ảnh đại diện và gallery thành 1 danh sách duy nhất
    $allImages = collect([$project->image]);
    if ($project->gallery && count($project->gallery) > 0) {
        $allImages = $allImages->merge($project->gallery);
    }
@endphp

@section('title', $project->name . ' - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <a href="{{ url('/') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                        / <a href="{{ route('client.project') }}">Dự án</a>
                        / <span class="current">{{ $project->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project-detail" style="padding-bottom: 50px;">
        <div class="container">
            <div class="row">

                {{-- CỘT TRÁI: NỘI DUNG CHÍNH --}}
                <div class="col-xs-12 col-sm-9 col-md-9 col_right">

                    {{-- Tên dự án --}}
                    <div class="title3">
                        <h1 class="custom-detail" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">
                            {{ $project->name }}
                        </h1>
                    </div>

                    {{-- === PHẦN SLIDE ẢNH NÂNG CẤP === --}}
                    <div class="project-gallery-container">

                        {{-- KHUNG ẢNH CHÍNH --}}
                        <div class="main-image-frame">
                            <img id="image-a"
                                 class="main-image active"
                                 src="{{ asset('storage/' . $allImages[0]) }}"
                                 alt="{{ $project->name }}">

                            <img id="image-b"
                                 class="main-image"
                                 alt="{{ $project->name }}" src="">
                        </div>

                        {{-- THUMBNAILS --}}
                        @if($allImages->count() > 1)
                            <div class="thumbnails-wrapper">
                                <div class="thumbnails-list">
                                    @foreach($allImages as $index => $img)
                                        <div class="thumb-item {{ $index === 0 ? 'active' : '' }}"
                                             onclick="changeProjectImage({{ $index }})">
                                            <img src="{{ asset('storage/' . $img) }}" alt="image project">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- === KẾT THÚC PHẦN SLIDE === --}}

                    {{-- Bảng thông tin tóm tắt --}}
                    <div class="project-info well" style="background: #f9f9f9; border-left: 5px solid #00a651;">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong><i class="glyphicon glyphicon-tag"></i> Lĩnh
                                        vực:</strong> {{ $project->category->name }}</p>
                                <p><strong><i class="glyphicon glyphicon-calendar"></i> Năm thực
                                        hiện:</strong> {{ $project->year }}</p>
                            </div>
                            <div class="col-md-6">
                                <p>
                                    <strong><i class="glyphicon glyphicon-map-marker"></i> Vị trí:</strong>
                                    @if($project->location === 'bac')
                                        Miền Bắc
                                    @elseif($project->location === 'trung')
                                        Miền Trung
                                    @else
                                        Miền Nam
                                    @endif
                                </p>
                                <p>
                                    <strong><i class="glyphicon glyphicon-check"></i> Tiến độ:</strong>
                                    @if($project->construction_status === 'hoan_thanh')
                                        <span class="label label-success">Đã hoàn thành</span>
                                    @else
                                        <span class="label label-warning">Đang thi công</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Nội dung chi tiết --}}
                    <div class="detail-content" style="font-size: 16px; line-height: 1.6; margin-top: 30px;">
                        {!! $project->content !!}
                    </div>
                    <br>
                    {{-- DỰ ÁN LIÊN QUAN --}}
                    @if(isset($relatedProjects) && $relatedProjects->count() > 0)
                        <div class="related-projects">
                            <h3 style="border-bottom: 2px solid #00a651; padding-bottom: 10px; margin-bottom: 20px;">
                                Dự án liên quan
                            </h3>
                            <div class="row list1">
                                @foreach($relatedProjects as $rel)
                                    <div class="col-xs-12 col-sm-6 col-md-4 duan-img">
                                        <div class="pic">
                                            <a href="{{ route('client.projects.detail', $rel->slug) }}"
                                               title="{{ $rel->name }}">
                                                <img class="pic-image"
                                                     src="{{ asset('storage/' . $rel->image) }}"
                                                     alt="{{ $rel->name }}"
                                                     style="width: 100%; height: 180px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <h5 style="min-height: 40px; margin-top: 10px;">
                                            <a href="{{ route('client.projects.detail', $rel->slug) }}">{{ $rel->name }}</a>
                                        </h5>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- CỘT PHẢI: SIDEBAR --}}
                <div class="col-xs-12 col-sm-3 col-md-3 col_left">
                    @include('partials.client.sidebar-project')
                </div>

            </div>
        </div>
    </section>
@endsection

{{-- JAVASCRIPT & CSS XỬ LÝ SLIDE --}}
@push('styles')
    <style>
        /* ===== KHUNG ẢNH CHÍNH ===== */
        .main-image-frame {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            border-radius: 4px;
            border: 1px solid #eee;
        }

        .main-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 0.7s ease-in-out;
        }

        .main-image.active {
            opacity: 1;
        }

        /* ===== THUMBNAILS ===== */
        .thumbnails-wrapper {
            margin-top: 12px;
        }

        .thumbnails-list {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 6px;
        }

        .thumb-item {
            flex: 0 0 100px;
            height: 70px;
            border-radius: 4px;
            overflow: hidden;
            cursor: pointer;
            opacity: .5;
            border: 1px solid #ddd;
            transition: all .25s ease;
        }

        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-item:hover,
        .thumb-item.active {
            opacity: 1;
            border: 2px solid #00a651;
        }

        /* Scrollbar đẹp */
        .thumbnails-list::-webkit-scrollbar {
            height: 6px;
        }
        .thumbnails-list::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }
    </style>
@endpush


@push('scripts')
    <script>
        $(function () {

            const images = [
                @foreach($allImages as $img)
                    "{{ asset('storage/' . $img) }}",
                @endforeach
            ]

            let currentIndex = 0
            let isAActive = true
            let autoTimer = null

            function showImage (index) {
                const nextSrc = images[index]

                const $active = isAActive ? $('#image-a') : $('#image-b')
                const $next = isAActive ? $('#image-b') : $('#image-a')

                $next.attr('src', nextSrc)

                $active.removeClass('active')
                $next.addClass('active')

                isAActive = !isAActive
                currentIndex = index

                $('.thumb-item').removeClass('active')
                $('.thumb-item').eq(index).addClass('active')

                resetAutoSlide()
            }

            window.changeProjectImage = function (index) {
                showImage(index)
            }

            function nextSlide () {
                const next = (currentIndex + 1) % images.length
                showImage(next)
            }

            function startAutoSlide () {
                if (images.length > 1) {
                    autoTimer = setInterval(nextSlide, 4000)
                }
            }

            function resetAutoSlide () {
                clearInterval(autoTimer)
                startAutoSlide()
            }

            startAutoSlide()
        })
    </script>
@endpush

