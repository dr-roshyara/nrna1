CONSOLIDATION S0403–S0427: REPORT B

Scope: Ch. 1 §1.13–§1.17, `01.99-change-log.md` and `TODO.md` of the frozen copy. These are read in full, and the concepts homed there are judged. R1, R2 (with `--scope 01.13-01.17`), R3 and the quotation check were run on the copy.

Path abbreviations used below:
- COPY = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0403-S0427/BOOK-UNDER-REVIEW`
- CH1 = COPY`/06-theory/manuscript/chapter_01`

## Summary
1. **Source fidelity is good.** I checked 68 cited corpus lines across 13 allowed sources and all 26 quotations the quote tool found (0 not found). I found no misquotation and no misattribution.
2. **The main defects are stale or inexact pointers to the later settled results of Ch. 9.**
   - §1.14 says only defects 2, 3 and 5 stay open; §9.13.5 also leaves part of defect 4 open.
   - §1.14 repeats "not yet a function for any setting" without §9.13.5's restriction.
   - §1.13 L81 points to "§9.8 result 6" where the result meant is result 3.
3. **Concepts.**
   - CON-0054 mixes two claims: the gap itself, and the refuted reading of genesis as the analogue of a root act. It should be split (high).
   - CON-0012's status INVALID rests on "not supported" evidence, not a demonstrated defect. By the reviewer verdict rules that is PROVISIONAL (high, conditional on what the register's status scale means).
4. **The TODO file and the change log have consistency problems.**
   - TODO: one evidence row repeats a reading the book withdrew, without marking it; T1-31 is shown with two statuses; alternatives C3, C11 and C13 are cited but do not exist in the book.
   - Change log: dates out of order and malformed rows.
   - The §1.13 and §1.14 headers name `01.99` as the place of revision history, but under rule RK-1 that history lives elsewhere.
5. **SEQ order of Ch. 1 does not hold strictly.**
   - §1.13–§1.17 use Ch. 2 definitions (E1–E8, S-3, κ, RM-3, "effective", hardness) before Ch. 2 introduces them. Each use carries a pointer.
   - The numbering of reserved decisions 1–6 is used from §1.14.1 L120 on, but the numbered list first appears at §1.14.6.
6. **Role tags (W8).** No Ch. 1 claim carries a role tag. Whether rotated chapters must be re-tagged cannot be settled from the index (see N-17).
7. **Ch. 1 summary.** None exists. Whether one is due under K3 cannot be read from the index, which names no date for Ch. 0–1. The Professor should state it.
8. **Nothing critical was found.** The decided C1 and the parameters fixed within Θ_f are applied correctly in §1.13–§1.17.

Process independence: this is process independence only (a fresh AI session under the same operator, repository and model family), not independence as people.

## Findings
| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|
| B-01 | §1.14 L208, L510 | "Defects 2, 3 and 5 stay open" understates what is open: §9.13.5 also leaves defect 4 partly open ("At-the-time and recording time open"). It also leaves ω restricted, not repaired, under defect 5. | normal | 09.13 L265, L266, L327 | Replace with "defects 2 (propagation), 3 (reasons for F), 5 (σ), and defect 4's at-the-time view and recording time stay open; 1 repaired by restriction, 6 decided, 7 by a domain condition (§9.13.5)". | Section-level only. 01.99 L54 (B-04): history, keep. | Both lines name defect 4's open parts. |
| B-02 | §1.14 L200, L210, L221 | "§9.7 finds the model not yet a function for any setting" and the status box's "tracked, not yet repaired" are stale. §9.13.5 L270 restricts result 2: CE* is a function on D for Θ_f; result 2 stands only for values outside Θ_f and for records outside D. | normal | 09.13 L270 | Add: "(restricted at §9.13.5: the repaired CE* is a function on D for Θ_f; this model as written stays unrepaired)". | 1.14.1-7: 01.99 L51, L53, L54 and THEORY-MAP L317 are history, keep. | The restriction is stated at L200, L210 and L221. |
| B-03 | §1.13 L81 | "(H4, H5; §9.8 result 6)" is a wrong pointer. In §9.8.6, H4 and H5 are result 3; result 6 is "History ≠ Reconstruction Guess". Of the two readings (stale pointer or missing content), the evidence shows a stale pointer: the content exists at result 3. | normal | 09.08 L100, L103 | "(H4, H5; §9.8 result 3; S0129's principle is result 6)" | 1.13.2-3: 01.99 L50, L52 are history, keep. | The pointer is corrected. |
| B-04 | CON-0054; §1.14.7 L519; register row | One ID carries two meanings. The register's meaning is "a route from idea to the first decision, which the architecture lacks" (the gap). §1.14.7 hosts `[CON-0054 · invalid]` on "genesis as the analogue of a root act", which the book refutes (Root-acts bullet, Int). | high | Register CON-0054; CH1/01.14 L163, L519; S0024 L36, L159–163; S0025 L115, L120–122 (verified) | Split. (a) The gap, PROVISIONAL (n=1 experiment plus its restatement, one line of support). (b) The analogue reading, INVALID. | CON-0054 cited at: 1.14 L519; TODO L39, L84, L85; 05.02 L39; 09.10 L131; register L55; BOOK-OUTLINE L118. Re-tag each to (a) or (b). | Two IDs, each with one meaning. |
| B-05 | CON-0012; §1.17.1 L18, L23 | INVALID is recorded on the grounds "no governing record; a CANDIDATE document; an unsampled generalization". That is unsupported, not disproved. S0023 is one observed instance (verified: L5; 11 packages, L9). By REVIEWER-INSTRUCTIONS this is PROVISIONAL. If the register's INVALID means the CV-1 rubric's "a check fails" (CV-1 is not on my list), the basis should say "not verifiable" instead. | high (conditional) | S0017 L5, L92; S0023 L5, L9, L196 | Status INVALID → PROVISIONAL, or keep INVALID with "not disproved" stated in the basis. | 1.17 L18, L23; TODO L80 (T1-51); 05.01 L25 ("stays invalid"); 05.04 L189; register L13, L49, L68, L81; THEORY-MAP L93; BOOK-OUTLINE L112; 01.99 L40, L55 (history, keep). Update with the status. | The Principal or Professor decides the scale; the text matches the decision. |
| B-06 | TODO L84–L87; §1.14 L3, L509; TODO T1-13, T1-18, T1-26 | "Alternatives C1–C8": C3 is never defined in §1.14, and the TODO cites C11 ("[BOOK] C11 (late ratification)") and C13 as if they were in the book. A search of the copy finds no C3, C11 or C13 alternative ("nothing found by this search"). Whether the pointer is stale or the content is missing cannot be decided: the alternatives come from a review or brief document that is not on my list. | normal | book_search: "alternative C1[1-3]" and "late ratification" return nothing; only the §1.14 L530 note on "C12" | Mark C3, C11 and C13 as "defined in [document], not in the book", or define them in §1.14. | No inbound lines found beyond TODO L36, L40, L48. | Each C-label resolves. |
| B-07 | TODO L73 (T1-46, evidence) | The row still reads "S0015 first recommended … i.e. only recorded acts count; S0014 reopened it". §1.13.99 L142 calls this a misreading, and TODO L75 corrects it, but L73 carries no superseded mark. | normal | CH1/01.13 L126–128, L142; S0015 L58, L104 | Mark L73 "withdrawn (RC-33a), see L75". | T1-46 is cited at 01.13 L113, L137 and 01.99 L35. All are fine; keep. | L73 is marked. |
| B-08 | TODO L54 vs L77 | T1-31 has status "Open" (L54) and "Resolved (Int)" (L77). | normal | as cited | Set L54's status to "Resolved (Int), see L77". | 01.02 L56, L66, L95; 01.99 L28, L40. Reviewer A's scope; check only. | One status. |
| B-09 | §1.13 L3 and References (L145–158) | The section cites S0097 (L46) and S0128 (L81), but neither is in its own References table, and S0089, S0097 and S0128 are missing from the sources line. The index says §1.13 carries its own table. | normal | CH1/01.13 L46, L81; 01.00 L26 | Add the rows and names. | None. | The table is complete. |
| B-10 | §1.13 L3; §1.14 L3; 01.99 L28–L46, L55 | The headers say "this section's revision history is in `01.99`". But under RK-1 (01.99 L46) changes after S0026 are recorded in BASELINE-REVISIONS, and 01.99 has no rows for, for example, §1.13 L46 ("Unenforced", S0097 L41) or §1.14.3-3's §8.6.2/DB-2 sentence. Rows L34–L44 are out of date order (10-19 rows before 10-18 rows). Rows L28–L46 have 2 cells in a 3-column table; L55 has 4. | normal | 01.99 L37–L41 vs L34–L36 | Headers: "in `01.99-change-log.md` and `BASELINE-REVISIONS.md`". Reorder or annotate the dates; fix the cells. | None. | The pointer is true and the table is well-formed. |
| B-11 | §1.17.5 L129 | "It differs from E3 (not looked at)" is stated outright, while §2.8.8 L282 keeps open whether E8 is E3 with the scope narrowed by an access policy. | normal | 02.08 L282 | Add: "unless it is E3 with an access-narrowed scope (§2.8.8, open)". | 02.08 L260, L266 (consistent; keep). | The sections agree. |
| B-12 | §1.15 L55 | "Retrieval failure produces unexplained reversals" is a causal claim drawn from one observed reversal. It is labelled as Src (V3 L64–77) and Evidence; the cause is an interpretation. | normal | text only (V3 is not on the allowed list) | Label it Int, n = 1: "consistent with retrieval failure". | 01.08 L31 (the §1.8 lead). Reviewer A's scope; check. | Label added. |
| B-13 | §1.13.3-1 (c), L95 | "The structure is a directed acyclic graph" has no premise for acyclicity: nothing stated forbids a grant from deriving from its own descendant. | normal | text | Add the premise "a parent is issued before its child (in the kernel: D's citations of earlier entries only, §9.13.2)". | 1.13.3-1 is cited at 08.107 L37, L70. Check whether they rely on acyclicity. | Premise stated. |
| B-14 | §1.14.1 L129, L143 | "Missing evidence is never reported as missing authority, unless … C1" and "unless alternative C1 … is chosen" carry no note that C1 is decided within the kernel. L139 and L254 do carry it. | normal | 09.13 L327; 10.05 L174 | Add "(decided within the kernel 2026-10-20: F, 'not recognized'; §9.13, §10.5 PL-6)". | None. | Note added. |
| B-15 | §1.14 L11–L61, L65ff, L120, L170–180, L509 | SEQ order within §1.14: "reserved decisions 1 and 2" are used at L120 before any numbered list. The parameter table's ρ row omits "reserved decision 2", which §1.16 L49 assigns to it. Reserved decisions 3 and 5 appear only in 1.14.5. | normal | text | Add one list of reserved decisions 1–6 at first use, or in the parameter table. | None. | List added. |
| B-16 | §1.13–§1.17, as a whole | SEQ order of Ch. 1 versus Ch. 2: Ch. 2 concepts are used before Ch. 2 introduces them — E1–E8 (§1.13 L36; §1.16.8; §1.17.3–5), S-3, grant scope, κ, SC-2, RM-3, "effective", hardness. Each use carries a pointer, so a reader can resolve it, but the reading order is broken. | normal | 02.08 L251–262 | Add a prerequisite note to the 01.00 preamble ("§1.13–§1.17 presuppose Ch. 2 §2.8, §2.9, §2.11"), or restate the definitions where they are first used. | None. | Note added. |
| B-17 | §1.13.1-2 head and index L14; §1.14 index L37 | 1.13.1-2 carries no evidence label in its head or index row. The 1.14.1-12 index row lacks the "(Ded)" its head carries. | normal | text | Label 1.13.1-2 "(Int: two concepts; Src for each side)"; add "(Ded)" to L37. | 1.13.1-2: 05.07 L44, L93; register L146, L176; 01.99 L49, L50 (keep). 1.14.1-12: 09.10 L31; 09.12 L11; 09.20 L134; 10.05 L34, L170, L334; Ch. 10 TODO L20 (keep). | Labels present. |
| B-18 | Register: CON-0015, CON-0023, CON-0033, CON-0054 | The homes cite "(RC-39)", "(RC-38)", "(RC-44)", "(RC-59)", labels that integration removed from §1.14 (01.99 L51). CON-0054's home "Ch. 1 root acts" names no section. | normal | grep: no RC-label in 01.14 | Use claim numbers: 1.14.5-14; 1.14.4-12; 1.14.4-10; 1.14.1 Root-acts bullet. | Register rows only. | Homes resolve. |
| B-19 | Register: CON-0012 home | "No Ch. 5 home yet; M13" conflicts with Ch. 5's preamble ("This chapter develops Ch. 1 §1.17.1 (decision-readiness)") and with 05.01 L25, which cites the ID. | normal | 05.00 L1–3; 05.01 L25 | Add 05.01 as a second home, or say why §5.1 is not a home. | As in B-05. | Consistent. |
| B-20 | TODO rows with "follow … in reading" or "search the sequence" (for example T1-15, T1-39, T1-45, T1-46, T1-47) | The latest dated entries in these rows are of 2026-10-19 (S0100 triage), while reading has reached S0427. Whether they are still open cannot be verified from the book: a book search finds no later D-2 disposition, and a miss is not absence. | normal | TODO L37, L62, L70–72 | Date-check each row against Ch. 8 or record "not re-checked since S0104". | None. | Each row carries a dated check. |
| B-21 | §1.13 L130 (R2) | PMR-10 is used without a definition. §2.10 L26 also uses it only as "a failed manual adoption". | normal | R2 tier A | Gloss once: "PMR-10, [what it checks] (S0023 L103)". | 02.10 L26 (keep). | Gloss added. |

## Concepts homed in §1.13–§1.17 (proposed role, W8)
| ID | Verdict | Role | Evidence |
|---|---|---|---|
| CON-0012 decision-readiness | PROVISIONAL (status change proposed, B-05) | record of the estate | S0017 L5, L92; S0023 one instance |
| CON-0013 engineer decision | VALIDATED, kept (defined by how it is resolved) | record of the estate | S0017 L20, L36 |
| CON-0014 governance decision | VALIDATED, kept. "77" is the source's own count (L37 R-1..R-77), not checked against the log | record of the estate (its mapping to §1.6 is notation) | S0017 L37, L39–40 |
| CON-0015 freeze (as a decision type) | INVALID, kept (two senses) | record of the estate | S0017 L55; S0016 L43, L54; S0020 L24; S0019 L102 |
| CON-0023 qualification | INVALID, kept (three senses); split into qualified IDs as the register history says | supporting device / notation | S0018 L17 |
| CON-0033 projection | INVALID as stated (DP-2, CAP-002 DEFERRED), kept. Restated form proposed as a new provisional concept: "regenerated from its sources, accepted by no act" (1.14.4-9) | supporting device / notation (removal test: no use in §9.13 or §10.5; only §9.16 L334, quoting a source) | S0020 L89, L100; S0011 L49–62 |
| CON-0054 genesis | Split (B-04): the gap PROVISIONAL; the analogue reading INVALID | the gap: application (a property of one estate's MVK and Reference Architecture); the analogue reading: no role (a refuted reading) | as in B-04 |

## R2 (in scope: 2 candidates in tier A, 175 in tier D; every one judged)
| Word(s) | Judgement |
|---|---|
| PMR-10 | Undefined: finding B-21. |
| ALLOC-4 | Defined where it is used (§1.17.4 L95). |
| minted, minting, unminted, unregistered, delegation, delegate, child, parent, linkable, linkage, pinning, headline, granularity, chain-vs-act, elevate, filter, assembly, assembled, suspension, approver, cancellation | Defined or explained in context. "cancellation" is the business-language word for the model's revocation, mapped by example in the cases (L133–L138, L248). Acceptable, no correction. |
| monotonicity, topological, staging, tuple, solver, lint, regress, paradox, trustworthiness, physical, logical, emit | Standard technical terms with standard meanings; no book definition needed. |
| indice, fetche, relie, satisfie, aggregate-boundarie, five-item | Artefacts of the tool's stemming or of compounds; not candidates. |
| The remaining tier-D words: elaborated, fetch, pays, pulling, rising, backing, spell, coordinating, displaying, emergency, leak, over-formalization, practise, predicted, sketched, solo, apparent, distinguished, mechanizing, travel, oppose, discard, logging, released, touch, unverifiable, deliver, settling, recommending, tactical, self-check, authoring, expired, lapse, lean, less, natural, permitting, unevidenced, want, answerable, entitled, rejection, detail, growth, successor, expiry, gets, receive, worse, able, task, granted, notation, referenced, conceptual, issued, relevance, covering, precede, omit, refer, warning, told, moment, amended, foundation, hierarchy, judgment, adjudication, permit, revoked, attempt, satisfy, validate, nobody, past, ones, unit, unauthorized, directly, adopting, chosen, weak, whatever, people, someone, attack, procedure, lies, presuppose, immutable, organisation, replaced, reached, checking, anything, axiom, protect, machine, fourth, perform, contradict, know, otherwise, drift, derive, appear, together, route, placed, cost, plus, define, something, approval, govern, share, treat, take, unless, adopt, listed, beside, ending, quoted, above, once, exactly, plain, place, leave, rest, because, keep | Plain English in its ordinary sense. Where a word carries theory ("axiom", "permit", "ending", "unauthorized", "adopt", "unevidenced"), it is defined in §1.6, §1.14.5-2, §1.14.1, §1.17.3 or the TODO distinctions. No correction. |

R2 was not run on `01.99` or `TODO.md` (the scope covers 01.13–01.17).

## Coverage of sections
| Section | Read in full? |
|---|---|
| CH1/01.13 (158 lines), 01.14 (554), 01.15 (58), 01.16 (182), 01.17 (136), 01.99 (55), TODO (87) | Yes, all. |
| Window inventory | Not applicable (none exists for Ch. 0–1). |

Not checked:
- Claims cited to the knowledge-transfer files (V3, AB, IM, IA, AMS, CF, PC, DE, RS, SI, GKC). That folder is on the never-open list.
- The Ind claims about `.claude/runtime`, `.gitignore`, `session-resolve.php` and `design-check.sh`. Not on my list.
- BASELINE-REVISIONS and the review folders. Forbidden.

## Out of scope (one line each)
- §9.8 L81 and result 5 repeat S0129's "did not [survive]" without the correction §1.13 L81 records (B R1-6: the record was untracked, not shown lost).
- The copy's CONCEPT-REGISTER.tsv has no `role` column, although W8 was approved on 2026-11-11.
- W8: whether rotated chapters are re-tagged ROLE-CLASSIFICATION-PROPOSAL §5(b), recommended) cannot be settled from the index row "as in the proposal". If they are, §1.13–§1.17 are untagged.
- First-person "my"/"My" remains in §1.16 L129, §1.17 L57 and L115, which the §1.14 integration made impersonal.

## Access note
- I ran `ls` on COPY and on COPY/06-theory (two directory listings of the copy). The commission forbids listing book folders, so this is a minor deviation (A6): copy files only, nothing relied on. After that I named every file.
- The harness saved one R3 output under `~/.claude/projects/…/tool-results/` automatically; I did not read that file.
- I reached nothing in REVIEWER-NOTE item 5: no working files, no git history, no 00-access, no `02-FILES.jsonl` (the tools may read it).

## Files opened
- Commission folder: COMMISSION-B.md, REVIEWER-NOTE.md, SCOPE.md.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`.
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- In the copy:
  - CH1: 01.00-index.md, 01.13, 01.14, 01.15, 01.16, 01.17, 01.99-change-log.md, TODO.md.
  - Ch. 9: 09.13 (L1–60, L256–345); 09.08 (L96–106, plus grep); 09.12 (grep); 09.15 (grep); 09.16 (grep); 09.05 (grep); 09.10 (L94, L274); 09.11 (L59); 09.20 (L135).
  - Ch. 10: 10.05 (L168–180, grep).
  - Ch. 2: 02.08 (L245–289); 02.10 (L26).
  - Ch. 8: 08.06 (L20–40, grep).
  - Ch. 5: 05.00 (L1–6); 05.01 (L20–27, grep).
  - Ch. 1: 01.06, 01.12, 01.02, 01.03 (grep only).
  - CONCEPT-REGISTER.tsv; tmp/tools/book_search.py (source head).
- Lane tools (source heads only): tmp/tools/undefined_terms.py, inbound_citations.py, corpus_quote_check.py.
- `CORPUS-ALLOWED.tsv`.
- Corpus files (named lines only): S0005, S0011, S0012, S0014, S0015, S0016, S0017 (also L19–22, L36–40), S0018, S0019, S0020, S0021, S0023 (plus grep for packages), S0024, S0025, S0089, S0090, S0095, S0096, S0097, S0100, S0128, S0129.

## Commands run
All tool outputs went to the scratch folder `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-b`.
- `ls` on COPY and COPY/06-theory (the deviation above).
- `wc` on the seven in-scope files.
- `python3 -I COPY/tmp/tools/book_search.py`, five runs. Patterns: section heads of 9.13, 9.7, 9.15, 9.16, 9.12, 10.5, 9.8, 2.8.8, 9.5; "8.6.2"; "alternative C1[1-3]"; "C11 (late ratification)"; C3; "late ratification"; may-read; OQ-25; INV-A3; P-E; D-2; "reserved decision 4"; ι; CON-0033, CON-0012, CON-0054; decision-readiness; "^## 9.8"; H1′; "fork F18"; F26; T1-46; T1-31; withheld; "§9.8 result 6"; "result 6"; "retrieval failure"; "C1–C8"; PMR-10.
- `register_home_check.py --root COPY`: 241 rows, 0 flags.
- `undefined_terms.py --root COPY --no-corpus --scope 01.13-01.17`.
- `corpus_quote_check.py` on CH1/01.13–01.17: 26 found, 0 not found.
- `inbound_citations.py --root COPY`, two runs: (1) 1.14.1-7, 1.14.1-1, 1.13.2-3, 1.13.3-1, 1.13.1-2, 1.14.1-12, CON-0012, CON-0054, CON-0015, CON-0023, CON-0033, 1.13.3-4; (2) T1-46, T1-31, §1.17.5, §1.15, §1.13.3, 1.13.98.
- Two scratch scripts, lines.py and lines2.py, printing the named source lines.
- Python summaries of the R3 output and of register rows.
- `grep`/`awk` on named files only: reserved decisions, RC-labels, CON tags, first person, PL-6, L4, I11, R3/K4-p, H1′ and the §9.8 results, the 01.99 cell counts and the S0097/"Unenforced"/8.6.2/DB-2/T10-21/S0128 mentions, §1.6's A1 readings, the S0023 packages, and 02.10's PMR-10 context.

No file in the repository was changed.
