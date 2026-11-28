CONSOLIDATION S0428–S0452: REPORT C

## 0. Starting-context disclosure (D-T1)
- **Instruction files given:** the user's global CLAUDE.md (model IDs, SDK notes), the project CLAUDE.md (a PublicDigit voting-platform overview) and the project .claude/CLAUDE.md (engineering process, EP-01, the Operating Loop, documentation and session rules). **Not used** for any judgement here, apart from their general read-only and no-glob discipline, which my commission also sets. I did not follow their session-log, plan or commit rules, because I am read-only.
- **Repository state shown:** branch `election-flow-updated`, a git status listing modified and untracked files (session logs, `START-TIMES.tsv`, membership guides and others). **Not used.** No file named there was opened because it was named there.
- **Recent commit subjects shown:** five `docs(knowledgeos)` subjects (an access record entry, the consolidation's reviewer note and frozen copy, the D-T3 decision record). **Not used.**
- **Other injected text:** the agent role text (independent reviewer, read-only, report as text), the caller's dispatch (scratch path, no globs), a coordinator message asking me to continue after a usage-limit stop, and MCP server notes. The role text and dispatch were **used as binding** (they restate the commission). The MCP notes were **not used**.

## 1. Summary (at most 15 lines)
1. §8.112–§8.116 hold up against their sources. I located 129 cited quotations by script; every one is present, and 127 sit within the cited lines. The two that do not are a quotation verbatim only at a later line (S0429 L1918) and a two-line offset (S0439 L157 → L159).
2. The role tags in the claims follow W8, with one split owed (§8.113 C4). Index rows L130–131 carry no role tags, unlike L127–129.
3. Change-log rows L158–169 match the text they describe.
4. Of the eighteen re-graded register rows, I confirm 14 and dispute 4: CON-0022, CON-0025, CON-0051 and CON-0084. Under SCOPE §2.2's rule, their recorded faults are of support or "not yet built", or the row contradicts itself.
5. Two stale status marks for CON-0012 survive the re-grade: §1.17 L23 and THEORY-MAP L93. Ch. 1's change log (01.99 L58) does not list them.
6. The W-04 completion (§8.90 L77) restates §9.18 L120 and L122 correctly. But it contradicts the sentence it is attached to, it cites one line for three facts, and within the copy "W-04" marks L68, not L77.
7. Coverage: no material omission. Four normal-level omissions (C-13).
8. Mechanical checks: R1 0 flags; references 522 resolved, 0 unresolved; no duplicates; quotation tool 0/0 (it found no quotations in its format, so my own script did the quotation check); R2 172 tier-D candidates, none a finding.
9. **No critical finding.** 5 high, 8 normal.

Process independence: I did not draft or settle any of this text. I saw no other reviewer's report. Independence is process independence only (same model family as the corpus authors).

## 2. Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Resolved when | Window | Source | Settlement/draft text; role, tag right? |
|---|---|---|---|---|---|---|---|---|---|---|
| C-01 | register CON-0025 (§0.2 L51) | "Stays INVALID" is not shown. (ii) The "conflict with CON-0027's purpose" is with S0019 L173, which the register itself says the annotation withdraws (CON-0027 basis). That counts against CON-0027, not against the enacted mission. S0032's "Mission is vacant" (L167) against "NOT VACANT" (L63) is read by §0.2 L51 itself as the empty statement slot, which is what CON-0025 asserts ("never written as a statement"). The remaining faults (no ratification, artifacts not verified, an abductive argument) are support faults (Int). | high | register row; §0.2 L51; S0032 L63, L167 (read); Ch. 0 TODO T0-14 L39 | → PROVISIONAL, or state a defect that survives §0.2 L51's reading | 00.02 L51, L53, L73; Ch. 0 TODO L39 (status word only); register (history note); outline row (not opened: path not found in the copy) | the row and its tags agree with a demonstrated defect or with PROVISIONAL | pre-freeze re-grade | S0019, S0032 | draft (for this check); role n/a |
| C-02 | register CON-0051 | "Undefined (measurement basis undecided, D-9a), a definition defect". An undecided basis is "not yet built", not disproved (REVIEWER-INSTRUCTIONS "Never… treat 'not yet built' as disproved"; SCOPE §2.2). | high | register row; T0-18 (Ch. 0 TODO L43) | → PROVISIONAL (the metric is named; its basis is open) | 00.02 L74; Ch. 0 TODO L43; 05.01 L46; register; outline row | status follows the rule | pre-freeze | S0019/S0023 (not re-read) | draft |
| C-03 | register CON-0022 | "Definition only negative, no rule for how the kinds combine". The basis says it is "settled by: a definition of the composition (PM-5)", which is an incomplete definition, not a demonstrated defect. "Crosses the other kinds" fixes what is inside. | high | register row; 04.00-index L3 ("registered only", T4-01) | → PROVISIONAL, or name a case the definition misclassifies | 04.00 L3; Ch. 4 TODO L9; register | as above | pre-freeze | S0018 | draft |
| C-04 | register CON-0084 | The row contradicts itself. The basis says "refutation deferred (S0011 RC-23a)", and THEORY-MAP L88 says "refutation deferred to a second runtime". The history says "falsified … a demonstrated defect" and also "the definition survives". The falsification concerns the estate's instance (no mapping artifact), not the concept as defined. | high | register row; THEORY-MAP L88 | → PROVISIONAL for the concept (instance not realized, recorded), or restate the basis | 01.05 L25; Ch. 1 TODO L38; THEORY-MAP L88, L164, L457; outline | basis and history agree | pre-freeze | S0031, S0034 | draft |
| C-05 | §1.17 L23; THEORY-MAP L93 | Stale status after the re-grade: "CON-0012 stays invalid (T1-51)" (§1.17 L23) and "`[CON-0012 ✗]`" (map L93). 01.99 L58 lists only §1.17 L18. | high | R3 on CON-0012 (16 lines; these two keep the old status) | "stays provisional"; map mark updated; 01.99 L58 extended | 01.17 L23 (change); THEORY-MAP L93 (change); 01.99 L40, L55–56 (history, keep); 05.04 L189 (no status, keep) | no line states CON-0012 invalid | pre-freeze | S0017 | draft |
| C-06 | register CON-0018 | Confirmed INVALID, but the note's reason "T1-07 unresolved" is an open question, not a defect. The defect is the merge within the meaning itself: "how much to trust" (evidential) together with "changed only by a governance act" (authority). | normal | register row (S0018 L46, L81–83, L105) | reword the history note | register only | note reworded | pre-freeze | S0018 | draft |
| C-07 | §1.14.1 L162 | CON-0054's first home (the Genesis bullet) carries no status tag, so the re-grade shows only at §5.2 L39. | normal | 01.14 L162 (no CON- tag); register `book_location` | add `[CON-0054 · provisional]` | 01.14 L162 | tag present | pre-freeze | S0024 | draft |
| C-08 | §8.112 C1, Context row | S0429's ValidityContext has ten dimensions (L2869–2880). The row accounts for eight: two with counterparts, six with no field. **Spatial scope and scale are missing.** "Purpose: no field" also needs its qualifier: the claim has no purpose field, but g1 takes a purpose as a query input (§9.18 L55–60), as C2 itself says. | normal | S0429 L2869–2880 (read) | add "spatial scope, scale: no field"; "purpose: no field on the claim; a query input of g1 (C2)" | 13 claim lines (§8.113 L9, L77, L81; §8.115 L65; §8.118 L28, L52, …; index L133; THEORY-MAP L292): they cite C1's homonym or index result, **no change** | row lists all ten | C118 | S0429 | settlement text (W-01); application; tag right |
| C-09 | index L130–131 | Rows 8.115 and 8.116 carry no role tags and no "one line each (§8.11x.3)", unlike L127–129. W8 tags in index rows were treated as a finding at C118 (W-13). | normal | index L127–131 | add roles per claim, as L127–129 | none | rows tagged | C121, C122 | none | settlement text; W8 |
| C-10 | §8.113 C4 | Role split owed. The conditional "a member added to D as a field or kind changes the primitive set" is true whatever K-1 is (W8 criterion 2 fails), and removing it changes no settled result: it is supporting/viewpoint. Only the placement against K-1 is application. | normal | ROLE-CLASSIFICATION-PROPOSAL §2 | "the conditional, supporting/viewpoint; the K-1 placement, application" | index L128 (role list, change); no claim citations | split | C119 | S0432 | settlement text (W-10); tag in part wrong |
| C-11 | §8.112 C2; §8.115 C3 | Line slips: the quoted sentence is verbatim only at S0429 L1918 (L1076 says "can support different rational inferences"); "5/5 RED" is at S0439 L159, not L157. | normal | script q.py; sed of both sources | "(L1918; L1076 in meaning)"; "L159" | none outside the line | cited lines hold the quotations | C118; C121 | S0429; S0439 | settlement; record; tag right |
| C-12 | §8.90 L77 (W-04 completion) | (a) The line says (B)'s questions "have no counterpart in the record"; the R3 note says they "also correspond", which needs "in part". (b) "Kept, not deleted" is cited to L120, which covers refuted entries only: withdrawn entries kept is L121, and annulled entries kept follows from L118 (reversible). (c) Within the copy, W-04 marks L68 and L100 (the eight questions), not L77; the link to C97's W-04 cannot be traced in files I may open. Otherwise the note states L120 and L122 accurately and adds no result beyond that mapping. | normal | 08.90 L68, L77, L100; 09.18 L118–122 | "corresponds in part to …"; cite §9.18 L118–L122; name what W-04 required | 08.99 L177 (keep) | wording and citations fixed | C97 (completion) | S0366 | R3 note; role n/a |
| C-13 | §8.114, §8.116 coverage | (a) S0440 L602–608: four claim invariants; only the first is covered; "supersession must name its successor" bears on CON-0175; their must-never / must-do pairing (C122 item 8) is not covered. (b) S0436 item 4, simplicity of principles ≠ entity count (L182–216), bears on §8.114 C3's minimality. (c) S0436 representation ≠ meaning (L662–773, L756), not covered → would map to §8.113 C2. (d) S0433 item 6, permitted / required / implemented / observed (L271–345), not covered. | normal | inventories C120 and C122 | one line each in §8.114.3 and §8.116.3 | none | lines added or exclusion reasons given | C120, C122 | S0433, S0436, S0440 | draft-level omission; supporting |
| — | §8.114 C3 R3 note | Cosmetic: "§9.23" is printed twice. | normal | 08.114 L48 | delete one | — | — | C120 | — | R3 note |

## 3. Re-grade (SCOPE §2.1/§2.2; the rule as stated in SCOPE §2.2; `RULEBOOK-v1.4.md` not opened)

| Row | Status in copy | Confirmed / disputed | Reason |
|---|---|---|---|
| CON-0012 | PROVISIONAL | confirmed | the faults are of support (no governing record; an unsampled generalization); support was found (S0017 L92; one instance) |
| CON-0015 | INVALID | confirmed | two senses merged in one concept (an activity freeze vs the governed frozen status) |
| CON-0017 | INVALID | confirmed | counterexample: generated/derived is not a partition (a generated index is both) |
| CON-0018 | INVALID | confirmed, note reworded | the merge of senses within the meaning is the defect; "T1-07 unresolved" is not (C-06) |
| CON-0020 | INVALID | confirmed | the reversibility clause is refuted; restated as CON-0163 |
| CON-0021 | INVALID | confirmed | counterexample: EEP stages need approval acts and are re-entered |
| CON-0022 | INVALID | **disputed** | an incomplete definition, settled by adding one; not a defect (C-03) |
| CON-0023 | INVALID | confirmed | three senses under one word |
| CON-0024 | PROVISIONAL | confirmed | one case, no counterexample attempt; the tension with MQ-7 is recorded, not shown to be a contradiction |
| CON-0025 | INVALID | **disputed** | conflict (ii) belongs to CON-0027; the S0032 "vacant" lines are read by §0.2 L51 as the empty slot (C-01) |
| CON-0027 | INVALID | confirmed (Int) | the source's later annotation withdraws the premise of L173 (AIP-14 as mission) |
| CON-0028 | PROVISIONAL | confirmed | support found; "unapproved" is a status |
| CON-0033 | INVALID | confirmed | a norm in the definition misclassifies a regenerable artifact that is wrongly cited as authority |
| CON-0044 | INVALID | confirmed, with a reservation | whether a voluntarily adopted standard falls within "must obey" is arguable; the counterexample's scope deserves one line |
| CON-0051 | INVALID | **disputed** | an undecided basis is "not yet built" (C-02) |
| CON-0054 | PROVISIONAL | confirmed | n = 1; a disagreement between sources; the refuted reading is CON-0266 (home tag: C-07) |
| CON-0084 | INVALID | **disputed** | basis and history disagree; the defect concerns the instance (C-04) |
| CON-0266 | INVALID | confirmed | refuted in the book (an evidence prerequisite, not a root act) |

**Tags, TODO rows and change-log rows:**
- §0.2 L49 and L51, §1.17 L18, §5.1 L25 and §5.2 L39 match the register.
- T0-15, T0-16 and T1-51 carry correct R3 notes.
- 01.99 L58: "14 stay" is correct, but the row misses §1.17 L23 (C-05).
- 05.99 L30 is correct.
- **Not in the scope list but stale:** THEORY-MAP L93.

## 4. Coverage against the inventories (main items; the rest covered)

| Item | Status | Home |
|---|---|---|
| C118 S0428 1–8, 10, 12–13 | covered | §8.112 C3, §8.112.3–.4 |
| C118 S0428 9 (no state change by the candidate, L34), 11 (recorder barred, L5); open question "Governance cannot staff from its own subagents" | missing, minor; justifiable as estate governance if said | §8.112.4 |
| C118 S0429 1–4, 6–11, 14–15; (a), (d), (g), (h) | covered | §8.112 C1, C2, §8.112.3 |
| C118 S0429 5, 12, 13 | justifiably excluded (reported) | §8.112.4 |
| C118 S0429 (b) RobustnessProfile/Claim, (c) two EvidenceEvaluation field sets, (e) "scale" duplicate, (f) a policy rule as a universal invariant | missing source defects (not relied on); (e) relates to C-08 | §8.112.4 |
| C119 S0430 1–12, 14–16; homonyms; independence premise | covered | §8.113 C1–C2, §8.113.3 |
| C119 S0430 13 "preserve the explanatory gap"; the L3151 mapping mismatch | missing, minor | — |
| C119 S0431 1–11, CLOSED/ACTIVE, HANDED_OFF | covered | §8.113 C3, §8.113.3 |
| C119 S0432 1–3, 5–8; hidden premise; L10/L21 tension; damaged lines | covered | §8.113 C4, lineage |
| C119 S0432 4 (where the extent becomes live, Waves 2–3), "zero risk" | missing, minor | — |
| C120 S0433 1–4, 6–15; three ladders; label inconsistency | covered | §8.114 C1, §8.114.3 |
| C120 S0433 6 (permitted / required / implemented / observed) | **missing** | C-13 (d) |
| C120 S0435 1–12 | covered (11 reported) | §8.114 C2, §8.114.3–.4 |
| C120 S0436 1–3, 5–9, 11–15; bridge merger; convergence reversal | covered | §8.114 C1, C3, §8.114.3 |
| C120 S0436 4; 10 | **missing** | C-13 (b), (c) |
| C121 S0437 1–8, 10–15 | covered | §8.115 C1, §8.115.3 |
| C121 S0437 9 (bounded context / ADR open questions); "status undefined" | missing, minor | — |
| C121 S0438 1–15 | covered, or reported (§8.115.4) | §8.115 C2, §8.115.3 |
| C121 S0438 "retrieved facts alone are not reasoning" (L549–581); the correspondence/fallibilism tension | missing, minor | — |
| C121 S0439 1–14 | covered (RV-O2 and determinism-by-sample not stated: minor) | §8.115 C3, §8.115.3–.4 |
| C122 items 1–7, 9, 11–20; defects a, c–h | covered | §8.116 C1–C3, §8.116.3–.4 |
| C122 item 8 (three of four invariants; pairing) | **missing** | C-13 (a) |
| C122 item 5's failure semantics; 9 "hard to fake"; 10 three-stage validation; defects b, i; the unused third source family | missing, minor or reported | §8.116.3–.4 |

A reference to a claim that does not exist: none found. mechanical_checks reports 0 unresolved references.

## 5. Concepts cited in §8.112–§8.116 (as in the copy's register)
- **CON-0005, PROVISIONAL** (the evidence-status dimension): correct use.
- **CON-0120, VALIDATED** (an absence claim needs its search scope): correct use.
- **CON-0125, PROVISIONAL** (independence has several factors): correct use.
- **CON-0127, VALIDATED** (independence on the record is one-sided): correct use.
- **CON-0128, PROVISIONAL** (a copied source adds nothing): correct use.
- **CON-0151, PROVISIONAL** (recusal and the eligible pool): correct use.
- **CON-0175, PROVISIONAL** (supersession is recognized only when recorded): correct use.
- **CON-0191, CON-0193, PROVISIONAL; CON-0209, VALIDATED**: cited in the §8.113 header list only; correct.
- **CON-0243, PROVISIONAL**: its meaning includes "an interval between the final check and the act stays irreducible without serialisation", so §8.116 C2's use is correct.
- **CON-0245, VALIDATED** (an unserialised read-modify-write): correct use.

## 6. R2 (`--scope 08.112-08.116`): 172 tier-D candidates, tier A 0; every one judged, no finding
- **Source-damage artefacts, quoted and disclosed:** iswherethe, stateabout (S0432 L32, L50, verified damaged). No finding.
- **Book terms with homes:** warrant (the open warrant display fork, §8.106 C2), meaning-identity (§8.109 C1, contrasted with I11), factor-independence (§8.98 C1, CON-0125), issuance (I4), grantor (§9.13.2), undecidedness (§8.93 L93), completion, appointment, predecessor, adjudication and extent (estate terms with homonyms stated in the lineage paragraphs), eligible, authorised, adopt, transaction, coherence, correspondence, interpretive, reasoner. All are used in their stated senses.
- **Source or estate vocabulary, quoted or reported:** coding-agent, candidate-declaration, child-session, scope-compliance, session-completion, injected-refusal, fixture, rerun, reopening, outbox, idempotent, handler, ingestion, ingesting, optimistic, envelope, concomitance, invariable, discrepancy, suspected, exposition, apparatu(s), poly-ocularity, emergence, complex-system, multi-author, multi-len(s), cross-len(s), cross-level, cross-artifact, kernel-list, book-extraction, architecture-review, software-architecture, modal, metaphysic(s), mind, bird, feeding, days, hundred, bridging, limitation, rationale, license, checklist, template, executive, deepest, bottom, volume, stripped, weighting, planning, highest-value, incoherence, axiom, reliability, branch, tags, frozen, plumbing, labelling, reproduction, rendered. Glossed or self-evident in context.
- **Ordinary English and morphology:** architecture-review is listed above; the rest are poor, redid, understate, barring, damaged, modified, openly, divergent, transcribing, inferring, vouch, behave, extracting, sketche(s), simple, invite, complex, assess, expect, recommending, larger, revise, extract, connection, deviation, argue, device, diverge, main, philosophy, restating, unchecked, wider, promoted, answering, described, ready, conclude, speak, correspond, making, verifying, toward, lose, differently, better, small, warn, minute, edited, explanation, recommend, relie(s), accepting, conversation, directly, drafted, previou(s), appoint, quotation, topic, though, repeat, matche(s), longer, material, reached, replie(s), refute, closing, called, maps, restate, beyond, listed, said, above, exactly, once, plain, place, leave, changed, still, agree. No meaning risk.

## 7. Section coverage
- **Read in full:** §8.112, §8.113, §8.114, §8.115, §8.116; index L127–131; change log L158–169 and L177; §8.90 L64–101; the five inventories C118–C122.
- **Read in part:** register (the 18 rows and the cited rows), §9.18 L118–123, and the Ch. 0/1/4/5/6/9 lines named in sections 3 and 8.
- **Not covered:** the re-grade rows' original sources other than S0032 (S0017, S0018, S0019, S0023, S0031, S0034 were not re-read; the verdicts rest on the register basis and the homing text); C97's review records (not on my list).

## 8. Notes outside my scope (one line each)
- The copy's register has no `role` column, although W8 says one is filled on next review (WORKING-INSTRUCTIONS W8). I noticed no difference between the index and the decision record; I could not check the record.
- `corpus_quote_check.py` reports 0/0 on all five sections; it does not recognise their quotation format.

## 9. Files opened, commands and searches run
**Opened (Read tool):**
- COMMISSION-C.md, REVIEWER-NOTE.md, SCOPE.md (consolidation folder);
- 03-methodology/REVIEWER-INSTRUCTIONS.md; 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md;
- review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md;
- in the copy (BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/): 08.00-index.md (L1–12, L120–139); 08.112 … 08.116 (whole); 08.99-change-log.md (L155–177); 08.90-… (L64–101);
- review/C118-S0428-S0429, C119-S0430-S0432, C120-S0433-S0436, C121-S0437-S0439, C122-S0440 /STEP1-INVENTORY.md (whole);
- scratch: regrade.txt (mine).

**Read by Bash (sed, awk or python line prints; copy paths under BOOK-UNDER-REVIEW):**
- 08.90 L77; 08.77 L76 (via the index filename); 08.86 (grep for C4 and CON-0243/0245); 09.00-index (grep for the 09.18 filename); 09.18 L118–123;
- CONCEPT-REGISTER.tsv (header, the 18 rows, the 12 cited rows, CON-0243/0245);
- 00.02 L45–52 and L74; 01.17 L18 and L23; 05.01 L25; 05.02 L39; 05.04 L189; 06.02 L34; 09.10 L131; 01.14 L162 and L519;
- chapter_00/TODO.md L39–43; chapter_01/TODO.md L38–39, L80, L84–85; 01.99 L58; 05.99 L30; 04.00-index L3; THEORY-MAP.md L88 and L93;
- the index files of Ch. 0, 1 and 5 (grep for filenames);
- BOOK-OUTLINE.md at copy/06-theory/: attempted, not found.

**Corpus (allowed list only, targeted lines):**
- S0428, S0429, S0430, S0431, S0432, S0433, S0435, S0436, S0437, S0438, S0439, S0440, S0381, S0375, S0427, S0397, S0032;
- CORPUS-ALLOWED.tsv (head; grep and awk for these IDs).

**Tools:**
- register_home_check.py --root copy (R1);
- undefined_terms.py --root copy (a `--help` call that ran whole-book with `--root`), then --no-corpus --scope 08.112-08.116 (R2);
- grep "scope" in undefined_terms.py; head of inbound_citations.py and of the copy's book_search.py;
- mechanical_checks.py --root copy --files (the five sections); corpus_quote_check.py (the five sections);
- inbound_citations.py --root copy (13 targets, R3);
- copy book_search.py for the CON-0012/24/28/54 tags and mentions (a `--help` call first, which searched the copy for the literal string);
- `wc -lc` on the five sections, 08.99 and 08.90; `test -f` path checks; scratch scripts q.py, q1.txt, q2.txt and src.txt (quotation locator).

**Access deviation (disclosed):** one Bash command contained a wildcard (`"$D/08.90-"*`) on a copy folder. The permission system refused it and **it did not run**; I then found the filename from the index. No `00-access/`, sealed, hold-out or quarantine file, no git history and no recursive search. RULEBOOK-v1.4.md and C97's records were not opened. Nothing in the repository was edited; outputs went only to …/scratchpad/consol-c/. No text went to any outside service.
