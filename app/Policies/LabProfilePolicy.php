<?php

namespace App\Policies;

use App\Models\LabProfile;

/** ملكية ملف المعمل: صاحب الحساب. */
class LabProfilePolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['lab'];
}
