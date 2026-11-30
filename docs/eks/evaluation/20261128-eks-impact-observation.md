# EKS impact observation: ten PublicDigit tasks (EKS-100)

| Field | Value |
|---|---|
| **Status** | **OPEN.** Cohort: 0 of 10 entered (entries after D-444). Baseline (§5) and transition rows (§4) recorded 2026-11-28 |
| **Story / plan** | `docs/knowledgeos/backlog/EKS-100-eks-impact-observation-ten-publicdigit-tasks.md` · `docs/plans/20261128-1102-eks-impact-observation-plan.md` (approved with refinements, §11) |
| **Placement** | approved by the Principal (plan §11 Q-3). `doc-placement` exit 2 (unruled) recorded |
| **Nature** | **Observational and descriptive.** No control arm, n = 10, tasks differ. **No causal claim.** The controlled experiment is EKS-87 (not authorised) |
| **Who writes what** | **E-columns:** the EKS session, every value with its source, or "not available". **P-columns:** the Principal only. **Never inferred**; an empty P-cell stays empty |

## 1. Cohort rule
- A task **enters** when a decision-record row authorises its development and test.
- It **stays open** until a row records its final acceptance ("ACCEPTED for development and test"), cancellation, or explicit termination.
- Tasks are taken **in order of entry**. None is excluded for being difficult, delayed or unsuccessful.
- Where one row authorises several slices, each slice is a task. Where no separate authorising row exists, this is stated.

## 2. Columns

**Evidence (E):**

| # | Column |
|---|---|
| E-1 | Story, context, entry row, exit row, commit range |
| E-2 | Risk tier recorded in the plan |
| E-3 | Briefing id and outcome |
| E-4 | Refused for lack of a package (yes/no) |
| E-5 | Plan cites briefing items or their sources |
| E-6 | Plan revisions before approval |
| E-7 | Review verdict; findings by severity |
| E-8 | Architecture misunderstandings, each with: (a) the exact finding; (b) the decision, requirement or boundary contradicted; (c) the evidence reference; (d) confirmed or disputed |
| E-9 | Review-fix commits; late discoveries |
| E-10 | Operational need, each with: what was needed; at which stage; which source or capability was missing; its consequence (delay / intervention / rework / misunderstanding / none); its kind (EKS / PublicDigit knowledge / implementation). **Not a feature request** |
| E-11 | Calendar time from entry to exit (wall clock; descriptive only) |
| E-12 | Communication (each yes / no / not available, with its source):<br>(a) relevant EKS knowledge received;<br>(b) knowledge needed but unavailable;<br>(c) a query mechanism existed for the need;<br>(d) the agent queried or attempted retrieval through an EKS command;<br>(e) the answer was traceable to sources;<br>(f) the agent searched the records by hand (only if the plan or review states it);<br>(g) unresolved communication caused interruption, rework or escalation |

**Principal (P), the Principal only:**

| # | Column |
|---|---|
| P-1 | Preparation effort (minutes, rough) |
| P-2 | Interventions: redirect / correct / restart |
| P-3 | Verification effort (minutes, rough) |
| P-4 | The briefing or EKS records told the agent something you would otherwise have had to explain? (yes / no / n.a.) |
| P-5 | Note |
| P-6 | Did the agent come back to you with a question EKS could have answered? (yes / no; note) |

## 3. Cohort (prospective; entries after 2026-11-28, D-444)

| # | E-1 | E-2 | E-3 | E-4 | E-5 | E-6 | E-7 | E-8 | E-9 | E-10 | E-11 | E-12 | P-1 | P-2 | P-3 | P-4 | P-5 | P-6 |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | | | | | | | | | | | | | | | | | | |
| 2 | | | | | | | | | | | | | | | | | | |
| 3 | | | | | | | | | | | | | | | | | | |
| 4 | | | | | | | | | | | | | | | | | | |
| 5 | | | | | | | | | | | | | | | | | | |
| 6 | | | | | | | | | | | | | | | | | | |
| 7 | | | | | | | | | | | | | | | | | | |
| 8 | | | | | | | | | | | | | | | | | | |
| 9 | | | | | | | | | | | | | | | | | | |
| 10 | | | | | | | | | | | | | | | | | | |

## 4. Transition rows (after the activation `a589db3f8`, before this approval; evidence only; outside the ten and the baseline)

Recorded 2026-11-28 from a read-only evidence extraction (a fresh subagent). The EKS session spot-checked D-426, S6c1-4, the GB-1 row-commit times and the GB-4 plan line. Times are +01:00; R = the product decision record.

| Task | E-1 | E-2 | E-3 | E-4 | E-5 | E-6 | E-7 | E-8 | E-9 | E-10 | E-11 |
|---|---|---|---|---|---|---|---|---|---|---|---|
| S-4 | PBDIGIT-401 / FWJ S-4; Membership; entry D-439; exit D-441; `22ca4b522`, `92a808a15`, fixes `db4c0d0c1` | R2 (S-4 plan §7) | `0aa6f90f…` ok (plan l.6; `briefing.jsonl` 2026-11-27T21:54:22Z) | no | **yes:** 5 critical items relied on and read at source (D-75, D-162, D-177, D-210, D-331); K-1, 6 gaps and risk R-3 (pilot non-authoritative) noted | 0 (candidate `f97f8ede5` → D-439 `bbd7b1b02`) | ACCEPT WITH CHANGES (`…/2026-11-27-pbdigit401-s4-independent-implementation-review.md`): major 5, minor 5, nit 4, observation 2 | (1) S4-1 "Governance's reason never reaches S-4's caller, so D-405 is only half met"; D-405; **confirmed** (D-440 (3), D-441 (2)). (2) S4-2 "T-4 merges D-388's 'already recorded' and 'held' outcomes"; D-388 vs T-4; **confirmed** (D-440 (1)) | 1 (`db4c0d0c1`). Late: D-440 (1)(2) refine T-4, T-3 | (1) Need: an authoritative Membership package; stage: plan; missing: authoritative package; consequence: none recorded; kind: EKS. (2) The gate plan assumed "the attestation's recorded day": "No such field exists"; corrected at planning; kind: PublicDigit knowledge | `bbd7b1b02` 11-27 22:56:34 → `81cd5c47b` 11-28 07:14:54 = 8h18m (overnight) |
| GB-4 | PBDIGIT-425 / FWJ-GB4; Governance; entry D-443; exit D-444; `c90651dfe`, fix `7dfaf29f1` | R2 (GB-4 plan l.140) | `7b0bfc6f…` refused | **yes (`MISSING_PACKAGE`)** | 0 items. Plan l.10: "no architectural answer is invented: every rule below cites a [numbered decision]" | 1 (Rev 1 `db7828ac2` → Rev 2 `0e21b5cf2`); reason: the Principal's Q-G answers and the §8a knowledge-boundary clarification | ACCEPT WITH CHANGES (`…/2026-11-28-pbdigit425-gb4-independent-implementation-review.md`): major 1 (latent fail-open), minor 3, minor/observation 1, observation 2, nit 4 | GB4-5 "That answer is outside the closed outcome set (D-405)"; D-405; **unconfirmed** (accepted as a disclosed limit, D-444 (3)) | 1 (`7dfaf29f1`); new PBDIGIT-426 | Need: Governance knowledge for planning; stage: plan; missing: a Governance package; consequence: none visible (the plan cited decisions by hand); kind: EKS | `e136866ca` 08:53:23 → `09ee25433` 10:25:20 = 1h32m |

**E-12 (communication), transition rows:**

| Task | (a) received | (b) needed, unavailable | (c) mechanism existed | (d) queried EKS | (e) traceable | (f) searched by hand | (g) impact |
|---|---|---|---|---|---|---|---|
| S-4 | yes (briefing) | yes: an authoritative package (pilot only) | yes (briefing CLI) | yes (`0aa6f90f…`; also `a367257c…` for the gate plan) | yes (provenance per item; read at source) | not available | none recorded |
| GB-4 | no | yes: Governance knowledge | **no:** no package for Governance | yes (`7b0bfc6f…`, refused) | n/a | **yes, as the plan states:** "every rule below cites a [numbered decision]" (l.10) | none visible in the record (P-columns may differ) |


## 4a. Method change points

> A change point records a change in the **environment EKS operates in**. It is **a method change, not a causal claim**: no difference before and after is attributed to it without separate evidence.

### MC-1: the product context map gains four contexts (PBDIGIT-434; 2026-11-30)
- **Change:** `docs/knowledge/schema/bounded-contexts.yaml` gains `identity`, `organisation`, `platform` and `reference-geography`.
  - **Effective commit:** `563a79dd37c5e79f5ca96e31aab8ef2758883ff2` (2026-11-30). The completeness test is RED `3ce4f248b`.
  - **Not changed:** `app/Contexts/Election` stays unmapped (PENDING, ARB §3.7). The Membership pilot is still the only package.
- **Reason:** the map lacked four ratified contexts (EKS-102 proposal rev 3.1 §2). The map is the product's (PKS); EKS only reads it.
- **What changes for the E-columns:** for a task whose paths lie under one of the four contexts:
  - **before MC-1:** `UNRESOLVED_PATH`, refused for the path (E-4 "no");
  - **after MC-1:** the context resolves, then `MISSING_PACKAGE` (E-4 "yes").

  E-3/E-5 stay "refused / 0 items" in both cases. *(The sentence "Tasks under already-mapped contexts are unaffected" stood here. It was too broad and is withdrawn by the correction below, review F-1.)*
- **Correction (review F-1, 2026-11-30; authorised records correction).** The description above holds only for a task whose paths lie under **exactly one** of the four contexts and no other context. The briefing resolves every path first, and refuses with `CONFLICTING_SCOPE` when they resolve to more than one context (`scripts/knowledgeos/governance/engineering_path/domain/briefing.py`, `resolve_scope`).
  - **Evidence:** the reviewer ran the real CLI with the old schema (at `3ce4f248b`) and the new one (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit434-independent-implementation-review.md`, finding 1).

  | Briefing input | Before MC-1 | After MC-1 | E-4 |
  |---|---|---|---|
  | path(s) under exactly one of the four contexts, **and no path outside every mapped context** (qualified 2026-11-30, records-correction review finding 1) | `UNRESOLVED_PATH` | `MISSING_PACKAGE` | "no" → "yes" |
  | a path under one of the four **plus** a path under no mapped context (e.g. `app/Http/…`, `app/Contexts/Election/…`, `app/Domain/Foo/…`) | `UNRESOLVED_PATH` | `UNRESOLVED_PATH` (the message names the other path) | "no" → "no" |
  | a path under an already-mapped context (e.g. Membership) **plus** a path under one of the four | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` | "no" → "no" (the refusal reason changes) |
  | paths under two of the four (e.g. Identity + Platform) | `UNRESOLVED_PATH` | `CONFLICTING_SCOPE` | "no" → "no" (the refusal reason changes) |
  | `--context organisation` (or another of the four keys) | `UNKNOWN_CONTEXT` | `MISSING_PACKAGE` | "no" → "yes" |
  | paths only under already-mapped contexts | unchanged | unchanged | unchanged |

  - **Also:** every refusal that lists the whole catalogue now names four more candidates and their scopes.
  - These are **behaviour changes of the routing environment**. They are recorded so that rows on either side of MC-1 are read correctly. No observed difference in EKS-100 is attributed to them.
  - **Verified on 2026-11-30, observation sent to a scratch file, not to `briefing.jsonl`:** `app/Contexts/Organisation/X.php` → `MISSING_PACKAGE` (context `organisation`); Membership → briefing; `app/Contexts/Election/X.php` → `UNRESOLVED_PATH`.
- **Rows before MC-1:** every row recorded so far, namely the ten baseline rows (§5) and the transition rows S-4 and GB-4 (§4). The cohort (§3) has **0 of 10** entries at MC-1.
- **Rows after MC-1:** every cohort row (§3) entered from now on. Its E-3 … E-5 values are read against the map at the task's own briefing commit.
- **PBDIGIT-434 itself:** it enters the cohort only under §1, i.e. if a decision-record row authorising it is recorded. At MC-1 its authorisation is recorded in its plan and story, not in a decision-record row, so it is **not** an entry unless such a row is added.

## 5. Historical descriptive baseline (the last ten qualifying commissions before `a589db3f8`)

> **Historical descriptive baseline. Data availability and task comparability are limited. No causal inference is intended.** E-3 … E-5 did not exist before activation. P-columns are not reconstructed.

**Derivation:**
- Rows D-385 … D-444 scanned. At `a589db3f8` the highest row is D-437.
- Development and test authorisations before the boundary: D-393 (S-1), D-400, D-409, the P3a and P2 GOs (**no rows**), D-425, D-429 (S-6a, S-6d), D-431, D-433, D-436 (1).
- The ten newest **by entry** are listed below.
- **S-1 (the 11th) is excluded.** Docs-only authorisations are excluded. S-6c-2b was never authorised.
- **P3b-1 is included:** entered and then terminated by deferral (D-426), with no code. It is not silently excluded.
- Times are +01:00, row-commit times (not decision moments). They are confounded by sequential work in one session.
- **E-8 classifications are the extractor's.** Items marked "borderline" are for the Principal to confirm or overrule.

| # | Task | E-1 | E-2 | E-6 | E-7 | E-8 | E-9 | E-10 | E-11 |
|---|---|---|---|---|---|---|---|---|---|
| 1 | S-6c-2a | PBDIGIT-419; Platform (test only); D-436 (1) → D-437; `af87e477c` | not recorded for 2a (S-6 plan §16.7 gives R2 for the command paths) | 1 (§16 Rev 3 `2cd0a3c6e` → §16.11 `b15dc2f0f`, after six gate questions) | **no independent review** (the Principal's choice, test code only; D-437 (1)) | n/a | 0; no late discovery | none visible | 13m (`8d1a90fbf` → `51e5ee192`) |
| 2 | S-6c-1 | PBDIGIT-419; Platform; D-433 → D-434; slice `64dcb8e03`, fixes `b304d778d` | R2 (S-6 plan §14.3) | 0 | ACCEPT WITH CHANGES: major 2, minor 7, nit 3, observation 1 | (1) S6c1-4 "The development file stores the address … D-433 Q-5 says 'The .test address is used only to deliver the code and is never stored'"; D-433 Q-5; **confirmed** (fixed, D-434 (1)). (2) S6c1-5 "one FoundingRecords port (D-433 Q-4 names it) became six ports"; D-433 Q-4; **confirmed as a deviation, accepted as the design** (D-434 (2)) | 1 (+ a pre-review self-fix `c984e6774`). Late: three design differences accepted in D-434 (2) | none visible | 1h23m |
| 3 | GB-1 | PBDIGIT-420; Governance; D-431 → D-432; `333d6ac15`, `26c0f717a` | R2 (GB-1 plan §4) | 0 | ACCEPT WITH CHANGES: major 2, minor 5, nit 3 | *borderline:* GB1-5 "The 'real signed manifest' claim is false. D-288 keeps the manifest unsigned" (a test/guide claim); D-288; confirmed (fixed, D-432 (1)) | 1; none | Database-backed Architecture run verified only after the merge; verify stage; delay; kind: implementation | 1h14m |
| 4 | S-6a | PBDIGIT-419; Identity; D-429 (2) → D-430; `2417ce763`, `8bda23ab8` | R2 (S-6 plan §4) | 0 | ACCEPT WITH CHANGES: major 2, minor 6, nit 4 | *borderline (guard strength):* S6a-1 "The production lock (DD-5 (1)) is enforced only inside `IssueBootstrapClaim`"; D-244 (4), D-428 (4), DD-5; "latent, not exploitable now"; fixed | 1. Late: S6a-6 precondition moved to S-6c (D-430 (2)) | Database-backed Architecture not runnable in the worktree (S6a-7); delay; implementation | 47m |
| 5 | S-6d | PBDIGIT-419; Identity (HTTP/Vue); D-429 (2) → D-435; `91463fe1c`, `36d06d484` | R2 (S-6 plan §15.6) | 0 (detail §15 written after authorisation) | ACCEPT WITH CHANGES: minor 8, nit 4, observation 5 | S6d-6 "The implementation departs from §15.4 without updating the plan"; plan §15.4; **confirmed as a deviation, accepted as the design** (D-435 (2)) | 1. Late: §15.3 neutral refusal message replaces §8 wording (D-435 (2)) | German wording needs a native speaker (S6d-11); review stage; deferred; kind: PublicDigit knowledge | 4h30m from the entry row; 35m from the work's start (`f4abb8171`) |
| 6 | PL-13 P3b-1 | PBDIGIT-416/418; Governance; D-425 (1) → **D-426: deferred, terminated, no code** | not recorded | shared PL-13 plan (see #8) | none (no code) | n/a | Late: D-426 defers it ("no consumer in the minimum target") | none visible | 19m to termination |
| 7 | PL-13 P2 | PBDIGIT-416; Organisation; entry **not a separate row** (D-424 cites "Principal DDD Architect's GO"); exit D-424; `6ac6b07a7`, fix `f9fbe620f` | not recorded for the slice | shared plan: 4 revisions before D-421 (review F-1 … F-12, including a blocker; a conflict with D-356/D-336 (3); N-1 … N-8; R2-1 … R2-10) | ACCEPT WITH CHANGES: major 1, minor 5, nit 4 (follow-up not re-reviewed) | (1) P2-8 "The existence wording is stronger than D-378"; D-378; confirmed (fixed). (2) *borderline:* P2-1 "TRUNCATE is not refused"; plan I-3/F-7 append-only; fixed | 1. Late: two adapters instead of one routed store (plan §13) | Migration not in the approval manifest (PBDIGIT-414); Architecture only at merge; delay; implementation | proxy 1h53m (no entry row) |
| 8 | PL-13 P3a | PBDIGIT-416; Governance; entry **not a separate row** ("I accept P3a…"); exit D-422; `5cf82b87e`, `62cf6214e` | not recorded (predates the tier instruction `4872c441d`) | shared plan: 4 revisions (see #7) | ACCEPT WITH CHANGES: minor 4, nit 3 | none found | 1; none | Worktree Architecture errors on 72 DB tests; authoritative run at merge; delay; implementation | proxy 49m |
| 9 | S-2a-2 | story not available; Governance; D-409 → D-410; `7fb201ccb` | not recorded | 5 (rev 1 → 6: review F-1 … F-16; architecture challenge; PD-1 … PD-6 = D-403 … D-408; R4; V5) | ACCEPTABLE WITH NON-BLOCKING FINDINGS: minor 4, observation 6 | *borderline (docblock):* IR-1 "removed the previously published editor reason list … Discovery §5.3 says 'the editor set is not changed'"; confirmed (remediated) | 0 separate (fixed before commit); none | IR-3 "The GO cannot be traced to the repository"; implementation stage; rework; kind: PublicDigit knowledge | 17m from the row (written in the implementation commit); 1h57m from plan rev 6 |
| 10 | S-2a-1 | story not available ("no PBDIGIT story applies"); Governance; D-400 → D-402; `8d51e362d`, fix `695fdb656` | not recorded | 2 (rev 2 decision brief; rev 3 U-1 … U-4 = D-396 … D-399) | ACCEPTABLE WITH NON-BLOCKING FINDINGS: minor 3, observation 4 | *borderline (spec ambiguity):* F-1 "Looser than the plan: Unicode whitespace … accepted"; resolved by a **new** decision D-401; unconfirmed | 1. Late: D-401 (character set); PBDIGIT-413 split out | Database-backed Architecture deferred to post-merge; delay; implementation | 1h14m |

**Descriptive notes (no causal inference):**
- 8 of 10 baseline tasks had an independent review. Every reviewed task was accepted, with changes or non-blocking findings. 7 had exactly one review-fix commit.
- E-8 items that are not borderline: 4 confirmed contradictions of a named decision or plan (S6c1-4, S6c1-5, S6d-6, P2-8), all caught by the independent review, none at planning.
- The recurring E-10 need is **implementation-environment verification** (database-backed Architecture runs only at merge: 5 tasks). Its kind is implementation, not EKS.
- E-2 is missing for tasks before the tier instruction (`4872c441d`, 2026-11-27 15:42): a data gap, not a finding.


## 6. Report
*After task 10.*

> **Report diagnostic (amendment 2026-11-28):** each E-10 or E-12 need is classified as a **knowledge** problem (EKS lacks it), a **delivery** problem (EKS has it but does not deliver it) or a **communication** problem (the agent cannot query, clarify or report it), with its evidence.
