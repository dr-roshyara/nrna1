<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-6e (PBDIGIT-419; D-416, D-433 Q-1 = A; D-452): Governance's PUBLISHED question "is this PersonRef the organisation's
 * recorded founding registrar on this day, with its statutes and naming decision filed?". Listed in
 * `tests/Architecture/baselines/published-language.json`. Its first consumer is Organisation's calendar-authority
 * adapter (D-376: Organisation's Domain and Application import nothing of Governance).
 *
 * 1. A malformed request (an empty person reference, a negative day) throws \InvalidArgumentException before any read.
 * 2. Close, then read the knowledge boundary (D-357, D-366). Not closed → false.
 * 3. The shared rule `FoundingRegistrarEligibility` (D-452 D-S1 (A)): registrar recorded, this person its holder, the day
 *    not before its commencement (the day itself counts), both founding documents filed for THIS organisation.
 *
 * **Obligations of every consumer (D-452; plan Rev 2.1 §5.1, S6EV-5):**
 * - **`false` is never final.** It collapses three cases: the boundary was not closed (transient, ask again), the answer
 *   is undetermined (D-167: no registrar recorded yet, or a document not yet filed — it may change), and refused (another
 *   person, or a day before commencement). A consumer that must tell them apart needs a different answer type, which is
 *   a separate decision.
 * - **This is not a recording authority.** The registrar's recording office is deliberately not checked, so `true` does
 *   not mean "may record Governance facts" (that is `FoundingRegistrarRecordingAuthority`, internal to Governance).
 * - **Ask outside your own transaction:** the boundary close refuses to run inside an open one (\LogicException).
 * - **Exceptions propagate, never become an answer:** store failures, a tenant that is not the routed organisation
 *   (`NotTheRoutedOrganisation`), a stored registrar that does not reconstitute, and the \LogicException above.
 * - Days are Governance ordinals (`PublishedLanguage\GovernanceDays`, D-412, D-415).
 * - The bootstrap binding is never consulted (D-391 (5)).
 */
final readonly class FoundingRegistrarQuery
{
    public function __construct(
        private KnowledgeBoundaryQuery $knowledge,
        private FoundingRegistrarRepository $registrars,
        private FiledDocuments $filed,
    ) {
    }

    /** @throws \InvalidArgumentException a malformed request, before any read */
    public function isFoundingRegistrar(TenantId $organisation, string $personRef, int $day): bool
    {
        $person = PersonRef::fromString($personRef);
        $on = Day::of($day);

        if (!$this->knowledge->asKnownNow($organisation)->isClosed()) {
            return false;   // D-357: never an answer from a boundary that is not closed
        }

        return (new FoundingRegistrarEligibility($this->registrars, $this->filed))->isEligible($organisation, $person, $on);
    }
}
