<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Product;
use App\Models\Technology;
use Illuminate\Http\Request;

class PageController extends Controller
{

    public function leadership()
    {
        // Vẫn lấy dữ liệu từ bảng AboutPage
        $about = AboutPage::first();
        return view('client.about.leadership', compact('about'));
    }

    public function overview()
    {
        $about = AboutPage::first() ?? new AboutPage();

        return view('client.about.overview', compact('about'));
    }

    public function privacy()
    {
        $about = \App\Models\AboutPage::first();
        return view('client.about.privacy', compact('about'));
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

        // Nếu không có từ khóa thì quay lại
        if (!$keyword) {
            return redirect()->back();
        }

        // 1. Tìm trong Tin tức (Tiêu đề hoặc Tóm tắt)
        $posts = Post::where('is_active', true)
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'LIKE', "%{$keyword}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10) // Lấy tối đa 10 tin
            ->get();

        // 2. Tìm trong Dự án
        $projects = Project::where('name', 'LIKE', "%{$keyword}%")
            ->limit(10)
            ->get();

        // 3. Tìm trong Sản phẩm (Nếu có bảng Product)
        $products = Product::where('name', 'LIKE', "%{$keyword}%")
            ->limit(10)
            ->get();

        // 4. Tìm trong Công nghệ
        $technologies = Technology::where('is_active', true)
            ->where('name', 'LIKE', "%{$keyword}%")
            ->limit(10)
            ->get();

        // Tính tổng số kết quả tìm được
        $totalResult = $posts->count() + $projects->count() + $products->count() + $technologies->count();

        return view(
            'client.search',
            compact('keyword', 'posts', 'projects', 'products', 'technologies', 'totalResult')
        );
    }

}
