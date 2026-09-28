<?php

declare(strict_types=1);

namespace Fixtures;

/**
 * One finding per enabled rule that tests/run.php checks.
 */
final class Dirty
{
    private int $unused = 0;

    public function open(string $path): mixed
    {
        $fh = @fopen($path, 'rb');
        if ($size = filesize($path)) {
            return new \DateTimeImmutable('@' . $size);
        }

        return $fh;
    }
}
