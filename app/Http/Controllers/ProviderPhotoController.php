<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProviderPhotoController extends Controller
{
    /** يعرض صورة مقدم الخدمة بعد اعتماد حسابه فقط (الملف مخزّن خارج المجلد العام). */
    public function show(User $user)
    {
        abort_unless($user->role === 'provider', 404);
        abort_unless(in_array($user->status, ['approved', 'active'], true), 404);
        abort_unless($user->photo_path && Storage::disk('local')->exists($user->photo_path), 404);

        return Storage::disk('local')->response($user->photo_path);
    }
}
