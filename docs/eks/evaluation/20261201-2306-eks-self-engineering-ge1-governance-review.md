# EKS self-engineering: GE-1 governance review (EKS-SELF-ENG-001)

| Field | Value |
|---|---|
| **Kind** | Read-only governance review. **It decides nothing.** No code, configuration, rule, skill, lane record or other session's file was changed |
| **Commission** | The Principal's GE-1 prompt (2026-12-01), relayed into a fresh session in the main checkout. During the run the Principal added: *"you can write report at proper place"*. That is a commission for this one document (grant scope: "documents only when the Principal commissions them") |
| **Author** | Session declaring process label `GE-1`, role `governance`, lane `S-GE-1`. **The label is self-declared and not attestable** (see A-1) |
| **Bootstrap** | `php .claude/scripts/session-bootstrap.php --process-label=GE-1 --work-item=EKS-SELF-ENG-001 --scope="read-only review"` gave **RESOLVED**, operable, attribution MATCH, state ACTIVE, `authorized_to_act: true` |
| **Baseline** | HEAD `17f8aa135` (2026-12-01); bootstrap and workflow-state last changed `dfb9b841f` (2026-08-22) |
| **Placement** | **PENDING.** `php scripts/doc-placement.php --scope=cross-product --maturity=research --domain=eks` gave exit 2 (rule `cross-product-research`, ref ADR:OQ-2). Placed beside `20261130-eks-operational-effectiveness-review.md`; **escalated to the Principal** |
| **Labels** | **[V]** verified by this session · **[D]** documented assertion (not re-checked) · **[I]** interpretation · **[H]** hypothesis · **[U]** unknown |
| **Not opened** | the decision records and `GOVERNANCE-ENGINEER-STATE.md` in the manual-theory folder (outside the commission); role outputs in `review-*` folders. Everything that depends on them is marked [U] |

## 1. Executive conclusion

- **EKS self-engineering already works, informally and legitimately.** Investigation, recommendation, preparation, implementation and acceptance are distinct and visible in the records (EKS-119, EKS-120, the 2026-11-30 effectiveness review). The weak points are independence and ambiguous approval words, not the absence of roles. [V]/[I]
- **The lane mechanism works, but it protects less than it appears to.** Identity is self-declared. The scope check is **opt-in**: a session that omits `--scope` is fully authorised. The authority records are not in git. In practice, protection rests on the Principal's cited acts and on session honesty. [V]
- **The premise "the five roles have been dormant since 2026-09-27" conflates two mechanisms.** The five mandates were approved on 2026-10-29 and operated in October **without** lanes: through skills, decision records and commits. No mandate role has ever had a lane before today. Lane silence is not role silence. [V]
- **The five mandates are KnowledgeOS theory-lane roles, not an EKS self-engineering model.** GE-1 runs today without its own mandate. Its start procedure needs files this commission bars, and its duties (rulebook, planted-gap tests) do not apply. Reactivating all five as they stand would transplant research-lane roles onto a different job. [V]/[I]

## 2. Verified findings

| # | Finding | Evidence |
|---|---|---|
| V-1 | The scope is compared by exact string equality: `implementation` and `read-only review ` (with a trailing space) are both refused (`authorized_to_act: false`) | runs today; `workflow-state.php:385` |
| V-2 | **Without `--scope`: `authorized_to_act: true`**, rationale "scope not evaluated (no --scope)". The check runs only if the session being checked asks for it | `session-bootstrap.php:393` (`$scopeOk = !$scopeEvaluable \|\| …`); run today |
| V-3 | The process label is self-declared. The bootstrap says so itself ("Identity is self-declared until attested", INV-ATTR-2) | `session-bootstrap.php:341-347`; EKS-121 §Correction |
| V-4 | The writer fields are declarations. `grant` checks `--writer-role=governance` as an argument. In the live record, START carries `"recordedBy": "human"`, but EKS-121 says the EKS session recorded it. The engine header says "nothing is physically prevented" | `workflow-state.php:10-11, 316-318`; `.claude/runtime/workflow/EKS-SELF-ENG-001.json` seq 3 |
| V-5 | Lane records are git-ignored (local only). Only the act text is in git (`088c88484`) | `.gitignore:33` (`git check-ignore`) |
| V-6 | No hook calls the bootstrap or workflow-state. No deny rule covers `.claude/runtime/` or the manual-theory folder: the 23 deny rules cover only destructive commands, secrets and `P3B-HOLDOUT-*` | `.claude/settings.json`; grep of `.claude/scripts/*.sh` |
| V-7 | The bootstrap contains no write call | `session-bootstrap.php:38`; grep |
| V-8 | Lane records: 21 in 2026-08, 1 on 2026-09-27, 1 on 2026-12-01. The August records use the **six-role** model (e.g. KOS-AIP04-DISCOVERY-001, KOS-OPERATING-MODEL-001); 09-27 is a "Track-1 Implementation Engineer". None is a lane for a 2026-10-29 mandate | file dates; grep of the records |
| V-9 | Commit subjects naming each role. Oct / Nov / Dec 1: Governance Engineer 22 / 5 / 0; Verification Auditor 7 / 0 / 0; Lead DDD Architect 11 / 0 / 0; Implementation Engineer 5 / 0 / 0; Professor 12 / 12 / 0. Some November "Governance Engineer" subjects are the **product** role of PBDIGIT-360 (D-311). Counts are mentions, not sessions | `git log --grep` |
| V-10 | All five mandates and the four role skills are bound to the KnowledgeOS theory lane. The GE skill's step 1 opens a decision record inside the barred folder. There is no Professor skill | `.claude/skills/role-*/SKILL.md`; `MANDATE-*.md` headers; strategy §0 |
| V-11 | "Governance Engineer" has three meanings: the research-lane role (mandate), the six-role model role (2026-08-19), and the PublicDigit product appointment (D-311/PBDIGIT-360) | the sources named |
| V-12 | Informal chain, EKS-119: preparation-only authorisation, then design, approved plan, test-first implementation, fresh-agent review (ACCEPT WITH CHANGES, 4 major), corrections, focused re-check, Principal acceptance. **EKS-120** was implemented on "work for eks-120" and accepted **with no independent review** | EKS-119 and EKS-120 status lines; the two reviews in `docs/eks/evaluation/` |

## 3. Governance and operability (question A)

- **A practical, legitimate path exists** [V]: the Principal's one-line act, an EKS session recording four entries, and the target session's bootstrap. GE-1 resolved on the first try.
- **Proportionality** [I]: the cost is small for a lane that lives across sessions, and heavy for a one-off read-only review. That is the same work a fresh reviewer agent does today with no registration (V-12).
- **Identity, capability and authority:** separate in concept, with explicit caveats ("resolution is not activation"; protocol v1.1 F1, capability ≠ authorisation). In output they blur [V]: with no scope (V-2), `authorized_to_act: true` reports authority that was never checked.
- **Identity borrowing:**
  - not prevented [V-3]. Any session can declare GE-1, and this session is an instance of that.
  - detectable only afterwards, through commits and act citations [I].
- **Unauthorised work:** prevented by instruction and the Principal's review, not by mechanism [V-6].
- **Scope escalation:** a *requested* wider scope is refused [V-1]. A session that does not ask is not checked at all [V-2].
- **Bottlenecks** [I]:
  - **the Principal** is the only decider and the only channel between sessions (GE mandate §2);
  - **one EKS session** authors the changes, registers the lane, and authored EKS-121, which this lane now reviews;
  - **local-only records** [V-5]: worktrees, other machines and later auditors cannot see the authority state.

## 4. Self-engineering capability (question B)

- **Legitimate and demonstrated** [V-12]. Sessions investigated EKS (effectiveness review: 9 root causes, RC-A…RC-I). They challenged it ("no architecture deficiency"; "Governance Engineer = new scope", BG-1). They prepared items ("prepared, not authorised") and implemented them only after a Principal act. Acceptance is the Principal's alone.
- **The line between stages is clear in the records:** status lines with superseded history. **It blurs at the words** [D/I]. "work for eks-120" was *interpreted* as implementation authority (session log, EKS-120). The GE mandate's §6 decision-discipline table (which words approve what) exists for exactly this case but is used only in the research lane.
- **Governance does not needlessly inhibit self-engineering** [I]. The lane added friction only when the reviewer was a lane role (the subagent launch was blocked; this fresh session was needed). The informal fresh-agent route had none.
- **Mechanisms to reuse:**
  - the fresh-agent review recorded verbatim with a sha256;
  - the status lines with superseded history;
  - GE mandate §6 (decision discipline);
  - the Session Completion protocol;
  - the risk-tier classifier, to decide when an independent review is required;
  - the bootstrap, *with* `--scope`.

## 5. The five-role model (question C)

| Role | Meaningful for EKS self-engineering? | Evidence of activity |
|---|---|---|
| Governance Engineer | partly: its method (decision packages, §6, checking other roles) transfers; its duties (rulebook, planted-gap tests) do not [V-10] | Oct active; Nov mixed with the product meaning [V-9, V-11] |
| Verification Auditor | **closest fit**: its mandate is an audit of the EKS code against the KnowledgeOS design. Part B needs a reviewed baseline and separate authorisation [D] | 7 subjects in Oct, none since [V-9] |
| Lead DDD Architect | DDD review of the KnowledgeOS theory; not EKS maintenance [D] | 11 in Oct, none since |
| Implementation Engineer | inactive until a stage-1 decision; the skill stops itself [D] | 5 in Oct, none since |
| Professor | research, not engineering | **active** (12 in Nov; today's session log) |

- **Distinct contributions, overlap, friction:** **[U]**. The outputs lie in folders outside this commission. This would be settled by reading each role's October reports against the Principal's acceptance decisions.
- **Measurable value of reactivating all five:** **[U]**. Evidence that would settle it: on matched EKS tasks, lane vs informal, compare
  - findings the Principal accepted that the other route missed;
  - review rounds to acceptance;
  - defects found after acceptance;
  - the Principal's relay effort.

  Use an O-1-style observation record, defined *before* the next lane is registered.

## 6. Formal vs informal, with evidence limits (question D)

- **Formal, lanes** (August, six-role) [V-8]: 23 records, some completed (KOS-AI-ORCH-001-INC1: COMPLETE). They produced governance artefacts. Their outcome value is **[U]**.
- **Formal, research-lane mandates** (October) [V-9]: role-attributed commits exist. Quality and impact are **[U]** (outputs not opened).
- **Informal** (November and December): **demonstrated** results [V-12].
  - EKS-119: output cut from 1,007,948 B to about 5.5 KB, test-first, two independent reviews, accepted.
  - EKS-120: accepted.
  - A 9-root-cause effectiveness review.
- **Limits:**
  - no common metric, and no matched tasks;
  - the informal record is also the more recent and better documented one;
  - **no comparison is drawn.**

## 7. Demonstrated deficiencies

1. **The scope check is opt-in** (V-2): omitting `--scope` reports full authority.
2. **GE-1 cannot follow its own role definition** (V-10): its skill needs a barred folder, and its mandate covers different work. This repeats BG-1 of 2026-11-30, still unresolved.
3. **The authority state is outside git and declarative** (V-4, V-5): `recordedBy: human` written by a session; no shared audit trail.
4. **Reading restrictions are instructions only** (V-6): this commission's folder bar was kept by choice, not by a guard.
5. **Overloaded role name** (V-11).
6. **An independent review was skipped for an EKS code change** (EKS-120) [V], after authority taken from an interpreted phrase [D].

## 8. Prioritised recommendations (not implemented)

1. **Decide what "EKS self-engineering" is** before registering more lanes: a KnowledgeOS research-lane activity (then the mandates apply as written) or its own activity (then it needs a short EKS-scoped commission text outside the barred folder, starting with GE and the Verification Auditor). *This is Q1 below.*
2. **Close the opt-in gap:** treat a missing `--scope` as not authorised, at least in lane commissions. A separate backlog item, test-first, own approval.
3. **Next lane: the Verification Auditor, conditionally.** Only with a commission that names the part (A or B) and cites the decision-record entry authorising it. Whether part B is authorised is **[U]** to this session.
4. **Independence rule for EKS changes:** the session that authors an EKS change or act does not register or review the lane that judges it. Require a fresh independent review by risk tier, which EKS-120 lacked.
5. **Make lane acts auditable:** at least a committed snapshot of each registration and grant (the fold). Tracking `.claude/runtime/` is a separate decision (EKS-121 exclusion).
6. **Apply GE mandate §6 approval-word discipline** to EKS acts.
7. **Define the value metrics (§5)** before reactivating the other three roles. Rename one meaning of "Governance Engineer".

## 9. What should stay unchanged

- The Principal as the only decision-maker; acts cited verbatim.
- The fail-closed bootstrap on label and scope mismatch, read-only, with its caveat "resolution is not activation".
- Role skills that only the user can invoke.
- Status lines with superseded history; reviews saved verbatim with a sha256.
- The fresh-agent independent review.
- EKS-121's **one-lane-first** approach.

## 10. Questions for a Principal decision

- **Q1.** Is EKS self-engineering part of the KnowledgeOS research lane (mandates apply as written), or its own activity needing EKS-scoped commissions?
- **Q2.** Should a missing `--scope` count as *not authorised*? (Opens a code item; nothing is changed here.)
- **Q3.** Is the Verification Auditor next and, if so, which part, under which recorded entry? Or no further lane until Q1 is answered?
- **Q4.** Should lane registrations and grants be preserved in git?
- **Q5.** Close the GE-1 lane? GE-1 does not mark itself complete.

---

**Session completion (advisory, protocol v1.1):**

```yaml
session_completion:
  status: report delivered; lane S-GE-1 ACTIVE (unchanged)
  completed_work: GE-1 review of EKS-SELF-ENG-001, this file only
  evidence: §2 (commands and paths); baseline 17f8aa135
  open_items: Q1–Q5; placement PENDING (ADR:OQ-2)
next_actor:
  recommended_role: governance (the Principal's act, recorded by an EKS session)
  reason: lane closure and acceptance are Governance acts; GE-1 neither accepts its own work nor closes its own lane
  blocking_condition: the Principal's decision on Q5 (and Q1–Q3)
authorization:
  current_session_can_continue: true (capability only)
  authorized_to_act: within "read-only review" only
  requires_human_decision: true
```

**Not done, on purpose:** no commit; no session-log entry; no O-1 row, although the SessionStart index asks every session for one (the commission was read-only); no lane-record change.

## Traceability

- **Sources:**
  - `docs/knowledgeos/backlog/EKS-121-reactivate-governed-role-lanes.md`; `.claude/sessions/2026-12-01.md`;
  - `docs/eks/architecture/brainstorming/20261127-1425-eks-operating-architecture-and-role-model-investigation.md`;
  - `.claude/skills/role-*/SKILL.md`; `.claude/scripts/session-bootstrap.php`; `.claude/scripts/workflow-state.php`;
  - `docs/knowledgeos/governance/SESSION-COMPLETION-HANDOFF-PROTOCOL.md`;
  - EKS-119 and EKS-120 with `docs/eks/evaluation/20261201-eks-119-*`; `docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md` (§0 baseline, §5G);
  - `03-methodology/MANDATE-*.md`; `IMPLEMENTATION-STRATEGY-PROPOSED.md` §0;
  - `.claude/runtime/workflow/*.json` (read only); `.claude/settings.json`; `.gitignore`; git history.
