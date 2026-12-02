CONSOLIDATION S0622–S0647: INTEGRATION REPORT

(Integration reviewer. The object is the frozen copy `…/CONSOLIDATION-S0622-S0647/BOOK-UNDER-REVIEW/`. Every tool was run with `--root` set to the copy from its first call. I edited nothing and made no commits.)

## 0. Starting context (D-T1)

| Item given to me | Used? |
|---|---|
| User-global CLAUDE.md (model IDs, SDK notes) | No |
| Project CLAUDE.md and `.claude/CLAUDE.md` (voting platform; EP, DDD, session, commit and plan rules) | No. Their session, plan and commit duties do not apply to a read-only reviewer. |
| Git status snapshot (branch election-flow-updated, modified and untracked files) | No |
| Five recent commit subjects ("consolidation S0622–S0647, report … saved") | No. I ran no git command. |
| Agent role prompt (independent reviewer, read-only, fixed limits) | Yes, as the limits I worked under |
| Dispatch message, including the Professor's note on S0916 | Yes, as binding: I did not open S0916 (but see §14) |
| Attribution reminder, MCP server instructions, environment block | No. The environment block gave only the scratch path and the date. |

## Summary (10 lines)

1. **No critical finding.** About 100 reviewer findings were checked. On my reckoning **53 confirmed findings fall in the span §8.163–§8.179** (some modified, among them merged duplicates and a few lines outside the span), and **39 in Ch. 4–5**, reported by A and B, with spot checks.
2. **High:** I48, §8.178 C2: the [Ded] concludes "not necessary" for placement, which its steps do not support. B-01: §5.4 C3 and §5.1 L61 drop the §1.14.1 qualification that the kernel has decided C1. B-02: §5.3 C2 rests on a circular premise.
3. **Recurring defects:**
   - "What does not hold" entries stronger than their bodies (9 in the span);
   - qualifiers dropped in restatements: 19 confirmed, none found by the qualifier tool;
   - §8.144 C2's "in form" lost across §8.170, §8.171 and §8.176. H found this alone.
4. **Pairs:** C/C2: 10 both, 7 C only, 15 C2 only. D/D2: 4 both, 10 D only, 4 D2 only. Each reader caught confirmed defects the other missed in most sections.
5. **Qualifier tool (Part A):** 115 unique flags, of which 3 are confirmed and 112 are false alarms. Across the reviewers' own dispositions, 166 of 171 were false alarms.
6. **X-2:** 96 rows, 0 marked not consistent. 17 confirmed defects lie in text a settlement edited: 0 caught by a row, 11 missed under rows marked "consistent", 6 with no row.
7. **X-3:** 12 reconstruction misses. This is a lower bound.
8. **Order of work:** every draft was committed before its step-1 inventory, and every step-2 brief was written after the previous window settled. Defects carried over between drafts written in parallel (I-2, C-01).
9. **Access:** D read S0916 L80–95, and none of D's findings depends on it. D2 used `cmp`, which is forbidden. D2 also stated the content of S0916 L85–87 without a disclosed read.
10. **Not checked:** I did not re-check coverage against the window inventories. THEORY-MAP L529 is unchecked by every reviewer.

**Process independence:** my independence is of process only. I read all eight reports, so I am not blind to them. Whether C/C2 and D/D2 in fact ran on different models is not shown: D and H say they share the Professor's model family, and only C2 claims a different model.

---

## 1. Findings table

**Key.** S = settlement text, Dr = draft or unmarked text, Sum = pre-freeze summary or outline text. Recon = §8.1nn.2 subsection, Cl = claims or .6, Map/Idx = THEORY-MAP line or index row. Severity is normal unless stated. "Both" means both reviewers of the pair.

### 1a. §8.163–§8.179 (with the per-finding fields of SCOPE §2.8)

| Int ID | Reviewer IDs | Verdict | § | Evidence (my check) | Correction | Win | Src | S/Dr | Sub | Class | X-3 | Role tag right? |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| I1 | C-11 | confirmed | 8.163 map L337 | The map line says "(one reviewer's voice)". §8.163 does not state it. §8.156 L24, L34 covers S0597–S0601 only. | Drop it, or state it in §8.163 in the settled form | C169 | S0622–23 | S | Map | overstated lineage | — | n/a |
| I2 | C-03b = C2-F3 | confirmed | 8.164 C4 L57 | "(1) … decides nothing" is false. S0624 L816–818 give Confidence, Reliability and Metric No/No, so they fail (1). | "(1) fails only for the three Exclude rows, which (3) and (4) also reject" | C170 | S0624 | S (W-01/02) | Cl | derivation (invalid step) | mechanism misread | [Ded] tag: see I7 |
| I3 | C-03a | confirmed | 8.164 Idx 179, map L338 | Both drop the header's "reading 'passes' as admitted to the Core" | Carry the reading | C170 | S0624 | S | Idx/Map | dropped qualifier (Int step) | — | n/a |
| I4 | C-04 = C2-F2#1 | confirmed | 8.164.6 #1 | The source says "explicitly typed" (L1004). The body says the types are not shown exclusive and T7 meets the goal, so the entry contradicts its body. | "'explicitly typed' met trivially by T7; exclusivity not shown" | C170 | S0624 | S (W-04) | Cl (.6) | "does not hold" too strong | mechanism misread | n/a |
| I5 | C2-F2#2 | confirmed, modified | 8.164.6 #2 | The source itself makes combining depend on the ownership question ("can potentially be combined. But … must still answer", L498–511). | State the source's condition; keep "lifecycle owner opposed [Int]" | C170 | S0624 | S | Cl (.6) | "does not hold" too strong | limitation omitted | n/a |
| I6 | C2-F1 | modified | 8.164 .2, C4 L59 | (C) recommends a declaration (L1436–1440) and also asserts completion itself (L1512, L1560). "Declares" therefore holds, but the anchor L1438–1440 is the recommended text. | Cite L1512 and L1560, or "recommends declaring (L1436–1440) and states (L1560)". The title, index and map stay true. | C170 | S0624 | Dr | Recon + Cl | other (anchor) | — | record; right |
| I7 | C2-F9 (part) | confirmed | 8.164 C4 | The [Ded]s about (B)'s gates and (C)'s pass rule, both design candidates, are tagged "supporting, no sub-type fits". Criterion 2 (object) comes first. | application (rule (A)) | C170 | S0624 | S | Cl | wrong role tag | — | **no** |
| C-13 | C-13 | confirmed | 8.164 summary L362 | The summary drops "for contradiction only" from "partial candidate for T8-06" | Restore it | — | S0624 | Sum | summary | dropped qualifier | — | n/a |
| I8 | C-02 | confirmed | 8.165 C1 header, Idx 180, map L339 | "Admitted kinds able to clear standing and reliance". The body says reliance clears only "for a named purpose"; for no purpose the withdrawals are only listed (§9.18 L203). | Add "reliance for a named purpose" | C171 | S0625 | S (W-01) | Cl/Idx/Map | dropped qualifier | — | [Ded]: known gap (about D) |
| I9 | C2-F10 | confirmed | 8.165.6 #5 | The body shows the dilemma is not a valid deduction, not that a work item exists | "does not follow as a deduction" | C171 | S0626 | Dr (unmarked) | Cl (.6) | "does not hold" too strong | — | record; right |
| I10 | G (08.165:44) | confirmed | 8.165 C2 L44 | Calls it "the removal test's blind side". §8.87 C5's header says "with only its invariant half". | Carry "with only its invariant half" | C171 | S0626 | Dr (G) | Cl | missed home (qualification dropped) | — | — |
| I11 | C2-F9 | confirmed | 8.166 C3 | The [Ded]s on the reply's candidate lists (a design candidate) are tagged "supporting, no sub-type fits" | application | C172 | S0630 | S | Cl | wrong role tag | — | **no** |
| I12 | C2-F7b | confirmed | 8.167 C1 L25 | "This was rejected." is at S0371 L542; L544 is "Why?" | L544 → L542 | C173 | S0371 | Dr | Cl | other (anchor) | — | n/a |
| I13 | C2-F11 | confirmed (sketch) | 8.167 C1 | "A countermodel for each" exhibits one model covering three of the four grounds, not "constitutionally required" or "historically coherent" | "for three of the four", or give a model per ground | C173 | S0632 | Dr | Cl | derivation (sketch overstated) | — | supporting; right |
| I14 | C-05 | confirmed, modified | 8.168 C1 L39 | L57 is a quotation of the answered document that S0633 calls "potentially fundamental" (L51–60). It is not "the source's own requirement". "Under it" makes the step conditional, but the identification is unstated. | "If the requirement set is the answered document's L57, which S0633 calls the strongest candidate …" | C174 | S0633 | S (W-03) | Cl | derivation missing a premise | mechanism misread | [Ded]: see I17 |
| I15 | C2-F2#3, #4 | confirmed, modified | 8.168.6 #1, #2 | S0633 proposes the guarantee as "Possibly" (L162–176), and C (L415) is an item in a list of evidence, not a refutation rule | Mark the source's hedge; "C counts only if it meets the same requirements" | C174 | S0633 | S | Cl (.6) | "does not hold" too strong | limitation omitted | n/a |
| I16 | C2-F4 | confirmed | 8.168.1 item 2 | "The book agrees" drops "in direction" and the class divergence | Restore them | C174 | S0633 | Dr | .1 | dropped qualifier | — | n/a |
| I17 | C2-F9 | confirmed | 8.168 C1 | The [Ded]s on S0633's proposed guarantee are tagged "supporting, no sub-type fits" | application | C174 | S0633 | S | Cl | wrong role tag | — | **no** |
| F8-168 | C2-F8 | confirmed | 8.168.2 "Across" | Cites §8.161.2 and §8.143 C1 inside the reconstruction (verified L27). C judged §8.163–§8.168 free of homes. | Move them to the claims | C174 | S0633 | Dr | Recon | other (form) | — | n/a |
| I18 | C-09 = C2-F7c | confirmed | 8.169 L3 | The header says "§8.167 … not cited", but L38 and the references (L72) cite it | Correct the header | C175 | none | S | header | other | — | n/a |
| I19 | C2-F7d | confirmed | 8.169 L36 | 7 asterisks: "CE*" leaves the italic span unbalanced | Escape or reword | C175 | — | S (W-01) | Cl | other (form) | — | n/a |
| I20 | C2-F5 | confirmed, modified | 8.169.1 item 1 | "The book's record holds neither" is unscoped, while the body has D take the procedural horn for promotion. Index 184 and map L343 state both points and are acceptable. | "neither for standing; for promotion, the procedural horn" | C175 | S0634 | Dr | .1 | dropped qualifier | — | n/a |
| I21 | C-12 | modified | 8.169 C1 | The S1-F012 conflict (S0634 L130–131) is recorded in .2 L23 but absent from the claims, which say only "no counterpart" | Carry it into C1 | C175 | S0634 | Dr | Recon → Cl | other | contribution not integrated | record; right |
| I22 | G (08.169:11) | confirmed | 8.169.1 item 3 | Answers a claimant's "irreversible" retraction with the restorable withdrawal of reliance (ewdr), without the homonym note of L36 | Add "a claimant's retraction has no kind (§8.88 C5)" | C175 | S0634 | Dr | .1 | homonym misread | — | n/a |
| I23 | C-09 = C2-F8 (+ integration) | confirmed, wider | 8.169–8.179 headers and .2 | Status lines carry draft hashes and drafting history ("a draft at drafting … not cited then", "a deviation from the W10 record, W-13"); .2 carries "withdrawn at review" and "moved at review, W appendix". One-line W-tags are §4 provenance annotations and allowed. The rest is review history (Rulebook §4). It re-appears after carry item 12 recorded the hashes as removed from §8.156–§8.162. | Move it to the review folders | C175–C185 | none | S | header/Recon | other (form) | — | n/a |
| I24 | C-10 | confirmed | 8.170 .2 | The Nexus example calls a currentness failure "no longer a complete representation" (S0635 L57–59). That tension is not recorded. | Add it to .2; the example supports the split only once relabelled | C176 | S0635 | Dr | Recon | other | limitation omitted | example; right |
| I25 | C2-F4 | confirmed | 8.170.1 item 5 | "The same placement" drops "in direction" | Restore it | C176 | S0635 | Dr | .1 | dropped qualifier | — | n/a |
| I26 | H I-1, I-2 | confirmed | 8.170 L1, L27; 8.171 L1, L27; 8.176 L1, L29, L33; Idx 185, 186, 191, 159; map L344, L345, L350; Sum L369 | The home §8.144 C2 has "the source's times **in form** on the authority axis" (L85) and "In form for standing" (L97). Each restatement drops "in form". | "… in part and in form, on the authority axis, for standing only" | C176, C177, C182 | S0635/36/43 | S (C177 W-06; C182 W-05) | Cl/Idx/Map/Sum | missed home (qualification dropped) | — | — |
| I27 | C-01 = C2-F6 = H A-1 | confirmed, modified | 8.171 L30; 8.176 L32 | The sentence equates a time of world change with the relational "stale" and cites §8.14 C3, whose cut makes superseded objective (CON-0214). The intent (CON-0156's sense, not I-7's link) is right. **Not** a merger of §8.14 C3's own "superseded" with "stale". | H's wording: "marks a world change in CON-0156's sense (neither I-7's link nor §8.14 C3's supersession); a claim of the earlier state is 'stale' (relational) at a later time of use" | C177 | S0636 | S (W-07) | Cl | homonym misread | home misapplied or source narrowed | mapping, viewpoint; right |
| I28 | C-07 = C2-F7a (H) | confirmed | 8.171 L35 | The same sentence twice | Delete one | C177 | — | S (W-01/02) | Cl | other (settlement edit) | — | n/a |
| I29 | C-08 = C2-F2#5 | confirmed | 8.171.6 #1 | S0636 proposes it conditionally ("If that is possible", L504); "fully recovered" is not its claim | "That Θ, with trigger and rationale, is given by Compare(E_t, E_t+1), as the source proposes conditionally" | C177 | S0636 | S (W-02) | Cl (.6) | "does not hold" too strong | limitation omitted | n/a |
| I30 | C2-F4 | confirmed | 8.171.1 items 3, 4 | Item 4's "that holds" drops premises (i)–(iii). Item 3 drops "for standing only". | Restore them | C177 | S0636 | Dr | .1 | dropped qualifier | — | n/a |
| I31 | H I-3 | confirmed | 8.171 L1, L27; Idx 186; map L345 | "Completeness (typed,) time-indexed" drops §8.170 C1's condition "where the reference is time-indexed". L31 keeps it. | Carry the condition | C177 | S0636 | S (W-05) | Cl/Idx/Map | dropped qualifier (conditional) | — | — |
| I32 | D F-01 | confirmed, modified | 8.173 C1 L30; 8.176 L35 | (A)'s failure branch says only "a strong Kernel candidate" (S0638 L391), which is candidacy in the book's sense (not yet adopted). Only L404 (Θ ∉ Kernel) is placement, and "belongs in the Kernel" is (B)'s (L846). | D's wording; same change at §8.176 L35 | C179 | S0638 | S (W-05) | Cl | homonym misread (candidate) | mechanism misread | right |
| I33 | D2-04 | confirmed, modified | 8.173 .1 item 4, .2, C1 | "(A) does not name" the distinctions, yet (A)'s Track A lists truth at t, obsolete vs false, and completeness (S0638 L436–441) | "(A) names no such predicates; its nearest are L440–441" | C179 | S0638 | S (W-07) | .1/Recon/Cl | home misapplied or source narrowed | home misapplied or source narrowed | right |
| I34 | D2-08 (+ G) | modified | 8.173 map L347, Idx 188 | Omit "(A) not shown independent", "no act shown", "nor joint exclusion" and "circular for E". These are omitted results, not dropped qualifiers, but "(B) not shown independent" read alone suggests (A) is independent. | Restore the lineage of (A) | C179 | S0638 | S | Map/Idx | other (omission) | — | n/a |
| I35 | D F-08a = G | confirmed | Sum L371 (8.173) | "ill-posed for a participant's epistemic state" drops "over D" and widens it | Restore "over D" | — | S0638 | Sum | summary | dropped qualifier | — | n/a |
| I36 | H A-5 | confirmed | 8.173 L1, L26; Idx 188; map L347 | "a/the regime-neutral substrate in direction" omits "compatible with those two, not neutral [Int]" (L31), and "the" presupposes the substrate. §8.178 L43 relies on "not neutral". | H's wording | C179 | S0638 | S | Cl/Idx/Map | dropped qualifier (Int step) | — | — |
| I37 | D2-01 | confirmed | 8.174 L1, L19–21; Idx 189; map L348; Sum L19; 8.178 L28 | Recomputed (Python, allowed sources, no `cmp`). With "-duplicate" set aside: S0640 146, S0639 **133**. With .docx also merged: 145 and 132. The book mixes the two rules. | State one rule (146/133 or 145/132). §8.178's "exceeding" holds either way. | C180 | S0639/40 | S (W-04) | Cl | other (arithmetic) | — | record; right |
| I38 | D F-05 = D2-06, D2-07 | confirmed | 8.174 L20, L27, L39; 8.176 L39, L65; Idx L196 | "(§8.175, draft)" and "§8.178 (draft)" stand in settled text; these are forward uses in SEQ order, not recorded at Idx L196 | "settled since"; add the forward notes to L196 | C180, C182 | — | S | Cl | other (stale; SEQ) | — | n/a |
| I39 | D F-03 = D2-02 = H I-4 | confirmed | 8.175 C1 header L25, .6 L59, L48; Sum L373 | Premise (iv) is carried in the title, index and map but missing in the header, .6 and summary. L48 says the verdict holds "as written" regardless. | "on premise (iv)" in all three; restate L48 | C181 | S0641 | S (W-09) | Cl/.6/Sum | derivation missing a premise; "does not hold" too strong | — | see I42 |
| I40 | D F-02 | confirmed | 8.175 C2 L33, L37 | "the trivial case does not apply … since it names commands" is at §8.97.3 L76, not §8.97 C1. Pointer stale, content present (REVIEWER-NOTE item 7). | Cite §8.97.3 | C181 | S0642/S0393 | S (W-02) | Cl | other (pointer) | — | n/a |
| I41 | D F-10 | confirmed | 8.175 .2 | .2 records the "fifth formulation" (L58–62) but omits "distinct from withdrawal, supersession and retraction" (L86–87), on which C2 rests | Add L86–87 and the tension | C181 | S0642 | S | Recon | other | relationship missed | n/a |
| I42 | **integration (new)** | confirmed | 8.175 C1 | The [Ded] "refuse-all meets it" is tagged "supporting, no sub-type fits". The role criteria name §8.103 C2, the same result, as their example of **application**. Neither D nor D2 opened the criteria. | application | C181 | S0641 | S | Cl | wrong role tag | — | **no** |
| I43 | D F-04 = D2-05 | confirmed | 8.176 L33 | The quote tool reports NOT FOUND. On the copy, §9.10.9 L260 quotes L87 as the question "When did the system become justified in accepting it?" and uses "knowledge time" unquoted. | Quote L87's question (verified at §9.10.9), or drop the quotation marks and cite §9.10.9 | C182 | S0916 via §9.10.9 | S (W-05–07) | Cl | other (quotation) | — | n/a |
| I44 | D F-07 | confirmed | 8.176 Idx 191, map L350 | "expansion the append" drops "in form" (L1, L32) | Restore it | C182 | S0643 | S | Idx/Map | dropped qualifier | — | n/a |
| I45 | D F-08b (G) | confirmed | Sum L21, L23 (8.176, 8.178) | "in the book's sense of candidate" drops "(RESEARCH-PURPOSE, not yet adopted)". "Not adopted" is in the v1.5 §4 set, so G's "not K12" is wrong. | Restore it | — | — | Sum | summary | dropped qualifier | — | n/a |
| I46 | D F-08c | confirmed | Sum L22 (8.177) | "[Ded, in D_S]" is attached to "revocation the nearest act"; the [Ded] is "two record states in form" | Move the label | — | S0644 | Sum | summary | dropped qualifier | — | n/a |
| I47 | D F-11 | confirmed | 8.177 L65 | The references row omits L945–1017, which the header names and L978 uses | Add them | C183 | S0397 | S | refs | other | — | n/a |
| I48 | D F-06 = D2-03 | confirmed, **high** | 8.178 C2 L44; title; Idx 193; map L352; .6 L66; Sum L23 | Premise (i) is only-if, and no premise places any element. The text itself concedes "necessity is not placement". "Not necessary" is therefore not derived. | "not sufficient [Ded]; that it is necessary is not shown either way" | C184 | S0645 | S (W-03) | Cl/.6 | conclusion beyond its steps; "does not hold" too strong | — | [Ded]: see the §5 note |
| I49 | D F-09 | confirmed | 8.179 C1 L28, .6 L57; Idx 194; map L353 | "Most precise" is refuted by "S0231 typing more". §8.40 C1's caveat (L37): S0231's lists disagree, and only two kinds are stable. | "'most precise' a ranking, not shown" | C185 | S0646 | S (W-04) | Cl/.6 | missed home (caveat dropped) | — | n/a |
| I50 | H A-3 | confirmed (wording) | 8.179 L38 | In "the entry an assertion about it", "it" is ambiguous (material or item) | "about an item (§9.18 L111)" | C185 | S0647 | S (W-03) | Cl | other | — | n/a |
| D2-09 | D2-09 | confirmed as a record | 8.172, 8.175 filenames | The filenames assert more than the restated bodies; the filenames were kept deliberately | The Principal's call | C178, C181 | — | drafting | filename | other | — | n/a |
| OUT-1 | D (out-of-scope note) | confirmed | BOOK-OUTLINE L220 | "each section read by two reviewers on different models" is stated as fact. Rulebook §12: conformance not verified. | "on the design's two models (not verified)" | — | — | Sum | outline | other (standing of a record) | — | n/a |

**Rejected:**
- **C-06** (§8.166 merge). S0629 L504, "removed from the Kernel → what … becomes impossible", itself joins placement wording to removal's consequence, so "the two sources merge them" holds.
- **C2-F7e** (§8.171 title "conditionally"). The title omits a conjunct result; no qualifier is dropped from what it states.
- **C2-F12** (an eponym inside S0630's quoted "… direction"). An eponymous label, which A7 allows.
- **D2-10** (map L346). Omitted record content, not a defect.
- **C2-F13** is a record of a known inconsistency, carried in §8.165 C1, not a new finding.

### 1b. Rotated chapters (Ch. 4: A; Ch. 5: B)

| IDs | Verdict | Sev. | Note |
|---|---|---|---|
| A-01 | confirmed (checked: S0027 L80 separates the levels) | normal | |
| A-03 | confirmed (checked: OE-KOS-1 and OE-KOS-2 share WP-4B at L11 and L52; OE-KOS-4 is WP-4C-2) | normal | |
| A-05 | confirmed (checked: L48 is the append-only notice; the edge is at L34) | normal | |
| A-06 | confirmed (checked: §4.2 L31–32 contradicts its own note) | normal | |
| A-07 | confirmed (checked: 04.00 L15 "promoted only by …") | normal | |
| A-12 | confirmed (checked: §4.3.4 "not shown") | normal | |
| A-19 | confirmed (checked: T4-01 header) | normal | |
| A-02, A-04, A-08–A-11, A-13–A-18, A-20–A-22 | confirmed on A's evidence (not re-read) | normal | A-11 and A-17 are pointer cases (item 7): A-11 pointer stale, A-17 content missing for CON-0021 |
| A-23 | a question for the Principal ("on the … reading" outside the K12 set), not a defect | — | |
| B-01 | confirmed (checked §1.14.1 L129 against §5.4 L77) | **high** | a contradiction with a decided kernel rule |
| B-02 | confirmed on B's evidence (CON-0076 follow-up checked: "governs claims of reuse across contexts (§5.3 C2)") | **high** | circular support |
| B-03 | confirmed (checked map L95, L96, L403 against the register) | normal | |
| B-04 | confirmed (checked: the register term says "INVALID form", the status PROVISIONAL) | normal | |
| B-05–B-16 | confirmed on B's evidence | normal | B-12 is a stale pointer (item 7) |

**New defects found while checking Ch. 4–5:** none.

**Concept verdicts:**
- A's verdicts stand: CON-0068, 0069, 0070, 0071 and 0107 VALIDATED with the stated scopes; CON-0113 INVALID, consistent as restated.
- B's verdicts stand: CON-0048, 0049, 0077, 0079 and 0131 VALIDATED (second verdicts, scoped); the 17 PROVISIONAL concepts stay PROVISIONAL; CON-0078, 0081, 0109, 0124 and 0144 INVALID, consistent. CON-0145's labelling (B-04) is to be corrected.
- These are single-reader verdicts, not re-adjudicated by me. B-02's remedy, marking CON-0076, falls outside the concept list.

### 1c. Concordance findings outside the span (G, H)

| ID | Verdict | Line | Note |
|---|---|---|---|
| G (08.106:96) | confirmed | §8.106 L96 | "partly met" rests on ewdr across the §8.88 C5 homonym |
| G (08.105:32) | confirmed | §8.105 L32 | should read "a claim's withdrawal has no kind in D" |
| G (Idx 108 / map L267) | confirmed | Idx 108, map L267 | §8.92 C5 L71: for a purpose-free invalidation, "only (a) and (c)" |
| H I-1 | confirmed | Idx 159 | drops "in form" (part of I26) |
| H A-2 | confirmed, "in part" | §8.126 L62 | |
| H A-4 | confirmed | §8.162 and Idx 177 (6 lines) | the parse problem; checked by book_search, 4 sections and map L336 |
| G's other ambiguous items | accepted as pointers for their rotations | §8.147 L40, L49 (checked L49); §8.148 L50, 54; §8.96 L91; map L503; §8.137 L105; §8.143 L71; §9.1 L92 and §9.11 L7 (a "kernel candidate" sense not recorded) | |
| G drift §8.88 L102 | checked | §8.88 L102 | content at §9.18 L120: a stale pointer |

## 2. Paired reviews of §8.163–§8.179

| § | Both | First only | Second only | Others | Differences resolved |
|---|---|---|---|---|---|
| 8.163 | 0 | C: I1 | 0 | — | — |
| 8.164 | I2, I4 | C: I3, C-13 (a summary line in D's scope; D and D2 missed it) | C2: I5, I6, I7 | — | F1 modified (C2 overstated "narrowed") |
| 8.165 | 0 | C: I8 | C2: I9 | G: I10 | — |
| 8.166 | 0 | 0 (C-06 rejected) | C2: I11 | — | C-06 against C2's "inside": C2 upheld |
| 8.167 | 0 | 0 | C2: I12, I13 | — | — |
| 8.168 | 0 | C: I14 | C2: I15, I16, I17, F8-168 | — | C's "no homes in .2" against C2: C2 upheld |
| 8.169 | I18, I23 | C: I21 | C2: I19, I20 | G: I22 | C judged index 184 and map L343 fine, C2 flagged them: index and map accepted, only the .1 line is outside |
| 8.170 | I23 | C: I24 | C2: I25 | H: I26 | — |
| 8.171 | I23, I27, I28, I29 | 0 | C2: I30 | H: I26, I31 | title "conditionally": C's false alarm upheld; I28 severity normal, not "low" |
| **C pair total** | **10** | **7** | **15** | 4 | |
| 8.172 | 0 | 0 | D2: D2-09 | — | D2-10 rejected |
| 8.173 | 0 | D: I32, I35 | D2: I33, I34 | H: I36 | — |
| 8.174 | I38 | 0 | D2: I37 | — | — |
| 8.175 | I39 | D: I40, I41 | 0 | integration: I42 | — |
| 8.176 | I43 | D: I44, I45 | 0 | H: I26 | — |
| 8.177 | 0 | D: I46, I47 | 0 | — | D's summary flag "confirmed in part" against D2's false alarm: D upheld |
| 8.178 | I48 | 0 | 0 | — | severity: D high, D2 normal → **high** (restated in six places, including .6) |
| 8.179 | 0 | D: I49 | 0 | H: I50 | — |
| outline | — | D: OUT-1 | 0 | — | D2 called L220 "correct": D upheld |
| **D pair total** | **4** | **10** | **4** | 4 | |

**By severity:**
- C pair: all normal.
- D pair: one high (I48, found by both); the rest normal.
- G and H: all normal.

## 3. R3, for each confirmed correction

I re-ran `inbound_citations.py` on the copy for the targets below. Dispositions are given for claim-level lines. Change-log rows are history and not affected.

| Correction | Inbound line | Disposition |
|---|---|---|
| I27 (§8.171 C1, t_superseded) | 08.176:32 | same change ("CON-0156's stale sense") |
| | 08.00:193; 08.173:26, 31, 33; 08.176:33, 34; 08.178:1, 34, 36, 42; map L352 | not affected (they cite Knows, storage, the tuple or the times) |
| | C3-TERMS T07's home column "§8.171 C1 (t_superseded as stale)" | same change (a record) |
| I26 (§8.144 C2 "in form") | 08.00:185, 186, 191, 159; 08.170:1, 27; 08.171:1, 27; 08.176:1, 29, 33; map L344, L345, L350; Sum L369 | same change |
| | 08.166:48; 08.170:31; 08.171:30 | reassess (they list the times against §8.144 C2 without "in form") |
| | 08.00:176; 08.99:265; 08.145:110; 08.148:43; 08.149:44; 08.152:50; 08.161:37; 08.166:42, 49, 54; 08.176:35; map L335 | stays true (they carry "in form" or cite the reconstruction invariant) |
| | 08.145:11, 24, 58; 08.147:50; 08.149:38, 46, 47, 48; 08.161:39; 08.166:59; 08.170:30, 33; 08.171:35 | not affected (other parts of C2) |
| | H's limit: | inbound lines from §8.145–§8.166 were checked by me only for the phrase in each line |
| I31 (§8.170 C1 condition) | 08.171:1, 27; Idx 186; map L345 | same change |
| | 08.171:31; 08.176:33; Idx 185; map L344; Sum L368 | stays true |
| I8 (§8.165 C1 clearing) | Idx 184 (= the C171 row, 180); map L339 | same change |
| | 08.169:1, 30, 35, 49, 70; 08.175:38; map L343; TODO:18 | not affected (withdrawal and by-value points) |
| I10 (§8.165 L44) | the home §8.87 C5 is unchanged; 21 inbound lines | not affected; the correction is local |
| I14 (§8.168 C1 premise) | 08.173:30 | stays true (it states its own condition, "a requirement that names E"; C said "reassess") |
| | 08.170:1, 27, 33; 08.171:1, 27, 34, 37, 38; 08.173:26, 31; 08.176:35; 08.178:34, 36, 40; Idx 185; map L344 | not affected (retention or storage points) |
| I15, I29, I4, I5, I9, I49 (.6 entries) | no inbound claim line quotes these entries | not affected |
| I49 restatements | Idx 194, map L353 | same change |
| I2, I3 (§8.164 C4) | no claim-level line | — |
| | Idx 179, map L338 | same change (I3) |
| | 08.165:3; 08.171:42, 67; 08.173:33, 56; TODO T8-06 (section-only) | not affected |
| I32 (§8.173 C1) | 08.176:35 | same change |
| | 08.178:36, 43, 44 | not affected (substrate, neutrality) |
| | Idx 188, 191, 193; map L347, L350, L352; 08.176:1, 29; 08.178:1, 34, 65 | not affected |
| I33, I36 (§8.173) | Idx 188, map L347 | same change (I36) |
| | 08.178:43 | stays true, and relies on "not neutral" |
| I37 (§8.174 counts) | Idx 189; map L348; Sum L19; 08.178:28 | same change |
| | Idx 193, map L352, 08.178:26 ("exceeding its 132 distinct") | stays true under either rule (140 > 133) |
| I39 (§8.175 C1 premise iv) | 08.176:35 | stays true (only-if reading) |
| | 08.178:31 | stays true (carries "on premise (iv)") |
| | Sum L20 | same change |
| | the 18 section-only lines (D2's gap) | not individually dispositioned (my gap too) |
| I40 (§8.97 C1 pointer) | 08.175:33 (header), 08.175:37 | same change → §8.97.3 |
| | 08.175:1, 26, 58; Idx 190; map L349 | stays true (S0373 L42 cited at §8.97 C1, as D read it; not re-read by me) |
| I48 (§8.178 C2) | 08.179:1, 33, 40 | not affected ("known by the system") |
| | 08.176:39 | reassess ("as the intersection does at §8.178"; also I38) |
| | title, Idx 193, map L352, .6 L66, Sum L23 | same change |
| I43, I44, I45, I46, I47, I38, I18–I20, I22–I25, I28, I30, I34, I35 | local; no claim-level inbound lines | — |
| I1 | map only | — |
| I42, I7, I11, I17 (roles) | tags only | — |
| G (§8.105 L32) | 32 lines cite §8.105 C1 (G) | not affected (none restates L32) |
| H I-1 | Idx 159 | same change |
| A-, B- corrections | the reviewers' R3 lists (A §2, B §2) | adopted as given; I did not re-run them |

**Targets the tool could not resolve:** none. Pointer targets were checked with book_search (I40, H A-4).

## 4. References to missing claims (REVIEWER-NOTE item 7)

| Case | Content missing or pointer stale | Evidence |
|---|---|---|
| I40 §8.175 → "§8.97 C1" | pointer stale; content at §8.97.3 L76 | book_search |
| I18 §8.169 header "§8.167 not cited" | header stale; body L38 and refs L72 cite it | grep |
| A-11 §4.3 → §8.19 RD-n | pointer stale (another namespace) | A's evidence |
| A-17 T4-01 for CON-0021 | content missing (no row for CON-0021) | A's evidence |
| B-12 map F28 at S0080 L8–10 | pointer stale; content in §5.7 C7 | B's evidence |
| G drift §8.88 L102 "§9.18.4 L118" | pointer stale; content at §9.18 L120 | read |
| D2-07 Idx L196 | content missing (no forward note for C169–C185) | read |

## 5. Conflicts between reviewers

| Pair | Resolution | Reason |
|---|---|---|
| C-01 / C2-F6 / H A-1 (homonym, how strong) | modified: a wording conflation, not a merger of §8.14 C3's superseded with stale | the text names CON-0156's sense explicitly |
| C2-F1 ("source narrowed") / book | modified to an anchor finding | S0624 L1512 and L1560 assert completion |
| C-06 / C2 (inside) | C2 | S0629 L504 joins the two |
| C (no homes in §8.163–§8.168 .2) / C2-F8 | C2 | §8.168 L27 cites §8.143 C1 and §8.161.2 |
| C (role tags right) / C2-F9 (wrong) | C2, for [Ded]s about named design candidates | criteria order; §8.103 C2 is the criteria's own example of application. [Ded]s about D (§8.165 C1, §8.166 C2) stay the Rulebook §4 known gap; the boundary for "a source's own table" (§8.164 C4's matrix) should go to the criteria's revision. |
| D (I48 high) / D2 (normal) | high | it states a result beyond its steps in six places, including .6; nothing yet rests on the "not necessary" half, so not critical |
| D (F-08c confirmed in part) / D2 (false alarm) | D | the label is attached to the wrong result |
| D (L220 "different models" as fact) / D2 (correct) | D | Rulebook §12 |
| G ("not yet adopted" not K12) / D (K12) | D | v1.5 §4 extension |
| C2-F7e confirmed / C false alarm | C | an omission, not a drop |
| C-12 "missing" / the copy | modified | it is in .2 L23 |
| Same text, two corrections | §8.175 C1 header: I39 (premise iv) with I42 (role). §8.171 L30: I27 with I26. §8.176 L32/L33: I27 with I26. Index 188 and map L347: I34 with I36. | apply together; they do not conflict |

## 6. Rotated chapters

The confirmed defects are listed in 1b: Ch. 4 has 22 (A-01–A-22; A-23 is a question), Ch. 5 has 16 (B-01–B-16; B-01 and B-02 high). I found no new defect. Concept verdicts are as in 1b.

## 7. Qualifier check (K12)

| Reviewer | Flags disposed | Confirmed | False alarms | Rate (FA / disposed) |
|---|---|---|---|---|
| A | 1 | 0 | 1 | 1/1 |
| B | 6 | 1 (map L370) | 5 | 5/6 |
| C | 65 | 1 (Sum L362) | 64 | 64/65 |
| C2 | 13 (52 not judged, outside its commission) | 1 (title; overruled) | 12 | 12/13 |
| D | 43 | 1 (Sum L375) | 42 | 42/43 |
| D2 | 43 | 0 | 43 | 43/43 |
| G, H | not run (not assigned) | — | — | — |
| **Total, as disposed by the reviewers** | 171 | 4 | 167 | 167/171 |
| **Integration, unique flags** | 115 | 3 | 112 | **112/115** |

The "as disposed" row counts C2's confirmation, which I overruled.

**Part B "outside", confirmed:**
- A: §4.1 C6 L69 (A-14); §4.3 C1 L19 (A-20); §4.3.3 L49 and 04.00 L15 (A-07).
- B: §5.6 C3 "or approves" and S0053 (B-07).
- C: §8.164 C4 "decides nothing" (I2); the §8.165 C1 header against its body (I8).
- C2: plain-language lines (I16, I20, I25, I30).
- D: §8.173 L30 (I32); §8.175 L48 (I39).
- D2: §8.175 .6 L59 (I39).
- G: 08.165:44 (I10).
- H: I26, I31 and I39 lines.

**Hand-found drops the tool did not flag** (index rows, map lines, summaries, .1 lines, headers):
- A: 9 (04.00 L15, §4.3.3 L49, map L5, L66, L70, T4-03, summary L8–L10).
- B: about 8 (map L97, L100, L377; index L19, L21 ×2; L50; summary).
- C: I3, I8.
- C2: I16, I20, I25, I30.
- D: I39 (summary), I44 (×2), I35, I45 (×2).
- D2: I39, I34.
- G: I35.
- H: I26 (17 lines), I31 (4), I36.

None of these was flagged by the tool, except B's L370.

## 8. Checklist classes, span (confirmed)

| § | Missed home (home's qualifier) | Homonym | Premise missing / beyond steps | "Does not hold" too strong | Overstated lineage |
|---|---|---|---|---|---|
| 8.163 | — | — | — | — | I1 |
| 8.164 | — | — | I2 (invalid step) | I4, I5 | — |
| 8.165 | I10 (§8.87 C5, "with only its invariant half") | — | — | I9 | — |
| 8.168 | — | — | I14 | I15 (×2) | — |
| 8.169 | — | I22 | — | — | — |
| 8.170 | I26 (§8.144 C2 L85, L97) | — | — | — | — |
| 8.171 | I26 | I27 (§8.14 C3; CON-0214; CON-0156 note) | — | I29 | — |
| 8.173 | — | I32 (RESEARCH-PURPOSE L49–54, as quoted at §8.178 L44) | — | — | — |
| 8.175 | — | — | I39 | I39 (.6) | — |
| 8.176 | I26 | — | — | — | — |
| 8.178 | — | — | I48 | I48 (.6) | — |
| 8.179 | I49 (§8.40 C1 L37 caveat) | — | — | I49 (.6) | — |

**Settled homes confirmed by reading:** §8.144 C2 (L85, L97); §8.87 C5 header; §8.40 L36–37; §8.170 C1 L1 and L29; CON-0214 and CON-0156 rows. Lineage: §8.156 L24 and L34 cover only S0597–S0601.

**In Ch. 4–5:**
- missed home: A-01, A-04, A-13, A-20, B-01, B-11;
- homonym: A-10, A-11;
- premise: A-03, A-15, B-02;
- "does not hold" too strong: A-12, B-04;
- lineage: A-03 (in part), B-08.

## 9. Reconstruction subsections

- The reviewers' verdicts of fidelity are confirmed on every anchor I checked.
- **Book homes:** only §8.168.2 (§8.143 C1, §8.161.2). C2 is upheld; C missed it.
- **Review history:** "withdrawn at review" and "moved at review, W appendix" in §8.169.2–§8.171.2 and §8.176.2/§8.178.2; also "(W, appendix A1)" in §8.174.2 (D upheld; D2 missed it). One-line W-tags fall within §4's provenance annotation.
- **Theory lost through the form:** I21 (recorded in .2, absent from the claims) and I41 (.2 omits what the claims use). No other loss is shown.

## 10. X-3 (reconstruction misses)

| Class | Count | Findings |
|---|---|---|
| mechanism misread | 4 | I2, I4 (§8.164), I14 (§8.168), I32 (§8.173) |
| relationship missed | 1 | I41 (§8.175) |
| derivation overlooked | 0 | — |
| argument fragmented | 0 | — |
| limitation omitted | 4 | I5 (§8.164), I15 (§8.168), I24 (§8.170), I29 (§8.171) |
| home misapplied or source narrowed | 2 | I27 (§8.171), I33 (§8.173) |
| contribution not integrated | 1 | I21 (§8.169) |
| **Total** | **12** | |

By section: §8.164 3, §8.168 2, §8.169 1, §8.170 1, §8.171 2, §8.173 2, §8.175 1.

**Limit:** this is a lower bound. It counts misses found by reviewers of at most one model family per pair, and it cannot show completeness.

## 11. Per-finding fields

The fields are confirmed or corrected in table 1a. Corrections to the reviewers' fields:
- C-12: the place is Recon → Cl, class "contribution not integrated" (C had "relationship missed").
- C2-F1: class "anchor", not "source narrowed".
- C-01: the class stays "homonym", in modified form.
- D F-01: X-3 class mechanism misread.
- D2-04: source narrowed.
- G's 08.165:44: draft text (unmarked), as G said.
- C-11: class overstated lineage (C had "other").

Role tags: I7, I11, I17 and I42 are wrong. All other tags the reviewers checked are confirmed. D and D2 did not check against the criteria, and I checked only the [Ded]s.

## 12. Carry list (CARRY-TO-S0622-S0646.md)

| # | State at the end of this consolidation |
|---|---|
| 1 | Applied. Pair overlaps reported in §2. |
| 2 | Measured again: 3 of 115 unique flags confirmed. Part B misses, as a lower bound: each reader missed drops its pair found (C2 missed I3, I8; C missed I16, I20, I25, I30; D2 missed I44, I35, I45; D missed I34; all four missed I26, I31, I36). Open (Governance Engineer). |
| 3 | Counted (§16). Open: the Governance Engineer's evaluation; continuation is the Principal's. |
| 4 | Recorded, not reviewed. Open. |
| 5 | Recorded, open. I7/I11/I17/I42 bear on re-reading the criteria. |
| 6 | T8-07 and T8-08 still open (§14a). Other sub-items still open; none homed by §8.163–§8.179. |
| 7 | Waits. §8.165 C2 notes it and does not take it up. |
| 8 | Recorded; none in Ch. 4–5. |
| 9 | C3-TERMS T04 includes §8.91 C6: applied. `corpus_quote_check.py` still skips house-form quotes, which is re-found (I12, missed by the tool). The rest is with the Governance Engineer. |
| 10 | Recorded. |
| 11 | 04.SUMMARY and 05.SUMMARY read (A, B): **closed for those two**. The rest stays carried. |
| 12 | Carried. The role sub-type gap is re-found (I7 etc.). Draft-hash and drafting-history house style is **re-found** in §8.169–§8.179 (I23). |
| 13 | In force. |

## 14. Coverage gaps (not filled)

**Inventories and source coverage:**
- I did not re-check coverage against the 17 window inventories (line counts only).
- C2 read C171–C177 partly ([I] lines only); C did not read the disclosure and file-list parts of C174–C177.

**Part B tables:**
- C, D and B give key sentences only, not every sentence; A gives one table for C6 and one for §4.3 C1.
- No reviewer gave a Part B table for §8.174 C1 ("[Int]; in direction only"), though D2 tabled one line.

**Unchecked lines:**
- THEORY-MAP L529 (counts): unchecked by D, D2 and me.
- 18 section-only R3 lines of §8.175 C1.
- §8.144 C2 inbound lines outside T10 (H), phrase-checked by me only.

**Concordance:**
- G's ambiguous tally, 19 against 23, is unreconciled.
- G and H checked no correction against its source.

**Other gaps:**
- The Professor's finding 10 (§8.105 C1 "locus to scope" against §8.40 C1 L36; §8.104.3 L76) was taken up by no reviewer.
- Role tags in §8.172–§8.179 were checked by no reviewer against the criteria, except the [Ded]s, which I checked.
- A did not read TARGET-TOC; B did not open the homes it lists; C2 did not re-run the negative search over S0362–S0368.

## 14 (task). Access deviations, weighed

| Reviewer | Deviation | Weight |
|---|---|---|
| A | directory listings of six book folders; a glob refused; an R3 output saved by the harness outside scratch | minor; disclosed; nothing relied on |
| B | glob refused; path probes; Rulebook read via a saved copy | minor |
| C | `ls` with a glob over chapter_08; read flagged lines of D's sections; harness files | minor; disclosed |
| C2 | listings of the copy root, 06-theory, manuscript and chapter_08 (names of closed files seen, not opened); `od` | minor; disclosed |
| D | opened **S0916 L80–95** and grepped it (the range SCOPE §2.4 lists under "Never"); top-level listings | disclosed. I judged F-04 on the copy and §9.10.9 alone (I43), and it stands without S0916. Sample of D's other findings re-checked on the copy and allowed sources: F-01, F-02, F-03, F-06, F-09. **None rests on S0916.** |
| D2 | **used `cmp`** on S0639/S0640 (REVIEWER-NOTE item 5 forbids it; listed among commands, not disclosed as a deviation); grepped `EXCLUDED-CORPUS.tsv` (not on its list; permission unclear); a glob; one denied command | D2-01 recomputed by me without `cmp`, and it stands. **D2-05 states that "S0916 L85–87 is the heading 'Knowledge time'". The copy does not support this (§9.10.9 cites L79, L83, L87, L1351), so the statement rests either on an undisclosed read or on an unsupported assertion.** No confirmed finding relies on it. |
| G | two glob commands | minor; disclosed |
| H | listings of the consolidation folder and the copy | minor; disclosed |
| **Me** | running `corpus_quote_check.py` on §8.176 made the tool read S0916 L87 internally. I saw only "NOT FOUND", no text. | disclosed here |

## 14a. Unhomed contributions

| Where | Source and lines | Entry? | State | Home or reason |
|---|---|---|---|---|
| Ch. 4 TODO, Ch. 5 TODO | — | no unhomed entries | — | (A, B) |
| Ch. 8 TODO T8-07 (L17) | S0361 L70–74; S0609 L50–54 | yes | **still open** | §8.165 C2 (S0627 L132), §8.166 C3 (history in form for D's record), §8.171 C1 (history as admitted, in direction, §9.20 Th1), §8.173 and §8.176 (provenance as candidate, sufficiency not placement) **bear on it but do not home it**: none states whether D keeps history and provenance as kernel concerns in S0361's sense |
| Ch. 8 TODO T8-08 (L18) | S0617 L82–84 | yes | **still open** | §8.165 C1 records "its mutability clash with Model A not shown [Int] (T8-08)"; §8.169 C1 (snapshot value object) bears; not homed |
| T8-06 (an open question of the book) | S0600 and others | yes | open question | S0622 (§8.163 C1) and S0624 (§8.164 C2, a partial candidate) added as instances |
| §8.169.2 L23 (I21) | S0634 L130–131 | no | still open (not integrated) | candidate home F13a / C1 |
| §8.175.2 (I41) | S0642 L60–62 against L86–87 | no | open | §8.175 C2 |
| §8.170 (I24) | S0635 L57–59 | no | open | §8.170 C1 |
| Reviewer coverage items (D) | S0641 item 12 (KnowledgeCore against F007's Knowledge Context); S0643 L35, L317; S0644 L74–75 | no | still open (minor) | — |
| Reviewer coverage items (D2) | S0641 derivation rule "circular unless invariants fixed independently"; S0642 L72 (procedural knowledge outside the kernel's scope); S0643 empty-kernel case | no | still open (minor) | — |
| Reviewer coverage items (C2) | S0636 F_t^A never defined; S0635 "Election E open vs valid" | no | still open (minor) | — |
| Window reviews of C169–C185 | — | — | — | no unrecorded unhomed contribution reported (grep of REVIEW-REPORT and SETTLEMENT) |

**Evidence bearing on the fork and topic records (not opened):**
- **Candidate fork, §8.175 C2:** I41 shows S0642 itself holds both readings: "a fifth formulation of the retraction question" (L60–62, the standing reading) and "distinct from … retraction" (L86–87). The source does not decide the fork. G found no defect in T03's 27 removal-by-tombstone lines.
- **Topic, §8.178:** I48 weakens the [Ded] that bears on it, since "not necessary" is not shown. I36 shows §8.173's "regime-neutral substrate" (the ∪ side) is "compatible, not neutral".
- **Fork candidate at THEORY-MAP L268:** §8.165 C1's T9-14 inconsistency stays reported and unsettled (C2-F13; C171 settlement L9). I8 corrects the clearing statement it rests near. C183 W-04 records S0644 calling it "the same question".

## 15. The Professor's findings 1–11 (HANDOVER-S0648 §4)

| # | Verdict | IDs |
|---|---|---|
| 1 premise-less [Ded] | **borne out** (residual after settlement) | I14, I39, I48, I2 (invalid step) |
| 2 "does not hold" too strong | **borne out** | I4, I5, I9, I15, I29, I39, I48, I49 |
| 3 homonyms | **borne out** | I27, I32, I22; G's §8.106 and §8.105 lines |
| 4 parallel drafts repeat defects | **in part**: propagation shown (I26 across §8.170→§8.171→§8.176; I27 to §8.176 L32); cause not decidable | I26, I27 |
| 5 W10 "independent" | **not decidable** from this review | (I18 is related) |
| 6 T9-21 misapplied | **not borne out** as a residual; no confirmed finding | — |
| 7 tool misses drops | **borne out** | §7 |
| 8 window_briefs.py | **not decidable** | — |
| 9 X-2 erratum (C183 W-13) | **not decidable**: no finding bears on it | — |
| 10 R3 on settled text | **not decidable**: not reviewed | coverage gap |
| 11 reviewer deviations | **borne out**: this consolidation repeats them | §14 |

## 16. X-2

| Window | Rows | Not consistent | Defects in edited text: caught / missed / no row | IDs |
|---|---|---|---|---|
| C169 | 12 | 0 | 0/0/0 | — |
| C170 | 9 | 0 | 0/1/0 | I2 (W-01 row read L809–815, not L816–818) |
| C171 | 8 | 0 | 0/1/0 | I8 (W-01) |
| C172 | 8 | 0 | 0/0/0 | — |
| C173 | 4 | 0 | 0/0/0 | — |
| C174 | 6 | 0 | 0/1/0 | I14 (W-02/03) |
| C175 | 6 | 0 | 0/0/0 | — |
| C176 | 6 | 0 | 0/0/1 | I26 (§8.170, no §8.144 C2 row) |
| C177 | 5 | 0 | 0/2/2 | missed: I28 (W-01), I31 (W-05); no row: I27 (W-07), I26 (W-06) |
| C178 | 4 | 0 | 0/0/0 | — |
| C179 | 5 | 0 | 0/1/1 | missed: I32 (W-05); no row: I33 (W-07) |
| C180 | 2 | 0 | 0/1/0 | I37 (W-04) |
| C181 | 4 | 0 | 0/1/1 | missed: I40 (W-02; the row itself names L76, which is §8.97.3); no row: I39 (W-09) |
| C182 | 6 | 0 | 0/2/0 | I43 (W-05, §9.10.9 row), I26 (W-05, §8.144 C2 row) |
| C183 | 3 | 0 | 0/0/0 | — |
| C184 | 4 | 0 | 0/0/1 | I48 (W-03) |
| C185 | 4 | 0 | 0/1/0 | I49 (W-04 row read L36, not the caveat at L37) |
| **Total** | **96** | **0** | **0 / 11 / 6** | |

## 17. Order of work (from STAGE-EVENTS, WINDOW-NOTES, SETTLEMENT)

| Window | Draft before step 1 | Step-2 brief after the previous settlement | Recurrence |
|---|---|---|---|
| C169–C179 | yes (draft commit, then step-1 dispatch, by stamps) | yes (each brief a few seconds to minutes after the previous settle stamp) | — |
| C180–C185 | draft commit before "inventory saved"; **no dispatch event recorded**, so dispatch order is not shown | yes | — |
| C177 | — | — | I26 and I27 reach §8.176 (C182) |
| C185 | — | — | the "strongest" ranking was restated at W-02, yet "most precise" stayed refuted by count in the same section (I49) |
| C184 | — | — | §8.178's [Ded] (I48) settled after §8.176's only-if reading (C182) without applying it |

**What the record establishes:** every draft from C170 to C185 was written while one to eight earlier windows were unsettled.

**What it cannot establish:** durations (S0622 "read" in 7 seconds is a stamp, not a reading time); whether a drafter saw an earlier settlement; whether overlap caused any recurrence.

**Other order records:** C180 records a 40-line preview before W10 (disclosed). The Professor used `cmp` in C170 and C180 (window administration).

## Concordance

| Term | Lines listed | Judged | Confirmed corrections |
|---|---|---|---|
| T01 | 100 | 100 | 1 (Idx 108 / map L267) |
| T02 | 109 | 109 | 2 (§8.106 L96; §8.105 L32) |
| T03 | 27 | 27 | 0 |
| T04 | 128 | 128 | 2 (I10; I35) |
| T05 | 107 | 107 | 1 (I45, via D) |
| T06 | 52 | 52 | 0 (pointers) |
| T07 | 165 | 165 | 1 (I27) |
| T08 | 22 | 22 | 2 (A-2; I50) |
| T09 | 167 | 167 | 1 (A-4) |
| T10 | 50 | 50 | 1 group, 17 lines (I26) |
| T11 | 39 | 39 | 1 (I36) |
| T12 | 38 | 38 | 1 group, 4 lines (I31) |
| T13 | 54 | 54 | 1 (I39) |

---

## Files opened

Abbreviations: L = lane root `docs/knowledgeos/knowlegeos_manual_theory_20261018`; F = the consolidation folder; CP = F/BOOK-UNDER-REVIEW/06-theory; RV = L/06-theory/manuscript/review.

**Commission files and reports:**
- F: REVIEWER-NOTE.md, SCOPE.md, INTEGRATION-COMMISSION.md and C3-TERMS.tsv, read whole; REPORT-A, B, C, C2, D, D2, G and H, read whole.
- L/03-methodology/REVIEWER-INSTRUCTIONS.md, read whole; RULEBOOK-v1.5.md (headings grep; L120–279).
- RV/CARRY-TO-S0622-S0646.md (whole); L/06-theory/HANDOVER-S0648.md (headings grep; §4 L40–53 only); RV/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md (whole).

**Window records (17 windows):**
- SETTLEMENT.md: X-2 sections extracted by awk; grep. Read in part: C169, C171 and C177 rows (whole section); the other 14 windows' rows.
- STAGE-EVENTS.tsv: all 17 by grep and awk; C169, C177, C180, C181 and C185 whole.
- WINDOW-NOTES.md: C170, C175, C180 and C184 (head); grep in all 17.
- REVIEW-REPORT-W1.md: grep only, all 17.
- STEP1-INVENTORY-W1.md: `wc -l` only.

**Copy (CP):**
- THEORY-MAP L95, 96, 337–353, 403, 529; CON-0145 grep.
- CONCEPT-REGISTER rows CON-0050, 0053, 0076, 0145, 0156, 0214.
- manuscript/SUMMARIES/08.SUMMARY.md L23, L355–380; manuscript/BOOK-OUTLINE.md L220.
- chapter_08: 08.00-index (L170–199, 108, 159; rows by grep); 08.99 L278–294; TODO L16–19.
- chapter_08 sections §8.163–§8.179, in part, at the lines cited above.
- chapter_08, other sections: §8.40 L36–37; §8.87 C5; §8.88 L102; §8.92 C5, L71; §8.97 (grep); §8.105 L32; §8.106 L96; §8.126 L62; §8.144 L85, L97; §8.147 L49; §8.156 (grep); inbound-line contexts by script.
- chapter_09: 09.10 (grep); 09.18 L118, L120; 09.00-index (grep).
- chapter_04: 04.00-index (grep, L3, L15); 04.01 (claims, L42–80); 04.02 L31–32; 04.03 L52–56; TODO (grep).
- chapter_05: 05.00-index (grep); 05.04 L77; TODO (grep).
- chapter_01: 01.00-index (grep); 01.14 L129.

**Corpus (CORPUS-ALLOWED.tsv head and awk lookups):**

| Source | Lines read |
|---|---|
| S0624 | L496–512, L800–820, L1002–1006, L1430–1446; grep |
| S0629 | L476–479, L502–506 |
| S0630 | L635–645 |
| S0633 | L45–80, L155–178, L392–430 |
| S0634 | L25–35, L124–135 |
| S0635 | L40–66 |
| S0636 | L150–160, L470–506 |
| S0638 | L383–405, L428–442, L748–758, L840–848; grep |
| S0639, S0640 | whole by Python count; S0639 L1–5, L20–27 |
| S0642 | L58–63, L84–88 |
| S0371 | L540–545 |
| S0027 | L34, L48, L80; grep |

- S0916: not opened by me; read internally by the quote tool (§14).
- No file in REVIEWER-NOTE item 5 was opened. Nothing in 00-access/. No git command.

## Commands and searches

- `wc -l` on instructions, reports and window files; `grep`, `sed`, `awk`, `cut` and inline `python3 -I` on the files named above, each by full path; `mkdir` of the scratch directory; a scratch `env.sh`.
- `python3 -I CP/../tmp/tools/book_search.py` (the copy's tool): "--help"; "stale, which is relational" and "relational, against superseded"; "^\*\*C3"; "stale"; "trivial case does not apply"; "kernel candidate"; "independent of no fixed weight".
- `python3 -I L/tmp/tools/inbound_citations.py --root CP --help`; then with "§8.164 C4", "§8.164 C2", "§8.165 C1", "§8.165 C2", "§8.168 C1", "§8.169 C1", "§8.170 C2", "§8.171 C1", "§8.173 C1", "§8.174 C1", "§8.175 C1", "§8.175 C2", "§8.176 C1", "§8.177 C1", "§8.178 C2", "§8.179 C1", "§8.144 C2", "§8.97 C1" and "§8.87 C5" → scratch r3.txt.
- `python3 -I L/tmp/tools/corpus_quote_check.py --help`; then the same tool on CP §8.176 → scratch quote176.txt.
- Python recount of S0639/S0640 names (no `cmp`, no `diff`).

**Scratch:**
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consINT/`, containing env.sh, span_files.txt, src.tsv, map337.txt, sum.txt, r3.txt, quote176.txt, x2_*.txt and rec_*.txt.
- No globs, no recursive search and no directory listing over book or corpus folders. Nothing in the repository was edited.
