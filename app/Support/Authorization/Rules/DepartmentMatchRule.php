<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * ABAC layer: the user's department attribute must match the document's
 * department attribute for write actions.
 */
final class DepartmentMatchRule implements Rule
{
    public function layer(): string
    {
        return 'abac';
    }

    public function name(): string
    {
        return 'department-match';
    }

    public function description(): string
    {
        return 'Write actions require the user\'s department to match the document\'s department.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        if ($action === 'view') {
            return RuleResult::abstain('Viewing is not restricted by department.');
        }

        if ($user->department === $document->department) {
            return RuleResult::abstain("Departments match ({$user->department}).");
        }

        return RuleResult::deny("Department mismatch: user is in {$user->department}, document belongs to {$document->department}.");
    }
}
