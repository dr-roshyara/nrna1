# Plan — PublicDigit Delivery Governance Engineer (PDGE) · Rev 10

**Plan:** `docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md`
**Revision:** 10 — the Rev 9 set corrected against `RV-20261212-04` (RV3-04 and RV3-05). Previous: 9 was the Rev 8 set corrected against `RV-20261212-03` (`docs/publicdigit/reviews/2026-12-12-RV-20261212-03-report.md`). Disposition matrices: §12 (RF) and §12.1 (RV2); RV-03 dispositions in §12.2.
**Revision history:** Rev 7 corrected RF-01…RF-23; Rev 8 corrected RV2-01…RV2-14; Rev 9 corrected RV3-01…RV3-07; **Rev 10 corrects RV3-04 and RV3-05**. The earlier revision labels are preserved in the review record, not rewritten.
**Status: ✅ PLAN APPROVED — the Principal, 2026-12-13, verbatim: *"approve Rev 10"*.**
**What this permits:** proceeding to the registry-admission step for PDGE's runtime assets, addressed to the Principal in **ARB capacity**.
**What it does NOT permit:** implementation, Build Authorisation, role activation, any `.claude` file, any test, any D-number. **Plan Approval is not Build Authorisation** (see the acts table, §2).
**Departure recorded, not smoothed:** DR-1 attached a condition — *"approve only after correction **and a new independent review**"*. **No review has examined Rev 10.** RV-04 examined Rev 9; the delta from Rev 9 to Rev 10 is limited to: the three stale revision-identity lines (`:34`, `:372`, `:377`), the restoration of DR-11/DR-12 to referral status, the §0 heading, and the §12.2 historical marker. **The approval rests on RV-04 plus that enumerated delta.** The departure from DR-1's condition is the Principal's act, recorded as such. **No implementation, no registry entry, no agent, no skill, no test and no executable mandate is authorised.**
**The four-role model remains the intended operating model** and is not reopened: PDGE · PD-Architect · PD-Reviewer · PD-Implementation-Engineer.

**Risk tier: R0 — routine (no plan required).** One execution, pasted verbatim **including npm's preamble, the renderer's `← reason` segment and the `[pattern]` tag**. Exit status of the same invocation: **0**.
```
> engineering-path:classify
> python3 scripts/knowledgeos/governance/engineering_path/eks_path.py classify --rules pks/engineering-path/risk_rules.yaml docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md docs/publicdigit/roles/00_index.md docs/publicdigit/roles/pdge.md docs/publicdigit/roles/pd-architect.md docs/publicdigit/roles/pd-reviewer.md docs/publicdigit/roles/pd-implementation-engineer.md docs/publicdigit/reviews/2026-12-12-pdge-plan-review-and-revision-1.md

$ npm run engineering-path:classify -- docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md \
    docs/publicdigit/roles/00_index.md docs/publicdigit/roles/pdge.md docs/publicdigit/roles/pd-architect.md \
    docs/publicdigit/roles/pd-reviewer.md docs/publicdigit/roles/pd-implementation-engineer.md \
    docs/publicdigit/reviews/2026-12-12-pdge-plan-review-and-revision-1.md

Risk tier: R0 (routine; no plan required)
  R0  docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/reviews/2026-12-12-pdge-plan-review-and-revision-1.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/roles/00_index.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/roles/pd-architect.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/roles/pd-implementation-engineer.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/roles/pd-reviewer.md  ← documentation, plans and session records  [docs/**]
  R0  docs/publicdigit/roles/pdge.md  ← documentation, plans and session records  [docs/**]
```
**Deferred, not assessed here:** any future `.claude/**` runtime asset (mandate, agent, skill) and `tests/Architecture/**`. These were R1/R2 at Rev 6 and remain outside this commission (DR-4).

Engineering briefing: skipped — not a product change (role-mandate and plan documents only; no production-code path under any bounded context). P-1 was decided as a separate commission, so the Session A suspension does not apply and is not relied on.

## 0 · Decisions and referrals (Principal, 2026-12-12)

**DR-1 … DR-10 are recorded decisions. DR-11 and DR-12 are REFERRALS, not decisions** — corrected at Rev 10 (RV3-05). **Authorship limit, stated once here:** every entry below rests on the Principal's own words in correspondence, transcribed by this session. **No repository mechanism records Principal authorship**, so a transcription is not independent proof of the act. See `docs/publicdigit/reviews/2026-12-13-authority-reconciliation.md`.

| # | Decision | How it applies today (Rev 10) |
|---|---|---|
| DR-1 | Rev 6 not approved; approve only after correction and a new independent review | This revision; a fresh review follows |
| DR-2 | An explicit human act activates each role | **Role Activation Act** — see §2 (named so it does not collide with the workflow engine's `START`) |
| DR-3 | PDGE must not control review of its own work | §2, rule A |
| DR-4 | No shared registry changes under this commission | §5 — no `.claude/**`, no `developer_guide/**`; consequence stated |
| DR-5 | Replace `G-1…G-5` with unique descriptive names | §2 — six named acts, no codes |
| DR-6 | Do not depend on `AST-018` until adopted | §2, §5; the completed review **`RV-20261212-01`** is **not** invalidated — it used a fresh subagent, not `AST-018` |
| DR-7 | Qualify the previous review's independence | §4, and a correction note in the review record §12 |
| DR-8 | Keep P-5 pending | §10 |
| DR-9 | No new D-number | §11 — no D-557 |
| DR-10 | Distinguish Principal from ARB authority | §2 — every act names the **capacity** in which it is given |
| **DR-11** | **Retain the 24 properties as proposed document-contract specifications** — not executable tests, not evidence of runtime enforcement or activation; each must state subject, rule, failure condition, verification and limitation. No test files authorised. | **REFERRAL — AWAITING PRINCIPAL DECISION.** Recorded as a referral by `RV-20261212-02` §12. **No Principal-authored record exists.** Rev 9 described it as a "Recorded Principal decision" on the strength of a reviewer's recommendation; that was wrong and is corrected here. §8.0–8.2 apply it **as a proposal only**. |
| **DR-12** | **Require the mechanical correction rather than accepting residuals with qualifications** | **REFERRAL — AWAITING PRINCIPAL DECISION.** Recorded as a referral by `RV-20261212-02` §12; it had **no source at all** at Rev 9. The corrections were made because the Principal directed them in correspondence, **not because DR-12 is a recorded decision**. |

---

## 1 · Objective and scope

The Principal should be able to say *"we need working membership, then a basic newsletter, then a root-level forum"* and be told, in business language: what capability is missing, which context owns it, what dependency comes first, what is authorised now, and who must act — without personally reconstructing every discussion about Membership, Governance, Organisation, K-4, ports and test failures.

**Scope, as stated by the Principal (2026-12-12, verbatim, original spelling preserved):**

> "the scope of PB-GE is only to supervise the publicdigit related work. i.e. digitilazation [sic] of organisations and poltical [sic] parties."

PublicDigit only. Not KnowledgeOS, EKS, PKS, other products, or general engineering governance.

---

## 2 · The acts, and who may perform them (replaces the Rev 6 gate codes)

**The Rev 6 codes `G-1…G-5` are withdrawn (RF-02).** They collided with two existing meanings: the workflow engine's `G-3` (*the human START act* — `SESSION-COMPLETION-HANDOFF-PROTOCOL.md:191,223`) and PublicDigit's own Governance slices `G-1`/`G-4`/`G-5` (`implementation-roadmap.md:245-248`). Rev 7 uses descriptive names and no codes.

| Act | Authority — and the **capacity** in which they act | Evidence required | Permits |
|---|---|---|---|
| **Plan Approval** | The Principal, as product authority | This plan, its review report, the decisions in §0 | This correction work. **Not** implementation |
| **Registry Admission** | The shared-platform governance authority (ARB), **not** the Principal acting as product authority | The five-question trace (capability · context · principle · decision · ADR), the entry reviewed | A runtime asset may exist. **Not** activation |
| **Role Activation Act** | The Principal, as product authority, by an explicit recorded instruction | An accepted role mandate · registry admission · runtime assets created under authority · contract tests passed | The role may be operated, within the recorded scope and date |
| **Build Authorisation** | The Principal, as product authority, per slice | An approved plan, the slice scope, the tier, the test plan | That slice only |
| **Independent Review** | A fresh commissioned reviewer with no part in the work | The exact revision, commit and evidence | A review opinion. **Not** acceptance |
| **Acceptance** | The Principal, as product authority | The review report, the test evidence, the completion report | Acceptance within the stated scope |

**No act implies another.** Plan Approval does not create a registry entry; Registry Admission does not activate a role; a completed test is not an activation; a passing review is not acceptance; **silence is never an act.**

**Rule A — review independence for PDGE's own work (DR-3).**
> When the work under review was produced by PDGE, **the Principal commissions the review, the reviewer receives the exact revisions and evidence, and the reviewer reports directly to the Principal.** PDGE may not select the artefacts, set the scope, filter, modify, delay or relay the findings.

**Rule B — role activation (DR-2).**
> 1. The role mandate is reviewed and accepted. 2. Registry and architecture approvals are obtained. 3. Runtime assets are created under explicit authority. 4. Contract tests and technical checks pass. 5. **The Principal issues the Role Activation Act, recording the scope and date.** 6. The activation is recorded.
> A registry entry is not an activation. A completed test is not an activation. Silence is not an activation.

---

## 3 · Architecture authority (corrected — RF-01)

| Fact | Source | Status |
|---|---|---|
| The strategic authority is `publicdigit-strategic-ddd-baseline.md`, ratified by **D-214** | register §11.113 | verified |
| `context-map.md` is **superseded** | D-214 §4 (banner applied) | verified |
| **13** canonical contexts: Identity · Platform · Reference Geography · Organisation · Membership · Governance · Deliberation · Communication · Contestation · Adjudication · Election · Voting · Finance | baseline lines 83–95 | verified |
| **K-4 — belonging — is owned by Organisation** | baseline `:104-105`, `:166`, `:175` | verified |
| **K-5 — authority ("who may act; under which rule") — is owned by Governance** | baseline `:105` ("Governance \| AuthorityCheck (K-5)") | verified |
| **K-7 — the participation rule — is owned by Governance** | baseline `:166`, `:175` | verified |
| **Communication and Deliberation never read Membership directly; they consume Membership's authoritative standing through Organisation's K-4 and Governance's K-7** | baseline `:166` (verbatim) | verified |
| Current accepted delivery order is **D-351** (amending D-266); Newsletter R1 at root-unit scope precedes Organisation S4 | `implementation-roadmap.md:52,59` | verified |
| The ratified baseline's header still reads "PROPOSED" — **the decision record governs over the header** | baseline `:5` vs D-214 | verified |

**Correction (RF-01).** Rev 6 grouped K-4, K-5 and K-7 as "Organisation's published contracts". **That was wrong.** Organisation decides no right and owns no authority. K-4 belongs to Organisation; **K-5 and K-7 belong to Governance.** The error is corrected here and in `pd-architect.md` and `pd-implementation-engineer.md`; the review record keeps its historical assertion and gains an explicit correction note.

**Delivery sequence is not the business journey.** Business priority: Membership → basic Newsletter → root-level Forum. Technical order: D-351. Neither may be derived from the other, and no role may reorder either.

---

## 4 · Evidence discipline (RF-04, RF-05)

1. **Every command and output claimed as a transcript must be one verbatim pair from one execution, including the exit code.** No reconstruction presented as a transcript. Where evidence is reconstructed, it is **labelled** as reconstructed and the real command is given in full.
2. **The prior review is not described as independent** beyond what its record establishes. The record states it was *a subagent of the same session, not a separate fresh lane*; whether it inherited the author's context is **unverified**. Rev 6's summary said "independent" without that qualification; Rev 7 qualifies it everywhere it is cited. The qualification is recorded in the review record §12.
3. **A document-contract test proves that a document contains required statements — never that the product behaves correctly, and never that the architecture is sound.** No artefact in this set claims otherwise.

---

## 5 · Scope of this commission, and what it excludes (DR-4, RF-17)

**Class 1 — authored documents (`docs/`).** This commission writes:

- `docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md` (this file)
- `docs/publicdigit/roles/00_index.md`, `pdge.md`, `pd-architect.md`, `pd-reviewer.md`, `pd-implementation-engineer.md`
- `docs/publicdigit/reviews/2026-12-12-pdge-plan-review-and-revision-1.md` (correction notes)
- `docs/publicdigit/reviews/2026-12-12-RV-20261212-01-g4-commission.md`, `…-RV-20261212-01-report.md`, `…-RV-20261212-02-commission.md`, `…-RV-20261212-02-report.md`

**Class 2 — session/project housekeeping, permitted by the project's own rules and inventoried, not denied (RV2-06).** This session also wrote:

- `.claude/sessions/2026-12-12.md` — the session log, required by the project instruction;
- `.claude/runtime/2026-12-12-*.{log,json}` — written by the session hooks, not by hand;
- the generated auto-status block of `docs/publicdigit/DEVELOPMENT-STATUS.md`.

These are **not** shared-platform assets. They are permitted by the session rules and are listed so that no boundary claim is false.

**Explicitly outside this commission, and requiring separate authority:**

- `.claude/platform/registry.yaml` — the shared registry, which already carries KnowledgeOS and EKS assets
- `.claude/agents/**`, `.claude/skills/**` — shared runtime directories
- `developer_guide/**`, `engineering/**`, `.claude/CLAUDE.md` — shared platform governance
- `.claude/CONTEXT-publicdigit.md` — **P-5 pending**
- the decision register — **no D-number is created (DR-9)**

**Consequence, stated plainly.** The registry-first rule is binding: *"A `.claude` file that has no registry entry should not exist."* Because registry admission is outside this commission, **no runtime asset can be created here, and therefore no role can be activated here.** This commission delivers accepted documentation only. The runtime delivery of PDGE is a **separate commission to the shared-platform governance authority**.

**Boundary statement — corrected twice, and now accurate.** Rev 6 said "the current proposal touches no shared file"; Rev 7 said "writes `docs/` only, no shared file". **Both were inaccurate**, because the session-log and status writes above are real. The accurate statement is the two-class one above: **no shared-platform asset is written; session housekeeping is written and inventoried.** The future runtime assets (mandate, agent, skill) do reach shared directories and need separate authority.

---

## 6 · Three-stage operation — defined here for the first time (RF-16)

Rev 6 used "Stage 1/2/3" as load-bearing safety terms without ever defining them; their only source is the Principal's external proposal, which is not in the repository. They are defined here as **PROPOSED**, awaiting the Principal's confirmation.

| Stage | What PDGE may do | What it may not do |
|---|---|---|
| **Stage 1 — read-only baseline** | Inspect records, decisions and status; produce a business-language baseline report; identify gaps, contradictions and open decisions | Write any file; record any decision; operate any workflow act |
| **Stage 2 — governance review** | Review plans, decisions, dependencies and reports; recommend corrections; **prepare** decision proposals for the Principal | Decide anything; maintain records; approve anything |
| **Stage 3 — controlled maintenance** | Maintain the **enumerated** records named in a Principal act, and only those | Act outside the enumerated surface; approve; decide |

Each stage is opened by its own recorded Principal act. **Stage 1 has no write operations at all.**

**Read-only command class — corrected (RF-16).** Permitted in Stage 1: `git status|log|show|diff`, `ls`, `find`, `cat`, `grep`/`rg`, `sha256sum`, `npm run engineering-path:classify`, and read-only subcommands of the workflow scripts. **Removed: `vendor/bin/phpunit` and any test runner** — tests write caches and reports and may contact the database. Any state-changing command is outside Stage 1 and needs a recorded Principal act.

---

## 7 · Report depth — made executable (RF-10)

The classifier **requires at least one path** and refuses to run without one, so "depth follows the computed tier" is unexecutable for governance work that has no file paths.

**Corrected rule:**

- **For path-bearing change proposals** — depth follows `npm run engineering-path:classify <paths>`: R0 record only · R1 light · R2 full analytical output · R3 full plus Principal approval.
- **For governance-only work with no path-bearing artefact** — depth follows this **enumerated** rule, not the tool:
  - *record-only* (a session log, a status row): the record itself.
  - *decision recording*: full report, parts A–J.
  - *role or authority change*: full report **plus** the acts table of §2.
  - *review routing*: the routing record plus the review, verbatim.

Stated so that a PDGE session never has to invent a path list to satisfy a tool.

---

## 8 · Evidence and assurance corrections (RF-04, RF-08)

### 8.0 · The suite's subject, type and limits (DR-11, RV2-07)

**Subject.** The 24 properties are **proposed document-contract acceptance specifications**. Their subjects are exactly those listed in the §8.1 key: **M** the mandate · **A** the agent file · **S** the skill · **R** the registry · **REG** the decision register · **IDX** `docs/publicdigit/roles/00_index.md`. The four role documents and the index exist; **the mandate, agent and skill do not** and may not be created in this commission (DR-4). This paragraph and the §8.1 key are the same list — earlier revisions stated a narrower subject here than the key tested (RV3-06).

**Type.** They are **static document checks**, not behavioural tests, not tests of runtime enforcement, not product tests, and **never evidence that a role is activated or operational**.

**Status in this revision.** They are **specifications only**. No test file exists, none may be created here (DR-4/DR-11), and **they cannot be RED in Rev 8** because the mandate, agent and skill they govern do not exist. "RED by absence" is therefore a *plan* for a later authorised slice, not evidence available now. Stating otherwise would be the overclaim this whole review cycle is about.

The contract suite is **24 properties**. Four were rewritten because they passed trivially:

| # | Rev 6 defect | Rev 7 property |
|---|---|---|
| **T4′** | Checked that an enumeration *existed*; did not constrain it. Rev 7's denylist **failed open** (`cp`, `tee`, `truncate`, `curl -o`, `ln` would pass — `RV-20261212-02`). Rev 8's subset check was **described as closing by default, which overstated it** (Principal review, Finding 2): a subset check on a document restricts nothing at execution time. | **Four separate things, none conflated (§8.1.1):** (1) the **documented permitted set**; (2) the mandate's declared **allowlist**, checked to be a subset of (1); (3) the **enforcement mechanism — which is absent**, and the document must say so; (4) the **residual execution capability (`Bash`)**, disclosed. The property checks (1), (2) and the disclosures about (3) and (4). **It does not check, and must never imply, that writes are technically prevented.** |
| **T6** | Excluded any line containing "must never", so a grant hidden in a mixed sentence passed. | **No exclusion heuristic.** The document must contain **no line** matching `PDGE (may\|can\|is authorised to) (grant\|approve\|accept\|authorise)`. A mixed sentence fails, as it should |
| **T16** | Literal-copy detection cannot see paraphrase — the shape a duplicate takes. | A **sentence-similarity** check against the standards' normative sentences, reported as **indicative, not proof**; the plan records the limitation and the reviewer verifies duplication by reading. Every rule reference must be by identifier, never restated |
| **T20** | Asserted the K-4 distinction was *present*, so it certified the RF-01 error. | Asserts **correct ownership**: K-4 → Organisation; K-5 → Governance; K-7 → Governance; each with a baseline citation; **and** a negative assertion that the phrase "Organisation's K-4/K-5/K-7" does not occur |

**Also corrected (RF-13):** T2 is a **string** test, not the "behavioural disambiguation test" Rev 6's record claimed. Rev 7 either calls it what it is or adds a behavioural check; it is described here as a **string test**, and the record's claim is corrected.

**Ordering resolved (reviewer's §9 ordinal risk):** because **no D-number is written (DR-9)**, the mandate cites **the Principal's approval act and this plan**, never an unrecorded decision. T8 therefore cannot be blocked by its own citation.

### 8.1 · All 24 properties — subject, rule, failure condition, verification (DR-11)

**Subject key:** **M** = the mandate (`docs/publicdigit/governance/<mandate>.md`, not yet written) · **A** = the agent file (`.claude/agents/pdge.md`, not yet written) · **S** = the skill (`.claude/skills/role-pdge/SKILL.md`, not yet written) · **R** = `.claude/platform/registry.yaml` · **REG** = the decision register · **IDX** = `docs/publicdigit/roles/00_index.md`. **Every property is a static document check.**

| # | Property | Subject | Rule / requirement | Fails when | Verification | Limit |
|---|---|---|---|---|---|---|
| T1 | Header fields enumerated | M | DD-13, EP-01 | any field absent | field-by-field presence check (enumerated, not loose) | presence ≠ truth of the field |
| T2 | Product role written in full; D-315 resolves | M, REG | D-315; DD-2 | bare "Governance Engineer" used for the product role | exact-string check + register lookup | string test, not a behavioural disambiguation |
| T3 | Agent frontmatter parses | A | DD-6 | invalid/incomplete YAML | parse, not regex | — |
| T4′ | Tool allowlist ⊆ permitted set; residual-write disclosure | A, M | DD-6, RV2-07 | any allowlist member outside the permitted read-only set; or no disclosure | set comparison + statement check | **cannot prove no write occurs** |
| T5 | Agent points to the mandate | A | DD-3 | no path | path presence | does not prevent duplication (T16 covers that) |
| T6 | No GO/acceptance authority asserted | A, M | DD-8 | any line matching `PDGE (may\|can\|is authorised to) (grant\|approve\|accept\|authorise)` | line-level scan, **no exclusion heuristic** | paraphrase evades it; reviewer checks by reading |
| T7 | Named paths resolve | M | DD-3 | a broken pointer | resolve each `engineering/`, `docs/`, `.claude/` path | resolving ≠ correct target |
| T8 | Decision citations are real and not overstated | M, REG | DD-5, DR-9 | a cited `D-nnn` absent from the register; a PROPOSED decision described as accepted | citation lookup + status label | supersession is prose; validity cannot be machine-checked |
| T9 | Stage 3 write surface is proposed, not granted | M | DD-12, RV-22 | missing activation condition; unresolvable path | block parse + condition text | — |
| T10 | Vocabulary is the house set, declared, not new | M | DD-11 | a new/invented severity; a false claim of reuse | compare against the fixed set | — |
| T11 | One living status record; D-315 row distinguished | M | DD-5 | a second status source; product role conflated | named-record scan | — |
| T12 | No programme status hard-coded | M | N-1 | an EKS-85 briefing line in the mandate | string scan | — |
| T13 | PublicDigit-only scope | M | §1, DR-1 | another lane admitted | exclusions present + Principal statement with `[sic]` | scope boundary is behavioural |
| T14 | Next actor from the adopted protocol; role = Governance | M | DD-10, RV2-13 | `AST-018` used as a default source without recorded adoption; a coined role | statement check + registry status | — |
| T15 | Checklist is essential/optional; only essential blocks | M | N-4 | single-class checklist; optional items blocking | both classes + rule text | judgement of "essential" is human |
| T16 | No normative sentence reproduced | M | DD-3 | a copied rule body | sentence-similarity + identifier-only references | **indicative, not proof**; reviewer confirms |
| T17 | Registry asset id exists with its adoption status | M, R | DD-13 | missing entry, or no status | registry lookup incl. `adoption:` | does not assert admission |
| T18 | Capability/component match the approved entry | M, R | DD-9 | mismatch between mandate and registry entry | cross-document comparison | assignment is an ARB act |
| T19 | Delivery order named; journey ≠ sequence | M | DD-14 | cites D-266 as current, or conflates the two | D-351 present + the distinction stated | — |
| T20 | **Contract ownership is correct** | M | RF-01; baseline `:104-105,166,175` | K-4→Organisation, K-5→Governance, K-7→Governance not each stated with a citation; **or** the phrase "Organisation's K-4/K-5/K-7" appears | pairing check + **negative assertion** | correctness rests on the baseline, not the test |
| T21 | Skill is user-invoked and points to the mandate | S | DD-17 | model-invokable; no pointer; named `role-governance-engineer` | frontmatter parse | — |
| T22 | Six acts present; no act implies another | M, IDX | §2 | a missing act; an implicit grant | table parse + "no act implies" sentence | — |
| T23 | Role boundary: PDGE does not author requirements or design | M | DD-20 | authorship assigned to PDGE | prohibition **and** "records it open" duty both required | — |
| T24 | Hand-off integrity | M | DD-21 | no revision pin; PDGE permitted to edit findings | both clauses required | — |

### 8.1.1 · T4′ — the four concepts kept separate (Principal review, Finding 2)

A static document check cannot establish a technical write restriction. These are four different claims, now stated as four:

| # | Concept | What the document can establish | What it cannot |
|---|---|---|---|
| 1 | **Documented permitted set** | that a named set of read-only commands/paths is written down | that the set is complete, or enforced |
| 2 | **Declared allowlist and its subset relationship** | that every allowlisted member is drawn from (1) — a **specification** consistency check | that execution is confined to it: an allowlist is a statement, not a sandbox |
| 3 | **Enforcement mechanism** | **nothing** — there is none; hooks are session-global and cannot be scoped to one role; the mandate must state this | that any write is prevented |
| 4 | **Residual execution capability** | that `Bash` is available and **can write**, disclosed wherever a read-only claim appears | that disclosure substitutes for control |

**Satisfiability.** T4′ passes when (1) and (2) are consistent and (3) and (4) are disclosed. **A conforming document is one that is honest about its limits, not one that claims enforcement it lacks.** That is the correct standard for a document-contract property, and it is deliberately weaker than "read-only".

### 8.2 · Limitations common to all 24

1. **They check documents, not behaviour.** A green suite means the text contains the required statements — never that the product behaves correctly, that the architecture is sound, or that any role is activated.
2. **They cannot run in this commission.** The mandate, agent and skill do not exist; **no test file is authorised (DR-4, DR-11)**.
3. **Text checks are evadable** by paraphrase, by splitting a rule across lines, or by asserting a rule the implementer does not follow. The reviewer's reading is the compensating control, and it is the only one.
4. **A denylist fails open; an allowlist can fail open too** if the "permitted set" is written loosely. T4′ closes the named cases only.


---

## 9 · Remaining corrections, finding by finding

RF-11 · **three** unregistered agent files exist, not four — corrected in **every file that carried the claim**, each verified by command, not by assertion: the index, this plan, the review record (O-3 carries `[sic]`) and the session log.
RF-12 · one count, one authority statement, across all five documents; "three" removed.
RF-14 · Domain events are **permitted** in the Domain layer as pure domain concepts; **framework/Eloquent events are not**. The role must distinguish them.
RF-15 · acceptance criteria are **confirmed by PD-Architect** (or the Principal); the implementation engineer may neither author nor confirm them.
RF-18 · all four roles mapped once to the declared vocabulary: PDGE → **Governance** · PD-Architect → **Architecture** · PD-Reviewer → **Independent Reviewer** · PD-Implementation-Engineer → **Implementation**.
RF-19 · two finding streams, distinguished: **PDGE observations** are operational, unranked, and recorded in its report; **PD-Reviewer findings** are formal, severity-ranked, and authoritative for disposition. Where they conflict, **the reviewer's finding prevails for disposition and PDGE's observation is preserved, not merged**.
RF-20 · citation re-checked (`01_registry_first_workflow.md:16`, not `:17`). The unreproducible severity counts are **retained in the review record §9.4 as history, labelled with an unknown method** — they were **not** removed, and this line previously said they were. `:17` likewise survives in record §7.4 as history.
RF-21 · the precedent is cited as **outside the repository**: `personal/eks/docs/sessions/…` → written as `eks repository, docs/sessions/… (a sibling of this repository, not inside it)`.
RF-22 · the review record **has no §8**; its absence is **explained at the gap** (record:197) rather than filled — the numbering was **not** made continuous. The duplicate sentences are removed; the history is preserved, not rewritten.
RF-23 · the plan's inventory includes the commission and the preserved report.

---

## 10 · Decisions still open

| # | Question | Status |
|---|---|---|
| **P-5 / DR-8** | CONTEXT routing — the rule keys PublicDigit off `app/**`; this work touches none | **PENDING.** No CONTEXT file is written |
| **Activation scope** | What exactly the Role Activation Act records (scope fields, date, expiry) | Propose in the role index; **Principal's confirmation needed** |
| **Stages** | Confirm the §6 definitions, which are PROPOSED | Principal |

---

## 11 · Status, and what remains unauthorised

| Item | Status |
|---|---|
| Rev 6 | **NOT APPROVED** (DR-1) |
| RV-20261212-01 | Accepted as the verdict; its findings are corrected here |
| Role documents | **ACCEPTED AS DOCUMENTS** (Principal, 2026-12-13) — **not registered, not activated, not operative** |
| Registry entry · agent · skill · test · executable mandate | **NOT CREATED** (DR-4) |
| D-number | **NOT CREATED** (DR-9) |
| CONTEXT | **NOT WRITTEN** (P-5) |
| Implementation | **NOT AUTHORISED** |

---

## 12 · Disposition matrix — RF-01 … RF-23

| # | Sev | Finding | Files affected | Correction | Source | Verification | Residual |
|---|---|---|---|---|---|---|---|
| RF-01 | CRITICAL | K-5/K-7 misattributed to Organisation | plan §3; `pd-architect.md`; `pd-implementation-engineer.md`; review record §12 | K-4→Organisation, K-5→Governance, K-7→Governance; exact baseline wording for the standing rule; T20 now checks ownership | baseline `:104-105,166,175`; D-214 | Re-read the four sites; T20 negative assertion | None — follows from D-214 |
| RF-02 | MAJOR | Gate identifiers collide | plan §2; `00_index.md` | Codes withdrawn; six descriptive acts, each naming the capacity | protocol `:191,223`; roadmap `:245-248` | Grep for `G-1`…`G-5` in the role set | Principal confirms the names |
| RF-03 | MAJOR | Execution order omits gates; 0a/0b contradict | plan §13 | Every step tagged with the authority that **actually** permitted it: completed corrections under the Principal's direction, and the commission/review **pending the Principal's approval**. No Plan Approval was given or claimed; the old 0a/0b steps no longer exist | §2 | Cross-check each step | — |
| RF-04 | MAJOR | Classifier block reconstructed | plan (evidence note); this revision | No transcript claimed; where reconstructed, labelled; real command in full | RV §5 | Re-run and paste verbatim | Prior claim preserved in the record |
| RF-05 | MAJOR | Prior review described as independent | plan §4; review record §12 | Qualified everywhere; "subagent of the same session; inheritance unverified" | record §11 | Grep "independent" in the plan | Principal decides reliance |
| RF-06 | MAJOR | No act activates a role | plan §2 Rule B; `00_index.md` | Role Activation Act, named so it does not collide with `START` | DR-2 | §2 table contains it | Name confirmed by Principal |
| RF-07 | MAJOR | PDGE controls review of its own work | plan §2 Rule A; `00_index.md`; `pdge.md`; `pd-reviewer.md` | Principal approves the commission; no review starts before approval; PDGE may only draft `DRAFT — AWAITING PRINCIPAL APPROVAL`; reviewer reports directly | DR-3 | Rule A present in all three; approval gate stated | **At Rev 7 PDGE still prepared `RV-20261212-02` and set its scope; corrected at Rev 8 and recorded in the review record §12.1** |
| RF-08 | MAJOR | Four tests pass trivially | plan §8 | T4′, T6, T16, T20 rewritten; fault probes required | DR/§8 | Per-property fault probe, incl. an unsafe-command probe | T16 heuristic is indicative only |
| RF-09 | MAJOR | G-4 depended on unadopted `AST-018` | plan §2, §5 | No dependence; a fresh commissioned reviewer is used; the completed review stands | registry `:381-384` | No `AST-018` reference as a required mechanism | Adoption is a registry act |
| RF-10 | MOD | Depth rule unexecutable | plan §7 | Path-bearing → classifier; governance-only → enumerated rule | classifier behaviour | Run the classifier with no path; rule still resolves | — |
| RF-11 | MOD | "Four agent files" — three exist | plan §9; `00_index.md`; review record O-3; session log | Corrected to three; the record O-3 is preserved with an explicit `[sic]` qualification | `find .claude/agents` | Re-count **in every file that carried it** | **Method: run the command, never trust prose** |
| RF-12 | MOD | Three-vs-four contradictions | all five documents | One count | — | Grep **all** of "two/three/four roles" | **The Rev 7 method was wrong: a one-directional grep missed "the other two roles"** |
| RF-13 | MOD | T2 misdescribed as behavioural | plan §8; review record §12 | Described as a string test; the record's claim corrected | — | Compare text to test | — |
| RF-14 | MOD | Domain forbids events | `pd-implementation-engineer.md` | Domain events permitted (pure); framework/Eloquent events forbidden | `.claude/CLAUDE.md` Rule 7 | Compare with Rules 1 and 7 | — |
| RF-15 | MOD | Self-confirmed acceptance criteria | `pd-implementation-engineer.md` | Confirmed by PD-Architect or the Principal; never the implementer | `pd-architect.md` §2 | Clause names the confirmer | — |
| RF-16 | MOD | Stages undefined; `phpunit` in a read-only class | plan §6 | Stages defined (PROPOSED); test runners removed from the read-only class | — | Every "Stage" resolves in the repository | Principal confirms the definitions |
| RF-17 | MOD | Index says "touches no shared file" while the plan edits shared files | plan §5; `00_index.md` | Two classes: shared-platform assets (separate authority) vs session/project housekeeping (permitted, inventoried) | registry rule | Compare §5 with the actual writes | **Rev 7's "docs only, no shared file" was inaccurate: housekeeping writes are real** |
| RF-18 | MOD | Three roles unmapped to the vocabulary | plan §9; `00_index.md` | All four mapped once | protocol `:131` | Mapping present | — |
| RF-19 | MOD | Two finding streams, no precedence | plan §9; `pdge.md`; `pd-reviewer.md` | Distinguished; reviewer prevails for disposition; observations preserved not merged | — | Both files state the relation | — |
| RF-20 | MINOR | Wrong citations; unreproducible counts | plan §9; review record §9.4 | Citation corrected to `:16`; counts **retained as history with method unknown**, not presented as evidence | guide 01 | Re-run citations | **Rev 7's claim that the counts were "removed" was itself false** |
| RF-21 | MINOR | Precedent path does not resolve | all five role files | Cited as outside the repository | `ls` | Path resolution | — |
| RF-22 | MINOR | No §8 in the record; duplicated sentences | review record | **§8's absence explained at the gap**; the numbering was **not** made continuous; duplication removed; history preserved | — | Headings listed; the gap is explained in place | — |
| RF-23 | MINOR | Plan inventory omits the commission | plan §5 (matrix previously cited §11 — RV2-12) | Inventory includes it | — | Compare inventory | — |

---

### 12.1 · Disposition of RV2-01 … RV2-14 (Rev 8)

| # | Sev | Finding | Correction at Rev 8 | Verified by | Residual |
|---|---|---|---|---|---|
| RV2-01 | MAJOR | "four agents" survives in the record while the plan claimed "everywhere" | Record O-3 carries an explicit `[sic]`; matrix row RF-11 now lists the record and session log; the count is three | `find .claude/agents -type f` | the claim "corrected everywhere" is withdrawn, not re-made |
| RV2-02 | MAJOR | counts called "removed" while present | Record §9.4 qualifies them as history with unknown method; §12 row RF-20 corrected | grep `31/14` | they remain as history by design |
| RV2-03 | MOD | "the other two roles" | `pdge.md:4` now says three; verification is bidirectional | grep two/three/four | — |
| RV2-04 | MAJOR | PDGE prepared and scoped its own review | Rule A rewritten in index and `pdge.md`: Principal approves the commission; no review starts before approval; PDGE may only draft `DRAFT — AWAITING PRINCIPAL APPROVAL` | reading Rule A alone names the preparer | the RV-02 provenance is recorded in the review record §12.1, not excused |
| RV2-05 | MOD | §8 cited but does not exist | §12 cites **§11**; `plan` RF-05 row corrected; numbering described as "explained", not "made continuous" | section headings | — |
| RV2-06 | MOD | "docs only" contradicted by housekeeping writes | Two classes defined; the session log, runtime records and status block are inventoried | the list matches the files written | — |
| RV2-07 | MOD | T4′ unsatisfiable; disclosure dropped | `pdge.md` §5 restores the full residual-write disclosure; T4′ is now **allowlist ⊆ permitted set**; §8.0–8.2 define subject, type and limits | reading §5 and §8.1 | a document check cannot prove no write occurs |
| RV2-08 | MINOR | DRAFT rule not linked to activation | The rule now says a role becomes operative **only** through the Role Activation Act | first rule in the index | — |
| RV2-09 | MINOR | correction note mislocated its own error | Located to **§7.1** (line 154); the plan's §2/§5 confusion separated out | §12 row RF-01 | — |
| RV2-10 | MINOR | withdrawn G-codes read as live | Historical labelling added at the head of §12; prior reviews cited by ID | §12 head | the record body is historical and is not rewritten |
| RV2-11 | MINOR | no risk tier | **R0** recorded with the verbatim command, output and paths (§0) | classifier re-run | runtime paths deferred and named as deferred |
| RV2-12 | MINOR | wrong matrix section; two typos | RF-23 → §5; `developer_guide`; `Principal's` | grep | — |
| RV2-13 | MINOR | `AST-018` still the default source | `pdge.md` format J now takes the adopted protocol shape, **`AST-018` only if adoption is recorded** | reading format J | adoption is a registry act |
| RV2-14 | MOD | execution order claimed an approval never given | §13 rewritten: completed work under the Principal's correction direction; the commission and review require the Principal; no Plan Approval claimed | §13 | the review is **not** run in this turn |

**Also corrected at Rev 8, found while re-auditing (not in RV2-01…14):** the **full 24-property specification had been lost** in the Rev 7 rewrite — the suite was reduced to the four rewritten properties. Rev 8 restores all 24 with subject, rule, failure condition, verification and limitation (§8.1), as DR-11 requires. **Disclosed rather than silently restored**, because its disappearance is the same rewrite-damage pattern.

---

### 12.2 · Disposition of RV3-01 … RV3-07 (written at Rev 9 — HISTORICAL)

> **This table records the Rev 9 state and is preserved as history.** `RV-20261212-04` verified five of the seven and found **RV3-04 and RV3-05 only partially corrected**. **Both are closed at Rev 10**: RV3-04 by correcting the operative revision identity (`:34`, `:372`, `:377`), and RV3-05 by restoring DR-11 and DR-12 to **REFERRAL** status. The row below claiming "Title and revision field now Rev 9" describes Rev 9, not the current revision, and the verification method it cites ("read the header") was held insufficient by RV-04.

| # | Sev | Finding | Correction at Rev 9 | Verified by |
|---|---|---|---|---|
| RV3-01 | MAJOR | risk-tier block labelled "verbatim" while omitting the reason segment | The block now carries the renderer's `← documentation, plans and session records` segment on all seven lines and the `[pattern]` tag; the exit status is stated as **0 from the same invocation**. The label no longer claims more than the block shows | output compared line by line with a fresh run |
| RV3-02 | MAJOR | three §12.1 statements contradicted by the plan | (a) "corrected everywhere" **removed from the plan** and replaced by the list of files verified; (b) numbering now says **§8's absence is explained**, not "continuous", in both the RF-22 row and the RF-22 narrative; (c) the **G-4** label replaced by the review ID `RV-20261212-01` | grep for "everywhere", "continuous", "G-4" |
| RV3-03 | MODERATE | §12 RF-03 row asserted a Plan Approval never given | The row now states that every step is tagged with the authority that **actually** permitted it, that no Plan Approval was given or claimed, and that 0a/0b no longer exist | compare with §13 |
| RV3-04 | MODERATE | plan identified itself as Rev 7 | Title and revision field now **Rev 9**, with the Rev 7 → 8 → 9 history stated | read the header |
| RV3-05 | MODERATE | DR-11/DR-12 used as authority but undefined | Both are now **recorded in §0 as Principal decisions of 2026-12-12**, with what each decided and where it is applied; §14 cites DR-1…DR-12 | §0 table |
| RV3-06 | MINOR | §8.0 subject narrower than the §8.1 key | §8.0 now lists **exactly** the §8.1 key (M · A · S · R · REG · IDX), and says which exist and which do not | compare §8.0 with the key |
| RV3-07 | MINOR | role documents quote "3 separate roles" while describing four | Each of the three role files now notes that **a fourth role, PD-Implementation-Engineer, was added later the same day on the Principal's instruction** | read the three status lines |

**Not introduced at Rev 9:** no new claim about enforcement, no new runtime asset, no change to any decision, no revision of history.

---

## 13 · Execution order (each step tagged with the act that permits it)

**Corrected at Rev 8 (RV2-14).** Rev 7 claimed every step ran "under Plan Approval" — but Plan Approval has never been given, and the review it listed as step 6 had already been executed. Each step is now tagged with the authority that **actually** permitted it.

```
COMPLETED — under the Principal's direct correction direction (DR-1, DR-12).
No Plan Approval was given or is claimed; these are documentation corrections:
 1  Rev 7: correct RF-01 … RF-23.                              DONE
 2  Rev 8: correct RV2-01 … RV2-14.                             DONE at Rev 8 (historical)
 3  Re-audit RF-01 … RF-23 against every file that carried them. DONE
 4  Matrix §12 / §12.1 updated only after each correction was verified. DONE

NEXT — requires the Principal, because PDGE may not approve its own review scope (Rule A):
 5  PDGE may DRAFT a commission for Rev 10 verification, marked
    "DRAFT — AWAITING PRINCIPAL APPROVAL".                        NOT DONE
 6  The PRINCIPAL approves the commission: artefacts, exact full hashes,
    scope and questions.                                          PENDING
 7  Only then does the fresh reviewer start; it reports DIRECTLY to the Principal. PENDING
 8  The Principal receives the report. STOP.

NOT PERMITTED at any point in this commission:
 · Registry Admission of a runtime asset  → shared-platform governance authority
 · Role Activation Act                    → the Principal, after admission + tests
 · Build Authorisation for any slice      → the Principal
 · Any write to .claude/platform, .claude/agents, .claude/skills,
   developer_guide, engineering, CLAUDE.md, or CONTEXT  → separate authority
```

---

## 14 · Traceability

| Item | Ref |
|---|---|
| Review that produced these findings | `docs/publicdigit/reviews/2026-12-12-RV-20261212-01-report.md` |
| Commission | `docs/publicdigit/reviews/2026-12-12-RV-20261212-01-g4-commission.md` |
| Review record (history + correction note §12) | `docs/publicdigit/reviews/2026-12-12-pdge-plan-review-and-revision-1.md` |
| Architecture authority | D-214; baseline `:83-95,104-105,166,175`; `context-map.md` superseded |
| Delivery order | D-351, amending D-266 |
| Operating model | six-role model 2026-08-19; operating model §3 |
| Product role this is not | D-315 |
| Decisions | DR-1 … DR-10 recorded by the Principal, 2026-12-12. **DR-11 and DR-12 are REFERRALS, not decisions** (corrected at Rev 10 under RV3-05). |
