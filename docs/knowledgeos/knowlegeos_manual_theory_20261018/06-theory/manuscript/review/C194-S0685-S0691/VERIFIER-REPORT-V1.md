C194 V1 SETTLEMENT VERIFIER REPORT

**Starting context (disclosure).** These were shown to me: the user's global CLAUDE.md, the project CLAUDE.md and .claude/CLAUDE.md, a git-status snapshot, five recent commit subjects (among them "C194 settlement verifier V1 commissioned by the GE …" and "C194 draft, §8.188 …"), the attribution reminder, MCP server instructions, my role prompt and the coordinator's message. The role prompt, the coordinator's message and the commission governed my scope and access. I used none of the other text for content. The git-status snapshot lists `08.99-change-log.md` as modified; I did not use that as evidence.

**Independence.** I am a fresh session. I am not the Professor, not reviewer W1, and I wrote none of the wording I verify. My independence is of process only: I am probably of the same model family as both.

**How I judged.** I read the change record (SETTLEMENT.md §1–§8) and SETTLEMENT-DIFF.txt in full. I also read in full: the settled §8.188, the review report W1, CHECK-REPORT-SETTLEMENT.md, WINDOW-NOTES.md, W10-DEPENDENCY.md and R3-SETTLEMENT.txt. I read S0685, S0686, S0687, S0688 and S0691 whole, each through its row in CORPUS-ALLOWED.tsv (all five rows have disk "match"). I read the home passages named in the "Read" column as listed at the end of this report. Every counter-evidence search below is limited to the cited sources and homes I opened. None is exhaustive.

---

## Edits

| E | Source or home read | Judgement | Phrase read | Counter-evidence search (limit) | Reason |
|---|---|---|---|---|---|
| E-01 | S0687 L101–123, L199–227 (whole passage); §8.183 C2 L41–47, C4 L59–66, .4 L74 | **faithful** | S0687 L207–209: "Explicit completeness — impossible if the state is genuinely unbounded." / "Structural completeness — rules/relations are sufficient to derive answers." / "Question-relative completeness …"; §8.183 L74: "How an ideal state defined by answerability (C2) and one defined by closure (C4) relate: open within the line" | Searched S0687 for every other use of completeness and rules: L103 "possessing an infinite list of everything", L107 "possessing the **rules, structure and relationships** necessary to answer every relevant question", L123. L107 supports the gloss "rules and relations present". §8.183.4 confirms the question is open. Limit: S0687 and §8.183 only. | The header's "only under the reading", "[Ded, under that reading]" and "§8.183.4 … still open, this as input" match the home. The question-set qualifier and §8.183 C4's "[Ded, conditionally]" are kept. Observation: "only" is the editor's. The [Ded] shows that the two coincide *under* the reading. That they coincide *only* under it is shown just for the one alternative the body examines (the source's structural sense). This does not make the edit unfaithful to the source. |
| E-02 | as E-01; §8.183 C4 L63 (K_t^* = Cn_{R_t}(S_t ∪ F_{≤t})) | **faithful in part** | 8.188 L47: "step (4)'s list of answers is what the source calls explicit completeness (L207)" | S0687 L103 ("not … an infinite list of everything"), L123 ("does not require that every element be explicitly enumerated"), L207 ("impossible if the state is genuinely unbounded"). Limit: S0687. | The rest of the bullet is faithful: "drops the rules themselves", the strongest rival, and "uses neither F_{≤t} nor Cn_R(S_t ∪ F_{≤t})" (§8.183 L63). One identification is not: the source's explicit completeness enumerates *every element of a possibly unbounded state*, while step (4)'s list holds the *answers to one question set Q*. That list is explicit only relative to Q, so equating it with the source's explicit completeness stretches L207. A wording such as "a list of answers, explicit relative to Q, of the kind the source sets apart from structural (L207–208)" would keep the source's scope. |
| E-03 | as E-01 | **faithful** | 8.188 L10: "they coincide only if answering is read as deriving by rules, a reading that drops the source's own line between rules present and answers listed" | as E-01 | A faithful plain-language form of C2. The same observation on "only" as at E-01. |
| E-04 | index row 203, map line 362 (as settled); as E-01 | **faithful** | index 203: "coinciding only under the reading *determine = derive under a reflexive closure*, which narrows the source's structural completeness [Ded, under that reading]; §8.183.4 still open, this as input" | grep of 8.188, index 203, map 362 and TODO L22 for "answered" and "The window shows": 0 hits | Matches C2. The qualifiers "only" and "still open" are carried. |
| E-05 | TODO L22 (as settled); §8.183 L74 | **faithful** | "§8.188 C2 offers, for review, a [Ded] that the two completeness predicates (structural and question-relative) coincide only under the reading …; it does not relate the ideals by answerability and by closure, so §8.183.4 stays open" | Same greps as E-04. The Rulebook v1.6 §1 role text cited in the Read column was not opened: RULEBOOK-v1.6.md is not on my copy list. | The edit is scoped to the predicates, not the ideals, as the finding requires. "For review" is carried. |
| E-06 | 8.188 L74; §8.183 L74 | **faithful** | "*still open*; C2's [Ded], offered for review, relates two completeness predicates only under the reading …, and uses neither the facts nor the closure Cn_R(S_t ∪ F_{≤t}); input" | as E-05 | Consistent with the home and with C2. |
| E-07 | S0688 L69–107, L160–200 (whole); §8.14 C3 L38–45; CON-0214 (register row 215); §8.170 L1, L27, L29 | **faithful in part** | 8.188 L35: "The vendor's release of 3.85 makes 2.69 superseded as a version, a fact about the version; "required" adds an organisation's act (§1.14.1)"; §8.14 L43: "Superseded is a fact about the version, "act-independent", i.e. needs no act on the receipt; **supersession itself is BC-1's governed act** (S0114 L55 …)"; CON-0214: "superseded objective (**declared by a governed act**, S0114 L55)" | Searched §8.14 C3 and CON-0214 for every statement about supersession. Both state that supersession is declared by a governed act. Limit: §8.14 C3, CON-0214, §8.170 C1. | Faithful elsewhere: "stale is 'relational'", "a fact about the version", "an authority act", "for withdrawing reliance", "CON-0214 (b), provisional", and "as the line's currentness is (§8.170 C1)" (§8.170 L29: "is in the book 'stale', which is relational"). **Qualifier dropped:** the home says supersession itself is declared by a governed act. The edit says instead that a vendor's release makes 2.69 superseded, and contrasts this with "required", which "adds an organisation's act". On the home's own terms, both supersession and requirement involve an act. |
| E-08 | as E-07 | **faithful** | C1 header: "stale, relational, not superseded (§8.14 C3; CON-0214 (b), provisional; §8.170 C1)"; plain language 3: "which the book calls stale, not superseded" | as E-07 | Stale against superseded (objective) follows the home's cut (§8.170 L29: "stale, which is relational, against superseded, which is objective"). The header does not repeat the vendor claim of E-07. |
| E-09 | §8.183 C4 L59–66; §8.178 C2 L34; §8.147 title L1; §8.35 C4 (ii) L80; §9.20 Th3 only as quoted at §8.183 L59/L62 (file not opened, see limits); S0685 L1–29, L198–257 | **faithful in part** | 8.188 L30: "*a restatement within the line* of S0662 (E)'s (F_t, R_t) ⊢ K … here with a reference in the place of accumulated facts"; §8.183 L64: "a refinement within one line, recorded"; S0685 L29: "a substantially different model from the one I was using before" | Searched §8.183 C4 for its own label for a within-line relation that carries a difference: it uses "a refinement within one line" (L64). Searched S0685 for how it grades its own model: L29. This settlement's own E-16 (W1-07) changes "restatement" to "refinement" where a difference is marked. Limit: §8.183, S0685; S0662 not opened (no edit cites its lines). | The carried home holdings are faithful word for word: "agreed for storage only (§9.20 Th3)", "a rival within the line", "a divergence for the class (U2) and, conditionally on CE's placement, for standing (§8.178 C2; §8.147 C1)", and "'justification = application of rules' with no counterpart in D (§8.35 C4 (ii))". The **new label "a restatement within the line"** is the editor's. No home supplies it, and the bullet's own "here with a reference in the place of accumulated facts" marks a difference. The home's vocabulary (§8.183 L64) and this settlement's E-16 call such a case a refinement. |
| E-10 | as E-09 | **faithful in part** | title, C1 header, index 203, map 362: "a restatement within the line of S0662 (E)'s knowledge by comparison under rules, which the book holds a regime's, a divergence for the class (U2) and, conditionally on CE's placement, for standing (§8.183 C4)" | as E-09 | The divergences and the condition are carried. "Agreed for storage only" and "a rival within the line" are left out of the summaries; that is acceptable abbreviation. The "restatement" label has the same issue as E-09. |
| E-11 | §5.4 C4 L81–96 (whole claim), §5.4.4 L183–192; CON-0083 (register row 84); §2.8.8 L262; S0691 whole | **faithful** | §5.4 L92: "The source means **content** dimensions, under its hypothesis of an unbounded knowledge space … Ch. 2's dimensions are **scope** dimensions of rules. Which set is meant must be said."; L94: "So E10 belongs to the derivation of the contract, not to the operator." | CON-0083 validation condition: "state which dimension set (content vs scope); whether it needs the unbounded-space hypothesis; licence 'no known gap', never 'complete'; outside the operator by design". §2.8.8 L262 points to §5.4 C4. S0691 L3, L166: "relevant dimensions of the ideal state", dimensions of a subject. Limit: §5.4, CON-0083, §2.8.8 L262, S0691. | Limits 1 and 3 are stated accurately. "Provisional" is carried. "Input … not decided" fits a provisional concept with an open condition. Line numbers L92, L94, L96 and L191 check. |
| E-12 | as E-11 | **faithful** | 8.188 L53: "E10 stands among Ch. 2's kinds of nothing, whose dimensions are scope dimensions of rules, while E10's own source means **content** dimensions 'under its hypothesis of an unbounded knowledge space'"; L96: "Adding a discovered dimension turns earlier results into 'cannot determine'. The source calls this a 'recalculation trigger'"; L58: "belongs to the derivation of the contract, not to the operator" | as E-11 | The quotations match the home. The earlier wording "built … for the scope dimensions of rules" has been removed (grep "built": 0). |
| E-13 | as E-11 | **faithful** | "input to its open limit, which set of dimensions (§5.4 C4)" | §5.4.4 L191: "For E10: which set of dimensions, and does the concept need the unbounded-space hypothesis (C4)?" | Accurate and kept as input. |
| E-14 | THEORY-MAP L159; S0685 L218; 8.188 L32, L73; W10 row | **faithful** | THEORY-MAP L159: "**What Sat refers to:** satisfied **in the world**, or satisfied **by what the system believes**?" … definitional; S0685 L218: "If the applicable reasoning rules determine that the observation satisfies the criterion, we establish:" | Read F14–F16 lines L157–160. Limit: map line only. | F15 is named as reached, input, not decided, in .4, C1, W10 and the map. |
| E-15 | S0688 L202–250 (whole block); S0685 L140–186, L288–335; §8.185 C2 header L38 | **faithful** | S0688 L234: "probability enters **when either the observed state or the reference/ideal state is uncertain**"; L238: "We believe the current version is 3.85 with probability 0.9."; S0685 L182, L316, L334 | Counter-evidence: L234 literally says the reference/ideal *state* is uncertain, and S0685 L316 says probability is "not necessarily [attached] to the underlying ideal state itself". Both are quoted in the settled text, so the reader sees them. L238's "We believe" supports reading this as uncertainty in estimating the reference (Î_t, S0685 L320–334). §8.185 C2: "the conditional ideal at 0.73". Limit: S0685, S0688, §8.185 header. | The reading "uncertainty in extracting the reference … not a change" is supported by L238 and S0685 L182 and L334. Tension (ii) is marked withdrawn in place, with its reason. |
| E-16 | S0685 L140–186, L288–335; §8.185 C1 header L27 | **faithful** | S0685 L161: "P(x\mid O_{\leq t},I_t^{known})"; §8.185 C1: "the probability belonging to the determination …, not the proposition" | Counter-evidence: S0685 L316 attaches probability to "extraction/**determination**", and L314 to the "extracted representation of the ideal/current relationship". So S0685 also speaks of determination. The edit's contrast is in the *object*: the ideal state, conditioned on I_t^known, against a proposition. L316 is quoted whole in the bullet. Limit: S0685, §8.185 C1. | "A refinement, *in direction*" with the difference stated is accurate. "In direction" is carried in the title, index and map. |
| E-17 | S0688 L1, L202–232; S0685 L1–69, L494–536, L586–625; S0686 L41–53; S0687 L171–227 | **faithful** | S0688 L206–216: "I previously said: Ideal State → Observation → Probability → Knowledge"; S0685 L49: "against that ideal/reference state"; S0686 L45–49 (I_t → observable information → extracted knowledge); S0687 L215–224 (… → question-answerability) | Counter-evidence: S0685's research sequence (L588–604) together with "Probability → uncertain extraction" (L608–613) resembles S0688's quoted chain, but S0685 has COMPARISON and DETERMINATION (L13–26, L518–526, L596–598), which the quoted chain lacks. S0687 L177–183 (extraction to a partial state) also has no comparison step. Limit: the five sources. | "Not S0685's … not identified … closest S0686's" is supported. Minor: S0686's chain sits at L43–51 (cited L40–49), and the Read column's S0687 L174–184 and L212–226 differ from the settled text's L216–224. These are line-range imprecisions, not fidelity defects. |
| E-18 | S0685 L245–284 | **faithful** | L271 "Logic gives:", L274, L277 "Therefore the determination might be:", L281 | — | Restored verbatim. |
| E-19 | S0685 L271–282; §5.4.2 L40–42 | **faithful** | §5.4 L42: "**Failed**, known not to be satisfied ("This is different from Unknown")" | §5.4 does not state that observations are incomplete, so "does not grant" is more accurate than "denies". Limit: §5.4.2, C1 header. | The softening is supported by the home. "Might be" is carried. |
| E-20 | as E-18 | **faithful** | title: "offered as what 'the determination might be', taken as 'does not satisfy'"; .6: "a clarification of a hedged step, not a refutation" | grep of 8.188 for "might be": L1, L9, L19, L29, L32, L87; index 203 and map 362 also carry it | Consistent across title, plain language, C1, .4, .6, index and map. |
| E-21 | WINDOW-NOTES L17; W10 L20; CORPUS-ALLOWED.tsv (fixed-string grep S0689, S0690: 0 rows each) | **faithful as far as checkable; part not verified** | "neither is on `INCLUDED-CORPUS.tsv` or `EXCLUDED-CORPUS.tsv` … Not opened. An access gap like S0681's" | INCLUDED-CORPUS.tsv and EXCLUDED-CORPUS.tsv are not on my copy list and were not opened. | My CORPUS-ALLOWED result (no rows) agrees with W1-11's evidence. The claim about the two other lists rests on files I may not open; the Governance Engineer should confirm it. |
| E-22 | S0686 L101–131 | **faithful** | L111: "The observer cannot directly determine whether \(x\) is present/correct." | S0686 L7 and L13 (the interlocutor's "all possible information") weigh the other way for I_t itself; the edit's "favours … for its probability" is hedged accordingly. | Hedged ("favours", not "shows"), as the record says. |
| E-23 | WINDOW-NOTES L6, L18; CORPUS-ALLOWED.tsv (grep S0717, S0705: 0 rows each) | **faithful as far as checkable; part not verified** | "S0717 *is* on `INCLUDED-CORPUS.tsv`, row F0407, allowed 'no (never-open)', by the decision-record addendum of 2026-12-02T16:11:00Z" | Not opened: INCLUDED-CORPUS.tsv and the decision record (neither is on my list). | S0717's absence from CORPUS-ALLOWED fits "never-open". Row F0407 and the addendum are unverified. This is a record correction, not a knowledge statement. |
| E-24 | 8.188 References L99; diff L111–112 | **faithful** | added "§8.14, §8.35 … §9.20 … CON-0214 … THEORY-MAP F15 (L159)" | Checked that every home newly cited in E-01–E-20 (§8.14, §8.35, §9.20, CON-0214, F15; §5.4, §8.170, §8.178, §8.147 already present) appears in the row: yes. | Complete. |

---

## Non-edit dispositions (§3)

| Item | Judgement | Phrase read | Reason |
|---|---|---|---|
| Appendix F (§8.184 C3, §8.186 C2) | **supported** | W1 report Appendix F: "**Minor home.** … The draft does not cite it." | Raised as a note, not a finding. Leaving uncited a home that was not read is consistent with the rule the disposition invokes. |
| Coverage notes (W1 §4) | **supported as a disposition; its item list misdescribes one item** | W1 §4: "S0686 item 4 (the consequence of O_t ⊆ I_t); S0687 item 4 (C_t undefined); S0685 item 14 (I_t^known undefined); S0688 item 7" | Carrying the items to the consolidation fits W1's "Minor" grading. But SETTLEMENT §3 writes "C_t and I_t^known undefined in S0685". C_t is S0687's (S0687 L92: "P(x\in I_t\mid O_{\leq t},C_t)"), and S0685 has no C_t (read whole). The record should say "C_t (S0687) and I_t^known (S0685)". |
| Source defect, decimal version order | **supported** | 8.188 L35: "Old(2.69) ⟺ 2.69 < ReferenceVersion_t (L79–81)"; S0688 L24, L79–81 | The [Int] uses the formula only as the source writes it, and 2.69 < 3.85 holds under both decimal and version order. Nothing in C1 turns on 2.10 against 2.9. |
| Summary lines | **supported** | "No chapter summary file exists for Ch. 8" | I did not list the folder. An existence test on the one path W1 named, `06-theory/manuscript/chapter_08/08.SUMMARY.md`, returned absent. W1's Limits mention that name, but W1 did not open it. The index row and map line, both settled here, are the restatements. |
| QC Part A flags (5 H) | **supported** | 8.188 L30 and L36: "a divergence for the class (U2) and, conditionally on CE's placement, for standing"; L46: "not shown independent"; L47: "(§8.183 C4, [Ded, conditionally])"; L53: "only found by search"; L56: "meaningful only under its scale type" | Each qualifier appears in its claim's body at the lines given. The claims close with "Not a new concept." CHECK-REPORT-SETTLEMENT.md lists exactly these five flags. |

---

## R3 (R3-SETTLEMENT.txt: 144 lines, of which 4 claim headers, 12 sub-headers and 128 location lines)

I extracted all 128 location lines and read each file at its line in full. For each I tested for the fixed strings "8.188" and "C194", and for CON-0080, CON-0156, CON-0214 or CON-0083.

| Location group | Count | Disposition |
|---|---|---|
| C1 claim hit: TODO L22 | 1 | **read; corrected** (T8-12 settled, E-05). |
| C2 claim hit: TODO L22; C2 section-only: map L362 | 2 | **read; corrected** (E-05; E-04 and others). |
| C3 section-only: TODO L22; C4 section-only: TODO L22, map L362 | 3 | **read; corrected**. |
| C1 concept hits naming §8.188/C194: index L203, map L362 | 2 | **read; corrected** (settled wording present). |
| C3 concept hits naming §8.188/C194: index L203, map L362 | 2 | **read; corrected**. |
| **Corrected total** | **10** (TODO L22 ×4, map L362 ×4, index L203 ×2) | Matches the record. |
| C1 concept hits, other (CON-0080/0156/0214): §5.4 ×3, Ch.5 TODO ×2, index ×7 (L30, 151, 185, 197, 199, 202, 217), §8.10–§8.19 ×8, §8.45–§8.105 ×15, change log 08.99 ×4, §8.136–§8.187 ×43, §9.18 ×3, Ch.10 ×9, register ×6, map ×10, BOOK-OUTLINE ×1 | 111 | **read; unaffected.** No line holds "8.188" or "C194", and every line holds at least one of CON-0080, CON-0156 or CON-0214. |
| C3 concept hits, other (CON-0083): §2.0 index L27, §2.8.8 L262, §5.4 L91, register L84, map L110 | 5 | **read; unaffected.** Same tests passed, with CON-0083. |
| **Unaffected total** | **118** | Matches the record (115 + 7 concept lines − 4 corrected). |

Limit on the "unaffected" account: my test shows that no line cites §8.188 or C194 and that each holds one of the four concepts. I judged "at or for its own home" by reading in context only at the homes I opened (§5.4 L38 and L91; §8.14 L38; §8.170 L1, L27, L29; §8.183 L59 and L66; §2.8.8 L262; register rows 84 and 215). For the others I relied on the string tests.

---

## Other observations (record, not judgements)

1. SETTLEMENT.md names `chapter_08/08.99-change-log.md` (one row) among the files changed, but SETTLEMENT-DIFF.txt has no hunk for it. The file is outside my copy list except at its four R3 lines (285, 300, 302, 305, none of them a C194 row), so the change-log row is unverified.
2. The E-17 "Read" column line ranges (S0687 L174–184, L212–226) differ from the settled text's citation (S0687 L216–224). This is minor.

## Summary

- **Edits (24):**
  - faithful: **18** (E-01, E-03, E-04, E-05, E-06, E-08, E-11, E-12, E-13, E-14, E-15, E-16, E-17, E-18, E-19, E-20, E-22, E-24);
  - faithful in part: **4** (E-02, E-07, E-09, E-10);
  - not faithful: **0**;
  - faithful as far as checkable, with a part I could not verify under my access: **2** (E-21, E-23).
- **Dispositions (5):** supported **5**, not supported **0**. One record error should be corrected in the coverage-notes item text (C_t is S0687's, not S0685's).
- **R3:** all 128 locations read. The 10 corrected and 118 unaffected lines match the record's account.

I judged fidelity only, not whether any finding was right, and not severity.

---

## Files opened (absolute paths)

Root: /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/

**Commission, instruction and change record:**
- docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C194-S0685-S0691/VERIFIER-COMMISSION-V1.md (whole)
- docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md (L116–120 only)
- docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C194-S0685-S0691/SETTLEMENT.md (whole)

**C194 records** (all in docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C194-S0685-S0691/):
- SETTLEMENT-DIFF.txt (whole)
- REVIEW-REPORT-W1.md (whole)
- CHECK-REPORT-SETTLEMENT.md (whole)
- R3-SETTLEMENT.txt (whole)
- WINDOW-NOTES.md (whole)
- W10-DEPENDENCY.md (whole)

**Settled section and its restatements:**
- docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/chapter_08/08.188-an-ideal-state-as-a-reference-for-comparison-an-infinite-ideal-under-three-readings-and-an-unknown-dimension-kept-from-an-unknown-value.md (whole)
- docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (header and fixed-string greps only)

**Sources** (each read whole, located through CORPUS-ALLOWED.tsv):
- docs/knowledgeos/brainstorming/phase_measure_theory/20260826-000839_major-clarification-of-the-model.md (S0685)
- docs/knowledgeos/brainstorming/phase_measure_theory/20260826-001150_every-information-clarification.md (S0686)
- docs/knowledgeos/brainstorming/phase_measure_theory/20260826-001111_new-important-distinction-introduced.md (S0687)
- docs/knowledgeos/brainstorming/phase_measure_theory/20260826-001700_example-exposes-flaw-in-the-previous-model.md (S0688)
- docs/knowledgeos/brainstorming/phase_measure_theory/20260826-002857_the-key-distinction.md (S0691)

**Homes, at the lines stated** (all under docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/):
- manuscript/chapter_08/08.183-a-knowledge-qualification-framework-and-four-replies-an-ideal-state-that-excludes-error-justification-kept-from-evidence-and-a-closure-over-contradictory-facts.md (L38–94)
- manuscript/chapter_08/08.14-a-historical-claim-is-not-falsified-by-later-acts.md (L36–50)
- manuscript/chapter_08/08.170-correct-at-its-time-agreed-with-superseded-not-disproven-completeness-relative-to-what-three-times-against-two-axes-and-measure-theory-placed-in-one-regime.md (L1, L27–31)
- manuscript/chapter_05/05.04-gap-operator.md (L36–46, L84–100, L185–195; claim-header grep)
- manuscript/chapter_08/08.185-a-probability-on-the-determination-a-conditional-ideal-that-reverses-the-line-a-transfer-synthesis-restating-it-and-an-invariant-across-evidence-mechanisms-not-shown.md (claim headers L27, L38, L48, L66)
- manuscript/chapter_08/08.35-revision-keeps-history-contradiction-stays-visible-and-a-position-moved-by-assertion.md (L78–81)
- manuscript/chapter_08/08.178-an-instruction-that-a-finding-is-never-a-stop-condition-and-a-review-of-a-textbook-analysis-knowledge-as-an-attribution-and-a-kernel-by-intersection-that-is-not-placement.md (L34)
- manuscript/chapter_08/08.147-knowledge-not-reduced-agreed-supported-never-silently-known-agreed-a-self-report-not-proof-commitment-and-entitlement-split-into-acts-and-evidence-and-inferential-relations-with-no-kind.md (L1)
- manuscript/chapter_02/02.08-scope-silence-and-three-valued-applicability.md (L262)
- CONCEPT-REGISTER.tsv (rows at L84, L215, and the R3 rows)
- THEORY-MAP.md (L157–160, plus the R3 lines)
- manuscript/chapter_08/08.00-index.md (row 203, the R3 lines, and rows 51, 162, 193, 198, 200, used only to find section filenames)
- manuscript/chapter_08/TODO.md (L22)

**R3 location files, each read at its listed line only:** every file:line in R3-SETTLEMENT.txt. Beyond those already named above, these are:
- Ch.5 TODO.md
- §8.10, §8.11, §8.15, §8.17, §8.19, §8.45, §8.88, §8.92, §8.95, §8.96, §8.105, §8.136, §8.137, §8.138, §8.145, §8.151, §8.158, §8.171, §8.173, §8.176, §8.181, §8.182, §8.184, §8.187
- 08.99-change-log.md (L285, L300, L302, L305)
- 09.18-evidence-in-the-record.md
- 10.01-subdomains.md, 10.02-bounded-contexts.md, 10.99-change-log.md
- 02.00-index.md
- BOOK-OUTLINE.md

**Not opened** (not on the copy list, or permission unclear):
- INCLUDED-CORPUS.tsv and EXCLUDED-CORPUS.tsv (cited by E-21 and E-23)
- RULEBOOK-v1.6.md (cited by E-05)
- the decision record (cited by E-23)
- the §9.20 and §1.14.1 files (their paths could not be found without a directory listing; §9.20 Th3 was checked only as §8.183 L59 and L62 quote it)
- S0662
- 00-access/, 02-FILES.jsonl, STEP1-INVENTORY-W1.md, the C194 briefs, any other review folder

## Commands and searches run

1. `wc -l` on the six C194 records, named by full path.
2. Extracted the 128 file:line pairs from R3-SETTLEMENT.txt with grep and sed into a scratch file, /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/5efbc843-db06-4834-8413-0f6779d15e69/scratchpad/r3locs.txt. Then, for each pair: `sed -n "<line>p" <file>`, a fixed-string grep for "8.188" and "C194", and `grep -oE 'CON-0080|CON-0156|CON-0214|CON-0083'`.
3. CORPUS-ALLOWED.tsv: header, then fixed-string greps for S0685, S0686, S0687, S0688, S0691, S0662, S0689, S0690, S0705 and S0717.
4. 08.00-index.md: fixed-string greps for the rows "| 8.35 | `", "| 8.147 | `", "| 8.178 | `", "| 8.183 | `" and "| 8.185 | `", to get filenames.
5. **Deviation (disclosed):** one `wc -l` used a wildcard, `08.183-*knowledge-qualification-framework*.md`, in chapter_08. It matched only the allowed §8.183 file and was immediately repeated with the full name. No other file was matched or opened.
6. `sed`/`awk` reads of the home lines listed above. `grep -nE` for claim headers in 05.04-gap-operator.md and in the §8.185 file.
7. Fixed-string greps of the settled §8.188, index L203, map L362 and TODO L22 for: "a change within", "answered", "The window shows", "agreed in direction with knowledge by comparison", "agreed in direction with S0662", "built", "a restatement (§8.185", "yields", "might be", "narrows S0685".
8. `test -e` on the single named path manuscript/chapter_08/08.SUMMARY.md, an existence test only: absent.

No git commands, no recursive search, no directory listing. Nothing was edited, and nothing was sent to any outside service.
