C179 REVIEW REPORT

Window reviewer W (Opus), window C179, §8.173 (draft) on S0638. Transition review, step 2. Independence here is process independence (a separate session that was blind at step 1), not a separate person or model family.

**Starting-context disclosure (D-T1).**
- **Instruction files:** user-global CLAUDE.md; project CLAUDE.md (PublicDigit); project .claude/CLAUDE.md (engineering process, EKS, editing policy, checklists). Not used.
- **Repository state:** a git status snapshot was shown (branch election-flow-updated). Not used.
- **Recent commit subjects shown:** fe2a0c68b, 721edd7a3 (C179 draft), 81bcfcbe3, 9e65e371b (C174 settled), fe7a8bb28. Not relied on. I mention them only beside W-16, and no finding rests on commit order.
- **Other injected text:** the reviewer system prompt and the coordinator's messages (used, as the commission); an attribution reminder and MCP instructions (not used).

**Inventory check.** STEP1-INVENTORY-W1.md has sha256 37ac1f51…8111, which equals SHA256-STEP1-W1.txt. I re-read it first.

**Disclosed deviation.** One command contained a glob (`08.89-*.md`). It was refused before it ran, and I repeated it with full names. No finding rests on it.

## 1. Assessment
- **Reliable:** the core reading holds. A participant's knowledge has no counterpart in D, and (B) is not shown independent.
- **Not reliable as drafted:** the mapping of conflicting reports, the agreement given to the removal test, one "does not hold" entry, and six settled homes are missed.
- **Largest risk:** §8.173 agrees (i) with a removal test whose requirement, reconstructing a participant's epistemic state, §8.173 itself places outside D. The test is then ill-posed over D, and circular for E.

## 2. Findings

| W | Sev | Type | R/N | §10 class | Claim | Evidence | Correction | R3 |
|---|---|---|---|---|---|---|---|---|
| 01 | high | omission | R | missed home | C1; .2 | Six settled homes are not cited for S0638 content (see the list after this table). §8.168 was already settled when the draft was written (L3); §8.170 and §8.171 settled later, under W9. | Map each item to its home, with the home's qualifier. Update L3. | n/a (additions) |
| 02 | high | defect | N | home misapplied | C1 episode (L28); header; index; map | "a contradiction between entries gives U with its reason (§9.15 G6)". G6 (§9.15 L68) is a guarantee about CE*. Settled §8.143 C2 says "contradiction gives U only in the authority record (§8.35 C4) or where liveness is itself U". The other premise is also unstated: "3.69" against "3.70" are rival values, and they form the contested class (§9.18 L67) only if each report is recorded as evidence about one item, with refutation polarity for the rival value. | Drop G6. Read conflicting reports as contested, conditional on that recording premise; U only where liveness is U (§8.143 C2). | THEORY-MAP L347; index L188: correct |
| 03 | high | defect | N | other (missing premise) | C1 removal (i) "agreed" | S0638's requirement is "Reconstruct(E_t)", S_{≤t}→E_t^{A,R} (L343–388). §8.173 L27 puts that state outside D. So over D the full substrate already fails the requirement, and every removal "fails": the test is ill-posed. The requirement also names E, so the removal of E is circular (§8.153 C1; §8.168 C1). The home §8.143 C1 gives only "in form", and only for questions D answers. | (i) becomes "in form, for questions D answers (who, what, when, what evidence); for a participant's epistemic state, ill-posed over D". State the premise that the requirement is satisfiable by the full substrate. | map; index: correct |
| 04 | high | defect | N | other (stronger than evidence) | .6 entry 2; .1(3) | "That reconstruction succeeding without X shows X is not needed … not where substitutes exist". Success without X **does** show X is not necessary, relative to the rest kept. What fails is "X ∉ Kernel": X may lie in another minimal kernel (T9-04), and per-element exclusions, combined, can fail (§9.19 T9 (i)). .1(3) "shows nothing is needed" errs the same way. | Restate: "that success without X places X outside the kernel, or licenses excluding each such X together". | .6 is local; map; index |
| 05 | normal | omission | R | home misapplied or source narrowed | C1 "(A)'s seven classes keep placement apart … (B)'s two outcomes do not"; .6 entry 1 | (A) also reads removal as placement: "provenance becomes a strong Kernel candidate" (L391) and "Θ ∉ Kernel" (L404). This is the reading settled at §8.143.5 for S0526 L613. (B) also keeps "derived" and "regime-specific" apart (L851–855). | Attribute the placement reading to (A) §9 and to (B). Cite §8.143.5 and §8.139 C2. Record (B)'s three classes. | — |
| 06 | normal | defect | N | dropped qualifier | C1 L28, L29, L27 | "the kernel decides standing, not truth": §8.143 C1 makes standing conditional on CE's placement (F22). L29 records the class divergence only. L27's "as the record stood at a cut s" drops §8.143 C1's "given inputs accepted by a recorded step (T10-11)". | Carry "conditionally on CE's placement" and "given inputs … (T10-11)". | — |
| 07 | normal | defect | N | other (reconstruction) | .2 Across; .1(4); C1 (B) | Across says "(B) … adds nothing to it but the list of what is undefined". This contradicts C1 (its in/out rule narrows (A)) and .6 (B L846), and omits (B)'s reframing from storage to preservation (L700–710). (B) L752–754 says (A) "identifies" ValidAt/CurrentAt/CompleteRelativeTo; (A) names none of them. So "its list … agrees" overstates. | Restate Across and .1(4). Record the misattribution as a source tension. | — |
| 08 | normal | defect | N | other (source fidelity) | .2 (B) | "ten items it gets right (L578–676)": §1.1–§1.8 is eight items. Ten is the number of rows in the verdict table (L866–875). | Change to "eight". | — |
| 09 | normal | defect | N | other (quote) | C1 L28, L30 | "What A believed at 11:30" is in quotation marks but is not in the source, which asks about knowledge (L126, L131, L139). The §9.19 T9 (i) quotation splices two sentences and drops the modal: the home says "can be empty … then finds", and §9.19 L36 says "can find". | Remove the quotation marks; restore "can". | — |
| 10 | normal | defect | N | home misapplied | header; C1 L27 | "standing and class at a valid time and cut". Q4 takes (k, s, g) and has no valid time (§9.10 L66–72). Q1 asks current authority, read as standing (Int). | "standing at a valid time and cut; class at a cut". | map; index |
| 11 | normal | defect | N | dropped qualifier | C1 header; index; map | "its placement and negative readings not holding where substitutes exist". The failure of the placement reading does not depend on substitutes. The index and map drop "not yet adopted" (RESEARCH-PURPOSE tests). | Split the two readings; carry "not yet adopted". | map; index |
| 12 | normal | defect | N | home misapplied | C1 (iii); .6 | §9.19 T9 is stated for mechanisms of a finite pool (B with K1). Here it is applied to elements of a substrate without stating the premise: kernels are minimal subsets meeting a monotone requirement. | Add the premise, or mark it "in form". | — |
| 13 | normal | defect | N | other (role) | C1 roles; .5 | The episode is tagged "application" in C1 and "supporting/example" in .5. The [Ded] is tagged "no sub-type fits", but it is an instance of §9.19 T9 (i) and of RESEARCH-PURPOSE, so "example" fits (rule (A), replacement). | Episode: supporting/example. [Ded]: supporting/example. | — |
| 14 | normal | omission | N | other (lineage understated) | C1; .2 | (A) works on "the current tuple" (L1) and "our current model" (L557), which is the Phase 2 ten-part tuple (§8.171 C1). "Independent researcher" is the reply's self-description. (B) repeats the form of S0636 (B), "fully and emphatically" (§8.171 C2). | Add (A): not shown independent of the S0613–S0636 line, a presumption of shared lineage (§8.170 C2; §8.168). | — |
| 15 | normal | omission | N | other (extraction item missing) | .2 tensions | Four source tensions are missing: two chains (L13–24 against L88–98); O is absent from "ΔD≠ΔF≠ΔE≠ΔK", and a chain of ≠ is not transitive; the regime lists give 4 (L196–214), 6 with no evidential (Track D, L468–475) and 3 (L834–837); E indexed by regime (L353) against E_t^A (L79). | Add them to .2. | — |
| 16 | normal | defect | — | other (administration) | W10; WINDOW-NOTES | W10 L3 says "C174 (§8.168) is in step 2". The draft L3 says §8.168 is settled, and WINDOW-NOTES says C175 is in step 2. T9-04 and F22 (via standing) were reached and are not in W10. F22 constrains the draft (W-06). T10-11 and F13a are input only, as W10 allowed. | Record this in the settlement. | — |
| 17 | normal | defect | — | other (X-2) | C178 settlement row W-01 | S0611 L45 reads "**Hypothesis:** The Kernel is a domain boundary, not a component". The row's entry "as stated" omits the source's own label, and §8.172 L31 treats it as a statement about the kernel. | Record the label in the row; check §8.172 L31. | §8.172 L31 (reassess) |

**W-01, the six missed homes:**
- ΔD≠ΔF≠ΔE≠ΔK (L100–106): §8.170 C1, "world, information and knowledge change apart, agreed in direction, knowledge change with no counterpart in D".
- Measure theory "problem first" (L228–278): §8.170 C2 and §8.152 C1. This is absent from C1 entirely.
- The tuple as a "candidate model to falsify" (L282–290): §8.171 C1.
- Θ derived by comparing E_t and E_{t+1} (L310–318): §8.171 C1 [Ded, in D], "in form for standing and class … not for trigger or rationale".
- `Knows` primitive (L224, L509): §8.168 C2, "`Knows` open, agreed".
- The a priori Kernel "Identity, History, Provenance and Boundary" (L377–381): §8.168 C1. "Obsolete vs false" (L440) belongs with CON-0156 at §8.170 C1.

**Counts:** R 3 (W-01, W-05, plus the restatement part of W-11); N 12; administration and X-2 2. Highs 4 (W-01–W-04). Role-tag findings: 1 (W-13).

## 3. Concept verdicts
No new concept is claimed, and none is found. Verdicts per part of C1:
- **No counterpart in D for what a participant could know:** VALIDATED (§8.143 C2; §8.152 C1).
- **Episode in form for acts and evidence:** PROVISIONAL (W-02).
- **Regimes:** the institutional regime in form, and the evidential threshold with no counterpart (§8.93 C3 L63), VALIDATED. "Logical outside D" PROVISIONAL: §8.153 C1 places measure and probability outside D, not derivation from a knowledge base.
- **Removal test (i):** PROVISIONAL (W-03).
- **Removal test (ii):** VALIDATED conditional on RESEARCH-PURPOSE's separation of the tests, which is not yet adopted. The recorded rival (Kernel := whatever reconstruction needs) keeps this definitional.
- **Removal test (iii):** VALIDATED for placement and for joint exclusion. INVALID as worded in .6 entry 2 (W-04).
- **Regime-neutral substrate in direction:** VALIDATED. The [Int] "evidence for those two" is PROVISIONAL: two regimes running shows the substrate is compatible with them, not that it is neutral.
- **(B) not shown independent; no act shown:** VALIDATED.
- **C1 as a whole:** PROVISIONAL until W-01 to W-06 are settled.

**Challenge records:**
- Counterexample to (iii): adequate for joint exclusion; inadequate as support for .6 entry 2.
- Rival to (ii): adequate.
- Falsifier for "no counterpart": adequate (I checked the kinds admitted and not admitted, §9.13 L52).
- Missing: no challenge was recorded for the premise behind "contested" or for the satisfiability of (i).

**Proof-step table for [Ded] (iii):**
1. Kernels are the minimal subsets K ⊆ S meeting R, with R monotone. Justification: a premise, unstated in §8.173 (W-12); the analogue is §9.19 T9.
2. Substitutes X and Y: R(S∖X), R(S∖Y), ¬R(S∖{X,Y}). Justification: the assumed case.
3. Neither X nor Y is necessary. Follows from step 2 by the definition of necessity (RESEARCH-PURPOSE test 1).
4. "Succeeds ⇒ ∉ Kernel", applied to both, gives K ⊆ S∖{X,Y}, which fails R. Follows from steps 2 and 3.
5. The negative rule fails for placement and joint exclusion, not for necessity. Follows from steps 3 and 4.

Judgement: valid for the body text; .6 overstates it (W-04).

## 4. Coverage (against the inventory)
| Item | Mark |
|---|---|
| 1 central question | COVERED |
| 2 two chains | MISSING (W-15) |
| 3 independence of the changes | COVERED; home missed (W-01); notation MISSING (W-15) |
| 4 substrate map | COVERED; E indexed by regime MISSING |
| 5 four regimes | COVERED; the homonym P MISSING |
| 6 removal test | COVERED; DISTORTED for (A) L391 (W-05) |
| 7 tuple and derivability tests | MISSING in the claims (W-01) |
| 8 episode | COVERED; "obsolete vs false" MISSING |
| 9 conflict episode | COVERED, mapping defective (W-02) |
| 10 measure theory | MISSING in the claims (W-01) |
| 11 tracks | COVERED as a record; regime-list conflict MISSING |
| 12 deferral | COVERED |
| 13 (B)'s additions | DISTORTED (W-07) |
| 14 (B) substrate without provenance | MISSING (minor) |
| 15 a priori kernel | MISSING (W-01) |

- **Restatement calls:** none were made; the section records no restatements, although six items are restatements with settled homes (W-01).
- **Unhomed contributions:** none found. "No unhomed contribution" holds, because every missed item has a home.
- **New topic or fork:** none. T9-04, T10-11 and F13a, plus F22 (W-16), cover what the section reaches.

## 5. Next steps (in dependency order)
1. W-03: restate (i), stating the premise that the requirement is satisfiable. Done when (i) reads "in form, for D's questions".
2. W-02: drop G6 and state the recording premise. Done when C1, the index and the map all match §8.143 C2.
3. W-04 and W-05: restate .6, and cite §8.143.5 and §8.139 C2.
4. W-01: add the six homes with their qualifiers, and update L3.
5. W-06, W-10 and W-11: carry the qualifiers in the header, index and map.
6. W-07 to W-09 and W-12 to W-15: the editorial and extraction fixes.
7. W-16 and W-17 into the settlement records.

No question for the Principal.

## 6. Limits
- I did not run R1, the M check or QC myself; I relied on CHECK-REPORT.md for them. R3 I ran on the scratch copy.
- I did not open S0639 or S0640, and I did not verify the gate count.
- From §9.13, §9.15 and §9.19, and from §8.06, §8.89, §8.93, §8.128, §8.142, §8.152, §8.153, §8.161, §8.164, §8.168, §8.170, §8.171, §8.156, §8.157 and §8.158, I read only the cited claims and lines. §8.143, the window files, the settlements and S0638 I read whole.
- The STAGE-EVENTS stamps (reading 10:49:11 to 10:50:07) are write times, not durations. I infer nothing from them.

---

## Appendix

**Part B (C1, the only qualified claim).** The header's qualifiers are: in form; in part; in direction; not yet adopted; not shown independent.

| Body sentence | Mark |
|---|---|
| L27 "No counterpart; an agent's state." | inside |
| L27 "changing independently is in direction with information kept from knowledge (§8.152 C1)" | inside (but home missed, W-01) |
| L27 "D answers Q1 … as the record stood at a cut s" | **outside** (T10-11 dropped, W-06) |
| L28 "D does not resolve them; it keeps them visible" | inside |
| L28 "a contradiction between entries gives U with its reason (§9.15 G6)" | **outside** (W-02) |
| L28 "In form for recorded acts and evidence; A's state outside D." | inside |
| L28 "no, the kernel decides standing, not truth" | **outside** (W-06) |
| L29 institutional "in form"; evidential "no counterpart"; "In part." | inside |
| L29 "the class computed in the kernel the divergence there" | **outside** (standing conditional dropped) |
| L30 "(i) agreed" | **outside** (the home and the header give "in form", W-03) |
| L30 "(ii) and (iii) not holding as stated"; "RESEARCH-PURPOSE L49–53, not yet adopted" | inside |
| L31 "In direction; the minimum not shown unique (T9-04)." | inside |
| L32 "in direction with necessity before membership (RESEARCH-PURPOSE)" | **outside** ("not yet adopted" dropped) |
| L33 "Not shown independent; no act shown." | inside |
| L33 "Its list … agrees" | **outside** in fidelity (W-07) |
| Index L188 and map L347, checked by hand first | "not yet adopted" dropped; the scope of "where substitutes exist" misattached (W-11); "contested or U" (W-02) |

Part A flags: none to dispose of (QC found 1 qualified claim and 0 flags). The tool found 0 of the 7 drops I found by hand.

**R2, tier D (27 terms).**
- *Ordinary words, no definition needed:* rightly, week, take, plain, agree, agreeing, small, someone, particular, moment, whatever, coincide, sees, rebuild, rebuilding.
- *Explained by their source or by a cited home:* "legitimately" and "regime-neutral" are source terms, given in quotation and explained by §8.142 C1. "Knew", "know" and "believe" are source words or ordinary words. The book defines no knowledge (§8.137 C3), and "believe" should not replace the source's "knew" (W-09). "Endorsement" is ordinary and is used 14 times in the book.
- *Defined, or carrying a rulebook sense:* "necessity" is defined by RESEARCH-PURPOSE test 1. "Falsifier" is Rulebook §2 step 2. "Device" is a role in the role criteria. "Substitute", "substitutable" and "removable" take their meaning from §9.19 T9 for mechanisms only. For elements of a substrate they are undefined (W-12).

**X-2.**
- C178 rows: W-02 (§8.157 C3 L48) is consistent. W-05 (CON-0211) is consistent. W-07 (§8.156 C1 L28; §8.157 C1 L31) is consistent, and I verified it at the homes. W-01 is the finding W-17.
- C175–C177: no row cites a home that §8.173 also cites.

**Settled changes since the draft.**
- §8.173 cites none of §8.169–§8.172, so no citation of them is broken; L3 is stale.
- §8.170 C1–C2 and §8.171 C1–C2 bear on §8.173's verdicts as missed homes (W-01). Their verdicts agree with §8.173's directions. Nothing contradicts them.

**R3 output (`inbound_citations.py --root <scratch> "§8.173 C1" "§8.173"`).**
- §8.178 L3, a section mention in a draft, administrative: unaffected.
- THEORY-MAP L347: to be corrected (W-02, W-03, W-10, W-11).
- Index L188 is not detected by the tool and is corrected likewise.

**Further note.** "Logical regime outside D (§8.153 C1)" is a weak home: §8.153 C1 places measure, metric and probability outside D, not derivation. The nearer home is §8.147 C3 (inferential relations have no kind).

**Files opened.** All paths are under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.
- `.../review/C179-S0638/`: BRIEF-W1-STEP2.md, STEP1-INVENTORY-W1.md, SHA256-STEP1-W1.txt, W10-DEPENDENCY.md, WINDOW-NOTES.md, CHECK-REPORT.md, STAGE-EVENTS.tsv, COPY-LIST-STEP2.txt.
- `03-methodology/`: REVIEWER-INSTRUCTIONS.md and RULEBOOK-v1.5.md (read at step 1, within this conversation).
- Settlements: `review/C175-S0634/`, `C176-S0635/`, `C177-S0636/` and `C178-S0637/SETTLEMENT.md`.
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- **Read whole:** chapter_08/08.173-…md and 08.143-…md.
- **Read in part** (headers, the cited claims and the cited lines):
  - Ch. 8: 08.06, 08.89 (C3–C4), 08.93 (C3), 08.128 (.3), 08.142, 08.152, 08.153 (C1), 08.156 (C1), 08.157 (C1, C3), 08.158 (L26), 08.161, 08.164, 08.168, 08.170, 08.171, 08.172; 08.00-index.md (row 188); 08.99-change-log.md (grep, no row); TODO.md (whole).
  - Ch. 9: 09.10 (Q1, Q4), 09.13 (L45–52, grep), 09.15 (L55–70), 09.18 (L36, L111, grep "contested"), 09.19 (grep T9).
- RESEARCH-PURPOSE.md L40–60; THEORY-MAP.md L1–12 plus grep lines; CONCEPT-REGISTER.tsv (the CON-0211 row; grep "zero lens").
- tmp/tools/inbound_citations.py (header).
- S0638 (a script read, whole); S0611 L45 only, located through CORPUS-ALLOWED.tsv (a fixed grep for S0611).

**Commands run.**
- sha256sum and wc on the window files; `cat -n` of §8.173 and §8.143; grep, sed and cut on the named section files only.
- One refused command with a glob (disclosed above). Three ugrep regex errors, which produced no output and were rerun in a simpler form.
- A python script for the quote check of §8.173 against S0638, saved as …/scratchpad/c179-w-quotes.py. **Deviation:** this name does not follow the brief's `c179-w-*.txt` pattern for scratch files.
- A python search for "hypothes" in §8.172.
- The copy of the 349 files on COPY-LIST-STEP2.txt, one at a time, to …/scratchpad/c179-w-copy; then `inbound_citations.py --root` on that copy.

No git history, no recursive search and no outside service were used, and I edited no repository file.
