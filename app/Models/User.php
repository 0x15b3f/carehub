<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * جدول users في مخطط CareHub V7.7: كلمة المرور في password_hash.
 */
class User extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'users';

    /** أنواع الحسابات وأسماؤها بالعربية. */
    public const ROLES = [
        'customer' => 'عميل',
        'provider' => 'مقدم خدمة',
        'lab' => 'معمل طبي',
        'pharmacy' => 'صيدلية',
        'admin' => 'إدارة',
    ];

    /** حالات الحساب وأسماؤها بالعربية. */
    public const STATUSES = [
        'pending' => 'قيد المراجعة',
        'approved' => 'معتمد',
        'active' => 'نشط',
        'suspended' => 'موقوف',
        'rejected' => 'مرفوض',
    ];

    protected $fillable = [
        'public_id', 'full_name', 'email', 'phone', 'password_hash', 'role', 'status',
        'gender', 'governorate', 'city', 'area', 'address', 'photo_path', 'certificate_path', 'rejection_reason',
    ];

    protected $hidden = ['password_hash', 'certificate_path'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /** Laravel يقرأ كلمة المرور من هنا بدل العمود الافتراضي password. */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /** اسم عمود كلمة المرور، حتى لا يحاول Laravel إعادة التشفير في عمود password غير الموجود. */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    public function providerProfile(): HasOne
    {
        return $this->hasOne(ProviderProfile::class, 'user_id');
    }

    public function labProfile(): HasOne
    {
        return $this->hasOne(LabProfile::class, 'user_id');
    }

    public function pharmacyProfile(): HasOne
    {
        return $this->hasOne(PharmacyProfile::class, 'user_id');
    }

    /** الحسابات المسموح لها بالدخول. */
    public function canLogin(): bool
    {
        return in_array($this->status, ['active', 'approved'], true);
    }

    public function needsApproval(): bool
    {
        return in_array($this->role, ['provider', 'lab', 'pharmacy'], true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function genderLabel(): string
    {
        return [
            'male' => 'ذكر',
            'female' => 'أنثى',
            'other' => 'آخر',
            'not_specified' => 'غير محدد',
        ][$this->gender] ?? 'غير محدد';
    }
}
