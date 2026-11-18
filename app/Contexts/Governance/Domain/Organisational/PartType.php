<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** What a Resolution part decides (D-157 GTS §6.1, release 1). */
enum PartType: string
{
    case CreateOffice = 'create-office';
    case Appoint = 'appoint';
    case EndTerm = 'end-term';
    case DesignateEditor = 'designate-editor';
    case DesignateModerator = 'designate-moderator';
}
