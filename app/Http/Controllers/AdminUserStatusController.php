<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserStatusController extends Controller
{
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'suspended', 'active'])],
        ]);

        $user->update(['status' => $data['status']]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'تحديث حالة الحساب',
            'body' => match ($data['status']) {
                'approved', 'active' => 'تم اعتماد حسابك. يمكنك الآن تسجيل الدخول واستخدام لوحة حسابك.',
                'rejected' => 'تم رفض حسابك بعد المراجعة. تواصل مع إدارة CareHub.',
                'suspended' => 'تم إيقاف حسابك مؤقتًا. تواصل مع إدارة CareHub.',
            },
            'related_type' => 'account',
            'related_code' => $user->public_id,
        ]);

        return back()->with('status', 'تم تحديث حالة ' . $user->full_name . ' إلى: ' . $user->fresh()->statusLabel());
    }
}
