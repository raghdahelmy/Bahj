<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('meetups', function (Blueprint $table) {
            $table->id();

            // ========== المعلومات الأساسية ==========
            $table->string('name'); // اسم الفعالية
            $table->text('description'); // وصف الفعالية
            $table->json('features')->nullable(); // قائمة المزايا
            $table->string('image')->nullable(); // صورة الغلاف

            // ========== تفاصيل الفعالية ==========
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location');
            $table->integer('duration_hours')->nullable(); // المدة بالساعات
            $table->integer('capacity')->nullable();
            $table->enum('age_type', ['3-6', '7-10', '11-14', '+15'])->nullable();
            $table->enum('type',["صيف بهج", "خريف بهج", "صقيع بهج","يوم المرح","سائر بهج", "فتيات بهج"])->nullable();

            // ========== التذاكر والأسعار ==========
            $table->string('ticket_type');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('total_tickets');
            $table->integer('booked_tickets')->default(0);

            // ========== الإعدادات ==========
            $table->boolean('show_remaining_seats')->default(true); // إظهار المقاعد
            $table->boolean('allow_cancellation')->default(true);
            $table->text('cancellation_policy')->nullable();

            // ========== حالة الفعالية ==========
            $table->enum('status', ['draft', 'published'])->default('draft');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetups');
    }
};
