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
        Schema::create('ai_agent_drinks', function (Blueprint $table) {
            $table->id();
            $table->string('drink_name')->nullable();
            $table->text('ingredients')->nullable();
            $table->string('name')->nullable();
            $table->string('name_en')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->string('taste')->nullable();
            $table->string('temperature')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->boolean('is_approved')->default(false);
            $table->text('approval_notes')->nullable();
            $table->boolean('status')->default(true);
            $table->decimal('price', 10, 2)->default(0);
            $table->string('image')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->integer('prepare_time')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_agent_drinks');
    }
};
