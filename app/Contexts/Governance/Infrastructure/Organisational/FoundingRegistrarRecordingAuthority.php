<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\FoundingRegistrarEligibility;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;

/**
 * First-working-journey S-1, G-1 (D-393; technical contract TC-7; D-148, D-391).
 *
 * "May this person, under this recording office, record on this day?" is answered **only** from Governance's own
 * founding-registrar record (D-148: recorded from the filed statutes and the competent body's naming decision):
 *
 * - **no** founding registrar recorded for the organisation → Undetermined (the act waits; nothing is assumed, D-167);
 * - the recorder is not the registrar's holder, or the office is not the registrar's office → Refused;
 * - the day is before the registrar's commencement day → Refused;
 * - the statutes or the naming decision are not filed for this organisation → Undetermined (cannot be established);
 * - otherwise → Authorised, the evidence naming the registrar record and its documents.
 *
 * **Recording is not deciding** (D-148): an Authorised answer lets the registrar record an act the competent body
 * adopted; it confers no authority of its own. **The bootstrap binding is never consulted** (D-391 (5);
 * `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php`).
 *
 * Limits (S-1): every `RecordingAct` is answered by the same registrar rule (no accepted decision limits the founding
 * registrar's recording acts or period yet). **Bound since GB-1** (PBDIGIT-420, D-431 G-3) in
 * GovernanceOrganisationalServiceProvider, with `FiledDocuments` read from the organisation's own database;
 * development and test only (D-288).
 */
final class FoundingRegistrarRecordingAuthority implements RecordingAuthorityPort
{
    public function __construct(
        private readonly FoundingRegistrarRepository $registrars,
        private readonly FiledDocuments $filed,
    ) {
    }

    public function check(RecordingRequest $request): RecordingAnswer
    {
        // S-6e (D-452 D-S1 (A)): holder, commencement and documents come from the ONE shared rule; the office check stays
        // here, in its original place between holder and commencement. Answers and read order are pinned by the
        // characterisation tests in FoundingRegistrarRecordingAuthorityTest.
        $rule = new FoundingRegistrarEligibility($this->registrars, $this->filed);
        $registrar = $rule->registrarOf($request->organisation);
        if ($registrar === null) {
            return RecordingAnswer::undetermined('no founding registrar is recorded for this organisation (D-148, D-167)');
        }
        if (!$rule->isHolder($registrar, $request->recorder)) {
            return RecordingAnswer::refused('the recorder is not the founding registrar');
        }
        if (!$registrar->office->equals($request->recordingAuthority)) {
            return RecordingAnswer::refused('the recording office is not the founding registrar\'s office');
        }
        if (!$rule->hasCommenced($registrar, $request->recordedOn)) {
            return RecordingAnswer::refused('the recording day is before the founding registrar\'s commencement day');
        }
        $unfiled = $rule->firstUnfiledDocument($request->organisation, $registrar);
        if ($unfiled !== null) {
            return RecordingAnswer::undetermined("the founding document {$unfiled} is not filed for this organisation");
        }

        return RecordingAnswer::authorised(sprintf(
            'founding-registrar: office %s held by %s from day %d; recorded from statutes %s and naming decision %s (filed); recording, not deciding (D-148)',
            $registrar->office->value(),
            $registrar->holder->value(),
            $registrar->from->ordinal(),
            $registrar->statutesRef,
            $registrar->namingDecisionRef,
        ));
    }
}
