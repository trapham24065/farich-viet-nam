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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('hotline')->nullable();
            $table->string('address')->nullable();
            $table->string('office_address')->nullable(); // Vp đại diện (nếu có)
            $table->string('facebook')->nullable();
            $table->string('website')->nullable();
            $table->string('tax_id')->nullable(); // Mã số thuế
            $table->text('map_iframe')->nullable(); // Mã nhúng bản đồ Google
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }

};
