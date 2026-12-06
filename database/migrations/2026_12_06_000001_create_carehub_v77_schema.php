<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * مخطط CareHub V7.7 كما في ملف CAREHUB_V7_7_DATABASE.sql
 * نفس أسماء الجداول والأعمدة والأنواع والفهارس والعلاقات.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('public_id', 64)->unique();
            $table->string('full_name', 150);
            $table->string('email', 190)->unique();
            $table->string('phone', 20);
            $table->string('password_hash', 255);
            $table->enum('role', ['customer', 'provider', 'lab', 'pharmacy', 'admin'])->default('customer');
            $table->enum('status', ['pending', 'approved', 'active', 'suspended', 'rejected'])->default('active');
            $table->enum('gender', ['male', 'female', 'other', 'not_specified'])->nullable();
            $table->string('governorate', 80)->default('الدقهلية');
            $table->string('city', 100)->default('المنصورة');
            $table->string('area', 120)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('photo_path', 500)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->index(['role', 'status'], 'idx_users_role_status');
        });

        Schema::create('provider_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('service_name', 180);
            $table->string('service_category', 120);
            $table->string('qualification', 180)->nullable();
            $table->string('university', 180)->nullable();
            $table->unsignedSmallInteger('experience_years')->default(0);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('price_unit', 40)->nullable();
            $table->text('bio')->nullable();
            $table->text('certificates')->nullable();
            $table->boolean('verified')->default(false);
            $table->boolean('is_available')->default(true);
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->foreign('user_id', 'fk_provider_user')->references('id')->on('users')->cascadeOnDelete();
            $table->index(['service_category', 'is_available', 'verified'], 'idx_provider_category_available');
        });

        Schema::create('lab_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('organization_name', 180);
            $table->string('license_number', 100)->nullable();
            $table->string('lab_address', 255);
            $table->string('governorate', 80)->default('الدقهلية');
            $table->string('city', 100)->default('المنصورة');
            $table->string('area', 120)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email', 190)->nullable();
            $table->text('service_description')->nullable();
            $table->boolean('home_visit_available')->default(true);
            $table->decimal('starting_price', 10, 2)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('user_id', 'fk_lab_profile_user')->references('id')->on('users')->cascadeOnDelete();
            $table->index(['is_verified', 'home_visit_available', 'city'], 'idx_lab_directory');
        });

        Schema::create('pharmacy_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('organization_name', 180);
            $table->string('license_number', 100)->nullable();
            $table->string('pharmacy_address', 255);
            $table->string('governorate', 80)->default('الدقهلية');
            $table->string('city', 100)->default('المنصورة');
            $table->string('area', 120)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email', 190)->nullable();
            $table->boolean('delivery_available')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('user_id', 'fk_pharmacy_profile_user')->references('id')->on('users')->cascadeOnDelete();
            $table->index(['is_verified', 'delivery_available', 'city'], 'idx_pharmacy_directory');
        });

        Schema::create('service_catalog', function (Blueprint $table) {
            $table->id();
            $table->string('service_name', 180);
            $table->string('category', 120);
            $table->text('description')->nullable();
            $table->decimal('default_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->index(['category', 'is_active'], 'idx_service_category_active');
        });

        Schema::create('provider_availability', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provider_user_id');
            $table->date('available_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('slot_status', ['available', 'reserved', 'blocked'])->default('available');
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('provider_user_id', 'fk_availability_provider')->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['provider_user_id', 'available_date', 'start_time'], 'uq_provider_slot');
            $table->index(['available_date', 'slot_status'], 'idx_availability_date');
        });

        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 64)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('provider_user_id')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->string('service_name_snapshot', 180);
            $table->string('customer_name', 150);
            $table->string('phone', 20);
            $table->string('governorate', 80);
            $table->string('city', 100);
            $table->string('area', 120)->nullable();
            $table->string('address', 255);
            $table->date('booking_date')->nullable();
            $table->time('booking_time')->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('price_unit', 40)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('بانتظار موافقة مقدم الخدمة');
            $table->unsignedBigInteger('last_rejected_by')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('customer_id', 'fk_service_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('provider_user_id', 'fk_service_provider')->references('id')->on('users')->nullOnDelete();
            $table->foreign('service_id', 'fk_service_catalog')->references('id')->on('service_catalog')->nullOnDelete();
            $table->foreign('last_rejected_by', 'fk_service_last_reject')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'created_at'], 'idx_service_customer');
            $table->index(['provider_user_id', 'status'], 'idx_service_provider_status');
            $table->index(['status', 'is_urgent', 'city', 'area'], 'idx_service_dispatch');
        });

        Schema::create('lab_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 64)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('lab_user_id')->nullable();
            $table->unsignedBigInteger('source_emergency_id')->nullable();
            $table->string('patient_name', 150);
            $table->string('phone', 20);
            $table->string('service_type', 120)->nullable();
            $table->string('address', 255);
            $table->string('governorate', 80)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('area', 120)->nullable();
            $table->date('appointment_date')->nullable();
            $table->time('appointment_time')->nullable();
            $table->string('status', 50)->default('بانتظار موافقة المعمل');
            $table->text('notes')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('customer_id', 'fk_lab_booking_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('lab_user_id', 'fk_lab_booking_lab')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'created_at'], 'idx_lab_booking_customer');
            $table->index(['lab_user_id', 'status'], 'idx_lab_booking_lab_status');
            $table->index(['status', 'lab_user_id', 'appointment_date'], 'idx_lab_booking_dispatch');
        });

        Schema::create('lab_booking_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lab_booking_id');
            $table->string('test_name', 180);
            $table->text('notes')->nullable();
            $table->foreign('lab_booking_id', 'fk_lab_test_booking')->references('id')->on('lab_bookings')->cascadeOnDelete();
            $table->index('test_name', 'idx_lab_test_name');
        });

        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->string('result_code', 64)->unique();
            $table->unsignedBigInteger('lab_booking_id');
            $table->unsignedBigInteger('lab_user_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('test_name', 180);
            $table->longText('result_text');
            $table->string('result_file_path', 500)->nullable();
            $table->date('result_date');
            $table->unsignedBigInteger('entered_by')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->unique('lab_booking_id', 'uq_one_result_per_booking');
            $table->foreign('lab_booking_id', 'fk_result_booking')->references('id')->on('lab_bookings')->cascadeOnDelete();
            $table->foreign('lab_user_id', 'fk_result_lab')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('customer_id', 'fk_result_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('entered_by', 'fk_result_entered_by')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'result_date'], 'idx_result_customer');
            $table->index(['lab_user_id', 'result_date'], 'idx_result_lab');
        });

        Schema::create('pharmacy_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 64)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('pharmacy_user_id')->nullable();
            $table->unsignedBigInteger('source_emergency_id')->nullable();
            $table->string('patient_name', 150);
            $table->string('phone', 20);
            $table->string('address', 255);
            $table->string('governorate', 80)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('area', 120)->nullable();
            $table->string('prescription_path', 500)->nullable();
            $table->string('status', 60)->default('طلب جديد - بانتظار مراجعة الصيدلية');
            $table->text('pharmacist_note')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('delivery_fee', 10, 2)->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('customer_id', 'fk_pharmacy_order_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('pharmacy_user_id', 'fk_pharmacy_order_pharmacy')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'created_at'], 'idx_pharmacy_order_customer');
            $table->index(['pharmacy_user_id', 'status'], 'idx_pharmacy_order_pharmacy_status');
            $table->index(['status', 'pharmacy_user_id', 'is_urgent'], 'idx_pharmacy_order_dispatch');
        });

        Schema::create('pharmacy_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pharmacy_order_id');
            $table->string('medicine_name', 180);
            $table->string('strength', 100)->nullable();
            $table->string('quantity', 80)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->foreign('pharmacy_order_id', 'fk_pharmacy_item_order')->references('id')->on('pharmacy_orders')->cascadeOnDelete();
        });

        Schema::create('emergency_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code', 64)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('service_type', 100);
            $table->enum('route_type', ['provider', 'lab', 'pharmacy']);
            $table->unsignedBigInteger('linked_service_booking_id')->nullable();
            $table->unsignedBigInteger('linked_lab_booking_id')->nullable();
            $table->unsignedBigInteger('linked_pharmacy_order_id')->nullable();
            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->string('full_name', 150);
            $table->string('phone', 20);
            $table->string('governorate', 80)->nullable();
            $table->string('city', 100);
            $table->string('area', 120)->nullable();
            $table->string('address', 255);
            $table->text('request_details')->nullable();
            $table->string('status', 60)->default('بانتظار مراجعة الجهة المختصة');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('customer_id', 'fk_emergency_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('assigned_user_id', 'fk_emergency_assignee')->references('id')->on('users')->nullOnDelete();
            $table->foreign('linked_service_booking_id', 'fk_emergency_service')->references('id')->on('service_bookings')->nullOnDelete();
            $table->foreign('linked_lab_booking_id', 'fk_emergency_lab')->references('id')->on('lab_bookings')->nullOnDelete();
            $table->foreign('linked_pharmacy_order_id', 'fk_emergency_pharmacy')->references('id')->on('pharmacy_orders')->nullOnDelete();
            $table->index(['request_code', 'phone'], 'idx_emergency_tracking');
            $table->index(['route_type', 'status', 'assigned_user_id'], 'idx_emergency_dispatch');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('provider_user_id')->nullable();
            $table->unsignedBigInteger('service_booking_id')->nullable();
            $table->unsignedBigInteger('lab_booking_id')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->unique('service_booking_id', 'uq_review_service');
            $table->unique('lab_booking_id', 'uq_review_lab');
            $table->foreign('customer_id', 'fk_review_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('provider_user_id', 'fk_review_provider')->references('id')->on('users')->nullOnDelete();
            $table->foreign('service_booking_id', 'fk_review_service')->references('id')->on('service_bookings')->cascadeOnDelete();
            $table->foreign('lab_booking_id', 'fk_review_lab')->references('id')->on('lab_bookings')->cascadeOnDelete();
            $table->index(['provider_user_id', 'created_at'], 'idx_reviews_provider');
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_code', 64)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('related_service_booking_id')->nullable();
            $table->unsignedBigInteger('related_lab_booking_id')->nullable();
            $table->unsignedBigInteger('related_pharmacy_order_id')->nullable();
            $table->string('complaint_type', 120);
            $table->text('details');
            $table->enum('status', ['new', 'under_review', 'answered', 'closed'])->default('new');
            $table->text('response')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('customer_id', 'fk_complaint_customer')->references('id')->on('users')->nullOnDelete();
            $table->foreign('related_service_booking_id', 'fk_complaint_service')->references('id')->on('service_bookings')->nullOnDelete();
            $table->foreign('related_lab_booking_id', 'fk_complaint_lab')->references('id')->on('lab_bookings')->nullOnDelete();
            $table->foreign('related_pharmacy_order_id', 'fk_complaint_pharmacy')->references('id')->on('pharmacy_orders')->nullOnDelete();
            $table->foreign('handled_by', 'fk_complaint_handler')->references('id')->on('users')->nullOnDelete();
            $table->index(['status', 'created_at'], 'idx_complaint_status');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->text('body');
            $table->string('related_type', 40)->nullable();
            $table->string('related_code', 64)->nullable();
            $table->boolean('is_read')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('user_id', 'fk_notification_user')->references('id')->on('users')->cascadeOnDelete();
            $table->index(['user_id', 'is_read', 'created_at'], 'idx_notifications_user_read');
        });

        Schema::create('customer_favorites', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('provider_user_id');
            $table->dateTime('created_at')->useCurrent();
            $table->primary(['customer_id', 'provider_user_id']);
            $table->foreign('customer_id', 'fk_favorite_customer')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('provider_user_id', 'fk_favorite_provider')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('booking_status_history', function (Blueprint $table) {
            $table->id();
            $table->enum('entity_type', ['service', 'lab', 'pharmacy', 'emergency', 'complaint']);
            $table->unsignedBigInteger('entity_id');
            $table->string('old_status', 60)->nullable();
            $table->string('new_status', 60);
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->text('note')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->foreign('changed_by', 'fk_status_changed_by')->references('id')->on('users')->nullOnDelete();
            $table->index(['entity_type', 'entity_id', 'created_at'], 'idx_status_history_entity');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE reviews ADD CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5)');
            DB::statement('ALTER TABLE reviews ADD CONSTRAINT chk_review_target CHECK ((service_booking_id IS NOT NULL AND lab_booking_id IS NULL) OR (service_booking_id IS NULL AND lab_booking_id IS NOT NULL))');
        }
    }

    public function down(): void
    {
        $tables = ['booking_status_history', 'customer_favorites', 'notifications', 'complaints', 'reviews',
            'emergency_requests', 'pharmacy_order_items', 'pharmacy_orders', 'lab_results', 'lab_booking_tests',
            'lab_bookings', 'service_bookings', 'provider_availability', 'service_catalog',
            'pharmacy_profiles', 'lab_profiles', 'provider_profiles', 'users'];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
