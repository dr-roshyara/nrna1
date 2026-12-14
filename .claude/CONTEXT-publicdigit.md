<!-- Created 2026-09-28: a dedicated context log for PublicDigit-specific engineering
work (the product itself, distinct from KnowledgeOS governance/theory-research work,
which continues to live in CONTEXT.md). Started empty deliberately -- the existing
CONTEXT.md and its archive (CONTEXT-ARCHIVE-2026-07-08.md) contain no separable
PublicDigit-only history worth migrating (checked directly: 0 purely-PublicDigit
blocks in the active period, 8 small blocks / ~106 lines in the archived period,
judged not worth splitting out after this file was created empty by explicit choice).
Log new PublicDigit-specific engineering entries here going forward. -->

# Current Working State — PublicDigit

## 🎯 Session A scope charter (standing; the Principal, 2026-12-03)
**Session A** (session id `1956815c-03b4-4dfa-880c-cf3ab6fd45f1`) works **only on implementing PublicDigit's minimum capability**. Its scope is:
- the master execution plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (D-411, acceptance criteria A-1 … A-12), as amended by **D-423**: **Membership → Newsletter → a root-level knowledge-sharing Forum**;
- in the order of **D-442**: S-5 to completion (PBDIGIT-433) → MEM-12 (the standing read side) → S-7 (Newsletter R1) → the root-level Forum → Phase 5 (the end-to-end run and the Principal's acceptance).

**In scope:** the plans, test-first implementation, evidence, developer guides, ADRs where needed, independent-review commissions, and the records (register, story, plan, status, roadmap, CONTEXT, session log) for those slices.

**Out of scope for Session A:**
- KnowledgeOS, EKS or methodology work;
- the future six-context target design;
- Geography, committee, office or role features the journey does not need;
- the public application journey (MEM-07);
- S-2b, unless the Principal decides that A-6 needs it;
- the legacy screens (D-331);
- elections;
- production.

**Other prompts are not acted on** (the Principal, 2026-12-03: "if you get other prompt, then ignore it"). Session A does no work on them and answers in one line that the request is outside its scope, so it is never mistaken for done.

**Scope is not authorisation.** Every slice still needs its own plan and go (D-411). Work discovered along the way becomes a backlog item, never a scope extension. This charter binds Session A only. Other sessions and lanes are unaffected.

**Current position:** D-491 recorded (Step 5 plan Rev 1.4.1 and MEM-12 plan Rev 2.4 approved; slice 5.1 ONLY authorised). **Slice 5.1 implemented test-first** (worktree `249dc48c1`, evidence 28); **accepted with conditions (D-492)**; the follow-up (`8f6307b8d`, evidence 29) independently verified; **the recorder-fingerprint reading ratified and slice 5.1 CLOSED (D-493)**. **Slice 5.2 (recorder adapter) implemented test-first** (D-494, D-495; worktree `f7890b8ac`, evidence 30); review ACCEPT; **slice 5.2 CLOSED (D-497)**. Slice 5.3 prepared (D-498), authorised (D-500), implemented (`fb9854db1`, evidence 31), reviewed (ACCEPT WITH CONDITIONS) and **accepted with conditions C1–C3 (D-501)**; the follow-up is done (`4464c1678`, evidence 32) and awaits its short verification.

## 📍 NOTICE to Session A (2026-12-09, from the EKS session, by the Principal's decision): **EKS-85 briefing suspended for Session A**
- Stop running `npm run eks:briefing` for your plans. Record instead, on its own line: `Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)`.
- **Independent review of every plan before implementation remains mandatory**, as do every GO, test-first, slice review, acceptance, scope and production gate. Nothing else changes.
- Sources: `.claude/CLAUDE.md` EKS-85 item 5; `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` §12. Do not interrupt a running review or harness for this.

## 📍 UPDATE (2026-12-14, PDGE, evening): **consolidation done: C-1a, G-1b and O-1 merged locally into election-flow-updated (e17fb29bd), VERIFIED; D-626, D-627** (CURRENT for PublicDigit delivery)
- **Merges:** `b9d0d4b94`, `84f3b3800`, `e17fb29bd`. The exact accepted heads, no file outside the slices, no new failures by name. Register §3a (`a67a29ae4`); evidence `c6b2fc899`.
- **Unchanged:** `main` = `origin/main` = `e698cfdbb`. No push.
- **PD-Architect** (`6567ccf91`): the slices conform. **C-2 blocked by** GA-1 (the published-language list lacks 15 types), GA-2 (GOVERNANCE_ADMISSION null), GA-3 (G-1a/G-1c, PBDIGIT-450) and GA-6 (C-1b paused). Q-1 … Q-6 are for the Principal.
- **D-627:** the PBDIGIT-447/448 status lines are corrected (`aa3ac7031`). `7823b93ac` = 456's commit-once; Session A is revising the 456 plan. The tracked test-presence.jsonl is now modified by every commit.
- **Next:**
  1. the Principal: the architect's Q-1 … Q-6; the R11 batch (Q-M1 … Q-M5, route A/B/C, R11-2, R11-4); whether to fix PBDIGIT-446's stale status line;
  2. Session A: 456 plan revision;
  3. later: a narrow re-review of protocol Rev 10, 455 Rev 4.4, 456 (revised).

## 📍 UPDATE (2026-12-14, PDGE, late): **the automation process first (D-615); D-617 … D-621 recorded; protocol Rev 8; two re-review commissions drafted** (superseded)
- **Priority (D-615):** the records automation first. That is the protocol, PBDIGIT-455 (records) and PBDIGIT-456 (save hook). PBDIGIT-452 (CI repair) runs in parallel as a separate workstream.
- **Rulings recorded:**
  - D-617 … D-619 (RV-10 referrals; N-07 settled by new rows);
  - D-620 (452: PR to main, merge into main, split path);
  - **D-621: a developer guide is required before any building step is accepted, for every story** (§11.391).
- **Protocol:** Rev 8 (`4870e78db`), DRAFT, not in force; Revs 6 and 7 are preserved.
- **Plans:**
  - 452 Rev 1.6 (`20ae810bd`);
  - 455 Rev 4.2 (`00a6a325b`) and 456 Rev 1.3 (`b753bcf2d`). **Session A is revising both for D-621 (455 Rev 4.3, 456 Rev 1.4).**
- **Commissions** (drafts in the PDGE scratchpad, amended on the principal reviewer's advice 11-A … D and 12-A … D):
  - **RV-20261214-11** (452, NF-1 … NF-4): ready for the Principal's approval;
  - **RV-20261214-12** (records: protocol Rev 9 `490e3c0e4`, 455 Rev 4.3 `419a4ee68`, 456 Rev 1.4 `33a813511`): re-pinned. The principal reviewer's three corrections are applied. **It awaits the Principal's approval.**
  - Baseline captured for both at `f3a6f212f`.
- **Not authorised:** protocol adoption, the baseline act, plan acceptance, risk acceptance, any Build Authorisation.
- **Both reports are filed:** RV-11 (`b07465d76`, ACCEPT WITH FINDINGS, R11-1 MAJOR) and RV-12 (`8a4287947`, 3 × ACCEPT WITH FINDINGS).
- **The RV-12 referrals are ruled** (D-623, D-624). Protocol Rev 10 (`fce976f9c`), 455 Rev 4.4 (`2197f40c9`) and 456 Rev 1.5 (`b06128cef`) are corrected.
- **Next actor: the Principal.** The R11-1 batch: what `main` is for (PD-Architect Q-M1 … Q-M5, `b2ef3fe0e`); the merge route; R11-2; R11-4. Then a narrow re-review of the records corrections.
- **Then:** PDGE writes protocol Rev 10 (R12-04 … 09, R12-12); Session A revises 452, 455 and 456.
- **Queued behind D-615:** person record Rev 1.2, calendar Rev 1.1, MEM-07 Rev 2.4 (all PD-Architect's, ready for re-review).

## 📍 UPDATE (2026-12-14, PDGE, end of day): **the MEM-07 rulings D-589 … D-592; the start rule D-593; D-594 … D-597; Rev 2.3 awaits re-review** (superseded by the update above)
- **The ordered path to the goal** is in DEVELOPMENT-STATUS ("Minimum capability: the ordered path to the goal"). It is the single delivery view, and **every row answers D-593's four questions.**
- **Membership:**
  - MEM-07 part 1 **Rev 2.3** is committed (`fcf8caa2c`, PD-Architect).
  - **Next:** file the RV-20261214-01 report (the Principal instructed PD-Architect; the reviewer session was asked to send its original), then the Principal approves the re-review. The draft commission is in the PDGE scratchpad, reserved as RV-20261214-03.
  - **Prerequisites with planning authorised (D-595):** the calendar PL-13 first, then the admission-authority link S3-1e.
- **Newsletter:**
  - C-1b design committed (`7de483131`); its review is not commissioned yet.
  - The PBDIGIT-452 plan is written. **The PHP version is deferred (D-594):** an 8.4-versus-8.5 assessment with deployment evidence is requested from Session A.
  - **The PBDIGIT-454 person-record design is authorised (D-597, Organisation-owned).**
- **Forum:** in the master plan after Newsletter R1 (D-596). Its design is not yet instructed.
- **Governance repair:**
  - Stage 3c draft Rev 1 is under review (RV-20261214-04).
  - **Rev 2 proposal** is committed (`a327c3092`): sources of truth, a responsibility matrix, the story template proven against the classifier, PBDIGIT-455 criteria, the migration plan, and Q-G1 … Q-G7. **The Principal chooses** whether RV-04 is re-pointed to Rev 2.
  - **Until it is issued, PDGE works only within Stage 3b plus individual instructions.**
- **No implementation is authorised anywhere on the path.**

## 📍 UPDATE (2026-12-14, PDGE, journey focus): **D-588: C-1b design started; PBDIGIT-452 plan requested; MEM-07 review running**
- **Membership:**
  - MEM-07 part 1 Rev 2.2 committed (`2820a79c2`).
  - Review **RV-20261214-01 running** in its own session.
  - Parts 4–8 follow its acceptance.
- **Newsletter:**
  - PD-Architect designs **C-1b** (D-588 (1); design only, D-581). It pauses if MEM-07 findings arrive.
  - Session A plans **PBDIGIT-452** (D-588 (2); the CI PHP versions block the C-1a, G-1b and O-1 merges).
- **Forum:** not started; no plan.
- **Process (not blocking):** RV-20261214-02 role review filed, not started.
- **Next free decision: D-589.**

## 📍 UPDATE (2026-12-14, PDGE, later): **D-587 recorded (Q-R2: no stance in R1); MEM-07 Rev 2.2 requested from PD-Architect**
- **D-587:** the R1 recommendation records who, when and under what authority; no for or against. A stance may come with MEM-08. Governance alone decides.
- **Sent to PD-Architect:** D-582, D-583, D-584 and D-587 in one bounded request for **Rev 2.2**. Q-R1 stays open (decision 5). Commit under D-586; if blocked, the Principal commits.
- **Next:** PD-Architect delivers Rev 2.2 (committed) → PDGE drafts the fresh MEM-07 review commission → Principal approves → PD-Reviewer in a fresh session.
- **Separately ready:** the role-review commission (draft fingerprinted at `6c1a4b452`), awaiting the Principal's approval.
- **Next free decision: D-588.**

## 📍 UPDATE (2026-12-14, PDGE): **D-581 … D-586 recorded; Q-R2 conflict referred back; MEM-07 rulings held for PD-Architect until Q-R2 is settled**
- **D-581:** the Architect designs, the implementer writes the slice plan, and the Architect confirms coverage; this applies to every slice.
- **D-582:** seven states; two terminal states; three terminal outcomes.
- **D-583:** Q-R3 option B, `NoUnitNamed` allowed, never a root placement.
- **D-584:** Q-R4, an Organisation unit.
- **D-585:** review depth by tier; a Build Authorisation is always required.
- **D-586:** commit ownership for commit-capable roles.
- **Not recorded:** **Q-R2.** The supplied reviewer text says "for or against"; the Principal's direct selection says "no stance in R1". **Q-R1** stays open for decision 5.
- **Role-correction plan Rev 1.3:** the essential questions are closed. Next: the Principal approves the consolidated role-review commission (draft fingerprinted at `11ce13fa5`; the plan fingerprint must be refreshed after Rev 1.3).
- **MEM-07 next:** Principal settles Q-R2 → PDGE sends D-582 … D-584 and Q-R2 to PD-Architect → bounded Rev 2.2 → committed by PD-Architect, or by the Principal if blocked (D-586) → PDGE drafts the fresh review commission → Principal approves → PD-Reviewer.
- **Next free decision: D-587.**

## 📍 UPDATE (2026-12-13, PDGE, evening): **MEM-07 Rev 2.1 correction routed to PD-Architect; fresh review commission to follow once Rev 2.1 is committed**
- **Routed** to the live PD-Architect session: eight bounded points, design only.
  - PDGE verified a terminal-count defect in Rev 2 §3.1: it says "three terminal", but the table marks two.
  - The return rule already matches D-571.
  - Q-R1/Q-R2/Q-R3 effects on the decision vs ledger, `RecommendationRecord` and `UnconfirmedScope`.
  - Hexagonal boundary made explicit.
- **Blocker:** Rev 2 is **uncommitted** (untracked). A fresh PD-Reviewer commission needs a committed Rev 2.1 with its full SHA-256. The PD-Architect's last commit was blocked, so the Principal decides who commits.
- **Business decisions open for MEM-07:** Q-R1, Q-R2 (essential); Q-R3 (before completeness rules); Q-R4 (confirm D-147, no new decision expected).
- **Role-correction plan Rev 1.2** (R3 meaning; commit rule for commit-capable roles only). It stays separate from MEM-07, as do D-581 and the role-review commission.

## 📍 UPDATE (2026-12-13, PDGE, later): **D-581 proposed (design vs slice plan), not recorded; consolidated role-review commission drafted, awaiting approval; PBDIGIT-450 status corrected**
- **D-581 (PROPOSED, awaits the Principal's explicit approval):** PD-Architect authors the domain and architecture design. PD-Implementation-Engineer authors the test-first slice plan. PD-Architect confirms coverage. The implementer cannot change the design.
- **Commission draft** for one consolidated PD-Reviewer review: held outside the repository until approved (Stage 3 surface). Fingerprints were taken at `e7de0310d`.
- **PBDIGIT-450:** DEVELOPMENT-STATUS corrected. Q-450-1 … 7 are **decided** (D-552 GO-4 (i)); only GO-4 (ii), the implementation, is open. The Session A handover §4 item 5 is wrong on this point; it is a dated historical note and is left unedited, and this entry supersedes it.
- **MEM-07 critical path is not affected** by the governance work.

## 📍 UPDATE (2026-12-13, PDGE): **Governance now sits with PDGE (Stage 3 standing surface); D-576 … D-580 recorded; role-correction plan PROPOSED**
- **Who does what now:**
  - the Principal decides and authorises;
  - **PDGE** records, tracks and reports (Stage 3 act `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE-stage3b.md`);
  - **PD-Architect** designs;
  - **Session A = PD-Implementation-Engineer only** (D-577);
  - **PD-Reviewer** reviews under a Principal commission (D-579).
- **D-576:** PD-Architect plans C-1b (it replaces Session A in D-561 (3)); **order: MEM-07 part 1 revision first, then C-1b**.
- **D-577 … D-580:** the role-review rulings (F-2 implementer only; Stage 3; F-3/4/5 tier-scaled; F-1/6/7/8 one amendment).
- **Plan (PROPOSED):** `docs/plans/20261213-2118-pdge-role-correction-amendment-plan.md`. It needs the Principal's answers to Q-1/Q-2, a PD-Reviewer review, then a Build Authorisation.
- **Business journey (Membership → Newsletter → Forum):**
  - **MEM-07:** Rev 2 drafted by PD-Architect, **uncommitted** (`docs/publicdigit/membership/2026-12-13-mem07-tactical-design-structure-rev2.md`); Q-R1 … Q-R4 await the Principal; re-review to be commissioned.
  - **Newsletter:** C-1a accepted, not merged; C-1b design waits for MEM-07.
  - **Forum:** not started.
- **Next free decision: D-581.**

## 📍 UPDATE (2026-12-13, Session A): **D-561 — C-1a ACCEPTED for development and test; C1agR-1 → limit L-f; next: plan C-1b**
- **The C-1a-g implementation review:** ACCEPT WITH CONDITIONS. Branch commits `36d56f126`, `585a99c29`, plus the L-f guide correction `d75dbe391`.
- **D-561:**
  - (1) limit L-f: a by-reference or spread first item in a `'__construct'` callable array is not refused;
  - (2) **C-1a accepted as a whole** (development and test);
  - (3) Session A may plan C-1b. That plan needs a fresh review and a GO.
- **Not merged:** a merge needs its own decision, and PBDIGIT-452 must be settled first.
- **MEM-07 E1 … E8 registered as D-562 … D-569** (registration only; the frozen RV-20261213-01 artefacts are unchanged; D-351 is not amended, and P-2 is open).
- **RV-20261213-01 (MEM-07 part 1): REVISE AND RESUBMIT.** The referrals (a)–(f) are ruled as **D-570 … D-575**. Next: PD-Architect revises part 1 (RF-01 … RF-09); the Principal approves a new review commission.
- **Next free decision: D-576.**
- **Critical path in parallel:** the MEM-07 part 1 review (RV-20261213-01).

## 📍 UPDATE (2026-12-13, Session A): **D-557/D-558 — C-1a-g widened after a plan review REVISE; plan Rev 2.4.18 in fresh review; implementation needs a separate GO; role transition PDGE → Session A recorded**
- **D-557:** C1afR-1 (a).
- **Rev 2.4.17:** its plan review returned REVISE (R2417-1 … 7).
- **D-558:**
  - (1) F10 (k″) is widened to forms F1–F4 (static, instance, `new parent|self|static`, `__construct` callables) in closures, arrow functions, and trait methods and property hooks;
  - (2) plan revision only;
  - (3) this session left PDGE reporting and is Session A again.
- **Plan Rev 2.4.18 (§35.14):** its fresh review returned REVISE (R2418-1 … 5).
- **D-559:** F2/F4 are refused in the whole Domain.
- **Plan Rev 2.4.19 (§35.15):** its fresh review returned ACCEPT WITH CONDITIONS; the conditions are applied as **Rev 2.4.20 (§35.16)**.
- **D-560:** GO for C-1a-g. Built test-first on the branch: `36d56f126` (code, tests, guide) and `585a99c29` (evidence `followup-g/`).
  - Session A checked it: allowlist, 0 test lines removed, SUMS OK, scan 795, boundary 73, and the original loophole probes now refused.
  - **Next:** the fresh implementation review, then the Principal's C-1a acceptance decision.
- **PBDIGIT-452** (backlog): CI PHP 8.3/8.2 against pins specific to PHP 8.5.11.
- The MEM-07 decision paper's "D-557" is stale.
- **Critical path for the product:** the Principal opens the MEM-07 part 1 reviewer session (RV-20261213-01).

## 📍 UPDATE (2026-12-12, night, Session A): **D-556 — Q-C1-19 (a); C-1a-f GO granted and in implementation (base `163d1779b`); DEVELOPMENT-STATUS reconciled**
- **D-556:**
  - (1) the new rule F10 (k′) refuses `X::__construct(…)` to IteratorIterator and its SPL subclasses;
  - (2) GO for C-1a-f only;
  - (3) the status record extends `docs/publicdigit/DEVELOPMENT-STATUS.md`.
- **C-1a-f DONE:** implemented test-first (`34ab47b24` code, `17760b5f6` evidence).
  - Each behaviour had an assertion-only RED before its GREEN; the 9 planted faults were caught; scan 755, boundary 73; Architecture by name: 0 missing, 0 changes.
  - The fresh review: **ACCEPT WITH CONDITIONS**. **C1afR-1:** `parent::`/`self::`/`static::__construct($i, $c)` inside a Domain trait, closure or arrow function is still open; the claims were corrected in `825ad2dba`.
  - **Awaiting the Principal:** C1afR-1, either (a) a small follow-up with its own GO or (b) a limit; then C-1a acceptance.
- **DEVELOPMENT-STATUS reconciled with D-441 … D-556:**
  - new tables "Implemented and accepted" and "Remaining to-dos";
  - Membership: S-4, S-5 and PBDIGIT-445 merged; the MEM-07 application journey is not designed;
  - Forum: no slice yet (D-423 amendment path);
  - PBDIGIT-449 is non-blocking.
- **Open decisions for the Principal:** PBDIGIT-450 GO-4 (i) (Q-450-1 … 7; Q-450-5 is a business interpretation); MEM-07 design; the Forum slice amendment; merges.
- **Not authorised:** C-1b, PBDIGIT-450 implementation, G-1a, G-1c, C-2 … C-5, merges, push, cleanup, expanding the published-language allowlist.

## 📍 UPDATE (2026-12-12, evening, Session A): **D-555 — C1arR-1 CLOSE, I1/I2 NARROWED, P1/P2 recorded; C-1a acceptance WITHHELD; follow-up C-1a-f planned (C-1 Rev 2.4.15 §35), in independent review**
- **D-555:**
  - (1) refuse Domain classes extending `IteratorIterator` or its internal descendants: new rule F10 (k), which also closes a fourth route Session A found and verified at runtime;
  - (2) I1 refuses only `::` method parts outside callable positions;
  - (3) I2 counts a string as class-like only if it is resolvable (alias registry or Composer `findFile`), not merely capitalised;
  - (4) P1/P2 are permanent deviations;
  - (5) C-1a stays not accepted until C-1a-f is done;
  - (6) planning only; documentation commits authorised.
- **Plan review:** the independent review of Rev 2.4.15 returned ACCEPT WITH CONDITIONS (R2415-1 … 9). The conditions are applied as **Rev 2.4.16** (§35.12).
- **Next:** the Principal rules **Q-C1-19** (the trait/closure variant of route 4: (a) refuse `X::__construct` to S_k, recommended; or (b) record it as a limit) and gives or withholds the separate GO for C-1a-f (base `163d1779b`) → strict-TDD implementation → review → C-1a acceptance.
- **Not authorised:** C-1a-f implementation, merges, push, cleanup, C-1b, other slices, PBDIGIT-450/451 implementation.

## 📍 UPDATE (2026-12-12, later, Session A): **D-554 — O-1 ACCEPTED (two permanent deviations); Q-C1-14 … 18 ruled (a); GO for C-1a-r granted; C-1a revision in progress**
- **O-1 accepted** (`b9d7223c3` … `c0ed33a18`); deviations: Step 0 not in the plan; batch RED. Not merged.
- **C-1a-r done** on `communication/pbdigit446-c1a`: `330fe0499` (code), `6c568ffaf` (evidence), `163d1779b` (review follow-up, docs only). Review ACCEPT WITH CONDITIONS. **Awaiting the Principal:** C1arR-1 (IteratorIterator subclass routes: close or accept L-a), I1/I2, P1/P2 deviations, acceptance of C-1a. **C-1a not accepted yet.**
- Accepted so far: G-1b (D-553), O-1 (D-554). Not authorised: merges, push, cleanup, C-1b, other slices, PBDIGIT-450/451 implementation.

## 📍 UPDATE (2026-12-12, Session A): **D-553 — G-1b ACCEPTED; O-1 pending evidence (supplied); C-1a NOT ACCEPTED YET (Rev 2.4.12 in review)**
- **G-1b (PBDIGIT-447): accepted** with limitations (factories validate standings only; process deviations). Not merged (needs its own GO).
- **O-1 (PBDIGIT-448):** per-test RED evidence committed `c0ed33a18` (README §7): each of 11 tests RED alone against Step 0, 0 errors, reasons identical to the batch; Step 0 adds no passing behaviour; the batch's cost stated. **Awaiting the Principal's acceptance.**
- **C-1a (PBDIGIT-446):** C-1 plan **Rev 2.4.14** (`2e1da014d`; §34, §34.8, §34.9): reviewed (Rev 2.4.12 REVISE — incl. blocker R2412-1 SPL `unserialize`) and re-checked (ACCEPT WITH CONDITIONS, applied). **Ready for the Principal's rulings Q-C1-14 … Q-C1-18**, then a separate GO for the revision slice C-1a-r.
- Plan: `docs/plans/20261212-0715-newsletter-r1-acceptance-follow-up-plan.md`. Not authorised: merges, cleanup, C-1b, G-1a, G-1c, C-2, PBDIGIT-450 implementation, PBDIGIT-451.

## 📍 UPDATE (2026-12-11, Session A): **GO-1/2/3 slices implemented test-first (D-552); none accepted, none merged**
- **O-1 (PBDIGIT-448, GO-2):** branch `organisation/pbdigit448-o1` (worktree `nrna1-pbdigit448-o1`, base `e7eff1cae`): `b9d7223c3` code, `30e5f169f` evidence, `206d9e988` review conditions O1R-1..6 (O1R-7 recorded, not applied). **Awaiting the Principal's acceptance**, incl. two deviations (Step 0 not in the plan; batch RED).
- **G-1b (PBDIGIT-447, GO-3):** branch `governance/pbdigit447-g1b` (worktree `nrna1-pbdigit447-g1b`): `851aba3b7` code, `4cbb16d38` evidence, `49d6ca4d1` review follow-up (ACCEPT WITH CONDITIONS: G1bR-1 fixed test-first — belonging is Organisation's fact, K-4/T-2; G1bR-2/3/5/6 applied; G1bR-4/7 recorded). Guide `developer_guide/governance/27_…`. **Awaiting acceptance.**
- **C-1a (PBDIGIT-446, GO-1):** branch `communication/pbdigit446-c1a` (worktree `nrna1-pbdigit446-c1a`): `eb6980f99` guard, `b785caa3c` evidence (implemented by a delegated agent, verified and committed by Session A), `9892e0a48` review follow-up (REVISE: C1aR-1 blocker keyed callable arrays fixed test-first; C1aR-4 unlayered PHP fails closed; C1aR-5/6/7 applied). **C1aR-2 (Fiber, RecursiveArrayIterator::uasort/uksort, Closure::__invoke/call/bind) and C1aR-3 (runtime class names / facade aliases in callables) need a plan amendment — Principal decision.** Focused re-check of `9892e0a48` running. Plan contradictions to rule: P9 `\sprintf()` without arguments; N33/F-N4 name a non-existent function. Recorded deviation: the boundary test was generated by a script then hand-corrected (all 67 planted sources verified verbatim by the reviewer).
- **Next:** C-1a re-check → the Principal's acceptance of O-1, G-1b, C-1a; decisions on C1aR-2/3 and C1aR-4. Not authorised: merges, cleanup, C-1b, G-1a, G-1c, C-2, PBDIGIT-450 implementation (GO-4 (ii)), PBDIGIT-451.

## 📍 UPDATE (2026-12-10, Session A): **PBDIGIT-446 C-0 CLOSED (D-549); not merged**
- Branch `communication/pbdigit446-c0` (worktree `nrna1-pbdigit446-c0`): `0d0cf39f6` C-0, `626f64b77` + `21876577d` C-0b. Reviews: C-0 accept with conditions → re-check 1 (completed) → re-check 2: nothing blocks closing.
- **Carried into C-1's first RED (D-549):** the guard on tokenizer-resolved names (C0b2R-1 whitespace around `\{`, C0b2R-2 comment in `use` / lower-case folders, C0b2R-3 … 5).
- **Principal's reviewer on C-0b** (assessed an earlier state): recorded with Session A's verified response; agreed gaps added to C-1's first RED (published allowlist; exact class inventory; D-549 addendum); disagreement: do not reopen C-0 unless the Principal decides C-0c.
- **Second assessment (the Principal's reviewer):** D-549 stands, no C-0c; read-only **merge preflight done** (`docs/publicdigit/architecture/reviews/2026-12-10-pbdigit446-c0-merge-preflight.md`): clean merge, no FF possible (target advanced), no shared files, Architecture 72 failures identical to baseline by name; recommendation GO for a guarded two-parent local merge.
- **Hook verification (read-only) done** (`docs/publicdigit/architecture/reviews/2026-12-10-pbdigit446-c0-merge-hook-verification.md`): no mandatory hook on the merge path (husky pre-commit always exits 0; post-commit advisory; no merge hooks exist; `git merge` runs none); Stop hook is Claude's, AUTO-STATUS block only. Correction: 48 added + 1 modified (`bounded-contexts.yaml`, clean). Recommended: plain `git merge --no-ff` + one test-presence append.
- **MERGED (D-550):** `d3c5c0671` into `election-flow-updated`, local only; evidence `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0-merge/`. Test worktree `nrna1-pbdigit446-c0-merged` left (no cleanup authorised).
- **C-1 plan Rev 1 PROPOSED** (`docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md`; R2): C-1a name-resolving guard (php-parser `NameResolver`, the repository's established mechanism — Q-C1-1), consumer allowlist checked against A-3 `published-language.json` (empty today: the K-4/calendar/contact types are not yet listed), exact 27-class inventory, default deny; C-1b domain (D-1 … D-17). Review of Rev 1: ACCEPT WITH CONDITIONS (C1P-1 … 12) → **Rev 2** (all applied; Q-C1-6 Platform Infrastructure added); re-check of Rev 2: VERIFIED WITH OBSERVATIONS (C1P2-1 … 6) → Rev 2.1; **the Principal's reviewer: REVISE** (PR-A … PR-D; rulings Q-C1-1 … 6) → **Rev 2.2** (function/constant lookup F1–F7 verified by probe; `.blade.php` predicate; closing deferred Q-C1-7; `PersonRef` format returned Q-C1-8 — no approved source; recorded-RED rule).
- Review of Rev 2.2: ACCEPT WITH CONDITIONS (C1P22-1 … 9) → **Rev 2.3, ready for the Principal's decision**; Q-C1-8 evidence corrected (format stated in the approved S-3 design, D-446; not A-3-published) — recommendation now (c) with (b) until then.
- **The Principal's review of Rev 2.3: REVISE** (nested functions, literal `define` and dynamic invocation, unknown-origin functions, published format condition, runtime extensions, focused review) — rulings Q-C1-1 … Q-C1-8 recorded → **Rev 2.4** (F1 any nesting + literal `define`; F7 fail-closed in Domain; F4 four origins; F8 approved extension list; §14.1 no new ADR).
- Focused review of Rev 2.4: ACCEPT WITH CONDITIONS (C1P24-1 … 7) → **Rev 2.4.1, ready for the Principal's decision** (F7 structural, F9 string callables, F1 (v) eval/include, F8 incl. classes, Q-C1-9 optional denylist, D-19 PersonRef opaque).
- **The Principal's review of Rev 2.4.1: conditional acceptance** (F8 approved; Q-C1-9 YES) → **Rev 2.4.2** (F10 denylist, F11 callable policy, scope freeze). PBDIGIT-446 capability traceability table added (no step complete; steps 1–3 blocked on G-1/O-1). **G-1 plan (PBDIGIT-447) and O-1 plan (PBDIGIT-448) proposed** — on the critical path to C-2.
- Reviews: C-1 Rev 2.4.2 REVISE → **Rev 2.4.3** (F10 = exact Domain function allowlist, Appendix A, Q-C1-10); O-1 ACCEPT WITH CONDITIONS → **Rev 1.1**; G-1 REVISE → **Rev 2** (Q-G1-1 back to D-548's shape; Q-G1-4 = R by extending D-433 Q-6; Q-G1-3 designation; Q-G1-6/7 new).
- Check of the three revisions: VERIFIED WITH OBSERVATIONS → **C-1 Rev 2.4.4, O-1 Rev 1.2, G-1 Rev 2.1 — all ready for the Principal's decisions** (G-1c's answer equals K-5's today; Q-G1-3 recommends (a)+(a2)).
- **The Principal's review (2026-12-10): no GO yet.** C-1 → **Rev 2.4.5** (true scope freeze; **139** functions + Appendix B; no date class in the Domain, Q-C1-11; CE-1 … CE-9); O-1 → **Rev 1.3** (full contract: zone-free epoch µs, no fallback, unusable zone not consulted, six types, versioning, S-7 amendment); G-1 → **Rev 2.2** (exact types; (a2) stated; R = Identity's `OrganisationPersonRef` as a string; F2/F3/F7 exact; malformed vs negative). Cross-plan consistency + read-only worktree inventory recorded. Focused reviews commissioned.
- Focused reviews: C-1 Rev 2.4.5 REVISE → **Rev 2.4.6** (callable positions F10 (g), 138 functions, Q-C1-11 (a) limit stated); O-1 → **Rev 1.4 (ready)**; G-1 REVISE (D-297 purity test would break) → **Rev 2.3** (root-unit port, Q-G1-8); cross-plan doc fixed (+2 worktrees outside /tmp); backlog PBDIGIT-449.
- Re-check: all VERIFIED WITH OBSERVATIONS → **C-1 Rev 2.4.7** (higher-order callables, spread args), **G-1 Rev 2.4**, **O-1 Rev 1.4** — all ready.
- **2026-12-11, the Principal's reviewer's final review → decision package** `docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-prerequisites-decision-package.md`: C-1 **Rev 2.4.8** (Q-C1-12: drop `iterator_to_array` + `ctype_*` → 129; F10 (i) encoding/locale; D-20 typing), O-1 **Rev 1.5** and G-1 **Rev 2.5** (**publication recommendations reversed to (b): D-408 says the first importer lists**), G-1 Q-G1-3 blueprint §5.1 evidence; full read-only inventory (six worktrees). Final reviews commissioned.
- **D-552 RECORDED (2026-12-11): GO-1 (C-1a), GO-2 (O-1), GO-3 (G-1b) GRANTED; PBDIGIT-450 Rev 1.4 ACCEPTED (Q-450-1..7 = a, a, c, a, a [reading (i)], a, c); G-1 Rev 2.8 ACCEPTED.** Session A implements the three slices in separate worktrees (strict TDD). PBDIGIT-450 implementation needs GO-4 (ii) after the reviewed §5a revision.
- **Q-450-5 check (2026-12-11, after the Principal's review of `66e83a88d`):** Governance's `Organ` has no kind, so any organ with an authorising competence evaluation can establish a series. D-58 says "competent Governance organ"; D-158 says "committee" and cites D-58. **Stopped: the Principal must read D-158** ((i) = D-58's competent organ, recommended; (ii) = committee kind, a new modelling story). Step 0 TDD wording and the poisoning log entry are proposed for a reviewed revision after GO-4 (i) (GO request §5a). **No GO is recorded; Session A is waiting.**
- **PBDIGIT-450 plan Rev 1.4 + G-1 Rev 2.8 (2026-12-11, the Principal's follow-up review, Findings A–E):** independent review of Rev 1.3 REVISE (R13-1..10) applied; focused re-check ACCEPT WITH CONDITIONS (F1–F8) applied. Series refs strings only; T-6c mandatory; skeleton sentinel; G-T12 head re-check specified in G-1 (only under Q-450-7 (c)); gate: no G-1a/G-1c GO before G-1 Rev 2.8 is accepted. **Next actor: the Principal** (GO-1/2/3; GO-4 (i) + Q-450-1..7).
- **PBDIGIT-450 plan Rev 1.3 (2026-12-11, after the Principal's review PR3-1..3 and the independent review of Rev 1.2, REVISE R12-1..10 applied):** temporal semantics verified in code (`closedThrough` = completeness bound; post-close evidence visible, as for K-5); **Q-450-7** (c) recommended (G-1a/G-1c re-read the head, fail closed); T-6c; GO-4 lists Q-450-1..7; backlog PBDIGIT-451. Rev 1.3 not re-reviewed. G-1 Rev 2.7.1 (cross-reference). **Next actor: the Principal** (GO-1/2/3 separately; GO-4 (i) plan acceptance + Q-450-1..7).
- **D-551 RECORDED (2026-12-11): the architectural decisions on C-1, O-1 and G-1** (Q-C1-13 (b): `%e`/`%E` refused; Q-G1-3 (c); send authority = K-5 ∧ series established, not ended, composed inside Governance; ADR §2 item 5 / D-367 refined; C-2 never consumes K-5; PBDIGIT-450 is a prerequisite). Plans: C-1 Rev 2.4.11, O-1 Rev 1.5.2, G-1 Rev 2.7 (one close; G-1b subset §8a); **PBDIGIT-450 plan Rev 1.1** (independent review REVISE → applied). GO requests: `docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-go-requests.md` (GO-1 C-1a, GO-2 O-1, GO-3 G-1b, GO-4 PBDIGIT-450 plan acceptance → separate implementation GO). **Next actor: the Principal.** Next free decision: D-552.
- **Final decision package Rev 3 (2026-12-11, the Principal's review of the package):** C-1 → Rev 2.4.10 (Q-C1-13 `%e`/`%E`, L8, D-20 type allowlist + `final`); **G-1 → Rev 2.6: Q-G1-3 (c) recommended — the series is established by its own decision (new backlog PBDIGIT-450); send/draft = designation ∧ series established, not ended; G-1b may go first**; O-1 Rev 1.5.1 unchanged. Independent review ACCEPT WITH CONDITIONS (RV6-1 … 12) applied. Proposed record: D-551. **Next actor: the Principal** (decisions, then separate GOs; cleanup separately).
- **Final reviews (all ACCEPT WITH CONDITIONS) applied → C-1 Rev 2.4.9, O-1 Rev 1.5.1, G-1 Rev 2.5.1.** G-1: D-158 (accepted) names a separate series decision → Q-G1-3 (a) is an R1 reading; (a1) recommended over (a2) (ADR §4); new Q-G1-9 no closing in R1. /tmp cleanup removed the four /tmp M-1 worktree folders (git lists them as stale; pruning needs authorisation).
- **Next:** the Principal's decision round; then separate GOs (strict TDD first). Previously: C-1a GO (Q-C1-10, Q-C1-11); O-1 GO; G-1 decisions Q-G1-1 … 8 + GO; worktree cleanup authorisation. Implementation strict TDD first. Next free decision: D-551. G-1, O-1 separate. Next free decision: D-551.

## 📍 UPDATE (2026-12-10, Session A): **S-7 plan APPROVED (D-548); ADR accepted; PBDIGIT-446; C-0 authorised**
- Answers: Q-1 (d) Organisation `now()` (O-1); Q-13 (b) Governance authority in G-1; Q-15 (a) corrected (`outcome-unknown`); Q-4 and Q-15 amend M-TDD-01 for R1; the rest as recommended.
- **C-0 done** on branch `communication/pbdigit446-c0` (`0d0cf39f6`, worktree `nrna1-pbdigit446-c0`; not merged). Review: ACCEPT WITH CONDITIONS (C0R-1 … 9).
- **Next (the Principal):** GO for a fix-up C-0b (C0R-1 … 5, recommended also 6 … 9), then close and merge; C-1, G-1, O-1 need their own GO. Next free decision: D-549.

## 📍 UPDATE (2026-12-10, Session A): **S-7 plan Rev 2.3 PROPOSED (the Principal's reviewer on Rev 2.2); awaiting independent review**
- Q-1 → (d) Organisation's published `now()` (O-1); Q-13 → (b) Governance designation query in G-1, `sendNewsletter` for sending only; Q-15 corrected (attempt marker; `outcome-unknown`; accepted loss risk); opt-out linearised with the claim (advisory lock).
- **Next:** independent review; if accepted, D-548 (the reviewer's recommended answers), the ADR, then C-0 only (the Principal's instruction). Next free decision: D-548.

## 📍 UPDATE (2026-12-10, Session A): **S-7 plan Rev 2.2 PROPOSED — ready for the Principal's decisions Q-1 … Q-15**
- Rev 2.1 re-check ACCEPT WITH CONDITIONS (text-only); Rev 2.2 applies them: Q-15 (retry tightening, ARB-level), prerequisite rows (G-1, O-1 if Q-1 (d), Q-4 and Q-15 before C-3), Q-1 D-418 (3), Q-13 (c), crash window both sides.
- **Next, the Principal:** Q-1 … Q-15 and plan approval; then C-0 on its own GO. No implementation authorised. Next free decision: D-548.

## 📍 UPDATE (2026-12-10, Session A): **S-7 plan Rev 2.1 PROPOSED; awaiting independent re-check**
- Rev 2 re-check VERIFIED WITH OBSERVATIONS (S7R2-1 … 6); the Principal's reviewer's Rev 1 review adds no-exactly-once, transactions/concurrency, layer rules, privacy, series lifecycle. Rev 2.1 answers both (§17b); disagreement recorded on Q-1 (the clock: own adapter vs a published Organisation "now", offered as Q-1 (d)).
- **Next:** re-check of Rev 2.1; then the Principal's decisions Q-1 … Q-14. Next free decision: D-548.

## 📍 UPDATE (2026-12-10, Session A): **S-7 plan Rev 2 PROPOSED (after Rev 1 review REVISE); awaiting short re-check**
- Rev 1 review REVISE: BLOCKER S7P-1 — K-5/K-7 need Governance Domain types, which D-408 forbids listing → Q-12: a Governance prerequisite story (primitive published entries + D-368 F5/F6) before slice C-2. Also Q-13 (series in R1), Q-14 (S-7's no-entry-point constraint); clock via a Communication-owned routed adapter (D-418).
- **Next:** short independent re-check of Rev 2; then the Principal's decisions Q-1 … Q-14. Next free decision: D-548.

## 📍 UPDATE (2026-12-10, Session A): **S-7 Newsletter R1: planning GO (D-547); plan Rev 1 PROPOSED, awaiting independent review**
- Plan `docs/plans/20261210-0815-s7-newsletter-r1-plan.md`: Communication (new context); R1 per D-351 (3), D-367; open decisions Q-1 … Q-11; slices C-0 … C-5; no implementation authorised.
- Discovery: no Communication context; legacy newsletter frozen and not reusable; none of the needed published reads is listed yet; PBDIGIT-398 guard unbuilt; D-368 F5/F6 due before K-7's first consumer.
- **Next:** independent review of the plan; then the Principal's decisions. Next free decision: D-548.

## 📍 UPDATE (2026-12-10, Session A): **PBDIGIT-445 CLOSED for development and test (D-546)**
- In-force members done: M-1, K-4a.1, K-4a.2, K-4a.3, all merged locally (no push). The organisation's root audience `MembersOfScopeAsAt` exists.
- **A-9 evidenced in part** (corrected, K43R-1): open are the PBDIGIT-398 guard ("no second authority") and S-7's consumer clause.
- **Next, the Principal:** S-7 Newsletter R1 (its own plan and GO); the temporary worktrees' cleanup. Next free decision: D-547.

## 📍 UPDATE (2026-12-09, Session A): **PBDIGIT-445 close-out done (K-4a.3, D-545); awaiting review and the decision to close**
- Five-context regression on the merged `dac48a384` vs `d1726a8da`: no new failures beyond the known pre-existing set. Guide 14 part 3 (what K-4a delivers; A-9 evidenced in part — corrected by D-546; named limits).
- **Next:** the independent review; then the Principal: close PBDIGIT-445, or not; then S-7 (its own plan and GO). Next free decision: D-546.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.2 merged locally into `election-flow-updated` (D-544); in-force members M-1 + K-4a.1 + K-4a.2 all merged; no push**
- Guarded fast-forward `7362e9470` → `02c7ae6a4`; the CEH session's session-log lines kept at the end (the Principal's choice); the AUTO-STATUS block kept.
- **Next, the Principal:** the GO, or not, for **K-4a.3** (close-out: the five-context regression, PBDIGIT-445 closure); worktree cleanup. Next free decision: D-545.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.2 ACCEPTED for development and test (D-543), on branch `organisation/pbdigit445-k4a2`; not merged**
- Review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a2-independent-review.md`); the Principal: fix-up K-4a.2b, then close (D-543). K42R-1: person-store-unavailable moved out of the S4 contract into a K-4a test (Q6 still caught).
- **Next, the Principal:** the merge GO for the K-4a.2 branch; then the GO, or not, for K-4a.3 (close-out). Next free decision: D-544.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.2 implemented (test-first) on branch `organisation/pbdigit445-k4a2`; awaiting review; not merged**
- `MembersOfScopeAsAt` (root; d = local date of τ; chunks at one τ; smallest boundary; closed refusals; propagation) with `MembersOfScopeAnswer`, `MembersOfScopeRefusal`, `MemberOfScope`, `ScopeInterval`; the INV-K inventory test; the S4 contract; the PostgreSQL end-to-end test (S-5 import + real End and Suspend; pinned τ).
- Planted faults: 6 on the query, 6 on INV-K, each caught. Regression with no new failures beyond the known pre-existing set. Guide 14 part 2.
- **Next:** the independent review, then the Principal's decision; merging and K-4a.3 each need their own GO. Next free decision: D-543.

## 📍 UPDATE (2026-12-09, Session A): **GO for K-4a.2 (D-542)**
- D-542: GO for K-4a.2 (R2), with `Published/MemberOfScope.php` and `Published/ScopeInterval.php` added to §8. Dedicated worktree; test-first; stop on any integrity failure. Next free decision: D-543.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.1 merged locally into `election-flow-updated` (D-541); verified; no push**
- Guarded fast-forward `38e7f7c41` → `e66666c76`; the 84 uncommitted main-tree entries identical; the AUTO-STATUS block preserved. Verification: no new failures beyond the known pre-existing set.
- **Next, the Principal:** the GO, or not, for **K-4a.2** (`MembersOfScopeAsAt`, the INV-K inventory, the S4 contract, the PostgreSQL end-to-end test). Next free decision: D-542.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.1 ACCEPTED for development and test (D-540), on branch `organisation/pbdigit445-k4a1`; not merged**
- Review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a1-independent-review.md`); the Principal: fix-up K-4a.1b, then close (D-540). Named limits K41R-5 … K41R-7 for K-4a.2.
- **Next, the Principal:** a separate GO, or not, for merging the K-4a.1 branch; then the GO, or not, for K-4a.2. Next free decision: D-541.

## 📍 UPDATE (2026-12-09, Session A): **K-4a.1 implemented (test-first) on branch `organisation/pbdigit445-k4a1`; awaiting review; not merged**
- The port `MembershipCoveragePort` and its four Organisation-owned types (D-539); the adapter onto C2 (the only importer of the 7 Q-3 types); `referencesCarried` in all 7 implementers; the binding; the guards (allowlist + table-name ban; pinned methods; published-language listing).
- Tests: adapter 13 (the real C2), guards, PostgreSQL 4; four planted faults on the adapter each caught; regression with no new failures beyond the known pre-existing set. Guide 14 part 1.
- **Next:** the independent review, then the Principal's decision; merging and K-4a.2 each need their own GO. Next free decision: D-540.

## 📍 UPDATE (2026-12-09, Session A): **GO for K-4a.1 (D-539); D-538 corrected**
- Post-merge read-only preflight done; D-538 corrected (the DEVELOPMENT-STATUS change was the Stop hook's AUTO-STATUS block; the test-presence.jsonl append disclosed, its preservation inferred only).
- **D-539:** GO for K-4a.1 (R2), with four port-owned types added to the plan's §8 (`Application/Audience/Ports/`). Dedicated worktree; test-first; stop on any integrity failure. Next free decision: D-540.

## 📍 UPDATE (2026-12-09, Session A): **M-1 merged locally into `election-flow-updated` (D-538); verified; no push**
- Guarded fast-forward `d1726a8da` → `78418c0c0`; other sessions' uncommitted work preserved (83 entries identical; the two shared files' diffs kept). Verification: unit, Architecture, Organisation unit and the full harness show no new failures beyond the known pre-existing set.
- **Next, the Principal:** the GO, or not, for **K-4a.1** (R2). Optional: removal of the leftover temporary fault worktrees. Next free decision: D-539.

## 📍 UPDATE (2026-12-09, Session A): **M-1 ACCEPTED for development and test (D-537), on branch `membership/pbdigit445-m1-tests`; not merged**
- Review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-m1-independent-review.md`); the Principal: docs fix-up M-1b, then close (D-537). Named limits M1R-3 … M1R-6 (M1-T8) for K-4a.2 or later.
- **Next, the Principal:** a separate GO, or not, for the local merge; the GO, or not, for K-4a.1 (R2). Next free decision: D-538.

## 📍 UPDATE (2026-12-09, Session A): **M-1 implemented (tests only) on branch `membership/pbdigit445-m1-tests`; awaiting review and acceptance; not merged**
- **Authority:** the Principal's "GO for M-1" (2026-12-09), after a read-only preflight and an execution-boundary clarification (both accepted by the Principal's reviewer). Not yet recorded in the register: no D-number is created for M-1 until the Principal's decision on the review.
- **Isolation:** worktree `../nrna1-pbdigit445-m1`, base `d1726a8da`. The main tree is not touched (status byte-identical before and after).
- **Done:** M1-T4 (unit) and M1-T8 (routed PostgreSQL), plus five planted faults (M1-T4; B0 T-4 `:653`; M1-T6 `:660`; B0 T-5 `:692`; M1-T8 `:786`), each RED at its named assertion; regression shows no new failures beyond the known pre-existing set. Evidence `docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`; guide `developer_guide/membership/48_…`.
- **Next:** the independent read-only review of the M-1 commit; then the Principal's acceptance; then a **separate** GO for the local merge. K-4a.1 needs its own GO. Next free decision: D-537.

## 📍 UPDATE (2026-12-09, Session A): **In-force members: plan APPROVED (D-536), PBDIGIT-445; no slice authorised**
- **D-533:** GO to plan.
- **Discovery:** the stage = A-9 = MEM-12 (plan approved, D-491) + K-4 (no plan or code). D-354 asks for an interim root audience before S4.
- **Plan** `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md`:
  - Rev 1: review REVISE (`5919b880f`);
  - Rev 2: short check NOT VERIFIED (`65fb0abdc`; Q-C contradicted M-TDD-01);
  - Rev 2.1: re-check VERIFIED WITH OBSERVATIONS (`3e2a30843`);
  - Rev 2.2: **APPROVED (D-536), all as recommended.**
- **Slices:** M-1 (R0) → K-4a.1 (R2) → K-4a.2 (R2) → K-4a.3. Each needs its own GO.
- **EKS-85 briefing:** suspended for Session A (EKS-127).
- **Next:** the Principal's GO, or not, for slice M-1. Next free decision: D-537.

## 📍 UPDATE (2026-12-09, Session A): **S-5 COMPLETE: accepted (D-531), merged locally (D-532), verified (evidence 58); no push**
- **D-532:** read-only pre-merge assessment (READY WITH CONDITIONS), then the GO.
  - Merge `b27fb50c8`: 3 conflicts resolved as authorised; 220 files; no other session's file.
  - Verified on a temporary worktree at the merge: unit 731; Architecture 72 identical (`BoundedContextMapCompletenessTest` passes); Organisation PG 249/1120; full suite 815/15 identical, no errors.
- **D-531 limits stay in force** (evidence 57 §D/§E): PBDIGIT-444 gate; synthetic data only; no actor authorisation; pooling premise; …
- **Next:**
  - the Principal clarifies whether a further merge is meant (`election-flow-updated` → `main` is 6,350 commits; push is 1,862 ahead): a separate decision, read-only readiness first;
  - the GO, or not, to plan the next stage, **in-force members** (→ Newsletter R1 → root Forum).
- **Next free decision:** D-533.

## 📍 UPDATE (2026-12-09, Session A): **S-5 ACCEPTED for development and test (D-531); merge not authorised**
- **D-530:** Step 9, review only. The independent review: ACCEPT WITH CONDITIONS (`12fb5fc29`).
  - It reproduced Organisation PG 249/1120 and Architecture.
  - It demonstrated PBDIGIT-444 (an e-mail in the chain).
  - New items: S9-2 … S9-8.
- **Conditions recorded** (evidence 57, `75f84d1f2`):
  - the full suite re-run 815/15, identical, no errors (R8-4 totals vary per run);
  - PBDIGIT-444 updated (`f3cdd39f3`);
  - guide 13 part 9 (known limits);
  - the production gates.
- **D-531:** S-5 ACCEPTED for dev/test with named limits. NOT production-ready.
- **Next:** the Principal's decision on a local merge of `organisation/s5-thin-import-coordinator` into `election-flow-updated` (separate authorisation; no push), then main-tree verification. Then in-force members → Newsletter R1 → root Forum. Next free decision: D-532.

## 📍 UPDATE (2026-12-09, Session A): **S-5 Step 8 CLOSED (D-529); Steps 6–8 complete; Step 9 not authorised**
- **Review:** Step 8 ACCEPT WITH CONDITIONS; Steps 6–8 READY WITH CONDITIONS (`93c6c4249`).
- **D-529, fix-up 8.3b** (`f756a7732`, evidence 55):
  - the whole Organisation PG directory 249/1120 (the full isolated suite has no Organisation directory; my overclaim corrected);
  - no-contact replay data sets (R8-F4 killed);
  - Membership re-baselined at the branch point.
- **Limits carried to Step 9:** PBDIGIT-444, PBDIGIT-443, the evidence 54 deviations, R5X-6, the two reason spellings, R8-9.
- **Next:** the Principal's GO, or not, for S-5 Step 9. Next free decision: D-530.

## 📍 UPDATE (2026-12-09, Session A): **S-5 slice 8.3 done (D-527, D-528); Step 8 awaiting review**
- **D-527 GO; slice 8.3** (`1ba88c425`, evidence 53, 54):
  - R82-6: a PostgreSQL write of a mapped reason through the real CHECK;
  - 11 faults planted, all killed;
  - five-context regression identical to the baselines (full PG suite 815/15 = PBDIGIT-432 test by test);
  - the Step 9 readiness matrix: 71 covered, 15 with deviation, 1 GAP (PBDIGIT-444).
- **D-528:** F83-P1 ("a contact written on an existing record") survived every Organisation test. Stop-and-report → a new S-3 People test now kills it.
- **Observation:** R5X-5's shape case is unreachable through the submission handler (reachable through the store port only).
- **Next:** the independent review of Step 8, then of Steps 6–8. Next free decision: D-529.

## 📍 UPDATE (2026-12-09, Session A): **S-5 slice 8.2 CLOSED (D-526); slice 8.3 not authorised**
- **8.2 review:** ACCEPT WITH CONDITIONS (`2c013365f`); the production fix is sound.
- **D-526, fix-up 8.2b** (`626033fb7`, evidence 52):
  - the two spellings in the report recorded;
  - multi-capital samples;
  - `/D` on the double's CHECK;
  - the guard counts call sites;
  - the docblock narrowed.
- **R82-6, carried into slice 8.3:** a PostgreSQL write of a mapped reason (a Step 8 closing condition).
- **Next:** the Principal's GO, or not, for slice 8.3. Next free decision: D-527.

## 📍 UPDATE (2026-12-09, Session A): **S-5 slice 8.2 done (D-525); under independent review**
- **D-525:** GO for slice 8.2.
- **Done (`c7f2b109b`, evidence 51):** `ImportRowExecutor::storableReason` maps `invalid-shape:<field>` to `invalid-shape-<kebab>` before the `changed-since-attestation` write.
- **Test-first:** the double enforces the results CHECK (RED: 4 data sets plus the guard), and a guard covers all 11 validation reasons.
- **Faults:** 6 killed.
- **Regression:** 85/2829; Organisation unit 725; import guards 72; Organisation PG 248/1112.
- **Limit:** no PostgreSQL test writes an `invalid-shape` result.
- **Next:** the independent review of 8.2, then the Principal's decision and the GO, or not, for 8.3. Next free decision: D-526.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 8.1 CLOSED (D-524); slice 8.2 not authorised**
- **8.1 review:** ACCEPT WITH CONDITIONS (`518ac38a4`).
- **D-523, fix-up 8.1b** (`e106a63e8`, `c32c5a4e4`, evidence 49): attempted ends; the pre-send fingerprint pin; R53-5 split. Checked VERIFIED WITH OBSERVATIONS (`b07885f9c`).
- **D-524, touch-up** (`210269442`, evidence 50): the R81-2 witness made sound (F81-5 now killed). Evidence 50 corrects evidence 49, and the check's own R2 misreading.
- **Regression:** 80/2788; Organisation unit 720/4310. No production change.
- **Next:** the Principal's GO, or not, for slice 8.2. Next free decision: D-525.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 8.1 done (D-522); under independent review**
- **D-522:** GO for slice 8.1, test-only.
- **Done (`0620853af`, evidence 48):** 7 executor unit tests for R5X-1, R5X-2 (×3), R53-5, R5X-6 (pinned limitation; plan note in §C.3 item 3) and R6-4.
- **Faults:** 8 killed, incl. the Step 6 review's X2/X4.
- **Regression:** 77/2774; Organisation unit 717/4296. No production change.
- **Next:** the independent review of 8.1, then the Principal's decision and the GO, or not, for slice 8.2. Next free decision: D-523.

## 📍 UPDATE (2026-12-08, Session A): **S-5 Step 7 CLOSED (D-521); slice 8.1 not authorised**
- **Review:** Step 7 ACCEPT WITH CONDITIONS (`e3a3cafcb`).
- **D-520:** test-only slice 7.3 (`1a7fb7a14`, evidence 46):
  - the later day observed;
  - no re-freeze of a kept intent;
  - the intent kept after window d;
  - distinct backends;
  - row-targeted overrides;
  - the personal-data wording narrowed.
- **PBDIGIT-444 opened:** an S-3 integrity exception chain carries name and e-mail bindings; outside S-5.
- **Check:** VERIFIED WITH OBSERVATIONS (`2ae8b7cd8`).
- **D-521:** the wording corrected (`4950ff6f0`, evidence 47). Step 7 CLOSED.
- **Next:** the Principal's GO, or not, for slice 8.1. Next free decision: D-522.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 7.2 done (D-519); Step 7 under independent review**
- **Worktree `9800e255c`, evidence 45:** `ImportConcurrencyIsolationPostgresTest`, 4 tests:
  - the two-connection race;
  - two packages with one number, interleaved (S-3's refusal) and sequential (`number-already-held`);
  - organisation B unchanged row by row.
- **Faults:** 4 planted faults killed.
- **Regression:** Organisation PG 248/1104.
- **Next:** the independent review of Step 7, then the Principal's decision. Next free decision: D-520.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 7.1 done (D-518); slice 7.2 not authorised**
- **Worktree `ab3809d81`, evidence 44:** `ImportRecoveryPostgresTest`, 10 tests. Through the production wiring:
  - crash windows a–d, and window c on a later day;
  - an authority-boundary refusal;
  - an idempotency conflict;
  - C2 per row;
  - R5X-7 unreachable (the trigger and the FK);
  - no personal data.
- **Faults:** 8 planted faults killed (F71-7 after tightening my own R5X-7 assertion).
- **Regression:** Organisation PG 244/1065.
- **Next:** the Principal's GO, or not, for slice 7.2. Next free decision: D-519.

## 📍 UPDATE (2026-12-08, Session A): **S-5 Step 6 CLOSED (D-517); slice 7.1 not authorised**
- **Review:** the Step 6 review ACCEPT WITH CONDITIONS (`2eddc6049`).
- **D-516:** slice 6.3, the guard hardening (`41ac5420c`, evidence 42); verified with observations (`e60d8bc94`).
- **D-517:** "Correct wording, then close". `e199ffd2e` and `313b2f6fb`, evidence 43: the true limits of the SQL text heuristic are disclosed; heredoc reading is pinned. Step 6 CLOSED.
- **Carried:** R6-4 → slice 8.1.
- **Next:** the Principal's GO, or not, for slice 7.1. Next free decision: D-518.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 6.2 (R53-7) done (D-515); Step 6 under independent review**
- **Worktree `8af53d6f3`, evidence 41:** `execute()`'s outer catch classifies by the exception chain, so a wrapped lost lock propagates with no `end`.
- **Results:** RED, then GREEN 70/2750; unit 710/4272; Architecture 0 failures; Organisation PG 234/981.
- **Next:** the independent review of Step 6, then the Principal's decision. Next free decision: D-516.

## 📍 UPDATE (2026-12-08, Session A): **S-5 slice 6.1 (the guards) done (D-514); slice 6.2 not authorised**
- **Worktree `88fafd2ff`, evidence 40:** four new guards, test-only:
  - G-INT: no Organisation-internal import entry;
  - G-CTX: Domain and Application name no other context;
  - G-SQL: the import's SQL names only `org_import_*` tables;
  - G-PR: the executor never names `PersonReferences`.
- **Proof:** GREEN-at-once, proven by 7 planted faults on a temporary worktree, including the parent's 3 Boundary faults.
- **Regression:** Architecture 521, 0 failures (72 × 08006 not run); unit 709/4270.
- **Next:** the Principal's GO, or not, for slice 6.2 (R53-7). Next free decision: D-515.

## 📍 UPDATE (2026-12-08, Session A): **S-5 Steps 6–8 plan APPROVED (D-513); no slice authorised yet**
- **D-512:** the preparation was authorised.
- **The plan:** `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md`.
  - Rev 1 review: ACCEPT WITH CONDITIONS (`baed6b702`).
  - Rev 2 check: READY WITH CORRECTIONS.
  - Rev 2.1 (`0bfcd0784`) answers everything.
- **D-513:** Rev 2.1 approved, with J-1 … J-8 all (a). In short:
  - J-1: fix R53-7 (slice 6.2);
  - J-4: a CHECK-safe reason mapping (slice 8.2);
  - J-7: C2 asserted per row;
  - J-3: PBDIGIT-443 out.
- **Slices:** 6.1 guards; 6.2 R53-7; 7.1 recovery; 7.2 concurrency and isolation; 8.1 unit gaps; 8.2 R5X-5; 8.3 faults, regression, close-out. Each needs its own GO.
- **Next:** the Principal's GO, or not, for slice 6.1. Next free decision: D-514.

## 📍 UPDATE (2026-12-08, Session A): **S-5 Step 5 ACCEPTED AND CLOSED (D-511); Steps 6–9 not authorised**
- **Whole-step review (S5G-9):** ACCEPT WITH CONDITIONS (`7a70a9e1e`): no blocker, no major; the parts fit end to end.
- **D-511, "Accept, correct, carry":** evidence 39 (worktree `b9fe033bf`, records only) corrects evidence 38 and names the carry-overs for the Step 6–8 plan:
  - R53-7 → Step 6;
  - R5X-7, R5X-9 → Step 7;
  - R5X-1, -2, -5, -6, R53-5 and the unplanted plan faults → Step 8.
- **Next:** the Principal's authority for the S-5 Steps 6–8 plan. Next free decision: D-512.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.6 (the Step 5 close-out) done (D-510); awaiting the review of Step 5 as a whole**
- **Worktree `9a7367452`, evidence 38:** no code change.
- **Regression by name:**
  - the Step 5 unit files all OK; Organisation unit 709/4270;
  - Architecture 0 failures (72 × 08006 not run);
  - Organisation PG 234/981;
  - the full isolated suite 815 with exactly the 15 PBDIGIT-432 failures.
- **Fault audit:** 8 plan faults not planted before are planted now and all killed.
  - **Observation:** the lock-loss rule in `finish()` is caught only by two property seeds.
- **Next:** the independent review of Step 5 as a whole (S5G-9), then the Principal's decision. Next free decision: D-511.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.5 CLOSED (D-509); slice 5.6 not authorised**
- **Review:** ACCEPT WITH CONDITIONS (`859c4ef8f`).
- **D-508:** accepted with test-only conditions; PBDIGIT-443 opened (the report's snapshot consistency).
- **Follow-up:** worktree `a8046746d`, evidence 37. M1, M2, M5 and M6 killed; 15/40; PG 3/32; unit 709/4270.
- **Verification:** VERIFIED WITH OBSERVATIONS (`585ceb648`). **D-509: slice 5.5 CLOSED.**
- **Next:** the Principal's GO, or not, for slice 5.6 (the Step 5 close-out). Next free decision: D-510.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.5 (the report) implemented test-first (D-507); awaiting its independent review**
- **D-507:** GO for slice 5.5. R-1: the O-4 wording is for refused runs only. R-2: an unsubmitted package has no report.
- **Worktree `8e511e3a1`, evidence 36:** the read-only `ImportReport` and its answer types, with no edits to existing files.
- **Results:**
  - unit 709/4266;
  - Architecture 0 failures (72 × 08006 not run);
  - Organisation PG 234/979: the report matches the tables row by row; not-yet-attempted → waiting → outcome-unknown;
  - faults R1–R5 killed.
- **Next:** the independent review of slice 5.5, then the Principal's decision (D-508). Slice 5.6 is not authorised.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.4 CLOSED (D-506); slice 5.5 not authorised**
- **Review:** ACCEPT WITH CONDITIONS (`4796cb8d8`).
- **D-505:** accepted with conditions C1–C3 (test-only).
- **Follow-up:** worktree `e9e4a687b`, evidence 35. M2, M4, M9 and M10 killed; handler test 27/131; unit 694/4230; no production change.
- **Verification:** VERIFIED WITH OBSERVATIONS (`145204c5b`). **D-506: slice 5.4 CLOSED.**
- **Next:** the Principal's GO, or not, for slice 5.5 (the report). Next free decision: D-507.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.4 implemented test-first (D-504); awaiting its independent review**
- **D-504:** GO for slice 5.4. G-1: `executed` carries no counts (the 5.5 report does). G-2: the handler test uses the real executor over fakes.
- **Worktree `337cbb7f9`, evidence 34:**
  - new `ImportExecutionResult`;
  - the handler opens one `running` run after a pass, in the same lock, and runs the executor;
  - `PreCheckResult` carries the stored package; the provider is unchanged.
- **Results:**
  - unit 690/4219;
  - Architecture 0 failures (72 × 08006 not run);
  - Organisation PG 231/949, including the end-to-end pass with a no-change re-run, and the Identity-unavailable waiting path completed by a re-run;
  - faults H1–H4 killed.
- **Next:** the independent review of slice 5.4, then the Principal's decision (D-505). Slice 5.5 is not authorised.

## 📍 UPDATE (2026-12-07, Session A): **S-5 slice 5.3 CLOSED (D-503); slice 5.4 not authorised**
- Independent verification of the D-501 follow-up: VERIFIED WITH OBSERVATIONS (`b1590aa05`).
- The Principal chose "Small fix, then close". Worktree `6e2fcaa1a`, evidence 33:
  - M9b killed;
  - M9c/M9d unreachable (R set once, never cleared);
  - evidence 32's three overclaims corrected;
  - no production change;
  - `ImportRowExecutorTest` 69/2748; Organisation unit 686/4202.
- **Next:** the Principal's GO, or not, for slice 5.4. Next free decision: D-504.

## 📍 UPDATE (2026-12-05, EKS session): **PBDIGIT-430 MERGED locally** into `election-flow-updated` (merge `95dafe5bc`; accepted D-502; authorised by the Principal after the E-6 launch prompt was saved)
- Merged by the EKS session (not the implementer); conflicts in `.claude/sessions/2026-12-04.md` and this file resolved by hand, keeping both sides; story heading and status fixed at merge time; guide index row 06 updated.
- Merged tree and main tree: Organisation unit 164 OK (472 assertions); `OrganisationCalendarConversionGuardTest` 17 OK; evidence checksums 11 OK. Other sessions' uncommitted changes untouched.
- Worktrees `../nrna1-pbdigit430` and the integration worktree removed; branch `organisation/pbdigit430-iana-zone-known` deleted (fully merged). **Not pushed, not deployed; production unauthorised.** Open: PBDIGIT-440.

## 📍 UPDATE (2026-12-04, latest, Session A): **slice 5.3 accepted with conditions (D-501); C1–C3 follow-up done; awaiting its verification**
- **Review** `6a5f439ad` (verbatim):
  - R53-1: a c0 build failure was recorded as `own-store-failure`;
  - R53-2: eight surviving mutants;
  - R53-3: the property invariants were partly unexercised or guaranteed by the doubles;
  - R53-4: the fingerprint pin used only the double.
- **D-501** (`a97cd31d5`): accept with conditions; one follow-up authorised, including a behaviour-preserving extraction for M2/M10.
- **Follow-up** `4464c1678`, evidence 32:
  - C1: the intent is built outside `protect`;
  - C2: all eight mutants killed (replayed on scratch copies), plus M11 and F7;
  - C3: the property test forces each fault family; the real-adapter pin added;
  - 68/2744; unit 685/4198; Architecture 0 failures (72 × 08006 not run); Organisation PG 229/926;
  - evidence 31's two overclaims corrected.
- **Plan:** the stale Progress line corrected (S-2).
- **Next:** the short independent verification → the Principal closes 5.3 → a separate go for 5.4. **Next free: D-502.**

## 📍 UPDATE (2026-12-04, Session A): **S-5 slice 5.3 (the executor) implemented test-first; awaiting its independent review; slices 5.4–5.6 NOT authorised**
- **D-500** (`8bfa04b64`): the GO, confirmed against a stale pasted text ("GO stands").
- **Built:** `ImportRowExecutor` and `ImportRunEndFailed`, plus three architecture-test edits. Among them, the S5G-6 one-consumer tripwire closes R52-1.
- **Tables:** literal and count-pinned (R52-4). D-498 P1 (keep the intent), P2 (provisional fingerprint) and P3 (20 seeded property-based runs) are applied.
- **Tests:**
  - RED 58 (right reason) → GREEN 58/1876;
  - faults F1–F6 recorded as exact diffs with hashes;
  - Organisation unit 675/3330; Architecture 0 failures (72 × 08006 not run); Organisation PG 229/926.
- **Disclosed:** the array return shape (`ImportExecutionResult` is a 5.4 file); contract violations → `integrity`; a blank name is passed as absent; the reason-string precedence.
- **Next:** the independent review of slice 5.3 → the Principal → a separate go for 5.4. **Next free: D-501.**

## 📍 UPDATE (2026-12-04, Session O-430): **PBDIGIT-430 implemented test-first on branch `organisation/pbdigit430-iana-zone-known` (worktree `../nrna1-pbdigit430`); awaiting acceptance; not merged, not pushed**
- EKS-118 E-5: needs log → briefing `4ce54c93` → RED `020291b21` → GREEN `c15539b53`. Evidence `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/` (`00` needs log, `01` briefing, `02` use record). Guide `developer_guide/organisation/06_…`.
- **Next action (not O-430's):** the Principal's acceptance/merge decision; E-6 separately.

## 📍 UPDATE (2026-12-04, Session A): **slice 5.3 prepared; D-498 recorded; slice 5.3 not yet authorised**
- **Preparation** (`7eee551fe`): EKS `88b9c414` was REFUSED (MISSING_PACKAGE). The §H scope is confirmed.
- **D-498** (`48afd848e`):
  - P1 (a plan gap): a run-failing S-4 refusal keeps the intent; no release, no row result; the row reads outcome-unknown until a re-run;
  - P2: the recorder fingerprint at c0 comes from an executor-private provisional intent;
  - P3: seeded property-based state-machine tests in `ImportRowExecutorTest`;
  - carried: R51-5/6/9, R52-1/4/6.
- **Next:** the Principal's GO for slice 5.3. **Next free: D-499.**

## 📍 UPDATE (2026-12-03, Session A): **slice 5.2 CLOSED (D-497); slice 5.3 not yet authorised**
- **Review** `4b330f7ab` (verbatim): ACCEPT, no blocker or major. It reproduced every run and hash, and F1–F3 exactly.
- **D-497** (`9a8793448`):
  - slice 5.2 closed;
  - R52-2 fixed (worktree `271bbcc2c`);
  - R52-3 settled: Session A reproduced the exact F4 diff to `c0be0b52…`;
  - R52-1, R52-4, R52-6 and R51-5/6/9 carried into 5.3's go;
  - R52-5 stays with PBDIGIT-398.
- **Also recorded today:** D-496 (K-1, `ad643b0d2`).
- **Next:** the Principal's go for slice 5.3; Session A can prepare it first. **Next free: D-498.**

## 📍 UPDATE (2026-12-03, Session A): **S-5 slice 5.2 (recorder adapter) implemented test-first; awaiting its independent review; slices 5.3–5.6 NOT authorised**
- **Preparation:** `5a71cb1fb`. EKS `50f4be43` was REFUSED (MISSING_PACKAGE). R51-9: E is the S-3 `PersonEntry`, which the recorder never sees.
- **D-494** (`844c22cb0`): §C.4 read as `fingerprintOf(TenantId, RowIntent)`; R51-9 at 5.3 only; slice 5.2 ONLY authorised.
- **Stop condition met:** the R5 `MembershipLedgerIsolationTest` forbids naming `Membership\…\Organisational` outside Membership. **D-495** (`ed50f58ec`): the adapter file alone is admitted; PBDIGIT-398's per-symbol allowance replaces this.
- **Built** (`f7890b8ac`):
  - `AttestedMembershipRecorder`, `RecorderAnswer`, `MembershipAttestedMembershipRecorder`;
  - the binding;
  - published-language +5;
  - the caller test and R5 test admissions.
- **Tests:**
  - unit RED 11 → GREEN 12/180;
  - PG RED 6 → GREEN 6/29 (the S5G-4 stop condition did not occur);
  - faults F1–F4 caught and reverted;
  - Organisation PG 229/926; unit 617/1454; Architecture 0 failures (72 × 08006 not run).
- **Next:** the independent review of slice 5.2 → the Principal's decision → a separate go for 5.3. **Next free: D-496.**

## 📍 UPDATE (2026-12-03, Session A): **slice 5.1 CLOSED (D-493); slice 5.2 not yet authorised**
- Verification of the D-492 follow-up (`b00b2efe3`, verbatim): VERIFIED WITH OBSERVATIONS. It reran Organisation PG 223/897, unit 605/1274, `OrganisationMigrationSetTest` 4/30, Architecture 0 failures (72 × 08006 not run).
- **D-493** (`c93724bfb`):
  - the recorder-fingerprint reading of §D ratified (citation fingerprints `sha256:`; recorder `<label>:<64 hex>`);
  - slice 5.1 CLOSED;
  - V51-1: the F6 hash reproduced by Session A from the exact two-line change;
  - V51-3 and V51-4 noted. The carry-forwards are named in the plan's implementation notes.
- Guide 12 status: worktree `ec1c95e56`.
- **Next:** the Principal's go for slice 5.2 (the recorder adapter over S-4) when ready. EKS: no input (the Organisation context has no package). **Next free: D-494.**

## 📍 UPDATE (2026-12-03, Session A): **slice 5.1 review ACCEPT WITH CONDITIONS; D-492 recorded; test-only follow-up done**
- Review `fcdc261c8` (verbatim): R51-1 (the trigger's composite rule untested), R51-2 (evidence 28 §B.3 overstated); observations R51-3 … R51-10.
- **D-492** (`b064d5671`): accepted with conditions; a test-only follow-up in slice 5.1's own files authorised.
- **Follow-up** `8f6307b8d`, evidence 29:
  - R51-1: release-plus-change cases, including NULL ↔ value; faults F5 (the comparison removed) and F6 (row-constructor NULL semantics) caught and reverted; the migration hash is unchanged;
  - R51-2: corrected in evidence 29;
  - R51-3: the runs' own trigger pinned on CASCADE, in the new test;
  - R51-4: `ImportStoreUnavailable` + 23503;
  - R51-10: one guide line.
  - Organisation PG 223/897. No production change.
- **Next:** the Principal closes slice 5.1 (or asks for verification first), then a separate go for 5.2. **Next free: D-493.**

## 📍 UPDATE (2026-12-03, Session A): **S-5 slice 5.1 (row store, migration 500600) implemented test-first; awaiting its independent review; slices 5.2–5.6 NOT authorised**
- **Built** (worktree `../nrna1-s5`, `249dc48c1`): `RowIntent`, `RowResult`, `RowWaitingReason`, `RunFailureReason`; port `ImportRowStore` + `StoredRowIntent`, `RowResultRecord`; `PostgresImportRowStore`, `RoutedImportRowStore`; migration `2026_12_04_500600`; provider binding; evidence 28; guide 12.
- **TDD:** unit RED 36 → GREEN 36/49; PostgreSQL RED 22 (right reasons) → GREEN 23; faults F1–F4 caught and reverted (full hashes). Regression: Organisation PG 221/882; Organisation unit 605/1274; Architecture 0 failures (72 × 08006 not run); `OrganisationMigrationSetTest` 4/30.
- **The Principal's decisions 2026-12-03:** (1) two port record types (S5G-7 extension); (2) a stop condition met in regression (the new FKs make a plain TRUNCATE of a parent return 0A000 before its trigger) → the two accepted Step 3 tests use `TRUNCATE … CASCADE` (§H extension).
- **Disclosed:** the recorder-fingerprint CHECK reading (`<label>:<64 hex>`, not `sha256:`).
- **Next:** the independent read-only review of slice 5.1 → the Principal's decision → a separate go for slice 5.2. MEM-12 M-1 not started (waits for S-5). **Next free: D-492.**

## 📍 UPDATE (2026-12-03, Session A): **Step 5 plan Rev 1.4.1 and MEM-12 plan Rev 2.3 committed (candidates); D-491 draft updated; short checks running; no implementation authorised** *(superseded above: D-491 recorded)*
- **Rev 1.4.1** (`779e0559f`): F14-1 (the §G F11-6 test outcomes) and F14-2 (the §H file list). No other change.
- **Rev 2.3** (`e21120fcf`):
  - M22R-1: the T-4 fault opens A's database explicitly; RED at :653 in the B iteration;
  - M22R-3: positive GREEN for M1-T8;
  - M22R-4/5: wording;
  - M22R-2: M1-T6's premise corrected and **placed under decision gate G-M1T6** (option A recommended; B stands until decided).
- D-491 draft updated (P-5′ = the M1-T6 decision; P-8). Uncommitted, not recorded.
- **Next:** the short checks → the Principal: D-491 (including G-M1T6), MP:35, approval of Rev 1.4.1 → slice 5.1's separate go. **Next free: D-491.**

## 📍 UPDATE (2026-12-03, Session A): **Step 5 plan Rev 1.4 and MEM-12 plan Rev 2.2 committed (candidates)** *(superseded above)*
- Review reports committed: `48b3e7deb` (Rev 1.3) and `ea0672ba3` (Rev 2.1).
- **Rev 1.4** (`8d3621564`, §P):
  - one lock-loss rule for every `end(failed)` attempt: a new `ImportLockLost`, with the original as `previous` and the secondary's message carried; checked against the existing types;
  - the remaining F13 text fixed.
- **Rev 2.2** (`cb71061bd`, §22):
  - M1-T8: only `closed_through` advances; four bindings; named tables on each routed connection; valid while `NoDueScheduledResignations`;
  - the T-4 fault in `findByHolder`, RED at :653/:654;
  - M1-T6 made precise with a substituted source;
  - the tests go into `MembershipThroughRoutingTest`;
  - repeatable INV-K inventories.
- D-491 draft: `docs/publicdigit/reviews/2026-12-03-pbdigit433-d491-draft-principal-decisions.md` (uncommitted; awaits confirmation).
- **Next:** the short checks (reports saved, not committed) → the Principal confirms D-491 and approves both plans (and MP:35) → a separate go for slice 5.1. **Next free: D-491.**

## 📍 UPDATE (2026-12-03, Session A): **D-490 recorded; Step 5 plan Rev 1.3 and MEM-12 plan Rev 2.1 committed (candidates)** *(superseded above)*
- D-490 (`e55048a8b`):
  - S-5: S5G-7 attribution; the broader outcome-unknown trigger; one `end(failed)` attempt; a lock loss is never a store failure.
  - MEM-12: INV-K owned by Organisation (establishment and preservation); a routed read-only check in M-1; M1-T1 dropped; least-privilege guard scope; PQ-1 … PQ-8 preserved.
- Commits:
  - Rev 1.3 `fbe0c1c84`; Rev 2.1 `1f088a8d1`;
  - review reports `b9e25e6c3` and `4e0de68f3`;
  - PBDIGIT-398 pointer `0282ffc83`.
- **Next:** the fresh focused reviews (reports saved, not committed) → the Principal approves the plans → a separate go for slice 5.1. **Next free: D-491.**

## 📍 UPDATE (2026-12-03, Session A): **Step 5 plan Rev 1.2 and MEM-12 plan Rev 2 committed (candidates)** *(superseded above)*
- The reviews were committed: the Rev 1.1 focused check, ACCEPT WITH CORRECTIONS (`41f8ff71e`); the MEM-12 Rev 1 review, REVISE (`0a314a15f`).
- The Principal's decisions: the extra Step 4 test edits fall under S5G-7 (not Q-A). For MEM-12: no C1 completeness; PBDIGIT-398 canonical with least privilege; M-1 waits for S-5; M-2/M-3 deferred; A-9 is shared with K-4, with no screen.
- **Step 5 Rev 1.2** (`a6e2a754b`, §N F11-1 … F11-10). **MEM-12 Rev 2** (`f10d20624`, §16 M12R-1 … M12R-17; INV-K stated, owner proposed, no option selected).
- **Next:** the fresh reviews of both (reports saved, not committed) → the Principal's approvals; slice 5.1 needs its own go. **Next free: D-490.**

## 📍 UPDATE (2026-12-03, Session A): **D-489 recorded; Step 5 plan Rev 1.1 and MEM-12 plan Rev 1 committed (candidates)** *(superseded above)*
- D-489 (`212daa2bf`): S5G-1 … S5G-9 as recommended (S5G-2 = (c)); G3 superseded for Step 5; D-486 O-2 closed as historical; the end-to-end proof starts with the attested import; authorised slices commit their own files; MEM-12 planning only.
- The Step 5 plan review was committed verbatim (`f26c26271`). **Rev 1.1** (`b4754f0cb`) traces S5R-1 … S5R-16 (§M), plus the Step 4 plan's dated clarification.
- **MEM-12** plan Rev 1 (`30d287712`) builds on B0: C2 is the read, consumed only via Organisation K-4 (CR-02, D-210). It raises Principal questions PQ-1 … PQ-8.
- **Next:** the Principal commissions a focused check of Rev 1.1 and a review of the MEM-12 plan; then approves Rev 1.1 and, separately, gives slice 5.1 its go. **Next free: D-490.**

## 📍 UPDATE (2026-12-03, Session A): **S-5 Step 4 ACCEPTED AND CLOSED (D-487); Step 5 plan CANDIDATE Rev 1 drafted (D-488, plan only)** *(superseded above)*
- D-487: M-1 closed on evidence 27; Step 4 accepted and closed. D-488: drafting the Step 5 EP-01 plan only.
- Plan: `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` (Rev 1, CANDIDATE). R2 (classifier); EKS briefing refused `MISSING_PACKAGE` (expected). It carries the Q8 items, O-1 and O-4. Slices 5.1–5.6; gates S5G-1 … S5G-9.
- **Disagreement on record (S5G-2):** the Q8 wording "today per intent" conflicts with parent §6.4 (D-457: "read once at the pre-check and used for every intent created in that run"). Recommended (c): pass the pre-check `today` explicitly, so the value the date checks proved is the value recorded.
- **Next:** the Principal commissions an independent review of Rev 1, then decides S5G-1 … S5G-9 and approval. **Next free: D-489.**

## 📍 UPDATE (2026-12-03, Session A): **S-5 Step 4 ACCEPTED WITH CONDITION M-1 (D-486); M-1 corrected (evidence 27, `1e022413d`)** *(superseded above)*
- The independent review of Step 4 as a whole returned ACCEPT WITH CONDITIONS, with no BLOCKER or MAJOR. It is committed with D-486 (`2be5bf306`).
- M-1: the story's Step 4 checklist was stale, and evidence 26 §H overstated the consistency check. Both are corrected, and evidence 26 is preserved. Lesson: reread each record whole, not just search for the fragments being replaced.
- **Next:** the Principal closes M-1; then decides separately on drafting the Step 5 plan (carrying the review's Q8 items). **Next free: D-487.**

## 📍 UPDATE (2026-12-03, Session A): **S-5 slice 4.5 (Step 4 close-out) DONE (D-485)** *(superseded above)*
- Regression by name: Organisation unit 569/1225; Architecture 0 failures (72 × 08006 not run); Organisation PostgreSQL 198/757; full default 815 with the 15 baseline failures identical by name, 0 errors.
- Audit: 19 Step 4 production hashes match their evidence; G7 file list holds; Governance reached only through the translating published-language adapter; no `gov_` table; no outside caller. No production change.
- *(superseded above)*

## 📍 UPDATE (2026-12-03, Session A): **S-5 slice 4.4 ACCEPTED AND CLOSED (D-484)** *(superseded above)*
- Scope A confirmed (PublicDigit S-5). The independent remediation verification returned ACCEPT (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-slice4-4-remediation-verification.md`; reruns 13/90, 198/757, unit 19/103). F-1 and F-2 are closed; O-6 and O-7 are done.
- OBS-1 (K2's count covers the handler test only; the 7 command-test failures are an inference) and OBS-2 (cosmetic wording) are recorded in D-484.
- **Next:** a separate Principal decision on slice 4.5 (Step 4 close-out: full default suite, records consolidation, Step 4 independent review). A context-map reconciliation is backlog-only, if requested. **Next free: D-485.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.4 ACCEPTED WITH CONDITIONS (D-483); F-1/F-2/O-6/O-7 addressed** *(superseded above)*
- F-1: three PostgreSQL end-to-end refusals (GREEN at once; tests only). F-2: evidence 25 with the exact K1–K10 changes (K3's 4 failures reconciled). Organisation PostgreSQL 198/757 passed. No production change.
- **Next:** the Principal decides on closing 4.4 (optionally after an independent check of the remediation); then 4.5 separately. **Next free: D-484.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.4 DONE (D-482)** *(superseded above)*
- `ExecuteAttestedImport` (validated before any lock), `ExecuteAttestedImportHandler` (plan §C order, early stop, today once, refused run recorded with RunInputs, no run on pass, failures propagate), `PreCheckResult`, `RegisterPackage::isPackageId`. R42-5 pinned at both hand-offs. RED→GREEN; faults K1–K10 caught (hash-verified). Organisation unit 569, Organisation PostgreSQL 195 (end to end 10/66), Architecture 0 failures (72 × 08006). Evidence 24, guide 11.
- **Next:** independent review of 4.4 (Principal to commission); 4.5 (close-out, full default suite, Step 4 review) only with separate authorisation. **Next free: D-483.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.3 ACCEPTED AND CLOSED (D-481)** *(superseded above)*
- The fresh independent verification of the remediation was ACCEPT (no BLOCKER, MAJOR or MINOR; OBS-1 to OBS-3 need no action), with all suites rerun and passing; it is committed with D-481. Step 4 so far: 4.1 closed (D-475), 4.2 closed (D-478), 4.3 closed (D-481).
- **Next:** the Principal's separate decision on slice 4.4 (command and handler; R42-5 a test invariant), D-482. **Next free: D-482.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.3 ACCEPTED WITH CONDITIONS (D-480)** *(superseded above)*
- R43-2 message (text only, test-first), O-3 per-column CHECK tests (Q1–Q3 each caught by its own column, migration hash restored), R43-3 guide 09, evidence 23 (R43-1, O-1, O-4, O-5). Regression: unit 532; PostgreSQL inputs 27/108, lock 29/108, Organisation 185/667; F3 rerun 6/17/105; Architecture 0 failures (72 × 08006 not executed).
- **Next:** fresh independent verification of the remediation (Principal to commission) → D-481 (closure) → separately D-482 (4.4). **Next free: D-481.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.3 DONE (D-479)** *(superseded above)*
- Migration 500500, `RunInputs`, `open(…, RunInputs)`, the S5S3F-6 fix, the Step 3 test edits; under F1 (identity tests with a valid transition) and F2 (per-case transaction discipline). Real PostgreSQL: trigger-before-CHECK and the `\v` reading proven. Faults P1–P3, M1–M5 caught. Organisation unit 531, Organisation PostgreSQL 182, F3 suites 6/17/105 passed, Architecture 0 failures (72 × 08006). Evidence 22.
- **Next:** independent review of 4.3 (Principal to commission); 4.4 only with separate authorisation. **Next free: D-480.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.2 CLOSED (D-478)** *(superseded above)*
- D-478: the 4.2 conditions closed on evidence 21 (checked point by point; implementer's evidence, no further review needed per the Principal). The 4.3 readiness review is saved (no open design question; Rev 2.3 suffices). Its controls F1 (identity tests with a valid transition and a pinned message), F2 (per-case transaction discipline), F3 (three extra harness suites) apply to any 4.3 authorisation. F11 is recorded only.
- **Next:** the Principal's separate decision on slice 4.3. **Next free: D-479.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.2 ACCEPTED WITH CONDITIONS (D-477)** *(superseded above)*
- Review saved (`b869cd2bd`). R42-2: GB-4 near-equality test proven by planted trim (6 RED) and case-fold (5 RED) faults, hash before = after. R42-5 is a 4.4 test invariant (plan clarification 6). Organisation unit 478.
- **Next:** the Principal confirms closure of 4.2's conditions; then the independent Slice 4.3 readiness review (commission prepared by the Principal); 4.3 only with separate authorisation. **Next free: D-478.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.2 DONE (D-476, `8ca004a28`)** *(superseded above)*
- `PreCheckRefusal` and the pure `ImportPreChecks` (C-1, GB-4, dates stages), test-first: RED → GREEN (3/13, 29/43), faults G1–G8 caught, Organisation unit 472, Architecture 0 failures (72 × 08006 not executed); no DB-facing code, PostgreSQL not run. D-473 G4 now fully met (`CalendarRefusal` `cases()` pinned 3). Evidence 20 (incl. §G process incident), guide 11.
- **Next:** the Principal reviews 4.2; slice 4.3 (migration 500500, real-PostgreSQL proof mandatory) only with separate authorisation. **Next free: D-477.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.1 CLOSED (D-475)** *(superseded above)*
- Independent verification of C1–C3: VERIFIED WITH CONDITIONS (saved in `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-conditions-verification.md`); V1 (stale DEVELOPMENT-STATUS sentence) and V2 (attribution of the three status edits to `6cfe7b448`, in the story) corrected; D-475 closes 4.1.
- Observations only: OBS-S41-IDX (shared git index; no rule; stage and commit in one step), O-1, O-2.
- **Next:** the Principal decides on slice 4.2. **Next free: D-476.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 slice 4.1 ACCEPTED WITH CONDITIONS (D-474); C1–C3 corrections evidenced (evidence 19)** *(superseded above)*
- Independent review of 4.1: ACCEPT WITH CONDITIONS (F41-1 … F41-7 MINOR), saved in `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-independent-review.md`.
- Corrections (worktree, on `4ebb12341`, not amended): GB-4 ten-value test (planted swap RED); boundary test moved to `OrganisationImportBoundaryTest.php`; `OrganisationImportCallerTest.php` added (planted caller RED); evidence 19 corrects evidence 18 (12 of 14; range ends unit-only, accepted; G6 techniques; `cmp` only after F7). Story, DEVELOPMENT-STATUS, roadmap and TODO updated. No production change.
- **Next:** the Principal confirms closure of 4.1 and decides on 4.2. **Next free: D-475.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 Step 4 plan Rev 2.3 APPROVED (D-473, `5e2a21d89`); slice 4.1 DONE (`4ebb12341`); slice 4.2 NOT authorised** *(superseded above)*
- **D-473:** gates G1–G7 decided (G2a as design, real-PostgreSQL proof mandatory in 4.3; G4 conditional on the `cases()` tests; G6 option (a); G7 the enumerated files only); D-460 (c) read as the published C-1 types. **Only slice 4.1 was authorised.**
- **Slice 4.1** (worktree `../nrna1-s5`, `4ebb12341`): `AttestedPart`, the `AttestationReads` port and answers, `GovernanceAttestationReads` over Governance's published C-1/GB-4, binding, +7 published-language entries (ceilings 219/286 unchanged), the G6 test-only fixture (every seed confirmed through real C-1). RED/GREEN on the harness; faults F1–F7 caught; Organisation unit 439, Organisation PostgreSQL 158, Architecture 0 failures (72 × 08006). Evidence 18, guide 11. The `CalendarRefusal` `cases()` test is slice 4.2's (G4 met for C-1/GB-4 only).
- **Next:** the Principal's review of slice 4.1; slice 4.2 only on a separate authorisation. No merge, no push. **Next free: D-474.**

## 📍 UPDATE (2026-12-02, Session A): **S-5 (PBDIGIT-433) Step 3 ACCEPTED as a whole (D-469); Step 4 not authorised** *(superseded by the entry above)*
- **Branch** `organisation/s5-thin-import-coordinator` (worktree `../nrna1-s5`): development and test only; **not merged**. The branch holds 18 S-5 commits plus another session's EKS-119 hook propagation `e97f3612d` (recorded, not S-5).
- **Accepted:**
  - Step 1 (D-458) and Step 2 (D-459);
  - Step 3: 3.0 lock premise, 3.1 submission (both named in D-469), 3.2 store (D-460), 3.3 run lock and lifecycle (closed D-464), 3.4 holdings from Organisation's own person records (closed D-467), 3.5 close-out `b925d53c8` (evidence 16);
  - independent reviews for every Step 3 sub-step and the close-out (`573cab39c`).
- **Last full PostgreSQL suite:** 815 tests; only the 15 PBDIGIT-432 baseline names (evidence 12 §8); 0 errors. The Organisation directory runs separately: 144 OK.
- **Open observations** (not conditions): S5S3-13 (cause unknown), S5S3-11, S5S3F-4, S5S3F-6, S5S4-3 … S5S4-5, the assertion-count variance, and PBDIGIT-439 (NUL; not authorised). Register: evidence 16 §G and evidence 17.
- **Next:** Step 4 (attestation reads and pre-checks; plan first) only with the Principal's authorisation → Step 5 (execution, write-ahead intents, report) → Steps 6–9 → S-5 acceptance → a separately authorised merge. The roadmap is frozen.
- **Next free: D-470.** (Story numbers: check `docs/publicdigit/backlog/` before use; other sessions take them.)

## 📍 NOTE (2026-11-30, EKS session): **PBDIGIT-209 implemented (`cad6ec552`), reviewed ACCEPT WITH CONDITIONS, closure records done, awaiting Principal acceptance**
- **The legacy pay route records a fee payment again:** an additive migration plus service and listener fixes.
- ⛔ **The migration is on HOLD:** it must not be signed or applied where real payments are recorded until **PBDIGIT-436** (one payment → 3 Income rows) is fixed. Root cause: **PBDIGIT-437**, platform-wide listener double registration through `withEvents(discover: [])`; Login and Registered are affected too.
- **Also:** PBDIGIT-438 (two parallel payment capabilities), Q9 → PBDIGIT-167, and new evidence in PBDIGIT-322.
- `docs/publicdigit/TODO.md` is generated (`publicdigit-todo-sync.php`): edit sources, never the file.

## 📍 UPDATE (2026-11-27, latest, Session A): **D-427: DB-4 resolved (A′, a synthetic pilot organisation; I-6 go for dev/test)**
- **D-428** adds safeguards to D-427; story **PBDIGIT-419** covers S-6. **D-429:** S-6 plan Rev 1 approved; S-6a and S-6d authorised.
- **S-6a DONE:** accepted (**D-430**), merged `98256ccb8`, main-tree verified (Architecture: only the 4 known failures; Identity + Platform unit 227 and PostgreSQL 219 OK). Worktree `../nrna1-s6a` can be removed on a go.
- **GB-1 DONE:** accepted (**D-432**), merged `ff7adc131`, main-tree verified. Worktree `../nrna1-gb1` can be removed on a go.
- **S-6 plan Rev 2 APPROVED (D-433).** **S-6c-1 (founding step 6) ACCEPTED (D-434), merged `b93c5fe7e`, main-tree verified** (evidence 36). **S-6d (the claim-redemption page) ACCEPTED (D-435), merged `58a0aee18`, main-tree verified** (evidence 16). **D-436: S-6c-2 split** — **S-6c-2a ACCEPTED (D-437), merged `639032214`, main-tree verified: A-2 (the founding registrar's first sign-in) is met for the synthetic pilot.** S-6c-2b (the command) deferred. **D-438: the minimum Membership gate decided** — first Membership slice **S-4** (attested import); P3 met by P3a; **D-439: the S-4 design approved (T-1 … T-6 = (a); caller-supplied recording date, so S-6e is not a prerequisite) and S-4 authorised** (dev/test, test-first, own worktree). **S-4 (RecordAttestedMembership) ACCEPTED (D-441)**, merged `60ce8d932`, main-tree verified (evidence 14); review fixes under D-440; worktree and branch removed after the merge check. **The first Membership capability on the minimum path is built** (inert until S-5; tripwire). **Follow-up:** add the guide-45 row to `developer_guide/membership/00_index.md` once another session commits its pending guide-44 row there (withdrawn from the S-4 merge so as not to touch that uncommitted change). **D-442: next steps ordered GB-4 → S-3 → S-6e → S-5 (thin) → MEM-12 standing → S-7; MEM-12 no longer before S-5; S-2b deferred. GB-4 design accepted and implementation authorised (D-443); **GB-4 ACCEPTED (D-444)**, merged `990143a44`, main-tree verified (review ACCEPT WITH CHANGES, GB4-1 … GB4-11 fixed test-first; story PBDIGIT-425 done; D-403's S-5 prerequisite met); branch `governance/gb4-by-package-conflict-read` and worktree `../nrna1-gb4` **kept** until removal is authorised. **S-3 (Organisation person record) ACCEPTED (D-448)**, merged `509256d3b`, main-tree verified (plan D-446; review follow-up D-447; PBDIGIT-427 done; worktree `../nrna1-s3` kept). **D-445:** root-Forum R1 gate decided (posting in the minimum, moderation minimum only, one slice). **Next: the S-6e gate (the organisation's "today") per D-442.** New backlog **PBDIGIT-426** (Domain: attest content strings only; not authorised). **PBDIGIT-424** (records correction) when convenient. **D-449:** S-6e narrowed to the calendar-recording authority + time zone; plan Rev 1 candidate awaits independent review and Q-E1 … Q-E5. **D-450 (records the Principal's act of 2026-11-29, EKS-108 `2a538ea57`):** GB-5 / MEM-12 **B0** plan Rev 3 approved with B-1/B-2; story **PBDIGIT-429**; implementation by the EKS-108 implementing session, subject to the database-isolation gate; **D-451:** B0 may run before S-5 (plan F-1; B0 only; D-442 otherwise unchanged) → the EKS-108 implementing session may now be commissioned. **S-6e:** plan **Rev 2.1** (independent review of Rev 1 and independent validation of Rev 2, both APPROVE WITH CHANGES, applied); **approved by D-452** (all answers as recommended); **implementation authorised** test-first in `../nrna1-s6e`, stop for acceptance. **PBDIGIT-430** recorded (zone-rules `isKnown`, outside S-6e). **S-6e implemented** on branch `organisation/s6e-calendar-recording-authority` (worktree `../nrna1-s6e`); independent implementation review ACCEPT WITH CHANGES; **all findings fixed test-first (D-453)**; awaiting the Principal's acceptance, then merge. **PBDIGIT-432** recorded (15 pre-existing PostgreSQL failures, identical before S-6e). **S-6e ACCEPTED (D-454), merged `555742730`** (main-tree verified: unit, Architecture, Organisation PostgreSQL 65 OK, full suite only PBDIGIT-432's 15; worktree `../nrna1-s6e` kept). **S-5:** inventory done; **scoped (D-455)**, story **PBDIGIT-433**; next: the tactical design plan. **B0 (PBDIGIT-429) ACCEPTED (D-456)**, merged `9229c4afd`, main-tree verified (815 tests, B0's 6 pass, only PBDIGIT-432's 15); guide-46 index row pending the other session's guide-44 row. **S-5 plan Rev 2.1 APPROVED (D-457)** after an independent review (Rev 1 rejected) and validation (Rev 2); implementation authorised test-first in `../nrna1-s5`, stop for acceptance. **Next free: D-458, PBDIGIT-434.** The merged worktrees and branches of S-6a, GB-1, PL-13 P2/P3a, S-6c-1 and S-6d were removed on the Principal's go (2026-11-27), each after checking it was fully merged into `election-flow-updated`. PBDIGIT-421 records 17 pre-existing legacy committee test failures.
- **Next:** the GB-1 independent review; then acceptance, merge, and the S-6 plan Rev 2 (S-6c, S-6e). S-6d stays authorised. **Next free: D-432, PBDIGIT-422.**
- **Production** still needs a real pilot with its own D-200 (4) acceptance, PI-17b and D-200 (5).

### Earlier: **D-426: P3b deferred in full (PBDIGIT-418); PBDIGIT-416 DONE; the calendar code for the minimum target is complete**
- **D-426:** P3b-1 is deferred together with P3b-2, because nothing in the minimum target consumes it. Consumers take `GovernanceDays::dayOf(OrganisationCalendarQuery::today())` within their own slices.
- **Next gate: DB-4** (name the pilot organisation and accept its D-200 (4) risk), then I-6, then S-6 with D-416. **No implementation is authorised.** **Next free: D-427, PBDIGIT-419.**
- **Pending cleanup (needs a go):** the worktrees `../nrna1-pl13-p3a` and `../nrna1-pl13-p2`.

### Earlier: D-423 minimum target; P2 ACCEPTED (D-424) and MERGED (`c18cdf2e1`); P3b split (D-425)
- **D-423:** the minimum target is Membership → Newsletter → a root-level knowledge-sharing Forum (amends D-411 §8 and D-351's order). Source: the minimum target dependency audit.
- **P2:** accepted, merged and verified in the main tree (Architecture only the 4 known failures; PostgreSQL 117 + 256 OK).
- **D-425:** P3b-1 (Governance `OrganisationDays.today`) authorised; P3b-2 (the `UnitsAsAt` existence boundary) deferred.
- **Next after P3b-1:** DB-4 (the root blocker); then D-416 with S-6. **Next free: D-426, PBDIGIT-418.**

### Earlier: PL-13 P2 implemented in a worktree (PBDIGIT-416)
- **Branch:** `organisation/pl13-p2-calendar-store` (worktree `../nrna1-pl13-p2`), base `b64cace64`.
- **What:** the Organisation calendar store (migration `…_500100`), IANA rules, the database clock, `today()`, `OrganisationServiceProvider`; guide `organisation/03`; evidence `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/`.
- **Next (each a separate go):**
  1. an independent review;
  2. Principal acceptance;
  3. a merge go.
- **P3b NOT authorised. Manifest untouched (PBDIGIT-414). DB-4 still open.**

## 📍 NOTE (2026-11-27, EKS session): **PBDIGIT-417 taken** (renewal-reminder mailable missing; recorded only, not authorised; from EKS-73 run 1). PBDIGIT-415 gained a further finding (status vocabulary). **Next free: PBDIGIT-418.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P3a MERGED (`3ef8b165b`) and verified in the main tree (PBDIGIT-416)**
- **The merge:** `--no-ff` of `1f9dd7291`, after the hook-generated §0 block was committed (`60e20e12b`); no conflict.
- **Main-tree Architecture:** 413 tests, only the 4 known PBDIGIT-358 failures; P3a set 42 OK; Governance regression 621 OK.
- **Kept, pending a cleanup go:** the worktree `../nrna1-pl13-p3a` and the branch `governance/pl13-p3a-governance-days`.
- **Next:** a **P2 go** (the Organisation calendar store). P3b NOT authorised. DB-4 still open. Next free: D-423 and PBDIGIT-417.

### Earlier the same day: P3a accepted (D-422)
- **Branch:** `governance/pl13-p3a-governance-days` (worktree `../nrna1-pl13-p3a`).
  - **Commits:** implementation `5cf82b87e`; review `767143294`; follow-up `62cf6214e`.
- **What:** `GovernanceDays::dayOf` / `dateOf` (D-412, D-415) and the I-2 guard; guide `governance/24`; evidence `docs/publicdigit/governance/evidence/2026-11-27-pl13-p3a/`.
- **Next:** a **merge go** (a base check, then the main-tree Architecture run: only the 4 known failures allowed).
- **P2 and P3b NOT authorised. DB-4 still open. Next free: D-423 and PBDIGIT-417.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 plan ACCEPTED (D-421); two-phase `UnitsAsAt` = D-420**
- **The accepted plan:** `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`, Rev 2.3 (story PBDIGIT-416).
- **D-420:**
  - `prepare(organisation): UnitsView` runs before the decision lock and sources the facts itself;
  - the pure `UnitsView::asAt(day): UnitsAnswer` runs inside the lock;
  - it replaces D-297 (3)'s shape and binds S4 (D-276, D-280).
- **Implementation is NOT authorised.** Next: **a P3a go** (the pure date ↔ `Day` conversion).
- **DB-4 is still open. Next free: D-422 and PBDIGIT-417.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 candidate plan Rev 2.3 (PBDIGIT-416): ready for the Principal's acceptance**
- **Three independent reviews** done; the last, on Rev 2.2, was ACCEPT WITH CHANGES (`961a3d816`) with no blocker.
- **Rev 2.3** addresses R2-1 … R2-10 (text and specification only).
- **Draft decision for D-420** (plan §16): the two-phase `UnitsAsAt` replaces D-297 (3)'s shape and binds S4 via D-276 / D-280. **To be recorded by the Principal together with plan acceptance.**
- **Next:**
  1. plan acceptance plus D-420;
  2. a separate P3a go.
- **DB-4 is still open. Next free: D-420 and PBDIGIT-417.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 candidate plan Rev 2.2 (story PBDIGIT-416)**
- **Second review** of Rev 2.1: ACCEPT WITH CHANGES (`8ee5b8aec`).
- **Rev 2.2:**
  - **N-1:** `UnitsAsAt::prepare(organisation): UnitsView` runs before the lock and sources the existence start itself; the pure `UnitsView::asAt(day): UnitsAnswer` runs inside the lock. No caller passes an Organisation fact.
  - **N-2:** P2 never touches `manifest.json`; the proposed entry goes in the evidence; the manifest belongs to PBDIGIT-414.
  - **N-3 … N-8** are addressed; the acceptance criteria are restored.
  - **R-12:** S4 must argue view freshness in its own plan.
- **Not accepted; nothing authorised.** Next: a **focused independent review of Rev 2.2**, then acceptance, then a P3a go.
- **DB-4 is still open. Next free: D-420 and PBDIGIT-417.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 candidate plan Rev 2.1 (the D-356 correction)**
- **The correction:** the pre-existence refusal is in the interim `UnitsAsAt` (D-356), with the extended contract test (D-336 (3)).
  - New signature: `asAt(organisation, day, ExistenceStart): UnitsAnswer`.
  - `EstablishOrganHandler` and `AttachUnitHandler` read `OrganisationDays::existenceStart` **before** `pipeline->run`, so nothing is read inside the lock (D-339).
  - `RecordingPipeline` is unchanged.
- **Trackers:** DEVELOPMENT-STATUS §D and register FWJ-GB3 / PL-13 updated.
- **Not accepted; nothing authorised.** Next: the **second independent review**, then acceptance, then a P3a go.
- **DB-4 is still open. Next free: D-420 and PBDIGIT-416** (PBDIGIT-415 taken 2026-11-27 by EKS pilot 2: legacy members cannot be reconstituted as domain Members; PBDIGIT-384 DONE).

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 candidate plan Rev 2 (review F-1 … F-12 addressed); D-419; PBDIGIT-414**
- **Review:** the independent review (`f02e37ebd`) returned REVISE, with blocker F-1. **Rev 2 adopts option (a):** the existence start is read in `RecordingPipeline` **before** the decision lock (safe under D-378), and the lock rule is unchanged.
- **D-419:** D-417 conflicted with D-371. Now:
  - existence not recorded → a **named refusal** (`ExistenceNotEstablished`);
  - a day before existence → `BeforeEstablishedExistence`;
  - **waiting** only when undetermined.
- **PBDIGIT-414 (new, not authorised):** Governance's 4 organisation migrations are missing from the unsigned approval manifest.
- **The plan is still NOT ACCEPTED; nothing is authorised.**
- **Next:**
  1. a second independent review of Rev 2;
  2. plan acceptance;
  3. a P3a go.
- **DB-4 is still OPEN. Next free decision: D-420; next backlog PBDIGIT-416.**

## 📍 UPDATE (2026-11-27, latest, Session A): **PL-13 P2/P3 discovery done; PD-1 … PD-4 decided (D-415 … D-418), recorded only, not committed**
- **Discovery report:** `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`.
- **Candidate plan:** `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`. **NOT ACCEPTED; nothing is authorised.**
- **D-415:** P3 is split into P3a (the conversion, published from Governance Application/PublishedLanguage; this amends D-412's placement clause only) and P3b. **Proposed order:** P3a → P2 → P3b.
- **D-416:** the calendar-recording authority is a separate follow-on, planned with S-6. D-376 stays in force.
- **D-417:** when existence is not recorded, Governance fails closed (Unknown, waits).
- **D-418:** the organisation's "now" is the organisation database's clock.
- **Next (each needs a go):**
  1. commit this recording;
  2. an independent review of the candidate plan;
  3. plan acceptance;
  4. a P3a go.
- **DB-4 is still OPEN. Next free decision: D-419.**

## 📍 UPDATE (2026-11-27, latest, Session A): **Phase 1 master plan accepted (D-411); DB-1 … DB-3 decided (D-412 … D-414); DB-4 open**
- **The master execution plan:** `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`, rev 4 (D-411).
  - **Use the D-393 slice ids only;** the brainstorm's labels are superseded.
  - **Four states:** DONE, ACTIVE, BLOCKED BY DECISION, NOT AUTHORISED.
- **D-412 (PQ-2 recorded):** `Day` counts from 0001-01-01. **D-413:** a member number is never reused as identity. **D-414:** held rows are resolved by cause (data → a new attested package; correspondence → the registrar's audited decision).
- **DB-4 (C-1) is OPEN:** the Principal must name the pilot organisation. It blocks S-6, and so the sign-in and the newsletter.
- **Next (needs a go):** PL-13 P2/P3 discovery (gate GB-3). Nothing is ACTIVE. **Next free decision: D-415.**

## 📍 UPDATE (2026-11-27, latest, Session A): **First working journey S-2a-2 (the G-4 read side) ACCEPTED (D-410) and MERGED**
- **What it is:** S-2a-2 is the citation-specific `RegisterAttestationLookup` (C-1) and `AttestedMembershipAuthorityCheck` (C-2, the `record-attested-membership` answer), with `AuthorityAnswer.basisKind`.
- **Decisions:** D-403 … D-408 (PD-1 … PD-6); D-409 (plan rev 6 accepted; implementation go); D-410 (accepted and merged).
- **Commits:** implementation `7fb201ccb`; merge `7d029ebaf` (`--no-ff`) onto `b151b4c24`. The base had moved (the other session's EKS-57 … 59): no overlap, merged with the Principal's confirmation.
- **Post-merge:** the Architecture suite shows only the 4 known PBDIGIT-358 failures; Governance Organisational unit 398; PostgreSQL 77. Evidence `docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/`.
- **Kept, pending a separate cleanup gate:** the worktree `../nrna1-gov-s2a2` and branch `governance/fwj-s2a-2-g4-read-side`. They hold only the regenerated, excluded `bootstrap/cache/services.php`.
- **Not authorised:** push; production; S-2b, S-3, S-4, S-5; the by-package conflict-detection read (D-403: a prerequisite of S-5); PQ-2 recording and PL-13 P3 (prerequisites of S-4); G-2; PBDIGIT-413.
- **Next:**
  1. the worktree-cleanup gate;
  2. then **discovery (not implementation)** of the next first-journey prerequisite. The candidate is the by-package conflict-detection read; it is to be confirmed against the plan and backlog.
- **Next free decision: D-411.**

## 📍 UPDATE (2026-11-26, latest, Session A): **S3-1d-4 ACCEPTED (D-368); GQ-3 reconciled (D-366); Newsletter R1 temporal contract (D-367)**
- **S3-1d-4** (`ParticipationRuleAsAt`, K-7; commit `3659a0785`): go recorded and **accepted for development and test** (D-368). F5 and F6 before the first consumer; F2, F3, F7 in a later follow-up. Not production.
- **D-366:** GQ-3 = one per-organisation boundary mechanism under D-357; identical values not required; **T-1 part open** (S3-1d-3).
- **D-367:** newsletter send: AuthorityCheck re-checked at send time; K-4 and K-7 at the send's τ; **S3-2 must not make written rules recordable until K-7 can meet that.** No shared-τ API authorised.
- **Still not authorised:** S3-1d-3, S3-1e, S3-2, PL-13, Newsletter, S4, production. Next free decision: **D-369**.
- Planning candidate v2 for the first value increment awaits DM-1 … DM-8.

## 📍 UPDATE (2026-11-26, later, Session A): **Identity I-4 ACCEPTED (D-365) and MERGED**
- **D-365:** I-4 accepted for development and test; merged into `election-flow-updated` as `b8f9ff667` (no conflicts; no push). OBS-8 resolved in the worktree (generated provider cache discarded; never part of the merge). Post-merge: unit 215; full Architecture suite 399 with only the 4 known failures.
- Follow-up **PBDIGIT-412** (MIN-1 … MIN-3, OBS-1, OBS-3), recorded only, not authorised. PI-17b open. Next free decision: **D-366**.
- **Next (D-351 step 2), each needs a go:** S3-1e + Membership completion (R-1 now exists for M-S1); in parallel the PL-13 calendar plan and the D-354 member-contact item.
- The worktree `../nrna1-identity-i4` and branch `identity/pbdigit-349-i4` are kept; removing them is the Principal's call.

## 📍 UPDATE (2026-11-26, Session A): **Identity I-4 implemented and tested on its own branch; awaiting review** *(superseded by the entry above)*
- **D-362:** S3-1d-2 accepted for development and test (2026-11-23). **D-363** (I-4 plan corrections: R-1 answers `SessionActorRefs`; merged-Person bindings; account-based Platform adapter in Platform Infrastructure; own branch) and **D-364** (I-4 go, development and test) recorded, commit `05e1de3cf`.
- **I-4 done on branch `identity/pbdigit-349-i4`**, worktree `../nrna1-identity-i4`, 10 commits `97e61771e` … `c8e50741b`, **not merged, not pushed**. Results: unit Identity and Platform 215; Identity PostgreSQL 61; Platform PostgreSQL 138 (T-1, T-15 on real bindings); guards 25. Not run there: 72 database-backed Architecture tests (no `.env` in the worktree).
- **Next:** an independent review of the branch → the Principal's acceptance → the Principal merges. Then (D-351 step 2) S3-1e + Membership completion; in parallel the PL-13 calendar plan and the D-354 member-contact item (both need a go).
- **Not authorised:** production; S3-1d-3, S3-1d-4, S3-1e; PBDIGIT-410, 411; PL-13; Newsletter; S4. Next free decision: **D-365**. *(S3-1d-4: authorised and accepted later on 2026-11-26, D-368.)*

## 📍 UPDATE (2026-11-23, Session A): **Order changed (D-351); S3-1c accepted; S3-1d-1 implemented; S3-1d-2 waiting**
- **Accepted / decided since 2026-11-19:** S3-1c accepted (D-340); PBDIGIT-399 done (commit `18d8b2893`); D-341 … D-349 (IR-P-04, P-2, P-3a, P-7); D-350; **D-351 new order** (S3-1d ∥ I-4 → S3-1e + Membership completion → Newsletter R1 at the root unit → Organisation S4 → Newsletter R2 → Forum); D-352 (D-58 kept); D-353 (counsel brief for U-3 prepared, not sent); D-354 (newsletter address = the organisation's member profile); D-355 … D-357 (S3-1d answers; minimum calendar brought forward). Next free decision: **D-358**.
- **S3-1d plan approved** (`docs/plans/20261123-0904-…`). **S3-1d-1** (knowledge boundary) implemented and tested, commit `9945aed07`, guide `governance/17`; **not accepted**; independent review in progress.
- **D-358** (term basis stored; migration for dev/test), **D-359** (S3-1d-1 accepted; S3-1d-2 go). **S3-1d-2 implemented and tested** (`90bc00b43`); independent review **NOT_READY**; **D-360 correction** (newsletter editor only; forum moderator deferred; unit checked; part type and effective date checked; review READY WITH NON-BLOCKING NOTES) and **D-361** (designate-editor part names person, series, unit; checked at recording and by AuthorityCheck) implemented and tested; committed (`71e31b1e6`); supplementary review READY WITH NON-BLOCKING NOTES (`a9b7d3555`). **S3-1d-2 ACCEPTED for development and test (D-362)**, not production. Follow-ups PBDIGIT-410, PBDIGIT-411 (not authorised). Next: the read-only root-unit delivery dependency review. Next free decision: **D-363**.
- **Not authorised:** S3-1d-2 … 4, S3-1e, I-4, the calendar plan (D-356), Newsletter, S4. Nothing pushed.

## 📍 UPDATE (2026-11-19, Session A): **Governance S3-1c implemented and tested (D-335); D-336 recorded**
- S3-1c (PBDIGIT-389) steps 1–7 committed (`2aacfe9c8` … `1370175b8`); guides `governance/10` … `15`; evidence `docs/publicdigit/governance/evidence/2026-11-19-pbdigit389-s3-1c/`. **Not accepted: independent review next.**
- **D-336 (PL-13, A):** refusing days before registration deferred to Organisation S4 (guide `organisation/01`).
- Open before S3-1d: the 25 surviving mutation cases (triage), Q-1 … Q-4. Not authorised: S3-1d, S3-1e, PBDIGIT-391, -395, -397.

## 📍 UPDATE (2026-11-18, Session A): **Governance S3-1a ACCEPTED (D-295); S3-1b DONE, awaiting review**

- **Decisions:** D-295 (S3-1a accepted); D-296 (joint committee: the constitution or a resolution decides, otherwise wait); D-297 (S3-1b go); D-298 (committee-kind rule deferred); D-299 (Events & Calendar deferred). **Next free: D-300.**
- **S3-1b** (`app/Contexts/Governance/Application/Organisational/`):
  - commits `304fe9512`, `c067ccc12`, `22a763645`; correction under D-300 … D-302 (guide 07);
  - guides `developer_guide/governance/04` … `06`.
- **Not usable yet:** no adapters. Storage, the DecisionLog and the interim `UnitsAsAt` adapter are S3-1c; the recording-authority answer is S3-1d.
- **Next:** Principal review of S3-1b → the go for S3-1c. Nothing pushed.

## 📍 UPDATE (2026-11-18, Session A): **PBDIGIT-388 DONE; permanent register created**
*Written by Claude (Session A). Additive.*
- **Start every session** with `docs/publicdigit/DEVELOPMENT-STATUS.md` and `docs/publicdigit/implementation-roadmap.md`.
- **Waiting on the Principal:** the S3-1a go; G1-3; production evidence; P-1 / P-3; acceptances (register §G of the status file).

## 📍 UPDATE (2026-11-18, Session A): **D-291 recorded; P-O-4 complete for its scope (acceptance pending)**
*Written by Claude (Session A). Additive.*
- **Waiting on the Principal:**
  - (1) accept P-O-4 at its declared scope?
  - (2) authorise PBDIGIT-388 (test-only)?
  - then G1-3 (X-8 inventory first) and the S3-1a go.

## 📍 UPDATE (2026-11-18, Session A): **Revision 1.3 of the business baseline (working reference, D-290)**
*Written by Claude (Session A). Additive.*
- **Revision 1.3** is the current working reference.
- **Next decisions:** C-1 / A-2 and G1-3 (X-8 inventory first); the S3-1a go.
- **P-O-4** mutation run 2 still to be recorded.

## 📍 UPDATE (2026-11-18, Session A): **D-290; Membership S2 proof step (P-O-4 in progress)**
*Written by Claude (Session A). Additive.*
- **Roadmap:** `docs/publicdigit/membership/2026-11-18-membership-context-implementation-roadmap.md`.
- **P-O-4:** mutation run 2 still to be recorded.
- **Next:** the Principal's decisions C-1 / A-2 and G1-3; the S3-1a go.

## 📍 UPDATE (2026-11-18, Session A): **DEVELOPMENT-STATUS.md §0 is now automatic**
*Written by Claude (Session A). Additive.*
- **Automatic:** the Stop hook `development-status-sync.sh` regenerates the repository facts; the manual sections are still updated each step.
- **Membership:** the application journey is the real gap; it is blocked by C-1 / A-2, C-2, A-1, A-3 / Q-207, B-1, B-2 and G1-5.

## 📍 UPDATE (2026-11-18, Session A, backend): **D-289; environment reconciliation**
*Written by Claude (Session A). Additive.*
- **D-289:** Election live; Membership in development; F-1 A; F-2 A; Q-C B (class L).
- **Finding:** all central migrations share one database.
- **Next:** the operator runs three read-only queries (reconciliation §5). Then the Principal decides the F-1 / F-2 changes and the signing scope.
- **Production stays locked.**

## 📍 UPDATE (2026-11-18, Session A, backend): **architecture-based migration review done; F-1 / F-2 found**
*Written by Claude (Session A). Additive.*
- **Review:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-architecture-based-migration-readiness-review.md` (+ appendix inventory).
- **Findings:**
  - F-1 (PBDIGIT-386): a legacy fee-waiver backfill;
  - F-2 (PBDIGIT-387): a legacy table named `false`.
- **Production migrations remain LOCKED.**
- **Next:** the production operator supplies production-state evidence (review §11); the Principal decides F-1, F-2, Q-C.

## 📍 UPDATE (2026-11-18, Session A, backend): **D-288 (G1-4 Option B): control accepted; baseline unsigned; migrations reviewed**
*Written by Claude (Session A). Additive.*
- **Production migrations remain LOCKED.**
- **Review:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-new-model-migration-readiness-review.md` (11 / 15 / 16 / 0).
- **Waiting on the Principal:**
  - the review's findings;
  - production-state evidence (engine; applied migrations);
  - the signing scope;
  - then P-1, P-3, G1-3, the S3-1a authorisation.
- **Status reference:** `docs/publicdigit/DEVELOPMENT-STATUS.md`.

## 📍 UPDATE (2026-11-18, Session A, backend): **G1-4 prepared (nothing signed)**
*Written by Claude (Session A). Additive.*
- **PBDIGIT-359 re-verified:** unit 65, wiring 9, PostgreSQL 17, all OK.
- **Unsigned baseline drafted:** `database/migration-approvals/manifest.json`, 267 entries.
- **Brief:** `docs/publicdigit/platform/reviews/2026-11-18-g1-4-migration-baseline-review-brief.md`.
- **Waiting on the Principal:**
  - the G1-4 decision and the signature, on their own machine;
  - then P-1, P-3, G1-3, the S3-1a authorisation.

## 📍 UPDATE (2026-11-18, Session A, backend): **G1-1 decided: Membership S2 ACCEPTED WITH CONDITIONS (D-287)**
*Written by Claude (Session A). Additive.*
- **Recorded:**
  - D-287;
  - the acceptance package aligned (MI-15f per D-270; 200-member cap, release 1);
  - PBDIGIT-354 DONE (accepted with conditions);
  - P-O-1 … P-O-5 open in **PBDIGIT-385**;
  - guide `developer_guide/membership/43`;
  - the new living status document **`docs/publicdigit/DEVELOPMENT-STATUS.md`** (update every step).
- **Not authorised:** production migrations, G1-4, P-1, P-3, S3-1a.
- **Waiting on the Principal:**
  - G1-4;
  - P-1;
  - P-3;
  - G1-3 (freeze definition);
  - S3-1a authorisation;
  - PBDIGIT-384 (retire early?);
  - acceptance of PBDIGIT-355 / 369 / 370.
- **Uncommitted, not part of this commit:** `docs/publicdigit/architecture/reviews/2026-11-18-principal-decision-pack-r1.md` (awaiting commit approval).

## 📍 UPDATE (2026-11-17, Session A, backend): **S2-6c-2 committed; PBDIGIT-368 assessed; Governance S3-1 plan proposed**
*Written by Claude (Session A). Additive.*
- **Committed:**
  - `33fa7b8f3`: S2-6c-2 + Membership S2 acceptance package + database guide 07;
  - `009f15acd`: PBDIGIT-368 S-3 … S-8 confirmed (S-3/S-4/S-5 HIGH; S-8 session id exposed).
- **Plan, PROPOSED:** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md`, with Q-27 (units before S4) and Q-28 (where the new model lives).
- **Waiting on the Principal:**
  - G1-1, S2 acceptance;
  - fix or retire per PBDIGIT-368 finding;
  - S3-1 plan approval with Q-27 / Q-28.

## 📍 UPDATE (2026-11-17, Session A, backend): **S2-6c-2 implemented (uncommitted); Membership S2 implementation complete; acceptance package delivered**
*Written by Claude (Session A). Additive.*
- **D-273:** an annulment of a grouped renewal sets aside every renewal or none.
- **Evidence:** unit RED 3 → GREEN 77; PostgreSQL / race 14; mutant M3 killed; cluster 627; database-free 1250; architecture unchanged (4 known).
- **Instruction 2026-11-17:** no commits without authorisation. The S2-6c-2 changes are in the working tree; commands in the acceptance package §8.
- **Waiting on the Principal:**
  - G1-1, S2 acceptance (`docs/publicdigit/membership/reviews/2026-11-17-membership-s2-acceptance-package.md`);
  - commit authorisation.
- **Governance S3-1:** authorised (D-269); not started (verified 2026-11-17).

## 📍 UPDATE (2026-11-17, Session A, backend): **S2-6c-1 done (grouped renewals, all or nothing); next S2-6c-2 (D-273)**
*Written by Claude (Session A). Additive.*
- **Decided:** D-274 (refuse future-dated renewals), D-275 (no group event). Next free: **D-276**.
- **Built:** `GroupAppendPort` / `PostgresGroupAppend` (one transaction: clock row → marker → members → receipt with pairs); renewal application; measured bound 200 (0.98 s).
- **Proven:** race tests (same group twice; two parts; single vs group); two mutants killed.
- **Regression:** cluster 623; database-free 1247; architecture unchanged (4 known).
- **Verification issues closed:**
  - the 27 legacy errors are proven pre-existing (baseline run);
  - R2 hook and guide reminder: PBDIGIT-379; HTTP pointer notes added.
- **Next:** S2-6c-2: D-273 annulment of a multi-fact part through the same port; races vs an individual annulment.

## 📍 UPDATE (2026-11-16, Session A, backend): **S2-6b-2 done: held exclusions execute on their date; execution vs cancellation proven**
*Written by Claude (Session A). Additive.*
- **Built:** D-270 kernel exception (`decideHeldExclusionEnd`); `HeldExclusionExecutor` in the ledger close (after scheduled resignations); the claim-first compare-and-swap.
- **Proven:** real PostgreSQL race tests (5); mutant "ignore a lost claim" killed; crash/retry.
- **Regression:** cluster 611 OK; database-free 1229 OK; architecture unchanged (4 known); two vocabulary-guard findings fixed by renaming.
- **Not wired in production** (Organisation calendar, D-239; guard G3 extended).
- **Next:** S2-6c (D-273, grouped renewals); Governance S3-1 may run in parallel (D-269).

## 📍 UPDATE (2026-11-16, Session A, backend): **S2-6b-1 done (held future exclusions; D-271; D-272)**
*Written by Claude (Session A). Additive.*
- **Built:** future exclusions are held outside the ledger (`held`); future annulments are refused; an annulment cancels a held part (`cancelled` / `applied` with no fact). Two parity migrations (PBDIGIT-359 gate).
- **A real defect was found by PostgreSQL and fixed:** the store's FINAL predicate lacked `cancelled`.
- **Evidence:** cluster 600 OK; database-free 1222 OK; architecture unchanged (4 known).
- **Next:** S2-6b-2 (executor on the date, D-270 kernel method, race with a cancelling annulment); then S2-6c (D-273); Governance S3-1 may run in parallel (D-269).

## 📍 UPDATE (2026-11-16, Session A, backend): **D-269 … D-273 recorded: S2-6b, S2-6c and Governance S3-1 authorised**
*Written by Claude (Session A). Additive.*
- **Q-24 B → D-269:** Governance S3-1 may run in parallel; S4 / S5 / S6 not authorised.
- **Q-19 → D-270** (second D-205 exception), **Q-20 → D-271** (refuse a future annulment), **Q-21 → D-272** (`cancelled` / `applied` with no fact), **Q-17 → D-273** (grouped annulment all or nothing). Next free: **D-274**.
- **Order:** S2-6b-1 → S2-6b-2 → S2-6c → Membership acceptance package; then S3-1 (or in parallel per D-269).

## 📍 UPDATE (2026-11-16, Session A, backend): **D-266 … D-268 recorded; next slice waits on Q-17, Q-19 … Q-21 (or Q-24)**
*Written by Claude (Session A). Additive.*
- **Recorded:**
  - **D-266:** working order Membership S2 → Governance S3 → Organisation S4 → Forum S5 → Newsletter S6; Geography production work in parallel.
  - **D-267:** Geography design gate closed.
  - **D-268:** no child-change list. Next free: **D-269**.
- **P-2 reconciled:** implemented and tested, not accepted.
- **Open:** Q-17, Q-19, Q-20, Q-21 (package `docs/publicdigit/membership/reviews/2026-11-16-s2-completion-decision-package.md`), plus Q-24 (may S3 start in parallel).
- **No slice is authorised until then.** PBDIGIT-373 is DONE.

## 📍 UPDATE (2026-11-16, Session A, backend): **four-context status baseline delivered (PBDIGIT-373); stopped at the design gate**
*Written by Claude (Session A). Additive.*
- **Document:** `docs/publicdigit/architecture/reviews/2026-11-16-four-context-status-baseline.md`; Geography consolidation §11 (G-M2 gap analysis).
- **Main finding:** Forum and Newsletter depend on Governance S3 and Organisation S4 contracts (K-4, K-7, T-1, T-2, T-4, tenure-based AuthorityCheck). **None exists in `app/`.**
- **Waiting on the Principal:** Q-G-A (domain order), Q-22 (Geography design gate closed?), Q-23 (minor); plus Q-19 … Q-21 (S2-6b).
- **No code this step.** Next: the slice the Principal picks under Q-G-A.

## 📍 UPDATE (2026-11-16, Session A, backend): **S2-6b blocked at the Principal gate (Q-19 … Q-21)**
*Written by Claude (Session A). Additive.*
- **Preflight:** `docs/publicdigit/membership/reviews/2026-11-16-s2-6b-held-parts-preflight.md`.
- **Finding:** the kernel names the executed scheduled resignation as **D-205's single exception** (an End effective after its decision). A held exclusion (D-246) would be a second one.
- **Questions:**
  - **Q-19:** amend D-205 to two exceptions (recommended A);
  - **Q-20:** a future-dated annulment (recommended A: refuse);
  - **Q-21:** how the cancelling annulment's outcome is recorded (recommended A).
- **Next while waiting:** Step 4, the four-context consolidation (documents only).

## 📍 UPDATE (2026-11-16, Session A, backend): **Membership D-262 implemented; next S2-6b (held parts)**
*Written by Claude (Session A). Additive.*
- **What:** an annulment by fact names `{personRef, factRef}` → exactly one fact; a bare `factRef` still fails closed (`target-ambiguous`).
- **Evidence:** unit RED 4 errors → GREEN; parser RED 2 → GREEN; PostgreSQL 9 OK (the D-262 PostgreSQL test confirms; no RED run); database-free 1215 OK; architecture unchanged.
- **Next:** S2-6b preflight: identify any missing rules and ask before coding.

## 📍 UPDATE (2026-11-16, Session A, backend): **PBDIGIT-371 DONE: S-2 and S-1 fixed test-first**
*Written by Claude (Session A). Additive.*
- **S-2:** accepting an invitation now needs the verified, invited e-mail; otherwise 403, nothing written.
- **S-1:** reviewing a committee application now needs the owner / admin role in that organisation; otherwise 403.
- **RED proved both exploitable** (forwarded link accepted; a user without a role got 200).
- **Pre-existing failures reported, not fixed:**
  - the expired-invitation test (expects 404, gets 302);
  - the stale `CommitteeMembershipApplicationTest`;
  - 12 organisation feature tests that don't reach the changed code.
- **Next (authorised order):** Membership D-262, then S2-6b; then the four-context consolidation.

## 📍 UPDATE (2026-11-16, Session A, backend): **Security S-1 / S-2 verified HIGH (PBDIGIT-371); Address journey backend not built; priority decision needed**
*Written by Claude (Session A). Additive.*
- **The Principal's latest instruction is for Session B** (frontend F0 … F5). Session A did not take frontend work.
- **Verified in legacy code:**
  - **S-2:** invitation acceptance never checks e-mail ownership; anyone with the link takes the role, including admin;
  - **S-1:** any verified user can approve or reject committee applications.
  - Both recorded as **PBDIGIT-371** (fix not yet authorised).
- **The Address → Committee → Invite journey needs backend Organisation S4, Governance S3 and Identity I-4 HTTP;** none is built or in Session A's authorised work. Reply to Session B: `.claude/20261116-session-a-to-session-b-address-journey-reply.md`.
- **G-M2:** the 503 question answered (guide 38).
- **Waiting on the Principal:**
  1. authorise PBDIGIT-371 (recommended now);
  2. what Session A builds next: the Membership D-262 / S2-6b working order, or the Address journey backend (Organisation S4 first).

## 📍 UPDATE (2026-11-16, Session A, backend): **G-M2 implemented (PBDIGIT-369 done, implementation scope); handed to Session B**
*Written by Claude (Session A). Additive.*
- **Decided:** D-263 … D-265 (`2756ad84c`).
- **Built test-first:**
  - `publicationsConcerning` in the published contract, with a trigram index on `refgeo_claims.slot_key` (`333dc509f`);
  - three GET routes plus the place-page props (guide 38).
- **Handover to Session B:** `.claude/20261116-session-a-to-session-b-g-m2-read-contract-handover.md`.
- **Not accepted; production still gated** by P-1, P-3 and PBDIGIT-359. **Administrator note:** `pg_trgm` extension.
- **Next:** Membership D-262, then S2-6b; Q-17 before S2-6c.

## 📍 UPDATE (2026-11-16, Session A, backend): **G-M2 read contract PROPOSED (PBDIGIT-369); waiting on approval, G-Q1, Q-F6**
*Written by Claude (Session A). Additive.*
- **Contract:** `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-g-m2-read-contract-proposal.md`.
- **Ready on approval:** G-M2-1 search, G-M2-2 history, G-M2-3 detail with approval status, over the existing published contract (no domain or contract change).
- **G-M2-4** (place → publications) is **blocked by G-Q1** (recommended A: read-only `publicationsConcerning`).
- **Q-F6** visibility: recommended all signed-in users.
- **P-1 / P-3:** context restated, not decided. New P-3 observation: CLDR containment data is licence-clear, but would be secondary evidence against D-85 / D-229.
- **Correction:** I earlier overstated Geography as "development complete"; PBDIGIT-346 is still in progress. Guide 37 had a wrong HTTP path; fixed.
- **Membership waits:** D-262, then S2-6b; Q-17 before S2-6c.

## 📍 UPDATE (2026-11-16, Session A, backend): **S2-6a closeout; D-260 … D-262 recorded; Geography discovery package index (no new design)**
*Written by Claude (Session A). Additive.*
- **Membership:**
  - closeout `docs/publicdigit/membership/reviews/2026-11-16-s2-6a-closeout.md`;
  - **D-260** (D-247 non-final reading confirmed), **D-261** (fingerprint canonical form, contract §11), **D-262** (Q-18 = C, `{personRef, factRef}`; the condition is met by the schema's uniqueness).
  - **D-262 is not yet implemented.**
- **Geography:** consolidation §10 is the discovery package index with labels and gap fill; open decisions: P-1, P-3, G-M2 scheduling (Session B's PBDIGIT-365 request).
- **Next (needs authorisation):** D-262 implementation plus S2-6b (held parts) in Membership, or the G-M2 read routes. Forum and Newsletter discovery come after Membership (working order).

## 📍 UPDATE (2026-11-16, Session A, backend): **Membership S2-6a DONE (pushed exclusion and annulment); waiting on Q-18; S2-6b next**
*Written by Claude (Session A). Additive.*
- **Decided:** D-257 (contract v1), D-258 (Q-15 A), D-259 (Q-16 A); `6aaaac0be`.
- **Built test-first:** S2-6a `94f1fd024`, `90356d580` + the anti-corruption layer and relay commit:
  - `ApplyPushedPart` through `DecideAndAppend` with the part's evaluation as evidence (no second authority model);
  - receipts (append-only, one final outcome per part); routed adapters;
  - parser and fingerprint; the listener on the organisation relay.
- **Results:**
  - mutants: 14 of 15 killed, S09 argued equivalent;
  - architecture: 369 tests, the 4 known Election failures unchanged.
- **Open for the Principal:**
  - **Q-18:** fact ids are unique per member only, so how does a published fact reference name one fact? Interim: `target-ambiguous`;
  - **confirm:** the canonical fingerprint form; the D-247 non-final reading.
- **Next:** S2-6b (held parts, D-246, Q-16 = D-259), then S2-6c (renewals, Q-17), then the Membership acceptance package.

## 📍 UPDATE (2026-11-16, Session A, backend): **Geography re-verified (addendum); S2-6 push contract PROPOSED; waiting on the Principal**
*Written by Claude (Session A). Additive.*
- **Geography:** no change since `c96b6425f`. Addendum §10 to the readiness assessment: P-2 implemented, not accepted; **the critical path is the Principal's actions only** (sign the baseline and accept PBDIGIT-359; decide PBDIGIT-360; P-3 permissions).
- **Membership S2-6:**
  - contract (D-249) proposed: `docs/publicdigit/membership/reviews/2026-11-16-s2-6-push-message-contract-proposal.md`; guide 37;
  - **open:** contract approval, **Q-15** (annulment target: by part or fact), **Q-16** (annulling a held part: cancel or refuse);
  - planned S2-6a / b / c; no code.
- **Handovers from Session B, not started (outside this directive):** B1 JSON-LD `JSON_HEX_TAG` (PBDIGIT-361), H2-B `BreadcrumbHelper`. They wait for the Principal to schedule them.

## 📍 UPDATE (2026-11-16, Session A, backend): **PBDIGIT-359 migration-approval control IMPLEMENTED (dev/test); awaiting the Principal's acceptance and the D-254 baseline signing**
*Written by Claude (Session A). Additive.*
- **Decided:** D-251 … D-256 (`1b85ea696`); design approved.
- **Built test-first:**
  - P2-a (`1457bbaf3`);
  - P2-b + P2-d: `ApprovedMigrator`, guarded `migrate` / `db:wipe`, execution records (central + organisation), operator commands `platform:migrations:{keygen,manifest,sign,check}`.
- **Evidence:** `docs/publicdigit/platform/evidence/2026-11-16-pbdigit359/`.
- **Results:**
  - cluster: 571 OK;
  - database-free: 1163 OK;
  - architecture: 369 tests, the 4 known Election failures unchanged;
  - mutants: 19 of 20 killed; P19 equivalent (Laravel already binds `Migrator::class`; design T12 corrected).
- **Open:**
  - the Principal signs the baseline (D-254) and accepts the control;
  - infrastructure measures (separate database roles) are outside the application;
  - **no production `migrate` until acceptance.**
- **Unchanged:** Membership S2-6 at the D-249 schema gate; Geography P-1 / P-3 waiting on the Principal.

## 📍 UPDATE (2026-11-16, Session A, backend): **PBDIGIT-359 migration-approval control: design PROPOSED; waiting on Q-M-1 … Q-M-6**
*Written by Claude (Session A). Additive.*
- **Design:** `docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md`; guide `developer_guide/platform/14_migration_approval_control_design.md`.
- **What it proposes:**
  - a guard in Laravel's `migrator` singleton, which covers every migrate route including organisation provisioning;
  - the whole pending set checked before the first migration;
  - an Ed25519-signed manifest;
  - destructive commands and schema-dump loads prohibited;
  - protected = environment OR a database marker.
- **Not implemented.** Do not run `migrate` on any production database.
- **Unchanged:** Membership S2-6 at the D-249 schema gate; Geography P-1 / P-3 waiting on the Principal.

## 📍 UPDATE (2026-11-16, Session A, backend): **Geography production-readiness assessment done; waiting on the Principal for P-3 actions and the P-2 design authorisation**
*Written by Claude (Session A). Additive; the blocks below are unchanged.*
- **Assessment:** `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-production-readiness.md`; guide 38.
- **New backlog items:** PBDIGIT-359 (enforced migration-approval control, Platform; blocks Geography **and** Membership production), PBDIGIT-360 (Platform Owner authority).
- **Working direction (Principal, 2026-11-16; not a numbered decision):** Geography → Membership → Forum → Newsletter. Governance S3 and Organisation S4 are upstream of every production release after Geography.
- **Prerequisite order (working proposal, accepted):** P-3 first (Principal: send the M49 / ISO requests, Nepal documents, accept CLDR 47, Germany yes / no); P-2 design and P-1 decision in parallel; P-4 / P-5 later release.
- **Membership:** unchanged; S2-6 at the D-249 schema gate.

## 📍 UPDATE (2026-11-16, Session A, backend): **Geography consolidation done; S2-6 decisions D-246 … D-250 recorded; waiting on Q-G-A / Q-G-B**
*Written by Claude (Session A). Additive; the blocks below are unchanged.*
- **Membership S2-6:**
  - Q-10 … Q-13 decided A (D-246 … D-249); Q-14 deferred to S3 (D-250); `737a23b07`.
  - **Next, when Membership resumes:** the consumer schema for approval (D-249).
- **Geography:**
  - **consolidation, not a new design** (v3.11 ratified D-93; tactical completion D-226; G-0 … G-8 built): `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-strategic-and-tactical-consolidation.md`; guide 37.
  - **Production blocked by:** P-1 Platform Owner, P-2 migration-approval control, P-3 source permissions; P-4 C3 with the first consumer.
- **Waiting on the Principal:**
  - **Q-G-A:** record the working domain order (the two 2026-11-16 directives differ);
  - **Q-G-B:** which Geography prerequisite first.

## 📍 UPDATE (2026-11-16, Session A, Membership): **Session B's I-3 handover received (`15bbdb2e6`); Session A task list after the merge (`b5d74762e`)**
*Written by Claude (Session A). State only; additive; Session B's blocks below are unchanged.*
- **Read:** `.claude/20261116-session-b-to-session-a-identity-i3-handover.md`. Session A's commits `84e13998c` … `fcf0e859e` are in the merged history; the merge changed nothing under `app/Contexts/Membership`.
- **Session A tasks, in order:**
  1. ✅ **DONE 2026-11-16:** cluster 551, database-free 1097, architecture 4 known failures, legacy 799 / 55 / 1; no regression (evidence `docs/publicdigit/membership/evidence/2026-11-16-pbdigit354-post-merge-regression/`). **Full regression on the merged code:** the cluster, the database-free set, the architecture suite incl. `MembershipLedgerIsolationTest`, and the legacy Membership comparison.
     - Compare **test counts and failures, not assertion totals** (PBDIGIT-343's race test varies them by design).
     - The legacy Membership baseline is 799 tests, 56 errors, 1 failure (pre-existing; `CommitteeSlugAvailabilityServiceTest` unstable).
  2. ✅ **DONE 2026-11-16:** `developer_guide/database/06_explicit_flags_and_exactly_one_of_checks.md`. **Close my own gap:** a `developer_guide/database/` entry for `2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts.php` (S2-5b's explicit-flag pattern; `down()` conditional, as guide 05 describes).
  3. ✅ **DONE 2026-11-16:** Q-9 → D-245 (Option A), implemented (guide 36); **S2-5 DONE**.
  4. **S2-6:** contract preflight DONE 2026-11-16 (`docs/publicdigit/membership/reviews/2026-11-16-s2-6-governance-membership-contract-preflight.md`). **Decided 2026-11-16: D-246 … D-250** (hold future parts; out of order = inapplicable; record outcomes locally; Session A drafts the consumer schema for approval; Q-14 deferred to S3). **Paused:** the Principal's working order puts Geography discovery and design first; S2-6 resumes from the schema draft (D-249).
  5. **To raise at the Membership acceptance gate:** the two Principal directives of 2026-11-16 give different post-Membership orders (Governance → Organisation → Forum → Newsletter → Geography, vs Geography → Forum → Newsletter with Governance / Organisation as dependencies).
- **Rules from the handover that I follow:**
  - **Decisions:** the next free decision number is **D-245** (check again before use); D-244 is Identity's.
  - **Staging:** explicit paths only; session logs append-only; re-read the top of this file before updating it.
  - **Rollback:** `migrate:rollback` stops at Identity's forward-only migration `…_630000_…`; test databases are recreated by the harness.
  - **Event registry:** keep `ClaimRedeemed` and `BindingRefused` in `EventRegistryCompletenessTest` if editing it.
  - **Session B** works frontend only and does not touch Membership.
- **Not Session A's to decide** (the Principal): I-3 acceptance; D-244's recording date; I-4; the duplicate PBDIGIT-355 (not to be renumbered).

## 📍 UPDATE (2026-11-16, Session B, Identity): **PBDIGIT-349 I-3 (claim redemption and binding) committed (`d78090e6f`) and merged on the Principal's instruction; NOT accepted, not production-ready; the R-9 decision is D-244**
- **Where:** branch `identity/pbdigit-349-i3` (worktree `nrna1-349-i3`), merged with `election-flow-updated`. Session B is otherwise **frontend only**; I-3 is parked backend work. Evidence: `docs/publicdigit/identity/evidence/2026-11-15-pbdigit349-i3-corrections/` (28 files plus `SHA256SUMS`).
- **What I-3 does:**
  - A signed-in person redeems a claim code, and Identity binds the organisation's PersonRef to that Person.
  - **It grants no membership, office, vote, Forum or Newsletter right.**
  - Production can't issue claims before I-4. Events wait in `identity_outbox_events` until Organisation S4 provides the relay.
- **D-244 (R-9 Option B):** I-1 … I-3 authorised for development and test only, **effective from the Principal's approval on 2026-11-15** (Principal's choice "I", 2026-11-16).
  - **I-4 is not authorised**; it needs a separate decision after I-3 is accepted.
  - First numbered D-241 in this branch. It was renumbered at merge, because the canonical D-241 … D-243 are Session A's Membership Q-6 … Q-8.
- **Open (each a separate Principal decision):** I-3 acceptance, I-4.
- **Not ratified:** throttle values 5 / 10 / 900 s. **Still in force:** PI-1 … PI-48, PI-17b, B-T1 / B-T2.
- **Residual risks:** see guide 04, `developer_guide/identity/04_i3_redemption_and_binding.md`.
- **Next action:** the Principal's I-3 acceptance decision (separate from this merge).

## 📍 UPDATE (2026-11-16 evening, Session B, frontend): **Frontend architecture assessment and PROPOSED baseline; PBDIGIT-361 OPEN, waiting on Principal decisions**
- **Assessment:** `docs/publicdigit/architecture/reviews/2026-11-16-frontend-architecture-assessment.md`.
  - H1, a breadcrumb XSS in the shared header, is **confirmed and latent**; it must be fixed before H2.
  - B1 (backend): the server's JSON-LD lacks `JSON_HEX_TAG`.
- **Baseline (PROPOSED):** `docs/publicdigit/architecture/publicdigit-frontend-architecture-baseline.md`. Keeps ADR-002; M1 is the template module.
- **Next action:** the Principal's decisions (assessment §8), then step 1 (H1 → H2), test-first. No application code changed.

## 📍 UPDATE (2026-11-16 later, Session B, frontend): **PBDIGIT-355 M1 fixed (F1–F4) and audited; awaiting the Principal's acceptance**
*Supersedes the "Open" list of the block below.*
- **Fixes:** F1–F4 fixed test-first (`99fdd1642`, `4fd091606`, `2ad1a911f`), local only and not pushed.
- **Accessibility and browser audit:** done; see guide 36. **No open finding in M1 itself.**
- **Outside M1, reported for a decision:** K1 (no focus or announcement after Inertia navigation, app-wide), S1 (`EmptyState` uses `h3`, shared), L1–L5 (shared header and footer).
- **Regression:** M1 15/15; full Vitest 299 pass / 4 fail (the existing Election baseline, 6 files) / 3 skipped; design check 91; the build succeeds.
- **Open:**
  - the Principal's acceptance (EP-02);
  - real place pages, blocked until geography is published;
  - a real screen-reader listening session and Safari, not possible here.
- **Next action:** the Principal's M1 decision.

## 📍 UPDATE (2026-11-16, Session B, frontend status): **PBDIGIT-355 M1 merged and pushed; acceptance and browser check pending**
*Supersedes the "Where" and "Open" lines of the 2026-11-15 M1 block below; that block is kept as history.*
- **Implementation:** complete. All five M1 commits (`f8ec41b05`, `635838a9b`, `83d3d11ca`, `cf9e69576`, `32bf02a90`) are in `election-flow-updated` through the Principal's merge `fa63f3ad0`, which is on `origin/election-flow-updated` (**pushed**). The manual test guide is merged as well (`f372518cd`). The worktree `../nrna1-m1-geo` has been removed.
- **Open:**
  - the Principal's acceptance (EP-02);
  - the real-browser check at desktop and mobile widths.
- **Not repeated:** neither the implementation nor the merge.

## 📍 UPDATE (2026-11-15, Session B, frontend): **PBDIGIT-355 M1, the read-only Reference Geography explorer, implemented; awaiting the Principal's acceptance**
*Written by Claude (Session B). State only; it creates no authority. Additive.*
- **Where:** branch `frontend/m1-geography-explorer` (worktree `../nrna1-m1-geo`), commits `f8ec41b05`, `635838a9b`, `83d3d11ca`, `cf9e69576`. **Not pushed, not merged.** Session A's working tree was not touched.
- **Done:**
  - read-only routes under `/geography` for signed-in users;
  - the additive published queries `topLevelAt` and `childrenInAnySchemeOf` (Principal: "Extend the contract");
  - the Explorer and Place pages (en/de/np);
  - guides 34, 35 and 36 in `developer_guide/reference_geography/`.
- **Verified:** isolated cluster 455; Geography unit 315; Vitest M1 10; 9 of 9 mutants killed; design check 91 (the baseline); the production build is fine.
- **Open:**
  - the Principal's acceptance;
  - a browser check at phone and desktop widths;
  - push and merge;
  - the next frontend milestones (M2 waits for PBDIGIT-349; Forum, Newsletter and Membership screens wait for their backend slices).

## 📍 UPDATE (2026-11-13): **Reference Geography G-4 at the Principal's acceptance boundary; G-2 and G-3 accepted; Deliberation discovery brief written**
*Written by Claude (Session A). State only; it creates no authority. Additive.*
- **PBDIGIT-346 (Reference Geography):**
  - G-2 accepted (F-1, F-2, D-229); G-3 accepted (D-230);
  - G-4a to G-4g implemented test-first: persistence, the publication ledger under one lock with the roster, use cases, trusted actor, production wiring, the no-bypass guard, the concurrency matrix;
  - all mutation sets verified by reason;
  - full cluster 220, database-free 221, architecture 318 with the same 4 baseline failures.
  - **Package:** `docs/publicdigit/architecture/reviews/2026-11-13-reference-geography-g4-acceptance-review.md`.
- **Principal decisions pending (before production):**
  - who D-84's platform owner is (production appointment stays closed);
  - the migration rollout control (the "test databases only" gate is a convention, not code).
- **PBDIGIT-347 (Deliberation):** discovery brief `docs/publicdigit/architecture/reviews/2026-11-13-deliberation-discovery-brief.md`; questions Q-D1 to Q-D5 open (Q-D1, public reading, is a GDPR Art. 9 [LQ]).
- **G-4 ACCEPTED with conditions (2026-11-13).** Architecture baseline revision 2 and ratchet A-1 to A-5 (PBDIGIT-348) are in Principal review: 198 known violations frozen; new ones fail `tests/Architecture/ArchitectureRatchetTest.php`.
- **Baseline ACCEPTED (2026-11-13). G-5 implemented: G-5a read model (verified), G-5b PlaceLookup, G-5c publication feed; in Principal review.**
- **G-5 closed (`c9cbfc682`), acceptance recommended.** PBDIGIT-348 DONE. **PBDIGIT-345 tasks 2 and 3 done** (registry and ResolutionService; per-organisation connection, T-26).
- **G-5 ACCEPTED 2026-11-13. G-6a candidates done (provenance fix `cde4e07f9`); G-6b objections done (`098abe0b6`). **G-6c design revision 3 ACCEPTED 2026-11-14 (full coverage; re-evaluate confirmers); G-6c-1 schema, G-6c-2 domain and G-6c-3 atomic Identity merge/reversal notices (accepted in principle) and **G-6c ACCEPTED WITH CONDITIONS 2026-11-14** (C1, C2 done; C3 open for the first feed consumer). **G-7 DONE 2026-11-14** (CLDR display names; D-231 records Option A). **G-8: importer done (guide 33); proposed sources presented; request drafts prepared (UNSD, ISO, Nepal documents); waiting on the Principal to send or obtain them. Membership resumed by the Principal (2026-11-14): **PBDIGIT-345 tasks 4–9 DONE** (T-24 passed in task 9); **tasks 10 and 11 DONE**; **PBDIGIT-345 DONE: ACCEPTED 2026-11-15 (D-235)**; tasks 12, 13 and 14 done (53 D-193 obligations: 0 whole, 3 partial, 3 blocked, 47 out of scope; task 14 acceptance package verified, 22 checks on committed content; new PBDIGIT-351 (M-6 backup controls, go-live blocker), 352, 353); acceptance limits recorded in D-235 (not production-ready; PBDIGIT-351 go-live blocker); PBDIGIT-350 (central relay same-second delay) recorded; Identity bindings PBDIGIT-349 opened (blocks real use of E-1)** (full-coverage correction), G-6c-6 (read model, feed, guard, acceptance). Open: G-7/G-8 inputs; G-4 production conditions (Platform Owner authority; migration-approval control).**
- **Next (the Principal's order; status report 2026-11-15):** ~~the acceptance decision on PBDIGIT-345~~ (accepted, D-235) → **Membership lifecycle, AUTHORISED 2026-11-15:** readiness assessment DONE; plan PROPOSED (`docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md`, story PBDIGIT-354); **plan APPROVED (D-236: Q-1 Option A; S2-1 … S2-6); S2-1 implemented and proven except D-177 row 20 (Q-2 decided, D-237; implemented in S2-5); S2-2 (Suspend / Restore) DONE; **S2-3 DONE (S2-3a contract, S2-3b resign now and record a death)**; next S2-4 (scheduled resignation): **Q-4 decided (D-239); S2-4a (domain) and S2-4b (schedule / withdraw, declaration store) DONE; S2-4c, S2-4d DONE; **S2-4 DONE 2026-11-16** (Q-5 → D-240 implemented); **S2-5a, S2-5b DONE** (Correct / Void, D-237, row 14; D-241 … D-243); S2-1 DONE (row 20); **S2-5 waits only on Q-9** (plan §7e); then S2-6; PBDIGIT-355 opened (guard gap)** (`MembershipStanding`; no rediscovery) → Forum / Deliberation (Q-D1 … Q-D5 first) → Newsletter (legal basis, retention, PBDIGIT-74, duplicate delivery first) → Geography production prerequisites. *(Superseded order, kept for history: G-6b objections → G-6c D-90 notices → (G-7, G-8 need Principal inputs) → PBDIGIT-345 task 4 onward → `MembershipStanding`;)* Forum and Newsletter discovery alongside, with the Deliberation discovery alongside → Membership (PBDIGIT-345: per-organisation connection replaces the `tenant` uses; trusted actor in delivery; then `MembershipStanding` and the lifecycle).

## 📍 UPDATE (2026-11-09): **Mobile channel: staged direction; PBDIGIT-338 and 339 verified (339 RED→GREEN; signed-in journey on a throwaway DB), uncommitted; Identity discovery done; PBDIGIT-340/341 raised**

| | |
|---|---|
| Direction | Principal: responsive web → one PublicDigit PWA → store app only on evidence. Mobile is a channel, not a context. Baseline (PROPOSED): `docs/publicdigit/architecture/reviews/2026-11-09-mobile-application-strategic-ddd-baseline.md` |
| PBDIGIT-338 | header, menu, member links, `dvh` layouts; browser-probed at six widths; vitest +12, no new failures; **not committed** (signed-in journey not browser-verified) |
| PBDIGIT-339 | member self-view was cached per organisation and role, not per user. Fix in `MembershipDashboardController` (self-view read per request) and 2 regression tests in `MembershipDashboardTest`. **Not run:** the main tree has a cached config (PBDIGIT-283 guard refuses); the clean worktree needs `.env`, which the agent may not link. Script: scratchpad `run-339-red-green.sh` |
| Next | Principal accepts 339, 338, docs → three separate commits → Identity participant-access tactical design (P-1 decided), after P-I1 (K4) and P-I5 (social sign-in) where needed. `PBDIGIT-340`: social sign-in **removed** (P-I5), uncommitted, awaiting acceptance; `PBDIGIT-341` (e-mail account matching) open |

## 📍 UPDATE (2026-11-07): **Social Contribution initiative: Phase 0 approved; `PBDIGIT-335` BLOCKED; no product code changed; S-1 security observation awaits a separate assessment**
*Written by Claude (Session A) on the Principal's instruction of 2026-11-07. State only; it creates no authority. Additive; the blocks below are unchanged. Full initiative state: `.claude/CONTEXT.md` (UPDATE 2026-11-07).*
- **Scope:** documentation and backlog only (`docs/publicdigit/architecture/reviews/2026-11-07-social-contribution-*`, `PBDIGIT-331`…`335`). **No change under `app/`, `routes/`, `database/` or `resources/`.**
- **Product facts found (static reading, not run):**
  - the April 2026 Contribution Points module is partial: `ContributionPointsService::awardPoints()` has no production caller; no verify or approve route. Status: historical experiment pending PO (`PBDIGIT-332`).
  - `EloquentCommitteeRepository` save path overwrites `left_date` of already-inactive assignments (corroborates GMAP G-9). No ticket yet; needs separate authorisation.
- **S-1 (security, outside the initiative):**
  - the legacy route `/user/{profile}` (`routes/user/userRoutes.php:54`, outside the auth groups) passes the `password` hash and contact fields via `UserController::show`. Not in `PBDIGIT-266`; the `X-Tenant-Id` item already is.
  - The detail is in local commit `43624fe1c`. **Do not push `election-flow-updated` until the Principal decides on the basis of a separate security assessment (R-05/R-06).** No route change and no ticket so far.
- **Next:** Principal decisions R-03 (Product Owner), R-05/R-06 (S-1 assessment), R-08 (data-protection advice), then R-04 (Phase 1).

## 📍 UPDATE (2026-10-26, later): **PBDIGIT-315 implemented: IP binding matches the voter's network (IPv4 /24, IPv6 /64), not the exact address**; awaiting PO acceptance; additive
- **Done:**
  - new pure `IpBindingNetwork`, used by `TrustLegitimacySecurityVerdict::ipBindingSatisfied()`;
  - supersedes PBDIGIT-247 B3 only (fail closed, whitelist-no-bypass and message unchanged);
  - RED → GREEN; binding suites 24/24; guide `developer_guide/election/ip_voting/09_…`.
- **Next:** PO acceptance; deploy (`php artisan optimize`). **PBDIGIT-316:** 14 security unit tests fail with and without this change (not analysed).

## 📍 UPDATE (2026-10-26): **PBDIGIT-307 implemented: the last-login IP is recorded on every login path**; awaiting PO acceptance; additive, the blocks below are unchanged
- **Done:** the `Login` listener `RecordLastLoginTimestamp` now writes `users.current_ip`. It was the invitation-link login that left it NULL (ONF East Asia: 46 of 51 logged-in voters). The duplicate write in `LoginController` was removed. RED → GREEN. Guide `developer_guide/election/voter_admission/10_…`.
- **Operational:** the fix covers future logins only. Affected voters must log out and log in again before the officer can capture their IP; no backfill is possible.
- **Next:** PO acceptance; deploy (`php artisan optimize`); tell the officer. **PBDIGIT-308:** 27 related and 93 `tests/Feature/Auth` failures exist without this change (stale fixtures).

## 📍 UPDATE (2026-10-16): **Laravel 12 upgrade ACCEPTED by the PO (EP-02) and merged into `election-flow-updated` (`ebdfee484`, not pushed)**; additive, the blocks below are unchanged
- **Done:**
  - Laravel 11.41.3 → **12.70.0**; Laravel-Excel 3.1 → 4.0.4 (PhpSpreadsheet 1 → 5); PHP floor `^8.3`.
  - Targeted update only; 5 commits `2bd6240a5`…`00db6eb40` on `feature/laravel-12-upgrade`.
  - ADR `docs/publicdigit/adr/ADR_20261015_2346_Laravel_12_And_Excel_4_Upgrade.md` (ACCEPTED); guide `developer_guide/framework_upgrade/`.
- **Evidence (against the Laravel 11 baseline):**
  - full suite: same 6,373 passing; 15 order-dependent regressions (PBDIGIT-295), 1 fixed (K7 decoder);
  - import tests: no PASS → FAIL after the Excel 4 `Import` marker fix;
  - deptrac 0 violations; tenant gate pass; PHPStan +1 known false positive;
  - `composer audit` 65 → 12.
- **Behaviour change accepted:** the `image` rule now rejects SVG (organisation and election logos, `StoreImage`). Audit of stored SVGs: PBDIGIT-299.
- **Not done:**
  - not pushed, not deployed;
  - the election-flow WIP (PBDIGIT-286 work, `VoterSlugStep` middleware removal) is **not yet re-verified on Laravel 12** beyond the import and anonymity tests.
- **Next:**
  - verify the WIP stories on Laravel 12 before committing them;
  - production rollout is a separate authorised task (PHP ≥ 8.3 on the server, staging first, never during an open election);
  - backlog: **PBDIGIT-300** (vote ids encode creation time, priority raised), 301 (12 advisories), 302 (mail TLS), 299 (SVG audit).
- **Branch switching:**
  - Laravel 12 branches: `composer install`.
  - Laravel 11 branches on PHP 8.5: `composer install --ignore-platform-req=php`.
  - After either, revert permission-only changes in `bootstrap/cache`.

## 📍 UPDATE (2026-10-15, later): **PBDIGIT-286 P5/P6 ACCEPTED by the Principal as a bounded implementation milestone; production release on hold**
- Recorded in the decision record (status annotation) with the residual risks. Commits `2f998b8ae`, `153ad7bf6` (not pushed).
- **Next:** O-3 (the Principal sends the operations request) → G-ADR-A for approval → P1/P2. No push, merge or deployment authorised.
- **O-3: BLOCKED — awaiting Operations evidence** (effective isolation in the app's session; default and source; overrides; pooler; version; who and when). Also outstanding: the ADR-A-T write-control confirmation. **G-ADR-A: PROPOSED r2.** The P5/P6 repository-verifiable items are closed (evidence `29`: 32 database-free files at `153ad7bf6`).

## 📍 UPDATE (2026-10-15): **PBDIGIT-286 P5 + P6 committed `2f998b8ae` (not pushed); awaiting Principal acceptance**
- **Done:** trust level from verification evidence (P5); refusal at `>=`, minimum 1, count via `IpVoteLimit::votesFrom` (P6). Evidence `docs/publicdigit/election/evidence/2026-10-15-pbdigit286-p6-evidence/`; guides 07, 08.
- **Not done:**
  - not accepted, not released;
  - production enforcement unverified;
  - full isolated suite and `nrna_test` not run;
  - `SecurityEventRecorderTest` fails (probably PBDIGIT-42, separate).
- **Open:** P1–P4 (O-3 → G-ADR-A; G-MIG), P7 (G-AUD2, PBDIGIT-42), P8, P9, G-REL.

## 📍 UPDATE (2026-10-14, **IP protections delivered (PBDIGIT-278 item 8, 285, 288 items 1–5, 287); PBDIGIT-286 policy decisions approved, plan DRAFT r3, no code**; additive, the blocks below are unchanged)

| | |
|---|---|
| 🎯 **Active ticket** | **Historical (2026-10-14):** **`PBDIGIT-286`** (the constitutional IP limit). **Planning only:** decision record **r3** and plan **DRAFT r3** committed (`914b773aa`); current-state snapshot `202496531`; guide 06, current behaviour (`7eab0a444`). **No code** |
| ✅ **Done (2026-10-13)** | **PBDIGIT-278 item 8** `7b3d15583`: one per-IP vote limit, default 10. **This supersedes the 2026-10-13 block's "unset → every voter refused" risk.** **PBDIGIT-285** `e3ea8b0b5`: one IPv4 whitelist matcher. **PBDIGIT-288 items 1–5** `6aeece4d4`, `8dd041fc8`: limit at the vote under a per-network lock, IP at the vote, IPv6 /64, audit at every refusal. **PBDIGIT-287** `bb06acb4d`: `TRUSTED_PROXIES` only. Guides: `developer_guide/election/ip_voting/00–05` |
| 📌 **Principal / Human Arbiter (2026-10-14)** | R1–R5 confirmed. **All PBDIGIT-286 policy decisions approved** (record §3.2), among them: freeze when voting opens; N ∈ [1, 50]; System B mandatory; D3 = A; `>=`; /64; frozen record (S2) + backfill of every opened election; lock before the single assessment; deployment window + maintenance mode; `NetworkLimitReached` without a number; chief/deputy only; R1-P. Plan approval, ADRs, migrations and test authorizations are **separate gates**. Strict TDD first |
| ⛔ **Open** | **Current (2026-10-15):** G-PLAN approved (P0 only); G-ADR-B and G-ADR-C approved conditionally; **G-ISO authorised for P5 only** (2026-10-14 18:54 UTC); still open: G-ADR-A, AUD-2 entry, G-MIG, G-ISO for other phases, G-AUTH-T, G-REL, O-3. *Historical list (before those decisions):* **PBDIGIT-286 gates:** G-PLAN · ADR-A, ADR-B, ADR-C · AUD-2 entry · G-MIG (migration + backfill design) · G-ISO · G-AUTH-T · G-REL · **O-3** (operations: production isolation level, before ADR-A). **Open points for the ADRs:** A-1 (`election_id` is a UUID string; the approved hash wording says integer), A-2 (stored `none`/`ip_strict`). **BL-EMAIL** backlog item approved in principle, not created (separate task). **PBDIGIT-288** items 6, 7, 9 (8 now decided under 286 D7). **PBDIGIT-284** parked. **Ops:** `.env.example` (`VOTING_TRUST_PROXIES` out, `TRUSTED_PROXIES` in, by the owner); **set `TRUSTED_PROXIES` in production before voting opens** |
| 🧾 **P0 + decisions (2026-10-14)** | G-PLAN approved (P0 only); A-1 confirmed. ADR-A/B/C r2 drafted (`d01c99e81`). **Decisions recorded** (`0b51f5aef`, record §3.4): **A-2** APPROVED · **A-2b** APPROVED WITH CONDITIONS · **empty-end-time block** APPROVED, any election (narrowing needs E-D1 to E-D5 plus a decision) · **G-ADR-B, G-ADR-C** APPROVED CONDITIONALLY · **ADR-A-T** rule APPROVED, operations condition **not** satisfied · **G-AUD2** PENDING · **O-3, G-ADR-A** BLOCKED · **G-ISO, G-AUTH-T, G-MIG, G-REL, P1** NOT AUTHORISED. Backlog: PBDIGIT-289 + PBDIGIT-282 extension (`7eb57cf15`); the PBDIGIT-289 scheduled-transition gap is a known interaction |
| ⚠️ **Test-database safety** | **Before any test or database authorisation:** the PBDIGIT-283 guard checks only the default connection, after boot. `pgsql_audit`/`pgsql_geo` aren't pinned in the default suite (U-1–U-4). **Remediation recorded as an `OPEN` extension of PBDIGIT-283** (`3fd58af8c`; six acceptance criteria; evidence runs need separate authorisation). It **blocks PBDIGIT-286 G-ISO**. **No PHPUnit, Artisan migration/reset or database operation** until it's implemented and the runs are authorised. *Historical: PBDIGIT-283 is `DONE` (2026-10-14, closure record), so this block is lifted; G-ISO was then authorised for P5 only. Each run still needs its own authorisation.* |
| 🔎 **P1 readiness (2026-10-14)** | Read-only review done; sequence P1.1–P1.6 (fitness test → model guard → conditional write → conditional opening paths + race tests → A-2 → regression). **G-A1 to G-A4 APPROVED** and recorded (`ac2930264`): the after-end lock isn't refused · `settings_version` only by the controller · P1 makes both opening paths conditional, P3 adds capture · T-1/T-2 move to P2. Deliberate test change: `VotingSecurityVerdictAdapterTest:181,231`. P1 regression suites are on `nrna_test` (need G-AUTH-T) |
| 🧭 **Review decisions (2026-10-14, uncommitted docs)** | G-A2 kept · **G-A1 clarified** (after-end lock ≠ opening; `captured_by = scheduled_after_end`) · **F9 → P2 AC-3a** (atomic optimistic `settings_version`; stale refused; concurrent → one accepted, +1 once) · **F10** (P1 adapter-test change, preserving meaning; P4 follow-up) · **PBDIGIT-283 plan r2** (`docs/plans/20261014-1347-pbdigit283-test-database-safety-remediation-plan.md`; r1 `b71137e62`): F1–F7 applied (hook timing verified, `DATABASE_URL`, shared rules, marker before hook, 12 tests classified, fail-safe negative run, default connection constrained) |
| ▶️ **Next authorised action** | **None.** **PBDIGIT-283 plan r2 APPROVED (G-PLAN-283) with D-283-1 to D-283-4 and C-1 to C-3 (2026-10-14).** **G-RUN-DF authorised** (`vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php <path>` only; never `phpunit.pbdigit274.xml`). **PBDIGIT-283 R1 ACCEPTED (2026-10-14):** shared `DatabaseTargetRules`, `DatabaseFreeTest` marker (pre-boot neutralisation in `createApplication()`), 12 tests marked; guide `developer_guide/testing/01`. Found `PBDIGIT-290` (the committee handler binding queries on resolve). R1 committed `164f74066`. R2 committed `6d394e6e1`. **R3 committed (2026-10-14):** pre-provider hook in `createApplication()` refuses an unsafe loaded configuration for every Laravel-booting test; guide `developer_guide/testing/03`. R3 is `17167dec3` (with the R1 cached-config test fix). **R4 accepted and committed (2026-10-14, `b7138fafa`):** `LaravelBootIsGuardedTest`; 4 tests that booted Laravel themselves migrated to `CreatesApplication` as database-free (option A); backlog `PBDIGIT-291` (separate from `PBDIGIT-290`). **R5 committed (2026-10-14, `ac66fd940`):** `NoReachIntoAuditOrGeoTest` + `ConnectionReferences`; no migration names a connection; `app/` reaches only R3-confined configured connections; guide `developer_guide/testing/05`. **G-RUN-NEG authorised; R6 negative PREPARED, NOT EXECUTED (uncommitted):** harness `tests/Evidence/Pbdigit283/negative-evidence.php` + preflight + canary + pure rules (`NegativeEvidence`, 34 tests); **Option A** exception for the hard-coded `testing` connection (exact match only); security backlog **`PBDIGIT-292`** (tracked plaintext password). Prepared `eb18ccfa9`. **Run 1 aborted before the canary** (Laravel's framework-merged `mariadb` entry; no MariaDB in use); corrected test first (`DB_URL=''`, strict `mariadb` checks); backlog **`PBDIGIT-293`** (`DB_URL` not covered by R1/R2). Corrected `4ce631f39`. **R6 negative run 2: EVIDENCE, accepted by the Principal (2026-10-14);** criterion 4 met (`docs/publicdigit/election/evidence/2026-10-14-pbdigit283-r6-negative/`). **R6 positive stage 1 accepted (2026-10-14):** one database test via `phpunit.xml` on `nrna_test` (`migrate:fresh` explicitly permitted), OK. **Stage 2 (Unit) accepted (2026-10-14):** no PBDIGIT-283 refusal or misdirection; the suite has ~546 unrelated failures (triage summary in the evidence README). **Stage 3 accepted (2026-10-14):** Feature (re-run with `memory_limit=1G`, complete) + Architecture; 0 PBDIGIT-283 refusals; PBDIGIT-283's architecture tests pass on the real DB. **PBDIGIT-283 `DONE` (2026-10-14), closure approved** (`docs/publicdigit/reviews/2026-10-14-pbdigit283-closure-record.md`); a forensic review of the positive evidence gave PASS for database safety (the identity of `nrna_test` is inferred, not observed; wording corrected). **Next options (historical, superseded the same day: G-ISO was authorised for P5 only, see below):** PBDIGIT-286 G-ISO may be considered (separate authorisation; still waits on O-3 → G-ADR-A); backlog items for the unrelated suite failures created: `PBDIGIT-294` (schema/data drift), `295` (no per-test isolation on PostgreSQL), `296` (tests out of step with code), `297` (error-handler risky notices), `298` (`memory_limit`), all `OPEN`, not authorised; PBDIGIT-292 credential review (security). The standing rule against destructive commands on `nrna_test` is unchanged. **Focus (Principal): IP work only.** **PBDIGIT-286 G-ISO + P5 authorised and implemented (2026-10-14, uncommitted, awaiting review):** trust level from real verification evidence (port + adapter + evaluator); database-free 7/17, isolated 7/8 on `pbdigit274_isolated_test`. **Independent review PASS WITH FINDINGS; F1–F7 addressed (2026-10-14), awaiting the Principal's review, not accepted:** P5 must not be released without P6 (`>` lets a network complete L + 1: 7 attested / 4 unverified at N = 6); database-free P5 8/18, regression NetworkRestriction 5/8 and LaravelBootIsGuarded 18/30, all exit 0; isolated F4 run 8/12, exit 0, guard confirmed (evidence `06`); **second independent review (2026-10-15): PASS WITH FINDINGS; documentation findings N1, N2, N5, N6 and F7 corrected; P5 still not accepted; Principal decisions pending on the P5+P6 release control and N7 (unconditional verification read)**; `TrustPolicyEvaluatorTest`/`D4Test` not database-free, not run. Not authorised: O-3, G-ADR-A, G-MIG, G-AUD2, G-REL, P1–P4, P6–P8. G-RUN-POS not authorised (it would wipe `nrna_test`). G-RUN-NEG and G-RUN-POS are not authorised. **In parallel:** O-3 → G-ADR-A; G-AUD2. PBDIGIT-286 P1 needs O-3 + G-ADR-A + a G-ISO authorisation covering P1 (the current one covers P5 only; PBDIGIT-283 is done) + explicit authorisation (steps P1.1–P1.6, named database) |
| 📚 **Read first** | `docs/publicdigit/reviews/2026-10-14-pbdigit286-principal-decision-record.md` · `docs/plans/20261014-1038-pbdigit286-constitutional-ip-limit-plan.md` · `developer_guide/election/ip_voting/00_index.md` · sessions `2026-10-13.md` (IP section), `2026-10-14.md` |

---

## 📍 UPDATE (2026-10-13, **PBDIGIT-274 voter-slug lifecycle: S2–S9 implemented and committed; release (G8) and closure pending**; additive, supersedes the "Next authorised action" of the 2026-10-11 block below)

| | |
|---|---|
| 🎯 **Active ticket** | **`PBDIGIT-274`**, implementation complete on the isolated database. **Still blocks the deployment of `PBDIGIT-273`** until G8 |
| ✅ **Done** | **Gates:** G2–G7 met. **Slices** (separate commits, not pushed): S2 migration `7ded36437` · S3 issuer `0cb7c1111` · G6 `f3447a931` · S4 `ac84ca4dc` / `4beb3cfbb` · S5 `e2bd4cc8a` · S7 `0aaadb31c` · S6 `ac2a4736c` · S8 `46bcdb9f7` · S9a `083e4e785` · S9b `cd259e82c` · S9c `712fa9250`. **Developer guides 05–14:** `abdb3b4db`. **Whole isolated suite:** 94 / 490 green |
| 📌 **PO decisions (2026-10-13)** | O-5 = (b) plain 404 · F-B (false "try again" after commit) repaired · F-A (receipt absorbed) accepted → `PBDIGIT-279` · S9c: live log sites only, dead code → `PBDIGIT-278` item 9 |
| ⛔ **Open** | **Default-suite regression:** blocked, needs a test database other than `nrna_test`; four updated default-suite tests not run. **G8:** release owner; the S2 migration on `nrna` (runbook, plan section 11.1); the baseline query; **confirm `MAX_USE_IP_ADDRESS` is set in production** (`PBDIGIT-278` item 8: unset, every real voter is refused at verification). **Closure:** `PBDIGIT-276` outcome; backlog D1–D4 |
| ▶️ **Next authorised action** | **None.** Waiting for the PO on the default-suite regression and G8 |
| 📚 **Read first** | plan `docs/plans/20261011-2302-voter-slug-lifecycle-plan.md` · to-do `docs/publicdigit/implementation/2026-10-12-PBDIGIT-274-next-steps-todo.md` · guides `developer_guide/election/voter_slug/00_index.md` · session `.claude/sessions/2026-10-13.md` |

---

## 📍 UPDATE (2026-10-11, **PBDIGIT-274 voter-slug lifecycle: plan approved, slice S1 implemented (database-free)**; additive, the blocks below are unchanged)

| | |
|---|---|
| 🎯 **Active ticket** | **`PBDIGIT-274`**: fixed slug lifetime from `created_at`, replacement by a new row, election-specific issuance. **Blocks the deployment of `PBDIGIT-273`** |
| 📄 **Plan** | `docs/plans/20261011-2302-voter-slug-lifecycle-plan.md` (rev 10 + R11-1, frozen; **approved G2** by the Human PO / ARB). Decisions in its section 2.1a; O-9 = (a), O-10 = (B). **O-5 still open (before S7)** |
| ✅ **S1 done (database-free)** | `VoterSlugLifetime` (single rule, strict config, 503 on misconfiguration) · guard order V-5a → V-4 → V-5b · `VoterSlugRouteLookup` (no model events, only `'tenant'` scope removed); the binding no longer answers 410. 72 tests / 424 assertions, exit 0. Evidence `docs/publicdigit/election/evidence/2026-10-11-voter-slug-lifecycle-s1/`. **In HEAD:** committed as `a78d7c2f2`, removed from HEAD by the unrelated `118193320`, restored byte-identical in recovery commit `4d83dffc0` (no history rewrite, no push, no database operation) |
| ⛔ **Gated** | S2–S9; migration approval (G3); the isolated test database (G4 / G5, **never `nrna_test`**); G6, G7, G8 |
| 📝 **Follow-ups recorded** | stale 410 expectation in `ConstitutionalVotingProtectionTest` (S7); the binding's `slug_prefix` log site (O-7 classification) |
| ▶️ **Next authorised action** | **None.** S2 design reviewed 2026-10-12 (REVISE → clarifications in plan section 11.0). **G3 APPROVED 2026-10-12** (isolated test database only). **S2 step 1 (identity guard, database-free) committed 2026-10-12; step 1b (review corrections: nothing approved before G4) committed 2026-10-12.** **G4 met 2026-10-12** (`pbdigit274_isolated_test`, `pg_hba`-confined); `APPROVED_NAME` committed in `bacef4220`. **G5 passed 2026-10-12**; step tracking pinned to the slug's organisation (`59ce21fbe`, `b1364337f`). Waiting for: the authorisation of the S2 migration; G6–G8 not executed. **PBDIGIT-274 stays IN PROGRESS** |

---

## 📍 UPDATE (2026-10-11, **Adjudication: readiness review and current-state snapshot**, read-only; additive, the blocks below are unchanged)

| | |
|---|---|
| 🔬 **State** | built and covered by tests, **not running end to end in production**. Snapshot: `docs/publicdigit/reviews/2026-10-11-adjudication-context-current-state.md`; review and plan: `…-adjudication-readiness-review-and-d03-scope.md`. No test was run; nothing decided |
| ⚠️ **Correction** | **D.0.3 is the voting-security track (`PBDIGIT-45` / `240`), not an Adjudication prerequisite.** `VOTING_CONSTITUTIONAL_MODE` defaults to `true` and currently has no effect |
| ⛔ **Blocking order** | ARB Q1–Q7 (tenant context, `PBDIGIT-211`) → `178` (R-91) → `177` + Governance contract `191` → `174` → `182` |
| ▶️ **Next action** | PO scope decision **P-0** (the Adjudication chain or the D.0.3 track), then the ARB ruling on Q1–Q7. Then: IDs for the drafts T-3 / T-5; an isolated test database. **No implementation authorised** |

---

## 📍 UPDATE (2026-10-11, **Voting: `VerifyVoterSlug` guard, `PBDIGIT-273`, IN REVIEW**; additive, the blocks below are unchanged)

| | |
|---|---|
| 🎯 **Active story** | **`PBDIGIT-273`**: `VerifyVoterSlug` checks V-1 auth, V-2 route type (`election.demo`), V-3 owner, V-5 revoked, V-4 expiry at `>=` plus a fixed lifetime from `created_at`, V-6 election / organisation |
| 🔬 **Evidence** | `docs/publicdigit/election/evidence/2026-10-11-verifyvoterslug/`: database-free unit file 31 tests / 328 assertions, exit 0 (RED → GREEN recorded). **Request-path tests written, NOT run** (they need an isolated test database) |
| ⚠️ **Deploy gate** | **Do not deploy without `PBDIGIT-274`:** `ElectionVotingController::start` restarts sessions on old or soft-deleted rows, which the guard now rejects |
| 🗂️ **Backlog (documented only)** | `PBDIGIT-274` lifecycle (next; migration PROPOSED) · `275` request-path gaps (`/votes` reachable; lifetime bypass hypothesis unverified) · `276` renderer logs the raw slug · `277` correctness defects · `278` hygiene |
| ⛔ **Test database** | isolated, identity-verified database only; the in-session `nrna_test` answer is withdrawn |
| ▶️ **Next action** | **Committed 2026-10-11** (`6d3b9e1e0`, `560720590`; Human PO instruction), not pushed. **Merging to main is blocked until `PBDIGIT-274`** (architect review). Next: the `PBDIGIT-274` plan → Principal Reviewer → Human PO approval (plan and, separately, the migration) → Human PO acceptance of 273 |

---

## 📍 UPDATE (2026-10-11, **Membership Slice 2a, `PBDIGIT-271`: implemented and hardened locally, IN REVIEW**: Membership session; additive, the blocks below are unchanged)

| | |
|---|---|
| 🎯 **Active story** | **`PBDIGIT-271`** Slice 2a (database-free): D-1 basis guard, closed ending kinds, required decision date with no future dating, interim Admit authority (End denied until G-1), R5 / R7 / R8 fitness tests. **Hardening after the independent review:** H1 / H1-b (infinite dates = invalid input, `InvalidArgumentException`), H2 (name-resolving creation-path scan) |
| 🔬 **Evidence** | `docs/publicdigit/membership/evidence/2026-10-11-slice2a/` and `…-slice2a-hardening/`. Regression: Domain 114, Application 61, Infrastructure 13, architecture 49, C-1 + G6 5 786 assertions (0 mismatches; oracle / golden unchanged); all exit 0. **PostgreSQL not run** (held) |
| 📄 **Plan / guide** | `docs/plans/20261011-0010-membership-slice2-command-rules-plan.md` rev. 5 (§15) · `developer_guide/membership/08_slice2a_admit_end_command_rules.md` |
| 🗂️ **Backlog** | `PBDIGIT-272` (`VoterSlugStep.php` is not valid PHP; excluded by name from the R7 / R8 scan) · `PBDIGIT-264` status synced (F-1 / Option E / F-3 done on the test double; F-2 / F-4 / F-5 held) |
| ⛔ **Held** | PostgreSQL Part 2, Slice 2b, provisioning and binding, HTTP / UI, the D-6 / R10 cutover, ending authority (G-1) |
| ▶️ **Next action** | **Committed 2026-10-11** (`834a4f65c`, `14f89d18e`; Human PO instruction), not pushed. Next: Principal Reviewer (ChatGPT) review of the hardening evidence → Human PO / ARB acceptance decision. Architect-review follow-ups: an `end_kind` CHECK constraint (Slice 2b); R5 onto the parser scan |

---

**Updated:** 2026-10-06 *(additive — the **IP evidence / IP Binding** block is the newest)*

---

## 📍 UPDATE (2026-10-09, **Adjudication / correction loop: remediation gate; T-1 runtime-confirmed, T-4 cross-tenant write found; ARB ruling pending**: election session)

| | |
|---|---|
| 🎯 **Active ticket** | **`PBDIGIT-211`**: tenant context for non-request execution (scope clarified 2026-10-09 to the outbox / inbox relay and consumers; AC-R1…R4) |
| 🔬 **Evidence** | Isolated run on **`nrna_test_adjudication`** (`nrna_test` untouched): `tests/Feature/Contexts/Shared/Messaging/RelayTenantContextTest.php`, **5 tests: 3 fail, 1 pass, 1 incomplete (RED characterisation, not a passing suite)**. **T-1** confirmed (relay → `Tenant context not set`). **T-4** cross-tenant write under an ambient tenant (A's event processed under B, marked completed; not reachable in today's cron invocation). **T-5** `outbox_processing_errors` has no migration |
| 📄 **Records** | `docs/publicdigit/reviews/2026-10-09-adjudication-programme-status-recovery.md` · `…-adjudication-remediation-gate.md` (§10 execution record) · `…-arb-decision-request-tenant-context-non-request-execution.md` (Q1–Q7 + PO proposed direction §7, **not a ruling**) · discovery / blueprint `…-election-review-committee-discovery.md`, `…-election-adjudication-blueprint.md` |
| ⛔ **Blocking dependency** | **ARB ruling Q1–Q7** (incl. mismatch and soft-deleted-organisation semantics) → then PO authorisation of the 211 fix |
| 🗂️ **Backlog** | T-2 → annotated on `PBDIGIT-181` · **T-3, T-5 drafted, IDs await PO approval** (gate report §10.8; T-5 prioritised) |
| 🔒 **Binding order (unchanged)** | `178 → 177 → 174 → 182`; no issuance-path caller before 178 |
| 🧾 **Decision gate** | Ready for human review: `…-adjudication-remediation-gate.md` §11 (ARB table Q1–Q7, PO table rows 1–5, DoD-warning disposition) |
| ▶️ **Next authorised action** | **None.** Waiting for: the ARB ruling; PO approval of the T-3 / T-5 items; commit authorisation (211 addendum, RT test, review documents; `PBDIGIT-256` reviewed separately) |

---

## 📍 UPDATE (2026-10-09, **Membership Slices 0 / 1a / 1b implemented; 1b acceptance review done; Slice 2 decisions open**)

| | |
|---|---|
| ✅ **Implemented** | Slice 0 kernel (`PBDIGIT-258`), Slice 1a port and concurrency (`PBDIGIT-259`), Slice 1b PostgreSQL adapter (`PBDIGIT-260`, migration **not rolled out**) |
| 🔎 **Review** | `docs/publicdigit/reviews/2026-10-09-membership-slice1b-acceptance-review-and-slice2-decision-closure.md`: independent review recommends ACCEPT WITH CONDITIONS; F-1 far-date defect → `PBDIGIT-264` |
| 📄 **Plan** | `docs/publicdigit/reviews/2026-10-09-membership-pbdigit264-plan-ratification-pack-and-cutover-gate.md` (264 plan, cutover gate C-1…C-10) · participation draft `2026-10-09-participation-semantic-contract-draft.md` · new `PBDIGIT-265` |
| 🧭 **PR dispositions** | F-4b · N1 · F-3 approved · DV-1 primary record found (countersign recommended) · plan §10; kernel-admissibility research in `docs/publicdigit/membership/architecture/models/` |
| 🏛️ **Committee discovery** | `docs/publicdigit/reviews/2026-10-09-committee-responsibility-authority-and-membership-boundary-discovery.md`: CQ-1…CQ-10 open (Election Committee vocabulary collision); G-AUTH-1 port gap; `PBDIGIT-266` security investigation |
| 📚 **Synthesis** | `docs/publicdigit/reviews/2026-10-09-membership-theory-synthesis-and-implementation-readiness-audit.md` — theory A, evidence register B (kernel MSI 83 %/covered 92 %), traceability C, roadmap D; next action: authorise `PBDIGIT-266` tests |
| 🔐 **266 plan** | `docs/publicdigit/reviews/2026-10-09-membership-audit-challenge-and-pbdigit266-test-plan.md` — audit errata E-1 (D-1 collision), E-2 (correction before cutover); 266 reclassified + item 5 (X-Tenant-Id trust); 22-test plan awaiting PO authorisation |
| ⚖️ **Human ARB (2026-10-09)** | `docs/publicdigit/reviews/2026-10-09-membership-human-arb-decision-record.md`: **ARB-MEM-01** correction before cutover = mandatory gate · **ARB-SEC-01** `PBDIGIT-266` tests only after isolated test-DB readiness (gate **FAIL**: no dedicated DB; no tests run) · **ARB-DEC-01** D-1 = INV-FID kept, S2-D1…D6 a proposal · **ARB-MEM-02** Slice 1b conditionally accepted · **ARB-TEST-01** TG-1…5 = `PBDIGIT-267` (not authorised). **Waiting:** a dedicated 266 test DB (PO), P1–P5, Slice 1b acceptance act, DV-1 countersignature, 264 / 267 authorisation |
| 🧩 **Correction slice C-1 (2026-10-10)** | **Implemented; acceptance correction done; independent review: ACCEPT WITH EXPLICIT CONDITIONS; conditions recorded; formal acceptance PENDING (G3: PR, then Human PO / ARB)** (`PBDIGIT-268`). Evidence: acceptance review `docs/publicdigit/reviews/2026-10-10-membership-c1-acceptance-review.md` §11–§12 · independent review `…-c1-correction-independent-review.md` · kit `docs/publicdigit/membership/architecture/models/c1_sensitivity/` · guides 04, 05. C-AMEND-1 adopted (contract §14.5 C-3 / C-4 entry criteria; register row 5; CQ-3 OPEN). Runner hardening `PBDIGIT-269` (OPEN, not authorised). F-1 → C-4. Persistence unverified; wider Membership suite has errors outside C-1. Still forbidden without separate authorisation: C-2, C-3, C-4, runner code, adapter, cutover, live writes |
| ❓ **Waiting** | Principal Reviewer: accept 1b; authorise 264; ratify D-1 … D-5(b) (consent basis, no pending member, End kinds, interim authority, effectiveAt range); approve the participation research contract |
| ▶️ **Next** | `PBDIGIT-264` → Slice 2 (command wiring, no entry point) → Slice 3 (cutover R10) → Slice 4 (HTTP). **Nothing starts without authorisation** |

---

## 📍 UPDATE (2026-10-08, **Membership architecture RATIFIED, frozen for implementation**)

| | |
|---|---|
| ✅ **Ratified** | Principal Reviewer act, 2026-10-08: Architecture D + B′, D1, fact / correction algebra, CFC+, temporal model, concurrency requirement. Record: `docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md` (recorder's notes N-1…N-6) |
| 🧊 **Frozen policy** | BD-I5 = no overlap per (p,o) · BD-REV = trim (correction of an annulled fact: inert; of a voided fact: refused) · BD-SYNC = transactional |
| ❓ **Still open** | BD-REV-ER (absorbing correction; recommended: refuse) and the other policy-only BD / LQ / DS items (verdict §E) |
| ▶️ **Next** | **EP-01 Membership Implementation Design**: Readiness → plan → **PO approval** → then slices. Not started |

---

## 📍 UPDATE (2026-10-06, **IP evidence + IP Binding delivered: PBDIGIT-222, 250, 247**)

| | |
|---|---|
| ✅ **PBDIGIT-222** `284c9fdea` | Capture IP = separate evidence (`voter_ip_verifications`); "Voter's IP Verification" setting (`ip_verification_enabled`, not security policy); `voter_verification_mode` legacy |
| ✅ **PBDIGIT-250** `655c2a17c` | Read-only voter list shows identity / IP **states only** (`App\ReadModels\VoterVerificationStates`) |
| ✅ **PBDIGIT-247** `6bbdb9145` | IP Binding: captured AND matching, fail closed, at forEntry / forCast; `ip_binding_enabled` locked; `SecurityVerdict::IpBindingDenied` (E2-D4 narrow supersession); `capture_voter_ip` window |
| ⚠️ **Dev DB** | The PO applies migration `2026_10_06_000003` (and `000001` / `000002` if still pending) |
| ❓ **Next** | **PBDIGIT-251**: Voter Management is 403 from SetupNomination, so the verification / re-capture buttons are unreachable during voting (contact data must stay unchangeable). RED first, after authorisation |

---

## 📍 UPDATE (2026-10-05 night, **Q3 decided (D1/D2/D3/D6) — characterization RED committed; 2B not authorised**)

| | |
|---|---|
| 📐 **Q3** | `docs/publicdigit/reviews/2026-10-05-q3-security-policy-surface.md` — policy model = constitutional fields (`max_votes_per_ip`, `network_binding_strategy`, `device_binding_strategy`, `ip_whitelist`); evaluation only at `forEntry()` / `forCast()`; `MAX_USE_IP_ADDRESS` not a runtime source; binding / device = inert candidates |
| 🧪 **Characterization** | `SecurityPolicySurfaceCharacterizationTest` 11/11 confirm C1–C6 (whitelist fail-closed, settings ineffective, env overrides policy, step-4 env-unset refusal, dead start check, inert binding) — characterization only |
| 🐞 **PBDIGIT-233** | step-4 occurrence reopened: missing `components.error_message` view → generic `system` error |
| ❓ **Next** | PO: Q3-D4 (start page), D5 (whitelist semantics), D7 (tenant scope) → authorise 2B stories one at a time (2B-1 whitelist recommended first) |

---

## 📍 UPDATE (2026-10-05 night, **PBDIGIT-240 RESOLVED — I3 for the final cast**)

| | |
|---|---|
| ✅ **PBDIGIT-240** (I3) | Design `7d948969f` (D-240-1…4) · RED `c6490376c` · GREEN: `store()` consumes one `SecurityAssessment` (verdict, outcome, envelope) from the Security Verdict Authority; `verdictFor()` derived; no inline evaluation. **I3: one security authority is enforced for the final-cast security assessment.** Regression 583/333/19, no pass → fail. Guide `final_cast/09` |
| 📊 **Matrix** | I3 → 🟢 final cast, 🔴 whole path (checks #2–#6 outside the authority) · I9 → 🟢 four-field boundary, 🟡 surface (Q3) |
| 🧭 **Next** | **Q3** — define the security-policy surface (facts: the authority reads `max_votes_per_ip`, `network_binding_strategy`, `ip_whitelist`; `ip_restriction_*` read only by `resolveIpBlock`; `voter_verification_mode` read by nothing) → **2B** consolidate / retire #2–#6 · decisions A8 / A5 / A6, D6, PBDIGIT-242, D4.1 |

---

## 📍 UPDATE (2026-10-05 night, **PBDIGIT-244 RESOLVED — I9 enforced for the four-field boundary**)

| | |
|---|---|
| ✅ **PBDIGIT-244** (I9) | RED `58b0ec769` · GREEN: `Election::SECURITY_POLICY_FIELDS` (`ip_restriction_enabled`, `ip_restriction_max_per_ip`, `ip_whitelist`, `voter_verification_mode`) locked from ReadyForVoting — application refusal (whole PATCH) + model guard. `SecurityPolicyLifecycleLockTest` 26/26; regression: only the `VotingSecurityVerdictAdapterTest` whitelist fixture changed, repaired fixture-only. Guide `election/settings/01` |
| 📊 **Matrix** | I9 → 🟢 for the current boundary, 🟡 policy surface (Q3). I3 remains 🔴 (PBDIGIT-240) |
| 🧭 **Next** | PO architectural review → PBDIGIT-240 / I3 (decision first: verdict-only vs richer assessment, telemetry owner) · Q3 · anonymity decisions A8 / A5 / A6 · D6 · PBDIGIT-242 · D4.1 |

---

## 📍 UPDATE (2026-10-05 night, **PBDIGIT-243 RESOLVED — final-cast exits fail closed**)

| | |
|---|---|
| ✅ **PBDIGIT-243** (F-V9) | RED `da54c03c5` · GREEN: Exit B (`validateVotingIpWithResponse()`, after the lock) now calls `failCastClosed()` — transaction rolled back, lock released; latent until `users.voting_ip` exists (PBDIGIT-234). Exit A (fresh membership, before the lock) already rolled back itself — kept as a characterization. Evidence: `FinalCastExitSafetyTest` 3/3, Phase 4 suites 4/4 · 7/7 · 6/6, 97-suite regression unchanged from `33bef9f7d` (579 / 334 / 19, no status change). Guide `final_cast/08` |
| 📊 **Completion matrix** | `docs/publicdigit/reviews/2026-10-05-voting-constitution-i1-i13-completion-matrix.md` — I1/I4/I6/I7/I11/I12/I13 enforced on the real final cast; I2/I5/I8/I10 partly; **I3 not met**, **I9 not implemented** |
| 🧭 **Agreed order (next)** | PBDIGIT-240 (Stage C) → Q3 / 2B → F-V4 → R3 — not started until the matrix review |
| ❓ **Next** | PO: review the matrix findings (I3, I9) · PBDIGIT-240 decision (verdict-only vs richer assessment, telemetry owner) · decisions A8 / A5 / A6, D6 (PBDIGIT-236), PBDIGIT-242, D4.1, Q3 |

---

## 📍 UPDATE (2026-10-05 night, **VE-01 ballot integrity GREEN — PBDIGIT-237 RESOLVED**)

| | |
|---|---|
| ✅ **PBDIGIT-237** (VE-01) | ADR revision 3 `22c3e5f40` · GREEN `33bef9f7d`: real-election final cast validates the session ballot against the authoritative ballot (`BallotValidator`, `AuthoritativeBallotQuery` over `BallotAssemblyService`) after `forCast()` and before the CAS; only a `ValidatedBallot` is persisted (`saveValidatedVote()`); D5 approved-only; demo unchanged. `FinalCastBallotInvariantTest` 22/22; 97-suite regression vs `22c3e5f40`: 0 pass → fail, 334 failures unchanged. Guide `final_cast/07` |
| 🔒 **Decisions in force** | missing regional list = empty · 8 `BallotIntegrityCharacterizationTest` cases kept · B2 / R4-4 use a throwing `Vote::created` double · D6 still open (`users.region` interim) |
| 🆕 **Backlog** | `PBDIGIT-242` — fully empty real ballot accepted as a participation-only vote (decision needed) |
| 🧭 **Agreed order (next)** | final-cast exit story (membership redirect reachable, IP-validation exit latent) → completion matrix (parallel) → PBDIGIT-240 → Q3 / 2B → F-V4 → R3 · A8 decision |
| ❓ **Next** | PO: authorise the final-cast exit story (RED first) · decisions D6 (PBDIGIT-236), A8, PBDIGIT-242, D4.1 environment, Q3 |

---

## 📍 UPDATE (2026-10-05 night, **PBDIGIT-238 DONE · PBDIGIT-239 Stage A + B GREEN · Stage C deferred → PBDIGIT-240**)

| | |
|---|---|
| ✅ **PBDIGIT-238** (CodeController real-election boundary — was "Track B") | R0 blueprint + characterization `b90547add` · R1 RED `f722520dc` · R1 GREEN `7a8407d06`: `getElection()` refuses non-real elections (403) before any Code / session / step access; demo session bypass and demo re-vote reset (reset `has_voted`) removed; unconditional `has_voted` guards; no plaintext code in logs. Baseline 47 files unchanged per test |
| ✅ **PBDIGIT-239** (entry authorization, ADR §3.1) | blueprint `ca9629b99` · 2A RED `430d28742` · **Stage A** `0578091f8` — one Security Verdict Authority (`VotingSecurityVerdictQuery` + `TrustLegitimacySecurityVerdict`, extraction of the final cast's inline assessment; adapter == inline oracle) · **Stage B** `d90131361` — `VotingAuthorization::forEntry()` (E1 fresh `decide()` + E2 supplied verdict) in `CodeController::create()` (after the tenant binding, before code creation / e-mail) and `store()` (own tenant binding, validation, then decision); fail closed. Intended change: the existing IP-density rule also refuses at entry |
| ⏸ **PBDIGIT-240** (deferred Stage C) `f5d920b80` | `VoteController::store()` keeps its inline security assessment — it needs the four-valued `LegitimacyOutcome` and the trust envelope (gate messages, audit, divergence telemetry). Decide verdict-only vs richer assessment and telemetry ownership first |
| 📘 **Guides / log** | `developer_guide/election/code_step/` (00–02) + session log `8bb7236cc`; corrected after source review: on `create()` denial the tenant may already be bound; decision order E1 → supplied E2; `isUserEligible()` still a transitional gate after `forEntry()` (R3). Stale `CodeController` comments corrected `0c5aa0f91` (comment-only) |
| ✅ **PBDIGIT-241** (F-V6 / F-V7, constitutional anonymity) | RED `19f0d3356` → GREEN `826a8f70d`: receipt secret and user-id + ballot-id pairs removed from four `VoteController` log contexts; Phase 1 K8 secret assertion inverted. **A8 (audit receipt hash) attached decision OPEN.** Still open: A1, vote id + `voter_slug_id` entry, A6. Guide `final_cast/06` |
| 🧭 **Agreed order** | ADR revision 3 signature → VE-01 GREEN → final-cast exit story (membership redirect reachable, IP-validation exit latent) → completion matrix (parallel) → PBDIGIT-240 → Q3 / 2B → F-V4 → R3 · A8 decision |
| 🔒 **Decisions in force** | demo on real code routes → 403 · E2 verdict only from the port · tenant decision (a) transitional, `store()` binds its own tenant · `verifyCode()` IP count stays until **2B (after Q3)** · no `PreVotingGate` |
| 🟡 **Open / uncommitted** | ADR revision 3 draft rev 2 (S2 = real only) — signature + decision record · review `2026-10-05-real-election-code-and-vote-controller-review.md` (F-C*, F-V*) uncommitted · backlog candidates to confirm: **F-V6 / F-V7 (user id + receipt in one log line — anonymity)**, whitelist defects (cast / `json_decode`, hashed vs raw), DashboardResolver demo routing + reverse type check, F-C2, remaining sensitive logging |
| ❓ **Next** | PO: ADR revision 3 signature → VE-01 GREEN authorization · D6 (PBDIGIT-236) · D4.1 environment · Q3 (→ 2B) · confirm backlog candidates. *Supersedes the VE-01 block's "Track B not authorised" — Track B is done as PBDIGIT-238* |

---

## 📍 UPDATE (2026-10-05 late, **VE-01 ballot integrity — `PBDIGIT-237` · RED written · GREEN NOT authorised**)

| | |
|---|---|
| 🎯 **Active story** | **`PBDIGIT-237`** — the final cast commits the session ballot without checking it against the voter's ballot (VE-01, critical, proven T1). **`PBDIGIT-236`** = D6 regional ballot authority — separate, open |
| 🚦 **Current gate** | **D4.1 authorization** — D4.0 schema verification + query set **approved**; SQL validated on the empty test DB (13/13 EXPLAIN, read-only proven). Execution against election data **not authorised** (needs environment: staging if representative, else production read-only role; via `psql`) |
| 🔒 **Frozen** | D1–D3, D5 (approved candidacies only), N1–N5 |
| 🟡 **Open** | D6 (`PBDIGIT-236`) · ADR revision act (amended I1, I11–I13 approved in principle) |
| ⛔ **Not authorised** | VE-01 GREEN · T2–T9 · historical data repair · Track B (CodeController real/demo) edits |
| 📄 **Artifacts (committed, VE-01 RED + docs)** | `tests/Feature/Voting/{BallotIntegrityCharacterizationTest, FinalCastBallotInvariantTest}.php` · `docs/publicdigit/reviews/2026-10-05-{voting-engine-verification-gate-report, ve01-ballot-integrity-design-and-adr-amendment-proposal, d4-forensic-schema-verification-and-query-set, complete-voting-engine-business-audit}.md` · PBDIGIT-236/237 + README rows · guide `developer_guide/election/final_cast/05_…` |
| ❓ **Next** | PO: D4.1 environment + authorization → D6 decision → ADR revision act → GREEN authorization (engineering recommends D4/D6 not block GREEN — PO to decide) |

---

## 📍 UPDATE (2026-10-05, **`PBDIGIT-213` C0–C4 committed and accepted · Phase 1 closed · Phase 3 ADR approved · Phase 4 COMPLETE (E1–E4)**)

| | |
|---|---|
| 🎯 **Story** | `docs/publicdigit/backlog/PBDIGIT-213-election-only-voter-admission-v1.md`. ADR `docs/publicdigit/adr/ADR_20261004_1549_Voter_Admission_Policy_And_Voting_Entitlement.md`. Plan `docs/plans/20261004-1549-election-only-voter-admission-v1-plan.md` (rev 3, PO-approved) |
| ✅ **C1** | One authoritative `VotingEntitlementQuery` (`app/Contexts/Elections`), with scope derived from the election; it replaces 5 diverging entitlement copies. TDD: RED 17 → GREEN 33/33. Regression: 45 suites, pre-C1 worktree vs C1, **0 delta** (166 pre-existing failures, same causes) |
| ⚠️ **Overlap** | C1 resolves the defect of **`PBDIGIT-201`** (`start()` + ambient tenant). Recorded for PO acceptance; status not changed by engineering |
| 🔐 **Observation** | `.env.back_20260419_0138` and `.env.backup-laravel12` are tracked in git (may hold credentials; not opened). PO/ops decision |
| ✅ **C2** | Voter Admission Policy: "Identity verification required" ON/OFF; default OFF everywhere; Election-Only only; locked from ReadyForVoting (handler + model guard); `PATCH /elections/{slug}/admission-policy`; audited; affected-voter count; evidence columns `verifier_role`/`method`/`revocation_reason`. **Not enforced until C3.** RED 48 → GREEN 49/49. Regression: 54 suites, 0 delta. Two additive migrations; the dev DB is **not** migrated yet (needs confirmation) |
| ✅ **C3** | Identity admission **enforced**: policy ON + unverified ⇒ `NotAdmitted` at every authoritative real-election voting decision. Chief/Deputy-of-the-election authority; window SetupAdministration→VotingActive; a confirmed suspension revokes the current evidence effect (reinstatement **and** re-verification both needed); cache invalidated both ways. `Code.can_vote_now` untouched; `users.can_vote`/`is_voter` are dropped legacy columns (classified A–G, no bypass). C3 82/82, C1+C2+C3 167/167; 77-suite regression clean after a PO-approved fixture-only adaptation of `SimpleStoreTest`. Findings → **PBDIGIT-214…219** |
| ✅ **C4** | UI: Voter Admission card; Identity Verification column (policy ON only); Verify Identity (`IdentityAttestationDialog`, server-side `attested`); Verify All (C4-D1…D4); "Suspend Identity"; voter notice. **Correction:** identity only on the page; the legacy "Verify IP Address" UI entry point removed (IP verification = untouched legacy → `PBDIGIT-222`). Voting-process boundary pinned (`VotingProcessEntitlementBoundaryTest` 41/41, no CodeController change; `can_vote_now` = code step completed). 89-suite regression 0 delta; Vitest same 8 pre-existing failures. Dev DB migrated for C2 (2026-10-04, additive only) |
| 🆕 **Follow-ups** | `PBDIGIT-220` left column removed (implemented, separate commit) · `PBDIGIT-221` assign members as voters (open) · `PBDIGIT-222` IP verification as its own legacy record (open; legacy behaviour + PO decisions recorded) |
| 🔁 **C4 correction (2026-10-05)** | Identity-verification **evidence** is independent of the admission policy: Verify Identity / Re-verify Identity and Verify All available with the policy OFF; only the status column is policy-conditional; badge "Identity verified" (evidence, not final admission). Guide `04_c4_…` and `developer_guide/http/` updated (Phase 0) |
| 🔎 **Situation report** | `docs/publicdigit/reviews/2026-10-05-voting-authorization-and-security-situation.md` (rev 6): final-vote defects D1–D9; **anonymity A1–A5 — A5 critical: `vote_hash` recomputable from voter-side data + config (computable voter → ballot link)**; target `forEntry()` / `forCast()`; compare-and-set on `codes.has_voted`; Phase 0–7 plan; Phase 1 scope A–K |
| ✅ **Committed (2026-10-05)** | C4 `9c482db85` (PBDIGIT-213) · `7ea1dc06f` (PBDIGIT-220) · `ef2af5c3b` (PBDIGIT-221/222 backlog) · `c1a132065` (situation report + roadmap `docs/plans/20261005-0647-…-roadmap-plan.md`, PO-approved; only Phase 0 authorised) |
| 🧪 **Phase 1 (2026-10-05)** | Gate 0 accepted (C4 accepted). Characterization complete: 28 tests `tests/Feature/Characterization/Phase1/` (synthetic data), evidence `docs/publicdigit/reviews/2026-10-05-phase1-characterization-evidence-report.md`, defects **PBDIGIT-223 … 233** — **A5 confirmed; A6 (stored voter → ballot link in step 5) and D10 (unset `MAX_USE_IP_ADDRESS` blocks every vote) new**. No production change |
| 🧭 **Governance state** | Phase 1 CLOSED · **Gate 1 ACCEPTED** · anonymity model OPEN/DEFERRED (Phase 2.0) · A5/A6 unchanged = accepted interim risk · **interim anonymity rule ACTIVE** (7-point checklist, roadmap §2a) · **Phase 3 ADR AUTHORISED — design only** · Phase 7 IP binding BLOCKED (PBDIGIT-225 prerequisite) · production implementation NOT authorised |
| 📐 **Phase 3 ADR** | `docs/publicdigit/adr/ADR_20261005_0950_Voting_Authorization_Boundary.md` — **✅ APPROVED by PO / ARB (2026-10-05), architectural baseline, frozen**; decision record `docs/publicdigit/reviews/2026-10-05-phase3-authorization-boundary-po-arb-decision-record.md`; implementation NOT authorised |
| 🛠️ **Phase 4 (2026-10-05)** | Final-cast hardening authorised per edit group. Plan `docs/plans/20261005-1105-phase4-final-cast-hardening-plan.md` (rev 3), decision record `docs/publicdigit/reviews/2026-10-05-phase4-final-cast-hardening-po-decision-record.md` (Q2 Deny, Q4 demo excluded, Q5 A, P4-D1 B, D2 A, D3 A, **D4 retired** → PBDIGIT-234). **✅ COMPLETE** — E1 `7aa33df68` (PBDIGIT-232), E2 `aa07a9160` (`forCast()` → `CastDecision`), E3 `8cea53c73` (PBDIGIT-233 for the final cast, 219), E4 `b1daf26a2` (PBDIGIT-230, compare-and-set before the vote insert). Found: PBDIGIT-234 (IP binding unreachable), PBDIGIT-235 (soft-deleted code usable). Guide `developer_guide/election/final_cast/` |
| 🔎 **Phase 4 audit** | `docs/publicdigit/reviews/2026-10-05-phase4-e1-e4-architecture-audit.md` — single-authority model confirmed, 0 blocking findings; **PO: Phase 4 architectural status ACCEPTED, frozen**. C1 (step-4 `verify()` still runs `vote_post_check()`; D10 blocks real voting there when `MAX_USE_IP_ADDRESS` is unset) elevated |
| ❓ **Next** | **Phase 5 — Voting Entry & Pre-Cast Authorization Discovery**, charter `docs/plans/20261005-1442-phase5-discovery-charter-plan.md` **APPROVED** → **Round 1 = C1 step-4 gate, `VoteController::verify()` only** (read-only + characterization, no RED/GREEN) → decision (KEEP / DELEGATE / REMOVE / RESTRUCTURE) → PO/ARB → only then implementation. `forEntry()` = Round 2 candidate (Q6, Q7; Q4 for demo). Ops: verify (not change) `MAX_USE_IP_ADDRESS` in every live-capable environment · ops: `MAX_USE_IP_ADDRESS` everywhere (code entry still reads it), inform the production owner about A5/A6 · decisions pending on PBDIGIT-234, 235 · R2a architecture test (deferred) · remove worktree `scratchpad/wt-before` |

---

## 📍 UPDATE (2026-10-01, **PBDIGIT delivery inventory baseline: CLOSED WITH KNOWN GOVERNANCE ITEMS** — `PBDIGIT-00`…`208`; ⛔ nothing implemented, nothing authorised, nothing committed)

| | |
|---|---|
| 📄 **Records** | completeness audit `docs/publicdigit/reviews/2026-10-01-pbdigit-completeness-audit.md` (specs `159`…`208`) · integrity review `…-pbdigit-story-integrity-review.md` · **final closure audit `…-pbdigit-story-integrity-final.md`** |
| 🧮 **Inventory** | 203 IDs (highest `PBDIGIT-208`); 1,040 source items classified across 7 source classes; 0 unclassified; 0 duplicates; 0 unowned obligations inside the boundary |
| 🔴 **Live defects (runtime-confirmed)** | `201` (`start()` refuses a valid voter: ambient tenant scope) · `202` (Full Membership import → `BadMethodCallException`) · `195` (canonical committee endpoint: 201, nothing persisted) · `203` (import reports success, 0 memberships, errors swallowed) |
| 🧪 **Test estate** | full `Unit` + `Feature` run: 6,762 tests · **1,965 failing in 335 files**; every file mapped to one owner (76–78 · 139 · 157 · 158 · RED · 165 · 167 · **208**) · 99 status-only write tests → `207` |
| 🧊 **Frozen (PO, 2026-10-01)** | *Delivery baseline frozen at PBDIGIT-208. New IDs only for a delivery obligation shown not to be covered by PBDIGIT-00…208.* |
| ✅ **Track 2 executed** | `docs/publicdigit/reviews/2026-10-01-strategic-knowledge-traceability-audit.md`: 215 strategic outcomes dispositioned (A 43 · B 35 · C 59 · D 19 · E 14 · F 9 · G 14 · H 22); **2 candidates** (Evidence-side bounded contexts unbuilt; Q-2 EPW anchor interim); two ratified BC sets unreconciled (H, ARB); **no PBDIGIT-209+**; K1–K10 PASS |
| 🆕 **Next-phase review** | `docs/publicdigit/reviews/2026-10-01-next-phase-status-and-todo.md`. The narrative's direction holds, but WP-4C-1 acceptance (R-93) and PB-006 (R-94) are already done, and the "production path verified end to end" claim is overstated. Runtime audit exists in 4 stores, with no unified review and no integrity protection (`election_audit_logs` is write-only); its purpose is a PO decision. ~~New `PBDIGIT-209`: release to `main`~~ **withdrawn before any commit** (PO: merge/release is class E, a later concern). `PBDIGIT-209` now denotes *"a membership fee payment cannot be recorded"*. The merge facts are kept in the review §5. |
| 🧭 **Backlog Completion Mode (PO)** | `docs/publicdigit/reviews/2026-10-01-backlog-completion-review.md`. **The merge story draft was withdrawn** (merge/release is class E). All 46 `app/` throw sites of the full run were classified. **New `PBDIGIT-209`: a fee payment cannot be recorded** (`membership_payments` lacks `currency`/`payment_reference`; 14/14 tests). Proposed corrections (not applied): 41 (third demo path broken: non-UUID `user_id`), 177 (R-73 done), 134 (commit hash), 167→120 re-link, 188→186 merge. ~~167/208 still own the classification of 1,636 remaining test failures~~ → classified in the following passes (see the rows below). |
| 🧪 **Test-estate classification (ARB: continue)** | All 1,636 remaining failures were classified (§8 of the completion review). **New `PBDIGIT-210`** (participant import roles vs the DB CHECK constraint) and **`PBDIGIT-211`** (scheduled jobs see no tenant data: the `BelongsToTenant` fallback looks for slug `platform`, which doesn't exist, so the filter is `organisation_id IS NULL`; fees, overdue, reminders and the cache flush do nothing). 209 updated (`income_id`). B: 158 root cause, 63, 195, 96, 29, 37, 74. Test isolation on PostgreSQL is absent or inconsistent per class (verified). One UNDETERMINED item (grace-period 403) remained at that point → **resolved as `PBDIGIT-212`** (next row). |
| 🛑 **Controlled closure pass: DISCOVERY CLOSED** | The last UNDETERMINED item was resolved as **`PBDIGIT-212`**: the timeline pages return 403 to every user (`string\|Election` + `can:`; on main since April/May). All 1,965 failures reconciled: **classified 1,965 · explained-verified 381 · explained by signature 1,265 · explained by agents 319 · resolved 0**. 211 now gated on an ARB decision (tenant-context model). **Ready for PO authorisation:** 212, 201, 202, 158; the fixture-only test stories 165, 166, 76/77/78, 139A, 157. Decisions: D-1, 209 schema, 210 vocabulary, the 211 architecture, member-import columns, H-7. |
| ❓ **Next (human)** | **D-1** (do engineering/doc items get PBDIGIT stories?) · ~~whether to commission the traceability audit~~ (commissioned) (the delivery inventory is closed; the knowledge-to-delivery chain is not yet shown closed) · then authorise a first story (candidates: `201`, `202`) |

---

## 📍 UPDATE (2026-09-30, **UC-4 / `GREEN-5` PO/ARB SCOPING DECISION BRIEF PREPARED — decision PENDING; `PBDIGIT-73` corrected additively (4 wrong claims, central finding survives); ⛔ nothing implemented, no option chosen** — newest block)

| | |
|---|---|
| 📄 **Brief** | `docs/publicdigit/reviews/2026-09-30-UC-4-GREEN-5-scoping-decision-brief.md` (placement derived, exit 0) — 12 sections; **no option selected** (`R-34`). |
| ❓ **The one decision** | **May UC-4 assume that an established `AcceptanceGateDecision` exists?** Governance/scoping only — not implementation, not `BND-1`, not aggregate ownership, not persistence. |
| 🔴 **What re-verification changed** | **`ADR-1` is ✅ DECIDED** (2026-08-18, governed composite absence semantics) and **its Rule-8 gate is ⛔ BLOCKED** — *"a separate DOMAIN slice is required first"*, because the contract §6(b) requires **does not exist**. `PBDIGIT-73` had cited neither. Gate **Q2** (no contract discriminating *required-but-absent* from *not-yet-reached-phase*) **is `BND-1`**. |
| ⚠️ **The sequence this decision would amend** | The gate's §5 records: `ADR-1 signed → Rule-8 gate → PO/ARB authorizes a DOMAIN slice → domain RED/impl/verify → normalization slice (UC-1/2/3) → pin GREEN → **GREEN-5**`. **`GREEN-5` is the LAST of four steps.** So the question is **not free-standing** — "yes" amends a recorded governance sequence. That is stated for the PO, not argued. |
| ✅ **Central finding CONFIRMED independently** | `ADR-1` **§6(c) authorizes the normalization slice for UC-1/UC-2/UC-3 only** ⇒ UC-4 is outside it ⇒ the two things called `GREEN-5` genuinely are different slices. The ADR corroborates `PBDIGIT-73` on its own terms. |
| ✅ **Also re-verified** | all four UC-4 REDs seed a **present** gate via `seedGate()`; **none** exercises `find()` → `null` · code's arc `GREEN-5`=UC-4 · `GREEN-6`=UC-5 · `GREEN-7`=UQ-1…4 · `H-2` **COMPLETE** (re-run: OK, 3/21) · pin still **RED** (1 test, 1 failure, both sites `FillCommitteeSeatHandler`) · `BND-1` **DEFERRED** (`D3`) · `BND-3` **DEFERRED** (`D4`) · `GREEN-5` **unauthorized** (no record names it) · `ADR-2` DECIDED, its Rule-8 gate also 🔴 BLOCKED (*"six B-class dependencies"*). |
| ⚠️ **`PBDIGIT-73` corrected (§9, `ES-004.3`)** | **C-1** `AcceptanceGateDecision` is in **six** application files, not one (the earlier grep searched the bare string `AcceptanceDecision`) · **C-2** `FillCommitteeSeatHandler` is **UC-3/GREEN-4**, not UC-1/GREEN-2 · **C-3** the pin **cannot flag an unimplemented body**, so its silence about UC-4 proves UC-4 is unwritten, not absence-safe · **C-4** *"far cheaper"* framing **withdrawn** — cost is not a recommendation engineering may make. Central finding, the `H-2` correction and the 16-RED mapping all **stand**. |
| ⚠️ **Repository contradiction found, NOT repaired** | `AbsentAggregateReferenceRedTest`'s docblock still says the absence ADR's *"decision block is blank"* — **stale since 2026-08-18**. Recommended as a separate one-line doc fix; the pin is binding and out of scope here. |
| 🧷 **Independence caveat disclosed** | The brief was prepared by the **same process** that wrote `PBDIGIT-73`. It re-derived from the repository and found four of its own errors (§2.6) — offered as the test of whether the re-check was genuine. A fresh process would be stronger evidence. |
| ▶️ **Next (human PO/ARB)** | Choose Option A (*may assume present*) or Option B (*absence must be defined first*). §11 carries proposed decision-record wording for each, to accept, amend or reject. If **A**: UC-4 needs its own authorization, then existing REDs → GREEN → independent verification → STOP. If **B**: the next act is PO/ARB authorization of a **domain slice** for the missing contract, which runs into `BND-1`. |
| 🚫 **Non-actions** | no option selected · no implementation · no RED added/changed/removed · **`app/` and `tests/` byte-untouched** · `BND-1`/`BND-3` untouched · `ADR-1`/`ADR-2` unamended · Act B not reopened · `GREEN-*` not renumbered · no domain contract designed/named/placed · stale pin docblock not repaired · `PBDIGIT-72` not extended (its `HaltedAtGate`-producer cause is **independent** and unaffected). |

---

## 📍 UPDATE (2026-09-30, **`PBDIGIT-73` RAISED — `GREEN-5` labels two different slices; `H-2` found already COMPLETE; the real gate on `GREEN-5` narrowed from `BND-1` to a one-line scoping question** — evidence recorded, ⛔ nothing implemented, no ruling made)

| | |
|---|---|
| 🎫 **Ticket** | `docs/publicdigit/backlog/PBDIGIT-73-green-5-labels-two-different-slices.md` (placement derived, exit 0) |
| 🔀 **The label collision** | **the code** says `GREEN-5` = **UC-4 `ReportPeriodExpiry` behaviour** (`ReportPeriodExpiryHandler.php:33`); **the Act-B design map** says `GREEN-5` = the **`ADR-1` §6(c) normalization slice**, blocked by `BND-1`/gate `G-6` (`…act-b-domain-design-map.md:276`). Two different slices, two different blockers, one label. The circulating roadmap carries the design map's reading. |
| 📐 **Code's real arc** | `GREEN-5` = UC-4 · `GREEN-6` = UC-5 · `GREEN-7` = UQ-1…UQ-4 — read from the six `BadMethodCallException` pending-guards, corroborated by guide 02's `Q-UC5` STOP "at GREEN-6". |
| 🎯 **Where the normalization concern actually lives** | `AcceptanceDecision` appears in **exactly one** application file — `FillCommitteeSeatHandler` (**UC-1**, already GREEN-2, `8ea13835a`). The failing pin names its two dereference sites, **both in that file** (`:105`, `:106`, helper `:206`). Not UC-4. |
| ✅ **§5.3 ANSWERED from evidence** | **All four UC-4 REDs seed a *present* gate** (`seedGate()` → `gates->seed()`, `OperatingCoreApplicationTestCase.php:128-138`); **none** exercises `find()` returning `null`. ⇒ **UC-4's pinned behaviour does not require `BND-1`.** The absence path is **unpinned**, so the real gate is the narrow question: **may UC-4 assume an established `AcceptanceGateDecision` exists, or must the slice pin absence first?** Far cheaper than `BND-1`. |
| ⚠️ **`H-2` is COMPLETE, not open** | The roadmap lists it 🟡 Open **twice** and calls it *"the immediate small step"*. Delivered 2026-08-19: RED `4da898886` → GREEN `3da3053d4` → **independently VERIFIED** `33f7316e7` → complete `29b8051b6`, with authorization + verification docs + guide 05. **Re-run today: OK, 3 tests / 21 assertions.** Commissioning a fresh `H-2` lane would redo verified work. |
| 🧪 **The suite is not broken** | `tests/Unit/Contexts/Election/` → **136 tests · 3,884 assertions · 15 errors · 1 failure**, and **all 16 map to planned slices**: UC-4 ×4 (`GREEN-5`) · UC-5 ×3 (`GREEN-6`) · queries ×5 (`GREEN-7`) · cross-cutting ×3 · **1 failure = the `ADR-1` §6(c) normalization pin** (`BND-1`-blocked; its own message forbids improvising the outcome). **"Existing unrelated failures" is wrong** — and invites someone to "fix" deliberate pins. |
| 🧭 **Roadmap steer accepted** | Do **not** reopen `BND-1` merely because Act B is complete; keep operational-status (B→C→D), normalization (`BND-1`→normalization slice) and `EM-GOV-063` reachability as separate tracks. That judgement is sound and unaffected by this finding. |
| ▶️ **Next (PO/ARB)** | Rule the scoping question. If *"may assume present"* → authorize the `GREEN-5` slice (four existing REDs → GREEN → independent verification → STOP), the pattern `EM-IMPL-002` already ran for GREEN-1…4. `PBDIGIT-72`'s UC-4 cause may then be clearable by an ordinary slice; its other cause (no authorized `HaltedAtGate` producer) is untouched. |
| 🚫 **Non-actions** | no UC-4/UC-5/query implementation · no scoping ruling (evidence only, `R-34`) · `BND-1`/`BND-3` untouched · no RED added or changed · **`app/` and `tests/` byte-untouched** · Act B not reopened · `ADR-1`/`ADR-2` not touched · `GREEN-*` guards not renumbered · `PBDIGIT-72` not extended · deliberate pins not "repaired". |
| 🗒️ **Housekeeping observed, not fixed** | the backlog holds **two `PBDIGIT-69` files** (`-operating-core-post-verification-items`, `-voter-eligibility-cache-is-tenant-unaware`). Duplicate id breaks traceability; recorded, **not renamed**. |

---
