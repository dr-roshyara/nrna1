# RV-20261214-12: re-review of the records process (protocol Rev 9, PBDIGIT-455 plan Rev 4.3, PBDIGIT-456 plan Rev 1.4)

**To:** the Principal and PDGE, at the same time (D-612 (1))
**Reviewer:** PD-Reviewer (AST-023). I am a new pd-reviewer subagent, started by the `/role-pd-reviewer` skill session (AST-022).
**Date:** 2026-12-14
**Delivery:** I cannot send this report myself. The skill session relays it. PDGE checks the fingerprint and files it byte-exact. PDGE must not alter, filter or reinterpret it (commission §2).

**Verdicts in brief.** Each verdict is an opinion. None approves anything, adopts the protocol, approves the baseline, accepts a plan or a risk, or authorises a build.
- **S1, protocol Rev 9: ACCEPT WITH FINDINGS**
- **S2, PBDIGIT-455 plan Rev 4.3: ACCEPT WITH FINDINGS**
- **S3, PBDIGIT-456 plan Rev 1.4: ACCEPT WITH FINDINGS**

**No BLOCKER, CRITICAL or MAJOR finding.** The most important items:
- **R12-01 (MODERATE, S2, and S1's wording).** The planned N-01 closure fixtures (f) and (g) expect `AUTHORISED (plan)` to move straight to `IN PROGRESS (plan accepted)`. The transition table refuses that move: T-7 runs only from `IN PROGRESS (plan)`, which needs a T-6 start record.
- **R12-02 (MODERATE, S1 and S2).** Neither document says how an `unmapped` story appears in the reports. Its only way out is T-2u. The hand-kept `DONE (design)` line that the classifier counts as done is still there.
- **R12-03 (MODERATE, S1 and S2, and I4).** "In flight" is defined by the hand-written status line. That narrows D-617 (1), which covers "each item under way". It leaves out PBDIGIT-456, and that contradicts PDGE's annotation on the PBDIGIT-456 story.
- **R12-04 (MODERATE, S2; MINOR wording in S1).** In S2 the rule that `Guide:` must name a file, not a directory, is only conditional. The check S2 specifies (`git cat-file -e`) also accepts a directory.

---

## 1 · Checks

**Activation check: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml`: AST-022 (line 464) and AST-023 (line 479) are both `adoption: verify`, with `entry_approved: 2026-12-13`.
- The Role Activation Act is `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`. The Principal issued it for Stage 1, and its §3 update marks the RB-17 condition as satisfied.
- Neither the act nor the registry records a hash for `.claude/agents/pd-reviewer.md`, so there was nothing to compare.

**Commission check: VALID. I used it unchanged.**
- The commission is `docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-commission.md`. It contains:
  - the Principal's approval block (lines 5–17);
  - D-622 (2), in the working tree, which records the same approval;
  - full SHA-256 values for S1–S3 and I1–I4;
  - the scope (§1, items 1–4, with "does not re-open" what earlier reviews found sound);
  - questions 1–8, with 4a, 4b and 7a;
  - the required sampling clause (§2);
  - the output structure (§7).
- **Conflict, recorded.** PDGE drafted this commission, wrote S1 and the N-15 annotations, and recorded D-617 … D-622. I treated every PDGE source as non-independent. I continued because the Principal's approval is recorded.
- **Authors.** The commission names PDGE (S1, annotations). S2 and S3 each name Session A as PD-Implementation-Engineer.

**The Principal's stop condition: whether the baseline, fingerprint or scope differs.** I found no difference, so I did not stop.
- **I agree with the invoking session about I2.** The pinned copy (`.../scratchpad/rv12/register-pinned-10b898ca.md`, hash-verified by that session; source-declared for me) contains D-617 … D-621 at §11.387 – §11.391. It ends with "Next free: D-622." at line 3809.
- In the working tree:
  - D-621's heading is at the same line, 3792;
  - §11.392 D-622 begins at line 3809;
  - "Next free: D-623." is at line 3827.
- So the line positions are consistent with an append-only change. The pinned rows I relied on are the same text in both.
- **Limit:** I have no diff tool and could not compare the two byte for byte. The match at 8395a80c9 is source-declared. The baseline the commission pinned is unchanged, and D-622 is outside it. I name D-622 as outside the pinned version wherever I sample it.

**Independence declaration (D-612 (2)).**
- **Fresh agent.** I carry no context from earlier agents. *This is self-reported; I cannot verify it.*
- **Read-only.** My only tools are Read, Grep and Glob. *This is a fact.* I wrote, changed and ran nothing.
- **Not an author.** I did not write S1, S2, S3, I3 or I4.
- **My own earlier part in this subject: none.** I took no part in RV-20261214-07 (either run) or RV-20261214-10. I read the RV-10 report only as the input I1.
- **The invoking skill session's part, as it reports it:**
  - it started both RV-07 runs and RV-10 (I1) through other fresh agents, and relayed their reports;
  - it also ran RV-20261214-01, -02, -03, -05, -06, -08 and -09;
  - it is running RV-20261214-11 now through a separate agent;
  - it did not run RV-20261214-04 and did not write S1–S3 or the stories.
- **On my reading, I meet D-612 (2):** fresh, read-only, not an author, and earlier participation declared.
- **Hashes.** I have no shell, so every hash in this report is **source-declared**.
- **Independence is not proven by this report.**

---

## 2 · Sources (all hashes source-declared; I computed none)

| # | Artefact | Commit and SHA-256 (as given) | How I read it |
|---|---|---|---|
| S1 | `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev9.md` | `490e3c0e4`, `b1bf3d13…69c1` | in full (478 lines) |
| S1 (preserved revisions) | `-rev6.md`, `-rev7.md`, `-rev8.md` | `9771385a7`, `9f5a3f29c`, `4870e78db`; not hashed by the commission | by search only: the T-10 rows of Revs 6–9; Rev 6's effect-line form, qualified-DONE mapping and `[merge-order-undetermined]` |
| S2 | `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`, Rev 4.3 | `419a4ee68`, `260bd467…8139` | in full (896 lines) |
| S3 | `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 1.4 | `33a813511`, `6b072147…553b` | in full |
| I1 | `docs/publicdigit/reviews/2026-12-14-RV-20261214-10-combined-R3-records-rereview-report.md` | `afd82e60a`, `db95f463…d37b` | in full |
| I2 | the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `8395a80c9`, `10b898ca…6434` | pinned copy: D-598 (line 3562) and D-610 … D-621 (lines 3651–3809). Working tree: lines 3790–3828 (D-621, D-622) |
| I3 | `docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md` | `9771385a7`, `4aca11f6…7c33` | in full |
| I4 | `docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md` | `9771385a7`, `ddd2143a…e52e` | in full |

**Read beyond the list, to test claims:**
- **The register.** I searched it for any line beginning `Effect: `: **none**, anywhere.
- **The records folder.** I listed `docs/publicdigit/records/**`: **no files exist** (no start, blocker or baseline records).

**Not verifiable:**
- that Revs 7, 8 and 9 change only what their headers say (I cannot diff);
- that no earlier register row was edited (I cannot read git history);
- the Appendix A RED/GREEN claims;
- S3's F-10 git experiment.

---

## 3 · The closure table (RV-10 N-01 … N-16, against each finding's own closure check)

| Finding | S1 | S2 | S3 / register / stories | Evidence |
|---|---|---|---|---|
| **N-01** (MAJOR) baseline for in-flight stories | **CLOSED** (the rule) | **PARTIALLY CLOSED** | — | **The rule (D-617 (1), option (a)):** S1 §3.4e (lines 327–337) and S2 §6.6 (lines 306–321), with the mapping rules for an unqualified status line and for a qualified DONE. **Start records citing decisions from before the baseline:** S2 §5.1, line 139, and §6.6, line 323.<br>**Fixtures:** row 11d (f) and (g), and AC-27. As written, (f) and (g) need a transition the table refuses (**R12-01**). The in-flight definition narrows the ruling (**R12-03**) |
| **N-02** machine forms | **CLOSED** | **CLOSED** | — | **S1:** §3.3a, lines 217–225 (`Effect: ` lines, provenance forms (Q)/(P), prose not parsed); §4's over-claim is withdrawn (line 395).<br>**S2:** §6.3, lines 219–222; row 11h; AC-28.<br>**Residual:** S1's G-4 row (**R12-06**) |
| **N-03** re-authorisation (W-6) | **CLOSED** | **CLOSED** | — | **S1:** T-8 (line 263), T-8r (line 268) and line 277. **S2:** §6.3, line 208; §6.4, line 246; row 11f. **Ruled:** D-618 (1). **Stale text left:** **R12-08** |
| **N-04** code that hooks run indirectly | **CLOSED** | **CLOSED** | S3: **CLOSED** | **S1:** §3.7, line 370. **S2:** row 455-1 (line 464) and the 455-7 note (line 470). **S3:** header line 13 and §4, line 86. **Ruled:** D-617 (3) |
| **N-05** sampling owner and cadence | **CLOSED** | **CLOSED** | applied in this commission (§2) | **S1:** §3.4d, line 321. **S2:** §5.2, line 176. The two texts are **word for word identical**. **Ruled:** D-617 (4) |
| **N-06** a way out of G-18 | **CLOSED** | **CLOSED** | — | **S1:** T-11p (line 267), line 286 and G-18 (line 363). **S2:** §6.3, line 225; §6.5, lines 289, 300; row 11g; AC-29. **Residuals:** **R12-05** and **R12-09** |
| **N-07** PDGE's four effect wordings | — | — | register: **CLOSED** | D-619 (1)–(3) and D-617 (3), with the closing line at 3770. The D-610 (1), D-611 (2) and D-611 (3) rows still show their original effect wording, which is consistent with no edit. **Whether any row was edited: NOT VERIFIABLE** (I have no git) |
| **N-08** slice mapping only from `plan accepted` | **CLOSED** | **CLOSED** | — | **S1:** §3.4c, line 296. **S2:** §6.4, line 244; row 11e |
| **N-09** missing `Accepted:` classified twice | **CLOSED** | **CLOSED** | — | **S1:** T-10 and G-18. **S2:** §6.3, line 223; §6.5, line 300 |
| **N-10** merged beyond acceptance | **CLOSED** | **CLOSED** | — | **S1:** line 283 and G-18. **S2:** §6.5, line 293; row 11a. **Ruled:** D-618 (2) |
| **N-11** stale text | — | **CLOSED** for the items named; **staleness has come back** | S3: **CLOSED** for the items named; **staleness has come back** | The items N-11 named were corrected in Rev 4.2 and Rev 1.3. Rev 4.3 and Rev 1.4 have made them stale again (**R12-10**) |
| **N-12** where the views get statuses before the baseline | — | **CLOSED** | — | S2 §6.6, line 326; row 11d (e) |
| **N-13** the S3 move order | — | — | S3: **CLOSED** | S3 §3, the step table (lines 58–68); T11 with PF-7; T12; the `observe.php` residual stated (line 77). **New:** **R12-11** |
| **N-14** the steward's sample | — | — | S3: **CLOSED** | S3 §3 step 0: the sample is run by PD-Implementation-Engineer, recorded in a named evidence file, and confirmed by the Principal (D-618 (4)). **Residual:** **R12-14** |
| **N-15** story text | — | — | I3 and I4: **CLOSED**, with new minors | **I3:** annotations at lines 18, 31 and 33; the status line (line 3) is unchanged. **I4:** annotations at lines 5 and 12; the status line (line 3) is kept. **New:** **R12-12** and **R12-03** |
| **N-16** the replay unit | — | **CLOSED** | — | S2 §7, line 342; row 12c; row 455-2 |

---

## 4 · New findings, by severity

### MODERATE

**R12-01 · S2 §6.6 fixtures (f) and (g), lines 327–329; row 11d. S1 §3.4e, line 338: the N-01 closure fixtures need a transition the table refuses**
- **Fixture (f):** the baseline gives `AUTHORISED (plan)`. The next step is "`→ IN PROGRESS (plan accepted)`". Fixture (g) runs "the same sequence".
- **What the table allows:**
  - T-7 runs only from `IN PROGRESS (plan)`;
  - reaching `IN PROGRESS (plan)` needs a T-6 **start record** for the plan stage;
  - `AUTHORISED (plan) → IN PROGRESS (plan accepted)` is not in the table, so G-12 refuses it.
- **Consequence:** as written, the fixture will either fail, or invite an illegal transition to be added so that it passes.
- **S1's wording, and RV-10's own closure check,** say "through recorded effects only". T-6 and T-9 need start records, which are records, not effects.
- **Required outcome:**
  - add the T-6 plan-stage start record to (f) and (g), or have the baseline state `IN PROGRESS (plan)`;
  - S1 to read "through recorded effects and start records".
- **When:** before the 455-2 Build Authorisation.
- **Authors:** Session A (S2); PDGE (S1).

**R12-02 · S1 §3.4e; S2 §6.6, §11 and §13.1: `unmapped` is not shown safely in the reports (question 4a)**
- **The views say nothing about `unmapped`.** S2 §11 defines `TODO.md` buckets (authorised, proposed, blocked) and a "needs attention" list for *unreadable* stories only. Neither the AUTO-PATH block nor TODO says what an `unmapped` story displays.
- **There is no standing warning.** `[baseline-unmapped]` fires only when a later effect arrives. An `unmapped` story with no later effect produces no report at all.
- **The false-completion risk Rev 7 meant to remove is not removed in the views.** Its record lines are never rewritten (S2, line 324). The classifier counts `DONE (design)` as done (S2 §13.3, the E-10 regression). If the views read the classifier, a qualified DONE still reports as done. If they read the replay, the story has no vocabulary state and may drop out of the buckets.
- **The only way out is T-2u.** An `unmapped` story cannot be CLOSED (T-15 applies only to "any open status") or made DONE (T-12a). This includes a duplicate-id story and a genuinely finished design-only item. Each must first be re-authorised.
- **The texts conflict.** S1 and S2 say "the baseline act must state the real state", yet the mapping table forces `unmapped`. Neither says whether the act may override the mapping.
- **Required outcome:**
  - a defined, always-visible place for `unmapped` stories in both views, with a standing `--check` warning;
  - a statement whether the baseline act may record a stated state that overrides `unmapped`;
  - fixtures for both.
- **When:** before the 455-2 and 455-5 Build Authorisations.
- **Authors:** PDGE (S1); Session A (S2).

**R12-03 · S1 §3.4e (line 327); S2 §6.6 (line 306); I4 line 5: the in-flight definition narrows D-617 (1)**
- **The Principal's answer:** the snapshot records "for each item under way, its required stages and its steps, taken from your recorded decisions".
- **How the subjects define it:**
  - S2: "in flight when its **mapped state** is AUTHORISED, IN PROGRESS or BLOCKED";
  - S1: "each story that is AUTHORISED, IN PROGRESS or BLOCKED".
  - Both derive this from the hand-written status line.
- **The concrete case:** PBDIGIT-456 is under way (D-601, corrected by D-604, authorised planning; its plan is at Rev 1.4). But its line reads `PROPOSED … not authorised` (I4, line 3). So it maps to PROPOSED, is not in flight, and gets no stages and no authorising decision.
- **The contradiction:** PDGE's I4 annotation states that "the status baseline (D-617 (1)) carries the recorded decisions: planning authorised (D-601, corrected by D-604)…". Under S1 and S2 as written, it would not.
- **Impact:** visible, not falsifying. A new T-2 effect can correct it, and S2 §15 accepts that the baseline freezes hand-kept errors. But it departs from "each item under way".
- **Referral:** the Principal decides whether "in flight" is decided by cited decisions (the recorded authorisations), with the hand-written line only as evidence.
- **Authors:** PDGE (S1, I4); Session A (S2).

**R12-04 · S2 §6.3 (line 224), row 11i (line 494), AC-30 and §23; S1 Rev 9 header (lines 4–5), history (line 42) and T-10: `Guide:` as a file, not a directory**
- **S1 Rev 9:** a directory is G-4, and the path must be a blob at the `Accepted:` commit.
- **S2 Rev 4.3:** states this only as a "*Proposed tightening, for PDGE to adopt or refuse*". Row 11i refuses a directory only "if PDGE adopts it". AC-30 says only "path exists".
- **The check S2 specifies (`git cat-file -e <Accepted>:<path>`) succeeds for a directory (a tree).**
- **S1 over-claims:** it says the rule is "as the plan Rev 4.3 states" and that it aligns with S2 §6.3. The plan proposes the rule; it does not state it.
- **Not a ruling, correctly:** S1 marks it as PDGE's proposal (T-10: "*The field's grammar is PDGE's proposal*"). It narrows the check and stays within D-621.
- **Required outcome:** in S2, make the rule unconditional (check the object type is a blob), make the directory fixture unconditional, and add it to AC-30.
- **When:** before the 455-2 Build Authorisation.
- **Authors:** Session A (S2); PDGE (S1 wording).

### MINOR

- **R12-05 (S1 §3.4b, lines 280 and 286; G-18).** S1 keeps `[merge-order-undetermined]` for "a target that is not the records branch". A few lines later it says such a merge "is not detected at all: `[merge-needs-decision]`". These are two codes for one case. S2 has dropped the first (it remains only in history, §21.1). Keep one.
- **R12-06 (S1 G-4, line 357, versus §3.3a, line 225, and S2 §6.3, line 221).** The G-4 row still says rows before D-608 are "reported as 'wording not kept'". §3.3a and S2 say this "needs no machine form", and S2 reports nothing.
- **R12-07 (S1 §1e, line 109).** "D-608 … D-620 move no status" is now incomplete. D-621 and D-622 are also prose-only. The reason given ("because their effects are prose") is also only part of it: no decision recorded before the baseline act is replayed, whatever its form. See question 5 and the sampling result.
- **R12-08 (S1 §6, line 427; §1c W-6; S2 §6.3, line 226).**
  - S1 §6 lists W-6 as "still open … accepted with the act", although D-618 (1) has ruled re-authorisation.
  - What genuinely stays open is the **grammar** (Q-455-16), which should also list `Guide:`.
  - S2 line 226 says "Protocol Rev 5 (PDGE) mirrors this in T-10". It is in T-8 and T-8r, and the protocol is now Rev 9.
- **R12-09 (T-11p).** The two subjects differ:
  - S1: T-11p starts from a slice "held at G-18".
  - S2: allows a `Merge:` effect from `build accepted`, and adds two conditions S1 lacks: `[unknown-commit]`, and "valid only if the provenance is a Principal answer".
  - Neither difference is a widening in practice, but they should be aligned.
- **R12-10 (staleness).**
  - **S2:** the header (line 6: "Follows protocol Revision 5 … Revision 6 is being written in parallel"); §14, line 671 ("Rev 6 (PDGE, in progress)"); §16, line 732; §18, item 1 ("issues protocol Rev 6"); the traceability "Protocol" list stops at Rev 4; "PBDIGIT-456 (Rev 1.3)".
  - **S3:** the header's review-depth line ("PDGE's single re-commission"); §8 next action 1 ("records Rev 1.1 … re-commission of RV-20261214-07"); the traceability ("Rev 6 in progress"); it cites protocol Rev 8, not Rev 9.
- **R12-11 (S3 §3 step 5, versus §8 item 3 and §6).**
  - Step 5 is `git rm` of the old path (index and working copy).
  - §8 says the Build Authorisation names "`git rm --cached` of the old path", and §6 refers to `git rm --cached`.
  - `--cached` would leave the old path behind as an untracked, unignored file. That would fail T1 (a clean tree) and T11 ("no old-path file").
  - The Build Authorisation must name the operation in step 5.
- **R12-12 (I3 line 18; I4 lines 5 and 30; PDGE's).**
  - I3's annotation cites the effect form `Effect (D-nnn (k)): …` (Rev 6 §3.3a). Rev 7 replaced it with lines beginning `Effect: `, so the annotation is now wrong.
  - I4's annotation:
    - says the baseline "carries" decisions, in the present tense, although the baseline does not yet exist and, under the current rules, would not carry them (R12-03);
    - cites plan Rev 1.2;
    - leaves line 30's "steward (engineering-verification lane)" unannotated for D-618 (4).
  - Correct by further annotation only (D-598 (3)).
- **R12-13 (the sampling result; the register).** Several effect wordings go beyond the Principal's answer: D-621, D-617 (1), D-617 (2) and D-620 (2). Details are in §6. All are harmless in direction, but they are for confirmation or correction by new rows, as was done for N-07.
- **R12-14 (S3 §3 step 0, §7).** The sample's evidence file is named. **Where the Principal's confirmation is recorded** (a register row?) is not stated, so the precondition of step 3 cannot be checked afterwards.
- **R12-15 (S1 §3.4e; S2 §6.6; question 8; a referral, not a requirement).** Neither subject requires the baseline to record:
  - the repository commit at which the draft was generated; or
  - a fingerprint of the approved baseline content (compare G-8).

  Without them, nobody can later show that the filed baseline equals the one approved.

---

## 5 · Answers to questions 1–8

**Q1 · Closure.** See §3.
- **CLOSED:** N-02 … N-10, N-12 … N-16 (against their closure checks), and N-11 for the items it named.
- **PARTIALLY CLOSED:** N-01 in S2 (the fixture, R12-01).
- **None is OPEN.**

**Q2 · Rulings applied faithfully.**

| Ruling | S1 | S2 | S3 | Narrowed or widened? |
|---|---|---|---|---|
| D-617 (1) | §3.4e | §6.6 | — | **Narrowed:** in flight is decided by the status line (R12-03). S2's "`to be stated` → `unmapped`" (line 312) is not in S1, which says only "left empty and listed" (a difference, R12-02) |
| D-617 (2) | T-11p, G-18 | §6.3, §6.5 | — | Faithful. "Counted **only** this way" is PDGE's addition in the effect (§6) |
| D-617 (3) | §3.7 | row 455-1, the 455-7 note | header, §4 | Faithful, including session end |
| D-617 (4) | §3.4d | §5.2 | — | Faithful; the texts are identical; applied in this commission |
| D-618 (1) | T-8, T-8r | §6.3, §6.4, row 11f | — | Faithful (stale "still open" text: R12-08) |
| D-618 (2) | line 283, G-18 | §6.5, row 11a | — | Faithful |
| D-618 (4) | — | — | §3 step 0, §6, §7 | Faithful (R12-14) |
| D-619 (1)–(3) | confirmed forms used (start-record and merge transitions; snapshot on the act's day) | the same | — | Faithful |
| D-621 (1)–(2) | T-10 (every story; build slices) | §13 guide table, §6.3, row 11i, AC-30, §14 | §1 Q4, §4 | Faithful. Not widened to design or plan acceptances; not narrowed. The file-not-directory rule is PDGE's proposal, stays within D-621, and is not presented as a ruling (R12-04) |

- **D-618 (3).** D-619 (1)–(3) settle D-610 (1), D-611 (2) and D-611 (3). D-617 (3) settles D-613 (1)'s session-end point. That covers all four N-07 points.
- **Was an earlier row edited?** The D-610 and D-611 rows still show their original wordings, which is consistent with no edit. **NOT VERIFIABLE** without git.
- **Does any subject rely on an unconfirmed wording?** None that I found.

**Q3 · Do S1 and S2 agree?** The remaining differences:
1. **`Guide:` file versus directory:** mandatory in S1, conditional in S2, and the S2 check accepts a tree (R12-04).
2. **T-11p:** its starting state, and the `[unknown-commit]` and Principal-provenance conditions (R12-09).
3. **`[merge-order-undetermined]`:** in S1 only, and it contradicts `[merge-needs-decision]` (R12-05).
4. **The baseline:** S2 decides in flight by the mapped state; S1 does not say. A `to be stated` field makes a story `unmapped` in S2 only (R12-02, R12-03).
5. **G-4 "wording not kept":** reported in S1's G-4 row, not in S2 (R12-06).
6. **S2's stale cross-reference** "Rev 5 … T-10" for `Supersedes:` (R12-08).

**What agrees:**
- the grammar for `Accepted:`, `Merge:`, `Supersedes:` and `Guide:`;
- T-2u and T-8r, in substance;
- G-18's way out;
- qualified DONE → `unmapped`, reason `qualified-done`;
- the sampling text, **word for word**;
- `Guide:` applying to build-slice acceptances (T-10) only.

T-12a in S2's DONE table omits "the Principal accepts the whole work item". Because DONE comes only from an `Effect: → DONE`, this is no difference in substance.

**What `Guide:` means at the accepted commit:**

| Property | S1 | S2 | S3 |
|---|---|---|---|
| A directory cannot satisfy it | yes, (3) | **only if PDGE adopts the rule** (R12-04) | names a file: `developer_guide/engineering_observations/12_test_presence_local_stream.md` |
| A guide that appears only after acceptance cannot repair a missing guide | yes, (4), "even if it appears later" | yes: row 11i and PF-39 (the check reads the path at the accepted commit, not the working tree) | committed in C2, before acceptance (§3 step 5, §4) |
| Adequacy stays a human judgement | yes | yes | yes |

A later, *new* acceptance effect naming a commit that contains the guide is a fresh T-10, not a retrospective repair. Both texts allow this.

**Q4 · Rev 7's change: a qualified DONE maps to `unmapped` (reason `qualified-done`).**
- **Sound in direction.** D-603 (3) makes DONE mean the whole item, so mapping `DONE (design)` to DONE would report false completion.
- **Within the rulings as a proposal, not as authorised content.** D-617 (1)'s *effect*, PDGE's wording, says the protocol "defines the mapping". The Principal's answer does not choose a mapping. So the mapping takes effect only when the protocol is adopted and the baseline act is approved.
- **Unsafe in its consequences as specified:** it is not visible in the views, its only exit is T-2u, and it conflicts with "the act must state the real state" (R12-02).

**Q4a · Does `unmapped` stay visible?** **No, not yet.**
- The classifier still counts `DONE (design)` as done.
- The views do not handle `unmapped`.
- No standing warning exists.
- The transition model gives only T-2u.

The plans do not yet guarantee that the work cannot disappear from the reports (R12-02).

**Q4b · Merge versus acceptance.** **Yes, the four facts are kept apart.**
1. **Code accepted (per slice):** T-10, the Principal's effect with `Accepted:`.
2. **Code merged:** T-11, by ancestry, which requires the acceptance commit to be an ancestor of the merge. Otherwise `[merge-before-acceptance]` (G-18). T-11p starts only from `build accepted`, so even the Principal's `Merge:` effect cannot create an acceptance.
3. **Whole work item completed:** all required slices `merged`, giving `IN PROGRESS (merged, slice n)`. This is not DONE.
4. **Whole work item accepted:** DONE only by the Principal's T-12a or T-12b effect, refused while any slice is unmerged or a blocker is open (G-16).

S1 §3.1 (3): "a merge proves that accepted code reached the target". The merger's authority is disclosed as unchecked on every merged slice.

**Q5 · Rev 7's consequence: "D-608 … D-620 move no status by machine; the baseline act carries the state."**
- **No historical decision is applied twice: confirmed.** Decisions before the act are not replayed. T-0 is placed at the act's decision, and the replay covers only decisions after it. R4 keys effect identity on the D-number and position.
- **No old status is silently overwritten: confirmed.** A legacy story without later effects keeps its record lines byte for byte (PF-32). Every change cites its event (R7).
- **The baseline act records the state explicitly: confirmed, with gaps:**
  - in flight is defined by the status line (R12-03);
  - whether the act may override `unmapped` is unclear (R12-02);
  - no repository reference or content fingerprint is recorded (R12-15).
- **Later decisions change state only through permitted transitions: confirmed** (G-12). R12-01 shows that one planned fixture contradicts this.
- **The automation never infers a status from a decision's existence alone: confirmed.** Only lines beginning `Effect: ` are parsed, and prose is ignored. A start record needs an `Authorised-by` whose effect, or baseline entry, authorised that slice.
- **Is the statement accurate?** Accurate in outcome. I confirmed that the register contains **no** line beginning `Effect: `. But it is incomplete (R12-07): D-621 and D-622 are prose-only too, and the real rule is "nothing before the act is replayed".
- **Is it safe?** Yes. `Effect:` lines written before the act would simply never be replayed. The baseline must then carry their outcome, which D-617 (1)'s "from cited rows" requires.

**Q6 · N-15: are the story annotations additions only?** **Yes, on what I could read.**
- **I3:** the status line (line 3) reads exactly as RV-10 quoted it ("AUTHORISED · planning only (D-598): …"). The annotations are separate italic lines (18, 31, 33).
- **I4:** the status line (line 3) is kept, "kept as written (D-598 (3))". The annotations are at lines 5 and 12.
- **Not verifiable:** a byte-level comparison with the earlier revisions.
- **Content defects:** R12-12.
- **For the Principal to judge:** D-598 (4) says "PDGE reports staleness and asks". I found no Principal decision asking for these annotations. RV-10 assigned them to PDGE as a referral.

**Q7 · What is still needed for build-readiness: four separate acts.**
- **The protocol's adoption (S1):**
  - the Principal's governance act after this review;
  - correction of R12-01, R12-02 and R12-04 … R12-09;
  - acceptance of the grammar Q-455-16 (`Accepted:`, `Merge:`, `Supersedes:`, **and `Guide:`**, which S1 marks as PDGE's proposal);
  - a decision on R12-03.
  - Still open: Q-455-17, Q-455-13, Q-455-1a, and the harness maintainer (Z-3).
- **Plan acceptance:**
  - **S2:** the Principal approves it, confirms AC-11 … AC-30 (D-581), and rules Q-455-9, -11, -12, -13 and -17 as S2 §17 lists them;
  - **S3:** approval of Rev 1.4, with R12-11 resolved.
- **Risk acceptance:**
  - **S2:** explicit, as the overall tier is R3 (§14); 455-7 needs its own.
  - **S3:** R1. Neither subject says whether a separate risk acceptance is expected.
- **Build Authorisation for 455-1:**
  - a D-579 Build Authorisation (plan revision, base, allowlist, tier, tests, operations);
  - **the Principal's explicit approval** of the `development-status-sync.sh` and `lib/publicdigit-backlog.php` changes (D-613 (1), D-617 (3));
  - Q-455-17 (AC-19b);
  - guide 04 as a deliverable;
  - a current base (S2 cites `6015b84bf`).
  - No text makes S1's adoption a precondition for 455-1; that is the Principal's choice.
  - 455-2 additionally needs R12-01, R12-02 and R12-04 corrected and full review (D-613 (4)).
- **Build Authorisation for 456:**
  - the Principal's explicit approval of the wrapper **and** the observer (D-613 (1), D-617 (3));
  - a Build Authorisation naming:
    - the step order of §3;
    - the commit-once;
    - the copy-then-move;
    - the **correct** removal (`git rm`, R12-11);
    - explicit-path staging (D-586);
  - the sample recorded and **confirmed by the Principal** before C1 (D-618 (4); R12-14);
  - guide 12.

**Q7a · Does D-621 only add a precondition?** **Yes.**
- T-10's trigger stays the Principal's acceptance effect. The guide is a requirement of that effect (S1, line 265; S2 §6.3). There is no new transition row.
- No text lets a guide's presence accept a slice or move any status.
- The four steps keep their order:
  1. the implementer completes the slice and writes its guide (S2 §13; S3 §4);
  2. review;
  3. the Principal decides;
  4. the register row records the decision with `Accepted:` and `Guide:`.
- **One gap, for referral.** Step 2 names PD-Reviewer, but S2 gives slices 455-4 … 455-6 a "light" review. The subjects do not say that every slice's guide is examined by PD-Reviewer. The Principal's words in D-621 do not require that either; PDGE's effect wording assigns it (§6).

**Q8 · The baseline act is a separate gate.**
- **Required by S1 and S2:**
  - a draft from `--baseline-draft`, which writes nothing tracked;
  - per story: the id, the first status line verbatim, and the mapped state or `unmapped` with its reason;
  - duplicate and unreadable stories listed;
  - for in-flight stories: `Stages required:`, slice states (with the Build Authorisation, start record, `Accepted:` and merge where they exist), open blockers and the authorising decisions, **each from a cited row or record**;
  - uncitable items listed, never guessed;
  - the Principal's approval of the whole baseline in **one act** (a register row), at commissioning, dated that day (D-619 (3)(a));
  - PDGE files it at `docs/publicdigit/records/baseline/status-baseline-<yyyymmdd>.md`;
  - T-0 placed at the act's decision.
  - **Separately:** the baseline **order** decision (Q-455-13).
- **Compared with the principal reviewer's advisory minimum:**
  - covered: identity, status, stage and slice, supporting evidence, blockers, date and approval;
  - **not required: the repository reference, and a fingerprint of the approved content** (R12-15, a referral).
- **Is it reproducible?** Mostly, from the cited rows. Not yet for:
  - stories whose hand-written line understates their state (R12-03);
  - `unmapped` overrides (R12-02).
- **A positive verdict on S1 is not approval of the baseline.**

---

## 6 · The sampling result (D-617 (4); required)

**Sampled register rows:**
- **in the pinned version:** D-617 (1)–(4), D-618 (1)–(4), D-619 (1)–(3), D-620 (1)–(3) and D-621 (1)–(2);
- **outside the pinned version** (working tree): D-622 (1)–(2).

**Blocker records sampled: none exist.** `docs/publicdigit/records/` has no files, so there was nothing to sample.

For each row: (1) the verbatim question and answer; (2) PDGE's prose `*Effect:*`; (3) any machine `Effect:` line; (4) whether the Principal's words authorise the effect.

| Row | (1) Question and answer verbatim | (2) Prose effect | (3) Machine line | (4) Authorised by the Principal's words? |
|---|---|---|---|---|
| D-617 (1) | yes (form Q) | yes | none | **Mostly.** "Required stages and steps, from your decisions" supports the stages and slices. **"Open blockers" and "defines the mapping for … qualified DONE" are PDGE's additions** (from RV-10). The mapping itself was never chosen by the Principal |
| D-617 (2) | yes | yes | none | **Mostly.** "Counted **only** this way" goes beyond "you may record a decision". It narrows (it excludes other rules), but it is not in the answer |
| D-617 (3) | yes | yes | none | **Yes.** "Every save or session end … directly or through a helper" |
| D-617 (4) | yes | yes | none | **Yes, in substance.** "Issued" versus the answer's "happens"; "the same text in S1 and S2" is PDGE's procedure |
| D-618 (1), (2), (4) | yes | yes | none | **Yes.** Each is evident from the answer |
| D-618 (3) | yes | yes | none | **Yes.** It is carried out by D-619 |
| D-619 (1)–(3) | yes; each question showed the addition | yes | none | **Yes.** (2) reframes "filtered by PDGE" as "rests on my agreement with someone else's advice", and the Principal confirmed that version |
| D-620 (1), (3) | yes | yes | none | **Yes.** "PBDIGIT-453" is PDGE's identification of the "split-off tool fix" |
| D-620 (2) | yes | yes | none | **Mostly.** The last sentence ("under the records protocol … counted by the Principal's T-11p decision") refers to a protocol not in force. It is PDGE's addition, and harmless |
| D-621 (1)–(2) | yes: the Principal's own words, plus PDGE's two questions | yes | none | **Mostly.** (a), and (b)'s "no guide, no acceptance", are authorised. **PDGE's additions:** "named in the review evidence", and "adequacy stays with **PD-Reviewer** and the Principal". The Principal named no reviewer duty. "Adds no role" is accurate, but it does add a duty to an existing role (R12-13; Q7a) |
| D-622 (1)–(2) *(outside the pinned version)* | yes: Q/A plus the Principal's own text | yes | none | **Yes.** "Separate; neither a prerequisite" follows from "approve … separately". The filing facts are PDGE's |

**Is Rev 9 §1e's statement accurate?** In outcome, yes: no row carries a machine `Effect:` line (I searched the whole register). But it names D-608 … D-620. **It must be extended to D-621, and D-622, or better, restated as "no decision before the baseline act is replayed, whatever its form"** (R12-07).

**Is D-621's prose-only effect safe?** **Yes.**
- It moves no story status.
- Its content (the T-10 precondition, and the guide deliverables) takes effect through the protocol's adoption and the plans, not through replay.
- Under the rules, a decision that moves no status needs no `Effect:` line.

**What a machine can and cannot check.** A machine could check that every sampled row has form (Q) provenance; all do. Only a reviewer can judge item (4). The drift I found is all in one direction: PDGE's procedural or narrowing additions. None widens a permission.

---

## 7 · Referrals

**To the Principal:**
1. **R12-03:** is "in flight" decided by cited decisions (so that PBDIGIT-456 is carried), or by the hand-written status line?
2. **R12-02:** may the baseline act state a real state that overrides `unmapped`? Where must `unmapped` stories appear in the views?
3. **R12-13:** confirm or correct, by new rows:
   - D-621's PD-Reviewer-adequacy and "review evidence" wording;
   - D-617 (1)'s blockers and mapping;
   - D-617 (2)'s "only this way";
   - D-620 (2)'s last sentence.
4. **Q7a:** must every slice's guide be examined by PD-Reviewer, including slices with light review?
5. **R12-15 (advice only):** whether the baseline act should record the repository commit and a fingerprint of the approved content.
6. **Q6 / D-598 (4):** whether PDGE's story annotations should be made only on request.

**To PDGE:** R12-04 (S1 wording), R12-05 … R12-09, R12-12.

**To Session A:** R12-01, R12-04, R12-10, R12-11, R12-14.

---

## 8 · Verdicts (separate)

| Subject | Verdict | Grounds |
|---|---|---|
| **S1**, protocol Rev 9 | **ACCEPT WITH FINDINGS** | **No BLOCKER, CRITICAL or MAJOR finding.**<br>**Closed:** N-01 (the rule), N-02, N-03, N-05, N-06, N-08, N-09 and N-10, faithful to D-617 … D-619 and D-621.<br>**Correct before adoption:** R12-02 and R12-03 (MODERATE, shared with S2); R12-04's wording, R12-05 … R12-09 and R12-01's wording (MINOR).<br>**A positive verdict does not adopt S1 or approve the baseline.** |
| **S2**, PBDIGIT-455 plan Rev 4.3 | **ACCEPT WITH FINDINGS** | **No BLOCKER, CRITICAL or MAJOR finding.**<br>**Closed:** N-02 … N-06, N-08 … N-10, N-12 and N-16; D-621 delivered (guides per slice, row 11i, AC-30, PF-39). N-01 is partly closed.<br>**Correct before the 455-2 Build Authorisation:** R12-01, R12-02, R12-03 and R12-04 (MODERATE).<br>**Minor:** R12-08, R12-09, R12-10.<br>**455-1 is otherwise unaffected,** apart from the Principal's explicit approvals and Q-455-17. |
| **S3**, PBDIGIT-456 plan Rev 1.4 | **ACCEPT WITH FINDINGS** | **Closed:** N-04, N-13 and N-14; D-621 delivered (guide 12, a named file, committed in C2 before acceptance).<br>**Before the Build Authorisation:** R12-11 (the removal operation) and R12-14 (where the confirmation is recorded).<br>**Minor:** R12-10. |

**A verdict is not a Build Authorisation.** No verdict approves, accepts or authorises anything.

---

## 9 · Completion declaration

- **Read:**
  - the commission;
  - S1, S2, S3, I1, I3 and I4 in full;
  - in the pinned I2: D-598 and D-610 … D-621;
  - in the working-tree register: D-621 and D-622, plus a search of the whole register for machine `Effect:` lines;
  - in Revs 6–8: the T-10 rows, Rev 6's effect form, its qualified-DONE mapping and `[merge-order-undetermined]`, by search;
  - the registry entries and the activation act;
  - a listing of `docs/publicdigit/records/`.
- **Run:** nothing. **Written, changed or committed:** nothing. **Side effects:** none.
- **Not verified (NOT VERIFIABLE):**
  - every hash (all source-declared);
  - the byte equality of the pinned and working-tree register up to D-621;
  - that Revs 7, 8 and 9 change only what their headers say;
  - that no earlier register row or story status line was edited;
  - the Appendix A RED/GREEN claims;
  - S3's F-10 experiment;
  - the classifier tiers.
- **Dispositions.** The commission asked for CLOSED, PARTIALLY CLOSED or OPEN, so §3 uses those. The R12 items are NEW FINDINGS, and the unverified items above are NOT VERIFIABLE.
- This report goes to the Principal and PDGE (D-612 (1)), relayed by the invoking skill session. My work under this commission ends here.

**Files referenced (absolute paths):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev9.md (and -rev6.md, -rev7.md, -rev8.md)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-10-combined-R3-records-rereview-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md (working tree, lines 3790–3828)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv12/register-pinned-10b898ca.md (lines 3557–3809)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/platform/registry.yaml (lines 464–492)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md