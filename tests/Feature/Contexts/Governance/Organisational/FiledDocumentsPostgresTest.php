<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrarHandler;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocument;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocumentHandler;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\AnswerKind;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FilingResult;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Infrastructure\Organisational\FoundingRegistrarRecordingAuthority;
use App\Contexts\Governance\Infrastructure\Organisational\PostgresFiledDocuments;
use App\Contexts\Governance\Infrastructure\Organisational\RoutedFiledDocuments;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1 … G-3; D-101, D-148, D-340) on two REAL organisation databases (GovernancePostgresTestCase):
 * - a founding document is stored in the organisation's OWN database: bytes, reference, media type, byte length,
 *   fingerprint (computed from the stored bytes; the database checks it) and filing time; append-only;
 * - identical re-filing changes nothing; different content under the same reference is refused;
 * - isFiled reads only the organisation's own database, on the same connection the decision lock uses (D-340);
 * - the production wiring: FiledDocuments, FiledDocumentsRecorder and RecordingAuthorityPort are bound, routed to the
 *   organisation of the operation only; the founding registrar can now be recorded and checked outside tests.
 * Synthetic data only (D-427, D-428).
 */
final class FiledDocumentsPostgresTest extends GovernancePostgresTestCase
{
    private const STATUTES = "%PDF-1.7\n% synthetic statutes of the PublicDigit Synthetic Pilot (fictitious)\n\0\xff";
    private const NAMING = "%PDF-1.7\n% synthetic founding decision naming the registrar (fictitious)\n";

    private function filedDocuments(string $organisation): PostgresFiledDocuments
    {
        return new PostgresFiledDocuments($this->contexts[$organisation]->connection);
    }

    private static function document(string $organisation, string $ref, string $bytes, string $type = 'application/pdf'): FoundingDocument
    {
        return FoundingDocument::of(TenantId::fromString($organisation), $ref, $type, $bytes);
    }

    private function row(string $organisation, string $ref): ?object
    {
        return $this->contexts[$organisation]->connection->selectOne(
            "SELECT document_ref, media_type, byte_length, fingerprint, encode(content, 'hex') AS hex, filed_at FROM gov_filed_documents WHERE organisation_id = ? AND document_ref = ?",
            [$organisation, $ref],
        );
    }

    private function routedTo(string $organisation): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[$organisation]);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    // ---- G-1 / G-2: what is stored ----

    public function test_a_filed_document_keeps_its_exact_bytes_and_metadata_in_the_organisations_own_database(): void
    {
        $this->assertSame(FilingResult::Filed, $this->filedDocuments(self::A)->file(self::document(self::A, 'doc:statutes', self::STATUTES)));

        $row = $this->row(self::A, 'doc:statutes');
        $this->assertSame(bin2hex(self::STATUTES), $row->hex, 'the exact bytes, including NUL and 0xFF');
        $this->assertSame(['application/pdf', strlen(self::STATUTES), 'sha256:' . hash('sha256', self::STATUTES)], [$row->media_type, (int) $row->byte_length, $row->fingerprint]);
        $this->assertNotNull($row->filed_at);
        $this->assertNull($this->row(self::B, 'doc:statutes'), 'D-101: nothing in another organisation\'s database');
    }

    public function test_is_filed_answers_from_the_organisations_own_database_only(): void
    {
        $this->filedDocuments(self::A)->file(self::document(self::A, 'doc:statutes', self::STATUTES));

        $this->assertTrue($this->filedDocuments(self::A)->isFiled(TenantId::fromString(self::A), 'doc:statutes'));
        $this->assertFalse($this->filedDocuments(self::A)->isFiled(TenantId::fromString(self::A), 'doc:missing'));
        $this->assertFalse($this->filedDocuments(self::B)->isFiled(TenantId::fromString(self::B), 'doc:statutes'));
    }

    public function test_a_five_megabyte_document_is_stored_whole(): void
    {
        $bytes = random_bytes(5_242_880);
        $this->filedDocuments(self::A)->file(self::document(self::A, 'doc:large', $bytes));

        $row = $this->contexts[self::A]->connection->selectOne("SELECT byte_length, fingerprint FROM gov_filed_documents WHERE document_ref = 'doc:large'");
        $this->assertSame([5_242_880, 'sha256:' . hash('sha256', $bytes)], [(int) $row->byte_length, $row->fingerprint]);
    }

    // ---- idempotency and conflict ----

    public function test_identical_refiling_changes_nothing_and_different_content_is_refused(): void
    {
        $store = $this->filedDocuments(self::A);
        $store->file(self::document(self::A, 'doc:statutes', self::STATUTES));
        $before = $this->row(self::A, 'doc:statutes');

        $this->assertSame(FilingResult::AlreadyFiled, $store->file(self::document(self::A, 'doc:statutes', self::STATUTES)));
        $this->assertSame(FilingResult::ConflictingContent, $store->file(self::document(self::A, 'doc:statutes', self::NAMING)));
        $this->assertSame(FilingResult::ConflictingContent, $store->file(self::document(self::A, 'doc:statutes', self::STATUTES, 'text/plain')), 'same bytes, other media type: not the same filing');

        $this->assertEquals($before, $this->row(self::A, 'doc:statutes'), 'the original record is untouched');
        $this->assertSame(1, (int) $this->contexts[self::A]->connection->selectOne('SELECT count(*) AS n FROM gov_filed_documents')->n);
    }

    // ---- append-only at the database boundary ----

    public function test_a_filed_document_is_never_changed_deleted_or_truncated(): void
    {
        $this->filedDocuments(self::A)->file(self::document(self::A, 'doc:statutes', self::STATUTES));
        $db = $this->contexts[self::A]->connection;
        foreach ([
            'update' => fn () => $db->update("UPDATE gov_filed_documents SET media_type = 'text/plain'"),
            'delete' => fn () => $db->delete('DELETE FROM gov_filed_documents'),
            'truncate' => fn () => $db->statement('TRUNCATE gov_filed_documents'),
        ] as $what => $attempt) {
            try {
                $db->transaction($attempt);
                $this->fail("{$what} succeeded");
            } catch (QueryException $e) {
                $this->assertSame('P0001', $e->getCode(), "{$what}: refused by the trigger");
            }
        }
        $this->assertNotNull($this->row(self::A, 'doc:statutes'));
    }

    public function test_the_schema_refuses_a_fingerprint_or_length_that_does_not_match_the_stored_bytes(): void
    {
        $db = $this->contexts[self::A]->connection;
        $insert = fn (array $over) => $db->transaction(fn () => $db->insert(
            "INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint) VALUES (?, ?, ?, decode(?, 'hex'), ?, ?)",
            array_values(array_replace(['o' => self::A, 'ref' => 'doc:x', 'type' => 'application/pdf', 'hex' => bin2hex('abc'), 'len' => 3, 'fp' => 'sha256:' . hash('sha256', 'abc')], $over)),
        ));
        foreach ([
            'fingerprint of other bytes' => [['fp' => 'sha256:' . hash('sha256', 'abd')], '23514'],
            'wrong length' => [['len' => 4], '23514'],
            'empty content' => [['hex' => '', 'len' => 0, 'fp' => 'sha256:' . hash('sha256', '')], '23514'],
            'another organisation' => [['o' => self::B], '23503'],
            'bad media type' => [['type' => 'PDF'], '23514'],
        ] as $what => [$over, $sqlstate]) {
            try {
                $insert($over);
                $this->fail("{$what} accepted");
            } catch (QueryException $e) {
                $this->assertSame($sqlstate, $e->getCode(), $what);
            }
        }
        $insert([]);   // the helper's data is valid
        $this->assertNotNull($this->row(self::A, 'doc:x'));
    }

    public function test_where_the_organisation_set_never_ran_the_store_fails_and_never_answers_filed(): void
    {
        // D-431 G-4, link 4: the CENTRAL test database never receives the organisation migration set, like a protected
        // target where the approval gate refused it. The adapter has no fallback: the missing relation is an error.
        try {
            (new PostgresFiledDocuments(\Illuminate\Support\Facades\DB::connection()))->isFiled(TenantId::fromString(self::A), 'doc:statutes');
            $this->fail('answered without the table');
        } catch (QueryException $e) {
            $this->assertSame('42P01', $e->getCode(), 'undefined table, not a "filed" or "not filed" answer');
        }
    }

    // ---- D-340: the same connection the decision lock uses ----

    public function test_is_filed_runs_on_the_organisation_connection_and_sees_the_open_transaction(): void
    {
        // a row written in the open transaction (directly: since GB1-3 a filing never runs inside a caller's transaction)
        $db = $this->contexts[self::A]->connection;
        $db->beginTransaction();
        try {
            $db->insert("INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint)
                SELECT ?, 'doc:statutes', 'application/pdf', c, octet_length(c), 'sha256:' || encode(sha256(c), 'hex') FROM (SELECT decode(?, 'hex') AS c) AS d",
                [self::A, bin2hex(self::STATUTES)]);
            $this->routedTo(self::A);
            $this->assertTrue($this->app->make(FiledDocuments::class)->isFiled(TenantId::fromString(self::A), 'doc:statutes'),
                'D-340: the routed read port uses the routed connection itself, so it sees the uncommitted filing (no second connection, no external I/O)');
        } finally {
            $db->rollBack();
        }
        $this->assertNull($this->row(self::A, 'doc:statutes'), 'rolled back with the surrounding transaction');
    }

    // ---- review follow-up ----

    public function test_a_failed_filing_never_carries_the_documents_bytes_in_its_error(): void
    {
        // review GB1-1: Laravel's QueryException message contains every binding (here, the bytes as hex). A database
        // failure must surface without them. Provoked by a foreign-key violation: B's document in A's database.
        $bytes = "secret synthetic content \0\xff " . str_repeat('Z', 64);
        try {
            $this->filedDocuments(self::A)->file(self::document(self::B, 'doc:statutes', $bytes));
            $this->fail('the foreign-key violation was not reported');
        } catch (\RuntimeException $e) {
            $this->assertNotInstanceOf(QueryException::class, $e);
            $this->assertNull($e->getPrevious(), 'the QueryException (and its bindings) is not chained');
            $this->assertStringContainsString('23503', $e->getMessage());
            $this->assertStringContainsString('doc:statutes', $e->getMessage());
            $this->assertStringNotContainsString(bin2hex($bytes), $e->getMessage());
            $this->assertStringNotContainsString(substr(bin2hex($bytes), 0, 16), $e->getMessage());
        }
    }

    public function test_a_filing_never_runs_inside_a_callers_transaction(): void
    {
        // review GB1-3: inside an open transaction, "Filed" could still be rolled back by the caller. Refused, like
        // PostgresGovernanceStore::decide (F-R2); nothing is written.
        $db = $this->contexts[self::A]->connection;
        $db->beginTransaction();
        try {
            $this->filedDocuments(self::A)->file(self::document(self::A, 'doc:statutes', self::STATUTES));
            $this->fail('filed inside a caller\'s transaction');
        } catch (\LogicException) {
            $this->addToAssertionCount(1);
        } finally {
            $db->rollBack();
        }
        $this->assertNull($this->row(self::A, 'doc:statutes'));
    }

    public function test_through_the_command_an_identical_refiling_is_replayed_and_other_content_is_a_named_conflict(): void
    {
        // review GB1-7: the AlreadyFiled and DocumentConflict paths end to end on PostgreSQL
        $this->routedTo(self::A);
        $file = fn (string $bytes) => $this->app->make(FileFoundingDocumentHandler::class)
            ->handle(new FileFoundingDocument(self::A, 'doc:statutes', 'application/pdf', $bytes, 'sha256:' . hash('sha256', $bytes)));

        $this->assertSame(OutcomeKind::Recorded, $file(self::STATUTES)->kind);
        $this->assertSame(OutcomeKind::Replayed, $file(self::STATUTES)->kind);
        $conflict = $file(self::NAMING);
        $this->assertSame(ApplicationRefusal::DocumentConflict, $conflict->refusal);
        $this->assertSame(bin2hex(self::STATUTES), $this->row(self::A, 'doc:statutes')->hex, 'the first filing stands');
    }

    public function test_input_the_database_would_refuse_is_refused_by_the_command_and_never_reaches_it(): void
    {
        // review GB1-2, end to end: a trailing newline in the reference passes PHP's `$` but not PostgreSQL's
        $this->routedTo(self::A);
        $outcome = $this->app->make(FileFoundingDocumentHandler::class)
            ->handle(new FileFoundingDocument(self::A, "doc:statutes\n", 'application/pdf', self::STATUTES, 'sha256:' . hash('sha256', self::STATUTES)));

        $this->assertSame(ApplicationRefusal::InvalidDocument, $outcome->refusal);
        $this->assertSame(0, (int) $this->contexts[self::A]->connection->selectOne('SELECT count(*) AS n FROM gov_filed_documents')->n);
    }

    public function test_a_filing_outside_a_routed_operation_is_refused_before_anything_is_written(): void
    {
        // review GB1-7: no OrganisationContext at all
        $this->app->forgetScopedInstances();
        $this->app->forgetInstance(OrganisationContext::class);

        try {
            $this->app->make(FileFoundingDocumentHandler::class)
                ->handle(new FileFoundingDocument(self::A, 'doc:statutes', 'application/pdf', self::STATUTES, 'sha256:' . hash('sha256', self::STATUTES)));
            $this->fail('filed outside a routed operation');
        } catch (NotTheRoutedOrganisation) {
            $this->addToAssertionCount(1);
        }
        $this->assertNull($this->row(self::A, 'doc:statutes'));
    }

    public function test_concurrent_identical_and_conflicting_filings_wait_and_are_answered_from_the_first(): void
    {
        // review GB1-7: a second session holds an uncommitted filing of the same reference; ours waits on the primary key,
        // then answers from the committed row
        foreach (['identical' => [self::STATUTES, FilingResult::AlreadyFiled], 'conflicting' => [self::NAMING, FilingResult::ConflictingContent]] as $case => [$ours, $expected]) {
            $ref = "doc:race-{$case}";
            [$result, $waited] = $this->whileAnotherSessionHolds($ref, self::STATUTES,
                fn (): FilingResult => $this->filedDocuments(self::A)->file(self::document(self::A, $ref, $ours)));
            $this->assertGreaterThan(400, $waited, "{$case}: waited for the other session");
            $this->assertSame($expected, $result, $case);
            $this->assertSame(bin2hex(self::STATUTES), $this->row(self::A, $ref)->hex, "{$case}: the first filing stands");
        }
    }

    /**
     * A forked child opens its OWN connection to organisation A's database (never the inherited one), files $bytes under
     * $ref in an open transaction, holds it for 800 ms, commits, and is killed; the parent then runs $contender.
     *
     * @return array{0: mixed, 1: int}
     */
    private function whileAnotherSessionHolds(string $ref, string $bytes, \Closure $contender): array
    {
        $c = $this->contexts[self::A]->connection->getConfig();
        $dir = sys_get_temp_dir() . '/pbdigit420-gb1-' . bin2hex(random_bytes(5));
        mkdir($dir);
        $pid = pcntl_fork();
        if ($pid === 0) {
            try {
                $pdo = new \PDO("pgsql:host={$c['host']};port={$c['port']};dbname={$c['database']}", $c['username'], $c['password']);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                $pdo->beginTransaction();
                $pdo->prepare("INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint)
                    SELECT ?, ?, 'application/pdf', d.c, octet_length(d.c), 'sha256:' || encode(sha256(d.c), 'hex') FROM (SELECT decode(?, 'hex') AS c) AS d")
                    ->execute([self::A, $ref, bin2hex($bytes)]);
                touch("$dir/holding");
                usleep(800_000);
                $pdo->commit();
            } catch (\Throwable $e) {
                file_put_contents("$dir/holder-error", $e::class . ': ' . $e->getMessage());
            } finally {
                touch("$dir/holding");
                posix_kill(posix_getpid(), SIGKILL);
            }
        }
        $deadline = hrtime(true) + 60_000_000_000;
        while (!file_exists("$dir/holding")) {
            if (hrtime(true) > $deadline) {
                posix_kill($pid, SIGKILL);
                pcntl_waitpid($pid, $status);
                throw new \RuntimeException('the other session never started within 60 s');
            }
            usleep(1000);
        }
        usleep(100_000);
        $start = hrtime(true);
        $result = $contender();
        $waited = (int) ((hrtime(true) - $start) / 1_000_000);
        pcntl_waitpid($pid, $status);
        if (file_exists("$dir/holder-error")) {
            throw new \RuntimeException('the other session failed: ' . file_get_contents("$dir/holder-error"));
        }

        return [$result, $waited];
    }

    // ---- G-3: the production wiring ----

    public function test_the_ports_are_bound_to_the_routed_adapter_and_refuse_another_organisation(): void
    {
        $this->routedTo(self::A);
        $this->assertInstanceOf(RoutedFiledDocuments::class, $this->app->make(FiledDocuments::class));
        $this->assertInstanceOf(RoutedFiledDocuments::class, $this->app->make(FiledDocumentsRecorder::class));
        $this->assertInstanceOf(FoundingRegistrarRecordingAuthority::class, $this->app->make(RecordingAuthorityPort::class));

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(FiledDocuments::class)->isFiled(TenantId::fromString(self::B), 'doc:statutes');
    }

    public function test_filing_through_the_command_reaches_only_the_routed_organisation(): void
    {
        $this->routedTo(self::A);
        $outcome = $this->app->make(FileFoundingDocumentHandler::class)->handle(
            new FileFoundingDocument(self::A, 'doc:statutes', 'application/pdf', self::STATUTES, 'sha256:' . hash('sha256', self::STATUTES)));

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
        $this->assertNotNull($this->row(self::A, 'doc:statutes'));
        $this->assertNull($this->row(self::B, 'doc:statutes'));

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(FileFoundingDocumentHandler::class)->handle(
            new FileFoundingDocument(self::B, 'doc:statutes', 'application/pdf', self::STATUTES, 'sha256:' . hash('sha256', self::STATUTES)));
    }

    public function test_the_founding_registrar_is_recorded_and_recognised_outside_tests_once_both_documents_are_filed(): void
    {
        $this->routedTo(self::A);
        $boot = fn (string $key) => $this->app->make(BootstrapFoundingRegistrarHandler::class)
            ->handle(new BootstrapFoundingRegistrar(self::A, 'registrar', 'P-founder', 1, 'doc:statutes', 'doc:naming', $key));

        $refused = $boot('boot-1');
        $this->assertSame(ApplicationRefusal::DocumentNotFiled, $refused->refusal, 'before filing: refused, nothing recorded');

        $file = fn (string $ref, string $bytes) => $this->app->make(FileFoundingDocumentHandler::class)
            ->handle(new FileFoundingDocument(self::A, $ref, 'application/pdf', $bytes, 'sha256:' . hash('sha256', $bytes)));
        $file('doc:statutes', self::STATUTES);
        $file('doc:naming', self::NAMING);
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[self::A]);

        $this->assertSame(OutcomeKind::Recorded, $boot('boot-2')->kind);
        $answer = $this->app->make(RecordingAuthorityPort::class)->check(new RecordingRequest(TenantId::fromString(self::A),
            PersonRef::fromString('P-founder'), PositionId::fromString('registrar'), Day::of(5), RecordingAct::EstablishOrgan, IdempotencyKey::fromString('k-1')));
        $this->assertSame(AnswerKind::Authorised, $answer->kind, 'the S-1 authority, now bound, recognises the registrar from the filed documents');
    }
}
