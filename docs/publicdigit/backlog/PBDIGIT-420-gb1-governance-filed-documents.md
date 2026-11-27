# PBDIGIT-420: GB-1 — Governance's filed documents (the `FiledDocuments` adapter and its development/test binding)

**Status:** **DONE** (2026-11-27). Accepted for development and test (**D-432**), merged (`ff7adc131`) and verified in the main tree. Production is locked (D-288); signing migration `400500` belongs to PBDIGIT-414. (Created 2026-11-27 by Session A; plan D-431.) · **Context:** Governance · **Kind:** story (first working journey, gate GB-1; needed by S-6c of PBDIGIT-419)

## Business need
A party's founding rests on two documents: its **statutes**, and the **decision of its competent body naming the registrar** (D-148).
- Governance must be able to check that these are **on file in the organisation's own records** before it accepts the founding registrar.
- Today that check exists only in tests, so no founding can be recorded in development or test.

## Rules to protect
- **The organisation's records stay in its own database** (D-101).
- **Filed means it exists. It creates no authority** (D-148).
- **No external I/O inside the decision lock** (D-340).
- **Append-only:** a filed document is never changed or deleted.

## Plan
`docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md` (candidate). Open questions Q-G1 … Q-G3.

## Done when
- RED → GREEN in a worktree;
- an independent review, the Principal's acceptance, the merge, and main-tree verification;
- guide `governance/25`.

## Progress
- [x] Discovery; plan Rev 1 written
- [x] Plan approved; go (**D-431**, 2026-11-27): G-1 … G-3 as recommended; G-4 requires verifying the D-288 production lock
- [x] **Implemented test-first** in worktree `../nrna1-gb1` (branch `governance/gb1-filed-documents`, base `f5a4975c2`, commit `333d6ac15`; tested-code hash `3ca4f67a…`, equal to the committed code):
  - **What:** the append-only `gov_filed_documents` table in the organisation database; `FileFoundingDocument`; the `FiledDocumentsRecorder` write port; `RoutedFiledDocuments`; the bindings, including `RecordingAuthorityPort` → `FoundingRegistrarRecordingAuthority`;
  - **Tests:** Governance PostgreSQL 88 OK (12 new); unit + guards 16 OK; planted faults F1 … F4 caught;
  - **G-4:** the D-288 lock verified against the real manifest and classifier;
  - **Guide:** `governance/25`; evidence `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/`.
- [x] Independent review: **ACCEPT WITH CHANGES**, no blocker. Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit420-gb1-independent-implementation-review.md`. Findings:
  - **majors:** GB1-1 (document bytes can reach exception messages); GB1-2 (the PHP and SQL checks disagree on a trailing newline, NUL and invalid UTF-8);
  - **minors:** 5 (a nested-transaction `Filed`, guard gaps, "signed" manifest wording, "inside the lock" wording, missing concurrency and command tests);
  - **nits:** 3.
- [x] Findings followed up (the Principal's go, 2026-11-27) in commit `26c0f717a`:
  - **GB1-1:** a failed filing never carries the bytes;
  - **GB1-2:** the PHP rules match PostgreSQL;
  - **GB1-3:** a filing never runs inside a caller's transaction;
  - **GB1-4:** the guard is extended;
  - **GB1-5:** a gate-level test, and the "unsigned" wording;
  - **GB1-6 … -10:** the wording, the counts, the tenant id and the APP_ENV default;
  - **GB1-7:** concurrent-filing, command and no-routing tests.

  Planted faults F5 … F8 caught. **Tests:** Governance PostgreSQL 94 OK; unit + guards 21 OK. The 13 legacy unit errors now have a baseline (identical on main, evidence `15`).
- [x] **DONE:** accepted (**D-432**), merged (`ff7adc131`, `--no-ff`, no conflict) and verified in the main tree:
  - Architecture against the database: 431, only the 4 known PBDIGIT-358 failures;
  - unit 947, of which the 13 errors equal the baseline;
  - PostgreSQL Governance + Platform + Organisation + Membership 547, of which the 17 failures equal the baseline (PBDIGIT-421). This also closes "regression not re-run after the follow-up".

  Evidence `26`.
- **Linked:** PBDIGIT-414 (signing Governance organisation migrations, which now includes `400500`); PBDIGIT-421 (17 pre-existing legacy committee test failures found in the regression)

**Traceability:** D-101, D-148, D-288, D-340, D-398, D-411, D-429, D-431 · PBDIGIT-419, PBDIGIT-414, PBDIGIT-421.
