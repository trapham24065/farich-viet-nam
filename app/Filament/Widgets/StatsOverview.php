<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Product;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Post;

class StatsOverview extends StatsOverviewWidget
{

    protected ?string $pollingInterval = '15s';

    // Sắp xếp thứ tự (Cái này giữ static được vì BaseWidget quy định nó là static)
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            // 1. Thống kê Tin tức
            Stat::make('Tổng bài viết', Post::count())
                ->description('Tin tức đã đăng')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            // 2. Thống kê Dự án
            Stat::make('Dự án', Project::count())
                ->description('Dự án đã thực hiện')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),

            // 3. Thống kê Sản phẩm/Công nghệ
            Stat::make('Sản phẩm & Công nghệ', Product::count()) // Thay Product bằng Technology nếu muốn
            ->description('Giải pháp đang cung cấp')
                ->color('warning'),

            // 4. Liên hệ chưa đọc (Quan trọng)
            // Giả sử bảng contacts có cột 'is_read'
            /*
            Stat::make('Liên hệ mới', Contact::where('is_read', false)->count())
                ->description('Khách hàng đang chờ phản hồi')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('danger'),
            */
        ];
    }

}
