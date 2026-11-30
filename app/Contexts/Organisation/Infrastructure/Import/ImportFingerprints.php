<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Infrastructure\Import\Jcs\Jcs;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsArray;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsNode;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsNull;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsObject;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsString;

/**
 * S-5 (PBDIGIT-433; D-398 TD-1 "Organisation owns the canonical serialisation and computes both fingerprints";
 * D-457; plan Rev 2.1 §5.0, §6.1, §6.3; caveat B): the ONE fingerprint contract, used identically at submission and at
 * execution (the execution side rebuilds the tree from stored values and recomputes).
 *
 *   fp(X) = "sha256:" + lower-case hex( SHA-256( restricted-JCS bytes of X ) )
 *   P = {"package", "referenceDate", "rows": [{"row","memberNumber","name","startDate","termEnd","contactEmail"}, …]}
 *   V = {"snapshot", "package", "packageFingerprint", "validationVersion", "outcomes": [{"row","outcome","reason"}, …]}
 *
 * Every key is always present (absent values are JSON null, never omitted); rows and outcomes keep row order. No other
 * field is fingerprinted. Values are strings or null only (the restricted subset).
 */
final class ImportFingerprints
{
    /** The scalar parameters are `mixed`, checked by JcsString::of at run time (S5S1-1, D-458) — never coerced. */
    public static function package(mixed $package, mixed $referenceDate, PackageRowFields ...$rows): JcsObject
    {
        return JcsObject::of([
            ['package', JcsString::of($package)],
            ['referenceDate', JcsString::of($referenceDate)],
            ['rows', JcsArray::of(array_values(array_map(static fn (PackageRowFields $r): JcsObject => JcsObject::of([
                ['row', JcsString::of($r->row)],
                ['memberNumber', self::nullable($r->memberNumber)],
                ['name', self::nullable($r->name)],
                ['startDate', self::nullable($r->startDate)],
                ['termEnd', self::nullable($r->termEnd)],
                ['contactEmail', self::nullable($r->contactEmail)],
            ]), $rows)))],
        ]);
    }

    public static function snapshot(mixed $snapshot, mixed $package, mixed $packageFingerprint, mixed $validationVersion,
        SnapshotOutcomeFields ...$outcomes): JcsObject
    {
        return JcsObject::of([
            ['snapshot', JcsString::of($snapshot)],
            ['package', JcsString::of($package)],
            ['packageFingerprint', JcsString::of($packageFingerprint)],
            ['validationVersion', JcsString::of($validationVersion)],
            ['outcomes', JcsArray::of(array_values(array_map(static fn (SnapshotOutcomeFields $o): JcsObject => JcsObject::of([
                ['row', JcsString::of($o->row)],
                ['outcome', JcsString::of($o->outcome)],
                ['reason', self::nullable($o->reason)],
            ]), $outcomes)))],
        ]);
    }

    public static function fingerprint(JcsNode $tree): string
    {
        return 'sha256:' . hash('sha256', Jcs::serialise($tree));
    }

    private static function nullable(?string $value): JcsNode
    {
        return $value === null ? JcsNull::get() : JcsString::of($value);
    }
}
