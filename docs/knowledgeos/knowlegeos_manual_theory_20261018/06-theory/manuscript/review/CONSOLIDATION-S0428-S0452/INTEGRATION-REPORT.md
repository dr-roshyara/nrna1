CONSOLIDATION S0428–S0452: INTEGRATION REPORT

## 0. Starting-context disclosure (D-T1, K10)

| Item given to me | Used? |
|---|---|
| Agent system prompt (independent reviewer in the manual-theory lane; binding order commission → REVIEWER-INSTRUCTIONS → REVIEWER-NOTE; read-only; list files and commands) | Yes. It set the limits I worked under. |
| User-global `~/.claude/CLAUDE.md` (model IDs, SDK, caching, agent loops) | No |
| Project `CLAUDE.md` (voting-platform overview) and `.claude/CLAUDE.md` (EP-01, Operating Loop, session logs, methodology freeze, commit rules) | No. I applied none of its write duties because I am read-only. |
| Git status snapshot (branch `election-flow-updated`; modified and untracked files, including the lane's `tmp/corpus-reading/START-TIMES.tsv`) | No. Nothing was opened or inferred from it. It names no `00-access/` file. |
| Five recent commit subjects (the consolidation's reviewer reports saved, the reviewer note corrected, the D-T3 decision record, access records, two backlog stories) | No. Read only as context. |
| Commit-attribution reminder; MCP server instructions (Claude Data, Docs, Meetings, easel) | No |
| Environment block | Only the scratch path |
| Dispatch message (the commission path, no globs, the scratch directory) | Yes, as the task |

## 1. Summary (at most 10 lines)
1. Of 62 reviewer findings: 49 confirmed, 9 modified, 1 rejected (B-04: the cited S0029 cell is the "current invariant (what protects the need TODAY)" column, not the GATED concept), and 3 merged as duplicates (D-08 = E-05; A-03 = B's CON-0034 row; E's T09 marks become finding I-06). There is no critical finding.
2. The main result is a status sweep under the verdict-status rule. I confirm PROVISIONAL for Ch. 2's five INVALID rows, for 8 of B's 10 Ch. 3 proposals (CON-0030 stays INVALID; CON-0037 joins CON-0067 under one condition), and for C's 4 disputed rows in Ch. 0–1 (CON-0022, 0025, 0051, 0084).
3. The re-grade left stale marks behind. Besides C-05's two, BOOK-OUTLINE L113 still says "0012 INVALID" (new, I-02).
4. New-window wording slips: E-04 (high: the claim-identity clause in §8.119's home row misuses I11, the identity link), E-01–E-03 (Q3 written for Q1, lowered to normal) and E-05 (a bare "not built").
5. The AoT ruling is recorded as made in all eight passages. Beyond it: an unmarked gloss ("and nothing else"), a Ded label resting on a model run (D-09), and item 3's "no further member is needed" (D-10). One question to the Principal is suggested (§9).
6. W8 role tags are missing in Ch. 2 and Ch. 3 (A-11, I-01), in index rows 8.115–8.120 (C-09 extended, I-03) and in summary block 6 (D-05). The register has no role column.
7. Coverage gaps: E did not judge 373 concordance lines; about 60% of Ch. 2's anchors point into forbidden sources; the decision record was compared with the index by no one.

Process independence: process independence only. I wrote none of the work or the reports, and I share model lineage with the Professor and the reviewers.

## 2. Findings (verified on the copy unless marked "reported")
Severity: H high · N normal. Window, source and text type are given for §8.112–§8.120 only (task 7). "Sett." = settlement text; "draft" = draft text settled with the section.

| ID(s) | Verdict | Sev. | Ch. | Evidence (checked by me) | Correction | Window · source · sett./draft · role |
|---|---|---|---|---|---|---|
| A-01 | confirmed | H | 2 | §2.4 L48–53 ("may be", "is open"); register basis lists only support faults | CON-0062 → PROVISIONAL | — |
| A-02 | confirmed | H | 2 | §2.5 L19; basis: over-generality plus a rival reading, no refutation | → PROVISIONAL; scope the meaning to Round39-MC; "region" marked Int | — |
| A-03 = B (CON-0034) | confirmed | H | 2/3 | basis: catalog quoted by example, RO-1 undecided (S0021 L166 read) | → PROVISIONAL; role: see conflicts | — |
| A-04 | confirmed | H | 2 | §2.10 L32, L44; S0043 L44–52 holds the vocabulary with counts and "a THIRD term the source does not supply"; whether the gate is among the 10 hooks is unshown (L44 says so) | → PROVISIONAL. Make the meaning and L44 agree on whether the counts belong to the concept. Update the basis (S0043 read) | — |
| A-05 | confirmed | H | 2 | basis "not verifiable: no deferral record read" | → PROVISIONAL | — |
| A-06 | confirmed | N | 2 | §2.4 L26 "§2.13(c)"; §2.3 L59 is "(c) The region is the result." The pointer is stale; no content is missing | "§2.3 (c)" | — |
| A-07 | confirmed | N | 2 | TODO L34 next action; T2-05 (L28) already cites S0043 L48–52 | update next action | — |
| A-08 | confirmed | N | 2 | §8.8 L20 says "not yet in a section", while §8.8 L37, L43 call C1 "the category set of Ch. 2 T2-05" | cite §8.8 C1 in T2-05; §8.8 L20 out of scope | — |
| A-09 | confirmed | N | 2 | register L64: basis "(undecided; …)" against the meaning "(not adopted, or …)" | align the basis | — |
| A-10 | confirmed | N | 2 | §2.5 L11 (premise from §2.8.4a, marked); §2.8.3 L56 (by §2.11) | state forward premises in 02.00, or reorder | — |
| A-11 | confirmed; extended (I-01) | N | 2 (and 3) | no role tags in Ch. 2; Ch. 3 has 0 role tags in 03.01–03.09; the register header has no role column | whether rotation tagging is owed: Professor/Principal (W8, proposal §5(b)) | — |
| B-01 | confirmed | N | 3 | §3.6 L86 "(adopted, MM-1 [L170])"; S0021 L170 "Adopt RQ-002" is a question; S0016 L151 "COMPLETE but unadopted"; 03.00 L9 | "adoption open (MM-1)" | — |
| B-02 | confirmed | N | 3 | §3.8 L64 "Why invalid" under `[CON-0065 · provisional]` (L62) | "Why only provisional" | — |
| B-03 | modified | N | 3 | §3.6 L36 writes "anchored to"; §3.8 L66 uses the source's "owns" in the book's own dilemma | Mark "own" as the source's word. Under §3.6's reading the "further conflict" is a source-internal tension, not a model gap | — |
| B-04 | **rejected** | — | 3 | S0029 L18 header: column 2 = "Current invariant (what protects the need TODAY)"; L28 column 2 = the PHP projections; "GATED" is the status of the deferred concept (Evidence Analytics) | none. Optional: mark the projections "reported, not verified" | — |
| B-05 | confirmed | N | 3 | register CON-0008 meaning "runtime asset, projection … and artifact … fail"; §3.3 L34 says one fails | align the meaning | — |
| B-06 | confirmed (reason mismatch); its status proposal not confirmed | N | 3 | TODO L15 "INVALID (not verifiable)" against the register basis "membership incoherent" | align the TODO reason to the register; status: see concept table | — |
| B-07 | confirmed | N | 3 | §3.2 has no "order" statement (grep); TODO L40 still reads "due at this consolidation (S0278–S0302)" | add one sentence to §3.2; re-date the row | — |
| B-08 | modified | N | 3 | §3.7 L32 already points to "Ch. 1 §1.11, RC-50"; the reason is not stated at the tag | a one-line reason at the tag (optional) | — |
| B-09 | modified | N | 3 | Only §3.6 L110 (CON-0057 INVALID rests on §6.1 C4) is a forward premise. §3.5 L54 ("Ch. 5 §5.1") and §3.8 L93 ("read in §5.3") are cross-references | add §3.6 L110 to the 03.00 L8 Order note | — |
| B-10 | confirmed | N | 3 | §3.7 L15 cites "CHAPTER-PLAN note", which is not part of the book | a section pointer, or drop it | — |
| B-11 | confirmed (lists differ); meaning not checked | N | 3 | register CON-0090 (S1524 L963), CON-0093 (S1052 L1628, S1524 L394); not among §3.9's citations (grep) | reconcile | — |
| C-01 | confirmed | H | 0 | S0032 L63 "NOT VACANT" against L167, L190 "vacant": §0.2 L51 reads "VACANT" as the empty statement slot. Conflict (ii) rests on S0019 L173, which CON-0027's basis says the annotation withdraws | CON-0025 → PROVISIONAL | — |
| C-02 | confirmed | H | 0 | basis "named, measurement basis undecided (D-9a)", which is not yet built | CON-0051 → PROVISIONAL | — |
| C-03 | confirmed | H | 4 (Ch. 1 row) | basis "definition only negative … settled by: a definition" (incomplete, not refuted) | CON-0022 → PROVISIONAL | — |
| C-04 | confirmed | H | 1 | history: "falsified as realized … the definition survives"; §1.5 L25 "the concept registered is the definition" | CON-0084 → PROVISIONAL, with the instance failure recorded in the basis | — |
| C-05 | confirmed; extended (I-02) | H | 1 | §1.17 L23 "CON-0012 stays invalid"; MAP L93 `[CON-0012 ✗]`; **BOOK-OUTLINE L113 "— (0012 INVALID)"** (R3 run) | update all three; extend 01.99 L58 | — |
| C-06 | confirmed | N | 1 | CON-0018 history "(three senses, T1-07 unresolved)" | the defect is the merge of senses; drop "T1-07 unresolved" as a reason | — |
| C-07 | confirmed | N | 1 | 01.14 L162 Genesis bullet has no CON- tag; the register home is "the Genesis bullet (L162)" | add `[CON-0054 · provisional]` | — |
| C-08 | confirmed | N | 8 | S0429 L2868–2880: ten dimensions; §8.112 L36 accounts for 2 + 6; spatial scope and scale are missing | add "spatial scope, scale: no field (in D)"; qualify purpose | C118 · S0429 · sett. (C1 restated W-01) · application, right |
| C-09 | confirmed; extended (I-03) | N | 8 | index L130–135 carry no role tags; L127–129 do ("one line each") | tag L130–135 | C121–C126 · none · sett. (index rows) · W8 |
| C-10 | confirmed | N | 8 | §8.113 L55 heading: the conditional on D is supporting/viewpoint; only the K-1 placement is application | split the role | C119 · S0432 · sett. (W-10) · tag partly wrong |
| C-11 | modified | N | 8 | (a) §8.112 L49 already cites "(L1076, L1918)"; the quotation is verbatim at L1918 and in meaning at L1076. (b) S0439 "5/5 RED" is at L159 (and L380), not L157 (§8.115 L51) | (a) add "L1076 in meaning"; (b) L157 → L159 | C118 · S0429 · sett.; C121 · S0439 · reported sett. (not verified) · record, right |
| C-12 | confirmed | N | 8 | §8.90 L77: "no counterpart in the record" against the R3 note's "also corresponds"; L120 is refuted entries only, L121 withdrawal, L118 annulment reversible; "W-04" marks L68, L100 | "corresponds in part"; cite §9.18 L118–122; W-04 cannot be traced in the copy | C97 · S0366 (reported) · R3 note recorded before the freeze (08.99 L177 "draft") · supporting/viewpoint |
| C-13 | confirmed ((a) checked; (b)–(d) reported) | N | 8 | S0440 L602–608: four claim invariants | one line each in .3, or a reason for exclusion | C120, C122 · S0433, S0436, S0440 · omission · supporting |
| C (cosmetic) | reported, not checked | N | 8 | §8.114 L48: "§9.23" printed twice | delete one | C120 · — · R3 note |
| D-01 | confirmed | N | 9 | §8.113 L3 "C4 relies on … that answer"; §8.114 L3 "C3 relies on it as decided"; §8.115 L3 has no D-05 disposition; §8.118 L6 "only as one-voice evidence" | per-window dispositions; keep "no field newly tested" | record before the freeze, §9.22 L161 · none |
| D-02 | modified | N | 8 | §8.118 L74's R3 condition attaches to the **value** INSUFFICIENT_EVIDENCE (also L19). L36 and L125 ground the divergence on the convergence demand, which needs no gloss | Add the condition where C2's first item, the value mapping, is restated: index L133, §8.118 L1 title, L29 row, L60 heading (new inbound, I-04). MAP L292 and SUMMARY L125 ("support it would call insufficient") hold on L36's ground: optional | C124 · S0446 · sett. (index, title) / summary written for this consolidation |
| D-03 | confirmed | N | 8 | S0439 §9 table: HANDOFF refused with the lane's own proxy, `written: ["REGISTER"]`; §8.117 L43, L107–108 | "shown under an injected refusal; occurrence in use not shown" | C123 · S0439, S0444 · sett. (W-04) · application, right |
| D-04 | confirmed; field corrected | N | 8 | §8.117 L92 role list "the registry, Obs" | "record of the estate (Obs)" | C123 · S0445 L80 · **sett.** (heading restated W-02…W-18), not draft · wrong tag |
| D-05 | confirmed | N | 8 | SUMMARY L103–133: role marks only for §8.112 | add role marks | consolidation · — · summary |
| D-06 | confirmed | N | 8 | SUMMARY L121 omits "and through attribution D cannot check" (index L132 and MAP L291 have it) | add it | C123 · S0443 · summary |
| D-07 | confirmed | N | 8 | SUMMARY L129 against index L134 | add the guard and the display-rule condition | C125 · S0449 · summary |
| D-08 = E-05 | confirmed (merged) | N | 8 | §8.112 L40 "not built, not refuted" (bare); BOOK-OUTLINE L55 "as in §8.112–§8.120" | E-05: "no field in D: not built in D, not refuted" | C118 · S0429 · sett. (C1 restated) · application |
| D-09 | confirmed | N | 9 | §9.23 L71 "(Ded, by the reading-2 run above)"; L98 "toy models check form only" | "Ded sketch from Th1 under reading 2; the run shows the forge breaks AoT" | decision passage |
| D-10 | confirmed | N | 9 | §9.23 L83–89; §9.22 L58 "held as premises" | "closes among A_T's premises"; L84–88 hold for enforcement; mark L89 Int | decision passage |
| D-11 | confirmed | N | map | MAP L479 "settled in part"; L470 "23 of 25 allowed" | "settled"; "23 of 25 sources (all 23 allowed)" | — |
| D-12 | confirmed (stale pointer, not missing content) | N | 8 | 08.99 L171 "§8.118 L82"; L82 is C3's S0446 record; §8.118 L5 names the coverage line (now L117–118) | "§8.118.4 (L117–118)" | C123 · — · sett. row |
| D-13 | confirmed | N | 8 | S0445 L21 "human declares … runtime declares … bootstrap binds"; not cited in §8.117 | one line in §8.117.3 | C123 · S0445 · omission · supporting/viewpoint |
| E-01, E-02, E-03 | confirmed; **severity lowered** | N | 8 | §9.10 L29 "Q1. Current authority", L53 "Q3. Authorization"; §8.116 L16, §8.117 L25, §8.120 L25 say "Q3's current authority". Each line denies an identity, and the denial holds for Q1 and Q3 alike; nothing rests on the label | Q3 → Q1 (with "nor Q3's authorization") | C122 · S0440 · draft; C123 · S0441 · sett. (W-06); C126 · S0450, S0452 · draft · supporting/notation |
| E-04 | confirmed | H | 8 | §8.119 L34 (home table): "whether two causal claims are the same claim is the identity link, an unrecorded input". I11 = the actor–holder link (§9.12 L29). The phrase occurs nowhere else in the copy (book search). Item 7: C3's body holds no such content; a search of S0449 for claim identity found nothing (a miss). So the pointer is stale, not missing content | delete the clause, or E's restatement | C125 · S0449 · draft (row) · supporting/notation |
| I-05 (E's T09 marks) | confirmed | N | 8 | §8.115 L44 "contested while a support is live"; §8.120 L101 "opposite polarities, which g1 shows as contested". §9.18 L67 requires both surely live, and authorised producers | add "both surely live, from authorised producers" | C121 · S0438 · draft; C126 · S0451 · sett. (W-13) · supporting/viewpoint |
| I-01 | new | N | 3 | see A-11 | — | — |
| I-02 | new | H | outline | BOOK-OUTLINE L113 | "(0012 PROVISIONAL)" | pre-freeze re-grade |
| I-03 | new | N | 8 | index L132–135 have no role tags (D's rows; D did not flag it) | tag them | C123–C126 · sett. |
| I-04 | new (R3) | N | 8 | §8.118 L1, L29, L60 | as D-02 | C124 · sett. |
| I-06 | new | N | 3 | CON-0033's basis states no defect; only its 2026-11-28 history note does ("a norm inside the definition") | write the defect into the basis | — |

Count: high 13 (A-01–A-05, C-01–C-05, E-04, I-02, plus B's 8 status rows in §5, counted there); the rest are normal.

## 3. R3: every inbound line for each confirmed correction
The tool was run on the copy for 24 concept targets plus §8.118 C2, §3.8 C7 and §8.90. Where the tool cannot resolve a target, I searched with the copy's book_search (said in the row).

| Correction | Inbound line | Disposition |
|---|---|---|
| A-01 CON-0062 | §2.4 L48 tag; TODO L35 (T2-12); register L63 | same change |
| | TODO L41, L42 (SEQ-0004, SEQ-0005) | not affected |
| A-02 CON-0040 | §2.5 L19; TODO L31 (T2-08); THEORY-MAP L59 `✗` | same change |
| | register L41 | same change, plus the meaning scoped (different change) |
| A-03 CON-0034 | §2.9 L84; TODO L30; register L35 | same change (register also takes the role) |
| | 03.06 L15; 03.07 L19 | same change, where a status tag appears |
| | 02.99 L27 | not affected (history) |
| | register L66 (CON-0065) | not affected |
| A-04 CON-0055 | §2.10 L32; register L56 | same change |
| | §2.10 L44 | **different change**: rewrite "is INVALID because…"; keep the CON-0092 compatibility sentence |
| | TODO L34 | same change, plus A-07 |
| | TODO L40 (SEQ-0003) | not affected |
| A-05 CON-0061 | §2.11 L31; TODO L32; register L62 | same change |
| A-06 | §2.4 L26 (search: the only line) | change |
| A-08 | TODO L28 | change |
| | §8.8 L20 | different change (out of scope; one line) |
| B-01 | §3.6 L86 (search: the only line) | change |
| B-02 | §3.8 L64 | change |
| | 03.03 L57 "Why invalid" under CON-0011 | not affected now; needs the same change if CON-0011 → PROVISIONAL |
| B-05 | register CON-0008 | change |
| | TODO T3-03 (L13) | stays true |
| B-06 | TODO L15 | different change (align the reason; status stays INVALID) |
| B status rows (0011, 0029, 0031, 0032, 0035, 0036, 0045, 0067) | tags at 03.03 L49; 03.05 L16, L18, L36; 03.06 L13, L14; 03.07 L44; 03.08 L97; TODO T3-04, T3-06, T3-07, T3-08, T3-11, T3-16, T3-24; register rows | same change |
| | 03.06 L63; 03.10 L29; register CON-0042, 0096, 0097, 0258, 0260 | not affected (meaning or relation only) |
| | §8.21 L145, L201 | not checked for a status word |
| C-01 CON-0025 | 00.02 L51, L73 tags; Ch. 0 TODO L39 (T0-14); register | same change |
| | 00.02 L53 "So CON-0025 stays invalid, for this further reason" | **different change**: "a further support fault" |
| | BOOK-OUTLINE L117 "observation (INVALID)" (a shared row for 0024, 0025, 0027, 0028, 0051) | **different change**: status per concept |
| C-02 CON-0051 | 00.02 L74; Ch. 0 TODO L43; register | same change |
| | 05.01 L46 | not checked for a status word |
| | BOOK-OUTLINE L117 | as above |
| C-03 CON-0022 | Ch. 4 TODO L9 (T4-01); register | same change |
| | 04.00 L3 | not affected unless it carries the status (it says "registered only") |
| C-04 CON-0084 | §1.5 L25; MAP L457 "CON-0084 ✗"; BOOK-OUTLINE L122 "definition (INVALID)"; register | same change |
| | MAP L88, L164; Ch. 2 TODO L38 | not affected |
| C-05 CON-0012 | §1.17 L23; MAP L93; BOOK-OUTLINE L113 | same change |
| | 01.99 L58 | extend |
| | 01.99 L40, L55, L56 | keep (history) |
| | §1.17 L18; 05.01 L25; 05.04 L189; 05.99 L30; register L49, L68, L81 | not affected |
| C-07 | 01.14 L162 | change |
| C-08 | §8.112 L36 | change |
| | the 13 claim lines C lists | not affected |
| | MAP L286 (lists examples) | stays true |
| C-09, I-03 | index L130–135 | change |
| C-10 | §8.113 L55 | change |
| | index L128 role list | same change |
| C-11 | §8.112 L49; §8.115 L51 | change |
| C-12 | §8.90 L77 | change |
| | 08.99 L177 | keep |
| D-01 | §9.22 L161 | change |
| | 09.99 L117 | stays true (core claim only) |
| D-02, I-04 | index L133; §8.118 L1, L29, L60 | same change |
| | §8.118 L36, L125, L130; MAP L292; SUMMARY L125 | stays true on the convergence ground (optional) |
| | §8.119 L74; 08.99 L175 | not affected |
| D-03 | §8.117 L43, L108; index L132; MAP L291 | same change ("shown under injected refusal") |
| | §8.117 L36, L92 headings ("now live") | same change |
| | SUMMARY L122 | stays true |
| D-04 | §8.117 L92 | change |
| D-09 | §9.23 L71 | change |
| | §9.22 L58; index L33; MAP L479 | not affected |
| D-10 | §9.23 L83–89 | change |
| | §9.22 L58; index L33 ("the evidence-entry gap closes"); MAP L479 R3 note | same qualifier |
| D-11 | MAP L479, L470 | change |
| D-12 | 08.99 L171 (search: the only line) | change |
| E-01–E-03 | E's section-only lines (08.00, 08.99, THEORY-MAP, OUTLINE L55); 08.117 L23 | not affected (none carries the phrase; search: 3 lines only) |
| E-04 | 09.22 L161 | not affected by E-04 (it changes under D-01) |
| | E's section-only lines | not affected |
| E-05 | BOOK-OUTLINE L55 | stays true after E-05 |
| | C1's 13 claim lines | not affected |
| I-05 | §8.115 L44; §8.120 L101 | change |
| | no inbound | — |

## 4. References to missing claims (REVIEWER-NOTE item 7)

| Reference | Content missing or pointer stale | Evidence |
|---|---|---|
| §2.4 L26 "§2.13(c)" | stale | §2.3 L59 holds the content |
| 08.99 L171 "§8.118 L82" | stale | §8.118 L5: the coverage line, now L117–118 |
| §8.119 L34 identity clause | stale (the row repeats content the body does not hold) | C3's body; S0449 search miss. The C125 inventory could not be opened (see §11) |
| §8.90 L77 "W-04" | cannot be traced within the copy | the copy marks W-04 at L68 and L100 |
| §3.7 L15 "CHAPTER-PLAN note" | outside the book | not followable |
| §8.8 L20 "not yet in a section" | stale | its own C1 (L37, L43) |

## 5. Rotated chapters: concept verdicts, proposed statuses, roles
Rule applied: INVALID only where a defect is demonstrated in the concept **as registered**. "Accepted" means I accept the reviewer's verdict on the register basis and the section text, without re-deriving it.

**Ch. 2** (A):

| ID | Reviewer verdict / proposal | Integration | Role |
|---|---|---|---|
| 0056 | VALIDATED (2nd) | accepted | A: application. **Not confirmed**: the meaning is product-independent (a non-implication), so criterion 2 fails. Core if a settled result uses it, else supporting. Removal test not run |
| 0063 | VALIDATED (2nd) | accepted (A-09 caveat) | supporting/example: confirmed |
| 0082, 0083 | PROVISIONAL | accepted | supporting/notation: confirmed (core only on §5.4 C4's condition) |
| 0034 | → PROVISIONAL | confirmed | **record of the estate** (conflict 1) |
| 0040 | → PROVISIONAL | confirmed | application, if the meaning keeps the Int judgement "to the extent of the conflict"; record of the estate if scoped to a report only |
| 0055 | → PROVISIONAL | confirmed | record of the estate: confirmed |
| 0061 | → PROVISIONAL | confirmed | record of the estate: confirmed |
| 0062 | → PROVISIONAL | confirmed | application: confirmed (it judges two vocabularies as a candidate conflict) |

**Ch. 3** (B):

| ID | B's verdict / proposal | Integration | Role |
|---|---|---|---|
| 0047, 0064, 0092, 0093 | VALIDATED | accepted | 0047 supporting (method), 0064 supporting (lens): confirmed. 0092, 0093 "core": removal test not shown |
| 0001, 0002, 0004, 0005, 0010, 0162, 0184, 0185 | PROVISIONAL | accepted | "core": plausible (they feed §9.20.7); not verified |
| 0007, 0008, 0065, 0090, 0094, 0095, 0097, 0098, 0258, 0260 | PROVISIONAL | accepted | supporting: confirmed |
| 0041, 0043 | PROVISIONAL | accepted | application: confirmed |
| 0003, 0006, 0009, 0039 | stay INVALID | confirmed (defects demonstrated: values outside the enum; conflation; mis-typing; circularity) | B's "core" **not confirmed**: a defeated concept cannot pass the removal test as a premise of a settled result. How W8 applies to INVALID rows is a question for the Professor |
| 0033 | stays INVALID | confirmed (a norm inside the definition misclassifies a regenerable artifact wrongly cited) | supporting: confirmed. I-06: the basis must state the defect |
| 0042, 0046, 0066, 0091, 0096, 0038, 0057 | stay INVALID | confirmed (own invariant breached; `generates` in the composition set; refuted senses; circular; refuted as necessary) | as B |
| 0044 | stays INVALID | confirmed, with C's reservation: a one-line scope argument is owed (a voluntary standard is "obeyed" while it is adopted) | application |
| 0037 | stays INVALID | **not confirmed as consistent with B's own 0067 reasoning** (conflict 3) | supporting |
| 0011 | → PROVISIONAL | confirmed, on the condition that the row records the restated meaning; S0008's "spaces NEST" reading stays refuted | application |
| 0029, 0031, 0032, 0035, 0036, 0045, 0067 | → PROVISIONAL | confirmed (support, boundary or application faults; no defect in the registered meaning) | as B |
| 0030 | → PROVISIONAL | **not confirmed: keep INVALID** (conflict 4) | record of the estate |

New defects found while checking: I-01, I-06, and B-09's one real forward premise (§3.6 L110).

## 6. The Ch. 0–1 re-grade (SCOPE §2.1)

| Row | Status in copy | Integration verdict |
|---|---|---|
| CON-0012 | PROV | confirmed (stale marks: C-05, I-02) |
| CON-0015 | INV | confirmed (two senses merged) |
| CON-0017 | INV | confirmed (not a partition) |
| CON-0018 | INV | confirmed; history reworded (C-06) |
| CON-0020 | INV | confirmed |
| CON-0021 | INV | confirmed |
| CON-0022 | INV | **disputed → PROVISIONAL** (C-03) |
| CON-0023 | INV | confirmed |
| CON-0024 | PROV | confirmed |
| CON-0025 | INV | **disputed → PROVISIONAL** (C-01) |
| CON-0027 | INV | confirmed, marginal: the defect is the author's own later withdrawal of the premise (S0019 L23–29 against L173) |
| CON-0028 | PROV | confirmed |
| CON-0033 | INV | confirmed (I-06) |
| CON-0044 | INV | confirmed, with reservation |
| CON-0051 | INV | **disputed → PROVISIONAL** (C-02) |
| CON-0054 | PROV | confirmed (C-07) |
| CON-0084 | INV | **disputed → PROVISIONAL** for the definition (C-04) |
| CON-0266 | INV | confirmed |

Tags at 00.02 L49, L51, 01.17 L18, 05.01 L25, 05.02 L39, the TODO rows T0-15, T0-16, T1-51, and 05.99 L30 match the register (C, spot-checked). 01.99 L58 is incomplete (C-05).

## 7. Conflicts between reviewers

| Pair | Resolution | Reason |
|---|---|---|
| 1. A (application) vs B (record) on CON-0034's role | record of the estate | Criterion 2 makes it application, but the tie rule ("record only if no judgement") applies: the row is a fidelity report |
| 2. D-08 vs E-05, the same text | apply E-05 at §8.112 L40; leave OUTLINE L55 | One edit makes both true |
| 3. B: 0037 INVALID vs 0067 PROVISIONAL | treat both alike. PROVISIONAL if the source's application matrix is not part of the registered concept; INVALID for both if it is (the Professor decides) | Both faults lie in the source's application, not in the registered definitions. Contrast 0042, whose breached invariant is in the meaning |
| 4. B (0030 → PROVISIONAL) vs the register | keep INVALID | S0020 L57–63, L146: "ALL SEVEN belong to L-B" while D-6b is "product-side" and D-4 is absent. The membership is part of the registered meaning |
| 5. B vs C on CON-0044 | INVALID with C's scope line | The counterexample breaks "imposed"; its scope deserves one line |
| 6. C-08 and E-05 (both §8.112 C1) | compatible | Write C-08's additions as "no field in D" |
| 7. D-01 and E-04 (both describe §8.119 C3) | compatible | Different lines |
| 8. A-04 and B (CON-0092 VALIDATED) | compatible | The rewrite of §2.10 L44 keeps "CON-0092 stands without the counts" |
| 9. E's severity (high) for E-01–E-03 | normal | Each denial is true under both readings; no dependant |

## 8. Concordance (K6): term · confirmed corrections

| Term | Confirmed corrections |
|---|---|
| T01 identity link | E-04 (H) |
| T02 not built | E-05 = D-08. E's "third sense" (08.46–08.51) is a recommendation to the outline row, not confirmed as a defect |
| T03 no counterpart | none. 08.89 L66 and 08.94 L25 (book-level sense) are a recommendation |
| T04 current authority | E-01–E-03 |
| T06 field minimality | none. Five older "primitive minimality" lines: optional R3 notes |
| T09 contested | I-05 |
| T10 tombstone | none. 09.16 L84 against §9.18.7 is reported, not confirmed (Ch. 9 is out of scope; "value" may mean CE*'s values) |
| T05, T07, T08, T11, T12 | none |

## 9. Decisions in scope (task 10)

The decision as the copy records it (§9.23 L66, L71, L83, L93; 09.99 L116): the Principal, 2026-11-28, "AoT reading: (b), as fidelity, not granularity". The question as put (L93): (a) "appends an entry" (origin independent, gap open); (b) "appends the entry the input carries".

**What it decides:** AoT is read as (b), the appended entry is the input's own, and nothing is decided about how many entries an input carries.

**What the copy treats as decided beyond it:**
- (i) The gloss "exactly … and nothing else" (L66, L93; §9.20 L78; MAP L479) is an unmarked Int.
- (ii) "origin's record half for acts follows from AoT (Ded, by the reading-2 run)" (L71). The consequence was settled conditionally in item 1, but its label rests on a model run (D-09).
- (iii) "the gap closes" (L83; §9.22 L58; index L33). It closes at the level of the premises only (D-10).
- (iv) "no further member is needed for this gap" (R3 at L89). This answers item 3's separate "For the Principal" question by inference.

Origin staying a premise, nothing removed from A_T, and Question G open restate settled text or the ruling, and go no further. §9.20 L78, the index row, 09.99 L116 and MAP L479 (R3) otherwise record the decision as made. MAP L479's heading "settled in part" (D-11) and §9.23 L3's "One question for the Principal" (out of scope) are stale.

**Question to the Principal instead of an edit:** does ruling (b) also close §9.23.5 item 3's question, whether origin or another member should cover evidence entries? Options: (i) yes, closed by (b), and the R3 note stands, marked Int; (ii) no, it stays open as a separate choice about enforcement.

## 10. Coverage gaps (reported, not filled)
- **Concordance (E):** 373 of 1,143 lines were not judged (T03 79, T05 53, T07 104, T09 83, T10 54), all outside §8.112–§8.120, Ch. 9 and the outline. SCOPE §2.6 asks for every use.
- **Ch. 2 anchors:** about 60% point into `docs/knowledge_tranfer/` (forbidden), so they are unchecked by rule. H-08's code checks and Ch. 1 cross-references were not checked.
- **Ch. 3:** S0166 L1015–1038, S0043 L52 and S0022's tally rows are unverified. The Ch. 6 forward references were not followed.
- **Re-grade:** sources other than S0032 were not re-read (C). C97's records cannot be opened.
- **D-4:** its decision text is not on any list, so whether the "not built" convention matches it is unverified.
- **The decision record against WORKING-INSTRUCTIONS-IN-FORCE:** compared by no reviewer, and not by me.
- **Summaries:** none exists for Ch. 2 or Ch. 3. Whether K3 makes one due at rotation is not stated (Professor or Principal).
- **Roles:** "core" proposals lack a removal test across the book. How W8 applies to INVALID rows is open.
- **Not re-verified by me:** C-13 (b)–(d); C's and D's coverage tables and R2 judgements; D's 301-quotation script; B's laminar computation (1,940 / 0 / 946); the VALIDATED and PROVISIONAL verdicts beyond their register basis; §8.114 L48.
- **Out of scope, one line each:** MAP L480 still lists §8.1–8.111 and §9.1–9.22; the register has no role column; MAP L59, L88, L93 and L457 lie outside the map lines in scope but are affected by R3.

## 11. Access deviations (task 9)
- **A:** one glob grep over a copy folder (`chapter_03/03.01-*.md`). It ran, returned nothing, and the file was then read by name. Minor (book file in the copy). No finding rests on it.
- **B:** one blocked `ls`; it did not run.
- **C:** one wildcard command was refused and did not run.
- **D, E:** none.
- **Reads outside the copy:** C and D opened STEP1-INVENTORY files (permitted by SCOPE §2.3). A and E read lane-tool headers (no book content). All corpus sources the reviewers named are on the allowed list (checked: 33 IDs, including S0721, S0381, S0375, S0427, S0397); none is on the "never" list.
- **Sample check on the copy:** A-04, A-06, B-01, B-04, C-01, C-05, C-08, D-01, D-12 and E-01–E-04 all rest on the copy and allowed sources. Only C-12 (c) and C's and D's coverage items rest on the inventories, as permitted.
- **My own:** one attempt to grep the C125 STEP1-INVENTORY was denied by the permission system and did not run, because my commission does not list the inventories. E-04's item-7 judgement therefore rests on the copy and an S0449 search.

## 12. Files opened, commands and searches
**Read (Read tool):**
- In `06-theory/manuscript/review/CONSOLIDATION-S0428-S0452/`: INTEGRATION-COMMISSION.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv, REPORT-A.md, REPORT-B.md, REPORT-C.md, REPORT-D.md, REPORT-E.md.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.

**Copy (BOOK-UNDER-REVIEW), by sed, grep, cat or python on named files:**
- `tmp/tools/book_search.py` (L1–40).
- `06-theory/CONCEPT-REGISTER.tsv`: header and the rows named in §§2, 5 and 6.
- Ch. 2: 02.00-index, 02.04 L20–56, 02.05 L11 and L19, 02.08 L56, 02.10 L25–50, TODO.md (grep T2-05, T2-11).
- Ch. 3: 03.00-index; 03.02 (grep "order"); 03.03 L30–36; 03.05 L54; 03.06 L30–40, L55–66, L84–88, L105–112; 03.07 L13–16, L28–34; 03.08 L58–70, L85–100; 03.09 (grep of S-ID citations); TODO.md L10–20, L38–44; and a role-tag count over 03.01–03.10.
- Ch. 0, 1, 5: 00.02 L45–53, L73–74; 01.17 L18, L23; 01.05 L25; 01.14 L160–163.
- Ch. 8: 08.00-index L127–135; 08.08 (grep); 08.90 L66–69, L77, L100; 08.99 L171, L177; 08.112 L20–42, L49; 08.113 L3, L55–65; 08.114 L3; 08.115 L3, L44, L51; 08.116 L3, L12–16; 08.117 L19–25, L36, L43, L92, L107–114; 08.118 L1–8, L64–82, L114–122, and grep "insufficient"; 08.119 L30–34; 08.120 L20–25, L101; 08.21 L201 (grep).
- Ch. 9: 09.00-index L33; 09.10 (grep Q1/Q3); 09.12 L29; 09.16 L84; 09.18 L66–70, L118–122, grep "changes no value"; 09.20 L78; 09.22 L58, L161; 09.23 L1–4, L60–100; 09.99 L116–117.
- `06-theory/THEORY-MAP.md` L88, L93, L286–294, L469–470, L479–480, grep "fidelity, not granularity".
- `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` L95–133.

**Corpus (allowed list only; line ranges or grep):** S0016 L149–152; S0020 L55–64, L146; S0021 L166–172, grep RQ-002; S0026 L45–55; S0029 L1–30; S0032 L63, L167, L190, L233; S0043 L44–52; S0429 L1076, L1918, L2865–2882; S0439 L155–160, L222–238, grep "5/5 RED"; S0440 L598–612; S0445 L19–23; S0449 (grep for claim identity, no hit). Also `CORPUS-ALLOWED.tsv` (head; grep for 49 S-IDs).

**Lane tool:** `tmp/tools/inbound_citations.py` (L1–30 read), then run twice with `--root <copy>` from its first call, for CON-0012, 0025, 0051, 0022, 0084, 0030, 0037, 0033, §8.118 C2, §3.8 C7, §8.90; and for CON-0034, 0040, 0055, 0061, 0062, 0011, 0029, 0031, 0032, 0035, 0036, 0045, 0067. Outputs: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-int/r3.txt` and `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-int/r3b.txt`.

**Copy's book_search.py (searches the copy only):**
- "CON-0055" "§2\.13" "Q3's current authority" "identity link, an unrecorded" "RQ-002 \(adopted"
- "CON-0025" "CON-0051" "CON-0084" "CON-0022" "CON-0012"
- "Genesis"; "ValidityContext" (with a heading regex); "5/5 RED"; "D-05 progress" "AoT reading"; "category set of Ch. 2"
- "Why invalid" "not built, not refuted" "settled in part" "each of which recorded itself independent" "§8\.118 L82" "Insufficient support…" "only through roots and holders"

**Other commands:** `mkdir -p` of the scratch dir; `test -f`, `wc -l`, `head`, `cut`, `tr`, `awk` on named files; small python `-I` one-liners printing line contexts; scratch files regrade.txt, inv3.txt, idx.txt, bs1.txt.

**Item-5 files, access and edits:** no working chapter, map, register, outline, summary, BASELINE-REVISIONS, 02-FILES.jsonl, `00-access/`, sealed, hold-out or quarantine file was opened, and no git history was used. One permission-denied attempt is disclosed in §11. I edited nothing in the repository and sent nothing to an outside service.
