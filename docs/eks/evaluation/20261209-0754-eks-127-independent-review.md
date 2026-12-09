# EKS-127 — Independent review of the reverse knowledge-coverage test (verbatim)

Recorded under EKS-127, the Principal's decision of 2026-12-09 (G-3 decision record §12), as a G-3 record at the Q-7 interim location (§7). Verbatim, not rewritten; sha256 of the text below: `9479fe2c54e5465714ec17fc4abb2daa3c551afd974d41262dafcdef95e12aee`. A fresh, read-only Claude subagent launched by the curator: same model family, not institutionally independent; Step 9 not covered. It was commissioned under the provisional ID "EKS-124" (already taken); the ID is EKS-127.

---

# EKS-124 — Independent review of the reverse knowledge-coverage test (S-5 Steps 6–8)

**Commission:** `scratchpad/eks124/commission.md` (Principal Reviewer / Human ARB Chief).
**Subject:** the EKS curator's report `scratchpad/reverse/reverse-coverage-test-report.md` and its raw extracts.
**Mode:** strictly read-only. No repository file changed, no git write command, no `npm run eks:briefing`, no test harness run. All scratch files are under `scratchpad/eks124/` (`plan-v0.md`, `plan-head.md`, `pkg.yaml`, `register-*.md`, `parent.md`, `*.ids`).
**Repository:** `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1`, HEAD `06777f387` (branch `election-flow-updated`).

**Labels:** **[V]** verified fact (method stated) · **[I]** interpretation · **[H]** hypothesis · **[Rec]** recommendation · **[U]** unresolved question.

---

## 0. Independence disclosure

- **Model family:** I am Claude (Anthropic), the same model family as the EKS curator and as Session A, the implementer.
- **How I was launched:** the curator's session launched me as a subagent. The commission was written by the Principal Reviewer and relayed through that session.
- **Prior context:** I share no prior review context. I started from the commission file. I read the curator's report as a set of claims, then rebuilt every extract from git myself (`git show`, `git grep`, `git ls-tree`).
- **Limitations:**
  - Same model family: I may share the curator's and the implementer's blind spots, such as reading a plan the way it was written to be read.
  - Launched by an interested party. This is a fresh context, not institutional independence.
  - I did not read every evidence file (evidence 01–54) or every guide. My trace of review findings covers the plan Rev 1 review, the Rev 2 check, the Step 6, Step 7, slice 8.1 and slice 8.2 reviews, the slice 6.3, 7.3 and 8.1b verifications, and the Step 8 / Steps 6–8 review. It does not cover the Step 9 review, which is outside "Steps 6–8".
  - The printed briefing text was never saved. I rebuilt its content from the local log `engineering/verification/observations/briefing.jsonl` (git-ignored; read only, not modified) and from the package at the resolution commit.

---

## 1. Independent executive review

1. **RC-1 (0 of 12) is reproduced exactly.** [V]
   - The plan as first committed (`4c57542c0`) cites 12 decisions outside the copied briefing block.
   - None of the 12 is a package decision, and none appears anywhere in the package text, even by reference.
2. **The curator's causal account of RC-1 is incomplete, and partly wrong in emphasis.** [V/I] The curator says the cause is "structural": the package is selected from main-branch code, and the S-5 code sits on another branch. Per decision, I find three separate causes:
   - **The branch** explains only **6 of 12**. D-455, D-457, D-489, D-491, D-498 and D-501 are cited by S-5 code on the branch at `b9fe033bf`, which is the plan's own stated worktree HEAD.
   - **The pin date** matters for **7 of 12**. D-498 … D-512 were decided after the package's `reviewed_at_commit` `ad643b0d2` (2026-12-03).
   - **The code-citation rule** excludes **6 of 12** on any branch. D-474, D-503, D-506, D-509, D-511 and D-512 are cited by no production code anywhere: they are acceptance, closure and authority acts.
   - So **even a package built from the S-5 branch and re-pinned at the briefing commit would have held at most 6 of 12.** At the actual pin, a branch-aware selection would have held 4.
   - The branch is a contributing cause, not the root cause. The selection unit ("decisions cited by code") is the root cause, and pin currency comes second.
3. **RC-6 does not hold as stated.** [V] The curator concludes that "every design question … was resolved by the task's records" and that "EKS added no decisive knowledge". This conflates two things:
   - **A, the governing records the plan cites,** largely held the needed knowledge.
   - **The plan Rev 1 text** did not carry it correctly. The independent review of plan Rev 1 (`baed6b702`) found **five MAJOR findings** (P678-1 … P678-5), and the Rev 2 check (`0bfcd0784`) found another (C678-1).
   - At least three of those six MAJORs concern knowledge that **was in the delivered briefing**:
     - **D-103:** C2 is Membership's only published statement of membership (P678-3, C678-1);
     - **D-418:** the organisation's "now" is the organisation database clock, read through `OrganisationClock` (P678-1);
     - **D-374:** no calendar answer before the zone is established (P678-1's "instant inside the zone history").
   - The curator classified all three as "unrelated". The curator's report never mentions the plan Rev 1 review.
4. **H5 ("no incremental value") is not supported as worded.** [I] What the evidence supports is narrower: **the delivered briefing contained relevant knowledge, and there is no evidence that it was used.** The plan's own text says "none is an S-5 Steps 6–8 decision" (plan l.18, unchanged at HEAD l.17). The plan's errors were caught by independent review, not by EKS. Whether reading the briefing would have prevented any MAJOR cannot be established from the record [U]. The same knowledge was also reachable through A (parent plan §8 l.408 "C2 states them"; Step 5 plan cites D-103; parent l.176–177 on `NotEstablished` / `BeforeCalendar`).
5. **What was missing from both sources is code-level fact, not decision knowledge.** [V/I] The largest class of material review findings is false or unverified claims about existing code and harness behaviour:
   - the clock fixture (P678-1);
   - window d's transaction semantics (P678-2);
   - J-5's exception flow (P678-5);
   - `authority-date` being unreachable (P678-13);
   - the C2 in-force rows (C678-1);
   - PBDIGIT-444, the S-3 exception chain carrying personal data.
   Neither a decision package nor a plan holds such facts. Independent review with code reading caught them.
6. **The briefing's own gaps were relevant.** [V/I] The curator calls the four package-level gaps irrelevant to the task. I disagree for two of them:
   - **G-3** states the exact limitation behind RC-1: "selection by code citation … decisions binding Organisation but not cited in its code are outside this package".
   - **G-4** states that plan-approval rows carry substance living in the plans they approve.
   - Together they told the consumer, ahead of time, that the task's decisions would not be in the briefing.
7. **The overall direction of the curator's recommendation survives, on narrower grounds.** [I]
   - T3 is adequate for *decision* knowledge in disciplined Session A tasks.
   - T2 does not fix RC-1.
   - T4 has a plausible value case. One concrete candidate exists in this task (an imprecise citation, §4 J-2 / D-474), but it is not decisive.
   - The curator's claim that "the package cannot hold an in-flight task's decisions" should be reworded. The register held all 12 at the briefing commit. A rule that reads the register, or the plan's citations, could have selected them; the code-citation rule did not.

---

## 2. Reproduced 0/12 comparison

### 2.1 Frozen sources [V]
| Input | Identity | How verified |
|---|---|---|
| Plan, first commit | `4c57542c0`, `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md`, 228 lines | `git show --stat 4c57542c0`; parent commit is `b4e6c73de` |
| Briefing | `ff4529f06f4544918696dab4e96e3b6b`, `head_commit` `b4e6c73de…`, `observed_at` 2026-12-08T06:07:06Z, package `reviewed_at_commit` `ad643b0d2`, `agent_use: "not observed"` | local `briefing.jsonl` |
| Package | `docs/knowledge/portal/packages/organisation.yaml` at `b4e6c73de`, blob `9542fa44de31…`, revision 10, 1,111 lines | `git rev-parse` |
| Register | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` at `b4e6c73de` (3,172 lines) and at `ad643b0d2` (3,074 lines) | `git show` |
| Parent plan | `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` at `b4e6c73de`, blob `0038cb9abd34` | `git rev-parse` |

### 2.2 The package [V]
- **40 decisions** (`- id: D-…`) plus 4 gaps (G-1 … G-4). The highest decision is **D-453**.
- 30 decisions are `critical: true`.
- The briefing log lists the same 30 as `critical` and 10 as `by_reference`: D-179, D-278, D-335, D-339, D-356, D-375, D-391, D-408, D-416, D-453.
- **Selection rule (`pkg.yaml` l.15):** "every decision row cited by app/Contexts/Organisation code at 2f552ac1a (39), plus the context-map anchor D-103; 40 items".
- **Reproduced:**
  - `git grep -ohE 'D-[0-9]+' 2f552ac1a -- app/Contexts/Organisation` gives 39 IDs.
  - Its symmetric difference with the package's 40 is exactly `{D-103}`. The rule is applied as stated.
- **Drift (minor, not task-relevant):**
  - At `b4e6c73de`, Organisation code also cites **D-499** (`Infrastructure/Calendar/PhpIanaZoneRules.php`). The package lacks it.
  - The package was stale against its own rule at briefing time. This does not affect RC-1.
- **A correction to the raw extract:** the curator's `reverse/pkg.ids` (64 IDs) is a full-text extraction that includes references such as D-454 and D-496, not the 40 decisions. The report itself correctly uses 40.

### 2.3 Plan-cited decisions, with the briefing block excluded [V]
- Plan v0 lines 15–26 hold the `Engineering briefing:` line and the copied contribution record, which lists the 30 delivered IDs.
- Excluding lines 14–27 leaves exactly 12 decisions: **D-455, D-457, D-474, D-489, D-491, D-498, D-501, D-503, D-506, D-509, D-511, D-512** (§M l.226, also cited in the body).
- **Contamination check:**
  - Without the exclusion, the plan's ID set is those 12 plus the 30 delivered IDs.
  - The plan body cites **no** package decision in its own text, not even D-388/D-392, which the parent plan cites.
  - The exclusion is correct and necessary.

### 2.4 Comparison, per decision [V]
| Decision | Kind (from the register row) | In register at `b4e6c73de` (line) | At pin `ad643b0d2` | Cited by app code, main `2f552ac1a` | Cited by app code, S-5 branch `b9fe033bf` | In package (as item / anywhere in text) | Which cause excludes it |
|---|---|---|---|---|---|---|---|
| D-455 | S-5 scoping (Q-S5-1…4): substantive | 2826 | yes | 0 | 13 hits | no / no | branch |
| D-457 | S-5 tactical plan Rev 2.1 approval + Q-S5-5…10: substantive | 2838 | yes | 0 | 14 | no / no | branch |
| D-474 | slice 4.1 accepted with conditions; dispositions (test-only staging techniques) | 2940 | yes | 0 | 0 (tests only: 4) | no / no | code-citation rule |
| D-489 | Step 5 gates S5G-1…; reading of D-457 Q-S5-6 | 3030 | yes | 0 | 4 | no / no | branch |
| D-491 | Step 5 plan approved; P-1 lock-loss rule | 3042 | yes | 0 | 11 | no / no | branch |
| D-498 | slice 5.3 preparation: P1 (run-failing refusal keeps the intent), P2, P3 | 3084 | **no** | 0 | 5 | no / no | pin + branch |
| D-501 | slice 5.3 accepted with conditions | 3104 | no | 0 | 1 | no / no | pin + branch |
| D-503 | slice 5.3 follow-up verified | 3116 | no | 0 | 0 (tests: 1) | no / no | pin + rule |
| D-506 | slice 5.4 closed | 3134 | no | 0 | 0 | no / no | pin + rule |
| D-509 | slice 5.5 closed | 3152 | no | 0 | 0 | no / no | pin + rule |
| D-511 | Step 5 accepted and closed; carry-overs | 3164 | no | 0 | 0 | no / no | pin + rule |
| D-512 | plan preparation authorised | 3170 | no | 0 | 0 | no / no | pin + rule |

**Result: 0 of 12 in the package, 0 of 12 delivered, 0 of 12 present by reference.** [V]

### 2.5 Authority and supersession [V/I]
- Each row states its own authority: "the Principal, <date>", most recorded by Session A. D-496 rules that each row governs at the status it states.
- I found **no recorded supersession** of any of the 12 at `b4e6c73de`.
- **D-489 S5G-2 qualifies D-457 Q-S5-6 (d)** "by a dated clarification", explicitly without rewriting it. The plan cites both, and its C.2 item 2 ("the original recording date") is consistent with them.
- **Imprecise citation:**
  - The plan cites "D-474 (clarification 3)" (§I l.197; HEAD §M l.320).
  - The D-474 row contains no numbered "clarification 3". The relevant content is its disposition "G6: … the boundary-head lock accepted as test-only techniques".
  - The label appears to come from the slice 4.4 review (`2026-12-02-pbdigit433-s5-step4-slice4-4-independent-review.md` l.171). The citation resolves only by interpretation [V/I].
  - No review flagged it, and it caused no defect.

### 2.6 Did the S-5 import code exist at the source and briefing commits? [V]
- `git ls-tree -r` shows 0 `…/Import/` files under `app/Contexts/Organisation` at `2f552ac1a`, `ad643b0d2`, `b4e6c73de` and HEAD (83 Organisation files each).
- The branch `organisation/s5-thin-import-coordinator` (worktree `../nrna1-s5`, now at `75f84d1f2`) has 84 Import files (171 Organisation files). Its merge base with HEAD is `331270ee6` (2026-11-30).
- The briefing's three `--path` arguments therefore named files that did not exist on the tree where EKS ran.
- **The S-5 task's records were split across branches.** [V]
  - On the main branch: the decision register, the plans and the reviews.
  - On the S-5 branch: the code, and the evidence directory `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/` (0 files at `b4e6c73de`, 45 at `b9fe033bf`).

**Does the branch materially explain the miss?** Partly. It is a sufficient cause for D-455, D-457, D-489 and D-491. It is a necessary but not sufficient cause for D-498 and D-501, which also needed a fresher pin. It is irrelevant for the other six.

---

## 3. Independent task-question coverage matrix

**Columns:**
- **Plan statement:** plan v0 at `4c57542c0`, with line numbers.
- **A:** the plan plus its cited governing records.
- **B:** the delivered briefing.
- **Review outcome:** what the independent reviews found against the plan text.

| Q | What the task needed to answer | Plan statement (v0) | Source cited | Does the source answer it? | Additional knowledge actually needed (evidence) | B (briefing) contribution |
|---|---|---|---|---|---|---|
| **C.1-1 G-INT** | No Organisation production entry point calls the import | l.76 | D-455 (Q-S5-2 "no production entry point"); parent §6.6 | **Yes**: D-455 is authoritative and on point | Code facts: the commands must be named, the provider exemption is unnecessary, routes/config are already covered (P678-8, MINOR) | none |
| **C.1-2 G-CTX** | Organisation Domain/Application import no other context | l.77 | parent §8 "Organisation Domain and Application free of other contexts"; evidence 39 | **Yes** for the rule. **The plan narrowed it** to `Domain/Import`, `Application/Import` (P678-7) | Parser limits: group `use`, lower-case `app` (R6-1) | **D-376 / D-433** "Organisation's Domain and Application import nothing new" is the decision basis. D-376 is in A via the parent; D-433 is B-only, supporting |
| **C.1-3 G-SQL** | No SQL on other contexts' tables | l.78 | parent §8 "no cross-context SQL" | **Yes** for the rule | Code facts: `pg_locks`, CTE `k` (P678-6, C678-5); scanner limits (R6-2, R6-3) | D-389 "writes no other context's facts; uses their published ports" (in A) |
| **C.1-4 R53-7 / J-1** | Fix the outer catch, or guard only | l.79–81, J-1 l.205 | evidence 39; review `7a70a9e1e`; D-491 P-1 (the lock-loss rule) | **Yes**: P-1 fixes the rule, the reviews fix the defect | R6-4 (X2/X4 mutants survive) is test strength | none |
| **C.2-1 window c** | Recovery after S-4 commits and the caller fails | l.91 | parent §6.2, §8-5; D-457 Q-S5-6 (d) | **Yes** | C678-7 one-shot decorators (code) | D-389 "no cross-context atomicity" (in A) |
| **C.2-2 later day** | The re-run on a later organisation day keeps the original date | l.92 ("the harness's existing clock fixture") | D-457 Q-S5-6 (d); D-489 S5G-2; parent §8-5 | **Rule: yes. Staging: no.** The plan asserted a non-existent fixture | **P678-1 MAJOR:** there is no clock fixture; `today` is `clock_timestamp()` on the routed connection; bind `OrganisationClock`; the instant must lie inside the zone history. R7-2 MAJOR: the test did not observe the later day | **D-418** (the organisation's "now" is the organisation database clock, read by the `OrganisationClock` adapter) and **D-374** (no calendar answer before zone establishment), both B-only, on point; D-426 supporting. **Delivered, not used** |
| **C.2-3 window d** | The result-write failure and its recovery | l.93 | parent §6.2 (d) | **Yes**, but the plan **misread** it | **P678-2 MAJOR:** `protect` is one transaction; "commit then throw" is impossible | none |
| **C.2-4 S-4 refusal / J-2** | Which refusal to stage | l.94–95, J-2 l.206 | D-474 ("clarification 3"); evidence 39 R5X-9 | **Partly.** The D-474 citation is imprecise (§2.5). The binding R5X-9 wording names `authority-date`, which is unreachable | **P678-13:** unreachable by construction (code); the deviation must be acknowledged | none |
| **C.2-5 run-failing refusal** | `idempotency_key_conflict` keeps the intent | l.96 | **D-498 P1** (the intent is kept on a run-failing refusal) | **Yes.** D-498 is the decisive rule; it is in A and outside B | none material | none (D-498 absent; after the pin) |
| **C.2-6 R5X-7** | Can a person record be removed? | l.97–99 | evidence 39 | Yes (stop-and-report design) | Triggers and FK (code; R7-10) | D-446 (in A) |
| **C.2-7 race** | Two backends | l.100 | parent §8-4 | Yes | R7-6 (test strength) | none |
| **C.2-8 two packages** | One number, two packages | l.101 ("one after the other") | parent §8-4 ("executed **concurrently**") | **No:** the plan departed from the parent | **P678-11:** sequential runs fail at re-validation; interleave; C678-4 | D-413 / D-392 (in A) |
| **C.2-9 isolation** | Organisation B untouched | l.102 | parent §8-6 | Yes | — | D-101 (never disclosed to another organisation), B-only, supporting |
| **C.2-10 personal data** | No name or e-mail in logs, exceptions, report or evidence | l.103 (omits logs) | parent §8-7 (includes **logs**) | **Partly:** the plan omitted logs | **P678-12:** the `QueryException` message carries the bindings. **R7-1 MAJOR / PBDIGIT-444:** the S-3 `PersonRecordIntegrityFailure` chain carries name and e-mail (a pre-existing defect in main-branch S-3 code) | D-446 Q-S3-7b "S-3 holds synthetic data only…", in A via the parent; relevant to the later D-531 "synthetic data only" limit |
| **C.2-11 S5R-11** | Not staged | l.104 | review | Yes (disclosed) | P678-13 acknowledgement | none |
| **C.2-12 PBDIGIT-443 / J-3** | In or out | l.105, J-3 l.207 | the backlog item | Yes | — | none |
| **(missing in v0) parent §8-1/§8-2** | Attestation through Governance's commands; "C2 states them" | absent | parent §8 l.405–408; Step 5 plan l.509 | **A had it; the plan dropped it** | **P678-3 MAJOR**, then **C678-1 MAJOR** (C2 per row; D-390 "no term recorded is lapsed") | **D-103** (membership stated only by Membership through CR-01 C1/C2), B-only in this comparison (but cited in the Step 5 plan, so also in A). On point; **delivered, not used** |
| **C.3-1 unit gaps** | R5X-1, R5X-2, R53-5 | l.108–111 | evidence 39 | Yes | R81-1, R81-2 (test strength) | none |
| **C.3-2 R5X-5 / J-4** | A CHECK-safe mapping vs a migration | l.112–115, J-4 l.208, "No migration" l.149 | evidence 39; D-491 "NOT authorised: … production migration or data"; parent D-454 "Production remains locked (D-288)" | **Yes.** Note: the curator attributes the "production migration" exclusion to **D-512**, but **D-512's text does not mention migration**. The exclusion comes from **D-491** and **D-454→D-288**, both in A | **P678-10:** four reasons, not one (code). R8-9: People value objects can reach R5X-5 | **D-288**, consistent but **not decisive**: J-4 (b) would be a development/test migration, which D-288 (production lock) does not forbid. The plan's "no migration" is its own scope choice |
| **C.3-3 R5X-6 / J-5** | Keep and pin, or carry the reason | l.116–120, J-5 l.209 | evidence 39 | **No:** the plan's rationale was false | **P678-5 MAJOR:** no exception carries the original reason (code flow) | none |
| **C.3-4 planted faults** | Reconcile the parent §8 fault list | l.121–129 | parent §8 (fault list l.418–426) | **A had it; the plan did not reconcile it** | **P678-4 MAJOR** | none |
| **C.3-5 regression** | Five contexts and the full suite | l.130–133 | parent §8 | Yes | **R8-1 MAJOR** (evidence integrity: the full PostgreSQL suite has no Organisation directory) | none |
| **J-6 review cadence** | Per step, or per slice | l.210 | D-455/D-457 practice (curator); the plan's own design | Yes (procedural) | — | none |
| **Authority / scope** | GO, not authorised | header l.6, l.13 | D-512, D-511, D-491 | Yes | — | none |

**Synthesis:**
- **A (the records) answered** every question's *rules*. [V]
- **The plan v0 text** misapplied or omitted A in at least 5 places:
  - C.2-3 (window d);
  - C.2-8 (two packages);
  - C.2-10 (personal data);
  - parent §8-1/§8-2;
  - C.3-4 (planted faults).
- **It asserted false code facts** in 3 places: C.2-2, C.3-3 and C.2-4.
- **B held on-point knowledge** for 2 of those 8 sites: C.2-2 (D-418, D-374) and §8-2 (D-103). The plan did not use it.

---

## 4. Review-finding-to-knowledge traceability matrix

**Cause categories (commission §5):**
- **MP:** missing in the task plan;
- **MK:** missing in the Organisation package;
- **MU:** misunderstanding of existing knowledge;
- **ID:** implementation defect;
- **TV:** test or verification limitation;
- **AS:** authority or scope issue;
- **UN:** unrelated.

"Where it was known" records the document in which the knowledge existed before the finding.

| Finding | Severity | Commit | Primary cause | Where the knowledge existed | In B? |
|---|---|---|---|---|---|
| P678-1 no clock fixture | MAJOR | `baed6b702` | **MU** (a false claim about the harness) + MP | code (`OrganisationDatabaseClock.php`, `OrganisationServiceProvider.php:79`); D-418/D-374 for the rule | **yes (D-418, D-374), unused** |
| P678-2 window d | MAJOR | `baed6b702` | **MU** (parent §6.2 misread; transaction semantics) | parent §6.2; code | no |
| P678-3 parent §8-1/§8-2 (Governance command; C2) | MAJOR | `baed6b702` | **MP** (dropped from A) | parent §8 l.405–408; Step 5 plan l.509; D-103 | **yes (D-103), unused** |
| P678-4 planted-fault reconciliation | MAJOR | `baed6b702` | **MP** | parent §8 fault list | no |
| P678-5 J-5 false fact | MAJOR | `baed6b702` | **MU** (code flow) | code (`ImportRowExecutor.php`) | no |
| P678-6/-7/-8/-9 guards | MINOR | `baed6b702` | MU / MP (code facts; parent tripwire) | code; parent §6.6 | partly (D-376/D-433 for -7) |
| P678-10 four reasons | MINOR | `baed6b702` | MU (code) | `RegisterValidation.php` | no |
| P678-11 concurrent vs sequential | MINOR | `baed6b702` | **MU** (parent §8-4 misread) | parent | no |
| P678-12 logs | MINOR | `baed6b702` | MP | parent §8-7 | no |
| P678-13 `authority-date` unreachable | MINOR | `baed6b702` | MU / AS (binding wording vs reachability) | code; evidence 39 | no |
| P678-14 windows a/b | MINOR | `baed6b702` | MP | whole-step review `7a70a9e1e` | no |
| P678-15 EKS record not copied unedited | OBS | `baed6b702` | AS (the EKS-85 process) | EKS-85 instruction | n/a |
| C678-1 C2 in-force overclaim | MAJOR | `0bfcd0784` | **MU** (D-390; fixture rows) | D-390 (parent; not in the package); code | partly (D-103 frames C2; D-390 absent) |
| C678-2…8 | MINOR/OBS | `0bfcd0784` | MU (code) | code | no |
| R6-1…R6-3 guard parsing gaps | MINOR | `2eddc6049` | TV | — | no |
| R6-4 outer-catch mutants | MINOR | `2eddc6049` | TV | — | no |
| R7-1 personal-data exception leg cannot fail; PBDIGIT-444 | MAJOR | `e3a3cafcb` | **TV** + **ID** (pre-existing S-3 defect, `PostgresPersonRecordRepository.php` at `b4e6c73de` l.~120) | requirement in parent §8-7; the defect lives in main-branch S-3 code governed by D-446, which is in B, but neither source records the exception-chain hazard | **no (missing from both)**, but as a *code defect*, not a missing decision |
| R7-2 later day unobserved | MAJOR | `e3a3cafcb` | TV | — | (D-418 context) |
| R7-3…R7-11 | MINOR/OBS | `e3a3cafcb` | TV; R7-11 AS (the Principal decides) | — | no |
| R81-1, R81-2 | MINOR | `518ac38a4` | TV | — | no |
| R82-1 two spellings | Medium | `2c013365f` | ID (documentation consequence of the J-4 design) | — | no |
| R82-2…R82-7 | Low/Info | `2c013365f` | TV | — | no |
| R8-1 the full PG suite has no Organisation directory | MAJOR (evidence integrity) | `93c6c4249` | **TV** (overclaim in evidence) | `phpunit.membership-pg.xml` | no |
| R8-2 F83-P1 partly killed | MEDIUM | `93c6c4249` | TV | — | (D-101 context) |
| R8-3, R8-4 baselines | MINOR | `93c6c4249` | TV | — | no |
| R8-9 People value objects reach R5X-5 | OBS | `93c6c4249` | MU / cross-component dependency inside Organisation | code | no |
| Slice 6.3, 7.3, 8.1b verifications | VERIFIED WITH OBS | `e60d8bc94`, `2ae8b7cd8`, `b07885f9c` | TV / wording | — | no |

**Answer to commission §5:**
- **Decision knowledge missing from both A and B:** none found. Every rule-level item that a finding relied on was in A, either the plan's citations or the parent and Step 5 plans. [V]
- **Knowledge missing from both:** code-level facts (clock binding, transaction scope, exception flow, fixture rows, parser shapes) and one latent defect (PBDIGIT-444). These are not decision knowledge. [V/I]
- **Was the plan's knowledge view sufficient?** **A, as a source, was sufficient for the explicitly listed design questions. The plan v0 text was not**: it took two independent review rounds (5 + 1 MAJOR) to reach Rev 2.1, approved by D-513. The curator's RC-6 is true of A and false of the plan as written at the time of the briefing. [V/I]
- **Did the "missing" knowledge exist in B?** Three on-point items did (D-103, D-418, D-374). That is evidence of a **use** gap, not a **coverage** gap, for this subset. [I]

---

## 5. Reassessment of all relevance classifications

### 5.1 The "nine briefing items already represented in the parent plan" [V]
- **Confirmed:** D-75, D-354, D-376, D-388, D-389, D-392, D-413, D-446 and D-452 are cited by the parent plan at `b4e6c73de`.
- **Omitted by the curator:**
  - **D-103** is also in A: the Step 5 plan, which the plan v0 header cites, cites it ("Membership … owns the membership truth (D-103, D-440 (1))").
  - Of the 10 by-reference items, **D-408** is in A (parent and Step 5 plan).
- So B ∩ A = **10 critical + 1 by reference**, not 9.
- Classification: agree that these were redundant *as sources*. Disagree that redundancy means no value: D-103 is exactly the item the plan failed to apply (P678-3).

### 5.2 D-288 as "relevant supporting knowledge" (for J-4 (b)) — **downgrade to marginal** [V/I]
- D-288's extract is "Production migrations remain locked"; its applicability is "any Organisation change that adds or alters database migrations".
- J-4 (b) is a development/test migration. D-491 had already authorised migration 500600 under the same lock.
- D-288 neither forbids J-4 (b) nor decides between (a) and (b). The plan's "No migration" (l.149) is a scope choice.
- The curator also mis-sources the plan's exclusion to D-512. The task-side basis is D-491 "NOT authorised: … production migration or data" and D-454 "Production remains locked (D-288)" (cited by the parent).
- D-288 is accurate context for eventual deployment, not decision support for Steps 6–8.

### 5.3 The 20 items classified "unrelated" — **disputed for 7** [I, each with its basis]
| Item | Curator | My classification | Substantive relationship |
|---|---|---|---|
| **D-103** | unrelated | **Relevant, on point** | C2 / CR-01 is Membership's only published statement of membership. That is the knowledge behind P678-3 (MAJOR) and C678-1 (MAJOR). Also in A (Step 5 plan) |
| **D-418** | unrelated (the "now"/calendar group) | **Relevant, on point** | "An organisation's 'now' … is the organisation database's clock … P2's `OrganisationClock` adapter reads it". C.2-2's staging needs exactly this; P678-1's fix binds `OrganisationClock` |
| **D-374** | unrelated | **Relevant, on point** | No calendar answer before zone establishment. P678-1 and R7-2 require the later-day instant to lie inside the zone history |
| **D-426** | unrelated | relevant, supporting | Non-date answers (`NotEstablished`, `BeforeCalendar`) mean the act waits or is refused; this bears on the later-day staging and on parent l.176–177 |
| **D-433** | unrelated | relevant, supporting | "Organisation's Domain and Application import nothing new (D-376)": the basis of G-CTX (C.1-2) |
| **D-233** | unrelated | relevant, supporting | The routed-connection contract: the clock is read on the routed connection (P678-1); the "plain transaction" fault must use the routed connection (P678-18); C2 is built over the routed connection (C678-2) |
| **D-101** | unrelated | relevant, supporting | Person records and contacts are never disclosed to another organisation: the business basis of C.2-9 (isolation) and the contact faults (F83-P1, R8-2) |
| D-102, D-148, D-239, D-280, D-369, D-371, D-372, D-373, D-377, D-378, D-379, D-381, D-447 | unrelated | **agree: unrelated** to Steps 6–8 (registrar recording, time-zone settings, root unit, Identity grants). D-447 (the registrar's record may take a member number) touches member numbers only marginally | — |

**Net:** 13 unrelated (not 20), 3 on point, 4 supporting. "Noise" is 13 of 30, about 43%, not 67%. [I]

### 5.4 The four package-level gaps as "irrelevant to the task" — **disputed for G-3 and G-4** [V/I]
- **G-3** ("Selection by code citation … decisions binding Organisation but not cited in its code are outside this package"): this is the RC-1 mechanism, disclosed in the briefing. It is directly relevant: it told the consumer not to expect task decisions. The briefing's limitation line ("Absent from the extract does not mean inapplicable") says the same.
- **G-4** ("Plan-approval rows … carry substance that lives in the plans they approve"): relevant. D-457, D-491 and D-512 are plan-approval rows of this very task.
- **G-1** (no structured status or supersession): relevant in principle, because it is the reason the D-457/D-489 qualification is not machine-visible. No harm occurred.
- **G-2** (conflict detection not modelled): agree, no task impact observed.

---

## 6. Structural architecture assessment

**Claim under test:** "A knowledge package selected from decisions cited by existing main-branch code cannot reliably provide decisions for an in-flight task whose implementation is still on another branch."

**Verdict: true as a narrow statement. Mis-specified as a root cause.** [I, on the evidence of §2.4]

1. **The selection rule, not the branch, dominates.** Six of the 12 decisions are never cited by code on any branch (§2.4). Code citation is a poor proxy for the kinds of decision a task plan consumes: acceptance, closure, authority and conditions. Merging S-5 would not change this.
2. **Currency is independent of both.** Seven of 12 postdate the pin. Any pinned, reviewed package lags an active decision stream. This task produced D-498 … D-512 in five days.
3. **The branch matters for the code-cited substantive rows** (D-455, D-457, D-489, D-491, D-498, D-501). For those, a selection over the task branch would have worked.
4. **Exceptions and alternatives** (commission §7):
   - **A task plan as an authoritative discovery source?** [I] The plan is not itself authoritative: its header says "CANDIDATE, not approved" until D-513. Its **citation list** points into the authoritative register (each row's authority per D-496). A discovery source of the form "decisions cited by the task plan" is therefore a pointer set into authority, not an authority. It would have held 12/12 here, by construction.
   - **Can task decisions be referenced without copying?** [V] Yes. The package schema already has `residuals` (binding content delivered by reference), the `provenance: {file, line, commit}` triple, and `authoritative_sources.decision_record`. A by-reference entry resolving into the register at a commit fits the existing shape.
   - **Can cross-context knowledge be discovered separately?** [H] Plausibly. The cross-context items that mattered here (D-103 C2/CR-01, D-233 routing, D-389 published ports) are context-map-level facts. `authoritative_sources.context_map: docs/knowledge/schema/bounded-contexts.yaml` already names a separate source. Not tested.
   - **Can the current schema carry another discovery source?** [V/I] The `selection` field is free text, and nothing in the inspected schema ties `decisions` to code citation. The limitation is the curated rule (EKS-118 plan §13 Annex A), not the format. I did not inspect the EKS loader or validator code; whether it enforces any rule is [U].
   - **Limitation of the selection rule, or of the whole PKS/EKS architecture?** [I] Of the selection rule and of pinning cadence, on this evidence. The evidence says nothing about other contexts.
5. **"Task-derived packages are the solution"?** Not established. A plan-citation package would reproduce A (T1). It would add value only through verbatim pinning, resolution checks and supersession checks, which is the T4 territory. For the decision class it would not have prevented any MAJOR finding here, because the MAJORs came from misreading A or from code facts, not from missing decisions.

---

## 7. T1–T4 comparison

| Option | What it would have changed in this task (evidence) | Duplication | Risk | Assessment |
|---|---|---|---|---|
| **T1: plan-derived briefing** (select the decisions the plan cites) | Delivers the 12 rows verbatim. **None of the 6 MAJOR plan findings came from an absent or misread decision row among those 12**, so no MAJOR is prevented. Possible small gain: the "D-474 clarification 3" citation would resolve, or fail to resolve, visibly | high: it re-renders A | creates a second copy of task knowledge (ES-005.4 concern) | **reproduces the existing knowledge in another format** [I] |
| **T2: better context package** (wider or fresher selection) | A fresher pin plus branch-awareness reaches at most 6/12 (§2.4). The other 6 remain outside any code-citation rule. It would add more D-418-type items, which were already delivered and unused | medium | curation cost; more items with the same use problem | **does not solve RC-1**; worsens the signal-to-noise ratio [I] |
| **T3: direct use of task governing records** | What actually happened. A sufficed for the rules. Quality came from **two independent plan reviews** plus per-step reviews, not from EKS | none | loses the **cross-context safety net** and **pinned verbatim provenance**. D-103's C2 constraint was in A only through the Step 5 plan, a second-order citation; in a less disciplined task, nothing would surface it | **suitable for disciplined Session A decision knowledge**, *provided* independent plan review stays mandatory [I] |
| **T4: hybrid checker** (EKS checks the plan's knowledge view) | Concrete candidates from this task: (1) **cross-context dependency:** the plan stages Membership C2 and the Governance attestation without citing D-103/CR-01 (v0) → flag; (2) **citation resolution:** "D-474 clarification 3" does not resolve verbatim → flag; (3) **parent-obligation drift:** the plan omitted parent §8-1/-2/-4/-7 items → flag (only if a checker compares a child plan with its parent's verification matrix); (4) **supersession/qualification:** D-457 Q-S5-6 (d) qualified by D-489 S5G-2 → flag. Candidates (1) and (3) correspond to MAJOR findings that independent review caught | low | false positives; it duplicates independent review; it needs the register's status to be structured (G-1) | **plausible incremental value; not demonstrated** [H] |

**Evidence required before T4 is built** [Rec]:
1. A retrospective, blind replay over at least 3 completed tasks, preferably in more than one context. Has the curator's preparation already been done for one of them?
2. In at least one of them, a T4 check must flag something that the plan missed **and** that independent review either missed or caught only later.
3. A measured false-positive rate.
4. A demonstration that the check is not simply a cheaper re-run of the independent plan review that already exists.

Here, candidates (1) and (3) were caught by the existing review within 11 minutes of the plan commit (`4c57542c0` 07:08 → `baed6b702` 07:19). So **this task shows no unique value for T4**, only overlap.

---

## 8. Final root-cause register

| # | Root cause | Type | Evidence | Confidence |
|---|---|---|---|---|
| RC-A | The package selection unit, "decisions cited by code", excludes acceptance, closure and authority rows | selection rule (structural) | 6/12 never code-cited (§2.4) | high [V] |
| RC-B | The package pin lags the active decision stream | currency | 7/12 after `ad643b0d2` | high [V] |
| RC-C | The in-flight code is on a separate branch; the briefing ran on the main tree, against paths that do not exist there | branch topology | 0 Import files at `b4e6c73de`; 6/12 cited only on the branch | high [V]; contributing, not root |
| RC-D | Delivered, relevant briefing content was not applied | use, not coverage | D-103, D-418 and D-374 delivered; P678-1/-3 and C678-1 MAJOR; the plan says "none is an S-5 Steps 6–8 decision"; `agent_use: "not observed"` | medium [V/I]; that use would have prevented the findings is [U] |
| RC-E | The plan text misread or omitted its own governing records | plan authoring | P678-2, -3, -4, -11, -12 | high [V] |
| RC-F | False claims about existing code and harness behaviour | knowledge class outside both sources | P678-1, -5, -13; C678-1/-3 | high [V] |
| RC-G | Verification artefacts claimed more than the tests proved | verification | R7-1, R7-2, R8-1 | high [V] |
| RC-H | A pre-existing defect in main-branch S-3 code (personal data in the exception chain) | implementation defect | PBDIGIT-444; `PostgresPersonRecordRepository.php` | high [V] |
| RC-I | The curator's report missed the plan Rev 1 review and its MAJORs, and over-classified "unrelated" | analysis gap in the report under review | §4, §5 | high [V] |

---

## 9. Verdicts (commission §9)

### V-1 RC-1, package coverage: **CONFIRMED (0/12); causal attribution REVISED**
- **Confidence:** high.
- **Evidence:** §2.4. No plan decision is in the package, in any field.
- **Counter-evidence:**
  - The package declared this limit itself (G-3).
  - The register held all 12 at the briefing commit, so "cannot" applies to the selection rule, not to the knowledge base.
- **Falsifier:** any of the 12 found in `pkg.yaml` at `b4e6c73de` (none found by `grep -w`).

### V-2 H2, knowledge granularity and selection boundary: **SUPPORTED, reformulated**
- **Confidence:** medium–high.
- **The reformulation:** the selection *unit* (code citation) and the *pin cadence* are the boundary problems. The branch is secondary.
- **Evidence:** 6/12 never code-cited; 7/12 after the pin; 6/12 branch-only.
- **Counter-evidence:** for substantive rows (D-455, D-457, D-489, D-491) a branch-aware selection would have worked.
- **Falsifier:** a task whose plan-cited decisions are mostly code-cited on the main tree before the pin, yet still absent from the package.

### V-3 H3, the task plan as knowledge view: **PARTLY SUPPORTED**
- **Confidence:** medium.
- **Supported:** the plan's *cited records* (A) contained every decision-level answer. [V]
- **Not supported:** the plan *text* as briefed was not an adequate knowledge view. It needed 5+1 MAJOR corrections, three of them omissions or misreadings of A. [V]
- **Counter-evidence:** after two review rounds, Rev 2.1 (D-513) was adequate, and Steps 6–8 found no decision gap.
- **Falsifier:** a Steps 6–8 finding caused by a decision absent from A. None found.

### V-4 H5, no incremental value for disciplined Session A work: **NOT SUPPORTED as worded; a narrower claim is supported**
- **Confidence:** medium.
- **Supported:** "the briefing's content was not used, and no outcome is traceable to it".
- **Not supported:** "the briefing contained nothing relevant". It contained 3 on-point items (D-103, D-418, D-374) for two MAJOR review findings.
- **Counter-evidence:**
  - All three were also reachable in A.
  - Independent review caught the errors within minutes.
  - No evidence shows that reading B would have changed the plan. [U]
- **Falsifier:** a controlled replay in which a session given B (and told to apply it) produces plan v0 without P678-1/P678-3, while a session without B does not.

### V-5 Completeness of the task's own knowledge view: **COMPLETE for decision knowledge; INCOMPLETE for code facts and for the plan's own transcription of A**
- **Confidence:** medium–high.
- **Evidence:** §4 matrix; no decision missing from both sources.
- **Counter-evidence:** I did not trace the Step 9 review or every evidence file.
- **Falsifier:** a Step 6–8 finding whose cause is a register decision that neither A nor B contained.

### V-6 T3 suitability: **SUITABLE for disciplined Session A decision knowledge, CONDITIONAL**
- **Confidence:** medium.
- **Condition:** keep the mandatory independent plan review. It, not EKS, caught the plan's knowledge errors.
- **Lost under T3:** a cross-context prompt (D-103-type knowledge) and pinned verbatim provenance.
- **Counter-evidence:** one task, one context, a highly disciplined record-keeping regime.
- **Falsifier:** a disciplined task where a context-level item not reachable from A is necessary.

### V-7 T4 potential value: **PLAUSIBLE, NOT DEMONSTRATED**
- **Confidence:** low–medium.
- **Evidence:** four checkable signals exist in this task (§7). Two of them map onto MAJORs that independent review already caught.
- **Counter-evidence:** total overlap with existing review in this task; no unique catch.
- **Falsifier:** a blind replay set in which T4 flags nothing that independent review missed.

---

## 10. Recommended Principal decisions [Rec]

1. **Accept RC-1 (0/12) as verified.** Record the corrected attribution: the code-citation selection rule (6/12) and the pin currency (7/12) are primary; the branch topology (6/12) contributes. Do not record "a package cannot hold an in-flight task's decisions": the register held them.
2. **Do not accept RC-6 / H5 as stated.** Record instead:
   - "the task's governing records held the decision knowledge";
   - "the plan text required two independent review rounds (P678 five MAJOR, C678 one MAJOR)";
   - "the briefing delivered three on-point items (D-103, D-418, D-374) that were not applied; their counterfactual effect is unknown".
3. **Correct the curator's relevance figures:**
   - B ∩ A = 10 critical + 1 by reference;
   - B-only relevant = 7 (3 on point, 4 supporting);
   - unrelated = 13;
   - D-288 marginal, not supporting;
   - G-3 and G-4 relevant.
   - Also correct the D-512 / production-migration attribution to D-491 and D-454→D-288.
4. **T3 for Session A may proceed if you choose,** conditional on keeping mandatory independent plan review. Changing the EKS-85 instruction is your act. This review does not recommend for or against parking EKS beyond that condition.
5. **Do not pursue T2.** **Do not pursue T1 as a briefing;** it duplicates A.
6. **Keep T4 as a hypothesis only.** If you wish to test it, commission a blind retrospective replay over at least 3 completed tasks, using the evidence bar in §7, before any design or implementation.
7. **Commission or record separately, outside this review's authority:**
   - whether EKS should refuse or warn when `--path` arguments do not exist on the tree it runs on (the briefing's three paths did not exist at `b4e6c73de`) [H];
   - the package's drift against its own rule (D-499) [V].
8. **Where to record this review** (e.g. `docs/eks/evaluation/`) is your decision. Placement must be resolved through `php scripts/doc-placement.php`; I have not run it.

**Unresolved questions [U]:**
- U-1: whether any Session A reader actually read the briefing content (`agent_use: "not observed"`).
- U-2: what "D-474 clarification 3" precisely denotes in the authority record.
- U-3: whether the EKS loader constrains `selection` to code citation (code not inspected).
- U-4: whether the Step 9 review (`12fb5fc29`) contains findings with a knowledge cause (outside Steps 6–8, not traced).

**STOP.** Nothing here is implemented. I await the Principal's decision.

**End of EKS-124 independent review**
