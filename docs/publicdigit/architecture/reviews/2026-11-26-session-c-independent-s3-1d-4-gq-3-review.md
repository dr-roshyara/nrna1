# Session C: independent review of S3-1d-4 (ParticipationRuleAsAt, K-7) and GQ-3

| | |
|---|---|
| **Date / reviewer** | 2026-11-26 · Claude (Opus 5.5), Session C. Read-only. Session C did not implement S3-1d-4. **Same model family as the implementer and as the first reviewer: this is not a human or external review, and it is not acceptance.** |
| **Commit reviewed** | `3659a0785`. No Governance source or test file has changed since then (`git diff 3659a0785 HEAD` over `app/Contexts/Governance` and the Governance tests: empty). |
| **Relation to earlier work** | A first independent review already exists (`2026-11-26-s3-1d-4-independent-review.md`, verdict PRINCIPAL DECISION REQUIRED, findings F1 … F10). The Principal decided on it: D-366 (how GQ-3 is read), D-367 (the Newsletter R1 temporal contract) and D-368 (S3-1d-4 accepted for development and test). **This review neither reopens nor reinterprets those decisions.** It checks the implementation against them and reports what the first review did not cover. |
| **Verdict** | **ACCEPTABLE WITH NON-BLOCKING FINDINGS** |
| **Decides nothing** | It changes no record, no code and no test, and it authorises nothing. |

## 1. Executive verdict

**ACCEPTABLE WITH NON-BLOCKING FINDINGS.**

- **Behaviour.** K-7 does what its contract says:
  - Inside a closed knowledge boundary, it answers with the D-161 platform default, labelled as the default (D-168).
  - Outside the boundary, it refuses and returns no rule at all (GQ-2).
  - It reads only through the one per-organisation boundary mechanism, and asks it once per question (D-216 (1), D-357).
- **GQ-3 under D-366.** The implementation conforms. Every query uses the one per-organisation `governanceClosedThrough`, closing it and then reading it. Each answer carries the boundary value it was read at. Nothing in the code promises equal values across separate calls. The evidence D-366 names, the shared-head refusal, exists and can tell the right behaviour from a wrong one (§6).
- **What is stale.** Some wording in documentation and tests still claims the stronger property. That is the known F2/F3/F7 follow-up under D-368, and guide 20 adds one more stale line (S-5).
- **New, non-blocking.** Four points the first review did not raise. They do not affect the development-and-test acceptance, but they **must be settled before the first consumer (Newsletter R1)**:
  - **S-1:** none of Governance's answer types is on the published-language allow list that A-3 enforces, so any consumer that imports them breaks the ratchet;
  - **S-2:** K-7 and AuthorityCheck refuse to run inside an open transaction, and so does Membership's boundary read. That shapes how the send's "one transaction" snapshot can be built;
  - **S-3:** a send is refused while any Governance recording holds the head. Newsletter R1 needs a stated retry behaviour;
  - **S-4:** one closer path turns any insert error into a silent refusal.
- **No Principal decision is needed now.** S-1 will need a Principal act when the first consumer slice is planned (precedent: the 2026-11-13 ruling that publishes `MemberId`), but not before.

## 2. Review scope and sources

**In scope:** the S3-1d-4 code, its tests and its evidence; the boundary mechanism it depends on (S3-1d-1 and the S3-1c closer), only as far as K-7's behaviour depends on it; D-357, D-366, D-367, D-368; the K-7 contract; Newsletter R1 implications only.

**Not in scope:** T-1 (S3-1d-3, not built); AuthorityCheck beyond its shared use of the boundary; Communication or Newsletter implementation; other contexts.

| Kind | Source (verified by reading) |
|---|---|
| Code | `app/Contexts/Governance/Application/Organisational/ParticipationRuleAsAt.php`; `…/PublishedLanguage/ParticipationRuleAnswer.php`; `app/Contexts/Governance/Domain/Organisational/ParticipationRule.php`, `StandingRequirement.php` |
| Dependencies | `KnowledgeBoundaryQuery.php`, `KnowledgeBoundary.php`, `KnowledgeState.php`, `BoundaryReading.php`, `Ports/GovernanceKnowledge.php`; `Infrastructure/Organisational/PostgresGovernanceKnowledge.php`, `RoutedGovernanceKnowledge.php`, `GovernanceDecisionLogCloser.php`, `GovernanceOrganisationalServiceProvider.php`; `PublishedLanguage/AuthorityAnswer.php`, `AuthorityVerdict.php` |
| Tests | `tests/Unit/Contexts/Governance/Application/Organisational/ParticipationRuleAsAtTest.php` (5); `tests/Feature/Contexts/Governance/Organisational/PostgresParticipationRuleTest.php` (4); test names in `PostgresGovernanceKnowledgeTest.php` and `PostgresDecisionLogTest.php` |
| Enforcement | `tests/Architecture/ArchitectureRatchetTest.php` (header: A-3 "each type named explicitly; Principal ruling 2026-11-13"); `tests/Architecture/baselines/published-language.json` |
| Evidence | `docs/publicdigit/governance/evidence/2026-11-26-s3-1d-4/` (README and files 01 … 06; **`sha256sum -c SHA256SUMS`: all 7 OK**) |
| Decisions | register (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`): D-73, D-161, D-168, D-216, D-347, D-357, D-366, D-367, D-368 |
| Contracts | blueprint rev 4 (`2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md`) :187, :205, :311–313; M-TDD-01 rev 3 (doc rev 2, `…-docrev2.md`) :64 (K-7), §7 (:163–192), :235, :268; plan `docs/plans/20261123-0904-…` §3 item 4, §5 S8, §6 |

**Executed by this review:** only the 5 database-free unit tests: `vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/…/ParticipationRuleAsAtTest.php` → **OK (5 tests, 26 assertions)**.

**Not executed:** the PostgreSQL tests, which need the isolated Docker harness. For those this review relies on the checksummed outputs. The first review reports reproducing them; this review has not.

## 3. The accepted contract

| # | Requirement | Source |
|---|---|---|
| K7-1 | K-7 answers "the organisation's written rule, else D-161 labelled 'platform default (D-161)'"; **no answer → refused** | M-TDD-01 :64; D-168 |
| K7-2 | D-161 content: in force and not suspended → may write in forums and receive newsletters; lapsed and suspended → may still read the forums they belong to | D-161 |
| K7-3 | Written rules cannot be recorded until S3-2, so the default is the only answer; **the rule is unchanged** | D-347; plan §5 S8 |
| K7-4 | Close, then read **the one per-organisation `governanceClosedThrough`**; beyond it, refused | D-216 (1); GQ-2 (:312) |
| K7-5 | τ is the query moment only; an earlier knowledge state is refused, never guessed | D-357 (Q-S3D-2 = A) |
| K7-6 | GQ-3 = every Governance query uses the one per-organisation boundary mechanism, close then read; **identical values across separate calls are not required**; the evidence is the shared-head refusal; the non-decreasing assertion is not GQ-3 evidence; the T-1 part is open | D-366 |
| K7-7 | Newsletter R1: AuthorityCheck re-checked at send time and stored; K-4 and K-7 at the send's one τ; the snapshot records the answers and their temporal basis; while no written rule can be recorded, K-7 as known now is its answer at any τ; **no shared-τ API, combined query, cache or rule-history mechanism is designed or authorised** | D-367 |
| K7-8 | Accepted for development and test; F5 and F6 due before the first consumer; F2, F3 and F7 in a later follow-up | D-368 |

## 4. Findings with evidence

### 4.1 Contract compliance (question A)

| Req. | Observed (file:line) | Result |
|---|---|---|
| K7-1, K7-3 | `ParticipationRuleAsAt.php:35` always answers `ParticipationRule::platformDefault()` when closed; `ParticipationRule.php:28-29` source `platform-default-d161`, label `platform default (D-161)` | conforms |
| K7-2 | `ParticipationRule.php:30-32`: newsletters and posting `InForceAndNotSuspended`, reading `Belonging` | conforms to D-161's content. The vocabulary differs from M-TDD-01 §7's `InForceUnrestricted` (that is F6, already recorded) |
| K7-4 | `ParticipationRuleAsAt.php:30-33` → `KnowledgeBoundaryQuery::asKnownNow` → the bound `RoutedGovernanceKnowledge` (`GovernanceOrganisationalServiceProvider.php:35`) → `GovernanceDecisionLogCloser` | conforms: the same port, binding and head as AuthorityCheck (`FunctionalOfficeAuthorityCheck.php:53`) |
| K7-5 | the only inputs are `TenantId` and `Day` (`ParticipationRuleAsAt.php:28`); there is no τ input; `asKnownAt` is not used | conforms. `day` is provenance only (F10) |

### 4.2 Temporal boundary (question B)

- **What a closed answer means.** `KnowledgeBoundaryQuery.php:30` answers only when `closedThrough ≥ requestedAt`. `requestedAt` is the database clock, read in its own statement **before** the close (`PostgresGovernanceKnowledge.php:28`). A recording at or before the boundary is refused by the store. So a closed answer reflects everything that could still be recorded up to the question's own moment, and no more. This is D-357's "as known now". *(Verified in the code. Store-side refusal: test name `test_a_recording_at_or_before_the_boundary_is_refused_and_nothing_is_written`.)*
- **No common τ is promised.** Each call closes on its own. Each answer reports its own `closedThrough` (`ParticipationRuleAnswer.php:22`; `AuthorityAnswer.php:79`). There is no shared-boundary parameter, no cache (the unit test asserts exactly one boundary read per question, `ParticipationRuleAsAtTest.php:77`), and no combined query. **The implementation promises no more than D-366 and D-367 allow.**
- **The stronger claim survives only in prose:**
  - `KnowledgeBoundaryQuery.php:12-13` ("asked together at one τ read one boundary (GQ-3)");
  - `PostgresParticipationRuleTest.php:22-23` ("report the same boundary").
  - These are F2, deferred under D-368. They do not affect behaviour, but a future implementer could take them as a guarantee.

### 4.3 Fail-closed behaviour (question C)

| Case | Path | Outcome | Evidence |
|---|---|---|---|
| busy head (a recording is in progress) | closer NOWAIT → 55P03 → last committed value (`GovernanceDecisionLogCloser.php:61-68`), which is older than `requestedAt` | K-7 **refused** `boundary-not-closed` | PostgreSQL `test_gq2_a_busy_boundary_is_refused_never_the_default` (evidence 02, 03) |
| clock regression | no advance (`…Closer.php:54-57`), logged | refused | unit (`BoundaryReading(1000, 999)`); PostgreSQL at port level: `test_t1_5_ii_…` |
| never closed (null) | `covers()` false | refused, `closedThrough` null | unit `test_a_never_closed_boundary_is_refused` |
| another organisation | `RoutedOrganisationConnection` | `NotTheRoutedOrganisation` exception: no answer | PostgreSQL `test_another_organisation_is_refused` |
| called inside an open transaction | `PostgresGovernanceKnowledge.php:25-27` | `LogicException`: no answer | port level, `test_the_question_is_never_asked_inside_an_open_transaction`; **not tested through K-7** (see S-2) |
| database error while inserting the head | `…Closer.php:43-44` catches **any** `QueryException` and returns the committed value | refused (fail-closed), **with no log** | code reading only (see S-4) |
| other database errors | re-thrown (`…Closer.php:62-64`) | exception: no answer | code reading |

**Every path either refuses or throws. None yields the default from incomplete knowledge.** The mutant M1, which removes the refusal, is caught by 2 tests (evidence 06). No refusal rule beyond the accepted ones was found or is proposed.

### 4.4 Architecture (question D)

- **Domain purity.** `ParticipationRule.php` and `StandingRequirement.php` have no imports. The ratchet's A-1 check ran in the Architecture suite (evidence 05: 399 tests, only the 4 known failures, all in legacy Election and runtime code).
- **Application and Domain.** The Application class orchestrates (read the boundary, decide), and the Domain class holds the rule. It uses no facade and no Eloquent.
- **Persistence.** K-7 reads no table. The boundary is read through its port, with the adapter in Infrastructure. There is no access to another context's persistence.
- **Scope.** The commit touches 4 source files, 2 test files, the guide, the index and the evidence. There is no migration, no provider change (K-7 is autowired) and no consumer change. The ratchet baseline is unchanged.
- **Published-language boundary.** There is a gap; see **S-1**.

### 4.5 Test discrimination (question E)

| Test | Wrong implementation it catches | Wrong implementation it misses |
|---|---|---|
| unit: answered at the boundary | a wrong label or source; a wrong requirement for any act; `closedThrough` taken from `requestedAt`; caching (the exact call count of 1) | — |
| unit: refused beyond the boundary / never closed | answering by default when the boundary isn't covered (M1 proves this); refusing but still filling in the rule fields | — |
| unit: reflection on the inputs | a τ or "as at" parameter added against D-357 | — |
| PostgreSQL: busy boundary | a refusal that works with fakes but not on the real lock path | — |
| PostgreSQL GQ-3, held-head part | K-7 or AuthorityCheck **not** reading the shared head (a separate mechanism, a cache, or no boundary at all): it would answer while the head is held | which head row: `SELECT 1 FROM gov_decision_log_heads FOR UPDATE` (`:66`, `:107`) has no `WHERE`. In a per-organisation database the table holds only that organisation's row, so in practice the point is moot (**inference**; nit S-6) |
| PostgreSQL GQ-3, non-decreasing part (`:100`) | in practice nothing: the closer never lets the boundary go backwards | — (D-366: **not** GQ-3 evidence; F3) |

**Conclusion:** the tests that carry the accepted contract can tell right from wrong. The one weak assertion is already disowned by D-366.

## 5. GQ-3 / D-366 conformance

| D-366 element | Implementation | Conforms |
|---|---|---|
| one per-organisation `governanceClosedThrough`, close then read, for every Governance query | AuthorityCheck and K-7 both go through `KnowledgeBoundaryQuery::asKnownNow` → one bound port → one closer → one head (§4.1) | **yes** (T-1 open by definition) |
| identical values across separate calls not required | none are claimed in code; each answer carries its own value | **yes** |
| evidence = shared-head refusal | `PostgresParticipationRuleTest.php:103-115` | **yes** (and it discriminates, §4.5) |
| the non-decreasing assertion is not GQ-3 evidence | still sits inside the GQ-3 test, introduced as "what holds, and is proven here" (`:91-92`, `:100`) | labelling only; F3, deferred (D-368) |
| GQ-3's T-1 part open | T-1 not built | **yes** |

**Mechanism versus values, as the commission asked.**
- The **mechanism** is common and proven.
- **Values** are not shared across separate invocations, and they need not be.
- The accepted contract (D-366) requires **the mechanism only**. The implementation provides exactly that.

## 6. Architecture and test verification: what the first review did not raise

### S-1. The Governance answers are not on the published-language list (verified; before the first consumer)

- **Rule.** A-3 lets one context import another's types only if each type is named in `tests/Architecture/baselines/published-language.json` ("each type named explicitly; Principal ruling 2026-11-13", ratchet header :21-22). The rule applies across all of `app/` and in every layer, consumer adapters in Infrastructure included.
- **Observed.** The list holds no Governance type at all. The namespace `…\PublishedLanguage\` is a naming convention; the ratchet does not read it.
- **What a consumer must import.** Communication's (or Deliberation's) call would need at least:
  - `ParticipationRuleAsAt` (a `final` Application class, not an interface);
  - `ParticipationRuleAnswer`;
  - `Governance\Domain\Organisational\Day` (a **Domain** type in the call's signature);
  - for the editor check, `FunctionalOfficeAuthorityCheck`, `AuthorityAnswer`, `AuthorityVerdict`, `FunctionalAct`, `PersonRef`, `UnitRef`.
- **The factory leaks a Domain type.** `ParticipationRuleAnswer::answered(int, int, ParticipationRule)` puts a Domain type in a published factory. A consumer's test double would have to import Governance Domain to build an answer.
- **Why it matters.** The first consumer slice will either fail the ratchet or need new allow-list entries. The precedent (`MemberId`) shows that publishing a type is a Principal act. The choice of which types to publish shapes the Governance → Communication contract: whether to publish the query classes or let the consumer own a port, and whether to keep `Day` and the factory's Domain type out of the published surface.
- **Classification:** verification gap and integration readiness. **Non-blocking for S3-1d-4's development-and-test acceptance. Blocking for the first consumer.** It belongs with F5 and F6 (also "before the first consumer", D-368). The same gap applies to AuthorityCheck (S3-1d-2).

### S-2. The "one transaction" snapshot must be built after the queries (verified precondition; consequence inferred)

- **Observed.** Governance's boundary read throws inside an open transaction (`PostgresGovernanceKnowledge.php:25-27`; `…Closer.php:36-38`). So does Membership's ledger closer (`LedgerClockCloser.php:45`).
- **Consequence.** M-TDD-01 §7, delivery protocol row 3, says the snapshot is "frozen at one τ in one transaction". It can only be built in this order:
  1. ask AuthorityCheck, K-7 and K-4, each outside any transaction;
  2. then write the snapshot, the stored answers and their `closedThrough` and τ values in one transaction.

  Calling either query inside the send transaction fails. It fails closed, but as an exception, not as a refusal.
- **Why it matters.** This is an order the R1 design has to state. It is compatible with D-367, which only requires the snapshot to record the answers and their temporal basis.
- **Classification:** non-blocking; an integration constraint for the Newsletter R1 plan. K-7 has no test of its own for this (the port has one), and that is acceptable.

### S-3. A refusal under contention means "try again" (verified mechanism; operational inference)

- **Observed.** While any Governance recording holds the head (an appointment, a resolution, a term ending), K-7 and AuthorityCheck refuse with `boundary-not-closed` (§4.3). The blueprint (:187) and M-TDD-01 (:268) say "refused → no send".
- **Why it matters.** Today K-7's answer is the same everywhere (D-367), so a contention refusal protects nothing for K-7 now; it is forward compatibility for S3-2 written rules. Still, in a real party organisation, an officer recording an appointment while the editor presses "send" will block the send.
- **What R1 must define.** Whether `boundary-not-closed` is transient (retry automatically, or tell the editor to try again in a moment) or final. It must never be a partial send.
- **Classification:** non-blocking; a Newsletter R1 design and administrator-guidance item. It is not a Principal decision: "never partial, refused → no send" is already accepted, and retrying is not a new rule.

### S-4. A closer error path is silent (verified; outside S3-1d-4, recorded because K-7 depends on it)

- **Observed.** `GovernanceDecisionLogCloser.php:43-44` catches **every** `QueryException` on the head insert, not only the lock timeout, and returns the committed value. The comment says it is meant for a concurrent first commit.
- **Effect.** It is safe: the answer is refused, never wrong. But an unrelated database fault, such as a permissions or schema problem, appears as a permanent `boundary-not-closed` with no log entry.
- **Classification:** non-blocking observation (S3-1c code). It does not justify changing that code in this review.

### S-5. Guide 20 is stale against D-367 (documentation)

- `developer_guide/governance/20_s3_1d_4_participation_rule_as_at.md:43` still says Newsletter R1 may need "a shared-boundary API … a design question … not decided here". D-367 has since decided that **no** shared-τ API is designed or authorised, and that K-7 as known now is its answer at any τ while no written rule can be recorded.
- Line 41 also still lists "boundaries never go backwards" as proven GQ-3 evidence, which D-366 says it is not.
- **Classification:** documentation. Fold into the F2/F3/F7 follow-up.

### S-6, S-7. Nits

- **S-6:** the held-head lock in the PostgreSQL tests has no `WHERE` (§4.5).
- **S-7:** a refused `ParticipationRuleAnswer` drops the `day` that was asked (`ParticipationRuleAnswer.php:40`), so a stored refusal does not say which day it was for. Consider this together with F5 (an explicit refusal verdict).

### Agreement with the first review

- **Confirmed by this review's own reading:** F2, F3, F5, F6, F7 and F10.
- **F1 and F4:** resolved by D-366 and D-367.
- **F8:** the records are now reconciled (plan :140, `CONTEXT-publicdigit.md`, DEVELOPMENT-STATUS).
- **F9 still holds:** there is no RED output from before the code, and only one mutant.

## 7. Newsletter R1 implications only

- **What K-7 gives Newsletter R1 under D-367: enough.**
  - It provides a labelled rule answer and the boundary it was read at, which together are the temporal basis the snapshot must record.
  - While no written rule can be recorded, the answer as known now is valid at the send's τ (D-367).
  - It refuses rather than guessing, which matches "any source incomplete → no send".
  - **No shared-τ mechanism is needed for R1**, and none should be built (D-367).
- **What R1 still has to settle, before or inside its own plan (not authorised here):**
  1. **S-1:** publish the Governance answer types, or have the consumer own a port. This needs a Principal act on the allow list.
  2. **F5, F6:** an explicit refusal verdict, and the standing vocabulary aligned with `InForceUnrestricted` and with Membership's C1/C2 facts.
  3. **S-2:** the order: queries outside the transaction, then one snapshot transaction.
  4. **S-3:** how a `boundary-not-closed` refusal at send time is handled (retry or a message), and what the administrator is told.
  5. **The D-367 constraint stays in force:** S3-2 must not make written rules recordable until K-7 can satisfy the send's temporal contract.
- **Nothing here authorises S3-2, Newsletter R1 or any consumer.**

## 8. Findings by severity and evidence

| ID | Severity | Evidence | Summary | When |
|---|---|---|---|---|
| S-1 | non-blocking (integration gap) | verified (`published-language.json`; ratchet :21-22) | Governance answer types not on the A-3 allow list; a Domain `Day` and a Domain-typed factory sit on the published surface | before the first consumer; a Principal act on the list |
| S-2 | non-blocking (integration constraint) | verified precondition; inferred consequence | queries refuse inside an open transaction, so the snapshot is written after the queries | Newsletter R1 plan |
| S-3 | non-blocking (operational) | verified mechanism; inferred impact | a send is refused while a Governance recording is in flight; retry behaviour must be defined | Newsletter R1 plan and administrator guidance |
| S-4 | observation | verified (S3-1c code) | closer insert path swallows every query error silently (fail-closed, no log) | none required now |
| S-5 | documentation | verified | guide 20 :41, :43 stale against D-366 and D-367 | with the F2/F3/F7 follow-up |
| S-6 | nit | verified; impact inferred as moot | the held-head lock in the tests has no `WHERE` | optional |
| S-7 | nit | verified | a refused answer drops `day` | with F5 |
| F2, F3, F5, F6, F7, F9, F10 | as recorded in D-368 | re-verified | unchanged | as D-368 says |

**No verified defect in behaviour. No material finding.**

## 9. Principal decision required

**None now.** D-366 is applied as recorded and does not need reopening.

**S-1 is a later decision, not one for today.** When the first consumer slice (Newsletter R1) is planned, the Principal will be asked which Governance types may be imported by other contexts. In plain language: which parts of Governance's answers other parts of the platform may rely on directly.

## 10. Conclusion

S3-1d-4 does what its accepted contract says, conforms to D-366, and promises no shared τ beyond what D-366 and D-367 allow. Its failure paths refuse or throw, and never return the default from incomplete knowledge. Its key tests can tell right from wrong.

The development-and-test acceptance in D-368 is supported. The open items are all "before the first consumer":
- F5 and F6 (already recorded);
- S-1, S-2 and S-3 (new);
- the documentation follow-up, which now includes S-5.

**Verdict: ACCEPTABLE WITH NON-BLOCKING FINDINGS.**
