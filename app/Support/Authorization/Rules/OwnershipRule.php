<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * Ownership layer: a user may view and update what they own, regardless of
 * role. Ownership is read from the stored record, never from the request,
 * so it cannot be spoofed through input.
 */
final class OwnershipRule implements Rule
{
    public function layer(): string
    {
        return 'ownership';
    }

    public function name(): string
    {
        return 'ownership';
    }

    public function description(): string
    {
        return 'The owner of a document may view and update it regardless of role.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        if ($document->owner_id !== $user->id) {
            return RuleResult::abstain('The user does not own this document.');
        }

        if (in_array($action, config('authz.owner_actions', ['view', 'update']), true)) {
            return RuleResult::allow("The user owns this document, and owners may \"{$action}\" their own documents.");
        }

        return RuleResult::abstain("The user owns this document, but \"{$action}\" is not granted by ownership alone.");
    }
}
