# PublicDigit Architecture and Development Gap Audit (Session C)

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Commission** | "Session C — Principal DDD Architecture and Development Gap Audit" (the Principal, 2026-11-21) |
| **Auditor** | Claude (Opus 5.5), acting as Session C. **Independent of** Governance S3-1c, Membership and Identity work. **Not independent of the Forum resolution package**: the auditor wrote revisions 1–5, so §7 is a **self-review**. |
| **Repository** | branch `election-flow-updated`, HEAD `cad0a001c` |
| **Mode** | the audit itself was read-only: no file changed, nothing staged or committed, **no test run**. This file was written afterwards at the Principal's request ("write the … audit in proper place"); its content is the audit as delivered. |
| **Placement** | `php scripts/doc-placement.php --scope=product-specific --maturity=qualified --domain=publicdigit` → `docs/publicdigit` (exit 0); `architecture/reviews/`, as earlier audits |
| **Authority** | **none.** It recommends. The decision record, the Strategic DDD Baseline (D-214) and accepted ARB acts win where they differ. |
| **Labels** | [V] verified this session · [R] reported by a record · [I] inferred |

---

## 1. Executive assessment

- **Is the architecture coherent?** **Yes, at the strategic level.** Each context owns the right facts, and the direction rules are consistent: Forum and Newsletter never read Membership, and Governance never reads the map. The gaps are missing contracts and missing decisions, not contradictions in the design.
- **Is the implementation aligned with it?** **Yes, where code exists in the new model.** That covers the Membership ledger, Governance S3-1a/b/c, Reference Geography and Identity I-1 … I-3. All boundary violations are in frozen legacy code, held by the ratchet test. **But most of the journey is not built:**
  - Organisation S4: one file only [V];
  - Governance authority answers (S3-1d) and Membership wiring (S3-1e);
  - Identity I-4 (who is signed in, as which member);
  - any route into the membership ledger;
  - Deliberation and Communication: no folders [V].
- **Greatest risk: the records no longer say clearly what is decided and authorised.**
  - The code for D-337 and D-339 is committed (`cad0a001c`), but **D-337 … D-340, including S3-1c's acceptance, exist only as uncommitted edits** to the decision record (+35 lines) [V].
  - `DEVELOPMENT-STATUS.md` still says Identity I-3 is "not accepted", although D-327 accepted it, and that the S3-1c plan is "awaiting approval", although D-340 accepted it [V lines 66, 70, 83].
  - The Principal's 2026-11-21 answers exist only as [PA] entries in a proposal.

  The next implementation session could act on a wrong picture of what is authorised.
- **Ready for the next milestone?** **No.** S3-1d and I-4 are ready to *plan*, but neither is authorised. The Forum milestone is blocked by Organisation, Governance, Identity and membership entry.
- **Production-ready?** **No.** The migration baseline is unsigned (D-288), Identity production is restricted (D-244), there is no Owner bootstrap, and counsel has not answered the privacy questions.

## 2. Architecture baseline

**Correction to the commission:** the accepted baseline (D-214, `publicdigit-strategic-ddd-baseline.md:83-95`) has **nine** contexts, not 6 + 1 [V].

| Context | Owns |
|---|---|
| Identity | Person, Account, organisation PersonRef, claims |
| Platform (tenancy) | organisation registry, routing, isolation |
| Reference Geography | the official map |
| Organisation | units, hierarchy, belonging, placement, person profile |
| Membership | membership lifecycle and standing |
| Governance | organs, offices, tenures, resolutions, rules, authority |
| Deliberation (Forum) | forums, posts, moderation |
| Communication (Newsletter) | series, issues, dispatch, opt-outs |
| Finance | financial facts (fee rules: Governance) |

**Sequence (D-266):** S2 Membership → S3 Governance → S4 Organisation → S5 Forum → S6 Newsletter; Reference Geography runs in parallel. **No evidence justifies changing it.**

**Further corrections to the commission's baseline:** D-339 is quoted here from the record: "the interim `InterimRootUnitsAsAt` answers only for Platform's published `RoutedOrganisation::current()` organisation and no longer asks `isRegistryRouted`, so no read of Platform's registry happens inside the Governance decision lock" (:2184) [V]. D-340 exists; the next free number is D-341 [V].

## 3. Workstream status matrix

| Context / slice | Design | Implementation authorised | Implemented | Tests | Independent review | Principal acceptance | Production |
|---|---|---|---|---|---|---|---|
| Identity I-1 … I-3 | accepted | yes | yes | yes [R] | — | **I-3 accepted (D-327); status file stale** | no (D-244) |
| Identity I-4 | plan PROPOSED | **no** | no | — | — | — | — |
| Social sign-in removal (PBDIGIT-340) | decided (P-I5) | yes | yes: sign-in route removed, controller deleted [V] | RED→GREEN [R] | — | **pending (ID-07)**; backlog status line stale [V] | — |
| Membership S2 ledger | accepted | yes | yes | yes [R] | yes | accepted with conditions (D-287) | no |
| MEM-04 guard (PBDIGIT-355) | — | yes | yes | yes [R] | pending | — | **uncommitted since 2026-11-18** [V] |
| Membership entry (MEM-07, MEM-16) | **not designed** | no | **no import handler** [V `AdmitMemberHandler.php:49-62`] | — | — | — | — |
| Governance S3-1a, S3-1b | accepted | yes | yes | yes | yes | accepted (D-295, D-328) | no |
| Governance S3-1c | accepted | yes | yes (`cad0a001c`) [V] | yes [R] | re-review passed [R] | **accepted (D-340), record uncommitted** [V] | no |
| Governance S3-1d, S3-1e | planned | **no** (D-340) | no | — | — | — | — |
| PBDIGIT-399 (failed COMMIT) | backlog | **no** | — | not reproduced | — | — | — |
| Organisation S4 | partly designed | no | **one file** [V] | — | — | — | — |
| Reference Geography | design closed (D-267) | done | yes | yes [R] | — | stages accepted | **no** (P-1, P-3, no data) |
| Deliberation S5 | accepted (D-158, M-TDD-01); Forum package is a **proposal** | no | **none** [V] | — | — | — | — |
| Communication S6 | accepted (D-158, D-213) | no | none; legacy frozen [R] | — | — | freeze pending | no |

## 4. Cross-context contract matrix (release-1 Forum path)

| Upstream → downstream | Contract | Temporal semantics | Failure | Implemented | Missing |
|---|---|---|---|---|---|
| Identity → all | K-8 R-1 `ActingRef` | per request | refused; never minted | **no** | I-4 |
| Platform → all | routing (`RoutedOrganisation`) | per request | refused | yes | — |
| Membership → Organisation | C2 `CoverageKnownAt` | as known at τ | refused, never partial | producer yes [V] | consumer; per-consumer guard (PBDIGIT-398) |
| Membership → Organisation | C1 events | current views | integrity error on conflicting sequence | producer yes | consumer |
| Membership → Organisation | admission message (D-210 §6) | at admission | idempotent | **no** | schema (G-1, G-2) |
| Organisation → Governance | `UnitsAsAt` | per day; **no τ, no boundary** [V] | refused | interim root only | full S4 adapter; D-336 refusal |
| Organisation → Forum, Newsletter | K-4 | as known at τ; **no business date (D-215: no new parameter)** | read and post denied | no | everything |
| Organisation → Forum, Newsletter | unit lifecycle events | full state, per-unit sequence (proposed) | quarantine (proposed) | no | **ARB act** |
| Organisation → Forum | historical belonging ("members on the closing day") | past business date | refused | no | **separate query (proposed); ARB act** |
| Organisation → Newsletter | T-2, T-4 | same τ as K-4 | as accepted | no | S4 |
| Governance → Membership | K-5 AuthorityCheck | at d, as known at τ | `Unknown` beyond the boundary | no | S3-1d, S3-1e |
| Governance → Forum | T-1, K-5, K-7 | one `governanceClosedThrough` | `Refused` / `Unknown` | no | S3-1d (K-7 per P-2) |
| Governance ↔ Organisation | **closing a unit** | — | — | no | **no contract and no agreed owner** (R5-1) |
| Forum → Contestation | challenge intake | — | recorded, waits (D-167) | no | **ARB question X-4** |
| Newsletter → mail provider | anti-corruption layer | — | idempotency key | no | S6 |

**Consistency rules hold where they are specified:**
- at-least-once delivery with deduplication by event ID (D-333);
- no ordering unless a per-entity sequence is defined;
- a successful command in one context does not mean the other context has completed its step. **The ward-closing proposal violates this last rule** (R5-1).

## 5. Architecture gap register

| ID | Gap | Evidence | Priority | Owner | Next step |
|---|---|---|---|---|---|
| **AG-1** | **Closing a ward across two contexts has no owner, no contract and no recovery.** The committee could end while the ward stays open, or the reverse | R5-1, R5-2; tactical model C-1 :1428 [V]; `RecordingAct` has no close act [V] | **P0 if ward closing is in F1**, else P2 | ARB, then Principal | P-7 first |
| AG-2 | A term starting on or after the closing day, or a recorded early end dated after it, blocks closing, and an unstarted term cannot be removed. **Ordinary fixed-term mandates (`until`) do not block closing** (narrower than the reviewer stated) | `Position.php:265-272` (checks `endedOn`, not `until`), `:206-208` [V] | P1 if P-7 = yes | Principal | decide: wait, or allow withdrawal |
| **AG-3** | **No authority covers recording an organisation's existing ward tree** at onboarding. D-148 covers committees and office holders only | record :1002 [V] | **P1 (blocks S4)** | Principal (P-14) | decide |
| **AG-4** | **No route into the membership ledger:** no import use case, no application journey. It is unclear whether importing a register counts as "data migration" under D-160 | `AdmitMemberHandler.php:49-62` [V]; spec :16 (gates C-1 … C-10 are legacy cutover) [V] | **P1** | Principal (P-1 details), then design | decide |
| **AG-5** | **Governance answers (K-5, T-1, K-7) not built.** The approved S3-1 plan excludes K-7 but requires its tests | plan :47 vs :71 [V] | **P1** | Principal (P-2, P-3b) | authorise the S3-1d plan |
| AG-6 | Identity cannot say which member is signed in (I-4) | plan PROPOSED [V] | **P1** | Principal (P-3a) | approve the plan |
| AG-7 | Archived-forum readership needs a past-date belonging query; K-4 may not gain a parameter (D-215) | D-215 :1472 [R in session] | P1 if P-7 = yes | ARB | separate query |
| AG-8 | Placement answers recorded more strongly than given (C-2, G-3) | R5-9, R5-10 | P1 for S4 | Principal | confirm |
| AG-9 | Where moderation challenges are recorded (Deliberation or Contestation) is unstated | D-53, D-167 | P2 (before S5) | ARB | — |
| AG-10 | A failed COMMIT can leave Governance refusing every later decision on that connection | PBDIGIT-399 [V] | P2 (availability; integrity safe) | Principal (authorise) | RED test when authorised |
| AG-11 | Legacy cross-context cycles and reads (legacy Governance → Membership committee model; legacy newsletter reads `members`) | earlier scans [V] | P3 (frozen, baselined) | — | none now |

## 6. Development gap register

| Kind | Gap | Evidence |
|---|---|---|
| **Records** | D-337 … D-340 uncommitted while their code is committed | `git diff HEAD` on the record: +35 lines [V] |
| **Records** | `DEVELOPMENT-STATUS.md` Identity and Governance rows stale | lines 66, 70, 83 [V] |
| **Records** | PBDIGIT-340 still says "not committed" | backlog line 7 [V] |
| **Records** | The status file and register carry uncommitted lines from several sessions, including QA-12 | `git status` [V] |
| **Records** | The Principal's [PA] answers are not in the decision record | package [V] |
| **Records** | Four independent-review files are untracked | `git status` [V] |
| **Code** | MEM-04 (PBDIGIT-355) implemented but uncommitted since 2026-11-18 | test file and guide 44 [V] |
| **Code** | No Organisation, Deliberation or Communication code | [V] |
| **Code** | `laravel/socialite` dependency remains after sign-in removal | `composer.json:17` [V]; P3 |
| **Tests** | PBDIGIT-398 guards not written (S4/S5 entry criteria) | [V] |
| **Tests** | PBDIGIT-399 COMMIT failure not reproduced | [V] |
| **Migration** | production baseline unsigned (D-288); Geography data not loaded | [R] |
| **Operations** | Owner bootstrap (PL-14); restore drills (PBDIGIT-351); monitoring (QA-09) | [R] |

## 7. Forum revision 5 findings (self-review: the auditor wrote the package)

| R5 | Verdict | Verification | Context | Principal? | ARB? | Blocks |
|---|---|---|---|---|---|---|
| 1 | **Correct** | "one transaction" across contexts is impossible without shared persistence; Organisation may refuse (C-1 :1428) [V] | Org, Gov | — | **yes** | closing |
| 2 | **Correct** | `RecordingAct` has no close act [V]; the click makes the closure happen, it is not a record of it | Gov, Org | after ARB | yes | closing |
| 3 | **Correct, but narrower** | blocks only for a term starting on or after the closing day, or a recorded end dated after it; planned `until` ends do not block [V `Position.php:268`] | Gov | **yes** | — | closing |
| 4 | **Correct** | `isActiveAt` excludes the end day [V `Organ.php:150-153`], so "closing day" must mean the last active day | Gov, Org | confirm | yes (ARB-4) | archive reading |
| 5 | **Correct** | D-215 (1) forbids a K-4 parameter | Org | — | **yes** | archive reading |
| 6 | **Correct** | `Resolution.php:56-58` already refuses decisions dated after the end [V] | Gov | show the consequence | — | — |
| 7 | **Correct** | D-148 already decides how existing committees are recorded [V :1002] | Gov | reframe P-13 | — | — |
| 8 | **Correct** | no authority covers recording the existing unit tree [V] | Org | **yes (P-14)** | — | S4 |
| 9 | **Correct** | the D-172 limit was attributed to the Principal without an [I] label | Mem, Org | **yes** | — | S4 |
| 10 | Correct [R] | Revision 1.3 :970 not re-read this session | Mem, Org | **yes** | — | S4 |
| 11 | **Correct** | the cutover gates are for legacy-store organisations (spec :16) [V] | Mem | yes | — | import |
| 12 | Correct | internal inconsistency in the package | — | yes | — | — |
| 13 | Correct [R] | — | Org | yes | — | — |
| 14 | **Correct** | `forumModerator` sets no `unitScope` [V] | Gov | — | — | — |
| 15 | Correct | — | Org | — | yes | — |
| 16 | Correct | the archived state amends M-TDD-01 §8 | Forum | — | yes | — |
| 17 | Correct | editorial | — | — | — | — |
| 18 | **Now resolved** | Session A committed `cad0a001c`, so the working-tree line numbers are now the HEAD ones [V] | — | — | — | — |
| 19 | Correct | D-145 also needs a successor committee, the lapse of pending matters, and the impact report | Gov | — | yes | closing |

## 8. Principal decision register (most important first)

1. **Is closing a ward part of the first Forum version (P-7)?**
   - **No** (recommended for speed): AG-1, AG-2, AG-7, P-9's mechanics and the P-11 open lines leave F1. In F1, forums are only ever created; closing comes in a later slice.
   - **Yes:** you must answer AG-2, and the ARB must settle AG-1.
   - **Blocks:** the S4 plan's scope.
2. **Who records an organisation's existing ward tree when it joins (P-14)?**
   - **(a)** the founding registrar from evidence, extending the D-148 idea to units;
   - **(b)** each ward is created by a committee decision.
   - **Recommendation: (a)**, because customers already have structures, and (b) would repeat history that already exists.
   - **Blocks:** S4 and import.
3. **Placement for new members:**
   - does every admitting committee get the power to place automatically, or only when the organisation grants it?
   - when nobody may place, is the chosen ward kept, or does the member go to the top unit (Q-207)?
   - **Blocks:** S4 and the application route.
4. **Membership import details (P-1):** who attests the list; duplicates; bad rows; whether "no end date" means open-ended. Also: **is importing a register allowed under D-160's "no data migration"?** Recommendation: treat an attested import as joining, not as migration.
5. **P-2 (recommended: C) and P-3a.** Both are quick and unblock the next plans.
6. **Authorise PBDIGIT-399** when convenient; not urgent.

## 9. ARB decision register

| Item | Question |
|---|---|
| ARB-1 (1)–(4), (6), (7) | forum identity, direct-only coverage, Governance-only T-1. **Can be signed now**, without (5) |
| ARB-1 (5) | who owns the closing act; the order of the two writes; refusal and recovery; the new contract. Only if P-7 = yes |
| ARB-2 | unit lifecycle events (`basisRef` typed and optional; amendments to M-TDD-01 §8 named) |
| ARB-4 | a separate historical-belonging query instead of changing K-4. Only if P-7 = yes |
| X-4 | which context records a moderation challenge |
| PBDIGIT-398 | none, if the check is added alongside A-3 |

## 10. Recommended next sequence

- **Now, independently:**
  1. **Session A commits the decision record (D-337 … D-340) and corrects the stale status rows**, so the authorised state is unambiguous.
  2. The Principal answers P-7, P-2 and P-3a.
  3. The ARB signs ARB-1 without (5).
  4. Reference Geography P-1 and P-3 prerequisites, and Session B frontend items needing no new backend contract, continue.
- **After those decisions:** the S3-1d plan (with K-7 if P-2 = C) and the I-4 implementation; then S3-1e.
- **After P-14, the placement answers and the P-1 details:** the membership import design, then an S4 plan with:
  - the PBDIGIT-398 guard first;
  - the root unit and the D-336 refusal;
  - unit-tree recording;
  - placement;
  - K-4;
  - unit events.
- **Must wait:**
  - S5 Forum: until S4, S3-1d/e, I-4 and membership entry are accepted;
  - S6 Newsletter: until after S5 and counsel;
  - any ward-closing work: until P-7 and ARB-1 (5).
- **Deferred:** re-parenting, reinstatement (already "never"), committee forums, forum widening (Q-D1 … Q-D5).

## 11. Evidence and limitations

- **Inspected directly:**
  - the decision record (D-148, D-215, D-338 … D-340);
  - `DEVELOPMENT-STATUS.md`;
  - PBDIGIT-340 and PBDIGIT-399;
  - `git status` and `git log`;
  - Governance code: `Organ`, `Position`, `Resolution`, `RecordingAct`, `OrganRepository`, `PositionKind`;
  - `AdmitMemberHandler`;
  - the Organisation folder;
  - routes;
  - tactical model :1428;
  - C1/C2 spec :16.
- **Inspected earlier in the same session:** cross-context import scans, ratchet baselines, Membership C2, legacy newsletter queries.
- **Not verified:** any test result (all reported); the frontend; runtime behaviour; Revision 1.3 :970; tactical model :1447.
- **Limits:** other sessions' uncommitted files were present, so record state may change. §7 is a self-review.

## 12. Verdict

**`ARCHITECTURE_COHERENT_BUT_NEXT_MILESTONE_BLOCKED`**

The design is sound and the new code follows it. The Forum milestone is blocked by missing upstream contexts (S4, S3-1d/e, I-4, membership entry), a few business decisions and unsynchronised records. None of these needs a redesign.

---

## Completion summary

- **Top five gaps:**
  1. ward closing across two contexts (AG-1), if in scope;
  2. Organisation S4 absent, and no authority for recording the existing ward tree (AG-3);
  3. no route into membership, and no signed-in member link (AG-4, AG-6);
  4. Governance authority answers missing (AG-5);
  5. the decision record and status file out of step with the committed code.
- **Three next actions:**
  1. Session A commits the decision record and fixes the status file;
  2. the Principal answers P-7, P-2 and P-3a;
  3. the ARB signs ARB-1 without (5).
- **Only the Principal can decide:** P-7; P-14; the placement questions; the import details, including D-160; P-2; P-3a/b; authorising PBDIGIT-399.
- **Safe to continue:** Reference Geography prerequisites; Session B frontend work without new contracts; preparing (not implementing) the S3-1d and I-4 plans once authorised.
- **Must stay blocked:** S3-1d/e, S4, S5, S6 implementation; import and application implementation; any ward-closing work; production migrations.
- **During the audit no repository file was changed.** This file was written afterwards at the Principal's request.
