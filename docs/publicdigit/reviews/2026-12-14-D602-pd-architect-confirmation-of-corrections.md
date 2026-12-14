# PD-Architect confirmation of the architectural corrections: Protocol Revision 2 and PBDIGIT-455 plan Rev 2.1

**For:** the Principal. **Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
**Authority:** D-602 (2) ("PD-Architect confirms the architectural corrections"), read at HEAD (register §11.372). PDGE relayed the job.
**Mode:** read-only. Nothing in either document was modified and nothing was implemented. Both were drafted by others (the protocol by PDGE, the plan by Session A), and I checked their claims against the texts and the code.
**Filed** on the Principal's standing instruction, 2026-12-14: *"alwayse save the report and commit"*.

**Subjects:**

| Document | Commit | sha256 |
|---|---|---|
| `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev2.md` | `76e80eb7c` (identical at HEAD) | `0d6e6465603a36a77556d4aeab1eac248a081c0da5f5376448767fcfadfc23cc` |
| `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (Rev 2.1) | `c36cbf0fa` (identical at HEAD) | `96d9d4f5705ce3b1508d4cb9a5d6df47ef2bf42823478aec643815e9f2cfeaf5` |

The reference is my boundary review `0a36f7e0e`, whose findings D-602 (1) accepted.

## Verdict

**CONFIRMED, WITH FOUR RESIDUAL POINTS.**
- All six findings B-1 … B-6 are corrected in substance, in both documents.
- The bounded-context boundaries are preserved, and now enforced by a planned architecture test (AC-19).
- **No product-domain responsibility enters the harness.**
- The residual points below are small. None reopens a finding. Two (R-1, R-2) concern how order and blockers are recorded, where D-600 applies. The Principal may have them fixed before the R3 review, or hand them to the R3 reviewer as challenge points.

## Finding by finding

| Finding | Protocol Rev 2 | Plan Rev 2.1 | Confirmed? |
|---|---|---|---|
| **B-1** order (MAJOR) | §3.1 (2): order decided only in the register; §3.4a: the path records it and changes only by an effect line; the generator copies and never reorders; a story's position comes only from an effect line; unplaced stories listed separately | §11: order replayed from effect lines in D-order; no position field in the template; N-7 (never write the roadmap); the baseline needs a Principal decision (Q-455-13) | **Yes**, with residual **R-1** |
| **B-2** transitions (MAJOR) | §3.4b: T-1 … T-15 with evidence, record and writer; qualifier vocabulary; DONE never qualified (E-10, Y-3); untabled changes refused (G-12) | §6: the table implemented as data; derived transitions from git; legacy statuses mapped; E-10 regression; G-12 test | **Yes**, with residuals **R-2** and **R-3** |
| **B-3** harness owner, session role (MODERATE) | §3.7: owners **proposed**, referred to the Principal (Y-1, correctly not decided by PDGE); EV-10 check-only in every session; EV-11 the explicit apply step; §3.1 (7) fitness rule | §5: apply only at EV-11 by the records role, never by a hook; the session-claim mechanism withdrawn; 455-6 waits for the owners' ruling; AC-19 `RecordsToolingIsolationTest` | **Yes.** Note in R-4 |
| **B-4** effect integrity (MODERATE, mandatory before review) | §3.3a: effect lines only in the row holding the Principal's verbatim words; not evident means J (G-13); own-work effects flagged; corrections by new rows; the R3 review samples effect lines | §5, §12: machine check `[effect-without-provenance]` (empty provenance cell); G-13 tested as "the script makes no call" | **Yes.** The split is right: the machine checks presence, people judge meaning. See the wording note in R-3 |
| **B-5** checks vs judgement (MODERATE) | G-1 … G-3, EV-1, EV-2 reworded as presence and form; G-2 limited to Build Authorisation allowlists | §9, §13: presence and form only; J conditions tested as silent | **Yes** |
| **B-6** next actor (MINOR) | §3.4: every generated next actor labelled a recommendation | §11: column labelled advisory | **Yes** |

## Residual points

**R-1 · The position of non-story path rows, and roadmap vs path (B-1 residual; MODERATE).**
- The effect grammar for the path, `Effect: path <row> → PBDIGIT-n, after <row>`, places **stories**. Non-story rows (re-reviews, rulings) are "hand-maintained by PDGE from recorded events", and "the generator only copies them into position" (protocol §3.4a, plan §11). **Neither document says what fixes a non-story row's position.** As written, PDGE places them by hand, which is a small order decision taken without an effect line.
- The protocol says "the roadmap **and** the path record the order" (§3.1 (2)). The plan builds the path from effects and never writes the roadmap (N-7, AC-17). Only freshness is checked (`roadmap-stale`), so **two records of order can drift apart** with no warning.
- **Proposed correction:**
  - extend the path effect grammar to non-story rows, so that every position comes from an effect line;
  - and either name the path as the single record of order, with the roadmap recording dependency detail only (as Stage 3c Rev 2's D1 proposed), or add a check that the roadmap's order agrees with the path.

**R-2 · BLOCKED needs a Principal decision for every blocker (B-2 residual; MODERATE).**
- T-13 and T-14 require "a register row with an effect line", and §3.3a requires every effect line to sit in a row with the Principal's verbatim words.
- Most blockers are **facts** found during work (a dependency is missing), not Principal decisions. Under the rules as written, either the Principal must rule on every blocker, or PDGE writes an effect without verbatim provenance, which G-4 refuses.
- **Proposed correction:** state which it is. One option: a blocker effect may cite **evidence** (a filed review, a commit or a recorded dependency) instead of the Principal's words, and remains refused when it changes scope or order (G-9). Otherwise, accept that each blocker goes to the Principal. The choice is the Principal's.

**R-3 · Two leftovers (MINOR).**
- **Plan §19 is stale.** Its B-2 row still describes Rev 2.0: qualifiers `planning` and `accepted`, and "the events setting IN PROGRESS (the Build Authorisation)". Rev 2.1 §6 and the protocol use `plan`, `design accepted` and so on, and derive IN PROGRESS from the first commit (T-3, T-6, T-9). §20 says Rev 2.0's table was withdrawn, but §19 was not updated. A reviewer reading §19 would see the wrong model. **Correction:** update §19's B-2 row.
- **Two protocol G conditions still claim more than a machine can detect** (the B-5 pattern):
  - G-4 "sits outside a row with **verbatim** provenance": a script can check that a provenance cell exists, not that it is verbatim. The plan states this correctly.
  - G-8 "**not from the reviewer's original**": a script can compare a recorded hash, nothing more. The plan states this correctly.

  **Correction:** reword both in the protocol as presence and hash checks.

**R-4 · Guard for a future change (note; no correction needed now).**
- Plan §15 leaves open that the Principal may later permit apply-at-session-end for PDGE (Q-455-2). That would bring back the role-detection problem B-3 closed.
- **Recommendation:** any such permission requires first a mechanism by which a session proves its role, reviewed on its own.

## Boundaries and the product domain
- **Placement:** the records tooling is engineering harness, outside all 13 product contexts (D-214). The protocol states it (§3.1 (7)), and the plan enforces it with `RecordsToolingIsolationTest` (AC-19, slice 455-1, R2):
  - refused: database access, framework or product code, `.env`, and reading file contents under `app/`, `database/`, `routes/` or `config/`;
  - allowed: path names in git queries only.
  
  This answers my answer 6. The scope covers the new `publicdigit-records-sync.php` and `publicdigit-story-new.php` by their names.
- **No product-domain responsibility in the harness:**
  - the transition table, qualifiers and effect grammar are rules of **project governance**, taken from the protocol as data. No product business rule (membership, elections, newsletters) is encoded;
  - `[journey-uncovered]` reads a story's journey field and only warns;
  - G-9, G-11 and G-13 are tested to produce no classification.
- **One rule still needs a ruling, and is listed:** Q-455-11's "records set" heuristic (a commit counts as work only when it touches a non-records path) decides when a derived IN PROGRESS appears. It is an implementer's proposal. It is a governance rule, not a product one, and should be ruled, not left to the script's author. It is already a question for the Principal.

## D-600 conformance
**Conforms**, in design and in the planned tests: N-1 … N-10, the G-1 … G-13 suite, and the J conditions tested as silent. The two places where order or status could still be set outside a recorded decision are R-1 (non-story row positions) and R-2 (blockers). Both are small and named.

## Limits
- Read-only reading of the two documents at the commits above, plus the sections of the plan they cite (§5, §6, §11, §12, §13, §15, §16, §19, §20). I did not re-read plan §1 … §4 and §7 … §10 line by line.
- No script was run. The fitness test exists only as a plan.
- The PBDIGIT-456 plan (`aa1a7d7e8`) is outside this confirmation, as relayed.
- I am not the independent reviewer. RV-20261214-07 (revised) remains the R3 review.

This confirmation accepts, approves and authorises nothing.
