# EKS-94 — EKS-93 review follow-up: display-view spoofing (LF-1)

- **Raised:** 2026-11-28.
- **Source:** `docs/eks/architecture/brainstorming/20261128-0600-eks-93-independent-review.md` (ACCEPT WITH CHANGES; LF-1 MAJOR).
- **Class:** S3 slice follow-up.
- **Status:** **PLANNED · NOT AUTHORISED.** The Principal's stop rule applies: a new MAJOR on this boundary stops the line. The Principal decides whether to authorise this story, accept LF-1 as a risk, or fold it into another slice. EKS-84 … EKS-87 remain NOT authorised.

## Purpose
The Markdown view must never show a critical item under an identity or content that the JSON does not carry.

## Scope (only if authorised; test-first)
- **LF-1:** `_view` and `_non_text_keys` accept only a well-formed described mapping: keys exactly `{type, entries}`, with every entry a mapping that has `key`, `key_type` and `value`. Regression tests with a spoofing decision item and a spoofing gap.
- **Optional, the Principal's choice:**
  - LF-2: accept only the `strict` error mode, or document that a non-strict mode can alter the delivered text and the JSON.
  - LF-3: guard stderr on the failure path.
  - LF-4: tests for provenance, gap and by-reference items with non-string keys.
  - LF-5: guide wording.

## Non-goals
No EKS-84 … EKS-87. No domain or application change. No new dependency.

## Acceptance criteria
- The spoof cases render the true id and clause.
- RED, then GREEN.
- A recorded mutation run.
- An independent review.
