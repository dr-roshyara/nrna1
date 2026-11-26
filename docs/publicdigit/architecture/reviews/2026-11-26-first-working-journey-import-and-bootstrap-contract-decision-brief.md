# First working journey: import contract and bootstrap authority (decision brief, revised)

| | |
|---|---|
| **Status** | **DECISION BRIEF.** The brief's text decides nothing; its decisions are in the register.<br>**A-1 … A-5 APPROVED by the Principal on 2026-11-26 and recorded as D-387 … D-391** (register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` §11.206): A-1 → D-387, A-2 → D-388, A-3 → D-389, A-4 → D-390, A-5 → D-391.<br>**Still open:** the implementation-contract candidates (§9 B, incl. the row-to-membership correspondence mechanism) and **C-1**. **No implementation is authorised** |
| **Author** | Session A, read-only; **not an independent review**. Builds on Session A's DM-1 … DM-8 brief §3, Session C's first-journey brief, D-383 … D-386 and the advisory-review provenance record (2026-11-26) |
| **Labels** | **ACCEPTED** · **PDR** (Principal decision required) · **REC** (recommendation) · **ICC** (implementation contract candidate, for the plan) · **NOT AUTHORISED** |

**Revision note (2026-11-26, rev 2).** Refined in place after the Principal DDD Architect's review. Changes:
- **Attestation:** the package, the validation snapshot and the executable set are now bound together (§3).
- **Corrections:** complete and supplemental packages are distinguished; there is no delta model (§4).
- **Rows:** the business meaning of duplicate, already-recorded and held rows is defined (§4).
- **Orchestration:** business ownership is separated from execution and recovery mechanics, and the failure cases go to the plan (§5).
- **Standing:** the statute basis is represented once, as a determination with an explicit cohort (§6).
- **Self-designation:** the safeguards are made precise (§7).
- **Pilot:** the pilot selection moves to a separate prerequisite (§8).
- **Decision table:** split into A, B and C (§9).
- **Critical path:** re-derived from D-351 and D-356 (§10).

Rev 1 was never committed, so it is not kept. Its substance is carried forward here.

**Revision note (rev 3, 2026-11-26): a focused correction pass after the Principal DDD Architect's review of rev 2.**
- **Dates kept apart:** register truth, the recorded fact, current standing and audience eligibility, each with the date it is evaluated at (§3, §6).
- **"Already recorded":** split into a policy recommendation and a technical comparison contract. **Verified:** Membership stores no member number, so this is a gap (§4).
- **Supplemental packages:** the boundary is made explicit (§4).
- **PL-13 status corrected** (§10).
- **Governance capabilities:** the minimum ones are separated from those merely convenient to deliver together (§10).

**A-1 … A-5 are unchanged in substance.**

**Revision note (rev 4, 2026-11-26): a decision-boundary consistency pass.**
- **A-2 and the §4 outcomes:** reworded as a business principle ("the same member", "corresponds to a recorded membership") without the member number. Recognising correspondence (key, scope, uniqueness, comparison) stays a plan prerequisite.
- **A-4's cohort:** expressed in terms of the attested package's rows, not a Membership identifier.
- **Disagreement (2):** brought up to date.
- **A consistency check of A-1 … A-5** against D-148, D-200, D-244, D-345, D-346, D-351, D-355, D-356 and D-383 … D-386, and against PL-13 P2/P3 and I-6: no other inconsistency was found.

**Disagreements, stated first:**
- **(1) A new dependency on PL-13.** The "projected in-force count" needs the organisation's **today**: a term may end between the register's reference date and execution. That ties the import to the PL-13 calendar (D-356 already places PL-13 before S3-1e). It is a dependency, not a decision.
- **(2) The member number (resolved in rev 3/4).** Verified: Membership stores **no** organisation member number (§2). **The decisions are therefore worded without it (rev 4).** How the correspondence between a row and a membership is recognised is a plan prerequisite (§4, B).
- **(3) No commit.** The standing instruction asks for a commit at each step; this task forbids it, and I follow the task.

## 1. Executive summary
- **The first journey works if:**
  - the organisation's competent organ vouches for an **exact package and its validation result**;
  - the import records **only memberships the organ saw** (never more), and **never changes a recorded membership**;
  - standing comes from evidence (a term, or a cited statute determination), so the audience is visible **before** vouching;
  - the first officer's authority chain rests on the founding decision, not on the bootstrap.
- **What you decide:**
  - **five domain decisions (A-1 … A-5, §9);**
  - the pilot (C-1) **later**, as an I-6 prerequisite.
- Everything else is plan material (B).

## 2. Accepted constraints (ACCEPTED)
| Topic | Decisions |
|---|---|
| **Import** | D-383: own register = joining, never legacy migration.<br>D-384: attested recording ≠ admission; standing from evidence.<br>D-345: no known start date → the row is refused.<br>D-346: open-ended only on a filed-rules basis, otherwise "no term recorded", lapsed (D-177 §3).<br>D-163: no platform default term |
| **Authority** | D-148: the registrar records from evidence; recording ≠ deciding.<br>D-167: no default authority.<br>D-355: competence through a resolution part.<br>D-361: designation fields checked by AuthorityCheck.<br>D-196 / D-386: `manage-claims`; the bootstrap grants none |
| **Persons and contacts** | D-101: Organisation owns persons and contacts.<br>D-354: newsletter to the organisation's contact address.<br>ID-06: account linking by claim code only |
| **Order** | D-351: (1) S3-1d ∥ I-4 → (2) S3-1e and Membership completion (incl. import) → (3) Newsletter R1 → (4) S4 → …<br>D-356: PL-13 before S3-1e and R1 |
| **Bootstrap** | D-385: in principle.<br>D-200 (4): named pilot and risk acceptance.<br>D-244 (4): no bootstrap until a go.<br>INV-CLM-2 |
| **Verified code** | Membership:<br>• `Provenance::attested(source, importer, note)` and `Provenance::rule(ruleRef, ruleVersion)` exist, without an import caller;<br>• **the `Member` aggregate holds only its id, the holder (`PersonRef`), the organisation and its fact log, and stores no organisation member number** (`Member.php:19-23`; no member-number field anywhere in `app/Contexts/Membership`).<br>Governance: `FiledDocuments::isFiled`; `RecordingAuthorityPort` unbound (recording fails closed outside tests).<br>PL-13: see §10 for its status |

## 3. Register attestation (PDR → A-1)
**What is bound to what (REC):**

| Element | Meaning |
|---|---|
| **Package P** | an immutable set of register rows as received; identity = package id plus content fingerprint |
| **Reference date d** | the date as of which the organisation declares the register true |
| **Validation snapshot V** | the result of validating P with a named validation version: each row's outcome (§4), plus counts, and an **informational** standing projection at a stated **projection date** (§6). The projection is shown to the organ; **it is not part of what the organ attests as true, and it binds nothing later** |
| **Attesting part** | a resolution part of the competent organ citing **(P id, fingerprint, d, V's identity)**; recorded by the registrar from evidence (D-148, D-355) |
| **Executable set** | **exactly the rows that are Importable in V** |

**Execution rule (REC):**
- execution processes only P's rows that were Importable in V;
- it re-checks each one first;
- if a row's outcome is no longer Importable at execution (for example, a membership for that member has been recorded since), the row is **not** imported and is reported as "changed since attestation".

**So execution may import fewer rows than attested, never more, and never a different row.**

**Not required:** cryptographic signing. The binding is by recorded identifiers and fingerprints, and their storage is ICC.

**A-1 (decide):**
- (i) the competent organ attests one exact package and its validation snapshot;
- (ii) execution may import **fewer** rows than attested (reported), but never more or different ones; anything else needs a new attestation.

**The operator is recorded as the importer and gains no authority.**

## 4. Row outcomes and corrections (PDR → A-2)
**Outcomes (REC):**

| Case | Outcome | Business meaning |
|---|---|---|
| valid row for a member with **no membership yet recorded** in the organisation | **Importable** | an existing membership to be recorded |
| no known start date | **Refused** (D-345) | cannot be recorded without inventing a date |
| invalid shape, or a period instead of a date | **Refused** | not a register fact |
| no term and no applicable statute determination | **Importable, projected lapsed** (D-346) | recorded truthfully as "no term recorded" |
| **the same member appears twice** within P | **Held, every such row** | never "first wins" |
| the row corresponds to a membership **already recorded**, with identical facts | **Already recorded** (neither imported nor an error) | nothing to do |
| the row corresponds to a membership **already recorded**, with different facts | **Held** | the import never changes a recorded membership |
| contradictory values within one row (for example, start after the end) | **Held** | needs human resolution |

**Rules:** no matching on names or contacts; no merging. Refused and held rows are reported and kept outside the membership facts.

**Correspondence is not decided here (rev 4).**
- *"The same member"* and *"corresponds to a recorded membership"* state the **business principle** only.
- **How correspondence is recognised is a technical contract for the plan (ICC below).** That covers the key (the organisation's own member number is the obvious candidate), its scope, uniqueness and comparison.
- **The decision does not make the member number a membership identity or a matching key.**

**"Already recorded": the policy and the technical contract are separate.**
- **Policy (REC, part of A-2):**
  - a row that corresponds to an already-recorded membership is never imported again;
  - if its facts match, it is reported as already recorded;
  - if they differ, it is held.
- **Technical contract (ICC, a plan prerequisite, not implemented):**
  - **Verified:** Membership's `Member` stores no member number (§2), so **nothing can be compared today.**
  - **The plan must establish:**
    - (a) **where the link "organisation member number → recorded membership" lives**: candidates are Membership's own import source record (PBDIGIT-401), which keeps (package, row, member number) against the `MemberId` it produced, or Organisation's person record. **This is to be decided in the plan, from the actual models;**
    - (b) the member number's scope and uniqueness (per organisation);
    - (c) **which recorded facts are compared**, and what "identical" means, defined against the kernel's actual facts (for example, the admission's effective date and its initial term), not against display data;
    - (d) that recognising an already-recorded row **reads** Membership and never writes to an existing membership.
  - **Until (a) … (d) are settled, "already recorded" is a policy, not a contract.**

**Supplemental packages: the boundary.**
- A supplemental package **may only record memberships not yet recorded**, each supported by its own attested package.
- **Through any import (complete or supplemental), never:**
  - a term change;
  - an end of membership;
  - a correction in place;
  - an overwrite;
  - bypassing ordinary Membership acts (Renew, End, Suspend, Restore, Annul, Void).
- **No delta-import model and no further package types are introduced.**

**Corrections (REC):**
- **An attested package is never changed.** A correction is a **new package Q**, validated and attested on its own. Q may be:
  - **complete:** the corrected whole register;
  - **supplemental:** only the corrected rows.
- **Both follow the same rule.** Rows already recorded come out as "already recorded" (if identical) or "held" (if different), so nothing is imported twice and nothing is overwritten.
- **There is no delta model.** Changes to a recorded membership (a term, an end, a correction) go only through ordinary Membership acts (Renew, end, D-163), never through an import.
- **Re-executing the same attested package** imports nothing new: the rows already imported come out as "already recorded".

**A-2 (decide):**
- (i) the outcome table above;
- (ii) **an import only adds memberships for members who have none recorded yet, and never duplicates or changes a recorded one.** How a row's correspondence to a recorded membership is recognised is not part of this decision (ICC);
- (iii) corrections come in a new package (complete or supplemental), attested on its own.

## 5. Orchestration (PDR → A-3; mechanics → B)
**Ownership (REC):**

| Context | Owns |
|---|---|
| **Organisation** | the import process (packages, validation snapshots, per-row status, report), person records and contacts (D-101, D-354) |
| **Identity** | the issuance of the organisation-local `PersonRef` (I-1) |
| **Membership** | the attested membership facts, and its own import source record for supplied unit information (PBDIGIT-401, Option A) |

**The coordinator never writes another context's facts. It calls their published ports.**

**A-3 (decide):** Organisation coordinates, with this ownership split.

**Failure cases the plan must settle (ICC, not prescribed here):**

| Situation | Question the plan must answer |
|---|---|
| person record created, Identity fails | is the row resumable? the person record grants nothing (no membership, no access) |
| `PersonRef` issued, contact recording fails | can the contact step be repeated without a second `PersonRef`? |
| Membership recorded, coordinator fails before marking the row | **Membership's fact is authoritative.** On resumption the coordinator must be able to ask whether the membership for (P, row) exists, so Membership's command needs an idempotency key supplied by the coordinator |
| the run is interrupted | how does the run show "partially executed" distinctly from "complete"? |
| the same package is executed twice | §4: nothing new |

**Also for the plan:**
- each context-boundary operation's idempotency key;
- the authoritative state per step;
- completion evidence.

**No saga, bus or distributed transaction is presumed. A modular monolith does not make cross-context steps atomic, and the plan must not assume it does.**

## 6. Statute basis for open-ended standing (PDR → A-4)
**Representation (REC):**
- **One standing determination, recorded once**, as part of (or alongside) the attesting resolution. It cites:
  - **(a)** the filed statutes document (checked `FiledDocuments::isFiled`), with its fingerprint as the version;
  - **(b)** the clause;
  - **(c)** the organ's determination "membership under this clause does not expire";
  - **(d) its cohort**, stated explicitly **in terms of the attested package**: for example, "the rows of package P without a source term", or a list of rows of P. **It is not expressed in a Membership identifier** (none exists for member numbers, §2).
- **Rows reference the determination** by its identity; they do not copy the evidence.
- **Several determinations may exist** (for example, different classes of membership). **A row may fall into at most one**; a row matching two is **Held**.
- **Provenance (ICC):**
  - each such membership carries the attested provenance (P, row, attesting part) **plus** a rule reference to the determination (the kernel's `Provenance::rule(ruleRef, ruleVersion)` is the likely carrier: ruleRef = the determination, ruleVersion = the statutes' fingerprint);
  - the exact mapping goes to the plan.

**No basis → "no term recorded", lapsed.** It is never inferred from a missing term. **The software never reads statute text.**

**Four things, each with its own date (REC):**

| # | What | Date | Owner and source |
|---|---|---|---|
| 1 | **Register truth** | the register's **reference date d**, as declared by the organisation | the attesting part |
| 2 | **Recorded membership fact** | the fact's own dates (start, term) as attested; recorded once, at execution | Membership (attested provenance, rule reference) |
| 3 | **Current standing** (in force or lapsed) | **evaluated whenever asked**, at the organisation's "today" (PL-13: `localDateAt(O, now)`), by Membership's existing rules (D-177 §3, D-346) | Membership's resolution of the facts |
| 4 | **Newsletter audience eligibility** | evaluated at the **actual audience evaluation** (the send; the frozen recipient list, D-351 step 3), with D-161, D-168, D-213 (1) and opt-out | Newsletter, from Membership's and Organisation's published answers |

**The projection in V:**
- It is computed at a **stated projection date**: the date the validation runs, in the organisation's calendar (PL-13), or a later date the operator states. **It is informational only.**
- The organ sees "if recorded, N members would be in force on that date".
- **Execution does not reuse it:** recording a fact needs no standing.
- **Every later standing or audience question is evaluated again, at its own date.** If execution or the send happens later, the in-force set may be smaller (a term has ended); that is correct, not a defect.

**Invariants:**
- **importing an attested membership does not make the person in force by itself**: that depends on the facts and on the date asked;
- **the import never changes a recorded fact because standing has changed.**

**No new calendar mechanism:** dates come from PL-13's published query.

**A-4 (decide):** the statute basis is one recorded determination with an explicit cohort, cited by each covered row; without one, termless rows are lapsed.

## 7. The first designation and the registrar (PDR → A-5)
| Step | Fact | Authority basis | State |
|---|---|---|---|
| 1 | the registrar's account is bound to R | none (identity only, D-385) | I-6, NOT AUTHORISED |
| 2 | Governance records the founding registrar | the filed statutes and the founding naming decision (D-148) | built; tests only |
| 3 | the registrar records the organ's resolution (designations, attestation) | **step 2** (recording authority), via `RecordingAuthorityPort` | **adapter missing** (ICC) |
| 4 | AuthorityCheck answers `manage-claims` for the designated person | **the recorded designation part** (as D-361), checked at each act (D-12) | not built |

**Non-circular:**
- recording rests on the founding decision;
- `manage-claims` rests on the designation;
- neither rests on the bootstrap or on itself.

**Safeguards when the registrar is the person designated (REC):**
1. The resolution is the **organ's** adopted act. The registrar records it and does not author, alter or decide it.
2. The recorded part cites the filed resolution document (fingerprint, `isFiled`).
3. The record is challengeable through the organisation's processes (D-148).
4. **A notice of the recorded designation** goes to the organisation's organs or initial contacts (the I-TDD-02 §9 reporting pattern).
5. The bootstrap binding is never cited as authority.

**A-5 (decide):** the founding registrar may record an adopted resolution that designates themselves, under safeguards 1–5.

## 8. Pilot selection and risk acceptance (prerequisite C, later)
- **Separate from A-1 … A-5:** the import and authority contracts do not depend on which organisation pilots. The pilot only gates **I-6 implementation**.
- **Prerequisites stay as recorded:**
  - a named, **new** pilot organisation (D-383);
  - the explicit D-200 (4) risk acceptance;
  - an I-6 go (D-244 (4));
  - Platform founding step 6;
  - R for the registrar (I-1);
  - INV-CLM-2, -4 and -5;
  - identity ≠ authority;
  - development and test only; production under D-200 (5) and PI-17b.
- **No pilot is proposed here.**

## 9. Decision table
**A. Principal decisions (business, authority, governance):**

| # | Decision | Recommendation |
|---|---|---|
| **A-1** | What does the organ's attestation cover, and may the import do anything else? | **One exact package and its validation snapshot; the import may do less (reported), never more** |
| **A-2** | How are rows treated, and can an import change recorded members? | **The §4 outcome table; an import only adds memberships for members with none recorded, and never duplicates or changes a recorded one; corrections come in a new attested package.** *How correspondence is recognised is plan material, not part of the decision* |
| **A-3** | Who coordinates the import? | **Organisation, with each context owning its own facts** |
| **A-4** | How does "membership does not expire" become a fact? | **One recorded statute determination with an explicit cohort, cited by each row; no basis → lapsed** |
| **A-5** | May the founding registrar record a resolution designating themselves? | **Yes, under safeguards 1–5** |

**B. Implementation contract candidates (for the plans; NOT AUTHORISED):**
- the identifiers and fingerprints of P and V, and their storage;
- **the member-number link** (verified absent in Membership; where it lives, its scope, and the comparison of recorded facts, §4 (a) … (d));
- the idempotency keys and authoritative state per step;
- resumption and the partial-run status;
- the provenance mapping (attested plus rule);
- the projection at a stated date, and re-evaluation at every later standing or audience question (needs PL-13's published query);
- the `RecordingAuthorityPort` adapter;
- the part types "attest register package", "standing determination" and "designate claims officer";
- the `manage-claims` act;
- the notice of a recorded designation;
- Organisation's person profile and contacts.

**C. Pilot prerequisites (later):** C-1, the named pilot and its D-200 (4) risk acceptance, then an I-6 go.

## 10. Critical path (within D-351 and D-356; nothing authorised)
**PL-13 status (corrected):**

| Slice | Status |
|---|---|
| P1 | **implemented and tested** on branch `organisation/pl-13-p1-calendar` (`4a1d60008`); independent review **ACCEPTABLE WITH NON-BLOCKING FINDINGS**; **Principal acceptance pending**. Also open: the database-backed Architecture test gate (72 tests not run in the worktree), the R-2 and R-3 test fixes, and committing the saved review |
| P2 | **not authorised** |
| P3 | **not authorised** |

**This brief authorises none of them.**

**Minimum Governance capabilities per journey step (REC):**

| Journey step | Required capabilities (minimum) | Not required for it |
|---|---|---|
| the registrar records anything | **G-1:** the `RecordingAuthorityPort` adapter answering for the founding registrar (§7 step 3) | — |
| claims officer designated (only needed to enable **other** officers or members to sign in; D-386) | G-1 + **G-2:** a "designate claims officer" part type + **G-3:** the `manage-claims` act in AuthorityCheck | attestation, determination |
| register attested | G-1 + **G-4:** an "attest register package" part type | G-2, G-3 |
| statute determination | G-1 + **G-5:** a "standing determination" part type (or G-4 carrying it, §6) | G-2, G-3 |
| import | G-4 (and G-5 where termless rows exist); Organisation's person profile and contacts; Identity I-1; Membership's import use case | G-2, G-3 |
| **Newsletter R1** | the existing editor designation (D-361) and `sendNewsletter` AuthorityCheck (built in S3-1d); an in-force audience (import + PL-13 for "today"); contacts (D-354); **the editor bound**: by I-6 if the editor is the founding registrar, otherwise through G-2 and G-3 and a claim | — |

- **Strictly necessary for a first send with the founding registrar as editor:** **G-1, G-4 (+ G-5)**, plus I-6.
- **G-2 and G-3** become necessary only when anyone other than the registrar must sign in. They may be delivered with G-1 for convenience but are **not a prerequisite** of the first send.
- **One coupling to avoid:** G-4 and G-5 are about Membership evidence; G-2 and G-3 are about Identity authority. **Delivering them together is a convenience choice, not a dependency.**

```
PL-13 P1 (accept) → P2 → P3   [P2/P3 not authorised]  ───────────────┐ (today; Governance Day; projection)
G-1 RecordingAuthority adapter ─► G-4 attest (+ G-5 determination) ──┤
                               └► G-2 + G-3 (only if more officers) ─┤
Organisation person profile + contacts (D-354) ───────────────────────┤
Import (PBDIGIT-401), after A-1…A-4 and the §4 (a)–(d) link ─────────┼─► Newsletter R1 (D-351 step 3)
I-6 + Platform step 6, after C-1 (registrar bound) ───────────────────┘
```
- **The bottleneck is G-1.** Without it, no designation, attestation or determination can be recorded outside tests.
- **D-351 and D-356 are unchanged.** All Governance items belong to D-351 step 2 (S3-1e and the completion of Membership).
- **Gaps that are not decisions:**
  - Organisation's person profile and contacts;
  - the `manage-claims` act.

**Traceability:** D-101, D-148, D-160, D-161, D-163, D-167, D-177 §3, D-196, D-198 … D-200, D-244, D-345, D-346, D-351, D-354, D-355, D-356, D-361, D-383 … D-386 · I-TDD-02 rev 12 §9 · PBDIGIT-401 · Session A DM brief §3 · Session C first-journey brief · advisory-review provenance (2026-11-26) · `Provenance.php`, `FiledDocuments.php`, `RecordingAuthorityPort.php`.
