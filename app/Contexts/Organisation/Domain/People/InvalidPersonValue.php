<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/** S-3 (D-446): a value that is not a valid part of a person record. */
final class InvalidPersonValue extends \DomainException
{
}
