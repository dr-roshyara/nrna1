# RV-20261214-06: Independent review of the PBDIGIT-454 applicant person-record design

**Verdict: REVISE AND RESUBMIT.** The central claim holds against the code. The design still has to change before Q-P0 can be decided on a fair basis: one CRITICAL finding and four MAJOR ones, set out in §6.

## Independence declaration

| Claim | Status |
|---|---|
| I hold no author context. I did not write the subject and had no part in it. | **Self-reported.** I cannot verify it. |
| How I run: I am a fresh `pd-reviewer` agent, started as a subagent of the `/role-pd-reviewer` skill session. The invoking message says the Principal started that session directly. D-579 F-5 ("a fresh subagent is not PD-Reviewer") is still waiting for the Principal's ruling P-1. | **Self-reported.** Whether this way of running counts as PD-Reviewer depends on P-1. If P-1 rules against it, this report is advisory input only. |
| My report goes back to the invoking skill session, not to PDGE or the author. Procedure step 5 needs that session to be the Principal's own. | **Source-declared** by the invoking message. Not verifiable by me. |
| I am read-only. My tools are Read, Grep and Glob only. | **Verified fact** (structural). |
| Hashes | **All source-declared.** I have no shell and computed no hash. |
| The invoking session ran RV-20261214-01 and -02 through other agents and relayed reports between sessions. | **Source-declared.** Noted as context. It does not touch this subject. |

Independence is not proven by this document.

---

## 1 · Review identity
- **Review:** RV-20261214-06.
- **Reviewer:** PD-Reviewer (AST-023), run as declared above.
- **Date:** 2026-12-14.
- **Subject author and role:** PD-Architect (AST-024). The design was commissioned by PDGE under D-597.

## 2 · Commission

**Activation check: ACTIVATED.** Scope **Stage 1, independent review**, dated **2026-12-13**.
- `.claude/platform/registry.yaml` shows AST-022 (skill) and AST-023 (agent) both at `adoption: verify`, with `entry_approved: 2026-12-13`.
- The Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` was issued by the Principal on 2026-12-13 for "Stage 1, independent review". It carries the update that RB-17 is satisfied.
- No hash for the agent file is recorded in the act or in the registry entries I read, so there is nothing to compare.
- Residual limit, from the act itself: the Principal's instruction is carried by the conversation only (RB-26).

**Commission check: VALID, with one fingerprinting gap.**
- **File:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-06-pbdigit454-person-record-design-review-commission.md`. Read in full and used unchanged.
- **Commission fingerprint:** `a7312019…ae35`, source-declared by the invoking session. I did not compute it.
- **Approval:** recorded as "APPROVED by the Principal, 2026-12-14", with the Principal's words quoted and conditions attached (parallel with RV-…-03, report directly to the Principal, read-only, no Build Authorisation). The commission was saved and issued by PDGE on the Principal's instruction. PDGE is not the subject's author, so there is no author-prepared commission conflict.
- **Required contents:** the subject, its author and role, the scope, the questions (a) to (h) plus the 10 §9 points, the exclusions and the output are all present.
- **Fingerprinting gap:** only the subject is pinned by a full SHA-256. Everything else is named by reference only: the §9 list, the register "at HEAD", MEM-07 Rev 2.3 by commit `fcf8caa2c`, and the named code. The fingerprints the invoking session gave for MEM-07 and the register are source-declared. The §9 files and the code were not fingerprinted by anyone. I reviewed the working-tree contents as found. **I cannot establish that they are the revisions the author used.**

## 3 · Sources (register)

| Source | Fingerprint | Status |
|---|---|---|
| Subject, `docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md` | `feefa4abf08dd0fa7e6c1468bd29ac6e0543f978a5b327c515f2f7af98f0d8eb` | source-declared (commission and invoking session agree) |
| Commission (above) | `a7312019a95f164ce9a84c11ecc191654c9ae12518fdd9dfbcdfc0d3b314ae35` | source-declared |
| Register, `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `5f49f764f01220d98896bf0439c1b5174beefd3769084219b3de74f9ba240e10` | source-declared (invoking session, at HEAD `da8730a5d`) |
| MEM-07 Rev 2.3, `docs/publicdigit/membership/2026-12-14-mem07-tactical-design-structure-rev2-3.md` | `4416ff4e8719611baa79511b8f49b2cad3722cc121b4aa23e8efaf5a2d503ab8` | source-declared |
| PBDIGIT-454 backlog; MEM-07 E1 recommendations and decisions (2026-12-13); I-TDD-02 (`docs/publicdigit/architecture/reviews/2026-11-11-i-tdd-02-…`); RB-17 procedure; role document §8 | none | unfingerprinted, working tree |
| Code: `Identity/Application/{IssueReference, IssueClaim, IssueBootstrapClaim, RedeemClaim, ActingRef, ActingContextRef, BindingResolution}.php`; `Identity/Application/Ports/{IssuedReferences, OrganisationBindings}.php`; `Identity/Domain/PlatformContext.php`; `Identity/Infrastructure/PostgresClaims.php`; `Platform/Infrastructure/IdentityFoundingRegistrar.php`; `Organisation/Application/People/{RecordPerson, RecordPersonHandler}.php`; `Organisation/Domain/People/ContactSource.php`; `Organisation/Application/Published/MembersOfScopeAsAt.php` (docblock); migrations `2026_11_15_620000` and `2026_11_15_630000` | none | unfingerprinted, working tree |

## 4 · Work inspected
- **Register entries:** D-196, D-200, D-210, D-244, D-327, D-363, D-365, D-392, D-562 to D-569, D-581 to D-597, and Q-S3-9 / Q-S3-7b in the S-3 acceptance entry, all in their operative text.
- **I-TDD-02:** INV-BND-3, INV-ID-4 and §14.
- **MEM-07 Rev 2.3**, for R-M1 only: §2 line 132, T0 line 221, AC-T0, DEP-J1 line 380.
- **Code:** the list above.

## 5 · Verification performed
Reading and searching only. I ran no commands and no tests.

Searches:
1. Every caller of `IssueReference` / `IssuedReferences`.
2. Every write to `identity_bindings` across `app/` and `database/`.
3. The `identity_bindings` schema and its later changes.

Results (verified):
- **R is minted only by `IssuedReferences::issue(O, E)`.** Two callers reach it through `IssueReference`: Organisation's `IdentityPersonReferences` and Platform's `IdentityFoundingRegistrar` (the founding registrar's entry).
- **The only `INSERT INTO identity_bindings` is in `PostgresClaims::redeemOnce`**, i.e. redemption of a claim. Claims are created by `IssueClaim`, which needs `manage-claims` evidence, or by `IssueBootstrapClaim` (provisioning, founding registrar only, production-locked).
- **`ActingRef` and `BindingResolution` only read.** With no binding they answer `NotBound`.

**Answer to (a): the central claim is VERIFIED.** A newcomer who was never recorded in O has no R in O. There is no existing route that gives them one or binds them to one. MEM-07's applicant (`Organisational\PersonRef`, Rev 2.3 line 132; T0 line 221) therefore cannot exist for that person.

## 6 · Findings

### F-01 · CRITICAL · The recommended duplicate safeguard cannot work, and the risk is misclassified (§5.6, Q-P5; challenge point 9; question (h))

**The fix (a) depends on cannot happen.** §5.6 recommends option (a): "none in R1; officers resolve duplicates later by the existing claim (bind the person to the imported R)". Once a person self-links to R2, that cannot happen:
- `PostgresClaims::redeemOnce` refuses a second R of O for the same Person with `PersonAlreadyBound` (INV-BND-2, lines 252–258).
- `identity_bindings` has `UNIQUE (organisation_id, person_id)` and an immutability trigger (migration 620000, lines 65–86).
- I-TDD-02 says ending a binding is "deferred". No Identity act exists to undo the self-link.

**The reasoning about who is affected is wrong.** §5.6 says "R-X2 refuses an application from a member anyway", but R-X2 checks Membership's ledger for the application's own `PersonRef` (Rev 2.3, T0 / AC-T0). An imported, unbound member who self-registers gets a fresh R2 with no membership, so R-X2 passes. They can then apply and be admitted as R2. The result is two memberships for one human in the same organisation, two records in K-4, and two newsletters. (Inferred from verified code and design text. Not tested.)

**The group at risk is not "small".** The design itself says no claim-delivery channel exists for ordinary claims (§4.2). So in R1 essentially every imported member is unbound and exposed. They are not limited to "imported non-members".

**Required outcome:**
- Q-P5 is reclassified as essential.
- §5.6 is restated against INV-BND-2, binding immutability and R-X2's per-R scope.
- The options are re-derived without a remedy that the code forbids.
- The gate in §8 includes Q-P5.

### F-02 · MAJOR · The amendment to Identity is understated, and its canonical sources are not named (question (c); challenge point 8)

**The rule's real source is missing.** The design names the new path as "a second way to create a binding" (Q-P1), which is honest as far as it goes. But it cites the "written only by redemption" rule to the D-363 (2) docblock. The accepted design rule is **I-TDD-02 INV-BND-3, "created only by redemption"**, accepted under **D-200**. D-363 (2) itself says "no change to … binding immutability". The design never names INV-BND-3, D-200 or INV-ID-4 ("bound only through redemption or claim-first registration").

**"Recorded like a redemption's binding" hides schema consequences:**
- `identity_bindings.claim_id` is `NOT NULL`. Migration 630000 dropped only the foreign key and kept the column as a provenance identifier.
- A self-link has no claim. So either the schema and provenance model change, or a synthetic claim is created. Neither is stated.
- Redemption also writes a `ClaimRedeemed` outbox event and an audit row, and these feed Organisation's future consumer (S4). The design does not say what event or audit the self-link produces.

**Required outcome:** list every Identity text and schema element the operation amends, so the Principal decides Q-P1 against the full set: INV-BND-3, INV-ID-4, the migration's "WRITTEN only by redemption" header, `claim_id NOT NULL`, the event and the audit.

### F-03 · MAJOR · The guard "R was issued in this same self-registration" cannot be enforced as designed (§5.1; challenge point 4; question (c))

**Identity has nothing to check the guard against.** `IssuedReferences::issue(O, E)` is idempotent and keeps no record of why or when R was minted. `find` returns only R. The proposed input is (session, O, E), and E is supplied by Organisation. As written, Identity cannot tell "the R just issued in this registration" from any other unbound R. That includes an imported person's R, if Organisation's caller passed that E, whether by a bug or otherwise.

**The safeguard therefore rests on an assertion from Organisation, not on an Identity invariant.** That is the property the design calls "the safeguard that stops anyone claiming an existing record". (Inferred from verified code.)

**Required outcome:** state how Identity establishes the guard (for example, a provenance marker or a single combined operation that mints and links together), or state plainly that it is a trust in the caller and refer that to Q-P1.

### F-04 · MAJOR · The recording key "derived from the Identity context reference" is an unnamed decision (§5.2 step 3; challenge point 8; question (e))

**A closed list would have to change.** `ActingContextRef` serves `PlatformContext`, a closed enum with one case (`ReferenceGeography`). Its own docblock says: "adding a context is a decision, not a configuration". The `ActingRef` docblock says Platform contexts use `ActingContextRef`, so it is not meant for organisation contexts.

**Organisation would gain something it does not have today.** Organisation would hold a stable, person-level identifier next to R. That bears on PR-2 / D-446 Q-S3-4 ("Organisation never resolves R to a person").

**Not listed for a ruling:** neither the change to the closed list nor the effect on PR-2 appears among Q-P0 to Q-P5.

**Required outcome:** name it as a question, or choose a recording key that needs neither.

### F-05 · MAJOR · Option A versus Option B is not assessed neutrally against D-562 (questions (d), (h), (f), (g); challenge point 5)

**Literal text.** D-562 says "Any person holding an Identity `PersonRef` may apply". The design reads that as "anyone may apply" and calls A "the only option that keeps D-562" (§4.2). Taken literally, D-562 makes holding a PersonRef the condition. It does not say whether a person with no organisation reference is meant to be able to apply.

**Rationale behind E1.** The recommendation the Principal accepted (`2026-12-13-mem07-essential-questions-recommendations.md`, E1) rejected invitation-only partly because it adds "a second way to become known to an organisation". It assumed "a person Identity already knows".
- Option A is itself a new way to become known to an organisation.
- Option B's claim really is an invitation (`IssueClaim`: "invites the person recorded as E to bind"), and `2026-12-13-mem07-principal-decisions.md` line 64 says the invitation path "does not exist … Neither may appear in R1 by accident".

So B conflicts with D-562 more sharply than "an officer gate" suggests, and A is not as clean as "keeps D-562" suggests.

**Required outcome:** give both options' tension with D-562 and its rationale even-handedly. Add a neutral referral asking whether D-562 was meant to cover people with no organisation reference.

### F-06 · MODERATE · The design goes beyond D-597's literal scope without a referral (question (g); challenge point 10)

- **Who is covered:** D-597 authorises Organisation-owned design "for members admitted through an application". The design creates records for everyone who registers before applying, including people never admitted.
- **What is designed:** it also designs an Identity operation (§5.1).
- **Disclosure:** §0 says "the finding is larger", which is honest. But no question asks the Principal whether D-597 covers pre-admission records and Identity design.

**Required outcome:** add an explicit referral.

### F-07 · MODERATE · "Unreachable, not harmed" leaves out harm to third parties (§5.3 (i); challenge point 6)

- Under option A anyone can type any address, and the contact is unverified.
- A mistyped or deliberately wrong address sends organisation mail to a third party who never agreed to it.
- That bears on PR-8 and on the newsletter's legal basis, which is still open under D-210 (4) [LQ].

**Required outcome:** state the third-party risk in Q-P3.

### F-08 · MINOR · "Any other route?" is answered incompletely (§0, §2; challenge point 1)

**What §0 and §2 say:** "a claim is issued only by an empowered officer" and "R is issued only for an Organisation person record".

**What they leave out:**
- `IssueBootstrapClaim` (provisioning, no officer, founding registrar only).
- Platform's `IdentityFoundingRegistrar`, which mints R for the registrar's entry before Organisation adopts it.
- The designed but prohibited claim-first registration (I-7, D-244 (4)).

None of these reaches a newcomer, so (a) still holds. The disclosure is incomplete.

### F-09 · MINOR · Citation precision

- §5.6 cites D-392 (3) as a general ban on automatic merging. D-392 (3) is specific to member numbers. The applicable safeguard against e-mail matching is **D-392 (10)**, "no alternative identity-matching mechanism".
- §6 says "Membership receives R from Identity (ActingRef), as for every member". Imported members' R reaches Membership through the import, not through ActingRef.

### F-10 · MINOR · The `ContactSource` change in meaning is not listed (§5.3)

- **Change in meaning:** `ContactSource` currently records which *command* set the contact (`record-person`, `set-contact-email`; Q-S3-7a). Adding `self-registration` makes it record *who supplied* the contact.
- **Not listed:** this change is not among the named amendments.

### F-11 · MINOR · A path in §5.2 step 2 is not handled

`Bound(R)` with no record carrying R is not covered.

### Points confirmed, no finding
- **(b) "After admission" is rightly excluded.** Re-keying would need a second membership write or an edit of the ledger key, both against D-589's "no duplicate membership write path".
- **No second admission path.** Option A grants nothing, and admission stays the admit act after Governance's decision.
- **D-210 / baseline :165 hold.** Membership never reads Organisation under A.
- **R-M1 is a referral only.** It leaves D-589 to D-592 untouched and is consistent with T0 line 221.
- **Q-P4 (retention) is visible**, and so are the S-3 acceptance's notes on append-only tables.
- **The §00 block is truthful** apart from the over-claims in F-01 and F-05.

## 7 · Architecture assessment
- **Ownership is placed correctly:** person records and contacts with Organisation; R and bindings with Identity; Membership as a consumer only.
- **The weak point is the Identity boundary.** The one new Identity capability is under-specified (F-02, F-03), and an unnamed second Identity dependency appears (F-04).
- **K-4 keying (PR-5) is sound**, apart from the duplicate effect (F-01).

## 8 · Requirements assessment
- PR-1 to PR-9 are traceable.
- PR-2 is put under pressure by F-04.
- The questions are not complete: the referrals listed in §12 are missing.
- The questions are not neutral: see F-05 and the Q-P5 classification in F-01.

## 9 · TDD assessment
Not applicable. This is a design-only review, and code is excluded by the commission.

## 10 · Commission compliance
- I reviewed only the commissioned subject, R-M1 of MEM-07, and the named code. Supporting files were read only to check claims: the migrations, `PostgresClaims`, `PlatformContext`, `IdentityFoundingRegistrar`, I-TDD-02, and the E1 recommendation and decisions documents.
- **(h) is respected.** I do not change, and do not recommend changing, the officer-only linking rule. That change stays with Q-P1 and the Principal.
- I did not review the calendar design or any slice plan.

## 11 · Unverified items
- **Every hash** in this report is source-declared.
- **Register entries not read in operative text:** D-101, D-354, D-389, D-446, D-448.
- **Not read:** baseline :165–166, context map :373, `OrganisationServiceProvider.php:35-75`, `PersonContactQuery`, `MyOrganisations`, `ContextPersonRefs`, and the PBDIGIT-454 Q4 test wording beyond the backlog file.
- **No runtime behaviour was checked.** F-01's double-membership outcome is inferred from code and design text and was not executed.
- **This reviewer's standing under D-579 F-5** is pending P-1.

## 12 · Decision referrals (all for the Principal)
- **RF-1 (from F-05):** was D-562 meant to cover a person who holds no organisation reference in O? And does Option A's self-registration count as the "second way to become known to an organisation" that E1's rationale rejected? Identity's steward to advise.
- **RF-2 (from F-06):** does D-597 authorise design of pre-admission records for people who may never be admitted, and of an Identity operation?
- **RF-3 (from F-02, F-03; folds into Q-P1):** if Q-P1 is pursued, the amendment covers INV-BND-3 and INV-ID-4 (I-TDD-02, D-200), binding provenance (`claim_id`), the event and the audit, and the means of enforcing the "same registration" guard. Identity's advice.
- **RF-4 (from F-04):** whether Organisation may hold a key derived from a person-level Identity reference, which would require extending the `PlatformContext` list.
- **RF-5 (from F-01):** Q-P5 becomes essential. The duplicate risk covers all unbound imported members, and the claim-based remedy is barred by INV-BND-2 and binding immutability.
- **Unchanged and still open:** Q-P0 to Q-P4 and R-M1.

## 13 · Verdict
**REVISE AND RESUBMIT.**
- The central claim (a) is verified and the direction of the analysis is sound.
- F-01 (CRITICAL) and F-02 to F-05 (MAJOR) mean the Principal cannot yet make the Q-P0 / Q-P1 choice on a complete and neutral basis.

This verdict is an opinion. It accepts, approves and authorises nothing, and grants no Build Authorisation.

## 14 · Completion declaration
- **Read:** the sources listed in §3 and §4. No other files.
- **Run:** nothing. I have no shell and executed no tests.
- **Written:** nothing. No file was created, edited or deleted, and nothing was committed.
- **Side effects:** none.
- **Delivery:** this report is returned to the invoking `/role-pd-reviewer` session for the Principal. I stop here.