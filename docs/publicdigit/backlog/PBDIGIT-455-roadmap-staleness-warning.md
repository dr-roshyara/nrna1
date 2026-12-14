# PBDIGIT-455: an automatic delivery-records process: stories, development status and next to-dos updated at every stage (expanded from "no warning when the roadmap falls behind") (backlog)

**Status:** AUTHORISED · planning only (D-598): the PD-Implementation-Engineer writes a test-first plan; review by tier; then a Build Authorisation. No implementation authorised.

| Field | Value |
|---|---|
| Owner | Shared tooling (`.claude/scripts/`, hooks, CI) · plans and implements: PD-Implementation-Engineer · domain check of the effect vocabulary: PD-Architect, on request |
| Business objective | The Principal: *"We must have a automatic process, to update stories, to update development status, to update the next todos at each development stage."* Records must never again go stale silently. |
| Q1 · Minimum-capability step (D-423) | **none: supporting work.** It keeps the progress records of all three steps true. |
| Q2 · Authorising decision | **D-598** (planning only) |
| Q3 · Dependency it satisfies | trustworthy status for every row of the ordered path (DEVELOPMENT-STATUS) and of `TODO.md` |
| Q4 · Evidence of completion | the acceptance criteria below pass as tests (RED first); an independent review by tier; the Principal's acceptance |
| Dependencies | the canonical story format: proposed in the Stage 3c Rev 2 governance proposal (§4), whose review RV-20261214-04 is running. The plan states how it depends on that proposal's outcome. |
| Implementation conditions | risk tier from `npm run engineering-path:classify`; review depth D-585; Build Authorisation D-579; the slice plan is the implementer's (D-581) |

## The process the Principal asked for (the target)
1. **Decisions are machine-actionable.** When PDGE records a decision, it adds a fixed **effect line** to the register entry, e.g. `Effect: PBDIGIT-454 → AUTHORISED (design)`. **This is the only manual step**, and it is PDGE's.
   - *Annotated 2026-12-14 (RV-20261214-10 N-15): no longer the only manual step. Start records (by the working role) and blocker records (by PDGE) are manual too (D-605 (1)), and so is the deliberate apply step (D-611 (4)). Effect lines take the machine form `Effect (D-nnn (k)): …` (protocol Rev 6 §3.3a).*
   - *Annotated 2026-12-14 (RV-20261214-12 R12-12; D-624 (4), at the Principal's instruction): the effect-line form above is superseded. Since protocol Rev 7, a machine effect is a line **beginning `Effect: `** (protocol Rev 10 §3.3a). The note above is kept as history.*
2. **Stories carry fixed fields:** status, journey step, path position, blockers, next actor (the §4 format of the governance proposal).
3. **At every commit and at session end, automatically:**
   - *Amended by D-611 (4), 2026-12-14: (a) is **checked** automatically at every commit and session end, and **applied** only by the deliberate EV-11 step of the records role. (b)–(d) and the warnings are unchanged. The original text is kept for history.*
   - (a) new decision effects are **applied** to the stories' status lines;
   - (b) the **ordered path** on DEVELOPMENT-STATUS is **regenerated** from the stories;
   - (c) `TODO.md` and the **next to-dos** are regenerated;
   - (d) **visible warnings** report: an unreadable story; an effect not applied; a decision naming a story whose status disagrees; a stale roadmap; a journey story absent from the roadmap.
4. **CI runs the same comparison**, so stale records cannot be merged unnoticed.

## Acceptance criteria (each needs a failing test first)
1. **Parsing:** every story is classified, whether in the canonical format or a legacy variant found in the repository (bulleted `- **Status:**`, lower-case words, a status in a table cell). An unreadable story produces a **named diagnostic**, never a silent drop.
2. **Effect application:** a register entry with `Effect: PBDIGIT-n → S (detail)` updates that story's status line to `S · detail (D-nnn)`, **changes nothing else in the story**, and is idempotent. An effect naming a missing story produces a warning.
   - *Annotated 2026-12-14 (N-15; D-611 (3), D-617 (1)): effects apply only after the status baseline act. A legacy story with no later effect keeps its baseline lines byte for byte. The line format follows the PBDIGIT-455 plan's §6.3.*
3. **Status/decision consistency:** a story whose latest decision effect differs from its status line produces a warning naming both.
   - *Annotated 2026-12-14 (N-15; D-611 (3)): a legacy story carried by the baseline is not reported `[status-disagrees]`. The warning applies to effects recorded after the baseline act.*
4. **Path generation:** the "ordered path to the goal" table is generated from story fields. Hand-written text **outside** the generated markers is never changed. *Regression:* `development-status-sync` changes nothing outside its markers.
5. **Next to-dos:** `TODO.md` lists, per journey step, the next actionable rows and their next actor.
6. **Freshness:** a roadmap older than the newest decision, or than the newest journey-tagged story, produces a warning.
7. **Journey coverage:** a story whose journey step is Membership, Newsletter or Forum, but which no roadmap row cites, produces a warning. Other stories produce none (noise control).
8. **Triggers:** these run at session end (the Stop hook) and at commit; CI runs the consistency checks.
   - *Amended by D-611 (4), 2026-12-14: the checks run at session end, at commit and in CI. Effects are applied only by the deliberate EV-11 step (PBDIGIT-455 plan Rev 4.0, `627d4eb7f`).*
9. **Never blocking, never silent:** every warning is visible and actionable; no failure is swallowed (D-303 (1)). The CI check reports; whether it blocks a merge is the Principal's choice.
10. **No judgement by script:** scripts apply only recorded effects. They never infer authorisation, never create decisions, and never change a story's meaning.

## History (the original finding, kept)
- **Opened** by PDGE on the Principal's instruction, 2026-12-14 (*"yes, open both work items"*), as a roadmap-staleness warning.
- **Finding 1:** `publicdigit-todo-sync` rebuilt `TODO.md` faithfully from a roadmap that was unchanged from 2026-12-04 to 2026-12-14. `development-status-sync` refreshes only its automatic block, and its one reminder is silenced by any change-log entry. Nothing checked freshness. The roadmap duty had no holder after D-577.
- **Finding 2:** the classifier (`.claude/scripts/lib/publicdigit-backlog.php:30, :45`) read a status only from a line **starting** with `**Status` and containing an upper-case word, so **48 stories were invisible** in `TODO.md`, including the journey stories 402, 405, 406, 445 … 453.
  - On the Principal's instruction (*"fix the status lines now"*, then *"keep the status lines"*), PDGE added a readable status line to 46 of them (additions only, `45b21ff28`), bringing the count to 2 (PBDIGIT-31, PBDIGIT-63).
  - The classifier defect itself remains, and is criterion 1.
- **Finding 3 (the Principal, 2026-12-14):** stories must not be updated by hand; the process must be automatic. **Expanded on the Principal's instruction:** *"yes, expand 455 and keep the status lines"*.
- **Traceability:** D-577, D-593, D-598; `.claude/scripts/publicdigit-todo-sync.{sh,php}`, `.claude/scripts/development-status-sync.{sh,php}`, `.claude/scripts/lib/publicdigit-backlog.php`; `.claude/settings.json` Stop hooks; `tests/Unit/Tooling/PublicDigitTodoSyncTest.php`, `DevelopmentStatusSyncTest.php`; the governance proposal `2026-12-14-role-activation-act-PDGE-stage3c-DRAFT-rev2.md`.
