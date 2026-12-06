<?php

use Illuminate\Support\Carbon;

if (! function_exists('ch_date')) {
    /** تنسيق تاريخ سواء جاء من Eloquent (Carbon) أو من استعلام مباشر (نص). */
    function ch_date(mixed $value, string $format = 'Y-m-d'): string
    {
        if (! $value) {
            return '—';
        }

        try {
            return $value instanceof \DateTimeInterface
                ? $value->format($format)
                : Carbon::parse($value)->format($format);
        } catch (\Throwable) {
            return '—';
        }
    }
}
