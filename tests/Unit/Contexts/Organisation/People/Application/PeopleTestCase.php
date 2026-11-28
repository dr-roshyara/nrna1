<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application;

use App\Contexts\Organisation\Application\People\AdoptFoundingRegistrarEntry;
use App\Contexts\Organisation\Application\People\AdoptFoundingRegistrarEntryHandler;
use App\Contexts\Organisation\Application\People\AssignMemberNumber;
use App\Contexts\Organisation\Application\People\AssignMemberNumberHandler;
use App\Contexts\Organisation\Application\People\IssuePersonReference;
use App\Contexts\Organisation\Application\People\IssuePersonReferenceHandler;
use App\Contexts\Organisation\Application\People\PersonCommandResult;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Application\People\SetContactEmail;
use App\Contexts\Organisation\Application\People\SetContactEmailHandler;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\SequencePersonEntryGenerator;

/** S-3 (PBDIGIT-427; D-446): shared fixtures for the person-record commands. Synthetic data only (D-427, D-428). */
abstract class PeopleTestCase extends TestCase
{
    protected const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';
    protected const OTHER = 'bbbbbbbb-2222-4222-8222-222222222222';

    protected InMemoryPersonRecordRepository $repository;
    protected FakePersonReferences $references;
    protected SequencePersonEntryGenerator $entries;

    protected function setUp(): void
    {
        $this->repository = new InMemoryPersonRecordRepository();
        $this->references = new FakePersonReferences();
        $this->entries = new SequencePersonEntryGenerator();
    }

    protected static function t(string $org = self::ORG): TenantId
    {
        return TenantId::fromString($org);
    }

    protected function recordPerson(string $key = 'key-1', ?string $name = 'Ada Example', ?string $number = '007', ?string $contact = 'ada@example.test',
        ?string $package = 'pkg-001', ?string $row = 'row-1', string $org = self::ORG): PersonCommandResult
    {
        return (new RecordPersonHandler($this->repository, $this->references, $this->entries))
            ->handle(new RecordPerson(self::t($org), $key, $name, $number, $contact, $package, $row));
    }

    protected function issueReference(string $entry, string $org = self::ORG): PersonCommandResult
    {
        return (new IssuePersonReferenceHandler($this->repository, $this->references))->handle(new IssuePersonReference(self::t($org), $entry));
    }

    protected function setContact(string $entry, string $contact, string $org = self::ORG): PersonCommandResult
    {
        return (new SetContactEmailHandler($this->repository))->handle(new SetContactEmail(self::t($org), $entry, $contact));
    }

    protected function assignNumber(string $entry, string $number, string $org = self::ORG): PersonCommandResult
    {
        return (new AssignMemberNumberHandler($this->repository))->handle(new AssignMemberNumber(self::t($org), $entry, $number));
    }

    protected function adopt(string $org = self::ORG): PersonCommandResult
    {
        return (new AdoptFoundingRegistrarEntryHandler($this->repository, $this->references))->handle(new AdoptFoundingRegistrarEntry(self::t($org)));
    }
}
