<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocument;
use App\Contexts\Governance\Application\Organisational\FileFoundingDocumentHandler;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FilingResult;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-420 GB-1 (D-431 G-2, G-3): the filing command. The expected fingerprint is CHECKED against the one computed
 * from the bytes, never trusted; nothing reaches the store when it differs or when the document is malformed. The
 * store decides idempotency (identical → replayed) and conflict (different content under the same reference → refused).
 */
final class FileFoundingDocumentTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const BYTES = "synthetic statutes of the PublicDigit Synthetic Pilot\0";

    /** @return FiledDocumentsRecorder&object{filed: list<FoundingDocument>} */
    private static function recorder(FilingResult $answer = FilingResult::Filed): FiledDocumentsRecorder
    {
        return new class ($answer) implements FiledDocumentsRecorder {
            /** @var list<FoundingDocument> */
            public array $filed = [];

            public function __construct(private readonly FilingResult $answer)
            {
            }

            public function file(FoundingDocument $document): FilingResult
            {
                $this->filed[] = $document;

                return $this->answer;
            }
        };
    }

    private static function command(?string $expected = null, string $bytes = self::BYTES, string $ref = 'doc:statutes-v1', string $type = 'application/pdf'): FileFoundingDocument
    {
        return new FileFoundingDocument(self::O, $ref, $type, $bytes, $expected ?? 'sha256:' . hash('sha256', $bytes));
    }

    public function test_a_valid_document_with_the_matching_fingerprint_is_filed(): void
    {
        $recorder = self::recorder();
        $outcome = (new FileFoundingDocumentHandler($recorder))->handle(self::command());

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
        $this->assertSame([], $outcome->events, 'filing publishes no event (no consumer; D-431 scope)');
        $this->assertCount(1, $recorder->filed);
        $this->assertSame(self::BYTES, $recorder->filed[0]->bytes);
        $this->assertSame(self::O, $recorder->filed[0]->organisation->value());
    }

    public function test_an_expected_fingerprint_that_differs_from_the_bytes_is_refused_and_nothing_is_filed(): void
    {
        $recorder = self::recorder();
        $outcome = (new FileFoundingDocumentHandler($recorder))->handle(self::command('sha256:' . hash('sha256', 'other bytes')));

        $this->assertSame(ApplicationRefusal::FingerprintMismatch, $outcome->refusal);
        $this->assertSame([], $recorder->filed);
    }

    public function test_a_malformed_document_or_expected_fingerprint_is_refused_and_nothing_is_filed(): void
    {
        foreach ([
            'malformed fingerprint' => self::command('sha256:XYZ'),
            'empty bytes' => self::command(null, ''),
            'too large' => self::command(null, str_repeat('x', 5_242_881)),
            'bad reference' => self::command(null, self::BYTES, 'has space'),
            'bad media type' => self::command(null, self::BYTES, 'doc:x', 'pdf'),
        ] as $what => $command) {
            $recorder = self::recorder();
            $outcome = (new FileFoundingDocumentHandler($recorder))->handle($command);
            $this->assertSame(ApplicationRefusal::InvalidDocument, $outcome->refusal, $what);
            $this->assertSame([], $recorder->filed, $what);
        }
    }

    public function test_a_malformed_organisation_id_is_a_programming_error_not_an_invalid_document(): void
    {
        // review GB1-9: as in every Governance handler (e.g. BootstrapFoundingRegistrarHandler), the tenant id is not
        // part of the document; an empty or malformed one throws instead of being reported as InvalidDocument
        $recorder = self::recorder();
        try {
            (new FileFoundingDocumentHandler($recorder))->handle(new FileFoundingDocument('', 'doc:x', 'application/pdf', self::BYTES, 'sha256:' . hash('sha256', self::BYTES)));
            $this->fail('accepted an empty organisation id');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $recorder->filed);
        }
    }

    public function test_the_stores_answers_map_to_replayed_and_a_named_conflict(): void
    {
        $this->assertSame(OutcomeKind::Replayed, (new FileFoundingDocumentHandler(self::recorder(FilingResult::AlreadyFiled)))->handle(self::command())->kind);
        $conflict = (new FileFoundingDocumentHandler(self::recorder(FilingResult::ConflictingContent)))->handle(self::command());
        $this->assertSame(ApplicationRefusal::DocumentConflict, $conflict->refusal);
        $this->assertSame('doc:statutes-v1', $conflict->detail);
    }
}
