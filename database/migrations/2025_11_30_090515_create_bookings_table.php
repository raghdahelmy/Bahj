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
       Schema::create('bookings', function (Blueprint $table) {
    $table->id();

    // الربط بالفعالية
    $table->foreignId('meetup_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    // بيانات الحجز
    $table->string('beneficiary_name');
    $table->integer('age');
    $table->string('national_id');

    $table->boolean('has_disease')->default(false);
    $table->boolean('needs_companion')->default(false);

    $table->string('phone')->nullable();
    $table->string('address')->nullable();  // العنوان التفصيلي

    $table->string('source')->nullable(); // من أين سمعت عن الإعلان؟
    $table->text('notes')->nullable();

    // حالة الحجز
    $table->enum('status', ['pending', 'confirmed','rejected', 'cancelled'])->default('pending');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
