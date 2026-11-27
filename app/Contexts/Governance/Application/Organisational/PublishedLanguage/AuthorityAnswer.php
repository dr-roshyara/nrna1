<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S3-1d-2: Governance's published AuthorityCheck answer (thin slice §6.2; D-202: a decision can be explained later).
 * The consumer stores it as the basis of its act; a later change never rewrites it.
 *
 * - Authorised: `tenureRef`, `positionRef`, `competenceKind` (worked-out | asserted | recorded-from-evidence), `citation`
 *   (the rule and its version, or the registrar's evidence), `resolutionRef` / `partRef` (null for a registrar record).
 * - NotAuthorised / Unknown: `reason`. **A reason string means something only within the question that produced it**;
 *   shared strings imply no shared semantics and there is no universal reason set (S-2a-2, R4-10).
 *   - **The editor check's reasons** (FunctionalOfficeAuthorityCheck, S3-1d-2; documented here, as before S-2a-2):
 *     NotAuthorised: `no-valid-term`, `part-does-not-designate-an-editor`, `part-not-yet-in-effect`,
 *     `part-designates-another-appointment`, `competence-not-established`; Unknown: `boundary-not-closed`,
 *     `basis-not-established`. (`history-not-kept` was listed here before but cannot occur in the editor check,
 *     which asks only `asKnownNow`.)
 *   - **The attested-membership check's reasons:** documented in AttestedMembershipAuthorityCheck (S-2a-2, C-2).
 * - `closedThrough`: the knowledge boundary the answer was read at (epoch µs of the organisation database's clock).
 * - `basisKind` (S-2a-2, D-404): what an Authorised answer rests on (`tenure`, `registrar-record`, `organ-part`); null on
 *   Unknown and NotAuthorised; never inferred; no default. The organ-part fields (`organRef`, `ruleRef`, `policyVersion`,
 *   `ruleDocumentFingerprint`, `sittingRef`, `day`, `decisionDay`, `effectiveDay`) are set only by `authorisedByPart()`.
 * - **Authorised is never a statement that no conflicting attestation exists** (D-403).
 * No other person's identity is ever returned.
 */
final readonly class AuthorityAnswer
{
    private function __construct(
        public AuthorityVerdict $verdict,
        public ?string $reason,
        public ?int $closedThrough,
        public ?string $tenureRef = null,
        public ?string $positionRef = null,
        public ?string $competenceKind = null,
        public ?string $citation = null,
        public ?string $resolutionRef = null,
        public ?string $partRef = null,
        public ?AuthorityBasisKind $basisKind = null,
        public ?string $ruleDocumentFingerprint = null,
        public ?string $organRef = null,
        public ?string $ruleRef = null,
        public ?string $policyVersion = null,
        public ?string $sittingRef = null,
        public ?int $day = null,
        public ?int $decisionDay = null,
        public ?int $effectiveDay = null,
    ) {
    }

    /**
     * A term-based authorisation. S-2a-2 (D-404, R4-3 Approach A): the basis kind is required (no default, never inferred)
     * and may be `tenure` or `registrar-record` only; `organ-part` is refused, so a tenure-shaped answer can never be
     * labelled as an organ part (that answer comes only from `authorisedByPart()`).
     *
     * @throws \InvalidArgumentException for AuthorityBasisKind::OrganPart
     */
    public static function authorised(?int $closedThrough, string $tenureRef, string $positionRef, string $competenceKind, string $citation, ?string $resolutionRef, ?string $partRef,
        AuthorityBasisKind $basisKind): self
    {
        if ($basisKind === AuthorityBasisKind::OrganPart) {
            throw new \InvalidArgumentException('An organ-part answer is built only by authorisedByPart() (D-404).');
        }

        return new self(AuthorityVerdict::Authorised, null, $closedThrough, $tenureRef, $positionRef, $competenceKind, $citation, $resolutionRef, $partRef, $basisKind);
    }

    /**
     * S-2a-2 (D-355, D-404): authorised by an organ's resolution part itself. **The only way to build an `organ-part`
     * answer.** No term and no position (`tenureRef`, `positionRef` null).
     * - `day`: the evaluated-for day d, echoed (D-406 rules 1, 2; Membership's `evaluatedFor`).
     * - `day`, `decisionDay`, `effectiveDay`: Governance `Day` ordinals (D-294); conversion only via PL-13 (D-356);
     *   no origin is stated here.
     * - `citation`: derived, `ruleRef (policyVersion)`.
     * - `ruleDocumentFingerprint`: the rules document's fingerprint, asserted evaluations only.
     */
    public static function authorisedByPart(int $closedThrough, string $resolutionRef, string $partRef, string $organRef, string $competenceKind,
        string $ruleRef, string $policyVersion, ?string $ruleDocumentFingerprint, string $sittingRef, int $day, int $decisionDay, int $effectiveDay): self
    {
        return new self(AuthorityVerdict::Authorised, null, $closedThrough, competenceKind: $competenceKind, citation: $ruleRef . ' (' . $policyVersion . ')',
            resolutionRef: $resolutionRef, partRef: $partRef, basisKind: AuthorityBasisKind::OrganPart, ruleDocumentFingerprint: $ruleDocumentFingerprint,
            organRef: $organRef, ruleRef: $ruleRef, policyVersion: $policyVersion, sittingRef: $sittingRef, day: $day, decisionDay: $decisionDay,
            effectiveDay: $effectiveDay);
    }

    public static function notAuthorised(?int $closedThrough, string $reason): self
    {
        return new self(AuthorityVerdict::NotAuthorised, $reason, $closedThrough);
    }

    public static function unknown(?int $closedThrough, string $reason): self
    {
        return new self(AuthorityVerdict::Unknown, $reason, $closedThrough);
    }
}
