@extends('layouts.client')

@section('title', 'Tổng quan công ty - Farich VN')

@section('content')

    {{-- BREADCRUMB --}}
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                        / <span class="current">Tổng quan công ty</span>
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
                        <h1 class="custom-detail"><p>Tổng quan công ty</p></h1>
                    </div>

                    <div class="top20">
                        {{-- VIDEO --}}
                        @if($about->video_url)
                            <div class="video-container"
                                 style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border: 1px solid #ddd; margin-bottom: 20px;">
                                <iframe src="{{ $about->video_embed }}"
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                                        frameborder="0" allowfullscreen></iframe>
                            </div>
                        @endif

                        {{-- BẢNG THÔNG TIN --}}
                        <div class="table-responsive" style="margin-top: 20px;">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <tr>
                                    <td style="width: 150px;">Tên đầy đủ:</td>
                                    <td><strong>{{ site_info('company_name') }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Tên tiếng anh:</td>
                                    <td><strong>{{ site_info('company_name_en') }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Tên viết tắt:</td>
                                    <td><strong>{{ site_info('company_abbr') }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Mã số thuế:</td>
                                    <td>{{ site_info('tax_id') }}</td>
                                </tr>
                                <tr>
                                    <td>Địa chỉ:</td>
                                    <td>{{ site_info('address') }}</td>
                                </tr>
                                <tr>
                                    <td>Website:</td>
                                    <td><a href="{{ site_info('website') }}"
                                           target="_blank">{{ site_info('website') }}</a></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- TABS GIAO DIỆN MỚI --}}
                        <div class="modern-tabs-wrapper mt-4">
                            <ul class="mtab-list">
                                <li class="mtab-item active" data-tab="tab_history">
                                    <i class="fas fa-history"></i> Lịch sử thành lập
                                </li>
                                <li class="mtab-item" data-tab="tab_fields">
                                    <i class="fas fa-layer-group"></i> Lĩnh vực hoạt động
                                </li>
                                <li class="mtab-item" data-tab="tab_vision">
                                    <i class="fas fa-bullseye"></i> Sứ mệnh - Tầm nhìn
                                </li>
                            </ul>

                            <div class="mtab-content-container">
                                <div id="tab_history" class="mtab-panel active">
                                    <h2 class="mtab-heading">Lịch sử phát triển</h2>
                                    <div class="the-content">
                                        {!! $about->history ?? '<p>Đang cập nhật...</p>' !!}
                                    </div>
                                </div>
                                <div id="tab_fields" class="mtab-panel">
                                    <h2 class="mtab-heading">Lĩnh vực hoạt động</h2>
                                    <div class="the-content">
                                        {!! $about->fields ?? '<p>Đang cập nhật...</p>' !!}
                                    </div>
                                </div>
                                <div id="tab_vision" class="mtab-panel">
                                    <h2 class="mtab-heading">Sứ mệnh & Tầm nhìn</h2>
                                    <div class="the-content">
                                        {!! $about->vision ?? '<p>Đang cập nhật...</p>' !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- KẾT THÚC TABS --}}

                        <p></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        /* CSS CHO TAB HIỆN ĐẠI */
        .modern-tabs-wrapper { margin-top: 30px; font-family: Arial, sans-serif; }

        /* Danh sách Tab */
        ul.mtab-list { list-style: none; padding: 0; margin: 0; display: flex; border-bottom: 2px solid #eee; margin-bottom: 20px; flex-wrap: wrap; }
        li.mtab-item { padding: 12px 20px; cursor: pointer; font-weight: 600; color: #666; border-bottom: 3px solid transparent; transition: all 0.3s; font-size: 14px; text-transform: uppercase; display: flex; align-items: center; }
        li.mtab-item i { margin-right: 8px; font-size: 16px; }
        li.mtab-item:hover { color: #0077b3; }
        li.mtab-item.active { color: #0077b3; border-bottom-color: #0077b3; background-color: #f9fbff; }

        /* Nội dung Tab */
        .mtab-panel { display: none; animation: fadeEffect 0.5s; }
        .mtab-panel.active { display: block; }
        .mtab-heading { font-size: 20px; font-weight: bold; color: #333; margin-top: 0; margin-bottom: 20px; padding-left: 15px; border-left: 4px solid #0077b3; }

        /* Nội dung bài viết */
        .the-content p { margin-bottom: 15px; line-height: 1.6; text-align: justify; }
        .the-content img { max-width: 100% !important; height: auto !important; display: block; margin: 15px auto; border-radius: 4px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }

        @keyframes fadeEffect {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            // Bắt sự kiện click vào tab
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
