# EKS Principal decision briefing: EKS-99 Q1 and the consolidation's P-1 … P-8

| | |
|---|---|
| **Status** | **DECISION BRIEFING, returned to the Principal.** It decides, authorises and creates nothing. No register, gap id, backlog item or commission is created. Revision 3.1 and the audit are unchanged. |
| **Commission** | "Principal DDD Architect Commission — EKS Decision Reconciliation and Authorisation Preparation" (2026-12-01) |
| **Placement** | `doc-placement.php --scope=cross-product --maturity=research` → **PENDING** (exit 2). Follows the existing `docs/eks/evaluation/` practice |
| **Sources checked against the repository (2026-12-01)** | <ul><li>Revision 3.1 (`fe6188003`)</li><li>The consolidation (`6c051cb8b`, GR-26 in `3d5b1c635`)</li><li>The audit RC-A … RC-I</li><li>EKS-109 P-109-1</li><li>The EKS-100 record and its task-selection proposal revision 2</li><li>The EKS-108 story</li><li>The backlog index</li><li>`.claude/CONTEXT.md`</li></ul> |

## 0. Before applying: where the author disagrees with the review
- **Corrections 2–7 are already met.** The review treats them as corrections to the consolidation. In fact they were made (by the author, earlier on 2026-12-01) against a different draft list (G-01 … G-19). The consolidation (`6c051cb8b`) already:
  - keeps RC-B (GR-06) and RC-E (GR-07) separate;
  - describes EKS-116 correctly (GR-13);
  - names RC-I (GR-10);
  - records EKS-99 as "pending decision" (GR-01);
  - separates the EKS, PKS, product and platform layers;
  - includes OWNERS (GR-04), K-1 (GR-05), task-text insensitivity (GR-03), EKS-111 (GR-14) and EKS-100 (GR-10).

  Verified against the file. No rework is needed.
- **Correction 1, "no second register system".** The consolidation created no separate register file. Its GR numbers are an **index inside one report**, and the source ids (RC, RD, EKS, K-1 …) stay authoritative.
  - The audit's RC table could not serve as the living register: it sits in a recorded review, which is historical and not edited.
  - Whether a living register should exist is open as P-7.
  - This briefing uses the source ids only, as commissioned.
- Otherwise the author agrees: stop investigating and prepare the decisions.

## 1. Current verified state
| Item | State [V unless marked] |
|---|---|
| EKS-99 Q1 | revision 3.1 (`fe6188003`): **a proposal pending the Principal's decision**, not an open investigation. Nothing ratified or implemented; no pilot |
| Consolidation | report `6c051cb8b` + GR-26 (`3d5b1c635`). Not independently reviewed |
| Audit RC-A … RC-I | **RC-A** → EKS-113 (accepted). **RC-C** → EKS-115 (accepted). **RC-H** → EKS-117 (accepted). **RC-B** blocked on the EKS-101 decision (in progress). **RC-D** → EKS-99. **RC-E, RC-F, RC-G, RC-I** open, with no story |
| EKS-100 | **OPEN, authorised; cohort 0 of 10.** A task-selection and E-13 measurement proposal, **revision 2 (2026-11-30)**, awaits a decision. PBDIGIT-209 is provisionally preferred; nothing is selected or amended |
| EKS-108 | **IN PROGRESS.** Task C-1 (GB-5 / MEM-12) was chosen and MEM-12 **planning** authorised (2026-11-29); the EAC is written. **Next: a fresh PublicDigit session plans MEM-12 with the EAC.** **Correction:** the backlog index row ("waiting for the Principal's task choice") and consolidation GR-24 ("stalled at task choice") are out of date. The next act belongs to the PublicDigit lane, not to a Principal choice |
| GR-23 (SessionStart injection) | about 985 KB injected, 2 KB preview; **still no backlog item** |
| EKS-109 | Round 1 accepted as a baseline (P-109-1); **Round 2 not authorised** |

## 2. EKS-99 Q1 decision table (rows copied verbatim from revision 3.1 §22, lines 409–416)
Revision 3.1 §22 preamble: "Each row is decided on its own. No row ratifies another, and **none authorises implementation, software, a contract change, an OWNERS change, package promotion or migration.**"

| # | Decision | Options | What "yes" establishes, and what it does not authorise | Recommendation [R] |
|---|---|---|---|---|
| D-Q1-1 | Revision 3's **five principles P-A … P-E only** (E-9) | ratify / amend / defer | **Establishes:** P-A … P-E become accepted constraints on every later EKS-99 decision and on the pilot plan. **Does not:** ratify any PD; authorise any ID. **Deferred:** all PDs except PD-4 (which is D-Q1-2):<ul><li>PD-1, PD-3 and PD-6, because they depend on §6 amendments or pull-forwards (ID-12);</li><li>PD-5, PD-7, PD-10, PD-11 and PD-12, as revision 3's one group;</li><li>PD-8, interlocked with PD-10;</li><li>PD-2: the pilot applies its lifecycle roles and `reviewed` guards informally, but not its §4 gate mapping, which is what would define `approved` for packages and which Path A never reaches (§12). Revision 3 lists PD-2 as separately ratifiable (l.426); deferring it is this document's recommendation, not an interlock;</li><li>PD-9, Membership, whose prerequisites include all of the above.</li></ul> | Ratify the principles; defer the PDs as listed |
| D-Q1-2 | PD-4 placement | L-PORTAL / L-PKS | **Establishes:** the home for a future pilot package and the acts it requires (§16). **Does not:** amend the README, or move or create anything | L-PORTAL |
| D-Q1-3 | The CAP-03 operating model (§7–§11) | adopt / revise | **Establishes:** the model that governs a future pilot plan. **Does not:** build, run or staff anything | Adopt |
| D-Q1-4 | Selection review | **pilot-only** (a pilot-plan condition; `lifecycle.md` unchanged) / reject | **Establishes:** a review condition for the pilot package only. **Does not:** change the lifecycle. Any wider adoption is a later decision, outside this commission | Pilot-only |
| D-Q1-5 | Triggers (b), (d), (e), Organisation pilot only | adopt / subset | **Establishes:** human duties for the pilot. **Does not:** automate anything or extend to other contexts | Adopt |
| D-Q1-6 | Contract path and act record | **A** (revision 3's V-2, for the pilot only): strict S2 v1; the end state is "reviewed + display-only act". The act is defined in §12 (selection-review outcome + permission to supply as a reviewed, non-approved index) and shown by the §12 `status` convention. **The Principal designates the record for the act** (recommended: the ARB rulings log). **B** (revision 3's V-4): ID-12 + the PD group + ID-1 … ID-3; end state `approved` | **A establishes:** the pilot end state, the act's definition, the convention, the designated record, and this proposal's own restriction that the pilot package is never `approved`. **Does not:** create integrity or authenticity checks, any approval state, any package authority, or a lifecycle or contract change. **B** would be its own acceptance and implementation decisions | **A**, designating the ARB rulings log |
| D-Q1-7 | K-1 | decide (A or B) / carry under partial M-6 (§13A) | **Carry establishes:** the §13A handling for the pilot. **Does not:** settle the authority of any row | Carry for the pilot; deciding K-1 is the Principal's product act |
| D-Q1-8 | Organisation pilot: story and plan | authorise / defer | **Establishes:** permission to write the pilot story and plan for approval. **Does not:** authorise running the pilot, creating the package, or the product story | Authorise, after O-2 and O-3 |

**Open questions (verbatim, revision 3.1 §21):**

- **O-2:** who is the pilot's responsible person, named in the pilot plan? An OWNERS appointment (ID-9) is a **separate governance act**, not part of this decision.
- **O-3:** may an AI agent be the curator? May an agent prepare the selection review for a named person to confirm?

**Classification:**

| Item | Kind | Depends on | Consequence if yes |
|---|---|---|---|
| D-Q1-1 | decision (ratification of principles) | — | constraints for later EKS-99 decisions |
| D-Q1-2 | decision | — | the README amendment becomes a prerequisite under L-PORTAL |
| D-Q1-3 | decision | D-Q1-1 (consistent) | the model governs a pilot plan |
| D-Q1-4 | decision | D-Q1-3 | a pilot-plan review condition (Knowledge Manager concurrence) |
| D-Q1-5 | decision | O-2 (responsible person) | human duties for the pilot |
| D-Q1-6 | decision + **designation of the act record** | D-Q1-3 | the pilot end state and the convention |
| D-Q1-7 | decision (handling, not resolution) | — | §13A handling of K-1 |
| D-Q1-8 | **authorisation** (story and plan only) | D-Q1-2 … D-Q1-7, O-2, O-3 | permission to write the pilot plan; **not** to run it |
| O-2 | prerequisite (a named person) | — | unblocks D-Q1-5 and D-Q1-8 |
| O-3 | prerequisite (role permission) | — | determines who curates and reviews |

The PublicDigit product story for the pilot task is a **separate prerequisite** (revision 3.1 §15.1), outside EKS.

## 3. P-1 … P-8 decision table
| P | Source | Still needed? | Owner | Already authorised? | Scope if accepted | Still unauthorised after "yes" | Developer value [I] |
|---|---|---|---|---|---|---|---|
| **P-1** | GR-23; vision analysis §5.1 | **yes**; no backlog item [V] | **Platform** (CAP-01, BC-6). Repository files: `.claude/` | no | one backlog item + one design note (an index and pointers instead of whole files) | the implementation; any content deletion; CAP-01 redesign | **highest**: every session loses its intended grounding (985 KB → 2 KB). Cheap. The existing mechanism is broken, not sufficient |
| **P-2** | GR-01 | yes | Principal | — | = §2 | as §2 | indirect: it enables the pilot |
| **P-3** | GR-10, GR-11, GR-24 | **partly** (see §1) | Principal (EKS-100, channel 2); PublicDigit lane (EKS-108's next act) | EKS-100 **yes** (open); EKS-108 MEM-12 planning **yes** | (a) decide the **EKS-100 task-selection proposal rev 2**; (b) decide **channel 2**. EKS-108 needs **no Principal choice**: it waits for the PublicDigit lane to plan MEM-12 | any instrumentation; E-13 amendment beyond what is decided | **high**: the only outcome evidence. Cost: one row per task |
| **P-4** | RC-F (GR-08) | yes | Principal (EKS) | no | one disposition per mechanism: principles registry, `commit_rule`, learning loop, Cohesion C, structural lint | any code removal; that needs its own slice | medium: cuts carrying cost |
| **P-5** | RC-E (GR-07), then EKS-106 (GR-16) | yes | Principal (EKS, plus platform hooks) | no | (a) a TD-2 design + RED test list for worktree-aware adapters; (b) the EKS-106 repair, test-first | anything beyond the named hooks and tests | **high**: product work runs in worktrees; the DB guard protects the development database |
| **P-6** | GR-18 (EKS-109 O-2, Q-R2-1) | yes, not urgent | Principal / ARB | no | a one-page mapping proposal (SD-1) | any capability-map change; EKS-109 Round 2 | low–medium: clarity |
| **P-7** | GR index | yes (a small decision) | Principal | — | keep the GR index inside the report, **or** a living register (placement PENDING → a ruling is needed) | — | low |
| **P-8** | GR-25 | yes | Principal | — | a proportionate review rule for documents | — | medium: cuts governance cost |

**Withdrawn from consideration as P items:** GR-26 (architecture style). It is product-owned, an accepted PublicDigit baseline exists, and it is routed to the PublicDigit lane only on evidence of friction.

## 4. Dependencies
- **Independent** (can be decided in any order): D-Q1-1, D-Q1-2, D-Q1-7, P-1, P-3(b) channel 2, P-4, P-6, P-7, P-8.
- **Chained:**
  - D-Q1-3 → D-Q1-4 and D-Q1-6;
  - O-2 → D-Q1-5;
  - (D-Q1-2 … D-Q1-7 + O-2 + O-3) → D-Q1-8;
  - P-3(b) channel 2 → P-3(a) (what EKS-100 counts);
  - P-5(a) → P-5(b) (EKS-106 hooks must fire in worktrees to matter there).
- **Needs a separate owner or authority:** P-1 (platform); the EKS-108 next act (PublicDigit lane); the pilot task (a PublicDigit product story); D-Q1-4 (Knowledge Manager concurrence); P-6 (ARB).
- **Needs a separate implementation commission even after "yes":** P-1, P-4 (any removal), P-5, D-Q1-8's pilot execution.

## 5. Ownership boundaries
| Owner | Items |
|---|---|
| **EKS** | curation method and checks (D-Q1-3), P-4, P-5, EKS-100 measurement, channel 2 |
| **PKS / product** | package content and its authority, K-1 (D-Q1-7), OWNERS appointments (O-2, ID-9), the pilot's product story, EKS-108's MEM-12, GR-26 |
| **Platform (KnowledgeOS, BC-6)** | P-1 / GR-23; the registry (EKS-109 RD-n); P-6 jointly with the ARB |
| **Principal (governance)** | P-7, P-8, every decision above |

## 6. Recommended decision order
1. **EKS-99 Q1:** D-Q1-1 … D-Q1-7, then O-2 and O-3, then D-Q1-8.
2. **P-1**, the SessionStart injection (platform go).
3. **P-3:** channel 2, then the EKS-100 task-selection proposal. EKS-108 continues in the PublicDigit lane.
4. **P-5(a)** worktree reach, then **P-5(b)** EKS-106.
5. **P-4**, one mechanism at a time.
6. **P-8** and **P-7** (small governance acts).
7. **P-6**, then the pilot, the local gate (TD-3) and EKS-101 / LCOM4, on evidence.

## 7. Decisions requiring the Principal (separated list)
1. D-Q1-1
2. D-Q1-2
3. D-Q1-3
4. D-Q1-4
5. D-Q1-5
6. D-Q1-6, including the designation of the act record
7. D-Q1-7
8. D-Q1-8
9. O-2
10. O-3
11. P-1, a go for the platform-owned backlog item and design note
12. P-3(b), channel 2
13. P-3(a), the EKS-100 task-selection proposal revision 2
14. P-4, one disposition per mechanism
15. P-5(a) and P-5(b)
16. P-6
17. P-7
18. P-8

## 8. Exclusions; what remains unauthorised
**Not done or created by this briefing:** implementation, discovery, design, audit, backlog item, commission, gap id, register, instrumentation, new capability or agent.

**Not changed:**
- revision 3.1;
- the audit;
- DEC-1, R-101, R-102 and S2;
- the lifecycle;
- BC-1 … BC-7 and the capability map.

**Recorded, not fixed:** the stale EKS-108 row in the backlog index (`docs/knowledgeos/backlog/00_index.md`) and consolidation GR-24 (§1). Correcting them needs the Principal's go, or happens at the next authorised EKS-108 record update.
