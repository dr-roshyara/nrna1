# EKS-99 — Q1 proposal revision 2: independent review (verbatim)

- **Recorded by:** the author of the revision, verbatim from the reviewer's returned text. The reviewer was read-only and wrote no repository file.
- **Reviewer:** a fresh-context `kos-theory-reviewer` subagent. It is the same model family as the author, not a human, and had no access to the author's session.
- **Brief:** the commission's §7 ("Principal DDD Architect Commission — EKS-99 Q1 Narrow Revision", 2026-11-28).
- **Subject:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md`, revision 2, commit `e62cf705d`.
- **Verdict:** **ACCEPT WITH CHANGES.** 3 new MAJOR findings (QR-1 … QR-3), 10 MINOR, 5 NIT, no BLOCKER. A partial ratification is possible now; PD-4, PD-10 and PD-7's refusal clause should go back for a targeted text revision.
- **Commission rule applied:** a new MAJOR finding means stop and report. **No corrective revision was started.**
- **Author's spot-checks** (against the original sources):
  - **QR-6 confirmed:** the 10 listed `test_refs` have **0** commits in `4d165e7d9..fe1ad7db5`. The author's "1" came from a glob (`tests/Architecture/Membership*`) wider than the list. The [VERIFIED] row E-16 is wrong on this point.
  - **QR-1, first point, confirmed:** DEC-1 l.243 reads "Burden of proof stays with the new structure (rulings R-37/R-38)", and §8 contains "Any new file stays under `pks/` (R-101)".
- **The author's disagreements:** none.

---

# EKS-99 Q1 revision 2: independent falsification review

**Subject:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` at `e62cf705d` (states baseline `fe1ad7db5`).
**Reviewer:** a fresh-context, read-only subagent. I am the same model family as the author (Claude), not a human, and I had no access to the author's session. My judgements are advisory, not authoritative.
**Live drift during the review:** HEAD moved from `e62cf705d` to `c9d6aed88` while I worked. Commit `c9d6aed88` adds row D-442, whose next steps include Membership items (S-5, MEM-12). My measurements are pinned to explicit commits. This is a live instance of the proposal's F-Q1-8.

---

## 1. Executive verdict: ACCEPT WITH CHANGES (partial ratification possible now; PD-4 and PD-10 go back for a targeted text revision)

Revision 2 is a real, good-faith, narrow revision:
- Most of the factual corrections hold against the original sources.
- QF-2 through QF-7, QF-9 through QF-14 and QF-16 are resolved in substance.
- The pilot is no longer refused.
- Freshness is honest about its blind spot.
- EKS-86 is correctly re-pointed at D-S3-4.

Falsification still finds three new MAJOR defects. None is a BLOCKER for the principles.

- **QR-1 (PD-4 tilts the other way).** PD-4 now leans toward A2 by leaving out counter-evidence:
  - DEC-1 §8 (approved) says "Any new file stays under `pks/` (R-101)".
  - The APPROVED Documentation Roots ADR schedules `docs/knowledge/` cards for migration, and its executable rule derives product-specific artefacts to `docs/publicdigit/`. That is an option nobody has analysed.
  - R-40/A1 requires placement "by rule, never case-by-case discussion".
- **QR-2 (PD-10's refusal reintroduces outages).** The `APPROVAL_UNVERIFIED` refusal depends on git history and on every byte of the package and the act row staying unchanged. That brings back the briefing-time outages PD-6 was rebuilt to avoid (shallow clone, squash or rebase, a typo fix). Its scope is also unspecified: the selected context only, or every request.
- **QR-3 (the designation channel belongs to the caller).** The approval-record set and the vocabularies arrive as npm-script arguments. The calling agent can extend them (`npm run … -- --approval-record x`) or override them. So "designated by the product" is not a product guarantee, and this limit is not stated.

**Can the Principal ratify now?** Yes, a subset:
- the five principles;
- PD-1, but relabelled as a stricter package rule (QR-8);
- PD-2, PD-3 and PD-12, with conditions;
- PD-5, PD-6 (or its smaller alternative), PD-8, PD-9 and PD-11;
- PD-7 without its refusal clause.

**PD-4 and PD-10 (and PD-7's refusal clause) should not be ratified** until a short text revision closes QR-1 to QR-3. Nothing here is implementable before separate slice authorisation anyway. The revision's own claim that "none of the review's findings is left open" (§0) overstates its position.

## 2. Evidence verification (against the original sources)

| Claim | Result | Source / measurement |
|---|---|---|
| E-1: S2 v1 accepted with conditions at `0f3d8ff48`; location deferred, two candidates; "extend the existing package-manifest form … not a new registry" | VERIFIED | EKS-80 l.6, l.67–73; S2 l.53, l.277–281 |
| E-2: M-7 is an accepted deviation "recorded for the Q1 decision" | VERIFIED | pilot l.558 (classed NON-MATERIAL NOTE); EKS-80 l.71 "Known deviations accepted: M-7 and M-8" |
| E-3: the Constitution places Knowledge Packages in `portal/packages/`; AI knowledge enters as generated; Constitution edits need ADR + ARB | VERIFIED | Constitution l.84–87; OWNERS l.36 |
| E-4: the portal README is approved and authoritative; its definition as quoted; two manifests, unchanged since 2026-06-27 | VERIFIED | README frontmatter; `faa8d61e2` |
| E-5: lint reads only `knowledge_id`, `includes` and `includes_optional`; extra fields ignored; CI warn-only | VERIFIED; incomplete | lint l.368–378, l.563–571; workflow `continue-on-error`. **Omitted:** `knowledge-graph.php` l.60–63 also reads these manifests and types every package node as context `global` (QR-16) |
| E-6: `statuses.yaml` has no idea/research; `derived` = "Derived from an authoritative source" | VERIFIED | Both files. **Not drawn out:** both files say status and authority are INDEPENDENT ("approved + generated is valid"), and `derived` is illustrated as "a generated index" (QR-8) |
| E-7: lifecycle §2, §4, §6, §7; card template has `reviewed_by`, `supersedes`, `superseded_by`, `next_review` | VERIFIED | lifecycle l.41–110; template l.29, 30, 35, 47 |
| E-8: OWNERS facts | VERIFIED | OWNERS l.7, 13–26, 33, 36, 40–41, 46 |
| E-9: DEC-1 §8 (new files under `pks/`; v2 deferrals), §9 Amendment B, §14 criterion 4 | VERIFIED | DEC-1 l.243–246, l.257, l.382. **Not applied to A2** (QR-1) |
| E-10: EP-02 item (6) absent | VERIFIED | no "knowledge impact" or "(6)" match in `Implementation_Process_v1.1_Draft.md` |
| E-11: R-101 §3/§5; R-37 burden-of-proof sentence | VERIFIED | ADR-AIP-LOG l.23, l.87. **Not drawn out:** R-101 §5 lists `docs/knowledge` among existing "PKS location[s]"; R-38 (conceptual freeze) and R-40/A1–A3 (placement by rule; no moves in Phase A) are not cited (QR-1, QR-13) |
| E-12: the first malformed package refuses the whole request; duplicate or unknown context gives `MALFORMED_PACKAGE`; status and reviewed commit are text; `--package` is repeatable | VERIFIED | application/briefing.py l.27–39; domain l.279–283, l.325–348; briefing_cli.py:91. **Imprecise:** "package-level authority is not read" — it is not evaluated, but it is carried verbatim into the output (`fields`, domain l.348, l.233) |
| E-13: the npm script passes `--schema` and `--observations`, no package | VERIFIED | package.json l.31 |
| E-14: acts are rows in existing records; D-94 "ARB authority" | VERIFIED | record l.794; the ARB log's "Living (append-only)" header. The decision record had no removed `\| D-` rows across 124 commits, so it is append-only in practice |
| E-15: pilot facts (status text, no package authority, 9-character hash, 16 decisions all critical, one source file, 6 sources, external dependency at `4872c441d`, 10 test_refs, K-1, six gaps) | VERIFIED | yaml block parsed |
| E-16: record **15** commits; D-425 → **D-441** | VERIFIED | at `fe1ad7db5` and `e62cf705d`. At `c9d6aed88`: **16** commits and D-442 |
| E-16: other five `authoritative_sources` 0; `.claude/CLAUDE.md` since `4872c441d` 1; Membership code 3 | VERIFIED | `git rev-list --count` |
| E-16: **`test_refs`: 1 commit** | **CONTRADICTED** | **0** for all 10 files, singly and together, at `fe1ad7db5`, `e62cf705d` and `c9d6aed88`. The review of revision 1 also measured 0. The only change is an *uncommitted* working-tree edit to `MembershipDecisionCreationTest.php`, which PD-6 itself says is ignored (QR-6) |
| E-16: all 34 extracts are verbatim at HEAD after removing `**`; no cited line moved | VERIFIED | my script: 34/34 present after removing `**`, and on the cited line, at 4d165e7d9, fe1ad7db5, e62cf705d and c9d6aed88. **Only 18/34 match byte-for-byte without normalisation** |
| E-17: two Membership briefings after activation, used for the D-438/D-439 plans | VERIFIED | git-ignored `briefing.jsonl` (`a367257c…` at `a589db3f8`, `0aa6f90f…`). A further real `MISSING_PACKAGE` refusal for Governance (`7b0bfc6f…`, at `bb1cb2dfa`) supports §1 but is not cited |
| Placement exit 2 | VERIFIED | `php scripts/doc-placement.php --scope=cross-product --maturity=research` gives PENDING, exit 2 |
| §12: EKS-86 is blocked on D-S3-4 | VERIFIED | EKS-86 status line and Dependencies |

## 3. QF resolution

| QF | Result | Evidence |
|---|---|---|
| QF-1 | **PARTLY RESOLVED** | The Constitution and README are now cited and A1's naming cost is stated. But A2's "needs" column omits DEC-1 §8 l.243, the APPROVED Documentation Roots ADR (migration table l.121; executable product-specific rule gives `docs/publicdigit`) and R-40/A1/A3. The tilt is reversed rather than removed (QR-1). F-Q1-5's "same concept" claim is also contestable: S2 l.53 extends the manifest *form*; it does not equate a governing-knowledge index with a task reading list |
| QF-2 | RESOLVED | Matches lint l.368–378, l.564–571 and M-7. Minor omission: knowledge-graph (QR-16) |
| QF-3 | RESOLVED | F-Q1-6 withdrawn; R-101 §5 and R-37 correctly cited |
| QF-4 | RESOLVED | The pilot (status outside the vocabulary, no authority, never "approved") is delivered with notices only; no exemption is needed |
| QF-5 | RESOLVED, with residue | All source kinds, three signals, per-file reporting, edge cases, stated limits and the pull-forward are acknowledged. Residue: the normalisation set is only "e.g."; E-16 miscount (QR-6); the approval-verification path reintroduces history-dependent refusal (QR-2) |
| QF-6 | **PARTLY RESOLVED** | Grounds moved to S2 §2.1/§2.4 and the five terms are good. But "AI review never moves generated → derived (Constitution l.84; OWNERS l.46; lifecycle §7)" over-attributes: the EKP requires human review for **authoritative**, and its own example of `derived` is a generated index. Coupling `reviewed` to `derived` contradicts the EKP's independence of the two dimensions (QR-8) |
| QF-7 | RESOLVED | PD-11 separates supplied from stored; the consumer is unchanged; ID-6 is deferred. Residual: the new refusal's scope (QR-2) and agent-added `--package` (QR-12) |
| QF-8 | **PARTLY RESOLVED** | A mechanism now exists. It is caller-extensible (QR-3), history-fragile (QR-2), anchored in a record that disclaims ratification under K-1 (QR-4), and under-specified on the digest (QR-5) |
| QF-9 | RESOLVED in principle | Vocabularies are inputs and the domain stays pure. Open: who owns the input format (QR-18); the caller can override inputs (QR-3) |
| QF-10 | RESOLVED, with residue | A′ is atomic with ID-5 (M-11). Developer guides 02 and 04 also prescribe `--package`, and guide 04 says it is "required" (QR-12) |
| QF-11 | RESOLVED, with residue | Full-record re-scan with a moving horizon ("highest row at the re-scan commit": correct, since D-442 exists now), performer named, prerequisites, K-1 dual reading. The authoritative-source set is not re-derived (QR-11) |
| QF-12 | RESOLVED | A human peer reviewer is required; approver = reviewer is kept as an honest open question |
| QF-13 | RESOLVED in the proposal | The EKS-99 story still says "Q1 is upstream of it" (QR-15) |
| QF-14 | RESOLVED | RQ-10 to RQ-16 cover all seven named risks |
| QF-15 | RESOLVED (human check) | OWNERS is the single source; the package field is advisory. But condition 3's briefing notice cannot be implemented (QR-7) |
| QF-16 | RESOLVED | `<product>` segment, statuses.yaml precedence, "accepted with conditions" and `reviewed_at_commit` semantics all stated |

## 4. PD-1 … PD-12

| PD | Assessment | Risks | Disposition |
|---|---|---|---|
| PD-1 | The index-only authority and "approval ≠ ratification" are sound and grounded on S2 §2.1/§2.4. "Derived only after human review" is a new, stricter rule presented as reused EKP rule | Drift from the EKP's independence of status and authority | ACCEPT WITH CONDITION (relabel as a proposed package rule; ID-8) |
| PD-2 | Reuse is right; baseline/frozen are neutralised. But EKP "approved" is *defined* by the §4 gates (lint passes, frontmatter, `reviewed_by`), which cannot apply to YAML packages. `superseded_by` is redefined to name an act | Semantic drift of "approved" | ACCEPT WITH CONDITION (QR-9) |
| PD-3 | Sound. Condition 3's "owner unassigned" notice needs EKS to know OWNERS state, which "no machine parsing" forbids | Unimplementable clause | ACCEPT WITH CONDITION (QR-7) |
| PD-4 | Formally neutral ("the Principal chooses"), but "A2 has the stronger basis" omits DEC-1 §8, the Documentation Roots ADR, R-40 and the rule-derived `docs/publicdigit` option | Ratification on an incomplete matrix | **REVISE** (QR-1) |
| PD-5 | Correct; zero EKS change; R2 noted | Agent-added duplicates | ACCEPT (with QR-12 in M-11) |
| PD-6 | Feasible, deterministic, honest about the completeness blind spot. The normalisation set needs a closed definition (where it applies: source, extract or both; which markers) | Signal 1 noise for a shared record; self-trigger if acts are recorded in the source (QR-4) | ACCEPT WITH CONDITION (closed normalisation list), or the smaller alternative |
| PD-7 | The six dimensions are clean; the pilot behaviour is unchanged apart from additive notices (verified: the parser keeps unknown keys; status is never evaluated). The single refusal is not compared with "deliver as approval claimed but unverified, treated as not approved", which r1 itself offered. It is history-dependent and its scope is unspecified | Outage by edit, squash or shallow clone | ACCEPT the dimensions; **REVISE the refusal clause** (QR-2) |
| PD-8 | Right size; a technical check; the new CLI is correctly flagged under DEC-1 §15 | False confidence (RQ-6) | ACCEPT |
| PD-9 | Performer (product), hand-over by re-authoring, and the pilot untouched are sound. Should reconcile with EKS-80 l.20 disposition (b), "marked superseded" | — | ACCEPT WITH CONDITION (QR-11, QR-14) |
| PD-10 | Non-circular (the digest excludes `status` and `approval`). No chicken-and-egg for Membership, because ID-2/ID-3 are prerequisites (§8). Not a new authority. Defects: (a) caller-extensible designation (QR-3); (b) history-dependent refusal (QR-2); (c) the product record's header "Not accepted, not ratified" makes acts recorded there K-1-ambiguous, and recording them changes the package's own source (QR-4); (d) canonical serialisation and algorithm version unspecified, and the narrative outside the yaml block (residuals R-1 … R-9) is not bound (QR-5); (e) preventive, with no observed incident (QR-13) | De facto authority through a forged or extended designation | **REVISE** |
| PD-11 | Sound; verified against the engine; the consumer is unchanged | A duplicate added by an agent refuses every context, not only "the same context" | ACCEPT |
| PD-12 | Hexagonal and product-independent in principle | Inputs can be overridden by the caller; format ownership undefined | ACCEPT WITH CONDITION (QR-3, QR-18) |

## 5. New findings

| ID | Sev | Finding and evidence | Impact | Required action | Blocks ratification? |
|---|---|---|---|---|---|
| QR-1 | MAJOR | PD-4/Q1-A says A2 needs "no ARB act, no Constitution amendment" and has "the stronger basis". It omits four pieces of counter-evidence:<br>• DEC-1 §8 l.243 (approved): "Any new file stays under `pks/` (R-101)".<br>• The Documentation Roots ADR (APPROVED 2026-08-01; l.121–123) maps `docs/knowledge/` cards to domain roots. `doc-placement` derives product-specific → `docs/publicdigit` (option A0, not analysed).<br>• R-40/A1: placement "follows the rule, never case-by-case discussion"; A3: no moves in Phase A (still in force per R-101).<br>• R-101 §5 lists `docs/knowledge` as a PKS location. This one cuts *for* A2. | The Principal would choose on a matrix that is incomplete on both sides | Add these to the matrix. State what each option needs (A2 at least a DEC-1 §8 amendment or confirmation). Analyse A0. Mark F-Q1-5's concept identity as contestable | PD-4 only |
| QR-2 | MAJOR | `APPROVAL_UNVERIFIED` requires an ancestor check, `git show` at the act commit, "row unchanged at HEAD" and a digest match at briefing time. It therefore refuses on shallow clones, squash or rebase, any edit to the package, or any edit to the act row. This contradicts PD-6's "never a refusal at briefing time" and RQ-15. Its scope (selected context vs every loaded package, as with parse) is unstated | A new outage path for exactly the governed packages | Specify the scope (selected context only). Compare the alternative of downgrading to "not approved" with a warning. Justify the choice | PD-10 and PD-7's refusal clause |
| QR-3 | MAJOR | `npm run eks:briefing -- …` appends caller arguments. Repeatable options (`--approval-record`, `--approved-status`, `--package`) are extended, and single-valued options are overridden. The "supplied set" is therefore controlled by the caller, i.e. the AI agent, not by the product. RQ-13 covers authorship but not designation | PD-10's "cross-referenced, not self-declared" is weaker than stated | State the limit. Record the approval records and vocabularies used in the observation (precedent: `package_sources` is already recorded) and flag deviations from the product configuration | PD-10 and PD-12 wording |
| QR-4 | MINOR | The product decision record is offered as an approval record, yet its header reads "PROPOSED … Not accepted, not ratified" (l.3), so acts recorded there are ambiguous under K-1. Writing them into the package's main source also fires Signal 1 for that package and adds rows the package never contains | Ambiguous approvals; freshness noise | Prefer the ARB rulings log (append-only, ARB-owned), or require K-1 decided first | No |
| QR-5 | MINOR | The digest's canonical serialisation and algorithm version are unspecified. For `.md` packages the narrative (residuals; pilot `residuals_note`) lies outside the yaml block and is not bound | Approvals unstable across tool versions; unbound content | Specify a versioned canonical digest; decide the `.md` scope | No |
| QR-6 | MINOR | E-16 "`test_refs`: 1 commit" is marked [VERIFIED] but is 0 | Accuracy of a [VERIFIED] row | Correct it | No |
| QR-7 | MINOR | PD-3 condition 3 and Q1-G "owner unknown is reported" cannot be implemented without parsing OWNERS, which is rejected | Internal inconsistency | Supply owner state as a product input, or make it a governance duty only | No |
| QR-8 | MINOR | PD-1/Q1-C attribute "human review before `derived`" to the EKP. The EKP requires it only for `authoritative` (Constitution l.85, lifecycle l.110, OWNERS l.45) and declares status and authority independent (lifecycle l.35/39; statuses.yaml l.3–4; authorities.yaml) | Presented as reuse; actually a deviation | Label it a proposed package-specific rule | No |
| QR-9 | MINOR | EKP "approved" = the §4 gates, which are inapplicable to YAML packages; `superseded_by` is redefined (EKP §3: it points to a doc) | Same word, different meaning | State which gates are replaced by PD-8/PD-10 | No |
| QR-10 | MINOR | Undeclared S2 v1 amendments:<br>• package-level `authority` and `approval` fields;<br>• the declared normalisation weakens S2 §2.4 "extracts are verbatim" (16 of 34 pilot extracts match only after normalisation);<br>• PD-3 pulls forward S2 element 10's v2 "named maintainer (Option B)".<br>Only PD-6 is declared as a pull-forward | Silent contract change | List them as S2 v1.x amendments for acceptance | No |
| QR-11 | MINOR | M-2 re-scans only the six existing `authoritative_sources`. New rows approve documents outside them (D-439 approves `docs/plans/20261127-2254-s4-…-plan.md`; D-440 cites an S-4 review) | Incomplete re-scan | Re-derive the source set from the new rows | No |
| QR-12 | MINOR | M-11 covers only A′. `developer_guide/eks_briefing/02` (l.113, 118) and `04` (l.82, 87: "`--package` is required") also prescribe the flag. F-Q1-7 understates the effect: an extra `--package` for any listed context refuses every request | A post-swap outage path | Include the guides in the atomic change; correct the wording | No |
| QR-13 | MINOR | The R-37 burden of proof is applied to A1. R-38 ("no new concepts … only through operational evidence") is not applied to PD-10, PD-11 or the PD-6 pull-forward. PD-10 rests on a hypothetical, with no observed forged approval | Asymmetric burden | Label PD-10 a preventive control for explicit acceptance | No |
| QR-14 | NIT | EKS-80 l.20 disposition (b), "pilot … marked superseded", vs "the pilot is never edited" | Inconsistency | Reconcile | No |
| QR-15 | NIT | EKS-99's method notes still say "Q1 is upstream of it [EKS-86]" | Stale text | Update the story | No |
| QR-16 | NIT | `knowledge-graph.php` l.60–63 reads portal packages and labels them `global` | Mislabelled graph under A2 | Add to A2's costs | No |
| QR-17 | NIT | §8 prerequisites omit PD-7/PD-8 ratification; §0's "none left open" overclaims; E-12's "not read" is imprecise | Precision | Clarify | No |
| QR-18 | NIT | PD-12 does not say whether EKS defines the vocabulary input format or parses the shape of the EKP's `statuses.yaml` | Possible format coupling | Name the input format's owner | No |

## 6. Ratification conditions and draft Principal decision (enacts nothing)

**Before ratifying PD-4, PD-10 and PD-7's refusal clause:** QR-1, QR-2 and QR-3 must be resolved in a text-only revision. QR-4 to QR-13 are recommended in the same pass.

> **Draft decision (enacts nothing):** "I ratify the five principles of EKS-99 Q1 revision 2 (`e62cf705d`), together with:
> - PD-1, as a package-specific rule stricter than the EKP;
> - PD-2, PD-3 and PD-12, with conditions;
> - PD-5, PD-8, PD-9 and PD-11;
> - PD-6 [full / smaller alternative];
> - PD-7's six dimensions and notices.
>
> I return for targeted revision:
> - PD-4 (complete the matrix with DEC-1 §8, the Documentation Roots ADR, R-40 and option `docs/publicdigit`);
> - PD-10 and PD-7's `APPROVAL_UNVERIFIED` clause (refusal scope and history dependence; caller-extensible designation; choice of approval record under K-1; digest specification).
>
> Nothing is implemented, no package is promoted, and no OWNERS, npm-script, CLAUDE.md or ARB act follows until each slice is separately authorised. EKS-86 remains blocked on D-S3-4."

## 7. Independence declaration

**Read-only.**
- No repository file was created, modified or deleted.
- No state-changing git command was run.
- Scratch files exist only under `/tmp/q1r2-review/`: `pilot.json`, `lists.txt` and `extracts.py`. I edited `extracts.py` there with `sed -i` (my own scratch file only).
- HEAD advanced to `c9d6aed88` during the review through someone else's commit, not mine.

**Sources inspected:**
- the revision; revision 1 (via its review); the review of revision 1;
- Knowledge-Constitution l.78–92;
- `portal/packages/` README and listing;
- `knowledge-lint.php` (l.289–378, l.555–571) and `knowledge-graph.php` l.55–65; the CI workflow;
- `lifecycle.md`, OWNERS, `statuses.yaml`, `authorities.yaml`, the card template;
- ADR-AIP-LOG R-37, R-38, R-40, R-101;
- the Documentation Roots ADR; `documentation-placement.yaml` (via `--list`);
- the S2 contract (§0–§2.4, §4) and the pilot (yaml block parsed; M-table l.535–562);
- DEC-1 header, §2, §8, §9, §14, §15;
- engine `application/briefing.py`, `domain/briefing.py` (parse and scope parts), `adapters/package_files.py`, `adapters/briefing_cli.py`;
- `package.json`; `.claude/CLAUDE.md` A′;
- EKS-99, EKS-86, EKS-80;
- the decision record (header, D-94, D-425 … D-442);
- `developer_guide/eks_briefing` grep;
- the local `briefing.jsonl` (5 records).

**Commands run:**
- `git log`, `show`, `rev-list --count`, `merge-base --is-ancestor`, `check-ignore`, `status`;
- a Python yaml parse of the pilot;
- the extract verbatim and cited-line check at 4d165e7d9, fe1ad7db5, e62cf705d and c9d6aed88;
- a row-maximum scan;
- an append-only check (removed `| D-` rows);
- `php scripts/doc-placement.php --list` and `--scope=cross-product --maturity=research` (exit 2).

**Not run:** tests, artisan, anything touching a database, network operations.
**Not read:** `.env*`, keys, credentials, `storage/`, holdout and lane folders.
