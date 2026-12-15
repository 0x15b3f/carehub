<?php

namespace App\Policies;

use App\Models\LabResult;

/** ملكية نتيجة التحليل: المعمل الذي أصدرها والعميل صاحب الحجز. */
class LabResultPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['customer_id', 'lab_user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['lab'];
}
