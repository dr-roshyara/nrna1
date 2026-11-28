# EKS Q1: PKS package supply: discovery, options and ADR-level decision proposal

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · REVISION 2 · NOT RATIFIED.** Narrow revision after the independent review (RETURN FOR REVISION; `20261127-2359-eks-99-q1-independent-review.md`), on the "Principal DDD Architect Commission — EKS-99 Q1 Narrow Revision" (2026-11-28). Proposal only: **no implementation, no package promotion, no change to the pilot, the Membership sources, the briefing engine, the classifier, the hook or the bindings** |
| **Revision history** | **2** (2026-11-28): QF-1 … QF-9, QF-11 and QF-13 resolved; QF-10, QF-12, QF-14, QF-15, QF-16 also addressed (§0). **1** (2026-11-27): the reviewed text, commit `3d14ccce1`; it stays readable there |
| **Prepared by** | Claude Code (Opus 5.5): analyst, **not decision-maker**, and **not independent** of the EKS work |
| **Placement** | **PENDING.** `php scripts/doc-placement.php --scope=cross-product --maturity=research` → exit 2 ("placement unruled", ADR:OQ-2), rechecked at the revision baseline. It stays beside the other EKS proposals, following their convention |
| **Evidence labels** | **[VERIFIED]** read or run at the stated commit · **[INFERRED]** a conclusion from verified facts · **[PROPOSED]** a recommendation or proposed decision, for the Principal |
| **Baselines** | Revision 1: `80d996e01`. **Revision 2: `fe1ad7db5`** (2026-11-28); every count below is at this commit unless stated |

## 0. Revision 2: what changed and why (traceability)

| Finding | Sev | What revision 2 changes | Where |
|---|---|---|---|
| **QF-1** | MAJOR | The Constitution's own placement of Knowledge Packages (`Knowledge-Constitution.md:87`) and the approved `portal/packages/README.md` are now evidence. The A1/A2 analysis is redone on them; A1 now states that it needs a Constitution amendment or a distinct name | §2.1 rows E-3, E-4; §3 Q1-A; PD-4 |
| **QF-2** | MAJOR | A2's cost is corrected. Lint reads only `knowledge_id` and `includes`, so extra fields are ignored; this is accepted deviation M-7, now cited. Both locations are stated to give no EKP lifecycle gate for YAML manifests | §2.1 E-5; Q1-A |
| **QF-3** | MAJOR | F-Q1-6 is withdrawn. R-101 is cited as an ownership and input-supply boundary, not a placement rule (§5). A1 is re-argued on R-37's burden of proof | §2.2; Q1-A |
| **QF-4** | MAJOR | PD-7 is rebuilt on six separate dimensions. The only new refusal is an approval that is claimed but cannot be verified. The pilot keeps working, with notices only | PD-7; Q1-G |
| **QF-5** | MAJOR | PD-6 is rebuilt:<br>• it covers every kind of source;<br>• it separates three signals: a file changed (information), an extract no longer verbatim at HEAD (warning), a source missing (warning);<br>• it reports per source file, not per item;<br>• it never refuses at briefing time;<br>• history edge cases are specified;<br>• it states what freshness cannot detect.<br>It is presented as a narrow pull-forward of DEC-1's deferred v2 item, with a smaller alternative | PD-6; Q1-E; E-12 |
| **QF-6** | MAJOR | PD-1's grounds move to S2 §2.1/§2.4; the overstated EKP §6 argument is dropped. Five terms are defined. There is a generated → (human review) → derived transition. Package authority describes the index only | PD-1; Q1-D |
| **QF-7** | MAJOR | The supplied set is separated from the stored set. Revisions, supersession and archive stay outside the supplied set, so the consumer needs no change. A future, separately authorised, context-scoped fail-closed rule is stated as an implementation dependency (ID-6) | PD-2; new PD-11; Q1-G |
| **QF-8** | MAJOR | New PD-10. An approval reference names an act in an existing governing record and binds it to the package content by a digest. The validator verifies it. A claimed but unverified approval is refused | PD-10 |
| **QF-9** | MAJOR | Vocabularies and the set of "approved" statuses become product inputs passed by the npm script. EKS hard-codes none | PD-7; PD-8; PD-12 |
| **QF-10** | MINOR | The A′ amendment is atomic with the product supply binding (M-11) | §8; §11 |
| **QF-11** | MAJOR | §8 is rewritten:<br>• full-record re-scan (now D-1 … D-441, including D-438 … D-441) and all authoritative sources;<br>• the performer is named;<br>• prerequisites are complete;<br>• K-1 may be carried only under a dual-reading rule;<br>• the pilot is never edited | §8 |
| **QF-12** | MINOR | Conformed: `approved` needs a **human** peer reviewer (OWNERS l.33, l.46). An AI review is additional, never a substitute. Former open question 4 is removed | Q1-B; §10 |
| **QF-13** | MINOR | §12 is rewritten: EKS-86 is blocked on D-S3-4, not on Q1 | §12 |
| **QF-14** | MINOR | Seven risks added (RQ-10 … RQ-16) | §9 |
| **QF-15** | MINOR | OWNERS is the single source of the owner. The package's `owner` field is advisory and checked at approval | PD-3 |
| **QF-16** | NIT | Clarified:<br>• the `<product>` segment;<br>• `statuses.yaml` governs (not lifecycle.md's `idea`/`research`);<br>• S2 was accepted with conditions;<br>• what `reviewed_at_commit` means | §2.1; PD-6 |

**The author's disagreements with the review:** none. **Not addressed:** none of the review's findings is left open. The review's §6 (D), de facto authority, is reduced but not eliminated (RQ-2, RQ-16).

## 1. Executive summary

**The problem [VERIFIED]:**
- EKS can brief an agent only from a knowledge package named by hand.
- Exactly one package exists: the Membership pilot. It is non-authoritative, has no named owner, and its main source has moved on (15 commits; rows D-426 … D-441 added since its review).
- Every other context is refused (`MISSING_PACKAGE`).
- The briefing works; the **supply** of governed knowledge does not.

**Reuse is available.** The EKP lifecycle and vocabularies, OWNERS, the Constitution's Knowledge Packages, the S2 contract and the R-101 input-supply boundary already govern most of what Q1 needs. **Q1 connects them and invents little.**

**Accepted principles vs proposed decisions.** The review accepted five principles "in principle" (§10 of the review). They are **not ratified** until the Principal says so.

| Principle (the review's acceptance in principle) | Proposed decisions that make it concrete |
|---|---|
| P-A: a package is never a source of authority; each item's authority is its source's | PD-1, PD-10 |
| P-B: reuse the EKP lifecycle and OWNERS | PD-2, PD-3, PD-11 |
| P-C: the product supplies packages to a product-independent EKS | PD-5, PD-12 |
| P-D: a deterministic validator | PD-8 |
| P-E: Membership is a separate commission | PD-9 |
| — | PD-4 (location: the Principal's choice), PD-6 (freshness), PD-7 (status and delivery) |

**Proposed decisions [PROPOSED]** (each separately ratifiable; detailed in §3 and §7):

| # | Proposed decision (revision 2) |
|---|---|
| **PD-1** | **A package's authority describes the package as an index, never its items.** It is `generated` while only AI or tooling has produced it, and becomes `derived` only after a recorded **human** review. Item authority stays as each source states it. Approval certifies **selection fidelity under the stated rules**, not the ratification of any decision |
| **PD-2** | **Package lifecycle = the EKP lifecycle** (`schema/statuses.yaml`, the transition roles of `lifecycle.md` §2). Package-specific guards are added only where a gap is real (Q1-C). `baseline` and `frozen` carry no package-specific meaning |
| **PD-3** | **Ownership = the OWNERS domain-owner row of the package's context.** OWNERS is the single source; the package's `owner` field is advisory. No approval while the row reads "(to assign)" |
| **PD-4** | **Location: the Principal chooses between A2 `docs/knowledge/portal/packages/` and A1 `pks/packages/`.** On the evidence, **A2 has the stronger basis in existing governance** (Constitution l.87, S2 "extend the existing manifest form", lint cost nil). A1 needs an ARB act under R-37's burden of proof, plus a Constitution amendment or a distinct name. **Not decided here** |
| **PD-5** | **The product's npm script lists its package files with the existing repeatable `--package`.** No new EKS option (`--package-dir` withdrawn). The npm-script change needs its own R2 approval (R-101 §5) |
| **PD-6** | **Freshness is reported, never a refusal at briefing time.** Per source file: changed since `reviewed_at_commit` (information). Per item: extract no longer verbatim at HEAD (warning). Per source: missing at HEAD (warning). Unavailable history gives a notice, not an outage. Freshness cannot detect **missing new decisions**; that stays a governance duty. A narrow pull-forward of DEC-1's deferred v2 item, for explicit acceptance |
| **PD-7** | **Six dimensions are kept apart:** validity, maturity (status), authority, approval, delivery eligibility, refusal. Every valid package is delivered, as today, with a mandatory status/authority notice. **The only new refusal is a claimed approval that cannot be verified** (PD-10). Missing or unknown status or authority values give a notice, not a refusal. The pilot keeps working |
| **PD-8** | **A deterministic, product-independent package validator** (`package check`), run by the product at review, before approval and before supply. It checks shape, provenance, verbatim extracts under a declared normalisation, a full ancestor `reviewed_at_commit`, the supplied vocabularies and the approval reference. **It is a technical check, not an EKP gate** |
| **PD-9** | **The Membership transition** follows §8. It is a separate, product-performed commission, blocked until its prerequisites are met. **The pilot is never edited or promoted** |
| **PD-10 (new, QF-8)** | **An approval is a reference to an existing act**, never a self-declared status. The act is a row in a governing record the product designates (the product decision record, or the ARB rulings log). It names the package's `knowledge_id`, `reviewed_at_commit` and **content digest**. The validator and the briefing verify it. Any content change voids it |
| **PD-11 (new, QF-7)** | **Supplied set ≠ stored set.** Only each context's current package is supplied. Revision drafts are staged outside the supplied set, and the approved revision stays supplied until the new one is approved. Superseded revisions live in git history (or EKP `archive/`). The consumer is unchanged; a **context-scoped** fail-closed rule is a future, separately authorised change (ID-6) |
| **PD-12 (new, QF-9)** | **Every product vocabulary is an input.** The npm script passes the status and authority vocabularies, the statuses that count as approved, and the approval records. EKS hard-codes none. Without them, EKS reports "not supplied" and treats nothing as approved |

**Not proposed (rejected or deferred):**
- a new registry, service or approval authority;
- `authority: authoritative` for packages;
- refusal on staleness;
- EKS-side discovery of product paths;
- a new directory option;
- cross-context packages (v2, as S2 deferred);
- machine parsing of OWNERS (Markdown, a product file).

## 2. Discovery report (facts)

### 2.1 What exists [VERIFIED at `fe1ad7db5` unless stated]

| # | Area | Fact | Source |
|---|---|---|---|
| E-1 | S2 contract | **v1, accepted with conditions** at `0f3d8ff48` (EKS-80). It has 12 elements, the consumer contract (§2.4) and the authority-conflict policy. **Location deferred to Q1.** Two candidates: `pks/<product>/packages/` (R-101 extension) and `docs/knowledge/portal/packages/`. Its format decision: **"extend the existing package-manifest form (BC-1 Published Language), not a new registry"** (S2 l.53) | S2 §1, §2, §4; EKS-80 |
| E-2 | M-7 | An accepted deviation of the pilot review: "knowledge-lint does not reject extra fields, so Q1's cost may be smaller … recorded for the Q1 decision" | pilot l.558 |
| E-3 | Constitution | **"Reusable AI context is packaged as Knowledge Packages (`portal/packages/`) so the right bundle can be loaded for a task."** Its AI principles: AI knowledge enters as `authority: generated`; it never becomes authoritative without human review. Edits need ADR + ARB (OWNERS) | `Knowledge-Constitution.md` l.84–87 |
| E-4 | Portal packages | `portal/packages/README.md`: `status: approved`, `authority: authoritative`. A package is "a reusable context bundle: a manifest listing the exact set of knowledge documents … to load together for a given task … so a human — or an AI assistant — can pull the right context". Two manifests exist (reading lists), unchanged since 2026-06-27 | the files |
| E-5 | Lint | `knowledge-lint.php` reads only `knowledge_id`, `includes` and `includes_optional` from `portal/packages/*.yaml` (l.368–378, l.564–571). **Extra fields are ignored. No status, authority or `reviewed_by` gate applies to these YAML manifests.** CI is warn-only | the script; `.github/workflows/knowledge-lint.yml` |
| E-6 | EKP vocabularies | `schema/statuses.yaml`: draft · discovery · reviewed · approved · baseline · frozen · superseded · archived (**no `idea` or `research`**, though `lifecycle.md` l.30 draws them; **the vocabulary file governs**). `schema/authorities.yaml`: authoritative · derived ("Derived from an authoritative source") · generated · historical · provisional | the files |
| E-7 | EKP rules | `lifecycle.md`: §2 transition roles (reviewed → approved by ARB or Chief Architect); §4 Quality Gates define "approved"; **§6 one authoritative document per topic per context**; §7 AI output is never authoritative until a human review. **The card template has `reviewed_by`, `supersedes`, `superseded_by` and `next_review`** | lifecycle.md; `knowledge-card.template.md` l.29–47 |
| E-8 | OWNERS | Knowledge Manager named. **Domain owners' scope is `docs/knowledge/domains/<context>/`.** Membership "(to assign)"; one person holds Knowledge Manager, adjudication and shared. **"Move a doc to `status: approved`: Peer reviewer + (ARB / Chief Architect)"**; "Edit `Knowledge-Constitution.md`: ADR + ARB"; "AI-generated docs enter as `authority: generated` and require human review to be promoted"; quarterly audit of stale baselines; `next_review` | OWNERS |
| E-9 | DEC-1 | §8: new files under `pks/`, no new top-level folder; no new schema language, registry or framework; **v2 deferred** (cross-context packages, an "automatic freshness engine", conflict resolution). §9: EP-02 item (6) approved only as a proposed addition. **§14 S2 criterion 4: the pilot is "a draft validation instance prepared by the EKS investigation, not the product's authoritative PKS package … retired or handed over to the product"** | DEC-1 l.244–257, l.382 |
| E-10 | EP-02 item (6) | **Not present** in `Implementation_Process_v1.1_Draft.md` (items (1)–(5) only) | grep |
| E-11 | R-101, R-37 | **R-101:** `pks/` permitted with `pks/engineering-path/` only. §3: "PKS supplies product inputs to EKS; EKS must not depend on PublicDigit paths, rules or knowledge". **§5: it does NOT "establish or resolve a general placement rule"** and does not permit "package.json or npm-script changes (separate R2 approval)". **R-37:** "any proposal for architectural expansion … must include evidence that the existing architecture was insufficient" | ADR-AIP-LOG l.23, l.87 |
| E-12 | Engine | `prepare_briefing` loads every supplied package. **The first malformed package refuses the whole request, whatever context was asked** (l.29–32). An unknown context or two packages claiming one context → `MALFORMED_PACKAGE`. A reference held by two packages → `CONFLICTING_SCOPE` (domain l.439–445). `status` and `reviewed_at_commit` must be text and are **carried, not evaluated**. **Package-level `authority` is not read.** `--package` is **repeatable** (`briefing_cli.py:91`) | application/briefing.py; domain/briefing.py; briefing_cli.py |
| E-13 | npm binding | `eks:briefing` already passes a `docs/knowledge/` product file (`--schema …/bounded-contexts.yaml`) and the observation path, **no package** | package.json l.31 |
| E-14 | Governing act records | Principal and ARB acts are rows in existing records: the product decision record (e.g. D-94 "ARB authority", D-438 … D-441) and the ARB rulings log (R-nn). **No new record is needed for approvals** | the record l.794; ADR-AIP-LOG |
| E-15 | The pilot | `status: draft-validation-instance (NOT authoritative)` (not in `statuses.yaml`); **no package-level `authority`**; `owner: product …; Option A: no named maintainer`; `reviewed_at_commit: 4d165e7d9` (**abbreviated**, 9 characters); 16 decisions, all critical, **all citing one 484 KB file**; `authoritative_sources` (6 files); `external_dependencies` (`.claude/CLAUDE.md`, assessed at `4872c441d`); `test_refs` (10 files); conflict K-1; six gaps | the parsed YAML block |
| E-16 | **Freshness, measured** | Since `4d165e7d9`:<br>• decision record **15** commits; highest row D-425 → **D-441** (D-438 Membership capability gate; D-439 S-4 design; D-440 S-4 review; D-441 S-4 acceptance);<br>• the other five `authoritative_sources`: **0**;<br>• `.claude/CLAUDE.md` since `4872c441d`: **1** (A′ activation `a589db3f8`);<br>• `test_refs`: **1** commit;<br>• `app/Contexts/Membership`: **3** (S-4 implementation; it was 0 at revision 1).<br>**All 34 extracts are still verbatim at HEAD** (bold markers removed, as the pilot's `extract_note` declares), and no cited line moved. **The real staleness, the missing D-438 … D-441, is invisible to any check on what was cited** | `git rev-list --count`; a read-only script comparing each extract with `git show <commit>:<file>` |
| E-17 | Use | Two Membership briefings were prepared from the pilot after activation, for plans of the D-438/D-439 work. **The pilot was used to plan work whose own decisions it cannot contain** (the review's V-16). The S-4 work then created D-440/D-441 and three Membership code commits | local log; the plans; git |

### 2.2 Findings [INFERRED]
- **F-Q1-1: the bottleneck is supply, not the engine** (unchanged).
- **F-Q1-2 (revised, QF-6):** a package is not a source of authority. **The ground is S2 §2.1 and §2.4** ("never itself a source of authority"; "authority as the source states it"), not EKP §6. §6 forbids two authoritative documents on one topic; a package's topic (selection, criticality and gaps for a context) differs from the record's. A package also holds **original judgement**: critical markings, exclusion bases, gaps (DEC-1 §7.4: "product knowledge … declared in PKS"). The authority of that judgement can come only from a human act, not from the file.
- **F-Q1-3: Option A has no operating mechanism** (unchanged: item (6) is absent).
- **F-Q1-4 (revised, QF-5):** file-level freshness is **noise for a shared source**. 15 commits changed the one cited file, and nothing cited changed. Extract-level checks are **precise but blind** to new rows. The decisive risk is completeness, and completeness is a governance question (E-16, E-17).
- **F-Q1-5 (revised, QF-1):** the Constitution defines one concept, a Knowledge Package as a task context bundle, with one home. An S2 package is **a second form of that concept**: curated extracts with provenance instead of a reading list. Under A2 the README must document the second form. **Under A1 there would be two homes for one concept.**
- **F-Q1-6: withdrawn (QF-3).** R-101 fixes ownership and the direction of input supply; it is not a placement rule (§5). EKS already consumes a product file outside `pks/` (E-13). **Location has no effect on EKS's product independence.**
- **F-Q1-7:** the A′ friction ("`--package` is required") is a supply symptom. It ends when the npm script lists the packages. **A′ must then also tell agents not to pass a second `--package` for the same context, which would be refused as a duplicate claim** (QF-10).
- **F-Q1-8 (new):** the planning feedback loop. Work on a context creates decisions that make its package stale. The more a context is worked on, the faster this happens (E-17).

## 3. Option analysis

### Q1-A: location (PD-4; QF-1, QF-2, QF-3)

| Option | For | Against | What it needs |
|---|---|---|---|
| **A2 `docs/knowledge/portal/packages/`** | **The Constitution's named home** of Knowledge Packages (E-3). The approved README's definition fits an S2 package (a task context bundle for an AI). **S2 chose to extend the existing manifest form** (E-1). Lint ignores extra fields (E-5, M-7). No new folder, so R-37 is not engaged | Two forms under one name (reading list vs curated extracts) must be documented. Lint gives **no** lifecycle gate for YAML manifests, so PD-8 is still needed. The portal is mainly a human navigation surface | An amendment of the approved `portal/packages/README.md` to document the second form (its own approval path: peer + ARB / Chief Architect). A Knowledge Manager decision on the lint scope. **No ARB act, no Constitution amendment** |
| **A1 `pks/packages/`** | Separates machine-consumed product configuration from documentation (the argument of `pks/engineering-path/README.md`). Next to the other PKS → EKS inputs | **A second home for "Knowledge Package"** (F-Q1-5). R-101 §5 permits only `pks/engineering-path/`. **R-37: insufficiency of the existing home is not demonstrated.** The portal already holds tool-read YAML manifests that lint reads. Lint does not scan `pks/` (no gate either way). S2's candidate had a `<product>` segment; inside this repository `pks/` is already product-owned, so the segment is redundant (QF-16) | **An ARB act** (R-101 §5, R-37) carrying the insufficiency evidence. **A Constitution amendment (ADR + ARB) or a distinct name** for the artefact |
| A3 `docs/knowledge/domains/<context>/` | Matches the OWNERS domain-owner scope directly (E-8) | Contradicts the Constitution's placement. Domain folders hold Markdown cards (whether lint scans YAML there: **not verified**) | A Constitution amendment |
| A4 `docs/pks/` | A registered root named PKS | The PKS observation lane (dated observations, candidates, some reports) | rejected |
| A5 next to code | Proximity | Mixes product code and knowledge; no precedent | rejected |

**Assessment [INFERRED]:**
- On the existing governance, **A2 is stronger and cheaper**: one concept, one home, and no new structural act.
- A1's remaining advantage (configuration vs documentation) is real. Under R-37, though, it is a preference, not demonstrated insufficiency.
- **Neither location gives EKP gates to YAML manifests for free.** PD-8 and PD-10 are needed under both.
- Following the review's sequencing, PD-4 can be decided after PD-1, PD-2, PD-7 and PD-10 are settled: those fields determine whether lint or the validator carries the gates.

**[PROPOSED] PD-4: the Principal (with the Knowledge Manager for the README and lint scope) chooses. If A1, by an ARB act with the R-37 evidence and the naming resolution.** Whichever is chosen, record the classification (purpose, type, role, steward, lifecycle, maturity).

### Q1-B: ownership and roles (PD-3; QF-12, QF-15)

**[PROPOSED] B-B (unchanged direction):** the OWNERS domain owner of the package's context is accountable for it.

**Conditions:**
1. **OWNERS is the single source of the owner.** The package's `owner` field is advisory. The approval act (PD-10) names the owner from OWNERS; the approver confirms they match.
   - No machine parsing of OWNERS: it is a Markdown product file, and parsing it would tie EKS to a product format (QF-9).
2. **The OWNERS domain-owner scope must be extended** from `docs/knowledge/domains/<context>/` to "and the context's knowledge package". This is an OWNERS change by the Knowledge Manager (ID-9).
3. **Loss of owner after approval:** the package stays delivered (no outage). Every briefing then carries the notice "owner unassigned". **No new revision can be approved** until an owner is named.
4. **The shared `elections / election` row** needs one owner per package context, or a stated shared ownership (open question).

**Roles (revised):**

| Role | Who | May |
|---|---|---|
| Author | AI or human | draft and revise (AI output is `generated`) |
| Owner | the OWNERS row | accountable for currency; requests approval |
| Technical validator | `package check` (PD-8) | pass or fail mechanical facts |
| **Peer reviewer** | **a human other than the author** (OWNERS l.33, l.46) | the review that moves `generated` → `derived` |
| Independent reviewer | a fresh-context AI reviewer | additional findings. **Never a substitute for the human peer review** (QF-12 conformed) |
| Approver | the Principal / ARB / Chief Architect (lifecycle §2) | records the approval act (PD-10) |
| Consumer | agents and humans | uses; never changes authority; **the S2 §2.4 duties are unchanged for approved packages** |

**Role collapse [VERIFIED / INFERRED]:** one human holds three OWNERS roles today. Owner and approver may be the same person; that is permitted by OWNERS. **The peer reviewer must differ from the author.** When the author is an AI, the Principal can be the peer reviewer. Whether the approver may also be the peer reviewer is the Principal's call (open question 4).

### Q1-C: lifecycle (PD-2, PD-11; QF-7)

**[PROPOSED] Reuse `schema/statuses.yaml` and the `lifecycle.md` §2 roles.** Only package-level status exists; items have no status (this fixes revision 1's "restarts at reviewed for the changed items").

| Status | Package guard (added only where a gap is real) |
|---|---|
| draft | S2 v1 shape; authority `generated` (AI) or `provisional` |
| discovery | at least one governing item with provenance |
| reviewed | PD-8 passes at a full `reviewed_at_commit`; **human peer review recorded (`reviewed_by`)**; authority becomes `derived` (PD-1); independent review findings dispositioned |
| approved | owner named in OWNERS; **a verifiable approval act (PD-10)**; open conflicts decided, or carried under a recorded rule (e.g. K-1 dual reading, §8) |
| baseline / frozen | **no package-specific meaning in v1.** The EKP roles apply unchanged. Revision 1's "consumed by the npm script" guard is withdrawn (it coupled knowledge state to a software artefact, against EKP §5) |
| superseded | `superseded_by` names the newer revision's approval act; **not supplied** (PD-11) |
| archived | under EKP `archive/` or git history only; **not supplied** |

**PD-11 (new): supplied set ≠ stored set** (QF-7):
- **Supplied set:** what the product's npm script passes, at most one package per context.
- **Revision:** drafted in a file the npm script does not list (or on a branch). The approved revision stays supplied and untouched until the new revision is approved. Its PD-10 digest would fail on any edit, so in-place revision cannot silently keep an approval.
- **Replacement:** in **one** commit, the npm script swaps the file it lists (or the approved file is replaced by the new approved revision), and the old revision is marked `superseded` or left to git history.
- **Consumer behaviour: unchanged.** A duplicate claim still fails closed, and rightly: it signals a supply error.
- **Blast radius** (the first malformed package refuses every request):
  - *Interim, no engine change:* the product runs PD-8 before supply, so only validated packages are listed (ID-5).
  - *Future, separately authorised (ID-6):* fail closed **per context**. A malformed package whose context can be read refuses only that context. An unparsable package (context unknown) still refuses all.

### Q1-D: authority and promotion (PD-1, PD-10; QF-6, QF-8)

**Terms (PD-1):**

| Term | Meaning |
|---|---|
| **Governing source authority** | the authority a source states for itself (e.g. the record's "PROPOSED … Not accepted, not ratified"; a ratification act). **Items carry it as stated.** A package never raises or lowers it |
| **Generated material** | produced by AI or tooling and not yet reviewed by a human. Package `authority: generated`. The pilot is in this position: it declares no package authority, and its status text says "NOT authoritative" |
| **Human-reviewed material** | a fact, not an authority value: a named human peer reviewer recorded in `reviewed_by` |
| **Derived knowledge** | package `authority: derived` after human review: "a selection and extracts derived from the named sources, with the product's judgement (criticality, exclusions, gaps) declared under the stated rules". **It describes the index only** |
| **Approved derived knowledge** | `status` in the supplied approved set (PD-12) **and** a verified approval act (PD-10). It means the selection and judgement were approved for use in briefings. **It does not ratify any decision, and it does not make the package a source of authority** |

**Transition:** generated → (human peer review; PD-8 passes) → derived (`reviewed`) → (approval act) → approved. **An AI review alone never moves `generated` → `derived`** (Constitution l.84; OWNERS l.46; lifecycle §7).

**Vocabulary caveat:** `authorities.yaml` defines `derived` as "derived from **an authoritative source**". A Membership package draws on sources of mixed or contested authority (K-1). Whether `derived` covers such an index is a vocabulary question for the **Knowledge Manager** (the owner of `schema/`; open question 3). If not, `provisional` is used, and nothing else in this proposal changes.

**Briefing wording [PROPOSED]:** "approved package (selection approved by <act>; it is not a source of authority; each item's authority is its source's; read the source of every critical item)".

### Q1-E: freshness (PD-6; QF-5)

**The facts that shape it (E-16):**
- one shared source, so per-item file reports would flag all 16 items 15 times;
- every extract is still verbatim, so nothing cited changed;
- the real staleness is **new rows** (D-438 … D-441), which no check on cited material can see.

**[PROPOSED] PD-6 model:**

| Element | Specification |
|---|---|
| **Sources covered** | every item provenance file; `authoritative_sources`; `external_dependencies` (against **their own** `assessed_at_commit`); `test_refs`. Code paths: optional information only |
| **Reference commit** | `reviewed_at_commit` = **the commit at which the sources were read and the extracts verified** (not the commit of a review or approval act; QF-16). It must be a **full 40-hex hash** for `reviewed` and above. Abbreviated hashes are accepted for draft packages, with a notice; an ambiguous abbreviation gives "unavailable" |
| **Signal 1: INFORMATION, per source file** | "changed since review: N commits" (`git rev-list --count <reviewed>..HEAD -- <file>`), listed **once per file** with the number of items citing it. No per-item repetition for a shared source |
| **Signal 2: WARNING, per item** | "extract no longer verbatim at HEAD", under the **declared normalisation**. PD-8 supports a closed set of normalisations, e.g. Markdown emphasis removed, which is what the pilot declares. **Critical items are marked.** This is the signal that a cited decision changed |
| **Signal 3: WARNING, per source** | "source missing at HEAD" (deleted or moved). **Rename following is not attempted;** a move reports as missing |
| **History unavailable** | the commit is unknown (shallow clone, squash or rebase), not an ancestor of HEAD, or ambiguous. Result: a **notice "freshness unavailable: <reason>"**, never a refusal at briefing time. PD-8 **fails** on these at review and approval time |
| **Working tree** | uncommitted changes are ignored, and this is stated (comparison is commit to commit; HEAD is already recorded in the observation) |
| **Reproducibility** | deterministic given HEAD, full history and the package file |
| **What it cannot detect (stated in every freshness section)** | **new relevant decisions or rows**, re-interpretation of an unchanged extract, changes outside the cited sources |
| **Authority** | freshness never changes status, authority or approval. A warning is a **governance trigger** for the owner (back to review), not an EKS action |

**DEC-1 v2 [VERIFIED]:** DEC-1 §8 deferred an "automatic freshness engine". **PD-6 is a narrow pull-forward and needs the Principal's explicit acceptance.** (Revision 1 misattributed a code-path meaning to that item; withdrawn.)

**Smaller alternative (the review's alternative 3):** the briefing shows only `reviewed_at_commit`, HEAD and signal 1. Signals 2 and 3 run only in PD-8 at review time; `next_review` and the quarterly audit (OWNERS) carry the rest. Less visibility, no v2 pull-forward. **The Principal chooses (open question 5).**

### Q1-F: traceability (unchanged direction)
- The S2 fields stay; authority, criticality and extraction stay three separate facts.
- **PD-8 makes them checkable**, including a **declared extract normalisation** (QF-5).
- Structured status and supersession in the decision record stay Q4 (deferred); G-2 stays a gap.

### Q1-G: consumption contract (PD-7, PD-10, PD-12; QF-4, QF-8, QF-9)

**Six dimensions, kept apart:**

| Dimension | Question | Determined by |
|---|---|---|
| **Validity** | Is it an S2 v1 package? | the engine's existing parse (unchanged) |
| **Maturity** | Which lifecycle position? | `status`, checked against the **supplied** status vocabulary |
| **Authority** | What trust does the index carry? | package `authority`, checked against the **supplied** authority vocabulary |
| **Approval** | Was it approved, verifiably? | `status` in the **supplied** approved set **and** PD-10 verified |
| **Delivery eligibility** | Is it delivered? | **every valid package, as today** |
| **Refusal** | When is the request refused? | today's reasons, plus **one new: approval claimed but unverified** |

| Situation | Today | [PROPOSED] |
|---|---|---|
| no package for the context | `MISSING_PACKAGE` | unchanged |
| two packages for one context | `MALFORMED_PACKAGE` (whole request) | unchanged; prevented by PD-11; per-context scope later (ID-6) |
| invalid S2 shape (incl. `status` absent) | `MALFORMED_PACKAGE` | unchanged |
| status outside the supplied vocabulary (**the pilot**) | delivered | **delivered**, notice "status '<text>' is not in the product vocabulary; treated as not approved" |
| package `authority` absent (**the pilot**) | not read | **delivered**, notice "authority not declared; treated as generated" |
| vocabulary not supplied | — | delivered; notice "vocabulary not supplied"; **nothing is treated as approved** |
| non-approved status | delivered; text shown | delivered with a mandatory notice of status and authority |
| **approved status, approval reference missing or not verifying** | delivered | **refused for that request** (`APPROVAL_UNVERIFIED`, a new reason; ID-3) |
| approved and verified | — | delivered with the PD-1 wording |
| source changed, extract drift, source missing, history unavailable | not visible | PD-6 notices and warnings; never a refusal |

**Effect on the pilot:** **no refusal**, only added notices. QF-4 is resolved without an exemption or an ordering constraint.

**Effect on consumers:** additive. The Markdown and JSON outputs gain a notices section and one refusal reason. Both are contract changes that need tests and a guide update when implemented.

**Missing information policy:** a missing **required** field is malformed (today's rule). Missing **governance** information (status not in vocabulary, authority absent, owner unknown) is reported, never assumed, never refused, **except where it would let approval be claimed**.

## 4. Proposed supply architecture

```
PRODUCT (PKS side, product-owned)                                   EKS (product-independent)
──────────────────────────────────────────────────────              ──────────────────────────────────────────
OWNERS (owner; human-checked at approval)
decision record / ARB log (approval ACTS; PD-10)
<PD-4 location>/<context>.yaml   (status, authority, reviewed_at_commit,
                                  approval ref, S2 v1 items)
schema/statuses.yaml, schema/authorities.yaml (vocabularies)
package.json "eks:briefing" ─ --schema --package A --package B … ─► briefing CLI (adapter)
                              --status-vocabulary --authority-vocabulary  ├─ package files: parse (unchanged)
                              --approved-status … --approval-record …     ├─ application: select by context;
"eks:package-check" ──────────(same inputs)─────────────────────────►    │   notices; APPROVAL_UNVERIFIED
                                                                          ├─ ports: SourceAtCommit, ChangedSince,
                                                                          │   IsAncestor (git adapter)
                                                                          └─ package check (PD-8): shape, provenance,
                                                                              extracts, hash, vocabularies, approval
```

**Boundaries:**
- The domain stays pure: vocabularies, the approved set and the approval text arrive as data. Git lives only in adapters.
- No new registry, service or approval authority.
- **The dependency direction is unchanged:** PKS → EKS.
- Option names are illustrative; the exact CLI is decided in the implementation slices.

## 5. Proposed governance model (summary)
- **States, roles, guards:** EKP, plus the package guards of Q1-C.
- **Approval:** an act in an existing record (PD-10).
- **Change trigger:**
  - EP-02 item (6), once adopted;
  - until then, the owner's duty, the PD-6 warnings, and the EKP `next_review` and quarterly audit.
- **The frozen v1.0 process is untouched.**
- **AI:** may author and review; **never** moves `generated` → `derived` alone, and never approves.

## 6. Membership: the blocking facts
- **Owner:** "(to assign)".
- **K-1:** unresolved; the critical set depends on it.
- **G-6:** build-gate status unknown.
- **G-7:** never an exhaustive scan.
- **Drift:** 15 record commits; D-426 … D-441 unscanned, including the Membership decisions D-438 … D-441; three Membership code commits; `.claude/CLAUDE.md` changed once.
- **The pilot's form:** status outside the vocabulary; no package authority; an abbreviated `reviewed_at_commit`.

## 7. ADR-level decision proposal

**Title:** PKS package supply for the EKS Engineering Briefing.
**Status:** PROPOSED, revision 2 (for ratification, amendment or rejection).

**Decisions (each separately ratifiable):**
- **PD-1:** package authority describes the index; `generated` → (human review) → `derived`; approval certifies selection fidelity, never ratification. *Rejected:* `authority: authoritative` for packages; AI review as the promotion step.
- **PD-2:** the EKP lifecycle (`statuses.yaml`) with the Q1-C guards; no package meaning for `baseline`/`frozen` in v1. *Rejected:* a package-specific state machine; "baseline = consumed by the npm script".
- **PD-3:** the OWNERS row is the single owner source; no approval without it; loss of owner gives a notice and blocks new approvals. *Rejected:* Option A alone; a central PKS maintainer; machine parsing of OWNERS.
- **PD-4:** the Principal chooses between A2 and A1 (§3 Q1-A). *Rejected:* A4, A5. *Weaker:* A3.
- **PD-5:** the npm script lists packages with the existing repeatable `--package` (R2 approval). *Rejected:* `--package-dir`; EKS-side discovery.
- **PD-6:** the freshness model of Q1-E, or its smaller alternative. *Rejected:* refusing on staleness; a code-path-only rule; age.
- **PD-7:** six dimensions; delivery as today, with notices; one new refusal. *Rejected:* refusing non-approved or out-of-vocabulary packages.
- **PD-8:** a deterministic validator with product-supplied inputs. *Rejected:* promotion by validation or lint alone; hard-coded vocabularies.
- **PD-9:** the Membership transition per §8, performed by the product.
- **PD-10:** approval by a verifiable reference to an existing act, bound by a digest. *Rejected:* self-declared status; a new approval register.
- **PD-11:** supplied set ≠ stored set; per-context fail-closed only as a later authorised change. *Rejected:* changing the consumer now.
- **PD-12:** vocabularies, the approved set and the approval records are product inputs. *Rejected:* EKS constants.

**Consequences:**
- **Positive:**
  - one governed supply route;
  - reuse of the Constitution, EKP, OWNERS, the existing act records and R-101;
  - approval becomes checkable;
  - the pilot keeps working;
  - staleness becomes visible without outages.
- **Negative:**
  - human bottlenecks by design (owner, human peer review, approval act);
  - four EKS slices;
  - additive output-contract changes;
  - freshness stays blind to completeness.
- **Neutral:** K-1, Q4, G-2 and EP-02 item (6) remain the Principal's; v2 stays deferred except the PD-6 pull-forward, if accepted.

### 7.1 PD-10 in detail: the approval reference [PROPOSED]

| Question | Answer |
|---|---|
| **What does the reference identify?** | `approval: {record: <repository path>, act: <row id, e.g. D-nnn or R-nnn>, commit: <full hash where the act was committed>}` |
| **Where does the evidence reside?** | In an **existing** governing record that the product designates as an approval record through PD-12 (the product decision record; the ARB rulings log). No new register, no new authority |
| **What must the act state?** | the package `knowledge_id`; its `reviewed_at_commit` (full); its **content digest** (sha256 of the canonical serialisation of the package minus the `status` and `approval` keys, computed by `package check --digest`); the owner (from OWNERS); the human peer reviewer; carried conflicts (e.g. K-1) and their rule |
| **How is it verified?** | PD-8, and the briefing for approved packages:<br>• the record is in the supplied approval-record set;<br>• `commit` is a full hash and an ancestor of HEAD;<br>• at that commit the record has a row beginning `\| <act> \|` containing the `knowledge_id`, `reviewed_at_commit` and digest;<br>• the row is unchanged at HEAD;<br>• the recomputed digest of the current package equals the quoted one |
| **Missing or invalid?** | status in the approved set → `APPROVAL_UNVERIFIED` refusal (PD-7). Status not approved → a reference is ignored and noted |
| **Revision?** | any content change changes the digest and voids the approval. A revision is approved by a **new** act; the old act stays as history (records are append-only). PD-11 keeps the approved revision supplied while the next one is drafted elsewhere |
| **Limit** | verification proves that an act **exists, names this content and is recorded in a designated record**. **It does not prove a human wrote it.** The record's own governance (who records acts, commit review) carries that. It turns "self-declared" into "cross-referenced and content-bound", not into proof of authorship (RQ-13) |
| **K-1 interaction** | the product decision record's header reads "PROPOSED … Not accepted, not ratified". An act recorded there inherits that ambiguity until K-1 is decided; the act should state under which reading it approves (§8 M-6) |

### 7.2 Implementation dependencies (none authorised)

| ID | Dependency | For | Kind |
|---|---|---|---|
| ID-1 | Status and authority notices; supplied vocabularies (PD-7, PD-12) | PD-7 | EKS slice, test-first |
| ID-2 | Package validator `package check`, git ports, normalisation set, digest (PD-8) | PD-8, PD-10 | EKS slice, new CLI (DEC-1 §15) |
| ID-3 | Approval verification in the briefing + `APPROVAL_UNVERIFIED` (PD-10) | PD-10 | EKS slice |
| ID-4 | Freshness section (PD-6, or the smaller alternative) | PD-6 | EKS slice |
| ID-5 | The npm script lists packages and runs the check (PD-5) | PD-5, PD-11 | product, **R2 approval** (R-101 §5) |
| ID-6 | Per-context fail-closed in `prepare_briefing` | PD-11 | EKS consumer change; **separate authorisation**; optional |
| ID-7 | PD-4 act: README amendment + lint-scope decision (A2), or ARB act + Constitution/naming (A1) | PD-4 | governance |
| ID-8 | `authorities.yaml` reading of `derived` for mixed-authority sources | PD-1 | Knowledge Manager |
| ID-9 | OWNERS domain-owner scope covers the context's package; owners assigned | PD-3 | Knowledge Manager / Principal |
| ID-10 | A′ amendment, atomic with ID-5 | QF-10 | CLAUDE.md, separate Principal approval |
| ID-11 | EP-02 item (6) adoption | PD-3 change trigger | process document, own governance |

## 8. Membership transition proposal (requirements only; not authorised; QF-11)

**Performer (DEC-1 §14 criterion 4):**
- the **product**: the named Membership owner is accountable;
- an author (AI permitted) works under the owner's commission;
- a **human** peer reviewer who is not the author reviews;
- the approver approves;
- **not the EKS investigation.**

**Form of the hand-over [PROPOSED]:** the pilot is an **input** to a new product package file at the PD-4 location; it is **not moved, edited or promoted**. The pilot stays where it is as the EKS validation record. It is never supplied together with the product package (PD-11).

**Prerequisites (all required before the Membership commission can start):**
- PD-1, PD-2, PD-3, PD-4, PD-10, PD-11 and PD-12 ratified;
- ID-1, ID-2 and ID-3 implemented (approval cannot be verified before them);
- ID-9: an owner named in OWNERS.

| # | Requirement | Evidence that satisfies it |
|---|---|---|
| M-1 | **Ownership:** a Membership owner named in OWNERS; the approval act names them | OWNERS change |
| M-2 | **Full source review:** a scan of the **whole** decision record, D-1 to the highest row at the re-scan commit (D-441 at this revision's baseline; it includes D-438 … D-441), with an exclusion basis for every row not taken. Also all six `authoritative_sources` and G-5's legacy scope (D-331, D-284, `App\Models\Member`). G-7 is closed by this scan or carried explicitly | a revised decision list; the per-row exclusion table |
| M-3 | **Rules re-applied:** R-c, R-a, R-b and C-1 (b) applied to every new item, and re-checked for the old ones | the critical set with justifications |
| M-4 | **External dependencies reassessed:** `.claude/CLAUDE.md` changed at `a589db3f8` (A′); D-25's and D-210's assessments redone | updated `external_dependencies` with a new `assessed_at_commit` |
| M-5 | **Source freshness and extract verification:** `reviewed_at_commit` = the full hash of the re-scan commit; PD-8 passes (provenance, verbatim extracts under the declared normalisation, ancestor check) | the validator output |
| M-6 | **K-1 disposition:** decided by the Principal, **or carried under a dual-reading rule**. The approval states both readings and the critical set under each; every briefing carries a K-1 notice; deciding K-1 triggers re-derivation. Carrying it without such a rule is not allowed | a decision record entry, or the rule in the approval act |
| M-7 | **Gaps dispositioned:** G-1, G-2, G-4, G-5 and G-6 (re-stated from current evidence) | updated gaps |
| M-8 | **Authority:** `generated` until the human peer review; then `derived` (PD-1; ID-8) | `reviewed_by` |
| M-9 | **Independent review:** fresh-context, read-only; findings dispositioned | the review report |
| M-10 | **Approval evidence:** a Principal or ARB act per PD-10 (digest, owner, reviewer, K-1 rule) | the act row; validator verification |
| M-11 | **Supply and A′ in one change:** the npm script lists the product package (not the pilot), and A′ is amended in the same commit, so that there is never a missing file or a duplicate claim (QF-10) | the diff; tests; the Principal's CLAUDE.md approval |

**Until M-10:** the pilot remains a non-authoritative validation fixture, delivered with its notices.

## 9. Risk register

| # | Risk | Likelihood / impact | Mitigation | Residual |
|---|---|---|---|---|
| RQ-1 | No owners are assigned | high / high | PD-3 makes it visible; M-1 first | human dependency by design |
| RQ-2 | "Approved" read as "authoritative" | medium / high | PD-1 wording; S2 §2.4 duties unchanged; A′ "critical is not authority" | L1: not observable |
| RQ-3 | Freshness noise | high / low | per-file information, per-item warnings only on extract drift (E-16: zero warnings today) | some |
| RQ-4 | Silent drift after approval | medium / high | PD-6 warnings; owner duty; `next_review` | completeness blind spot (RQ-10) |
| RQ-5 | The PD-4 act is not made | medium / medium | A2 needs no ARB act | — |
| RQ-6 | The validator gives false confidence | medium / medium | technical role only; human review and approval stay | — |
| RQ-7 | K-1 stays unresolved | medium / medium | dual-reading rule (M-6) | conditional critical set |
| RQ-8 | A parallel governance system | low / high | existing records, vocabularies and OWNERS only | — |
| RQ-9 | Scope creep into v2 | medium / medium | only the PD-6 pull-forward, explicitly | — |
| **RQ-10** | **The planning feedback loop:** work creates decisions the package lacks (E-17) | high / high | stated in every freshness section; owner re-scan trigger; EP-02 item (6) once adopted | **not detectable mechanically** |
| **RQ-11** | **Cross-context references:** a decision held by two packages gives `CONFLICTING_SCOPE` | medium / medium | packages reference, never copy; a shared item stays with its owning context | needs observation |
| **RQ-12** | **Role collapse** (one human in several roles) | high / medium | peer reviewer ≠ author; recorded acts | single-human project |
| **RQ-13** | **Forged or AI-written approval act** | low / high | designated records, digest binding, commit review | PD-10 proves existence, not authorship |
| **RQ-14** | **Fail-closed blast radius** | medium / high | PD-11 + PD-8 before supply (ID-5); ID-6 later | one bad listed file still refuses all, until ID-6 |
| **RQ-15** | **History rewrite or shallow clones** | medium / medium | notice, not refusal, at briefing time; PD-8 fails at review | freshness unavailable in shallow CI |
| **RQ-16** | **De facto authority through exclusions** ("by reference" read as "does not apply") | medium / high | S2 §2.4 "do not assume excluded decisions do not apply" repeated in the approved notice | L1 |

**Assumptions:**
- EKP, OWNERS and the act records remain governing;
- R-101's direction holds;
- agents run in full clones.

## 10. Open questions (the Principal's, or the named owner's)
1. **PD-4:** A2 (Constitution's home; README amendment and lint scope) or A1 (ARB act with R-37 evidence, and a Constitution amendment or distinct name)?
2. **Who is the Membership owner** (OWNERS)? Who owns the shared `elections / election` row's package?
3. **Knowledge Manager:** does `derived` cover an index over sources of mixed or contested authority, or should such packages be `provisional`?
4. **May the approver also be the human peer reviewer** in a single-human project?
5. **PD-6:** the full model, or the smaller alternative (no v2 pull-forward)?
6. **K-1:** decide, or carry under the M-6 dual-reading rule for the first approval?
7. **EP-02 item (6):** adopt now as the change trigger?
8. **ID-6:** is per-context fail-closed wanted, or is "validate before supply" enough?
9. **A′:** amended with the supply binding (M-11); the text needs its own approval.

*(Revision 1's question 4, "AI review sufficient?", is removed: the reused governance already answers it (QF-12).)*

## 11. Proposed implementation sequence after ratification (not authorised; each slice test-first, each separately authorised)
1. **Governance acts:** PD-4 (ID-7); OWNERS scope and owners (ID-9); the `derived` reading (ID-8).
2. **EKS:** notices and supplied vocabularies (ID-1). RED → GREEN; guides 01, 02.
3. **EKS:** `package check` with git ports, normalisations and digest (ID-2). RED → GREEN; a new guide.
4. **EKS:** approval verification (ID-3). RED → GREEN.
5. **EKS:** freshness (ID-4), in the chosen form. RED → GREEN.
6. **Product:** the npm script lists packages and runs the check (ID-5, R2), **together with the A′ amendment (ID-10)**, only when a package is ready to supply.
7. **Membership transition** per §8 (a product commission).
8. *Optional:* per-context fail-closed (ID-6).

## 12. Relation to the LCOM4 gap (rewritten; QF-13)

Four things are distinct:

| Item | What it is | Blocked by | Relation to Q1 |
|---|---|---|---|
| **The canonical LCOM4 decision (D-S3-4 / SC-2)** | choose one of the three implementations and the consolidation strategy | a Principal decision, not yet commissioned | **none.** Q1 is not its prerequisite |
| **EKS-86 implementation** | compute canonical LCOM4 at briefing time; show "no ratified threshold" as a gap | **D-S3-4** | **none for its acceptance**, whose criteria use fixture classes and `expected.json` |
| **Q1 ratification** | governed packages for contexts beyond the Membership fixture | the Principal | — |
| **LCOM4 used outside Membership** | briefings, and therefore LCOM4 output, for other contexts | Q1 **and** EKS-86 | Without a package the briefing refuses (`MISSING_PACKAGE`) before any LCOM4 output |

- **Q1 is upstream of EKS-86's use outside Membership, not of EKS-86.**
- A governed home for per-context LCOM4 thresholds is needed only once a threshold is ratified; no source shows one.
- **The step that addresses the Principal's LCOM4 gap is the D-S3-4 decision.** This proposal neither commissions nor makes it.

## 13. Independent review (revision 2)

A **fresh-context, read-only** reviewer must:
- read this revision and the revision-1 review;
- verify the corrections against the original sources;
- challenge the revised decisions;
- determine whether each QF finding is resolved;
- record new findings by severity;
- give a verdict.

**The reviewer must not change the repository.** The review is recorded beside the revision-1 review.

**Confirmation:** this revision implements nothing, promotes no package, and changes no pilot, Membership source, engine, classifier, hook, binding or lifecycle machinery. Nothing is ratified.
