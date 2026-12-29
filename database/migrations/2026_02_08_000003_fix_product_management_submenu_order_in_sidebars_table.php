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

        $children = DB::table('sidebars')
            ->where('sidebar_id', $parent->id)
            ->get(['id', 'name', 'url']);

        $categories = $children->first(function ($row) {
            return $row->url === 'categories' || $row->name === 'Categories';
        });

        $subcategories = $children->first(function ($row) {
            return $row->url === 'sub-categories' || $row->name === 'Sub Categories' || $row->name === 'Sub Category';
        });

        $subsubcategories = $children->first(function ($row) {
            return $row->url === 'sub-sub-categories' || $row->name === 'Sub Sub Categories' || $row->name === 'Sub Sub Category';
        });

        if ($categories) {
            DB::table('sidebars')->where('id', $categories->id)->update(['order_by' => 1]);
        }

        if ($subcategories) {
            DB::table('sidebars')->where('id', $subcategories->id)->update(['order_by' => 2]);
        }

        if ($subsubcategories) {
            DB::table('sidebars')->where('id', $subsubcategories->id)->update(['order_by' => 3]);
        }
    }

    public function down(): void
    {
        // Intentionally left blank (ordering can be re-run safely)
    }
};
