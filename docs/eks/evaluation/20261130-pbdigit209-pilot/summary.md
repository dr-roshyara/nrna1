# PBDIGIT-209 pilot — summary (engineer's own account)

Session 2026-11-30, about 15:48–16:00 UTC. Planning only; no production or test code changed.
Knowledge needs logged: 15 (N1–N15) in `knowledge-needs.md`. Briefings: 2 (`briefing-1.md` refused, `briefing-2.md` prepared).

## Where EKS helped

- **D-331 (legacy freeze, X-8 option A).** This was the one item that changed the plan. It gives the rule for what I may and may not do to legacy fee code: defect fixes are allowed; "expanding legacy workflows" and "re-implementing new-model domain capabilities in legacy code" are not. It turned two vague design choices into precise questions for the Principal: Q2 (repair the legacy path or redirect it) and Q3 (make the legacy path emit the domain `FeePaid`?). **I would not have searched for a freeze decision on my own.** The story says "no architecture decision is needed", and nothing in the code points to D-331.
- **D-289 (Membership not in production; migrations locked).** It confirmed what I had found in the migration-approval manifest and the production-lock test. It also corrected how I read the story's "production defect" and its "manual payment in a test organisation". It was partly redundant: I had already found the manifest mechanism myself (A5) before I read the briefing.
- The notices ("critical is not authority", "read the source") were useful. I read the source rows for D-331, D-289 and D-160. Every item carried its provisional authority (K-1) with it, so I did not overstate any of them.

## Where it did not help or was silent

- **Path resolution.** The files the story actually changes (`app/Services`, `app/Models`, `app/Listeners`) lie under no context. Briefing 1 was refused (`UNRESOLVED_PATH`), as documented. To get any briefing at all, I had to brief a migration file that does not exist yet. So the briefing I recorded covers 1 of the 5 production files I plan to change. The plan line is "in order", but it overstates how much of the plan the briefing covers. The package itself names this gap (G-5).
- **Silent on everything that mattered most technically.** In order of importance:
  - the second, canonical fee-payment capability (`RecordFeePayment` in the Membership context);
  - the two different "fee paid" events, legacy vs domain;
  - the test assertions that constrain the PO's column choice;
  - the `members_fees_status_check` failures and their link to PBDIGIT-322;
  - the duplicate listener registration;
  - the `incomes.user_id` bigint vs UUID mismatch;
  - the mechanics of the migration-approval manifest.

  All of these came from reading code and tests and from running the tests. About 11 of my 15 needs were answered only by my own search.
- **Noise.** 16 critical items; about 11 of them were irrelevant to a persistence defect: identity/PersonRef, member numbers, electorate wording, ledger build gates and so on. They were selected for Membership in general, not for this task. The `--task` text had no visible effect on the selection.
- **Timing.** The briefing comes before planning, which is right. But I could only choose its scope (`--path`) after I had already done most of the code discovery, because I needed that discovery to know which file lies under a context. In practice it arrived mid-review, not at the start.

## Misleading?

- Not misleading in content. The recorded plan line and the silent reminder could give a reader false comfort: "briefed" really means "briefed for the migration path only". I wrote that limitation into the plan, next to the line.
- D-160/D-219 (ledger organisations only, no interim adapter) look relevant at first glance and could push a reader to over-scope ("redirect everything to the ledger"). On reading the source, they do not govern this fix.

## Side observations (not EKS)

- The risk classifier was quick and useful: R2 with the migration, R1 without it. That makes the column decision visible as a tier decision. It puts `database/migration-approvals/manifest.json` into "default (no rule matched)", although that file is a production-migration control.
- The story's acceptance criteria cannot be fully met within its own scope (PBDIGIT-322 interaction). Neither EKS nor the story surfaced this; only running the tests did.

## Net judgement

EKS added **one decisive piece of governance knowledge** (D-331), which I would otherwise have missed and which reshaped two open questions. It added one confirming piece (D-289). It contributed nothing to the technical discovery, which made up most of the work. Its path scoping does not fit legacy-code stories, and that is exactly where D-331 matters most. The value lay in governance recall, not in engineering knowledge.
