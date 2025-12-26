<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Post;

class BlogPostsChart extends ChartWidget
{

    protected ?string $heading = 'Bài viết mới theo tháng';

    protected static ?int $sort = 2; // Xếp thứ tự hiển thị

    protected function getData(): array
    {
        // Cần cài thư viện flowframe/laravel-trend để dùng đoạn code này
        // Nếu chưa cài: composer require flowframe/laravel-trend

        // Nếu không muốn cài thư viện thì fake dữ liệu mẫu như sau:
        return [
            'datasets' => [
                [
                    'label'           => 'Bài viết',
                    'data'            => [12, 19, 3, 5, 2, 3, 10, 15, 20, 10, 5, 12], // Dữ liệu mẫu
                    'backgroundColor' => '#0077b3',
                    'borderColor'     => '#0077b3',
                ],
            ],
            'labels'   => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Hoặc 'bar' (cột), 'pie' (tròn)
    }

}
