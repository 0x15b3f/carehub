<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\PharmacyOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * لوحة الصيدلية: قبول الطلب، تحديد الإجمالي والتوصيل، تسجيل التسليم، أو الرفض.
 * كل إجراء يمر على سياسة الملكية، فلا تلمس الصيدلية إلا طلباتها.
 */
class PharmacyDashboardController extends Controller
{
    public function updateStatus(Request $request, PharmacyOrder $order)
    {
        Gate::authorize('update', $order);

        $data = $request->validate([
            'status' => ['required', Rule::in(['قيد التجهيز', 'تم التسليم', 'مرفوض'])],
        ], [], ['status' => 'حالة الطلب']);

        $order->update(['status' => $data['status']]);

        if ($order->customer_id) {
            $this->notify($order->customer_id, 'تحديث طلب الدواء', 'طلبك ' . $order->order_code . ' أصبح: ' . $data['status'] . '.', $order->order_code);
        }

        return back()->with('status', 'تم تحديث طلب ' . $order->order_code . ' إلى: ' . $data['status']);
    }

    public function setTotal(Request $request, PharmacyOrder $order)
    {
        Gate::authorize('update', $order);

        $data = $request->validate([
            'total_amount' => ['required', 'numeric', 'min:0', 'max:999999'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0', 'max:99999'],
        ], [], [
            'total_amount' => 'إجمالي الطلب',
            'delivery_fee' => 'رسوم التوصيل',
        ]);

        $order->update([
            'total_amount' => $data['total_amount'],
            'delivery_fee' => $data['delivery_fee'] ?? null,
        ]);

        if ($order->customer_id) {
            $this->notify(
                $order->customer_id,
                'تحديد قيمة طلب الدواء',
                'حدّدت الصيدلية قيمة طلبك ' . $order->order_code . ': ' . $order->total_amount . ' ج.م'
                    . ($order->delivery_fee ? ' + ' . $order->delivery_fee . ' ج.م توصيل' : '') . '.',
                $order->order_code
            );
        }

        return back()->with('status', 'تم تحديد قيمة الطلب ' . $order->order_code . '.');
    }

    private function notify(int $userId, string $title, string $body, string $code): void
    {
        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'related_type' => 'pharmacy',
            'related_code' => $code,
        ]);
    }
}
