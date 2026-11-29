# C144 (S0508): step-8 record and checks (K7), before W's step 1

*The second O-2 trial window. Ledger rows follow TRIAL-DESIGN §1; step 2 adds the inventory-to-row mapping of §3.*

- **Source:** S0508 (3,336 lines; no final newline; `wc` 3,335), closed with `close_source.py` full (during C143's review, W9). **Reading:** L1–1588 and L2609–3336 line by line. L1589–2608, headed "chatgpt", is a verbatim copy of L566–1585 (1,019 identical lines, the last one differing by a trailing space), checked by script and not reread. Quotations by script: 44, 0 mismatches.
- **Order:** from `close_source.py --position`. Six of 25 read since S0502.
- **W10:** recorded before the window (`5f83693bd`); annotated in rework with the open forks reached (F24, F19, F13, T0-07, F22 marginally) and item 3 (ii) restated as enforcement only.
- **Rework after C143's settlement (`eec0db16c`), before step 1 (W9):**
  - §8.137 cited as settled.
  - C143 W-01: producer authorization is decided; enforcement is input.
  - C143 W-03: forks listed; ledger L9 moved to prose (F24).
  - C143 W-04: the structural conformance layer, ledger L12.
  - C143 W-06, W-07, W-11: L1's qualifier "alone"; L2 and L3 agreed in form only; L5 restricted to evidence entries.
  - C142 W-09: the must-nevers' trivial case (C1).
- **Pipelines and diagram sites, enumerated by fenced block with arrows** (the duplicate excluded). §8.138 places in brackets.
  - **Truth evaluation against a knowledge state, outside the kernel:** L9–334 and L340–393 (C1).
  - **The context chain:** L597–615 (C3, the federation); L2649–2689 (C3; the source calls it no pipeline, L2691).
  - **Relational sketches, the source's design candidates (§8.138.4):** L673–675, L701–706, L714–716, L731–733 (ledger L5), L756–758, L841–844, L848–850, L1109–1111, L1256–1260, L1268–1270, L1274–1278, L1286–1290, L1298–1300, L1306–1311, L1319–1418.
  - **Publication flows (application):** L2940–2948, L3061–3065.
  - *21 sites.* No chain confers standing. "AcceptedAssertion" (L694) names no act (ledger L11).
- **Standing checks, with line evidence (§8.138 places):**
  - Recent windows searched by term: header.
  - Count the source's items: six domains (L578–583); 13 operators (L403–417); eight senses (L465–501); seven vector components (L520–526); six aggregates (L1167–1238); eleven events (L1435–1445); eleven value objects (L1454–1464); four published-language layers (L2744–2856); three conformance layers (L3155–3181).
  - Source words before a phrase used elsewhere: "kernel", "published language", "fact", "projection" as homonyms (lineage).
  - Must-nevers and the trivial case: C1 (assessments).
  - A settled homonym stays a homonym: "valid", "assertion".
  - Observation ≠ inference for content: not claimed here; the observation's method is input to G7 (C2).
  - Queries that change the state: none (questions are requests; no query changes the record).
  - Architectures tagged application: C1–C3 roles; §8.138.4.
  - A home holds the phrase cited for it: §9.18 L66–70, L67, L111, L155; §9.18.5 (iv); §9.10 Q4 inputs; §10.4 L26, L151; §10.5 L123, §10.5.2; §8.126 C1; §8.51 C5; §8.89 C4; §8.28 C1; §5.4 C1; §9.20 Th3, checked before each row.
  - Validity for content a homonym (C142 W-02): C2's times.
  - The structural reading first (C143 W-04): C3 and ledger L12.
  - One voice and duplicate: lineage.
  - Persons by role: no person is named; the outside sources are cited bibliographically, not opened.
- **O-2 measures at the brief:** 149 lines; prose claims C1–C3; ledger rows 11 (L1–L8, L10–L12; L9 moved to prose).
- **Project-rule influence (D-T1):** none on content (header).
- **Mechanical checks:** `mechanical_checks.py --files 08.138`: 120 resolved, 0 unresolved; dups 0. `undefined_terms.py --no-corpus --scope 08.138`: tier A 0 (at draft). `register_home_check.py`: 0 flags.

## Corrections at settlement (review C144; the lines above are kept as written)
- **W-09:** "Queries that change the state: none" is **false**. Submitting a question creates a QuestionSpecification and an event, QuestionSubmitted (L1202–1212, L1442). This is now in §8.138 C2.
- **W-24:**
  - Quotation counts: 38 at the first check (STAGE-TIMES), 44 after rework, 58 after settlement, all matching.
  - "Six aggregates" is five aggregate candidates plus a read model (L1228).
  - Two more sites, R2's quotations of `KnowledgeState "1" o-- "*" Topic` (L627–629, L1248–1252), assigned to ledger L2: 23 sites.
  - The home list omitted §8.126 C2, §8.17 C5 and §1.5; the first two were found wanting (W-01, W-13) and replaced.
  - W's mechanical rerun gave 123 resolved; after settlement the tool gives 146 resolved, 0 unresolved.
