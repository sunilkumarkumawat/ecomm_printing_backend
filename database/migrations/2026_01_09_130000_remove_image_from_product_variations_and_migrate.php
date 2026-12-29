<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\ProductImage;

return new class extends Migration
{
    public function up(): void
    {
        // First, migrate existing images from product_variations to product_images
        $variations = DB::table('product_variations')->whereNotNull('image')->get();
        
        foreach ($variations as $variation) {
            // Check if image already exists in product_images
            $exists = DB::table('product_images')
                ->where('variation_id', $variation->id)
                ->where('image', $variation->image)
                ->exists();
            
            if (!$exists && $variation->image) {
                DB::table('product_images')->insert([
                    'product_id' => $variation->product_id,
                    'variation_id' => $variation->id,
                    'image' => $variation->image,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        // Now drop the image column
        Schema::table('product_variations', function (Blueprint $table) {
            if (Schema::hasColumn('product_variations', 'image')) {
                $table->dropColumn('image');
            }
        });
    }

    public function down(): void
    {
        // Add back the image column
        Schema::table('product_variations', function (Blueprint $table) {
            $table->string('image')->nullable()->after('mrp');
        });
        
        // Restore images from product_images back to product_variations
        $images = DB::table('product_images')->get();
        
        foreach ($images as $image) {
            DB::table('product_variations')
                ->where('id', $image->variation_id)
                ->update(['image' => $image->image]);
        }
    }
};
