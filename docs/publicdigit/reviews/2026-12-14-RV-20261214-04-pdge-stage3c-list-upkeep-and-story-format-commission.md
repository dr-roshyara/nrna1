# Review commission RV-20261214-04: the PDGE Stage 3c act (DRAFT): list upkeep, the ordered path, and the standard story format

**Status: APPROVED by the Principal, 2026-12-14.** Verbatim: *"if we need to review send it to reviewer"*, given in answer to PDGE's proposal to draft the act and the story format for approval. Drafted and filed by PDGE on that instruction.
**Conflict, stated:** PDGE is the **author** of the act, which extends PDGE's own authority, and of the ordered-path table. PDGE also drafted this commission. The reviewer treats PDGE's framing as non-independent and may add questions of its own.

## 1 · Reviewer and reporting
- **PD-Reviewer**, read-only. It reports **directly to the Principal**, unchanged.
- **Risk tier:** a role and authority change. A full review, whatever the classifier says (`docs/publicdigit/roles/pdge.md` §4, depth for governance work; RV-20261214-02 P-3 is still open).
- **Pending P-1 of RV-20261214-02:** the reviewer declares how it runs (fresh session, or subagent of its skill session).

## 2 · Artefacts (SHA-256 of the file at HEAD `78bd054a5`)
| Path | SHA-256 | Role |
|---|---|---|
| `docs/publicdigit/governance/2026-12-14-role-activation-act-PDGE-stage3c-DRAFT.md` | `fecda16039b29b6a0dc8649328cb32215cc710f255d01b1d57a2fe85cd15fc0e` | **subject** |
| `docs/publicdigit/DEVELOPMENT-STATUS.md` (section "Minimum capability: the ordered path to the goal") | `724c8cdc584c528aa2592877c3f12b9ed1e6438ae96ababb01e87bf74732e2be` | **subject** (that section only) |
| `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE-stage3b.md` | `e35a7590dce5586b6e84875988be4fc5f5582a5bb9b399f56b6e9835f54c70d2` | the act being amended |
| `docs/publicdigit/roles/pdge.md` | `742467a37d53f2ff593939d8fb556bc4f1a8fca44f8597aa1b26a92cf9c199d2` | the role document |
| `docs/publicdigit/implementation-roadmap.md` | `77dfa08d542d501a1fcc23236d5ef23fd4aa47d5111358a3f56ca8e054b8e82d` | §4 maintenance rule; rows cited |
| `.claude/scripts/lib/publicdigit-backlog.php` | `6258016726a9033806c2b8cf8b3ab71ae1dce679ca90196e3dcf9498ffd547fd` | the classifier the format must satisfy |
| `docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md` | `8ec54d53c2a541cf644392a3369edb40479951be540da45323efcdc13573df92` | the tooling item kept out of scope |
| the decision register | at HEAD | D-423, D-577, D-578, D-579, D-585, D-588, D-589 … D-593 (operative text) |

## 3 · Exclusions
The role-correction plan and RV-20261214-02 (except P-1 and P-3, as noted); MEM-07 and C-1b content; code; the tooling fix (PBDIGIT-455).

## 4 · Questions
1. **Grant:** does the act grant only what its evidence supports? Can any operation it permits be used to create a decision, change scope, or approve or authorise anything (Stage 3b §3)?
2. **Existing stories:** is the "status line only" permission for existing stories narrow and safe? Could it be used to change a story's meaning or ownership?
3. **The roadmap:** is "no row removed, no scope changed; owner and dependencies only by recorded decision" sufficient? Is the §4 change of maintainer within the Principal's instruction?
4. **The story format:** does it encode D-593's four questions faithfully? Does its status line satisfy the classifier (`publicdigit-backlog.php:30, :45`) as written, without relying on PBDIGIT-455?
5. **The ordered path:** does each row trace correctly to its decision and dependency? Are the blockers (⛔) right? Is any row missing, or claimed beyond its evidence? In particular: S3-1e (GOV-05) and PL-13 as prerequisites of approving applications (D-355, D-356, D-568); PBDIGIT-454; the Forum row (D-423).
6. **Self-interest:** where does the draft favour its author, and what would close that?
7. **Over-claims** and anything the reviewer adds.

## 5 · Required output
Activation check · commission check · source register with fingerprints (computed, or "source-declared") · findings by severity with evidence · referrals to the Principal · a verdict from ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT · completion declaration.

---

## Amendment 1 (2026-12-14): re-pointed to Revision 2, on the Principal's instruction
**The Principal's words:** *"yes, send the jobs and switch the review to the fuller version"*.
- **The subject is now** `docs/publicdigit/governance/2026-12-14-role-activation-act-PDGE-stage3c-DRAFT-rev2.md`, SHA-256 `bb9ead9db7b90e49e78a2abefb96196d78ac29b26fb3c32b4d6d48034043c13e` (committed `a327c3092`). It contains all of Revision 1 and adds: the disagreements D1–D7 with the Principal's reviewer's text; sources of truth and precedence; the responsibility matrix; the full story template with the test-first evidence E-1; the revised PBDIGIT-455 criteria; the migration plan; Q-G1 … Q-G7.
- **Revision 1 stays in the record** as superseded. Findings already made on it are carried to Revision 2 where they still apply.
- **Updated fingerprints at HEAD `541245c6a`:** DEVELOPMENT-STATUS `1c6cd00200d31fbd5cf5c4c5697a8afa5d5851ad34649c8902ef7f0f349e6f2a`; the roadmap `78309a22c84396ba1d213accf9547128217920cf0b93eee3c65f53a4a31bd0cb`. Both changed after D-594 … D-597; the ordered-path section remains a subject.
- **Added questions:** (8) Are the disagreements D1–D7 sound against the record? (9) Is evidence E-1 adequate, and does §7 duplicate or contradict the existing tooling tests? (10) Are Q-G1 … Q-G7 complete and neutrally framed?
