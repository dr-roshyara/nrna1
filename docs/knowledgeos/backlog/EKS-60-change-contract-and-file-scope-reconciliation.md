# EKS-60 — Change contract validation and file-scope reconciliation

**Raised:** 2026-11-27 · **Source:** plan rev 2 REQ-04…07 · DD-3…DD-6 · Principal review §4
**Status:** BACKLOG · **Class:** engineering capability (advisory, Problem B)
**Authorised by:** the Principal, 2026-11-27 (advisory increments, strict TDD)

## The problem, in business terms

Lesson #35 (*scope is the enemy of success*) and lesson #52 (*record your rationale*) have no enforcement today. An approved plan and the code that was actually changed are not linked, so nobody can see automatically that a change went beyond what was agreed.

## What is asked

- **Change contract** = YAML front-matter (`change_contract:`) on the EP-01 plan. It records: id, task class, declared tier (+ `downgrade_reason`), business purpose, **four scope dimensions** (`files.allowed`/`files.prohibited`, `functional`, `domain`, `operational`), rationale (`drivers`, `decision_refs`, `alternatives` ≥ 2 or `constrained_by`), assumptions typed FACT…UNKNOWN, declared `status`, and declared `approval`/`authorisation`.
- **Validator:** required fields per tier and declared status; declared tier ≥ derived tier unless `downgrade_reason`.
- **File-scope reconciliation:** changed paths ⊆ `files.allowed` and ∩ `files.prohibited` = ∅. Out-of-scope paths are listed.

## Acceptance criteria

- [ ] RED tests first, for every validation rule and every reconciliation case (in scope, out of scope, prohibited hit, empty diff).
- [ ] Approval and authorisation are always reported as **"declared, unverified"**. A test asserts that the output never contains the bare word "authorised" as a verdict.
- [ ] Front-matter adapter extracts the contract from a Markdown plan.
- [ ] CLI `contract validate <plan.md>`.
- [ ] Developer guide step written.

## Claim boundary

Proves **record format** and **file scope** only. It never proves functional, domain or operational scope, rationale quality, honest authorship, or genuine approval (EKS-62).
