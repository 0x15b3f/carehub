<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $table = 'complaints';

    /** حالات الشكوى كما في مخطط V7.7 مع أسمائها بالعربية. */
    public const STATUSES = [
        'new' => 'جديدة',
        'under_review' => 'قيد المراجعة',
        'answered' => 'تم الرد',
        'closed' => 'مغلقة',
    ];

    protected $fillable = [
        'complaint_code','customer_id','related_service_booking_id','related_lab_booking_id','related_pharmacy_order_id','complaint_type','details','status','response','handled_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
