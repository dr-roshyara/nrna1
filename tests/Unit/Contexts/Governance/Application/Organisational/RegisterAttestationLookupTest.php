<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterAttestationLookup;

/**
 * S-2a-2 C-1 (plan rev 6 §8 steps 4–8; D-403, D-407): the published lookup of ONE cited register attestation, as known
 * now. Descriptive only: Found is not authority (C-2 is).
 */
final class RegisterAttestationLookupTest extends AttestationReadSideTestCase
{
    private function find(string $org = self::ORG, string $resolution = 'res-1', string $part = 'p-att'): RegisterAttestationAnswer
    {
        return (new RegisterAttestationLookup($this->knowledge(), $this->resolutions()))->find(self::t($org), $resolution, $part);
    }

    /** Step 4 (I-3): an unclosed boundary gives Unknown, never Found or NotFound; nothing is read. */
    public function test_s2a2_an_unclosed_boundary_gives_unknown_and_reads_nothing(): void
    {
        $this->record();
        $this->closed = false;

        $a = $this->find();

        $this->assertSame(RegisterAttestationOutcome::Unknown, $a->outcome);
        $this->assertSame('boundary-not-closed', $a->reason);
        $this->assertSame(999, $a->closedThrough);
        $this->assertSame(0, $this->resolutionReads);
    }

    /** Step 5 (I-2): every not-found cause gives NotFound `no-such-attestation`, another organisation's citation included. */
    public function test_s2a2_every_not_found_cause_gives_no_such_attestation(): void
    {
        $this->record();
        $cases = [
            'an unknown resolution' => $this->find(resolution: 'res-404'),
            'a part not in the resolution' => $this->find(part: 'p-404'),
            "another organisation's citation" => $this->find(org: self::OTHER),
        ];
        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(type: \App\Contexts\Governance\Domain\Organisational\PartType::Appoint, content: ['position' => 'chair', 'person' => 'P-1']);
        $cases['a part of another type'] = $this->find();

        foreach ($cases as $case => $a) {
            $this->assertSame(RegisterAttestationOutcome::NotFound, $a->outcome, $case);
            $this->assertSame('no-such-attestation', $a->reason, $case);
            $this->assertSame(1_005, $a->closedThrough, $case);
        }
    }

    /** Step 6 (I-11, D-407): an asserted attestation is Found with exactly the permitted, explainable fields. */
    public function test_s2a2_an_asserted_attestation_is_found_with_its_permitted_fields(): void
    {
        $this->record(self::asserted());

        $a = $this->find();

        $this->assertSame(RegisterAttestationOutcome::Found, $a->outcome);
        $this->assertNull($a->reason);
        $this->assertSame(1_005, $a->closedThrough);
        $this->assertSame(['res-1', 'p-att'], [$a->resolutionRef, $a->partRef]);
        $this->assertSame([self::PACKAGE, self::PACKAGE_FP, '2026-11-01', self::SNAPSHOT, self::SNAPSHOT_FP, 'v1'],
            [$a->package, $a->packageFingerprint, $a->referenceDate, $a->snapshot, $a->snapshotFingerprint, $a->validationVersion]);
        $this->assertSame('board', $a->organRef);
        $this->assertSame('sitting-1', $a->sittingRef, 'SittingRef::ref only (D-407)');
        $this->assertSame([40, 41], [$a->decisionDay, $a->effectiveDay]);
        $this->assertSame(['asserted', 'art. 12', 'statutes-v4', self::RULE_FP], [$a->competenceKind, $a->ruleRef, $a->policyVersion, $a->ruleDocumentFingerprint]);
    }

    /** Step 6: a worked-out evaluation has no rules-document fingerprint. */
    public function test_s2a2_a_worked_out_attestation_is_found_without_a_rules_document_fingerprint(): void
    {
        $this->record(self::workedOut());

        $a = $this->find();

        $this->assertSame(RegisterAttestationOutcome::Found, $a->outcome);
        $this->assertSame(['worked-out', 'art. 9', 'statutes-v3'], [$a->competenceKind, $a->ruleRef, $a->policyVersion]);
        $this->assertNull($a->ruleDocumentFingerprint);
    }

    /** Step 7 (I-9, D-407): no name or value of the answer carries anything withheld; the property set is exactly the contract's. */
    public function test_s2a2_the_lookup_exposes_nothing_withheld(): void
    {
        $this->record(self::asserted());

        $a = $this->find();

        $this->assertNothingWithheldIsExposed($a);
        $names = array_keys(get_object_vars($a));
        sort($names);
        $this->assertSame(['closedThrough', 'competenceKind', 'decisionDay', 'effectiveDay', 'organRef', 'outcome', 'package', 'packageFingerprint',
            'partRef', 'policyVersion', 'reason', 'referenceDate', 'resolutionRef', 'ruleDocumentFingerprint', 'ruleRef', 'sittingRef', 'snapshot',
            'snapshotFingerprint', 'validationVersion'], $names);
    }

    /**
     * IR-2 (I-9, D-407): the sitting's date is withheld. With a sitting held on day 38 and a decision taken on day 40,
     * `decisionDay` is the decision day, and the sitting's date appears in no field of the answer.
     */
    public function test_s2a2_the_lookup_reports_the_decision_day_never_the_sitting_date(): void
    {
        $this->record(decisionDay: 40, effectiveOn: 41, sittingDay: 38);

        $a = $this->find();

        $this->assertSame(RegisterAttestationOutcome::Found, $a->outcome);
        $this->assertSame(40, $a->decisionDay);
        $this->assertNotContains(38, array_values(get_object_vars($a)), 'D-407: the sitting date (day 38) is never exposed');
    }

    /** Step 8 (I-4, D-357 fail-closed): stored attest content that does not read gives Unknown `basis-not-established`. */
    public function test_s2a2_unreadable_stored_attestation_content_gives_unknown(): void
    {
        $this->storeMalformedAttestation();

        $a = $this->find();

        $this->assertSame(RegisterAttestationOutcome::Unknown, $a->outcome);
        $this->assertSame('basis-not-established', $a->reason);
        $this->assertSame(1_005, $a->closedThrough);
    }
}
