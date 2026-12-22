<?php

namespace App\Http\Controllers;

use App\Models\BookingPhoto;
use App\Models\ServiceBooking;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BookingPhotoController extends Controller
{
    public function show(BookingPhoto $photo)
    {
        Gate::authorize('view', ServiceBooking::findOrFail($photo->service_booking_id));

        $disk = Storage::disk('local');
        abort_unless($disk->exists($photo->path), 404);

        return $disk->response($photo->path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
