# EKS-127 — Reverse knowledge-coverage test, S-5 Steps 6–8 (curator, verbatim)

Recorded under EKS-127, the Principal's decision of 2026-12-09 (G-3 decision record §12), as a G-3 record at the Q-7 interim location (§7). Verbatim, not rewritten; sha256 of the text below: `e08cfb09dfe860cf841a88df685c081763663473a06c2db2c1c5a29606f12d52`. Written by the EKS curator (an interested party). **Superseded in part by the independent review** (record next to this file); the accepted, corrected findings are in decision record §12. It proposed "EKS-124", which was already taken.

---

# Reverse knowledge-coverage test: RC-1 and RC-6 (S-5 Steps 6–8)

**Commission:** the Principal Reviewer's "Reverse Knowledge-Coverage Test", relayed by the Principal on 2026-12-09.

**Identifier:** not assigned. EKS-119 is taken (the SessionStart hook repair). EKS-120…123 are taken (backlog files under `docs/knowledgeos/backlog/`). The only "EKS-142" hit is the substring of a typo, "EKS-1425". **EKS-124 appears unused** [V, `git grep -E "EKS-1[2-9][0-9]" HEAD`]. Allocating it is the Principal's act.

**Investigator:** the EKS session. It curated the Organisation package and implemented slices 1–2, so it is an interested party. It shares a model family with Session A. Nothing here is independent validation.

**Mode:** read-only; no commits.

**Labels:** [V] verified (the method is given) · [R] reported · [I] interpretation · [H] hypothesis · [Rec] recommendation.

**Raw evidence:** `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad/reverse/`, holding `plan-v0.md`, `plan-head.md`, `pkg.yaml` and the `*.ids` lists.

---

## 1. Executive conclusion

1. **RC-1 is confirmed, and stronger than stated.** [V]
   - The plan body cites **12** decisions: D-455, D-457, D-474, D-489, D-491, D-498, D-501, D-503, D-506, D-509, D-511, D-512 (§M).
   - **None of the 12 is in the Organisation package. None was delivered.**
   - The package's 40 decisions all lie at **D-453 or below**.
2. **The cause is structural, not a curation slip.** [V]
   - The package's selection rule is: *"every decision row cited by app/Contexts/Organisation code at 2f552ac1a, plus D-103"* (`pkg.yaml` `selection`).
   - At both 2f552ac1a and the briefing commit b4e6c73de, `app/Contexts/Organisation/Application/Import/` holds **0 files** on this branch. The S-5 code lives only on the worktree branch `organisation/s5-thin-import-coordinator`.
   - So a package selected from **code that already exists on the main branch** cannot contain the decisions of a **task still being built**, however well it is maintained.
3. **RC-6 is supported for this task.** [V/I]
   - Every design question the plan had to answer (C.1–C.3 and J-1…J-6) was sourced from the task's own records: the parent plan Rev 2.1, the Step 5 plan, evidence 38/39, the whole-step review, and the 12 cited decisions.
   - The briefing added **no** decision and **no** gap that the task records lacked.
   - One delivered item, **D-288** (the production migration control and baseline), is relevant supporting knowledge for J-4 (b). But the plan reached the same answer ("No migration", §D l.149) through its own task authority: D-512 excludes "production migration" (header l.13).
4. **Earliest failure: the knowledge unit (H2).** The question "when is EKS called?" (H4) does not come first. Calling the same package at every slice would deliver the same 30 items. [I]

**The answer to the Principal's question, for this task:**
- **Did the AI pass through EKS? Yes**, once, at the plan gate.
- **Did EKS reach the knowledge level of the work? No.** The work's knowledge lives at the task level: plan, D-rows, evidence and reviews. The package sits at the context level and is selected backwards from existing code.

## 2. Frozen evidence manifest [V]

| Input | Version (commit : blob) |
|---|---|
| Briefing `ff4529f06f4544918696dab4e96e3b6b` | prepared at **b4e6c73de**, the parent of the plan's first commit. One line in the local `briefing.jsonl`. |
| Plan as first committed (contains the briefing record) | `4c57542c0` : `7965a2d816d5` (228 lines; used for all matrices) |
| Plan now | `06777f387` (HEAD) : `7cbfe5111b52` (360 lines; later progress only) |
| Organisation package, as resolved by the briefing | `b4e6c73de` : `9542fa44de31` (rev 10; `reviewed_at_commit` ad643b0d2, 2026-12-03) |
| Organisation decision register | `b4e6c73de` : `eba10416ad40` (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`) |
| Parent S-5 plan | `b4e6c73de` : `0038cb9abd34` |

**Limitations:**
- The printed briefing output was not saved. The comparison uses the plan's copied contribution record (plan l.19–26) and the package at b4e6c73de, which is the briefing's own resolution commit.
- **Contamination guard:** a naive ID match between plan and package gives exactly the 30 delivered IDs, because the plan *copied* them. All matrices therefore exclude plan lines 14–27, the briefing block.

## 3. RC-1: package-coverage matrix (plan-cited decisions)

"In register at the package pin" means the ID occurs in the register at ad643b0d2 (`grep -c`). The authority status is the register row's own, not re-verified row by row [I].

| Plan-cited decision | In register at b4e6c73de? | In register at the package pin? | In package? | Delivered? | Why absent |
|---|---|---|---|---|---|
| D-455, D-457, D-474, D-489, D-491 | yes | **yes** | no | no | excluded by the selection rule: not cited by main-branch Organisation code |
| D-498, D-501, D-503, D-506, D-509, D-511, D-512 | yes | no (decided after 2026-12-03) | no | no | after the pin, and excluded by the selection rule anyway |

**Result:** 0 of 12 covered. The plan cites no package item in its own text.

## 4. RC-6: task-question coverage matrix

| Task question (plan v0) | Source the plan uses | Resolved by the task's records? | Package contribution |
|---|---|---|---|
| C.1 guards: no Organisation-internal caller (G-INT) | evidence 39 §B; parent §6.6 | yes | none |
| C.2 PostgreSQL end-to-end, recovery, concurrency, isolation, personal data | parent §8, §11a, §13; Step 5 plan | yes | D-446 (person record) and D-392/D-413 (member numbers) are relevant background, but **already in the parent plan** |
| C.3 faults, unit gaps, regression | parent §8; evidence 39 | yes | none |
| J-1 R53-7 (outer catch) | evidence 39; review `7a70a9e1e` | yes (recommendation; the Principal decides) | none |
| J-2 which S-4 refusal to stage | S-4 / Governance facts in the parent plan | yes | none |
| J-3 PBDIGIT-443 in scope | the backlog item | yes | none |
| J-4 R5X-5 (CHECK-safe mapping vs migration) | evidence 39; header "production migration not authorised" (D-512) | yes | **D-288** relevant supporting, consistent, not decisive |
| J-5 R5X-6 | evidence 39 | yes | none |
| J-6 review cadence | D-455/D-457 practice | yes | none |
| Authority, GO, scope | D-512, D-511, D-491 | yes | none (task authority is never in the package, by design) |

**Not verified:** whether the plan's own citations were *complete*, i.e. whether any decision was missed by both sources. The Steps 6–8 reviews accepted with conditions [R, `93c6c4249`]. I did not trace every review finding to a knowledge cause. That is the reviewer's task in §8.

## 5. A / B / C comparison and incremental value

| Set | Contents | Count |
|---|---|---|
| **A**: plan and its cited governing records | 12 plan D-rows; the parent plan (39 D-ids, incl. D-75, 354, 376, 388, 389, 392, 413, 446, 452); Step 5 plan; evidence 38/39; review | — |
| **B**: delivered briefing | 30 critical items, 10 by reference | 30 + 10 |
| **B ∩ A** (via the parent plan) | D-75, D-354, D-376, D-388, D-389, D-392, D-413, D-446, D-452 | 9 |
| **B only, relevant** | D-288 (supporting J-4; same outcome reached via D-512) | 1 |
| **B only, not relevant to Steps 6–8** [I] | 20, e.g. calendar/"today" (D-418, D-426, D-433, D-452 partly), Identity (D-101, D-102), contact data, organisation settings (D-369 ff.) | 20 |
| **A only** | the 12 task decisions plus every J-question source | all decisive knowledge |
| **Neither** | not established (see §4 limitation) | ? |

**Answers to the commission's §5 questions:**
- **Did EKS add a relevant decision?** No.
- **A relevant constraint?** One: D-288. It duplicated a constraint the task authority already carried.
- **A missed dependency?** No.
- **A gap?** The briefing's 4 gaps are package-level (register structure, status/supersession). None concerned Steps 6–8.
- **Noise?** 20 of 30 items, by my reading [I].
- **Would the agent have decided differently?** No evidence that it would. The plan's own statement agrees.

## 6. Hypothesis register

| H | Verdict, this task | For | Against | Falsifier |
|---|---|---|---|---|
| **H1** package coverage | **Supported** | §3: 0/12 | — | a plan-cited decision found in the package |
| **H2** granularity / selection unit | **Supported; root cause** | the selection rule reads code on the main branch, and the S-5 code is on another branch (§1.2) | a task-scoped package could still be built under the current schema | a context package, selected the same way, that covers an in-flight task's decisions |
| **H3** plan as the knowledge view | **Supported** | §4: every question resolved by A | completeness of A not independently traced | a review finding caused by knowledge absent from A |
| **H4** integration only at plan time | **True, but secondary** | rule/hook scope [V, earlier report] | more calls deliver the same 30 items | a slice where package knowledge would have changed the outcome |
| **H5** no incremental value for disciplined Session A work | **Supported for S-5 Steps 6–8 only** | §5 | one task; one context; not Membership/Newsletter/Forum | any disciplined task where B adds a decisive item |

**Not generalised:** contexts with weaker plans, or sessions without a decision register, may differ.

## 7. T1–T4 comparison [Rec, no decision]

| | Usefulness, this evidence | Duplication | Authority/provenance | Noise | Cost |
|---|---|---|---|---|---|
| **T1** plan-derived briefing | low: it re-renders set A; the possible gain is a verbatim, pinned extract of cited rows (would catch a superseded citation) | high | good (pinning exists) | low | medium: a new selection source |
| **T2** better context package | **nil for in-flight tasks**: the H2 structure stays | — | good | medium | high (curation) |
| **T3** use task records directly | equal to today's actual practice | none | the task's own | none | **zero** |
| **T4** hybrid: EKS checks cross-context dependencies, gaps and supersession against the plan | **the only option with a plausible increment**, not shown here (no cross-context miss was found) | low | good | low | medium |

**Recommendation:**
- **T3 for Session A now.** Park EKS delivery for disciplined PublicDigit tasks.
- **Keep T4 as the only hypothesis worth a future test.** It would need one task where it catches something the plan missed. Without such a task, don't build it.
- **Do not pursue T2.**
- **Do not implement `eks:ack`**, as the Principal Reviewer advised.

## 8. Independence and reproducibility

- **Reproduce:** run `git show 4c57542c0:<plan>` and `git show b4e6c73de:<package>`. Extract `D-\d+` from the plan, excluding lines 14–27, and from the package, then intersect. The result should be empty.
- **Confirm the selection rule:** read the package's `selection` field, then run `git ls-tree b4e6c73de app/Contexts/Organisation/Application/Import`. The result should be empty.
- **Open to a fresh reviewer:** the relevance classifications in §4–§5 are interpretation and should be re-judged by one.

## 9. Principal decisions

1. Allocate an ID; EKS-124 appears unused.
2. Accept H2 as the root cause: a package selected from code cannot hold an in-flight task's decisions.
3. **Park EKS delivery for Session A (T3).** Session A's plans would then record `Engineering briefing: skipped — <reason>` instead of a briefing. This changes the EKS-85 instruction, which the Principal owns.
4. Whether to commission a fresh reviewer for §4–§5, and whether to record this report under `docs/eks/evaluation/`.

**End of reverse coverage test report**
