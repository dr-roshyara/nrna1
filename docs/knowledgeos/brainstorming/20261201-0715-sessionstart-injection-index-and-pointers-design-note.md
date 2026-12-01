# Design note — SessionStart injection: an index and pointers instead of whole files (EKS-119)

| | |
|---|---|
| **Status** | **DESIGN NOTE, for Principal review.** Implementation is **not** authorised. No file content is deleted, moved or rewritten by this note or by the proposal it contains. |
| **Authorisation** | Principal, 2026-12-01 (Group B, P-1): preparation of a backlog item and a design note only |
| **Owner** | platform: CAP-01 / BC-6; asset AST-002 `.claude/scripts/inject-context.sh` |
| **Placement** | `doc-placement.php --scope=product-specific --domain=knowledgeos` → `docs/knowledgeos` (exit 0); the existing `brainstorming/` subfolder |
| **Labels** | [V] verified here · [D] documented · [I] interpretation · [U] unknown |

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
| `CONTEXT.md` | path, size; **the full text of every `## … (CURRENT …)` section**; then the latest 10 `## ` headings | ≤ 4 KB |
| `CONTEXT-publicdigit.md` | path, size; its latest 10 `## ` headings (there is no `CURRENT` marker, P-6) | ≤ 2 KB |
| Active plan | a `Plan:` line in `CONTEXT.md` if present, accepting `docs/plans/…` as well as `.claude/plans/…`; otherwise **"none declared"**, never the mtime or prose guess (P-4) | path + first 40 lines, ≤ 3 KB |
| Today's session log | as today, capped | ≤ 3 KB, with a pointer if cut |
| Context-router output | as today | small |

- **Hard stop:** if the assembled output would exceed the total budget (initially **16 KB [U]**, to be checked against the real limit, P-5), drop parts in reverse priority and keep the pointers. Pointers are never dropped.
- **Unchanged:** all source files; the script's self-healing `mkdir`; its exit-0 behaviour.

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
| The harness limit is lower than the budget (P-5) | measure first (§8 V-1); the budget is a parameter |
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

## 8. Verification approach
| # | Check |
|---|---|
| V-1 | **Find the real limit:** run the new hook in a fresh session at two budget sizes and observe whether the output arrives in context, with no "Output too large" message. Record the result; set the budget below the observed limit |
| V-2 | Output size ≤ budget on the current repository files (automated: `bash inject-context.sh \| wc -c`) |
| V-3 | The output contains each source file's path, and every `(CURRENT …)` section in full |
| V-4 | Active plan: with no `Plan:` line → "none declared"; with `Plan: docs/plans/x.md` → that plan; never `encapsulated-hopping-hamster.md` from prose |
| V-5 | The source files are byte-identical before and after (`git diff --exit-code` on them) |
| V-6 | Failure path: a missing file or an unreadable plan still gives exit 0 and the pointers |
| V-7 | Works when started from a worktree (the script `cd`s relative to itself; RC-E context) |
| V-8 | One week of observation: sessions cite current state without having to search for it. A plain note, no metric |

## 9. Open questions for the Principal
- **Q-1:** approve A1 + A2 as the design direction?
- **Q-2:** authorise D-1 and D-2 (marker and `Plan:` line conventions) separately, or not at all?
- **Q-3:** authorise an implementation commission (script and tests only), with V-1 first?
- **Q-4:** A3 (archiving old content) is a separate decision, if ever wanted.
