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
        Schema::table('projects', function (Blueprint $table) {
            // Xóa cột status cũ (kiểu string) và tạo lại status mới (kiểu boolean)
            // Lưu ý: Dữ liệu cột status cũ sẽ mất.
            $table->dropColumn('status');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('name'); // 1: Hiện, 0: Ẩn
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            //
        });
    }

};
