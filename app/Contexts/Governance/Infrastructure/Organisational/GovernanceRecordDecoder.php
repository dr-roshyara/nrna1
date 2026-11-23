<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\BasisKind;
use App\Contexts\Governance\Domain\Organisational\InconsistentStoredRecord;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\StoredAttachment;
use App\Contexts\Governance\Domain\Organisational\StoredTenure;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1c (D-332): the ONLY caller of the aggregates' `reconstitute` (GovernanceReconstitutionGuardTest), and the
 * encoder of the JSON columns it reads back. Rows → aggregates exactly; no business rule is re-run here or in the
 * domain. An unreadable row is an InconsistentStoredRecord (a corrupt store, never a user refusal).
 */
final class GovernanceRecordDecoder
{
    /** @param list<object> $attachments rows of gov_organ_attachments, by seq */
    public static function organ(TenantId $organisation, object $row, array $attachments): Organ
    {
        return Organ::reconstitute(
            OrganId::fromString($row->id),
            $organisation,
            Day::of((int) $row->established_on),
            array_map(static fn (object $a): StoredAttachment => new StoredAttachment(
                UnitRef::of($a->unit_organisation, $a->unit_id), Day::of((int) $a->from_day), self::day($a->until_day)), $attachments),
            self::day($row->ended_on),
        );
    }

    /** @param list<object> $tenures rows of gov_tenures, by seq */
    public static function position(TenantId $organisation, object $row, array $tenures): Position
    {
        return Position::reconstitute(
            PositionId::fromString($row->id),
            OrganId::fromString($row->organ_id),
            $organisation,
            self::kind(self::json($row->kind)),
            (bool) $row->exclusive,
            Day::of((int) $row->created_on),
            array_map(static fn (object $t): StoredTenure => new StoredTenure(TenureId::fromString($t->tenure_id), PersonRef::fromString($t->holder),
                Day::of((int) $t->from_day), self::day($t->until_day), self::day($t->ended_on), self::tenureBasis($t)), $tenures),
            self::day($row->abolished_on),
        );
    }

    /** S3-1d-2 (D-358): the stored basis of a term; null for a term recorded before it was stored (never authorises, D-357). */
    private static function tenureBasis(object $t): ?Basis
    {
        return match ($t->basis_kind ?? null) {
            null => null,
            BasisKind::ResolutionPart->value => Basis::resolutionPart(ResolutionId::fromString((string) $t->basis_resolution_id), PartId::fromString((string) $t->basis_part_id)),
            BasisKind::RegistrarRecord->value => Basis::registrarRecord((string) $t->basis_reference),
            BasisKind::RuleEffect->value => Basis::ruleEffect((string) $t->basis_reference),
            default => throw new InconsistentStoredRecord('tenure ' . $t->tenure_id, 'an unknown basis kind'),
        };
    }

    public static function resolution(TenantId $organisation, object $row): Resolution
    {
        return Resolution::reconstitute(
            ResolutionId::fromString($row->id),
            $organisation,
            OrganId::fromString($row->decider),
            self::sitting(self::json($row->sitting)),
            Day::of((int) $row->decision_day),
            array_values(array_map('strval', self::json($row->procedure_evidence))),
            PersonRef::fromString($row->recorder),
            PositionId::fromString($row->recording_authority),
            array_map(self::part(...), self::json($row->parts)),
        );
    }

    public static function foundingRegistrar(TenantId $organisation, object $row): FoundingRegistrar
    {
        return FoundingRegistrar::reconstitute($organisation, PositionId::fromString($row->office), PersonRef::fromString($row->holder),
            Day::of((int) $row->from_day), $row->statutes_ref, $row->naming_decision_ref);
    }

    /** @return array<string, mixed> */
    public static function encodeKind(PositionKind $kind): array
    {
        return ['kind' => $kind->kind, 'title' => $kind->title, 'seriesRef' => $kind->seriesRef, 'forumRef' => $kind->forumRef,
            'unitScope' => $kind->unitScope === null ? null : self::encodeUnit($kind->unitScope)];
    }

    /** @return array<string, mixed> */
    public static function encodeSitting(SittingRef $sitting): array
    {
        return ['ref' => $sitting->ref, 'date' => $sitting->date->ordinal(), 'evidenceRef' => $sitting->evidenceRef];
    }

    /** @return array<string, mixed> */
    public static function encodePart(Part $part): array
    {
        $e = $part->evaluation;

        return [
            'id' => $part->id->value(),
            'type' => $part->type->value,
            'content' => $part->content,
            'effectiveOn' => $part->effectiveOn->ordinal(),
            'evaluation' => [
                'kind' => $e->kind->value,
                'ruleRef' => $e->ruleRef(),
                'policyVersion' => $e->policyVersion(),
                'citation' => $e->citation === null ? null : ['provision' => $e->citation->provision, 'documentVersion' => $e->citation->documentVersion, 'fingerprint' => $e->citation->fingerprint],
                'sitting' => $e->sitting === null ? null : self::encodeSitting($e->sitting),
                'recorder' => $e->recorder?->value(),
                'recordingAuthority' => $e->recordingAuthority?->value(),
                'attachment' => $e->attachment === null ? null : self::encodeUnit($e->attachment),
                'conditions' => $e->conditions,
                'diagnostic' => $e->diagnostic,
            ],
        ];
    }

    /** @return array{organisationId: string, unitId: string} */
    public static function encodeUnit(UnitRef $unit): array
    {
        return ['organisationId' => $unit->organisationId(), 'unitId' => $unit->unitId()];
    }

    private static function day(mixed $value): ?Day
    {
        return $value === null ? null : Day::of((int) $value);
    }

    /** @return array<mixed> */
    private static function json(mixed $value): array
    {
        $decoded = is_string($value) ? json_decode($value, true, 512, JSON_THROW_ON_ERROR) : $value;
        if (!is_array($decoded)) {
            throw new InconsistentStoredRecord('governance row', 'a JSON column is not an object or array');
        }

        return $decoded;
    }

    /** @param array<string, mixed> $k */
    private static function kind(array $k): PositionKind
    {
        return match ($k['kind'] ?? null) {
            'ordinary' => PositionKind::ordinary((string) $k['title']),
            'newsletter-editor' => PositionKind::newsletterEditor((string) $k['seriesRef'], UnitRef::of($k['unitScope']['organisationId'], $k['unitScope']['unitId'])),
            'forum-moderator' => PositionKind::forumModerator((string) $k['forumRef']),
            default => throw new InconsistentStoredRecord('position', 'an unknown office kind'),
        };
    }

    /** @param array<string, mixed> $s */
    private static function sitting(array $s): SittingRef
    {
        return SittingRef::of((string) $s['ref'], Day::of((int) $s['date']), (string) $s['evidenceRef']);
    }

    /** @param array<string, mixed> $p */
    private static function part(array $p): Part
    {
        $e = $p['evaluation'];
        $evaluation = match (CompetenceKind::from($e['kind'])) {
            CompetenceKind::WorkedOut => CompetenceEvaluation::workedOut($e['ruleRef'], $e['policyVersion'], $e['conditions']),
            CompetenceKind::Asserted => CompetenceEvaluation::asserted(
                RuleCitation::of($e['citation']['provision'], $e['citation']['documentVersion'], $e['citation']['fingerprint']),
                self::sitting($e['sitting']), PersonRef::fromString($e['recorder']), PositionId::fromString($e['recordingAuthority']),
                UnitRef::of($e['attachment']['organisationId'], $e['attachment']['unitId'])),
            CompetenceKind::GapDeclared => CompetenceEvaluation::gapDeclared($e['ruleRef'], $e['policyVersion'], (string) $e['diagnostic']),
            CompetenceKind::Contradiction => CompetenceEvaluation::contradiction($e['ruleRef'], $e['policyVersion'], (string) $e['diagnostic']),
        };

        return Part::of(PartId::fromString($p['id']), PartType::from($p['type']), $p['content'], Day::of((int) $p['effectiveOn']), $evaluation);
    }
}
