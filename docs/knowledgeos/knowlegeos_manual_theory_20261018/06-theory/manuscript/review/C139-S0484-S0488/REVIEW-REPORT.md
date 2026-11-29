C139 REVIEW REPORT

Window reviewer W (Opus), transition review of §8.133, the C139 draft. Rulebook v1.4. Independence here means process independence, not personal independence. I re-read my saved step-1 inventory first: its sha256 `e264b8af…26506fb` matches `SHA256-STEP1.txt`.

## Starting-context disclosure (D-T1)
- **Instruction files:** a global CLAUDE.md (SDK notes) and two project CLAUDE.md files (PublicDigit platform; engineering process and DDD rules). **Not used.**
- **Agent role definition:** used for read-only conduct and for this report's format.
- **git status** (branch election-flow-updated) and **recent commit subjects** (including "§8.133 drafted, window C139"): seen, **not used.** The commission names the draft directly.
- **Messages after step 1:** the user's "continue" (no effect on content) and the coordinator's step-2 instruction. The coordinator's message was used only to start this step.
- **Other injected text:** an attribution reminder and instruction blocks from outside tool servers. **Not used.**

## Findings

| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | **high** | R | C2: identifiability "agreed in form with g1's U"; S0486's "**partially identifiable**" case (§8.133 L81, L46) | No window source contains "partial" (grep run on all four). S0486 L645–671 is binary: the posterior concentrates, or "same ambiguity → candidate structure may not be identifiable". The phrase belongs to S0465 (§8.126 C3) and S0466 (§8.127 C1, L59), not to S0486. | Restate. S0486's recoverability criterion is, in its concentrating case, identification in form like g1's forced class (§8.119 C3). Its ambiguous case is undecidedness **without listed candidates**, so it agrees with g1's U only in that "cannot tell" is allowed (§9.18 L200). The objects differ (§8.132 C2). Add the homes §8.119 C3 and §8.127 C1. | §8.133 L1, L39, L46, L81; index L148; change log L205 |
| W-02 | **high** | R | C3: "no single score, agreed" | S0488 itself derives a scalar: "Then we can derive a scalar **only when we actually need one**" and K\* = T·J^α·…·C^ε (L733–749). The draft cites L733 as support for "vector over a scalar". §8.126 C1's "met vacuously by D" was dropped. | Restate as: "no single score *as canonical*: agreement in direction only". S0488 keeps a derived scalar as a decision projection (L751–755), unlike S0465 L74. D holds no score, so the agreement is met vacuously; it is non-vacuous only through g1's reasoned class (§8.126 C1; §9.18 L202). | §8.133 L1, L40, L47, L101; index L148; THEORY-MAP L307 |
| W-03 | normal | N | C1 and §8.133.4: "open forks: none reached" | S0485 L79–85 gives reasons for non-observation. Some are "never examined there" (corpus too small, biased sampling, another domain); others are "examined, not recognised" (expressed differently, implicit). That is (v)'s falsifier (§9.18 L177) and T9-15. §8.120 C3 (the C126 lesson, W-02) and §8.40 C2 recorded the same input. | Add: input to T9-15, one voice; it is not shown that (v) fails. | §8.133 L38, L61, L141; THEORY-MAP L307 |
| W-04 | normal | R | C1 trivial case: "no must-never is stated" (L64) | S0485 states must-nevers: "non-observation ≠ negative evidence" (L89–93) and "We aren't declaring the residual to be knowledge" (L148). | Its must-nevers are met by a refuse-all core, which is excluded by F-vac (§9.10 L173) and §9.13 R5. Its must-dos (the stability, transfer and invariance tests) have no field. | L64 |
| W-05 | normal | N | C2, Zero: "none fixes the observers, so the empty representation would qualify" (L83) | S0486 fixes a target: cross-entropy over the observation sequence (L540–598) and InformationLoss (L607–613). The empty representation maximises that loss, so it does not qualify. | Limit the trivial-case sentence to S0484 L388–392 and S0485 L168. | L83 |
| W-06 | normal | N | C3, defeaters (L105) | S0488's rebutting defeater is "Evidence says P is false" (L613–617). Under g1 that is a refuting entry giving contested or refuted, so it has a home; only defeat **by strength** lacks one (§8.39 C2). Its undercutting defeater is evidence about a reason (L619–624), not an act. | Rebutting: a refutation, with a home; defeat by strength: none. Undercutting by evidence: a relation between claims, no kind (§8.88 C2 (iii)). Only undercutting by an act (withdrawal, annulment) has a home. | L105 |
| W-07 | normal | N | "canonical", claimed as a fourth sense (L31, L106) | S0488: "The vector is canonical. The scalar is a decision-oriented projection." (L753–755). Canonical here means what the derived form is computed from. | This is §8.130 C1's sense (iii), "what is not derived", taken relative to the scalar (§8.131 C3). No fourth sense. | L31, L106, L150 |
| W-08 | normal | N | Homonyms missing (L29–34) | "Knowledge" is used in two senses. In S0485 L473 and S0486 L871 it is a stable structure in a corpus, with no truth condition. In S0488 L388 and L1104 it is a subject's time-indexed, truth-connected relation. C1 and C3 map both without qualifying either. Separately, "epistemic validity" (S0488 L292) is not the book's validity. | Add homonym lines: "knowledge (residual)" against "knowledge (epistemic)"; "validity" a homonym in part (§8.112 C1). | L29–34 |
| W-09 | normal | R | **Role tag**, C1 and C2 | S0486's Zero criterion Z\* (L604–627), its dhātu-as-transition hypothesis (L875) and S0485's generative model (L232–251) are the adviser's research candidates. They are filed under "other mappings, supporting". | Application, under W8's object criterion. Precedent: §8.132 C2 tagged the dhātu inference pipeline application, to the research candidate. | L51, L69 |
| W-10 | normal | R | **Role tag**, C3 and §8.133.3 | The Knowledge Profile is tagged application (L109), but its own components are tagged supporting: KC, KR, KB and KT (L945–1015; §8.133.3 L134), CR (L589–603, inside L132) and the four-state "fundamental ontology" (L1044; L133). The knowledge-claim ontology ("change the ontology", L761–798) sits under "other mappings". | Tag all of these application, to the adviser's design candidates. | L89, L109, L132–134 |
| W-11 | normal | R | The sources' tensions and counts (L24–25; L142) | L24 says "four wordings" but lists five (L5, L9, L41–43, L388, L1212). The vector change records U→H but not S→DR. K\* (L741–747) drops the uncertainty component and multiplies by a binary T. Two tensions are omitted: S0485's exclusion criteria (L459–463) are the negations of its definition (L473), against "we don't need to know what Knowledge is" (L542); and "genuinely unknown" is listed under NOT-KNOWLEDGE (L62) against L73–93. | Correct the count. Add both tensions. Qualify C1's agreement: the source's own taxonomy (L62) runs against L73–93. | L24–25, L61, L142 |
| W-12 | normal | R | Homes | Identifiability: only §8.126 C3 is cited (L3); §8.119 C3 and §8.127 C1 are missing. Uncertainty: the homonym was settled for this same line at §8.131 C1 (S0474), and L33 copies its wording but cites §8.31 alone. "Shani invariant": called "the estate's review label" (L82) with no home; Shani is a lens of the estate's multi-lens review (§8.132 C1; §8.101 C1). | Add the three homes. | L3, L33, L82 |
| W-13 | normal | N | Decay: current against historical justification as "valid time t against the cut s" (L104) | Historical (genetic) justification is about the basis when a belief was formed. A closer analogue is a grant's basis read at the act's own time, against current authority (§9.13 R5; the Ded of §9.20.5 M6). t and s are bitemporal axes. L1099 is the source's report of an outside book. | Mark the analogue "rival, not chosen", or drop it. | L104 |
| W-14 | normal | R | STEP8 record (K7) | STEP8 L28 says "132 resolved". My rerun on the scratch copy gives **134 resolved, 0 unresolved, dups 0**. The arrow method covers fenced and LaTeX blocks only, so it misses inline chains: S0486 L701 and L991 (the latter a flow ending in "model fidelity") and S0488's negated \Rightarrow lines (L101, L123, L147). No disposition changes. | Update the figure and record the method's limit. | STEP8 L10, L28 |
| W-15 | normal | R | Source defects (L142) | S0488 cites [3] (L150), which is "A Priori Justification and Knowledge" (L1240), for the Gettier claim. Nothing relies on it. | Add to the source-defect list. | L142 |

**Counts:**
- R 9 (W-01, 02, 04, 09, 10, 11, 12, 14, 15); N 6 (W-03, 05, 06, 07, 08, 13).
- High 2; critical 0.
- **Role-tag findings: 2** (W-09, W-10).

## Verdicts
- **C1**
  - Non-observation ≠ negative evidence (agreed for evidence, closed-world for authority): **VALIDATED**. §9.18 L100, §8.56 L71, §9.18.5 (v), §8.40 C2 and §9.10 L57 / §1.17.3 L80 all check out.
  - Residual as a candidate with no act: **VALIDATED** (§8.119 C1; A1; §8.06 C6).
  - Exclusion criteria as the producer's context: **VALIDATED** (§8.112 C2; §8.122 C1).
  - Trivial case: **INVALID as stated** (W-04).
- **C2**
  - Latent states proposed, not knowledge: **VALIDATED** (§8.127 C2; §8.119 C1).
  - A hidden state is not the book's state: **VALIDATED** (§9.20 Th1; §9.20.5 after Question O (c)).
  - Identifiability agreed in form with g1's U: **INVALID as stated** (W-01).
  - Stability not carried: **VALIDATED** (§8.119 C2).
  - Zero, none a new referent: **VALIDATED**; its trivial-case sentence **INVALID** for S0486 (W-05).
  - The dhātu as a transition has no kind: **VALIDATED** (§9.20 L80; consistent with AoT reading (b)).
- **C3**
  - Stored vector, divergence: **VALIDATED** (§8.126 C1; Th3).
  - No single score: **INVALID as stated** (W-02).
  - Copies as one source: **VALIDATED** (§8.06 C4; CON-0128).
  - Authority as a homonym: **VALIDATED** in direction.
  - Decay, a gap for evidence: **VALIDATED** (§8.39 C2; §9.18.4); the t/s analogue **PROVISIONAL** (W-13).
  - Defeaters: **INVALID as stated** (W-06).
  - "Canonical" fourth sense: **PROVISIONAL**, a rival reading (W-07).
- **§8.133.3**
  - S0484: VALIDATED.
  - S0485: VALIDATED (W-11 note).
  - S0486: VALIDATED.
  - S0488: the roles in W-10 are wrong; the homes and records are otherwise VALIDATED.
- **Other checks**
  - Quotes checked by hand: 41 quoted strings, all found at the cited lines (grep, recorded below).
  - R2: no tier-A term first appears in 08.133. I judged the 39 in-scope tier-D candidates; all are source terms glossed in the section, terms with a cited home (closed-world, identifiability, defeat, rebutting, undercutting) or ordinary words. No R2 finding.
  - Lineage: the four sources are one voice. S0484 is a second PRML reading that does not refer to S0471 (checked: S0471 L1 has the same edition; S0484 L1–10 calls PRML "this third book"). The two-second gap between S0485 and S0486 is handled correctly.
  - Item 3 answer and AoT: nothing in §8.133 depends on them or contradicts them.
  - Pipelines: the list is complete by its stated method (57; counts 16/11/20/10 and 38+19 verified), subject to W-14's inline cases.

## Coverage against my inventory
- **COVERED:** frozen-then-revised stack (L22); Zero drift; non-observation; the residual; identifiability (but see W-01); Markov/entropy gap (as supporting, with no field; justifiably excluded); estimation ≠ classification; ML ≠ truth; time-indexing; copies; the vector divergence.
- **MISSING:** T9-15 (W-03); the knowledge homonym (W-08); S0485's circularity and "genuinely unknown" (W-11); K\* dropping uncertainty and S→DR (W-11); citation [3] (W-15).
- **DISTORTED:** no single score (W-02); identifiability (W-01); defeaters (W-06).
- **JUSTIFIABLY EXCLUDED:** the fundamentality product (no field); the coherence example; the entropy gap's unknown process entropy.
- **Low priority (appendix):** S0484's two pipeline orders; undefined denominators; information measures against Zero.

## Summary
1. §8.133 maps the four sources mostly correctly. The book homes it cites hold, and 41 quotes check by hand.
2. The largest risks are two **high** distortions in the title claims: an identifiability agreement that rests on a phrase from S0465/S0466 that S0486 does not contain (W-01), and "no single score, agreed" for a source that derives a scalar K\* (W-02).
3. One lesson already settled has recurred: S0485's non-observation reasons are input to T9-15 (W-03, as at C126 W-02).
4. Two role-tag findings: research and design candidates are tagged supporting (W-09, W-10).
5. No critical finding. No new concept or fork beyond T9-15's input.

## Limits
- I did not open S0479–S0483 or S0466. L21–23 was checked only against §8.132, and the S0466 point only through §8.127 (L59).
- I did not re-run the keyword half of the pipeline method in full; the arrow half was re-run by script.
- External references were not opened.
- On access: I ran `ls -la` on this window's review folder once (the allowed files are in it). Disclosed here; nothing outside the allowed files was read.

## Appendix (lower priority)
- S0484's two pipeline orders (L482–502 against L750–762) are not recorded as a tension.
- S0484 L275 ("may be more fundamental") makes S0483's L384 move inside this same window, so the "correction one window later" (L21) is partial.
- S0488's "Authority ≠ Justification **unless** … appropriately reliable" condition (L286–290) is omitted.
- §8.133.1 L45 says "an act that is not recorded does not exist". Under premise L4 the book says F, "not recognized" (§8.40 C2).
- S0488's ratio metrics have undefined "relevant" denominators; an empty denominator makes them undefined, which is the trivial case.

## Files opened (read-only)
- `…/06-theory/manuscript/review/C139-S0484-S0488/BRIEF-W-STEP2.md`, `STEP1-INVENTORY.md` (head and headings; the sha256 matches my second hand-back), `SHA256-STEP1.txt`, `STEP8-AND-CHECKS.md`, `STAGE-TIMES.md`, `COPY-LIST-STEP2.txt`
- Book: `chapter_08/08.133-…` (whole), `08.00-index.md` (row 148), `08.132-…` (whole, via saved output), `08.126-…` (L46–64, L79–92 and headings), `08.06`, `08.31`, `08.35`, `08.39` (L54–68), `08.40`, `08.56` (L71), `08.66` (L132–140), `08.87` (L47–54), `08.88` (L37–47), `08.89` (L54–58), `08.106`, `08.112`, `08.119`, `08.120`, `08.121`, `08.122`, `08.123`, `08.127`, `08.128` (grep), `08.129`, `08.130`, `08.131` (claim headings and grep lines); `08.99-change-log.md` (L205); `chapter_09/09.18` (L95–115, L172–178, L196–201), `09.10` (L55–58, L171–174), `09.20` (L80, L92–114, headings), `09.13` (grep R5); `chapter_01/01.17` (grep 1.17.3); `chapter_05/05.04` (grep Z1); `06-theory/THEORY-MAP.md` (grep; L307), `CONCEPT-REGISTER.tsv` (grep), `RESEARCH-PURPOSE.md` (grep), `SUMMARIES/THEMES.md` (grep)
- Sources: S0484, S0485, S0486 and S0488 (targeted greps); S0471 L1–25 plus grep; S0465 L72–100 plus grep. Both paths were looked up first on `CORPUS-ALLOWED.tsv` (awk on fields 2, 3 and 5).
- Not opened: `08.134-…`, any other review folder, the role proposal (not needed), anything under `00-access/`.

## Commands and searches run
- `ls -la` of this window's folder; `cat` of SHA256, STEP8 and STAGE-TIMES; `sha256sum` of the inventory; `grep`/`wc` on the copy list.
- `cat -n` of §8.133 and §8.132 (saved output read back).
- `grep -n` and `sed -n` on each book file named above, by full path.
- xargs `grep -i shani` over the chapter_08 files listed one by one from the copy list (scratch list `c139-w-ch8list.txt`; 08.134 is not on it).
- `grep -F` quote check of 41 strings in the four sources (`q` function); `grep -i partial` on the four sources.
- Python arrow-chain script `c139-w-arrows.py` (scratch, `python3 -I`) over the four sources.
- Copy of the files on the copy list, one by one, to `scratchpad/c139root`.
- `mechanical_checks.py --root … --files <08.133 path>` (the first two attempts failed on a relative name).
- `undefined_terms.py --no-corpus --scope 08.133`, output saved to `c139-w-r2.txt`.
- `inbound_citations.py --root … "§8.133 C1" "§8.133 C2" "§8.133 C3" "§8.133.3" "§8.126 C1" "§8.131 C3" "§8.39 C2"`.
- No git command, no glob, no recursive search, no edits, no outside service.
