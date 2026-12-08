S0755–S0786 PART 2 VERIFIER REPORT

Settlement verifier, stage 2 Part 2, Rulebook v1.7 §6.5 item 2. Persons by role only. Nothing edited.

## 0. Starting context, independence, State check

**Starting context.**
- I had the agent system prompt (independent reviewer, read-only), the user's global CLAUDE.md, the project CLAUDE.md and `.claude/CLAUDE.md`, a git-status snapshot, five recent commit subjects, the attribution reminder, and your task message.
- The commit subjects show that Part 2 was committed before its verifier and that a GE check exists. They show no outcome, count or judgement of this consolidation.
- The project CLAUDE.md carries a "Model integrity" observation. It is the origin of the premise at §1.16 L123 (B-24), and I recognised that. I did not use it as evidence. I judged B-24 from the book's own records (register CON-0009 and CON-0162, §3.2 L7, §0.2 L58).
- I used none of the status or commit-subject information in any judgement.

**Independence.** To my knowledge I am not the editor, not an author of any verified wording, not the Part 1 verifier, not a reader or the integration reviewer, and I have verified no other Part. I am a fresh session. This is process independence, not personal independence.

**State check.** The sha256 of all 12 State-table files equals the commission's value. The files are the register, the map, BOOK-OUTLINE, §1.13–§1.17, 01.99, TODO, SETTLEMENT-DIFF-PART-2.txt and STAGE2-PART-2.md. The line counts equal the record's: 160, 554, 58, 182, 136, 87 (TODO), 248, 603, and 75 for 01.99.

**Reading.**
- I read Rulebook v1.7 and REVIEWER-INSTRUCTIONS whole.
- I read the record, REPORT-B and the diff whole.
- I read the other files as listed under "Files opened".
- INTEGRATION-REPORT §4, §6 and §15 were read only as grep extracts for the rows on B and on BOOK-OUTLINE L119.

## 1. Edits table

Verdict counts:
- 24 faithful.
- 6 faithful in part: #2, #8, #10, #18, #21, #22.
- 0 not faithful.

Notes on the columns:
- "Counter" means counter-evidence searched. No search is exhaustive.
- "Origin" names what the Professor (P) or the integration (I) added beyond B's wording.
- Fix numbers refer to §7.

| # | Finding | Source or home read | Judgement | Phrase read | Counter-evidence search | Reason / fix |
|---|---|---|---|---|---|---|
| #1 | B-01 | §1.14 status box L205–211, L250–257; §9.7.7 results 1–6 (L128–135) | faithful | "they show a defined answer for each case checked, where the operator is monotone, not that it is well-defined (§9.7 result 2), and they keep the reserved questions open" | Searched "well-defined" in index, map, TODO, outline and 01.14. Found only index row 1.14.1-7 ("sketched, not established") and 01.99 L54 (a record). | §9.7 result 2: "§1.14.1's CE is not yet a function for any θ", restricted at turn 4 to Θ_f. L210 carries that restriction, and L257 keeps "where the operator is monotone". Origin: B's text. P kept the original closing clause. |
| #2 | B-02 | §8.194 C2 (L36, L41); §8.192 C3 (L48–52); §2.8.8 E1–E2 (L253–254) | faithful in part | "E1: no such grant exists, where that is determined; an examined but empty search is E2, not known, the default reading (§8.194 C2; §8.192 C3" | Searched "default" in §8.194 and §8.192. §8.194 has 4 hits, none about an empty search. §8.192 has none. | The homes say an empty search is E2, "not E1" (§8.192 L51: "an empty search, is E2, not E1 (§8.194 C2)"). Neither says "default". The modal "default reading" is not in the homes. L88 and L97 (E1/E2/E3) are faithful. Fix F1. Origin: B's L83 wording, including "default". P added L88 "these" and the L97 line. |
| #3 | B-03 | S0015 L58–67 (L66 whole); S0017 not needed; §1.14 L488–L497 | faithful | "It governs by a proposed constitution (S0015 L66): its engineering standards carry the standing proposed, and whether they are applied as binding is not shown (L497)" | Searched "applied as binding" and "proposed constitution" in 01.14, TODO, map, §8.145 and §8.147. L490 and L520 use the phrase conditionally. TODO T1-47 is conditional. §8.145 L84 and §8.147 L57 cite only 1.14.5-13 (e), the practice rival. | S0015 L66: "the platform governs by a proposed constitution… exactly the class of over-claim it polices elsewhere". The preceding S0015 L65 reads "6 ES standards PROPOSED". L497 reads "that the standards are 'applied as binding' is not shown". Origin: B's wording. P kept the "standards carry … proposed" clause and added "(L497)". |
| #4 | B-04 | S0017 L55; S0016 L43, L54; S0018 L27; S0019 L102; S0020 L24; §1.14 header L500 and index L61 | faithful | "(Src, S0017; Int: the restriction, from S0016, S0018, S0019, S0020)" at both sites | Searched the register CON-0015 row, TODO T1-48, outline L114 and §1.14 L522. All are consistent. | S0017 L55 gives the freezes "by declaration, under no named authority…". The restriction to freezes of activity is built from the status lines of the other four sources. The index row is identical to the header. Origin: B. |
| #5 | B-05 | §2.1 L17–23; §1.17 L7; Rulebook §2 step 3a.3 | faithful | "they are not shown to be independent (one author family, one day; Int), so they do not count as replications" | Searched "repetitions within one", "replication" and "strong sense" in §1.17 and §1.16. None remain. | §2.1: "not shown to be independent … weaker than replication". Rulebook 3a.3 says "not shown independent", never "not independent". Origin: B wrote "one programme, one day". P wrote "one author family", which is the original L7 and §1.16 L108/L110 wording. |
| #6 | B-06 | §1.16 L108, L110; §2.1 L21 | faithful | "so not shown to be independent, Ch. 2 §2.1" | Same search as #5. | It agrees with L108 ("not shown independent") and with §2.1. |
| #7 | B-07 | §0.8 L18; register CON-0139 and CON-0172; §6.6 C1 header (L37) | faithful | "restricted: CON-0139 is INVALID as stated; it holds as "no second authoritative home", Ch. 6 §6.6 C1, `[CON-0172 · provisional]`" | Searched "Never a copy" across all R3 lines (269 distinct). Only the home §0.8 L18. | §6.6 C1 header reads "Linked, not copied: no second authoritative home … [CON-0139 · invalid as stated] … [CON-0172 · provisional]". The register agrees. CON-0172 carries "probably not minimal". The tag form is P's. |
| #8 | B-23 | §1.13 L42, L48, L15 | faithful in part | "*Classification (Int; consolidation S0755–S0786, B-23: was "Ded")*" at L48 | Searched "Ded classification" and "classification Ded" in 01.13, map and TODO. | L48 is relabelled, but the claim's own header L42 still reads "(Src, AMS L214–226; classification Ded)". The index row L15 still reads "(Src, with a Ded classification)". The claim now contradicts its header and index copy. Fixes F2 and F3. |
| #9 | B-08 | §1.13 L3, L68, L73 | faithful | "What the record shows: a second-source check (not independent)" | Searched "independent" in 01.13. L3 says "the book's later measurement of the same record, so it is not an independent replication". L68 says "AMS's original counts cannot be independently re-verified". L73 repeats the point. | "(not independent)" is carried. "Second-source" is B's phrase. The home says "later measurement of the same record". |
| #10 | B-09 | §1.16 L145–163 | faithful in part | "### 1.16.8 Acceptance of an empirical claim requires an attack matched to the claim" and "*Acceptance* (IM's status of a row, not acceptance by an act, §1.6; a homonym" | Searched "Acceptance" and "an attack" in 01.16 and the map. | The heading restricts to an "empirical claim" and calls the test an "attack". The body (L152) says "The test must match the kind of claim": a proof for a mathematical claim, a derivation for a logical one, "measurement with stated coverage" for an empirical one. The L152 homonym note is faithful. Fix F4. Origin: B's heading. P wrote the homonym note. |
| #11 | B-10 | §1.16.7 L137–143; map L42 | faithful | "a global invariant that merging can violate (such as a count bound) can be HARD only where all writes pass one serialization point" | Searched "HARD only" and "serialization point" in the map and R3 lines. | The map L42 reads "a global invariant that merging can violate can be prevented only through a single serialization point". The marker still names the earlier scoping. |
| #12 | B-11 | register CON-0033 and CON-0260; §1.14 L384 and L522 | faithful | "(`[CON-0033 · invalid]`: a norm inside the definition; restated as CON-0260; consolidation S0755–S0786, B-11)" | Searched the CON-0033 R3 lines (14). | The register says "a norm sits inside the definition … restated as CON-0260". CON-0260 is PROVISIONAL. |
| #13 | B-12 | §1.14 L161–163, L519; register CON-0054 and CON-0266 | faithful | "(1.14.1, the Int sub-bullet of the Genesis bullet, L163; …)" | Searched "Root-acts bullet" in 01.14, TODO, register and map. Remaining uses (§1.14 L11, outline L120, §9.10 L131, register history cells) concern root acts. | L161 is Root acts, L162 is Genesis, and L163 reads "**Int:** genesis as stated is an evidence prerequisite". Register `book_location` and `basis` are updated and read cleanly (279 rows × 14 fields). |
| #14 | B-13 | S0129 L180–189 (L187 whole); §1.13 L81 | faithful | "The documents survived; the record they register against did not." [S0129 L187] … "the record was not tracked, not shown lost (S0128; the correction below)" | The R3 scan found no other copy. | The quote is verbatim. The tool's quote check passes (01.13: 7 found, 0 not found). The retained R1-6 correction note below supports the book's judgement. S0128 was not opened. |
| #15 | B-14 | §1.14 L120, L431; §1.17 L131 | faithful | "related to IA's OQ-24, whether a rule conflict blocks activation, §1.17.5; not the same question" | Searched "OQ-24" in Ch. 1 and the map. | L431 uses "reading (i) of reserved decision 5" and, separately, "whether a rule conflict blocks activation is undecided (OQ-24) [IA L173]". The label did cover two questions. IA is not checkable (not on the allowed list). |
| #16 | B-15 | §1.15 L3, L7, L45 | faithful | "17 concepts the source reports as validated" and "The ARB, as relayed (V3), confirms" | Searched "17 validated" across R3 lines. None. | It matches L45 ("an ARB adoption relayed (V3)"). V3 was not available to me, so the source is not checked. |
| #17 | B-16 | map L34, L37, L141; §1.14 L205–211, L234; index rows 1.14.2-1 and 1.14.3-4 | faithful | L34 "(§1.14.1's model, conditional with known defects and superseded by §9.13's CE*…)"; L37 "an ARB ruling relayed (V3), one line of support, §1.14.2"; L141 "…, §1.14.3-4" | Searched the map for "ARB ruling" and "ARCH-INV-1". Only L141. §10.2 L30 and L90 carry the same omission and are carried. | §1.14 L234 reads "This model is superseded by §9.13". The index rows read "(Src, an ARB ruling relayed (V3); one line of support, V3)". Origin: B. P changed L141's pointer from "§1.14.3" to "§1.14.3-4", the plane claim, which carries that standing. |
| #18 | B-17 | §8.189 C4 (L60–61); §8.35 (i-a) L77; §8.151 C1 | faithful in part | "for acts the book keeps the conflict and resolves content conflicts at use (§8.189 C4)" | Read §8.189 C4 whole and §8.151 C1 whole. | §8.189 C4 says "content conflicts … resolved at consumption (§8.35 C4 (i-a); I-4), narrowed: Q5 reports conflicts only among rules written in L, and a conflict between two non-rule items is neither recorded nor reported". §8.35 (i-a): "two conflicting adoptions both stay current". C4 is "in direction", within D. The edit drops "narrowed" and "within D". Fix F5. Origin: B asked for §8.189 C4 and §8.151 C1. P cited C4 only. |
| #19 | B-18 | §1.13 L80; §1.16 L23; §1.12 L23–26 | faithful | "Given that verifiability rests on the least protected record (§1.12; a premise, stated here)" … "(§1.16.1 L23 gives the disjunctive form: inside the same consistency boundary as the claims they support, or at least as immutable and addressable)" | Searched "at least as immutable" in Ch. 1. | §1.12 L26 gives only "verifiable if every act has a record of sufficient integrity". The weakest-link comparative is the premise, and the edit labels it as such. §1.16.1 L23 is quoted correctly. Origin: B. P chose "state the premise". |
| #20 | B-19 | §2.10 L24 | faithful | "qualified there: version control keeps the diff, and the rule's own record lacks approver, reason and validity (Int)" | Read the other §2.10 bullets. | §2.10 carries the same qualification with its "Int" label. The home's closing caveat, "RS is not on the allowed list and is not checked here", is not carried. This is optional, F11. |
| #21 | B-20 | §1.16 L11, L92, L94, L129, L162, L175, L179; §1.17 L16, L23, L57, L65, L70, L103, L115; change log L72–75; BASELINE-REVISIONS; Rulebook L154–155 | faithful in part | Removed texts, e.g. "; added R1-13", "(batch C-1; revision RC-11)", "*(This section was revised in correction rounds 1–4…)*"; "My point" → "This point" | Compared every "-" text in the diff with change-log row L74. Searched residual tags in §1.16 and §1.17 (see below). | See "B-20 check" after this table. The edited text is faithful, but the change-log record lacks the first-person before/after (fix F6). |
| #22 | B-21 | §4.1 L17–18; §8.06 L26; map L144; METHOD-VERSIONS entries 1, 3 | faithful in part | L322 "decision brief DB-2, a question for the Principal: whether in-estate instances can count as independent, Ch. 4 §4.1 L18" | Searched "DB-2" in §4.1. It occurs at L17 and L18. The file has 95 lines, so "L132" would be beyond it. | L18 reads "Whether in-estate instances can ever count as independent recurrence is a question for the Principal, in decision brief DB-2". The gloss drops "ever" and "recurrence". Optional F7. The F25, M-04 and A-1 v2 glosses (L318, L353, L463) are faithful: entry 3 reads "M-04 A-1 v2 PROPOSED". Items (a) and (c) of A-1 v2 are not checkable from my list. |
| #23 | B-22 | TODO L80; register CON-0012 | faithful | "**CON-0012 decision-readiness: PROVISIONAL (was INVALID, partly valid)**" | Searched the TODO and outline for CON-0012. | The register says PROVISIONAL. |
| #24 | B-24 | §3.2 L7; §0.2 L58; register CON-0009 and CON-0162 | faithful | "by the book's dimension admission test (Ch. 3 §3.2: CON-0009, INVALID as stated; restated as `[CON-0162 · provisional]`: a dimension is admitted only if a distinction required on the cases is inexpressible without it), the estate's model-integrity question (Ch. 0 §0.2 L58)" | Searched "model-integrity" across the R3 lines. | The register CON-0162 reads "admitted only if at least one distinction required on C is inexpressible without it". §0.2 L58 holds the three-way classification. Nothing from a starting context is cited. One leftover is listed as a restatement (R3, F10). |
| #25 | BOOK-OUTLINE L119 | register CON-0054 | faithful | "definition (PROVISIONAL, as the register has it; not disproved, B-05…" | Searched outline L111–120 and map for CON-0054. | The register is PROVISIONAL. Origin: I (integration §15). |
| #26 | F5 | §1.15 L21, L30; Part 1 report L192–194 | faithful | "Measurement or Finding (GKC's six natures, L21, have no "Observation")" | Searched "Measurement/Observation": only §1.11 L31, inside Part 1's "was" annotation. | L21 lists "Decision · Definition · Constraint · Description · Finding · Measurement". The annotation is in the Note cell, which F5 left empty. The record states this. "L21" is ambiguous (the section's own line versus GKC L36). Optional F12. |
| #27 | A-03 variants | §1.6 L13–L17; §1.14 L269, L351, L362, L399, L449 | faithful | e.g. L399 "It gains recognized standing only by an attestation act … (§1.6, A1-recognized)" | Scanned all 269 distinct R3 lines for A-03 phrasings. | §1.6 L17 defines A1-recognized as "a standing change is recognized only if a recorded act effects it". All five edits name that reading. L351 keeps "never feed back into the claim's standing" unqualified, with the reading named at the citation, which is what §1.6 L15 asks. Restatements that still lack the reading are in R2 and R6 below. |
| #28 | A-03 variant | §1.14 L337 | faithful (no edit) | "given A1 (A1-recognized) none can confer recognized standing" | None. | The line already carries the reading. |
| #29 | A-15 copy | §1.6 L31; §1.2 L86 | faithful | "With grant authority's conditions, act ∧ scope ∧ time (§1.6 L31)" | Map L484 names the grant sense (Part 1 judged it consistent). §2.8 L33 and §9.07 L122 are Part 5. | §1.6 L31 reads "Grant authority (§1.2 L86) = act ∧ scope ∧ time (conditions…)". |
| #30 | Role tags | ROLE-CLASSIFICATION-PROPOSAL §2 (L20–31); register; R3 concept lines | faithful | See the role tags table (§2). | R3 on the five concept IDs (65 concept lines). | All five follow the criteria. Two optional improvements, F14 and F15. |

**B-20 check (marker exception, change log, tags).**
- **Verbatim removals.** All 13 removed texts match the diff's "-" text exactly.
- **Line numbers.** The recorded lines hold: §1.16 L11, L92, L94, L162, L175, L179 and §1.17 L16, L23, L65, L70, L103, L115. The first-person lines (§1.16 L129, §1.17 L57) were also checked.
- **Resolvability.** The labels resolve in BASELINE-REVISIONS: R1-10 L18, R1-13 L21, RC-11 L91, RC-20 L100, RC-22 L102, RC-40 L242, RC-53 L339, as the row says. §8.05 L35 still reads "§1.16.8 RC-22", which resolves at BASELINE L102. §1.16.8 still holds RC-22's content at L179.
- **Lines kept.** §1.17 L65 is empty and §1.16 L162 and L163 are separate lines. Line counts are unchanged.
- **Marker exception.** The record states the exception (§1 L37 and §6.1 row 21), and its reading is "an annotation would itself be a correction note". I do not rule on the reading. The exception as stated covers revision tags and correction notes only. The three first-person edits (§1.16 L129, §1.17 L57, L115) carry no in-place annotation, and row L73 names only their sites.
- **Residual tags.** The unannotated residuals are §1.17 L18 "RC-40a" and L71 "(corrected RC-20a)". See the dispositions table (D4).

**Change log L72–L75.** The four rows match the edits they record. The one exception is F6 (the first-person before/after text).

## 2. Role tags table (#30, record §6.2)

| Concept | Tag | Criterion applied (in order) | Judgement | Reason |
|---|---|---|---|---|
| CON-0013 | supporting (notation) | 1 no: R3 shows only §1.17 L17, 01.99, register, outline L113, no Ch. 9 or 10 result. 2 no: the register history says "by resolution mode only". 3 yes: a name splitting "decision" by resolution mode. | follows | B's ground ("empty; I propose supporting (notation)") is met. The outline's "A" is a different dimension and the cell says why criterion 2 is no. The outline L113 still shows "A (0013)". Optional F14. |
| CON-0014 | supporting (notation) | 1 no: no settled result cites it (register links CON-0123 and CON-0124 are Ch. 5 concept rows, not settled results as §2 defines them); CE* reads acts. 3 yes. | follows; the cell does not state the criterion 2 answer | The definition "(DA, ARB, sponsor)" names estate roles. The history ("by resolution mode only") supports "no" on criterion 2. Optional F15. |
| CON-0015 | record of the estate | 2 yes (the freezes are the estate's); the tie rule applies because the concept makes no judgement; 4 yes. | follows | The concept reports S0017's freezes. The INVALID judgement is the register's and the book's. |
| CON-0023 | supporting (notation) | 3 yes: "a notation is a name, symbol or homonym split". | follows | Criteria 1 and 2 are not stated in the cell. That is the house form, as in Part 1's tags. |
| CON-0266 | supporting (viewpoint) | 3 yes: "a viewpoint is a reading of a source that produced no new result". | follows | The book refutes the reading, so it produces no result. |

## 3. VERIFY-FIRST table

| Finding | Defect exists | Evidence |
|---|---|---|
| B-01 | yes | L257 against the status box L210 and §9.7 result 2. |
| B-02 | yes | §8.194 C2 and §8.192 C3 say an empty search is E2, not E1. The record's cite "§8.192 L50" is a slip: the quoted phrase is at L52 (and L51). Record only, no book fix. |
| B-03 | yes | S0015 L66 against the L488 wording. |
| B-04 | yes | The restriction is built from S0016 L43, L54, S0018 L27, S0019 L102 and S0020 L24. |
| B-05, B-06 | yes | §2.1 L21 says "not shown to be independent". |
| B-07 | yes | §0.8 L18 is already restricted. CON-0139 is INVALID. |
| B-08 | yes | L3 and L73 against the heading. |
| B-09 | yes | L152–162 are general ("test must match the kind of claim"). |
| B-10 | yes | The scope was only in the marker. |
| B-11 | yes | No status at L384. L522 lists it. |
| B-12 | yes | The refutation is the Int sub-bullet at L163. |
| B-13 | yes | S0129 L187 reads "did not". |
| B-14 | yes | L431 and §1.17.5 L131 use OQ-24 for the rule-conflict question. IA was not checkable. |
| B-15 | yes (internal) | Compared with L45. V3 was not available. |
| B-16 | yes | The map lacks the status words. |
| B-17 | in part | §8.189 C4 supports the edit, with a "narrowed" qualifier (see #18). §8.151 C1: see D1. |
| B-18 | yes | §1.12 L26 gives only "sufficient integrity". |
| B-19 | yes | §2.10 L24 carries the A-F10 qualification. |
| B-20 | yes | Rulebook L154. |
| B-21 | yes | The four labels were unglossed. DB-2 is at §4.1 L17–18, so the commission's "L132" is beyond a 95-line file. |
| B-22 | yes | The register is PROVISIONAL. |
| B-23 | yes | "the clearest statement in the sources" is a judgement. |
| B-24 | yes | The premise had no reference in the book. |
| BOOK-OUTLINE L119 | yes | The register says PROVISIONAL. |
| F5 | yes | §1.15 L21 and L30. |
| A-03 variants | yes, except L337 | See #27 and #28. |
| A-15 copy | yes | §1.6 L31. |

## 4. Restatements

**In Ch. 1, the map, outline, TODO or register: not carrying their claim.**
- **R1.** §1.13 L42 (header) and L15 (index row) still carry "Ded" after #8. Fixes F2 and F3.
- **R2.** §1.14 L397 (header 1.14.4-12) and index row L47 read "gains standing only by an attestation act". L399, the claim text, now reads "gains recognized standing". Fixes F8 and F9.
- **R3.** §1.16 L130, the bullet `- "Orthogonal, necessary and sufficient" is **asserted, not shown**.`, still carries the replaced criteria (CON-0009's wording, INVALID as stated), while L123 now cites CON-0162. Fix F10.
- **R4.** §1.16.8 heading: see #10 and F4.
- **R5 (optional).** BOOK-OUTLINE L113 shows "A (0013) / K? (0014)", and the register role is now "supporting (notation)". The tag cells state the difference but the outline carries no note. F14, optional.
- **R6 (optional).** §1.14 L416, "§1.6 governs *changes of standing*", is an A-03-style scope sentence without the reading. F16, optional.

**Restatements checked and carrying.**
- The index rows of §1.13–§1.17 (01.00 L48–56) are titles only and no title changed.
- The §1.14 index rows 1.14.5-13 and 1.14.5-14.
- Map L34, L37, L141, L42 and L484.
- TODO T1-47, T1-48, T1-51 and SEQ-0007.
- BOOK-OUTLINE L114 and L119.
- Register CON-0266, CON-0012 and CON-0054.

**Outside Ch. 1, needing the same change and not listed as a Part 5 input or carried.**
- **O1.** §8.117 L81 quotes the replaced wording: `"Standing enters only at the top, from human acts" (§1.14 L362)`. L362 now reads "recognized standing enters only at the top". The R3 scan found it, and the record's R3 table does not dispose of it. §8.117 L166 and §8.120 L96 give only pointers. Optional F17, for Part 5 or the carry list.
- **O2.** §3.5 L46 and register CON-0260's meaning cell: "a projection confers no standing … follows from A1". These are A-03-style phrasings (A1 named, reading not) outside the record's list. Part 5 to judge. No fix is offered.
- **O3.** Revision tags in §2.10 L26 ("revision RC-35") and L30 ("revision RC-60"), and §2.11 L31 ("revision RC-68"), are not in the record's carry statement. That statement names Ch. 0, §1.1–§1.12, §2.9 and "Lookback B". My search covered only §2.9–§2.11.
- **O4.** Record only: §2's "§8.192 L50" slip, noted in §3.

## 5. Dispositions table

| Item | Supported? | Phrase read | Reason |
|---|---|---|---|
| D1. B-17, §8.151 C1 not cited | supported (reservation on the reason) | §8.151 C1 L57: "Difference, incompatibility, falsehood. Kept apart … in direction with producers' entries side by side and no recorded state for conflicts between items (§8.144 C3; §8.42 C5)" | §8.189 C4 is the proper home. The record's reason ("about claims, not conflicting decisions") is imprecise, because the bullet speaks of "conflicts between items". That echo supports the narrowing in F5. |
| D2. §1.14 L337 not edited | supported | "given A1 (A1-recognized) none can confer recognized standing" | The line already carries the reading. |
| D3. Revision tags in Ch. 0, §1.1–§1.12, §2.9 and "Lookback B" to the carry list | supported (list incomplete) | `revision RC-12` in §2.9 L71; `revision RC-n` in 00.02 and 01.06 | The proposal §8 scopes B-20 to §1.16–§1.17, and Rulebook L155 reads "brought into line at its chapter's rotation". The sites exist. The list omits §2.10 L26, L30 and §2.11 L31 (see O3). |
| D4. §1.17 L18 "RC-40a" and L71 "(corrected RC-20a)" not edited; carry list | **not supported** | L18 "…TODO T1-51; RC-40a)"; L71 "…is **Int**, not shown (corrected RC-20a)." | The proposal §8, Part 2, reads "B-20 moves revision and process tags out of §1.16–§1.17". Rulebook L154 reads "no revision tags or correction notes in the theory text". Both are tags or notes of that kind in those sections. B-20's own list is examples ("revision RC-40/53/20/11/22…"), and its resolved-when is "No process tags remain". Fixes F11a–F11d resolve it, or the Principal decides. |
| D5. §10.2 L30, L90 carried | supported | "ARCH-INV-1 (§1.14.2-1)" without "relayed (V3)" | Proposal §8 "Not applied". |
| D6. §8.145 and §8.147 carried | supported | §8.145 L84 and §8.147 L57 cite "§1.14.5-13 (e)" | One hit each. They cite the practice rival, not the "applied as binding" wording. |
| D7. Change log L25 "§1.13.1 C1" | supported | the old row's alternative C1 | A historical row. The mechanical check lists it as unresolved with a reason. |
| D8. Change log L9 "144 grants" | supported | "independent recount of the live grant record (144 grants)" | A historical row. A change-log "before" text is not a copy (§4). |
| D9. TODO rows decided within the kernel (T1-03, T1-12, T1-13, T1-18, T1-20, T1-21) | supported | T1-03 L26 "decided within the kernel for its parameters" | State, not a finding. |
| D10. Concept verdicts to SETTLEMENT.md | supported | integration §7 L261–270 | No status change. |
| D11. A-03 phrasings outside Ch. 0–1 (8 lines) | supported | see below | Each restates the axiom without a named reading. |
| D12. Record §7 checks | supported | — | I reran the register parse (279 rows including the header, 278 concept rows, 14 fields), the quote check (7, 16, 0, 0, 4), the mechanical check (681 resolved, 1 unresolved at 01.99 L25, 0 duplicates), register_home_check (254 rows, 0 flags, 5 untagged) and claim_copies (0 flags, no qualified claims parsed). The `Nc N` hunks claim is reported, not shown. |
| D13. Record §10 deviations | supported | — | The two line-break slips are repaired (line counts equal; §1.17 L65 empty; §1.16 L162 and L163 separate). The F5 annotation is in the Note cell, as the diff shows. The DB-2 correction is stated as it is (§6.1 row 22; the commission's wrong figure kept as committed). |
| D14. Record §6.2 (279 rows × 14 fields, exactly five rows changed) | supported | — | The diff shows exactly CON-0013, CON-0014, CON-0015, CON-0023 and CON-0266. The "279" includes the header line. |
| D15. Correction of Part 1 §12.3 | supported | Part 1 §12.3 L314 "These are B's five concepts" | The tool defines "untagged" as a section file with no status tag for the ID. CON-0013, CON-0014 and CON-0266 carry tags (§1.17 L17–18, §1.14 L519), so they cannot be among the five. CON-0015 and CON-0023 carry no tag in 01.14 and may be among them. Identity of the five is not listed by the tool. "Same count as before Part 1" is reported, not shown. |
| D16. Commit order | supported | Proposal §11 item 6 "Commits only after the verifier's judgements are resolved…" | The record states the difference (§5 order note, §11). Whether the GE reported it to the Principal is reported, not shown. |

**D11, line by line.** I read each line. None names a reading. §8.19 L66, §8.32 L116 and §8.33 L117 cite §9.15 G3 rather than §1.6, so they restate the wording but anchor it in the kernel's form. Whether they bear the same fix belongs to Part 5. The record's "With a named reading" lines (§8.88 L32, §9.09 L93, §9.12 L59) were not read by me.

| Line | What it says | Restates §1.6 without its reading? |
|---|---|---|
| §8.127 L39 | "standing changes only by a recorded act" | yes |
| §8.131 L70 | "standing changes only by authorised acts (A1)" | yes (A1 named, no reading) |
| §8.134 L54 | "standing changes only by a recorded act" | yes |
| §8.19 L66 | "standing changes only by acts in the record (§9.15 G3, quoted…)" | yes (cites G3) |
| §8.32 L116 | "standing changes only by recorded acts (§9.15 G3)", with "Form only" | yes (cites G3) |
| §8.33 L117 | "standing changes only by recorded acts (§9.15 G3)" | yes (cites G3) |
| §8.38 L135 | "Under A1, standing changes only by a recorded act" | yes (A1 named, no reading) |
| §8.146 L1 | a title: "advanced only by recorded acts, agreed with A1" | yes (A1 named, no reading) |

## 6. R3

- **Count holds.** I reran `inbound_citations.py` on the record's 12 targets. It gives 416 output lines: 48 headers, 303 section-only lines (§1.13 148, §1.14 47, §1.15 9, §1.16 74, §1.17 25), 65 concept lines (6, 9, 6, 5, 14, 16, 9) and 0 claim lines.
- **What I read.** All 47 §1.14 lines, all 65 concept lines for the seven concepts, and every line in §1.13, §1.16 and §1.17 that cites a specific line. I also read a sample of the other lines in full, including §8.88 L11, §8.117 L35, L81 and L166, §8.120 L96, and §8.145 L84 and §8.147 L57.
- **Lexical scan.** I scanned all 269 distinct non-change-log lines for 18 corrected wordings plus A-03-style phrasings.
- **Disposition.** It holds with three exceptions:
  - §8.117 L81 (O1) restates the replaced wording and has no disposition in the record.
  - §3.5 L46 and register CON-0260 (O2) are A-03-style variants.
  - THEORY-MAP L484 (grant-sense "act × scope × time") is consistent per Part 1.
- **Other hits.** §9.10 L131 ("Root-acts bullet") concerns root acts, and the register history cells concern root acts. Both are unaffected.
- **Limit.** The scan is lexical and the section-only lines are not all read in context.

## 7. Exact fixes

The "old" strings below are copied from the files as they now stand. I checked each occurs once in its file. Line references and quotations were checked with `line_ref_check.py` (no flag at edited lines) and by hand.

**F1.** `06-theory/manuscript/chapter_01/01.17-who-may-reject-who-may.md` (L83), for #2.
- Old: `an examined but empty search is E2, not known, the default reading (§8.194 C2; §8.192 C3; consolidation S0755–S0786, B-02)`
- New: `an examined but empty search is E2, not known, not E1 (§8.194 C2; §8.192 C3; consolidation S0755–S0786, B-02)`

**F2.** `06-theory/manuscript/chapter_01/01.13-authority-as-a-recorded-reference.md` (L42), for #8.
- Old: `(Src, AMS L214–226; classification Ded).**`
- New: `(Src, AMS L214–226; classification Int).**`

**F3.** the same file (L15), for #8.
- Old: `| 1.13.1 | 1.13.1-3 | The mechanism never holds authority: it holds a reference (Src, with a Ded classification) |`
- New: `| 1.13.1 | 1.13.1-3 | The mechanism never holds authority: it holds a reference (Src, with an Int classification) |`

**F4.** `06-theory/manuscript/chapter_01/01.16-consistency-boundaries-time-and-reproducibility.md` (L145), for #10.
- Old: `### 1.16.8 Acceptance of an empirical claim requires an attack matched to the claim; absence must be visible`
- New: `### 1.16.8 Acceptance requires the test its kind of claim needs (an attack for an empirical or implementation claim); absence must be visible`

**F5.** `06-theory/manuscript/chapter_01/01.14-state-is-not-authority-roles.md` (L141), for #18.
- Old: `; for acts the book keeps the conflict and resolves content conflicts at use (§8.189 C4)`
- New: `; for acts, within D, two conflicting adoptions both stay current and content conflicts are resolved at use, narrowed: a conflict between two non-rule items is neither recorded nor reported (§8.189 C4; §8.35 C4 (i-a))`

**F6.** `06-theory/manuscript/chapter_01/01.99-change-log.md` (L73), for #21.
- Old: `first person replaced at §1.16 L129 and §1.17 L57, L115 (B-20)`
- New: `first person replaced at §1.16 L129 ("My point" → "This point"; "What I add" → "What this section adds"), §1.17 L57 ("my **analogy**" → "the book's **analogy**") and L115 ("My first answer" → "A first answer") (B-20)`

**F7 (optional).** `06-theory/manuscript/chapter_01/01.14-state-is-not-authority-roles.md` (L322), for #22.
- Old: `a question for the Principal: whether in-estate instances can count as independent, Ch. 4 §4.1 L18`
- New: `a question for the Principal: whether in-estate instances can ever count as independent recurrence, Ch. 4 §4.1 L18; what independence this book's own reviews can claim, Ch. 8 §8.06 L26`

**F8.** the same file (L397), for R2.
- Old: `**1.14.4-12. A derived representation gains standing only by an attestation act (Int; reconciles P-8 with the case):**`
- New: `**1.14.4-12. A derived representation gains recognized standing only by an attestation act (Int; reconciles P-8 with the case):**`

**F9.** the same file (L47), for R2.
- Old: `| 1.14.4 | 1.14.4-12 | A derived representation gains standing only by an attestation act (Int; reconciles P-8 with the case) |`
- New: `| 1.14.4 | 1.14.4-12 | A derived representation gains recognized standing only by an attestation act (Int; reconciles P-8 with the case) |`

**F10.** `06-theory/manuscript/chapter_01/01.16-consistency-boundaries-time-and-reproducibility.md` (L130), for R3.
- Old: `- "Orthogonal, necessary and sufficient" is **asserted, not shown**.`
- New: `- "Orthogonal, necessary and sufficient" (CON-0009's wording, INVALID as stated; the book's test is CON-0162) is **asserted, not shown**.`

**F11a–d.** for D4 (not supported).
- F11a, `06-theory/manuscript/chapter_01/01.17-who-may-reject-who-may.md` (L18):
  - Old: `no governing record; TODO T1-51; RC-40a).`
  - New: `no governing record; TODO T1-51).`
- F11b, the same file (L71):
  - Old: `**Int**, not shown (corrected RC-20a).`
  - New: `**Int**, not shown.`
- F11c, `06-theory/manuscript/chapter_01/01.99-change-log.md` (L74):
  - Old: `L70 "; revision RC-20"; L103`
  - New: `L70 "; revision RC-20"; L18 "; RC-40a"; L71 " (corrected RC-20a)"; L103`
- F11d, the same file (L74):
  - Old: `RC-40 L242, RC-53 L339)`
  - New: `RC-20a L216, RC-40 L242, RC-40a L270, RC-53 L339)`
- Both labels resolve in BASELINE-REVISIONS (RC-20a L216, RC-40a L270).

**F12 (optional).** `06-theory/manuscript/chapter_01/01.17-who-may-reject-who-may.md` (L47), for #20.
- Old: `the rule's own record lacks approver, reason and validity, Int; consolidation S0755–S0786, B-19)`
- New: `the rule's own record lacks approver, reason and validity, Int; RS is not on the allowed list and is not checked there; consolidation S0755–S0786, B-19)`

**F13 (optional).** `06-theory/manuscript/chapter_01/01.15-the-pks-concept-vocabulary-tested.md` (L30), for #26.
- Old: `(GKC's six natures, L21, have no "Observation")`
- New: `(GKC's six natures, listed at L21 above, have no "Observation")`

**F14 (optional).** `06-theory/manuscript/BOOK-OUTLINE.md` (L113), for R5.
- Old: `A (0013) / K? (0014) / — (0012 PROVISIONAL; consolidation S0428–S0452, I-02)`
- New: `A (0013; register role supporting (notation), consolidation S0755–S0786, Q1) / K? (0014; register role supporting (notation), same) / — (0012 PROVISIONAL; consolidation S0428–S0452, I-02)`

**F15 (optional).** `06-theory/CONCEPT-REGISTER.tsv`, CON-0014 role cell (raw quoting kept), for the role tags.
- Old: `no settled result cites it and CE* reads acts, not this name, so criterion 1 is no; the outline's mark ""K?"", L113; criterion 3)`
- New: `no settled result cites it and CE* reads acts, not this name, so criterion 1 is no; the definition holds for any estate with authority acts, so criterion 2 is no; the outline's mark ""K?"", L113; criterion 3)`

**F16 (optional).** `06-theory/manuscript/chapter_01/01.14-state-is-not-authority-roles.md` (L416), for R6.
- Old: `§1.6 governs *changes of standing*, and a gate changes no standing`
- New: `§1.6 (A1-recognized) governs *changes of recognized standing*, and a gate changes no standing`

**F17 (optional, outside Ch. 1, Part 5 or carry).** `06-theory/manuscript/chapter_08/08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md` (L81), for O1.
- Old: `"Standing enters only at the top, from human acts" (§1.14 L362)`
- New: `"recognized standing enters only at the top, from human acts" (§1.14 L362)`

## 8. Summary

- Edits judged: 30 (#1–#30, covering B-01 to B-24, BOOK-OUTLINE L119, F5, A-03 variants, A-03 L337, A-15 copy, role tags).
- Faithful: 24.
- Faithful in part: 6 (#2, #8, #10, #18, #21, #22).
- Not faithful: 0.
- Dispositions not supported: 1 (D4, §1.17 L18 "RC-40a" and L71 "(corrected RC-20a)").
- Restatements not carrying: R1–R3 and R4 (Ch. 1 and register), plus optional R5 and R6. Outside Ch. 1: O1–O3, plus the record-only slip O4.
- R3 count holds (416 = 48 + 303 + 65 + 0). One undisposed line: §8.117 L81.
- Fixes F1–F6, F8–F11 and F11a–d address findings. F7, F12–F17 are optional.

## 9. Your own deviations (the verifier's)

- One command began with `cd /dev/null 2>/dev/null;`, a `cd`.
- Two commands assigned unused shell variables: `B=/home/…/docs/knowledgeos;` and `D=/dev/null;`. Neither was used to hold or build a path I read.
- I used `python3 -I -c` scripts with internal loops and literal paths. One script opened the files named in my R3 scratch output (files the tool lists). The output is in my scratchpad.
- I ran `sed -n`, `cut`, `head` and `grep` through pipes, each with full literal paths.
- Files opened outside the explicit copy list:
  - Corpus S0016, S0017, S0018, S0019 and S0020 (single lines, through CORPUS-ALLOWED), because the record's B-04 evidence names them.
  - §8.35 (one line, the home cited inside §8.189 C4).
  - §2.8 (E1 to E10 definitions, cited by the §1.17.3 heading).
  - §2.9 and §2.11 (tag search for O3).
  - §3.5 L46, §6.7 L64 and §8.117, §8.88, §8.120 lines (R3-listed).
  - The §6.6 C1 header.
- I did not open §6.6 beyond its C1 header, S0128, or the V3, IA and AB sources. I did not open the register's `book_location` homes beyond those named above.
- I did not open any file or source on the Never list.

## Files opened

Base `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`.

**Commission and method:**
- `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-COMMISSION-PART-2.md`
- `03-methodology/RULEBOOK-v1.7.md` (whole)
- `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole)
- `03-methodology/METHOD-VERSIONS.md` (grep only)

**Record and what the edits answer** (all under `06-theory/manuscript/review/`):
- `CONSOLIDATION-S0755-S0786/STAGE2-PART-2.md` (whole)
- `CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-2.txt` (whole)
- `CONSOLIDATION-S0755-S0786/STAGE2-PART-1.md` (grep for L26, L47, L204, L309–314)
- `CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-1.md` (L29–31, L93–104, L116–137, L168–169, L186–205, plus grep)
- `CONSOLIDATION-S0755-S0786/REPORT-B.md` (whole)
- `CONSOLIDATION-S0755-S0786/INTEGRATION-REPORT.md` (L148–166, L257–282, grep rows on B and L119)
- `CONSOLIDATION-S0755-S0786/SETTLEMENT-PROPOSAL.md` (L18–35, L49–60, L93–122, L165–186, L258–290, greps)
- `CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (L20–32)

**The 12 State-table files** (under `06-theory/`): read through the diff, plus targeted reads and greps:
- `CONCEPT-REGISTER.tsv`, `THEORY-MAP.md`
- `manuscript/BOOK-OUTLINE.md`, `manuscript/BASELINE-REVISIONS.md`
- `manuscript/chapter_01/` files:
  - `01.00-index.md`, `01.06-nothing-but-an-act-confers.md`
  - `01.13-authority-as-a-recorded-reference.md`, `01.14-state-is-not-authority-roles.md`
  - `01.15-the-pks-concept-vocabulary-tested.md`
  - `01.16-consistency-boundaries-time-and-reproducibility.md`
  - `01.17-who-may-reject-who-may.md`, `01.99-change-log.md`
  - `TODO.md`

**Other chapters** (under `06-theory/manuscript/`):
- `chapter_00/`: `00.02-what-knowledgeos-names.md`, `00.08-look-back-review-after-sections-0.md`
- `chapter_02/`:
  - `02.01-why-rules-need-structure.md`
  - `02.08-scope-silence-and-three-valued-applicability.md`
  - `02.09-how-strongly-a-rule-binds.md`
  - `02.10-the-rules-with-meaning-and.md`
  - `02.11-exceptions-and-the-rule-lifecycle.md`
- `chapter_03/`: `03.02-derived-attributes.md`, `03.05-ontology-layers.md` (one line)
- `chapter_04/`: `04.01-from-observation-to-pattern.md`
- `chapter_06/`: `06.06-agent-harnesses-linked-not-copied.md` (the C1 header), `06.07-a-platform-drawn-without-its-kernel.md` (one line)
- `chapter_08/`:
  - `08.05-verifying-a-reconstruction.md` (one line)
  - `08.06-independence-of-a-check.md`
  - `08.19-acknowledged-is-not-recorded-and-the-anchor-must-guard-the-destructive-act.md`
  - `08.32-what-the-estate-cannot-evaluate-the-book-takes-as-input.md`
  - `08.33-a-new-item-is-not-unknown-and-lenses-from-one-line-are-one-voice.md`
  - `08.35-revision-keeps-history-contradiction-stays-visible-and-a-position-moved-by-assertion.md`
  - `08.38-reliability-is-not-standing-one-chain-carries-four-axes-and-authority-has-three-meanings.md`
  - `08.88-a-lifecycle-as-a-state-machine-a-reply-that-asks-state-event-or-assessment-and-a-split-between-deciding-and-applying.md`
  - `08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md`
  - `08.120-a-verdict-is-not-a-decision-evidence-as-a-status-an-observation-acquires-and-absence-kept-from-non-existence.md`
  - `08.127-authoritative-observed-inferred-kept-apart-agreed-smoothing-as-a-past-valid-time-at-a-later-cut-and-an-inference-ladder-that-accepts-without-an-act.md`
  - `08.131-the-record-as-sufficient-state-against-a-present-state-summary-transitions-as-appends-agreed-and-one-estimated-knowledge-state-against-standing-and-class-kept-apart.md`
  - `08.134-knowledge-as-a-time-indexed-state-agreed-in-form-content-kept-from-authority-agreed-and-a-system-that-represents-its-own-boundary-agreed-in-direction-with-u.md`
  - `08.145-status-functions-against-acts-under-grants-constitutive-speech-agreed-with-c1-constitute-knowledge-as-capacity-with-no-counterpart-and-a-corpus-that-records-no-links.md`
  - `08.146-a-status-ladder-advanced-only-by-recorded-acts-agreed-with-a1-a-surviving-hypothesis-still-a-hypothesis-and-classification-kept-apart-from-its-sources.md`
  - `08.147-knowledge-not-reduced-agreed-supported-never-silently-known-agreed-a-self-report-not-proof-commitment-and-entitlement-split-into-acts-and-evidence-and-inferential-relations-with-no-kind.md`
  - `08.151-measurement-results-with-a-status-truth-assessments-not-truth-scale-types-regime-relative-and-projection-as-conditional-expectation-a-homonym.md`
  - `08.189-a-status-report-counted-with-its-copy-dimensions-that-change-without-the-world-a-coverage-percentage-that-needs-a-finite-relevant-set-and-conflict-kept-for-an-act.md`
  - `08.192-twelve-open-points-restated-a-dimension-not-a-statement-kinds-of-absence-zero-a-lens-not-a-dimension-and-underdetermination-kept.md`
  - `08.194-the-absence-lens-read-in-order-its-branch-citations-checked-ten-non-collapses-mapped-and-a-decreasing-distance-not-convergence.md`
  - the chapter indexes `08.00-index.md`, `09.00-index.md`, `00.00-index.md`, `02.00-index.md`, `03.00-index.md`, `04.00-index.md`, `06.00-index.md` (grep -F for filenames)
- `chapter_09/`: `09.07-boundary-test-the-evaluator.md`, `09.13-the-evaluator.md` (filename only, not opened)
- `chapter_10/`: `10.02-bounded-contexts.md` (L30, L90)

**Corpus** (under `docs/knowledgeos/`, through `knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`):
- S0015 `KnowledgeOS_Independent_Review_Phase_B.md` (L58–73)
- S0129 `reviews/2026-08-19-KOS-AIP-GOV-STATE-DURABILITY-po-arb-position-registration.md` (L180–193)
- S0016 `KnowledgeOS_Meta_Model.md` (L43, L54)
- S0017 `KnowledgeOS_Engineering_Decision_Model_Discovery.md` (L55)
- S0018 `KnowledgeOS_Engineering_Progression_Model.md` (L27)
- S0019 `KnowledgeOS_Mission_Discovery.md` (L102)
- S0020 `KnowledgeOS_Ontology_Architecture_Classification.md` (L24)

**Scratch (mine):**
- `/tmp/claude-1891886374/s/725670629544/scratchpad/r3.txt`
- `/tmp/claude-1891886374/s/725670629544/scratchpad/lrc.txt`

## Commands and searches run

All with literal paths, no git, no globs, no recursive search.

- **`sha256sum`** on the 12 State files.
- **R3 and tool runs:**
  - `inbound_citations.py --root <lane>` on §1.13, §1.14, §1.15, §1.16, §1.17 and CON-0013, CON-0014, CON-0015, CON-0023, CON-0033, CON-0054, CON-0266 (output to scratch).
  - `line_ref_check.py` on §1.13–§1.17.
  - `mechanical_checks.py --root --files` on §1.13–§1.17, 01.99 and TODO.
  - `register_home_check.py --root`.
  - `corpus_quote_check.py` on §1.13–§1.17.
  - `claim_copies_check.py` with `--section` for §1.13–§1.17.
  - `--help` of the tools above.
- **`grep -F -e`** for filenames in the chapter indexes (08, 09, 00, 02, 03, 04, 06). These were file-by-file, filenames only, with `cut`.
- **`grep -n -F`, `-c` and `-E`** (patterns inside files already opened) for:
  - the corrected wordings;
  - claim headers in §8.189, §8.151 and §8.194;
  - "default" in §8.192 and §8.194;
  - E1 and E2 in §2.8;
  - restatement patterns in the index, map, TODO, outline and register;
  - "OQ-24", "Root-acts bullet", "revision RC-", "batch C-1" and "RC-" in §1.16–§1.17;
  - "DB-2" in §4.1;
  - "1.14.5-13" in §8.145 and §8.147;
  - the BASELINE-REVISIONS labels;
  - the "untagged" statement in STAGE2-PART-1.
- **`sed -n`** line prints of the files listed above (with `cut -c`).
- **`wc -l`** on the edited files and on §4.1.
- **Seven `python3 -I -c` scripts** with literal paths:
  - the register csv parse (279 rows, 14 fields);
  - R3 line extraction;
  - an R3 lexical scan (269 distinct lines, 18 wordings);
  - an A-03 phrasing scan;
  - uniqueness counts for every "old" string in §7;
  - residual tag lines in §2.9–§2.11;
  - L65, L337 and L416 prints.
- **Count greps** over the diff file for "-" and "+" lines (approximate, not relied on).
