<?php

namespace App\Policies;

use App\Models\CustomerFavorite;

/** ملكية المفضلة: العميل صاحبها. */
class CustomerFavoritePolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['customer'];
}
