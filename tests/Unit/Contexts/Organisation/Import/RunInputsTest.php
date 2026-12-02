<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.3 (PBDIGIT-433; plan Rev 2.3 §C "One run-input rule", §G character matrix [PHP]; D-479): the run's
 * inputs — importer, resolutionRef, partRef — and the ONE PHP home of the run-input rule, `RunInputs::isRunInputValue`:
 * at least one character outside the six ASCII whitespace characters {space, tab, LF, VT, FF, CR}, valid UTF-8, no NUL.
 * No trim, no normalisation: U+2003, U+0085, U+2028 count as non-whitespace (the database's CHECK agrees, §D).
 *
 * Layers (readiness F4, D-478): `RunInputs` refuses with `\InvalidArgumentException`. The importer arrives as an
 * `ActorId`, whose own `empty(trim())` rule (`\DomainException`) refuses first: '' , ' ', "\t", "\n", "\x0B", "\r",
 * mixed whitespace and "\0" never reach `RunInputs` as an importer; "\f", "\xFF" and "a\0b" do, and `RunInputs` refuses
 * them. resolutionRef and partRef are plain strings, refused by `RunInputs` alone.
 */
final class RunInputsTest extends TestCase
{
    /** @return array<string, array{string, bool}> value → accepted by the rule? (plan §G matrix, [PHP] column) */
    public static function matrix(): array
    {
        return [
            'space' => [' ', false], 'tab' => ["\t", false], 'line feed' => ["\n", false], 'vertical tab' => ["\x0B", false],
            'form feed' => ["\f", false], 'carriage return' => ["\r", false],
            'empty' => ['', false], 'mixed whitespace' => [" \t\r\n", false],
            'letter v' => ['v', true], 'letter t' => ['t', true], 'letter n' => ['n', true], 'letter f' => ['f', true], 'letter r' => ['r', true],
            'text with whitespace' => [' a b ', true],
            'U+2003 em space' => ["\u{2003}", true], 'U+0085 next line' => ["\u{0085}", true], 'U+2028 line separator' => ["\u{2028}", true],
            'invalid UTF-8' => ["\xFF", false], 'interior NUL' => ["a\0b", false],
        ];
    }

    #[DataProvider('matrix')]
    public function test_the_one_rule_accepts_and_refuses_each_value_of_the_matrix(string $value, bool $accepted): void
    {
        $this->assertSame($accepted, RunInputs::isRunInputValue($value));
    }

    #[DataProvider('matrix')]
    public function test_the_citation_values_are_refused_or_kept_byte_for_byte(string $value, bool $accepted): void
    {
        foreach (['resolutionRef' => [$value, 'p-att'], 'partRef' => ['res-a', $value]] as $field => [$resolution, $part]) {
            if (!$accepted) {
                try {
                    new RunInputs(ActorId::fromString('importer-1'), $resolution, $part);
                    $this->fail("{$field} accepted a value the rule refuses");
                } catch (\InvalidArgumentException) {
                    $this->addToAssertionCount(1);
                }
                continue;
            }
            $inputs = new RunInputs(ActorId::fromString('importer-1'), $resolution, $part);
            $this->assertSame([$resolution, $part], [$inputs->resolutionRef, $inputs->partRef], "{$field}: never trimmed or normalised");
        }
    }

    /** @return array<string, array{string, string}> importer value → the layer that refuses it ('actor' | 'inputs' | 'none') */
    public static function importerLayers(): array
    {
        return [
            'empty' => ['', 'actor'], 'space' => [' ', 'actor'], 'tab' => ["\t", 'actor'], 'line feed' => ["\n", 'actor'],
            'vertical tab' => ["\x0B", 'actor'], 'carriage return' => ["\r", 'actor'], 'mixed whitespace' => [" \t\r\n", 'actor'],
            'NUL alone' => ["\0", 'actor'],
            'form feed' => ["\f", 'inputs'], 'invalid UTF-8' => ["\xFF", 'inputs'], 'interior NUL' => ["a\0b", 'inputs'],
            'letter v' => ['v', 'none'], 'U+0085' => ["\u{0085}", 'none'], 'text' => ['importer-1', 'none'],
        ];
    }

    #[DataProvider('importerLayers')]
    public function test_each_importer_value_is_refused_by_its_layer(string $value, string $layer): void
    {
        try {
            $actor = ActorId::fromString($value);
        } catch (\DomainException) {
            $this->assertSame('actor', $layer, 'ActorId refused a value expected to reach RunInputs');

            return;
        }
        $this->assertNotSame('actor', $layer, 'ActorId accepted a value it was expected to refuse');
        try {
            $inputs = new RunInputs($actor, 'res-a', 'p-att');
            $this->assertSame('none', $layer, 'RunInputs accepted a value it must refuse');
            $this->assertSame($value, $inputs->importer->value());
        } catch (\InvalidArgumentException) {
            $this->assertSame('inputs', $layer);
        }
    }

    /** Review R43-2 (D-480): the refusal states the rule the value FAILED, naming the field — never as if it were met. */
    public function test_a_refusal_names_the_field_and_states_the_rule(): void
    {
        foreach (['importer' => [ActorId::fromString("\f"), 'res-a', 'p-att'], 'resolutionRef' => [ActorId::fromString('importer-1'), ' ', 'p-att'],
            'partRef' => [ActorId::fromString('importer-1'), 'res-a', "a\0b"]] as $field => [$importer, $resolution, $part]) {
            try {
                new RunInputs($importer, $resolution, $part);
                $this->fail("{$field} was accepted");
            } catch (\InvalidArgumentException $e) {
                $this->assertSame("A run's {$field} must not be empty or consist only of ASCII whitespace, must be valid UTF-8, and must not contain NUL.",
                    $e->getMessage());
            }
        }
    }

    public function test_the_inputs_are_carried_unchanged(): void
    {
        $inputs = new RunInputs(ActorId::fromString('person:0b9e7a52'), 'res-a', 'p-att');

        $this->assertSame(['person:0b9e7a52', 'res-a', 'p-att'], [$inputs->importer->value(), $inputs->resolutionRef, $inputs->partRef]);
    }
}
