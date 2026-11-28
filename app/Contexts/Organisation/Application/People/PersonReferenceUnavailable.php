<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (D-446): Identity cannot issue the reference now; the record waits (no reference is invented). */
final class PersonReferenceUnavailable extends \RuntimeException
{
}
