C135 REVIEW REPORT

The four high findings are W-01 to W-04. C1–C3 should not settle as drafted: each verdict is PROVISIONAL until those four are applied. The quotations and nearly all homes check out. The defects are in what the section concludes from them, not in how it quotes.

Window reviewer W (Opus), transition review, step 2. Process independence only: I wrote the blind inventory, not §8.129.

## 0. Starting-context disclosure (D-T1)

| Item | Used? |
|---|---|
| User global CLAUDE.md (SDK, model notes) | Not used |
| Project CLAUDE.md and `.claude/CLAUDE.md` (PublicDigit, EP-01, DDD discipline, methodology freeze, session and commit duties) | Not used; it influenced no finding. Its write, plan and session-log duties were not followed, because this commission is read-only. |
| Git status snapshot and recent commit subjects (including "C135 draft — §8.129 (S0470, S0471)") | Not used. No git command was run. |
| Agent system prompt (independent reviewer, read-only) | Used throughout: access rules and the file/command list at the end. |
| Caller messages (step 1, then step 2), BRIEF-W-STEP2 | Used. |
| Harness text (attribution, MCP notices, change of working directory) | Not used. |

My saved inventory matches its sha256 (e23a21e8…eeac). I re-read it before starting.

## 1. Findings

| W | Sev | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1, "missing authority gives F, not 'no basis'; divergence on the authority axis"; challenge answer at L156–157 | S0470's "authority" is the **decision authority** a question needs: it is listed among the inputs, with "proposal identity" and "owning bounded context" (L125–131, L420–438), for a decision question ("Should this architecture proposal be approved?", L123). Q1's F answers a different question: does an item have recorded standing. The nearest counterpart is Q3 (a, v, x, t). There, a missing actor *a* is a missing input, which the section's own per-input method treats as out of scope (as for identity, §8.91 C6), so it agrees in direction. The question itself is a decision outside D (§8.120 C1; §8.40 C3). Also, §8.127 C2 did not call S0467's case a divergence ("agreed in part; on authority, nothing recorded gives F"). | Split into two readings. (a) A prerequisite of a decision question: a missing input to Q3, plus a decision outside D, which agrees in direction. The source supports (a). (b) No recorded adoption: F. Restate C1's title, L60, the challenge, and "as §8.127 C2 found". | 08.00-index L144; THEORY-MAP L303; 08.99 L194 (change log, historical, no change) |
| W-02 | high | N | Lineage, "their agreement counts once"; the sources' own tensions (L16–21); C3 on abstention | The one voice contradicts itself across the two files. S0470: absence of a prerequisite is "not an epistemic state", gated *before* inference (L69, L149, L199–239). S0471: Zero = "Reject / insufficient evidence" (L1925), INSUFFICIENT_EVIDENCE as a *post-inference* result (L215–223), ABSTAIN when evidence is inadmissible (L1319–1320). These are readiness states versus result states, never reconciled. The book sides with S0470 by splitting causes (§8.119 C2; §8.91 C6). Only within-source tensions are listed. | Add this cross-source tension to the lineage. In C3, note that S0471 merges a cause S0470 separates. | none |
| W-03 | high | N | C2, "Versions of an item's content are entries about one item, not new items" (L86) | This closes the open fork T9-14: §8.121 C3 says "Items across versions: open"; also §8.95 C3 and THEORY-MAP L265. | Replace with: "whether a version is a new item is open (T9-14); S0470's Version in the key adds one voice". Add T9-14 to §8.129.4's forks. | none outside §8.129 |
| W-04 | high | N | C1 "readiness: a producer's control" (L64); L74; .3 L136, "agreement in direction" | S0470 puts the PrerequisiteGate, ContextCompletenessEngine, EvidenceAcquisitionPlanner, InferenceRouter, ModelRegistry and AssessmentEngine **inside** the kernel (L1594–1608). It concludes that the lenses "should become part of the kernel's execution-control mechanism" (L1658). The book places these outside (§8.123 C1; §8.128 C1, routing outside D). So there is a divergence in placement that the section reports as agreement. L1658 is not covered. IdentityResolver maps to the conditional capability at §9.10 L93. | Agreement only for the model being outside the kernel. Divergence for the gates, router and planner placed inside. IdentityResolver is conditional (§9.10 L93). Cover L1658. | none |
| W-05 | normal | N | Role tags, .3 L136 (kernel components) and L139 (fabric diagram and tiers) | Each is true only of one design candidate, so W8 criterion 2 (object) applies before criterion 3. C3 L122 itself tags the fabric as application. | Retag as application. | none |
| W-06 | normal | N | Role tags, .3 L135 (router branches) and L145 (router inputs, Pareto) | The same router is tagged application at C3 L122 and §8.128 C1. Here it is tagged supporting/viewpoint, an internal contradiction. | Retag as application. | none |
| W-07 | normal | N | .3 L130, Zero gate "a mechanism outside D" | C1 L58 maps NO_BASIS for a missing identity to the kernel's own out-of-scope answer (§8.91 C6). §8.128 C1 agreed in form with a kernel that answers before inference. | For identity: the kernel's out-of-scope answer (C1). For model gating: outside D. | none |
| W-08 | normal | N | C3 ACCEPT → KNOWLEDGE, "S0471 does not say which" | The source's own do-not-adopt list includes "model output as knowledge" (L2027). That favours the producer-output reading and puts it in tension with the diagram at L1794–1805. §8.127 C2 used S0467's own list the same way. | Cite L2027 as a source tension. | none |
| W-09 | normal | N | Homes in C3: L107 "a cache … (§8.95 C5)"; L109 "confidence is demoted (§8.95 C5)" | §8.95 C5 contains no cache rule; the cache's home is §9.20 Th3 ("R+C is R with a cache") or §8.127 C3. "Demoted" is S0371's report; the book has no confidence concept (§8.95 C5, L61; §8.87 C4). | Re-home both. | none |
| W-10 | normal | R | Lineage L14, L16 | "About nine minutes apart" is wrong. Filenames give 14:06:28 → 14:12:31, and allowed-list times give 363 s, so about six minutes. "§8.128, under review" is stale: settled per header L5. | Correct both. | none |
| W-11 | normal | N | The "further pipelines, enumerated" lists (13 and 16 sites) | Incomplete by their own method. Missing from S0470: the router's `escalate` (L1457–1458) and the approval question itself (L123). Missing from S0471: the m* selection (L268–277), model selection and HSMM activation (L325–384), the expert gate (L475), Tier 7 "Reject / Escalate" (L1156–1159), "should be recorded" (L888), and AssuranceRecord (L1580). Some of these are disposed of elsewhere (C3 L106, L121) but are not counted. | Add them, or state that the count covers flows only. | none |
| W-12 | normal | R | STEP8 line evidence | "L61 'admit'" is §8.129 L65. "L102 the router's 'decides'" is L104. "Candidate principle labelled by the source (L1634)" has no matching text in §8.129. The counts 13 and 16 do reproduce from the text's own grouping (L68 = 3; L112 = 2; L113 = 2; L115 = 3; L119 = 3). "Quotes checked: 0": I checked about 45 "(Lnn)" quotations by hand and all are accurate. | Correct STEP8. Record the source's labels in C1 (L199, L520, L1634). | none |
| W-13 | normal | R | STAGE-TIMES | One "Drafting" span of 7 min 5 s covers reading 3,699 lines in full and drafting. The rework after C134 (STEP8 L17) has no time. W6 requires separate Reading and Rework entries. | Split the span and add Rework. | none |
| W-14 | normal | N | Coverage, omitted items | (i) ActionableUnknown (S0470 L1316–1344) agrees in direction with U naming its reasons and candidate classes (§9.18 L200; §9.15 G1); the homonym item records only the difference. (ii) The two execution gates (RiskCompatible, L993–1001, versus K, L1509–1518) and "execute *or* admit" (L985, a pre-inference and a post-inference control joined). (iii) Scalar argmin (L268–277) versus Pareto selection (L1401–1442). (iv) The two lens tables differ (L1236–1254 versus L1921–1941). (v) S0471 withdraws EG-HTI as the final architecture (L1947–1959), a change over time that bears on §8.127 C2's application item. | Add to the lineage tensions or to coverage. | none |
| W-15 | normal | N | C1, the conflict's second reading | "Rejected" has no act kind (an outcome, not a state; §8.91 C6). "Runtime follows neither" is behaviour as evidence (§9.13 L49). So the second reading leaves standing from the adoption alone. The section's conclusion is right but its reason is missing. | Add the reason. | none |
| W-16 | normal | N | C1, the per-input mapping | Only identity, evidence and authority are mapped. Unmapped: agency, justification, candidate, confidence, interpretation, agreement and resolution (L54–65), and bounded context and rules (L128–129). Some have homes: confidence (§8.87 C4), justification (none, §8.95.3), rules (Q5). Who defines Prerequisites(M,Q) (L207–220) is unowned; the nearest analogue is inputs as given (§9.13 L98; T10-11). | Add one line per input, and the owner question. | none |
| W-17 | normal | R | Index row L144 | It omits C1's "UNKNOWN a homonym" and "'admit' unstated", and C3's "models and posteriors with no kind". | Complete the row. | — |

**Counts:** R 4 · N 13 · high 4 · normal 13 · role-tag findings 2 (W-05, W-06).

## 2. Verdicts

| Item | Verdict | Reason and scope |
|---|---|---|
| C1 | PROVISIONAL | Identity and evidence agreed in part, and the UNKNOWN homonym holds. The authority divergence is not shown (W-01) and the placement divergence is unstated (W-04). |
| C2 | PROVISIONAL | "Same word, two items, agreed in effect" and "divergence in form" hold within D. The versions sentence closes T9-14 (W-03). It becomes VALIDATED once W-03 is applied. |
| C3 | PROVISIONAL | Parts that hold within D: inference kept from decision, probability not authority, smoothing with no counterpart, persisted-state divergence. Open: W-02, W-08, W-09. |
| §8.129.3 S0470 | PROVISIONAL | L130 (W-07) and L135–136 (W-05, W-06). The other lines hold as mappings. |
| §8.129.3 S0471 | PROVISIONAL | L139 and L145 (W-05, W-06). The rest hold. L143 is weak: "agreement in direction with Th3" would better read "no counterpart; a compressed copy is a cache". |
| "No new concept" | VALIDATED | — |

## 3. Coverage against my inventory

| Point | Status |
|---|---|
| Drifting state sets | COVERED; §8.129 found five sets, one more than I did (CONTEXT_MISSING, L264) |
| B in [0,1] against the binary product | COVERED |
| "Normally" | COVERED |
| "Admit" | COVERED in part (W-14 ii) |
| Unclear 2×2 cell | MISSING; a source defect, nothing relies on it |
| Undefined assurance, unstated monotonicity | JUSTIFIABLY EXCLUDED; no field |
| RiskCompatible against K | MISSING (W-14) |
| Who specifies prerequisites | MISSING (W-16) |
| Zero folded into reject; readiness against result states | MISSING (W-02) |
| DDD boundaries assumed to be conditional independences | JUSTIFIABLY EXCLUDED; no field in D |
| State-plus-model uncertainty sum | JUSTIFIABLY EXCLUDED; a source looseness, not relied on |
| Scalar argmin against Pareto | MISSING (W-14) |
| Two lens mappings | MISSING (W-14) |
| Model selection adopted and declined (L2006/L2028) | Found by §8.129, not by me |

Questions 4–6:
- Every cited home resolves and says what is claimed, except §8.95 C5 (W-09) and §8.127 C2's grading (W-01). Verified by hand: §9.18 L55, L66–70, L111, L200 and (v); §9.13 L98, L255, R5; §9.10 L93, L95, L105, L173; §9.16 L93; §9.20 Th1, Th3, L63; §10.3.6; CON-0141.
- The C1 and C3 enumerations are not complete by their stated method (W-11).

Item 7: the item 3 answer and AoT's reading. C3 L108 relies on append-only revision through §8.121 C1. I did not open §9.23.6, so whether AoT is an A_T member is unchecked (see Limits).

## 4. Summary

1. Quotations are accurate (about 45 checked by hand) and homes resolve. The defects lie in mappings and coverage.
2. C1's central divergence on authority answers the wrong question. S0470's missing authority is a missing input to a decision question (W-01).
3. The one voice contradicts itself on Zero against reject (W-02). The section records only within-source tensions.
4. C2 silently closes T9-14 (W-03).
5. S0470's kernel placement and its closing conclusion are reported as agreement, though they diverge (W-04).
6. Router and fabric items are tagged inconsistently with C3 and §8.128 (W-05, W-06).
7. STEP8 and STAGE-TIMES carry line and time-record errors (W-12, W-13).

## 5. Limits

- I did not open §9.23.6, §9.15, §8.87 or §8.119 in full; I relied on lines quoted in sections I did open.
- §8.130 was not reviewed, as the brief directs.
- R2 lists 41 in-scope candidates, all tier D, all judged ordinary English or source terms used as such. "Posterior", "router" and "readiness" are source terms in reports; none needs a definition.
- `mechanical_checks.py`: 137 references resolved, 0 unresolved, 0 duplicates.

## 6. Files opened

1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C135-S0470-S0471/BRIEF-W-STEP2.md`
2. `…/review/C135-S0470-S0471/STEP8-AND-CHECKS.md`
3. `…/review/C135-S0470-S0471/STAGE-TIMES.md`
4. `…/review/C135-S0470-S0471/STEP1-INVENTORY.md` (sha256 only) and `SHA256-STEP1.txt`
5. `…/review/C135-S0470-S0471/COPY-LIST-STEP2.txt`
6. `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (targeted grep)
7. Chapter 8 files under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/chapter_08/`:
   - read in full: 08.129-…, 08.40-…, 08.95-…
   - partial or grep: 08.00-index.md, 08.91-…, 08.104-…, 08.119-…, 08.120-…, 08.121-…, 08.123-…, 08.125-…, 08.126-…, 08.127-…, 08.128-…, 08.35-…, 08.06-…, 08.101-…, 08.112-…
8. `…/chapter_09/09.10-required-capabilities.md`, `09.13-the-evaluator.md`, `09.16-reassessment.md`, `09.18-evidence-in-the-record.md`, `09.20-the-state-space.md` (line ranges)
9. `…/chapter_10/10.03-ownership-of-invariants.md` (grep)
10. `…/06-theory/THEORY-MAP.md` (grep, L303) and `…/06-theory/CONCEPT-REGISTER.tsv` (CON-0141)
11. S0470 and S0471 (line ranges, by sed). S0467 and S0468 (targeted grep and S0468 L1–12), after checking both on CORPUS-ALLOWED.tsv rows 124–125.
12. Scratch copies made from COPY-LIST-STEP2.txt in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c135-w-root/`; on the copies I read 08.99-change-log L194.

## 7. Commands run

- `sha256sum` on the inventory; `cat` of SHA256-STEP1.txt and COPY-LIST-STEP2.txt; `wc -l` on the step files and the cited sections.
- `grep -n -P "\tS046[5-9]\t"` on CORPUS-ALLOWED.tsv.
- `sed -n` line ranges on S0470, S0471 and the book files listed above.
- `grep` on named files: claim headers, "contested", "T9-14", "10.3.6", CON-0141, INSUFFICIENT_BASIS and similar terms; on S0467 for INSUFFICIENT_BASIS, EG-HTI and ExpectedError; on S0468 for Bishop, Adaptive Inference and Efficiency Kernel.
- Copy loop from COPY-LIST-STEP2.txt into scratch.
- On the scratch copy:
  - `python3 -I inbound_citations.py --root … "§8.129 C1" "§8.129 C2" "§8.129 C3" "§8.129.3" "§8.129"`
  - `python3 -I mechanical_checks.py --root … --files <08.129 path>` (the first attempt, with "08.129" as the argument, failed: file not found)
  - `python3 -I undefined_terms.py --no-corpus --scope 08.129` (output in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c135-w-r2.txt`)

There was no git command, no glob, no recursive search and no directory listing. No repository file was edited.
