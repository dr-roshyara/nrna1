C197 W1 REVIEW REPORT

**Starting-context disclosure (D-T1).**
- **Instruction files given to me:** the user's global CLAUDE.md (SDK notes) and the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit product process). I read them and did not use them.
- **My agent role prompt:** a read-only reviewer. Used for the access limits.
- **Repository state shown:** the git status. Not used.
- **Recent commit subjects shown:** these included "831e7b4d9 C197 draft, §8.191". I saw that subject before step 1. I opened nothing from that commit before step 1.
- **Other injected text:** the commit-attribution reminder and the MCP instructions. Not used.
- **Coordinator messages:** the step-1 launch and the step-2 message. Used.
- **Re-reading my inventory:** I re-read my saved inventory first. Its sha256 matches 2cf888dc…44e0.

Independence is process independence, not personal independence.

## 1. Assessment

§8.191 reconstructs the five replies faithfully at quotation level: 211 of 229 quoted strings are verbatim, and the other 18 are book-home quotes I found in their homes, or the section's own words. Its main verdicts hold in direction.

It is **not yet reliable in its mappings**. Five settled-home qualifications are dropped or replaced:
- CE-conditional standing;
- E10's §5.4 C4 limit;
- §8.65 C2's qualification;
- §8.143 C1's "in direction";
- §8.145 C1's divergence for continued recognition.

Two source contributions are forced into homes that do not fit them: entitlement, and the owner's decision.

**Largest risk:** the verdicts on S0707 and S0708 for standing and legitimation state more than the settled homes allow ([P1]).

## 2. Findings

| ID | Sev | Found under | Class | Type | R/N | Claim | Evidence | Correction | R3 |
|---|---|---|---|---|---|---|---|---|---|
| W1-01 | high | Part B; checklist (qualifier dropped) | dropped qualifier | defect | R | C1 L32 and header; C2 L41, L45 | §8.143 C1, §8.178 C2, §8.180 C2 and §8.190 C1 all state standing "conditionally on CE's placement" and "a divergence for the class (U2)". §8.191 says "D holding standing and no knowledge" and "derived as standing" with neither | Add both qualifiers in C1 (header, L32) and C2 (L41, L45) | idx 206 |
| W1-02 | high | step 2, home check | home misapplied/source narrowed | defect | N | C1 L34, entitlement a homonym (§8.147 C2) | §8.147 C2's homonym is "Entitlement in S0562's sense (by reasons and evidence)". S0707 L457 means "a right to believe that does not require justification", which is the opposite sense. Within D, an adopted item without evidence keeps standing T (§8.65 C2 Int; §8.40 C4), so the source is partly *parallel* to standing without evidence | A third sense. Not S0562's homonym. In direction with standing without evidence, for standing only; the source of the right differs (default against act) [Int] | idx 206; map 365 |
| W1-03 | high | step 3, challenge adequacy | home misapplied/source narrowed | defect | N | C2 L43; .6 item 1 | S0708 puts the decision among *social/governance* dimensions, not state dimensions (L295–317: "State dimensions: properties of the observed object…"; "Owner decision" is the example under social). .6 refutes "a dimension of the state", which the source does not claim. The challenge (.4) grants the rival reading but narrows nothing. S0709 L278 cautions; it does not "withdraw" | A typed dimension (D^social) in form with an act's fields (actor, act time); a divergence only for a reading as a state dimension. Delete or narrow .6 item 1; replace "withdraws" | idx 206; map 365 |
| W1-04 | high | checklist (missed home, qualifier) | dropped qualifier | defect | R | C3 L55, E10 | §8.188 C3 and §8.189 C1 agree with E10 only "within §5.4 C4's limits": E10's dimensions are Ch. 2 scope dimensions, "Which set is meant must be said". S0710's D* are content dimensions. §8.188 C3, which keeps an unknown dimension apart from an unknown value, is the missed home for S0710 L434–436 and L501–515 | Cite §8.188 C3. Carry §5.4 C4 limit 1. Name the homonym "dimension" (content aspect against scope dimension) | idx 206 |
| W1-05 | high | Part B | dropped qualifier | defect | R | C4 L63 and header | §8.65 C2: the *agreement* is "a correct parse is not an evidential class"; the *qualification* is that the book computes no truth of content, and the split lacks standing. §8.191 calls the agreement "its qualification". S0711 asks "Whether the statement is true" (L441) and ends at "Truth/uncertainty" (L460), which is exactly the sense the qualification excludes | State the actual qualification | idx 206 |
| W1-06 | normal | Part B | dropped qualifier | defect | R | C2 L44, "preserves …" in form with §8.143 C1 | The home is "agreed in direction" with a U2 divergence. The body itself finds two of the five objects (relationships, content determinations) without a counterpart | Change to "in part", and carry the home's divergence | idx 206 |
| W1-07 | high | step 2, home check | home misapplied/source narrowed | defect | N | C2 L40, legitimation in form (§8.145 C1) | §8.145 C1: "persistence by continued recognition a divergence within D". S0708 L35–45 (maintenance, internalisation, distribution) and L3 ("whatever a society treats as knowledge") include unrecorded, continued recognition | In form for legitimation by a recorded act; a divergence for legitimation by continued recognition (§8.145 C1) | idx 206; map 365 |
| W1-08 | normal | step 2, restatement check (§2 step 3a item 5) | home misapplied/source narrowed | defect | R | C3 L52, the parser "a restatement" of S0293 | Inventory S0710 items 1, 6–8 differ from S0293: the parser binds one sentence to several dimensions (L122) rather than normalising identity, flags ambiguity ("insufficient", L425), and applies extraction probabilities. L52 also merges §8.56 C1's two reading-sets ("→ Knowledge Identity" (a)–(c); "views" (a)–(b)) and drops reading (c), the gate, which matches S0710's "Epistemic Qualification → … Knowledge State" | Refinement within the line; keep the reading-sets apart; add (c) | idx 206; map 365 |
| W1-09 | normal | step 2, restatement check; validity | home misapplied/source narrowed | defect | R | C3 L56; .6 item 2 | S0710 L655 names a criterion (preserving "what that assertion means") that is posited, not given. It does not claim the unit is "found by parsing". It is a candidate *answer* to S0367's question, not a restatement of it | "Criterion named, not given (as κ's Φ, §8.180 C4)". Narrow .6 item 2 | idx 206; map 365 |
| W1-10 | normal | checklist (missed home) | missed home | omission | N | C1 | Understanding as "X because of Y" (S0707 L271, L321–328), against inferential relations with no kind (§8.147 C3). "Multiple extraction regimes" (L377), against probability as one regime among several (§8.178 C2; §8.170 C2). Factivity at a time (L607), against truth at a time (§8.170 C1) | Add the three homes | — |
| W1-11 | normal | step 3, home check | home misapplied/source narrowed | defect | N | C1 L33, safety against probability (§8.151 C2) | Safety is modal (S0707 L257), not a measure. Scale-type theory does not reach it. L261 (KST's statistical treatment of error against the modal treatment) is not reconstructed | No counterpart for safety; probability outside D. Reconstruct L261 | idx 206 |
| W1-12 | normal | step 2, home check | home misapplied/source narrowed | defect | N | C4 L62, roles as "relationships between items" (§8.143 C1) | Actor, object and basis are roles within one assertion, not relations between items | Content structure untyped in D (a producer's content) | — |
| W1-13 | normal | reconstruction fidelity | other | defect | N | .2 tensions | Tension (ii) is no tension: S0707 L182–186 separates extraction from knowledge. The L305 "projections" against L9–17 tension is missing | Drop (ii); add the L305 tension | — |
| W1-14 | normal | §2 step 1a (Across) | other | defect | N | .2 Across | It holds lineage readings (uploaded documents, "the line's own words", "continue C196's conversation"). §2 step 1a puts these in the claims | Move them to C1 and the lineage notes | — |
| W1-15 | normal | lineage | overstated lineage | defect | N | .1 L9; Across | "Five replies of one adviser" asserts one replier. "Three uploaded documents" assumes S0710's and S0711's research is one document (not shown) | "One conversation, not shown independent; a presumption of shared lineage". "Two or three" documents | map 365 |
| W1-16 | normal | role tags | other | defect | N | C1, C2 headers against .5 L80 | The research diagrams are tagged *application* in the headers and *record* in .5. One object has two tags | One tag. By rule (A) the S0707 diagram is not a design candidate (L523): record or supporting | — |
| W1-17 | normal | role tags | other | defect | N | C2; .5 L77 | The S0708 layer table is tagged as an example, but it carries a claim ("cannot safely collapse these into one fact", L182) | Split the table: the claim gets a mapping (several axes kept apart, §8.38 C2) | — |
| W1-18 | normal | W10 check | other | defect | N | W10-DEPENDENCY.md | T9-14 is reached (C3) but not listed. CE's placement (F22), on which every standing statement rests, is not listed. The gate is 16 of 25 (W10, WINDOW-NOTES) against 19 of 25 (brief); not verified by me | Add both items; reconcile the gate | — |

**Counts:** R 6, N 12. Role-tag findings: 2 (W1-16, W1-17). Critical: 0.

## 3. Verdicts

- **Concepts:** no new concept (C1–C4), and I confirm this.
- **C1 (S0707): PROVISIONAL.** It holds in direction. The standing qualifiers (W1-01), the entitlement sense (W1-02) and the safety home (W1-11) need repair.
- **C2 (S0708): PROVISIONAL.** It holds for recorded acts. The legitimation divergence (W1-07), the owner's decision (W1-03) and "in form" (W1-06) need repair.
- **C3 (S0709, S0710): PROVISIONAL.** The E10 limit (W1-04), the restatement calls (W1-08) and the smallest unit (W1-09) need repair.
- **C4 (S0711): PROVISIONAL.** Expression against meaning: VALIDATED within §8.32 C6's scope. Parsing against validation: the qualification must be restored (W1-05).
- **.6 What does not hold:** item 1 is unsupported as stated (W1-03); item 2 is unsupported as stated (W1-09).

## 4. Coverage

Ranked gaps:
1. W1-07, legitimation by continued recognition.
2. W1-02, a third sense of entitlement.
3. W1-04, which dimension set is meant.
4. W1-10, the missed homes.
5. The source's open questions, carried in .2 but not in .4: S0709 L173 (the direction statement → dimension), and S0708 L460–462.

New topic or fork: **"dimension" as a homonym** (content aspect in S0708–S0710 against Ch. 2's scope dimension). It is not in the map as such. It is §5.4 C4 limit 1, now reached by three more sources.

Source defects, relied on by nothing:
- S0709 L61 writes "d5 → d6", but its prose (L54–56) runs the other way.
- S0710 L448–457: the probabilities sum to 0.95, unstated.

## 5. Next steps (in dependency order)

1. Restore the qualifiers (W1-01, W1-04, W1-05, W1-06). Done when C1–C4, index row 206 and map line 365 carry them.
2. Re-map entitlement, legitimation and the owner's decision (W1-02, W1-07, W1-03). Rewrite .6 items 1–2 (W1-09).
3. Fix the restatement calls and the reading-sets (W1-08), the reconstruction tensions and Across (W1-13, W1-14), the lineage wording (W1-15) and the roles (W1-16, W1-17).
4. Update the W10 record and the gate (W1-18).
5. Development candidate, for the Professor's judgement: whether safety (modal) is a regime result that "probability one regime among several" fails to cover (§2 step 2, trigger (iv)).

## 6. Limits

- **Not opened:** SUMMARIES/08.SUMMARY.md, which is not on the allowed list, so block-summary lines were not checked.
- **Not read in full:** I read the homes at the claim headers and the cited bodies (§8.65 C2–C5 and §8.56 C1 in full); the others I did not read in full.
- **Earlier corpus sources:** none opened.
- **Gate:** not recomputed.
- **R3 tool artifact:** for "§8.191 C3", 107 "concept" hits come from CON IDs cited in C3's header. None cites §8.191.

---

## Appendix

**A. Part B, claim by claim.** I checked index row 206 and map line 365 by hand before reading the QC flags. There are no 8.191 lines in THEMES.md.

| Claim | Body sentence | Inside or outside |
|---|---|---|
| C1 | L31 "in direction with the book…", "decision in direction with an act" | inside |
| C1 | L32 "D holding standing and no knowledge" | **outside** (CE condition; W1-01) |
| C1 | L32 "not shown independent", "not shown" | inside |
| C1 | L33 "agreed in direction", "no counterpart" | inside |
| C1 | L34 "in part", "a homonym" | inside; the homonym is misapplied (W1-02) |
| C1 | L35 "in direction" | inside |
| C2 | L40 "in form" | inside |
| C2 | L41 "only by a recorded act" | inside |
| C2 | L41 "standing, derived from the record" | **outside** (W1-01) |
| C2 | L44 "in form with 'Kernel preserves…'" | **outside** (W1-06) |
| C2 | L45 "in part" | inside |
| C2 | L45 "derived as standing" | **outside** (W1-01) |
| C3 | L50 "in part with D" | not in the header (V flag confirmed, information) |
| C3 | L52 "in form" under (a) | inside |
| C3 | L54 "for D's answers", "a divergence for content" | inside |
| C3 | L55 "in direction with E10's licence" | **outside** (§5.4 C4 limit; W1-04) |
| C3 | L56 "not well posed…" | inside |
| C4 | L61, L62 "in form… only if recorded as an act" | inside |
| C4 | L63 "agreed with its qualification" | **outside** (W1-05) |
| C4 | L64 | inside |

- **Index row 206:** outside at "D holding standing…", "in form with 'Kernel preserves…'", "in direction with E10's 'no known gap'" and "agreed with its qualification".
- **Map line 365:** none of these restated; inside.
- **QC flags:**
  - H C1 "not adopted": false alarm (a source act, not a restriction).
  - H C1 "for the textbook's modal": false alarm (carried at L33).
  - H C2 "only": false alarm (L41).
  - V C3 "in part": confirmed, information.
  - H C4 "only": false alarm (L62).
- **Hand-found drops the tool also found:** none of the five (W1-01, W1-04, W1-05, W1-06, and the index row).

**B. Completeness against my inventory** (C = covered, P = partial, M = missing).

| Source | Inventory items and marks |
|---|---|
| S0707 | C: 1–4, 7, 8, 11, 13, 15. P: 5 (L261 M), 6, 9 and 12 (homes missed, W1-10), 10. M: 14 (W1-13) |
| S0708 | C: 1–3, 5–11, 14. P: 4 (W1-17), 12 and 13 (L380, L460–462 not reconstructed) |
| S0709 | C: 1, 2, 4, 5, 8–11. P: 3, 6, 7 (not carried), 12. M: 13 (source defect) |
| S0710 | C: 1–6, 8–10. P: 7 (W1-04), 11. M: 13 [I]. Justifiably excluded: 12 (not material) |
| S0711 | C: 1–11, 13. P: 12 (L546) |

- **Unhomed contributions:** none missing. Safety is homed as "no counterpart".
- **Restatement calls checked against the inventory:** the S0293 parser (W1-08), the smallest unit (W1-09) and §8.65 C2 (holds in substance; W1-05).

**C. Challenge records (.4).**
1. C1, rival: adequate.
2. C1, lineage: adequate in part. The stronger rival is that the summariser shares the line while the book differs, so the vocabulary is shared with the line but the content is not shown to be.
3. C2: **inadequate**. The rival is granted, but the claim and .6 are left unchanged, and L295–317 is untested (W1-03).
4. C3, boundary: adequate.
5. C3, smallest unit: **inadequate**. No rival unit is tested (S0709 L235's Claim; S0711 L157's SemanticToken), and the criterion is named (W1-09).
6. C4: adequate.

There are no Ded claims, so a proof-step table does not apply.

**D. R2 dispositions** (all 91 tier-D candidates).
- **Source vocabulary inside the reconstruction or quotations, explained by its context; no definition owed (72):** chunk-embedding-vector, institutionalisation, internalisation, objectivation, sociologically, studying, tokenizing, organizationally, sociology-of-knowledge, inserted, recognitional, society, vague, forgotten, anti-luck, contributor, unreliable, unseen, time-dependent, socially, maintenance, perfectly, parsed, solve, compliant, vendor, distributed, stamped, physical, separating, surface, social, becoming, token, tradition, attitude, collapsed, refined, conclude, factive, reproduced, fifth, toward, combined, referred, lose, instrument, factivity, correctly, warn, instead, legitimate, answering, directly, uploaded, organisation, vector, extracted, machine, approval, something, ending, ideal, define, know, plain, place, reached, title, still, keep, epistemology.
- **Stemmer artifacts (2):** abilitie, replie.
- **Book or rulebook terms, defined elsewhere (6):** issuance (§8.145 C1), normal ("semantic normal form", §8.56 C1), granted (the challenge form), falsifier (Rulebook §2), device (role criteria), restatement (§2 step 3a).
- **Source terms used in headings or summaries, explained in .2 or the claims (11):**
  - legitimation (C2 L40);
  - safety and ability (L19);
  - understanding (L19, C1);
  - testimony (L19);
  - organisational (C2 L41, Int);
  - parse and parsing (ordinary; C4);
  - smallest (C3);
  - probability (source sense);
  - adopt (the source's own act).

  Acceptable. The header use of "safety" and "legitimation" would benefit from a gloss.

**E. Lower-priority points.**
- C4 L64, "the compiler outside the core (§8.65 C5)": S0711 does not place it outside, and its compiler runs to "KNOWLEDGE STATE" (L380–411). Attribute that placement to S0310's decision, not to S0711.
- STAGE-EVENTS: the row stamped 19:08:39 follows the row stamped 19:08:56. The draft-time "QC 9 flags" differs from the current 5, after edits.
- WINDOW-NOTES' quote-check figures are consistent in substance with mine (18 not found of 229, all book-home quotes or the section's own words).

**Files opened.**
- In the window folder (`…/06-theory/manuscript/review/C197-S0707-S0711/`):
  - BRIEF-W1-STEP2.md;
  - STEP1-INVENTORY-W1.md (L1–20, plus sha256);
  - W10-DEPENDENCY.md;
  - WINDOW-NOTES.md;
  - STAGE-EVENTS.tsv;
  - CHECK-REPORT.md;
  - COPY-LIST-STEP2.txt (grep only).
- The section: `…/chapter_08/08.191-…md`.
- The role criteria: `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (wc, grep, and L22–47).
- The five sources S0707–S0711, read in place by my quote script.
- Scratch copies under `/tmp/claude-1891886374/s/622417567703/scratchpad/c197-w1-copy/`:
  - Ch. 8 sections, by grep or sed: 08.147, 08.178, 08.143, 08.180, 08.145, 08.190, 08.132, 08.65 (L100–160), 08.56 (L30–60), 08.122, 08.124, 08.134, 08.188, 08.189, 08.184, 08.93, 08.106, 08.151, 08.168, 08.169, 08.170, 08.185, 08.91, 08.32, 08.00-index;
  - other chapters: 02.08, 09.18 (L111), 09.10 (L93), 09.20, 01.14, 05.04 (L59–72);
  - other files: CONCEPT-REGISTER.tsv (grep), THEORY-MAP.md (grep, L7), 08.99-change-log.md, ch08 and ch09 TODO.md, THEMES.md, BOOK-OUTLINE.md (grep only).

**Commands run.**
- sha256sum and wc on the window files.
- Grep extraction of home paths from the copy list, written to `c197-w1-homes.txt`.
- The copy loop of the brief (from the repository root, 366 files).
- `python3 -I c197-w1-qc.py` (the quote check), written to `c197-w1-quotes.txt`.
- grep -nF of home quotations in the scratch copies.
- grep -nE of claim headers in the scratch copies.
- grep of 8.191, C197 and S0707–S0711 in the index, map, change log, TODO files, THEMES, register and outline.
- grep for perspective words in §8.191; sed of S0709 L272–278.
- `inbound_citations.py --help`, then `inbound_citations.py --root . "§8.191 C1" … "C4"` on the scratch copy, written to `c197-w1-r3.txt`.
- awk extraction of the R2 list from CHECK-REPORT.md.

There was no git history, no glob, no recursive search, and no edit to the repository.
