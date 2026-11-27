<!--
EKS-70 record. Verbatim final report of a fresh, read-only review subagent (general-purpose),
commissioned 2026-11-27 on the Principal's acceptance of "Principal DDD Architect review: EKS-58 and EKS-59".
Saved unedited by the orchestrating session. The reviewer changed no repository file (verified:
no new working-tree entries besides the EKS-70 story; no leftover worktrees).
Orchestrator spot-check of E59-1 (executed): `classify app/Http/Controllers/VoteController.php
app/Services/VoterEligibilityService.php tests/Feature/CodeControllerTest.php
app/Contexts/Membership/Application/DTOs/X.php` → R1, R1, R0, R2. Finding confirmed.
Same model family as the implementer: "fresh", not fully independent. Placement: PENDING (EKS-57).
This report is ADVISORY. The Principal decides the correction scope and the first pilot task.
-->

# Independent review: EKS-58 and EKS-59 (read-only)

## 1. Executive verdict

- **The code is sound and proportionate.** It is about 500 lines of Python: a pure domain, a thin application layer, YAML and CLI adapters, and 85 passing tests. Do not restructure it.
- **EKS-58 (registry):** structurally valid. It is **not on the critical path** of a pilot, because no command uses it to guide a change; it only validates and summarises. Its one material risk is the summary line "covered 35", which over-reads. Fixing that wording is enough for a pilot. The previous audit's five-dimension remodel and its "verify all 97 chapters" requirement are disproportionate at this stage.
- **EKS-59 (classifier):** the algorithm is correct; highest tier wins per path and per change. The **rule data has one material gap**, and it is larger than the previous audit's D-12. The legacy voting path is R1 and the tests that protect voting behaviour are R0. That covers `VoteController::store`, which hashes `code_to_save_vote` (line ~1105), along with the code, eligibility, tenancy and voting middleware. Meanwhile, renaming a Membership DTO is R2. The risk ranking is inverted on the most important behaviour in the product.
- **Friction:** 39 of the last 60 product commits classify as R2, where the output says "change contract REQUIRED". The contract mechanism (EKS-60) does not exist yet.
- **Pilot readiness:** a small advisory pilot is reasonable after about 4 small, testable corrections (§8). No new stories, contract machinery or CI are needed first.

## 2. Verified implementation facts (commands I ran)

| Command | Result |
|---|---|
| `python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q -p no:cacheprovider` | **85 passed** (0.58 s) |
| `eks_path.py principles summary` | `INV 7 · GATE 31 · HEUR 20 · REV 27 · NONE 12`; `covered 35 · planned 50 · none 12`; rc 0 |
| `eks_path.py principles validate` (run from the repo and from `/tmp`) | "VALID: 97 principles, every home resolves", rc 0 both times; the launcher is location-independent |
| Registry stats (Python over `principles.yaml`) | `secondary` is empty in 97/97 rows. Homes: 27 point to `principles.yaml#review_dimensions`, 15 to EKS-61, 12 to bare `.claude/CLAUDE.md` (all the NONE rows), 9 to `.claude/CLAUDE.md#the-operating-loop`. 12 NONE rows share one identical rationale. 4 of 16 dimensions are unused (Business value, Coupling, Security, Reversibility). |
| `grep Status` on the homes | ES-001/002/005/006 are **PROPOSED**; `Implementation_Process_v1.1_Draft.md` is **DRAFT**. This confirms that ~15 "covered" rows rest on non-adopted documents. |
| Mutation test in a detached worktree (`git worktree add --detach …/eks70/wt HEAD`): removed the `..` and absolute-path guard in `adapters/yaml_files.py:29` | **85 still pass**; the mutant resolves `/etc/passwd` as True. Worktree removed afterwards. |
| `git ls-files \| grep -iE 'requirements\|pyproject\|Pipfile'` | No Python dependency manifest. PyYAML 6.0.3 is installed locally but undeclared. |
| `classify` on 35 real paths (§4), the tier of every file in `app/ tests/ …`, and the tier of the last 60 product commits | see §4 |
| `git show --name-only` vs `--name-status` on rename commit `51fdbfb8b` | `--name-only` lists only the rename **destination** |
| `pdftotext` of the book, chapter "Database As a Fortress" | It is about the database enforcing referential integrity and domain constraints, not about blocking destructive commands (see E58-4) |

The main working tree was not modified: `git status --short` shows the same 24 entries as at the start.

## 3. EKS-58 findings (principle registry)

**Structure: sound.**
- `domain/principles.py` has no I/O; whether a home exists is asked through the `HomeResolver` port.
- `validate_registry` covers shape, count, id range, duplicates and gaps, class, secondary class, home, rationale, the coverage↔NONE coupling, and the REV dimension.
- `parse_registry` refuses anything invalid.
- The application layer (`check_registry`) is a thin pass-through. It is marginal but harmless.
- The layering guard `tests/test_architecture.py` is real.
- **Security:** only `yaml.safe_load` is used, and data is never executed.

| ID | Finding | Class | Evidence | Verified? |
|---|---|---|---|---|
| E58-1 | **"covered" over-reads.** It means "a related file exists", nothing more. ~15 of the 35 covered rows rest on PROPOSED/DRAFT homes, and 14 point to CLAUDE.md prose. `summary` prints "covered 35" with a caveat line, but a developer will read it as "35 lessons are controlled". `validate` says "VALID", which reads as semantically valid. | **MAJOR (wording only)** | `cli.py` summary and validate output; status lines of the ES files | yes |
| E58-2 | The traversal and absolute-path guard is **untested**: removing it leaves 85/85 green. Impact is low, because it is a local tool, the resolver only returns a boolean existence answer, and there is no privilege boundary. The real risk is a row pointing outside the repo and still validating. | MINOR | mutation above | yes |
| E58-3 | NONE rows have a meaningless home (`.claude/CLAUDE.md` does not mention them). REV rows have a self-referential home. Both are honestly marked `none`/`planned`. Cosmetic. | MINOR | home counts | yes |
| E58-4 | **Source drift.** #23 *Database As a Fortress* is homed at `db-safety-check.sh`, which blocks `migrate:fresh`. The chapter is about DB-enforced integrity constraints, so this is **DRIFT**, not PARTIAL as the previous audit said. I also confirmed: #94 (rationale "acceptance is a human act" ≠ user resistance to a new system) and #71 (ER-08 is "reviews record, implementations repair", not scope creep). The 12 NONE rows share one boilerplate rationale ("Leadership/personal practice"), which is wrong at least for #95 *Consommé*. | MINOR for a pilot, because nothing consumes the rows yet | `principles.yaml`; book text at the chapter | #23, #71 verified; #94, #95 from rationale text |
| E58-5 | Anchors into `.claude/CLAUDE.md` do not match rendered heading slugs. `#the-operating-loop` is truncated, and the emoji headings start with `-`. Anchors are unchecked by design. | MINOR | slug check | partly; not checked in a renderer |
| E58-6 | `secondary` is unused in 97/97 rows. It is a speculative field. | OBSERVATION | stats | yes |
| E58-7 | PyYAML is undeclared. | MINOR | no manifest | yes |
| E58-8 | `pathlib` is on the domain allow-list, so the guard (which forbids only `open()`) would not catch `Path(...).read_text()`. No domain file imports `pathlib` today. | OBSERVATION | `test_architecture.py:17`, domain imports | yes |

**Is the terminology useful to a developer?**
- INV/GATE/HEUR/REV/NONE is understandable.
- The nature/mechanism conflation the previous audit describes is real, but it does not hurt a pilot.
- The registry currently answers no question a developer asks during a change ("which lessons apply to *this* change?").
- Leave it as a reference catalogue for the pilot and fix only the summary wording.

## 4. EKS-59 findings (risk classification)

**Mechanism: correct.**
- `_classify_path` takes the strictly higher tier, so the first rule wins a tie, which is harmless.
- `classify` takes the max across paths.
- Glob semantics are documented and pinned.
- Rules are config-validated.
- The `TaskClass` enum is defined and tested but has **no consumer** (OBSERVATION/DEFER).

**Real paths classified:**

| Path | Tier | Sensible? |
|---|---|---|
| `docs/publicdigit/DEVELOPMENT-STATUS.md` (doc edit) | R0 | yes |
| `resources/js/Components/Jetstream/PublicDigitHeader.vue` (small UI) | R1 | yes |
| `app/Contexts/Membership/Domain/Organisational/Member.php` | R2 | yes |
| `app/Contexts/Membership/Infrastructure/Organisational/PostgresMemberRepository.php` | R1 | acceptable |
| `app/Contexts/Elections/Domain/Policies/VoterEligibilityPolicy.php` | R2 | yes |
| `app/Services/VoterEligibilityService.php`, `app/Http/Middleware/VoteEligibility.php` | R1 | **no**: voter eligibility |
| `app/Http/Controllers/VoteController.php` (vote submission, code hashing), `CodeController.php`, `app/Services/RealVotingService.php` | R1 | **no**: anonymity and the two-code system live here |
| `app/Http/Middleware/EnsureBoundModelsBelongToOrganisation.php` | R1 | **no**: tenant isolation enforcement |
| `app/Models/Vote.php`, `Code.php`, `VoterSlug.php`; `app/(Http/Middleware\|Services)/TenantContext.php` | R3 | yes |
| `app/Models/VoterInvitation.php`, `VoterRegistration.php` (`*Vote*` over-matches `Voter*`) | R3 | over-classified; safe direction (minor) |
| `tests/Feature/Characterization/Phase1/VotingIntegrityCharacterizationTest.php`, `tests/Feature/CodeControllerTest.php`, `tests/Feature/Audit/VoteControllerAuditTest.php` | R0 | **no**: guards of R3 behaviour |
| `tests/Feature/Characterization/Phase1/BallotAnonymityCharacterizationTest.php` | R3 | yes |
| `tests/Architecture/VotingEntitlementSinglePointTest.php`, `tests/Architecture/baselines/published-language.json` | R2 | yes |
| `database/migrations/organisation/2026_11_14_300400_create_outbox_events.php`; a context migration under `Infrastructure/Database/Migrations/Tenant/` | R2 | yes |
| `scripts/knowledgeos/governance/engineering_path/tests/test_architecture.py` (EKS's own fitness test) | R1 | no: should be R2 |
| `.claude/scripts/db-safety-check.sh` (a protective hook), `phpunit.xml` (can drop test suites) | R1 | weak, though these are seldom changed |

**Findings:**

| ID | Finding | Class | Verified? |
|---|---|---|---|
| E59-1 | **Risk inversion on the legacy voting and tenancy path** (production code and its behavioural tests), shown in the table above. Real history confirms it: commit `854989243` "vote-casting specs rewritten…" (`tests/Frontend/CreateVoting*.spec.js`) classifies **R0**. So do `3f8334ded` (security route test) and `85da16815` (cross-organisation refusal test). **Test deletion or weakening evades classification** except for files named `*Anonymity*`/`*Tenant*` or under `tests/Architecture/`. | **MAJOR** | yes |
| E59-2 | **Friction.** 1,517 of 2,393 tracked `app/` files are R2, and 39 of the last 60 product commits are R2 ("change contract REQUIRED"). R2 stops discriminating. The required artifact does not exist (EKS-60 is BACKLOG), so the advice cannot be followed. | MAJOR for the pilot (wording); the tier calibration itself is DEFER until pilot data exists | yes |
| E59-3 | **Rename evasion.** The developer guide's own example `classify $(git diff --name-only main...HEAD)` lists only the rename destination. Moving `tests/Architecture/X.php` to `tests/Unit/` therefore classifies R0. The guide's pitfall line defers the fix to EKS-61. | MINOR (a one-line guide fix: `--no-renames`) | yes (`51fdbfb8b`) |
| E59-4 | Dead rule: `scripts/**/tests/**` R0 is always overridden by `scripts/**` R1, so the EKS's own guard is R1. | MINOR | yes |
| E59-5 | The claim boundary ("where, not what") is stated in the code, YAML and guide. The R0–R3 table in guide 02 is understandable. | OBSERVATION (good) | yes |

## 5. Material defects to correct before a pilot

1. **E59-1:** voting, eligibility and tenancy production paths and their behavioural tests are under-classified.
2. **E58-1 / E59-2 (wording):** the output over-reads. "covered" means a home exists, and "VALID" means structurally valid. "change contract REQUIRED" points to a mechanism that does not exist.

No CRITICAL findings.

## 6. Minor defects and deferred improvements

- **MINOR:** E58-2 (two resolver tests), E58-3, E58-4, E58-5, E58-7, E59-3, E59-4, and `*Vote*` over-matching.
- **OBSERVATION:** E58-6, E58-8, unused `TaskClass`.
- **DEFER:**
  - the model remodel (lesson_nature, mechanism, state, authority, basis);
  - book verification of all 97 rows;
  - tier recalibration of R2 (wait for pilot data);
  - DONE vs ACCEPTED record fields;
  - the test-presence observer's scope (EKS-68).

## 7. Is EKS sufficient to start a small advisory pilot?

**Yes, after §8 items 1–2. Items 3–4 are cheap and optional.**

The usable path today is: understand the change → `classify` → apply EP-01-Light (R1) or EP-01 (R2+) → implement test-first → review. The registry is not needed for the first pilot.

Do **not** wait for EKS-60 (contracts), EKS-61 (CI and skill), or EKS-62 to 65. Run one real change, observe what was useful and what was noise, then decide.

## 8. Recommended minimum correction scope (each item testable)

1. **`risk_rules.yaml`: raise the legacy voting and tenancy path.**
   - **R3:** the voting controllers (`Vote`, `Code`, `DeligateVote`, `DeligateCode`, `ElectionVoting`, `Result`, `HasVoted`, plus their `Demo/` counterparts), `app/Services/*Voting*Service.php`, `VoterEligibilityService.php`, voter-slug and voting middleware, `EnsureBoundModelsBelongToOrganisation.php`, `IdentifyTenantFromHeader.php`.
   - **R2 or R3 for their tests:** `tests/Feature/Characterization/**`, `tests/**/*Vot*Test*`, `tests/**/*Code*Test*`, `tests/Feature/Security/**`, `tests/Frontend/*Voting*`.
   - The exact list is a Principal decision.
   - *Test:* RED first, by adding these real paths to `TestRealPublicDigitRules`.
2. **CLI wording.**
   - `validate` → "STRUCTURALLY VALID".
   - `summary` → label the count "home exists", and print the PROPOSED/DRAFT caveat.
   - `classify` R2+ → "plan required (EP-01); change contract not yet available (EKS-60)".
   - *Test:* CLI string assertions.
3. **The EKS's own guard is R2, and the dead rule is fixed** (E59-4). *Test:* one pinned path.
4. **Two resolver tests** (`..` and absolute path), and the guide's example changed to `git diff --name-only --no-renames`. *Test:* re-run the mutant, which must now fail.

## 9. Recommended first real task: PBDIGIT-396 F-2

**The task:** the live ballot error message `No selection for: <post>` should tell the voter to select a candidate or Skip.
- Files: `resources/js/Pages/Vote/CreateVotingPage.vue`, `tests/Frontend/CreateVotingPage.spec.js` (two **known-red** assertions), and the en/de/np translation files.

**Why it is a good probe:**
- It is small, real and voter-facing, with an existing RED test, so test-first is natural.
- It sits **exactly on the E59-1 gap.** Today it classifies **R1**, with the spec at R0. It is vote-casting behaviour where weakening the assertion instead of fixing the message would be the tempting shortcut. The pilot shows whether the corrected rules flag it and whether the resulting ceremony feels proportionate.
- It does not need F-1's open business decision. That decision needs the Principal (option C, then A), so keep F-1 out of the probe.
- Record only a few lines of evidence: the tier, whether it seemed right, the time the path added, and what was noise.

## Where I disagree with the previous audit (EKS-66)

1. **D-12 is understated.** The gap is not only "ordinary tests that guard R3 behaviour". The **production** legacy voting path (`VoteController::store`, code hashing, eligibility service and middleware, organisation-binding middleware) is also R1. This is the main EKS-59 defect.
2. **D-13 is inaccurate.** The audit says EKS's "own R2 rule" would flag the `test_architecture.py` widening. Under the actual rules that file is **R1**: `tests/Architecture/**` does not cover `scripts/`, and `scripts/**` overrides `scripts/**/tests/**`. The real defect is that EKS's own fitness test is not classified as a guard (E59-4).
3. **#23 is DRIFT, not PARTIAL** (checked against the book).
4. **Severity of D-2, D-3 and D-8: MINOR, not Major.** NONE and REV homes are honestly marked `none`/`planned`. The traversal guard protects only a boolean existence check in a local tool with no privilege boundary. Agreed that it is untested (mutation verified).
5. **D-1 remedy and D-7 "verify all 97": disproportionate before a pilot.** The registry is not consumed by any working step. Fix the wording now, and fix source fidelity row by row when a row is actually used.
6. **Anchors:** beyond the 9 `#the-operating-loop` rows, the other CLAUDE.md anchors (5 rows) also appear not to match rendered slugs. Not verified in a renderer.
7. **D-11 (DONE vs ACCEPTED):** a valid record issue, but not relevant to pilot usefulness. DEFER.
8. **Agreed and verified:** the counts, the PROPOSED/DRAFT homes, empty `secondary`, the #71 mismatch, PyYAML undeclared, and the 85 passing tests.

Not verified: the audit's 22-mutant run (I re-ran only the guard mutant); the T-3 partial-tree failures; whether `VoteAnonymityTest` and `TenantIdEnforcementTest` pass (PHP tests not run).
