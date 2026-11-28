<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ContactSource;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;

/**
 * S-3 implementation-review follow-up (D-447; review `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-
 * independent-implementation-review.md`): S3I-2 (the registrar's reserved key), S3I-3 (a raced R save), S3I-4 (pending R
 * on an idempotent replay), S3I-6 (untested paths), S3I-8 (D-447 (1)).
 */
final class ImplementationReviewFollowUpTest extends PeopleTestCase
{
    /** S3I-2 (a): the registrar's reserved recording key is never a caller's key. */
    public function test_the_registrars_reserved_key_is_refused_before_adoption_s3i2(): void
    {
        $r = $this->recordPerson(PersonRecord::REGISTRAR_RECORDING_KEY, package: null, row: null);

        self::assertSame(O::InvalidInput, $r->outcome);
        self::assertSame(0, $this->repository->count());
        self::assertSame(O::Adopted, $this->adopt()->outcome, 'adoption is never blocked by a caller');
    }

    /** S3I-2 (a): RecordPerson never yields founding:registrar (plan §7), not even on a replay of the reserved key. */
    public function test_the_reserved_key_never_returns_the_registrars_record_s3i2(): void
    {
        $this->adopt();

        $r = $this->recordPerson(PersonRecord::REGISTRAR_RECORDING_KEY, package: null, row: null);

        self::assertSame(O::InvalidInput, $r->outcome);
        self::assertNull($r->entry);
    }

    /** S3I-2 (b): a conflict that leaves the registrar's record absent is an integrity failure, never "store unavailable". */
    public function test_an_adoption_conflict_without_a_registrar_record_fails_closed_s3i2(): void
    {
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo): void {
            // a record that took the reserved key before the guard existed (rebuilt as stored, never re-checked)
            $repo->save(PersonRecord::reconstitute(self::t(), PersonEntry::fromString('person:squatter'), RecordingKey::fromString(PersonRecord::REGISTRAR_RECORDING_KEY),
                null, null, null, null, null, null), null);
        };

        $this->expectException(PersonRecordIntegrityFailure::class);
        $this->adopt();
    }

    /** S3I-3: a retry whose R save loses to a concurrent contact change retries once, then succeeds. */
    public function test_a_reference_save_raced_by_a_contact_change_is_retried_once_s3i3(): void
    {
        $this->references->unavailable = true;
        $entry = $this->recordPerson()->entry;
        $this->references->unavailable = false;
        $this->repository->beforeSave = self::contactChange($entry, 'rival@example.test');

        $r = $this->issueReference($entry);

        self::assertSame(O::Issued, $r->outcome);
        self::assertSame(FakePersonReferences::for(self::t(), PersonEntry::fromString($entry)), $r->personRef);
        self::assertSame('rival@example.test', $this->repository->find(self::t(), PersonEntry::fromString($entry))->record->contactEmail()?->value(), 'the rival kept');
    }

    /** S3I-3: when every save is raced, the outcome is concurrent-change — never "store unavailable". */
    public function test_a_reference_save_that_keeps_losing_is_concurrent_change_s3i3(): void
    {
        $this->references->unavailable = true;
        $entry = $this->recordPerson()->entry;
        $this->references->unavailable = false;
        $n = 0;
        $always = function (InMemoryPersonRecordRepository $repo) use ($entry, &$always, &$n): void {
            (self::contactChange($entry, 'rival' . (++$n) . '@example.test'))($repo);
            $repo->beforeSave = $always;   // race every save
        };
        $this->repository->beforeSave = $always;

        self::assertSame(O::ConcurrentChange, $this->issueReference($entry)->outcome);
    }

    /** S3I-4: an idempotent adoption replay while Identity is still down says the reference is pending. */
    public function test_an_adoption_replay_with_r_still_pending_says_so_s3i4(): void
    {
        $this->references->unavailable = true;
        self::assertSame(O::AdoptedReferencePending, $this->adopt()->outcome);

        self::assertSame(O::AdoptedReferencePending, $this->adopt()->outcome);
    }

    /** S3I-6 (4): "unchanged" writes nothing and keeps the version. */
    public function test_an_unchanged_contact_saves_nothing(): void
    {
        $entry = $this->recordPerson()->entry;
        $before = [$this->repository->saves, $this->repository->find(self::t(), PersonEntry::fromString($entry))->version];

        self::assertSame(O::Unchanged, $this->setContact($entry, 'ada@example.test')->outcome);
        self::assertSame($before, [$this->repository->saves, $this->repository->find(self::t(), PersonEntry::fromString($entry))->version]);
    }

    /** S3I-6 (5): the store failing after Identity issued R leaves the record waiting; the retry gets the same R. */
    public function test_the_store_failing_after_identity_issued_r_leaves_the_record_waiting(): void
    {
        $this->references->onCall = function (): void {
            $this->repository->unavailable = true;   // Identity answers; the R save then fails
        };

        $r = $this->recordPerson();
        self::assertSame(O::RecordedReferencePending, $r->outcome);

        $this->references->onCall = null;
        $this->repository->unavailable = false;
        $retry = $this->issueReference($r->entry);
        self::assertSame([O::Issued, FakePersonReferences::for(self::t(), PersonEntry::fromString($r->entry))], [$retry->outcome, $retry->personRef]);
    }

    /** S3I-6 (6): adoption while the store is down writes nothing and asks Identity nothing. */
    public function test_adoption_while_the_store_is_down(): void
    {
        $this->repository->unavailable = true;

        self::assertSame(O::StoreUnavailable, $this->adopt()->outcome);
        self::assertSame([], $this->references->calls);
    }

    /** S3I-8, D-447 (1): the registrar's record may be given a member number, assigned once like any record. */
    public function test_the_registrars_record_may_be_given_a_number_once_d447(): void
    {
        $this->adopt();

        self::assertSame(O::Assigned, $this->assignNumber('founding:registrar', 'R-1')->outcome);
        self::assertSame(O::RecordAlreadyHasANumber, $this->assignNumber('founding:registrar', 'R-2')->outcome);
    }

    private static function contactChange(string $entry, string $contact): \Closure
    {
        return static function (InMemoryPersonRecordRepository $repo) use ($entry, $contact): void {
            $rival = $repo->find(self::t(), PersonEntry::fromString($entry));
            $rival->record->setContactEmail(ContactEmail::fromString($contact));
            $repo->save($rival->record, $rival->version);
        };
    }
}
