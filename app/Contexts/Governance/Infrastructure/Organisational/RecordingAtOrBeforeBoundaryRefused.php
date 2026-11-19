<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

/**
 * S3-1c (D-216 (1)): the database clock reads at or before `governanceClosedThrough` (or before the last recording):
 * recording now would break "nothing at or before the boundary can still be committed". The commit is refused and
 * rolled back; nothing is written. An infrastructure failure (a clock regression), never a user refusal.
 */
final class RecordingAtOrBeforeBoundaryRefused extends \RuntimeException
{
}
