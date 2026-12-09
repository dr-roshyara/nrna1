<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterPackageRefused;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §C "The command", "Package id"; D-482): the command validates
 * itself, so a malformed command never exists and therefore never reaches the lock (S4P-8, S4R-6).
 * - package: `RegisterPackage::isPackageId` — the existing Domain rule `^[A-Za-z0-9._-]{1,64}$` with `/D`, exposed,
 *   unchanged (Principal decision 2026-12-02). Malformed → `\InvalidArgumentException`. A WELL-FORMED but never
 *   submitted id is valid here: it takes the lock path and becomes `package-unknown` (G5).
 * - resolutionRef, partRef, importer value: the run-input rule, through `RunInputs` (`\InvalidArgumentException`); the
 *   importer is already an `ActorId` (its own rule refuses first, `\DomainException`, before the command exists).
 */
final class ExecuteAttestedImportTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';

    private static function command(string $package = 'pkg-1', string $resolution = 'res-a', string $part = 'p-att', string $importer = 'importer-1'): ExecuteAttestedImport
    {
        return new ExecuteAttestedImport(TenantId::fromString(self::O), $package, $resolution, $part, ActorId::fromString($importer));
    }

    /** @return array<string, array{string}> */
    public static function malformedPackageIds(): array
    {
        return ['empty' => [''], 'a space' => ['a b'], 'a slash' => ['pkg/1'], '65 characters' => [str_repeat('a', 65)],
            'NUL' => ["pkg\0"], 'non-ASCII' => ['pkgé'], 'trailing newline (pins /D)' => ["pkg\n"]];
    }

    #[DataProvider('malformedPackageIds')]
    public function test_a_malformed_package_id_is_not_a_command(string $package): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::command($package);
    }

    #[DataProvider('malformedPackageIds')]
    public function test_the_exposed_package_id_rule_is_the_one_submission_applies(string $package): void
    {
        $this->assertFalse(RegisterPackage::isPackageId($package));
        try {
            RegisterPackage::submit($package, '2026-11-01', new PackageRow('r-001', null, null, '2020-01-01', null, null));
            $this->fail('submission accepted a package id the exposed rule refuses');
        } catch (RegisterPackageRefused) {
            $this->addToAssertionCount(1);
        }
    }

    public function test_well_formed_ids_pass_both_rules_including_one_never_submitted(): void
    {
        foreach (['pkg-1', 'pkg-never', 'A.b_c-9', str_repeat('a', 64)] as $id) {
            $this->assertTrue(RegisterPackage::isPackageId($id), $id);
            $this->assertSame($id, self::command($id)->package);
        }
    }

    public function test_a_citation_value_the_run_input_rule_refuses_is_not_a_command(): void
    {
        foreach ([['res' => ' '], ['part' => ''], ['res' => "\t"], ['part' => "a\0b"], ['res' => "\xFF"]] as $case) {
            try {
                self::command('pkg-1', $case['res'] ?? 'res-a', $case['part'] ?? 'p-att');
                $this->fail('accepted: ' . json_encode(array_map('bin2hex', $case)));
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_an_importer_value_the_run_input_rule_refuses_is_not_a_command(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::command('pkg-1', 'res-a', 'p-att', "\f");   // ActorId accepts "\f" (trim keeps it); RunInputs refuses it
    }

    public function test_a_valid_command_carries_its_inputs_unchanged(): void
    {
        $c = self::command('pkg-1', 'res-a', 'p-att', 'importer-1');

        $this->assertSame([self::O, 'pkg-1', 'importer-1', 'res-a', 'p-att'],
            [$c->organisation->value(), $c->package, $c->inputs->importer->value(), $c->inputs->resolutionRef, $c->inputs->partRef]);
    }
}
