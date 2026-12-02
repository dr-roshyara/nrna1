C168 W1 REVIEW REPORT

**Section reviewed:** §8.162 (draft), its index row (08.00-index L177) and its theory-map line (THEORY-MAP L336). Source: S0621.

I am the same reviewer as at step 1, and I re-read my saved inventory first. Independence here is process independence only: I did not write the draft. Reviewers of one model family are not shown to judge independently.

## Starting-context disclosure (D-T1)
- **Instruction files:** the user's global CLAUDE.md, the project CLAUDE.md and the project .claude/CLAUDE.md. I did not use them, with one exception: the brief asked me to test my step-1 note that the .claude/CLAUDE.md sentence "the strongest statement made must never exceed the strength of the available evidence" matches S0621 L38. That test is finding W1-11.
- **Repository state and commit subjects:** a git status snapshot and five lane commit subjects. Not used. The draft's commit order I took from STAGE-EVENTS.tsv, not from git.
- **Other injected text:** the role prompt, the environment block, the attribution reminder, the MCP server instructions, the hand-back reminder, and the coordinator's step-2 message. I followed only the commission and the brief.

## Summary
1. Every quotation checks out against the source. S0621: 23 strings found by fixed-string grep. S0367: L737, L739 and L1474 match exactly. C2's main result stands: S0367 (B), read whole, declines "another generic research round" and praises the refusal to decide.
2. **High, W1-01.** C1 and C2 miss a settled home that C166 W1-05 has since added to §8.160 C1: the UNRESOLVED verdicts are "the commission's wording, not independent findings" (§8.91 lineage; S0365 L1844, "say UNRESOLVED"). The adviser who endorses the refusal is, by the book's reading, the adviser whose commission prescribed it.
3. **High, W1-02.** C1's step "So disagreement among dependent answers is weak evidence" does not follow from the homes it cites. §8.06 C4 and §8.156 C1 say the sign is not fixed under partial dependence, and exact copies cannot disagree at all. The header ("weak evidence of the question's difficulty") contradicts the closing line ("not of the question's difficulty"). The settled home §8.158 C3 is missed.
4. **Normal.** The QC tool's "0 flags" is incomplete: I found four qualifier drops by hand (W1-04, W1-05, W1-07, W1-14).

## Findings
| W-nn | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| W1-01 | high | N | missed home | C1 "About the assessor" and "Same provenance"; C2 "Whose hedge" | §8.91 L6: "(A)'s pervasive UNRESOLVED … are the commission's wording, not independent findings"; S0365 L1844 "say UNRESOLVED"; §8.160 C1 (settled, W1-05). (B) and (C) are, by voice and stance, the commission-writer's adviser (§8.91 L5–8). C166's W9 note ("changes no verdict of §8.162") misses this. | Add the instruction to C1: the verdicts are an UNKNOWN of (A)'s evidence and an instruction followed. Record an asymmetry S0621 did not see: the negative result was instructed, while its rivals answered another prompt [Int]. In C2: the endorsement is the commission-writer's own (one line; THEORY-MAP L7). | §8.160 L32 (reassess wording); index L177; THEORY-MAP L336 |
| W1-02 | high | N | other (Ded premise) + missed home | C1 "Disagreement cuts both ways" | §8.06 C4: "Dependence can strengthen as well as weaken" (joint LR 50 against a product of 2.25). §8.156 C1: "under partial dependence the sign is not fixed". In the copy model, answers cannot disagree. C164 W1-04 settled the form "the sign otherwise not fixed". §8.158 C3 (settled): "disagreement and instability within one line, not two lines of support, the oppositions … standing". §8.160 C2 (settled): F011/F012 agree on the agent, and F009/F010 is a scope difference, so S1-F013's premise that its rivals disagree holds only in part. | Restate: disagreement among answers that are not shown independent carries no fixed weight either way; S0621's symmetry is agreed in direction, in the copy case only. The disagreement S1-F013 relies on is only partly shown (§8.160 C2). Within one line it is instability, and the opposition stands (§8.158 C3). Label the step [Int], or tag it "supporting, no sub-type fits". Remove the header/closing contradiction. | index L177; THEORY-MAP L336 |
| W1-03 | normal | N | missed home; dropped qualifier (home's) | C1 "inability yields UNKNOWN", agreed in direction | §8.31 C2: missing knowledge gives **F** under C1 = constitute, and an unreadable record gives a refusal. §8.91 C6: "cannot currently be determined" is kept apart from unknown, and "A refusal is not U". S0621 invokes this lens itself ("the second lens", Lens 2 Zero, L46, L66). | Keep "about the assessor, agreed in direction". Add: the book does not name inability UNKNOWN; it is F, U or a refusal, depending on the cause (§8.31 C2; §8.91 C6). | — |
| W1-04 | normal | N | dropped qualifier | C1: "shows the classifications are not unresolvable as such" | This is outside the header's "in part decided within D". D decides by design choice, with instances only for revocation and g1, and none for supersession or reconciliation (§8.91 C2; T9-14). | Write "within D, in part decided, by the book's own form". Name T9-14 in .4. | THEORY-MAP L336 |
| W1-05 | normal | R | overstated lineage | Body "dependent answers"; index row; map line; "three answers to one prompt" (§8.90 lineage) | Settled forms: "not shown independent; a presumption of shared lineage" (C165 W1-17; C167 W2-05), and "one prompt [Int]" (C166 W1-07; §8.90 L5, "the prompt … not shown"). | Carry both forms. | index L177; THEORY-MAP L336 |
| W1-06 | normal | N | other (mapping; extends source) | C1 "Same provenance" | The table's three files are S0367 (113410), S0365 (112155) and S0366 (112855); the S-IDs are never stated. The link between the groups (S0367 (A) answers S0365 (B)'s commission, §8.91 L6) is not cited, yet "in one conversation" depends on it. S0363, the source of F009, is not in S0621's table (inventory item 13); the book's lineage adds it without saying so. The Generator row (Perplexity/Kimi) is omitted, and the provider conflict (§8.89 L5; §8.91 L7) is not mapped. | State the mapping. Mark that the book extends S0621's table to the fourth rival. Record the generator row: filename-based, provider undecided. | — |
| W1-07 | normal | R | dropped qualifier | C2 header "its rule … agreed" | Body: "*Agreed in direction.*" The QC tool counts only C1 as qualified, so it did not flag this V-type case. | Write "agreed in direction" in the header. | — |
| W1-08 | normal | N | home misapplied | C2 "The rule": "§2 step 1a in the book's method" | §2 step 1a is reconstruct-first; reading whole belongs to Rulebook §3 and §6.5. Sections hold theory only (Rulebook §4). Book homes missed: §8.31 C2 ("an UNKNOWN from not reading is a defect") and §8.30 C1 (completeness is established, not asserted). | Re-home to §8.31 C2 and §8.30 C1. | — |
| W1-09 | normal | N | dropped qualifier | C2: "Neither elevating nor withholding by (B) is an act" | Span lesson (C165 W1-01, W1-02; C167 W2-06): the form is "no act shown", citing THEORY-MAP L7 and A1 (§1.6). | Restate in C2 and in .6. | — |
| W1-10 | normal | N | source narrowed (lineage) | C1 "Finding 2": "The blocker … is S0367 (A)'s" | The question was first asked by S0364 (B) (§8.88 C2). The commission prescribed it (S0365 L1818; §8.92 L5). S1-F013 phrases it in (B) L739's words ("especially around state vs relationship vs event"), the very sentence that praises the verdict [Int]. S0621's "retrospectively explains" S1-F010's WITHDRAWN (L56) is not reconstructed; its home is §8.88 C5's withdrawal homonym. | Restate the lineage. Map L56. | — |
| W1-11 | normal | N | home misapplied | C1 "Modesty", homed at §8.06 C3 | §8.06 C3 is about refuting independence on the record, not about how strong a claim is. S0621 grounds modesty in "the standing rule that the strongest statement must not exceed the evidence" (L38), and .2 omits that rule. Its wording matches the project instruction (D-T1) and Rulebook P1/§4, so the agreement is with a rule of probably shared origin, not shown to be independent support. WINDOW-NOTES says "Project-rule influence: none". | Put "the standing rule" into .2. State the agreement as one with the method rule, not a theory home, or else record it as unhomed. Note the wording match under K10. | — |
| W1-12 | normal | N | other (extraction; X-3: limitation omitted / relationship missed) | 8.162.2 | Missing from the reconstruction: the four-way reading of absence (L46); the S1-F008 contrast and the audit it escaped (L46, L62); Lens 5, "who is entitled to declare a question unresolved?" (L66); the reason for "adjudication: none" (L72); the generator row; status OPEN with its three parts (L80). | Add these to .2. Lens 5 can be homed at THEORY-MAP L7 and A1. | — |
| W1-13 | normal | N | other (lineage) | S0621's "Independent" (L76), not judged | S0621's evidence is "All from `S1-F013`'s own provenance block" (L17): a separate session, but the same information lineage (§8.06 C1 factors). | Read it as independent in process, not shown independent in information. | — |
| W1-14 | normal | R | dropped qualifier (restatement) | C1 header; map line | The evidence-class family bullet ("Agreed in direction; one reviewer's recurrence") is absent from the C1 header. The map line drops Finding 2 and the family. | Add both. | THEORY-MAP L336 |
| W1-15 | normal | N | other (role tag) | C2 "the reading, supporting/viewpoint" | A viewpoint is "a reading of a source that produced no new result" (role criteria, L28). This reading yields a "does not hold" about the estate and asserts nothing about D, so the fidelity criterion applies. | Tag it record of the estate. | — |
| W1-16 | normal | N | other (administration) | L3; C2's last bullet; references; map line "Pointer … for C166's settlement" | §8.160 is now settled, and C166's R3 has closed the pointer. §8.160 C1 now cites §8.162 C2 for the same reading, so the two sections cite each other; under P2, §8.162 C2 should be the home. W10 omits §8.31, §8.88–§8.92, §8.158 C3 and T9-14, which the draft relies on or reaches, and lists §8.154 C1, which the draft does not cite. STAGE-EVENTS shows 17 s between start and close; as C167 W2-20 noted, the stamps evidence order only. | Mark §8.160 as settled and drop the pointer. Annotate W10. | §8.160 L3, L88; THEORY-MAP L336 |
| W1-17 | normal | (X-2, outside §8.162) | dropped qualifier (source's label) | C166 X-2 row W1-01, S0366 L11 | S0366 L11 opens "**Speculative Hypothesis:**". §8.160 C2's "both (A) answers put the status change in the domain" does not carry that label, yet the row is marked "consistent". | Carry "(a speculative hypothesis, S0366 L11)", or mark the row not consistent. | §8.160 C2 L40; index row 8.160 |

**Counts:** 17 findings. R 3 (W1-05, W1-07, W1-14); N 13; 1 X-2 finding outside §8.162. Highs: 2. Role-tag findings: 1 (W1-15). By §10 class: missed home 3 (W1-01, W1-02 in part, W1-03); home misapplied or source narrowed 3 (W1-08, W1-10, W1-11); dropped qualifier 6 (W1-03 in part, W1-04, W1-07, W1-09, W1-14, W1-17); overstated lineage 1 (W1-05); other 6.

## Verdicts per claim
- **C1, same provenance:** holds (Int), with the mapping repaired (W1-06) and the instruction asymmetry added (W1-01).
- **C1, disagreement:** **INVALID as stated.** The "weak evidence" step lacks a premise, and the header contradicts the body. The symmetry holds in direction, for the copy case (W1-02).
- **C1, modesty:** PROVISIONAL; the home is misapplied (W1-11).
- **C1, about the assessor:** holds in direction; PROVISIONAL until W1-01, W1-03 and W1-04 are done.
- **C1, Finding 2:** holds in direction as the book's form; lineage narrowed (W1-10).
- **C1, evidence-class family:** holds; one reviewer's recurrence.
- **C2, the hedge read whole, and S0621 (d) "does not hold":** VALIDATED within scope; the quotes were checked at S0367 L737, L739 and L1474.
- **C2, the rule:** PROVISIONAL; re-home (W1-08).
- **C2, an adviser's reply:** holds as Int under THEORY-MAP L7; the wording should be "no act shown" (W1-09).
- **"No new concept":** holds.
- **Settled §8.160:** its citations in §8.162 still hold as settled, but its changes bear on C1 and C2 (W1-01, W1-02).

## Coverage against my inventory
| Item | State |
|---|---|
| 1, 3, 4, 8, 11 | covered |
| 2 | covered; generator row missing (W1-06) |
| 5, 7, 10 | covered in part (W1-10, W1-12) |
| 6, 9, 12, 14 | missing (W1-12, W1-03, W1-13) |
| 13 | covered implicitly through S0363, not stated (W1-06) |
| 15 | Lens 5 missing (W1-12) |

## Checks
- **Qualifier check, Part B, by hand.** I checked the index row and the map line before reading the QC tool's flags; the drops I found are W1-04, W1-05, W1-07 and W1-14. QC Part A, rerun on the scratch copy, gives "1 qualified claim, 0 flags": the tool did not detect C2's header as qualified. CHECK-REPORT's QC result is therefore correct for the tool and incomplete for the section.
- **R1:** not rerun; I used CHECK-REPORT.
- **R2:** rerun with --no-corpus; 18 tier-D candidates, the same as CHECK-REPORT. All are ordinary words, with two exceptions. "weak" in the C1 header needs the likelihood frame or rewording (W1-02). "pedigree" is acceptable in the plain-language part.
- **Quote check (`corpus_quote_check.py`):** not run. It needs `02-FILES.jsonl`, which is not on the copy list and may not be opened. I checked every quotation by hand instead.
- **R3:** `inbound_citations.py 8.162` found four section-only citing lines, entered in the table above.
- **X-2:** C166 rows checked against S0365 L667 and L1844, S0366 L11 and L17, S0611 L73–74, §8.89 L76, §8.90 L77, §8.91 L6 and L108, CON-0127, CON-0134 and THEORY-MAP L7: all consistent except W1-17. C164 rows citing §8.155 C2 (L45, L54), §8.156 C1, §8.88 (L11, L27, L41, L48, L56) and §8.89 L5: consistent. C165 and C167 rows for THEORY-MAP L7: consistent. Not checked: S0364 L617, because S0364 is not on this brief's list.

## Limits
- Not opened: S0616, S0363 and S0364. The similarity of 5.5% and the gate count of 25 of 25 are reported, not checked.

## Files opened
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C168-S0621/BRIEF-W1-STEP2.md`
- the same folder: `STEP1-INVENTORY-W1.md` (L14–43), `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`, `STAGE-EVENTS.tsv`, `CHECK-REPORT.md`, `COPY-LIST-STEP2.txt` (grep only)
- `06-theory/manuscript/review/` `C164-S0603-S0612/SETTLEMENT.md`, `C165-S0613/SETTLEMENT.md` (L1–40), `C166-S0614-S0619/SETTLEMENT.md`, `C167-S0620/SETTLEMENT.md`; `CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (grep)
- `chapter_08/` 08.162 (whole), 08.160 (whole), 08.06 (L55–73), 08.31 (L53–71), 08.88 (L11, L27, L37–48, L56, L65–73), 08.89 (L5, L76), 08.90 (L5, L77), 08.91 (L5–20, L33–53, L86–102, L108), 08.92 (L5–16, L30), 08.155 (C2), 08.156 (C1), 08.158 (C3 lines), 08.00-index (L11, L104, L177); `06-theory/THEORY-MAP.md` (L7, L336); `06-theory/CONCEPT-REGISTER.tsv` (grep CON-0127, CON-0134)
- Corpus, each located through CORPUS-ALLOWED.tsv: S0621 (whole, at step 1); S0367 L736–745 and L1474; S0365 L667 and L1844; S0366 L11 and L17; S0611 L73–74

## Commands and searches
- `wc -l` on the window files and §8.162.
- One `grep -F` per key on CORPUS-ALLOWED.tsv (113410, 112155, 112855, S0363, S0365–S0368, S0611, S0614–S0619).
- `grep -n` on COPY-LIST-STEP2.txt for section paths; `grep`, `sed` and `awk` on the named book files and settlements.
- A fixed-string grep of 23 quote strings against S0621.
- The copy loop from the brief into scratch `c168w1/`.
- On the scratch copy: `qualifier_check.py --section 08.162`; `inbound_citations.py 8.162`; `undefined_terms.py --no-corpus --scope 08.162`; `corpus_quote_check.py`, which failed for lack of `02-FILES.jsonl`.
- `ls` of the scratch `tmp/tools` only.

No git history, no globs over corpus or book folders, no outside service. Nothing in the repository was edited.
