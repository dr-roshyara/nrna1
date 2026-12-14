# PBDIGIT-458: the quality-gate script loads a Windows PHP 8.3 xdebug build (backlog)

**Status:** PROPOSED · prepared by PDGE on 2026-12-14. Discovered by RV-20261214-08 (F-11); kept out of PBDIGIT-452's scope by that plan's Rev 1.2 (`ca19f398b`). Not authorised.

| Field | Value |
|---|---|
| Origin | RV-20261214-08 F-11 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-08-pbdigit452-ci-repair-plan-review-report.md`); PBDIGIT-452 plan Rev 1.2 |
| Owner when authorised | PD-Implementation-Engineer (Session A): engineering harness, `composer.json` scripts |
| Business objective | The quality tier measures coverage on the PHP version the project actually supports (8.5, D-606), so its results can be trusted |
| Q1 · Minimum-capability step (D-423) | **none: supporting work** |
| Q2 · Authorising decision | none yet |
| Q3 · Dependency it satisfies | a quality tier consistent with PBDIGIT-452's single supported PHP minor |
| Q4 · Evidence of completion | the `quality-gate` script loads no version-specific Windows extension, and coverage is produced in CI on 8.5, or the coverage driver is set up by the workflow |

## Fact (verified by PDGE, read-only)
- `composer.json` `quality-gate` loads `-d zend_extension=php_xdebug-3.5.3-8.3-ts-vs16-x86_64.dll`. That is a Windows build for PHP 8.3.
- CI runs it from `greenfield-quality-tier.yml`.
- The script's header says the setting "degrades to a harmless startup notice" on Linux. That claim is source-declared and not verified.

**Traceability:** RV-20261214-08 F-11; PBDIGIT-452; D-606.
