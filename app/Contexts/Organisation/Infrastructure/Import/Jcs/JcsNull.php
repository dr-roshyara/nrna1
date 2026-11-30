<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/** S-5 (plan Rev 2.1 §6.3): the JSON null. A present-but-null member is distinct from an absent one. */
final class JcsNull implements JcsNode
{
    private static ?self $instance = null;

    private function __construct()
    {
    }

    public static function get(): self
    {
        return self::$instance ??= new self();
    }
}
