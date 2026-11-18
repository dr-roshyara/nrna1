<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

enum AnswerKind: string
{
    case Authorised = 'authorised';
    case Refused = 'refused';
    case Undetermined = 'undetermined';
}
