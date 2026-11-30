<?php

// NO declare(strict_types=1) — on purpose (S5S1-1, D-458): calls from a non-strict file, where PHP would coerce 1 and
// true into "1" for a `string` parameter. The JCS contract must refuse them at run time, not rely on the caller.

namespace Tests\Unit\Contexts\Organisation\Import\Support;

use App\Contexts\Organisation\Infrastructure\Import\ImportFingerprints;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsString;
use App\Contexts\Organisation\Infrastructure\Import\PackageRowFields;
use App\Contexts\Organisation\Infrastructure\Import\SnapshotOutcomeFields;

final class NonStrictJcsCaller
{
    public static function jcsString($value)
    {
        return JcsString::of($value);
    }

    public static function packageRow($memberNumber)
    {
        return new PackageRowFields('r-001', $memberNumber, null, '2020-01-15', null, null);
    }

    public static function snapshotOutcome($reason)
    {
        return new SnapshotOutcomeFields('r-001', 'held', $reason);
    }

    public static function domainRow($memberNumber)
    {
        return new \App\Contexts\Organisation\Domain\Import\PackageRow('r-001', $memberNumber, null, '2020-01-15', null, null);
    }

    public static function packageId($package)
    {
        return ImportFingerprints::package($package, '2026-11-01');
    }
}
