# EKS improvement B (context map): readiness note, read-only

| | |
|---|---|
| **Status** | **DISCOVERY NOTE. Read-only. Nothing applied. Awaiting Principal decisions.** |
| **Commission** | Principal, 2026-11-30: "EKS improvement B — Context Map discovery, read-only, evidence-driven, no implementation yet" |
| **Builds on (not repeated)** | EKS-102 (CLOSED 2026-11-28) and its proposal `20261128-1500-pks-context-map-correction-proposal.md`, rev 3.1 (three closure reviews; §2 ACCEPTED as a decision basis; NOT APPLIED) · EKS-109 system anatomy (accepted) |

## 1. Which context map: a scope correction
- **B means the product context map that EKS consumes:** `docs/knowledge/schema/bounded-contexts.yaml`.
  - The briefing resolves every path through it (`domain/briefing.py` `parse_context_map`, `_context_of`).
  - A stale map makes the briefing refuse or mis-scope (EKS-102 primary evidence S-3: `UNRESOLVED_PATH` for Organisation).
- **It does not mean a map of EKS's own subsystems.** That is EKS-109's system anatomy: round 1 is accepted, and round 2 is not authorised. A second EKS self-map would duplicate it.
- **The commission's ten questions and options A–D are already answered for this map** by EKS-102:
  - the map exists, the briefing depends on it, and it is incomplete;
  - the question is not "whether to have a context map", but **correcting the existing one (option C: extend the existing registry)**.
  - Options B (a separate static map) and D (automation) would create a second registry. Not recommended.

## 2. Re-verification of the proposal at HEAD (2026-11-30)
| Claim (proposal §1) | At HEAD | Label |
|---|---|---|
| Schema unchanged since `faa8d61e2` (2026-06-27), 12 keys, one `code_path` each | unchanged | [V] |
| Unmapped: Identity 70, Organisation 41, Platform 133, ReferenceGeography 161, Election 100 files | Identity 70, **Organisation 83**, Platform 133, ReferenceGeography 161, Election 100 | [V] (Organisation grew, e.g. B0/PBDIGIT-429) |
| `app/Domain/Voting` 19 and `app/Application/Election` 70 outside the schema | 19, 70 | [V] |
| `app/Contexts/Geography` 71 files; no row in the ratified baseline (Q-3) | 71 | [V] count; the baseline claim is not re-checked [DOCUMENTED] |
| The ARB question §3.7 is not routed | no routing record found (grep over the EKS backlog and the proposal) | [V] absence by search; not proof that none exists |

## 3. What blocks B (the real findings)
1. **The timing gate is effectively open-ended.** The proposal applies §2 only "after EKS-100" (Q-1), so that EKS-100's E-4 values do not flip from `UNRESOLVED_PATH` to `MISSING_PACKAGE` mid-observation. But EKS-100 has observed **0 of 10** tasks (plan `20261128-1102-…` T-4 … T-13 unchecked) [V].
2. **Election and Voting cannot be mapped** until the ARB answers §3.7 (Q-4, not routed) [V].
3. **Q-2, Q-3, Q-5, Q-6 are undecided** (key name, Geography, location of the validation check, owners) [V].

## 4. What B would and would not deliver: an honest value statement
- **Would [I]:**
  - the four contexts route correctly;
  - refusals name the real cause: "no package for `organisation`" instead of "path under no context";
  - a later Organisation package becomes usable;
  - a validation check stops the map going stale again.
- **Would not [V]:** deliver any knowledge for those contexts. The only package is the non-authoritative Membership pilot, so a mapped Organisation path still ends `MISSING_PACKAGE`.
- **Consequence:** B is **necessary but not sufficient** for EKS to help on non-Membership work. The larger lever is a package for the most-worked context (Organisation, per recent PublicDigit work). That is a separate decision, not part of B.

## 5. Options for the Principal
| Option | What | Cost / risk |
|---|---|---|
| **B-1 (recommended)** | Lift the EKS-100 timing gate **with a recorded change point**: apply §2 (four contexts) now, and record the schema commit in EKS-100 as a method change. EKS-100 is descriptive with no causal claim, so a dated change point keeps its rows interpretable. | one story (schema + header, validation check RED first, guide 04 update, EKS test run); needs Q-2, Q-5, Q-6 |
| B-2 | Keep the gate; wait for EKS-100's ten tasks | B is blocked for an unknown time; the briefing keeps mis-scoping Organisation work |
| B-3 | Route §3.7 to the ARB now, in parallel (independent of B-1/B-2) | an ARB decision; no engineering cost |
| B-4 | Do nothing | the map stays stale; contrary to the user's aim ("make EKS functionable") |

## 6. Proposed story (only if B-1 is chosen; not written yet)
- **Title (draft):** EKS-112, *apply the four unambiguous contexts to the product context map, with a mapping check*.
- **Scope:**
  - proposal §2.3 rows: schema, header, OWNERS, validation check (RED first), guide 04;
  - the EKS-100 change-point record.
- **Excludes:** Election/Voting (ARB), Geography (Q-3), packages, briefing code changes (none needed: `parse_context_map` is unchanged).
- **Acceptance:**
  - the four paths resolve to their keys;
  - every `app/Contexts/*` folder is mapped or a recorded exception;
  - the EKS suite stays green;
  - an independent review.
- **Risk tier:** to be classified. The schema lives under `docs/`; the validation check's location (Q-5) decides the rest.
- **Complexity:** small (one schema file plus one check plus records).

## 7. Principal decisions needed
- **D-B1:** B-1 (lift the gate with a change point) or B-2 (keep waiting)?
- **D-B2:** route the §3.7 ARB question now (B-3)?
- **D-B3** (only with B-1): Q-2 key `reference-geography` (proposal's recommendation)? Q-5 where the mapping check lives? Q-6 owners for the four OWNERS rows?
- **Q-3 (Geography)** stays open unless the Principal wants it in the same story.

## Evidence limitations
- File counts are `git ls-files`.
- "Not routed" rests on a repository search.
- The value statement in §4 is inference from the briefing's resolution rules and the single-package fact, not a measurement.
