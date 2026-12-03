<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * Context layer: while an admin is impersonating a user, destructive actions
 * are blocked even if the impersonated user would be allowed to do them.
 */
final class ImpersonationRule implements Rule
{
    public function layer(): string
    {
        return 'context';
    }

    public function name(): string
    {
        return 'impersonation';
    }

    public function description(): string
    {
        return 'Destructive actions (delete, publish) are blocked while impersonating.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        if (! $context->impersonating) {
            return RuleResult::abstain('Not impersonating.');
        }

        if (in_array($action, config('authz.impersonation_blocked_actions', []), true)) {
            return RuleResult::deny("Action \"{$action}\" is blocked while impersonating another user.");
        }

        return RuleResult::abstain("Impersonating, but \"{$action}\" is a safe action.");
    }
}
