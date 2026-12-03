<?php

namespace App\Support\Authorization\Contracts;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\RuleResult;

/**
 * A single, testable authorization rule with one responsibility.
 */
interface Rule
{
    /**
     * The layer this rule belongs to: context, ownership, rbac, or abac.
     */
    public function layer(): string;

    /**
     * Short machine name used in traces and the Permission Explorer.
     */
    public function name(): string;

    /**
     * Human-readable description of what this rule enforces.
     */
    public function description(): string;

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult;
}
