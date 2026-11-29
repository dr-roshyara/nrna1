# C145 (S0509–S0513): step-8 record and checks (K7), before W's step 1

*The third O-2 trial window. Ledger rows follow TRIAL-DESIGN §1; step 2 adds the inventory-to-row mapping of §3.*

- **Sources:** S0509–S0513, each read whole and closed with `close_source.py` full (during C144's review, W9). Quotations by script: 45, 0 mismatches.
- **Order:** from `close_source.py --position`. Eleven of 25 read since S0502.
- **W10:** recorded before the window with the open forks (`b4bed749f`). Reached, as input in prose: F13, F36, F37, T9-14, F6, F24, T9-21 with I-7, D-05's I2, and F15 (marginally).
- **Rework after C144's settlement (`6d57e6403`), before step 1 (W9):**
  - §8.138 cited as settled.
  - C144 W-01, W-13: the sources' hedges in L1–L3 ("My current hypothesis", "Strong hypothesis", "not necessarily the fundamental aggregate", "probably"); CON-0260 in L3; L3 agreed in form only.
  - C144 W-09: questions that create state (C1).
  - C144 W-02: a stored assessment keeps identity and D's fields only (C1).
  - C142 W-06, W-07: the pipelines enumerated (C2).
- **Pipelines, enumerated, by fenced arrow block and inline:**
  - **S0509 (5):** L173–201, L623–654 (kernel diagrams, §8.139.4); L686–688, L696–698 (lens chains, §8.139.4); L794–804 (knowledge-state sequence, a projection, C2 pipelines).
  - **S0510 (6):** L19–31 (unit, boundary, projection, C2); L54–70 (capability chain, §8.139.4); L213–231 (reality to assessment, C3); L382–389 (topic projections, ledger L3); L551–590 (architecture, §8.139.4); L608–614 (representation to assertion, C2, F37).
  - **S0511 (13):** L23–27 (analogy); L79–97 (elimination test, ledger L4); L133–143, L181–193 (assertion as an event, C2); L302–317 (current knowledge as a projection, ledger L3); L440–444, L454–458 (grounding, C3); L522–544 (representation to assessment, C3, no standing); L705–726 (fundamental against derived, §8.139.4); L752–764, L768–772 (method chains, §8.139.4); L801, L803 inline (the method's steps, ledger L4).
  - **S0512 (8):** L27–46 (classification by score, C2 pipelines); L170, L172 inline (T scoring); L186–198 (provenance chain, Q2 in form, C1); L214–222 (operations on an assertion, C2 pipelines); L226–230 (topic navigation, ledger L3); L410–419 (elimination, ledger L4); L556–587 (research phases, §8.139.4).
  - **S0513 (10):** L29–39 (rejected by the source, C2 pipelines); L45–83, L99–114, L142–168, L441–451, L455–467, L471–480 (truth, aboutness, ground and evidence kept apart, C3 and ledger L5); L126–132 (truthmaker rule rejected, C3); L229–252 (an open-ended space, §8.139.4); L494 inline (words to knowledge space, C3).
  - *42 sites. No chain confers standing.*
- **Standing checks, with line evidence (§8.139 places):**
  - Recent windows searched by term: header.
  - Count the source's items: five capabilities (S0509 L207–400); four boundaries (L509–603); ten kernel principles (S0510 L102–111); eighteen test cases (L728–745); dimensions I, N, R, T, P, G and D (S0512); seven necessity dimensions (S0513 L408–423).
  - Source words before a phrase used elsewhere: "kernel", "about", "ground", "boundary", "validity", "preservation" (homonyms).
  - Must-nevers and the trivial case: the sources' kernel is underdetermined, as in §8.137 C1 (C1, via the ten principles); no must-never is claimed here beyond "does not guarantee the world".
  - Queries that change the state (C142 W-04; C144 W-09): inquiry inside the kernel (C1).
  - A home holds the phrase cited for it (C144 W-01, W-13): §9.13 L81, §9.20 Th2 (L86), L113, §9.23.1, §8.17 C5 replaced by CON-0260, §8.126 C1, §8.123 C1, §8.48 C1, §9.18 L66–70, L111, §8.89 C4 and §1.5, each read.
  - Settled restrictions carried over (C144 W-02): C1.
  - Role tags for mappings: supporting/viewpoint (C144 W-10).
  - One voice: lineage; the books' author by role.
- **O-2 measures at the brief:** 159 lines; prose claims C1–C3; ledger rows 8 (L1–L8).
- **Mechanical checks:** `mechanical_checks.py --files 08.139`: 113 resolved, 0 unresolved. `undefined_terms.py --no-corpus --scope 08.139`: tier A 0 (at draft). `register_home_check.py`: 0 flags.

## Corrections at settlement (review C145; the lines above are kept as written)
- **W-01:** "Must-nevers and the trivial case: … (C1, via the ten principles)" is **false**: C1 had no trivial-case check. The sources' removal test meets CON-0099's trivial case, now in C2.
- **W-17:**
  - Ten claimed places were not in the section; they are now routed explicitly in C2's pipelines bullet.
  - Quotation counts: 39 at the first check (STAGE-TIMES), 45 at the brief, 72 after settlement, all matching.
  - The item count missed S0512's "five dimensions" against six or seven (now in the lineage).
- **Checks after settlement:** `mechanical_checks.py --files 08.139`: 133 resolved, 0 unresolved. `inbound_citations.py` on §8.139 C1–C3: claim-level lines only in §8.140 (a draft), whose points still hold.
