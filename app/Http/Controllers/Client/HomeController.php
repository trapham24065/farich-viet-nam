<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;

class HomeController extends Controller
{

    public function index()
    {
        $projects = Project::active()->recent(10)->get();
        $partners = \App\Models\Partner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        // Lấy Slider
        $sliders = \App\Models\Slider::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        $latestPosts = \App\Models\Post::where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();
        return view('client.home', compact('projects', 'partners', 'sliders', 'latestPosts'));
    }

}
