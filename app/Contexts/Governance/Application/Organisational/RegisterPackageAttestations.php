<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * GB-4 (PBDIGIT-425; D-397, D-403, D-357, D-366, D-399, D-401, D-405, D-407; D-443): Governance's published read BY
 * PACKAGE — every recorded attestation of one package id in one organisation, with a verdict on the one decided
 * conflict (different package fingerprints for the same package id, D-397).
 *
 * 1. A malformed package id throws \InvalidArgumentException before any read (D-401's identifier rule, the same pattern
 *    as RegisterAttestation's; the Domain is not changed by GB-4).
 * 2. Close the knowledge boundary ONCE, then read (D-357, D-366). Not closed → `unknown` / `boundary-not-closed`, and
 *    nothing is read (never a negative answer from an unclosed boundary, G-Q1 (d)).
 * 3. Read within that boundary (PackageAttestationReader). An unreadable attestation of the package → `unknown` /
 *    `basis-not-established` (Q-G3: fail closed).
 * 4. `none` / `consistent` / `conflicting` (PackageAttestationsAnswer). Snapshot, reference-date and version differences
 *    and identical duplicates are reported in the items, never classified as conflicts (Q-G2).
 *
 * Read-only (the only write is the boundary close); never inside an open transaction (the close refuses one); the
 * organisation must be the routed one (the routed store refuses any other); no day parameter (Q-G6).
 */
final readonly class RegisterPackageAttestations
{
    private const PACKAGE_ID = '/^[\x21-\x7E]{1,128}$/D';   // D-401 (F-1): printable ASCII 0x21–0x7E, 1–128

    public function __construct(private KnowledgeBoundaryQuery $knowledge, private ResolutionRepository $resolutions)
    {
    }

    /** @throws \InvalidArgumentException a malformed package id, before any read */
    public function list(TenantId $organisation, string $package): PackageAttestationsAnswer
    {
        if (preg_match(self::PACKAGE_ID, $package) !== 1) {
            throw new \InvalidArgumentException('A package id is 1–128 printable ASCII characters (D-401).');
        }
        $boundary = $this->knowledge->asKnownNow($organisation);
        if (!$boundary->isClosed()) {
            return PackageAttestationsAnswer::unknown($boundary->closedThrough, $package, $boundary->state->value);
        }
        $attestations = (new PackageAttestationReader($this->resolutions))->readWithin($boundary, $organisation, $package);

        return $attestations === null
            ? PackageAttestationsAnswer::unknown($boundary->closedThrough, $package, 'basis-not-established')
            : PackageAttestationsAnswer::read((int) $boundary->closedThrough, $package, $attestations);
    }
}
