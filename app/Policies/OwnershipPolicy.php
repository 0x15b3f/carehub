<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * أساس سياسات الملكية في CareHub.
 * القاعدة: الإدارة تمر دائمًا، وصاحب السجل يمر، وأي حساب آخر لا يمر.
 * كل سياسة ابن تحدد أعمدة الملكية في جدولها، والجداول الأب إن كان السجل تابعًا لسجل آخر.
 */
abstract class OwnershipPolicy
{
    /** أعمدة في جدول السجل تحمل معرّف المستخدم المالك. */
    protected array $ownerColumns = [];

    /** جداول أب: السجل التابع يورث ملكية أبيه. كل عنصر: table, foreign_key, owner_columns. */
    protected array $parentChecks = [];

    /** الأدوار المسموح لها بالإنشاء؛ قائمة فارغة تعني أي حساب يستطيع الدخول. */
    protected array $createRoles = [];

    public function viewAny(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function view(User $user, Model $record): bool
    {
        return $this->isAdmin($user) || $this->owns($user, $record);
    }

    public function create(User $user): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        if (! $user->canLogin()) {
            return false;
        }

        return $this->createRoles === [] || in_array($user->role, $this->createRoles, true);
    }

    public function update(User $user, Model $record): bool
    {
        return $this->isAdmin($user) || $this->owns($user, $record);
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->isAdmin($user) || $this->owns($user, $record);
    }

    public function restore(User $user, Model $record): bool
    {
        return $this->isAdmin($user);
    }

    public function forceDelete(User $user, Model $record): bool
    {
        return false;
    }

    protected function isAdmin(User $user): bool
    {
        return $user->role === 'admin' && $user->canLogin();
    }

    /** هل السجل يخص هذا المستخدم؟ */
    protected function owns(User $user, Model $record): bool
    {
        foreach ($this->ownerColumns as $column) {
            $value = $record->getAttribute($column);

            if ($value !== null && (int) $value === (int) $user->id) {
                return true;
            }
        }

        foreach ($this->parentChecks as $check) {
            $foreign = $record->getAttribute($check['foreign_key']);

            if ($foreign === null) {
                continue;
            }

            $parent = DB::table($check['table'])->where('id', $foreign)->first();

            if ($parent === null) {
                continue;
            }

            foreach ($check['owner_columns'] as $column) {
                $owner = $parent->{$column} ?? null;

                if ($owner !== null && (int) $owner === (int) $user->id) {
                    return true;
                }
            }
        }

        return false;
    }
}
