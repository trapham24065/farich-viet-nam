@extends('layouts.client')

@section('title', 'Dự án - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="overflow: hidden">
                    <div class="breadcrumb">
                        <a href="{{ url('/') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                        / <span class="current">Dự án</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project">
        <div class="container">
            <div class="row">

                <div class="col-xs-12 col-sm-9 col-md-9 col_right">

                    <div class="title3">
                        <h1 class="custom-detail">Dự án nổi bật</h1>
                    </div>

                    {{-- Kiểm tra xem có dự án nào không --}}
                    @if($projects->count() > 0)

                        {{-- Hàm chunk(3) giúp cắt danh sách thành từng nhóm 3 item để bao quanh bởi thẻ row --}}
                        @foreach($projects->chunk(3) as $chunk)
                            <div class="row list1" style="padding-bottom:7px;">
                                @foreach($chunk as $project)
                                    <div class="col-xs-12 col-sm-6 col-md-4 duan-img">
                                        <div class="pic">
                                            {{-- Link chi tiết (Tạm thời để slug, sau này làm trang chi tiết sẽ khớp) --}}
                                            <a href="{{ url('du-an/' . $project->slug) }}" title="{{ $project->name }}">
                                                {{-- Lấy ảnh từ Storage --}}
                                                <img class="pic-image"
                                                     src="{{ asset('storage/' . $project->image) }}"
                                                     alt="{{ $project->name }}"
                                                     style="width: 100%; height: 200px; object-fit: cover;">
                                                {{-- Thêm style object-fit để ảnh đều nhau không bị méo --}}
                                            </a>
                                        </div>
                                        <h5 style="min-height: 40px; margin-top: 10px;">
                                            <a href="{{ url('du-an/' . $project->slug) }}">{{ $project->name }}</a>
                                        </h5>
                                        <h6>
                                            <a href="{{ url('du-an/' . $project->slug) }}">Xem thêm</a>
                                        </h6>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        {{ $projects->links('vendor.pagination.client') }}

                    @else
                        <div class="alert alert-warning">Chưa có dự án nào được cập nhật.</div>
                    @endif

                </div>

                <div class="col-xs-12 col-sm-3 col-md-3 col_left">
                    @include('partials.client.sidebar-project')
                </div>

            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Xử lý nút "Xem thêm" ở Sidebar Thời gian
            $('.mn_custom_sub a').click(function (e) {
                e.preventDefault()
                $(this).closest('ul').find('.hidden-item').slideDown()
                $(this).parent().hide()
            })
        })
    </script>
@endpush
