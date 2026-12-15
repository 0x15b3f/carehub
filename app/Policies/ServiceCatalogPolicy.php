<?php

namespace App\Policies;

use App\Models\ServiceCatalog;

/** دليل الخدمات: القراءة للجميع والكتابة للإدارة. */
class ServiceCatalogPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = [];

    protected array $parentChecks = [];

    protected array $createRoles = ['admin'];
}
