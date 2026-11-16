# S2-6b preflight: held (future-dated) Governance parts (PBDIGIT-354), 2026-11-16

**Status:** preflight, read-only. **No code. Stops at three Principal questions** (Q-19 … Q-21).
**Approved basis:**
- **D-246:** a future part is held outside the ledger and applied on its date, by the scheduled-resignation mechanism; production needs the Organisation calendar, D-239.
- **D-259:** an annulment arriving while its target is held cancels it; nothing enters the ledger; both outcomes are recorded.
- **Also:** D-247, D-248, D-257, D-260; D-205; D-204, D-209, D-239; D-240 / D-245.

**Code state:** `election-flow-updated` at `f06308575`.

## 1. In plain language

The board decides on 1 March: "X is excluded from 1 April". Membership must:
- **keep** that decision waiting;
- **write** the ending on 1 April;
- **cancel** it instead if the board annuls it before then.

**Most of this follows from approved decisions** (§2). **Three points don't** (§3), and one of them touches a ratified invariant.

## 2. Rules that follow from approved decisions (stated, not new)

| # | Rule | From |
|---|---|---|
| R-1 | A part is "future" when `effectiveDate > decisionDate`. It is **held**: the outcome `held` is recorded, non-final, and **nothing enters the ledger** | D-246, D-205 (1), contract §9 |
| R-2 | **The confirming step applies due held parts on their date,** under the organisation's ledger-clock lock, as `ScheduledResignationExecutor` does. The outcome then becomes `applied` or `inapplicable` | D-246, D-209, D-239 |
| R-3 | If the membership already ended before the date (resigned, died, excluded otherwise), the held part is `inapplicable(no-open-period)` at execution: the scheduled-resignation "superseded" pattern | D-246 by analogy to MI-3 / S2-4 |
| R-4 | A held **exclusion** meeting a pending scheduled resignation on or after its date is `inapplicable(pending-scheduled-resignation)` at execution (the append-time check) | D-240, D-245 |
| R-5 | An annulment **by part** whose target is `held` → the held application is **cancelled** (outcome `cancelled`); nothing enters the ledger | D-259 |
| R-6 | Idempotency as S2-6a: a redelivered held part answers `held`; a conflicting duplicate is never applied. Held-store transitions use compare-and-swap (CAS), so a cancelling annulment and the executor cannot both win | D-257, S2-4 CAS pattern |
| R-7 | **The held store is unbuildable in production without the Organisation calendar** (as `RoutedScheduledResignationStore`) | D-246, D-239 |
| R-8 | Renewal parts stay deferred to S2-6c (Q-17 first) | plan |

## 3. Decisions for the Principal

**Q-19. Widen D-205's "single exception" to held Governance exclusions?** (blocks S2-6b)

- **The problem:** the kernel allows **only one** kind of End to take effect after its decision: the executed scheduled resignation (D-205's single exception; MI-1, MI-15, D-223). A held exclusion is decided earlier and takes effect later, so it is a **second** exception.
- **D-246** ("by the same mechanism") implies it, but never amended that rule.
- **A (recommended):** amend D-205 to name exactly **two** exceptions: the executed scheduled resignation, and **the executed held Governance part** (an End of kind exclusion, recorded on or after its effective date, with the part's decision date and evidence kept).
  - A dedicated kernel method, like `decideScheduledResignationEnd`. **Every other fact keeps "effective date not after decision date".**
- **B: record the held exclusion with its decision date set to the effective date.** No invariant change, but the ledger then **misstates when the organ decided**, which matters in a dispute about a member's exclusion.
- **C: refuse future parts after all** (D-246 would be reversed): Governance re-sends on the date.

**Q-20. A future-dated annulment?** (no approved rule)

- **The problem:** an annulment sets an act aside as never valid. The kernel's `Annul` has no effective date. So "annulled from 1 April" contradicts what an annulment is.
- **A (recommended): refuse it as `inapplicable(annulment-has-no-future-date)`.** Fail closed; Governance sends an immediate annulment, or a future exclusion or ending if it means "from a date".
- **B: hold it and apply it on the date.** It would then set the act aside back to its start, which is not what "from 1 April" means.
- **C: apply it at once, ignoring the date.** Silently ignores what the organ decided.

**Q-21. How the cancelling annulment's own outcome is recorded** (D-259: "both outcomes are recorded")

- **The problem:** today an `applied` outcome must name at least one fact (database CHECK). An annulment that cancels a held part writes **no** fact.
- **A (recommended):**
  - target: `cancelled`, a new final status;
  - annulment: `applied`, naming the member and **no fact**.

  This relaxes the receipts CHECK so that `applied` may have an empty fact list **only for an annulment**. One small migration, at central / organisation parity, under PBDIGIT-359.
- **B:** a separate status for the annulment, `cancelled-target`, keeping the CHECK. More statuses for consumers of D-248's query to understand.

## 4. After the decisions (plan; strict TDD)

| Step | Scope |
|---|---|
| **S2-6b-1** | the held-part store (table at parity, CAS states `held` → `applied` / `inapplicable` / `cancelled`); the use case holds future parts (R-1) and cancels on annulment (R-5 / Q-21) |
| **S2-6b-2** | the kernel method (Q-19 A); the executor in the confirming step (R-2 … R-4); races with a cancelling annulment (R-6) under real concurrency |

**Production:** unbuildable without the calendar (R-7); no producer before Governance S3.

## 5. Not decided here

Q-19 … Q-21 have no decision numbers until the Principal answers; they would be recorded from D-266.

**Numbering note (2026-11-16, later):** D-266 … D-268 were assigned to Q-G-A, Q-22, Q-23. Answers to Q-19 … Q-21 will take the next free numbers (from D-269).

**Implementation note (2026-11-16, S2-6b-2):** R-4 as written ("a held exclusion meeting a pending scheduled resignation on or after its date") cannot arise through the close: due resignations execute first in the same close (then R-3 applies), and D-240 never refuses an exclusion effective **before** a pending later resignation (that exclusion ends the period; the declaration is superseded, MI-3). The mapping to `pending-scheduled-resignation` is kept defensively. Guide 41.
