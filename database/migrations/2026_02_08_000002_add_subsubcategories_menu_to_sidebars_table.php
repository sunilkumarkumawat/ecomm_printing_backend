<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sidebars')) {
            return;
        }

        $parent = DB::table('sidebars')
            ->where('status', 1)
            ->whereIn('name', ['Product Management', 'Products', 'Product'])
            ->orderBy('id')
            ->first();

        if (!$parent) {
            return;
        }

        $exists = DB::table('sidebars')
            ->where('sidebar_id', $parent->id)
            ->where('name', 'Sub Sub Categories')
            ->exists();

        if ($exists) {
            return;
        }

        DB::table('sidebars')->insert([
            'name' => 'Sub Sub Categories',
            'url' => 'sub-sub-categories',
            'icons' => 'fa-list',
            'sidebar_id' => $parent->id,
            'order_by' => 0,
            'status' => 1,
        ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('sidebars')) {
            return;
        }

        DB::table('sidebars')
            ->where('name', 'Sub Sub Categories')
            ->where('url', 'sub-sub-categories')
            ->delete();
    }
};
