<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/** S-5 (plan Rev 2.1 §6.3): a JSON array. Element order is kept exactly (RFC 8785 never reorders arrays). */
final readonly class JcsArray implements JcsNode
{
    /** @param list<JcsNode> $items */
    private function __construct(public array $items)
    {
    }

    /** @param list<JcsNode> $items */
    public static function of(array $items): self
    {
        $list = [];
        foreach ($items as $item) {
            if (!$item instanceof JcsNode) {
                throw new JcsRefused('A JCS array holds only JCS nodes.');
            }
            $list[] = $item;
        }

        return new self($list);
    }
}
