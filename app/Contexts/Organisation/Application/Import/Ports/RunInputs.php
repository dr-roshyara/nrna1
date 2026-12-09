<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;

/**
 * S-5 Step 4, slice 4.3 (PBDIGIT-433; plan Rev 2.3 §C, §D; D-460 (c), D-473 G2b, D-479): what every opened run names —
 * the importer (an opaque `ActorId`, D-387) and the cited part (resolutionRef, partRef). The citation uses the types of
 * Governance's published C-1 contract: plain strings (D-460 (c) as read by the Principal, D-473); no Governance type.
 *
 * **The run-input rule, in ONE PHP home: `isRunInputValue`** (R21-1). A value must contain at least one character outside
 * the six ASCII whitespace characters {space, tab, LF, VT 0x0B, FF, CR}, be valid UTF-8 and contain no NUL. It is the
 * same intended set as the database's CHECK `org_import_runs_inputs` (migration 500500), in another regex dialect:
 * - `\x0B`, NOT `\v` (in PCRE `\v` is vertical WHITESPACE: 0x0A–0x0D, 0x85, U+2028, U+2029);
 * - `/u`: `preg_match` gives false for invalid UTF-8, so it is refused (PostgreSQL could not store it);
 * - NUL is refused explicitly (the database's behaviour for a bound interior NUL is not relied on).
 * Nothing is trimmed or normalised: U+2003, U+0085, U+2028 count as non-whitespace.
 *
 * Refusal: `\InvalidArgumentException` (readiness F4, D-478). The importer is ALSO an `ActorId`, whose own rule
 * (`empty(trim())`, `\DomainException`) refuses most whitespace-only values before they reach this class.
 * Immutable; validates itself because `ImportRunLifecycle::open` is an entry point separate from the command (S4R-5).
 * The inputs are written with the run but are NOT readable through the run port (S4R-12: a documented limitation).
 */
final readonly class RunInputs
{
    public function __construct(public ActorId $importer, public string $resolutionRef, public string $partRef)
    {
        foreach (['importer' => $importer->value(), 'resolutionRef' => $resolutionRef, 'partRef' => $partRef] as $name => $value) {
            if (!self::isRunInputValue($value)) {
                throw new \InvalidArgumentException("A run's {$name} must not be empty or consist only of ASCII whitespace, must be valid UTF-8, and must not contain NUL.");
            }
        }
    }

    /** The run-input rule (plan §C) — written nowhere else in PHP. */
    public static function isRunInputValue(string $value): bool
    {
        return preg_match('/[^ \t\n\x0B\f\r]/u', $value) === 1 && !str_contains($value, "\0");
    }
}
