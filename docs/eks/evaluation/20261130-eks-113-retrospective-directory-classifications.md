# EKS-113 retrospective: risk tiers recorded from directory arguments (read-only findings note)

## Answer

**One recorded classification took its tier from directory arguments: EKS-108 Track B. No recorded tier was found to understate the files actually changed. No R2 plan or R3 Principal approval was found missing.**

| Category | Count |
|---|---|
| Possible under-tiering | 0 against the files actually changed. Track B is a separate case, described under F-1. |
| Confirmed under-tiering | 0 |
| Possible missing approval | 0 |
| Confirmed missing approval | 0 |

Nothing needs to be flagged to the Principal as a possible approval omission.

## 1. Scope and method

- **Period:** 2026-11-27 (the classifier was introduced in `b151b4c24`) to HEAD `c9dccf75f` on 2026-11-30. I worked read-only. The only files I wrote are under `/tmp/eks113-retro/`.
- **Records:** I gathered every recorded classifier input or output (method steps 1–2):
  - `git grep` for `engineering-path:classify`, `eks_path.py classify`, `Risk tier`, and classifier output lines (`^\s*R[0-3]\s+path`);
  - all of `docs/plans/2026112[7-9]*`, `docs/plans/20261130*` and `.claude/plans/`;
  - `docs/eks/evaluation/`, the backlog stories, and the slice evidence folders under `docs/publicdigit/*/evidence/`.
- **Directory test:** for every printed classifier line, I checked whether the assessed path has no file extension or ends with `/`. For the plan path lists, I extracted every backticked repository path and applied the same test.
- **Changed files** (step 3): I took the non-merge commits that carry the story id, using both a subject-only filter and a whole-message filter. Two commits were excluded:
  - EKS-72 commit `322ba6780` mentions PBDIGIT-396 and PBDIGIT-384 only as pilots. It changed `risk_rules.yaml`, which would otherwise count falsely as R3 for those stories.
  - `4c1044dd7` is an EKS letter that mentions the same pilots.
- **Classification** (steps 4–5): I ran the working-tree classifier on file arguments only, with the historical rule files passed through `--rules`.
- **Historical engine:** I also extracted the engine as it stood at the Track B commit `040d5e14e` (to `/tmp/eks113-retro/eng-040d5e14e/`). It reproduced Track B's printed output exactly, and it prints R2 for real Membership Application and Domain files.

## 2. Rule versions reconstructed

| Commit | Time (2026-11-27) | Path | Notes |
|---|---|---|---|
| `b151b4c24` (EKS-59) | 09:45 | `scripts/.../data/risk_rules.yaml` | Saved as `/tmp/eks113-retro/rules-b151b4c24.yaml` |
| `9d284b213` (EKS-71) | 12:22 | `pks/engineering-path/risk_rules.yaml` | `/tmp/eks113-retro/rules-9d284b213.yaml`. **In force for PBDIGIT-396 (12:45) and PBDIGIT-384 (13:05).** |
| `322ba6780` (EKS-72) | 13:11 | same path | `/tmp/eks113-retro/rules-322ba6780.yaml`. **Identical to HEAD** (`git diff 322ba6780 HEAD` is empty) and in force for every later record. |

All three versions were recovered, so every comparison below uses the rules in force at the time, not today's rules.

## 3. Records examined

**Plans with a recorded tier (`docs/plans/`):**
- `20261127-1139` PL-13 P2/P3 (the follow-up is recorded as R1)
- `-1243` PBDIGIT-396
- `-1253` PBDIGIT-384
- `-1540` EKS-75
- `-1730` S-6 / PBDIGIT-419 (§4, §14.3, §15.6, §16.7)
- `-1900` GB-1 / PBDIGIT-420
- `-2247` minimum Membership gate
- `-2254` S-4 / PBDIGIT-401
- `20261128-0818` next-step gate
- `-0838` GB-4 / PBDIGIT-425
- `-1102` EKS impact observation
- `-1103` Forum gate (no tier recorded)
- `-1124` S3 / PBDIGIT-427
- `-1130` D-S3-4 / EKS-101
- `-1200` and `20261129-1100` (read-only investigations, R0)
- `20261129-1516` S-6e
- `-1700` DB-safety hook / EKS-104
- `-1920` GB-5 / PBDIGIT-429
- `-2359` EKS-108
- `20261130-0200` system anatomy
- `-1000` EKS-110
- `-1430` S-5 / PBDIGIT-433
- `-1654` PBDIGIT-209
- `-2000` EKS-112 / PBDIGIT-434
- `-2100` EKS-113

**Plans in `.claude/plans/`:** none carries a classifier tier. All of them predate the classifier.

**Verbatim classifier outputs:**
- `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/12-risk-tier-classification.txt`
- `docs/publicdigit/governance/evidence/2026-11-28-pbdigit425-gb4/07-hash-and-tier.txt` and `.../12-review-fixes-hash-and-tier.txt`
- `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6a/08-risk-tier-classification.txt`
- `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/09-hash-tier-and-disclosures.txt`
- `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/22-risk-tier-classification.txt`
- `docs/publicdigit/organisation/evidence/2026-11-28-pbdigit427-s3/07-hash-and-tier.txt` and `.../12-review-fixes-hash-and-tier.txt`
- `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c1/22-risk-tier-classification.txt`
- `docs/eks/evaluation/20261129-eks-108-track-b-existing-mechanism-output.md`
- the printed block in the PBDIGIT-209 plan

**Other records:**
- `docs/eks/evaluation/20261129-eks-108-eac-gb5-mem12.md` (line 36: "Membership app paths come out **R1**")
- `docs/eks/evaluation/20261130-pbdigit209-pilot/{summary,knowledge-needs}.md`
- `docs/eks/evaluation/20261128-eks-impact-observation.md`
- `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-rev2-independent-validation.md`
- `.claude/sessions/2026-11-27.md:565` (EKS-82, R1)
- `developer_guide/election_engine/VOTING_PAGES_UPDATED.md:244`

## 4. Facts

**Directory arguments in printed classifier output.** Exactly one record has them: `docs/eks/evaluation/20261129-eks-108-track-b-existing-mechanism-output.md:11-21`. It ran `classify -- app/Contexts/Membership/{Application,Infrastructure,Domain} tests/Unit/Membership` and printed **R1**. All other printed outputs list files only.

**Directory-like text in plan tier sections.** None was demonstrably passed to the classifier:
- S-6 plan §4 uses shorthand: `app/Contexts/Identity/{Domain,Application}/…` and `database/seeders/…`.
- EKS-113 plan line 7 lists `developer_guide/engineering_path/`, which is R0 either way.
- The other directory mentions in plans are design or measurement prose, not classifier inputs.

**Findings table.** Every record classified R2 or higher, or matched its files exactly.

| Record | Recorded tier | Directory argument(s) | Files changed (story commits) | Reconstructed file tier (rules) | Approval the higher tier would need | Approval evidence | Category |
|---|---|---|---|---|---|---|---|
| **F-1** EKS-108 Track B (`040d5e14e`) and the EAC (`20261129-eks-108-eac-gb5-mem12.md:36`) | R1 (printed) | `app/Contexts/Membership/Application`, `/Infrastructure`, `/Domain`, `tests/Unit/Membership` | The resulting work was PBDIGIT-429 (B0). It changed only `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php`, `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php`, guides and docs | **R0** (322ba6780). The historical engine at `040d5e14e` gives R2 for real Application and Domain files under those folders | None from the tier. EP-01 applied anyway because the Principal commissioned the work | GB-5 plan reclassified on real files: Rev 1 R2, Rev 2/3 R0 (§4). Plan Rev 3 approved by the Principal (`2a538ea57`, recorded as D-450). Sequencing D-451. Acceptance D-456 | **Defective directory classification, not governing.** The printed R1 understates the directories' contents (R2), but no work used it as its tier. The work actually done was R0, below the printed R1 |
| PBDIGIT-396 | R2 | none shown | `CreateVotingPage.vue`, locale JSON, `tests/Frontend/CreateVotingPage.spec.js`, docs | R2 (9d284b213, driven by the spec). R2 under 322ba6780 too | R2 → EP-01 plan | Plan exists | none |
| PBDIGIT-384 | R2 | none | `MemberGeographyController.php`, `tests/Feature/Security/LegacyCommitteeManagementHardenedTest.php` | R2 (9d284b213) | R2 → EP-01 plan | Plan exists | none |
| EKS-75 | R2 (Principal's ruling) | none | engine, tests, guide | R1 | — | Recorded R2 is higher than the file tier | none |
| PL-13 P2 / PBDIGIT-416 | follow-up recorded R1; evidence 22 | none | 102 files; follow-up `f9fbe620f` | slice R2; follow-up R1 | R2 → plan | Plan `20261127-1139`; Principal "GO" cited in D-424 (impact observation row 7) | none (follow-up R1 = R1) |
| S-6 / PBDIGIT-419 (S-6a, S-6c-1, S-6c-2, S-6d, S-6e) | R2 | shorthand in §4 only | 286 files | **R2 maximum, no R3 file** (322ba6780) | R2 → plan | Plan sections §4/§14/§15/§16; S-6e plan; D-429, D-433 (impact observation) | none |
| GB-1 / PBDIGIT-420 | R2 | none | 63 files | R2 | R2 → plan | Plan; D-431 | none |
| S-4 / PBDIGIT-401 | R2 | none | 48 files | R2 | R2 → plan | Plan; D-439 (entry), D-441 (acceptance) | none |
| GB-4 / PBDIGIT-425 | R2 | none | 34 files | R2 | R2 → plan | Plan; D-443 | none |
| S3 / PBDIGIT-427 | R2 | none | 21–89 files, depending on the filter | R2 (whole-message set); R0 (subject-only set) | R2 → plan | Plan | none |
| GB-5 B0 / PBDIGIT-429 | R0 (Rev 2/3), EP-01 kept | none | 2 test files, docs | R0 | — | D-450, D-456 | none |
| EKS-104 DB-safety hook | R2 | none | 25 files incl. `.claude/settings.json` | R2 | R2 → plan | Plan status CLOSED, accepted by the Principal (PD-104-G2.0) | none |
| S-5 / PBDIGIT-433 (in progress) | R2 | none | 19 files so far | R1 so far | — | Recorded tier is higher | none |
| PBDIGIT-209 | R2 | none | 18 files incl. migration | R2 | R2 → plan | Plan | none |
| EKS-112 / PBDIGIT-434 | R2 | none | 17 files incl. `tests/Architecture/BoundedContextMapCompletenessTest.php` | R2 | R2 → plan | PBDIGIT-434 accepted by the Principal (`c61e831a3`) | none |
| EKS-82, EKS-94, EKS-97, EKS-110 | R1 | none | engine and tests under `scripts/` | R1 | — | — | none |
| EKS-113 (not yet implemented) | R1 | `developer_guide/engineering_path/` | 4 doc files so far | R1 | — | Awaiting approval | none (the directory is R0 under either reading) |
| R0 document-only plans (`-1102`, `-1130`, `-1200`, `-1100`, `-0200`, `-2359`) | R0 | prose only | docs; EKS-101 states no `scripts/` change, and no `scripts/observations` commit was found | R0 | — | — | none |

No changed file in any examined story matched an R3 rule under the rules in force at the time.

## 5. Interpretation

- **The only directory-based tier is Track B.** It was an EKS-108 experiment output and was passed on as advice ("Membership app paths come out R1"). It understated the tier that Membership **Application and Domain files** would get (R2). It was not used as the tier of any work:
  - the implementing session reclassified real files (GB-5 plan line 266 corrects it);
  - the work actually done (B0) changed only tests and docs, which are R0.
- **No R3 path was touched** by any examined story, so no Principal approval was required by the tier. Where R2 applied, an EP-01 plan existed, and in most cases a Principal decision row as well.
- **A tier difference is not treated as a bypass.** Where the recorded tier is higher than the file tier (EKS-75, S-5 so far, PL-13 slice vs. follow-up), I note it but do not treat it as an issue.

## 6. Uncertainties and limitations

- **No run log.** The classifier keeps no log (RC-I), so only recorded tiers could be checked. The operational effectiveness review cites 28 classifier activations and tiers in 14 of 20 plans (EKS-103 §20). Any directory run that was never recorded cannot be assessed.
- **Exact arguments are often unknown.** Most plan sections summarise paths, sometimes as brace or ellipsis shorthand (S-6 §4) instead of the printed output. Whether a directory was ever passed in those runs is unknown. This does not affect the conclusion, because in each case the recorded tier is at least the file-level tier of what changed.
- **Changed-file sets are approximate.** They come from commit-message attribution of story ids:
  - commits without the id, branch commits reached only through merges, and squash or merge commits (whose `--name-only` output is empty) may be missed;
  - the two filters gave different set sizes for PBDIGIT-427 and PBDIGIT-419, though the same maximum tier for PBDIGIT-419.
- **Approval evidence is incomplete.** For rows without a tier gap, it was spot-checked through the impact observation and plan status lines, not exhaustively verified.
- **PBDIGIT-433 (S-5) is still in progress.** Its later slices (for example migrations) were not assessable.
- **Rule application:** the working-tree classifier, which already refuses directories, was used with historical rule files. Glob semantics were confirmed equivalent for file arguments by reproducing Track B with the historical engine at `040d5e14e`.

## 7. Possible governance implications (for the Principal; observations, not recommendations to act)

- **The defect reached advice, but no recorded gate.** The Track B / EAC path shows that a directory-based R1 can be passed into an assignment context as authoritative-sounding guidance. This time the implementing session caught it.
- **Unrecorded exposure remains.** Classifier runs are not logged, and several plans record summarised rather than verbatim paths, so this assessment cannot exclude directory runs that left no record.
- **No possible approval omission was identified**, so nothing needs to be flagged to the Principal on that ground.

Scratch files are in `/tmp/eks113-retro/`: the rule versions, the historical engine at `eng-040d5e14e/`, and `files-<ID>.txt` per story. No repository file was changed.
