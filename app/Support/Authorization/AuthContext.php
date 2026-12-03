<?php

namespace App\Support\Authorization;

use DateTimeInterface;
use Illuminate\Http\Request;

/**
 * The circumstances around a request: when it happens, from where, and under
 * which session flags. Context rules evaluate these, not the user's roles.
 */
final class AuthContext
{
    public function __construct(
        public readonly DateTimeInterface $now,
        public readonly string $ip,
        public readonly bool $impersonating,
        public readonly ?DateTimeInterface $steppedUpAt,
        public readonly ?int $impersonatorId = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            now: now(),
            ip: (string) $request->ip(),
            impersonating: $request->session()->has('impersonator_id'),
            steppedUpAt: ($at = $request->session()->get('stepped_up_at'))
                ? \Carbon\Carbon::parse($at)
                : null,
            impersonatorId: $request->session()->get('impersonator_id'),
        );
    }

    /**
     * A context built by hand, used by the Permission Explorer to simulate
     * circumstances without touching the real session.
     */
    public static function simulated(
        DateTimeInterface $now,
        string $ip,
        bool $impersonating,
        ?DateTimeInterface $steppedUpAt,
    ): self {
        return new self($now, $ip, $impersonating, $steppedUpAt, $impersonating ? -1 : null);
    }

    public function hasFreshStepUp(int $ttlMinutes): bool
    {
        if ($this->steppedUpAt === null) {
            return false;
        }

        return $this->steppedUpAt->getTimestamp() >= $this->now->getTimestamp() - ($ttlMinutes * 60);
    }
}
