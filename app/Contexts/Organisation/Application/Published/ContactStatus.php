<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/** S-3 (D-354): the answer's status for "the contact for R". */
enum ContactStatus: string
{
    case Contact = 'contact';
    case NoContact = 'no-contact';
    case UnknownPerson = 'unknown-person';
    case Unavailable = 'unavailable';
}
