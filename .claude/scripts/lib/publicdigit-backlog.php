<?php

declare(strict_types=1);

/**
 * The ONE backlog classifier for PublicDigit tooling (shared, never copied, ES-005.4): reads each
 * `docs/publicdigit/backlog/PBDIGIT-*.md` story's title and its status FIELD (never a title that mentions "status"),
 * and classifies the current state (the part before the first "·"; "History:" parts follow) as open, done or other.
 *
 * Used by development-status-sync.php (counts) and publicdigit-todo-sync.php (the TODO list).
 *
 * PBDIGIT-455 slice 455-1 (AC-1): the status field is also read in its legacy forms, a bulleted `- **Status:**` line
 * and a table row whose first cell is a plain `Status`; every story file is an item (never a silent drop); and
 * publicdigit_backlog_diagnostics() names what cannot be read (`[unreadable-status]`) and two files with one id
 * (`[duplicate-id]`), in the one warning format of plan §12.
 */

const PUBLICDIGIT_BACKLOG = 'docs/publicdigit/backlog';

/**
 * The status field's line: the canonical `**Status:**` (also in a table cell or after a bullet), a table row whose
 * first cell is a plain `Status`, or a `· **Status:**` part. The first such line wins.
 */
const PUBLICDIGIT_BACKLOG_STATUS_LINE = [
    '/^\s*(?:[-*+]\s+)?(?:\|\s*)?\*\*Status/i',
    '/^\s*\|\s*Status\s*\|/i',
    '/·\s*\*\*Status:\*\*/i',
];

/** @return list<array{id: string, title: string, status: string, class: string, file: string}> sorted by file name */
function publicdigit_backlog_items(string $root): array
{
    $items = [];
    $files = glob($root . '/' . PUBLICDIGIT_BACKLOG . '/PBDIGIT-*.md') ?: [];
    sort($files);
    foreach ($files as $file) {
        $lines = file($file, FILE_IGNORE_NEW_LINES) ?: [];
        $id = preg_match('/^(PBDIGIT-[A-Z0-9-]*?\d+)/', basename($file), $m) ? $m[1] : basename($file, '.md');
        $title = '';
        if (isset($lines[0]) && preg_match('/^#\s*PBDIGIT-[A-Z0-9-]+\s*[—:-]\s*(.+)$/u', $lines[0], $t)) {
            $title = trim($t[1]);
        }
        $status = '';
        foreach ($lines as $line) {
            foreach (PUBLICDIGIT_BACKLOG_STATUS_LINE as $pattern) {
                if (preg_match($pattern, $line) === 1) {
                    $status = $line;
                    break 2;
                }
            }
        }
        $items[] = ['id' => $id, 'title' => $title, 'status' => $status, 'class' => publicdigit_backlog_class($status), 'file' => basename($file)];
    }

    return $items;
}

function publicdigit_backlog_class(string $statusLine): string
{
    $upper = strtoupper($statusLine);
    $current = strtok($upper, '·') ?: $upper;
    if (preg_match('/\bOPEN\b|IN PROGRESS|PROPOSED|AWAITING|BLOCKED|PAUSED|BACKLOG|NOT SCHEDULED|REQUIRED|AUTHORI[SZ]ED|PARTIALLY/', $current)) {
        return 'open';
    }
    if (preg_match('/\bDONE\b|\bACCEPTED\b|\bCLOSED\b|\bRETIRED\b|\bSUPERSEDED\b|\bRESOLVED\b|\bFIXED\b|\bREPAIRED\b|\bIMPLEMENTED\b|\bGREEN\b/', $current)) {
        return 'done';
    }

    return 'other';
}

/**
 * The current state as text, for display: the status field without its label and markup, up to the first "·" or ".".
 */
function publicdigit_backlog_status_text(string $statusLine): string
{
    $text = preg_replace('/\*\*Status:?\*\*:?|\*\*|`|\|/', ' ', $statusLine) ?? $statusLine;
    $text = trim((string) preg_replace('/\s+/', ' ', $text));
    $text = trim((string) preg_split('/·|\.\s/u', $text)[0]);

    return $text === '' ? 'no status field' : $text;
}

/**
 * PBDIGIT-455 slice 455-1 (AC-1; plan §9, §12): the named diagnostics of a backlog, one warning line each:
 * `[duplicate-id]` for two files with one id, `[unreadable-status]` for a story with no status line or with a status
 * line in which no known state can be read. Presence and form only: nothing is decided or written.
 *
 * @param list<array{id: string, title: string, status: string, class: string, file?: string}> $items
 * @return list<string>
 */
function publicdigit_backlog_diagnostics(array $items): array
{
    $out = [];
    $files = [];
    foreach ($items as $item) {
        $files[$item['id']][] = $item['file'] ?? $item['id'];
    }
    foreach ($files as $id => $names) {
        if (count($names) > 1) {
            $out[] = sprintf('PBDIGIT-455 WARNING [duplicate-id] %s: %d files (%s) — effects naming %s cannot be applied; give one of them a new id',
                $id, count($names), implode(', ', $names), $id);
        }
    }
    foreach ($items as $item) {
        $subject = $item['id'] . ' (' . ($item['file'] ?? $item['id']) . ')';
        if ($item['status'] === '') {
            $out[] = sprintf('PBDIGIT-455 WARNING [unreadable-status] %s: no status line — add a "**Status:** <STATE>" line', $subject);
        } elseif ($item['class'] === 'other') {
            $line = trim((string) preg_replace('/\s+/', ' ', $item['status']));
            $out[] = sprintf('PBDIGIT-455 WARNING [unreadable-status] %s: no known state in "%s" — begin the status with a state, e.g. PROPOSED, IN PROGRESS or DONE',
                $subject, mb_strimwidth($line, 0, 100, '…'));
        }
    }

    return $out;
}
