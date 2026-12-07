<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn(['website_name', 'short_name', 'institution_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('website_name')->default('UPA Perpustakaan Universitas Siliwangi')->after('id');
            $table->string('short_name')->default('Perpustakaan Unsil')->after('website_name');
            $table->string('institution_name')->default('Universitas Siliwangi')->after('short_name');
        });
    }
};
