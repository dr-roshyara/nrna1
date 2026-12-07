# Architecture metrics and EKS — research finding (not a decision, not a design)

| | |
|---|---|
| **Status** | RESEARCH FINDING. Nothing here is an accepted rule, threshold, exception or design. |
| **Author** | the EKS session (Claude), 2026-12-07, at the Principal's request ("can we implement the metrics in EKS to maintain the quality of architecture … write your review"). |
| **Reviewed by** | the Principal Reviewer (ChatGPT), relayed 2026-12-07: direction agreed; three corrections (§4), all accepted here. |
| **Source** | *Software Architecture Metrics* (Ciceri, Farley, Ford et al., O'Reilly 2022), Ch 1–10. |
| **Placement** | `docs/eks/evaluation/`, following the EKS-118 records. `scripts/doc-placement.php` has no `eks` domain, and `--scope=cross-product --maturity=research` returns **PENDING (ADR:OQ-2)**: placement recorded as PENDING, for governance. |
| **Labels** | **[F]** fact with a reproducible command · **[I]** interpretation · **[R]** recommendation (no authority). |

## 1. Answer in one paragraph
**[R]** EKS should support architecture metrics as **evidence**, not compute them and not judge the product. Repository verification (`tests/Architecture`, deptrac, phpstan, pdepend) produces the measurements; PKS holds the product's accepted rules, thresholds and exceptions; EKS may define generic metric concepts and an evidence contract, and deliver findings to tasks; the Principal decides. Three statuses are kept apart: **measurement** (what a tool found), **architecture** (does it break an accepted rule), **governance** (what action is authorised).

## 2. Repository facts (at `a8968210b`)
| # | Fact | Evidence |
|---|---|---|
| F1 | No architecture test checks dependency cycles ("cycle" matches in `tests/Architecture` concern lifecycles). | `grep -rn -i "dependency cycle\|beFreeOfCycles\|circular" tests/Architecture` → none |
| F2 | deptrac layers cover 3 of 15 contexts (Contestation, Adjudication, Election) plus Shared. | `deptrac.yaml:48-68` |
| F3 | The CBO trend holds 3 snapshots, all 2026-08-03; LCOM4 2 runs. | `engineering/verification/metrics/trend.jsonl`, `engineering/verification/observations/lcom4.jsonl` |
| F4 | A finding → decision → outcome → assessment lifecycle already exists, with an `INCONCLUSIVE` verdict: `recommendations.jsonl` (10 issued), `decisions.jsonl` (2 decided), `outcomes.jsonl` (1), `assessments.jsonl`; code in `scripts/observations/` (`recommendation-observer.php`, `outcome-record.php`, `assess.php`, `dashboard-renderer.php`). | those files |
| F5 | **Parsed** cross-context references (nikic/php-parser, names resolved, comments excluded), Domain + Application code only: **one cycle, Committee ⇄ Membership.** Committee → Membership: `Committee/Application/ReadModel/CommitteeMembershipReadModelAdapter.php` uses `Membership\Domain\…\CommitteeId`, `MemberId`. Membership → Committee: `Membership/Application/Committee/GetCommitteeDashboard.php` and `…/DTOs/CommitteeDashboardDTO.php` use `Committee\Application\ReadModel\…`. No other Domain/Application cycle. | script in the session scratchpad (read-only); reproducible by parsing `app/Contexts/*/{Domain,Application}` |
| F6 | Including Infrastructure (text match, not parsed), one cycle group of 6 contexts (Organisation, Governance, Platform, Geography, Membership, Committee); most closing edges are Infrastructure adapters implementing another context's port, e.g. `Membership/Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`. | text match on `App\Contexts\X\` |
| F7 | Membership Domain/Application code references `App\Contexts\TenantAuth\…\TenantUser` (3 files) and `App\Contexts\Subscription\…\FeatureGateService` (1 file); **no such namespace exists** in `app/`. | parsed scan; `grep -rlE "namespace App\\\\Contexts\\\\(TenantAuth\|Subscription)" app` → none |

## 3. Interpretation
- **[I]** F5 is a measured structural property, **not yet an architectural violation**: no accepted PKS rule forbids it today, and its ownership semantics (who owns the read model, the identifiers, the use case) are unexamined. → candidate investigation `PBDIGIT-441`.
- **[I]** F6 shows why "zero package cycles" (Ch 9) must be layer-aware here: consumer-owned ports deliberately create namespace cycles through Infrastructure.
- **[I]** F7 is not a metric question but a possible defect (references to classes that do not exist). → `PBDIGIT-442`.
- **[I]** F3 + F4: the weak link is measurement → action, not a shortage of metrics. Adding collection cadence before that loop is used would add noise.

## 4. Principal Reviewer's corrections (accepted)
1. Keep three concerns apart: product architecture fitness · EKS knowledge-delivery fitness · engineering decision effectiveness.
2. No hard cycle rule and no shrink-only baseline yet: a baseline must not turn an unreviewed condition into an accepted exception.
3. Do not schedule CBO/LCOM4 snapshots until usefulness is shown. (Withdraws recommendation 3 of the review.)

## 5. Where this finding disagrees with the Principal Reviewer
1. **No new framework name yet.** "EFEF" as a new EKS capability would risk a second lifecycle beside F4 (ES-005.4: consume or extend, never create a second). Any design should start as an extension of `scripts/observations/` and its records.
2. **Sequencing.** The methodology is frozen; product delivery has priority, and G-3 (the briefing contract) is in flight. A metric-evidence design study should follow the G-3 design, not run beside it; briefing integration depends on the G-3 ADR anyway.
3. **One occurrence.** One book review and one cycle are not grounds to promote a capability (ES-006.1).

## 6. Not authorised by this finding
Any code, test, rule, threshold, baseline, deptrac change, scheduled collection, briefing-contract change, package change or new EKS capability. The design study and both backlog items need separate Principal decisions.

*Traceability:* EKS-118 context (G-3 briefing contract, DEC-1 §7.2); backlog `PBDIGIT-441`, `PBDIGIT-442`; book chapters cited by number.

## Correction (2026-12-07, after the EFEF Draft 1 independent review `ac4dd55af`; verified by the author)
The text above is kept as written; these corrections govern where they differ.
1. **§3 bullet 1 and §4 correction 2 were wrong.** An accepted rule forbids the Committee ⇄ Membership edges: ratchet rule **A-3** (`tests/Architecture/ArchitectureRatchetTest.php`; hexagonal baseline `docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md`, ACCEPTED 2026-11-13). The three non-published Domain/Application edges are already listed as known A-3 violations in the shrink-only baseline `tests/Architecture/baselines/architecture-ratchet.json` (l.618, 989, 996), and remediation is assigned to **R-2** (baseline §5, §11, §12). `MemberId` is published language (`published-language.json`). This is recorded debt with remediation, not an unreviewed condition.
2. **F7 was not new.** All TenantAuth/Subscription references (including `EloquentTenantUserRepository.php` itself) are baselined A-3 entries of class `"artefact (dangling)"`, remediation "delete the dead code path when touched" (l.1024, 1080, 1087, 1108, 1157).
3. **F4 was imprecise:** one of ten recommendations was decided (two decision records for `REC-eaf245474a`).
4. **F6** (six-context cycle) is now parser-confirmed by the reviewer.
5. **Canonical discovery missed** the PARKED Engineering Assessment Commission (`docs/knowledgeos/KnowledgeOS_Research_Backlog.md:61`; `KnowledgeOS_Deferred_Architecture_Register.md:36`), which covers the same question.
**Cause:** the author named the ratchet but did not read its baselines before claiming novelty.
