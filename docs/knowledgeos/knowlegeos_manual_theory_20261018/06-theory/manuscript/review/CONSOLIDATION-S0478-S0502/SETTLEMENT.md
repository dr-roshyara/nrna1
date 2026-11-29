# Consolidation S0478–S0502: settlement

*2026-11-29 (applied and checked by 05:55Z). The Professor. Applied to the working book after the Principal approved the settlement proposal (`00-access/consolidations/S0478-S0502/SETTLEMENT-PROPOSAL.md`, `060bdd077`), "subject to successful implementation and verification", with decisions D-1 to D-6. Inputs: REPORT-A–F and INTEGRATION-REPORT (sha256 files in this folder), PLANTED-GAP-RESULT.md (the Governance Engineer, `85f004d6c`). The proposal's corrections are applied as listed there, each marked in the text "(consolidation S0478–S0502, ID)". No methodology change is authorised by this settlement, and none was made.*

**Project-rule influence (D-T1):** none identified. No disposition rests on the project's CLAUDE.md or the methodology freeze.

## 1. The Principal's decisions (2026-11-29), as applied

- **D-1:** CON-0267 (novelty and demonstration as two axes) and CON-0268 (a wrong high grade weakens reliance on that grade in its document; no error rate from a purposive sample) added, PROVISIONAL, homed at §8.4 C1 and §8.5 C3. CON-0119 and CON-0122 keep their original INVALID formulations and histories. §8.4 L15, L55, §8.5 L33, L82 and THEORY-MAP L321, L325 point to the new IDs.
- **D-2:** CON-0085 and CON-0086 → PROVISIONAL under W11, with history notes; CON-0085 scoped "a necessary condition, not a decision rule". The status word changed at §6.2 L9, L24, §6.3 L13, §4.3 L31, §8.21 L20, L184, §10.2 L20, THEORY-MAP L84, L89 and BOOK-OUTLINE L134–135; §8.21 L177 and L201 annotated only.
- **D-3:** the eight upgrades to VALIDATED (CON-0058, 0059, 0060, 0156, 0164, 0166, 0251, 0259), premises and scopes kept; tags in §8.1–§8.3, §8.10, §8.20; the map's marks and §10.1 L62, §10.2 L151 brought into line (status word only; see §4).
- **D-4:** CON-0242's role left blank, recorded in its follow-up column as unassigned because the integration did not confirm it; no role inferred; no status or meaning change.
- **D-5:** the item's kind, recorded as open, counts as genuinely open under D-05 on its recorded basis (DC-5; S0353–S0377 D-10). No change to §9.22 L164 or §9.20 L47; no general exception. Carried as context only (`CARRY-TO-S0503-S0527.md`, item 9).
- **D-6:** recorded as an observation (the scope-qualifier class missed at three tests); no review-methodology change.

## 2. Dispositions

| Set | Disposition |
|---|---|
| Stage-2 guard (PLANTED-GAP-RESULT.md) | applied: at the four sites it names, the working book keeps its original wording; nothing is applied there |
| High: A-01, A-02, B-01, B-02 + B-04, C-02 | applied (A-01 and A-02 as D-1 and D-2) |
| Ch. 6 and §8.00–§8.09 (A-04–A-13) | applied; A-10 with C-10 and D's appendix as one extension of each forward-use note (06.00 L23; 08.00 L152) |
| §8.10–§8.19 (B-03, B-05–B-14) | applied; B-12's rows added with the allowed list's paths; B-07's and B-14's title texts changed, filenames kept |
| §8.20–§8.30 and 08.99 (C-03–C-12) | applied; C-04's list aligned with §10.5 L128–131 (a transfer refused unless T and from the issuer or an authority above it) and check 35 |
| §8.132–§8.135 (D-01–D-03; E at §8.132 L35) | applied |
| Concordance (E, F) and out-of-rotation lines | applied as proposed: G7 "required" at §8.49, §8.51, §8.112; E's sense notes at §8.132 L34, THEORY-MAP L305, §8.134 L97, §8.46 L76, §8.131 L116; the fold homonym at §8.126 C1; the G7 row's two dimensions (§10.2 L220); F's §8.14 L43, homonym notes (§8.10 C2, §8.06 C1, §8.11 L57), "overtaken by" (§6.5 L84, L106; §8.70 L130), lineage ground (§1.2 L98; §2.9 L84, stated as what the sections give: no shared working context or information lineage is shown) |
| Register | as §2 of the proposal: statuses (D-1–D-3); meanings and bases (A-01, A-06, A-12, A-13, B-01, B-02/B-04, B-06, B-13, F, C-02); a history and reviewed entry for each reviewed row; roles for the reviewed rows except CON-0242 (D-4); CON-0151 supporting/notation. 268 rows: 65 VALIDATED, 134 PROVISIONAL, 69 INVALID |
| Carry items 3, 9, 10 (S0478–S0502 list) | applied as D gives them; see `CARRY-TO-S0503-S0527.md`, closures |
| Summaries (K3) | `SUMMARIES/06.SUMMARY.md` and `SUMMARIES/08.SUMMARY.md` block 1 written, marked **unchecked**; carried |
| Records | THEORY-MAP position, counts and register lines; BOOK-OUTLINE rotation row → done; change-log rows in 01.99, 04.99, 06.99, 08.99 (two rows, the second for C-08's missing S0278–S0302 row), 09.99, 10.99 |
| Coverage gaps (proposal §3) | carried or closed as proposed; **the closure of the sampled source checks rests on the earlier window-level checks** (each section's sources checked line by line at its window review); the W8 date row was meanwhile corrected by the Governance Engineer, so that gap is closed |

## 3. Checks (run after all edits)

- **R1** (`register_home_check.py`): 244 rows with a section home; **0 flags** (H1–H4 0).
- **Mechanical** (`mechanical_checks.py --files`, the 72 changed chapter files): 7,042 references resolved, **6 unresolved, all present before the settlement** (the same six in the frozen copy: 01.99 L25 §1.13.1 C1; §8.20 L44 §4.4; §8.21 L68 §0.4.4 and L84 §7.5; 09.00 L42 §1.14 C4; §9.15 L220 §52.52); **none introduced**. No shared section numbers, no duplicated subsection numbers.
- **R3** (`inbound_citations.py` on §8.11 C1, §8.15 C2, C5, §8.12 C3, §8.17 C5, §8.20 C6, §8.134 C1, §8.133 C3, §8.10 C7, §8.14 C3, §8.25 C2, §6.4 C3, C4, §8.9 C2 and CON-0180, 0254, 0085, 0086, 0119, 0122): every claim and concept citation read. The remaining "INVALID" uses name the as-stated forms (§8.4 L15, L55; §8.5 L33, L82) or are annotated history (§8.21 L177, L201); §8.12 L26, L86–87, L197 keep the review's wording of §8.11 C1, as B's R3 said; no citing line repeats a corrected wording. The integration's R3 (its §3) was followed for the corrections it covers.
- **Undefined terms** (`undefined_terms.py --no-corpus --scope 06,08.00-08.30,08.132-08.135`, against the frozen copy): tier A unchanged (one more use of RK-1, in 01.99), tier B and C 0.

## 4. Recorded deviations from the proposal's wording (no change of substance; for the Principal's information)

1. **Ch. 2's change log is closed** (rule RK-1, 02.99 L7), so §2.9 L84's change is logged in 01.99 with §1.2 and §1.10.
2. **Item 9:** four anchors at two sites not on D's lists (08.00 L152; §8.131 L42) were moved with the others: the same correction, found by the same search at settlement.
3. **D-3's status words outside the rotated sections:** THEORY-MAP's eight marks and §10.1 L62, §10.2 L151 (CON-0164) were brought into line, as A-02 does for D-2; status word only.
4. **§8.21 L177** (a dated "Corrected at review" line saying CON-0085 is INVALID) was annotated with D-2, like L201, not rewritten.
5. **CON-0267 and CON-0268** carry a follow-up note "role not yet proposed"; no role inferred (as D-4).
6. **Carry item 2's other notes** (D's "stays" lines, A3, A6, the "warrant" note) were not in the proposal's corrections, so they were not applied; carried with A1, A2, A4, A5 (`CARRY-TO-S0503-S0527.md`, item 4).
7. **Plant sites:** the working book was not changed at any site the guard names; integration lines restating them were not applied.

## 5. K5 attribution

As the proposal §5: in §8.132–§8.135, the window reviews C138–C141 found 71 findings and the consolidation 4 (D-01, D-02, D-03, E at §8.132 L35), none raised at both; about 5% of the range's findings were found only at the consolidation. In the rotated chapters, A 13, B 14, C 12 and the concordance lines (E, F), all at the consolidation.

## 6. Next

Reading resumes at S0503 under W10. Open items: `review/CARRY-TO-S0503-S0527.md`.
