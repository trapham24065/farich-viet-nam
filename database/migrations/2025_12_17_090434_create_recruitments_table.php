<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // Vị trí tuyển dụng
            $table->string('slug')->unique();
            $table->integer('quantity')->default(1); // Số lượng cần tuyển
            $table->date('deadline')->nullable();    // Hạn nộp hồ sơ
            $table->string('location')->nullable();  // Địa điểm làm việc (Hà Nội/HCM...)
            $table->string('salary')->nullable();    // Mức lương (Thỏa thuận/10-15tr)
            $table->longText('content')->nullable(); // Chi tiết công việc (JD)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitments');
    }

};
