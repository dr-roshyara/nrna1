<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * S3-1c (D-335): the Governance ports on ONE organisation database (the connection it is given; RoutedGovernanceStore
 * supplies the routed one).
 *
 * `commit` is ONE transaction: the aggregates, the recording (idempotency key, fingerprint, authority evidence) and an
 * outbox row per event commit together or not at all. Reads rebuild through GovernanceRecordDecoder (D-332).
 * `$afterWrite` is a test seam only (failure injection after 'aggregates', 'recording', 'outbox'); production passes null.
 */
class PostgresGovernanceStore implements OrganRepository, PositionRepository, ResolutionRepository, FoundingRegistrarRepository, GovernanceUnitOfWork
{
    public function __construct(private readonly Connection $db, private readonly ?\Closure $afterWrite = null)
    {
    }

    public function findOrgan(TenantId $organisation, OrganId $id): ?Organ
    {
        $row = $this->db->selectOne('SELECT * FROM gov_organs WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : $this->organFrom($organisation, $row);
    }

    public function findPosition(TenantId $organisation, PositionId $id): ?Position
    {
        $row = $this->db->selectOne('SELECT * FROM gov_positions WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : $this->positionFrom($organisation, $row);
    }

    public function positionsOfOrgan(TenantId $organisation, OrganId $organ): array
    {
        $rows = $this->db->select('SELECT * FROM gov_positions WHERE organisation_id = ? AND organ_id = ? ORDER BY id', [$organisation->value(), $organ->value()]);

        return array_map(fn (object $row): Position => $this->positionFrom($organisation, $row), $rows);
    }

    public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
    {
        $row = $this->db->selectOne('SELECT * FROM gov_resolutions WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : GovernanceRecordDecoder::resolution($organisation, $row);
    }

    public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
    {
        $row = $this->db->selectOne('SELECT * FROM gov_founding_registrars WHERE organisation_id = ?', [$organisation->value()]);

        return $row === null ? null : GovernanceRecordDecoder::foundingRegistrar($organisation, $row);
    }

    public function recall(TenantId $organisation, IdempotencyKey $key): ?string
    {
        $row = $this->db->selectOne('SELECT fingerprint FROM gov_recordings WHERE organisation_id = ? AND idempotency_key = ?', [$organisation->value(), $key->value()]);

        return $row?->fingerprint;
    }

    public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
    {
        $this->db->transaction(function () use ($organisation, $key, $fingerprint, $changes, $recordingEvidence): void {
            $o = $organisation->value();
            foreach ($changes->organs as $organ) {
                $this->writeOrgan($o, $organ);
            }
            foreach ($changes->positions as $position) {
                $this->writePosition($o, $position);
            }
            foreach ($changes->resolutions as $resolution) {
                $this->writeResolution($o, $resolution);
            }
            if ($changes->foundingRegistrar !== null) {
                $r = $changes->foundingRegistrar;
                $this->db->insert('INSERT INTO gov_founding_registrars (organisation_id, office, holder, from_day, statutes_ref, naming_decision_ref) VALUES (?, ?, ?, ?, ?, ?)',
                    [$o, $r->office->value(), $r->holder->value(), $r->from->ordinal(), $r->statutesRef, $r->namingDecisionRef]);
            }
            $this->written('aggregates');

            $this->db->insert('INSERT INTO gov_recordings (organisation_id, idempotency_key, fingerprint, recording_evidence) VALUES (?, ?, ?, ?)',
                [$o, $key->value(), $fingerprint, $recordingEvidence]);
            $this->written('recording');

            foreach ($changes->events as $event) {
                GovernanceEventOutbox::write($this->db, $organisation, $event);
            }
            $this->written('outbox');
        });
    }

    private function written(string $stage): void
    {
        if ($this->afterWrite !== null) {
            ($this->afterWrite)($stage);
        }
    }

    private function organFrom(TenantId $organisation, object $row): Organ
    {
        $attachments = $this->db->select('SELECT * FROM gov_organ_attachments WHERE organisation_id = ? AND organ_id = ? ORDER BY seq', [$organisation->value(), $row->id]);

        return GovernanceRecordDecoder::organ($organisation, $row, $attachments);
    }

    private function positionFrom(TenantId $organisation, object $row): Position
    {
        $tenures = $this->db->select('SELECT * FROM gov_tenures WHERE organisation_id = ? AND position_id = ? ORDER BY seq', [$organisation->value(), $row->id]);

        return GovernanceRecordDecoder::position($organisation, $row, $tenures);
    }

    private function writeOrgan(string $o, Organ $organ): void
    {
        $this->db->statement('INSERT INTO gov_organs (organisation_id, id, established_on, ended_on) VALUES (?, ?, ?, ?)
            ON CONFLICT (organisation_id, id) DO UPDATE SET ended_on = EXCLUDED.ended_on',
            [$o, $organ->id()->value(), $organ->establishedOn()->ordinal(), $organ->endedOn()?->ordinal()]);
        foreach ($organ->storedAttachments() as $i => $a) {
            $this->db->statement('INSERT INTO gov_organ_attachments (organisation_id, organ_id, seq, unit_organisation, unit_id, from_day, until_day) VALUES (?, ?, ?, ?, ?, ?, ?)
                ON CONFLICT (organisation_id, organ_id, seq) DO UPDATE SET until_day = EXCLUDED.until_day',
                [$o, $organ->id()->value(), $i + 1, $a->unit->organisationId(), $a->unit->unitId(), $a->from->ordinal(), $a->until?->ordinal()]);
        }
    }

    private function writePosition(string $o, Position $position): void
    {
        $this->db->statement('INSERT INTO gov_positions (organisation_id, id, organ_id, kind, exclusive, created_on, abolished_on) VALUES (?, ?, ?, ?::jsonb, ?, ?, ?)
            ON CONFLICT (organisation_id, id) DO UPDATE SET abolished_on = EXCLUDED.abolished_on',
            [$o, $position->id()->value(), $position->organ()->value(), json_encode(GovernanceRecordDecoder::encodeKind($position->kind()), JSON_THROW_ON_ERROR),
                $position->isExclusive(), $position->createdOn()->ordinal(), $position->abolishedOn()?->ordinal()]);
        foreach ($position->storedTenures() as $i => $t) {
            $this->db->statement('INSERT INTO gov_tenures (organisation_id, position_id, seq, tenure_id, holder, from_day, until_day, ended_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON CONFLICT (organisation_id, position_id, seq) DO UPDATE SET ended_on = EXCLUDED.ended_on',
                [$o, $position->id()->value(), $i + 1, $t->id->value(), $t->holder->value(), $t->from->ordinal(), $t->until?->ordinal(), $t->endedOn?->ordinal()]);
        }
    }

    private function writeResolution(string $o, Resolution $r): void
    {
        $this->db->insert('INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            VALUES (?, ?, ?, ?::jsonb, ?, ?::jsonb, ?, ?, ?::jsonb)', [
            $o, $r->id()->value(), $r->decider()->value(), json_encode(GovernanceRecordDecoder::encodeSitting($r->sitting()), JSON_THROW_ON_ERROR),
            $r->decisionDate()->ordinal(), json_encode($r->procedureEvidence(), JSON_THROW_ON_ERROR), $r->recorder()->value(), $r->recordingAuthority()->value(),
            json_encode(array_map(GovernanceRecordDecoder::encodePart(...), $r->parts()), JSON_THROW_ON_ERROR),
        ]);
    }
}
