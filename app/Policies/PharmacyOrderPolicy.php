<?php

namespace App\Policies;

use App\Models\PharmacyOrder;

/** ملكية طلب الدواء: العميل صاحب الطلب أو الصيدلية المسند إليها. */
class PharmacyOrderPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id', 'pharmacy_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
