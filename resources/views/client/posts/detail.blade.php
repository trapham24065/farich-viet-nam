@extends('layouts.client')

@section('title', $post->title . ' - Farich VN')

@section('content')
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb">
                        <span><a href="{{ route('client.home') }}"><i
                                    class="glyphicon glyphicon-home"></i> Trang chủ</a></span>
                        / <span><a href="{{ route('client.posts.index') }}">Tin tức</a></span>
                        / <span><a
                                href="{{ route('client.posts.category', $post->category->slug) }}">{{ $post->category->name }}</a></span>
                        / <span class="current">{{ Str::limit($post->title, 50) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project-detail" style="padding-bottom: 50px;">
        <div class="container">
            <div class="row">

                <div class="col-xs-12 col-sm-9 col-md-9 col-right">

                    {{-- Tiêu đề bài viết --}}
                    <h1 class="post-title-detail">{{ $post->title }}</h1>

                    {{-- Thông tin meta (Ngày đăng | Danh mục) --}}
                    <div class="post-meta-detail">
                        <span class="meta-item"><i class="glyphicon glyphicon-calendar"></i> {{ $post->published_at->format('d/m/Y') }}</span>
                        <span class="meta-item"><i class="glyphicon glyphicon-folder-open"></i> {{ $post->category->name }}</span>
                    </div>

                    <hr>

                    {{-- NỘI DUNG CHÍNH (RICH TEXT) --}}
                    <div class="the-content">
                        {{-- Hiển thị nội dung HTML từ Editor --}}
                        {!! $post->content !!}
                    </div>

                    <hr style="margin: 30px 0;">

                    {{-- Tác giả / Chia sẻ (Demo) --}}
                    <div class="row share-box">
                        <div class="col-md-6">
                            <strong>Farich VN</strong>
                        </div>
                        <div class="col-md-6 text-right">
                            <span>Chia sẻ: </span>
                            <a href="#" class="share-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="share-icon"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>

                    {{-- === TIN LIÊN QUAN === --}}
                    @if($relatedPosts->count() > 0)
                        <div class="related-posts-section">
                            <h3 class="related-title">TIN TỨC LIÊN QUAN</h3>
                            <div class="row">
                                @foreach($relatedPosts as $related)
                                    <div class="col-md-4 col-sm-6 mb-4">
                                        <div class="related-item">
                                            <a href="{{ route('client.posts.detail', $related->slug) }}"
                                               class="related-thumb">
                                                <img src="{{ $related->image_url }}" alt="{{ $related->title }}">
                                            </a>
                                            <h4 class="related-item-title">
                                                <a href="{{ route('client.posts.detail', $related->slug) }}">
                                                    {{ Str::limit($related->title, 60) }}
                                                </a>
                                            </h4>
                                            <div
                                                class="related-date">{{ $related->published_at->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <div class="col-xs-12 col-sm-3 col-md-3 col_left">
                    <div class="box box-tintuc">
                        <div class="title" style="background: #0077b3;">
                            <h3 style="color: #fff; padding: 10px;">Danh mục tin</h3>
                        </div>
                        <div class="boxlink">
                            <ul class="list-unstyled">
                                @foreach($newsCategories as $cat)
                                    <li style="padding: 8px 0; border-bottom: 1px dashed #eee;">
                                        » <a href="{{ route('client.posts.category', $cat->slug) }}"
                                             style="{{ ($post->category->id === $cat->id) ? 'color: #0099cc; font-weight:bold;' : 'color: #333;' }}">
                                            {{ $cat->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    {{-- Sidebar Dự án (Tái sử dụng) --}}
                    @include('partials.client.sidebar-about')
                </div>

            </div>
        </div>
    </section>
@endsection
