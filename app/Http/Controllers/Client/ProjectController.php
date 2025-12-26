<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
//        $projects = Project::orderBy('created_at', 'desc')->paginate(9);
//
//        return view('client.projects', compact('projects'));

        // Khởi tạo Query
        $query = Project::active();

        // 1. Lọc theo Danh mục (Category)
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 2. Lọc theo Năm (Year)
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        // 3. Lọc theo Tiến độ (Status - Construction Status)
        if ($request->has('progress')) {
            $query->where('construction_status', $request->progress);
        }

        if ($request->has('region')) {
            $query->where('location', $request->region);
        }

        // Lấy dữ liệu và phân trang
        $projects = $query->recent(12)->paginate(9);

        // Lưu lại các tham số lọc để khi chuyển trang (Pagination) không bị mất lọc
        $projects->appends($request->all());

        return view('client.projects.index', compact('projects'));
    }

    public function detail($slug)
    {
        // 1. Tìm dự án theo slug, nếu không thấy thì báo lỗi 404
        $project = Project::where('slug', $slug)->firstOrFail();

        // 2. Lấy các dự án liên quan (Cùng lĩnh vực, trừ dự án đang xem)
        $relatedProjects = Project::where('category_id', $project->category_id)
            ->where('id', '!=', $project->id)
            ->inRandomOrder() // Lấy ngẫu nhiên cho đỡ nhàm chán
            ->limit(3) // Lấy 3 cái
            ->get();

        return view('client.projects.detail', compact('project', 'relatedProjects'));
    }

}
