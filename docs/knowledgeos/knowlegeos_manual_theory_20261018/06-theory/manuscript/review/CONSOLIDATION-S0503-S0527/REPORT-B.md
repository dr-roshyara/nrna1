CONSOLIDATION S0503–S0527: REPORT B

**Starting-context disclosure (D-T1).**
- **Instruction files injected:**
  - the global user CLAUDE.md (model IDs, SDK, caching notes);
  - the project CLAUDE.md (PublicDigit overview);
  - `.claude/CLAUDE.md` (engineering process, EKP, DDD rules, session rules).
  - I used none of them. My limits came from my agent prompt and the commission.
- **Repository state shown:** the git status snapshot (branch `election-flow-updated`; modified and untracked files, including the lane's `tmp/corpus-reading/START-TIMES.tsv`) and five recent commit subjects. Not used. I made no inference from them.
- **Other injected text:** the agent system prompt (the reviewer role and its fixed limits), which I used as binding; MCP server notes (Claude Data, Docs, Meetings, easel), not used; the commit-attribution reminder, not used.

**Access deviation (A6, minor, disclosed).** I ran `python3 -I tmp/tools/undefined_terms.py --help` without `--root`. The tool has no help option, so this started a whole-book run on the **working book** (default root). I killed it (`pkill`) before it finished. I never read its output. No result here rests on it. Every later run of the tool used `--root <copy>`. I opened no sealed, hold-out, quarantine or `00-access/` file and used no git history.

## 1. Summary (≤15 lines)
1. The core mathematics of §9.13–§9.17 survives attack:
   - §9.13: CE* R1 (totality and uniqueness), R2 (forcedness) and R3's lemma (KK = WF), each proof table checked step by step;
   - §9.14: R1 (the Helly-number criterion), R2, R4, the interval proof and the threshold-with-forbidden-value formula, recomputed on the stated examples;
   - §9.15: R3 and R4 (one direction);
   - §9.17: R1, R2 (within one designation), R3 (a), and R4's claims C1–C5.
2. No critical finding.
3. One high finding: §9.16 R7's example "I12 … listed and not read" contradicts §9.13's inputs table (I12 is read by the marks, and R7 (ii) counts the marks as a reference definition).
4. Thirteen normal findings, mostly stale text against later settled results. Among them:
   - the adopted evidence kinds (§9.18) are not carried into §9.15 (the L1a cell; the open question at L280);
   - the tie cause of U (v8) is missing from §9.13.7, from §9.13 R3's acyclicity remark and from the register meaning of CON-0191;
   - the label "L5 (root designation)" survives in §9.17 L112, though §9.15 renamed L5 "root entries" (C-F5);
   - a wrong source line (S0078 "35/35" is at L248, not L250);
   - an ambiguous "L11" (a source line of S0090, read as legitimacy assumption L11);
   - a dropped premise in §9.14 L170.
5. **Concepts:**
   - CON-0191: VALIDATED within scope (the core R1–R3 only).
   - CON-0261: VALIDATED within one designation.
   - CON-0192 and CON-0265: VALIDATED again, a second independent verdict.
   - CON-0193, CON-0194 and CON-0264: stay PROVISIONAL.
   - CON-0262 and CON-0263: stay INVALID, because their faults are demonstrated defects.
6. **Mechanical checks:**
   - quotation check: 53 of 53 found;
   - R1: 0 flags;
   - mechanical checks: 12 unresolved references, all the sources' own section numbers, not book sections;
   - R2: 248 candidates judged, 1 finding-relevant ("pairwise-bounded", F9).
7. Sample source checks against the allowed corpus: S1539, S0090, S0300 (nine lines), S0991, S0969, S1761 and S0078. One line error (F2).
8. **Coverage:**
   - every claim-level pointer I checked to Ch. 8 and Ch. 10 resolves in substance;
   - the TODO rows owned (T9-07, -08, -11, -18, -21, -25) are still open;
   - T9-09 and T9-10 are resolved, consistent with §9.17 (c) and (c′);
   - for T9-25, my sections support the scoping option (R5's "no value" concerns CE*'s values; §9.14's regions read exception content).

**Process independence:** independence of process only. I saw no other reviewer's report and none of the files commission B excludes. I am the same kind of model the Professor's lane uses.

## 2. Findings

| ID | Section | Finding | Severity | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|
| B-01 | §9.16 R7 (ii), L373 | "I2's recording time, I12 and I14 are listed and not read" is false for I12. §9.13's inputs table: "I12 loss entries, as tombstones … read by the marks only" (§9.13 L109; L339). R7 (ii) itself counts "the marks" as an existing reference definition. Under R7, I12 therefore passes (ii). Contradiction between sections. | high | §9.13 L109, L339; §9.16 L373 | Drop I12 from the example, or state that I12 is read (by the marks) and so passes (ii). Check whether "What it gives" (L375–378) needs a row for I12. | none outside L373 (search "I12 and I14") | example corrected; R7's outcome for I12 stated |
| B-02 | §9.15 R7, L1a cell (L148) | "Under D a recorded denial is not an admitted kind, so appending one puts the record outside D, and Q1 refuses". This is unscoped since the evidence kinds were adopted (T9-19, 2026-10-31; §9.18 L107, L130, L221 (c2), L231 item 5: a W-clause breach leaves standing in D_S). If a denial can be recorded as an evidence entry, standing stays in D_S and Q1 answers. L197 qualifies "D" as D_S, but the cell's consequence was not re-checked. Whether an evidence entry's object (`about`: an item) can name an act's occurrence is not stated. | normal | §9.15 L148, L197; §9.18 L107, L130, L221, L231 | Scope the cell: "a denial in a kind not admitted to D_S puts the record outside D_S …". State whether an occurrence denial can be an evidence entry, and if so its effect: none on standing (c2). | register CON-0193 meaning, v4 part "a recorded denial puts the record outside D" (a dated history segment; keep it, or add "(before T9-19)") | cell scoped, with a pointer to §9.18 |
| B-03 | §9.15.10, L280 | The open question "Does evidence … need its own completeness rule?" is answered at §9.18.5 (v) (L172–175) and §9.18.1 item 3 (L38). The question is stale. | normal | §9.18 L38, L172–175 | Annotate L280 in place with "(answered, conditionally, §9.18.5 (v))", keeping the line, because §10.2 cites it by line. | §10.2 L206, L219 cite "§9.15 L280" as open premise (v) / G6: keep for now; flag for Ch. 10's rotation whether G6 should cite §9.18.5 (v) | L280 annotated |
| B-04 | §9.13.7, L284; register CON-0191 meaning | "Every U carries a refusal reason: [self-cancelling, mutual annulment, another negative cycle, or an undefined covers pair]" omits reason (iv), the tied pair at the same act time (§9.13.3 (iv), L162; R2 (d), L194, v8). The register's meaning has the same omission ("U: covers undefined or a negative cycle"; "every U rests on a cycle … or an undefined covers pair"). | normal | §9.13 L162, L194, L284; register row CON-0191 | Add "or a tie: two acts at the same act time whose order is read" in both places. | §10.5 L186 and PL-6 cite R2 and §9.13.3, not §9.13.7 (unaffected); BOOK-OUTLINE L180 states no list (unaffected) | text and register current |
| B-05 | §9.13 R3, L232 | The remark on the acyclic-programs benchmark (EXT-069) says a D program "is acyclic in their sense iff it has none" of these cycles: self-cancelling, mutual annulment, u ← not u. It omits the tie atoms o ← not o (v8; §9.13 L26, L218), annulment rings and cycles through endings (L199). Read literally, the "iff" is false: a record whose tied order is read has a cycle, so KK is not two-valued. | normal | §9.13 L26, L199, L218, L232 | Replace the list by "any cycle through a negative edge (incl. o ← not o and u ← not u)". | none | remark corrected |
| B-06 | §9.17 R2, L112 | "L11 … beside L5 (root designation)". §9.15 L156 renamed L5 "root entries" (C-F5) precisely so that "root designation" names the end of L11's regress (§9.17 L88, L112 itself). The old label reintroduces the homonym the rename removed. | normal | §9.15 L156, L157 ("beside L5 (root entries)") | "beside L5 (root entries)" | the register CON-0193 history segment "L5 root designation" is dated (keep) | label aligned |
| B-07 | §9.15 R4 unsigned row, L105 | "L11 states it for one verifier" means S0090 L11, the source line ("This verifier, self-declared and NOT attestable (`INV-ATTR-2`/`G-2`)"). In this section "L11" is also legitimacy assumption L11 (L157). The Ch. 9 index warns about exactly this homonym. | normal | S0090 L11 (read); §9.15 L157 | "S0090 L11 states it for one verifier" | none (search) | prefix added |
| B-08 | §9.15 R6 L127, §9.15.8 L213 | "The same file's census gives '35/35' for STARTs (L250)". In S0078, "START 35/35 human" is at L248 (and L63, L205). L250 is the HANDOFF note. "6 of 37" and "37 of 37" are correctly at L258. | normal | S0078 L63, L205, L248, L250, L258 (read) | L250 → L248 (or L63, as §9.06 L51 cites) | §9.06 L51 cites L63 correctly: keep | lines corrected |
| B-09 | §9.14 R5 (d), L170 | "some partial orders (up-sets of three pairwise-bounded incomparable elements, check 7)" drops the premise "with no common bound" (L137). Without that premise the three up-sets meet. L137 points to "premise as at L170", which lacks it. | normal | §9.14 L137, L170 | Add "with no common upper bound" at L170. | §9.14 L137 (consistent once fixed) | premise restored |
| B-10 | §9.16 R5, L349 | "Φ and the currency rule read only kind, citations, required fields **and position**". Since v8, positions are read only by D's citation rule (§9.13 L26, L105). The conclusion holds a fortiori; the premise is stale. | normal | §9.13 L26, L105 | "…required fields; positions only through D's citation rule" | none | wording current |
| B-11 | §9.13.5 row 4, L265 | "F26 (b) is outside D" sits in the same row as "race decided: (b) at ties" and conflicts on its face with L26 and L270 ("F26 (b) at ties is now in Θ_f"). It is consistent only if it means (b) for absent or untrusted act times (THEORY-MAP L145). | normal | §9.13 L26, L265, L270, L327; THEORY-MAP L145 | "F26 (b) beyond ties (absent or untrusted act times) is outside D"; the same at L327. | register CON-0191 follow_up "F26 (b)": keep, reading "beyond ties" | scoped |
| B-12 | §9.13 L3, §9.15 L10, §9.16 L20 (status headers) | Present-tense lines "Changed theory for C19's / C21's / C22's review" survive in settled sections. §9.13's status note says "the current model is v23", against L356 "current version v24". | normal | §9.13 L3, L356; §9.15 L10; §9.16 L20 | Date the review lines as history; at L3, "v23 at S0201–S0225; v24 since (L356)". | Ch. 9 index row 9.13 says "model v23" (reviewer A's file: out of scope) | headers dated |
| B-13 | §9.17 R4, proof of C1 (L247) | The proof shows G2's detection only "with R exact and covering". For R taken before l was accepted (l ∉ R), G2 also detects, through OLD ⊆ R failing. The case is not written, though the claim and the model (G2: 0 undetected) hold. | normal | §9.17 L237, L240, L247, L254 | Add "if l ∉ R, l ∈ OLD falsifies OLD ⊆ R". | none | proof complete |
| B-14 | register CON-0264 meaning | "outside [the list], not a member" overstates. The section says such an entry is "**classed** foreign … a conservative classification, not a decision", and a member written between t_E and the switch is classed foreign (§9.17 L147–149). | normal | §9.17 L146–149, L175 | "outside, classed foreign (a classification; it may be a member written after t_E)" | §10.2 L85, §8.24 L104 (membership by acceptance; unaffected) | meaning aligned |
| B-15 | §9.13 R2, L202 | The quoted check message "annuls g1, a link …" uses g1 as a grant's name. g1 is also the combination rule ("g1, the class 'contested'", T9-17; §9.18) that this consolidation tracks. A homonym, low in practice. | normal | §9.13 L202; Ch. 9 index row 9.18 | Rename the example grant (for example "g_a"), or note "a grant named g1". | none | renamed or noted |

**Measures (K5):** Ch. 9 is not one of windows C142–C149. Every finding above is in settled rotation text (window "none"; source: S0078 for B-08, S0090 for B-07, otherwise none). Every finding was found at this consolidation.

## 3. Concept verdicts

| ID | Verdict | Proposed status (INVALID rows) | Reason (evidence) | Role (W8) |
|---|---|---|---|---|
| CON-0191 | **VALIDATED**, within scope: R1–R3 for Φ as written (§9.13.3) on D (now D_S) and Θ_f | — | I checked the proof tables step by step: R1 steps 1–8; the R3 lemma steps 0–8 (unfounded-set argument; u and o atoms in no unfounded set; KK ≤ WF since WF is a Fitting fixed point, a cited standard fact). The earlier caveat "the extended D has no totality proof" is answered as follows. The proof is kind-independent, because §9.13.3's clause is generic over acts. Transfers, removals and designations are acts with authorization atoms. Owners, carriers, applications, removed_by, prev_use, last_use and closing citations are not read by Φ (L39, L48, L60; checks 20, 24g). Targets are negative literals. Positive dependence goes only to cited bases, which D keeps earlier. **Not covered by the verdict:** the guard, owner and marks material bundled in the meaning, which is decisions and the Professor's technical choices; the meaning needs B-04's fix. Recommend splitting the row's core from its design log. | core (Q1's reference; §9.20 Th1, §10.5 PL-1/PL-6 rest on it) |
| CON-0192 | **VALIDATED** (second, independent), within scope: mandatory effects, fixed representation, indexed families | — | I checked R1's steps 1–7, R2's steps 1–5, R4's proof and the interval proof. I recomputed the general formula on ℕ (m + 1), ℤ (m + 2), dense orders (3), ℚ × {0,1} (4) and {0,1} followed by ℚ (3), and the tightness witnesses (0,0), (0,−1), (−1,0). B-09 is local and leaves R1 untouched. The placement of the book's rule classes stays Int, outside the verdict. | core (§9.15 G5 rests on R1) |
| CON-0193 | PROVISIONAL | — | R3's proof (a function of record and inputs) and R4's one-direction proof are valid. The kernel/legitimacy split is a definitional criterion (Int). P-perf is open. The L1a cell is unscoped since T9-19 (B-02). Two labels are stale (B-06, B-07). | core (K1–K7 and L1–L11 are premises of §9.17 R2, §9.18 and §10.5) |
| CON-0194 | PROVISIONAL | — | R2 under unordered ties holds by the direct argument (no position read) plus checks 18–18e. R3 is a sketch by class (L159). The identity rule's two field sets are open (B-07 note L93; T9-18). | core for R2–R4a (decided rulings rest on them); R1's dependency table is supporting (lens) |
| CON-0261 | **VALIDATED**, within one designation | — | R1's proof is valid. The derivation of the old K2 within one designation is valid. The independence table's three countermodels each satisfy the other two assumptions; I checked M2 against the v19–v20 D clauses: the kernel-set store, a chain carrier and the attestation are present, so s is in D. **Not covered:** the across-change part, a sketch by the section's own words (L95). B-06 is a label only. | core (§9.15 K2; §9.13.2 designation clauses) |
| CON-0262 | INVALID | **INVALID** (a demonstrated defect) | "iff appended while designated" classes carried-across entries as non-members: a counterexample within its own scope. "Decidable only with a closing list" is refuted by sealing and by trusted shared time (§9.17 L151–155). Refuted readings, not missing support. The core as restated in CON-0264 is consistent. | core (refuted form; superseded by CON-0264) |
| CON-0263 | INVALID | **INVALID** (a demonstrated defect) | Its loss counted foreign entries, a wrong definition. Independence is derivable from coverage (C2's argument, §9.17 L262–265), which refutes "three independent necessary conditions". The operand condition dropped "not only". Only "model v1 tautological" is a support fault; the others are demonstrated defects. | core (refuted form; superseded by CON-0265) |
| CON-0264 | PROVISIONAL | — | (a) is proved (two histories) within its scope. (b) is a stated conservative rule. (c) rests on the Professor's completion and on an attestation assumed unforgeable (L164; T9-11). The meaning overstates (B-14). | core |
| CON-0265 | **VALIDATED** (second, independent), within scope: exact list, not survivor-derived, no write between check and act | — | C1–C5 follow from the gate definitions. C1's proof omits one case, but the claim holds (B-13). Model: 384,000 worlds, reported and not re-run. | core (§9.15 K1's refutation cell cites it) |

None of the nine rows carries a role in the copy's register (role column empty). The role tags in §9.13–§9.17 headings are also absent. Under W8 as approved (the proposal's point (b), "the next rotation"), this rotation is where the roles above are added.

## 4. Coverage (pointers and TODO rows)

| Pointer or TODO row | Status | Home / evidence |
|---|---|---|
| §9.16 L231 → §8.14 C6 | resolves; consistent | §8.14 C6 heading (L61): binding not attestable; bears on §9.15 L10 |
| §9.15 K1 cell → §8.14 C5, §8.17 C5, CON-0212, CON-0237 | resolve; §8.14 C5 points to C1/L4 (absence evidence, failed reads), not to K1's detectability. The "point here" is loose; observation only | §8.14 L54–59; §8.17 L69 |
| §9.13 L49 → §8.06 C6, §8.22 C7 | resolve; consistent in substance | §8.06 L80; §8.22 L96 |
| §9.17 L40 → §8.20 C4; L41 → §8.18 C1 / CON-0239 | consistent | §8.20 L75; §8.18 L35 |
| §9.17 L166 → §8.28 C2 | consistent | §8.28 L58 |
| §9.17 L225 → §8.20 C1, C6 | resolve | §8.20 L43, L94 |
| §9.17 L221 → §8.20.3 | consistent: the §8.20.3 row records "Taken up at §9.17 R3 (e)" | §8.20 L247 |
| §9.17 L268 → §8.18.3 | consistent: "Taken up at §9.17 R4" | §8.18 L212 |
| §9.15 L104 → §8.6 C3 | consistent in substance (§8.6 C3 is independence refuted, not established; the text says "corroboration") | §8.6 L55 |
| §9.16 L93 → §10.5 PL-4 | resolves; PL-4 carries the B-07 open note | §10.5 L88, L310 |
| §9.13 L48, §9.17 L166 → §9.15 L11 | resolve (legitimacy assumption L11) | §9.15 L157 |
| §9.13 L265, L327 → F26 | resolve; scope ambiguity (B-11) | THEORY-MAP L145, L373 |
| Ch. 1, 2, 5 pointers (§1.14.1, §1.13.x, §2.3 (a)–(e), §2.8.4a, §5.6 and others) | references resolve (mechanical check, 440 resolved); claim content **not checked** (time) | — |
| T9-07 (F22 protocol) | still open; (e) restated at §9.13 L43; (d) not checkable without the model | TODO L17 |
| T9-08 (a), (d), (e), (f) | still open | §9.17.5 |
| T9-09, T9-10 | resolved; consistent with §9.17 (c), (c′) | TODO L19–20 |
| T9-11 | still open | §9.17 (c′) |
| T9-18 | still open (identity rule; B-07 note) | §9.16 L93, L319 |
| T9-21 | still open | §9.13 L52 |
| T9-25 | still open. Evidence from my sections: R5's "values unchanged" concerns Φ and current-authority (L349). L84's regions come from A′, which reads exception content that a tombstone drops. So a difference of scope supports the first resolution (scope §9.18.7 to CE*'s values). | §9.16 L84, L349 |
| §9.13 L356 → T9-17 | a pointer for the model version only (T9-17 resolved) | — |

## 5. R2 (scope 09.13–09.17; 248 candidates: tier A 1, tier D 247)

| Word(s) | Judgement |
|---|---|
| TURN8 (A) | a review-log prefix in §9.17 L326 (a record of process), not a theory term; acceptable |
| entrya, kernelguard | tool artefacts (book count 0; not in the text) |
| subfamilie, emptie, attache, misse, dutie, verifie, serie, relie, themselve, previou, copie, satisfie, reache, matche | plural-folding stems of ordinary words |
| empty-intersection, tight, tightness, realisability, realised, well-founded, grounded, carry-across, survivor-derived, closing, maximal, issuance, consume, covering, annulled, unauthorized, ending, ties, atom, citing, crowded, once-only, performative, constitutive, tamper-evident, self-authorization, headline, order-independence, composed-system, migration-plan, discrete, vacuity, soundness, suspension, adjudicating, misdirected, backdated, dangling, guarded, linear, restatement, settlement, restate, evaluated, issued | book terms, defined or glossed in place or at a cited home (§9.13.2–3, §9.13 R2/R3, §9.14.2, §9.15.2, §9.17.2, §1.14.1, §9.11 R3); consistent |
| currency | book shorthand for current-authority's grant-intact clause (§9.13 L35, L129). No gloss at first use; a gloss is suggested; no finding |
| pairwise-bounded | standard order-theory compound, but used at L170 without its premise: see **B-09** |
| polyhedra, convexity, rooted, arcs, cyclic, down-set, incomparable, singleton, superset, disjoint, subfamily, intersection, finite, satisfiability, algebraic, network, scheme, local, converse, conversely, strongly, connected, edge, characterise, characterisation, elementary, standard, unique, smallest, completion, coincide, abstract, relation-based, variable-based, length, simple | standard mathematical or scholarly words in their usual sense (the last two from a paper's abstract) |
| flagging, misreport, mistyped, rich, spread, submission, walking, classifiable, alarm, alteration, duress, ensure, band, staying, walk, depended, formalised, telling, forking, tying, accounted, availability, behalf, mistaken, broke, indirect, plainly, signing, unsafe, flagged, obtained, considered, irreversible, forbidding, disprove, comparing, showed, losing, separating, contribution, logs, received, worded, containing, implicit, initial, recognise, sample, took, dropping, handling, included, weakened, whenever, truthful, logged, timing, failing, omission, omitted, really, intact, followed, omit, smaller, useful, honest, although, arrive, void, existed, implement, saying, restored, refusing, yield, addressed, ones, covered, choose, holding, weaker, relied, goes, recommend, missed, capacity, correctly, happened, logical, reconciled, select, instead, lies, message, confirmed, organisation, presuppose, checking, claimed, strongest, figure, even, original, repaired, restricted, dropped, replaced, branch, specification, like, though, provide, repeat, allow, occurred, settle, passed, fourth, collapse, otherwise, assistant, together, cost, placed, merged, puts, refutation, something, treat, take, define, unless, beyond, built, until, exactly, place, plain, once, leave, come, changed, rest, because, still, agree | ordinary English in its ordinary sense; no definition needed |

## 6. Coverage of sections

| Section | Read in full? |
|---|---|
| `09.13-the-evaluator.md` (L1–373) | yes |
| `09.14-when-pairs-suffice.md` (L1–288) | yes |
| `09.15-the-trust-boundary.md` (L1–317) | yes |
| `09.16-reassessment.md` (L1–495) | yes |
| `09.17-the-designated-record-and-its-anchors.md` (L1–336) | yes |
| Source claims | sampled (the sources named in §1), not every citation. The quotation tool covered every quotation (53/53 found; it checks presence, not meaning or line) |
| Model claims (ce_model, helly_check, anchor_model counts) | reported, not re-run |

**Limits:**
- The Ch. 1 and Ch. 2 claims my sections cite were not read.
- The 37-file accounting in §9.15.8 was not re-derived.
- Proofs marked "Ded sketch" (§9.16 R3; §9.14 L262) were judged as sketches.

**Out-of-scope observations (one line each):**
- 09.00 index row 9.17 lists R1–R4 but not R5.
- 09.00 index row 9.13 still says "model v23" and "for C19's review".
- BOOK-OUTLINE L180 says "v4 settled at turn 5" for CE*.
- §10.2 L206 and L219 treat §9.15 L280 as open (see B-03).

## 7. Files opened, commands and searches run
**Files opened (read):**
- `.../CONSOLIDATION-S0503-S0527/COMMISSION-B.md`, `REVIEWER-NOTE.md`, `SCOPE.md`;
- `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`;
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`;
- in the copy:
  - `chapter_09/09.00-index.md` (whole);
  - `09.13-…`, `09.14-…`, `09.15-…`, `09.16-…`, `09.17-…` (whole);
  - `chapter_09/TODO.md` (header and rows L1–10, L17–18, L21, L28, L31, L35, and a row grep);
  - `06-theory/CONCEPT-REGISTER.tsv` (header and rows CON-0191–0194, 0261–0265, via a Python csv reader);
- in the copy, by grep or line reads only:
  - `chapter_09/09.18-evidence-in-the-record.md`;
  - `chapter_09/09.06-…` L51;
  - `chapter_08/08.00-index.md` (file names);
  - the headings of `08.06-…`, `08.14-…`, `08.17-…`, `08.18-…`, `08.20-…`, `08.22-…`, `08.27-…`, `08.28-…`;
  - `08.14` L54–60;
  - `08.20` L243–262;
  - `08.18` L209–229;
  - `chapter_01/01.00-index.md`, `chapter_02/02.00-index.md`, `chapter_05/05.00-index.md`, `chapter_10/10.00-index.md` (file names);
  - `chapter_10/10.02-bounded-contexts.md` L206, L219;
  - `chapter_10/10.05-published-language.md` (PL-4 grep);
  - `THEORY-MAP.md` (F26 grep);
  - `BOOK-OUTLINE.md` L180;
  - `tmp/tools/book_search.py` (header);
- the lane tools' source headers: `tmp/tools/undefined_terms.py` L1–30, `tmp/tools/inbound_citations.py` L1–25, `tmp/tools/corpus_quote_check.py` (usage line);
- the allowed list `CORPUS-ALLOWED.tsv` (rows for 22 IDs);
- corpus sources (allowed, disk "match"):
  - S1539 L5–9, L105–120, L200–206;
  - S0090 L5–16;
  - S0300 L454, L513, L578, L609, L1008, L1041, L1204, L1286, L1315;
  - S0991 L1141–1146, L2056–2064;
  - S1761 L140–151;
  - S0969 L1245–1260;
  - S0078 L248–260 and a grep.

**Not opened:** none of the item-5 files (working chapters, map, register or summaries, `02-FILES.jsonl`, `00-access/`). The one exception is the indirect tool run on the working book disclosed above, whose output I did not read.

**Commands:**
- `ls`/`cat` of the consolidation folder (commission, note, scope);
- `cat` of the two methodology files and the role proposal;
- `wc -lc` of the five sections;
- `book_search.py --help` on the copy (no-op);
- `mechanical_checks.py --root <copy> --files <5 sections>`;
- `register_home_check.py --root <copy>`;
- `undefined_terms.py --root <copy> --no-corpus --scope <paths>` (crashed: the scope needs section numbers);
- the mistaken `undefined_terms.py --help` (killed by `pkill`);
- `undefined_terms.py --root <copy> --no-corpus --scope 09.13-09.17`;
- `corpus_quote_check.py <5 sections>`;
- `inbound_citations.py --root <copy>` for "§9.15 R4", "§9.15 R6", "§9.15 L5", "§9.15 R7", "§9.15.10", "§9.16 R7", "§9.13.7", "§9.13 R3", "§9.14 R3", "§9.14 R5", "§9.16 R5", "§9.17 R2", "§9.17 R4", "§9.13.5", CON-0191, CON-0264;
- `book_search.py` (copy) for: "L5 \(root designation\)|L5 root designation", "35/35", "recorded denial", "I12 and I14|I12, I14", "completeness rule", "pairwise-bounded", "classed foreign|not a member", "required fields and position";
- greps by explicit path for: "W's|L151|g1" in the 5 sections; "entrya|kernelguard" in 09.13 L48; T9 rows in TODO.md; headings in the eight Ch. 8 files; "completeness rule|denial|L1a|D_S" in 09.18; "F26" in THEORY-MAP; "PL-4" in 10.05; "35/35|of 37" in S0078;
- `grep` of the allowed list for 22 IDs;
- `sed -n` line reads as listed under files.

**Scratch outputs** (in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-b/`): `mech.txt`, `r1.txt`, `r2.txt`, `quotes.txt`, `r3.txt`, `r3b.txt`. No repository file was changed.
