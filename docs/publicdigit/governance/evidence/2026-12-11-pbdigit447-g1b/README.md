# G-1b evidence (PBDIGIT-447, slice G-1b; plan Rev 2.8 §4 G-1b, §4a, §8a; D-551, D-552 GO-3)

- **Authority:** D-552, the Principal's GO-3 (G-1b only; no G-1a, G-1c, root-unit port or K-5 change).
- **Branch / worktree:** `governance/pbdigit447-g1b`, worktree `../nrna1-pbdigit447-g1b`, base **`e7eff1cae`** (`base-commit.txt`). Code commit **`851aba3b7`**; this evidence follows as a paired docs commit. The main tree was never used for a run.
- **Synthetic data only.** No `.env` read. PostgreSQL only through `scripts/testing/membership-pg.sh` (image `postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`). `bootstrap/cache/services.php` restored after every run.
- **Redaction:** absolute paths → `<g1b-worktree>`, `<scratch>`, `<main-tree>`, `<home>`, `<tmp>` in text files, and `{g1b-worktree}` etc. in JUnit XML (well-formed). The harness's inner `SHA256SUMS` predate the redaction; the root `SHA256SUMS` covers every file except itself.

## 1. Scope (`git diff e7eff1cae..851aba3b7`)
| Kind | Files |
|---|---|
| Production (R2) | `Application/Organisational/NewsletterParticipationRule.php` (new), `PublishedLanguage/ParticipationVerdict.php` (new), `PublishedLanguage/ParticipationRuleAnswer.php` (verdict; day in a refusal; primitive factories; F6/F7 docblock), `ParticipationRuleAsAt.php` (maps the Domain rule; day into the refusal) |
| Tests | `tests/Unit/…/NewsletterParticipationRuleTest.php` (new, 10); `tests/Architecture/GovernanceNewsletterPublishedTypesTest.php` (new, G-T5, 3; R2 guard); `tests/Feature/…/PostgresParticipationRuleTest.php` (+3 cases; F2/F3 wording; **declared inversion: a refusal's `day` was null**) |
| Records | guide 27 + index; plan §12 progress; `PBDIGIT-447` status |

Not changed: `published-language.json` (Q-G1-6 (b)); `FunctionalOfficeAuthorityCheck` (K-5); any Communication or Organisation file; `ParticipationRuleAsAtTest` (its five tests pass unchanged). Classifier: **R2** (four Application files and the architecture test), R0 (other tests).

## 2. Baseline (`baseline/`, at `e7eff1cae`)
| Run | Result |
|---|---|
| Governance unit | 809 tests: 796 pass, **13 errors, all the PBDIGIT-283 boot guard** (Laravel-booting tests refused outside `phpunit.xml`; environmental) |
| GovernancePostgres (harness) | OK, 105 tests |
| Architecture suite | 631: 558 pass, 72 errors (all `fe_sendauth: no password supplied`; environmental), 1 skipped |

## 3. TDD sequence
| Step | Result |
|---|---|
| **Pre-RED** (`pre-red/`): the unit and architecture tests before any production code | errors (class not found). Recorded, **not counted** (a missing class is not a behavioural RED) |
| **Step 0** (`red/step0.diff`, `scaffold/`): declarations only — `ParticipationVerdict`; `NewsletterParticipationRule::forDay` returning a placeholder refusal; an unset `verdict` property. Governance unit suite at Step 0: the existing 809 unchanged (`red/gov-unit-step0.txt`) | — |
| **RED, unit** (`red/NewsletterParticipationRuleTest.txt`) | **10 tests, 10 failures, 0 errors** — all behavioural assertions (verdict null; `expected \InvalidArgumentException`; `null is identical to 0`; the per-tenant arrays; the F6 documentation; the factory signatures) |
| **RED, G-T5** | first run 2 failures, **one of them a test bug**: the test flagged the shared kernel's `TenantId` (`App\Contexts\Shared\Domain\…`) as a Domain leak. Fixed in the test (shared kernel exempt; it is every published entry's organisation argument) before any GREEN; re-run (`red/GovernanceNewsletterPublishedTypesTest.rerun.txt`): **1 failure, the genuine leak** (`ParticipationRuleAnswer::answered(…, ParticipationRule $rule)`) |
| **RED, PostgreSQL** (`red/pg/`; Step 0 scaffold and K-7 at the base loaded before the autoloader, `scaffold/bootstrap.php`; worktree unchanged, `scaffold/worktree-before.sha256`) | **3 tests, 3 failures** (verdict null ×2; `NotTheRoutedOrganisation` not thrown) |
| **GREEN** | unit 10/10; G-T5 3/3; `ParticipationRuleAsAtTest` 5/5 unchanged; GovernancePostgres **108** OK. One GREEN correction: the value-free message first contained "9999-12-31", which contains "-1" — the dates were removed from the message |
| **Regression by test name** (JUnit, `baseline/` vs `green/`) | Governance unit 809 → 819: no new non-pass, none missing (the same 13 boot-guard errors); GovernancePostgres 105 → 108: none; Architecture 631 → 634: none (the same 72 environmental errors) |

## 4. Planted faults (`faults/`; scratch copies before the autoloader; worktree files unchanged, `faults/before.sha256` OK)
| Fault | Caught by |
|---|---|
| F1 drop the day from a refusal | 3 failures (G-T3 refusal, K-7 refusal, factory contract) |
| F2 leak `Day` on `forDay` | G-T5 |
| F3 no input check | 2 errors (the upper-bound cases). The negative case is still refused by the Domain `Day::of` before any read, value-free — a second line of defence, not the entry's contract |
| F4 off-by-one upper bound (`>=`) | the last-day case (G-T2) |

## 5. Deviations and notes
- **Step 0** is not declared in the G-1 plan; it was added, declaration-only, so that the counted RED is behavioural (as for O-1).
- **TDD cadence:** the 10 unit tests went RED together, then GREEN in one minimal step (one small entry and one answer).
- The G-T5 test bug (above) was corrected before GREEN and is shown in the evidence.

## 6. Independent review (ACCEPT WITH CONDITIONS) and follow-up (`review-fixes/`)
| Finding | Action |
|---|---|
| **G1bR-1 (condition)** belonging attributed to Membership | **Fixed test-first.** G-T4 now requires "`belonging` = … Organisation's belonging" and `T-2`; RED recorded (`review-fixes/red-NewsletterParticipationRuleTest.txt`: 11 tests, 1 failure, exactly that assertion); docblock and guide 27 corrected (CH-32, I-6, D-161); GREEN 11/11 |
| G1bR-2 (nit) inner harness checksums | The harness's inner `pg/SHA256SUMS` files **will report `suite.txt: FAILED`** because the paths were redacted after hashing. **The root `SHA256SUMS` is the authoritative checksum** |
| G1bR-3 (nit) exemption broader than precedent | G-T5 now exempts `TenantId` exactly (as `GovernanceOrganisationalPurityTest`). A tightening: passes at once on the real code; a planted Shared-Domain leak (`review-fixes/fault-g1br3/`) is caught (1 failure) — the old prefix exemption would have let it through |
| G1bR-4 (nit) factories validate standings only | **Recorded, not changed** (a production behaviour change outside the condition): the factories validate the standings only; `day`, `source`, `label` and `reason` are not validated. Their only producer is K-7 |
| G1bR-5 (nit) `LAST_DAY` copy | New test `test_g1br5_the_entry_range_equals_the_governance_days_range` ties the entry's bound to `GovernanceDays::dateOf` (characterisation: passes at once, declared) |
| G1bR-6 (nit) test strength and placement | G-T2 now asserts the entry's exact message (so `Day::of`'s own throw cannot pass it); unused `$asked` removed. The K-7 refusal-day case **stays** in the new test file (not moved into `ParticipationRuleAsAtTest`; declared) |
| G1bR-7 (nit) process deviations | Recorded for acceptance: the evidence folder is named `…-g1b` (plan §8 says `…-g1`); the register, session log and CONTEXT entries are made in the main tree, not on this branch; Step 0 was not in the plan |

Regression after the follow-up: Governance unit 809 → 820, no new non-pass and none missing by name (the same 13 boot-guard errors).
