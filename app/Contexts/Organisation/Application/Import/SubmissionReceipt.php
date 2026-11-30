<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;

/**
 * S-5 (D-387; plan Rev 2.1 §6.1): the values the competent organ attests — package id, fp(P), snapshot id, fp(V),
 * reference date and validation version — or a refusal with its reason.
 */
final readonly class SubmissionReceipt
{
    private function __construct(
        public SubmissionOutcome $outcome,
        public ?string $reason,
        public ?string $package,
        public ?string $packageFingerprint,
        public ?string $snapshot,
        public ?string $snapshotFingerprint,
        public ?string $referenceDate,
        public ?string $validationVersion,
    ) {
    }

    public static function of(SubmissionOutcome $outcome, StoredSubmission $s): self
    {
        return new self($outcome, null, $s->package->id, $s->packageFingerprint, $s->snapshot->id, $s->snapshotFingerprint,
            $s->package->referenceDate, $s->snapshot->validationVersion);
    }

    public static function refused(string $reason): self
    {
        return new self(SubmissionOutcome::Refused, $reason, null, null, null, null, null, null);
    }
}
