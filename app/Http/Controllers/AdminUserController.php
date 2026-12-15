<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * إدارة المستخدمين من لوحة الإدارة: تعديل بيانات أي مستخدم وتغيير نوعه وحالته،
 * إعادة تعيين كلمة المرور، والحذف الناعم.
 * كل إجراء يمر على سياسة الملكية (UserPolicy) قبل أي كتابة.
 */
class AdminUserController extends Controller
{
    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:5', 'max:150', 'regex:/^\S+\s+\S+/u'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other', 'not_specified'])],
            'governorate' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ], [], [
            'full_name' => 'الاسم بالكامل',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'role' => 'نوع الحساب',
            'status' => 'حالة الحساب',
            'governorate' => 'المحافظة',
            'city' => 'المدينة',
            'area' => 'المنطقة',
            'address' => 'العنوان',
            'rejection_reason' => 'سبب الرفض أو الإيقاف',
        ]);

        $isSelf = (int) $user->id === (int) $request->user()->id;

        if ($isSelf && ($data['role'] !== 'admin' || ! in_array($data['status'], ['active', 'approved'], true))) {
            return back()->with('error', 'لا يمكنك تغيير نوع حسابك أو إيقافه من هذه الصفحة.');
        }

        if ($user->role === 'admin' && $data['role'] !== 'admin' && $this->isLastAdmin($user)) {
            return back()->with('error', 'لا يمكن إزالة نوع الإدارة عن آخر حساب إدارة في المنصة.');
        }

        $roleChanged = $user->role !== $data['role'];
        $statusChanged = $user->status !== $data['status'];

        $user->update($data);

        if ($roleChanged || $statusChanged) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'تحديث بيانات الحساب',
                'body' => trim(implode(' ', array_filter([
                    $roleChanged ? 'تغيّر نوع حسابك إلى: ' . $user->roleLabel() . '.' : null,
                    $statusChanged ? 'حالتك الآن: ' . $user->statusLabel() . '.' : null,
                    $data['rejection_reason'] ?? null,
                ]))),
                'related_type' => 'account',
                'related_code' => $user->public_id,
            ]);
        }

        return back()->with('status', 'تم تحديث بيانات ' . $user->full_name . '.');
    }

    public function resetPassword(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:6', 'max:100'],
        ], [], ['password' => 'كلمة المرور الجديدة']);

        $user->forceFill(['password_hash' => Hash::make($data['password'])])->save();

        Notification::create([
            'user_id' => $user->id,
            'title' => 'تم تعيين كلمة مرور جديدة',
            'body' => 'عيّنت إدارة CareHub كلمة مرور جديدة لحسابك، استخدمها في الدخول القادم.',
            'related_type' => 'account',
            'related_code' => $user->public_id,
        ]);

        return back()->with('status', 'تم تعيين كلمة مرور جديدة لـ ' . $user->full_name . '.');
    }

    public function destroy(Request $request, User $user)
    {
        Gate::authorize('delete', $user);

        $name = $user->full_name;
        $user->delete();

        return redirect('/pages/admin-users')->with('status', 'تم حذف حساب ' . $name . ' حذفًا ناعمًا، وبقيت طلباته وسجلاته كما هي.');
    }

    private function isLastAdmin(User $user): bool
    {
        return User::where('role', 'admin')->whereKeyNot($user->getKey())->count() === 0;
    }
}
