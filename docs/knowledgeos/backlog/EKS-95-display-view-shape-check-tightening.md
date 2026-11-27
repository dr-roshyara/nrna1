# EKS-95 — Display view: accept only shapes the JSON encoder can produce (MF-1, MF-2)

- **Raised:** 2026-11-28.
- **Source:** `docs/eks/architecture/brainstorming/20261128-0700-eks-94-independent-review.md` (verdict ACCEPT; MF-1 and MF-2 MINOR).
- **Class:** S3 hardening.
- **Status:** **PLANNED · NOT AUTHORISED.** The Principal's stop rule applies: minor findings are recorded risks (R-94c, R-94d) and do not start a slice automatically. The Principal decides.

## Purpose
The Markdown view never crashes on package data, and it never shows a gap, conflict or by-reference item under an id that the JSON does not uniquely carry.

## Scope (only if authorised; test-first)
`_is_described_mapping` accepts only forms that `to_strict_json_value` can emit:
- every `key_type` is a str;
- `key_type == "str"` implies that the key is a str;
- str keys are not duplicated.

Regression tests for:
- a list key and a mapping key (exit 3 today: MF-1);
- duplicate `id` entries (MF-2);
- a non-str `key_type`.

Narrow the wording of R-94a in guide 02.

## Non-goals
No EKS-84 … EKS-87. No domain or application change.
