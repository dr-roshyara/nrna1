<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/** S-5 (plan Rev 2.1 §6.1): a snapshot that is not bound to exactly one package and its rows is refused. */
final class ValidationSnapshotRefused extends \DomainException
{
}
