<?php

namespace App\Support\Authorization;

/**
 * The result of an authorization check: allow or deny, which rule decided it,
 * why, and a trace of every rule that was evaluated along the way.
 */
final class Decision
{
    /**
     * @param  array<int, array{layer: string, rule: string, description: string, outcome: string, reason: string}>  $trace
     */
    public function __construct(
        public readonly bool $allowed,
        public readonly string $decidingRule,
        public readonly string $reason,
        public readonly array $trace,
    ) {}

    public function denied(): bool
    {
        return ! $this->allowed;
    }
}
