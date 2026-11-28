> **Governance Engineer's note (2026-11-28).**
> - **What this is:** C6, approved by the Principal on 2026-11-28 (decision record, "efficiency package approved"). The report is descriptive only and has no authority (R1–R5; proposal C6).
> - **Who produced it:** a GE-commissioned helper, which used seven parallel coders, all the same model, so the coding is not independent and no agreement between coders was measured. 154 of 919 matches are marked uncertain.
> - **GE verification:** four cited cases were spot-checked against the book (§8.82 L83, §8.100 L45, §8.108 L53, §8.111 L53) and match the citations.
> - **Access:** one coder ran a line count with a `*.md` wildcard inside single review folders; contents were not shown or used. This is recorded in `00-access/ACCESS-RECORD.md`.

C6 DRIFT AND ABSORPTION REPORT (descriptive)

*For the Governance Engineer. Approved as C6 by the Principal. 2026-11-28. Labels: [V] read in a file; [I] interpretation; [U] unknown.*

## 1. Scope and coverage
- Windows C89–C117: 28 windows coded completely. C107 has no STEP1-INVENTORY.md (it has STEP1-INVENTORY-A/-B under the window-size trial) and is skipped, as instructed [V: folder listing].
- Book sections §8.82–§8.111 (no §8.99, which is the change log) were read as they are on disk. The sections carry edits made after settlement (later R3 notes, consolidation D-/E-/C-/W- edits), so the coding describes today's text, not the text at settlement [V: e.g. §8.111 L13, L30; 08.00-index L119–L126].
- Early group: C89–C102 (14 windows). Late group: C103–C117 (14 windows; C107 skipped, so C103–C106 and C108–C117).
- The coding was done by seven parallel coders. Each read a fixed brief, `c6/BRIEF.md`, and wrote one file per window, `c6/W-C<n>.md`, in the scratchpad. I designed the method, read the C117 inventory and §8.111 in full to calibrate it, spot-checked the coders' case lines, and aggregated the counts. Coders were all the same model under one brief. That is not independent coding: no inter-coder agreement was measured.

## 2. Method and matching rules
- **Eligible items:** inventory items the inventory itself frames as a claim, distinction, finding or candidate the source makes about the kernel, theory or model, plus [I] judgement lines that state a theory-relevant distinction. Skipped: lineage, reported state and figures, source defects, items the inventory itself calls a restatement, and method and question lists. Skip counts by reason are in each W-file header.
- **Placement in the settled section:** claim (Cn) / one-line (§8.xx.3 list, with its disposition word) / coverage-only / absent. "Absent" was declared only after a grep for the source line numbers and key words.
- **Restatement in the book:**
  - R-explicit: "again", "as §8.xx", "the same as", "a second occurrence".
  - R-home: mapped to a settled home with agree / agree in form.
  - R-none: open, conflicting, no counterpart, or in part.
- **Register:** a targeted grep of CONCEPT-REGISTER.tsv for a plausible CON-id.
- **Types:**
  - (a) the inventory flags novelty or centrality, and the book files the item as R-explicit or R-home;
  - (b) the inventory sees a refinement, and the book files a plain restatement without it;
  - (c) absent;
  - (d) a distinction the reviewer marked critical or high: d-draft if it was missing or misstated in the draft and repaired on disk; d-settled if it is still missing on disk. The reports use the severities critical / high / normal; "important" is read as high.
- **Uncertain matches** are marked UNCERTAIN row by row: early 3–6 per window, late 3–9.
- **Known divergence between coders [V: hand-back notes and W-file Notes]:**
  - The C114–C117 coder counted the book's "Not a new concept" label on a claim as R-explicit. The other coders counted it as R-home.
  - **For comparison I therefore use R-explicit + R-home combined ("filed as restatement").** That figure is robust to the divergence.
  - Type (a) needs either code, so it is not affected.
- **Unit difference in d-draft:** some coders counted affected items, others counted findings. d-draft is therefore only a per-window presence indicator.

## 3. Table per window
Columns: rows = eligible items coded; cl / 1L / cov / abs = placement; a / b / c = types; dD / dS = d-draft / d-settled; R = R-explicit + R-home; Rn = R-none; nov = items with an explicit novelty flag; hi = high or critical findings at settlement. Source: each `c6/W-C<n>.md` header [V].

| W | rows | cl | 1L | cov | abs | a | b | c | dD | dS | R | Rn | nov | hi |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| C89 | 31 | 13 | 10 | 2 | 6 | 1 | 4 | 6 | 7 | 0 | 22 | 3 | 1 | 7 |
| C90 | 27 | 17 | 3 | 3 | 4 | 1 | 0 | 4 | 5 | 0 | 13 | 10 | 1 | 5 |
| C91 | 26 | 11 | 8 | 4 | 3 | 1 | 1 | 3 | 6 | 0 | 15 | 8 | 2 | 6 |
| C92 | 19 | 7 | 6 | 6 | 0 | 1 | 1 | 0 | 4 | 0 | 11 | 8 | 1 | 4 |
| C93 | 28 | 16 | 6 | 2 | 4 | 3 | 2 | 4 | 4 | 0 | 15 | 9 | 5 | 4 |
| C94 | 34 | 8 | 12 | 11 | 3 | 2 | 2 | 3 | 4 | 0 | 19 | 12 | 0 | 4 |
| C95 | 22 | 11 | 9 | 1 | 1 | 1 | 1 | 1 | 8 | 0 | 9 | 12 | 1 | 8 |
| C96 | 20 | 12 | 6 | 1 | 1 | 3 | 1 | 1 | 2 | 0 | 15 | 4 | 3 | 2 |
| C97 | 19 | 12 | 0 | 5 | 2 | 2 | 0 | 2 | 6 | 1? | 12 | 5 | 3 | 5 |
| C98 | 24 | 13 | 0 | 11 | 0 | 5 | 2 | 0 | 5 | 0 | 20 | 4 | 6 | 7 |
| C99 | 17 | 10 | 0 | 6 | 1 | 2 | 2 | 1 | 4 | 0 | 12 | 4 | 3 | 5 |
| C100 | 17 | 12 | 0 | 5 | 0 | 0 | 2 | 0 | 4 | 0 | 16 | 1 | 0 | 4 |
| C101 | 24 | 18 | 0 | 6 | 0 | 0 | 0 | 0 | 6 | 0 | 17 | 7 | 0 | 4 |
| C102 | 25 | 16 | 0 | 9 | 0 | 1 | 0 | 0 | 5 | 0 | 18 | 7 | 0 | 4 |
| C103 | 31 | 21 | 0 | 10 | 0 | 1 | 1 | 0 | 7 | 0 | 28 | 3 | 1 | 3 |
| C104 | 33 | 24 | 0 | 6 | 3 | 3 | 1 | 3 | 8 | 0 | 21 | 9 | 4 | 6 |
| C105 | 29 | 15 | 0 | 14 | 0 | 3 | 2 | 0 | 6 | 0 | 25 | 4 | 6 | 6 |
| C106 | 55 | 35 | 0 | 10 | 10 | 4 | 2 | 10 | 6 | 0 | 31 | 14 | 5 | 6 |
| C108 | 15 | 9 | 0 | 6 | 0 | 1 | 1 | 0 | 5 | 0 | 10 | 5 | 1 | 5 |
| C109 | 46 | 30 | 0 | 12 | 4 | 4 | 1 | 4 | 5 | 0 | 30 | 12 | 4 | 6 |
| C110 | 20 | 9 | 0 | 10 | 1 | 1 | 2 | 1 | 5 | 0 | 10 | 10 | 1 | 5 |
| C111 | 58 | 43 | 0 | 11 | 4 | 3 | 0 | 4 | 8 | 0 | 25 | 33 | 1 | 8 |
| C112 | 47 | 6 | 37 | 4 | 0 | 2 | 2 | 0 | 6 | 0 | 29 | 18 | 5 | 6 |
| C113 | 60 | 8 | 44 | 5 | 3 | 6 | 2 | 3 | 4 | 0 | 29 | 31 | 5 | 4 |
| C114 | 60 | 7 | 40 | 8 | 5 | 5 | 2 | 5 | 4 | 0 | 34 | 26 | 5 | 4 |
| C115 | 58 | 7 | 40 | 9 | 2 | 1 | 2 | 2 | 5 | 0 | 31 | 27 | 5 | 5 |
| C116 | 34 | 10 | 18 | 5 | 1 | 2 | 2 | 1 | 6 | 0 | 22 | 12 | 3 | 6 |
| C117 | 40 | 13 | 20 | 4 | 3 | 2 | 1 | 3 | 3 | 0 | 26 | 14 | 4 | 3 |

Notes:
- Placement sums can differ by one or two from the row count, because a few rows were split by part.
- C97's dS is one partial, UNCERTAIN case (W-04, "epistemic memory").
- C115 has 1 critical and 4 high findings.
- C102's report summary says 3 high, but its table has 4 [V per coder].
- C109's settlement says 6 high, but its disposition table marks 5 [V per coder].

## 4. Early against late (descriptive; no significance claims)

| Measure | Early C89–C102 | Late C103–C117 | of which C112–C117 (W8) |
|---|---|---|---|
| windows / eligible rows | 14 / 333 (23.8 per window) | 14 / 586 (41.9) | 6 / 299 (49.8) |
| placement: claim / one-line / coverage-only / absent | 53% / 18% / 22% / 7.5% | 40% / 34% / 19% / 6.1% | 17% / 67% / 12% / 4.7% |
| type (a) per item / per window | 6.9% / 1.6 | 6.5% / 2.7 | 6.0% / 3.0 |
| type (b) per item / per window | 5.4% / 1.3 | 3.6% / 1.5 | 3.7% / 1.8 |
| type (c) per item / per window | 7.5% / 1.8 | 6.1% / 2.6 | 4.7% / 2.3 |
| filed as restatement (R-x + R-h) / R-none | 64% / 28% | 60% / 37% | 57% / 43% |
| novelty-flagged items: total; filed as restatement; R-none; absent | 26; 20 (77%); 5; 1 | 50; 31 (62%); 19; 2 | — |
| register home found (any CON-id in row) | 44% | 38% | — |
| d-settled | 1 (C97, partial, uncertain) | 0 | 0 |

[I] What the numbers show:
- **Per inventory item, the late windows do not show a higher rate** of inventory-new items filed as restatement (a), of refinements filed as plain restatement (b), or of drops (c). Each per-item rate is equal or lower in the late group.
- **The share of explicitly novelty-flagged items the book files as restatement is lower late** (62% against 77%). The share filed as open, conflicting, no counterpart or in part (R-none) is higher late (37% against 28% of all rows).
- **Per window, counts of (a) and (c) are higher late.** That follows the larger inventories and the multi-source windows, not a higher rate.
- **What changes clearly is the form of absorption, not its rate.** From C112, with W8 role tags, two-thirds of eligible items become one-line items with a home and a disposition word, where earlier (C97–C111) they sat inside claims or in coverage lines. A one-line "agree" carries less of an item's internal structure than a claim does. Most type-(b) cases, early and late, have the same shape: a multi-part split reduced to its nearest home. Examples are C93-S0361-3, C98-S0367-22, C99-S0368-03, C109-S0395-4 and C116-S0425-2.
- **Every window had critical or high findings that repaired the draft (d-draft).** Absorption on disk therefore depends partly on step 2. Items that entered the book only through the reviewer's coverage list or "(W, step 1)" tags occur in nearly every window, early and late (see the W-files' "via-W-step1" lines).

## 5. Cases by type
The full list, with ids and line references, is in Appendix A. In brief:
- **(a) 61 cases** (early 23, late 38). Most rest on "central" / "main" / "candidate" framings and are marked UNCERTAIN. The clearest:
  - C114-S0410-1: "first occurrence" against "The pattern is the book's already" (§8.108 L53);
  - C117-S0426-12a: "a major conceptual extension" against "agree in form" (§8.111 L53);
  - C106-S0380-7: the source's "New act type" against "Not a new act type (W-01)" (§8.100 L45), a correction of an unchecked source claim;
  - C89-S0353-1: "central claim" against "restate S0349 … agreement" (§8.82 L83).
- **(b) 39 cases** (early 18, late 21), the majority UNCERTAIN, because the cited home (e.g. §8.69 C5, §8.76 C4, §8.80 C2) was outside the access list and may carry the refinement.
- **(c) 61 cases** (early 25, late 36). C106 alone has 10, six of them procedural rules from S0381. C111-S0400-2 was the only explicit novelty item of its window ("temporal extension of INV-ATTR-1/2") and is absent.
- **(d)**
  - d-settled: one partial, uncertain case (C97 W-04).
  - d-draft: present in all 28 windows. One later change of a repair: C110 W-04's repair was itself replaced at a consolidation (§8.104 L64).

## 6. Limits of comparability
1. **Inventory format changed over time** [V: STEP1 files; coder notes].
   - C89–C96: numbered per source, with [I] marks; novelty words rare.
   - From about C97: ranked items ("most important first"), separate tension, defect and open-question blocks.
   - From C112: W8 role tags. The reviewer was not allowed to open ROLE-CLASSIFICATION-PROPOSAL.md and used its own labels [V: C117 STEP1 L3].
   - Late inventories are longer: 47–95 raw items against 18–45 early.
   - Explicit novelty words are scarce throughout (26 and 50 flagged items). Type (a) therefore rests largely on centrality framings, or on the source's own labels relayed by the inventory: "candidate", F-1..F-6, "genuinely new content" in a lineage note.
2. **The book's format changed.**
   - One-line lists existed in C89–C96, were absent in C97–C111, and returned as the W8 form from C112.
   - The "Not a new concept" label per claim is near-universal.
   - Placement shares are therefore not comparable across the groups.
3. **Window size and source kinds differ.**
   - Early windows are mostly one or two sources: adviser replies, AI-session answers to commissions, and governance and completion records.
   - Late windows run to four to six sources, and include book extractions (C111–C117), lens suites, a research dossier and an extraction prompt.
   - C94 contains a byte-duplicate (S0362 = part of S0361), which inflates its coverage-only and restatement counts.
4. **The theory matured.**
   - Later sections have more settled homes to map to: U2, T9-20, §9.18, the warrant fork and the joint-evidence topic.
   - A lower R-none share early can reflect fewer homes, not a stricter bar. The two cannot be separated here.
5. **Vocabulary changed:** role tags, one-voice / lineage counting (§8.33 C3), and "in part" read as R-none.
6. **The matching is judgement.**
   - It is by seven coders of the same model, with no agreement check.
   - 154 uncertain matches out of 919 rows (sum of the "uncertain matches" counts).
   - Coders could not open cited sections, so several (b) calls are [U].
   - The R-explicit / R-home split is coder-dependent (§2).
7. **The text on disk includes later edits**, so the "settled" text is not the text at settlement.
8. **The early/late cut at C102/C103 is the commission's.** The date 26 October is not mapped to a window here [U].

## 7. Statement of non-authority
This report is descriptive only.
- It does not establish saturation of the corpus.
- It does not certify the reliability of the extraction or review.
- It does not show that "no new concept since 26 October" is right or wrong.
- It authorizes no reduction in reading, coverage or review.
- It recommends no change to any rule, and it assigns nothing.

The counts are one coding by one method and support only the observations in §4, within the limits in §6.

## 8. Access and conduct
- **Repository:** nothing in it was edited.
- **Corpus:** no corpus source was opened.
- **Commands:** no git command, no recursive search and no outside service.
- **One deviation (reported by a coder) [V: hand-back]:** the C114–C117 coder ran `wc -l` with a `*.md` glob inside single review folders. That counted the lines of BRIEF-W-STEP1/2, STEP8-AND-CHECKS and STOP-W01 (C115). Their content was not displayed or used.
- **Temporary copies:** coders wrote temporary copies of allowed files into the scratchpad and deleted them.
- **W-C112.md:** a coder reports that the file changed on disk after its last write. The cause is unknown [U]. The file's header is internally consistent.

## 9. Files opened
By me:
- the review folder listing and the CH8 folder listing (non-recursive);
- `06-theory/manuscript/chapter_08/08.00-index.md` (grep of rows L98–L126);
- `review/C117-S0426-S0427/STEP1-INVENTORY.md` (whole);
- `chapter_08/08.111-…md` (whole);
- `review/C90-S0356-S0357/REVIEW-REPORT.md` (L1–30) and `SETTLEMENT.md` (whole);
- `review/C89-S0353-S0355/STEP1-INVENTORY.md` (L1–60);
- `review/C117-S0426-S0427/REVIEW-REPORT.md` and `C90 REVIEW-REPORT.md` (grep for severity words);
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (whole);
- `06-theory/CONCEPT-REGISTER.tsv` (head, tail and wc only);
- `wc -c` on each window's STEP1-INVENTORY, REVIEW-REPORT and SETTLEMENT files and on the sections.

By the coders, per window C89–C106 and C108–C117:
- `STEP1-INVENTORY.md`, `REVIEW-REPORT.md` and `SETTLEMENT.md`;
- the mapped section §8.82–§8.98 and §8.100–§8.111 (§8.101 not opened);
- targeted greps on CONCEPT-REGISTER.tsv.

None of the coders opened ACCESS-DEVIATION.md or any other section.

Working files (scratchpad): `c6/BRIEF.md` and `c6/W-C89.md` … `c6/W-C117.md` (28 files).

## Appendix A. Cases by window (types a, b, c, d), as coded

*Lines are taken from each coder's Cases section in `c6/W-C<n>.md`, shortened to about 400 characters. Line references: STEP1 = the window's STEP1-INVENTORY.md; L.. after a section number = that section on disk. The full rows, with placement, disposition, register and certainty, are in the W-files.*

### W-C89
- (a) C89-S0353-1: inventory "Corrected invariant (central claim, L25–29)" [V] STEP1 L11 vs book "restate S0349 (§8.80 C2); *agreement.*" [V] §8.82 L83.
- (b) C89-S0353-3: the [I] subject/object split (STEP1 L13: session may supply the subject of the binding, never its object) is not stated in §8.82; the line range is filed as a restatement of S0349 [V] L83. [I] Lost: the split as a named distinction. UNCERTAIN: §8.80 C2 (not opened) may carry it.
- (b) C89-S0353-4: inventory adds "necessary … not sufficient for activation" [V] STEP1 L14; book [V] L83 "restate S0349; agreement". [I] Lost: the not-sufficient qualification (a human START still needed).
- (b) C89-S0353-11: inventory adds that GO-01..25 GREEN is "self-verification" and not VERIFIED [V] STEP1 L21; book [V] L87 "agreement with §8.69 C5" without the self-verification point. UNCERTAIN whether §8.69 C5 carries it.
- (b) C89-S0355-7: inventory "necessary, not sufficient: two distinct sessions can share a prompt, a context or a parent" [V] STEP1 L49; book lists the bars and "repeats the same probe" [V] L89. [I] Lost: the insufficiency of distinct-identity as independence (C4 L72 makes a different point, that the barred list is not shown as checked).
- (c) C89-S0353-12: grep "additiv", "byte", "history"-type words and S0353 L4/L76/L103: no hit [V].
- (c) C89-S0354-1, -S0355-12: grep "advisory", "assigns nothing", "no authority", "creates no": no hit [V].
- (c) C89-S0354-7: grep "can_continue", "capability ≠": no hit [V].
- (c) C89-S0354-8: grep "RED", "absence": no hit [V]. [V] REVIEW-REPORT L46 listed RED-by-absence as a minor appendix item; SETTLEMENT L28's appendix row does not name it and it is not on disk.
- (c) C89-S0355-2: S0355 L20 is quoted [V] L67, but only for the identity bar of b51dba91; the recording ≠ appointing ≠ performing distinction is not stated. UNCERTAIN.
- (d) W-01 high (withdrawn generalization in C3): draft; settled at [V] L60 "No rule … is drawn". d-draft.
- (d) W-02 high (C1 novelty overstated, homes missing): settled [V] L37 "A change over time, not a new pattern". d-draft.
- (d) W-03 high (unprovable Ded step): withdrawn [V] L48. d-draft.
- (d) W-04 high (producer passes eligibility, omitted): present [V] L70. d-draft.
- (d) W-05 high (converse "only if" misstated): present [V] L69. d-draft.
- (d) W-06 high (order of verification distorted): present [V] L79. d-draft.
- (d) W-07 high (production on a STOPPED item, omitted): present [V] L50. d-draft.

### W-C90
- (a) C90-S0357-1: inventory "**Central question** (l.5) … the Kernel is an **epistemic state-transition kernel**" [V] STEP1 L31 vs book "Both kernels have an epistemic part … Whether these are one kernel seen from two sides or two kernels is not decided in the window" [V] §8.83 L65; claim C4 ends "Not a new concept" [V] L67. [I] The book maps it to §9.18's home but leaves the identity of the two 
- (c) C90-S0356-6: grep "NLP", "L25" in the section: no hit [V].
- (c) C90-S0357-10: grep "oracle", "L528": no hit [V]; the ceiling (C5 L74) carries part of the content.
- (c) C90-S0357-15: grep "owner": only L81, which concerns S0356's ambiguity invariant, not K1/K2 [V].
- (c) C90-J2: grep "contradiction", "ambigu": hits are the second contradiction vocabulary (L22, L55) and AH-6's ambiguity (L19, L29, L34); the two levels are never distinguished [V].
- (d) W-01 high (C1 merged two vocabularies as a homonym): settled [V] L35 "an analogy, not a homonym". d-draft.
- (d) W-02 high (CON-0240 agreement inverted): settled [V] L51 "Identity: tension, not agreement". d-draft.
- (d) W-03 high (book's K1–K7 misdescribed): settled [V] L48. d-draft.
- (d) W-04 high ("no actor" INVALID): settled [V] L64, L90. d-draft.
- (d) W-05 high (epistemic vs acts contrast): settled [V] L65. d-draft.

### W-C91
- (a) C91-S0358-1: inventory "**Central distinction, admissibility vs truth**" [V] STEP1 L15 vs book "The quoted words are S0357's (L473), presented by S0358 as the user's … *Agreement between S0357 and S0358 is relay, not independence*" [V] §8.84 L30. [I] The book files the item's core sentence as a relay of S0357 (already in §8.83), not as a new distinction.
- (b) C91-S0358-9: inventory [I] "Authorization is folded into Provenance … a missing seventh dimension, or the Provenance pillar is used in two senses" [V] STEP1 L30; book "UNAUTHORIZED (S0358 L270) has no grant model behind it (§8.83 C4)" [V] L92. [I] Lost: the pillar-level framing (a missing dimension / Provenance homonym). UNCERTAIN, because "no grant model" carries part of the gist.
- (c) C91-S0358-6: grep "priorit", "L224" in §8.84: no hit [V]. The [I] split between priority order and execution order is not in the section.
- (c) C91-S0358-8: grep "monitor", "semantic inf", "L252": no hit [V].
- (c) C91-J1: grep "UNRESOLVED": only L100, which lists S0358's five states; S0359's loss of the gap state is not said [V].
- (d) W-01 high (A1 misstated "of a holder"; authority senses): settled [V] L71–72. d-draft.
- (d) W-02 high (in-kernel parser called agreement; stale pointer): settled [V] L98. d-draft.
- (d) W-03 high (two senses of "execute"): settled [V] L83. d-draft.
- (d) W-04 high (entity vs act identity): settled [V] L84. d-draft.
- (d) W-05 high (contradiction coexistence omitted): settled [V] L73. d-draft.
- (d) W-06 high (Q4 fork omitted): settled [V] L75. d-draft.

### W-C92
- (a) C92-S0360-1: inventory "**Central question (L689–697)** … fixes the Kernel's definition as derived, not primitive. 'Almost mechanically' is asserted without argument" [V] STEP1 L13 vs book "An asserted derivability (W-10) … *agreement* with §8.83 C5's 'a minimum asserted, not derived'" [V] §8.85 L73. [I] The book carries the inventory's critique but files it as agreement with an existing hom
- (b) C92-S0360-8: inventory "asks why identity should outrank history, who owns the priorities, and whether they are constitutional law, application policy or evaluation strategy … discover what a rule means and who owns it before deciding how to represent it" [V] STEP1 L20; book "Priorities and meta-rules: domain law against an implementation algorithm … the book's home is G5" [V] L75. [I] Lost:
- (d) W-01 high (C2 "the same separation"; guard misdescribed): settled [V] L42 "a rival to the book, not the same separation"; R3 on §8.84 C4 [V] §8.84 L83. d-draft.
- (d) W-02 high ("'the truth' returns to the kernel's question"): settled [V] L67, L86–87. d-draft.
- (d) W-03 high ("the same position" on kernel history): settled [V] L68. d-draft.
- (d) W-04 high (ambiguity-as-U agreement): settled [V] L58. d-draft.

### W-C93
- (a) C93-S0361-6 / C93-S0361-18: [V] inventory "Seven candidate bounded contexts" (STEP1 L32) and "CANDIDATE BOUNDED CONTEXTS until validated" (STEP1 L72) vs book "agrees with the book's method … Not a new concept." (§8.86 L35–36). [I] UNCERTAIN: "candidate" is the source's own term for the contexts, not the inventory's novelty claim.
- (a) C93-J8: [V] inventory "Part C's capability map … is the first place must-dos appear" (STEP1 L130) vs book "§9.19.8's F-min … is the book's test" (§8.86 L70). [I] UNCERTAIN: "first" describes the source's sequence, not novelty for the theory; the book does carry the necessary-not-sufficient point.
- (b) C93-S0361-3: [V] six distinct pairs with per-pair owners (STEP1 L20–26) filed as one line "agreement in direction with §8.85" (§8.86 L74). [I] Lost: the separate distinctions (constitutional rules ≠ rule engine; self-audit as a quality attribute; the five-way history/provenance/audit/event-sourcing/VCS split), except mechanism≠epistemic confidence, which C5 carries.
- (b) C93-S0361-10: [V] inventory "Priority numbers … are governance policy … Rule evaluation is the Kernel's … A rule engine may exist as infrastructure" (STEP1 L49) vs C3 quoting only L427 and filing it as F31 (§8.86 L49–51). [I] Lost: the split between rule priority (governance), rule evaluation (kernel) and rule engine (infrastructure).
- (c) C93-S0361-1: searched "god", "L14", "L16", "L703", "metaphor" in §8.86; none found.
- (c) C93-S0361-4: searched "pipeline", "L164", "L387", "Intent Candidate"; only (B)'s "interpretation ≠ adjudication ≠ execution, L726" (L34).
- (c) C93-S0361-5: searched "L281", "L285", "natural language" (only F-3 at L81), "five checks"; none.
- (c) C93-S0361-7: searched "L126", "L147", "aggregate" (hits only in C2/C4 on function vs aggregate); none.
- (d) W-01, high: [V] draft cited T10-05 for "none admitted" (REVIEW L18); settled C1 L35 now states standing and well-foundedness admitted. d-draft. [I] This concerns the book's own state, not an inventory distinction.
- (d) W-02, high: [V] draft "two halves that disagree on confidence"; settled title and C5 L67 "disagree on evidence admission … On confidence they are compatible". d-draft (C93-J5, C93-J6).
- (d) W-03, high: [V] draft presented rule governance as answered via A1; settled C3 L51 "(B) and the book share an open question". d-draft (C93-S0361-16).
- (d) W-04, high (material omission): [V] draft homed (B)'s gap at the carrier-change gate; settled C4 L59 gives one serialised step and evaluation over the record; L60 adds (A)'s self-inconsistency. d-draft (C93-J1, C93-S0361-15).

### W-C94
- (a) C94-S0363-1: [V] inventory "**Main hypothesis**" (STEP1 L49) vs book "*agreement in shape*" and "**Not a new concept.**" (§8.87 L38–39). [I] UNCERTAIN: "Main" is the inventory's ranking, not one of the brief's novelty words; the book also records a conflict for standing in general, so the item is not plain agreement.
- (a) C94-S0363-23: [V] inventory "This is the principal filter" and an [I] trivial-case refinement (STEP1 L94) vs book "That is the book's removal test with only its invariant half" (§8.87 L23, L58) and "**Not a new concept.**" (L61). [I] UNCERTAIN on (a); the inventory's refinement is carried in full (T7, T9 (i), F-min), so not type b.
- (b) C94-S0362-15: [V] inventory [I] "The 13-item output list asks for commands as well as invariants … partly guards against the trivial-model case" (STEP1 L36) vs book "§8.86 read part (C) and left named parts unused … this window adds nothing to them" (§8.87 L30). [I] Lost: the observation that the adviser's own next question already contained a must-do requirement, a positive counterpart to C
- (b) C94-J1: [V] inventory relation "Possible conflict, or two different things under one word" (STEP1 L116) vs book "recorded as source defects" (§8.87 L67). [I] Lost: the homonym reading of "verification"/"conformance". UNCERTAIN.
- (c) C94-S0363-3: searched "L122", "L130", "not part of the domain", "eight-step", "L138", "L147"; only C2's quote of L29.
- (c) C94-S0363-9: searched "L312"–"L339", "as many"; only C4's quote of L313 (states).
- (c) C94-S0363-16: searched "L611"–"L629", "membership"; none.
- (d) W-01, high: [V] draft C5 "the book's relocation test in a different form", trivial case missing (REVIEW L20); settled C5 L55–60 removal test, T7, T9 (i), F-min. d-draft.
- (d) W-02, high: [V] draft C3 "(A) reads knowledge as 'justified true belief'"; settled C3 L41–44 "named only in formulations (A) sets aside". d-draft.
- (d) W-03, high: [V] draft "(B)'s 'transitions of epistemic state' agrees with the book's model" and "single event"; settled C4 L51 class read at a cut, (A) not single-event. d-draft.
- (d) W-04, high: [V] draft tied confidence to §8.84 C3 and called Model B closest to g1; settled C4 L52 no confidence concept, Model C at least as close. d-draft.

### W-C95
- (a) C95-S0364-1: [V] inventory "**Central claim** … Admission is the *first transition* of an epistemic lifecycle" (STEP1 L13) vs book "S0364 is further evidence on F6 and T0-07, not an answer to them" and "**Not a new concept.**" (§8.88 L33, L35). [I] The book gives C1 an existing main home (§1.6 L46) and treats the central claim as evidence on two open forks.
- (b) C95-S0364-3: [V] inventory "It concerns the claim's **status, not its content** (line 28)" (STEP1 L20) vs book quoting only L20's definition under C1 (§8.88 L28) with "Not a new concept". [I] Lost: the status/content restriction of the lifecycle. UNCERTAIN, since C1 does not file the definition as a restatement as such.
- (c) C95-S0364-18e: searched "L133", "superseder", "third claim", "restore"; none in §8.88.
- (d) W-01, high: [V] draft C1 "In the book a claim has no stored state that moves" for the book as a whole; settled C1 L32–33 split within D / outside D. d-draft.
- (d) W-02, high (omission): [V] §1.6 L46 missing from draft; settled C1 L31 "The main home (W-02)". d-draft.
- (d) W-03, high: [V] rival answer inadequate; settled §8.88.4 L90 "the rival survives". d-draft.
- (d) W-04, high: [V] RECONCILED mapped to g1 "contested"; settled C2 (iii) L43 no counterpart. d-draft.
- (d) W-05, high: [V] INSUFFICIENT_EVIDENCE "corresponds" to a grade; settled C2 (i) L41, G7 open. d-draft.
- (d) W-06, high (omission): [V] CON-0211 dispute-flag home missing; settled C2 (iv) L44 with the three-way homonym. d-draft.
- (d) W-07, high: [V] draft said (B)'s L948 question "is answered in the book"; settled C5 L69 "open in the book". d-draft.
- (d) W-08, high (homonym): [V] (A)'s withdrawal mapped to withdrawal of reliance; settled C5 L70 "Object, actor and scope differ". d-draft.

### W-C96
- (a) C96-S0365-1: [V] inventory "**Central conclusion of Part A**" (STEP1 L15) vs book "(A)'s step has a counterpart … the kernel does not perform it" and "**Not a new concept.**" (§8.89 L31, L33).
- (a) C96-S0365-7: [V] inventory table "agreement, extended" (STEP1 L75) vs book "agreement in direction with S0357 and S0361's (A)" (§8.89 L82) and "the trivial case of C3 again" (L78). [I] UNCERTAIN: "extended" is a near-form of the brief's "extension" and describes (B) extending (A), not novelty for the theory.
- (a) C96-S0365-8: [V] inventory table "new in Part B" (STEP1 L76) vs book "*Agreement* with the book. The kernel decides standing, not truth" and "**Not a new concept.**" (§8.89 L56–57). [I] "new" is relative to Part A, not to the book.
- (b) C96-S0365-4: [V] inventory "Part B separates six terms: invariant, consistency boundary, event, policy, evidence, projection (L1025–1047)" (STEP1 L18) vs book carrying only the projection term as "(B)'s projection option" (§8.89 L37, L39). [I] Lost: the remaining five-way separation. UNCERTAIN: W judged "only projection matters" (REVIEW L78), and the book files the item as agreement, not res
- (c) C96-S0365-13: searched "L215", "L237", "L248", "L476", "L894", "culmination", "admission"; the "L165…" pattern only matched L1654–1658/L1656 (L48, L51, L93); "admission" hits are lineage (L5) and source-defect line L76.
- (d) W-01, high: [V] draft C2 heading "a coherence invariant the book meets by derivation" for all six parts (REVIEW L24); settled C2 L35–43 scoped to the grade, per-component lines. d-draft.
- (d) W-03, high: [V] draft C1 "Nothing in the kernel transforms a candidate; (A)'s verb has no counterpart" for the whole book; settled C1 L31 adoption act as counterpart, scoped to D. d-draft.

### W-C97
- (a) C97-S0366-09: inventory "Part 2 offers 'epistemic commitment' as the better candidate concept, explicitly 'a hypothesis'" [V] (STEP1 L28) vs book "**Not a new concept.**" and "accountability ... whose book home is CON-0150" [V] (§8.90 L35, L5). [I] The book splits the candidate into two existing readings rather than registering it.
- (a) C97-S0366-11: inventory "Part 2's new Kernel hypotheses" [V] (STEP1 L32) vs book "(B)'s L601 holds, and its L633 is answered for entries" and "**Not a new concept.**" [V] (§8.90 L59, L62). [I] The book keeps the open half (items across versions, T9-14), so the absorption is partial.
- (c) C97-S0366-15b: searched §8.90 for "overlap", "binary", "L81", "confidence"; only C3's "confidence boundedness ... has no counterpart" (L44) and Q4 "what confidence is: absent" (L72) [V]. The overlap point is not stated.
- (c) C97-S0366-15c: searched "L314", "L164", "Q1", "justification"; L44 cites L164 and says the book has no justification concept; the presupposition point is not stated [V]. UNCERTAIN.
- (c, part) C97-S0366-04: the obligation "to maintain and report" (STEP1 L18, source L49, L159) is not in §8.90 (grep "report", "L49", "L159", "L155" gave no such hit) [V]. W's report suggested CON-0150 and PL-14 as homes (REVIEW-REPORT L52) [V]; the settlement did not carry it [V].
- (d) W-01, high (C5; item 11): draft "The book holds that question open" [V] (§8.90 L99); settled answered for entries, open for items across versions (L59–L60). d-draft.
- (d) W-02, high (C1; items 01, 09): draft standing-only reading, no CON-0150, scoped to the whole book [V] (L95); settled two readings within D, CON-0150 cited (L31–L32). d-draft.
- (d) W-03, high (C4; item 07): draft "agrees in outcome" with U2 [V] (L98); settled no counterpart, relocation test refutes L219 (L51). d-draft.
- (d) W-04, high (§8.90.3; items 16a, 10): draft "open in the book too" [V] (L100); settled one-by-one mapping (L68–L76): d-draft for 16a. For epistemic memory (item 10) W's correction was "This is more than a research direction" and a link to "retraction does not delete" (§9.18.4) [V] (REVIEW-REPORT L21). The settled text still says "otherwise a research direction" and has no §9.18.4 link [V] (L7
- (d) W-05, high (C1; item 08): draft C1 rested on L143 alone; settled records "(A) against itself (W-05)" (L33). d-draft.
- via W step 1: items marked "(W, step 1)" in §8.90 are at L44 (identity uniqueness), L61 ("admitted" mixes gate status), L67 (evaluation vs reasoning) and L81 (source defects, not eligible) [V].

### W-C98
- (a) C98-S0367-02: inventory "**Central hypothesis (l.14).**" [V] (STEP1 L18) vs book "its hypothesis (L14) and status line (L16) are S0365's L1850 and L1852" [V] (§8.91 L6). [I] The book treats it as a copy of a prior source's text, filed in lineage only.
- (a) C98-S0367-26: inventory "The new research question is 'smallest domain fact' … It moves the target" [V] (STEP1 L74) vs book "Within D the smallest unit recorded is an entry (§8.90.3)" [V] (§8.91 L62). [I] The shift of target is quoted in C3 (L55) but is answered with a settled home. The "what a knowledge claim is, as an item" part stays open.
- (a, UNCERTAIN) C98-S0367-03, -10, -11: the inventory's "candidate" repeats the source's own label. The book gives "a fifth list" (L107), "as §8.89 C3 and §8.90 C4 found" (L108) and "§8.88 C5, the withdrawal homonym" (L98) [V]. They are counted as type a under the brief's literal rule, which makes this a weak signal.
- (b, UNCERTAIN) C98-S0367-04: inventory "Candidate ≠ Knowledge (expression ≠ meaning), Evidence ≠ Justification, EpistemicState ≠ Confidence. Collapsing them produces 'epistemic error'" [V] (STEP1 L21). The book says only "(A)'s own Viveka list (L66–69) is the start of (B)'s extended list" [V] (L104). What is lost: the three named splits and "expression ≠ meaning". W also judged it "absorbed into
- (b, UNCERTAIN) C98-S0367-22: inventory lists seven splits [V] (STEP1 L63). The book names only "Policy ≠ Invariant" and "State ≠ Event" and files the list as "agreement in direction with §8.89 C5" [V] (L111). What is lost: Identity≠Knowledge, Justification≠Determination, Event≠Relationship, Relationship≠Entity, History≠Event, which are not individually homed. Policy≠Invariant is carried as Open 
- (d) W-01, high (C3; item 17): the draft said "the book has just refuted it as the state" [V] (§8.91 L130). The settled text gives two readings (L58–L61). d-draft.
- (d) W-02, high (C1; item 19): the draft's "What remains" covered batching only. The settled text adds K4 and K6 (L40, L120). d-draft.
- (d) W-03, high (C5; item 08): the draft had one reading. The settled text has two (L81–L82). The settlement could not find W's §8.51 C1 quotation and the finding stands on K1 and K5–K7 [V] (SETTLEMENT L19; §8.91 L132). d-draft.
- (d) W-04, W-05, W-06, high (C6; item 28): a missing scope premise, a missing gate-refusal collapse, and "cannot be determined" contradicted by G1. All three are repaired on disk (L88–L95). d-draft. W-05's collapse is the reviewer's own step-2 observation, not an inventory item [I].
- (d) W-07, high (C2; item 24): the draft used annulment as the instance. The settled text uses revocation (L49–L50). d-draft.

### W-C99
- (a) C99-S0368-02: inventory "**P1 central claim, the six-part aggregate invariant**" [V] (STEP1 L19) vs book "*The six-part set has one origin:* the same formula is S0363 (A) L72 (§8.87 C2), S0365 (A) L199 (§8.89 C2) and S0367 (B) L916–926 (§8.91 C3), carried by the commission; counted once" [V] (§8.92 L5). [I] Neither the inventory nor the book treats it as new to the theory. The inventory call
- (a) C99-S0368-21a: inventory "[I] 'Determination' is new in P2" [V] (STEP1 L135) vs book "adds 'determination' (L1045), the commission's word (S0365 L1828) … not used" [V] (§8.92 L98). W itself withdrew the novelty in step 2: "'determination' (L1045) is the commission's word …, not new in (B)" [V] (REVIEW-REPORT L65). [I] This is an inventory-side novelty corrected by cross-source lineage, not a
- (b) C99-S0368-03: inventory "separates four things: semantic relatedness, traceability requirement, consistency requirement, and transactional atomicity requirement" [V] (STEP1 L21). The book carries only "semantic relatedness" (L35) and "**Agreement with (B)'s L708 and L712**" (L33) [V]. What is lost: traceability and consistency as distinct requirements, separate from atomicity. grep for "trac
- (b) C99-S0368-04b: inventory "Meaning and Candidate belong to an Interpretation Context. Admission and Knowledge belong to the KnowledgeOS domain" [V] (STEP1 L26). The book gives "agreement in direction" (L94) [V]. What is lost: the assignment of the chain's segments to contexts. grep "Interpretation Context" gives no hit. UNCERTAIN, because §8.86 C5's mechanism/epistemic split may carry it.
- (c) C99-S0368-21b: grep for "validity", "L1010", "L1020", "L1035" and "excludes the others" in §8.92 gave no hit [V]. The six-way evidence split and the non-exclusive status reading from (B)'s prompt are not in §8.92. [I] A near home exists in §8.91 C4 (evidence ownership/reference/provenance/acquisition) and §8.91 C2 (coexistence), but §8.92 does not cross-reference them for this prompt.
- (d) W-01, high (lineage; item 02): the commission's prescriptions were missing and the six-part set was not counted once. Repaired at L5. d-draft.
- (d) W-02, high (C4; item 04a): the draft said "no counterpart beyond the fact that a refused candidate leaves no entry" [V] (L117). The settled text says admission confers no identity within D (L62). d-draft.
- (d) W-03, high (C5; item 15): the draft gave ewdr/erst as the nearest kinds. The settled text lists three counterparts by CON-0214's cut (L71). d-draft.
- (d) W-04, high (C1; item 02): the draft took only the pairs table. The settled text adds (A)'s strongest form L154 and L211 (L35). d-draft.
- (d) W-05, high (scope; items 04a, 15, 17): the plain-language items and the headings lacked "within D". Repaired (L23–L25, L57, L76). d-draft.

### W-C100
- (a): none. [I] The inventory uses no brief-list novelty word for any item's main content. Strength phrases (STRONGLY SUPPORTED, "one of the strongest results", "major architectural fork") are the source's ratings, which the inventory reports.
- (b, UNCERTAIN) C100-S0369-04: inventory "A candidate claim is different from an admitted claim, and commitment is the transition from one to the other … P2 leaves Q1 UNRESOLVED … That conflicts with C1's rating" [V] (STEP1 L23). Book "agreement in direction with §8.89 C5 (candidate ≠ knowledge)" [V] (§8.93 L98). What is lost: commitment as the candidate→admitted transition (C1 treats who owns th
- (b, UNCERTAIN) C100-S0369-06: inventory "[I] P1 itself also says confidence is computed by the Governance Context (301) and assigned 'inside the Kernel boundary' (307). The two fit only if 'assign' means 'record'. This is a homonym." [V] (STEP1 L25). Book "(A) against itself. The kernel assigns confidence (L87) and does not compute it (L301)" [V] (§8.93 L61). The book records the tension but not
- (c, part) C100-S0369-17: W's coverage listed "item 17: deterministic assurance and the kernel's type" as MISSING [V] (REVIEW-REPORT L60). The settlement added the kernel's type (L103: "the kernel's type (L1283–1290), open") [V]. grep of §8.93 for "small enough", "verif", "too large" finds no judgement of deterministic assurance. L13 only identifies L1926 with S0367 L493 [V], which §8.91 C1 had t
- (d) W-01, high (lineage; item 03): the draft said "Two answers to one prompt … same split of outcomes by provider" [V] (L119). The settled text says (C) carries S0365's commission and its UNRESOLVED was prescribed (L13, L79). d-draft.
- (d) W-02, high (C3; item 06): the draft said "(B)'s L799 describes the opposite design" [V] (L121). The settled text gives agreement for standing and conflict for the grade (L62). d-draft.
- (d) W-03, high (C1; item 05): the draft mapped asserting to the evid producer [V] (L120). The settled text maps it to CON-0115 with no D field (L42). d-draft.
- (d) W-04, high (C4; item 13): the draft called supersession by stronger evidence a conflict and so reversed §8.88 C5 [V] (L122). The settled text gives the two-key-form agreement (L71). The consolidation S0353–S0377 E-03 later made it conditional ("**only if** the evaluation is a recorded standing act") [V] (L71). d-draft. The on-disk wording is conditional.

### W-C101
- (a) none. [V] The inventory uses no novelty word for any eligible item (STEP1 L1–97); it ranks items "most important first" (STEP1 L16), which is an importance framing, not a novelty framing. [I] With a ranking-as-centrality reading, item 1 ("most important") against book "Not a new concept" (§8.94 L41) would be a type (a) case; not counted.
- (b) none counted. [V] Refinements the inventory adds are carried at settlement: the 7-of-15 pair count (§8.94 L38), the narrowed invariant and its self-contradiction (L45), the three-sense homonym (L40), events-and-relationships (L90), WITHDRAWN/INSUFFICIENT_EVIDENCE (L90). [I] Item 8's owner-in-two-places and ESTABLISHED/UNRESOLVED tension (J7, skipped as defect) is not carried; L87 files confi
- (c) none. Searched §8.94 for "Expression", "L69", "L466", "L475", "Viveka": only the coverage line L92 (Viveka, Nyāya tables, L477–512). [I] The Expression≠Meaning≠Candidate≠Knowledge distinction (STEP1 L45) and "the Kernel works on candidates and produces knowledge" (STEP1 L47) are not named anywhere in §8.94; counted as coverage-only (item 12), UNCERTAIN.
- (d) W-01, high: [V] draft "falls since derived parts are not in 𝒮" (REVIEW-REPORT L17); settled C1 restates part by part (§8.94 L38); repaired, present. d-draft.
- (d) W-02, high (homonym): [V] draft tested the identity leg with entry identity; settled C1 uses item identity, "the homonym of §8.93 C2" (§8.94 L39). d-draft.
- (d) W-03, high: [V] draft "So history cannot be outside the kernel"; settled C3 gives two readings (§8.94 L52) and §8.94.4 rival (L100–101). d-draft for items 9 and J8.
- (d) W-04, high (attribution): [V] draft "each the Principal's decision"; settled "the Principal's decisions, and the Professor's readings and additions marked for review" (§8.94 L80, L82). d-draft, UNCERTAIN as a "distinction".

### W-C102
- (a) C102-S0371-1: inventory "**Main result:**" (STEP1 L11) vs book "Agreement with the scope of §8.94 C1" and "Not a new concept" (§8.95 L32, L35). UNCERTAIN: "Main result" is not one of the brief's novelty words; counted because the brief lets "a finding" framing qualify. [I] The source itself is a summary restating S0370, so the book's R-home is the expected filing.
- (b) none. [V] The inventory's tension J3 (VO vs derived) is carried at §8.95 L59. [I] Item 4's eight distinctions are reduced in the book to the Expression…Knowledge chain (L81) and Event/State (L85, under item 9); Mechanism ≠ Authority, Confidence ≠ Truth, Semantic agreement ≠ truth, Relation ≠ Property are not named. Not counted as (b) because the inventory lists them, it does not refine them;
- (b, not counted) C102-S0371-9: [V] inventory "Event ≠ State ≠ Relationship ≠ Determination" (STEP1 L27); book "as §8.93 C4 (one act entry is event and determination)" (§8.95 L85). [I] The book here merges two of the source's four terms for acts; this is the book's own position, not a lost inventory refinement.
- (c) none. Searched §8.95 for "Mechanism", "Confidence ≠", "Relation", "semantic agreement": only the Navya-Nyāya relations line (L91) and confidence lines (L61, L73).
- (d) W-01, high: [V] draft "D's clauses, the guards and G8" as the AdmissionContract; settled three counterparts with "(c) … *no counterpart*" (§8.95 L53). d-draft.
- (d) W-02, high (homonym "content"): [V] draft entry identity "not independent of content"; settled "Those fields are not a claim's 'semantic content'" (§8.95 L45). d-draft.
- (d) W-03, high: [V] L1208 unlabelled in draft; settled "conflicts with the book within D" (§8.95 L46). d-draft.
- (d) W-04, high (lineage: source's regrading and own formulations unchecked): [V] settled lineage records the narrowings (§8.95 L5). [V] A later R3 from C103 (§8.95 L5, "(R3, C103: corrected …)") reattributes the state list, opacity and mechanism-origin rules to S0372 (A). [I] Not a theory distinction; linked to items 8, 10, 19 as UNCERTAIN.

### W-C103
- (a) C103-S0372-A3: inventory "The source calls evidence its \"central unresolved aggregate boundary question\"" (STEP1 L14) vs book "the entity/snapshot question (L60–65): §8.95 C4" (§8.96 L87) and C4 L67 "L267 answered within D … neither containment nor a further guarantee is needed for standing", with "Not a new concept" (L70). [I] The novelty word is the source's, quoted by the inventory.
- (b) C103-S0372-A16: inventory "invariant 10 (no trace of failed candidates) leaves open how a rejected replay, or a duplicate admission attempt, can be detected" (STEP1 L33) vs book "A further occurrence of §8.91 C6's observation … (refusals are not recordable; bearing on T0-07 and G8)" (§8.96 L58). [V] grep of §8.96 for "replay" and "duplicate": no hit. [I] Lost: the concrete consequence for re
- (c) none. Searched §8.96 for "L744", "L769", "L1071", "L1075", "L1083", "L468", "L497", "L517", "L905", "provenance": only L744 in the lineage paragraph (L9). B11, B5, B17 matched by substance (UNCERTAIN).
- (d) W-01, high (homonym "admission"): [V] draft gave invariant 5 three verdicts (REVIEW-REPORT L16); settled C2 "two senses" (§8.96 L44) and invariant 5 "(a) … agreement … (b) and (c) no sufficiency gate" (L55). d-draft for A2, A5, A7.
- (d) W-02, high: [V] draft answered a different Zero case; settled "an identifier with no entry is outside Q1's and Q2's scope … no representation" (§8.96 L82, L100–101). d-draft for B12.
- (d) W-03, high (omission): [V] draft lacked decided boundaries and miscited Th2; settled "*None is per claim*" with CON-0167 (L37) and per-identity stream "cannot be the consistency boundary" (L66). d-draft for A1, A4, B1.

### W-C104
- (a) C104-S0375-1: inventory lineage "S0375's genuinely new content is the UNDETERMINED value …" (STEP1 L75) and item 1 "This adds a third value" (L45) vs book "Agreement in outcome only (W-02). CON-0127 (validated) …" (§8.97 L51). [V] The book does say "S0375 adds a third value to the prompt's binary format … and the ordering" (L51, tagged "(W, step 1)"). [I] The UNDETERMINED value is filed agai
- (a) C104-S0375-5: inventory "genuinely new content … readings A and B" (STEP1 L75) vs book mapping to settled homes, "on the book's settled reading, F-2 and F-3 are prior participation" (§8.97 L52), and "Not a new concept" (L56).
- (a) C104-S0375-9: inventory "genuinely new content … the D-i/D-ii fork" (STEP1 L75), source "the first concrete precedent" (STEP1 L53) vs book "Against S0375's 'first concrete precedent' (L97): the PO/ARB already ran a test of its own on the 'fresh' clause (S0323; §8.71 C1)" (§8.97 L53) and "the PO/ARB's; not used" (L82).
- (b) C104-S0375-4 (UNCERTAIN): inventory "[I] The act of declaring changes the facts the declaration judges" (STEP1 L48) vs book "F-2 and F-3 are prior participation on the record" (§8.97 L52). [I] The reflexive point (a declaration that adds to what it judges) is not stated; the book files F-3 under its settled participation reading.
- (c) C104-S0373-3: searched §8.97 for "smallest", "minimal", "L80", "L82" (S0373 line refs): L80/L82 hits are S0375's lines (L49, L55, L83); no S0373 minimality criterion. [V] W classed S0373 item 3 "JUSTIFIABLY EXCLUDED" (REVIEW-REPORT L44).
- (c) C104-S0374-10: searched "creates", "grant", "self-appoint", "L62" (S0374): no hit for this rule; "grant" only at L67 (fold readings).
- (c) C104-J1: searched "homonym", "boundary/bar", "bar": no statement of a kernel-boundary vs participation-bar homonym.
- (d) W-01, high (omission): [V] draft "reported, not shown (… not in this window)"; settled "So S0374 L8 is a further relay, not a new instance" (§8.97 L43). d-draft.
- (d) W-02, high: [V] draft "S0375's UNDETERMINED is that result"; settled "agreement in outcome only … which CON-0127 rules out" (§8.97 L51). d-draft.
- (d) W-03, high: [V] draft "the commission, a recorded act (A1)"; settled "*A mechanism output is not an act* … MISMATCH → STOP (GO-08); neither source applies it" (§8.97 L63). d-draft for S0374-9, S0374-13.
- (d) W-04, high (omission): [V] settled "This answers what §8.82 C3 left open" (§8.97 L71). d-draft for S0374-5 (and S0374-4, uncertain).
- (d) W-05, high (the PO/ARB's and the Principal's): [V] draft "F-1 … is knowledge, not participation"; settled "Participation in two senses, not decided here (W-05)" and "F-1 … the PO/ARB's to rule" (§8.97 L52, L89–90). d-draft for S0375-5, S0375-14.
- (d) W-06, high (the Principal's): [V] draft "already limited to process separation"; settled "Evidence for the Principal's open question … nothing is changed" (§8.97 L83). d-draft for S0375-6 (UNCERTAIN link: W-06 concerns the lane note, which uses S0375 L80's placeholder).

### W-C105
- (a) C105-S0376-2: inventory frames F-6 as a source "finding" and [I] "a real inconsistency in the model" (STEP1 L16) vs book "a consequence of the STOP homonym the book recorded (§8.78.3, against §8.72 C4), in the shape of §8.79 C5 and §8.82 C3" (§8.98 L66) [V]. The book does carry the norm conflict ("sets two of the estate's norms against each other") [V], so the type a here is weak [I].
- (a) C105-S0376-3: inventory F-3 "finding", [I] "the general rule underneath: an independence check needs a recorded identity" (STEP1 L17) vs book "A second report of §8.82 C2" and "Not a new concept" (§8.98 L58–59) [V].
- (a) C105-S0376-5: inventory F-4 "finding" (STEP1 L19) vs book "Current architecture is what is implemented (§8.28 C6)" with R3 note on §8.78 C1 (§8.98 L64) [V]. The book adds that the path is the producer's addition (W-02) [V].
- (b) C105-S0376-3: inventory (ii) "The model has no lane shape for a human-authorized amendment on a stopped item" (STEP1 L17) vs book "(ii) is §8.82 C2's second channel of authority beside lanes, not a separate point" (§8.98 L58) [V]. Lost [I]: the "on a stopped item" condition (amendment work landing while the item was STOPPED) is not carried. UNCERTAIN: §8.82 C2 was not opened (out of access),
- (b) C105-S0377-2: inventory [I] "As written it is a chain of separations, not a proved order. Read as an order, each step presupposes the one before it" (STEP1 L39) vs book "§8.78 C2's chain in another form" (§8.98 L80) and "the chain of distinctions, holding between records" (L73) [V]. Lost [I]: the separation-vs-order qualification. UNCERTAIN: §8.78 C2 not opened [U].
- (c) none. Searched the section for every item's source line numbers and key words (e.g. "AST-017", "own work", "controlled", "Communication", "runtime"); the items with no specific hit are covered only by the blanket coverage line L80 "S0377's sections 1–14, 16–21, 23–40 (L14–316): the commission's content, settled at §8.78" [V], and are counted coverage-only, UNCERTAIN.
- (d) W-01, high (C4 restated §8.82 C2 without premise, widened to "untestable"): repaired at settlement; on disk C4 is homed at §8.82 C2 with the bars-by-label premise and "as it stands at review" scope (§8.98 L58) [V]. d-draft.
- (d) W-02, high (S0377 L106 `appoint` is the producer's addition, missing): repaired; §8.98 L7, L64, L73 [V]. d-draft.
- (d) W-03, high (G-3 criterion shown on an unused path, not covered): repaired; §8.98 L65 [V]. d-draft.
- (d) W-04, high (C3 relay stated as fact; §8.73 C1 home missing): repaired; §8.98 L53, L88 [V]. d-draft.
- (d) W-05, high (re-run counted as independent information): repaired; §8.98 L45–46 [V]. d-draft.
- (d) W-06, high (E-1 refutes factor-independence, misread): repaired; §8.98 L37, L86 [V]. d-draft.

### W-C106
- (a) C106-S0380-7: inventory relays the source's "New act type, flagged" (STEP1 L50) vs book "Not a new act type (W-01) … this is the third provenance attribution in the estate" (§8.100 L45) [V]. Here the book's restatement is a correction of an unchecked source claim (SETTLEMENT L28 "a source's own novelty claim accepted unchecked") [V].
- (a) C106-S0380-9: inventory "Only the third-party use is new" (STEP1 L52) vs book "S0380 L81's narrower claim … is contradicted too: S0092's trace (§8.10 C5) was already third-party" (§8.100 L45, consolidation F-C12) [V].
- (a) C106-S0380-15 / C106-S0381-11: inventory "central point" (STEP1 L58, L73) vs book "§8.98 C5's observation again" (§8.100 L78) [V]. The book adds the adopted-layer fixture as a second instance [V].
- (b) C106-S0378-11: inventory "The model is 'authorized *with* its independence policy still absent'" (STEP1 L21) vs book "F-5 the open review-independence policy (§8.78 C5)" (§8.100 L82) [V]. Lost [I]: that the authorization act went ahead while the policy was absent (authorization not conditioned on the open policy).
- (b) C106-S0381-2: inventory [I] "Identity is defined at process level. One probe is the whole evidence." (STEP1 L64) vs book "restates §8.76 C4 and §8.97 C2" (§8.100 L71) [V]. Lost [I]: the n = 1 evidence caveat. UNCERTAIN: §8.76 C4 not opened [U].
- (c) S0378-5 (searched "L34", "write path", "transition type"); S0378-7 ("L44", "270", "GREEN"); S0378-14 ("opportunist", "L71"); S0379-9 ("L52", "lane-shape", "stopped"; only hit L83 is S0380's work-item precedent); S0381-1 ("no authority" hit L69 is §8.69 C4, not the prompt); S0381-4 ("environment", "L61"); S0381-6 ("Disclos", "L100"); S0381-8 ("L116", "begin"); S0381-9 ("fold"); S0381-10 ("fab
- (d) W-01, high: novelty of third-party attribution accepted unchecked; repaired, §8.100 L45 [V]. d-draft.
- (d) W-02, high: "§8.09 C2 again" for pool exhaustion; withdrawn, §8.100 L58 [V]. d-draft.
- (d) W-03, high: ADOPTED mapped to D's adoption, rival unrefuted; repaired as two open mappings, §8.100 L37 [V]. d-draft.
- (d) W-04, high: "agreement in form with §6.06 C4"; repaired to four senses, distinctness only, §8.100 L38 [V]. d-draft.
- (d) W-05, high: "record" unqualified; three senses, bar checkable against a document, §8.100 L5, L46 [V]. d-draft.
- (d) W-06, high: CASE 6 fixture on adopted L3 set aside; added to C5, §8.100 L77–78 [V]. d-draft.

### W-C108
- (a) C108-S0392-1: inventory "The central tension: admission versus lifecycle … The source marks this 'Unresolved'" (STEP1 L13, L18) vs book "What survives is §8.87 C4's form: within D the lifecycle question is answered by evaluation over the record, for the admitted kinds only" (§8.102 L35) and "Not a new concept" (L39) [V]. But the book also states "Within D the dilemma is open, not dissolved" 
- (b) C108-S0392-11: inventory [I] "The constitution is an explicit parameter of determinism" (STEP1 L58) vs book "Determinism and fail-closed (L284–310, L385–410): homes G1, K7 and §9.13 L53 (W); reported" (§8.102 L69) [V]. Lost [I]: the explicit statement that determinism is relative to the constitution as an input. UNCERTAIN: G1/K7 not opened [U].
- (c) none. Grep for source lines L604–L625 ("smallest sufficient boundary", owns 7/does not own 8), "consume", L896–L904, "parameter", L194 ("justification, not truth") gave no hit [V]; these are sub-parts of eligible items 2, 6, 11, 13 that are placed elsewhere, so not counted as absent items (see Notes).
- (d) W-01, high (C2 "dilemma does not arise", "supersession alone"): repaired, L35, L80 [V]. d-draft.
- (d) W-02, high ("contested" homonym re-merged): repaired, L36 [V]. d-draft.
- (d) W-03, high (G6 filed under evidence disagreement): repaired, L54 [V]. d-draft.
- (d) W-04, high (rule-conflict theory missing; "only evidence contradiction is shown"): repaired, L20, L57 [V]. d-draft.
- (d) W-05, high (lineage: S0392 between S0363 and S0364): repaired, L5, L37; R3 on §8.88 lineage (SETTLEMENT L11) [V]. d-draft.

### W-C109
- (a) C109-S0394-3: inventory [I] "the Ming rule (item 3) … [is a] new domain rule, not only 'validation'" (STEP1 L66) vs book "The naming test (S0394 L133), agreement in form … REJECTED's five senses … have a home, §8.91 C6's" and "Not a new concept" (§8.103 L34, L37) [V].
- (a) C109-S0394-7: inventory "the NOT-CREATED distinction (item 7) [is a] new domain rule" (STEP1 L66) vs book "S0394 L237 restates S0383 L125, which §8.101 C1 reads the same way" (§8.103 L35) [V]. The book's disposition is "partial agreement" (W-02), so the restatement is qualified [V].
- (a) C109-S0394-9: inventory "A new adversarial test" (STEP1 L57) vs book "a combined question set, whose name covers three of its four members; … agrees that confidence is unsolved (§8.87 C4)" (§8.103 L64), coverage only [V]. [I] The test itself gets no home; only its worked case is mapped.
- (a) C109-S0396-6: inventory relays "one of the best findings" (STEP1 L106) vs book "who may establish or change them is the owner and amend question (CON-0132; §10.3), open" (§8.103 L55) [V]. [I] Weak a: mapped to an existing open question.
- (b) C109-S0395-4: inventory lists "Four non-identities: conceptual relationship ≠ aggregate ownership; traceability ≠ transactional atomicity; historical importance ≠ aggregate membership; constitutional responsibility ≠ automatic Kernel membership" (STEP1 L76) vs book "The boundary principle (L277–279), agreement in form with K4 … not ownership in §10.3's sense" (§8.103 L45) [V]. Lost [I]: the 
- (c) S0393-7 (searched "East", "gap", "L103"); S0393-14 (searched "L296", "situational"; "Shi" appears only in the coverage list L64); S0395-6 (searched "L112", "L166", "admissib"; "truth" hits only L40 and L53, other sources); S0396-8 (searched "L303", "normaliz", "representation"). No relevant hit [V].
- (d) W-01, high (refusal list read as the must-do half): repaired, §8.103 L60 [V]. d-draft.
- (d) W-02, high (Wu full agreement): repaired to partial, L35 [V]. d-draft.
- (d) W-03, high (must-do homed at CON-0105 / §9.1 C2): repaired to §9.1 C1, CON-0188, CON-0183, L43 [V]. d-draft.
- (d) W-04, high (ceiling homed at §8.83 C3 as agreement): repaired to §8.83 C5, stronger than derived, L46 [V]. d-draft.
- (d) W-06, high (three answers to one prompt line, premise not shown): repaired at settlement, L59, L73 [V]; the repair's premise ("disagree with the adviser's own text") was itself withdrawn by an R3 note at C110 (W-13), conclusion kept (L22, L59, L73) [V]. Still d-draft, not d-settled [I].

### W-C110
- (a, UNCERTAIN) C110-S0397-3: inventory quotes "a much stronger definition" (STEP1 L30) and ranks it third [V]; book only "V3 … S0396, read at §8.103 C3; not re-read beyond C1–C2" (§8.104 L80) [V]. [I] No novelty word from the brief's list; counted only because the inventory relays a strength claim. The register has a matching home, CON-0100 "kernel = preservation with refusal ∧ required capabili
- (b, UNCERTAIN) C110-S0397-2: inventory splits "What is knowledge really?" from "What may the system authoritatively record" (L23) [V]; §8.104 does not carry the split and defers V3 to §8.103 C3 (L80). Whether §8.103 C3 carries it is [U] (not opened).
- (b, UNCERTAIN) C110-J1: the [I] necessary-not-sufficient point (refusal alone is satisfied by a kernel that does nothing, L31) is not in §8.104 [V by grep "does nothing", "DOES"]; same deferral.
- (c) C110-S0397-17: searched "category error", "1090", "C-number", "2203", "2263", "2303", "pipeline": no hit; "DDD" only at L70 (R3's "questions for DDD", reported) [V].
- (d) W-01, high (Obs on states first in R3): settled L40 "R2 already brings a state vocabulary" [V]. d-draft (an observation, not a distinction).
- (d) W-02, high (topics vs positions merged): settled L38 "Topics against positions" [V]; later count changed by consolidation D-05 (seven → eight) [V]. d-draft.
- (d) W-03, high (R3's input "cannot tell"): settled L40 "by content it is the estate's domain-discovery model" [V]. d-draft.
- (d) W-04, high (representation stripping as recorded producer judgement): settled at C110 as "an unrecorded input"; on disk that repair is itself replaced by a later consolidation ("Not built … was 'An unrecorded input (W-04)'", L64) [V]. d-draft; the W-04 distinction is present on disk in a later form [I].
- (d) W-05, high (closing generalisation contradicts bullets): settled as three classes (L62–65), on disk now "two enforced, three absent" (L1, L20, L60) [V]. d-draft.
- Coverage route: §8.104.3 "Mapped at review (W-16), reported with homes" (L73–78) [V] holds items 6, 10, 13, 14; J3 at L79 "(W)". W's item 9 (relationality beyond identity) did not enter as its own line [I].

### W-C111
- (a, UNCERTAIN) C111-S0402-2: inventory "The source names this the most important item" (STEP1 L98) [V] vs book "The book's own rule: agreement within one lineage is not independence (§8.31 C4; §8.6 C4, CON-0128)" (§8.105 L68) [V]. [I] "most important" is the source's ranking, relayed; not a word on the brief's list.
- (a, UNCERTAIN) C111-S0401-J12: inventory "the main theoretical content" (L93) vs book "Agreement with §8.26 C3" (L57) [V].
- (a, UNCERTAIN) C111-S0399-6: source ranks W5+W6+W7 "most important" (inventory L50) vs book "Agreement in direction, with firm homes" (L42) [V].
- (c) C111-S0398-J15: searched "heuristic", "further examination", "L30x" as S0398 cite: no hit [V].
- (c) C111-S0399-11: searched "@t", "preserv", "L407–427": the only "preserv" (L30) is about Req_O [V].
- (c, UNCERTAIN) C111-S0399-J16a: no line splits losing the status from losing the truth; L40 (factive homonym) and L43 (defeasibility mechanism) treat the two separately [V].
- (c) C111-S0400-2: inventory "Presented as the temporal extension of INV-ATTR-1/2" (L59) [V]; searched "INV-ATTR", "extension": none; "temporal" only at L38 (S0399) [V]. The only explicit novelty item of the window is absent.
- (d) W-01, high (asambhava read as T7): settled L30 [V]; later qualified by consolidation D-09 (two senses of ativyāpti). d-draft.
- (d) W-02, high (U split by cause): settled L31 "nothing recorded gives F" [V]. d-draft.
- (d) W-03, high (absence home missed): settled L32, L6 [V]. d-draft.
- (d) W-05, high (§8.11 C2 "answered for the estate"): settled "A second estate answer" (L53) [V]. d-draft.
- (d) W-06, high (one-slice selection read as estate answer): settled "one PO/ARB selection for one slice … No estate rule follows" (L53) [V]; its home §8.14 C2 was later replaced by §8.26 C3 at consolidation D-04 (L14, L53, L57, L92, L95) [V]. d-draft (repair revised, distinction present).
- (d) W-09, W-10, W-12, high: settled L43, L44, L65 [V]. d-draft.
- Coverage route: W's MISSING list (REVIEW-REPORT L56) [V]; J17 carries "(W, step 1)" (L81); S0399-10, J16b, S0402-J16 entered through W-10 and W-15 (L44, L73) [V].

### W-C112
- (a) C112-S0403-2: inventory "Ten candidate invariants" (STEP1 L14) [V] vs book one-lines filing each KOS-EPI item to an existing home with "agree" (§8.106 L60, L61, L63, L65) [V]. [I] The candidates are absorbed one by one; none is a claim.
- (a) C112-S0405-6: inventory table "S0405 adds a distinction neither earlier source makes" (STEP1 L132) [V] vs book "Its Chinese items below restate S0397 R1" (§8.106 L94) and "agree that contradiction is kept" (L97) [V]. [I] The inventory's "distinctive" was relative to S0403/S0404 only; W-05 showed the text is R1's, so the two framings measure novelty against different baselines.
- (b) C112-S0405-5 (UNCERTAIN): inventory gives a four-way split, "the kernel should not merge them into one state" (STEP1 L95) [V]; the book reaches it only through the range "L41–59 … restated, nothing new" (§8.106 L92) [V]. Lost: the four-way split of doubt, contradiction, error and ambiguity is not written in §8.106. Whether §8.105 C1 carries it is [U] (not opened).
- (b) C112-S0405-6 (UNCERTAIN): inventory splits logical inconsistency from perspectival difference (STEP1 L96) [V]; book keeps "contradiction is kept, not eliminated; perspective has no kind" (L97) [V]. Lost: the explicit logical-vs-perspectival split [I].
- (d) W-01, high: draft "the authority half is outside both candidates" without contrary lines; settled C1 "owner of authority outside both; acceptance split" with S0403 L1161/L1183/L1198, S0404 L1874–1879 cited (§8.106 L42) [V]. d-draft.
- (d) W-02, high: draft mapped Assessment to adopt; settled row "g1's class … Governance step is the adopt act" (L35) [V]. d-draft.
- (d) W-03, high: Source/Provenance overstated; settled "in part … not carried" (L33) [V]. d-draft.
- (d) W-04, high: basing filed as closed no-counterpart; settled as C2, open fork evidence (L46–52) [V]. d-draft.
- (d) W-05, high: S0405 as "fourth reply"; settled "an edited merge, not a fourth reply" (L7) [V]. d-draft (lineage, affects all S0405 rows).
- (d) W-06, high: "withdrawal has no kind"; settled "a claim's retraction has no kind; … ewdr" (L96) [V]. d-draft.
- Coverage route: W's coverage list (REVIEW-REPORT L54–61) [V] names W-04, W-12, W-18, Test ≠ Verification, Practices/Procedures, graph edges and graph aggregate, S0405 L73. Only the graph homonym line carries "(W, step 1)" (§8.106 L108) [V]; Practices and graph edges appear in L108 untagged, so they may have been in the draft [U].

### W-C113
- (a) C113-S0406-1: inventory "Claim (central) … proposes it as a new kernel-level concept" (STEP1 L14) [V] vs book "corresponds in form to Q3" (§8.107 L47) and "Not a new concept" (L52) [V]. [I] The book keeps the novelty only as a quoted source claim (lineage L8) and absorbs the right half into Q3.
- (a) C113-S0406-5: inventory "Invariant candidate" (L20) vs book "KOS-DP-01 and L336 agree with A1 … and with §1.14" (L50) [V].
- (a) C113-S0408-3: inventory "Candidate principle (L106)" (L105) vs book "agree for evidence" with §8.40 C2 (L76) [V].
- (a) C113-S0408-12: inventory "Candidate boundary rule" (L122) vs book "agree" with §8.92 C4 (L79) [V].
- (a, UNCERTAIN) C113-S0407-1 "Claim (most significant)" (L67) vs "as §8.106.3" (L93); C113-S0409-1 "Distinction (most significant)" (L143) vs "agree in form" (L100) [V]. [I] "most significant" is not on the brief's word list.
- (b, UNCERTAIN) C113-S0408-3: inventory lists five ≠ pairs, e.g. NOT_ASSESSED ≠ LOW_CONFIDENCE, NOT_APPLICABLE ≠ UNKNOWN (L103) [V]; book carries only "insufficient ≠ false" and F "not recognized" (L76) [V]. Lost: the other four pairs [I].
- (b, UNCERTAIN) C113-S0407-6: inventory applies typed absence to the kernel claim "retraction does not exist", and "retraction may be a correction process, not a deletion" (L75) [V]; book line is "restated" (L95) [V]. Lost: the retraction-as-correction application. grep "retraction", "correction", "L411" in §8.107: no hit [V].
- (c) C113-S0408-2: searched "apparatus", "Reality", "L37" (as S0408 cite), "Model": no S0408 L37–52 line [V].
- (c) C113-S0408-10: searched "L655", "Meaning" boundary test: none; the only "meaning" lines are L76–L78 on other S0408 items [V].
- (c) C113-S0409-8: searched "multiplicit", "picture", "L27" (S0409): none [V].
- (d) W-01, high: draft homed C1 at Q1; settled at Q3, "found / not found" (L47) [V]. d-draft.
- (d) W-02, high: draft "decision power is current authority by another name"; settled "Decision power is not current authority … Only the right half corresponds" (L48) [V]. d-draft.
- (d) W-03, high: draft count "four of eleven"; settled count on disk is "three … no field, four in part" (L49) after a later consolidation change (C-05) [V]. d-draft.
- (d) W-06, high: draft "not built"; settled homes CON-0048, CON-0077 (L66) [V]. d-draft.
- Coverage route: W's MISSING list (REVIEW-REPORT L58) [V]; the Vāṇī, Topology and knower lines carry "(W-17)" (§8.107 L77, L78, L106) [V].

### W-C114
- (a) C114-S0410-1: inventory "Status: RECORDED · NOT PROMOTED · NOT DECIDED, first occurrence (L72)" (STEP1 L13) [V] vs book "The pattern is the book's already (W-05) ... *New here:* the estate's own recognition of it (O-6)" (§8.108 L53) [V]. Clearest case: the draft had presented it as new; review found 21 inbound citations to §8.75 C1 (REVIEW-REPORT L15) [V].
- (a) C114-S0412-1: inventory "**The central separation**" (STEP1 L47) [V] vs "§8.17 (a projection, never a source); §10.2 · agree" (L87) [V].
- (a) C114-S0412-2: inventory "The separation law (candidate)" (L48) [V] vs quoted in C1's record (L26) under "Not a new concept" (L47) [V]. UNCERTAIN.
- (a) C114-S0412-3: inventory "Zero findings Z-1 to Z-7" (L49) [V] vs "agree; F means 'not recognized'" (L88) [V].
- (a) C114-S0415-8: inventory "Zero is extended with 'outside representational scope'" (L88) [V] vs "agree: such questions are outside the kernel's question scope" (L109) [V].
- (b) C114-J5: inventory "The lane is ACTIVE in the mechanics but inactive in fact" (L32) [V]; book "restated" against §8.97 C5 (L71) [V]. Lost: the mechanics/fact split is not stated. UNCERTAIN.
- (b) C114-S0412-8: inventory "Identity is held as a candidate with its context, confidence and resolution status, not forced early" (L54) [V]; book "Retrieval yields candidates, not knowledge ... · agree" (L91) [V]. Lost: identity as a candidate. UNCERTAIN.
- (c) C114-S0411-1: searched "L8)", "adoption", "verdict"; hits are other sources or lines [V]; coverage L115 lists S0411 L38–109 only.
- (c) C114-J6: searched "accommodat", "minimal" (only a quotation at L26) [V].
- (c) C114-S0413-4, -5: searched "L29", "L31", "runtime", "declare"; S0413 coverage is L55–93 (L116) [V].
- (c) C114-J10: no owner point found; UNCERTAIN.
- (d) W-01, W-02, high (C1 authority row, Q1 under two dimensions): settled L33, L39, L44 [V] — d-draft.
- (d) W-05, high: C2 presented as new; settled L53 [V] — d-draft.
- (d) W-06, high: act's wording read against itself; settled L54 two readings [V] — d-draft (later reworded at consolidation C-06).

### W-C115
- (a) C115-S0417-1: inventory "**Main finding** ... knowing and acknowledging are different relations" (STEP1 L31) [V] vs book "C1 = constitute ... · *agree in form for a standing given or withheld*" (§8.109 L50) [V].
- (b) C115-S0418-7: inventory "The source says this is stronger than representation-agnostic intake" (STEP1 L64) [V]; book "§9.13.2 (D's clauses read fields of admitted kinds, whatever the content's representation) · agree" (L67) [V]. [I] Lost: the step from representation-agnostic to "no scheme becomes authority because the Kernel uses it". UNCERTAIN.
- (b) C115-S0419-4: inventory "Safer: externally supplied confidence assertions ... The source says this does not resolve C-11" (STEP1 L96–97) [V]; book "§8.87 C4 (no confidence concept) · agree" (L60) [V]. Lost: the supplied-confidence option and the unresolved status. UNCERTAIN.
- (c) C115-S0417-4: searched "L9", "L15", "L297" (S0417), "speaker", "occasion"; L82's "L297" is S0418's [V]; nothing found.
- (c) C115-S0420-2: searched "L16", "prove", "visible"; hits are other references [V]. UNCERTAIN.
- (d) W-01, critical: draft read "identity link" as meaning-identity; settled C1 L30 "not reached" and L9 homonym [V] — d-draft. Settled lines elsewhere (§8.89–§8.108) repaired at the consolidation (L34 [V]), outside this section.
- (d) W-02, high: "passed by construction"; settled L29 "met vacuously" [V] — d-draft.
- (d) W-03, high: D-9 "agreement within D"; settled L31 "in part", covers route [V] — d-draft.
- (d) W-04, high: UNRESOLVED answered by Q3 alone; settled L43 [V] — d-draft.
- (d) W-05, high: form ≠ force "agree for utterances"; settled L64 "disagree with §8.17 C7 as worded" [V] — d-draft.

### W-C116
- (a) C116-S0421-4a: inventory "'a candidate hypothesis, not proof' (L159)" (STEP1 L16) [V] vs book "The lens sections (L136–645) · ... *restated from earlier windows*, one voice" (§8.110 L61) [V]; anti-God-aggregate "reported" (L86). UNCERTAIN: book places it only by line range.
- (a) C116-S0425-1: inventory "the source's 'most important' finding" (STEP1 L64) [V] vs book "S0425's first finding (L9–49) agrees with that division" (L51) [V]. [I] Weak: the same claim also yields "a new open topic" (L89).
- (b) C116-S0424-3: inventory "source argument ... because the reasoning may outlive the conclusion: L119–122" (STEP1 L46) [V]; book "Five extraction levels ... · agree in form" (L72) [V]. Lost: that arguments are kept because reasoning may outlive conclusions.
- (b) C116-S0425-2: inventory "can two expressions be operationally interchangeable without being synonymous (L92)?" (STEP1 L65) [V]; book "Meaning ≠ reference ≠ identity ... · agree" (L78) [V]. Lost: the interchangeability ≠ synonymy split. UNCERTAIN.
- (c) C116-S0424-2: searched §8.110 for "L64", "four-way", "INTERPRETATION"; only L63 (S0421 L648) hits "L64" [V]; the four-way classification at S0424 L64–74 falls in no cited range. UNCERTAIN because S0421's three layers (L68) are close.
- (d) W-01, high: draft mapped "admit, refuse" to the append guard without the sense split; settled L33 "sense (a) only" [V] — d-draft.
- (d) W-02, high: converse (no evaluator; trivial kernel) missing in draft; settled L40 [V] — d-draft.
- (d) W-03, high: "a premise of D" for D_W; settled title and L45 say D_W [V] — d-draft.
- (d) W-04, high: "the book has not posed it"; settled L49 cites §9.18 L133's falsifier [V] — d-draft (though §8.110.5 L95 still says "The book has not posed it" of the stronger rival; [I] a residual phrase, scoped to set-level evidence kinds).
- (d) W-05, high: Scenario G applied to joint evidence; settled L49 restricts it [V] — d-draft.
- (d) W-07, high: "authorities conflict" answered by G6 alone; settled L42 splits it [V] — d-draft.

### W-C117
- (a) C117-S0426-12a: inventory "This is called 'a major conceptual extension'" (STEP1 L19) [V] vs book "agree in form: in D each change is a recorded act" (§8.111 L53) [V]. [I] The extension is read as an existing feature of D.
- (a) C117-S0426-6: inventory "Candidate principle ... 'evidence sufficiency gate'" (STEP1 L13) [V] vs book claim C1 "a gate the book has not adopted, by decided rulings" (L28) under "Not a new concept" (L31) [V]. [I] Weak case: the book rejects the candidate with a decided home rather than calling it a restatement.
- (b) C117-S0426-11a: inventory "Validity and contextual suitability are separate dimensions, which 'should be distinguished from relativism'" (STEP1 L18) [V]; book "Validity ≠ contextual suitability (Shi, L905–915) · §9.18 L59 (g1's purpose input) · agree in form" (L50) [V]. Lost: the caveat that suitability is not relativism. UNCERTAIN.
- (c) C117-S0426-11c: searched §8.111 for "PROPOSITION", "L1643", "L1667"; no hit; L1643–1667 falls in no coverage range in L71 [V].
- (c) C117-S0427-12b: searched "declaration", "L76", "identity before"; no hit; coverage L72 lists L11–25, L33, L84–113 only [V].
- (c) C117-J17: no cross-source statement found; UNCERTAIN.
- (d) W-01, high: draft C1 called the second-instance gate "open (G7)"; settled C1 L28 and §8.111.5 L77 say decided (U2, T9-20) [V] — d-draft.
- (d) W-02, high: draft equated the failed-trial proviso with §8.14 C5 / CON-0212; settled L29 "in part", refuting entry, annulment [V] — d-draft.
- (d) W-03, high: draft did not link underdetermination/elimination to the joint-evidence topic; settled C1 L30 and L73 do (later split at consolidation D-10) [V] — d-draft.
