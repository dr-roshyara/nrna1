# RV-20261214-13: narrow re-review of the records process (protocol Rev 10, PBDIGIT-455 plan Rev 4.4, PBDIGIT-456 plan Rev 1.7)

**To:** the Principal and PDGE, at the same time (D-612 (1))
**Reviewer:** PD-Reviewer (AST-023). I am a new pd-reviewer subagent, started by the `/role-pd-reviewer` skill session (AST-022).
**Date:** 2026-12-14
**Delivery:** I cannot send this report myself. The skill session relays it, and PDGE files it byte-exact after a fingerprint check. PDGE must not alter, filter or reinterpret it (commission §2).

**Verdicts in brief.** Each verdict is an opinion. None adopts the protocol, approves the baseline, accepts a plan or a risk, or authorises a build.
- **S1, protocol Rev 10: ACCEPT WITH FINDINGS**
- **S2, PBDIGIT-455 plan Rev 4.4: ACCEPT WITH FINDINGS**
- **S3, PBDIGIT-456 plan Rev 1.7: ACCEPT WITH FINDINGS.** Correct R13-03, R13-04 and R13-05 before any Build Authorisation.

**No BLOCKER, CRITICAL or MAJOR finding.** There are five MODERATE findings:
- **R13-01 (S1).** S1's mapping rule contradicts its own in-flight rule. As written, PBDIGIT-455 and PBDIGIT-456 would be `unmapped`, and every later effect on them would be refused. That narrows D-623 (1). S2 does not have this defect.
- **R13-02 (S2, with ambiguous wording in S1).** S2 checks the baseline "at its source commit", but the baseline file is filed only after the act. As specified, the check can never pass, or the act can never name the commit.
- **R13-03 (S3).** If step 3 fails, the restart instruction ("discard the new-path copy, restart at step 1") throws away observation lines written after step 2.
- **R13-04 (S3).** The move window is protected by a request to other sessions plus checks that only partly fail closed. A mechanical guard is available and cheap.
- **R13-05 (I4, S3 §15).** The expected-failures runner ignores exit codes and stderr. A check with no expected failures that crashes is reported `OK`. So "a known failure can never hide a new one" is over-claimed.

---

## 1 · Checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`: AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify`, with `entry_approved: 2026-12-13`.
- Role Activation Act: `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`, issued by the Principal for Stage 1. Its §3 update records the RB-17 condition as satisfied.
- Neither record holds a hash of `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID. I used it unchanged.**
- **The commission:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-13-records-rereview-commission.md`. It contains:
  - the Principal's approval block (lines 5–15), which matches D-629 (register §11.399, line 3900);
  - full SHA-256 values for S1–S3, I1, I2 and I4 (I3 is pinned by commit only);
  - the scope (§1, items 1–4);
  - questions 1–6;
  - the required sampling clause (§2);
  - the rules (§6) and the output structure (§7).
- **Conflict, recorded.** PDGE drafted the commission, wrote S1 and recorded D-623 … D-630. I treated every PDGE text as non-independent. I continued because the Principal's approval is recorded.
- **Authors.** S2 and S3: Session A, as PD-Implementation-Engineer. I authored none of the subjects.

**How I handled the brief against the commission (precedence: the commission).**
- Everything the brief asks for falls within the commission's questions 1–6, its §2 and its §7.
- **The line marked "[AMENDED by PDGE]"** narrows the original instruction ("assess separation between domain policy, application orchestration and infrastructure"). It narrows it to architecture concerns bearing on questions 1–6. That matches the commission's §1 ("checks only"), so I followed it.
  - I did read for boundary concerns. I found none that bears on questions 1–6:
    - S2 keeps the replay pure behind a port (AC-19c, §7, row 12c);
    - S3 changes only infrastructure (a hook body, an observer, a reader).
  - The amendment itself is a governance matter (R13-11 and Referral 6).
- **The brief asks me to "verify the fingerprints".** I have no shell. Every hash below is source-declared (see the sources).
- **I widened nothing.** D-625, D-626 and D-628 appear only in the required sampling.

**Commission against its approved draft, and the filing commit `7a17aadf7`.**
- **The commission states:**
  - draft SHA-256 `a279b8de…d851`;
  - only the status line and the approval block were filled at filing;
  - it was issued at HEAD `81fd56643`;
  - the baseline was re-verified there.
- **D-629's recorded question** quotes the same draft fingerprint. **NOT VERIFIABLE:** that the filed text equals the approved draft, because the draft is not available as a separate object and I cannot diff.
- **Consistent, but not proven by me:**
  - every pinned subject commit (`fce976f9c`, `2197f40c9`, `81fd56643`) is at or before the stated issue HEAD;
  - the recent-commit list shows `7a17aadf7` immediately after `81fd56643`. I cannot verify parentage.

**I2, the register: pinned version against the working tree.**
- I read both copies:
  - the pinned copy at `.../scratchpad/rv13/register-pinned-c3cacfa7.md`, hash-verified by the skill session (source-declared to me);
  - the working-tree copy.
- **What I found:**
  - §11.393 D-623 … §11.398 D-628 sit at the same lines, **3827–3893, in both copies**, and read the same.
  - The pinned copy ends with "Next free: D-629." at line 3895.
  - In the working tree, lines 3895–3909 hold §11.399 D-629 (7 lines), §11.400 D-630 (7 lines) and "Next free: D-631." That is 15 lines added and 1 removed, matching the declared +15/−1.
- **My judgement:** the pinned baseline is unchanged, and D-629 and D-630 are outside it. I sample them and mark them as such.
- **Limit:** I compared by reading, not byte for byte.

**I3, `7823b93ac`.** The facts as declared: 58 lines before, 2,870 after, +2,812/−0, and the subject "…no story applies: housekeeping". S3 F-4 (line 37) uses the same numbers. **NOT VERIFIABLE by me** (no git).

**Independence declaration (D-612 (2)).**
- **Fresh agent, with no author context.** *Self-reported; I cannot verify it.*
- **Read-only.** My only tools are Read, Grep and Glob. *A fact.* I wrote, changed and ran nothing.
- **My own earlier part: none.** I took no part in RV-20261214-07 (either run), RV-10 or RV-12. I read the RV-12 report only as input I1.
- **The skill session's part, as relayed to me:**
  - through other fresh agents, it ran RV-20261214-01, -02, -03, -05, -06, -07 (two runs), -08, -09, -10, -11 and -12, and relayed every report verbatim;
  - it did not run RV-04 and wrote no subject;
  - a first launch of this review was stopped after one sentence, before any finding. I hold none of its context.
- **Independence is not proven by this report.**

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | How I read it |
|---|---|---|---|
| C | the commission | `7a17aadf7`, `2f00b6f5…05be3` | in full |
| S1 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev10.md` | `fce976f9c`, `91333c95…860f` | in full (537 lines). Rev 9 was not re-read; the Rev 9 → Rev 10 diff is NOT VERIFIABLE |
| S2 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.4 | `2197f40c9`, `440a5759…dcc0` | in full (933 lines) |
| S3 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 1.7 | `81fd56643`, `7b0ee45c…bc4e` | in full (281 lines) |
| I1 | `docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-report.md` | `8a4287947`, `45d23e0f…565c` | in full |
| I2 | the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `157533b05`, `c3cacfa7…1604` (the working tree, `583974eb…71dd`, is declared different) | pinned copy lines 3825–3895; working tree lines 3790–3909; D-618 at line 3757 |
| I3 | commit `7823b93ac` | — | facts as declared (§1) |
| I4 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/` | `81fd56643`; `SHA256SUMS` `9bb31b9c…7f12` | all six files in full |

**Read beyond the list, to test claims:**
- `docs/publicdigit/backlog/PBDIGIT-456-…md` in full;
- `PBDIGIT-455-…md` by search (R12-12);
- the register searched for lines beginning `Effect: ` or `Provenance: `: **0 matches**;
- `docs/publicdigit/records/**`: **no files**;
- `.claude/CONTEXT*.md` and `MEMORY.md`, searched for the interim rule.

---

## 3 · The closure table (R12-01 … R12-15)

The commission's map of where each finding sits is correct. I have nothing to change in it.

| Finding | S1 | S2 | S3 / other | Evidence |
|---|---|---|---|---|
| **R12-01** | **CLOSED** | **CLOSED** | — | **S1:** line 369, "through effects and start records", T-6 → T-7 → T-8 → T-9, and the refusal without T-6. **S2:** §6.6 (f), (g) and (f′) (lines 341–344); row 11d; AC-27. The table is not widened. *Note: S1's sentence omits T-2u for the `unmapped` case, which S2 (g) includes (§5 item 4).* |
| **R12-02** | **PARTIALLY CLOSED** | **CLOSED** | — | **S1:** line 365 (needs attention, `[baseline-unmapped-story]`, never counted as done) and line 366 (Principal-stated with cited evidence). But lines 361 and 367 now conflict (**R13-01**). **S2:** lines 334–338; row 11d (j); AC-27; PF-41. *Pre-baseline residual: R13-08.* |
| **R12-03** | **PARTIALLY CLOSED** | **CLOSED** | — | **S1:** line 352 states D-623 (1) correctly. But line 367 makes an unqualified line `unmapped` "unless Principal-stated", which would put in-flight stories in `unmapped` (**R13-01**). **S2:** line 313; line 321 ("for a story not in flight, the state comes from the mapping rules"); row 11d (i); AC-27; PF-41 |
| **R12-04** | **CLOSED** | **CLOSED** | — | **S1:** T-10 (line 290), `git cat-file -t` must print `blob`; the over-claim about Rev 4.3 is corrected (line 50). **S2:** line 225; row 11i (unconditional); AC-30; PF-40 |
| **R12-05** | **CLOSED** | — | — | S1 line 305 and the G-18 row (line 394): withdrawn. *Withdrawn text is left inline with a notice; editorial only.* |
| **R12-06** | **CLOSED** | — | — | G-4 row (line 388), "such rows are not reported" |
| **R12-07** | **CLOSED** | — | — | §1e, line 134: "no decision recorded before the baseline act is replayed, whatever its form" |
| **R12-08** | **CLOSED** | **CLOSED** | — | **S1:** §1c W-6 (line 159); §6 (line 458) lists `Guide:`. **S2:** line 227; Q-455-16 (line 769) |
| **R12-09** | **CLOSED** | **CLOSED** | — | S1 T-11p (line 292) and S2 lines 229–233 now match. *The claim they share, that `build accepted` equals "held at G-18", rests on a G-18 trigger only S2 states (**R13-06**).* |
| **R12-10** | — | **CLOSED** for the items named; **staleness has come back** | S3: **CLOSED** for the items named; **staleness has come back** | **Named items corrected:** S2 header line 6, §14, §16, §18 item 1, "PBDIGIT-456 (Rev 1.3)"; S3 review-depth line 14 and traceability line 187. **New staleness:** R13-07 |
| **R12-11** | — | — | S3: **CLOSED** | Step 4 (line 70): `git rm -f`, only after the step 3 byte check and the step 4 SHA-256 re-check, with the reason for `-f`; §6 line 157; §8 line 175 |
| **R12-12** | — | — | stories: **CLOSED** for the three items | **I3** line 19 supersedes line 18's form. **I4** line 7 corrects the tense and the plan revision; line 34 annotates "steward". *Line 34 is made stale by D-627 (2) (R13-07; Referral 4)* |
| **R12-13** | — | — | register: **CLOSED** | D-623 (3) (line 3836); D-624 (1)–(3) (lines 3846–3848); line 3851 |
| **R12-14** | — | — | S3: **SUPERSEDED by D-627 (2)** | D-627 (2) (line 3881) removes the sample step, which was R12-14's premise. S3 §3 step 0 (line 66), §7 (line 164) and §15 (line 252) |
| **R12-15** | **CLOSED** (the rule) | **PARTIALLY CLOSED** | — | **S1:** line 368. **S2:** line 312 records both values, but its check conflicts with the filing order (**R13-02**) |

---

## 4 · New findings, by severity (all NEW FINDING)

### MODERATE

**R13-01 · S1 §3.4e, lines 361, 367 against line 352: the mapping rule contradicts the in-flight rule (D-623 (1) narrowed in S1)**
- **What each line says:**
  - Line 352 (D-623 (1)): a story is in flight when a cited row authorised it.
  - Line 361, the Revision 6/7 rule, still live: an unqualified line "takes its stage from the in-flight items".
  - Line 367 says it "replaces" line 361: an unqualified line is `unmapped` "unless its stage is Principal-stated".
  - Lines 363 and 372: an `unmapped` story accepts only T-2u.
- **Consequence.** PBDIGIT-456 (`PROPOSED · …`) and PBDIGIT-455 (`AUTHORISED · planning only …`) are in flight. Yet each would sit in `unmapped`, and its next real effect (for example a T-7 plan acceptance) would be refused `[baseline-unmapped]` until a T-2u re-authorisation. That defeats D-623 (1)'s effect: "PBDIGIT-456 is included", carrying "the state those rows give".
- **S2 has it right** (lines 313 and 321): in-flight stories take their state from the cited rows, and the mapping applies only to stories not in flight.
- **Required outcome:**
  - S1 states S2's rule;
  - line 361 is marked as history;
  - S1 says whether the act's approval of cited in-flight items counts as "Principal-stated".
- **When:** before adoption. **Author:** PDGE.

**R13-02 · S2 §6.6, line 312 (and S1 line 368): the baseline integrity check cannot be satisfied in the stated filing order**
- **What D-623 (4) asked for:** the snapshot names "the exact repository version it was taken from" and a fingerprint of the approved content.
- **What S2 specifies:**
  - every run checks "the commit exists **and the committed file at that commit hashes to the recorded value**";
  - but the file is filed "once the act exists" (line 310; S1 T-0, "PDGE files it after the act").
- **Why that fails:**
  - If "source commit" means the commit the draft was taken from, the file is not present at that commit, so the check always fails. The run then fails closed as `[no-baseline]` forever.
  - If it means the filing commit, the act cannot name it, because the act comes first.
- **S1 is silent** on how "both are checked".
- **Fixture 11d (k) does not catch this.** It tests only a one-byte edit and a missing commit.
- **Required outcome:**
  - define the source commit as the commit the draft was taken from;
  - check that it exists;
  - check the filed file's bytes against the recorded content SHA-256;
  - add a fixture for the real filing order (act, then file).
- **When:** before the 455-2 Build Authorisation. **Authors:** Session A (S2); PDGE (S1 wording).

**R13-03 · S3 §3 step 3, line 69: the restart path loses lines (against S3 §1, "No local observation data may be lost")**
- **The sequence:**
  - After step 2, the working-tree observer writes only to the new path.
  - If step 3 fails, for example (i) because a commit between steps 1 and 2 appended to the old path, the plan says "**discard the new-path copy, restart at step 1**".
  - Step 1 then `cp`s the old path over the new path.
- **The loss:** any line that a commit wrote to the new path after step 2 exists nowhere else, and is lost.
- **Not caught:** T13 (i) and (ii) test the two cases separately (line 126). No fixture combines them, and PF-8 does not cover this either.
- **Required outcome:**
  - a restart that keeps every new-path line after the prefix, for example: rebuild the new path as the old file followed by the post-step-2 lines, or revert step 2 first;
  - a fixture combining T13 (i) and (ii).
- **When:** before the Build Authorisation. **Author:** Session A.

**R13-04 · S3 §3 steps 1–4, §8 item 3, §16 (lines 67–70, 177, 278): the move window is not mechanically protected (question 4)**
- **What does hold:**
  - step 3 (i) and step 4's SHA-256 re-check fail closed for appends;
  - after step 2 the observer no longer writes the old path, so the `git rm -f` is safe once the byte check passes.
- **Gaps:**
  - **(a) A check-then-commit window.** Step 4 checks the staged set and then commits. Another session can stage files in between. The post-commit check only detects that afterwards, and no recovery is defined.
  - **(b) Another session's `git commit -a` or `git add -A` between steps 2 and 4.**
    - It can commit C2's observer, reader and `.gitignore` changes (code that needs the Principal's approval under D-617 (3)) inside its own commit.
    - The staged-set check sees nothing, because the files are already committed.
    - It can also commit the post-`7823b93ac` log lines, which S3 says "never enter history". The SHA-256 check cannot see that either.
  - **(c) The ignore comes too late.** Step 1 creates `local/test-presence.jsonl` before step 2 ignores it. A broad `git add` in that window would track the path. That removes the "never tracked" property on which F-10 (C) rests, irreversibly once committed.
- **The commit hold is a coordination request.** It is adequate as coordination, but it is not a control.
- **Mechanical options** (for the author to choose; I prescribe none):
  - commit C2 with `git commit --only -- <allowlist paths>`, or with a private `GIT_INDEX_FILE`, so that other sessions' staged files cannot enter C2;
  - add the ignore before the copy;
  - define a recovery for a post-commit mismatch.
- **When:** before the Build Authorisation. **Author:** Session A.

**R13-05 · I4 `run-plan-checks.py`, lines 19–24 (and S3 §15, line 256): a crashing check can pass**
- **How the runner works:** it keeps only stdout lines. It ignores the check's exit code and stderr, and it does not require the check's closing "`N failing`" line.
- **What follows:**
  - **For `rev17_check.py` (expected `[]`):** an exception (a wrong root, a missing section) prints nothing to stdout, so `got = []` and the runner prints **`OK`**.
  - **For the two checks with pinned failures:** a crash shows as "unexpected pass". It is detected, but misreported.
  - **The runner does not verify `SHA256SUMS`,** so an edited or weakened check file runs without notice unless someone runs `sha256sum -c` separately.
- **Hence** S3's "a known failure can never hide a new one" is over-claimed.
- **What is sound:**
  - the comparison by name, in both directions (a new failure or a vanished one fails the run);
  - the cause of both pinned failures (question 4).
- **Required outcome:** treat any of these as FAIL:
  - a missing "`N failing`" line, or a count different from the number of lines collected;
  - an exit code other than 0 or 1, or anything on stderr.

  Optionally, verify `SHA256SUMS` first.
- **When:** before the plan is accepted. **Author:** Session A.

### MINOR

- **R13-06 (S1 G-18 row and T-11p, line 292, against S2 line 306).**
  - **The trigger differs:** S1's G-18 is "a merge … that is undetectable"; S2's `[merge-undetectable]` fires whenever "no merge satisfying 1–4" exists, including when no merge has happened yet.
  - **The shared claim depends on it:** the equivalence "`build accepted` = held at G-18" (S1 line 292; S2 line 230) holds only under S2's broader trigger.
  - **Consequences:**
    - every newly accepted slice shows a G-18 stop before any merge is attempted (noise);
    - T-11p can be applied to a slice that was never merged. It stays Principal-only and is disclosed as unchecked.
  - **Required outcome:** align the trigger and say so.
- **R13-07 (staleness: S2, S3, S1 header, I4 story).**
  - **S2:**
    - line 12: "AC-11 … AC-24", but the criteria run to AC-30;
    - lines 13 and 752: PBDIGIT-456 "plan `aa1a7d7e8`";
    - line 7 and §14 line 689: "RV-20261214-07, revised";
    - §18 item 3: asks the Principal to rule Q-455-15 … Q-455-18, but 15 and 18 are ruled (§17);
    - the traceability decisions (line 782) omit D-621, D-623 and D-624;
    - "Protocol" is listed twice (lines 784 and 788);
    - lines 6 and 750: "Rev 10 to come".
  - **S3:**
    - F-9 (line 42) still says the Principal-confirmed sample "precedes the commit-once (D-618 (4))" and gives "2,806 lines";
    - §4's guide decisions (line 93) cite D-618 (4), not D-627 (2), and say "exists", not "is a blob";
    - §8 item 1 (line 171): "PDGE records Rev 1.6";
    - the traceability cites protocol Rev 9.
  - **S1:**
    - line 7 is aligned with S3 Rev 1.5 and never mentions D-627 (2);
    - §6 line 454 still lists "the 456 sample" as settled. That is history, not an operative step, so there is no conflict in substance.
  - **I4 story:** line 34's note ("the sample … confirmed by the Principal, recorded in a register row") and line 5 are now wrong for this story.
- **R13-08 (S2 §6.6 line 340; §13.3 lines 652–654).**
  - Before the baseline act, `TODO.md` and the `AUTO-*` blocks come from the classifier, which counts `DONE (design)` as done. So a qualified DONE is still counted as done in that period, though marked "pre-baseline (hand-kept)".
  - D-623 (2)'s "never counted as done" is worded for `unmapped` baseline stories.
  - **Referral:** does its intent cover the pre-baseline views? At least disclose it.
- **R13-09 (S3 evidence).**
  - **Not committed:** the §16 measurement (6 writers, 7,200 lines, `strace`) and the `git rm` refusal check (line 70) are not committed evidence, and cannot be reproduced from the repository.
  - **Within evidence:** the §16 claim stays within its evidence: local Linux, tmpfs and btrfs; NFS and Windows excluded; a partial line possible.
  - **Not covered:** macOS and other local filesystems are not mentioned.
  - **Unexplained figures:** F-4's "7 lines after 29 commits" and F-5's "other worktrees hold none" are not explained. If commits were made in other worktrees, their copies would have grown.
  - **No interleaving fixture:** I find that defensible, because such a fixture would be non-deterministic. The measurement should be filed with the build evidence.
- **R13-10 (register effect wording; §6).** Effects that go beyond the Principal's words:
  - **D-627 (1):** the Principal authorised PDGE to make a future change. The effect records instead that Session A had already made it, on a direct instruction that is not recorded with provenance;
  - **D-624 (4):** the last sentence cites an instruction with no location;
  - **D-626 (1):** "The hold is lifted";
  - **D-628 (1):** "the docblock count corrected";
  - **D-630:** "with one disclosed scope amendment".
- **R13-11 (governance; D-630 and the brief).**
  - PDGE, the author of S1 and of the effect wordings under review, amended the reviewer's brief before it reached the Principal.
  - It was disclosed and marked, and the Principal passed it on as marked.
  - D-630's words ("send message to pd-reviewer to start the review") do not authorise an amendment.
  - The amended line matches the commission, so the outcome of this review is unaffected.
- **R13-12 (S3 §3 line 60; §16 line 280).**
  - The interim rule ("stage explicit paths; never commit the log") is stated only in the 456 plan.
  - `.claude/CONTEXT-publicdigit.md:44` notes that the log is modified by every commit, but not the rule.
  - I found it nowhere that other lanes read (`.claude/CONTEXT.md`, `MEMORY.md`, `CLAUDE.md`).
  - So it is not "stated where every session will find it".

---

## 5 · Answers to questions 1–6

**Q1 · Closure.** See §3.
- **CLOSED:** R12-04 … R12-09, R12-11, R12-12 and R12-13; R12-01 in both S1 and S2; R12-02, R12-03 and R12-10 in S2; R12-15 in S1.
- **PARTIALLY CLOSED:**
  - R12-02 and R12-03 in S1 (R13-01);
  - R12-15 in S2 (R13-02);
  - R12-10's staleness has come back in S2 and S3 (R13-07), although the named items are closed.
- **SUPERSEDED:** R12-14, by D-627 (2).
- **OPEN:** none.

**Q2 · Rulings applied faithfully.**

| Ruling | S1 | S2 | S3 | Narrowed or widened? |
|---|---|---|---|---|
| D-623 (1) | line 352 | lines 313, 321; 11d (i) | — (I4 line 7) | **S2 faithful. S1 narrowed in practice** by line 367 (R13-01). "No later recorded effect ended it" is PDGE's addition; it is a reasonable reading of "under way" |
| D-623 (2) | lines 365–366 | lines 334–339; 11d (j) | — | Faithful. Pre-baseline residual: R13-08 |
| D-623 (3) | T-10 | line 225; AC-30 | line 93 ("PD-Reviewer and the Principal judge it") | Faithful, every slice at every depth |
| D-623 (4) | line 368 | line 312 | — | Faithful in what is recorded. "Checked every run, fail closed" is a design addition that narrows, so it is acceptable. **The check as specified is defective** (R13-02) |
| D-624 (1)–(3) | §1f row | §1 table | — | Faithful. D-620 (2)'s sentence is withdrawn by a new row; no edit is visible |
| D-624 (4) | §1f row | — | — | Faithful. The R12-12 notes were made at the Principal's cited instruction (provenance: R13-10) |
| D-627 (2) | **not reflected** (line 7 is aligned with S3 Rev 1.5) | line 932 (no change; correct) | lines 3, 58, 66, 164; §15 | **S3 faithful, neither narrowed nor widened** (Q3) |

**Q3 · D-627 (2) in S3.**
- **Commit-once and confirmation: yes, and no wider.**
  - S3 treats `7823b93ac` as the commit-once, with "commit it" as the confirmation "for that commit" only (line 58; §7, line 164: "no longer applies to this slice").
  - It does not stretch the confirmation to the move, the ignore or the hook. They stay subject to review and authorisation (lines 3 and 178).
  - It re-ran the machine check on the committed content (line 58: 2,870 lines, clean). That is source-declared.
- **D-618 (4) elsewhere.** D-618 (4) is specific to PBDIGIT-456 (register line 3757: "In PBDIGIT-456 …"). It applies to no other work, so nothing else is affected.
  - S1 does not describe a sample-and-confirm step as current procedure. §6 line 454 is history, so there is no operative conflict. S1 should still cite D-627 (2) (R13-07).
  - *Traceability observation:* `7823b93ac`'s subject says "no story applies". It is now counted as a PBDIGIT-456 step through D-627 (2). The register row carries the link; that is acceptable, and no commit should be rewritten.
- **The RV-12 R12-14 check.** Its disposition is explicit (§15, line 252), and its cause is correct:
  - `rv12_check.py` line 38 needs "register row" and "SHA-256" in the step-0 row;
  - the Rev 1.7 step-0 row (line 66) has neither;
  - the assertion is pinned, not edited, and the replacement assertion is named (`d627_check.py` line 9).
- **No assertion weakened,** on what I could read. That the committed copies equal the originals apart from `__REPO__` is **NOT VERIFIABLE** (the originals are not available to me).
- **Whether a known failure can hide a new one:** no, by name, except through a crash (R13-05).

**Q4 · The interim state in S3.**
- **The interim rule** is adequate in content. Its placement is not (R13-12).
- **Concurrent writes.**
  - Parallel worktrees write separate files (correct, line 269).
  - In the same worktree, appends are one `write()` with `FILE_APPEND`, measured as not torn on local Linux. The claim stays within that evidence, which is not committed (R13-09).
  - The reader tolerates a partial line (lines 55–58 of the reader, as cited; I did not read it).
- **The move.**
  - The SHA-256 re-check and the byte check correctly guard `git rm -f`: after step 2 no hook appends to the old path, and a missed line is caught by T13 (i), T11, PF-8 and PF-7.
  - **But** the restart path loses data (R13-03), and the commit hold is coordination only (R13-04).
  - **I recommend a mechanical guard.**
- **The expected-failures runner** is sound in its by-name, two-way comparison. Both pinned failures are correctly caused:
  - R12-14, as above;
  - `d627_check.py` line 7 needs `**Rev 1.6**` in line 3, and Rev 1.7's line 3 carries `**Rev 1.7**` only.

  Its other 12 assertions (lines 9–21) are the ones claimed. The runner is not crash-safe (R13-05).

**Q5 · Remaining differences between S1, S2 and S3.**
1. **The baseline state of an in-flight story:** S1's line 367 against S2's line 321 (R13-01).
2. **A `to be stated` field:** S1 says "left empty and listed" (line 359); S2 makes the story `unmapped` (line 320). This was still open from RV-12.
3. **Baseline integrity:** S1 does not say how it is checked; S2's check is defective (R13-02).
4. **The G-18 trigger behind the T-11p equivalence** (R13-06).
5. **The closure fixture for an `unmapped` story:** S1 omits T-2u (line 369); S2 (g) includes it.
6. **The `Guide:` contract:** S1 and S2 are identical (a blob at the `Accepted:` commit; every slice, every depth; T-10 only). S3 line 93 says "exists" (R13-07).
7. **The sampling text:** S1 §3.4d line 346 and S2 §5.2 line 177 are word for word identical (S2 adds "the script itself samples nothing").
8. **Cross-references:** S1 cites S3 Rev 1.5 and no D-627; S3 cites protocol Rev 9; S2 says "Rev 10 to come".
9. **Grammar, other transitions (T-2u, T-8r) and the other stop conditions (G-4, G-14 … G-17):** no differences found.

**Q6 · What each of the four separate acts would still need.**
- **The protocol's adoption (S1):**
  - correct R13-01, the S1 wording of R13-02, and R13-06;
  - the Principal's governance act;
  - the grammar Q-455-16 (`Accepted:`, `Merge:`, `Supersedes:`, `Guide:`), which is PDGE's proposal;
  - still open: Q-455-17, Q-455-13, Q-455-1a, the harness maintainer (Z-3), and RB-26's provenance limit.
  - The baseline act remains a separate act.
- **Plan acceptance:**
  - **S2:** the Principal's approval; confirmation of AC-11 … AC-30 (D-581); rulings on Q-455-9, -11, -12, -13, -16 and -17; R13-02 corrected; R13-07 cleaned up.
  - **S3:** a revision correcting R13-03, R13-04 and R13-05; how deep its re-check goes is the Principal's call.
- **Risk acceptance:**
  - **S2:** explicit, because the overall tier is R3, with a separate acceptance for 455-7.
  - **S3:** R1. It should state whether these are accepted, and by whom:
    - the interim state (every commit modifies the tracked log);
    - the NFS and Windows limits;
    - an unenforced hold;
    - a commit made without a human sample, which D-627 (2) covers.
- **Build Authorisation, 455-1:**
  - a D-579 Build Authorisation;
  - the Principal's explicit approval of the `development-status-sync.sh` and `lib/publicdigit-backlog.php` changes (D-613 (1), D-617 (3));
  - Q-455-17;
  - guide 04;
  - a current base.

  R13-01 and R13-02 do not gate 455-1. 455-2 additionally needs R13-01, R13-02 and R13-06 corrected, and full review (D-613 (4)).
- **Build Authorisation, 456:**
  - the Principal's explicit approval of the wrapper and the observer;
  - a Build Authorisation naming:
    - the corrected step procedure, with explicit-path staging;
    - `git rm -f` only after the byte check;
    - the chosen mechanical guard, or the hold;
    - guide 12;
    - **a base that contains `7823b93ac`.** S3 still names `85fca1de5` (line 8). Whether that commit contains `7823b93ac` is NOT VERIFIABLE by me, and T10 and T11 depend on it.
- **For any implementation:** strict TDD, with a behavioural RED, GREEN, refactor, regression by name, and boundary tests (AC-19, AC-19b, AC-19c).
- **A review verdict is not a Build Authorisation.**

---

## 6 · The sampling result (D-617 (4); required)

**Sampled register rows:**
- **in the pinned version:** D-623 (1)–(4), D-624 (1)–(4), D-625 (1)–(3), D-626 (1)–(2), D-627 (1)–(2) and D-628 (1)–(6);
- **outside it:** D-629 and D-630.

**Blocker records sampled: none exist** (`docs/publicdigit/records/` is empty).

**Machine `Effect:` lines and `Provenance:` lines: none** in the whole register (searched). Item (3) below is therefore "none" for every row.

| Row | (1) Question and answer verbatim | (2) Prose effect | (3) Machine line | (4) Is the effect authorised by the Principal's words? |
|---|---|---|---|---|
| D-623 (1) | yes (form Q) | yes | none | **Mostly.** "No later recorded effect ended it" is PDGE's reasonable addition |
| D-623 (2), (3), (4) | yes | yes | none | **Yes.** The components of (2) were in the question |
| D-624 (1)–(3) | yes | yes | none | **Yes** |
| D-624 (4) | yes | yes | none | **Yes,** apart from the last sentence. It cites a separate instruction ("Correct R12-12 …") without a location (R13-10) |
| D-625 (1) | yes | yes | none | **Yes in substance.** The row 2.2 order change is PDGE's inference from "merge all three now" |
| D-625 (2) | yes | yes | none | **Yes.** "Conflict resolution only, no new behaviour" is PDGE's narrowing |
| D-625 (3), D-626 (2) | yes | yes | none | **Yes** |
| D-626 (1) | yes | yes | none | **Mostly.** "The hold is lifted" is not in the question or the answer (R13-10) |
| D-627 (1) | yes | yes | none | **Not as worded.** The answer authorises PDGE to change two lines. The effect records a change already made by Session A on an instruction not recorded here. The content matches; the actor and the timing do not. PDGE disclosed this (commission §2). The direct instruction needs recorded provenance (R13-10) |
| D-627 (2) | yes | yes | none | **Yes.** "Every later commit now modifies the tracked log" is factual guidance within "revise the plan to start from it" |
| D-628 (1) | yes | yes | none | **Mostly.** "The docblock count corrected" is implementation detail not in the answer. The 12 + 3 split matches the question's 15 |
| D-628 (2) | yes | yes | none | **Mostly.** Mapping "who may take part" and "the editor's send check" to K-7 and K-5, and "the change is made in the Governance listing item", are PDGE's identifications |
| D-628 (3), (4) | yes | yes | none | **Plausible, partly NOT VERIFIABLE.** "(τ, d, K-4, K-7, snapshot)" and `localDateAt(τ)` restate the answers in PD-Architect's terms (`6567ccf91`), which I did not read. No visible widening |
| D-628 (5), (6) | yes | yes | none | **Yes** |
| D-629 *(outside)* | yes | yes | none | **Yes.** It matches the commission's approval block |
| D-630 *(outside)* | the statement verbatim (no question) | yes | none | **Mostly.** Sending the message is authorised. **"With one disclosed scope amendment" is not** (R13-11) |

**Pattern.** As in RV-12, the drift is all PDGE's procedural or identifying additions. None widens a permission. The two items of substance:
- **D-627 (1)** records a ratification as if it were a prospective authorisation;
- **D-630** records an amendment to a reviewer brief that the Principal's words did not cover.

---

## 7 · Referrals

**To the Principal:**
1. **R13-01:** confirm that an in-flight story's baseline state comes from its cited rows, and whether the act's approval of those rows counts as "Principal-stated".
2. **R13-02:** confirm that the "source commit" is the commit the draft was taken from.
3. **R13-08:** does D-623 (2)'s "never counted as done" also cover the pre-baseline views?
4. **R13-07 / D-624 (4):** PDGE should report, not annotate, that I4 lines 5 and 34 are now wrong after D-627 (2). Your call whether to have them annotated.
5. **R13-10:** confirm or correct, by new rows:
   - D-627 (1) (ratification of `aa3ac7031`, and the provenance of your instruction to Session A);
   - D-626 (1) ("hold lifted");
   - D-628 (1) (docblock);
   - D-624 (4) (the instruction's location).
6. **R13-11:** may a subject's author amend a reviewer's brief, even with disclosure? (Here it did not change the outcome.)
7. **R13-04:** decide whether the 456 move needs a mechanical guard, or whether the commit hold suffices.
8. **R13-12:** where should the interim rule be published so that every lane sees it?

**To PDGE:** R13-01 and R13-06 (S1); the S1 wording of R13-02; S1 line 7 and D-627 (2) (R13-07).

**To Session A:** R13-02, R13-03, R13-04, R13-05, R13-07 (S2 and S3), R13-09; and the 456 base commit (Q6).

---

## 8 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, protocol Rev 10 | **ACCEPT WITH FINDINGS** | **No BLOCKER, CRITICAL or MAJOR finding.**<br>**Closed:** R12-01 and R12-04 … R12-09; R12-15 as a rule; D-623 (2)–(4) and D-624 faithful.<br>**Correct before adoption:** R13-01 (MODERATE; R12-02 and R12-03 partly closed), R13-02's wording, R13-06, and R13-07 (S1 does not reflect D-627 (2)).<br>**A positive verdict does not adopt S1 or approve the baseline.** |
| **S2**, PBDIGIT-455 plan Rev 4.4 | **ACCEPT WITH FINDINGS** | **No BLOCKER, CRITICAL or MAJOR finding.**<br>**Closed:** R12-01 … R12-04, R12-08 and R12-09, with D-623 (1)–(3) faithfully specified and tested (11d (i)–(k), 11i, AC-27, AC-30, PF-40 … PF-42).<br>**Correct before the 455-2 Build Authorisation:** R13-02 (MODERATE).<br>**Minor:** R13-06, R13-07, R13-08.<br>**455-1 is unaffected,** apart from the Principal's explicit approvals and Q-455-17. |
| **S3**, PBDIGIT-456 plan Rev 1.7 | **ACCEPT WITH FINDINGS** | **No BLOCKER, CRITICAL or MAJOR finding.**<br>D-627 (2) applied faithfully. R12-11 closed; R12-14 superseded. The expected-failure disposition is sound by name, and both pinned failures are correctly caused, with no assertion weakened on what I could read.<br>**Correct before the Build Authorisation:** R13-03 and R13-04 (MODERATE), because the move procedure is the slice's whole remaining content. R13-05 (MODERATE) before plan acceptance.<br>**Minor:** R13-07, R13-09, R13-12. |

**A verdict is not a Build Authorisation.** No verdict approves, accepts or authorises anything.

---

## 9 · Completion declaration

- **Read:**
  - the commission, S1, S2, S3, I1 and all six I4 files, in full;
  - the pinned and working-tree register rows D-621 … D-630, and D-618;
  - the PBDIGIT-456 story in full, and the PBDIGIT-455 story by search;
  - the registry entries and the activation act;
  - a listing of `docs/publicdigit/records/`;
  - searches of `.claude/` CONTEXT, MEMORY and CLAUDE files.
- **Run:** nothing. **Written, changed or committed:** nothing. **Side effects:** none.
- **NOT VERIFIABLE:**
  - every hash (all source-declared);
  - that the filed commission equals draft `a279b8de…d851`;
  - the parentage of `7a17aadf7`;
  - the byte equality of the pinned and working-tree register up to D-628 (compared by reading);
  - the Rev 9 → Rev 10 diff;
  - the I3 facts;
  - the plan-check RED/GREEN claims and the runner's actual output;
  - that the committed checks equal their scratch originals;
  - the §16 measurement and the F-10 and `git rm` experiments;
  - whether `85fca1de5` contains `7823b93ac`;
  - D-628 against PD-Architect's `6567ccf91`;
  - the reader's partial-line tolerance (`dashboard-renderer.php`, not read).
- **Dispositions.** The commission asked for CLOSED, PARTIALLY CLOSED, OPEN or SUPERSEDED, so §3 uses those. Every R13 item is a NEW FINDING. The items above are NOT VERIFIABLE.
- My work under this commission ends with this report.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-13-records-rereview-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev10.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (lines 3750–3909)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv13/register-pinned-c3cacfa7.md (lines 3825–3895)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/ (run-plan-checks.py, expected-failures.json, rv12_check.py, d627_check.py, rev17_check.py, SHA256SUMS)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/platform/registry.yaml (lines 464–492)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md