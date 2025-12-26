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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('video_url')->nullable(); // Link Youtube
            $table->longText('history')->nullable(); // Tab 1: Lịch sử
            $table->longText('fields')->nullable();  // Tab 2: Lĩnh vực
            $table->longText('vision')->nullable();  // Tab 3: Sứ mệnh - Tầm nhìn
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }

};
