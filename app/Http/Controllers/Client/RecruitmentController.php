<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Recruitment;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RecruitmentController extends Controller
{

    public function index()
    {
        // Lấy các tin đang active và chưa hết hạn (nếu muốn chặt chẽ)
        $recruitments = Recruitment::where('is_active', true)
            ->orderBy('deadline', 'desc') // Hạn chót xa nhất lên đầu hoặc tùy bạn
            ->get();

        return view('client.recruitment.index', compact('recruitments'));
    }

    public function detail($slug)
    {
        // Lấy công việc hiện tại
        $job = Recruitment::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Lấy 5 công việc khác (trừ công việc hiện tại) để hiển thị bên cạnh
        $otherJobs = Recruitment::where('id', '!=', $job->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('client.recruitment.detail', compact('job', 'otherJobs'));
    }

}
