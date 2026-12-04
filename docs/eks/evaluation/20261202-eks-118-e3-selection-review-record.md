# EKS-118 E-3 — Principal-led selection review: record

| Field | Value |
|---|---|
| **Authority** | the Principal's E-3 instruction (2026-12-02): E-3 only; mandatory stop after E-3 |
| **Package reviewed** | `docs/knowledge/portal/packages/organisation.yaml`, sha256 `082b0ec9302abde0b19460d79cd6793019386beb5a7c164fc1ecb7211b22b459` (commit `cae3e780a`), revision "1 (E-1 candidate)", status `discovery` |
| **Source commit** | `94467bcbf`; the decision record is unchanged between `94467bcbf` and the review baseline |
| **Roles** | the Principal performs the review and decides. The EKS session (the AI curator, not independent; it knew PBDIGIT-430) presents evidence, challenges its own curation, recommends, and records **only decisions actually given** |
| **Baseline verified (2026-12-02)** | hash matches; one commit on the file; 40 items, 29 critical; status `discovery`; E-2 68/68 VERBATIM recorded |
| **K-1** | unresolved and carried; Reading-B set {D-75}. E-3 does not decide it |

## 1. Decision table
Principal columns stay `PENDING` until the Principal decides. "Curator's original" is the E-1/E-2 draft; the curator's later recommendation is in §2.

| ID | Original marking | Operative clause (curator's original) | Principal's criticality decision | Principal's completeness decision | Reason / evidence | Required change |
|---|---|---|---|---|---|---|
| D-75 | critical | partial | **CRITICAL** | **PARTIAL, ACCEPTABLE** | two clauses from D-75's own row (l.670); XD-3 act, §2 (3) and C-1 … C-5 stay by reference | none |
| D-101 | critical | yes | **CRITICAL** | **YES** | ownership and non-disclosure sentences convey the rule, including "address as supplied"; D-101 decides the owner that D-75 defers to (INV-AFF-1) | none (metadata only) |
| D-102 | by reference | n/a | **CRITICAL** (by-reference review, 2026-12-03) | **YES** | the basis omitted three Organisation-facing constraints nothing delivers | promoted: three clauses (belonging; selection grants nothing; account creation creates no affiliation) |
| D-103 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 3** | the only route by which Organisation learns membership (CR-01 C1/C2) was omitted; CR-01 appeared nowhere in the package | add 'Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract …' (verbatim, own row l.843) |
| D-148 | critical | yes | **CRITICAL** | **PARTIAL → AMEND CLAUSE 1** | clause 1's "such entry" had no referent (curation defect) | clause 1 → 'The registrar records the organisation's current committees and office holders from evidence (e.g. the last congress or election minutes). Every such entry …' (verbatim, own row l.1002); clauses 2, 3 kept |
| D-179 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis holds: covered by D-354 clause 3 | none |
| D-233 | critical | yes | **CRITICAL** | **PARTIAL → ADD PUBLICATION SENTENCE AS CLAUSE 1** | "it" had no referent; `RoutedOrganisation` appeared nowhere in the package | new clause 1 'Platform publishes the organisation-routing contract: …' (verbatim, own row l.1629); existing clause becomes clause 2 |
| D-239 | critical | yes | **CRITICAL** | **PARTIAL → ADD PORT CLAUSE** | production ownership needs the port to be intelligible; port clause verbatim, D-239 row l.1677 only | add 'Membership defines and owns a consumer-side port `OrganisationCalendar`' |
| D-278 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis holds: plan approval; registrar delivered by D-148 | none |
| D-280 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 3** | the contract-test obligation binding S4's adapter (relied on by D-420) was omitted | add 'One contract test, run against the interim adapter and later against S4's, proves they agree; roots of two organisations never coincide.' (verbatim, own row l.1843) |
| D-288 | critical | yes | **CRITICAL** | **YES** | the production lock, its scope and who may lift it are conveyed; lock reaffirmed by D-454 | none to the extract (metadata); gap note G-1 corrected (batch 3 proposal (b)) |
| D-335 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis named the wrong covering items | exclusion basis corrected |
| D-339 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis was a non-sequitur; D-233 named | exclusion basis corrected |
| D-354 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 3** | D-102's exclusion basis claimed coverage of 'login address is Identity's' that no extract gave | add 'Unchanged: Identity owns and verifies only the login address (D-102); … D-113 …' (verbatim, own row l.2245); residual: the D-351 consequence |
| D-356 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | coverage by D-426 is narrower; stated as partial | exclusion basis corrected |
| D-369 | critical | yes | **CRITICAL** | **PARTIAL, ACCEPTED** | 'set by the owner or administrator' alone would invite a legacy-role check (D-160); D-377 carries the operational answer; history delivered only here | none to the extract (metadata); residual: 'set by …' and the 'Not decided' list |
| D-371 | critical | yes | **CRITICAL** | **PARTIAL → REPLACE CLAUSE 2** | the joining-date prohibition was delivered nowhere (D-370 outside scope); the platform-check clause is covered in general form by D-148 | clause 2 → 'the PublicDigit joining date is never used (D-370 unchanged on this point);' (verbatim, own row l.2334); residual: the three checks and the basis definitions |
| D-372 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 1** | 'the conflict' / 'declared conflict' presupposed an omitted duty to declare | new clause 1 'the registrar may record a defensible determination, and must declare known conflicting evidence.' (verbatim, own row l.2335); residual: the declaration form |
| D-373 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSES 1, 2** | the delivered clause bound only the software; the row also forbids a recorded determination from a period | clauses 1, 2: the period sentence and the registrar's evidence condition (verbatim, own row l.2336); residual: the 'Not decided' rule |
| D-374 | critical | yes | **CRITICAL** | **YES** | clause 1 contradicts PQ-3 directly | none to the extract (metadata); residual: the PQ-3 withdrawal |
| D-375 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis holds: technical bound, not a domain rule | none |
| D-376 | critical | partial | **CRITICAL** | **OPTION (b)** | clause 1 contradicted D-433 Q-1; clause 2 ambiguous next to D-433/D-381 | extract = ownership clause only; record the lost platform-contact/registrar-record protection as a limitation (D-369's row names D-193 R-B; its delivered clauses do not) |
| D-377 | critical | yes | **CRITICAL** | **PARTIAL → REPLACE CLAUSE 3 BY THE HEADLINE AS CLAUSE 1** | the prohibition named in the justification was in no clause | new clause 1 'EP-01 exposes no application command for changing the time-zone setting (plan v4.1 §4.1, §5):' (verbatim, own row l.2353); residual: the registrar reading and 'No administrator office … is defined' (in substance D-381 cl. 1, 2) |
| D-378 | critical | yes | **CRITICAL** | **ADD QUALIFIER** | the qualifier makes the restriction's temporary scope explicit; EP-01's current status is unknown and is recorded as such | add 'This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):'; keep the atomic-refusal clause |
| D-379 | critical | yes | **CRITICAL** | **PARTIAL → REPLACE CLAUSE 3 BY THE HEADLINE AS CLAUSE 1** | the conditions had no subject; 'when an authorised change exists' was lost | new clause 1 'A later time-zone setting, when an authorised change exists, is forward-only and reasoned (plan v4.1 §4.1):' (verbatim, own row l.2355); residual: 'a non-empty reason', 'never rewritten' (D-369 cl. 3) |
| D-381 | critical | yes | **CRITICAL** | **YES** | complete and self-contained | none (metadata only) |
| D-388 | critical | yes | **CRITICAL** | **PARTIAL, ACCEPTED** | all three clauses load-bearing (D-414 relies on clause 3) | none to the extract (metadata); residual: the refused/held-rows rule, 'ordinary Membership acts', the new-package/no-delta-import rule |
| D-389 | critical | yes | **CRITICAL** | **YES** | self-contained; the other contexts' ownership is delivered by D-75 cl. 1 and D-103 cl. 3 | none to the extract (metadata); residual: Identity/Membership ownership sentences, failure/recovery contract |
| D-391 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | safeguards (1)–(4) not accounted for | exclusion basis corrected |
| D-392 | critical | partial | **CRITICAL** | **PARTIAL, ACCEPTED** | ownership sentence and safeguards (3), (4) kept; the correspondence chain sentence and the rest stay by reference | none to the extract (metadata; residual list names the chain sentence) |
| D-408 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | the ratchet does not enforce 'no Domain type'; limitation stated | exclusion basis corrected |
| D-413 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 3** | 'never a matching key' was delivered by no extract | add 'Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).' (verbatim, own row l.2531) |
| D-416 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis holds: gate addressed by D-433 Q-1 (source) and D-452 | none |
| D-418 | critical | yes | **CRITICAL** | **PARTIAL → ADD CLAUSE 3** | the one existing reader of the clock was not named | add 'P2's `OrganisationClock` adapter reads it.' (verbatim, own row l.2548); residual: 'the same clock as Governance's knowledge boundary' |
| D-426 | critical | yes | **CRITICAL** | **PARTIAL → REPLACE CLAUSE 2 BY THE CONSUMER SENTENCE AS CLAUSE 1** | the rules had no subject; the only permitted route was omitted | new clause 1 'A consumer that needs "today" as a Governance `Day` … takes it as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`.' (verbatim, own row l.2649); residual: 'no UTC or server date', (2)–(4) |
| D-433 | critical | partial | **CRITICAL** | **AMEND CLAUSE 1** | clause 1's "this entry" had no referent (curation defect) | clause 1 replaced by the whole Q-5 passage "The founding registrar's local entry E … create a second one." (verbatim, own row); clauses 2, 3 kept |
| D-446 | critical | partial | **CRITICAL** | **PARTIAL, ACCEPTED** | Q-S3-1, Q-S3-7b, Q-S3-10 kept; Q-S3-7a recorded as a residual | none to the extract (metadata; residual list names Q-S3-7a) |
| D-447 | critical | yes | **CRITICAL** | **YES** | D-446 alone leaves the registrar-number question open (S3I-8); D-447 decides it | none |
| D-452 | critical | partial | **CRITICAL** | **AMEND CLAUSE 2** | the narrow override of D-356 and D-426 (1) was implicit (curation defect) | clause 2 replaced by the full scope sentence "It applies only to … never a fallback for `today()`." (verbatim, own row) |
| D-453 | by reference | n/a | **BY REFERENCE** (by-reference review, 2026-12-03) | n/a | basis holds: review disposition within D-452's scope | none |

### Known relevant decisions outside the approved scope (completeness challenge; the scope is not widened)
| ID | Route | Principal's disposition (Missing for E-6 / adequately handled) |
|---|---|---|
| D-414 | cited in D-413 and D-446 clauses | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-276 | cited in D-280 clause | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-251 | cited in D-288 clause | **ADEQUATELY HANDLED** (D-288 clause) (outside-scope decision, 2026-12-03) |
| D-254 | cited in D-288 clause | **ADEQUATELY HANDLED** (D-288 clause) (outside-scope decision, 2026-12-03) |
| D-164 | scope note A.5 | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-343 | scope note A.5 | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-370 | G-2 condition (6) | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-380 | G-2 condition (6) | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |
| D-420 | binds S4's future `UnitsAsAt` adapter through D-280's contract test; not cited by Organisation code at `2f552ac1a` (added by E-3 batch 3 decision (a), 2026-12-03; scope not widened) | **MISSING for E-6**, marked outside scope (outside-scope decision, 2026-12-03) |

## 2. Batches (curator's evidence and recommendations; Principal decisions recorded separately in §1)

### Batch 1 (2026-12-02): D-75, D-378, D-447, D-239, D-376 — curator's evidence and recommendations (no Principal decision yet)
| ID | Source (at `94467bcbf`) | Omitted operative content found | Curator's self-challenge | Curator's recommendation |
|---|---|---|---|---|
| D-75 | record l.670 (ARB; "Yes I accept XD-3"); act `2026-11-09-identity-xd3-arb-act.md` §2 | row: one canonical Person owned by Identity; names/contacts organisation-local (carried by D-101); separate acts for membership end, access removal, suspension, deletion; C-1 … C-5 bind every mechanism. Act §2 (3): "No ordinary business context may query that relationship" | critical is justified (ownership + prohibitions; Organisation stores R). Original "partial" stands | **retain critical**; completeness **partial, accept**; optionally **add a third clause**: "membership end, access removal, suspension and deletion are separate acts" (verbatim checked) |
| D-378 | record l.2354 | **the qualifier "This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):"**; "no correction workflow exists" | **original "yes" was wrong**: without the qualifier the delivered clauses read as a permanent invariant. Criticality is weak but defensible (a second recording path would be an incorrect action) | **retain critical**; completeness **partial → fix by adding the qualifier clause** (verbatim checked; 3 clauses) |
| D-447 | record l.2776 | none material | its constraint is conveyed by D-446's delivered Q-S3-10 clause ("at most one member number per record; it may be assigned once to a record that has none …"), which applies to every record including the registrar's; D-447 only prevents a misreading of Q-S3-6, which is not delivered | **change to by-reference**; exclusion basis: "conveyed by D-446 (Q-S3-10, delivered); it clarifies Q-S3-6 for the registrar's record" |
| D-239 | record l.1677 | Membership's port and prohibitions (Membership-directed); the fail-closed note | the production-implementation ownership is stated only here; D-369 and D-426 cite D-239 but do not state it | **retain critical**; completeness **yes** for the stated applicability |
| D-376 | record l.2352 | the ownership sentence ("the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`"); the opaque actor | **defect in the original curation:** clause 1 "no Organisation → Governance dependency is introduced" was delivered as a standing prohibition, but D-433 Q-1 later added a Governance published query used by an Organisation **Infrastructure** adapter; what stands is "Organisation's Domain and Application import nothing new", already delivered by D-433. Clause 2 can be misread next to D-381 (the registrar is the authority basis; a registrar *record* is not authority) | **retain critical**; completeness: current extract **misleading in clause 1 → amend**: replace clause 1 with the ownership clause (verbatim checked), keep clause 2, and correct the justification |

### Batch 1, refined (2026-12-02), on the Principal's evidence-refinement instruction — later curator assessment; the table above stays as the first assessment
**Audit of this record (before refinement):** 40 decision rows and 8 omission rows all `PENDING`; no Principal decision populated; package hash `082b0ec9…b459` and source `94467bcbf` cited; the package was not changed (hash re-checked). The commit of this record (`5b6255084`) is a review-record commit, not a package change or approval.

**Provenance check of every proposed clause** (substring of the row text at `94467bcbf`, `**` removed; the clause occurs in exactly one row):
| Proposed clause | Occurs only in |
|---|---|
| "membership end, access removal, suspension and deletion are separate acts" | D-75's own row, l.670 (not the XD-3 act) |
| "This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):" | D-378, l.2354 |
| "Membership defines and owns a consumer-side port `OrganisationCalendar`" | D-239, l.1677 |
| "the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`" | D-376, l.2352 |

**Corrections to the first assessment:**
- **D-447: by-reference recommendation WITHDRAWN.** Evidence: the S-3 implementation review (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-independent-implementation-review.md` l.19, finding S3I-8): "Q-S3-6 fixes only the state at adoption (no number). No decision forbids or allows a number later." D-446 alone left the question open; D-447 decided it. Now: **retain critical; completeness yes.**
- **D-239: first assessment "yes" was wrong.** The delivered clause "Organisation (S4) owns the production implementation, because it owns the organisation's own settings." has no referent: the port it implements is named only in the preceding line. Now: **retain critical; completeness partial → add "Membership defines and owns a consumer-side port `OrganisationCalendar`"** (2 clauses).
- **D-75: provenance clarified.** The optional third clause is from D-75's own row, not from the XD-3 act. The act's further content (§2 (3) "No ordinary business context may query that relationship"; C-1 … C-5) stays by reference and is not mixed into D-75's extract.
- **D-376: the retained clause 2 is ambiguous** next to D-433 Q-1 (Governance's query asks whether a PersonRef is the *recorded* founding registrar). Options are presented to the Principal; no recommendation is final.


### Batch 1 — PRINCIPAL DECISIONS (2026-12-02)
**Source:** the Principal relayed the Principal DDD Architect's "EKS-118 — Principal decisions for E-3 Batch 1" with "I follow the writing" (the Principal's standing form of adoption). Quoted, items 1–5:
> 1. D-75 — CRITICAL; completeness PARTIAL ACCEPTABLE. Retain the two clauses from D-75's own row. Keep the separate XD-3 act, §2(3), and C-1 to C-5 by reference. Do not mix their wording into D-75's extract.
> 2. D-378 — CRITICAL; ADD QUALIFIER. Retain the EP-01 restriction, including the qualifier that it is pending a correction or challenge procedure and is not a permanent domain invariant. Preserve the atomic-refusal requirement. Record that the current EP-01 status is unknown; do not infer that it remains active.
> 3. D-447 — CRITICAL; COMPLETENESS YES. Retain D-447 as a distinct critical decision. D-446 alone does not resolve the founding registrar number question, as evidenced by S3I-8.
> 4. D-239 — CRITICAL; ADD PORT CLAUSE. Retain the production implementation ownership clause and add the Membership-owned consumer-side `OrganisationCalendar` port clause. Before applying the change, verify and record that the proposed clause is verbatim from D-239's own source row.
> 5. D-376 — CRITICAL; OPTION (b). Remove the misleading no Organisation → Governance dependency clause from the extract. Retain only the ownership clause: the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`. Record the limitation that the explicit platform-contact/registrar-record protection is not included in this extract, and cross-reference the relevant D-369 material without overstating what its delivered clauses say.

**Verification required by decision 4 — done:** "Membership defines and owns a consumer-side port `OrganisationCalendar`" is a substring of D-239's row (l.1677 at `94467bcbf`, `**` removed) and occurs in no other row.
**Curator's factual note (not a decision):** the optional D-75 third clause was verified to be from D-75's own row (l.670); the decision not to add it stands.
**Package:** NOT changed. The proposed diff is shown to the Principal; it is applied only at the authorised point in E-3. Batch 2 waits for the Principal's explicit authorisation.

### Batch 1 — proposed package diff (NOT applied)
Generated from the E-1 generator with the five decisions applied; the result parses (29 critical) and EKS-110 gives **69/69 VERBATIM** against `94467bcbf`. The committed package is unchanged (`082b0ec9…`). Applied only at the authorised point in E-3.

```diff
@@ -3,7 +3,7 @@
-revision: 1 (E-1 candidate)
+revision: 2 (E-3 batch 1 decisions applied; proposed)
@@ -235,9 +235,10 @@
+  - text: Membership defines and owns a consumer-side port `OrganisationCalendar`
-  selection_basis: the ownership sentence; Membership's own prohibitions are left to the source. Selected by the AI curator (O-3); E-3 human selection
-    review pending
+  selection_basis: the port and its production-implementation ownership (E-3 decision 4; port clause verified verbatim from this row only); Membership's
+    own prohibitions are left to the source. Selected by the AI curator (O-3); E-3 human selection review pending
@@ -550,13 +551,15 @@
-  criticality_justification: Critical for its standing prohibitions. Its 'no class under app/ implements it' was the gate that D-416 kept and
-    that D-433 (Q-1) and D-452 then addressed (source-declared); the prohibitions below are not lifted by them.
-  extract:
-  - text: no Organisation → Governance dependency is introduced;
-  - text: no Platform account, platform contact or registrar record is treated as authority.
-  selection_basis: the two standing prohibitions; the EP-01 wiring text is left to the source because later rows changed it. Selected by the AI
-    curator (O-3); E-3 human selection review pending
+  criticality_justification: 'Critical: the authority to record calendar facts is an Organisation-owned application port. D-433 (Q-1) later added
+    a Governance published query used by an Organisation Infrastructure adapter implementing it; Organisation''s Domain and Application import
+    nothing new (delivered by D-433).'
+  extract:
+  - text: the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`
+  selection_basis: 'the ownership clause only (E-3 decision 5, option (b)). LIMITATION: the row''s protection ''no Platform account, platform
+    contact or registrar record is treated as authority'' is NOT delivered (read the source); D-369''s row also names D-193 R-B (platform contacts
+    carry no authority), but D-369''s delivered clauses do not state it. The EP-01 wiring text is left out because D-433 and D-452 changed it.
+    Selected by the AI curator (O-3); E-3 human selection review pending'
@@ -602,9 +605,10 @@
+  - text: 'This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):'
-  selection_basis: the restriction and how it is guaranteed; the label '(U-3)' precedes the first clause. Selected by the AI curator (O-3); E-3
-    human selection review pending
+  selection_basis: the restriction, its EP-01 scope qualifier and how it is guaranteed (E-3 decision 2). EP-01's current status is unknown; the
+    rule is not presented as permanent. Selected by the AI curator (O-3); E-3 human selection review pending
```

### Batch 1 — final audit and CORRECTED proposed diff (supersedes the proposed diff above; NOT applied)
On the Principal's "E-3 Batch 1 final audit and proposed-diff correction" instruction. Decisions unchanged (recorded in `ec1ec2348`; the instruction's "f1d4afa28" is the refined-evidence commit that preceded them).

**Corrections:** (1) the selection metadata of all five batch-1 items now states separately: original selection by the AI curator (O-3); E-3 Principal selection decision recorded (batch 1); overall E-3 in progress; status `discovery` until E-3 completion. Items not yet reviewed keep "E-3 human selection review pending". The facts are carried in the existing `selection_basis` field (the contract defines no review field; none invented). (2) D-376's justification now separates Domain/Application imports, the Infrastructure adapter, Governance's published query, the authority to record, and a stored record not being authority.

**Verification:** same 40 ids; 29 critical; revision 2; status discovery; parses; **EKS-110 69/69 VERBATIM** at `94467bcbf`; D-75 and D-447 extracts unchanged (metadata only); D-239 both clauses; D-376 ownership clause only; D-378 qualifier and atomic refusal; only the five batch-1 items differ. Committed package sha256 unchanged: `082b0ec9302abde0b19460d79cd6793019386beb5a7c164fc1ecb7211b22b459`. **Record audit:** 5 decided rows, 35 PENDING, 8 omissions PENDING; K-1 unresolved; no E-3 completion or E-4 authority claimed.

```diff
@@ -3,7 +3,7 @@
-revision: 1 (E-1 candidate)
+revision: 2 (E-3 batch 1 decisions applied; proposed)
@@ -61,8 +61,9 @@
-  selection_basis: the two clauses carrying the ownership rule and the two prohibitions; the label 'ARB.' and 'XD-3 Identity act:' precede them
-    in the row. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'the two clauses carrying the ownership rule and the two prohibitions; the label ''ARB.'' and ''XD-3 Identity act:'' precede
+    them in the row. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 1, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
@@ -235,9 +236,12 @@
+  - text: Membership defines and owns a consumer-side port `OrganisationCalendar`
-  selection_basis: the ownership sentence; Membership's own prohibitions are left to the source. Selected by the AI curator (O-3); E-3 human selection
-    review pending
+  selection_basis: 'the port and its production-implementation ownership (E-3 decision 4; port clause verified verbatim from this row only); Membership''s
+    own prohibitions are left to the source. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item
+    (batch 1, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package
+    status stays discovery until E-3 completion'
@@ -550,13 +554,18 @@
-  criticality_justification: Critical for its standing prohibitions. Its 'no class under app/ implements it' was the gate that D-416 kept and
-    that D-433 (Q-1) and D-452 then addressed (source-declared); the prohibitions below are not lifted by them.
-  extract:
-  - text: no Organisation → Governance dependency is introduced;
-  - text: no Platform account, platform contact or registrar record is treated as authority.
-  selection_basis: the two standing prohibitions; the EP-01 wiring text is left to the source because later rows changed it. Selected by the AI
-    curator (O-3); E-3 human selection review pending
+  criticality_justification: 'Critical: the authority to record calendar facts is an Organisation-owned application port. Keep five things apart:
+    (1) Organisation''s Domain and Application import nothing new (delivered by D-433); (2) an Organisation Infrastructure adapter implements
+    the port (D-433 Q-1, D-452); (3) that adapter uses Governance''s published FoundingRegistrarQuery (D-433 Q-1); (4) the authority to record
+    comes from the organisation''s founding decision through the founding registrar (D-148, D-381); (5) a stored record (account, contact or registrar
+    entry) is not itself authority (this row; not delivered, see selection_basis).'
+  extract:
+  - text: the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`
+  selection_basis: 'the ownership clause only (E-3 decision 5, option (b)). LIMITATION: the row''s protection ''no Platform account, platform
+    contact or registrar record is treated as authority'' is NOT delivered (read the source); D-369''s row also names D-193 R-B (platform contacts
+    carry no authority), but D-369''s delivered clauses do not state it. The EP-01 wiring text is left out because D-433 and D-452 changed it.
+    Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 1, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
@@ -602,9 +611,12 @@
+  - text: 'This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):'
-  selection_basis: the restriction and how it is guaranteed; the label '(U-3)' precedes the first clause. Selected by the AI curator (O-3); E-3
-    human selection review pending
+  selection_basis: 'the restriction, its EP-01 scope qualifier and how it is guaranteed (E-3 decision 2). EP-01''s current status is unknown;
+    the rule is not presented as permanent. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item
+    (batch 1, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package
+    status stays discovery until E-3 completion'
@@ -930,7 +942,9 @@
-  selection_basis: the clarification itself. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'the clarification itself. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item
+    (batch 1, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package
+    status stays discovery until E-3 completion'
```

### Batch 1 — PRINCIPAL CONFIRMATION (2026-12-02)
The Principal, verbatim: **"Batch 1 diff confirmed · proceed to batch 2"**. The corrected batch-1 diff (saved above, `3bdde00b3`; re-verified: identical on regeneration, 69/69 VERBATIM, package `082b0ec9…` unchanged) is confirmed for application **at E-3 completion**, together with later batches. Not applied now.

### Batch 2 (2026-12-02): D-392, D-433, D-446, D-452, D-101 — curator's evidence and recommendations (Principal decisions PENDING)
All source text at `94467bcbf`. Every proposed clause verified verbatim and found in its own row only.

| ID | Source | Delivered now | Omitted operative content | Curator's self-challenge | Criticality rec. | Completeness rec. |
|---|---|---|---|---|---|---|
| D-101 | l.831 | ownership sentence; non-disclosure sentence | sign-in discovery left to Identity (D-102's domain); INV-AFF-1's stricter wording not adopted; "Settles address ownership … Membership does not own it"; D-79/D-80 unchanged | the delivered ownership sentence already names "address as supplied" in Organisation's profile, so address ownership is conveyed. Relation to D-75: D-75 says names and contacts are organisation-local "owner per INV-AFF-1"; D-101 decides that owner (the organisation). Not automatically complete because D-75 is | retain critical | **yes** |
| D-392 | l.2424 | ownership sentence; safeguards (3), (4) | the correspondence chain sentence; the "is not" list (global id, PersonRef, Membership id, matching key, merge authority); safeguards (1), (2), (5) … (10); "Not decided" (later: D-413 uniqueness, D-446 shape) | (1) org-local: in the ownership clause; (2) decided by D-413 (delivered); (5) by D-75; (6) partly by D-103; (7) by D-388; the "is not" list is split by line breaks and cannot be one clause; its core ("never … identity") is in D-413's clause. The chain sentence is the strongest omitted item | retain critical | **partial, acceptable**; option: replace safeguard (3) by the chain sentence (verified) — curator prefers keeping (3) (merging is the bigger risk) |
| D-433 | l.2692 | "S-3 must adopt this entry rather than create a second one."; "Organisation's Domain and Application import nothing new (D-376)."; "The bootstrap binding is never cited as authority (D-391 (5))." | Q-5's first sentences (what "this entry" is; idempotency; no name; `.test` address never stored); Q-6 (registrar's Governance PersonRef is Identity's R); Q-4; Q-8 gates; the rest of Q-1 (published query, Infrastructure adapter, ActorId at the HTTP edge); authorisations | **defect in the original curation (like D-239):** clause 1's "this entry" has no referent in the extract | retain critical | **partial → amend clause 1** to the whole Q-5 text from "The founding registrar's local entry E …" to "… create a second one." (verified, one contiguous passage); keep clauses 2 and 3 (clause 3 carries D-391's coverage) |
| D-446 | l.2770 | Q-S3-1 (number shape), Q-S3-7b (synthetic data only), Q-S3-10 (assign once) | approval; Q-S3-2; Q-S3-3 (TC-8 fields, no postal address); Q-S3-4 (stores R; covered by D-75); Q-S3-5 (port + adapter as D-389's published ports); Q-S3-6; **Q-S3-7a (contact e-mail replaced in place; old address not kept)**; Q-S3-9 (caller tripwire "until S-5": slice-bound, status unknown); Q-S3-11; "Not authorised" list | enduring vs slice-specific: Q-S3-9 and the "Not authorised" list are slice-bound (residuals). Q-S3-7a is an enduring data rule whose omission could lead a developer to keep a contact history, against the pending retention decision; it is the strongest omitted candidate | retain critical | **partial, acceptable**; option: replace Q-S3-1 by Q-S3-7a (verified). Curator keeps Q-S3-1 (the shape governs import matching) and records Q-S3-7a as a residual |
| D-452 | l.2806 | Q-E2 exception; "not a precedent … never a fallback for `today()`."; D-S2 (a) failures propagate | Q-E1; Q-E3 (covered by D-381); Q-E4 tripwire; Q-E5 (query closes the knowledge boundary first; inside a transaction → `LogicException` propagates); D-S1 (Governance-side); D-S2 (b) tenant mismatch propagates; the query stays bool; authorisation; "Not authorised" list | **the override relationship is implicit:** the row says the exception "narrowly overrides D-356 and D-426 (1) … for that check alone", but the extract omits it, while D-426's delivered clause says "no other conversion". **Bias note:** D-S2 (a) names `ZoneRulesUnusable`, close to the evaluation task (PBDIGIT-430); it is kept on context-wide grounds (failure handling in every calendar adapter) | retain critical | **partial → amend clause 2** to the full scope sentence "It applies only to the founding-registrar calendar-authority check, for both calendar acts; it narrowly overrides D-356 and D-426 (1) … never a fallback for `today()`." (verified) |

### Batch 2 — PRINCIPAL DECISIONS (2026-12-02)
**The Principal, verbatim:**
> D-101 critical, yes · D-392 critical, partial accepted · D-433 critical, amend clause 1 · D-446 critical, partial accepted · D-452 critical, amend clause 2

Each decision takes the curator's recommendation for that item as set out in the Batch 2 table above; no option (swap) was chosen for D-392 or D-446.

| ID | Criticality | Completeness | Change implied |
|---|---|---|---|
| D-101 | critical | yes | metadata only |
| D-392 | critical | partial, accepted | metadata only; extract unchanged |
| D-433 | critical | amend clause 1 | clause 1 → the whole Q-5 passage |
| D-446 | critical | partial, accepted | metadata only; extract unchanged |
| D-452 | critical | amend clause 2 | clause 2 → the full scope sentence with the explicit override |

**Curator additions, disclosed for confirmation (not decided by the Principal):** the package's `residuals` list did not name two omitted items that the Batch 2 evidence identified as the strongest omissions. The proposed diff adds them, so the accepted partials are honest about what is delivered by reference only: D-392 "the correspondence chain sentence"; D-446 "Q-S3-7a (a contact e-mail is replaced in place; the old address is not kept)". For D-446 this is what the recommendation said ("records Q-S3-7a as a residual"); for D-392 it is a curator addition. Both are in the diff below and stand or fall with the Principal's confirmation.

**Package:** NOT changed. The Batch 2 proposed diff is applied only at E-3 completion, together with the confirmed Batch 1 diff.

### Batch 2 — proposed package diff, on top of the confirmed Batch 1 proposal (NOT applied)
Generated by the E-3 generator extended with the five Batch 2 decisions (`gen_org_package_e3_b2.py`, scratchpad); the diff is between the Batch 1 proposal (regenerated by the unchanged Batch 1 generator) and the Batch 1 + 2 proposal.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 2 (E-3 batch 1 decisions applied; proposed)
+revision: 3 (E-3 batches 1 and 2 decisions applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -90,8 +90,9 @@
       Guest, voter) and its own record of each person (the organisation-local person profile: name, contact details, address as supplied, with
       its components and resolution).'
   - text: They are kept within that organisation and never disclosed to another organisation (XD-3 §2 items 3 to 5).
-  selection_basis: the ownership sentence and the non-disclosure sentence; the sign-in mechanism text is left to the source. Selected by the AI
-    curator (O-3); E-3 human selection review pending
+  selection_basis: 'the ownership sentence and the non-disclosure sentence; the sign-in mechanism text is left to the source. Original selection:
+    the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-102
   kind: ownership or authority rule (Identity)
   applicability: Identity's responsibilities; read when Organisation code touches login, accounts or permissions
@@ -757,8 +758,9 @@
       context.
   - text: (3) a member number alone never triggers automatic merging of people;
   - text: (4) missing, ambiguous, conflicting or unreliable correspondence is Held for human resolution (D-388);
-  selection_basis: the ownership sentence and two safeguards; the 'is not' list is a residual. Selected by the AI curator (O-3); E-3 human selection
-    review pending
+  selection_basis: 'the ownership sentence and two safeguards; the ''is not'' list is a residual. Original selection: the AI curator (O-3). E-3
+    Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-408
   kind: prohibition (Governance published language)
   applicability: importing Governance answer types
@@ -887,11 +889,15 @@
   criticality_justification: 'Critical: S-3 adopts the registrar''s entry rather than creating a second; Organisation''s Domain and Application
     import nothing new; the bootstrap binding is never cited as authority.'
   extract:
-  - text: S-3 must adopt this entry rather than create a second one.
+  - text: The founding registrar's local entry E is the fixed, opaque `founding:registrar`, and `IssueReference(O, E)` is idempotent. No name
+      is stored in this slice. The `.test` address is used only to deliver the code and is never stored (D-166, B2). S-3 must adopt this entry
+      rather than create a second one.
   - text: Organisation's Domain and Application import nothing new (D-376).
   - text: The bootstrap binding is never cited as authority (D-391 (5)).
-  selection_basis: three standing constraints from Q-5 and Q-1; the approval and slice authorisations are residuals. Selected by the AI curator
-    (O-3); E-3 human selection review pending
+  selection_basis: 'Q-5''s entry rule in full (clause 1 amended by E-3 batch 2 so that ''this entry'' has its referent; verified verbatim from
+    this row only), and two standing constraints from Q-1; the approval and slice authorisations are residuals. Original selection: the AI curator
+    (O-3). E-3 Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-446
   kind: ownership or authority rule; invariant; scope rule
   applicability: Organisation's person record (S-3)
@@ -917,8 +923,9 @@
       data, accounting for the append-only tables.
   - text: (Q-S3-10 a) at most one member number per record; it may be assigned once to a record that has none (if never held by another record)
       and then never changes or is removed.
-  selection_basis: three answers that constrain code; the approval, Q-S3-9 tripwire and 'Not authorised' list are residuals. Selected by the AI
-    curator (O-3); E-3 human selection review pending
+  selection_basis: 'three answers that constrain code; the approval, Q-S3-9 tripwire and ''Not authorised'' list are residuals. Original selection:
+    the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-447
   kind: clarification of an invariant
   applicability: the founding registrar's person record
@@ -968,11 +975,15 @@
   extract:
   - text: 'Q-E2 = (a), a named single-purpose exception: the authority day is the calendar date of `$at` in `Etc/GMT+12` (UTC−12), computed only
       through `ZoneRules::localDateOf` and converted with `GovernanceDays::dayOf`.'
-  - text: not a precedent for any other Organisation feature and never a fallback for `today()`.
+  - text: It applies only to the founding-registrar calendar-authority check, for both calendar acts; it narrowly overrides D-356 and D-426 (1)
+      (and D-239 only as the basis D-426 (1) cites) for that check alone; no hand-written conversion; not a precedent for any other Organisation
+      feature and never a fallback for `today()`.
   - text: 'D-S2 (a) = (i): operational failures — store failures and the adapter''s `ZoneRulesUnusable` — propagate; they are never converted
       to `false` or `true`.'
-  selection_basis: the exception, its limit and the failure rule; the approval and other answers are residuals. Selected by the AI curator (O-3);
-    E-3 human selection review pending
+  selection_basis: 'the exception, its full scope sentence including the explicit narrow override of D-356 and D-426 (1) (clause 2 amended by
+    E-3 batch 2; verified verbatim from this row only), and the failure rule; the approval and other answers are residuals. Original selection:
+    the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-453
   kind: review disposition
   applicability: S-6e review findings
@@ -1045,9 +1056,10 @@
 - 'D-233: routing details (D-2 … D-4) and its Stage-B condition'
 - 'D-381: ''In P1 this gives CalendarAuthority''s question its meaning only'' (later rows, D-433 and D-452, built the check)'
 - 'D-388: the outcome list and ''How correspondence is recognised is not decided here'''
-- 'D-392: the ''is not'' list and safeguards (1), (2), (5) … (10)'
+- 'D-392: the correspondence chain sentence, the ''is not'' list and safeguards (1), (2), (5) … (10)'
 - 'D-433: Q-4, Q-6 … Q-8 and the slice authorisations'
-- 'D-446: Q-S3-2 … Q-S3-6, Q-S3-9 (caller tripwire), Q-S3-11 and the ''Not authorised'' list'
+- 'D-446: Q-S3-2 … Q-S3-6, Q-S3-7a (a contact e-mail is replaced in place; the old address is not kept), Q-S3-9 (caller tripwire), Q-S3-11 and
+  the ''Not authorised'' list'
 - 'D-452: Q-E1, Q-E3 … Q-E5, D-S1, D-S2 (b) and the implementation authorisation'
 residuals_note: residuals are binding content delivered by reference only; the list is non-exhaustive
 curation_note: Curated by the EKS session (AI curator, O-3) on 2026-12-02 under G-2 (E-1). The curator knew the evaluation task (PBDIGIT-430,
```

**Verification (executed 2026-12-02):** `parse_package` accepts both proposals; **EKS-110 `verify_extracts`: 69/69 VERBATIM** at `94467bcbf` for the Batch 1 + 2 proposal (and 69/69 for the regenerated Batch 1 proposal). Same 40 ids; 29 critical; no criticality flag changed. Extracts changed relative to the Batch 1 proposal: **D-433 and D-452 only**; D-75, D-239, D-376, D-378, D-447 (Batch 1) unchanged; D-101, D-392, D-446 metadata only. The new clauses were each found in their own row only (D-433 l.2692, D-452 l.2806). The proposal also delivers through the briefing CLI (outcome `briefing`, exit 0; probe observations in the scratchpad). Committed package sha256 unchanged: `082b0ec9302abde0b19460d79cd6793019386beb5a7c164fc1ecb7211b22b459`. **Record audit:** 10 decided rows, 30 PENDING, 8 omissions PENDING; K-1 unresolved; status `discovery`; no E-3 completion or E-4 authority claimed.

**Next:** the Principal confirms (or corrects) the Batch 2 diff, including the two disclosed residual additions; then Batch 3.

### Batch 2 — PRINCIPAL CONFIRMATION (2026-12-02)
The Principal, verbatim: **"Batch 2 diff confirmed (with the two residual additions) · proceed to batch 3"**. The Batch 2 diff saved above (`2397e47af`; 69/69 VERBATIM; package `082b0ec9…` unchanged), including the D-392 and D-446 residual additions, is confirmed for application **at E-3 completion**, together with Batch 1 and later batches. Not applied now.

### Batch 3 (2026-12-02): D-103, D-148, D-233, D-280, D-288 — curator's evidence and recommendations (Principal decisions PENDING)
All source text at `94467bcbf`. Every proposed clause verified verbatim (`**` removed) and found in its own row only. "Later rows" lists rows citing the item; only those bearing on the item's standing content are discussed.

| ID | Source | Delivered now (original: critical, yes) | Omitted operative content | Later rows | Curator's self-challenge | Criticality rec. | Completeness rec. |
|---|---|---|---|---|---|---|---|
| D-103 | l.843 | the headline rule; "An organisation cannot make a person a formal member by recording an affiliation." | **how Organisation learns membership:** "Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77)."; "One source of membership truth." | D-104 (access is separate), D-129 (archiving counts the reflected capacity), D-143 (glossary) — none changes D-103 | **original "yes" was too generous:** clause 2 largely restates clause 1, while the actionable part (the only route is CR-01 C1/C2) is omitted; CR-01 appears nowhere in the package | retain critical (a second source of membership truth is an incorrect action) | **partial → add clause 3** (the CR-01 sentence above; verified) |
| D-148 | l.1002 | "Every such entry is marked … can be challenged."; the platform's limit; the source of the registrar's authority | joining submits statutes and a decision naming a registrar (headline); **"The registrar records the organisation's current committees and office holders from evidence (e.g. the last congress or election minutes)."** | cited by 22 rows; D-371 (established existence recorded from evidence), D-384 and D-414 (import rows, correspondence decisions recorded from evidence), D-391 (3), D-427 (bootstrap claim confers no authority) apply the same rule; none changes it | **referent defect (as D-433):** clause 1's "such entry" refers to the omitted sentence | retain critical | **partial → amend clause 1** to the contiguous passage "The registrar records the organisation's current committees and office holders from evidence (e.g. the last congress or election minutes). Every such entry is marked "recorded from evidence" and can be challenged." (verified); clauses 2, 3 kept |
| D-233 | l.1629 | "Organisation-owned contexts consume it through their own Infrastructure adapters only. Platform depends on no business context." | **what "it" is:** "Platform publishes the organisation-routing contract: `RoutedOrganisation` (application level, Laravel-free) and `RoutedOrganisationConnection` (… explicitly allowlisted)."; Membership's Domain/Application never see `Connection` (Membership-specific); D-2 … D-4 (Membership routing, C2 check order, tests); Stage-B condition | D-339 (eligibility re-checked per request/job; D-233 unchanged) | **referent defect:** "it" has no referent in the extract; RoutedOrganisation appears nowhere in the package. D-3's "No organisation context answers `CROSS_ORGANISATION`" was considered: it belongs to C2's check order (Membership), so it stays a residual | retain critical (layering) | **partial → add the publication sentence as clause 1** (verified), so the extract reads publication → consumption; the existing clause becomes clause 2 |
| D-280 | l.1843 | the derivation of `rootUnitId`; "Organisation S4 creates its root unit with exactly that id (no temporary id, no remapping)." | the interim `UnitsAsAt` adapter returns it; **"One contract test, run against the interim adapter and later against S4's, proves they agree; roots of two organisations never coincide."** | D-336 (preserves D-280 unchanged; defers the pre-registration restriction until S4 supplies the calendar); **D-420** (two-phase `UnitsAsAt`; "Binds S4's adapter through … D-280's single contract test") | original "yes" omits the test obligation that binds S4's adapter, which D-420 later relies on. **D-420 is outside the approved scope** (not cited by Organisation code at `2f552ac1a`) but binds Organisation S4's future adapter | retain critical | **partial → add clause 3** (the contract-test sentence; verified). **Also proposed:** record D-420 as a 9th outside-scope completeness row (PENDING; scope not widened) |
| D-288 | l.1887 | "Production migrations remain locked."; "no production migration and no production deployment;"; "the Human Arb Chief alone decides the later signing (D-251, D-254)." | (A) the PBDIGIT-359 control accepted; the manifest stays unsigned and its placeholders are not an approval; readiness review of 42 migrations; legacy assessment; no signing key; no production database marked | D-289 ("D-288 stands … production migrations stay locked"); D-431, D-432, D-434 (four independent locks, with D-428); **D-454 "Production remains locked (D-288)"**; D-457, D-468, D-471 keep production migration and deployment unauthorised | the extract is adequate (clause 2's ";" shows it is a list item, but it reads correctly). **A package-level inaccuracy found:** gap G-1's note lists "D-288's lock" as a status that may have been lifted and is "not recorded"; at the source commit the lock is **recorded as still in force** (D-454, latest reaffirmation; nothing later lifts it) | retain critical (C-1 (b): L1 instructions do not state the production lock) | **yes**. **Separately proposed:** correct the G-1 example: drop D-288 from the "status unknown" list, or state "D-288's lock: reaffirmed by D-454 at the source commit" |

**Curator's tally for Batch 3:** of five items originally marked "yes", the curator now recommends four extract changes (D-103 add, D-148 amend, D-233 add, D-280 add) and two further proposals outside the extracts (D-420 completeness row; G-1 note correction). Two are referent defects of the same kind as D-433 and D-239. **The pattern is now 9 extract defects in 15 items reviewed** (Batch 1: D-239, D-376, D-378; Batch 2: D-433, D-452; Batch 3: D-103, D-148, D-233, D-280), plus the G-1 note; the curator's E-1 "yes" judgements should not be relied on for the remaining 14 critical items without the same scrutiny.

**Package:** NOT changed. Batch 3 decisions PENDING.

### Batch 3 — PRINCIPAL DECISIONS (2026-12-03)
**The Principal, verbatim** (answer to the E-3 Batch 3 question, which set out the five recommendations and proposals (a) and (b)): **"Approve all (Recommended)"**.

Each decision takes the curator's recommendation for that item as set out in the Batch 3 table above.

| ID | Criticality | Completeness | Change implied |
|---|---|---|---|
| D-103 | critical | partial → add clause 3 | the CR-01 sentence added |
| D-148 | critical | partial → amend clause 1 | clause 1 → the contiguous registrar-recording passage |
| D-233 | critical | partial → add clause 1 | the publication sentence added before the existing clause |
| D-280 | critical | partial → add clause 3 | the contract-test sentence added |
| D-288 | critical | yes | metadata only; extract unchanged |

**Proposals decided:** (a) D-420 recorded as a 9th row in "Known relevant decisions outside the approved scope" (disposition PENDING; the scope is not widened); (b) gap G-1's text corrected: D-288's lock is recorded as still in force (D-454), D-288 removed from the "status not recorded" examples.

**Curator addition, disclosed for confirmation (not decided by the Principal):** the package's `criticality_depends_on` entry "Status unknown (G-1)" repeats the same inaccurate example ("e.g. D-288's lock"). The proposed diff corrects it in the same way as G-1, so the package does not contradict itself. It stands or falls with the Principal's confirmation.

**Source baseline note (checked 2026-12-03):** the decision record has moved from `94467bcbf` to HEAD by 21 new rows (D-473 … D-493) and the "Next free" line; no existing row changed. None of the 21 rows cites any of the 40 in-scope decisions (or D-420); several restate that production remains unauthorised, and none lifts D-288's lock. The Batch 3 evidence therefore stands. **Recommendation:** re-pin `reviewed_at_commit` and re-verify all extracts at E-3 completion. **Observation for E-6 (scope not widened):** D-457 … D-493, which govern Session A's current Organisation work (S-5 import), are outside the 40-row scope.

**Package:** NOT changed (`082b0ec9…`). The Batch 3 proposed diff is applied only at E-3 completion, together with the confirmed Batch 1 and Batch 2 diffs.

### Batch 3 — proposed package diff, on top of the confirmed Batch 1 + 2 proposal (NOT applied)
Generated by the Batch 2 generator extended with the Batch 3 decisions (`gen_b3.py`, scratchpad); the Batch 1 + 2 proposal was regenerated by the unchanged Batch 2 generator and is byte-identical to the saved one. The diff is between the Batch 1 + 2 proposal and the Batch 1 + 2 + 3 proposal.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 3 (E-3 batches 1 and 2 decisions applied; proposed)
+revision: 4 (E-3 batches 1 to 3 decisions applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -28,8 +28,8 @@
   line govern; only ARB-marked rows and rows covered by a ratification act carry a ratified basis) the critical set is {D-75}: no other in-scope
   row is ARB-marked, and no ratification act covering one was found (checked 2026-12-02: ratification documents and the ARB rulings log). If K-1
   is decided as Reading B, the critical set must be re-derived (trigger (b))'
-- 'Status unknown (G-1): rows whose gates or restrictions may have been executed or lifted since (e.g. D-288''s lock, D-371''s production gate,
-  D-378''s EP-01 restriction) stay critical because their status is not recorded'
+- 'Status unknown (G-1): rows whose gates or restrictions may have been executed or lifted since (e.g. D-371''s production gate, D-378''s EP-01
+  restriction) stay critical because their status is not recorded; D-288''s lock is recorded as still in force (D-454)'
 consumer_contract: 'contract v1 §2.4: rely on references resolving at reviewed_at_commit and verbatim extracts; do not assume completeness, currency
   after reviewed_at_commit, that an extract replaces its source, that an extract is interpreted correctly by being present, or that excluded decisions
   do not apply'
@@ -145,7 +145,12 @@
   extract:
   - text: The affiliation capacity "Member" reflects Membership's facts; it never establishes membership.
   - text: An organisation cannot make a person a formal member by recording an affiliation.
-  selection_basis: the rule and its prohibition. Selected by the AI curator (O-3); E-3 human selection review pending
+  - text: Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01
+      contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77).
+  selection_basis: 'the rule, its prohibition and the only route by which Organisation learns membership (CR-01 C1/C2; clause 3 added by E-3 batch
+    3; verified verbatim from this row only). Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item
+    (batch 3, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package
+    status stays discovery until E-3 completion'
 - id: D-148
   kind: ownership or authority rule
   applicability: anything the founding registrar records (committees, office holders, calendar facts)
@@ -166,11 +171,14 @@
   criticality_justification: 'Critical: the authority basis of registrar recording and the ''creates no authority'' rule; D-371, D-372, D-381
     build on it.'
   extract:
-  - text: Every such entry is marked "recorded from evidence" and can be challenged.
+  - text: The registrar records the organisation's current committees and office holders from evidence (e.g. the last congress or election minutes).
+      Every such entry is marked "recorded from evidence" and can be challenged.
   - text: The platform only checks that the documents exist; it creates no authority (D-1a).
   - text: The registrar's recording authority comes from the organisation's decision (V-59), and recording is not deciding (G-6).
-  selection_basis: the challengeability, the platform's limit, and the source of the registrar's authority. Selected by the AI curator (O-3);
-    E-3 human selection review pending
+  selection_basis: 'what the registrar records and its challengeability (clause 1 amended by E-3 batch 3 so that ''such entry'' has its referent;
+    verified verbatim from this row only), the platform''s limit, and the source of the registrar''s authority. Original selection: the AI curator
+    (O-3). E-3 Principal selection decision RECORDED for this item (batch 3, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-179
   kind: prohibition (Identity)
   applicability: messages sent to an account's login address
@@ -213,9 +221,13 @@
   criticality_justification: 'Critical: Organisation consumes Platform''s routing contract only through its own Infrastructure adapters; omission
     risks a layering defect (Domain/Application seeing Laravel or Platform internals).'
   extract:
+  - text: 'Platform publishes the organisation-routing contract: `RoutedOrganisation` (application level, Laravel-free) and `RoutedOrganisationConnection`
+      (infrastructure level, a narrowly scoped published integration contract, explicitly allowlisted).'
   - text: Organisation-owned contexts consume it through their own Infrastructure adapters only. Platform depends on no business context.
-  selection_basis: the consumer rule for Organisation-owned contexts; the routing details (D-2 … D-4) are residuals. Selected by the AI curator
-    (O-3); E-3 human selection review pending
+  selection_basis: 'the published routing contract (clause 1 added by E-3 batch 3 so that ''it'' has its referent; verified verbatim from this
+    row only) and the consumer rule for Organisation-owned contexts; the routing details (D-2 … D-4) are residuals. Original selection: the AI
+    curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 3, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-239
   kind: ownership or authority rule
   applicability: the production implementation of the organisation calendar
@@ -285,7 +297,11 @@
   - text: 'The root unit''s identity (D-276) is derived from the organisation: `rootUnitId = UUID v5(fixed PublicDigit namespace, organisation
       id)`.'
   - text: Organisation S4 creates its root unit with exactly that id (no temporary id, no remapping).
-  selection_basis: the derivation and Organisation's obligation. Selected by the AI curator (O-3); E-3 human selection review pending
+  - text: One contract test, run against the interim adapter and later against S4's, proves they agree; roots of two organisations never coincide.
+  selection_basis: 'the derivation, Organisation''s obligation and the contract test that binds S4''s adapter (clause 3 added by E-3 batch 3;
+    D-420 relies on it; verified verbatim from this row only). Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED
+    for this item (batch 3, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress;
+    package status stays discovery until E-3 completion'
 - id: D-288
   kind: freeze
   applicability: any Organisation change that adds or alters database migrations
@@ -309,7 +325,9 @@
   - text: Production migrations remain locked.
   - text: no production migration and no production deployment;
   - text: the Human Arb Chief alone decides the later signing (D-251, D-254).
-  selection_basis: the lock, its scope and who may lift it. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'the lock, its scope and who may lift it. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED
+    for this item (batch 3, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress;
+    package status stays discovery until E-3 completion'
 - id: D-335
   kind: approval act (Governance plan)
   applicability: Governance S3-1c work
@@ -1036,8 +1054,9 @@
 - id: G-1
   dec1_type: 3 missing architectural knowledge
   type: missing architectural knowledge
-  text: The decision record has no structured status or supersession; status_basis and superseded_by cannot be stated as data, and whether gates
-    (e.g. D-288, D-371) still stand is not recorded.
+  text: 'The decision record has no structured status or supersession; status_basis and superseded_by cannot be stated as data, and whether gates
+    (e.g. D-371) still stand is not recorded. D-288''s production migration lock is recorded as still in force at the source commit (D-454: ''Production
+    remains locked (D-288)''; nothing later lifts it).'
 - id: G-2
   dec1_type: 3 missing architectural knowledge
   type: missing knowledge
```

**Verification (executed 2026-12-03):** `parse_package` accepts the proposal; **EKS-110 `verify_extracts`: 72/72 VERBATIM** at `94467bcbf` (69 before + 3 added clauses; D-148's amended clause 1 verified). Same 40 ids; 29 critical; no criticality flag changed. Extracts changed relative to the Batch 1 + 2 proposal: D-103 (+1), D-148 (clause 1 amended), D-233 (+1), D-280 (+1); D-288 metadata only; G-1 text and the `criticality_depends_on` entry corrected. Committed package sha256 unchanged.

**Next:** the Principal confirms (or corrects) the Batch 3 diff, including the disclosed `criticality_depends_on` addition; then Batch 4 (the next five of the 14 remaining critical items).

### Batch 3 — PRINCIPAL CONFIRMATION (2026-12-03)
The Principal, verbatim (answer to the confirmation question): **"Confirm incl. addition (Recommended)"**. The Batch 3 diff saved above (`81c63076f`; 72/72 VERBATIM; package `082b0ec9…` unchanged), **including the curator's `criticality_depends_on` correction** (D-288's lock recorded as in force per D-454, consistent with G-1), is confirmed for application **at E-3 completion**, together with Batches 1 and 2. Not applied now.

### Batch 4 (2026-12-03): D-354, D-369, D-371, D-372, D-373 — curator's evidence and recommendations (Principal decisions PENDING)
All source text at `94467bcbf` (rows unchanged at HEAD; no new row cites them). Every proposed clause verified verbatim (`**` removed) and found in its own row only. Contract rule R-b: at most three clauses per item. No original "yes" was taken on trust (Batch 3 tally).

| ID | Source | Delivered now (original: critical, yes) | Omitted operative content | Later rows | Curator's self-challenge | Criticality rec. | Completeness rec. |
|---|---|---|---|---|---|---|---|
| D-354 | l.2245 | ownership of the newsletter delivery address (Organisation's person profile); Newsletter reads it only through a published Organisation interface, no competing master copy | **"Unchanged: Identity owns and verifies only the login address (D-102); nothing but account-security notices is sent there (D-179); D-113 (unregistered members are reached through the organisation's profile, not Identity)."**; the D-351 consequence (Newsletter Release 1 needs a small Organisation contact-profile query before S4, with the interim "all members belong to the root unit" audience answer, D-114; "nothing is authorised") | D-389 (import owns person records and contacts, citing D-354); none changes it | **coverage defect:** D-102's exclusion basis says its Organisation-relevant constraint "login address is Identity's" is "delivered by D-101 and D-354"; neither extract delivers it. The D-351 consequence bears directly on the newsletter step of the current minimum journey, but it is a sequencing consequence and states that nothing is authorised | retain critical | **partial → add clause 3** (the "Unchanged: Identity …" sentence; verified), which makes D-102's and D-179's exclusion bases true; **residual added:** the D-351 consequence |
| D-369 | l.2323 | ownership (Organisation, D-239); never inferred from server configuration, location or an informal override; effective-dated, history kept | **"it is set in the organisation's settings by the organisation's owner or administrator;"**; "Not decided here": who counts as owner or administrator (legacy organisation roles excluded for registry organisations, D-160; platform contacts carry no authority, D-193 R-B; service-provider roles, D-311, are not the organisation's); the technical representation | D-374, D-377 (EP-01 exposes no command to change it; changes wait for an administrator office; the registrar's initial establishment is read as the organisation setting it), D-379 (earlier settings never rewritten) | the omitted "set by owner or administrator" is the part the Principal added in refinement, but delivered alone it invites an administrator check built on legacy roles, which D-160 excludes; the operational answer (no change command in EP-01) is D-377, in scope (Batch 5). History is delivered only here (D-379's extract does not carry "never rewritten"), so no clause can be swapped out | retain critical | **partial, accepted** (extract unchanged); **residual added:** "set by the owner or administrator" and the "Not decided" list (who counts; D-160, D-193 R-B, D-311). Option (b): replace clause 3 by the "set by" clause; not recommended (history is delivered nowhere else) |
| D-371 | l.2334 | the presentation rule (existence-established date never shown as founding date); the platform's check limit; the production gate | **"the PublicDigit joining date is never used (D-370 unchanged on this point);"**; what established existence is (a registrar-recorded date from evidence, with its basis: founding established / existence established); Governance's fail-closed use (D-336) | D-370 (refined, annotation), D-372, D-373, D-374, D-378 (the correction/challenge procedure is a production gate), D-419 (refusals, "D-371 stands as written"), D-420 | **omitted prohibition:** the joining-date ban is delivered nowhere else (D-370 is outside the scope, disposition PENDING) and bears on any import that carries a joining date. The production gate must stay: D-378's extract does not carry it. The platform-check clause is the most dispensable: D-148 clause 2 states the same limit in general form ("The platform only checks that the documents exist; it creates no authority"). Clause 1 uses the basis name *existence established* without its definition (mild; intelligible) | retain critical | **partial → replace clause 2** (platform check) with the joining-date clause (verified); **residual added:** the platform's three checks and the basis definitions. Option (b): keep clause 2 and record the joining-date ban as a residual; not recommended |
| D-372 | l.2335 | "The system does not adjudicate the conflict and conceals no declared conflict."; "No Evidence or Adjudication subsystem is created." | **the registrar's duty:** "the registrar may record a defensible determination, and must declare known conflicting evidence."; the declaration form ("no conflicting evidence known" / "conflicting evidence known", referencing it); "records their determination, or records nothing"; "The record stays challengeable (D-148)" | none cite it | **referent defect:** "the conflict" and "declared conflict" presuppose a declaration whose obligation is omitted; delivered as is, it reads as permission to omit the declaration. The obligation is implementable (a record must carry an explicit declaration) | retain critical | **partial → add the headline as clause 1** (verified); existing clauses become 2 and 3; **residual added:** the declaration form and "records their determination, or records nothing" |
| D-373 | l.2336 | "The software never derives a date." | **"A statement of a year or period (e.g. "founded during 1998") is not converted into an exact date: not by the software, and not as a recorded determination."**; **"The registrar may record a date only where reliable evidence establishes that date (for example, a dated document showing existence), with the basis of D-371."**; "Not decided: a deliberate domain rule interpreting period statements" | none cite it | **scope defect:** the delivered clause binds only the software; the row also forbids a *recorded determination* from a period, so a registrar entering 1998-01-01 for "during 1998" would look permitted | retain critical | **partial → add clauses 1 and 2** (both verified), existing clause becomes 3; **residual added:** "Not decided: a deliberate domain rule interpreting period statements" |

**Curator's tally for Batch 4:** of five items originally marked "yes", four extract changes are recommended (D-354 add, D-371 replace, D-372 add, D-373 add two) and one partial accepted with a residual (D-369). **Pattern: 13 of 20 reviewed items needed an extract change** (Batches 1–3: 9 of 15). One new defect class: an **exclusion basis that claims coverage another extract does not give** (D-102 → D-354); the remaining by-reference rows' exclusion bases should be checked the same way when their dispositions are reviewed.

**Counts after Batch 4 (if decided):** critical items not yet presented: **9** (D-374, D-377, D-379, D-381, D-388, D-389, D-413, D-418, D-426); by-reference dispositions: **11**; outside-scope dispositions: **9**.

**Package:** NOT changed. Batch 4 decisions PENDING.

### Batch 4 — PRINCIPAL DECISIONS (2026-12-03)
**The Principal, verbatim** (answer to the E-3 Batch 4 question, which set out the five recommendations): **"Approve all (Recommended)"**. Each decision takes the curator's recommendation as set out in the Batch 4 table above (option (a) for D-369 and D-371).

| ID | Criticality | Completeness | Change implied |
|---|---|---|---|
| D-354 | critical | partial → add clause 3 | the "Unchanged: Identity …" sentence; residual: the D-351 consequence |
| D-369 | critical | partial, accepted | metadata only; residual: "set by …" and the "Not decided" list |
| D-371 | critical | partial → replace clause 2 | clause 2 → the joining-date prohibition; residual: the platform's checks, the basis definitions |
| D-372 | critical | partial → add clause 1 | the duty to declare; residual: the declaration form |
| D-373 | critical | partial → add clauses 1, 2 | the period sentence and the registrar's evidence condition; residual: the "Not decided" rule |

**Consequential metadata, disclosed for confirmation (not decided item by item by the Principal):** the `criticality_justification` texts of D-371, D-372 and D-373 are updated to name what the amended extracts now deliver (D-371's old text named the removed platform-check clause). The five residual entries are the ones named in the recommendations.

**Package:** NOT changed (`082b0ec9…`). Applied only at E-3 completion, with Batches 1–3.

### Batch 4 — proposed package diff, on top of the confirmed Batch 1–3 proposal (NOT applied)
Generated by the Batch 3 generator extended with the Batch 4 decisions (`gen_b4.py`, scratchpad); the Batch 1–3 proposal was regenerated by the unchanged Batch 3 generator and is byte-identical to the saved one.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 4 (E-3 batches 1 to 3 decisions applied; proposed)
+revision: 5 (E-3 batches 1 to 4 decisions applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -393,8 +393,12 @@
       details, owned by Organisation, kept within the organisation).'
   - text: Newsletter (Communication) reads it only through a published Organisation interface and never stores a competing master copy (it keeps
       only what a delivery record needs).
-  selection_basis: the ownership and the access rule; the D-351 consequence is left to the source. Selected by the AI curator (O-3); E-3 human
-    selection review pending
+  - text: 'Unchanged: Identity owns and verifies only the login address (D-102); nothing but account-security notices is sent there (D-179); D-113
+      (unregistered members are reached through the organisation''s profile, not Identity).'
+  selection_basis: 'the ownership, the access rule and the Identity side it leaves unchanged (clause 3 added by E-3 batch 4, so that D-102''s
+    and D-179''s exclusion bases hold; verified verbatim from this row only); the D-351 consequence is a residual. Original selection: the AI
+    curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 4, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-356
   kind: prohibition; scope rule
   applicability: the minimum organisation calendar
@@ -440,8 +444,10 @@
   - text: 'The organisation''s time zone is an authoritative fact owned by Organisation (D-239):'
   - text: it is never inferred from server configuration, a user's location or an informal override (D-356);
   - text: a change has an effective date, and earlier mappings are preserved (history kept).
-  selection_basis: the ownership, the prohibition on inference and the history rule; the label '(DM-7, Option A, refined)' precedes the first
-    clause. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'the ownership, the prohibition on inference and the history rule; the label ''(DM-7, Option A, refined)'' precedes the first
+    clause; ''set by the owner or administrator'' and the ''Not decided'' list are residuals (E-3 batch 4: partial, accepted). Original selection:
+    the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 4, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-371
   kind: invariant; prohibition
   applicability: the organisation's established existence
@@ -459,14 +465,15 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
-  criticality_justification: 'Critical: what the platform may check, the presentation rule, and a production gate.'
+  criticality_justification: 'Critical: the presentation rule, the prohibition on using the PublicDigit joining date, and a production gate.'
   extract:
   - text: a date with the *existence established* basis is never presented as the founding date;
-  - text: 'the platform checks only: an evidence reference is present, the basis is stated, the date is a valid calendar date. It never judges
-      the content of the evidence (D-148);'
+  - text: the PublicDigit joining date is never used (D-370 unchanged on this point);
   - text: 'This is a production gate: no production recording before a correction or challenge procedure is decided.'
-  selection_basis: the presentation rule, the platform's limit and the production gate; the label '(D1)' precedes the row. Selected by the AI
-    curator (O-3); E-3 human selection review pending
+  selection_basis: 'the presentation rule, the joining-date prohibition (clause 2 replaced by E-3 batch 4; verified verbatim from this row only)
+    and the production gate; the label ''(D1)'' precedes the row; the platform''s three checks and the basis definitions are residuals. Original
+    selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 4, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-372
   kind: prohibition
   applicability: recording evidence-based determinations
@@ -484,13 +491,16 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
-  criticality_justification: 'Critical: the system does not adjudicate conflicts and no Evidence or Adjudication subsystem is created; omission
-    risks building one.'
+  criticality_justification: 'Critical: the registrar must declare known conflicting evidence; the system does not adjudicate conflicts and no
+    Evidence or Adjudication subsystem is created; omission risks a record without a declaration, or building such a subsystem.'
   extract:
+  - text: the registrar may record a defensible determination, and must declare known conflicting evidence.
   - text: The system does not adjudicate the conflict and conceals no declared conflict.
   - text: No Evidence or Adjudication subsystem is created.
-  selection_basis: the two prohibitions; the registrar's duties are left to the source. Selected by the AI curator (O-3); E-3 human selection
-    review pending
+  selection_basis: 'the registrar''s duty to declare (clause 1 added by E-3 batch 4, so that ''the conflict'' and ''declared conflict'' have their
+    referent; verified verbatim from this row only) and the two prohibitions; the declaration form is a residual. Original selection: the AI curator
+    (O-3). E-3 Principal selection decision RECORDED for this item (batch 4, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-373
   kind: prohibition
   applicability: dates derived from periods
@@ -508,10 +518,18 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
-  criticality_justification: 'Critical: the software never derives a date.'
+  criticality_justification: 'Critical: a year or period is never converted into an exact date, neither by the software nor as a recorded determination;
+    the registrar records a date only from evidence establishing it.'
   extract:
+  - text: 'A statement of a year or period (e.g. "founded during 1998") is not converted into an exact date: not by the software, and not as a
+      recorded determination.'
+  - text: The registrar may record a date only where reliable evidence establishes that date (for example, a dated document showing existence),
+      with the basis of D-371.
   - text: The software never derives a date.
-  selection_basis: the prohibition. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'the prohibition in full, the registrar''s evidence condition and the software rule (clauses 1 and 2 added by E-3 batch 4;
+    verified verbatim from this row only); ''Not decided: a deliberate domain rule interpreting period statements'' is a residual. Original selection:
+    the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 4, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-374
   kind: invariant; scope rule
   applicability: the organisation calendar's answers before the time zone is established
@@ -1073,6 +1091,17 @@
 residuals:
 - 'D-75: XD-3 conditions C-1 … C-5 and open questions (read the act)'
 - 'D-233: routing details (D-2 … D-4) and its Stage-B condition'
+- 'D-354: the consequence for D-351 (Newsletter Release 1 needs a small Organisation contact-profile query before S4, with the interim ''all members
+  belong to the root unit'' audience answer, D-114; its contract is a tactical design item; nothing is authorised)'
+- 'D-369: ''it is set in the organisation''s settings by the organisation''s owner or administrator'', and ''Not decided here'': who counts as
+  owner or administrator (legacy roles excluded, D-160; platform contacts carry no authority, D-193 R-B; service-provider roles, D-311) and the
+  technical representation'
+- 'D-371: the platform''s three checks (evidence reference present, basis stated, valid calendar date; never judges the evidence''s content),
+  what established existence is (date from evidence with its basis: founding established or existence established) and Governance''s fail-closed
+  use (D-336)'
+- 'D-372: the declaration form (''no conflicting evidence known'' or ''conflicting evidence known'', referencing it), ''records their determination,
+  or records nothing'' and ''The record stays challengeable (D-148)'''
+- 'D-373: ''Not decided: a deliberate domain rule interpreting period statements. It would need its own Principal decision.'''
 - 'D-381: ''In P1 this gives CalendarAuthority''s question its meaning only'' (later rows, D-433 and D-452, built the check)'
 - 'D-388: the outcome list and ''How correspondence is recognised is not decided here'''
 - 'D-392: the correspondence chain sentence, the ''is not'' list and safeguards (1), (2), (5) … (10)'
```

**Verification (executed 2026-12-03):** `parse_package` accepts the proposal; **EKS-110 `verify_extracts`: 76/76 VERBATIM** at `94467bcbf` (72 + D-354 +1, D-372 +1, D-373 +2; D-371 clause 2 replaced and verified). Same 40 ids; 29 critical; no criticality flag changed; no item exceeds three clauses (R-b). Committed package sha256 unchanged.

**Next:** the Principal confirms (or corrects) the Batch 4 diff, including the disclosed justification updates; then Batch 5 (D-374, D-377, D-379, D-381, D-388).

### Batch 4 — PRINCIPAL CONFIRMATION (2026-12-03)
The Principal, verbatim (answer to the confirmation question): **"Confirm (Recommended)"**. The Batch 4 diff saved above (`f4d9e97aa`; 76/76 VERBATIM; package `082b0ec9…` unchanged), **including the updated `criticality_justification` texts of D-371, D-372 and D-373**, is confirmed for application **at E-3 completion**, together with Batches 1–3. Not applied now.

### Batch 5 (2026-12-03): D-374, D-377, D-379, D-381, D-388 — curator's evidence and recommendations (Principal decisions PENDING)
All source text at `94467bcbf` (rows unchanged at HEAD). Every proposed clause verified verbatim (`**` removed) and found in its own row only. R-b: at most three clauses. Every coverage claim below was checked against the delivered extract of the Batch 1–4 proposal, not against the cited row (the Batch 4 defect class).

| ID | Source | Delivered now (original: critical, yes) | Omitted operative content | Later rows | Curator's self-challenge | Criticality rec. | Completeness rec. |
|---|---|---|---|---|---|---|---|
| D-374 | l.2337 | answers only from the first establishment; before it a refusal, never a date; a historical extension needs its own decision | "Withdraws the approved but unrecorded PQ-3 ("the first time zone applies from the founding date")"; "Effect on Governance: none …; D-369 … is unchanged" | none cite it | the delivered clause 1 contradicts PQ-3 directly, so the withdrawal adds no rule a reader could miss; it matters only to someone reading plan text that still carries PQ-3 | retain critical | **yes**; **residual added:** the PQ-3 withdrawal |
| D-377 | l.2353 | "the domain change method exists for domain behaviour and tests only;"; "changes wait for an organisation administrator office, …"; "No administrator office, role or permission is defined by this decision." | **the headline prohibition itself:** "EP-01 exposes no application command for changing the time-zone setting (plan v4.1 §4.1, §5):"; "the founding registrar's initial establishment is read as the organisation setting its time zone under D-369." | none cite it | **headline defect:** the criticality justification names "no application command", but no clause says it; the clauses read as a list without its rule. **Correction to Batch 4:** the D-369 recommendation said "the operational answer (no change command in EP-01) is D-377"; in the delivered extract that holds only after this change. Coverage of what moves to residual: "No administrator office … is defined" ← D-381 clause 2 ("its definition and permissions are deferred", delivered); the registrar reading ← D-381 clause 1 (registrar is the authority basis for the initial establishment, delivered) | retain critical | **partial → replace clause 3 by the headline as clause 1** (verified); existing clauses 1, 2 become 2, 3; **residual added:** the registrar reading and "No administrator office, role or permission is defined by this decision." |
| D-379 | l.2355 | three conditions on a later setting: `effectiveFrom` not earlier than its recording instant; strictly after the last setting's; a non-empty reason | **the headline:** "A later time-zone setting, when an authorised change exists, is forward-only and reasoned (plan v4.1 §4.1):"; "earlier settings are never rewritten (D-369)" | none cite it | **referent defect:** "its recording instant", "it is strictly after" have no subject in the extract, and the condition "when an authorised change exists" (none exists in EP-01, D-377) is lost. Of the three conditions, "a non-empty reason" is the one the headline's "reasoned" conveys; "never rewritten" is delivered by D-369 clause 3 ("earlier mappings are preserved (history kept)") | retain critical | **partial → replace clause 3 (non-empty reason) by the headline as clause 1** (verified); **residual added:** "it carries a non-empty reason" and "earlier settings are never rewritten (D-369)" |
| D-381 | l.2357 | the registrar as authority basis for both calendar acts; a future administrator office, deferred | the label "(PQ-1) Registrar first:"; "In P1 this gives `CalendarAuthority`'s question its meaning only; no check is implemented (D-376)" (already a residual) | D-382 (plan acceptance, prerequisite), D-449 ("Not changed: … D-381"), D-452 (built the check) | complete and self-contained; the P1 sentence is historical, since D-433 and D-452 built the check, and is already residual | retain critical | **yes** (metadata only) |
| D-388 | l.2408 | add-only; no matching on names or contacts, no merging; an attested package is never changed | the outcome list (already residual); "Such changes go only through ordinary Membership acts"; **"refused and held rows stay outside the membership facts and are reported"**; "Corrections come as a new package (complete or supplemental), attested on its own; there is no delta import" | D-392, D-414 (held rows resolved by cause; relies on "never changed"), D-439 T-4 refined by D-440 (distinct outcomes, "follow D-388"), D-441, D-455 ("D-388 … unchanged"), D-457 (applies it) | all three delivered clauses are load-bearing (D-414 relies on clause 3; no other extract forbids name matching for import). The refused/held rule bears on Session A's current import work, but the add-only clause already implies that such rows create no fact; what is lost is the duty to report them | retain critical | **partial, accepted** (extract unchanged); **residual added:** "Such changes go only through ordinary Membership acts", "refused and held rows stay outside the membership facts and are reported" and the new-package/no-delta-import sentence. Option (b): replace clause 3 by the refused/held clause; not recommended |

**Curator's tally for Batch 5:** two extract changes (D-377, D-379: both a missing headline that the remaining clauses depend on), one partial accepted with residual (D-388), two complete (D-374, D-381). The clause count stays 76 (two replacements). **Pattern: 15 of 25 reviewed items needed an extract change.** One correction to my own Batch 4 reasoning (D-377), stated above.

**Counts after Batch 5 (if decided):** critical items not yet presented: **4** (D-389, D-413, D-418, D-426); by-reference dispositions: **11**; outside-scope dispositions: **9**.

**Package:** NOT changed. Batch 5 decisions PENDING.

### Batch 5 — PRINCIPAL DECISIONS (2026-12-03)
**The Principal, verbatim** (answer to the E-3 Batch 5 question, which set out the five recommendations): **"Approve all (Recommended)"**. Each decision takes the curator's recommendation as set out in the Batch 5 table above (option (a) for D-388).

| ID | Criticality | Completeness | Change implied |
|---|---|---|---|
| D-374 | critical | yes | metadata only; residual: the PQ-3 withdrawal |
| D-377 | critical | partial → replace clause 3 by the headline as clause 1 | the prohibition; residual: registrar reading, "No administrator office … is defined" |
| D-379 | critical | partial → replace clause 3 by the headline as clause 1 | the rule with its condition; residual: "a non-empty reason", "never rewritten" |
| D-381 | critical | yes | metadata only |
| D-388 | critical | partial, accepted | metadata only; residual: refused/held rows, ordinary Membership acts, new-package rule |

**Package:** NOT changed (`082b0ec9…`). Applied only at E-3 completion, with Batches 1–4.

### Batch 5 — proposed package diff, on top of the confirmed Batch 1–4 proposal (NOT applied)
Generated by the Batch 4 generator extended with the Batch 5 decisions (`gen_b5.py`, scratchpad); the Batch 1–4 proposal was regenerated by the unchanged Batch 4 generator and is byte-identical to the saved one.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 5 (E-3 batches 1 to 4 decisions applied; proposed)
+revision: 6 (E-3 batches 1 to 5 decisions applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -553,8 +553,9 @@
   - text: The calendar answers only from the moment the organisation's first time zone is established.
   - text: For an instant before that establishment instant, the organisation's local-date answer is a refusal, never a date.
   - text: A historical extension (answers before the establishment instant) is added only when a real consumer requires it, with its own decision.
-  selection_basis: the rule, the refusal and the scope limit; the label '(D4)' precedes the first clause. Selected by the AI curator (O-3); E-3
-    human selection review pending
+  selection_basis: 'the rule, the refusal and the scope limit; the label ''(D4)'' precedes the first clause; the withdrawal of PQ-3 is a residual.
+    Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 5, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-375
   kind: clarification
   applicability: the CalendarDate year range
@@ -622,11 +623,14 @@
   critical: true
   criticality_justification: 'Critical: no application command for changing the time zone until an administrator office is defined and authorised.'
   extract:
+  - text: 'EP-01 exposes no application command for changing the time-zone setting (plan v4.1 §4.1, §5):'
   - text: the domain change method exists for domain behaviour and tests only;
   - text: changes wait for an organisation administrator office, which must be defined and authorised before production;
-  - text: No administrator office, role or permission is defined by this decision.
-  selection_basis: the restriction and its condition; the label '(U-2)' precedes the row. Selected by the AI curator (O-3); E-3 human selection
-    review pending
+  selection_basis: 'the prohibition itself (clause 1 added by E-3 batch 5, replacing ''No administrator office … is defined''; verified verbatim
+    from this row only), the restriction and its condition; the label ''(U-2)'' precedes the row; the registrar reading and ''No administrator
+    office … is defined'' are residuals, delivered in substance by D-381 clauses 1 and 2. Original selection: the AI curator (O-3). E-3 Principal
+    selection decision RECORDED for this item (batch 5, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall
+    E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-378
   kind: scope rule (EP-01 restriction)
   applicability: recording established existence
@@ -673,11 +677,14 @@
   critical: true
   criticality_justification: 'Critical: the forward-only and reasoned conditions are not stated elsewhere.'
   extract:
+  - text: 'A later time-zone setting, when an authorised change exists, is forward-only and reasoned (plan v4.1 §4.1):'
   - text: '`effectiveFrom` is not earlier than its recording instant;'
   - text: it is strictly after the last setting's `effectiveFrom`;
-  - text: it carries a non-empty reason;
-  selection_basis: the three conditions; 'earlier settings are never rewritten' is conveyed by D-369. Selected by the AI curator (O-3); E-3 human
-    selection review pending
+  selection_basis: 'the rule with its condition (clause 1 added by E-3 batch 5 so that the conditions have their subject, replacing ''it carries
+    a non-empty reason''; verified verbatim from this row only) and the two ordering conditions; ''a non-empty reason'' is a residual (conveyed
+    by ''reasoned''); ''earlier settings are never rewritten'' is conveyed by D-369 clause 3. Original selection: the AI curator (O-3). E-3 Principal
+    selection decision RECORDED for this item (batch 5, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall
+    E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-381
   kind: ownership or authority rule
   applicability: who may establish the time zone and record established existence
@@ -700,8 +707,9 @@
   - text: the founding registrar (D-148), acting on the organisation's founding decision and evidence, is the authority basis for the initial
       establishment of the time zone and the recording of established existence;
   - text: a future organisation administrator office may manage later settings, but its definition and permissions are deferred.
-  selection_basis: the authority basis and the deferral; the label '(PQ-1) Registrar first:' precedes them. Selected by the AI curator (O-3);
-    E-3 human selection review pending
+  selection_basis: 'the authority basis and the deferral; the label ''(PQ-1) Registrar first:'' precedes them. Original selection: the AI curator
+    (O-3). E-3 Principal selection decision RECORDED for this item (batch 5, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
+    The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-388
   kind: prohibition
   applicability: the member import
@@ -725,8 +733,10 @@
       one.
   - text: no matching on names or contacts, and no merging;
   - text: an attested package is never changed.
-  selection_basis: the three prohibitions; the outcome list is left to the source. Selected by the AI curator (O-3); E-3 human selection review
-    pending
+  selection_basis: 'the three prohibitions; the outcome list, the refused/held-rows rule and the new-package rule are residuals (E-3 batch 5:
+    partial, accepted). Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 5, 2026-12-03;
+    docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package status stays discovery
+    until E-3 completion'
 - id: D-389
   kind: ownership or authority rule
   applicability: the import coordinator
@@ -1102,8 +1112,14 @@
 - 'D-372: the declaration form (''no conflicting evidence known'' or ''conflicting evidence known'', referencing it), ''records their determination,
   or records nothing'' and ''The record stays challengeable (D-148)'''
 - 'D-373: ''Not decided: a deliberate domain rule interpreting period statements. It would need its own Principal decision.'''
+- 'D-374: ''Withdraws the approved but unrecorded PQ-3 ("the first time zone applies from the founding date")'' (clause 1 contradicts PQ-3 directly)'
+- 'D-377: ''the founding registrar''s initial establishment is read as the organisation setting its time zone under D-369'' and ''No administrator
+  office, role or permission is defined by this decision'' (in substance D-381 clauses 1 and 2)'
+- 'D-379: ''it carries a non-empty reason'' and ''earlier settings are never rewritten (D-369)'''
 - 'D-381: ''In P1 this gives CalendarAuthority''s question its meaning only'' (later rows, D-433 and D-452, built the check)'
-- 'D-388: the outcome list and ''How correspondence is recognised is not decided here'''
+- 'D-388: the outcome list; ''Such changes go only through ordinary Membership acts''; ''refused and held rows stay outside the membership facts
+  and are reported''; ''Corrections come as a new package (complete or supplemental), attested on its own; there is no delta import''; and ''How
+  correspondence is recognised is not decided here'''
 - 'D-392: the correspondence chain sentence, the ''is not'' list and safeguards (1), (2), (5) … (10)'
 - 'D-433: Q-4, Q-6 … Q-8 and the slice authorisations'
 - 'D-446: Q-S3-2 … Q-S3-6, Q-S3-7a (a contact e-mail is replaced in place; the old address is not kept), Q-S3-9 (caller tripwire), Q-S3-11 and
```

**Verification (executed 2026-12-03):** `parse_package` accepts the proposal; **EKS-110 `verify_extracts`: 76/76 VERBATIM** at `94467bcbf` (two replacements; D-377 and D-379 new clause 1 verified). Same 40 ids; 29 critical; no criticality flag changed; no item exceeds three clauses. Committed package sha256 unchanged.

**Next:** the Principal confirms (or corrects) the Batch 5 diff; then Batch 6 (D-389, D-413, D-418, D-426), the last critical batch.

### Batch 5 — PRINCIPAL CONFIRMATION (2026-12-03)
The Principal, verbatim (answer to the confirmation question): **"Confirm (Recommended)"**. The Batch 5 diff saved above (`814004472`; 76/76 VERBATIM; package `082b0ec9…` unchanged) is confirmed for application **at E-3 completion**, together with Batches 1–4. Not applied now.

### Batch 6 (2026-12-03): D-389, D-413, D-418, D-426 — the last critical items; curator's evidence and recommendations (Principal decisions PENDING)
All source text at `94467bcbf` (rows unchanged at HEAD). Every proposed clause verified verbatim and found in its own row only. Coverage claims checked against the delivered extracts of the Batch 1–5 proposal.

| ID | Source | Delivered now (original: critical, yes) | Omitted operative content | Later rows | Curator's self-challenge | Criticality rec. | Completeness rec. |
|---|---|---|---|---|---|---|---|
| D-389 | l.2409 | Organisation owns the import process, person records and contacts; the coordinator writes no other context's facts, using their published ports; no saga, bus or distributed transaction | headline "Organisation coordinates the import; each context owns its own facts."; "Identity issues the organisation-local `PersonRef` (I-1)."; "Membership owns the attested membership facts and its own import source record …"; "The failure, recovery and idempotency contract belongs to the implementation plan." | D-438 (S-4 records attested facts), D-439 T-6 (S-4's import source record), D-446 Q-S3-5 (an Organisation port + adapter to Identity's `IssueReference` meets "published ports") — none changes it | who owns the other facts is delivered elsewhere: Identity's `PersonRef` ← D-75 clause 1; membership only from Membership ← D-103 clause 3 (batch 3). The extract is self-contained | retain critical | **yes**; **residual added:** the Identity and Membership ownership sentences and "the failure, recovery and idempotency contract belongs to the implementation plan" |
| D-413 | l.2531 | a member number belongs to at most one person record, for all time; a row whose number was ever held by another record is Held | **"Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392)."**; options B and C not adopted; "S-3 and S-5 are no longer blocked" | D-447 (registrar record may get a number, assigned once), D-455 ("D-413 … unchanged") | **coverage gap:** "never a matching key" is delivered nowhere: D-392's "is not" list is a residual, D-392 clause 3 forbids only automatic merging, and D-388 clause 2 forbids matching on names or contacts, not on member numbers. Directly relevant to the import (S-5) | retain critical | **partial → add clause 3** (verified; slot free) |
| D-418 | l.2548 | the organisation's "now" is the organisation database's clock, not the application server's | "the same clock as Governance's knowledge boundary;"; **"P2's `OrganisationClock` adapter reads it."** | D-424 (P2 merged: "the organisation database's clock (D-418)"), D-425, D-426 — none changes it | the adapter clause names the one existing way to read the clock (merged, D-424), which prevents a second clock read; the Governance-boundary clause is a cross-context consistency rationale | retain critical | **partial → add clause 3** "P2's `OrganisationClock` adapter reads it." (verified; slot free); **residual added:** "the same clock as Governance's knowledge boundary". Option (b): add the Governance-boundary clause instead |
| D-426 | l.2649 | three rules: a non-date answer is undetermined, never defaulted; no UTC or server date; no other conversion | **the subject of the rules:** "A consumer that needs "today" as a Governance `Day` (Communication for the newsletter send, D-367; Deliberation for forum posting) takes it as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`."; "It does so within its own slice, test-first"; (2) the calendar code is complete, recording authority (D-416) still missing; (3) P3b deferred to PBDIGIT-418; (4) not authorised | D-438, D-449 (`today()` exists), D-452 (narrowly overrides D-426 (1) for the founding-registrar check only; already delivered by D-452 clause 2) | **referent defect:** "an answer that is not a date" — an answer of what? The only permitted route (`dayOf` over `today()`) is omitted, so "no other conversion" has nothing to be "other" than. It names exactly the newsletter and forum consumers of the current minimum journey. **Coverage constraint:** clause 3 must stay: D-356 is excluded "by coverage" through it. "No UTC or server date" is the clause least lost: the server clock is excluded by D-418 clause 2, and any UTC conversion is "other conversion" once the route is named | retain critical | **partial → replace clause 2 ("no UTC or server date") by the consumer sentence as clause 1** (verified); **residual added:** "no UTC or server date (D-239, D-418)" and (2)–(4). Option (b): keep the extract and record the consumer sentence as a residual; not recommended |

**Curator's tally for Batch 6:** three extract changes (D-413 add, D-418 add, D-426 replace), one complete (D-389). Clause count 76 → 78. **Final pattern over all 29 critical items: 18 needed an extract change.**

**Counts after Batch 6 (if decided):** critical items not yet presented: **0**; by-reference dispositions: **11**; outside-scope dispositions: **9**.

**Package:** NOT changed. Batch 6 decisions PENDING.

### Batch 6 — PRINCIPAL DECISIONS (2026-12-03)
**The Principal, verbatim** (answer to the E-3 Batch 6 question, which set out the four recommendations): **"Approve all (Recommended)"**. Each decision takes the curator's recommendation as set out in the Batch 6 table above (option (a) for D-418 and D-426).

| ID | Criticality | Completeness | Change implied |
|---|---|---|---|
| D-389 | critical | yes | metadata only; residuals named |
| D-413 | critical | partial → add clause 3 | the "Unchanged: … never … a matching key …" sentence |
| D-418 | critical | partial → add clause 3 | "P2's `OrganisationClock` adapter reads it." |
| D-426 | critical | partial → replace clause 2 by the consumer sentence as clause 1 | the consumer route; residual: "no UTC or server date", (2)–(4) |

**Consequential metadata, disclosed for confirmation:** D-426's `criticality_justification` named the removed clause ("no UTC or server date"); it now names the consumer route. Residual entries for D-389, D-413, D-418, D-426 as named in the recommendations.

**All 29 critical items are now decided.** 18 needed an extract change.

**Package:** NOT changed (`082b0ec9…`). Applied only at E-3 completion, with Batches 1–5.

### Batch 6 — proposed package diff, on top of the confirmed Batch 1–5 proposal (NOT applied)
Generated by the Batch 5 generator extended with the Batch 6 decisions (`gen_b6.py`, scratchpad); the Batch 1–5 proposal was regenerated by the unchanged Batch 5 generator and is byte-identical to the saved one.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 6 (E-3 batches 1 to 5 decisions applied; proposed)
+revision: 7 (E-3 batches 1 to 6 decisions applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -759,7 +759,10 @@
   - text: Organisation owns the import process (packages, validation snapshots, per-row status, report), person records and contacts (D-101, D-354).
   - text: The coordinator writes no other context's facts; it uses their published ports.
   - text: No saga, bus or distributed transaction is presumed, and no cross-context atomicity is assumed.
-  selection_basis: ownership, the prohibition and the no-atomicity statement. Selected by the AI curator (O-3); E-3 human selection review pending
+  selection_basis: 'ownership, the prohibition and the no-atomicity statement; the Identity and Membership ownership sentences (delivered in substance
+    by D-75 clause 1 and D-103 clause 3) and the failure/recovery sentence are residuals. Original selection: the AI curator (O-3). E-3 Principal
+    selection decision RECORDED for this item (batch 6, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall
+    E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-391
   kind: ownership or authority rule
   applicability: the registrar's self-designation
@@ -847,7 +850,11 @@
   extract:
   - text: 'Within one organisation, a member number belongs to at most one Organisation person record, for all time: it is never reused as identity.'
   - text: A register row whose member number was ever held by a different person record is Held for human resolution (D-392 (4), D-414).
-  selection_basis: the invariant and its consequence. Selected by the AI curator (O-3); E-3 human selection review pending
+  - text: 'Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).'
+  selection_basis: 'the invariant, its consequence and the standing prohibition on using the number as identity or matching key (clause 3 added
+    by E-3 batch 6; delivered by no other extract; verified verbatim from this row only). Original selection: the AI curator (O-3). E-3 Principal
+    selection decision RECORDED for this item (batch 6, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall
+    E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-416
   kind: scope rule
   applicability: calendar-recording authority outside tests
@@ -889,7 +896,11 @@
   extract:
   - text: 'An organisation''s "now", for its calendar and its "today", is the organisation database''s clock:'
   - text: not the application server's clock;
-  selection_basis: the rule and its prohibition. Selected by the AI curator (O-3); E-3 human selection review pending
+  - text: P2's `OrganisationClock` adapter reads it.
+  selection_basis: 'the rule, its prohibition and the one existing reader of the clock (clause 3 added by E-3 batch 6; verified verbatim from
+    this row only); ''the same clock as Governance''s knowledge boundary'' is a residual. Original selection: the AI curator (O-3). E-3 Principal
+    selection decision RECORDED for this item (batch 6, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall
+    E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-426
   kind: prohibition
   applicability: code that uses the organisation's 'today'
@@ -907,14 +918,19 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
-  criticality_justification: 'Critical: non-date answers are never defaulted; no UTC or server date; no other conversion (carries D-356''s prohibition).'
+  criticality_justification: 'Critical: the only route by which a consumer obtains ''today'' as a Governance Day; non-date answers are never defaulted;
+    no other conversion (carries D-356''s prohibition).'
   extract:
+  - text: A consumer that needs "today" as a Governance `Day` (Communication for the newsletter send, D-367; Deliberation for forum posting) takes
+      it as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`.
   - text: 'an answer that is not a date (`Unavailable`, `NotEstablished`, `BeforeCalendar`) is treated as undetermined: the act waits or is refused,
       never defaulted;'
-  - text: no UTC or server date (D-239, D-418);
   - text: no other conversion (D-356; the guard of I-2).
-  selection_basis: the three rules of (1); the deferral of P3b is left to the source. Selected by the AI curator (O-3); E-3 human selection review
-    pending
+  selection_basis: 'the consumer route (clause 1 added by E-3 batch 6, replacing ''no UTC or server date'', so that the rules have their subject;
+    verified verbatim from this row only) and two rules of (1); ''no UTC or server date (D-239, D-418)'' (in substance D-418 clause 2 and ''no
+    other conversion'') and (2)–(4) are residuals. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this
+    item (batch 6, 2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package
+    status stays discovery until E-3 completion'
 - id: D-433
   kind: ownership or authority rule; prohibition
   applicability: the founding registrar's local entry and the calendar authority adapter
@@ -1121,6 +1137,13 @@
   and are reported''; ''Corrections come as a new package (complete or supplemental), attested on its own; there is no delta import''; and ''How
   correspondence is recognised is not decided here'''
 - 'D-392: the correspondence chain sentence, the ''is not'' list and safeguards (1), (2), (5) … (10)'
+- 'D-389: ''Identity issues the organisation-local PersonRef (I-1)''; ''Membership owns the attested membership facts and its own import source
+  record for supplied unit information''; ''The failure, recovery and idempotency contract belongs to the implementation plan'''
+- 'D-413: options B and C (reuse after an end; a per-organisation policy) are not adopted and may come later as their own decision'
+- 'D-418: ''the same clock as Governance''s knowledge boundary'''
+- 'D-426: ''no UTC or server date (D-239, D-418)''; ''It does so within its own slice, test-first''; (2) the calendar code is complete, the recording
+  authority (D-416) is still missing; (3) P3b deferred to PBDIGIT-418, D-420''s contract stands; (4) not authorised: P3b, D-416, DB-4 / I-6 /
+  S-6, Membership, Newsletter or Forum implementation'
 - 'D-433: Q-4, Q-6 … Q-8 and the slice authorisations'
 - 'D-446: Q-S3-2 … Q-S3-6, Q-S3-7a (a contact e-mail is replaced in place; the old address is not kept), Q-S3-9 (caller tripwire), Q-S3-11 and
   the ''Not authorised'' list'
```

**Verification (executed 2026-12-03):** `parse_package` accepts the proposal; **EKS-110 `verify_extracts`: 78/78 VERBATIM** at `94467bcbf` (76 + D-413 +1, D-418 +1; D-426 clause replaced and verified). Same 40 ids; 29 critical; no criticality flag changed; no item exceeds three clauses. Committed package sha256 unchanged.

**Next:** the Principal confirms (or corrects) the Batch 6 diff; then the dispositions of the 11 by-reference items (each exclusion basis checked against the delivered extracts) and the 9 outside-scope items.

### Batch 6 — PRINCIPAL CONFIRMATION (2026-12-03)
The Principal, verbatim (answer to the confirmation question): **"Confirm (Recommended)"**. The Batch 6 diff saved above (`f59594d63`; 78/78 VERBATIM; package `082b0ec9…` unchanged), including the updated D-426 justification, is confirmed for application **at E-3 completion**, together with Batches 1–5. Not applied now.


### By-reference review (2026-12-03): the 11 non-critical items — curator's evidence and recommendations (Principal decisions PENDING)
Method: each `exclusion_basis` in the confirmed Batch 1–6 proposal was read against (a) the full source row at `94467bcbf` and (b) the extracts the package actually delivers. A basis fails when it claims coverage that no delivered extract gives, names the wrong covering item, or silently leaves out an Organisation-facing constraint of its row.

| Item | Finding | Recommendation |
|---|---|---|
| D-102 | **Fails (omitted constraints).** The basis names only the contact/login split, which D-101 and D-354 clause 3 do deliver. The row also states three Organisation-facing constraints that nothing delivers: "belonging is Organisation's", "Selecting an organisation sets a working context and grants nothing.", "Account creation never creates an affiliation or a Membership (D-100, D-101)." | **Promote to critical** with those three clauses (verbatim); Identity's own responsibilities become a residual. Critical count 29 → 30. |
| D-179 | Holds: D-354 clause 3 delivers "nothing but account-security notices is sent there (D-179)". | Keep. |
| D-278 | Holds: a Governance plan approval; the registrar it names is delivered by D-148. | Keep. |
| D-335 | **Fails (wrong covering items).** The basis says D-433, D-446 and D-452 address "Organisation S4 integration"; they concern S-3 and S-6 (first-journey slices), not Organisation S4. | **Correct the basis:** a Governance plan approval that authorises no Organisation work; the interim root-unit obligation is delivered by D-280. |
| D-339 | **Fails (non-sequitur).** The row is about the interim adapter answering only for Platform's `RoutedOrganisation::current()` organisation, not about root-unit identity. | **Correct the basis:** name D-233 (the routing contract Organisation-owned contexts consume), which is delivered. |
| D-356 | **Overclaims (narrower coverage).** D-426 clause 3 "no other conversion" sits inside the consumer route for "today" as a Governance Day; D-356's prohibition is general. The calendar ownership is delivered by D-239 clause 2 and D-418. | **Correct the basis** to "partial coverage", naming the narrower scope and directing the reader to the source for any other date conversion. |
| D-375 | Holds: a technical bound, explicitly not a domain rule. | Keep. |
| D-391 | **Incomplete.** Safeguard (5) is delivered by D-433 clause 3, but the basis is silent on safeguards (1)–(4). | **Correct the basis:** (1)–(4) govern the registrar's recording of its own designation (authority delivered by D-148); the row authorises no adapter, part type or act. |
| D-408 | **Overclaims.** The A-3 ratchet fails an import of an unlisted type; the obligation is met (five Governance Application types listed at `94467bcbf`, none from Domain). But "No Governance Domain type is ever listed" is **not** enforced: `test_every_published_language_entry_names_an_existing_type` checks only that a listed type exists. | **Correct the basis** and state the limitation. |
| D-416 | Holds: D-433's source row says "This is the discovery and approval D-416 requires" (verified in the source, not an extract); D-452 is source-declared. | Keep. |
| D-453 | Holds: a review disposition within D-452's scope; "Not changed: D-452's scope and answers". | Keep. |

Tally: 5 hold, 6 need a change (1 promotion, 5 basis corrections). The new defect class from Batch 4 (an exclusion basis claiming coverage no extract gives) recurs: D-335, D-339, D-356, D-408.

#### Proposed package diff, on top of the confirmed Batch 1–6 proposal (NOT applied; conditional on the decisions above)
Generated by `gen_b7.py` (scratchpad; the Batch 6 generator plus these changes). The Batch 1–6 proposal regenerated by the unchanged Batch 6 generator is byte-identical to the saved one. Verification (EKS-110 `verify_extracts`): **81/81 VERBATIM**; 40 items, 30 critical, at most 3 clauses each. The package (`082b0ec9…`) is unchanged.

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: 7 (E-3 batches 1 to 6 decisions applied; proposed)
+revision: 8 (E-3 batches 1 to 6 and the by-reference review applied; proposed)
 status: discovery
 scope:
   context: organisation
@@ -94,8 +94,8 @@
     the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 2, 2026-12-02; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md).
     The overall E-3 review is in progress; package status stays discovery until E-3 completion'
 - id: D-102
-  kind: ownership or authority rule (Identity)
-  applicability: Identity's responsibilities; read when Organisation code touches login, accounts or permissions
+  kind: ownership or authority rule (Identity); prohibition
+  applicability: what an account, a login or a selected organisation does not grant in an organisation
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
@@ -116,10 +116,20 @@
   status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
-  critical: false
-  exclusion_basis: 'Excluded: Identity''s own ownership rule. Its Organisation-relevant constraints (contact addresses in Organisation''s profile;
-    login address is Identity''s) are delivered by D-101 and D-354. By reference: read the source when touching accounts or permissions.'
-  extract: null
+  critical: true
+  criticality_justification: 'Critical: an account grants nothing in an organisation: belonging is Organisation''s, selecting an organisation
+    grants nothing, and creating an account never creates an affiliation; omission risks Organisation code deriving belonging or permission from
+    an account, a login or a session.'
+  extract:
+  - text: 'Identity is not the permission authority: access to an organisation''s workspace follows that organisation''s rules; membership is
+      Membership''s; belonging is Organisation''s;'
+  - text: Selecting an organisation sets a working context and grants nothing.
+  - text: Account creation never creates an affiliation or a Membership (D-100, D-101).
+  selection_basis: 'the three Organisation-facing constraints (promoted by the E-3 by-reference review: the earlier exclusion basis named only
+    the contact/login split, delivered by D-101 and D-354, and omitted these; verified verbatim from this row only); Identity''s own responsibilities
+    are residuals. Original selection: the AI curator (O-3). E-3 Principal selection decision RECORDED for this item (batch 7 (by-reference review),
+    2026-12-03; docs/eks/evaluation/20261202-eks-118-e3-selection-review-record.md). The overall E-3 review is in progress; package status stays
+    discovery until E-3 completion'
 - id: D-103
   kind: prohibition; ownership or authority rule
   applicability: Organisation affiliations in the capacity 'Member'
@@ -346,8 +356,8 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
-  exclusion_basis: 'Excluded: a Governance plan approval; its ''Not authorised'' list includes Organisation S4 integration, which later rows (D-433,
-    D-446, D-452) address. By reference.'
+  exclusion_basis: 'Excluded: a Governance plan approval that authorises no Organisation work (its ''Not authorised'' list includes Organisation
+    S4 integration). Organisation''s obligation for the interim root unit is delivered by D-280. By reference.'
   extract: null
 - id: D-339
   kind: decision (Governance interim adapter)
@@ -366,7 +376,8 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
-  exclusion_basis: 'Excluded: concerns a Governance adapter; Organisation''s root-unit identity is delivered by D-280. By reference.'
+  exclusion_basis: 'Excluded: concerns Governance''s interim adapter, which answers only for Platform''s `RoutedOrganisation::current()` organisation;
+    the routing contract Organisation-owned contexts consume is delivered by D-233. By reference.'
   extract: null
 - id: D-354
   kind: ownership or authority rule; prohibition
@@ -417,8 +428,10 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
-  exclusion_basis: 'Excluded by coverage: its prohibition ''No informal or temporary date conversion'' is delivered by D-426''s clause ''no other
-    conversion (D-356 …)''. D-452 Q-E2 narrowly overrides it for one check. By reference.'
+  exclusion_basis: 'Excluded by partial coverage: its prohibition ''No informal or temporary date conversion'' is delivered by D-426''s clause
+    ''no other conversion (D-356 …)'' only for a consumer taking ''today'' as a Governance Day; Organisation''s ownership of the calendar implementation
+    is delivered by D-239 clause 2 and its clock by D-418. D-452 Q-E2 narrowly overrides it for one check. By reference: read the source for any
+    date conversion outside that route.'
   extract: null
 - id: D-369
   kind: ownership or authority rule; invariant
@@ -780,8 +793,8 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
-  exclusion_basis: 'Excluded by coverage: its safeguard ''(5) the bootstrap binding is never cited as authority'' is delivered by D-433''s clause.
-    By reference.'
+  exclusion_basis: 'Excluded: safeguards (1) to (4) govern the registrar''s recording of its own designation (the registrar''s authority is delivered
+    by D-148), and the row authorises no adapter, part type or act; safeguard (5) is delivered by D-433 clause 3. By reference.'
   extract: null
 - id: D-392
   kind: ownership or authority rule; prohibition
@@ -827,7 +840,9 @@
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
-  exclusion_basis: 'Excluded: enforced by the A-3 architecture ratchet (test). By reference.'
+  exclusion_basis: 'Excluded: its obligation is met at the source commit (the Governance answer types are listed in tests/Architecture/baselines/published-language.json),
+    and the A-3 ratchet fails any cross-context import of an unlisted type. LIMITATION: ''No Governance Domain type is ever listed'' is not enforced
+    by the ratchet (it checks only that a listed type exists); read the source before changing that list. By reference.'
   extract: null
 - id: D-413
   kind: invariant
@@ -1116,6 +1131,8 @@
   text: Plan-approval rows (D-278, D-335, D-433, D-446, D-452) carry substance that lives in the plans they approve; only the row text is curated.
 residuals:
 - 'D-75: XD-3 conditions C-1 … C-5 and open questions (read the act)'
+- 'D-102: Identity''s own responsibilities (registration, login-address verification, authentication, recovery, suspension, sessions, claims,
+  sign-in discovery) and the rest of the ''not the permission authority'' list'
 - 'D-233: routing details (D-2 … D-4) and its Stage-B condition'
 - 'D-354: the consequence for D-351 (Newsletter Release 1 needs a small Organisation contact-profile query before S4, with the interim ''all members
   belong to the root unit'' audience answer, D-114; its contract is a tactical design item; nothing is authorised)'
@@ -1151,4 +1168,4 @@
 residuals_note: residuals are binding content delivered by reference only; the list is non-exhaustive
 curation_note: Curated by the EKS session (AI curator, O-3) on 2026-12-02 under G-2 (E-1). The curator knew the evaluation task (PBDIGIT-430,
   Organisation calendar) when judging criticality; R-c was applied context-wide, not to that task, but the knowledge is a stated limitation for
-  E-6. Critical 29 of 40. E-3 (human selection review) is pending; status stays 'discovery' until then
+  E-6. Critical 30 of 40. E-3 (human selection review) is pending; status stays 'discovery' until then
```

**Next:** the Principal decides the six changes (or keeps any basis as it is); then the 9 outside-scope items.

### By-reference review — PRINCIPAL DECISION (2026-12-03)
The Principal, verbatim (answer to the decision question): **"Approve all (Recommended)"**. Recorded: D-102 promoted to critical with its three clauses; the bases of D-335, D-339, D-356, D-391 and D-408 corrected as proposed; D-179, D-278, D-375, D-416 and D-453 kept. The diff above (`8825e3861`; 81/81 VERBATIM; 30 critical) is approved for application **at E-3 completion**. Not applied now; the package (`082b0ec9…`) is unchanged.

### Outside-scope items (2026-12-03): the 9 completeness rows — curator's evidence and recommendations (Principal decisions PENDING)
The scope is not widened (plan condition (5)). The disposition says only how E-6 treats a logged need that one of these rows answers: **Missing** (the package does not deliver the operative content), or **adequately handled** (a delivered clause already carries what an implementer needs). Checked against the approved Batch 1–6 and by-reference proposal (`gen_b7.py`; 81/81 VERBATIM).

| Item | What the row decides (source at `94467bcbf`) | What the package delivers | Recommendation |
|---|---|---|---|
| D-414 | Held import rows resolved by cause: data problems only by a new attested package; correspondence by the founding registrar's audited, challengeable decision; the registrar never decides membership facts; no merging | only the citation "(D-414 (i))" in D-446 and D-413 | **Missing** (operative for S-5, the import work in progress) |
| D-276 | `UnitsAsAt` is a read port **owned by Organisation**; the interim adapter knows only the root unit; S4 replaces it in the same commit that creates the unit store, keeping the root identity | D-280 clauses 1–3 (identity, S4 creates it with that id, the contract test) | **Missing** (port ownership and the retirement rule) |
| D-251 | only the Human Arb Chief approves a production migration, for now | D-288: "the Human Arb Chief alone decides the later signing (D-251, D-254)" | **Adequately handled** |
| D-254 | the baseline is every existing migration, signed once by the Human Arb Chief; the agent prepares unsigned material only | D-288's lock and the same clause | **Adequately handled** (the lock and the signer are delivered; "unsigned material only" follows from the lock) |
| D-164 | ARB act: one central database plus one database per organisation; all of an organisation's business data (person records, affiliations, units, belonging …) in its own database; the central association establishes nothing | D-233 (routing contract) only | **Missing** (where Organisation's data lives) |
| D-343 | Membership → Organisation contract for supplied placement information approved in principle; mechanism and schema not chosen | nothing | **Missing** (low likelihood; nothing is implementable yet) |
| D-370 | "Registration" in D-276 and D-336 means the organisation's founding date; it is the historical boundary for root-unit existence; the joining date never redefines history | D-371: "the PublicDigit joining date is never used (D-370 unchanged on this point)" | **Missing** for the meaning of "registration" (the joining-date rule is delivered) |
| D-380 | P1 lifecycle gates A–F; no gate implies the next; acceptance ≠ merge ≠ push ≠ production migration ≠ sending | nothing | **Missing** (the plan's risk row already names it a legitimate Missing) |
| D-420 | two-phase `UnitsAsAt`: `prepare` does all cross-context I/O before the Governance lock; `asAt` answers from memory; binds S4's future adapter | D-280 clause 3 (the contract test) only | **Missing** (the two-phase contract S4's adapter must meet) |

Tally: 7 Missing, 2 adequately handled.

**One interpretation to confirm.** §7's class definition says *Missing* is knowledge "inside the approved scope note"; these rows are outside it, while the plan's risk row (line 200) calls a need for D-370 or D-380 "a legitimate **Missing** result". Recommendation: the E-6 evaluator reports such needs as **Missing**, marked *outside scope*, so that the scope's limits are visible separately from the curation's own recall. This adds a mark to the report and no new class or metric.

**Not a recommendation now:** whether D-414, D-276, D-164 or D-420 belong in a later scope revision is a question for after the pilot (trigger (b)); the scope stays as approved.

### Outside-scope items — PRINCIPAL DECISION (2026-12-03)
The Principal, verbatim (answer to the decision question): **"Approve all (Recommended)"**. Recorded: D-414, D-276, D-164, D-343, D-370, D-380 and D-420 are **Missing** for E-6; D-251 and D-254 are **adequately handled** by D-288's delivered clause. The E-6 evaluator reports a need answered only by one of these rows as *Missing*, marked *outside scope* (a reporting mark; no new class or metric). The scope is not widened.

**All E-3 decisions are now taken:** 29 critical items (Batches 1–6), 11 by-reference items, 9 outside-scope items. Remaining E-3 steps (no decision content): re-pin `reviewed_at_commit` to the current source, re-verify every extract, and present the consolidated diff for the Principal's approval to apply. Applying the package, setting it to reviewed and E-4 … E-9 are not authorised by these decisions.

### Re-pin and consolidated verification (2026-12-03)
- **Source moved** from `94467bcbf` to `590d20a75` (the current HEAD) by 23 appended rows, D-473 … D-495, and the "Next free" line (the only deleted line). No existing row changed, and none of the 23 rows cites any of the 40 in-scope items or D-420. Provenance line numbers are identical at both commits. `CLAUDE.md`, `.claude/CLAUDE.md` (external dependency of D-288), the context map, the XD-3 act and `published-language.json` are unchanged; all 11 `test_refs` exist at `590d20a75`.
- **Re-pinned proposal** (`gen_final.py`, scratchpad): `reviewed_at_commit` and every provenance commit `590d20a75`; revision "8 (E-3 complete: all decisions applied; proposed)"; the "E-3 review is in progress" wording becomes "E-3 decisions complete (2026-12-03); package status stays discovery until the Principal sets it". The re-pin delta against the approved proposal changes only commit ids and that wording (+89 / −88 lines).
- **Verification:** `parse_package` accepts it; **EKS-110 `verify_extracts`: 81/81 VERBATIM at `590d20a75`**; 40 items, **30 critical** (29 + D-102), at most 3 clauses each; status `discovery`. Proposal sha256 `e7795333c3e3c8c5…`.
- **Consolidated change against the live package** (`082b0ec9…`, revision 1): +264 / −129 lines by a count that missed removed list lines (corrected at application: `git diff --stat` +264 / −133, including the header line); extracts changed in 19 items (D-102, D-103, D-148, D-233, D-239, D-280, D-354, D-371, D-372, D-373, D-376, D-377, D-378, D-379, D-413, D-418, D-426, D-433, D-452). Every part of it is one of the confirmed diffs recorded above (Batches 1–6, the by-reference review) plus this re-pin.
- **Not changed by applying:** the scope (40 rows), K-1 (carried), `status: discovery`. The file's header comment ("candidate … (E-1). NOT reviewed, NOT approved.") is kept, with the E-1 wording updated to state that the E-3 decisions are applied and the status is not set to reviewed.

**Next:** the Principal's approval to apply the proposal to `docs/knowledge/portal/packages/organisation.yaml`. E-4 … E-9 and the reviewed status remain separate decisions.

### Application — PRINCIPAL DECISION AND EXECUTION (2026-12-03)
The Principal, verbatim (answer to the application question): **"Apply (Recommended)"**. Not chosen: "Apply and set reviewed".
- **Applied** to `docs/knowledge/portal/packages/organisation.yaml`: the re-pinned proposal, with the header's first line changed to "EKS-118 Organisation pilot: briefing-index package; E-3 selection review decisions applied (2026-12-03). Status discovery: NOT set to reviewed, NOT approved." `git diff --stat`: +264 / −133. New sha256 `e5db3dd68419b06c…` (was `082b0ec9…`).
- **Checks on the applied file:** `parse_package` accepts it; **EKS-110 81/81 VERBATIM** at `590d20a75`; `npm run knowledge-lint` passes (37 documents); `engineering_path` tests 779/779.
- **Unchanged:** `status: discovery`; the 40-row scope; K-1 carried.
- **Not done (separate decisions):** setting `status: reviewed` (the plan's E-3 step ends with it); E-4 … E-9; any briefing run against the applied package.

### K-1 package correction after D-496 — proposal (2026-12-03; NOT applied; Principal approval PENDING)
**Source verified:** D-496 at `ad643b0d2` (§11.293): (1) each row governs at the status it states; (2) the header and §11 status line describe the record as opened on 8–9 November, superseded in effect by D-173 and D-214; (3) D-25 and D-102 remain provisional working decisions; (4) no other row's status changes. A dated header note (record line 5) points to D-496; the header and §11 texts are kept. The commit changes only the note, the new row and the "Next free" line (9 insertions, 1 deletion); D-25 and D-102 are untouched. The record is identical at `ad643b0d2` and HEAD `ec30bd34b`.

**Proposal** (`gen_k1.py`, scratchpad; the applied revision 8 generator with only these changes):
- K-1 closed: `conflicts: []`; `conflicts_note` records "K-1 … is closed by D-496 (the Principal, 2026-12-03): each row governs at the status it states."
- `criticality_depends_on` (first entry) rewritten: critical markings no longer depend on a reading of authority; "Critical (R-c) means the item must be delivered; it says nothing about the item's standing, which `authority` states (e.g. D-102 is a provisional working direction, D-496 (3))". The G-1 entry is unchanged.
- Every `authority` (40): "Unresolved (conflict K-1)" and the header/§11 quotations removed; the row's own capacity and date kept verbatim; D-496 cited. D-75 keeps its ARB act. **D-102 adds:** "Standing: a provisional working direction, not a ratified decision (D-106 act §2; D-496 (3)); critical here means it must be delivered, not that it is ratified."
- Every `status_basis` (40): the §11 quotation replaced by "each row states its own status in prose (D-496)"; gap G-1 kept.
- Re-pinned to `ad643b0d2`: provenance lines +2 (the header note), commits; `external_dependencies` re-assessed at that commit (the CLAUDE.md files, context map, XD-3 act, `published-language.json` and the Organisation architecture tests are unchanged since `590d20a75`). Revision "9 (K-1 closed by D-496; proposed)".
- **Unchanged:** the 40 items, the 30 critical markings, every extract and selection/exclusion basis, residuals, gaps, `status: discovery`.

**Verification:** `parse_package` accepts it; **EKS-110 81/81 VERBATIM at `ad643b0d2`**; 40 items, 30 critical, `conflicts` empty. Semantic checks (by search, then reading each hit): "Unresolved" 0, "conflict K-1" 0, "Reading A/B" 0; every "ratif…" occurrence is D-102's own provenance ("not yet a ratified architecture decision"), D-102's new standing sentence, or D-103's extract about the ratified CR-01 contract (correct); no working decision is described as ratified; D-25 is in no item. Per-item fields changed: only `provenance`, `authority`, `status_basis` (40 each). knowledge-lint registers only the `knowledge_id`, which does not change; it is run at application. **Proposed file sha256 `948a70e0879493d58197384d7dab9f414df0087ac3fe18bcb97657e562a8f43f`** (live: `e5db3dd6…`).

**Limitation (unchanged, G-1):** "as the row states it" points to the row; the package does not extract each row's own status phrase as data (only D-75's ARB marking and D-102's standing are stated). Closing G-1 is a product-record matter.

<details><summary>Exact proposed diff against the live package (938 lines)</summary>

```diff
@@ -3,7 +3,7 @@
 package: organisation-governing-knowledge
 knowledge_id: PKG-ORGANISATION-GOVERNING-PILOT
 product: publicdigit
-revision: '8 (E-3 complete: all decisions applied; proposed)'
+revision: 9 (K-1 closed by D-496; proposed)
 status: discovery
 scope:
   context: organisation
@@ -11,7 +11,7 @@
   - app/Contexts/Organisation/**
 owner: 'product (PublicDigit / the Principal); Option A: no named maintainer'
 maintenance: 'triggers (b), (d), (e) of EKS-99 D-Q1-5 (owner of (b) and (e): the Principal, O-2)'
-reviewed_at_commit: 590d20a75
+reviewed_at_commit: ad643b0d2
 selection: 'EKS-118 plan §13 Annex A (approved, P2-3): every decision row cited by app/Contexts/Organisation code at 2f552ac1a (39), plus the
   context-map anchor D-103; 40 items'
 critical_rule: 'contract v1 §2.5: R-c applicability, R-a kinds, R-b up to three verbatim clauses; C-1 (b)'
@@ -19,15 +19,14 @@
   (C-1 (b))
 external_dependencies:
 - text: .claude/CLAUDE.md and CLAUDE.md (database rules)
-  assessed_at_commit: 590d20a75
+  assessed_at_commit: ad643b0d2
   used_by: 'D-288 (assessed: NOT adequate coverage; the L1 text forbids destructive commands on the development database and does not state the
     production migration lock)'
   reassessment_trigger: any change to the CLAUDE.md database or migration rules
 criticality_depends_on:
-- 'K-1: every critical marking except D-75 assumes the row''s recorded Principal act can govern (Reading A). Under Reading B (header and §11 status
-  line govern; only ARB-marked rows and rows covered by a ratification act carry a ratified basis) the critical set is {D-75}: no other in-scope
-  row is ARB-marked, and no ratification act covering one was found (checked 2026-12-02: ratification documents and the ARB rulings log). If K-1
-  is decided as Reading B, the critical set must be re-derived (trigger (b))'
+- 'K-1 is closed by D-496 (each row governs at the status it states): the critical markings do not depend on a reading of the record''s authority.
+  Critical (R-c) means the item must be delivered; it says nothing about the item''s standing, which `authority` states (e.g. D-102 is a provisional
+  working direction, D-496 (3))'
 - 'Status unknown (G-1): rows whose gates or restrictions may have been executed or lifted since (e.g. D-371''s production gate, D-378''s EP-01
   restriction) stay critical because their status is not recorded; D-288''s lock is recorded as still in force (D-454)'
 consumer_contract: 'contract v1 §2.4: rely on references resolving at reviewed_at_commit and verbatim extracts; do not assume completeness, currency
@@ -44,15 +43,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 670
-    commit: 590d20a75
+    line: 672
+    commit: ad643b0d2
     capacity_date: 'direct: "Yes I accept XD-3"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct: "Yes I accept XD-3"''. The row is marked ARB, so under both readings of K-1 it carries an ARB
-    basis; its act is `2026-11-09-identity-xd3-arb-act.md` (named in the row). Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct: "Yes I accept XD-3"''. Each row of the decision record governs at the status it
+    states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on 8–9
+    November 2026. The row is marked ARB; its act is `2026-11-09-identity-xd3-arb-act.md` (named in the row).'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -70,16 +67,14 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 831
-    commit: 590d20a75
+    line: 833
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as worded; B decide ownership now, mechanism
       later; C leave it open)'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as worded; B decide
-    ownership now, mechanism later; C leave it open)''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as
+    worded; B decide ownership now, mechanism later; C leave it open)''. Each row of the decision record governs at the status it states itself
+    (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -99,21 +94,20 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 837
-    commit: 590d20a75
+    line: 839
+    commit: ad643b0d2
     capacity_date: 'via paste, accepted: the Principal DDD Architect''s notes of 2026-11-10 ("Identity … should not own all authorisation decisions";
       "record this as an accepted working architectural direction … not yet a ratified architecture decision"), accepted by the Principal ("I
       accept the recommendations written in the document"). Recorded with two precisions by the recorder: "e-mail verification" read as login-address
       verification; "organisation discovery and selection" split into Identity''s discovery mechanism and a session working context.'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''via paste, accepted: the Principal DDD Architect''s notes of 2026-11-10 ("Identity … should not own all
-    authorisation decisions"; "record this as an accepted working architectural direction … not yet a ratified architecture decision"), accepted
-    by the Principal ("I accept the recommendations written in the document"). Recorded with two precisions by the recorder: "e-mail verification"
-    read as login-address verification; "organisation discovery and selection" split into Identity''s discovery mechanism and a session working
-    context.''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''via paste, accepted: the Principal DDD Architect''s notes of 2026-11-10 ("Identity … should
+    not own all authorisation decisions"; "record this as an accepted working architectural direction … not yet a ratified architecture decision"),
+    accepted by the Principal ("I accept the recommendations written in the document"). Recorded with two precisions by the recorder: "e-mail
+    verification" read as login-address verification; "organisation discovery and selection" split into Identity''s discovery mechanism and a
+    session working context.''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing
+    K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026. Standing: a provisional working direction,
+    not a ratified decision (D-106 act §2; D-496 (3)); critical here means it must be delivered, not that it is ratified.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -136,17 +130,15 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 843
-    commit: 590d20a75
+    line: 845
+    commit: ad643b0d2
     capacity_date: 'via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection", recommended in the Principal DDD Architect''s
       note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I accept the recommendations written in the document")'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection", recommended in
-    the Principal DDD Architect''s note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I accept the recommendations
-    written in the document")''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection",
+    recommended in the Principal DDD Architect''s note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I
+    accept the recommendations written in the document")''. Each row of the decision record governs at the status it states itself (D-496, the
+    Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -167,14 +159,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1002
-    commit: 590d20a75
+    line: 1004
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-10: "Founding registrar by act (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-10: "Founding registrar by act (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-10: "Founding registrar by act (Recommended)"''. Each row of the decision
+    record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -195,14 +186,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1181
-    commit: 590d20a75
+    line: 1183
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-11: "Security notice to login address (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-11: "Security notice to login address (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-11: "Security notice to login address (Recommended)"''. Each row of the
+    decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status
+    line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -215,16 +205,15 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1629
-    commit: 590d20a75
+    line: 1631
+    commit: ad643b0d2
     capacity_date: 'direct: "I accept the recommendations" (Principal DDD review of task 10 Stage A, recommending D-1 A, D-2 A, D-3 and D-4 as
       proposed, plus the consistency condition), 2026-11-14'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct: "I accept the recommendations" (Principal DDD review of task 10 Stage A, recommending D-1 A,
-    D-2 A, D-3 and D-4 as proposed, plus the consistency condition), 2026-11-14''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct: "I accept the recommendations" (Principal DDD review of task 10 Stage A, recommending
+    D-1 A, D-2 A, D-3 and D-4 as proposed, plus the consistency condition), 2026-11-14''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -244,15 +233,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1677
-    commit: 590d20a75
+    line: 1679
+    commit: ad643b0d2
     capacity_date: 'direct: "I accept the recommendations written in the document" (the document: "Q-4 APPROVED: Option A"), 2026-11-15'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct: "I accept the recommendations written in the document" (the document: "Q-4 APPROVED: Option A"),
-    2026-11-15''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct: "I accept the recommendations written in the document" (the document: "Q-4 APPROVED:
+    Option A"), 2026-11-15''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing
+    K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -271,14 +258,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1832
-    commit: 590d20a75
+    line: 1834
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-17: "Approve"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-17: "Approve"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-17: "Approve"''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -290,14 +276,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1843
-    commit: 590d20a75
+    line: 1845
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-17: "Derived from the org id"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-17: "Derived from the org id"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-17: "Derived from the org id"''. Each row of the decision record governs
+    at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record
+    as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -318,14 +303,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 1887
-    commit: 590d20a75
+    line: 1889
+    commit: ad643b0d2
     capacity_date: 'direct, 2026-11-18: "Option B"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''direct, 2026-11-18: "Option B"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''direct, 2026-11-18: "Option B"''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -344,15 +328,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2152
-    commit: 590d20a75
+    line: 2154
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-19: "Governance S3-1c plan revision 3 is approved for development and testing."'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-19: "Governance S3-1c plan revision 3 is approved for development and testing."''.
-    Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-19: "Governance S3-1c plan revision 3 is approved for development and
+    testing."''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s
+    header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -365,14 +347,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2184
-    commit: 590d20a75
+    line: 2186
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-21: "F-01 gate … = Option 3 + re-review (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-21: "F-01 gate … = Option 3 + re-review (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-21: "F-01 gate … = Option 3 + re-review (Recommended)"''. Each row of
+    the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status
+    line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -385,15 +366,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2245
-    commit: 590d20a75
+    line: 2247
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-23: "(a)" (keep the existing model: the organisation''s member profile holds the contact address)'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-23: "(a)" (keep the existing model: the organisation''s member profile holds the contact
-    address)''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-23: "(a)" (keep the existing model: the organisation''s member profile
+    holds the contact address)''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing
+    K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -416,15 +395,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2254
-    commit: 590d20a75
+    line: 2256
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-23: "Q-S3D-3 — bring forward the minimum Organisation calendar capability" (recommendation accepted)'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-23: "Q-S3D-3 — bring forward the minimum Organisation calendar capability" (recommendation
-    accepted)''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-23: "Q-S3D-3 — bring forward the minimum Organisation calendar capability"
+    (recommendation accepted)''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing
+    K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -439,16 +416,14 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2323
-    commit: 590d20a75
+    line: 2325
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: DM-7 Option A; "timezone must be set in organisation''s setting by the organsiation onwer or administrator
       of the organisation"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: DM-7 Option A; "timezone must be set in organisation''s setting by the organsiation
-    onwer or administrator of the organisation"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: DM-7 Option A; "timezone must be set in organisation''s setting
+    by the organsiation onwer or administrator of the organisation"''. Each row of the decision record governs at the status it states itself
+    (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -467,14 +442,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2334
-    commit: 590d20a75
+    line: 2336
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: D1 "Yes — allow established existence"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: D1 "Yes — allow established existence"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: D1 "Yes — allow established existence"''. Each row of the decision
+    record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -493,14 +467,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2335
-    commit: 590d20a75
+    line: 2337
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: D2 "Record with declared conflict"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: D2 "Record with declared conflict"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: D2 "Record with declared conflict"''. Each row of the decision record
+    governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -520,14 +493,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2336
-    commit: 590d20a75
+    line: 2338
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: D3 "No automatic date from a period"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: D3 "No automatic date from a period"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: D3 "No automatic date from a period"''. Each row of the decision
+    record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -549,14 +521,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2337
-    commit: 590d20a75
+    line: 2339
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: D4 "Timezone only from its establishment instant"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: D4 "Timezone only from its establishment instant"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: D4 "Timezone only from its establishment instant"''. Each row of
+    the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status
+    line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -575,14 +546,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2351
-    commit: 590d20a75
+    line: 2353
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: PD-1 acknowledged'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: PD-1 acknowledged''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: PD-1 acknowledged''. Each row of the decision record governs at
+    the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record
+    as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -594,14 +564,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2352
-    commit: 590d20a75
+    line: 2354
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: U-1 Option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: U-1 Option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: U-1 Option A''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -623,14 +592,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2353
-    commit: 590d20a75
+    line: 2355
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: U-2 Option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: U-2 Option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: U-2 Option A''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -650,14 +618,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2354
-    commit: 590d20a75
+    line: 2356
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: U-3 Option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: U-3 Option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: U-3 Option A''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -677,14 +644,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2355
-    commit: 590d20a75
+    line: 2357
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: PQ-4 Option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: PQ-4 Option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: PQ-4 Option A''. Each row of the decision record governs at the
+    status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened
+    on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -704,14 +670,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2357
-    commit: 590d20a75
+    line: 2359
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: PQ-1 Option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: PQ-1 Option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: PQ-1 Option A''. Each row of the decision record governs at the
+    status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened
+    on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -729,14 +694,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2408
-    commit: 590d20a75
+    line: 2410
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: A-2 approved as recommended'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: A-2 approved as recommended''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: A-2 approved as recommended''. Each row of the decision record governs
+    at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record
+    as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -756,14 +720,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2409
-    commit: 590d20a75
+    line: 2411
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: A-3 approved as recommended'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: A-3 approved as recommended''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: A-3 approved as recommended''. Each row of the decision record governs
+    at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record
+    as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -782,14 +745,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2411
-    commit: 590d20a75
+    line: 2413
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: A-5 approved with safeguards 1–5'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: A-5 approved with safeguards 1–5''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: A-5 approved with safeguards 1–5''. Each row of the decision record
+    governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -802,14 +764,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2424
-    commit: 590d20a75
+    line: 2426
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-26: PDR-1 Option A accepted, with safeguards 1–10'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-26: PDR-1 Option A accepted, with safeguards 1–10''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-26: PDR-1 Option A accepted, with safeguards 1–10''. Each row of the
+    decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status
+    line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -829,14 +790,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2495
-    commit: 590d20a75
+    line: 2497
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: PD-6 B'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: PD-6 B''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: PD-6 B''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -850,14 +810,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2531
-    commit: 590d20a75
+    line: 2533
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: DB-2 option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: DB-2 option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: DB-2 option A''. Each row of the decision record governs at the
+    status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened
+    on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -876,14 +835,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2546
-    commit: 590d20a75
+    line: 2548
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: PD-2 option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: PD-2 option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: PD-2 option A''. Each row of the decision record governs at the
+    status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened
+    on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -896,14 +854,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2548
-    commit: 590d20a75
+    line: 2550
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: PD-4 option A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: PD-4 option A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: PD-4 option A''. Each row of the decision record governs at the
+    status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened
+    on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -922,14 +879,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2649
-    commit: 590d20a75
+    line: 2651
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: "Defer P3b-1 too (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: "Defer P3b-1 too (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: "Defer P3b-1 too (Recommended)"''. Each row of the decision record
+    governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -952,14 +908,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2692
-    commit: 590d20a75
+    line: 2694
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-27: "Approve all, start S-6c-1 (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-27: "Approve all, start S-6c-1 (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-27: "Approve all, start S-6c-1 (Recommended)"''. Each row of the decision
+    record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -981,14 +936,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2770
-    commit: 590d20a75
+    line: 2772
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-28: "Approve all, start S-3 (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-28: "Approve all, start S-3 (Recommended)"''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-28: "Approve all, start S-3 (Recommended)"''. Each row of the decision
+    record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe
+    the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -1009,15 +963,13 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2776
-    commit: 590d20a75
+    line: 2778
+    commit: ad643b0d2
     capacity_date: 'Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Allow, assigned once (Recommended)"'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Allow, assigned once (Recommended)"''. Unresolved
-    (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Allow, assigned once (Recommended)"''.
+    Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header
+    and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -1035,16 +987,15 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2806
-    commit: 590d20a75
+    line: 2808
+    commit: ad643b0d2
     capacity_date: 'The Principal, 2026-11-29: "Approve all as recommended (Recommended)", on the Principal DDD Architect''s review of Rev 2 ("I
       follow the writing"); recorded by Session A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''The Principal, 2026-11-29: "Approve all as recommended (Recommended)", on the Principal DDD Architect''s
-    review of Rev 2 ("I follow the writing"); recorded by Session A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''The Principal, 2026-11-29: "Approve all as recommended (Recommended)", on the Principal
+    DDD Architect''s review of Rev 2 ("I follow the writing"); recorded by Session A''. Each row of the decision record governs at the status
+    it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record''s header and §11 status line describe the record as opened on
+    8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: true
@@ -1067,16 +1018,14 @@
   source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
   provenance:
     file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
-    line: 2812
-    commit: 590d20a75
+    line: 2814
+    commit: ad643b0d2
     capacity_date: 'The Principal, 2026-11-30: "Fix all, test-first (Recommended)" and "Accept, disclose it (Recommended)"; recorded by Session
       A'
-  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s
-    §11 status line (record line 578) reads ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation,
-    except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model
-    document §26).''; Capacity / date: ''The Principal, 2026-11-30: "Fix all, test-first (Recommended)" and "Accept, disclose it (Recommended)";
-    recorded by Session A''. Unresolved (conflict K-1).'
-  status_basis: 'not stated as data: the decision record has no structured status (gap G-1). The §11 status line says ''Working decisions only'';
+  authority: 'as the row states it: Capacity / date: ''The Principal, 2026-11-30: "Fix all, test-first (Recommended)" and "Accept, disclose it
+    (Recommended)"; recorded by Session A''. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03,
+    closing K-1); the record''s header and §11 status line describe the record as opened on 8–9 November 2026.'
+  status_basis: 'not stated as data: the decision record has no structured status (gap G-1); each row states its own status in prose (D-496);
     whether the row''s conditions are executed is not recorded in the record'
   superseded_by: not recorded
   critical: false
@@ -1094,20 +1043,10 @@
 - tests/Architecture/OrganisationProvisioningProcessTest.php
 - tests/Architecture/OrganisationQueueArchitectureTest.php
 - tests/Architecture/OrganisationRoutingDefaultConnectionTest.php
-conflicts:
-- id: K-1
-  dec1_type: 5 conflict between records (escalated to the Principal)
-  text: 'The decision record''s authority is not uniform: its header and the §11 status line say the rows are PROPOSED working decisions, none
-    ratified except where marked ARB, while each row records a Principal act. Reading A: the rows'' recorded acts govern. Reading B: the header
-    and status line govern. Unresolved; the Principal''s product decision (EKS-99 D-Q1-7: carried)'
-  evidence:
-  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L3: ''PROPOSED discovery evidence.
-    Not accepted, not ratified.'''
-  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L578 (§11, holds all 40 rows):
-    ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by
-    the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'''
-conflicts_note: 'found by inspection only (gap G-2). Source-declared qualifications, not conflicts: D-452 Q-E2 narrowly overrides D-356 and D-426
-  (1) for the founding-registrar authority check only; D-433 Q-1 and D-452 address the gate D-376 and D-416 set; D-447 qualifies D-446 Q-S3-6
+conflicts: []
+conflicts_note: 'found by inspection only (gap G-2). K-1 (the record''s header and §11 status line against its rows) is closed by D-496 (the Principal,
+  2026-12-03): each row governs at the status it states. Source-declared qualifications, not conflicts: D-452 Q-E2 narrowly overrides D-356 and
+  D-426 (1) for the founding-registrar authority check only; D-433 Q-1 and D-452 address the gate D-376 and D-416 set; D-447 qualifies D-446 Q-S3-6
   for the registrar''s record'
 gaps:
 - id: G-1
```
</details>

### K-1 package correction — PRINCIPAL DECISION AND APPLICATION (2026-12-03)
The Principal, verbatim: **"Apply (Recommended)"** (not chosen: "Apply and set reviewed"). Applied to `docs/knowledge/portal/packages/organisation.yaml`, revision 9, sha256 `948a70e0879493d58197384d7dab9f414df0087ac3fe18bcb97657e562a8f43f` (was `e5db3dd6…`), byte-identical to the proposal. Checks on the applied file: `parse_package` accepts it; EKS-110 81/81 VERBATIM at `ad643b0d2`; knowledge-lint passes; `engineering_path` 779/779. `status: discovery` unchanged; `reviewed`, E-4 … E-9 remain separate decisions.

### E-3 close and E-4 (2026-12-03)
The Principal, verbatim: **"set reviewed and authorise E-4"**. Executed: the package `status` set to the plan §4 convention (`'reviewed; index, not authority; display-only ARB act R-104 …; not approved; act not verified by EKS'`); ARB ruling **R-104** appended to `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md` (act text drafted by the EKS session from that instruction); the portal README lists the package. Content unchanged (revision 9, 81/81 VERBATIM; file sha256 now `5e539b2b…`, status and header line only); knowledge-lint passes; 779/779. **E-3 and E-4 are complete.** E-5 … E-9 are not authorised.

## Addendum (2026-12-04): completeness-list omission found by E-6
- **Finding (E-6 report `docs/eks/evaluation/20261204-eks-118-e6-independent-evaluation.md` §10.4, `0a943d8d7`; verified by the curator):** the list of known relevant decisions outside the approved scope (above, nine rows) did not name **D-421** (PL-13 P2/P3 plan Rev 2.3, which holds R2-3), **D-424** (P2 accepted, including PHP's IANA zone rules with `ZoneRulesUnusable`) or **D-471** (designates PBDIGIT-430 and names `PhpIanaZoneRules::isKnown`). All three govern the file the designated pilot task changed; they answer E-6 needs #1, #3, #4, #10 and #20. The list anticipated D-370 and D-380; no logged need required them.
- **Responsibility:** the curator's miss (the EKS session prepared the list; the curation note shows the task was known).
- **Decision:** the Principal, 2026-12-04, on the E-6 report §15: (1–2) counts accepted as reported ("Accept as reported"): 14 in scope, R 2 · A 1 · P 4 · M 7, #24 Partial; (3) the "outside scope" mark extends to D-421, D-424, D-471 and D-499 ("Confirm the extension"): the E-3 rule is general, the list of nine was a completeness check; (4) the E-3 list omission is recorded against E-3 ("Record it"); (5–6) "Note both, edit nothing": the D-S2 (a) premise is noted at PBDIGIT-430 acceptance (Session A), commit times bind for the needs log, the evaluated files stay unedited, and future needs logs use clock-read times or state that commit times bind.
- **Effect:** none on the decisions recorded above or on the package (not rewritten, not widened). It is evidence for gap G-3 (selection by code citation).
