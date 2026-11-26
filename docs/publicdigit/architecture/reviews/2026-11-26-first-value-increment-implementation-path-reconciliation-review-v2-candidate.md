# First value increment: implementation path, challenge and validation (v2 candidate)

| | |
|---|---|
| **Status** | **CANDIDATE (v2) for the Principal's review.** Planning only: it decides nothing, authorises nothing, and changes no register, status, backlog or decision. It **supersedes** the v1 candidate (`2026-11-26-first-value-increment-implementation-path-reconciliation-candidate.md`, commit `b2dbb6f6e`), which stays as history |
| **Commission** | Principal, 2026-11-26: challenge and validate the v1 candidate; do not defend it |
| **Method** | Session A, plus three fresh read-only researchers (same model family) on (a) the newsletter design and CI, (b) admission, import and claims authority, (c) calendar and time. Session A checked each report's key claims against the files before use. **Not an independent review** |
| **Evidence labels** | ACCEPTED (decision) · VERIFIED (file:line) · IMPLEMENTED · TESTED · CI-WIRED · INFERENCE · PROPOSAL · GAP · UNRESOLVED · NOT VERIFIED |

## 1. Executive assessment

**v1's direction holds, but four of its conclusions were wrong or too strong.** Corrected here:

| v1 said | Evidence says | Effect |
|---|---|---|
| "the same mechanism (D-355) authorises an attested import" | **No accepted text lets a resolution attest a register.** D-355 *establishes* membership by decision; the import *records* history with attested provenance (D-342 … D-346). Two different domain acts. "Who attests? No act kind exists" (PBDIGIT-401) | attestation is a **Principal decision** (DM-2), not part of S3-1e by default |
| "Membership hands contact details to Organisation (like D-343)" | **No accepted contract exists.** D-343 covers placement information only, with no chosen mechanism. D-101: Organisation owns *its own record of each person*; I-1 issues the reference R **per local entry of the organisation** | proposed reversal: **Organisation-led onboarding** (§11), so no Membership → Organisation hand-over is needed (DM-5) |
| "delivery: no provider chosen; retries, idempotency to design" | **The delivery protocol is ACCEPTED** (M-TDD-01 rev 4 §7, correction D-5): one send per issue; snapshot frozen at one τ; per-recipient states; provider idempotency key (issue, recipient); only non-accepted records retried; outbox-driven recovery. **Provider-level de-duplication is an open [EXT] item** (D-210 (4)) | R1 implements the accepted protocol; **no exactly-once claim** (§15) |
| "PL-13 before S3-1e implementation" | S3-1d and AuthorityCheck take the `Day` **from the caller** (S3-1d plan :127; `FunctionalOfficeAuthorityCheck.php:51`). Only the **callers'** "today" needs PL-13 | Governance work can be built before PL-13; **integration** needs PL-13 (§17) |

**New findings:**
- **F-A, historical dates versus "registration":** imported members' historical start dates usually precede the organisation's registration in PublicDigit. D-336/D-356 refuse **days before registration** in `UnitsAsAt`, and "registration date" is **not defined anywhere** (no field in Platform's record). Unresolved, this can make imported history unreachable (DM-8).
- **F-B, two date formats:** Governance's `Day` has **no stated origin** and refuses negative values. Membership's `TimePoint` is days since 1970 (UTC arithmetic) and may be negative. The Governance → Membership part contract expects `YYYY-MM-DD` while Governance publishes `Day` ordinals. There is no accepted mapping (PL-13 must settle it).
- **F-C, CI:** the **Architecture suite** runs in the CI merge gate, which therefore includes the 4 known failures; the CI result was not verified. **No PostgreSQL context suite** (Membership, Governance, Identity, Platform) is wired to any CI workflow. New Organisation and Communication integration tests would not run in CI.
- **F-D, executors:** a stuck scheduled-resignation execution holds `closedThrough`, so a send at a later τ is **refused** (fail-closed, M4 §5.2). This is harmless while no declarations exist, a risk afterwards (MEM-06).

**The milestone is still the right target, but it is two checkpoints, not one:**
- **(1)** members established, plus a root audience **counted** (no send);
- **(2)** the first send.

Checkpoint 1 proves the hard part (authority, identity, membership, profile, audience) without any delivery risk.

## 2. Assessment of the v1 candidate

| v1 element | Verdict |
|---|---|
| target journey; Organisation owns the delivery address (D-354) | **confirmed** |
| members need no account to receive; officers do | **confirmed** (D-354, D-113; I-TDD-02 §10.1) |
| `manage-claims` gap | **confirmed and sharpened** (§8) |
| import first | **kept as a recommendation**, but its premise was too simple (§5) |
| attestation through S3-1e | **withdrawn** as a default (DM-2) |
| Membership → Organisation contact hand-over | **replaced** by an Organisation-led onboarding proposal (§11) |
| delivery "to design" | **corrected:** the protocol is accepted (§15) |
| PL-13 minimum scope | **refined:** the port and its rules exist (D-239); 5 gaps (§9) |
| S3-1d-4 as next increment | **confirmed** (§10) |
| 12 register changes, 9 backlog gaps | **corrected** (§20, §21) |
| "M-TDD-01 rev 4" citations | **confirmed:** rev 4 is `2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` (accepted with conditions, D-210). The `-docrev1.md` file is a different, proposed revision |

## 3. Evidence verification (material conclusions only)

| Conclusion | Label | Source |
|---|---|---|
| `manage-claims` is accepted in the Governance model | ACCEPTED | D-196, D-200 (3); thin slice `2026-11-10-governance-thin-slice-minimum-package.md:263` |
| `manage-claims` absent from Governance code; no producer of `AuthorityEvidence` | VERIFIED, GAP | grep `app/`; `FunctionalAct.php:25-34` (send-newsletter only); only tests build `AuthorityEvidence` |
| `admit-member`, `decide-application` are accepted act kinds | ACCEPTED | thin slice `:130`; D-355 |
| `PartType` lacks admission and attestation types | VERIFIED | `PartType.php:8-15` |
| attested provenance exists in the kernel; the application never uses it | VERIFIED | `Provenance.php:42`; `AdmitMemberHandler.php:62` always `Provenance::decision` |
| "import" is not a Membership act | VERIFIED | `MembershipAct.php:18-31` |
| `AuthorityCheckPort` unbound in production | VERIFIED | `AuthorityCheckPort.php:14`; no provider binding |
| group append is all-or-nothing, used only for pushed resolution parts | VERIFIED | `GroupAppendPort.php:10-18`; `Push/ApplyPushedPart.php` |
| Communication never reads Membership | ACCEPTED | M4:77; D-158 design §4; MI-9 (architecture test required) |
| audience: Organisation K-4 + Governance K-7 applied by Communication; one τ; frozen snapshot | ACCEPTED | M4:61, :64, :165, :168; D-213 (1); D-347 |
| delivery protocol | ACCEPTED | M4:177-190 (D-5); D-216 (2) |
| no approval step | ACCEPTED (by absence) | D-58; D-158 design; M4 §7 |
| provider de-duplication is open | ACCEPTED as open | D-210 (4) [EXT] |
| `OrganisationCalendar::localDateAt(TenantId, Instant): TimePoint`; Organisation owns the implementation; no time-zone setting in Membership; legacy `organisations.timezone` forbidden | ACCEPTED, VERIFIED | D-239; `OrganisationCalendar.php:24` |
| no per-organisation time zone and no registration date anywhere | VERIFIED, GAP | `ServedOrganisation.php`; migration `2026_11_13_170000`; `config/app.php:94` (UTC) |
| S3-1d-4 answers for a caller-given `Day` | VERIFIED | S3-1d plan :127 |
| CI runs the Architecture suite; no PostgreSQL suite | VERIFIED; CI-RESULT NOT VERIFIED | `.github/workflows/greenfield-merge-gate.yml`; `composer.json` merge-gate |

**Not verified:**
- whether GitHub Actions is enabled, and its last results;
- the full text of PBDIGIT-406 beyond its stories;
- legal answers (U-3).

## 4. Target milestone

**Confirmed, with two checkpoints:**
- **CP-1, established and counted:** a root-level organisation's register is onboarded; members are in the new ledger; their person records with contact details are in Organisation; the root audience at τ is computed and **its count** shown to the designated editor.
- **CP-2, sent:** the editor writes an issue and sends it under D-58; each recipient has a delivery record; evidence is kept.

**It is the smallest complete value increment.** A smaller one (members without a newsletter) proves no communication. A larger one adds R2, the application journey or S4 without need.

**Production is out of scope (§23).**

## 5. Import-first challenge

**Different domain acts** (INFERENCE from accepted decisions):

| Act | Owner | Basis |
|---|---|---|
| attesting that a register is the organisation's true member record as of a date | **Governance** (a competent body; **no act kind yet**, DM-2) | — |
| recording historical membership from it | **Membership** | attested provenance; D-342 … D-346 |
| admitting a new member | **Membership**, on Governance's decision | D-355; decision provenance |
| issuing a person reference | **Identity** | I-1, per local entry |
| recording the person's contact details | **Organisation** | D-101 |
| binding an account | **Identity** | I-2, I-3; members do not need it for this milestone |

**Comparison:**

| Criterion | Attested import | Application and admission |
|---|---|---|
| Real onboarding | existing parties and organisations have registers ([PA] 2026-11-21) | new members only |
| Decisions open | DM-2 (attestation act), DM-3 (duplicates, bad rows, partial success), DM-4 (D-160 "joining" or "migration"), DM-8 (registration date versus history) | A-1, B-1, B-2, C-2, Q-207 for the procedure, plus S3-1e |
| Governance | one new attestation act (DM-2) | admission parts (S3-1e) |
| Identity | R per row (I-1, exists) | the applicant signs in (I-4) or applies on paper (undecided) |
| History fidelity | start dates and terms kept (D-342, D-346) | none (members start now) |
| Newsletter reach | only rows with a term, or a filed "does not expire" rule, are in force (D-342, D-161) | all admitted members |
| Size | medium | large |

**Recommendation: attested import first, unchanged.** Its open decisions are fewer and concrete; the application journey still needs a procedure. **Caveat:** if DM-2 or DM-8 cannot be answered quickly, the fallback is admission by D-355 resolutions (one part per member) without history, a smaller but poorer start.

**Membership side, for the chosen route** (PROPOSAL):
- a new application use case "record attested membership":
  - attested provenance citing the attestation (DM-2);
  - finite start dates (D-345);
  - term rules (D-342, D-346);
  - idempotency per register row (existing `DecideAndAppend` keys);
- **one row = one member = one transaction**: a bad row refuses only itself (DM-3; the all-or-nothing group append fits admissions, not this);
- rejected rows are reported with reasons; a re-run is safe (idempotent);
- corrections use the existing `Correct`/`Void` acts.

## 6. Membership establishment: what exists and what is missing

- **Exists:** the kernel (admit with any provenance; terms; lapsed start), the ledger, C1/C2, idempotent commands, the decision-only admit handler.
- **Missing:**
  - the attested-recording use case;
  - a Membership act for it (if DM-2 needs an authority check);
  - the binding of `AuthorityCheckPort` to Governance (GOV-05);
  - an entry point (import command or route) with an organisation-scoped actor.

## 7. S3-1e and D-355

| Owner | Responsibility |
|---|---|
| Governance | competence (the organ, its resolution, the part's competence evaluation), AuthorityCheck answering Membership's port for `admit-member` |
| Membership | the facts and their rules |
| Identity | R |
| Organisation | none for admission at the root unit (D-344) |

- **Contracts:** Membership's existing `AuthorityCheckPort` (request, act kinds), answered by an adapter over Governance (the I-4 pattern: a port owned by the consumer, an adapter, recorded imports).
- **Command boundary:** Membership's command calls the port; the answer is stored as the basis.
- **Time:** the act's day comes from the caller, which needs PL-13 "today".
- **Refusals:** NotAuthorised, Unknown (never silently authorised, D-357).
- **For the import milestone, S3-1e's admission part is not on the path** unless DM-2 chooses admission (fallback).
- **On the path** are DM-2's attestation act and `manage-claims` (§8).

## 8. `manage-claims`

- **Accepted** (D-196, thin slice :263):
  - the actor is the officer's R, checked against their tenure at the act;
  - subject: (entry, R) plus issuance id, or the claim id;
  - `evaluatedFor` is the act's date;
  - silent rules → `Undetermined` (D-167, D-181).
- **Absent from Governance code.** Identity's claim operations exist but refuse everything in practice (no producer of evidence).
- **Where it belongs:** a small Governance increment of its own (the FunctionalAct pattern of S3-1d-2: an office designated by a resolution part), **not inside S3-1e**. Its competence source is a domain question (DM-6).
- **Acceptance tests:**
  - an officer with a designation is authorised;
  - another person is refused;
  - silent rules give Unknown;
  - the evidence passes Identity's `AuthorityEvidenceCheck` end to end (issue, replace, revoke).

## 9. PL-13

**Accepted:**
- **D-239:** the port `localDateAt(O, instant)`; Organisation owns the implementation; Membership owns no time-zone setting; the legacy column is forbidden; the domain never sees a time zone.
- **D-336/D-356:** the Day ↔ date mapping and "today"; refuse days before registration (extend `UnitsAsAtContractTestCase`); no informal conversion.

**Smallest complete capability (PROPOSAL):**
- **Organisation** records an organisation calendar (a time zone, with the day from which it applies).
- One published query answers:
  - `localDateAt(O, instant)`;
  - `today(O)` = `localDateAt(O, now)` (an implementation choice, not a decision);
  - Day ↔ date (both as days since 1970; **origin to be recorded**, F-B);
  - "registered on" (DM-8).
- **Adapters** in Membership (its existing port) and Governance (a new port for `Day` "today").
- **Refusals:** unknown organisation, missing calendar, day before registration. Failure throws (MI-10).

**Gaps needing a decision:**
- the time-zone **source** and **changes** (DM-7);
- the **registration date** (DM-8);
- the `Day` origin (an architecture record, not a Principal decision).

**Not in scope:** holidays, working days, scheduling, events (D-299 deferred).

## 10. S3-1d-4

- **Accepted:** the rule (D-161, D-168), where it is built (D-347), one τ and one boundary (GQ-3); the plan is approved; **not authorised** (plan :139).
- **Contract:** for a caller-given `Day` and τ, answer "platform default (D-161)" (members in force and not suspended), refused beyond the boundary.
- **Consumer:** Communication's audience step (R1).
- **Independent of PL-13** (the caller supplies the day).
- **Still the smallest ready increment:** no open decision, an approved plan, small, on the path. The alternative (`manage-claims`) needs DM-6 first.

## 11. Membership ↔ Organisation integration (redesigned)

**v1's Membership → Organisation hand-over is replaced** by an **Organisation-led onboarding** (PROPOSAL; DM-5):
1. For each register row, Organisation creates or finds **its own person record** (D-101), which is the **local entry**.
2. Identity issues R for that entry (I-1; idempotent per entry).
3. Organisation stores the contact details in that record.
4. Membership records the attested membership for R (§5).

**Why:**
- each context writes only its own data;
- the reference R is created from Organisation's own entry, exactly as I-1 was designed;
- Membership never sees contact data;
- no new Membership → Organisation contract.

**Failure model:**
- each step is idempotent, keyed by the register row (or local entry);
- a failed row is re-run from the start, and steps already done answer "already done";
- **no saga or distributed transaction** is needed in this modular monolith;
- **state the gap honestly:** a row can stop half-done (person record without membership). A row status ("membership not yet recorded") makes that visible and re-runnable;
- corrections go through each context's own act.

**Privacy:** contact data stays in Organisation; the import report shows row numbers and reasons, not other people's data.

**Versioning:** published queries versioned as the existing Published Language.

**Open:**
- where the orchestration lives (an Organisation application service is the natural owner, since the person records are Organisation's);
- the import file format.

## 12. Root audience (D-354 b)

**Accepted:**
- K-4 `MembersOfScopeAsAt(unit, τ)` from Organisation (belonging plus `inForce`/`suspended` from Membership C1/C2; Organisation "decides no right");
- K-7 from Governance;
- **Communication applies the rule**, then opt-outs;
- one τ per send, frozen;
- "any source incomplete → no send".

**τ** is a knowledge-time instant (≤ the boundaries). The **business day** used for in-force and for K-7 is the organisation's "today" at the send, which is **PL-13**.

**Snapshot:**
- per recipient R and inclusion basis, plus the contact *slot* (D-216 (2)); the address is read at delivery (M4 row 9);
- an opt-out after the snapshot excludes at delivery;
- changes after the snapshot don't alter it.

**Privacy:**
- editors see counts only (D-151);
- recipient-level records are visible to whom remains **UNRESOLVED** (retention is [LQ], D-210 (4)).

**Reproducible for audit:** τ, `ruleSource` and the per-recipient basis are stored.

**Interim (before S4):** all members belong to the root unit (D-114, D-344), so K-4's interim answer is "every member with coverage at τ, with its in-force and suspended state".

## 13. D-354 (a) and (b)

- **Both are prerequisites for R1:** (a) where to deliver, (b) whom to include. Both are owned by Organisation and read only through published queries.
- **(a) person profile with contact details:**
  - **write:** the onboarding (§11);
  - **read:** a contact query by R;
  - `NoContact` excludes with a reason; `Unavailable` keeps the record queued (D-216 (2)).
- **(b) interim root audience:** as §12.
- **Lower units:** S4 replaces or extends both. Nothing is built for them now.

## 14. Newsletter R1

**Accepted model** (D-158 §2.2; M4 §7; D-216):
- a **series** exists by a recorded decision with a scope unit;
- an **issue** goes draft → sent or withdrawn; content is frozen at send;
- the send needs `AuthorityCheck(send-newsletter(series, unit))` = Authorised at send time, stored as the basis;
- the editor declares the purpose (D-59);
- a **dispatch** is one snapshot per issue, with append-only delivery records;
- **preference:** opt-out per series.

**Integrations:** Governance (S3-1d-2, done), the calendar (PL-13), the audience (Organisation K-4 interim, Governance K-7), contacts (Organisation).

**Persistence:** the organisation's own database; dev/test migrations under PL-05/D-288.

**Guards:** MI-9 (Communication imports nothing of Membership), the Platform/Identity-style boundary and the ratchet.

**Slices:**
1. series and issue with the editor check;
2. snapshot (audience, K-7, opt-out) — **reaches CP-1's count**;
3. delivery and evidence (CP-2).

## 15. Delivery semantics

**Accepted protocol states** (M4 §7):
- per recipient: `queued` → `handed-to-provider` → `accepted` | `rejected` | `failed`, never "read";
- the outbox drives delivery;
- the provider idempotency key is (issueId, recipient);
- only non-accepted records are retried;
- a restart resumes without resending accepted ones;
- `Send(issueId)` repeated returns the existing send; a second send is refused.

**What is and isn't guaranteed:**
- Internal: **exactly-once dispatch initiation per issue** and **at-most-once per recipient while the provider honours the key**.
- External: **no exactly-once delivery claim.** Provider de-duplication over the retry window is an open [EXT] item (D-210 (4)). A crash after hand-off before recording can produce a duplicate if the provider ignores the key; the record shows `handed-to-provider` (unknown outcome) and is retried only under the key.

**Today:**
- the queue default is `sync` (`config/queue.php:16`); dev/test needs a worker for the outbox;
- the legacy newsletter is frozen and reused for nothing (D-331); only the mailer configuration is reused, through an adapter.

## 16. Dependency graph

```
DM-1 … DM-8 decisions ─┬────────────────────────────────────────────┐
U-3 brief (external) ──┼──────────────────────── production only      │
S3-1d-4 (K-7) ─────────┼───────────────────────────────┐              │
PL-13 plan (DM-7, DM-8)─► PL-13 build ──┬──────────────┼──────┐       │
manage-claims (DM-6) ───► officers bound (I-2/I-3)     │      │       │
attestation act (DM-2) ─► Organisation-led onboarding ─┤      │       │
                          (person record → R → membership)    │       │
                          ▼                                    │       │
                 D-354 (a) contact query, (b) interim root audience    │
                          ▼                                    │       │
                 R1 slice 1 (series, issue, editor check) ◄────┘       │
                 R1 slice 2 (snapshot, count)  ──► CHECKPOINT 1        │
                 R1 slice 3 (delivery, evidence) ──► CHECKPOINT 2 ◄────┘
                 journey test → independent review → Principal acceptance
```

## 17. Critical path

decisions → **PL-13 plan** → **PL-13 build** → **onboarding** (needs DM-2's attestation act and PL-13's "today") → D-354 (a)(b) → R1 slices 1–2 (**CP-1**) → slice 3 (**CP-2**) → journey test.

**Off the critical path but needed before CP-2:** S3-1d-4 (before slice 2), `manage-claims` (before the editor can be bound with a real authority answer).

**Not on the path:** S3-1e's admission part (unless DM-1 falls back to admission), the application journey, M-S1, S4, R2, PBDIGIT-410 to 412.

## 18. Parallel work (minimal, for a solo developer)

**One implementation slice at a time.** Only documents run beside code:

| Code | Alongside (document) |
|---|---|
| S3-1d-4 | the PL-13 plan |
| PL-13 build | the onboarding and attestation design |
| the onboarding build | the R1 slice-1 plan |

U-3 runs externally throughout.

## 19. Principal decisions (genuine ones only)

| # | Question | Accepted constraints | Options | Recommendation | Type | Blocks dev |
|---|---|---|---|---|---|---|
| DM-1 | First entry route | D-341 … D-346 (import), D-355 (admission) | import / application / admission-by-resolution without history | **import** (fallback: admission by resolution) | domain | yes |
| DM-2 | What attests a register | D-148 (registrar records from evidence), D-167 (no assumed authority), D-355 | (a) a competent organ's resolution part "recognise register as of a date" (new part type) · (b) the founding registrar from evidence (extends D-148) · (c) none: re-admit by D-355 | **(a):** a competent body's act, consistent with D-355; the register document is cited as evidence | domain | yes |
| DM-3 | Duplicates, bad rows, partial success | PBDIGIT-401 decisions 3–4 | refuse-and-report / hold; per row / all-or-nothing | **refuse and report; per row; re-run safe** | requirement | yes |
| DM-4 | Is an attested import "joining" (allowed by D-160) or "data migration" (excluded)? | D-160 | joining / migration | **joining** (the audit's recommendation): the organisation joins with its own attested record | policy | yes |
| DM-5 | Who orchestrates onboarding | D-101, I-1 | **Organisation-led** (person record → R → membership) / Membership-led with a hand-over contract | **Organisation-led** | architecture | yes |
| DM-6 | Who holds `manage-claims` in release 1 | D-196, D-167 | an office designated by a resolution part (like the editor) / any office the rules name / the organ per issuance | **an office designated by a resolution part** (mirrors D-58/D-361; simplest to check) | domain | yes, for CP-2 |
| DM-7 | Organisation time zone: source and changes | D-239 (Organisation owns it; never the legacy column) | recorded at onboarding by an authorised act, changes effective from a day, history kept / fixed at onboarding | **recorded at onboarding; changes effective from a day, with history** | domain/policy | yes (PL-13) |
| DM-8 | What "registration date" means, given historical members | D-276, D-280, D-336 | the PublicDigit onboarding date / the organisation's own founding date from its evidence | **the organisation's own founding date** (so attested history is not before "registration"); the onboarding date is recorded separately | domain | yes (PL-13 and import) |
| DM-9 | R1 scope | D-351, D-213 (1), D-58 | as stated | **root unit, members only, opt-out, no approval step** (confirmation only) | requirement | no |
| — | U-3 brief | D-353 | — | **send now** (action) | — | production |

**Not Principal decisions:** `today()` versus `localDateAt(now)`; the `Day` origin record; the import file format; the queue worker; CI wiring (an engineering task, but CI changes need a go).

## 20. Permanent register reconciliation (corrected list; Stage 2, not done here)

1. **COM-01 → R1:** "root-unit series, issue, editor check, frozen audience, delivery, evidence". Depends on PL-13, GOV-04 (S3-1d-2 ✓, S3-1d-4), ORG-10, ORG-11. Status `NEEDS_TACTICAL_DESIGN` (the design is accepted; the slice plans are missing).
2. **New COM-07:** R2 (D-213 (2), lower units). Depends on ORG-06 (S4), COM-01.
3. **COM-02 (opt-out):** depends on COM-01 (R1).
4. **New ORG-10:** "person records and contacts; onboarding import (write); contact query (read)" (D-101, D-354 a; DM-5).
5. **New ORG-11:** "interim root audience (K-4 shape)" (D-354 b, D-114, D-344).
6. **New GOV-13:** `manage-claims` (D-196; DM-6). ID-03 depends on it.
7. **New GOV-14:** "register attestation act" (DM-2). **Not** folded into GOV-05 (corrects v1 item 6).
8. **MEM-16 (import):** depends on GOV-14, ORG-10, ID-02 (I-1), PL-13; note D-342's consequence (no term → no newsletter).
9. **MEM-05:** add GOV-05 and PL-13.
10. **MEM-07:** "outside milestone 1 (DM-1)".
11. **PL-13:** add DM-7 and DM-8; consumers (MEM-06, ORG-03, GOV-05, COM-01, ORG-11).
12. **ID-10:** I-6 as a production gate for real officers.
13. **New QA row:** "PostgreSQL context suites and new contexts' integration tests in CI" (F-C).
14. **MEM-06:** a risk note (F-D).
15. **§2 and DEVELOPMENT-STATUS §E:** the milestone with CP-1 and CP-2, and the §17 path.

Nothing deleted; nothing marked accepted or authorised.

## 21. Backlog gaps (corrected)

| Item | Note |
|---|---|
| PL-13 minimum calendar | new item |
| Governance `manage-claims` | new item |
| Governance register attestation | new item, after DM-2 |
| Organisation person records and onboarding import | new item (merges v1's "contact profile" and "hand-over contract") |
| Organisation interim root audience | new item |
| **PBDIGIT-406: revise, not replace:** R1 root-unit scope, D-351/D-352/D-353/D-354, R2 split | revision |
| PBDIGIT-401: revise per DM-1 … DM-5, DM-8 | revision |
| milestone journey test | new item |
| CI wiring of the PostgreSQL suites | new item |

## 22. Acceptance criteria (CP-1 and CP-2)

| Area | Requirement | Evidence and test |
|---|---|---|
| Governance | the attestation and the editor are authorised by recorded acts; others refused; silent rules → Unknown | unit and PostgreSQL; refusal cases |
| Identity | officers act as themselves (R-1); a claim is issued only with real `manage-claims` evidence | PostgreSQL; I-2 end to end |
| Membership | each valid row becomes one member with attested provenance; bad rows refused with reasons; re-run changes nothing; no-term rows are lapsed | PostgreSQL; idempotency |
| Organisation | person records and contacts stored in Organisation only; contact query by R; interim audience at τ | contract and PostgreSQL |
| Temporal | "today" only from PL-13; τ ≤ boundaries; days before registration refused | unit and contract (`UnitsAsAtContractTestCase`) |
| Audience (CP-1) | count = members in force and not suspended at the day, minus opt-outs; editors see only the count; reproducible from stored τ and basis | PostgreSQL |
| Newsletter (CP-2) | one send per issue; second refused; snapshot frozen; per-recipient states; only non-accepted retried; restart resends nothing accepted | PostgreSQL; failure injection |
| Privacy | no context reads another's tables; Communication imports nothing of Membership (MI-9); no recipient lists to editors | architecture tests |
| Isolation | organisation B sees nothing of A at any step | PostgreSQL, two organisations |
| Journey | CP-1 and CP-2 end to end on the isolated harness | one integrated test |
| Review | independent review per slice; Principal acceptance | reports saved |

## 23. Test strategy

| Kind | Where it runs today |
|---|---|
| domain and application unit tests (each context) | local; Membership/Governance unit tests are not all CI-wired |
| contract tests for every published query (calendar, audience, contacts, K-7, AuthorityCheck answers) | local |
| PostgreSQL integration, isolation, failure and retry, idempotency | **local only** (`scripts/testing/membership-pg.sh`); **not CI-wired** (F-C) |
| architecture tests (boundaries, ratchet, MI-9, no foreign tables) | **CI-wired** (merge gate), result not verified |
| journey test | local harness |
| regression: the full Architecture suite (4 known failures) and the affected context suites per slice | local; Architecture also CI |

**No test was run for this document.**

## 24. Production gates

- D-288/PL-06 (signed baseline, migrations);
- Identity C-1 … C-3 and PI-17b;
- **I-6** bootstrap claims for a real organisation's first officers;
- U-3 counsel answer and sending authorisation (D-353, D-310);
- delivery-provider readiness, **including provider de-duplication** (D-210 (4) [EXT]);
- retention [LQ];
- operational monitoring of stuck executions and clock anomalies (D-210 (4));
- per-slice production approval.

## 25. Recommended next increment

**Implementation: S3-1d-4 (K-7 `ParticipationRuleAsAt`)**, confirmed:
- the plan is approved, the rule is decided, no PL-13 dependency, small, needed before R1 slice 2;
- **Done when:** for a given day and τ it answers "platform default (D-161)" or refuses beyond the boundary, with contract, unit and PostgreSQL tests and a guide; independent review.

**Alongside, documents only:**
- the Principal's answers to **DM-1 … DM-8**;
- then the **PL-13 EP-01 plan** (it needs DM-7, DM-8);
- sending the **U-3 brief**.

## 26. Risks

- **Decision latency** (DM-2, DM-7, DM-8) is now the critical path, not code.
- **History versus registration** (F-A) could block the import if DM-8 goes the other way.
- **Empty audience** if registers have no terms (D-342).
- **Communication is large;** sliced in three, with CP-1 before any delivery.
- **CI blind spot** for integration tests (F-C).
- **Stuck executors** hold sends once declarations exist (F-D).

## 27. Evidence limitations

- No tests run.
- CI results not seen.
- Researchers' findings were spot-checked, not all re-read.
- PBDIGIT-406 read in part.
- Legal questions unanswered.
- `Day`'s intended origin inferred, not decided.

## 28. Authorisation boundaries

Read-only. This file is the only change. It was not staged or committed. Commit `b2dbb6f6e` is untouched; PBDIGIT-355 and other sessions' files are untouched.

**Commit hygiene check (requested):**
- `b2dbb6f6e` (parent `1c7946206`) contains exactly four files:
  - the v1 candidate;
  - the M-S1 contract candidate;
  - roadmap row MEM-12;
  - the status change-log entry plus the generated header.
- The three M-S1 documents had been written under the M-S1 instruction ("do not commit"). They were committed on the Principal's later "save the report and commit". The Principal may confirm that reading.

**Traceability:** D-57, D-58, D-59, D-101, D-102, D-113, D-114, D-148, D-151, D-158, D-160, D-161, D-167, D-168, D-177, D-181, D-196, D-200, D-210, D-213, D-216, D-239, D-246, D-276, D-280, D-288, D-299, D-310, D-331, D-336, D-341 … D-347, D-351 … D-357, D-359, D-361, D-362, D-365 · M-TDD-01 rev 4 · thin slice (2026-11-10) · I-TDD-02 §10 · PBDIGIT-349, 365, 389, 401, 402, 406 · S3-1d plan · v1 candidate.
