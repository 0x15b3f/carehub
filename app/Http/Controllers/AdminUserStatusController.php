<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * اعتماد أو رفض أو إيقاف حساب من لوحة الإدارة، مع سبب مكتوب إلزامي عند الرفض
 * وإشعار داخلي للمستخدم يوضح الحالة والسبب.
 */
class AdminUserStatusController extends Controller
{
    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'suspended', 'active'])],
            'rejection_reason' => ['nullable', 'string', 'max:500', 'required_if:status,rejected'],
        ], [], [
            'status' => 'حالة الحساب',
            'rejection_reason' => 'سبب الرفض',
        ]);

        $reason = trim((string) ($data['rejection_reason'] ?? ''));
        $status = $data['status'];

        $user->update([
            'status' => $status,
            'rejection_reason' => in_array($status, ['rejected', 'suspended'], true) ? ($reason !== '' ? $reason : null) : null,
        ]);

        $message = match ($status) {
            'approved', 'active' => 'تم اعتماد حسابك. يمكنك الآن تسجيل الدخول واستخدام لوحة حسابك.',
            'rejected' => 'تم رفض حسابك بعد المراجعة. تواصل مع إدارة CareHub.',
            'suspended' => 'تم إيقاف حسابك مؤقتًا. تواصل مع إدارة CareHub.',
        };

        if ($reason !== '' && in_array($status, ['rejected', 'suspended'], true)) {
            $message .= ' السبب: ' . $reason;
        }

        Notification::create([
            'user_id' => $user->id,
            'title' => 'تحديث حالة الحساب',
            'body' => $message,
            'related_type' => 'account',
            'related_code' => $user->public_id,
        ]);

        return back()->with('status', 'تم تحديث حالة ' . $user->full_name . ' إلى: ' . $user->fresh()->statusLabel());
    }
}
