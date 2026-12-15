<?php

namespace App\Policies;

use App\Models\EmergencyRequest;

/** ملكية الطلب الطارئ: العميل صاحبه أو الجهة المسند إليها. */
class EmergencyRequestPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id', 'assigned_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
