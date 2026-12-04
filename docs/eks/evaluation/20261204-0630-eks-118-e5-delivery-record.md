# EKS-118 E-5 — delivery record (dimension A facts; pointers for B–D)

| | |
|---|---|
| **Authority** | E-5 authorised by the Principal ("authorise E-5", 2026-12-03); PBDIGIT-430 implementation and one briefing: D-499 (with its 2026-12-04 annotation on D-471 condition 4). |
| **Recorded by** | the EKS session, which is **the package's curator**. This record states checkable delivery facts only. It does **not** judge whether the package was relevant or useful (dimensions B and C): that is E-6, by an evaluator who is not the curator. |
| **Implementer evidence** | Session O-430, branch `organisation/pbdigit430-iana-zone-known` (worktree `../nrna1-pbdigit430`, based on `e7249a6a4`), folder `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/` on that branch. Nothing is merged or pushed. |

## 1. Order of events (verified from commits and the observation)
| Time (UTC) | Event | Evidence |
|---|---|---|
| 06:17:56 | needs log committed (20 entries) | `475c2adc0` adds `00-knowledge-needs-log.md` |
| 06:18:04 | briefing started (O-430's record) | `01-briefing.md` header |
| 06:18:05 | briefing observed as prepared, `head_commit` = `475c2adc0` | observation line (§3) |
| 06:18:47 | briefing saved unchanged; log entries 21–26 | `e98923c9d` |
| 06:19:24 … 06:26:43 | plan (R1), RED `020291b21`, GREEN `c15539b53`, regression `cecb2abc8`, use record and guide `c6807788e`, session log `4fde98759` | branch log |

The needs log was committed **before** the briefing: the observation's `head_commit` is the log commit itself. O-430 states that its timestamps on log entries 3–20 were estimated, not read, and corrected this in entry 21; the commit time is the binding fact.

## 2. Dimension A — retrieval (facts)
- **Resolved:** context `organisation`, from the path `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php`; outcome `briefing`, **exit 0**, stderr empty. The earlier `MISSING_PACKAGE` refusals do not recur when the package is passed with `--package` (the cause stated in the plan's E-5 row is confirmed).
- **Briefing id** `4ce54c9348a24f35a44103536981a3a2`; raw stdout sha256 `67b7b896…` (O-430's `SHA256SUMS`).
- **Package:** `PKG-ORGANISATION-GOVERNING-PILOT`, `docs/knowledge/portal/packages/organisation.yaml`, revision 9, status `reviewed; index, not authority; display-only ARB act R-104 …`, `reviewed_at_commit` `ad643b0d2`; file sha256 at the briefing's base `5e539b2b…` (the applied E-4 file).
- **Delivered:** 30 critical items with extracts and authority text; 10 by reference; 11 verification references; 0 conflicts; 4 gaps; the residuals note; the EKS contribution record.

## 3. The observation line, preserved here
`engineering/verification/observations/briefing.jsonl` is **git-ignored** (`.gitignore:45`), and this line exists only in O-430's worktree. It is copied verbatim so that it survives the worktree:

```json
{"agent_use": "not observed", "briefing_id": "4ce54c9348a24f35a44103536981a3a2", "candidates": null, "contained": {"by_reference": ["D-179", "D-278", "D-335", "D-339", "D-356", "D-375", "D-391", "D-408", "D-416", "D-453"], "critical": ["D-75", "D-101", "D-102", "D-103", "D-148", "D-233", "D-239", "D-280", "D-288", "D-354", "D-369", "D-371", "D-372", "D-373", "D-374", "D-376", "D-377", "D-378", "D-379", "D-381", "D-388", "D-389", "D-392", "D-413", "D-418", "D-426", "D-433", "D-446", "D-447", "D-452"]}, "context": "organisation", "event": "prepared", "head_commit": "475c2adc0abe403d4a32b00465b5d2ea79fb0e79", "observed_at": "2026-12-04T06:18:05Z", "outcome": "briefing", "package": {"knowledge_id": "PKG-ORGANISATION-GOVERNING-PILOT", "package": "organisation-governing-knowledge", "reviewed_at_commit": "ad643b0d2"}, "package_sources": ["docs/knowledge/portal/packages/organisation.yaml"], "reason": null, "request": {"contexts": [], "paths": ["app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php"], "refs": [], "task_text_length": 76, "task_text_sha256": "18d48da3ae22410b614944be38486a34db881705c5f53bec2b712f98bcd467fc"}, "schema": "eks.briefing.observation/v2"}
```

## 4. What the Markdown briefing does not show (facts about the renderer, not a judgment of usefulness)
The package carries, and the briefing's JSON item carries (`Item.basis`, `selection_basis`, `fields`), more than the Markdown prints. Searched in `01-briefing.md`:
- **Not rendered:** each item's `criticality_justification` and `selection_basis`; each by-reference item's **`exclusion_basis`** (the by-reference section prints only the id and the file path, with no line); the **`residuals` list** (only `residuals_note` is printed); **`criticality_depends_on`**; **`conflicts_note`**.
- **Consequence for the E-3 and K-1 work:** the corrected exclusion bases (by-reference review), the residual lists and the K-1 closure sentence in `conflicts_note` did not reach the session in Markdown. K-1's closure is visible only inside each item's authority text ("D-496 … closing K-1"); "critical is not authority" is visible as the generic notice, not as the package's sentence.
- This is **delivery evidence for E-6 and GR-18 / SD-1**, not a defect fix authorised now. Whether the Markdown should print these fields is a later EKS decision.

## 5. Pointers for dimensions B–D (O-430's own statements; not evaluated here)
- **B/C** (`00-knowledge-needs-log.md` 30 entries, 20 before and 10 after the briefing; `02-briefing-use.md`): O-430 reports that one item, D-452, changed its work (a design rule and a test assertion: `Etc/GMT+12` must stay known), that the verification references added 10 test files to its checklist, and that the rules the change rests on (D-424, D-471, D-499, R2-3, the exact-text rule) were not in the briefing, matching gap G-3. It did not credit items that only confirmed needs it had already answered.
- **Facts relevant to that statement:** D-424, D-471 and D-499 are not among the package's 40 rows (selection by code citation at `2f552ac1a`, gap G-3; D-499 postdates the package). This is recorded, not judged.
- **D** (`12-red.txt`, `13-green.txt`, `14-calendar-postgres.txt`, `15-architecture-suite.txt`): RED 1 failure + 1 error; GREEN adapter 9 OK, Organisation unit 164 OK; calendar on throw-away PostgreSQL 43 OK; Architecture suite unchanged (0 failures; 72 database-connection errors as in the baseline). Product acceptance is a separate act (D-499 (4)).
- **Not blind:** O-430 records that the commission named the fix direction and that the start-up hook showed D-499.

## 6. E-5 acceptance criteria (plan E-5 row, corrected 2026-12-04)
| Criterion | Result |
|---|---|
| The P3-3 task's briefing delivers (exit 0) | **met** |
| The Markdown shows the status text | **met** |
| Each item's own authority | **met** (authority text per critical item; none for by-reference items) |
| K-1's closure by D-496 | **partly**: in each critical item's authority text; `conflicts_note` is not rendered |
| The contribution record copied into the task plan | **partly**: the plan carries the `Engineering briefing: 4ce54c93… (briefing, exit 0; scope: …)` line; the full contribution record is in `01-briefing.md`, not in the plan |

## 7. Next
E-6 needs the Principal's go and an evaluator who is not the curator. PBDIGIT-430 acceptance and merge are separate product acts (D-499 (4)). The observation store being git-ignored and the unrendered fields are inputs to E-6 and GR-18 / SD-1.
