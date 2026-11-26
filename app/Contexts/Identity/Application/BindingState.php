<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

/** PBDIGIT-349 I-4 (I-TDD-02 §7): what a Person's bindings in one organisation amount to. */
enum BindingState: string
{
    case Bound = 'bound';
    case NotBound = 'not-bound';
    case Ambiguous = 'ambiguous';
    case Unavailable = 'unavailable';
}
