<?php

declare(strict_types=1);

namespace Fixtures;

use DateTimeImmutable;

/**
 * Uses everything the ruleset deliberately allows: $id, static access, else,
 * boolean flags. Must produce no findings.
 */
final class Clean
{
    public function __construct(private readonly int $id)
    {
    }

    public function label(bool $upper): string
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', '2026-01-01');
        if ($upper) {
            return strtoupper('item-' . $this->id . $date->format('Y'));
        } else {
            return 'item-' . $this->id;
        }
    }
}
