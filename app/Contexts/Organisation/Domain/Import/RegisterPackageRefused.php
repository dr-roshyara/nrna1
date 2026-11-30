<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/** S-5 (plan Rev 2.1 §5.0): a package-level rule is broken — the whole package is refused; no snapshot is created. */
final class RegisterPackageRefused extends \DomainException
{
}
