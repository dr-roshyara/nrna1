# PBDIGIT-424: Records correction after the Membership dependency audit (documentation only)

**Status:** NEW (created 2026-11-27 by Session A; authorised by **D-438 (Q-M5)**) · `AUTHORISED` · **Kind:** documentation-only commission · **No code, no decision text rewritten** (decision rows are history; only status lines, mutable sections and stale cross-references are corrected, ES-004.3).

## Why
The FWJ-DA fact-finding (gate plan `docs/plans/20261127-2247-minimum-membership-capability-gate-plan.md` §3 (5)) found twelve places where the records disagree. They mislead the next planner of the minimum journey Membership → Newsletter → root Forum.

## The twelve items (MP = master plan rev 4 `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`; RM = roadmap; ST = DEVELOPMENT-STATUS; AUD = `docs/publicdigit/architecture/reviews/2026-11-27-minimum-target-dependency-audit.md`)
1. GB-3: MP:69 "NOT AUTHORISED" vs RM:258 / ST:199 DONE (D-426).
2. DB-4: MP:94, MP:123-129 still "OPEN"; resolved by D-427. MP:59 "S-6 plan awaiting approval" vs D-429 … D-437.
3. "PL-13 P3" wording at MP:58, MP:61, RM:250, RM:253, ST:187 — split by D-425/D-426; S-4's need ruled met by P3a (D-438 Q-M2).
4. AUD partly overtaken (AUD:131/138 P3b-1 needed — reversed by D-426; AUD:119 P2 in a worktree — D-424; AUD:21 DB-4 root blocker — D-427). Add a superseded-by note; do not rewrite AUD.
5. ST internal staleness: ST:84 "P2 and P3 not authorised"; ST:189 S-6 row; ST:197 GB-1 "awaiting approval" (D-432); ST:129-130 unchecked A-2 vs ST:127 "A-2 met".
6. RM:252: S-6d both ACCEPTED and "authorised, not started".
7. Newsletter dependency statements disagree: COM-01 (RM:205), PBDIGIT-406 S6-c/S6-d, FWJ-S7 / D-351. Record one consistent statement citing the governing decisions; note K-4 does not exist (AUD:63).
8. Forum dependency statements disagree: FOR-01 (RM:194, unit forums), PBDIGIT-405:38, FWJ-F1 (root forum, D-423).
9. MEM-12 has two scopes: RM:128 (member/administrator read contracts) vs MP:71 GB-5 (identical facts, standing projection). Name them apart.
10. PBDIGIT-401 frames the import as Membership-owned with open questions; D-387 … D-389, D-413, D-414 answered them (Organisation coordinates; Membership owns the facts). Add a status note pointing to D-389 and D-438.
11. Slice labels: the brainstorm uses different S-2b … S-5 labels (MP:110-119); `docs/publicdigit/architecture/brainstorming/20261126_1431_how_far_we_are_now.md` predates the ids. Add a "labels differ" note where they are cited.
12. `sendNewsletter` listed as an S-7 dependency, but it already exists in Governance (AUD:224).

## Further items (added 2026-11-28 from the PBDIGIT-427 / PBDIGIT-428 inventories; same rules: annotate, never rewrite decision text)
13. The master plan's S-3 / GB-3 / §10 rows ignore D-424, D-426, D-442, D-444 (P2 accepted and merged; S-3 reuses its skeleton); MP:133 says DB-2 … DB-4 block S-3, but they are decided (D-413, D-414, D-427); MP:59's MEM-12 dependency was amended by D-442 Q-N2. Source: `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit427-s3-canonical-discovery-inventory.md` §C, §E.
14. The deliberation discovery brief (`docs/publicdigit/architecture/reviews/2026-11-13-deliberation-discovery-brief.md`:34) and the model document (`docs/publicdigit/reviews/2026-11-08-strategic-context-map-and-governance-tactical-model.md`:488) still state D-53's tribunal default, superseded by D-167. Add a superseded-by note.
15. Documents citing `publicdigit-strategic-ddd-baseline-rev3.md` (PROPOSED) as the baseline: the ratified baseline is rev 4 (`publicdigit-strategic-ddd-baseline.md`, :356-358). Annotate, starting with the brief (:8).
16. "S4" means two things: Organisation's release-1 slice S4 (D-354; `developer_guide/identity/02_i1_organisation_person_references.md`:35; `RootUnitIdentity.php`:13 — code comment, not edited here) vs the first-working-journey S-4. Add a "labels differ" note in the guide.
17. Forum records after D-445: FWJ-F1 and FOR-01 / PBDIGIT-405 dependency statements (item 8) to cite D-445 (root Forum, posting with the moderation minimum, one slice). Legacy `MemberStatus::canParticipateInForums()` (Membership) contradicts D-161 / D-168 (K-7): record as an observation only (code is not changed by this item).

## Acceptance
Each item corrected or annotated with a citation; no decision row text changed; a short commit per file group; the gate plan's checklist updated.

**Traceability:** D-423, D-424 … D-427, D-432, D-436 … D-438 · FWJ-DA.
