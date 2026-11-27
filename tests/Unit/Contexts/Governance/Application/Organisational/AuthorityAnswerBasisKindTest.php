<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind;
use PHPUnit\Framework\TestCase;

/**
 * S-2a-2 plan rev 6 §8 step 18 (D-404 as confirmed, R4-2; R4-3 Approach A; I-14): the basis kind of the published
 * AuthorityAnswer. Non-null on every Authorised answer, null on Unknown and NotAuthorised, never inferred, no default.
 * An `organ-part` answer comes only from `authorisedByPart()`.
 */
final class AuthorityAnswerBasisKindTest extends TestCase
{
    /** Genuine RED of step 18 (R4-3): the tenure-shaped factory refuses to label an answer `organ-part`. */
    public function test_s2a2_the_tenure_shaped_factory_refuses_the_organ_part_kind(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        AuthorityAnswer::authorised(1_005, 't-1', 'editor', 'worked-out', 'art. 9 (statutes-v3)', 'res-1', 'p-1', AuthorityBasisKind::OrganPart);
    }

    /** Re-check (green since step 15, not a RED): `authorisedByPart()` is the organ-part factory. */
    public function test_s2a2_only_the_part_factory_builds_an_organ_part_answer(): void
    {
        $a = AuthorityAnswer::authorisedByPart(1_005, 'res-1', 'p-att', 'board', 'worked-out', 'art. 9', 'statutes-v3', null, 'sitting-1', 41, 40, 41);

        $this->assertSame(AuthorityBasisKind::OrganPart, $a->basisKind);
    }

    /** Re-check (green since step 10, not a RED): no basis is established for Unknown and NotAuthorised. */
    public function test_s2a2_unknown_and_not_authorised_answers_have_no_basis_kind(): void
    {
        $this->assertNull(AuthorityAnswer::unknown(999, 'boundary-not-closed')->basisKind);
        $this->assertNull(AuthorityAnswer::notAuthorised(1_005, 'no-valid-term')->basisKind);
    }
}
