# PBDIGIT-455: no warning when the implementation roadmap falls behind the decision record and the backlog (backlog; PROPOSED; NOT AUTHORISED)

**Status:** PROPOSED · NOT AUTHORISED

- **Opened** as a proposed backlog item by PDGE on the Principal's instruction (2026-12-14: *"yes, open both work items"*). **Not authorised.** It is a tooling change (shared `.claude/scripts/` and hooks), so it needs a plan, a review by tier and a Build Authorisation.
- **The four questions (D-593):**
  1. **Minimum-capability step advanced:** none directly. It protects the reliability of the status lists that report progress on all three steps (D-423). Under D-593 the Principal decides whether a supporting item may start.
  2. **Authorising decision:** none yet. The Principal asked for the lists to stay current: "DEVELOPMENT-STATUS.md should be updated automatically" (2026-11-18), and, on 2026-12-14, "update DEVELOPMENT-STATUS.md after each step and regularly", "and also the roadmap".
  3. **Dependency it satisfies:** a trustworthy `TODO.md`, which is generated from the roadmap.
  4. **Evidence of completion:** a test in which a roadmap older than the newest recorded decision, or a new backlog story the roadmap does not cite, produces a visible, non-blocking warning at session end. A current roadmap produces none.
- **Finding (PDGE, 2026-12-14):**
  - `publicdigit-todo-sync` rebuilds `TODO.md` faithfully from `implementation-roadmap.md`. But the roadmap was not changed from 2026-12-04 to 2026-12-14, so `TODO.md` repeated stale rows (e.g. MEM-07, MEM-12, ORG-06, COM-01) and had no row for the root-level Forum.
  - `development-status-sync` refreshes only the automatic block. Its one reminder ("no change-log entry dated today") is silenced by any entry.
  - **Nothing checks the roadmap's freshness.** The roadmap's maintenance rule names Session A for backend rows, and D-577 narrowed Session A to implementation, so the duty had no holder until the Principal gave it to PDGE on 2026-12-14.
- **Second defect found while opening this item (verified 2026-12-14):** the backlog classifier `.claude/scripts/lib/publicdigit-backlog.php:30` recognises a status line only when it **starts** with `**Status` (or a table cell), not a bulleted `- **Status:**`. Line 45 matches only upper-case words, so `proposed` does not count. **As a result, PBDIGIT-450 … 453 are missing from `TODO.md`'s open-story list** (verified: zero matches), and so is any story written in bulleted style. The remedy belongs in the same plan.
- **Likely remedy (for a plan, not decided):**
  - a check in `publicdigit-todo-sync` (or `development-status-sync`) comparing the roadmap's last change with the newest `D-nnn` in the register and the newest backlog story;
  - a warning, never a block (D-303 (1): failures visible, never swallowed).
- **Owner when planned:** PD-Implementation-Engineer (the scripts and tests: `tests/Unit/Tooling/PublicDigitTodoSyncTest.php`, `DevelopmentStatusSyncTest.php`). The roadmap's maintenance owner is a governance question for the Principal; it is now PDGE.
- **Traceability:** `.claude/scripts/publicdigit-todo-sync.{sh,php}`, `.claude/scripts/development-status-sync.{sh,php}`, `.claude/settings.json` Stop hooks; D-577; the DEVELOPMENT-STATUS change log, 2026-12-14.
