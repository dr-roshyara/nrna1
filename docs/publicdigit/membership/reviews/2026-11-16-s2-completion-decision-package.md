# Membership S2 completion: decision package (PBDIGIT-354), 2026-11-16

**Status:** **DECIDED 2026-11-16:** Q-24 B → D-269; Q-19 A → D-270; Q-20 A → D-271; Q-21 A → D-272; Q-17 A → D-273. *(History: decision package; no code.)* Under **D-266**, Membership S2 must complete before Governance S3. S2 cannot complete while these four questions are open. Recommendations are **not decisions**.

## Why these matter in plain language

Governance committees will send Membership their decisions: "exclude X from 1 April", "annul that decision", "renew these 40 members". Membership must record each one exactly once, correctly dated, and never half-applied. Four situations have no approved rule yet.

## Q-19: an exclusion decided now, effective later (S2-6b)

- **Problem:** the ledger allows only **one** kind of ending to take effect after its decision: the member's own scheduled resignation (D-205). D-246 says future Governance parts are held and applied on their date, which would be a second exception.
- **A (recommended):** name exactly two exceptions: the scheduled resignation **and the executed held Governance exclusion**. The record keeps the board's true decision date.
  - **Implementation:** a dedicated kernel method like `decideScheduledResignationEnd`. Every other fact keeps "not after the decision date".
- **B:** record the decision date as the effective date. Nothing changes in the kernel, but **the record misstates when the board decided**, which matters in any dispute about an exclusion.
- **C:** refuse future parts (reverses D-246). Governance must re-send on the date.

## Q-20: a future-dated annulment (S2-6b)

- **Problem:** an annulment means "never valid". "Annulled from 1 April" contradicts that.
- **A (recommended):** refuse it as `inapplicable(annulment-has-no-future-date)`. Governance sends an immediate annulment, or a future exclusion if it means "from a date".
- **B:** hold it, then set the act aside back to its start on the date (not what "from 1 April" says).
- **C:** apply it at once and ignore the date (silently disregards the organ).

## Q-21: recording an annulment that cancels a waiting decision (S2-6b)

- **Problem:** D-259 says both outcomes are recorded, but today an `applied` outcome must name at least one ledger fact, and this annulment writes none.
- **A (recommended):**
  - the waiting decision is recorded `cancelled` (a new final status);
  - the annulment is recorded `applied`, naming the member and no fact.
  - **Implementation:** one small migration relaxing the check for annulments only, under PBDIGIT-359.
- **B:** a separate status `cancelled-target` for the annulment. No migration, but one more status for every consumer of the outcome query to understand.

## Q-17: annulling a decision that renewed several members at once (S2-6c)

- **Problem:** a renewal resolution may renew many members in one part. If the organ annuls that part, what is set aside? Today such an annulment is refused (`target-has-several-facts`), which is safe but means it can never be applied.
- **A (recommended):** set aside **all** renewals the part produced, in **one transaction, all or nothing.**
  - If any one cannot be annulled, nothing changes and the outcome is `inapplicable` with the reason.
  - One outcome names every fact.
  - **Why:** the organ annulled its decision as a whole, and "refused, never partial" (D-73) is kept.
- **B:** never annul a group by part. Governance must annul member by member with `{personRef, factRef}` (D-262, already built). Simple, but one annulled resolution becomes 40 messages, and some may fail while others succeed.
- **C:** annul what can be annulled and report the rest. **Not recommended:** it is a partial result.

## Q-24 (new): may Governance S3 start before S2-6b / S2-6c?

- **Problem:** D-266 puts S3 after "Membership S2 complete". S3 (offices, tenures, AuthorityCheck, the participation rule, moderator coverage) **does not depend on S2-6b or S2-6c**. S3 is in fact the future **producer** of the parts S2-6 consumes. While Q-17 and Q-19 … Q-21 are open, the whole roadmap waits.
- **A (recommended):** answer Q-17 and Q-19 … Q-21 now. S2 then completes in two small slices, and S3 follows as D-266 says.
- **B:** keep D-266 and additionally authorise S3 to start in parallel. S2-6b and S2-6c stay open until decided.
- **C:** wait, with no implementation until the four answers exist.

## What happens next for each answer

| Answer | Next slice (strict TDD, its own commit, guide 39+ / PBDIGIT-354) |
|---|---|
| Q-19 A, Q-20 A, Q-21 A | **S2-6b-1:** held-part store and cancellation. **S2-6b-2:** the kernel exception, the executor in the confirming step, and the race with a cancelling annulment |
| Q-17 A | **S2-6c:** grouped renewal and all-or-nothing annulment by part |
| Q-24 B | **S3-1:** Governance organ, functional office, appointment and tenure, under D-157 / D-216 |
