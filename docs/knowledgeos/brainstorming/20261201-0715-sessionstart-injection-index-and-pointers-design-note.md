# Design note — SessionStart injection: an index and pointers instead of whole files (EKS-119)

| | |
|---|---|
| **Status** | **DESIGN NOTE, for Principal review.** Implementation is **not** authorised. No file content is deleted, moved or rewritten by this note or by the proposal it contains. |
| **Authorisation** | Principal, 2026-12-01 (Group B, P-1): preparation of a backlog item and a design note only |
| **Owner** | platform: CAP-01 / BC-6; asset AST-002 `.claude/scripts/inject-context.sh` |
| **Placement** | `doc-placement.php --scope=product-specific --domain=knowledgeos` → `docs/knowledgeos` (exit 0); the existing `brainstorming/` subfolder |
| **Labels** | [V] verified here · [D] documented · [I] interpretation · [U] unknown |
| **Revision** | **Revision 2 (2026-12-01):** "EKS-119 Design Correction Round 1", C-1 … C-5 (map in §10). Revision 1: commit `a07560ba0` |

## 1. Problem (what actually happens)
| # | Finding | Evidence |
|---|---|---|
| P-1 | The hook prints **1,007,948 bytes**, in five parts: `MEMORY.md` (237 KB, 1,197 lines); `CONTEXT.md` (634 KB, 6,194 lines); `CONTEXT-publicdigit.md` (124 KB, 945 lines); the "active plan"; today's session log. It also prints the context-router suggestion | [V] `bash .claude/scripts/inject-context.sh \| wc -c`; script l.13–49 |
| P-2 | The harness keeps oversized hook output **out of context**. It saves it to a file and shows a **2 KB preview**. This session: "Output too large (985.5KB). Full output saved to: … Preview (first 2KB)" | [V] this session's start |
| P-3 | So the session sees the banner and the start of `MEMORY.md`, and **nothing** of `CONTEXT*.md`, the plan or the session log, unless it reads the saved file or the sources | [V] (P-1 order + P-2) |
| P-4 | The **active plan is stale**. With no `Plan:` line in `CONTEXT.md`, the hook takes the first `.claude/plans/*.md` in its prose: `.claude/plans/encapsulated-hopping-hamster.md`, 2026-09-16 (`CONTEXT.md` l.2256). Since ES-004.2, plans live in `docs/plans/`, which the regex `\.claude/plans/…` cannot match | [V] script l.30–39 |
| P-5 | The size threshold at which the harness switches to a preview is **not known** to this note. It is somewhere below 912 KB, the level already truncated on 2026-11-27 | [U] |
| P-6 | The state files hold several lanes in one file, with "current" markers that are not uniform. `CONTEXT.md` has `(CURRENT for EKS)` and `(CURRENT for this lane)` entries (1,068 and 393 bytes). `CONTEXT-publicdigit.md` uses "latest" and "NOTE" headings and has **no** `CURRENT` marker | [V] grep |
| P-7 | The workflow (`.claude/CLAUDE.md`, "Workflow") already tells every session to read `MEMORY.md`, `CONTEXT.md`, the plan and today's log. The injection is meant to make that reading mechanical (script header l.2–5) | [V] |

**Developer impact [I]:** every session in every lane starts without its intended grounding. Sessions either rediscover the state by reading large files, or proceed without it. A stale plan is offered as "active".

## 2. Goal and constraints
- **Goal:** what is injected fits inside the in-context limit and gives each session:
  1. what the files are and where they are (pointers);
  2. the current state entries;
  3. the correct active plan, or a clear "none declared";
  4. today's session log.
- **Constraints (from the authorisation):**
  - the source files are not changed, moved or deleted;
  - no CAP-01 or platform redesign;
  - no change to the CLAUDE.md workflow;
  - other hooks are untouched.

## 3. Alternatives
| # | Alternative | Fits the limit? | Loses information? | Change needed | Assessment |
|---|---|---|---|---|---|
| A0 | Status quo | no | **yes, in practice** (P-3) | none | rejected: fails every session |
| A1 | **Index and pointers:** banner, then per file its path, size and `## ` headings (MEMORY.md headings alone are about 7.6 KB; CONTEXT.md about 10.4 KB; CONTEXT-publicdigit.md about 11.7 KB) | likely, with trimming [U] | no; full files are pointed to | script only | sound, but headings alone are about 30 KB, so they need a cap (A2) |
| A2 | **Current entries plus pointers:** inject only the sections marked current per lane, plus a capped list of the latest N headings per file, plus pointers | yes (about 2–8 KB [I]) | no | script only; depends on markers (P-6) | **recommended** together with A1 |
| A3 | Archive old content to shrink the files (there is a precedent: the 2026-09-28 `CONTEXT.md` archive) | yes | no (moved) | **content relocation** | **excluded** by this authorisation; a separate decision |
| A4 | No injection; rely on the CLAUDE.md "read first" rule | yes | the reading becomes optional | script removal | rejected: loses the mechanical guarantee (P-7) |
| A5 | Per-lane injection, selected by a session label | yes | no | needs a lane signal at session start; no such signal exists in the hook [V] | defer; the label mechanism (`session-bootstrap.php`) is ON_DEMAND, not at SessionStart |

## 4. Proposed design (A1 + A2) [proposal]
The output order is unchanged. Each part has a **byte budget**:

| Part | Content | Budget [I] |
|---|---|---|
| Banner | as today, plus one line: "Full files are not injected; read them by path when needed." | 0.3 KB |
| `MEMORY.md` | path, size, last-modified; its `## ` headings (about 87; the long tail is cut to a cap) | ≤ 4 KB |
| `CONTEXT.md` | path, size; **the `## … (CURRENT …)` sections**, per the §4.1 rules; then the latest 10 `## ` headings | ≤ 4 KB |
| `CONTEXT-publicdigit.md` | path, size; its latest 10 `## ` headings (there is no `CURRENT` marker, P-6); §4.1 applies if markers appear | ≤ 2 KB |
| Active plan | per §4.2 | path + first 40 lines, ≤ 3 KB |
| Today's session log | as today, capped | ≤ 3 KB, with a pointer if cut |
| Context-router output | as today | small |

All part budgets are **provisional design parameters** (C-1).

- **Total budget (C-1).** **16 KB is a provisional, unverified figure [U].** It is not a requirement and not a verified limit.
  - The final budget is set **only after** the pre-implementation measurement (§8 M-1, M-2) has established the size that the session environment reliably keeps in context.
  - It is then set with a safety margin below that size.
  - If the measured limit is lower than 16 KB, the part budgets shrink in proportion. The pointers are kept first.
- **Hard stop:** if the assembled output would exceed the total budget, drop parts in reverse priority and keep the pointers. Pointers are never dropped.
- **Unchanged:** all source files; the script's self-healing `mkdir`; its exit-0 behaviour.

### 4.1 CURRENT-marker handling (C-2; defensive, with no change to the source files)
A CURRENT section is a `## ` heading containing `(CURRENT`. Its body runs to the next `## ` heading.

| Case | Behaviour |
|---|---|
| **Absent** (no marker in a file) | print no "current" content for that file. Print `no CURRENT marker found`, the latest 10 headings and the pointer. **Never** present the newest entry as current |
| **One marker per lane** | print the section in full, within its budget |
| **Duplicated** (two markers for the same lane text, e.g. two `(CURRENT for EKS)`) | print **both headings**, the first section's body within budget, and the line `duplicate CURRENT markers for <lane>: verify in <path>`. Do not choose silently |
| **Malformed** (e.g. `CURRENT` without parentheses, or `(CURRENT` in body text rather than a heading) | not treated as a marker. Only `## ` headings containing `(CURRENT` count. The heading list still shows the entry |
| **Too large** (a section larger than its budget) | print its first lines up to the budget, then `… truncated: <n> of <m> bytes; read <path> from line <l>`. The pointer carries the line number |
| **Superseded entries** (headings containing "superseded") | never printed as current, even if they contain `CURRENT` |

### 4.2 Active-plan resolution (C-3; fail-safe)
1. **Only an explicit declaration counts.** A line in `CONTEXT.md` matching `^Plan:[[:space:]]+<path>`, the **first** such line.
2. **Supported path conventions:** `docs/plans/<file>.md` (ES-004.2) and `.claude/plans/<file>.md` (historical). Repository-relative paths only. Any other form → `declared plan path not supported: <path>`.
3. **Declared and readable:** print the path and the first 40 lines, within budget.
4. **Declared but missing or unreadable:** print `declared plan not found or unreadable: <path>` and keep the pointer. **Never substitute another plan.**
5. **No declaration:** print `active plan: none declared (add a "Plan:" line to CONTEXT.md to declare one)`.
6. **Removed heuristics:** the current fallbacks (the first `.claude/plans/` path found in prose, and the most recently modified file) are **removed**. A plan is never inferred from prose, file ordering or modification time. A stale reference such as `encapsulated-hopping-hamster.md` therefore can never be selected.

### 4.3 Failure behaviour (C-4)
Each part is produced independently. A failure in one part (missing file, unreadable file, parse error, timeout of the router):
- prints one line, `<part>: unavailable (<reason>); source: <path>`;
- **keeps every pointer**;
- never prints content from another source in its place;
- never adds content beyond that part's budget;
- the script still exits 0.

If the whole script fails before printing anything, the session starts without injection, as it effectively does today. This is no worse than the status quo, and it is covered by a test (§8 T-7).

**Small, separately decidable details:**
- **D-1:** whether to standardise a `(CURRENT for <lane>)` marker in `CONTEXT-publicdigit.md`. That is a content convention, not a relocation, but it is outside this authorisation.
- **D-2:** whether to add a `Plan:` line to `CONTEXT.md`. That is a content edit, also outside this authorisation.

The design works without either; it then prints "none declared" and the latest headings.

## 5. Benefits [I]
- Every session again receives the current state and correct pointers, for about 1–2% of the current byte count.
- A stale plan is no longer presented as active.
- No content is lost: everything stays in the files, one Read away.

## 6. Risks
| Risk | Mitigation |
|---|---|
| The harness limit is lower than the budget (P-5) | measure first (§8 M-1, M-2); the budget is a parameter |
| A lane's current entry is not marked, so it is missed | the latest headings are printed for every file; D-1 is offered |
| Heading lists are noisy | caps; latest first |
| The wrong plan is shown | "none declared" instead of a guess |
| The script breaks and the session starts with nothing | exit 0 always; on any error, print the pointers only; a test covers it |
| Other consumers depend on the full output | none found: the output is consumed only as session context [I]. `context-router.py` and `session-bootstrap.php` read the files directly [V: script; router has no writes] |

## 7. Implementation boundaries (for a future commission; not authorised)
- Change **only** `.claude/scripts/inject-context.sh`, plus a test script for it.
- Do not edit `MEMORY.md`, `CONTEXT*.md`, plans or session logs. Do not change `settings.json` hook wiring.
- Registry: AST-002 is registered. Its record would need a note (EKS-109 RD-2 already lists AST-002 as stale). That needs its own act.
- Test-first (RED → GREEN), with the classifier tier recorded in the implementation plan.

## 8. Verification approach (C-5)
Nine groups. Only groups 2–8 are **acceptance tests**. Group 1 comes before implementation; group 9 is an observation, not proof of effectiveness.

| Group | # | Check | Kind |
|---|---|---|---|
| **1. Pre-implementation measurement and budget** | M-1 | In a fresh session, emit a padded test output at about 4, 8, 16 and 32 KB (a throwaway local hook, not committed). Record for each whether it arrives in context, or whether "Output too large" / a preview appears | manual measurement; recorded |
| | M-2 | Repeat the size nearest the boundary once, to see whether the behaviour varies. **Set the final budget below the smallest truncated size, with a margin.** Record the figure and its evidence. The 16 KB budget is replaced by this measured value | decision input |
| **2. Implementation tests** | T-0 | Tests are written first (RED) against fixture files, never against the live `.claude/` files; then GREEN | test-first discipline |
| **3. Output size and delivery** | T-1 | Output ≤ measured budget on fixtures **and** on the current repository files (`bash inject-context.sh \| wc -c`) | automated |
| | T-2 | Each part is within its budget; pointers are always present | automated |
| **4. Source selection and markers** | T-3 | Each §4.1 case: absent; one; duplicated; malformed; too large; superseded | automated, one fixture each |
| **5. Plan resolution** | T-4 | Each §4.2 case: no declaration → "none declared"; a `docs/plans/` declaration; a `.claude/plans/` declaration; declared but missing; an unsupported path; a prose-only mention of an old plan → **not** selected | automated |
| **6. Preservation of source files** | T-5 | `git diff --exit-code` on `MEMORY.md`, `CONTEXT*.md`, plans and session logs after a run: byte-identical | automated |
| **7. Failure paths** | T-6 | Each part unavailable in turn: one reason line, pointers kept, no substitution, no oversize, exit 0 | automated |
| | T-7 | The whole script failing early: exit 0, no partial oversized output | automated |
| **8. Worktree execution** | T-8 | Run from a git worktree: the paths resolve to that work tree's `.claude/` (RC-E context) | automated or scripted manual |
| **9. Post-implementation observation** | O-1 | For one week, note whether sessions start with current state and the correct plan, without searching. A plain note; **not** an acceptance test, **not** a measurement of effectiveness, **no** instrumentation | observation |

## 9. Open questions for the Principal
- **Q-1:** approve A1 + A2 as the design direction?
- **Q-2:** authorise D-1 and D-2 (marker and `Plan:` line conventions) separately, or not at all? The design does not need them (§4.1, §4.2).
- **Q-3:** authorise an implementation commission (script and tests only), with M-1 and M-2 first?
- **Q-4:** A3 (archiving old content) is a separate decision, if ever wanted.

**Note on the `Plan:` line [I].** Until D-2 is decided, sessions will see "active plan: none declared". That is honest and safe, and better than today's stale plan.

## 10. Correction round 1 (C-1 … C-5) and scope check
| C | Correction | Sections |
|---|---|---|
| C-1 | 16 KB stated as provisional and unverified; the final budget comes only from measurement (M-1, M-2), with a margin | §4, §8 group 1 |
| C-2 | Defensive CURRENT-marker handling for the absent, duplicated, malformed, too-large and superseded cases, with no change to the source files | §4.1, T-3 |
| C-3 | Explicit-declaration-only plan resolution; two supported path conventions; safe reporting when missing or unsupported; the heuristics removed | §4.2, T-4 |
| C-4 | Per-part failure isolation: a reason line, pointers kept, no substitution, no oversize, exit 0; early whole-script failure tested | §4.3, T-6, T-7 |
| C-5 | Verification regrouped into the nine commissioned groups; the observation is separated from acceptance tests | §8 |

**Scope check (confirmed):**
- the repair addresses a **verified** defect (P-1 … P-4);
- the **existing** mechanism (AST-002) is repaired, not replaced by a subsystem;
- the implementation would touch only `inject-context.sh` and its tests, **subject to a separate Principal decision**;
- no source content is relocated, deleted or rewritten;
- no change to the CLAUDE.md workflow; no other hooks; no CAP-01 redesign; no new capability or agent.

**Recorded as separate, unresolved, not acted on:**
- M-1 needs a throwaway local hook in a fresh session. That is a manual act by whoever implements, inside the future implementation commission, not before it.
- The AST-002 registry note (EKS-109 RD-2) needs its own act.

**Remaining risks:**
- the measured limit may vary by client or version (M-2 checks once only);
- the heading lists may still be noisy;
- "none declared" persists until D-2 is decided.
