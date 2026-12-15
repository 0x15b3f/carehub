<?php

namespace App\Policies;

use App\Models\Review;

/** ملكية التقييم: العميل الذي كتبه. */
class ReviewPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
