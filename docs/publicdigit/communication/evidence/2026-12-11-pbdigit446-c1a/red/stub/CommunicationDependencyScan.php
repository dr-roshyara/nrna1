<?php

declare(strict_types=1);

namespace Tests\Architecture\Support;

/** The declaration-only stub of step 2 (returns no violations), recreated for the RED of the boundary test's changed expectations. */
final class CommunicationDependencyScan
{
    public const ROOT = 'app/Contexts/Communication';
    public const PUBLISHED_LANGUAGE = 'tests/Architecture/baselines/published-language.json';
    public const APPROVED_EXTENSIONS = ['Core', 'standard', 'date', 'pcre', 'json', 'SPL', 'ctype', 'mbstring'];
    public const SPRINTF_CONVERSIONS = ['b', 'c', 'd', 'o', 's', 'u', 'x', 'X', 'F', 'h', 'H'];
    public const PROHIBITED_INVENTORY = [];
    public const DOMAIN_FUNCTIONS = [];
    public const TABLES = '';

    public function __construct(?string $root = null, array $consumerAllowlist = [], ?array $publishedLanguage = null) {}
    public static function repositoryRoot(): string { return dirname(__DIR__, 3); }
    public function scanSource(string $path, string $source): array { return []; }
    public function scanTree(): array { return []; }
    public static function allowlistProblems(array $allowlist, ?string $governanceAdmission, array $published): array { return []; }
    public static function inventoryProblems(string $root): array { return []; }
    public static function parameterPosition(string $function, string $parameter): ?int { return null; }
}
