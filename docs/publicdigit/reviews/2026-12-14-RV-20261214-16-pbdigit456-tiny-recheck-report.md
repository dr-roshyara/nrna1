# RV-20261214-16: tiny re-check of the RV-20261214-15 corrections (PBDIGIT-456 Rev 2.0 step 4 (b); the small fixes)

**To:** the Principal and PDGE, at the same time (D-612 (1)).
**Reviewer:** PD-Reviewer (AST-023). A new pd-reviewer subagent, started by the `/role-pd-reviewer` skill session (AST-022) on the Principal's direct invocation "/role-pd-reviewer RV-20261214-16".
**Date:** 2026-12-14.
**Delivery:** I cannot send this report myself. The skill session relays it byte-exact, and PDGE files it after a fingerprint check. PDGE must not alter, filter or reinterpret it.

**The verdicts in brief.** Each verdict is an opinion. None of them accepts a plan or a risk, adopts the protocol, or authorises a build.
- **S1, PBDIGIT-456 plan Rev 2.0: ACCEPT WITH FINDINGS.**
  - **Closed:** R15-01, R15-02 (a), R15-03 (a) and R15-04.
  - **Partly closed:** R15-02 (b).
  - **New:** three MINOR findings, R16-01 … R16-03. The one that matters most is **R16-01**: the new recovery (R) avoids loss only if the commit hold is kept. The plan says elsewhere that its mechanical guard does not depend on that hold.
- **S2, PBDIGIT-455 plan Rev 4.7: ACCEPT WITH FINDINGS.** R15-03 (b) is closed, and D-640 (4) (b) is applied faithfully. One MINOR item remains: stale lines that the fix did not reach (part of R16-03).
- **S3, protocol Rev 13 (the G-18 row and §1i): ACCEPT.** O-3 is closed.

**There is no BLOCKER, CRITICAL, MAJOR or MODERATE finding.**

How this maps to the role's 14 sections (pd-reviewer.md §8):
- identity: above;
- commission, independence, verification performed, unverified items and commission compliance: §1 and §9;
- sources and work inspected: §2;
- findings: §3 and §4;
- architecture, requirements and TDD: not applicable beyond Q2 and Q3, because the commission is tiny;
- referrals: §7; verdicts: §8; completion: §9.

---

## 1 · Checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`: AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify`, with `entry_approved: 2026-12-13`.
- `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` records the act. It was issued by the Principal, for this role, with scope Stage 1, dated 2026-12-13. Its §3 update records RB-17 as settled.
- Neither record holds a hash of `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID, and used unchanged.**
- **The file:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-16-pbdigit456-tiny-recheck-commission.md`. It contains:
  - the approval block (lines 5–15);
  - full SHA-256 values for S1–S3 and I1–I5 (§4);
  - the scope (§1, "Nothing else is reopened"), questions 1–4 (§5), the sampling (§2), the rules (§6) and the output (§7).
- **The approval matches D-641.** D-641 is register §11.411, working-tree lines 4008–4013. Its question text and answer label are identical, by reading, to commission lines 9–10.
- **Conflict, recorded.** PDGE drafted the commission, authored S3 and recorded D-640 (commission line 17). I treated every PDGE text as non-independent. I continued because the Principal's approval is recorded.
- **Authors of S1 and S2:** Session A, as PD-Implementation-Engineer (S1 line 6; S2 line 11). I authored none of the subjects.
- **Brief:** none was supplied, so there was nothing to reconcile (D-632 (6)).
- **Scope:** I neither widened nor narrowed it. I sampled D-640 (1)–(4) only. I read D-641 and D-642 only for the commission check and the baseline.

**The commission against its approved draft.** Draft `0cb49483…4138` is cited in commission line 3 and in D-641's provenance line. That the filed text equals that draft is **NOT VERIFIABLE**: the draft is not available as a separate object, and I cannot compute hashes.

**I5, the register: which copy is the baseline.** I read both copies:
- the pinned copy at `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv16/register-pinned-94ca0cff.md`. The skill session says it hash-verified this copy; that is source-declared to me;
- the working tree.

What I found:
- §11.410 D-640 sits at the same lines (3998–4006) in both copies and reads identically.
- The pinned copy ends with "Next free: D-641." at line 4008.
- **The working tree has moved on since launch.** Besides §11.411 D-641 (lines 4008–4013), it now also holds **§11.412 D-642** (lines 4015–4020, "PDGE relays the start of RV-20261214-16") and "Next free: D-643." (line 4022).
  - That is more than the +8/−1 declared to me at launch.
  - The session's environment snapshot lists `ef45899ea` "D-642 …" as a commit after `c130fcf9e`. That listing is source-declared; I ran no git.
  - **D-642 was not used.** As the launch message says, the Principal started this review directly.

**My judgement:** the pinned copy (`94ca0cff…26e6` at `dfade5a72`) is the baseline. D-641 and D-642 lie outside it. **Limit:** I compared the copies by reading, not byte for byte.

**Independence declaration (D-612 (2)):**
- **Fresh agent, with no author context.** This is self-reported, and I cannot verify it.
- **Read-only.** My only tools are Read, Grep and Glob. That is a fact. I wrote, changed and ran nothing.
- **My own earlier part: none.** I took no part in any earlier RV-20261214 round. I read the RV-15 report only as input I1.
- **The skill session's part, as relayed to me:**
  - through other fresh agents, it ran RV-20261214-01, -02, -03, -05, -06, -07 (two runs), -08 … -15, and relayed every report verbatim;
  - for RV-13, it stopped a first launch after one sentence, before any finding, and relaunched it with the Principal's brief;
  - it did not run RV-04, and it wrote no subject.
- **This report does not prove independence.**

**My own observation on the instructions file (for D-640 (3)):**
- My injected copy of `.claude/CLAUDE.md` also begins at "⚙️ Engineering Process — EP-01" and lacks the TEMPORARY note.
- The file on disk does begin with it: line 1, "# ⚠️ TEMPORARY — commit only named files (D-632 (5); remove when PBDIGIT-456 lands)".
- That makes three subagent observations in a row (RV-14 O-1, RV-15, and this one). It says nothing about a brand-new top-level session, which is what the Principal's test checks.

**What I could not do:**
- **I computed no hash.** Every SHA-256 here is source-declared, including the skill session's report that the three `SHA256SUMS` checks pass.
- **I could not run the plan-check runners or protocol Rev 13's Appendix A checks.** Their results (commission §4; Rev 13 line 529) are PDGE's and Session A's claims. I checked by reading whether the pinned failures follow from the text (§5 Q1).
- **I have no git.** I verified no commit, no parentage, no order and no diff. That includes the diffs from Rev 1.9 (`004b212c2`) and Rev 4.6 (`542d45123`). I read the current text against RV-15's description of the earlier one.
- **The `*.out` files:** I read them. That they were produced by the filed scripts is NOT VERIFIABLE.

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | Status | How I read it |
|---|---|---|---|---|
| C | the commission | filed at `c130fcf9e`; `5c8b88d4…0c20dc` | source-declared | in full |
| S1 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 2.0 | `da3f76ca6`, `f92d05ba…0a4e` | source-declared (the skill session says the pinned copy and the working tree match) | in full (355 lines) |
| S2 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.7 | `168d461ae`, `07be67fa…f9de` | source-declared | lines 1–16, §13.0 (487–500), §16 line 768, §18 (793–806), §25 line 958, §26–§27 (960–980); the rest searched for Rev, D-640 and R15 |
| S3 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev13.md` | `3c1d537d3`, `cb840eb6…ec49` | source-declared | header lines 1–7 and 62 (by search); §1i (122–127); G-18 row (line 439); Appendix A (528–556) |
| I1 | RV-20261214-15 report | `3d98f1fd2`, `f79e768d…4abd` | source-declared | in full |
| I2 | `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/` | `da3f76ca6`; `SHA256SUMS` `c23e0836…6f8c` | source-declared; the skill session reports `sha256sum -c` passes | `SHA256SUMS`, `expected-failures.json` and `rev20_check.py` in full. Not read: rv12, d627, rev17, rev18, rev19, the runner and the self-test |
| I3 | `…/2026-12-14-pbdigit456-plan-evidence/` | `da3f76ca6`; `SHA256SUMS` `24e88cfe…8bc0` | as I2 | `SHA256SUMS` and `c2-publish-guard.sh`/`.out` in full; nothing else |
| I4 | `…/2026-12-14-pbdigit455-plan-checks/` | `168d461ae`; `SHA256SUMS` `5c741a8e…f144` | as I2 | `expected-failures.json`, `rev46_check.py` and `rev47_check.py` in full; `SHA256SUMS`, rv12, d623, rev45 and README not read |
| I5 | the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `dfade5a72`, `94ca0cff…26e6`; the working tree `7143d190…8b2c` as declared at launch, and now longer (D-642) | the pinned copy is source-declared as hash-verified | pinned lines 3996–4008; working-tree lines 3996–4022; "Next free" by search |

**Read beyond the list:** the registry entries, the activation act, `docs/publicdigit/roles/pd-reviewer.md` §4–§9, and `.claude/CLAUDE.md` lines 1–8.

**Commit order:** wherever I rely on commit order below, my source is the session's environment snapshot ("Recent commits", newest first: `ef45899ea`, `c130fcf9e`, `168d461ae`, `da3f76ca6`, `3c1d537d3`). It is **source-declared, not verified by me**.

---

## 3 · The closure table

| Item | Subject | Disposition | Evidence (lines) |
|---|---|---|---|
| **R15-01** | S1 | **CLOSED** (residue: R16-01) | **The rule:** step 4 (b), line 71: "move the aside file back **only if the old path is absent**; **if it exists, stop and keep both files** (never `mv` over it)", citing D-640 (1), with recovery (R). **The fixture:** T13 (viii), line 131, a commit between 4 (a) and 4 (b) whose hook re-creates the old path, "every line, including the window commit's, is present exactly once". **The planted fault:** PF-14, line 151, the unconditional `mv`, caught by T13 (viii). **The risks:** §6 line 173, and the `commit -a` deletion variant at line 174. **The evidence:** `c2-publish-guard.out` lines 28–30 (G: STOP, both files kept, "l3-from-window-commit" kept) and 31–34 (G′: the line is "present anywhere: 0"). The defect as found is removed |
| **R15-02 (a)** | S1 | **CLOSED** (observation O-1) | §4 line 87, "The allowlist, defined once": every row but the first; "added paths" are the new test and the new guide. Step 3b, line 70, checks the old path's **index entry** against H1 and not its working file, with the reason |
| **R15-02 (b)** | S1 | **PARTIALLY CLOSED** | Step 4 (c), line 71, now states both continuations. **Rollback succeeds:** the aside rule, `rm -f` the copy, return to step 1. **Rollback refused:** stop, keep the aside file, and a described state. **The description of the refused-rollback state is materially incomplete:** see R16-02 |
| **R15-03 (a)** | S1 | **CLOSED for the four named lines** (new staleness: R16-03) | **§15 line 295:** "The set now" equals `expected-failures.json` entry by entry (rv12 2, d627 3, rev17 1, rev18 1, rev19 1, rev20 0). **§18 line 336:** "resolved **without a new pin**". **§8 item 1, line 190:** "Rev 2.0". **Traceability, lines 202–208:** D-636, D-640, RV-14, RV-15 and protocol Rev 12 |
| **R15-04** | S1, I3 | **CLOSED** (residue on case E's reason: R16-02) | Step 4's evidence claim, line 71, is limited to A–G, and "everything beyond these cases is T13's". Case F was added (`.out` lines 5–8: the foreign unstaged `other.txt` survives). Case G/G′ was added. Case E is labelled "**constructed**" (line 71; `.sh` line 26). §18 still records the single-process limit |
| **R15-03 (b)** | S2 | **CLOSED for the named lines** (residue: R16-03) | **§18 item 1, line 795:** "PDGE routes Rev 4.7 to the tiny re-check RV-20261214-16". **§26, line 970:** the "not yet issued" statement is corrected, with the re-check result. **Traceability, line 801:** cites Rev 12 `e1c385d91` |
| **O-3** | S3 | **CLOSED** | **G-18 row, line 439:** "**The way out is the Principal's T-11p decision** *(narrowed by Revision 12, below: it applies only to the undetectable or refused cases; awaiting merge ends with a T-11 merge)*". **Disposition:** §1i, line 125. **Header, line 4:** this is the only change. That the rest is byte-identical to Rev 12 is NOT VERIFIABLE |
| **R15-05** | register (D-640 (3)) | **CLOSED as a disposition** | D-640 (3), lines 4005 (pinned) and 4005 (working tree), chose RV-15's alternative: "until then the rule counts as unreliable in the risk list". S1 §6 line 175 and §8 line 197 apply it. **The Principal's delivery test is not recorded.** It is open work, not an open finding (Q4) |

---

## 4 · New findings, by severity (all NEW FINDING)

### MINOR

**R16-01 · S1 §3 step 4 (b), recovery (R) (line 71): the final "move the aside file back" overwrites the re-created file, and it is safe only while the commit hold is kept**
- **The defect.**
  - R reads: append the re-created file's lines to the aside file; verify both multisets; **move the aside file back**; verify that the old file begins with step 3's copy. All of this happens "under the commit hold".
  - In this branch the old path **exists** (that is why R runs), so "move back" replaces the re-created file.
  - Suppose another main-tree commit lands between the append and the move. Its hook, still the old observer, appends to the re-created file, and the move then overwrites that line.
  - The only check after the move ("begins with step 3's copy") cannot detect it.
  - This is the R15-01 loss mechanism again, one step later, in a narrower window.
- **The conflict with the plan's own statement.** §8 item 3 (line 196) says the commit hold is "coordination only; the mechanical guard (§3, D-632 (4)) does not depend on it". R depends on it for correctness, and neither §6 line 173 nor §8's risk list says so.
- **Two smaller gaps in R:**
  - "verify both multisets" is undefined. The intended form is presumably: aside after = aside before ⊎ re-created.
  - R does not say what happens if it is interrupted after the append. A naive re-run would append the lines twice.
- **The evidence.**
  - R is not exercised in I3: case G stops (`.out` line 30).
  - R is planned in T13 (viii), and no planted fault targets R's own replacement.
- **Impact.** Low probability: it needs two concurrent commits during a stopped move, against a requested hold. But it is silent loss, contrary to §1 ("No local observation data may be lost").
- **Required outcome (not a design).** Do one of these:
  - make R's last replacement fail closed without relying on the hold, so that no line written to the re-created file after the append can be overwritten unseen; or
  - name R's dependence on the commit hold in §6 and in §8 item 3's risk list, so that it is accepted knowingly.
  
  In either case, define "verify both multisets", and say how R is resumed after an interruption.
- **Author:** Session A. **Verify by:** reading the corrected step. In the build, also T13 (viii), with a second commit during R if the first option is chosen. **Decision owner:** the Principal (risk acceptance or Build Authorisation).

**R16-02 · S1 §3 step 4 (c), refused rollback (line 71), and case E's reason: the state described for forward correction leaves out the re-created old-path file**
- **The defect.**
  - A refused rollback means a commit X was made in the main tree after 4 (b), and before or during (c).
  - X's post-commit hook runs the old observer, because the working tree is still at H1. The old path was moved aside at 4 (a), so the hook **always re-creates the old path** with X's line.
  - The plan's description says "nothing is lost (C2 is in history, the log lines are in the aside file and the new-path copy)". X's line is in **neither**. It is only in the re-created old-path file, which the text does not mention ("keep the aside file" only).
  - If X was made from the full shared index (a plain `git commit`), X's tree also brings back the **old path** relative to C2. The suggested diagnostic, `git diff C2 X -- <allowlist>`, does not show that, because §4 line 87 excludes the old path from the allowlist.
  - The forward correction ("then 4 (c)'s update for them, then steps 5–7") reconciles only the aside file in step 5. X's re-created line has no step that carries it to the new path.
  - Step 6 (iv) would fail later, so the chain fails closed. A person following the description could still discard the re-created file believing its lines are elsewhere.
- **The related wording in case E.** "Constructed" is correct: the configuration "rollback succeeds and the old path is re-created" does not arise from a real hook. But the stated reason, "a commit refuses (b) first" (line 71; `c2-publish-guard.sh` line 26), is incomplete. A commit between (b) and (c) re-creates the old path **without** refusing (b), and leads instead to the refused-rollback state above.
- **Required outcome:**
  - in the refused-rollback state, name the re-created old-path file as holding X's line(s), keep it, and include it in the forward correction's reconciliation;
  - include the old path in the diagnostic;
  - complete case E's reason.
- **Author:** Session A.

**R16-03 · Staleness that R15-03 did not reach (S1 header and traceability; S2 header, §16, §18)**
- **S1:**
  - **Line 14**, review depth, stops at RV-14 and omits RV-15.
  - **Line 207** calls protocol **Rev 12 "current"**. Rev 13 (`3c1d537d3`) exists and, by the source-declared commit order, predates S1's commit `da3f76ca6`.
  - **Two "Reviews:" lines** (204 and 208). S2 merged its own two such lines under R14-05 (b).
- **S2:**
  - **Line 6:** "Follows protocol **Revision 11**".
  - **Line 7:** "PDGE routes **Rev 4.5** to the narrow re-check …". This is the same stale sentence R15-03 (b) named for §18. `rev47_check.py` line 11 scopes its assertion to §18, so it cannot catch line 7.
  - **§16, line 768:** "Protocol **Rev 11** … the model of this plan".
  - **§18, line 801:** Rev 12 is "**current**", although Rev 13 predates `168d461ae` by the same source-declared order.
- **Impact:** none of substance. Rev 13 only marks a sentence, and S2's §6.5 is unaffected. But a reader cannot tell which protocol revision a plan follows.
- **Required outcome:** make these lines match the current revisions. Optionally, scope the next check's stale-line assertions to the whole file rather than one section.
- **Author:** Session A (S1 and S2).

### Observations (unranked; not findings)
- **O-1 (S1 §4's allowlist).**
  - The rule says "every file row of this table except the first". Row 2, "the working file", names the ignored new local path in its change column.
  - Read literally, that path is in the allowlist and absent at H1, so it is an "added path".
  - Step 3b's `git ls-files --others` without `--exclude-standard` lists ignored files, and step 3's copy is there. So 3b would always stop, and step 6 (i) would mismatch. This fails closed, but it would block the move.
  - The parenthetical ("the new test, the new guide") shows the intent. One explicit word ("row 2 is not a C2 path") would remove the doubt.
- **O-2 (S1 §6 line 175).** "Sessions started before that change did not receive it" states a cause as fact. D-640 (3)'s own question says "I cannot prove that". The treatment (unreliable) is correct either way.
- **O-3 (S3 §1i line 127).** "R15-05 was settled by D-640 (3)" is fair. D-640 (3) settles how the rule **counts**, not whether it is delivered; that still awaits the Principal's test.

---

## 5 · Answers to questions 1–4

**Q1 · Closure.** See §3.
- **CLOSED:** R15-01, R15-02 (a), R15-03 (a) and R15-04 (S1); R15-03 (b) (S2); O-3 (S3); R15-05 (register, as a disposition).
- **PARTIALLY CLOSED:** R15-02 (b), because of R16-02.
- **OPEN:** none.

*The check sets, by reading only (not run):*
- **`rev20_check.py`.** I read each of its assertions against S1. Every one is satisfied by text that is present. Examples:
  - "only if the old path is absent", "both files" and "D-640 (1)" between "(b)" and "(c)" of row 4;
  - "move the file back," absent;
  - "rollback succeeds" and "rollback is refused";
  - "case F";
  - the six §8 keys;
  - "D-640 (3)" and "unreliable" in §6.
  
  So **0 failures** is consistent.
- **Pinned failures:** `expected-failures.json` matches commission §4 (rv12 2, d627 3, rev17 1, rev18 1, rev19 1, rev20 0). rev19's single pinned failure, "status not Rev 1.9", is plausible, because line 3 carries `**Rev 2.0**`. I did not read rev19.
- **455.** I read `rev46_check.py`'s two pinned failures against S2: "status not Rev 4.6", and line 13 now carrying `da3f76ca6` and Rev 2.0 rather than Rev 1.9. Both follow. Every assertion of `rev47_check.py` is satisfied by reading.
- **The limit:** these are document-contract checks. R16-01, R16-02 and R16-03 pass every one of them.

**Q2 · R15-01's recovery (R).**
- **Every line exactly once, with no concurrent writer:** yes.
  - The window commit's line is appended once to the aside file.
  - The re-created file is then replaced, so there is no duplicate.
  - The new-path copy is a strict prefix copy and is deleted only after the prefix check.
  - The prefix property is checked after the move back.
- **Fails closed: not fully.** A write to the re-created file between R's append and its move back is overwritten silently. The post-move check cannot see it, so R relies on the commit hold (R16-01). The re-run duplicate risk and the undefined multiset check are also in R16-01.
- **The surrounding paths are sound:**
  - G and G′ demonstrate the rule and the fault (`.out` lines 28–34). G simulates the hook with a `printf`; that is single-process, as stated.
  - The 4 (b) refusal with the old path absent moves the file back correctly.
  - The rollback-succeeds path uses the same rule.
  - The refused-rollback path keeps everything on disk, but its description leaves out the re-created file (R16-02).
- **Is case E correctly described as constructed?** **Yes as to "constructed"**: rollback success together with a re-created old path is not produced by a real hook. **The stated reason is incomplete** (R16-02).

**Q3 · Is D-640 applied faithfully?**

| Ruling | Where it is applied | Faithful? |
|---|---|---|
| D-640 (3): until the Principal's test is recorded, the interim rule counts as unreliable in 456's risk list | S1 §6 line 175; §8 item 3, line 197 ("the interim rule's reach (unreliable until the Principal's delivery test is recorded, D-640 (3))") | **Yes.** O-2 is only a wording point |
| D-640 (4) (a): the reviewer's items join the risk list | §8 item 3, line 197: `commit-tree` skipping the advisory pre-commit hook; the clone-local ignore until step 7; the 4 (b)–4 (c) window; the bounded rollback and the stop when it is refused; single-process evidence; the interim rule's reach; plus the foreign `commit -a` deletion (§6 line 174) | **Yes**, all six items plus the variant. R16-01's hold dependency is new and not yet listed |
| D-640 (4) (b): 455-1's Build Authorisation waits for the Principal's acceptance of 456 | S2 §13.0 item 4, line 495 ("PBDIGIT-456 built, and the Principal's acceptance of PBDIGIT-456 recorded, before 455-1's Build Authorisation is issued"); header line 13 | **Yes**, no narrowing or widening |

**Q4 · What remains.**

*Before the Principal's acceptance of S1, its risk acceptance and its Build Authorisation (PBDIGIT-456):*
- R16-01 … R16-03 (MINOR), at the author's and the Principal's discretion. **R16-01** should be either corrected or named in the risk list before risk acceptance. Whether a further check is wanted is the Principal's call.
- **The D-640 (3) delivery test:** run and recorded by the Principal. Until then, the interim rule is accepted as unreliable.
- **Explicit approvals:** the hook body (D-603 (1), D-613 (1)) and the observer, including its rule that `commit` comes from the range's right end (D-617 (3)).
- **Risk acceptance** of §8 item 3's list, stated with who accepts it, plus R16-01's hold dependency if it is not corrected.
- **A Build Authorisation naming:**
  - the plan revision;
  - the base (`abb5abd64` or later; that it contains `7823b93ac` is NOT VERIFIABLE by me);
  - the allowlist (O-1);
  - the `.git/info/exclude` operations;
  - steps 1–7 with 3b and recovery (R);
  - the tests T1–T15, including T13 (v)–(viii) and PF-12 … PF-14;
  - guide 12 and its index row;
  - the commit hold.
- **Then the build itself:** test first, with a behavioural RED; the developer guide (D-621); an independent review of the build; and only then the Principal's **acceptance** of PBDIGIT-456. *The plan-check results remain PDGE's claim, re-runnable from I2.*

*Separately, 455-1, after the acceptance of 456:*
- **The Principal's acceptance of PBDIGIT-456 recorded**, and a base containing C2 (§13.0 item 4; D-636 (3), D-640 (4) (b));
- **§13.0 item 1:** the plan's approval with explicit risk acceptance (tier R3), and D-581 confirmation of AC-1, AC-9, AC-19 and AC-19b;
- **§13.0 item 2:** explicit approval of `development-status-sync.sh` and `lib/publicdigit-backlog.php`;
- **§13.0 item 3:** a ruling on Q-455-17;
- **§13.0 item 5:** a D-579 Build Authorisation (R2, full review);
- **§13.0 item 6:** guides 04 (new) and 01 (updated);
- strict TDD with a behavioural RED;
- R16-03's S2 lines, at the author's discretion.

---

## 6 · The sampling result (D-617 (4); D-640 (1)–(4) only)

**Machine lines:** D-640 carries a bold `**Provenance:**` line (line 3999). Each row's effect is an italic `*Effect:*` inside the answer cell. No line begins with a plain `Effect: `. So column (3) is "prose only" for every row.

| Row | (1) Question and answer verbatim | (2) PDGE's effect wording | (3) Machine line | (4) Is the effect authorised by the Principal's words? |
|---|---|---|---|---|
| D-640 (1) | yes | "456 is revised to Rev 2.0 before any Build Authorisation" | prose only | **Yes.** S1 applies the rule, the test for the moment, and the risk. **S1 adds recovery (R)**, which goes beyond "stop and keep both". RV-15 allowed it ("or append, as in step 5"), and it widens no permission. It is where R16-01 sits |
| D-640 (2) | yes | "PDGE drafts RV-20261214-16, a tiny re-check" | prose only | **Yes.** The commission also covers S3 (PDGE's own O-3 fix) and Q4, which is wider than the answer's "the builder's other small fixes". D-641 approved that scope by name ("and rules Rev 13"), so no authority is exceeded |
| D-640 (3) | yes | "the interim rule counts as unreliable in 456's risk list" | prose only | **Yes.** The question's framing ("a helper started from an older session"; "most likely only sessions started fresh") is PDGE's hypothesis, labelled as unproven. My observation (§1) is consistent with unreliability and does not test a top-level session |
| D-640 (4) | yes | "As stated" | prose only | **Yes**, (a) and (b). "As stated" defers to the answer's own description, which S1 §8 and S2 §13.0 match |

**Pattern.** As in earlier rounds, the drift is interpretive addition: recovery (R) by the author, and the wider S3/Q4 scope by PDGE. Neither widens a permission. The substantive point is that the addition in D-640 (1) brings a new dependency on the hold (R16-01).

---

## 7 · Referrals

**To the Principal:**
1. **R16-01:** require R's replacement to fail closed before the Build Authorisation, or accept R's dependence on the commit hold explicitly in §8 item 3.
2. **D-640 (3):** run and record the delivery test. My subagent observation is not that test.
3. Whether R16-02 and R16-03 need a further check, or can be confirmed by PDGE's plan checks. This is your call on depth.

**To Session A:**
- R16-01 (or its risk-list entry), R16-02, R16-03 (S1 and S2), and O-1.

**To PDGE:**
- None arising from S3.
- Note O-3 (the wording "settled") if Rev 14 is ever drafted.

---

## 8 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, PBDIGIT-456 plan Rev 2.0 | **ACCEPT WITH FINDINGS** | R15-01, R15-02 (a), R15-03 (a) and R15-04 are closed; R15-02 (b) is partly closed. D-640 (1), (3) and (4) (a) are faithful. **MINOR:** R16-01 (recovery relies on the hold; resolve or accept before risk acceptance), R16-02, and R16-03 (S1 part) |
| **S2**, PBDIGIT-455 plan Rev 4.7 | **ACCEPT WITH FINDINGS** | R15-03 (b) is closed for the named lines. D-640 (4) (b) is faithful. **MINOR:** R16-03 (S2 part: lines 6, 7, 768 and 801) |
| **S3**, protocol Rev 13 (the G-18 row, §1i) | **ACCEPT** | O-3 is closed in place. **A positive verdict does not adopt the protocol** |

**A verdict is not a Build Authorisation.** No verdict approves, accepts or authorises anything.

---

## 9 · Completion declaration

**Read:**
- the commission, I1 and S1 in full;
- S2 and S3 in the parts listed in §2;
- the I2, I3 and I4 files listed in §2;
- the pinned register lines 3996–4008 and the working-tree lines 3996–4022;
- the registry entries, the activation act, the role document §4–§9, and `.claude/CLAUDE.md` lines 1–8.

**Run:** nothing, including no runners, no self-tests and no protocol checks. **Written, changed or committed:** nothing. **Side effects:** none.

**NOT VERIFIABLE:**
- every hash, including the `SHA256SUMS` checks the skill session reported;
- that the commission equals draft `0cb49483…4138`;
- any commit's parentage or order (I relied on the source-declared snapshot for "Rev 13 predates S1 and S2");
- the Rev 1.9 → 2.0 and Rev 4.6 → 4.7 diffs, and that Rev 13 differs from Rev 12 only in the G-18 marking;
- the runner outputs, the RED/GREEN claims (rev20 "RED 23", Rev 13 "RED 5"), and rev19's content;
- that the evidence outputs were produced by the filed scripts;
- the byte equality of the two register copies (compared by reading);
- that the base contains `7823b93ac`;
- whether top-level sessions load the CLAUDE.md note.

**Commission compliance:** scope unchanged; sampling limited to D-640 (1)–(4); outputs 1–9 of commission §7 are given above. **Dispositions:** the closure table uses the commission's CLOSED, PARTIALLY CLOSED or OPEN. Every R16 item is a NEW FINDING. The items above are NOT VERIFIABLE.

My work under this commission ends with this report.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-16-pbdigit456-tiny-recheck-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev13.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-15-pbdigit456-recheck-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/ (SHA256SUMS, expected-failures.json, rev20_check.py)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/ (SHA256SUMS, c2-publish-guard.sh, c2-publish-guard.out)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-plan-checks/ (expected-failures.json, rev46_check.py, rev47_check.py)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (lines 3996–4022)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv16/register-pinned-94ca0cff.md (lines 3996–4008)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/CLAUDE.md (lines 1–8)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/platform/registry.yaml (lines 464–492)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/roles/pd-reviewer.md