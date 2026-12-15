<?php

namespace App\Policies;

use App\Models\ProviderAvailability;

/** ملكية موعد الإتاحة: مقدم الخدمة صاحبه. */
class ProviderAvailabilityPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['provider_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['provider'];
}
