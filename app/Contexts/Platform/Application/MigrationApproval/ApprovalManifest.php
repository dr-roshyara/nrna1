<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

use JsonException;

/**
 * PBDIGIT-359 (D-252, design §6): the approval manifest, validated as a WHOLE. Any defect refuses everything; there is
 * no partial reading. Entries are keyed by Laravel's migration name (the file name without ".php"). The digest is the
 * SHA-256 of the exact bytes that were signed, so an execution record can name the manifest it ran under.
 */
final class ApprovalManifest
{
    public const FORMAT = 1;

    /** @param array<string, ManifestEntry> $entries */
    private function __construct(private readonly array $entries, private readonly string $digest)
    {
    }

    public static function fromJson(string $bytes): self
    {
        try {
            $data = json_decode($bytes, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new InvalidApprovalManifest('the manifest is not valid JSON: ' . $e->getMessage());
        }
        if (!is_array($data) || array_is_list($data)) {
            throw new InvalidApprovalManifest('the manifest must be a JSON object');
        }
        if (($data['format'] ?? null) !== self::FORMAT) {
            throw new InvalidApprovalManifest('the manifest format must be ' . self::FORMAT);
        }
        if (!isset($data['entries']) || !is_array($data['entries']) || !array_is_list($data['entries'])) {
            throw new InvalidApprovalManifest("the manifest needs an 'entries' list");
        }
        $entries = [];
        foreach ($data['entries'] as $i => $raw) {
            $entry = self::parseEntry($i, $raw);
            if (isset($entries[$entry->migration])) {
                throw new InvalidApprovalManifest("duplicate migration '{$entry->migration}'");
            }
            $entries[$entry->migration] = $entry;
        }

        return new self($entries, hash('sha256', $bytes));
    }

    private static function parseEntry(int $i, mixed $raw): ManifestEntry
    {
        if (!is_array($raw) || array_is_list($raw)) {
            throw new InvalidApprovalManifest("entry {$i} must be an object");
        }
        $migration = self::text($raw, 'migration', $i);
        $scope = MigrationScope::tryFrom((string) ($raw['scope'] ?? ''));
        if ($scope === null) {
            throw new InvalidApprovalManifest("entry {$i} ('{$migration}'): scope must be 'central' or 'organisation'");
        }
        $sha = $raw['sha256'] ?? null;
        if (!is_string($sha) || preg_match('/\A[0-9a-f]{64}\z/', $sha) !== 1) {
            throw new InvalidApprovalManifest("entry {$i} ('{$migration}'): sha256 must be 64 lowercase hex characters");
        }
        $approval = $raw['approval'] ?? null;
        if (!is_array($approval)) {
            throw new InvalidApprovalManifest("entry {$i} ('{$migration}'): approval is missing");
        }
        $path = $raw['path'] ?? null;

        return new ManifestEntry(
            $migration,
            $scope,
            $sha,
            self::text($approval, 'ref', $i, "'{$migration}' approval"),
            self::text($approval, 'by', $i, "'{$migration}' approval"),
            self::text($approval, 'at', $i, "'{$migration}' approval"),
            is_string($path) ? $path : null,
        );
    }

    /** @param array<mixed> $raw */
    private static function text(array $raw, string $field, int $i, string $where = ''): string
    {
        $value = $raw[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            $at = $where === '' ? "entry {$i}" : "entry {$i} ({$where})";
            throw new InvalidApprovalManifest("{$at}: '{$field}' is missing or blank");
        }

        return $value;
    }

    public function entry(string $migration): ?ManifestEntry
    {
        return $this->entries[$migration] ?? null;
    }

    /** @return list<string> */
    public function migrations(): array
    {
        return array_keys($this->entries);
    }

    public function digest(): string
    {
        return $this->digest;
    }
}
