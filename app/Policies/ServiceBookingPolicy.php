<?php

namespace App\Policies;

use App\Models\ServiceBooking;

/** ملكية حجز الخدمة: العميل صاحب الطلب أو مقدم الخدمة المسند إليه. */
class ServiceBookingPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id', 'provider_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
