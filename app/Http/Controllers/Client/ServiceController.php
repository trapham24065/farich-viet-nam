<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{

    public function index()
    {
        // Lấy tất cả dịch vụ đang hiển thị (is_active = 1)
        // Sắp xếp theo thứ tự (sort_order) bạn đã kéo thả trong Admin
        $services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('client.services.index', compact('services'));
    }

    public function detail($slug)
    {
        // 1. Lấy thông tin chi tiết dịch vụ hiện tại
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail(); // Nếu không thấy thì báo lỗi 404

        // 2. Lấy danh sách dịch vụ cho Sidebar bên trái (để người dùng chuyển qua lại)
        $sidebar_services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('client.services.detail', compact('service', 'sidebar_services'));
    }

}
