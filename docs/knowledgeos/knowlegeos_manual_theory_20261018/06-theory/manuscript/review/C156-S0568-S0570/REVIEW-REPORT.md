C156 REVIEW REPORT

Window reviewer W (Opus), step 2 of C156, reviewing §8.150 (draft), its rows in the index, the change log and THEORY-MAP, and this window's administration files. My independence here is a matter of process, not of person: I read my saved step-1 inventory before reading the draft.

## 0. Starting context (D-T1)
- **Instruction files.** I was given three CLAUDE.md files: the user's global one (SDK notes), the project one (voting platform) and the project .claude one (engineering process, DDD, sessions). I was also given my reviewer role text. I used the role text for access limits. I used none of the CLAUDE.md content for the theory.
- **Repository state.** A git status snapshot on branch `election-flow-updated`. Not used.
- **Commit subjects.** One of them was "§8.149 settled, review C155; C156 briefs". Not used; §8.149's settled status was checked on disk (L5).
- **Other context.** The MCP server instructions, the attribution reminder, the coordinator's step-2 message, and a working-directory change notice. Only the coordinator's message was used, to locate the brief.

## 1. Findings
| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C2: weighting by generation mode is "agreed in direction" with §8.06 C1 | The two use "weight" in different senses. S0570 weights the *project's position*: original brainstorming is "the scarcest and heaviest class" (L53), and 10 documents carry "deliberate project architectural thinking" (L58). §8.06 C1 (L32–40) counts *independent support* by lineage and says nothing about mode. The book does not weigh a project hypothesis above a book report; adviser candidates are application or records. §8.06 C1 also does not say that "reports of an outside book are unchecked". | Keep the agreement only for the negative half: a book report is not a project position, and a duplicate has no weight (§8.22 C1). Record "project thinking weighs most" as having no counterpart. Qualify the term as "weight (S0570)". Cite the right home for "outside book unchecked", or drop it. | 08.99 L242; THEORY-MAP L324; 08.00 L165 |
| W-02 | high | R | 8.150.2 L30 and C2: "three questions … that no document answers directly" | The source says only "no document **found** addressing them directly", and calls them "gaps to be confirmed in Phase D, not settled absences" (S0570 L111–114). The book's own reading contradicts it. Q1 is addressed by S0530, `140251-per-agent-projection-divergence-without-divergent-reality` (§8.144 L153, C3), which is S0570's own leading projection document (L79, L100). Q2 is addressed by S0564 L198–212, "absence from a projection has several meanings" (§8.148.2 L25). S0570's own matrix lists three positions on Q3 (L89). The draft treats a search miss as absence. | Restore "found" and "to be confirmed". Add that S0530 (§8.144 C3) and S0564 (§8.148) address Q1 and Q2, and that S0570 L89 records positions on Q3. | 08.00 L165 |
| W-03 | normal | N | C2: T-2, "Add an eighth epistemic state", mapped to "stores no epistemic state (§9.20 Th3)" | T-2 is about the *value vocabulary*: seven closed states, an eighth, four values, an 8-way UNKNOWN (S0570 L81, L126). Th3 is about *storing* derived values (§9.20 L92). | Map T-2 to the book's three-valued answers and g1's classes with U. Note that T9-15's candidate kind "examined, nothing found" is itself a T-2-type pressure. | — |
| W-04 | normal | N | C1 and 8.150.1 item 1: non-additive quantities, "agreed in direction with no single score" | Two claims are merged. No single score was already S0568's own position (L158–164, L976), and S0569 kept it (L31). S0569's distinct point is about types: countable additivity (L101–127). The plain-language line credits "no single score" to the critique. | Split the claim. (a) No single score: held by both sources, agreed (§8.126 C1). (b) Non-additivity: g1 is an existential rule and is not additive (one live refutation flips the class; §8.121 C2; §8.39 C1), so g1 is not a measure in S0569's sense. Agreement in form [Int]. | 08.99 L242; THEORY-MAP L324; 08.00 L165 |
| W-05 | normal | N | Title, C1, index and change log: "truth and knowledge not measurable" | The source says "not **automatically** measurable" (S0569 L816), so the quantifier was dropped. Separately, "the book defines no knowledge" (§8.137 C3) is silence, not a claim that knowledge cannot be measured. | Write "not automatically measurable", and agree "in direction: the book measures neither". | 08.99 L242; 08.00 L165; THEORY-MAP L324 |
| W-06 | normal | N | C1: refinement coherence has "no counterpart", via T10-11 | T10-11 is about input acceptance and versioning of covers for replay at a past cut, which is a time question (chapter_10/TODO L16; §9.20 L65). Refinement is a question about nested scopes. The relevant fact is that covers is an input relation and ω is whole-or-nothing (§9.13 L266): whether Q1 agrees across x₁ ⊂ x₂ depends on covers, which D neither guarantees nor breaks. The book also does not record that S0569's C is a *distance* (higher means less coherent), that "≈ 0" (L630) differs from "→ 0" (L914), or that the exception at L633 makes it defeasible. | Change to "in form through covers (an input); not decided by D". Keep T10-11 only for the past-cut variant. Note the defeasibility. | 08.00 L165 |
| W-07 | normal | R | C1: "projection" is a homonym | The book already records this homonym: §8.144 L46 (S0529's view against CON-0260) and §8.148 C3 ("Projection" a homonym). S0570 also flags the collision itself (L107–109, the CQRS read-model sense, which is close to CON-0260's). None of these is cited. | Cite §8.144 L46 and §8.148 C3 as earlier homes. Add S0570 L107–109 to 8.150.2 and to C1. | — |
| W-08 | normal | R | 8.150.5 L59: S0569's five primitives and five measurements tagged **application** | Wrong tag. "The next mathematical research phase", with a postpone list (S0569 L973–1028), is a research plan, and research plans are **records** (§8.128.3; C138 W-17). | Retag as record. | — |
| W-09 | normal | N | C1 roles: S0568's measure theory and S0569's revised framework tagged **application** to "the adviser's design candidates" | Wrong tag. The sources call them a research model and a vocabulary (S0568 L351–355, L838; S0569 L969). They design no product or estate component. By the replacement test they are a lens or notation, as §8.149 C2 tagged S0565's element and state (W-15; "a research model, not a schema"). | Retag as supporting/viewpoint. The mappings follow: supporting. | — |
| W-10 | normal | R | Completeness of 8.150.2, C1 and 8.150.5 | Missing items. S0569 rejects e ∈ 𝓕 and offers the tuple e = (p, a, c, t, E, D, R, σ) (L829–861), close to S0565's tuple, which the book mapped at §8.149 C2 (input to F13 and D-05). S0569's U_R and M_R (L995–1009) are missing. So are S0568's correctness statuses (L571–577) with "measurements sit on top of these semantics" (L579), which agrees in direction with the three-valued answers and with measures outside D. | Add one line each, with homes: §8.149 C2 and §9.20 Th1. | — |
| W-11 | normal | R | Lineage (8.150.2 L32 and the map row) | S0568–S0569 continue the S0565–S0567 line. S0568 L13 and L501 take up "your 'select correct information' idea", which is S0567's (§8.149 C3). S0568 L364, "We previously invented Flux", is S0565's flux (§8.149 L48). S0569's tuple is S0565's. The times run 18:08:28 → 18:10:38 → 18:17:19. A K9 score of 0.6% does not show this. | Add "one voice with S0565–S0567" in 8.150.2 and in THEORY-MAP L324. | THEORY-MAP L324 |
| W-12 | normal | N | C2: "confirming the estate's C-15 as its retraction question" | The name is right (S0570 L31). But C-15's question set has three sub-topics: retraction, projection and time (S0570 L93–101). | Restate it as "retraction/withdrawal representation, its question set spanning projection and time". §8.148.5 still stands. | 08.00 L165; THEORY-MAP L324 |
| W-13 | normal | — (admin) | WINDOW-NOTES and STAGE-EVENTS | WINDOW-NOTES L3 lists STAGE-TIMES.md as generated, but no such file exists in the folder. W10 is dated 15:09Z "before S0568 was opened", yet S0570's last close is at 15:10:05Z, which would mean 2,230 lines read and closed in about 1 minute. | Generate STAGE-TIMES.md, or correct the note. Reconcile the W10 time with the reading log. | — |

**Counts:** R = 5 (W-02, W-07, W-08, W-10, W-11); N = 7 (W-01, W-03, W-04, W-05, W-06, W-09, W-12); 1 administration (W-13). There are 2 role-tag findings (W-08, W-09). No finding is critical; two are high.

## 2. Verdicts per claim
| Claim | Verdict | Reason and scope |
|---|---|---|
| C1, homonym "projection" | VALIDATED | The homonym is right, but it restates earlier homes (W-07) |
| C1, non-additive quantities | PROVISIONAL | Two claims merged (W-04) |
| C1, not measurable | PROVISIONAL | The quantifier was dropped (W-05) |
| C1, refinement coherence: no counterpart | PROVISIONAL | Wrong home, and "no counterpart" is too strong (W-06) |
| C1, coverage gap and selection outside D | VALIDATED | Holds within §8.149 C2–C3 |
| C1, difference against contradiction | VALIDATED (in direction) | "Contested" is a same-item compatibility relation, so the agreement is in form for that axis |
| C2, weighting by mode | PROVISIONAL | Two senses of "weight"; one cited home does not say what is claimed (W-01) |
| C2, duplicates carry no weight | VALIDATED | §8.22 C1 |
| C2, namespace warning | VALIDATED | The C-15 statement is too narrow (W-12) |
| C2, three questions | PROVISIONAL | Fidelity, and the book's own reading answers two of them (W-02) |
| C2, T-2 ↔ Th3 | INVALID | Category error (W-03). T-3 ↔ §8.137 C3 holds. T-7 ↔ Rulebook §4 was not checked (the Rulebook is not on the allowed list) |

## 3. Coverage against my inventory
- **Covered:** S0568 items 1–5, 7, 9–11, 13, 15. S0569 items 1–5, 7–14, 17 and 19–21. S0570 items 1, 3–9, 12, 13.
- **Missing:**
  - S0568: item 12 (correctness statuses), item 14 (alignment's comparability conditions), item 16 (the quality vector and utility), item 17 (state against projection), item 18 (the spaces).
  - S0569: item 15 (domains), item 18 (the element tuple), which is W-10. Item 6 (density renamed) is in part in 8.150.5.
  - S0570: item 2 (the join at 20260823-1240) and item 10 (the projection collision), which is W-07.
- **Distorted:** S0570 item 11 (W-02); S0569 item 17 (W-05); S0570 item 4 (W-01).
- **Justifiably excluded:** notation lapses, conversion debris, S0570's undefined acronyms.
- **Source defects, not relied on:**
  - The prose at S0569 L609 reverses the restriction compared with its formula at L621–624.
  - The fence at S0569 L529 is malformed.
  - Coverage_A has no upper bound (c_A ≥ 0 only), so the gap can go negative, and λ(Q) may be ∞.
  - The hierarchy at S0569 L332–340 is mis-ordered, since a metric induces a topology.
  - S0570 L100 and L107 conflict on which document leads the projection count.
  - S0570's total of 141 was not updated after "+8" (L62).
- **R2, tier D, all 16 candidates judged:**
  - "weight", "coherence" and "measurable" need a qualifier (see W-01, W-06, W-05).
  - "retraction" and "unbounded" are source terms, reported as such.
  - "device" is a book term.
  - The other ten are ordinary words; no action.
- **Administration checks:**
  - W10 check: nothing listed as independent in fact constrains the draft. The draft reaches CON-0260, T10-11 and T9-15 as inputs, and T9-14 through §8.144 C3. With W-10 applied it would also reach F13 and D-05 as inputs.
  - §8.149 was cited as a draft and has since settled (L5); its C2–C3 agree with how they are cited.
  - Item 3 (ii), T9-26, D-05: none is relied on or contradicted.
  - CHECK-REPORT's numbers match WINDOW-NOTES. I re-ran R2 and got the same 16. I spot-checked about 40 line references in 8.150.2, C1, C2 and 8.150.5; all fall within the cited ranges.
  - The pilot's reconstruction subsection E-2 (8.150.2) contains no book homes.
  - Project-rule influence: none found.

## 4. Summary
§8.150 is reliable on its main point: the sources' "projection" is not the book's, and D holds no measure. It also correctly places coverage and selection outside D. The largest risks are in C2. "Weight" is used in two senses (W-01). The draft also takes S0570's search miss as an absence, although the book's own reading of S0530 and S0564 answers two of the three questions (W-02). C1 merges non-additivity with "no single score", drops the quantifier "automatically", and gives refinement coherence a home about time rather than about scope. Two role tags are wrong: a research plan is tagged as application, and a research model is tagged as a design candidate. The lineage to S0565–S0567 is missing. The title, the index row, change-log row 242 and THEORY-MAP L324 need to follow the corrections. No finding is critical, and none stops the consolidation.

## 5. Limits
- I did not open the Rulebook (it is not allowed), so the T-7 ↔ §4 mapping is unchecked.
- I did not open ROLE-CLASSIFICATION-PROPOSAL.md; I used the brief's statement of the criteria.
- I did not open START-TIMES.tsv (not allowed), so W-13 rests on STAGE-EVENTS and W10 alone.
- I did not run the quote check myself; I accept CHECK-REPORT's 14/14 as reported and spot-checked by hand.
- I read the cited homes only in the parts I needed: claim headings and bodies.

## 6. Files opened
Opened with the Read tool, cat or sed:
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C156-S0568-S0570/BRIEF-W-STEP2.md`
- `…/review/C156-S0568-S0570/COPY-LIST-STEP2.txt`
- `…/review/C156-S0568-S0570/STEP1-INVENTORY.md` (L1–30)
- `…/review/C156-S0568-S0570/W10-DEPENDENCY.md`
- `…/review/C156-S0568-S0570/WINDOW-NOTES.md`
- `…/review/C156-S0568-S0570/STAGE-EVENTS.tsv`
- `…/review/C156-S0568-S0570/CHECK-REPORT.md`
- `…/review/C156-S0568-S0570/STAGE-TIMES.md`: attempted; the file does not exist
- `…/06-theory/manuscript/chapter_08/08.150-projection-as-measure-….md` (whole)
- Partial reads by sed: §8.42 L76–87; §8.06 L32–40; §8.22 L41–52; §8.40 L35–50; §8.89 L54–58; §8.121 L77–96; §8.137 L97–115; §8.149 L41–62

Searched with grep only, no wider read:
- `06-theory/CONCEPT-REGISTER.tsv`, `06-theory/THEORY-MAP.md`
- chapter_08: 08.144, 08.42, 08.06, 08.22, 08.40, 08.89, 08.126, 08.121, 08.137, 08.131, 08.149, 08.148, 08.00-index, 08.99-change-log
- chapter_09: 09.20, 09.13, TODO.md; chapter_10: TODO.md

The step-1 brief, REVIEWER-INSTRUCTIONS, WORKING-INSTRUCTIONS-IN-FORCE and the three sources were read in step 1 and not reopened.

## 7. Commands and searches run
1. `cat -n` on W10-DEPENDENCY.md, WINDOW-NOTES.md, STAGE-EVENTS.tsv and STAGE-TIMES.md (the last failed: no such file).
2. `cat -n CHECK-REPORT.md`.
3. `grep` CONCEPT-REGISTER.tsv for CON-0260; `grep` THEORY-MAP.md for T10-11, T9-15, 8.150 and C156.
4. `grep` 08.144 for claim headings, "projection" and K5.
5. `grep` for claim headings in 08.42, 08.06, 08.22, 08.40 and 08.89.
6. `sed` line ranges of 08.42, 08.06, 08.22, 08.40 and 08.89.
7. `grep` for claim headings in 08.126, 08.121, 08.137, 08.131 and 08.149.
8. `sed` 08.121 L77–96 and 08.137 L97–115.
9. `wc`, `sed` and `grep -i` for coverage, select and precision in 08.149.
10. `grep` 08.148 for C-15 and section headings.
11. `grep` 09.20 for Th1 and Th3; `grep` chapter_10/TODO.md for T10-11; `grep` chapter_09/TODO.md for T9-15.
12. `grep` 08.149 for its Status line; `grep -i` 09.13 for restrict, nested and narrower scope; `grep` 08.00-index and 08.99-change-log for 8.150 and 8.149.
13. Copied the files in COPY-LIST-STEP2.txt one by one, by the brief's loop, to `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c156w`. Read the head of `inbound_citations.py` on the copy.
14. On the scratch copy: `python3 -I inbound_citations.py --root <scratch> "§8.150 C1" "§8.150 C2"`, output in `…/scratchpad/c156w/c156-w-r3.txt`. Then `python3 -I undefined_terms.py --no-corpus --scope 08.150 --root <scratch>` (exit 0), output in `…/scratchpad/c156w/c156-w-r2.txt`.

I used no wildcards, no recursive searches and no git commands. I edited nothing in the repository and sent nothing to an outside service.
