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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            $table->decimal('quantity',10, 2)->default(0);
            $table->decimal('price',10, 2)->default(0);
            $table->decimal('total',10, 2)->default(0);
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->text('note')->nullable();
            $table->enum('status',['pending','finished','under_review','in_prepration'])->default('pending');
          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
