<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sub_subcategories')) {
            return;
        }

        Schema::table('sub_subcategories', function (Blueprint $table) {
            if (Schema::hasColumn('sub_subcategories', 'url_key')) {
                $table->dropColumn('url_key');
            }
            if (Schema::hasColumn('sub_subcategories', 'icon')) {
                $table->dropColumn('icon');
            }
            if (Schema::hasColumn('sub_subcategories', 'desktop_image')) {
                $table->dropColumn('desktop_image');
            }
            if (Schema::hasColumn('sub_subcategories', 'mobile_image')) {
                $table->dropColumn('mobile_image');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('sub_subcategories')) {
            return;
        }

        Schema::table('sub_subcategories', function (Blueprint $table) {
            if (!Schema::hasColumn('sub_subcategories', 'url_key')) {
                $table->string('url_key')->nullable()->after('description');
            }
            if (!Schema::hasColumn('sub_subcategories', 'icon')) {
                $table->string('icon')->nullable()->after('url_key');
            }
            if (!Schema::hasColumn('sub_subcategories', 'desktop_image')) {
                $table->string('desktop_image')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('sub_subcategories', 'mobile_image')) {
                $table->string('mobile_image')->nullable()->after('desktop_image');
            }
        });
    }
};
