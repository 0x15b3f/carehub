<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * حقول الطلب التي تحتاجها إدارة الطلبات (إضافة فقط):
 * - طريقة الدفع: كامل أو مقدم، وقيمة المقدم.
 * - توقيت الدفع المطلوب: الآن أو لاحقًا. يبقى وقت السداد فارغًا دون تأكيد مستقل.
 * - وصف العيب ومقاسه، لأن الطلب ليس وصفًا مكتوبًا فقط.
 * - جدول صور إثبات للطلب، بحد أدنى أربع صور على مستوى التحقق.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_bookings', function (Blueprint $table) {
            $table->enum('payment_type', ['full', 'deposit'])->nullable()->after('price');
            $table->decimal('deposit_amount', 10, 2)->nullable()->after('payment_type');
            $table->enum('payment_timing', ['now', 'later'])->nullable()->after('deposit_amount');
            $table->dateTime('paid_at')->nullable()->after('payment_timing');
            $table->text('defect_description')->nullable()->after('paid_at');
            $table->string('defect_size', 60)->nullable()->after('defect_description');
        });

        Schema::create('booking_photos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_booking_id');
            $table->string('path', 500);
            $table->unsignedTinyInteger('sort')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('service_booking_id', 'fk_booking_photo_booking')->references('id')->on('service_bookings')->cascadeOnDelete();
            $table->index('service_booking_id', 'idx_booking_photos_booking');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_photos');

        Schema::table('service_bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'deposit_amount', 'payment_timing', 'paid_at', 'defect_description', 'defect_size']);
        });
    }
};
