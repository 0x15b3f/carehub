<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    /** نفس متغيرات صفحة الدخول (القائمة النشطة) لأن القالب يحتاجها. */
    private function pageVars(): array
    {
        return [
            'nav' => config('carehub.navs.'.config('carehub.pages.login.nav'), []),
            'active' => null,
        ];
    }

    public function showForgot()
    {
        return view('auth.forgot', $this->pageVars());
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']], [], ['email' => 'البريد الإلكتروني']);
        $user = User::where('email', mb_strtolower(trim($data['email'])))->first();

        if (! $user) {
            return back()->withInput()->withErrors(['email' => 'هذا البريد غير مسجل في CareHub.']);
        }

        // توكن عشوائي يُخزَّن مُشفَّرًا في password_reset_tokens، صالح ٦٠ دقيقة ولمرة واحدة.
        $token = Password::broker()->createToken($user);
        $url = route('password.reset', ['token' => $token, 'email' => $user->email]);

        $mailed = false;
        if ($this->mailIsConfigured()) {
            try {
                Notification::route('mail', $user->email)
                    ->notify(new ResetPasswordLink($url, $user->full_name));
                $mailed = true;
            } catch (\Throwable $e) {
                Log::error('تعذر إرسال بريد إعادة تعيين كلمة المرور', [
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (! $mailed) {
            Log::warning('رابط إعادة تعيين كلمة المرور (البريد غير مهيأ أو فشل الإرسال)', [
                'email' => $user->email,
                'url' => $url,
                'expires_in_minutes' => config('auth.passwords.users.expire'),
            ]);
        }

        $devLink = (! $mailed && app()->environment('local')) ? $url : null;

        return back()
            ->with('status', $mailed
                ? 'أرسلنا رابط إعادة تعيين كلمة المرور إلى بريدك. الرابط صالح ٦٠ دقيقة ولمرة واحدة.'
                : 'تم إنشاء رابط إعادة التعيين. لا يوجد بريد مهيأ على هذا الخادم، لذلك سُجّل الرابط في السجل: storage/logs/laravel.log')
            ->with('dev_link', $devLink);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', $this->pageVars() + ['token' => $token, 'email' => $request->query('email', '')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ], ['email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور']);

        $status = Password::broker()->reset(
            [
                'email' => mb_strtolower(trim($data['email'])),
                'token' => $data['token'],
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
            ],
            function (User $user, string $password) {
                $user->forceFill(['password_hash' => Hash::make($password)])->save();

                // إبطال أي توكن آخر معلق لنفس البريد حتى لا يعمل رابط قديم بعد التغيير.
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => $status === Password::INVALID_TOKEN
                    ? 'رابط إعادة التعيين غير صالح أو مستخدم من قبل. اطلب رابطًا جديدًا.'
                    : 'تعذر إعادة تعيين كلمة المرور. تأكد من البريد والرابط ثم حاول مرة أخرى.',
            ]);
        }

        return redirect()->route('login')->with('status', 'تم تعيين كلمة المرور الجديدة. سجل الدخول بها.');
    }

    private function mailIsConfigured(): bool
    {
        $mailer = config('mail.default');

        return filled($mailer) && ! in_array($mailer, ['log', 'array'], true);
    }
}
