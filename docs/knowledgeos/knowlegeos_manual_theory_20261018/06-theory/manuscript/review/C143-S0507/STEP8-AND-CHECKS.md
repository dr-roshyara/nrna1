# C143 (S0507): step-8 record and checks (K7), before W's step 1

*The first O-2 trial window. Ledger rows follow TRIAL-DESIGN §1. Step 2 adds the inventory-to-row mapping of §3.*

- **Source:** S0507, read whole and closed with `close_source.py` full (during C142's review, W9). Tool quote check: 0 checked, 0 failed. **Quotes by script:** all 60 "(Lnn)" quotations of §8.137 match their source lines (±2 lines, normalised), after one anchor correction (L931–932) and one term that was unquoted because it is not a quotation. Tag/register problems: none.
- **Order:** from `close_source.py --position`. Five of 25 read since S0502.
- **W10:** recorded before the window (`W10-DEPENDENCY.md`, `da745f19f`) and checked in the section header. Item 3 (ii), D-05's I2, T9-14, T9-21 with I-7, and G7 are input only, in prose (O-2 §1).
- **Rework after C142's settlement (`2186e4d2d`), before step 1 (W9):**
  - §8.136 is cited as settled (header, §8.137.4, references). No claim relied on a passage C142 changed.
  - C142's lessons applied: W-04 (queries that change the state; none in S0507: its "Question" chain models a question, and no query changes the record); W-06 and W-07 (pipelines enumerated by one method and one reading); W-09 (the must-never cases).
- **Pipelines, enumerated, by fenced arrow block and inline** (C137 W-10; C142 W-06, W-07). §8.137 line numbers in brackets:
  - **status machine with no act:** L624–638 (C1, lifecycle);
  - **chains ending in a knowledge state the source calls derived:** L101–109, L998–1009, L1403–1413, L1591–1601, L1648–1658, L1887–1899, L2041–2083, L2987–3026 (C2, pipelines; ledger L8);
  - **rejected or questioned by the source:** L1395–1399 (document ↓ knowledge); L1847–1857 with L1861–1865 (no upgrade; ledger L9); L2726–2740 (transitions marked "?"; ledger L11); L2521–2527 (knowledge ↓ words, challenged; C3, tacit knowledge); L988–992 (Model A, not chosen; C3); L2606–2610 (statistical mapping, qualified by the source; ledger L14);
  - **producer's models, examples, estate records and lens lists:** L42–50; L134–154; L222–230; L328–332; L592–608 (authority by artifact kind; homonym "authority"); L1569–1579 (the estate's Observation → … → Governance; record); L1609–1620; L1903–1913 (lineage traced back; ledger L2 in form); L1988–1994 (ledger L12); L2346–2350; L2392–2398; L2402–2410; L2652–2658; the lens lists L1021–1033 and L2234 (§8.137.4).
  - *43 sites, with the lens lists counted per line: L1021–1033 is 13 inline sites and L2234 one.*
- **Standing checks, with line evidence (§8.137 line numbers):**
  - The same line's recent windows searched by term (C138 W-02): header L3.
  - Count the source's items (C138 W-03): eight discoveries (L13–22); ten hypotheses H1–H10; ten missing dimensions; 42 discovery questions; twelve kernel responsibilities (L1219–1232); ten core invariants (L1255–1283); seventeen non-collapses (L3064–3098); thirteen lenses (L1021–1033).
  - Source words before a phrase used elsewhere (C139 W-01): "superseded", "authority", "valid" as homonyms (lineage).
  - Reasons for non-observation against T9-15 (C139 W-03): not reached.
  - Must-nevers before the trivial case (C139 W-04; C142 W-09): C3, "The must-nevers".
  - A settled homonym stays a homonym (C140 W-01): "authority", "valid" (lineage).
  - Observation ≠ inference is a divergence for content (C140 W-03): C3.
  - Keeping history holds for entries and D's fields (C140 W-04): ledger L3.
  - Queries that change the state (C140 W-14; C142 W-04): none.
  - Architectures tagged application (C140 W-17): C1 and C2 roles; §8.137.4.
  - A home contains the phrase it is cited for (C140 W-15): §8.89 C4, §8.28 C1, §10.5 L125, §9.18 L67, L69–70, L100, L111, §9.13 L52, §9.10 Q3 and L93, §9.20 Th3 (L92), §8.88 C1, §10.3.2, §8.101 C1, §8.126 C1, C2, §8.46 C4 (via C142) and §1.5 checked before each row or claim.
  - Validity for content a homonym (C142 W-02): "valid" (lineage); C2's times.
  - Independence not carried within D (C142 W-03): nothing here claims counting.
  - One voice (§8.06 C1): lineage, parts (a)–(d).
  - Persons by role: the conversation's user; the assistants named only as the file labels them. No person is named.
- **O-2 measures at the brief:** section 151 lines; prose claims C1–C3; ledger rows 16 (L1–L16); each row's home read before the row was written.
- **Project-rule influence (D-T1):** none on content (header).
- **Mechanical checks:** `mechanical_checks.py --files 08.137`: 119 resolved, 0 unresolved; dups 0. `undefined_terms.py --no-corpus --scope 08.137`: tier A 0. `register_home_check.py`: 0 flags.

## Corrections at settlement (review C143; the lines above are kept as written)
- **W-14:** "seventeen non-collapses" is wrong: there are **eighteen** (L3064–3098, one every second line).
- **W-10:** "L1903–1913 (lineage traced back; ledger L2 in form)" is wrong. The lineage maps to Q2, the lineage of acts (§9.10 Q2; §8.46 C4); it is now in C1 and C2.
- **W-21:** (a)'s L101–109 ("a modelling lens") and Model B (L998–1009) are not read as derived; they now have their own disposition. The other six knowledge-state chains are unchanged. W confirmed the 43 sites.
- **W's mechanical count** (121 resolved against 119 here): not explained; after settlement the tool gives 179 resolved, 0 unresolved, on the settled text.
- **Checks after settlement:** quotations by script: 74, 0 mismatches. `mechanical_checks.py --files 08.137`: 179 resolved, 0 unresolved. `inbound_citations.py` on §8.137 C1–C3: no claim-level citing line.
