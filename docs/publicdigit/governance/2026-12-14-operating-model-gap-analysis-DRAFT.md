# The proposed "Standard Software Development Operating Model": gap analysis and first delivery-flow measurement (PDGE, DRAFT)

**Status: DRAFT, NOT IN FORCE.** An analysis by PDGE, 2026-12-14, of the principal reviewer's proposal to establish a *"PublicDigit Standard Software Development Operating Model, Version 1.0"*, pasted by the Principal with the instruction to follow it where PDGE agrees.
- **This analysis creates no new standard, no new role and no new process.** It decides nothing; the choices are the Principal's (§5).
- The business priority is unchanged: Membership → Newsletter Release 1 → Forum (D-423).
- The principle D-600 applies to every process: automation and process records support decisions and never make them.

## 0 · Plan (written before the work)
1. **Analyse the proposal** as a DDD architect and full-stack engineer. Write the disagreements first (§1).
2. **Canonical discovery before modelling** (the Operating Loop's phase 3; ES-005.4). For each of the proposal's twelve contents, search the repository for an existing artefact: EXISTS, PARTIAL or GAP, citing the file (§2).
3. **Test first.** The acceptance checks (Appendix A) were written and run RED before this document. Among other things, they verify that **every cited file exists**, so nothing here is invented.
4. **Measure, don't assert.** The proposal's one new idea, delivery-flow and process assurance, is measured today from existing records, each figure with its source (§3).
5. **Act only within PDGE's existing mandate** on the parts PDGE agrees with (§4). Return the rest to the Principal with options (§5).

## 1 · Disagreement first
**PDGE agrees with the proposal's diagnosis:**
- a process is stable while work content varies;
- six responsibilities are needed, with a clear separation of authority;
- PDGE coordinates and never decides requirements or architecture;
- handovers need defined inputs and outputs;
- **the cooperation itself must be verified, not only the product.**

**PDGE disagrees with its remedy, "establish a Standard Operating Model v1.0 as a foundational engineering standard", for four reasons:**

| # | The proposal says | PDGE's disagreement | Evidence |
|---|---|---|---|
| W-1 | Create a new standard with twelve contents | **Most of it already exists** (§2: 7 EXISTS, 3 PARTIAL, 2 GAP). A new v1.0 document would be **a second copy** of rules that live elsewhere, against "rules live once" (ES-005.4) and the Operating Loop's canonical-discovery phase ("if one exists, consume or extend it — never create a second"). | §2 |
| W-2 | Make it "a foundational engineering standard … rather than another PublicDigit plan" | **The methodology freeze** (2026-08-01, the standing rule in `.claude/CLAUDE.md`) forbids protocol refinement and process evolution *"unless PublicDigit implementation exposes a genuine deficiency"*. A cross-product standard also needs repeated evidence before promotion (ES-006.1, *"never promote methodology from a single occurrence"*). A Principal exception is possible (there is precedent, 2026-11-27), but it should be a conscious choice, not a side effect. | `engineering/governance/ES-006-Engineering-Knowledge-Governance.md` |
| W-3 | Ask PD-Architect to design it, PDGE to assess it, Session A to assess feasibility, and PD-Reviewer to verify it | **The cost falls on the delivery path.** Today there were **53 commits and none touched product code;** the last product-code commit was on 2026-12-10 (FL-1, FL-2). All four roles would spend another cycle on process while the Membership path waits on 7 blocked rows (FL-3). | §3 |
| W-4 | One lifecycle with ten stages | **The stages already exist** under other names (EP-03 readiness → EP-01 plan → Build Authorisation → RED/GREEN → review → acceptance; the Operating Loop's 14 phases). **Stage 9, release and operation, is the genuine gap for PublicDigit** (C-6). It belongs to the merge and deployment work already blocked behind PBDIGIT-452, not to a new standard. | §2 |

**One qualification of PDGE's own position:** the proposal's point about cooperation quality is correct, and **PDGE has been failing it.** The measurements in §3 show a process consuming the week. Monitoring delivery flow is already PDGE's mandate (`docs/publicdigit/roles/pdge.md` §1: "what is missing … what dependency comes first … who must act next"), so it needs no new standard, only doing. §4 starts that.

## 2 · Canonical discovery: the proposal's twelve contents against what exists

| # | Proposed content | Status | Where it already lives | Gap, if any |
|---|---|---|---|---|
| C-1 | Standard roles and responsibility boundaries | EXISTS | `docs/publicdigit/roles/00_index.md` (responsibility · never does), with the four role files; D-577 … D-581 | none for PublicDigit |
| C-2 | Lifecycle and stage definitions | PARTIAL | the Operating Loop (`.claude/CLAUDE.md`; template `docs/implementation/PublicDigit_Engineering_Protocol_Proposal.md`, frozen, proposed and not adopted); EP-01/02/03 in `docs/implementation/Implementation_Process_v1.1_Draft.md` | release and operation (C-6); the protocol is **not adopted** |
| C-3 | RACI and decision authority | EXISTS | the role index, plus the decision register (authority lives with the Principal: D-579, D-593); the responsibility matrix in protocol Rev 3 §3.7 | a single one-page view (an index, not a new rule) |
| C-4 | Handover input/output contracts | PARTIAL | review commissions (`docs/publicdigit/reviews/`); the Session Completion Report (`docs/knowledgeos/governance/SESSION-COMPLETION-HANDOFF-PROTOCOL.md`); D-593's four questions for every task | **no stated contract for the Principal → Architect commission or the Architect → Engineer design handover**; that shows in this week's rework (FL-4) |
| C-5 | Requirements and architecture acceptance criteria | EXISTS | EP-03 readiness review; `engineering/knowledge/methodology/DDD_Tactical_Governance_Principles.md`; PD-Reviewer's mandate `docs/publicdigit/roles/pd-reviewer.md` | none |
| C-6 | Build Authorisation and strict TDD | EXISTS | D-579 (Build Authorisation); the standing TDD rule and EP-01; risk tiers `pks/engineering-path/` | none |
| C-7 | Independent verification and acceptance | EXISTS | PD-Reviewer (D-585 review depth by tier); EP-02 completion review; "engineering never accepts its own work" | none |
| C-8 | Delivery flow and impediment management | GAP | only implicit in PDGE's mandate; `docs/publicdigit/DEVELOPMENT-STATUS.md` shows blocked rows but **no flow measure** | flow indicators (§3, §4) |
| C-9 | Risk-based assurance and escalation | EXISTS | `pks/engineering-path/` tiers R0–R3; D-585; the protocol's stop conditions (Rev 3 §3.6) | none |
| C-10 | Metrics and continuous improvement | GAP | `engineering/governance/ES-006-Engineering-Knowledge-Governance.md` governs knowledge promotion, not delivery metrics | the same indicators as C-8 |
| C-11 | Exception handling and change control | EXISTS | the decision register (corrections by new rows, e.g. D-604); `engineering/governance/ES-002-Engineering-Execution.md` stewardship | none |
| C-12 | Standard templates | PARTIAL | review commissions; the Session Completion template; the story template (protocol Rev 3, draft); `engineering/architecture/reference/Engineering_Decision_Model.md` | **no shared template for the design commission or the slice plan**; the existing ones are scattered |

**Result:** 7 EXISTS, 3 PARTIAL, 2 GAP. The two gaps are the same thing: delivery flow and its metrics. The partial ones are two missing handover contracts (C-4), release and operation (C-2/C-6), and template findability (C-12).

## 3 · Delivery flow: first measurement (2026-12-14, from existing records)

| # | Indicator | Source and command | Value today | What it tells us |
|---|---|---|---|---|
| FL-1 | Product-code commits today | `git log --since=2026-12-14T00:00 -- app tests` | **0 of 53 commits** (all 53 touched only `docs` or `.claude`) | the whole day went to governance and process |
| FL-2 | Days since the last product-code commit | `git log -1 -- app` | **4 days** (`0d0cf39f6`, 2026-12-10, C-0 boundary guard) | delivery has stalled since 2026-12-10 |
| FL-3 | Blocked rows on the ordered path | ⛔ rows of the path table in DEVELOPMENT-STATUS | **7 of 20** (1.1, 1.4, 1.5, 1.5b, 1.7, 2.1, 3.1) | Membership is blocked on design reviews and Principal rulings; Newsletter on CI (PBDIGIT-452) |
| FL-4 | Rework rate of formal reviews since 2026-12-12 | the verdicts of the report files dated 2026-12-12 … 2026-12-14 in `docs/publicdigit/reviews/`, plus RV-20261214-03 (received, not filed) | **6 of 7 REVISE AND RESUBMIT** (one ACCEPT WITH FINDINGS) | the designs reach review incomplete, so the handover contract is weak (C-4) |
| FL-5 | CI reliability | PBDIGIT-452 (CI pinned to PHP 8.3; the locked packages need ≥ 8.4.1) | **broken**; nothing can be merged | infrastructure blocks the Newsletter steps 2.1 → 2.2 |
| FL-6 | Questions waiting on the Principal | DEVELOPMENT-STATUS and today's session log | **about 25** (MEM-07 P-1 … P-5; calendar Q-CAL-1 … 4; person record Q-P0 … Q-P5; hosting H-1 … H-6; Q-455; Q-456; the baseline order) | the decision queue is the bottleneck, not engineering capacity |

**Reading in plain words:** the team is not short of process. It is waiting on decisions and broken CI, and its designs return for rework. A new standard would add to the decision queue (FL-6) instead of shortening it.

## 4 · What PDGE does now (within its existing mandate; no new standard)
1. **The flow indicators become a standing part of PDGE's reporting.** PDGE measures FL-1 … FL-6 at each status update and reports them in business language. It adds a "Delivery flow" block to DEVELOPMENT-STATUS, a file PDGE already maintains, generated from the same commands. When PBDIGIT-455 exists, the derivable ones can move into it (D-600: it records facts, it decides nothing).
2. **The Principal's decision queue, ordered by what unblocks the most delivery.** Not a new process; it is the PDGE mandate's "what dependency comes first". The first ordering is in §5.
3. **Nothing else is started.** PDGE does not commission the Architect, the Engineer or the Reviewer to design a new operating model unless the Principal chooses option B (§5).

## 5 · Decisions for the Principal

**Question 1: what to do with the proposal.**

| Option | What it means | Cost | PDGE's view |
|---|---|---|---|
| **A (recommended)** | No new standard. PDGE adds the delivery-flow view (§4). The two missing handover contracts (C-4) are written **into the existing review-commission and plan templates** when next used. Release and operation are handled with PBDIGIT-452 and the merge work. | small; no role is diverted | fixes the real gaps; respects the freeze and "rules live once" |
| B | A Principal exception to the methodology freeze. PD-Architect designs a Standard Operating Model v1.0, then the full review chain | a full cycle of all four roles; the decision queue grows | only if the Principal judges the freeze the wrong constraint now |
| C | Defer until Membership's first slice is built | none now | acceptable; the flow measures still apply |

**Question 2: the decision queue, ordered by what it unblocks** (a recommendation, not an assignment):
1. **The hosting questions H-1 … H-6** (PHP version). They unblock CI, and with it every merge (FL-5, path 2.1 → 2.2).
2. **The person-record and membership referrals** (Q-P0 … Q-P5 with MEM-07 P-1 … P-5; RV-20261214-06 is still running). They unblock the designer's revisions on the Membership path (1.1, 1.7).
3. **The calendar questions Q-CAL-1 … 4.** They unblock 1.4, 1.5 and 1.5b.
4. **The baseline delivery order,** including where the person-record step goes.
5. **The automation questions** (Q-455, Q-456). They support records, not delivery, so they come last.

**Traceability:** D-423, D-577 … D-581, D-585, D-593, D-600; the principal reviewer's proposal, pasted 2026-12-14; protocol Rev 3 (`573d35810`).

## Appendix A · The acceptance checks (written before this document)
Usage: `python3 check_opmodel.py <this file>`, from the repository root.

```python
"""Acceptance checks for the operating-model gap analysis (written BEFORE the document)."""
import re, sys, os
p = sys.argv[1]; fails = []
def need(c, m):
    if not c: fails.append(m)
try: s = open(p).read()
except FileNotFoundError: print("FAIL: document does not exist"); sys.exit(1)
body = s.split("## Appendix A")[0]
for h in ["## 0 · Plan", "## 1 · Disagreement first", "## 2 · Canonical discovery", "## 3 · Delivery flow", "## 4 · What PDGE does now", "## 5 · Decisions for the Principal"]:
    need(h in body, f"missing section {h}")
need(body.find("## 1 · Disagreement") < body.find("## 4 · What PDGE does now"), "disagreement must precede action")
# all 12 proposed contents mapped, each with a status
rows = re.findall(r"^\| (C-\d+) \|([^\n]*)", body, re.M)
need(len(rows) == 12, f"expected 12 content rows, found {len(rows)}")
for c, row in rows:
    need(re.search(r"\b(EXISTS|PARTIAL|GAP)\b", row), f"{c} has no status")
# every cited repository path exists (no invented artefacts)
paths = set(re.findall(r"`((?:docs|engineering|pks|\.claude|developer_guide)/[^`\s]+?)`", body))
need(len(paths) >= 10, f"expected >= 10 cited paths, found {len(paths)}")
for q in sorted(paths):
    need(os.path.exists(q.rstrip("/").split("#")[0].split(":")[0]), f"cited path does not exist: {q}")
# flow indicators: each measured row names its command and value
fl = re.findall(r"^\| (FL-\d+) \|([^\n]*)", body, re.M)
need(len(fl) >= 5, f"expected >= 5 flow indicators, found {len(fl)}")
for f, row in fl:
    cells = [x.strip() for x in row.split("|")]
    need(len(cells) >= 3 and all(cells[:3]), f"{f} needs indicator, source and value")
# no new role, no new standard adopted, freeze stated
need("methodology freeze" in body.lower() and "creates no new standard" in body, "freeze and no-new-standard statement")
need("D-423" in body and "D-600" in body, "business priority and D-600 cited")
need("NOT IN FORCE" in body or "not in force" in body, "status disclaimer")
print("\n".join("FAIL: "+f for f in fails) if fails else "PASS: all operating-model checks"); sys.exit(1 if fails else 0)
```
