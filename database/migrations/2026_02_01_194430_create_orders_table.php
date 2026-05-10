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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->enum('order_type',['delivery','takeaway','tables']);
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('set null');
            $table->unsignedBigInteger('table_id')->nullable();
            $table->foreign('table_id')->references('id')->on('tables')->onDelete('set null');
            $table->unsignedBigInteger('captain_order_id')->nullable();
            $table->foreign('captain_order_id')->references('id')->on('users')->onDelete('set null');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
           
            $table->unsignedBigInteger('delivery_id')->nullable();
            $table->foreign('delivery_id')->references('id')->on('users')->onDelete('set null');
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('status',['pending','finished','canceled','underway','out_of_preparation','delivered','under_review'])->default('pending');
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->date('date')->nullable();
            $table->integer('daily_increment')->nullable();
            $table->integer('monthly_increment')->nullable();
            $table->integer('general_increment')->nullable();

            $table->boolean('is_client_order')->default(0);


            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
