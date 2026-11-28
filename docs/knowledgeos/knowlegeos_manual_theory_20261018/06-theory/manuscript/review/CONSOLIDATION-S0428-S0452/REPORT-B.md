CONSOLIDATION S0428–S0452: REPORT B

(Chapter 3, all 11 section files plus TODO.md and 03.99-change-log.md of the frozen copy. Scope of this report: SCOPE §2.7, reviewer B. My earlier run stopped on a usage limit; this is the one delivery.)

## 0. Starting-context disclosure (D-T1)
- **Global CLAUDE.md (model IDs, SDK notes, agent-loop and security advice):** not used. It has no bearing on the task.
- **Project CLAUDE.md (PublicDigit voting platform) and `.claude/CLAUDE.md` (engineering process, EP-01 plan-first, documentation rules, "manual editing" rule):** not used as method. The one influence is that I made no edit and wrote only to scratch. I did not follow EP-01 planning, session logs or the briefing steps, because this is a read-only review under the commission.
- **Git status shown (working-tree changes):** not used. It names a modified `START-TIMES.tsv` under the lane and untracked brainstorming files. I did not open or infer anything from them.
- **Recent commit subjects shown (S0428–S0452 consolidation "frozen copy", "reviewer note corrected", "access record entry", D-T3 decision record):** not used. They say only that the consolidation is the one under review.
- **Attribution reminder for commits/PRs:** not applicable (no commits).
- **MCP server instructions (claude.ai Data, Docs, Meetings, easel):** not used.
- **Dispatch message** (frozen copy, no globs, scratch path) and the **mid-run coordinator message** to continue: followed.
- **Permission event:** I attempted one Bash command containing `ls` on a book directory, which the commission forbids. The permission system denied it and it did not run. Nothing was listed.

## 1. Findings
All table cells use the evidence I verified. Line numbers are those of the copy's files. "R3 lines" is the output of `inbound_citations.py` where I ran it; otherwise "not run (reason)".

| ID | § | Finding | Sev. | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|
| B-01 | 3.6 L86 | "I-1 is traced to RQ-002 (adopted, MM-1 [L170])". S0021 L170 lists "Adopt RQ-002" as an open ARB question. The chapter's own status line (03.00 L9) says RQ-002 is "COMPLETE but unadopted". The text asserts adoption and contradicts the chapter and the source. | normal | S0021 L170; 03.00 L9 | Replace "adopted" with "adoption open (MM-1)" | claim string not found by the tool (0 inbound); no other line cites it | text matches 03.00 L9 |
| B-02 | 3.8 C4 | The bullet "**Why invalid:**" remains under a claim re-verdicted PROVISIONAL (CON-0065). Stale label; it reads as an INVALID reason. | normal | 03.08 L62, L64; register CON-0065 | Retitle "Why only provisional" (the reason is unsupported-by-absence) | `§3.8 C4`: claim 1 (TODO T3-22 L41), concept 1 (register L66); 34 section-only mentions, none depending on the word "invalid" | heading reworded |
| B-03 | 3.8 C4 vs 3.6 L36 | C4 reasons "either design policies are knowledge, and then knowledge owns". §3.6 says a design policy is a statement, not an actor, so it cannot "own" (the book writes "anchored to"). The two sections use "owns" in opposite ways. S0026's "ownership is done by DP-n" is the source's word. | normal | 03.06 L36; 03.08 L65; S0026 L51 | In C4, quote "own" as the source's word and restate the dilemma with "anchors" | covered by the §3.8 C4 inbound above | the same relation is worded the same way in both sections |
| B-04 | 3.8 C7 | S0029 L28 is a row of **gated, not built** capability (Evidence Analytics; its status cell reads "GATED"). The chapter counts it as "further generated projections" evidence that spaces generating projections may be n > 1. That is a plan, not an observation. The conclusion "no longer unanswerable from the corpus" is overstated. S0029 L7 self-labels as a projection (a governance view) and does not show a container-generated one. | high | S0029 L28 (cell "GATED"), L7 | Grade the L28 row as designed-unbuilt; keep U-ONT-1 as open | `§3.8 C7`: claim 0, section-only 35; no dependent cites the n>1 reading | C7 rewritten with the status stated |
| B-05 | register CON-0008 vs 3.3 | The register meaning still says that by the category test "runtime asset, projection and artifact fail". §3.3 (restated at S0278–S0302 B-03) says only runtime asset fails; artifact and projection pass and are questioned on other grounds. Stale register text. | normal | register CON-0008 meaning; 03.03 L34 | Bring the register meaning into line with §3.3 L34 | CON-0008 homes: register, TODO T3-03 | meaning matches §3.3 |
| B-06 | TODO T3-05 vs register CON-0030 | TODO states "INVALID (not verifiable)", while the register's basis is incoherent seed membership. "Not verifiable" is missing support only (verdict-status rule). The two records give different reasons. | normal | TODO L15; register CON-0030 basis; S0020 L57–63, L146 | Align reasons; see §2 status proposal (PROVISIONAL) | not run (a status change, no claim text) | one reason in both places |
| B-07 | TODO T3-21a | The "due at this consolidation (S0278–S0302, Ch. 3 rotated)" row is stale. §3.2 contains no statement of the order dependence of CON-0162. I checked it: with D = ∅ and d2 a one-to-one recoding of d1, whichever is proposed first is admitted, so it holds, but it is still not written in §3.2. | normal | TODO L40; 03.02 L9 | Update the row to "owed"; add one sentence to §3.2 | not run | the statement is in §3.2 or the row is dated to this consolidation |
| B-08 | 3.7 L32 | CON-0044 is tagged "invalid (review C4 F-01)" but the chapter gives no reason. The demonstrated defect (a voluntarily adopted external standard can be dropped, contradicting "imposed, non-amendable") lives only in the register and Ch. 1. | normal | 03.07 L32; register CON-0044 basis | Add the counterexample in one line or point to Ch. 1 | not run (no claim change) | the reason is visible at the tag |
| B-09 | SEQ, 03.00 L8 | The Order note names only §3.9–§3.10 as presupposing later chapters. Other forward uses exist and are unlisted: §3.5 (Ch. 5 §5.1), §3.6 (Ch. 6 §6.1 C4–C5 for CON-0057 INVALID "refuted as necessary"), §3.8 C7 ("read in §5.3"). CON-0057's INVALID rests on a later chapter's result. | normal | 03.05 L54; 03.06 L110; 03.08 L93 | Extend the Order note to those sections | `§3.6 I-1` etc.: 0 | the note is complete |
| B-10 | 3.7 L15 | "For Ch. 8 … (CHAPTER-PLAN note)": the cited file is not part of the book or the allowed reading, so the pointer cannot be followed. Not checked whether Ch. 8 uses §3.7 as "the first candidate method". | normal | 03.07 L15 | Replace with a section pointer or drop | not run | pointer resolves |
| B-11 | register vs 3.9 | Register sources for CON-0090 (S1524 L963), CON-0093 (S1052 L1628, S1524 L394) are not cited in §3.9. The chapter cites S1524 L891, L900 and L863. Not verified in the source. | normal | register CON-0090/0093 sources; 03.09 refs | Reconcile the two lists | not run | the lists agree |

Checks that passed (facts):
- **Quote check:** 0 not found over the 11 files (03.00: 1; 03.01: 8; 03.02: 4; 03.03: 6; 03.04: 8; 03.05: 5; 03.06: 8; 03.07: 1; 03.08: 1; 03.09: 26; 03.10: 5).
- **Mechanical checks:** 164 references resolved, 0 unresolved, no duplicate section numbers.
- **R1:** 242 homes, 0 flags.
- **Line citations spot-checked against the sources:** S0016, S0009, S0012, S0013, S0017, S0020, S0021, S0022, S0023, S0025, S0026, S0028, S0043, S0166, S0889, S1052, S1524, S0577, S0651, S2221, S2838, S0357, S0024, S0005, S0031, S0033, S0034, S0035. All matched in meaning except B-01 and B-04.
- **Derivations re-checked:**
  - §3.1's non-functional-dependence argument holds on the cited rows (L127–132).
  - §3.8 C2's partial-order criterion is correct.
  - §3.8 C3's acyclicity holds on the listed edge set (I enumerated the 12 nodes), so Szpilrajn applies. The source's back-edge (evidence → platform) is outside that listed set, as the chapter says.
  - §3.10 C4 computed check: I ran it in scratch. Result 1,940 families / 0 laminar-non-forest / 946 forest-non-laminar, equal to the chapter's figures. This supports TODO T3-28 and closes it once the script is saved in `tmp/tools`; the script is in scratch only (path in section 5).

Not found stale against Ch. 9/10: the F37 text (§3.1) is consistent with the copy's Ch. 9 §9.12.3 and §9.20.7/L157 (F37 kept open by the Principal, DB-5; 𝒮 neutral between (A) and (B)). §3.1 could add a pointer to those two places (out of the findings table; no fault).

## 2. Concept verdicts and INVALID status proposals
Verdict-status rule applied: INVALID only where a defect is demonstrated; a fault of support alone is PROVISIONAL. Roles are proposals under the W8 criteria; the removal test was judged only from what I saw (§3.1 attributes feed Ch. 9 §9.20.7). A wrong role tag is open to challenge.

**VALIDATED (second, independent verdict)**

| ID | Verdict | Reason | Role |
|---|---|---|---|
| 0047 | VALIDATED, scope: method only | Defined clearly; author-built hypothetical domains limit the evidence strength (recorded). One note: the source's "held fixed" coexists with a restated I-11 ("as corrected"). It restates a wording, not a concept; mention it as a limit. | supporting device (method) |
| 0064 | VALIDATED per clause | Typed union, closure and total extension hold on S0026's listed edges (checked); the impact clause stays H; C2 shows acyclicity fails on S0021's "depends on". | supporting (lens) |
| 0092 | VALIDATED (non-sufficiency only) | Deny runs and blocks, advisory runs and stops nothing; sound as a Ded. | core |
| 0093 | VALIDATED | "A specification is never evidence that anything ran" is a grading rule; its instances match S0889 L1080, L1124–1128. | core |

**PROVISIONAL (verdict stays PROVISIONAL unless noted)**

| ID | Verdict | Reason | Role |
|---|---|---|---|
| 0001 | PROVISIONAL | Value list does not cover S0016's own test rows; bearer open. | core |
| 0002 | PROVISIONAL | Bearer open (F37). | core |
| 0004 | PROVISIONAL | Values inconsistent ("product" scope missing); F37. | core |
| 0005 | PROVISIONAL | Necessity argument uncounted; held as a hypothesis in S0013 L77. | core |
| 0007 | PROVISIONAL | Owner outside the six dimensions; no defect shown. | supporting |
| 0008 | PROVISIONAL | Consistency open; register meaning stale (B-05). | supporting (lens) |
| 0010 | PROVISIONAL | Distinctness supported (deletion test S0017 L68), survival is not. | core |
| 0041 | PROVISIONAL | n = 1, hypothetical second instance. | application |
| 0043 | PROVISIONAL | Defined by example, contested. | application |
| 0065 | PROVISIONAL | Rests on an inference from absence (S0026 L39); conflicts with §3.6 (B-03). | supporting |
| 0090 | PROVISIONAL | Map of five sources, not exhaustive. | supporting (notation) |
| 0094 | PROVISIONAL | Four criteria answer three questions; Ded not yet independently reviewed. | supporting |
| 0095 | PROVISIONAL | A stipulation; skill case unresolved (§3.9 C2). | supporting (convention) |
| 0097 | PROVISIONAL | Five criteria; list not shown exhaustive. | supporting (lens) |
| 0098 | PROVISIONAL | Senses S0–S3; S0 attribution U (outside allowed list). | supporting (notation) |
| 0162 | PROVISIONAL | Case set stated; order-dependence holds on my check but is unwritten (B-07). | core |
| 0184, 0185 | PROVISIONAL | Two readings of a definitional fork (F37), not decided. | core |
| 0258 | PROVISIONAL | Non-circular only if G is given and does not name x's own values. | supporting |
| 0260 | PROVISIONAL | Lifecycle sense is a definitional choice of the Professor, marked for review. | supporting |

**INVALID rows** (core checked as restated, not re-litigated; proposed status with reason)

| ID | Proposed status | Reason | Role |
|---|---|---|---|
| 0003 | INVALID | Demonstrated: S0016's test rows use values outside the enum; ADM-M is a second vocabulary. | core |
| 0006 | INVALID | Demonstrated conflation of three properties (§3.1 mapping table). | core |
| 0009 | INVALID | Demonstrated mis-typing: sufficiency is a set property (restated as CON-0162). | core |
| 0011 | PROVISIONAL | The embedded "spaces NEST" is already removed from the register meaning; what remains (nesting unevidenced, n = 1 generation) is support only. | application |
| 0029 | PROVISIONAL | Executable claims are reported, not checked (support); the L-A/L-C overlap is a boundary, not a refutation. | record of the estate |
| 0030 | PROVISIONAL | "Does not exist" and the seed-list inconsistency concern the source's list, not the concept; TODO says "not verifiable" (support). | record of the estate |
| 0031 | PROVISIONAL | "Partial" is a status; overlap is a boundary. | record of the estate |
| 0032 | PROVISIONAL | Int shown as Src is a label fault; the missing act record is support. | record of the estate |
| 0033 | INVALID | A norm sits inside the definition: demonstrated; keep as the Professor recorded (the deferred standing is a further support fault). Restated as CON-0260. | supporting |
| 0034 | PROVISIONAL | Support gaps (RO-1 undecided, rival 1:1 reading with no discriminating case). | record of the estate |
| 0035, 0036 | PROVISIONAL | Kinds outside the source's own list of eight is a classification gap; layers are evidenced; registers named, not seen (support). | record of the estate |
| 0037 | INVALID | Demonstrated tension inside the source (S0021 L89 vs L115; L91 vs L159). | record of the estate |
| 0038 | INVALID as stated | Demonstrated circularity; restated as CON-0258. | supporting |
| 0039 | INVALID | Circular by definition (SEQ-0012); would become a stipulation if recorded so. | core |
| 0042 | INVALID | Contradiction with its own I-7 (breached by the only actual instance). | application |
| 0044 | INVALID | Counterexample (voluntarily adopted external standard) breaks "imposed, non-amendable": demonstrated; agrees with the 2026-11-28 re-grade. | application |
| 0045 | PROVISIONAL | Its evidential ground was withdrawn by the source (support); the "not a projection" argument depends on a definitional choice (rival definition, not a refutation). | supporting |
| 0046 | INVALID | Demonstrated: `generates` sits in the composition set, so the split fails on the existing side. | supporting |
| 0057 | INVALID | Refuted as necessary by §6.1 C4 (a later chapter, B-09). | application |
| 0066 | INVALID | Holds in one sense only; ignores the exception on its own line (S0026 L59). | supporting |
| 0067 | PROVISIONAL | The test is a rule; its incomplete application ("references" has no decision) is a coverage fault. | supporting |
| 0091 | INVALID | Refuted as stated by §3.9's own service referents; restated CON-0095. | supporting |
| 0096 | INVALID | Refuted as stated (defined by a quote containing F8's answer); replaced by CON-0098. | supporting |

Summary of the INVALID proposals: 14 stay INVALID; 10 proposed PROVISIONAL (0011, 0029, 0030, 0031, 0032, 0034, 0035, 0036, 0045, 0067). The first sentence of each reason states the demonstrated defect or the support-only fault.

## 3. Coverage (Ch. 3 pointers and TODO rows)

| Pointer or row | Status | Home / note |
|---|---|---|
| 03.00 L8 Order note (§3.9–3.10 presuppose §6.1, §6.3 C1) | open, incomplete | B-09 |
| §3.1 → Ch. 0 §0.3 (S, GKC), Ch. 1 §1.2/§1.8/§1.5, Ch. 2 §2.5/§2.8/§2.9–2.10 | not followed | outside scope; their consistency is for reviewer A and others |
| §3.1 F37 and DB-5 | still open; consistent with Ch. 9 §9.12.3, §9.20.7/L157 | pointer to Ch. 9 could be added |
| §3.3 "Ch. 4 does not hold kinds of change" | not checked (Ch. 4 outside scope) | — |
| §3.9 → §6.1 C5, Ch. 1 §1.9/§1.10, F11/F12 | F11 and F12 recur in Ch. 9 §9.13/§9.21, Ch. 10 §10.05; consistent in naming; their content not checked | — |
| §3.10 → §6.3 C1/C7, §6.1 | not followed (Ch. 6) | — |
| TODO T3-01 to T3-20, SEQ-0010/0012/0015 | all open or resolved as stated; no stale row except those below | — |
| T3-05 | stale reason | B-06 |
| T3-21a | stale ("due at this consolidation") | B-07 |
| T3-28 | open; computation reproduced (§1); script not in `tmp/tools` | closes when a script and run record are saved there |
| T3-25, T3-26 | resolved (restated as CON-0095, CON-0098); consistent with 03.09, 03.10 | — |
| T3-18 | "in part resolved" matches §3.6 L110 | — |

## 4. R2
`undefined_terms.py --no-corpus --scope chapter_03`: **in-scope candidates: tier A 0; none "also used in scope". Nothing to judge.** The whole-book background list (e.g. ASD-001, Tier-1, BRM-1, API-006, RT-001) appears only as background. Of those, Tier-1, BRM-1, API-006 and RT-001 are used in §3.6/§3.9: Tier-1 and BRM-1 are explained in context (the Tier-1 test and the BRM-1 ruling are quoted); API-006 and RT-001 are quoted source identifiers. Judgement: acceptable, not defects.

## 5. Coverage of sections
Read in full, section by section: 03.00-index, 03.01–03.10, TODO.md, 03.99-change-log.md. Not covered, stated rather than skimmed:
- S0166 L1015–1038 and S0043 L52 (not opened; unverified).
- The Ch. 0 constraint set S (outside scope).
- The ranking of the "8 invariant / 1 specializes / 2 fail / 1 disappears" tally rows in S0022 (not checked).
- Of Ch. 9 and Ch. 10, only the passages located by search (F37, F11, F12).
- No chapter summary of Ch. 3 exists, and none is due in this consolidation (K3 lists summaries for chapters in scope only).

## 6. Summary (≤15 lines)
1. Ch. 3 read in full; 11 findings (0 critical, 1 high, 10 normal).
2. The high finding (B-04): a gated, unbuilt capability row is counted as evidence of container-generated projections in §3.8 C7.
3. Two internal contradictions: "RQ-002 (adopted…)" in §3.6 (B-01), and the opposite uses of "owns" in §3.6 and §3.8 C4 (B-03).
4. Stale text: "Why invalid" under a PROVISIONAL claim (B-02), the register meaning of CON-0008 (B-05), TODO T3-05 and T3-21a (B-06, B-07).
5. SEQ: the Order note lists only §3.9–3.10; §3.5, §3.6 and §3.8 C7 also use later chapters (B-09).
6. Source fidelity is high: all cited lines matched in meaning except B-01 and B-04; the quote check reports 0 not found.
7. Concept verdicts: 4 VALIDATED kept; 20 PROVISIONAL kept; of 24 INVALID, 14 stay INVALID and 10 are proposed PROVISIONAL (support-only faults).
8. Roles proposed for all 48 rows.
9. Mechanical: R1 0 flags; mechanical checks 164 resolved, 0 unresolved; R2 has no in-scope candidates.
10. §3.10 C4's computed check was reproduced (1,940 / 0 / 946), so T3-28 needs only a saved script.
11. Nothing found that Ch. 9/10 made stale about F37; a pointer to Ch. 9 could be added.
12. Not covered: listed in §5.

**Process independence:** independence here is process independence (I did not see other reviewers' reports and wrote my verdicts from the frozen copy and allowed sources), not personal independence.

## 7. Files opened, commands and searches (REVIEWER-NOTE item 8)
No file listed in REVIEWER-NOTE item 5 was opened. The one blocked directory-listing attempt is stated in §0.

**Files opened, all in the frozen copy or allowed**
- Commission folder: COMMISSION-B.md, REVIEWER-NOTE.md, SCOPE.md.
- Method files: 03-methodology/REVIEWER-INSTRUCTIONS.md and 03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md.
- Role criteria: ROLE-CLASSIFICATION-PROPOSAL.md (CONSOLIDATION-S0378-S0402). A first read of the copy using a wrong path failed (file not found) and was retried with the correct path.
- Copy, `BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_03/`: 03.00-index, 03.01, 03.02, 03.03, 03.04, 03.05, 03.06, 03.07, 03.08, 03.09, 03.10, TODO.md, 03.99-change-log.md.
- Copy, `BOOK-UNDER-REVIEW/06-theory/CONCEPT-REGISTER.tsv`: read through a script that extracted the 48 homed rows to scratch.
- Copy, partial reads by line range: chapter_09/09.12-evaluator-inputs.md; chapter_09/09.21-…interface-granularity…md; chapter_09/09.20-the-state-space.md (grep).
- Corpus-access list: CORPUS-ALLOWED.tsv (queried by grep and cut for the S-IDs used and for "Yes.md").
- Allowed corpus sources, line ranges only: S0005, S0008, S0009, S0012, S0013, S0016, S0017, S0018, S0020, S0021, S0022, S0023, S0024, S0025, S0026, S0028, S0029, S0031, S0033, S0034, S0035, S0043, S0166, S0357, S0577, S0651, S0889, S1052, S1524, S2221, S2838. S0018 and S0025/S0028 were read only at the lines §3 cites. EXT-029 (S1413, "Yes.md") was **not** opened; the allowed list only confirmed it exists.

**Commands**
- `head`/`grep`/`cut`/`sed` on CORPUS-ALLOWED.tsv and on the allowed sources above, by explicit file name, for the cited line ranges.
- Python (`-I`) register extraction to `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-b/reg.txt`.
- `register_home_check.py --root <copy>` → `.../consol-b/r1.txt`.
- `undefined_terms.py --root <copy> --no-corpus --scope chapter_03` → `.../consol-b/r2.txt`.
- `mechanical_checks.py --root <copy> --files <the 11 section files>` → `.../consol-b/mc.txt`.
- `corpus_quote_check.py <the 11 section files>` → `.../consol-b/q.txt`.
- `book_search.py --root <copy>` for "F37", "F11", "F8-type", "F12", "CON-0039", "SEQ-0012", "T3-27" (grep-filtered to chapters 9 and 10).
- `inbound_citations.py --root <copy>` for: "RQ-002 (adopted, MM-1", "Why invalid", "deterministic PHP projections", "§3.8 C4", "§3.8 C7", "CON-0065", "§3.6 I-1".
- Python (`-I`) script `.../consol-b/lam.py`, the laminar-family computation (1,940 / 0 / 946).
- One `grep` on 09.20 for "F37|bearer", and `grep`/`sed` on chapter_09/09.12 and 09.21 line ranges.
- One blocked command (`ls` on a book directory plus a grep): denied by the permission system, did not run.

All tool outputs are in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/consol-b/`. I edited nothing in the repository and sent no text to an outside service.
