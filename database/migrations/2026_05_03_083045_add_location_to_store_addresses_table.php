<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_addresses', function (Blueprint $table) {
            $table->unsignedInteger('subdistrict_id')->nullable()->after('kode_pos');
            $table->decimal('latitude', 10, 7)->nullable()->after('subdistrict_id');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('store_addresses', function (Blueprint $table) {
            $table->dropColumn(['subdistrict_id', 'latitude', 'longitude']);
        });
    }
};
