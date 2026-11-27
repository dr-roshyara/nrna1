<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application;

/**
 * PBDIGIT-419 S-6c-1: a part of founding step 6 was refused by the context that owns it (a document not filed, the
 * founding registrar not recorded, the bootstrap claim refused, the code not deliverable). Nothing after it runs; the
 * step is repeated after the cause is fixed. The message names the cause only: never a code, an address or a byte.
 */
final class FoundingStepRefused extends \DomainException
{
}
