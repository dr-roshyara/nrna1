<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/** S-3 (D-446 Q-S3-7a): which command last set the contact — the change marker; the old address is not kept. */
enum ContactSource: string
{
    case RecordPerson = 'record-person';
    case SetContactEmail = 'set-contact-email';
}
