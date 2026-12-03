<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * Context layer: deleting a sensitive document requires a fresh step-up
 * (recent password re-confirmation).
 */
final class StepUpRule implements Rule
{
    public function layer(): string
    {
        return 'context';
    }

    public function name(): string
    {
        return 'step-up';
    }

    public function description(): string
    {
        return 'Deleting a sensitive document requires a fresh password step-up.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        $threshold = (int) config('authz.step_up_sensitivity_threshold', 3);
        $ttl = (int) config('authz.step_up_ttl_minutes', 10);

        if ($action !== 'delete' || $document->sensitivity < $threshold) {
            return RuleResult::abstain('Step-up not required for this action and sensitivity.');
        }

        if (! $context->hasFreshStepUp($ttl)) {
            return RuleResult::deny("Deleting a sensitivity-{$document->sensitivity} document requires a password step-up within the last {$ttl} minutes.");
        }

        return RuleResult::abstain("Fresh step-up confirmed (within {$ttl} minutes).");
    }
}
