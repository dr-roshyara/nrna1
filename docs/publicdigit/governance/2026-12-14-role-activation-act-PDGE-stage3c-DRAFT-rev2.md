# Governance amendment proposal (DRAFT, Revision 2): backlog, roadmap and development-status ownership; PDGE Stage 3c

| | |
|---|---|
| **Status** | **DRAFT, PROPOSED. Not issued, not in force.** Stage 3b governs until the Principal issues this after independent review. |
| **Supersedes** | Revision 1, `2026-12-14-role-activation-act-PDGE-stage3c-DRAFT.md` (commit `78bd054a5`). Revision 1 is kept unchanged because review RV-20261214-04 was commissioned on it. Whether that review continues on Revision 1 or is re-pointed to this revision is **the Principal's choice** (§10). |
| **Drafted by** | PDGE, 2026-12-14, on the Principal's instruction to follow the Principal's reviewer's text *"PublicDigit governance review: fixing backlog, development status and roadmap management"* where PDGE agrees, and to state disagreements first. |
| **Conflict, stated** | PDGE drafts an extension of its own authority. Nothing here takes effect by PDGE's act. |

---

## 0 · Plan (written before the work)
1. Analyse the reviewer's text and state the disagreements (§1).
2. **Prove the proposed status line against the real classifier before proposing it.** This is the test-first step for a governance artefact (§4.3, evidence E-1).
3. Write deliverables 1–8 of the reviewer's §9 in this one document (§2–§9).
4. Change nothing the proposal governs until the Principal approves: no story migrated, no PBDIGIT-455 edit, no roadmap rule changed.
5. Route it to the Principal for review and approval (§10).

**Engineering briefing:** skipped. This is not a product change.

## 1 · Analysis: agreement and disagreement

**Agreed** (adopted below): the five problems and the responsibility-transfer root cause; governance first, tooling second; PDGE as the continuing owner, with explicit limits; the fuller story standard; one source of truth per kind of information; the delivery path with prerequisites placed where they block; the parser hardened, not just the format; warnings never hard stops; PBDIGIT-455 extended rather than duplicated; a duty that belongs to the role, not to a session.

**Disagreements and refinements** (stated first; the rest is implemented as proposed):
- **D1 · "The roadmap is authoritative for the approved delivery sequence."** Disagree. The sequence is **decided** in the register (D-351, D-423, D-568, D-588). The roadmap **records** it and adds dependency detail, and may never be the only place a sequence exists. §3 makes the roadmap authoritative for *dependency detail between capabilities*, and subordinate to the register for *order*.
- **D2 · "The backlog is authoritative for work-item status."** Partly. The backlog is authoritative for a work item's **existence and progress** (proposed, in progress, blocked, done). Whether it is **authorised** is a register fact, and the backlog only cites it. A story can never become `AUTHORISED` by its own text.
- **D3 · "PDGE prepares a bounded plan for PBDIGIT-455."** Disagree. Under D-579 and D-581 the implementation slice plan is the implementation engineer's. PDGE writes the **story's revised acceptance criteria** (§7). The plan is Session A's, under a Build Authorisation.
- **D4 · "Dependency validation: detect new work items not represented in the roadmap."** Refined. There are 180+ open stories, many of them legitimately outside the roadmap (election defects, tooling). Warning on all of them would be noise that people learn to ignore. The check applies only to stories whose question 1 names a journey step (Membership, Newsletter or Forum), so it stays precise.
- **D5 · "`development-status-sync` must keep its block separate from the narrative."** It already does: it writes only between `AUTO-STATUS` markers, and its own docblock forbids judgement. This is kept as a **regression test** in PBDIGIT-455, not as new work.
- **D6 · "Do not start modifying documents immediately."** Noted, and already reconciled. The ordered-path table (`78bd054a5`) and the PBDIGIT-454/455 stories were written on the Principal's direct instructions, inside surfaces the Principal named. Nothing in §2–§9 is applied before approval.
- **D7 · Migrating PBDIGIT-450 … 455 "to this standard."** Refined, for safety: other authors' stories gain only the status line and a **"four questions" table whose cells quote the story's own words**, with `not stated in the story` where the author said nothing. No content is rewritten, and the author is told. Full restructuring is only for PDGE's own stories (454, 455).

## 2 · Deliverable 1: the governance amendment (what the Principal issues)
1. **Continuing duty of the PDGE role** (not of a session): keep current the implementation roadmap, backlog traceability, the development-status narrative and the ordered path; regenerate `TODO.md`; check consistency; report stale or contradictory information to the Principal.
2. **Limits (unchanged from Stage 3b §3):** PDGE creates no decision, sets no priority, changes no business rule or scope, approves no design, authorises no implementation, commissions no review, and edits no code, role documents, skills, agents, registry or scripts. It never pushes.
3. **Stories:** PDGE opens a story (a) on the Principal's instruction, or (b) **as `PROPOSED` for a factual defect observed during authorised work**, reported to the Principal in the same session. *Option (b) is the reviewer's proposal and needs the Principal's explicit yes; see Q-G2.* A story never authorises itself.
4. **Format:** every new story uses §4. Existing stories are migrated only as in §8.
5. **Triggers:** every recorded decision, review outcome, commit of a design, plan or slice, or new or closed story triggers the update set of §5 in the same session.
6. **Transferability:** if PDGE is replaced or paused, the duty passes with the role. Until a successor is activated, the Principal names who holds it. This prevents a repeat of what happened after D-577.
7. **The roadmap §4 maintenance rule** reads: *"PDGE keeps the register current; every session reports the changes it causes to PDGE. Session B keeps frontend rows unless the Principal says otherwise."*

## 3 · Deliverable 4 (first): sources of truth

| Record | Authoritative for | Not authoritative for | Written by |
|---|---|---|---|
| **Decision register** | what is decided: authority, scope, **order of delivery**, authorisations, acceptances | progress | PDGE records the Principal's decisions verbatim |
| **Backlog** (`PBDIGIT-*.md`) | a work item's existence, finding, owner, acceptance criteria and **progress** | whether it is authorised (it cites the register) | the opener; status line by PDGE (§8) |
| **Implementation roadmap** | **dependency detail** between capabilities; which work blocks which journey step | order of delivery (it cites the register); authorisation | PDGE |
| **`TODO.md`** | nothing: a **generated view** | everything | the script only |
| **DEVELOPMENT-STATUS** | the progress narrative and the ordered path, each claim **citing evidence** (commit, review, decision) | decisions; work status not evidenced elsewhere | PDGE (manual sections); the script (auto block only) |

**Rule of precedence:** register > backlog > roadmap > status > TODO. A lower record that contradicts a higher one is a defect. PDGE corrects the lower record and reports the contradiction.

## 4 · Deliverable 3: the canonical story template

### 4.1 The template
```markdown
# PBDIGIT-nnn: <the business problem in one plain sentence> (backlog)

**Status:** <STATUS> · <one-line detail>

| Field | Value |
|---|---|
| Owner | <bounded context> · <delivery role who plans it when authorised> |
| Business objective | <why the work exists, in business words> |
| Q1 · Minimum-capability step (D-423) | Membership / Newsletter / root-level Forum / end to end / **none: supporting work** |
| Q2 · Authorising decision | D-nnn, or **none yet: must not start** |
| Q3 · Dependency it satisfies or waits for | ordered-path row and/or PBDIGIT-nnn |
| Q4 · Evidence of completion | the test, review or acceptance that proves it |
| Dependencies | prerequisite stories and decisions |
| Acceptance criteria | numbered, verifiable conditions |
| Architecture constraints | the owning context; contracts consumed or published; boundaries that must hold |
| Implementation conditions | design acceptance needed? risk tier (classifier) · review depth (D-585) · Build Authorisation (D-579) |

- **Opened by:** <role>, <date>, on <instruction, or observed during authorised work>
- **Finding:** <what was observed; paths:lines; verified or inferred>
- **Not decided here:** <open questions, for whom>
- **Traceability:** <decisions, stories, commits>
```

### 4.2 Statuses (upper case; the first token of the status line)

| Status | Meaning | Set by |
|---|---|---|
| `PROPOSED` | recorded; not authorised; must not start | the opener |
| `AUTHORISED` | a recorded decision authorises it (cited); not started | PDGE, citing the decision |
| `IN PROGRESS` | being worked under that authorisation | PDGE, on the worker's report |
| `BLOCKED` | authorised, but waits for a named dependency | PDGE |
| `DONE` | completion evidence accepted (cited) | PDGE, citing the acceptance |
| `CLOSED` | ended without completion: superseded, withdrawn or duplicate (cited) | PDGE, citing the decision |

### 4.3 Evidence that the status line works today (test first)
**E-1 (PDGE, 2026-12-14):** six sample stories, one per status, in this exact format, were run through the real classifier `.claude/scripts/lib/publicdigit-backlog.php`. The results: `PROPOSED`, `AUTHORISED`, `IN PROGRESS` and `BLOCKED` gave `open`; `DONE` and `CLOSED` gave `done`. **The format works with today's tooling.** The legacy bulleted form `- **Status:** proposed …` gave `other`, which means invisible. **PBDIGIT-450 … 453 give `other` today** (verified). The command is in the session log of 2026-12-14.

## 5 · Deliverable 2: the responsibility matrix

| Activity | Principal | PDGE | PD-Architect | PD-Reviewer | PD-Implementation-Engineer |
|---|---|---|---|---|---|
| Set priorities and delivery order | **decides** | records, reports | advises on dependencies | — | — |
| Authorise work (Build Authorisation) | **decides** | records | — | — | requests |
| Open a story | instructs | writes (on instruction; or `PROPOSED` for an observed defect, if Q-G2 = yes) | reports findings to PDGE | — | reports findings to PDGE |
| Story status line | — | **maintains**, citing evidence | — | — | reports progress |
| Roadmap rows | approves changes of order or scope | **maintains** | validates dependencies on request | — | — |
| DEVELOPMENT-STATUS narrative and path | receives reports | **maintains** | — | — | — |
| `TODO.md` | — | **regenerates** | — | — | — |
| Consistency check (register ↔ backlog ↔ roadmap ↔ status) | receives the report | **performs** (manually now; with the scripts' warnings after PBDIGIT-455) | — | reviews when commissioned | — |
| Sync and validation scripts | authorises | writes the story's acceptance criteria | — | reviews by tier | **plans and implements, test first** |

**The update set** (triggered by §2.5): (1) the story's status line; (2) the roadmap row; (3) the ordered-path row and the narrative; (4) `TODO.md` regenerated; (5) a session-log line; all committed together by explicit paths.

## 6 · Deliverable 5: reconciling the ordered path
The path in DEVELOPMENT-STATUS (`78bd054a5`) already follows Membership → Newsletter R1 → root-level Forum (D-423, D-351 (3)). Each prerequisite sits where it blocks: S3-1e and PL-13 under Membership; PBDIGIT-454 between steps 1 and 2; PBDIGIT-452/453 before every merge. **Reconciliation still needed, on approval:**
1. Roadmap rows to add or annotate so that they match the path: PBDIGIT-452/453 (a new `QA-` row, or annotate the existing CI row; PDGE proposes the row and the Principal confirms); PBDIGIT-454 on ORG-06 or a new `ORG-` row; GOV-05 and PL-13 marked "on the Membership path (D-568)".
2. FOR-00 stays `NEEDS_TACTICAL_DESIGN` until the Principal's decision on adding the Forum to the master plan (path row 3.1).
3. Nothing changes order. Any change of order needs a register decision.

## 7 · Deliverable 6: PBDIGIT-455's revised acceptance criteria (proposed; applied only on approval)
1. **Parsing:** every story in the §4 format, **and** the legacy variants found in the repository (a bulleted `- **Status:**`; a lower-case status word; a status in a table cell), is classified. PBDIGIT-450 … 455 all appear in `TODO.md`.
2. **Diagnostics:** a story with no readable status or with missing mandatory fields produces a **visible diagnostic** naming the file. It is never silently dropped.
3. **Freshness:** a roadmap older than the newest `D-nnn` in the register, or than the newest journey-tagged story, produces a visible warning. A current roadmap produces none.
4. **Journey coverage (D4):** a story whose Q1 names a journey step but which no roadmap row cites produces a visible warning. Other stories produce none.
5. **Preservation (D5, regression):** `development-status-sync` changes nothing outside its markers, proved by a test.
6. **Never blocking:** every warning is visible and non-blocking, and no failure is swallowed (D-303 (1)).
7. **Test first:** each criterion has a failing test before the change. The plan is the implementation engineer's (D-581). The risk tier comes from the classifier, then review by tier (D-585) and a Build Authorisation (D-579).

## 8 · Deliverable 7: migrating existing stories (applied only on approval)
| Story | Author | Migration |
|---|---|---|
| PBDIGIT-450, 451, 452, 453 | Session A / others | **Status line only**, plus a four-questions table that **quotes the story's own words** or says `not stated in the story`. No other change. Author told; commit and session log list each file. |
| PBDIGIT-454, 455 | PDGE | full §4 template; meaning unchanged; 455 gains §7's criteria |
| Older stories | various | **not migrated** in bulk. The status line is normalised only when a recorded decision changes the story's status, or the Principal instructs it. PBDIGIT-455's legacy parsing keeps them visible meanwhile. |

Verification after migration: re-run the classifier; all six stories are `open` and appear in `TODO.md`; the `git diff` of each other-author story shows only the added lines.

## 9 · Deliverable 8: unresolved decisions and risks

**Decisions for the Principal:**
- **Q-G1:** is PDGE the **continuing** owner of the roadmap, backlog traceability, the status narrative and the path, as a duty of the role (§2.1, §2.6)? *Recommended: yes.*
- **Q-G2:** may PDGE open `PROPOSED` stories for defects it observes during authorised work, reporting them the same day, or only on instruction? *The reviewer recommends yes; PDGE has no stake to declare beyond authorship.*
- **Q-G3:** do all new stories use the §4 template? *Recommended: yes.*
- **Q-G4:** do material changes trigger the §5 update set? *Recommended: yes.*
- **Q-G5:** who verifies that the generated views agree with their sources? *Recommended: PDGE checks, the scripts give the evidence after PBDIGIT-455, and PD-Reviewer audits when commissioned.*
- **Q-G6:** the migration scope of §8 (status line plus quoted table for other authors' stories). *Recommended: yes.*
- **Q-G7:** the review route (§10).

**Risks:**
- **R-a:** PDGE maintains records that report on PDGE's own work. *Mitigation:* every claim cites evidence; PD-Reviewer audits on commission.
- **R-b:** a single maintainer is a single point of failure. *Mitigation:* §2.6; and PBDIGIT-455's warnings make staleness visible to anyone.
- **R-c:** the quoted-cells migration may look like a rewrite. *Mitigation:* diff-only additions, and the author is told.
- **R-d:** until PBDIGIT-455, consistency rests on discipline. *Mitigation:* the §5 update set and the same-commit rule.

## 10 · Routing
- Review RV-20261214-04 (commissioned on Revision 1, `b795c019a`) is with the reviewer. **The Principal chooses:** (a) re-point it to this revision, which PDGE recommends because it saves a cycle and Revision 2 contains all of Revision 1; or (b) let it finish on Revision 1 and review Revision 2 afterwards.
- On approval: the Principal issues the act and the decisions Q-G1 … Q-G7 are recorded. PDGE then applies §2.7, §6 and §8, and updates PBDIGIT-455 (§7). Then the implementation engineer plans PBDIGIT-455.
- **This governance problem is not fixed until the rules are issued and PBDIGIT-455 is accepted.**
