# S3-1d-4: completion report and evidence (ParticipationRuleAsAt, K-7)

**Date:** 2026-11-26 · **Author:** Session A (implementer; this is its own report, not a review) · **Authority:** the Principal's implementation go for S3-1d-4 only (2026-11-26; not yet recorded in the decision register) · **Branch:** `election-flow-updated` (D-357, Q-S3D-6) · **Status:** implemented and tested; **not reviewed, not accepted**; production not authorised.

Paths in the evidence files are redacted (`<repo>`, `<tmp>`). PostgreSQL runs used the isolated harness `scripts/testing/membership-pg.sh` with `postgres:15@sha256:7da5d534…a822`.

## A. Scope
Governance answers K-7, "which participation rule applies in organisation O on day d". Within the knowledge boundary: the labelled **"platform default (D-161)"**. Receiving newsletters and posting require a membership in force and not suspended; reading requires belonging. Beyond the boundary: **refused**, never the default (GQ-2).

## B. Sources followed
- the rule: D-161, D-168;
- where it is built: D-347 (placement, not policy);
- "as known now" only: D-357;
- the branch: D-357 (Q-S3D-6);
- the K-7 contract: M-TDD-01 rev 4, line 64;
- GQ-2, GQ-3: IR-R1C-01-R2;
- plan `docs/plans/20261123-0904-…` §3 item 4 and §5.

## C. Architecture
| Layer | File |
|---|---|
| Domain (pure PHP) | `app/Contexts/Governance/Domain/Organisational/ParticipationRule.php`, `StandingRequirement.php` |
| Application | `app/Contexts/Governance/Application/Organisational/ParticipationRuleAsAt.php`: close, then read the boundary (S3-1d-1 `KnowledgeBoundaryQuery`) |
| Published Language | `app/Contexts/Governance/Application/Organisational/PublishedLanguage/ParticipationRuleAnswer.php` |
| Infrastructure | none; autowired; no calendar (PL-13 untouched); the day comes from the caller |

## D. Tests and evidence
| File | What | Result |
|---|---|---|
| — | unit RED before the code | 5 of 5 failed (classes missing); output not kept |
| `04-governance-unit-organisational.txt` | Governance unit (Domain, Application, Infrastructure) | **265 OK** (260 plus 5) |
| `01-pg-first-run-gq3-assertion-failed.txt` | first PostgreSQL run | 4 tests, **1 failure**: the GQ-3 assertion of equal boundary values (see G) |
| `02-pg-s3-1d-4-green.txt` | PostgreSQL S3-1d-4 after correcting that assertion | **4 OK** |
| `03-governance-postgres-suite.txt` | the full Governance PostgreSQL suite | **69 OK** (65 plus 4); 1 known deprecation (`config/database.php:66`) |
| `05-architecture-suite.txt` | the full Architecture suite, including the Governance purity and reconstitution guards | 399; **only the 4 known failures** (2 Election, `ConstitutionalBoundaryTest`, `Phase_C25…`); none new |
| `06-mutant-m1-gq2-refusal-removed.txt` | mutant M1: the GQ-2 refusal removed | **caught by 2 unit tests**; reverted, checksum verified |

**Notes:**
- **Order:** the PostgreSQL tests were written after the code; they verify integration and had no RED of their own, except the GQ-3 run above.
- **Not run:** deptrac (it does not analyse Governance); a mutation tool.
- **CI:** the PostgreSQL suites are not in CI. The Architecture suite runs in the CI merge gate, but no CI result was seen.

## E. Boundaries
- Governance reads only its own boundary.
- No other context's tables.
- No framework imports in the new Domain classes (purity guard green).
- No consumer changed.
- Another organisation is refused (PostgreSQL test).

## F. Deviation: GQ-3 only partly provable
- GQ-3 says AuthorityCheck, T-1 and K-7 "use the same per-organisation `governanceClosedThrough` at a given τ".
- **The first PostgreSQL run asserted equal boundary values** for AuthorityCheck and K-7 asked one after the other, and **failed**. Under D-357 each question closes to its own moment.
- **Proven instead:**
  - both read **one** per-organisation head: holding it makes both fail closed;
  - boundaries seen in order never go backwards.
- **Not achievable now:** several questions answered at **one shared τ**. Newsletter R1's "one send, one τ" (M-TDD-01 rev 4) may need a shared-boundary API: **a design question for the Principal, not decided here.**
- GQ-3's T-1 part stays open (S3-1d-3 is not authorised).

## G. Open items (S3-1d-4 only)
1. **The shared-τ question** for Newsletter R1 (F).
2. **Records not updated** (the go's limits): the decision register (the go, later the acceptance), PBDIGIT-389, roadmap row GOV-04, `DEVELOPMENT-STATUS.md`.
3. **A stale label** in `developer_guide/governance/00_index.md` row 18 (the S3-1d-2 guide still mentions the forum moderator, removed by D-360). Outside this increment; not changed.

## H. Authorisation
- No other increment implemented.
- None of DM-1 … DM-8 decided.
- No unrelated file changed.
- No push, merge or deployment.

**Awaiting:** an independent review and the Principal's acceptance. **Administrator instructions:** none (no migration, no setting).

**Developer guide:** `developer_guide/governance/20_s3_1d_4_participation_rule_as_at.md`.
