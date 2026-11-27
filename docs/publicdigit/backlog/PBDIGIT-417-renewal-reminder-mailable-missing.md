# PBDIGIT-417: The renewal-reminder job references a mailable that does not exist

**Status:** OPEN — recorded only; **not authorised.** Created 2026-11-27 from EKS-73 run 1 (found by a replay arm at `322ba6780`; **re-verified at HEAD**) · **Context:** Membership (legacy fees) · **Kind:** defect (latent) · **Severity:** low today

## Finding (verified by reading the code; not executed)

- `app/Contexts/Membership/Infrastructure/Jobs/SendRenewalReminder.php:50` queues `new \App\Mail\MembershipRenewalReminder($fee)`.
- **No class `App\Mail\MembershipRenewalReminder` exists** in `app/Mail/`.
- The first pending fee with a linked user email would raise a class-not-found `Error`. The surrounding `catch (\Exception $e)` does not catch an `Error`, so the job would fail and send no reminders.

## Why severity is low today

- The job returns early outside production (`!app()->isProduction()`), and **no Membership functionality is in production** (D-289).
- D-331 (legacy Membership feature freeze) applies: a fix is a defect fix, not a feature, but still needs a Principal decision on whether the legacy reminder is kept at all (compare D-310/D-312 for the legacy newsletter sending freeze).

## Acceptance (when authorised; TDD)

RED: a test that runs the job for one due fee and expects a queued reminder (or an explicit, decided "reminders disabled" outcome). GREEN: whichever the Principal decides — add the mailable, or retire the job.

**Traceability:** EKS-73 run 1 report `docs/eks/architecture/brainstorming/20261127-1500-eks-73-grounding-retrospective-replay-report.md` §6 · related PBDIGIT-415 (which this is **not** part of), D-289, D-331.
