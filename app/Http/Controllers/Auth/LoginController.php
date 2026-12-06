<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public const ROLE_HOME = [
        'customer' => '/pages/customer-dashboard',
        'provider' => '/pages/provider-dashboard',
        'lab' => '/pages/lab-dashboard',
        'pharmacy' => '/pages/pharmacy-dashboard',
        'admin' => '/pages/admin-dashboard',
    ];

    public function show()
    {
        if (auth()->check()) {
            return redirect(self::ROLE_HOME[auth()->user()->role] ?? '/');
        }

        return view('auth.login', [
            'nav' => config('carehub.navs.' . config('carehub.pages.login.nav'), []),
            'active' => null,
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:customer,provider,lab,pharmacy,admin'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string'],
        ]);

        $key = 'login:' . mb_strtolower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'محاولات دخول كثيرة. انتظر دقيقة ثم حاول مرة أخرى.',
            ]);
        }

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], false)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->role !== $data['role']) {
            Auth::logout();

            throw ValidationException::withMessages([
                'role' => 'نوع الحساب المختار لا يطابق نوع هذا الحساب.',
            ]);
        }

        if ($user->status === 'pending') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'حسابك قيد المراجعة من الإدارة، ولا يمكن تسجيل الدخول قبل الاعتماد.',
            ]);
        }

        if ($user->status === 'rejected') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'تم رفض هذا الحساب. تواصل مع إدارة CareHub للمراجعة.',
            ]);
        }

        if ($user->status === 'suspended') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'هذا الحساب موقوف حاليًا. تواصل مع إدارة CareHub.',
            ]);
        }

        return redirect()->intended(self::ROLE_HOME[$user->role] ?? '/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'تم تسجيل الخروج بنجاح.');
    }
}
