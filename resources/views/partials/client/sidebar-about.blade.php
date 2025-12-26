<div class="box">
    <div class="title"><h3>Giới thiệu</h3></div>
    <div class="boxlink">
        <ul class="list-unstyled">
            <li class="{{ Request::is('tong-quan-cong-ty*') ? 'current-menu-item' : '' }}">
                <a href="{{ route('client.about.overview') }}">» Tổng quan công ty</a>
            </li>
            <li class="{{ Request::is('co-cau-to-chuc*') ? 'current-menu-item' : '' }}">
                <a href="{{ route('client.about.leadership') }}">» Cơ cấu tổ chức – Ban lãnh đạo</a>
            </li>
            <li class="{{ Request::is('chinh-sach*') ? 'current-menu-item' : '' }}">
                <a href="{{ url(route('client.about.privacy')) }}">» Chính sách bảo mật</a>
            </li>
        </ul>
    </div>
</div>

<br clear="all">

<div class="box sub-right">
    <div class="title"><h3>Dự án tiêu biểu</h3></div>
    <div class="boxlink">

        @if(isset($featured_projects) && $featured_projects->count() > 0)
            @foreach($featured_projects as $item)
                <div class="media" style="margin-bottom: 15px;"> {{-- Ảnh nhỏ bên trái --}}
                    <div class="media-left">
                        <a href="{{ route('client.projects.detail', ['slug' => $item->slug]) }}">
                            {{-- Dùng thumbnail_url từ Model để tự check ảnh --}}
                            <img class="media-object"
                                 src="{{ $item->thumbnail_url }}"
                                 alt="{{ $item->name }}"
                                 style="width: 64px; height: 64px; object-fit: cover; border-radius: 4px;">
                        </a>
                    </div>

                    {{-- Tên dự án bên phải --}}
                    <div class="media-body" style="vertical-align: middle;">
                        <a href="{{ route('client.projects.detail', ['slug' => $item->slug]) }}"
                           style="font-weight: 600; font-size: 13px; display: block; line-height: 1.4;">
                            {{ $item->name }}
                        </a>
                        {{-- (Tùy chọn) Hiện thêm năm cho uy tín --}}
                        <span style="font-size: 11px; color: #888;">
                            <i class="fa fa-calendar" aria-hidden="true"></i> {{ $item->year }}
                        </span>
                    </div>

                </div>
            @endforeach
        @else
            <p style="padding: 10px; color: #666;">Đang cập nhật dự án...</p>
        @endif

    </div>
</div>
