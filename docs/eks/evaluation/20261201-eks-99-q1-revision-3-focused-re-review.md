# EKS-99 Q1 decision document revision 3 (faf3486d1) — focused independent re-review (N-1, N-2)

- **Reviewer:** independent read-only agent (kos-theory-reviewer), fresh context, no file changes
- **Recorded:** verbatim; sha256 of the body below the rule: `fa2c656acccd19994d2aeaa40d45ac956b2bde5d7c772935f87679dd73a9fe58`
- **Verdict:** ACCEPT WITH CHANGES (N-1 FULLY RESOLVED; N-2 FULLY RESOLVED; B.2 CONFIRMED; 7 MINOR findings, text only; finding 1 affects decision readiness; no further review round needed)

---

**Verdict: ACCEPT WITH CHANGES.** N-1 and N-2 are resolved in substance. The remaining findings need text changes only, and none needs another review round. The document is ready for a Principal decision once finding 1 is fixed. Findings 2 to 7 can be fixed in the same edit.

## N-1: FULLY RESOLVED (one terminology issue left, finding 1)
- **(a) Designation.** The document no longer presents any record as designated. The designation is left to the Principal inside D-Q1-6 Path A: rev-3 doc l.46, l.159, l.301, l.347. This matches proposal l.237 ("The Principal designates the record(s)"). The review's draft designation (review l.195) is correctly described as enacting nothing.
- **(b) No software needed: verified.**
  - `_text` requires a non-empty string and checks no vocabulary (`domain/briefing.py` l.293–297, l.358).
  - The only places that read the package status are the two places that print it (`briefing_output.py` l.153, l.178). No code branches on it.
  - knowledge-lint checks the status vocabulary only in Markdown front matter (`knowledge-lint.php` l.406). For `portal/packages/*.yaml` it only registers the `knowledge_id` (l.368–378).
  - S2 has no package-level `status` element (S2 l.76–89). The field is an engine requirement (proposal l.267), and §12 l.153 says so correctly.
- **(c) Display boundary: honest.**
  - EKS prints what the package declares. There is no integrity check, and authenticity rests on human review (l.165–170).
  - The self-declared status is a named risk (l.277).
  - "Approved" is never claimed.
- **(d) Consistency.** §8.5, §12, §15.7, §17, §18, §19, D-Q1-6, AC-3 and E-8 (the PD-7 row is present, l.44) agree with each other, apart from finding 1.

## N-2: FULLY RESOLVED (minor gaps in the stated reasons, findings 3 and 4)
- **(a) Scope of D-Q1-1.** It is limited to P-A … P-E (l.342).
- **(b) Deferral reasons.**
  - Correct against the proposal:
    - PD-5, PD-7, PD-10, PD-11 and PD-12 as one group (l.429);
    - PD-8 interlocked with PD-10 (l.431);
    - PD-1 and PD-6 tied to the §6 amendments (l.433);
    - PD-3 as a pull-forward (l.274);
    - PD-9's prerequisites (l.368).
  - PD-2 is the exception (finding 4).
- **(c) Decision rows.** Every row states what it establishes and what it does not authorise. "As direction" appears only in Annex B (l.380, l.405), where it is recorded as removed.
- **(d) Separability.** The rows are separable, and none authorises implementation (l.338).
- **(e) Reliance on deferred PDs.** One instance remains, at §12 l.171 (finding 3).

## B.2: CONFIRMED
- The plan (l.7) and the observation (l.25) both record `UNRESOLVED_PATH`.
- `bounded-contexts.yaml` now maps Organisation (l.89), via PBDIGIT-434's GREEN commit `563a79dd3`.
- Minor point: PBDIGIT-434 l.12 states the `MISSING_PACKAGE` outcome but does not record a run. `MISSING_PACKAGE` does exist in the code (`RefusalReason`, `domain/briefing.py` l.69), but the [V] label at §3 l.23 is too strong. Label it [D], or cite a run.

## Findings
**1. (minor; affects readiness) The meaning of the act is undefined, and it is called an "acceptance act".**
- §7.6 (l.95) and §8.5 (l.103) call it an "Acceptance act" by the ARB / Chief Architect.
- Under the lifecycle, the reviewed→approved transition is exactly that role's act (E-5). The OWNERS rule for "approved" is peer reviewer + ARB (E-6), and Path A meets both.
- The document never says what the ARB act records, or why it is not that transition. The Principal is asked to choose Path A without knowing what the act says.
- **Change:** define the content of the act, for example "the package passed the selection review and may be supplied as a reviewed, non-approved index". Explain why it is not the reviewed→approved transition. Use the term "display-only act" everywhere instead of "acceptance act".

**2. (minor) Path A's origin is not disclosed.**
- Path A is revision 3's option V-2, "Display only … low: self-declared status … **rejected as primary**; the fallback if PD-10 is not ratified" (proposal l.204; also l.417).
- **Change:** cite V-2. State that Path A adopts revision 3's fallback as the pilot end state, and why.

**3. (minor) A rule is grounded on non-ratified sources.**
- §12 l.171 bases "never `approved`" on the review's draft decision, which enacts nothing, and on PD-7, which this document defers.
- **Change:** present it as this document's own restriction under Path A, established by D-Q1-6. Mention the draft and PD-7 only as consistent with it.

**4. (minor) PD-2's deferral reason is not from the interlocks, and Path A uses most of what PD-2 covers.**
- The proposal lists PD-1 … PD-3 as individually ratifiable (l.426). "Not needed under Path A" (l.342) is the author's own reason.
- Path A does apply to a YAML package the lifecycle statuses, the §2 roles and the §3 guards (§8.2–8.4; §12 l.153), which PD-2 maps out. What Path A leaves out is PD-2's §4 gate mapping and its named deviations.
- **Change:** say that the pilot plan applies the §2 roles and §3 guards informally, without the §4 mapping, and that this is the reason PD-2 is deferred.

**5. (minor) The P-B principle and the pilot are in tension.**
- D-Q1-1 makes P-B ("reuse the EKP lifecycle and OWNERS"; made concrete by PD-2, PD-3 and PD-11, proposal l.59) binding "on the pilot plan".
- But the pilot's responsible person sits outside OWNERS (l.114), and the package status is not a vocabulary value.
- **Change:** add one sentence on how the pilot satisfies P-B while its concretions are deferred.

**6. (minor) The convention conflicts with a Constitution line under L-PORTAL.**
- Constitution l.43: "Every doc has a `status` and moves through a governed state machine."
- Under L-PORTAL, the convention puts a status that is not a `statuses.yaml` value into the governed tree. Lint cannot detect this (l.406 checks front matter only).
- **Change:** add this to the L-PORTAL consequences (§16) and to the scope of the README amendment.

**7. (minor) Wording of the convention string (l.162).**
- "not verified by EKS" can be read as covering the whole package, but EKS does verify the extracts (EKS-110). **Change:** write "act not verified by EKS".
- **Change:** require the value to be quoted in YAML, because a record path or id containing `": "` or `" #"` would break a plain scalar.
- **Optional:** the Membership pilot's status says "NOT authoritative", and a test asserts that (`tests/test_briefing.py` l.390). The new convention drops it. Consider keeping "index, not authority".

## Residual issues
- Finding 1 is the only one that affects the substance of the Principal's choice between Path A and Path B. Fix it before the decision.
- No new contradiction was found between E-12 and the code. E-13 matches knowledge-lint; I did not open knowledge-graph.
- The status convention has never been exercised (Evidence limits, l.370). It has been verified by reading the code only, which applies to my checks as well.
