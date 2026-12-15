<?php

namespace App\Policies;

use App\Models\Notification;

/** ملكية الإشعار: المستخدم صاحب الإشعار، والإنشاء للنظام أو الإدارة. */
class NotificationPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['user_id'];

    protected array $parentChecks = [];

    protected array $createRoles = ['admin'];
}
