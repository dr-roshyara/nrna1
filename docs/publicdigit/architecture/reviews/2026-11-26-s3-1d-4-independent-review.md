# S3-1d-4 (ParticipationRuleAsAt, K-7): independent review

**Date:** 2026-11-26 · **Reviewer:** a fresh, read-only AI subagent of the same model family (Claude) as the implementer, commissioned by Session A on the Principal's instruction. Session A (the implementer) did not review its own work: the commission asked Session A to review "as independent", which a self-review cannot be (G-34 = A); Session A stated this before commissioning. **Not a human or external review; not Principal acceptance.** · **Commit reviewed:** `3659a0785` · **Verdict:** **PRINCIPAL DECISION REQUIRED** (no blocking code defect; GQ-3's meaning under D-357 must be decided)

The report below is the reviewer's text, verbatim. It contains no personal paths. Session A verified its central quotation of GQ-3 (blueprint `2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md:313`) before saving.

---

## 1. Executive assessment

- **The code matches the K-7 rule.**
  - Within a closed knowledge boundary, K-7 returns the D-161 platform default with its D-168 label.
  - When the boundary is not closed, it refuses and gives no rule at all (GQ-2).
  - It reads only through the accepted S3-1d-1 boundary query, and its Domain classes are pure.
- **Every reported test count reproduced:** unit 5 and 265, PostgreSQL 4 and 69, Architecture 399 with the same 4 failures.
- **The open issue is GQ-3.**
  - **Literal wording:** "T-1, AuthorityCheck and K-7 at one τ read one and the same `governanceClosedThrough`". The implementation does not satisfy this, and cannot under D-357 together with the accepted S3-1d-1 design (each question closes the boundary to its own moment).
  - **What the revised test proves:** a weaker property. AuthorityCheck and K-7 close on the same head table, and boundaries read one after another do not go backwards.
  - **What it does not prove:** that queries "at one τ" share one boundary value.
  - **Who is at fault:** neither the implementation nor the original assertion. The requirement is ambiguous after D-357.
  - **Consequence:** plan §6 ("GQ-3 … proven on PostgreSQL") is not met in its literal sense, so the Principal must say which reading of GQ-3 applies.
- **Smaller problems:**
  - the test class docblock still claims the property that was disproved;
  - one of the two GQ-3 assertions (non-decreasing boundaries) cannot tell a correct implementation from a wrong one;
  - the refusal shape differs from `AuthorityAnswer`'s verdict convention;
  - `StandingRequirement` mixes two different concepts;
  - a few documentation statements are stale.

**Conclusion: PRINCIPAL DECISION REQUIRED.**

## 2. Scope and limitations

- **Reviewed:** the commit, its 4 code files, 2 test files, the guide, the evidence folder, and the authoritative sources listed in the commission.
- **Ran:** see §12.
- **Not done:**
  - no new mutants;
  - no deptrac (the evidence says it does not analyse Governance; I did not check this);
  - I could not verify the Principal's go for S3-1d-4 (see F8).
- **Shared working tree:** other sessions have uncommitted changes, including `tests/Architecture/MembershipDecisionCreationTest.php`. My Architecture run therefore covers the working tree, not exactly `3659a0785`. None of the S3-1d-4 paths differ from the commit (`git diff 3659a0785 HEAD` and `git status` are empty for them).

## 3. Commit and files reviewed

- **Commit:** `3659a07856fe8e4d28da50b8cda6f8923418d27f`. Parent: `b2dbb6f6ebf35ef1a5fdccc1d89b0c31000e68f4`. 16 files, +631 lines, nothing deleted.
- **Later commits:** 5 docs-only commits up to HEAD; none touches these paths.
- **Code:**
  - `app/Contexts/Governance/Domain/Organisational/ParticipationRule.php` (35 lines)
  - `app/Contexts/Governance/Domain/Organisational/StandingRequirement.php` (17)
  - `app/Contexts/Governance/Application/Organisational/ParticipationRuleAsAt.php` (37)
  - `app/Contexts/Governance/Application/Organisational/PublishedLanguage/ParticipationRuleAnswer.php` (47)
- **Tests:**
  - `tests/Unit/Contexts/Governance/Application/Organisational/ParticipationRuleAsAtTest.php` (5 tests)
  - `tests/Feature/Contexts/Governance/Organisational/PostgresParticipationRuleTest.php` (4 tests)
- **Docs:** `developer_guide/governance/20_s3_1d_4_participation_rule_as_at.md`, plus one row in `00_index.md`.
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-26-s3-1d-4/` (files 01–06, `README.md`, `SHA256SUMS`). **`sha256sum -c`: all 7 OK (verified by me).**
- **Not changed by the commit:** the plan, CONTEXT, the register and DEVELOPMENT-STATUS (the README §G.2 acknowledges this).

## 4. Authoritative source matrix

| Requirement | Source | Expected | Implementation | Test evidence | Conclusion |
|---|---|---|---|---|---|
| Rule content | D-161 | Good standing (in force, not suspended) may write in forums and receive newsletters; lapsed and suspended members may still read the forums they belong to | `ParticipationRule::platformDefault()`: newsletters and posting = `InForceAndNotSuspended`; reading = `Belonging` | Unit `test_the_platform_default_rule_is_d161_unchanged`; PostgreSQL first test | Conforms (see F6 on how it is modelled) |
| Overridable and labelled | D-168 | Labelled "platform default (D-161)"; a written rule may override it | label `'platform default (D-161)'`; no written rules (S3-2) | Unit and PostgreSQL assert the label | Conforms |
| Placement only, no new policy | D-347 | K-7 built in Governance S3-1d on the same boundary; rule unchanged | Application service in Governance; rule unchanged | — | Conforms; no invented policy found |
| Contract | M-TDD-01 rev 4 :64; D-210 | The written rule, else the labelled D-161 default; no answer → refused | `ParticipationRuleAnswer` answered / refused | Unit and PostgreSQL | Conforms. The source calls the standing `InForceUnrestricted`; the code uses `in-force-and-not-suspended` (F6) |
| One boundary, close then read | D-216 (1); G-Q1 (a)(b) | Uses the per-organisation `governanceClosedThrough`; close, then read | `KnowledgeBoundaryQuery::asKnownNow` (S3-1d-1) | PostgreSQL busy-head tests | Conforms |
| Beyond the boundary → refused, never the default | G-Q1 (c)(d); GQ-2 | Refused; never "no rule" or the default | `refused(closedThrough, state)`; all rule fields null | Unit GQ-2 and never-closed tests; PostgreSQL busy-head test; mutant M1 | Conforms |
| GQ-3 | Blueprint §8 :313; IR-R1C-01-R2 §3.3 | "T-1, AuthorityCheck and K-7 at one τ read one and the same `governanceClosedThrough`" | Each call closes on its own; no shared-τ path | First assertion of equal values **failed** (evidence 01); revised test proves a shared head and non-decreasing boundaries | **Not met literally; ambiguous after D-357** (F1) |
| τ = the query moment | D-357 (Q-S3D-2 A) | Answers only as known now | `asKnownNow` only; no τ parameter | Reflection unit test | Conforms |
| Day from the caller | Plan §8a Q-S3D-3 / D-356 | S3-1d answers for a given `Day` | `Day` echoed in the answer; does not change it | Unit and PostgreSQL assert `day = 25` | Conforms; the day is provenance only (F10) |
| No consumer changed, no migration, no new Architecture failure | Plan §6 | — | None changed or added | Architecture 399 / 4 (same as before) | Conforms |
| Branch | D-357 Q-S3D-6 | `election-flow-updated` | Yes | — | Conforms |

## 5. Domain review

- **`ParticipationRule`:**
  - final, readonly, one private constructor, one factory, no framework imports;
  - the label matches D-168 exactly;
  - `source = 'platform-default-d161'` is an identifier the code introduces; it is harmless and not a policy;
  - no invented rule: D-347 is respected and nothing about non-members is added.
- **`StandingRequirement`:**
  - **Is it justified?** Yes. It lets Governance state what each act requires without reading Membership (D-161 / CR-02: Membership returns facts; the consumer applies them).
  - **But it mixes two concepts (F6):**
    - `InForceAndNotSuspended` is a membership standing;
    - `Belonging` is a scope relation, not a standing.
  - **Asymmetry:**
    - reading carries the belonging condition;
    - posting and receiving newsletters carry only the standing;
    - yet the baseline coherence review defines posting = belonging ∧ `InForceUnrestricted` and the audience = belonging in scope ∧ `InForceUnrestricted`.
    - Policy is unchanged; the risk is that a consumer misreads `toPost`.
  - **Vocabulary:** the code uses `in-force-and-not-suspended`, not the accepted term `InForceUnrestricted` (M-TDD-01 §7 item 3).

## 6. Application and Published Language review

- **Placement and dependencies:**
  - the Application service depends on the S3-1d-1 `KnowledgeBoundaryQuery` and the Domain only;
  - autowired, with no new binding;
  - the purity guard `GovernanceOrganisationalPurityTest` passed in my Architecture run.
  - The Published Language class imports Domain `ParticipationRule` in its `answered()` factory, but its public fields are all scalars. `AuthorityAnswer` imports no Domain types.
  - The plan §5 guard "the Published Language contains no Governance internals" does not exist as a test (I found none).
- **Refusal versus answer:**
  - A refusal sets `reason`; all rule fields stay null; `isAnswered()` is `reason === null`.
  - A refusal can never carry default values, so it cannot directly be read as the default.
  - **But there is no explicit verdict, unlike `AuthorityAnswer` (S3-1d-2's `AuthorityVerdict`) (F5).** A consumer that reads `toPost` without checking `isAnswered()` gets `null`. Whether that is safe depends on the consumer.
- **Completeness:**
  - Provenance: source and label. Day: echoed. Boundary: `closedThrough` in both cases.
  - Like `AuthorityAnswer`, it does not return the query moment (`requestedAt`).
  - The docblock and guide list `history-not-kept` as a refusal reason, but `forOrganisation` cannot return it (it uses `asKnownNow` only) (F7).
- **The `day` parameter:** it does not change the answer and is not checked against anything. It records which day the rule was given for and prepares for S3-2's dated written rules. The plan §8a approves it. The blueprint's K-7 signature is `ParticipationRuleAsAt(τ)`, which D-357 effectively replaces with "now" (F10).
- **Another organisation:** surfaces as a `NotTheRoutedOrganisation` exception, not a `refused` answer. This follows the AuthorityCheck convention; consumers must treat the exception as a refusal.

## 7. Knowledge boundary review

- **GQ-1 / GQ-2 use is correct:** close, then read once per call, with no cache. Anything other than `Closed` → refused.
- **Fail-safe paths:**
  - a busy head (NOWAIT) → the stored value, which is below the request moment → refused;
  - a clock regression → no advance → refused;
  - never closed (`null`) → refused, with `closedThrough` null.
- **Races:**
  - `requestedAt` is read before closing (S3-1d-1), so after a close at t ≥ requestedAt nothing earlier can still be recorded.
  - Answering the default needs no further read, so there is no read-after-boundary race.
  - When S3-2 adds stored rules, the later read must happen after the boundary commit (G-Q1 (b)). The docblock says this is where it would go.
- **No unsafe assumption found.**

## 8. GQ-3 assessment

- **The exact wording:**
  - Blueprint §8 :313 (accepted by D-216 (4) as a build gate): "**T-1, AuthorityCheck and K-7 at one τ read one and the same `governanceClosedThrough`**".
  - IR-R1C-01-R2 §3.3: "use the same per-organisation `governanceClosedThrough` at a given τ".
  - Origin, IR-R1C-01-R1 §3.4: queries "must use the same per-organisation `governanceClosedThrough`", with proof cases to show it.
  - G-Q1 (a), blueprint :98: "Every Governance query evaluated 'as known at τ' uses the same per-organisation `governanceClosedThrough`".
- **Two readings:**
  - **(M) one common mechanism:** a single per-organisation boundary, not one per query. G-Q1 (a) and R1 §3.4 read most naturally this way.
  - **(S) one shared value:** queries asked "at one τ" report the same `closedThrough`. GQ-3's "at one τ … one and the same" reads naturally this way.
- **Why (S) cannot hold today:**
  - All three sources predate D-357, when τ was a parameter.
  - Under D-357, τ is each query's own moment, and S3-1d-1 (accepted, D-359) closes once per question with no cache.
  - So two calls never share a τ, and (S) is unsatisfiable for separate calls.
  - S3-1d-1's own docblock (`KnowledgeBoundaryQuery.php:12-13`) and guide 17 :22 claim that asking "together at one τ" reads one boundary. That claim was already overstated, and the first S3-1d-4 PostgreSQL run disproved it (evidence 01: `1795697279294887` vs `1795697279284533`).
- **Whether the implementation satisfies GQ-3:** reading (M), yes. Reading (S), no; it would need a shared-boundary capability. T-1 is not built, so GQ-3's T-1 part is open under either reading.
- **The revised test** (`test_gq3_authority_check_and_k7_read_one_per_organisation_boundary`):
  - **Part (a)** (both refuse while the head is held) is real evidence for (M). It shows both queries close on `gov_decision_log_heads` at question time; a cached or separately stored boundary would not refuse. It locks the whole table, so it cannot tell "the same row" from "another row in the same table" (low risk in a per-organisation database).
  - **Part (b)** (first ≤ middle ≤ last) cannot tell right from wrong: separate per-query boundaries driven by the database clock would pass too. It restates S3-1d-1's `max` / regression guard. It also does not check that the middle AuthorityCheck answer was read at a closed boundary.
  - **Name:** fine for (M); the `gq3_` prefix implies GQ-3 is proven.
  - **Method docblock (:88-95):** accurate and candid.
  - **Class docblock (:22-23):** still says AuthorityCheck and K-7 "asked together at one moment report the same boundary". **That is false and risks false confidence (F2).**
  - **Commit subject, README §F and guide §GQ-3:** honest ("proven only as one head plus monotonic boundaries").
- **Who is at fault:**
  - not the original assertion: it was a faithful test of reading (S), and failing was the right outcome;
  - not the implementation: it follows D-357 and S3-1d-1;
  - the requirement: GQ-3's wording was not reconciled with D-357. The plan §6 criterion "GQ-3 proven on PostgreSQL" is therefore not met in its literal sense.
- **Is it a genuine dependency for Newsletter R1? Yes, but not exactly as the implementer framed it.**
  - M-TDD-01 rev 4 §7 (accepted, D-210) lists the AuthorityCheck under "One send = one τ".
  - The blueprint §5.1 (D-216) runs the AuthorityCheck at send time (step 2), *before* "fix one τ" (step 3), and asks K-4, T-2 and K-7 `ParticipationRuleAsAt(τ)` at that τ.
  - The firmer dependency is therefore K-7 at the send's τ, alongside Organisation's K-4 at τ (D-73 one τ per cross-context operation). K-7 has no τ input, and D-357 refuses an earlier τ.
  - D-357 also says "consumers store the answer they act on", which may already accept this trade-off.
  - In practice there is no effect while K-7 can only return the constant default (until S3-2).
  - Whether the AuthorityCheck must share the τ is ambiguous between the two accepted sources.
  - This is a genuine R1 design question for the Principal. I propose no fix.

## 9. PostgreSQL test assessment

- **Closed-boundary test:** asserts every field of the answer plus a non-null boundary. Meaningful.
- **GQ-2 busy-head test:**
  - a first call makes sure the head row exists;
  - a second connection holds `FOR UPDATE`, so the closer's NOWAIT gets 55P03 and falls back to the stored value, which is below the request moment → `boundary-not-closed`;
  - the intended condition is created (the test passed in my run);
  - it asserts `source` is null; it does not assert `closedThrough` on the refusal (minor).
- **GQ-3 test:** see §8.
- **Isolation test:** organisation B while routed to A → `NotTheRoutedOrganisation`. Meaningful as a wiring check that K-7 goes through `RoutedOrganisationConnection`; it exercises the Platform guard, not K-7 logic.
- **Production wiring:** resolved through the container (`GovernanceOrganisationalServiceProvider` → `RoutedGovernanceKnowledge` → `PostgresGovernanceKnowledge` → `GovernanceDecisionLogCloser`). `OrganisationContext` is set by the test, not by request routing (same as earlier suites).
- **Cleanup:**
  - the holder transaction is rolled back in `finally`, then disconnected and its config cleared;
  - the base `tearDown` releases contexts and disconnects all connections;
  - this is adequate.
- **Determinism:** the busy-head tests are deterministic. The monotonic assertion depends on the database clock, guarded by the closer.
- **Could the suite pass with a broken contract?**
  - Breaking the refusal, label, standings, day or routing would be caught.
  - The (S) property is not tested, and part (b) would pass for separate boundaries.
- **Result:** 4 passed, 12 assertions, 1 deprecation (verified by me).

## 10. Unit and mutation-test assessment

- **The five unit tests:**
  - they check the rule exactly, the answer fields, the boundary passed through, one knowledge call per question, the GQ-2 refusal (reason, boundary, all rule fields null), the never-closed case, and the input signature (by reflection);
  - by inspection they would catch: dropping the boundary in a refusal, changing the reason, swapping `toRead` with another act, or `isAnswered()` always true.
  - Swapping `toPost` and `toReceiveNewsletters` is an equivalent mutant (same value).
- **Mutant M1 (GQ-2 refusal removed):**
  - **Evidence 06 is a 3-line excerpt:** two failing test names and a totals line. There is no mutant diff, no command, and no checksum record of the revert.
  - **Establishes:** the unit tests detect removal of the refusal guard (supported by committed evidence, partially).
  - **Does not establish:**
    - whether the PostgreSQL tests detect it;
    - whether any other mutant is detected (labels, standings, reason, the boundary in a refusal);
    - anything about GQ-3.
  - No mutation tool was run (the README says so).

## 11. Test-first evidence assessment

| Claim | Classification |
|---|---|
| Unit RED 5/5 before the code | **Reported only:** output not kept, and tests and code share one commit |
| Unit GREEN 5/5 | **Verified by me** |
| PostgreSQL tests written after the code | Self-declared. They are integration tests, not TDD; the README is candid about this |
| First PostgreSQL run: the GQ-3 equal-value assertion failed | **Supported by committed evidence** (evidence 01, checksum OK). It was a failing assertion against existing code, not a RED of missing code. The original test source is not kept (only its name and line 89) |

## 12. Architecture and regression assessment

**What I ran:**
- **S3-1d-4 unit tests:** 5 passed, 26 assertions.
- **Governance Organisational unit folders** (`tests/Unit/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational`): **265 OK**, 962 assertions, matching evidence 04.
  - The whole `tests/Unit/Contexts/Governance` folder gives 13 errors under `--no-configuration`, in non-Organisational, framework-dependent tests (`tests/TestCase.php`). This is unrelated; evidence 04 covers only the Organisational folders.
- **S3-1d-4 PostgreSQL**, throwaway harness with the pinned image: 4 OK.
- **`--testsuite GovernancePostgres`**, same harness: **69 OK**, 340 assertions, 1 deprecation.
- **Architecture suite:** **399 tests, 4 failures**, the same four:
  - `Election\ElectionLifecycleStateConsistencyTest`
  - `ElectionStateMachineConsistencyTest`
  - `GovernanceRuntime\ConstitutionalBoundaryTest`
  - `Phase_C25_SovereigntyLeakagePreventionTest`
  - The Governance purity guard passed.

**Evidence that the 4 failures predate this commit:**
- `3659a0785` touches none of those test files or their subjects (Election, controllers).
- The identical four failures appear in committed evidence from before this commit:
  - `docs/publicdigit/governance/evidence/2026-11-23-s3-1d-1/09-architecture.txt` (395 tests, 4 failures);
  - `docs/publicdigit/governance/evidence/2026-11-23-s3-1d-2-correction/14-d361-architecture.txt`;
  - `docs/publicdigit/architecture/evidence/2026-11-13-architecture-ratchet/06-…` and `10-…`;
  - they are tracked in `docs/publicdigit/backlog/PBDIGIT-358-four-baseline-election-architecture-failures.md`.
- **Pre-existing: supported by committed evidence.**

**Architecture:**
- the Domain is pure and dependencies point inward;
- no reads of other contexts' tables;
- consistent with S3-1d-1 and S3-1d-2, apart from the missing verdict (F5);
- no unnecessary complexity.

## 13. Evidence classification of reported results

| Reported | Classification |
|---|---|
| 5 unit | Verified by me |
| 265 Governance unit | Verified by me (Organisational folders) |
| 4 PostgreSQL | Verified by me |
| 69 Governance PostgreSQL | Verified by me |
| 399 Architecture, 4 failures, all pre-existing | Verified by me (count and identities); pre-existence supported by committed evidence |
| Mutant M1 caught by 2 unit tests | Partially supported by committed evidence (an excerpt only); not re-run |
| Unit RED 5/5 | Reported only |
| Principal's go for S3-1d-4 (2026-11-26) | Reported only; not in the register; contradicted by the committed `.claude/CONTEXT-publicdigit.md:22` and plan §9 :139 ("not authorised"), both possibly stale |

## 14. Findings table

| ID | Severity | Evidence | Source | Impact | Recommended action | Principal? |
|---|---|---|---|---|---|---|
| F1 | **MAJOR** | `PostgresParticipationRuleTest.php:88-117`; evidence 01; `KnowledgeBoundaryQuery.php:12-13` | Blueprint §8 :313 GQ-3; IR-R1C-01-R2 §3.3; G-Q1 (a); D-357; plan §6 | GQ-3 is proven only as a shared mechanism, not as a shared value at one τ. The plan's acceptance criterion is not met literally. T-1's part is open | Principal states which reading of GQ-3 applies under D-357. If (M): record it and accept the current proof as partial (T-1 pending). If (S): it becomes a separate design item; no fix here | **Yes** |
| F2 | MINOR | `PostgresParticipationRuleTest.php:22-23`; also outside this commit: `KnowledgeBoundaryQuery.php:12-13`, guide 17 :22 | Evidence 01 | Docblocks claim a disproved property: false confidence | Correct the wording in a later authorised slice | No |
| F3 | MINOR | `PostgresParticipationRuleTest.php:98-102` | GQ-3 | The monotonic assertion cannot distinguish right from wrong and is presented as GQ-3 proof | Label it as an S3-1d-1 property, or drop it from the GQ-3 claim | No |
| F4 | OBSERVATION (decision input) | M-TDD-01 §7 vs blueprint §5.1 steps 2-6 | D-73, D-210, D-216, D-357 | Newsletter R1: K-7 (and possibly AuthorityCheck) at the send's τ cannot be asked under D-357. No practical effect until S3-2 | Raise as an R1 design question, together with F1 | **Yes** (with F1) |
| F5 | MINOR | `ParticipationRuleAnswer.php:18-46` vs `AuthorityAnswer.php:18-46` | Plan §4 S1 (one Published Language for three answers) | A refusal is marked only by `reason` / null fields; no verdict, unlike S3-1d-2 | Consider an explicit verdict before the first consumer | No |
| F6 | MINOR | `StandingRequirement.php:13-17`; `ParticipationRule.php:30-32` | D-161; M-TDD-01 §7 item 3 (`InForceUnrestricted`); baseline coherence review §2B | Two concepts in one enum; reading carries belonging, posting and newsletters do not; vocabulary differs from the accepted term | Document in the Published Language that belonging/scope is applied by the consumer for every act; align naming | No (steward) |
| F7 | MINOR | Guide 20 :3 ("not committed") and :28; `ParticipationRuleAnswer.php:15` | D-357 | Stale status; `history-not-kept` cannot occur | Correct the documentation | No |
| F8 | OBSERVATION | README header and §G.2; `.claude/CONTEXT-publicdigit.md:22`; plan :139; DEVELOPMENT-STATUS :153 | EP-01; plan status line ("each needs its own go") | The authorisation is not recorded; records are not synchronised | Record the go, and acceptance if given, in the register; update the plan, CONTEXT and status | **Yes** (record) |
| F9 | OBSERVATION | Evidence 06; README §D | — | Mutation and RED evidence is thin | Keep the full mutant output and diff in future slices | No |
| F10 | OBSERVATION | `ParticipationRuleAsAt.php:29-35` | Plan §8a; blueprint §5.1 `ParticipationRuleAsAt(τ)` | `day` is provenance only; it does not change the answer | None now; it matters with S3-2 | No |

No BLOCKING defect in the code.

## 15. Acceptance recommendation

**PRINCIPAL DECISION REQUIRED.**
- The K-7 rule, the GQ-2 refusal, boundary use, layering and regression conform, and the results reproduce.
- Acceptance against plan §6 depends on the Principal settling what GQ-3 requires under D-357 (F1, with F4).
- If reading (M) is confirmed, I would rate the increment READY WITH NON-BLOCKING NOTES (F2, F3, F5–F7, F9, F10), with GQ-3's T-1 part open until S3-1d-3.

## 16. Principal decisions required

1. **GQ-3 under D-357:**
   - (M) one per-organisation mechanism, which the current proof partly covers (T-1 pending); or
   - (S) one shared boundary value for a set of answers, which would need a capability that does not exist yet.
2. **Newsletter R1 one-τ (F4):** which Governance answers, if any, must share the send's τ, given the difference between M-TDD-01 §7 and blueprint §5.1, and D-357's "consumers store the answer".
3. **Record the S3-1d-4 go**, and the acceptance decision if given (F8).

## 17. Remediation recommendations (no design proposed)

- Correct the overclaiming docblocks (F2), including the earlier S3-1d-1 text, in an authorised documentation or code-comment slice.
- Relabel or remove the monotonic assertion as GQ-3 evidence (F3). Make the GQ-3 test name and docblock match the reading the Principal decides.
- Before the first consumer: decide whether `ParticipationRuleAnswer` carries an explicit verdict (F5), and document the belonging/standing split and the `InForceUnrestricted` vocabulary (F6).
- Fix guide 20's status line and the unreachable `history-not-kept` mention (F7). Synchronise the plan, CONTEXT, register and DEVELOPMENT-STATUS (F8).
- Keep the full mutant diff, command and output in future evidence (F9).
