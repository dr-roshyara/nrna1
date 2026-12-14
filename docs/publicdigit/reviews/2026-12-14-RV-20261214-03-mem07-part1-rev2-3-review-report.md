**Addressed to:** the Principal
**Repository root:** /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1. All paths below are relative to this root unless written in full.

# PD-Reviewer report: RV-20261214-03 (MEM-07 part 1, Revision 2.3, re-review)

**Verdict: REVISE AND RESUBMIT.**

Revision 2.3 deals with almost all of the RV-20261214-01 findings, and it follows D-589 … D-593 well:
- The admission path is re-derived from D-1, D-2 and D-163, and I checked it against the code.
- S-4 is removed as the admission path.
- The effective date equals the decision date everywhere.
- INV-7 is withdrawn.
- The transition table is complete.
- B-3 now describes the code correctly.

Three things stop acceptance:
1. **The person-record prerequisite (the Principal's condition).** T0 assumes the applicant already holds an organisation reference R. DEP-J1 treats the person record as a gap that appears only after admission and is "not a part 1 question". The code shows that a newcomer has no R in the organisation at all, so T0 cannot happen for the people MEM-07 is meant for (finding N-01, MAJOR).
2. **Carried-over text contradicts the revision.** Two items Revision 2.3 declares "unchanged from Revision 2.2" now conflict with it:
   - AC-S-3 still says a `NamedUnit` "is an Organisation unit reference". That leans Q-R6 towards option B, while the design recommends option A, a free-text label.
   - Ex-5 still records an `office`, which F-05 removed.
3. **A gap in the D-591 proposal.** Under the proposal's recommended package, an application stuck in Complete or Recommended still blocks a new application from the same person. Point (4) of the proposal does not say so (N-03, MODERATE).

---

## Independence declaration (what I can and cannot establish)
- **How I run (commission §1, note on P-1).** I am a fresh pd-reviewer agent, started as a **subagent of the `/role-pd-reviewer` skill session**. The Principal started that skill session directly with this commission and asked for a fresh agent. Whether a subagent of its own skill session counts as PD-Reviewer under D-579 F-5 is **not yet ruled** (P-1 of RV-20261214-02). I state it; I do not resolve it.
- **Prior involvement of the invoking session, disclosed as commission §1 requires.** The invoking skill session is the same session that ran RV-20261214-01, through a **different** pd-reviewer agent whose context I do not hold. It also relayed that report to PDGE and to PD-Architect, and it checked the filed copy. **I am not the RV-20261214-01 reviewer.** I have not reviewed this work before. I read the RV-20261214-01 report only as an artefact.
- **I hold no author context.** I received only the task message: the commission path plus factual context. This is **self-reported**. I cannot verify it, and the freshness of the session is also self-reported.
- **I am read-only by tool restriction.** I have only Read, Grep and Glob. This is a fact about my tools.
- **I cannot verify hashes.** I have no shell, so every hash in this report is `source-declared`.
- **This report does not prove independence.** A review run inside the author's session would look the same from the inside.

---

## Activation check: ACTIVATED (Stage 1, independent review, 2026-12-13)
- `.claude/platform/registry.yaml`: `AST-022` (:464-468) and `AST-023` (:479-483) are both at `adoption: verify`, each with `entry_approved: 2026-12-13`.
- The act is `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`. It names PD-Reviewer, scope "Stage 1 — independent review" and the date 2026-12-13 (:12-15). The RB-17 reliance condition is annotated as satisfied (:41).
- **File hash:** neither the act nor the registry records a hash for the agent file. A search of the registry for a pd-reviewer hash found none, so no hash check applies.
- **Limit:** the act was given in conversation and has no repository provenance link (act §5.1, RB-26).

## Commission check: passed, with one conflict recorded
- **Commission:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-03-mem07-part1-rev2-3-re-review-commission.md`, used unchanged. The skill session gives its fingerprint as `dd385aed…5332` at `50fca2568` and in the working tree. That is source-declared; I did not verify it.
- **All five required elements are present:**
  - artefacts with full SHA-256 (§3, §3a);
  - scope and exclusions (§4);
  - questions (§5, items 1–15);
  - author and role: PD-Architect (§2);
  - issued by the Principal: "APPROVED by the Principal, 2026-12-14", with the verbatim approval and conditions (:3-4).
- **Conflict:** PDGE drafted the commission (:6, :20). The Principal's recorded approval resolves this. As §2 instructs, I treated PDGE's framing as non-independent.
- **Constraints I followed:**
  - I did not choose the D-591 option, Q-R1, R-5 or Q-R6.
  - I approved no option of the person-record design and changed no business rule.
  - I did not review PBDIGIT-454 itself (that is RV-20261214-06). I read it for its central finding and R-M1 only, plus enough code to test the claims Revision 2.3 makes.

---

## 1 · Review identity
- **Review ID:** RV-20261214-03
- **Reviewer:** PD-Reviewer (AST-023), Stage 1, a fresh subagent (see the declaration above)
- **Date:** 2026-12-14
- **Subject:** `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md`
- **Author:** PD-Architect (subject :3; commission §2)
- **Risk tier:** R2, so a full review (D-585; commission §1)

## 2 · Commission
- **In scope:** Revision 2.3 as a whole, and its conformance with D-589 … D-593 and with F-01 … F-11.
- **Excluded:** implementation, slice plans and tests; decisions 4–8, except to check that nothing in them is quietly settled; C-1b; the role review; PBDIGIT-452.
- **Questions:** commission §5, items 1–15.
- **Output required:** commission §6.
- **Confirmed by:** the Principal (commission :3).

## 3 · Sources (source register)

| # | Source | SHA-256 / version | Fingerprint status | Authority / status | Inspected |
|---|---|---|---|---|---|
| S1 | `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md` | `4416ff4e8719611baa79511b8f49b2cad3722cc121b4aa23e8efaf5a2d503ab8` | source-declared; the skill session reports MATCH at HEAD `da8730a5d` | Subject; DRAFT, `fcf8caa2c` | in full |
| S2 | `…/2026-12-14-mem07-tactical-design-structure-rev2-2.md` | `6d02c64e8eae26ac77a97728cf97b4b06af98f99d02ff302552e05455c6b9a3a` | source-declared; MATCH (skill session) | Base, `2820a79c2` | targeted search: carried criteria, examples, S-4 text |
| S3 | `docs/publicdigit/reviews/2026-12-14-RV-20261214-01-report.md` | `d6a3b862fe378fefb7fa0d1ff3c8589a50071834284a0226ce120ddf58145f91` | source-declared; MATCH (skill session). The skill session also reports it identical to the reviewer's original apart from one final newline | Filed review, `76e54b474` | in full |
| S4 | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (decision register) | listed `b29678e4df6321723a9bc41346484f8821ab576daea765ffa851db43cc884c83` | source-declared. **Does NOT match the working tree at HEAD** (the skill session reports `5f49f764…`). The listed hash matches the file at `fcf8caa2c`. The difference is said to lie only after line 3547 (D-594 … D-597 replace "Next free: D-594"; 11 lines added, 1 removed). **I treated everything after line 3547 as outside the fingerprinted version and relied on none of it.** Grep showed me the §11.367 heading at :3547; I did not use it | Accepted decisions | §11.359, §11.360, §11.363, §11.364, §11.366 (:3467-3546) in full; D-149 :1012, D-163 :1092, D-167 :1126, D-205 :1395. D-423 :2610 by search only |
| S5 | `docs/publicdigit/architecture/reviews/2026-11-03-organisation-membership-constitutional-authority-discovery-preparation.md` | `77d5b76236c7f9510b250f2d8ff965e060f5d6ee2625e1cccc9bbcbadf41f020` | source-declared; MATCH (skill session) | Source of D-1, D-2, D-5(b) | :286-303 |
| S6 | `docs/publicdigit/backlog/PBDIGIT-402-membership-admission-journey.md` | `f6674144b5380f6169d4cefbc559433e68400d63a6337bcf13e09a2d12f2d3c6` | source-declared; MATCH (skill session) | Story | by search (:5, :17, :37, :43, :47-48, :61) |
| S7 | `docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md` | `feefa4abf08dd0fa7e6c1468bd29ac6e0543f978a5b327c515f2f7af98f0d8eb` | source-declared; MATCH (skill session) | Proposal, `6a1526d54`; under review in RV-20261214-06 | §0, §2, §4-§5.6, §7, R-M1 only |
| C1 | Code (working tree at HEAD, no hash) — Membership: `Application/Organisational/{AdmitMemberHandler,AdmitMember,DecideAndAppend,RecordAttestedMembership}.php`; `Ports/AuthorityRequest.php`; `Domain/Organisational/{AuthorityEvidence,Member (:175-214),PersonRef}.php`; `RefusalReason.php` (search); `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`; `Infrastructure/Organisational/InterimRoleAuthority.php`; `Infrastructure/Providers/MembershipServiceProvider.php` (in full) | not hashed | — | Existing code | as listed |
| C2 | Code, Organisation: `Application/Published/MembersOfScopeAsAt.php` (:1-50); `Infrastructure/OrganisationServiceProvider.php` (:30-74) | not hashed | — | Existing code | as listed |
| C3 | Code, Identity, **not in the commission's list**. I read it only to test the claims in DEP-J1 and in question 15: `Identity/Application/{IssueReference,ActingRef (search),RedeemClaim (search)}.php`, `Ports/OrganisationBindings.php` (search), `BindingResolution.php` (search) | not hashed | — | Existing code | as listed |
| D1 | `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`:165 (search); `docs/publicdigit/TODO.md`:84-88; `docs/publicdigit/roles/pd-reviewer.md` §2-§8 | not hashed | — | Baseline, backlog index, mandate | as listed |
| D2 | Registry and activation act | not hashed | — | Activation | yes |

`AuthorityBasis.php`, `AuthorityCheckPort.php` and `MembershipAct.php` were **not opened**. I relied on their use in the files above.

## 4 · Work inspected
- S1 in full; S3 in full.
- The in-scope register sections, in full.
- The parts of S2 that Revision 2.3 declares "unchanged".
- The code listed in C1–C3, read against every code claim in S1 (§1.2, B-3, §2.1, §2.4, §3.3 R-5, DEP-J1).

## 5 · Verification performed
- **Tools:** Read, Grep and Glob only. No commands, no tests, no hashing.
- **Semantic checks:**
  - Every [A] label in S1 traced to the operative register text.
  - Every code citation in S1 traced to the file and its lines.
  - Every item S1 declares "unchanged from Revision 2.2" compared with the new rulings and with S1's own changes.
- **Structural check:** a glance over the diagram (S1:204-215) against §3.3. T0, E1, E2, T1–T5, T6 and T7 all appear. T6′, T7′ and T7″ appear only in the table, as self-loops; that is consistent.

---

## 6 · Findings

### N-01 · MAJOR: the person-record prerequisite is missing. T0 assumes an organisation reference that a newcomer cannot hold, and DEP-J1 puts the gap after admission (question 15; question 10)
- **Observed defect:**
  - T0's guard is only "applicant = the `PersonRef` (D-562)" plus R-X1 and R-X2 (S1:221). §2.1 reuses `Organisational\PersonRef` (S1:132).
  - DEP-J1 frames the gap as "an Organisation person record **for an admitted applicant**". It classes it as "**not a part 1 question**" (S1:366, :380). It says "a person admitted through MEM-07 holds a membership, but unless Organisation has a person record…".
  - So S1 assumes an applicant can start, be decided and be admitted without any Organisation person record. The commission says the review must not proceed on that assumption (commission §3a).
- **Evidence (code, read only):**
  - Identity issues an organisation reference only for an Organisation entry: `IssueReference(O, E) → R` (`Identity/Application/IssueReference.php:13-23`).
  - A signed-in person is linked to R only by redeeming a claim. `RedeemClaim` is "the ONE path that turns a claim code into a binding" (`RedeemClaim.php:14`). Bindings are "written only by I-3 redemption" (`Ports/OrganisationBindings.php:13`). `ActingRef` "never mints a reference or creates a binding" (`ActingRef.php:14`). With no binding, the answer is `NotBound` (`BindingResolution.php:14, :31`).
  - Organisation's person-record use cases have "NO actor-facing caller until S-5" (`OrganisationServiceProvider.php:59-60`). S1 cites the same lines.
  - PBDIGIT-402 already states that "Admission needs Governance's authority answer (S3-1e) **and Identity I-4**" (S6:5). I-4 is `ActingRef` (S7:63). **S1 names no Identity dependency at all.**
  - S7's central finding agrees (S7:24-29). I verified only the code chain above. Whether any other route exists is RV-20261214-06's question.
- **Consequences, as commission §5 item 15 requires:**
  - **(a) Does the application require an existing person record?** S1 does not say so. In the code, holding R in O requires one.
  - **(b) Is the record created before submission?** Not addressed. DEP-J1 places it after admission.
  - **(c) Is the person–record relationship established safely?** Not addressed. S1 does not say how the applicant's R is obtained or verified as the signed-in person's own (`Bound(R)`).
  - **(d) Are the boundaries preserved?**
    - B-1 ("Membership never reads Organisation", baseline :165) is unaffected. Under S7's option A, Membership receives R from Identity, not from Organisation.
    - **However**, a T0 guard that depends on `ActingRef` is a **Membership → Identity** dependency, and S1 lists none. That dependency must be named.
  - **(e) Does the design reflect D-562?** Only in its wording. D-562 says "any person holding an Identity `PersonRef` may apply". In the code today, holding such a reference in O means being bound to an R that exists only for a person record. So D-562 can be met today only by people already recorded, in practice imported people. Most of them are members, and R-X2 refuses them. Whether D-562 means an organisation-scoped R, and therefore registration first, is an interpretation for the Principal (referral P-1). I change no rule.
  - **T0:** needs a guard that the applicant's R is bound to the acting person, or an equivalent (S7 R-M1), and a stated refusal when it is not ("register first").
  - **R-X1 / R-X2:** both are keyed **per reference R, not per human being**.
    - S7 §5.6 recommends tolerating duplicate records in R1 (option (a)). Under that, a person imported under R1, not yet bound and already a member, could self-register under R2 and apply. R-X2 would find no membership for R2, and the Admit would create a second membership for the same person.
    - S7:155 says "R-X2 refuses an application from a member anyway". That holds only per R.
    - This is a consequence for both designs; I refer it (P-2).
  - **Acceptance criteria:**
    - AC-T0 (S1:268) needs a `NotBound` / `Ambiguous` / `Unavailable` refusal case.
    - CI-1 ("the application holds the applicant's `PersonRef`") is satisfiable only by an R obtained through the prerequisite.
- **Impact:**
  - Decision 3's first transition cannot happen for the target population.
  - DEP-J1 is misclassified: it is a prerequisite of T0, not only of the newsletter.
  - §00's "dependency" answer and §6's gate outcome are incomplete.
- **Required outcome:** after the Principal rules on R-M1 and P-1:
  - reflect the prerequisite in T0, AC-T0, §5 and §6;
  - reclassify DEP-J1 as a T0 prerequisite;
  - name the Identity I-4 dependency;
  - state that R-X1 and R-X2 operate per R, and how duplicates are handled, or refer it.

  This review does not approve option A of S7.
- **Author:** PD-Architect. **Closure check:** a re-review of the revised T0, §5 and §6. **Decision owner:** the Principal.
- **Fairness note:** S1 predates the finding (commission §3a). This is a defect in the design's content, not a criticism of the author.

### N-02 · MODERATE: AC-S-3, carried "unchanged", pre-settles Q-R6 against the design's own recommendation (questions 8, 12, 13)
- **Evidence:**
  - S1:261 declares AC-S-1 … AC-S-3 unchanged from Revision 2.2.
  - AC-S-3 says "a `NamedUnit` is an **Organisation unit reference**" (S2:370).
  - S1 §2.3 leaves the content of `NamedUnit` open (Q-R6) and recommends **option A, a free-text label, "not an identifier"** (S1:158).
  - Ex-1 ("North District", S2:381) fits either option.
- **Impact:**
  - The operative acceptance criteria assume option B while the referral presents A as recommended.
  - Q-R6 is therefore not presented neutrally: accepting the design as written would carry AC-S-3's wording.
  - This also bears on F-08's closure.
- **Required outcome:** make AC-S-3 depend on Q-R6, keeping its exclusion of Reference Geography (D-584), or state the conflict.
- **Author:** PD-Architect. **Owner:** the Principal (Q-R6).

### N-03 · MODERATE: the D-591 proposal's point (4) does not disclose the lock-out that remains under its recommended package (question 4)
- **Evidence:**
  - D-591: "An unresolved application **must not permanently prevent** the same person from applying again" (S4:3543).
  - S1 recommends that trigger (c) is **not** used in R1 (S1:305), and trigger (b) applies only in Draft and Returned (S1:304).
  - §3.1b itself says indefinite waiting by an **inactive office** in Complete or Recommended is the case trigger (c) would cover (S1:197).
  - The basis for excluding (c) is D-149, but D-149 sanctions waiting only "when an organisation's filed rules do not say who admits" (S4:1012). It does not sanction a designated office that never acts.
  - Point (4) nonetheless says "a person starting anew is never blocked by their own stale application" (S1:335). That is true only in Draft and Returned.
  - R-X1's partial unique constraint over **open** states (S1:284) keeps the person locked out while the application sits in Complete or Recommended.
- **Impact:** the Principal would rule on a package whose point (4) overstates how much it covers. The proposal does not settle anything, but it is incomplete on one of D-591's five required points.
- **Required outcome:** state the case that remains (Complete or Recommended waiting with no one acting, including permanently `Undetermined`) under each option, and leave the choice to the Principal.
- **Author:** PD-Architect. **Owner:** the Principal.

### N-04 · MINOR: Ex-5, carried "unchanged", still records the dropped `office` (F-05 b)
- **Evidence:** S1:278 says "Ex-1 … Ex-5 are unchanged". Ex-5 says "`Recommended` with who · **office** · when · evidence" (S2:385). §2.4 and AC-M-1 drop `office` (S1:170, :267).
- **Required outcome:** correct Ex-5. **Author:** PD-Architect.

### N-05 · MINOR: no acceptance criterion binds the ledger Admit's own effective date to the decision date (question 3)
- **Evidence:**
  - INV-4 and AC-D-3 bind the date held in `Decided` (S1:246, :273).
  - The existing act accepts any `effectiveAt` that is not after the decision date, so backdating is allowed (`Member.php:194-195`; D-5(b), S5:300). Its `effectiveAt` is a separate caller field (`AdmitMember.php:18`).
  - D-590 forbids backdating admissions from applications.
  - S1:80 says the application "passes `effectiveAt = decisionDate`", but no AC (AC-D-4 included) tests it on the Admit.
- **Impact:** a slice plan could pass every AC and still record a backdated Admit.
- **Required outcome:** an AC that the Admit's effective date equals the decision date. **Author:** PD-Architect.

### N-06 · MINOR: option A is built into the operative rules while §1.2 presents it as one of two options (decisions 4 and 5: quietly settled?)
- **Evidence:**
  - The T7 guard ("**and the existing admit act accepts the Admit (option A, §1.2)**"), INV-9 and AC-D-4 (S1:231, :251, :274) are written as rules.
  - §1.2 labels option A "[P] … Recommended" next to option B (S1:89-95).
  - §5 gives decision 5 only "option A's transaction and idempotency" (S1:358).
- **Assessment:**
  - This is legitimate design content. D-589 asked PD-Architect to show the path, and option A keeps the decision with the authorised person through `AuthorityCheck`.
  - But accepting part 1 would **select option A**. That choice is not left to decision 5, and S1 should say so plainly.
  - Similarly, the T7 guard names `admit-member` for both outcomes, while S1:240 leaves the act for an unfavourable decision to decision 6.
- **Required outcome:**
  - state that accepting part 1 adopts option A;
  - make the T7 guard's act depend on decision 6 for the unfavourable outcome.
- **Author:** PD-Architect. **Owner:** the Principal.

### N-07 · MINOR: wording and citation defects
- (a) T1's guard lists R-X1 (S1:223), but the Draft is itself an open application, so the guard refers to itself. It should read "no *other* open application".
- (b) E1 and E2 say "edit any E3 item: declaration, scope" (S1:222, :226). The E3 items include CI-1 and CI-2 (person, organisation), which should not be editable. The list should say only those two can be changed.
- (c) Code line references are slightly off:
  - S1:77 cites `AdmitMemberHandler.php:22-26`; the INV-M docblock is at :23-27.
  - S1:78 cites `:56-64` for the `AuthorityRequest`; it is built at :54.
  - "TODO.md:87" means `docs/publicdigit/TODO.md:87`; the claim there is verified.
- (d) §4a(2) says "PBDIGIT-402 excludes notifications" (S1:322). That is true of S6:43, but S6:48's acceptance criterion "sends the admission message". The story conflicts with itself, and S1 cites only one side.
- (e) Q-R6 option C is said to narrow "D-583's ruled option B" (S1:160). Offering only `NoUnitNamed` narrows **D-568's condition** ("may name a unit or region"). D-583 permits `NoUnitNamed` *in addition*. The citation is imprecise; the conclusion stands.

### Observation (not a finding)
- Option A of §2.3 (a free-text label) brings in applicant-typed free text. S7 PR-8 says no real personal data may be held before a retention decision.
- S1 does not mention this. It is a matter for decision 8 or the retention decision, not a defect in decisions 1–3.

---

## Closure table: F-01 … F-11 (the five dispositions)

| Finding | Disposition | Evidence |
|---|---|---|
| **F-01** S-4 as admission path | **CORRECTED** | S-4 is removed (S1:69, B-4 :121). The derivation table (S1:74-80) matches the code: declaration → `AdmissionBasisMissing` (`Member.php:189-192`); authority → `AuthorityRequest(Admit, …, decisionDate)` (`AdmitMemberHandler.php:54`); term → `AdmissionTermRequired` (:49-53); the date guard (`Member.php:194-195`); Member re-use and creation (INV-M, :71-80). The term is added to the decision (§2.1, T7). No second write path. D-1 restricts attested evidence to migration (S5:296) |
| **F-02** future effective date | **CORRECTED** | "Or later" is gone from §2.1, T7, INV-4, AC-D-3 and Ex-6 (S1:139, :231, :246, :273, :278). Nothing is scheduled. Consistent with D-205 (3) (S4:1395) and D-590. Residue: see N-05 |
| **F-03** stuck applications | **CORRECTED** (as asked) | §3.1b lists every non-terminal state and its exits (S1:192-198). §4 and §6 are aligned on Q-R1 (S1:287-291). D-591 was ruled, and the proposal adds no state (S1:297). The remaining weakness in the proposal is **N-03** (NEW FINDING) |
| **F-04** incomplete transitions | **CORRECTED** | T0, E1, E2, the trigger "runs immediately in the same operation" (T1, T4), T6′, T7′, T7″ (S1:221-233). AC-T1 forbids resting in `Submitted`. Wording: N-07 (a), (b) |
| **F-05** authority evidence | **PARTIALLY CORRECTED** | (a) `AuthorityEvidence` is consumed, not copied (S1:138, :146; `AuthorityEvidence.php:16-25`). (b) `office` is dropped (S1:170). This is safe: D-587 asks only for who, when and the authority (S4:3527), and `AuthorityRequest.php:35` forbids caller-supplied authority. **But Ex-5 still carries it (N-04).** (c) The evaluation dates are stated (S1:235-238). (d) R-5 is left open (S1:254-257); the code claim is true (`InterimRoleAuthority.php:49, :72`, `competenceVerified=false`). (e) INV-10 and AC-D-6 |
| **F-06** B-3 misstated | **CORRECTED** | B-3 (S1:120) matches the code: the port is unbound except for S-4's handler (`MembershipServiceProvider.php:136-145`); the adapter answers `record-attested-membership` only (`GovernanceAttestedMembershipAuthority.php:23-26, :50-51`). `InterimRoleAuthority` is bound nowhere (no use under `app/` apart from its declaration). S3-1e/GOV-05 is a named dependency (§5); `docs/publicdigit/TODO.md:87` confirms GOV-04 and PL-13 |
| **F-07** INV-7 | **CORRECTED** | Withdrawn in §3.1a and §3.3 (S1:188, :249). Listed as a decision-8 input (§5, S1:362). Matches D-592 |
| **F-08** source of the named unit | **PARTIALLY CORRECTED** | Q-R6 is referred, with three options (S1:152-160). **But AC-S-3, carried unchanged, presumes option B (N-02)** |
| **F-09** note label | **CORRECTED** | INV-6 and AC-M-1 are relabelled [P, under D-574's delegation] (S1:248, :267). D-574 (S4:3490) |
| **F-10** §0b incomplete | **CORRECTED** | The note at S1:45-50 lists all three items |
| **F-11** baseline citation | **CORRECTED** | B-1 cites :165 (S1:118). The baseline's line 165 reads "**Membership never reads Organisation.**" |

---

## 7 · Architecture assessment
- **Ownership:**
  - Membership owns the lifecycle and the ledger.
  - Governance owns authority and the decision, through `AuthorityCheck`.
  - Organisation owns placement.
  
  This is consistent with D-589's division (S4:3541).
- **B-1:** holds for Q-R6 option A. Option B would add an Organisation published listing, a read of Organisation's published language by the presentation layer, and S1 discloses this.
- **Option A and D-566 as clarified (question 2):** option A keeps the decision with the authorised person. `DecideAndAppend` asks the authority before anything is created or decided (`DecideAndAppend.php:43-48, :71-76`), and refuses `NotAuthorised` and `Undetermined` as distinct outcomes. Membership decides nothing. Its ledger guards can only *refuse* an Admit (T7″), which S1 sends to Q-R1.
- **No second write path:** confirmed. The only write is `DecideAndAppend` → `append`.
- **Missing from the context map of S1:** the Identity dependency (N-01).

## 8 · Requirements assessment (commission §5)
1. **Closure:** see the table above. Nine CORRECTED, two PARTIALLY CORRECTED.
2. **D-589:** yes. The path is derived from D-1, D-2 and D-163; the admit act is reused; the declaration, the authorised decision and the term are preserved; there is no second write path. Option A keeps the decision with Governance (§7). Caveat: N-06.
3. **D-590:** yes everywhere, with no scheduling. N-05 is a gap in the acceptance criteria on the ledger side.
4. **D-591:** all five points are covered (§4a (1)–(5)). Nothing is settled: §4a:297 is explicit, and §3.3 adds nothing. D-582's seven states stand in the operative text (S1:179). The point-(4) gap is N-03.
5. **D-592:** yes (F-07).
6. **F-04:** complete (see the table). Minor wording in N-07.
7. **F-05 / F-06:** the evidence type is correctly reused. Dropping `office` is safe under D-587, subject to N-04. The adapter and S3-1e statements are true against the code.
8. **Q-R6:**
   - Option A is consistent with B-1 and D-584: a label naming an Organisation unit in words, unconfirmed.
   - The options are presented mostly fairly, but AC-S-3 contradicts the recommendation (N-02), and option C's citation is imprecise (N-07 e).
9. **Q-R1:** reworded correctly. It no longer presumes S-4, it is not resolved, and its overlap with D-591 trigger (a) is disclosed.
10. **DEP-J1:**
    - The statements of fact are accurate: K-4 keys on references carried by person records (`MembersOfScopeAsAt.php:24`), and S-3 has no actor-facing caller (`OrganisationServiceProvider.php:59-60`).
    - The **framing is incomplete**. The claim "an applicant admitted by self-service has no Organisation person record" is true, but it assumes such an applicant can be admitted at all. Without a record they have no R, so they cannot start (N-01).
11. **D-593:** the four answers in §00 hold as far as I checked:
    - D-423 names *Membership → Newsletter* (S4:2610, by search).
    - D-568 places MEM-07 before Newsletter R1 (S4:3478).
    - The completion evidence does not claim completion.
    - The "dependency" answer omits the person-record prerequisite (N-01).
12. **Over-claims:**
    - §4a(4) (N-03).
    - "Unchanged" for AC-S-3 and Ex-5 (N-02, N-04).
    - DEP-J1's "not a part 1 question" (N-01).
    - §4a(2), which cites PBDIGIT-402 one-sidedly (N-07 d).
    
    The phrase "one truth" (S1:93) is fair for the decided-but-unrecorded direction. The opposite case, an Admit recorded while the application is not yet decided, is honestly deferred to decision 5.
13. **New defects:** N-02 … N-07.
14. **The author's 14 challenge points (S1 §7):**
    - Points 1–4, 6–9 and 11: answered above; they hold, subject to N-04, N-05 and N-06.
    - Point 5: N-03.
    - Point 10: N-02.
    - Point 12: N-01.
    - Point 13: §00 holds.
    - Point 14: N-06 and N-02.
    
    Nothing in S1 claims a ruling the record lacks. I found nothing settled by the record that S1 presents as open.
15. **The person-record prerequisite:** N-01, items (a)–(e) and its consequences.

## 9 · TDD assessment
Not applicable. This is a design, and D-581 excludes slice plans and tests.

## 10 · Commission compliance
- I stayed within the commission: Revision 2.3; D-589 … D-593; F-01 … F-11; question 15.
- I chose no D-591 option, no Q-R1 answer, no R-5 answer and no Q-R6 option.
- I approved nothing in PBDIGIT-454 and changed no rule.
- I read Identity code (C3) and `docs/publicdigit/TODO.md`, which are not in the commission's list, to test claims the subject and question 15 make. That is evidence, not a widening of scope.
- I wrote nothing.

## 11 · Unverified items
- **All hashes**, including the commission's: see the fingerprint statement.
- **Freshness and independence of this session**, and the P-1 question of whether a subagent counts as PD-Reviewer.
- **Whether any route other than redemption creates an Identity binding**, or issues R without a person record. I checked only the files in C3. RV-20261214-06 owns this question.
- **The register after line 3547.** It is outside the fingerprinted version and was not relied on. Any later decision there that affects MEM-07 was not assessed.
- **Not opened:** `AuthorityBasis.php`, `AuthorityCheckPort.php`, `MembershipAct.php`, `Member::accept` and the overlap guard's behaviour. `OverlappingMembershipPeriods` was found only as a refusal case (`RefusalReason.php:27-28`).
- **Runtime behaviour.** No code was run.
- **Revision 2.2 was read only by search**, so I checked the "unchanged" claims only for the items listed.

## 12 · Decision referrals (all to the Principal)
- **P-1 (N-01):** does D-562's "any person holding an Identity `PersonRef` may apply" mean holding an organisation-scoped reference R in O? If so, a person record and binding must exist before T0. And does R-M1 ("T0 requires `Bound(R)`") apply to MEM-07? Owner: the Principal; then PD-Architect revises.
- **P-2 (N-01, R-X1 / R-X2):** R-X1 and R-X2 protect per reference, not per person. If duplicate person records are tolerated in R1 (S7 §5.6 (a)), may a person who is already a member under one R be admitted again under another? To be ruled together with RV-20261214-06's Q-P5.
- **P-3 (N-03):** in the D-591 ruling, should the case of an application left in Complete or Recommended with no one acting be covered, given D-591's "must not permanently prevent"? The reviewer does not choose.
- **P-4 (N-06):** note that accepting part 1 as written selects option A (decision performed through the Admit). Confirm whether that choice belongs to part 1 or to decision 5.
- **P-5 (N-02):** Q-R6 must be ruled with AC-S-3 made consistent. The choice is yours; the reviewer only flags the inconsistency.
- **Still open, unchanged:** the D-591 option, Q-R1, R-5 and Q-R6.

## 13 · Verdict
**REVISE AND RESUBMIT.** No finding is BLOCKER or CRITICAL. By default, MAJOR findings allow ACCEPT WITH FINDINGS (`pd-reviewer.md` §2:25). I depart from that default for three reasons:
- N-01 concerns decision 3's first transition. On the evidence, it cannot happen for a newcomer, and the commission makes this a condition of the review (§3a).
- S1's own completion criterion is "no unresolved MAJOR finding" (S1:22).
- Correcting it needs your ruling (P-1) before the design can be complete.

**The revision can be narrow:**
- apply R-M1 or your ruling to T0, AC-T0, §5 and §6;
- reclassify DEP-J1;
- name the Identity dependency;
- fix AC-S-3 (N-02) and Ex-5 (N-04);
- complete §4a(4) (N-03);
- add the Admit-date criterion (N-05);
- clarify option A's status (N-06).

The F-01 … F-11 work and D-589 … D-593 otherwise hold.

This verdict accepts, approves and authorises nothing.

## 14 · Completion declaration
- **Read:** the sources in §3 (S1–S7, C1–C3, D1–D2).
- **Run:** Read, Grep and Glob only. No shell, no tests.
- **Written:** nothing. No file was changed or created, and there were no side effects.
- **Hashes:** I computed none.
- **Stop:** this report is delivered, and the review ends here.

## Fingerprint statement (commission §3, §3a)
I computed **no** hash; I have no shell. The invoking skill session, not this reviewer, computed SHA-256 on the working tree at HEAD `da8730a5d74f1db8c71d03e719aaffc219e76d0f`. It reported:
- **MATCH** for S1 (`4416ff4e…3ab8`), S2 (`6d02c64e…9a3a`), S3 (`d6a3b862…5f91`), S5 (`77d5b762…f020`), S6 (`f6674144…3c6`) and S7 (`feefa4ab…8eb`);
- **NO MATCH** at HEAD for S4, the register. The listed `b29678e4…c884c83` matches the register at `fcf8caa2c`, while the working tree is `5f49f764…`. The difference is reported to lie only after line 3547, which I treated as outside the fingerprinted version;
- the commission itself at `dd385aed…5332`.

Every hash in this report is therefore **source-declared, verified by the skill session, and not verified by the reviewer**. The code was read from the working tree, without a hash.

**Key files (absolute):**
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-03-mem07-part1-rev2-3-re-review-commission.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-2.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-12-14-RV-20261214-01-report.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/app/Contexts/Membership/Application/Organisational/AdmitMemberHandler.php
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/app/Contexts/Membership/Domain/Organisational/Member.php
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/app/Contexts/Identity/Application/IssueReference.php
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php

The report ends here.