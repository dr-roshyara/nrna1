# PD-Architect confirmation: Protocol Revision 3, the PBDIGIT-455 plan Rev 3.0 and the PBDIGIT-456 plan

**For:** the Principal. **Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
**Authority:** D-603 (6) ("PD-Architect confirms (read-only)"), with D-603 (1)–(5) and D-604, read at HEAD `32527c5d4` (register §11.373, §11.374). PDGE relayed the job.
**Mode:** read-only. Nothing in the three documents was modified and nothing was implemented. PDGE drafted the protocol and Session A drafted the two plans, so I checked their claims against the texts, the register and the repository.
**Filed** on the Principal's standing instruction (2026-12-14): *"alwayse save the report and commit"*.
**Separation, as asked:** this report confirms or questions **architecture**. Questions that belong to the Principal (the baseline order, the commit permission, the harness maintainer, Q-456-1 … 3) are **listed, not answered**.

| Document | Commit | sha256 (verified at HEAD) |
|---|---|---|
| `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev3.md` | `573d35810` | `a4925189737ced6f…` |
| `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` (Rev 3.0) | `844da291a` | `1959ec0662a3967b…` |
| `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` (Rev 1.0) | `aa1a7d7e8` | `83a21a7a8370fa67…` |

## Verdict

**CONFIRMED, WITH THREE CONSISTENCY POINTS (C-1 … C-3) AND FOUR NOTES.**
- **R-1, R-2 and R-3 are corrected.** R-4 is carried as a mandatory safeguard, and nothing is built toward it.
- **Business rules stay with their owners.** No product-domain rule (membership, elections, newsletters) enters the tooling. The project-governance rules the tooling holds come from the protocol and the Principal's decisions, as data.
- **The records tooling is not a fourteenth bounded context.** It is engineering harness outside all 13 contexts (D-214). The protocol says so (header, §3.1 (7)), and the plan enforces it with `RecordsToolingIsolationTest` (slice 455-1, R2).
- **The start-record design is confirmed** (Q-455-14, form), with two small notes. **Its folder stays PENDING** for the governance owner.
- **PBDIGIT-456 stays separate**: its own story, plan, tier, review and authorisation. PBDIGIT-455 depends on it, and does not absorb it.

**C-1 and C-2 should be settled before the R3 review**, because each could let the automation constrain or blur a governance record. Both are small.

## 1 · R-1 … R-3

| Point | Protocol Rev 3 | Plan Rev 3.0 | Confirmed? |
|---|---|---|---|
| **R-1** order of non-story rows; roadmap vs path | §3.1 (2): the register alone decides order; roadmap and path are derived records. §3.4a: **every** row, story or not, is positioned only by an effect line (`Effect: path 1.2a → (ruling) "…", after 1.2`). G-17 `roadmap-path-drift`, reported and never fixed | §6.3 grammar for non-story rows; §11 replay of path effects; `[no-baseline-order]` until the baseline decision exists; §10 `[roadmap-path-drift]` | **Yes** |
| **R-2** blockers | §3.4d under D-603 (4): evidence-backed blockers recorded by PDGE without an individual decision; a Principal decision where order, scope, priority, rules, risk or dispute is involved (G-9); every listed blocker must clear; status recomputed, not restored | §6.4: blocker set by id with evidence; the script checks presence only; recomputation by replay | **Yes**, with **C-1** on how such a record sits in the register |
| **R-3** plan §19 stale; G-4 and G-8 overclaim | G-4: "a provenance entry exists and is linked"; G-8: "the recorded fingerprint matches; authorship is not checked" | §19's B-2 row rewritten to the protocol's T-1 … T-15 and qualifiers; Rev 2.0's list withdrawn | **Yes** |
| **R-4** proven session role | carried (D-603 (2); §3.5) | §4: nothing built toward it | **Carried** |

## 2 · Consistency points

**C-1 · Evidence-backed blockers are recorded as decision rows (MODERATE).**
- T-13 and T-14 record a blocker as "a register row with an effect line, citing the evidence". §3.3a and plan §6.3 make an effect valid only in a row whose **provenance cell** is non-empty. Effect identity is `(D-number, position in row)` (plan §8 R4).
- Under D-603 (4), an evidence-backed blocker has **no Principal words**. If PDGE writes it as a D-numbered register row, then:
  - **the register would hold facts that are not decisions**, against its role in the protocol (§3.1 (3): "a Principal decision's effect line proves an authorisation, an acceptance, an order or a closure");
  - the provenance cell would hold evidence instead of the Principal's words. G-4 would accept it, but the R3 sampling of effects against "the Principal's words" (§3.3a) would have nothing to compare.
- **Proposed correction (either is consistent; the choice is governance's):**
  - (a) a **separate evidence record** for blockers, shaped like the start record: a fixed-field file per blocker, written by PDGE and citing D-603 (4) and the evidence. The register then keeps decisions only; or
  - (b) blocker rows in the register **explicitly typed** as evidence rows, with their own identity series, citing D-603 (4) as standing authority. They are excluded from the effect-against-words sampling and checked against their evidence instead.
- **Recommendation: (a).** It mirrors the start record, keeps the register a register of decisions, and gives blockers a stable identity of their own.

**C-2 · Is the transition table per story or per slice? (MODERATE).**
- Plan §6.4 says each slice has **its own state, replayed from its own events**, and the story shows its **least advanced** slice.
- But protocol §3.4b's T-8 and T-11b are written as **story** transitions that are strictly sequential: build slice k+1 can be authorised only **from** "merged, slice k".
- **Consequence:** if the Principal authorises slice 2 while slice 1 is accepted but not merged, or authorises two slices in parallel, the table refuses it (G-12). The register shows such cases: D-458 accepted S-5 Step 1 "as a step" before Step 2 built on it, and several slices were authorised in one act. The table would then, in effect, **impose a slice order that only the Principal may set** (D-600). Refusal is only a warning, but the records would show the Principal's decision as refused.
- **Proposed correction:** state the table **per slice**:
  - each slice runs AUTHORISED (build) → IN PROGRESS (build) → build accepted → merged on its own evidence;
  - a slice's authorisation needs only the story's plan acceptance and its own Build Authorisation;
  - **any ordering between slices comes from the authorising decision's words**, never from the table;
  - the story's status remains the least advanced required slice, and DONE still needs every required slice merged (T-12b, G-16).

**C-3 · Merge evidence depends on how merges are made (MINOR).**
- T-11 derives "merged, slice k" from git: slice k's branch merged into the target branch, identified through the start record's `Branch:` field.
- That works for `--no-ff` merges, which the register uses (for example, D-454). A squash merge, a rebase or a cherry-pick leaves no merge ancestry, so the slice would stay "build accepted" and the story could not reach DONE.
- This **fails safe** (no false DONE), but it should be stated as part of the contract: merges are `--no-ff` from the branch named in the start record; otherwise the merge is reported as undetectable (a new M code), never inferred.

## 3 · The start record (Z-2; Q-455-14): confirmed

**Confirmed, as architecture:**
- **The right concept.** A start is the **working role's** declaration, not a Principal decision, so it does not belong in the register. Nor does it belong in the story, which is not hand-edited (D-598 (4)), or in a commit trailer, which is invisible across branches. A separate record type is the right model.
- **The right properties:**
  - fixed fields;
  - one file per start, so sessions never contend over a shared file (G-7);
  - written and committed by the starting role, by explicit path;
  - **never written by the script** (plan §4 closed write set);
  - checked for presence and form only (G-15);
  - honest about what it proves (a declaration, not identity; R-4).
- **No product-domain content.** It names a story, stage, slice, decision, role, branch and base, which are all project-governance facts.

**Two notes for Session A (not blocking):**
- **N-1 · Identity.** The file name is the start record's identity (`S-<yyyymmdd>-PBDIGIT-<n>-<stage>[-slice-<k>]`). A second start of the same stage and slice on the same day (for example, a restart after a `[start-mismatch]`) would collide. Either a restart needs a new authorisation, or the name carries a sequence number. Separately, the prefix `S-` is already used for journey steps (S-3, S-4, S-5 in the roadmap). A distinct prefix such as `start-` avoids confusion in searches.
- **N-2 · The records set (Q-455-11).** A start record's own commit names the story and changes only a records path. The start-record folder must therefore be in the "records set", or every start would be reported as `[work-without-start]`.

**The folder (Q-455-14): not confirmed by me; PENDING.**
- `php scripts/doc-placement.php --scope=product-specific --domain=publicdigit` resolves only the root, `docs/publicdigit` (exit 0). No sub-folder rule exists.
- Under the documentation discipline, a sub-folder needs a governance classification first. I must not invent a category.
- **Architecturally**, `docs/publicdigit/records/starts/` is acceptable:
  - it sits outside `app/` and outside the backlog (which is hand-protected) and the reviews;
  - its name says what it holds;
  - with C-1 (a), blocker records could sit beside it.
- **The ruling belongs to PDGE as records owner, or to the Principal**, as the plan says.

## 4 · Q-455-11 and Q-455-12: the contracts

**Q-455-11, narrowed (the records set): sound as contracted.**
- After F-01, git supplies **only the merge fact** for status. The records set no longer affects any status. It only stops `[work-without-start]` (a warning) from firing on records commits.
- The rule is a heuristic, but it is **warning-only and decides nothing** (D-600).
- **Contract to state:** the records set is held as data, in one list. It includes the start-record folder (N-2), and the blocker folder if C-1 (a) is chosen.
- **Recommendation:** accept, with that list.

**Q-455-12 (the fixed `Allowlist:` form): sound, with the contract made exact.**
- Scope stated as data in the Principal's authorising row is the right model. The script only tests membership and never interprets scope (B-5).
- **Contract to state:**
  - entries are exact paths, or directory prefixes ending in `/`, relative to the repository root; no globs or patterns;
  - new files are listed by their exact future path;
  - the base commit is a full or 9+-character hash in a fixed `Base:` field;
  - a missing or malformed allowlist means T-9's allowlist check is **not made**, and `[allowlist-unreadable]` is reported. Nothing is inferred.
- **Recommendation:** accept, with that grammar.

## 5 · PBDIGIT-456: confirmed as separate, and architecturally sound

- **Separate:** its own story, plan (`aa1a7d7e8`), tier R3, full review, risk acceptance and Build Authorisation. D-599 (3) and D-603 (6) are respected. PBDIGIT-455 cites it only as a dependency (plan §16), so the repository-wide "nothing written after a commit" can be proven.
- **Placement:** the stream and its script belong to the engineering-observations lane (KnowledgeOS / EKS; F-9), outside all 13 product contexts. No product rule is involved.
- **Option (b), untrack and ignore:**
  - architecturally the smallest correct change;
  - it follows the repository's own precedent for the sister stream (`briefing.jsonl`, `a589db3f8`);
  - the readers are unchanged;
  - (c) is correctly rejected as the D-586 hazard in a new form.
- **Note N-3:** the plan predates D-603 (1). Its change to `.husky/post-commit` (R3) is a change to **shared hook configuration**, so it needs the Principal's approval under D-603 (1), as well as the R3 approval the plan already names. The script belongs to another lane, so its steward is asked first (Q-456-1). The next plan revision should cite D-603 (1).
- **Note N-4:** Q-456-2 commits 2,699 accumulated lines once before untracking. Before that commit, someone should confirm the lines hold only commit metadata (ranges and counts), not personal data. I expect so from the observer's purpose, but have not read the 2,699 lines.

## 6 · Questions that stay with the Principal (not answered here)
- the baseline delivery order (Q-455-13);
- whether D-601 (2) is the commit permission D-599 (6) requires (Q-455-1a);
- the technical maintainer of the shared harness (Z-3);
- Q-455-9 (duplicate ids);
- Q-456-1 … 3;
- the folder for start records (Q-455-14, folder part);
- **new from this report:** C-1's choice between (a) and (b), and C-2's per-slice table.

## 7 · Limits
- I read the protocol Rev 3 in full; the plan Rev 3.0 §4 – §11, §13 (opening and slice table), §17 – §20; and the PBDIGIT-456 plan in full.
- I did not re-read plan §1 – §3, §12, §14 – §16 line by line. I did not run any script, nor the protocol's Appendix A checks.
- The register examples for C-2 (D-458, multi-slice acts) are cited from earlier reading in this session.
- I am not the independent reviewer. The combined R3 review (RV-20261214-07, revised) remains.

This confirmation accepts, approves and authorises nothing.
