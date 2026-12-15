<?php

namespace App\Policies;

use App\Models\LabBooking;

/** ملكية حجز التحليل: العميل صاحب الحجز أو المعمل المسند إليه. */
class LabBookingPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id', 'lab_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
