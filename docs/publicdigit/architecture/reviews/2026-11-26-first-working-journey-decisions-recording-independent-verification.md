# First working journey: decisions recording, independent verification (D-383 … D-386)

| | |
|---|---|
| **Date** | 2026-11-26 |
| **Subject** | Session A's recording of D-383 … D-386 in commit `81499b0d0`, and its report `2026-11-26-first-working-journey-decisions-recording-report.md` |
| **Reviewer** | Claude (Opus 5.5), read-only verification. **Same model family as Sessions A and C; this is not a human or external review** |
| **Kind** | Verification of a decision-recording round. It decides nothing and reopens nothing |

## 1. Verdict

**ACCEPTABLE WITH NON-BLOCKING FINDINGS.**

D-383 … D-386 faithfully record the Principal's acceptance (as quoted to the reviewer) and its scope. In-principle items are marked as such. The pilot risk acceptance and the I-6 go are explicitly not recorded. Numbering is contiguous, and no earlier decision text was rewritten. The findings concern the recording report's accuracy about its own diff and commit state, and one traceability gap (the Principal DDD Architect's review exists only in the conversation).

## 2. Verification summary

**Commands and sections used:**
- `git show --stat 81499b0d0`, `git show --name-only 81499b0d0`, `git show --numstat 81499b0d0 -- <register> <status> <briefs>`.
- `git show 81499b0d0 -- <register>`: 49 insertions and 1 deletion. The only deleted line is `**Next free: D-375.** …`, re-added as `**Next free: D-387.** …` at the end of §11.205.
- Register §11.203, §11.204, §11.205 (lines 2339–2387), and the cited decisions D-1a, D-12, D-148, D-149, D-160, D-161, D-167, D-175, D-177, D-193 (4), D-196, D-198, D-199, D-200 (4)/(5), D-219 (1), D-244 (4), D-345, D-346, D-355, D-361 (by `grep "^| D-nnn |"`).
- I-TDD-02 rev 12, for INV-CLM-2 (one-time redemption, `BootstrapSlot` marker).
- Session C's brief: `git log -- <brief>` shows only `df07af749`; `git status` shows it unmodified; not in `81499b0d0`.
- Session A's DM brief: `git show 81499b0d0 -- <brief>` shows one added header row, nothing else.
- `docs/publicdigit/DEVELOPMENT-STATUS.md`: `git show 81499b0d0 -- <file>` and `grep "Next free"`.
- `git status --short` against the commit's file list.

**Could not verify:**
- The Principal's acceptance and the Principal DDD Architect's review exist **only in the conversation**. They were checked only against the text quoted in the commission.
- Which document "I accept the recommendations written in the document" refers to. The recording reads it as the Principal DDD Architect's review (the more conservative reading, which withholds the pilot risk acceptance that Session C's brief recommended). That reading matches the commission's account, but the repository holds no record that settles it (F-1).

| Check | Result |
|---|---|
| **V-1 provenance** | **Pass.** D-383 and D-384 "as recommended"; D-385 and D-386 "IN PRINCIPLE" in the decision text and the provenance column. Session C's recommended I-6 pilot risk acceptance (its §8 item 3) is **not** recorded. The §11.205 source paragraph states "No implementation is authorised" and "The pilot risk acceptance of D-200 (4) is NOT recorded" |
| **V-2 D-383** | **Pass.** Own register at joining = joining, not D-160 migration. The guard against legacy PublicDigit data is stated and tied to D-160 and D-219 (1). "D-160 is unchanged (read by its stated purpose)". No exception to D-160 or D-219 (1) is made: D-219 (1) ("no legacy organisation can receive a registry entry in release 1") is consistent with the guard |
| **V-3 D-384** | **Pass.** Three events are kept distinct (admission D-149/D-355; attested recording D-148; migration, excluded by D-383). No re-admission. The acceptance condition is "not rows inserted", and standing must come from evidence (a term, or the D-346 statute basis). The fallback is lapsed (D-177 §3), with no newsletter (D-161). DM-2, DM-3, DM-5 and the D-346 basis design are left open. "Per organisation; no statute pattern is hard-coded". No statutory rule is invented. The citations match the register: D-345 (refused without a start date), D-346 (open-ended only with filed rules; otherwise lapsed, D-177 §3) |
| **V-4 D-385** | **Pass.** In principle only. "Identity binding only and confers no constitutional authority", with authority from D-148 and D-196. Invariants kept (INV-CLM-2). No Platform staff, contact or counterparty authority (D-1a, D-167, D-175, D-193). It is development and test, "when authorised". **Not decided:** the I-6 go (D-244 (4) still prohibits it, which matches the register text "bootstrap claims (I-6)" under "Still prohibited"); the D-200 (4) risk acceptance ("only if that risk is explicitly accepted for the organisation being set up"), which is stated as not recorded; B-T1 / B-T2; production (D-200 (5), PI-17b) |
| **V-5 D-386** | **Pass.** An office designated by a recorded resolution part (editor pattern, D-361). The first designation may name the founding registrar (INV-CLM-2 reasoning). "The bootstrap binding itself does not grant `manage-claims`". A non-circular authoritative basis is required (a competent body's resolution, recorded from evidence, challengeable, AuthorityCheck at each act, D-12). The exact chain is an implementation-plan contract item. No Governance act, part type or implementation is authorised |
| **V-6 register integrity** | **Pass.** D-375 … D-381 are in §11.203 and D-382 in §11.204 (the §11.203 heading correctly says D-375 … D-381). D-383 … D-386 are in §11.205. No gaps: D-374 is the last decision before the round. The only deletion is the moved "Next free" line. Next free D-387 in the register (line 2387) and in the status file (line 58) |
| **V-7 reconciliation** | **Pass.** Session A's brief annotation matches the register: DM-4 → D-383; DM-1 → D-384 option (a); **fallback (c) NOT adopted**; DM-10 = I-6 → D-385 in principle, no go, no pilot risk acceptance; DM-6 → D-386 in principle, bootstrap grants no `manage-claims`; still open: DM-2, DM-3, DM-5, DM-9, the D-346 basis design. Session C's brief is not modified, and the report correctly says it was not modified |
| **V-8 scope and hygiene** | **Pass, with findings F-2 to F-4.** The commit holds 12 files, all documentation: the register, the status file, Session A's DM brief, the recording report, and 8 PL-13 review/plan/report files (stated in the commit message). No code, test, backlog or `docs/plans` / `.claude/plans` file. None of the other sessions' uncommitted files (session logs, `tests/Architecture/MembershipDecisionCreationTest.php`, membership guides, PBDIGIT-355, brainstorming, `bootstrap/cache/services.php`, `test-presence.jsonl`, `readme-session-id.md`) is in the commit; all still show as uncommitted |

## 3. Findings

| ID | Severity | Where | Evidence | Why it matters | Recommended correction |
|---|---|---|---|---|---|
| F-1 | Minor | Register §11.205 "Source"; recording report "Authority" | The source is "the Principal DDD Architect's review (2026-11-26)", cited with **no file path**. The review exists only in the conversation. Its safeguards (for example "the import is not successful merely because rows are inserted"; "the pilot organisation is named before the I-6 risk is accepted") are the basis of D-384's acceptance condition and of the in-principle scope of D-385 and D-386. The human acceptance quote "I accept the recommendations written in the document" does not name the document. The **same quote** is also the provenance of D-375 … D-382 (§11.203, §11.204) | A future reader cannot verify from the repository why I-6 was accepted only in principle when Session C's brief recommended the pilot risk acceptance, nor which document the quote refers to | Save the Principal DDD Architect's review (or a faithful excerpt marked as such) under `docs/publicdigit/architecture/reviews/`, and cite its path in §11.205's source by a provenance annotation. Do not rewrite the decision text |
| F-2 | Minor | Recording report §2, row `DEVELOPMENT-STATUS.md` | It says "one line: next free number D-383 → D-387". The committed diff changes the line **D-369 → D-387** and also changes the HEAD, Commits and Uncommitted-changes rows (generator output, `development-status-sync.php`). §6 acknowledges the generator lines but not the D-369 starting value | The report misstates its own diff | Correct the row to "D-369 → D-387 (via the PL-13 recording and this one); other lines are generator output" |
| F-3 | Minor | Recording report §6 | "Nothing staged or committed" and "HEAD `df07af749`" describe the pre-commit state. The report was then committed in `81499b0d0` without an update | As committed, the report contradicts the commit that contains it. This is the "overstated cleanliness" pattern in reverse: a stale hygiene claim | Add a dated note: "committed in `81499b0d0` together with the PL-13 files listed in its commit message" |
| F-4 | Observation | Recording report §2 | The file table lists 4 files. The commit has 12: the 8 PL-13 files are not listed. §6 mentions only that the register and the status file carry PL-13 changes. The commit message does state "PL-13 v4/v4.1 plans and review/report trail" | Scope is traceable through the commit message, but not through the report alone | Optional: a one-line pointer in the report to the PL-13 recording report (`2026-11-26-pl-13-ep-01-p1-prerequisite-decisions-recording-report.md`) |
| F-5 | Observation | Register D-383, guard bullet 2 | "The guard is to be enforced in the import's contract, its tests and, where appropriate, an architecture guard." This enforcement direction is in neither Session C's brief nor the quoted Principal review (which says only that the route "must not become a legacy-migration route") | It is an elaboration, not a new decision of substance, and it authorises nothing. It does, however, slightly exceed the quoted acceptance | None required. If the Principal did not intend it, it could be marked by annotation as a recording elaboration |
| F-6 | Observation | Register D-386 provenance | "with the safeguard that the bootstrap must not be circular". The quoted safeguard is that **the first designation** needs a non-circular basis, and that the registrar is not assumed to hold `manage-claims` merely because of the bootstrap. The decision text states both correctly; only the provenance summary is loosely worded | Cosmetic | None required |

**No Blocking or Material findings.**

## 4. Decision integrity statement

D-383 … D-386 are faithful to the Principal's acceptance as quoted: DM-4 and DM-1 as recommended, with the legacy-migration guard and the evidence-based standing condition; I-6 and DM-6 in principle, with their safeguards. Nothing recommended only is presented as decided. In particular, the D-200 (4) pilot risk acceptance and the I-6 go are explicitly withheld, and no pilot organisation is named or implied. DM-1 fallback (c) is not adopted. The D-346 basis design, DM-2, DM-3 and DM-5 remain open. Numbering D-375 … D-386 is contiguous, with the next free D-387 in both the register and the status file. No earlier decision text was rewritten. All cited decisions exist, and their cited content matches the register. Traceability is complete except for F-1.

## 5. Scope integrity statement

Commit `81499b0d0` contains only documentation: the decision register, the status snapshot, one annotation row in Session A's DM brief, the recording report, and the separately authorised PL-13 trail. There is no code, test, backlog-status or plan change. Session C's brief is untouched. Other sessions' uncommitted work was not swept into the commit. The report's file list and hygiene section are incomplete or stale (F-2 to F-4), but they do not hide any out-of-scope change.

## 6. Required corrections

None is blocking. Recommended, by annotation only, without rewriting decision text:
1. **F-1:** persist the Principal DDD Architect's review in the repository and cite it from §11.205.
2. **F-2, F-3:** correct the recording report's status-file row and its §6 commit state.

---
*Reviewer: a same-model-family AI reviewer (Claude Opus 5.5). This is not a human or external independent review.*
