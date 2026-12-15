<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * الرد على شكاوى العملاء وتغيير حالتها من لوحة الإدارة،
 * مع إشعار العميل بالرد وتسجيل التغيير في سجل الحالات.
 */
class AdminComplaintController extends Controller
{
    public function reply(Request $request, Complaint $complaint)
    {
        Gate::authorize('update', $complaint);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Complaint::STATUSES))],
            'response' => ['nullable', 'string', 'max:2000', 'required_if:status,answered'],
        ], [], [
            'status' => 'حالة الشكوى',
            'response' => 'رد الإدارة',
        ]);

        $old = $complaint->status;

        $complaint->update([
            'status' => $data['status'],
            'response' => $data['response'] ?? $complaint->response,
            'handled_by' => $request->user()->id,
        ]);

        DB::table('booking_status_history')->insert([
            'entity_type' => 'complaint',
            'entity_id' => $complaint->id,
            'old_status' => $old,
            'new_status' => $data['status'],
            'changed_by' => $request->user()->id,
            'note' => 'متابعة من لوحة الإدارة',
            'created_at' => now(),
        ]);

        if ($complaint->customer_id) {
            Notification::create([
                'user_id' => $complaint->customer_id,
                'title' => 'تحديث على شكواك',
                'body' => trim('شكواك ' . $complaint->complaint_code . ' أصبحت: ' . $complaint->statusLabel() . '.'
                    . (! empty($data['response']) ? ' رد الإدارة: ' . $data['response'] : '')),
                'related_type' => 'complaint',
                'related_code' => $complaint->complaint_code,
            ]);
        }

        return back()->with('status', 'تم تحديث الشكوى ' . $complaint->complaint_code . '.');
    }
}
