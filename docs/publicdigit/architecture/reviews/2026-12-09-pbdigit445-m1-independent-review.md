# PBDIGIT-445 M-1: independent review

- **Commissioned by:** Session A, 2026-12-09, after the M-1 commit.
- **Reviewer:** an independent, read-only subagent that did not write the work. It edited nothing and ran nothing against PostgreSQL; it ran the M1-T4 unit command once (`OK (7 tests, 27 assertions)`).
- **Object:** commit `5871233a4` on `membership/pbdigit445-m1-tests` against base `d1726a8da` (`git show`, `git diff`), checked against MEM-12 Rev 2.4 §9–§13 and the in-force-members plan Rev 2.2 §7, and the agreed 11-item manifest.
- **Report:** saved below in substance; Session A added only this header and the "Disposition" column.
- **The Principal decided (D-537):** docs fix-up M-1b, then close.

## Verdict: ACCEPT WITH CONDITIONS
No blocker. The commit is within the manifest and changes no production code. M1-T4 and M1-T8 meet MEM-12 §9 Rev 2.4, and all five planted faults went RED at their named assertions. One MEDIUM finding: a wrong technical claim in guide 48 (M1R-1). The rest are LOW wording or completeness points.

## Findings
| Id | Sev | Finding | Evidence | Recommendation | Disposition (D-537) |
|---|---|---|---|---|---|
| M1R-1 | MEDIUM | Guide 48's "Pitfall (M1-T8's fault)" is wrong: the setup's `findByHolder` runs in `DecideAndAppend` before `create` and `append`, on a fresh database, so no fact row exists and an idempotent `UPDATE` would first apply during the first C2 call, after the "before" digest. The fault-diff comment repeats the reasoning. The fault itself is fine | guide 48 :74; `faults/f5-m1t8/fault.diff.txt`:10; `RecordAttestedMembershipHandler.php`:65; `DecideAndAppend.php`:66, :78, :90 | Correct or remove; keep non-idempotence only as robustness; disclose if an idempotent fault was tried | **Fixed in M-1b** (guide corrected; README §3a; no idempotent fault was run; the diff kept as evidence) |
| M1R-2 | LOW | Guide 48 says "the four Membership-side criteria of A-9 (criteria 1, 3, 4)"; the Membership half has five criteria, and criterion 4 also covers "no second authority" | guide 48 :13; MEM-12 §10 | Reword | **Fixed in M-1b** |
| M1R-3 | LOW | The unknown holder's empty item is checked by `seq` and `inForce` only | M1-T8 loop | Assert the full empty item, as `:655` does | **Named limit** (K-4a.2 or later) |
| M1R-4 | LOW | `[$item] = $answer->items()` does not assert exactly one item | M1-T8 loop | `assertCount(1, …)` | **Named limit** |
| M1R-5 | LOW | Each organisation's digest brackets only its own calls, so a write by A's reads into B is not detected; the docstring's "in either organisation" reads broader; the clock check would miss a second clock row | M1-T8 :741–787 | Narrow the wording, or digest both before any call | **Named limit** |
| M1R-6 | LOW | R-7 is stated, not enforced | M1-T8 docstring; MEM-12 §15 R-7 | Optional: assert the closer's due-binding | **Named limit** |
| M1R-7 | LOW | README §3: "33 assertions passed before it" counts the failing one | README :44 | Reword | **Fixed in M-1b** |
| M1R-8 | LOW | The root `SHA256SUMS` covers 64 of 75 files (not itself and the 11 inner sums), while the README said "every file"; all 64 verify | README §Redaction | Add them or reword | **Fixed in M-1b** (reworded; regenerated) |
| M1R-9 | LOW | The in-force plan also edits §12 "Next actions"; MEM-12 §19.1 still says the M-1 report is "saved, not committed" | plan :250; MEM-12 :401 | Record it, or update §19 | **Fixed in M-1b** (MEM-12 §19.1 updated; the §12 edit recorded here) |
| M1R-10 | LOW | Session log says "under `/home`", README "under the parent directory"; `isolation/main-status-*.txt` commit the main tree's listing of other sessions' file names | session log; `isolation/main-status-before.txt` | Align; consider hash plus count | **Fixed in M-1b** (wording aligned; listings replaced by `isolation/main-status-summary.md`; they remain in `5871233a4`'s local, unpushed history) |

## Verified as correct (summary)
1. **Scope:** only the 11 manifest items; the diff over `app routes config database resources tests/Architecture` is empty; no `published-language.json`, S-5, K-4a or register change; the routing-test hunk only adds lines after :695; `:653`, `:660`, `:692` are the assertions MEM-12 names; `:786` is M1-T8's digest assertion.
2. **M1-T4:** provider from `CoverageKnownAtRefusal::cases()` (3 × 2 = 6 cases); `expectException(LogicException)` plus the real message; converse test for a complete empty answer.
3. **M1-T8:** all four production bindings asserted; the unchanged-table set equals every Membership per-organisation table except the ledger clock, plus `outbox_events`; digests by primary key on the routed connection; non-vacuity; readings 1000/1100/1200; τ now, before the facts, unknown holder; `closed_through` NULL-or-lower before and equal after, in µs; other clock columns unchanged; complete answers with `closedThroughMicros` = reading; `seq` and terms that differ between organisations.
4. **Planted faults:** each diff matches MEM-12's fault (f2 with the M23R-1 guard); before = base blob = after for all five; RED f1 6 failures / 0 errors; f2 `:653` (B iteration); f3 `:660` after `:651`–`:656` (A iteration); f4 `:692`; f5 `:786` (count equal, digest differs); GREEN after each restore; M1-T6 independent of B0 T-4; `faults/testfiles.sha256` equals the committed blobs.
5. **Regression:** failing-name lists byte-identical baseline vs post-change for unit (69), Architecture (72) and full harness (15), matching evidence 58; counts +7 and +1; claims at the right strength; the disclosures do not undermine the evidence.
6. **Guide and records:** apart from M1R-1 and M1R-2, guide 48 matches the code and evidence; records say "awaiting review and acceptance; not merged"; no absolute local paths or user identity in the added lines.
