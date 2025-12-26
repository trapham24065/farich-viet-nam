@extends('layouts.client')

@section('title', 'Dịch vụ - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <span>
                            <a href="{{ route('client.home') }}">
                                <i class="glyphicon glyphicon-home"></i> Trang chủ
                            </a>
                        </span>
                        / <span class="current">Dịch vụ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project" id="product_detail">
        <div class="container">
            <div class="row custom-project-list">

                <div class="col-xs-12 col-sm-3 col-md-3 col_left">

                    <div class="box">
                        <div class="title">
                            <h3>Dịch vụ</h3>
                        </div>
                        <div class="boxlink">
                            <ul class="list-unstyled">
                                @foreach($services as $item)
                                    <li>
                                        » <a href="{{ route('client.service.detail', ['slug' => $item->slug]) }}"
                                             style="{{ request()->slug === $item->slug ? 'color: #28a745; font-weight: bold;' : '' }}">
                                            {{ $item->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    @include('partials.client.sidebar-about')

                </div>

                <div class="col-xs-12 col-sm-9 col-md-9">
                    <div class="title3">
                        <h1 class="custom-detail">Dịch vụ</h1>
                    </div>

                    <div class="row" style="padding-bottom:7px;">
                        @if($services->count() > 0)
                            @foreach($services as $service)
                                <div class="col-xs-12 col-sm-6 col-md-4 project-box" style="margin-bottom: 20px;">

                                    {{-- Ảnh đại diện --}}
                                    <div class="pic">
                                        <a href="{{ route('client.service.detail', ['slug' => $service->slug]) }}"
                                           title="{{ $service->name }}">
                                            <img class="pic-image"
                                                 src="{{ $service->thumbnail_url }}"
                                                 alt="{{ $service->name }}"
                                                 style="width: 100%; height: 180px; object-fit: cover;">
                                            {{-- Chỉnh height cố định cho ảnh đều nhau --}}
                                        </a>
                                    </div>

                                    {{-- Tên dịch vụ --}}
                                    <h5 style="margin-top: 10px; min-height: 40px;">
                                        <a href="{{ route('client.service.detail', ['slug' => $service->slug]) }}"
                                           style="font-weight: 700; color: #333; font-size: 15px;">
                                            {{ $service->name }}
                                        </a>
                                    </h5>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <p>Đang cập nhật dữ liệu...</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
