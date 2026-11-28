C124 REVIEW REPORT

**Context disclosure (K10).** My starting context held: the harness system prompt with the user's global and project CLAUDE.md files, a git-status snapshot listing recent commit subjects (among them "C123 settled — §8.117 v2 …" and "C124 W step-1 brief"), the agent role prompt, and the coordinator's messages. I used none of it beyond the briefs and the files they allow. Independence here is process independence, not personal independence. I re-read my saved inventory (`STEP1-INVENTORY.md`) first.

**Window:** S0446 → §8.118 (draft). There is no critical finding. Three findings are high: W-01 to W-03.

## Findings

| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | §8.118.1 item 1 (L25): "it has not decided whether a recorded act **must** carry its warrant" | T9-20 decided this: no guard, c2 kept (THEORY-MAP L489; §9.18 L221; §8.106 C2 L50). C1's own Int (L39) says the same. Only the **display** fork is open. | Write: "A guard requiring an adoption to cite its warrant was decided against (T9-20). Whether the record *shows* a warrant, as a field or a display class, is open." | C1: 0 claim citations; section-only: 08.99 L170–171 and 08.119 L5 |
| W-02 | high | N | C2 Int (L53): "g1 shows 'not attested' when no support is live"; INCONCLUSIVE and NOT_IDENTIFIABLE "have no class" | Under g1, "not attested" holds only if ref = F **and** sup = F (§9.18 L70; the g1 rule, §9.18.5). No live support with a live refutation gives *refuted*; with ref = U it gives U. The draft misses the main divergence: S0446's INSUFFICIENT_EVIDENCE (some support, not enough) shows as g1 **"supported"**. INCONCLUSIVE is not defined in S0446; its nearest counterparts are *contested* or U. | Restate the g1 condition. State the divergence: support that S0446 calls insufficient is "supported" under g1, which ties to the convergence point. Mark INCONCLUSIVE's mapping as Int, with contested/U as the rival. | C2: 0; same section-only lines |
| W-03 | high | N | C1: the Assumption object sits only on the warrant fork | S0446's Assumption carries **scope** and consequence_if_false (L179–189); the draft's quotation drops "scope". Read that way, an assumption is one of the claim's further conditions. That is §8.112 C1: model assumptions have no field, a boundary question tested by P-field (§9.22.6, D-05). §8.115.3 also has S0437's "dependencies and assumptions have no field". | Split the object into two readings. (a) A premise of the producer's step: the warrant fork (§8.112 C2). (b) A condition on the claim: the P-field boundary question (§8.112 C1; §8.115.3). Mark S0446 as one voice on both. | C1 as above |
| W-04 | normal | N | C3: "agreement" with "a gate establishes only its proposition" | Read as written, the invariant implies the gate does establish its proposition. The book's own home, §8.101 C6, is a suite that passed without establishing its designed proposition (the trivial case). §8.06 C2 is the shared-blindness case. Under deductive closure a gate also establishes whatever follows from its proposition. | Write "*at most* its designed proposition and what follows from it, and only if the gate is sound and is exercised beyond the trivial case". Add §8.06 C6 (a check produces evidence, never standing), the closest settled home for L899–934 and L1207. | C3: 0 |
| W-05 | normal | N | §8.118.3 L75, the causal gate (BLOCK / DOWNGRADE) | The draft does not say who decides (step 1, C6). §8.06 C6 answers it: a blocking check becomes a gate condition, and only an act can set one up. A DOWNGRADE rewrites content; in D that is a new entry or item, not an edit. The source's "deterministic" rule (L766) needs the judgement L1293–1305 says cannot be removed. Trivial case: a gate that refuses everything satisfies "no inference without an explicit basis". S0446 gives no must-do; the book's must-do is Req (Q4 answers). | Add §8.06 C6, the no-edit point, the tension in the source, and the trivial case. *If the no-edit point is cited as law 6, it touches an A_T member (§9.23), so the W10 record must be redone.* | — |
| W-06 | normal | N | C1: "models are instruments" agrees with §1.2 and §8.89 C4 | The draft's own homonym line says S0446's "authority" (L1127) is epistemic, not Q3's. In that sense the home is §8.89 C4 (and §8.06 C6). §1.2 applies only if the word is read as standing. | Keep the two levels apart, as §8.115 C2 does. | C1 |
| W-07 | normal | N | C1 (L40): the book "marks every result Ded, Int or a model" | "Every" is unsupported. The book's grounds labels are Act, Src, Int, Ded, Hyp and Ext (§9.10 L23). The closer analogue to a ledger with statuses is §9.22.6/§9.22 L58: A_T is held as premises, and origin is "a premise, not decided". | Drop "every". Cite the label set. Use the origin premise's status as the parallel to UNTESTED. | C1 |
| W-08 | normal | R | §8.118.5 answer: "Q4's grade is the Principal's to decide (U2)" | The Principal has decided it: Q4's grade is g1's class (U2; §9.18 L82; §10.2 L114). §8.111.5 was restated to say this (W-01). | Write: "Q4's grade is g1's class (U2). A graded strength would be a new version g, which is the Principal's." | — |
| W-09 | normal | R | §8.118.1 item 2: "one live support as enough" | The condition "no refutation possibly live" is left out (§9.18 L68). This is the same defect as §8.111 W-04. | Add the condition. | — |
| W-10 | normal | N | Status vocabularies and strength scales are not covered | S0446 has six or more vocabularies that do not line up (L234–239, L307–318, L977–980, L1170; NOT_IDENTIFIABLE against NOT_IDENTIFIED; REFUTED missing from L1170). Its two scales (L1000–1005 against L1016–1024) do not align, and "promotion" assumes an order. Precedent for recording this: §8.111.3 L49 (W-17) and §8.115.3 (drift). | Add a line to §8.118.3: "the status vocabularies · record · G7's F13 mapping, open (§9.18 L82); T0-07; drift within S0446 (Obs)". | — |
| W-11 | normal | N | L482: claim status "calculated from the structure of the argument" is not addressed | g1 reads polarity, liveness, purpose and version only (§9.18 L55–60; §9.18.5). It never reads argument structure. C1 maps L1207 to g1 without stating this divergence. | State the divergence in C1 or C2. | C1/C2 |
| W-12 | normal | R | §8.118.4: L1285–1333 "restates S0443's line: human authority …" | Distorted. L1293–1305 concerns **judgement** in framing an inference and reading its result, not the authority to confer standing. L1289 is S0446's own paraphrase of S0443 (S0443 L1199: "rather than treating AI as an autonomous replacement for human judgment"). The nearer home is §8.112 C2: evidence in context as the producer's judgement. | Remap to §8.112 C2. Keep §8.117 C2 only for the human-review lines (L1184–1190). | — |
| W-13 | normal | N | Lineage: "the adviser's line of S0440–S0443" | S0442 is a governance record (allowed list L1731, under `docs/knowledgeos/reviews/`), not an adviser reply. S0446 depends **explicitly** on S0443 (L1–3, L1287) and S0441 (L772). L770–809 ("retrieved evidence does not automatically justify the inference") restates §8.117 C1 and is not in the coverage. | Write "S0440, S0441, S0443" and name the explicit dependence. Add L770–809 → §8.117 C1 to the coverage. | — |
| W-14 | normal | R | Index row 8.118 (08.00-index L133) and the header status | The row says "independent … of C123's pending review"; the header says C123 settled during drafting. Both still say "draft, before W's step 1". | Update the index row and the status. | the index row itself |
| W-15 | normal | R | Wrong home pointers in §8.118.3 | L70 cites "§8.115 C2's knower–cognition–known split", which is in §8.115.3 (L69). L76 cites "`about` (§9.10 L73)": `about` is §9.18 L111, and §9.10 L73 is Q4's "k's evidence entries". | Correct both pointers. | — |
| W-16 | normal | N (role) | C1's role split | The "models are instruments" mapping and the L1207 → g1 mapping are mappings of principles, not of one design candidate. By W8's criteria (object, then replacement) they are supporting/viewpoint, not application. | Tag them separately. | C1 |
| W-17 | normal | N (role) | C2's role: "mapping, supporting/viewpoint" | C2 maps S0446's RivalExplanation, ladder and governance, which are design-candidate objects, the way C1 maps Inference and Assumption (tagged application). The same criterion gives different tags. | Object mappings → application. The §8.31 C2 restatement and the g1 comparison → supporting/viewpoint. | C2 |
| W-18 | normal | N (role) | §8.118.3 L77: association/causation tagged "supporting/lens" | This is a distinction, not a named lens. | Retag supporting/viewpoint. | — |

**Counts:**
- 18 findings: 5 R (W-08, W-09, W-12, W-14, W-15) and 13 N.
- 3 role-tag findings (W-16, W-17, W-18).
- 0 critical, 3 high.

## Verdicts

- **C1: PROVISIONAL.** The mapping of the Inference object onto the warrant fork, and its non-adoption by T9-20, hold within D. The plain-language status is wrong (W-01). The Assumption object needs its second home (W-03), and W-06, W-07 and W-11 still apply.
- **C2: PROVISIONAL.** Convergence against §9.18 L68, §9.18.2 and §9.18.5 (iv), and rival explanations against §8.88 C2 (iii), §8.111 C1 and §9.18 L133 / T9-24, are correct. One Int sentence is INVALID as stated (W-02). W-08, W-09 and W-10 apply.
- **C3: PROVISIONAL.** It becomes VALIDATED within its scope once restated as "at most" with §8.06 C6 added (W-04).
- **§8.118.3: PROVISIONAL** (W-05, W-15, W-18).
- "Not a new concept" is correct for all three claims.
- Nothing is presented as decided that is the Principal's. The opposite slip, a decided ruling shown as still open, occurs in W-01 and W-08.
- The record of independence from the AoT-reading question holds as drafted. See the caveat in W-05.

## Coverage against my step-1 inventory

- **COVERED:** items 1, 2, 10, 12, 15; item 13 (except the L443–454 typology); item 14's citation role.
- **Covered in part / DISTORTED:** item 4 (W-04), item 5 (W-02), item 6 (W-03), item 11 (W-12).
- **MISSING:**
  - the six vocabularies and the two scales (W-10);
  - the "deterministic" gate against judgement, who decides BLOCK/DOWNGRADE, and the trivial gate (W-05);
  - L482 (W-11);
  - the RAG restatement and the series dependence (W-13).
- **JUSTIFIABLY EXCLUDED:** the five pipelines (an inconsistency inside the source, with no loss of theory).

**R2:** 19 tier-D candidates in scope, judged one by one. All are plain words or S0446's own terms used in quotation ("inferential", "convergent", "explanation"). None needs a definition. "human-judgement" (L82) falls within W-12.

## Summary

§8.118 maps S0446 soundly onto settled results. It adds no new concept and it marks one voice correctly. There are three high defects. The plain-language C1 reopens a decided guard (W-01). C2 misstates g1's "not attested" condition and so misses the sharpest divergence: support S0446 calls insufficient shows as "supported" under g1 (W-02). The Assumption object loses its P-field home (W-03). C3's agreement needs "at most" and §8.06 C6. Coverage misses S0446's status-vocabulary drift and the question of who decides at its gates, both of which have settled homes. The role tags are not applied uniformly between C1 and C2.

## Limits

- I did not reopen S0446. Its quotes were checked against my step-1 reads in this session.
- I opened S0443 only by its head and two targeted greps. S0437, S0438 and S0441 were not opened; their content was read only as the book reports it.
- §8.119 appeared in the R3 output (L5) and is in the copy list. I did not open it and did not rely on it.
- The R3 tool finds explicit citations only.

## Appendix

- Homonyms not recorded:
  - S0446's "Observation" (an object) against O2's "an observation" (the content of an evidence entry, §9.18 L91);
  - "confidence" (L113), see §8.31's title;
  - "gate" against the book's guard (T9-20).
- Fitting against validation (L848–872) and CausalIdentificationAssessment (L938–981) are not cited. Both belong under C3 and under the line at L75.

## Files opened
1. …/06-theory/manuscript/review/C124-S0446/BRIEF-W-STEP2.md; STEP1-INVENTORY.md; STEP8-AND-CHECKS.md; STAGE-TIMES.md; COPY-LIST-STEP2.txt (`wc`, `cat`, `grep`)
2. …/06-theory/manuscript/chapter_08/08.118-….md (whole); 08.00-index.md (grep); 08.111-….md (whole)
3. chapter_09: 09.18-evidence-in-the-record.md (`sed` L47–54, L55–140, L141–212; grep); 09.22-….md (grep; `sed` L154–171); 09.23-the-independence-of-a-t.md (grep; `awk` §9.23.6); 09.13-the-evaluator.md (grep); 09.10-required-capabilities.md (`sed` L73; grep); 09.99-change-log.md (grep, one hit)
4. chapter_08: 08.106, 08.113, 08.112, 08.115 (grep; `sed` L41–50, L59–72), 08.31, 08.89, 08.06 (`sed` L80–86), 08.98 (`sed` L42–50), 08.101 (`sed` L89–100), 08.110, 08.88 (grep)
5. chapter_01/01.02-authority-is-two-things-provenance.md (head 1500 bytes); chapter_10/10.02-bounded-contexts.md (grep)
6. 06-theory/THEORY-MAP.md, CONCEPT-REGISTER.tsv, SUMMARIES/THEMES.md (grep)
7. …/corpus-access/CORPUS-ALLOWED.tsv (grep for S0440–S0443)
8. S0443 `docs/knowledgeos/brainstorming/kernel/20260824-025232-human-ai-collaboration-layer-outside-the-kernel.md` (`wc`, `head -12`, two greps)
9. Scratch copies of tmp/tools/inbound_citations.py and mechanical_checks.py (`sed` of their headers); undefined_terms.py (grep for argv only; not probed)
10. My own persisted command output (harness tool-results file, outside the repository)

## Commands and searches run
- `wc -l` on the four review files; `cat` of COPY-LIST-STEP2.txt
- Copy loop over COPY-LIST-STEP2.txt to scratch `c124w/` (282 files, each by its own path)
- Targeted `grep`/`sed`/`awk` on the named files above (index rows; §9.18 L59/68/73/82/85/111/133; C-headings; "warrant", "T9-24", "joint", "D-05", "P-field", "knower", "R2a", "about", "authority", "human judgment")
- `python3 -I undefined_terms.py --root <scratch> --no-corpus --scope 08.118` → `c124-w-r2.txt`
- `python3 -I mechanical_checks.py --root <scratch> --files <08.118>` → `c124-w-mech.txt`: 62 references resolved, 0 unresolved, 0 duplicates
- `python3 -I inbound_citations.py --root <scratch> "§8.118 C1" "§8.118 C2" "§8.118 C3"` → `c124-w-r3.txt`
- No globs, recursive searches, directory listings or git commands. Nothing edited. No access deviations.
