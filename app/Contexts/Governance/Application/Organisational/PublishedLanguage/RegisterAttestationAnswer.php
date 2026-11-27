<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * First-working-journey S-2a-2, C-1 (D-396, D-403, D-407): Governance's published answer to "what does the cited
 * register attestation (resolution id + part id) attest, in this organisation, as known now?".
 *
 * - `closedThrough`: the knowledge boundary the answer was read at (epoch µs of the organisation database's clock).
 * - Reasons (C-1's own closed set; a reason means something only within this question):
 *   `boundary-not-closed` (Unknown, transient), `basis-not-established` (Unknown: stored content does not read),
 *   `no-such-attestation` (NotFound).
 * - **Found is not authority**, and never a statement that no other attestation of the package exists (D-403).
 * - Never exposed (D-407): the recorder, the recording authority, procedure evidence, the sitting's date or minutes,
 *   other parts, personal data.
 */
final readonly class RegisterAttestationAnswer
{
    private function __construct(
        public RegisterAttestationOutcome $outcome,
        public ?string $reason,
        public ?int $closedThrough,
        public ?string $resolutionRef = null,
        public ?string $partRef = null,
        public ?string $package = null,
        public ?string $packageFingerprint = null,
        public ?string $referenceDate = null,
        public ?string $snapshot = null,
        public ?string $snapshotFingerprint = null,
        public ?string $validationVersion = null,
        public ?string $organRef = null,
        public ?string $sittingRef = null,
        public ?int $decisionDay = null,
        public ?int $effectiveDay = null,
        public ?string $competenceKind = null,
        public ?string $ruleRef = null,
        public ?string $policyVersion = null,
        public ?string $ruleDocumentFingerprint = null,
    ) {
    }

    /**
     * The cited attestation, explainably (D-202), minimally (D-407).
     * - `sittingRef`: `SittingRef::ref` only.
     * - `decisionDay`, `effectiveDay`: Governance `Day` ordinals (D-294); conversion only via PL-13 (D-356); no origin
     *   is stated here.
     * - `ruleDocumentFingerprint`: the rules document's fingerprint, for an asserted evaluation only (null otherwise).
     */
    public static function found(int $closedThrough, string $resolutionRef, string $partRef, string $package, string $packageFingerprint,
        string $referenceDate, string $snapshot, string $snapshotFingerprint, string $validationVersion, string $organRef, string $sittingRef,
        int $decisionDay, int $effectiveDay, string $competenceKind, string $ruleRef, string $policyVersion, ?string $ruleDocumentFingerprint): self
    {
        return new self(RegisterAttestationOutcome::Found, null, $closedThrough, $resolutionRef, $partRef, $package, $packageFingerprint,
            $referenceDate, $snapshot, $snapshotFingerprint, $validationVersion, $organRef, $sittingRef, $decisionDay, $effectiveDay,
            $competenceKind, $ruleRef, $policyVersion, $ruleDocumentFingerprint);
    }

    public static function notFound(?int $closedThrough): self
    {
        return new self(RegisterAttestationOutcome::NotFound, 'no-such-attestation', $closedThrough);
    }

    public static function unknown(?int $closedThrough, string $reason): self
    {
        return new self(RegisterAttestationOutcome::Unknown, $reason, $closedThrough);
    }
}
