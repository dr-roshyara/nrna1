# 02. The permanent implementation register and the session rules

**Purpose.** PublicDigit's agreed capabilities must not be forgotten between sessions. The register `docs/publicdigit/implementation-roadmap.md` lists **every** capability, implemented or not, with:
- its owner;
- its dependencies;
- its decisions;
- its status;
- its authorisation;
- its acceptance criteria;
- its evidence.

`DEVELOPMENT-STATUS.md` is the short snapshot; the register is the checklist.

## Structure

- §1: the columns and the **15 fixed statuses**, from `NOT_ANALYSED` to `PRODUCTION_AUTHORISED`. **Status and authorisation are separate columns**, so "planned" can never be read as "allowed".
- §2: the dependency view and the accepted order (D-266). Planning only.
- §3: rows by workstream. IDs are stable prefixes plus a number: `ID-`, `PL-`, `MEM-`, `ORG-`, `GOV-`, `GEO-`, `MX-`, `FOR-`, `COM-`, `FIN-`, `QA-`.
- §4: the maintenance rules.
- §5: discrepancies found between records and the repository.

## How to use it in a session

1. **Start:** read `DEVELOPMENT-STATUS.md` and the register. Pick a row whose **Auth** is `yes` or `dev/test`. A `READY_FOR_AUTHORISATION` row needs the Principal's go first.
2. **During:** never act on a `NEEDS_BUSINESS_DECISION` row. Present the question instead.
3. **End:**
   - update the rows you touched (status, evidence, commit, tests actually run);
   - add new rows for discovered work, linked to a backlog item;
   - update the manual sections of `DEVELOPMENT-STATUS.md` (§0 updates itself).

## Rules that keep it honest

- **Never mark `ACCEPTED` without a recorded Principal decision.** Never mark done without evidence.
- **Never invent a decision number, backlog reference or test result.** Write "not located" instead (example: B1 in PL-11).
- **Never delete a row.** Superseded rows keep their history with `CANCELLED_OR_SUPERSEDED` and a reason.
- Link to the authoritative records; do not copy requirements into the register.

**Administrator instructions:** none. Documentation only.

**Traceability:** Principal instruction 2026-11-18 (permanent TODO register) · `.claude/MEMORY.md` "Living development status" · guide 01 (status automation).
