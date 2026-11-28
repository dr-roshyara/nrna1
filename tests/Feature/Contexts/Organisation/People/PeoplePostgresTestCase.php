<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\People;

use App\Contexts\Identity\Application\IssueReference;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonName;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Organisation\Infrastructure\People\IdentityPersonReferences;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Organisation\Calendar\OrganisationCalendarPostgresTestCase;

/**
 * S-3 (PBDIGIT-427; D-446) on the throwaway cluster only (scripts/testing/membership-pg.sh): two REAL organisation
 * databases migrated with the organisation migration set (now including the person-record migration), and Identity's
 * central reference store on the harness's central database. Never the development database. Synthetic data only.
 */
abstract class PeoplePostgresTestCase extends OrganisationCalendarPostgresTestCase
{
    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    protected function route(string $organisation): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[$organisation]);
    }

    protected static function person(string $organisation, string $entry, string $key, ?string $number = null, ?string $contact = null,
        ?string $package = null, ?string $row = null, ?string $name = 'Synthetic Person'): PersonRecord
    {
        return PersonRecord::record(self::org($organisation), PersonEntry::fromString($entry), RecordingKey::fromString($key),
            $name === null ? null : PersonName::fromString($name), $number === null ? null : MemberNumber::fromString($number),
            $contact === null ? null : ContactEmail::fromString($contact), $package === null ? null : ImportOrigin::of($package, (string) $row));
    }

    /** Identity's real IssueReference on the harness's central database, behind Organisation's own adapter. */
    protected static function identity(): IdentityPersonReferences
    {
        return new IdentityPersonReferences(new IssueReference(new PostgresIssuedReferences(DB::connection())));
    }
}
