<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Technology;

class TechnologyController extends Controller
{

    public function index()
    {
        // Lấy danh sách công nghệ đang active, sắp xếp theo thứ tự
        $technologies = Technology::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->paginate(9); // Phân trang 9 cái 1 trang

        return view('client.technologies.index', compact('technologies'));
    }

    public function detail($slug)
    {
        $technology = Technology::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Lấy các công nghệ khác để hiển thị ở sidebar
        $others = Technology::where('is_active', true)
            ->where('id', '!=', $technology->id)
            ->limit(5)
            ->get();

        return view('client.technologies.detail', compact('technology', 'others'));
    }

}
