# EKS-96 — Briefing reminder: precise wording, Markdown forms, honest limits (NF85-3, NF85-4, NF85-5)

- **Raised:** 2026-11-27.
- **Source:** `docs/eks/architecture/brainstorming/20261128-0800-eks-85-independent-review.md` (verdict ACCEPT WITH CHANGES).
- **Class:** S3 hardening.
- **Status:** **PLANNED · NOT AUTHORISED.** The stop rule applies: these are minor findings, recorded as risks R-85d (widened), R-85f and R-85g. The Principal decides. It is best decided together with the activation decision on proposals A/A′ and B.

## Purpose
The reminder says exactly what it knows, recognises the line in the Markdown forms agents actually write, and the guide states plainly how little the check proves.

## Scope (only if authorised; test-first)
- **NF85-3:** report a missing or unreadable log separately. Word `UNKNOWN_ID` as "not recorded in the observation log `<path>` (not prepared with this log, or the log is unavailable)".
- **NF85-4:** either tolerate `1.` / `1)`, `#…` and `>` prefixes, or keep the plain-line contract and word the MISSING reminder as "no `Engineering briefing:` line in the expected form".
- **NF85-5:** guide 04's pitfalls state that any recorded id silences the hook whatever the scope, that ids are public, that log lines can be appended by anyone, and that a skip needs only some reason.
- **Optional, the Principal's choice:** compare the plan's `scope:` with the recorded request.

## Non-goals
No L2 or L3. No EKS-84, 86 or 87. No change to the briefing engine.
