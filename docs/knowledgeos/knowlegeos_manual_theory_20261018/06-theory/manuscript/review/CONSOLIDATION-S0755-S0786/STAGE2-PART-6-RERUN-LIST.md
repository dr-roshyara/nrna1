# Consolidation S0755–S0786: stage 2, Part 6 fix round, the rerun search

*2026-12-08. The Professor, session nrna1-0d. Written before any edit, for the Governance Engineer's check and gate. No book file has been changed for this list.*

**Authority:**
- *The Principal's decision 2026-12-08T15:09:06Z (check `3b03de8ae`, record `a74874509`): "breaks A1" lines keep A1-recognized (the verifier's F1–F4 not applied); P6-03 and P6-05 take A1-as-form (the verifier's F5, F6); the missed A1 lines go to Part 6's fix round, through a rerun search with five added patterns, together with the verifier's promotion candidates.*
- *The GE's instruction (nrna1-ba, 2026-12-08): send the new list, with a reading and a reason for each hit, before any edit.*
- *Sources: `VERIFIER-REPORT-PART-6.md` (`2a6f0288e`), "Promotion candidates"; `VERIFIER-SUPPLEMENT-PART-6.md` (`2e3567efe`), "Additional promotion candidates"; the Part 5 second supplement's residual list (`ec41f559f`).*

## 1. The search

- Run on the working tree at `8e9414376` (Part 6 and Part 5's fix round committed), in Python over `06-theory` (`.md` and `.tsv`).
- Skipped: `review/` folders, `BOOK-UNDER-REVIEW/`, change logs (`NN.99-`), Ch. 1 (as in §1 of the commission).
- Annotation text `*(consolidation S0755–S0786 … )*` is removed before matching, so old wordings kept in place are not hits.
- Patterns, case ignored:
  - the commission's eight: "only an act confers standing", "standing changes only", "standing comes only", "standing enters only", "valid iff", "only acts change standing", "only acts by authorized humans change standing", "nothing but an act confers"; a hit is left out when its 150-character window names "recognized", "as-form", "as-fact" or "de jure";
  - the GE's five: "agreed with A1", "instance of A1", "keeps A1", "against A1", "says standing changes only"; a hit is left out when "A1" is followed by "-" or a letter or digit (a reading already named).
- Result: 49 hits on 48 lines. Of these, index L120, §8.105 L43 (P6-03, P6-05) and §9.12 L59 (P6-50) are Part 6's own rows; they are not renumbered here.

## 2. The verifier's candidates, merged

- Each candidate line of the report and the supplement is added. Candidates that the search already found are one row.
- Anchors: the supplement's §8.06 L81 is the C6 header at **L80** (a search hit). §8.146 L38 is now Part 5's F10 (`8e9414376`), so it has no row. §8.37 L42 and §8.42 L50 already carry A1-recognized (Part 5, P5-05, P5-07): non-edits. §1.13 L48 lies in Ch. 1, outside Part 6's scope: for the carry list.
- Each bare "A1" on a listed line (outside annotations) is one row, so one line may hold two or three rows.

## 3. Sites, the reading chosen and the reason

The readings follow the commission's §2 and the decision of 15:09:06Z: the default is A1-recognized; a line that speaks of D's record ("within D") takes A1-as-form; none here weighs A1 as a norm against another norm or says what ought to be, so none takes A1-de-jure. Where a line states A1's content about standing, "standing" becomes "recognized standing" as in Part 6's rows; where it only names A1 as a ground or a verdict, the label alone changes.

**Rows P6-143 to P6-146 come from a pattern I added, "breaks A1" / "contradicts A1"**, the shape the decision of 15:09:06Z settled; they are for your acceptance, and none is a verifier candidate.

| # | Section | Line | Now | Intended | Reading | Reason |
|---|---|---|---|---|---|---|
| P6-51 | BOOK-OUTLINE | L151 | instance of A1 | instance of A1-recognized | recognized | automation confers no recognized standing (§8.06 C6), an instance of the book's rule |
| P6-52 | summary | L280 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-53 | summary | L282 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-54 | summary | L284 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-55 | summary | L284 | strict a condition CE*'s sufficiency lacks, consistent with A1 | strict a condition CE*'s sufficiency lacks, consistent with A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-56 | §8.0 | L149 | (§9.18.4; §8.39 C2); re-evaluation with no act (A1 | (§9.18.4; §8.39 C2); re-evaluation with no act (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-57 | §8.0 | L149 | among sources of knowledge, against A1 | among sources of knowledge, against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-58 | §8.0 | L149 | if so read (A1 | if so read (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-59 | §8.0 | L160 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-60 | §8.6 | L80 | instance of A1 | instance of A1-recognized | recognized | automation confers no recognized standing (§8.06 C6), an instance of the book's rule |
| P6-61 | §8.106 | L93 | within D standing reads only recorded acts | within D every standing change is labelled by a recorded act (A1-as-form) | as-form | a statement within D ("within D"), as P6-07 in the same file (L96): as-form |
| P6-62 | §8.117 | L41 | In the book, standing comes from an authorized act, | In the book, recognized standing comes from an authorized act (A1-recognized), | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-63 | §8.120 | L56 |   - **Values: the content of an authorised act** *(re-homed at review, W-06)*. The kernel records authority and does not decide it (§8.40 C3; A1 |   - **Values: the content of an authorised act** *(re-homed at review, W-06)*. The kernel records authority and does not decide it (§8.40 C3; A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-64 | §8.123 | L77 | the book's rule that the kernel records authority and does not decide it (§8.40 C3; A1 | the book's rule that the kernel records authority and does not decide it (§8.40 C3; A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-65 | §8.126 | L61 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-66 | §8.127 | L74 | W-07)*. S0467's chain (L1363–1371) keeps a candidate apart from knowledge, which is A1 | W-07)*. S0467's chain (L1363–1371) keeps a candidate apart from knowledge, which is A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-67 | §8.127 | L85 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-68 | §8.128 | L83 |   - **No "latest therefore authoritative": agreement through Q1 and A1 |   - **No "latest therefore authoritative": agreement through Q1 and A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-69 | §8.128 | L83 | the recorded acts and their standing, not from recency (Q1; A1 | the recorded acts and their standing, not from recency (Q1; A1-recognized | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-70 | §8.128 | L102 |   - **Status labels and a selection with no act** *(added at review, W-02)*. S0469's "KnowledgeOS fact", "ADOPT" and "methodological knowledge" (L1224, L1304, L1373, L1486, L1608, L2351) are assigned by the adviser with no act; under A1 |   - **Status labels and a selection with no act** *(added at review, W-02)*. S0469's "KnowledgeOS fact", "ADOPT" and "methodological knowledge" (L1224, L1304, L1373, L1486, L1608, L2351) are assigned by the adviser with no act; under A1-recognized | recognized | the book's rule applied to a source's labels or decider |
| P6-71 | §8.128 | L108 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-72 | §8.129 | L78 | only an authorised act changes standing (A1) | only an authorised act changes recognized standing (A1-recognized) | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-73 | §8.129 | L126 | it is, *agreement* with A1 | it is, *agreement* with A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-74 | §8.129 | L131 | list with no act; under A1 | list with no act; under A1-recognized | recognized | the book's rule applied to a source's labels or decider |
| P6-75 | §8.130 | L63 | a decision has standing only as a recorded, authorised act (A1) | a decision has recognized standing only as a recorded, authorised act (A1-recognized) | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-76 | §8.130 | L80 | authority: None assigned" (L701–702) agree with A1 | authority: None assigned" (L701–702) agree with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-77 | §8.130 | L81 | corresponds to standing only by an act (A1) | corresponds to recognized standing only by an act (A1-recognized) | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-78 | §8.130 | L84 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-79 | §8.130 | L86 | selection with no act; *divergence if it confers standing* (A1 | selection with no act; *divergence if it confers standing* (A1-recognized | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-80 | §8.130 | L87 | chain to "KNOWLEDGE CLAIM" after "DECISION" (S0472 L1646–1660; S0473 L797–811): *agreement with A1 | chain to "KNOWLEDGE CLAIM" after "DECISION" (S0472 L1646–1660; S0473 L797–811): *agreement with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-81 | §8.130 | L88 | act; *confers nothing* (A1 | act; *confers nothing* (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-82 | §8.130 | L89 | – | – | non-edit | no A1 on the line; it states the W-13 rule on selections, not A1 |
| P6-83 | §8.130 | L90 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-84 | §8.130 | L91 | a pattern with no act; *divergence if it confers standing* (A1 | a pattern with no act; *divergence if it confers standing* (A1-recognized | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-85 | §8.130 | L95 |    - "Each must be validated against the broader KnowledgeOS domain before adoption" (S0473 L1459): adoption by no named actor; *agreement with A1 |    - "Each must be validated against the broader KnowledgeOS domain before adoption" (S0473 L1459): adoption by no named actor; *agreement with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-86 | §8.134 | L48 | Th1, Th3; Q1; §9.18 L202; §8.33 C3; A1 | Th1, Th3; Q1; §9.18 L202; §8.33 C3; A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-87 | §8.134 | L48 | kept from interpretation and inference, a divergence for content; sources of knowledge with a preference order, against A1 | kept from interpretation and inference, a divergence for content; sources of knowledge with a preference order, against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-88 | §8.134 | L83 | kept from interpretation and inference, a divergence for content; sources of knowledge with a preference order, against A1 | kept from interpretation and inference, a divergence for content; sources of knowledge with a preference order, against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-89 | §8.134 | L99 |   - **Sources of knowledge with a preference order: against A1 |   - **Sources of knowledge with a preference order: against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-90 | §8.134 | L99 | – | – | non-edit | a quotation of §8.37 L99 ("for standing it does not (A1)"), a line this search does not reach; it changes only with §8.37 L99 (§3 below) |
| P6-91 | §8.138 | L56 | – | – | non-edit | "A1's act" and "A1's sense" name the act, which is the same under every reading; the second is a quotation of §9.18 L91. No standing claim is stated |
| P6-92 | §8.141 | L113 | **C3. Institutional facts depending on recognised rules, agreed in direction with A1 | **C3. Institutional facts depending on recognised rules, agreed in direction with A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-93 | §8.142 | L96 | clauses and A1 | clauses and A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-94 | §8.143 | L70 | is decided for it; T10-21 (5) asks only for g1's subdomain class. Standing is evaluated by CE* (§9.13), by fixed rules (A1 | is decided for it; T10-21 (5) asks only for g1's subdomain class. Standing is evaluated by CE* (§9.13), by fixed rules (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-95 | §8.145 | L58 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-96 | §8.145 | L70 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-97 | §8.145 | L104 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-98 | §8.145 | L112 | acts** *(agreement with A1 | acts** *(agreement with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-99 | §8.145 | L112 | agrees with A1 | agrees with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-100 | §8.145 | L112 | standing). *Agreed with A1 | standing). *Agreed with A1-recognized | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-101 | §8.146 | L36 | (Q1) does not have, consistent with A1 | (Q1) does not have, consistent with A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-102 | §8.146 | L37 | - *The rule, already mapped.* "Status advances only by a recorded act" and "never authority" from a directory are S0553's rule, mapped at §8.145 C3 (A1 | - *The rule, already mapped.* "Status advances only by a recorded act" and "never authority" from a directory are S0553's rule, mapped at §8.145 C3 (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-103 | §8.146 | L39 | (an act under a grant suffices for Q1, §9.10 Q1): a divergence from CE*'s sufficiency, not from A1 | (an act under a grant suffices for Q1, §9.10 Q1): a divergence from CE*'s sufficiency, not from A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-104 | §8.146 | L42 | agreed with A1 | agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-105 | §8.154 | L41 | status ladder, settled at §8.145 C3: "a status ladder by recorded acts, agreed with A1 | status ladder, settled at §8.145 C3: "a status ladder by recorded acts, agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-106 | §8.154 | L41 | seen in this window. *As §8.145 C3: agreed with A1 | seen in this window. *As §8.145 C3: agreed with A1-recognized | recognized | agreement with the book's rule on recognized standing; CE evaluates A1-recognized (§9.12 L59, DB-1) |
| P6-107 | §8.178 | L39 | - *Sources and testimony* (L612–701). *In part:* the book has sources of knowledge with a preference order against A1 | - *Sources and testimony* (L612–701). *In part:* the book has sources of knowledge with a preference order against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-108 | §8.36 | L38 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-109 | §8.37 | L37 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-110 | §8.37 | L42 | – | – | non-edit | already A1-recognized (Part 5, P5-05); as §8.42 L50 |
| P6-111 | §8.37 | L129 | with live support and no warrant shows "supported". The guard reading (ii) is the strongest rival: it keeps A1 | with live support and no warrant shows "supported". The guard reading (ii) is the strongest rival: it keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-112 | §8.38 | L38 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-113 | §8.38 | L55 | reliable source): keeps A1 | reliable source): keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-114 | §8.38 | L130 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-115 | §8.38 | L155 | reliable source", keeps A1 | reliable source", keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-116 | §8.40 | L59 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-117 | §8.40 | L63 | the conclusion rests on A1 | the conclusion rests on A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-118 | §8.42 | L47 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-119 | §8.42 | L50 | – | – | non-edit | already A1-recognized (Part 5, P5-07); the verifier's Part 5 residual list read the annotation |
| P6-120 | §8.42 | L51 |   - **(ii) a guard on adoption** (an adoption is refused unless it cites a justification path): keeps A1 |   - **(ii) a guard on adoption** (an adoption is refused unless it cites a justification path): keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-121 | §8.42 | L72 | stated in prose binds no later act (A1 | stated in prose binds no later act (A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-122 | §8.42 | L77 | L254). *Agreement* with A1 | L254). *Agreement* with A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-123 | §8.43 | L58 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-124 | §8.43 | L63 | L150). Then A1 | L150). Then A1-recognized | recognized | the book's rule cited as ground for a verdict on a source or a system; the default reading |
| P6-125 | §8.44 | L59 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-126 | §8.45 | L52 | Ded against A1 | Ded against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-127 | §8.47 | L61 | C2, against A1 | C2, against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-128 | §8.48 | L77 | standing is who acted (A1; | recognized standing is who acted (A1-recognized; | recognized | states A1's content about standing; the default reading (§2 of the commission) |
| P6-129 | §8.49 | L32 | Int against A1 | Int against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-130 | §8.49 | L36 | against A1, only a recorded act of a holder of a grant changes standing | against A1-recognized, only a recorded act of a holder of a grant changes recognized standing | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-131 | §8.49 | L50 | collapse sense: agreement with Q1 and Art 3.1; (ii) no weight for standing: against A1 | collapse sense: agreement with Q1 and Art 3.1; (ii) no weight for standing: against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-132 | §8.50 | L34 | Int against A1 | Int against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-133 | §8.52 | L58 | the kernel's class; consolidation S0503–S0527, C-02)*; (b) as **standing**: against A1 | the kernel's class; consolidation S0503–S0527, C-02)*; (b) as **standing**: against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-134 | §8.63 | L80 | make it sufficient or identical. A guard on adoption "keeps A1 | make it sufficient or identical. A guard on adoption "keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-135 | §8.63 | L108 | Int against A1 | Int against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-136 | §8.63 | L175 | guard keeps A1 | guard keeps A1-recognized | recognized | a guard on adoption keeps the act necessary for recognized standing (§8.42 C2 (ii)) |
| P6-137 | §8.64 | L139 | Int against A1 | Int against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-138 | §8.64 | L152 |     Under (b), standing comes from a check and not from an act, which is against A1 |     Under (b), standing comes from a check and not from an act, which is against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-139 | §8.65 | L113 | Int against A1 | Int against A1-recognized | recognized | a claim's label: the source set against the book's rule; as "breaks A1" (decided 15:09:06Z: A1-recognized) |
| P6-140 | §8.65 | L120 | while under A1 | while under A1-recognized | recognized | the book's rule applied to a source's labels or decider |
| P6-141 | §8.65 | L120 | the first it is against A1 | the first it is against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-142 | §8.84 | L21 | outweighs the other's by half again, and it multiplies evidence weight by 1.2 when the author is in an authority register.** The first is a change of standing with no act, against A1 | outweighs the other's by half again, and it multiplies evidence weight by 1.2 when the author is in an authority register.** The first is a change of standing with no act, against A1-recognized | recognized | a source's proposal set against the book's rule; as "breaks A1" (decided 15:09:06Z) |
| P6-143 | §3.9 | L130 | This contradicts A1. | This contradicts A1-recognized. | recognized | added pattern "breaks A1" / "contradicts A1" (the shape decided at 15:09:06Z: "breaks A1" lines keep A1-recognized); for the GE's acceptance |
| P6-144 | index | L53 | (value function breaks A1; | (value function breaks A1-recognized; | recognized | added pattern "breaks A1" / "contradicts A1" (the shape decided at 15:09:06Z: "breaks A1" lines keep A1-recognized); for the GE's acceptance |
| P6-145 | §8.38 | L54 | (standing computed from reliability): breaks A1; | (standing computed from reliability): breaks A1-recognized; | recognized | added pattern "breaks A1" / "contradicts A1" (the shape decided at 15:09:06Z: "breaks A1" lines keep A1-recognized); for the GE's acceptance |
| P6-146 | §8.44 | L63 | Then it breaks A1 and | Then it breaks A1-recognized and | recognized | added pattern "breaks A1" / "contradicts A1" (the shape decided at 15:09:06Z: "breaks A1" lines keep A1-recognized); for the GE's acceptance |

**Counts:** 96 rows (P6-51 to P6-146): recognized 90, as-form 1 (P6-61), non-edit 5 (P6-82, P6-90, P6-91, P6-110, P6-119). Edits: 91 replacements on 82 lines in 39 files.

**Decided fixes that the fix round also applies** (not renumbered): P6-03 (index L120) by the verifier's F6 and P6-05 (§8.105 L43) by F5, both A1-as-form; F7 (the inner asterisks in the "was" words of P6-07 and P6-49); and the cite correction in `STAGE2-PART-6.md` §6.5 (the Principal, 14:46:21Z: Rulebook §4 L159 for a change log's "before" text, plus a hand check of the "after" cells), appended, the lines kept.

## 4. What the search does not reach (for your ruling)

- Outside Ch. 1, review folders, the frozen copy and change logs, **661 lines** carry a bare "A1" (no reading named, outside annotations); **584** of them are not on this list. By the word before "A1": a citation in parentheses or a list (about 290), "with A1" 44, "under A1" 31, "of A1" 15, "is A1" 8, "from A1" 7, "by A1" 6, other 231.
- Most cite A1 as the axiom by name, as a pointer to §1.6, where its readings are stated. Some state a verdict in the shapes of this list ("with A1", "under A1").
- One quotation depends on a line outside the list: §8.134 L99 quotes §8.37 L99 ("for standing it does not (A1)"), so P6-90 is a non-edit until §8.37 L99 is decided.
- **Question:** is bare "A1" used as a citation (a pointer to the axiom and its readings at §1.6) left as it is, with a reading required only where a line states A1's content or a verdict with or against it? If so, the verdict-shaped remainder ("with A1", "under A1" and the like) is one more list of the same kind; if not, the remainder is a batch item. I recommend the first, and that the remainder go to the carry list rather than this fix round.

## 5. After your check

1. Your gate; then the edits, with in-place "was" annotations after the intended strings; rows in the change logs of the chapters touched, naming "S0755–S0786" (Ch. 1 has none; Ch. 3 in `03.99`; Ch. 8 in `08.99`).
2. The appended change record in `STAGE2-PART-6.md` (L1–156 kept), the five tools, the copies-check flags on changed lines, and the diff file.
