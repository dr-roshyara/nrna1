<?php

declare(strict_types=1);

namespace App\Services;

/**
 * D-310 / D-312 (COM-04): the legacy Newsletter's sending freeze. FAIL-CLOSED: a missing setting means frozen.
 * Checked at the one send entry point (NewsletterService::dispatch) and at the start of both sending jobs.
 * See developer_guide/newsletter/11-com-04-sending-freeze.md.
 */
final class LegacyNewsletterFreeze
{
    public const MESSAGE = 'Newsletter sending is frozen (D-310): no newsletter is sent until sending is authorised again.';

    public static function isActive(): bool
    {
        return config('newsletter.legacy_sending_frozen', true) !== false;
    }
}
