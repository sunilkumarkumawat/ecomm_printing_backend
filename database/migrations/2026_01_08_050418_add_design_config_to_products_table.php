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
        // Products table columns already exist
        
        Schema::table('product_variations', function (Blueprint $table) {
            $table->string('preview_image')->nullable()->after('custom_image');
            $table->string('template_image')->nullable()->after('preview_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variations', function (Blueprint $table) {
            $table->dropColumn(['preview_image', 'template_image']);
        });
    }
};
