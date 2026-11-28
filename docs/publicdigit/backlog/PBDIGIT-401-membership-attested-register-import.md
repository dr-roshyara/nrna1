# PBDIGIT-401: membership entry by attested import of an existing register (MEM-16)

**Status update (2026-11-28, Session A):** the Membership side of the attested import is built — **S-4 `RecordAttestedMembership` ACCEPTED (D-441)**, merged `60ce8d932` (design D-438, D-439, D-440; guide `developer_guide/membership/45_s4_record_attested_membership.md`). The questions below were since answered by D-387 … D-389, D-413, D-414 (Organisation coordinates the import, S-5; Membership owns the facts). **Remaining for this story:** S-5 (the coordinator) and the read side (S-2b, MEM-12), each with its own gate. *(Records correction of this framing: PBDIGIT-424.)*

**Status (original):** NEW (created 2026-11-21 by Session C; revised 2026-11-21 under the Principal's **Option A** ruling, review IR-P-03) · `NEEDS_BUSINESS_DECISION` · **Context:** Membership (with Identity for account linking) · **D-266 phase:** **S2. It does not depend on Organisation S4.** Official placement is a later, separate Organisation fact (PBDIGIT-403 S4-e) · **Not authorised.**

> **Option A (Principal ruling, 2026-11-21; not yet a D-number):**
> - registration is a **Membership fact**; official placement is an **Organisation fact**;
> - the import registers the member **without waiting for S4**;
> - a unit given in the register is kept as **unconfirmed placement information** and is never treated as a placement, an assignment or proof of belonging;
> - Organisation establishes official placement later, through its own authorised process.

## Business problem
The Principal's first customers are parties and organisations that already have members (2026-11-21, recorded as [PA] in the Forum resolution package, Part 0). Today **nobody can enter the new membership ledger**. `AdmitMemberHandler` records only decisions, and no application use case records attested provenance (`AdmitMemberHandler.php:49-62`; the kernel's `Provenance::attested` has no caller outside persistence) [V].

## Expected outcome
*(Precision, 2026-11-21: **each eligible and accepted row** registers a member without waiting for S4. Rows with no known start date are refused. Rows failing attester, evidence, duplicate or other checks are handled as those still-open decisions are answered.)*

An organisation's authorised person can bring its existing member register into PublicDigit:
- every row becomes a membership with recorded provenance, or a refusal with its reason;
- each member can later link their own account by a claim code, never by e-mail matching (ID-06).

## Accepted constraints
- D-160 (release 1 serves ledger organisations; new organisations start on the ledger "from joining (no data migration)");
- D-177 §3 (attested history without a term starts lapsed);
- D-163 (open-ended terms allowed);
- D-148 (the founding registrar records from evidence);
- D-167 (no assumed authority);
- ID-06 and Identity claims (I-2, I-3; D-327).

## Principal decisions needed first (do not infer)
1. **Who attests the register?** No act kind for this exists.
2. **What evidence** is required?
3. **Duplicates** (two rows for one person, or a person already a member): refuse and report, or hold for the attester?
4. **A bad row:** does it stop only itself, or the whole import?
5. ~~A row with no end date~~ **Answered (Principal Decision 1, 2026-11-21, IR-P-04):** attested history may be imported **without a term**; no term is invented.
   - The kernel records it as "**no term recorded**", and the period **starts lapsed** (accepted design `2026-11-11-membership-kernel-renew-suspend-restore-design.md` §3, C-S0-2; D-177 §3) [V].
   - **Business consequence:** these members can read where they belong but cannot post or receive newsletters (D-161) until a Renew records a term.
   - **[I] Not invented:** where the organisation's own written rules say membership is open-ended, the term is *known from the rules* (D-163), and recording it as open-ended with the rules as basis is not inventing. Whether to do so is OQ-04-2.
5a. **NEW (IR-P-04): a row with no known start date.**
   - The kernel requires a **known effective date and decision date for every admission, attested included** (`Member.php:180-182`, `requireFiniteDates`) [V].
   - So such a row cannot be imported without inventing a date, which Decision 1 forbids. **OQ-04-1 (Principal).**
6. **D-160:** is an attested import "joining" (allowed) or "data migration" (excluded)? *Analysis only, not a decision:* the audit recommends treating it as joining.

## Scope (after the decisions)
- discovery and design, then an EP-01 plan: an import use case with idempotency per source row; refusal reasons; account linking via claim codes;
- **supplied unit information (Option A):** the unit given in the register row is **kept with the import's source record**, as the source gave it (text or source code). It is **not an Organisation `UnitRef`**, because before S4 no unit identity exists in PublicDigit (D-280). It has its source, attester and time, and is never overwritten.
  - **Proposed concept [P]** (the model has none today: `AdmitMember` has no unit field, `AdmitMember.php:13-26` [V]): an **import source record** held by Membership **outside the Member aggregate**, as an application is (D-2). It is **not** part of the membership facts and **not** published in C1/C2.
  - **Handing it to Organisation later: approved in principle** (Principal Decision 2, 2026-11-21; answers Q-207 for supplied placement information). The **mechanism is recommended, not decided**: IR-P-04 §9 proposes extending the accepted D-210 §6 pattern (Membership outbox → Organisation inbox; idempotent on the source record id). A failure or absence of Organisation never undoes the registration.
- **Truthful history (Decision 1):** the source record distinguishes, per value:
  - **known** (stated by the source);
  - **attested** (vouched for by the attester);
  - **unavailable** (the source has none).

  An unavailable value is never filled in.

## Exclusions
- Fee history (Finance).
- **Establishing official placement** (Organisation, PBDIGIT-403 S4-e).
- Online application (PBDIGIT-402).
- **Any display of the supplied unit as the member's unit.**

## Acceptance criteria (proposed)
- Given an authorised attester and a valid row **with a known start date and a term** → a membership with attested provenance and that term exists, and C1 is emitted.
- **Rows without a term: exactly two cases, mutually exclusive** (Decision 1 with OQ-04-2):
  1. **No term in the source, and the applicable filed rules establish that membership does not expire** → recorded **open-ended**, in force, with **those rules recorded as the basis**.
  2. **No term in the source, and no applicable filed rule establishes that** → "**no term recorded**", lapsed (D-177 §3).

  In both cases C1 is emitted and no term is invented. **An absent end date alone never proves open-ended membership.**
- Given a row **without a known start date** → **refused** with the reason "start date unavailable", reported, nothing recorded (OQ-04-1 [PA]).
- **Rule basis for case 1 (design requirement; to be designed under the Governance rules model, not decided here):**
  - which **version** of the rules applies (the one in force for that membership, not today's rulebook by default);
  - how the rule is **evidenced** (a filed rules document and its provision);
  - how it is **linked** to the membership record (as the term's basis).

  **[I] If the applicable historical rules cannot be obtained, case 1 is not established, so case 2 applies.** This follows from the Principal's wording ("only where the filed rules say so"). Confirm with the Principal before implementation.
- Given a duplicate → **nothing recorded twice. How it is handled (refuse and report, or hold for the attester) is UNDECIDED** (open decision "Duplicates" above; not the Principal's Decision 3, which concerns the root-unit default). Implementation stops here until it is decided.
- Given a row without the attester's authority → refused, nothing recorded.
- Given the same row imported twice → no duplicate.
- **No path links an account by e-mail.**
- **Option A:**
  - Given a row with a unit → the membership is registered **without** any Organisation call. The unit is kept unchanged as unconfirmed source information, with source, attester and time.
  - Given S4 is absent → the import succeeds all the same.
  - No read contract or screen presents the supplied unit as the member's unit.
  - A later correction of the supplied information is a new record; the original is kept.

## Open questions (Option A; Principal; do not decide)
- **OQ-401-1:** what membership status does a registered member without official placement have (active, provisional, pending …)? *Note:* the accepted lifecycle has no "pending placement" status. Standing is in force, suspended or lapsed (D-161, D-177), and placement is not part of it [V M-TDD-01 §6].
- **OQ-401-2:** is supplied unit information accepted automatically when it matches an existing unit, or does it always need verification by the placing body?
- ~~OQ-401-3 (Q-207)~~ **Answered: yes in principle** (Principal Decision 2, 2026-11-21). The mechanism is per IR-P-04 §9 (recommended, not decided).
- **Decision 3 (2026-11-21):** while supplied information is unresolved, the member keeps the labelled root-unit default (D-114, D-172).
- ~~OQ-04-1~~ **Answered ([PA], Principal 2026-11-21: "question 1: a"):** a historical row with **no known start date is refused** and listed in the import report with the reason "start date unavailable". No date is invented or estimated. The organisation may correct the row and import it again.
- ~~OQ-04-2~~ **Answered ([PA], Principal 2026-11-21: "I follow your recommendation"):** a row without a term is recorded as **open-ended (in force) only where the organisation's filed written rules say membership does not expire**, with those rules as the recorded basis (D-163). Otherwise it is recorded as "**no term recorded**" and starts lapsed (D-177 §3).
- **OQ-401-4:** what if the supplied unit does not exist, is obsolete, ambiguous or ineligible?
- **OQ-401-5:** may a member without official placement take part in particular activities?

**Implementation stops at:**
- the mechanism of the hand-over (IR-P-04 §9, ARB confirmation);
- the remaining decisions 1–4 and 6.

OQ-04-1 and OQ-04-2 are answered.

Registration itself also needs decisions 1–4 and 6 above.

## Tests
- Kernel tests exist.
- Application tests with authority doubles that refuse and are unavailable.
- PostgreSQL batch test.
- Isolation across two organisations.

## Definition of done
Decisions recorded → plan approved (EP-01) → RED → GREEN → guide → independent review → Principal acceptance.

## Priority
**High:** on the critical path for the first customers (the Forum has no members without it).

## Traceability
Register MEM-16; audit AG-4; Forum resolution package P-1; revision 5 review R5-11; **Option A review `docs/publicdigit/architecture/reviews/2026-11-21-membership-registration-before-official-placement-option-a-reconciliation.md` (IR-P-03)**; **`…/2026-11-21-membership-registration-placement-contract-ir-p04.md` (IR-P-04)**.
