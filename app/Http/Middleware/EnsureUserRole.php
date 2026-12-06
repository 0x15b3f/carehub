<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** يسمح بالوصول لدور أو أكثر، ويمنع الحسابات غير المعتمدة أو الموقوفة. */
class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect('/login')->with('error', 'سجّل الدخول أولاً للوصول إلى هذه الصفحة.');
        }

        if ($roles && ! in_array($user->role, $roles, true)) {
            abort(403, 'هذه الصفحة غير متاحة لنوع حسابك.');
        }

        if (! $user->canLogin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->with('error', 'حسابك غير معتمد أو غير نشط، ولا يمكن الدخول بهذه الصلاحية.');
        }

        return $next($request);
    }
}
