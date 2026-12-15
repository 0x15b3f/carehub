<?php

namespace App\Policies;

use App\Models\BookingStatusHistory;

/** سجل تغيّر الحالات: يُكتب من الإدارة أو النظام فقط. */
class BookingStatusHistoryPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = [];

    protected array $parentChecks = [];

    protected array $createRoles = ['admin'];
}
