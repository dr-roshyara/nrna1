<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

/** PBDIGIT-420 GB-1: what the store did with a filing (decided atomically by the store). */
enum FilingResult: string
{
    case Filed = 'filed';                              // a new record
    case AlreadyFiled = 'already-filed';               // the same reference with the same bytes and media type: nothing changed
    case ConflictingContent = 'conflicting-content';   // the reference is filed with other content: refused, nothing changed
}
