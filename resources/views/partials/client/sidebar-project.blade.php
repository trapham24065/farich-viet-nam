<div class="box">

    {{-- 1. THEO LĨNH VỰC (CATEGORY) --}}
    <div class="title"><h3>Theo lĩnh vực</h3></div>
    <div class="boxlink">
        <ul class="list-unstyled">
            @foreach($categories_global as $cat)
                {{-- Kiểm tra nếu đang lọc theo category này thì thêm class active (đậm lên) --}}
                <li class="{{ request('category_id') === $cat->id ? 'active' : '' }}">
                    » <a href="{{ route('client.project', ['category_id' => $cat->id]) }}">
                        {{ $cat->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- 2. THEO THỜI GIAN (YEAR) --}}
    <div class="title"><h3>Theo thời gian</h3></div>
    <div class="boxlink sort_years">
        <ul class="list-unstyled">
            @foreach($years_global as $key => $year)
                {{-- Logic: Hiện 4 năm đầu, các năm sau ẩn đi và thêm class hidden-item --}}
                <li class="{{ $key >= 4 ? 'hidden-item' : '' }}"
                    style="{{ $key >= 4 ? 'display: none;' : '' }}">
                    » <a href="{{ route('client.project', ['year' => $year]) }}"
                         style="{{ request('year') === $year ? 'font-weight:bold; color:#28a745' : '' }}">
                        {{ $year }}
                    </a>
                </li>
            @endforeach

            {{-- Nút xem thêm chỉ hiện nếu có nhiều hơn 4 năm --}}
            @if($years_global->count() > 4)
                <li class="mn_custom_sub"><a href="javascript:void(0);" onclick="toggleYears()">Xem thêm...</a></li>
            @endif
        </ul>
    </div>

    {{-- 3. THEO VỊ TRÍ (Cần có cột region trong DB) --}}
    <div class="title"><h3>Theo vị trí</h3></div>
    <div class="boxlink">
        <ul class="list-unstyled">
            <li> » <a href="{{ route('client.project', ['region' => 'bac']) }}">Miền Bắc</a></li>
            <li> » <a href="{{ route('client.project', ['region' => 'trung']) }}">Miền Trung</a></li>
            <li> » <a href="{{ route('client.project', ['region' => 'nam']) }}">Miền Nam</a></li>
        </ul>
    </div>

    {{-- 4. THEO TIẾN ĐỘ (Construction Status) --}}
    <div class="title"><h3>Theo tiến độ</h3></div>
    <div class="boxlink">
        <ul class="list-unstyled">
            <li> » <a href="{{ route('client.project', ['progress' => 'dang_thi_cong']) }}">Đang thi công</a></li>
            <li> » <a href="{{ route('client.project', ['progress' => 'hoan_thanh']) }}">Đã hoàn thành</a></li>
        </ul>
    </div>
</div>

{{-- SCRIPT ĐƠN GIẢN ĐỂ XỬ LÝ NÚT XEM THÊM NĂM --}}
<script>
    function toggleYears () {
        // Tìm tất cả các thẻ li có class hidden-item và hiển thị nó
        document.querySelectorAll('.hidden-item').forEach(function (item) {
            item.style.display = 'block'
        })
        // Ẩn nút Xem thêm đi sau khi bấm
        document.querySelector('.mn_custom_sub').style.display = 'none'
    }
</script>
