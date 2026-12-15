<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * أعمدة إضافية لإدارة المستخدمين من لوحة الإدارة (إضافة فقط، بلا حذف أو تعديل لأعمدة قائمة):
 * - deleted_at: حذف ناعم بدل الحذف النهائي، فتبقى طلبات المستخدم وسجلاته مرتبطة به.
 * - rejection_reason: سبب الرفض أو الإيقاف، ليُحفظ مع الحالة ويظهر في إشعار المستخدم.
 *
 * ملاحظة: is_read و response و result_file_path موجودة أصلًا في مخطط V7.7، فلا تُضاف هنا.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('deleted_at')->nullable()->after('photo_path');
            $table->string('rejection_reason', 500)->nullable()->after('deleted_at');
            $table->index('deleted_at', 'idx_users_deleted_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_deleted_at');
            $table->dropColumn(['deleted_at', 'rejection_reason']);
        });
    }
};
