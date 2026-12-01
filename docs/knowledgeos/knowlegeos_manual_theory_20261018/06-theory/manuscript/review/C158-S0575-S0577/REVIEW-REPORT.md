C158 REVIEW REPORT

Window reviewer W (Opus), step 2 of the C158 transition review, Rulebook v1.4. My independence is independence of process: I did not write §8.152. I am not claiming personal independence.

**Starting-context disclosure (D-T1)**

| Item given to me | Used? |
|---|---|
| Agent role prompt (independent reviewer, read-only) | Yes. It set my conduct: read-only work, the file list and the hand-back. |
| Global user CLAUDE.md | No. |
| Project CLAUDE.md and .claude/CLAUDE.md (PublicDigit, EP/EKS process, DDD/Laravel rules) | No. I did not use their DDD vocabulary to judge anything. |
| git status snapshot and recent commit subjects (including "window C157 … drafted as §8.151") | No. |
| MCP server instructions; commit attribution reminder | No. |
| Coordinator's message (step-1 saved; step-2 brief path) | Yes, only to locate the brief. |

---

## Findings

All file paths below are under `06-theory/` unless stated otherwise. "L" numbers without a source ID are §8.152 lines.

| W | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | "whose answers do not vary by who asks" (L1; C1 header L43; L46; §8.152.6 L79) | K5 holds for Q1: "one requirement whoever asks" (§9.10 L36). Q2's inputs include "a reader r **if** a read rule exists (Q6)", and its identity is (k, s, r) (§9.10 L44 and the Q2 identity line). §8.144 C3 (L111), which §8.152 cites, itself records that the calls of Q2 and Q3 carry a reader and a principal. Q6's read rule is open (OQ-25, §9.10 L94). "Do not vary" therefore holds for standing, and for Q2 only while no read rule exists. Note also: "producers' entries differ without the kernel's answer differing" (L46) is ambiguous. | Restrict the claim: "standing (Q1) does not vary by who asks (K5); Q2 would vary by reader under a read rule (Q6, OQ-25 open); D holds no participant-relative estimate." | L1, L43, L46, L79; `08.153` L47 and L56 ("as §8.152 C1"); `08.00-index` L167 |
| W-02 | high | N | "it records nothing about who could see what" (L11); "who knew what, outside D" (L49); the open question "no requirement in Req asks it" (L66) | The book already has a home for this: visibility vis(d) ⊆ ∩ vis(sᵢ) (§1.7); Q6 read visibility, a candidate capability (§9.10 L94, L163, L179); THEORY-MAP L40, "Nothing yet governs who may read (§1.17.5)"; visibility is among F13's labels (THEORY-MAP L134). Q2(k, s, r) is, in form, the book's counterpart of "the information actually available to that participant at the relevant time under … access conditions" [S0575 L1303], conditional on a read rule. The earlier-use search ("information history / scope: nothing found", WINDOW-NOTES L8) missed it, and the W10 record does not list Q6, OQ-25 or §1.17.5. | Map S0575's InformationScope and access conditions (L1271–1295) in form to Q6/§1.7, conditional on OQ-25. Route the open question to Q6, OQ-25 and §1.17.5; do not open a new one. Keep "outside D" only for a participant's epistemic state. | L1, L11, L49, L66; `08.00-index` L167; THEORY-MAP L326; `08.153` L56 |
| W-03 | high | N | The "five independent arrivals" are "one working context" (L1, L12, L56) and are listed under "does not hold" (L80) | §8.06 C1's factors are lineage, working context, model and so on; "the same day" is not among them. The five S0577 documents carry five different times (S0577 L72–79). Nothing in the draft shows a single working context; the cited S0571 L35 is outside my access, so I cannot check it. On the record, independence can be refuted but not established (§8.06 C3). The draft's own C2 body and the change log (L247) say "not shown". Listing the claim under "does not hold" turns a fault of support into a refutation (W11). | Write: "independence not shown; one programme and one day give a presumption of shared lineage (§8.06 C1)". Move the item out of §8.152.6, or keep it there only if a single working context is shown, with its evidence cited. | L1, L12, L54, L56, L80; `08.00-index` L167; THEORY-MAP L326 |
| W-04 | high | N | "Does change create a new identity?" called "open in the book" (L60), and only "two" of the never-found questions said to be addressed in the corpus | §8.121 C3 answers the question for status changes (status stays outside identity, Ded) and for entries (content-derived identity). It is open only for items across versions (T9-14), as the THEORY-MAP C97 row notes ("entry identity answers identity-through-change for entries … items stay open"). §8.121 C3 also records that S0455 asks the question (L227), so the corpus as the book has read it addresses three of S0577's four questions. | Write: "answered for entries and for status changes (§8.121 C3); open for items across versions (T9-14); three of the four are addressed in the corpus (S0455, S0530, S0564)". | L60 |
| W-05 | high | N | Omission: S0577's K-11 (knowledge primitive and unanalysable; "deepest tension", S0577 L113–116, L361) and its "most stable result", knowledge ≠ stored content (L141, L354), are not mapped | Settled homes exist: §8.147 C1 (knowledge not reduced to its ingredients, agreed in direction; S0561 on knowledge as primitive); §8.105 C2; §1.5 and §8.137 C3 ("Document ≠ Knowledge with §1.5"). | Add two C2 lines: K-11 agrees in direction with §8.147 C1 and bears on no result of D; non-reduction to stored content agrees with §1.5. | new lines in C2 |
| W-06 | normal | R | The plain-language line "its record only grows" (L9) | The settled qualification is "for identity and D's fields, not content: a tombstone drops content" (§8.142 C1; §8.151 C3 L78; §9.13 L62). C1 (L44) keeps the qualification. C1 also does not cite §8.151 C3's filtration mapping, which is the direct predecessor. | Restore the qualification in L9 and cite §8.151 C3 in L44. | L9, L44 |
| W-07 | normal | R | "One regime each … restate the corrections drawn … in the §8.151 C3" (L45) | §8.151 C3 records conditional expectation as an ill-defined homonym. It does not state that filtering is one mechanism or that the Kalman filter is a linear-Gaussian regime. | Cite §8.151 C3 for the homonym only; mark the filtering and Kalman points as agreed here. | L45 |
| W-08 | normal | R | "whose defects the §8.151 C3 records as source defects" (L52) | §8.151 C3's defect list (L80) contains none of martingale = stability, sub/supermartingale = learning/forgetting, or quadratic variation = noise. Sub/supermartingale appears only in §8.151.2 L47. §8.151.5 L102 files S0574's martingale decomposition and quadratic variation as "a regime's models". | Cite §8.151.2 L47. Record the readings of martingale and quadratic variation as S0574 slips first identified by S0575–S0576. | L52 |
| W-09 | normal | N | "Two participants with one P and different filtrations have different estimates" (L46) | The sources say so (S0575 L369 "consequently"; S0576 L808–814 "Therefore"), but it does not follow. Countermodel [Ded]: if X is independent of ℱ^A ∨ ℱ^B, then E[X\|ℱ^A] = E[X\|ℱ^B] = E[X] almost surely. | Write "can have different estimates". List the step as a source defect. | L46 |
| W-10 | normal | N | "D's own answers are one fixed function of the record" (L50) | Th1 is sufficiency given the record **and stated inputs** (§9.20 L69 ff.). Covers, θ and the identity link are unrecorded (§9.18 L58). Q1 is indexed by the parameter version u, and g1 by the rule version g and a purpose (§9.10 Q1; §9.18 L55–62). The rules are fixed but versioned; the sources' "regime" is a homonym of them (§8.143 C1). | Write: "a function of the record and stated inputs, under declared versions u and g". | L50 |
| W-11 | normal | R | The twelve-item lists "agree in part with D's kinds" (L48), with no item-by-item mapping | Precedent: C157 W-10 (§8.151 C1 L60). Unmapped items: ACCESS/INFORMATION SCOPE (→ W-02); MODEL/REGIME REFERENCE (→ u, as §8.149 C2 maps R); REFERENCE/CONTENT IDENTITY (→ §8.121 C3); and the candidates AUTHORITY (grants, A1), COMMITMENTS (§8.147 C2) and INSTITUTIONAL STATUS (§8.145 C1). Like S0572's tiers, the lists are input to F13 and D-05, so D-05 is reached as input. That contradicts WINDOW-NOTES L9 ("not reached") and is missing from §8.152.4 L67. | Map the lists item by item. Add "input to F13 and D-05". | L48, L67 |
| W-12 | normal | R | Restated or new content left unmapped | (a) S0576's Ω_D/Ω_E (L12–77, L659–709) → notation, §8.151 C1 L56, §8.143 C2. (b) The SDE as a regime (L435–477), which corrects S0574's "the correct form" (§8.151 C3 L80). (c) The Markov property testable from "reconstructible history" (S0575 L563) → §8.151 C3 L81. (d) Stopping times derived (L590–626) → §8.151.5 L102. (e) "One probability space per probabilistic regime" (L816–834) → §8.151 C3 L82. (f) The revised KnowledgeOS definition (L1366–1368), tagged in the header but never mapped → the pattern of §8.151 C1 L61. (g) The Information-History Principle's trivial case: a kernel that keeps everything meets "reconstructible" trivially (§8.143 C1). | One line each, in C1 or §8.152.5, with its home. | new lines |
| W-13 | normal | R | The zero-lens residue homed at "§8.143 C1, the preservation substrate in part" (L62) | The closer settled home is §8.143 C3, "the Zero-lens residue, in part" (S0527). The lineage of S0577's zero lens from S0527 is not recorded. | Re-home to §8.143 C3 and note the lineage. | L62 |
| W-14 | normal | N | "it has no knowledge object" (L58); "D holds no knowledge object" (L81) | The book calls its items "knowledge items" (§1.10 title). That is a homonym risk against S0577's "knowledge object" (K-4, K-7, K-9). | Qualify: the book's items are identified by governed identifier and bear standing; they are not knowledge in S0577's sense. | L58, L81 |
| W-15 | normal | N | **Role tag:** mappings of design candidates are tagged "other mappings, supporting/viewpoint" (C1 header L43; C2 header L54) | Rule (A) as applied: "the mappings of these candidates, application" (§8.142 C1 header, E-07; §8.144 C1 and C3; §8.147 C1; §8.148 C1; §8.149 C2). This covers C1's mappings of the kernel lists, KOS_core and the InformationScope, and C2's mapping of the DDD table and falsification questions. | Retag these mappings as application. | L43, L54 |
| W-16 | normal | N | **Role tag:** the three named principles are untagged (S0575 L1301–1352: Information-History; Regime-Relative Projection; Information Monotonicity / Knowledge Non-Monotonicity) | Principles proposed for KnowledgeOS are tagged application, to the adviser's design candidates (§8.148 C2, W-14; §8.151 C2, W-14). | Tag all three as application (rule (A)). | L43 |
| W-17 | normal | R | §8.152.5 lines without a home (L71, L72, L73) | §8.140.4 requires "one line each, with their home" (precedent: C157 W-17). | Add homes: L71 → §8.151.5 L98 and §8.143 C2; L72 → CON-0260 and §8.151 C1; L73 → as §8.151.5. | L71–L73 |
| W-18 | normal | N | Source defects not listed (the draft repeats "six category errors", L3, L28) | S0576 says "six" (L8), but its ordinals skip (§3 unnumbered, §4 "third", §6 "fourth"), and its tuple drops Reference (L955–968 against its own list at L582). S0577 labels K-4 "P1 ORIGINAL" (L106, L80) yet says "none is Phase 1" and "three Phase 2 conceptions" (L266, L359); its pointer "see §14" (L230) should be §10; it tags its own reduction ⟦C⟧ (L272). The draft's quote "candidate absences" (L36, L60) differs from S0577 L327, "candidate absence". | Add a source-defect line, and quote L327 exactly. | L3, L28, L36, L60 |
| W-19 | normal | N | Administration: W10 record and WINDOW-NOTES | (a) §8.151 C3 is marked "independent", yet C1's Comparison bullet relied on its draft wording and needed the R3 correction, so a dependency existed. (b) WINDOW-NOTES L5 and L10 still say "§8.151 cited as a draft"; the R3 correction is not recorded there. (c) L9 lists F22's open part as "not reached", but C1's "conditionally for standing, on CE's placement" reaches it, and D-05 is reached as input (W-11). (d) Q6, OQ-25 and §1.17.5 are missing (W-02). | Correct the notes; record the R3 step. | WINDOW-NOTES L5, L9, L10 |

**Counts.** 19 findings: 5 high, 14 normal, none critical. R = 7 (W-06, 07, 08, 11, 12, 13, 17); N = 12. Role-tag findings: 2 (W-15, W-16).

**R3 check.** C1's Comparison line (L47) matches §8.151 C3 as settled: L77 says "true for the ≪ preorder; false as 'cannot be compared at all'", and §8.151.6 L108 agrees. It holds. The densities-with-respect-to-the-sum argument is correct.

---

## Verdicts

| Claim | Verdict | Reason and scope |
|---|---|---|
| C1 information vs knowledge, in form with the record | VALIDATED | Within §8.142 C1's scope, for identity and D's fields. Plain-language wording to be fixed (W-06). |
| C1 conditional expectation, filtering and Kalman each one regime | VALIDATED | Standard results; home to be restated (W-07). |
| C1 participants outside D | PROVISIONAL | Holds for standing. "Answers do not vary by who asks" is INVALID as stated unconditionally (W-01). "Have different estimates" is INVALID as stated (W-09). |
| C1 comparison under non-absolute continuity | VALIDATED | Matches §8.151 C3. |
| C1 what the kernel keeps | VALIDATED in direction | As §8.143 C1 and §8.149 C2; item mapping missing (W-11). |
| C1 reconstruction and "who knew what" | PROVISIONAL | The visibility home is omitted (W-02). |
| C1 regime-relative projection | PROVISIONAL | "Fixed function of the record" overstated (W-10). |
| C1 capacity | VALIDATED | As agreement with the line, and input to F13 (also cite §8.145 C3). |
| C1 mathematical corrections | VALIDATED | The results hold; the home is wrong (W-08). |
| C2 no single definition; K-1 to K-11 none chosen | VALIDATED | — |
| C2 independence | Two parts | "Not shown": VALIDATED. "One working context / does not hold": PROVISIONAL, unsupported (W-03). |
| C2 factivity | VALIDATED | As §8.105 C2 and §8.89 C4. |
| C2 identity objection aimed at the estate's law | VALIDATED for D | Needs the homonym qualification (W-14). |
| C2 projection senses kept apart | VALIDATED | — |
| C2 never-found questions | PROVISIONAL | "Open in the book" is INVALID for entries and status changes (W-04). |
| C2 UNKNOWN | VALIDATED in form | Input to T9-15. |
| C2 zero lens | VALIDATED in direction | Home to be changed (W-13). |

**§8.152.3 by source:**
- S0575 → C1: PROVISIONAL (W-01, W-02, W-09, W-10).
- S0576 → C1: PROVISIONAL (its additions are unmapped, W-12).
- S0577 → C2: PROVISIONAL (W-03, W-04, W-05).

**Reconstruction (§8.152.2).** It is faithful and uses no book home, apart from the defects in W-18. "S0576 … much of it restates S0575" is defensible; my own reading is that S0576 is a parallel reply 99 seconds later, not a restatement.

---

## Coverage against my step-1 inventory

| Status | Items |
|---|---|
| COVERED | Information ≠ knowledge; monotonicity principle; loss-dependence; participants' two dimensions (information side); non-absolute continuity; martingale, sub/super and quadratic-variation corrections; Kernel substrate rule; InformationScope; the three principles (as quotes); Π^R; capacity; revised definition (in .2 only); research map; S0577 K-1 to K-11; factivity; projection senses; Knowledge Space lineage; never-found questions; zero lens; formal-law comparison |
| MISSING | K-11 mapping and "not stored content" (W-05); Ω_D/Ω_E, SDE, Markov, stopping times, one space per regime, KnowledgeOS definition (W-12); visibility / Q6 (W-02); item mapping of the kernel lists (W-11); the source defects (W-18); S0576's "capacity determines ℱ_t^A" against S0575 (minor) |
| DISTORTED | Answers by who asks (W-01); identity-through-change (W-04); independence (W-03); "record only grows" in plain language (W-06) |
| JUSTIFIABLY EXCLUDED | S0577's tables on Phase 1 and Phase 2 time (a record, §8.152.5); the model-difference dimension (D has no probability model) |

**New topic or fork.** None new. Q6/OQ-25 is reached and should be named in the W10 record and in §8.152.4.

**Lineage.** S0575 and S0576 are one line with S0572–S0573: S0575 points back to its "earlier Roberts conclusion" (L928), the subject of S0573. S0577 cites S0568 and S0569 (I confirmed both through the allowed list) and adds no support. "Nothing depends on or contradicts item 3 (ii), T9-26 or D-05" holds, except that D-05 receives input (W-11).

**Gate and pilot form.**
- WINDOW-NOTES' "7 of 25 after this window" (S0571–S0577) and the brief's "12 of 25 at generation" are consistent if the 12 includes C159's five sources.
- The pilot form is followed. STAGE-TIMES.md does not exist yet; it is generated at settlement.
- I see no project-rule influence in the draft.

## Summary
- §8.152 is sound in direction, and its R3-corrected comparison line is right.
- Five high findings. "Answers do not vary by who asks" holds only for standing (W-01). The book's visibility home (§1.7, Q6, OQ-25) is missed, and it is the nearest counterpart of S0575's Information-History Principle (W-02). "One working context / does not hold" overstates "not shown" (W-03). Identity through change is called open where §8.121 C3 answers it in part (W-04). K-11 and "not stored content" are not mapped (W-05).
- Two role-tag findings: mappings of candidates and the three principles should be application (W-15, W-16).
- `08.153` L47 and L56 inherit C1 "as §8.152 C1"; correct them with W-01 and W-02.

## Limits
- I did not open S0571, S0570 or S0574, so I could not check "S0571 L35", "S0570 L107–109" or "S0574 L182–206".
- I re-read only lines 1–30 of my saved inventory and checked its sha256 (c0d4196a…), which matches SHA256-STEP1.txt. The rest of its content was my own step-1 hand-back, held in context.
- I did not re-open S0575–S0577; their line references are checked against my step-1 reading, which I held in context.
- I did not run the quote-check tool: the copy list does not include the sources, and the brief bars running tools outside a scratch copy. I checked all 12 anchored quotes and about 40 unanchored ones by hand.
- I did not run the K9 similarity tool: it needs corpus files that are not on the copy list.

## Files opened
- `06-theory/manuscript/review/C158-S0575-S0577/`: BRIEF-W-STEP2.md; STEP1-INVENTORY.md (L1–30, plus sha256sum); SHA256-STEP1.txt; W10-DEPENDENCY.md; WINDOW-NOTES.md; CHECK-REPORT.md; STAGE-EVENTS.tsv; COPY-LIST-STEP2.txt (grep and sed). STAGE-TIMES.md is absent.
- `03-methodology/REVIEWER-INSTRUCTIONS.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md` (read in step 1, held in context).
- `chapter_08`:
  - 08.152 (whole), 08.151 (whole);
  - 08.142 (L1–12, L69–86), 08.143 (L1–12, L55–100), 08.144 (L1, header lines, L40–50, L102–130);
  - 08.147, 08.148 (claim headers);
  - 08.149 (L41–58), 08.150 (L48–62);
  - 08.137 (L97–110), 08.121 (L97–108), 08.105 (L37–48), 08.06 (L32–40);
  - 08.131, 08.89 (claim headers);
  - 08.00-index and 08.99-change-log (grep);
  - 08.153 (L47, 56, 59, 62).
- `chapter_09`: 09.10 (L30–60, grep for Q6); 09.20 (grep).
- `chapter_01`: 01.07 (L1–12); 01.10 (L1–8).
- THEORY-MAP.md (grep; L36–42, L320–328); CONCEPT-REGISTER.tsv (grep); RESEARCH-PURPOSE.md (grep, no hit).
- CORPUS-ALLOWED.tsv (fixed-string grep only, for S0568, S0569, S0570, S0571, S0578).

## Commands run
- `wc`, `sha256sum` and `cat` on the review-folder files.
- `cat -n` of 08.152.
- `sed` and `grep` on the named book files, each named by full path.
- `grep` on the copy list.
- Copied the 321 copy-list files to scratch with the brief's while-read loop, then ran `find $SCR -type f | wc -l` on the scratch copy. This was a file count only, with no content read; I disclose it as a listing over a copy of book files.
- On the scratch copy:
  - `register_home_check.py` (R1: 0 flags);
  - `undefined_terms.py --no-corpus --scope 08.152` (R2: 15 tier-D terms in scope, none needing a definition; "vary" is tied to W-01);
  - `mechanical_checks.py --files 08.152` (53 resolved, 0 unresolved);
  - `inbound_citations.py --help`, then `inbound_citations.py --root … "§8.152 C1" "§8.152 C2"`.
- Scratch file written: `c158-w-r2.txt` (R2 output).
- No git history, no globs and no recursive search of the repository. Nothing in the repository was edited, and no corpus text was sent outside.
