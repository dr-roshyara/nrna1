C167 W2 REVIEW REPORT

**Summary**
1. §8.161 reads my share (S0620 L1057–1776) faithfully at the level of quotations. All 24 house-form quotes I checked are on their cited lines.
2. Its mappings, however, miss settled homes and drop qualifiers that settled sections or the last settlement already carry.
3. Largest risk (W2-01): replay and S6 are not mapped to the settled reconstruction invariant (§8.144 C2, §8.143 C1). Those homes carry "except after a recorded loss" and "for Req's core", and §8.161 drops both exceptions.
4. W2-02: of the invariants S1–S8, only S4, S7 and S8 are mapped, yet .5 says all are. F36 (which laws are kernel invariants), the fork they bear on, is absent. S1's "immutable" meets §8.144 C2's "'immutable' not exact" and T9-13.
5. W2-03: the revised core is called "S0581's". By §8.159 C2 as settled, K is S0613's addition, and the draft (A) critiques is S0613's planned formalisation. §8.161 records neither relation.
6. W2-04: (B) is "opposed in direction" without qualification in the title, header, index and map. The body limits the opposition to status, 𝒟 and valid(). The two replies agree on "no further book" and "do Phase 1 now", and §8.161 omits that. The title's "calls the phase complete" misstates (B).
7. W2-05: the map's "one line with S0613" repeats the overstatement C165 corrected (W1-03). The section itself makes no lineage claim.
8. W2-06: "status changes only by a recorded act (§8.154 C1)" and "no recorded act" repeat C165's W1-01 and W1-02.
9. Part B found six header-restatement drops by hand. The tool flags none (QC 0), so CHECK-REPORT's QC result is correct as tool output but not as a check.
10. 20 findings: 6 high, 14 normal; no critical. One role-tag finding covers four objects.

## Starting-context disclosure (D-T1)
- **Instruction files:**
  - the user-level global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (Public Digit platform);
  - the project `.claude/CLAUDE.md` (engineering process, the methodology freeze, session rules).
  - **Not used.**
- **Repository state shown:** git status on branch `election-flow-updated`. **Not used.**
- **Recent commit subjects shown:** including "window C167 draft (S0620, §8.161), committed before step 1". **Not used.** It agrees with STAGE-EVENTS L7.
- **Agent role prompt** (reviewer, read-only): **used** for the limits.
- **The coordinator's message** dispatching step 2, and **this brief:** **used**, binding.
- **My saved step-1 inventory:** re-read first, and **used** for coverage.
- **Project-rule influence on this report:** none.

## Findings
(R/N: R = the finding concerns a restatement or mapping of material already in the book; N = new theory.)

| W2-nn | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| W2-01 | high | N | missed home | C1, "Replay and history" (L34); S6 (.5 L62) | S0620 L1408–1421 gives CoreState(t) = Replay(History≤t, Context, RelevantRules) "when reconstruction is supported". S6 (L1453–1455): "Where declared, epistemic state must be reconstructible from preserved history plus declared regime". Two settled homes apply. §8.144 C2: "a state reconstruction invariant agreed in form for Req's core, given recorded versions, except after a recorded loss and open for covers and the link (T10-11)" (§8.144 L1, L85, L95). §8.143 C1: "re-deriving Req's answers at a past cut agreed in form, given inputs accepted by a recorded step (T10-11)". §8.161 cites only Th1/Th3 and T10-11, so it drops the recorded-loss exception and "for Req's core" (Th1's own scope, §9.20 L69). RelevantRules and Context are inputs at the cut (T10-11), which is a premise of the source left unstated. | Map replay and S6 to §8.144 C2 and §8.143 C1 and carry their qualifiers: "in direction; in form for Req's core with recorded versions, except after a recorded loss; covers and the link open (T10-11)". Note that the source's state includes agents' epistemic states, for which D has no counterpart. | index L176; THEORY-MAP L335; §8.161 L1 |
| W2-02 | high | N | missed home | .5 L62, "S1–S8 … mapped in C1"; .4 | C1 maps S4, S7 and S8 (L35) and treats S2 only through the timestamp bullet. S1, S3, S5 and S6 are not mapped. S1, "append-only/immutable" (L1433–1435), meets §8.144 C2 ("'immutable' not exact") and D's tombstone removal (§9.16 L54), which bears on T9-13. S3 states factivity "under the same truth interpretation" (L1441–1443), a narrowing that §8.161 does not record. S5 (provenance) is not mapped. S1–S8 as a whole is a proposed set of kernel invariants, so it reaches F36, "Which laws are kernel invariants, and how each is kept?" (THEORY-MAP L155). F36 is not in .4 or in W10. | Map S1 (§8.144 C2; tombstones, T9-13), S3 (§8.153 C1, with the source's own condition), S5 and S6 (W2-01). Add F36 to .4 and annotate W10. Correct ".5 mapped in C1". | §8.161 L62, L52–55 |
| W2-03 | high | R | home misapplied | C2, "The revised core" (L41), header L37, index row | §8.153 L35: S0581's 𝒞 = (D, P, T, C, I, E, R, H, Θ), with no K. §8.159 C2 (settled, L33): "S0613 adds K". S0620 (P, T, B, I, E, K, R, H, Θ) (L1321–1348) keeps K and removes 𝒟. Its B is "boundaries/contexts" (L1342), not "context recast as boundary". The draft (A) reviews is the formalisation S0613 planned (§8.159.2: `D, P, T, C, I, E, K, R, H, Θ`, then ubiquitous language, bounded contexts and invariants). (A) supplies an eight-question admission gate (Z1–Z8) and the matrix (L1110–1129) for the "Apply Zero Lens … admission test" whose sense §8.159 C2 left unfixed. | Restate: "S0613's ten-part signature (S0581's with K, §8.159 C2) with 𝒟 removed and B 'boundaries/contexts'". Record S0620 (A) as the critique of S0613's planned formalisation. Record that Z1–Z8 is a further sense of the Zero Lens, beside the three at §8.159 C2 and §8.154 C1. | index L176; THEORY-MAP L335; §8.159 L43 |
| W2-04 | high | N | home misapplied or source narrowed | C3 header (L44), title L1, index, map: "opposed in direction"; "calls the phase complete" | The body's verdict is narrower: "opposed on the phase's status and on 𝒟 and valid()" (L45). (A) also says "Do Phase 1 now … No further book is needed for that pass" (S0620 L1532), with "the next artifact … not another research synthesis" (L1534). (B) answers the book question "No" (L1540) and says "Complete Phase 1 now" (L1775). The two agree on no new books and on acting now, and §8.161 omits that. (B) never calls the phase complete: it says it can be completed (L1670, L1775). The title therefore misstates (B); .1 item 4 states it correctly. The order [Int] (L48) cites only evidence for "(B) before or apart from (A)". (B)'s title question answers (A)'s closing claim, which fits (B) as a follow-up equally well. | Carry the body's scope ("opposed on status, 𝒟 and valid(); agreed on no further book and on doing Phase 1 now") into the title, header, index and map. Replace "calls the phase complete" with "calls the phase completable now". Give both readings of the order. | index L176; THEORY-MAP L335 |
| W2-05 | high | N | overstated lineage | THEORY-MAP L335, "one line with S0613, §8.159"; no lineage claim in the body | §8.159 C1 as settled: "Not shown independent; a presumption of shared lineage (§8.158 C2)". The voice of S0613's warning is "not shown". C165 W1-03 (high) corrected "one line with S0565–S0586" for exactly this reason. WINDOW-NOTES' basis: (A) L5 "senior-mathematical + DDD + Zero-Lens judgment" against S0613 L278 "**senior-mathematical, DDD, and architectural** answer". That is a partial phrase match, and the role is user-prompted ("the user asked for DDD refinement", S0620 L423). The section calls (A) and (B) "Two voices of one file" (L45), so "one line" cannot hold for both. [I] (B)'s markers resemble S0613's more than (A)'s do (Rudin as foundation, "Properly scoped as regime" L1586, settled questions, day and week estimates; cf. §8.159.2 L18, L20). Rulebook §2 step 1a says lineage belongs in the claims, and the section has none. | Add a lineage bullet to C3: the Phase 2 conversation; "not shown independent of S0613; a presumption of shared lineage (§8.159 C1; §8.158 C2)"; which reply, if any, shares S0613's voice is not shown. Restate the map line. | THEORY-MAP L335 |
| W2-06 | high | R | home misapplied | C2 "The plan" (L42), "in the book a status changes only by a recorded act (§8.154 C1)"; index "(THEORY-MAP L7; §8.154 C1)"; .1 item 4; .6 L70 "no recorded act" | C165 W1-01 (high) re-homed "no act" verdicts to THEORY-MAP L7 and A1 (§1.6). §8.154 C1's rule is the census's document-status rule, "agreed with A1, in part against Q1's authorization" (§8.154 L41). C165 W1-02 (high) requires "no act shown", not "no recorded act". §2 step 9 makes the last settlement's changes binding on this draft. | Re-home to THEORY-MAP L7 and A1 (§1.6). Write "no act shown" in .1, .6, C2 and the index. | index L176 |
| W2-07 | normal | R | dropped qualifier (home's) | C1 L30, L31; index; map | §8.153 C1's qualifier "for a discrete record and relational answers [Int]" (§8.153 L47) appears as "agreed in direction" (L30) and as "for a discrete record" (L31, index, map). The same drop was accepted as C165 W1-04 and C164 W1-05. S7 "is as §8.151 C2" drops "agreed in direction for measures outside D" (§8.151 L63). Th1 is used without "for Req's core" (L34; .1 item 2, "everything shown is computed from the record"). | Carry each home's qualifier. | index L176; THEORY-MAP L335 |
| W2-08 | normal | N | dropped qualifier | Restatements of C1 (Part B) | The title L1 drops "for a discrete record" on regime structures. The title, C1 header, index and map drop "for D" on factivity (body L32: "Agreed, for D; no counterpart for knows"). The map drops "in direction" for replay and "and measures outside D". The title drops "in direction" for replay. Factivity lies in W1's lines; I report it for W1. | Restate each with its key. | index L176; THEORY-MAP L335 |
| W2-09 | normal | N | other (quote fidelity) | Title L1, C1 header L29, index: "when supported" | The source reads "when reconstruction is supported" (L1421), so "when supported" is not a source string. By the same test, "not directly enforceable" (L1007: "cannot directly enforce it") and "not the epistemic state" (L442: "not itself the epistemic state") are not source strings either; both are in W1's lines. | Quote exactly, or remove the quotation marks. | index L176 |
| W2-10 | normal | R | home misapplied | C1 L35: "S4 … and S8 are S0581's rule" | S0581's rule: "No mathematical regime may silently redefine a core semantic concept" (§8.153 L40, L52). S4: "A regime cannot redefine Core semantics" (L1445–1447). S4 has no "silently", covers any regime and uses "cannot". S8 (L1461–1463) concerns a bounded-context rule becoming Kernel semantics, which is not a regime. §8.153 C1's "input to F36 through OQ-1" is dropped. | "S4 a stronger form of S0581's rule (no 'silently'); S8 its analogue for contexts; input to F36 through OQ-1 (§8.153 C1)". | — |
| W2-11 | normal | R | other (open questions/W10) | .4 L55; W10 | .4 gives §8.70 C2 as "the book's home" for context. §8.159.4 (settled, after C165 W1-10) says §8.70 C2 is "a different sense", and S0620's question is "a DDD bounded context, an epistemic boundary, or both?" (L1279; §10.2 is the nearer home). knows and epistemic state reach F13a (§8.159.4; §8.153 C1), but F13a is not named. The time claim (L1058–1106) bears on D-05 (time model, §8.144 C2), not only the transitions. W10 lists §8.159 as "independent", yet C3 and the map cite it (cf. C164 W1-15). W10 lacks F13a, F36 and T8-07. | Fix .4; annotate W10. | §8.161 L52–55 |
| W2-12 | normal | N | other (unhomed not recorded) | — | (A)'s H is "immutable provenance/history" (L1347), merging the two. Its kernel list separates them ("identity + provenance + history", L831–832), and S5 is separate (L1449–1451). This is an instance for T8-07, History ≠ Provenance ≠ Audit Log (Ch. 8 TODO L17), recorded nowhere. WINDOW-NOTES says "Unhomed: none". | Add the S0620 instance to T8-07's evidence, as C166 W1-14 did. | Ch. 8 TODO L17 |
| W2-13 | normal | N | other (extraction; X-3: relationship missed, limitation omitted) | 8.161.2 | Missing from my share: the matrix's Decision column (Strong core: Attribution and History; Reframe: Context; Validate: Epistemic State; Regime ×4; Logical regime: Entailment). The matrix applies Z1–Z5 only and reverses Z1/Z2's polarity (L1114–1127 against L692–698). Time is scored "Regime-independent Yes" (L1119) against "belongs partly to the regime" (L1104). P1-04 types E_t →Θ E_{t+1} (L1190) against §11's generic Transition (L553–567). The exit criteria (L1246–1255) and the gate (L1514–1523) are two different ten-item lists. RelevantRules is an unstated input. S3's condition (L1443) stands against "enforcement may be regime-dependent" (L1013). | Add them to .2 as source tensions. | — |
| W2-14 | normal | N | other (extraction; source defects) | C3; 8.161.2 | (B)'s Pritchard row, "Knowledge requires belief, truth, and anti-luck — Integrated" (L1571), sits beside Williamson's "factive and primitive" (L1570). It is against (A)'s refusal to reduce knowledge (L264–268) and against §8.147 C1 (knowledge not reduced, agreed): a definitional contradiction, not recorded. (B)'s `supports` (L1553) against (A)'s regime classification (L1377–1384) is not in C3's list. Slips: the list of ten (L1702–1713) omits Dretske and Floridi, marked Integrated at L1578–1579; Roberts is "Integrated" (L1577) yet "Apply Roberts" comes later (L1678); Rudin is cited for temporal logic (L1760). | Add to C3's opposed points and to .5 (slips; nothing rests on them). | — |
| W2-15 | normal | N | home misapplied or source narrowed | C2 "The plan" (L42) | The exit criteria and gate state kernel-admission conditions, not only a plan. "No Core concept may remain Core merely because 'all contexts need it'" (L1259) is necessity, not sufficiency. That agrees with §10.2's result (kernel-membership criteria necessary only) and §8.28 C1, via §8.153 C1. "Who owns it?" and "What breaks if we remove it?" (L1515, L1523) are RESEARCH-PURPOSE's boundary and removal tests. | Map the criterion; keep the deliverables as a record. | — |
| W2-16 | normal | N | other (role tag) | C1, C2 roles; .5 | (a) The revised core and relation set are untagged. They should be application, to the adviser's design candidates (rule (A)), as §8.159 C2 after C165 W1-14. (b) S1–S8 are tagged "(record)" but should be application, as S0529's invariant at §8.144 C2. (c) The [Ded]s (timestamp; factivity; Z1/Z8) are covered only by "mappings, supporting/viewpoint". They should be "supporting, no sub-type fits" (C164 W2-16; C166 W1-16), with factivity as supporting/example, as at §8.153 C1. (d) The matrix's Decision column is judgements on the candidate, so application, not notation. | Retag. | — |
| W2-17 | normal | N | other (Ded premise) | C1 L33, timestamp [Ded] | "nothing in the invariant excludes them" is inverted: the invariant does exclude two events with one timestamp. The refutation needs the premise that the record must admit simultaneous legitimate events (L484–495), and that premise is unstated. Under a strictly monotone logical clock the invariant can be satisfied. The lines are W1's; my share's S2 (L1437–1439) restates it. | "too strong for a record that must admit simultaneous events (premise, L484–495)". | — |
| W2-18 | normal | R | home misapplied | C1 L35, "with the evidential class computed, not stored (§8.92 C3)" | "Kernel … rather than embed logical entailment" (L610) is "kernel preserves; regimes reason". The book diverges from it for the class D computes (§8.143 C1 L61; §8.153 L53). Read as an agreement, this reverses that divergence. The lines are W1's. | "in direction, a divergence for the class (U2) (§8.143 C1)". | — |
| W2-19 | normal | N | other (R2/homonym) | Title "regime-dependent"; throughout | "Regime" is used in the adviser's sense. The book reads it as a homonym of D's versioned rules (§8.152 C1; §8.153 C1), and §8.161 gives no note. | One homonym note. | — |
| W2-20 | normal | R | other (administration) | L3, C3 L47; §8.159 L43; STAGE-EVENTS; WINDOW-NOTES | §8.159 is cited as "draft", but it is settled. §8.159 L43 says §8.161 "sends the next reply's revised core" to T0-03b, while §8.161 sends only the kernel list (L41, L53). STAGE-EVENTS: W10 at 23:51:52, reading 23:51:53–23:52:35 (42 s, 1,776 lines), and the first check at 23:55:33, after the homes were read and a 77-line draft was written. The stamps cannot evidence the stated order. WINDOW-NOTES says "the reviewed draft develops S0581's core"; it is S0613's plan (W2-03). | Correct the citations; reconcile §8.159 L43 (R3); annotate. | §8.159 L43 |

**Counts**
- R: 7 (W2-03, -06, -07, -10, -11, -18, -20).
- N: 13.
- Severity: 6 high, 14 normal; no critical.
- Role-tag findings: 1 (W2-16, four objects).
- By class:
  - missed home: 2
  - home misapplied or source narrowed: 6
  - dropped qualifier: 2
  - overstated lineage: 1
  - other: 9

## Verdicts per claim (my share)

| Claim | Verdict | Reason |
|---|---|---|
| C1 | PROVISIONAL | The direction is right. Replay and S6 lack their settled home and its exceptions (W2-01). The invariant set is mapped in part (W2-02). Qualifiers are dropped (W2-07, W2-08). The timestamp [Ded] holds only with the premise added (W2-17). |
| C2 | Z1/Z8 [Ded] VALIDATED; Z2/Z7 VALIDATED; revised core PROVISIONAL | Z1/Z8: the same structure as §8.153 C1, within its scope. Z2/Z7: agreed with Th3, within Req's core. Revised core: K's provenance is misattributed and roles are missing (W2-03, W2-16). |
| C3 | PROVISIONAL | "Reported, not shown" and "neither reply an act" are VALIDATED within THEORY-MAP L7. "Opposed in direction" is unqualified and omits the agreement (W2-04). Lineage is absent (W2-05). |

## Coverage against my inventory

| Inventory item | State | Finding |
|---|---|---|
| 1. Matrix | DISTORTED (notation only) | W2-13, W2-16 |
| 2. Revised core | DISTORTED | W2-03 |
| 3. Relation set | COVERED | — |
| 4. S1–S8 | MISSING in part | W2-02 |
| 5. Replay | COVERED, home missed | W2-01 |
| 6. Time | COVERED; the matrix tension MISSING | W2-13 |
| 7. Deliverables | COVERED (record); the P1-04 tension MISSING | W2-13 |
| 8. Exit criteria and gate | narrowed | W2-15 |
| 9. Open questions | COVERED, homes misapplied | W2-11 |
| 10. Phase 1 definition | COVERED | — |
| 11. Status change | COVERED | — |
| 12. (B)'s thesis | COVERED | — |
| 13. (B) against (A) | COVERED in part; the agreement MISSING | W2-04 |
| 14. (B)'s slips | MISSING | W2-14 |
| 15. Regime-assessment principle | COVERED | — |

## Part B (qualifier step)

**By hand, first:**
- **Index row (08.00 L176):** "(B) opposed in direction" carries no scope (outside). Factivity "agreed [Ded]" without "for D" (outside). "The revised core S0581's" (outside, and wrong). "§8.154 C1" (W2-06).
- **Map line (L335):** "agreed in direction for a discrete record" drops "measures outside D" (outside). Factivity without "for D" (outside). "Replay bounded by T10-11" drops "in direction" (outside). "Opposed in direction" (outside). "One line with S0613" (W2-05).

**Body sentences:**

*C1:*

| Line | Sentence | Mark |
|---|---|---|
| L30 | "Agreed in direction." | inside its header; the home's qualifier is missing (W2-07) |
| L33 | "agrees in direction with ties left unordered" | inside |
| L34 | "agrees in direction with Th1 … In direction; bounded by T10-11." | inside its header; the home is missed (W2-01) |
| L34 | "diverges in form from D … no counterpart for agents' states" | inside |
| L35 | "agree in direction with results recorded as assessments … and with the evidential class computed" | outside (W2-18) |
| L35 | "S4 … and S8 … are S0581's rule, agreed with the homonym discipline" | inside; the home is misapplied (W2-10) |
| L35 | "S7 … is as §8.151 C2" | outside: "for measures outside D" is dropped |

*C2:*

| Line | Sentence | Mark |
|---|---|---|
| L40 | "Z3–Z5 … agree in direction with the homonym discipline" | a verdict not in the header (information) |
| L41 | "is S0581's core with 𝒟 removed and context recast as boundary" | inside its header; false (W2-03) |
| L42 | "a status changes only by a recorded act" | outside the settled form (W2-06) |

*C3:*

| Line | Sentence | Mark |
|---|---|---|
| L45 | "opposed on the phase's status and on 𝒟 and valid()" | narrower than the header; the header is outside the body's scope (W2-04) |
| L46 | "Reported, not shown." | inside |
| L47 | "The phase's status is changed by neither." | inside |
| L48 | "(B) reads as written before or apart from (A)'s critique … not shown" | inside, but one-sided (W2-04) |

**Tool comparison.** The QC flags are 0 (rerun on scratch: 3 qualified claims, 0 flags). CHECK-REPORT is correct as the tool's output. The tool found none of the 6 hand-found drops.

## Other checks
- **Quotes:** my in-place script checked the 24 house-form quotes anchored in my share against S0620 (±5 lines, ellipsis-aware): all match. The one apparent miss was the "(L1652; L1566–1599)" double anchor, a script artefact that is correct by hand. Header quotes not in the source are covered by W2-09.
- **R2:** 27 tier D candidates, rerun and the same. Dispositions:
  - "timestamp-uniqueness": defined by the formula at L33.
  - "distinguishability" and "indistinguishable": explained by Z8 at L39.
  - "factivity": defined at §8.153 C1.
  - "reliability": §8.38.
  - "regime-dependent": needs the homonym note (W2-19).
  - The remaining 21 are ordinary words, with no action.
- **R3:** inbound lines to §8.161 are §8.159 L43, THEORY-MAP L335 and index L176. Each is dispositioned in the table.
- **X-2:**
  - C165: every row checked against its home is consistent: THEORY-MAP L7; §8.154 L41 and L44; §8.154 L48; §8.153 L35, L38, L47, L49–50 and L56; §8.152 L43; §8.158 L33 and L43.
  - C164 and C166 rows whose home §8.161 also cites: §8.154 C1 L44 and THEORY-MAP L7 are consistent.
  - §8.161 is consistent with §8.159 v2 except as W2-05 and W2-20 note.
- **D-05, T9-13, T9-21, T0-03b, T10-11:**
  - Nothing contradicts them.
  - S1 bears on T9-13 (W2-02), and the time claim bears on D-05 (W2-11).
  - T0-03b receives the kernel list. §8.159 L43 expects the revised core to go there too (W2-20).
  - T10-11 bounds replay (W2-01).

## Limits
- I did not open RESEARCH-PURPOSE, CONCEPT-REGISTER, BOOK-OUTLINE, THEMES or the role proposal. I used the brief's role criteria instead.
- S0581 and S0585 were not opened. S0581's 𝒞 is taken from §8.153 L35 and §8.159 L33, both settled.
- The similarity figure (0.4%) was not rechecked: S0620 is not on the copy list.
- The timing is unverifiable (W2-20).
- I did not check W1's lines beyond what my claims touch. The findings flagged as W1's lines are for cross-checking.
- My independence is independence of process, not of person.

## Files opened
- `.../review/C167-S0620/BRIEF-W2-STEP2.md`
- `.../review/C167-S0620/STEP1-INVENTORY-W2.md`
- `.../review/C167-S0620/W10-DEPENDENCY.md`
- `.../review/C167-S0620/WINDOW-NOTES.md`
- `.../review/C167-S0620/CHECK-REPORT.md`
- `.../review/C167-S0620/STAGE-EVENTS.tsv`
- `.../review/C167-S0620/COPY-LIST-STEP2.txt`
- `.../chapter_08/08.161-…complete.md`
- `.../chapter_08/08.159-…read.md`
- `.../chapter_08/08.153-…ledger.md`
- `.../review/C164-S0603-S0612/SETTLEMENT.md`
- `.../review/C165-S0613/SETTLEMENT.md`
- `.../review/C166-S0614-S0619/SETTLEMENT.md`
- S0613 L276–278: `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_where-to-concentrate-measure-theory-vs-knowledgeos-definition.md`
- S0620, read whole at step 1; read again in place by my quote script.

**Read by targeted grep or sed:**
- `06-theory/THEORY-MAP.md`: L1–12, and lines matching 8.161, S0620, T10-11, T0-03b, D-05, F13a and F36.
- `chapter_08/08.00-index.md`: the 8.161 row.
- §8.154: L40–50.
- §8.152: L43.
- §8.158: grep of three phrases.
- §8.151: claim headers and lens lines.
- §8.144: claim headers and "reconstruct".
- §8.92: C3 header.
- §8.143: C1 header.
- `chapter_09/09.16-reassessment.md`: L14–24, L22, L54, L67 and R2 lines.
- `chapter_09/09.20-the-state-space.md`: Th lines and L65.
- `chapter_00/TODO.md` (T0-03b), `chapter_08/TODO.md` (T8-07/unhomed), `chapter_09/TODO.md` (D-05/T9-13/T9-21), `chapter_10/TODO.md` (T10-11).
- `CORPUS-ALLOWED.tsv`: fixed-string greps for S0613, S0581 and S0585.
- The 03-methodology files were read at step 1 in this session.

`...` = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript`

## Commands run
- `wc -l` on the review files, §8.161, §8.159, §8.153, the three settlements, §8.154, §8.158, §8.152, §9.16 and §9.20.
- `grep -n` / `sed -n` on the files listed above, each by full path.
- Copied the copy list to scratch, file by file: `while read f; … cp "$f" "$SCR/$f"; done < COPY-LIST-STEP2.txt`, with `SCR=/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/c167w2`.
- Inspected tool arguments (`sed`/`grep` on the scratch copies of `inbound_citations.py` and `qualifier_check.py`).
- `python3 -I inbound_citations.py --root <scratch> "§8.161 C1" "§8.161 C2" "§8.161 C3" "§8.161"`, output saved to `.../scratchpad/c167w2/c167-w2-r3.txt`.
- `python3 -I qualifier_check.py --section 08.161` (scratch).
- `python3 -I undefined_terms.py --no-corpus --scope 08.161` (scratch), three times with `grep`/`sed`/`awk` filters.
- A scratch quote checker, `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/c167w2/c167-w2-quotes.py`, run with `python3 -I` on §8.161 and S0620, reading both in place without copying them.
- One `ls | wc -l` of my own scratch copy directory.
- No git commands, no globs over corpus or book folders, no recursive search. Nothing in the repository was edited.
