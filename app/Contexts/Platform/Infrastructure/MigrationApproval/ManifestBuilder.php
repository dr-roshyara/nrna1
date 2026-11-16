<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use InvalidArgumentException;

/**
 * PBDIGIT-359 (D-254): prepares the DRAFT manifest for the Human Arb Chief to review and sign. It never signs.
 * - every given file becomes one entry: Laravel's name, its scope, the SHA-256 of its exact bytes, its repository path;
 * - a file whose bytes AND scope equal its entry in the previous manifest keeps that entry's approval;
 * - a new or changed file takes the approval given for this draft; none given → refused, naming the files
 *   (no approver is ever invented);
 * - two files with one migration name are refused (Laravel identifies a migration by name);
 * - deterministic output: entries sorted by name, pretty JSON, a trailing newline.
 */
final class ManifestBuilder
{
    /**
     * @param array<string, MigrationScope> $files absolute path => scope
     * @param array{ref: string, by: string, at: string}|null $approval for new or changed files
     */
    public function build(array $files, string $root, ?ApprovalManifest $previous, ?array $approval): ManifestDraft
    {
        $entries = [];
        $newOrChanged = [];
        foreach ($files as $path => $scope) {
            $name = basename($path, '.php');
            if (isset($entries[$name])) {
                throw new InvalidArgumentException("the migration name '{$name}' appears twice ({$entries[$name]['path']}, " . self::relative($path, $root) . ')');
            }
            $sha = hash_file('sha256', $path);
            if ($sha === false) {
                throw new InvalidArgumentException("cannot read {$path}");
            }
            $old = $previous?->entry($name);
            if ($old !== null && $old->sha256 === $sha && $old->scope === $scope) {
                $kept = ['ref' => $old->approvalRef, 'by' => $old->approvedBy, 'at' => $old->approvedAt];
            } else {
                $kept = null;
                $newOrChanged[] = $name;
            }
            $entries[$name] = ['migration' => $name, 'path' => self::relative($path, $root), 'scope' => $scope->value, 'sha256' => $sha, 'approval' => $kept];
        }
        ksort($entries, SORT_STRING);
        sort($newOrChanged, SORT_STRING);
        if ($newOrChanged !== []) {
            if ($approval === null) {
                throw new InvalidArgumentException('new or changed migrations need an approval for this draft (--ref, --by, --at): ' . implode(', ', $newOrChanged));
            }
            foreach (['ref', 'by', 'at'] as $field) {
                if (!is_string($approval[$field] ?? null) || trim($approval[$field]) === '') {
                    throw new InvalidArgumentException("the approval needs a non-blank '{$field}'");
                }
            }
            foreach ($newOrChanged as $name) {
                $entries[$name]['approval'] = ['ref' => $approval['ref'], 'by' => $approval['by'], 'at' => $approval['at']];
            }
        }
        $bytes = json_encode(['format' => ApprovalManifest::FORMAT, 'entries' => array_values($entries)], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
        ApprovalManifest::fromJson($bytes);   // the draft must itself be a valid manifest

        return new ManifestDraft($bytes, $newOrChanged);
    }

    private static function relative(string $path, string $root): string
    {
        $root = rtrim($root, '/') . '/';

        return str_starts_with($path, $root) ? substr($path, strlen($root)) : $path;
    }
}
