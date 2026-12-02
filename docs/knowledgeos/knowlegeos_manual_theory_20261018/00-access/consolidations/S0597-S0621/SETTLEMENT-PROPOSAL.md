# Consolidation S0597–S0621: settlement proposal (for the Principal's review; nothing applied)

*2026-12-02. The Professor. On the Principal's instruction of 2026-12-02 ("prepare the settlement proposal: apply the stage-2 guard; use the reconciliation for the open accounting points; report on the two dimensions …, including the omission result and the qualifier test's limit"). The Governance Engineer's X-2, workload, X-1 and X-3 evaluations run in parallel; they inform the method, not the book, and nothing here anticipates them.*

**Inputs (sha256, first 12; files in `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/` unless named):**
- REPORT-A `c6bf5ce62c73` · REPORT-B `14e2cecb1504` · REPORT-C `372f7c74d976` · REPORT-C2 `59bff45af92f` · REPORT-D `b8bf0fa8054c` · REPORT-D2 `0e5edd05d547` · REPORT-G `455130be0158` · REPORT-H `79c8d9e3da20` (committed `ef39c5e7d`; hashes re-verified against receipt, nine of nine match);
- INTEGRATION-REPORT `41ed413d5f1c` (`ef39c5e7d`); CHECK20-SECOND-PART-REPORT `c89f2bb84ab9` (`56bdc734c`);
- PLANTED-GAP-RESULT `cf6969b7af2d` with its stage-2 guard; `00-access/consolidations/S0597-S0621/GE-RECONCILIATION.md` `0ef7b89d00d2` (both released at `74923c3b9`).

**Line numbers** are the working book's. `diff -rq` of the copy's manuscript, THEORY-MAP, CONCEPT-REGISTER and BOOK-OUTLINE against the working book, run at the start of drafting, shows **four files differing, one line each**: §2.4 L53, §8.158 L45, §8.159 L28, §8.160 L21, exactly the four plant sites the result names. Every other line number is equal in both.

**How this proposal was made.** As at S0571–S0596, three Parts were drafted from the reports, the sources and the book; each re-read the cited book lines and, where a remedy depends on it, the source lines (located only through `CORPUS-ALLOWED.tsv`), and marks every item "checked" or "accepted on reviewer evidence". The integration's verdicts and severities are the starting basis; where a Part departs from them it says so. This file (scope, stage-2 guard, coordination, accounting, the two dimensions, the omission and qualifier results, the carry list, questions, limits) is the Professor's.

| File | Contents |
|---|---|
| `SP-PART-1.md` | Ch. 2–3 (A, B), concordance (G), reviewer H and carry item 8, concept verdicts, summaries, the outline row |
| `SP-PART-2.md` | §8.156–§8.159 (C, C2), T8-06, T8-07's basis, their R3 lines, reconstruction results |
| `SP-PART-3.md` | §8.160–§8.162 (D, D2), T0-03b, T0-07, T8-07's re-reaches, their R3 lines, reconstruction results, D-13 |
| `TRACEABILITY.tsv` | the three Parts' rows merged (159), columns: part · ID · severity · reviewer report ref · integration ref · source location · book location · disposition · proposal ref · R3 lines |

**Project-rule influence (D-T1):** none. No disposition rests on the project's CLAUDE.md, the methodology freeze or the EP/EKS rules.

**Kept apart:** corrections (§2, Parts' §1) · rejected and no-change (Parts' §2) · open questions (§9) · method evidence (§4, §7, §8; inputs only) · limits (§10).

---

## 0. Scope and counts

| Disposition | Part 1 (Ch. 2–3, G, H) | Part 2 (§8.156–§8.159) | Part 3 (§8.160–§8.162) | Total rows |
|---|---|---|---|---|
| APPLY | 48 | 36 | 25 | 109 |
| APPLY-MODIFIED | 10 | 4 | 13 | 27 |
| DOWNGRADED-APPLY | 0 | 0 | 0 | 0 |
| REJECTED | 1 | 3 | 0 | 4 |
| NO-CHANGE | 8 | 2 | 5 | 15 |
| OPEN | 1 | 1 | 2 | 4 |
| **Rows** | **68** | **46** | **45** | **159** |

- **One row counted twice:** D-12 = D2-17 appears in Part 3 (APPLY) as a pointer to Part 2's F3 = C2-14, which owns the edit (§8.158 L3, L52, L100). **158 distinct findings or partial findings.**
- **Rejections (4):** C2-20, F20, C2-24 (the integration's three, each re-checked at the source and upheld) and G 08.162:9 (Part 1: the [Int] attaches to L31's "one prompt"; L9 states no prompt).
- **No change (15):** the plant sites (§1), the closed change log 02.99 (A-16), G's slug note (G-13), out-of-scope drift carried as pointers (G-16, G-17, G-18), the 14 INVALID Ch. 3 concepts checked as restated (one row), and Part 3's five (§1; D2-15 (b); D2-19 (c); block 12 §8.160, where the integration's R3 row was wrong; out-of-scope anchor carried).

## 1. Stage-2 guard (applied)

Stage 1 chose each remedy from the copy and the sources; stage 2 applies to the working book, **where every plant site is no change** (Rulebook v1.5 §12, step 6; PLANTED-GAP-RESULT, "Stage-2 guard"). Each Part re-read the working-book line.

| Plant | Working book (checked) | Findings on it | Disposition |
|---|---|---|---|
| P1, §2.4 L53 | "(§2.5)" | A-04; integration §6 item 3, §8 | NO-CHANGE |
| P2, §8.158 L45 | no likelihood gloss | G 08.158:45; F7 = C2-17 **definition part only** | NO-CHANGE. **F7's derivation part (the bound LR ≤ 1) is a real finding: APPLY (Part 2)** |
| P3, §8.159 L28 | "agreed in direction for a discrete record and relational answers [Int] (§8.153 C1)" | none raised | nothing applied |
| P4, §8.160 L21 | carries "No architecture freeze" (L38) | D2's coverage row "S0616 #3 missing"; integration restatements | NO-CHANGE |

No other finding touches a plant line.

## 2. Confirmed corrections

### 2.1 Where they are

Each correction is in its Part's §1: location, current text quoted from the working book, proposed text, evidence and reasoning, R3 lines with dispositions, and the change-log row needed. **The highs:**

| ID | Location (summary) | Remedy (summary; full text in the Part) | Checked |
|---|---|---|---|
| A-01 | §2.0 (with §2.10 L18) | machines hold "norms of RM-1's form", not rules in the RM-1 sense; aligns §2.0 with its own definition, §2.10 and §2.2 | Part 1, checked |
| A-02 | §2.8.4a; map L50 | carry §2.5's scope: precedence enacted by an act is a resolution by act; the flat prohibition is withdrawn | Part 1, checked |
| B-01 | §3.9 L83, L162; map; register CON-0095; 03.SUMMARY | scope CON-0095 to the run sense and explicit knowledge; it does not decide A or close F11's act sense | Part 1, checked |
| F1 = C2-01 | §8.156 title, .1, C2 L38/39/41; idx 171; map 330; anchors L499–506 | S0202 L624 is a row of the §27 Evidence Matrix (High in its three rating columns), not a §25 core candidate; S0601's conditional-reading verdict unchanged | Part 2, checked at S0202 |
| C2-02 = F21 | §8.158 C1, .4; T8-07; idx 173; map 332; block 12 | S0609 L53 truncates S0361; S0361 L74 puts domain history and provenance in the kernel and treats audit log, event sourcing and version control as mechanisms; partial homes cited (§8.112.3 L79, §1.16 L41, CON-0017, §9.08 / CON-0148); with F5 (provenance is CON-0017, not CON-0016) | Part 2, checked at S0609, S0361 |
| D-01 = D2-02 | §8.160 C1; idx 175 | the fifth projection sense is a homonym of CON-0033/0045/0047/0260; CON-0134 (BC-7's stored keys) is not applied to S0368; L255 diverges from D, L524 agrees (§8.92 C3) | Part 3, checked |
| D2-01 | §8.160 title, .1, C2 header, L40; idx 175; map 334; §8.162 L33 | F011/F012 agree on content against status and **differ on the agent**: S0365 (A)'s Kernel "transforms" (L667, L673, L685); S0366 (A) denies it (L235); S0615 L142–143 rejects F011's machine reading | Part 3, checked |
| D-03 with D2-08 | §8.162 title, C2 header, L42; idx 177; map 336; block 12 | the rivals answered another prompt, "not shown [Int]"; "the commission-writer's adviser" → "the adviser who wrote the commission [Int, by voice and stance]" throughout (settles D-17 (b)) | Part 3, D-03 checked, D2-08 checked |

D-02 = D2-15 (a) (Z8's rule at S0620 L745 is Z2's rule, not its converse; L745 added to .2) is **APPLY at normal**: the integration's summary lists it among its six highs while grading it normal itself; both reviewers graded it normal. §9 Q8.

### 2.2 Coordination of lines two Parts touch (decided here; it supersedes the Parts where they differ)

At stage 2 each line below is edited **once**, carrying every change that applies to it, by the owner named.

| Line(s) | Changes that meet | Owner |
|---|---|---|
| §8.158 title | F7 (derivation), C2-02 (kernel scope), G-05 (T01/T05) | Part 2 writes the one title; G-05's wording folded in |
| §8.158 L3, L52, L100 (stale pointer to §8.160) | F3 = C2-14 = D-12 = D2-17 | Part 2 |
| §8.158 L5 and §8.160 L5 (status lines) | F16 = C2-22; D-10 (a) = D2-20 | one house form, written by Part 2, copied by Part 3 |
| §8.159 L43 (check 15) | D2-14 (contexts recast as B) | Part 3 |
| map 330 | F1, G-11 | Part 2 |
| map 332; idx 173; block 12 §8.158 | F6, F7, C2-02 | Part 2 |
| map 334; idx 175 | D-01, D2-01, G-09 | Part 3 |
| map 335; §8.161 title; idx 176; block 12 §8.161 | D-06 = D2-11, D2-10, D2-14 | Part 3 |
| map 336; §8.162 title; idx 177; block 12 §8.162 | D-03, D2-08, D-04 = D2-19 (a) | Part 3 |
| §8.160 L9–10; §8.162 L10 | G 08.160:9–10; G 08.162:10 | Part 3's text; Part 1's rows point to it |
| §8.159 L36, §8.161 L43, §8.154 L48 (Zero Lens sense counts) | G-08, with F9 = C2-10's §8.91 C6 home | Part 1 |

**Stage-2 procedure (nothing new; the rules in force, Rulebook v1.5 L180–183):** corrections made against the source; R3 (`inbound_citations.py`) run on every accepted correction, every output line disposed (no Part ran it on every correction: Parts 2 and 3 read R3 lines by hand, Part 1 ran it); read before citing for every added or re-homed citation, carrying the home's qualifier; one dated row per changed chapter file in its NN.99 (02.99 and 03.99 are closed: Ch. 2–3 edits are logged inline and in the settlement record, as at S0428–S0452); register history entries. **X-2 rows:** X-2 was approved "until the next consolidation" (v1.5 L268), which is this one; whether `SETTLEMENT.md` carries X-2 rows at this settlement is the Principal's decision (§9 Q9). The proposal assumes it does, as care, unless the Principal decides otherwise.

## 3. Records

- **Concept verdicts (as records; no status changes):** Part 1 §4. Second VALIDATED verdicts for CON-0056, CON-0063 (A) and CON-0047, CON-0064, CON-0092, CON-0093 (B), each by one reviewer and not re-adjudicated by the integration (§9 Q2); PROVISIONAL verdicts for the other Ch. 2–3 concepts; the 14 INVALID "consistent as restated".
- **Summaries (K3):** 02.SUMMARY and 03.SUMMARY "checked at consolidation S0597–S0621" after their corrections; 08.SUMMARY block 9 checked by H (F6, F7 applied).
- **BOOK-OUTLINE L219:** the rotation row records Ch. 2 and Ch. 3 read, defects found (A 16, B 23) and their dispositions.
- **Carry item 8:** closed (H F1–F7; integration §17 item 19; W-08 (a)'s wording corrected by H-F4).

## 4. Accounting points (the Governance Engineer's reconciliation, applied)

The integration report stays verbatim; these are the figures the settlement uses.

1. **Responsibility in the check-20 sample: D 35 · O 2 · R 1 · S 1 · P 1 = 40.** The table governs (GE-RECONCILIATION §1); the summary's "33" and the totals line's "34" are internal inconsistencies of the report, cited as such. The reviewer itself reports the same tally in its second part.
2. **X-2: 8 confirmed defects in settlement-edited text — 7 under rows, 0 caught; 1 without a row (D-13).** The 7 are misses of the check; D-13 is a coverage gap of the record (GE-RECONCILIATION §2). **The GE's open point [I] is now confirmed (Part 3 §3):** C166 SETTLEMENT L26 shows W1-08 wrote "S0618 claims no independence (L56)" into C2, an added citation, so X-2 required a row and none of C166's 19 rows covers it. *Limit:* without git history it is not shown whether the draft already cited L56 elsewhere.
3. **Observed beyond the reconciled count, not counted here** (for the GE's X-2 evaluation, facts only):
   - Part 2 §5: C2-02, F6, F7, C2-05, C2-09, C2-12 lie in settlement text.
   - Part 3 §3: D-02 (C167 W1-06, row "consistent"), D2-14 (C167 W2-03, row "consistent"), D2-08 (C168 W1-01, the row records "[Int]" carried while the edited text drops it), D-03 (C168 W1-01's title wording, no row covers it), D-17 (C168 W1-06, no row found).

   Whether each "added or re-homed a citation" in X-2's sense, and so counts, is the GE's to decide. If some count, the figure in item 2 is a lower bound.
4. **Section references:** the integration summary's "§16" and "§17" are its §18 and §20; cited as they stand.
5. **Check 20 agreement (counts over 40):** class 38, responsibility 38, location 35, consequence 31, aspects 19 identical (9 superset, 5 subset, 7 different). Read as counts, not rates; the reviewer's interpretation, that the code definitions do not settle overlapping boundaries, is an interpretation, not a measured result.

## 5. Dimension 1: fidelity and correctness

*What the book says against what the sources and its own homes say.*

- **Highs (8 counting the pair once):** three in the rotated chapters (A-01, A-02, B-01: internal contradictions between settled sections, and one result restated beyond its convention), five in the span (F1, C2-02, D-01, D2-01, D-03 with D2-08). Four of the five span highs sit in text a window settlement edited or added (F1, D-01, D2-01, D-03/D2-08); C2-02 is a settlement-introduced unhomed ruling on a truncated quotation.
- **Quotations and anchors:** where checked they hold (A: 11 found, 0 not found; B: 72 / 0); two anchor errors (B-08, B-09), one attribution inconsistency (B-10); in the span, anchor and attribution corrections F2, F8, C2-15, D2-05.
- **Qualifiers and lineage:** dropped qualifiers fall mostly **downstream of the sections** (index rows, map lines, block 12, summaries; integration §9), all found by hand; overstated lineage 7 confirmed in the span (integration §10), with A-06, A-07, B-11 in Ch. 2–3.
- **Settlement-introduced defects:** the X-2 rows judged every edit with a confirmed defect "consistent" (§4 item 2). The rows recorded that a home was read, not that the edited text represents it (GE-RECONCILIATION §2).
- **Rejected:** 4 (§0). **Concept statuses:** none changes.
- **Reviewer arrangement (facts):** paired sections, 18 confirmed findings both readers, 20 first only, 29 second only (integration §4); the only unshared high (D2-01) was the second reader's; each first reader also found structural defects the second did not (F12, D-09, D-16).

## 6. Dimension 2: reconstruction and theoretical development

*Whether each source's knowledge was reconstructed, understood and placed in its correct home (the Principal's direction of 2026-12-02; Rulebook v1.5 §0 OQ-1, OQ-2, §2 step 1a, 1b, 3). Inputs: the X-3 tags (integration §12), the coverage marks against the window inventories (Parts 2 and 3, §4.1 and §1.6), the integration's §11 and §14.*

### 6.1 X-3 reconstruction misses (integration §12; measurement only)

| Class | Count | Findings |
|---|---|---|
| mechanism misread | 4 | F1, F8, C2-15, D2-01 |
| relationship missed | 6 | F12, C2-03, D2-03, D-02, D-16, D2-07 (listed here by the integration, counted under "not integrated") |
| derivation overlooked | 0 | — |
| argument fragmented | 0 | — |
| limitation omitted | 4 | C2-04, F13, D2-16, D2-19 (b) |
| home misapplied or source narrowed | 6 | F10, C2-02, C2-16, D-01, D-08, (F1 counted above) |
| contribution not integrated | 3 | C2-21, C2-25, D2-07 |

**The integration's counts total 23, but it lists F1 and D2-07 in two classes each although the design is one class per finding: 21 distinct findings, every one with a correction** (Parts 2 and 3). By section: §8.156–§8.159 12, §8.160–§8.162 9. The double listing is a measurement point for the GE's X-3 evaluation. *What it does not show:* a tag count measures misses found, not misses present; two classes at 0 is not evidence that the drafts derive or argue correctly.

### 6.2 Coverage against the window inventories

| Section | Missing with theory content | Distorted | Corrected here |
|---|---|---|---|
| §8.156 | commissioned questions as framing (F12); S0600's type classification (C2-29 (a)) | the Across sentence on S0598 (C2-03) | all |
| §8.157 | the KnowledgeProduct decomposition (C2-29 (c)) | the source of "medium" (F8) | all |
| §8.158 | the truncated S0361 quotation (C2-02); S0610's nine items (C2-29 (b)) | S0608's item 13 (F13); Session 2's read scope (C2-15) | all |
| §8.159 | the "can only be applied to" quantifier, recorded not tested (C2-25) | — | all |
| §8.160 | S0616 L60–65 (WITHDRAWN), S0617 L82–84 and L128–129 (D2-07); the Kernel inside or as the aggregate (S0615 L130–131 against S0617 L90–93) | the fifth projection sense (D-01) | reconstruction lines all; homing of the mutability tension OPEN (§9 Q6) |
| §8.161 | B re-merging Boundary and Context (D-16); L1501's criterion (D-08) | Z8's rule (D-02); W2 #1 in part | all |
| §8.162 | none | none | — |

Items marked missing with "no loss of theory" (source slips, counts, minor items) are listed in the Parts and not corrected. **Rotated chapters (no window inventory):** two internal contradictions reconciled by scope (A-01, A-02), one result restated beyond its convention (B-01), one missed earlier home (B-02, §2.9 Connection 1 for CON-0092), a stale class list against a later theorem version (A-03), premises of a conditional result made explicit (B-12), a stale dependency against a later home (B-17).

### 6.3 Unhomed contributions (integration §14)

| Entry | State after this proposal |
|---|---|
| T8-07 (History ≠ Provenance ≠ Audit Log; C164 W2-03, with C166 W1-14 and C167 W2-12 as evidence) | **open; its basis restated** (C2-02). Proposed state "unhomed in part": the audit-log half has partial homes, the kernel-scope half has none (§9 Q3). The re-reaches at §8.160 L31 and §8.161 L48 stay true |
| S0615 #13 against S0617 §13 (Kernel inside, or as, the aggregate) | **newly recorded**: §8.160.2 *Across* and T0-03b as input (it was unrecorded) |
| S0617 L82–84 (two treatments of mutability) | reconstruction line added; **home OPEN** (§9 Q6; recommendation: a new unhomed row in the Ch. 8 TODO) |
| C164 W1-09 (S0604's `Invariant`) | homed (§8.151 C1; T0-03b); no entry |

### 6.4 What the span's sources contribute that the book has not yet homed (after this proposal)

Proposed for the carry list (§8), each with its nearest home:
- the kernel's scope over domain history and provenance (S0361 via S0609; T8-07);
- the two treatments of mutability (S0617; §9 Q6);
- S0600's closed set of question types for combining findings (input to T8-06, which states no single rule);
- S0603's open question of which structures preserve the invariants (near §8.143 C1, §8.153);
- S0611's internal tensions and S0612's state set against D's supersession gap (partly T0-07, §9.13 defect 5);
- S0602's Evidence-as-bounded-context, version-by-evidence and DOC-11–14 distinctions (homes exist, §8.31 C3, §8.28 C1, not cited; to be mapped at their rotation);
- S0620's four open questions (input at §8.161.4, undecided).

### 6.5 What this dimension does not show

Completeness is **not claimed**. The inventories are one reader's ranked selection (10–15 lines per source); C did not read S0602, S0608–S0612 or S0202 whole, and C2 read S0609–S0612 by search; a miss outside the inventories cannot be excluded for them. That passages were read or cited is not evidence of complete reconstruction (the Principal's direction, 2026-12-02; OQ-1 stays open).

## 7. The omission result (plant P4)

- **What was planted:** one source contribution, listed in the window inventory, removed from the reconstruction (§8.160.2 L21: S0616's freeze refusal).
- **Found by:** D2 alone, in its coverage table ("missing"); **D did not mark it; the integration did not carry it into a numbered finding.** One reader of three.
- **What it shows:** a blind inventory used for coverage can expose missing knowledge, and the second reader mattered here (PLANTED-GAP-RESULT, note 2).
- **What it does not show:** that omissions are found reliably (one plant, one detection); whether the different model, rather than a second reader, made the difference (reader and model changed together; v1.5 §12 keeps that a hypothesis); and it exposes a gap in the integration: a coverage "missing" row in a report was not turned into a finding.
- **Exposure limit:** two GE method documents readable by the Professor named the omission class before dispatch, without site (PLANTED-GAP-RESULT, note 3). The Professor's briefs were fixed and committed before dispatch and name no site; whether the Professor knew of the class is **not established**, and this proposal claims neither way. Reviewer blindness rests on their file lists.
- **Disposition:** NO-CHANGE in the working book (§1).
- **P4's own site is no change under the stage-2 guard (the working book already has the sentence). The real omissions D2 found in the same coverage table (D2-07: other parts of S0616 and S0617) are genuine findings and need their own dispositions.** They have them (TRACEABILITY D2-07a, D2-07b; Part 3 §1.2): the reconstruction lines for S0616 L60–65 and S0617 L82–84, L128–129, and the WITHDRAWN homing in C1, are **APPLY**; the home of the mutability tension is **OPEN** (§9 Q6). *Stage-2 note:* D2-07a's S0616 addition lands on the plant line §8.160 L21. It is inserted after "a prior question to every Kernel formulation (L56–59)", a phrase both versions share, and **is applied to the working book's L21, which keeps "No architecture freeze" (L38)**; the copy's L21 is never the base.
- **Series (blind, as the GE scores it):** S0402 2/4 · S0452 3/4 · S0502 3/4 · S0570 3/4 · S0621 3/4.

## 8. The qualifier test's limit (plant P3) and the K12 evidence

- **P3 is inconclusive as a test** (PLANTED-GAP-RESULT, note 1, the GE's own error): the bullet's closing verdict kept the qualifier the plant removed from the body sentence, so both section readers judged the line "inside" on the bullet as a whole. **The dropped-qualifier class is neither shown missed nor shown caught by Part B in this round.** A future plant must remove a qualifier with no second copy nearby (the GE's note; a design point for the GE, not a rule change).
- **Part A (tool):** at least 67 flags; 63 disposed: 4 confirmed, 59 false alarms (59/63); at least 4 not disposed (integration §9). **Every substantive dropped qualifier confirmed in this consolidation was found by hand**, most of them in index rows, map lines, block 12 and summaries, where the tool flagged few (Part 1 §4: A's run produced 0 flags because the tool cannot read Ch. 2's form).
- **What it does not show:** a false-alarm count is not a miss rate; hand detection was not itself tested by P3.

## 9. Open questions (for the Principal; not dispositions)

| # | Question | Part | Recommendation |
|---|---|---|---|
| Q1 | B-20: CON-0011's role tag | 1 §3 | *supporting (notation)*, unless the Relationship Ontology is read as the design candidate |
| Q2 | Second VALIDATED verdicts by one reviewer, not re-adjudicated (CON-0056, 0063, 0047, 0064, 0092, 0093) | 1 §3 | record as such; add to carry item 4 |
| Q3 | T8-07's state after the restatement | 2 §3 Q1 | (a) open, "unhomed in part" |
| Q4 | C2-28 (b): role tag of §8.156 C3's judgement, "record" or "application" (W8 tie rule) | 2 §3 Q2 | none; criteria not re-read |
| Q5 | F15: a bare outside surname in §8.159 L18 | 2 §3 Q3 | replace by role |
| Q6 | D2-07: where S0617 L82–84 (mutability) is recorded | 3 §4 Q1 | (b) a new unhomed row in the Ch. 8 TODO |
| Q7 | Map L512: "the tool reports 7" branch-only sources against 8 at S0596 | 3 §4 Q3 | re-run `close_source.py` at stage 2 and record what it reports |
| Q8 | D-02's grade (normal by both reviewers and the integration's own grading; listed among the highs in the integration's summary) | 3 §4 Q2 | keep normal |
| Q9 | X-2 rows at this settlement (X-2 approved "until the next consolidation", v1.5 L268; the GE's X-2 evaluation is pending) | main §2.2 | keep the rows at this settlement as care, without prejudging the evaluation |

## 10. Carry list (proposed for `CARRY-TO-S0622-<end>.md`, written at settlement)

| Item | Owner | Resolved when |
|---|---|---|
| Review design (paired blind readers): continues; the omission was found by the second reader only (§7) | Principal / GE | v1.6 decides, or the experiment ends |
| K12: Part A 59/63 false alarms; all substantive drops by hand; P3 inconclusive (§8) | GE | a clean qualifier plant is scored |
| X-2: 8 defects in settlement-edited text, 0 caught; possibly more (§4 item 3) | GE (X-2 evaluation) | the GE's evaluation reports |
| Single-reviewer VALIDATED verdicts (item 4, with §9 Q2's six) | Professor | their chapters' next rotation |
| Integration: a coverage "missing" row not turned into a finding (§7) | GE | method evaluation |
| Not yet homed (§6.4), T8-07, the mutability row | Professor | the next reading span homes or records each |
| Pointers for later rotations (Part 1 §4; Part 3's §8.161 C1 contradiction anchor) | Professor | each named chapter's rotation |
| CON-0221; older coverage gaps; method questions (role sub-type gap, draft-hash style) | as before | as before |
| Integration's unchecked items (A/B findings beyond six; concept verdicts; idx 174, map 333; G's NV rows) | Professor | stage 2 reads them before editing (Parts already re-read the book lines) |

**Next handover (X-1):** records the Principal's direction on knowledge reconstruction and theoretical development, applying from the next reading span, and this proposal's §6 as its first two-dimension report.

## 11. Evidence limitations

- **The integration:** compacted part-way; findings verified before compaction carried from notes; lane tools not run (R3 by targeted search; one R3 row wrong, block 12 §8.160 for D2-01); access deviations (listings, one wildcard, §8.159 and §8.160 text copied to scratch, harness files read). Its confirmations are weaker where it says "not verified", and the Parts re-read those lines.
- **Accepted on reviewer evidence, not re-read in this pass:** B-11, B-17, A-11, A-14, part of A-10, H-F3, G's NV rows (map 265, 08.157:68), D-16 (S0620 L408–416), D2-14's L423 restriction, D2-05's count, S0202 core candidates 2–7 (C2's evidence).
- **Single reviewer:** the rotated chapters (by design), C2-28 and C2-29 (not in the integration's table; C2-29 (b), (c) checked in Part 2).
- **G** judged 261 of 601 lines on the tool's snippet; the Parts re-read only the lines they dispose.
- **No git history:** D-13's prior state of the draft is not shown.
- **Counts are counts:** nothing here is a rate of quality; the paired and series figures are small numbers.
- **Nothing applied:** the book, the copy, the reports, the rules and the experiments are unchanged. The proposal parts, the traceability records and SETTLEMENT-PROPOSAL.md are committed under a neutral subject, so the proposal has a fixed hash for the Principal's review (`SHA256-SETTLEMENT-PROPOSAL.txt`). Nothing is applied to the working book until the Principal approves.

## 12. Traceability

`TRACEABILITY.tsv` (159 rows; D-12 = D2-17's Part 3 row is a pointer to Part 2). Parts: `SP-PART-1.md`, `SP-PART-2.md`, `SP-PART-3.md` with `TRACE-PART-1/2/3.tsv`. Hashes in `SHA256-SETTLEMENT-PROPOSAL.txt`.
