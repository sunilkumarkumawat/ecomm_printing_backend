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
        Schema::create('product_mockup_variants', function (Blueprint $table) {
            $table->id();
            $table->string('mockup_id'); // Changed from unsignedBigInteger to string
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->string('variant_name'); // Color name like "Red", "Blue"
            $table->string('variant_color_hex')->nullable(); // Color hex code
            $table->string('size'); // Size like "S", "M", "L", "XL"
            $table->integer('quantity')->default(1); // Quantity for this size
            $table->timestamps();

            // Add indexes for better performance
            $table->index('mockup_id');
            $table->index('product_id');
            $table->index('variation_id');
            
            // Add foreign key constraints if needed
            // $table->foreign('mockup_id')->references('id')->on('product_mockups')->onDelete('cascade');
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_mockup_variants');
    }
};
