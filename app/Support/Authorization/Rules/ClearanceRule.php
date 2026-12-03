<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * ABAC layer: the user's clearance level must be at least the document's
 * sensitivity level.
 */
final class ClearanceRule implements Rule
{
    public function layer(): string
    {
        return 'abac';
    }

    public function name(): string
    {
        return 'clearance';
    }

    public function description(): string
    {
        return 'The user\'s clearance level must be at least the document\'s sensitivity.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        if ($user->clearance_level < $document->sensitivity) {
            return RuleResult::deny("Clearance {$user->clearance_level} is below the document's sensitivity {$document->sensitivity}.");
        }

        return RuleResult::abstain("Clearance {$user->clearance_level} meets sensitivity {$document->sensitivity}.");
    }
}
