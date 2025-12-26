@extends('layouts.client')

@section('title', isset($category) ? $category->name : 'Tin tức - Farich VN')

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
                        /
                        <span class="current">{{ isset($category) ? $category->name : 'Tin tức' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project" id="product_detail">
        <div class="container">
            <div class="row tintuc">

                <div class="col-xs-12 col-sm-9 col-md-9 col-right">

                    {{-- Tiêu đề mục --}}
                    <div class="title os-tuyendart w3danima">
                        <div class="fleft">
                            <h3 style="color: #0077b3;">{{ isset($category) ? $category->name : 'Tin tức mới nhất' }}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    {{-- VÒNG LẶP HIỂN THỊ TIN TỨC --}}
                    @if($posts->count() > 0)
                        @foreach($posts as $post)

                            {{-- LOGIC: Bài đầu tiên hiện to, các bài sau hiện nhỏ --}}
                            @if($loop->first && $posts->currentPage() === 1)
                                {{-- === LAYOUT BÀI LỚN (CUSTOM BIG) === --}}
                                <div class="row mgb10 custom-big" style="margin-bottom: 30px;">
                                    <div class="col-lg-12">
                                        <a class="post-thumbnail image-link"
                                           href="{{ route('client.posts.detail', $post->slug) }}">
                                            <img src="{{ $post->image_url }}"
                                                 class="img-responsive"
                                                 alt="{{ $post->title }}"
                                                 style="width: 100%; height: 400px; object-fit: cover;">
                                        </a>
                                        {{-- Nhãn danh mục --}}
                                        <span class="term-title term-13"
                                              style="background: #0099cc; padding: 5px 10px; position: absolute; top: 10px; left: 25px;">
                                            <a class="colorf"
                                               href="{{ route('client.posts.category', $post->category->slug) }}"
                                               style="color: #fff;">
                                                {{ $post->category->name }}
                                            </a>
                                        </span>
                                    </div>
                                    <div class="col-lg-12" style="margin-top: 15px;">
                                        <h2 class="title-news" style="margin-top: 5px;">
                                            <a class="post-url" href="{{ route('client.posts.detail', $post->slug) }}"
                                               style="font-size: 20px; font-weight: bold; color: #333;">
                                                {{ $post->title }}
                                            </a>
                                        </h2>
                                        <div class="post-summary summary the-content"
                                             style="color: #666; margin: 10px 0;">
                                            <p>{{ Str::limit($post->excerpt, 200) }}</p>
                                        </div>
                                        <a class="btn btn-read-more"
                                           href="{{ route('client.posts.detail', $post->slug) }}"
                                           style="border: 1px solid #0099cc; color: #0099cc; padding: 5px 15px; border-radius: 3px;">
                                            Xem thêm
                                        </a>
                                    </div>
                                </div>
                                <hr style="border-top: 1px dashed #ddd;">

                            @else
                                {{-- === LAYOUT BÀI NHỎ (CUSTOM SMALL) === --}}
                                <div class="row mgb10 custom-small" style="margin-bottom: 20px;">
                                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                        <a class="post-thumbnail image-link"
                                           href="{{ route('client.posts.detail', $post->slug) }}"
                                           style="position: relative; display: block;">
                                            <img src="{{ $post->image_url }}"
                                                 class="img-responsive"
                                                 alt="{{ $post->title }}"
                                                 style="width: 100%; height: 180px; object-fit: cover;">

                                            <span class="term-title"
                                                  style="background: rgba(0, 153, 204, 0.8); padding: 3px 8px; position: absolute; bottom: 0; left: 0;">
                                                <a href="{{ route('client.posts.category', $post->category->slug) }}"
                                                   style="color: #fff; font-size: 11px;">
                                                    {{ $post->category->name }}
                                                </a>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                                        <h2 class="title-news" style="margin-top: 0;">
                                            <a class="post-url" href="{{ route('client.posts.detail', $post->slug) }}"
                                               style="font-size: 16px; font-weight: bold; color: #333;">
                                                {{ $post->title }}
                                            </a>
                                        </h2>

                                        <div class="post-meta"
                                             style="font-size: 12px; color: #999; margin-bottom: 8px;">
                                            <i class="glyphicon glyphicon-calendar"></i> {{ $post->published_at->format('d/m/Y') }}
                                        </div>

                                        <div class="post-summary summary the-content"
                                             style="font-size: 14px; color: #666; margin-bottom: 10px;">
                                            <p>{{ Str::limit($post->excerpt, 150) }}</p>
                                        </div>
                                        <a class="btn btn-read-more"
                                           href="{{ route('client.posts.detail', $post->slug) }}"
                                           style="font-size: 12px; color: #0099cc; font-weight: bold;">
                                            Xem thêm &raquo;
                                        </a>
                                    </div>
                                </div>
                                <hr style="border-top: 1px dashed #ddd;">
                            @endif

                        @endforeach

                        {{-- PHÂN TRANG --}}
                        <div id="pagination" style="text-align: center;">
                            {{ $posts->links() }}
                            {{-- Lưu ý: Nếu giao diện phân trang bị vỡ, mình sẽ hướng dẫn custom sau --}}
                        </div>

                    @else
                        <div class="alert alert-info">Hiện chưa có tin tức nào.</div>
                    @endif
                </div>

                <div class="col-xs-12 col-sm-3 col-md-3 col_left">

                    {{-- Box 1: Danh mục Tin tức --}}
                    <div class="box box-tintuc">
                        <div class="title" style="background: #0077b3;"> {{-- Màu xanh đậm --}}
                            <h3 style="color: #fff; padding: 10px;">Danh mục tin</h3>
                        </div>
                        <div class="boxlink">
                            <ul class="list-unstyled">
                                @foreach($newsCategories as $cat)
                                    <li style="padding: 8px 0; border-bottom: 1px dashed #eee;">
                                        » <a href="{{ route('client.posts.category', $cat->slug) }}"
                                             style="{{ (isset($category) && $category->id === $cat->id) ? 'color: #0099cc; font-weight:bold;' : 'color: #333;' }}">
                                            {{ $cat->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    @include('partials.client.sidebar-about')

                </div>
            </div>
        </div>
    </section>
    <style>
        /* --- TRANG TIN TỨC --- */
        .title-news a:hover {
            color: #0099cc !important; /* Hover tiêu đề màu xanh tươi */
            text-decoration: none;
        }

        .btn-read-more:hover {
            background: #0099cc !important;
            color: #fff !important;
        }

        /* Pagination của Laravel mặc định là Tailwind, nếu web bạn dùng Bootstrap 3 thì cần chỉnh lại chút */
        .pagination > .active > span {
            background-color: #0077b3 !important;
            border-color: #0077b3 !important;
        }
        .pagination > li > a {
            color: #0077b3;
        }
    </style>
@endsection
