<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (D-446): two person records would carry the same issued reference: Identity's issuance is broken — fail closed, never an outcome. */
final class PersonRecordIntegrityFailure extends \RuntimeException
{
}
