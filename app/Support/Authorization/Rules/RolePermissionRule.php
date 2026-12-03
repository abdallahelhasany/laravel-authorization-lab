<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * RBAC layer: the action is allowed if any of the user's roles grants the
 * permission named "document.{action}".
 */
final class RolePermissionRule implements Rule
{
    public function layer(): string
    {
        return 'rbac';
    }

    public function name(): string
    {
        return 'role-permission';
    }

    public function description(): string
    {
        return 'One of the user\'s roles must grant the permission document.{action}.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        $permission = "document.{$action}";

        if ($user->hasPermission($permission)) {
            $roles = $user->roles->pluck('name')->implode(', ');

            return RuleResult::allow("Role ({$roles}) grants \"{$permission}\".");
        }

        return RuleResult::deny("No role grants \"{$permission}\".");
    }
}
