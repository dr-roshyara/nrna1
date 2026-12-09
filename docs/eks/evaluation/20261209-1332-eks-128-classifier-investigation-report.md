# EKS-128 — Classifier investigation: the investigator's report (recorded verbatim)

Recorded by the EKS session on 2026-12-09, as delivered by the independent investigator (a fresh Claude subagent designated by the Principal; limits in commission §7). Unedited below the line. sha256 of the text below: `dbbe2bc80bbb5ed64b635d54a9adfd59ad86177bff0cebe9f43d256f3afedcd3`. **Not accepted:** the Principal makes the assessment (G-3 decision record §13 item 5). The EKS session spot-checked two citations (rules file last changed `322ba6780`; Step 4 review :294 "Risk tier R2: correct"); both match.

---

# EKS-128: records-only investigation of the engineering-path classifier on S-5 (PBDIGIT-433). Investigator's report

**Date:** 2026-12-09. **Commission:** `docs/eks/evaluation/20261209-1332-eks-128-classifier-investigation-commission.md`, including §7 (amendment S1–S4) as relayed. **Investigator:** independent subagent. I wrote nothing to the repository and made no git write.

## Header

**Scope confirmed.** The five plans in commission §2 are the complete set.
- Under `docs/plans/`, only these five files mention PBDIGIT-433, and all five record `engineering-path:classify` output: 20261130-1430 (parent), 20261201-2042 (Step 3.4), 20261202-0011 (Step 4), 20261203-1217 (Step 5) and 20261208-0707 (Steps 6–8).
- **Not added:** other plans mention "S-5" and the classifier, for example `20261201-0654-cap03…` and `20261209-0832-in-force-members…`. None of them is PBDIGIT-433.
- **Noted but excluded (they are not plans):** slice evidence files 34, 36, 40, 41, 44 and 45 in `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/` also record tiers. 34 and 36 are fresh runs (R2). 40 and 41 restate R2 from plan §E. 44 and 45 restate R0 from plan §E. They are used once below, as process evidence.

**Commands run (all read-only):**
- `git log`, `git show`, `git rev-parse`, `git hash-object`, `git status --porcelain [--ignored]`, grep, sed and find;
- `npm run --silent engineering-path:classify -- <paths>` once per plan, plus one `--json` run;
- `npm run --silent engineering-path:rules-check` printed: "17 rules, default R1. calibration: 74/74 as expected".

**S4, side effects of the commands:**
- **First comparison.** I took `git status --porcelain` before and after the runs. Two tracked files changed in between: `docs/eks/evaluation/20261209-1332-eks-128-architecture-review-position.md` and `…-classifier-investigation-commission.md`. The harness reported the commission file as changed on disk; its new §7 is the amendment. I attribute both changes to concurrent editing by the EKS session, not to the commands.
- **Controlled second check.** I took a status snapshot, ran classify and rules-check, and took a second snapshot. The tracked and ignored status was identical, and no file under the repository (node_modules excluded) was newer than the snapshot.
- **`__pycache__`.** The `.pyc` timestamps and sizes were unchanged.
- **Result:** no side effect found, so I relied on the live re-runs.

**S1, historical version integrity:**
- **Rules file.** `pks/engineering-path/risk_rules.yaml` was last changed in `322ba6780` (2026-11-27 13:11). Its blob `42fbc9fb…` is identical at that commit, at HEAD and in the working tree. Every S-5 classification point (2026-11-30 to 2026-12-08) therefore used today's rules and today's 74 calibration cases. 74 is also the count at `322ba6780`.
- **Engine, the files on the classify path.** These are `eks_path.py`, `domain/classification.py`, `domain/paths.py`, `adapters/cli.py`, `adapters/repository_paths.py` and `adapters/yaml_files.py`.
  - Plan 1 (Rev 1 `b76feb005`, 2026-11-30 14:11) ran on the engine as of `70767cec1`.
  - Plans 2–5 ran after `8aef98b0a` (EKS-113, 2026-11-30 21:46). That commit changed only `cli.py` and `repository_paths.py`: classify now refuses directory arguments.
  - `classification.py` (`17c00336`) and `paths.py` (`ef8ac97d`) have the same blobs from `70767cec1` to today, so the matching of file paths did not change.
  - Later engine commits (EKS-115/117/118/122) touched only the briefing and fix-effect code.
- **Historical tier against today's re-run.** For file paths they are the same.
- **Caveat for plan 1.** Plan 1 does not record the exact command arguments, and its engine still accepted directories. Its §10 groups files by directory, so I cannot verify whether files or directories were passed. Plan 1's **inputs are unverified**; its rules version is verified.
- **Checkout.** It is not recorded whether the classifier ran in the main checkout or in `../nrna1-s5`. Because the rules and the matching code were identical throughout, this cannot have changed a tier.

**Deciding rules found.** No path fell to `default_tier: R1`. Every R1 below was decided by the explicit rule `app/**` ("local production or tooling change").

## Table

The calibration cases named in the table:
- **Mem-Dom:** `app/Contexts/Membership/Domain/Organisational/Member.php`, R2.
- **Mem-App:** `…/Membership/Application/DTOs/CsvImportPreviewDto.php`, R2.
- **Mem-Infra:** `…/Membership/Infrastructure/Organisational/PostgresMemberRepository.php`, R1 ("must NOT be escalated").
- **Arch:** `tests/Architecture/TenantIdEnforcementTest.php`, R2.
- **Geo-Mig:** `app/Contexts/Geography/Infrastructure/Database/Migrations/Tenant/…`, R2.
- **Ord-test:** for example `tests/Feature/Election/CsvVoterImportTest.php`, R0.

No calibration case names any Organisation path, any `Ports/` path, a `.json` file or an `OrganisationMigrations/` path. No exact case exists for any S-5 path. Comparable cases are the same rule shown in another context, and they show only coverage.

Path classes:
- **Dom:** `app/Contexts/Organisation/Domain/Import/*`.
- **App:** `…/Application/Import/*`, ports excluded.
- **Ports:** `…/Application/Import/Ports/*`. These also match the R2 rule `app/**/Ports/**`; the output names only the Application pattern.
- **Infra:** `…/Infrastructure/Import/*` and `OrganisationServiceProvider`.
- **Mig:** `…/Infrastructure/Database/OrganisationMigrations/*`.
- **ArchT:** `tests/Architecture/*`, including `baselines/published-language.json`.
- **T:** `tests/Unit/…` and `tests/Feature/Contexts/Organisation/Import/…`.

Recorded tiers and re-run tiers agree for every path, in every plan. Plan 1 named `ImportRun.php`, `RowExecution.php` and `Infrastructure/Import/Jcs.php`, which do not exist today. They were classified as planned paths and gave the same tiers.

| Plan | Path class (files) | Recorded | Re-run | Deciding rule | Calibration | Reviewer coverage of the tier (S2) | Process effect (S3) | Demonstrable contribution |
|---|---|---|---|---|---|---|---|---|
| 1 Parent (Rev 1 → 2.1, D-457) | Dom (8), App (5), Ports (5) | R2 | R2 | `app/Contexts/*/Domain/**`, `app/Contexts/*/Application/**` | comparable: Mem-Dom, Mem-App; none for Ports | **(b)** Rev 1 review (`2026-11-30-…-s5-plan-independent-review.md`, REJECT) and Rev 2 validation (`…-rev2-independent-validation.md`): no tier, R2 or classifier discussion found. No recorded challenge. | Corroborating: D-411 ("Every slice still needs its own plan and go", register :2531) and the EP-01 instruction already required a plan; Principal approval was given anyway (D-457) | none traceable |
| 1 | Infra (9), Mig 500300, provider | R1 | R1 | `app/**` | Infra: comparable Mem-Infra. Mig: none; Geo-Mig is a context migration with the opposite tier (the R2 migration pattern `app/Contexts/*/Infrastructure/Database/Migrations/**` does not match `OrganisationMigrations`) | (b) | Corroborating | none |
| 1 | ArchT (5) / T | R2 / R0 | R2 / R0 | `tests/Architecture/**` / `tests/**` | comparable: Arch / Ord-test | (b) | Corroborating | none |
| 2 Step 3.4 (D-465) | App (1), Ports (1) / Infra (1), provider | R2 / R1 | R2 / R1 | as above | as above | **(c)** No saved independent plan review was found. D-465 cites the Principal's "Principal DDD Architect review — S-5 Step 3.4", which is not in the repository. The Step 3.4 implementation review does not discuss the tier. | Corroborating (D-411) | none |
| 3 Step 4 (Rev 1 → 2.3, D-473) | Dom (3), App (5), Ports (6), ArchT json | R2 | R2 | as above | as above | **(a) accepted.** Rev 1 review `2026-12-02-…-step4-plan-independent-review.md:294-300`: "Risk tier R2: correct", re-run. **S4P-9** (MINOR, :322) corrected the assessed path list, not the tier. Rev 2 review `…-rev2-independent-review.md:16, :261`: "the R2 path list is complete", but R2 was **not reproduced**. Rev 2.1 review (R21) and Rev 2.2 verification (M1–M4, "not saved", plan :13): (c). | Corroborating (D-411) | record-level only (see Inconclusive) |
| 3 | Infra (4), Mig 500500, provider | R1 | R1 | `app/**` | as plan 1 | as above | Corroborating | none |
| 4 Step 5 (Rev 1 → 1.4.1, D-491) | Dom (4), App (6), Ports (3), ArchT (5) | R2 | R2 | as above | as above | **(a) accepted.** Rev 1 review `2026-12-03-…-step5-plan-independent-review.md:42-44, :208, :403`: re-run, "R2 is supported". **S5R-9** (:512-525) flagged a mismatch between the risk-tier list and §H, which led to the Rev 1.1 reclassification (plan :662). Rev 1.1 check :120-123: consistent, not re-run. Rev 1.2 check :89: covered, not re-run. Rev 1.3 and 1.4 checks: (b); their "classifier" mentions are `SqlStateFailureClassifier`. Rev 1.4.1 check :16: tier unchanged. | Corroborating (D-411; Session A charter of 2026-12-03, CONTEXT-publicdigit :31) | record-level only |
| 4 | Infra (3), Mig 500600, provider / T (3) | R1 / R0 | R1 / R0 | `app/**` / `tests/**` | as above | as above | Corroborating | none |
| 5 Steps 6–8 (Rev 1 → 2.1, D-513) | App `ImportRowExecutor`, `ImportReport`; ArchT (2) | R2 | R2 | as above | as above | **(a) accepted.** Rev 1 review `2026-12-08-…-steps6-8-plan-rev1-independent-review.md:16`: "R2 reproduced, with the same per-path tiers". **P678-17** (OBSERVATION, :45): §E listed `ImportReport.php`, which no slice edits; plan §E was amended. Rev 2 check `…-rev2-check.md:13`: R2 matches §E. | Corroborating (D-411; charter :31) | record-level only |
| 5 | Infra `PostgresImportRowStore` / T (4) | R1 / R0 | R1 / R0 | `app/**` / `tests/**` | as above | as above | Corroborating. Slices 7.1 and 7.2 were R0 at slice level (evidence 44:8, 45:8) and still had their own GO and an independent review (plan §D; D-518, D-519). | none |

## Demonstrated contribution

- **None was demonstrated for the tier values.**
  - No tier value is shown to have caused a process requirement, an engineering decision or a change of course.
  - No register decision from D-455 to D-532 refers to the risk tier. I searched for "risk tier", "engineering-path", "classifier" and R2/R3; the only R2 hits name a plan revision or planted faults.
- **Fact, not contribution:** reviewers reproduced the recorded R2 for plans 3, 4 and 5, which shows the classifier gives the same answer on re-run.

## No demonstrated contribution

- **Plan requirement (S3).** Every plan came out R2, meaning "plan required (EP-01)".
  - That requirement already existed: D-411 (2026-11-27, register :2531: "Every slice still needs its own plan and go"), the EP-01 rule in `.claude/CLAUDE.md`, and from 2026-12-03 the Session A charter (CONTEXT-publicdigit :31).
  - Classification: **Corroborating** for all five plans. **No Direct effect** was found.
- **No R3.** No path was R3, so the classifier added no Principal-approval requirement. The Principal approved every plan anyway (D-457, D-465, D-473, D-491, D-513).
- **Process did not vary with tier.** R0 slices 7.1 and 7.2 received the same GO and independent-review treatment as R2 slices.
- **Rationale.** Plan 1's stated reason for R2 is a business consequence: "first slice that writes into Membership on an organisation's behalf" (plan :16). The classifier's reason is the rule "domain or application layer of a bounded context". The recorded rationale is the author's, not the classifier's.
- **Reviewer challenges of a tier value: none recorded.** This is separate from review acceptance:
  - **Reviewed and accepted (state a):** plans 3, 4 and 5 only. This is review acceptance, not proof that the tiers are correct.
  - **Reviewed without discussing the tier (state b):** plan 1.
  - **Not established (state c):** plan 2, and the unsaved Step 4 Rev 2.1 and 2.2 reviews.

## Inconclusive evidence

- **Effects of the risk-tier section's path list.** Three findings came from reviewers checking the classified path list against the plans' own file lists, and each led to text corrections:
  - S4P-9 (the assessed path list completed);
  - S5R-9 (§H and the risk-tier list reconciled; Rev 1.1 reclassified);
  - P678-17 (§E corrected).

  Separately, S4P-11 (`…step4-plan-independent-review.md:94`) used the risk-tier list's `Domain/Import/AttestedPart.php` to expose a placement ambiguity, resolved to Domain (plan :70, :145). This is the only design-level effect found.

  These are traceable effects of the *path enumeration* that the EKS-77 instruction requires before classifying. They are not effects of the classifier's *output*: no tier value differed or mattered. The plans also keep separate scope lists (§10, §H, §D) with their own stop conditions. Whether the classifier should get credit, rather than the plan's own listing practice, is not settled by the record.
- **Plan 1's inputs** are unverified (see S1).
- **Appropriateness of the `Mig` R1 tiers.** Three S-5 migrations are R1 because the R2 migration pattern does not match the directory name `OrganisationMigrations`. No reviewer commented, and no calibration case covers that directory. Under the yardstick I make no judgement. I record it only as an unexamined rule-coverage fact.

## Facts as inputs to D1 and D20 (no recommendation)

**The rules file:**
- Its header calls it "PKS-owned product knowledge" read by a "generic EKS engine" passed with `--rules`. A change to it is R3 by its own rule.
- It has been unchanged since 2026-11-27 (`322ba6780`): 17 rules, default R1, 74 calibration cases.
- No calibration case lies in the Organisation context.

**The engine** is `scripts/knowledgeos/governance/engineering_path/`, called through npm scripts in `package.json` (lines 28–29). Across S-5 its classify path changed once: EKS-113 (directory refusal), committed under EKS ids.

**Rule semantics:**
- Highest matching tier wins.
- The output names one pattern even when several rules of equal tier match, for example `Ports/`.
- Paths that do not exist are classified, and directories are refused.

**The obligation:** the duty to classify comes from `.claude/CLAUDE.md` ("EKS-77; Principal exception to the methodology freeze"). Session A's charter puts "KnowledgeOS, EKS or methodology work" out of its scope, and Session A uses the classifier under the project instruction.

**Current usage on S-5:**
- 5 plans, 6 slice evidence files;
- reviewers re-ran it in 4 reviews (Step 4 Rev 1, Step 5 Rev 1, Steps 6–8 Rev 1, Steps 6–8 Rev 2 check);
- the remaining plan reviews and checks either did not run it or said they did not reproduce it.

## Limitations

- I did not read every S-5 review in full. Tier coverage comes from keyword searches ("tier", "R2", "R3", "classif", "engineering-path", "§10", "risk") plus targeted reads, so a tier discussion in other words could have been missed.
- Plan 2's review by the Principal and the Step 4 Rev 2.1 and 2.2 reviews are not in the repository.
- I did not re-run the classifier on historical engine versions, which would need a checkout. Equivalence rests on identical blobs for the rules and matching code and on reading the EKS-113 diff.
- For plans 1 and 4 I reconstructed the exact path arguments from the plans' prose lists. "Value objects", "Jcs node classes" and "unit and feature tests" were sampled, not listed in full.
- I did not inspect the S-5 worktree (`../nrna1-s5`) or other git worktrees.
- Same model family as the EKS session; I applied criteria written by the EKS session.
