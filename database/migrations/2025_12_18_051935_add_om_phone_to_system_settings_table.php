<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('system_settings', function (Blueprint $table) {
            // Thêm cột om_phone sau cột hotline
            $table->string('om_phone')->nullable()->after('hotline');
        });
    }

    public function down()
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropColumn('om_phone');
        });
    }

};
