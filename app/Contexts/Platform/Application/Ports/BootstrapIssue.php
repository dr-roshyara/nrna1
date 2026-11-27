<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

/**
 * PBDIGIT-419 S-6c-1: Identity's answer to a bootstrap issuance:
 * - a new code (shown ONCE);
 * - "already issued" under this op id (no code; INV-CLM-5);
 * - "already redeemed" (review S6c1-2): the registrar has already redeemed a bootstrap code (INV-CLM-2) or R is already
 *   bound, so there is nothing left to deliver. This is not a refusal: founding step 6 is settled.
 */
final readonly class BootstrapIssue
{
    private function __construct(public ?string $code, private bool $redeemed = false)
    {
    }

    public static function issued(#[\SensitiveParameter] string $code): self
    {
        return new self($code);
    }

    public static function alreadyIssued(): self
    {
        return new self(null);
    }

    public static function alreadyRedeemed(): self
    {
        return new self(null, true);
    }

    public function isNew(): bool
    {
        return $this->code !== null;
    }

    public function isRedeemed(): bool
    {
        return $this->redeemed;
    }

    /** @return array<string, mixed> never the code */
    public function __debugInfo(): array
    {
        return ['new' => $this->isNew(), 'redeemed' => $this->redeemed];
    }
}
