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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('type_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->json('img')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity')->default(1); 
            $table->text('description')->nullable();
            $table->string('feature')->nullable();

            $table->enum('age_type', [
                '3-6',
                '7-10',
                '11-14',
                '+15'
            ])->nullable();

            $table->enum('level', [
                'beginner',
                'intermediate',
                'advanced'
            ])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
