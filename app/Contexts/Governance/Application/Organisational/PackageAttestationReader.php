<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestation;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\RegisterAttestation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * GB-4 (internal; not published; PBDIGIT-425; D-443 §8a): reads every recorded attestation of ONE package of ONE
 * organisation **within an already-closed knowledge boundary** — it never closes the boundary itself. Both the public
 * read (RegisterPackageAttestations, which closes once) and C-2 (which closes once, in AttestationCitationReader) call
 * it, so each answer rests on exactly one close (D-366).
 *
 * Reading after the close is sound: attestations are immutable and never withdrawn (D-397, D-399), so a later read can
 * only reveal more attestations, never fewer.
 *
 * @return list<PackageAttestation>|null null when an attestation of the package does not read (fail closed, Q-G3)
 */
final readonly class PackageAttestationReader
{
    public function __construct(private ResolutionRepository $resolutions)
    {
    }

    /** @return list<PackageAttestation>|null */
    public function readWithin(KnowledgeBoundary $closed, TenantId $organisation, string $package): ?array
    {
        if (!$closed->isClosed()) {
            throw new \LogicException('The package attestations are read only within a closed knowledge boundary (D-357, D-366).');
        }
        $found = [];
        foreach ($this->resolutions->findResolutionsAttestingPackage($organisation, $package) as $resolution) {
            foreach ($resolution->parts() as $part) {
                if ($part->type !== PartType::AttestRegisterPackage || self::packageOf($part->content) !== $package) {
                    continue;   // the repository narrows to a superset; THIS is the decision, part by part
                }
                $attestation = RegisterAttestation::fromPart($part);
                if ($attestation === null) {
                    return null;   // Q-G3: unreadable evidence of this package is never ignored
                }
                $found[] = new PackageAttestation($resolution->id()->value(), $part->id->value(), $attestation->package, $attestation->packageFingerprint,
                    $attestation->snapshot, $attestation->snapshotFingerprint, $attestation->referenceDate, $attestation->validationVersion,
                    $resolution->decisionDate()->ordinal(), $part->effectiveOn->ordinal());
            }
        }
        // GB4-8: decision day numerically, then the ids BYTE-WISE (strcmp) — never PHP's numeric-string comparison
        usort($found, static fn (PackageAttestation $a, PackageAttestation $b): int
            => ($a->decisionDay <=> $b->decisionDay) ?: strcmp($a->resolutionRef, $b->resolutionRef) ?: strcmp($a->partRef, $b->partRef));

        return $found;
    }

    /**
     * GB4-1: the package a part names, read EXACTLY as RegisterAttestation::fromPart (and so C-1 and C-2) reads it — a
     * scalar's string form (a JSON number 123 is "123", true is "1"). A non-scalar cannot name a package: such a part is
     * not attributable to any package (disclosed limit, GB4-6).
     *
     * @param array<array-key, mixed> $content
     */
    private static function packageOf(array $content): ?string
    {
        $value = $content[RegisterAttestation::PACKAGE] ?? '';

        return is_scalar($value) ? (string) $value : null;
    }
}
