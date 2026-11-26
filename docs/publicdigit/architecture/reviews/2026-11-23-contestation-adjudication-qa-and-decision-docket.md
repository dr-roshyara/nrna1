# Contestation and Adjudication: ARB package QA and Principal decision docket (Session C)

| | |
|---|---|
| **Date** | 2026-11-23 |
| **Commission** | "Session C — Principal DDD Architect: Decision-Gate Review and ARB Package Quality Assurance" |
| **Status** | **Evidence review and decision preparation. Not a design, not a contract, not an implementation authorisation.** Partly a **self-review**: it checks Session C's own readiness review and ARB package. |
| **Reviewed** | `2026-11-23-contestation-adjudication-readiness-review.md` (revision 2); `2026-11-23-contestation-adjudication-arb-evidence-package.md` (read in full); `2026-11-22-stakeholder-gap-validation-and-journey-analysis.md` |
| **Update (2026-11-26, Principal decision G-26a)** | **G-26a = hybrid vocabulary ACCEPTED [PA], 2026-11-26** (validation report §4.9; PBDIGIT-400 B11). Updated §8, §9, §12 only. |
| **Update (2026-11-23, "Record Principal Decisions G-33 and G-34")** | **G-33 = Option B and G-34 = Option A ACCEPTED [PA], 2026-11-23** (validation report §4.8; PBDIGIT-400 B9, B10; not yet numbered). Updated §7 status, §8, §9, §12 only; §7 briefs kept as the text decided on. |
| **Labels** | [V] verified in code or record (path:line) · [R] reported by another record · [I] inferred · [P] proposed · **NOT VERIFIED** · statuses: ACCEPTED · OPEN · PROPOSED · PREPARED · BLOCKED · NOT AUTHORISED · IMPLEMENTED AND VERIFIED |

---

## 1. Repository and concurrent-session safety

- Branch `election-flow-updated`; HEAD `25fa09330` (unchanged since the last Session C report); nothing staged; 32 status entries.
- **New since the last report (other sessions; not touched):** `docs/publicdigit/architecture/reviews/2026-11-23-pbdigit399-independent-review.md` (untracked); earlier noted `docs/publicdigit/backlog/PBDIGIT-409-…` (untracked) and `…/2026-11-20-governance-s3-1c-f01-independent-re-review.md` (modified). **Effect on this review: none** (they concern Governance PBDIGIT-399).
- Session C's files in the tree: the readiness review and ARB package (untracked), the validation report, PBDIGIT-400 and today's session log (modified, all uncommitted).
- **Untouched:** the decision register, D-350, PBDIGIT-400 (no edit in this assignment), Session A's files.

## 2. ARB package quality review

| § | Claim checked | Result |
|---|---|---|
| 2 (U-1) | baseline U-1 :228, E-2 :295; `organisation_id` (migration :21); `BelongsToTenant` | **verified** |
| 2 | both contexts in `Migrations/Tenant/`; Governance in `OrganisationMigrations` | **verified** (`app/Contexts/Governance/Infrastructure/Database/{Migrations,OrganisationMigrations}`); meaning of "Tenant" for the connection: **NOT VERIFIED** |
| 3 (U-6) | `TargetType.php:10-18` closed set; `ContestedOutcomeRef` election-scoped; Adjudication's own copies | **verified** |
| 4 (G-26) | rule catalogue §2 shared parts; only type 5 accepted (D-338, PBDIGIT-395 :9) | **verified**; proposals labelled as such |
| 5 (G-27) | D-185; `PlatformStatus`; PBDIGIT-345 / PL-08 | D-185 and `PlatformStatus` verified; PBDIGIT-345 [R] |
| 6 (query) | Q8 "refused beyond `governanceClosedThrough` as other S3-1d queries [V]" | **corrected**: the boundary exists [V]; the refusal is a plan statement [R: GQ-2, D-347]. Fixed in the package and the readiness review |
| 7 (T-10) | baseline :91-92 ("Adjudication never writes them"); `Legitimacy`, `Determination` | **verified** |
| 8 (visibility) | audit row | **supplemented**: an accepted ARB ruling (Evidence Preservation Window, attached to the **election instance**) already governs retention [R: `docs/implementation/EPIC-003_Tactical_DDD_Entry_Assessment.md:179`]; the non-election window is an open ARB question |
| 9 (matrix) | "retention of outbox rows (NFV)" | **updated** with §4 evidence |
| 10.1 (T-3 proposal) | proposed as a new backlog item | **withdrawn as a new item: duplicates PBDIGIT-181 / PBDIGIT-196** (§3) |
| all | Principal decisions vs ARB questions separated; dependencies not presented as authorisations; no responsibility moved | **holds**, with the boundary ambiguities in §5 |

## 3. T-3: persistence and timestamp clarification

**Classification preserved: documented, deferred work; no production entry point raises a challenge** [V: readiness review §12, re-checked]. **Not an active data-loss defect.**

**Overlap found [V]:**
- The same gap was found on 2026-10-09 as "T-2" ("raise-time data not persisted … documented deferral without an owner"; `docs/publicdigit/reviews/2026-10-09-adjudication-remediation-gate.md:47-54`).
- It is owned by **PBDIGIT-181** (⛔ BLOCKED, contradictory record: R-75 vs ADR-UL / ADR-PL) and consumed by **PBDIGIT-196** (🔴 OPEN, no filing entry point; PO contract first) [V: `docs/publicdigit/backlog/README.md:342, :357, :372`].
- **The readiness review's identifier "T-3" is unrelated to that gate's "T-3"** (Election rejections retried as transient).

**`created_at`, answered:**

| # | Question | Answer |
|---|---|---|
| 1 | Written automatically on insert? | **yes [I from framework default]**: `ChallengeModel` does not disable Eloquent timestamps [V: no `$timestamps` override]; Eloquent sets `created_at` on insert via `updateOrCreate` (`EloquentChallengeRepository::save`) |
| 2 | Survives reload? | **in the row, yes; in the domain, no**: the mapper does not read it into the aggregate [V `ChallengeMapper.php:37-48`] |
| 3 | Available for every lifecycle? | for every challenge **saved through this repository**; unchanged by later saves (only `updated_at` changes) [I framework] |
| 4 | Is it the member's submission time? | **no, not authoritatively.** It is the **row insertion time** by the framework clock (`now()`), while `raise()` takes the domain time from the injected `ClockInterface` [V `CoordinatesContestation.php:69-83`]. They coincide only approximately on today's single path; they **diverge** for imported, replayed or migrated challenges, under a fixed test clock, or if raise and save are ever separated |
| 5 | Is a separate authoritative fact needed? | **yes**: G-30 turns on the order "competence adopted **after** the challenge was submitted". That order is a constitutional fact and needs a domain-owned submission time, not an infrastructure timestamp |

**Business consequence (example):**
- A member challenges a suspension on 3 March.
- On 3 March the district executive also adopts a rule allowing it to review its own suspensions.
- Whether that rule is "after the challenge" decides who may hear it (G-30; G-34, decided A: every category).
- An insertion timestamp cannot carry that weight as evidence.

**Minimum evidence:**
- (a) the reload test already described (readiness §12);
- (b) a test showing the domain submission time and `created_at` can differ (fixed domain clock vs framework clock).

**Neither is written** (no tests in this assignment).

## 4. Event, outbox and audit lifecycle (QA)

The readiness review §13 table stands. QA added:
- **`ChallengeRouted` outbox:** table `outbox_events` (`OutboxEvent`, `app/Contexts/Shared/Infrastructure/Outbox/OutboxEvent.php`).
- **Delivery states:**
  - status `pending`;
  - then `completed` (`markProcessed`), or `failed` (`markFailed`);
  - or rescheduled to `pending` [V `OutboxEvent.php:47-72`].
- **Retry:** every 5 minutes, at most 5 attempts [V `OutboxEventProcessor.php:12-13`]. The relay runs every minute: `outbox:process` [V `routes/console.php:55`].
- **Organisation outbox:** a separate relay for organisation connections (`ConnectionOutboxProcessor`) with a lease and "the original row is always kept" [V :15-31]. **Which relay serves the `challenges` outbox row depends on the connection the model uses: NOT VERIFIED.**
- **Cleanup / retention:** no code deleting or pruning `outbox_events` found [V: search]. Rows persist **by default, not by policy**. **Retention as audit: NOT VERIFIED; the outbox is not an audit log.**
- **Consumer:** Adjudication's inbox handler, deduplicated on (`event_id`, consumer context) [R: handler docblock].
- **`ChallengeRaised`:** created and collected, then discarded.
- **`Lapsed`:** no event; the "decision-window timeout log" it refers to is not implemented [V].

## 5. Cross-context boundary review

| Responsibility | Holds in the proposals? | Finding |
|---|---|---|
| Governance owns review rules, reviewer authority, competence; answers in published language | yes (ARB §4, §6) | — |
| Contestation records and manages challenges, consumes Governance answers, never interprets rules | yes (ARB §1, §6 "records the answer; never derives one") | **ambiguity:** `routedTo` is an **untyped string** today [V `Challenge.php:94`]; a non-election reviewer must be a **typed reference** to a Governance answer (ARB) |
| Adjudication issues determinations; never appoints or validates reviewers | yes in code (no validation) [V] | **ambiguity:** `IssuedByAuthority` and `Jurisdiction` are opaque strings supplied by `IssueDeterminationCommand`, which has only test callers [R EPIC-003 :100]; **who supplies them for organisational challenges** is undecided (ARB, with Q3) |
| Platform owns onboarding and registry; never gains review competence | yes, except one option | **risk flagged:** G-27 option 3 (the founding application carries the declaration) would let Platform hold rule content, even briefly |
| Audit retains history under its own responsibility; not replaced by an outbox | yes (no outbox-as-audit claim remains) | **ambiguity:** D-214's 13 canonical contexts do **not** include an Audit context [V baseline :83-95]. **Who owns challenge history** (Contestation itself, or a platform capability) is an **ARB question**, not assumed |
| Inward dependencies; typed identifiers; published language; no cross-context DB writes; no shared entities | yes in the existing code: Adjudication consumes primitives only [V handler docblock]; each context has its own `ElectionId` / `TargetType` [V] | **enforcement gap:** `deptrac.yaml` analyses only Contestation, Adjudication, Election and Shared [V :44-47]; a future Contestation ↔ Governance boundary is **not covered by that file**. Other architecture tests may exist: **NOT VERIFIED** |

**No violation found. Five ambiguities recorded:**
1. typed reviewer reference;
2. the source of `IssuedByAuthority` / `Jurisdiction`;
3. G-27 option 3;
4. audit ownership;
5. Deptrac coverage.

## 6. Temporal-facts table

| Fact | Business meaning | Policy using it | Authoritative owner | Evidence / status |
|---|---|---|---|---|
| Original decision date | when the challenged decision was taken | PG-2 | the **deciding context**: Governance (resolution), Membership (member acts), Deliberation (moderation acts) | Governance `Resolution` decision date [V `Resolution.php:32`]; Deliberation not built; **not held by Contestation**. How it reaches Contestation (in the target reference, or by query) is an ADR-UL question |
| Challenge submission time | when the member submitted the challenge | G-30, G-32 | **Contestation** | passed into `raise()`, not persisted (§3; PBDIGIT-181); `created_at` is not it |
| Rule effective date | from when a provision applies | PG-2 | **Governance** | proposal `RuleValidity` [V proposal §2]; not implemented |
| Rule adoption date | when the competent body adopted the provision | G-30 | **Governance** | via proposal `RuleSource` (adopting resolution) [V proposal §2]; not implemented |
| Reviewer competence adoption date | when the provision making a body competent to review was adopted | G-30, G-34 | **Governance** | review competence not representable (G-01, G-26b) |
| Reviewer availability date | when a competent (and, where required, independent) reviewer actually exists | G-32 | **Governance** | tenures and positions exist (S3-1a…c) [R DEVELOPMENT-STATUS]; no review-competence answer |

- **Supplied by Governance:** rule effective date, rule adoption date, competence adoption date, availability date; also the original decision date for Governance decisions.
- **Owned by Contestation:** submission time, and the moment it **learned** of availability and resumed the challenge (a Contestation fact, distinct from Governance's availability date).
- No field names or schema are proposed.

## 7. Decision briefs — **both DECIDED 2026-11-23: G-33 = B, G-34 = A** (briefs kept as the text decided on)

> **Note (at QA time):** the instruction "I accept the recommendations written previously" (2026-11-23) is generic. The commission states that G-33 and G-34 remain OPEN unless the Principal supplies an explicit decision. **Neither was treated as decided.**
>
> **Update:** the Principal then decided both explicitly on 2026-11-23: **G-33 = Option B** (the independence waiting requirement applies to reviewers who become available after a challenge exists; an onboarding body may hear a challenge without a separate independence definition; PG-4 unchanged) and **G-34 = Option A** (no retrospective self-review in any category). In the examples below: the state arbitration panel **hears** the exclusion challenge; the 10 April rule **cannot** make the district executive the reviewer; the 20 April panel may hear it, subject to G-31 (it is a later reviewer).

### 7.1 G-33: is independence required of review bodies named at onboarding?

- **Exact question:** Does G-31 (challenge waits where the rules are silent about independence) also apply to the review bodies an organisation records at onboarding (PG-1), or only to reviewers who become available later (G-30, G-32)?
- **Accepted policy:**
  - PG-1;
  - PG-4 (no self-review without express authority);
  - G-30 B ("genuinely independent" later reviewer);
  - G-31 C (silent rules → waits; designation, separate membership or a different structure are not proof of independence);
  - G-32 A.
- **Relation to G-31:** G-33 decides **how far G-31 reaches**. Option A is G-31 read generally; Option B confines G-31's waiting rule to later reviewers.

**Example:** a party's statutes name a *state arbitration panel* at onboarding. The statutes say who elects it but nothing about independence. A member challenges an exclusion.

| | **A: also at onboarding** | **B: only later reviewers** |
|---|---|---|
| In the example | the challenge **waits** until the statutes define independence | the panel **hears** it; PG-4 still stops the executive that excluded the member from reviewing itself |
| Second example: an association names a "board of appeal" made up of three board members | waits | the board of appeal may hear appeals against decisions of **other** bodies; that it may be close to the board is not tested |
| Effect on existing / new organisations | all must write an independence provision for each named body | no new requirement at onboarding |
| Challenges already waiting | need both a reviewer and a definition | need only a competent onboarding body |
| Risk | many challenges wait in organisations whose statutes are silent | **two standards**; an organisation could prefer onboarding designation to avoid defining independence |

- **Recommendation [P] (not a decision): B**, if G-31 was intended for reviewers chosen after a dispute exists; **A** if it was intended as a general standard. Neither option treats an onboarding designation as proof of independence.
- **Decision required:** "G-33 = A" or "G-33 = B".

### 7.2 G-34: does G-30's ban on retrospective self-review apply to every waiting challenge?

- **Exact question:** Under G-32, may the **challenged body itself** gain authority, by a rule change after a challenge was submitted, to review that challenge, in categories other than rule challenges?
- **Kept apart:** (1) later availability of a reviewer, which is allowed (G-32); (2) **later adoption of authority by the challenged body**, which is the question; (3) later adoption by another authorised body, which is allowed (G-32), subject to G-31; (4) substantive rules from the original decision date (PG-2), which are unchanged.

**Example:** a district executive suspends a member on 1 March. The member challenges on 3 March; no reviewer exists, so the challenge waits. On 10 April the district executive adopts a rule: "the district executive reviews its own suspensions". On 20 April the national congress creates an arbitration panel.

| | **A: extend the safeguard to every category** | **B: keep it to rule challenges** |
|---|---|---|
| The 10 April rule | **cannot** make the district executive the reviewer of the 3 March challenge | not settled by G-30; the suspension category needs its own analysis; design for it stays blocked |
| The 20 April panel | may hear it (G-32), subject to G-31 / G-33 | same |
| Nature | **extends** an existing safeguard; for the other categories it is a **new constraint** on organisations | no new constraint |
| Risk | less organisational autonomy | a body can make itself judge in its own cause after the dispute exists |

- **Recommendation [P] (not a decision): A.** The risk does not depend on the category, and one rule is simpler for members.
- **Decision required:** "G-34 = A" or "G-34 = B".

## 8. Prioritised decision docket

**Smallest sequence that unblocks the next architecture stage (an ARB session on U-6, U-1, G-26b and the Governance query):**

| # | Item | Decider | Business question | Why it matters | Blocks | Can continue without it |
|---|---|---|---|---|---|---|
| ~~1~~ | **G-34** — **DECIDED A, 2026-11-23** | Principal | may a challenged body give itself review power later, in every category? | shapes the resume rule for all waiting challenges | — (resolved) | — |
| ~~2~~ | **G-33** — **DECIDED B, 2026-11-23** | Principal | do onboarding reviewers need an independence definition? | decides whether arrangements carry an independence provision | — (resolved) | — |
| **3** | **PBDIGIT-181 contradiction** (R-75 vs ADR-UL / ADR-PL) | **ARB** (already its own record; BLOCKED) | how raise facts reach Adjudication | prerequisite for any filing path (196) and for T-3 | raise-fact persistence; any raise path | non-election policy work |
| ~~4~~ | **G-26a** — **DECIDED hybrid, 2026-11-26** | Principal | which vocabulary for challengeable categories? | fixes what Governance stores and members see | G-26b; ADR-UL scope | ARB on U-1 |
| 5 | **U-6 / ADR-UL**, **U-1**, **G-26b**, Governance query (ARB Q4), audit ownership and non-election evidence window | **ARB** | target language; storage; representation; query; history | design foundation | tactical design | — |
| 6 | **PG-14**, "may an organisation declare no category challengeable?" | Principal | existing customers; minimum route | onboarding | G-27 (then ARB) | items 1–5 |
| 7 | **G-29**, **G-28** with **N-1 / N-2**, **G-24** | Principal | member-facing handling; notifications; missing historical rules | member experience, production | member-facing design and production | items 1–6 |
| 8 | **PG-15** | Principal | moderator recusal | S5-f only | S5-f design | all other items |

**Not for the Principal:** items in row 5 are ARB decisions within an ARB process the Principal convenes. The S3-1d go is **separate and unrelated** to this track.

## 9. Readiness and dependency matrix (with status labels)

| Item | Status | Blocked by | Note |
|---|---|---|---|
| Challenge policy PG-1…PG-4, PG-13, G-30, G-31, G-32, **G-33 (B), G-34 (A)** | **ACCEPTED** (not yet numbered) | — | PBDIGIT-400 B1–B10 |
| G-26a (hybrid) | **ACCEPTED** (not yet numbered) | — | PBDIGIT-400 B11 |
| PG-14, PG-15, G-24, G-28, G-29 | **OPEN** | Principal | — |
| ARB package | **PREPARED** | items 3–4 | not approved as a baseline |
| Readiness review, QA, briefs | **PREPARED** | — | this document |
| Waiting / resume lifecycle design | **BLOCKED** (policy settled; ARB open) | U-6, ARB Q4, PBDIGIT-181 (submission time) | — |
| Reviewer-competence answer (ARB Q4) | **BLOCKED** (policy settled; ARB open) | G-26b, ARB; S3-1d go (G-26a decided) | must carry adoption date, same-body indicator, onboarding-or-later, independence defined |
| Non-election targets (ADR-UL) | **BLOCKED** | ARB (G-26a decided) | category ≠ target type |
| Raise-fact persistence (PBDIGIT-181) | **BLOCKED** (its own contradictory record) | ARB ruling | — |
| Filing entry point (PBDIGIT-196) | **OPEN**, PO contract first | 181 | — |
| Election challenge path | **IMPLEMENTED AND VERIFIED** (raise → admit → route; Adjudication process) [R: guides; tests not run in this assignment] | — | must not change without authorisation |
| Any non-election Contestation / Adjudication implementation | **NOT AUTHORISED** | all of the above | — |
| S3-1d | **NOT AUTHORISED** (go pending) | Principal | independent of this track |
| Identity I-4 implementation; MEM-12; Geography production readiness | **NOT AUTHORISED** (each its own gate) | Principal | not delayed by this track |
| S5-f | **BLOCKED** | PG-15, P-5, X-4 (register FOR-06) | — |

**Unchanged:**
- D-214: 13 contexts. The six product areas are delivery groupings.
- D-266 is unchanged, and the non-election capability is **not** inserted into it.
- **"Not blocked by this review" ≠ authorised.**

## 10. Backlog proposal assessment (no files, no numbers)

| Proposal | Justified by evidence? | Overlap | Assessment |
|---|---|---|---|
| **T-3: persist challenge submission facts** | yes | **PBDIGIT-181** (owner, BLOCKED) and **PBDIGIT-196** (consumer) | **Do not create.** Recommend that, when the ARB rules on 181, its acceptance criteria include the items below |
| **Contestation / Adjudication ARB preparation package** | yes | none found [V: backlog and roadmap search for U-6, D-212, non-election challenge]; register FOR-06 covers only where a **moderation** challenge is recorded (X-4) | **Justified** as one item, once the Principal approves |

**Acceptance criteria and tests for PBDIGIT-181's raise facts (input, not a new story):**
1. a raised challenge, reloaded in a fresh unit of work, returns its raiser, contested reference, content and **domain submission time**;
2. the submission time is the domain clock's value, not `created_at` (test with a fixed domain clock);
3. election-challenge tests stay green;
4. no published-language change unless the ARB ruling on 181 requires one.

**Tests:** RED first (both fail today), then GREEN; Contestation and Adjudication suites; Deptrac.

**ARB preparation item, acceptance criteria:**
1. each subject (U-1, U-6, G-26b, G-27, ARB Q4, T-10, audit ownership and the non-election evidence window, PBDIGIT-181) has an ARB outcome or a reasoned deferral;
2. none contradicts an accepted Principal decision;
3. the readiness matrix is updated.

**Tests:** none (documentation).

## 11. Files changed in this assignment (Session C's own; uncommitted)

| File | Change | Why |
|---|---|---|
| `docs/publicdigit/architecture/reviews/2026-11-23-contestation-adjudication-qa-and-decision-docket.md` | new | this QA and docket |
| `docs/publicdigit/architecture/reviews/2026-11-23-contestation-adjudication-arb-evidence-package.md` | Q8 label corrected; audit row cites the Evidence Preservation Window ruling; matrix retention cell; §10.1 marked as a duplicate of PBDIGIT-181 | verified corrections |
| `docs/publicdigit/architecture/reviews/2026-11-23-contestation-adjudication-readiness-review.md` | §5C refusal label; §13 outbox retention evidence; T-3 row notes PBDIGIT-181 / 196 and the identifier collision | verified corrections |
| `.claude/sessions/2026-11-23.md` | appended note | session record |

## 12. Outstanding decisions and implementation gates

- **Principal:** ~~G-34, G-33~~ (decided 2026-11-23); ~~G-26a~~ (decided 2026-11-26); then PG-14 and the "no challengeable category" question; G-29, G-28 (N-1, N-2), G-24; PG-15.
- **ARB:** PBDIGIT-181; U-6 / ADR-UL; U-1; G-26b; ARB Q4; audit ownership and the non-election evidence window; T-10.
- **Implementation gates (all closed):** non-election Contestation and Adjudication; PBDIGIT-181 / 196; S3-1d; I-4; MEM-12; Geography production.
- **Evidence still missing:**
  - the two RED tests (§3);
  - which relay and connection carries the `challenges` outbox row;
  - the meaning of the `Tenant` migration family;
  - architecture-test coverage beyond `deptrac.yaml`;
  - stakeholder evidence on how statutes describe review bodies and independence.
