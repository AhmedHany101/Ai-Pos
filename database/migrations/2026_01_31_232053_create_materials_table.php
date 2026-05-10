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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('name_en')->nullable();
            $table->unsignedBigInteger('measurment_unit_id')->nullable();
            $table->decimal('cost_price_per_unit', 10, 2)->default(0);
            $table->boolean('status')->default(true);
            $table->foreign('measurment_unit_id')->references('id')->on('measurment_units')->onDelete('set null');
            $table->decimal('stock_quantity', 15, 4)->default(0);
            $table->decimal('max_usage_per_product', 15, 4)->default(0);
            $table->decimal('min_stock_threshold', 15, 4)->default(0);
            $table->json('keywords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
