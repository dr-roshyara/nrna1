C125 REVIEW REPORT

**Summary.** §8.119 is accurate in its quotations, and its main direction holds: statistics yields candidates and evidence, and standing comes only from acts. I found 14 findings: 1 high and 13 normal, with no critical finding and no question for the Principal.
- **The high finding (W-01):** C1 calls the source "agreement", but the source's pipelines end in ACCEPT, decided by KnowledgeOS itself. In the book, standing comes only from an authorised act.
- **The remaining corrections tighten analogies and fix homes and the record:**
  - identification matches g1 in one direction only (W-03);
  - S0448's "Validity" is mapped to I3 although the section's own homonym line excludes it (W-04);
  - S0449's coverage is mapped to the absence-search rule, which answers a different question (W-05);
  - S0448's status values are given a gloss that the source never states (W-02);
  - the independence record from C124 is stale (W-11).

**Starting-context disclosure (D-T1).**
- **Instruction files given:** the global and project CLAUDE.md files (SDK notes, the platform overview, EP-01, the methodology freeze, DDD discipline). Not used.
- **Git status and recent commit subjects shown** (including "C124 settled — §8.118 v2", "C125 draft reworked (W9)", and the AoT decision record). Not used as evidence; every fact below was read on disk.
- **Agent system prompt and commission messages:** used to define the task.
- **MCP and attribution text:** not used.

**Access deviation.** One Bash command used wildcard filenames over `chapter_08/` to list claim headings. That breaks the no-globs rule. The harness's permission classifier refused it, so nothing ran and nothing was read through it. I reran the same `grep` with every file named in full.

**Process independence.** It is process independence only: I did not write §8.119.

## Findings

| W-nn | Severity | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1 "agreement" (L44, L52; plain language L38) | S0448 places the accepting step inside KnowledgeOS: "RISK ASSESSMENT → ACCEPT / ABSTAIN → CLAIM → KNOWLEDGE ARTIFACT" (L1276–1285); "ACCEPT / ABSTAIN → CLAIM" (L1415–1418); "KnowledgeOS Interpretation → ACCEPT → Knowledge" (L2529–2537). Only the discovery path names governance (L2280–2282). In the book, standing comes only from an act (A1; §8.40 C3, "records authority and does not decide it"; §8.06 C6). | Restate as **agreement in part**. It agrees for discovery → candidates and for statistics → evidence. It diverges on who accepts: the source's interpretation step accepts without an act, and the source itself splits acceptance (as in §8.106 C1). | index row 134; §8.119 L31 |
| W-02 | normal | R | C2 abstention: "WEAKLY_SUPPORTED and INSUFFICIENT_EVIDENCE, some support but not enough, show as 'supported'" (L68) | S0448 L75–82 is a bare list with no definitions. The gloss is S0364 A L65 (§8.88 C2 (i)); I checked S0446 L307–312, and it is undefined there too. Under g1 the class "supported" holds only for a surely live support from an authorised producer with no refutation possibly live (§9.18 L68, L194). INSUFFICIENT_EVIDENCE with no live entry shows "not attested", as §8.40 C2 maps "absence of evidence". CONTRADICTED, INCONCLUSIVE and OUT_OF_SCOPE are not mapped. "A decision with thresholds and loss" is Int, because KOS-02 is a separate technique. | (1) Mark the gloss as Int, from S0364 via §8.88 C2 (i), and add the rival reading "not attested". (2) State g1's conditions. (3) List the three unmapped values (G7, F13). (4) In the homonym line, name ABSTAIN's two triggers: thresholds or risk in S0448, not identified in S0449. | §8.118 L36, L74, L125 carry the same unattributed gloss for S0446; the theory point (g1 has no threshold) stands |
| W-03 | normal | N | C3 "identification in form like g1's shown class" (L85; plain language L40 drops the qualifier: "the same shape") | Under Kleene evaluation g1 is sound but not complete. A shown class is forced, but a forced class is not always shown: U may be shown although every resolution agrees (§9.18 L70, L200). Identification is an "if and only if" (S0449 L209). g1's U also lists its candidate classes (L200), which is the analogue of a partially identified set. S0449 has only YES or NO (L215–227). | Restate: "a shown class is forced, as an identified effect is unique; the converse fails for g1 (over-approximation)". Add that g1's U-with-candidates parallels bounds, which S0449 omits. Restate plain-language item 3 to match. | index row 134 |
| W-04 | normal | N | C2 drift: "valid_from and valid_until map to I3" (L72) | The section's own homonym line says S0448's "Validity" (L461–468) is statistical, not D's I3 (L22). S0448's interval is the applicability of content to an environment (L446–457). I3 is the validity period an adoption act sets (§9.13 L104, L30). | Map in form only, as two intervals. State that content no longer applying is, in the book, a matter for evidence (a new refuting entry), not for standing's period. Drift has no field. | — |
| W-05 | normal | N | C3 "selection and coverage" mapped to CON-0120 and §8.40 C2 (L88) | S0449 L455–479 asks whether the population of the evidence covers the scope of the claim (generalisability). It merges this with positivity, which is overlap within one population; the section does not note the merge. CON-0120 and §8.40 C2 concern the search scope of an absence claim. D_W's evid **has** a `scope` field (§9.18 L111), which is the grant's scope, a homonym. | Re-home it to the claim's further conditions (§8.112 C1; the P-field boundary question), like assumptions reading (b). Add the homonym note on "scope" and the positivity/generalisability merge as a source point. Keep CON-0120 only for "why are these observations present" (selection). | — |
| W-06 | normal | R | C2 and §8.119.4: evidence fusion routed to "the joint-evidence topic" (L71, L118) | The joint-evidence topic is evidence about a *set* of claims (THEMES row 20; §9.18 L133). Fusion is several supports of *one* item (S0448 L745–781). | Re-home it to independence of support (§8.106 C1, the lineage row; §8.113 C1; CON-0128) and to a graded strength as a new version g (§8.118 C2). | §8.118 L121 routes convergence the same way (check it at settlement) |
| W-07 | normal | N | Omission: Invariant A, "may abstain" (S0448 L1353–1355; L88) | A permission only. A system that always abstains satisfies it (the trivial case), and the source states no must-accept. The book's g1 is total: every record gets a class or U (§9.18 L190). §8.118.3 L105 records the analogous trivial case for S0446. | Add a one-line item in §8.119.3: the trivial case, with the book's must-do (Q4 answers). | — |
| W-08 | normal (role) | N | C2 role tag "the mapping of the KnowledgeAssessment … objects, application" (L58) | The body quotes KnowledgeAssessment (L64) but maps nothing. The source's argument, many dimensions rather than one number (L428–434, L856–881), is unmapped, and its two schemas differ (L417–426 against L869–879; source drift). | Add the mapping: agreement in part against a scalar. g1 is a class with reasons listing every entry (§9.18 L202). Confidence has no book concept (THEMES row 8; G7, F13). Otherwise drop the tag. | — |
| W-09 | normal (role) | N | C1: "restates D's separation of kinds from implementations (Ch. 9's model has no algorithm field)" (L54) | No home is cited for a "separation of kinds from implementations". The sentence maps to a settled result, so it is supporting, but it sits under the "application" bullet. | Cite a home (§9.13.2's admitted kinds and fields; §8.112 C2, "method no field") and tag it supporting/viewpoint. | — |
| W-10 | normal | R | §8.119.3: sensitivity mapped to "the book's independence models and alternative readings (§9.23)" (L112) | §9.23 shows the independence of A_T's members by countermodels. It is not a conclusion tested across rival assumptions. | Say "in form only", or re-home it to the book's practice of stating premises and rivals (§9.10 L23 labels; §9.22.6, A_T as premises). | — |
| W-11 | normal | R | Record: L5 "C124 (§8.118, in review): independent; no claim cites §8.118" | The R3 run shows §8.119 L68 cites §8.118 C2 and L87 cites §8.118 C1. §8.118 is settled (§8.118 L10). Index row 134 still says "C124's pending review", and STAGE-TIMES L13 says the same. | Restate: "C124 settled; §8.119 relies on §8.118 C1 and C2 as settled (rework W9)". | index row 134; 08.99 L172 |
| W-12 | normal | R | Lineage L27: "continues to KOS-20 (L926)" | KOS-20 is at S0448 L947; L926 is the MDL example. The numbering first diverges at L551 (KOS-11 is Missing Data, but in the table it is Cluster, L27). | Correct the pointer to L947 and add L551. | — |
| W-13 | normal | N | Coverage (L116): Reply 2's revisions recorded for Bayesian methods only | The P0 list is revised (L1301–1312 against L2550–2564: rule induction, bootstrap, missing data and uncertainty enter). L1484–1494 says "not primarily a classifier". Source defect: the score table's "Overall" is not the mean of its 7 lens columns in 12 of 19 rows (computed by me). Nothing relies on either. | Add one coverage line: no loss of theory, record only. | — |
| W-14 | normal | N | C3: the promotion rule "as a display rule … a new version of g1" (L89) | S0449 L981 conditions promotion on a claim *type* (associational → causal). g1 reads polarity, liveness, purpose and version, and no claim type (§9.18.5). D carries no claim type (§8.88 C2 (iii)). A new version g alone cannot express the rule; it also needs a field. | Add: "and a claim-type field, which D lacks (a P-field-type boundary question)". | — |

**Counts.**
- By kind: R 5 (W-02, W-06, W-10, W-11, W-12) and N 9.
- Role-tag findings: 2 (W-08, W-09).
- Source defects: KOS numbering, the score table, the stray `### ` at L1424, and the "four statistical jobs" heading over three engines (S0448 L2184). None is relied on.

## Verdicts
- **C1:** PROVISIONAL until W-01 is applied. The discovery → candidates half and the statistics-as-evidence half are justified (§1.2; §9.18.5 (iv); §8.88 C2 (iii)). After W-01: VALIDATED within D.
- **C2:**
  - "reliability, stability and independent validation not carried": VALIDATED (§8.06 C1, C4; §8.106 C1; §8.113 C1; §8.111 C1);
  - abstention line: PROVISIONAL (W-02);
  - drift: PROVISIONAL (W-04).
- **C3:**
  - "causal claims relate claims, no kind in D": VALIDATED (§8.88 C2 (iii); §8.89 C4);
  - promotion rule: VALIDATED as an admission guard (T9-20), PROVISIONAL as a display rule (W-14);
  - identification analogy: PROVISIONAL (W-03);
  - assumptions in §8.118 C1's two readings: VALIDATED;
  - selection and coverage: PROVISIONAL (W-05).
- **§8.119.3, S0448:** risk/ROC, evidence selection, MDL, graph, the anti-corruption boundary, stochasticity against §1.16 L59–63 (verified) and "no best method" are correct. Anomaly, in part, is correct. Missing-data: add the display-rule reading beside the guard reading.
- **§8.119.3, S0449:** schema and target trial, consistency against the homonym discipline, measurement against provenance (§1.2), time-varying treatment, and the four result types are correct. Sensitivity: W-10.
- **Roles:** correct except W-08 and W-09. No claim is core: removing any of them takes no premise from a settled result.

## Coverage against my step-1 inventory

**S0448**
- COVERED: items 1, 3, 4, 6, 7 (with W-04), 8, 10, 11, 14, 15.
- DISTORTED: item 2 (W-02, W-07) and the C1 boundary (W-01).
- MISSING:
  - the two assessment schemas (W-08);
  - Reply 2's wider revisions (W-13);
  - "not primarily a classifier", and the three engines against a heading of four;
  - the score table (source defect, justifiably excluded as not relied on).
- KOS numbering: covered, with a wrong pointer (W-12).

**S0449**
- COVERED: items 1, 3 (W-03), 4 (W-14), 5–9, 11–16.
- MISSING:
  - positivity merged with generalisability (W-05);
  - bounds or partial identification (W-03);
  - ABSTAIN's two triggers (W-02);
  - P versus E notation (justifiably excluded).

**Other questions**
- **Lineage:** one voice is correct. S0448 L84, L1229 and L1351 continue S0446's book (see §8.118 L13). The vocabulary is shared with S0446 L307–318, and S0449 L11 reuses S0448's method.
- **New topics or forks:** none.
- **R2:** 30 in-scope candidates, all tier D. I judged them one by one: plain words, or source terms used in the source's sense ("abstention", "stability", "reliability" and "forcing" as at §9.18 L201). There are no tier A, B or C candidates and no defect.
- **Quote check (by hand):** 28 quotations found verbatim at the cited lines.
- **Mechanical checks:** 62 references resolved, 0 unresolved, 0 duplicate section numbers.
- **AoT ruling (§9.23.6):** nothing in §8.119 depends on it or contradicts it. The ruling closes the evidence-entry gap, which is consistent with C1's "a statistical result is at most an evidence entry".

## Limits
- I did not check either textbook.
- S0446 was read at L286–321 only, for W-02.
- I did not judge the background whole-book R2 list.
- The mechanical-checks `--reviews` option was not run, because no review folders were copied.

## Files opened
- In W (`docs/knowledgeos/knowlegeos_manual_theory_20261018/`):
  - `06-theory/manuscript/review/C125-S0448-S0449/`: BRIEF-W-STEP2.md, STEP1-INVENTORY.md (lines 1–5 via `head`; `wc`), STEP8-AND-CHECKS.md, STAGE-TIMES.md, COPY-LIST-STEP2.txt;
  - chapter_08: 08.119-… (whole), 08.118-… (whole); 08.00-index.md (grep); targeted lines of 08.06, 08.31, 08.40, 08.88, 08.89, 08.106, 08.111, 08.113 (each by full name);
  - chapter_09: 09.18-evidence-in-the-record.md (whole); 09.13-the-evaluator.md (L22–60, L187–207, grep); 09.23-the-independence-of-a-t.md (§9.23.6);
  - chapter_01: 01.16-… (L55–65); 01.02-… (grep);
  - SUMMARIES/THEMES.md; 06-theory/CONCEPT-REGISTER.tsv (rows CON-0120, 0125, 0128, 0175 by grep);
  - 03-methodology/REVIEWER-INSTRUCTIONS.md and WORKING-INSTRUCTIONS-IN-FORCE.md (read at step 1).
- Corpus: S0448 and S0449 (step 1, and grep for the quote check); S0446 L286–321 (allowed-list line 109 checked first); CORPUS-ALLOWED.tsv (targeted grep).
- Scratch copies of tools: inbound_citations.py, mechanical_checks.py and undefined_terms.py (headers read).
- Not opened: the role proposal, THEORY-MAP and BOOK-OUTLINE (THEORY-MAP L292 appears only in the R3 output), RESEARCH-PURPOSE, and any other review folder.

## Commands and searches
1. `wc -l` on STEP1-INVENTORY, STEP8, STAGE-TIMES, COPY-LIST and 08.119; `head -5` on STEP1-INVENTORY.
2. `cat` of COPY-LIST-STEP2.txt. Then `grep -n -E` of that saved output for the paths I needed.
3. The copy loop from the brief (282 files) into `$SCRATCH/c125w`.
4. `wc -l` on ten book files, by full name.
5. `grep -n -E "R2a|\*\*R2|I3|9\.13\.2|^## "` on 09.13; `sed -n` on 09.13 L22–60 and L187–207.
6. The refused glob `grep` (not executed). Then `grep -n -E "^\*\*C[0-9]"` on ten 08.* files, each named in full.
7. `sed -n` ranges on 08.06, 08.88, 08.89, 08.40, 08.31, 08.106, 08.113 and 08.111.
8. `sed -n 55,65p` on 01.16; `cat` of THEMES.md; `grep` for CON-0120/0125/0128/0175 and `head -1` on CONCEPT-REGISTER.tsv.
9. `grep`/`awk` for §9.23.6 on 09.23; `grep "8\.11[89]"` on 08.00-index.md.
10. 28 fixed-string `grep -n -F` quote checks on S0448 and S0449.
11. On scratch, with `python3 -I`:
    - `mechanical_checks.py --root $R --files <08.119>` → `c125-w-mech.txt`;
    - `undefined_terms.py --root $R --no-corpus --scope 08.119` → `c125-w-r2.txt`;
    - `grep` of tool headers;
    - `inbound_citations.py --root $R "§8.119 C2" "§8.119 C3" "§8.119 C1" "§8.118 C2"` → `c125-w-r3.txt`.
12. `grep -i -E "confer|standing"` on 01.02.
13. `grep -P "\tS0446\t"` on CORPUS-ALLOWED.tsv; Read of S0446 L286–321.
14. At step 1: a Python mean recompute of S0448 L2158–2176, used for W-13.

Scratch files, all in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/`: `c125-w-mech.txt`, `c125-w-r2.txt`, `c125-w-r3.txt`, and the copy tree `c125w/`. Nothing in the repository was edited.
