# Correction report: PublicDigit Principal DDD Architecture, Revision 1.2.1 (2026-11-17)

**Status:** narrow precision corrections by the author (Session B, Claude) after GPT-6's third review. **Not independent; not ratification.**

**Revision 1.2.1:** `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.2.1.md`. It was derived from Revision 1.2 by targeted edits only; **DRAFT — NOT RATIFIED.**

**Preserved unchanged** (SHA-256, checked after the edits):

| Document | SHA-256 (first 12) |
|---|---|
| Revision 1 | `f22b7f168c6b` |
| Revision 1.1 | `26d0d4ab0d29` |
| Revision 1.2 | `595481c0208e` |
| Revision 1.2 verification report | `28b845e52dbe` |

Earlier reports were untouched.

**Code state:** `election-flow-updated` @ `17d788796`. No code, test, route, schema, migration, screen, backlog item or developer guide changed. Nothing was staged, committed or pushed.

## 1. Corrections

| Finding | Revision 1.2 wording / problem | Correction | Evidence | Result |
|---|---|---|---|---|
| **1 Identifier collision** | §0.1 used `P-1 … P-11` for local proposals; D-267 uses `P-1 … P-5` for Geography prerequisites; the Principal decision "P-14" uses the same prefix | Register renamed **`AP-01 … AP-11`**. Every D-267 reference written **"D-267 P-n"**, identifiers kept exactly. "P-14" written **"Principal decision P-14"**. An identifier-families note was added under §0.1. Proposal content and status unchanged | D-267 row; `reviews/2026-11-16-reference-geography-production-readiness.md` (P-1 … P-5 as defined there) | **resolved** |
| **2 Logical request vs invocation** | §20.0.1: "one AuthorityCheck call carrying two act kinds, returning two outcomes" | Replaced with the prescribed text: "One logical authority request carries two act kinds, `admit` and `place-member(unit)`, and returns a separate outcome for each act. This is not one indivisible decision. The exact technical invocation and transport representation remain subject to the accepted tactical contract." Also corrected: diagram 4 label ("one logical authority request") and the §28 checklist line | Re-read: **D-172** ("returns an outcome per act"); **thin slice Correction note 3** ("one request with two act kinds … and an outcome for each"); **Correction note 4** (`requestRef`, answer accepted only for that request); **M-TDD-01 rev 4 §4** ("in one request (note 3)"), **§5.1** ("one request"), **§6** ("in one request"). A search of these texts and of the Governance completion design for "single call / invocation / batch / one call" found **no text fixing the invocation count**. **[EXISTS] presence:** `Ports/AuthorityRequest.php` carries one `act` per request object, so the technical shape is open in code too | **resolved**; business semantics preserved; no API, command, event, port or process manager introduced |
| **3 Terminology** | "top unit" (source wording) and "root unit" (D-114) both appeared | Quotations kept exact; an explanatory note in §20.0 says explanatory text uses D-114's **root unit**, which D-114 itself defines as "the top unit". All "top unit" occurrences outside the change log are inside quotations (§10.4 D-172 quote; §20.0 D-172 row and thin-slice row) | D-114 row (exact text) | **resolved** |
| **Status (assignment §6)** | not recorded as a status section | **§27.4** added: Geography reported built; **D-267 prerequisite table, none complete**; Membership, Governance/Organisation, Forum, Newsletter status as instructed; D-266/D-269 unchanged | PBDIGIT-359, PBDIGIT-360; readiness assessment 2026-11-16 §3; D-251 … D-256; commits `1457bbaf3`, `02ad06219` | **recorded**; P-2 "partly implemented, not accepted" is from commit subjects and the backlog status line (**tests not run**) |

## 2. Files inspected
- `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`: D-114, D-172, D-251 … D-256, D-267;
- `docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md` :222-238;
- `docs/publicdigit/architecture/reviews/2026-11-12-governance-completion-tactical-design.md` (search);
- `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` §4, §5.1, §6;
- `app/Contexts/Membership/Application/Organisational/Ports/AuthorityRequest.php`;
- `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-production-readiness.md`;
- `docs/publicdigit/backlog/PBDIGIT-359-…`, `PBDIGIT-360-…`;
- `git log` for PBDIGIT-359 paths.

## 3. Exact sections changed in Revision 1.2.1
- **Header:** title, status, supersedes, 1.2.1 changes.
- **§0.1:** register ids, AP-09 note, identifier-families note.
- **§0.2a:** new; CH-22 … CH-25.
- **§2** objective 4.
- **§4.2:** Reference Geography row, Frontend row.
- **§13.4.**
- **§16:** "Contract status".
- **§20.0:** terminology note.
- **§20.0.1:** row "separate outcomes".
- **§20.2:** diagram 4 label.
- **§23:** frontend line.
- **§27.1:** diagram 11 label.
- **§27.2:** production-readiness row.
- **§27.3:** geographic-context row.
- **§27.4:** new.
- **§28:** checklist line.

**No other section was edited.** CH-14 is kept as history and marked superseded by CH-23.

## 4. Internal-reference search results
- **Bare `P-n` occurrences not prefixed** by "D-267", "AP-" or "Principal decision": all remaining hits are (a) the identifier-families note and the CH-22 change-log entry, or (b) inside the D-267 context: §4.2 and §27.2/§27.3 written "D-267 P-1 … P-5", the D-267 table in §27.4, and its quoted phrase "C3 cannot be closed before P-5". **None is ambiguous.**
- **"AuthorityCheck call":** only in CH-23 (the change log) and in the withdrawal note in §20.0.1.
- **"top unit":** only in the change log, the terminology note and quotations.

## 5. Diagram validation
- **Mermaid 11.4.1 parse: 11 diagrams, 0 failed.** Diagrams 4 and 11 were relabelled.
- **Visual rendering not performed.** Agreement with the text was checked by reading.

## 6. Unresolved questions (unchanged; none decided here)
- **Applications and placement:** A-1, A-2, A-2b, C-2, B-1, B-2, A-4, A-8.
- **Notifications:** N-1, N-2, A-5 (narrowed).
- **Integration and records:** Q-BR5, Q-207, Q-158.
- **Finance:** A-7, A-9, the D-132 ARB act.
- **Legacy code:** X-8.
- **S4 design items:** G-1 … G-3.
- **Business questions:** B-3 … B-7, F-1, F-3 … F-8, X-3.
- **Geography:** D-267 P-1 (Principal decision), P-2 acceptance, P-3 source acceptance.

## 7. Execution guidelines and confirmations
- **Developer guide:** not required (documentation only).
- **Administrator instructions:** none.
- **Backlog:** no story changed or marked Done.
- **Git:** commands proposed in the handover, **NOT EXECUTED**.
- **No implementation** started in any context. No accepted contract, decision record or D-266/D-269 sequence changed. No Principal decision taken.
