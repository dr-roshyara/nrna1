<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/** S-5: the package id was stored for this organisation by a concurrent submission; the caller re-reads it. */
final class ImportStoreConflict extends \RuntimeException
{
}
