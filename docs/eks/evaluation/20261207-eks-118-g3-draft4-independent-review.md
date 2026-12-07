# EKS-118 G-3 Draft 4 — independent review (recorded verbatim)

| | |
|---|---|
| **Reviewer** | a fresh subagent launched by the EKS session (the curator) at the Principal's direction, 2026-12-07 — not opened by the Principal as the G-3 decision record (Authorship) states; deviation disclosed in the prompt `docs/eks/evaluation/20261207-1500-eks-118-g3-draft4-reviewer-prompt.md` (`87517c347`, Part C `bd8ca8126`) and assessed by the reviewer (§5). |
| **Recorded by** | the EKS session, verbatim, unedited. The reviewer returned two reports: a Part A+B report, then, after Part C arrived, a report that **supersedes** it (§ "Governing report"). Both kept. sha256: governing `fe63bbcd4b0148b66cfdeee487078b834b1a7efcef16492baf00c663b25247cb`; superseded `6b763995be08f2b83a31f2752efd057ee530a369a60bfa7579767f67a0f1fe83`. |
| **Verdict** | ACCEPT WITH CONDITIONS; not ready as written; ready for the authorisation decision after corrections C-1…C-16 by the Principal Reviewer and the Principal's choices (the reviewer's). Recording grants nothing. |
| **Recording location** | chosen by the curator in the prompt header; the reviewer's Q-7 notes no Principal act authorised it. For the Principal to confirm. |

---

## Governing report

# EKS-118 G-3 Design Commission Draft 4: independent review report (Part A + Part B + Part C)

**Reviewer.** A Claude subagent with no conversation context. **The curator launched it at the Principal's direction; the Principal did not open it.** Section 5 covers what this does and does not mean for independence.

**Mode.** Read-only. I created, edited, staged or committed nothing in the repository and touched no git state. My only scratch files are under the session scratchpad (`.../scratchpad/g3review/`).

**Labels.** **[F]** checked fact · **[I]** interpretation · **[H]** hypothesis · **[R]** recommendation · **[Q]** open question for the Principal.

**Revision inspected.** HEAD `bd8ca8126`. The decision record is unchanged between `a8b89af7b` and HEAD, and its working-tree copy has no local changes either.

This report supersedes the earlier Part A-only report I returned. It keeps that report's findings and adds:
- Part C's eight questions (§10);
- an explicit DQ-5/DQ-6 analysis (§4A);
- new findings D-19 to D-22.

---

## 0. Input verification

| Check | Result |
|---|---|
| Draft 4 artefact `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` (untracked); Draft 4 is lines 52–352 | **[F]** sha256 `811608ee…20fd92`. Checked twice, at launch and again after Part C. Matches the expected value. |
| Part A is verbatim from the Principal Reviewer | **[F]** Source lines 358–509 match Part A exactly (diff, trailing whitespace ignored). |
| Governing record at `a8b89af7b` | **[F]** It is the last commit touching the file. No diff to HEAD and no working-tree change. |
| E-8 commit `a3d9c87fa` | **[F]** It exists and adds the E-8 review. |
| **Curator note C-1** ("Principal opened this session" is not so) | **[F] Confirmed.** The prompt header ("Launch") and the coordinator's message say the curator launched me at the Principal's direction. Part C §1's sentence "The Principal has opened this session" does not describe this review. |
| **Curator note C-2** (the one-paired-outcome rule is §5 point 5, not §5(6)) | **[F] Confirmed.** At `a8b89af7b`, §5 item 5 ("Measurement, specification") holds "one paired directional outcome per task". Item 6 is the "Not authorised" scope note. Part C §2.A's "§5(6)" is a citation slip, and I treat it as one. |
| Curator note C-3 (the reviewer commits nothing; the curator records the report) | **[F]** Consistent with the header. See [Q-7] on who authorised the recording location. |
| Criticality in current code | **[F]** `briefing.py` l.182 gives each item `critical: bool`. `by_reference_items` means not critical (l.236–237). `criticality_depends_on` holds conditional criticality (l.212; S2 contract l.98 names K-1 and G-6). |
| Write location | **[F]** `docs/eks/architecture/g3/` does not exist. `docs/eks` is not a registered root in `php scripts/doc-placement.php --list`. |

---

## 1. Overall verdict

**ACCEPT WITH CONDITIONS.** Draft 4 is not ready for authorisation as written.

- In substance it is faithful to all six decisions, and its boundary clauses are strong.
- Several defects must be closed before authorisation:
  - four major defects carried over from the earlier report (D-1 to D-4);
  - two new major findings from the Part C verification (D-19, D-20).
- All of them can be closed by wording corrections plus a few explicit Principal choices. None requires changing a selected option.

---

## 2. Decision-fidelity matrix (six decisions, six §5 clarifications)

| Governing item | Draft 4 location | Finding |
|---|---|---|
| **G3-Q1** "Task-ranked, nothing dropped" | §2 G3-Q1; DQ-2; deliverables 1 and 3 | **Faithful, one gap.** Covered: full content and priority for relevant critical items; ID-only for other critical items; no critical exclusion; one disposition per item; deterministic ranking and tie-break; no free text; ADR first. **Gap:** nothing says criticality is read unchanged from PKS, and conditional criticality has no treatment (D-1). |
| **G3-Q2** "Three categories" | §2 G3-Q2; DQ-1; DQ-3 | **Weakened by a qualifier.** The record says task authority is "never in the package". Draft 4 says it "never enters the package **as task authority**" (D-2). Mixed rows (plan acceptance plus authorisation) have no treatment. |
| **G3-Q3** "Path cited; hash pinned by tool" | §2 G3-Q3; DQ-4 | **Faithful to §5(2).** Minor: Draft 4 says "Authors" where the record says "Code" (record §1), and it does not ask which commit is pinned (D-12). |
| **G3-Q4** "Reviewed Membership package" | §2 G3-Q4; DQ-6 | **Mostly faithful.** Omits the record's "commissions not written by the curator". Says "may specify" where the stages should be named as required gates (D-8). Does not account for Session A's charter (D-20) or D-423 (D-21). |
| **Authorship** | §2 Authorship | **Faithful in text.** The actual launch deviates, and that deviation is disclosed. "Independently reviews" claims more than a fresh context provides (D-13). |
| **Measurement** | §2 Measurement; DQ-5 | **Faithful.** Ambiguities: whether tied tasks count toward six, and who fixes the protocol (D-5). DQ-5 wording risks being read as a second outcome (D-6). |
| §5(1) dispositions | G3-Q1 | Carried. "By-reference" clashes with the term's meaning in the code (D-14). |
| §5(2) Q3 terminology | G3-Q3 | Carried faithfully. |
| §5(3) Q2 authority | G3-Q2; DQ-3 | Carried. DQ-3 "validation" should mean reporting only (D-11). |
| §5(4) Q4 scope of the choice | G3-Q4; DQ-6; §5 | Carried faithfully. |
| §5(5) measurement specification | §2 Measurement; DQ-5 | All seven items listed (D-5 and D-6 as above). |
| §5(6) "Not authorised" does not cancel earlier acts | — | **Omitted** (D-9). |
| §5 preamble: a conflict with a selected option returns to the Principal | DQ-8 | Not explicit (D-10). |

---

## 3. Architecture of the two-stage PKS/EKS design

**Sound.**
- [I] Draft 4 separates stage 1, PKS package scope (DQ-1), from stage 2, EKS selection (DQ-2).
- [I] It adds two orthogonal channels: authority (DQ-3) and identity (DQ-4).
- [I] It forbids converting unresolved relevance into exclusion, and it requires failures to be reported visibly.
- [I] This is consistent with the record's §2 ownership table.

**Weaknesses.**
- **D-1: criticality ownership.**
  - Criticality is a PKS property with a curator's justification, and it can be conditional.
  - Draft 4 allows "excluded with recorded reason" for noncritical items. It never says EKS must take criticality from the package unchanged.
  - So an EKS design could reclassify an item, or resolve a K-1-style condition, and then exclude the item. That is the "semantic narrowing disguised as ranking" the Principal Reviewer warns of.
  - The Reviewer's own principle, "EKS … must not alter the authority or status of the underlying knowledge", is in the preamble but not in the commission body.
- **D-2: mixed rows.** These are rows that both accept a plan and authorise work. The qualifier "as task authority" lets such a row enter the package whole.
- **D-7(a): provenance of structured inputs.** Determinism can be met formally while relevance is still chosen by a person, for example through hand-supplied `--refs`. DQ-2 asks *what* inputs are used, not *who supplies them*.
- **D-11: reporting versus gating.**
  - Evaluating "unmet conditions" written in prose is in tension with DEC-1 §7.2.
  - The record asks for states to be *reported*.
  - DQ-3's "checked/validation" could turn EKS into an authorisation gate.
- **Deliverable 2** (the PKS scope proposal) should be labelled a proposal to the PKS owner.

---

## 4. Statistics and measurement

**Correct in Draft 4:**
- the task is the unit;
- results are descriptive below six eligible tasks;
- the test is pre-specified before the first task;
- reports give n, ties, direction and the exact p-value, with no generalisation;
- classification rules live in the protocol;
- relevance is labelled independently.

**Statistical choices that need explicit Principal approval (D-5):**
- **Ties and the six-task threshold.** Ties are dropped in the usual sign test. Six eligible tasks with one tie gives n = 5, where the smallest two-sided p is 0.0625 (record §5 point 5 arithmetic), so a 0.05 threshold becomes unreachable.
- **Sidedness and threshold.** The record's arithmetic illustrates two-sided 0.05 but decides neither.
- **Eligibility across contexts.** Q4 names Membership as the *first* context; the Measurement decision does not restrict eligible tasks to Membership.
- **Task granularity.** It is not defined whether a story, a slice (e.g. MEM-12 M-0…M-3) or a step counts as one task (D-22).
- **Who fixes the protocol.** Draft 4 never says the protocol is fixed only by Principal acceptance at a recorded commit.

**D-4: rule freeze.** The diagnosis §3 warns of forking paths, and §5 asks for pre-registration of candidate rules. Draft 4 freezes the *protocol* but not the selection/ranking rule or the package-scope rule.

**D-7(b): needs-log contamination.** DQ-6 asks for each candidate task's "likely package knowledge needed". That forecasts needs before curation and before the needs log.

## 4A. DQ-5 and DQ-6 analysis (Part C §2.A, §2.B)

### DQ-5: separating package-scope and briefing-selection effects under the one-outcome rule

- **[F]** Record §5 point 5 fixes "one paired directional outcome per task". DQ-5 asks the protocol to "separate the effects" of package scope and briefing selection, and to "specify the paired task-level outcome" (singular).
- **Can separation be achieved descriptively without new inferential outcomes?** [I] **Yes.**
  - The diagnosis §5 already sketches how. Each task keeps one needs log, written before its briefing.
  - The pre-registered stage-1 variants (S1-a/S1-b) and stage-2 variants (S2-a/S2-b) are scored offline against that same log.
  - Per-arm R/A/P/M, noise and lost items are then reported as descriptive tables.
  - Exactly one pre-declared contrast (for example, the combined new design against the whole-package baseline) feeds the sign test.
- **Would it require two paired outcomes per task?** [I] Only if separation is meant *inferentially*, with a confirmatory test per stage. That would mean two outcomes, multiplicity, and a change to the pre-authorised design. In that reading, the curator's Part B observation is correct.
- **Would it change the pre-authorised design?** [I] Descriptive separation would not. Inferential separation would, and it would need a new Principal decision.
- **Can it be specified without contradicting the decision?** [I] **Yes, but Draft 4 does not currently say so.** "Separates the effects" can be read either way, and a design session could pick the inferential reading.
- **Further constraints.** [I]
  - Only one briefing is actually given to the implementer; the other arms are counterfactual. The protocol must name the delivered arm and how the other arms are scored.
  - For a Membership baseline package scope, a second package variant would itself be curation, which is not authorised. The design can only specify it.
- **Smallest correction (C-6):** "Exactly one primary paired directional outcome per task (record §5 point 5). Stage separation is reported descriptively only; any additional inferential outcome requires a new Principal decision. State the delivered arm and how counterfactual arms are scored."

### DQ-6: feasibility of six eligible tasks

- **[F] The sequence is longer than Part B states:**
  - **D-442** sets the order GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7.
  - **D-491** approves the MEM-12 plan (Rev 2.4, `ddbbabe4b`) but says "**M-1 is NOT authorised: it waits until S-5 Steps 5–9 are completed and accepted** (D-442 Q-N1)".
  - **D-503** (latest row, `1570c9e5a`) closes S-5 Step 5 slice 5.3; slice 5.4 is not authorised.
  - Session A's charter (`.claude/CONTEXT-publicdigit.md`) gives the remaining journey as S-5 to completion → MEM-12 → S-7 (Newsletter) → root-level Forum → Phase 5.
  - The MEM-12 plan contains M-0…M-3.
  - So the next Membership work starts after S-5 Steps 5.4–9, and the identifiable Membership-context work is MEM-12's few slices.
  - S-7 and the Forum belong to other contexts, unless the protocol's eligibility rule counts them.
- **Does Draft 4 assume six tasks too soon?** [I] **Not explicitly.** It says "descriptive results only" before six, and "From six…".
  - It does not acknowledge that six eligible *Membership* tasks may take months or may never arise within Phase 1.
  - It leaves eligibility and task granularity open. That creates pressure to reach six by splitting slices into "tasks" or admitting out-of-context work after the fact. Either would be a post-hoc eligibility change.
- **Can the plan legitimately stay descriptive until the sample exists?** [I] **Yes.** The record (§1 Measurement, §5 point 5) explicitly permits indefinite descriptive reporting below six. Nothing obliges reaching six.
- **[R] Correction (C-13):**
  - "The protocol fixes before the first task what counts as one task (granularity) and which contexts are eligible. It records the expected time to six eligible tasks under the current sequence. Below six, results remain descriptive for as long as that takes. No task is created, split or admitted after the fact to reach six."
  - The eligibility choice is a **Principal** decision.

---

## 5. E-8 independence and governance

| E-8 recommendation | Draft 4 | Finding |
|---|---|---|
| R2a: classification rules belong in the protocol | DQ-5 | Implemented. |
| R2b: evaluator and reviewer commissions are not written by the curator | Applied to this reviewer only | **Partial.** Not applied to future labellers, evaluators or reviewers, or to the Membership pilot's commissions (D-8). |
| R4: opened by the Principal, or the launch prompt recorded | — | **Omitted** (D-8). |
| Independence limitations disclosed | Deliverable 7 "limitations" | Partial. |
| Curator facts separated from independent judgement | Authorship; §5 | Implemented in principle. |
| R1: no general or causal claim | Measurement | Implemented. |

**D-3: the executing actor is unnamed.**
- If the EKS curator executes G-3, the author of the Organisation selection rule designs its successor *and* the protocol that will judge it (E-8 P2-F4).
- **[Q]** The Principal should name the actor at authorisation.

**This review's own independence.**
- **[F] What this launch provides:**
  - It satisfies E-8 R4's fallback: the launch prompt is committed (`87517c347`, Part C added at `bd8ca8126`) and the deviation is disclosed.
  - Part A is verifiably verbatim.
  - I share no conversation context with the curator.
- **[F/I] What it does not provide:**
  - It departs from the record's "opened by the Principal" and from Part C's statement that the Principal opened this session.
  - Part B is curator-authored and frames a conclusion on DQ-5 ("so two tests"). I assessed that independently: it holds only for inferential separation (§4A).
  - Same model family as the curator, the implementer and the earlier evaluators.
  - A fresh context gives neither institutional nor statistical independence.

**Other.**
- Draft 4 is untracked. The authorisation should cite a committed version (D-15).
- "Independently reviews" should be qualified (D-13).

---

## 6. Authority and repository boundaries

**Verified present:**
- no code or tests;
- no DEC-1 change before an accepted ADR;
- no package change;
- no Membership curation, review or promotion;
- no E-7/E-9;
- no EKS-122 S4–S6 or EKS-123;
- no reopening EKS-73 and no replay;
- no PBDIGIT-430 prospective use, merge, push or deploy;
- no task-authority creation;
- no scope expansion;
- the only write path is `docs/eks/architecture/g3/`;
- corrections are recorded as findings, not applied.

**[F]** PBDIGIT-430 was accepted for development and test by D-502 (2026-12-04). Draft 4's "do not merge, push or deploy" is consistent with that.

**Defects:**
- **D-9:** §5 point 6 is omitted.
- **D-16:** the write boundary conflicts with the repository's standing obligations (session log, CONTEXT, `docs/plans/`, story-ID commits). Also, "read-only during design" conflicts with committing deliverables.
- **D-17:** `docs/eks/…/g3/` is not a derivable placement (EKS placement is PENDING).
- **D-18:** push and branch are unspecified. The current branch is `election-flow-updated`, which has 31 unrelated tracked changes.

---

## 7. Findings ranked by severity

**Major**
- **D-1** (G3-Q1, DQ-2; record §1 Q1, §5 point 1): criticality is not fixed as a PKS property read unchanged, and conditional criticality is untreated. This is the one path by which a critical item could disappear while every stated rule is followed.
- **D-2** (G3-Q2): "as task authority" weakens "never in the package"; mixed rows are untreated.
- **D-3** (Authorship / E-8 P2-F4): the actor executing the design is unnamed.
- **D-4** (DQ-5; diagnosis §3, §5): no freeze of the selection and scope rules before the first validation task.
- **D-19 (new)** (DQ-5, DQ-6, Measurement; D-442, D-491, D-503): task granularity and cross-context eligibility are undefined. Under a sequence where MEM-12 M-1 waits for S-5 Steps 5–9, this invites manufacturing or after-the-fact admission of tasks to reach six.
- **D-20 (new)** (G3-Q4, DQ-6; `.claude/CONTEXT-publicdigit.md` Session A charter, Principal 2026-12-03):
  - **[F]** Session A's charter puts "KnowledgeOS, EKS or methodology work" out of scope and says "Other prompts are not acted on".
  - Validation tasks drawn from Session A's journey need a needs log before each briefing and a G-3 briefing. Draft 4 does not say who keeps the needs log and runs the briefing, or that Session A's charter would need a Principal amendment for this.
  - Without that, the pilot is either not executable or implies a change to Session A's scope that nobody authorised.
  - **[Q]** This is a Principal choice.

**Moderate**
- **D-5:** protocol-fixing authority, and the open choices on ties-in-six, sidedness and threshold.
- **D-6:** DQ-5's separation must be descriptive, with one primary outcome.
- **D-7:** (a) provenance of structured inputs; (b) DQ-6's need forecast.
- **D-8:** Membership-pilot commissions are not required to be non-curator; stages are "may"; E-8 R2b and R4 are not applied to future roles.
- **D-9:** §5 point 6 omitted.
- **D-16:** write boundary versus standing obligations.
- **D-21 (new)** (G3-Q4, DQ-6): "Session A's authorised Membership journey, including D-411 and D-442" leaves out the governing amendments.
  - **[F]** D-423 amends D-411's scope to Membership → Newsletter → root-level Forum.
  - **[F]** D-491 gates MEM-12 M-1 on S-5 Steps 5–9.
  - "Authorised journey" could be read as meaning the slices are authorised. They are not: D-491 states "NOT authorised: … MEM-12 M-1".

**Minor**
- **D-10:** no explicit return-to-Principal clause.
- **D-11:** DQ-3 should report, never gate.
- **D-12:** "Code" missing from Q3, and the pinned commit is unspecified.
- **D-13:** "independently" overclaims.
- **D-14:** the "by-reference" term clashes.
- **D-15:** Draft 4 is untracked.
- **D-17:** placement.
- **D-18:** push and branch.
- **D-22 (new):** DQ-7's implementation proposal is produced before the ADR is accepted. It is the least proportionate deliverable (§10 Q7).

---

## 8. Exact minimal corrections

For the Principal Reviewer to apply; they are not for the curator. **[P]** marks a choice the Principal must make at authorisation.

- **C-1 (D-1, D-14).** Add to G3-Q1:
  > "Criticality, including any `criticality_depends_on` condition, is a PKS package property that EKS reads unchanged. EKS ranks and assigns dispositions; it never reclassifies criticality, status or authority. Conditional or unresolved criticality is treated as critical. The ADR defines 'by-reference item' and 'selected reference' without overlap."

  Label deliverable 2 "a proposal to the PKS owner".
- **C-2 (D-2).** Change "never enters the package as task authority" to "never enters the package". Add to DQ-1: "treatment of rows combining plan acceptance and task authority."
- **C-3 (D-3) [P].** Name the executing actor. If it is the curator, disclose this in every deliverable, and have the protocol reviewed by a non-curator before acceptance.
- **C-4 (D-4).** "Selection/ranking and package-scope rules are frozen at a recorded commit before the first validation task; any change starts a new series and is reported."
- **C-5 (D-5) [P].** "The protocol is fixed only by the Principal's acceptance at a recorded commit before the first task." The open register lists: ties-in-six, sidedness, threshold, and context eligibility.
- **C-6 (D-6).** As in §4A (DQ-5).
- **C-7 (D-7).** DQ-2: "state who supplies each structured input and from what source." DQ-6: replace "likely package knowledge needed" with "knowledge categories in scope (no item-level need forecast)".
- **C-8 (D-8).** In G3-Q4, change "may specify" to "are required future gates, each needing its own authority; the design may detail them". Add "commissions not written by the curator". In DQ-5, apply E-8 R2 and R4 to labeller, evaluator and reviewer roles.
- **C-9 (D-9).** Add §5 point 6 verbatim in substance.
- **C-10 (D-16, D-17, D-18) [P].** State the permitted exceptions to the write boundary, e.g. today's session log. Change "read-only during design" to "read-only outside the write boundary". Specify push and branch. Adopt the g3 path explicitly.
- **C-11 (D-10 to D-13).** Add a return-to-Principal clause. DQ-3: "report, never grant or deny; prose conditions reported as unevaluated". Q3: "Code and records". DQ-4: "state which commit is pinned and why". Authorship: "reviews in a fresh context; limitations disclosed".
- **C-12 (D-15).** Commit the revised draft and cite it by path@commit.
- **C-13 (D-19).** As in §4A (DQ-6).
- **C-14 (D-20) [P].** Add to DQ-6: "For each candidate, state who would keep the needs log and run the briefing. Where this falls inside Session A's charter, record that a Principal amendment would be required; the commission authorises none."
- **C-15 (D-21).** Change "Session A's authorised Membership journey, including … D-411 and D-442" to "Session A's Membership journey as governed by D-411 (amended by D-423), D-442 and D-491; candidate slices that are not yet authorised are listed as such".
- **C-16 (D-22).** Limit DQ-7 to an outline (components, dependencies, test strategy), explicitly conditional on ADR acceptance.

---

## 9. Readiness for the Principal's authorisation decision

- **Not ready as written.**
- **Ready for the authorisation decision once:**
  - C-1 to C-16 are applied by the Principal Reviewer;
  - the **[P]** choices in C-3, C-5, C-10 and C-14 are made at authorisation.
- No selected option changes.
- Whether a focused re-check of the changed passages is needed is for the Principal; in my view such a check would suffice.
- **Bottom line:** in substance, Draft 4 faithfully translates the governing decisions into a bounded design commission. After the corrections above it would also be safe.

---

## 10. Part C §3: answers to the eight questions

1. **One paired outcome per task preserved?**
   - [F] Yes in text: §2 Measurement says "one paired directional outcome per task".
   - [I] DQ-5's "separates the effects" can be read as needing a second outcome. Not violated, but ambiguous (D-6; fixed by C-6).
2. **Can the two effects be distinguished without changing it?**
   - [I] Yes, descriptively: pre-registered arms scored offline on the same needs log, with one primary contrast.
   - Not inferentially: per-stage tests would need a new decision (§4A).
3. **Is six tasks realistic?**
   - [F/I] Not soon in the Membership context. MEM-12 M-1 waits for S-5 Steps 5–9 (D-491); the latest act, D-503, closes only slice 5.3; MEM-12 has M-0…M-3.
   - Legitimate if results stay descriptive indefinitely.
   - Risky unless granularity and eligibility are fixed in advance (D-19, C-13).
4. **Does the Membership pilot remain a separate, gated activity?**
   - Yes in authority terms: G3-Q4's last paragraph and §5 block curation, review and promotion.
   - Gaps: "may specify" (D-8); Session A's charter, which excludes EKS work (D-20); "authorised journey" wording (D-21).
   - [I] It *can* be designed independently of the delivery sequence without implying authorisation, provided C-8, C-14 and C-15 are applied. Draft 4 leaves root-level priority (D-411/D-423/D-442) untouched.
5. **All decisions and §5 clarifications represented correctly?**
   - Mostly. Exceptions:
     - Q2 qualifier (D-2);
     - Q4 non-curator commissions omitted (D-8);
     - §5 point 6 omitted (D-9);
     - the preamble's return-to-Principal clause is not explicit (D-10);
     - Q3 "code" omitted (D-12).
   - See the matrix in §2.
6. **Does the commission avoid granting authority through its design language?**
   - Largely yes: "no execution authority is conferred", plus the explicit not-authorised list.
   - Residual risks:
     - "authorised Membership journey" (D-21);
     - DQ-3 "validation" (D-11);
     - the "as task authority" qualifier (D-2);
     - the design session's write rights over the standing records are unclear (D-16).
7. **Are the deliverables proportionate?**
   - [I] Deliverables 1–5, 7 and 8 map directly to the decisions.
   - Deliverable 6 (implementation proposal) comes before ADR acceptance and risks anchoring the design. Reduce it to an outline (D-22, C-16).
   - Eight deliverables is heavy for a one-task evidence base but defensible, since four separate decisions each need a design treatment.
8. **Stale facts or references at `bd8ca8126`?**
   - [F] Current: decision record `a8b89af7b`; E-8 `a3d9c87fa`; the diagnosis; D-411 and D-442 exist as cited; PBDIGIT-430's status is consistent (D-502).
   - **Incomplete, not stale:** D-423 (scope amendment) and D-491 (MEM-12 M-1 gated) are missing from Q4/DQ-6 (D-21).
   - **Factual errors in the prompts, not in Draft 4:**
     - Part C's "§5(6)" should be §5 point 5.
     - Part C says "the Principal has opened this session"; the curator launched it.
     - Part B lists "S-5 → MEM-12 → S-7" as D-442's order. That is a correct suffix of D-442's full order (GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7), but it omits the D-491 gate.

---

## 11. Remaining questions for Principal authority

- **[Q-1]** Who executes the G-3 design session (C-3)?
- **[Q-2]** Sign-test parameters: one- or two-sided, the threshold, and whether tied tasks count toward six (C-5).
- **[Q-3]** Task granularity, and whether non-Membership tasks are eligible (C-13).
- **[Q-4]** Whether, and how, needs logging and briefing for validation tasks may occur within Session A's charter (C-14).
- **[Q-5]** Exceptions to the write boundary, adoption of `docs/eks/architecture/g3/` given that EKS placement is PENDING, and push/branch rules (C-10).
- **[Q-6]** Whether a focused re-check of the revised draft is required.
- **[Q-7]** Part C §2.D says no report is committed unless the Principal authorises a location and commit. The prompt header (curator-authored) says the curator records this report at `docs/eks/evaluation/20261207-eks-118-g3-draft4-independent-review.md`. I could not see a Principal act authorising that location. The Principal should confirm it.

---

## 12. Confirmation

I modified, created, staged or committed no repository or project artefact. That covers the commission, decisions, plans, packages, tickets, session logs and CONTEXT files. I did not change git state: no checkout, stash, branch, worktree, merge or push. I did not execute the commission or begin the G-3 design.

---

## Annex — superseded first report (Part A + B only)

# EKS-118 G-3 Design Commission Draft 4: independent review report

**Reviewer:** a Claude subagent with no conversation context, launched by the EKS session (the curator) at the Principal's direction. Section 5 covers what this means for independence.
**Mode:** read-only. I created, edited, staged and committed nothing in the repository, and I did not touch git state. My only scratch files are in the session scratchpad (`.../scratchpad/g3review/`).
**Labels:** **[F]** source fact, checked · **[I]** interpretation · **[R]** recommendation · **[U]** unresolved / question for the Principal.

### Input verification (done before the review)
- [F] Draft 4 source: `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` (untracked). Its sha256 is `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`, which matches the prompt, so I did not stop. Draft 4 is lines 52–352.
- [F] Part A of the prompt file is verbatim. Lines 358–509 of the source match Part A exactly (`diff`, ignoring trailing whitespace).
- [F] Decision record `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`: `a8b89af7b` is the last commit that touched it, and the working tree has no changes against it. So the governing version is at `a8b89af7b`, as Draft 4 states.
- [F] E-8 review commit `a3d9c87fa` exists and adds `20261204-eks-118-e8-independent-review.md`. I read the diagnosis (`20261204-0809-…`) in full.
- [F] D-411 (Phase 1 master plan Rev 4 accepted) and D-442 (order GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7) are in `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (l.2531, l.2748).
- [F] `docs/eks/architecture/g3/` does not exist yet. `docs/eks` is not a registered root in `php scripts/doc-placement.php --list`, whose roots are `docs/publicdigit`, `docs/knowledgeos` and `docs/pks`.
- [F] In the current briefing code (`scripts/knowledgeos/governance/engineering_path/domain/briefing.py`), criticality is a field of each package item (`critical: bool`, l.182). `by_reference_items` means "not critical" (l.236–237). The package can carry `criticality_depends_on` (l.212), which is a conditional criticality (e.g. K-1, G-6; S2 contract l.98).

---

## 1. Overall verdict

**ACCEPT WITH CONDITIONS.**

Draft 4 is a faithful translation of the six decisions in substance. It carries most of the §5 clarifications correctly and has strong boundary clauses.

It is **not ready for authorisation in its current text**. Four major defects (D-1 to D-4) leave paths through which:
- a critical item could be silently downgraded;
- task authority could enter a package under another label;
- the measurement could be fitted after the fact;
- the E-8 independence problem could recur in the design session.

Each can be closed with a short textual correction (section 8). No decision has to change.

---

## 2. Decision-fidelity matrix

| Governing item | Draft 4 location | Finding |
|---|---|---|
| **G3-Q1 "Task-ranked, nothing dropped"** | §2 G3-Q1; DQ-2; deliverables 1 and 3 | **Faithful, with a gap.** Relevant critical items get full content and priority, every other critical item is shown by ID, none is excluded, every item gets exactly one disposition, ranking and tie-breaking are deterministic, there is no free-text interpretation, and "ADR first" is kept. **Gap:** nothing says who decides whether an item is critical. Nothing stops the EKS stage from reclassifying an item, or from resolving a conditional criticality, before it assigns a disposition (D-1). |
| **G3-Q2 "Three categories"** | §2 G3-Q2; DQ-1; DQ-3 | **Weakened by one qualifier.** The record says task authority "travels with the task, **never in the package**". Draft 4 says it "never enters the package **as task authority**". That wording would allow an authority row (e.g. D-471, D-499) to enter the package relabelled as context (D-2). The rest is faithful, including "presence grants no permission". |
| **G3-Q3 "Path cited; hash pinned by tool"** | §2 G3-Q3; DQ-4 | **Faithful to §5(2).** Path, the resolved identity repository + path + commit, the optional blob hash (not interchangeable with the commit), no working-tree substitution, explicit failures, and labels as metadata are all carried. **Minor:** the record says "**Code** and records cite"; Draft 4 says "Authors and records" (D-12). Draft 4 does not ask which commit the tool pins (D-12). |
| **G3-Q4 "Reviewed Membership package"** | §2 G3-Q4; DQ-6; §5 | **Mostly faithful.** The pilot is separate, the Principal chooses the tasks, PBDIGIT-430 stays the baseline with no replay, and nothing is authorised. **Omissions:** the record's "commissions not written by the curator" for the Membership pilot is missing (D-8). "The design **may** specify the required stages" does not present them as required future gates (D-8). |
| **Authorship "ChatGPT drafts, fresh session reviews"** | §2 Authorship | **Faithful in text.** The actual launch departs from it; the prompt header discloses this (section 5). "Independently reviews" claims more than a fresh session ensures (D-13). |
| **Measurement "Descriptive now; sign test from 6 tasks"** | §2 Measurement; DQ-5 | **Faithful.** The task is the unit, results are descriptive below 6, the test may be computed from 6, and n, ties, direction and exact p are reported with no claim beyond the observed tasks. **Open:** what counts toward "six eligible" when some tasks are tied (D-5). DQ-5's two-stage separation has to be reconciled with "one paired outcome" (D-6). |
| **§5(1) Q1 dispositions** | G3-Q1 | Carried verbatim in substance: four dispositions, no critical exclusion, and the ADR scope. The "by-reference" term clashes with the current code's meaning (D-1, D-14). |
| **§5(2) Q3 terminology** | G3-Q3 | Carried faithfully. |
| **§5(3) Q2 authority** | G3-Q2; DQ-3 | Carried faithfully. DQ-3's "validation" wording needs bounding (D-11). |
| **§5(4) Q4 scope of the choice** | G3-Q4 last paragraph; DQ-6; §5 | Carried faithfully. |
| **§5(5) Measurement specification** | §2 Measurement; DQ-5 | All seven fixed elements are listed: R/A/P/M definitions, baseline and comparison, one paired directional outcome, ties and missing observations, sidedness, threshold, and inclusion rules. Draft 4 does not say who fixes the protocol or how its fixing is recorded (D-5). |
| **§5(6) "Not authorised" does not cancel earlier acts** | none | **Omitted** (D-9). |
| §5 preamble: "if the design finds a clarification would change an option, it returns to the Principal" | DQ-8 ("do not silently reinterpret") | Close, but the stop-and-return obligation is not explicit (D-10). |

---

## 3. Architecture of the two-stage PKS/EKS design

**Sound.**
- [I] Draft 4 keeps the diagnosis's distinction: stage 1 is package scope (PKS, DQ-1) and stage 2 is briefing selection (EKS, DQ-2).
- [I] It adds the two orthogonal channels the decisions require: task authority (DQ-3) and identity (DQ-4).
- [I] It forbids silent conversion of unresolved relevance into exclusion.
- [I] It requires fail-visible reporting for missing, conflicting and unavailable items. This matches the record's §2 ownership table.

**Weaknesses.**

- **Criticality ownership (D-1). [F/I]**
  - In the current system, criticality is a PKS package property with a curator's justification (`critical`, `criticality_justification`). Some markings are conditional (`criticality_depends_on`).
  - Draft 4 allows "excluded with recorded reason" for noncritical items. It never says that EKS must take criticality from the package unchanged.
  - An EKS design that recomputes criticality, or that resolves a K-1-style condition as "not critical", could then exclude a binding rule with a recorded reason. That is the "semantic narrowing disguised as ranking" which the Principal Reviewer's own §1 warns against.
  - That principle ("EKS may prioritise … but must not alter the authority or status of the underlying knowledge") is in the reviewer's preamble but **not in the commission body**.
  - "By-reference items" already means "noncritical items" in the code. Next to a new "selected reference" disposition, the term is ambiguous (D-14).

- **Mixed rows and the "as task authority" qualifier (D-2). [I]**
  - Some decision rows both accept a plan (durable knowledge) and authorise work (task authority).
  - The qualifier lets a design place such a row in the package whole.
  - DQ-1 lists "unresolved, superseded or conflicting decisions" but not rows of mixed category.

- **Provenance of structured inputs (D-7). [I]**
  - "No free-text interpretation" can be met formally while relevance is in fact chosen by a person: someone supplies `--refs` or path lists with knowledge of the package or of the evaluation.
  - In that case the human judgement moves into the inputs.
  - DQ-2 asks *what* structured inputs are used, not *who supplies them and from what*. This matters for both determinism and measurement validity.

- **Authority reporting vs. gating (D-11). [I]**
  - Reporting "unmet conditions" requires evaluating conditions. Many authority conditions are prose, which sits in tension with DEC-1 §7.2 determinism.
  - DQ-3 ("checked", "validation") could also be read as making EKS an authorisation gate.
  - The record only asks that these states be *reported*.

- **PKS scope proposal ownership. [I]** Deliverable 2 is PKS work produced under an EKS commission. Draft 4 correctly forbids package changes. It should say that deliverable 2 is a proposal to the PKS owner, not a PKS decision. This is covered by correction C-1.

---

## 4. Statistics and measurement

**Correct.** Per-task raw R/A/P/M, noise, items lost, provenance and versions. The task is the unit. Descriptive only below 6 eligible tasks. Pre-specification before the first task. Exact p, n, ties and direction reported, with no generalisation. All classification rules must be in the protocol (E-8 R2). Relevance is labelled independently.

**Statistical choices that need explicit Principal approval (D-5).** All the specifics below are left to the protocol, which is right. But Draft 4 never says the protocol counts as "fixed" only once the Principal accepts it at a recorded commit before the first task.
- **Ties and the six-task threshold. [F/I]** In the usual sign test, ties are dropped. With 6 eligible tasks and 1 tie, n = 5 and the lowest possible two-sided p is 0.0625 (record §5(5)), so a 0.05 threshold cannot be reached. The protocol must state whether "six eligible tasks" counts tied tasks. This is a Principal choice.
- **One- or two-sided, and the threshold.** The record's arithmetic assumes two-sided 0.05, but neither is decided.
- **Eligibility across contexts. [U]** Q4 makes Membership the *first* validation context. Measurement does not limit eligible tasks to Membership. Whether Organisation or other tasks count toward the six is a Principal choice.
- **Long wait. [F/I]** By D-442, the only near-term Membership task is MEM-12 (S-7 is Newsletter, and S-2b is deferred). Six eligible Membership tasks may be far off. Draft 4 should say that results stay descriptive for as long as that takes, and that the wait does not justify relaxing the protocol.

**Two-stage separation vs. one paired outcome (D-6).**
- [I] The record fixes **one** paired directional outcome per task. It is a single primary endpoint for the sign test.
- DQ-5 asks the protocol to "separate the effects" of package scope and briefing selection.
- These do not conflict if the separation is **descriptive**. For example, score the pre-registered rule variants offline on the same needs log, as diagnosis §5 proposed (S1-a/b × S2-a/b), and report them as secondary descriptive results.
- They **would** conflict if DQ-5 were read as asking for two confirmatory sign tests, with multiplicity and a second outcome. That would be a new decision.
- DQ-5 should say this explicitly.
- Also: only one briefing is actually given to the implementer. The protocol must say which one, and how the counterfactual arms are scored. A baseline package scope for Membership (a second package variant) would itself be package curation, which is not authorised, so the design can only specify it.

**Freezing the selection rule (D-4).**
- [F] The diagnosis §3 warns that its path-neighbourhood rule was chosen post hoc on the only task (forking paths), and §5 asks that candidate rules be pre-registered.
- Draft 4 freezes the *protocol* and records *versions used*. It does **not** require the selection and ranking rule (and the package scope rule) to be frozen at a recorded version before the first validation task, and left unchanged across the series unless the series is restarted.
- Without that, tuning between tasks is possible without breaking any stated rule.

**Needs-log contamination (D-7b).**
- DQ-6 asks for each candidate's "likely package knowledge needed".
- That is a forecast of needs, written before the Membership package is curated and before any needs log.
- It could shape stage-1 curation toward the anticipated tasks and weaken the needs log's blindness. E-8 found that the E-5 commission's framing was the main cause of "not blind".

---

## 5. E-8 independence and governance

| E-8 recommendation | Draft 4 | Finding |
|---|---|---|
| R2a: classification rules live in the protocol, not a commission | DQ-5 last two sentences | **Implemented.** |
| R2b: someone other than the curator writes evaluator and reviewer commissions | §2 Authorship covers *this* reviewer's commission only | **Partly.** No such rule for the future relevance labellers, evaluators and reviewers in DQ-5 and DQ-6, or for the Membership pilot's commissions, which the record requires (D-8). |
| R4: evaluator and reviewer opened by the Principal, or the launch prompt recorded | none | **Omitted** (D-8). |
| Independence limitations disclosed | Deliverable 7 mentions "limitations" | **Partly.** Deliverables are not asked to disclose who authored and who launched them, model-family overlap, or curator involvement. |
| Curator facts separated from independent judgement | §2 Authorship; §5 bullet 4 | **Implemented** in principle. |
| No general or causal claim from one task (R1) | Measurement, last sentence | **Implemented.** |

**Who executes the G-3 design (D-3). [U]**
- Draft 4 never names the actor of the design session.
- If the EKS session (the curator) executes it, the author of the Organisation selection rule designs its successor *and* the measurement protocol that will judge it.
- DQ-5's independent labelling would then be the only independence safeguard.
- This is a Principal choice. It should be made at authorisation and stated in the commission.

**This review's own independence. [F/I]**
- *What the launch does:* it satisfies E-8 R4's fallback. The launch prompt is committed and disclosed (`87517c347`, header "Launch"). Part A is verbatim from the Principal Reviewer, as I verified. The record's precondition "fresh session reviews before execution" is met in form: I share no conversation context with the curator.
- *What it does not do:*
  - It departs from the record's "opened by the Principal" and from the Principal Reviewer's "a genuinely fresh session, opened by the Principal".
  - Part B is curator-authored and goes beyond facts. Its DQ-5 item frames a possible conflict ("so two tests"). I assessed that question independently and reached a different conclusion (no conflict if the separation is descriptive; D-6).
  - I share a model family with the curator, the implementer and earlier evaluators.
  - A fresh context gives neither institutional nor statistical independence.

**Other governance points.**
- Draft 4 is in an **untracked** file. By the logic of Q3, the Principal's authorisation should refer to a committed path at a commit, not to a sha256 of an untracked file (D-15).
- The phrase "independently reviews" in §2 Authorship should be qualified (D-13).

---

## 6. Authority and repository boundaries

**Verified present** (§5, and "Not authorised" in the record):
- no implementation, code, tests, migrations or configuration;
- no DEC-1 change before an accepted ADR;
- no package change;
- no Membership curation, review or promotion;
- no E-7 or E-9;
- no EKS-122 S4–S6 or EKS-123;
- EKS-73 not reopened, and no PBDIGIT-430 prospective use or replay;
- no PBDIGIT-430 merge, push or deploy (wider than the record's "merge", which is acceptable);
- no task authority created or changed;
- no scope expansion.

The only write location is `docs/eks/architecture/g3/` ("No other repository path may be modified or committed"), and corrections are recorded as findings, not applied. **Bounded, as Part A requires.**

**Defects.**
- **D-9:** §5(6) is missing. Without it, the "Not authorised" list could be read as suspending earlier acts, such as Session A's Membership or MEM-12 authorisations. The design must not treat those as cancelled when it describes candidate tasks and their authority sources.
- **D-16: Contradictory obligations.**
  - The repository's standing rules require a session log (`.claude/sessions/`), CONTEXT updates, an EP-01 plan in `docs/plans/`, and a story ID in each commit.
  - "No other path" forbids all of these.
  - The commission must say either that these are excepted (for example, only `.claude/sessions/<date>.md` may be appended) or that they are suspended for this commission. Otherwise the design session must break one instruction or the other.
  - Also, §5 "Work read-only during diagnosis and design" reads as contradicting §6's permission to commit deliverables.
- **D-17: Placement.** `docs/eks/` is not a registered placement root, and recent commits record EKS placement as PENDING (ADR:OQ-2). `docs/eks/architecture/g3/` is chosen, not derived. It is acceptable only if the Principal's authorisation adopts it explicitly as an exception or ruling. The same applies to an ADR held outside the usual ADR location.
- **Minor:** Draft 4 does not say whether the design session may push, or on which branch it commits. The current branch is `election-flow-updated`, with many unrelated changes in the working tree.

---

## 7. Defects ranked by severity

**Major (correct before authorisation)**

**D-1 (Q1; §2 G3-Q1, DQ-2; record §1 Q1, §5(1)).** Nothing fixes criticality as a PKS package property that EKS reads unchanged. Conditional criticality (`criticality_depends_on`) has no treatment. A critical item could be reclassified, or resolved as noncritical, and then "excluded with recorded reason". This is the one path by which a critical item could disappear while every stated rule is followed.

**D-2 (Q2; §2 G3-Q2).** "Never enters the package **as task authority**" weakens the record's "never in the package". Rows that mix plan acceptance with task authorisation have no treatment.

**D-3 (Authorship / E-8; whole commission).** The executing actor of the G-3 design is unnamed. If it is the curator, the protocol-independence finding of E-8 (P2-F4) recurs.

**D-4 (Measurement; DQ-5; diagnosis §3 and §5).** The selection and ranking rule and the package scope rule are not required to be frozen at a recorded version before the first validation task. Tuning between tasks is not prohibited.

**Moderate**

**D-5 (Measurement; §2, DQ-5; record §5(5)).** Draft 4 does not say who fixes the protocol, or that it must be Principal-accepted at a commit before the first task. These remain open Principal choices: whether tied tasks count toward "six eligible", sidedness, threshold, and eligibility across contexts.

**D-6 (DQ-5; record §5(5)).** "Separate the effects" must be read as descriptive and secondary, with exactly one primary paired outcome. It must also state which briefing is delivered and how counterfactual arms are scored.

**D-7 (DQ-2, DQ-6).**
- (a) The provenance of structured task inputs is not required, so human relevance judgement can enter through the inputs.
- (b) DQ-6's "likely package knowledge needed" forecasts needs ahead of the needs log and of curation.

**D-8 (Q4 and E-8; §2 G3-Q4, Authorship, DQ-5).** Three gaps:
- the record's "commissions not written by the curator" for the Membership pilot is omitted;
- the stages are "may specify", not required future gates;
- E-8 R2b and R4 are not applied to future labeller, evaluator and reviewer commissions.

**D-9 (§5(6)).** Omitted.

**D-16 (§5, §6).** The write boundary conflicts with the repository's standing session, CONTEXT, plan and commit-ID obligations. The "read-only during design" wording conflicts with committing deliverables.

**Minor**

**D-10.** The §5 preamble's stop-and-return-to-the-Principal clause is not explicit.

**D-11.** DQ-3 "validation" should mean *reporting*, never granting or denying. Conditions that need prose interpretation must be reported as unevaluated.

**D-12.** Q3 says "Authors and records" where the record says "Code and records". DQ-4 does not require stating which commit is pinned (briefing HEAD, the package's `reviewed_at_commit`, or other) and why.

**D-13.** "Independently reviews" should be qualified as fresh-context review, with limitations disclosed.

**D-14.** "By-reference items" (in the code, = noncritical) is ambiguous next to the "selected reference" disposition.

**D-15.** Draft 4 is untracked. The authorisation should cite a committed version.

**D-17.** The placement of `docs/eks/architecture/g3/` is not derivable and needs an explicit ruling.

**D-18.** Draft 4 does not say whether the design session may push, or on which branch it commits.

---

## 8. Minimal corrections

I propose these for the Principal Reviewer to apply. They are wording only and decide nothing new. The items marked **[Principal]** need a choice at authorisation.

**C-1 (D-1, D-14).** Add to G3-Q1:
> "Criticality, including any `criticality_depends_on` condition, is a property of the PKS package and is read by EKS unchanged. EKS ranks and assigns dispositions; it never reclassifies an item's criticality, status or authority. An item whose criticality is conditional or unresolved is treated as critical. The ADR defines the terms 'by-reference item' and 'selected reference' without overlap."

Also add to deliverable 2: "a proposal to the PKS owner; not a PKS decision".

**C-2 (D-2).** In G3-Q2, replace "never enters the package as task authority" with "never enters the package". Add to DQ-1: "define the treatment of decision rows that combine durable plan acceptance with task authority."

**C-3 (D-3) [Principal].** Add under Authorship:
> "The design session is executed by ⟨actor named at authorisation⟩. If it is the EKS curator, this is disclosed in every deliverable, and the measurement protocol is reviewed by someone other than the curator before acceptance."

**C-4 (D-4).** Add to Measurement:
> "The selection/ranking rule and the package-scope rule are frozen at a recorded commit before the first validation task and are not changed during the series; any change starts a new series and is reported."

**C-5 (D-5) [Principal].** Add:
> "The protocol is fixed only by the Principal's acceptance at a recorded commit, before the first task. The open register must present, as Principal choices: whether tied tasks count toward six eligible tasks; one- or two-sided; the threshold; whether non-Membership tasks are eligible."

**C-6 (D-6).** Add to DQ-5:
> "Exactly one primary paired directional outcome per task (record §5(5)). Stage separation is reported descriptively (e.g. pre-registered rule variants scored offline on the same needs log); any second confirmatory test is a matter for a new Principal decision. State which briefing the implementer receives and how other arms are scored."

**C-7 (D-7).**
- Add to DQ-2: "state who supplies each structured input and from what source."
- In DQ-6, replace "the likely package knowledge needed" with "the knowledge categories in scope (no item-level need forecast)". Alternatively, delete that bullet.

**C-8 (D-8).**
- In G3-Q4, change "may specify the required stages" to "the following are required future gates, each needing its own authority; the design may detail them".
- Add "commissions not written by the curator".
- In DQ-5, require that evaluator, labeller and reviewer commissions are not written by the curator, and that these roles are opened by the Principal or their launch prompt is recorded (E-8 R2, R4).

**C-9 (D-9).** Add to §5:
> "The record's 'Not authorised' list limits what the G-3 decisions authorise; it does not cancel or reinterpret earlier authority acts (record §5(6))."

**C-10 (D-16, D-17, D-18) [Principal].** In §6, state the permitted exceptions (e.g. appending today's session log), or suspend the standing obligations explicitly. Change §5 bullet 1 to "Read-only outside the write boundary". State whether a push is permitted, and on which branch. The authorisation should adopt `docs/eks/architecture/g3/` explicitly, given that EKS placement is PENDING.

**C-11 (D-10 to D-13).**
- Add: "if the design finds that a clarification would change a selected option, it stops and returns to the Principal".
- In DQ-3: "report, never grant or deny; conditions needing prose interpretation are reported as unevaluated".
- In G3-Q3: change "Authors and records" to "Code and records". Add to DQ-4: "state which commit is pinned and why".
- In Authorship: change "independently reviews" to "reviews in a fresh context; limitations disclosed".

**C-12 (D-15).** Commit Draft 5 before authorisation, and cite it by path and commit.

---

## 9. Readiness for the Principal's authorisation decision

- **Not ready as Draft 4 stands.** D-1 to D-4 leave open, respectively:
  - a silent-downgrade path for critical items;
  - a weakened Q2 boundary;
  - an unresolved independence question;
  - a post-hoc tuning path.
- **Ready for the authorisation decision once C-1 to C-9 and C-11 are applied** by the Principal Reviewer (not the curator), and once the Principal decides the bracketed choices in C-3, C-5 and C-10 at authorisation.
  - These corrections change no selected option.
  - Whether a focused re-check is needed after revision is the Principal's decision. In my view, a check of the changed passages only would be enough.
- **Bottom line:** in substance, Draft 4 faithfully translates the governing decisions into a bounded design commission. After the corrections it would also be safe.
- This review did not execute the commission and did not begin G-3 design. It wrote nothing to the repository.
