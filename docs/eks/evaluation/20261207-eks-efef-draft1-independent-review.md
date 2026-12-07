# EFEF commission Draft 1 — independent review (recorded verbatim)

| | |
|---|---|
| **Reviewer** | a fresh subagent launched by the EKS session (the curator) at the Principal's direction, 2026-12-07; prompt `docs/eks/evaluation/20261207-1500-eks-efef-draft1-reviewer-prompt.md` (`87517c347`). Not institutionally independent of the curator (disclosed in the prompt and in the report, H-1). |
| **Recorded by** | the EKS session, verbatim, unedited. sha256 of the report text below: `598a1da90401dd020840d4487a816b67d8bd131e7e1d5a318b8efab4927f2f57`. |
| **Verdict** | RETURN FOR REVISION (the reviewer's). Recording grants nothing; the Principal decides. |

---

# Independent review: EFEF Architecture Design Commission, Draft 1

**Input:** `docs/eks/architecture/brainstorming/20261207_1540_eks_architecture_metrics_prompt.md` (untracked). sha256 `f5b3d720db579418a9558a504ea0f17deff1743a6a96396e206489170853e121`. I checked the hash at the start and the end, and it matches both times.
**Repository state:** HEAD was `87517c347` when I started and `f49c74cfa` when I finished. Other sessions made two docs-only commits in between. [F] `git diff --stat 87517c347 HEAD -- app tests deptrac.yaml scripts` is empty, and `git status --short app/ tests/Architecture/baselines deptrac.yaml` is clean, so every code fact below holds at both commits.
**Method:** I used read-only git, grep, PHP and Python reads. I wrote my own nikic/php-parser script (NameResolver; edges taken from FullyQualified and use names; Tarjan strongly-connected components). It lives only in the scratchpad: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad/efefreview/graph.php`. My step-3 findings were written down before step 4 in `…/scratchpad/efefreview/step3-own-findings.txt` in the same folder. I ran `scripts/doc-placement.php` and `npm run engineering-path:classify` read-only. I created, edited and committed nothing in the repository.
**Disclosure on reading order [F]:** the curator's observations are printed inside the prompt file. So I saw them at my first read, before step 2, not at step 4. I could not avoid this given how the file is built. See H.

---

## (1) Verdict

**RETURN FOR REVISION.**

The direction is sound: evidence, not judgement; tools measure, PKS rules, the Principal decides. The corrections are small in wording but large in substance:

- The commission misses existing **accepted** product knowledge that already covers its validation case.
- It misses an existing **parked commission** on the same subject.
- Several §2 premises are wrong or stale.
- It does not address the methodology freeze.
- Its Gate 1 has no reviewable output form.

## (2) Findings A–H, ranked by severity

### CRITICAL

**B-1. The PublicDigit validation case (D7) is already decided in accepted product knowledge, and the commission does not know it.**
- [F] `tests/Architecture/ArchitectureRatchetTest.php` rule **A-3**: "a context imports nothing of another context except the PUBLISHED LANGUAGE … and Shared". The rule comes from `docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md`, whose status is "**ACCEPTED by the Principal DDD review of 2026-11-13**".
- [F] Every Domain/Application edge in the Committee ⇄ Membership cycle that is not published language is listed individually in `tests/Architecture/baselines/architecture-ratchet.json`:
  - `A-3|…/Committee/Application/ReadModel/CommitteeMembershipReadModelAdapter.php|…\Membership\Domain\ValueObjects\CommitteeId`, class "misplaced ownership", remediation "relocation is its own ticket (R-2)";
  - `A-3|…/Membership/Application/Committee/DTOs/CommitteeDashboardDTO.php|…\Committee\Application\ReadModel\CommitteeMemberView`;
  - `A-3|…/Membership/Application/Committee/GetCommitteeDashboard.php|…\Committee\Application\ReadModel\CommitteeMembershipReadModelAdapter`;
  - plus the Infrastructure entries.
- [F] The fourth edge, `Membership\Domain\Member\MemberId`, is published language (`tests/Architecture/baselines/published-language.json:7`; baseline Ruling 2).
- [F] The hexagonal baseline §11 already records "`Committee` (4 files, a read model) … **an ownership finding** … See §5, R-2". §12 lists **R-2** (Governance–Membership) as a remediation priority, with R-2's "smallest correct response" in §5.
- [I] D7 items 5–7 (ownership, public vs internal, "is any accepted PKS rule violated") are therefore already answered: yes, A-3 is violated; the violations are known, frozen in a shrink-only baseline, classified, and assigned to R-2.
- [I] D7 as written would re-derive accepted knowledge. That is the "second" artefact ES-005.4 forbids, and a sign that the design session would not find its own product rules.

**B-2. Canonical discovery misses a parked commission on the same question.**
- [F] `docs/knowledgeos/KnowledgeOS_Research_Backlog.md:61` holds the "**Engineering Assessment Commission**": "decision-ready · Model: UNKNOWN — deliberately". Its trigger is "operational evidence that assessment-class decisions recur without evidence". Its questions are "what observations collected? · how synthesized into assessments? · which earn recommendations? · which require the DA? · which stay informational?". Its known collisions are "PGP-01 — assessment as ONE capability violates one-capability-one-invariant; 'CAP-007 CBO Validation' REFUSED (… a metric is not an invariant)".
- [F] `docs/knowledgeos/KnowledgeOS_Deferred_Architecture_Register.md:36` lists it as **PARKED** ("its recorded trigger (not fired)").
- [F] The spike plans `docs/plans/20260803-2130-static-engineering-metrics-spike-plan.md` and `docs/plans/20260804-1200-recommendation-engine-v1-spike-plan.md` explicitly kept their scope out of that commission's ground.
- [I] EFEF is, in substance, that commission plus evidence delivery. The commission must either fire, extend or supersede the parked one, with the trigger shown to have fired. It must not open a parallel line. The PGP-01 / CAP-007 precedents bear directly on D1's question of capability vs component.

### HIGH

**B-3. The title and deliverables presuppose a new framework, in tension with §11.**
- [F] The title is "EKS Engineering Fitness and Evidence Framework (EFEF)". D1 asks for "a conceptual architecture for EFEF". EFEF-03 asks for "Components". §11 says "Do not create a framework merely to organise a collection of metrics … Prefer existing mechanisms."
- [F] A finding → decision → rationale → outcome → assessment lifecycle already exists:
  - code: `scripts/observations/recommendation-observer.php`, `recommendation-decide.php`, `outcome-record.php`, `assess.php`, `AssessmentService.php`, `dashboard-renderer.php`;
  - rules as data: `scripts/observations/recommendation-rules.yaml`, rules R1–R5, "Every recommendation is ADVISORY";
  - records: `engineering/verification/observations/*.jsonl`;
  - guides: `developer_guide/engineering_observations/00_index.md` to `11_…`.
- [I] D1 must start by assessing and extending this lifecycle and the parked commission (B-2). A new name and capability should be allowed only on a documented insufficiency.

**B-4. The existing composite score and thresholds are not acknowledged.**
- [F] `scripts/metrics/metrics-config.yaml` already defines a weighted risk score (`cbo: 0.4, wmc: 0.4, instability: 0.2`) and per-stereotype CBO bands. `recommendation-rules.yaml` holds an LCOM4 threshold of 20. These are product thresholds held in scripts, not in PKS.
- [I] D2's "do not create a composite score" and §3.2's "PKS owns product-specific metric thresholds" both meet existing reality that the commission never names. D5 should be told to inventory these and not to move them (§7 already forbids changing thresholds).

**C-1. Several §2 inputs are inaccurate or stale.** All checked by me at the commits above.

| §2 item | Status | Evidence |
|---|---|---|
| 1 "72 architecture tests" | **Imprecise** | [F] `tests/Architecture` has 72 top-level entries: 67 `*Test.php` files and 5 directories (`baselines`, `Election`, `GovernanceRuntime`, `Messaging`, `Support`). Recursively there are 77 `*Test.php` files (`git ls-files tests/Architecture \| grep -c 'Test.php$'`). |
| 2 "Layer rules cover only some contexts" | **Half true** | [F] deptrac covers 3 of 15 `app/Contexts` directories plus Shared (`deptrac.yaml` paths and layers). [F] The ratchet's A-1/A-2 layer-purity rules and A-3 apply across `app/Contexts`: the baseline contains Geography, Membership, Elections and Committee entries. |
| 3 "No parsed cycle check" | **Accurate** | [F] There is no dependency-cycle test. The `cycle` hits in `GovernanceDomainPurityTest.php:374–513` concern a builder's runtime cycle detection. [F] The ratchet scanner strips comments with `token_get_all` and then uses regex (`tests/Architecture/Support/ArchitectureRatchet.php:155,173,178`); it is not a full parser. [I] A-3 still makes every non-published cross-context edge visible, and so makes cycles visible indirectly. |
| 4–5 "Text scan, not confirmed by parser" | **Stale** | [F] My parser, Domain+Application: exactly one cross-context SCC, `{Membership, Committee}`, with the four edges listed in B-1. [F] My parser, all layers: one SCC of six contexts `{Organisation, Governance, Platform, Geography, Membership, Committee}`. Both observations are now **parser-confirmed**. |
| 6 "Very few recent CBO/LCOM4 observations" | **Understated** | [F] `trend.jsonl` has 3 records, all `2026-08-03`, across 2 commits (`c3409d69f`, `f2ac054c8`). `lcom4.jsonl` has 2 records, both `2026-08-03`, at commit `55a31cdd5`. There are **none** since August. |
| 7 "Weak finding → decision → outcome conversion" | **Accurate** | [F] 10 recommendations, all `2026-08-04T00:01:27`. `decisions.jsonl` has 2 decision and 2 rationale records, all for **one** recommendation (`REC-eaf245474a`). 1 outcome. 1 assessment `INCONCLUSIVE` ("only 1 commits since decision (min 3)"). No lifecycle record after 2026-08-04. [F] 3 test-presence records have `production_without_tests: true` (2026-08-04 ×2, 2026-11-19), but no R2 recommendation exists. [H] The observer has not run since 2026-08-04. |
| 8 "`test-presence.jsonl` has a large volume of repeated records" | **Wrong in kind** | [F] 2155 records and 2155 distinct commits, so no record repeats. 2091 (97.0%) report zero production and zero test changes. [F] `git diff --stat` shows **2097 of the lines are uncommitted working-tree additions**; a record is appended as commits land (one was added during this review, commit `f49c74cfa`). [I] The issue is low signal density and uncommitted evidence, not repetition. |

**D-1. The methodology freeze is not addressed.**
- [F] `.claude/CLAUDE.md`: "THE METHODOLOGY IS FROZEN (2026-08-01). No protocol refinement · no review-model evolution · no documentation-architecture evolution · no KnowledgeOS proposals — unless PublicDigit implementation exposes a genuine deficiency."
- [F] Earlier EKS changes carried explicit "Principal exception to the methodology freeze" labels (EKS-77, 85, 117).
- [F] The EKS precedent: "No new frameworks, standards, registries, tooling or enforcement unless evidence demands them; the methodology freeze (R-38) stands" (`docs/eks/architecture/brainstorming/20261127-1515-review-request-eks-73-run-1-to-principal-ddd-architect.md:97`). Also "The methodology freeze excludes KnowledgeOS proposals" (`docs/eks/evaluation/20261201-0632-…-assessment.md:26`).
- [F] The commission contains no occurrence of "freeze".
- [I] A new EKS capability with a taxonomy, contract and evaluation model is a KnowledgeOS-family proposal. It needs a recorded Principal exception, or a showing that the "genuine deficiency" condition is met. On the evidence now available that showing is weak: the one verified PublicDigit observation is already governed (B-1).

**E-1. Gate 1 has no stable, reviewable output.**
- [F] §8 says "Do not create commits" and forbids modifying "any other repository files". §8 also says `fitness-evidence/` "is a proposed destination, not permission to write there now". §9 Gate 2 then requires a fresh reviewer to examine "the design".
- [I] Nine deliverables returned as chat text cannot be pinned, hashed in place, diffed or cited by path.
- [F] §8 also forbids session-log updates, while `.claude/CLAUDE.md` "End of Commission" requires a session log. The commission does not resolve this conflict.

### MEDIUM

**D-2. G-3 sequencing is explicit for D6 but leaks through D2, D8 and D9.**
- [F] D6 correctly forbids any change to the briefing contract, DEC-1 or package before the G-3 ADR. The G-3 record §1 Q1 says "**An ADR first**, before any test or code".
- [I] D9 pilot steps 4–5 ("EKS identifies the applicable rule and task context … delivers the evidence") are briefing behaviour. The pilot cannot run before the G-3 ADR, and D9 does not say so.
- [I] D2 family 7 ("Knowledge-delivery fitness") and D8 ("relevance to the engineering task") overlap G-3's per-task R/A/P/M measurement (record §1 "Measurement" and §5.5). "Keep G-3 intact" stops revision but not a parallel second definition.
- [F] G-3 Draft 4 is under review (`docs/eks/evaluation/20261207-1500-eks-118-g3-draft4-reviewer-prompt.md` exists).

**E-2. Documentation placement conflicts with the resolver.**
- [F] `php scripts/doc-placement.php --list` gives the domains `publicdigit`, `knowledgeos`, `pks`; there is no `eks`.
- [F] `--scope=product-specific --domain=eks` exits 1 ("unknown domain 'eks'").
- [F] `--scope=cross-product --maturity=research` exits 2: "PENDING — placement unruled (rule: cross-product-research, ref: ADR:OQ-2)".
- [I] `docs/eks/architecture/fitness-evidence/` is a new, unruled folder. The rule is "record PENDING and escalate; invent no folder".
- [F] The classifier rates a file there R0 (`docs/**`). That tier concerns risk, not placement.

**E-3. The non-authorisations have gaps on evidence-producing side effects.**
- [F] Running the existing producers writes into the repository unless redirected:
  - `recommendation-observer.php` appends to `recommendations.jsonl`;
  - `dashboard-renderer.php` overwrites `DASHBOARD.md`;
  - `outcome-record.php` and `assess.php` append;
  - all of them honour an `OBS_DIR` override.
- [F] Commits append to `test-presence.jsonl`.
- [I] §7 does not say "run producers only with outputs outside the repository (`OBS_DIR`, scratch)". A D7 or D9 reproduction could pollute evidence streams. §7 also omits "no edits to backlog items" (only §8 says "tickets").

**F-1. Proportionality.**
- [I] Nine investigations and nine deliverables rest on one book review, one cycle that is already governed (B-1), dangling references that are already baselined (§3 below), and one stale lifecycle. ES-006.1 forbids promotion from one occurrence.
- Smallest scope that still answers the research question ("how can EKS provide trustworthy … evidence while execution stays in tools and authority in PKS"):
  1. **D1-reduced:** assess `scripts/observations/` and the parked Engineering Assessment Commission against the research question; list gaps; decide whether the parked trigger has fired.
  2. **D3-reduced:** an evidence contract written as an **extension** of the existing record shapes. [F] `lcom4.jsonl` keys `ts, commit, collector, target, observations`; `trend.jsonl` keys `ts, commit, …`. The gap is mainly tool version, repository identity and limitations.
  3. **D7-reduced:** a desk reconciliation of the parsed graph against `architecture-ratchet.json`, `published-language.json` and hexagonal baseline §11/§12 R-2, plus a short validation note.
  4. **D9-reduced:** one metric family, A-3 cross-context dependencies. The accepted rule, the producer, the revision and the recorded decision (R-2) all exist already, so the pilot can demonstrate steps 1–3 and 6–8 now. Steps 4–5 wait for the G-3 ADR.
- [R] Defer D2, D4, D5 (beyond the threshold inventory), D6 and D8 until after G-3. That means 3 deliverables, not 9: report with ownership model and open-decision register, validation note, pilot proposal.

**G-1. Measurement (D8) is under-specified.**
- [I] D8 asks for units and definitions "where statistical evaluation is proposed", which is acceptable for a design brief. It names no unit for the metrics it lists ("useful findings", "relevance").
- [R] Fix the units in advance:
  - unit = **finding (recommendation id)** for conversion and effectiveness;
  - unit = **task** for delivery relevance, by reference to G-3's R/A/P/M and its sign-test rule, not redefined.
- [F] The existing base is n = 1 decided finding, so the commission should require "descriptive only" for decision effectiveness.
- [I] On Goodhart: the ratchet's ceiling and occurrence total (`ArchitectureRatchetTest.php`, `OCCURRENCE_CEILING = 286`) and the `FALSE_POSITIVE` reason code (`recommendation-decide.php`) are existing anti-suppression mechanisms D8 should consume.
- [F] D8 explicitly leaves G-3's sign-test protocol and definitions intact. Its wording is adequate on that point.

### LOW

**A-1. Purpose and fit.**
- [I] The research question is well-posed, and §3 separates the four concerns cleanly at the conceptual level.
- Gap [I]: "PKS" is treated as a rule store. [F] Product architecture rules actually live in `docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md`, the ratchet baselines and decision rows. The only EKS package is the non-authoritative Membership pilot draft, whose curation is "not authorised" (G-3 record header and §5.4).
- [Q] For D5/D9: what counts as "a product rule in PKS" today?

**A-2. Commission boundary.**
- [F] The file wraps the commission in conversational text ("I recommend commissioning…", "How I recommend proceeding"). The hash covers both.
- [R] Store the commission text alone.

**H-1. Independence.**
- [F] The prompt file header discloses that the curator wrote the research finding (`115857931`) and launched this reviewer, and that the reviewer "is not institutionally independent".
- [F] The commission says "Independent reviewer: A fresh session appointed by the Principal" and "Research and design lead: Claude Code". It does not say which session, and it does not disclose that the likely lead wrote the finding, the backlog items and this review prompt.
- [F] The curator's observations sit inside the prompt file, so the step-4 isolation was by instruction only. I saw them at my first read. I share a model family with the curator.
- [I] Mitigation is partial. My step-3 notes go beyond the curator's observations in several material ways: B-1, B-2, B-4, C-1 item 8, D-2 on D9, E-3. They contradict a premise of the finding and of PBDIGIT-441 (§3 below). That is some evidence against anchoring, not proof.
- [I] The finding's own premise error (B-1) shows the concrete risk if the same session leads the design.
- [R]
  - Name the design lead.
  - If it is the curator, require a Gate 2 reviewer opened by the Principal, with a prompt not written by the curator (E-8 recommendation 2: `20261204-eks-118-e8-independent-review.md:285`).
  - Keep curator observations in a separate file the reviewer opens only at step 4.

## (3) Disagreements with the research finding (`115857931`), PBDIGIT-441/442 (`2e6728550`) and the curator's observations

**Research finding**
1. **§3 bullet 1, "no accepted PKS rule forbids it today" — disagree [F].** A-3 forbids it. The rule is accepted (baseline 2026-11-13). The edges are baselined A-3 violations with remediation R-2 (B-1).
2. **§4 correction 2, "no shrink-only baseline yet: a baseline must not turn an unreviewed condition into an accepted exception" — the premise is factually overtaken [F].** These edges have been in the shrink-only ratchet baseline since the 2026-11-13 acceptance. Each is individually classified. That classification is *recorded* debt with remediation, not an accepted exception.
3. **F4, "`decisions.jsonl` (2 decided)" — imprecise [F].** There are 2 decision records for 1 recommendation (`REC-eaf245474a`). 1 of 10 was decided.
4. **F6, "text match, not parsed" — now superseded [F].** My parser confirms the same six-context SCC.
5. **F7 — agree on the facts.** I count 3 TenantAuth files in Domain+Application and 4 in all layers (`EloquentTenantUserRepository.php`), plus 1 Subscription file. **But [F]** all five are already in the ratchet baseline as class `"artefact (dangling)"`, with reason "imports a context that does not exist in app/Contexts" and remediation "delete the dead code path when touched".
6. **Agree:** F1, F2, F3, §3 bullets 2–4, and §5.1–5.3 (no new framework name; sequence after G-3; ES-006.1). **But** §5.1's canonical discovery is incomplete: it omits the parked Engineering Assessment Commission (B-2).

**PBDIGIT-441**
- [F] It states "No accepted rule forbids it today". That is incorrect (B-1).
- [I] Its questions 1, 2 and 4 are largely answered by hexagonal baseline §11 and §12 R-2 and by the baseline entry classes. The item should point to R-2, the Governance–Membership remediation, rather than stand as a new investigation.

**PBDIGIT-442**
- [I] It duplicates the existing baselined remediation ("delete the dead code path when touched"). Its open runtime question (live vs dead path) remains legitimate.
- [F] It lists `EloquentTenantUserRepository.php` as a referrer to the classes. In fact that file itself imports `App\Contexts\TenantAuth\…\TenantUser` (baseline entry).

**Curator's observations**
1. Obs 1, assess and extend `scripts/observations/` first — **agree**. **Add:** the parked Engineering Assessment Commission, PGP-01, CAP-007, and the existing composite score.
2. Obs 2, §2 items 4–5 out of date — **agree**. **Disagree** on the implied novelty: both the cycle and the dangling references are already recorded in the accepted baseline and ratchet. Also, the six-context cycle is now parser-confirmed, not only text-matched.
3. Obs 3, D7 should feed PBDIGIT-441, not duplicate it — **partly agree**. Both D7 and PBDIGIT-441 should be anchored to R-2, and PBDIGIT-441's premise needs correction.
4. Obs 4 and obs 5 — **agree** (E-1, D-1). **Add** the conflict between session logs and §8.
5. Obs 6, run after G-3 or reduce to D1, D3, D7, D9 — **agree on the sequencing**. **Refine the scope:** D7 becomes a desk reconciliation; D3 becomes an extension of existing record shapes; the D9 pilot uses A-3, and its delivery steps wait for the G-3 ADR.

## (4) Exact minimal corrections

1. **Title and §1/D1:** replace "Framework (EFEF)" with "evidence capability study". Add to D1: "Start from and assess `scripts/observations/` (lifecycle, rules as data, records, `developer_guide/engineering_observations/`) and the PARKED Engineering Assessment Commission (`docs/knowledgeos/KnowledgeOS_Research_Backlog.md:61`; `KnowledgeOS_Deferred_Architecture_Register.md:36`, incl. PGP-01 and CAP-007). State whether its trigger has fired. Propose anything new only against a documented insufficiency (ES-005.4)."
2. **§2:** replace items 1, 4, 5, 6 and 8 with the verified facts in C-1. Add: "Ratchet A-3 (accepted hexagonal baseline, 2026-11-13) already lists every non-published Committee ⇄ Membership edge and the five dangling TenantAuth/Subscription references in `tests/Architecture/baselines/architecture-ratchet.json`; hexagonal baseline §11 and §12 R-2 assign remediation."
3. **D7:** replace items 1–8 with: "Reconcile the parsed dependency graph with `architecture-ratchet.json`, `published-language.json` and hexagonal baseline §11/R-2. Report any edge that is neither published, baselined nor assigned. Refer findings to R-2 and the existing PBDIGIT-441/442. Do not create new items."
4. **D2/D5:** add "Inventory the existing thresholds and the composite risk score (`scripts/metrics/metrics-config.yaml`, `scripts/observations/recommendation-rules.yaml`, ratchet ceilings). Do not move or change them."
5. **D2 family 7 and D8:** add "Knowledge-delivery fitness is measured only by reference to G-3's R/A/P/M and sign-test rule. No second definition." Also add "Units fixed in advance: finding id (decision effectiveness), task (delivery). Descriptive only below the G-3 threshold."
6. **D9:** add "Steps 4–5 (task-conditioned delivery) depend on the accepted G-3 ADR and are excluded until then. At most one family; candidate: A-3 cross-context dependencies."
7. **New §0 Governance:** add "Requires a recorded Principal exception to the methodology freeze (R-38), stating the deficiency that justifies it."
8. **§7:** add these non-authorisations:
   - "running observation producers with outputs inside the repository (use `OBS_DIR` or scratch)";
   - "editing backlog items";
   - "creating new documentation folders".
9. **§8:** replace the destination paragraph with "Placement: `doc-placement.php --scope=cross-product --maturity=research` returns PENDING (ADR:OQ-2). Record PENDING; the Principal names the location." Replace "Do not create commits" with the grant in §5 item 4 below. Resolve the session-log conflict either way.
10. **§9 and header:** name the design lead. Require the Gate 2 reviewer to be opened by the Principal with a prompt not written by the design lead. Disclose the lead's authorship of the finding and backlog items.
11. **§5:** cut to three deliverables (§2 F-1), or mark EFEF-04 to EFEF-06 as deferred until after G-3.
12. **File hygiene:** store the commission text without the conversational wrapper.

## (5) Decisions the Principal must take before authorisation

1. **Freeze exception:** grant a recorded exception to R-38 for this study, or decline. If granting, decide whether the parked Engineering Assessment Commission's trigger is judged fired, and whether this commission supersedes or extends it.
2. **Scope:** the full set D1–D9, or the reduced set (D1-reduced, D3-reduced, D7 reconciliation, D9 with A-3 only).
3. **Sequencing with G-3:** start after the G-3 ADR is accepted (recommended), or run now with D6, D9 steps 4–5 and family 7 excluded.
4. **Write permission (minimal):**
   - permission to write the deliverables (3, or 9) as files at **one location the Principal names**, because placement is PENDING (ADR:OQ-2);
   - a docs-only commit per gate, with its label decided by the Principal (an EKS id, or "no story applies");
   - one session-log line per session;
   - nothing else.
5. **Design lead and independence:** who leads (the curator authored the finding and the backlog items); who opens and briefs the Gate 2 reviewer.
6. **PBDIGIT-441/442 premise:** whether to correct PBDIGIT-441's "no accepted rule forbids it" statement and link both items to R-2 and the ratchet entries. This is outside this commission; the commission must not do it.
7. **Committed evidence:** whether the 2097 uncommitted `test-presence.jsonl` lines are evidence to keep. This affects any D3/D8 baseline.

## (6) Readiness

**Draft 1 as it stands is not ready.**

With corrections 1–3 and 7–10 applied (the governance, canonical-discovery, D7 and gate items), plus the Principal's decisions 1, 3, 4 and 5, it would be **ready for the Principal's authorisation decision**. Corrections 4–6, 11 and 12 are strongly recommended but not blocking.

Readiness for a decision is not authorisation. Nothing in this review authorises the study, any write, or any PBDIGIT-441/442 work.
