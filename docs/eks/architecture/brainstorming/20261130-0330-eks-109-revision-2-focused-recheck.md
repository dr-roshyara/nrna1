# EKS-109 Round 1: focused re-check of T-1 Revision 2

| Field | Value |
|---|---|
| **Status** | **FOCUSED RE-CHECK · READ-ONLY · RECOMMENDATION ONLY.** It decides nothing. Acceptance belongs to the Principal (T-3). |
| **Report reviewed** | `docs/eks/architecture/brainstorming/20261130-0230-eks-109-system-anatomy-round-1.md`, T-1 **Revision 2**, commit `51ee59561` (Revision 1: `9ab9a822d`) |
| **Findings it had to address** | T-2 review `docs/eks/architecture/brainstorming/20261130-0300-eks-109-round-1-independent-review.md`, commit `8f323694f`, F-1 … F-21 |
| **HEAD examined** | `51ee59561`, branch `election-flow-updated`. Committed content only (`git show HEAD:…` for settings and CONTEXT files). |
| **Reviewer role** | Independent read-only reviewer (subagent). I am neither the T-1 author nor the T-2 reviewer. |
| **Date** | 2026-11-29 |
| **Scope** | Only the nine commissioned items: the corrections, checked against source evidence. I did not repeat the Round 1 investigation. |
| **Limitations** | (1) I did not run any hook or script. (2) The 968.6 KB SessionStart figure is still a self-report that the repository cannot reproduce. I checked only that it is now labelled as such. (3) I read accepted architecture records at the level needed to test completeness: status lines, acceptance registrations and CAP/asset references. I did not read the full Landscape v2 or the BC-7 domain model. (4) Other sessions' uncommitted and untracked files were excluded as evidence. These include `.claude/scripts/session-write-guard.py`, the uncommitted hook block in `.claude/settings.local.json` and untracked plans in `.claude/plans/`. |

---

## Recommendation

**ACCEPT WITH REMAINING CORRECTIONS.**

Revision 2 corrects most T-2 findings accurately against source. Eight of the nine items are verified, with observations only.

One MAJOR issue remains, and it belongs to the same class as F-1. §1 is headed "Complete accepted baseline", but it still leaves out records:
- the **KOS-ARCH-BASELINE-002 acceptance**, the act that amends ADR-AIP-01's context table;
- **Capability Map v2** and **Architecture Landscape v2**, the two accepted companions of the cited Context Map v2;
- the accepted **BC-7 domain model** (KOS-ARCH-BASELINE-003).

Because of this gap, §3b and RD-10 present the BC-7 / CAP-14 placement of **AST-017, AST-018 and AST-019** as documented. The accepted records name only AST-015 and AST-016.

The fixes are bounded. They need a few rows in §1.1 and a label change in §3b and RD-10. They need no new research, and they change no RD finding except the scope of RD-10.

This is a reviewer recommendation, not a Principal decision.

**Counts:** items checked 9. VERIFIED 0 · VERIFIED WITH OBSERVATIONS 8 · NOT VERIFIED 1 · INCORRECT 0.

**Remaining issues:** MAJOR 1 · MINOR 3 · NIT 7.

---

## A. Verification table

| # | Correction | Evidence (independently examined) | Result | Remaining issue |
|---|---|---|---|---|
| 1 | **Accepted baseline completed** (ADR-AIP-03, BC-7, CAP-14, context map v2, Phase A v1.1, R-35); BC/CAP table §1.2 | **ADR-AIP-03** status line 5, decision §7 lines 83–101, line 47 (no re-registration) and §5 line 73: quoted correctly. **Context map v2** (status "ACCEPTED 2026-08-17"; R-4 line 64; R-7 line 67; ADR-C3 with "3 unregistered hooks" at line 80): correct. **R-35** (log line 21) and **R-101 §3** (line 87): correct. **Not cited, although accepted:** (a) `2026-08-17-KOS-ARCH-BASELINE-002-acceptance-registration.md` §3. It accepts **Architecture Landscape v2 · Context Map v2 · Capability Map v2** together, and states that *"ADR-AIP-01's frozen six-context table is hereby amended — by this acceptance"*. (b) `…BASELINE-002-capability-map-v2.md`, the accepted CAP-01 … 14 table. It names CAP-03 "Knowledge curation … not built" and CAP-05 "convention only". Its CAP-14 row lists only **AST-015 and AST-016**. (c) `2026-08-17-KOS-ARCH-BASELINE-003-acceptance-registration.md`, the accepted BC-7 domain model. Its proposal names only AST-015 and AST-016. (d) ADR-AIP-03 consequence (b): role-model ownership deferred to ADR-AIP-04, which remains a **PROPOSAL** (`2026-08-18-KOS-AIP04-DISCOVERY-001-…`). **Rulings log, 2026-07-09 … 2026-11-27:** R-36 (AST-008 deprecation), R-37 and R-38 (freezes) and R-43 … R-100 (PublicDigit delivery and governance). None of them alters the BC/CAP model, so no other ruling is missing. **§1.2 table content:** every BC → CAP row matches Capability Map v2 (CAP-10/12 → BC-5; CAP-11 → BC-4; CAP-13 → BC-5; CAP-14 → BC-7). It is sourced to "ADR-AIP-03:99 + registry `realizes`", however. CAP-14 is at line 95, and line 99 concerns CAP-07/08/09. | **NOT VERIFIED** (baseline still incomplete; table content correct) | **RC-1 (MAJOR)**; N-5, N-6, N-7 |
| 2 | **Registry-scope overclaim removed**; ADR-C3 / OQ-6 cited; six dimensions kept apart | No "binding rule breached" framing remains. Every remaining "breach" is [U] (ADR-C3): row 7, RD-1 and RD-3. §1.3 quotes "BINDING" only as the registry's own words (registry line 11). Stage-2 lines 104 (M-4), 182 (OQ-6) and 192 (ADR-C3) are quoted correctly. No later disposition of ADR-C3 exists (repository-wide grep). The count "3 then, 9 now" is consistent: `settings.json` at `431c8101b` (the last commit before 2026-08-18) had 10 commands = 7 registered + 3 unregistered. The addition dates (context-route 2026-09-30, session-id-log 2026-11-03, status/TODO sync 2026-11-18, briefing-reminder `a589db3f8` 2026-11-27) support row 10's "added later". §1.4 lists the six dimensions, and the tables keep registration (V) separate from breach (U). | **VERIFIED WITH OBSERVATIONS** | N-3: row 11 marks owner "EKS … [V]". The commit proves the EKS-85 origin and the Principal activation; governance *ownership* is [I]. |
| 3 | **AST-017 / AST-018 status** | Registry: AST-017 and AST-018 `adoption: verify`. **AST-017:** `…BOOTSTRAP-001-INDEPENDENT-VERIFICATION.md` exists, and its registration (`…independent-verification-registration.md`) records the verdict **"RETURN FOR CORRECTION"**. `…CORRECTION-001-INDEPENDENT-RE-VERIFICATION.md` records "V-1 PASS · V-3 PASS · V-5 PASS", scoped to the commissioned targets. The governance adoption review was refused at the start gate twice (`…START-GATE-REFUSAL-b51dba91.md`, `…-d31ea60f.md`), and there is no later adoption record. **AST-018:** `…AST-018-INDEPENDENT-VERIFICATION-START-GATE-REFUSAL-7c2690ae.md` says "the commissioned technical verification did not occur". | **VERIFIED WITH OBSERVATIONS** | **RC-2 (MINOR):** "Independently verified, and re-verified" (row 23, RD-5) leaves out that the first independent verdict was RETURN FOR CORRECTION. It also leaves out that the re-verification covered V-1/V-3/V-5 of the correction only. |
| 4 | **CAP-03 correction; CMP-003/006 as interpretations** | Phase-02.5 line 40: "CAP-03 **Knowledge Capture & Quarantine**". Line 38: CAP-01 includes the "task-relevant knowledge bundle". Line 49: CAP-11 is attempt-to-reject analyses. Revision 2 §1.2 and §2 use the correct name. The "de facto realisation" claims are gone from the RD list and reappear only as O-2 and O-3 in §6 [I]. O-2 now points knowledge *delivery* to CAP-01, not CAP-03. O-3 cites ADR-C7 and the `deferred` status. | **VERIFIED WITH OBSERVATIONS** | N-5: Capability Map v2 (accepted) names CAP-03 "Knowledge curation … not built". That supports O-2 and could be cited. |
| 5 | **968 KB / 2 KB as an n = 1 observation**; delivery stages distinguished; plan-resolution facts | Row 1 reads "Observation (n = 1, self-report, not reproducible …)". It cites harness analysis line 28, where the claim is the T-1 session's own "[V]". Row 1 states "Generated ≠ stored ≠ previewed ≠ delivered ≠ applied" and "No general CAP-01 failure is inferred". RD-2 bases AST-002 staleness on `a72528b29`. `git show a72528b29 -- inject-context.sh` adds `CONTEXT-publicdigit.md` and the `context-router.py` call, as stated; the previous change was `afae5e9d5` (2026-07-06). **Plan resolution** (`inject-context.sh:30–39`): `Plan:` line → first `.claude/plans/*.md` path in CONTEXT.md → `ls -t .claude/plans/*.md`. `HEAD:.claude/CONTEXT.md` has no `Plan:` line, and its first match is `.claude/plans/encapsulated-hopping-hamster.md` (file mtime 2026-09-16; last commit `a72528b29`). "`docs/plans/` reached only through a `Plan:` line" is correct. It is also more precise than T-2's "never injected". | **VERIFIED WITH OBSERVATIONS** | N-1: "the injected files total about 988 KB" is the sum of MEMORY.md, CONTEXT.md and CONTEXT-publicdigit.md only (236,389 + 629,963 + 121,231 B). The plan, the session log and the router output are extra. N-2: the same n = 1 label should apply to row 28 ("Not invoked in the EKS session [V]") and to O-1. |
| 6 | **Required anatomy columns; no forced values** | §3a has: kind, owner, purpose, I/O, deps, moment/provider, registration, home, status, finding. Owners without evidence are [U] (rows 8–10, 12, 13, 17, 18, 20, 30) or [I] (rows 14, 15, 28, 29), so no value is forced. Registry assets carry no `owner` field. The "owner" shown for registered rows is the **component's** owner (registry lines 42–106). | **VERIFIED WITH OBSERVATIONS** | **RC-3 (MINOR):** the "Reaches" column (story deliverable 1: "reaches the model?") was in Revision 1 and has been dropped. The column key still defines it, but no table carries it. Rows 4, 6, 10 and 11 show only a channel name. There is no evidence column; evidence sits inside "finding". §3b (rows 21–32), rows 17–20 and most of §3e have no purpose, I/O or status, although the registry notes state purpose for AST-015 … 019. **RC-4 (MINOR):** the kind values go beyond the story's five (capability / component / asset / mechanism / knowledge artefact): configuration, governed layer, planned asset, instruction artefact, evidence stream. The mapping back to the five is not stated. N-3: "Owner (registry)" should read "component owner". |
| 7 | **Configuration and AGENTS.md coverage (§3c, row 20)** | Python key listing of `HEAD:.claude/settings.json`: keys `hooks, plansDirectory, autoMemoryEnabled, enabledPlugins, permissions`. 16 hook commands. deny 23 / ask 22 / allow 9. The deny list contains exactly 5 artisan DB prefixes. `autoMemoryEnabled: false`. `plansDirectory: ./.claude/plans`. `enabledPlugins: skill-creator@claude-plugins-official`. The allow entries match. `HEAD:.claude/settings.local.json` has keys `permissions` (allow 37) and `plansDirectory`, and no hooks. README lines 16 and 21 back the `project-knowledge-guard` pairing. `AGENTS.md` is 6,012 B, lines 1–5 are quoted correctly, and root `CLAUDE.md` is 18,644 B. | **VERIFIED WITH OBSERVATIONS** | N-4: `Bash(*P3B-HOLDOUT*)` is a Bash denial, but it is grouped under "Read denials". |
| 8 | **Minor corrections** (counts, quote, staleness, lists, ids) | 19 `- id: AST` entries. 24 tracked top-level `.claude/scripts/*` files excluding README; the method is stated, and `git ls-files` gives 24. 16 commands, 9 unregistered, 8 scripts (from the hook listing). ADR-AIP-02:30 is quoted in full, including "registry 283 lines"; the registry is 409 lines. The caveat is at construction plan line 26. AST-002 cites `a72528b29`. AST-012 is in RD-2 (`a589db3f8`, 2026-11-27). RD-2 is limited to AST-001/002/007/012, with later verifications acknowledged. `operating-model.php` is RD-7 [U], citing adoption-review line 123 and AST-019's "adopted L1/L2/L3 unchanged". `session-id-log` appends rows (`session-id-log.sh:34,46` → `readme-session-id.md`). `development-status-sync` reminder (header lines 2–3). The trigger runs `observe.php` (`claude-code-trigger.sh:41`) [U]. R-101 §3 is cited at §3e. Plan approval is recorded as having no in-repo record (header). The story still reads "PLAN AWAITING PRINCIPAL APPROVAL". IDs are RD-1 … RD-10. Docket D-9 is at line 16 and D-9a at line 40. AST-007 line 217 is quoted correctly. EKS-104 was accepted (`a1e106af3`). | **VERIFIED WITH OBSERVATIONS** | RD-8 "commands (skills) 0 → 4" equates skills with the baseline's "commands" glob. `.claude/commands/` does not exist. This is a reasonable reading, but it is [I] and not marked. Folded into RC-4. |
| 9 | **Every F-1 … F-21 addressed; stays within Round 1** | See §B. Round 1 boundary: the commit touches 1 file. §7 poses questions only and names prior records. §8 decides no remedies. No Round 2. PKS artefacts in §3e are "out of registry scope [D]" and not treated as platform assets. No redesign. | **VERIFIED WITH OBSERVATIONS** | F-1 only partly addressed (RC-1). F-3 needs a nuance (RC-2). F-5 is partly addressed (RC-3). RC-4 is a small vocabulary extension, not a new taxonomy of architecture. |

---

## B. Per-finding disposition (T-2 F-1 … F-21)

| T-2 | Disposition in Revision 2 | Result |
|---|---|---|
| F-1 | ADR-AIP-03, context map v2, Phase A v1.1 and R-35 were added. The acceptance of Capability Map v2, Landscape v2 and BASELINE-003 is still missing. AST-017 … 019 are placed in BC-7 beyond what the accepted records state. | **Partly addressed** → RC-1 |
| F-2 | Fully reframed. ADR-C3 / OQ-6 is cited with the correct lines. The six dimensions are separated. | Addressed |
| F-3 | AST-017 and AST-018 are distinguished correctly. The first verdict (RETURN FOR CORRECTION) is not mentioned. | Addressed, with nuance → RC-2 |
| F-4 | CAP-03 is named correctly. O-2 and O-3 are moved to [I]. The CAP-01 claim is now an n = 1 observation. | Addressed |
| F-5 | Most columns were added to §3a. The "reaches the model?" column was dropped. The on-demand rows are thin. | **Partly addressed** → RC-3 |
| F-6 | §3c is complete and accurate. | Addressed (N-4) |
| F-7, F-8 | 19 and 24, with the method stated. | Addressed |
| F-9 | Full quote, caveat and registry lines. | Addressed |
| F-10 | Registry header cited. | Addressed |
| F-11 | `a72528b29` cited. Plan resolution stated more precisely than T-2 did. | Addressed |
| F-12 | Scope limited; AST-012 added. | Addressed |
| F-13 | RD-7 [U]. | Addressed |
| F-14 | Rows 13 and 14 corrected. | Addressed |
| F-15 | Indirection stated; [U]. | Addressed |
| F-16 | R-101 §3 cited. | Addressed |
| F-17 | Relabelled; harness line cited. | Addressed (N-2 for parallel claims) |
| F-18 | Recorded as [G] (no in-repo record). | Addressed |
| F-19 | Ellipsis added. | Addressed |
| F-20 | Convention noted in the column key. | Addressed |
| F-21 | RD-n ids; docket D-9 / D-9a cited. | Addressed |

---

## C. Remaining issues

### MAJOR
- **RC-1: the accepted baseline is still incomplete, and one placement is presented as documented although it is an interpretation.**
  - **Missing records.** §1 claims to be the "Complete accepted baseline" but omits:
    - (a) `docs/knowledgeos/reviews/2026-08-17-KOS-ARCH-BASELINE-002-acceptance-registration.md`. This is the PO/ARB act that accepts Architecture Landscape v2 · Context Map v2 · Capability Map v2 *together*, and it is the instrument that **amends ADR-AIP-01's six-context table** (§3).
    - (b) `…BASELINE-002-capability-map-v2.md`, the accepted CAP-01 … 14 table. It is the natural source for §1.2, which now rests on "ADR-AIP-03:99 + registry `realizes`".
    - (c) `…BASELINE-002-architecture-landscape-v2.md`.
    - (d) `2026-08-17-KOS-ARCH-BASELINE-003-acceptance-registration.md`, the accepted BC-7 tactical domain model.
  - **Consequence.** The accepted Capability Map v2 (CAP-14 row) and the BC-7 domain model name only **AST-015 and AST-016** as the CAP-14 / BC-7 mechanism. AST-017, AST-018 and AST-019 were registered on 2026-08-22 and 2026-08-24, after those acceptances, with trace `CAP-05 / implementation-guidance`. No accepted record places them in BC-7. Rows 23–25 ("BC-7 / CAP-14"), RD-10 ("the accepted model places them in BC-7 / CAP-14") and O-4 therefore state an **[I]** as **[D]**. ADR-AIP-03:47 ("mechanism assets belong to BC-7") describes CMP-004's contents at the time of the decision. It does not classify assets added later.
  - **Correction.** Add (a) to (d) to §1.1. Cite Capability Map v2 as the source of §1.2. Keep RD-10 [D] for AST-015/016 and relabel it [I] for AST-017/018/019.

### MINOR
- **RC-2:** AST-017 is described (row 23, RD-5) as "independently verified, and re-verified". The record shows something narrower:
  - the first independent verification returned **RETURN FOR CORRECTION** (`…BOOTSTRAP-001-independent-verification-registration.md`);
  - CORRECTION-001 was then re-verified PASS on the commissioned V-1/V-3/V-5 only;
  - the governance adoption review was refused at the start gate twice.

  Say this sequence explicitly.
- **RC-3:** F-5 is only partly closed.
  - The story's "reaches the model?" attribute is no longer a column. Revision 1 had it, and the column key still defines it, but rows 4, 6, 10 and 11 give only a channel name.
  - Evidence has no column of its own.
  - §3b (rows 21–32), rows 17–20 and most of §3e have no purpose, I/O or status, although the registry `notes` state purpose for AST-015 … 019. Where evidence is missing, mark the value [U]; do not omit the column.
- **RC-4:** the kind vocabulary is extended without a stated mapping to the story's five kinds. The added values are configuration, governed layer, planned asset, instruction artefact and evidence stream. RD-8 also equates skills with the baseline's "commands" without an [I] label. State the mapping, or keep to the five kinds and mark the rest [U].

### NIT
- **N-1:** "the injected files total about 988 KB" is the sum of the three MEMORY and CONTEXT files only. The plan, the session log and the `context-router.py` output come on top.
- **N-2:** Row 28 ("Not invoked in the EKS session [V]") and O-1 are session self-reports of the same class as the 968 KB figure. Label them the same way.
- **N-3:** For registered rows, "Owner (registry)" is the *component* owner, because assets have no `owner` field. The row 11 owner should be [I], not [V], for governance ownership.
- **N-4:** `Bash(*P3B-HOLDOUT*)` is grouped under "Read denials".
- **N-5:** Capability Map v2 calls CAP-03 "Knowledge curation … not built". That supports O-2 and could be cited. There is also a pre-existing baseline discrepancy that §1.2 adopts silently: Phase-02.5 line 47 assigns CAP-10 to **Implementation Guidance**, while Phase-03A line 28, the registry (CMP-007) and Capability Map v2 assign it to BC-5.
- **N-6:** §1.2 cites "ADR-AIP-03:99" for CAP-14. The assignment is at line 95, and line 99 covers CAP-07/08/09.
- **N-7:** §1.1 leaves out ADR-AIP-03 consequence (b): role-model ownership is deferred to ADR-AIP-04, which is still a PROPOSAL. This matters for the role-* skills and kos-* agents (RD-6, Q-R2-2).

---

## D. Round 1 boundary
Revision 2 stays within Round 1:
- read-only;
- one file changed in `51ee59561`;
- no registry, code, hook or settings change;
- no remedy decided (§8.3);
- no Round 2 designed, and Q-R2-1 … 5 left unanswered with their prior records named;
- PKS artefacts treated as product knowledge outside registry scope (R-101), not as platform assets.

I take no position on Q-R2-1 … 5.

## Independence declaration
- I did not author T-1 (Revision 1 or 2), the T-2 review, EKS-104, the harness analysis or any record cited here.
- Each result above comes from the source files and commands named in §A, not from Revision 2's correction map.
- I ran only read-only commands: `git show`, `git log`, `git ls-files`, `git grep`, `grep`, `sed`, `awk`, `wc`, `ls`, and a Python JSON key listing of committed settings. I executed no hook or script.
- I did not read `.env*`, keys, credentials, `storage/**`, `docs/knowledgeos/knowlegeos_manual_theory_20261018/**` or `P3B-HOLDOUT-*`. I used no other session's uncommitted or untracked file as evidence.
- **I created exactly one file, this re-check. I modified, staged, committed or deleted nothing else, and I ran no state-changing git command.**
