<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/** S-3 (D-446): a change a person record's own rules forbid (Q-S3-6, Q-S3-10, Q-S3-11; R set once). */
final class PersonRecordRefused extends \DomainException
{
}
