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
        // Remove custom product fields from products table (only if they exist)
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'custom_product')) {
                $table->dropColumn('custom_product');
            }
            if (Schema::hasColumn('products', 'design_config')) {
                $table->dropColumn('design_config');
            }
            if (Schema::hasColumn('products', 'config_summary')) {
                $table->dropColumn('config_summary');
            }
            if (Schema::hasColumn('products', 'layer_config')) {
                $table->dropColumn('layer_config');
            }
            if (Schema::hasColumn('products', 'print_coordinates')) {
                $table->dropColumn('print_coordinates');
            }
            if (Schema::hasColumn('products', 'product_config')) {
                $table->dropColumn('product_config');
            }
        });

        // Remove custom product fields from product_variations table (only if they exist)
        if (Schema::hasTable('product_variations')) {
            Schema::table('product_variations', function (Blueprint $table) {
                if (Schema::hasColumn('product_variations', 'preview_image')) {
                    $table->dropColumn('preview_image');
                }
                if (Schema::hasColumn('product_variations', 'template_image')) {
                    $table->dropColumn('template_image');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back custom product fields to products table
        Schema::table('products', function (Blueprint $table) {
            $table->enum('custom_product', ['yes', 'no'])->default('no')->after('status');
            $table->longText('design_config')->nullable()->after('custom_product');
            $table->text('config_summary')->nullable()->after('design_config');
            $table->text('layer_config')->nullable()->after('config_summary');
            $table->longText('print_coordinates')->nullable()->after('layer_config');
            $table->longText('product_config')->nullable()->after('description');
        });

        // Add back custom product fields to product_variations table
        if (Schema::hasTable('product_variations')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $table->string('preview_image')->nullable()->after('custom_image');
                $table->string('template_image')->nullable()->after('preview_image');
            });
        }
    }
};