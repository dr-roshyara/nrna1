<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Architecture\Support\MembershipSourceScan;

/**
 * S3-1c step 1, D-332: the Governance aggregates are rebuilt from stored facts ONLY by the persistence decoder.
 * `reconstitute` skips the business rules (it restores history; it does not decide), so any other caller could create
 * an aggregate that no command ever produced. A repository source-architecture guard, NOT a runtime security boundary:
 * the same limits as the Membership R7 guard (names resolved; comments and strings ignored; dynamic class names,
 * callable strings, reflection and code outside app/ are not covered).
 */
final class GovernanceReconstitutionGuardTest extends TestCase
{
    private const NS = 'App\\Contexts\\Governance\\Domain\\Organisational';
    private const DECODER = 'app/Contexts/Governance/Infrastructure/Organisational/GovernanceRecordDecoder.php';
    private const PLANTED = 'app/Services/Planted.php';

    /** @return list<string> */
    private static function scan(array $sources): array
    {
        return MembershipSourceScan::creationViolations(
            $sources,
            [],
            [
                self::NS . '\\Organ' => ['reconstitute'],
                self::NS . '\\Position' => ['reconstitute'],
                self::NS . '\\Resolution' => ['reconstitute'],
                self::NS . '\\FoundingRegistrar' => ['reconstitute'],
            ],
            [self::DECODER],
        );
    }

    private static function planted(string $body): string
    {
        return "<?php\n" . str_replace('%NS%', self::NS, $body) . "\n";
    }

    /** @return array<string, array{string, string}> */
    public static function forbiddenForms(): array
    {
        return [
            'R1 Organ, imported'           => ["use %NS%\\Organ;\nOrgan::reconstitute(\$a, \$b, \$c, \$d, null);", 'Organ::reconstitute'],
            'R2 Position, fully qualified' => ["\\%NS%\\Position::reconstitute(\$a);", 'Position::reconstitute'],
            'R3 Resolution, aliased'       => ["use %NS%\\Resolution as R;\nR::reconstitute(\$a);", 'Resolution::reconstitute'],
            'R4 FoundingRegistrar, case'   => ["use %NS%\\FoundingRegistrar;\nfoundingregistrar::RECONSTITUTE(\$a);", 'FoundingRegistrar::reconstitute'],
            'R5 same namespace'            => ["namespace %NS%;\nOrgan::reconstitute(\$a);", 'Organ::reconstitute'],
            'R6 first-class callable'      => ["use %NS%\\Position;\n\$f = Position::reconstitute(...);", 'Position::reconstitute'],
        ];
    }

    #[DataProvider('forbiddenForms')]
    public function test_every_written_form_of_a_rebuild_outside_the_decoder_is_detected(string $body, string $label): void
    {
        $this->assertSame([self::PLANTED . ': ' . $label], self::scan([self::PLANTED => self::planted($body)]));
    }

    public function test_the_decoder_may_rebuild_and_ordinary_creation_is_untouched(): void
    {
        $this->assertSame([], self::scan([
            self::DECODER => self::planted("use %NS%\\Organ;\nuse %NS%\\Position;\nuse %NS%\\Resolution;\nuse %NS%\\FoundingRegistrar;\nOrgan::reconstitute(\$a); Position::reconstitute(\$b); Resolution::reconstitute(\$c); FoundingRegistrar::reconstitute(\$d);"),
            self::PLANTED => self::planted("use %NS%\\Organ;\nOrgan::establish(\$a, \$b, \$c, \$d, \$e, \$f);\n// Organ::reconstitute(\$x);\n\$s = 'Organ::reconstitute(';"),
        ]));
    }

    public function test_no_code_in_app_rebuilds_an_aggregate_outside_the_decoder(): void
    {
        $sources = MembershipSourceScan::sources(dirname(__DIR__, 2), ['app'], []);

        $this->assertNotEmpty($sources);
        $this->assertSame([], self::scan($sources));
    }
}
