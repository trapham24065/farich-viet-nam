@if ($paginator->hasPages())
    <div id="pagination">
        <nav>
            <ul class="pagination">
                {{-- Nút Previous (Trang trước) --}}
                @if ($paginator->onFirstPage())
                    <li class="disabled"><span>«</span></li>
                @else
                    <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">«</a></li>
                @endif

                {{-- Các số trang --}}
                @foreach ($elements as $element)
                    {{-- Trường hợp là dấu ba chấm "..." --}}
                    @if (is_string($element))
                        <li class="disabled"><span>{{ $element }}</span></li>
                    @endif

                    {{-- Trường hợp là mảng các số trang --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="active"><span>{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Nút Next (Trang sau) --}}
                @if ($paginator->hasMorePages())
                    <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">»</a></li>
                @else
                    <li class="disabled"><span>»</span></li>
                @endif
            </ul>
        </nav>
    </div>
@endif

<style>
    /* Căn giữa phân trang */
    #pagination {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        margin-bottom: 20px;
    }

    .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        border-radius: 0.25rem;
    }

    /* Style cho các nút thường */
    .pagination > li > a,
    .pagination > li > span {
        position: relative;
        display: block;
        padding: 8px 16px; /* Tăng kích thước nút cho dễ bấm */
        margin: 0 4px; /* Khoảng cách giữa các nút */
        line-height: 1.25;
        color: #555; /* Màu chữ thường */
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 4px; /* Bo góc nhẹ */
        text-decoration: none;
        transition: all 0.3s;
        font-weight: 600;
        font-size: 14px;
    }

    .pagination > .active > span,
    .pagination > .active > span:hover,
    .pagination > .active > span:focus {
        z-index: 1;
        color: #fff;
        background-color: #0077b3; /* Màu xanh thương hiệu */
        border-color: #0077b3;
        box-shadow: 0 4px 10px rgba(0, 119, 179, 0.3); /* Đổ bóng nhẹ cho đẹp */
    }

    /* Hiệu ứng khi di chuột vào nút thường */
    .pagination > li > a:hover,
    .pagination > li > span:hover {
        z-index: 2;
        color: #0077b3; /* Chữ chuyển xanh */
        background-color: #e9f5fa; /* Nền xanh siêu nhạt */
        border-color: #0077b3;
    }

    /* Style cho nút bị vô hiệu hóa (Disabled) */
    .pagination > .disabled > span,
    .pagination > .disabled > span:hover,
    .pagination > .disabled > span:focus,
    .pagination > .disabled > a,
    .pagination > .disabled > a:hover,
    .pagination > .disabled > a:focus {
        color: #ccc;
        pointer-events: none;
        cursor: not-allowed;
        background-color: #fff;
        border-color: #dee2e6;
    }
</style>
