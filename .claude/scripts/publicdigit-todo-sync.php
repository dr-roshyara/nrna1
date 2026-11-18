<?php

declare(strict_types=1);

/**
 * Generates the PublicDigit TODO list, docs/publicdigit/TODO.md (Principal, 2026-11-18: "make a list and create a
 * script which update the list automatically for publicdigit. This should be done only when we are working in
 * publicdigit").
 *
 * The list is a GENERATED VIEW, never a source: it is built from
 *   - the implementation register, docs/publicdigit/implementation-roadmap.md (every row not ACCEPTED,
 *     PRODUCTION_AUTHORISED or CANCELLED_OR_SUPERSEDED), grouped by who must act; and
 *   - the open backlog stories, docs/publicdigit/backlog/PBDIGIT-*.md (classified by lib/publicdigit-backlog.php,
 *     the same classifier as development-status-sync.php).
 * It decides nothing and contains no clock time, so it changes only when a source changes.
 *
 * It runs only when PublicDigit work happened: a path under a PublicDigit root (PUBLICDIGIT_ROOTS) is uncommitted or
 * was committed since midnight. Its own output and the generated DEVELOPMENT-STATUS.md do not count. --force skips the
 * check.
 *
 * Usage: php .claude/scripts/publicdigit-todo-sync.php [--root=DIR] [--force] [--check]
 *   exit 0  written, already current, or skipped (no PublicDigit work); with --check: current
 *   exit 1  --check only: the list is stale (nothing written)
 *   exit 2  the register is missing (nothing written)
 *
 * Test: tests/Unit/Tooling/PublicDigitTodoSyncTest.php. Wired as a Stop hook through publicdigit-todo-sync.sh.
 */

require __DIR__ . '/lib/publicdigit-backlog.php';

const TODO_FILE = 'docs/publicdigit/TODO.md';
const ROADMAP = 'docs/publicdigit/implementation-roadmap.md';
const PUBLICDIGIT_ROOTS = ['app/', 'routes/', 'resources/', 'database/', 'config/', 'tests/', 'docs/publicdigit/', 'developer_guide/'];
const GENERATED = [TODO_FILE, 'docs/publicdigit/DEVELOPMENT-STATUS.md'];
/**
 * D-303 (2): KnowledgeOS / engineering guides under developer_guide/, verified folder by folder on 2026-11-18
 * (second pass added cohesion/, the EngineeringKnowledge cohesion capability, and ai_platform/, the AI engineering
 * process). D-307: merge_gate/, the repository's CI merge gate, is shared infrastructure. Every other guide folder is
 * PublicDigit product documentation.
 */
const NOT_PUBLICDIGIT = ['developer_guide/knowledgeos/', 'developer_guide/engineering_observations/', 'developer_guide/cohesion/', 'developer_guide/ai_platform/', 'developer_guide/merge_gate/'];
/** A test of the engineering tooling (scripts/observations/, EngineeringKnowledge\) is engineering work, wherever it lives. */
const ENGINEERING_TEST = '#scripts/observations/|scripts/lib/EngineeringKnowledge|EngineeringKnowledge\\\\#';

/** Register statuses by who must act; anything else listed in the register's vocabulary is finished. */
const GROUPS = [
    '1. Waiting for the Principal (decision, go, review or acceptance)' => ['NEEDS_BUSINESS_DECISION', 'READY_FOR_AUTHORISATION', 'TESTED_AWAITING_REVIEW', 'REVIEWED_AWAITING_ACCEPTANCE'],
    '2. Being built' => ['AUTHORISED', 'IN_PROGRESS', 'IMPLEMENTED_AWAITING_TESTS'],
    '3. Blocked, or needing analysis or design first' => ['BLOCKED_BY_DEPENDENCY', 'NEEDS_ARCHITECTURE_DESIGN', 'NEEDS_TACTICAL_DESIGN', 'PLANNED_NOT_AUTHORISED', 'NOT_ANALYSED'],
];
const FINISHED = ['ACCEPTED', 'PRODUCTION_AUTHORISED', 'CANCELLED_OR_SUPERSEDED'];

$opts = getopt('', ['root::', 'force', 'check']);
$root = rtrim((string) ($opts['root'] ?? dirname(__DIR__, 2)), '/');
$force = array_key_exists('force', $opts);
$check = array_key_exists('check', $opts);

$git = static function (string $args) use ($root): string {
    return trim((string) shell_exec('git -C ' . escapeshellarg($root) . ' ' . $args . ' 2>/dev/null'));
};

// ── only for PublicDigit work ────────────────────────────────────────────────────────────────────────────────────────
if (!$force) {
    $paths = [];
    foreach (explode("\n", $git('status --porcelain --untracked-files=all')) as $line) {
        if ($line !== '') {
            $paths[] = ltrim(substr($line, 3), '"');
        }
    }
    foreach (explode("\n", $git('log --since=midnight --name-only --format=')) as $line) {
        if ($line !== '') {
            $paths[] = $line;
        }
    }
    $publicDigit = array_filter($paths, static function (string $p) use ($root): bool {
        if (in_array($p, GENERATED, true)) {
            return false;
        }
        foreach (NOT_PUBLICDIGIT as $prefix) {
            if (str_starts_with($p, $prefix)) {
                return false;
            }
        }
        if (str_starts_with($p, 'tests/') && is_file($root . '/' . $p) && preg_match(ENGINEERING_TEST, (string) file_get_contents($root . '/' . $p))) {
            return false;
        }
        foreach (PUBLICDIGIT_ROOTS as $prefix) {
            if (str_starts_with($p, $prefix)) {
                return true;
            }
        }

        return false;
    });
    if ($publicDigit === []) {
        fwrite(STDOUT, "publicdigit-todo-sync: no PublicDigit work today; " . TODO_FILE . " not touched.\n");
        exit(0);
    }
}

$roadmapPath = $root . '/' . ROADMAP;
if (!is_file($roadmapPath)) {
    fwrite(STDOUT, 'publicdigit-todo-sync: ' . ROADMAP . " not found; nothing written.\n");
    exit(2);
}

// ── register rows: | ID | Capability | Owner | Depends on | Decisions | Backlog | Status | … ──────────────────────
$clean = static fn (string $cell): string => trim((string) preg_replace('/\s+/', ' ', str_replace(['<br>', '**', '|'], [' ', '', '/'], $cell)));
$known = array_merge(FINISHED, ...array_values(GROUPS));
$rows = [];
foreach (file($roadmapPath, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
    $cells = array_map('trim', explode(' | ', trim(trim($line), '|')));
    if (count($cells) < 7 || !preg_match('/^[A-Z]+-\d+$/', $cells[0])) {
        continue;   // headers, separators and the vocabulary table are not rows
    }
    $status = preg_match('/`(' . implode('|', $known) . ')`/', $cells[6], $m) ? $m[1] : 'UNKNOWN';
    $rows[] = ['id' => $cells[0], 'capability' => $clean($cells[1]), 'owner' => $clean($cells[2]), 'depends' => $clean($cells[3]),
        'backlog' => $clean($cells[5]), 'status' => $status];
}
$finished = count(array_filter($rows, static fn (array $r): bool => in_array($r['status'], FINISHED, true)));

// ── open backlog stories ──────────────────────────────────────────────────────────────────────────────────────────
$stories = array_filter(publicdigit_backlog_items($root), static fn (array $s): bool => $s['class'] === 'open');

// ── the list (no clock time: it changes only when a source changes) ─────────────────────────────────────────────────
$out = "# PublicDigit — TODO\n\n"
    . "*Generated by `.claude/scripts/publicdigit-todo-sync.php` (Stop hook, only on PublicDigit work); do not edit by hand.*\n"
    . "*Sources: `" . ROADMAP . "` (the register: status, owner, dependencies) and `docs/publicdigit/backlog/` (stories).*\n"
    . "*To change an item, change its source. The register and the decision record win over this view.*\n\n"
    . '**Register:** ' . count($rows) . ' rows: ' . (count($rows) - $finished) . ' open · ' . $finished . " finished (not listed).\n"
    . '**Backlog:** ' . count($stories) . " open stories.\n";
$n = 0;
foreach (GROUPS as $heading => $statuses) {
    $group = array_filter($rows, static fn (array $r): bool => in_array($r['status'], $statuses, true));
    $out .= "\n## {$heading}\n\n";
    if ($group === []) {
        $out .= "*Nothing.*\n";
        continue;
    }
    $out .= "| ID | Capability | Owner | Status | Depends on | Backlog |\n|---|---|---|---|---|---|\n";
    foreach ($group as $r) {
        $out .= "| {$r['id']} | {$r['capability']} | {$r['owner']} | `{$r['status']}` | {$r['depends']} | {$r['backlog']} |\n";
    }
    $n += count($group);
}
$unknown = array_filter($rows, static fn (array $r): bool => $r['status'] === 'UNKNOWN');
if ($unknown !== []) {
    $out .= "\n### Rows without a recognised status (fix the register)\n\n" . implode("\n", array_map(static fn (array $r): string => "- {$r['id']}: {$r['capability']}", $unknown)) . "\n";
}
$out .= "\n## 4. Open backlog stories\n\n";
if ($stories === []) {
    $out .= "*Nothing.*\n";
} else {
    $out .= "| Story | Title | Status |\n|---|---|---|\n";
    foreach ($stories as $s) {
        $out .= '| ' . $s['id'] . ' | ' . $clean($s['title']) . ' | ' . $clean(publicdigit_backlog_status_text($s['status'])) . " |\n";
    }
}

$path = $root . '/' . TODO_FILE;
$current = is_file($path) ? (string) file_get_contents($path) : null;
if ($check) {
    exit($current === $out ? 0 : 1);
}
if ($current !== $out) {
    file_put_contents($path, $out);
    fwrite(STDOUT, 'publicdigit-todo-sync: ' . TODO_FILE . " updated ({$n} register rows to act on, " . count($stories) . " open stories).\n");
}
exit(0);
