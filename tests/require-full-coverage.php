<?php

declare(strict_types=1);

/*
 * PHPUnit reports coverage but cannot require a minimum, so `composer coverage` runs this over its
 * Clover report and fails unless every executable line in src/ was run.
 */

$clover = simplexml_load_file($argv[1] ?? '');

if ($clover === false) {
    fwrite(STDERR, "There is no coverage report to check.\n");

    exit(1);
}

$covered = (int) $clover->project->metrics['coveredstatements'];
$lines = (int) $clover->project->metrics['statements'];

// No lines at all means nothing was measured, not that everything was covered.
if ($lines === 0) {
    fwrite(STDERR, "The coverage report measured no lines in src/.\n");

    exit(1);
}

if ($covered < $lines) {
    fwrite(STDERR, sprintf("Only %d of %d lines in src/ are covered, and all of them have to be.\n", $covered, $lines));

    exit(1);
}
