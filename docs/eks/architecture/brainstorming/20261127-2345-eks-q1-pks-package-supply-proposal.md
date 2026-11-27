# EKS Q1: PKS package supply: discovery, options and ADR-level decision proposal

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · NOT RATIFIED.** Discovery and decision proposal only (EKS-99; "Principal DDD Architect Commission — Q1", 2026-11-27). No implementation, no package promotion, no change to the briefing engine, the classifier, the bindings or the hook |
| **Prepared by** | Claude Code (Opus 5.5): analyst, **not decision-maker**, and **not independent** of the EKS work |
| **Placement** | **PENDING.** `php scripts/doc-placement.php --scope=cross-product --maturity=research` gives exit 2 ("placement unruled", ADR:OQ-2). It sits beside the other EKS proposals, following their convention |
| **Evidence labels** | **[VERIFIED]** read or run at the stated commit · **[INFERRED]** a conclusion from verified facts · **[PROPOSED]** a recommendation or proposed decision, for the Principal |
| **Baseline** | HEAD `80d996e01` (2026-11-27) |

## 1. Executive summary

**The problem [VERIFIED]:**
- EKS can brief an agent only from a knowledge package named by hand (`--package`).
- Exactly one package exists: the Membership pilot, which is non-authoritative, has no named maintainer, and is already behind its main source.
- Every other context is refused (`MISSING_PACKAGE`).
- The briefing works; the **supply** of governed knowledge does not.

**The main finding: reuse is available.** Most of what Q1 needs already exists and is governed:
- **The EKP lifecycle** (`docs/knowledge/_meta/lifecycle.md`): `status` and `authority` as two dimensions, transition roles and guards, and the AI rule.
- **The EKP OWNERS file:** per-context owner slots.
- **S2 contract v1:** fields, provenance and the consumer contract.
- **The PKS → EKS input pattern of R-101:** the product's npm script passes product files to the product-independent EKS.
- **The briefing core:** it already selects one package per context and fails closed on duplicates.

**Q1 should mostly connect these, and invent little.**

**Proposed decisions [PROPOSED]** (each detailed in §7):

| # | Proposed decision |
|---|---|
| **PD-1** | **A package is `authority: derived`, never `authoritative`.** "Authoritative package" means an **approved package**: `status: approved` or `baseline`, with authority `derived`. Each item's authority stays "as the source states it". This keeps the EKP single-source-of-truth rule and the S2 consumer contract intact |
| **PD-2** | **Package lifecycle = the EKP lifecycle** (states, roles, guards), with three package-specific guards: a deterministic validation pass, an independent review, and Principal or ARB approval for `approved` |
| **PD-3** | **Ownership = the EKP OWNERS domain-owner row of the package's context** (Option B: a named maintainer, through the existing file). No package can be `approved` while its context owner is "(to assign)". EP-02 item (6) stays the change trigger once adopted |
| **PD-4** | **Location: `pks/packages/<context>.yaml`, by an ARB act extending R-101.** Packages are product knowledge supplied to EKS, the same category as `risk_rules.yaml`. **The alternative `docs/knowledge/portal/packages/` is a credible second choice;** the Principal or ARB chooses |
| **PD-5** | **Discovery by the product, not by EKS.** The product's npm script passes its package set to EKS (as with `--rules`). EKS gains a product-independent `--package-dir` (or repeated `--package`) and keeps selecting by context. A′'s "`--package` is required" then becomes an npm-script fact, after a separate Principal decision on the CLAUDE.md text |
| **PD-6** | **Freshness is reported, not enforced.** The briefing states, deterministically, which of the package's **cited source files** changed after `reviewed_at_commit`. Staleness alone never refuses. A package whose `reviewed_at_commit` cannot be resolved is refused (unverifiable) |
| **PD-7** | **Package status is surfaced, never inferred.** EKS delivers non-approved packages, under a mandatory notice ("this package is not approved: …"). Missing or invalid `status`/`authority` values are refused as malformed. Non-approved packages are **not** refused, so the pilot stays usable as what it is |
| **PD-8** | **A deterministic package validator** (`eks package check`, product-independent): every provenance resolves at `reviewed_at_commit`; every extract is verbatim at that commit; the EKP vocabularies are valid; the context exists. It is the "technical validation" role of PD-2 |
| **PD-9** | **The Membership transition** follows §8. It is a separate, later commission, and it is blocked until PD-1 … PD-4 are ratified, a Membership owner is named, and K-1 is decided or explicitly carried |

**Not proposed (rejected or deferred):**
- a new registry or service;
- an "authoritative" package authority;
- automatic refusal on staleness;
- EKS-side discovery of product paths;
- cross-context packages (v2, as S2 deferred).

## 2. Discovery report (facts)

### 2.1 What exists [VERIFIED]

| Area | Fact | Source |
|---|---|---|
| Contract | **S2 contract v1:** 12 elements, per-item fields, the consumer contract, the authority-conflict policy and external-dependency traceability. **Location deferred (Q1).** Two candidates were recorded: `pks/<product>/packages/` (needs R-101 extended) and `docs/knowledge/portal/packages/` (needs knowledge-lint to accept the fields). A DeepSeek recommendation favoured the portal | `20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md` §1, §2.2–2.4, §4 |
| DEC-1 | §8: "Any new file stays under `pks/` (R-101); no new top-level folder"; "Not justified: a new schema language, registry or framework"; v2 deferred (cross-context packages, an automatic freshness engine, conflict resolution). §9: EP-02 item (6) "knowledge impact" approved **as a proposed addition** (Amendment B); "the frozen v1.0 process remains authoritative" | `20261127-1930-eks-dec-1-proposal.md` §8–9 |
| EP-02 item (6) | **Not present** in `docs/implementation/Implementation_Process_v1.1_Draft.md` (searched for "item (6)": no match). Proposed, not operational | grep at baseline |
| EKP lifecycle | Two dimensions:<br>• `status`: idea → research → draft → discovery → reviewed → approved → baseline → frozen; superseded → archived<br>• `authority`: authoritative · derived · generated · historical · provisional, **independent of status**<br><br>Roles per transition: reviewed→approved by ARB or Chief Architect; frozen→superseded only via an ADR.<br>Guards per state (lint rules); Quality Gates define "approved".<br>**§6:** "exactly one `authority: authoritative` document for each governed knowledge topic within a bounded context".<br>**§7:** "AI output is never `authority: authoritative` until a human review moves it there" | `docs/knowledge/_meta/lifecycle.md` |
| EKP ownership | The **Knowledge Manager** is named (platform-wide). Per-context **domain owner** rows: adjudication and shared are assigned; **membership "(to assign)"**, and the others likewise | `docs/knowledge/_meta/OWNERS` |
| Existing manifests | `docs/knowledge/portal/packages/{architecture-review,implement-aggregate}.yaml` are **reading lists** (`includes` of knowledge_ids, `code_refs`, `test_refs`). They have no scope, decisions, provenance or owner. They are read only by knowledge-lint and knowledge-graph; nothing delivers them. Unchanged since 2026-06-27 | S2 §1 (verified there); re-read at baseline |
| Knowledge-lint | CI is **warn-only** (`continue-on-error: true`) | S2 §1 |
| R-101 | `pks/` is a Product Knowledge namespace. It permits `pks/engineering-path/` and its three files **only**; "any further structural change needs its own ARB act". **Boundary:** PKS owns product knowledge, EKS stays product-independent, **PKS supplies its inputs to EKS** (`--rules`, `--registry`) through product-owned npm scripts, and EKS never references PKS or PublicDigit | `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md` R-101; `pks/engineering-path/README.md` |
| Placement registry | Roots: `docs/publicdigit`, `docs/knowledgeos`, `docs/pks` ("PKS — Product Knowledge System"). `docs/pks/` today holds dated PKS **observations and candidates**, not packages | `docs/knowledge/schema/documentation-placement.yaml`; `ls docs/pks` |
| Briefing core | `prepare_briefing` loads **all** supplied packages; one per context; **two packages claiming a context → `MALFORMED_PACKAGE`**; an unknown context → `MALFORMED_PACKAGE`; no package for the resolved context → `MISSING_PACKAGE`. `status` and `reviewed_at_commit` must be text and are **carried, not evaluated** | `application/briefing.py:20–48`; `domain/briefing.py:325–350, 425, 452` |
| CLI binding | The product npm script passes `--schema` and `--observations` but **no package**. Agents must pass `--package` (A′ says so) | `package.json` `eks:briefing`; `.claude/CLAUDE.md` A′ |
| The pilot | `status: draft-validation-instance (NOT authoritative)`; `owner: product …; Option A: no named maintainer`; `reviewed_at_commit: 4d165e7d9` (2026-11-27 16:54); 16 decisions, all critical; conflict K-1; gaps G-1, G-2, G-4, G-5, G-6, G-7; `criticality_depends_on` K-1 and G-6 | the pilot's yaml block, parsed at baseline |
| Freshness, measured | Commits since `4d165e7d9`: **13** touch the decision record (the pilot's main source); **0** touch `app/Contexts/Membership` | `git rev-list --count 4d165e7d9..HEAD -- <path>` |
| Use | Two Membership briefings were prepared from the pilot by a parallel session after activation (local log, 21:46Z and 21:54Z; cited in two plans). Prepared, not proof of reading | the local log; EKS-97 review |

### 2.2 Findings [INFERRED]
- **F-Q1-1: the bottleneck is supply, not the engine.** The engine's contract (one package per context, fail closed) already fits a multi-package supply.
- **F-Q1-2: "authoritative package" conflicts with two governing rules** (EKP §6 single source of truth; S2 "authority as the source states it"). A package selects and extracts from authoritative records. It is **derived** knowledge by the EKP's own vocabulary (PD-1).
- **F-Q1-3: Option A (no named maintainer, EP-02 item (6)) has no operating mechanism today.** Item (6) is not in the process document. The only other packages show no upkeep since June. Upkeep would not happen by default. OWNERS already has the slot for a named owner (PD-3).
- **F-Q1-4: freshness is source-driven.** The pilot's main source changed 13 times in hours; its code path did not change. A code-path rule (DEC-1's "automatic freshness engine") would be noisy for active code and blind to decision churn. A cited-source rule is precise (PD-6).
- **F-Q1-5: the portal manifests and S2 packages are different artefacts.** Reading lists versus briefing packages. Putting both in `portal/packages/` overloads one name with two meanings (the "Model integrity" observation in `.claude/CLAUDE.md`). This weighs against the portal location (PD-4).
- **F-Q1-6: R-101 already decided the dependency direction.** Product knowledge consumed by EKS lives in PKS and is passed in by the product. Packages are exactly that (PD-4, PD-5).
- **F-Q1-7: the A′ friction ("`--package` is required") is a supply symptom.** It disappears when the product's npm script supplies the package set, as it supplies `--rules` (PD-5). The CLAUDE.md text would change only by a separate Principal decision.

## 3. Option analysis

### Q1-A: location (and placement)

| Option | For | Against | Verdict |
|---|---|---|---|
| **A1 `pks/packages/<context>.yaml`** | Matches R-101: product knowledge supplied to EKS, like `risk_rules.yaml`. One machine-consumed home. No new top-level folder (DEC-1 §8) | Needs an **ARB act** extending R-101. Knowledge-lint does not scan `pks/` (the validator of PD-8 fills that gap) | **[PROPOSED] recommended** |
| A2 `docs/knowledge/portal/packages/` | Existing "package" folder; knowledge-lint registers `knowledge_id`s; DeepSeek's recommendation | Two different artefacts under one name (F-Q1-5); lint must accept the S2 fields; the portal is for human navigation | credible second choice |
| A3 `docs/knowledge/domains/<context>/package.yaml` | Next to the context's card and OWNERS row | The EKP domain folders hold markdown cards; a YAML package in them is a third artefact shape; lint scope | rejected (weaker than A1 and A2) |
| A4 `docs/pks/` | A registered placement root named PKS | It is the PKS **observation** lane (dated observations and candidates). Packages are not observations | rejected |
| A5 next to code (`app/Contexts/<X>/…`) | Proximity to the code | Mixes product code and knowledge; tenant code trees; no precedent | rejected |

**Placement note:** the placement registry rules documentation; packages are configuration-like product inputs (as `pks/engineering-path/` is). Whichever option is chosen, the ARB act should record the classification (purpose, type, role, steward, lifecycle, maturity), per the CLAUDE.md documentation discipline.

### Q1-B: ownership and maintenance

| Option | For | Against | Verdict |
|---|---|---|---|
| B-A: product-owned, no named maintainer; upkeep through EP-02 item (6) (S2 v1 default) | No new role | Item (6) is not operational (F-Q1-3); no upkeep evidence | not sufficient alone |
| **B-B: the named context owner from EKP OWNERS** is accountable for each package; EP-02 item (6) is the change trigger once adopted | Reuses an existing governed file and role; one accountable person per context | Membership has no owner today; this is a Principal assignment, not a technical task | **[PROPOSED] recommended** |
| B-C: a central PKS maintainer for all packages | One point of contact | A bottleneck; the expertise is per domain; it duplicates the Knowledge Manager | rejected |

**Separation of roles [PROPOSED]:**

| Role | Who | What it may do |
|---|---|---|
| **Author** | an AI or a human | drafts and revises |
| **Owner** | the context owner (OWNERS) | accountable for currency; requests promotion |
| **Technical validator** | `eks package check` (PD-8), deterministic | passes or fails mechanically checkable facts |
| **Independent reviewer** | a fresh-context reviewer (AI allowed) and/or a peer | judges consistency and fidelity; records findings |
| **Approver** | the Principal or ARB (EKP: reviewed→approved by ARB or Chief Architect) | promotes to `approved` |
| **Consumer** | agents and humans via the briefing | uses it; never changes authority |

**AI as author never makes a package approved without a human act** (EKP §7).

### Q1-C: lifecycle

**[PROPOSED] Reuse the EKP states and roles unchanged.** Package-specific guards:

| State | Package guard (added to the EKP guards) |
|---|---|
| draft | S2 v1 fields present; `authority` ∈ EKP vocabulary (normally `derived` or `provisional`) |
| discovery | at least one governing item with provenance |
| reviewed | PD-8 validator passes at `reviewed_at_commit`; independent review recorded, its findings dispositioned |
| approved | **named context owner in OWNERS**; Principal or ARB approval recorded; open conflicts (e.g. K-1) either decided or **explicitly accepted as carried** by the approver |
| baseline | approved, and consumed by the product's npm script (PD-5) |
| superseded | `superseded_by` names the newer revision or package |
| archived | context retired, or package replaced |

**Revision:** a revision restarts at `reviewed` for the changed items. The status of a revision is the status of its last full guard pass.

**Rejected:** a package-only state machine (DEC-1 P-6 rejected "a separate lifecycle process").

### Q1-D: authority and promotion
- **[PROPOSED] PD-1:** package `authority: derived`. Item authority stays as each source states it; "critical" never confers authority.
- **Promotion** is the EKP `reviewed → approved` transition, by the Principal or ARB.
- **"Authoritative" in conversation means `status: approved | baseline`.** Proposed wording for the briefing notice: "approved package (derived from the sources named; each item's authority is its source's)".
- **Rejected:**
  - `authority: authoritative` for packages (it violates EKP §6 and the S2 consumer contract);
  - promotion by passing lint alone (it would make a mechanical check an authority).

### Q1-E: freshness and validity

| Option | Signal | Problem | Verdict |
|---|---|---|---|
| E1 none (today: "must not assume currency after `reviewed_at_commit`") | — | the consumer cannot see the 13 source changes | insufficient |
| E2 code-path changes since review | `git log reviewed..HEAD -- code_path` | noisy on active code; blind to decision churn (F-Q1-4) | rejected as primary; optional secondary fact |
| **E3 cited-source changes since review** | for each provenance file, has it changed after `reviewed_at_commit`; which items cite it | changed ≠ invalid (a new row elsewhere in the record changes the file) | **[PROPOSED] report, per item** |
| E4 age (days since review) | time | weakly related to validity | rejected |
| E5 refuse when stale | — | would refuse the pilot now, and every active context often; makes staleness an outage | rejected; staleness is a notice |

**[PROPOSED] PD-6:**
- The briefing adds a deterministic **freshness section**: `reviewed_at_commit`, the HEAD, and the cited source files that changed since, mapped to the items citing them.
- **Validity failures that refuse:**
  - `reviewed_at_commit` unknown to the repository (`SOURCE_UNAVAILABLE` or a new reason);
  - provenance that does not resolve at `reviewed_at_commit` (the PD-8 validator's domain).
- **Freshness never upgrades or downgrades authority.**

### Q1-F: traceability
- **Kept from S2 (already strong):** per item `source`, `provenance` (file, line, commit), verbatim `extract` and `label`, `authority` as stated, `status_basis` stated never inferred, `superseded_by` only when recorded; plus `conflicts`, `gaps` and `external_dependencies`.
- **[PROPOSED] PD-8 makes it checkable:** every provenance resolves, and every extract is byte-verbatim in its source at `reviewed_at_commit` (`git show <commit>:<file>`).
- **Not proposed:** structured status or supersession in the decision record. That is Q4, deferred by the Principal, and G-2 stays a gap.
- **Authority, criticality and extraction stay three separate facts** (S2 §2.4).

### Q1-G: consumption contract

| Situation | EKS behaviour today | [PROPOSED] |
|---|---|---|
| no package for the context | `MISSING_PACKAGE` | unchanged |
| two packages for one context | `MALFORMED_PACKAGE` | unchanged (fail closed) |
| missing or invalid `status`/`authority` | `status` must be text; `authority` is not read | **refuse as malformed** when absent or outside the EKP vocabulary |
| package not approved (draft, reviewed, …) | delivered; status text shown | **delivered with a mandatory notice** naming its status and authority |
| source changed after review | not visible | **freshness section** (PD-6) |
| `reviewed_at_commit` unresolvable | not checked | **refuse** (unverifiable) |
| package selection | by hand (`--package`) | **product npm script supplies the set** (`--package-dir pks/packages`) (PD-5) |

- **Manual `--package` remains** for tests, pilots and other products. The product binding makes it unnecessary in normal use.
- **The A′ text** ("`--package` is required") would then need a Principal-approved amendment. It is **not** changed by Q1.

### Q1-H: the Membership transition
See §8.

## 4. Proposed supply architecture

```
PRODUCT (PKS side, product-owned)                          EKS (product-independent)
────────────────────────────────────────────────           ─────────────────────────────────────────
docs/knowledge/_meta/OWNERS  (context owner)
pks/packages/<context>.yaml  (PD-4; status, authority=derived,
                              owner, reviewed_at_commit, S2 v1 items)
package.json "eks:briefing" ── --schema --package-dir ───► briefing CLI (adapter)
                                   --observations              ├─ package_files: read all, parse
                                                               ├─ application: select by context,
"eks:package-check" ──────────────────────────────────────►   │   fail closed (dup / missing / malformed)
                                                               ├─ freshness adapter: git, cited sources (PD-6)
                                                               ├─ package validator (PD-8): provenance and
                                                               │   verbatim extracts at reviewed_at_commit
                                                               └─ notices: status / authority / freshness (PD-7)
```

**Boundaries:**
- The domain stays pure. Git access lives only in adapters, behind a port (`SourceAtCommit` / `ChangedSince`).
- The application decides which notices or refusals apply.
- No new registry or service.
- **Dependency direction unchanged:** PKS → EKS.

## 5. Proposed governance model (summary)
- **States, roles and guards:** EKP, plus the package guards of Q1-C.
- **Roles:** author · owner · technical validator · independent reviewer · approver · consumer (Q1-B).
- **Change trigger:** EP-02 item (6) once adopted. Until then, the owner's duty, plus the freshness section making drift visible.
- **Frozen v1.0 process:** untouched. Nothing here amends it.
- **AI:** may author and review; **never approves.**

## 6. Membership: the blocking facts (for §8)
- **Owner:** "(to assign)".
- **K-1:** unresolved; the critical set depends on it.
- **G-6:** build-gate execution status unknown.
- **G-7:** the decision list is not an exhaustive scan.
- **Source drift:** 13 decision-record commits since review, so new Membership-relevant rows may be missing.

## 7. ADR-level decision proposal

**Title:** PKS package supply for the EKS Engineering Briefing.
**Status:** PROPOSED (for ratification, amendment or rejection).

**Context:** §1, §2.

**Decisions (each separately ratifiable):**
- **PD-1:** packages are `authority: derived`; "approved package" replaces "authoritative package". *Rejected:* `authority: authoritative`.
- **PD-2:** the EKP lifecycle plus the package guards (Q1-C). *Rejected:* a package-specific state machine.
- **PD-3:** a named context owner via EKP OWNERS is required for `approved`; EP-02 item (6) is the trigger once adopted. *Rejected:* Option A alone; a central PKS maintainer.
- **PD-4:** location `pks/packages/<context>.yaml` by an ARB act extending R-101. *Alternative:* `docs/knowledge/portal/packages/`. *Rejected:* `docs/pks/`, domain folders, code folders.
- **PD-5:** the product npm script supplies the package set; EKS gains a product-independent `--package-dir`. *Rejected:* EKS-side discovery of product paths.
- **PD-6:** freshness is reported per cited source; never a refusal by itself; an unresolvable review commit refuses. *Rejected:* a code-path-only rule, an age rule, refusing when stale.
- **PD-7:** status and authority are surfaced as mandatory notices; invalid or missing ones are refused. *Rejected:* refusing non-approved packages.
- **PD-8:** a deterministic package validator. *Rejected:* lint-only promotion.
- **PD-9:** Membership transition per §8, a separate commission.

**Consequences:**
- **Positive:**
  - one governed supply route;
  - reuse of EKP and R-101;
  - every briefing states status, authority and freshness;
  - A′'s manual-package friction removable.
- **Negative:**
  - an ARB act is needed (PD-4);
  - a named owner per context is needed before any package is approved (a human bottleneck by design);
  - three EKS slices (validator, `--package-dir`, freshness) are needed.
- **Neutral:**
  - K-1, Q4 and G-2 remain the Principal's;
  - v2 (cross-context packages, conflict logic) stays deferred.

**Open questions (preserved; §10).**

## 8. Membership transition proposal (requirements only; not authorised)

**Prerequisites:** PD-1 … PD-4 ratified; the PD-8 validator available.

| # | Requirement | Evidence that satisfies it |
|---|---|---|
| M-1 | **A Membership owner is named in OWNERS** | an OWNERS change by the Principal |
| M-2 | **K-1 is decided, or explicitly carried** by the approver (its effect on the critical set is stated) | a Principal decision record entry |
| M-3 | **Re-scan the decision record at the current HEAD** for Membership-relevant rows after D-413 (13 commits of drift; G-7) | a revised decision list with an exclusion basis for each row not taken |
| M-4 | **Re-verify every provenance and extract** at the new `reviewed_at_commit` | PD-8 validator passes |
| M-5 | **Re-state G-6** (build-gate execution) from current evidence | gap updated or closed with evidence |
| M-6 | **Set `authority: derived`, the owner and the status fields** per PD-1 and PD-3; move to the PD-4 location | file diff |
| M-7 | **Independent fresh-context review**, findings dispositioned | review report |
| M-8 | **Principal or ARB approval** (`reviewed → approved`) | an approval act |
| M-9 | **Product binding:** the npm script supplies the package | `package.json` diff, test |

**Until M-8, the pilot stays a non-authoritative validation fixture,** delivered with its notice.

## 9. Risk register

| # | Risk | Likelihood / impact | Mitigation | Residual |
|---|---|---|---|---|
| RQ-1 | **No owners get assigned**, so no package is ever approved | high / high | PD-3 makes the gap visible; owner assignment is the first M-item | a human dependency by design |
| RQ-2 | **"Approved" read as "authoritative"** by agents | medium / high | PD-1 notice wording; S2 consumer contract; A′ "critical is not authority" | interpretation not observable (L1) |
| RQ-3 | **Freshness noise** (the decision record changes for unrelated rows) | high / low | per-item mapping; a notice, not a refusal | some alarm fatigue |
| RQ-4 | **Packages drift silently** once approved | medium / high | PD-6 visible drift; EP-02 item (6) once adopted; owner duty | item (6) not operational yet |
| RQ-5 | **The ARB does not extend R-101** | medium / medium | A2 fallback (portal) with lint changes | naming overload (F-Q1-5) |
| RQ-6 | **The validator gives false confidence** (verbatim ≠ correct selection) | medium / medium | it is the technical role only; review and approval stay human-judged | — |
| RQ-7 | **K-1 stays unresolved** and blocks Membership approval | medium / medium | "explicitly carried" path (M-2) | the critical set stays conditional |
| RQ-8 | **A parallel governance system emerges** | low / high | reuse of EKP, OWNERS and R-101; no new registry; the reviewer is asked to test this | — |
| RQ-9 | **Scope creep into v2** (cross-context packages, conflict resolution) | medium / medium | explicitly deferred | — |

**Assumptions:**
- the EKP lifecycle and OWNERS remain governing;
- the R-101 direction (PKS → EKS) holds;
- git history is available to EKS adapters.

## 10. Open questions (genuinely the Principal's)
1. **PD-4:** `pks/packages/` (needs an ARB act) or `docs/knowledge/portal/packages/` (needs lint changes)?
2. **Who is the Membership owner** (OWNERS)?
3. **K-1:** decide, or accept as carried for the first approval?
4. **Should `approved` require a human reviewer** in addition to a fresh-context AI review, or is AI review plus human approval sufficient?
5. **Should EP-02 item (6) be adopted now,** as the operating change trigger (it is a process-document change under its own governance)?
6. **After PD-5, should A′ be amended** to drop "`--package` is required"? (A separate CLAUDE.md decision.)

## 11. Proposed implementation sequence after ratification (not authorised; each slice test-first)
1. **ARB act for PD-4** (documentation).
2. **EKS:** status and authority validation and notices (PD-7). RED → GREEN; guide 01 and 02.
3. **EKS:** package validator `eks package check` (PD-8), with a git port and adapter. RED → GREEN; a new guide.
4. **EKS:** `--package-dir`, plus the product npm script (PD-5). RED → GREEN; guide 02 and 04; administrator instructions.
5. **EKS:** freshness section (PD-6). RED → GREEN.
6. **Membership transition** per §8 (a PKS commission).
7. **A′ amendment** (CLAUDE.md, a separate approval).

## 12. Relation to the LCOM4 gap
- The Principal's standing concern: LCOM4 is implemented but its measurement is not usable.
- EKS-86 plans to deliver LCOM4 through the briefing.
- That needs:
  1. a canonical LCOM4 decision;
  2. a governed place for the product's measurement and its thresholds per context, which is the package supply of this proposal (or a sibling PKS input of the same kind).
- **Q1 is therefore upstream of EKS-86.** It does not itself make LCOM4 usable.

## 13. Independent review commission (bounded, read-only)

A fresh-context reviewer, **read-only**, must:
- verify every [VERIFIED] fact against the cited sources;
- challenge PD-1 … PD-9 for coherence, reuse versus parallel governance, authority and ownership, lifecycle completeness, freshness assumptions, traceability, fail-closed behaviour, unnecessary complexity, and the bounding of the Membership transition;
- record findings by severity (BLOCKER/MAJOR/MINOR/NIT).

**The reviewer must not change the repository.**
