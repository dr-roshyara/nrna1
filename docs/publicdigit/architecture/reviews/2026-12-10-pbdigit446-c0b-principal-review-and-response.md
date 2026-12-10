# PBDIGIT-446 C-0b: the Principal's reviewer's assessment, and Session A's verified response

- **Object:** the Principal's reviewer's assessment of C-0 / C-0b and its instruction "Continue PBDIGIT-446 C-0b" (2026-12-10), pasted by the Principal with: *"Read, analyse and document. If you agree, follow the prompts … If you disagree, write your disagreement after verification."*
- **Placement:** this is a review of PublicDigit slice work, so it lives with the slice's reviews. The only "business strategy" document in the repository (`docs/eks/business_strategy/20261210-eks-business-strategy-and-product-model.md`) belongs to the EKS lane and is **not** the subject of this text; it is not changed.
- **Verified against:** branch `communication/pbdigit446-c0` (`0d0cf39f6` → `626f64b77` → `21876577d`), the evidence `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0{,b}/`, the reviews `2026-12-10-pbdigit446-c0-independent-review.md` and `2026-12-10-pbdigit446-c0b-rechecks.md`, and the register (D-548, D-549).

## 1. The assessment was written against an earlier state
The reviewer read a log that "stops during the RED phase". The recorded state is later:

| The reviewer says "not established" | Recorded evidence |
|---|---|
| that the new planted tests fail for the intended reasons | RED 1: 33 failures against the C-0 patterns (`…-c0b/red/guard.txt`); RED 2: 15 failures (`…-c0b/recheck/red/guard.txt`); each planted case names its finding |
| that all nine findings are covered | re-check 1: C0R-2 … 5, 7 … 9 answered, C0R-1 / C0R-6 partly → completed in `21876577d`; re-check 2: C0bR-1 … 5 answered, **nothing blocks closing** |
| that positive controls pass | allowed-source tests (published imports, Shared, own tables and columns, K-5's `sendNewsletter`); controls C1, C2, C3 against the real tree |
| that no unrelated files changed | each commit names its files; `git status` clean after every run; `services.php` restored |
| that architecture and knowledge checks pass | Architecture 631 tests, 72 errors = the 08006 baseline; context map OK; knowledge-lint OK (output kept) |
| that an independent reviewer verified C-0b | two read-only re-checks (summary record above) |

**C-0 is CLOSED by the Principal's decision D-549** ("Close C-0; token-based guard first in C-1"), with the re-check's open findings carried into C-1's first RED.

## 2. Where I agree (and it is already done or carried)
- **§1A, the baseline decisions** (O-1 time, G-1 designation and authority, Communication's operational records, `sendNewsletter` for sending only, `outcome-unknown`, the claim/opt-out boundary): agree; they are D-548 and the ADR. **C-0 implements none of them** — only the guard, a README and a context-map entry.
- **C0R-1 … C0R-5, C0R-7 … C0R-9:** agree; done, with RED, GREEN, planted faults and re-checks.
- **"Prefer a source-aware approach where regex cannot distinguish PHP syntax" (C0R-1):** agree strongly. Three review rounds each found one more textual form of the same import (groups, aliases, whitespace). D-549 already makes **name resolution through PHP's tokenizer** C-1's first RED.
- **"Do not turn the guard into a generic architecture framework; every rule traceable to a decision":** agree; every rule cites its finding and decision.
- **No merge, push, worktree cleanup or C-1 inferred:** agree; none was done.

## 3. Where I agree and C-0 is NOT yet compliant (two gaps; carried into C-1)
1. **C0R-6, an explicit allowlist of published contracts.** Verified: the guard bans another context's `Domain` and `Infrastructure` in every Communication file, but an adapter may still import **any** `Application` namespace of another context (e.g. Governance `Application\Organisational\…`, which is not a published namespace). The reviewer requires *"an explicit, repository-grounded allowlist … no broad exception for Infrastructure"*. **I agree.** Today the allowlist would be Organisation's `Application\Published\{MembersOfScopeAsAt, MembersOfScopeAnswer, MembersOfScopeRefusal, MemberOfScope, ScopeInterval, OrganisationCalendarQuery, LocalDateAnswer, CalendarRefusal, PersonContactQuery, ContactAnswer, ContactStatus}` (verified in the tree); Governance's entries arrive with G-1 (D-408: never a Domain type). Re-check 1 and the C-0 guide had left this to the per-slice A-3 listing — that was weaker than the reviewer's requirement.
2. **C0R-2 / C0R-4, "an explicit inventory, not an indiscriminate substring ban".** Verified: the tables are an exact list (after C0bR-4), but the models use the families `Member\w*` and `…Newsletter…` under the legacy roots. Today they match exactly the repository's classes (`Member`, `MemberImportJob`, `Membership{Application,Fee,Payment,Renewal,Type}`; the 13 legacy newsletter classes) and fail closed on future look-alikes. **I agree with the reviewer's principle**: with resolved names (C-1), an exact class list is simple and should replace the families.

Both go into **C-1's first RED** with the tokenizer-based guard (an addendum to D-549's carried list, recorded under D-549). They are not exploitable today: the context holds only a README.

## 4. Where I disagree (after verification)
1. **"C-0 remains under conditional review; do not close until all nine are addressed."** I disagree that C-0 should be reopened. All nine findings were addressed with evidence, verified by two independent re-checks; the Principal then decided D-549. Reopening would reverse a recorded Principal decision on the strength of an assessment of an earlier state. The two remaining gaps (§3) are carried, not dropped.
2. **"Continue C-0b: complete RED first."** Not applicable: RED, GREEN, the planted faults and both re-checks are done (§1). Executing the instruction again would duplicate work and records.
3. **"Do not begin C-1."** Agree for now — but the remaining guard work belongs to C-1's first RED by D-549, so it needs **C-1's GO**, not a reopened C-0b. If the Principal prefers the gaps closed before any merge, the alternative is a separate fix-up **C-0c** with its own GO.

## 5. What changes now
- This record.
- D-549: an addendum note (C0R-6 allowlist; explicit class inventory) — the decision text itself is unchanged.
- PBDIGIT-446: C-1's first RED lists both.
- No code, no merge, no change to the EKS strategy.

## 6. Who acts next
**The Principal:**
1. Confirm D-549 stands (recommended), or reopen as C-0c.
2. The merge of `communication/pbdigit446-c0`.
3. The GO for C-1 (first RED: the tokenizer-based guard with the published allowlist and the explicit inventory).
4. G-1 and O-1 as their own stories.
