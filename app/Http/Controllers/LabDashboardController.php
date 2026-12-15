<?php

namespace App\Http\Controllers;

use App\Models\LabBooking;
use App\Models\LabResult;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * لوحة المعمل: تأكيد الحجز، تسجيل سحب العينة، رفض الحجز، وإصدار النتيجة.
 * كل إجراء يمر على سياسة الملكية، فلا يغيّر المعمل إلا حجوزاته.
 */
class LabDashboardController extends Controller
{
    public function updateStatus(Request $request, LabBooking $booking)
    {
        Gate::authorize('update', $booking);

        $data = $request->validate([
            'status' => ['required', Rule::in(['تم تأكيد الحجز', 'تم سحب العينة', 'مرفوض'])],
        ], [], ['status' => 'حالة الحجز']);

        $booking->update(['status' => $data['status']]);

        if ($booking->customer_id) {
            $this->notify($booking->customer_id, 'تحديث حجز التحليل', 'حجزك ' . $booking->booking_code . ' أصبح: ' . $data['status'] . '.', $booking->booking_code);
        }

        return back()->with('status', 'تم تحديث حجز ' . $booking->booking_code . ' إلى: ' . $data['status']);
    }

    public function publishResult(Request $request, LabBooking $booking)
    {
        Gate::authorize('update', $booking);

        $data = $request->validate([
            'test_name' => ['required', 'string', 'max:180'],
            'result_text' => ['required', 'string', 'max:5000'],
            'result_date' => ['required', 'date'],
        ], [], [
            'test_name' => 'اسم التحليل',
            'result_text' => 'نص النتيجة',
            'result_date' => 'تاريخ النتيجة',
        ]);

        $result = LabResult::create([
            'result_code' => 'RES-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -5)),
            'lab_booking_id' => $booking->id,
            'lab_user_id' => $booking->lab_user_id,
            'customer_id' => $booking->customer_id,
            'test_name' => $data['test_name'],
            'result_text' => $data['result_text'],
            'result_date' => $data['result_date'],
            'entered_by' => $request->user()->id,
        ]);

        $booking->update(['status' => 'مكتمل']);

        if ($booking->customer_id) {
            $this->notify($booking->customer_id, 'صدرت نتيجة تحليلك', 'نتيجة حجز ' . $booking->booking_code . ' صدرت، ويمكنك مشاهدتها من صفحة نتائج التحاليل.', $booking->booking_code);
        }

        return back()->with('status', 'تم إصدار النتيجة ' . $result->result_code . ' وإغلاق الحجز ' . $booking->booking_code . '.');
    }

    private function notify(int $userId, string $title, string $body, string $code): void
    {
        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'related_type' => 'lab',
            'related_code' => $code,
        ]);
    }
}
