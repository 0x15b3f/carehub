<?php

namespace App\Policies;

use App\Models\ProviderProfile;

/** ملكية ملف مقدم الخدمة: صاحب الحساب. */
class ProviderProfilePolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['provider'];
}
