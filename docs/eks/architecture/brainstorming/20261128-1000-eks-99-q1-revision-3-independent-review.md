# EKS-99 — Q1 proposal revision 3: independent review (verbatim)

- **Recorded by:** the author of the revision, verbatim from the reviewer's returned text. The reviewer was read-only and wrote no repository file.
- **Reviewer:** a fresh-context `kos-theory-reviewer` subagent. It is the same model family as the author, not a human, and had no access to the author's session.
- **Brief:** the commission's §9 ("Principal DDD Architect Commission — EKS-99 Q1 Targeted Revision 3", 2026-11-28).
- **Subject:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md`, revision 3, commit `549a74223`.
- **Verdict:** **ACCEPT WITH CHANGES.** 3 new MAJOR findings (QS-1 … QS-3), 9 MINOR, 1 NIT, no BLOCKER. Most of the proposal can be ratified now. PD-4 should be decided on a corrected question (the review's §6). PD-10 can be ratified only with its purpose restated as an integrity and traceability control.
- **Commission rule applied:** a new MAJOR finding means stop and report. **Revision 4 was not started.**
- **Author's spot-checks** (against the original sources):
  - **QS-12 / E-10 confirmed:** R-101 §1 reads "its only **initial** sub-area". Revision 3 dropped "initial".
  - **E-10 precedent confirmed as misdescribed:** `git log --all -- docs/pks/engineering-path/risk_rules.yaml` is empty. The `docs/pks` location was never committed.
  - **QS-2 confirmed:** the accepted S2 v1 is titled "PKS structure assessment and **Knowledge Package** contract v1" (l.1) and uses the term throughout (§2, l.58).
- **The author's disagreements:** none.
  - The author accepts that revision 3 used R-101 §1 as a placement text, which reverses revision 2's own QF-3 correction.
  - The author accepts that the L-PKS recommendation contradicted its own burden-of-proof table (§9.1).

---

# EKS-99 Q1 revision 3: independent falsification review

**Subject:** `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` at `549a74223`. It states its baseline as `4d00afe4f`.

**Reviewer:** a fresh-context, read-only subagent. I am the same model family as the author (Claude), not a human, and I had no access to the author's session. My judgements are advisory only.

**Drift during the review:** HEAD moved to `e136866ca` through other sessions' commits. `e136866ca` adds **D-443** to the decision record, which now has **17** commits since `4d165e7d9`. The subject file is byte-identical to `549a74223`. The rule in §8 M-2 ("highest row at the re-scan commit") handles this drift correctly.

---

## 1. Executive verdict: ACCEPT WITH CHANGES

Revision 3 genuinely improves on revision 2:
- The approval mechanism (V-4: HEAD-only, downgrade instead of refusal, selected context only) is sound and holds up under shallow clones, squash and rebase.
- The trust boundary is now stated honestly in its main point.
- The S2 change classification, the mapping to the EKP gates, the Membership re-derivation and the guide inventory are all accurate.
- Every [VERIFIED] row I re-measured holds. Two have small imprecisions, listed below.

Falsification still finds **3 new MAJOR findings, no BLOCKER**:

- **QS-1 (placement tilts again).** §3 builds its "named conflict" on R-101 §1 as if it were a placement text. R-101 §5 says expressly that it does NOT "establish or resolve a general placement rule". Revision 2 itself withdrew F-Q1-6 on exactly that ground (QF-3).
  - DEC-1 §8's "Any new file stays under `pks/` (R-101)" restates R-101, so counting it separately counts the same text twice.
  - L-PKS fails DEC-1 §8's own burden-of-proof clause, which §9.1 concedes.
  - Under R-37, "improvements without demonstrated insufficiency are rejected by default". The option recommended is therefore the one R-37 rejects by default.
- **QS-2 ("distinct name" is a terminology workaround).** Constitution l.87 is worded by function ("Reusable AI context … loaded for a task"). The accepted S2 v1 itself calls the artefact a "Knowledge Package" (§2.1) and an *extension* of the existing manifest form (l.53).
  - If a briefing package is the same concept, renaming it leaves the conflict in place.
  - If it is a different concept, R-38 requires operational evidence for it.
  - "One act" is also inaccurate: the rename amends S2 v1, the CLI help text and A′.
- **QS-3 (PD-10 claims authenticity but delivers only integrity).** An agent that can commit can produce a "verified approval":
  1. compute the digest with `package check --digest`;
  2. commit a matching row into any file;
  3. pass that file with `--approval-record`.

  §5.1 says "A forged … approval therefore gains nothing", which is false for a committed forgery. RQ-13's mitigations do not mitigate it.

**Can the Principal ratify now?** Yes, most of it:
- the five principles;
- PD-1, PD-2, PD-3, PD-5, PD-6 (or its smaller alternative), PD-8, PD-9 and PD-11, some with conditions;
- PD-7 and PD-12, with conditions;
- PD-10, **only** with its purpose restated in the decision text as an integrity/drift and traceability control, not an authenticity control.

**PD-4 should not be decided on the question as framed in §3.3.** The Principal can decide it directly on the corrected question in §6 below, without a revision 4. Nothing is implementable without separate slice authorisation.

---

## 2. Evidence verification (against the original sources)

| Claim | Result | Source / measurement |
|---|---|---|
| E-1: S2 v1; 12 elements; element 10 v2 "named maintainer (Option B)"; l.53 "extend the existing package-manifest form"; R-b l.168 "quoted verbatim (markdown emphasis removed only)"; no package `authority`/`approval` | VERIFIED | S2 l.53, l.76–89, l.168. **Not drawn out:** S2 §2.1 and the title call the artefact a "Knowledge Package". S2 §4 Q1 records DeepSeek's recommendation of `portal/packages/` "as the smaller change" and names the PKS candidate `pks/<product>/packages/` (QS-1, QS-2) |
| E-2: M-7 recorded for Q1 | VERIFIED | pilot l.558; EKS-80 l.71 |
| E-3: Constitution l.84–87 | VERIFIED | verbatim |
| E-4: README `approved`/`authoritative`; two manifests, only commit `faa8d61e2` (2026-06-27) | VERIFIED | git log |
| E-5: lint reads only `knowledge_id`/`includes`/`includes_optional`; graph node `package`, context `global`, `includes` edges; CI warn-only | VERIFIED | lint l.368–378, l.563–571; graph l.59–67; workflow `continue-on-error: true` |
| E-6: status and authority independent; `derived` = "a generated index, a summary" | VERIFIED | both yaml headers |
| E-7: lifecycle §2 (l.41), §4 gates (l.69–80), §6, §7 | VERIFIED | — |
| E-8: OWNERS facts | VERIFIED | OWNERS l.13–48; nab.raj.sharma holds Knowledge Manager, adjudication and shared |
| E-9: DEC-1 §8 l.236–247, §14 l.382 | VERIFIED; **context omitted** | l.244 sits under the conditional "If confirmed, S2 proposes a small structure…". l.236 is "A new file is proposed **only** if none can serve". §14 crit. 4 calls the product's package "the product's **authoritative** PKS package" (QS-10) |
| E-10: R-101 §1 "`pks/engineering-path/` as its **only** sub-area" | **IMPRECISE** | The source says "its only **initial** sub-area". |
| E-10: R-101 §5 | VERIFIED | — |
| E-10: precedent "moved **out of `docs/pks/engineering-path/`** into `pks/`" | **MISLEADING** | The committed move in `9d284b213` is `scripts/knowledgeos/governance/engineering_path/data/*.yaml` → `pks/engineering-path/`. `git log --all -- docs/pks/engineering-path/risk_rules.yaml` is empty: the `docs/pks` location was an uncommitted interim staging (R-101 §2 text). R-101 §2 also limits the exception to "these three artifacts … and nothing else" |
| E-11: R-37, R-38, R-40 A1/A3 | VERIFIED | ADR-AIP-LOG l.23, 24, 26 |
| E-12: Documentation Roots ADR l.9, 52–58, 121–123, 203 | VERIFIED | `--domain=publicdigit` → `docs/publicdigit` exit 0; `--domain=pks` → `docs/pks` exit 0; cross-product research → PENDING exit 2; product-specific without a domain → exit 1. The migration table covers `docs/knowledge/` **cards** (by `domain:`), not package manifests, so "the ADR schedules migration" applies to L-PORTAL only by inference |
| E-13: engine refusals; `status`/`reviewed_at_commit` carried as text; unknown keys passed through in `fields` | VERIFIED | application l.27–45; domain l.325–348; package_files l.25–47. **Omitted:** `.yml` is also accepted; an unreadable file gives `SOURCE_UNAVAILABLE`, not `MALFORMED_PACKAGE`; RV-9 guards all-digit/octal hashes (relevant to the digest, QS-5) |
| E-14: `--schema`/`--observations` single-valued; `--package/--context/--path/--ref` append; npm appends caller args | VERIFIED | briefing_cli l.89–99; package.json l.31. **Omitted:** `--repo-root` is also caller-controlled; the default observation file is **git-ignored** (`.gitignore:45`) (QS-6) |
| E-15: record header l.3; D-94 "ARB authority" (and "No separate ARB body is currently constituted"); rows to D-442 at baseline | VERIFIED | D-443 exists at `e136866ca` |
| E-16: record 16 commits, D-425 → D-442; other five sources 0; CLAUDE.md since `4872c441d` 1 (`a589db3f8`); 10 test_refs 0; `app/Contexts/Membership` 3 | **VERIFIED** at `4d00afe4f` and `549a74223` | my own `git rev-list --count`; max row 425 at `4d165e7d9` and 442 at both commits |
| E-16: 34 extracts present after removing `**`; 18 match unnormalised; no cited line moved | **VERIFIED** | my script: 34/18/34 at `4d00afe4f`; 0 extracts off their cited line at `4d165e7d9`, `4d00afe4f` and `549a74223` |
| E-17: Membership briefings; Governance `MISSING_PACKAGE` | VERIFIED (presence) | local `briefing.jsonl`: `a367257c` (a589db3f8), `0aa6f90f` and refusal `7b0bfc6f` (bb1cb2dfa). I did not re-trace the links to the plans |
| E-18: A′ l.16; guide 02 l.113/118; guide 04 l.82/87 | VERIFIED | 02 l.212 (a troubleshooting mention) is harmless |
| Placement PENDING exit 2 | VERIFIED | — |
| §12: EKS-86 blocked by D-S3-4 | **INCOMPLETE** | EKS-86 also lists EKS-82…84 as dependencies, and EKS-84 is "PLANNED · NOT AUTHORISED" (QS-9) |

---

## 3. QR-1 … QR-18 resolution

| QR | Result | Evidence |
|---|---|---|
| QR-1 | **PARTLY** | The five options and the governing texts are now present, which is real progress. But the matrix is unfair in four places (QS-1):<br>• R-101 §1 is used as placement-governing, against R-101 §5 and revision 2's own QF-3 correction;<br>• DEC-1 §8 is ✓ for L-PKS although its "only if none can serve / burden of proof" clause is unmet (§9.1);<br>• "R-101 §1 ✗" for L-PORTAL, although §1 is a permission, not a mandate, and §5 lists `docs/knowledge` as a PKS location;<br>• "R-40 A1 ✓ in spirit" for L-PKS, although every option is a case-by-case placement pending A1.<br>Omitted evidence: EKS's own machine-read schema `docs/knowledge/schema/bounded-contexts.yaml` sits outside `pks/` (cited in revision 2, dropped here); S2 §4's recorded portal recommendation.<br>Row 9 uses lex posterior without lex superior (Constitution edits need ADR + ARB). "One act" is inaccurate (QS-2) |
| QR-2 | **RESOLVED** | HEAD-only: `git show HEAD:<record>` and the comparison of the working tree with HEAD both work at depth 1. Squash and rebase do not matter. Selected context only. Downgrade instead of refusal. New residues are in QS-3 and QS-4 |
| QR-3 | **PARTLY** | Caller control is stated and effective inputs are recorded. But the record of those inputs is itself caller-controlled (`--observations` can be overridden) and, by default, git-ignored. `--repo-root` (which repository HEAD the checks run against) is unlisted. "Convention plus detection" therefore overstates the detection (QS-6) |
| QR-4 | RESOLVED | The ARB log is recommended, and the product record is allowed only after K-1. R-37's `engineering/` edit restriction is acknowledged |
| QR-5 | **PARTLY** | A versioned, non-circular digest is specified. It has no parser or type profile: dates are not JSON-serialisable, YAML 1.1 turns `0123` into 83 and `yes` into True, duplicate keys keep the last value, and non-string keys break `sort_keys`. `.yml` is unaddressed (QS-5) |
| QR-6 | RESOLVED | 0, re-measured |
| QR-7 | RESOLVED | Now a governance duty only |
| QR-8 | RESOLVED | EKP meanings are unchanged; "never authoritative" is labelled a package rule. Residue: a term collision with DEC-1 §14 and EKS-80 (QS-10) |
| QR-9 | RESOLVED | Gate mapping table with named deviations; `superseded_by` matches lifecycle §3 |
| QR-10 | RESOLVED, with residue | Classification table present. Residue: the rename that L-PKS needs is an unlisted S2 change; the freshness pull-forward also departs from DEC-1 §8's approved v2 deferral; normalisation v1 narrows R-b (QS-11) |
| QR-11 | RESOLVED | M-2 and M-3 re-derive the set. D-439 and D-440 citations verified |
| QR-12 | RESOLVED | All prescribing sites listed. "Refuses every request" is correct (application l.37–39) |
| QR-13 | **PARTLY** | Labels added. But PD-10's rationale overclaims (QS-3). L-PKS is labelled an R-37 expansion with insufficiency not shown, yet still recommended (QS-1). The "briefing package" concept is not tested under R-38 (QS-2). PD-7's engine notices are unlabelled |
| QR-14 | RESOLVED | EKS-80 l.20 (b) "marked superseded" is matched by the annotation at M-11 |
| QR-15 | RESOLVED | `164e27faf` changed EKS-99; the corrected wording is present |
| QR-16 | RESOLVED | — |
| QR-17 | RESOLVED, NIT | Approval-record designation is missing from the §8 prerequisites (it appears only in §10 and §11) |
| QR-18 | **PARTLY** | Format ownership is named. But §5.5/PD-1 have EKS hard-code `authoritative` and `generated`, against PD-12's "EKS hard-codes no … vocabulary value" (QS-7) |

**The author's disagreements X-1 … X-4:**

| # | Assessment |
|---|---|
| X-1 | **Correct on its main point.** S2 l.168 says verbatim "quoted verbatim (markdown emphasis removed only)", so normalisation is existing v1. But the proposed "precise definition" (`**` and `__` only, applied to the source) *narrows* "markdown emphasis": single `*` and `_` are excluded, and the record has about 222 single `*`. Stripping `__` from source can also break identifiers such as `__construct`. It should be labelled as a narrowing interpretation for acceptance, not as a mere restatement |
| X-2 | **Agree** that L1 cannot enforce. The claimed "detection" is weaker than stated (QS-6) |
| X-3 | Fine |
| X-4 | Fine as a scope note. §12's "D-S3-4 only" is incomplete (QS-9) |

---

## 4. PD-1 … PD-12

| PD | Assessment | Disposition |
|---|---|---|
| PD-1 | Sound. Reconcile with "authoritative PKS package" in DEC-1 §14, EKS-80 (b) and EKS-99 (QS-10). Supply the forbidden and default values as inputs, or declare them EKS contract constants (QS-7) | ACCEPT WITH CONDITION |
| PD-2 | Accurate mapping; the deviations are honest | ACCEPT |
| PD-3 | Sound | ACCEPT |
| PD-4 | The question is mis-framed (QS-1, QS-2). Use the corrected question in §6 | **REVISE (framing); the Principal may decide directly on the corrected question** |
| PD-5 | Correct; R2 noted | ACCEPT |
| PD-6 | Feasible; honest about what it cannot detect. Needs: the normalisation labelled as an interpretation (QS-11); an explicit reading of DEC-1 §8's v2 deferral of the "automatic freshness engine" | ACCEPT WITH CONDITION (or the smaller alternative) |
| PD-7 | The dimensions are clean and no new refusal is added. Unspecified: a *supplied but unreadable* vocabulary file. Implemented like `--schema`, it would refuse with `SOURCE_UNAVAILABLE`, which would breach "no new refusal" (QS-13). The approval dimension should fall back to V-2 if PD-10 is withheld | ACCEPT WITH CONDITION |
| PD-8 | Right size. Unspecified: whether a history-check failure after a squash-merge blocks supply (QS-13) | ACCEPT WITH CONDITION |
| PD-9 | Sound. Add the approval-record designation to the prerequisites | ACCEPT WITH CONDITION |
| PD-10 | The mechanism is sound for integrity and drift: robust, non-refusing, correctly scoped. Its stated purpose overclaims authenticity (QS-3). Co-occurrence check, no revocation path (QS-4). Digest profile missing (QS-5) | **ACCEPT WITH CONDITIONS** (purpose restated in the decision text; QS-4 and QS-5 become RED requirements of ID-2/ID-3). Otherwise REVISE |
| PD-11 | Verified against the engine | ACCEPT |
| PD-12 | Hexagonal and product-independent. The residual is understated (QS-6) | ACCEPT WITH CONDITION |

**Grouping:** §10's "PD-5, 7, 10, 11, 12 as one group" does not hold. PD-5 and PD-11 do not depend on PD-10, and §5.1 itself offers V-2 as the fallback "if PD-10 is not ratified" (QS-8).

---

## 5. New findings register

| ID | Sev | Class | Finding and evidence | Impact | Required action | Blocks? |
|---|---|---|---|---|---|---|
| QS-1 | MAJOR | inconsistency + factual error | **The placement conflict is overstated.**<br>• R-101 §5: "This ruling does NOT … establish or resolve a general placement rule". Revision 2 withdrew F-Q1-6 on this ground (QF-3; revision 2 l.98, l.112). Revision 3 reinstates R-101 §1 as "an approved text naming a home" without acknowledging the reversal.<br>• DEC-1 l.244 cites "(R-101)" and sits under "If confirmed, S2 proposes…". The Principal later accepted S2 with the location left open and the portal as a candidate (S2 §4 Q1).<br>• DEC-1 l.236 ("only if none can serve") and l.243 ("burden of proof stays with the new structure") are unmet for L-PKS per §9.1.<br>• R-37: "improvements without demonstrated insufficiency are rejected by default".<br>• Omitted counter-evidence: `bounded-contexts.yaml`, a machine-read product input under `docs/knowledge/`, consumed by EKS; S2's recorded portal recommendation.<br>• Precedent misdescribed (E-10 row above).<br>• Row 9 ignores the Constitution's higher rank | The Principal would choose on a tilted matrix, again. The recommendation contradicts the proposal's own §9.1 | Correct row 3. Reframe PD-4 (§6). State that L-PKS needs an explicit R-37 override with stated reasons. Add the omitted evidence | PD-4 |
| QS-2 | MAJOR | architectural deficiency | **The "distinct name" does not dissolve the Constitution conflict.**<br>• Constitution l.87 is worded by function.<br>• S2 v1 (accepted) is titled "Knowledge Package contract", and §2.1 says "A Knowledge Package is the product-owned index". l.53 calls it an extension of the existing manifest form.<br>• The CLI help says "a knowledge package file"; A′ says `<knowledge package>`.<br>• §3.3 says both "a **different artefact**" and "satisfied by a name, not a new concept", which contradict each other.<br>• The rename is missing from §6 and §7.3.<br>• "One act" is inaccurate. Under D-94/E-8 every act is the same human anyway, so act count does not discriminate between options | The core L-PKS ground fails on either horn: same concept (the conflict stands) or new concept (R-38 applies) | Replace the rename route with an explicit Principal **interpretation** of Constitution l.87 (R-38's "interpret, don't add") or an amendment. List the S2, CLI and A′ terminology changes. Drop act-count as a ground | PD-4 |
| QS-3 | MAJOR | architectural deficiency (overclaim) | **PD-10 proves integrity, not authenticity.**<br>• Agents commit in this repository, and act rows in the decision record are routinely written by the agent.<br>• PD-8 provides `--digest`, and `--approval-record` is caller-extensible. Committing a row and passing the file gives a "verified approval".<br>• §5.1 "A forged … approval therefore gains nothing" is false for a committed forgery. §9.1's "AI agents author packages" rationale implies protection that is not delivered.<br>• RQ-13 is rated "low", and its mitigations (designated record, digest, committed-only) do not stop a committing agent. Only human review of git history does | A misdescribed control would be ratified. "approved (verified)" may be read as "the Principal approved" | Restate PD-10 as "detects post-approval drift and links content to a committed act; does not establish who made the act". Correct §5.1 and RQ-13. State the combined path | PD-10 as worded (ratifiable with restated text) |
| QS-4 | MINOR | architectural deficiency | §5.2 check (2) is textual co-occurrence (row id + `knowledge_id` + digest). `approval.act` is outside the digest. A *review* or *rejection* row that names the digest passes the check. `status` is outside the digest, so a revocation done by changing status can be reversed without an act. "Removing the row" contradicts the append-only records | False "approved" from a non-approval act | A fixed act token (e.g. `APPROVES <knowledge_id> <digest>`) and a revocation token with precedence, as RED tests in ID-2/ID-3 | No (condition) |
| QS-5 | MINOR | inconsistency | Digest over "the parsed YAML mapping" has no type profile. Measured: PyYAML gives `date` (JSON error), `0123`→83, `yes`→True. The engine already guards RV-9 for hashes. `.yml` is accepted by the engine but the rule names only `.yaml` | Undefined or non-portable digests | Restrict to JSON-compatible scalars and string keys; reject duplicate keys and dates; cover `.yml` | No |
| QS-6 | MINOR | inconsistency (residual understated) | `--observations` (single-valued, overridable) decides where the "detection" record goes. The default file is git-ignored. `--repo-root` decides which repository HEAD is checked. Neither appears in §4 or RQ-17 | "Detection at L1" can be switched off by the party it is meant to detect | State both. Detection at L1 is local, not durable, and caller-defeatable | No (PD-12 text condition) |
| QS-7 | MINOR | inconsistency | PD-12 says no vocabulary value is hard-coded, but §5.5 and PD-1 hard-code `authoritative` and `generated` | Contradiction | Make them inputs, or state them as S2 §2.1 contract constants | No |
| QS-8 | MINOR | inconsistency | The group ratification conflicts with V-2 being offered as the PD-10 fallback, and with PD-5 and PD-11 being independent of PD-10 | Unnecessary coupling | Group PD-7, PD-10 and PD-12 only; V-2 as the fallback | No |
| QS-9 | MINOR | factual (incomplete) | §12 omits EKS-86's dependency on EKS-84 ("PLANNED · NOT AUTHORISED") | The LCOM4 path is understated | Add it | No |
| QS-10 | MINOR | inconsistency | PD-1 "never authoritative" vs DEC-1 §14 ("the product's authoritative PKS package"), EKS-80 (b) ("its own authoritative package") and the EKS-99 purpose | Term collision | State the reading: "official, product-owned", not EKP `authority: authoritative` | No |
| QS-11 | MINOR | inconsistency | Normalisation v1 narrows R-b (single `*`/`_`; stripping `__` can break identifiers). The freshness pull-forward needs a DEC-1 §8 reading, not only ID-12 | Silent narrowing; an approved deferral is bypassed | Label it an interpretation for acceptance; add DEC-1 §8 to §6 and §10 | No |
| QS-12 | NIT | factual | E-10 drops "initial" from R-101 §1. The path changed from `pks/<product>/packages/` (S2 §4, revision 2) to `pks/packages/` without a note | Precision | Correct | No |
| QS-13 | MINOR | inconsistency | Unspecified failure modes: a supplied but unreadable vocabulary file (refusal vs notice); validator history checks after a squash-merge (do they block supply?); approval-record designation missing from §8 prerequisites | "No new refusal" could be breached at implementation | Specify notice/downgrade behaviour; add the prerequisite | No |

**Checks the proposal passes:**
- "Downgrade, never refuse" is sound fail-closed reasoning *for authority*.
- "The package file must equal HEAD" is coherent with PD-11, because drafts live in unlisted files; an in-place edit correctly reads "not verified".
- HEAD-only verification is robust at depth 1 and after squash or rebase.
- `npm run x -- args` does append, and argparse `store` does keep the last value.
- The §9.1 labels for PD-6, PD-8, PD-11 and PD-12 are defensible.
- §8's Membership requirements are complete apart from QS-13.
- No pretended ratification: every proposal is labelled [PROPOSED], and §14 holds.

---

## 6. Ratification conditions and draft Principal decision (enacts nothing)

**Corrected PD-4 question:** *"Is an EKS briefing index a 'Knowledge Package' under Constitution l.87?*
- *If **yes**: L-PORTAL. Amend the portal README. Read DEC-1 §8 l.244 as conditional on a new structure, which S2 did not require.*
- *If **no**: record that distinction as an interpretation of l.87 (R-38). Then make an ARB act under R-37 that records the R-37 override explicitly, because insufficiency is argued, not demonstrated. That act adds a PKS sub-area, and S2, the CLI and A′ terminology are amended accordingly."*

> **Draft decision (enacts nothing):** "I ratify the five principles of EKS-99 Q1 revision 3 (`549a74223`), together with:
> - PD-1, with 'authoritative' in DEC-1 §14 and EKS-80 read as 'official, product-owned';
> - PD-2, PD-3, PD-5, PD-8, PD-11;
> - PD-6 [full / smaller alternative], with normalisation v1 accepted as a narrowing interpretation of S2 R-b and DEC-1 §8's freshness deferral read as lifted to that extent;
> - PD-7, with failure of any supplied input giving a notice or downgrade, never a refusal;
> - PD-9, with approval-record designation added as a prerequisite;
> - PD-12, recording that at L1 the observation location and the repository root are caller-controlled and detection is local only;
> - PD-10 **as an integrity and traceability control**: it detects change after approval and links content to a committed act in a designated record. It does not establish who made the act; authenticity rests on human review of git history. ID-2/ID-3 must specify an explicit approval token, a revocation token and a typed digest profile. Until PD-10 is implemented, approval is display-only (V-2) and never 'approved'.
>
> On PD-4 I decide [Knowledge Package → L-PORTAL / distinct artefact → interpretation of l.87 + ARB act with an explicit R-37 override].
>
> I designate the ARB rulings log as the approval record.
>
> Nothing is implemented. No package is promoted. No OWNERS, npm-script, CLAUDE.md or ARB act follows until each slice is separately authorised. EKS-86 remains blocked on D-S3-4 and EKS-84."

---

## 7. Independence declaration

**Read-only.**
- No repository file was created, modified or deleted.
- No state-changing git command was run.
- My only scratch file is `/tmp/q1r3-review/pilot.yaml`, the pilot's YAML block (pilot l.120–525).
- Other sessions advanced HEAD from `549a74223` to `e136866ca` while I worked.

**Sources read:**
- the subject at `549a74223` and revision 2 (`git show e62cf705d`, by grep);
- the revision-2 review;
- Constitution l.78–92; the portal README and listing;
- `knowledge-lint.php` l.362–380, l.560–573; `knowledge-graph.php` l.55–70; the lint workflow;
- `lifecycle.md` l.25–115; OWNERS; `statuses.yaml`; `authorities.yaml`;
- the Documentation Roots ADR (l.1–12, 45–62, 112–128, 198–206);
- ADR-AIP-LOG R-37, R-38, R-40, R-101;
- the S2 contract l.1–12, l.40–200, l.270–295; the pilot (M-table and YAML block);
- DEC-1 header, l.228–260, l.370–390;
- the engine: `package_files.py`, `briefing_cli.py`, `application/briefing.py`, `domain/briefing.py` l.318–352;
- `package.json`; `.claude/CLAUDE.md` A′ (by grep); `pks/engineering-path/README.md`; `developer_guide/eks_briefing` (by grep);
- EKS-80, EKS-82, EKS-83, EKS-84 (status lines), EKS-86, EKS-99;
- the decision record (header, D-94, D-439, D-440, maximum row);
- the local `briefing.jsonl`.

**Commands run:**
- `git log`, `show`, `rev-list --count`, `diff --stat`/`--quiet`, `check-ignore`, `grep`, `status --porcelain`;
- `php scripts/doc-placement.php --list` and four `--scope`/`--domain` queries;
- Python: a YAML parse of the pilot, the extract and cited-line check, a digest and type-profile probe.

**Not run:** tests, artisan, the EKS CLI, anything touching a database, network operations.

**Not read:** `.env*`, keys, credentials, `storage/`, holdout or lane folders.
