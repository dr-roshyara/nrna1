# PBDIGIT-452 · R11-1: what it means if the working line enters `main` (PD-Architect assessment)

**Status:** assessment, 2026-12-14. PD-Architect (AST-024), under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`.
- **Requested by** PDGE, on the Principal's instruction "RV-11 findings and PBDIGIT-452 next steps", assignment 3.
- **This is not a decision and not a recommendation of a route.** It describes the options and their consequences. **The merge route is the Principal's** (D-620 (2), R11-1).
- **Plan:** `docs/plans/20261214-1210-pd-architect-r11-1-working-line-into-main-assessment-plan.md`. The checks in Appendix A failed before this file existed, and pass now.

**Inputs (hashes verified 2026-12-14):**

| Input | Commit | SHA-256 |
|---|---|---|
| RV-20261214-11 report, finding R11-1 | `b07465d76` | `a646363d0ff7eea0694cf73ee9785b6c61b351b2d25158308e2f2a695133d73d` |
| PDGE's R11-1 topology verification | `6c87aa1c2` | `7b125854c679c6ccb5928b6f74544ec0018f99fdbc9651d463ff7840c3b3a94b` |
| PBDIGIT-452 plan, Rev 1.6 | `20ae810bd` | `d8795d912d630179758d154fb431002bae52cf996a3a89a0b97574bf3d6ec55e` |
| Decision register: D-606 (§11.376), D-609 (§11.379), D-620 (§11.390), D-214 (§11.113) | working tree | `a3032fc0b8a2d4ee1ba907c20f78e9c24e00dc8b661a039eb988c86baaa72b49` |

---

## 0 · In one paragraph, for the Principal

The repair is a few files. As planned, it would be merged into `main`. **`main` is four months behind the working line, so that merge would move `main` to the whole working line.** That means:
- the Laravel 12 upgrade;
- five of the thirteen bounded contexts that exist only on the working line;
- 42 new database migrations;
- around 29,000 research and governance files.

None of this has been reviewed as a step into `main`. Separately, the planned single upload of the repair branch would also publish about 2,094 commits that have never been pushed. **Whether `main` is the line that goes live is itself not established.** The deployment guide pulls a third branch, `public-digit`. So the real question is not "where does the repair go?" but **"what is `main` for?"** Only you can answer that.

---

## Facts used

**Verified** by PDGE (the topology verification, §1–§2), and not repeated here: `main` is an ancestor of `eec93d919`; there are 6,512 commits and 39,702 files; 1,129 files are under `app/`; the trial merge is a fast-forward; the working line is 2,094 commits unpushed.

**Verified** by me, read-only (`git ls-tree`, `git log`, `git merge-base`, `git show`; no fetch, no branch or reference changed):

| # | Fact | Evidence |
|---|---|---|
| V-1 | **Laravel 12 entered the working line as a maintenance commit**, `2bd6240a5` (2026-10-16), "chore(deps): upgrade to Laravel 12 and Laravel-Excel 4". The register has **no decision** on it; it records only an observation (register :262, "composer.lock has laravel/framework v12.70.0 … Observation only"). `main` locks `laravel/framework` **v11.41.3** | `git log -S`; `git show origin/main:composer.lock` |
| V-2 | **The PHP floor would move in two steps:** `main` `^8.2` → working line `^8.3` → after the repair `^8.5` (D-606) | composer.json on both lines; plan Rev 1.6 |
| V-3 | **Bounded contexts.** `main` has 11 folders under `app/Contexts`. The working line adds **Identity, Organisation, Platform, Communication and ReferenceGeography**. D-214 ratified the 13-context baseline on 2026-11-12, after `main`'s last commit (2026-08-05). So **`main` today predates the ratified model** | `git ls-tree` on both lines; register §11.113 |
| V-4 | **Migrations:** 42 files under `database/migrations` differ between the lines | `git diff --name-only` |
| V-5 | **Workflows:** `main` has 6. The working line adds `architecture-ratchet.yml` and `frontend-quality.yml`, both in the slice's allowlist (plan §4). `main`'s merge gate sets `php-version: '8.3'` and triggers on `[main, postgressql]` | `git ls-tree`, `git show` |
| V-6 | **The deployment guide pulls `public-digit`**, not `main` (`developer_guide/DEPLOY_TO_PRODUCTION.md`: `git pull origin public-digit`). `origin/public-digit` was last committed 2025-11-30. It is an ancestor of `main` (2,010 commits behind) and of the working line (8,522 behind). Whether the guide still describes reality is **H-1**, which is open (PBDIGIT-457) | `git merge-base`, `git rev-list` |
| V-7 | **Files named `.env.back_20260419_0138` and `.env.backup-laravel12` are tracked**, on `origin/main` and on the working line. The working tree shows them deleted, uncommitted. **Their contents were not read** (the session rules forbid it). Whether they hold credentials is unknown | `git ls-tree --name-only` |
| V-8 | `origin/postgressql` (2026-05-25) is also an ancestor of the working line, 7,579 commits behind | `git merge-base` |

**Not verified:**
- whether GitHub's `main` has moved since the last fetch (2026-11-16; PDGE's caveat stands);
- the repository's visibility on GitHub;
- whether Laravel 11's locked dependencies install and pass on PHP 8.5;
- the live server's branch and PHP (H-1, H-2).

---

## 1 · The application migration

- **What enters `main`:** a framework major version (Laravel 11 → 12, with Laravel-Excel 4) and the PHP floor at `^8.3`, raised to `^8.5` by the repair (V-1, V-2). It arrives together with four months of application change: 1,129 files under `app/` and 42 migrations (V-4).
- **Business meaning:** the upgrade was made as maintenance on a working branch and has never been decided (V-1). If `main` is, or becomes, the release line, merging **adopts the Laravel 12 upgrade by side effect** of a CI repair. That is the pattern the standing rule warns against: a ticket silently becoming architecture.
- **Architecture meaning:** the framework is confined to the Infrastructure layer by the house rules, so the *domain* is insulated from the upgrade by design. That is a design property, not evidence. Whether the Application and Infrastructure layers behave identically under 12 is shown only by the working line's own test runs, which `main`'s checks have never executed.
- **Database:** 42 migrations become part of `main`. They touch a database only when someone deploys and migrates. Nothing runs on merge. Risk arises at the first release from `main`, not at the merge.

## 2 · Integration risk

- **Textual risk: none observed.** The trial merge is a fast-forward with no conflicts, as of the last fetch. If GitHub's `main` has moved, this changes (not verified).
- **The risk is size, not conflict.** About 6,512 commits enter `main` unreviewed as a unit. No review commissioned to date has looked at "the working line as a candidate for `main`".
- **The coupling risk to PBDIGIT-452 itself is the sharpest.**
  - Under D-609 (2), knowledge-lint and regression-detector must pass on `main` after the merge, "or PBDIGIT-452 reopens".
  - After a fast-forward, those checks run on the **whole working line** for the first time.
  - A failure caused anywhere in four months of work would **reopen a repair that did not cause it**.
  - D-616 (1)'s single re-run does not help when the cause is real but outside the slice.
  - So the repair's acceptance would depend on the health of the whole line.
- **Publication risk (D-609 (1)).** The one authorised push of the slice branch publishes roughly 2,094 or more unpushed commits. That includes research corpora, session logs, governance records, and the tracked env-backup files (V-7, already on `origin/main`). The D-609 (1) question described "one upload of the repair branch". **Literally, the push is within it. In substance, it publishes far more than the question implied.**
- **Opening the pull request (D-610 (1), D-620 (1)) has the same publication effect.** Its diff shows all 39,702 files. That is harmless for running checks, since the request is never merged, but it is not the small diff a reader would expect.

## 3 · Release consequences

- **Is `main` the release line?** Not on the evidence. The guide deploys `public-digit` (V-6). `main` triggers regression-detector and the merge gate, so it acts as the **CI line**, not visibly as the release line. **H-1 decides this, and it is open.**
- **If `main` is or becomes the release line:** after the merge, `main` carries code that needs PHP 8.5 (after the repair) and Laravel 12. **PBDIGIT-457's precondition then becomes real at the next release from `main`:** the live server must run PHP 8.5 for both CLI and FPM, and the deployment guide must match (it still restarts `php8.1-fpm`).
- **If `public-digit` remains the release line:** merging into `main` releases nothing. PBDIGIT-457 stays a precondition of a later step that moves `public-digit`. In that case `main` has no release role, and the after-merge leg proves CI only.
- **The live elections:** nothing in this merge touches the live server by itself. The risk materialises only if someone deploys from a branch that now contains this code before PBDIGIT-457 is done.

## 4 · Existing architecture decisions affected

| Decision | Effect of the working line entering `main` |
|---|---|
| **D-214** (13 bounded contexts, ratified) | **Aligns `main` with the ratified model**: the five missing contexts arrive (V-3). Not a conflict. Today `main` *contradicts* D-214 by omission. The legacy folders `Election` and `Elections` are on both lines, so no change there |
| **D-607** (responsibility map; automation outside the product; reverse test) | D-607's boundary is **a dependency rule** (the product never depends on the harness), not a location rule. `.claude/` already exists on `main`. The merge adds 195 `.claude/` files and the `scripts/lib/EngineeringKnowledge` and `engineering/` trees. **The boundary is unchanged, but still unenforced:** the reverse test is specified (DRAFT §5a), not built. So after the merge `main` holds product and harness together with no executable check of D-607, as the working line does today |
| **D-606** (PHP 8.5) | Its "before the first release of this code" clause applies to whichever line is released. If that is `main`, it starts to bite at the merge (§3) |
| **D-620 (2)** | Its premise ("bringing the working line up to main is a separate matter") is **contradicted by the topology** (R11-1; PDGE §3). Revisiting it on this new evidence is not reopening a settled decision without cause |
| **The project instructions** | `CLAUDE.md` still says Laravel 11 / PHP 8.2 (register :262). After the merge, `main` would contradict its own instructions in two places. This is documentation, but it guides every agent |

## 5 · PBDIGIT-452's scope

- **Intended scope:** the CI PHP version alignment. That is a handful of files (plan §4 allowlist), with "any merge … other than" the named ones excluded, and "bringing `election-flow-updated` to `main` is not part of this slice" (plan line 132; D-620 (2)).
- **As planned, the merge exceeds that scope.** In repository terms it *is* the integration of the working line (PDGE §3). So **the planned merge is not within PBDIGIT-452's intended scope.** This is my assessment of the text, not a ruling.
- **The push and the pull request are within the wording** of D-609 (1) and D-610 (1), but they publish far more than their descriptions suggested (§2).
- Under the standing rule ("discovered work … becomes a backlog item"), **integrating the working line into `main` is discovered work.** It needs its own item, whichever option is chosen.

---

## 6 · The options and their consequences (no recommendation)

**No option is recommended.** Each changes a ruling (D-620 (1)/(2), and possibly D-609 (1)/(2)), so each returns to the Principal.

### Option A · Branch the repair from `main`

| | Consequence |
|---|---|
| What `main` receives | only the repair (a small diff), on Laravel 11 / `^8.2` code |
| The plan | **substantially rewritten:** a new base commit; the allowlist names two workflows absent from `main` (V-5); the tests rely on lock entries and an Architecture suite at the working line's versions; T4's PHP-version assertion needs checking against `main`'s code. Re-review required |
| Technical unknown | whether Laravel 11's locked dependencies install and pass on PHP 8.5 (**not verified**). If they don't, the repair on `main` needs dependency changes, which widens it |
| The working line | still has the broken CI. The repair must also be carried to it: **two copies of one change**, kept in step by hand |
| Scope and publication | stays within PBDIGIT-452's intent. The push publishes only the repair branch, if it is built from `main` |
| D-609 (2) after-merge leg | proves the repair on `main`'s old code, **not on the code being developed** |

### Option B · Integrate the working line deliberately, as its own story

| | Consequence |
|---|---|
| What `main` receives | the whole working line, on purpose, under a story with its own plan, review and acceptance |
| What that story must settle | whether to **adopt Laravel 12** (no decision exists, V-1); what `main` is for (H-1); a publication review of the 2,094 commits (including V-7); the 42 migrations' release path; the CI state of the whole line on `main`'s triggers |
| PBDIGIT-452 | either **waits** for B and then merges a small diff, or goes first with its merge **held** until B lands. Either way its after-merge leg runs on a line that B has already made green, so **its reopening is no longer tied to unrelated failures** |
| Cost | a large review, and time; 452's acceptance moves later |
| D-214 / D-607 | `main` aligns with D-214. D-607's reverse test could be made a condition of B, so the boundary is enforced at integration |

### Option C · Keep a target other than `main`

| | Consequence |
|---|---|
| Variants | **C1:** merge into the working line (`election-flow-updated`). **C2:** merge into `postgressql`, which also triggers regression-detector and the merge gate, but is 7,579 commits behind (V-8), so it carries the same fast-forward problem |
| C1: after-merge leg | Neither knowledge-lint nor regression-detector triggers on a push to the working line. knowledge-lint's `push` trigger names `[main, master]`, and it has no manual or scheduled trigger. regression-detector's `push` names `[main, postgressql]`, and a scheduled run uses the default branch's copy. (Trigger blocks read at `eec93d919`.) So **no manual run is possible as the files stand.** D-609 (2) would need a trigger change. That is a change inside the allowlisted workflow files, but **a change of scope**, and D-609 (2) itself would have to be revisited |
| `main` | stays at 2026-08-05: Laravel 11, 11 contexts, contradicting D-214. The question "what is `main` for?" stays open |
| Scope and publication | the merge stays within 452. The push still publishes the unpushed working line (the slice branch starts at `eec93d919`). **That holds for every option except A** |

**Cross-cutting fact:** whichever option is chosen, **the D-609 (1) push of a branch built on `eec93d919` publishes the unpushed working line.** Only option A avoids that.

---

## 7 · Questions for the Principal

| ID | Question | Class |
|---|---|---|
| Q-M1 | **What is `main` for:** the release line, the CI line, or neither? (Overlaps H-1) | **essential**: every option's consequences depend on it |
| Q-M2 | Is the Laravel 12 upgrade adopted? It exists only as a maintenance commit (V-1) | **essential** if the working line is to enter a release line; optional for option A or C1 |
| Q-M3 | May the 2,094 unpushed commits be published, and on what review (including the tracked env-backup files, V-7)? | **essential** before any push from `eec93d919` |
| Q-M4 | Should PBDIGIT-452's acceptance be decoupled from the health of the whole line? (D-609 (2) "reopens") | essential if the merge target is `main` without option B first |
| Q-M5 | Should a fetch be authorised to confirm GitHub's `main` has not moved? | optional: it changes only references, and the answers above assume it has not moved |
| O-1 | The tracked `.env.back_20260419_0138` and `.env.backup-laravel12` (V-7) deserve a check by their owner, whatever is decided here. I recommend a separate backlog item. **Not part of this assessment's subject** | observation |

---

## 8 · Review requirement

**Artefacts:** this file (commit and SHA-256 sent to PDGE); the inputs table above; the repository itself, for the read-only commands behind V-1 … V-8.

**A reviewer should challenge:**
1. Are V-1 … V-8 reproducible, and stated no more strongly than the commands show?
2. Is "the planned merge is not within PBDIGIT-452's intended scope" (§5) a fair reading of plan §4, line 132 and D-620 (2)?
3. Is the D-609 (2) coupling (§2) real, or does the plan's cause classification (line 136) already cover it?
4. Are the three options described neutrally, with no recommendation hidden in the wording?
5. Is anything here a decision? None is intended.

## What this document is not

Not a decision. Not a recommendation of a route. Not a review of the working line. No git state was changed, apart from committing this file and its plan.

**Traceability:** RV-20261214-11 R11-1 · PDGE topology verification (`6c87aa1c2`) · PBDIGIT-452 plan Rev 1.6 (`20ae810bd`) · D-606, D-609 (1)–(2), D-610 (1), D-616 (1), D-620 (1)–(3), D-214, D-607 · PBDIGIT-457 (H-1, H-2) · `2bd6240a5`.

## Appendix A · The acceptance checks (written before this assessment)

```python
"""Acceptance checks for the PD-Architect R11-1 assessment (written BEFORE it)."""
import re, sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: assessment does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("a646363d" in t and "7b125854" in t and "d8795d91" in t, "inputs pinned by hash")
for n in ["1 · The application migration","2 · Integration risk","3 · Release consequences","4 · Existing architecture decisions","5 · PBDIGIT-452's scope"]:
    need(n in t, f"section: {n}")
for o in ["Option A","Option B","Option C"]:
    need(o in t, f"{o} described")
need("not a recommendation" in t.lower() or "no recommendation" in t.lower(), "states no choice is recommended")
need(not re.search(r"\bI recommend (option|A|B|C)\b", t), "no option recommended")
need("2bd6240a5" in t, "Laravel 12 commit evidence")
need("public-digit" in t and "H-1" in t, "release-line fact (deploy guide) and H-1")
need("D-214" in t and "D-607" in t, "architecture decisions named")
need("D-609 (2)" in t and "reopen" in t, "after-merge coupling stated")
need("Verified" in t and "Not verified" in t, "evidence classes separated")
need("essential" in t and "optional" in t, "questions classified")
need("Review requirement" in t, "names its review requirement")
need(".env.back" in t and "not read" in t, "tracked env-backup observation, contents not read")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
