<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\RegisterAttestation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * First-working-journey S-2a-1 (D-400; D-387, D-397 … D-399): what an attest-register-package part attests, as six
 * defined fields of its content. Shape only: Governance holds no package rows or personal data and never recomputes
 * a fingerprint (D-398).
 */
final class RegisterAttestationTest extends TestCase
{
    private const PACKAGE_FP = 'sha256:' . 'a1b2c3d4e5f60718293a4b5c6d7e8f90a1b2c3d4e5f60718293a4b5c6d7e8f90';
    private const SNAPSHOT_FP = 'sha256:' . '0f1e2d3c4b5a69788796a5b4c3d2e1f00f1e2d3c4b5a69788796a5b4c3d2e1f0';

    /** @return array<string, string> */
    private static function complete(): array
    {
        return [
            'package' => 'pkg-2026-11-26-001',
            'packageFingerprint' => self::PACKAGE_FP,
            'referenceDate' => '2026-11-01',
            'snapshot' => 'snap-001',
            'snapshotFingerprint' => self::SNAPSHOT_FP,
            'validationVersion' => 'import-validation-v1',
        ];
    }

    /** @param array<string, string> $content */
    private static function part(array $content, PartType $type = PartType::AttestRegisterPackage): Part
    {
        return Part::of(PartId::fromString('p-att'), $type, $content, Day::of(41), CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']));
    }

    public function test_a_complete_part_is_read_back_field_by_field(): void
    {
        $a = RegisterAttestation::fromPart(self::part(self::complete()));

        $this->assertNotNull($a);
        $this->assertSame('pkg-2026-11-26-001', $a->package);
        $this->assertSame(self::PACKAGE_FP, $a->packageFingerprint);
        $this->assertSame('2026-11-01', $a->referenceDate);
        $this->assertSame('snap-001', $a->snapshot);
        $this->assertSame(self::SNAPSHOT_FP, $a->snapshotFingerprint);
        $this->assertSame('import-validation-v1', $a->validationVersion);
    }

    /** @return iterable<string, array{string}> */
    public static function eachField(): iterable
    {
        foreach (array_keys(self::complete()) as $field) {
            yield $field => [$field];
        }
    }

    #[DataProvider('eachField')]
    public function test_each_missing_field_means_no_attestation(string $field): void
    {
        $content = self::complete();
        unset($content[$field]);

        $this->assertNull(RegisterAttestation::fromPart(self::part($content)));
    }

    #[DataProvider('eachField')]
    public function test_each_blank_field_means_no_attestation(string $field): void
    {
        $content = self::complete();
        $content[$field] = '   ';

        $this->assertNull(RegisterAttestation::fromPart(self::part($content)));
    }

    /** @return iterable<string, array{string, string}> */
    public static function malformed(): iterable
    {
        $hex64 = str_repeat('ab', 32);
        yield 'package fingerprint uppercase hex' => ['packageFingerprint', 'sha256:' . strtoupper($hex64)];
        yield 'package fingerprint short hex' => ['packageFingerprint', 'sha256:' . substr($hex64, 0, 63)];
        yield 'package fingerprint long hex' => ['packageFingerprint', 'sha256:' . $hex64 . 'a'];
        yield 'package fingerprint another algorithm' => ['packageFingerprint', 'md5:' . $hex64];
        yield 'package fingerprint no prefix' => ['packageFingerprint', $hex64];
        yield 'package fingerprint non-hex' => ['packageFingerprint', 'sha256:' . str_repeat('zz', 32)];
        yield 'snapshot fingerprint uppercase prefix' => ['snapshotFingerprint', 'SHA256:' . $hex64];
        yield 'snapshot fingerprint short' => ['snapshotFingerprint', 'sha256:abc'];
        yield 'reference date not a calendar date' => ['referenceDate', '2023-02-29'];
        yield 'reference date month 13' => ['referenceDate', '2024-13-01'];
        yield 'reference date day 0' => ['referenceDate', '2024-01-00'];
        yield 'reference date not ISO' => ['referenceDate', '01.11.2026'];
        yield 'reference date with a time' => ['referenceDate', '2026-11-01T00:00:00Z'];
        yield 'reference date with a time zone suffix' => ['referenceDate', '2026-11-01+01:00'];
        yield 'package id with whitespace' => ['package', 'pkg 001'];
        yield 'package id over 128 characters' => ['package', str_repeat('p', 129)];
        yield 'snapshot id with whitespace' => ['snapshot', "snap\t1"];
        yield 'snapshot id over 128 characters' => ['snapshot', str_repeat('s', 129)];
        yield 'validation version with whitespace' => ['validationVersion', 'v 1'];
        yield 'package id with a trailing newline' => ['package', "pkg-001\n"];
        yield 'fingerprint with a trailing newline' => ['packageFingerprint', 'sha256:' . $hex64 . "\n"];
        yield 'reference date with a trailing newline' => ['referenceDate', "2026-11-01\n"];
        yield 'validation version with a trailing newline' => ['validationVersion', "v1\n"];
        // F-1 / F-2 (Principal decision 2026-11-26): identifiers and the version are printable ASCII (0x21–0x7E) only
        foreach (['package', 'snapshot', 'validationVersion'] as $field) {
            yield "{$field} with a NUL byte" => [$field, "id\x00x"];
            yield "{$field} with invalid UTF-8" => [$field, "id\xff\xfe"];
            yield "{$field} with a no-break space (U+00A0)" => [$field, "id\u{00A0}x"];
            yield "{$field} with an em space (U+2003)" => [$field, "id\u{2003}x"];
            yield "{$field} with a next-line character (U+0085)" => [$field, "id\u{0085}x"];
            yield "{$field} with a control character (0x01)" => [$field, "id\x01x"];
            yield "{$field} with DEL (0x7F)" => [$field, "id\x7Fx"];
            yield "{$field} with a non-ASCII letter" => [$field, 'pkg-é'];
        }
        yield 'package id of 64 two-byte characters (128 bytes)' => ['package', str_repeat('é', 64)];
    }

    public function test_printable_ascii_identifiers_and_versions_are_accepted(): void
    {
        $content = self::complete();
        $content['package'] = '!pkg/2026:11#26~';
        $content['snapshot'] = 'snap_001.v2@org';
        $content['validationVersion'] = 'import-validation~v1.2+build.7';

        $this->assertNotNull(RegisterAttestation::fromPart(self::part($content)));
    }

    public function test_the_validation_version_has_no_approved_maximum_length(): void
    {
        $content = self::complete();
        $content['validationVersion'] = str_repeat('v', 300);

        $this->assertNotNull(RegisterAttestation::fromPart(self::part($content)), 'F-1 decision: no maximum length for validationVersion was approved');
    }

    #[DataProvider('malformed')]
    public function test_a_malformed_field_means_no_attestation(string $field, string $value): void
    {
        $content = self::complete();
        $content[$field] = $value;

        $this->assertNull(RegisterAttestation::fromPart(self::part($content)));
    }

    public function test_identifiers_of_exactly_128_characters_and_the_leap_day_are_accepted(): void
    {
        $content = self::complete();
        $content['package'] = str_repeat('p', 128);
        $content['snapshot'] = str_repeat('s', 128);
        $content['referenceDate'] = '2024-02-29';

        $this->assertNotNull(RegisterAttestation::fromPart(self::part($content)));
    }

    public function test_a_part_of_another_type_has_no_register_attestation(): void
    {
        $this->assertNull(RegisterAttestation::fromPart(self::part(self::complete(), PartType::DesignateEditor)));
    }

    /** S-2a-2 step 1 (I-5; D-397, D-398): the attestation matches exactly the caller's four values; nothing is computed. */
    public function test_s2a2_it_attests_exactly_the_same_package_snapshot_and_fingerprints(): void
    {
        $a = RegisterAttestation::fromPart(self::part(self::complete()));

        $this->assertTrue($a?->attests('pkg-2026-11-26-001', self::PACKAGE_FP, 'snap-001', self::SNAPSHOT_FP));
    }

    /** @return iterable<string, array{string, string, string, string}> one value differs at a time */
    public static function oneValueDiffers(): iterable
    {
        yield 'another package' => ['pkg-2026-11-26-002', self::PACKAGE_FP, 'snap-001', self::SNAPSHOT_FP];
        yield 'another package fingerprint' => ['pkg-2026-11-26-001', self::SNAPSHOT_FP, 'snap-001', self::SNAPSHOT_FP];
        yield 'another snapshot' => ['pkg-2026-11-26-001', self::PACKAGE_FP, 'snap-002', self::SNAPSHOT_FP];
        yield 'another snapshot fingerprint' => ['pkg-2026-11-26-001', self::PACKAGE_FP, 'snap-001', self::PACKAGE_FP];
        yield 'package id in another case' => ['PKG-2026-11-26-001', self::PACKAGE_FP, 'snap-001', self::SNAPSHOT_FP];
        yield 'snapshot id in another case' => ['pkg-2026-11-26-001', self::PACKAGE_FP, 'SNAP-001', self::SNAPSHOT_FP];
    }

    #[DataProvider('oneValueDiffers')]
    public function test_s2a2_any_single_difference_means_it_does_not_attest(string $package, string $packageFp, string $snapshot, string $snapshotFp): void
    {
        $a = RegisterAttestation::fromPart(self::part(self::complete()));

        $this->assertFalse($a?->attests($package, $packageFp, $snapshot, $snapshotFp));
    }

    public function test_it_declares_exactly_the_six_approved_fields_and_nothing_personal(): void
    {
        $names = array_map(static fn (\ReflectionProperty $p): string => $p->getName(), (new \ReflectionClass(RegisterAttestation::class))->getProperties());
        sort($names);

        $this->assertSame(['package', 'packageFingerprint', 'referenceDate', 'snapshot', 'snapshotFingerprint', 'validationVersion'], $names, 'D-398: the six fields only; no rows, contacts or member numbers in Governance');
        $this->assertTrue((new \ReflectionClass(RegisterAttestation::class))->isFinal());
        $this->assertTrue((new \ReflectionClass(RegisterAttestation::class))->isReadOnly());
    }
}
