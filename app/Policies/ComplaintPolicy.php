<?php

namespace App\Policies;

use App\Models\Complaint;

/** ملكية الشكوى: العميل الذي قدّمها. */
class ComplaintPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
