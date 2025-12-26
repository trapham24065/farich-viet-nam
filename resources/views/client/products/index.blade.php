@extends('layouts.client')

@section('title', 'Sản phẩm - Farich VN')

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
                        / <span class="current">Sản phẩm</span>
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
                            <h3>Danh mục Sản phẩm</h3>
                        </div>
                        <div class="boxlink">
                            <ul class="list-unstyled">
                                @if(isset($products) && $products->count() > 0)
                                    @foreach($products as $item)
                                        <li>
                                            » <a href="{{ route('client.product.detail', ['slug' => $item->slug]) }}">
                                                {{ $item->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                @else
                                    <li>Đang cập nhật...</li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    @include('partials.client.sidebar-about')

                </div>

                <div class="col-xs-12 col-sm-9 col-md-9">
                    <div class="title3">
                        <h1 class="custom-detail">Sản phẩm</h1>
                    </div>

                    <div class="row" style="padding-bottom:7px;">
                        @if(isset($products) && $products->count() > 0)
                            @foreach($products as $product)
                                <div class="col-xs-12 col-sm-6 col-md-4 project-box" style="margin-bottom: 30px;">

                                    {{-- Ảnh đại diện --}}
                                    <div class="pic">
                                        <a href="{{ route('client.product.detail', ['slug' => $product->slug]) }}"
                                           title="{{ $product->name }}">
                                            <img class="pic-image"
                                                 src="{{ $product->thumbnail_url }}"
                                                 alt="{{ $product->name }}"
                                                 style="width: 100%; height: 220px; object-fit: cover; border: 1px solid #eee;">
                                        </a>
                                    </div>

                                    {{-- Tên sản phẩm --}}
                                    <h5 style="margin-top: 15px; min-height: 40px; text-align: center;">
                                        <a href="{{ route('client.product.detail', ['slug' => $product->slug]) }}"
                                           style="font-weight: 700; color: #333; font-size: 15px; text-transform: uppercase;">
                                            {{ $product->name }}
                                        </a>
                                    </h5>

                                    {{-- Nút xem chi tiết (Optional - Thêm vào cho giống web bán hàng) --}}
                                    <div class="text-center">
                                        <a href="{{ route('client.product.detail', ['slug' => $product->slug]) }}"
                                           class="btn btn-sm btn-default">
                                            Xem chi tiết
                                        </a>
                                    </div>

                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <div class="alert alert-warning">
                                    Hiện chưa có sản phẩm nào được cập nhật.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
