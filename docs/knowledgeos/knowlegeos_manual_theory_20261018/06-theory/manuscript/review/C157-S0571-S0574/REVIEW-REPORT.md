C157 REVIEW REPORT

Window W, §8.151 (draft), S0571–S0574. Transition review, step 2. Reviewer: Opus, read-only. This is process independence: I wrote the step-1 inventory before I saw any of the Professor's work. It is not personal independence.

## 0. Starting-context disclosure (D-T1)

| Item | Used? |
|---|---|
| Global user CLAUDE.md (SDK notes) | Not used |
| Project CLAUDE.md and .claude/CLAUDE.md (PublicDigit, EP/DDD loop, freeze, editing policy) | Not used for content. The rule to keep facts apart from interpretation is also in the brief, which governs here. |
| Agent system prompt (reviewer role, read-only limits) | Used for conduct and access |
| Git status snapshot; recent commit subjects (including "consolidation S0528–S0570 settled…") | Not used. Book state was read from disk only. |
| Attribution reminder; MCP server instructions | Not used |
| Coordinator's message (inventory saved; step-2 brief path) | Used to locate the brief |

I re-read my saved inventory first. Its sha256 is 1b17d378…1d40, which matches SHA256-STEP1.txt.

## 1. Findings

There are no critical findings. Nine are high (W-01 to W-08 and W-10). R3 lines for every correction to §8.151: `08.00-index.md` L166, `08.99-change-log.md` L246, `THEORY-MAP.md` L325. `inbound_citations.py` finds the last two as section-only citations; it does not detect the index row.

| W | Sev | R/N | Claim | Evidence | Correction |
|---|---|---|---|---|---|
| 01 | high | N | C1, transitions: the six types (S0572 L407–427) mapped to §8.148 C2 and CON-0156 "only in direction"; earlier-use search says "transition kinds (nothing found)" | §8.144 C1 is the settled home for the same operations, from S0528's AGM material in the same line: expansion is an append; revision is a revocation plus an adoption, or a refuting entry; contraction is a revocation or an ewdr; the supersession link has no kind (T9-21); storage removal is not contraction, and this is open for the class (T9-13); "Change type has no field". A stored transition record (from, to, type, reason) diverges in form (§8.131 C1; §8.144 C1, "State-transition event"). | Map each type through §8.144 C1. Restate "agreed in direction for what is stored" as "stored transition records a divergence in form; type and reason have no field (D-05)". Name T9-13 and T9-21 as reached, not decided. |
| 02 | high | N | C1: SUPERSEDE meets "supersession (CON-0156)" | CON-0156's basis says its "superseded" "is a homonym of I-7's link (§8.10 C2)". A SUPERSEDE transition is I-7's link: required and not admitted (T9-21; §8.144 C1; §8.148 C3). | Replace CON-0156 with I-7 / T9-21 (open). Record the homonym. |
| 03 | high | N | C1, 8.151.1 item 1 and 8.151.6: NOT_COMPUTABLE "no counterpart … D's answers are computed (§9.20 Th1)" | §9.10 L37: after a recorded loss the Q1 answer "is U with the loss named". Th1's scope excludes O1's kinds outside D, and covers Q3 only in part. Q1 at a past cut needs covers as it then stood, which is not versioned (§9.20 L64; T10-11). So the book does have the case, and it renders it as U with a cause. | Restate as: "NOT_COMPUTABLE has no status of its own; the not-computable case occurs (a recorded loss; a past cut without versioned covers) and is shown as U with the loss named (§9.10 L37); T10-11 open". Delete the 8.151.6 line, or reword it the same way. |
| 04 | high | N | C2: measurement equivalence ≠ identity, "in direction for items and entries" | §8.141 C2: a divergence for evidence entries and, by extension, acts, because every entry's identity is content-derived (§9.18 L91; §9.16 L93), "the 'same attributes' identity the source rejects". §8.121 C3 agrees with this. | Restate as: "in direction for items; for entries, identity is the finest content relation (a divergence, §8.141 C2); a coarser regime equivalence does not merge entries". |
| 05 | high | N | C3 [Ded] and 8.151.6: "incomparable" refuted because both measures have densities with respect to P_A+P_B | S0574 L99 uses "incomparable" in the order sense: "P_A ≪ P_B or P_B ≪ P_A or neither (incomparable)". Absolute continuity is a preorder, so incomparability in it is true. The [Ded] refutes another sense (no common basis for comparison). 8.151.2 quotes L105 and omits L99. | Restate as: "true for the ≪ preorder (L99); false if read as 'cannot be compared at all' (common dominating measure)". Remove it from 8.151.6, or qualify it there. Add L99 to 8.151.2. |
| 06 | high | R | C3: "the record is append-only while answers are not (§8.143 C1; §8.142 C1)"; C1: "a record that grows" | Both homes carry "for identity and D's fields" (§8.142 C1; §8.143 C1, consolidation S0503–S0527 G). A tombstone drops content (§9.13 L62). Separately, "knowledge only increases" is definitional for a filtration, as an information ordering. Withdrawal (§8.148 C2) changes answers, not information, so it does not refute that. The book's real counterexample is the loss of content under a tombstone. | Add the qualifier in both places. Restate the refutation as: "the identification of knowledge with ℱ_t fails: answers are non-monotone (§8.148 C2), and the record's content is not monotone under removal (§9.13 L62)". |
| 07 | high | N | C1: VALID-0 against UNKNOWN "in form" with absence/unknown/false (§8.148 C1) and "absence as evidence" (§8.135 C1); UNKNOWN "in form with U (§9.20 Th1)" | §8.135 C1: absence as evidence has **no kernel counterpart**; its condition is T9-15 input. §8.143 C2: "not observed" and "insufficient evidence" match "not attested" only for zero evidence; only "not derivable under regime" matches U. S0572's UNKNOWN (not known, L95) means unmeasured, not g1's forced-undetermined U. U's home is §9.18 L70, not Th1. | Restate as: "VALID-0 and UNKNOWN both fall under 'not attested'; their split is T9-15's examined/never-examined, open; UNKNOWN in form with U only where the alternatives are named". |
| 08 | high | N | C2 [Ded] (b): a two-label valuation "admits any relabelling … nominal", so "Truth — Absolute scale" does not follow | The claim is true only for bare labels. If the relational system includes ∧ (or ∧, ∨, ¬), the only automorphism of {F,T} is the identity: the swap maps ∧ to ∨. Under the scale definitions S0573 reports, that is an absolute scale. | Restate as: "holds for the bare-label structure; with the connectives as relations the absolute label is defensible; S0573's point (fixed labels alone do not suffice, L967–981) stands". |
| 09 | normal | N | C1: the four transition kinds "no counterpart as kinds" | Institutional transitions are in form with acts under grants: "X counts as Y in C" in form with adoption and grant issuance (§8.145 C1). Representation transitions are appends (§8.144 C1; Th1 step 7). Epistemic transitions per agent have no field (§8.144 C3). World transitions are outside D (§8.89 C4). | Map kind by kind. |
| 10 | high | N | C1 header tags "S0572's kernel tiers, application" | No bullet maps them (S0572 L518–562, L955–1006). The precedent is §8.148 C1 / §8.149 C2: candidate lists are mapped item by item, as F13/D-05 input. | Add the mapping: Identity in part (entry identity content-derived; item governed); Participant → actor or producer (F9, F12); Context/Boundary → scope x; Provenance → actor or producer (G7); Reference → item; Typed relation → no kind (§8.147 C3); Transition → append, not a field (§8.144 C1). Input to F13 and D-05. |
| 11 | normal | N | C2 [Ded]: the invariant is "met vacuously by D" | Proof-step check below: premise missing. CE* orders acts by act time and cuts are positional (§9.20 Th4). These are order comparisons, admissible on ordinal or interval scales. The invariant therefore holds non-vacuously. The trivial-case home is cited as "Rulebook v1.4 §4", the pattern D2-04 removed at §8.150; the book's own homes are §8.137 C3 and §8.140 AG7. | Change "vacuously" to "met: D's only comparisons are orders of act time and position, admissible (Th4)". Re-home the trivial case. Correct the map and index rows. |
| 12 | normal | N | C2 [Ded] (a): d′ = d/(1+d) "is not a positive multiple of d" | It fails when d takes only one non-zero value (a discrete metric gives d′ = d/2). The conclusion still holds by another witness, e.g. min(d,1) on ℝ. | Add "for a metric with at least two distinct non-zero values". |
| 13 | normal | R | C1: NOT_APPLICABLE in form with §2.8.6 and "CON-0198's level (b) as restated (§8.12 C6)" | CON-0198 is INVALID; level (b) is CON-0201 (PROVISIONAL). §8.148 C1 and §8.141 C1 settle "not applicable" as "in form only, a divergence in part"; this qualifier was dropped. §2.8.6 requires "not applicable" to be a governed property of the subject kind, not declarable by an author (L171); S0572 does not say who declares it. | Cite CON-0201. Restore "a divergence in part". Note the governed-property condition. |
| 14 | normal (role) | N | Role tags, four objects | (i) S0572's KnowledgeOS definition (L680) is tagged supporting/viewpoint, while S0574's is tagged application; the precedent (§8.148.5; §8.149 C3) makes KnowledgeOS/Kernel definitions design candidates, so application. (ii) S0572's MeasurementResult (Value, Status) and its "Truth-assessment … records" kernel change are adviser design candidates but are left untagged ("other mappings"); they are application under rule (A). (iii) The "Measurement Meaningfulness Invariant" ("Kernel invariant", L171–177) and the Measurement Preconditions Principle are untagged, while Scale-Safety is tagged application; they are application by parity. (iv) The research plans (S0572 episodes, S0573 studies) are tagged record in the headers but have no one-line entries in 8.151.5 (§8.128.3; C138 W-17). | Retag (i)–(iii). Add lines for (iv). |
| 15 | normal | R | C1: the non-redundant work test is "a removal test … in form, as recorded (§8.139 C2)" | S0572 L1004 asks whether a primitive "cannot be reconstructed from the other preserved structures". That is non-derivability, i.e. independence and minimality of primitives, which §8.139's title also maps ("independence results"). Lineage: S0511 → S0526 → S0572, one line (§8.143 lineage, W-06). | Add the independence reading and the lineage. |
| 16 | normal | N | C3 header: "a divergence … from the source itself" | The body cites S0572 L37, not S0574. S0574 never states "store the substrate". | Change to "from the line's principle (S0572 L37)". |
| 17 | normal | R | 8.151.5: four of six lines carry no home | Settled homes exist: S0572 density/continuity → §8.150.5 (S0568's density and continuity equation, with "divergence needs geometry"); information measures → §8.141 C1 / §8.136 C3; gates → §8.126 C1. | Add the homes (§8.140.4 rule). |
| 18 | normal | N | Omissions against the inventory | S0574's "the correct form" SDE (L390–396) contradicts S0572 L314 and S0574 L221: not mapped. S0573's "transition ≠ quantified magnitude" (L554–572) is not mapped; it agrees with Th3 and with "change type has no field". S0574 defects are unlisted: "µ_t stabilizes" (L285), sub/supermartingale read as learning/forgetting (L190–192), Brownian recurrence 1-D only (L213). Source defects S0571 (root breakdowns sum to 98) and S0572 (State inside Π while K is "represented by" Π, L747, L886–896) are unlisted. | Add the SDE contradiction and S0573 L554–572 to C2/C3. List the defects. |
| 19 | normal | — | W10 / WINDOW-NOTES: T9-21, T9-13, T10-11, F13, D-05 "not reached" / "not affected" | All five are reached as input once W-01, W-03 and W-10 are corrected. None is decided, and no draft claim waits on them. W10's "independent" judgements still hold. | Record them as reached, in prose. |
| 20 | normal | — | Administration | STAGE-EVENTS has no drafting boundary: the last read closes at 17:53:20, the inventory is saved at 17:55:11 and the CHECK-REPORT is generated at 17:57:34 (K5 asks for drafting start and end). WINDOW-NOTES' claim that nothing was taken from the inventory cannot be verified from the records. Convergences with my inventory are expected from shared sources and are not evidence either way. My R2 rerun shows filtering 22 (report: 20) and expectation 24 (report: 23); tier D otherwise unchanged. STAGE-TIMES.md is absent (generated at settlement, per WINDOW-NOTES). | Add a drafting event. |
| 21 | normal | N | Homes not in their own words | §8.139 C3 does not say "the book has no semantic model". §8.139 C1 says the kernel "does not guarantee the world", which is not "does not record world transitions". §9.20 Th1 does not define U. | Re-home: §8.89 C4 / F15; §9.18 L70. |

**Counts:** R 4 (W-06, 13, 15, 17); N 15; administration 2 (W-19, 20). Role-tag findings: 1 (W-14), covering four objects.

**Proof-step check, C2's invariant [Ded].**

| Step | Content | Justification | Objects defined? |
|---|---|---|---|
| 1 | D's answers are three-valued or class-valued functions of the record | §9.20 Th1 | yes |
| 2 | g1 is a class, not a number, and sums nothing | §8.150 C1 | yes |
| 3 | So D performs none of the forbidden operations | — | **Premise missing:** Th4's orderings of act time and position. The step is false as "none" and true only as "none impermissible". |
| 4 | The invariant holds in D, vacuously | from 3 | The conclusion holds; "vacuously" does not. |

Judgement: **inadequate: premise missing.**

## 2. Verdicts

| Claim | Verdict | Reason |
|---|---|---|
| C1 | PROVISIONAL | Truth as assessments, Difference/Incompatibility/Falsehood, the definition as a rival, and preserve vs project are sound. The status-set, transition, NOT_COMPUTABLE and kernel-tier parts are distorted or missing (W-01, 02, 03, 07, 09, 10, 13). |
| C2 | PROVISIONAL | Meaningfulness, ScaleType(q,R), measurement/evaluation/decision, and the preconditions principle not required by Req (§9.10 checked: no measurement question) are sound. "Vacuously" is INVALID (W-11). Equivalence for entries is distorted (W-04). Table correction (a) is VALIDATED with its boundary (W-12). Correction (b) is INVALID as general (W-08). The coherence slip is VALIDATED (P(A∧B)=0.4 ∈ [0.3, 0.6]). |
| C3 | PROVISIONAL | Conditional expectation ill-defined: VALIDATED. Derived quantities in the kernel a divergence: VALIDATED. The four internal defects: VALIDATED. "Incomparable" refuted: INVALID as stated (W-05). Filtration: distorted (W-06). One space vs two as notation: VALIDATED. |
| C4 | VALIDATED | The F-5 lineage fact fits §8.06 C1. The estimate is kept as an estimate, and precision is not fabricated. |

**8.151.2 by source.**

| Source | Judgement |
|---|---|
| S0571 | Faithful. No book homes are used. |
| S0572 | Faithful, including the two-reply split L1–837 / L839–1089. Minor omission: the State/Π circularity. |
| S0573 | Faithful. The internal shift in MeasurementResult is recorded. |
| S0574 | Faithful except that L99 is omitted (W-05). |

The quote anchors I spot-checked (S0571 L4, L91; S0572 L84, L95, L105, L314, L437, L597, L1004; S0573 L418, L993, L1337) all match.

## 3. Coverage against the inventory

| Status | Items |
|---|---|
| COVERED | Status set and NOT_COMPUTABLE unglossed; truth valuation and codomain slip; Ω split; projection as tuple; density, entropy and the continuity equation as research; Difference ≠ Incompatibility; Non-Redundant Work Test; definitions; preserve vs project; scale types; the meaningfulness, preconditions and Scale-Safety principles; quotient and equivalence; the extensive, difference and conjoint gates; the three regimes; truth, distance and IG corrections; conditional expectation; change of measure; filtration; kernel lists; S0574 defects (four of seven); S0571's F-1 to F-5 and estimate. |
| DISTORTED | W-03, 04, 06, 07, 09, 13 |
| MISSING | S0572's kernel tiers (W-10); the transition home (W-01); the SDE contradiction and S0573 L554–572 (W-18); "relate" assigned to neither side (S0572 L685–707) |
| JUSTIFIABLY EXCLUDED | Information-gain scale (S0573 L1013–1038); capacity vector (8.151.5) |

New topics or forks: none. Every item the draft reaches is an existing open item.

## 4. Lineage and administration

- I agree with the draft's lineage: S0572 and S0573 are one voice; S0574 is a different voice but descends from v0.2 (S0569's "Framework v0.2", §8.150.2), so it is one line where it agrees; S0571 is unrelated. The draft should add two links: S0572's test restates S0511's principle, and its transitions continue S0528's line.
- The gate (4 of 25) is consistent across W10, WINDOW-NOTES and the brief. The pilot line (E-P) is followed: reconstruction first, then one CHECK-REPORT. My reruns of R2 and M agree with it in substance.
- Project-rule influence: none found. S0571's `W:F-CM-1a` is correctly treated as an estate record.
- Item 3 (ii) and T9-26: neither reached nor contradicted. D-05: nothing depends on it, but it is reached as input (W-19).

## 5. Summary

1. §8.151's direction is sound. Its main risk is mapping without the settled homes it already has.
2. The most consequential problems: the transition types are mapped without §8.144 C1, and SUPERSEDE is sent to a homonym (CON-0156).
3. NOT_COMPUTABLE has a counterpart case in the book (U with a named loss).
4. Measurement equivalence ≠ identity contradicts §8.141 C2 for entries.
5. Two [Ded] refutations overreach: "incomparable" (order sense, L99) and truth as non-absolute (fails once the connectives are included).
6. "Met vacuously" misses Th4's orderings.
7. The append-only qualifier required by settled homes is dropped twice.
8. Four role-tag errors, and S0572's kernel tiers are tagged but never mapped.
9. W10 and the notes under-report the items reached (T9-21, T9-13, T10-11, F13, D-05), as input only.
10. No critical finding. C4 is VALIDATED; C1–C3 are PROVISIONAL pending W-01 to W-11.

## Files opened

- Brief: W/06-theory/manuscript/review/C157-S0571-S0574/BRIEF-W-STEP2.md
- Same folder: STEP1-INVENTORY.md (L1–30 re-read, and confirmed by sha256), SHA256-STEP1.txt, W10-DEPENDENCY.md, WINDOW-NOTES.md, CHECK-REPORT.md, STAGE-EVENTS.tsv, COPY-LIST-STEP2.txt. STAGE-TIMES.md: not present.
- W/06-theory/manuscript/chapter_08: 08.151 (whole); 08.150, 08.149, 08.148 (whole); 08.143 L25–109; 08.144 L1–12, L40–50, L69–115; 08.12 L129–140 and grep; 08.42 L76–87; 08.89 L54–63; 08.121 L77–109 and grep; 08.141 grep and L100–112; 08.139 L102–125 and grep; 08.135 grep; 08.126, 08.129, 08.137, 08.138, 08.142, 08.06 (header greps); 08.145 (C1 header); 08.00-index.md (grep); 08.99-change-log.md (grep).
- W/06-theory/manuscript/chapter_02/02.08 L122–191 and headers.
- W/06-theory/manuscript/chapter_09: 09.20 L60–95; 09.10 L35–40 and greps; 09.18 L62–80 and grep; 09.99 and 10.99 (grep 2026-12-01).
- W/06-theory: CONCEPT-REGISTER.tsv (rows CON-0143, 0156, 0198, 0201, 0260, 0271); THEORY-MAP.md (grep T9-15, L325).
- W/tmp/tools/inbound_citations.py (L1–40).
- Not opened: the role proposal, BOOK-OUTLINE.md, RESEARCH-PURPOSE.md, THEMES.md, REVIEWER-INSTRUCTIONS.md and WORKING-INSTRUCTIONS-IN-FORCE.md (both read in step 1, not re-read), and the window sources (not re-opened; anchors checked against the step-1 reading). The Rulebook is not allowed, so "Rulebook v1.4 §4" is unverified.

## Commands run

- wc and sha256sum on the folder files; cat on SHA256-STEP1.txt and on COPY-LIST-STEP2.txt (filtered with grep).
- wc -l on the named home files, each by full path.
- grep -n on each named home file, by path, for claim headers or terms.
- sed -n line ranges on the named files.
- grep on CONCEPT-REGISTER.tsv for the six CON rows; on THEORY-MAP.md for T9-15; on 08.00-index, 08.99, 09.99 and 10.99 for 151, C157 and 2026-12-01.
- Copied the files in COPY-LIST-STEP2.txt, one by one by path, to scratch c157s2 using the brief's loop.
- Ran on the scratch copy: `inbound_citations.py --root … "§8.151 C1" "§8.151 C2" "§8.151 C3"`; `undefined_terms.py --no-corpus --scope 08.151`; `mechanical_checks.py --files <08.151>`.
- No git commands, globs, recursive searches or outside services. No files edited. No scratch report files written.
