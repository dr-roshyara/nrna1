# 08. S3-1b correction: no end, detachment or abolition before recorded facts

**Purpose (business).** A party's governance record must stay coherent over time. The self-review of S3-1b found that a registrar could record that a committee "ended on day 15" after the committee had already been recorded as serving a second unit from day 20 and having a chair from day 25. The result was a committee that ended, yet still had a chair, and a joint committee ended on evidence alone (bypassing D-301).

The Principal decided (D-304) that such an act is **refused**. Later facts are never voided or rewritten. A genuine historical correction needs its own, separately designed process. D-305 permitted the S3-1a domain change this needed.

**Where it fits.** Domain layer (`Organ`, `Position`), because this is an invariant of the record, not a command rule. The application layer only benefits: `EndOrgan` loads the committee and its offices, and one refusal anywhere refuses the whole command.

## What counts as a later conflicting fact

| Act | Refused (`Violation::LaterFactRecorded`) when the act's date is … |
|---|---|
| `Organ::end`, `Organ::detach` (and so `DetachUnit`, `EndOrgan`, D-145) | **before** a recorded attachment or detachment of any of the committee's units |
| `Position::abolish` | **on or before** the start of a recorded term (that term would stay open after the office ended; the same-day case is confirmed by **D-308**), or **before** a recorded term end |
| `Position::organEnded` (D-145, applied by `EndOrgan`/`DetachUnit`) | before the office's creation, on or before a recorded term's start (the same-day case is confirmed by **D-309**), or before a recorded term end |

**Not a conflict:**
- a fact on the **same day** as the act (except a term starting on the abolition day);
- a **planned** end of a fixed term (`until`): D-66 still ends the term early on abolition.

## Behaviour

- **Atomic:** the domain refuses before changing anything. When the end is refused by one of the committee's offices, nothing is committed, because the in-memory store and the unit of work hold nothing half-done.
- **D-301 can no longer be bypassed by backdating:** the domain refuses the early date, so whether the committee was joint on that day no longer matters.
- **D-145** still ends offices and terms with a committee that legitimately ends.
- **D-296, D-300, D-301** are unchanged; their tests still pass.
- **Idempotency:** a refusal is not remembered, so a corrected retry with the same key is recorded, and a repeat of that replays.

## Refused, not "Waiting" (D-306)

D-296 says that without the constitutional or formal basis, "the action waits". That is the **business** rule: nothing changes until a valid basis is recorded. Technically the command returns **`Refused`**:
- nothing is recorded;
- no pending request is kept;
- nothing resumes on its own.

The registrar submits the act again once a competent resolution exists. `Waiting` is used **only** when the recording authority answers `Undetermined` (guide 04).

## Testing

- `tests/Unit/Contexts/Governance/Domain/Organisational/TemporalIntegrityTest.php` (11 tests, directly on the domain).
- `tests/Unit/Contexts/Governance/Application/Organisational/BackdatedActsTest.php` (5 tests: the review's probes B1 and B2 through the commands, state unchanged, valid end, idempotency).
- **Added later (D-309, test-only):**
  - **G1:** a committee end on the day a recorded term starts is refused and commits nothing, tested in the domain and through `EndOrgan`;
  - **G2:** the refused same-day abolition (D-308) changes nothing.

  Both pin existing behaviour, so they passed at once (no RED). Governance now has 150 tests, 600 assertions.
- **RED:** first an error on the missing violation. With the value added, 8 domain and 4 application failures followed, each because the backdated act was still accepted. Then **GREEN**.
- Domain and application together: 148 tests, 582 assertions. Guard: 5. Architecture suite: 375, with the 4 known Election failures.
- **Mutation:** 633 of 659 killed. All new mutants are killed; the 15 escapes are the known equivalent ones (casts, null-safe calls, one repeated guard).

## Pitfalls

- Do not "fix" a refused backdated act by also changing the later facts. That is option B, which was rejected. A correction process will have to be designed and decided first.
- The full constitutional authority check is **not** implemented here; that is S3-1d.

**Administrator instructions:** none. There is no migration, no configuration, and no route.

**Traceability:** D-24 · D-66 · D-145 · D-296 · D-301 · D-304 · D-305 · D-306 · GD-1 · PBDIGIT-389.
