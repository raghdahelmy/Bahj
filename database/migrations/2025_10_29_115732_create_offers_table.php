<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('discount', 8, 2)->nullable(); // نسبة الخصم أو القيمة
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();

            // ✅ عمود الصورة
            $table->string('image')->nullable();

            // Polymorphic columns
            $table->unsignedBigInteger('offerable_id');
            $table->string('offerable_type');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
