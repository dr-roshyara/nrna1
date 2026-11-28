# EKS Q1: PKS package supply: discovery, options and ADR-level decision proposal

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · REVISION 3 · NOT RATIFIED.** Targeted revision on the "Principal DDD Architect Commission — EKS-99 Q1 Targeted Revision 3" (2026-11-28), after the revision-2 review (`20261128-0900-eks-99-q1-revision-2-independent-review.md`, ACCEPT WITH CHANGES; QR-1 … QR-18). **Proposal only:** no implementation, no package promotion, and no change to the pilot, the Membership sources, the S2 contract, the Constitution, the Documentation Roots ADR, the placement rules, OWNERS, the engine, the CLI, the npm script, the classifier, the hook or the bindings |
| **Revision history** | **3** (2026-11-28): QR-1 … QR-18 addressed (§0). **2** (2026-11-28, `e62cf705d`): QF-1 … QF-16 addressed. **1** (2026-11-27, `3d14ccce1`): the original. Earlier revisions stay readable at their commits |
| **Prepared by** | Claude Code (Opus 5.5): analyst, **not decision-maker**, and **not independent** of the EKS work |
| **Placement** | **PENDING.** `php scripts/doc-placement.php --scope=cross-product --maturity=research` → exit 2 (ADR:OQ-2). It stays beside the other EKS proposals by convention |
| **Evidence labels** | **[VERIFIED]** read or run at the stated commit · **[INFERRED]** concluded from verified facts · **[PROPOSED]** awaiting Principal ratification · **[UNVERIFIED]** not established |
| **Baseline** | **`4d00afe4f`** (2026-11-28). Every count below was re-measured there |

## 0. Revision 3: traceability and the author's position

### 0.1 Where the author disagrees with the review or the commission (stated first)

| # | Point | Position |
|---|---|---|
| X-1 | **QR-10, extract normalisation** | **Partly disagree.** Normalisation is **already S2 v1**: R-b says "quoted verbatim (markdown emphasis removed only)" (S2 l.168). Revision 3 treats it as an **existing rule needing a precise definition**, not as an amendment. The other QR-10 items are amendments, and are listed as such (§6) |
| X-2 | **QR-3, "enforceable" product configuration** | **Agree with the finding; disagree that full enforcement is achievable at L1.** Every command-line input reaches EKS through the caller, so no CLI design can tell a product argument from a caller argument. Revision 3 makes the trust anchor **committed content plus detection**, and states that prevention needs L2 (not authorised) (§4) |
| X-3 | **Option labels** | The commission's "A3 = `docs/publicdigit/`" collides with revision 2's A3. Revision 3 uses stable names (L-PKS, L-PORTAL, L-PUBLICDIGIT, L-DOCSPKS, L-DOMAIN) |
| X-4 | **Scope note, not a disagreement** | Revision 3 does not touch the Principal's LCOM4 gap. That gap is closed by the canonical LCOM4 decision D-S3-4 (§12), which can be commissioned in parallel |

**Agreement:** the author agrees with returning revision 2 for a full targeted revision rather than ratifying part of it. PD-5, PD-7, PD-10, PD-11 and PD-12 together form one operational contract, so §11 asks for them to be ratified as a group.

### 0.2 QR traceability

| QR | Sev | Revision 3 change | Status | Where |
|---|---|---|---|---|
| QR-1 | MAJOR | Placement redone as five options, with every governing text both for and against (DEC-1 §8, R-101 §1/§5, R-37, R-38, R-40 A1/A3, the Documentation Roots ADR, the Constitution, the executable rule, knowledge-lint/graph). **The core question is named:** two approved texts point to different homes | Resolved in analysis; **the decision stays the Principal's** | §3 |
| QR-2 | MAJOR | **`APPROVAL_UNVERIFIED` withdrawn.** Briefing-time verification uses **HEAD only** (works in shallow clones and after squash or rebase). A failure **downgrades** the package to "not approved, approval not verified" and never refuses. It applies to the **selected context only**. History checks move to the validator at approval time. Five alternatives are compared | Resolved | §5 |
| QR-3 | MAJOR | Explicit trust-boundary model. Inputs are caller-controllable (stated). Approval counts only against **committed, unmodified** content. The observation records the effective governance inputs. Detecting a deviation from the product's configuration is an L2 control (not authorised) | Resolved as far as L1 allows; residual stated (RQ-17) | §4 |
| QR-4 | MINOR | The **ARB rulings log** is recommended as the approval record. The product decision record is allowed only after K-1 is decided | Resolved (Principal choice) | §5.3 |
| QR-5 | MINOR | Digest `eks-package-digest/v1` specified: the parsed mapping minus `status`/`approval`, canonical JSON, sha256, versioned. **Governed packages are `.yaml`**, so no narrative is left unbound | Resolved | §5.4 |
| QR-6 | MINOR | `test_refs` corrected to **0**. The earlier "1" came from a glob wider than the list | Resolved | §2 E-16 |
| QR-7 | MINOR | The owner check becomes a **governance duty** (the approval act names the OWNERS owner; quarterly audit). There is no EKS notice and no owner input | Resolved | PD-3 |
| QR-8 | MINOR | Revision 2's "derived only after human review" is **withdrawn**. EKP authority meanings are used unchanged (an AI-authored package is `generated`, and may stay `generated` when approved, as the EKP allows). The only package rule is "never `authoritative`" | Resolved | PD-1 |
| QR-9 | MINOR | The EKP §4 gates are mapped one by one to package equivalents; each deviation is named. `superseded_by` keeps its EKP meaning | Resolved | PD-2 |
| QR-10 | MINOR | Every S2 change is classified: existing v1 · v1.x amendment · v2 pull-forward · rejected | Resolved (X-1) | §6 |
| QR-11 | MINOR | The Membership source set is **re-derived** from every row the full scan selects, not limited to the six known sources. Horizon: the highest row at the re-scan commit (D-442 at baseline) | Resolved | §8 |
| QR-12 | MINOR | Every binding and guide that prescribes `--package` is listed, for one atomic change. The blast radius is corrected: an extra `--package` refuses **every** request | Resolved | §7.3 |
| QR-13 | MINOR | R-37/R-38 applied to every proposed mechanism: each is labelled **evidenced**, **required by an existing ruling** or **preventive**, with its justification and smaller alternative | Resolved | §9.1 |
| QR-14 | NIT | Reconciled with EKS-80 disposition (b): the pilot's **content** is never edited. Its supersession **annotation** is applied by the Membership commission at M-11 | Resolved | §8 |
| QR-15 | NIT | The EKS-99 story wording was corrected at `164e27faf` | Resolved | story |
| QR-16 | NIT | knowledge-graph labels portal packages `global` and reads only `includes`: a tooling dependency under L-PORTAL | Resolved | §3; §7.2 |
| QR-17 | NIT | The prerequisites list every PD needed. §0 claims only what the table shows | Resolved | §8; this table |
| QR-18 | NIT | **EKS owns a generic vocabulary input format; the product owns the content.** EKS reads only the keys under a named mapping and never interprets EKP fields | Resolved | §4.2 |

**Open findings:** none of QR-1 … QR-18 is left unaddressed. QR-1 and QR-3 leave **decisions and residual risk**, not unresolved analysis: the location choice (§3) and caller-controlled inputs at L1 (RQ-17).

## 1. Executive summary

**Problem [VERIFIED]:** EKS briefs an agent only from a package named by hand. The one package, the Membership pilot, is non-authoritative and has no owner. Its main source has gained 16 commits and rows D-426 … D-442 since its review. Every other context is refused.

**Five principles** (accepted by the reviewers in principle; **not ratified**):

| Principle | Made concrete by |
|---|---|
| P-A: packages are not sources of authority; item authority is the source's | PD-1, PD-10 |
| P-B: reuse the EKP lifecycle and OWNERS | PD-2, PD-3, PD-11 |
| P-C: the product supplies product knowledge to a product-independent EKS | PD-5, PD-12 |
| P-D: validation is a technical check, not an authority | PD-8 |
| P-E: Membership is a separate commission | PD-9 |

Further constraints (from the commission): no unnecessary infrastructure; a bounded, explicit consumer contract; EKS never depends on PublicDigit paths, rules or knowledge.

**Proposed decisions [PROPOSED]:**

| # | Revision 3 |
|---|---|
| PD-1 | Package authority is `generated`, `derived` or `provisional` in the EKP's unchanged meanings, and **never `authoritative`**. It describes the index, never the items. Approval certifies selection fidelity, never ratification |
| PD-2 | EKP `statuses.yaml` and the lifecycle §2 roles. The §4 gates are mapped to package equivalents, with named deviations |
| PD-3 | OWNERS is the single owner source. The owner check is a governance duty at approval and in the audit |
| PD-4 | **The Principal decides which approved text governs the home of briefing packages** (§3) |
| PD-5 | The npm script lists packages with the existing repeatable `--package`. No new option |
| PD-6 | Freshness is reported, never refused. Signals: per source file, per extract (under the S2 R-b normalisation, defined precisely), per missing source. History unavailable → notice. Its limits are stated. A narrow v2 pull-forward, or the smaller alternative |
| PD-7 | Six separate dimensions. Every valid package is delivered. **No new refusal reason.** An approval that is not verified counts as not approved |
| PD-8 | Product-independent `package check`, run at review, approval and before supply. It carries the history checks |
| PD-9 | The Membership transition, by the product (§8) |
| PD-10 | Approval = an act in a designated existing record, bound by `eks-package-digest/v1`. Verified **from HEAD only** at briefing time, for the selected context only. Failure → downgrade with a warning. **Preventive** (§9.1) |
| PD-11 | Supplied set ≠ stored set. Revisions are staged outside the supplied set. The consumer is unchanged |
| PD-12 | EKS owns generic input formats; the product owns the content. Governance inputs count only from committed content; effective inputs are recorded |

**Not being decided here:** the location (PD-4); K-1; Q4; EP-02 item (6); the A′ text; the canonical LCOM4 decision (D-S3-4); any implementation.

## 2. Evidence baseline [VERIFIED at `4d00afe4f` unless stated]

| # | Fact | Source |
|---|---|---|
| E-1 | **S2 v1, accepted with conditions** at `0f3d8ff48`. 12 elements (table l.76–89; element 10 has v2 "named maintainer (Option B)"). Format: "extend the existing package-manifest form … not a new registry" (l.53). Location deferred to Q1. **R-b: "quoted verbatim (markdown emphasis removed only)"** (l.168). No package-level `authority` or `approval` field | S2; EKS-80 |
| E-2 | M-7, an accepted deviation "recorded for the Q1 decision": lint ignores extra fields | pilot l.558; EKS-80 l.71 |
| E-3 | **Constitution:** "Reusable AI context is packaged as **Knowledge Packages** (`portal/packages/`) so the right bundle can be loaded for a task". AI knowledge enters as `generated`; **AI output never becomes `authoritative` without human review** | Constitution l.84–87 |
| E-4 | `portal/packages/README.md` (`approved`, `authoritative`) defines a package as a manifest listing knowledge documents by `knowledge_id`, for a task. Two reading-list manifests, unchanged since 2026-06-27 | README; `faa8d61e2` |
| E-5 | **knowledge-lint** reads only `knowledge_id`, `includes`, `includes_optional` from `portal/packages/*.yaml` (l.368–378, l.564–571). **knowledge-graph** registers each manifest as a node of type `package`, context **`global`**, with `includes` edges (l.59–67). Neither applies status, authority or `reviewed_by` gates to manifests. CI lint is warn-only | the scripts; workflow |
| E-6 | `statuses.yaml`: draft … archived (no idea/research); **status and authority are independent** ("an AI-generated doc can be `status: approved, authority: generated`"). `authorities.yaml`: `derived` = "Derived from an authoritative source (e.g. a generated index, a summary)" | the files |
| E-7 | lifecycle §2 roles; **§4: "Approved" = all `knowledge-lint` gates pass** (metadata, type/context/status/authority valid, traceability, no broken links, `reviewed_by`, single authoritative, graph valid, lint passes); §6 one authoritative per topic; §7. Card fields `reviewed_by`, `supersedes`, `superseded_by` (a document), `next_review` | lifecycle l.69–80; template |
| E-8 | OWNERS: domain-owner scope `docs/knowledge/domains/<context>/`; membership "(to assign)"; one person in three roles; **`approved` needs "Peer reviewer + (ARB / Chief Architect)"**; Constitution edits "ADR + ARB"; AI docs need human review to be promoted; quarterly audit | OWNERS |
| E-9 | **DEC-1 §8** (approved): "A new file is proposed **only** if none can serve"; "Burden of proof stays with the new structure (rulings R-37/R-38)"; **"Any new file stays under `pks/` (R-101); no new top-level folder"**; v2 deferred (automatic freshness engine, …). §14 criterion 4: the pilot is an EKS validation instance, "retired or handed over to the product" | DEC-1 l.236–247, l.382 |
| E-10 | **R-101 §1:** "`pks/` … the home of **machine-readable, product-owned Product Knowledge**", with `pks/engineering-path/` as its **only** sub-area. §3: PKS supplies inputs, EKS is product-independent. **§5:** not a general placement rule; lists existing PKS locations incl. `docs/pks` and `docs/knowledge`; no npm-script changes without R2; "any further structural change … requires its own ARB act". Precedent: `risk_rules.yaml` and `principles.yaml` were moved **out of `docs/pks/engineering-path/` into `pks/`** | ADR-AIP-LOG l.87 |
| E-11 | **R-37:** expansion needs evidence that the existing architecture was insufficient. **R-38:** no new concepts, standards, decisions or subsystems except through operational evidence; interpret existing rulings rather than add. **R-40 A1:** placement derives from object kind, knowledge type, lifecycle, authority and **canonical serialisation**; "never case-by-case discussion". **A3:** no moves in Phase A | ADR-AIP-LOG l.23, l.24, l.26 |
| E-12 | **Documentation Roots ADR (APPROVED, ARB Chair, 2026-08-01):** roots `docs/publicdigit`, `docs/knowledgeos`, `docs/pks` ("operational evidence"); "Domains are configuration"; its migration table maps `docs/knowledge/` cards by domain to the domain roots (l.121–123). It governs **documentation**. **Executable rule:** product-specific → domain root (`--domain=publicdigit` → `docs/publicdigit`, `--domain=pks` → `docs/pks`, both exit 0); cross-product research → PENDING (exit 2). The rule has **no serialisation or machine-input dimension** | ADR l.9, 52–58, 121–123, 203; `documentation-placement.yaml`; `doc-placement.php --list` |
| E-13 | Engine: the first malformed package refuses every request; a duplicate or unknown context → `MALFORMED_PACKAGE`; a reference held by two packages → `CONFLICTING_SCOPE`. Package `status` and `reviewed_at_commit` are required text, **carried but not evaluated**. **Unknown keys (e.g. a package `authority`) are kept and passed through to the output, not evaluated.** Package files are `.yaml`, or `.md` with **exactly one** YAML block | application l.27–39; domain l.325–348; `package_files.py` l.4–41 |
| E-14 | CLI: `--schema` and `--observations` are **single-valued** (a later value overrides an earlier one); `--package`, `--context`, `--path`, `--ref` are **repeatable** (`append`). **`npm run eks:briefing -- <args>` appends caller arguments** to the script's own | `briefing_cli.py` l.89–94; package.json l.31 |
| E-15 | Act records: the product decision record (header l.3 "PROPOSED discovery evidence. Not accepted, not ratified"; D-94 "ARB authority"; rows to **D-442**) and the ARB rulings log (append-only; R-101 is a product-knowledge act recorded there). **The decision record is also the pilot's main source** | the files |
| E-16 | **Freshness, measured** (from `4d165e7d9`):<br>• decision record **16** commits, D-425 → **D-442**;<br>• other 5 `authoritative_sources` **0**;<br>• `.claude/CLAUDE.md` since `4872c441d` **1**;<br>• the 10 listed `test_refs` **0** (*corrected; revision 2 said 1, from a glob wider than the list; QR-6*);<br>• `app/Contexts/Membership` **3**.<br>**All 34 extracts are present at HEAD after removing `**`**; 18 match without normalisation; no cited line moved | `git rev-list --count`; a read-only comparison script |
| E-17 | Use: Membership briefings planned the D-438/D-439 work; that work produced D-440 … D-442. A Governance briefing was refused (`MISSING_PACKAGE`) | local log; the plans |
| E-18 | Guides and bindings prescribing `--package`: `.claude/CLAUDE.md` A′ (l.16, "`--package` is required"); `developer_guide/eks_briefing/02` l.113, l.118; `04` l.82, l.87 ("`--package` is required"). The briefing-reminder hook text does not mention `--package` | grep |

## 3. Package placement (PD-4; QR-1, QR-16)

### 3.1 The classification first (per `.claude/CLAUDE.md` documentation discipline)

| Attribute | A briefing package |
|---|---|
| Purpose | the product's selection, extracts and judgement about governing knowledge, for one context, consumed by EKS |
| Type | an index with original product judgement; not a decision and not a source |
| Role | **machine input to EKS** (primary); human-readable secondarily |
| Steward | the context owner (PD-3) |
| Lifecycle | EKP statuses (PD-2) |
| Maturity | from draft to approved |
| Authority | never authoritative (PD-1) |
| Serialisation | YAML (`.yaml`, PD-10/§5.4) |

**[INFERRED]** By R-101 §1's own words, this is "machine-readable, product-owned Product Knowledge". By the Constitution's words it is also "reusable AI context … loaded for a task". **Two approved texts each describe it, and they name different homes.** The executable placement rule cannot settle this: it classifies documentation by scope and domain and has no serialisation dimension (E-12). R-40 A1 requires one, but it is not yet governed.

### 3.2 Options matrix

| | **L-PKS** `pks/packages/` | **L-PORTAL** `docs/knowledge/portal/packages/` | **L-PUBLICDIGIT** `docs/publicdigit/<sub>/` | **L-DOCSPKS** `docs/pks/<sub>/` | **L-DOMAIN** `docs/knowledge/domains/<ctx>/` |
|---|---|---|---|---|---|
| **1 Governing evidence for** | R-101 §1 classification ("machine-readable, product-owned Product Knowledge"); **DEC-1 §8 "any new file stays under `pks/`"** (approved); the `risk_rules.yaml` precedent (moved out of `docs/pks` into `pks/`) | **Constitution l.87** (Knowledge Packages live here); approved README; S2 l.53 "extend the existing manifest form"; M-7; R-101 §5 lists `docs/knowledge` as a PKS location | **The executable rule** for a product-specific artefact (`--domain=publicdigit` → exit 0); the Documentation Roots ADR (APPROVED); the ADR maps product `docs/knowledge/` cards here | the executable rule with `--domain=pks` (exit 0); a root labelled "PKS — Product Knowledge System" | the OWNERS domain-owner scope; the Constitution's isomorphism of `domains/<context>/` with `app/Contexts/` |
| **2 Governing evidence against** | R-101 permits only `pks/engineering-path/`; R-37 (insufficiency of the existing home not shown); R-38; a **second home for "Knowledge Package"** against the Constitution | **DEC-1 §8** under its literal reading ("any new file"); R-101 §1 places machine-readable product knowledge in `pks/`; the ADR schedules `docs/knowledge/` cards to migrate out (l.121–123); R-38 for a second artefact form | R-101 §1 (machine-readable product knowledge → `pks/`); DEC-1 §8; the Constitution; **the ADR governs documentation, and packages are primarily machine input** | the ADR defines `docs/pks` as **operational evidence** (observations); the same R-101 precedent moved machine-read PKS **out** of `docs/pks`; DEC-1 §8 | the Constitution names `portal/packages/`; DEC-1 §8; the ADR's migration; the domain folders hold Markdown cards |
| **3 Compatibility** | R-101 ✗ (needs a sub-area act) · DEC-1 §8 ✓ · Constitution ✗ (two homes) · ADR n/a · R-40 A1 ✓ in spirit (serialisation) | Constitution ✓ · DEC-1 §8 ? (depends on its reading) · R-101 §1 ✗ · ADR ~ (destination of migration) | ADR ✓ · rule ✓ · R-101 §1 ✗ · DEC-1 §8 ✗ · Constitution ✗ | rule ✓ · ADR meaning ✗ · R-101 precedent ✗ · DEC-1 §8 ✗ | weak against all four |
| **4 Acts needed** | **an ARB act** under R-101 §5/R-37 adding `pks/packages/` with the insufficiency evidence; **and** a Constitution amendment (ADR + ARB) or a **distinct artefact name** (e.g. "briefing package") | **a Principal reading or amendment of DEC-1 §8**; an amendment of the approved README (peer + ARB/Chief Architect); a Knowledge Manager lint-scope decision | **a classification decision** that packages are documentation (contradicting R-101 §1), plus a DEC-1 §8 amendment and a Constitution answer | a change to the ADR's meaning of `docs/pks`, plus a DEC-1 §8 amendment | a Constitution amendment plus DEC-1 §8 |
| **5 Tooling** | lint and graph do not scan `pks/` (no gate, no noise); PD-8 is the only check | lint registers the `knowledge_id` (harmless); **graph labels the package `global` and draws no edges** (QR-16; a fix to read `scope.context` would be a tooling dependency); PD-8 still needed | none read it; PD-8 only | none; PD-8 only | lint reads Markdown cards there; a YAML file there is not scanned **[UNVERIFIED]** |
| **6 Product independence** | unaffected: EKS receives paths from the npm script under every option | same | same | same | same |
| **7 Migration** | nil (nothing moves; the pilot stays; R-40 A3 respected) | nil now; **a later migration if the ADR's `docs/knowledge/` migration is executed** | nil | nil | nil now; migration risk as L-PORTAL |
| **8 Risks** | a second package concept; ARB not granted | DEC-1 §8 conflict; concept overload; future migration | misclassification; the second "home" problem | wrong lane | weakest basis |
| **9 Assessment [INFERRED]** | **strongest on the newest, most specific approved texts** (R-101 §1 and DEC-1 §8, both 2026-11-27) | **strongest on the oldest, most general text** (the Constitution) | follows the documentation rule but contradicts the classification | rejected: wrong meaning of the root | rejected: weakest |

### 3.3 Recommendation and the exact decision

**[PROPOSED] Recommendation: L-PKS, under a distinct artefact name ("briefing package"), by one ARB act.**

**Grounds:**
- It is the only option compatible with both 2026-11-27 approved texts (R-101 §1, DEC-1 §8).
- It follows the precedent of the same artefact class (machine-read PKS inputs moved into `pks/`).
- It needs **one** act, against two or three for the others.
- A distinct name removes the second-home conflict with the Constitution, so no Constitution amendment is needed. R-38's "interpret, don't add" is satisfied by a name, not a new concept.

**The strongest counter-argument:** the Constitution already names a home for "AI context bundles". Choosing L-PKS means accepting that a briefing package is a **different artefact** from a Knowledge Package (an index with judgement, not a reading list). The Principal should test that distinction rather than take it from this author, who has argued both sides in earlier revisions.

> **The decision the Principal must make:** *"Which approved text governs the home of EKS briefing packages: **R-101 §1 with DEC-1 §8** (→ L-PKS, an ARB act adding `pks/packages/`, and the artefact named 'briefing package'), or **the Constitution l.87** (→ L-PORTAL, with DEC-1 §8 read as 'any new structure' or amended, and the README amended)?"* L-PUBLICDIGIT is a third valid answer only if the Principal classifies packages as documentation.

No governing document is amended by this proposal.

## 4. Trust boundary and input ownership (PD-12; QR-3, QR-18)

### 4.1 The commission's model tested

The commission's model was: **product-owned configuration → validator → package verification → EKS consumer.**

**It is inaccurate in one respect [VERIFIED, E-14]:** configuration does not flow from the product to EKS directly. It flows **product (package.json, committed) → npm → caller (the agent) → CLI arguments → EKS**. The caller can:
- append further values to repeatable options;
- override single-valued options;
- call the CLI directly without npm.

EKS cannot tell which argument came from the product. **The product's configuration is a convention at L1, not an enforced boundary.**

### 4.2 The revised model

```
TRUST ANCHOR (committed in git; reviewable)          CHANNEL (caller-controlled)        EKS (product-independent)
────────────────────────────────────────────          ───────────────────────────        ──────────────────────────────
package.json eks:briefing (product configuration)  ─► npm ─► agent ─► CLI args ──────►   adapters: read files
<PD-4 location>/<ctx>.yaml (packages)                                                     ├─ committed-content check (git, HEAD)
schema/statuses.yaml, schema/authorities.yaml                                             ├─ approval verification (PD-10)
approval record (ARB log / decision record)                                               ├─ notices, downgrade (PD-7)
                                                                                          └─ observation: EFFECTIVE inputs,
                                                                                             each "committed-unmodified" or not
L2 (NOT AUTHORISED): compare the observation's effective inputs with package.json → flag deviations
```

| Question (commission §4) | Answer [PROPOSED] |
|---|---|
| Who owns the product configuration? | **The product:** package.json scripts (R2 approval to change) and the files they name |
| Who owns the vocabulary and input format? | **EKS owns the format** (generic: "a YAML file and a top-level key; the allowed values are the keys of that mapping"; an explicit value list for the approved statuses). **The product owns the content** (`statuses.yaml` with key `statuses`). EKS never reads `order`, `settled` or any EKP field semantics (QR-18) |
| How does the validator receive configuration? | the same arguments as the briefing, from a product npm script (`eks:package-check`) |
| Can a caller override or extend inputs? | **Yes** (E-14). Stated, not hidden |
| Is the caller trusted? | **Semi-trusted at L1:** expected to follow the instruction, never verified (as for the whole L1 integration) |
| Enforceable or convention? | **Convention plus detection at L1.** Prevention needs L2 (an approved CI or hook check), which is not authorised |
| How is accidental or unintended substitution prevented? | (1) **Approval counts only against committed, unmodified content:** the approval record is read from `HEAD`, and the package file must equal its `HEAD` version, otherwise "approval not verified: uncommitted changes". An agent therefore cannot create a verified approval in the working tree. (2) Vocabulary or approved-status inputs that are uncommitted or modified give a **warning** in the briefing |
| How is configuration integrity verified? | The observation records each effective governance input with its path and whether it was committed and unmodified at HEAD (precedent: `package_sources` is already recorded). Comparing it with package.json is an L2 check |
| How does the product stay responsible? | It authors and commits packages, vocabularies and acts, and its npm script names them |
| How does EKS stay product-independent? | EKS hard-codes no path, vocabulary value, status meaning or record name; every one arrives as data (R-101 §3) |

**Residual [stated, RQ-17]:** a caller can point EKS at a different **committed** approval record or vocabulary file. Committed content is visible and reviewable in git; detecting that at use time needs L2.

## 5. Approval and refusal semantics (PD-7, PD-10; QR-2, QR-4, QR-5)

### 5.1 Alternatives compared

| # | Mechanism | Reliability (shallow clone, squash/rebase, missing history, edits) | Integrity | Cost | Verdict |
|---|---|---|---|---|---|
| V-1 | Revision 2: briefing-time refusal `APPROVAL_UNVERIFIED`, history checks | **fragile:** refuses on shallow clones, rewritten history, any edit; scope unspecified | high | medium | **withdrawn** |
| V-2 | Display only: show the claimed status and reference, unverified | always available | **low:** self-declared status | nil | rejected as primary; the fallback if PD-10 is not ratified |
| V-3 | Validator at approval time only; the briefing trusts the status | available | medium: verified once, then any edit passes | low | insufficient alone |
| **V-4** | **Briefing-time verification from HEAD only, content-bound by digest; failure → downgrade to "not approved" with a warning; selected context only.** History checks (ancestor, act commit) in the validator at approval time (V-3 as well) | **robust:** needs only the HEAD commit (present in a depth-1 clone); squash and rebase are irrelevant; an edit voids approval, which is correct, and the package is **still delivered** | high for "is this exact content named by a committed act in a designated record" | low | **[PROPOSED]** |
| V-5 | Refusal scoped to the selected context (V-1, narrowed) | still fragile on edits | high | medium | rejected: an unverified approval is not a reason to withhold knowledge that would be delivered without the claim |

**Why downgrade and not refuse [INFERRED]:** "fail closed" for **authority** means that, without proof, the package is treated as **not approved**. It does not mean withholding delivery. The same package without an approval claim is delivered today (the pilot). A forged or broken approval therefore gains nothing, and nothing is taken away from the consumer. **The consumer's refusal contract stays exactly as today:** no new refusal reason (PD-7).

### 5.2 PD-10 specification (V-4) [PROPOSED; preventive, §9.1]

| Item | Specification |
|---|---|
| **What is verified** | that **this exact package content** (digest) is named by an **act** in a **designated approval record**, as committed at HEAD |
| **Reference** | `approval: {record: <path>, act: <id>, digest: "eks-package-digest/v1:sha256:<hex>"}` (the act's commit is recorded too, for the validator) |
| **The act must state** | `knowledge_id`; the digest string; full `reviewed_at_commit`; the OWNERS owner; the human peer reviewer; carried conflicts and their rule (e.g. K-1) |
| **Briefing-time checks (HEAD only)** | (1) the record is in the supplied approval-record set; (2) the record is tracked, and `git show HEAD:<record>` has a row beginning `\| <act> \|` containing the `knowledge_id` and the digest string; (3) the package file is tracked and unmodified against HEAD; (4) the recomputed digest equals the quoted one |
| **Approval-time checks (validator; may use history)** | the checks above, plus: the act commit is a full hash and an ancestor of HEAD; `reviewed_at_commit` is full and an ancestor; provenance and extracts (PD-8) |
| **Outcome** | all pass → "approved (act <id>; selection approved, not a source of authority)". Any fail or unavailable → **delivered as not approved**, with the warning "approval claimed but not verified: <reason>". **Never a refusal** |
| **Scope** | **only the package of the selected context** is verified. Other loaded packages are not evaluated for approval, so **unrelated contexts are unaffected** |
| **Shallow clone / missing history / squash / rebase** | no effect at briefing time (HEAD only). The validator reports them at approval time |
| **Abbreviated or invalid reference** | "not verified: invalid reference" → downgrade |
| **Content edits** | the digest changes → not verified → downgrade. A new approval needs a new act (records are append-only) |
| **Record edits** | only the presence of the row's id, `knowledge_id` and digest is checked; unrelated edits do not matter. Removing the row → downgrade |
| **Repository changes during a review** | approval is per HEAD: deterministic for a given commit; the observation records HEAD |
| **CI vs local** | identical (HEAD only), except the validator's history checks, which need full history and say so |
| **No new authority** | the act is in an **existing** record; EKS only cross-references |

### 5.3 Which record (QR-4) [PROPOSED]

| Record | For | Against |
|---|---|---|
| **The ARB rulings log** | ARB-owned; append-only; unambiguous authority; precedent R-101 (a product-knowledge act); **not a package source**, so no freshness noise | a platform log (`engineering/`) carrying product approvals. R-37 restricts `engineering/` edits, but rulings are appended there in practice (R-101, 2026-11-27) |
| The product decision record | where Principal product acts live (D-94, D-438 …) | header "Not accepted, not ratified" (K-1); **it is the Membership package's main source**: an approval row would fire Signal 1 on its own package |

**Recommendation:** the ARB rulings log. The product decision record is acceptable **only after K-1 is decided**. **The Principal designates the record(s)** (it is a product input, PD-12).

### 5.4 Digest specification (QR-5) [PROPOSED]

- **Name and version:** `eks-package-digest/v1`.
- **Bound content:** the package **as EKS consumes it**: the parsed YAML mapping, minus the top-level keys `status` and `approval` (so writing the approval and status does not change the digest; no circularity).
- **Canonical form:** JSON with sorted keys, separators `,` and `:`, UTF-8, non-ASCII kept, no trailing newline; sha256, lowercase hex.
- **Consequences:**
  - comments and YAML formatting are not bound (approval binds meaning, not bytes);
  - any change of meaning voids approval.
- **Narrative:** governed packages are **`.yaml` files**, so nothing EKS-relevant lies outside the bound content. The `.md` form (one YAML block) stays for pilots and drafts. An `.md` package with an approval claim is **not verified** ("narrative not bound").
- **Format change:** a new version string (`…/v2`). Acts quoting v1 keep verifying while EKS supports v1. Retiring a version requires re-approval, announced by the Principal.

### 5.5 PD-7: the six dimensions (revised)

| Dimension | Determined by | Outcome |
|---|---|---|
| Validity | the engine's parse (unchanged) | invalid → today's refusals |
| Maturity | `status` against the supplied vocabulary | notice |
| Authority | package `authority` against the supplied vocabulary; `authoritative` → **warning "a package is never authoritative; treated as generated"** | notice or warning |
| Approval | status in the supplied approved set **and** PD-10 verified | approved, or downgraded with a warning |
| Delivery eligibility | **every valid package** | delivered |
| Refusal | **unchanged from today** | no new reason |

- **The pilot:** delivered as today, with notices: status not in the vocabulary; authority not declared (treated as `generated`).
- **Vocabulary not supplied:** notice; nothing is treated as approved.
- **Missing governance information:** reported, never assumed, never refused.

## 6. S2 contract: changes classified (QR-10)

| Change | Class | Note |
|---|---|---|
| Extracts verbatim with "markdown emphasis removed only" | **Existing S2 v1** (R-b l.168) | precise definition proposed: `eks-extract-normalisation/v1` removes `**` and `__` from the **source** before the comparison; extracts contain none. The pilot needs only `**` (E-16). Other markers → a v2 of the normalisation |
| Package-level `status` (required text) | **Existing engine contract** (not in the S2 element table) | made explicit as a v1.x clarification |
| Package-level `authority` (never `authoritative`) | **S2 v1.x amendment** | PD-1 |
| `approval` reference | **S2 v1.x amendment** | PD-10 |
| `reviewed_at_commit` full-hash rule (for `reviewed`+) | **S2 v1.x amendment** (element 11 precision) | PD-6 |
| Named owner via OWNERS | **v2 pull-forward** of element 10 (Option B) | PD-3; needs explicit acceptance |
| Freshness notices (signals 1–3) | **v2 pull-forward** of element 5 ("automatic freshness engine") | PD-6, or the smaller alternative |
| Consumer output: notices and warnings | **engine contract change** (additive); S2 §2.4 duties unchanged | PD-7 |
| `superseded_by` at package level | **existing EKP meaning** (names the newer package revision) | PD-2 |
| `.yaml` required for governed packages | **v1.x amendment** | PD-10 |
| Cross-context packages; conflict resolution | **deferred v2** | — |
| `authority: authoritative` for packages; refusal on staleness; new approval register | **rejected** | — |

**S2 is not changed by this proposal.** The amendments need a separate acceptance act (ID-12).

## 7. Proposed decisions PD-1 … PD-12 (reconciled)

### 7.1 Decisions

- **PD-1, authority (QR-8).** Package `authority` ∈ {generated, derived, provisional}, in the EKP's unchanged meanings. An AI-authored package is `generated`, and the EKP permits it to stay `generated` when approved. `derived` fits "a generated index … derived from an authoritative source"; whether it applies to mixed-authority sources is the Knowledge Manager's reading (ID-8), and `generated`/`provisional` serve meanwhile. **The single package rule: never `authoritative`** (S2 §2.1; a package-specific rule, labelled as such). The human review needed for approval is the **existing** OWNERS requirement (peer reviewer + ARB/Chief Architect), not a new rule. Approval certifies **selection fidelity under the stated rules, never the ratification of any decision**; S2 §2.4 duties are unchanged.
- **PD-2, lifecycle (QR-9).** Statuses from `statuses.yaml`; roles from lifecycle §2. EKP §4 gates mapped for packages:

  | EKP §4 gate | Package equivalent | Deviation? |
  |---|---|---|
  | metadata complete | S2 shape + PD-8 | substitute check (lint does not see YAML packages) |
  | type/context/status/authority valid | PD-8 against the supplied vocabularies; context in the schema | substitute |
  | traceability complete | provenance resolves; extracts verbatim (PD-8) | substitute, stricter |
  | no broken links | provenance files exist at `reviewed_at_commit` | substitute |
  | `reviewed_by` | stated in the approval act (and optionally a package `reviewed_by`) | **deviation:** recorded in the act |
  | single authoritative | n/a (packages are never authoritative) | n/a |
  | graph valid | n/a under L-PKS; under L-PORTAL the graph labels it `global` (QR-16) | n/a or tooling |
  | lint passes | PD-8 passes | **deviation:** a different checker |

  "Approved" for a package = the mapped gates + a PD-10 act. `baseline`/`frozen` have no package-specific meaning in v1. `superseded_by` keeps its EKP meaning (the newer revision).
- **PD-3, ownership (QR-7, QR-15).** The OWNERS row is the single source; the package `owner` field is advisory. **The owner check is a governance duty:** the approval act names the OWNERS owner; the approver confirms it; the quarterly audit catches later loss of an owner. **No EKS notice and no owner input** (that would require parsing a Markdown product file, or a new input). The domain-owner scope extension is an OWNERS change (ID-9).
- **PD-4, location:** §3.3.
- **PD-5, supply binding:** the npm script lists packages with the repeatable `--package` (R2). No new option.
- **PD-6, freshness.** As revision 2, plus:
  - **signals:** (1) per source file, information; (2) per item, "extract no longer verbatim at HEAD" under `eks-extract-normalisation/v1`, a warning, critical items marked; (3) per source, missing at HEAD, a warning;
  - **sources covered:** item provenance, `authoritative_sources`, `external_dependencies` (against their own `assessed_at_commit`), `test_refs`;
  - history unavailable → a notice;
  - uncommitted changes ignored;
  - every freshness section states **"cannot detect new relevant decisions"**.

  Never a refusal. **Smaller alternative:** only `reviewed_at_commit`, HEAD and signal 1 in the briefing; signals 2–3 in PD-8 at review.
- **PD-7, delivery:** §5.5.
- **PD-8, validator:** `package check` (product-independent; inputs as PD-12), run by the product at review, before approval and before supply. It checks shape, provenance at `reviewed_at_commit`, extracts under the normalisation, full and ancestor hashes, vocabularies, the approval reference with history, and computes the digest (`--digest`). **A technical check, never an authority;** it replaces the lint gates as mapped in PD-2.
- **PD-9, Membership:** §8.
- **PD-10, approval:** §5.2–5.4.
- **PD-11, supply.** Supplied set (what the npm script lists; at most one package per context) ≠ stored set:
  - revisions are drafted in files not listed;
  - the approved file stays supplied until a new approved revision replaces it **in one commit**;
  - old revisions live in git history (or EKP `archive/`).

  Consumer unchanged. **Correction (QR-12):** a duplicate claim refuses **every** request, not only the context concerned. Per-context fail-closed remains a later, optional, separately authorised change (ID-6).
- **PD-12, inputs:** §4.2. EKS owns generic formats; the product owns the content. Effective inputs are recorded. Approval counts only against committed content.

### 7.2 Implementation dependencies (none authorised; each test-first and separately authorised)

| ID | Dependency | For |
|---|---|---|
| ID-1 | Notices and supplied vocabularies (generic format) | PD-7, PD-12 |
| ID-2 | `package check`: git ports, normalisation v1, digest v1, history checks | PD-8, PD-10 |
| ID-3 | Briefing-time approval verification (HEAD only; downgrade; selected context); effective inputs in the observation | PD-10, PD-12 |
| ID-4 | Freshness (chosen form) | PD-6 |
| ID-5 | npm script lists packages and runs the check (**R2**) | PD-5, PD-11 |
| ID-6 | Per-context fail-closed (optional) | PD-11 |
| ID-7 | The PD-4 act (§3.3) | PD-4 |
| ID-8 | Knowledge Manager reading of `derived` | PD-1 |
| ID-9 | OWNERS scope extension; owners assigned | PD-3 |
| ID-10 | A′ and guide amendments, atomic with ID-5 (§7.3) | QR-12 |
| ID-11 | EP-02 item (6) adoption | change trigger |
| ID-12 | Acceptance of the S2 v1.x amendments and v2 pull-forwards (§6) | §6 |
| ID-13 | knowledge-graph reads `scope.context` (only under L-PORTAL) | QR-16 |
| ID-14 | L2: compare effective inputs with package.json (**not authorised; blocked with EKS-62 … 64**) | QR-3 residual |

### 7.3 Migration and documentation dependencies (QR-12)

When ID-5 lands, **in the same commit**:

| File | Location | Change needed |
|---|---|---|
| `.claude/CLAUDE.md` A′ | l.16 | drop "`--package` is required" and the pilot path; tell agents **not** to pass `--package` (a duplicate claim refuses every request). Separate Principal approval of the text |
| `developer_guide/eks_briefing/04_agent_integration.md` | l.82, l.87 | the same |
| `developer_guide/eks_briefing/02_cli_and_observation.md` | l.113, l.118 | examples via the npm script's package set |
| `developer_guide/eks_briefing/00_index.md` | — | status line |
| `developer_guide/eks_briefing/01` | — | notices, downgrade, digest (with ID-1/ID-3) |
| A new guide for `package check` | — | with ID-2 |
| `portal/packages/README.md` | — | only under L-PORTAL |

**No file moves** (R-40 A3); the pilot stays in place.

## 8. Membership transition (requirements only; not authorised; QR-11, QR-14, QR-17)

**Performer:** the product. The OWNERS Membership owner is accountable. An author (AI permitted) works under the owner's commission. A human peer reviewer who is not the author reviews. The approver records the act. **Not the EKS investigation** (DEC-1 §14 criterion 4).

**Pilot:** its **content is never edited, moved or promoted.** Per EKS-80 disposition (b), its **supersession annotation** is applied by the Membership commission at M-11, as a lifecycle annotation on the mutable part (ES-004.3), when the product package is supplied.

**Prerequisites:**
- **ratified:** PD-1, PD-2, PD-3, PD-4, PD-5, PD-7, PD-8, PD-10, PD-11, PD-12 (PD-6 for freshness);
- **implemented:** ID-1, ID-2, ID-3;
- **governance:** ID-7, ID-9 (owner), ID-12;
- **K-1:** decided, or carried under M-6.

| # | Requirement | Evidence |
|---|---|---|
| M-1 | Owner named in OWNERS; named in the act | OWNERS change |
| M-2 | **Full-record scan**: D-1 … the highest row at the re-scan commit (**D-442 at baseline**; it includes D-438 … D-442), with an exclusion basis for every row not taken | decision list; exclusion table |
| M-3 | **Source set re-derived:** every document a selected row approves or cites as governing (e.g. D-439 → the S-4 tactical design plan; D-440 → the S-4 review), plus the six existing sources and G-5's legacy scope; each kept or excluded with a reason | `authoritative_sources` with derivation |
| M-4 | R-c, R-a, R-b and C-1 (b) re-applied to every item | critical set and justifications |
| M-5 | `external_dependencies` reassessed (`.claude/CLAUDE.md` changed at `a589db3f8`) | new `assessed_at_commit` |
| M-6 | **K-1:** decided, **or carried under a dual-reading rule** (both readings, the critical set under each, a notice in every briefing, re-derivation when K-1 is decided) | decision row or act text |
| M-7 | G-1, G-2, G-4, G-5, G-6 dispositioned; G-7 closed by M-2 | gaps |
| M-8 | `reviewed_at_commit` = full hash of the re-scan commit; PD-8 passes | validator output |
| M-9 | Human peer review; independent fresh-context review; findings dispositioned | reports |
| M-10 | Approval act (PD-10) in the designated record | act row; verification |
| M-11 | **One commit:** npm script lists the product package (not the pilot); A′ and guides amended (§7.3); pilot supersession annotation | diff; tests; Principal text approval |

## 9. Risk register

| # | Risk | L / I | Mitigation | Residual |
|---|---|---|---|---|
| RQ-1 | No owners assigned | high / high | M-1 first | by design |
| RQ-2 | "Approved" read as "authoritative" | medium / high | PD-1 wording; S2 §2.4 | L1 |
| RQ-3 | Freshness noise | high / low | per-file information; warnings only on extract drift (0 today) | some |
| RQ-4 | Silent drift after approval | medium / high | PD-6; owner duty; audit | RQ-10 |
| RQ-5 | The PD-4 act is not made | medium / medium | every option names its act | — |
| RQ-6 | False confidence from the validator | medium / medium | technical role only | — |
| RQ-7 | K-1 unresolved | medium / medium | M-6 | conditional set |
| RQ-8 | Parallel governance | low / high | existing records, vocabularies, OWNERS | — |
| RQ-9 | Creep into v2 | medium / medium | §6 lists every pull-forward | — |
| RQ-10 | Planning feedback loop (E-17) | high / high | stated in every freshness section; owner re-scan | not mechanically detectable |
| RQ-11 | Cross-context references → `CONFLICTING_SCOPE` | medium / medium | reference, never copy | observe |
| RQ-12 | Role collapse | high / medium | peer ≠ author | single-human project |
| RQ-13 | A committed forged or AI-written act | low / high | designated record; digest; committed-only; git review | existence, not authorship |
| RQ-14 | Blast radius: one bad or duplicate listed file refuses every request | medium / high | PD-8 before supply; PD-11; A′ "do not pass `--package`" | until ID-6 |
| RQ-15 | Shallow or rewritten history | medium / low (revision 3) | HEAD-only verification; notices | validator needs full history |
| RQ-16 | De facto authority through exclusions | medium / high | S2 §2.4 repeated in the approved notice | L1 |
| **RQ-17** | **Caller-controlled inputs** (QR-3) | medium / medium | committed-only approval; effective inputs recorded; warnings | **needs L2 (ID-14)** |
| **RQ-18** | **Conflicting approved texts on placement** | high / medium | §3 names the conflict and the deciding question | the Principal's decision |
| **RQ-19** | **Digest format lock-in** | low / medium | versioned digest | re-approval on retirement |

### 9.1 Burden of proof (R-37/R-38; QR-13)

| Mechanism | Class | Justification | Smaller alternative |
|---|---|---|---|
| PD-6 freshness | **evidenced** | E-16/E-17: a stale package was used to plan the very work that made it staler | the smaller alternative (§7.1) |
| PD-8 validator | **evidenced** | the S2 contract's revision history records reference and precision defects found by reviews and corrected by hand (S2 l.6, revision 3.5: "M-4 stale references"; 3.3: "authority per provenance label"); S2's "may rely on" guarantees are otherwise author-asserted | none smaller that makes S2 §2.4 true |
| PD-10 approval reference | **preventive** (no forged approval observed) | without it, "approved" would be the only governance claim in a briefing that no one can check, and AI agents author packages | V-2, display only (if not ratified) |
| PD-11 supplied ≠ stored | **required by existing code** | the engine's one-package-per-context and fail-closed rules (E-13) | none |
| PD-12 inputs | **required by an existing ruling** (R-101 §3) | otherwise EKS would hard-code product vocabularies | none |
| L-PKS (PD-4) | **expansion** (R-37) | evidence: R-101 §1's classification, DEC-1 §8 and the precedent; **insufficiency of the portal is argued as a classification difference, not demonstrated by an incident** | L-PORTAL |

## 10. Ratification matrix and open questions

| Decision | Principal act | Interlocked with |
|---|---|---|
| The five principles | ratify / amend | — |
| PD-1, PD-2, PD-3 | ratify / amend / reject | PD-3 ↔ ID-9 |
| **PD-4** | **choose the governing text (§3.3)** | ID-7 |
| **PD-5, PD-7, PD-10, PD-11, PD-12** | **ratify as one group** (one operational contract) | each other |
| PD-6 | full model or smaller alternative | ID-12 (v2 pull-forward) |
| PD-8 | ratify | PD-10 |
| PD-9 | ratify the requirements | all prerequisites |
| §6 amendments | accept / reject (ID-12) | PD-1, PD-6, PD-10 |
| Approval record | designate (§5.3) | K-1 |

**Open questions:**
1. PD-4: which governing text prevails?
2. Who is the Membership owner? Who owns the shared `elections / election` package?
3. Knowledge Manager: `derived` for mixed-authority sources?
4. May the approver also be the human peer reviewer?
5. PD-6: full or smaller?
6. K-1: decide, or carry under M-6?
7. EP-02 item (6): adopt now?
8. ID-6: wanted?
9. Approval record: ARB log, or the decision record after K-1?

## 11. Proposed implementation sequence after ratification (not authorised)
1. Governance: ID-7, ID-9, ID-8, ID-12, approval-record designation.
2. EKS ID-1 (notices, vocabularies). RED → GREEN; guides.
3. EKS ID-2 (`package check`). RED → GREEN; a new guide.
4. EKS ID-3 (approval verification, effective inputs). RED → GREEN.
5. EKS ID-4 (freshness). RED → GREEN.
6. Product ID-5 + ID-10, in one commit, when a package is ready.
7. Membership commission (§8).
8. Optional ID-6; L2 (ID-14) only with EKS-62 … 64.

## 12. Relation to the LCOM4 gap (unchanged from revision 2)

| Item | Blocked by | Relation to Q1 |
|---|---|---|
| Canonical LCOM4 decision (D-S3-4 / SC-2) | a Principal decision, not yet commissioned | none |
| EKS-86 implementation | D-S3-4 | none for its acceptance (fixtures, `expected.json`) |
| Q1 ratification | the Principal | — |
| LCOM4 outside Membership | Q1 **and** EKS-86 | packages gate coverage |

**The step that closes the Principal's LCOM4 gap is D-S3-4.** It can run in parallel with Q1.

## 13. Independent review requirements

A fresh-context, read-only reviewer with no access to the author's session must:
- read revision 3, the revision-2 review and the sources;
- assess QR-1 … QR-18 (resolved or not);
- **actively falsify** the placement (§3), approval (§5), trust boundary (§4) and delivery/refusal design;
- separate factual errors, architectural deficiencies, inconsistencies and optional improvements;
- give a verdict.

It must not modify the repository.

## 14. Scope and authority statement

**Revision 3 is a proposal only.** Nothing is ratified, implemented or promoted. The pilot, the Membership sources, the S2 contract, the Constitution, the Documentation Roots ADR, the placement rules, OWNERS, the methodology, the engine, the CLI, the npm script, the validator, the classifier, the hook, the bindings and `.claude/settings.json` are unchanged. **The decision gate is the Principal's.**
