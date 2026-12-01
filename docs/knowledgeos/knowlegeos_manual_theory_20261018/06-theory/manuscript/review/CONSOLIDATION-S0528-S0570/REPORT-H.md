CONSOLIDATION S0528–S0570: REPORT H

**Starting context (D-T1).**
- **Instruction files I was given:** the user's global CLAUDE.md (model IDs, SDK notes), the project's `nrna1/CLAUDE.md` (voting-platform overview) and `nrna1/.claude/CLAUDE.md` (EP-01/DDD/session rules). I did not use them, apart from not editing anything.
- **Repository state shown to me:** a git status snapshot (branch election-flow-updated; many modified and untracked files, among them the lane's `tmp/corpus-reading/START-TIMES.tsv`) and five recent commit subjects (docs(knowledgeos)/publicdigit/eks). I did not use them, and I ran no git command.
- **Agent system prompt:** the independent-reviewer role, its binding order and its read-only limits. I used it for procedure only.
- **Other injected text:** the MCP server notes. I did not use them.

**Process independence:** I am independent in process only: a separate sub-session with no other reviewer's report. I am not personally independent of the lane's tooling or of the Claude model family.

---

## Item 2. Index rows `08.00-index.md` L141–154 against the six terms of C3-TERMS-FOLLOWUP.tsv

**Concordance run on the copy:** 713 lines in total, of which 17 lines fall in L141–154. One of those lines (L149) holds "trivial case" twice, so 18 uses are judged. T11 (annulment) has no use in this range. There are no false positives.

| file:line | term | judgement |
|---|---|---|
| 08.00:141 | the fold | consistent (the term's home row) |
| 08.00:142 | closed-world | consistent (§8.40 C2 is cited; the transcription premise travels with the citation) |
| 08.00:143 | trivial case | consistent (F-vac; §9.13 R5) |
| 08.00:145 | trivial case | consistent |
| 08.00:146 | the fold | consistent ("agreed trivially (§8.126 C1)") |
| 08.00:146 | uncertainty | consistent (the term's home: "a homonym, agreed only in form") |
| 08.00:147 | governed identifier | consistent ("an assumption on inputs (§9.10 L93; §8.32 C6)") |
| 08.00:147 | trivial case | consistent (§8.132 C2 body L92 uses F-vac) |
| 08.00:148 | closed-world | consistent |
| 08.00:148 | trivial case | consistent ("must-nevers met by refuse-all") |
| 08.00:149 | the fold | **ambiguous**. "agreed in form as the fold (§8.126 C1)" leaves out "trivially". §8.134 L71 says "the fold, agreed trivially", and §8.126 C1's homonym note warns against reading the agreement as non-trivial |
| 08.00:149 | trivial case (1st) | consistent (L72: must-nevers met by refuse-all) |
| 08.00:149 | trivial case (2nd) | **qualified**. "(the trivial case without observers)" is a second sense: the empty structure meets an invariance criterion when no observers are fixed. It is stated in place, and it is not F-vac's refuse-all core |
| 08.00:149 | uncertainty | consistent (cites §8.131 C1) |
| 08.00:150 | closed-world | consistent |
| 08.00:150 | trivial case | **ambiguous**. "Zero's further senses, the trivial case" uses the empty-structure sense (§8.135 L98) with no qualifier here |
| 08.00:151 | uncertainty | consistent (the source's "uncertainty measures", outside D, not the book's U) |
| 08.00:154 | trivial case | **qualified**. The home here is CON-0099 (∅ is the only minimal set), not F-vac/§9.13 R5 |

**Rows against the claim headings of the sections they index**

| index row | verdict | text |
|---|---|---|
| 8.126 (L141) | **restate** | The C2 heading carries "security" (carry 4) and "contradiction structural, agreed in direction"; the row drops both. Replace with: "cost, risk, security and ethics thresholds and constraints decision policy outside D unless one is an authorization rule; contradiction structural, agreed in direction (C2)" |
| 8.127 (L142) | restate | C3 drops its qualifier. Add: "its key coarser than entry identity, **agreed in direction only**" |
| 8.128 (L143) | restates, with items left out | It leaves out "a shared record, agreed", "a separate grant for a separate scope, agreed in form" and "governance at the end, in direction". No retained qualifier is changed. The trivial case comes from the body (L109); the heading lacks it |
| 8.129 (L144) | restates | — |
| 8.130 (L145) | **restate (T06 residue)** | Replace with: "loss, objective and the one-standard-error rule outside D, selections among mechanisms (§8.120 C1; §8.123 C1); a decision margin decision policy (§8.126 C2), with no counterpart" |
| 8.131 (L146) | restate | C3 drops the carry-4 A4 item. Add: "disconnected regions as conflicting content: 'contested' for evidence, coexisting adoptions for standing". It also leaves out C2's "canonicalisation and classification with no act" |
| 8.132 (L147) | restates | The row's "none a new referent" is correct. The defect is in the section: C2 heading L78, body L89 and table L46 still say "neither a new referent" for at least four senses. Restate as "none a new referent" |
| 8.133 (L148) | restates | It leaves out "exclusion criteria as a producer's context" |
| 8.134 (L149) | restate | Replace with "agreed in form as the fold, which agrees trivially (§8.126 C1)". Add C1's "a stored state vector, divergence"; without it the row reads as more agreeing than the section |
| 8.135 (L150) | restates | The lineage split and the trivial case are also in C1's and C2's bodies |
| 8.136 (L151) | restate | "one item and scope before 'contested', **agreed in form**". "validity intervals agreed in form for standing only, a homonym and a gap for content". "four definitions of knowledge, none adopted, **one deciding standing with no act**" |
| 8.137 (L152) | restates, with an item left out | It leaves out "identity, reference integrity, history, contradiction and authority compatibility, agreed in form" |
| 8.138 (L153) | restates | The first item is ledger row L1 and the title, not a claim heading. Acceptable |
| 8.139 (L154) | restates | It leaves out "the consistency boundary, agreed in direction" |

---

## Item 3 (a). Quote control on §8.132–§8.143

**Tool result.** `corpus_quote_check.py` reports "0 found, 0 not found" for all twelve sections. No quote in them uses the anchor form `"…" [Snnnn Lx]`; they use `"…" (Lx)` or `"…" (Snnnn Lx)`. So the control checked nothing. That is the reported result. It does not show that the quotes are right.

**Counts.** The counts come from my own regex and are approximate: the first figure counts all straight-quote pairs, including the book's own terms; the second counts quotes with an (L…) anchor.

| section | anchored [S L] | quoted strings, all | of which (L…)-anchored |
|---|---|---|---|
| §8.132 | 0 | 179 | 117 |
| §8.133 | 0 | 208 | 120 |
| §8.134 | 0 | 208 | 129 |
| §8.135 | 0 | 180 | 98 |
| §8.136 | 0 | 153 | 72 |
| §8.137 | 0 | 176 | 78 |
| §8.138 | 0 | 115 | 59 |
| §8.139 | 0 | 132 | 74 |
| §8.140 | 0 | 141 | 56 |
| §8.141 | 0 | 191 | 86 |
| §8.142 | 0 | 137 | 65 |
| §8.143 | 0 | 155 | 54 |

**Supplementary machine pass.** I wrote a scratch script that matched each (L…) quote against the cited lines of the allowed source: about 905 found and about 175 not found. I looked at the not-found ones. They come from my matcher, not from the quotes: diagram chains joined across lines with "/" or "→", LaTeX rendering, bracketed substitutions, quotes of the book's own lines, and the script picking the wrong source when a line names several. This pass is not evidence.

**Hand-checked against the sources, at least five per section.**

| section | quote (source line) | verdict |
|---|---|---|
| §8.132 | S0483 L602–604; S0479 L357–369; S0483 L423–429; S0482 L41; S0469 L451–453; S0482 L787 (the author's name replaced by "[the author]") | faithful |
| §8.132 | L87: "the kernel stores semantic roots" (S0290 L47) | **minor**: the source says "stores **the** semantic roots". The meaning is unchanged; restore "the" |
| §8.133 | S0485 L540, L459–463, L73–77; S0486 L723–725; S0488 L276–288, L1101–1107 | faithful (LaTeX rendered) |
| §8.134 | S0490 L252, L264–268; S0492 L152–154; S0495 L47 ("validate[]"); S0496 L99–103, L192–198; S0493 L170–178 | faithful |
| §8.134 | L24: "the invariant structural core of K" (S0495 L59–63) | **minor**: "the" is added inside the quote (L111 has it right). Move it outside the quote marks |
| §8.135 | S0498 L335–347; S0500 L196–200, L358–362; S0501 L231–243; S0502 L179–187 | faithful |
| §8.136 | S0503 L448–455, L533–537; S0504 L34–40, L358–360; S0506 L542–548 | faithful |
| §8.137 | S0507 L931–932, L819–820, L1267–1268, L579–588, L1847–1865 | faithful |
| §8.138 | S0508 L1313, L3176–3181, L3159–3164, L2984, L735 | faithful. L83's L1313 quote stops mid-sentence (", times, authorities, or purposes" is dropped). Acceptable as a partial quote |
| §8.139 | S0513 L328–330; S0509 L809–812, L567–571, L707–711; S0512 L214–222 | faithful |
| §8.140 | S0514 L657, L633, L115–119; S0515 L896/L914 (headings); S0517 L1 | faithful (L99's "in meaning" is in fact near-verbatim) |
| §8.141 | S0518 L676–679, L654, L377, L422, L605 | faithful |
| §8.142 | S0525 L257, L325; S0523 L897–902; S0521 L418–424, L131 | faithful. "Floor" (L53) and "the element outside every area" (L83) quote book lines, not sources |
| §8.143 | S0526 L1, L611, L613, L296, L327, L279; S0527 L10–12, L111 ("Constitutional") | faithful |

---

## Item 3 (b). Role tags in §8.132–§8.135 (W8 criteria, applied in order)

No object qualifies as core under criterion 1: each maps to a home that already exists.

| section | object | tag | right? |
|---|---|---|---|
| §8.132 C1 | report · Phase 0B multi-lens review mapping · other mappings | record · application · "supporting/viewpoint/lens" | The first two are right. The third gives **two sub-tags to one object**: split it into "the diagnostic lenses' mapping, supporting/lens; the rest, supporting/viewpoint" |
| §8.132 C2 | dhātu pipeline · Zero-first experiment · others | application · **record** · viewpoint | The experiment's tag is **not right by the tie rule**. C2 judges its pipeline to "validated knowledge" (L475–493; disposition at L93: it confers nothing under A1). Split it: "the Zero-first experiment's report, record; its pipeline's disposition, application" |
| §8.132 C3 | operator algebra · cross-book matrix · others | application · record · viewpoint | right (I found no judgement on the matrix) |
| §8.133 C1 | residual research architecture | record | **not right**. C1 judges it ("a candidate with no act"; the pipeline at L485–538 lies inside the architecture's lines L483–546). Split it as above |
| §8.133 C1 | generative model · others | application · viewpoint | right |
| §8.133 C2 | latent-state stack and experiments A–E | record | **not right**. Their pipelines are given dispositions at L90 (L683–730, L750–762). Split |
| §8.133 C2 | Z* and the dhātu-as-transition hypothesis | application | right |
| §8.133 C3 | Knowledge Vector and the other ontologies · Measurement Framework | application · **record** | The framework's tag is not right: its pipeline (L1216–1234) is given a disposition at L113. Split |
| §8.134 C1, C3 | the mappings | application · viewpoint | right |
| §8.134 C2 | the correspondence table · other mappings | record · "supporting/viewpoint/lens" | The table's tag is right. The other mappings carry **two sub-tags**: split (consciousness models, lens; the rest, viewpoint) |
| §8.135 C1–C3 | the mappings · S0497 | application, viewpoint · record | right |

The research-plan "record" tags follow the precedent of §8.128.3, so the pattern is systematic. My reading of the tie rule is that a plan whose pipeline the claim judges is not purely a record. The integrator should confirm that reading before the tags are changed.

---

## Item 4. Six notes (S0453–S0477) applied at S0503–S0527

| note | location in the copy | verdict | text |
|---|---|---|---|
| T01 | §8.94 L51; §8.129 L34 | **right** | Both read "sufficient state for Req's core (§9.20 Th1)", which matches Th1's statement at §9.20 L69 |
| T06 | §8.130 L48, L82; THEORY-MAP L304 | **right** in substance. It was applied by moving loss and the one-standard-error rule to selections among mechanisms (§8.123 C1), which avoids the widening instead of noting it | Residues: L82 repeats "The one-standard-error rule selects among mechanisms (§8.123 C1)"; delete the second occurrence. Index L145: restate as in item 2 |
| T07 | §8.124 L86 (unchanged); §8.130 L62 | **"no change" does not stand for L86.** The source calls the object a `ReliabilityAssessment(process, environment, conditions, population, time)` (S0463 L258–264) and denies that process reliability is a property of the mechanism alone (L253). That is an assessment of the producer's process, not the producer's own context. §8.130 L62 (the producer's own method as its context) is right | L86: "**Reliability relative to environment: no field.** A producer's reliability is not carried (§8.119 C2); S0463's ReliabilityAssessment over process, environment and conditions (L258–264) is an assessment of the producer, not carried (§8.119 C2), not the producer's own context or method (§8.112 C2)." |
| T10 | §8.128 L70, L107; §8.130 L116 | **restate: not carried.** All three still call a read-side filter outside D "discarding for a purpose (§8.122 C1)". The "carry 4, T10" marks at L107 and L116 are attached to a different change (g1's "supported" condition) | §8.128 L107: "Such a filter is a projection outside D; the sources' discarding for a purpose, which §8.122 C1 maps in form to a withdrawal, here records nothing." Make the same change at §8.130 L116 ("A sparse set given to a model is a projection outside D; …") and at §8.128 L70 |
| "security" | §8.126 L66, L74 | **right** in the section. The heading adds security, and L74 explains why the boolean constraints and the thresholds are both decision policy outside D, unless one is an authorization rule (S0465 L2360–2377 confirmed) | Restate the restating rows: §8.126 L34, index L141, `08.SUMMARY.md` L179 ("cost and risk thresholds" also drops ethics) and THEORY-MAP L300 to "cost, risk, security and ethics thresholds and constraints". Residual gap: L74 leaves Constitution(D)=true unplaced; the note named it, and it may be an authorization or law condition. EthicalConstraints (S0465 L1451) is not mapped in the body |
| "warrant" | THEORY-MAP L526 | **restate.** The added sentence fixes §8.37 C1's sense (the bearing relation, which an adoption would cite, T9-20) and splits off basing. It does not address the producer's-premises sense that L286, L289 and L292 place on "the open warrant fork" | Append to L526: "Rows that place a producer's premises, context, model or method behind an evidence entry on this fork (C118, C121, C124) use a neighbouring sense, the producer's context (§8.112 C2; §8.118 C1 (a)): evidence for a warrant field only where those premises are what makes the evidence bear on the conclusion." |

---

## Item 10. §9.23's title against its body

On origin, the title and all four restatements now agree with the body: origin's independence is open under (b), T9-26.

On AoT they overstate. Body L45 says M-late was "not re-checked" under (b) and is "carried to T9-26". L62 says "AoT pending T9-26's re-check of M-late under (b)". TODO T9-26 includes "also re-check M-late". Yet the body's own L14 and L59 state AoT independent with no qualifier.

| place | verdict | text |
|---|---|---|
| title L1 (and body L14, L59) | restate | "…: the guard set independent; append-or-tombstone independent by M-late, its re-check under the decided reading (b) carried to T9-26; origin's independence open under the decided reading; the step laws and P-loss derived" |
| `09.00-index.md` row 9.23 (L33) | restate | "AoT independent (M-late; re-check under (b) carried to T9-26) and the guard set independent (M-reuse)" |
| `09.SUMMARY.md` L39 | restate | the same qualifier |
| THEORY-MAP L513 | restate | the same qualifier |
| CON-0276 meaning (register L277) | restate | "AoT independent by M-late, its re-check under (b) open (T9-26); the guard set independent (M-reuse); origin's independence open under (b)". Its status, PROVISIONAL, stays |

Severity is normal. It is a support fault of the same kind as C-01, and the body already records it.

---

## R3: inbound dispositions

I ran `inbound_citations.py` on the copy for: §8.126 C2, §8.124 C3, §8.128 C1, §8.128 C3, §8.130 C2, §8.130 C3, §8.132 C2, §8.133 C1, §8.133 C2, §8.133 C3, §8.134 C1, §8.127 C3, §8.131 C3, §8.37 C1, §9.23 and CON-0276. Full lists are in my scratch directory.

**Change with the correction:**
- "security": 08.126 L34; 08.00 L141; 08.SUMMARY L179; MAP L300.
- T06: 08.00 L145; 08.130 L82.
- T07: 08.124 L86.
- T10: 08.128 L70, L107; 08.130 L116.
- "warrant": MAP L526.
- §9.23: 09.23 L1, L14, L59; 09.00 L33; 09.SUMMARY L39; MAP L513; REGISTER L277.
- §8.132 C2: 08.132 L46, L78, L89.
- §8.134 C1: 08.00 L149.
- Role splits: the role clauses of §8.132 C2 and §8.133 C1–C3, at L91 and L114 of 08.133 and L94 of 08.132.

**Unaffected:** all other listed lines (cited ones: 08.128 L120, L132; 08.131 L25; 09.22 L58, L165; TODO L36–37). These cite the claims for content the corrections do not change: decision policy outside D, evidence separation, discovery as candidates, A_T's membership. The lists run to about 600 lines; I did not open each one. Their disposition is inferred from the claim parts they cite, not shown.

---

## Other checks

- **R1:** 254 homed rows, 0 flags.
- **R2** (`--scope 08.132-08.135,09.23`): 152 tier-D candidates, no tier A, B or C. I judged each; none is a defect:
  - most are ordinary English;
  - some are source vocabulary reported as the source's words (sandhi, hymn, cosmology, primer, furniture, quantum);
  - the rest are book terms with homes: append-or-tombstone (§9.23 L8, §9.22), closed-world (§8.40 C2), minimal-realisation (§9.20.5), idempotent (glossed at §9.23 L35 by §9.10 L109), recoverability (§8.119 C3), rebutting and undercutting (§8.133 L110), time-indexed and undecidedness (glossed in §8.134).
  - Pramana-001 and STEP8 are first used elsewhere, outside my scope.
- **Mechanical checks** (10 files): 2017 references resolved, 0 unresolved, 0 duplicates.

## Summary
1. The index rows of L141–154 use the six terms consistently. There are two ambiguous uses: "the fold" at L149, which drops "trivially", and "trivial case" at L150. There are two qualified uses (L149, L154).
2. Five rows drop a heading qualifier or a carry-4 addition (8.126 security, 8.127, 8.131 A4, 8.134, 8.136). Row 8.130 keeps the mapping T06 corrected.
3. The quote control checks no quote in §8.132–§8.143, because none uses the anchor form; this is reported, not proof. Over 60 hand checks found two minor verbatim slips (§8.132 L87, §8.134 L24).
4. Role tags: research plans are tagged record although their pipelines are judged (§8.132 C2; §8.133 C1–C3). There are two cases of two sub-tags on one object.
5. Notes: T01, T06 and "security" are right in their sections, with residues in the rows that restate them. T07's "no change" does not stand. T10 was not applied. "warrant" needs one more sentence.
6. §9.23 and its restatements are right on origin but state AoT independent without the pending re-check under (b).
7. Out of scope, one line each:
   - §8.126 C1 says "sufficient state for Req's questions" where Th1 says "core".
   - §8.132 C2 has stale "neither" with four senses.
   - The heading of §8.128 C3 lacks the trivial case that its body has.
8. Not covered: an independent re-check of M-late under (b); about 600 R3 lines individually; the claim "Q3 and an undecided decision agreed" in row 8.128 against §8.128's body.

## Files opened, commands and searches
**Files opened (read or grepped by full path):**
- In the consolidation folder: COMMISSION-H.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS-FOLLOWUP.tsv.
- In `03-methodology/`: REVIEWER-INSTRUCTIONS.md, WORKING-INSTRUCTIONS-IN-FORCE.md.
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- In the copy (`BOOK-UNDER-REVIEW/`):
  - `tmp/tools/term_concordance.py` (grep for its root only);
  - `chapter_08/08.00-index.md` and 08.37, 08.40, 08.94, 08.119, 08.122, 08.123, 08.124, 08.126–08.143;
  - `chapter_09/09.00-index.md`, 09.20, 09.23, `TODO.md`;
  - `SUMMARIES/08.SUMMARY.md`, `09.SUMMARY.md`; THEORY-MAP.md; CONCEPT-REGISTER.tsv (grep).
- CORPUS-ALLOWED.tsv.
- Corpus sources, all on the allowed list, read in cited lines or grepped: S0223, S0290, S0303, S0463, S0465, S0469, S0479–S0486, S0488, S0490, S0492–S0496, S0498–S0510, S0512–S0518, S0521, S0523, S0525–S0527. S0452 and S0472 were added to the lookup list but not read. My scratch matcher read every allowed source cited by an (L…) quote in §8.132–§8.143.

**Not opened:** nothing in `00-access/`, and no working book files. No git command was run; no diff or cmp; no sealed, hold-out or quarantine file; no source outside the allowed list. A harness tool-results file was created automatically for one long output; I did not open it.

**Commands run:**
- `term_concordance.py` (copy) C3-TERMS-FOLLOWUP.tsv `--out` scratch/c3-followup.md;
- lane `corpus_quote_check.py` on the 12 section files of the copy;
- `register_home_check.py --root <copy>`;
- `undefined_terms.py --root <copy> --no-corpus --scope 08.132-08.135,09.23`;
- `mechanical_checks.py --root <copy> --files` (08.124, 08.126, 08.128, 08.130, 08.132–08.135, 09.23, 08.00-index);
- `inbound_citations.py --root <copy>` for the 16 claims listed under R3;
- scratch scripts count.py, qcheck.py, qcheck2.py and show.py (reading only the copy and allowed sources);
- greps and seds on named files: claim headings and terms in 08.126–08.139; security, ethics, reliab, discard, warrant, Th1, origin, T9-26, CON-0099, CON-0276, CON-0277, "sufficient state", "structural core", constitutional, "PROPOSED → ACTIVE", "more fundamental than", "semantic compiler".

All outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons570-H`.
