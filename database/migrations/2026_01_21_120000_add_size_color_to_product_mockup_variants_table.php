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
        Schema::table('product_mockup_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_mockup_variants', 'color_id')) {
                $table->unsignedBigInteger('color_id')->nullable()->after('variation_id');
                $table->index('color_id');
            }

            if (!Schema::hasColumn('product_mockup_variants', 'size_id')) {
                $table->unsignedBigInteger('size_id')->nullable()->after('variant_color_hex');
                $table->index('size_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_mockup_variants', function (Blueprint $table) {
            if (Schema::hasColumn('product_mockup_variants', 'size_id')) {
                $table->dropIndex(['size_id']);
                $table->dropColumn('size_id');
            }

            if (Schema::hasColumn('product_mockup_variants', 'color_id')) {
                $table->dropIndex(['color_id']);
                $table->dropColumn('color_id');
            }
        });
    }
};
