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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên đối tác (để quản lý thôi)
            $table->string('image'); // Logo
            $table->string('link')->nullable(); // Link tới web đối tác (nếu có)
            $table->integer('sort_order')->default(0); // Sắp xếp thứ tự
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }

};
