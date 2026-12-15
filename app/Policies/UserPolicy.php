<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * الحساب نفسه: كل مستخدم يرى حسابه، والإدارة ترى الجميع.
 * الحذف للإدارة فقط، ولا تحذف الإدارة حسابها ولا آخر حساب إدارة.
 */
class UserPolicy extends OwnershipPolicy
{
    protected array $ownerColumns = ['id'];

    protected array $createRoles = ['admin'];

    public function update(User $user, Model $record): bool
    {
        return $this->isAdmin($user) || (int) $record->getKey() === (int) $user->id;
    }

    public function delete(User $user, Model $record): bool
    {
        if (! $this->isAdmin($user)) {
            return false;
        }

        if ((int) $record->getKey() === (int) $user->id) {
            return false;
        }

        if ($record->role === 'admin' && User::where('role', 'admin')->whereKeyNot($record->getKey())->count() === 0) {
            return false;
        }

        return true;
    }
}
