C112 REVIEW REPORT

Window reviewer W (Opus). Transition review of §8.106 (draft) and its index row, with STEP8-AND-CHECKS. Before starting I re-read my saved step-1 inventory; its sha256 f46bb0d3…1a89 matches SHA256-STEP1.txt. Independence here is process independence only: I did not write §8.106.

## Findings

Columns: W-nn · severity · R/N · claim · evidence · correction · R3 lines.

R marks a restatement item (an §8.106.3 one-liner, a lineage line or the header). N marks new theory (C1 and its challenge).

| W | Sev | R/N | Claim | Evidence | Correction | R3 |
|---|---|---|---|---|---|---|
| 01 | high | N | C1 L41 and §8.106.1 item 1: "the authority half is outside both candidates" | The cited lines hold (S0403 L1288–1296, L1370–1381; S0404 L1610–1616, L1679–1688). Uncited contrary lines: S0403's kernel Assessment has a "Decision" field (L1161) and its status list includes "Accepted" (L1183) and "governance accepted" (L1198). S0404 applies a Governance Lens (Authority, Mandate, Approval) inside the kernel's Assessment (L1874–1879, L2124–2129), and its inquiry criteria include "Authority requirement satisfied?" (L1533) | Restate: both put the *owner* of authority (a Governance context) outside the kernel. Each source is split on whether the acceptance act, or its effect, sits inside it. Cite the lines above | §8.106 C1: claim 0, concept 0; section-only 08.99 L145; index row 08.00 L121 |
| 02 | high | N | C1 table, row "KnowledgeAssessment, Assessment": it maps to "the adopt act … for standing" | Inconsistent with C1's own conclusion (W-01) and with the sources' order: Assessment comes before Governance (S0403 L1288–1296; S0404 L1603–1616). The relation count also reads "assessment assesses a claim" as an adoption | Map the candidates' Assessment to g1's class only (derived; §9.18.5). Map adopt to their Governance step. Recount relation 9 as "g1 class of an item: in part" | as W-01 |
| 03 | high | N | C1 table, row "Source, Provenance" maps to "producer and cited bases"; the claim that "the evidential half maps" | §9.18 L111: cited bases are "the producer's grant", an authorisation, not the origin of the information. §9.18 L91: "the source as distinct from the recording actor" is not carried. S0403's EvidenceKind and ContentReference (L1077–1082) have no field (G7; §9.18 L76). The evidence material is outside D (§8.95 C4) | Source maps only to the producer read as the actor. Provenance, kind, content reference and the source as distinct from the actor are not carried. Say "maps in part" in the row, in L40 and in the index row | as W-01 |
| 04 | high | R (should be N) | §8.106.3 basing line L52; §8.106.1 item 2; §8.106.4 L102 ("recorded as a no-counterpart, with T9-20 decided") | T9-20 decided only the guard. The display fork ("supported, warrant not recorded", or a warrant field) **stays open** (THEORY-MAP L475–476). S0403 L156–244 (a basing relation with role and rationale, L238–242) is new evidence on that open fork. (c2) forbids an adoption from citing an evidence entry (§9.18 L130, L221): the natural realisation is excluded by a decided clause, not merely "not built". "The record cannot say why" is presented as settled, though the Principal may still add a warrant field | Make it a claim (C2), not a one-liner: it is in the plain language and the index row. Link it to the open warrant fork as evidence. Mark that the choice is the Principal's | — |
| 05 | high | R | Lineage L7; index row: S0405 is "a fourth reply to (P), by structure" | S0405's Chinese parts are S0397 R1's text with small edits. S0405 L19–37 = S0397 L671–689, each item with one added "Kernel" sentence. S0405 L113–137 = L707–735. L141–151 = L737–745. L174–184 extends L578–586. L198–214 = L592–606. L256–290 extends L612–640. L294–330 extends L755–775, ending in the same closing sentence (L330 = L775). Added to this: S0398's T-codes (L409–439) and S0402's items. S0405's "must" in Part 4 (L129–137) are the editor's additions to R1 L727–735 | Call it an edited merge of R1, S0398 and S0402: one line with R1, not a fourth reply. Its Chinese items are then restatements (W-15) | §8.104 C1: claim 11 (08.103 L22, L59, L73; 08.105 L3, L15, L68; 08.106 L3, L7, L13, L96; THEORY-MAP L277); nothing in §8.104 needs changing |
| 06 | high | R | §8.106.1 item 3 "withdrawal has no kind"; L87 "withdrawal is not built" | The withdrawal of reliance (ewdr) is an **adopted** kind (T9-19; §9.18 L112). It is purpose-scoped, and restoration (erst) reverses it. Only a claim's withdrawal or retraction has no kind (§8.102 C2). The homonym is recorded at THEORY-MAP C95 | Write "a claim's retraction has no kind; withdrawal of reliance is a W kind". S0405's "retraction as a process" is partly met by ewdr/erst and by tombstone removal | §8.102 C2: claim 10, section-only 19 (list in limits) |
| 07 | normal | N | §8.106.1 L17 "the part of the kernel the book is surest of"; C1 L41 "the root, grant and adopt kinds and standing's evaluator are the kernel" | §8.31 C6 is about containing S0201's eight candidates, not about how certain the book is. The book's kernel also places g1 (U2; §9.18 L273), and its append step enforces W's kinds | Write "are in the kernel"; delete "surest" | — |
| 08 | normal | R | L72 knowledge ≠ decision: "standing is not knowledge in S0404's sense" | C1 L41 itself reads S0404's governance acceptance (L1610–1616) as the book's sense (b). S0404's "Decision" is a decision to act (L1036–1046, DecisionInput → Decision → Action) | The homonym sits inside S0404: a decision to act vs governance acceptance. The book's adopt is the latter, so the two agree | — |
| 09 | normal | R | L70 "contested": agree, per axis | S0404's "contested" is triggered by contradicting evidence (L1758–1776). Evidence never changes standing ((c2); §9.18.6 result 1). G6's U comes from contradictory standing acts | Agree on the evidence axis (g1) only. On the standing axis there is no counterpart for that trigger. Cite §8.39 C1, which is listed in the header but used nowhere | — |
| 10 | normal | R | L69 polarity line | §9.18 L133 has two disprovers. S0404 also has evidence supporting or refuting hypotheses and grounding arguments (L629–633, L1955): objects other than an item | Add: no class in D needs them, so (i) is not disproved | — |
| 11 | normal | R | L57, L66: "§9.20 Th4 (a past cut stays recoverable)" | Th4 says act time and record order are required (§9.20 L92). It says nothing about recovery | Homes: §9.13.2 (each cut is determined) and §9.22.5 row 16. Note that persistence across states rests on A_T, held as premises (decided per state, 2026-11-27): S0403's KOS-EPI-07 is met by an axiom, not by a derivation | — |
| 12 | normal | N | C1 table, row "Lineage" | S0403's lineage is the path of transmission plus independence of support (L842–882; KOS-EPI-10). Q2 is the history of one item's entries: a homonym. In D, g1 is existential (one live support suffices), so copies do not inflate the class, but D cannot tell independent support from derived support | State this split | — |
| 13 | normal | N | **Role:** C1 tagged "application" as a whole | Its S0403/S0404 report bullets (L24–25) and the drift paragraph (L42, Obs) are records of the estate. W8: a claim with parts of different roles is split | Split: report and drift = record; the mapping = application (criterion 2 holds: two design candidates). C1 is not core: removing it takes no premise from any settled result | — |
| 14 | normal | R | **Role:** L60 (distributed cognition) and L95 (anti-reasoner) tagged "record of the estate" | Both assert "no counterpart (within D)", a statement about D. Criterion 4 requires that a record assert nothing about D | Split: the report = record; the mapping = supporting/viewpoint | — |
| 15 | normal | R | **Role:** S0405's Chinese lines L86–94 tagged supporting/lens | By W-05 they restate R1. The Tarka and epistemology items are tagged record ("restated") | Report = record (restated from S0397 R1); mapping = supporting | — |
| 16 | normal | R | L6 lineage | It quotes three outside authors' surnames (in "… + … + …", "our … extraction", "…/testimony"), against A7, L8 and STEP8 ("not named") | Refer to them by role; paths unchanged | — |
| 17 | normal | N | §8.106.5 answer: "they would store a status" | Neither source says so. S0403 leaves status "under investigation" (L1202); S0404 derives "contested" from evidence relations (L1774–1776) | Make it conditional: "if the governance step sets the status, …" | — |
| 18 | normal | N | Drift (L42) only within each source | Not recorded: drift *between* the sources. S0404's kernel lists drop Grounding, Source, Lineage and Derivation (L1633–1642, L1925–1947), yet L2071–2079 restates them. The two status lists differ (S0403 L1179–1188 against S0404 L1781–1788), which bears on T0-07. S0404 gives Argument and Inference two owners (Kernel L1638–1639; Reasoning Context L1659–1660) | Add these to the drift | — |
| 19 | normal | R | Header L3 and home table L13 | They cite §8.12 C2, §8.14 C4, §8.39 C1, §8.40 C3 and CON-0211, which no line uses. §9.9 and §10.2 are used (L60, L62) but not listed | Make the header match the lines | — |
| 20 | normal | N | C1 table, row Identity: "entry identity from its fields (§9.16 L93)" | §9.16 L93 has an R3 note (B-07): the identity rule's two field sets differ; open (T9-18) | Add "open (T9-18)" | — |

**Counts:** 20 findings: R 11, N 9. None critical; 6 high. **Role-tag findings: 3** (W-13, W-14, W-15). W-04 also answers Q2: a one-liner that should be a claim.

## Verdicts

- **C1 (application): PROVISIONAL.** The reasoning half has no kind, as stated (§8.88 C2 (iii)). The mapping of the evidential half is overstated (W-03). The authority conclusion needs the contrary lines (W-01) and is inconsistent with C1's own table (W-02). The drift counts are checked: 7 against 12 names in S0403; 5 lists in S0404; 3 of the 9 relations have a counterpart in part.
- **§8.106.3, S0403 lines:** VALIDATED as one-liners, except:
  - basing: PROVISIONAL (W-04);
  - persistence and forgetting: home wrong (W-11);
  - distributed cognition: tag wrong (W-14).
- **§8.106.3, S0404 lines:** VALIDATED, except:
  - "contested": PROVISIONAL, scope too wide (W-09);
  - knowledge ≠ decision: PROVISIONAL, the reason is wrong (W-08);
  - polarity: valid once completed (W-10).
- **§8.106.3, S0405 lines:**
  - change/retraction (L87): INVALID as worded (W-06);
  - authority "relational" (L89): agreement only on the negative half, "not a property of a person". The source's positive half is role-performance (L33), and §1.13's relation is to a recorded act;
  - the other lines: VALIDATED as mappings, with their roles and lineage restated (W-05, W-15).

## Coverage

Against my inventory, §8.106 covers or reports most items. Missing or thin:
- W-04 (the open warrant fork);
- W-12 (independence of support);
- W-18 (drift between sources; two owners in S0404);
- S0404 Test ≠ Verification (L554–591): in D both are only evid entries;
- S0403's Practices/Procedures capability (L911–932);
- the graph edges and the exclusion of a universal graph aggregate (L409–418, L1329);
- S0405 L73 internalism/externalism: "must decide" is not placed (in D, standing reads only recorded acts; reliability is Q4's open input).

None is a loss of a settled result. W-04 and W-12 are evidence for open forks.

**Scope check (Q6):**
- C1 is within the estate and D.
- §8.106.1 L17 is unscoped and whole-book (W-07).
- The basing line is within D.

**Q7, decisions presented as settled that are the Principal's:**
- W-04: the warrant field stays open.
- Otherwise attributions are correct: deliverable 1 (ii), class K, T9-20.

## Summary

1. C1's main contrast holds in part. The candidates do put the governance context outside, but C1's table maps Assessment to the adopt act (W-02) and leaves out lines placing acceptance inside (W-01).
2. "The evidential half maps" is overstated. Source, provenance and kind are not carried (W-03).
3. The basing relation is new evidence for an open fork, not a closed no-counterpart. It should be a claim (W-04).
4. S0405 is an edited copy of S0397 R1 plus S0398 and S0402, not a fourth reply (W-05).
5. "Withdrawal has no kind" contradicts the adopted ewdr (W-06).
6. Role tags: C1 is application for its mapping; no §8.106.3 line is core. Three tags are wrong because of split parts or lineage.
7. Quotations, checked by hand: all the line references I sampled resolve. One home is wrong (W-11).
8. R2 (`--no-corpus --scope 08.106`): tier A 0, tier B 0, tier C 0 in scope; 48 tier-D ordinary words. I judged all as ordinary, except "fourth" (W-05) and "warrant" (first used §8.37; background only).

## Limits

- I did not reopen the window sources at step 2. I checked quotations against my full step-1 reads, which are in this same session.
- Not opened: CONCEPT-REGISTER.tsv and BOOK-OUTLINE.md (both copied to scratch only); 08.107.
- `corpus_quote_check.py` not run: it needs the allowed list, which is not on the copy list.
- R3 for §8.102 C2, the 19 section-only lines: 08.00 L123; 08.88 L5; 08.99 L140, L144; 08.103 L3, L10, L15, L36, L66, L68; 08.104 L19, L40, L52, L77, L90; 08.106 L70, L88; 10.01 L28; THEORY-MAP L276.
- The 10-line overlaps in W-05 were judged by reading the text, not computed.

## Files opened

Repository root: /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1

- **Review folder** `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C112-S0403-S0405/`: BRIEF-W-STEP2.md; STEP1-INVENTORY.md (L1–30 and sha256); SHA256-STEP1.txt; STEP8-AND-CHECKS.md; COPY-LIST-STEP2.txt.
- **Role criteria:** `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- **Chapter 8, read:**
  - 08.106 (whole);
  - 08.00-index.md (grep);
  - 08.31 (grep);
  - 08.92 (L48–65);
  - 08.88 (L27–47);
  - 08.95 (L49–56);
  - 08.89 (L54–58);
  - 08.104 (L30–75);
  - 08.38 (L38–45, L112–119);
  - 08.87 (L47–54);
  - 08.93 (L75–82).
- **Chapter 8, claim headings by grep only:** 08.102, 08.105, 08.40, 08.33, 08.103, 08.06, 08.39, 08.12, 08.14.
- **Chapter 9:**
  - 09.18 (whole);
  - 09.22 (whole);
  - 09.10 (L20–99);
  - 09.16 (L88–98);
  - 09.20 (grep);
  - 09.13 (grep, L40–70);
  - 09.15 (grep);
  - 09.19 (grep, L348–370).
- **Chapter 1:** 01.13 (grep).
- **Theory files:** 06-theory/RESEARCH-PURPOSE.md (whole); 06-theory/THEORY-MAP.md (grep, L455–483).
- **Corpus:**
  - CORPUS-ALLOWED.tsv (grep for S0397–S0402);
  - S0398 `docs/knowledgeos/brainstorming/kernel/20260823-234750-tarka-sangraha-nyaya-lens-nine-attack-families-for-kernel.md` (grep, L253–295, L395–453);
  - S0397 `docs/knowledgeos/brainstorming/kernel/20260823-233040-research-commission-chinese-philosophical-lenses-for-knowledge-kernel.md` (grep, L140–180, L574–775).
- **Scratch copies:** the tools `undefined_terms.py` (L1–40, L125–150) and `inbound_citations.py` (L1–30).

## Commands and searches

- `sha256sum` and `wc -l` on the review files; `cat` of the copy list (filtered with grep and sed).
- `grep -n` on the files named above, each by full path: claim headings; the citations §8.x Cn in 08.106; T9-20/G7 in THEORY-MAP; "property of a person" in 01.13; "past cut|recoverab" in 09.20; G6 in 09.15; "T1/T10", "retraction", "pratiyogi" in S0398; anti-reasoner and related phrases, plus 12 fixed strings, in S0397.
- `sed -n` ranges of the files named above.
- Scratch copy: `while read f; … cp` of COPY-LIST-STEP2.txt into `…/scratchpad/c112-w/root`.
- `python3 -I undefined_terms.py --root <scratch W> --no-corpus --scope 08.106` → `…/scratchpad/c112-w/c112-w-r2.txt`. A first call with `--help` failed because it needed the allowed list; nothing was copied for it.
- `python3 -I inbound_citations.py --root <scratch W> "§8.106 C1" "§8.104 C1" "§8.102 C2"` → `…/scratchpad/c112-w/c112-w-r3.txt`.
- No git commands, no globs, no recursive searches, no directory listings. Nothing in the repository was edited.
