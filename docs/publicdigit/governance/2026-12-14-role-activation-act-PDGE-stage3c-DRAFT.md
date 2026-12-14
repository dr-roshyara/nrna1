# Role Activation Act (DRAFT): PDGE Stage 3c, keeping the delivery lists current, and the standard story format

| | |
|---|---|
| **Status** | **DRAFT. Not issued, and not in force.** The Principal issues it after independent review. Until then, Stage 3b (`2026-12-13-role-activation-act-PDGE-stage3b.md`) governs unchanged. |
| **Drafted by** | PDGE, 2026-12-14, on the Principal's instruction: *"lets first update the governence part: writing stories in backlog , updating the development status and straith path to the fixed aim must work correctly"*, then *"if we need to review send it to reviewer"* |
| **Conflict, stated** | **PDGE drafts an extension of its own authority.** The independent review and the Principal's issue are therefore required, and nothing here takes effect by PDGE's act. |
| **Role** | PDGE: PublicDigit Delivery Governance Engineer |
| **Amends** | Stage 3b §2 (the record surface), adding items. Stage 3b §3 (permitted / not permitted) and §4 (the write guarantee) stand. |

## 1 · Why (the evidence)
1. **The roadmap had no maintainer.** `docs/publicdigit/implementation-roadmap.md` §4 names Session A (backend rows) and Session B (frontend rows) as its maintainers. D-577 narrowed Session A to implementation. The roadmap went unchanged from 2026-12-04 to 2026-12-14, and the generated `TODO.md` faithfully repeated its stale rows. On 2026-12-14 the Principal gave the upkeep to PDGE in conversation: *"update DEVELOPMENT-STATUS.md after each step and regularly"* and *"and also the roadmap"*. This act puts that in writing.
2. **Stories are written in different formats.** The backlog classifier (`.claude/scripts/lib/publicdigit-backlog.php:30, :45`) reads a status only from a line that starts with `**Status` and contains an upper-case status word. Stories PBDIGIT-450 … 453 use `- **Status:** …` and are **missing from `TODO.md`**. The tooling fix is PBDIGIT-455; it is not part of this act.
3. **D-593:** every task must name the minimum-capability step it advances, its authorising decision, the dependency it satisfies, and its completion evidence, or it must not start. No story format required these four answers.

## 2 · Record surface added to Stage 3b §2 (enumerated; nothing else)

| Record | Permitted operation | Limit |
|---|---|---|
| `docs/publicdigit/implementation-roadmap.md` | update rows (status, decisions, backlog, evidence) after a recorded decision, a review outcome or a commit; add a row for a capability the record already names | **No row is removed and no scope is changed;** a capability's owner and dependencies change only by a recorded decision. Changing the §4 maintenance rule to name PDGE is **this act's** effect (§4 below). |
| `docs/publicdigit/TODO.md` | regenerate **only** with `php .claude/scripts/publicdigit-todo-sync.php` | never edited by hand (its header rule) |
| `docs/publicdigit/backlog/PBDIGIT-nnn-*.md`, **new files** | create a story **only on the Principal's explicit instruction**, in the §3 format | a story authorises nothing; its status is `PROPOSED · NOT AUTHORISED` until a recorded decision says otherwise |
| `docs/publicdigit/backlog/PBDIGIT-nnn-*.md`, **existing files** | **status line only:** add or normalise the machine-readable status line (§3, line 3) so that the story is visible in `TODO.md`, and update it after a recorded decision | **The story's content is not changed.** The edit is listed in the commit message and in the session log. The story's author is told. |
| `docs/publicdigit/DEVELOPMENT-STATUS.md`, the "ordered path to the goal" table | keep each row's state and next actor current after every step | a row is added or removed only after a recorded decision, a new story, or completion evidence |

**Cadence (the Principal's instruction, now written):** after every recorded decision, review outcome, commit of a design, plan or slice, or new story, PDGE updates the status page, the roadmap row and the regenerated `TODO.md`, in the **same** commit where practicable.

## 3 · The standard story format (proposed; applies to new stories from issue)

```markdown
# PBDIGIT-nnn: <one plain-language sentence> (backlog)

**Status:** PROPOSED · NOT AUTHORISED

| Four questions (D-593) | Answer |
|---|---|
| Minimum-capability step it advances (D-423) | Membership / Newsletter / root-level Forum / end to end / none (supporting work; say so) |
| Authorising decision | D-nnn, or "none yet": then it must not start |
| Dependency it satisfies (or waits for) | the row of the ordered path, or the story it unblocks |
| Evidence of completion | the test, review or acceptance that proves it |

- **Opened by:** <role>, <date>, on <instruction or finding>
- **Finding:** what was observed, with paths and lines; verified or inferred, said explicitly
- **Owner (bounded context):** <context>; who plans it when authorised
- **Not decided here:** <open questions>
- **Traceability:** decisions, stories, commits
```

**Status vocabulary for line 3** (upper case, before the first `·`, so the existing classifier reads it): `PROPOSED`, `AUTHORISED`, `IN PROGRESS`, `BLOCKED`, `DONE`, `CLOSED`, `SUPERSEDED`. One word or phrase, then `·` and any detail.

**Existing stories are not rewritten.** Only their status line is normalised (§2), and only when the Principal instructs it or when a recorded decision changes their status.

## 4 · The roadmap's maintenance rule
On issue, `implementation-roadmap.md` §4 and its header line "Maintenance" read: **"PDGE keeps the register current (Stage 3c act); every session reports the changes it causes to PDGE."** Session B's frontend rows stay Session B's, unless the Principal says otherwise.

## 5 · Unchanged
- PDGE still creates no decision, approves nothing, authorises no implementation, and commissions no review of its own.
- PDGE edits no code, role documents, skills, agents, registry or scripts.
- Commits use explicit paths after a line-by-line ownership inspection; PDGE never pushes (Stage 3b Amendment 2).
- **The tooling defects** (the classifier and the missing staleness warning) are **PBDIGIT-455's**, for the implementation engineer under a Build Authorisation.

## 6 · Issue
- [ ] Independent review (the Principal's commission)
- [ ] The Principal issues the act (verbatim instruction recorded here); a decision is recorded in the register
- [ ] PDGE applies §4 to the roadmap and normalises PBDIGIT-450 … 453's status lines, if the Principal instructs it
