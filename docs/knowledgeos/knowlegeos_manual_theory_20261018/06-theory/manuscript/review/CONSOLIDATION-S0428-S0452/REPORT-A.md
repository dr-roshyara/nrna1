CONSOLIDATION S0428–S0452: REPORT A

## 0. Starting-context disclosure (D-T1 / K10)
| Item given to me | Used? |
|---|---|
| Agent system prompt: the independent-reviewer role in the KnowledgeOS manual-theory lane (binding order: commission → REVIEWER-INSTRUCTIONS → REVIEWER-NOTE; read-only; list every file and command) | Yes. It set how I worked. |
| User-global `~/.claude/CLAUDE.md` (Claude model IDs, SDK, caching, agent loops) | No |
| Project `CLAUDE.md` (the voting-platform overview, DB testing rules) and `.claude/CLAUDE.md` (EP-01/EP-03, DDD discipline, session logs, end-of-commission checklist, the methodology freeze) | No. I followed none of its write obligations (session log, CONTEXT, commits), because this role is read-only. |
| Git status snapshot (branch `election-flow-updated`; modified and untracked files, including `…/tmp/corpus-reading/START-TIMES.tsv`) and five recent commit subjects (consolidation S0428–S0452 frozen copy, reviewer note, D-T3 record, access records) | No. They were seen but not used for any inference. None of them named a `00-access/` file. |
| Commit-attribution reminder; environment block (paths, scratchpad, model) | Only the scratchpad path was used. |
| Dispatch message (reviewer A; the folder; no globs; the scratch dir) and the coordinator's message to resume after a usage limit | Yes, as the task. |

## 1. Summary (at most 15 lines)
1. Ch. 2's mathematics holds on re-check:
   - the §2.3 (d) counterexamples (pairwise; global vs point-by-point minimality);
   - §2.6's set-wise over-approximation;
   - the §2.8.4 overlap and containment rules under supervaluation;
   - §2.3's Helly summary, against §9.14 R1–R3 in the copy.
2. All S-ID quotations checked resolve (tool: every quote found; spot reads agree in meaning).
3. Main result: **all five INVALID rows homed in Ch. 2 fail the verdict-status rule.** Each recorded fault is a fault of support, not a demonstrated defect. I propose PROVISIONAL for CON-0034, 0040, 0055, 0061 and 0062.
4. CON-0055's basis ("governing vocabulary not seen") is stale. The book has since read S0043, the vocabulary's carrier (§3.9 C4 cites S0043 L44–50). The register meaning also omits the counts that §2.10 L44 says the concept claims.
5. There is one broken pointer, "§2.13(c)" in §2.4 L26 (should be §2.3 (c)).
6. Two TODO rows are stale or incomplete:
   - T2-05 does not point to §8.8 C1, which treats its S0078 category set;
   - T2-11's next action is overtaken by S0043.
7. SEQ order: there are four forward uses of premises, all marked with pointers. Under a strict reading, the §2.5 ground 2 ← §2.8.4a dependence and the CON-0063 derivation ← §2.11 dependence break the order.
8. Nothing in Ch. 2 contradicts settled Ch. 9 results (A1-recognized §9.12.4; CE* §9.13; Helly §9.14). No Ch. 10 use of Ch. 2 claims was found by search.
9. VALIDATED CON-0056 and CON-0063: second verdicts VALIDATED, within their scopes.
10. Limit: RM, RS, SC, SD, EV, GA, CF, AB, IM, IA, PC, DE, SI, V3, AMS and GKC all live in `docs/knowledge_tranfer/`, which SCOPE §2.4 forbids. About 60% of Ch. 2's anchors are therefore not checkable by me.

Process independence: process independence only. I did not write this work, I saw no other reviewer's report, and I share model lineage with the Professor.

## 2. Findings
| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|
| A-01 | §2.4 L48, register CON-0062 | Wrong status. Every recorded fault is a support fault: standing of ES-003 and CAP-001 open; a scope by actor *possible*; region limited. None refutes "two closed sets, differing, nothing scoping them". Fidelity holds: S0025 L72, L143. | high | S0025 L72 ("Nothing scopes them … picked one"), L143; §2.4 L49–53 says "may be", "is open" | Status PROVISIONAL. Basis: "standing and actor-scope unresolved (T2-12); no defect shown" | §2.4 L48; TODO L35 (T2-12 title), L41–42; register L63 | Tag, T2-12 title and register agree on PROVISIONAL |
| A-02 | §2.5 L19, CON-0040 | Wrong status. The faults are over-generality (one constitution) and an Int reading with a rival reading. Neither is a refutation. The meaning column states "(on the conflict region only)" as if it were settled. | high | S0034 L67–70 (Round39-MC row and the "void to the extent of the conflict" row); §2.5 L24–27 | PROVISIONAL. Meaning scoped to "for Round39-MC and the artifacts beneath it"; "region" marked Int | §2.5 L19; TODO L31; register L41; THEORY-MAP L59 | Same |
| A-03 | §2.9 L84, CON-0034 | Wrong status. The faults are "catalog quoted only by example" and "RO-1 undecided" (support). "binding ≠ operating" (S0020 L100) does not bear on the concept, which claims no operation. | high | S0021 L32–33, L44, L106, L166; S0020 L100; S0022 L42, L187 | PROVISIONAL | §2.9 L84; TODO L30; register L35; Ch. 3 §3.6 L15, §3.7 L19; CON-0065 meaning (register L66), which reviewer B should note | Same |
| A-04 | §2.10 L32, L44, CON-0055 | (a) Wrong status: "not verifiable" is a support fault. Whether the blocking DB gate is among the "10 hooks" is unshown, and S0043 L50 counts the ten by name pattern (`*-reminder`/`*-guard`). (b) Stale basis: S0043 has been read (§3.9 C4). (c) §2.10 L44 says the concept claims the counts, but the register meaning carries none. | high | S0043 L27, L38, L48–50, L110 ("[2nd-hand]" outside article); S0024 L72–78, L86 | PROVISIONAL. Basis: "vocabulary carried by S0043 (enacted-unnamed; its outside origin unread); counts by mechanism". Make the meaning and §2.10 L44 agree on whether counts belong to the concept | §2.10 L32, L44; TODO L34 (T2-11), L40; register L56 | The meaning, L44 and the basis agree |
| A-05 | §2.11 L31, CON-0061 | Wrong status. Its basis is "not verifiable: no deferral record read", that is, no support found. That is PROVISIONAL by rule. | high | S0025 L144–146 ("Addition F … deferral coming due … trigger has now fired") | PROVISIONAL | §2.11 L31; TODO L32; register L62 | Same |
| A-06 | §2.4 L26 | Dangling pointer "§2.13(c)". Content is not missing: §2.3 (c) L59 holds the region-valued result. | normal | mechanical_checks unresolved; R3 section-only, one line | "§2.3 (c)" | §2.4 L26 only | Pointer resolves |
| A-07 | TODO T2-11 | Next action "read the 'Boundaries ≠ Triggers' source when it comes" is overtaken. S0043 is read (§3.9 C4 L104ff; §2.10 L44; T2-05). | normal | as A-04 | Next action: "obtain counts by effect"; criterion unchanged | TODO L34 | Row updated |
| A-08 | TODO T2-05 | Does not cite §8.8 C1. That section treats S0078 OQ-12's four classes ("refusal, overwrite, non-consultation, writer obligation") and calls itself "the category set of Ch. 2 T2-05". §8.8 L20 says "not yet in a section", while its own C1 now is that section. | normal | §8.8 L20, L37, L43, L91, L99 | Add "partly addressed: §8.8 C1 (one mechanism; one origin)"; status stays Under Research | TODO L28; §8.8 L20 (out of scope; one line) | Row cites §8.8 |
| A-09 | Register CON-0063 vs §2.8.3 L56 | The basis gives the two senses of "deferred" as "undecided; adopted with postponed effect". The section gives them as "not adopted, or adopted with its effect postponed". The two senses differ: undecided ⊂ not adopted. | normal | register L64; §2.8.3 L56 | Align the basis to the section's wording | register L64 | Wording aligned |
| A-10 | SEQ order, Ch. 2 | Premises used before they are introduced, each with a pointer: §2.3 (b) uses RM-4 (exception, §2.11); §2.3 (e) uses E6 (§2.8.8); §2.5 ground 2 rests on §2.8.4a's selector/obligation criterion; §2.8.3 RC-67a (CON-0063) derives from §2.11's effectiveness condition. None is circular: §2.11 and §2.8.4a do not use §2.5 or §2.8.3. | normal | §2.3 L39, L77; §2.5 L11; §2.8.3 L56 | Either state in 02.00-index that Ch. 2 is read with forward premises, or move the RM-4 definition and the selector criterion ahead of §2.3 and §2.5 | none needed (pointers) | Order stated or repaired |
| A-11 | W8 role tags, Ch. 2 | No Ch. 2 claim or concept tag carries a role. The proposal §5(b) recommended re-tagging "at the next rotation of each chapter". Whether that open point was approved is not stated in the W8 index row. | normal | ROLE-CLASSIFICATION-PROPOSAL §5(b); WORKING-INSTRUCTIONS W8 | Roles proposed in §3 below. The Professor confirms whether rotation tagging is owed | — | Decided or applied |
| A-12 | Index vs decision record | Not checked. The record itself is not on my list. | — | — | — | — | — |

Reasons for the unresolved references (mechanical_checks, 5 listed):
- §2.13 (02.04 L26): finding A-06.
- §2.8.5 at 02.08 L247 and 02.99 L7, L8, L9: historical; the subsection was renumbered to §2.8.8, and 02.99 L9 records "there is no §2.8.5". These are reasons, not findings.

Duplicates: 0.

## 3. Concept verdicts
| ID | Verdict | Proposed status (INVALID rows) | Reason (evidence) | Role (W8) |
|---|---|---|---|---|
| CON-0056 maturity ≠ enforcement | VALIDATED (second, independent) | — | A non-implication needs one mature non-enforcing case. S0024's matrix (L45–58) has three L2 rows with "Enforcing ⛔", and L84–88 says the same. Scope: one generated self-assessment, levels L0–L4 undefined (SEQ-0002). | application (a judgement on one estate's 11 responsibilities) |
| CON-0063 deferred rule cannot bind at t | VALIDATED (second) | — | It follows from §2.11's necessary condition (adopted ∧ t ∈ validity) in both senses of "deferred". Fidelity: S0025 L74 ("ES-005.4 is DEFERRED, therefore SILENT"). Caveats: forward derivation (A-10); basis wording (A-09). | supporting / example (an instance of §2.11's condition) |
| CON-0082 E9 invalid evidence | PROVISIONAL (keep) | — | The source distinction exists (S0721 L449–456, "NO_EVIDENCE ≠ INVALID_EVIDENCE"). Whether it is a kind of nothing waits on the test that §5.4 C4 has not fixed. | supporting / notation now; core if §5.4 C4 admits it into the E-list's licensing rule |
| CON-0083 E10 unknown dimension | PROVISIONAL (keep) | — | S0721 L294ff ("Unknown dimension versus unknown value"). Which dimension set is meant (content vs scope) is open (§5.4 C4). | supporting / notation now; core on the same condition |
| CON-0034 DP-n as capability anchor | core restated: holds as a fidelity statement | **PROVISIONAL** | Faults are support only (A-03); no refutation found. | application (the estate's Capability Catalog) |
| CON-0040 void-overriding (I-10) | core restated holds for Round39-MC | **PROVISIONAL** | Over-generality and a rival reading are support faults (A-02). | application (one constitution); its region mapping is supporting/example of §2.5's enacted precedence |
| CON-0055 control kinds | core holds as kinds; counts by mechanism | **PROVISIONAL** | A-04 | record of the estate |
| CON-0061 trigger-bound deferral | core holds as a definition plus one claimed instance | **PROVISIONAL** | The basis records no support found (A-05). A second instance is reported (Ch. 1 RC-19); I did not check it. | record of the estate (the general notion is notation) |
| CON-0062 closed-vocabulary collision | core holds (fidelity) | **PROVISIONAL** | A-01. A refutation would need the reserved-verdict scope (Ch. 1 §1.9) to be shown to scope CAP-001 §5. I did not establish that. | application (two vocabularies of one estate, judged a candidate conflict) |

## 4. Coverage: pointers to later chapters, and TODO rows
| Pointer or row | Status | Home / note |
|---|---|---|
| §2.3 L68, L70; §2.6 L13 → §9.14 (R1, R5 (b), v4; CON-0192) | Valid | §9.14.3 R1 (a)–(d), R3 tables. The h = 2 and h > 2 lists agree. |
| §2.11 L27 → §9.13 CE* | Valid | §9.13 title and §9.13.3 |
| §2.8.6 L128 → Ch. 3 §3.2 meta-model test | Valid | 03.02 L11 (reciprocal) |
| §2.9 L76, §2.10 L42, L44 → §3.9 C4 | Valid | 03.09 L104ff (CON-0092; trigger ≠ block) |
| §2.9 L82 → §3.6 | Valid | 03.06 L15, L26 |
| §2.8.8 L261–262 → §5.4 C4 | Valid | 05.04 L81–96, L190–191 |
| T2-01 decision conflict | Open | nothing found by search (a miss, not absence) |
| T2-02 NOT_APPLICABLE | Under Research, still open | §2.9 L61–65 |
| T2-03 ruled absence | Open | §2.8.8 L284 |
| T2-04 | Under Research. "Not yet reviewed" may be stale (Ch. 3 was reviewed at S0278–S0302); reviewer B to confirm | 03.01 L40–50 ("'Enforced' has three senses", wording differs from the row) |
| T2-05 | Under Research; partly addressed elsewhere | §8.8 C1 (A-08) |
| T2-06 | Resolved (correct) | §2.9 L76 |
| T2-07 | Open (RO-1) | 03.06 L26, L119 |
| T2-08 | Open, narrowed | 03.06 L119 |
| T2-09 | Open | — |
| T2-10 | Open in part (correct) | — |
| T2-11 | Next action stale | A-07 |
| T2-12 | Open | A-01 |
| T2-13 | Open | none found in Ch. 9 or 10 ("T2-13" in §9.13 L38 is a C19 review ID, a homonym) |
| T2-14 | Open (bundle) | — |
| SEQ-0001, 0003–0006 | Resolved (correct) | — |
| SEQ-0002 | Open | levels undefined in S0024 too (L49–58 uses L0–L2 without definition) |

Chapter summary: no Ch. 2 summary exists in the copy. The K3 row states no due point for Ch. 2, so I cannot say whether one is due.

## 5. R2 (`--scope 02`): 130 candidates, all tier D; tier A in scope: 0
| Words | Judgement |
|---|---|
| design-policy | defined at §2.9 L76 (DP-n, S0008 L38) |
| determinacy, licensing, safety, loophole, profile, partitioning, pairwise, keys, annotation, author-assigned, disjointness, approver, rank | defined in context: §2.8.4 L75; §2.8.8 L282; §2.3 (e); §2.8.6 L171, L173; §2.6; §2.3 (d); §2.6 L9; §2.5 L13; §2.5 heading; §2.4 L23; §2.11 L11; §2.5 |
| deontic, satisfiability, quantifier, alternation, polynomial-time, hierarchy, exponential, negation, computable, finite, axiom, intersection | standard logic and complexity terms. The complexity terms carry an Ext citation (EXT-037). "axiom" = A1, Ch. 1 §1.6 |
| specificity | a resolution ground quoted from RM (§2.5 L3), undefined. Acceptable as source wording; not a defect |
| mature | plain sense at §2.9 L14 ("as enforcement matures"); the separate "maturity levels" gap is SEQ-0002 |
| The other 110 (compose, million, thumb, severe, clearest, coarser, inline, organised, apparent, confused, obeyed, cheap, distinguishable, authorise, exploratory, earn, fired, isolated, formalization, plausibly, comparing, implied, addresse, distinguishe, numeric, expired, chose, logs, hypothetical, widen, hide, wider, important, land, proved, whenever, described, arise, issued, short, useful, refer, coherence, fifth, foundation, fully, scale, strongly, differently, reporting, nobody, proven, edited, empirical, covered, universal, fall, recommend, meant, missed, weaker, instead, manufacture, programme, smallest, lies, gaps, people, necessity, opposite, violation, organisation, prove, adding, checking, restricted, problem, standard, machine, fourth, declare, assistant, resolve, called, route, cost, govern, comparison, share, treat, built, beside, until, above, once, plain, place, changed, rest, because, keep, agree) | ordinary English in their use; no definition owed |

Also used in scope but first used elsewhere: KT-8, PMR-10, RK-1 (information only).

## 6. Coverage of sections
All 15 files were read in full: 02.00-index, 02.00a, 02.01–02.11, 02.99, TODO.md (925 lines).

Not checked:
- anchors into the forbidden `knowledge_tranfer` sources;
- the code checks of H-08 (repository code is not on my list);
- the Ch. 1 cross-references in depth.

## 7. Out of scope (one line each)
- §8.8 L20 says "not yet in a section" for T2-05 while its own C1 treats it (reviewer of Ch. 8).
- CON-0065's meaning ("ownership is done by design policies") leans on CON-0034 (reviewer B).

## 8. Access deviation (A6, disclosed)
I ran one grep with a wildcard over a copy folder: `grep … $C/chapter_03/03.01-*.md`. This breaches the no-globs rule.
- It returned nothing.
- The file it matched (`03.01-dimensions.md`) was then found by book_search and read by name; the read is cited above.
- Nothing rests on the glob call.

Other access:
- I reached no file named in REVIEWER-NOTE item 5, and nothing in `00-access/`.
- I used no git history.

## 9. Files opened (read or searched; all inside the copy unless stated)
- Commission folder: COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Copy `06-theory/manuscript/chapter_02/`: all 15 files listed in §6.
- Copy `06-theory/CONCEPT-REGISTER.tsv`: header and the 9 rows, by grep.
- Copy, by grep or line range:
  - `chapter_09/09.14-when-pairs-suffice.md` (L1–20, L40–105);
  - `chapter_09/09.13-the-evaluator.md` (L1–12, headings, T2 grep);
  - `chapter_09/09.12-evaluator-inputs.md` (L55–66);
  - `chapter_09/09.15-the-trust-boundary.md` and `chapter_09/09.16-reassessment.md` (T2 grep);
  - `chapter_08/08.08-stored-is-not-true-and-who-may-correct.md` (T2 grep);
  - `chapter_01/01.08-what-knowledgeos-is-a-generator.md` (T2 grep);
  - `chapter_03/03.06-relationships.md` (T2 grep);
  - `chapter_03/03.09-what-executes.md` (L100–112);
  - `chapter_03/03.02-derived-attributes.md` (grep);
  - `chapter_03/03.01-dimensions.md` (L38–52; plus the glob deviation);
  - `chapter_05/05.04-gap-operator.md` (headings, L81–96).
- Copy tool source: `tmp/tools/book_search.py` (L1–40).
- Lane tool source: `tmp/tools/undefined_terms.py` (grep).
- `CORPUS-ALLOWED.tsv` (header; grep for 14 IDs).
- Corpus, all allowed, read as line ranges:
  - S0025 (L68–78, L140–150);
  - S0024 (L30–92, L198–204);
  - S0021 (L30–34, L44, L104–116, L164–168);
  - S0020 (L100);
  - S0022 (L42, L66, L187);
  - S0034 (L62–74);
  - S0043 (grep);
  - S0008 (L25, L38, L67);
  - S0007 (L35);
  - S0015 (L33);
  - S0014 (L36);
  - S0721 (L294–302, L449–456).

## 10. Commands and searches run
Here $L is the lane root and $C is the copy root. Outputs went to the scratch dir `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-a/`.
1. `wc -l` on the 15 Ch. 2 files and on CORPUS-ALLOWED.tsv; `mkdir -p` of the scratch dir.
2. `head -1` of the register, plus `grep -n -E "^CON-00(56|63|82|83|34|40|55|61|62)\t"`.
3. `head -2` of CORPUS-ALLOWED.tsv; `grep -n -E` and then `grep -n -P` for the 14 cited S-IDs.
4. `sed -n` on the corpus line ranges in §9.
5. `grep -n -i -E "boundar|trigger|advisory|deny|ask"` on S0043.
6. `python3 -I $C/tmp/tools/book_search.py` runs:
   - `--help` (which ran as a search);
   - `"T2-0[1-9]|T2-1[0-4]"`;
   - `"Helly"`; `"meta-model dimension test"`; `"CON-0092"`;
   - `"Enforced has three senses" "maturity levels|L0.L4" "T2-04|T2-05"`;
   - `"three senses" "evidence-status|operational-state"`;
   - `"A1-recognized" "SC-2" "NOT_APPLICABLE"`.
7. `sed -n '1,40p'` of book_search.py.
8. `grep -n -E "T2-[01][0-9]"` on the six named later-chapter files.
9. `grep -n -o -E` for Ch. 3–10 pointers over the 15 Ch. 2 files.
10. `sed -n` and `grep` reads of the copy sections listed in §9, including the glob deviation.
11. `python3 -I $L/tmp/tools/register_home_check.py --root $C`. Result: 242 rows; flags 0.
12. `python3 -I $L/tmp/tools/undefined_terms.py --root $C --no-corpus --help` (ran as a whole-book run); `grep` of the tool for its usage; then the same with `--scope 02`. Results were filtered with awk, cut, sort and uniq.
13. `python3 -I $L/tmp/tools/mechanical_checks.py --root $C --files <15 Ch. 2 files>`.
14. `python3 -I $L/tmp/tools/corpus_quote_check.py <13 Ch. 2 files>`. Result: all found; 0 not found.
15. `python3 -I $L/tmp/tools/inbound_citations.py --root $C` for "§2.13", "CON-0055", "CON-0034", "CON-0040", "CON-0061", "CON-0062", "T2-11" and "T2-05".
