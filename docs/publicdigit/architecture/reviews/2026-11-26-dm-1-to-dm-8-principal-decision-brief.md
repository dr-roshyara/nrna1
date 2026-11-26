# DM-1 … DM-8: Principal decision brief (first value increment)

| | |
|---|---|
| **Status** | **DECISION BRIEF. Decides nothing.** Recommendations are advisory; no D-number is assigned |
| **Author** | Session A (read-only; same model family as earlier analyses; **not an independent review**) |
| **Basis** | v2 candidate `2026-11-26-first-value-increment-implementation-path-reconciliation-review-v2-candidate.md` §19, re-verified against the sources below. **Two corrections to v2** are stated in §1 |
| **Decision status (annotation, 2026-11-26)** | The brief's text below is unchanged; this row records what has since been decided:<br>• **DM-7 → D-369; DM-8 → D-370** (refined by D-371).<br>• **DM-4 → D-383; DM-1 → D-384**, option (a). **This brief's fallback (c) for DM-1 is NOT adopted**: existing members are not re-admitted (Session C's correction).<br>• **DM-10 = I-6 → D-385, in principle only**: no go, and **no pilot risk acceptance** (no pilot organisation named).<br>• **DM-6 → D-386, in principle**: the first designation may name the founding registrar; the bootstrap grants no `manage-claims`.<br>• **Still open:** DM-2, DM-3, DM-5, DM-9; the D-346 basis design |

**Source hierarchy:**
1. Accepted Principal decisions (register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`).
2. Accepted designs: M-TDD-01 rev 4 (D-210), blueprint rev 4 (D-216), the Governance thin slice, I-TDD-02 rev 12 (D-200).
3. Approved plans.
4. Code (verified in the v2 round).
5. Reviews.
6. Candidates (v2) and recommendations.

## 1. Executive summary

**Two corrections to v2:**
- **(C1) DM-8 was overstated.**
  - The "refuse days before registration" rule (D-276; D-336; D-356) applies to Governance's `UnitsAsAt` (which units exist on a day), not to Membership's history (C1/C2 never consult it).
  - The first newsletter's audience is evaluated at the send's τ, which is present-time knowledge (D-367).
  - So imported historical start dates do **not** block the first milestone. DM-8 matters for PL-13 (what "registration" means for the refusal it delivers) and for future historical Governance or K-4 questions, not for the import.
- **(C2) A missing question, DM-10 (first officer).**
  - An officer becomes able to act by redeeming a claim code (I-3), which an already-authorised officer must issue under `manage-claims` (D-196).
  - **The first officer therefore needs the bootstrap claim** (I-6; D-178, D-195; excluded from `manage-claims` by D-196), which is **not built** and not authorised (register ID-10).
  - Without it, no real editor or registrar can sign in and act, so CP-2 (the first send) is unreachable with real authority.
  - v2 listed I-6 only as a production gate. **That was wrong for an end-to-end journey.**

**Minimum decision set now: DM-7 and DM-8.** They unblock the next bounded step, the **PL-13 EP-01 plan** (D-356 requires its own plan). DM-1 … DM-6 and DM-10 must be decided before the onboarding and authority implementation, not now. DM-9 (R1 scope) is a confirmation.

## 2. Current authoritative state
- **Accepted:**
  - S3-1d-1 (D-359), S3-1d-2 (D-362), S3-1d-4 (D-368);
  - I-3 (D-327), I-4 (D-365);
  - Membership S2 lifecycle (D-287, with conditions).
- **Recorded:**
  - GQ-3 reading (D-366);
  - the Newsletter R1 temporal contract (D-367);
  - the order D-351 (S3-1d ∥ I-4 → S3-1e + Membership completion → R1 → S4 → R2 → Forum);
  - PL-13 brought forward (D-356);
  - the Organisation contact and audience capability before S4 (D-354).
- **Not built:** PL-13; S3-1e; `manage-claims`; the import route into the ledger; Organisation person records and audience; Communication; I-6.

## 3. The decisions

### DM-1: the first route by which members enter the new ledger
- **Question:** which entry route does the first value increment use: attested import of an existing register, the application journey, or admission by resolution?
- **Origin:** a delivery dependency (D-351 step 2 "Membership completion"; PBDIGIT-401, PBDIGIT-402).
- **Evidence:**
  - D-341 … D-346 decide the import's semantics (Option A: no wait for S4; history without a term; no invented dates; root default);
  - PBDIGIT-402's procedure decisions (A-1, B-1, B-2, C-2, Q-207) are open;
  - D-355 decides admission by resolution;
  - the kernel supports attested provenance; no application use case uses it.
- **Open:** which route first.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) Attested import** | real organisations onboard their existing members; most rules decided; needs DM-2 … DM-5 |
  | (b) Application journey | new members only; five procedure decisions open; the largest |
  | (c) Admission by D-355 resolution for each member | uses accepted rules; **loses history** (members start at the decision date) |

- **Recommendation:** **(a)**, with (c) as the fallback if DM-2 stalls.
- **Urgency:** DECIDE BEFORE IMPLEMENTATION (of onboarding).
- **Unblocks:** the onboarding design.

### DM-2: what makes an imported register authoritative
- **Question:** which act attests a register, so that recording its rows is legitimate?
- **Origin:** a requirement gap. PBDIGIT-401: "Who attests the register? No act kind for this exists."
- **Evidence:**
  - D-355 covers admission decisions, not attestation of a register;
  - D-148: a registrar records offices **from evidence** ("recording is not deciding"), authorised by the organisation's decision;
  - D-167: no assumed authority;
  - the thin slice §6.2 has no attestation act.
- **Open:** the act and who holds it.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) A competent organ's resolution part "recognise register R as of date d"** | Governance records it; Membership records each row with attested provenance citing that part. A new part type and act kind |
  | (b) The founding registrar records the register from evidence (extends D-148 from offices to membership) | simple; no new Governance decision type; **extends an accepted decision's scope** |
  | (c) None: use DM-1 (c) | — |

- **Recommendation:** **(a)**. It is consistent with D-355 (competence by an organ) and leaves no assumed authority. (b) is quicker but widens D-148, which concerns offices.
- **Urgency:** DECIDE BEFORE IMPLEMENTATION, only if DM-1 = (a).
- **Unblocks:** the Governance attestation item; the import's authority basis.

### DM-3: duplicates, bad rows, partial success
- **Question:** how does an import treat duplicate persons, invalid rows and partial failure?
- **Origin:** PBDIGIT-401 decisions 3, 4.
- **Evidence:**
  - D-345 refuses rows without a known start date;
  - the kernel is per member, one transaction (`DecideAndAppend`);
  - `GroupAppendPort` is all-or-nothing and serves pushed resolution parts.
- **Open:** the treatment, **and the duplicate key**. Before onboarding there is no person reference; detection must use row data the organisation supplies. *Hidden assumption in v2: duplicate detection by name or contact data has privacy and accuracy implications.*
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) Each row on its own:** valid rows recorded; invalid and duplicate rows refused with a reason; re-running is safe (idempotent per row); duplicates identified by the organisation's own register key (a member number), refused when repeated | — |
  | (b) All-or-nothing per register | one error blocks everyone |
  | (c) Hold duplicates for the attester | needs a review workflow |

- **Recommendation:** **(a)**, with the organisation's member number as the key; no fuzzy matching.
- **Urgency:** DECIDE BEFORE IMPLEMENTATION.
- **Unblocks:** the import's acceptance criteria.

### DM-4: is an attested import "joining" or "data migration" (D-160)?
- **Question:** D-160 says new organisations "start on the ledger from joining (no data migration)". Does importing an attested external register at joining fall under "joining"?
- **Origin:** PBDIGIT-401 decision 6.
- **Evidence:** D-160's purpose is that release 1 serves ledger organisations only, with no interim adapter over the **legacy store**. The import reads an external register **into** the ledger, not the legacy store.
- **Options:**
  - **(a) Joining:** allowed, as the organisation's starting record;
  - (b) Migration: excluded; only new members via admission.
- **Recommendation:** **(a)**. D-160 excludes the legacy store, not an organisation's own attested register.
- **Urgency:** DECIDE BEFORE IMPLEMENTATION. It is a policy interpretation, fast to decide.
- **Unblocks:** DM-1 (a).

### DM-5: who runs onboarding
- **Question:** which context orchestrates person record, person reference, membership record and contact details?
- **Origin:** an architecture dependency (v2 §11).
- **Evidence:**
  - D-101: Organisation owns its record of each person (name, contact details);
  - I-1 issues R **per local entry of the organisation**;
  - D-343 covers placement information only; no contact hand-over contract exists;
  - M-TDD-01: Communication never reads Membership.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) Organisation-led** | Organisation creates its person record (the local entry) → Identity issues R → Organisation stores contacts → Membership records the membership for R; per-row idempotent; no saga |
  | (b) Membership-led | Membership receives the rows and hands contacts to Organisation through a new contract |

- **Recommendation:** **(a)**. Each context writes only its own data, and it follows I-1's design. **This is an architecture decision; the design still needs its own review** (failure states, re-runs, privacy).
- **Urgency:** DECIDE BEFORE IMPLEMENTATION.
- **Unblocks:** the onboarding design; the D-354 (a) capability.

### DM-6: who holds `manage-claims` in release 1
- **Question:** which competence answers `manage-claims` (issuing claim codes to officers and members)?
- **Origin:** D-196 (accepted act kind, appended to the thin slice); not implemented.
- **Evidence:** D-196 says "the office or body the organisation's rules or a designation empower; rules silent → Undetermined until a competent body designates". S3-1d-2's designated-office pattern exists (designate-editor parts, D-361).
- **Options:**
  - **(a) An office designated by a resolution part** (like the editor);
  - (b) Any office the organisation's rules name (needs written rules, S3-2);
  - (c) The organ decides each issuance.
- **Recommendation:** **(a)**. It reuses the accepted pattern and is checkable now.
- **Urgency:** DECIDE BEFORE IMPLEMENTATION (of `manage-claims`).
- **Unblocks:** `manage-claims` for every officer **after the first** (see DM-10).

### DM-7: the organisation's time zone: source and changes
- **Question:** where does PL-13 get each organisation's time zone, and how are changes handled?
- **Origin:** D-239 (Organisation owns the calendar; Membership owns no time zone; the legacy `organisations.timezone` is forbidden); D-356 (bring PL-13 forward; no informal conversion).
- **Evidence:** no per-organisation time zone exists in any bounded context; Platform's record has none; `config/app.php` is UTC.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) Recorded at onboarding by an authorised act; a change takes effect from a stated day; history kept** | past days keep their mapping |
  | (b) Recorded once; never changed in release 1 | simple; a real change later needs a migration of meaning |
  | (c) A platform default with an override | risks silent wrong dates (D-356 forbids informal conversion) |

- **Recommendation:** **(a)**. Organisations rarely change time zone, but when they do, past dates must not move.
- **Urgency:** **MUST DECIDE NOW.**
- **Unblocks:** the PL-13 plan.

### DM-8: what "registration date" means
- **Question:** from which day does an organisation's root unit exist (D-276 "active from the organisation's registration"), so that PL-13 can deliver D-336's refusal of earlier days?
- **Origin:** D-276, D-336, D-356; "registration" is undefined (no field in Platform's record).
- **Evidence (corrected, C1):** the refusal applies to Governance's `UnitsAsAt`. It does **not** affect Membership's history or the first newsletter.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) The organisation's own founding date, from its founding evidence** | Governance can answer about the organisation's real past (e.g. offices recorded from evidence, D-148) |
  | (b) The day it joined PublicDigit (onboarding) | simple; anything earlier is refused, including Governance facts the registrar records "from evidence" with earlier dates |

- **Recommendation:** **(a)**, with the joining day recorded separately. Under (b), the registrar's evidence-based recording of current office holders appointed **before** joining would hit the refusal.
- **Urgency:** **MUST DECIDE NOW.**
- **Unblocks:** the PL-13 plan.

### DM-9 (confirmation): R1 scope
Root unit; members only (D-213 (1)); opt-out per series (D-151); no approval step (D-58); named capacities are R2 (D-351). **A confirmation, not a choice.** DECIDE BEFORE IMPLEMENTATION of R1.

### DM-10 (new): how the first officer is enabled
- **Question:** how does the first officer (registrar, editor, claims officer) of an organisation get bound so they can act?
- **Origin:** an implementation observation in this round (C2).
- **Evidence:**
  - `manage-claims` needs an authorised officer, who must already be bound (D-196);
  - the bootstrap claim for founding contacts is designed (I-TDD-02; D-178, D-195), excluded from `manage-claims` (D-196), **not built** (ID-10), and not authorised.
- **Options:**

  | Option | Effect |
  |---|---|
  | **(a) Build I-6 (bootstrap claims)** before CP-2 | the real path; an Identity slice of its own |
  | (b) For the development/test milestone only, bind the first officers by test fixture; I-6 before production | faster; the milestone then proves everything except the first officer's onboarding |

- **Recommendation:** **(a)** if CP-2 must be a real journey; (b) is acceptable for CP-1 only (CP-1 needs no signed-in editor).
- **Urgency:** DECIDE BEFORE IMPLEMENTATION (of the CP-2 journey).
- **Unblocks:** CP-2 with real authority.

## 4. Dependency graph

```
DM-7, DM-8 ─────────► PL-13 plan ─► PL-13 build ─────────────────────────┐
DM-4 ─► DM-1 ─► DM-2 ─► attestation act ─┐                                │
           ├► DM-3 ───────────────────────┼► onboarding (import) ─► D-354 (a)(b) ─► R1 ─► CP-1
           └► DM-5 ───────────────────────┘                                          │
DM-6 ─► manage-claims ─┐                                                             ▼
DM-10 ─► I-6 (or fixture) ─┴► officers bound ─────────────────────────────► CP-2 (send)
DM-9 (confirm) ─► R1
```

- **Independent of each other:** DM-7/DM-8; DM-4/DM-1/DM-2/DM-3/DM-5; DM-6/DM-10.
- **Blocks S3-1e:** none (S3-1e's admission part is off the path unless DM-1 = (c)).
- **Blocks Organisation:** DM-5, DM-7, DM-8.
- **Blocks R1:** DM-9; CP-2 also needs DM-6 and DM-10.

## 5. Minimum decision set

| Decision | Decide now? | Reason | Unblocked work |
|---|---|---|---|
| DM-7 | **yes** | PL-13 is the next bounded step (D-356) | PL-13 plan |
| DM-8 | **yes** | same | PL-13 plan |
| DM-4, DM-1 | soon (before the onboarding design) | the design can start after the PL-13 plan | onboarding design |
| DM-2, DM-3, DM-5 | before the onboarding implementation | — | — |
| DM-6, DM-10 | before the `manage-claims` and I-6 slices | — | — |
| DM-9 | before R1 | confirmation | — |

## 6. Requirements quality findings
1. **DM-8's framing in v2 was inaccurate** (C1). Corrected here.
2. **DM-6 was incomplete without DM-10** (C2).
3. **DM-3 carried a hidden assumption** (duplicate detection by personal data). It is now explicit: the organisation's own register key.
4. **DM-2 depends on DM-1.** If DM-1 ≠ (a), DM-2 lapses.
5. **DM-5 is an architecture decision**, not a business rule; its design needs its own review.
6. **DM-9 is not a decision**: all its parts are already decided.

## 7. First value increment: material risks

| Risk | Class |
|---|---|
| no first-officer path (DM-10) | MUST RESOLVE BEFORE IMPLEMENTATION (of CP-2) |
| an import without terms gives an empty audience (D-342, D-161) | MUST RESOLVE BEFORE CONSUMER (the onboarding guide must tell organisations) |
| K-7 and the send's τ (D-367) | before S3-2 (constraint recorded) |
| provider de-duplication [EXT] (D-210 (4)) | MUST RESOLVE BEFORE RELEASE |
| stuck scheduled executions block sends (MEM-06) | MUST RESOLVE BEFORE RELEASE |
| PostgreSQL suites not in CI | NON-BLOCKING (engineering) |

## 8. Deferred decisions
- the application journey (A-1, B-1, B-2, C-2, Q-207);
- placement questions (OQ-401-2, OQ-401-4: moot for root-only);
- S3-2 written rules;
- R2;
- the Forum.

## 9. Suggested next bounded step after the Principal's decisions
**Write the PL-13 EP-01 plan** (documents only), based on DM-7 and DM-8: the Organisation calendar, `localDateAt`, the `Day` origin and mapping, and the D-336 refusal. Then the Principal approves the plan and gives a separate implementation go.

## 10. Proposed Principal decision table (not recorded)

| DM | Question | Recommended option | Urgency | Unblocks |
|---|---|---|---|---|
| DM-7 | time-zone source and changes | (a) recorded at onboarding; changes from a day; history kept | **now** | PL-13 plan |
| DM-8 | registration date | (a) the organisation's own founding date; the joining day recorded separately | **now** | PL-13 plan |
| DM-4 | import = joining (D-160)? | (a) joining | soon | DM-1 |
| DM-1 | first entry route | (a) attested import; fallback (c) | soon | onboarding design |
| DM-2 | what attests a register | (a) an organ's resolution part | before implementation | attestation act |
| DM-3 | duplicates and bad rows | (a) per row; the organisation's register key; re-run safe | before implementation | import criteria |
| DM-5 | onboarding orchestration | (a) Organisation-led | before implementation | onboarding; D-354 (a) |
| DM-6 | `manage-claims` holder | (a) an office designated by a resolution part | before implementation | later officers |
| DM-10 | first officer | (a) build I-6 before CP-2; (b) fixture for CP-1 only | before CP-2 | CP-2 |
| DM-9 | R1 scope | confirm | before R1 | R1 |

**Traceability:** D-58, D-101, D-148, D-151, D-160, D-161, D-167, D-178, D-195, D-196, D-200, D-210, D-213, D-239, D-276, D-280, D-336, D-341 … D-346, D-351, D-354 … D-356, D-361, D-366 … D-368 · PBDIGIT-401, PBDIGIT-402 · I-TDD-02 · M-TDD-01 rev 4 · v2 candidate §19.
