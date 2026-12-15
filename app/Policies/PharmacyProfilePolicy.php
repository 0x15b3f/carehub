<?php

namespace App\Policies;

use App\Models\PharmacyProfile;

/** ملكية ملف الصيدلية: صاحب الحساب. */
class PharmacyProfilePolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['pharmacy'];
}
