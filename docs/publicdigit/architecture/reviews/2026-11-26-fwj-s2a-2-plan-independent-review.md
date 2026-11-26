# First working journey S-2a-2 (G-4 read side): independent review of the candidate plan and discovery report

| | |
|---|---|
| **Subject** | `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (rev 1, CANDIDATE) and `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md`, at `election-flow-updated` `92fac7951` |
| **Reviewer** | a fresh, read-only review agent commissioned by Session A on the Principal's instruction (2026-11-26). **A same-model-family AI reviewer (Claude): not a human or external review, and not acceptance** |
| **Mode** | read-only: no file changed; no git write, test, migration or database command run |
| **Saved by** | Session A; the reviewer's text is reproduced unchanged in substance. One procedural remark of the reviewer (that a message reading "commit all three" reached it and was not acted on) is omitted as not part of the review |

## 1. Verdict
**READY WITH NON-BLOCKING FINDINGS.**
- The slice is well bounded and the fact base is largely accurate.
- **Revise PD-1 (F-1) and PD-2 (F-2) before the Principal answers them.** Otherwise the Principal would decide on an understated consequence.
- **No blockers.**

## 2. Findings
| ID | Severity | Where | Issue | Evidence | Recommendation |
|---|---|---|---|---|---|
| F-1 | MAJOR | discovery §9 PD-1, §7 row 10; plan §5 | **Option A quietly narrows D-397.**<br>• **The rule:** D-397 obliges consumers to "refuse conflicting package fingerprints **for the same package id**".<br>• **Why A narrows it:** under A, no context can ever see a second attestation of P. There is no query by package (P-5), and no context may read Governance tables. So the refusal shrinks to "the cited part matches what S-5 holds".<br>• **What the report says:** row 10 states this, but PD-1 presents A as "least exposure" and never says that A *interprets* a recorded decision.<br>• **A further tension:** the technical contract's TC-9 row 1 frames the published query as "read the attesting part **(P, V)**", a lookup by package. That tension is not mentioned. | register D-397; S-2a-1 plan §21 S-5 row; technical contract TC-9 row 1 | **Restate PD-1:**<br>• under A, D-397's conflict refusal is met only against the cited part and Organisation's own immutable package (D-388);<br>• conflicts between attestations become undetectable by any consumer.<br>**Then** ask the Principal to confirm that reading of D-397, and note the TC-9 row 1 wording |
| F-2 | MAJOR | discovery §5.2 step 6, §5.3, PD-2; plan §4, §8 step 11 | **PD-2 (i) is not a purely additive factory.**<br>• **What `AuthorityAnswer` lacks:** fields for the deciding organ, the capacity (`organ:<id>`), the sitting, the decision day and the rule fingerprint. `citation` is one concatenated string, `ruleRef (policyVersion)`.<br>• **So "Authorised carries … the organ (capacity)" means either:** new constructor properties (the published shape changes), or reusing `positionRef` for the organ (an overloaded dimension). **The documents choose neither.**<br>• **§5.3's claim:** S-4 maps the answer "exactly as `PushedPartAuthority` does". That class needs, separately: the organ ref, the capacity, the provision and its version, the decision date (`evaluatedFor`), the rule fingerprint and the sitting ref. **The proposed answer carries none of these**, so S-4 would have to parse strings or make a second C-1 call. | `PublishedLanguage/AuthorityAnswer.php` (constructor and `authorised()`); `FunctionalOfficeAuthorityCheck.php:124-125`; `Push/PushedPartAuthority.php` `evidenceOf`; the `AuthorityEvidence::of` and `AuthorityBasis::of` signatures; `RuleCitation` | **Name the exact fields `authorisedByPart` adds:** organ ref, sitting ref, decision day, rule ref and version separately, and the rule fingerprint.<br>• Restate (i) as "extend the type with N nullable properties".<br>• Do not reuse `positionRef`.<br>• Check the result against `PushedPartAuthority::evidenceOf` |
| F-3 | MINOR | discovery P-3; plan I-3; §7 reasons | **P-3 is inaccurate.** `asKnownNow` returns only `Closed` or `NotClosed`; `HistoryNotKept` comes only from `asKnownAt`. Neither request takes τ, so the `history-not-kept` reason and half of I-3 are unreachable | `KnowledgeBoundaryQuery.php:45-52` vs `:56-60` | correct P-3; drop `history-not-kept` from the C-1 and C-2 vocabulary, or state that it is unreachable |
| F-4 | MINOR | discovery PD-3; §2 table | **PD-3 omits D-300**, the entry that most directly governs it: only worked-out or asserted competence is a basis, and a gap or a contradiction never authorises (fail-closed). The editor check cites D-300 for its NotAuthorised mapping.<br>**Support for option (a):** D-202 (2) ("gap declared (with D-181's effect…)"), Membership's `AuthorityOutcome::Undetermined` and the `AuthorityVerdict` docblock.<br>D-300 does not settle the label, so this is still a genuine decision | D-300; `FunctionalOfficeAuthorityCheck.php` docblock line 31; D-202 (2) | add D-300 and D-202 (2) to PD-3 and the traceability line; (a) still stands |
| F-5 | MINOR | plan §6 vs §8, §13 | **Not every invariant has a test, although acceptance requires one each.** I-6 (no fingerprint computation, no reference-date comparison) and I-10 (a read changes no fact) have no step in §8 and no row in §9 | plan §6, §8, §9, §13 | **Add tests:**<br>• for I-6, a reference date later than d still authorises;<br>• for I-10, a store spy or a row count before and after a call, beyond the boundary close.<br>**Or** drop "each one has a test" |
| F-6 | MINOR | discovery §5.1, PD-5 (a); plan I-9 | **Is the minutes evidence exposed?**<br>• `SittingRef` carries `evidenceRef` (the minutes) next to `ref` and `date`.<br>• PD-5 (a) exposes the "sitting ref" but excludes procedure evidence.<br>• The I-9 reflection guard checks property names only, so it would not catch an evidence string inside a sitting field | `Domain/Organisational/SittingRef.php` | state whether the answer carries `SittingRef::ref` only, or also its date and evidence, and test it |
| F-7 | MINOR | discovery §5.2, §6; plan §4 | **The request types are not specified, and they decide what must be published.**<br>• C-2 takes a Governance `Day` (Domain), and probably `ResolutionId` and `PartId`.<br>• Under A-3, any S-4 or S-5 caller that imports those types, or the Application classes, must be listed in `published-language.json`. **Listing Governance Domain types there would leak the domain.**<br>• PD-6 (b) defers the listing, but not this design choice | `tests/Architecture/Support/ArchitectureRatchet.php:201`; the baseline lists no Governance type | fix the signatures now (primitive string or int for r, p and the day ordinal, or published value types); list exactly what S-4 and S-5 must publish |
| F-8 | MINOR | discovery §7 rows 1–2; plan §7 | **Different reasons for the same condition:** C-1 says `no-such-resolution-part`, C-2 says `no-such-attestation`. Rows 2 and 6 give no C-1 reason string. Both are leak-safe | discovery §7 | use one reason, or document the mapping; fill in the missing C-1 reasons |
| F-9 | MINOR | discovery §5.2 step 2 | **An unstated departure from precedent.** In `FunctionalOfficeAuthorityCheck`, an unknown cited resolution or part gives **Unknown** (`basis-not-established`); C-2 gives **NotAuthorised**. This is defensible: the citation is caller-supplied and the knowledge is complete once the boundary is closed (G-Q1 (d)). | `FunctionalOfficeAuthorityCheck.php:96-104` | add one sentence of rationale |
| F-10 | MINOR | plan I-10 source; discovery D-358 row | **Two citations are stretched.**<br>• I-10 cites D-202 (8), which is about corrections and challenges not rewriting history, not about reads having no side effects.<br>• D-358 is summarised as "every answer is explainable with its citation", but D-358 concerns terms storing their basis | D-202; D-358 | cite D-202 (6)/(7) and D-216 (1) for I-10; summarise D-358 accurately, or drop it |
| F-11 | MINOR | discovery §1, §2; PD-7 | **PD-7 is already settled on the record.** The S-2a-1 plan §21 says "G-2 is independent", and that plan was ACCEPTED by D-400 (1). D-396 lists G-2 as a separately authorised slice | S-2a-1 plan §21; D-396; D-400 (1) | turn PD-7 into a citation (D-396, D-400 (1)), not a decision request |
| F-12 | MINOR | discovery §4.2, §5.2 step 4, PD-4 | **The business meaning of d is never defined.** It could be the execution day, the recording day, or Membership's `AuthorityRequest::at` (D-12: "the decision date the authority is evaluated for"). **Also missing:** who converts a civil date into a Governance `Day` before PL-13 P3 | `Membership/…/Ports/AuthorityRequest.php` docblock (`at`); TC-9 row 5 | add the meaning of d to PD-4 |
| F-13 | OBSERVATION | plan §8 step 14; discovery §7 rows 6–7 | **The PostgreSQL step is feasible but needs care.**<br>• **Row 7, not row 6:** under production wiring, asking with O = B while A is routed throws `NotTheRoutedOrganisation` (see `PostgresFunctionalOfficeAuthorityTest::test_another_organisation_is_refused`).<br>• **How to prove row 6:** route to B (`$this->contexts[self::B]`) and ask with B's own id for A's (r, p).<br>• **An extra guard the report does not mention:** `findResolution` also filters by `organisation_id` in SQL (`PostgresGovernanceStore.php:90`) | that test file lines 36-40, 162-166 | spell out both cases in step 14 |
| F-14 | OBSERVATION | discovery §5.3, §8 | **A downstream constraint is not recorded.** Membership's `AuthorityRequest` refuses `partRef` for any act that is not pushed ("Only the pushed acts name their Resolution part"), and has no fields for P, fP, V or fV. **S-4 must extend `AuthorityRequest` and relax that invariant before C-2's request shape can be carried** | `AuthorityRequest.php` constructor | record it as an S-4 contract item (handed on, not built), and check C-2's shape against the consumer port |
| F-15 | OBSERVATION | plan §10 "No wiring"; P-1 | **"No wiring" is true only in a narrow sense.** The new classes' ports are already bound, so the container can build them at once (`PostgresFunctionalOfficeAuthorityTest` uses `app->make(FunctionalOfficeAuthorityCheck::class)`). Harmless, but worth stating precisely | `GovernanceOrganisationalServiceProvider.php:28-37` | reword to "no new binding; resolvable through existing port bindings" |
| F-16 | OBSERVATION | discovery §4.2, PD-4 | **The lifecycle wording differs from the proposal.**<br>• TC-7 calls the G-4 lifecycle "used once, at execution", but C-2 answers Authorised indefinitely for any d ≥ `effectiveOn`.<br>• Re-execution is limited only by Membership's add-only refusal (TC-3).<br>• This is consistent with D-397 and D-399, but it is a business consequence | technical contract TC-7 | mention it in PD-4's consequences |

## 3. Claims checked with no finding
- **Repository state:**
  - head `92fac7951`; S-2a-1 merged `18da41b08` (D-402);
  - 13 tracked files modified by other sessions;
  - the `nrna1-gov-s2a1` worktree and branch exist;
  - next free numbers D-403 and PBDIGIT-414.
- **Decision summaries match the register:** D-148, D-167, D-181, D-202, D-216 (1), D-355, D-357, D-366, D-383 … D-392, D-396 … D-402.
- **The P-facts:**
  - **P-1, P-2:** the editor check's shape and the published answer's fields; `authorised()` requires a tenure and a position.
  - **P-4:** `isAuthorising()` is true only for worked-out or asserted (`CompetenceEvaluation.php:71`).
  - **P-5:** `findResolution` is the only read port.
  - **P-6:** the routed adapters throw `NotTheRoutedOrganisation`.
  - **P-7, P-8:** `RegisterAttestation` (six fields, `fromPart` null cases); the fields of `Part` and `Resolution`.
  - **P-9:** no persistence or use of corrections outside the domain.
  - **P-10:** no publication or visibility concept.
  - **P-11, P-12:** no `record-attested-membership` act; only `InterimRoleAuthority` and `PushedPartAuthority` implement the port; `PushedPartAuthority` uses the organ as actor and `organ:<id>` as capacity, and re-evaluates nothing.
  - **P-13:** no Governance type in the baseline, and no external import.
  - **P-14:** the three PostgreSQL tests exist.
  - **P-15:** PBDIGIT-413 concerns the command fingerprint.
- **Test feasibility:**
  - **A malformed stored part can be built in a unit test** (plan steps 6 and 12). `reconstitute` does not re-check, and the reconstitution guard scans `app/` only. `FunctionalOfficeAuthorityCheckTest` already calls `reconstitute`, and `InMemoryGovernanceStore` keys resolutions by organisation and id.
  - **The PostgreSQL "held head" technique exists** in `PostgresGovernanceKnowledgeTest` and `PostgresFunctionalOfficeAuthorityTest`.
  - **An additive `AuthorityAnswer` factory breaks no existing test:** no test reflects on its shape.
- **Scope is within D-396.** It excludes S-2b, S-3, S-4, S-5, G-2, PBDIGIT-413, withdrawal and supersession (D-399), and fingerprint recomputation (D-398). No migration, port, binding or route.
- **DDD semantics:** consistent with D-355, D-387 and D-384. The importer is not an input; nothing creates or defaults authority (D-167); nothing selects silently, apart from the D-397 interpretation in F-1.
- **Answer semantics:** Unknown, NotAuthorised and exceptions are consistent with D-357 (fail-closed), D-216 (1) and G-Q1 (d).
- **No personal data:** the recorder, the recording authority and the procedure evidence are excluded (subject to F-6).

## 4. Could not verify
- **Not checkable yet:** the ratchet and reconstitution-guard compliance of classes that do not exist (no tests were run), and the A-2 Application constraints.
- **Not read:** the content of the decision brief `2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md`, and developer guides 17, 18, 20 and 22.
- **Not settled:** whether a register decision governs *when* types enter the published-language baseline (PD-6). None was found, but the whole register was not searched.
- **Not attempted:** whether the PostgreSQL harness runs in this environment.

## 5. Reviewer status
**A same-model-family AI reviewer (Claude). Not a human or external review, and not acceptance.**
