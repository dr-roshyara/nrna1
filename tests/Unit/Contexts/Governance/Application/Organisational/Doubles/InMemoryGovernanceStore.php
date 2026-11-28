<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Doubles;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\FunctionalOffices;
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

/**
 * Test double for the S3-1b ports (persistence is S3-1c). Every read returns a copy, so a refused command can never
 * leave a half-changed aggregate behind; only `commit` changes what is stored, all at once, scoped per organisation.
 */
final class InMemoryGovernanceStore implements OrganRepository, PositionRepository, ResolutionRepository, FoundingRegistrarRepository, GovernanceUnitOfWork, FunctionalOffices
{
    /** S3-1d-2: the offices of exactly the act's kind and scope, as copies. */
    public function officesFor(TenantId $organisation, FunctionalAct $act): array
    {
        $out = [];
        foreach ($this->positions as $key => $position) {
            if (str_starts_with($key, $organisation->value() . '|') && $act->isCoveredBy($position->kind())) {
                $out[] = clone $position;
            }
        }

        return $out;
    }

    /** @var array<string, Organ> */
    private array $organs = [];
    /** @var array<string, Position> */
    private array $positions = [];
    /** @var array<string, Resolution> */
    private array $resolutions = [];
    /** @var array<string, FoundingRegistrar> */
    private array $registrars = [];
    /** @var array<string, string> */
    private array $keys = [];
    /** @var list<object> */
    public array $events = [];
    public int $commits = 0;
    public ?string $lastEvidence = null;

    public function findOrgan(TenantId $organisation, OrganId $id): ?Organ
    {
        $organ = $this->organs[$organisation->value() . '|' . $id->value()] ?? null;

        return $organ === null ? null : clone $organ;
    }

    public function findPosition(TenantId $organisation, PositionId $id): ?Position
    {
        $position = $this->positions[$organisation->value() . '|' . $id->value()] ?? null;

        return $position === null ? null : clone $position;
    }

    public function positionsOfOrgan(TenantId $organisation, OrganId $organ): array
    {
        $out = [];
        foreach ($this->positions as $key => $position) {
            if (str_starts_with($key, $organisation->value() . '|') && $position->organ()->equals($organ)) {
                $out[] = clone $position;
            }
        }

        return $out;
    }

    public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
    {
        return $this->resolutions[$organisation->value() . '|' . $id->value()] ?? null;
    }

    /** GB-4: this organisation's resolutions with an attest part naming the package (exact match), as the jsonb filter does. */
    public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array
    {
        $out = [];
        foreach ($this->resolutions as $key => $resolution) {
            if (!str_starts_with($key, $organisation->value() . '|')) {
                continue;
            }
            foreach ($resolution->parts() as $part) {
                // the same superset as the PostgreSQL scan (GB4-1): the string itself, or any number / boolean
                $named = $part->content['package'] ?? null;
                if ($part->type === \App\Contexts\Governance\Domain\Organisational\PartType::AttestRegisterPackage
                    && ($named === $package || is_int($named) || is_float($named) || is_bool($named))) {
                    $out[] = $resolution;
                    break;
                }
            }
        }

        return $out;
    }

    public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
    {
        return $this->registrars[$organisation->value()] ?? null;
    }

    public function recall(TenantId $organisation, IdempotencyKey $key): ?string
    {
        return $this->keys[$organisation->value() . '|' . $key->value()] ?? null;
    }

    /** In memory there is nothing to lock and only commit() changes what is stored: the work runs as it is. Not evidence of PostgreSQL behaviour. */
    public function decide(TenantId $organisation, \Closure $work): mixed
    {
        return $work();
    }

    public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
    {
        $this->lastEvidence = $recordingEvidence;
        $prefix = $organisation->value() . '|';
        foreach ($changes->organs as $organ) {
            $this->organs[$prefix . $organ->id()->value()] = clone $organ;
        }
        foreach ($changes->positions as $position) {
            $this->positions[$prefix . $position->id()->value()] = clone $position;
        }
        foreach ($changes->resolutions as $resolution) {
            $this->resolutions[$prefix . $resolution->id()->value()] = $resolution;
        }
        if ($changes->foundingRegistrar !== null) {
            $this->registrars[$organisation->value()] = $changes->foundingRegistrar;
        }
        $this->keys[$prefix . $key->value()] = $fingerprint;
        array_push($this->events, ...$changes->events);
        ++$this->commits;
    }
}
