S0685–S0723 PART 2 VERIFIER REPORT

Verifier: the only settlement verifier of the merged stage 2 Part 2, on Sonnet 5.5 (claude-sonnet-5-5), under Rulebook v1.6 §6.5 control 2 as the Principal amended it on 2026-12-04T14:48:21Z. Fresh session. Judgements are on fidelity, never on the finding or its severity.

## 0. Starting context, independence, State check, deviations

**Independence.** I am not the editor, not an author of any wording verified, not a reader or the integration reviewer of this consolidation, and I verified no other Part. Process independence only.

**Starting context.**
- Instruction files: the user's global `~/.claude/CLAUDE.md`, the project `CLAUDE.md` and `.claude/CLAUDE.md`.
- A git-status snapshot and five recent commit subjects. The status lists the Part 2 files as modified, and the subjects mention the merged Part 2 verifier commission, its GE check and the one-verifier decision.
- MCP server instructions.
- None of this showed me an outcome of this settlement. I used none of it to judge. I ran no git command.

**State check: PASSED.**
- All 21 sha256 values match the commission's table (`sha256sum` compared with `diff`: ALLMATCH).
- Section files and TODO.md have no line added or removed.
  - Changed-line sets against the frozen copy: 74 section lines plus 4 TODO lines, equal to the record's §0 table line for line.
  - Index 43 → 46 lines (copy to working; Part 1 added one, Part 2 appended two).

**Access deviations (disclosed).**
- Three Bash calls were refused by the permission classifier because I broke the "no listing, no glob" rule:
  - one `ls` of the `chapter_09` folder;
  - one glob over `02.08-*.md`;
  - one glob over `08.14-*.md`.
- Each was denied before returning any content. I then named each file explicitly, resolving file names through the chapter index by fixed-string search.
- Nothing from `00-access/`, no excluded or non-allowed corpus file, no `REPORT-A/D/D2/G/H`, no Part 1 verifier report, no `QUALIFIER-PART-A.txt`, no `DISPATCH-RECORD.md`.
- Nothing was written inside the repository. All scratch output is under `/tmp/claude-1891886374/s/344914960976/scratchpad/verifier-part2/`.

**Method.**
- Word-level diff of every changed line against the frozen copy (`worddiff.txt` in scratch).
- Cited homes and sources read whole.
- Counter-evidence searches by fixed string or regex inside the Part 2 files and the cited homes only. They are **not exhaustive**.
- Edits not listed below as "in part" were checked against the cited homes and found to carry their qualifiers.

## 1. Edits table (record §1, numbered as in the record)

Search legend:
- **CE-a**: replaced or old wording searched in the Part 2 files (sections, index, summary, map, register, TODO).
- **CE-b**: the cited home or source lines read whole.

Limit: only these files and the cited lines. A search miss is not absence.

### 1.1 §9.10–§9.18 (B, C, N, A-04)

| # | Finding | Read | Judgement | Phrase | Counter-evidence | Reason / exact fix |
|---|---|---|---|---|---|---|
| 1 | B-01 | §9.12 L47, L51, L93–94, L123 | faithful | "for the per-carrier rule "a revocation of a carrier revokes only the adoptions of that carrier", (B) agrees with (A) under disjunction; whether every per-carrier rule coincides… is not shown" | CE-a: "coincid", "per carrier", "lifting" in §9.12, summary, map, TODO: no old form left | The rule is quoted as at L93 "(for example …)". The scope is one rule. |
| 2 | B-07 | §9.8 L50 (Lemma D, whole) | **faithful in part** | L186 "H1′, H2, H3, F26 settled for the cut, CE defined and deterministic (met on D, for Θ_f) and a cut that crosses no recorded loss … §9.8 L50" | CE-b | §9.8 L50 also states, from Part 1 (A-06), "θ(u) is fixed by a stated meta-evaluator or root for policy items (F31, L68)". L186 enumerates "Lemma D's premises" without it. Reader B read the copy, which predated A-06. **Fix:** L186 insert ", θ(u) fixed by a stated meta-evaluator or root for policy items (F31)" before "and a cut that crosses …". L194, which says "including …", is faithful; add the same clause there for consistency. |
| 3 | B-08 | §8.15 C4–C5, §8.17 C2 (L34–41), L47, L108; register CON-0083, CON-0217, CON-0224 | faithful; minor note | "'unsatisfiable' holds under reading (ii) only (E10's history counted from establishment), a fork"; "not Ch. 2 §2.8.8's E10 (CON-0083)" | CE-b: CON-0083 book_location is Ch. 2 §2.8.8 ✓; reading (ii) text ✓ | "S0117's and S0164's criterion" goes beyond §8.17 L47, which says S0117's. S0164 L2235–2246 lists E1–E10 under the same names, E10 worded "Same mechanism, multiple runs", "Supporting". Same fix as #30. |
| 4 | B-09 | §9.16 L217–223, L329; §9.19 L42, L149; §9.10 L251 | **faithful in part** | §9.10 L5/L272 "turn 7 placed no item" / "turn 7 placed none"; §9.13 L327 "evaluation at a cut is delegable, §9.16 R4a" | CE-a: "turn 7"; CE-b | (a) The cited note, §9.10 L251 (like §9.19 L42), says only "§9.16 R1 has no row for the six claims". No cited passage says turn 7 placed no item. §9.16 L439 states "under R4a [CE] is not placed in the kernel". (b) §9.16 L329 says "Evaluation for **other questions** stays delegable (§9.7 step 4)"; the owner check evaluates CE* for transfers. **Fix:** replace "turn 7 placed no item"/"turn 7 placed none" with "§9.16 R1 has no per-item placement row (§9.19 L42)". At L327 replace "evaluation at a cut is delegable" with "evaluation for other questions stays delegable (§9.16 L329)". The other B-09 sites (§9.10 L194, L230; §9.12 L75) are faithful. |
| 5 | B-10 | §9.11 L96; §9.16 L344, L357, L366 | faithful | "Decided: reading (i), F36, 18 → (c), L96; §9.16 L366" | CE-a | L96 and L366 say exactly that. |
| 6 | B-11 | §9.19 L149, L338, L396; §9.10 L174, L179; §9.11 L51 | faithful | "fails, since G7 reads Q4 as g1 (U2 (a); §9.19 L338)" | CE-a: "Q4 … absent/undecided" | L396: "the vacuity test for Q4 is decided (record-and-dump with a constant class fails)". |
| 7 | B-12 | §9.11 L27, L73–82 | faithful | "for law 16, a past cut is an observer of the current state only up to recorded losses … 'Expressible' here means reducible to T conditions … not the I_R sense of L27" | CE-b | Matches step 5 (L80) and steps 2–3. |
| 8 | B-13 | S0990 L1925–1990 and S1519 L208–220 (via CORPUS-ALLOWED) | faithful | "the composition rules establish" [L1950]; "S₁ ∧ S₂ ⇒ S (L1953, in meaning)"; "[L1962]"; "[L1968–1976]"; "reads that experiment as a refutation … [S1519 L215], an argument, not the book's verdict" | CE: S0990 L1986+ ("Contract(A,B)") and S1519 L215 read | L1950, L1953, L1962 and L1968–1976 are exactly as quoted. S1519 L215 reads §91.74 as refuting §91.73 for lack of a non-interference premise. S0990's later "interface contracts" section is not a premise of §91.73. |
| 9 | B-14 | §9.11 L116, L119 | faithful | "(a miss is a miss within that scope; …)" | CE-b | The hedge matches the §9.13 L308 / §9.14 L229 usage. |
| 10 | B-15 | S0875 L1688–1706 | faithful | "KnowledgeOS … [S0875 L1690–1704]" | CE-b | "KnowledgeOS should return" is at L1692; "rather than" at L1700. |
| 11 | B-16 | S0969 L1243–1260 | faithful | "[S0969 L1245–1258]" | CE-b | L1245 is the Experiment 15 heading; L1258 is "OrderingUncertain." |
| 12 | B-18 | §9.11 L3, L7, L9–11; index L41; §9.1 L92 | **faithful in part** | L7 "(here: the book's own items proposed for the kernel, the K? sense; not a source's proposed kernel, Ch. 8, nor §9.1 C6's instance of the type …)" | CE-b | The sentence asks whether "the type of §9.1 C6" expresses every law "for kernel candidates". §9.1 L92 defines "A kernel candidate is (𝒮, X, M, G, I_S, I_T, I_R, out, Req)". Index L41 (Part 1, verified) lists §9.1 C6's "instance of the type" as a sense of "kernel candidate". The gloss excludes the sense its own sentence uses and names a K? sense that index L41 does not list. No cited passage shows L7 uses the K? sense. **Fix:** "(here in §9.1 C6's sense, an instance of the type, to which the laws apply (index L41); not a source's proposed kernel, Ch. 8; the K? mark's sense is a third use; consolidation S0685–S0723, B-18)". If the Professor keeps the K? sense, cite the passage and add the sense to index L41. |
| 13 | B-19 | §9.13 L8, L37, L48, L53, L146, L197–202, L206 | faithful | "a U is an answer, not a refusal: its "refusal reason", the Principal's wording, decision 3, names what the U rests on" | CE-b | |
| 14 | B-23 | §9.14 L92, L117 | faithful | "(Ded; derived by a reviewer at turn 7, B1-02; corrected at C19, T1-13)" | CE-b | |
| 15 | A-04 | §9.1 L113 | faithful | "inside result 5's class (sufficient)" | CE-a | §9.1 L113 says the conditions are sufficient, not necessary. |
| 16 | C-01 | §9.22 L17, L61–68, L140, L143, L161; §9.15 L176, L203, L281; §9.16 L74, L370, L388 | **faithful in part** (section sites faithful; index L25 note and CON-0193 follow-up not) | §9.15 L176 "not a primitive in the P-field or P-axiom sense … R7 survives only as the P-concept test, and its (ii) "decides nothing" (§9.22 L66)" | CE-a: "R7", "primitive" across Part 2 files; CE-b: rows 25 and 28 are "I, W" (§9.22 L106, "I … Classed W (world assumption)") | The section notes carry "in these senses". Index L25 says only "superseded in frame by deliverable 1 (ii) … occurrence a world assumption", and the CON-0193 follow-up says "superseded in frame". Both drop the sense limit (P-field and P-axiom) and "R7 survives as the P-concept test". **Fix, index L25:** "(since answered for the P-field and P-axiom senses by deliverable 1 (ii), §9.22 L161: occurrence a world assumption, §9.22 rows 25, 28; R7 survives as the P-concept test only, §9.22 L66; consolidation S0685–S0723, C-01)". **CON-0193 follow_up and history entry:** same wording instead of "superseded in frame". |
| 17 | C-02 | §9.19 L396; §9.10 L179 | faithful | "Q4's reference is g1's class (§9.19.9; §9.19 L396; §9.10 L179); the obstacle is removed"; "R7 (ii) now applies to candidates read by g1" | CE-a | L396 quoted exactly. The row's status word "untouched" remains beside the note; acceptable. |
| 18 | C-03 | §9.16 L344, L357, L359, L366 | faithful | "the retained fields and the recording of a removal decided in v3 (L344, L357 …)"; "F36 options adopted"; "adopted provisionally (R7)" | CE-a | The still-open items match R5's own "Open: dropping identities; how long tombstones are kept". |
| 19 | C-05 | §9.17 L130, L137, L141–143, L164 | faithful | "or authenticated acceptance (a kernel attestation, assumed unforgeable, R3 (c))"; "given that the list is exact and the old carrier lost no member before it (R3 (b)'s premises)" | CE-a | |
| 20 | C-07 | §9.18 L224, L227–231 | faithful | "marks where the record is also in D_W (check 33: 311 of 311; records outside D_W, which breach a W clause, were not compared, L228)" | CE-b | L228: "The 89 records outside D_W … not compared"; L231: a breach takes the record out of D_W. |
| 21 | C-09 | §8.14 L54, L58; §8.17 L69; §9.15 L155 | faithful | "§8.14 C5 and CON-0212 bear on L4, transcription completeness, not on K1" | CE-b | §8.14 C5 cites "§9.15 L4"; §8.14 has no "K1"; L155 names L4 "transcription completeness". |
| 22 | C-10 | S0078 L246–250; S0090 L11; S0071 L74; §9.15 L105, L154, L299, L303 | faithful | "L248 corrected from "L250""; "S0090 (L11, at L105) and S0071 (L74, at L154)" | CE-b | "START 35/35" is at L248. S0090 L11 and S0071 L74 are as cited. The three §9.17 rows are held (see §4). |
| 23 | C-11 | §9.19 L396 | faithful | "*(when this was written; since U2 (a) … Q4's reference is g1's class …)*" | | |
| 24 | C-13 | §9.17 L87, L114; §9.16 L322 | faithful | "Ded for the consequences; definition for K2-d/w/r"; "Ded for checks 24b and 24h; … check 24l, a model check, form only" | | L87: "a re-axiomatisation, not a derivation". |
| 25 | C-14 | register CON-0271, CON-0272 | faithful | "moved to the class rule g1 below, L192; G8 is CON-0272, provisional" | | |
| 26 | C-16 | §9.18 L248, L258, L261; TODO T9-25 | faithful | "CE*'s values" | | L258: W's class after removal "is not shown (T9-13)". |
| 27 | N-01 | §9.16 L366 | faithful | "(Decided: reading (i), F36 after turn 7, 18 → (c), L366 …)" | | |
| 28 | N-02 | §9.14 L47, L161 | faithful | "pairs suffice for every base over the language iff h ≤ 2 (the converse under realisability …)" | | |

### 1.2 §9.19–§9.23 and TODO

| # | Finding | Read | Judgement | Phrase | Counter-evidence | Reason / fix |
|---|---|---|---|---|---|---|
| 29 | E-04 | §9.19 L246, L264, L293 | faithful | "for s₀ without kind i (T4; premise carried …)" | CE-a: "T4", "by kind". Residue: §9.19 L226 and L318 (see §3) | |
| 30 | E-13 | §8.23 L117; §8.17 L34–41, L47; S0164 L2235–2266; S0117 L204–236; CON-0153, CON-0083 | **faithful in part (minor)** | "they are S0117's criteria (§8.17 L47), which S0164 carries" | CE-b | The home part is right (§8.23 L117 homes S0164 L2235–2264 at §8.15 C4–C5 and §8.17 C2). §8.17 L47 says only that E1–E10 there are S0117's. "which S0164 carries" is not in L47, and the record says the relation was "reduced to what §8.17 L47 states". S0164 L2246 words E10 as "Same mechanism, multiple runs", "Supporting"; S0117 §3 words it as a history over time, "maturity evidence only". **Fix:** "they are S0117's criteria (§8.17 L47); S0164 lists E1–E10 under the same names (L2235–2246), its E10 worded 'Same mechanism, multiple runs', 'Supporting'; the fork concerns S0117's E10, §8.17 C2". |
| 31 | E-20 | register CON-0016 (PROVISIONAL), CON-0064; BOOK-OUTLINE L13 | faithful | "~ (CON-0016, provisional; the row copied ✓ from BOOK-OUTLINE L13 …)" | CE-b | BOOK-OUTLINE L13 reads "✓ (CON-0016, scoped)". |
| 32 | A-03 | §9.1 L92 | faithful | "out the reply map of result 8" | | |
| 33 | E-02 | §9.13 L122; §9.21 L99 | faithful | "for roots and grants based on a root, by D only (M6); … a delegated grant's act time is read, §9.21.4 L99" | CE-a: "by D only" | §9.21 L99: "their Ded holds only for grants based on a root". |
| 34 | E-08 | §9.21 L106 | faithful | "§9.21 L106" | | |
| 35 | E-11 | §9.8 L69 | faithful | "rests on CON-0134, in its restated form" | | Exact quotation. |
| 36 | E-12 | §9.20 L13, L90, L92, L136 | faithful | "current authority (CE*'s value)" | CE-a: "standing" in §9.20 | Other uses of "standing" remain at L12, L158, L165, L180. They are not named by E-12 and are partly §9.1 C4's toy-state label. Observation only. |
| 37 | E-07 | §9.22 L161, L164; §9.21 L106, L111 | faithful | "minimality of the state for Req's core"; "a minimal state for Req's core" | CE-a: "minimal for … core" | |
| 38 | E-21 | §9.21 L111 | faithful | "Ded (the Professor's), for review" | | |
| 39 | E-10 | §9.19 L274, L313 | faithful | "with P(E) *(T10's premise …)*" | CE-a: T10 | L274: "let E = … with P(E)". |
| 40 | E-05 | §9.22 L14, L52, L160; §9.23 L14, L41, L59, L62; index L32, L33; summary L39; map L569, L570 | **faithful in part** | §9.23 L62 "…the others are derived …; all given a Req-meeting system over D, not shown (L41)" | CE-a: "L-mono", "forces no", "not forced" | The premise at its home (§9.22 L52, §9.23 L41) concerns the independence models: "Req per state holds in each by the monotonicity argument". L62's "all" also covers "the others are derived", and the derivations from AoT cite no such premise. L14, L59, index L33, summary L39 and map L570 correctly confine it to the models. **Fix, L62:** replace "all given a Req-meeting system over D, not shown (L41)" with "the independence results (the models) given a Req-meeting system over D, not shown (L41)". Residue: §9.22 L18 and L104 (see §3). |
| 41 | E-09 | §9.22 L18, L158, L160 | faithful | "as used at L158 and L160" | | L18 does not use the edit ban. |
| 42 | E-18 | §9.23 L49, L73, L80 | faithful | "law 8 on the Int reading of "silently" (L49)"; "in record-label form" | | |
| 43 | E-01 | §9.23 L46, L59, L62 | faithful | "origin's independence open under (b) (T9-26); the rest derived" | | |
| 44 | E-22 | §9.21 L111; §9.22 L164–165; §9.23.4 | faithful | "state minimality settled by Question O (c) … field minimality P-field's test, in progress, D-05"; "answered in part by §9.23, §9.22 L165" | | |
| 45 | A-12 (TODO) | §9.9 L118; §8.166 index row | faithful | "S0630's list, read at §8.166 C2–C3 (window C172), to compare likewise" | | Same as the Part 1 §9.9 L118 text. |

### 1.3 Index, summary, map

I confirmed by script that every "After" in record §2a equals the working line, and every "Before" equals the frozen copy. The only exception is map L141, which Part 1 changed (see §1.5).

| # | Finding | Judgement | Note |
|---|---|---|---|
| 46 | B-06 | faithful | §9.10 L160 and L9, L97, L157 read. |
| 47 | B-02 | faithful | §9.12 L47. |
| 48 | B-03 | faithful | §9.14 L47, L161. |
| 49 | C-12 | faithful | §9.15 L67 ("its own premises"). |
| 50 | C-01, C-03 | #18 faithful; C-01 part as #16 | |
| 51 | C-06 | faithful | §9.18 L38, L173. |
| 52 | E-03 | faithful | §9.19 L29, L240, L253–256. |
| 53 | E-02, E-07 | faithful | |
| 54 | E-05, E-22 | faithful | Index L32 L-mono "a sketch" ✓; "the premise given" ✓. |
| 55 | E-05, E-18 | faithful | Index L33 confines the premise to the models. |
| 56 | B-20 | faithful | All six terms present, each with a home line I checked (§9.22 L58; §9.23 T1; §9.18 L192, L82; §9.19.9; §9.20 L69). |
| 57 | B-19, E-12, E-19 | faithful | "refuse", "standing", T1–T4, L6–L10a and M1–M6 lines checked (§9.13 L37, L48, L53, L146, L206; §9.20 L5, L136; §9.22 L69, L165; §9.23 T1–T4). |
| 58 | B-21 | faithful | CON-0188–0192 role cells are "core"; the role criteria (removal test) give core for Req, the laws classification, the inputs, CE* and the Helly result. No role cell was edited by Part 2 (checked: the role column differs from the copy only for CON-0117, CON-0269 and CON-0270, Part 1). |
| 59 | B-04, B-05 | faithful | §9.13 L170, L194. |
| 60 | E-17 | faithful | §9.19 L238, L264, L35, L386. |
| 61 | E-14 | faithful | §9.20 L69, L84, L117. |
| 62 | E-05 | faithful | as #40, summary L39 |
| 63 | E-16 | faithful | I checked every TODO status cell: T9-01–T9-08, T9-11, T9-13, T9-15, T9-18, T9-23 and T9-24 are open; T9-14, T9-21, T9-26–T9-28 are listed in the lines that follow. |
| 64 | E-15 | faithful | §9.22 L169. |
| 65 | C-07 (map L550) | faithful | |
| 66 | C-08 (map L567) | faithful | Register CON-0261 is VALIDATED; §9.17 L87 "validated". |
| 67 | E-05, E-18 (map L569, L570) | faithful | |
| 68 | C-04 (map L572) | faithful | §9.16 L227–228, L235, L253 (the "third difference"). |

### 1.4 Register

All 41 changed cells match the record's before and after (before equals the copy; after equals the working book): 0 mismatches. The diff of the register against the copy shows the 20 Part 2 rows changed only in the claimed columns.

| # | Row · column | Judgement | Note |
|---|---|---|---|
| 69 | CON-0188 meaning, follow_up | faithful | §9.10 L39, L62, L75 are given as "since given"; the follow-up names T9-01. |
| 70 | CON-0189 meaning | faithful | The finding names it. §9.11 L80, L82. |
| 71 | CON-0190 meaning | faithful | |
| 72 | CON-0193 follow_up | **faithful in part (minor)** | See #16: "superseded in frame" drops the sense limit and "R7 survives as the P-concept test". The finding's impact column names the row. The meaning cell still says "R8 (c) under §9.16 R7 adopted provisionally (occurrence a world assumption, Int)". That is v5 history with its own qualifier "Int"; no change required. |
| 73 | CON-0194 follow_up, meaning | faithful | |
| 74 | CON-0264 meaning | faithful | The finding names it. §9.17 L130, L137, L164. |
| 75 | CON-0273 meaning | faithful | |
| 76 | CON-0274 meaning, basis | faithful | T1 is at L238, T2 at L240–241 ("Under the closed reading, EF, H-down, H-mono and P closed under union"), and L317 lists T1, T3, T7, T8, T9 and T10. The addition of T7 and T8 to reader E's list is supported by L317. |
| 77 | CON-0276 meaning | faithful | |
| 78 | history entries (9 rows) | faithful in content; **editorial defect** | In CON-0189 and CON-0190 the history ends with a stray `"` (raw TSV: `…status unchanged"`). In the CON-0189 entry `expressible" (B-12)` has an unmatched quote, and in the CON-0190 entry `coinciding" scoped…` is missing its opening quote. **Fix:** CON-0189 `…the sense of "expressible" (B-12); status unchanged`; CON-0190 `…"coinciding" scoped to the per-carrier rule examined (B-01); status unchanged`. |
| 79 | T50 reviewed (20 rows) | faithful | Statuses agree with the register for all 20 rows. The verdicts equal those in REPORT-B, C and E. No role cell was changed. |

### 1.5 Edits made by R3, and the three rows outside proposal §11

| # | Judgement | Note |
|---|---|---|
| 80 (map L141) | faithful | The Part 1 after-text (STAGE2-PART-1 §2a) equals the record's "before" exactly. The only differences from the working line are the two intended Part 2 changes: "only " deleted, and `("only two" the Principal's framing, not a derivation; availability a third difference, §9.16 L227–228, L235; …)` inserted. Part 1's verified text is carried everywhere else. §9.16 L227 and L235 support the insertion. |
| 81 (index L28) | faithful | "for values, and for marks where the record is also in D_W". |
| 82 (§9.19 L383) | faithful | "necessity by kind (T4, for s₀ without kind i …)". |
| Rows outside §11 | | **CON-0189** (B-12): faithful, and the finding names it. **CON-0193** (C-01): faithful in part, see #16; the finding names it. **CON-0264** (C-05): faithful, and the finding names it. |
| Role cells | | None edited. The summary "(core)" marks agree with the register roles and the criteria file's removal test. |

## 2. VERIFY-FIRST table

Defect exists means: confirmed against the frozen copy, the source and the home before judging the edit.

| Finding | Defect exists? | Evidence |
|---|---|---|
| B-07 | yes | §9.8 L50 (copy and working) lists premises that the copy's L186 omitted. |
| B-08 | yes | The copy's L200 cited the map line; the fork and the homonym are at §8.17 L34–47. |
| B-09 | **in part** | Stale "turn 7" pointers exist, and F22 is decided. The specific "turn 7 placed no item" is not shown (see #4). |
| B-11 | yes | The copy's L51 says "Q4 still absent" beside the g1 note. |
| B-12 | yes | The copy's L72 is unconditional; step 5 holds law 16's limit. |
| B-13 | yes | S0990 L1950–1976: the premise is present, and "refutes" is S1519's. |
| B-14 | yes | The hedge is missing in the copy. |
| B-15 | yes | The source subject is KnowledgeOS, at L1692. |
| B-16 | yes | No anchor in the copy; S0969 is not in §9.13's references. |
| B-18 | **in part** | The sense at L7 is unrecorded, but the gloss may misstate it (see #12). |
| B-19 | yes | Three "refuse" senses at the cited lines. |
| B-20 | yes | |
| B-21 | yes | The copy's summary L22–26 carry no role marks. |
| B-22 | yes | The register gloss predates §9.10 L39, L62, L75. |
| B-23 | yes | |
| C-03 | yes | R5 L344, L357 say decided; the copy's L71 says returned. |
| C-04 | yes | Map L572, L141 and the register lacked the label that L227 carries. |
| C-05 | yes | |
| C-07 | yes | L228: records outside D_W "not compared". |
| C-09 | yes | |
| C-10 | yes | S0078 L248; S0090 and S0071 absent from the table. |
| C-11 | yes | |
| C-13 | yes | |
| C-14 | yes | CON-0272 is PROVISIONAL. |
| C-15 | yes | R4d uses R4c; the text flags it. |
| C-16 | yes | |
| C-17 | yes | §9.14 L13, §9.15 L10 carry version history. |
| E-02 | yes | §9.21 L99 corrects §9.20.3 L48 and §9.20.5. |
| E-04 | yes | |
| E-07 | yes | |
| E-08 | yes | |
| E-09 | yes | |
| E-10 | yes | |
| E-11 | yes | |
| E-12 | yes | |
| E-13 | in part | The home exists; "which S0164 carries" goes beyond L47 (see #30). |
| E-14 | yes | |
| E-16 | yes | |
| E-17 | yes | |
| E-18 | yes | |
| E-19 | yes | |
| E-20 | yes | |
| E-21 | yes | |
| E-22 | yes | |

## 3. Restatements that do not carry their claim's wording

| Site | Claim | What it still says | Exact fix |
|---|---|---|---|
| `chapter_09/TODO.md` L11 (T9-01 status; a line Part 2 itself edited for A-12) | B-09 | "kernel membership per item in turn 7" | Replace with "kernel membership per item: not placed by turn 7 (§9.19 L42); see §9.16 R4a and §9.19.4 for what is placed (consolidation S0685–S0723, B-09)". |
| §9.10 L165 | B-09 | "it does not show where each item sits (turn 7)" | Append "(turn 7 has no per-item row, §9.19 L42; see §9.16 R4a, §9.19.4)". |
| §9.22 L18 | E-05 | "Consequence (the Professor's, by the L-mono sketch, under EF): they are axioms" | After "under EF" insert ", given a Req-meeting system over D (not shown, L52)". |
| §9.22 L104 | E-05 | "not forced (L-mono)" | "not forced (L-mono, given a Req-meeting system over D, not shown, L52)". |
| §9.19 L318 | E-04 | "T4 holds under B with K1 and EF." | Add "and s₀ without kind i". |
| §9.19 L226 | E-04 | "by kind (T4)." | "by kind (T4, for s₀ without kind i)". |
| §9.17 L64 | C-08 type (wrong status word) | "(CON-0261, PROVISIONAL)"; the register says VALIDATED | "(CON-0261, validated; PROVISIONAL when labelled at the C31 review)". |
| index L25 note; CON-0193 follow_up and history | C-01 | "superseded in frame" | See #16. |
| §9.23 L62 | E-05 | "all given …" | See #40. |
| TSV cells CON-0189, CON-0190 history | — | stray quote | See #78. |

Out-of-span carry candidates I found beyond the record's 16: `chapter_10/10.05-published-language.md` L306 and L311 state "CON-0261 … PROVISIONAL" against VALIDATED. Fix: add both to the carry list.

## 4. 09.99 and Rulebook v1.6 §6.5 item 1

- **09.99 L149–L223: verified.**
  - Programmatically, 74 rows, each a distinct (section, line).
  - The set equals the 74 changed lines against the copy: none missing, none extra.
  - Each "before" equals the frozen copy's line and each "now reads" equals the working line, verbatim.
  - The summary row L149 lists all 74.
  - Every changed line carries "S0685–S0723" and a finding ID (script), except §9.18 L192, whose marker is at L125, as disclosed.
- **Item 1: met in part.**
  - Met: what changed and where, why, who, the origin of the wording, and before/after (09.99 for sections; record §2a for index, summary, map, TODO and register).
  - Rows #1–#45 carry "Read" and "Qualifier carried" columns.
  - Rows #46–#82 have no Read or phrase column. Most name their home line in the Change cell. Rows with no home line named: #47 (B-02), #48 (B-03), #52 (E-03), #58 (B-21), #59 (B-04, B-05), #63 (E-16), #65 (C-07).
  - Across the table, the "phrase read" appears only as quotations in the Change cells.
  - **Fix:** add the home lines and phrase for these rows. They are in the findings: §9.12 L47; §9.14 L47, L161; §9.19 L29, L253–256; the register and §9.13 L170, L194; the TODO rows; §9.18 L228.

## 5. Non-edit dispositions (record §3, §6)

| Item | Judgement | Phrase read | Reason |
|---|---|---|---|
| B-16, §9.13 references row for S0969 (held) | supported | §9.13 L344–356: "## References", table rows, then L356 "Tool: `tmp/tools/ce_model.py` …" | A row insert shifts the lines after the table. The "cited about 27 times" count is reported, not shown by me. The in-place alternative the record used for §9.15 (#22) exists; the Principal decides under T13. |
| C-10, §9.17 rows for S0142, S0183, S0190 (held) | supported | §9.17 L315–326 (references table, then the "Prior-work search" line); S0142, S0183 and S0190 are cited in the body (e.g. L166, L216, L243) but have no table row | Same as above. |
| T13 (B-17, C-17) not applied | supported | §9.14 L13 "Status: version 5 …"; §9.15 L10 "Status: version 11 …" | Moving the header history shifts every anchor. The Principal has not decided T13. |
| C-15, SEQ order kept | supported | §9.16 L225 "The blocks are not moved, to keep line references stable"; §9.18 L107 "introduced below, L132" | Each forward use is flagged. The finding's own condition is "or the reason for keeping recorded". |
| E-12's §8.191 L39, L42, L46 → Part 4 | supported | SETTLEMENT-PROPOSAL §11: "Part 4: §8.188–§8.194" | §8.191 lies in that span. I did not open §8.191. |
| §9.22 L41 no change | supported | "The two marked ✓ fail in their own way …" | It describes BOOK-OUTLINE's marks, which still read ✓. |
| B-18 index entry already present | supported | index L41 "kernel candidate (§9.1 C6 …)" | The entry exists. The L7 gloss is judged separately (#12). |
| E-05 "decided by the proposal" | supported | §9.22 L52 states the premise | |
| Register history "versioned" entries no change | supported | CON-0193 meaning "v4 … not adopted … v5 adopted provisionally" | History text followed by its superseding version. |
| The 16 carry lines | supported | I confirmed each line holds the old form: BOOK-OUTLINE L13, L44, L174, L179, L180; §8.104 L51; §8.131 L42, L55, L177; §8.00 L146; 08.SUMMARY L203; §8.129 L69; §8.144 L98; §8.148 L35; §8.149 L38; §8.31 L48 | All lie outside Part 2's files (proposal §11). **One inconsistency:** BOOK-OUTLINE L175 (B-12's "whole histories carried by the record under P-loss", with no law 16 limit) is carried in record §3 and §6 but is dispositioned "no change" at R3 #61. Fix: change #61 to "carry: BOOK-OUTLINE L175". |

## 6. R3

- I reran `inbound_citations.py` for the 17 targets (CON-0188 to CON-0194, CON-0261, CON-0264, CON-0271, CON-0273, CON-0274, CON-0275, CON-0276, CON-0277, CON-0016, CON-0134). The output is 259 concept lines, and the (target, file:line) set equals §4a's 259 exactly.
- I read each line in context (a 110-character window with trigger-pattern counts, in scratch `r3lines.txt`) and every edited line through the diffs. I read all §4b rows and the 16 carry sites.
- I concur with 253 of the 259 dispositions. My exceptions:
  - **#61** BOOK-OUTLINE L175: should be "carry" (see §5).
  - **#143** §9.17 L64 "CON-0261, PROVISIONAL" against VALIDATED: a miss, in span (see §3).
  - **#153 and #154** Ch. 10 L306 and L311: same status defect; carry (see §3).
  - **#73** §8.113 L3: a dated window header ("Window C119, 2026-11-28 … CON-0191 PROVISIONAL"), history, no edit. But the recorded reason ("does not restate the corrected wording") is inaccurate. Revised reason: "a window-dated status list (C119, before CON-0191's validation); history is not rewritten; Ch. 8 outside the span".
  - **#113** CON-0193 meaning: acceptable (see #72).
- §4b old-form search: my own searches found residues the 32 patterns missed (§3 above). Otherwise I concur with its dispositions.
- Mechanical checks rerun, matching the record's §5:
  - `corpus_quote_check.py`: 74 found, 0 not found (§9.19: 1 found).
  - `register_home_check.py`: 254 rows with a home; flags 0; untagged 5.
  - `mechanical_checks.py --files` (17 files): resolved 1869, unresolved 12, dups 0.

## 7. The rest unchanged

By diff against the frozen copy, every changed line in the section files and TODO.md is an edit of the record, and sections have no line added or removed. For index, summary, map and register: every line the record claims has the claimed "after", and every "before" equals the copy. The other differences against the copy are Part 1 lines. I could not recompute those against HEAD without git; each carries an "S0685–S0723" marker.

## 8. Summary

- **Edits judged:** 82 record rows (#1–#82).
  - Faithful: 74.
  - Faithful in part: 8 (#2, #3, #4, #12, #16, #30, #40, #72).
  - Not faithful: 0.
- **VERIFY-FIRST:** 45 findings. Defect exists: 42. In part: 3 (B-09, B-18, E-13).
- **Non-edit dispositions:** 14 judged. Supported: 14. One inconsistency in the carry set (#61).
- **Restatement misses:** 10 (§3).
- **R3:** 253 of 259 concurred; 6 differ.
- **09.99:** verified, 74 of 74 verbatim.
- **Rulebook item 1:** met in part.
- **State check:** passed.

**Items for the Principal, each with its exact fix:**
1. #2: add θ(u) at §9.10 L186 (and L194).
2. #4: §9.10 L5, L272 and §9.13 L327 wording (§1.1).
3. #12: the §9.11 L7 gloss (or cite a passage for the K? sense).
4. #16 and #72: index L25 note and CON-0193 follow_up and history.
5. #30 and #3: remove "which S0164 carries"; give the S0164 E10 wording.
6. #40: §9.23 L62.
7. §3 residues: TODO L11, §9.10 L165, §9.22 L18 and L104, §9.19 L226 and L318, §9.17 L64, and Ch. 10 L306 and L311 (carry).
8. R3: #61 to "carry"; the reason for #73.
9. Editorial: stray quotes in CON-0189 and CON-0190 history.
10. Rulebook item 1: add the Read and phrase entries for #47, #48, #52, #58, #59, #63, #65.

## Every file opened

Under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`, "06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/" abbreviated as RV, "06-theory/manuscript/chapter_09/" as C9, "06-theory/manuscript/chapter_08/" as C8:

- **Method and record**
  - `RV/VERIFIER-COMMISSION-PART-2.md`
  - `03-methodology/REVIEWER-INSTRUCTIONS.md` (L110–193, plus the headings)
  - `03-methodology/RULEBOOK-v1.6.md` (§6, L174–197, by line selection)
  - `RV/STAGE2-PART-2.md` (whole)
  - `RV/STAGE2-PART-1.md` (§2a, map L141 only, plus L118, L148, L513–519)
- **What the edits answer**
  - `RV/REPORT-B.md`
  - `RV/REPORT-C.md` (L21–93)
  - `RV/REPORT-E.md` (L23–65, L104–114, L193–210)
  - `RV/INTEGRATION-REPORT.md` (L139–191)
  - `RV/TRACEABILITY.tsv` (rows T39–T50)
  - `RV/SETTLEMENT-PROPOSAL.md` (§2 opening, §11, §12)
- **Role criteria**
  - `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- **State files**
  - `06-theory/CONCEPT-REGISTER.tsv`
  - `06-theory/THEORY-MAP.md`
  - `06-theory/manuscript/SUMMARIES/09.SUMMARY.md`
  - `C9/09.00-index.md`
  - `C9/09.10` to `09.23` (all fourteen section files)
  - `C9/09.99-change-log.md`
  - `C9/TODO.md`
- **Frozen copy `RV/BOOK-UNDER-REVIEW/06-theory/…`:** the same section files, TODO, index, summary, map and register
- **Homes and sources read by line**
  - `C9/09.01-kernel-scaffold.md` (L92, L113)
  - `C9/09.08-is-history-a-primitive.md` (L50, L69)
  - `C9/09.09-is-trust-a-primitive.md` (L8, L118)
  - `C8/08.00-index.md` (rows 8.14, 8.15, 8.17, 8.23, 8.31, 8.113, 8.166)
  - `C8/08.14-a-historical-claim-is-not-falsified-by-later-acts.md`
  - `C8/08.15-claims-about-the-record-and-levels-of-establishment.md`
  - `C8/08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md`
  - `C8/08.23-authority-is-assigned-not-looked-up-and-storage-is-not-identity.md` (L117)
  - `C8/08.113-a-bridging-principle-read-as-the-open-warrant-…md` (L3, by a hit)
  - `06-theory/manuscript/BOOK-OUTLINE.md` (L13, L44, L174–175, L179–180)
  - `06-theory/manuscript/chapter_02/02.03-what-a-conflict-is.md` (L68)
  - `06-theory/manuscript/chapter_10/10.05-published-language.md` (L306, L311)
- **Via CORPUS-ALLOWED.tsv** (`docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`)
  - S0990 (L1925–2012)
  - S1519 (L208–220)
  - S0875 (L1688–1706)
  - S0969 (L1243–1260)
  - S0078 (L246–250)
  - S0090 (L11)
  - S0071 (L74)
  - S0117 (L204–236)
  - S0164 (L2235–2266)
  - Also the 16 carry-list lines, opened only at the §4b-listed hit lines (§8.104, §8.131, §8.00, 08.SUMMARY, §8.129, §8.144, §8.148, §8.149, §8.31).

## Commands and searches run

- `sha256sum` of the 21 State files, compared with `diff` against the commission's list.
- Python `-I` scripts, all read-only:
  - Line-diff of the changed lines against the frozen copy.
  - A word-level diff (`worddiff.txt`).
  - Verbatim check of the §2a before/after tables against the copy and the working book.
  - Verbatim check of the 74 09.99 rows against the copy and the working book.
  - Register diff by column; the 41-cell before/after match; a role-column check.
  - Marker check on the changed lines.
  - Extraction of the 259 R3 lines with context, and set comparison with §4a.
- Section greps (named files only) for:
  - old forms: coincid/per-carrier; G1–G6; R7/primitive; "only two"; Q4 absent; "per item in turn 7"; minimal-for-core; L-mono/forced; T4/T10 premises; "standing"; "cannot place";
  - the carry lines;
  - the TODO status cells;
  - the register statuses of the 20 rows.
- Tools, run from the lane root:
  - `corpus_quote_check.py` on §9.10–§9.23 (74 found, 0 not found).
  - `register_home_check.py` (flags 0).
  - `mechanical_checks.py --files` on 17 files (resolved 1869, unresolved 12, dups 0).
  - `inbound_citations.py` for 17 targets: CON-0188 to CON-0194, CON-0261, CON-0264, CON-0271, CON-0273 to CON-0277, CON-0016, CON-0134 (259 lines).
- `sed` and `grep` line reads of the files above.
- Denied (disclosed in §0):
  - one `ls` of `chapter_09`;
  - one glob, `02.08-*.md`;
  - one glob, `08.14-*.md`.
- Scratch outputs: `/tmp/claude-1891886374/s/344914960976/scratchpad/verifier-part2/` (`changed.json`, `worddiff.txt`, `r3lines.txt`, `quote.txt`, `home.txt`, `mech.txt`, `inb_CON-*.txt`).
