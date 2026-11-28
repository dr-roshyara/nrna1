<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (D-446): the person store cannot be read or written; nothing was written. */
final class PersonStoreUnavailable extends \RuntimeException
{
}
