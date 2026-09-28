<?php

declare(strict_types=1);

// Runs the ruleset over the fixtures and checks the exact set of rules that fire.

$root = dirname(__DIR__);
$expected = [
    'Clean.php' => [],
    'Dirty.php' => [
        'ErrorControlOperator',
        'IfStatementAssignment',
        'MissingImport',
        'ShortVariable',
        'UnusedPrivateField',
    ],
];

$failed = false;
foreach ($expected as $fixture => $rules) {
    $cmd = sprintf(
        '%s %s analyze --no-cache --no-progress --format json --ruleset %s %s',
        escapeshellarg(PHP_BINARY),
        escapeshellarg($root . '/vendor/bin/phpmd'),
        escapeshellarg($root . '/phpmd.xml'),
        escapeshellarg($root . '/tests/fixtures/' . $fixture),
    );
    $report = json_decode((string)shell_exec($cmd), true, flags: JSON_THROW_ON_ERROR);

    $fired = [];
    foreach ($report['files'] ?? [] as $file) {
        foreach ($file['violations'] as $violation) {
            $fired[] = $violation['rule'];
        }
    }
    $fired = array_values(array_unique($fired));
    sort($fired);

    if ($fired !== $rules) {
        $failed = true;
        printf("FAIL %s\n  expected: %s\n  got:      %s\n", $fixture, implode(', ', $rules), implode(', ', $fired));
        continue;
    }
    printf("ok   %s\n", $fixture);
}

exit($failed ? 1 : 0);
