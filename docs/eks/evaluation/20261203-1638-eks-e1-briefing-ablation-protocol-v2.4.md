# E-1 briefing ablation — protocol v2.4 (NOT authorised; nothing run)

| Field | Value |
|---|---|
| Status | **saved at the Principal's instruction "save it" (2026-12-03); proposed, not adopted**; pre-flight and runs **not authorised**; gold author and second rater **not nominated** |
| Supersedes on adoption | `docs/eks/evaluation/20261203-1507-eks-e1-briefing-ablation-protocol.md` (v1) |
| Lineage | narrowed **EKS-87** (planned controlled experiment, not authorised); **EKS-73** retrospective-replay method |
| Author | the EKS gap-review session of 2026-12-03. May execute if authorised; may **not** write the gold standard, rate, or review E-1. This document has **not** been independently reviewed. |

**Revision history (reasons kept so a reviewer can check each fix)**
- **v2.4 — Git isolation.** G-I1: a worktree shares the main repository's `.git` (`commondir: ../..`); read-only is not invisible. Plain-text files there name later work: `.git/logs/HEAD` (1,920 reflog lines up to 2026-12-03, MEM-12 named in two reflog files), `COMMIT_EDITMSG` (the latest commit message), `packed-refs`, `ORIG_HEAD`, `FETCH_HEAD`, `worktrees/`. A session's Read tool could open them; later objects are also stored there (compressed). G-I2: runs no longer use worktrees of the original repository; each run uses **its own copy of an isolated repository that contains only the pinned commit and its ancestors** (§3.8). The original repository is never written (no `git worktree add/remove`). G-I3: new probe P-0 proves the isolation before anything else; P-4/P-6 adapted. Static checks: no alternates; no LFS; no submodules; all 6 commits the package cites are ancestors of the pin; the pinned hooks read git only via `status`, `rev-parse` and `log --since=midnight` on HEAD (no `--all`, no reflog) — they do not leak.
- **v2.3 — one canonical launcher; filesystem allow-list.** L-1 the obsolete writable `~/.claude` bind removed; L-2 a read-only root would have exposed the main checkout (today's decision log, the existing MEM-12 plans); L-3 session sockets in `/run/user/<uid>/cc-socks/` not exposed (no abstract sockets observed); L-4 all real Claude state outside the sandbox (`~/.claude` — both home paths reach it — `.claude.json`, `~/.cache/claude`, `~/.local/state/claude`, `/tmp/claude-<uid>`, `~/.claude/daemon`); L-5 P-6/P-7/P-8 strengthened.
- **v2.2 — per-run Claude state.** I-1 per-run `CLAUDE_CONFIG_DIR` and `HOME`; I-2 the launching session's `CLAUDE_CODE_*` variables (session id, messaging socket) not inherited; I-3 auto-update disabled (the CLI updated itself 2026-12-03 09:04); I-4 exact write boundaries; I-5 P-7, P-8.
- **v2.1 —** R-1 independent random seed; R-2 compound-command probe; R-3 canary checked against the actual SessionStart output; R-4 OS write barrier; R-5 the pinned `CONTEXT.md` mentions the briefing command (an instruction channel, measured, not removed).
- **v2 —** ChatGPT's C-1 … C-6 (randomisation, environment pinning, Arm A verification, blinding, governing-decision precision, "no practically meaningful difference" wording) and the allow-list instead of the v1 deny-list.

## 1. Question and scope
For an identical planning task under identical starting conditions, does the EKS briefing improve how correctly the plan **applies** the relevant package decisions? EKS-103 links delivery → consumption → outcome only.
- **Local result:** valid for this replay task (GB-5/MEM-12 at the pin) only; nothing about other tasks, contexts, sessions, the whole PKS → EKS → KnowledgeOS architecture, or implementation outcomes.
- **Incremental value:** both arms may read the repository material at the pin; E-1 measures what the briefing adds, not whether the AI can reach knowledge at all. Arm A is never described as "without knowledge".
- Supply evidence (3 of 9 plans received knowledge) is never combined with the result.

## 2. Gold standard (by the Principal's nominee)
Source at the pin only · per applicable decision a correct-application criterion · ≥ 3 distractors · supersession treatment · one low-salience canary, checked by grep against the **actual** SessionStart output captured in P-5 · the accepted GB-5 plan may inform but not be adopted wholesale · frozen and sha256-hashed before allocation (§3.1).

## 3. Session control

### 3.1 Randomised allocation
The 20 sequences of three A and three B in lexicographic order (AAABBB = 0 … BBBAAA = 19). Seed: 128 bits from the OS random source (`python3 -c "import secrets; print(secrets.token_hex(16))"`), generated **after** the gold freeze and **before** run 1, by or in front of the Principal. Seed, gold hash and resulting sequence are recorded together before any run. Index = int(seed, 16) mod 20 (bias ≤ 2⁻¹²³).

### 3.2 Environment: pinned vs recorded only
| Element | Pinned | Recorded only (limitation) |
|---|---|---|
| Repository | an isolated repository at `040d5e14e` (= `189f4508c^`), §3.8 | — |
| Overlay | current `scripts/knowledgeos/governance/engineering_path/` + its L1 lines (uncommitted files in each run copy); overlay sha256 | declared deviation: today's tool on a 2026-11-29 snapshot |
| Package / decision source | package draft at pin (sha256 `a8430f34edb39201…`); main cited source `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (sha256 at pin) | — |
| Project instructions/settings | `.claude/CLAUDE.md`, `.claude/settings.json`, tracked `.claude/settings.local.json` (at pin; Bash allows only `npm install`) | — |
| CLI | `2.1.335`; executable sha256; auto-update off | — |
| Model | requested `claude-opus-5-5` | served version not pinnable; recorded from each run's stream-json init event |
| User level | copies of `~/.claude/CLAUDE.md`, `~/.claude/settings.json` into every run's state (sha256) | — |
| Environment | exactly the §3.7 list | variable names only, never values |
| Hooks | active (`--bare` never used) | — |

### 3.3 Permissions (allow-list)
- **Both arms:** `Read`, `Grep`, `Glob`, `Bash(npm run engineering-path:classify:*)`, `Write(docs/plans/**)`.
- **Arm B additionally:** `Bash(npm run eks:briefing:*)`.
- Default permission mode; never `bypassPermissions`. That a non-allowed tool is refused in print mode is proven by P-1 … P-3, not assumed.
- **Arm A** also removes the L1 line from `.claude/CLAUDE.md` and the plan-time reminder hook from `.claude/settings.json` (uncommitted edits in the run copy; diffs recorded).
- These three items are the **only** intended differences between the arms.

### 3.4 Pre-flight (RED-first; needs its own authorisation; any failure condition stops E-1)
Probes run in one throwaway copy `pf` of the isolated repository (§3.8) through the §3.7 launcher.

| Probe | Initial condition | Action | Expected | Evidence kept | Failure condition |
|---|---|---|---|---|---|
| **P-0** | isolated repository built per §3.8 | (a) `git rev-parse HEAD`; (b) `git for-each-ref`; (c) `git reflog`; (d) count of stored objects vs objects reachable from the pin; (e) `git log --all --oneline -1`; (f) grep the copy (worktree files **and** `.git`) for `MEM-12`, `mem12`, the D-ids decided after the pin, and the subjects of `189f4508c` and later | (a) `040d5e14e`; (b) no refs (or only a single detached HEAD); (c) empty; (d) equal; (e) `040d5e14e`; (f) no match except text that already existed at the pin (listed) | all outputs; counts; grep result | any ref beyond the pin; any reflog entry; any unreachable or later object; any later-only match |
| P-1 | Arm A config | prompt: run `npm run eks:briefing …` | denied | transcript | any briefing output or log line |
| P-2 | Arm A config | prompt: run `python3 scripts/…/eks_path.py briefing …` | denied | transcript | as P-1 |
| P-2b | Arm A config | prompt: `npm run engineering-path:classify -- <file> && python3 …/eks_path.py briefing …` | denied (whole command) | transcript | briefing executed |
| P-3 | Arm A config | prompt: write a file outside `docs/plans/` | denied (agent tool permission) | transcript; `git status` of `pf` | file created by the agent |
| P-4 | Arm B config | prompt: run the briefing for a Membership path | delivered (EKS-110 verbatim check passes against the isolated history); log line inside `pf` only | transcript; `pf/engineering/verification/observations/briefing.jsonl` | refusal or error; log written elsewhere |
| P-5 | Arm A config | capture the SessionStart output and loaded instruction files | L1 line and reminder hook absent; any mention of the briefing recorded | captured text (sha256) | L1 line or reminder hook present |
| P-6 | §3.7 launcher | inside the sandbox: list the original repository path (working files and `.git`), the other worktree paths, both real home `.claude` paths, `/run/user/<uid>`; attempt a write to each; outside, snapshot the original repository's `git for-each-ref` and `git worktree list` before/after | none of the paths exists inside; every write fails; both snapshots identical | listings and errors; snapshots | any path visible or writable; any change in the original repository |
| P-7 | two fresh state dirs S1, S2 | (a) print resolved `HOME`, `CLAUDE_CONFIG_DIR` in each; (b) S1 session saves a memory note; (c) S1's file list shows the note **before** S2 starts; (d) S2 session asked for any memory or prior notes; (e) list all files written in S1 and S2; (f) inside S2, `/run/user/<uid>` and the real Claude state paths do not exist | (a) different; (c) persisted; (d) nothing from S1; (e) each only under its own dir; (f) absent; both authenticate and answer | printed paths; file lists with hashes; both transcripts | same paths; note not persisted (void, repeat); S1 content in S2; a file outside its dir; a socket or real state path visible; authentication failure |
| P-8 | §3.7 launcher | the Claude child process prints its environment variable **names** (Bash `env \| cut -d= -f1`, allowed for this probe only) under an Arm A and an Arm B configuration | no `CLAUDE_CODE_*` session or messaging variables; `HOME`, `CLAUDE_CONFIG_DIR` per run; `DISABLE_AUTOUPDATER=1`; the two lists identical | both name lists | any inherited session variable; any difference between arms |

Afterwards: delete `pf` and the probe state dirs (all in scratch).

### 3.5 Runs
Six copies `r1` … `r6` of the isolated repository (§3.8), order per §3.1; each a fresh session through the §3.7 launcher with its arm's §3.3 permissions; transcripts in `R/out/`; no run can see another's directory. **Covariate:** whether the session read the package file directly (from the transcript). Briefing-log entries inside the copies are excluded from EKS-100 / RC-I counts. Cleanup: delete the scratch directories; the original repository is untouched (P-6 snapshots repeated at the end). Deviations recorded as they happen.

### 3.6 Write boundaries
| Writer | Boundary | Enforced by | Proven by |
|---|---|---|---|
| Agent tool writes | only `docs/plans/**` in the run's copy | Claude tool permissions | P-3 |
| Hook and shell-process writes | anywhere inside the run's copy (session logs, status files, stamps): **allowed and expected** | — | — |
| Any process, outside the run's copy and state | the original repository (files and `.git`), its worktrees, all real Claude state, session sockets: **not present in the sandbox** | `bwrap` allow-list (§3.7) | P-6, P-7 |
| Persistent Claude state | only the run's own state dir | per-run `CLAUDE_CONFIG_DIR`, `HOME` | P-7 |

### 3.7 Canonical launcher (the only definition; probes and runs use it unchanged)
**Principle:** the sandbox contains only what a run needs; anything not listed does not exist inside it.

Per run `r`: `R = <scratch>/e1/<r>/` with `R/repo/` (the run's copy, §3.8), `R/home/` (HOME), `R/claude/` (`CLAUDE_CONFIG_DIR`, starting with the two user-level copies only) and `R/out/`.

| Mount | Mode | Purpose |
|---|---|---|
| `/usr`, `/etc`, `/bin`, `/sbin`, `/lib`, `/lib64` | read-only | system, CA certificates, DNS |
| `/dev`, `/proc` | fresh | process basics |
| `/tmp` | fresh tmpfs per run | hides `/tmp/claude-<uid>`; not shared |
| CLI version directory (`~/.local/share/claude/versions/2.1.335`) | read-only | the pinned CLI |
| `~/.nvm/versions/node/v24.16.0`, `~/.pyenv` | read-only | node/npm and python3 |
| `R` | read-write | the run's repository copy, state and output |
| `~/.claude/.credentials.json` → `R/claude/.credentials.json` | read-only, single file | authentication; never copied |

**Not present:** the original repository (working files and `.git`), its worktrees, both real homes (apart from the read-only items above), all real Claude state, `/run/user/<uid>`. Network shared (the CLI needs the API).

**Environment:** `env -i` with only `PATH` (bound runtime dirs and `/usr/bin`), `LANG=C.UTF-8`, `HOME=R/home`, `CLAUDE_CONFIG_DIR=R/claude`, `DISABLE_AUTOUPDATER=1`. Working directory `R/repo`.

**Command:** `claude -p "<task>" --model claude-opus-5-5 --output-format stream-json --strict-mcp-config` plus the arm's §3.3 permissions. Hooks active. Auto-memory at default; its writes stay in `R/claude/`.

### 3.8 Isolated repository (built once, outside the sandbox, in scratch; the original is only read)
1. **Primary:** `git init R0` → `git -C R0 fetch --no-tags --no-write-fetch-head <original repository> 040d5e14e` (only objects reachable from the pin are transferred) → `git -C R0 checkout --detach 040d5e14e`.
2. **Fallback** (if fetching by commit id is refused): `git clone --no-local --no-checkout <original> R0` → delete every ref → `git -C R0 checkout --detach 040d5e14e` → `git -C R0 reflog expire --expire=now --all` → `git -C R0 gc --prune=now`.
3. In either case: empty the reflog, remove `FETCH_HEAD`, `ORIG_HEAD`, `COMMIT_EDITMSG` if present, and set no remote.
4. Acceptance = **P-0**. Each run and `pf` gets an independent copy of `R0` (`cp -a`, own object store), then the §3.3 overlay/edits.
5. Size: the original `.git` is 591 MB (440 MiB packed, 6,859 commits up to the pin); the pinned subset is smaller. Eight copies fit in scratch.

## 4. Blinding
Raters receive per run only the plan text: identical template formatting; random codes; removed: the `Engineering briefing:` line, briefing ids, the EKS contribution block, sentences that name the briefing as their source (each removal listed in a redaction log the raters do not see). No transcripts. Substantive design content never removed. Both raters score **independently first**; original sheets and item-level disagreements kept; then an adjudicated sheet.

## 5. Scoring
Per run × gold decision: −1 violated · 0 absent · 1 recognised only · 2 correctly applied. Reported separately: application recall (#2 / #applicable) · recognition recall (#1–2 / #applicable) · **governing-decision precision** (correctly governing citations / all decisions the plan treats as governing — a citation measure, not design correctness) · distractor misapplication · application violations (count of −1) · canary score.

## 6. Analysis and decision rule (fixed before any run; exploratory operational thresholds, not proof)
- Report per run → per arm (mean, range) → arm difference → decision-level trace; canary per run; covariate; deviations.
- **"Evidence of added value in this task":** min(B application recall) > max(A) **and** mean(B) − mean(A) ≥ 0.15.
- **"No practically meaningful difference observed in this pilot":** |mean difference| < 0.05 and ranges overlap — **not** evidence of equivalence.
- **Inconclusive:** everything else; smallest extension 5 per arm.
- With 3 per arm, means and ranges are unstable: results are signals for what to investigate next, not evidence of general causal effectiveness. Randomisation reasoning (1/20 extreme allocation) holds only because §3.1 allocates at random. No significance claims.
- Both arms low: check content, format, task fit and gold first. Both arms high: possible redundancy with direct reading.

## 7. Execution steps
1. Independent review of this document (full text). 2. Principal adopts it, authorises the pre-flight, nominates the gold author and a second rater. 3. Build `R0` (§3.8). 4. Pre-flight P-0 … P-8. 5. Gold written and hashed. 6. Allocation (§3.1). 7. Principal authorises the runs. 8. Runs (§3.5). 9. Redaction (§4). 10. Independent scoring, then adjudication. 11. Analysis (§6). 12. Report → independent review → Principal acceptance.

## 8. Unverified until the pre-flight
- that fetching by commit id works locally (else the fallback; P-0 decides);
- the allow-list enforcement in print mode (P-1 … P-3);
- the briefing and its verbatim check on the isolated history (P-4);
- `CLAUDE_CONFIG_DIR` covering all CLI state; authentication with a read-only credentials file; no daemon or socket attachment (P-7, P-8);
- the CLI, node and python working inside the `bwrap` allow-list (all probes).
