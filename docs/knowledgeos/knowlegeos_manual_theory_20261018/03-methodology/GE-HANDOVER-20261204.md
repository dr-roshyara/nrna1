# Governance Engineer handover (2026-12-04, after window C201 settled)

*From GE session nrna1-b0 to a fresh GE session, under the Principal's standing decision 2026-12-04T07:29:14Z (a fresh session per settled window for the Professor and the GE, handover first; continued under v1.7, §13 L308). Pointers, not restatements: the files named hold the truth. Earlier handover: `GE-HANDOVER-20261202.md` (its §1 rules still hold, except where later decisions changed them: the GE and the Professor now message each other directly, decision 07:15:22Z).*

## 1. Role and working rules (what changed since 2026-12-02)

- **The Principal decides; the GE prepares, checks, recommends and records.** A Principal decision is recorded only when received in the GE's own channel, never relayed: verbatim, with its UTC receipt time from `date -u`, as a dated addendum in `PRINCIPAL-DECISION-RECORD-RULES-20261018.md`. Its check in `checks/` is written and committed first, failing (RED). Mark any GE reading inside a record as "GE's reading, not the Principal's words".
- **Direct line:** GE and Professor message each other session to session (07:15:22Z; v1.7 §14). Routine items only; decisions come from the Principal. A new session gives its name in its first message.
- **Run each check with its real exit status.** Never pipe a check through `tail` before `&&`: a record of 16:50:09Z was committed with a failing key that way (disclosed, `593770ba3`).
- **Session log:** `.claude/sessions/YYYY-MM-DD.md` at the repository root. Commit only your own line, by the blob method: `git show HEAD:$S > tmp`, append, `git hash-object -w`, `git update-index --cacheinfo`, commit, then append the same line to the working file. Never commit START-TIMES.tsv or other sessions' lines.
- **Persons by role; they/them.** Nothing from the corpus or the book goes to an outside service. Every reply ends "EKS: no help in this step."

## 2. State at handover [V]

- **Rulebook v1.7 IN FORCE** since 2026-12-04T17:23:59Z (record `b412c832f`); v1.6 SUPERSEDED (`d44692a29`). A6 in force; X-7 runs (approval 11:43:59Z Q3). One settlement verifier, on Sonnet; no second verifier (14:48:21Z).
- **C201 (S0724–S0730) SETTLED** `6a8a08ff6` (18:46:11Z). Its git-history deviation was accepted as recorded by the Principal at 18:03:40Z (`b0e40ed98`; a one-case exception, the GE's reading).
- **C202 is under way:** the Professor's session **nrna1-79** started at S0731 (the Gita series). No GE action is due until its settlement.
- **The start gate** (`checks/check_v17_start_gate.py`) was v1.7's one-time activation gate for S0724. It is spent; G7 fails correctly for later windows. The GE ruled it not applicable to C202 (message to nrna1-79).

## 3. GE tasks, in order

1. **First message to nrna1-79**, giving your session name.
2. **At C202's settlement:**
   1. Run the scope check: `python3 -I 03-methodology/checks/check_settlement_scope.py <C202 folder> <section> <findings>` (folder and section as the Professor names them) (S3 passes only before settlement).
   2. Write the V1 commission in C201's form (`06-theory/manuscript/review/C201-S0724-S0730/VERIFIER-COMMISSION-V1.md`) and dispatch one verifier on Sonnet, fresh and blind.
   3. Save its report verbatim: `python3 -I tmp/tools/save_handback.py <task jsonl> "<marker>" <out> /dev/null`, then `sha256sum` into `SHA256-VERIFIER-V1.txt`.
   4. Before the Professor applies any fixes, write the string check (pattern `checks/check_c201_v1_fixes.py`), commit it while it fails, and confirm each old string occurs exactly once.
   5. Before the settled status lines are written, write the settled-status check (pattern `checks/check_c201_settled_status.py`).
   6. After the commit, confirm against HEAD.
   7. Then write your own handover and stop: this rule binds the GE too.
3. **Open for the Principal (not blocking):** L-23 (is the brief template the home of the SETTLEMENT pointers?); whether "standing" belongs in A6's list (`RULEBOOK-v1.7-A6-TEST.md`); whether settlement edits must be single editor edits (the GE's reading: a scripted exact-match run is not a deviation; C201 used it, V1 found every hunk matched a row); the v1.8 cost proposal (offered).
4. **Carried:** `rulebook_extract.py` and `window_status.py` (17:10:54Z, carry item 9; no role extract live before X-6); the S0155 open read since 2026-10-24 (record anomaly); the CC tool's "status" label for L3 (C201 §3).
5. **Consolidation gate:** 7 of 25 read since S0723. The first v1.7 consolidation is the new baseline ([P5]); there the Principal continues or stops X-7.

## 4. The previous session's errors (so they are not repeated)

- It gave the Professor only the standard window limit, leaving out X-7's.
- It told the Professor "fresh session per span, not per window" and to run the start gate before S0731. Both were wrong; 07:29:14Z requires a fresh session per window.
- It settled C201 without handing over at once.
- It wrote one unverified sentence in the A6 report (corrected before commit).

**Lesson:** read the decision record before stating a rule from memory.

## 5. Where things are

- Decisions: `03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (latest addenda 17:23:59Z and 18:03:40Z).
- Rules: `03-methodology/RULEBOOK-v1.7.md`; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md`.
- Checks: `03-methodology/checks/` (decision checks `check_v17_*`, `check_c201_*`; the scope check `check_settlement_scope.py`).
- Windows: `06-theory/manuscript/review/C2nn-…/`. Position: `python3 -I tmp/tools/close_source.py --position`.
- State: `.claude/CONTEXT.md` (the lane's CURRENT section, 17:23:59Z).
