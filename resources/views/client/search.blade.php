@extends('layouts.client')

@section('title', 'Kết quả tìm kiếm cho: ' . $keyword)

@section('content')

    <section>
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('client.home') }}"><i class="glyphicon glyphicon-home"></i> Trang chủ</a>
                / <span class="current">Tìm kiếm</span>
            </div>
        </div>
    </section>

    <section class="search-page" style="padding: 40px 0;">
        <div class="container">

            <div class="search-header">
                <h1 class="search-title">KẾT QUẢ TÌM KIẾM</h1>
                <p class="search-meta">
                    Từ khóa: <strong>"{{ $keyword }}"</strong>
                    <span class="divider">|</span>
                    Tìm thấy: <strong>{{ $totalResult }}</strong> kết quả
                </p>
            </div>

            <div class="row">
                <div class="col-md-12">

                    @if($totalResult == 0)
                        <div class="alert alert-warning text-center" style="margin-top: 20px;">
                            <i class="fas fa-search-minus"
                               style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                            Rất tiếc, không tìm thấy kết quả nào phù hợp với từ khóa <strong>"{{ $keyword }}
                                "</strong>.<br>
                            Vui lòng thử lại với từ khóa khác.
                        </div>
                    @else
                        {{-- KẾT QUẢ: DỰ ÁN --}}
                        @if($projects->count() > 0)
                            <div class="search-section">
                                <h3 class="section-heading"><i class="fas fa-building"></i> DỰ ÁN
                                    ({{ $projects->count() }})</h3>
                                <ul class="search-list">
                                    @foreach($projects as $item)
                                        <li>
                                            <a href="{{ route('client.project.detail', $item->slug) }}">
                                                {{ $item->name }}
                                                <span class="label-tag">Dự án</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- KẾT QUẢ: SẢN PHẨM --}}
                        @if($products->count() > 0)
                            <div class="search-section">
                                <h3 class="section-heading"><i class="fas fa-box-open"></i> SẢN PHẨM
                                    ({{ $products->count() }})</h3>
                                <ul class="search-list">
                                    @foreach($products as $item)
                                        <li>
                                            <a href="{{ route('client.product.detail', $item->slug) }}">
                                                {{ $item->name }}
                                                <span class="label-tag product">Sản phẩm</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- KẾT QUẢ: CÔNG NGHỆ --}}
                        @if($technologies->count() > 0)
                            <div class="search-section">
                                <h3 class="section-heading"><i class="fas fa-microchip"></i> CÔNG NGHỆ
                                    ({{ $technologies->count() }})</h3>
                                <ul class="search-list">
                                    @foreach($technologies as $item)
                                        <li>
                                            <a href="{{ route('client.technologies.detail', $item->slug) }}">
                                                {{ $item->name }}
                                                <span class="label-tag tech">Công nghệ</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- KẾT QUẢ: TIN TỨC --}}
                        @if($posts->count() > 0)
                            <div class="search-section">
                                <h3 class="section-heading"><i class="fas fa-newspaper"></i> TIN TỨC & SỰ KIỆN
                                    ({{ $posts->count() }})</h3>
                                <div class="news-search-list">
                                    @foreach($posts as $post)
                                        <div class="news-item-search">
                                            <div class="media">
                                                <div class="media-left">
                                                    <a href="{{ route('client.posts.detail', $post->slug) }}">
                                                        <img class="media-object"
                                                             src="{{ asset('storage/' . $post->image) }}"
                                                             alt="{{ $post->title }}"
                                                             style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                                    </a>
                                                </div>
                                                <div class="media-body">
                                                    <h4 class="media-heading">
                                                        <a href="{{ route('client.posts.detail', $post->slug) }}">{{ $post->title }}</a>
                                                    </h4>
                                                    <p class="text-muted"
                                                       style="font-size: 13px; margin-bottom: 0;">{{ Str::limit($post->summary, 120) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    @endif

                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        .search-header {
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        .search-title {
            color: #0077b3;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 0;
        }
        .search-meta {
            font-size: 16px;
            color: #555;
        }
        .search-meta .divider { margin: 0 10px; color: #ccc; }

        /* Section Style */
        .search-section {
            margin-bottom: 40px;
        }
        .section-heading {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            border-left: 4px solid #0077b3;
            padding-left: 15px;
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 10px 15px;
        }

        /* List Style */
        .search-list {
            list-style: none;
            padding: 0;
        }
        .search-list li {
            border-bottom: 1px dashed #eee;
            padding: 10px 0;
        }
        .search-list li a {
            color: #444;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            display: block;
            transition: color 0.2s;
        }
        .search-list li a:hover {
            color: #0077b3;
        }

        /* Tag Label */
        .label-tag {
            font-size: 11px;
            background: #0077b3;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            float: right;
            font-weight: normal;
        }
        .label-tag.product { background: #28a745; }
        /* Màu xanh lá cho SP */
        .label-tag.tech { background: #f0ad4e; }
        /* Màu vàng cho CN */

        /* News Search Style */
        .news-item-search {
            margin-bottom: 15px;
            border-bottom: 1px solid #f5f5f5;
            padding-bottom: 15px;
        }
        .media-heading a {
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }
        .media-heading a:hover {
            color: #0077b3;
        }
    </style>
@endpush
