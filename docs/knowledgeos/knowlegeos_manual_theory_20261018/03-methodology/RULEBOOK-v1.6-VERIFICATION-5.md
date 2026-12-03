RULEBOOK v1.6 VERIFICATION 5

## 1. Disclosure: starting context and access

**What my session started with:** my agent definition (`kos-lane-reviewer`); the user's global `CLAUDE.md` and the two project `CLAUDE.md` files (the PublicDigit process); a git-status snapshot from the harness, which lists recent commit subjects, among them "6d3244b2e … v1.6 fifth round checks R1-R20 written first, 17 RED" and "8f7e53247 … v1.6 fifth correction round …"; and the GE's task message. I used none of these as evidence. The "17 RED" figure in particular is **not used**.

**Access:**
- I opened the files on the copy list. I read the decision record only within L2838–L2857 (offset 2838, limit 20).
- I opened no `00-access/` file, no book or corpus text, and no review report of any consolidation. I ran no glob, recursive search or folder listing. I ran no direct git-history command; git was used only inside the lane's check scripts (I saw their PASS/FAIL output only), plus `git rev-parse` and `git status`.
- **One access deviation, disclosed.** I ran `cat SHA256-RULEBOOK-v1.6-VERIFICATION-4.txt`, a hash-record file that is **not on my copy list**. It holds only the sha256 line and its receipt note. Nothing below relies on it: the same hash (`75923e0a…`) is recorded in `RULEBOOK-v1.6-FOURTH-ROUND-SUBMISSION.md` L18, which is on my list, and my own `sha256sum` matches it.
- I edited nothing and wrote nothing to the repository or to scratch. Nothing went to any outside service.

**State verified:**
- HEAD is `00298d54e`. This is later than the snapshot's `062168bff`; I did not inspect the commit between them.
- `git status --short` shows no uncommitted change in any copy-list file or in `checks/`.

**Independence.** I am neither verifier 3, verifier 4 nor the editor, and I did not author the corrections. I run on Opus, in one model family (Claude) with the GE, the Professor and every earlier reviewer, so my independence is in process only ([P3]).

## 2. Mandate items 1–7

### Item 1: has the decision been implemented?

| Decision item | Verdict | Reasons |
|---|---|---|
| 1. Scope: V4-1 to V4-8 and RES-1 to RES-3 only; checks first; one verifier | **implemented, with two scope questions** | - Every fifth-round mark (`corrected 2026-12-03T08:04:21Z`) sits at L8, L186, L188, L195, L198, L223, L224, L227, L230, L232 or L331–L334. Each maps to a listed finding or to decision item 2.<br>- Two edits reach beyond the findings as stated: V5-7 (a standing grant condition for every second coder) and V5-10 (an owner change attributed to V4-7 on a row with no X-1 item).<br>- "Checks first" (`6d3244b2e`): **reported, not shown** (no git history). |
| 2. Reviewer classification | **implemented** | - §6.4 L186: the raising reviewer gives each finding its class by the §10 codes, single-coded at the window, marked (v1.6: RQ-09) and "proposed A7".<br>- A7 bullet L37: the raising reviewer gives the class.<br>- §6.5 L198: the Professor's class is "supplementary evidence; it is not the per-window figure".<br>- §10 L224: the per-window figure uses the raising reviewer's class. For findings raised before the duty applies, the per-window figure is unavailable and the Professor's class is never the figure.<br>- L188: the marked items enter `REVIEWER-INSTRUCTIONS.md` only at synchronisation.<br>- This matches GE clarification 2.<br>- Residual ambiguity: V5-6. |
| 3. Synchronisation follows the verification | **recorded** | Open issues §8; correction report 5 §5. Nothing was applied: `REVIEWER-INSTRUCTIONS.md` sha256 is `a071f65b…`, the value verification 4 reported. |
| 4. S0651 baseline unchanged; disclosure | **implemented as a record [V]** | - The baseline draft sha256 is `0fefdbe9…`, equal to R2's constant.<br>- Open issues §8 names V3-2, V3-8, V4-3 and V4-4 "as they apply to that text", and says that problems from them are not attributed to the coders.<br>- I checked the baseline's own text. Its reconciliation is symmetric and names no headline agreement figure and no one who computes it. Its loci still include the unpaired locus. So the parenthesis in §8 ("the locus labels; the reasons, headline agreement figure and who computes") fits the baseline. Omitting V4-4's asymmetry is correct, because the asymmetry is not in the baseline.<br>- The test commission does not exist yet. The disclosure is therefore recorded, not yet carried out. |
| 5. Consolidation continues under v1.5 | **respected** | Nothing on my list touches it. |
| GE clarification 1 (a fresh verifier) | **respected** | This report |
| GE clarification 2 | **implemented** | As item 2 |
| GE clarification 3 (the three residues as verification 4 listed them) | **implemented** | RES-1 at L223, RES-2 at L230, RES-3 at L195. See item 2 for the verdicts. |
| GE clarification 4 (submission point) | **not yet reached** | Correction report 5 §5 states the sequence. |

### Item 2: each finding

| Finding | Verdict | Reasons | Does the named check test the exact claim, and is its strength right? |
|---|---|---|---|
| V4-1 (first detector) | **resolved in part** | - Stage 6 is removed. Spot-check, "other" and the Professor's own check are placed "at the stage current at the date of its report", and so are theory turns and milestone reviews with their verifiers.<br>- The mixed case is ruled: where one detector records its duty and another does not, the recorded detector is coded, detected by is marked incomplete, and the first detector is unavailable.<br>- The conflict between "by date" and "no order within a stage" is gone.<br>- **But "the stage current" is undefined** where several process instances run at once (overlapping windows, §3 W9), in the gaps between stages, and during theory-turn chains and milestone reviews, when no numbered stage runs (V5-3). | - R3 tests phrase presence and the absence of the old phrases. That is exact for the wording only.<br>- The script prints R3 as "[exact]", while the matrix and correction report 5 §2 rate it [consistent] (V5-1).<br>- "Consistent" is the right strength for the claim. The claim itself is confirmed only in part (item 3). |
| V4-2 (revised-to-edit path) | **resolved** | L195: if the second verifier does not find the edit faithful, "the matter goes to the Principal". "A disposition is never withdrawn" stands. The specific branch reads clearly against the general "withdrawn … or put to the Principal" sentence. | R4, exact: right |
| V4-3 (loci) | **resolved in part** | - There are now four loci, the first renamed *missing from both*. Each of the eight codes has a "chiefly" locus: argument fragmented and home misapplied go to *present but split or narrowed*.<br>- Two problems remain: the scope definition of a reconstruction miss ("stated wrongly or not carried into the book") does not admit content that is present but split (V5-4); and the locus field's cardinality and agreement are unstated (V5-5). | - R5 is exact for the phrases. Its label, "every reconstruction-miss code has a locus", overstates what it tests: "argument fragmented" also occurs in the Boundary sentence after the loci, so it would pass without the new locus. Only the `*present but split or narrowed*` term carries the test.<br>- It is adequate for the claim as corrected, weaker than its label. |
| V4-4 (reconciliation) | **resolved, minor residue** | - Every coder records a reason per code; where a reason is not recorded, the other coder "sees the code only".<br>- "Headline agreement figure is initial agreement".<br>- The GE computes agreement and compiles the reconciled codes, and changes no code.<br>- The lean toward the first coder is stated.<br>- Residue: "the two coders' reasons for each disagreement are recorded" is still unconditional (V5-2). | R6, exact: right for the wording |
| V4-5 (header, §14, traces) | **resolved** | - L5 names the fourth and fifth rounds and "correction reports 2 to 5".<br>- §14 L331–L334 name correction reports 4 and 5, closure matrices 4 and 5, verifications 4 and 5, both submissions and both baseline files.<br>- The TSV locates N6-13 at "§10; §6.4; §6.5" and N6-12 at "§14 (roles); §6.4" [V].<br>- §14 names `VERIFICATION-5.md` before it exists. A later fifth-round submission will need a §14 row: the same defect type (NEW-5, NEW-8, V4-5) recurs whenever a record is added. | R7 + R17, exact: right |
| V4-6 (check labels) | **resolved in part** | - In `check_rulebook_v16_correction4.py`: P5 and P14 are relabelled [consistent]; P16 now uses `range(16, 19)`; the script reads the `8f346e6e5` text.<br>- **But** P3 ("every named owner is a defined role" over an any-role test) and P10 ("[exact] all 72 status marks are of a defined form") keep labels that verification 4 found overstated. The docstring calls them "kept as verified", although verification 4 found them defective (V5-8).<br>- For the live text, R15 and R16 replace them (item 5). The same labelling defect recurs in R3 (V5-1). | R8 tests strings in the script source (exact for that). Consistent is right for the row. |
| V4-7 (owners) | **resolved** | All three "X-1 measures" items now read: the Professor and the reviewer, time; the raising reviewer, window class and severity, single-coded; the Professor, a supplementary class; the coders, consolidation findings; the GE, tokens; continuation, the Principal. Confirmed in item 3. | R10 [consistent]: right. It tests presence, not rightness. |
| V4-8 (open issues) | **resolved, minor residue** | - Item 2: "untested; any later test of them needs a decision".<br>- Item 4: "until any separately authorised v1.6 transition" is restored.<br>- §7 is corrected and the Status is current.<br>- The §1 heading still reads "(for the follow-up review, then the Principal)" (V5-9). | R11, exact: right for the three phrases. It does not read the §1 heading. |
| RES-1 | **resolved** | L223: the count is attributed "by the integration review of the consolidation whose scope includes the finding (a defect found by a window review, by the consolidation of that window's span)". Not covered: a defect found by a milestone review, which is not a consolidation (noted, not raised as a defect). | R12, exact: right |
| RES-2 | **resolved, with an extension beyond the finding** | L230: S and O figures are single-coder, unreliable, unless the second coder's commission supplies the change logs. The correction adds "by the Principal's grant (§7)" as a **standing** rule for every second coder. The grant comes from Decision 1 §3, which concerned the S0651 test, and §7 does not cover lane book files (V5-7). | R13, exact: right |
| RES-3 | **resolved in part** | L195 now searches "the cited sources and … the homes the edit cites" and states "the search is not exhaustive, and the record says so". The limit is **disclosed, not removed**: the search still covers only what the editor cited, right after the sentence "an editor's citation list is never proof that all relevant source locations were considered". Uncited homes are not searched. Input (iv), the R3 sites, widens it only partly. | R14, exact for the wording |
| D-2 (decision item 2) | **resolved** | As item 1 | R9 + R20, exact: right |

### Item 3: the [consistent] claims

**(a) Placement of detectors (V4-1, R3):**

| Placement claim | Verdict | Reasons (rule text) |
|---|---|---|
| Fixed-stage detectors, stages 1–5 | **confirmed** | As verification 4 found. Unchanged. |
| The Professor's own check by the date of its report | **confirmed in part** | At a window it falls in stage 1, consistent with §2 step 8 ("before every review and every settlement"). Before a consolidation review it can fall between stage 2 of the last window and stage 3, where no stage is current. |
| Spot-check and "other" by date | **confirmed in part** | Applicable while one window or consolidation is running. Ambiguous under overlapping windows (§3 W9: window N may be at stage 2 while window N+1 is at stage 1) and in gaps. The placement can then change the result: a spot-check placed at the next window's stage 1 would outrank window N's stage-2 verifier, which actually reported first. |
| Theory turn, milestone review and their verifiers | **not confirmed (unverified)** | A chain of critical-path turns (§12b) and a milestone review (§12c) run while reading stops. No numbered stage is then current, so "the stage current" names nothing. A milestone review is itself in the position of a consolidation (§12: gate "since the last settled consolidation or milestone review"). |
| The mixed case | **confirmed** | The rule is unambiguous and conservative (first detector unavailable). |

**(b) Owners of every row changed this round** (TSV rows marked "corrected 5:"):

| Row and owner item | Verdict | Rule text |
|---|---|---|
| X-1, N6-13, N6-21: "X-1 measures" (all six owners) | **confirmed** | Time: L219. Class: L186, L224. Supplementary class: L198. Severity, first code by the raising reviewer: L224. Consolidation findings by the coders: L224. Tokens: L222. Continuation: L303. Not listed: the verifier's time (L223) and the integration review's time (L232). These are not X-1's stated measures (L303), so the omission is not a defect. |
| N6-21: "findings by class, §10 (the integration review as first coder)" | **confirmed** | L224, for consolidation codes. The window figure's owner is in the X-1 item. |
| v1.4 §10.1: "the Professor; the integration review, one line" | **confirmed** | L218. Scope attribution questioned: V5-10. |
| H-02, H-04: "the Principal; kept by the GE" | **confirmed in part** | The Principal decides the rules (§7, L378). "Kept by the GE" rests on the GE drafting the text and keeping the decision record (L378). No line makes the GE keeper of the rulebook text. |
| H-06: "§14 roles (the Principal); header (the Principal; kept by the GE)" | **confirmed in part** | As H-02 |
| N6-02: §2 step 9 (Professor); R3 (Professor); window step-2 review (reviewer); REVIEWER-INSTRUCTIONS duty (reviewer, A7) | **confirmed** | L129, L192, §6, A7 |
| N6-02: "§12 integration, stage 2 (owner: the integration review)" | **not confirmed (unverified)** | §12 L260: stage 2 is a settlement, and settlements are the Professor's (§14, L379). Stage-2 verification is the stage-2 verifiers' (§6.5). L245 gives the integration review the verification of reports and the R3 dispositions, not stage 2. |
| N6-12: §14 roles (Principal); §6.5 settlement (Professor; verification: the verifier); §12 test custody (GE) | **confirmed** | Custody per L255–L257: the GE makes the plants and seals the key; the Principal's custody copy is [proposed]. |
| N6-13: §13 X-4, X-5 (the Principal, by approval line) | **confirmed** | L308–L309 |
| N6-19: REVIEWER-INSTRUCTIONS severity (the reviewer; changed only by the Principal); §13 X-3 (the Principal) | **confirmed** | §14 L316, L307 |

### Item 4: do the corrected controls work as written?

- **First detector (§10).** A reader can apply it for fixed-stage detectors and for the mixed case. It cannot be applied unambiguously for any-time detectors under concurrency or in gaps, or for theory turns and milestones (V5-3).
- **Revised-to-edit path (§6.5 control 2).** Applicable. The specific branch (to the Principal) is clear against the general corrected-edit sentence.
- **Counter-evidence search.** Applicable. Its limit is explicit, and it is a limit by design (RES-3, in part).
- **Four loci.** Applicable per finding. "Chiefly" leaves the locus to the coder, which is acceptable. Two problems remain: content that is present but split or narrowed is called a reconstruction miss although the definition does not admit it (V5-4); and the locus field's cardinality and agreement are unstated (V5-5).
- **Reconciliation.** Applicable:
  - a reason per code, with the code only where none is recorded;
  - the headline agreement figure is initial agreement;
  - the GE computes and compiles;
  - the lean toward the first coder is stated.

  One sentence still presumes reasons from both coders (V5-2). [I] The GE computes agreement on boundary rules it drafted (open issues §1 item 2). This is mechanical and the GE changes no code, but it is not independent of the author of the rules ([P3]). It is an observation, not a defect.
- **Reviewer's class and the per-window figure (§6.4, §6.5, §10).** Applicable for a single raising reviewer. Unstated cases (V5-6):
  - which class counts when two or more reviewers raise one finding with different classes (§6.2 foundational changes have two reviewers; theory turns have three under A8);
  - whether the per-window figure counts all raised findings or only confirmed ones. The Professor's supplementary class is "of each confirmed finding" (L198); the reviewer's is "of each finding" (L186).

### Item 5: the checks

- **`check_rulebook_v16_correction4.py`** reads `8f346e6e5` through `git show`, which is the text verification 4 read. P5, P14 and P16 now test what their labels say. P2 and P17 still read live files, which is correct because they assert those files are unchanged. **P3 and P10 still overstate their labels** for the text they read (V5-8). All 18 pass.
- **R15**, narrowed to v1.6's own lines. I recomputed the scope [V]:
  - 66 own lines;
  - 100 mark-form parentheses in the body, of which only **2 are excluded** (L182 and L245, both verbatim v1.5);
  - 98 included, and 97 after the placeholder "(v1.6: …)" is dropped, matching R15's printed 97.

  The narrowing is small, stated and justified, and it does not empty the claim. What it cannot show:
  - L245's mark ("(decided … "until …"; …)") is of a form the header does not define, and it remains in the v1.6 text, so the label "every status mark" overstates by that mark;
  - the regex admits any suffix after `[:;,]`, while the header L8 now allows only "what it answers or who decided" (L225's suffix is a note, neither);
  - it does not check that a cited decision exists, and it ignores marks with other prefixes.

  [I] The fifth round answered P10's mismatch partly by **widening the header L8** to the forms the text uses, rather than by narrowing the pattern. It is declared (H-04) and within V4-6's subject, but it fits the rule to the text.
- **R16**, with its rewritten owner parser, tests **every** part of each owner group, not "any". It has not been narrowed out of the claim. What it cannot show:
  - that the owner is the right one (consistent);
  - role matching is by prefix without a word boundary, so "the reviewer instructions" would pass as "the reviewer";
  - only the first comma or colon chunk of each part is read;
  - a nested ")" inside an owner group would truncate it (none exists now);
  - carried rows are skipped.
- **R3** is printed [exact] against the matrix's [consistent] (V5-1). **R5's** label overstates (item 2).
- **All named scripts pass [V]:** correction5 (20/20), correction4 (18/18), correction3 (21/21), submission4 (9/9), and the ten earlier scripts verification 4 named. Each exits 0 with no FAIL line. U9's and C2's scripts are not on my list: **reported, not shown**.

### Item 6: earlier safeguards

- **v1.5 verbatim except the 18 declared lines [V].** `diff` removes exactly v1.5 L1, 5, 6, 8, 9, 10, 122, 160, 183, 268, 272, 288, 293, 294, 296, 300, 304, 306. These equal the TSV's declared `v15_lines` of the non-carried rows; none is undeclared.
- **Critical grade, F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged [V].** sha256 `a071f65b…`. The severity line L197 is verbatim v1.5. R19 (git, output only) agrees.
- **X-4 and X-5 untouched [V].** They are absent from the baseline-to-draft diff, and R19 compares them with `8f346e6e5`. NEW-1, NEW-2 and NEW-14 wait (open issues §6, §8).
- **A6 unchanged and untested:** **reported, not fully shown.** The A6 section carries no fifth-round mark, and the round's changes to the amendments file are the two A7 bullets (L37–L38). The baseline amendments file is not on my list, and no check I ran tests A6's identity in this round.
- **Verifications 2–4 unchanged.** R19 (sha files) passes. Verification 4's sha256 `75923e0a…` equals the submission's L18 [V].
- **Pins.**
  - N7: the header half now reads the frozen baseline, with the reason stated in the script. It therefore no longer tests the live header; R7 tests the live header only for report 5 and "fifth", and reports 2–4 appear only as the range "2 to 5". This is stated, not silently weakened.
  - S8: now tests the period `8f346e6e5` to `ab95d585a`, with the reason stated in a comment; its printed label does not name the period.
  - Both are acceptable as stated.

### Item 7: defects introduced by this round

- **Introduced in this round's checks:** V5-1 (R3's label).
- **Introduced in this round's text:**
  - V5-2 (residue of the V4-4 wording);
  - V5-3 (the new "stage current" rule);
  - V5-4 (the new locus against the old definition);
  - V5-6 (gaps in the new reviewer class duty);
  - V5-7 (the RES-2 extension).
- **In this round's records:** V5-8 (docstring and labels), V5-9 (open-issues heading), V5-10 (owner change attribution).
- **Older, now visible:** V5-5, from round 3.

## 3. New defects

| ID | Location | Finding | Severity | Evidence | Recommended correction |
|---|---|---|---|---|---|
| V5-1 | `checks/check_rulebook_v16_correction5.py` L63 | R3 prints "[exact]", while the closure matrix (V4-1 row) and correction report 5 §2 rate R3 [consistent]. This repeats the defect V4-6 found in P5. | normal | Script output "PASS R3 [exact] …"; matrix L11; CR5 L17 | Label R3 [consistent]. |
| V5-2 | Draft §10 *Reconciliation*, L224 | "the two coders' reasons for each disagreement are recorded" is unconditional. The same paragraph now allows a code with no recorded reason ("sees the code only"). | normal | L224 | "the reasons recorded for each disagreement are kept; a code without a reason is marked so". |
| V5-3 | Draft §10 *detected by*, L232 | "The stage current at the date of its report" is undefined in four cases: where windows overlap (§3 W9), between stages, during critical-path theory-turn chains (§12b) and during milestone reviews (§12c), when no numbered stage runs. A spot-check can then be placed before a detector that reported earlier. | normal | L232 against L141 (W9), L270, L241, L276 | Define the stage relative to the finding's own scope (the window or consolidation holding the defective text). Give theory turns and milestones an explicit stage, or code them "first detector unavailable". |
| V5-4 | Draft §10 reconstruction-miss class, L227 | The scope says a miss is content "stated wrongly or not carried into the book". The new locus *present but split or narrowed* (argument fragmented; home misapplied) covers content that is carried and not necessarily stated wrongly. | normal | L227, first parenthesis against the fourth locus | Widen the scope: "…stated wrongly, not carried, or carried split or narrowed". |
| V5-5 | Draft §10 L224 field list (round 3, now visible) | "Locus" is coded per finding, but it is in neither the one-code nor the several-code list, and it is not named in the agreement rule. Whether it is second-coded is unstated. | normal | L224 ("Class, reconstruction-miss class, location … take one code"); L227 | Add locus to the one-code list, or declare it uncoded for agreement. |
| V5-6 | Draft §6.4 L186; §10 L219, L224 | (a) Unstated which class the per-window figure uses when two or more reviewers raise one finding with different classes (§6.2 two reviewers; §12b three under A8). (b) Unstated whether the per-window figure counts all raised findings or only confirmed ones; the Professor's supplementary class covers confirmed findings (L198). | normal | L186, L198, L224, L179, L269 | State: confirmed findings only; with several raising reviewers, each class is recorded and the figure is reported under each, or as unavailable. |
| V5-7 | Draft §10 *responsibility*, L230 | RES-2's correction makes "by the Principal's grant (§7)" a **standing** condition for every second coder's access to change logs. The grant came from Decision 1 §3 for the S0651 test, and §7 requires a grant only for files elsewhere in the repository, not for lane book files. This goes beyond the residue as stated and miscites §7. | normal | L230; §7 L206; open issues §7 | The Principal decides whether the grant is standing. Otherwise: "where its commission supplies them", citing the decision for the S0651 test. |
| V5-8 | `checks/check_rulebook_v16_correction4.py` docstring L16; P3 L111; P10 L154 | "P3's 'any role' test and P10's pattern are kept as verified": verification 4 found both overstated. P3's label still claims "every named owner is a defined role", and P10's "[exact] all 72 status marks are of a defined form" for a text whose header then did not define those forms. | normal | Script L16, L110–L111, L150–L154; VERIFICATION-4 V4-6 | Relabel P3 and P10 for what they test, and say "kept as verification 4 read them". |
| V5-9 | `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` L9 | The §1 heading still reads "(for the follow-up review, then the Principal)". The Status line is corrected; the heading is not. | normal | OI L5 against L9 | "(for the fifth-round verification, then the Principal)" |
| V5-10 | TSV row `v1.4 §10.1`, change "owners corrected (V4-7; an owner stated as a role)" | The row has no X-1 measures item, so V4-7 does not reach it. The change reads as made for R16's role test, while correction report 5 §3 says "No owner text was changed to make it pass". The earlier text is not visible to me. | normal | TSV row; CR5 L23 | State the finding this change answers and the text before it; if it went beyond scope, return it to the Principal. |

**Critical:** none. **High:** none.

## 4. For the Principal: what remains open, unverified or only partly resolved

1. **Resolved in part:**
   - V4-1 (V5-3);
   - V4-3 (V5-4, V5-5);
   - V4-6 (V5-8, and the same defect type in V5-1);
   - RES-3: the search limit is disclosed, not removed. Uncited homes and sources are not searched.
2. **Resolved with minor residues:** V4-4 (V5-2); V4-8 (V5-9); RES-2 (with the extension V5-7).
3. **[consistent] claims:**
   - **Confirmed:** the fixed-stage placement; the mixed case; the X-1 measures owners; and the owners of N6-12, N6-13, N6-19, N6-21 and v1.4 §10.1.
   - **Confirmed in part:** the own check, spot-check and "other" by date; H-02, H-04 and H-06 ("kept by the GE").
   - **Unverified:** the theory-turn and milestone placement; N6-02's "§12 integration, stage 2 (owner: the integration review)".
4. **Scope questions for your decision:**
   - V5-7: a standing Principal's grant for change logs;
   - V5-10: an owner change outside V4-7;
   - [I] the header L8 was widened to fit the existing marks (declared, H-04).
5. **Reported, not shown by me:**
   - checks written first (`6d3244b2e`);
   - the git-based parts of R19, P17, N19, N20 and S8;
   - U9 and C2;
   - A6's identity with the baseline amendments in this round.
6. **Still waiting, unchanged:** A6 proposed and untested; NEW-1, NEW-2 and NEW-14 wait for the X-4 and X-5 approval lines; the S0651 test commission must carry the disclosures of open issues §7 and §8; synchronisation preparation is not yet done; the accepted limitations stay limits.

## 5. Limitations of this verification

- Process independence only, in one model family ([P3]).
- I judged rule text and coded no finding set. Whether the controls work in use is untested.
- Without git history I could not diff the fifth-round text against the `8f346e6e5` text directly. I compared the draft with the frozen third-round baseline and with v1.5, and identified the round-5 changes by their marks and the TSV rows marked "corrected 5:". An unmarked fifth-round change elsewhere would escape me, except where R19 (X-4, X-5) or my v1.5 diff covers it.
- Not opened:
  - the baseline amendments file;
  - VERIFICATION-3 (its residue texts were taken from VERIFICATION-4 and the decision);
  - Decision 1 (L2694–L2836);
  - the requirements register and the coding validation;
  - `00-access/`, book and corpus text.
- The 156 carried TSV rows were not re-verified.
- The checks are lexical; a PASS shows that text is present.

## 6. Files opened, and commands and searches run

**Read tool** (all under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/`):
- `RULEBOOK-v1.6-VERIFICATION-5-COMMISSION.md`
- `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 2838, limit 20: L2838–L2857)
- `REVIEWER-INSTRUCTIONS.md`
- `RULEBOOK-v1.6-VERIFICATION-4.md`
- `RULEBOOK-v1.6-CORRECTION-REPORT-5.md`
- `RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md`
- `RULEBOOK-v1.6-DRAFT.md` (L1–216, then L217–382)
- `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `checks/check_rulebook_v16_correction5.py`
- `checks/check_rulebook_v16_correction4.py`
- `checks/check_rulebook_v16_correction3.py`
- `checks/check_v16_submission4.py`
- `RULEBOOK-v1.6-FOURTH-ROUND-SUBMISSION.md`
- `RULEBOOK-v1.6-CORRECTION-REPORT-4.md`

**Read through Bash only:**
- `RULEBOOK-v1.5.md` (`diff`, `sha256sum`, Python line set)
- `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` (`diff`, `sha256sum`, Python extraction of its reconciliation and locus text)
- `RULEBOOK-v1.6-TRACEABILITY.tsv` (`head -1`, Python)
- **Off the copy list (deviation, §1):** `SHA256-RULEBOOK-v1.6-VERIFICATION-4.txt` (`cat`)

**Commands** (all from the methodology folder):
1. `wc -l` on the 16 copy-list files.
2. `python3 checks/check_rulebook_v16_correction5.py` (20/20 PASS), `…correction4.py` (18/18), `…correction3.py` (21/21), `check_v16_submission4.py` (9/9), each exit 0. Then `git rev-parse --short HEAD` and `git status --short --` on the copy-list files and `checks/` (clean).
3. `diff RULEBOOK-v1.5.md RULEBOOK-v1.6-DRAFT.md`: hunk headers and the count of removed lines (18). `sha256sum` of the baseline draft, `REVIEWER-INSTRUCTIONS.md`, VERIFICATION-4, the amendments file and v1.5. `cat` of the VERIFICATION-4 sha file.
4. `diff` baseline against draft: hunk headers; count of X-4/X-5 lines in the diff (0).
5. Python over the TSV: kind counts; rows with "corrected 5:" (change, location, provenance).
6. Python over the TSV: overlaps of the "corrected 5:" rows, and every "X-1 measures" item.
7. Python: the draft's own lines (not in v1.5); status-mark tally (all, own, excluded); other mark-like parentheses; marks with suffixes.
8. Earlier scripts, each exit 0 with 0 FAIL lines: `check_rulebook_v16_correction2.py`, `check_rulebook_v16_correction.py`, `check_rulebook_v16_draft.py`, `check_v16_requirements.py`, `check_v16_decision_sheet.py`, `check_rulebook_v15.py`, `check_v16_approval_package.py`, `check_v16_coding_validation.py`, `check_v16_final_package.py`, `check_v16_verification2.py --report`.
9. Python: declared `v15_lines` of the non-carried TSV rows against the removed-line set (none undeclared). `grep -n "follow-up review"` on the open issues and the draft.
10. Python: the baseline's reconciliation and locus text (two runs).

No glob, recursive search, folder listing, `00-access/` access or direct git-history command was used.
