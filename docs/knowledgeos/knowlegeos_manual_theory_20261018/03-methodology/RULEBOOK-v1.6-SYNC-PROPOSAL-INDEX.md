# Rulebook v1.6: synchronisation preparation (index)

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-03T08:04:21Z, item 3: "Synchronisation preparation follows completion and independent verification of the fifth correction round. The drafts must use the resulting corrected text. No synchronisation changes may be applied before my separate approval." (decision record L2846); GE clarification 4: separate proposal files, checks first; then stop. This preparation **does not approve** v1.6, synchronise it or activate it. **v1.5 remains authoritative**; the consolidation of S0651–S0684 continues under v1.5 |
| State | **Proposals only, not applied.** All drafts are **unverified**: the round's one verifier verified the round, not these drafts; they are reviewed at approval, as the decision 2026-12-02T23:07:18Z (GE clarification 5) set out |
| Source text | the fifth-round text as verified (`062168bff`) |
| Checks | `checks/check_v16_sync_preparation.py` Y1–Y9, committed RED in `1b05a1820` |

## 1. What synchronisation covers (register §3 item 7)

| Part | Proposal | State |
|---|---|---|
| Reviewer instructions | `RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md`: A7's eleven duties drafted as S1–S11 (S5, X-4 and X-5, drafted as "not applicable" until their approval lines); consequential edits C-1 to C-3; A6 carried unchanged | drafted |
| Templates | `RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md` §1: `CONSOLIDATION-BRIEF-TEMPLATE.md`, with a new settlement-verifier commission form | drafted |
| Tools that read the rulebook | same file, §2: `window_briefs.py` and its test change, tests first; five tools no change, with reasons | drafted |
| Start-gate check, written before approval | `checks/check_v16_start_preconditions.py`, G1–G8; it **blocks now** on all eight | written |
| Publishing the approved text | `RULEBOOK-v1.6.md` from the approved draft, status APPROVED; traceability statuses synchronised (order: same file §3) | at synchronisation |

## 2. How the open fifth-round defects bear on these drafts

The drafts copy the verified text as it stands. Where an open defect bears on a drafted sentence it is marked **[open: V5-n]**: V5-2 (reasons, S11), V5-3 (first detector, S4 and S8), V5-5 (locus, S4), V5-6 (per-window class, S10), V5-7 (change-log grant, S6). [I] None of them blocks the reviewer-facing text: each marked sentence was drafted so that it holds under either outcome, and only the rule text, or a figure's computation, waits for the Principal. V5-1, V5-4, V5-8, V5-9 and V5-10 do not touch these drafts.

## 3. What waits for the Principal

1. The decision on the fifth-round submission (`RULEBOOK-v1.6-FIFTH-ROUND-SUBMISSION.md` §6).
2. The S0651 coding test commission (the GE puts it after the consolidation settles), its results, and the Principal's review of them (start gate G7).
3. Approval of v1.6 with these proposals (G1), then a separate synchronisation authorisation (G2–G6), then the activation decision at a span boundary after a settled consolidation (G8).

## 3a. Inventory gaps found after the package (2026-12-03, the GE)

A wider search (every lane file and `.claude/agents`, `.claude/skills` naming `RULEBOOK-v1.5`, `Rulebook v1.5` or `REVIEWER-INSTRUCTIONS.md`) found what the inventory of `RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md` missed. Its "[V] every file … that names a rulebook version" was **overstated**: the search covered fewer patterns than it claimed.
- `METHOD-VERSIONS.md`, the register of rule versions: its last entry is 61 (Rulebook v1.4); it has **no v1.5 entry** [V]. That is a gap left by the v1.5 synchronisation. **Proposed:** at v1.6 synchronisation, add entries for v1.5 (approval 2026-12-01T22:57:21Z, synchronisation 2026-12-01T22:59:27Z) and v1.6; the v1.5 entry is a record repair, which the Principal may also authorise on its own, now.
- `.claude/agents/kos-lane-reviewer.md`, the reviewer agent's definition: it binds the reviewer to `REVIEWER-INSTRUCTIONS.md` by path, with no version [V]. **No change**; a synchronised `REVIEWER-INSTRUCTIONS.md` reaches every reviewer through it.
- The other hits are history (assessments, proposals, earlier handovers, the book's own change log and theory text) or the Professor's per-span records (each new handover names the rulebook in force when it is written): **no synchronisation change**. The role skills in `.claude/skills/` name the lane, not a rulebook version.

These drafts remain unverified; this section corrects the inventory's claim, not any rule.

## 3b. Change matrix and target checks (package C, decision 2026-12-03T09:51:24Z)

- **Matrix:** `RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv`, one row per change: target file and site, the v1.6 section and a phrase that stands in the draft or the amendments, the decision it needs, its verification state, its status (mandatory, conditional, optional-separate, no-change) and its check.
- **Target checks:** `checks/check_v16_sync_targets.py`, one check per matrix row. They are the acceptance checks of a later, authorised synchronisation: every change check **blocks today** (29), and the six no-change rows (S5 and NC-1 to NC-5) **pass today**, because their premise holds in the v1.6 draft. A pass shows the text is there, not that it is right.
- **Readiness checks:** `checks/check_v16_sync_readiness.py` C1–C7, committed RED in `1edb5a05b`.

The index keeps four things separate: missing synchronisation work, proposed changes, verified changes, and what is awaiting the Principal [V: matrix and checks]:

| Category | Today |
|---|---|
| **Missing synchronisation work** | the 29 blocking rows: 28 for v1.6 (S1–S4, S6–S11, C-1–C-3, T-1–T-9, W-1–W-4, P-1, MV-1) and MV-0, the separate v1.5 register repair. Nothing is applied |
| **Proposed changes** | all those rows, drafted in `RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md` and `RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md`; MV-0, the v1.5 register entry, is proposed as a separate repair |
| **Verified changes** | **none**. The drafts are unverified; the "verification" column records what verification 5 found about the *rule text* a row depends on, not about the draft |
| **Awaiting the Principal** | approval of v1.6 (not possible before the S0651 coding test is reported: decision 2026-12-02T22:19:11Z §2); the synchronisation authorisation; MV-0, on its own if wished; X-4/X-5 approval lines, without which S5 stays no-change |

## 4. Copy-ready decision text (for use at approval, not now)

> Synchronisation of Rulebook v1.6 is authorised as proposed in `RULEBOOK-v1.6-SYNC-PROPOSAL-INDEX.md` and its two proposal files [with these changes: …], in the order of `RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md` §3, tests first. A6 is [adopted with v1.6 / kept proposed]. This decision does not activate v1.6.

The Governance Engineer now **stops** (GE clarification 4).
