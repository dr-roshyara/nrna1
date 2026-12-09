# PBDIGIT-445 K-4a.2: independent review

- **Commissioned by:** Session A, 2026-12-09, after the K-4a.2 commits.
- **Reviewer:** an independent, read-only subagent that did not write the work. It ran the query unit test (OK 22/52) and the INV-K test (OK 7/35) on the clean worktree at `8d893d94d` (`bootstrap/cache/services.php` unchanged); no PostgreSQL.
- **Object:** commits `ee096b456` (code, tests, guide, records) and `8d893d94d` (evidence) on `organisation/pbdigit445-k4a2`, base `7362e9470`, checked against plan Rev 2.2 §5–§9, D-536, D-539, D-540, D-542 and M-TDD-01 rev 4.
- **Report:** saved below in substance; Session A added only this header and the "Disposition" column.
- **The Principal decided (D-543):** fix-up K-4a.2b (tests and docs), then close.

## Verdict: ACCEPT WITH CONDITIONS
No blocker or major. The query is correct against §5; the scope matches §8 as amended by D-542; the evidence checks out. Conditions: three test/doc fixes and one correction to the S4 contract before it binds S4-f; no production change needed.

## Findings
| Id | Sev | Finding | Evidence | Recommendation | Disposition (D-543) |
|---|---|---|---|---|---|
| K42R-1 | MEDIUM | The S4 contract binds S4 to `person-store-unavailable`, which exists only because K-4a takes its keys from Organisation's person records (Q-1 (a)); S4 may derive keys otherwise. Fault Q6 was caught only by that contract row | contract :125–144, :51; K-4a test :101; `faults/query/Q6…/red.txt` | Move it into K-4a's own test (add that test first); restrict the contract to Membership and calendar refusals | **Fixed in K-4a.2b** (K-4a test added; contract restricted; Q6 re-run: still caught) |
| K42R-2 | LOW | Hook docs do not match the tests: `rootAnswering` must yield `CLOSED_THROUGH`; `rootRefusing` uses another τ for before-calendar | contract :35–51, :112 | State both | **Fixed** |
| K42R-3 | LOW | The contract omits "boundary-not-closed carries closedThrough" and a multi-span (gap) case | contract :75–144 | Add both | **Fixed** (two contract tests) |
| K42R-4 | LOW | Ada carries two of §7's expectations; no in-force-never-suspended member end to end; ended shown for d = `to` only | PG test :168, :184–198 | Optional row, or state it | **Stated** (README, guide, test docblock) |
| K42R-5 | LOW | Wiring claims overstated: End/Suspend with `FakeAuthority`; three instance bindings, only the clock disclosed; "no stub" true only for the source-of-truth check | PG test :38–40, :62–66, :126, :134; guide part 2 | Name them | **Fixed** (test docblock, guide, README) |
| K42R-6 | LOW | README imprecise: RED was 15 errors + 1 failure (one `InvalidPersonValue`); `green/pg-end-to-end` ran the base tree; run arguments unrecorded; Organisation not in the full-harness config; deprecations | `red/unit-query.txt`; `green/pg-end-to-end/run.txt`; `phpunit.membership-pg.xml` | Correct | **Fixed** |
| K42R-7 | LOW | Member order (ascending R) undocumented in the published type | `MembersOfScopeAnswer.php`:56–64 | Document it | **Fixed** (docblock: order not part of the contract) |
| K42R-8 | LOW | No test that another person-store or calendar exception propagates; `refused()` accepts closedThrough for any reason (as K41R-6); INV-K skips some roots | query :60–64; answer :29–32; INV-K :96, :105 | Add a propagation test; name the roots | **Fixed** (person-store propagation test; roots named); `refused()` and the calendar case: **named limits** |
| K42R-9 | LOW | Plan §12 stale; README §5 regression is nominally K-4a.3 content (harmless, K-4a.1 precedent); the INV-K fault worktree remains | plan :257–258 | Update §12; the Principal decides the worktree | **Fixed** (§12); worktree left for the Principal |

## Verified as correct (summary)
1. **Scope:** within §8 + D-542 + records; no Membership, provider, migration or config change; autowiring holds (`OrganisationCalendarQuery` concrete; `PersonRecordRepository` and `MembershipCoveragePort` bound).
2. **Query:** root check first; all three calendar refusals; only `PersonStoreUnavailable` caught; chunks at one τ; one call with `[]` for no refs; any refused chunk refuses; min boundary safe; half-open string comparison correct for zero-padded dates; raw intervals; positional order; only Organisation and Shared imports.
3. **Published types:** independent of the port; DTOs; the plan's eight refusal values, pinned; `members()` throws on refusal; only R exposed (D-101).
4. **INV-K:** rules (i)–(vii) as specified; detection correct; pinned sets true; non-vacuous (I1–I6).
5. **PostgreSQL test:** τ genuinely pinned; intervals consistent with C2 (Bea out on the 25th; Cy covered not in force; Di excluded; O-3 counts).
6. **Evidence:** root sums verify; paths redacted; all 12 faults caught as stated; committed runs name `ee096b456`; failing-name sets identical.
7. **Guide and records** match the code; disclosures honest.
