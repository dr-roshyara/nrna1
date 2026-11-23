# Independent review: Governance S3-1d-2, AuthorityCheck for the functional offices (commit `90bc00b43`)

> **Record note (Session A, 2026-11-23).**
> - **Reviewer:** a fresh Claude subagent of the same model family as the implementer (not a human or external review), commissioned at the Principal's request ("start a fresh subagent as independent reviewer for S3-1d-2"). It was read-only.
> - **Text:** everything between the two rules is the reviewer's report **verbatim**, recovered from the subagent hand-back.
> - **One redaction:** the reviewer's scratch directory path is replaced by `<scratch>` (marked `[path redacted]`). Nothing else is edited, added or removed.
> - **Saved at the Principal's request** ("yes save the report"). Session A's addendum after the second rule is not the reviewer's.

---

NOT_READY

Note on the reviewer: this is an independent read-only review by an AI model from the same model family as the implementer. It is not a human review and not an external one. I changed no repository file, and `git status` shows the same pre-existing modifications as at the start. My scratch files are under `<scratch>/rev31d2/` [path redacted].

## What I inspected
- The full diff of 90bc00b43 (40 files): Domain (Basis, StoredTenure, Position), Application (FunctionalAct, FunctionalOfficeAuthorityCheck, Ports/FunctionalOffices, PublishedLanguage/AuthorityAnswer and AuthorityVerdict), migration 400400, PostgresGovernanceStore (writePosition, officesFor, positionFrom), GovernanceRecordDecoder::tenureBasis, RoutedGovernanceStore, the service provider.
- All new and changed tests, guide 18, the evidence folder, and the plan, backlog and CONTEXT changes.
- Context code: KnowledgeBoundaryQuery, KnowledgeBoundary and KnowledgeState (S3-1d-1), BasisResolver, BasisInput, StartTenureHandler, Resolution::part, CompetenceEvaluation, the 400100 DDL for gov_tenures, deptrac.yaml, GovernanceOrganisationalPurityTest.
- Decisions: D-58, D-60, D-145, D-148, D-150, D-159, D-167, D-202, D-300, D-352, D-357, D-358, D-359; thin slice §6.2 and §7; blueprint G-Q1; plan §3 item 2, §4, §5, §8a.

## What I did not
- I did not run the Architecture suite; I relied on its evidence file.
- I did not re-run the mutants.
- I did not examine every earlier Governance PostgreSQL test.
- I did not review the uncommitted working-tree changes.
- I wrote no PostgreSQL probe of my own. My edge-case probes ran against the in-memory double only.

## Facts (commands and results)
- **New unit tests:** `phpunit FunctionalOfficeAuthorityCheckTest.php` gives OK (12 tests, 33 assertions). `phpunit PositionTest.php` gives OK (20 tests).
- **Governance Organisational unit tests:** Application 116 + Domain 110 + Infrastructure 24 = 250, all OK. This matches evidence file 12. Running the whole `tests/Unit/Contexts/Governance` directory without configuration gives 13 errors, all in legacy GeoUnit tests that need Laravel; none are in Organisational.
- **Isolated PostgreSQL harness** (postgres:15, pinned digest), `--testsuite GovernancePostgres`: OK, 63 tests, 317 assertions, 1 deprecation (the known PDO MySQL constant). This matches evidence file 13.
- **deptrac** (cache file in scratch): 0 violations, 0 errors. But deptrac.yaml has no Governance layers. Its paths cover Contestation, Adjudication, Election and Shared only, so "deptrac 0" says nothing about Governance. The guard that actually applies is GovernanceOrganisationalPurityTest plus GovernanceReconstitutionGuardTest: OK (13 tests).
- **Layer imports:** grep finds no Illuminate, DB or Laravel import in Governance/Domain/Organisational or Application/Organisational.
- **Evidence integrity:** `sha256sum -c SHA256SUMS` passes for all 16 files. No home path or e-mail address appears in the evidence (paths are shown as `<repo>`). The RED files show missing classes and methods and binding failures, which is consistent with RED before GREEN. The files carry no timestamps, and everything is in one commit, so the order cannot be proven from git.
- **Probes** (scratch ProbeTest.php, in-memory double; each line is input → answer):
  - (a) a term with no stored basis plus a registrar-record term in two offices of the same series → Authorised.
  - (b) a gap-competence term plus a term with no basis → Unknown(basis-not-established).
  - (c) a cited part that is missing from the resolution → Unknown.
  - (d) office abolished on day 30 → Authorised on day 25, NotAuthorised on days 30 and 31.
  - (e) a designate-editor part (series "bulletin") cited as the basis of a forum-moderator term → **Authorised, worked-out**.
  - (f) a part effective on day 50 cited for a term from day 20 → **Authorised on day 25**.
  - (g) a pre-migration term with no basis, then a re-recorded term for the same person in the same non-exclusive office → **Unknown(basis-not-established)**.

## Findings

**F1. MAJOR: the editor's unit scope is not checked (silent deviation from D-58, D-352 and plan §3 item 2)**
- **Where:** FunctionalAct.php:37-40 and 54-58. PostgresGovernanceStore::officesFor (diff lines 526-533) filters on kind and seriesRef only. Thin slice §6.2 says: "editor tenure for that series **and scope**". D-58 and D-352 say "for the series and scope". Plan §3 item 2 says: "the scope matches: the series and unit, or the forum". Plan §5 lists "wrong series or scope → NotAuthorised" and marks it [x].
- **Evidence:** `PositionKind::newsletterEditor(seriesRef, unitScope)` stores a unit, but `sendNewsletter(series)` takes no unit, and `isCoveredBy` ignores `unitScope`. No test covers the unit scope. Guide 18 does not mention the narrowing, and no decision records it.
- **Impact:** if one series has editor offices with different unit scopes, an editor scoped to one unit is Authorised for any send of that series. That is a wrong Authorised under D-58 and D-352. The plan's done checklist overstates what was built.
- **Recommendation:** the Principal decides one of two things:
  - add the unit scope to the act, and to the match and the test; or
  - record a decision that a series identifies its scope, and correct plan §5.
- Either way, the deviation must be recorded, per EP-01 ("never silently change direction").

**F2. MAJOR (or backlog, by the Principal's decision): AuthorityCheck does not relate the cited part to the term**
- **Where:** FunctionalOfficeAuthorityCheck.php:150-167 checks only that the part exists and that its competence `isAuthorising()`.
- **Evidence:** probes (e) and (f).
  - A part designating an editor for one series can be cited for a moderator term, and the answer is Authorised.
  - A part that takes effect after the day d is also Authorised.
- **Context:** D-300 excludes "action-type matching" (option B). The part's effective date, and which office or person the part designates, are arguably different questions. D-202(5) requires effective dates. The weakness comes from the pre-existing write path (BasisResolver.php:26-42 accepts any authorising part). This slice states that it "verifies" the basis, but it repeats the same weakness.
- **Impact:** the answer's citation can name a decision that did not appoint this person to this office on day d. That is a wrong Authorised, with an explanation that looks plausible.
- **Recommendation:** the Principal decides whether the effective-date check and the part-to-office linkage count as action-type matching under D-300.
  - If they do not: fail closed in AuthorityCheck (`part.effectiveOn > d` → Unknown or NotAuthorised) and add tests.
  - If they do: record that, and open a backlog item for the write path.

**F3. MINOR: a person with several terms in one office is judged on the first term found**
- **Where:** Position.php:164-174 (`termHeldBy` returns the first match).
- **Evidence:** probe (g) gives Unknown, even though a valid re-recorded term exists.
- **Impact:** this fails safe (Unknown, never a wrong yes). But guide 18's administrator note says pre-migration terms "answer Unknown until they are recorded again". Recording them again does not help in a non-exclusive office unless the old term is ended first. In an exclusive office the new term cannot overlap the old one.
- **Recommendation:** either evaluate every term of the actor in the office, or correct the administrator note to "end the old term, then record a new one with its basis".

**F4. MINOR: the plan said a pure domain service; the evaluation is in an Application service**
- Plan §4 S2 and §5 say "GREEN: domain service, application service". The rules are evaluated in FunctionalOfficeAuthorityCheck (Application). There is no domain service.
- The layering stays clean, so this is a plan-versus-code mismatch, not a layer breach.
- **Recommendation:** record it in the plan, or move the rule.

**F5. MINOR: the deptrac evidence does not cover Governance**
- Evidence file 15 and the plan's Architecture line cite "deptrac 0", but deptrac.yaml does not analyse app/Contexts/Governance.
- The real protection is the purity and guard tests, which pass.
- **Recommendation:** say so in the evidence README, or add Governance layers to deptrac (backlog).

**F6. MINOR: the boundary is read before the data, and later commits can be visible**
- `closedThrough` is read first (S3-1d-1 design). The offices and resolutions are read afterwards, outside any snapshot, so the answer may reflect commits made after `closedThrough`.
- This is consistent with D-357 ("current knowledge only"), but `closedThrough` is not a strict upper bound on what the answer used.
- **Recommendation:** document this in AuthorityAnswer and guide 18, or read both in one REPEATABLE READ snapshot later.

**F7. MINOR: persistence details**
- **(a) PASS.** The basis is written only on INSERT. `ON CONFLICT (organisation_id, position_id, seq)` updates only `ended_on` (PostgresGovernanceStore diff lines 543-549). Tenures are reloaded `ORDER BY seq` and kept in insertion order. The version compare-and-set (`claim`) runs before the tenure writes. So a stored basis is never lost or changed. Pre-migration rows stay NULL when new terms are added to the same office.
- **(b) The CHECK constraint** (migration lines 24-35) is correct for the three shapes. It allows `rule-effect` on a tenure, which no command can create; this is harmless because it maps to Unknown. It does not tie `basis_reference` to `resolution_id || '/' || part_id`; the decoder ignores the reference for resolution parts, so a drifted reference is invisible. The migration also does not enforce NOT NULL for new rows, which is acceptable under D-358.
- **(c) Decoder:** an unknown kind raises InconsistentStoredRecord, and ids containing "/" round-trip (PostgreSQL test). PASS.
- **(d) Migration:** forward-only, the same as 400200; development and test only per D-288. PASS.

**F8. MINOR: documentation and code hygiene**
- Position.php:159: the `@return list<PersonRef>` docblock of `holdersAt` now sits above `termHeldBy`'s docblock, so `holdersAt` has lost its documentation.
- `termHeldBy` repeats the logic of `effectiveEnd` inline instead of calling it. It behaves the same today, but the two can drift apart.
- The reason strings are lower-kebab (`boundary-not-closed`); the blueprint says `BOUNDARY_NOT_CLOSED`. This is cosmetic, and the consumer mapping must know it.
- When the organ is not found, the check gives NotAuthorised rather than Unknown (Check.php:125-128). The foreign key makes this unreachable on PostgreSQL. PASS with that note.

**F9. PASS: architecture and Published Language**
- Domain and Application are free of framework code.
- `FunctionalOffices` is an Application-owned read port, implemented only through the routed store (provider binding to RoutedGovernanceStore, which delegates per organisation; the cross-organisation refusal is tested).
- No table of another context is touched.
- Placing a query port on the store class is acceptable: it reads and returns aggregates. Because it returns full `Position` aggregates, the domain can read other holders' terms, but the answer exposes none of them.
- AuthorityAnswer carries only scalars: the actor's own tenure and position refs, the competence kind, the citation, the resolution and part refs, and the boundary. It contains no internal types and no other person's identity. PASS.

**F10. PASS: core rules**
- Beyond the boundary the answer is Unknown, the knowledge port is called once, and nothing is evaluated.
- No term → NotAuthorised(no-valid-term). A term outside its dates, an ended committee (D-145) and an abolished office are all NotAuthorised.
- A gap or contradiction → NotAuthorised(competence-not-established) (D-300).
- No basis, an unknown resolution, a missing part, or a rule effect → Unknown (D-357, D-358).
- A registrar record → Authorised as "recorded-from-evidence" with its evidence reference (D-148, D-358).
- When offices disagree, Unknown wins over NotAuthorised and Authorised wins over both. Moderators are matched directly only.
- No software role is consulted.
- An observation, not a defect of this slice: a registrar-record basis is accepted for StartTenure at any time, not only at bootstrap (BasisResolver.php:28-29). So, with D-358, a registrar can create an "Authorised" editor from evidence. That is consistent with D-148 and D-358 as written, but D-60 ("decided at a sitting") is only as strong as that write path. Worth a governance note.

**F11. Tests: what is NOT covered**
- Unit scope (F1).
- The part's effective date and the part-to-office relation (F2).
- Several terms or offices for one actor (F3).
- Abolition, specifically; only a committee's end is tested.
- The PartNotFound path.
- A PostgreSQL test that the basis stays unchanged after `endTenure` rewrites the row, and the mixed pre-migration / new-term rewrite.
- The `asserted` competence kind through PostgreSQL; the tests use `worked-out` only.
- The CHECK test passed in RED for the wrong reason; the evidence README says so honestly.

## Conclusions
- **Facts:** the code is cleanly layered, the tests and the PostgreSQL suite pass (63 OK), the evidence checksums verify, and the D-358 storage is sound: a basis is never lost or rewritten.
- **Assessment:**
  - The slice drops the editor's unit-scope condition, which D-58, D-352, thin slice §6.2 and the approved plan all require, without recording the deviation (F1).
  - Its "verification" of a resolution-part basis can Authorise from a part that does not concern this office, or is not yet effective on day d (F2).
  - Both are paths to a wrong Authorised. Because no consumer is wired and the scope is development and test, neither is an operational risk today, but F1 must be decided or recorded before the slice is accepted.
  - F3 to F8 can be handled as notes or backlog items.
- **Recommendation (not a decision):**
  - Resolve F1 by a Principal decision plus a test.
  - Decide whether F2 is in scope or goes to backlog.
  - Correct the administrator note (F3) and the deptrac claim (F5).
- Acceptance is the Principal's.

---

## Addendum (Session A, not the reviewer), 2026-11-23
- **Status:** S3-1d-2 is **not accepted**. Findings F1 and F2 await the Principal's decision; nothing has been changed since the review.
- **Session A acknowledges:**
  - **F1:** the unit-scope condition of the approved plan was dropped without recording it. That was a silent deviation (EP-01), and plan §5's "[x]" overstated what was built.
  - **F5:** "deptrac 0" was reported for Governance although deptrac.yaml does not analyse Governance; the applicable guards are the purity and reconstitution tests.
