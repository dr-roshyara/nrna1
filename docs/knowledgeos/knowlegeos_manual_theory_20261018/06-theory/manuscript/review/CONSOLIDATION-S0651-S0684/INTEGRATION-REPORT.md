CONSOLIDATION S0651–S0684: INTEGRATION REPORT

Integration reviewer, Rulebook v1.5. Frozen copy: `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/BOOK-UNDER-REVIEW` (called `<copy>` below). Read-only throughout. I edited, created and committed nothing in the repository.

## 0. Starting-context disclosure (D-T1)

| Injected item | Used? |
|---|---|
| The reviewer system prompt, which makes the commission, REVIEWER-INSTRUCTIONS and REVIEWER-NOTE binding | used |
| The user's global CLAUDE.md (Anthropic SDK notes) | not used |
| The project CLAUDE.md and .claude/CLAUDE.md (PublicDigit product rules, EP/EKS process, session-log, plan and commit rules) | not used. Those rules are for implementation sessions; I am a read-only reviewer and wrote no session log, plan or commit. |
| The git status snapshot (branch election-flow-updated; modified and untracked files) and recent commit subjects (f9eec9a2b, 39769425d, bcc42954c, 5a9b59f14, ce755320f: reports saved with sha256) | seen, not used as evidence. I ran no git command. |
| The SessionStart hook output (MEMORY, CONTEXT and session-log excerpts: "consolidation S0651–S0684 commissioned", "GE built the frozen copy at 07f7c66cd", "dispatched A, B, C, D, E, G, H; D2, E2 on Sonnet") | seen. I used only the fact that D2 and E2 ran on another model, to read the paired-review differences. I did not open those files. |
| The MCP server instructions (artifacts, docs, meetings) | not used. Nothing was published or sent outside. |
| The context-compaction summary of my own earlier work in this session | used as my working notes. It is listed under item 16 as process context, not evidence. |

## 1. Summary (at most 10 lines)

1. Findings confirmed:
   - High (3): E-01, A-01, A-02.
   - About 70 normal or low across D/D2/E/E2/G/H, and the A/B/C rotation sets.
   - Rejected: F15, F17, F22, F24, F23's Part B "outsides", and H's and G's "inside" calls at 08.180:35 and index L197.
2. Most frequent defect in §8.180–§8.187: a settled home cited without its scope, missed in seven of the eight windows:
   - §8.142 C1 "relative to Req and stated inputs";
   - §8.143 C1 "in form for Req's answers only";
   - §8.178 C2 "relative to the regimes listed".
3. X-2: 92 citation-edit rows, 0 marked not consistent. Each window still has at least one confirmed defect in settlement-edited text. The check caught none (0 caught; 17 missed; 6 with no row).
4. K12 qualifier tool: the false-alarm rate is 97.2% as reported and 98.3% after removing duplicates. Its real catches (6 unique) are all scope drops of the kind in line 2. The tool missed at least one drop (08.SUMMARY block 13, L377).
5. The reconstruction subsections are faithful to the sources (no major theory loss). §8.180.2 and §8.181.2 Across cite book homes, contrary to the template (D-10/F13a). §8.184–§8.187 Across carry lineage only, so they are correct.
6. Carry item 6: T8-06–T8-10 all remain open. Carry item 7: §8.28 C1 against S0361 is a homonym (C-15), accepted.
7. Unhomed: no TODO entry left without a home. Six contributions are not entries. §8.175 C2 and THEORY-MAP L268 are not reached by any window.
8. Order of work: drafts committed before step 1 in C186–C190 (C186 by 10 s; the others in the same second). The record cannot settle the order for C191–C193.
9. The Professor's §5 lessons are mostly borne out (table 11).

Process independence: I did not write any of the reviewed work and had no contact with its authors. I worked from the commission's file list, the copy, the allowed corpus and my own scratch directory. My verdicts rest on my own reads of the cited lines, except where a row says "accepted on reviewer evidence".

## 2. Findings

Severity: H = high, N = normal, L = low. Verdict: C = confirmed, R = rejected, M = modified.

The last seven columns (window, source, text, subsection, checklist class, role, X-3) are filled for §8.180–§8.187 only. Window = C186 §8.180, C187 §8.181, C188 §8.182, C189 §8.183, C190 §8.184, C191 §8.185, C192 §8.186, C193 §8.187. Text: D = draft text, S = settlement-edited text.

Limit: where the source is given as "per rep.", I took the source field from the reviewer's report and did not re-read it. The checklist class is my assignment.

| ID (merged) | Location | Verdict | Sev | Note | Window | Source | Text | Subsection | Class | Role | X-3 |
|---|---|---|---|---|---|---|---|---|---|---|---|
| E-01 (=E2 F8a part) | §8.187 C2 L37; L64; index L202; map L361; SUMMARY L393 | C | H | Drops §5.4 C2's "then it is eligible, subject to authorization" half. "A re-derivation within §5.4 C2's form" is false: §5.4 C2 lets a count settle eligibility. | C193 | S0682 L132–158 | S | C2 | carried qualifier dropped; overstated lineage | core | — |
| E-02 | §8.187 | C | N | per E | C193 | S0682 | S | C2/C3 | derivation missing a premise | application | argument fragmented |
| E-03 | §8.187 | C | N | no X-2 row | C193 | S0682/S0680 | S | C3 | missed existing home | application | — |
| E-04 = F8(b) | §8.187, index L202 | C | N | F8(a) is the exclusivity at SUMMARY L393, folded into E-01 | C193 | S0682 | S | C4 | "what does not hold" stronger than its claim | core | — |
| E-05 | §8.183 (C189's R3 edit) | C | N | defect introduced by an R3 edit | C189 | S0662 | S | C4 | carried qualifier dropped | application | — |
| E-06 | §8.184; index L199 | C | N | §8.143 C1 scope missing despite C188 W-01 | C190 | S0669–S0672 | S | C1 | carried qualifier dropped | core | — |
| E-07 (+ §8.186 title part) | §8.186 C3 | C | N | §8.178 C2 "relative to the regimes listed" missing | C192 | S0680 L100–230 | S | C3 | carried qualifier dropped | core | — |
| E-08 | §8.185 | C | N | per E; accepted on E's evidence | C191 | S0673–S0677 | D | C2 | evidence class confused | application | mechanism misread |
| E-09 = F3 | §8.185 | C | N | — | C191 | S0675 | D | C3 | divergence in method missed | core | relationship missed |
| E-10 = F6 | §8.186 | C | N | — | C192 | S0678/S0679 | D | C1/C2 | derivation missing a premise | application | derivation overlooked |
| E-11 = F13(i) | §8.185 C3 | C | N | two equivalence definitions; one unhomed | C191 | S0675/S0676 | D | C3 | missed existing home | supporting (notation) | contribution not integrated |
| E-12 = F14 | §8.184–§8.187 headers | C | N | window administration in headers | all E windows | — | D | headers | — (form) | record of the estate | — |
| E-13 = F17 | line refs | C | L | L413→L409; L236→L235 | C191/C192 | S0674 L404–416 | D | reconstruction | — (citation) | supporting | — |
| E-14 = F4 | §8.185 C3 | C | N | Docx: 548 w:p, 521 non-empty, 250 in 7 tables. "Primary authority" at P548, UNRESOLVED at P374, "reasoning base" at P469. The book's count of 541 cannot be reproduced. | C191 | S0675 (docx) | D | C3 | evidence class confused | record of the estate | — |
| E-15 | §8.186 | C | N | per E | C192 | S0678–S0680 | D | C4 | overstated lineage | application | — |
| E2 F1 (+H note) | §8.187 C1 | C | N | definition not quoted whole: "for all relevant states S" dropped; list cut at L1235 | C193 | S0682 L1186–1270 | S | C1 | source's grade raised | core | argument fragmented |
| E2 F2 | §8.187 | C | N | — | C193 | S0682 | S | C3 | derivation missing a premise | application | limitation omitted |
| E2 F5(a)(b) | §8.185 | C | N | — | C191 | S0673/S0674 | S | C2 | source's grade raised | application | home misapplied or source narrowed |
| E2 F7 | CON-0221 only | M | N | CON-0221 confirmed as missed home; §8.148 and §8.135 rejected | C190 | S0671 | D | C2 | missed existing home | supporting | — |
| E2 F9 (= G T02) | §8.185 | C | N | Divergence in method understated despite C189 W-01. The warrant-versus-basing ambiguity. | C191 | S0675 | S | C3 | divergence in method missed | core | relationship missed |
| E2 F10 | §8.185 | C | L | — | C191 | per rep. | D | — | homonym misread | supporting | — |
| E2 F11 | §8.186 | C | N | — | C192 | S0680 | D | C3 | derivation missing a premise | application | derivation overlooked |
| E2 F12 | §8.187 | C | L | — | C193 | S0682 | S | C4 | — (wording) | supporting | — |
| E2 F18 | §8.186 | C | L | — | C192 | per rep. | D | — | overstated lineage | supporting | — |
| G-1 | §8.184 C3 L51 and title L1: "standing by act (§8.93 C1)" | C | N | Homonym "determination" read as agreement with governance standing. No X-2 row. | C190 | S0671/S0672 | S | C3 | homonym misread | core | mechanism misread |
| G-2, G-3, G-4 | §8.180–§8.187 concordance | C | N/L | accepted on G's evidence | various | — | — | — | homonym misread (G-2) / other | — | — |
| H-01 = B-05 | gloss | C | N | resolved at normal: nothing depends on the gloss | — | — | — | — | — | — | — |
| H-02 | concordance | C | N | — | — | — | — | — | — | — | — |
| H-03 | — | R (recommendation) | — | not a defect | — | — | — | — | — | — | — |
| D-01 = F08 | THEORY-MAP L488 | C | N | Pointer stale: the content is at L496, L509, L511. Nothing is missing. | C186 | S0651 | no X-2 row | — | — (pointer) | record of the estate | — |
| D-02 | §8.180 L35 | C | N | Drops "relative to the regimes listed" and "in the book's sense of candidate" (§8.178 C2). H's "inside" rejected. | C186 | S0651–S0654 | S | C1 | carried qualifier dropped | core | — |
| D-03 | §8.180 L50 | C | N | — | C186 | per rep. | D | C3 | divergence in method missed | core | relationship missed |
| D-04 | §8.180 L58 | C | N | no X-2 row | C186 | per rep. | S | C4 | carried qualifier dropped | core | — |
| D-05 = F06 | §8.183 header L50 | M | N | Header only. Index L198 and map L357 omit the evaluation segment, so nothing is dropped there. | C189 | S0662 | S | C2 | carried qualifier dropped | core | — |
| D-06 | §8.183 | C | N | — | C189 | S0662 | S | C3 | missed existing home | application | — |
| D-07 | §8.181 | C | N | — | C187 | S0655–S0657 | S | C2 | carried qualifier dropped | core | — |
| D-08 = F02 | §8.181 | C | N | no X-2 row | C187 | S0655 | S | C1 | missed existing home | application | — |
| D-09 | §8.181 | C | N | S0656 (B)'s richer substrate not carried (see unhomed) | C187 | S0656 (B) | D | reconstruction | — | supporting | contribution not integrated |
| D-10 = F13a | §8.180.2, §8.181.2 Across | C | N | Across cites book homes; §8.181.2 L16 grants itself an exception | C186/C187 | — | D | .2 Across | overstated lineage | record of the estate | — |
| D-11 | §8.180–§8.181 | C | N | accepted on D's evidence | C186/C187 | per rep. | D | — | evidence class confused | application | — |
| D-12 = F13b | Across | C | N | — | C186 | — | D | .2 | overstated lineage | record of the estate | — |
| D-13 | §8.183 | C | N | window IDs used as homes | C189 | — | S | C1 | missed existing home | record of the estate | — |
| D-14 = F14 | headers | C | N | window administration in headers | C186 | — | D | headers | — | record of the estate | — |
| D-15 | §8.182 L39 | C | N | regime homonym | C188 | S0658–S0661 | S | C2 | homonym misread | core | mechanism misread |
| D-16 | §8.183 | C | N | Resolved over D2's "valid": the definition of error is unstated. Settlement text, no home citation. | C189 | S0662 L360–373 | S | C3 | derivation missing a premise | core | limitation omitted |
| D-17 = F09 | §8.180 | C | N | — | C186 | per rep. | D | C2 | evidence class confused | application | — |
| D-18 = F10 | §8.180 | C | N | settlement text, no home citation | C186 | per rep. | S | C3 | derivation missing a premise | application | derivation overlooked |
| D-19 (≈ partly D2) | §8.180 | C | N | — | C186 | per rep. | D | C4 | "what does not hold" stronger than its claim | application | — |
| D-20 | §8.180 | C | N | — | C186 | per rep. | S | C1 | carried qualifier dropped | core | — |
| D-21 | §8.182/§8.183 | C | L | accepted on D's evidence | C188/C189 | per rep. | D | — | — | supporting | — |
| D2 F01 | §8.182 L29; §8.183 | C | N | Contested-class home (§9.18 L67) missed: "contested" occurs 0 times. C193 W2-10 was not carried back. | C188/C189 | S0658–S0662 | D | C1 | missed existing home | core | — |
| D2 F03 | §8.181 | M | N | A restatement omits a second divergence. Not a qualifier drop. | C187 | per rep. | D | C2 | divergence in method missed | core | relationship missed |
| D2 F04 | §8.181 | M | N | as F03 | C187 | per rep. | S | C2 | divergence in method missed | core | relationship missed |
| D2 F05 | §8.183 | M | N | as F03 | C189 | S0662 | S | C1 | divergence in method missed | core | relationship missed |
| D2 F07 (= E pattern) | index L197; map L356 | C | N | Drops the scope "for truth and for choosing a theory". G's "inside" rejected. | C188 | — | S | index/map | carried qualifier dropped | record of the estate | — |
| D2 F11 | §8.181 | C | N | Monotonicity premise missing. The X-2 row is not on the defect's point. | C187 | per rep. | S | C3 | derivation missing a premise | application | derivation overlooked |
| D2 F12 | §8.181/§8.182 | C | N | "reached" read as convergence; settlement text, no home citation | C187 | per rep. | S | C3 | overstated lineage | application | — |
| D2 F16, F18, F19 | §8.180–§8.183 | C | N/L | accepted on D2's evidence | various | per rep. | D | — | evidence class confused (F16); other | supporting | — |
| D2 F21 | §8.182 L44 | M | N | Not a divergence in method. Cites S0527 L588 at §8.143 C1 without "in form for Req's answers only". | C188 | S0527 L588 (cited) | D | C2 | carried qualifier dropped | core | — |
| D2 F15 | index | R | — | true as restricted | — | — | — | — | — | — | — |
| D2 F17 | — | R | — | — | — | — | — | — | — | — | — |
| D2 F22 | — | R | — | not a finding | — | — | — | — | — | — | — |
| D2 F23 (Part B "outsides") | — | R | — | a header silent on a body result is not "outside" its qualifier | — | — | — | — | — | — | — |
| D2 F24 | "(C4)" pointer | R | — | resolves to C4 L60 | — | — | — | — | — | — | — |
| A-01 | §6.5 C2; map L386 | C | H | The partial-enforcement instance is withdrawn at §6.5 L64, so "I-5 breached" at map L386 is wrong. | rotation | — | — | — | — | — | — |
| A-02 | §8.6 C4 | C | H | "Never overcount" is false in weight: the section's own joint LR is 0.667 against single LRs of 1.5. | rotation | — | — | — | — | — | — |
| A-03, A-04, A-05, A-07, A-08 | Ch. 6 / §8.00–§8.30 | C | N | verified by grep | rotation | — | — | — | — | — | — |
| A-10 | map L78 | M | N | map has "unless the interface is declared" | rotation | — | — | — | — | — | — |
| Other A findings | rotation | C | N/L | accepted on A's evidence, not re-read | — | — | — | — | — | — | — |
| B-01–B-04, B-06–B-11, B-21 | rotation | C | N | present in the copy | — | — | — | — | — | — | — |
| B-02 | rotation | M | N (not H) | consistent with A-05; merged | — | — | — | — | — | — | — |
| Other B findings | rotation | C | N/L | accepted on B's evidence | — | — | — | — | — | — | — |
| C-01, C-09, C-11 | rotation | C | N | verified | — | — | — | — | — | — | — |
| C-15 | §8.28 C1 against S0361 | C | N | homonym (carry item 7), accepted on C's evidence | — | — | — | — | — | — | — |
| C-22 | — | C | L | instances to record (see unhomed) | — | — | — | — | — | — | — |
| Other C findings | rotation | C | N/L | accepted on C's evidence | — | — | — | — | — | — | — |

## 3. Paired reviews (§8.180–§8.183: D/D2; §8.184–§8.187: E/E2)

| Section | Found by both | Found by the first only | Found by the second only | Verdicts that differed, and how I resolved them |
|---|---|---|---|---|
| §8.180 | D-01/F08, D-10/F13a, D-12/F13b, D-14/F14, D-17/F09, D-19 (partly) | D-02, D-03, D-04, D-18 (=F10, both in effect), D-20 | F24 (rejected) | D-02: H's "inside" rejected. D-18 = F10 merged. |
| §8.181 | D-08/F02, D-10/F13a (Across) | D-07, D-09 | F03, F04, F11, F12 | F03/F04 reclassed from qualifier drop to divergence in method. |
| §8.182 | F21 ≈ D-15 neighbourhood (different lines) | D-15 | F01, F07, F21 | F07: G's "inside" rejected. F21: modified. |
| §8.183 | D-05/F06, D-16 (D2 "valid") | D-06, D-13 | F01 (second part), F05 | D-16: D's defect upheld over D2's "valid". D-05: header only. |
| §8.184 | E-06 ≈ E2 F7 area, E-12/F14 | E-06 | F7 (modified: CON-0221 only) | — |
| §8.185 | E-09/F3, E-11/F13(i), E-14/F4, E-13/F17 | E-08 | F5, F9, F10 | E-14: E's count correct; the book's 541 is not reproducible. |
| §8.186 | E-10/F6 | E-07, E-15 | F11, F18 | — |
| §8.187 | E-01/F8(a), E-04/F8(b) | E-02, E-03 | F1, F2, F12 | F1 merged with H's note. |

Counts per section of confirmed or modified findings, after merging:

| Section | H | N | L | Total |
|---|---|---|---|---|
| §8.180 | 0 | 11 | 0 | 11 |
| §8.181 | 0 | 7 | 0 | 7 (the Across finding shared with §8.180 is counted once) |
| §8.182 | 0 | 4 | 0 | 4 |
| §8.183 | 0 | 6 | 1 | 7 |
| §8.184 | 0 | 3 | 0 | 3 (+ G-1 = 4) |
| §8.185 | 0 | 6 | 2 | 8 |
| §8.186 | 0 | 4 | 1 | 5 |
| §8.187 | 1 | 5 | 1 | 7 |

Limit: where D2's or E2's findings span sections, I assigned them to the section named in the finding's own line reference. The counts are ±1 at the boundaries.

## 4. R3: inbound citations of confirmed corrections

I ran `inbound_citations.py --root <copy>` for 23 claims (output: 1290 lines in scratch `r3.txt`). Claim-level citing lines were disposed one by one. Concept-tag matches (CON-0156 / CON-0010 tags, register rows) were all judged "not affected": none quotes the corrected wording. Section-only lines were judged by sampling.

| Corrected claim (finding) | Inbound line | Disposition |
|---|---|---|
| §8.187 C2 (E-01) | §8.187 L37 (the home) | needs the change: drop "a re-derivation within §5.4 C2's form"; carry "then eligible, subject to authorization" |
| | §8.187 L38, L39 [Ded] | stays true for the refutation half; L39 needs the same change, because its conclusion must not exclude establishment under §5.4 C2's form |
| | §8.187 L64 (challenges: "the strongest home, §5.4 C2, cited") | needs the same change |
| | index L202 | needs the same change |
| | THEORY-MAP L361 | needs the same change |
| | 08.SUMMARY L393 (read earlier) | needs the same change, and the exclusivity is removed (F8a) |
| | change log 08.99 L305 | not affected (record) |
| §5.4 C2 (outbound check for E-01) | §8.62 L36, L130; §8.68 L20, L22, L76; §8.70 L19, L101; §8.138 L123; 05.00 L18, L30; index L84 | not affected. They cite the non-compensatory half correctly. |
| §8.184 C3 (G-1) | §8.184 L1 (title) and L51 | needs the same change: "standing by act (§8.93 C1)" read as agreement with the homonym |
| | §8.184 L37 ("admission … in direction with standing by act") | needs a different change: there the governance sense is the right one, so only the "in direction" grade needs checking |
| | §8.186 L27, L39 (carry "homonym of the book's governance determination, §8.93 C3, C4") | stays true |
| | §8.186 L32, L40 ("determination kept from extraction (§8.184 C3)") | stays true |
| | index L201; map L360 | not affected |
| §8.185 C3 (E-09, E-11, E-14) | §8.186 L34, L51, L58 | stays true (they cite the experiment and substrate, not the count or the equivalence) |
| §8.183 C3 (D-16) | §8.184 L51, L53, L59 | stays true |
| §8.182 C1 (F01 contested class) | §8.183 L60, L64, L66; §8.184 L51, L60 | L66 needs the same change (the contested class, §9.18 L67, to be cited). The rest stay true. |
| §8.181 C2 (F03/F04: second divergence) | §8.182 L26, L30; §8.183 L28, L34, L72; §8.184 L57; §8.185 L48, L50, L61, L79; §8.187 L50, L55 | §8.185 L61 and L79 ("in form with §8.181 C2's reading") need the same change if C2 is narrowed. The rest stay true. |
| | index L198–L202; map L357–L361 | not affected (window summaries) |
| §8.180 C1 / C2 / C4 (D-02, D-03, D-04, D-20) | 12 / 31 / 29 claim lines, mainly §8.181–§8.187 and index/map | Lines that repeat the §8.178 topic phrase without "relative to the regimes listed" need the same change: index L195; map L355; §8.181 L72-type mentions; SUMMARY L377 (hand-found). The rest stay true. Not every one of the 72 claim lines was read in full; the remainder was sampled. |
| §8.186 C3, C4 (E-07) | §8.187 L27 ("its content is homed at §8.186 C4 and C3") | stays true |
| §6.5 C2 (A-01) | THEORY-MAP L386 | needs the same change |
| §8.6 C4 (A-02) | per A's R3 list | accepted on A's evidence; not re-run |

Limit: the R3 run did not cover §8.14 C5 or §6.5 C2 / §8.6 C4. For these I relied on the reviewers' R3 lists.

## 5. Conflicts between reviewers

| Conflict | Resolution |
|---|---|
| D-16 (defect) against D2 ("valid") | D upheld: the definition of error is unstated in §8.183. |
| D-02 against H (08.180:35 "inside") | D upheld: two qualifiers are dropped. |
| F07 against G (index L197 "inside") | F07 upheld: the scope is dropped. |
| B-02 (H) against A-05 (N) | N, merged. |
| H-01 against B-05 | the same item, N. |
| E2 F7 three homes against E (one) | only CON-0221 confirmed. |
| D2 F03–F05 as qualifier drop against D's silence | reclassed as divergence in method. |
| E-14 count against the book's 541 | E upheld. 541 cannot be reproduced. |

## 6. Rotated-chapter defects and concept verdicts (Ch. 6, Ch. 8 §8.00–§8.30)

| Item | Result |
|---|---|
| A's concept verdicts | accepted. A-01 and A-02 are high. |
| B's concept verdicts | accepted. B-02 lowered to N. |
| C's concept verdicts | accepted on C's evidence. C-01, C-09 and C-11 re-verified. |
| Carry item 7 (§8.28 C1 against S0361) | C-15: homonym, not a conflict. Accepted. |
| Carry item 6 (T8-06–T8-10) | All open. T8-07 named as input at §8.182 L25, L30. T8-09(a) receives input at §8.181 L38, L46, L64 and §8.185 L48, L61, L79. T8-09(b) unchanged (§8.185 L62). T8-06, T8-08 and T8-10 are borne on but not named. §8.187 C3 and C4 bear on T8-07. |

## 7. Qualifier check (K12)

| Reviewer | Flags disposed | Confirmed | False alarm | Note |
|---|---|---|---|---|
| A | 33 | 0 | 33 | |
| B | 57 | 2 | 55 | |
| C | 48 | 0 | 48 | |
| D | 90 | 1 | 89 | another 110 provisionally false alarms; 17 not judged; 127 out-of-scope flags not authoritatively disposed |
| D2 | 90 | 10 | 80 | 127 not judged |
| E | 123 | 1 | 122 | |
| E2 | 123 | 2 | 121 | |
| G, H | — | — | — | ran no tool |
| Total, as reported | 564 | 16 | 548 | false-alarm rate 97.2% |
| After removing duplicates (integration) | 351 | 6 | 345 | 98.3% |

Part B "outside" findings:
- D2's F23 set: all rejected.
- No other reviewer reported a confirmed "outside".

Drops found by hand that the tool missed:
- 08.SUMMARY block 13, L377: drops "relative to the regimes listed" (out of the tool's scope).
- E-01 (the §5.4 C2 half): an omitted conjunct, not a qualifier word.
- G-1: a homonym, not a qualifier.

## 8. Checklist classes per section

These are counts of confirmed findings by class. Home and lineage evidence is in table 2.

| Class | 180 | 181 | 182 | 183 | 184 | 185 | 186 | 187 |
|---|---|---|---|---|---|---|---|---|
| missed existing home | 0 | 1 | 1 | 3 | 1 | 1 | 0 | 1 |
| divergence in method missed | 1 | 2 | 0 | 1 | 0 | 2 | 0 | 0 |
| carried qualifier dropped | 3 | 1 | 2 | 2 | 1 | 0 | 1 | 1 |
| homonym misread | 0 | 0 | 1 | 0 | 1 | 1 | 0 | 0 |
| evidence class confused | 2 | 0 | 0 | 0 | 0 | 2 | 0 | 0 |
| derivation missing a premise | 1 | 1 | 0 | 1 | 0 | 0 | 2 | 1 |
| source's grade raised | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 1 |
| "what does not hold" stronger than its claim | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 1 |
| overstated lineage | 1 | 1 | 0 | 0 | 0 | 0 | 2 | 1 (E-01) |

Home evidence used:
- §8.142 C1;
- §8.143 C1 (incl. L70, L77);
- §8.178 C2 (L34, L44, L66);
- §9.18 L67 and L70;
- §8.93 C3, C4;
- §5.4 C2 (05.04 L58–62);
- CON-0221;
- §8.106 C2.

## 9. Reconstruction subsections (§8.18n.2)

| Section | Verdict |
|---|---|
| §8.180.2, §8.181.2 | Faithful. The Across part cites book homes, against the template (D-10/F13a). §8.181.2 L16 grants itself an exception. |
| §8.182.2, §8.183.2 | Faithful. The minor omissions recorded in the C189 settlement remain: the estimator form, Q_f/Q_n/Q_u, and the justification relationship (L1865). |
| §8.184.2–§8.187.2 | Faithful. Across carries lineage only, so it is correct. C191 Appendix A and C192 (S0678's KST point) carry minor omissions. |
| All | Window administration remains in the section headers (D-14, E-12). No major theory loss. |

## 10. X-3 (one class per confirmed reconstruction miss)

| Class | Count | Sections |
|---|---|---|
| mechanism misread | 3 | §8.182 (D-15), §8.184 (G-1), §8.185 (E-08) |
| relationship missed | 6 | §8.180 (D-03), §8.181 (F03, F04), §8.183 (F05), §8.185 (E-09, F9) |
| derivation overlooked | 3 | §8.180 (D-18), §8.181 (F11), §8.186 (E-10/F11) |
| argument fragmented | 2 | §8.187 (E-02, F1) |
| limitation omitted | 2 | §8.183 (D-16), §8.187 (F2) |
| home misapplied or source narrowed | 1 | §8.185 (F5) |
| contribution not integrated | 2 | §8.181 (D-09), §8.185 (E-11) |

Not tagged, per the commission: missed home, dropped qualifier, overstated lineage.

This is a lower bound. Only misses that a reviewer found and I confirmed are tagged, and no reviewer re-read every source in full.

## 11. Carry list

| Item | State |
|---|---|
| 6: T8-06–T8-10 | open; see table 6 |
| 7: §8.28 C1 against S0361 | resolved as a homonym (C-15) |
| C187 W-11 ("in form") | not carried forward: missing again in E-06 and F21 |
| C188 W-01 (§8.143 C1 scope in index rows) | not carried: E-06 and F07 recur |
| C189 W-01 (divergence in method) | not carried: F9 and F10 recur |
| C189 W-13 (lineage in Across) | carried in §8.184–§8.187 |
| C190 W-13 (determination homonym) | G-1 recurs in the same window |
| C193 W2-10 (contested class) | not carried back to §8.182 and §8.183 (F01) |
| Other items in CARRY-TO-S0651-ONWARD | no change found by any reviewer; not re-verified item by item |

## 12. Unhomed contributions

| Item | Evidence |
|---|---|
| chapter_06/TODO.md | no entry left without a home |
| chapter_08/TODO.md (L16–21) | T8-06–T8-10 open (see above) |
| Contributions that are not entries | D-09 (S0656 (B)'s richer substrate); E-11/F13 (two equivalence definitions); B's §8.12 C5 bypass and timing; C-22 (instances to record); minor omissions recorded in the C189 settlement, C191 Appendix A (S0673 time-dependence; S0674 overlapping states; S0675 polarity of the reconstruction test; L2 distance; Knowledge Boundary; abstraction levels) and C192 (S0678's KST point) |
| The §8.178 topic | reached as input at §8.180, §8.181, §8.183–§8.187; reached directly at §8.186 through S0680 (L108, L222, L230). Not decided. |
| The warrant fork (§8.106 C2; T9-20) | reached at §8.180, §8.184 C3, §8.185, §8.186, §8.187 C3. G's warrant-versus-basing ambiguity bears on it (F9). |
| The candidate fork (§8.175 C2) | not reached |
| THEORY-MAP L268 | not reached |

## 13. The Professor's lessons (HANDOVER-S0685 §5)

| Lesson | Verdict |
|---|---|
| Carry the scope of a settled home every time it is cited | borne out: the most frequent defect, in seven of eight windows |
| X-2 rows marked consistent are not evidence of consistency | borne out: 0 of 17 caught |
| Homonyms (determination, regime) need explicit marking | borne out (G-1, D-15); §8.186 shows it working |
| Fresh reviewer (W2) for C193 improves step 2 | not decidable: C193 still carries E-01 (H) |
| Across sections should carry lineage, not homes | borne out from §8.184 onward; missed in §8.180–§8.181 |
| Other §5 items | not decidable from the files allowed |

## 14. X-2 per window

| Window | Rows | Not consistent | Caught | Missed (row marked consistent) | No row |
|---|---|---|---|---|---|
| C186 | 11 | 0 | 0 | D-02, D-20 | D-04, D-01 |
| C187 | 15 | 0 | 0 | F04, D-07, F11 (the row is not on the defect's point) | D-08/F02 |
| C188 | 9 | 0 | 0 | D-15, F07 | — |
| C189 | 10 | 0 | 0 | D-05/F06, D-06, D-13, F05, E-05 | — |
| C190 | 16 | 0 | 0 | E-06 | G-1 |
| C191 | 12 | 0 | 0 | F9, F5 | — |
| C192 | 9 | 0 | 0 | E-07 (+ title) | — |
| C193 | 10 | 0 | 0 | E-01 | E-04, E-03 |
| Total | 92 | 0 | 0 | 17 | 6 |

- Excluded, as settlement text with no home citation: F1, F2, F12, D-16, D-18, E-02.
- C189's count is 10. An earlier extraction gave 19 because it over-captured disposition rows.

## 15. Order of work (W9/K8)

| Window | Finding from STAGE-EVENTS, WINDOW-NOTES and SETTLEMENT |
|---|---|
| C186 | Draft committed before step 1 (8e915baed at 20:29:21; step 1 at 20:29:31). |
| C187, C189 | Draft committed in the same second as step 1. |
| C188, C190 | Draft committed in the same second as the brief. C188's carry (21:10:02) shares a second with C187's settlement commit. |
| C191 | No draft-commit row; the settlement names 68df5ac6b. Order not established. |
| C192 | No draft commit named. Order not established. |
| C193 | "Draft and carry a051edb5c" suggests a combined commit after step 1. The record cannot establish the order. |
| All | Step 2 followed the previous settlement. |

This is an interpretation. Same-second timestamps cannot show which came first. Committing the draft before step 1 is recorded only for C186.

## 16. Concordance (G/H; C3-TERMS, 13 terms)

| Term | Lines listed | Judged by integration | Confirmed corrections |
|---|---|---|---|
| determination | per G/H | the §8.184 L1, L37, L51 and §8.186 L27, L32, L39, L40 sample | G-1 (§8.184 L1, L51) |
| regime | per G/H | §8.182 L39 | D-15 |
| candidate / §8.178 phrase | per G/H | §8.180 L35, index L195, SUMMARY L377 | D-02, SUMMARY L377 |
| contested | 0 occurrences in §8.182–§8.183 | yes | F01 |
| other 9 terms | per G/H | not independently judged | G-2–G-4, H-02 accepted on evidence |

Limit: I did not open C3-TERMS.tsv. The per-term counts of lines listed are G's and H's, not mine.

## 17. Coverage gaps

| Gap | Effect |
|---|---|
| The REVIEW-REPORT-W1/W2 files and the 8 window inventories | not read by me (allowed but not needed). Step-2 reviewers' claims were not cross-checked against them. |
| C3-TERMS.tsv | not read (see table 16) |
| D's 127 out-of-scope K12 flags | not disposed by any reviewer |
| R3 for §8.14 C5, §6.5 C2, §8.6 C4 | not run by me; reviewers' lists used |
| Many A/B/C findings | accepted on reviewer evidence, not re-read |
| Sources not opened (S0681, never-open; sources after S0684) | items in §8.187 that depend on S0681 are unverified |
| Some section assignments for D2/E2 findings | taken from the reviewer reports; ±1 at the boundaries |

## 18. Access deviations (mine)

| Deviation | Weight |
|---|---|
| I read the C190–C191 SETTLEMENT, WINDOW-NOTES and STAGE-EVENTS through the harness's saved tool-output file (`/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/tool-results/b7zh2wxym.txt`), which lies outside the repository. | Low. The content is identical to the allowed files. |
| I wrote the C192–C193 window records into scratch (`.../scratchpad/cons-I/w192-193.txt`). | A copy of allowed files, against the commission's line "files you may copy to scratch: none". Disclosed; low effect. |
| One `ls` of my own scratch directory. | None. |
| A grep with a path to a nonexistent `08.SUMMARY.md` under chapter_08 in the copy; the file was not found. | None. |
| No listing or recursive search over book or corpus folders. No git command. Nothing in `00-access/`. | — |

Reviewer access deviations: none was reported to me that would change a verdict. I checked a sample of findings against the copy (E-01, A-01, A-02, D-02, D-05, F07, E-14, G-1); all reproduce.

## 19. Files opened and commands run

Files opened (the paths in the consolidation folder are under `.../06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/`):
- INTEGRATION-COMMISSION.md, REVIEWER-NOTE.md, SCOPE.md;
- REPORT-A, REPORT-B, REPORT-C, REPORT-D, REPORT-D2, REPORT-E, REPORT-E2, REPORT-G, REPORT-H;
- `03-methodology/REVIEWER-INSTRUCTIONS.md`;
- CARRY-TO-S0651-ONWARD.md;
- HANDOVER-S0685.md (L42–57 only);
- ROLE-CLASSIFICATION-PROPOSAL.md (CONSOLIDATION-S0378-S0402);
- SETTLEMENT.md, WINDOW-NOTES.md and STAGE-EVENTS.tsv for C186–C193.

Copy files, read by targeted line or grep (all inside `<copy>`):
- §8.180–§8.187;
- 05.04 L58–62; 05.00 L18;
- 08.00-index L18, L28–34, L178, L188, L195–202;
- THEORY-MAP L78, 182, 278, 337, 347, 354–361, 386, 396, 425, 435, 450, 488, 496, 501, 503, 509, 511, 537;
- 08.SUMMARY L39–40, L377, L391, L393;
- chapter_04/TODO.md L1–15; chapter_06/TODO.md L7–19; chapter_08/TODO.md L16–21;
- §8.178 L34, L44, L66; §8.143 L70, L77; §8.148 L31; §8.154 L51, L56; §8.166 L54–59; §8.176 L1, L39;
- §8.14 L57; §9.18 L70, L94;
- §6.5 L54–64; §6.3 L50; §6.1 L68;
- §8.06 L68–69; §8.08 L52; §8.02 L31; §8.15 L41; §8.16 L115; §8.11 L9, L77; §8.17 L9; §8.13 L60, L89;
- §8.20 L54, 61, 67, 122, 266; §8.22 L106; §8.24 L84;
- §3.10 L42;
- CONCEPT-REGISTER (copy) CON-0221.

Corpus (allowed list only):
- CORPUS-ALLOWED.tsv (greps);
- S0682 L786–795, L1186–1270;
- S0680 L100–230;
- S0674 L404–416;
- S0673 (grep);
- S0662 L360–373, L425–430;
- S0675 docx (paragraph counts by a read-only zipfile script).

Commands:
- cat/sed/awk/grep reads of the files above by full path;
- the scratch helpers p.py and g.py (numbered lines and regex context by key);
- ch8files.txt built from the index (no listing);
- X-2 row extraction into scratch x2-<window>.txt;
- `python3 -I tmp/tools/inbound_citations.py --root <copy> --help`;
- `python3 -I tmp/tools/inbound_citations.py --root <copy>` for §8.187 C2–C4, §8.186 C3–C4, §8.185 C3–C4, §8.184 C1, C3, C4, §8.183 C1, C3, C4, §8.182 C1–C2, §8.181 C1–C3, §8.180 C1–C4 and §5.4 C2, written to scratch r3.txt and summarised with grep/awk;
- the qualifier_check / register_home_check / undefined_terms outputs as reported by reviewers (not re-run by me);
- one `ls` of my scratch directory;
- a mkdir of my scratch directory.

No git, diff or cmp. No write to the repository. Nothing sent to any outside service.

Scratch directory: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/scratchpad/cons-I` (r3.txt, ch8files.txt, p.py, g.py, x2-*.txt, w192-193.txt).
