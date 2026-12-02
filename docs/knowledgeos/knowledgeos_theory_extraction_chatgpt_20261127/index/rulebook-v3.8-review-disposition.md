# Rulebook v3.8: disposition of ChatGPT's evaluation

*ChatGPT's evaluation of `Rules.md` v3.8 was pasted by the Principal on 2026-12-02 with the instruction: "analyse what chatgpt wrote and follow prompt instructions and suggestions if you agree … if you dont agree, then write your disagreements". ChatGPT itself recommends fixing P0 first, then developing and testing the rest. Version 3.9 applies P0 only (D-20). Every other point is listed here for the Principal's decision.*

**Evidence base:** `Rules.md` v3.8 (`index/history/Rules-v3.8-20261128.md`) and `index/research-index.md` as of 2026-12-02. The index has 18 records: 14 at v1.1, 2 at v1 and 2 at v2. Only 1 of the 18 has a Principal disposition; R0098 is "accepted as research record". None is "Approved for knowledge-development consideration".

## The matrix

| # | ChatGPT's point | Holds? | Evidence | Correction | Status | Principal approval |
|---|---|---|---|---|---|---|
| P0-1 | The artefact model is inconsistent: Rule 11 implies three artefacts, v3.7 says two files, and Rule 26.7 adds a third file | **yes, and wider than stated** | Rule 10 required "a separate verification report". The title line said "two files per source"; Rule 26.7 said three. Missed by ChatGPT: Rule 28.1 put the stage in the record header, but Rule 26.5 allows only the source's row there. Rule 26.3 put stage and disposition in `Rnnnn.md`, but the index holds them. Rules 12 and 13 were never mapped to Rule 26.7. Rule 28.4's v2 convention did not match practice (14 records at v1.1) | Rule 11 now maps each logical artefact to its file. Rules 10, 26.3, 26.7 (item 5), 28.1, 28.4 and Appendix A are aligned. Sub-rules are put in numeric order | **applied, v3.9**; `tools/check_rules.py` C1, C3–C9 | given by the instruction; the Principal may strike it |
| P0-2 | Persistence responsibility conflicts between Rule 9 and Rule 26.1 | **yes** | In Rule 9 the RPA persists the output; in Rule 26.1 the Principal saves it and the RPA does not check it. **Practice shows that a check is needed:** R0210's review file held an unrelated reply; R0191's review was of the RPA's summary, not of R0191.md | Rule 9 now maps to Rule 26.1 and adds one light check: the saved file concerns the right source or record. No fingerprinting | **applied, v3.9**; C2 | as above |
| P1-3 | Research completion ≠ reconstruction completeness; separate coverage, adequacy and completeness | **partly** | Rules 20.2 item 7, 20.4 and 25 already separate reading coverage, dependency completeness and research completeness. **ChatGPT overlooks the omission detector that already exists:** two independent reconstructions of each source (`Snnnn-chatgpt.md` and `Rnnnn.md`), compared under Rule 26.6, with each one's misses recorded (*Warnings on ChatGPT's analysis*), and then the review of the record (Rule 26.7) | **I disagree** with a third declared assessment: it would be a declaration without a mechanism, against KISS (Rule 26.5). The gap is that **the review is not asked what the record missed**. Proposal: the review prompt asks "what in the source does R not account for?" | proposed (prompt change, not rule) | yes |
| P1-4 | The verifier also designs: RPA proposals can gain verified status by sitting in the record | **yes** | Rule 26.6 task 3 marks optimised models as "RPA proposal", but no rule says when a proposal counts as verified. The records carry RPA diagrams (R0098, R0186, R0187, R0191) and "What I keep" syntheses | Proposal: an RPA proposal stays "RPA proposal, not verified" until a review (Rule 26.7) examines it **by name**, and the outcome is recorded beside it | proposed | yes |
| P1-6 | The K synthesis method is undefined; write it before substantial K production | **yes on the gap, no on the timing** | Rule 31.7 defers the method to the first K proposal. **The real blocker is upstream:** 0 of 18 records are eligible (Rule 31.2), so no K work can start until the Principal records dispositions | A **pilot, test first**: before any method text, write the failure cases a K method must catch. These already exist as findings: the same reply under two source IDs, to be counted once (R0217); *śabda* mapped to authority (R0220); system and kernel used interchangeably (R0218); an accommodation recorded as a ruling (R0216, UM-25); a single-lineage "convergence" (R0203). The method is written to pass them (Rule 31.7 unchanged) | proposed | yes, together with dispositions for the candidate records |
| P2-5 | Independence types: source verification, adversarial challenge and replication are different things | **yes** | Rule 27.2 says only "process, not kind". In practice, ChatGPT's reviews were not isolated (a working-context file, R0191). They review a record built partly from ChatGPT's own analysis, and no independent replication has ever taken place | Proposal: each review is labelled with its type (source verification · adversarial challenge · independent replication), and the record claims only what that type can establish | proposed | yes |
| P2-7 | Dependency discovery can grow without bound | **mostly no** | Rule 20.0 already sets the stopping test: an artifact is essential if it is "needed to reconstruct the source's principal contribution". Rule 26.6 already requires each dependency's class with a reason and its inspection depth. No record so far has spiralled | No rule change. At most: references left out on purpose are named in one line under the sources table | not adopted | — |
| P2-8 | Source isolation conflicts with companion artifacts | **partly** | Rule 20.0 item 5 already covers companion corpus sources. **The tension ChatGPT missed is in the RPA's verification:** records reuse earlier R records as evidence ("from those records"), and earlier findings are not inspected again | Proposal: Rule 21.4 names three uses: part of the research object, cross-source evidence, and questions only. **A finding reused from an earlier record is marked as reused, not re-inspected** (as the sources tables already do) | proposed | yes |
| P3-9 | A K identity tied to its founding lineage | **yes, keep** | a trade-off already documented in Rule 31.8 | no change; monitor | monitored | — |

## Disagreements in brief

1. **P1-3:** the omission detector is the two-reconstruction comparison plus the review. A third "completeness" assessment would add a declaration without adding detection.
2. **P1-6:** the method cannot be piloted before any record is eligible. The first step is the Principal's dispositions, then failure cases, then the method.
3. **P2-7:** the stopping criterion already exists in Rule 20.0.
4. **ChatGPT's §6, a five-responsibility reorganisation:** not adopted now. It would renumber or restructure a rulebook in daily use, and ChatGPT itself calls for "a targeted correction, not a wholesale redesign".

## Points ChatGPT missed

- The stage in the header (Rule 28.1) against KISS (Rule 26.5); the version convention (Rule 28.4) against practice. Both are fixed in v3.9.
- Rules 12 and 13 were never mapped to the review file. Fixed in v3.9 (Rule 26.7 item 5).
- The disposition bottleneck: 17 of 18 records have no Principal disposition, so Protocol B cannot start.
- Earlier R findings are reused in verification without being inspected again (see P2-8).

## Status after D-21 to D-23 (2026-12-02)

| # | Now |
|---|---|
| P1-3 | **partly applied:** Rule 25.1 items 8–9 (D-23). Still open: the review prompt asks "what in the source does R not account for?" |
| P1-4 | **partly applied:** Rule 27.5 classes an RPA proposal as an *improvement proposal*. Still open: it stays "not verified" until a review examines it by name |
| P1-6 | **applied:** Rule 31.7 requires failure cases before the first K document (D-23). Still open: the Principal's dispositions (0 of 18 records eligible) |
| P2-5 | **partly applied:** Rule 27.6 blind reconstruction test (D-23). Still open: a label stating each review's type |
| P2-7 | **one line applied:** Rule 20.0, an unstudied dependency becomes an open question (D-23) |
| P2-8 | still proposed |
| New | Rule 3 role name (D-23); Rule 9 primary duties (D-21); three RPA responsibilities and the RPA recommendation (D-22) |
