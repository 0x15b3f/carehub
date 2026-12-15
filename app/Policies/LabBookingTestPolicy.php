<?php

namespace App\Policies;

use App\Models\LabBookingTest;

/** ملكية تحليل داخل الحجز: تتبع ملكية حجز التحليل. */
class LabBookingTestPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = [];

    protected array $parentChecks = [['table' => 'lab_bookings', 'foreign_key' => 'lab_booking_id', 'owner_columns' => ['customer_id', 'lab_user_id']]];

    protected array $createRoles = ['customer', 'lab'];
}
