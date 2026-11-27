# First working journey, Phase 1: decision brief (DB-1 … DB-4)

| | |
|---|---|
| **Status** | **A DECISION BRIEF. It decides nothing itself.**<br>**Resolution (2026-11-27):** the Principal accepted the recommendations:<br>• **DB-1 → D-412**, **DB-2 → D-413**, **DB-3 → D-414**; the master plan rev 4 → D-411;<br>• **DB-4 stays OPEN:** option A needs the pilot organisation to be **named** by the Principal, and no name has been given |
| **Author** | Session A, 2026-11-27. **Not an independent review** |
| **For** | the master execution plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (rev 4) §6 |
| **Why now** | **These four questions, not code, block the rest of the journey.**<br>• DB-1 blocks PL-13 P3, and so S-4 and the newsletter.<br>• DB-2 blocks S-3 and S-5.<br>• DB-3 blocks S-5.<br>• DB-4 blocks the registrar's sign-in (S-6), and so the newsletter |

---

## DB-1: Record PQ-2, the day-ordinal origin?

**In plain words:**
- Governance counts days as numbers. The question is which date is day 0.
- **You approved this already** (option A: count from 1 January of year 1), but it was **never recorded**.
- The calendar slice P3, which turns a calendar date into a Governance day, cannot be built until it is recorded.

**Facts:**
- `Day.php` states no origin and refuses negative numbers.
- The PL-13 brief §5 gives the options; option A was approved.
- Register line ~2330 says: "not recorded here … await their own recording authorisation".
- PL-13 plan v4.1 says: "APPROVED, UNRECORDED … needed before P3".
- D-356 forbids any informal conversion.

| Option | Effect | Consequence |
|---|---|---|
| **A, record as approved:** day 0 = 0001-01-01; non-negative | no code change; any founding date fits; converting to Membership's 1970 dates is a fixed difference (719 162 days) | **P3 can be planned.** The S-2a-2 contract is unaffected (it only compares ordinals) |
| B, reopen | — | P3, S-4 and the newsletter stay blocked; a different origin might allow negatives, and **the plan for S-2a-2 then STOPs** (its §15) |

**Recommendation: A.** It records what you already approved; it is not a new decision. **Recorded as:** a D-number, recording PQ-2 = option A.

---

## DB-2: How unique is an organisation's member number, and can it be reused?

**In plain words:**
- When an existing register is imported, PublicDigit uses the organisation's own member number to recognise a person it already knows.
- That is safe only if the number really identifies one person.
- **Many organisations reuse numbers** after a member leaves; some never do. D-392 left this open (safeguard 2).

**Already decided (D-392):**
- the number is an Organisation-local attribute of the Organisation's person record;
- it is never an identity, never a merge key, and a valid-looking number is not therefore reliable (9);
- anything unreliable is **held** for a person to resolve (4).

| Option | What it means | Consequences |
|---|---|---|
| **A: unique for all time, never reused as identity** | within one organisation, a number belongs to at most one person record, ever. A row whose number was held by a different person record is **held** | the safest. **No wrong person is ever joined.** Organisations that recycle numbers get more held rows the first time, and resolve them by hand (DB-3) |
| B: unique among current person records; reuse allowed after a person record ends | a number can move to a new person once the old one has ended | fewer held rows; **a risk of joining two different people** if the end date is wrong or missing. Needs a reliable "ended" fact, which the register import does not yet have |
| C: each organisation declares its own policy (A or B) at founding | configurable per organisation | flexible, but a new configuration fact, its governance (who declares it?), and more tests. Larger than Phase 1 needs |

**Recommendation: A for Phase 1.**
- It is the only option that cannot join the wrong person, and it fits D-392's "unreliable → held".
- B or C can be added later, when an organisation needs them, as its own decision.

**Recorded as:** a D-number, the member-number policy (S-3 and S-5 contract).

---

## DB-3: How are held import rows resolved, and by whom?

**In plain words:**
- Some register rows cannot be imported safely: a duplicate inside the package, a contradiction, a missing number, or an uncertain match with a person already known.
- They are **held**. Someone must decide what happens to them, and it must be recorded (D-392 (8)).
- **Already decided:** an attested package is never changed; **corrections come as a new attested package** (D-388). The importer gains no authority (D-387).

| Option | What it means | Consequences |
|---|---|---|
| **A: split by cause** | **(i) Data problems** (a duplicate row, contradictory values, a missing or invalid number) are resolved **only by a new attested package**, from the competent organ (D-388).<br>**(ii) Match problems** (is this row the existing person record X, or a new person?) are resolved by **the founding registrar's audited decision, recorded from evidence** (D-148, challengeable), with who, when, the evidence and the chosen record | no new office; it uses the authority that already exists; **every outcome is traceable**; data quality stays the organ's responsibility. The registrar decides only *which* person record, never membership facts |
| B: a designated "register officer" decides all held rows | an office designated by a resolution part (the D-361 editor pattern) | clean separation of duties, but a new Governance part type and an AuthorityCheck act: **a Governance slice before S-5**, larger |
| C: only new attested packages, no per-row decisions at all | every held row needs the organ to attest a corrected package | the simplest rule, but **match problems cannot be fixed by data**: the organ would have to attest "this row = that person", which overloads the attestation (D-387) |

**Recommendation: A.**
- It keeps data corrections with the organ (D-388), and gives match decisions an audited, challengeable owner who already exists.
- Phase 1 needs no new office.
- **Option B remains open** for later, when other officers should do this work.

**Recorded as:** a D-number, the held-row resolution rule (S-5 contract). The decision record format is an S-5 plan item.

---

## DB-4: C-1, which organisation is the pilot, and do you accept its registrar-address risk?

**In plain words:**
- The founding registrar's first sign-in uses a one-time "bootstrap" claim sent to the registrar's address.
- D-200 (4) says such a claim may be issued **only if the risk that this address is wrong is explicitly accepted for the organisation being set up**, or setup waits.
- D-385 accepted the design in principle, but **no pilot organisation has been named**, so this risk acceptance is not recorded.
- Without it, **no registrar or editor can sign in**, and the newsletter cannot be sent.

| Option | What it means | Consequences |
|---|---|---|
| **A: name one pilot organisation and accept the D-200 (4) risk for it,** for development and test only | **you name the organisation** (Session A cannot); the acceptance is limited to it | S-6 (I-6 + founding step 6) can be planned. **Production stays gated** (PI-17b, B-T1/B-T2 after Platform D-7) |
| B: decide B-T1/B-T2 first (after Platform D-7), then issue bootstrap claims generally | a general rule rather than a per-pilot acceptance | a cleaner long-term rule, but it waits on Platform D-7. **The journey stays blocked** until then |
| C: defer | — | S-6, the editor's sign-in and S-7 stay blocked |

**Recommendation: A, if a pilot organisation exists that you can name.** It unblocks the journey for development and test without a general rule. **The choice of organisation is yours alone.**

**Recorded as:** a D-number, C-1: the pilot organisation and the D-200 (4) risk acceptance for development and test.

---

## Summary
| Id | Recommended | Unblocks |
|---|---|---|
| DB-1 | record PQ-2 = option A | PL-13 P3 → S-4, S-7 |
| DB-2 | A: member numbers unique for all time; never reused as identity | S-3, S-5 |
| DB-3 | A: data problems → a new attested package; match problems → the registrar's audited decision | S-5 |
| DB-4 | A: name the pilot and accept the D-200 (4) risk for development and test | S-6 → S-7 |

**After your answers:**
1. Session A records them (documentation only).
2. **Then** the first technical slice is PL-13 P2/P3 discovery (master plan §10).

**Traceability:** D-148, D-200, D-356, D-385, D-386, D-387, D-388, D-392, D-393, D-406 · PL-13 brief §5, plan v4.1 · the master plan rev 4.
