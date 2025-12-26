<?php

use App\Http\Controllers\Client\CertificateController;
use App\Http\Controllers\Client\CultureController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\OverviewController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\PartnerController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\ProjectController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\ServiceController;
use App\Http\Controllers\Client\StructureController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\RecruitmentController;
use App\Http\Controllers\Client\PostController;
use App\Http\Controllers\Client\TechnologyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('client.home');

Route::get('/du-an', [ProjectController::class, 'index'])->name('client.project');

Route::get('/du-an/{slug}', [ProjectController::class, 'detail'])->name('client.projects.detail');

Route::get('/dich-vu', [ServiceController::class, 'index'])->name('client.services');
Route::get('/dich-vu/{slug}', [ServiceController::class, 'detail'])->name('client.service.detail');

Route::get('/san-pham', [ProductController::class, 'index'])->name('client.products');
Route::get('/san-pham/{slug}', [ProductController::class, 'detail'])->name('client.product.detail');

Route::get('/lien-he', [ContactController::class, 'index'])->name('client.contact');
Route::post('/lien-he', [ContactController::class, 'submit'])->name('client.contact.submit')->middleware(
    'throttle:3,1'
);

Route::get('/tuyen-dung', [RecruitmentController::class, 'index'])->name('client.recruitment');
// Route chi tiết (để bấm vào xem JD)
Route::get('/tuyen-dung/{slug}', [RecruitmentController::class, 'detail'])->name('client.recruitment.detail');

// 1. Trang danh sách tin tức chung
Route::get('/tin-tuc', [PostController::class, 'index'])->name('client.posts.index');

// 2. Trang lọc tin tức theo danh mục (VD: Tin dự án)
Route::get('/tin-tuc/danh-muc/{slug}', [PostController::class, 'category'])->name('client.posts.category');

// 3. Trang chi tiết bài viết
Route::get('/tin-tuc/{slug}', [PostController::class, 'detail'])->name('client.posts.detail');

Route::get('/co-cau-to-chuc', [PageController::class, 'leadership'])->name(
    'client.about.leadership'
);

Route::get('/tong-quan', [PageController::class, 'overview'])->name('client.about.overview');

Route::get('/chinh-sach-bao-mat', [PageController::class, 'privacy'])->name(
    'client.about.privacy'
);

Route::get('/cong-nghe', [TechnologyController::class, 'index'])->name('client.technologies.index');
Route::get('/cong-nghe/{slug}', [TechnologyController::class, 'detail'])->name('client.technologies.detail');

Route::get('/tim-kiem', [App\Http\Controllers\Client\PageController::class, 'search'])->name('client.search');
