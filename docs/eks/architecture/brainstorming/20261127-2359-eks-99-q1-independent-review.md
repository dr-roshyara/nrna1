# EKS-99 — Q1 proposal: independent review (verbatim)

- **Recorded by:** the author of the proposal, verbatim from the reviewer's returned text. The reviewer was read-only and wrote no repository file.
- **Reviewer:** a fresh-context `kos-theory-reviewer` subagent. It is the same model family as the author, not a human, and had no access to the author's session.
- **Brief:** the commission's §13, widened with the Principal's "Independent Principal DDD Architecture Review of EKS-99 Q1" deliverables.
- **Subject:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` (commit `3d14ccce1`).
- **Verdict:** **RETURN FOR REVISION** (narrow revision, not new discovery).
- **Author's spot-checks** (confirmed against the original sources):
  - **QF-1:** `Knowledge-Constitution.md:87` places Knowledge Packages in `portal/packages/`.
  - **QF-2:** pilot l.558, M-7: "knowledge-lint does not reject extra fields … recorded for the Q1 decision".
  - **QF-3:** ADR-AIP-LOG R-101 §5: "This ruling does NOT: … establish or resolve a general placement rule".

---

## 1. Executive verdict: RETURN FOR REVISION (narrow revision, not new broad discovery)

**Central question: can the Principal ratify the package-supply architecture now?** Not as written. The broad direction holds up:
- packages are not a source of authority;
- the EKP lifecycle and OWNERS are reused;
- the PKS → EKS dependency direction is kept;
- the product supplies the package set;
- there is no new registry;
- the Membership transition is a separate commission.

Several individual decisions cannot be ratified in their current form:

1. **PD-4's option analysis is materially incomplete and tilted** (QF-1, QF-2, QF-3):
   - It leaves out the Knowledge Constitution's own statement that **Knowledge Packages live in `portal/packages/`** (`Knowledge-Constitution.md:87`).
   - It overstates A2's cost. Lint already ignores extra fields, which is the S2 accepted deviation M-7, "recorded for the Q1 decision".
   - It reads R-101 as a placement rule. R-101 §5 expressly says it is not one.
   - It reverses R-37's burden of proof.
2. **PD-7 contradicts itself.** Its refusal rule would refuse the pilot that it says "stays usable" (QF-4).
3. **PD-6's precision claim is not supported by the evidence** (QF-5):
   - Every Membership item cites one 446 KB file, so per-item mapping gives no discrimination.
   - It leaves out `external_dependencies` and `test_refs`.
   - It leaves the main reproducibility edge cases unspecified: shallow clones, squash or rebase, abbreviated hashes, non-ancestor commits.
4. **PD-1's conclusion holds, but two parts of its reasoning are wrong or incomplete** (QF-6):
   - The EKP §6 violation claim is overstated.
   - It conflicts with the reused EKP/OWNERS rule that AI-generated knowledge enters as `authority: generated`. M-6 sets `derived` before any human review.
5. **The reused lifecycle is incomplete against the actual one-package-per-context engine** (QF-7):
   - Superseded files and revision drafts would collide in the directory.
   - One malformed package would refuse every briefing in every context.
6. **Approval integrity:** `status: approved` is self-declared text that any author, including an AI, can write. Nothing checks it against an approval act (QF-8).
7. **Product independence:** PD-7 and PD-8 would make EKS validate against EKP vocabularies, which are PublicDigit files, unless those vocabularies are supplied as inputs (QF-9).

None of these needs new discovery. Every one is fixable in a revision. A partial ratification of principles now is defensible (see §10).

## 2. Evidence verification

| # | Claim in the proposal | Result | Evidence |
|---|---|---|---|
| V-1 | S2 has 12 elements, a consumer contract, an authority-conflict policy and external-dependency traceability; location deferred (Q1); two candidates; DeepSeek favoured the portal | **VERIFIED** | S2 §2.3 (l.76–89), §2.4 (l.102–137), §4 Q1 (l.277–281). *Omitted:* S2 was **accepted with conditions** at `0f3d8ff48`, and Q1, K-1 and Q4 remain open (EKS-80 l.67–91). The proposal does not cite the acceptance or its accepted deviation **M-7** (pilot l.558: "knowledge-lint does not reject extra fields, so Q1's cost may be smaller … recorded for the Q1 decision") |
| V-2 | S2 candidate path `pks/<product>/packages/` | VERIFIED. PD-4 then silently drops the `<product>` segment (`pks/packages/<context>.yaml`) | S2 l.278 |
| V-3 | DEC-1 §8: new files under `pks/`, no new top-level folder; no new schema language, registry or framework; v2 deferrals | **VERIFIED** | DEC-1 l.244–246 |
| V-4 | DEC-1 §9 Amendment B: item (6) is a proposed addition; frozen v1.0 remains authoritative | **VERIFIED** | DEC-1 l.257 |
| V-5 | EP-02 item (6) is absent from `Implementation_Process_v1.1_Draft.md` | **VERIFIED** | No "knowledge impact" or "(6)" match at `80d996e01` or `3d14ccce1`. The EP-02 report format has items (1)–(5) only (l.122) |
| V-6 | EKP: two dimensions, statuses, authorities, roles, guards, §6, §7 | **VERIFIED, with a gap.** `lifecycle.md` l.30 lists `idea → research → …`, but the controlled vocabulary `schema/statuses.yaml` has **no `idea` or `research`** (draft…archived only). PD-7's "outside the EKP vocabulary" does not say which list governs | lifecycle.md l.30, 47, 64–65, 98, 110; statuses.yaml |
| V-7 | OWNERS: Knowledge Manager named; adjudication and shared assigned; membership "(to assign)" | **VERIFIED.** *Omitted:* the domain-owner scope is `docs/knowledge/domains/<context>/` (l.13). The approval row requires a **peer reviewer** plus ARB/Chief Architect (l.33). AI-generated docs "require human review to be promoted" (l.46). EKP already has `next_review` and a "stale baselines" audit (l.40–41) | OWNERS |
| V-8 | The portal manifests are reading lists; only lint and graph read them; unchanged since 2026-06-27 | **VERIFIED** (`faa8d61e2`, 2026-06-27; knowledge-lint.php l.369, l.564 read only `knowledge_id` and `includes`). *Omitted:* the Constitution (l.87) and `portal/packages/README.md` (`status: approved, authority: authoritative`) define Knowledge Packages as AI context bundles "so the right bundle can be loaded for a task" | as cited |
| V-9 | Knowledge-lint CI is warn-only | **VERIFIED** | `.github/workflows/knowledge-lint.yml` (`continue-on-error: true`) |
| V-10 | R-101 content | **VERIFIED** (ADR-AIP-LOG l.87). *Omitted:* §5 says R-101 does **not** "establish or resolve a general placement rule" and does not permit "package.json or npm-script changes (separate R2 approval)" | R-101 §4–5 |
| V-11 | Placement registry roots; `docs/pks/` holds dated observations and candidates | **VERIFIED** (it also holds some reports) | documentation-placement.yaml l.7–16; `ls docs/pks` |
| V-12 | Briefing core: all packages loaded; one per context; duplicate or unknown context → `MALFORMED_PACKAGE`; missing → `MISSING_PACKAGE`; `status` and `reviewed_at_commit` carried as text | **VERIFIED** | application/briefing.py l.27–39; domain/briefing.py l.324–348, l.425, l.452. *Not stated:* the **first** malformed package refuses the **whole** request, whatever context was asked for (application l.31–38) |
| V-13 | npm `eks:briefing` passes `--schema` and `--observations`, no package; A′ requires `--package` | **VERIFIED** | package.json l.31; `.claude/CLAUDE.md` l.16. *Omitted:* `--package` is **already repeatable** (`briefing_cli.py:91`, `action="append"`). The npm script already passes a `docs/knowledge/` product file to EKS (`--schema`) |
| V-14 | Pilot facts: status text, owner text, `reviewed_at_commit 4d165e7d9`, 16 decisions all critical, K-1, the six gaps, `criticality_depends_on` = {K-1, G-6} | **VERIFIED** | Parsed yaml block at `3d14ccce1`. Package-level `authority` is absent (`None`). All 16 provenances cite the same file |
| V-15 | 13 commits touch the decision record and 0 touch `app/Contexts/Membership`, since `4d165e7d9` | **VERIFIED** | `git rev-list --count 4d165e7d9..3d14ccce1 -- <record>` = 13; `-- app/Contexts/Membership` = 0 (same at `80d996e01` and HEAD `89c147aba`). *Understated:* D-438 ("minimum Membership capability gate") and D-439 ("S-4 tactical design") are **directly Membership decisions**. The record's highest row went from D-425 to D-439. In addition, the pilot's `external_dependencies` (`.claude/CLAUDE.md`, assessed at `4872c441d`) changed **once** since then (`git rev-list --count 4872c441d..3d14ccce1 -- .claude/CLAUDE.md` = 1: the A′ activation `a589db3f8`) |
| V-16 | Two Membership briefings were prepared after activation (21:46Z, 21:54Z) and cited in two plans | **VERIFIED** | `briefing.jsonl` (git-ignored, .gitignore:45): ids `a367257c…` and `0aa6f90f…`. Cited in `docs/plans/20261127-2247-minimum-membership-capability-gate-plan.md:6` and `docs/plans/20261127-2254-s4-…-plan.md:6`. Activation `a589db3f8` = 21:43Z. *Significant and not drawn out:* those plans are for D-438/D-439 work, so the stale pilot was used to plan work whose own decisions it cannot contain |
| V-17 | `doc-placement --scope=cross-product --maturity=research` gives exit 2 | **VERIFIED** | "PENDING — placement unruled (rule: cross-product-research, ref: ADR:OQ-2)", exit=2 |
| V-18 | F-Q1-4 says DEC-1's "automatic freshness engine" is a code-path rule | **NOT VERIFIED / contradicted.** DEC-1 l.245 and S2 l.82 name an "automatic freshness engine" (v2, element 5 Supersession) without defining it as code-path. PD-6 is arguably part of that deferred v2 item | grep "freshness" across both documents |
| V-19 | F-Q1-6: "R-101 already decided … product knowledge consumed by EKS lives in PKS" | **CONTRADICTED as stated.** R-101 fixes ownership and dependency direction, not location (§5). EKS already consumes `docs/knowledge/schema/bounded-contexts.yaml` | R-101 §5; package.json l.31 |
| V-20 | §12: "Q1 is upstream of EKS-86" | **PARTLY VERIFIED** (see §8) | EKS-86 story |

## 3. PD-1 … PD-9

| PD | Proposed | Independent assessment | Risks | Disposition |
|---|---|---|---|---|
| **PD-1** packages `authority: derived`; "approved package" replaces "authoritative package" | S2 §2.1 ("never itself a source of authority"); lifecycle §1 example "`baseline` + `derived` (a generated index built from baselines)" (l.39) | **Real problem:** consumers reading "authoritative package" as authority. **Existing mechanism:** the EKP authority dimension, so this is reuse.<br>**Flaws:**<br>(a) The EKP §6 argument is overstated. §6 forbids **two** authoritative documents on the **same topic**. A package's topic (selection, criticality and gaps for a context) is not the decision record's topic. The decisive rule is S2 §2.1 and §2.4.<br>(b) `authorities.yaml` defines `derived` as "Derived from **an authoritative source**". Under unresolved K-1 the record's header reads "PROPOSED … Not accepted, not ratified", so `derived` may overstate.<br>(c) Packages also hold original judgement (critical markings, exclusion bases, gaps; DEC-1 §7.4 calls the marking "product knowledge … declared in PKS"). That content is not derived from anything.<br>(d) The Constitution (l.84), OWNERS (l.46) and lifecycle §7 (l.110) say AI-generated knowledge enters as `generated` and needs **human** review to be promoted. PD-1 and M-6 skip this.<br>**Minimum coherent version:** `generated` (or `provisional`) until human review, then `derived`; package-level authority describes the index, never its items. Fully reversible | De facto authority (§6 D) | **REVISE** (keep the conclusion, fix the reasoning, add the generated→derived transition) |
| **PD-2** EKP lifecycle plus package guards | lifecycle.md | **Reuse is right.** It is incomplete against the engine and inconsistent with EKP:<br>• "baseline = consumed by npm script" couples knowledge state to a software artefact, against EKP §5. Drafts are also consumed via `--package-dir`, so the guard does not discriminate.<br>• `frozen` is unaddressed.<br>• Superseded and revised packages collide with one-per-context (QF-7).<br>• "Revision restarts at reviewed for the changed items" mixes item and package status.<br>• Under A1, EKP §4 gates ("knowledge-lint passes", `reviewed_by`) cannot run, and PD-8 substitutes for them. That is a partial parallel gate | Lifecycle gaps | **REVISE** |
| **PD-3** named context owner via OWNERS; required for `approved` | OWNERS l.13–25 | **Real problem:** S2 Option A has no operating mechanism (V-5); "no upkeep" is evidenced. **Reuse:** yes, but extends the OWNERS domain-owner scope beyond `docs/knowledge/domains/<context>/`, which needs a Knowledge Manager / OWNERS change.<br>**Gaps:**<br>• The package's own `owner` field duplicates OWNERS, with no mismatch rule.<br>• OWNERS is a markdown table, so machine checking is not trivial and not product-independent.<br>• It is unspecified what happens if the owner becomes "(to assign)" after approval.<br>• The `elections / election` row is shared.<br>• Only one person is named in OWNERS, in three roles (Knowledge Manager, adjudication, shared), so owner/approver separation may collapse | Human bottleneck; role collapse | **ACCEPT WITH CONDITION** (OWNERS is the single source of the owner; mismatch fails closed; behaviour on loss of owner defined) |
| **PD-4** `pks/packages/<context>.yaml` by ARB act; portal as second choice | R-101; F-Q1-5 | **Option analysis unfair** (QF-1, QF-2, QF-3).<br>**For A1** (a fair point): `pks/engineering-path/README.md` argues that tool-read configuration is not documentation.<br>**Against A1:**<br>• The Constitution (l.87) gives Knowledge Packages the portal as their home.<br>• S2 framed its format as an **extension** of that manifest (S2 l.53).<br>• Lint cost is near zero (M-7; lint l.369, l.564).<br>• R-37 puts the burden of proof on expansion.<br>• F-Q1-5's "naming overload" argument is reversible: A1 creates **two homes for "Knowledge Package"**.<br>Do not decide here | Parallel structure | **REVISE** (redo the analysis; the Principal chooses) |
| **PD-5** product npm script supplies the set; EKS gains `--package-dir` | R-101 §3; briefing_cli | **Direction correct and product-independent.**<br>**Unnecessary complexity:** repeated `--package` already exists (l.91), so the npm script could list files with zero EKS change. A directory option adds file-selection semantics (suffixes, a README.md with a yaml block, ordering).<br>**Not mentioned:** the npm-script change needs separate R2 approval (R-101 §5). DEC-1 §15 keeps "any new CLI command" unauthorised | Blast radius (QF-7); A′ overlap (QF-10) | **ACCEPT WITH CONDITION** (prefer repeated `--package` unless a directory is justified) |
| **PD-6** freshness reported per cited source; never refuses; unresolvable commit refuses | E1–E5 table | **Real problem, evidenced** (13 commits; D-438/D-439; stale pilot used to plan). **But:**<br>(a) **No precision:** all 16 items cite one file, and every row append fires for every package.<br>(b) It misses `external_dependencies` (changed!), `test_refs` and other `authoritative_sources`.<br>(c) It does not separate "file changed" from "a critical extract is no longer verbatim at HEAD", which is a much stronger signal.<br>(d) Unspecified: full vs abbreviated hashes, ancestor check, shallow clones (`actions/checkout@v4` depth 1), squash or rebase on merge, uncommitted working-tree changes, moved or deleted sources.<br>(e) It is part of DEC-1's v2 deferral and should say so.<br>**Deterministic given HEAD:** yes, if specified | False reassurance; mass refusal after squash | **REVISE** |
| **PD-7** status and authority notices; refuse missing or invalid; deliver non-approved | — | **Delivering non-approved packages with a notice is defensible.** It is the current behaviour, and the consumer contract (S2 §2.4) carries the risk.<br>**Contradiction:** the pilot's status `draft-validation-instance (NOT authoritative)` is outside any EKP vocabulary, and its package `authority` is absent. PD-7 would refuse it, against "the pilot stays usable". Sequence step 2 precedes the transition (step 6).<br>**Hexagonal:** the EKP vocabularies and the meaning of "approved" are product files. They must be **inputs**, not EKS constants (QF-9).<br>**Missing:** self-declared `approved` is not verified (QF-8) | Pilot refusal; R-101 drift | **REVISE** |
| **PD-8** deterministic package validator | S2 §2.4 "may rely on" | **Real need:** the S2 "may rely on" guarantees are today only author-asserted, and reviews found extract defects. It is the minimum mechanism that makes S2's guarantees true. Git in an adapter behind a port is right; `briefing_cli.py` already shells out to git.<br>**Must not** hard-code EKP vocabularies or parse OWNERS.<br>It should also check approval evidence (QF-8) and an ancestor `reviewed_at_commit`. New CLI under DEC-1 §15 needs authorisation. Maintenance cost is low: string search at a commit | False confidence (RQ-6 covers it) | **ACCEPT WITH CONDITION** |
| **PD-9** Membership transition per §8, separate commission | §8 | **Correct to separate it.** The requirement list has errors and gaps (§9 below). DEC-1 §14 criterion 4 ("retired or handed over to the product") is not analysed: hand-over vs product re-authoring. That choice determines who performs the transition | — | **ACCEPT WITH CONDITION** (fix §8) |

## 4. Findings register

| ID | Sev | Finding and evidence | Impact | Required action | Blocks ratification? |
|---|---|---|---|---|---|
| **QF-1** | MAJOR | **PD-4 leaves out the Constitution's own placement of Knowledge Packages.**<br>• `Knowledge-Constitution.md:87`: "Reusable AI context is packaged as **Knowledge Packages** (`portal/packages/`) so the right bundle can be loaded for a task."<br>• `portal/packages/README.md` is approved and authoritative.<br>• S2 l.53: "extend the existing package-manifest form … not a new registry".<br>• Constitution edits need ADR + ARB (OWNERS l.35) | Under A1, the "naming overload" (F-Q1-5) is created rather than avoided: two Knowledge Package homes | Rework the A1/A2 analysis with these sources. If A1, state the Constitution amendment or the distinct name it needs | Yes, for PD-4 |
| **QF-2** | MAJOR | **A2's cost is overstated.** Lint reads only `knowledge_id` and `includes` (knowledge-lint.php l.369–378, l.564–571), so extra fields are not rejected. M-7 was accepted by the Principal "for the Q1 decision" and is not cited | Biased recommendation | Correct the A2 "against" column. Note that neither location gives EKP lifecycle gates for YAML manifests for free | Yes, for PD-4 |
| **QF-3** | MAJOR | **F-Q1-6 overreaches.** R-101 §5 "does NOT … establish or resolve a general placement rule". EKS already consumes product files outside `pks/` (`--schema docs/knowledge/schema/bounded-contexts.yaml`). R-37 puts the burden of proof on expansion ("evidence that the existing architecture was insufficient") | Expansion argued without demonstrated insufficiency | Re-argue on R-37 terms or withdraw the claim | Yes, for PD-4 |
| **QF-4** | MAJOR | **PD-7 contradicts itself.** The pilot's status (pilot l.124) is outside the EKP vocabulary and its package `authority` is absent. PD-7 refuses both, yet claims "the pilot stays usable". Step 2 comes before step 6 | The only working briefing path is refused | Order PD-7 after the pilot migration, or give the pilot a bounded exemption | Yes, for PD-7 |
| **QF-5** | MAJOR | **PD-6 is neither precise nor complete.**<br>• All 16 provenances cite one file (parsed), so the per-item map flags all 16 on any append.<br>• It ignores `external_dependencies` (CLAUDE.md changed since `4872c441d`: count = 1) and `test_refs`.<br>• No rule for extract-at-HEAD mismatch.<br>• Edge cases unspecified: shallow clone, squash or rebase, abbreviated hash ambiguity, non-ancestor commit, working tree, renamed or deleted source.<br>• Misattributes DEC-1's v2 "automatic freshness engine" | Alarm fatigue (RQ-3 acknowledged) plus blindness to the real risk, missing new rows. A squash merge could refuse every package | Specify:<br>(1) cited-line or extract-at-HEAD checks (the critical extract no longer verbatim gets a **warning** distinct from information);<br>(2) all source kinds;<br>(3) full hashes, an ancestor check, behaviour on shallow history;<br>(4) acknowledge the v2 pull-forward | Yes, for PD-6 |
| **QF-6** | MAJOR | **PD-1 reasoning.**<br>• §6 is per-topic uniqueness (lifecycle l.98), so not a direct violation.<br>• `derived` presupposes an authoritative source (authorities.yaml), contested by K-1.<br>• AI-generated content enters as `generated` and needs human review (Constitution l.84; OWNERS l.46; lifecycle l.110). M-6 sets `derived` before M-7/M-8 | Conflicts with the reused governance | Restate the grounds on S2 §2.1 and §2.4. Define the generated → (human review) → derived transition. State that package authority describes the index only | Yes, for PD-1 wording |
| **QF-7** | MAJOR | **The lifecycle collides with the engine.** application/briefing.py l.31–38:<br>• any malformed package refuses all requests;<br>• two files claiming a context refuse.<br>A superseded package kept in the directory, or a revision draft beside an approved package, refuses that context. One bad draft for Geography refuses Membership briefings | Supply outage; revision is impossible without losing the approved package | Define supersession and archive locations outside the supplied set, and how revision drafts are staged. Decide whether a malformed package for another context should refuse the request (fail-closed scope) | Yes, for PD-2 and PD-5 |
| **QF-8** | MAJOR | **`status: approved` cannot be verified.** It is text in a file (domain l.340). EKP requires `reviewed_by`; OWNERS requires a peer reviewer plus ARB. Nothing in PD-7 or PD-8 links "approved" to an approval act. AI agents author packages | An approved status can be asserted without approval, which is a de facto authority path | Require an approval reference (act ID and commit) checked by PD-8, or have the briefing report "claimed; approval record: …" | Yes, for PD-7 and PD-8 |
| **QF-9** | MAJOR | **Product independence.** PD-7 and PD-8 validate "EKP vocabularies" and the meaning of "approved". The EKP lives in `docs/knowledge/` (product files). R-101 §3: EKS must not depend on PublicDigit knowledge | R-101 breach if hard-coded | Supply the vocabularies, and which statuses count as approved, as product inputs (like `--schema`), or ratify a generic EKS vocabulary | Yes, for PD-7 and PD-8 |
| **QF-10** | MINOR | **A′ ordering.** A′ (`.claude/CLAUDE.md` l.16) names the pilot's brainstorming path. After M-6 moves it, agents following A′ get either a missing file or a duplicate context claim. A′ is amended at step 7, after step 6 | Temporary refusal of Membership briefings | Make the A′ amendment atomic with M-6 and M-9 | No |
| **QF-11** | MAJOR | **§8 M-3 re-scan scope is wrong.** "After D-413" confuses the highest selected item with the scan horizon: the record held D-425 at review and holds D-439 now. G-7 says the list was **never** an exhaustive scan, so a full-record scan is needed (plus the other `authoritative_sources` and G-5's legacy scope). Not covered:<br>• re-applying the R-c rule and C-1(b);<br>• reassessing `external_dependencies` (A′ changed CLAUDE.md, which D-25's assessment relied on);<br>• G-1, G-2, G-4, G-5;<br>• who performs the transition (product vs the EKS investigation, DEC-1 §14 criterion 4) | An "approved" Membership package could still be incomplete | Rewrite M-3; add the missing requirements; name the performer | Yes, for PD-9 |
| **QF-12** | MINOR | **Open Q4 is already answered by the reused governance.** OWNERS l.33 requires a peer reviewer for approved; l.46 requires human review for AI-generated content. Keeping it "open" and allowing "AI allowed" reviewers is a silent departure | Governance drift | Either conform or flag it as a proposed deviation | No |
| **QF-13** | MINOR | **§12 / EKS-86 claim overstated** (see §8) | Misleading dependency | Restate | No |
| **QF-14** | MINOR | **Missing risks:**<br>• the planning feedback loop (work on a context creates decisions that make its package stale; V-16);<br>• cross-context decision IDs: a reference held by two packages gives `CONFLICTING_SCOPE` (domain l.441–446);<br>• owner/approver role collapse;<br>• forged status (QF-8);<br>• fail-closed blast radius (QF-7);<br>• history rewrite (QF-5);<br>• de facto authority via exclusions, consumers treating "by reference" as "does not apply" | Incomplete register | Add them | No |
| **QF-15** | MINOR | **Two owner records.** The package `owner` field (S2 element 10; M-6) and the OWNERS row, with no precedence rule | Ambiguity | OWNERS is authoritative; on mismatch refuse or report | No |
| **QF-16** | NIT | Not stated:<br>• the `<product>` segment dropped vs S2's candidate;<br>• `statuses.yaml` lacks idea/research;<br>• "S2 contract v1" without "accepted with conditions";<br>• `reviewed_at_commit` semantics (source-read commit vs review commit; pilot reviews happened at `6cd8aad79` and `f5a4975c2` while the field stayed `4d165e7d9`) | Precision | Clarify | No |

The proposal stays a proposal. §11 is labelled "not authorised", and open questions are mostly preserved (except QF-12 and the v2 freshness pull-forward in QF-5).

## 5. Coherence assessment

| Area | Assessment |
|---|---|
| **Authority** | Coherent in intent. The package/item split is sound. Missing: the generated→derived transition and approval-evidence integrity |
| **Lifecycle** | EKP states are reused, but the baseline guard conflates with the software lifecycle. Frozen, revision staging and supersession storage are undefined |
| **Ownership** | Good (OWNERS). A duplicate owner field and post-approval loss of owner are unaddressed |
| **Location** | Unresolved and argued unevenly (QF-1, QF-2, QF-3) |
| **Traceability** | Authority, criticality and extraction are kept separate (S2 §2.4, reaffirmed). PD-8 makes it checkable. Good |
| **Freshness** | Concept right (report, don't refuse). Signal design weak (QF-5) |
| **Validation** | PD-8 is necessary. It must check approval evidence and must not embed product vocabularies |
| **Consumption** | Must be reconciled with the engine's whole-request fail-closed behaviour (QF-7) |
| **Retirement / supersession** | Archived and superseded storage is undefined |
| **Change management** | Depends on EP-02 item (6), which is not operational (acknowledged). The freshness notice is the only live mechanism |
| **Governance** | Reuse-first. The risk of a parallel system is mainly A1 (a second package home) and PD-8 as a substitute EKP gate |

- **Missing concepts:** an approval reference; a staging rule for revisions; supplied vocabularies.
- **Possibly unnecessary:** `--package-dir` (repeated `--package` exists).

## 6. Specific challenges

**(D) Can an approved derived package become a de facto authority?**
Yes:
- The critical set, exclusion bases and gaps exist **only** in the package.
- Agents act on the extracts.
- A′ says a recorded briefing "shows that it was prepared, not that it was read". Source-consultation is L1 and unobservable.
- An "approved" label plus a large source (446 KB) make the package the practical authority, and "by reference" items will be read as non-binding.

Mitigations available:
- the notice wording;
- the S2 §2.4 duties stated as **unchanged** for approved packages;
- an approval reference;
- an explicit statement that approval certifies selection fidelity, not the decisions' ratification. This matters because K-1 says the record is "Not accepted, not ratified".

**(E) Placement.** Not decided here.
- `pks/packages/` is not justified against the existing placement on the evidence given (QF-1, QF-2, QF-3).
- An ARB act **is** needed for A1 (R-101 §5; R-37). For A2, the Constitution already places packages, so probably only Knowledge Manager / lint-scope decisions are needed.
- Placement should be decided **after** the authority, lifecycle and status fields are fixed (PD-1, PD-2, PD-7 revisions). Those determine whether EKP lint can carry the gates, which is the main real differentiator.
- A1 is a parallel structure unless "Knowledge Package" is renamed or the Constitution is amended.

**(F) Ownership.**
- The owner is a **person** in OWNERS (rows name persons or "(to assign)").
- Auditable via git history of OWNERS. It is only enforceable if PD-8 reads it, which is product-file parsing, so it must be supplied as input.
- If absent: no approval, which is correct. Behaviour after approval is undefined.
- The extra package guards are justified: validation and recorded review are real gaps. The "named owner for approved" guard partly duplicates EKP `draft` (owner present) but is stricter, which is fine.

**(G) Freshness.**
- **What it is:** "a cited source differs between `reviewed_at_commit` and HEAD". It is deterministic only given full hashes, available history and a defined treatment of the working tree.
- **Reproducibility:** rebases or squashes erase commits; shallow clones lack them; abbreviated hashes can become ambiguous. PD-6's "refuse if unresolvable" would turn each of these into an outage.
- **Does a source change invalidate approval?** It should not, automatically. A changed **cited line or extract** should be a **warning**, and a scheduled lifecycle trigger (back to `reviewed`) should be a governance act, not an EKS action.
- **Moved, deleted or reformatted sources:** byte-verbatim extract checks fail on reformatting, which is an acceptable false positive. Deletion should be a warning. Moves need git rename detection or are reported as deleted.
- **Mechanical extract check:** feasible (`git show <c>:<f>` plus substring), at low cost.

**(H) Against the code.**

| Situation | Today | Should stay | Must change / specify |
|---|---|---|---|
| Multiple packages | Loads all | Yes | — |
| Duplicate claims | Refuses the request | Yes | QF-7 (supersession / revision files) |
| Missing package | `MISSING_PACKAGE` | Yes | — |
| Ambiguous scope | Refused | Yes | — |
| Status | Carried as text | — | Notice; vocabulary supplied as input; approval reference |
| Reviewed commit | Carried as text | — | Resolve and ancestor-check; full hash |
| Missing metadata | Partly refused | — | Package `authority` currently unread |
| Stale | Not visible | — | Notice and extract-at-HEAD warning |
| Invalid package for *another* context | Refuses everything | — | Needs a deliberate decision |

The consumer's responsibilities are formally unchanged (S2 §2.4), but the proposal does not say so. It should state that approval does not relax any §2.4 duty.

**(I) Membership.**
- **Exact prerequisites:** PD-1/2/3/4 ratified as revised; PD-7 and PD-8 implemented; an owner named; the performer decided (hand-over vs product re-authoring); a full-record re-scan.
- **K-1 can be carried** under a bounded documented rule. A precedent exists: EKS-86 constraints "K-1: dual reading (D-S3-2). Never resolved by assumption". The rule should specify:
  - the approval states both readings;
  - the critical set under each;
  - the notice in every briefing;
  - a re-derivation trigger when K-1 is decided.

  Carrying K-1 without such a rule should not be allowed.

## 7. Materially different alternatives

1. **A2 with a lint extension:** packages in `portal/packages/` (constitutional home); knowledge-lint extended to apply status, authority and `reviewed_by` guards to manifests; PD-8 limited to git-at-commit checks. This gives one package concept and EKP gates reused for real.
2. **No new EKS option:** the npm script passes repeated `--package` files; PD-5 needs no EKS change.
3. **Freshness as a governance trigger rather than an EKS feature:** the EKP `next_review` / quarterly "stale baselines" audit (OWNERS l.40–41), plus a PD-8 run at review time. The briefing shows only `reviewed_at_commit` and HEAD. This is smaller and avoids the v2 pull-forward, at the cost of less visibility.

## 8. EKS-86 prerequisite assessment

**What EKS-86 is:** `docs/knowledgeos/backlog/EKS-86-s3-5-lcom4-in-briefing.md` computes LCOM4 at briefing time with the **canonical** implementation. It shows "no ratified threshold" as a **gap**.
- **Its blocker** is D-S3-4 (canonical implementation and consolidation decision).
- **Its evidence:** three implementations; `lcom4.jsonl` has 2 observations from 2026-08-03 (verified: 2 lines).

**What Q1 delivers:** packages for contexts other than Membership. Without a package the briefing refuses with `MISSING_PACKAGE` before any LCOM4 output, so Q1 gates **coverage beyond the Membership fixture**. It does not gate EKS-86's acceptance criteria, which use fixture classes and `expected.json`.

**Is there a home for thresholds?** A governed home for per-context thresholds is only needed once a threshold is ratified, which no source shows.

- **Verdict:** EKS-86 stays blocked on the canonical LCOM4 decision, not on Q1.
- A separate prerequisite commission is needed for the canonical LCOM4 decision (already named D-S3-4 / SC-2).
- §12's "Q1 is upstream of EKS-86" should read "upstream of EKS-86's use outside Membership".

## 9. Membership transition assessment (no promotion)

- **Bounded:** yes.
- **Complete:** no (QF-11). Add:
  1. who performs it (product owner/author per DEC-1 §14 criterion 4, not the EKS investigation);
  2. a **full-record** re-scan (D-1…D-439+, including D-438 and D-439) and of all `authoritative_sources`, with an exclusion basis per row;
  3. re-application of R-c and C-1(b) to new items;
  4. reassessment of `external_dependencies` (CLAUDE.md changed at `a589db3f8`);
  5. disposition of G-1, G-2, G-4, G-5;
  6. the K-1 dual-reading rule (§6 I);
  7. authority `generated` until human review;
  8. an approval reference;
  9. A′ amended atomically with M-6 and M-9;
  10. the pilot file retired or marked superseded so that two packages never claim `membership`.
- **Until then:** the pilot remains a non-authoritative fixture (consistent with the D-S3-3 constraint quoted in EKS-86).

## 10. Ratification conditions and a Principal decision draft (not enacted)

**Mandatory before ratifying any of PD-2 and PD-4…PD-8:** QF-1 to QF-9 and QF-11 resolved in a revision.

**Optional:** QF-10 and QF-12 to QF-16; alternatives 2 and 3.

> **Draft decision (for the Principal; enacts nothing):**
> "I return EKS-99 Q1 (`3d14ccce1`) for narrow revision.
> **Accepted in principle:** packages are not a source of authority, and item authority is as each source states it (PD-1 intent); reuse of the EKP lifecycle and OWNERS (PD-2 and PD-3 intent); the product supplies packages to a product-independent EKS (PD-5 direction); a deterministic validator (PD-8 intent); the Membership transition is a separate commission (PD-9).
> **Conditions for the revision:** QF-1 … QF-9 and QF-11 (location analysis including the Constitution, M-7 and R-37; generated→derived transition; approval-evidence check; vocabularies supplied as inputs; supersession and revision staging against the one-package-per-context engine; freshness signal and history edge cases; PD-7 and pilot ordering; Membership re-scan scope and performer).
> **Deferred:** placement (PD-4) until the revised analysis; K-1 (carried only under a dual-reading rule); Q4; adoption of EP-02 item (6).
> **Follow-ups:** a revision of the Q1 proposal plus a fresh review; the canonical LCOM4 decision (D-S3-4) as EKS-86's real prerequisite.
> **Next gate:** no implementation, ARB act, OWNERS change, npm-script or CLAUDE.md change before the revised proposal is ratified and each slice is separately authorised."

## 11. Independent reviewer declaration

- **Read-only:** yes. No repository file was created, modified or deleted, and no state-changing git operation was run. One scratch copy of the pilot at `3d14ccce1` was written to `/tmp/q1-review/pilot.md`, the scratch location the commission allowed.
- **Original sources inspected:**
  - the proposal; EKS-99; EKS-80 (acceptance); EKS-86;
  - S2 contract §0–§7; the pilot yaml block (parsed) and its review notes (M-7);
  - DEC-1 §8, §9, §14–§18;
  - Implementation_Process_v1.1_Draft (grep at two commits);
  - lifecycle.md, OWNERS, Knowledge-Constitution.md;
  - schema authorities, statuses, bounded-contexts and documentation-placement;
  - portal/packages (manifests and README); knowledge-lint.php (package handling); knowledge-lint.yml;
  - ADR-AIP-LOG R-37, R-38, R-101; pks/engineering-path/README.md;
  - the briefing application, domain, package_files and CLI code; package.json; `.claude/CLAUDE.md` A′;
  - briefing.jsonl and the two citing plans; lcom4.jsonl (line count and header).
- **Commands run:**
  - `git rev-list --count` for the record, Membership, CLAUDE.md and tests at `80d996e01`, `3d14ccce1` and HEAD (`89c147aba`): 13 / 0 / 1 / 0;
  - `git log` on the record (D-426…D-439, 17:12–22:56);
  - `git show` of row maxima (D-425 → D-439);
  - `git merge-base --is-ancestor` (`4d165e7d9` is an ancestor);
  - `php scripts/doc-placement.php --scope=cross-product --maturity=research` (exit 2);
  - `git check-ignore` on briefing.jsonl;
  - Python yaml parsing of the pilot.
- **Not run:** tests, artisan or anything touching the database.
- **Not read (per constraints):** env files, keys, `storage/`, holdout and lane folders.
- **Independence:** not independent of the author's model family (same family). Not human. No access to the author's session. Judgements about governance intent are mine and not authoritative.
