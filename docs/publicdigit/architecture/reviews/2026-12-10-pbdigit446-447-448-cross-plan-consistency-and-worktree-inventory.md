# C-1 / O-1 / G-1: cross-plan consistency, and the read-only worktree inventory

- **Commissioned by:** the Principal's review of 2026-12-10 ("PBDIGIT-446, O-1 and G-1"), Parts D and E.
- **Plans:**
  - C-1 Rev 2.4.5 (`docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md`);
  - O-1 Rev 1.3 (`docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md`);
  - G-1 Rev 2.2 (`docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md`).
- **Planning only; nothing implemented, merged, pushed or deleted.**
- **Note for the Principal's reviewer:** the complete O-1 and G-1 plans were already in the repository at the paths above, each with an independent review and a check, recorded in `2026-12-10-pbdigit446-447-448-plan-reviews.md`. Only the C-1 plan had been attached to the review.

## Part D — cross-plan consistency
| Check | C-1 | O-1 | G-1 | Consistent? |
|---|---|---|---|---|
| Ownership | Communication owns series, issues, snapshots, deliveries, opt-outs | Organisation owns organisational time | Governance owns designation and authority | **yes** — no rule owned twice |
| Published contract names | consumes none in C-1 (allowlist empty) | `OrganisationCalendarQuery::now()` → `OrganisationNowAnswer` (+ 5 listed types) | `NewsletterSendAuthority`, `NewsletterEditorDesignation`, `NewsletterParticipationRule` → `AuthorityAnswer`, `ParticipationRuleAnswer` | **yes** — the names S-7's ports expect: `SendClock` → `now()`; `EditorAuthority` → send; `SeriesDesignation` → designation; `ParticipationRule` → participation |
| Time semantics | the Domain uses epoch-µs `int` and `Y-m-d`; no date objects | `now()` = epoch µs, zone-free; the local date via `localDateAt` | `int $day` = a Governance day ordinal of the organisation-local date, through `GovernanceDays` | **yes, with one conversion owned by C-2:** τ (O-1) → `localDateAt` (Organisation) → (year, month, day) → `GovernanceDays::dayOf` → `int $day` (G-1) (X-11). C-2's adapters must do this conversion; recorded for C-2's plan |
| Authority semantics | the Domain records evidence (`AnswerEvidence`), decides nothing | — | send = `NewsletterSendAuthority`; draft and establish = `NewsletterEditorDesignation` (same evaluation, stated) | **yes** — S-7 Q-13 (b) answered by Governance, not Communication |
| Root unit | Communication's scope rule (R1 root only) | `RootUnitIdentity` (already published) | Governance reaches it **through its own port `OrganisationRootUnit` and an Infrastructure adapter** (D-297 forbids its Application layer to import another context); no unit argument | **yes, after G-1 Rev 2.3** — Rev 2.2 and this table's first version missed D-297 (X-1) |
| Person reference | `PersonRef` opaque and non-empty | — | R (Identity's `OrganisationPersonRef`, as a string; Q-G1-4 extends D-433 Q-6) | **yes** — C-1 stays opaque; G-1 passes R through without interpreting it; K-4 returns R |
| Dependency direction | Communication → published contracts only (default deny; consumer allowlist) | Organisation publishes; consumes nothing new | Governance publishes; consumes `RootUnitIdentity` **only in Infrastructure, behind a port** (D-297) | **yes** — no cycle; no internal import; layer rules kept |
| Publication vs admission | admission only in C-2 | **(superseded 2026-12-11)** O-1 lists nothing under Q-O1-2 (b) | **(superseded 2026-12-11)** G-1 lists nothing under Q-G1-6 (b) | **yes** — per D-408 the first importer (C-2) lists; Communication admits separately; see the 2026-12-11 decision package |
| Cross-context persistence | none | none | none | **yes** |
| Gates | C-1a GO; C-1b GO after C-1a's acceptance | its own GO | its own GO | **yes** — four separate implementation and acceptance gates |
| C-2 | blocked until G-1 and O-1 are implemented and accepted | prerequisite | prerequisite | **yes** |

**Finding for C-2 (no change to these plans):** the day conversion τ → local date → Governance day ordinal crosses two published contracts. It belongs to C-2's adapters and must be specified and tested there (the `GovernanceDayConversionGuardTest` precedent: conversion only through `GovernanceDays`).

## Part E — read-only inventory of the four old worktrees
**Two more M-1 worktrees exist outside `/tmp` (X-12):** `nrna1-m1-f4-b0t5` and `nrna1-m1-f5-m1t8` — also detached at `d1726a8da`, the same uncommitted pair (byte-identical to the committed files) plus `services.php`; sizes not re-measured. They are in the same state and would need the same authorisation.

The four inventoried in detail are under `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/1956815c-03b4-4dfa-880c-cf3ab6fd45f1/scratchpad/m1/`; they are PBDIGIT-445 M-1 test and planted-fault worktrees.

| Worktree | Branch | HEAD | Merge status | Uncommitted / untracked | Used by a process? | Size |
|---|---|---|---|---|---|---|
| `wt-base` | detached | `d1726a8da` | ancestor of `election-flow-updated` | `M bootstrap/cache/services.php` (regenerated cache) | no process has its working directory there | 1.7 GB |
| `wt-f1-m1t4` | detached | `d1726a8da` | ancestor | `M tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php`; `?? tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php` | no | 1.7 GB |
| `wt-f2-b0t4` | detached | `d1726a8da` | ancestor | the same two test files + `services.php` | no | 1.7 GB |
| `wt-f3-m1t6` | detached | `d1726a8da` | ancestor | the same two test files + `services.php` | no | 1.7 GB |

- **The uncommitted test files are byte-identical to the versions committed on `election-flow-updated`** (verified with `cmp` against `git show election-flow-updated:<path>`). `services.php` is a regenerated cache. **No unique work would be lost.**
- **Removal would need `git worktree remove --force`**, because of those uncommitted copies.
- **About 6.8 GB in total.** `/tmp` (tmpfs, 16 GB) stood at 13 GB used, and the temporary folder hit its quota twice today.
- **Not done:** no removal, deletion or cleanup. That needs a separate, explicit authorisation from the Principal.
