# IR-P-03: membership registration before official Organisation placement (Option A reconciliation)

> **Superseded in part by IR-P-04** (`docs/publicdigit/architecture/reviews/2026-11-21-membership-registration-placement-contract-ir-p04.md`):
> - §6's "three states" is replaced by **two independent dimensions**;
> - OQ-A (root default), OQ-401-3 (Q-207, the contract in principle) and the no-term question are **answered** by the Principal's Decisions 3, 2 and 1 (2026-11-21).
>
> The rest stands.

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Review ID** | IR-P-03, Membership / Organisation placement sequencing |
| **Authority** | the Principal's approval of **Option A** (2026-11-21). This review applies it; it decides nothing else. |
| **Reviewer** | Claude (Opus 5.5), Session C. Author of PBDIGIT-400 … 408, so **this is a self-review of those stories**. |
| **Scope** | backlog, register and documentation only. **No code, test, migration, staging or commit.** |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [PA] the Principal's answer, not yet a D-number |

## 1. Executive verdict

**PASS WITH OPEN DECISIONS.**
- Option A fits the accepted architecture. No contradiction with an accepted decision was found, so no stop condition applies.
- PBDIGIT-401, 402 and 403 and three register rows are corrected. Membership registration no longer depends on Organisation S4.
- **One correction to the Principal's analysis:** "root by default" is **not** an unapproved rule. It is accepted in **D-114** and **D-172** (§5).
- **One new concept is needed and is only proposed:** the place where an unconfirmed supplied unit is kept, and the contract that hands it to Organisation (§5.2, OQ-401-3).

## 2. The Principal ruling reviewed (Option A, [PA])

1. Membership S2 registration is not blocked by the absence of official placement.
2. A supplied unit is retained as unconfirmed placement information.
3. It is not a placement, an assignment, or proof of belonging.
4. Membership owns registration and lifecycle facts.
5. Organisation owns units and the authority to place.
6. S4 establishes official placement later.
7. No context silently converts unconfirmed information into an official fact.
8. The system distinguishes "registered without official placement" from "placement established".

**D-266 is unchanged.**

## 3. Repository state at inspection [V]

- Branch `election-flow-updated`, HEAD `3f8109f24`; 40 entries in `git status` before this step.
- These belong to the Session C backlog step (uncommitted) and to Sessions A and B.
- The register (`implementation-roadmap.md`) carries other sessions' uncommitted edits in rows ID-04, ID-05, PL-13, MEM-04, MEM-12, ORG-03 and GOV-01 … GOV-03. **None of those rows was edited.**

## 4. Documents and decisions inspected

- **Decisions:** D-114 (:884), D-172 (:1143), D-207 and Revision 1.3 Q-207 (:965-970), D-2, D-13, D-80, D-118, D-160, D-161, D-177, D-210 §6, D-280.
- **M-TDD-01** §6 (Organisation integration rows).
- **Code:** `AdmitMember.php:13-26`.
- **Backlog:** PBDIGIT-401, 402, 403; the reconciliation report of 2026-11-21.
- **Register rows:** MEM-07, MEM-09, MEM-16, ORG-04.

## 5. Membership S2: DDD assessment

### 5.1 Registration without placement is already representable

- The lifecycle (in force, suspended, lapsed; D-161, D-177) **carries no placement** [V M-TDD-01 §6: "a membership-dependent belonging counts only within Membership's coverage"; belonging is Organisation's].
- **D-114:** "Every effective member belongs to a geographic unit on every date. Where no lower unit applies, that unit is the organisation's root unit" [V :884].
- **D-172:** "Otherwise the member belongs to the top unit (D-114, **labelled platform default**) until a designated body places them" [V :1143].
- **So the accepted model already distinguishes:**
  - "**belonging by platform default**" (no placement act; root unit; labelled);
  - from "**belonging by a placement act**".

  That **is** Option A rule 8's distinction. It is derived "as at", never written (D-13).
- **Correction to the Principal's analysis (Finding 2):** "root by default" in PBDIGIT-403 is **not** an unapproved rule. It is D-114 and D-172. The prompt's condition ("unless an accepted Principal decision explicitly authorises it") **is met**. The story now cites both explicitly.
- **A reading that would conflict:** if Option A intended "no belonging at all until placement" (not even the root unit), that would contradict D-114. This review applies the compatible reading **[I]** and asks for confirmation (§10, OQ-A).

### 5.2 Supplied unit information is not representable today

- `AdmitMember` has **no unit field** (`AdmitMember.php:13-26`) [V]. The D-210 §6 admission message is not built. The import has no handler (BC-2).
- **Before S4, no unit identity exists in PublicDigit** (D-280: S4 creates units). So the supplied unit can only be **the source's own value** (a ward name or code), **never a `UnitRef`**.
- **Proposed [P], not invented as fact:** an **import source record** (and, for applications, the application itself, D-2), held by Membership **outside the Member aggregate**. It:
  - carries the supplied unit as source data, with source, attester and time;
  - is never part of the membership facts or of C1 / C2;
  - is append-only: a correction is a new record.
- **Why a new concept is needed:** no existing aggregate or record holds source data about a registration that is not itself a membership fact [V: Member kernel facts; `Provenance::attested(source, importer, note)` has only free text].

## 6. Organisation S4: DDD assessment

- **S4-e now owns the later establishment of official placement:**
  - by Organisation's own authorised act (D-154 (2), D-172, K-5);
  - after validating the target unit (it exists, is active on the date, and fits D-118's one geographic belonging per date);
  - with history, and with the original supplied information kept.
- **Independent of the registration transaction:** yes. The supplied information waits, and placement is a separate act [V design].
- **Duplicate, invalid, obsolete or ambiguous supplied units:** not decided (OQ-401-4). **S4-e stops there.**
- **Membership never writes Organisation's data;** Governance never writes it either (D-276).
- **Read models (S4-f) must show three states:** default root (labelled); supplied information pending; placement established. No screen before its read contract (P-14).

## 7. Cross-context authority and contract

| Fact | Owner | Authoritative source |
|---|---|---|
| registration, lifecycle, standing | Membership | ledger; C1, C2 |
| supplied unit information (source data) | Membership (the import or application record) [P] | the source register or applicant, as attested |
| units, official placement, belonging | Organisation | S4 store; K-4 |
| the authority to place | Governance (K-5), applied by Organisation | — |

**Contract:**
- the hand-over of supplied information from Membership to Organisation is a **further Membership → Organisation contract**;
- Revision 1.3 :970 requires such a contract to be "**raised for an explicit decision**" (Q-207);
- Option A's own table ("Membership → Organisation uses an explicit contract") **points to approval, but this is not recorded as an answer to Q-207** (OQ-401-3).

**Proposed shape [P], following accepted patterns:**
- a Membership outbox event or record per supplied value;
- **at least once, idempotent by source record id** (D-333 pattern);
- Organisation stores it as a **pending placement request it owns** (A-4 [PRO]: Organisation owns placement requests);
- **nothing is placed until Organisation's act.**

**Failure semantics:** if Organisation is absent or refuses, the information stays pending; registration is unaffected.

## 8. Corrected dependency model

```
Membership S2: register member ──► supplied unit kept as unconfirmed source information (Membership)
                     │                     │
                     │ (no wait)           ▼ explicit contract (OQ-401-3 / Q-207), when S4 exists
                     ▼
         belonging = root unit by labelled platform default (D-114, D-172), derived by S4
                                           │
Organisation S4: S4-e official placement by an authorised act ──► K-4 shows "placed by act"
```

| Dependency type | Import (401) / admission (402) | Official placement (403 S4-e) |
|---|---|---|
| Design | Membership only (+ Identity I-4 for linking; Governance K-5 for admission) | Membership's contract (OQ-401-3) |
| Implementation | S2; **not S4** | S4 |
| Integration | the hand-over, once S4 exists | receives the hand-over |
| Release | the first customers can be registered before S4 | placement visible only after S4 |

**Corrections to the earlier reconciliation report (`2026-11-21-architecture-gap-backlog-reconciliation-report.md` §3), recorded here and not edited there:**
- the import (401) and the admission journey (402) are **both S2**, and neither depends on S4 for registration;
- placement is S4;
- **"first product milestone" for the Forum** should read "**first end-to-end member-journey milestone (F1), delivered in S5 under D-266**".

**D-266 is unchanged.**

## 9. Changes made

| File | Section | Change |
|---|---|---|
| `docs/publicdigit/backlog/PBDIGIT-401-membership-attested-register-import.md` | status line; Scope; Exclusions; Acceptance; Open questions; Traceability | Option A; S4 removed as a prerequisite; proposed import source record; OQ-401-1 … 5 |
| `docs/publicdigit/backlog/PBDIGIT-402-membership-admission-journey.md` | status line; Dependencies; Acceptance | Option A; S4 moved to integration only; D-114 / D-172 cited |
| `docs/publicdigit/backlog/PBDIGIT-403-organisation-s4-epic.md` | S4-e row; new section "Option A" | official placement from supplied information; root default cited as D-114 / D-172; three read-model states |
| `docs/publicdigit/implementation-roadmap.md` | rows MEM-09, MEM-16, ORG-04 only | Option A notes; backlog links |
| this report | — | new |

## 10. Open business-policy questions (Principal; not decided)

| # | Question | Why it matters | Options | Implementation stops at |
|---|---|---|---|---|
| **OQ-A** | Confirm the reading: until official placement, the member belongs to the **root unit by the labelled platform default** (D-114, D-172)? | if "no belonging at all" was meant, that contradicts D-114 and needs a new decision | confirm / revise D-114 | S4-e and K-4 |
| OQ-401-1 | Membership status of a member without official placement | the lifecycle has no "pending placement" status | none (status ≠ placement) / a new status | **nowhere, if "none"**; otherwise the lifecycle design |
| OQ-401-2 | Is a supplied unit accepted automatically when it matches, or always verified by the placing body? | a party's authority over where members belong | automatic match / verification | S4-e |
| OQ-401-3 | **Q-207:** may Membership hand supplied information to Organisation by a new explicit contract? | without it the information never reaches S4 | yes / only inside the admission act | the hand-over (401 and 402) |
| OQ-401-4 | Supplied unit missing, obsolete, ambiguous or ineligible | 10,000-member imports will contain such rows | stays pending and is reported / refused / goes to a review queue | S4-e |
| OQ-401-5 | May unplaced members take part in activities? | Forum reading (root forum by D-152), posting, newsletters | as the defaults D-152, D-161 already give / restricted | S5, S6 |

## 11. Architecture risks or blockers

- **The hand-over contract is unbuilt and undecided** (OQ-401-3). Without it, supplied information sits in Membership with no path to S4.
- **Supplied source values are not `UnitRef`s.** S4 must match them to units, which is a new matching step (OQ-401-2, OQ-401-4).
- **D-114's default makes every unplaced member a reader of the root forum** (D-152) [I]. That is consistent, but should be stated to the Principal (OQ-401-5).

## 12. Deliberately not changed (other sessions' files)

- PBDIGIT-400 (as instructed);
- the decision record;
- `DEVELOPMENT-STATUS.md`;
- register rows changed by others;
- PBDIGIT-355, 389, 395.

**Required synchronisation:** record Option A as a D-number when Session A has committed the decision record (PBDIGIT-400 item 7).

## 13. Still requiring separate authorisation

The import (401), the admission journey (402), S4 (403), S3-1d / S3-1e (389), I-4 (349). **None is authorised.**

## 14. Final state

- **New:** this report.
- **Modified:** PBDIGIT-401, 402, 403 (all untracked new files from the previous step) and three register rows.
- Nothing staged; nothing committed.
- **No code, tests, migrations, staging or commits were performed or authorised.**

Review with:

```bash
git diff -- docs/publicdigit/implementation-roadmap.md
```

The backlog files and this report are untracked; open them directly.
