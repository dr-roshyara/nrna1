# S-Series: Principal decision packet — r3 (2026-10-17)

> # ⛔ DECISION PACKET — NOTHING HERE IS DECIDED, RECORDED OR AUTHORIZED

| | |
|---|---|
| **Prepared by** | Session A (researcher), under O1. Session A has read no corpus material. G-LOG-0141 (corpus reading) applies to the Professor only: item 6 of the entry, and the Principal's message of 2026-10-17 "G-LOG-0141 is allowed only for professor" |
| **Supersedes** | r1 of this file (commit `c470da83c`). r1's D1–D6 are carried over; the r1 details not repeated here remain valid (r1 is in git). r2 adds V-12, S-1, KP-1…KP-4, A-1/A-2, m-1/m-2, R-3 and the strategic question G-0 |
| **r3 (2026-10-17)** | V-12 and G-0 rewritten from two read-only evidence searches; a decision register was added. Independent review of r3: see the evidence note below |
| **Review** | r2 had an independent adversarial review (same model family, so scrutiny rather than proof): PASS WITH CORRECTIONS, 3 material findings and 15 minor ones. **r2.1** applies all of them |
| **Rule** | One decision at a time. A decision becomes real only when the Principal makes it and it is entered in the PROD governance log. Nothing here authorizes a commit, a study, a run or a corpus read unless its text says so |
| **Verified state** | PROD log `docs/knowledgeos/chronological-read/P3B-GOVERNANCE-LOG.md`, 2,231 lines: last tabled entry G-LOG-0140, followed by a free-form entry "# G-LOG-0141" (the Professor's corpus permission, extended 2026-10-17). The W branch copy is stale at G-LOG-0110; not synchronized (needs D1). W HEAD `7ba2b33a2` (S5A-COMPAT-1). 0 of 1,975 labels measured |
| **Naming** | The readiness report's "R-1" and the Kind P note's "R-1" are different items. They are renamed here: **S-1** (pass safety) and **KP-1…KP-4** (Kind P). "R-3" keeps its readiness-report meaning |

## The order I recommend

| # | Decision | Needed before | Why in this position |
|---|---|---|---|
| 0 | **V-12** What counts as "S5 data"? | everything with a "before any S5 data" deadline | Until it is ruled, no such deadline can be applied (v1.8 l.70; `CRITERIA`). Urgent since the Professor may read the discovery population (G-LOG-0141, extension of 2026-10-17) |
| 1 | **G-0** Can the programme ever say "theory found"? | any S5 data | It decides whether the rest of the programme can produce a positive answer at all |
| 2 | **D2** Test settings (B, seed, one run) with RQ-1 | any S5 data | The confirmatory test is unfair if this is fixed after the data |
| 3 | **KP-1…KP-4** Register the pre-reading theory T_P or not | any S5 data | A prediction counts only if stated before the data |
| 4 | **D3** Safety of the linkage judgements | any S5 data (v1.8 l.386) | The only remaining route to a wrong final verdict |
| 5 | **D1, D4, D5** Filing, verdict words, outside review | cheap; any time | Housekeeping and independence |
| 6 | **D6 / Run-3** Rehearsal | S5 authorization | The only operational step towards evidence |
| 7 | **R-3** Run the seal/ledger/real-data tests | S5a | Verifies the repaired code end to end |
| 8 | **S-1** Safety layer for the cross-batch passes | S5a | Shapes how S5a is built |
| 9 | **A-1, A-2** Audit completeness at the pass gate | S5a | The gate is only partly automated |
| 10 | **m-1, m-2** Two minor findings | S5a | Small; m-2 rides with S-1 |

- **Hard deadline, "before any S5 data".** Missing it cannot be repaired later; a later decision becomes a disclosed re-registration (v1.8 l.386). It applies to decisions 0–4, and also to **every** V-decision of the verdict rules not listed here: V-5, V-8, V-13 and the rest of V-2…V-11.
- **Not urgent.** D6 is needed before S5 is authorized. Decisions 7–10 are needed only before S5a, which comes after S5.

## V-12 — What counts as "S5 data"? (r3: evidence-based analysis)

- **Question.**
  - Every pre-data deadline says "before any S5 data". The phrase appears in the records from GL l.1919 and l.1934 onwards, and in the Principal's own words at G-LOG-0140 ("before any S5 data is accessed", GL l.2210). No governing document defines it (v1.8 l.70).
  - The question is where the line falls between material that only *describes* the corpus and material that *measures* it.
- **Why it matters now.**
  - The Professor may read discovery-population files, including `20-FAMILIES/` (G-LOG-0141 and its extension, GL l.2231). Family files are also inputs to S5 slice construction (GL l.811, l.850).
  - The definition decides whether that grant touches "S5 data" and whether any deadline has already passed.

**What the records already imply (VERIFIED unless marked).**
- **The records already behave as if "S5 data" means *adjudicated* data.** A third reading cannot be excluded: the phrase was repeated as boilerplate without anyone considering the question (v1.8 l.404 leaves it unsettled).
  - S5 outputs from failed or non-counting runs exist: OB0004-R2, 5 objects and 36 research records (GL l.884, l.913, l.946); the OB0018 and canary runs.
  - Yet later records, from the pre-registration amendments to G-LOG-0140, all say "before any S5 data" as if the deadline were still open (GL l.1919, l.1934–2125, l.2179).
  - OB0004-R2 was even authorized as a production run "up to AUDITED" (G-LOG-0046, GL l.864–874). It FAILED before any human H-06 acceptance (GL l.887, l.921, l.955).
  - The canary runs (GL l.1660–1713) also produced outputs, which were read, but "any §21 audit or H-06 act" was not authorized (l.1670). AM-2 (l.1695): a label is measured iff "H-06 ACCEPTED … 0 labels are measured today". See the decision sheet `20261017_PRINCIPAL-DECISION-SHEET-V12-G0.md`.
  - B1 also says "before any S5 output exists" (l.5), written after those outputs existed, and "none before **adjudicated** S5 data" (l.97). OP l.194 says "Before adjudicated S5 data exists".
- **Discovery material is not S5 output.** G-LOG-0127 ruled a discovery-search read "pre-S5 discovery input; … not S5 output" (GL l.2036).
- **S5 reads a subset of the discovery population:**
  - 1,975 Tier U/Z labels out of 2,452 discovery labels (GL l.417; P3b l.1907);
  - S5 readers open the same source files (P3b l.1862, l.1035).
  - Reading discovery sources therefore exposes the raw text that S5 will judge, but none of S5's judgements (INFERRED).
- **The hold-out has its own regime**, keyed to the unseal, not to "S5 data" (GL l.391, l.848; B1 l.87).

**Object classes and my recommended treatment**

| Class | Examples | Is it S5 data? | Why |
|---|---|---|---|
| 1. S5 reading outputs **submitted to H-06 adjudication** (accepted or not) | objects, registers, P1-gap records of a batch put to the human acceptance decision; the decisions | **Yes**: the core | These are the measurements the pre-registered tests consume. Adjudication is the first point at which a human necessarily sees them, so seeing them allows choosing after results (OP l.191; B1 l.97; OP l.194) |
| 2. Anything **derived** from class 1 | S5a/S5b records, prereg_v2 outputs, θ_D, audit results on accepted records | **Yes** | Same information, processed (v1.8 l.139) |
| 3. Outputs **never submitted to adjudication** | rehearsal and fake-data runs (run-3), the failed OB0004-R2 runs, earlier canaries; outputs read by H-06 reviewers before the decision | **No** for the deadline, but every reader is **exposed** (role rule) | Otherwise the deadline has already passed (see the evidence above); fake data carries no corpus outcome |
| 4. **Preparatory artifacts** built from the frozen inventory | batch manifests, per-label slices, bundles, the Freeze 2 sample selection, the D-ETR-0 manifests (H-6) | **No** (they carry no outcome), but reading them is **corpus exposure** (class 5) | They select or assemble inputs; they contain no S5 judgement |
| 5. **Discovery-population sources and inventory** | corpus files, 20-FAMILIES, the discovery search, the sample plan | **No** (G-LOG-0127), but reading them is corpus exposure | Raw text, not measurement |
| 6. **Hold-out** H-19, the seal list, quarantine | — | **Separate regime**: never "S5 data", always forbidden until the unseal | B1 l.87, ADD §6 |

- **Recommended trigger: first submission to adjudication.**
  - The deadline passes when the first S5 batch output is submitted to an H-06 acceptance decision, recorded in the H-06 acceptance record (`audit-p3b/S5-ACCEPTANCE.jsonl`, written by `p3b_s5_accept.py`).
  - This interprets the Principal's word "accessed" as the moment adjudicated data first exists. That is the earliest moment a human must see a measured outcome.
  - It is an **interpretation**, disclosed as such, not the literal "accessed".
  - It is consistent with every record above, and it is auditable, where "first access by anyone" is not (v1.8 l.72).
- **Complementary role rule** (separate decision; a recommendation, not a record).
  - Classes 3–5 expose raw corpus text or unadjudicated outputs. A session that has read them could tailor a "prediction" while still being "before S5 data".
  - **Recommendation:** the **sessions** that draft or formalise a pre-data candidate (Kind P), or write hold-out predictions, must have **no** class 3–5 exposure. The Principal's act of registering is not covered: the Principal, as corpus author, is exposed by definition. That residual is disclosed in the registration record.
  - There is no disclosure escape. The Professor is barred in any case from writing hold-out predictions and from linkage judging (G-LOG-0141 item 5).
  - prereg_v2 itself was designed after the discovery phases had read corpus files. Its corpus-informed origin should be stated in the record (INFERRED from the P1–P3a sequence).
- **Options.**
  - (a) **Adjudication reading:** classes 1–2, deadline at the first submission to H-06. **Recommended:** it is consistent with B1 l.97, OP l.194 and the later records, and it is auditable.
  - (b) **v1.8 narrow** (l.70, l.404 (a)): "S5 labels, outputs and results derived from them", access-triggered.
    - This covers **all** outputs, including the failed OB0004-R2 runs, which were seen.
    - Taken literally, the deadline has then **already passed**, and every pre-data decision, including the prereg_v2 amendments, would be a disclosed re-registration.
  - (c) **Broad** (v1.8 l.404 (b)): also the S5 batch inputs (class 4).
    - The 20-FAMILIES part of the G-LOG-0141 extension then reaches S5 inputs.
    - The Principal must rule on the Professor's exposure and on the G-LOG-0140 fragment print.
  - (d) **No definition.** Every "before any S5 data" deadline stays unappliable (`CRITERIA`).
- **Consequences for the verdict.**
  - (a) keeps all pre-data deadlines open until the first adjudication, and makes their passing unambiguous.
  - (c) may already have consumed part of the deadline for some sessions, which narrows who can still register Kind P candidates.
  - (d) blocks adoption of the verdict rules.
- **Exact decisions required (two, separate).**
  1. "V-12 = (a)/(b)/(c). Under (a): S5 data = S5 batch outputs submitted to an H-06 acceptance decision, plus all results derived from them. The pre-data deadline passes at the first such submission, as recorded in the H-06 acceptance record (`audit-p3b/S5-ACCEPTANCE.jsonl`). This is a disclosed interpretation of 'accessed'."
  2. "Role rule: the sessions that draft or formalise Kind P candidates or write hold-out predictions must have no exposure to corpus sources, slices or unadjudicated S5 outputs: yes / no."

## G-0 — Can the programme ever reach "ROBUST THEORY FOUND"? (r3: evidence-based analysis)

**The two sides, exactly.**
- **Out-of-sample confirmation is required. The order is adopted; the hard condition is only proposed.**
  - **Adopted:**
    - OP §27 (l.273) and OP §13 (l.152): "theory candidate → independent corroboration → canonical theory → final verdict".
    - Frozen B1 l.87: the sealed hold-out "is the corroboration set … opened only after a candidate theory is frozen".
    - The adopted P3b v1.7 l.1388–1389: PREDICTIVE needs "≥ 1 hold-out prediction scored PREDICTION-CONFIRMED", and THEORY-SUPPORTED needs PREDICTIVE.
  - **Proposal only** (v1.8, not adopted; G-LOG-0140): V-2 (ii), CA-9, P-4 and §11.3 (f) turn this order into a hard condition for ROBUST.
- **Scoring is currently prohibited, but the question was deferred, not closed.**
  - **The breach** (GL l.810). A quarantine scanner run by a reviewer printed **one** family-file name, "probably a hold-out label name", in that **reviewer agent's tool output only**. It is not in any report, artifact or commit, nor in the orchestrator's or any S5 agent's context. No research records were produced.
  - **The ruling** (GL l.848, G-LOG-0045): H-19 stays sealed, with "no unseal, no S5c scoring … **S5c requires a separate human decision**".
  - **ADD §6** (l.162–163): after a breach, "the human then decides whether predictions may still be scored". That decision has **never been taken**: P3B-ESC-0001 is still open (GL l.870, l.2217).

**Conclusion (DERIVED).**
- **Conditional on G-0.1:**
  - If the prohibition becomes permanent, a positive verdict fails under **both** sets of rules: the proposed ones (V-2 (ii), §11.3 f), and the adopted P3b, where THEORY-SUPPORTED needs scored hold-out predictions (l.1388–1389).
  - If you rule the hold-out scoreable, both remain reachable.
  - The scoreability question has never been decided (ADD §6; P3B-ESC-0001 still open), and it is yours.
- A second point holds under every option: the hold-out comes from the same programme. Confirmation on it is **out-of-sample within the programme**, never *independent* corroboration in RA-15 D's sense (ARCH l.418–424; v1.8 V-4). Any positive verdict must say so.

**Alternatives**

| | Option | Falsifiability | Leakage risk | Validity of confirmation | Reachable verdicts |
|---|---|---|---|---|---|
| **G0-A** | **Rule the hold-out scoreable under containment** (ADD §6), with the primary analysis fixed before the unseal. Conditions: (1) the reviewer session that saw the name holds no further role; (2) predictions are frozen and hashed before the single unseal (B1 l.87; ADD l.268 "one unseal, no changes after"); (3) scoring is done blind by a session with no corpus exposure; (4) **primary analysis: all hold-out labels included**, because the exposed name had no path to any theory role (GL l.810), and identifying it in order to exclude it would itself re-expose sealed information. Alternative (4′): exclude it only by a script-only step that reports counts, never names, fixed before the unseal | **Strong**: predictions can fail on unseen material | **Small and bounded**: one probable *name*, no content, only in one reviewer's tool output, never reached a theory builder (GL l.810). This rests on that record | Out-of-sample within the programme, but only on the corpus **periphery**: the hold-out is not a representative sample (P3b L-9, l.3087). Excluding one label leaves the Holm family unchanged and costs negligible power, provided no stratum falls below n_s ≥ 10 (GL l.654) | ROBUST / NO COHERENT / OPEN |
| **G0-B** | **Prospective hold-out**: new corpus material created after a cutoff (P3b L-9 l.3087: "deferred to P5 on new material") | Strongest in principle: the material did not exist when predictions were made | **Reflexivity**: the corpus authors (the Principal with AI sessions) could, knowingly or not, write toward a known theory. The theory must be withheld from authors until scoring, or the result discounted. Also slow, and representativeness is unknown | Out-of-sample in time, within the programme; undesigned | Same as A, later |
| **G0-C** | **Internal temporal split** within S5: the recovery pass sees only records dated ≤ t and predicts the later ones | Moderate | **High**: S5 readers see everything, and only 916 of 2,779 files have dated positions (v1.8 F10). It needs a blinded recovery pass fixed before any S5 data (V-13 α) | Pseudo-out-of-sample. It does **not** satisfy B1 l.87 as corroboration | Only with a recorded departure |
| **G0-D** | **V-2 (i)**: a core of the pre-registered Kind P tests may be called robust, with "no out-of-sample test" wording | Weak for content: it confirms how the corpus was written (T_P), not what it says | None new | No out-of-sample test. A recorded departure from OP §27 and §13 / F1 and B1 l.9 / l.87 (v1.8 l.394); also needs C1, V-5, V-8 and a J1 ruling (l.191) | ROBUST for a process theory only |
| **G0-E** | **Keep the prohibition and V-2 (ii)** | — | None | None | NO COHERENT / OPEN only |

- **Superseded (2026-10-17):** the scoreability ruling (G-0.1) is now recommended as **(C) defer**, with defined criteria for reconsidering (decision sheet §4a), because of a second open exposure question (G-LOG-01xx §6) and the four unenforceable safeguards. G0-A below remains the design for when you reconsider.
- **Original recommendation: G0-A with primary analysis (4), V-2 (ii) unchanged, and G0-B commissioned as a design study only.**
  - **Why A:**
    - The breach is the smallest possible kind: a single name, held by one non-theory session, and not propagated.
    - The rules themselves anticipate exactly this decision (ADD §6).
    - Containment keeps the hold-out's purpose intact, so nothing is weakened, reopened or re-registered.
  - **Why B as a study:**
    - It is the only route to material that is new in time.
    - Its reflexivity risk must be designed out before it counts.
  - **Why not C or D:** both lower the standard of confirmation, and D only ever reaches a process theory.
  - **Risk of A:** the claim that the name was never propagated rests on the record at GL l.810. If a later finding contradicts it, the fallback is (4′): the script-only, counts-only exclusion, fixed and recorded before the unseal. The positive verdict would still be limited to the periphery (L-9).
- **What A does not do.**
  - It does not unseal anything now. The unseal remains the single act after a candidate theory is frozen (B1 l.87).
  - It does not adopt v1.8.
  - It changes no pre-registration.
- **Exact decisions required (separate).**
  1. **ADD §6 scoreability ruling for P3B-ESC-0001:** "H-19 predictions may be scored at the single authorized unseal, under containment conditions (1)–(3) with primary analysis (4) [or (4′)]" / "may not be scored".
  2. **V-2:** (i) / (ii).
  3. **Optional:** "Commission a design study (documents only) for a prospective hold-out (G0-B), including reflexivity controls."

## D2 — Settings for the confirmatory statistical tests (with RQ-1)

- **Question.** How many random reshuffles each test uses (B), which random starting number (seed), and the rule that the test is run exactly once.
- **Verified conflict:**
  - Freeze 1 says B = 9,999 and a seed drawn from the operating system's secure random generator (B1 l.68; G-LOG-0094 lists B = 9,999 as frozen and the seed as "not authorized", so it was never drawn).
  - The frozen code defaults to B = 999 with a fixed seed of 20260927, and both can be overridden at run time (`prereg_v2.py` l.309, l.361-362).
  - B = 999 was decided only for H5 (G-LOG-0122/0124). H5 was then still confirmatory; it moved to the exploratory family at G-LOG-0126.
  - **One B for everything.** The code's `run()` passes a single B to H1, H2, H4 and to the exploratory H3 and H5 (`prereg_v2.py` l.309, l.339, l.343).
  - The H2 power threshold "≥ 58 dated relations" is stated "at B = 999" (G-LOG-0135 #1).
  - No single-run rule exists anywhere.
- **RQ-1 (exact).** Freeze 1 says no later observation may change hypotheses, estimands, thresholds, null models, sampling or decision rules (G-LOG-0094). prereg_v2 changed several Freeze 1 elements by disclosed, pre-data acts (G-LOG-0118…0137, freeze G-LOG-0137), and the H5 change of B is one of them. No record says whether such disclosed pre-data changes are permitted under that clause.
  - **For:** OP l.191 permits a "governed, disclosed re-registration".
  - **Against:** G-LOG-0094 also says that findings are "never patched into the frozen design".
- **Statistical consequences (computed earlier and recorded in the Professor handoff, Annex 2; Session A).**

  | | B = 999 | B = 9,999 |
  |---|---|---|
  | smallest attainable p | 0.001 | 0.0001 |
  | Monte Carlo error of p near the Holm first-step level 0.05/3 ≈ 0.0167 | ≈ 0.0040 (24% of the level) | ≈ 0.0013 (8%) |
  | H2 power ≥ 0.8 at m dated relations | every m ≥ 58 | m = 55, 58 and every m ≥ 60; **not** 56, 57, 59 (discreteness of the critical count) |
  | compute | 1× | ≈ 10× (absolute time not measured) |

  - **Monte Carlo error.** With 999 reshuffles, a p-value near the cut-off can land on either side by chance. 9,999 makes the confirmatory decision about 3× more stable.
  - **Power.** 9,999 is **not** uniformly more powerful. The frozen code evaluates power at the *observed* m for the B actually used, so the rule works under either B; only the one-line "≥ 58" summary does not carry over.
  - **Seed.** Any seed fixed before the data is statistically valid. A recorded secure draw adds auditability, not validity. Running the test more than once and keeping the best result is the real danger, which is why a single-run rule is needed.
- **Options.**
  - (a) **Keep B = 9,999** for H1, H2 and H4; draw the seed in a separate recorded act before any S5 data; require one run with all runs reported; restate the H2 threshold for 9,999 (one deterministic calculation, by authorization). Because `run()` uses one B, (a) needs a sub-choice for the exploratory H5:
    - (a1) H5 also runs at 9,999 in the same single run. This is a disclosed pre-data change of G-LOG-0122/0124 and needs no code change.
    - (a2) H5 stays at 999. This needs either a code change (a separate B per family: new pre-registration version, review, freeze) or a second run, which conflicts with the single-run rule.
  - (b) **Re-register B = 999**, consistent with the later records. Seed and single-run rule as in (a). No code change, because H5 already uses 999.
  - (c) **Defer.** No confirmatory test can be run.
- **Recommendation: (a) with (a1).**
  - It follows the only explicit freeze of the confirmatory B.
  - It gives about 3× lower Monte Carlo error at the decision threshold.
  - It needs no code change; the cost is compute, plus a disclosed change of H5's exploratory B.
- **Counterargument for (b).** It matches every later record and the reviewed power figures.
- **RQ-1, both options.** Record that prereg_v2 is a governed, disclosed re-registration of the Freeze 1 elements changed by G-LOG-0118…0137, with B explicitly re-affirmed.
- **Unlocks.** A runnable confirmatory analysis once S5 data exist.
- **Exact decision required.** Draft record for (a1), amending r1's draft: "Confirmatory B = 9,999 per test for H1, H2, H4 as frozen (B1 l.68); the exploratory H3 and H5 run at the same B in the same single run (a disclosed pre-data change of G-LOG-0122/0124 for H5); the analysis seed is drawn by OS CSPRNG in a separate recorded act before any S5 data; exactly one run of `run()` with these parameters is made and reported; the H2 NR-P threshold is restated for B = 9,999. prereg_v2 is recorded as a governed, disclosed re-registration of the Freeze 1 elements G-LOG-0118…0137 changed."

## KP-1…KP-4 — Register the pre-reading theory T_P before any data?

- **What T_P is.** A candidate *process* theory, "staged maturation with forward revision", assembled by Session A from the protocol and the frozen hypotheses H2 and H4 **without reading the corpus** (`20261017_KIND-P-CANDIDATE-THEORY-STRUCTURE.md`). It is about how the corpus developed, not about KnowledgeOS content.
- **Why the timing decides fairness.**
  - A theory stated before the data can fail, so its success means something.
  - A theory written after looking can always be made to fit, so its success means little.
  - The verdict rules therefore require pre-reading ("Kind P") theories to be registered by a hash in the governance log **before any S5 data** (v1.8 P-5 item 3, l.78). Anything later is "POST-HOC-ASSEMBLED": it is reported but can never count (l.82, l.274).
  - What "S5 data" covers is itself open (V-12, the Principal's own term).
- **Terms.**
  - v1.8 P-1 to P-5 are principles of the verdict rules: P-1 what the verdict is about; P-2 layered reporting; P-3 corpus-internal replication; P-4 that content claims count only through prediction; P-5 registration timing.
  - The four Kind P *decisions* are those of the Kind P note §9, renamed KP-1…KP-4 below.
- **Constraint from G-LOG-0141, as recorded.** Item 5 bars the Professor from four roles: measurement, auditing, linkage judging and writing hold-out predictions. The J1 ruler (KP-2) is a linkage judge and is therefore covered.
- **Further constraint, DERIVED by Session A and not in the record.** The Professor should also not register T_P, draft its formal object, or feed corpus-informed changes into its wording. A Kind P candidate counts only as a *pre-data* statement (v1.8 P-5). Wording shaped by corpus reading would make it a theory fitted to observations in all but name. This is for the Principal to rule.

| Item | Question | Options | Recommendation and evidence |
|---|---|---|---|
| **KP-1** | Register T_P (or another Kind P theory)? | (a) T_P / (b) another formulation / (c) none | **Depends on G-0.** If G-0 = V-2 (ii), choose **(c)**: a registered T_P can only *block* "NO COHERENT THEORY FOUND" and can never make "robust" possible (note §8 Q6 table, l.206). If G-0 = V-2 (i), choose **(a)**, but only if the C1 observer model is also planned (CA-8). Known weakness: H2 on predecessor relations largely reflects the reading protocol's ordering rule (note Q3, F1+F3), so it may confirm the method rather than the corpus |
| **KP-2** | If registered: are H2 and H4 linked through one formal object (J1)? | linked / not linked | **No recommendation.** It is a judgement, to be made blind by a ruler who has not read the corpus, so neither the Professor nor the drafter. If not linked, T_P is disposed of and registration is pointless |
| **KP-3** | Should T_P's formal definition be drafted by someone other than the J1 ruler? | yes / no | **Yes** (note §9 R-3). The wording of the formal object decides KP-2 (note Q5, the "drafting lever"). DERIVED addition, not in the note: the drafter should also be someone who has not read the corpus |
| **KP-4** | Commission V-11, a pre-data powered criterion under which H2 or H4 counts as *refuted*? | commission / not | **Only if KP-1 = (a).** Without it, a registered T_P whose J1 ruling is "linked" cannot be refuted by its test results, and "NO COHERENT THEORY FOUND" stays blocked (v1.8 §11.3 d; note l.202). Disposal by other routes, e.g. J1 "not linked", remains possible. Needs a synthetic power study and a new pre-registration version before any S5 data |

- **Exact decision required.** "KP-1 = (a)/(b)/(c)", taken after G-0. If (a): KP-2 ruler named, KP-3 drafter named (neither the Professor), KP-4 commissioned or not. All before any S5 data, and V-12 settles what that means.

## D3 — Safety of the linkage judgements (unchanged from r1)

- **Question.** The verdict depends on judgements that two claims are linked. If such a judgement is wrong, the final verdict can be wrong. The rules also contradict themselves on disputed judgements: "unruled until resolved" (v1.8 l.69) versus "J5 resolution" (l.270, l.313). Either option must fix one reading.
- **Options.**
  - (a) Two independent blind judgements per pair, and a pair counts only if both agree. Needs rules v1.9 and double the judging work. Two AI sessions of one family may share errors. **New in r2:** the Professor is excluded as a judge (G-LOG-0141 item 5).
  - (b) One judgement, with the gap disclosed in every verdict. Disclosure does not prevent a wrong verdict.
  - (c) Defer. The rules stay unadoptable.
- **Recommendation: (b).** Each of the last four rule-adding rounds introduced new defects. **Counterargument:** (a) is the only option that lowers the risk; choose it if a false verdict is much worse than an OPEN one.
- **Exact decision required (b).** "N-a/C-4 = declared limitation: failed, repeated or re-resolved J1/J3 audits are accepted as a final, pre-data limitation; every outcome wording discloses them with full history; the [pair-level, v1.8 l.69] conflict reading applies; disclosure is acknowledged not to prevent a false definite verdict."

## D1, D4, D5 (unchanged from r1, summarized)

- **D1, filing.**
  - **Question.** Where the official records live.
  - **Recommendation (a).** The PROD log is the only authoritative copy. State files are committed path-scoped on PROD's branch; research artifacts stay on `s-series/s5-r7-v29-repair`; nothing is moved or rewritten.
  - **New in r2.** Record that the stale W copy of the log (to G-LOG-0110) is not authoritative. Ask whether the free-form "G-LOG-0141" should be re-entered in the tabled format; its content stays unchanged.
- **D4, verdict words.** Adopt the three outcome names only: ROBUST THEORY FOUND, NO COHERENT THEORY FOUND, OPEN — INSUFFICIENT EVIDENCE (with reasons).
  - **Recommendation:** adopt, vocabulary only.
  - r1's draft record says "V-2 … remain[s] unadopted". If G-0 is decided first, the record must exclude V-2 from that list.
- **D5, outside review.**
  - **Question.** Have the core statistics checked by someone outside this model family: the validity of the confirmatory tests and Holm under A1–A4, D2, and H2's independence reading.
  - **Options:** a qualified human statistician (strongest) / a reviewer of a different model family / none.
  - **Recommendation:** a human statistician.
  - Drafting the request is a document-only task for which **no explicit authorization is recorded**. r1 assumed it was permitted. Both drafting and sending need your go-ahead.

## D6 / Run-3 and R-3 — two different operations

| | **Run-3** (D6) | **R-3** |
|---|---|---|
| What it is | Dress rehearsal of the S5 reading pipeline with **fake** data: 6 runs, pass criterion brief r5 §5 | Running the existing **automated tests** that need the hold-out seal file, the ledgers or real data. 9 S5 test modules could not load and ~23 had refused reads under Session A's guard (`20261017_S5A-COMPAT-1-REPAIR-EVIDENCE.md` §5) |
| Already authorized? | **G2 yes**, execution **deferred**: G-LOG-0117 (G2, brief r5, sha `472cb95a…`); Decision C is DEFERRED until the quiet period holds and the preflight prints `PREFLIGHT-OK` (GL l.1906). All 52 package files were verified intact on 2026-10-17 | **No** |
| Who performs it | **The Principal**, from a plain terminal: stop every AI session, editor and git tool on PROD and its worktrees; preflight P1–P5 until it prints exactly `PREFLIGHT-OK`; type `QUIET`; launch | A fresh, read-only headless session named in the act, with a stated read scope covering seal metadata, ledgers and test fixtures. Precedent: the r5 review session re-ran the 391 then-existing tests (G-LOG-0117) |
| Must not | be simulated, pre-run or bypassed by any session | run during the run-3 quiet period; be run by Session A or the Professor (O1 and G-LOG-0141 roles) |
| Interaction | Run-3 uses the instrument pinned at `4e1636f…`. The D-R1 repair (`7ba2b33a2`) does not touch it | Verifies `7ba2b33a2` end to end (snapshot `main()`, S5a CLI chain) |

- **Recommendation:** schedule run-3 when convenient. Authorize R-3 any time before S5a, outside the quiet period.
- **Exact authorization for R-3.** "Authorize a fresh read-only session to run `test_p3b_s5*.py` in W at `7ba2b33a2` with read access to [scope]; report per-module results; no writes outside temp."

## S-1 — Should the cross-batch passes (S5a/S5b) run under the R7 safety layer?

- **Question.** S5 batches run under the R7 "trust root":
  - a harness witness;
  - a manifest of every input;
  - a byte-mode reader that refuses anything not listed.

  The cross-batch passes were designed earlier. They read whole files through the older reader mode under run IDs `OA####-R2`, protected only by their own gate (G-13) and an audit (readiness report §8, R-1).
- **Why it matters.** The cross-batch passes are where the evidence for a theory is assembled. Under the proposed (unadopted) verdict rules, an independent reviewer must reproduce the registration evidence and every qualifying finding with its evidence (v1.8 N6). Without a witnessed input manifest for the passes, the record of which inputs the analyst actually read rests on the analyst's own log.
- **Options.**
  - (a) **Keep the passes outside R7.** Record a declared limitation and rely on G-13 plus the cross-scale audit. Cheapest, but the weakest audit trail.
  - (b) **Bring the passes fully inside R7:** witness, input manifest and byte-mode reader, with pass run IDs in R7 form. This changes the allowlist (`p3b_s5_common.py` l.63), the pass plan (l.112) and the pass-contract template (l.47), all of which hard-code `OA####-R2` (readiness report §9, R-4d; the contract itself has `--run OA####-R2` at l.18). The frozen pass contract's hash and the approved pass plan's `output_sha256` both change, so it needs an EP-01 plan, tests first, and probably a pass rehearsal.
  - (c) **Partial:** add only the input manifest and witness log to pass runs and keep the reader and run IDs. Less code, but a hybrid model that has never been tested.
- **Recommendation: (b), decided now and implemented later.** R7 was adopted (G-LOG-0085/0088) so that batch reads are witnessed and reproducible. The passes carry the reads that matter most for a theory, and any final reproduction requirement (such as v1.8 N6, if adopted) would benefit from the same guarantee. There is no schedule pressure, because S5a follows S5. **Counterargument:** (a) costs nothing and the existing gate fails closed. Choose (a) if engineering capacity is better spent on S5.
- **Exact decision required.** "S-1 = (a)/(b)/(c)". If (b) or (c): authorize drafting an EP-01 plan only.

## A-1, A-2 — Completeness of the pass gate

Source: readiness report §9 (worker plus independent reviewer).

- **A-1, the cross-scale audit.** The protocol (§21 item 6) requires an independent agent to re-derive the corpus-wide and cross-object findings from the evidence the participants used. **No tool exists.** Of the per-batch tools, `p3b_s5_audit_record.py` refuses pass runs; `p3b_s5_audit_sample.py` would accept a pass directory, but only samples per batch.
  - **Option 1:** manual audit with a written checklist and a recorded, seeded sample. Low cost, but judgement-heavy and harder to reproduce.
  - **Option 2:** build tooling. It is mostly sampling and bookkeeping; the re-derivation stays a judgement.
  - **Recommendation:** manual, plus automate only the deterministic part, the seeded sample draw. The judgement cannot be automated anyway.
- **A-2, G-13 clauses that no script enforces.** Seven are unenforced:
  - candidate and snapshot hashes matched against the pass record;
  - every candidate dispositioned;
  - the counts of independent occurrences;
  - historical wording in time-spanning records;
  - Tier-X exposure;
  - the blinding level;
  - that no DESCRIPTIVE or CONTROL set counts as an occurrence.

  **Recommendation:** automate the five mechanical clauses (hashes, dispositions, counts, blinding level, DESCRIPTIVE/CONTROL); they are deterministic and cheap, and they make the final reproduction mechanical. Keep the other two as a manual checklist with recorded evidence: historical wording, which is a judgement, and Tier-X exposure, which is a classification check and could be automated later.
- **Known false-refusal risks.** These fail safe, but would stop a valid pass: G-13 demands an anchor where batch evidence may hold only a quote; and the hub-absence scan flags embedded hub records. Fix them with A-2 if it is authorized.
- **Exact decision required.** "A-1 = manual / tooling; A-2 = automate the mechanical clauses (EP-01 plan) / manual checklist" before S5a.

## m-1, m-2 — Minor findings (separate decisions)

- **m-1.** Two new regression tests (duplicate batch; missing objects file) would also pass on the old code, because both raise the same error type. Checking the error *message* makes each test prove its own rule.
  - **Recommendation:** authorize. It is tests only, low risk, and changes no contract.
  - *Decision:* "Authorize m-1: `assertRaisesRegex` on the two tests; RED = the stricter assertions fail against the old l.43 regex, GREEN = they pass on `7ba2b33a2`; one review; commit."
- **m-2.** The frozen pass contract §A.2 says "set key" where it means the blinded `unit_key`. Fixing it changes the frozen contract and its hash.
  - **Recommendation:** fix it together with S-1 (b), which changes the contract anyway. Otherwise keep it as a recorded ambiguity.
  - *Decision:* "m-2 = with S-1 / standalone amendment / record only."

## Decision register (r3): one row per separate approval, no bundling

| Item | Depends on | Risk if wrong or late | Recommended | Authorization needed | Can proceed now? |
|---|---|---|---|---|---|
| V-12 S5-data definition | — | deadlines unappliable | (a) adjudication reading | Principal ruling | ruling only |
| V-12b role rule | — | leakage through corpus-exposed registrants or predictors | yes | Principal ruling | ruling only |
| G-0.1 H-19 scoreability (ADD §6) | — | a positive verdict is impossible, or a contaminated test | scoreable under containment (1)–(3), primary (4) | Principal ruling | ruling only |
| G-0.2 V-2 | G-0.1 | a weak positive verdict (i), or a dead end (ii without G-0.1) | (ii) | Principal ruling | ruling only |
| G-0.3 prospective hold-out study | — | none (documents only) | commission | Principal act | no |
| D2 B / seed / one run, with RQ-1 | V-12 (deadline) | an unfair or unstable confirmatory test | (a) with (a1) | Principal act; the seed draw is a separate act | no |
| KP-1…KP-4 | G-0.2, V-12, V-12b | a permanently blocked "no theory" result, or a fitted "prediction" | per G-0.2 (none under ii) | Principal act per item | no |
| D3 linkage safety | V-12 (deadline) | a wrong final verdict | (b), or (a) if errors are costly | Principal act | no |
| other V-decisions (V-5, V-8, V-13, …) | V-12 | rules changed after results | in v1.8 order | Principal act each | no |
| D1 filing | — | split records | (a) | Principal act | no |
| D4 verdict words | G-0.2 wording | none | adopt | Principal act | no |
| D5 outside review | D2 | errors shared by one model family | human statistician | drafting and sending: Principal | no |
| D6 / Run-3 | none open | — | schedule when ready | G2 approved (G-LOG-0117); execution DEFERRED (Decision C, GL l.1906) until the quiet period holds and the **Principal-run preflight prints `PREFLIGHT-OK`** | Principal only |
| R-3 restricted-path tests | not during the run-3 quiet period | an unverified end-to-end path | fresh read-only session | Principal act naming session and scope | no |
| S-1 pass safety layer | before S5a | weak audit trail for theory reads | (b), plan only | Principal act; then EP-01 plan approval | no |
| A-1 cross-scale audit | before S5a | an incomplete corroboration audit | manual plus seeded sample tool | Principal act | no |
| A-2 G-13 checks | before S5a | unchecked gate clauses | automate 5, checklist 2 | Principal act; then EP-01 plan | no |
| m-1 test assertions | — | weak regression evidence | authorize | Principal act | no |
| m-2 contract wording / hash | S-1 | analyst ambiguity | bundle with S-1 (b) | Principal act | no |
| D-ETR-0 plan | T-1 (theory-track) | tooling with no user | approve; implement after T-1 | plan approval + placement ruling + H-6 | draft done; nothing more |
| Commit this packet / readiness report / H4 addendum | — | records only local | commit, path-scoped, in W | Principal permission (each) | no |

## What can proceed now, without a new decision

- **D-ETR-0 EP-01 plan — drafted and reviewed. Not approved; nothing implemented.**
  - G-LOG-0125 requires an approved plan before implementation.
  - Draft: Session A scratchpad, `d-etr-0/20261017-D-ETR-0-EP01-PLAN-DRAFT.md`, sha `602fa5dd…90ac`.
  - Review: PASS WITH CORRECTIONS, then a re-review; all findings are applied.
  - **Its own recommendation:** approve it, but implement only after the theory-track T-1 decision. Under O1 the reader and manifest tools have no user before S5b.
  - **Your rulings needed** (plan §9, H-1…H-11), including:
    - where the code lives, given "outside PROD's `.git`", which W does not satisfy;
    - where the plan itself lives (convention: `docs/plans/`, inside PROD);
    - whether building a manifest from frozen inventory metadata counts as a corpus read (H-6).
- Everything else above needs a decision.

## The single highest-priority next action

**The Principal takes the two rulings that only the Principal can take: V-12 (what counts as S5 data) and G-0.1 (whether the sealed hold-out may still be scored, under containment).**
- Together they decide whether every pre-data deadline can be applied.
- They also decide whether the programme can still reach a scientifically meaningful positive verdict.
- G-0.2 (V-2), D2 and KP-1…KP-4 follow in the same sitting.
