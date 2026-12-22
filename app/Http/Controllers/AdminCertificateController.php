<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AdminCertificateController extends Controller
{
    public function download(User $user)
    {
        Gate::authorize('update', $user);
        $path = $user->certificate_path;
        $disk = Storage::disk('local');
        abort_unless($user->needsApproval() && $path && $disk->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION);

        return $disk->download($path, 'certificate-' . $user->public_id . '.' . $extension, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
