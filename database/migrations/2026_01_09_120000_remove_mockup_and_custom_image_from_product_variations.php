<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variations', function (Blueprint $table) {
            if (Schema::hasColumn('product_variations', 'mockup_image')) {
                $table->dropColumn('mockup_image');
            }
            if (Schema::hasColumn('product_variations', 'custom_image')) {
                $table->dropColumn('custom_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_variations', function (Blueprint $table) {
            $table->string('mockup_image')->nullable()->after('image');
            $table->json('custom_image')->nullable()->after('mockup_image');
        });
    }
};
