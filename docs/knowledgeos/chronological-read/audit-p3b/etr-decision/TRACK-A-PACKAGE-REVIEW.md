# Review: TRACK-A-AUTHORIZATION-PACKAGE.md (independent, read-only, 2026-10-11)

**VERDICT: REPAIR_REQUIRED.** The citations are accurate. But the package leaves out the designed P3b channel for cross-label theory and a governance note directly on point. It also misstates what Decision A1 means, presents an arguable architecture mapping as FACT, and its proposed reader channel cannot be used as specified. The pre-registration firewall covers only part of the contamination surface.
Paths below are relative to `docs/knowledgeos/`. GL = `chronological-read/P3B-GOVERNANCE-LOG.md`. P3b = `chronological-read/prompts/20260924_2311_p3b-phase1-continuation-protocol-v1.7.md`. No corpus, ledger data, hold-out, reviews/** or F-Series content was read.

**Citations checked and accurate:** GL:388, 391, 431, 1380, 1715-1718, and the "Not authorized: … corpus reads" rows at 1718, 1729, 1743, 1759, 1779, 1805, 1868 and 1908 (all eight acts G-LOG-0110…0117). S-SERIES-OPERATING-PROTOCOL:226. ARCH:52-73, 113, 304, 306, 357-361. RESEARCH-LEDGER:43-56 (the same lines in PROD and in the s5-g1 worktree). Decision package:265-281. P3b:131-140 and 1557-1570.

## Findings
1. **MAJOR: the "S5 has no cross-label theory" row is misleading, and the REJECT consequence is false.** P3b §0.5 (l.127), §1B (layers B/C live in the research register, §13) and §9D/§9E (l.738-780) already define CROSS-OBJECT and CORPUS-scale theory-candidate passes. The §9E corpus pass runs after S5a. §9E also says "This is not a corpus re-read (D-04)", and OMQ-14 (l.2153) says a corpus-wide re-read would restart P1. So "Track A is layer B/C only" does not separate it from P3b. "Theory then rests only on per-label reconstructions and H1–H5" (§6) is also wrong. *Repair:* cite §9D/§9E/§13; state what Track A adds beyond §9E; state how it complies with D-04 and OMQ-14.
2. **MAJOR: an on-point record is missing.** G-LOG-0028 (GL:561-616) is the human-supplied theory-synthesis direction. It is non-normative, marked "Applicable post-S5b only", and says a synthesis methodology "shall be defined in a separate, versioned charter after S5b". Track A is a deliberate departure from it, and the package does not say so. *Repair:* add it as FACT and mark T-2 as a departure from it.
3. **MAJOR: the reader channel cannot be used as proposed (§5.1 vs §5.7/§5.8).**
   - `scripts/p3b_read_source.py` accepts only S4/S5/PX run-id and batch patterns (l.118-122, 197). It logs to `ledger-p3b-r2/<run>/READ-LOG.jsonl` or `pilot-s5-decomp/` (l.101-102).
   - So Track A needs a new run namespace and log root. That is a tool change. The alternative is to write into the production ledger path or pose as S5 runs.
   - A clone outside PROD would also need the corpus and seal lists.
   - G-LOG-0117's quiet period (F5, GL:1896) stops every session on PROD and its worktrees. The run-2 failure came from exactly such a concurrent session (G-LOG-0116).

   *Repair:* add a separate engineering decision for the reader namespace, log root and clone contents, using synthetic data first. Add a quiet-period rule. Make T-2 conditional on both.
4. **MAJOR: T-1 misstates Decision A1, and its gating logic is wrong.**
   - A1 actually asks: "Should the S-Series have a declared architecture above v3.5 + P3b?" (pkg l.265).
   - Option A means *no* architecture above v3.5 + P3b (l.31), and it is "operationally identical" to DEFER (l.34). Yet §4 and §8 let A unlock T-2.
   - Only B or C makes v1.2 govern. Even then, A3 decides whether theory work moves to Phase 2 "running early under RA-13". A4 decides the ACL gates, which exist only in F-lane or unadopted protocols (l.39-43).

   *Repair:* the prerequisite should be "A1 ∈ {B, C}, plus A3 = Phase 2, plus A4". A or DEFER means no T-2 under v1.2.
5. **MAJOR: the Phase-2A mapping is stated as fact but is contestable (§3).**
   - RA-13 lets Phase 2 begin once "a sufficiently coherent Theory Object, Thread or cluster exists" (ARCH:365). Those are Phase-1 artifacts.
   - RA-14 places SOURCE → RECONSTRUCTION → THEORY OBJECT → THREAD in Phase 1, with "no stage is skipped" (ARCH:305, 375-381).
   - Extracting claims, definitions, relations and contradictions with source anchors is the Phase-1A list. Indexing where theory may be is 1B (ARCH:89-99).
   - Going straight from source to recovered claims either is Phase-1 work or skips a stage. That conflicts with protocol §1 "Order" and §13 "Never skip reconstruction".

   *Repair:* label the mapping INFERENCE. Present the 1A/1B and 2A readings and the RA-14 issue for the human to decide.
6. **MAJOR: the contamination risks are incomplete, and T-3(i) does not cover them all.** Decision D is OPEN (GL:1907) and covers H5 as well as P1–P3. Freezing P1–P3 leaves these unprotected:
   - **(a) H-19 predictions.** The THRESHOLD predictions are not yet persisted (GL:389). Theory read from discovery files can steer which predictions get persisted. That is a forking path on the hold-out test that the seal check cannot stop.
   - **(b) The S5 instrument.** G3 is still open, including 48 PENDING annex clauses and the R1 prompt block (GL:1905). A theory-exposed orchestrator would author that instrument.
   - **(c) The S5 audit.** The S5 θ_E audit and H-06 adjudicators would be exposed too.

   *Repair:* add these risks. Require a session/person firewall: no Track A session authors pre-registration, H-19 predictions, S5 contract text or audits. Either freeze the H-19 predictions before Track A reads, or declare the risk.
7. **MINOR: an unsupported state claim and an outcome claim.** "P2 is running" has no record behind it. The only record, the uncommitted TODO C2a, says P2 and P3 are "Not started", and P1 is reviewed but not decided. "Fastest route … without compromising the confirmatory S5 test" (§7) is a recommendation phrased as a result. Any P1–P3 amendment needs a new version, a re-freeze, a review and a human act, so "fastest" is doubtful. *Repair:* cite or drop the state claim; mark the outcome claim as a conditional INFERENCE.
8. **MINOR: two rows overstate their basis.**
   - "No corpus-read path is open" is DERIVED from each act's "Not authorized" list plus §22. No single source states it.
   - GL:391 is a restriction scoped "for S4 onward", not a "standing channel" permission.
   - Later State rows repeat "H-19 SEALED"/"S5c PROHIBITED", not 26/45/33, and G-LOG-0110…0117 have no State rows.

   *Repair:* relabel and reword these rows.
9. **MINOR: the circularity mitigation is weaker than existing design.** P3b §9E.1 (generator register, circularity) and §9E.2 (blinded, interleaved matched controls) already address this risk. Track A has no controls and no blinding. *Repair:* adopt or cite them.
10. **MINOR: the decision options are incomplete and coupled.**
    - Missing options: (a) do this as a P3b §9E/§13 amendment, with no dependence on Decision A; (b) authorize the manifest and engineering only, with no content reads; (c) wait for §9E after S5a rather than for the post-G5 package.
    - It is unclear whether T-2 also authorizes the 2C formalisation step (SAT/SMT).
    - T-1 gates T-2, so "separate" in §4 overstates their independence.

    *Repair:* add the three options, scope 2C explicitly, and state the coupling.
11. **MINOR: naming, vocabulary and lane overlap.**
    - "Track A" collides with "Track-A statement" (GL:1401, HD-1). It also implies a sibling of Track B, whose ledger is "authority: generated … not a governance record" (l.3).
    - The ledger requires Model 0, R2 stability and an H-19 result before HYPOTHESIS (l.43-56). That caps Track A claims at OBSERVED/EXPLORATORY, and the package should say so.
    - Commit subjects (aa047ca6b, 1a63f3a14) show an active F-lane theory derivation (not inspected). Possible duplication with it is not addressed.

    *Repair:* rename the track, state the status cap, and add a lane-overlap note.

## Summary
The question and the bounds in §5 are sound in intent. The package passes after these repairs: findings 1–6 change what the human is deciding, and findings 7–11 are wording and completeness fixes.
