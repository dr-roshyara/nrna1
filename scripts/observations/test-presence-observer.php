<?php

declare(strict_types=1);

/**
 * Runner: observe a git range and emit a test-presence observation.
 *
 * Usage:
 *   php scripts/observations/test-presence-observer.php [git-range]
 *   (default range: HEAD~1..HEAD)
 *
 * Advisory only — prints the observation and appends one line to the
 * append-only observation file. Never exits non-zero on findings.
 * OBS_DIR overrides the output directory so tests never pollute evidence.
 *
 * PBDIGIT-456 (plan Rev 2.1 §4, D-644 (3)):
 * - the stream is LOCAL and never tracked:
 *   engineering/verification/observations/local/test-presence.jsonl (ignored);
 * - `commit` is the range's right end (`git rev-parse --short <end>`), so an
 *   explicit range such as H1..C2 names C2 even after HEAD moved on;
 * - a failed write is visible: a message on stderr and exit 1.
 */

require_once __DIR__ . '/TestPresenceCollector.php';

$range = $argv[1] ?? 'HEAD~1..HEAD';

exec(sprintf('git diff --name-only %s', escapeshellarg($range)), $files, $code);
if ($code !== 0) {
    fwrite(STDERR, "git diff failed for range {$range}\n");
    exit(2);
}

$obs = TestPresenceCollector::classify($files);

echo "\n== Test-presence observation (advisory — never blocks) ==\n";
printf("range: %s · production files changed: %d · test files changed: %d\n", $range, $obs['production_changed'], $obs['tests_changed']);
if ($obs['production_without_tests']) {
    echo "⚠ observation: production behavior changed without accompanying test changes:\n";
    foreach ($obs['production_files'] as $f) {
        echo "    {$f}\n";
    }
} elseif ($obs['production_changed'] > 0) {
    echo "✓ observation: production changes accompanied by test changes\n";
} else {
    echo "· observation: no production behavior changed in this range\n";
}

// The range's right end names the observed commit ("A..B" and "A...B" → B; no range → HEAD).
$end = str_contains($range, '..') ? ltrim(substr($range, strrpos($range, '..') + 2), '.') : '';
$end = $end === '' ? 'HEAD' : $end;
exec(sprintf('git rev-parse --short %s', escapeshellarg($end)), $rev, $revCode);
if ($revCode !== 0 || ($rev[0] ?? '') === '') {
    fwrite(STDERR, "git rev-parse failed for {$end}\n");
    exit(2);
}

$obsDir = getenv('OBS_DIR');
$dir = $obsDir ?: __DIR__ . '/../../engineering/verification/observations/local';
$display = $obsDir ? $obsDir . '/test-presence.jsonl' : 'engineering/verification/observations/local/test-presence.jsonl';
$snapshot = [
    'ts'     => date('c'),
    'range'  => $range,
    'commit' => $rev[0],
] + $obs;
if ((is_dir($dir) || @mkdir($dir, 0777, true) || is_dir($dir))
    && @file_put_contents($dir . '/test-presence.jsonl', json_encode($snapshot, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND) !== false) {
    echo "observation appended → {$display}\n";
    exit(0);
}
fwrite(STDERR, "test-presence observation FAILED: cannot write {$display}\n");
exit(1);
