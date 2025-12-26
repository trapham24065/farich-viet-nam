<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên công nghệ
            $table->string('slug')->unique(); // Đường dẫn SEO
            $table->text('summary')->nullable(); // Mô tả ngắn (hiển thị ở danh sách)
            $table->longText('content')->nullable(); // Nội dung chi tiết
            $table->string('image')->nullable(); // Ảnh đại diện
            $table->boolean('is_active')->default(true); // Hiển thị/Ẩn
            $table->integer('sort_order')->default(0); // Sắp xếp
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technologies');
    }

};
