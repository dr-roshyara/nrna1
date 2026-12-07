CONSOLIDATION S0755–S0786: REPORT H

**Starting-context disclosure (D-T1).** Before starting I was given:
- three instruction files: the user's global CLAUDE.md, the project CLAUDE.md and the project .claude/CLAUDE.md. They are about PublicDigit engineering, sessions and planning. I did not use them, apart from the general read-only behaviour they share with my role.
- a git-status snapshot of the branch election-flow-updated and five recent commit subjects. Not used. I ran no git command.
- a commit-attribution reminder and MCP-server instructions (artifacts, docs, easel). Not used.
- the reviewer role prompt: read-only, report as text, list every file and command. Used throughout.
- the Professor's dispatch notes. Used.

Binding documents, all read in full: COMMISSION-H.md, REVIEWER-NOTE.md, 03-methodology/REVIEWER-INSTRUCTIONS.md, SCOPE.md and C3-TERMS.tsv. I did not open RULEBOOK-v1.7.md. The commission names it, but none of my judgements needed its text beyond what REVIEWER-INSTRUCTIONS restates (A6 and the §10 class names).

## 1. Concordance generation (task 1)

The copy does hold the tool: `<copy>/tmp/tools/term_concordance.py`. Its root is `parents[2]` of its own path, which is BOOK-UNDER-REVIEW, so it searches the copy. It read the copy's `book_synonyms.tsv`, which records no synonyms for T11–T20.
- **Output:** `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-H/c3-list.md`, 1,196 lines for all twenty terms.
- **T11–T20:** 576 lines (36 + 40 + 55 + 26 + 20 + 25 + 23 + 74 + 232 + 45). This matches the figure at preparation.

**A defect in the term list itself (verified fact).** In C3-TERMS.tsv, rows T09 (file line 10), T16 (line 17) and T17 (line 18) have three tab-separated fields instead of four (awk NF count). In each, the tab before the definition is missing, so the definition text was appended to the regex. Consequences:
- The last alternative of each regex can never match: `\bpreserved history\b` (T09, reader G's term), `\ba projection of\b` (T16) and `\bnothing but an act confers\b` (T17).
- The "Definition" column of T16 and T17 is empty in the tool output. I judged T16 and T17 against the text merged into column 3.
- **Lines the list therefore misses.** A copy `book_search.py` run found these. It searches chapter sections, the register and the map only, not the summaries or the outline. I list them; I did not judge them, since they are outside the list.
  - T16, "a projection of": 08.99:422, 08.153:38, 08.181:20 and :23, 08.22:125, 08.62:12, 08.131:51, 08.159:37, 08.194:21 and :54, 08.196:20, plus one line each in 08.133 and 08.153 §8.153.2 (line numbers not captured because the output was truncated).
  - T17, "nothing but an act confers": 01.00:44, 01.06:1, 08.107:50.

## 2. Concordance table

| term | lines listed | judged | consistent | ambiguous | inconsistent | qualified | false positives |
|---|---|---|---|---|---|---|---|
| T11 Zero a capability; known candidates; "detects, never decides" | 36 | 36 | 33 | 1 | 2 | 0 | 0 |
| T12 candidate / known dimension | 40 | 40 | 35 | 2 | 0 | 3 | 0 |
| T13 dimension / statement | 55 | 55 | 52 | 0 | 0 | 3 | 0 |
| T14 parsing / semantic reconstruction | 26 | 26 | 26 | 0 | 0 | 0 | 0 |
| T15 open fork of the semantic interpreter | 20 | 20 | 20 | 0 | 0 | 0 | 0 |
| T16 projection | 25 | 25 | 22 | 0 | 1 | 2 | 0 |
| T17 acceptance / standing by an act | 23 | 23 | 22 | 0 | 0 | 1 | 0 |
| T18 Kernel preserves; regimes reason | 74 | 74 | 74 | 0 | 0 | 0 | 0 |
| T19 E10 and "no known gap" | 232 | 232 | 201 | 4 | 3 | 17 | 7 |
| T20 decision readiness | 45 | 45 | 43 | 2 | 0 | 0 | 0 |
| **total** | **576** | **576** | 528 | 9 | 6 | 26 | 7 |

Every listed line was judged; I did not sample. How I judged context:
- Context was read with a ±110 to 330-character window around each match, plus a whole-line read where a status or a qualifier might sit elsewhere on the line.
- For E10 and "detects, never decides", I checked the claim header of each claim that cites it.
- Change-log rows often hold the old and the new text side by side. I judged them as records, consistent unless the new text itself errs.

**Qualified and false-positive lines:**
- **T12 qualified:** 02.08:126 (Ch. 2's own admission sense of "candidate dimension"), 08.203:57 and :62 (candidate dimensions kept from candidate propositions, following the homonym).
- **T13 qualified:** 08.192:40, :74, :86 (each states its reading).
- **T16 qualified:** 08.152:76 and 08.153:58 (Projection_R recorded as a homonym of CON-0260).
- **T17 qualified:** 09.07:124 ("acceptance, where it is the adoption act").
- **T19 qualified, 17 lines:** S0117's and S0164's capability criterion "E10", which the book records as a homonym. These are 08.17:34, 37, 38, 39, 41, 44, 47, 53, 108, 109; 08.15:64, 65, 66; 09.10:200; 09.19:71; 09.99:156 and :204.
- **T19 false positives, 7 lines:** 09.19:40, BOOK-OUTLINE:181, CONCEPT-REGISTER:225 and :233, 08.00:33 and THEORY-MAP:475 (all S0117's or S0164's E10, with no homonym mark on the line), and 10.99:91, where "E10" is a consolidation finding ID.

**Carry item 14 (T18):** at all 74 uses, §8.143 C1's divergences travel with the slogan: the class (U2), and, conditionally on CE's placement, standing.
- 08.182:1 keeps "conditionally" without naming CE's placement. The body (L25, L30) names it. Consistent.
- The change-log rows (99:373, 374, 381, 402, 403, 456) show the corrected pre-S0724 text. In each, the new column carries both divergences.

## 3. Inconsistent uses (findings)

| file:line | term | severity | correction | note text | found under | class | R3 |
|---|---|---|---|---|---|---|---|
| 08.190:50 (C3 header) and 08.190:54 (C3 body) | T19 | normal | replace "(§2.8.8; §5.4 C4, limit 2)" with "(§2.8.8; CON-0083, provisional; §5.4 C4, limit 2)" at both sites | "E10 is a candidate, provisional (CON-0083); its licence travels within §5.4 C4's limits (carry item 17)." | concordance check T19 (carry item 17); checklist, carried qualifiers | dropped qualifier | "§8.190 C3": 41 claim, 137 concept, 114 section-only. The index row 08.00:205 and the map line THEORY-MAP L364 do not mention E10 (absent from the T19 list), so no copy restates the clause. 99:355 records the same text, old and new. |
| THEORY-MAP.md:391 | T19 | normal | "S0113's five knowledge conditions onto E1–E8 and the candidates E9 and E10 (provisional; CON-0082, CON-0083; Ch. 2 §2.8.8)" | "The same question at §9.5 L51 was given the candidates' status at the consolidation S0685–S0723, A-19 (09.99:129); the map line was not." | concordance check T19 (carry item 17) | dropped qualifier | not run: the line restates a question (§9.5 L51), not a claim, and the tool takes claims only |
| THEORY-MAP.md:363 and SUMMARIES/08.SUMMARY.md:405 | T11 | normal | after "detects, never decides" a must-never only, write "(CON-0080, provisional; §5.4 C9)" | "CON-0080's provisional status travels with 'detects, never decides', as at §8.189 C4 (L61) and the index row (08.00:204)." | concordance check T11; checklist, carried qualifiers | dropped qualifier | "§8.189 C4": 106 claim-citing lines. The correction touches only these two restatement lines. |
| 08.202:33 (§8.202 C1 body) | T16 | normal | "and with S_O indexing 𝒟 (§8.200 C2, under the reading of a state as values on dimensions)" | "§8.200 C2 holds the indexing only under the reading of a state as values on dimensions; the premise travels (REVIEWER-NOTE item 11)." | concordance check T16; qualifier step (task 4) | dropped qualifier | "§8.202 C1": 0 claim, 0 concept, 38 section-only. None restates this clause (08.00:217, THEORY-MAP L376 and SUMMARY L432 cite §8.195 C2 only). |

**Severity reasoning (A6), the same for all four.**
- For high: each drops a status or reading carried by a home the claim cites.
- For normal: in each case the citing claim's own labels ([Int], "in direction") and its scope are kept, and the home states the status. Settling the finding changes no claim's verdict, scope, status or home.
- I choose normal.

None of the four is a reconstruction miss.

**Ambiguous uses.** These are recommendations only, normal, and not raised as findings.
- **99:318 (T11).** A change-log record of W1-09 drops CON-0080's provisional status. It is a record, left as is.
- **08.201:44 and :50 (T12).** The file's "D^adopted" and "accepted dimension" (Question 2B) are recorded as the file's names, but the text does not say that adopting a dimension by DimensionAssessment is no act. Suggested addition: "(the file's words; no act shown, Ch. 1 §1.6)".
  - "§8.201 C2" not run separately. The claim-level R3 for §8.201 is not needed for an addition of this kind.
- **08.192:48 (C3 header) and 08.194:36 (C2 header) (T19).** In each header E9 carries its status ("CON-0082, provisional") and E10 does not. The body states E10's status (192:51; 194:40). Suggested: add "(CON-0083, provisional)".
  - R3: "§8.192 C3" 68 claim, 20 concept, 68 section-only; "§8.194 C2" 35 claim, 0 concept, 94 section-only.
- **08.193:51 (C3 header) and 08.194:48 (C3 header) (T19).** E10 is cited bare; the body carries the status (193:57; 194:50). Same suggestion.
  - R3: "§8.193 C3" 33 claim, 0 concept, 61 section-only; "§8.194 C3" 53 claim, 107 concept, 65 section-only.
- **08.199:11 (.1 item 3) (T20).** Decision-readiness is restated without CON-0012's provisional status. Practice elsewhere keeps such statuses in .1, for example 08.188:12, "still provisional". Suggested: "the book's provisional term".
  - R3 "§8.199 C1": 7 claim, 254 concept, 46 section-only.
- **08.107:66 (T20).** S-material DecisionReadiness is mapped to the decision package (§5.1, CON-0048) without naming CON-0012 (decision-readiness, provisional), whose second home is §5.1. This is a possible missed home, minor.

## 4. Bare citations of E10 or "no known gap" (carry item 17)

Every use whose line carries neither CON-0083 nor "provisional" next to E10. "Covered" means the citing claim states the status in its header or body at the line given.

| file:line | as cited | judgement |
|---|---|---|
| 02.08:206 | "nor E10, an unknown dimension" | consistent: classification within E10's home chapter |
| 02.08:282, :286 | "Candidates … E10 only 'no known gap', never 'complete'"; "the candidates E9, E10" | consistent: home section; "candidate" stated, "provisional" not |
| 05.04:93, :94, :97, :191 | licence; limit 3; ZI-10; open question | consistent: E10's home (status at 05.04:91) |
| 05.99:39, :40 | change-log record of §5.4 | consistent (record) |
| chapter_08/TODO.md:23 | "bearing on E10 and §5.4 C4's limit 1" | consistent: pointer, no claim rests on it (adding the status recommended) |
| 08.112:71 | "Ch. 2 §2.8.8 (E1–E10)" | consistent: range pointer; the mapping is to E6 |
| 08.188:54, :58, :75, :76 | licence; limit 3; open question; challenge | consistent: covered (C3 header L52, L53) |
| 08.188:60 | "E10's own source is S0721 (§2.8.8; CON-0083)" | consistent: CON-0083 given, "provisional" omitted |
| 08.189:1 (title) | "input to E10's limit (§5.4 C4)" | consistent: pointer, no agreement |
| 08.189:30, :31, :32, :33, :34, :71 | licence and limit 1 | consistent: covered (C1 header L27) |
| **08.190:50, :54** | "in direction with E10's licence 'no known gap', never 'complete' (§2.8.8; §5.4 C4, limit 2)" | **inconsistent: C3 states the status nowhere (finding, §3)** |
| 08.192:48 | "E10 within §5.4 C4's limits" | ambiguous: header; body L51 covers |
| 08.192:50, :52, :71, :74 | classification; pointer; challenge | consistent (C3 body L51) |
| 08.193:32, :40, :43 | classification; "as C1"; mapping | consistent: covered (C1 L26; :40 points to C1) |
| 08.193:51 | "E10 'only found by search'" | ambiguous: header; body L57 covers |
| 08.193:59 | "in direction with E10's licence … (§2.8.8), within §5.4 C4's limits" | consistent: covered (L57) |
| 08.193:64 | open question | consistent: pointer |
| 08.194:36 | "E10 within §5.4 C4's limits", "ZI-10 (E10's licence)" | ambiguous: header; L40 covers |
| 08.194:38, :42, :43, :44, :45 | mapping; [Ded]; licence agreements; lineage | consistent: covered (C2 body L40) |
| 08.194:48 | "in direction with E10 transferred to propositions, within §5.4 C4's limits" | ambiguous: header; L50 covers |
| 08.194:52, :55, :57 | ZI-10; transfer; licence | consistent: covered (L50) |
| 08.194:64, :65, :67 | open questions; challenge | consistent: pointers |
| 08.201:108 | ".6: termination reads as 'no known gap' with S0767's Zero" | consistent: covered (C3, L54 and L60 carry the status) |
| SUMMARIES/08.SUMMARY.md:402 | "S0721, the branch source of Z2, E9 and E10" | consistent: block-header pointer |
| **THEORY-MAP.md:391** | "S0113's five knowledge conditions onto E1–E10" | **inconsistent (finding, §3)** |
| 08.99:318, 320, 322, 333, 341, 355, 369, 371, 387, 391, 392 | change-log copies | consistent as records. 99:355 is the record of 08.190 C3. |

No use states that E10 licenses "complete". Every use of the licence that I read says "no known gap", never "complete".

## 5. Qualifier restatements (task 4)

| file:line | claim | inside / outside |
|---|---|---|
| 08.200:1, :10, :38, :42, :81; 08.00:215; SUMMARY:430; THEORY-MAP:374; 08.99:497 | §8.200 C2 [Ded, under the reading of a state as values on dimensions] | inside |
| **08.202:33** | §8.200 C2 cited as "S_O indexing 𝒟" | **outside (finding)** |
| 08.201:1, :41, :46; SUMMARY:431; 08.00:216; 08.99:498 | §8.201 C2 "asserted, not derived, holding if …" | inside |
| THEORY-MAP:375 | §8.201 C2 | inside ("asserted, not derived" kept; the "holding if" condition omitted, which narrows and does not overstate) |
| 08.201:1, :29, :31; SUMMARY:431; 08.00:216; THEORY-MAP:375 | §8.201 C1 "asserted, not derived" | inside |
| 08.192:1; SUMMARY:408; THEORY-MAP:366; 08.00:207; 08.199:60 | §8.192 C2 [Ded, under a stated reading] | inside |
| 08.202:1, :38, :43; 08.00:217; THEORY-MAP:376; SUMMARY:432 | §8.202 C2 "where it confers standing" | inside |
| 08.203:1, :39; 08.00:218; SUMMARY:433 | §8.203 C2 "where it confers standing" | inside |
| 08.204:1, :12, :48, :53, :110; 08.00:219; SUMMARY:434; THEORY-MAP:378 | §8.204 C3 "where it confers standing" | inside |
| 08.199:1, :31, :40; SUMMARY:429; 08.00:214; THEORY-MAP:373 | §8.199 C1 decision readiness "in part" | inside. 08.199:11 keeps "in part" in substance and drops the provisional status (ambiguous). |
| 08.197:1, :72, :80; SUMMARY:420; 08.00:212 | §8.197 C4 "readiness to act in part" | inside |
| 08.202:30; SUMMARY:432; 08.00:217 | §8.202 C1 "an observation a projection, in direction" | inside |
| 08.201:1, :67, :69, :107; SUMMARY:431; 08.00:216; THEORY-MAP:375, :603 | §8.201 C4 "a design candidate, not adopted; the fork open" | inside |
| 08.201:54, :60, :108; SUMMARY:431; 08.00:216 | §8.201 C3 termination "conditioned on S0767's Zero" | inside |
| all 74 T18 uses | §8.143 C1 "in direction" | inside |

## 6. Drift outside the list, and out-of-scope observations (one line each, not reviewed)

- 08.202:33: "The phase order (L902–914) is a design candidate." "not adopted" is absent. This is T01 territory, reader G's.
- 08.152:54: "a design candidate, in direction with 'kernel preserves; regimes reason'". "not adopted" is absent (T01, reader G).
- CONCEPT-REGISTER:225 and :233, 08.00:33, THEORY-MAP:475, BOOK-OUTLINE:181 and 09.19:40 use S0117's or S0164's "E10" with no homonym mark on the line. The homonym is recorded at §8.15 L65, §8.17 L47, §9.19 L71 and §9.10 L200.
- THEORY-MAP L603, the open-fork line, has entries up to C207 only. §8.202 C1's "settled" (S0774 L868, a reply's word, the fork open) is not noted there. This is an observation, not a finding: the reply argues for no branch.
- C3-TERMS.tsv rows T09, T16 and T17 are malformed (§1). T09 belongs to reader G; its form `\bpreserved history\b` was not searched.

## 7. Summary

1. All 576 listed lines of T11–T20 were judged on the copy, using the copy's own tool. The count matches preparation.
2. There are four findings, all normal and all of class "dropped qualifier".
3. First: §8.190 C3 (L50, L54) cites E10's licence without E10's status.
4. Second: THEORY-MAP L391 keeps the uncorrected "E1–E10" that §9.5 L51 corrected.
5. Third: THEORY-MAP L363 and SUMMARY L405 drop CON-0080's provisional status from "detects, never decides".
6. Fourth: §8.202 C1 L33 cites §8.200 C2 without its reading.
7. Carry item 14 holds: §8.143 C1's divergences travel at all 74 uses.
8. Carry item 17: E10's status travels at every claim except §8.190 C3. Four claim headers state it only in their body (ambiguous). No use licenses "complete".
9. Homonyms: CON-0033's projection is not confused with the coordinate projection at any listed use.
10. The capability-criterion "E10" of S0117 and S0164 is kept apart wherever the section records it.
11. Acceptance by policy is everywhere "a divergence where it confers standing".
12. The term list's rows T09, T16 and T17 are malformed. About 15 uses of T16 and T17 lie outside the list and were not judged. They are listed in §1 for the integration.
13. Unproven: lexical search finds no use phrased in other words, and a context window is not a reading of a whole section.

**Process independence.** Independence here is a matter of process, not of persons. I saw no other reviewer's report, no Part A flags and no settlement text beyond the copy.

## 8. Limits

- I ran no R1, R2, quote check or mechanical check: the commission gives me no sections, and its tasks list only the concordance and R3.
- Part A belongs to the section readers, and I did not open it.
- Context was read through windows of the matched lines and claim-header lists, not by reading whole sections.

## 9. Files opened and commands run

**Opened with Read:**
- the commission, REVIEWER-NOTE.md, SCOPE.md and C3-TERMS.tsv in `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- `<copy>/tmp/tools/term_concordance.py` and `<copy>/tmp/tools/book_synonyms.tsv`
- my scratch `c3-list.md` (the read was refused as too large; nothing was read)
- two harness-saved outputs of my own commands under `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/…/tool-results/` (`b001xnh94.txt`, the T13 contexts; `beosjvgfh.txt`, the T19 batch 1)

**Read through grep or sed, each named by its full literal path under `<copy>` = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/BOOK-UNDER-REVIEW`:**
- `06-theory/THEORY-MAP.md` and `06-theory/CONCEPT-REGISTER.tsv`
- `06-theory/manuscript/BOOK-OUTLINE.md`, `SUMMARIES/08.SUMMARY.md` and `SUMMARIES/02.SUMMARY.md`
- chapter_00/00.09; chapter_01/01.17, 01.99 and TODO.md; chapter_02/02.08; chapter_05/05.00, 05.01, 05.04 and 05.99; chapter_09/09.05, 09.07, 09.10, 09.19 and 09.99; chapter_10/10.99
- chapter_08/ 08.00, 08.15, 08.17, 08.63, 08.66, 08.97, 08.99, 08.107, 08.112, 08.143, 08.144, 08.148, 08.151, 08.152, 08.153, 08.154, 08.161, 08.166, 08.173, 08.176, 08.178, 08.180, 08.182, 08.183, 08.184, 08.185, 08.186, 08.187, 08.188, 08.189, 08.190, 08.191, 08.192, 08.193, 08.194, 08.195, 08.196, 08.197, 08.198, 08.199, 08.200, 08.201, 08.202, 08.203, 08.204, and TODO.md (each under its full filename)

**Commands:**
1. `ls -l` on the copy's term_concordance.py and book_synonyms.tsv.
2. `mkdir -p` on my scratch directory.
3. term_concordance.py: `--help` once, then the term list with `--out <scratch>/c3-list.md`, then `--count`.
4. `grep -n -F '## T'` on c3-list.md, and sed/grep/cut/awk over c3-list.md to extract refs into `<scratch>/refs.txt`.
5. Per term T11–T20: `grep -n -H -i -E` with the term's forms on the listed copy files, piped to my scratch filters `ctx.py` and `e10.py` (written with heredoc `cat`) or an inline `python3 -I -c` filter. T18 was also searched with `grep -F`, first case-sensitive and then with `-i`.
6. `sed -n 'Np'` reads of single lines: 08.190 L75 and L50; SUMMARY L405; THEORY-MAP L98–106, L363, L375, L603; 08.99 L318 and L348; 08.201 L58; 08.202 L33; 08.189 L1; 08.107 L66; 08.199 L9–13; TODO.md L23; 08.194 L31, 36, 38; 08.192 L48.
7. `grep -n -o` for CON-0080 and CON-0083 in SUMMARY, 08.99, THEORY-MAP and 08.190.
8. `grep -n -E` for claim headers in 08.188, 08.189, 08.190, 08.192, 08.193, 08.194, 08.195, 08.196, 08.197, 08.198, 08.199, 08.200, 08.201 and 08.202.
9. `awk -F'\t' NF` on C3-TERMS.tsv; `sed -n` on c3-list.md L847–848 and L875–876.
10. `<copy>/tmp/tools/book_search.py` `--help`, then `'\ba projection of\b' 'nothing but an act confers' --max 200`.
11. The lane's `tmp/tools/inbound_citations.py --root <copy>`: `--help`; "§8.190 C3"; "§8.202 C1" (twice); "§8.189 C4"; "§8.199 C1"; "§8.192 C3"; "§8.193 C3"; "§8.194 C2"; "§8.194 C3". Each call passed `--root <copy>`.
12. grep/awk summaries over the saved R3 output and over `<scratch>/t19-changelog.txt`.
13. Two `grep -o` calls with long `{0,80}` quantifiers failed in ugrep with "exceeds complexity limits". They produced no output and were replaced by Python filters.

**Deviations, disclosed:**
- Filenames were taken from the concordance tool's output, which is the copy's index of uses. I extracted them with awk and sed text processing, not with `grep -F`, and then wrote each path literally.
- My scratch Python and awk filters iterate over input lines. No shell loop, glob, `cd` or shell variable was used.
- I reached no file named in REVIEWER-NOTE item 5, nothing in `00-access/`, and no corpus source. Nothing was edited in the repository. Scratch files: `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-H/c3-list.md`, `refs.txt`, `t19-changelog.txt`, `bin/ctx.py` and `bin/e10.py`.
