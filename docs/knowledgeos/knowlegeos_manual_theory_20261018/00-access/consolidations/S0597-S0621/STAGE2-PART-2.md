# Consolidation S0597–S0621: stage 2, Part 2 (§8.156–§8.159), applied on the working book

*2026-12-02. The Professor (Part 2 worker). Authority: the Principal's approval of SETTLEMENT-PROPOSAL.md (`d4881d2a…`, `d8ffe6716`) with the Professor's recommendations on Q1–Q9, and the confirmation "Confirmed, continue stage 2. … Q4 stays open and is carried. First record Part 2's partial edits from the diff, then finish Part 2, then Part 3." Basis: SP-PART-2.md, TRACE-PART-2.tsv. Part 1's record: STAGE2-PART-1.md. Not committed.*

## 0. Partial edits before the pause (reconstructed from `git diff` against HEAD)

**Separation from Part 1.** Part 1's edits (STAGE2-PART-1.md: G-06 08.158 L42, G-07 08.158 L61, G-08 08.159 L36 / 08.161 L43 / 08.154 L48, G-09 08.160 L29 / idx 175 / map 334, G-12 08.157 L68, H-F1–F7 lines, Ch. 2–3, register, summaries, 01.99/08.99 rows) touch no line of §8.156. **Every changed hunk in `08.156-…md` is mine (Part 2); I had edited no other file before the pause.**

**R3 before the edits.** `python3 -I tmp/tools/inbound_citations.py "§8.156 C1" … "§8.159 C2"` (eleven claims, default root) was run **before the first edit**: 355 output lines (claim 63, concept 64, section-only 183). The lines were **not yet disposed** at the pause; they are disposed in §3 below, against the final text (one run covers the pre-pause and post-pause edits, since it was taken on the unedited book).

| # | ID | File:line (working book) | What changed |
|---|---|---|---|
| 1 | F1 = C2-01 | 08.156 L1 (title) | "…not holding against S0202, which rates deterministic assurance in its core;" → "…not holding against S0202 (L37, L443–452);" |
| 2 | F2 = C2-07 | 08.156 L3 | "L499–505" → "L499–506" |
| 3 | F16 = C2-22 | 08.156 L5 | "; draft `a8008c9f0`, committed before step 1" deleted (the hash is in `review/C162-S0597-S0601/STAGE-EVENTS.tsv` and SETTLEMENT.md) |
| 4 | F1, F2 | 08.156 L11 (.1 item 3) | "L499–505" → "L499–506"; "it rates "deterministic assurance" inside its trustworthy core (L624)" → "its evidence matrix rates "deterministic assurance" High (L624; §27, not its core, §25)" |
| 5 | F12 | 08.156 L22 (.2, S0600) | added: answers a "Commissioned question" (L11) … "Yes — and systematically" (L18) |
| 6 | C2-29 (a) | 08.156 L22 (.2, S0600) | added: its table types S1-F004's findings F1–F4 (L35–40) |
| 7 | F12 | 08.156 L23 (.2, S0601) | added: answers a "Commissioned question" (L11), "genuinely at the same architectural altitude" |
| 8 | C2-03; F19 (first half) | 08.156 L24 (.2 Across) | the S0598/S0601 sentence restated as proposed; "S0597's "two independent reasons" (L35) are the reviewer's own two arguments." deleted from .2 |
| 9 | F17 = C2-28 (a) | 08.156 L28 (C1 header) | "the [Ded], supporting/viewpoint" → "the [Ded], supporting, no sub-type fits, consolidation S0597–S0621, F17" (§8.158 C3's existing form, L49) |
| 10 | C2-05 | 08.156 L31 | "refutes independence in §8.06's factor sense (iii), factor-independence (§8.06.2; §8.06 C3, under R ⊆ F); the bridge from shared factors to overlapping blind sets is a hypothesis (§8.06.2) *(…, C2-05)*" — **deviation D-1** |
| 11 | C2-06 | 08.156 L32 | added at the end: in direction with §8.31 C4 … *(…, C2-06)* |
| 12 | F19 (second half) | 08.156 L34 | added to the lineage bullet: S0597's "two independent reasons" (L35) … not two lines of evidence [Int] *(moved from .2 …, F19)* |

**Started, not completed at the pause:** in §8.156, F1 at L38, L39, L41; F2 at L39, L80; C2-04 (Mood bullet and C2 header); F17 in the C2 header; F12 in C3; F4 (L46). No edit outside §8.156 had begun. One transient slip during the pause-window work: an addition to .2's first bullet ("S0600 and S0601 each answer a 'Commissioned question'") was made and removed at once, as it was not the proposal's wording; the net diff holds only the proposal's F12 text (rows 5, 7).

**Deviation D-1 (C2-05, read before citing).** The proposal's text said "the bridge to evidential dependence or overlapping blind sets is a hypothesis (§8.06.2)". §8.06.2 (L27, read) states only "The bridge from factors to blind sets is a hypothesis: that sharing a factor raises the overlap of blind sets". "Evidential dependence" is not in the home, so the cited home would be overstated; the text applied carries the home's own wording ("from shared factors to overlapping blind sets"). Sense (iii) (L26) is as proposed.

**Source and home lines read before the edits:** S0202 L497–512, L581, L589, L609–628 (L611 "27. Evidence Matrix"; L624 the row; L510 "25. Smallest Trustworthy Core"; L511 Candidate 1; L581 Candidate 8; L506 "No universal winner exists."); S0600 L11, L18, L35–40; S0601 L11, L25; S0598 L38–48; §8.06 L24–28; §8.31 C4 L85–93; §8.158 C3 role form (L49).

## 1. Corrections applied after the pause (appended 2026-12-02)

*All by Read then Edit; no scripted replacement on book text. Line numbers are the working book's. Change-log rows: 08.99, four new rows dated 2026-12-02 (one per section file, the last four rows), and annotations appended to rows 260–263 (never rewritten). R3 dispositions are in §3.*

| # | ID | File:line | Applied text (summary) | Change-log row |
|---|---|---|---|---|
| 13 | F1 = C2-01 | 08.156 L38, L41 | S0202's "deterministic assurance" is an evidence-matrix row rated High (§27, L611–628), not a core candidate (§25, L510–589) *(W-03; …, F1 = C2-01)* | 08.99 §8.156 row |
| 14 | F1, F2 | 08.156 L39; References L80 | "in the evidence matrix (§27), with the implication "Integrity" (L624)"; the consistency choice L499–506; References L499–506 | same |
| 15 | F1 (R3) | 08.156 C2 header L36 | "rates "deterministic assurance" in its core" → "its evidence matrix rates "deterministic assurance" High, not a core candidate" (corrected R3 consequence) | same |
| 16 | C2-04 | 08.156 C2 header; Mood bullet; idx L171; map L330 | "[Ded, given A a proposal and the kernel outside B's population, Int]" | same |
| 17 | F17 | 08.156 C2 header | "the [Ded] and [Int], supporting/viewpoint" → "the [Ded], supporting, no sub-type fits, …, F17; the [Int], supporting/viewpoint" | same |
| 18 | F4; F12 | 08.156 C3 L46 | F4's text (S0607 read at §8.158 C2); F12's sentence (S0600's commissioned question) | same |
| 19 | C2-13, C2-04, F1 | 08.156 idx L171 | foregrounding brief "would refute … (factor sense, §8.06.2 (iii))", empty record not establishing it [Int]; the [Ded]'s premises; "(S0202 L37, L443–452; its evidence matrix rating deterministic assurance High, L624, not a core candidate)" | same |
| 20 | F1, G-11, C2-05, C2-04 | map L330 | G-11 merged ("one reviewer's readings of Session 1, citing one another: one voice"); "(factor sense)"; the [Ded]'s premises; "S0202's evidence matrix L624; a consistency choice, L501–506"; "(S0202 L37, L443–452)" for the conditional reading (F1 R3) | same |
| 21 | F12, F18 | TODO T8-06 col 5 and evidence | K5/CON-0143 provisional, the common-tuple reading the book's [Int] (§8.156 C3); S0600 L11 a commissioned question | 08.99 §8.156 row |
| 22 | C2-02 = F21, F5 (Q3) | TODO T8-07 | restated: title, state "unhomed in part", homes, description, evidence "S0609 L63–68; S0361 L70–74 (§9.15 L239)" with S0615/S0620 kept; state stays open | 08.99 §8.158 row |
| 23 | F9 | 08.157 L1; L35 ×2 | the claim sense met in part (§8.91 C6), unknown ≠ false a divergence (§8.31 C2) *(…, F9 = C2-10)* | 08.99 §8.157 row |
| 24 | F8 | 08.157 L1; L10; C3 header L48; L49 | "filename stamps, which the book does not use to order texts"; "medium" the corpus front matter's, for file-system times (L28–33, L48–50), not the ledger's and not for filename stamps *(…, F8)* | same |
| 25 | F16 | 08.157 L5 | "Status: **settled** (review C163, W-01–W-17; `review/C163-S0602/SETTLEMENT.md`)." | same |
| 26 | C2-08 | 08.157 L10; map L331 | "objected for S1-F002's table (S0599 L19–21), without reading the ledger's entries (L45)"; map "(Session 1's voice; Session 2 did not read it, S0599 L45)" | same |
| 27 | F9 (R3) | 08.157 L11 (.1 item 3); C1 header L31 | partial counterpart ("no claim" apart from a claim without standing, not unknown apart from false) *(…, F9 = C2-10, R3)*; header restated to match | same |
| 28 | F10 = C2-09 | 08.157 L32 | no new line of evidence as far as its documents are identified; DOC-13/14 the ledger's relay (S0602 L106–109, L172–178), unchecked | same |
| 29 | C2-12; check 15 | 08.157 L38 | "[Ded, given §8.156 C2's premises]"; "for a discrete record and relational answers [Int] (§8.153 C1)"; close "C-K3 not a logical contradiction [Ded]; KCON-023 in direction [Int]" | same |
| 30 | check 15 | 08.157 L39 | "The book defines" capitalised | same |
| 31 | C2-29 (c) | 08.157 L21 (.2 Extractions, DOC-6) | its candidate decomposition of a KnowledgeProduct `Decision · Method · Binding · Rule · EvidenceRecord · GovernanceCase` (L152–153) — form deviation D-3 | same |
| 32 | C2-11 | 08.157 L69 | "corroborates any particular chronology inversion" | same |
| 33 | C2-12 | 08.157 L71 | "is a logical contradiction (L376–388)" | same |
| 34 | F9, F8, C2-12 | idx L172 | "the claim sense met in part (§8.91 C6), unknown ≠ false a divergence"; "C-K3 not a logical contradiction [Ded] (§8.156 C2)"; "filename stamps" | same |
| 35 | F9, F8 | map L331; 08.SUMMARY L334, L335 | the same two restatements | same |
| 36 | G-05 + F7 | 08.158 L1 (title) | "composite and part-copied files read by Session 1 as single documents in five of six, so oppositions and a position change inside one file or conversation look like separate lines; read as one conversation [Int], they are disagreement and instability within one line, the oppositions themselves standing"; "LR ≤ 1 on an assumed premise (S0607 L24), neutrality its equality case". Filename kept | 08.99 §8.158 row |
| 37 | F3 | 08.158 L3; C3 close L52; References L100 | "§8.160 is cited as settled (C166) *(pointer restated …, F3)*"; "Reconciled at §8.160 C2 (settled): different questions, agreed in direction; "one prompt" not shown; the position change a refinement within one line [Int], not a reversal."; "§8.160" | same |
| 38 | F16 | 08.158 L5 | "Status: **settled** (review C164, W1-01–W1-20, W2-01–W2-20; `review/C164-S0603-S0612/SETTLEMENT.md`)."; the anchors note moved verbatim to `review/C164-S0603-S0612/WINDOW-NOTES.md` as annotation (4) | same |
| 39 | C2-02 (R3) | 08.158 L11 (.1 item 3) | "one item is homed only in part and is recorded as unhomed in part (§8.158.4)" | same |
| 40 | C2-15 | 08.158 L17, L28 | S0607 reads no corpus document (L58); S0604 also verifies v1.1's invariant identifiers (L15, L73); S0606 cross-checked against S1-F003 and S1-F002 (L3), S0604 against v1.1 (L73) | same |
| 41 | C2-29 (b) | 08.158 L25 (.2, S0610) | the nine capabilities, each "MUST EXIST" (L31–43) | same |
| 42 | C2-27 | 08.158 L28 | "how many replies a file holds, beyond S0609's two" | same |
| 43 | C2-02 (R3) | 08.158 C1 header L32 | "S0361's history and provenance in the kernel, audit log a mechanism, unhomed in part (T8-07; …, C2-02, R3)" | same |
| 44 | C2-26 | 08.158 L33 | "(§8.32 C5; not a register verdict)" | same |
| 45 | F13 = C2-19; F14 | 08.158 L34 | F13's text as proposed; close "the knowledge-base dependence layer A's; layer B declines it by default only" | same |
| 46 | C2-02 = F21, F5 | 08.158 L35; close; .4 L60; References L100 | as proposed (S0609 L53 truncated; S0361 L74; partial homes; CON-0017 INVALID, factor of CON-0016 PROVISIONAL); close "homed in part (§8.112.3; §1.16; CON-0017), the kernel's keeping of both open (T8-07)"; .4 "Unhomed in part"; References "CON-0016, CON-0017, CON-0214" | same |
| 47 | C2-21 | 08.158 L37 (S0611 bullet) | as proposed (S0611 L85–87; CON-0260; §8.17 as cited at §8.31) | same |
| 48 | F7; F17 | 08.158 C2 header L41 | "LR ≤ 1 on an assumed premise (S0607 L24), neutrality its equality case"; "the [Ded], supporting, no sub-type fits, …, F17; the [Int], supporting/viewpoint" | same |
| 49 | C2-16 | 08.158 L42 | "no measure was defined (L47)" | same |
| 50 | C2-18; F6 | 08.158 L43 | "neither one author nor several, the replies linked through one principal's prompts (THEORY-MAP L7) *(…, C2-18)*"; "one adviser voice [Int]" | same |
| 51 | F7 (derivation) | 08.158 L45 | the derivation clause replaced as proposed *(…, F7 = C2-17)*; the closing italic as proposed. The definition sentence ("Neutrality is the assumption P(gap \| need) = P(gap \| no need); it is not derived.") untouched; no likelihood gloss introduced | same |
| 52 | F6 | 08.158 L46 | "the census's five refutations, one adviser voice [Int] (§8.154 C1)" — also disposes Part 1's handed R3 line 08.158:46 | same |
| 53 | C2-02, F13, F6, F7 | idx L173 | "S0361's history and provenance in the kernel, audit log a mechanism, unhomed in part (T8-07)"; "too, its "no absolute weight" on a premise not shown"; "one voice [Int]"; F7 wording | same |
| 54 | C2-02, F13, F6 (×2), F7 | map L332 | the same; and "agreed in direction, in part (§8.153 C1, for a discrete record and relational answers [Int])" | same |
| 55 | C2-02, F7 | 08.SUMMARY L337, L338 | the C2-02 and F7 wordings (L338 carries no voice claim: F6 no change) | same |
| 56 | F16 | 08.159 L5 | "Status: **settled** (review C165, W1-01–W1-17; `review/C165-S0613/SETTLEMENT.md`)." | 08.99 §8.159 row |
| 57 | F15 (Q5) | 08.159 L18 | "Complete ([a standard analysis textbook])"; WINDOW-NOTES C165 L13 annotated | same |
| 58 | F11 = C2-23 | 08.159 L30 | "S0585 critiques the adviser's judgement; whether it is that critique saved later or a parallel one is not shown (§8.154.2; §8.154 C2 [Int]), and its file lies in another folder *(…, F11 = C2-23)*" | same |
| 59 | C2-25 | 08.159 C2, new bullet L37 | the Projection bullet as proposed | same |
| 60 | annotations | 08.99 rows 260–263 | an italic annotation appended to each row's last cell (F1/F2; F8/F9; C2-02/F7; F11) | — |

**Not edited, as directed:** §8.159 L43 (Part 3, D2-14); §8.159 L36 (Part 1, G-08); §8.158 L45's definition (plant P2); §8.159 L28 (plant P3; `diff` against HEAD: unchanged); C2-28 (b) (Q4, open). The register is not touched by Part 2 (it shows Part 1's changes; all rows keep 14 fields).

**The status-line house form (for Part 3's §8.160 L5):** `Status: **settled** (review C16x, <W-ranges>; \`review/C16x-<window folder>/SETTLEMENT.md\`).` Draft hash, "committed before step 1" and "settlement in" are removed; an anchors note moves to the window's WINDOW-NOTES.md as an annotation; "Filename kept; the title was restated at review (…)" stays.

## 2. Deviations

- **D-1 (C2-05).** "evidential dependence" dropped: §8.06.2 L27 states only "The bridge from factors to blind sets is a hypothesis" (§0).
- **D-2 (map L330, G-11 with F1/F2).** G-11's "one reviewer's readings" was merged once, not repeated after the existing phrase: "one reviewer's readings of Session 1, citing one another: one voice (§8.156.2 Across; §8.155 C2)". Coordination wording only; no content added.
- **D-3 (C2-29 (c), form).** The proposal gives a separate sentence; the DOC-6 extractions in .2 L21 are one semicolon list of that source's items, so the same content and line reference were inserted as a list item ("its candidate decomposition of a KnowledgeProduct `…` (L152–153)"). No content differs.
- **D-4 (F17, "example" clause not applied).** F17's second clause ("where the item is an instance of §8.06 C4's frame, tag it "example"") names no item; no tag was changed under it. Recorded for the carry list with carry item 5 (role sub-types).
- **D-5 (R3 consequences corrected in edited sections, beyond the proposal's listed lines).** Each restates a line that contradicted an applied correction inside the same section: §8.156 C2 header "in its core" (F1); §8.157 L11 and C1 header (F9); §8.158 L11 and C1 header (C2-02); map L330 and idx L171 "(S0202 L37, L443–452)" (F1). No verdict beyond the correction's own changed.
- **D-6 (C2-21 marker; C2-29 (b) placement).** C2-29 (b) was placed after S0610's "existing law" sentence in .2, where the bullet already gives (L33–45) for the same capabilities; that older range is left as it is (it includes the header row and the quotation at L45), recorded, not changed.

## 3. R3 dispositions (the run before the first edit; 355 lines)

**Claim lines (63), individually:**

| Target | Line | Disposition |
|---|---|---|
| §8.156 C1 | 08.00:172 | unaffected (pointer to §8.156 C1; restates no corrected clause) |
| §8.156 C1 | 08.00:173 | unaffected ("corroborates nothing" in the copy model only: as C1 still says) |
| §8.156 C1 | 08.00:177 | unaffected (§8.162 row; sign not fixed, as C1) |
| §8.156 C1 | 08.99:266 | unaffected (history row) |
| §8.156 C1 | 08.157:34, :48, :49, :50 | unaffected (undeclared descent, §8.06 C3; "not shown independent"; :49 edited for F8, the §8.156 C1 pointer unchanged) |
| §8.156 C1 | 08.158:41, :43, :45, :80 | unaffected (copy model; sign not fixed; :43, :45 edited for C2-18/F6 and F7, the C1 citations unchanged) |
| §8.156 C1 | 08.158:46 | corrected (F6, "[Int]"; Part 1's handed reassess line closed) |
| §8.156 C1 | 08.162:33 | unaffected (sign not fixed, §8.156 C1) |
| §8.156 C1 | map 331, 332 | unaffected (pointers; 331 and 332 edited for other items) |
| §8.156 C2 | 08.00:172 | corrected (C2-12: "not a logical contradiction [Ded]") |
| §8.156 C2 | 08.99:261, :264, :268 | unaffected (history rows; 261 annotated for F8/F9 only) |
| §8.156 C2 | 08.157:38, :71 | corrected (C2-12) |
| §8.156 C2 | 08.158:42 | unaffected (G-06, Part 1; S0601's altitudes) |
| §8.156 C2 | 08.160:43 | **reassess, handed to Part 3**: "not contradictory, agreed [Ded]" restates §8.156 C2 without the premises C2-04 now carries; §8.160 is Part 3's |
| §8.156 C3 | 08.00:173; 08.158:42; map 332 | unaffected (T8-06 pointers) |
| §8.156 C3 | 08.158:47 | unaffected ("§8.156 is not edited" states window C164's W9; §8.156 C3 now cites §8.158 C2's reading of S0607 (F4), consistent with L47) |
| §8.156 C3 | 08.160:43 | unaffected (type match, T8-06) |
| §8.156 C3 | TODO:16 | corrected (F12, F18) |
| §8.157 C1 | 08.158:33; 08.159:27; map 446 | unaffected (KCON-025, KCON-023, R_K input; not the UNKNOWN clause) |
| §8.158 C1 | ch0 TODO:28 | unaffected by Part 2 (list C, nine capabilities as input); note: its "S0604's `Invariant` at another altitude" follows G-06's old word (Part 1's) — carry list, not fixed |
| §8.158 C1 | 08.159:27 | unaffected (S0603 on S0205) |
| §8.158 C1 | 08.160:31 | unaffected as a T8-07 pointer (proposal R3, integration §5); its "the unhomed History ≠ Provenance ≠ Audit Log" now reads "unhomed in part" at T8-07 — noted for Part 3 / carry, not edited (§8.160 is Part 3's) |
| §8.158 C1 | 08.160:44 | unaffected (F-1…F-5 reported, not shown) |
| §8.158 C1 | TODO:17 | corrected (T8-07 restated) |
| §8.158 C1 | map 333 | unaffected (C165 line) |
| §8.158 C2 | 08.159:30 | unaffected (presumption of shared lineage; L30 edited for F11) |
| §8.158 C2 | 08.161:57 | unaffected (presumption; "the critic's" a voice label, proposal R3) |
| §8.158 C2 | TODO:16 | unaffected (T8-06 evidence pointer) |
| §8.158 C3 | 08.00:175, :177; 08.99:264, :266; 08.160:29, :34, :41, :87; 08.162:33; map 334 | unaffected (C3's file-structure reading and "a refinement within one line [Int]" unchanged; F3 restates only C3's pointer to §8.160) |
| §8.159 C1 | 08.00:176; 08.99:265; 08.161:55; map 335 | unaffected ("settled" no act; lineage presumption) |
| §8.159 C1 | 08.161:57 | unaffected (whose voice not shown: as L30 still says) |
| §8.159 C2 | 08.00:176; 08.99:265; 08.161:35, :42, :43, :64 | unaffected (S0581's core with K, F13a input, Zero Lens; C2-25 adds a bullet and changes none of these) |

Count: 63 lines; corrected 6 (08.00:172 for C2-12; 08.157:38; 08.157:71; 08.158:46; TODO:16 under §8.156 C3; TODO:17); reassess 1 (08.160:43, handed to Part 3); unaffected 56, two with notes for the carry list (ch0 TODO:28; 08.160:31).

**Concept lines (64), as a class:** every line cites CON-0125 (hosted at §8.156 C1). No correction changed CON-0125 or its use at C1 (C2-05 adds "factor sense" in C1's body, consistent with CON-0125's factors). Unaffected.

**Section-only lines (183), as a class:** they cite §8.156–§8.159 as sections, not a corrected clause. Each line was not re-read individually; a grep of the corrected strings ("in its core", "no counterpart in D", "of medium confidence", "unhomed (T8-07)", "the bound LR ≤ 1", "not a contradiction", "draft in review", "Rudin", "same conversation holds S0585") over the working book finds them outside history rows (08.99, `review/`) only as generic phrases about other content ("no counterpart in D", "not a contradiction" in other sections); the specific restated forms ("claim sense with no counterpart", "C-K3 … not a contradiction") occur nowhere; §8.160 L31's "unhomed" is listed above. Unaffected.

## 4. X-2 rows (items that add or re-home a citation)

| Item | Cited home or source line | Phrase read | Judgement |
|---|---|---|---|
| C2-05 | §8.06.2 L27 | "The bridge from factors to blind sets is a hypothesis" | consistent after D-1 |
| C2-06 | §8.31 C4 | the cited reading | consistent |
| C2-04 | S0602 L260, L278–279; S0597 L21; DOC-15 = S0187 (CORPUS-ALLOWED) | A a proposal; the kernel outside B's population | consistent |
| F1 | S0202 L611 "27. Evidence Matrix", L624 the row; L510 "25. Smallest Trustworthy Core", L511–589 | an evidence-matrix row rated High, not a core candidate | consistent |
| F2 | S0202 L499–506 | the consistency choice, L506 "No universal winner exists." | consistent |
| F4 | §8.158 C2 L47 | S0607's two diagnoses | consistent |
| F12 | S0600 L11, L18; S0601 L11 | "Commissioned question" | consistent |
| F18 | K5, CON-0143 (provisional) | one standing per item, scope, time and axis | consistent (the common-tuple reading tagged the book's [Int]) |
| F8 | S0602 L26–33, L46–50 | `timestamp_source: filesystem-mtime`; "the corpus itself rates its own timestamps as medium confidence" | consistent |
| F9 | §8.91 C6 L86–92; §8.31 C2 | "no claim" by scope; absent gives F by decision | consistent |
| F10 | S0602 L106–109, L172–178 | DOC-13 L175 "History matters ≠ everything must be event sourced" relayed | consistent |
| C2-08 | S0599 L19–21, L45 | "KCON-013/017/018 were not read — outside this review's read scope" | consistent |
| check 15 | §8.153 C1 L47 | "for a discrete record and relational answers [Int]" | consistent |
| C2-29 (c) | S0602 L150–154 | the six-part decomposition | consistent |
| C2-02 = F21 | S0609 L53; S0361 L74; §8.112.3 L79; §1.16 L41; CON-0016, CON-0017, CON-0148; §9.08 | "The Kernel should preserve domain history and provenance. The rest are mechanisms." | consistent for the source and the four partial homes. **§8.28 C1 / §8.31 C5 (carried from the proposal, "per C2, acc."): consistent in part** — §8.28 C1 reads "The kernel owns the mechanism, not the domain meaning", and §8.31 C5 records "mechanism" there as a homonym of S0204's; the edited text says only "mechanism kept apart from domain meaning", which both homes state, but §8.28's kernel owns the mechanism where S0361 puts mechanisms outside the kernel. Recorded for the carry list; text applied as approved |
| F5 | register CON-0017 (INVALID), CON-0016 (PROVISIONAL) | as quoted | consistent |
| T8-07 homes | as C2-02 | — | consistent |
| F3 | §8.160 C2 L41 (iii); §8.160 L5 settled | "a refinement within one line [Int]"; "Reversal is not shown" | consistent |
| F6 | §8.154 C1 L40 | "the census's "five independent refutations", one adviser voice [Int]" | consistent |
| F7 | S0607 L22–24 | "no better than it supports X is absent because X is unnecessary" | consistent (the premise is the source's; no likelihood gloss added) |
| F13 | S0608 L44–50, L93–94 | "participant/context-relative"; "no entropy value can carry absolute epistemic weight"; whose 𝒦 open | consistent |
| C2-15 | S0604 L15, L73; S0606 L3; S0607 L58 | "cross-checked against S1-F003 and S1-F002"; "verification of v1.1's invariant identifiers" | consistent |
| C2-16 | S0604 L47 | "no quantity was ever defined" | consistent |
| C2-18 | THEORY-MAP L7 | the adviser: "an unattributed assistant-style reply" | consistent |
| C2-21 | S0611 L85–87; CON-0260; §8.17 L73 via §8.31 L27, L120 | "excluded here without argument"; "a projection, never a source"; "a rule, not a kernel element" | consistent (the reason is §8.17's, two truths otherwise, as §8.31 relays it) |
| C2-26 | §8.32 L91; §8.159 L27's form | C5 "validated at the C39 review … not a register verdict" | consistent |
| C2-29 (b) | S0610 L31–43 | the nine items | consistent |
| F11 | §8.154 L36, L52; CORPUS-ALLOWED (S0585 under `brainstorming/kernel/`, S0613 under `brainstorming/phase_measure_theory/`) | "whether S0585 is that critique saved later or a parallel one is not shown" [Int] | consistent |
| C2-25 | S0613 L23, L64–70; §8.153.2 L38 (S0581 L660); CON-0260 | "can only be applied to"; "operates on a projection of the core's preserved relational state" | consistent |
| F15 | §8.159 L18; index L5 names rule | — | not a citation change; ruling applied (Q5) |

## 5. Open, carried, left undone

- **Q4, C2-28 (b): OPEN, not edited, carried** (the role tag of §8.156 C3's judgement of S0600's type set).
- **Carry-list items found (not fixed):** ch0 TODO:28 "`Invariant` at another altitude" (G-06's consequence, Ch. 0); §8.160 L31 "the unhomed History ≠ Provenance ≠ Audit Log" (now "unhomed in part"; Part 3's file); §8.160 L43 "[Ded]" without C2-04's premises (handed to Part 3 as reassess); §8.28 C1's "mechanism" against S0361's (X-2 above); F17's "example" clause (D-4); 08.SUMMARY block 12 preface L325 is Part 3's / the main proposal's.
- **Left undone:** nothing in Part 2's approved scope. Not committed.
