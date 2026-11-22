# IR-P-04: final reconciliation of membership registration, historical import and the Organisation placement contract

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Authority** | the Principal's Option A ruling and Decisions 1–3 (2026-11-21). This review applies them and decides nothing else. |
| **Reviewer** | Claude (Opus 5.5), Session C. Author of PBDIGIT-401 … 403 and IR-P-03, so **this is a self-review**. |
| **Scope** | documentation only. **No code, test, migration, staging or commit.** |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [PA] the Principal's answer (not yet a D-number) |

## 1. Executive verdict

**PASS WITH OPEN DECISIONS.**
- Decisions 1–3 and Option A fit the accepted architecture, and the backlog is reconciled.
- **One genuinely new business question** surfaced from the code (OQ-04-1: a historical row with no known start date). One related clarification is also needed (OQ-04-2).
- The contract mechanism is **recommended from an existing accepted pattern** (D-210 §6). It is not a new architectural choice, but the ARB should confirm it.

## 2. The Principal's decisions applied

| # | Decision ([PA], 2026-11-21) | Applied where |
|---|---|---|
| Option A | registration does not wait for S4; a supplied unit is kept as unconfirmed placement information | PBDIGIT-401, 402, 403; register MEM-16, MEM-09, ORG-04 |
| 1 | attested history may be imported **without a term**; nothing is invented | PBDIGIT-401 (decision 5, acceptance) |
| 2 | an **explicit Membership → Organisation contract** is approved in principle (answers Q-207 for supplied placement information); the mechanism is not chosen | PBDIGIT-401, 403; §9 |
| 3 | the **labelled root-unit default** (D-114, D-172) stays until an authorised placement act | PBDIGIT-402, 403 |

## 3. Repository state at inspection [V]

- Branch `election-flow-updated`, HEAD `3f8109f24`; 41 `git status` entries before this step.
- They come from the Session C backlog steps (uncommitted) and from Sessions A and B.
- Register rows owned by other sessions (ID-04, ID-05, PL-13, MEM-04, MEM-12, ORG-03, GOV-01 … GOV-03) were not touched.

## 4. Evidence examined

- **Decisions:** D-114 (:884), D-172 (:1143), D-118, D-163, D-177 §3, D-210 §6, Q-207 (Revision 1.3 :965-970).
- **Design:** `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md` §3; M-TDD-01 §6 (the D-8 correction row: "via Membership's outbox → Organisation's inbox, idempotent on the admission fact id … Until applied, the root-unit default holds").
- **Code:** `app/Contexts/Membership/Domain/Organisational/Member.php:178-199`; `AdmitMember.php:13-26`; `MembershipCoverageResolvedOutbox.php` (existence).

## 5. Historical import: model and term treatment

| Situation | How the accepted model records it | Evidence |
|---|---|---|
| **A known formal term** | `Admit` with `initialTermUntil` = the date | [V] `Member.php:180` |
| **A known open-ended term** | `TimePoint::infinity()` | [V] kernel design §3 |
| **No term in the source** (Decision 1) | `initialTermUntil` absent: "**no term recorded**"; **the period starts lapsed** (C-S0-2); allowed only for attested history | [V] kernel design §3 table; D-177 §3 |
| **No known start date** | **not representable:** `decideAdmit` requires a finite `effectiveAt` and `decisionDate` for every provenance | [V] `Member.php:182` (`requireFiniteDates`) |
| **An attested claim** | `Provenance::attested(source, importer, note)` | [V] |
| **An unverified or insufficient claim** | no representation; the import refuses it with a reason [P] | — |

- **Absence of evidence is not evidence of absence.** "No term recorded" means *the source gave none*. It does **not** mean "the membership has no expiry". It is shown as "no term recorded", never as open-ended.
- **Consequence of Decision 1 (business):** imported members without a term are **lapsed**. Under D-161 they **can read** where they belong, but **cannot post or receive newsletters** until a Renew records a term. *This follows from accepted rules and is not new*, but it may surprise organisations that import whole registers. Hence OQ-04-2.
- **No new membership status is introduced.**

## 6. Admission journey

The admission registers the member without S4; Governance AuthorityCheck is unchanged (`Undetermined` is never approval). PBDIGIT-402 now separates **four** "units":

| Unit | Owner | Official placement? |
|---|---|---|
| applicant-selected | Membership (application, D-2) | no |
| named in the admission act | Membership | **only** where the admitting body's designation includes placement (D-172): then `place-member`, recorded by Organisation when S4 exists (D-210 §6); otherwise only supplied information |
| supplied placement information | Membership (original); Organisation (outcome) | no |
| official placement | Organisation | yes |

## 7. The two-dimensional model (correcting IR-P-03's "three states")

```
Dimension A: official belonging basis        Dimension B: supplied placement information
  ├─ labelled platform default (root unit)      ├─ none
  │   D-114, D-172; derived "as at" (D-13)      ├─ held, unresolved
  └─ placement act (with its basis)             └─ resolved by an Organisation outcome
                                                    (vocabulary designed in S4; resolved ≠ accepted)
```

**Rules:**
- A and B are independent. Example: **"platform default" + "unresolved"** is the normal state after import.
- Only an authorised Organisation placement act changes A. B never changes A by itself.
- The original supplied value is never overwritten. Corrections are new records.

## 8. Organisation placement authority

**Organisation owns:**
- official placement;
- validating the target unit (it exists, is active on the date, and fits D-118);
- placement authority (applied through K-5, D-154 (2), D-172);
- effective dating;
- history and audit.

**The default is not a placement act**, and a supplied unit alone creates no belonging. Validity, currency and eligibility of a supplied unit are never assumed (OQ-401-2, OQ-401-4).

## 9. Contract recommendation (Decision 2's mechanism)

**Recommendation [P]: extend the accepted D-210 §6 pattern; no new kind of infrastructure.**

| Aspect | Proposal |
|---|---|
| Source and owner | Membership: the import source record or the application/admission (outside the Member aggregate) |
| Receiver and owner | Organisation: stores the information as **its own pending placement request** (A-4 [PRO]: Organisation owns placement requests) |
| Published language | `SuppliedPlacementInformation` v1: `sourceRecordId`, `organisationId`, `membershipId` / `personRef`, `suppliedValue` (as the source gave it), `sourceKind` (import / application / admission), `attestedBy` / `recordedBy`, `recordedAt`, `schemaVersion` |
| Transport | **Membership's outbox, in the same transaction as the registration → Organisation's inbox.** This is the D-210 §6 mechanism (M-TDD-01 §6, D-8 correction) and the outbox Membership already has (`MembershipCoverageResolvedOutbox`) [V] |
| Idempotency | at least once; the receiver deduplicates on `sourceRecordId` (D-333 pattern) |
| Correlation | `membershipId` and `sourceRecordId`; corrections carry a new id, referencing the previous one |
| Failure | if Organisation is absent (before S4) or refuses, the message waits or is reported. **Registration is never undone.** The original stays in Membership |
| Transactions | the Membership write and its outbox row form one transaction; Organisation processes in its own |
| Audit | both sides keep their records: the source on Membership's side, the request and its outcome on Organisation's side |
| What it is not | not a placement; not a C1 / C2 change; no shared tables; Membership never calls Organisation synchronously |

**Why this and not a pull query:** C2 answers "as known at τ" facts that Membership owns. Supplied information is a one-time hand-over that Organisation must act on. That matches the push-once pattern D-210 §6 already accepted for the admission.

**ARB confirmation needed:** this extends an accepted pattern rather than choosing a new one, but the schema (with G-1 / G-2 of the admission message) is an ARB item.

## 10. Read-contract implications

Future read contracts (S4-f, MEM-12) show **A and B separately**:
- e.g. "belongs to: root unit (platform default)";
- and "ward supplied by the register: *Ward 4 Nord*, not yet confirmed".

They never show a single combined label. **No frontend task before the accepted read contract (P-14).**

## 11. Backlog and roadmap changes

| File | Change |
|---|---|
| `docs/publicdigit/backlog/PBDIGIT-401-membership-attested-register-import.md` | decision 5 answered (Decision 1) with its consequence; new 5a (no start date); known / attested / unavailable values; acceptance with and without a term, and without a start date; OQ-401-3 answered; OQ-04-1, OQ-04-2; implementation stop points; traceability |
| `docs/publicdigit/backlog/PBDIGIT-402-membership-admission-journey.md` | the "four units" table; AuthorityCheck unchanged; Decision 3 |
| `docs/publicdigit/backlog/PBDIGIT-403-organisation-s4-epic.md` | contract approved in principle; **the two dimensions replace the three states** |
| `docs/publicdigit/implementation-roadmap.md` | rows MEM-16 and ORG-04 only |
| `docs/publicdigit/architecture/reviews/2026-11-21-membership-registration-before-official-placement-option-a-reconciliation.md` (IR-P-03) | a supersession note at the top |
| this report | new |

**D-266 is unchanged:** Membership S2 → Governance S3 → Organisation S4 → Forum S5 → Newsletter S6. Geography readiness runs in parallel.

## 12. Unresolved questions

**New business questions (Principal):**
- **OQ-04-1:** a historical row with **no known start date**.
  - **(a) refuse it** and report it;
  - **(b) record a labelled "member at least since" date** taken from the attested evidence (e.g. the register's extract date or last-renewal record), shown as such;
  - **(c) change the kernel** to allow an unknown start. That would amend accepted D-177 / RA and is not recommended.
  - *Recommendation (analysis): (b).* It is truthful if labelled, it keeps the member, and it changes no accepted rule.
- **OQ-04-2:** where the organisation's written rules say membership is open-ended, may a row without a term be recorded as **open-ended with the rules as basis** (in force), instead of "no term recorded" (lapsed)?
  - *Recommendation: yes, but only when the filed rules say so.* The term is then known from the rules, not invented.

> **Answered by the Principal, 2026-11-21 ([PA]):**
> - **OQ-04-1 = (a):** rows with no known start date are **refused and reported**; nothing is invented.
> - **OQ-04-2 = yes:** open-ended (in force) **only where the filed rules say membership does not expire**, with the rules as basis; otherwise "no term recorded" (lapsed).
>
> Both are added to the proposed decision-record entries in §13.

**Still open from before** (unchanged): attester, evidence, duplicates, bad rows, D-160 scope; OQ-401-1, OQ-401-2, OQ-401-4, OQ-401-5; A-1, B-1, B-2; placement authority (C-2 template).

**Tactical (ARB):** the `SuppliedPlacementInformation` schema and the pending-request model on Organisation's side; S4's outcome vocabulary for dimension B.

## 13. Files deliberately not modified

- PBDIGIT-400;
- the decision record (Session A; the decisions above become D-numbers through PBDIGIT-400 item 7);
- `DEVELOPMENT-STATUS.md`;
- register rows owned by others;
- the earlier reconciliation report (its §3 corrections are recorded in IR-P-03 §8).

**Proposed decision-record entries** (for Session A to number with **the next available identifiers after inspecting the record**; no number is assumed):
- "Option A: membership registration precedes official placement; supplied unit kept as unconfirmed information";
- "Decision 1: attested history may be imported without a term; nothing invented";
- "Decision 2: an explicit Membership → Organisation contract for supplied placement information is approved in principle (answers Q-207 for this case); mechanism per ARB";
- "Decision 3: the labelled root-unit default (D-114, D-172) applies until an authorised placement act";
- "OQ-04-1: an imported row with no known start date is refused and reported; no date is invented";
- "OQ-04-2: an imported row without a term is open-ended only where the organisation's filed rules say membership does not expire (basis: those rules); otherwise no term is recorded (lapsed, D-177 §3)".

## 14. Requiring separate authorisation

PBDIGIT-401, 402, 403; S3-1d / S3-1e (389); I-4 (349). **None is authorised.**

## 15. Final state

- Modified: PBDIGIT-401, 402, 403 (untracked files from earlier Session C steps), IR-P-03 (untracked) and two register rows.
- New: this report.
- Nothing staged; nothing committed.

Review with:

```bash
git diff -- docs/publicdigit/implementation-roadmap.md
```

Open the untracked files directly.
