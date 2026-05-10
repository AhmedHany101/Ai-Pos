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
        Schema::create('ai_agent_drink_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('drink_id')->nullable();
            $table->string('material_id')->nullable();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->foreign('drink_id')->references('id')->on('ai_agent_drinks')->onDelete('cascade');
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_agent_drink_materials');
    }
};
