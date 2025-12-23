<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->unsignedBigInteger('wishable_id');
            $table->string('wishable_type');
            
            $table->timestamps();

            // ضمان عدم تكرار نفس العنصر لنفس المستخدم
            $table->unique(['user_id', 'wishable_id', 'wishable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
