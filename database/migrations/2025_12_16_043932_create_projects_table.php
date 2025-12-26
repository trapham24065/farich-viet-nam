<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
// database/migrations/xxxx_xx_xx_create_projects_table.php
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên dự án
            $table->string('slug')->unique();
            $table->string('image')->nullable(); // Ảnh đại diện

            // 1. Theo Lĩnh vực (Khóa ngoại)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // 2. Theo Thời gian
            $table->integer('year'); // VD: 2024, 2023

            // 3. Theo Vị trí (Lưu dạng text: bac, trung, nam)
            $table->string('location');

            // 4. Theo Tiến độ (Lưu dạng text: dang_thi_cong, hoan_thanh)
            $table->string('status');

            $table->longText('content')->nullable(); // Nội dung chi tiết bài viết
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }

};
