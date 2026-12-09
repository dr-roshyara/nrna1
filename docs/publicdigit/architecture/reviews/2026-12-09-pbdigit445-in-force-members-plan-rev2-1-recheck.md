# PBDIGIT-445 (proposed) in-force members plan Rev 2.1: brief re-check (D-535)

- **Commissioned by:** Session A, 2026-12-09.
- **Reviewer:** an independent, read-only subagent. It ran only the read-only classifier (R2 reproduced).
- **Object:** plan Rev 2.1 (`c21e9ee83`).
- **Report:** saved below in substance.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
Rev 2.1 answers every point of the Rev 2 short check, and every citation checked is accurate. Three wording faults remain (O-1, O-2, O-3). Each would cause a literal §9 stop or mislead an implementer, each is a one-line text fix, and none changes the approach.

## Findings
- **Q-C and §5 step 5: correct.** It matches M-TDD-01 rev 4 :49, :147, :149, :205 and the blueprint :142, :185, :204. Lapsed and suspended members are included; ended members are excluded.
  - *Observation:* state the interval semantics. `CoverageInterval` is half-open `[from, to)` ('YYYY-MM-DD'), and `to = null` means open-ended (`CoverageInterval.php`:8). Including `to` would keep an ended member one extra day.
  - *Observation:* add the test cases "ended → excluded" and "suspended → included".
- **Implementers: complete.** Exactly 7, including both anonymous classes and `ImportRowExecutorTest.php`:1666 (fully qualified). No aliases, no subclasses.
- **INV-K:**
  - (iii), (iv), (v) and (vi) hold exactly. (v) must include `referencesCarried` once K-4a.1 lands. No Eloquent model maps to these tables.
  - **O-1 (MEDIUM, stop risk):** a static scan finds more than the pinned sets.
    - Rule (i) also finds `RoutedMemberRepository.php`:50, named only in parentheses.
    - Rule (ii) also finds `MembershipServiceProvider.php`:143 (a binding, already allowlisted in `MembershipAttestedRecordingCallerTest.php`:18–24).

    State the detection rules and include both files in the pinned sets.
  - (vii): name the test, e.g. `tests/Unit/Contexts/Organisation/People/Domain/PersonRecordTest.php`.
- **Refusals and propagation: correct.** The three C2 cases, the calendar refusals, `NotTheRoutedOrganisation` (I-6) and `person-store-unavailable` (precedent `PersonContactQuery.php`:38–39) all match.
  - *Observation:* say "everything else propagates". The closer can throw `ScheduledExecutionFailed` (`LedgerClockCloser.php`:73), `StoredMemberLogInvalid` and raw database errors.
  - *Observation:* `PersonRecordIntegrityFailure` is write-only (`PostgresPersonRecordRepository.php`:120–121), so the entry does nothing on this read.
  - **O-3 (LOW):** step 3's "logs" cannot be used from Application (A-2: no Log facade) without a port or field, and no file is listed for it.
- **Placement: consistent** for production. *Minor:* the Calendar precedent keeps its tests under `tests/Unit/Contexts/Organisation/Calendar/Published/`.
- **Q-3 names:** all exist exactly as written. Membership's `Instant::of(int)` takes microseconds, so the identity mapping is feasible.
- **O-2 (LOW–MEDIUM):** §9 "any guard edit beyond Q-A and Q-B: stop" literally stops on the Q-3 listing and the two new guard tests. Name them in §9.

## Matters for the Principal
1. **Q-C confirms the accepted design** (D-210 / M-TDD-01 rev 4). State `[from, to)` and add the two test cases.
2. **Q-A (b)** covers the `org_membership_*` half of MEM-12 :198. The A-3 ratchet (`ArchitectureRatchet.php`:201) covers the other half ("another `Membership…Organisational` type must fail"). With that stated, (b) fully meets :198.
3. **Fix O-1 and O-2 in the text** before K-4a.2's GO, or accept them as known.
4. **R2 stands;** no R3.
