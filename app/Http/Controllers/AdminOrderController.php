<?php

namespace App\Http\Controllers;

use App\Models\LabBooking;
use App\Models\Notification;
use App\Models\PharmacyOrder;
use App\Models\ServiceBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * تغيير حالة الطلبات من لوحة الإدارة: طلبات الخدمات، حجوزات التحاليل، وطلبات الأدوية.
 * كل تغيير يُسجَّل في booking_status_history ويُرسل إشعارًا للعميل صاحب الطلب.
 */
class AdminOrderController extends Controller
{
    /** أسماء أنواع الطلبات كما تظهر في لوحة الإدارة. */
    public const TYPE_LABELS = [
        'service' => 'طلبات الخدمات',
        'lab' => 'حجوزات التحاليل',
        'pharmacy' => 'طلبات الأدوية',
    ];

    /** أنواع الطلبات: الموديل، عمود رقم الطلب، عمود وصف الطلب، والحالات المسموحة. */
    public const TYPES = [
        'service' => [
            'model' => ServiceBooking::class,
            'code' => 'booking_code',
            'label' => 'service_name_snapshot',
            'history' => 'service',
            'statuses' => ['بانتظار موافقة مقدم الخدمة', 'قيد التنفيذ', 'مكتمل', 'مرفوض'],
        ],
        'lab' => [
            'model' => LabBooking::class,
            'code' => 'booking_code',
            'label' => 'service_type',
            'history' => 'lab',
            'statuses' => ['بانتظار تأكيد المعمل', 'تم تأكيد الحجز', 'تم سحب العينة', 'مكتمل', 'مرفوض'],
        ],
        'pharmacy' => [
            'model' => PharmacyOrder::class,
            'code' => 'order_code',
            'label' => 'patient_name',
            'history' => 'pharmacy',
            'statuses' => ['طلب جديد - بانتظار مراجعة الصيدلية', 'قيد التجهيز', 'تم التسليم', 'مرفوض'],
        ],
    ];

    public function updateStatus(Request $request, string $type, int $id)
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        $config = self::TYPES[$type];
        $class = $config['model'];
        $order = $class::findOrFail($id);

        Gate::authorize('update', $order);

        $data = $request->validate([
            'status' => ['required', Rule::in($config['statuses'])],
        ], [], ['status' => 'حالة الطلب']);

        $old = $order->status;
        $order->update(['status' => $data['status']]);

        DB::table('booking_status_history')->insert([
            'entity_type' => $config['history'],
            'entity_id' => $order->id,
            'old_status' => $old,
            'new_status' => $data['status'],
            'changed_by' => $request->user()->id,
            'note' => 'تغيير من لوحة الإدارة',
            'created_at' => now(),
        ]);

        if ($order->customer_id) {
            Notification::create([
                'user_id' => $order->customer_id,
                'title' => 'تحديث حالة الطلب',
                'body' => 'طلبك ' . $order->{$config['code']} . ' أصبح: ' . $data['status'] . '.',
                'related_type' => $config['history'],
                'related_code' => $order->{$config['code']},
            ]);
        }

        return back()->with('status', 'تم تحديث حالة الطلب ' . $order->{$config['code']} . ' إلى: ' . $data['status']);
    }
}
