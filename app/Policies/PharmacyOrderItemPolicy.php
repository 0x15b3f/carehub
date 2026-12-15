<?php

namespace App\Policies;

use App\Models\PharmacyOrderItem;

/** ملكية بند الطلب: تتبع ملكية طلب الدواء نفسه. */
class PharmacyOrderItemPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = [];

    protected array $parentChecks = [['table' => 'pharmacy_orders', 'foreign_key' => 'pharmacy_order_id', 'owner_columns' => ['customer_id', 'pharmacy_user_id']]];

    protected array $createRoles = ['pharmacy'];
}
