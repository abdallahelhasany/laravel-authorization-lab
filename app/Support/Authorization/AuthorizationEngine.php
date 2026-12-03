<?php

namespace App\Support\Authorization;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\Rules\BusinessHoursRule;
use App\Support\Authorization\Rules\ClearanceRule;
use App\Support\Authorization\Rules\DepartmentMatchRule;
use App\Support\Authorization\Rules\ImpersonationRule;
use App\Support\Authorization\Rules\OwnershipRule;
use App\Support\Authorization\Rules\RolePermissionRule;
use App\Support\Authorization\Rules\StepUpRule;
use App\Support\Authorization\Rules\TrustedNetworkRule;

/**
 * Evaluates an action on a document through the four layers, in order:
 *
 *   1. context    hard guards (time, network, impersonation, step-up) — any deny wins
 *   2. ownership  owning the document can allow view/update on its own
 *   3. rbac       a role must grant the permission; the grant is provisional
 *   4. abac       attribute rules confirm or veto the provisional RBAC grant
 *
 * Every evaluation returns a Decision carrying the deciding rule, the reason,
 * and a trace of every rule that ran, so the Permission Explorer can explain
 * the outcome without re-running any logic.
 */
final class AuthorizationEngine
{
    /** @var array<int, Rule> */
    private array $rules;

    public function __construct()
    {
        $this->rules = [
            new BusinessHoursRule,
            new TrustedNetworkRule,
            new ImpersonationRule,
            new StepUpRule,
            new OwnershipRule,
            new RolePermissionRule,
            new DepartmentMatchRule,
            new ClearanceRule,
        ];
    }

    public function decide(User $user, Document $document, string $action, AuthContext $context): Decision
    {
        $trace = [];
        $pendingGrant = null;

        foreach ($this->rules as $rule) {
            $result = $rule->evaluate($user, $document, $action, $context);

            // An RBAC allow is provisional: attribute rules still get their say.
            $outcome = $result->outcome;
            if ($result->isAllow() && $rule->layer() === 'rbac') {
                $pendingGrant = $result;
                $outcome = 'grant';
            }

            $trace[] = [
                'layer' => $rule->layer(),
                'rule' => $rule->name(),
                'description' => $rule->description(),
                'outcome' => $outcome,
                'reason' => $result->reason,
            ];

            if ($result->isDeny()) {
                return new Decision(false, $rule->name(), $result->reason, $trace);
            }

            if ($result->isAllow() && $rule->layer() !== 'rbac') {
                return new Decision(true, $rule->name(), $result->reason, $trace);
            }
        }

        if ($pendingGrant !== null) {
            return new Decision(true, 'role-permission', $pendingGrant->reason.' Confirmed by the attribute rules.', $trace);
        }

        return new Decision(false, 'default-deny', 'No rule allowed the action, so it was denied by default.', $trace);
    }
}
