<?php

namespace App\Support\Authorization\Rules;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\Contracts\Rule;
use App\Support\Authorization\RuleResult;

/**
 * Context layer: highly sensitive documents may only be touched from a
 * trusted network, whatever the user's role is.
 */
final class TrustedNetworkRule implements Rule
{
    public function layer(): string
    {
        return 'context';
    }

    public function name(): string
    {
        return 'trusted-network';
    }

    public function description(): string
    {
        return 'Documents at or above the network sensitivity threshold require a trusted IP.';
    }

    public function evaluate(User $user, Document $document, string $action, AuthContext $context): RuleResult
    {
        $threshold = (int) config('authz.network_sensitivity_threshold', 4);

        if ($document->sensitivity < $threshold) {
            return RuleResult::abstain("Sensitivity {$document->sensitivity} is below the network threshold ({$threshold}).");
        }

        $trusted = config('authz.trusted_ips', []);

        if (! in_array($context->ip, $trusted, true)) {
            return RuleResult::deny("IP {$context->ip} is not on the trusted network list.");
        }

        return RuleResult::abstain("IP {$context->ip} is trusted.");
    }
}
