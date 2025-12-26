<?php

namespace App\Providers;

use App\Models\Technology;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Chia sẻ biến $categories_global và $years_global cho file sidebar-project
        View::composer('partials.client.sidebar-project', function ($view) {
            // 1. Lấy danh mục dự án
            $categories = Category::all();

            // 2. Lấy danh sách năm có trong DB (Distinct để không trùng)
            // Sắp xếp giảm dần (năm mới nhất lên đầu)
            $years = Project::select('year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year');

            $view->with([
                'categories_global' => $categories,
                'years_global'      => $years,
            ]);
        });
        View::composer('partials.client.sidebar-about', function ($view) {
            // Ưu tiên 1: Lấy các dự án được tích là "Nổi bật" (is_hot = 1)
            $featured_projects = Project::where('status', true) // status = 1 (Đang hiển thị)
            ->where('is_hot', true) // is_hot = 1 (Nổi bật)
            ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Ưu tiên 2: Nếu chưa chọn dự án nào là Hot, thì lấy 5 dự án mới nhất
            if ($featured_projects->isEmpty()) {
                $featured_projects = Project::where('status', true)
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();
            }

            $view->with('featured_projects', $featured_projects);
        });
        // Chia sẻ dữ liệu cho TẤT CẢ các view (*) để Menu và Sidebar đều dùng được
        View::composer('*', function ($view) {
            // 1. Chỉ query nếu biến chưa tồn tại (tránh query lặp lại nhiều lần)
            if (!isset($view->getData()['categories_global'])) {
                $categories = Category::all();
                $view->with('categories_global', $categories);
            }

            // 2. Lấy danh sách năm
            if (!isset($view->getData()['years_global'])) {
                $years = Project::select('year')
                    ->distinct()
                    ->orderBy('year', 'desc')
                    ->pluck('year');
                $view->with('years_global', $years);
            }
        });
        // Chia sẻ dữ liệu cho Menu Công Nghệ (Lấy 6 công nghệ mới nhất/sắp xếp ưu tiên)
        $technologies_menu = Technology::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->limit(6)
            ->get();

        View::share('technologies_menu', $technologies_menu);
        if (str_contains(config('app.url'), 'ngrok') || str_contains(request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }

}
