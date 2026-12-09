<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

/** S-5 (plan Rev 2.1 §6.1): what a submission did. */
enum SubmissionOutcome: string
{
    case Submitted = 'submitted';
    case AlreadySubmitted = 'already-submitted';
    case Refused = 'refused';
}
