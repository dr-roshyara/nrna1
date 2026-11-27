# DB-4 decision-readiness review (the pilot organisation and the registrar-address risk)

| Field | Value |
|---|---|
| **Kind** | Read-only decision-readiness review. **It decides nothing.** |
| **Commission** | The Principal's acceptance (2026-11-27) of the Principal DDD Architect's recommendation *"execute the DB-4 Decision Readiness Review next"* |
| **Reviews** | `2026-11-27-first-working-journey-phase-1-decision-brief.md` (DB-4) |
| **Author** | Claude Code (Opus 5.5). Not an independent review of the brief's author (same model family) |

## 1. Readiness

**Nearly ready.** The brief is clear and honest, but it needs **two clarifications** before the Principal decides (§5).

## 2. In business language

- To try the new platform end to end, one organisation must be founded and its **founding registrar must be able to sign in for the first time**.
- That first sign-in uses a **one-time code sent to the registrar's address**. If the address on record were wrong, the code could reach the wrong person.
- **D-200 (4)** therefore requires the Principal to **explicitly accept that risk for a named organisation**, or setup waits.
- **Scope:** development and test only. Production stays gated by the security assessment PI-17b and the general rule B-T1/B-T2 (after Platform D-7).
- **Reversibility:** high in development and test (test data can be reset). In production, a bootstrap happens once per organisation for its lifetime (INV-CLM-2).
- **If not decided now:** current work continues (§6), but S-6, the editor's sign-in and the newsletter (S-7) stay blocked when the journey reaches them.

## 3. Verified facts

| Fact | Source |
|---|---|
| DB-4 option A (name a pilot, accept the D-200 (4) risk for dev/test) is recommended; **no name has been given** | the brief, Status and DB-4 |
| I-6 is accepted **in principle**; *"the pilot organisation is to be named before the risk is accepted"*; **the I-6 go is NOT decided** | D-385 |
| A bootstrap claim may be issued **only if the registrar-address risk is explicitly accepted for the organisation being set up** | D-200 (4) |
| **Bootstrap claims (I-6) are still prohibited** | D-244 (4) |
| S-6 needs **"C-1, an I-6 go"**; *"DB-4 … does not block P2/P3, but it blocks S-6"* | master plan rev 4 (D-411), §5 and §10 |

## 4. Alternatives

- The brief's **A** (name a pilot), **B** (decide B-T1/B-T2 first) and **C** (defer) are genuine.
- **Omitted, and worth considering:**
  - **A′: a synthetic development/test organisation** with test addresses and no real people.
  - It satisfies "a named organisation" and carries practically no registrar-address risk.
  - It decouples development progress from choosing a real customer; **a real pilot is still needed before production**.
  - Whether A′ fits D-385's intent (*"the pilot organisation"*) is the **Principal's judgment**.

## 5. Gaps in the brief

1. **DB-4 is not sufficient on its own.** S-6 also needs the **I-6 go**, because D-244 (4) still prohibits bootstrap claims. Deciding DB-4 lets S-6 be *planned*, not built.
2. **"C-1" has two meanings.** In the master plan it is this pilot decision; in D-160 and D-219, *"gate C-1 … C-10"* are the cutover gates for existing organisations. The recorded D-number should say which.

## 6. The first journey

- **A-2** (the registrar can sign in) and **A-10** (the editor can sign in) depend on S-6.
- **S-7** (the newsletter) depends on S-6 **and** on S-5, which waits on S-2b, S-3, S-4, MEM-12 and GB-4. **None of those is authorised yet.**
- **DB-4 is therefore not today's bottleneck.** Current work (GB-3: PL-13 P2/P3 planning) proceeds without it; DB-4 becomes binding at S-6.
- *This corrects the 2026-11-27 strategic portfolio review, which called DB-4 "the only critical-path decision blocker" without this nuance.*

## 7. Recommendation (the Principal decides)

**Approve with conditions:**
- decide **A or A′**, together with the **I-6 go for development and test only**;
- record **one D-number** whose text names the pilot, the scope (development and test) and which meaning of "C-1" applies.

**Urgency: moderate.** Decide it now so it does not become the wait later; it is not an emergency.

## 8. Legacy election status

**The repository cannot establish whether real legacy elections are running.**

- **A production database exists.** PBDIGIT-359 lists production-state evidence (engine, applied migrations, `members` row count) as **NOT VERIFIED**, narrowed to **three read-only queries** awaiting the Principal's decision (DEVELOPMENT-STATUS §G item 4).
- **Those same queries would size PBDIGIT-415** (the `members` count).
- **Why it matters:** if elections are live, PBDIGIT-396 F-1 (the ballot rule) is a live legitimacy risk and rises in priority. If not, F-1 waits for the new-model election stream.
- **Naming warning:** §G-4's "F-1 / F-2" are PBDIGIT-359's findings, not PBDIGIT-396's.

## 9. Next bounded action after the decision

1. Session A records the D-number (documentation only).
2. S-6 is planned as an EP-01 plan **once the I-6 go exists**.

## 10. Evidence

- **Repository:** the DB-4 brief; D-200 (4), D-244 (4), D-385 (decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`); the master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (rev 4); `docs/publicdigit/DEVELOPMENT-STATUS.md` (§D, §G); `docs/publicdigit/backlog/PBDIGIT-359-enforced-migration-approval-control.md`.
- **Inference:** that A′ is acceptable under D-385's intent (the Principal decides); the reversibility assessment for development and test.
