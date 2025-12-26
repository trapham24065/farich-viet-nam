<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        // Lấy tin tức, sắp xếp mới nhất, phân trang 5 bài mỗi trang
        $posts = Post::where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->paginate(5);

        // Lấy danh mục cho Sidebar
        $newsCategories = NewsCategory::where('is_active', true)->get();

        return view('client.posts.index', compact('posts', 'newsCategories'));
    }

    public function category($slug)
    {
        $category = NewsCategory::where('slug', $slug)->firstOrFail();

        // Lấy tin thuộc danh mục đó
        $posts = $category->posts()
            ->where('is_active', true)
            ->orderBy('published_at', 'desc')
            ->paginate(5);

        $newsCategories = NewsCategory::where('is_active', true)->get();

        return view('client.posts.index', compact('posts', 'newsCategories', 'category'));
    }

    public function detail($slug)
    {
        $post = Post::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Tin liên quan (cùng danh mục, trừ bài hiện tại)
        $relatedPosts = Post::where('news_category_id', $post->news_category_id)
            ->where('id', '!=', $post->id)
            ->where('is_active', true)
            ->limit(5)
            ->get();

        $newsCategories = NewsCategory::where('is_active', true)->get();

        return view('client.posts.detail', compact('post', 'relatedPosts', 'newsCategories'));
    }

}
