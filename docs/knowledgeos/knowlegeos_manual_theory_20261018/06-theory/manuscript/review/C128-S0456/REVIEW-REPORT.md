C128 REVIEW REPORT

Window reviewer W (Opus); transition review, step 2, on §8.122 (draft) and its index row. I re-read my saved step-1 inventory (`STEP1-INVENTORY.md`) first. Independence here means process independence (my step 1 was blind), not personal independence.

## 0. Starting context (D-T1)

| Item | Used? |
|---|---|
| Agent system prompt (independent reviewer, read-only) | Yes: the frame for the review. |
| User `~/.claude/CLAUDE.md`; project `CLAUDE.md`; `.claude/CLAUDE.md` (EP-01, DDD discipline, methodology freeze) | No. Nothing below relies on them. |
| Git status snapshot and five recent commit subjects (one names "C128 draft — §8.122 (S0456)", another "§8.121 v2") | No, beyond knowing which section was under review. |
| MCP server instructions; commit-attribution reminder | No |
| The coordinator's message pointing to BRIEF-W-STEP2 | Yes: the commission. |
| BRIEF-W-STEP2, REVIEWER-INSTRUCTIONS, WORKING-INSTRUCTIONS-IN-FORCE, ROLE-CLASSIFICATION-PROPOSAL | Yes: binding instructions throughout. |

## 1. Findings

No critical findings. Three high, twelve normal.

| W-nn | Severity | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1 "Retention and traceability: agreement" (draft L45), applied to S0456 L251–274 | The settled agreement in §8.121 C2 covers **g1's class** only: "answering S0454's L287 for g1", narrowed at review W-03 (08.121 L90). S0456's object is different: a **producer's pattern**, with supporting and excluded observations, method, scope and confidence (L240–270). D has no link from such content to the observation entries it summarises. Derivation links between items are not admitted (§8.35 C3, 08.35 L70), and evid's cited bases are the producer's grant (§9.18 L111). So the losses at L182–190 do arise for a recorded pattern. | Split C1. (a) The class is traceable: agreement, as §8.121 C2. (b) A recorded aggregate's traceability to its observations has no field in D: divergence, one voice. | 08.00-index L137; THEORY-MAP L296; 08.99 L180 |
| W-02 | high | N | C1 "A pattern is not a thing: agreement in direction" (L47), homed at §8.35 C3 and CON-0141 | Both homes concern the **kernel's own** derived answers (08.35 L67–69; CON-0141: "a stored derived value has no standing" for a fixed-fold reader). S0456 L312 concerns a **producer's** aggregate taking the status of observations. On content, §8.35 C3 itself says "the book does not tell observation from inference": there is no observed/inferred field, and the source kind is not carried (08.35 L70; §8.112 C1, Status row; G7). | Restate as follows. L312's must-never has no enforcer in D_W: a pattern entry and an observation entry are the same kind. This is the gap §8.35 C3 records (divergence, one voice). The "average man" point (L280–296) has no counterpart. | same as W-01 |
| W-03 | normal | N | C1 "not an item … Adopting it as an item would take an authorised act" (L47); pattern mapped as "evidence about a set of claims (THEMES row 20; T9-24)" | The two sentences conflict. S0456's pattern is a claim derived from many observations (L244–259). The direct reading is one item with many supporting entries, which is per-item evidence. The set-level reading, in which one entry bears on several claims, is only a rival. | State both readings. Drop "not an item". Keep "adopting it as an item needs an act (Q1)". | same |
| W-04 | high | N | C2 and §8.122.5: SearchMultiplicity mapped only as an application (L64); the rival answered only through (iv)'s falsifier (L103) | S0456 makes a counting claim: final confidence "cannot be interpreted as though H7 was the only hypothesis considered" (L1272–1278, with L1423's "evidential status"). Under g1, one surely-live support with no possibly-live refutation gives "supported" (§9.18 L68; §9.18.2). So the one supporting result kept from 500 paths shows "supported". This is the family of divergences already settled at §8.118 C2 (insufficient support shown as "supported") and §8.121 C2 (non-discriminating support). The remedies of §8.120.5 (refute, annul, withdraw) do not reach a selection effect, which is not a refuting observation. | Add to C2: "selection over many paths: divergence in effect, one voice". Judge the §8.122.5 answer **adequate** on the falsifier and **inadequate** on the rival's substance: the rival stands as that divergence. Also record S0456's ranking "may be more important than Bayesian inference" (L1371–1387) as a change of emphasis from S0453 within one voice. | same |
| W-05 | normal | N | Header L18 and C3 L75: "Ch. 2's applicability concept (§2.8.1)" | §2.8.1 has three scope concepts: S-1 subject, S-2 grant, S-3 evaluation (02.08 L9–14). None of them is "applicability", which is defined at §2.8.3–§2.8.6. The draft also misses that S-3, "what did a mechanism actually look at", with "every report of absence must state its evaluation scope" (02.08 L13, L21), is the book's nearest home for S0456's "what was considered, what was ignored" (L2295–2306) and its search space (L1249–1253). | Map KnowledgeScope to S-1 and applicability (§2.8.3–§2.8.6). Add S-3 as a partial home for the search path in C2. | same |
| W-06 | normal | N (role) | C3 role tag "the mappings, supporting/viewpoint" | KnowledgeScope (L1966–1977) and InferenceFrame (L647–656) are the adviser's design candidates. Under W8's object criterion their mapping is **application**, as C1 (AggregationPolicy) and C2 (SearchMultiplicity) tag theirs. | C3: the mapping of KnowledgeScope and InferenceFrame, application; the other mappings, supporting/viewpoint. Correct the index row to match. | 08.00-index L137 |
| W-07 | normal | R (role) | §8.122.3 L89: residual, UnexplainedPhenomenon and model families tagged supporting/viewpoint | The source calls UnexplainedPhenomenon "potentially a first-class domain object" (L1027). ModelFamily and ModelAssessment are design objects (L1051–1079). | Tag them application, and the residual concept supporting/viewpoint. ReferenceComparison (L522–534) is not covered; add it as one line (application). | — |
| W-08 | normal | N | C3 "'Supported' and a model's adequacy: agreement in effect … holds by construction" (L76) | The distinction holds only **vacuously**: D has no model, so the trivial case satisfies it (the §8.112 C2 / §8.109 C1 pattern). S0456's must-do requirements, "every material explanation should have an explicit residual assessment" (L1784) and the adequacy question (L1820–1823), have no field. The draft also does not record the source's own tension: the residual is "elevated immediately" (L1764) against "discovery candidates, not architecture decisions" (L1756–1760). | Write "met vacuously; the must-do has no field". Add the L1764 against L1756–1760 tension to the lineage. | — |
| W-09 | normal | N | §8.122.1 item 3: "A rule's threshold is set by its authority, not by comparison" | Counterexample: an authority may issue a rule whose threshold is comparative ("no worse than the 95th percentile of comparable services"). §2.9 assigns binding strength to the issuing authority (02.09 L14–15). It does not forbid comparative content. | Write: "a comparison sets no norm unless an authority's rule adopts it as its content". The Int at L74 already says this. | — |
| W-10 | normal | N | Homonyms (L17–20) incomplete | (a) "Internal/external" has two senses in S0456: a comparison **standard** (L580–600) and **validity** or generalisation (L1934–1956). (b) S0456's "provenance" is the epistemic method (search path, L1347). It is not the book's provenance, the producer as recording actor (§1.2; §8.112 C1, Provenance row). §8.120 C2 (c) records the same split for S0451. (c) "Model" is a model of the world, as §8.121 glossed it. | Add the three homonyms. | — |
| W-11 | normal | R | Header L4: "No claim maps to an A_T member" | C1 relies on AoT ("D keeps its entries (AoT)", L45), and AoT is A_T member T1 (09.23 L22). No claim depends on AoT's reading: C1 uses only "entries kept; removal by a recorded act". | Use §8.121's form (08.121 L4): "cites AoT's content, not its reading; independent". | — |
| W-12 | normal | R | Lineage L13 quotes "what we extracted from Chivers" (L352) | This reproduces an outside author's name in prose, against A7 (persons by role). §8.121 L19 uses "the Bayesian book's author". | Replace the name with its role. | — |
| W-13 | normal | R | Home and quote slips | (a) §8.122.3 L83 cites §8.121.3 for S0453's "one epistemic mechanism". The phrase is at §8.121 C1 (08.121 L62; S0453 L1999), not §8.121.3. (b) Lineage L14: S0454's first finding is uncertainty management (S0454 L7); aggregation, information, calibration and design follow (L9–15). "Elevates aggregation and calibration" is partial. (c) L39 adds bold to L158, which is a heading without bold in the source. (d) STEP8 reports 54 resolved references; my re-run gives 59 resolved, 0 unresolved (count changed by the rework; no defect). | Correct (a) to (c). | — |
| W-14 | normal | R | §8.122.3 L91 and §8.122.4 L98: the architectures "the estate's synthesis" | The five pipelines and two loops differ. Calibration sits at L36, at L1483, and at L2362. Design is a stage at L41 and L2222, but surrounds the architecture at L1514–1517. Provenance is absent at L29–49. The end node changes from one to the next. §8.121.3 recorded such drift for S0453 ("order the steps differently"). | Add "the diagrams differ; none supersedes another". Also note that "Prediction ledger" (L1451) is S0453's PredictionLedger (§8.121 C1), which supports the one-voice reading. | — |
| W-15 | normal | N | C1 "Discarding for a purpose: in form, a withdrawal … S0456's L228 with nothing discarded" | The book's only discard of content is removal by tombstone. It drops content and keeps fields (§9.18 L253; §9.16 L79), its authority is evaluated, and it records **no purpose**. L228's condition, a stated purpose before discarding, therefore has no field. | Add: "removal discards content without a stated purpose; divergence in part". | same as W-01 |

**Counts:** R = 5 (W-07, W-11, W-12, W-13, W-14); N = 10. Role-tag findings: 2 (W-06, W-07).

## 2. Verdicts

| Claim | Verdict | Reason and scope |
|---|---|---|
| C1 | **INVALID as stated** (two parts); PROVISIONAL once restated | The traceability agreement is extended from g1 to a producer's aggregate, and "pattern not a thing: agreement" is contradicted by the book's own §8.35 C3 (W-01, W-02). The withdrawal-in-form mapping and the g1 part hold (W-15 qualifies the first). |
| C2 | **VALIDATED** within the stated mappings | The search path is the producer's context with no field (§8.112 C2). Lineage and identity diverge (§8.104 C2; §9.16 L93). A gate establishes at most its proposition (§8.118 C3). The ownership mapping holds in direction. Incomplete: W-04 must be added, and W-05. |
| C3 | **VALIDATED** within the Int as stated | §2.9 separates norm from observation. KnowledgeScope sits on the P-field boundary (§8.112 C1; §8.118 C1 (b)). Corrections: the plain-language overstatement (W-09), "vacuously" (W-08), the §2.8.1 home (W-05), the role tag (W-06). |
| §8.122.3 (S0456) | **VALIDATED** as records | Corrections: W-07, W-13 (a), W-14. |

## 3. Coverage against my step-1 inventory

| Step-1 point | Status |
|---|---|
| Eighth-pillar research claim | **COVERED** as record (C2 record; §8.122.3 L93) |
| Lineage L1417 against L1423 | **COVERED**: L1417 in C2 (identity divergence); L1423 in §8.122.5 |
| Search multiplicity | **DISTORTED**: application only; the counting divergence is missing (W-04) |
| Residual "elevated immediately" against "discovery candidates" | **MISSING** (W-08) |
| "Internal/external" in two senses | **MISSING** as a homonym (W-10) |
| The five pipelines | **MISSING** as drift (W-14) |
| Path selection more important than Bayesian updating | **MISSING** (W-04) |
| Aggregate as ontological status | **DISTORTED** (W-02) |
| Loss-aware aggregation | **DISTORTED** for patterns (W-01) |
| Evidence value | COVERED |
| InferenceFrame and "no context-free inference" | COVERED |
| Probability as instrument | COVERED |
| Causation | COVERED |
| Designed evidence | COVERED |
| Local evidence density | COVERED |
| Wisdom lens; knowledge definition (L2209) | COVERED (§8.122.4; L93) |

- **Corrections to my own step-1 points.** "Prediction ledger" is not undefined: it comes from S0453, as lineage. The 80%/20% residual example (L955–984) and the "entropy" heading (L409) are justifiably excluded (supporting examples).
- **Item 3 and AoT.** Nothing depends on, or contradicts, the item 3 answer or AoT's reading (W-11 is a wording fix only).
- **Lineage.** One voice with S0450–S0453 is supported: S0453 L1 has "the same multi-lens method"; S0456 L1342 builds on S0453's analytical provenance. S0456 and S0454 are two extractions of one book, one line, as the draft says.
- **New topic or fork.** None. W-04 adds one-voice evidence to the existing g1 "one support suffices" family. W-01 and W-02 add evidence to §8.35 C3's open observation/inference gap.
- **Does the source accept or decide anything without an act?** No. S0456 proposes only: "not yet constitutionalize" (L2308), "discovery candidates" (L1758). Its "KnowledgeOS should own the epistemic record" (L1930) asserts ownership without an act, but only as a proposal.

## 4. Checks

- **R2** (`undefined_terms.py --no-corpus --scope 08.122`): 24 in-scope candidates, all tier D. I judged each:
  - ordinary words, no definition needed: generously, summarising, peer, acceptable, influence, discard(ed), comparing, extract, searche (stem artefact), took, hide, investigation, want, referred, incomplete, warn, people, plain, rest, keep;
  - glossed where used: search-path (L32), comparison (L33, L74);
  - defined by W8: device.
  - "Model" is not a candidate but is used undefined in "a model's adequacy" (W-10 c).
- **Mechanical checks:** `mechanical_checks.py --files <08.122 path>`: 59 resolved, 0 unresolved, 0 duplicates.
- **Quote check by hand:** 23 S0456 quotes (L79–L2308) match the source text at the cited lines. The only slip is bold added at L158 (W-13 c).
- **R3** (`inbound_citations.py`): §8.122 C1, C2 and C3 are cited only at 08.99 L180 and THEORY-MAP L296. The index row is 08.00-index L137 (found by grep). §8.122.3 and §8.122.5 have no inbound citations.

## 5. Summary

1. §8.122 maps S0456 faithfully on search-path context, identity, gates and norms.
2. Its weakest part is C1, which carries §8.121 C2's g1-only traceability agreement over to a producer's aggregate (W-01).
3. C1 also reads "a pattern is not a thing" as agreement, although §8.35 C3 records the book's own observation/inference gap (W-02).
4. C2 and §8.122.5 miss the divergence in effect: under g1, a support selected from many paths shows "supported" (W-04).
5. There are two role-tag errors (W-06, W-07), a §2.8.1 mis-home and a missed S-3 home (W-05), and missing homonyms and drift (W-10, W-14).
6. There is no critical finding, and nothing depends on item 3 or on AoT's reading.

## 6. Files opened

- `.../06-theory/manuscript/review/C128-S0456/BRIEF-W-STEP2.md`, `STEP1-INVENTORY.md`, `STEP8-AND-CHECKS.md`, `STAGE-TIMES.md`, `COPY-LIST-STEP2.txt`. The copy list is not named in the allowed list, but the brief instructs its use; I printed it in full to stdout.
- `.../03-methodology/REVIEWER-INSTRUCTIONS.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md`: read in step 1, in this same session.
- `.../06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- Book chapter files:
  - `chapter_08/08.122-…` (whole);
  - `08.121-…` (whole);
  - `08.00-index.md` (grep for 8.122 only);
  - `08.112-…` L25–54;
  - `08.118-…` L41–95;
  - `08.104-…` L44–58;
  - `08.106-…` L46–56;
  - `08.06-…` L80–86;
  - `08.35-…` L40–82;
  - `08.120-…` L60–77 and L124–128;
  - `08.119-…` L79–86;
  - claim-heading greps over 08.06, 08.35, 08.88, 08.104, 08.106, 08.112, 08.118, 08.119, 08.120;
  - `chapter_09/09.18-…` (whole);
  - `09.16-…` L90–96;
  - `09.13-…` (grep ω);
  - `09.10-…` (grep Q1);
  - `09.23-…` (grep AoT);
  - `chapter_02/02.09-…` L1–40;
  - `02.08-…` L5–22 and a heading grep.
- `SUMMARIES/THEMES.md` (whole). `06-theory/CONCEPT-REGISTER.tsv` (grep CON-0141, 0134, 0177, 0188, 0214, 0005, and the header). `06-theory/THEORY-MAP.md` (grep; L296).
- S0456 (lines L79–L2308 printed for the quote check). S0454 L1–20 and S0453 (grep for lenses), each after checking its allowed-list line (115, 116; both `match`).
- Not opened: `RESEARCH-PURPOSE.md`, `BOOK-OUTLINE.md` (only `wc` on the first), §8.123, and any other review folder.

## 7. Commands and searches

- `wc -l` on the brief folder files, the draft, the index, the chapter files named above, THEORY-MAP, RESEARCH-PURPOSE and the role proposal.
- `cat COPY-LIST-STEP2.txt`.
- `grep -nE` over COPY-LIST-STEP2.txt to find section paths.
- `cat -n THEMES.md`.
- `grep -n '^\*\*C[0-9]'` over the nine Ch. 8 files named above.
- `sed -n` ranges as listed in section 6.
- `grep` over CONCEPT-REGISTER (CON ids), THEORY-MAP (multiplic/selection/search path/8.122/S0456/display fork/joint evidence; AoT), 09.23 (AoT), 08.00-index (122), 09.13 (ω), 09.10 (Q1), 02.08 (headings/applicab), 08.120 (experiment/headings).
- `grep -nP '\tS045[34]\t'` on CORPUS-ALLOWED.tsv.
- `sed -n 1,20p` on S0454; `grep -n -i lens|Zero|Chinese|Wisdom` on S0453.
- `sed -n "${n}p"` on S0456 for 23 cited lines.
- Copy loop from COPY-LIST-STEP2.txt (each file by its own path) into scratch: `…/scratchpad/c128w/`.
- `grep` for argv and usage in three tools.
- `python3 -I mechanical_checks.py --root <scratch> --files 08.122` (failed: wrong argument form), then with the full path.
- `python3 -I undefined_terms.py --root <scratch> --no-corpus --scope 08.122`, output saved to `…/scratchpad/c128-w-r2.txt`.
- `python3 -I inbound_citations.py --root <scratch> "§8.122 C1" "§8.122 C2" "§8.122 C3" "§8.122.3" "§8.122.5" "§8.122"`.

**Deviations, disclosed:** the scratch copy directory is named `c128w/`, not `c128-w-*.txt`; the files in it are verbatim copies from the copy list. Otherwise: no git history commands, no globs, no recursive search, no edits, and nothing sent to outside services.
