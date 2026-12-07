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
        Schema::create('quick_services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('description', 200);
            $table->string('icon');
            $table->string('url');
            $table->boolean('is_external')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(1);

            // Audit Trail
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quick_services');
    }
};
