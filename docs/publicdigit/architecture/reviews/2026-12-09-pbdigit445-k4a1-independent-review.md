# PBDIGIT-445 K-4a.1: independent review

- **Commissioned by:** Session A, 2026-12-09, after the K-4a.1 commit.
- **Reviewer:** an independent, read-only subagent that did not write the work. It ran the unit and architecture tests named below on the clean worktree at `aa07431e0` (`bootstrap/cache/services.php` unchanged); it ran no PostgreSQL.
- **Object:** commit `aa07431e0` on `organisation/pbdigit445-k4a1` against base `38e7f7c41`, checked against plan Rev 2.2 §5–§9, D-536 and D-539, and Membership's C2.
- **Report:** saved below in substance; Session A added only this header and the "Disposition" column.
- **The Principal decided (D-540):** fix-up K-4a.1b, then close.

## Verdict: ACCEPT WITH CONDITIONS
No blocker or major. The commit stays within §8 as amended by D-539, keeps the DDD boundaries, and the adapter matches C2's actual behaviour. Conditions: wording (two guide overclaims, one evidence heading) and disclosures to record. Re-run by the reviewer: adapter test OK 13/34; `OrganisationAudienceAdapterTest` OK 3; `OrganisationPersonRecordBoundaryTest` OK 6; `MembershipLedgerIsolationTest` OK 2; `ArchitectureRatchetTest` OK 20.

## Findings
| Id | Sev | Finding | Evidence | Recommendation | Disposition (D-540) |
|---|---|---|---|---|---|
| K41R-1 | MEDIUM | Guide 14 calls the adapter "the only Organisation file that imports Membership types"; `MembershipAttestedMembershipRecorder` (S-5) also does. True: the only importer of the 7 Q-3 types | guide 14 :10; recorder :8–11 | Reword | **Fixed in K-4a.1b** |
| K41R-2 | LOW-MEDIUM | Guide: "never import a Membership type … `MembershipLedgerIsolationTest` fails" overstates: that test forbids only `Membership\…\Organisational` and table names; a published non-`Organisational` type (e.g. `Membership\Domain\Member\MemberId`) passes it and A-3 | guide 14 :61; `MembershipLedgerIsolationTest.php`:47–57; `ArchitectureRatchet.php`:201 | Narrow the sentence | **Fixed in K-4a.1b** |
| K41R-3 | LOW | "RED (before any production code)" contains the guard proof, which needed the adapter present | evidence README :21, :27 | Separate sub-heading | **Fixed in K-4a.1b** |
| K41R-4 | LOW | The PostgreSQL runs record `commit: 38e7f7c41`; nothing ties them by hash to `aa07431e0` | `red/pg`, `green/org-pg`, `green/fullpg` `run.txt` | Say so; optionally re-run Organisation PostgreSQL on `aa07431e0` | **Fixed in K-4a.1b** (stated; re-run on `aa07431e0`) |
| K41R-5 | LOW | The adapter's two fail-closed checks are not exercised; the real C2 cannot reach them | adapter :56–58, :70–72 | Accept as defensive; disclose | **Disclosed; named limit for K-4a.2** |
| K41R-6 | LOW | `MembershipCoverageReading::refused()` does not enforce "only BoundaryNotClosed carries closedThrough" | `MembershipCoverageReading.php`:43, :50–53 | Optional, later | **Named limit** |
| K41R-7 | LOW | The in-memory double's `referencesCarried` is untested; ordering verified by analysis (byte order = `COLLATE "C"`) | double :73–87 | Pin in K-4a.2 | **Named limit for K-4a.2** |
| K41R-8 | LOW | Guide 14 and the evidence are K-4a.3 items in plan §7; part 1 is justified by the developer-guide Definition of Done, not recorded | plan :177–179, :208; D-539 | Record it | **Recorded in D-540 and guide 14** |
| K41R-9 | LOW | One scripted `app/` edit against the manual-editing rule (disclosed); the final adapter has no stray change | README §6 | Record as a process deviation | **Recorded in D-540** |
| K41R-10 | OBS | The port drops `membershipId` and `seq`: harmless (C2's `byPersonRefs` always sets `membershipId` null; `seq` is not required by §5 or Q-8) | `CoverageKnownAt.php` | None now | Noted |

## Verified as correct (summary)
1. **Scope:** all 62 files within §8 + D-539 + records; no `MembersOfScopeAsAt`, INV-K inventory or S4 contract; nothing under `app/Contexts/Membership`, migrations or config; exactly four guard edits.
2. **DDD:** only two Organisation files reference Membership, both Infrastructure (the adapter, the S-5 recorder); no Application file; the port and its types import only Organisation Domain and Shared; the adapter imports exactly the 7 Q-3 types; the port suffices for K-4a.2 as specified.
3. **Adapter vs C2:** identity Instant; BoundaryNotClosed with nullable `closedThrough` passed through (null and 5 000 tested); exhaustive one-to-one mapping (case names pinned); position-by-position order with a fail-closed check; exceptions propagate unwrapped; `MAX_REFS` = `MAX_KEYS`.
4. **`referencesCarried`:** listing contract; SQL filters, `IS NOT NULL`, `COLLATE "C"`; uniqueness and shape by the schema; error mapping; Routed delegation and `NotTheRoutedOrganisation`; all 7 implementers updated.
5. **Guards:** exact-file allowlist; the ban asserts the file exists and detects planted variants; the pinned list adds only `referencesCarried`; `published-language.json` = exactly 7 additions; a Membership `…\Organisational` import in any non-allowlisted Organisation file still fails.
6. **Evidence:** root `SHA256SUMS` verifies; RED reasons correct; GREEN counts match; failing-name lists identical (Architecture, full harness, Membership unit); F1–F4 each 1 failure at the named test; no absolute paths or personal data.
7. **Disclosures** adequate; none undermines the slice.
