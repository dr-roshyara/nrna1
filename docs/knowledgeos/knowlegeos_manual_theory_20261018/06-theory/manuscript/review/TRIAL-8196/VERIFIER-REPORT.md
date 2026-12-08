# VERIFIER-REPORT

**Trial:** TRIAL-8196, Stage 2 (verification)

## Inputs checked (fact)

- **INVENTORY.md** sha256 is `89b285aa…5f85dec`, matching the frozen value. I did not change it.
- **TRIAL-ENTRIES.md** sha256 is `73b4eb3d…99047da`. This matches the value recorded in CHECK-B-RESULT.md.
- **CHECK-B-RESULT.md** reports F1–F6 PASS. This is the GE's reported result; I did not re-run the check.
- **The frozen copy does not cite the five sources.** `grep -rlE 'S073[1-6]|20260826-12|20260826-13'` over BOOK-FROZEN-B returned nothing.

## Scope and limits

- **What I checked:**
  - SF on all 98 entries, against the five sources. I read them in full in Stage 1 and re-checked the cited lines here where there was doubt.
  - CMP on all 150 edges:
    - 112 book or register edges, against the frozen copy. I read the target claim's heading line and searched the target claim block for the phrases each edge attributes to it. Where the edge says title-level, I read the title only.
    - 38 entry-to-entry edges, against the sources.
- **What I did not check:**
  - Whole sections, and secondary citations inside edges that I did not open: §5.4, §8.35 C4, §8.75 C4, §8.93, §8.134 C3, §8.151 C2, §8.183 C4, §8.14, §8.143.
  - Gita quotations; there is no text available.
  - Index positions; INCLUDED-CORPUS.tsv is not permitted.
  - Conformance with `SCHEMA-D1-D2.md`, which is not on my permitted list.
  - The settlement status of the cited sections.
- **What the tool record shows:** two other things the audit should see:
  - I listed directories inside the authorised folder BOOK-FROZEN-B.
  - I opened INVENTORY.md only through `sha256sum`.
- **Labels:** Fact = verified on the text. Int = my interpretation. I do not reconcile any difference, and I do not write theory.

---

## 1. Inventory dispositions (137 items)

Totals: 124 matched, 7 omissions requiring correction, 4 retained as unresolved, 2 not assessable claims.

### S0731

**Matched (22):**

| Inventory item | Register entry |
|---|---|
| 01 | RI-S0731-2 |
| 02 | -3 |
| 03 | -4 |
| 04 | -5 |
| 05 | -6, -7 |
| 06 | -8, -9 |
| 07 | -10 |
| 08 | -11 |
| 09 | -12 |
| 10 | -13 |
| 11 | -14 |
| 12 | -15 |
| 13 | -16 |
| 14 | -17 |
| 15 | -1 |
| 16 | -1 (assessment), E002 |
| 17 | -4 |
| 18 | -2, -17 |
| 19 | -1 (reconstruction: "asserted, not argued") |
| 21 | E012 |
| 24 | -10 (readings a and b) |
| 25 | -6, -16, -17 (assessments) |

**Omissions requiring correction (3):**

- **I-S0731-20.** RI-S0731-5's claim text lists "the Knower itself" (L118) beside "the Knower's perspective on Ω" (L124). The entry records no within-source tension between them.
- **I-S0731-22.** At L192, Ω is equated with "the Knower's perspective", against L124. This is not recorded; E017 records only the resolve/preserve tension.
- **I-S0731-23.** L71 implies the system is the Knower. This bears on F-T1 line (a) and is not recorded.

### S0733

**Matched (40):**

| Inventory item | Register entry |
|---|---|
| 01 | RI-S0733-1 |
| 03 | -2 |
| 04 | -22 |
| 05 | -3 |
| 06 | -4 |
| 07, 08 | -5 |
| 09 | -6 |
| 10 | -7 |
| 11 | -8 |
| 12 | -9 |
| 13 | -9, -10 |
| 14 | -9 (same finding) |
| 15 | -11, -12 (the L495–507 chain is not entered separately; minor) |
| 16 | -13 |
| 17 | -14 |
| 18 | -15 |
| 19 | -16 |
| 20 | -17, -18 |
| 21 | -19 |
| 22 | -20, -21 |
| 23 | -23 |
| 24 | -24 |
| 25 | -25 |
| 26 | -26 |
| 27 | -27 |
| 28 | -28 |
| 29 | -29 |
| 30 | -30 |
| 31 | -31 |
| 32 | -32 |
| 33 | -33 |
| 34 | -34 |
| 35 | -35 |
| 36 | -36, plus the main-point map |
| 37 | -3, -4, -27 |
| 39 | -37 (i) |
| 40 | -37 (ii) |
| 42 | -38 |
| 44 | -1 |

**Not an assessable claim (1):** I-S0733-02, the identity of the uploaded synthesis. It is a provenance question, recorded under "Batch lineage".

**Omissions requiring correction (2):**

- **I-S0733-38.** Part B states Fact (L1598) and Reason (L1630) as "Newly defined". Part A marks Fact "not yet final" (L381).
- **I-S0733-43.** Part B adds "Truth = Correspondence with reality" (L1686). This is not recorded. See V-02.

**Retained as unresolved (1):** I-S0733-41, Ω as an uncounted fifth fundamental. Low significance; the register neither records nor contradicts it.

### S0734

**Matched (31):**

| Inventory item | Register entry |
|---|---|
| 01 | RI-S0734-1 |
| 03 | -2 |
| 04 | -3 |
| 05 | -4 |
| 06, 07 | -5 |
| 08 | -6 |
| 09 | -7 |
| 10 | -8 |
| 11 | -9 |
| 12 | -10 |
| 13 | -11 |
| 14 | -12 |
| 15 | -13 |
| 16 | -14 |
| 17 | -15 |
| 18 | -16 |
| 19 | -17 |
| 20 | -18 |
| 21 | -19 |
| 22 | -20 |
| 23 | -21 |
| 24 | -22 |
| 25 | -23 |
| 26 | -24 |
| 28 | -25 |
| 29 | -26 |
| 30 | -27 |
| 31 | -28 |
| 32 | E122 (the Relationship omission; Reality's absence from the primitives is not recorded, minor) |
| 34 | -12 (assessment), F-T3 |

**Not an assessable claim (1):** I-S0734-02, the count 10/25/8. It is a count, recorded in the reconstruction.

**Omission requiring correction (1):** I-S0734-27. There is no `alternative` edge between RI-S0733-20 (four Zero boundaries) and RI-S0734-24 (nine Zero statuses), which are competing taxonomies.

**Retained as unresolved (1):** I-S0734-33. The register reads RI-S0734-12 as a restatement of RI-S0733-4 (E095). My inventory reads it as a status-label conflict. This is a difference of interpretation and stays open.

### S0735

**Matched (16):**

| Inventory item | Register entry |
|---|---|
| 01, 02, 03 | RI-S0735-1 |
| 04 | -2 |
| 05 | -4 |
| 06 | -3 |
| 07 | -7 |
| 08 | -7 assessment (1) (same finding) |
| 09 | -5, -6, -7 |
| 10 | -1, -2, -5, -6 |
| 11 | -8 |
| 12 | E125 |
| 13 | -1 assessment (2) |
| 14 | E136 |
| 17 | -1 assessment (3) |
| 18 | -2, -6 |

**Omission requiring correction (1):** I-S0735-15. S0731 L433 ("a system that acts") against S0735's instrument has no edge. RI-S0731-17 keeps only the non-ownership residue.

**Retained as unresolved (1):** I-S0735-16, where dimensions are placed in the S0735 diagram. My judgement only; low significance.

### S0736

**Matched (15):**

| Inventory item | Register entry |
|---|---|
| 01 | RI-S0735-9 |
| 02, 03 | -10 |
| 04 | -9, RI-S0733-1 |
| 05, 06 | -11 |
| 07 | -12, E144 |
| 08 | -13 |
| 09, 10 | -14 |
| 11 | -15 |
| 12 | E123, E141 |
| 13 | E002, E149 (the S0733 part only through RI-S0733-1) |
| 15 | -15 assessment |
| 16 | -14 assessment |

**Retained as unresolved (1):** I-S0736-14, the criterion for an "authoritative" translation. It is an open question in the source, not a claim.

### Self-correction (fact)

My inventory missed that S0734 L353 ("The previous analysis") refers to S0733. The register's batch lineage is correct on this. The inventory stays unchanged.

---

## 2. Parts

- **V-01. S0731 part map (15 parts).** Supported within the stated scope.
  - The boundaries match the file's question sections (L1–40, L44–71 … L416–435, L439–454). The gaps are separators only.
  - P15 as a digest holds. "(K_t)" in row Q1 (L443) also appears in the body (L191, L408).
- **V-02. S0733 part map (17 parts).** Partially verified.
  - All boundaries hold: A0 L1–12 … A14 L1394–1512, the separator at L1513, B1 L1514–1965.
  - B1's rationale ("otherwise no claim: a digest … adding nothing") is contradicted by the text:
    - Part B states Fact and Reason as "Newly defined" (L1598, L1630), against Part A's "not yet final" (L381).
    - It adds Truth = "Correspondence with reality" (L1686) and short definitions of completeness, confidence, sufficiency and priority (L1664–1669). Only the last of these is recorded, at RI-S0733-10.
  - The source record says Part B "differs from Part A in three places" (L352 of the register). RI-S0733-37 says "twice". The register is inconsistent with itself.
  - Classification: confirmed source-fidelity error in the rationale and the count.
- **V-03. S0734 part map (12 parts).** Supported. The boundaries match §§ (P0 L1–9 … P11 L1315–1323), and the P1–P9 crossing is stated.
- **V-04. S0735 part map (15 parts).** Supported. The boundaries and both separators (L257, L514) hold. The copies were verified by `diff` in Stage 1.
  - The lineage remark that the entries sit "at its first occurrence in index order" is inconclusive. The register itself says index positions are not available, so the order assumed is S-ID order. Insufficient evidence to decide.
- **V-05. S0736 part map (1 part).** Supported. Byte-identity was verified in Stage 1 (`diff`, no difference).
- **V-06. Closing counts.** Supported (fact, by script):
  - 98 entries (17/38/28/15/0);
  - 150 edges: restatement 77, contradiction 37, alternative 20, extension 16, new candidate 0;
  - 60 parts.

---

## 3. SF and CMP

### SF (98 entries)

Totals: 93 supported within the stated scope, 3 partially verified, 2 contradicted.

- **Scope:** claim text, quotations and line ranges against the sources. The Gita wording itself was not checked.
- **V-07. Supported within the stated scope (93):** every entry not named in V-08 to V-12.
- **V-08. RI-S0731-2.** Partially verified; difference of interpretation.
  - The entry's own words, "the lens device, not an identity", leave out S0731's boxed identity form "Lord = the whole of which our knowledge is a partial projection" (L32) and L426.
  - The quotations themselves are accurate.
- **V-09. RI-S0731-3.** The claim is supported. The assessment's "unresolved between the two readings" is contradicted by evidence the entry did not consider:
  - S0731 L191: "Exist **within the field** (K_t)";
  - S0731 L408: "**The Field** (knowledge state, K_t)".
  
  The body, not only the box (L62) and the summary row (L443), equates the field with K_t. Classification: confirmed source-fidelity error in the evidence base of the assessment.
- **V-10. RI-S0733-11.** The claim is supported. Its remark "a notation slip" is a difference of interpretation: "RequiredVersion ≥ 3.85" constrains a variable, and the rule "Version < RequiredVersion" is consistent with it (S0733 L551–563).
- **V-11. RI-S0734-5.** Confirmed source-fidelity error (minor). The quotation reads "We don't know yet"; the source at L296 has "We don't yet know."
- **V-12. RI-S0734-9.** Partially verified; difference of interpretation. The entry states "P = 1 and P = 0 under the same C, T is one" as an assertion. The source poses it as a question (S0734 L457–475, "Is it … ?").
- **V-13. Batch lineage and the S0735 lineage remark ("the file was extended after its stamp").** Both are labelled [Int]. Inconclusive.
  - The S0734-reads-S0731-and-S0733 chain is supported: all six quotations were found, and so was L353.

### CMP (150 edges)

E-numbers follow the order of the edges in TRIAL-ENTRIES.md.

**Totals:** 129 supported within the stated scope, 12 partially verified, 4 contradicted by identified evidence, 1 unsupported by the presented evidence, 4 inconclusive.

- **V-14. Supported within the stated scope (129):**
  - 37 of the 38 entry-to-entry edges (all except E119);
  - 92 of the 112 book edges (all except those in V-15 to V-29).
  
  For these, the attributed text was found in the named target. Key strings located:
  - §8.184 C2: "No lens is allowed to define the object it is examining".
  - §8.193 C1 (L26–33): the lens device, the trustee "without claiming ontological ownership", Knower ≠ Knowing ≠ Known, Zero "the boundary of what our current representation fails to contain".
  - §8.193 C2 (L37, L43): "preserve the witness" with no referent, KnowledgeState ≠ Knower, the lifecycle chain, "Ingestion is not knowledge".
  - §8.195 C3 (L60–66): S* kept from K*(S), the existential-statement step, truth against determination, the five probabilities, actual/demonstrated/apparent completeness.
  - §8.194 C2 and C3: ZI-09 the contested class, ZI-07, "the sources' stated hypothesis".
  - §8.192 C1 to C3: the dimension definition, Assertion, Dimension ≠ Statement, E-kinds.
  - §8.191 C1 to C3.
  - §8.190 C1 to C4: "not CON-0156's case" (see V-17), the typed gap relative to a contract, "detects, never decides".
  - §8.189 C1, C2, C4: S0703's must-do L164.
  - §8.188 C1, C3, C4: "the fact is not produced merely from the observation".
  - §8.170 C1 and C2; §8.147 C1.
  - §9.18 L111 (producer, bases, about, polarity, scope, act time) and L67 (contested).
  - §9.9 T-a; §9.20 Th1; §1.14.3-1 (the role table); THEORY-MAP L5 and L31 (A1).
  - The titles of §1.1, §1.3, §8.26, §8.42, §8.126, §8.144 and §8.155.
  - §8.153 L82: "S0581's lens roles (… Krishna) … outside the kernel corpus (§8.151 C4)".
- **V-15. E050, RI-S0733-16 → CON-0237.** Contradicted; confirmed comparison error (homonym). CON-0237's meaning is "Resolving a **concurrent-append** conflict by **silently** choosing a side … is forbidden", which is about appends to the record, not about conflicting evidence on content.
- **V-16. E014 (RI-S0731-8) and E049 (RI-S0733-15).** Partially verified. The §8.189 C4 part is supported. The CON-0237 part is the error in V-15.
- **V-17. E062, RI-S0733-26 → CON-0156 "and §8.190 C3, … 'a change of evidence'".** Contradicted; confirmed comparison error.
  - §8.190 C3 (L50) classifies the Monday–Tuesday case as "a change of evidence, **not CON-0156's case**".
  - CON-0156 requires "a later act that changes the world".
  - The edge quotes §8.190 C3 selectively. S0733's own example (L1062–1088) is the Monday–Tuesday dependency discovery.
- **V-18. E055 (RI-S0733-20) and E094 (RI-S0734-11) → "§8.195 C3", "S0730's third, relationship incompleteness".** Contradicted; confirmed comparison error in the locator and the attribution.
  - The clause is in §8.195 **C2** (L47), in the S0724/S0729 context ("a third kind only if some relationships are not dimensions, which S0729 leaves open (L176)").
  - It is not in C3 (S0730). The substance of the relation is supported.
- **V-19. E091, RI-S0734-9 → §2.4 and CON-0241.** Partially verified.
  - §2.4 is RM's taxonomy of **rule** conflicts (specializes, consistent, …). Reading it as propositional contradiction under context is a difference of interpretation.
  - CON-0241 is about "two contents at one sequence position" in a record merge. Using it here is a confirmed comparison error (homonym).
- **V-20. E096, RI-S0734-12 → CON-0064.** Unsupported by the presented evidence; difference of interpretation. CON-0064 is "one order per relation type on the archetypes" (VALIDATED). S0734 claims that relationships cannot be derived from their relata. No restatement is shown.
- **V-21. E145, RI-S0735-12 → §8.153 L82.** Inconclusive; insufficient evidence to decide. Only the label "Krishna" matches; the lens definitions are outside the kernel corpus (§8.151 C4). A shared label does not show a restatement, as the entry itself concedes.
- **V-22. E026 (RI-S0731-14) and E124 (RI-S0735-1) → §8.193 C2.** Partially verified; difference of interpretation. In §8.193 C2, S0720's witness is **Ω** ("Ω 'the witness' (L363)"), not a Knower distinct from Ω. The KnowledgeState ≠ Knower part is supported.
- **V-23. E003, RI-S0731-2 → §8.193 C1.** Partially verified; difference of interpretation. S0731 also uses the identity form (L32), which the book treats as "a rival within the line … withdrawn" (§8.195 C1, L32–34). The register has no edge to §8.195 C1.
- **V-24. E007, RI-S0731-4 → §8.194 C3.** Partially verified. The target text is supported. "Restatement" understates a change of standing: the book records a hypothesis, while S0731 asserts a fact. Difference of interpretation.
- **V-25. E047, RI-S0733-13 → CON-0217.** Partially verified; difference of interpretation. I read the register row: subject, epistemic status, provenance, reproducibility. A "quality" axis may overlap with epistemic status, so "extension" is not shown. The entry itself marks this as not read.
- **V-26. E076, RI-S0733-38 → §1.1.** Partially verified; difference of interpretation. §1.1 separates knowledge from capabilities; S0733 Part B is about decision and will.
- **V-27. E092, RI-S0734-10 → §8.192 C1.** Partially verified. The target also says S0712's Assertion is "**not well posed**" (no criterion), and the edge omits this. Difference of interpretation.
- **V-28. E098, RI-S0734-14 → §8.190 C3 / §8.155.** Partially verified. The §8.190 C3 timelines are supported. "Three things in D" is not in §8.155's title, which reads "three temporal questions kept apart". Difference of interpretation.
- **V-29. E119, RI-S0734-27 → RI-S0733-32.** Partially verified. The P (purpose) that is replaced by M is in S0733 §2 (L98), not in its pipeline (L1279–1316). Difference of interpretation.
- **V-30. Title-level edges.**
  - E046 (§8.50 C1), E097 (§8.138) and E103 (§9.16): inconclusive. The headings match; the claims were not read whole, by me or by the Professor. Insufficient evidence to decide the relation kind.
  - E107 (§8.42): supported at title level.
- **V-31. Concept tags (CMP on the Concepts field, not edges).**
  - Contradicted; confirmed comparison errors (homonyms):
    - CON-0001 on RI-S0733-5 is "nature (dimension)", what kind of thing an item is, not the general concept of dimension.
    - CON-0086 on RI-S0734-13 is "context type", instances of bounded contexts, not epistemic context.
  - Unsupported: CON-0228 on RI-S0734-24 (absence of a field concluded, about identity binding).
  - Note: CON-0109, which is **INVALID**, is tagged on RI-S0734-4 without its status.
- **V-32. Omitted relations (omissions requiring correction).**
  - RI-S0733-20 ↔ RI-S0734-24 (alternative Zero taxonomies);
  - RI-S0731-17 ↔ RI-S0735-2 ("acts" against "instrument");
  - RI-S0731-2 → §8.195 C1 (the identity form).
  
  The Professor does not mark these "not searched", so the register states them neither as absent nor as unsearched.

---

## 4. LOG, FORM, EMP, NOV

### LOG (deductions and contradiction edges)

Totals: 25 supported within the stated scope, 2 partially verified, 1 unsupported, 7 inconclusive.

- **V-33. RI-S0733-9, the Arjuna derivation critique [Ded].** Supported within scope. "Knowledge present but not sufficient for action" (L391–393) and "incomplete knowledge can be sufficient for decision" (L431–449) do not entail each other. Independently matches my I-S0733-14.
- **V-34. RI-S0734-20, assessment.** "Authorized but poorly evidenced … suggests legitimate yet weak" is unsupported by the presented evidence. S0734 L958–962 lists the case to illustrate Truth ≠ Legitimacy and does not say whether it is legitimate. The claim is untouched.
- **V-35. RI-S0733-3, "the same observation two observations under two purposes".** Partially verified. The inference is valid only if observations are identified by tuple equality, a premise the entry does not state.
- **V-36. RI-S0734-28, "the six not independent (Value is the value of a Dimension)".** Partially verified. "Not shown sufficient" is supported (no derivation in L1315–1323). Dependence of Value on Dimension does not by itself stop both being primitives.
- **V-37. Contradiction and within-source edges: supported within scope.**
  - E004, E005, E006: given V-09.
  - E012 (L155 against L377).
  - E016, E017.
  - E022 (L537–551 against L270–288).
  - E035 (L98 against L968).
  - E051 and E116 (S0733 L774; S0734 L1114 against §8.194 C2 ZI-09).
  - E074, E075 (L1716–1721, L1881 against L1365, L1227).
  - E078, E080, E082, E093, E108, E114.
  - E122 (L595–646 against L1319).
  - E123 and E141.
  - E136 (S0735 L166 against S0733 L1366).
  - E149.
- **V-38. Contradiction edges that hold only under a stated reading: inconclusive as to which reading the source holds.**
  - E019 (reading b of "purification");
  - E023 and E024 (legitimacy = standing, or a homonym; the entry leaves this open);
  - E039 (sum = reduction, or necessary conditions);
  - E106 (same homonym question as E023).
  
  The logic is valid under each stated reading.
- **V-39. Other assessments: supported within scope.**
  - RI-S0731-11 is self-defeating under the strict reading.
  - RI-S0733-5 against -20: Zero-3 is subsumed if a relationship is a dimension.
  - RI-S0734-3: "ideal/actual values" at L86 mixes the normative and the descriptive.
  - RI-S0734-27 against -24: Conflict is a determination value at L1271 and a Zero status at L1114.
  - RI-S0735-7: the premise "K_t = the Knower" appears in none of the five sources (my I-S0735-08 found the same), and KnowledgeOS(K_t) would take a mental state under the literal reading.
  - RI-S0735-11: four levels, then "level 5".
  - RI-S0734-9: the observer-identity consequence, conditional on "perhaps".

### FORM (only where an entry claims or requests it)

- **V-40. RI-S0733-21 / E057.** Partially verified.
  - The book's step (§8.195 C3, L66, de dicto against de re) is valid under its stated reading.
  - Whether S0733's "d ∉ D_t" (L883–887) has a bound or a free d cannot be decided from the text. Inconclusive on that point.
- **V-41. RI-S0735-3 / E130.** Supported within scope. S0735 L127 names "Potential dimension Y". Under §8.195 C3, a named candidate of uncertain membership is a hypothesis. The entry's counter-reading is recorded.
- **V-42. RI-S0733-28, S*_t − K_t.** Supported within scope. S*_t is a 4-tuple (L1137–1143) and K_t an 8-tuple (L1100–1113); subtraction is undefined across them. S0733 says "conceptually" (L1159).
- **V-43. RI-S0734-16, D_t = D* unattainable for finite D_t if D* is infinite.** Supported; trivial cardinality. S0734 does not itself assert that D* is infinite, as the entry notes.

### EMP

- **V-44.** No entry claims an empirical result. Nothing to check.

### NOV

- **V-45.** No *new candidate* relation is recorded, so there is no NOV object.
  - I re-ran the Professor's reported searches in the frozen copy. All four reproduce as reported:
    - "knowledge quality|quality of knowledge": 3 hits, all §8.57;
    - "lens provenance|which lens": 2 hits, §8.175;
    - "Understanding": 40 sections;
    - "Knower Lens|Observer Lens": nothing found by this search.
  - These are "nothing found by this search" results, not novelty findings. Novelty stays unsearched, as the register says.

---

## Count of findings (V-01 to V-45)

| Kind | Findings | Outcomes |
|---|---|---|
| Parts | V-01 to V-06 (6) | 5 supported, 1 partially verified (V-02) |
| SF | V-07 to V-13 (7) | V-07 supported (93 entries); V-08, V-10, V-12 partially verified; V-09, V-11 contradicted; V-13 inconclusive |
| CMP | V-14 to V-32 (19) | Edges: 129 supported, 12 partially verified, 4 contradicted (E050, E055, E062, E094), 1 unsupported (E096), 4 inconclusive (E046, E097, E103, E145). V-31 concept tags: 2 contradicted, 1 unsupported, 1 note. V-32: 3 omitted relations |
| LOG | V-33 to V-39 (7) | Supported V-33, V-37, V-39; partially verified V-35, V-36; unsupported V-34; inconclusive V-38 |
| FORM | V-40 to V-43 (4) | 3 supported, 1 partially verified |
| EMP | V-44 (1) | no object |
| NOV | V-45 (1) | no object; searches reproduced |

**How the differences classify:**

- **Confirmed source-fidelity errors (3):** V-02 (part-map rationale and count), V-09, V-11.
- **Confirmed comparison errors (6):** E050, E055, E062 and E094, plus the CON-0237 part of E014 and E049, and the CON-0241 part of E091.
- **Concept-tag errors:** CON-0001 and CON-0086, reported separately at V-31.
- **Differences of interpretation (14):**
  - SF: V-08, V-10, V-12;
  - CMP: E003, E007, E026, E047, E076, E092, E096, E098, E119, E124, and the §2.4 part of E091.
- **Insufficient evidence to decide (6):** V-04's index order, V-13, E046, E097, E103, E145.
- **Unresolved disagreement:** none recorded.

**Inventory dispositions:** 124 matched, 7 omissions requiring correction, 4 retained as unresolved, 2 not assessable (137 in total).

---

## Files opened

**Sources** (read in full in Stage 1; specific lines grepped in Stage 2):

- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory/20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md
- …/phase_measure_theory/20260826-122156_most-important-discovery-of-the-round.md
- …/phase_measure_theory/20260826-122435_remaining-undefined-things-in-the-model.md
- …/phase_measure_theory/20260826-123719_cleaner-formulation-for-knowledgeos.md
- …/phase_measure_theory/20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md

**Trial files:**

- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md (read in full)
- …/review/TRIAL-8196/INVENTORY.md (sha256sum only)
- /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/00-access/trials/TRIAL-8196/CHECK-B-RESULT.md (read in full; named by full path in the commission)

**Frozen copy** (…/review/TRIAL-8196/BOOK-FROZEN-B/):

- `tmp/tools/book_search.py` (run with `--help` and four lexical searches)
- `06-theory/CONCEPT-REGISTER.tsv` (header and rows for the cited CON-IDs)
- `06-theory/THEORY-MAP.md` (L1–12; grep for A1)
- In chapter_08, claim heading lines and searched claim blocks of:
  - 08.193, 08.195, 08.190, 08.192, 08.194, 08.188, 08.189, 08.191, 08.170, 08.181, 08.147, 08.184;
  - line 82 of 08.153; L9 of 08.135, L16 of 08.136, L22 of 08.137 (Krishna count only);
  - the C4 heading of 08.151;
  - claim headings of 08.50 and 08.49;
  - full-file grep of 08.188 for one phrase.
- In chapter_09: 09.18 (L67, L111), 09.20 (Th1 heading), 09.09 (T-a lines).
- In chapter_01: 01.14 (index and L299–312), the first lines of 01.01 and 01.03.
- In chapter_02: the first lines of 02.04.
- Directory listings: BOOK-FROZEN-B, `06-theory`, `tmp/tools`, `manuscript`, `chapter_01`, `chapter_02`, `chapter_09`, and filtered listings of `chapter_08`.

**Scratch** (outside the repository): /tmp/claude-1891886374/s/725670629544/scratchpad/edges.tsv and /tmp/claude-1891886374/s/725670629544/scratchpad/claim.py

## Commands run (all read-only)

1. `wc -l` and `sha256sum` on TRIAL-ENTRIES.md, INVENTORY.md and CHECK-B-RESULT.md.
2. `ls` of the frozen-copy folders; `book_search.py --help`.
3. awk extraction of the edges into scratch `edges.tsv`; tallies by kind, target and entry.
4. Wrote scratch `claim.py` (prints or searches a section's claim block); ran it on the claim blocks of §8.184, 8.188, 8.189, 8.190, 8.191, 8.192, 8.193, 8.194, 8.195, 8.170, 8.147 and 8.181.
5. `grep`/`awk` on CONCEPT-REGISTER.tsv rows: CON-0001, 0005, 0010, 0012, 0016, 0064, 0080, 0082, 0083, 0086, 0093, 0098, 0109, 0120, 0156, 0160, 0165, 0212, 0217, 0228, 0230, 0237, 0241, 0275.
6. `awk`/`grep` on §9.18 L67 and L111, §9.20, §9.9, §1.14 (and `sed` L299–312), §1.1, §1.3, §2.4, THEORY-MAP L1–12, §8.153 L82, §8.135, §8.136, §8.137, §8.151, §8.49, §8.50, §8.188 (phrase), and the §8.195 title line.
7. `book_search.py` with "knowledge quality|quality of knowledge", "lens provenance|which lens", "Understanding", and "Knower Lens|Observer Lens|Knower lens|Observer lens".
8. `grep -rlE 'S073[1-6]|20260826-12|20260826-13'` over BOOK-FROZEN-B (no files).
9. `sed`/`grep` on S0733 L1–1512 for "will" and on S0731 L1–454 for "K_t".
