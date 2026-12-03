<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * Context layer: sensitive actions are only allowed during business hours.
 */
final class BusinessHoursRule implements Rule
{
    public function layer(): string
    {
        return 'context';
    }

    public function name(): string
    {
        return 'business-hours';
    }

    public function description(): string
    {
        return 'Sensitive actions (delete, publish) only during business hours.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        if (! in_array($action, config('authz.business_hours_actions', []), true)) {
            return RuleResult::abstain("Action \"{$action}\" is not restricted to business hours.");
        }

        $start = (int) config('authz.business_hours_start', 8);
        $end = (int) config('authz.business_hours_end', 20);
        $hour = (int) \Carbon\Carbon::instance($context->now)->format('G');

        if ($hour < $start || $hour >= $end) {
            return RuleResult::deny("Outside business hours ({$start}:00-{$end}:00); it is now {$hour}:00.");
        }

        return RuleResult::abstain("Within business hours ({$start}:00-{$end}:00).");
    }
}
