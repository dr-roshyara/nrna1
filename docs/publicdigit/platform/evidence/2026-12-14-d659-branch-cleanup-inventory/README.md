# D-659 local branch clean-up: proposed deletion list (for the Principal's approval)

**Status: PROPOSAL.** Prepared by PDGE under D-659 (2). **Nothing has been deleted.** Read-only checks only.

**The rule (D-659 (2)):** a branch is listed only if all of these hold:
- it is **merged into `election-flow-updated`**: `git merge-base --is-ancestor <branch> election-flow-updated`;
- **its slice is verified accepted**, with its head at the accepted or authorised-merge state;
- its worktree, if it has one, has **no uncommitted changes** (`git status --porcelain` empty).

**Out of scope:**
- automation branches (D-652);
- EKS, KnowledgeOS, PKS and S-series branches (D-631);
- `main` and `election-flow-updated`;
- remote branches;
- anything uncertain.

Inventory before: `branches-before.md`.

## A · Proposed for deletion (8)
| # | Branch | Head | Accepted / merge authorised | Worktree (clean) |
|---|---|---|---|---|
| 1 | `membership/pbdigit445-m1-tests` | `78418c0c0` | D-537 (accepted), D-538 (local merge), D-546 (PBDIGIT-445 closed) | `../nrna1-pbdigit445-m1` (0 changes) |
| 2 | `organisation/pbdigit445-k4a1` | `e66666c76` | D-540, D-541 | `../nrna1-pbdigit445-k4a1` (0) |
| 3 | `organisation/pbdigit445-k4a2` | `02c7ae6a4` | D-543, D-544 | `../nrna1-pbdigit445-k4a2` (0) |
| 4 | `communication/pbdigit446-c0` | `21876577d` | D-549 (C-0 closed), D-550 (local merge) | `../nrna1-pbdigit446-c0` (0) |
| 5 | `communication/pbdigit446-c1a` | `d75dbe391` | accepted; merged in D-625 / D-626 (`b9d0d4b94`; integration register §3a VERIFIED) | `../nrna1-pbdigit446-c1a` (0) |
| 6 | `governance/pbdigit447-g1b` | `49d6ca4d1` | D-553 (accepted); merged in D-626 (`84f3b3800`) | `../nrna1-pbdigit447-g1b` (0) |
| 7 | `organisation/pbdigit448-o1` | `c0ed33a18` | accepted; merged in D-626 (`e17fb29bd`) | `../nrna1-pbdigit448-o1` (0) |
| 8 | `organisation/s5-thin-import-coordinator` | `75f84d1f2` | D-531 (accepted at this head), D-532 (local merge) | none |

**Method, if approved (executed by Session A; verified by PDGE):**
- For rows 1–7: `git worktree remove <path>`, with **no `--force`**, so git refuses if anything is uncommitted. Then `git branch -d <branch>`, with **lower-case `-d`**, so git refuses an unmerged branch.
- For row 8: `git branch -d` only.
- No remote branch is touched, and nothing is pushed.
- PDGE then writes `branches-after.md` and checks that only these 8 are gone and that each head is still reachable from `election-flow-updated`.

## B · Held: uncertain, not listed
| Branch | Why held |
|---|---|
| `identity/pbdigit-349-i3` (`b5d74762e`) | merged; but the head has 15 commits after I-3's accepted `d78090e6f`, including later non-merge work (e.g. `d7189d5c3`), and PDGE has not yet tied them to an acceptance (I-4, D-365) |
| `election-review` (`a23d83d11`), `enhance-election-only` (`3d295a590`) | merged, but these are older lines tracking remote branches; their acceptance and ownership are not established |

## C · Kept by rule
- **Automation (D-652):** `platform/pbdigit455-1`, `platform/pbdigit456-hook`.
- **EKS, KnowledgeOS, PKS and S-series (D-631):** `eks130/s2a-domain`, `kos-v11-ddd-refinement`, `kos/trial-8196-delta-verification`, `knowelegeos-modelling`, `pks`, `s-series/s5-r7-v29-repair`.
- **Lines:** `main`, `election-flow-updated`.
- **Not merged into the working line:**
  - `feature/laravel-12-upgrade`;
  - `governance/gb4-by-package-conflict-read`;
  - `membership/pbdigit429-b0-c2-attested-evidence`;
  - `organisation/s3-person-record`;
  - `organisation/s6e-calendar-recording-authority` (S-6e was accepted at `e67978498` per D-454, but the branch head `2e419ccf8` is not merged).

The detached worktree `../nrna1-pbdigit446-c0-merged` (`d3c5c0671`) holds no branch and is not touched.
