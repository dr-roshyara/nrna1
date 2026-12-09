# PBDIGIT-433 S-5 Step 8, and Steps 6–8 as a whole: independent review

- **Commissioned by:** Session A, 2026-12-09 (plan Rev 2.1 §D).
- **Reviewer:** an independent, read-only subagent that did not write the work.
- **Object:** worktree HEAD `1ba88c425`. Step 8: `4950ff6f0..1ba88c425` (7 commits). Steps 6–8: `b9fe033bf..1ba88c425` (16 commits).
- **Report:** saved below in substance. Session A added this header, and verified R8-1 independently: `phpunit.membership-pg.xml` lists only `Membership/Organisational`, `Platform`, `Identity`, `ReferenceGeography` and `Governance/Organisational`.
- **The Principal decides.**

## Verdicts
- **Step 8: ACCEPT WITH CONDITIONS.** The production change is within scope and sound; no assertion was weakened; R82-6 is met. **Conditions:** close R8-1 and R8-2, and correct R8-6 and R8-7.
- **Steps 6–8 as a whole: READY WITH CONDITIONS for S-5 Step 9.** The conditions are the Step 8 conditions. At Step 9, PBDIGIT-444 (the P7c GAP), PBDIGIT-443 and the evidence 54 deviations must be explicitly accepted, as limits, or scheduled.

## Scope
- **Production:** only `ImportRowExecutor.php` changed across Steps 6–8: the 6.2 outer catch, 8.2's `storableReason` and call site, and 8.2b's docblock only. The hash is `154a0d33…cbf0`. There is no migration and no change to another context.
- **Tests:** the Step 8 net diff removes no test lines. The per-commit removals are:
  - the R53-5 reshaping (all three cases exist);
  - `/D` (stronger);
  - the R81-2 witness replacement: stronger for F81-5 but not a logical superset. Re-freezing without a fingerprint call would be seen only by the old witness, and that property is still witnessed at `ImportRowExecutorTest.php:804` and by the property seeds (R8-8).

## Slice 8.3
- **R82-6:** the staging is legitimate. `save` checks coherence, not validation. The test proves an accepted write through the real CHECK, but not that the raw reason would be refused; that is deductive, and the in-test parenthetical is inferred (R8-5).
- **The reachability observation is correct.** One nuance (R8-9): the shape rules come from People value objects (`PersonName`, `ContactEmail`, `MemberNumber`), so a People-side change under an unchanged `organisation-import/v1` reaches R5X-5. The fix covers a plausible drift path.
- **The D-528 test is sound.** It kills F83-P1 for the right reason, but the kill is narrower than the parent fault (R8-2).
- **Faults:**
  - re-planted: F83-J1 (identical hash), F83-P1 and an F83-J2 variant, all killed;
  - judged by reading: the PostgreSQL ones, all plausible as stated;
  - the "before" hashes match.
- **Regression:**
  - **Governance** at the branch point `331270ee6`: appropriate.
  - **Membership** at the `main` merge-base `e698cfdbb`: not comparable (4,580 commits and 255 Membership files away; R8-3).
  - **Full PostgreSQL suite** against B0 `9229c4afd`: appropriate for its five directories, but it **contains no Organisation directory** (R8-1). Assertions are 20202 against 20206 with identical files; unexplained (R8-4).
  - **Architecture:** the branch point, not the main tree (disclosed).
- **The evidence 53 §D corrections are true.**

## The readiness matrix (evidence 54)
- **Test names:** all 156 real test names exist exactly once (the one miss is an elided range).
- **Attributions:** all 110 `Class::method` attributions are correct.
- **Evidence ids:** 27 rows spot-checked, all record what is cited.
- **Counts:** 87 = 71 + 15 + 1.
- **Inaccuracies:**
  - R1 omits R8-1;
  - U21/F15 still say "uncommitted", and the real deviation is R8-2;
  - the D3 note is wrong: `PostgresSubmitRegisterPackageTest.php:30` and `PostgresNumberHoldingsTest.php:89` resolve `app(PackageFingerprint::class)`;
  - the header HEAD and the list numbering.

## Findings
| Id | Severity | Finding | Recommendation |
|---|---|---|---|
| R8-1 | MAJOR (evidence integrity) | Evidence 53 §E and matrix R1 claim that the full isolated suite covers "every context's PostgreSQL tests". It has no Organisation directory (815 = the pre-S-5 count). The Organisation PostgreSQL directory was not run whole in 8.3 (plan §C.3 item 5; D-527 (3)); the last whole run is 8.2's 248/1112. | Correct both texts. Run the Organisation directory at `1ba88c425` (249 expected), or record 8.2's run plus the 11-test file run as the evidence, as a deviation. |
| R8-2 | MEDIUM | Writing the contact on a replay only when the existing record has none survives all 727 Organisation unit tests. F83-P1's parent fault is killed only where a contact exists. It is unreachable in S-5 today. | Add a People data set whose first record has no contact, or record it as a deviation. |
| R8-3 | MINOR | The Membership baseline is not comparable. | Compare at the branch point `331270ee6`, or state why not. |
| R8-4 | MINOR | 20202 against 20206 assertions; unexplained. | State the cause, or label it unexplained. |
| R8-5 | MINOR | R82-6 has no PostgreSQL fault; the test's parenthetical is inferred. | Mark it inferred, or plant once. |
| R8-6 | MINOR | Matrix staleness: the header HEAD, "uncommitted", the D3 note, the numbering. | Correct them. |
| R8-7 | MINOR | Guide part 8 calls the matrix "evidence 53"; it is 54. | Correct it. |
| R8-8 | OBSERVATION | The R81-2 replacement is not a superset (see Scope). | None. |
| R8-9 | OBSERVATION | People value-object rules can reach R5X-5 under an unchanged version. | Note it for Step 9. |

## Faults (the reviewer's; scratch copies; more than zero tests each)
| # | Fault | Hash | Tests | Result |
|---|---|---|---|---|
| R8-F1 (= F83-P1) | contact written on an existing record | `36069727…0f85` | 13; 727 | killed: both D-528 data sets |
| R8-F2 (= F83-J1) | `usort` removed | `20e7aad5…a8a5` (identical) | 73; 15; 727 | killed |
| R8-F3 (≈ F83-J2) | `array_values($member)` | `35ab5ee5…9093` | 727 | killed |
| R8-F4 | contact written only if the existing record has none | `1923bfa7…6be1` | 727 | **SURVIVED** (R8-2) |
| R8-F5 | `storableReason` with `preg_replace` limit 1 | `6ef7cde7…b46c` | 85 | killed |

## Run
- **Unit:** the Organisation unit directory `OK (727, 4359)`.
- **Architecture:** `--filter OrganisationImport` 72 OK.
- **Hashes:** `SHA256SUMS` 54 OK; the evidence 53 §A hashes match.
- **Not re-verified:**
  - any PostgreSQL run;
  - the other contexts' unit runs;
  - the full Architecture suite.
- **State:** `services.php` unchanged; nothing edited, staged or committed.

## Matters for the Principal
1. **R8-1:** require a whole Organisation PostgreSQL directory run before Step 9, or accept 8.2's run plus the 11-test file with corrected wording.
2. **R8-2:** a People data set, or a deviation.
3. **Step 9 acceptance limits:**
   - PBDIGIT-444 (a named limit of the personal-data requirement);
   - PBDIGIT-443;
   - the 15 deviations;
   - R5X-6;
   - the two reason spellings.
4. **The reviewer's recommendation:** items 1–2 as conditions before Step 9; item 3 as documented limits.
