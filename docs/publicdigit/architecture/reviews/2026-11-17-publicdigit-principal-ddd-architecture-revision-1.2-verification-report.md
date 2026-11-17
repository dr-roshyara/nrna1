# Verification report: PublicDigit Principal DDD Architecture, Revision 1.2 (2026-11-17)

**Status:** an evidence and consistency pass by the author (Session B, Claude) after GPT-6's second independent review. **Not independent; not ratification.**

**Outcome: Case A.** Substantive, evidence-supported corrections were needed, so Revision 1.2 was produced.

**Revision 1.2:** `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.2.md`. It was derived from Revision 1.1 by targeted edits; all other 1.1 content is preserved.

**Preserved unchanged** (SHA-256, checked before and after this pass):

| Document | SHA-256 |
|---|---|
| Revision 1 | `f22b7f168c6b9296cdba4701bd5266b1be74c7fe8d75cdca19b687c3f57c58d0` |
| Revision 1 self-review | `d5e93c5223df14c90fad32d9a47b9cfaaa1558934db0ccae1c81b8e42b351285` |
| Revision 1.1 | `26d0d4ab0d29124105df2c121f1c6bfda499d91f1c5c44420c1c96d80fdaa882` |
| Revision 1.1 correction report | `52678aebdd649ef9e45ecbc8ca07a6f80c54a4a239cc0ad3763663784cbbe5a9` |

**Code state:** `election-flow-updated` @ `17d788796`. No code, migration, test, route, schema, screen, backlog item or developer guide was changed. Nothing was staged, committed or pushed.

## 1. Files and decisions inspected

**Decision record rows** (read in full):
- D-79, D-114, D-154, D-158, D-167, D-172, D-207, D-210;
- earlier in the session: D-73, D-142, D-151, D-163, D-214 … D-245.

**Accepted designs and supporting texts:**

| Document | Sections inspected |
|---|---|
| Governance thin slice `docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md` | :194, :222-238 (Correction notes 3 and 4; Notes D-167, D-171, D-172) |
| M-TDD-01 rev 4 `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` | header (changes list), §4, §5.1, §6, §14 (MI-12), status notes |
| Author review `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-and-governance-rev3-author-review.md` | F-11, D-8 |
| D-158 design | §4 :135; amendment notes :170-192 |
| D-158 acceptance act `docs/publicdigit/reviews/2026-11-10-minimum-package-tactical-designs-acceptance-act.md` | :17; §4 "Note on fingerprints"; §5 |
| Deliberation brief `docs/publicdigit/architecture/reviews/2026-11-13-deliberation-discovery-brief.md` | :20, :42, :52, :87, :95-99, :104 |
| Backlog | PBDIGIT-340, PBDIGIT-347, PBDIGIT-357 |
| Git history | the four governing documents (`git log`, `git diff`); commit `955380667` (`git show --stat`) |

**Code (presence and wiring only):**
- `app/Contexts/Membership/Application/Organisational/Ports/MembershipAct.php`;
- `app/Http/Controllers/MemberController.php`, `app/Http/Controllers/Membership/MembershipApplicationController.php`;
- `app/Providers/EventServiceProvider.php`;
- `app/Models/{User,Member}.php`, `SessionMemberGeoPathProvider.php`;
- `routes/*`;
- content searches of `app/` and `tests/`;
- `git log -- app/Contexts/Governance`.

## 2. Findings by work package

| WP | Finding | Resolution in Rev 1.2 | Remaining |
|---|---|---|---|
| **WP-1** D-172 ↔ D-210 | The chain D-79 → D-154 (2) → **D-172** ("an outcome per act") → **thin slice Correction note 3** ("one request with two act kinds … and an outcome for each") → **M-TDD-01 §4** ("in one request (note 3)") → **§6** (outbox → inbox, idempotent on the admission fact id, root default until applied) is consistent. **"One request" means one AuthorityCheck call with two act kinds and two outcomes. It is not one indivisible decision.** Revision 1's process manager would duplicate §6 | §20.0 source chain, §20.0.1 mapping table; gaps **G-1** (no message schema/version), **G-2** (how the `place-member` answer is consumed), **G-3** (requested unit not retained when `Undetermined`), **G-4** (nothing implemented; MI-12 unexecuted) | G-1 … G-3 for the S4 design; one inference marked [AC] |
| **WP-1** D-207 | The full text was read. D-207's subject is applicants' forum reading. M-TDD-01 rev 4 lists "decisions D-206, D-207" among its changes and contains D-8 (§6). D-210 accepted that text and reopened nothing | §20.1: "established / not established"; **Q-207** raised. No general prohibition or permission is asserted | **Q-207** |
| **WP-2** fingerprints | **D-214 baseline:** append-only change-control notes (3 commits, 0 removals). **Principles:** changes exactly as D-220 (2)(3) order. **M-TDD-01:** append-only (+16/−0). **D-158 design:** accepted version not in Git; the first commit already contains status lines and amendment notes attributable to D-161, D-167, D-168 and D-171 | §26 R-9 rewritten with the classification; **Q-158** | **Q-158** (D-158 only) |
| **WP-3** notifications | **D-158 §4 already routes forum notifications Deliberation → Communication.** The 2026-11-13 Deliberation brief (:87) withdrew a contrary suggestion. **Revision 1.1 overstated A-5 as fully open** | §15.4 five-question table (read / post / eligibility / channels / ownership); A-5 narrowed to records and preferences; diagrams 2, 9, 10 relabelled; PBDIGIT-357 (needs its own Published-Language decision) and PBDIGIT-347 "following" added | **N-1, N-2, C-3, A-5 (narrowed), Q-BR5** |
| **WP-4** D-167 | Every mention of higher-committee responsibility is in a [CONFLICT] or [PRO] context. Diagram 6 has no hierarchy-only branch. The `ActingResponsibility` fields are complete: rule or designation, unit, acting body, act kinds, basis, period, evaluation at τ, `Undetermined` otherwise | **no change needed**; listed as P-3 in the proposal register | **A-2, A-2b** |
| **WP-5** repository | **Legacy code is wired, not dormant:** <br>- application use cases are imported by `MembershipApplicationController.php:21-26`; <br>- fee use cases `RecordFeePayment`/`WaiveFee` by `MemberController.php:13-23`; <br>- `EventServiceProvider` registers `FeePaid` → `MemberFeeStateListener`, `MembershipFeePaid` → `CreateIncomeForMembershipFee`, and `CreateIncomeFromFeePaidProjection`; <br>- the legacy newsletter routes are live (`organisations.php:165-178`); <br>- `residence_geo_unit_id` is read by models and `SessionMemberGeoPathProvider`. <br>**S3-1:** no Governance commits since 2026-11-12 and no new-model Governance symbols → **not located** (absence not proven). **Admission → placement:** no admission-act message, Organisation inbox or MI-12 test located. **Google:** `955380667` deletes three controllers and empties the Google routes file | §4.2 rebuilt with a verification-level column; §18.3 sharpened; R-7 raised | **X-8**; PBDIGIT-340 closure is that item's own work |
| **WP-6** consistency | Checked: D-114 vs act basis; D-79/D-147/D-154; D-167; D-172/D-210; membership vs dues standing (D-220, D-236); ended / lapsed / suspended; directory vs forum vs notification eligibility; D-220 fee rules; D-132; D-163; D-266/D-269; D-267; Audit as a capability; BR-5 scope and ID collision; D-257 contract-specific reliability; legacy vs target | **no further contradiction found** beyond WP-1 and WP-3. A scan for "automatic", "universal", "every cross-context", "external reference" finds them only in conflict, traceability or withdrawal statements | — |
| **WP-7** quality | Proposals were labelled but scattered | **"How to read" banner and proposal register §0.1 (P-1 … P-11), "NOT APPROVED, DO NOT IMPLEMENT"**; §0.2 change table (CH-14 … CH-21) | — |

## 3. Diagrams
- **Parsed with Mermaid 11.4.1** (Node, jsdom; scratch install outside the repository): **Revision 1.2: 11 diagrams, 0 failed.** For comparison, Revision 1.1 had 11 diagrams with 0 failed, and Revision 1 had 11 with 1 failed (diagram 3).
- **No duplicate or obsolete diagrams** after the relabelling. Diagrams 2, 9 and 10 now agree with §15.4; diagram 4 agrees with §20.0.1; diagram 11 shows only D-266/D-269 and the parallel D-267 work.
- **Visual rendering was NOT performed.** Parsing proves syntax, not correctness or layout. Agreement with the text was checked by reading.

## 4. Principal decisions still required (unchanged unless noted)
- **A-1** application procedure ownership;
- **A-2, A-2b** acting responsibility and the coverage template;
- **C-2** automatic placement within D-172;
- **B-1, B-2** completion and essential stages;
- **A-4, A-8** transfer request ownership and future-effective transfers;
- **N-1, N-2 / C-3** notification recipients and channel defaults;
- **A-5 (narrowed in 1.2)** record and preference shape inside Communication;
- **Q-BR5** BR-5 scope and explicit request ports;
- **A-7, A-9** Finance release position and recording of the scope;
- **the D-132 ARB act**;
- **X-8** legacy code disposition (**more urgent: the code is wired**);
- **new in 1.2:** **Q-207** (scope of D-207's last bullet), **Q-158** (confirm the D-158 text), **G-1 … G-3** (S4 design items; G-3 may need a decision);
- business questions B-3 … B-7, F-1, F-3 … F-8, X-3.

## 5. Execution guidelines (per the assignment)
- **Developer guide:** not required. No implementation was changed; none was created.
- **Administrator instructions:** none needed. There were no migrations, environment, SMTP or infrastructure changes.
- **Backlog:** no story was changed or marked Done; no acceptance criteria were met by documentation work.
- **Version control:** on hold. The proposed commands are in the handover, **not executed**.

## 6. Confirmations
- No implementation; no code, test, route, schema, screen, migration, backlog or guide change.
- No ratified record, accepted design or brainstorming source modified; no governing document restored or edited.
- Revision 1, its self-review, Revision 1.1 and its correction report are unchanged (hashes above).
- **Revision 1.2 is DRAFT — NOT RATIFIED.**
