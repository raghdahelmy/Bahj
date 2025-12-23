<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // 🔹 المستخدم اللي دفع
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 🔹 الأعمدة الخاصة بكل نوع دفع
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->unsignedBigInteger('trip_subscription_id')->nullable();
            $table->unsignedBigInteger('rental_booking_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();

            // 🔹 بيانات الدفع العامة
            $table->string('gateway')->index();        // edfapay, stripe, paypal ...
            $table->string('payment_id')->nullable()->unique(); // ID من البوابة
            $table->string('gateway_reference')->nullable()->index(); // رقم العملية من بوابة الدفع
            $table->string('status')->default('pending')->index(); // pending / success / failed
            $table->decimal('amount', 15, 2)->unsigned();
            $table->string('currency', 10)->default('EGP');
            $table->json('meta')->nullable();          // تفاصيل من البوابة
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

         
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
