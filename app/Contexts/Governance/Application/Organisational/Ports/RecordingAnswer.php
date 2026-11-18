<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

/** The answer to a `RecordingRequest`: authorised (with its evidence), refused or undetermined (with the reason). */
final readonly class RecordingAnswer
{
    private function __construct(public AnswerKind $kind, public string $detail)
    {
        if (trim($detail) === '') {
            throw new \InvalidArgumentException('An answer names its evidence or its reason.');
        }
    }

    public static function authorised(string $evidence): self
    {
        return new self(AnswerKind::Authorised, $evidence);
    }

    public static function refused(string $reason): self
    {
        return new self(AnswerKind::Refused, $reason);
    }

    public static function undetermined(string $reason): self
    {
        return new self(AnswerKind::Undetermined, $reason);
    }
}
