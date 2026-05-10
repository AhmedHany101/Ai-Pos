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
        Schema::create('kitchen_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->cascadeOnDelete();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // الشيف

            $table->time('received_at')->nullable();   // وقت الاستلام
            $table->time('finished_at')->nullable();   // وقت التسليم

            $table->integer('duration_minutes')->default(0);

            $table->integer('quantity')->default(1); // عدد العناصر

            $table->date('date')->index(); // مهم للتقارير

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kitchen_logs');
    }
};
