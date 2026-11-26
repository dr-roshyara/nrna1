<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

/** PBDIGIT-349 I-4 (I-TDD-02 §7): R-1 refuses the SESSION itself before any binding is read. */
enum ActingRefRefusal: string
{
    case NotSignedIn = 'not-signed-in';
    case AccountNotActive = 'account-not-active';
}
