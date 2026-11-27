<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

/** PBDIGIT-419 S-6c-1: Identity's answer to a bootstrap issuance: a new code (shown ONCE), or "already issued" (no code). */
final readonly class BootstrapIssue
{
    private function __construct(public ?string $code)
    {
    }

    public static function issued(string $code): self
    {
        return new self($code);
    }

    public static function alreadyIssued(): self
    {
        return new self(null);
    }

    public function isNew(): bool
    {
        return $this->code !== null;
    }

    /** @return array<string, mixed> never the code */
    public function __debugInfo(): array
    {
        return ['new' => $this->isNew()];
    }
}
