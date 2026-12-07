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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            
            // Website Identity
            $table->string('website_name')->default('UPA Perpustakaan Universitas Siliwangi');
            $table->string('short_name')->default('Perpustakaan Unsil');
            $table->string('institution_name')->default('Universitas Siliwangi');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            
            // Contact
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            
            // Social Media
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('tiktok_url')->nullable();
            
            // Operational
            $table->string('timezone')->default('Asia/Jakarta');
            $table->json('opening_hours')->nullable();
            $table->string('holiday_message')->nullable();
            
            // Footer
            $table->string('copyright')->nullable();
            $table->text('footer_description')->nullable();
            
            // SEO
            $table->string('default_meta_title')->nullable();
            $table->text('default_meta_description')->nullable();
            $table->string('default_keywords')->nullable();
            $table->string('meta_author')->default('UPA Perpustakaan Universitas Siliwangi');
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            
            // Survey
            $table->boolean('survey_enabled')->default(false);
            $table->string('survey_title')->nullable();
            $table->text('survey_description')->nullable();
            $table->string('survey_cta')->nullable();
            $table->string('survey_url')->nullable();
            
            // Versioning / Audit
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};
