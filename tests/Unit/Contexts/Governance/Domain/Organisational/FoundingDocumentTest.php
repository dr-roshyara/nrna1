<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\DocumentFingerprint;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1, G-2; D-148, D-398 TD-1): a founding document filed in the organisation's own records.
 * - its fingerprint is `sha256:` + 64 lowercase hex, computed from the bytes, never supplied;
 * - a reference is 1 to 128 non-space characters (the existing refs, e.g. `doc:statutes-v3`);
 * - a media type is a lowercase `type/subtype` (syntax only: no allow-list is decided);
 * - the bytes are 1 byte to 5 MB (5 242 880 bytes) for the synthetic pilot (D-431 G-1).
 */
final class FoundingDocumentTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';

    private static function document(string $ref = 'doc:statutes-v1', string $mediaType = 'application/pdf', string $bytes = "%PDF-1.7 synthetic statutes\0"): FoundingDocument
    {
        return FoundingDocument::of(TenantId::fromString(self::O), $ref, $mediaType, $bytes);
    }

    public function test_the_fingerprint_is_computed_from_the_bytes_in_the_td_1_format(): void
    {
        $bytes = "binary\0\xff bytes";
        $document = self::document(bytes: $bytes);

        $this->assertSame('sha256:' . hash('sha256', $bytes), $document->fingerprint->value());
        $this->assertSame(strlen($bytes), $document->byteLength());
        $this->assertSame($bytes, $document->bytes);
        $this->assertTrue(DocumentFingerprint::ofBytes($bytes)->equals($document->fingerprint));
        $this->assertFalse(DocumentFingerprint::ofBytes($bytes . 'x')->equals($document->fingerprint));
    }

    public function test_a_fingerprint_string_must_be_td_1(): void
    {
        $valid = 'sha256:' . str_repeat('a', 64);
        $this->assertSame($valid, DocumentFingerprint::fromString($valid)->value());
        foreach (['', str_repeat('a', 64), 'sha256:' . str_repeat('A', 64), 'sha256:' . str_repeat('a', 63), 'SHA256:' . str_repeat('a', 64), 'sha512:' . str_repeat('a', 64)] as $bad) {
            try {
                DocumentFingerprint::fromString($bad);
                $this->fail("accepted '{$bad}'");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_size_limit_is_five_megabytes_and_a_document_is_never_empty(): void
    {
        $this->assertSame(FoundingDocument::MAX_BYTES, self::document(bytes: str_repeat('x', 5_242_880))->byteLength());
        foreach (['empty' => '', 'over' => str_repeat('x', 5_242_881)] as $what => $bytes) {
            try {
                self::document(bytes: $bytes);
                $this->fail("{$what} accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_shape_rules_agree_with_the_database_on_line_ends_nul_and_utf_8(): void
    {
        // review GB1-2: PHP's `$` also matches before a final "\n", PostgreSQL's does not; a NUL or invalid UTF-8 cannot be
        // stored in a `text` column. Each must be refused HERE (InvalidDocument), never reach the database (a 500).
        foreach ([
            'reference with a trailing newline' => ["doc:x\n", 'application/pdf'],
            'reference with a NUL' => ["doc:\0x", 'application/pdf'],
            'reference that is not UTF-8' => ["doc:\xff\xfe", 'application/pdf'],
            'media type with a trailing newline' => ['doc:x', "text/plain\n"],
        ] as $what => [$ref, $type]) {
            try {
                self::document($ref, $type);
                $this->fail("{$what} accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_a_reference_counts_characters_not_bytes(): void
    {
        $this->assertSame(128, mb_strlen(self::document(ref: str_repeat('ä', 128))->ref), 'like PostgreSQL\'s {1,128} on text');
        $this->expectException(\InvalidArgumentException::class);
        self::document(ref: str_repeat('ä', 129));
    }

    public function test_references_and_media_types_are_checked_for_shape_only(): void
    {
        $this->assertSame('doc:statutes-v3', self::document(ref: 'doc:statutes-v3')->ref);
        $this->assertSame('text/plain', self::document(mediaType: 'text/plain')->mediaType);
        $this->assertSame('application/vnd.oasis.opendocument.text', self::document(mediaType: 'application/vnd.oasis.opendocument.text')->mediaType);
        foreach ([['', 'application/pdf'], ['has space', 'application/pdf'], [str_repeat('r', 129), 'application/pdf'],
            ['ref', 'pdf'], ['ref', 'Application/PDF'], ['ref', 'application/pdf; charset=x'], ['ref', '/pdf'], ['ref', 'application/']] as [$ref, $type]) {
            try {
                self::document($ref, $type);
                $this->fail("accepted ref '{$ref}' / type '{$type}'");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
