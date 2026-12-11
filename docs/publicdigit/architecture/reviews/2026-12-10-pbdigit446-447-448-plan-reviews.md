# Independent reviews of C-1 Rev 2.4.2, G-1 Rev 1 and O-1 Rev 1 (summary record)

## C-1 plan Rev 2.4.2 (PBDIGIT-446) — focused review: REVISE (text-only) → Rev 2.4.3
- **C1P242-1 (medium):** the F10 denylist was exact but not complete. Dozens of clock, file, network, output and environment functions in the approved extensions were unlisted. Option (i), an exact Domain function allowlist, is the only form that fails closed — put to the Principal as Q-C1-10.
- **C1P242-2 (medium):** language constructs bypassed F10 (shell backtick, `exit`, `echo`/`print`, inline HTML, superglobals).
- **C1P242-3 (medium):** callable references reached conditional or refused functions without their arguments.
- **C1P242-4 (medium):** more ways to construct a date — `*_from_format`, `createFromFormat` called on an instance, `extends DateTimeImmutable`.
- **C1P242-5 (medium):** F11 (6) flagged ordinary data arrays, contradicting F-P8.
- **C1P242-6 … 10:** a null held in a variable; timezone dependence; `strftime`; stale text; the Q-C1-9 row overstated the ruling; non-determinism (`shuffle`).
- **Rev 2.4.3:**
  - F10 rebuilt: an exact allowlist (Appendix A, 140 functions, all verified to exist in approved extensions — L6), date construction closed, constructs refused, callable references refused;
  - only `gmdate`, `gmmktime`, `checkdate` among the date functions;
  - F11 narrowed;
  - an explicit order of evaluation;
  - Q-C1-9 split; Q-C1-10.

## O-1 plan Rev 1 (PBDIGIT-448): ACCEPT WITH CONDITIONS → Rev 1.1
- **O1P-1 (major):** the application-clock fault cannot be caught by O-T7, because the databases share one cluster clock. It moves to O-T1, with a fixed fake clock; a PostgreSQL routing case is added.
- **O1P-2 (major):** the history read is the only tenant binding of the clock. Stated, made a stop condition, and O-T6 made concrete.
- **O1P-3:** O-T8 is a data change, not a RED.
- **O1P-4:** Q-O1-2 amends S-7 §8, the list is global, and publication would be partial. All six types are now recommended for listing.
- **O1P-5 … 9:** Q-O1-1 options; no-Domain-type test; the exact answer API; two test gaps; files named.

## G-1 plan Rev 1 (PBDIGIT-447): REVISE (text-only) → Rev 2
- **G1P-1/2 (major):** Session A's Q-G1-1 recommendation departed from D-548's approved shape (no unit argument) without saying so. Withdrawn; (b) is now the default. `UnitRef` is two UUIDs.
- **G1P-3/4/5:** G-1c was undefined; Q-G1-3's options overlap. A designate-editor part is itself a committee decision; a series-creation decision needs a new part type, so stop. Drafting must not reuse `sendNewsletter`.
- **G1P-6 (major):** Q-G1-4 is answerable now — R, by extending D-433 Q-6.
- **G1P-7 (major):** F6 includes the belonging/scope statement.
- **G1P-8 (major):** malformed input throws, per the precedent.
- **G1P-9 … 15:** the day contract; the allowlist (`ParticipationRuleAsAt` and its tests); `ParticipationVerdict` and `AuthorityBasisKind` listed; who lists (D-408); names; G-T5 scope; isolation.
- **Rev 2** applies all of them; the decisions are Q-G1-1 … Q-G1-7.

## Check of commit `90a8cdfda` (C-1 Rev 2.4.3, O-1 Rev 1.1, G-1 Rev 2): all VERIFIED WITH OBSERVATIONS
- **C-1:**
  - the 140-function allowlist was verified by probe;
  - CHK-1 (medium): the F10 (c) conditions were untested;
  - CHK-2 (medium): `mb_trim` needs PHP 8.4, but the floor is `^8.3`;
  - CHK-3 … 6: the L6 row, labels, the order of evaluation, hidden-state limits.
  - → **Rev 2.4.4**, ready for the C-1a GO.
- **O-1:** CHK-7 … 10, tidy-ups (six types in §4, `?int`, O-AC1, reclassify at the GO) → **Rev 1.2**, ready.
- **G-1:**
  - **CHK-11 (major):** G-1c cannot be built "without `isCoveredBy`". K-5's evaluation has no send-specific condition, so G-1c's answer equals K-5's today. The routes are (a1) a behaviour-preserving extraction, or (a2) the same evaluation under a second published name → Q-G1-3 re-posed, recommending (a)+(a2).
  - CHK-12: the root unit comes from `RootUnitIdentity::rootUnitId`.
  - CHK-13: the S-7 Q-12 row is cited.
  - → **Rev 2.1**, ready.
- **Disk:** the check hit the disk quota of the temporary folder again (`/tmp` 13 GB of 16 GB used); cleanup is the Principal's.

## Focused review of C-1 Rev 2.4.5 (`38c4af874`): REVISE (text-only) → Rev 2.4.6
- **Verified:** 139 functions (Appendix A = Appendix B), extensions and first PHP versions correct, nothing newer than 8.3, no clock/IO/env/output/random function; matrix counts correct.
- **C1P245-1 (high):** P3 and P8 still allowed `\DateTimeImmutable` in the Domain, contradicting F10 (b).
- **C1P245-2 (high):** a computed callable in a callback position escaped (`$f = 'exec'; array_map($f, $xs)`; `Closure::fromCallable`; callback-taking SPL classes).
- **C1P245-3:** Session A's Q-C1-11 (a) overclaimed "fails closed" — it bans naming, not holding.
- **C1P245-4:** the freeze silently assumed Q-C1-11 (a).
- **C1P245-5 … 9:** F8 note; stale text; F9's call forms; `is_subclass_of`/`is_a` autoloading and `get_class()`; L6 data table, §6 in the freeze, CE-8 label.
- **Rev 2.4.6:**
  - F10 (g): callable positions accept only closures, arrow functions, first-class callables or classified literals;
  - F10 (d): `fromCallable` and the callback-taking SPL classes;
  - F10 (h): the class-name-string conditions; CE-10;
  - the allowlist is now **138**;
  - the honest limit of (a) stated; the freeze made conditional on Q-C1-11.

## Focused review of O-1 Rev 1.3, G-1 Rev 2.2 and the cross-plan document (`38c4af874`)
- **O-1:** ACCEPT WITH CONDITIONS → Rev 1.4:
  - X-4: RED classes for O-T10/O-T11;
  - X-8: a zone not yet in effect; the validation sentence;
  - X-9: the Q-6 annotation;
  - X-10: §12.
- **G-1:** REVISE → Rev 2.3. **X-1 (major):** G-1a's direct import of `RootUnitIdentity` would break D-297's `GovernanceOrganisationalPurityTest`; now a Governance port with an Infrastructure adapter (Q-G1-8). Also:
  - X-2: `ParticipationRuleAnswer`'s primitive factories;
  - X-3: RED classes;
  - X-5: F3's name kept; the remainder goes to PBDIGIT-449;
  - X-6: infrastructure failures propagate;
  - X-7: R joins K-4.
- **Cross-plan document:** ACCEPT WITH CONDITIONS — X-1 echoed in Part D (fixed); X-11: the (y, m, d) conversion; X-12: two more M-1 worktrees outside `/tmp` added.

## Re-check of C-1 Rev 2.4.6, G-1 Rev 2.3, O-1 Rev 1.4: all VERIFIED WITH OBSERVATIONS
- **C-1:**
  - **RC-1 (high, a genuine bypass):** an allowlisted higher-order function used as a callable runs a data-named function (`array_map(array_map(...), ['exec'], …)`, confirmed on PHP).
  - **RC-2:** a spread argument at a callable position.
  - **RC-3 … 5:** freeze wording; Q-C1-9 wording; a literal `null`.
  - → **Rev 2.4.7**: F10 (f′), (g) amended; CE-11.
- **G-1:** X-1 confirmed sound. RC-6 (test files), RC-7 (Q-G1-1 row), RC-8 (factory names, validation) → **Rev 2.4**.
- **O-1:** RC-9 (revision history and traceability) → added to Rev 1.4.
- **Readiness:** all three are ready for the Principal's decisions and the separate GOs.

## Final focused reviews of C-1 Rev 2.4.8, O-1 Rev 1.5, G-1 Rev 2.5 (`28cf1e24f`): all ACCEPT WITH CONDITIONS
- **C-1 → Rev 2.4.9:**
  - FC1-1 (high): callable references to argument-conditioned functions bypassed F10 (i)/(h) — closed;
  - FC1-2: sort flags; FC1-3: the `sprintf` grammar and conversions `e E f g G`; FC1-4: `mb_*` `'UTF-8'` via the `encoding` parameter (L7);
  - FC1-5: D-20 made testable and narrowed;
  - FC1-6 … 9: limits text, indirect execution, cross-references, package.
- **O-1 → Rev 1.5.1:**
  - FO1-1: D-408 is scoped to Governance answer types; O-1's allocation rests on S-7 §8/Q-6;
  - FO1-2 … 5: `OrganisationNowAnswer` listed by C-2; superseded rows; classifier; `BeforeCalendar` reason.
- **G-1 → Rev 2.5.1:**
  - FG1-1 (major): closing unanswered → Q-G1-9 (no closing in R1; D-158: a series ends by committee decision);
  - FG1-2 (major): (a2) delegates through the send act, rejected by ADR §4 → (a1) recommended;
  - FG1-3 … 9: D-58, the R1-only unit equality, capacities, `create-office`, stale (a)-listing text, factories, the FQ check, verbatim comparison, Rev 2.2 row;
  - **FG1-10 (major, the reviewer's correction): D-158, the accepted design, names a series decision separate from the editor designation** → Q-G1-3 (a) is an R1 reading, (c) the faithful one; the Principal rules.
- **The reviews ran without a shell** (`/tmp` quota). Open checks needing a shell: the `sprintf` conversion probe; other callers of the `ParticipationRuleAnswer` factories.

## Independent read-only review of C-1 Rev 2.4.10, G-1 Rev 2.6, decision package Rev 3, PBDIGIT-450 (2026-12-11): ACCEPT WITH CONDITIONS
- **Reproduced:** the sprintf probe (PHP 8.5.11, `C`, `de_DE.UTF-8`, `de_DE.ISO-8859-1`, `de_DE`), with all values matching package §0.3; `%D`, `%K`, `%i`, `%n` throw ValueError.
- **No changes found:** to D-408, S-7 or D-158. The worktree section reports status only.
- **Findings, all applied before the commit:**
  - RV6-1 (major): (c)'s establishment condition carved out of "no new authority rule".
  - RV6-2 (major): ADR §2 item 5 / D-367 refined only by an explicit decision; C-2 must never consume K-5 directly.
  - RV6-3 (major): the series-status answer is internal and unpublished everywhere.
  - RV6-4 (major): the D-20 claim was stronger than the test; fixed with a type allowlist and `final` Domain classes.
  - RV6-5: the combined-outcome table in G-T11.
  - RV6-6: stale G-1 text removed.
  - RV6-7: references corrected to §0.3.
  - RV6-8: D-5 feasibility of typed variadics.
  - RV6-9: L8 added to the freeze clause.
  - RV6-10: flags listed; `l` refused.
  - RV6-11: notation `%.2<c>`.
  - RV6-12: the root-unit sentence matched to its evidence.

## Independent read-only review of the PBDIGIT-450 plan Rev 1 (2026-12-11): REVISE → Rev 1.1
- **Confirmed by the reviewer:**
  - the business split is faithful to D-551 Q-G1-3 (c) and D-158;
  - no implicit series creation, no publication or Communication, no migration;
  - the allowlist covers all five `ResolutionRepository` implementers;
  - `tryFrom` maps any part type, and no exhaustive `match` over `PartType` exists.
- **Findings, all applied in Rev 1.1:**
  - PR450-1: series matching versus the trim, and the superset narrowing.
  - PR450-2: non-scalar content must fail closed.
  - PR450-3: the canonical unit id; malformed input checked before reads.
  - PR450-4: "Ended" only for a unit active on the effective day; `ActiveUnitsMismatch`.
  - PR450-5: D-351 (3)/(5) root-only (Q-450-3 re-posed, (c)); Q-450-6 `create-office`.
  - PR450-6: verdict precedence.
  - PR450-7: the D-397 mis-citation.
  - PR450-8: the read-after-close argument.
  - PR450-9: the skeleton step before the behavioural REDs.
  - PR450-10: planted faults.
  - PR450-11: guide number reserved.

## The Principal's review of the GO requests and PBDIGIT-450 (2026-12-11), and the independent review of PBDIGIT-450 Rev 1.2: REVISE → Rev 1.3
- **The Principal's review:**
  - PR3-1: Q-450-6 was missing from GO-4 (it asked for Q-450-1 … 5).
  - PR3-2: the temporal consistency of reading after the boundary close.
  - PR3-3: Rev 1.1 was never independently reviewed.
- **Session A's response:**
  - Rev 1.2 verified the timing in code: `closedThrough` is a completeness bound, not a visibility bound, and K-5 is identical. Rev 1.1's soundness argument was withdrawn, and Q-450-7 and PBDIGIT-451 were added.
  - GO-4 now lists all seven questions.
- **Independent review of Rev 1.2, the first review of the revised plan: REVISE.** It confirmed A–E from the code:
  - the read can include post-close evidence (`GovernanceDecisionLogCloser.php:170-181`; `PostgresGovernanceStore.php:234-262`; `gov_resolutions` has no recording time);
  - `closedThrough` is caller-supplied metadata, a completeness bound only;
  - a stored answer is never recomputed; a new question about a past day changes by design; window evidence can make an earlier-stamped answer Established;
  - this is compatible with D-357, and K-5 is identical (`FunctionalOfficeAuthorityCheck.php:54, :61, :69, :98`).
- **Findings, all applied in Rev 1.3:**
  - R12-1: the window is testable → T-6c.
  - R12-2: Q-450-7 needs a no-migration strict option (c), re-reading the head; the decision-log join is impossible.
  - R12-3: PHP and SQL trim sets differ.
  - R12-4: the witness and Ended rules were not existential.
  - R12-5: GO-4 overclaimed the review.
  - R12-6: a stale checksum.
  - R12-7: `\z` in the regex.
  - R12-8: the GB-4 asymmetry.
  - R12-9: T-6b's RED.
  - R12-10: source commit, question order, backlog revision.
- **Rev 1.3 has not been re-reviewed.**

## The Principal's follow-up review (2026-12-11; Findings A–E) — independent review of PBDIGIT-450 Rev 1.3: REVISE → Rev 1.4 and G-1 Rev 2.8; focused re-check: ACCEPT WITH CONDITIONS → applied
- **Rev 1.3 review, verified against the committed blob `cdba4313…`: REVISE.**
  - A: T-6c was not mandatory in AC-1.
  - B: a series reference is a string by contract (`PartInput.php:10`, `Part.php:10,17`), but the plan's `is_scalar` would have cast `42` to "42".
  - C: one unreadable part poisons every series of its organisation; it is reachable only by corruption and is permanent.
  - D: the (c) head re-check is sound (atomic write and head update, `:270`/`:151`; READ COMMITTED; strict `>` exact by the `<= closed_through` refusal `:234-239` and the NOWAIT close), but it must compare the caller's integer `closedThrough` in bigint microseconds. Organisation's reads are not covered after S4.
  - E: G-1 Rev 2.7.1 only cross-referenced the re-check, and the cited "G-T11" had no re-check case.
  - Also: the Step 0 skeleton made the REDs errors; untrimmed `seriesRef`; citations; the `?` operator.
- **Applied:**
  - PBDIGIT-450 Rev 1.4 (§17);
  - G-1 Rev 2.8: the re-check in G-1a/G-1c, `GovernanceKnowledge::recordedSince`, both adapters, the six port doubles, G-T12, a G-T11 dominance row; G-1b unchanged; K-5 unchanged;
  - the PBDIGIT-451 wording.
- **Focused re-check of the changes: ACCEPT WITH CONDITIONS (F1–F8), all applied before commit (§18):**
  - F1: G-T12's wrong-value planted fault needed a "recording then second close" case;
  - F2: the dominance row in G-T11;
  - F3: Unknown assertions must assert the reason;
  - F4–F8: the equal-value PostgreSQL case, test path, citations, traceability.
