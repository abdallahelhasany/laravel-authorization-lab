<?php

namespace App\Support\Authorization;

/**
 * The outcome of a single rule evaluation.
 *
 * A rule either allows, denies, or abstains (has no opinion). Only allow and
 * deny can decide a request; abstain keeps the evaluation moving.
 */
final class RuleResult
{
    private function __construct(
        public readonly string $outcome,
        public readonly string $reason,
    ) {}

    public static function allow(string $reason): self
    {
        return new self('allow', $reason);
    }

    public static function deny(string $reason): self
    {
        return new self('deny', $reason);
    }

    public static function abstain(string $reason): self
    {
        return new self('abstain', $reason);
    }

    public function isAllow(): bool
    {
        return $this->outcome === 'allow';
    }

    public function isDeny(): bool
    {
        return $this->outcome === 'deny';
    }

    public function isAbstain(): bool
    {
        return $this->outcome === 'abstain';
    }
}
