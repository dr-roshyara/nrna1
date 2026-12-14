# PBDIGIT-403 (epic): Organisation S4: units, existing-tree registration, placement, K-4, unit events

**Status:** PROPOSED · needs tactical design; not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C) · `NEEDS_TACTICAL_DESIGN` (some stories `NEEDS_BUSINESS_DECISION`) · **Context:** Organisation · **D-266 phase:** S4, after Governance S3-1d / S3-1e are accepted · **Not authorised.**

## Business problem
Organisation knows which units an organisation has and who belongs where. **It is not built:** the folder holds one file (`app/Contexts/Organisation/Application/Published/RootUnitIdentity.php`) [V]. Forum, Newsletter, placement and Governance's lower committees all depend on it.

## Expected outcome
An organisation's units exist with their own names and levels ([PA]: "geographical units have different names"). Members belong to units with history. Other contexts read this only through published contracts.

## Fixed constraints
- **D-276:** Governance owns no unit; S4 retires the interim adapter in the same commit that creates the unit store;
- **D-280:** the root unit keeps its derived id; one contract test for both adapters;
- **D-336:** S4 supplies the calendar (PL-13) and implements and verifies the refusal of days before registration;
- **D-215:** K-4 gains no parameter;
- D-79, D-80, D-114, D-118, D-142, D-154, D-172, D-210 §6;
- **no shared persistence;** Governance never writes Organisation's data.

## Stories (each its own EP-01 plan; RED first)

| Story | Business outcome | Blocked by | First RED |
|---|---|---|---|
| **S4-a** guard | Organisation may consume only Membership's C1 / C2 published types; Forum and Newsletter never Membership | — (part of S4's first slice) | PBDIGIT-398 planted cases PC-1 … PC-5, PC-10, PC-11 |
| **S4-b** root unit and calendar | the root unit from S4's store with the D-280 id; dates before registration refused | PL-13 design | `UnitsAsAtContractTestCase` + the D-336 case against S4's adapter |
| **S4-c** existing-tree registration | a joining party's existing wards and districts are recorded | **Principal P-14** (registrar from evidence, or a committee decision per unit). D-148 covers committees, **not** units | "no authorised recorder → nothing recorded" |
| **S4-d** new units | a designated body creates a unit below the root | D-154 (1); K-5 (S3-1d) | "no designated body → nothing created" |
| **S4-e** official placement (Option A) | Organisation **establishes** official placement later, by its own authorised act, from the **unconfirmed placement information** received from Membership (import row or admission), after validating the target unit. **Until then the member belongs to the root unit as the labelled platform default**: an **accepted rule** (D-114, D-172 [V record :884, :1143]), derived "as at", never written into records (D-13), never shown as an official placement. One geographic belonging per date (D-118); history and the original supplied information kept | P-6 (A-4, A-8); the placement decisions in PBDIGIT-402; **OQ-401-2 (verification), OQ-401-4 (invalid unit)**; **Q-207 / OQ-401-3** (the explicit contract); G-1 / G-2 schema | "supplied information alone creates no belonging"; MI-5 |
| **S4-f** K-4 and T-2 / T-4 | Forum and Newsletter can ask "who belongs here, with standing, at τ" | S4-e; the `MembershipCoveragePort` ACL over C2 (C1/C2 spec §7) | "C2 refusal → K-4 refusal, never 'not a member'"; T2-1 … T2-5; T4-1 … T4-5 |
| **S4-g** unit lifecycle events | Forum and Newsletter learn when units begin and end | **ARB-2** | producer: "change and event commit together" |
| **S4-h** unit closing | **DEFERRED: not in the first Forum release** (P-7 = no, [PA] 2026-11-21) | later release; ARB-1 (5); PBDIGIT-404 | — |
| **S4-i** historical belonging query | **DEFERRED** with S4-h (archived-forum readers) | later release; ARB-4 (separate query; K-4 unchanged) | — |

## Option A (Principal ruling, 2026-11-21; review IR-P-03)
- **Membership registration does not wait for S4** (PBDIGIT-401, 402).
- **S4-e is where official placement is established.** It receives unconfirmed placement information through an **explicit contract**, approved in principle (Principal Decision 2, 2026-11-21). The mechanism is recommended in IR-P-04 §9 and is not decided.
- **Membership never creates or assigns a placement and never writes Organisation's data.**
- **Placement can be established independently of the original registration transaction.**
- **Read models (S4-f) show two independent dimensions** (corrected in IR-P-04; IR-P-03's "three states" is superseded). They are **not** one status:
  - **A, official belonging basis:**
    - the labelled platform default (root unit; D-114, D-172; derived "as at", D-13);
    - **or** established by an authorised placement act (with the act as basis).
  - **B, supplied placement information:**
    - none;
    - **or** held and unresolved;
    - **or** resolved by an Organisation outcome. The outcome vocabulary is designed in S4; **resolving is not the same as accepting**.
- **A member can be on the platform default (A) and have unresolved supplied information (B) at the same time.** Only an authorised placement act changes A; B never changes A by itself.
- No screen may show state 2 as state 3 (P-14: no screen before its read contract).

## Exclusions
Area rules (§51), Reference Geography coverage (P-5), the member directory (ORG-07, B-5, counsel), re-parenting (P-10).

## Definition of done (per story)
Plan approved → RED → GREEN → guide → independent review → Principal acceptance. **Development and test only**; production needs D-288.

## Priority
**Critical path of the Forum milestone**, but sequenced after S3 (D-266).

## Traceability
Register ORG-01 … ORG-07, ORG-09 … ORG-12; audit AG-3, AG-7, AG-8; PBDIGIT-398; Forum resolution package ARB-2, ARB-4, P-6, P-14.

## Note (2026-12-09, D-536): K-4's interim root audience is built first under PBDIGIT-445
- **What:** K-4a delivers `MembersOfScopeAsAt` for the root unit only (D-354, before S4).
- **For S4-f:**
  - S4-f **replaces or extends** it;
  - it must also extend the contract test `tests/Unit/Contexts/Organisation/Audience/Published/MembersOfScopeAsAtContract.php` (precedent D-280);
  - `BelongingWithAncestorsAsAt` stays with S4 and the Forum.
