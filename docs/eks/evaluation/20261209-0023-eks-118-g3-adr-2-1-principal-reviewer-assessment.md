# EKS-118 G-3 ADR 2.1 — Principal Reviewer assessment (verbatim)

Relayed by the Principal on 2026-12-09 with the instruction to follow it where the curator agrees, and to record the ADR. Recorded verbatim below (sha256 `4f95f598b7efe0415101556685c82f5eca77af227605bc66040d123b87f5e44b`). The Principal's acceptance and GO are in the G-3 decision record §10.

---


Principal Reviewer assessment — ADR 2.1
Acceptable with conditions
GO must be bounded

My recommendation: Yes, ADR 2.1 is sufficiently mature to accept as the G-3 architectural direction and proceed with implementation slices 1–3, provided the conditions below are made explicit.

I would not send it back for another full architectural drafting cycle. The original review findings have largely been addressed, and the Principal's decisions in §§8–9 have been incorporated.
1. What has been corrected successfully
Review area    My assessment
B-1: Approved-plan provenance    Addressed
B-2: Identifier matching    Addressed
B-3: Restricted-record information leakage    Addressed in the proposed contract
B-4: Source and execution identity    Substantially addressed
B-5: Shared-file locator restrictions    Addressed
B-6: Package-level fields    Principal's RP-5 decision applied
B-7: Authority reporting    Principal's RP-4/RP-6 decisions applied
B-8: Current-contract transition    Addressed
B-9: Package population    Scope corrected and disclosed
B-10: R3 ranking hypothesis    No unsupported improvement claim

The ADR also preserves the important architectural boundaries:
- PKS owns product knowledge and its classification.
- EKS does not issue PKS attestations.
- Task authority is separate from package knowledge.
- No implementation permission is inferred from a briefing.
- Restricted records cannot be silently discarded.
- Ambiguous or unavailable information is not silently resolved.
These are sound architectural decisions. 
Eingefügter Text (2)(20261208-231921).txt

2. Important limitations before issuing GO
I see four points that should be recorded as implementation conditions or follow-up work.

A. The ADR does not yet make EKS task-ranked in practice.

This is particularly important.

The ADR explicitly makes R1 and R3 inactive because no structured approved-plan section currently exists. R2 has no sourced target paths. Consequently, the current result is:
- Relevance mode: UNCONDITIONED.
- Attested package: whole-package content under the proposed dispositions.
- Unattested package: identifiers and classification flags only.
Therefore, the main G-3 objective — task-ranked knowledge delivery — is architecturally specified but not operationally available yet. 
Eingefügter Text (2)(20261208-231921).txt

B. PKS attestation remains a major dependency.

The proposed attestation contains two assertions and a reference to an act. EKS checks the field's shape, the assertions and whether the referenced path exists. It does not verify the act's governance or independently establish that the attestation is authorised.

That is consistent with EKS not taking over PKS authority, but it leaves an important trust assumption: PKS must ensure that only an authorised PKS process can issue or update the attestation.

My condition: do not issue or rely on a PKS attestation until the separate PKS governance mechanism is established. Until then, packages remain unattested and restricted.

C. The implementation and test inventory needs a small consistency check.

Section 8 lists AC-01–AC-23 and FC-01–FC-19, while §7 has subsequently added AC-24, AC-25, FC-20 and FC-21.

The implementation plan must include all 25 acceptance criteria and all 21 failure cases. The stale range in §8 should also be corrected in the recording or acceptance note.

D. Execution identity must include the actual entry point.

The ADR correctly identifies eks_path.py as the tool entry point, but its execution identity description focuses on imported repository modules. The executed entry-point file must also be captured explicitly.

Also, the ADR openly states that execution will remain NOT_REPRODUCIBLE while the dependency identity and PKS contract/scope-rule identities are missing. That is acceptable provided nobody presents the first implementation as reproducible validation.

These points do not require reopening the settled G-3 architecture. They must, however, be respected in implementation. 
Eingefügter Text (2)(20261208-231921).txt

3. Should we authorise slices 1–3?
Yes, as a foundational engineering increment, not as completion of G-3.
Proposed implementation scope
1. Slice 1 — Pinned sources
   
   Read all relevant inputs from one resolution commit. No working-tree fallback. Verify the source snapshot and failure behaviour.
2. Slice 2 — Execution identity
   
   Record source, tool, dependency, runtime and configuration identity. Include the executed entry point. Report NOT_REPRODUCIBLE honestly while prerequisites are missing.
3. Slice 3 — N-3 disclosure
   
   Implement the exact restricted-record disclosure in the required briefing and refusal locations. Test the C-4 allowlist and ensure restricted paths and content are not exposed in briefing outputs.

My recommended GO conditions:
1. Each slice starts with failing tests (RED), followed by the smallest implementation and passing tests (GREEN).
2. Slices execute sequentially, not as one large implementation.
3. Each slice gets its own commit and evidence report.
4. No package attestation, package curation, plan-format change or PKS modification is included.
5. No DEC-1, EKS-85 instruction or Session A changes.
6. No push, merge, deployment or production use.
7. Stop and report if implementation requires changing a Principal decision or expanding the agreed slice.
4. The business consequence — important
I want to emphasise this because of your earlier concern that PKS, EKS and harness engineering are not yet helping PublicDigit development.

Completing slices 1–3 will improve the reliability and safety of the briefing infrastructure. It will not yet make PublicDigit development noticeably faster.

The next major dependencies are:
- PKS attestation and safe package release.
- A governed, machine-readable plan structure.
- Usable package scope and criticality information.
- Authority-record resolution.
- A real task-ranking validation on an authorised engineering task.
We should not declare EKS successful merely because these three slices pass their tests.

5. Copy-ready instructions for the EKS curator / implementation agent
The following is the instruction I recommend sending. It records the bounded acceptance and GO conditions without giving the agent permission to expand scope.
Principal decision and implementation commission — EKS-118 G-3 ADR 2.1
Role: Principal DDD Architect / Principal Reviewer
Authority: Principal Product Owner and Human ARB Chief
Scope: EKS-118, G-3
Governing document: ADR Draft 2.1, EKS-ADR-G3-01 (working identifier)
1. ADR acceptance
The Principal accepts ADR Draft 2.1 as the architectural direction for G-3, subject to the following recorded implementation conditions.

The ADR acceptance is an architectural decision. It does not authorise unrestricted implementation or any downstream PKS work.

Preserve all decisions in the G-3 Principal decision record, including §§1, 5, 6, 8 and 9. Do not reopen settled decisions or change the four dispositions, PKS ownership, C-4, N-3, authority separation or source-provenance principles.
2. Conditions to record
Before or alongside recording the ADR:
1. Correct the §8 test inventory so it includes AC-01–AC-25 and FC-01–FC-21.
2. Explicitly include the executed entry-point file in tool implementation identity.
3. Preserve the trust boundary for PKS attestation: EKS reads but never issues it. No package may be treated as attested unless the separate PKS governance process has authorised the attestation. Do not implement or issue attestations in these slices.
4. Preserve NOT_REPRODUCIBLE whenever the declared dependency identity or other required execution identity is incomplete.
5. Keep UQ-1 to UQ-6 visible as unresolved or deferred matters. Do not silently decide them.
These clarifications must not be used to expand the implementation scope.
3. Implementation GO — slices 1–3
The Principal authorises development and test implementation of the following three slices, sequentially:
- Slice 1: pinned source snapshot and source resolution.
- Slice 2: execution identity and reproducibility reporting.
- Slice 3: N-3 restricted-record disclosure.
Each slice must follow test-first implementation:
1. Confirm the exact slice boundary and affected files.
2. Write the failing tests first.
3. Implement the smallest required change.
4. Run relevant focused tests and regression tests.
5. Report results, changed files, limitations and evidence.
6. Commit that slice separately.
7. Stop for review before proceeding to the next slice.
The implementation agent must not combine the three slices into one large change.
4. Strict exclusions
This GO does NOT authorise:
- PKS package attestation or issuance of an attestation.
- PKS package curation, promotion or modification.
- A new machine-readable plan format.
- Activation of R1 or R3.
- Changes to DEC-1 or EKS-85 instructions.
- Membership package validation or retrospective replay.
- Changes to PublicDigit application functionality.
- Changes to Session A or its charter.
- Production use, deployment, merge or push.
The existing authority acts retain their original scope.
5. Mandatory implementation safeguards
- No working-tree substitution for pinned sources.
- No restricted-record content, locator or prohibited metadata in briefing outputs.
- No inference of authority or permission.
- No silent resolution of missing, ambiguous or conflicting inputs.
- No claims of reproducibility where the ADR's identity requirements are unmet.
- No claim that task-ranked selection is operational while relevance mode remains UNCONDITIONED.
- No claim that EKS has improved PublicDigit development productivity without evidence from actual engineering tasks.
If a change requires altering a Principal decision, stop and return the issue with evidence. Do not make the decision on the Principal's behalf.
6. Required completion report
After each slice, report:
- Slice identifier and commit.
- Tests added before implementation.
- Tests passed and failed.
- Files changed.
- Acceptance criteria covered.
- Any deviations from ADR 2.1.
- Remaining risks and dependencies.
- Whether the next slice can safely begin.
After slice 3, provide one consolidated G-3 implementation status report. Do not claim G-3 complete.

The purpose of this authorisation is to establish a safe, testable foundation for G-3, not to claim that the complete task-ranked engineering knowledge service is already operational.




Final recommendation
I would proceed with ADR 2.1 and the three foundational slices under the conditions above.

But I would establish a separate success criterion for the next milestone: an actual PublicDigit development task must receive the correct approved product and engineering knowledge through PKS and EKS, and the harness must use that knowledge during controlled implementation.

That is when we will begin to demonstrate that these systems are helping build PublicDigit rather than merely developing themselves.
