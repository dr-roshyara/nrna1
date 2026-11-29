# C146 (S0514–S0517): step-8 record and checks (K7), before W's step 1

*Drafted as the fourth O-2 window; O-2 was rejected before this brief, and the eight ledger rows are rewritten as prose agreements AG1–AG8 (§8.140.3), with no claim changed. The review follows the rules in force, with no ledger mapping.*

- **Sources:** S0514–S0517, each read whole and closed with `close_source.py` full (during C145's review, W9). Quotations by script: 45 (±2 lines); 44 match, and one (S0514 L115–119, a four-item list joined by " / ") was checked by hand.
- **Order:** from `close_source.py --position`. Fifteen of 25 read since S0502.
- **W10:** recorded before the window with the open forks (`d0fef22af`); annotated at rework. Reached, as input in prose: T9-14, F37, F13, F6, T9-21 with I-7, T9-15, T0-07, T9-03 (not listed; found in rework); F12, F9, F15 and F23 marginally.
- **Rework after C145's settlement (`0ff1df966`), before step 1 (W9):**
  - §8.139 cited as settled; the C3 points relied on still hold.
  - O-2 rejected: rows L1–L8 → AG1–AG8, the same source lines, homes and qualifications.
  - Identity's divergence restricted to acts (§9.16 L93 speaks of an act's identity); an evidence entry's identity is a generic clause (§9.18 L232–234), its derivation not stated there.
  - §8.126 C2 removed as a home for uncertainty measures (C144 W-01); §8.136 C3 kept.
  - C145 W-01: the falsification lenses (S0514 L184–204) as placement by subject, against RESEARCH-PURPOSE L49–54's three questions; T9-03 recorded.
  - S0517's truth-status slot (L601), as §8.139 C1.
- **Arrow chains, enumerated (fenced blocks and inline), each routed to a place in §8.140 that holds its line:**
  - **S0514 (5):** L184–204 (the falsification lenses, C1); L418 inline (provenance row, §8.140.4 quantification line); L587–589 (binary identity, C1 record and lineage); L632–635 (epistemic status machine, C1); L656–659 (lifecycle, C1).
  - **S0515 (14):** L15–23, L140–148, L214–216, L743–746, L754–756, L990–999 and L706–709 (C2, "The adviser's chains"); L725–727 (capacity, a modality, C2 → C3); L130–136 (cause as relation, C2 record, L135); L162 inline (the report of a book's framework, §8.140.5 not used, within L150–200); L355–387, L898–912, L928–946 (the "Alice" example, §8.140.4); L973–984 (relation types, §8.140.4).
  - **S0516 (9):** L93, L94, L95, L127, L128 inline and the block L295–301 (lens outputs, §8.140.4, within L15–338); L159, L160, L161 inline (AG7, within L153–171).
  - **S0517 (2):** L357–359 (AG8, "entity_id → row", L358); L584–602 (proposition structure: truth-status, C1; modal-status, C3 modality).
  - *30 sites. No chain confers standing (A1).*
- **Standing checks, with line evidence (§8.140 places):**
  - Recent windows searched by term: header (earlier-use list).
  - Count the source's items: five falsification lenses (S0514 L184–204); four senses of REJECTED (L814–817); five KnowledgeCore attributes (S0515 L854–860); ten information-theory lenses (S0516 L15–338); five layers (S0517 L480–568); six referent statuses (L342–352); four modes (L405–416).
  - Source words before a phrase used elsewhere: "identity", "existence", "kernel", "fact", "assessment", "verified" (homonyms).
  - Must-nevers and the trivial case: the lenses are placement tests, not removal tests, so CON-0099's trivial case does not apply to them; no must-never is claimed beyond "do not conflate" (AG3) and "do not reduce" (AG8), both directions, not invariants.
  - Queries that change the state (C142 W-04; C144 W-09): none in these sources. S0514's status transitions are changes with no act (C1), not queries.
  - A home holds the phrase cited for it (C144 W-01, W-13): §9.16 L93, §9.18 L232–234, §9.10 L93, §8.89 C4, §8.28 C1, §8.136 C3, §9.20 Th3 (L92), §8.135 C1, §8.131 C2, §8.123 C1, §9.13.2, §9.18 L66–70, L91, L111, §8.51 C5, §8.88 C1, §8.137 C3, §8.35 C3, §1.5, §8.139 C1 and RESEARCH-PURPOSE L49–54, each read.
  - Settled restrictions carried over (C144 W-02; C145 W-03): AG5 (standing against the evidential class only), AG7 (standing only), §8.139 C1's truth-status divergence.
  - Removal and minimality (C145 W-01, W-02): no removal test and no minimality claim in §8.140; D-05 not reached.
  - Role tags for mappings: supporting/viewpoint.
  - Voices: lineage (two voices, one line of support); the books' authors by role.
- **At the brief:** 143 lines (`wc -l`); prose claims C1–C3; prose agreements AG1–AG8.
- **Mechanical checks:** `mechanical_checks.py --files 08.140`: 105 resolved, 0 unresolved. `undefined_terms.py --no-corpus --scope 8.140`: tier A 0 in §8.140. `register_home_check.py`: 0 flags.

## Corrections at settlement (review C146; the lines above are kept as written)
- **W-01:** the rework line "Identity's divergence restricted to acts (§9.16 L93 speaks of an act's identity); an evidence entry's identity is a generic clause (§9.18 L232–234), its derivation not stated there" is **false**: §9.18 L91 states the content-derived identity of every entry, as do §8.39 C3 (a), §1.10 L35 and §8.139 C1. The restriction is reverted.
- **W-09:** "the lenses are placement tests, not removal tests, so CON-0099's trivial case does not apply to them" and "no must-never is claimed beyond … AG3 … AG8" are **false**: the lenses only exclude, so an empty kernel passes them, and AG7 is a must-never met trivially (§8.137 C3).
- **W-15:** the enumeration counted → ► ↓ but not ▼. By the same method with ▼, six more blocks: S0515 L220–233, L270–285; S0517 L259–280, L426–449, L453–459, L463–474. Now routed in C2's chains bullet and C3's diagrams bullet; S0517 L599 (modal-status) is now cited in C3.
- **W-17:** the quotation counts in STAGE-TIMES (40, one mismatch, at draft) and here (45 at the brief) were taken at different times; both stand as records of their times.
- **Checks after settlement:** quotations by script 55 (±2 lines), 54 match and one (S0514 L115–119, a list) by hand, after two quotations were corrected to the source's words; `mechanical_checks.py --files 08.140`: 133 resolved, 0 unresolved; `undefined_terms.py --no-corpus --scope 8.140`: tier A 0 in §8.140; `inbound_citations.py` on §8.140 C1–C3 and AG7: citing lines only in §8.141 (C147, a draft written during this review), corrected in its rework.
