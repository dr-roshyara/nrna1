<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Platform\Infrastructure\FoundingSubmissionCodec;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6c-1 (review S6c1-9): the submission's journey on the dedicated process's standard input. A round trip
 * keeps every byte; empty, truncated or malformed input is refused with a message that carries no content of it.
 */
final class FoundingSubmissionCodecTest extends TestCase
{
    private const BYTES = "%PDF synthetic\0\xff statutes";
    private const ADDRESS = 'registrar@synthetic-pilot.test';

    private static function submission(): FoundingSubmission
    {
        return FoundingSubmission::of([
            ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => self::BYTES, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::BYTES)],
            ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => 'naming', 'expectedFingerprint' => 'sha256:' . hash('sha256', 'naming')],
        ], 'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', self::ADDRESS);
    }

    public function test_a_round_trip_keeps_every_byte_and_the_address(): void
    {
        $back = FoundingSubmissionCodec::decode(FoundingSubmissionCodec::encode(self::submission()));

        $this->assertSame(self::BYTES, $back->documents()[0]['bytes']);
        $this->assertSame(self::ADDRESS, $back->registrarAddress());
        $this->assertSame(['registrar', '2026-11-27', 'doc:statutes', 'doc:naming'], [$back->registrarOffice, $back->registrarFrom, $back->statutesRef, $back->namingDecisionRef]);
    }

    public function test_empty_truncated_or_malformed_input_is_refused_without_echoing_it(): void
    {
        $valid = FoundingSubmissionCodec::encode(self::submission());
        $cases = [
            'empty' => '',
            'truncated' => substr($valid, 0, (int) (strlen($valid) / 2)),
            'not an object' => '"just a string"',
            'no documents' => json_encode(['statutesRef' => 'doc:statutes', 'registrarAddress' => self::ADDRESS]),
            'bytes not base64' => str_replace(base64_encode('naming'), '!!not-base64!!', $valid),
            'a missing address' => json_encode(array_diff_key(json_decode($valid, true), ['registrarAddress' => 1])),
        ];
        foreach ($cases as $what => $input) {
            try {
                FoundingSubmissionCodec::decode((string) $input);
                $this->fail("{$what}: accepted");
            } catch (\InvalidArgumentException $e) {
                $this->assertStringNotContainsString(self::ADDRESS, $e->getMessage(), $what);
                $this->assertStringNotContainsString('synthetic', $e->getMessage(), $what);
            }
        }
    }
}
