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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->decimal('service', 20, 2)->default(0);
            $table->decimal('delivery_service', 20, 2)->default(0);
            $table->decimal('tax', 20, 2)->default(0);
            $table->decimal('discount', 20, 2)->default(0);
            $table->decimal('service_ratio', 20, 2)->default(0);
            $table->decimal('delivery_service_ratio', 20, 2)->default(0);
            $table->decimal('tax_ratio', 20, 2)->default(0);
            $table->decimal('discount_ratio', 20, 2)->default(0);
            $table->decimal('sub_total', 20, 2)->default(0);
            $table->decimal('total_amount', 20, 2)->default(0);
            $table->date('date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
