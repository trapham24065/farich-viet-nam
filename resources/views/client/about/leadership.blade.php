@extends('layouts.client')

@section('title', 'Cơ cấu tổ chức – Ban lãnh đạo')

@section('content')

    {{-- BREADCRUMB --}}
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                        / <span class="current">Cơ cấu tổ chức – Ban lãnh đạo</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="project" id="product_detail">
        <div class="container">
            <div class="row">

                {{-- SIDEBAR --}}
                <div class="col-xs-12 col-sm-4 col-md-4 col_left">
                    @include('partials.client.sidebar-about')
                </div>

                {{-- NỘI DUNG CHÍNH --}}
                <div class="col-xs-12 col-sm-8 col-md-8 news_detail">
                    <div class="title3">
                        <h1 class="custom-detail"><p>Cơ cấu tổ chức – Ban lãnh đạo</p></h1>
                    </div>

                    <div class="top20">
                        {{-- TABS GIAO DIỆN MỚI --}}
                        <div class="modern-tabs-wrapper mt-4">

                            {{-- Menu Tab --}}
                            <ul class="mtab-list">
                                <li class="mtab-item active" data-tab="tab_leader">
                                    <i class="fas fa-user-tie"></i> BAN LÃNH ĐẠO
                                </li>
                                <li class="mtab-item" data-tab="tab_org">
                                    <i class="fas fa-sitemap"></i> CƠ CẤU TỔ CHỨC
                                </li>
                            </ul>

                            {{-- Nội dung Tab --}}
                            <div class="mtab-content-container">

                                {{-- Tab 1: Ban Lãnh Đạo --}}
                                <div id="tab_leader" class="mtab-panel active">
                                    <h2 class="mtab-heading">Ban Lãnh Đạo Công Ty</h2>
                                    <div class="the-content">
                                        {{-- Hiển thị nội dung động từ Admin --}}
                                        {!! $about->leadership_content ?? '<p class="text-center text-muted">Đang cập nhật thông tin...</p>' !!}
                                    </div>
                                </div>

                                {{-- Tab 2: Cơ Cấu Tổ Chức --}}
                                <div id="tab_org" class="mtab-panel">
                                    <h2 class="mtab-heading">Sơ Đồ Tổ Chức</h2>
                                    <div class="the-content">
                                        {!! $about->organization_content ?? '<p class="text-center text-muted">Đang cập nhật sơ đồ...</p>' !!}
                                    </div>
                                </div>

                            </div>
                        </div>
                        {{-- END TABS --}}

                        <p></p>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

{{-- STYLE VÀ SCRIPT GIỮ NGUYÊN NHƯ TRANG TRƯỚC ĐỂ ĐỒNG BỘ --}}
@push('styles')
    <style>
        /* CSS CHO TAB HIỆN ĐẠI */
        .modern-tabs-wrapper { margin-top: 30px; font-family: Arial, sans-serif; }

        /* Danh sách Tab */
        ul.mtab-list { list-style: none; padding: 0; margin: 0; display: flex; border-bottom: 2px solid #eee; margin-bottom: 20px; flex-wrap: wrap; }
        li.mtab-item { padding: 12px 25px; cursor: pointer; font-weight: 600; color: #666; border-bottom: 3px solid transparent; transition: all 0.3s; font-size: 14px; text-transform: uppercase; display: flex; align-items: center; }
        li.mtab-item i { margin-right: 8px; font-size: 18px; }
        li.mtab-item:hover { color: #0077b3; }
        li.mtab-item.active { color: #0077b3; border-bottom-color: #0077b3; background-color: #f9fbff; }

        /* Nội dung Tab */
        .mtab-panel { display: none; animation: fadeEffect 0.5s; }
        .mtab-panel.active { display: block; }
        .mtab-heading { font-size: 20px; font-weight: bold; color: #333; margin-top: 0; margin-bottom: 20px; padding-left: 15px; border-left: 4px solid #0077b3; }

        /* Nội dung bài viết/ảnh */
        .the-content { font-size: 15px; color: #444; }
        .the-content p { margin-bottom: 15px; line-height: 1.6; text-align: justify; }
        /* Style riêng cho ảnh sơ đồ để đẹp hơn */
        .the-content img { max-width: 100% !important; height: auto !important; display: block; margin: 15px auto; border-radius: 4px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); border: 1px solid #eee; }

        @keyframes fadeEffect {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.mtab-item').click(function () {
                // 1. Đổi màu tab
                $('.mtab-item').removeClass('active')
                $(this).addClass('active')

                // 2. Đổi nội dung
                var tabId = $(this).attr('data-tab')
                $('.mtab-panel').removeClass('active').hide()
                $('#' + tabId).addClass('active').fadeIn(300)
            })
        })
    </script>
@endpush
