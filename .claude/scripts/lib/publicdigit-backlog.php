<?php

declare(strict_types=1);

/**
 * The ONE backlog classifier for PublicDigit tooling (shared, never copied, ES-005.4): reads each
 * `docs/publicdigit/backlog/PBDIGIT-*.md` story's title and its status FIELD (never a title that mentions "status"),
 * and classifies the current state (the part before the first "·"; "History:" parts follow) as open, done or other.
 *
 * Used by development-status-sync.php (counts) and publicdigit-todo-sync.php (the TODO list).
 */

const PUBLICDIGIT_BACKLOG = 'docs/publicdigit/backlog';

/** @return list<array{id: string, title: string, status: string, class: string}> sorted by file name */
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
            if (preg_match('/^\s*(\|\s*)?\*\*Status/i', $line) || preg_match('/·\s*\*\*Status:\*\*/i', $line)) {
                $status = $line;
                break;
            }
        }
        $items[] = ['id' => $id, 'title' => $title, 'status' => $status, 'class' => publicdigit_backlog_class($status)];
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
 * PBDIGIT-455 slice 455-1 (AC-1): the named diagnostics of a backlog. BEHAVIOURAL STUB for the RED commit: it
 * reports nothing yet.
 *
 * @param list<array{id: string, title: string, status: string, class: string}> $items
 * @return list<string>
 */
function publicdigit_backlog_diagnostics(array $items): array
{
    return [];
}
