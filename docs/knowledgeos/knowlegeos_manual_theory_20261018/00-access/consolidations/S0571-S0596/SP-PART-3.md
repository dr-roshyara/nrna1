# Consolidation S0571–S0596: settlement proposal, Part 3 (§8.154–§8.155 and their restatements; reviewers D and D2)

*2026-12-01. The Professor (a fork drafting Part 3; nothing applied). HEAD at drafting: `dbeec0190`.*

**Inputs:**
- `REPORT-D.md` (sha256 in `SHA256-REPORT-D.txt`, `68df22b0…`);
- `REPORT-D2.md` (`SHA256-REPORT-D2.txt`, `c30da764…`);
- `INTEGRATION-REPORT.md` (`SHA256-INTEGRATION.txt`, `d3134250…`; `06deaa0b9`), the accepted basis;
- window records: `C160-S0583-S0586/REVIEW-REPORT.md` (`2f40d773…`) and `SETTLEMENT.md`; `C161-S0587-S0596/REVIEW-REPORT-W1.md` (`708d4f1d…`), `REVIEW-REPORT-W2.md` (`952809ed…`) and `SETTLEMENT.md`; the `SETTLEMENT.md` files of C157–C159 (for the base rate in §3 only).

**Line numbers** are the working book's. They equal the frozen copy's: `diff -rq` of the manuscript, the map and the register showed no difference.

**Lines checked by me** (beyond the reports):
- the whole of §8.154 and §8.155; index L169–170; THEORY-MAP L328–329 and L504–505; 08.SUMMARY L297–320; 08.99 L250–255.
- **Homes:** §8.148 C1 (L31, L35) and C3 (L50, L73); §1.13.2 (L58–62, L66–76); §2.7 L19; §9.18 L69 and L91; §9.13 L85; §8.146 L50; §8.04 L7 and C3 (L32); §8.120 C3 (L78); §8.141 C2 (L88); §8.121 L97; §8.138 L131; §8.28 L95; §8.150 L41; §8.151 C2 (L63) and §8.153 C1 (L47) headers.
- **Sources, through CORPUS-ALLOWED.tsv:** S0589 L17–41; S0592 L23–28; S0591 L20–32; S0594 L37–41 and L77–81; S0588 L58–63; S0590 L29–33; S0583 L286–302; S0586 L33–46, L56–60, L72 and L116–121; S0585 L183–193 and L213. Allowed-list rows: 110525 = S0508; 103542 = S0507; 113243 = S0510; 162824 = S0561; 205757 = S0162.

**Conventions:**
- Every proposed edit keeps the claim's qualifiers, its scope and its provenance, and the line between what a source asserts (Src) and what the book derives (Ded/Int). It does not widen a finding into a theory change.
- "Coordinate" marks a line that Part 2 also edits. It must be edited once.
- Each changed chapter file needs a dated 08.99 row at stage 2. Dated change-log rows are annotated, never rewritten (ES-004.3).

---

## 1. Confirmed corrections

### 1.1 High

### D-01 = D2-01 (high; integration C, "missed home (home misapplied)"; REPORT-D §2 D-01, REPORT-D2 §2 D2-01; integration §2, §9)

- **Location:** §8.155 C1, bullet *"0/20"*, L37.
- **Current text:** "S0589's two kinds of zero (L33) are the book's "not represented" kept from "not attested" (§8.148 C1)."
- **Proposed text:** "S0589's two kinds of zero (L33) meet, in direction, a distinction the book draws. One is absence of the means of expression: something D has no kind or field for, as with the lifecycle-status axis that has no field (§8.148 C3). The other is absence of a value, "not attested": an admitted kind with no live entry (§9.18 L69). §8.148 C1 maps S0563's "not represented" in form to "not attested", which is the second kind only."
- **Evidence and reasoning:**
  - §8.148 L35: S0563's "neither P nor ¬P is represented/known" "agrees in form with 'not attested': no evidence entry about the item is live (§9.18 L69)". The cited home therefore *identifies* "not represented" with "not attested"; it does not keep them apart. The current sentence states the opposite of its home.
  - S0589 L33 distinguishes "*absence of the means of expression*" from "*absence of a value*", and L19 calls the first a schema-level fact.
  - §8.148 C3 (L50) and L73 hold "a lifecycle-status axis with no field": the book's instance of something D cannot express.
  - The level "in direction" is the Professor's choice (open question 1).
- **R3:**
  - The integration (§4) and I agree that nothing cites this sentence.
  - Index L170, THEORY-MAP L329 and block 11 L318 say only "a census, not a rate". They stay true.
  - 08.99 L251 and L255 are history and stay.
- **Origin:** settlement W1-03 (C161). See §3.
- **Change-log row:** 08.99, §8.155.

### 1.2 §8.154 (normal)

### D-03 = D2-11 (normal; integration C, "missed home"; REPORT-D D-03, REPORT-D2 D2-11)

- **Location:** §8.154 C1, *The temptations*, T-5, L45.
- **Current text:** "Its plural-readings half, S0510's neighbour 110525's Interpretation entity with "ambiguity cannot be silently discarded" (S0586 L120–121), has no kind in D;"
- **Proposed text:** "Its plural-readings half, S0508's Interpretation entity (110525) with "ambiguity cannot be silently discarded" (S0586 L120–121), has no kind in D. The invariant was read at §8.138.3 (CON-0221, agreed in direction only: the source's ambiguity is a question's interpretation, not a recorded status);"
- **Evidence and reasoning:**
  - The allowed list gives 110525 = S0508, 103542 = S0507 and 113243 = S0510. S0586 L116 confirms "`110525` `[A]`".
  - §8.138 L131: "S0508 L1212 | ambiguity cannot be silently discarded | CON-0221 … | agreed in direction only".
- **R3:** none. Index L169 and map L328 do not name it.
- **Origin:** settlement-marked text (W-01). The C160 review's W-01 wrote "110525's `Interpretation` entity" without "S0510's neighbour", so the wrong ID entered at drafting or at settlement. The record cannot tell which.

### D-04 (+ D2-18, verdict part) (normal; integration C, "dropped qualifier"; REPORT-D D-04; qualifier flag H §8.154 C1 confirmed by D and D2)

- **Location:** §8.154 C1, *Status by act*, closing verdict, L41.
- **Current text:** "*Agreed in direction.*"
- **Proposed text:** "*As §8.145 C3: agreed with A1, in part against Q1's authorization; form against standing agreed.*"
- **Evidence and reasoning:**
  - The header (L40) carries "with its qualification (no grant named, in part against Q1's authorization)".
  - The home's verdict is "Agreed with A1; in part against Q1" (§8.145 L112).
  - The current verdict drops "in part", and "in direction" names a level that neither the header nor the home gives.
- **R3:** index L169 and map L328 are handled by D-09. 08.99 L254 is history.
- **Origin:** settlement W-02 (C160).

### D-05 + D2-13 (normal; integration M, "missed home + dropped qualifier"; REPORT-D D-05, REPORT-D2 D2-13)

- **Location:** §8.154 C1, *Empty folders*, L42; title L1.
- **Current text (L42):** "…agrees in direction with missing evidence not being negative evidence for evidence (§8.127 C1) and with a search miss not being an absence. *Agreed in direction.*"
- **Proposed text (L42):** "…agrees in direction with missing evidence not being negative evidence for evidence (§8.127 C1). It also agrees with §8.146 C3, which read the same estate folders (S0556's "RESERVED — Phase G, not started", as S0583 L291): one absence, two typed reasons, in direction with typed absence (with a gap), and absence kept apart from non-existence (§8.120 C3). And it agrees with a search miss not being an absence (§8.04 C3; §8.2). *Agreed in direction.*"
- **Current text (L1):** "an empty folder not evidence that a phase ran, agreed;"
- **Proposed text (L1):** "an empty folder not evidence that a phase ran, agreed in direction;"
- **Evidence and reasoning:**
  - §8.146 L50 reads S0556's "RESERVED — Phase G, not started"; S0583 L291 has the same row.
  - The search-miss clause has no home today. §8.04 C3 (L32: "An absence claim needs an untruncated search…", CON-0120) and §8.04 L7 ("§8.2 … search miss ≠ absence") hold it.
  - The title says "agreed" where the header (L40) and the verdict say "agreed in direction".
- **R3:** index L169 and map L328 state no agreement ("an empty folder not evidence"). They stay (integration §4).
- **Origin:** draft text (the review mark is absent).

### D-09 (the parts on §8.154; normal; integration M; REPORT-D D-09; D2-18 index part; qualifier flags R at index 169 and map 328 confirmed)

This finding covers restatements only. The text is given under §1.4.

### D-10 (normal; integration C, "dropped qualifier"; REPORT-D D-10)

- **Location:** §8.154 C1 header L40, and *The collisions* verdict L46.
- **Current text (L40):** "the collisions agreed;"
- **Proposed text (L40):** "the collisions agreed, "agent" in direction (§8.142 C2);"
- **Current text (L46):** "*Agreed.*"
- **Proposed text (L46):** "*Agreed; "agent" in direction.*"
- **Evidence and reasoning:** the body of L46 says "'agent' … agrees in direction with agents defined by participation". §8.142 C2 is "agreed in direction with A1 for standing".
- **R3:** none.
- **Origin:** draft text.

### D-11 (normal; integration C, "dropped qualifier"; REPORT-D D-11; integration §3 "Both": D-09/D2-18)

- **Location:** §8.154 C1 header L40. The restatements are under §1.4.
- **Current text:** "T-4 met by §8.140 C1 for side B and §8.121 C3 for side A;"
- **Proposed text:** "T-4 met by §8.140 C1 for side B and §8.121 C3 for side A, in part;"
- **Evidence and reasoning:** the body at L45 says side A holds "in part" ("context changes the value, not the identity"). §8.121 L97: "agrees in part with item identity".
- **R3:** index L169, map L328 and block 11 L315 take the same change (§1.4).
- **Origin:** settlement W-05 (header restated).

### D2-12 (normal; integration M; REPORT-D2 D2-12)

- **Location:** §8.154 C1, T-4 side A, L45.
- **Current text:** "as "context changes the value, not the identity" (§8.121 C3; §8.141 C2);"
- **Proposed text:** "as "context changes the value, not the identity" (§8.121 C3), with identity not reducible to the same properties, in direction for items (§8.141 C2);"
- **Evidence and reasoning:** the phrase is §8.121 C3's (L97). §8.141 C2 (L88) says "identity not reducible to the same properties, a divergence for evidence entries … and in direction for items". The integration chose "cite §8.141 C2 for its own content" over deleting it.
- **R3:** none. Map L328 cites §8.121 C3 only.
- **Origin:** draft text. The C160 review's W-05 quotes "(§8.121 C3; §8.141 C2)" as the draft's.

### D-21 (normal; integration C, "missed home"; REPORT-D D-21)

- **Location:** §8.154 C1, *The temptations*, L45.
- **Current text:** "T-3's third position as K-11 (§8.152 C2)."
- **Proposed text:** "T-3's third position, S0561 (162824), read directly at §8.147 C1, and as K-11 (§8.152 C2)."
- **Evidence and reasoning:** the allowed list gives 162824 = S0561. §8.147 C1 reads S0561 ("Knowledge not reduced to its ingredients…"; THEORY-MAP L321).
- **R3:** none.
- **Origin:** draft text.

### D2-14 (normal; integration C, "dropped qualifier"; REPORT-D2 D2-14)

- **Location:** §8.154 C1 header L40 and body L43. The restatements are under §1.4.
- **Current text (L40):** "status by a recorded act and the unlinked corpus, as §8.145 C3,"
- **Proposed text (L40):** "status by a recorded act and the kernel corpus almost unlinked (the 99 root documents not censused), as §8.145 C3,"
- **Current text (L43):** "One document in 141 cites another by ID,"
- **Proposed text (L43):** "One kernel-corpus document in 141 cites another by ID, and the 99 root-level documents "have never been censused" (S0583 L300–302),"
- **Evidence and reasoning:** S0583 L300–301: "the **99 root-level documents have never been censused.** Only the kernel corpus has." The headline is a kernel-corpus result.
- **R3:**
  - The title (L1) says "of the kernel corpus" and stays true.
  - Index L169, map L328 and block 11 L315 take the same change.
  - §8.145 C3 carries the same scope. It is out of scope here and is carried to its rotation (integration §4).
- **Origin:** settlement-marked header (W-02).

### D2-15 (normal; integration M, "overstated lineage"; REPORT-D2 D2-15)

- **Location:** §8.154.2 "Across the three", L36; a lineage clause added in C1, *An unlinked corpus*, L43. The map and block 11 are under §1.4.
- **Current text (L36):** "S0583 and S0586 are one classification effort with S0552 (its Phase B companion, S0583 L309), S0570, S0571 and S0577 (shared T-numbering, K-levels and strata; S0586 names the census as its companion, L6)."
- **Proposed text (L36):** "S0583 and S0586 are one classification effort with S0552 (the census's Phase B companion, S0583 L309) and S0570, both named with the census as companions by S0586 (L6); they share T-numbering and strata."
- **Proposed addition (end of L43, before the verdict):** "S0571 and S0577 belong to this effort by the book's own readings (§8.151.2; §8.152.2), not by these sources. S0577's K-1…K-11 are conception labels, a homonym of the census's K-levels (§8.152 C2)."
- **Evidence and reasoning:**
  - The integration found that S0586 L6 names the census, the cluster map (S0570) and the dependency map (S0552), not S0571 or S0577.
  - The S0552 part of the claim is settlement text and stays (integration §2: "D (S0552 part S)").
  - Book homes may not stand in .2, so the S0571/S0577 placement moves to the claims.
- **R3:** map L328 and the block 11 preface L299 take the same change. The preface is coordinated with Part 2's INT-02, in one edit.
- **Origin:** draft text, except S0552 (W-02).

### D2-16 (normal; integration C; REPORT-D2 D2-16)

- **Location:** §8.154 C1, *Slips in the sources*, L49.
- **Current text:** "says "all three K4" beside four documents (L42); "
- **Proposed text:** delete the clause. The other slips stay.
- **Evidence and reasoning:** S0586 L42 reads "`110248` K4 · `111730` K4 · `113243` K4 — **all three K4**". The fourth document of the row, `20260819-205757` (S0162), lies outside the kernel corpus and has no K-level (L35–38). This is not a slip.
- **R3:** none in the book. Record side: C160's primed-items list (Part K8, not this part).
- **Origin:** in the W-15 list. Whether the item came from the draft or from W-15 cannot be established (integration §12).

### D2-17 (normal; integration M, "R2"; REPORT-D2 D2-17)

- **Location:** §8.154.2, S0585 *Its mathematical claims*, L28.
- **Current text:** "a weaker inverse claim: participants with the same knowledge, "rational and transparent", have "some transformation that maps one information history to the other" (L191)."
- **Proposed text:** "the judgment's stronger claim, "If two participants have the same knowledge, they should have similar information histories" (quoted at L187), which the critique agrees "does not follow mathematically", and a weaker inverse claim: participants with the same knowledge, "rational and transparent", have "some transformation that maps one information history to the other" (L191)."
- **Evidence and reasoning:** "weaker" has no referent in the section. The stronger claim is quoted at S0585 L187, and L189 says "This is correct."
- **R3:** the header, index L169, map L328 and block 11 stay true.
- **Origin:** draft text.

### D-15 (a), (b) (normal; integration M, "role"; REPORT-D D-15)

- **(a) Location:** §8.154.5, L73.
  - **Current text:** "S0585's tiered recommendations (L291–314): regime methods (supporting/viewpoint)."
  - **Proposed text:** "S0585's tiered recommendations (L291–314): judgements on the critique's design candidates (application, rule (A))."
  - **Reasoning:** criterion 2 (object) comes before criterion 3, and their rejections are already application (W-12). The integration accepted this as arguable (open question 3).
- **(b) Location:** §8.154 C1 header roles, L40; §8.155 C3 header roles, L48; §8.155.5, L66.
  - **Proposed text, L40:** insert "the homonym splits of the collisions, supporting/notation;" before "the mappings, supporting/viewpoint".
  - **Proposed text, L48:** insert "the "mechanism" homonym, supporting/notation;" before "the mappings, supporting/viewpoint".
  - **Proposed text, L66:** "…as §8.31 C5's third sense of "mechanism" (supporting/notation)".
  - **Reasoning:** a homonym split is notation under the role criteria (ROLE-CLASSIFICATION-PROPOSAL §2). Confirmed by the integration.
- **R3:** none.
- **Origin:** settlement (W-12, W-13; W2-03).

### D-18 (normal; integration C, "homonym"; REPORT-D D-18)

- **Location:** §8.154 C2, *Invariance under regime change*, L56.
- **Current text:** ""The core remains invariant under regime changes" (L213) read as a candidate kernel invariant,"
- **Proposed text:** ""The core remains invariant under regime changes" (L213), where the source's "invariant" means stability under regime change (L213, L258), a homonym of a kernel invariant, read in the kernel's sense as a candidate kernel invariant,"
- **Evidence and reasoning:** S0585 L213: "The core remains invariant under regime changes; the regime provides mathematical tools for analyzing the core." This is stability under change of regime. Inventory B, S0585 item 9 [I], raised the same point.
- **R3:** none.
- **Origin:** settlement W-08.

### D-19 (normal; integration C; REPORT-D D-19; the integration's check 16 `diff`)

- **Location:** §8.154.2, S0585, L25.
- **Current text:** "a comparison showing only the last line's missing newline"
- **Proposed text:** "a comparison showing only a trailing space and a missing newline on the last line"
- **Evidence:** in the integration's `diff` of L475–946 against L1–472, only L472 against L946 differs: a trailing space, and "No newline at end of file".
- **R3:** none. §8.153 C2 and §8.154 C2 count the repeat once (integration §13).
- **Origin:** draft text.

### D-20 (normal; integration M; REPORT-D D-20)

- **Location:** §8.154 C1, *Slips*, L49.
- **Current text:** "counts "five arrivals" (L72) beside six documents (L58–59);"
- **Proposed text:** "counts "five arrivals" (L72) beside seven documents, six without the new 172121 (L58–59);"
- **Evidence:** S0586 L58–59 lists `../103255`, `../104148`, `../104251`, `164653`, `165635`, `125708` and the new `172121`: seven documents.
- **R3:** none.
- **Origin:** settlement W-15.

### D2-20 (normal; integration C; REPORT-D2 D2-20)

- **Location:** §8.154.1, item 3, L11.
- **Current text:** "its earlier homonyms are the same"
- **Proposed text:** "the four collisions are homonyms the book has already recorded"
- **R3:** none.
- **Origin:** settlement W-01.

### 1.3 §8.155 (normal)

### D-02 = D2-02 (normal; integration C, "missed home qualification"; REPORT-D D-02, REPORT-D2 D2-02)

- **Location:** §8.155 C2, *Report against record*, L41; header L40; title L1. The restatements are under §1.4.
- **Current text (L41):** "The class challenge holds; the figure itself is established by the book's own census (§1.13.2), which S0595's registers lacked (L66–71). *Agreed; the figure the book's.*"
- **Proposed text (L41):** "The class challenge holds. The book's own census of the current record found the validity, delegation and owner fields absent in all 144 records (§1.13.2-1). That finding has census strength within §1.13.2-3's limits: presence is partly structural, and the census is not an independent replication, since the 144 very likely include AMS's 20. AMS's 08-16 figure itself cannot be re-verified (§1.13.2-2). S0595's registers lacked this census (L66–71). *Agreed; the zero re-found in the current record; AMS's figure not re-verifiable.*"
- **Current text (L40):** "a report about persistence not persistence, agreed, the figure itself the book's census;"
- **Proposed text (L40):** "a report about persistence not persistence, agreed; the zero re-found in the current record by the book's census, AMS's figure not re-verifiable;"
- **Current text (L1):** "a report about persistence not persistence, the figure itself the book's census;"
- **Proposed text (L1):** "a report about persistence not persistence, the zero re-found in the current record by the book's census;"
- **Evidence and reasoning:**
  - §1.13 L66–67: "AMS's original counts cannot be independently re-verified, only the current state".
  - L69–74: "a census of the current record, not a sample … presence is partly structural … the 144 very likely include AMS's 20, so this is not an independent replication".
  - L62: validity, delegation and owner fields 0/144.
  - "The figure itself is established" claims more than the home allows.
- **R3:**
  - Index L170, map L329 and block 11 L319 take the same change (§1.4).
  - .1 item 3 (L11, "the book has counted the same zero itself") stays true.
  - 08.99 L255 is history.
- **Origin:** settlement W2-09. See §3.

### D-06 = D2-07 (normal; integration C, "missed home qualification"; REPORT-D D-06, REPORT-D2 D2-07)

- **Location:** §8.155 C3, *Determinism*, L52; header L48; title L1. The restatements are under §1.4.
- **Current text (L52):** "Execution determinism is denied, not merely unclaimed: the book scopes "identical inputs yield an identical result" to the formal analyser and calls it false for an AI stage (§2.7), in direction with S0594's Position B (L39). This is not a ruling on the estate's W:C-2. *Decision-level determinism on condition; execution determinism denied for AI stages.*"
- **Proposed text (L52):** "Execution determinism is denied, not merely unclaimed. The book scopes "identical inputs yield an identical result" to the formal analyser and calls it "false as stated" for an AI stage (§2.7). That is an [Int] from general machine-learning knowledge, not verified in this project. §2.7 also cautions that deterministic decoding can make repeated runs agree while hiding, not removing, the model's sensitivity to small input changes. This is in direction with S0594's Position B (L39), which is wider: knowledge systems in general "lack: deterministic execution". This is not a ruling on the estate's W:C-2. *Decision-level determinism on condition; execution determinism denied for AI stages (§2.7, Int).*"
- **Current text (L48):** "execution determinism denied for AI stages, in direction with S0594's Position B;"
- **Proposed text (L48):** "execution determinism denied for AI stages (§2.7, Int), in direction with S0594's wider Position B;"
- **Current text (L1):** "execution determinism denied for AI stages;"
- **Proposed text (L1):** "execution determinism denied for AI stages (§2.7, Int);"
- **Evidence and reasoning:**
  - §2.7 L19: "For an AI candidate stage it is false as stated. *(Int, general machine-learning knowledge, not verified in this project; marked in round 1.)* Deterministic decoding can make repeated runs agree…".
  - S0594 L39, Position B: "*Knowledge systems **lack: deterministic execution***". This is a claim about knowledge systems generally, not about AI stages.
- **R3:**
  - Index L170, map L329 and block 11 L320 add "(§2.7, Int)" (§1.4).
  - .4 L58 (T10-11 for C3's decision-level determinism) is not affected.
- **Origin:** settlement W2-01. See §3.

### D-16 = D2-08 (normal; integration C, "other (fidelity)"; REPORT-D D-16, REPORT-D2 D2-08)

- **Location:** §8.155 C3, *The boundary of "knowledge"*, item (c), L51.
- **Current text:** "(c) Against S0592 L28, item by item: Artifact not knowledge with §1.5; observation against evidence in direction with §9.18.5 (v); observation against inference a divergence for content (§8.137 C3)."
- **Proposed text:** "(c) Against S0592 L28, which bounds knowledge "against evidence, against observation, or against artifact", item by item. Knowledge against artifact agrees with §1.5 (knowledge is not its carrier). Knowledge against evidence and against observation meet no boundary in the book, which defines no knowledge (as (a)). The book's nearest statement, that an observation is one kind of evidence entry (§9.10 O2, via §9.18 L91), relates two of S0592's terms to each other, not to knowledge."
- **Evidence and reasoning:**
  - S0592 L28: "the baseline records that it cannot cleanly bound `Knowledge` **against evidence, against observation, or against artifact**". It names no inference, and it does not set observation against evidence.
  - §9.18.5 (v) is the wording rule for "not attested" (§9.18 L69). It is not a home for observation against evidence.
  - §9.10 O2 (§9.18 L91) gives "an evidence entry (an observation, a verification result, an adjudicated outcome)".
  - The inference clause has no source counterpart and is deleted.
- **R3:** no restatement carries (c). The verdict "*Agreed for the unclear boundary; a divergence for the elevation.*" stays.
- **Origin:** settlement W2-02. See §3.

### D-07 (normal; integration C, "missed home"; REPORT-D D-07)

- **Location:** §8.155 C2, *The upward pattern and the hierarchy*, L42.
- **Current text:** "S0588's rating of its own evidence as priority 1–3 (L19–21) does not hold, since its source is a brainstorming document relaying AMS's figures (§8.28 C4; §8.153 C3)."
- **Proposed text:** "S0588's rating of its own evidence as priority 1–3 (L19–21) does not hold, since its source is a brainstorming document relaying AMS's figures (§8.28 C4; §8.153 C3), as the book found earlier for S0189: under the estate's own hierarchy, a document describing code ranks with documents, not code (§8.28 C6, L95)."
- **Evidence:** §8.28 L95: "S0189 cites no file, commit or line. Under its own hierarchy its statements rank with documents, not code."
- **R3:** none beyond §8.155.
- **Origin:** settlement (W1-04, W2-06).

### D-17 (normal; integration C, "missed home"; REPORT-D D-17)

- **Location:** §8.155 C2, *The two kernel lists*, L43.
- **Current text:** ""Absence from a pipeline enumeration is not exclusion" [S0596 L46] agrees with silence not being a claim (§8.150 C1)."
- **Proposed text:** ""Absence from a pipeline enumeration is not exclusion" [S0596 L46] agrees in direction with absence kept apart from non-existence (§8.120 C3)."
- **Evidence and reasoning:** §8.150 L41 concerns the book's own silence on what it measures, not a source's absence from a list. §8.120 C3 (L78) is "Absence kept from non-existence, agreed in content".
  - The integration also names §8.40 C1. I did not cite it: typed absence is the reasons vocabulary for Q1's F, which concerns acts, the same gap §8.146 C3 notes.
- **R3:** none.
- **Origin:** settlement-marked text (D: W2-05). Whether the citation entered in the draft or at W2-05 is not established (open question 6).

### D2-04 + D2-06 (normal; integration C and M, "dropped qualifier" / "missed home qualification"; REPORT-D2 D2-04, D2-06; integration check 14d)

- **Location:** §8.155 C1, *Authority and claims at a past time in D*, L36; header L34; title L1. The restatements are under §1.4.
- **Current text (L36, sentences 3–5):** "So D records a validity bound on both sides of an admission and computes validity at a time. S0591's asymmetry, a claim with an interval and an authority without one (L22–31), describes the estate's law v1.1 as the finding reports it; D diverges from that model by adding what S0591 finds missing. *Recorded bounds, computed answers; both sides time-indexed in D.*"
- **Proposed text (L36):** "So D records a validity bound on both sides of an admission, the grant's period and the adoption's validity, and computes validity at a time. Supersession is not admitted to D (§9.13 L85). S0591's asymmetry, a claim with an interval and an authority without one (L22–31), describes the estate's law v1.1 as the finding reports it. D diverges from that model by adding what S0591 finds missing. It does not carry the claim side's "superseded-by" (S0591 L22). *Recorded bounds, computed answers, within T10-11; grant and adoption time-indexed in D, supersession not admitted.*"
- **Current text (L34):** "against the estate's model as S0591 reports it, D time-indexes both sides, a divergence by addition [Int];"
- **Proposed text (L34):** "against the estate's model as S0591 reports it, D time-indexes both sides (grant and adoption; supersession not admitted), a divergence by addition [Int];"
- **Current text (L1):** "time-indexing both sides;"
- **Proposed text (L1):** "time-indexing both sides, supersession not admitted;"
- **Evidence and reasoning:**
  - S0591 L22: "`TemporalValidity` — *valid-from · valid-until · superseded-by*".
  - §9.13 L85: "σ | none: supersession is not admitted to D (defect 5)".
  - The verdict line sits outside the header's "within T10-11"; the sentence before it carries the limit (D2-04).
  - The evidence-entry part of D2-06 is rejected (§2).
- **R3:**
  - Index L170 and block 11 L318 (D2-04) and map L329 (D2-06) take the change under §1.4.
  - §8.155.6 L71–72 stays true ("within T10-11's limit"; "grants carry a period and adoptions a validity").
- **Origin:** settlement W1-01.

### D2-09 (normal; integration C, "missed home"; REPORT-D2 D2-09)

- **Location:** §8.155 C2, *Authority and atomicity*, L44.
- **Current text:** "Neither list justified by atomicity (S0593 L112–113) meets the book's rule that a litmus test is not a placement (CON-0105; §8.28 C1)."
- **Proposed text:** "Neither list is justified by atomicity (S0593 L112–113). The atomicity criterion itself is S0162's, placed at §1.16.1 (§8.23 L82) and read with the consistency boundary kept apart from the preservation unit (§8.139 C2; §8.154 C1, T-1). That a list names an element without that test meets the book's rule that a litmus test is not a placement (CON-0105; §8.28 C1)."
- **Evidence:** the integration checked §8.23 L82, §1.16.1 and §8.139 C2.
- **R3:** none.
- **Origin:** settlement W2-15.

### D2-10 + D-22 (normal; integration C, "attribution" / "omission (lineage)"; REPORT-D2 D2-10, REPORT-D D-22)

- **Location:** §8.155 C2, *Arrivals and rejection sets*, L45.
- **Current text:** "S0594's "third independent arrival" at "over time" (L77–81) joins S1-F001, from S0188's line, and S0202, which lies in the EP-01 lineage (§8.31 L14); its "fourth arrival" (L98), its "three independent rejection sets" (L84–85) and S0593's Rule Port reached "independently" (L82) are of the same programme within a day or two."
- **Proposed text:** "S0594's "third independent arrival" at "over time" (L77–81) is an arrival from S0202, the research review it reads, which lies in the EP-01 lineage (§8.31 L14). It joins S1-F001, from S0188's line, and "the Phase 2 temporal thread" (L79). S0588 calls itself and KCON-017 "complementary and independently arrived at" (L60–62; KCON-017 of the same day). S0594's "fourth arrival" (L98), its "three independent rejection sets" (L84–85) and S0593's Rule Port reached "independently" (L82) are of the same programme within a day or two."
- **Evidence and reasoning:**
  - S0594 L77–79: "the third independent arrival at *over time* … with `S1-F001` … and the Phase 2 temporal thread". S0594's source is `20260821-2351` (L40), S0202's.
  - S0588 L60–62: "KCON-017 … the same day … The two findings are complementary and independently arrived at."
  - The section's settled form, "None is shown independent … (§8.06 C1, C3; §8.31 C4; §8.152 C2)", covers both additions unchanged.
- **R3:** none.
- **Origin:** settlement (W1-06, W2-04).

### D-12 = D2-19a (normal; integration C, "form"; REPORT-D D-12, REPORT-D2 D2-19)

- **Location:** §8.155.2 "Across the ten", L30; C2, *Arrivals and rejection sets*, L45.
- **Current text (L30):** "Each session is one voice; Session 2 is a reading of Session 1, and both are readings of sources the book read in order at windows C35 and C38."
- **Proposed text (L30):** "Each session is one voice; Session 2 is a reading of Session 1, and both are readings of the earlier estate documents named above."
- **Proposed addition (start of L45):** "Both sessions read sources the book read in order (S0187, S0188 with S0189, S0191, S0202; §8.28; §8.31)."
- **Reasoning:**
  - .2 holds no book home and no administration (Rulebook v1.4 §4; HANDOVER-S0571 L14).
  - The window numbers are dropped and the section homes stand in for them (open question 4).
  - The source list repeats L30's own first sentence.
- **R3:** none.
- **Origin:** draft text.

### D-13 (gate-count part; normal; integration M, "form"; REPORT-D D-13, REPORT-D2 D2-19b)

- **Location:** §8.155 L3. Index L170 and map L329 are under §1.4.
- **Current text:** "The consolidation gate reaches 25 of 25 with this window."
- **Proposed text:** delete the sentence.
- **Reasoning:** HANDOVER-S0571 L14 bars "gate counts in the book". THEORY-MAP L505 keeps the counts line, which is its place.
- **R3:** index L170 and map L329 delete "the gate reaches 25 of 25" (§1.4). Map L505 stays. 08.99 L251 is history.
- **Origin:** draft and settlement header.
- The rest of D-13 is in §2 and open question 2.

### D2-21 (reconcile part; normal; integration M, "record"; REPORT-D2 D2-21)

- **Location:** §8.155 C1 restated list, L34; C3 restated list, L48.
- **Current text (L34):** "*(Restated at review: W1-01, W1-02, W1-03, W1-09; W2-12.)*"
- **Proposed text (L34):** "*(Restated at review: W1-01, W1-02, W1-03, W1-09.)*"
- **Current text (L48):** "*(Restated at review: W1-07, W1-08; W2-01, W2-02, W2-12, W2-15.)*"
- **Proposed text (L48):** "*(Restated at review: W1-07, W1-08; W2-01, W2-02, W2-03, W2-12, W2-15.)*"
- **Reasoning:**
  - W2-03's marker is at L54, inside C3, but it is missing from C3's list.
  - W2-12's markers are at L9 (.1) and L53 (C3); C1 carries none.
  - The consolidation's own corrections are marked with "(consolidation S0571–S0596, <ID>)", the house form (e.g. §8.148 L73), and get no W-number.
- **Origin:** settlement bookkeeping.

### 1.4 Restatements (index L169–170, THEORY-MAP L328–329 and L504, block 11, 08.99)

*Each line is edited once, carrying every confirmed change. The IDs behind each change are listed under the line.*

**Index L169 (8.155's row is next).**
- **Current (description cell):** "…a census and a contradiction map; status by act and the unlinked corpus as §8.145 C3, no grant named; an empty folder not evidence; the census's "five independent refutations" one adviser voice; contradiction agreed with the contested class, plural readings in direction with §8.150 C1; T-1 S0162's criterion, T-4 as §8.140 C1 and §8.121 C3; …"
- **Proposed:** "…a census and a contradiction map; status by act as §8.145 C3, no grant named, so in part against Q1's authorization; the kernel corpus almost unlinked (1 of 141), the 99 root documents not censused; an empty folder not evidence; the census's "five independent refutations" one adviser voice [Int]; contradiction agreed with the contested class, plural readings in direction with §8.150 C1; T-1 S0162's criterion, T-4 as §8.140 C1 and §8.121 C3 (side A, in part); …". The rest is unchanged.
- **IDs:** D-09 ("in part"; [Int]), D-11, D2-14, D2-18 ("in part").
- **Not changed:**
  - "an empty folder not evidence" (D-05: no agreement stated).
  - "settled in review C160, against a second blind inventory": open question 2.

**Index L170.**
- **Current:** "window C161 (S0587–S0596; settled in review C161, commissions W1 and W2; the gate reaches 25 of 25): …; authority at a past time unanswerable in the estate's record (§8.28 C4), while D records a period on every grant and a validity on every adoption and computes answers at a cut (§9.13 L29–30, L106, L122), both sides time-indexed; "0/20" a census, not a rate; three temporal questions, three things in D; a report about persistence not persistence, the figure the book's census; two kernel lists of one line, S0596's typing not adopted; decision-level determinism on condition, execution determinism denied for AI stages (§2.7); the boundary of "knowledge" agreed, its elevation a divergence"
- **Proposed:** "window C161 (S0587–S0596; settled in review C161, commissions W1 and W2): …; authority at a past time unanswerable in the estate's record (§8.28 C4), while D records a period on every grant and a validity on every adoption and computes answers at a cut (§9.13 L29–30, L106, L122), within T10-11 [Int], both sides time-indexed, supersession not admitted; "0/20" a census, not a rate; three temporal questions, three things in D; a report about persistence not persistence, the zero re-found in the current record by the book's census (§1.13.2); two kernel lists of one line, S0596's typing not adopted; decision-level determinism on condition, execution determinism denied for AI stages (§2.7, Int); the unclear boundary of "knowledge" agreed with a book that defines none, its elevation a divergence"
- **IDs:** D-13 (gate count), D2-04, D-09 ([Int]), D2-06, D-02, D-06, D-08 = D2-03.

**THEORY-MAP L328.**
- **Current (part):** "S0583 (the estate's kernel census) and S0586 (its contradiction map), one effort with S0552, S0570–S0571 and S0577: status by a recorded act and the unlinked corpus as §8.145 C3, no grant named (§8.146 C1); an empty folder not evidence; the census's "five independent refutations" of the measure proposal are one adviser voice (§8.06 C1); … T-4 as §8.140 C1 (side B) and §8.121 C3 (side A); …"
- **Proposed (part):** "S0583 (the estate's kernel census) and S0586 (its contradiction map), one effort with S0552 and S0570, their named companions (S0571 and S0577 placed with it by §8.151.2 and §8.152.2): status by a recorded act as §8.145 C3, no grant named, so in part against Q1's authorization (§8.146 C1), and the kernel corpus almost unlinked (1 of 141; the 99 root documents not censused); an empty folder not evidence; the census's "five independent refutations" of the measure proposal are one adviser voice (§8.06 C1) [Int]; … T-4 as §8.140 C1 (side B) and §8.121 C3 (side A, in part); …". The rest is unchanged.
- **IDs:** D2-15, D-09 ("in part"; [Int]), D2-14, D-11.

**THEORY-MAP L329.**
- **Current (parts):** "(§8.155, settled in review C161, W1 and W2; the gate reaches 25 of 25)" · "both sides time-indexed, a divergence from the estate's model by addition" · "a report about persistence not persistence, the figure the book's census (§1.13.2)" · "execution determinism denied for AI stages (§2.7)".
- **Proposed (parts):** "(§8.155, settled in review C161, W1 and W2)" · "both sides time-indexed, supersession not admitted, a divergence from the estate's model by addition" · "a report about persistence not persistence, the zero re-found in the current record by the book's census (§1.13.2), AMS's figure not re-verifiable" · "execution determinism denied for AI stages (§2.7, Int)".
- **IDs:** D-13, D2-06, D-02, D-06.
- **Not changed:** "the boundary of "knowledge" agreed with a book that defines none" (D-08: it stays true); "within T10-11 [Int]" (already present).

**THEORY-MAP L504.**
- **Current:** "- Last source read **in order**: **S0570** … next: **S0571**, in a fresh session, on the Principal's approval. *(Superseded: …)*"
- **Proposed:** append "*(Superseded by the counts line below: the position is S0596.)*". If stage 2 rewrites the position lines anyway, the settlement's own position line replaces both.
- **ID:** D-23.

**08.SUMMARY block 11.** Role marks follow block 10's form "(Cn, record, application, supporting/viewpoint)", from each claim's header roles.
- **L299, preface:** "S0571, S0577, S0583 and S0586 are the estate's own non-authoritative classification effort" → "S0583 and S0586 are the estate's own non-authoritative classification effort, with S0552 and S0570 named as companions; S0571 and S0577 are placed with it by the book's readings (§8.151.2; §8.152.2)".
  - ID: D2-15.
  - **Coordinate with Part 2's INT-02** (S0574 and the adviser voice) and C-11/F-03 (the presumption form) in the same sentence.
- **L305 (§8.151 bullet 2):** append the role mark → "(C1, C3, record, application, supporting/viewpoint)". ID: D-14 (c).
- **L306 (§8.151 bullet 3):** "Scale types and meaningfulness in direction;" → "Scale types and meaningfulness in direction for measures outside D;". The bullet ends "(C2, C3, record, application, supporting/viewpoint)".
  - IDs: D-14 (a), (c).
  - **Coordinate with Part 2's F-08:** "measurement equivalence kept from identity, in direction for items".
- **L309 (§8.152 bullet 1):** "(C1)" → "(C1, record, application, supporting/viewpoint)". ID: D-14 (c).
- **L312 (§8.153 bullet 1):** ""no silent redefinition" the homonym discipline," → ""no silent redefinition" the homonym discipline for meaning,". The bullet ends "(C1, record, application, supporting/viewpoint)". IDs: D-14 (b), (c).
- **L313 (§8.153 bullet 2):** "counted once (C2)" → "counted once (C2, record)". ID: D-14 (c).
- **L315 (§8.154 bullet 1):** "Status by act and the unlinked corpus as §8.145 C3, no grant named; the census's "five independent refutations" one adviser voice; contradiction agreed with the contested class, plural readings in direction with §8.150 C1; T-1 S0162's criterion; T-4 as §8.140 C1 and §8.121 C3 (C1, record)." → "Status by act as §8.145 C3, no grant named, so in part against Q1's authorization; the kernel corpus almost unlinked (1 of 141), the 99 root documents not censused; the census's "five independent refutations" one adviser voice [Int]; contradiction agreed with the contested class, plural readings in direction with §8.150 C1; T-1 S0162's criterion; T-4 as §8.140 C1 and §8.121 C3 (side A, in part) (C1, record, supporting/viewpoint, supporting/notation)."
  - IDs: D-09, D-11, D2-14, D2-18 ("in part"), D-14 (c), D-15 (b).
- **L316 (§8.154 bullet 2):** "(C2)" → "(C2, record, application, supporting/viewpoint)". ID: D-14 (c).
- **L318 (§8.155 bullet 1):** "…computes answers at a cut (§9.13 L29–30, L106, L122) [Int];" → "…computes answers at a cut (§9.13 L29–30, L106, L122), within T10-11 [Int];". "(C1)" → "(C1, record, supporting/viewpoint)". IDs: D2-04, D-14 (c).
- **L319 (§8.155 bullet 2):** "A report about persistence not persistence, the figure the book's census;" → "A report about persistence not persistence, the zero re-found in the current record by the book's census (§1.13.2);". "(C2)" → "(C2, record, application, supporting/viewpoint)". IDs: D-02, D-14 (c).
- **L320 (§8.155 bullet 3):** "execution determinism denied for AI stages (§2.7); the boundary of "knowledge" agreed, S0592's elevation of it a divergence (C3)." → "execution determinism denied for AI stages (§2.7, Int); the unclear boundary of "knowledge" agreed with a book that defines none, S0592's elevation of it a divergence (C3, record, supporting/viewpoint, supporting/notation)." IDs: D-06, D-08, D-14 (c), D-15 (b).
- Bullets already marked (L304, L307, L310) are unchanged, as is row 11 (L21), which stays correct (D §8). Changing row 11's status from "unchecked until reviewed" is a stage-2 item for the main proposal.

**08.99 (new dated rows at stage 2; history rows not rewritten).**
- One row for §8.154 and one for §8.155, each listing the IDs applied.
- **D-24:** the §8.154 row adds "its slug ("status-only-by-a-recorded-act-agreed … plurality-kept-from-contradiction-agreed") superseded by the title". This matches L255's form for §8.155.
- Index, THEORY-MAP and summary changes are named in the rows.

---

## 2. Rejected, downgraded, no change

*No finding of D or D2 is downgraded in severity. D-01 = D2-01 stays high.*

| ID (part) | Disposition | Reason |
|---|---|---|
| D2-05 | REJECTED | D2 misquotes S0590 L31. The source reads "an authority may lapse while the **claimant's stance** is unchanged", not "the claim's validity". The book's "met by D's fields" is true: the grant's period, the adoption's validity and withdrawal acts vary independently as recorded fields. The coupling D2 names lies in CE*'s answers, which the sentence does not deny. Checked: S0590 L31. |
| D-09: "the schema not read" | NO-CHANGE | A restatement that omits a limit the header states asserts less, not more. No overstatement. |
| D-09: "for S0590's table" | NO-CHANGE | Same. "three temporal questions, three things in D" is the header's own wording. |
| D-09: "conditionally for standing", "the divergence for the evidential class" (map L328 "in direction with §8.143 C1") | NO-CHANGE | "In direction" is already the weaker level. The omitted divergence lowers no qualifier. |
| D-13: review counts and W-ranges in status lines (§8.154 L5, §8.155 L5) | NO-CHANGE | House style for settled sections (§8.150 L5). The integration rejected this part. |
| D-13: "against a second blind inventory" (index L169), "commissions W1 and W2" (index L170, map L329) | OPEN (form question) | The integration raised these as a form question, not a finding. HANDOVER §2 bars gate counts and pilot labels, not review designations. See open question 2. |
| D-15 (c): the [Int] lineage readings "one exchange or a parallel critique" and "one adviser voice" as record of the estate | REJECTED | An [Int] lineage reading is the book's interpretation, not a source report. supporting/viewpoint is right (integration §2). |
| D2-06: the evidence-entry part ("evidence entries have no validity period") | REJECTED | S0591's claim side corresponds to the adoption, which carries a validity (§9.13 L30), not to an evidence entry (integration §2). |
| D2-17: the hidden-premise part ("if the transformations are unrestricted") | REJECTED | "Empty as stated" already covers unrestricted maps, and the source restricts none (S0585 L191). |
| D2-18: "right for unequal totals; equal-measure totals" missing from index L169, map L328 and block 11 | REJECTED | An omission, not a drop. "too strong for means" does not overstate. |
| D2-18: "in direction" on S0596's typing (index L170, map L329, block 11) | REJECTED | "S0596's typing not adopted" understates the in-direction agreement; it overstates nothing. The tool's R flags at index 170 and map 329: false alarms (integration §3, §8). |
| D2-18: "in part" in index L169 and the "Status by act" verdict | merged | Under D-09 / D-04 (§1.2, §1.4). |
| D2-18: "in direction" for items in block 11's §8.151 bullet | merged | Part 2, F-08 (coordinated at L306). |
| D2-21: W1-12, W2-13 (§8.155) and W-16, W-17 (§8.154) have no marker | NO-CHANGE | Administrative dispositions (stamps, WINDOW-NOTES, W10) changed no book text, so they carry no marker. |
| D2-12: the "delete §8.141 C2" option | not chosen | The integration chose "cite for its own content" (§1.2). |
| Map L329 "the boundary of "knowledge" agreed with a book that defines none" (D-08 map part) | NO-CHANGE | It stays true. Only index L170 and block 11 drop "unclear". |
| D-05: index L169 and map L328 "an empty folder not evidence" | NO-CHANGE | They state no agreement level, so there is no dropped qualifier. |
| D-01: index L170, map L329 and block 11 ("a census, not a rate") | NO-CHANGE | They stay true (integration §4). |
| D2-14: title L1 "of the kernel corpus" | NO-CHANGE | It stays true. §8.145 C3's same scope is carried to its rotation. |
| D-02: .1 item 3 (L11) | NO-CHANGE | "the book has counted the same zero itself" stays true. |
| D2 "not findings": [Ded] results tagged supporting/viewpoint (arguably supporting/example); status lines with counts | NO-CHANGE | D2 itself raised neither as a finding. The main role is right. |
| D note: §8.155 L3 "§8.151–§8.154 are cited as settled" while the body cites §8.154 only in L3 | NO-CHANGE | Not raised as a finding (D §8, "trivial"; W2-11 disposed of it). The statement is true. |
| Qualifier flags on §8.154–§8.155 | — | D 3/12 confirmed and D2 4/12. The integration resolved them: confirmed flags are the H §8.154 C1 flag (→ D-04) and the R flags at index 169 and map 328 (→ D-09); every other flag on §8.154–§8.155 is a false alarm (integration §8). For the tool section of the main proposal. |
| WORKING-INSTRUCTIONS "Updated 2026-11-29" with rows dated 2026-12-01 (D §8) | out of scope | A record difference outside the book, for the main proposal. |

---

## 3. Settlement-introduced defects: evidence only

*Facts from the window records. No proposal is made here; the v1.5 input belongs to the main proposal. The draft text is not available (no git history). Draft wording is taken from the window reviewers' quotations of it.*

### 3.1 The four defects

| | D-01 (W1-03) | D-02 (W2-09) | D-06 (W2-01) | D-16 = D2-08 (W2-02) |
|---|---|---|---|---|
| **Draft said** (quoted by the window review) | C1 "0/20": "with the rule that no rate is drawn without a random sample"; "the schema reading unverified"; S0589 L33 not mapped (REVIEW-REPORT-W1 L26) | "agreed … with a summary not being evidence (§8.26) … *Agreed.*" (REVIEW-REPORT-W2 L33) | "In D the first holds by construction … 'the same call gets the same answer' unless a recorded loss intervenes"; "nothing in D claims execution determinism" (W2 L25) | "agrees with the book defining no knowledge (§8.137 C3) and keeping knowledge, evidence and observation apart (§8.137 C3, 'inference ≠ observation' for standing). *Agreed.*" (W2 L26) |
| **Window review raised** | W-03 (normal, R): "S0589's two kinds of zero … are not mapped. Their existing home is 'not represented' with 'not attested' (§8.148 C1)". Correction: "Map S0589 L33 to §8.148 C1" | W-09 (normal, R): "The book has established the substantive figure by its own census … 0/144". Correction: "Add: 'the class challenge holds; the figure itself is the book's census (§1.13.2)'" | W-01 (high, N): missing premise (covers, link); settled "on condition" form dropped; "Execution determinism understated … §2.7 L19 … calls it 'false as stated' for an AI stage". Correction: "the book scopes determinism to the formal analyser and denies it for AI stages (§2.7)" | W-02 (high, R): distorts S0592's central claim; misstates §8.137 C3. Correction (c): "Against S0592 L28, item by item: Document ≠ Knowledge with §1.5; Observation ≠ Evidence in direction with §9.18.5 (v); observation against inference a divergence for content (§8.137 L106, L110)" |
| **Settlement edit as made** (SETTLEMENT.md) | W1-03 "**Accepted.** §1.13.2, §1.13.99; schema not read; S0589 L33 to §8.148 C1." Text written: "the book's 'not represented' kept from 'not attested' (§8.148 C1)" | W2-09 "**Accepted.** The figure the book's census; §8.26 L40 and C2." Text: "the figure itself is established by the book's own census (§1.13.2)" | W2-01 "**Accepted.** … execution determinism denied for AI stages (§2.7) …" Text: "calls it false for an AI stage (§2.7)" | W2-02 "**Accepted.** Split: … item by item against L28." Text: "(c) Against S0592 L28, item by item: Artifact not knowledge with §1.5; observation against evidence in direction with §9.18.5 (v); observation against inference a divergence for content (§8.137 C3)" |
| **Why wrong** | Home misapplied. The reviewer's pointer covers only S0589's value absence; the settlement sentence inverts the home ("kept from" where §8.148 C1 says "agrees in form with") | Home qualification dropped: §1.13.2-2 (not re-verifiable) and §1.13.2-3 (census strength, not an independent replication). The reviewer's wording overstated, and was adopted verbatim | Home qualification dropped: §2.7's own "(Int … not verified in this project)" and its decoding caveat. The reviewer's evidence quoted "false as stated", but its correction text dropped the mark; adopted | Fidelity: S0592 L28 bounds *knowledge* against evidence, observation and artifact; it names no inference and does not set observation against evidence. §9.18.5 (v) is a wording rule for "not attested". The reviewer's (c) was adopted with "Document" → "Artifact" |
| **Was the cited home or source read at settlement?** | §8.148: not in the "cited homes read before acceptance" list | §1.13.2: not listed (§8.26 L40 listed) | §2.7 L19: **listed as read** | S0592 L28 and §9.18.5 (v): not listed |
| **Check that would have caught it** (fact-level: what was not done) | Reading §8.148 L35 at the edit; or a step-2 re-check of the settled sentence against its home | Reading §1.13.2-2/-3 at the edit (the home's own limits) | Carrying a home's label (Int) with the home: the home was read and the label still not carried | Reading the cited source line (S0592 L28) and the new home (§9.18.5 (v)) at the edit |

**Common facts:**
- All four defects arose in text the window reviewer proposed, which the settlement accepted.
- In D-01 the settlement went beyond the reviewer's wording and inverted it.
- In three of the four, the newly cited home or source line is not on the settlement's list of homes read.
- R3 at C161 checked inbound citations of §8.155 only ("only section-only rows … restated"). No check reads the *outbound* citations a settlement edit adds.
- The window's `window_checks.py` controls (mechanical, quote, qualifier) resolve references and quotations. They do not judge whether a home says what is attributed to it.
- These defects were found only at the consolidation, by both D and D2 for D-01, D-02, D-06 and D-16.

### 3.2 Base rate: settlement items that introduced or changed a book citation or home (C157–C161)

*My classification from each window's SETTLEMENT.md disposition line: an item counts when its disposition names a book home, section, claim, TODO row or register row added or re-homed. Administrative items (W10, stamps, WINDOW-NOTES) are excluded from the numerator but kept in the denominator.*

| Window | Items | Introducing or changing a citation | Of which with a confirmed consolidation defect in the introduced text |
|---|---|---|---|
| C157 | 21 | 11 (W-01, W-02, W-03, W-04, W-07, W-10, W-11, W-13, W-15, W-17, W-21) | not established for this part (Part 2's scope; C-01 rests on W-15's lineage pointer, per the integration) |
| C158 | 19 | 12 (W-01–W-08, W-11, W-13, W-14, W-17) | not established for this part (Part 2's scope) |
| C159 | 15 | 5 (W-02, W-03, W-04, W-09, W-10) | not established for this part (Part 2's scope) |
| C160 | 17 | 7 (W-01, W-02, W-05, W-06, W-07, W-08, W-11) | none established: D-03 (W-01) and D-11 (W-05) lie in settlement-marked text, but the draft is not available |
| C161 | 28 | 16 (W1-01, W1-03, W1-06, W1-07, W1-08, W1-09, W1-11; W2-01, W2-02, W2-03, W2-04, W2-07, W2-09, W2-10, W2-12, W2-15) | **4** (W1-03, W2-01, W2-02, W2-09); D-17's origin (draft or W2-05) not established |
| **Total** | **100** | **51** | at least 4 of 16 in C161 (25%); not measured for C157–C160 |

The count is approximate: one-line dispositions do not always say whether a home was added. It shows that about half of all settlement items touch citations, so a check on settlement edits would act on about half the items.

---

## 4. Open questions

1. **D-01:** the agreement level "in direction" for S0589's split against the book's no-field / "not attested" distinction is the Professor's choice. The integration gave the mapping but no level.
2. **D-13 (rest):** may index rows and status lines carry review designations ("against a second blind inventory", "commissions W1 and W2", W-ranges)? This is a form question for the Principal. HANDOVER-S0571 L14 bars gate counts and pilot labels only.
3. **D-15 (a):** the application tag for S0585's tiered recommendations is "accepted, arguable" (integration). It is applied as proposed unless the Principal prefers to leave it for the role-criteria review.
4. **D-12:** the move drops "windows C35 and C38" in favour of section homes (§8.28; §8.31). Window numbers are administration under the same rule as D-13. If the Principal prefers to keep them, they move verbatim into C2.
5. **D2-14:** §8.145 C3 carries the same unscoped "unlinked corpus". It is out of scope and is proposed as a carried item for §8.145's rotation.
6. **D-17's origin** (draft or settlement W2-05) cannot be established from the records. This affects only the §3 count.
7. **Coordination with Part 2:**
   - block 11 preface L299 (D2-15 here; INT-02, C-11/F-03 there);
   - block 11 L306 (D-14 (a) here; F-08 there);
   - the role-mark form for §8.151–§8.153 bullets (D-14 (c) here, if Part 2 also touches those bullets).

## 5. Evidence limitations

- **No draft text.** No git history is allowed, so what the window draft said is known only from the window reviewers' quotations. "Introduced at settlement" rests on those quotations and on the SETTLEMENT.md disposition lines. For D-03, D-11 and D-17 the origin is not established.
- **The base rate (§3.2)** is my classification of one-line dispositions, not a reading of each edit.
- **Homes I did not verify:** §8.94 C1, §8.137 C3, §8.139 C2, §8.149 C3, §9.20 Th3/Th4, §9.10 O2 itself (read through §9.18 L91 only), §8.2, §1.16.1 and §8.23 L82. The last three, with §8.139 C2, were checked by the integration.
- **Sources:** S0585's repeat rests on the integration's `diff`. S0593 and S0595 were not re-opened by me; I relied on D/D2 and the integration for S0593 L112–113 and S0595 L20, L50–58, L66–71.
- **Not re-checked:** the role-mark proposals for §8.151–§8.153 bullets (D-14 (c)) are read off the claim headers' role lists. Each bullet's own sentence was not re-checked against those claims.
- **Same model family:** this part is the Professor's own reading, on the same model family as the reviewers and the integration. It is not independent.
