CONSOLIDATION S0571–S0596: INTEGRATION REPORT

## 0. Starting context (D-T1)

| Item given to me | Used? |
|---|---|
| Agent system prompt (independent reviewer, read-only, file limits, report form) | Yes. It governed access and the report form. |
| The Professor's dispatch (commission path, copy path, tool folder, scratch path, opening line) | Yes, for paths. |
| User-global CLAUDE.md (SDK and model notes) | No. |
| Project CLAUDE.md and .claude/CLAUDE.md (PublicDigit, EP/EKS, methodology freeze, session and commit rules) | No. I wrote nothing to the repository. |
| git status snapshot (branch election-flow-updated; modified and untracked files) | No. I opened none of the listed files and ran no git command. |
| Recent commit subjects (including "consolidation S0571–S0596 reports A–H saved") | No. |
| Commit-attribution reminder; MCP server instructions | No. |

## 1. Summary (10 lines)

1. **No critical finding.** Four high findings are confirmed:
   - A-01: "zero formal" stands beside "formal ≈2";
   - A-02: CON-0020's stated INVALID reason against §1.6 L42;
   - F-B01: "validity … exist" against §1.13's 0/144;
   - D-01 = D2-01: §8.155 C1 cites §8.148 C1 for the opposite of what that section says.
2. Two high ratings are lowered to normal (C-01; C-15 = F-15). One is lowered from C2's high (F-01 = C-16). The reasons are in §2.
3. **Paired reviews of §8.151–§8.155.** Confirmed findings by both reviewers, the first only, and the second only:

   | Section | Both | First only | Second only |
   |---|---|---|---|
   | §8.151 | 4 | 8 (C) | 4 (C2) |
   | §8.152 | 2 | 3 (C) | 2 (C2) |
   | §8.153 | 3 | 3 (C) | 3 (C2) |
   | §8.154 | 4 | 10 (D) | 6 (D2) |
   | §8.155 | 8 | 3 (D) | 5 (D2) |

   The pair members overlap little. Each pair found real defects that the other member missed.
4. **Settlement re-homings introduced four defects in §8.155:** D-01 (W1-03), D-02 (W2-09), D-06 (W2-01) and D-16 (W2-02).
5. **Qualifier tool (K12), 59 unique flags on §8.151–§8.155.**
   - Reviewers disposed of 106 flags in total: 15 confirmed, 91 false alarms (86%).
   - After I resolved the disagreements, 4 of the 59 unique flags are confirmed (93% false alarms).
   - The tool parses no claim in Ch. 0–1 and reads no line of 08.SUMMARY block 10. Most of the real drops were found by hand.
6. **Check 14 (the four derivations).**
   - Correct as settled: continuity, "incomparable" (with its R3 line), and "derived, not stored".
   - The metric witness is right in substance, but its parenthetical is still misworded (C-05).
   - The truth-label correction holds as hedged. Its reason is incomplete (INT-01, new).
7. **Check 15.** All five K8 deviations are recorded. The record for C157 is unlabelled and states no effect. C159 and C161 have stamp problems (INT-03, INT-04). One item that inventory A could have primed ("all three K4") is not on C160's primed list and is wrong against S0586 L42 (D2-16). The sha256 of inventory B matches.
8. **Check 16.** I compared the ranges with `diff`. S0578 L827–1192 equals S0577 L1–366 exactly. S0585 L475–946 equals L1–472 except that the last line has a trailing space and no final newline. Both "counted once" dispositions are right, and no second-line counting was found.
9. **Rotated chapters.** All 25 findings of A and all 18 of B are confirmed, each spot-checked or accepted on the stated evidence. The concept verdicts of A and B stand. CON-0186 VALIDATED rests on one reviewer.
10. **Coverage.** Within scope, no section was left unread and no concordance line was left unjudged (713 of 713, which I re-counted). The remaining gaps are listed in §13.

**Process independence:** this is process independence only. I wrote none of the work, I am of the same model family as the author and the reviewers, and I saw the reports only as integration inputs.

## 2. Findings (verified on the copy and the cited sources)

Verdict codes: **C** confirmed · **M** modified · **R** rejected. Severities are mine.
- "checked" = I read the cited lines myself.
- "acc." = accepted on the reviewer's quoted evidence, not re-read line by line.

**Ch. 0–1 (A, B)**

| ID(s) | V | Sev | Ch. | Evidence (verified) | Correction |
|---|---|---|---|---|---|
| A-01 | C | high | 0, 1 | checked: 00.02 L9, 00.07 L33 and §1.8 L29 against the table at L66–76 (S0014 "≈2 formal") | Attribute "zero" to GA, with its own unit; otherwise drop "formal" |
| A-02 | C | high | 1 | checked: register CON-0020 history against §1.6 L42 and CON-0163 ("open, no source") | Settlement: cite the demonstration, or re-grade by W11 |
| A-03 | C | normal | 1 | checked: §1.6 L35 "Neither opens the door alone"; "converse" is the wrong relation | As A |
| A-04 | C | normal | 1 | checked: §1.8 L27 against S0028 L142 | As A |
| A-12 | C | normal | 1 | checked: §9.13 L87 (the P row), L129 | As A |
| A-13 | C | normal | 1 | checked: §1.7 L7, L10, L12; §9.10 L94, L163 | As A |
| A-10 | C | normal | 1 | checked: §1.11 L21 "cited-only, E-02" | As A |
| A-19, A-20 | C | normal | map, 01.00 | checked: map L13, L31, L32, L40 | As A. Map L40 is merged with F-B02 |
| A-05–A-09, A-11, A-14–A-18, A-21–A-25 | C | normal | 0, 1 | acc. | As A |
| F-B01 | C | high | 1 | checked: 01.14 L456–458 against §1.13.2-1 (0/144) and §8.28 C4 | As B |
| F-B02 | C | normal | 1 | checked: §1.17.5 L105 against §9.10 L94, L163 | As B |
| F-B03, F-B04, F-B05 | C | normal | 1 | checked: 01.14 L502, L232, L200 | As B |
| F-B07, F-B08 | C | normal | 1 | checked: 01.13 L50, L81; 01.16 L108, L110, L173 | Use the settled lineage form |
| F-B10, F-B13, F-B19 | C | normal | 1 | checked: 01.13 L130; TODO L54, L77; register rows CON-0013 and CON-0014 | As B |
| F-B06, F-B09, F-B11, F-B12, F-B14, F-B15, F-B17, F-B18 | C | normal | 1 | acc. | As B |

**§8.151–§8.155 (C, C2, D, D2)**

Columns: ID(s) · verdict · severity · evidence · correction · window · source · settlement (S) or draft (D) · reconstruction (Rec) or claims (Cl) · class.

| ID(s) | V | Sev | Evidence (verified) | Correction | Win | Src | S/D | Rec/Cl | Class |
|---|---|---|---|---|---|---|---|---|---|
| C-01 | M | normal (not high) | §8.139 C2 header: "placement by removal a divergence". S0572 L1006: "That should be the gate". §8.143 does not mention S0511. | Add "used by S0572 as its gate for kernel primitives; placement by removal a divergence (§8.139 C2)". S0511's home is §8.139 C2, not §8.143. No result rests on it, so normal. | C157 | S0572 | S (W-15) | Cl | missed home |
| C-02 (substance) | C | normal | §9.18 L69, L70, L144 ("U is never shown as 'not attested'") | Split the cases: UNKNOWN with no named alternatives goes to "not attested"; with named alternatives, in form with U | C157 | S0572 | S | Cl | other |
| C-03 = F-06 (+ C-02's pointer) | C | normal | §9.18 L69 is "not attested"; §9.20 L64 is blank and L65 holds the line | Correct to L69 and L65 | C157 | S0572 | S | Cl | other (stale pointer) |
| C-04 | C | normal | §9.10 L36 (equality of identifiers); §9.13 L40 (counting uses), L45 (scope inclusion) | Extend the premise: identifier equality, scope inclusion, use counts and orders, each admissible on its scale. The conclusion survives. | C157 | S0573 | S (W-11) | Cl | other (proof step) |
| C-05 | C | normal | For a metric with a single non-zero value a, every metric-preserving relabelling is a positive multiple of d. min(d,1) witnesses the general claim on ℝ only. | Reword as C proposes | C157 | S0573 | S (W-12) | Cl | other |
| C-06 | C | normal | §8.151 L84 header against L87 verdict | Header: "agreed in direction" | C157 | S0571 | D | Cl | dropped qualifier |
| C-07 = F-05 | M | normal | §8.151 L49 cites §8.143 and §8.144; §8.153 L43 names S0189 | Delete the homes from .2. F-05's point that the "line-by-line comparison" statement is administration is **R**: it is evidence (C's reading). | C157, C159 | S0572, S0580 | S / D | Rec | other (form) |
| C-08 = F-07 | C | normal | §8.152 L54 drops "conditionally" | Insert "conditionally" | C158 | S0575 | S (W-12) | Cl | dropped qualifier |
| C-09 | C | normal | §8.144 C2 and §8.148 C2 headers: "except after a recorded loss" | Add the exception | C158 | S0575 | S (W-02) | Cl | missed home |
| C-10 | C | normal | S0576 L808–814 says the difference is "Therefore … completely normal", a claim of possibility | Charge the overstatement to S0575 L369 only | C158 | S0576 | S | Cl | other (attribution) |
| C-11 = F-03 (S0575–S0576 part) = G drift item | C | normal | §8.152 L39: the 7.7% figure is a K9 measurement between S0576 and S0575 only | Settled form, with the evidence (99 s apart, the same synthesis); drop the K9 figure | C158 | S0575, S0576 | D | Rec | overstated lineage |
| F-03 (S0578, S0581 part) | M | normal | S0581 L1 "my previous position"; S0578 restates S0575–S0576. Evidence exists but is not cited for S0581. | Cite S0581 L1–9 | C159 | S0578, S0581 | D | Rec | overstated lineage (evidence unstated) |
| C-12 | C | normal | §8.153 L47 header against L54 "No counterpart" | Remove "in direction" | C159 | S0581 | S (W-03) | Cl | dropped qualifier |
| C-13 | C | normal | §8.148 C2 scope | Add the scope | C159 | S0581 | S (W-10) | Cl | missed home qualification |
| C-14 = F-17 | M | normal | Role criteria: a viewpoint "produced no new result" | The sub-type "viewpoint" is wrong for [Ded] results. Factivity is an instance of §8.105 C2, so supporting/example. The table corrections are supporting with no fitting sub-type; flag this for the criteria. F-17's retag to "application" is **R**: the results concern D or a source's statements, not a design candidate. Also add "Ded" to §8.152 C1's label. | C157–C159 | — | S/D | Cl | role |
| C-15 = F-15 | M | normal (C: high) | S0581 L199–222 puts Evidence and Authority among "context-sensitive", not core | Map the three classes. Authority: grants (A1; §8.31 C6). Evidence: entries (§9.18), class computed (U2). Normal, because the divergence type is already settled (§8.143 C1; §8.153 C1, results as assessments) and no result changes. | C159 | S0581 | D | Cl | omission |
| C-16 = F-01 | M | normal (C2: high) | S0573 L48–62, L1159–1163; S0574 L142, L379 | Record the second sense (failed representability, or an unstated base measure) as a second divergence and as T9-15/T10-11 input. The header "in part" stays true, so normal. | C157 | S0573, S0574 | D | Rec + Cl | omission (homonym) |
| C-17 | C | normal | 08.99 L249 lacks W-09, W-15, W-16, W-17, W-21 | Add them | C157 | — | S | — | record |
| C-18 | C | normal | S0572 L405 "v0.2 defines" | "v0.2's model, endorsed by S0572" | C157 | S0572 | D | Rec | attribution |
| C-19 | C | normal | §8.06 C1 sense note; §8.151 L43 uses the style sense | "a different format and style" | C157 | S0574 | D | Rec | homonym |
| C-22 | C | normal | §8.06 C4: the copy case is valid | Cite §8.06 C4 | C159 | S0578, S0580 | D | Cl | missed home |
| C-20 | R | — | VALID-0 and "sort" are glossed in .1 and C1; meaning is not affected | — | | | | | |
| C-21 | R | — | Status lines with review counts are house style (§8.150 L5 the same). The missing "\|" is cosmetic. | — | | | | | |
| F-02 | C | normal | S0573 L251 says "we previously had", not S0572's reply; S0572 L44 says v0.2 introduced (Value, Status) | Settled form | C157 | S0572, S0573 | D | Rec | overstated lineage |
| F-04 | R | — | The map's "one voice where they agree" uses the lineage sense, which §8.151.2 supports ("count, where they agree, as one line"). C-19 governs instead. | — | | | | | |
| F-08 (+ D2-18, block 11 part) | C | normal | §8.151 C2: "agreed in direction for items". Index L166, map L325, title L1 and block 11 drop it. | Restore "in direction" | C157 | S0573 | S (W-04) | index, map, summary | dropped qualifier |
| F-09 | M | normal | Map L326: "for access, with read visibility" lacks "in form", which the title keeps. The "in part" half is **R**: "mapped" claims no agreement. | Repeat "in form" | C158 | — | S | map | dropped qualifier |
| F-10 | M | normal | §8.152 L65 against §8.148 C1's pairing and §8.151 C1's limit | Cite the pairing and the limit | C158 | S0577 | S | Cl | missed home |
| F-11 (a–d) | R | — | (a)–(c): headers that omit an item do not overstate anything; these are information, not drops. (d): "holds for bare labels only" is consistent with the defensible absolute label under the connectives. | — | | | | | |
| F-12 | M | normal | S0574 L336, L342 | "inconsistent if 'positive' is strict" | C157 | S0574 | **D** (C2 said S) | Cl | other |
| F-13 | C | normal | The invariant-owner question (§10.3) is not asked | Add one sentence | C157 | S0573 | **S** (W-11; C2 said D) | Cl | other (owner) |
| F-14 | C | normal | §8.28 C8 records two senses of "durable"; S0580 L154–157 has the DOC-1 §61/§44 exclusion | Add both | C159 | S0580, S0582 | D | Cl | missed home |
| F-16 | M | normal | S0581 L278: "reconstruct evolving epistemic states" presupposes a history | History's test is non-circular only lexically. The "for every X" wording point is **R**. | C159 | S0581 | S (W-01) | Cl | other |
| D-01 = D2-01 | C | **high** | §8.148 L31, L35: "not represented" is mapped in form to "not attested", the opposite of "kept from". S0589 L33. | Re-home as D or D2 propose: means of expression ↔ no kind or field in D (§8.148 C3); value ↔ "not attested" (§9.18 L69) | C161 | S0589 | S (W1-03) | Cl | missed home (home misapplied) |
| D-02 = D2-02 | C | normal | §1.13.2-2 (AMS counts not re-verifiable) and §1.13.2-3 (not an independent replication) | As D2 | C161 | S0595, S0588 | S (W2-09) | Cl | missed home qualification |
| D-03 = D2-11 | C | normal | Allowed list: 110525 is S0508; S0510 is 113243. Home at §8.138 L131. | "S0508 (110525)"; cite §8.138.3 | C160 | S0586 | S (W-01) | Cl | missed home |
| D-04 (+ D2-18 verdict part) | C | normal | §8.145 L112: "Agreed with A1; in part against Q1" | As D | C160 | S0583 | S (W-02) | Cl | dropped qualifier |
| D-05 + D2-13 | M | normal | §8.146 L50 covers the same folders (S0583 L291 matches S0556). The search-miss clause has no home (§8.04; §8.120 C3). The title's "agreed" lacks "in direction". The index and map state no agreement, so they stay. | Cite both homes; fix the title | C160 | S0583 | D | Cl | missed home + dropped qualifier |
| D-06 = D2-07 | C | normal | §2.7 L19 "(Int, … not verified in this project)", plus its decoding caveat | Carry the Int mark and the caveat; say Position B is wider | C161 | S0594 | S (W2-01) | Cl | missed home qualification |
| D-07 | C | normal | §8.28 L95 (the C6 limit) | Cite it | C161 | S0595, S0588 | S | Cl | missed home |
| D-08 = D2-03 | C | normal | Index L170 and block 11 drop "unclear". Map L329 stays true ("with a book that defines none"). | As D2 | C161 | S0592 | S | index, summary | dropped qualifier |
| D-09 | M | normal | Confirmed: "in part" in index L169 and map L328 (D2 called the map flag a false alarm; the index and map texts differ only by a pointer, so both are treated alike); the [Int] label dropped for the five refutations (map L328, index L169, block 11) and for time-indexing (index L170). **R**: "schema not read", "for S0590's table", and the §8.143 conditional, because none of these is overstated. | Restore | C160, C161 | — | S | restatements | dropped qualifier |
| D-10 | C | normal | §8.142 C2: "agent" is in direction | As D | C160 | S0586 | D | Cl | dropped qualifier |
| D-11 | C | normal | §8.121 L97: "agrees in part" | As D | C160 | S0586 | S (W-05) | Cl | dropped qualifier |
| D-12 = D2-19a | C | normal | §8.155 L30 names windows C35 and C38 inside .2 | Move to C2 | C161 | — | D | Rec | form |
| D-13 = D2-19b | M | normal | The gate count ("25 of 25") in §8.155 L3, index L170 and map L329 is barred by HANDOVER §2: "no gate counts in the book". Review counts in status lines: **R** (house style, §8.150). | Delete the gate count. Raise the rest as a form question, not a finding. | C161 | — | S | header, index, map | form |
| D-14 | C | normal | Block 11 drops "for measures outside D" and "for meaning"; role marks are missing on 8 bullets | Restore the qualifiers; add role marks | C157–C161 | — | S | summary | dropped qualifier; W8 |
| D-15 | M | normal | Criteria row 3: a homonym split is notation | (a) application: accepted, arguable. (b) notation: confirmed. (c) **R**: an [Int] lineage reading is not a source report. | C160–C161 | S0585, S0586 | S | Cl, .5 | role |
| D-16 = D2-08 | C | normal | S0592 L28 bounds knowledge against evidence, observation and artifact; it names no inference | Map as stated; observation as an evidence entry is §9.10 O2 | C161 | S0592 | S (W2-02) | Cl | other (fidelity) |
| D-17 | C | normal | §8.150 L41 concerns the book's own silence | Re-home to §8.120 C3 / §8.40 C1 | C161 | S0596 | S | Cl | missed home |
| D-18 | C | normal | S0585 L213, L258 | Note the homonym | C160 | S0585 | S (W-08) | Cl | homonym |
| D-19 | C | normal | Check 16 `diff`: L946 has a trailing space and no newline | As D | C160 | S0585 | D | Rec | other |
| D-20 | M | normal | S0586 L58–59 list seven documents | "seven (six before the new 172121)" | C160 | S0586 | S (W-15) | Cl | record |
| D-21 | C | normal | Allowed list: 162824 is S0561 | Cite S0561, §8.147 C1 | C160 | S0586 | D | Cl | missed home |
| D-22 (+ D2 coverage) | C | normal | S0588 L58–63 | Add to the arrivals list | C161 | S0588 | S (W1-06) | Cl | omission (lineage) |
| D-23 | C | normal | Map L504 is stale beside L505 | Mark superseded | — | — | — | map | stale |
| D-24 | C | normal | 08.99 L254 against L255 | Record the slug as superseded | C160 | — | S | — | record |
| D2-04 | C | normal | Index L170 and block 11 lack "within T10-11"; the verdict at L36 is optional | As D2 | C161 | — | S | index, summary | dropped qualifier |
| D2-05 | R | — | S0590 L31 reads "authority may lapse while the claimant's **stance** is unchanged" (D2 misquotes it). The book says "met by D's fields", which is true: the fields vary independently. | — | | | | | |
| D2-06 | M | normal | S0591 L22: TemporalValidity includes superseded-by, which D does not admit (T9-21). The evidence-entry part is **R**: S0591's claim corresponds to the adoption. | "both sides time-indexed … supersession not admitted" | C161 | S0591 | S | Cl, index, map | missed home qualification |
| D2-09 | C | normal | §8.23 L82; §1.16.1; §8.139 C2 | Add the homes | C161 | S0593 | S (W2-15) | Cl | missed home |
| D2-10 | C | normal | S0594 L77–81: the three are S1-F001, the Phase 2 thread, and this arrival (S0202's) | As D2 | C161 | S0594 | S | Cl | attribution |
| D2-12 | M | normal | The phrase is §8.121 C3's (grep finds none in §8.141). §8.141 C2 is relevant to item identity. | Cite §8.141 C2 for its own content | C160 | S0586 | S (W-05) | Cl | other |
| D2-14 | C | normal | S0583 L300–302: 99 root documents never censused; L315 counts 1 of 141 | Scope the index, map and block 11 to the kernel corpus | C160 | S0583 | S | index, map, summary | dropped qualifier |
| D2-15 | M | normal | S0586 L6 names the census, the cluster map (S0570) and the dependency map (S0552), not S0571 or S0577. S0577's "K-1…K-11" is a homonym of the K-levels. | Restrict the stated evidence; cite §8.151.2 and §8.152.2 for S0571 and S0577 | C160 | — | D (S0552 part S) | Rec, map, summary | overstated lineage |
| D2-16 | C | normal | S0586 L42 lists three documents, all K4; 205757 lies outside the corpus | Delete the slip | C160 | S0586 | S list (W-15); the item's origin cannot be determined | Cl | other |
| D2-17 | M | normal | S0585 L187 holds the stronger claim. "As stated" already covers unrestricted maps (the source restricts none), so the hidden-premise part is **R**. | Quote L187 in .2 | C160 | S0585 | D | Rec | R2 |
| D2-18 | M | — | Its parts are merged above. The "right for unequal totals" and the "in direction" on S0596's typing are **R**: omissions, not drops. | | | | | | |
| D2-20 | C | normal | §8.154 L11: the referent is unclear | As D2 | C160 | — | S (W-01) | .1 | other |
| D2-21 | M | normal | C3's list omits W2-03 (marker at L54); C1's list names W2-12, which has no C1 marker. The parts on W1-12, W2-13, W-16 and W-17 are **R**: administrative dispositions carry no marker. | Reconcile | C161 | — | S | — | record |
| **INT-01 (new)** | — | normal | §8.151 C2 (b) | ∧-rigidity of {F,T} is not by itself the uniqueness criterion of representational measurement theory. With ∧ as a product on {0,1} the representation is unique (absolute); with ∧ as min on ℝ every increasing relabelling is admissible (ordinal). Write "defensible for a representation that fixes the values". | C157 | S0573 | S (W-08) | Cl | proof step |
| **INT-02 (new)** | — | normal | Block 11's preface places S0574 in "one adviser line … one voice", against §8.151.2 | Treat S0574 as one line where it agrees, not as the adviser's voice | — | — | S | summary | lineage |

**G and H**

| ID | V | Sev | Evidence | Correction |
|---|---|---|---|---|
| G §8.112 L8 | C | normal | L8 against the section's own L33 and L105 | As G |
| G §8.130 L81 | M | normal | §9.20 L65 states Th1's condition | Restore the condition from §9.20 L65. **Drop the citation of §8.155 C3**, which would be a forward citation. |
| G §8.149 L37 | C | normal | The "regime" homonym (§8.143 C1, W-07) | As G |
| G "read rule" (T05) | C | normal (observation) | §9.4 L29 (CON-0114/0167) against §9.10 L44 (OQ-25) | A sense note at §9.4 C1 |
| H-01–H-12 | C | normal | checked: 08.SUMMARY L270–276, L282; 10.SUMMARY L5, L18–19, L21, L25, L28; §10.1 L12; S0528 L945–954; §8.144 has no L947–953 | As H |

## 3. Paired reviews, §8.151–§8.155 (task 2)

The table gives counts and the findings behind them. All counted findings are normal except D-01 = D2-01 (high).

| Section | Both | First only | Second only | Differences resolved |
|---|---|---|---|---|
| §8.151 | 4: C-07/F-05; C-03/F-06; C-16/F-01; C-14/F-17 | 8 (C): C-01, C-02, C-04, C-05, C-06, C-17, C-18, C-19 | 4 (C2): F-02, F-08, F-12, F-13 | VALID-0 mapping: C2 marked it inside, C outside; C is right (C-02). Index L166: C saw no drop, C2 saw one; F-08 confirmed. [Ded] premise: C2 said the mathematics holds, C found a false premise; both are right in part (C-04). Witness: C2 said inside, C found the wording wrong; C-05 confirmed. Severity: C-16 normal and F-01 high; normal. |
| §8.152 | 2: C-08/F-07; C-11/F-03 | 3: C-09, C-10, C-14's Ded label | 2: F-09 (C noted the ambiguity without counting it), F-10 | The V flags (C false alarm, C2 confirmed) are false alarms: header omissions. |
| §8.153 | 3: C-07/F-05; C-15/F-15; C-14/F-17 | 3: C-12, C-13, C-22 | 3: F-03 (S0581), F-14, F-16 | C-15 high against F-15 normal: normal. F-05's administration point against C's "evidence": C is right. S0578/S0581 "one voice": evidence exists; cite it. |
| §8.154 | 4: D-03/D2-11; D-04/D2-18; "in part" in index and map (D-09/D2-18); D-05/D2-13 | 10 (D): D-05(b), D-10, D-11, D-15, D-18, D-19, D-20, D-21, D-24, D-09 [Int] | 6 (D2): D2-12, D2-14, D2-15, D2-16, D2-17, D2-20 | Map L328 "in part": D confirmed, D2 false alarm; confirmed. "Agent": D outside, D2 inside; D is right. "Unequal totals": not a drop. D-15 against D2 ("arguable"): (a) and (b) confirmed. |
| §8.155 | 8: D-01/D2-01 (high); D-02/D2-02; D-06/D2-07; D-08/D2-03; D-12/D2-19; D-13/D2-19; D-16/D2-08; D-22/D2 coverage | 3: D-07, D-17, D-09 [Int] | 5: D2-04, D2-06, D2-09, D2-10, D2-21 | D2-05 rejected. Typing flags: D false alarm, D2 confirmed; false alarm (an understatement). Map L329 "unclear": stays true. Status lines: D2 (house style); the gate count: D. |
| Restatements (block 11, map) | F-08 in block 11 (C2 and D2) | D-14, D-23 | — | — |

## 4. R3 (task 3)

Section-only citation lists are in my scratch files `r3-815x.txt` and `r3-ch01.txt`. Lines of the following kinds are **not affected** unless listed below: References tables (08.152:94, 08.153:102, 08.154:89, 08.155:91), window-header lines (L3), 08.99 history rows, BOOK-OUTLINE L218. The tool does not detect index rows or block 11, so I searched those by hand.

| Correction | Inbound line | Disposition |
|---|---|---|
| C-01 | 08.152:54, :76; 08.153:56, :57, :76; 08.154:48; 08.155:43 (claim-level) | not affected (none concerns the test) |
| C-02 / C-03 | title L1; .1 item 1; index L166; map L325; block 11 §8.151 bullet 1 | same change (the case split) |
| C-04 | .1 item 3; C2 header; .6 L111; title L1; index L166; map L325; block 11 bullet 3 | same change ("admissible comparisons") |
| C-04 | 08.153:48, :56, :83; 08.154:48 | stay true |
| C-06 | 08.153:81 | not affected |
| C-09 | index L167; map L326 | same change (the recorded-loss exception) |
| C-09 | 08.153:47, :52, :58 | stay true |
| C-10 | .6 L84 | stays true |
| C-11 / F-03 | map L326 | same change |
| C-11 / F-03 | 08.154:44 | stays true (it rests on the .2 readings) |
| C-11 / F-03 | block 11 preface | needs a different change (presumption form; S0574 out, INT-02) |
| C-15 | map L327 | optional clause |
| C-15 | index L168; 08.154:48, :52, :56, :57 | not affected |
| C-16 | header; index L166; map L325 | stay true ("in part") |
| C-16 | .4 (T9-15 line) | add input |
| C-19 | map L325 | stays true |
| C-19 | block 11 preface | different change (INT-02) |
| F-08 | index L166; map L325; title L1; block 11 bullet 3 | same change |
| F-09 | map L326 | same change |
| F-16 | index L168; map L327; .6 L88; block 11 | stay true |
| D-01 | index L170; map L329; block 11 | stay true ("a census, not a rate") |
| D-02 | title L1; C2 header; verdict L41; index L170; map L329; block 11 §8.155 bullet 2 | same change |
| D-02 | .1 item 3 | stays true |
| D-05 | title L1 | same change ("in direction") |
| D-05 | index L169; map L328 | stay true |
| D-06 | title L1; C3 header; index L170; map L329; block 11 | add "(§2.7, Int)" |
| D-08 | index L170; block 11 | same change |
| D-08 | title L1; map L329 | stay true |
| D-09 "in part" / D-11 | header L40; index L169; map L328; block 11 §8.154 bullet 1 | same change |
| D-09 [Int] | map L328; index L169, L170; block 11 | add the label |
| D-13 | §8.155 L3; index L170; map L329 | delete the gate count |
| D-13 | map L505 | stays (the counts line) |
| D2-04 | index L170; block 11 | same change |
| D2-04 | map L329; .6 | stay true |
| D2-06 | title L1; index L170; map L329 | same change |
| D2-14 | index L169; map L328; block 11 | same change |
| D2-14 | title L1 | stays true ("of the kernel corpus") |
| D2-14 | §8.145 C3 | same change (out of scope; for its rotation) |
| D2-15 | map L328; block 11 preface | same change |
| D-03, D-07, D-10, D-12, D-16–D-22, D-24, D2-09, D2-10, D2-12, D2-16, D2-17, D2-20, C-05, C-07, C-08, C-12, C-13, C-14, C-17, C-18, C-22, F-02, F-10, F-12–F-14 | no inbound line (the tool and a hand check agree) | — |
| A-01 | §0.8 L27 | stays true (already scoped) |
| A-01 | map L13 | same change (A-19) |
| A-02 | register CON-0020 | same change |
| A-02 | §1.6 L42; BOOK-OUTLINE L116; 04.00:3; register CON-0019, CON-0163 | stay true |
| A-04 | §6.04 L41 | different change: "exercise by another", not "independent exercise" (out of scope) |
| A-04 | §5.03 L42; §6.01 L34; register CON-0076; BOOK-OUTLINE L121; map L78 | stay true |
| A-12 | §1.6 L41 row ("a further act"); register CON-0019 meaning | same change |
| A-12 | §0.6 L12; T4-01; BOOK-OUTLINE L116 | stay true |
| A-12 | map L31 | same change (A-19) |
| A-13 | 01.00 L45 | same change (A-20) |
| A-13 | BOOK-OUTLINE L31 | same change (out of scope) |
| A-13 | §9.10 L94, L238; §9.11 L49; §10.03 L103 | stay true |
| A-16 | T1-52 | check its Problem column (not resolved here) |
| A-16 | 01.02:78; register CON-0016; map L432; BOOK-OUTLINE L19, L115 | stay true |
| A-18 | the 17 CON-0039 concept lines | stay true (they carry INVALID) |
| F-B01 | §1.14 index L54; map L340 | stay true |
| F-B01 | the 43 section-only lines | none restates "validity exists" (tool list read) |
| F-B02 | map L40 | same change (with A-19) |
| F-B03 | T1-48 | same change |
| F-B03 | register CON-0015 (its basis already scopes); 1.14.7 L522; BOOK-OUTLINE L114 | stay true |
| F-B04 | §1.14 claim-index row L22 | same change |
| F-B06 | 09.13:35, :41; §1.16.2 L52; 1.14.7 L517; register CON-0191 | stay true |
| F-B07 | 01.14:280; 08.155:50 | stay true |
| F-B09 | §9.8 "S0129's principle is result 6" | possibly the same change. **Not checked; the target was not searched.** |
| F-B11 | §9.12 I11 | not read; **unresolved, needs a search** |
| G §8.112 L8 | 102 section-only lines | not affected (G: the phrase occurs only at L8) |
| G §8.130 L81 | 08.127:83 | not affected |
| G §8.149 L37 | — | none |

## 5. References to missing claims (task 4)

- **Content exists; the pointer is wrong or stale:**
  - C-01: S0511 cited to §8.143; it is at §8.139 C2.
  - D-03: "S0510's neighbour 110525" is S0508, at §8.138.
  - D2-12: the phrase is at §8.121 C3, not §8.141 C2.
  - C-02/C-03: line numbers L70 and L64 should be L69 and L65.
  - D-17 and D2-08: the homes do not say what is cited; the content is at §8.120 C3 and §9.10 O2.
  - A-11: the numbering document is S0021, not S0008.
- **Content missing:** H-12 (S0528 L947–953 unmapped in §8.144).
- The mechanical checks of A, C, C2, D and D2 found 0 unresolved references. B's "§1.13.1 C1" in 01.99 L25 is a history row: a false alarm.

## 6. Conflicts between reviewers (task 5)

| Pair | Resolution | Reason |
|---|---|---|
| Same text, several corrections | Edit once | C-01 and C-07: delete from .2, correct in C1. C-02, C-03 and F-06: one bullet. C-04 and F-08: the same index and map lines. D-04, D-09, D-11 and D2-18: one header and its restatements. D-05 and D2-13: both homes. D-06 and D2-07: Int mark, caveat and scope together. D-16 and D2-08: map L28 as stated, with §9.10 O2. A-19 (L40) and F-B02: both qualifiers in map L40. |
| G §8.130 L81 and SEQ | Cite §9.20 L65, not §8.155 C3 | A forward citation from §8.130 to §8.155 |
| Qualifier dispositions | See §7 | — |
| All other differences | See §3 | — |

## 7. Rotated chapters: defects and concept verdicts (task 6)

**Defects.** All of A-01–A-25 and F-B01–F-B19 are confirmed:
- high: A-01, A-02, F-B01;
- normal: the other 40 (A-03–A-25, F-B02–F-B19).

I found no new Ch. 0–1 defect in my checks. My checks were limited.

**Concept verdicts.**

| Concept | Verdict | Basis |
|---|---|---|
| CON-0013, CON-0014 | VALIDATED (B), confirmed | S0017 L36–39; F-B19 still stands |
| CON-0019 | VALIDATED, restricted (A), confirmed | Lapse at the end of a term an act set is not a further act (§9.13 L87) |
| CON-0186 | VALIDATED as a target (A), confirmed | S0028 L32, L149. **Rests on a single reviewer.** |
| CON-0020 | INVALID stays | The stated reason conflicts with the text (A-02) |
| CON-0015 | INVALID as restated (B), confirmed | — |
| CON-0018 | INVALID; tag stale (A-16) | — |
| CON-0012, 0016, 0017, 0021, 0022, 0023, 0024, 0025, 0026, 0027, 0028, 0044, 0051, 0054, 0076, 0084, 0163, 0266 | the reviewer's verdict stands | Not re-checked; accepted on the reviewers' cited evidence |

## 8. Qualifier check K12 (task 7)

| Reviewer | Flags disposed | Confirmed | False alarms | Rate |
|---|---|---|---|---|
| A | 0 (the tool parses no Ch. 0–1 claim) | — | — | n/a |
| B | 0 (same) | — | — | n/a |
| C | 47 | 1 | 46 | 46/47 |
| C2 | 35 by its own table: 7 confirmed, 28 false alarms. **Its text says 33 / 9 / 24, which is inconsistent with its table.** | 7 | 28 | 28/35 |
| D | 12 | 3 | 9 | 9/12 |
| D2 | 12 | 4 | 8 | 8/12 |
| G | not run | — | — | — |
| H | 96 flags on §8.144–§8.147; none disposed (none fell on its task lines) | — | — | — |
| **Total** | **106** | **15** | **91** | **91/106 (86%)** |
| Integrated (my resolution of the 59 unique flags) | 59 | 4 (8.151 C1 R at 152:54; 8.154 C1 H; 8.154 C1 R at index 169 and at map 328) | 55 | **55/59 (93%)** |

**Part B "outside" findings confirmed:**
- A-01, A-03, A-04, A-13, A-18 (accepted), A-25;
- F-B03, F-B04, F-B05, F-B06;
- C-02, C-05, C-08, C-13;
- F-16;
- D-01 (inside its header, false against its home), D-02, D-04, D-10;
- D2-04, D2-07;
- H-01–H-04, H-06–H-09.

Rejected: F-11 (a)–(d) and D2-05.

**Drops the tool did not flag, found by hand:**
- F-08 (index, map, title, block 11);
- the "agreed" in §8.154's title;
- D-11 (side A "in part");
- D-08 ("unclear");
- D2-04 ("within T10-11");
- D2-14 (kernel-only scope);
- D-14 (two drops in block 11);
- F-09 (map "in form");
- D-09 (dropped [Int] labels);
- H-06–H-09 and H-11 (block 10; the tool did not read these lines);
- all of A-19, A-20, F-B17 and F-B18 (Ch. 0–1);
- INT-02 (a lineage drop in block 11).

## 9. Checklist classes (task 8)

| Section | Missed home (settled home confirmed) | Overstated lineage (evidence checked) |
|---|---|---|
| Ch. 0 | — | A-21 (§8.06 C4) |
| Ch. 1 | A-05 (§8.06 C3); A-12 (§9.13 L87, L129); A-13 (§9.10 Q6); A-14 (§1.16.4, §8.145 C2); A-15 (§1.16.1); F-B01 (§8.28 C4); F-B02 (§9.10 Q6); F-B15 (§4.1 C7, §8.3 C3, §9.3) | A-04, A-05, A-06; F-B07; F-B08 |
| §8.151 | C-01 (§8.139 C2) | F-02 |
| §8.152 | C-09 (§8.144 C2, §8.148 C2); F-10 (§8.148 C1) | C-11/F-03 |
| §8.153 | C-13 (§8.148 C2); C-22 (§8.06 C4); F-14 (§8.28 C8) | F-03 (S0581: evidence not cited) |
| §8.154 | D-03 (§8.138.3); D-05 + D2-13 (§8.146 C3; §8.04, §8.120 C3); D-21 (§8.147 C1) | D2-15 |
| §8.155 | D-01 (§8.148 C1/C3); D-02 (§1.13.2); D-06 (§2.7); D-07 (§8.28 C6); D-17 (§8.120 C3); D2-09 (§1.16.1, §8.139 C2); D2-06 (T9-21) | none (D2-10 is an attribution error; D-22 an under-report) |
| §8.144 (carried) | H-12 | — |

## 10. The provisional form (task 9)

Confirmed:
- each .2 reconstruction is faithful to its sources, with these exceptions:
  - book homes or window references inside .2: C-07/F-05 and D-12/D2-19;
  - a K9 figure used as evidence in §8.152.2: C-11;
  - errors in reconstruction text: C-18 (attribution), C-19 ("voice" homonym), D2-15 (lineage evidence), D-19 (the S0585 repeat), D2-16 (a non-slip listed as a slip);
- no theory is lost by the form itself. The losses are omissions: C-15, C-16 and F-14.

C2's observation is accepted as a risk, not as a defect: the per-source form leaves cross-source contradictions to "Across", where only lineage is treated (e.g. S0574 against S0572/S0573 on "knowledge is a measure").

## 11. Carried item 3, reviewer H (task 10)

| Finding | Verdict |
|---|---|
| H-01, H-06, H-07, H-10, H-12 | confirmed (checked) |
| H-02, H-03, H-04, H-05 | confirmed (lines checked; the qualifiers are absent) |
| H-08, H-09, H-11 | confirmed (accepted) |
| Quotation sample, 42/42 | reported, not re-run |
| CON-0221 sample, 20/20 | reported. The 40-against-43 discrepancy remains unreconciled. The register row is wider than §8.15's "M4 only": recorded for the §8.15 rotation. |

## 12. Per-finding fields (task 11)

Confirmed as C, C2, D and D2 gave them, except these corrections (all shown in §2):
- F-12 is draft text, not settlement.
- F-13 is settlement text (W-11), not draft.
- D2-13 and D2-17 are draft text (D2 marked all its findings settlement by default).
- C-15 is draft text, class omission.
- F-17's role target is corrected (see C-14).
- D2-16: the item's origin (the draft or W-15) cannot be determined from the record.
- D-01, D-02, D-06 and D-16 are defects introduced at settlement, through W1-03, W2-09, W2-01 and W2-02.

## 13. Additional checks 14–16

| Item | Verdict | Evidence |
|---|---|---|
| 14a: continuity, §8.154 C2 (C160 W-03) | **correct as settled** | Ordinal admissible maps include discontinuous increasing φ; affine and similarity maps are homeomorphisms. The settled text matches W-03. |
| 14b: "incomparable", §8.151 C3, and its R3 line §8.152 L47 (W-05) | **correct as settled** | ≪ is a preorder. Finite P_A and P_B are both ≪ ν = P_A + P_B. §8.152 L47 restates this correctly. |
| 14c: truth labels and metric witness, §8.151 C2 (W-08, W-12) | (a) **still misworded** in the parenthetical (C-05). The boundary of two distinct non-zero values is right. (b) **correct as hedged**; the reason is incomplete (INT-01). | (a) For a single non-zero value every metric-preserving relabelling is a positive multiple. (b) Under ∧ the swap gives σ(T∧F)=T while σ(T)∧σ(F)=F, so ∧ is not preserved; whether the scale is absolute depends on the numerical structure chosen. |
| 14d: "derived, not stored", §8.155 C1 and .6 (C161 W1-01) | **correct as settled** | §9.13 L29 (start and end of a grant's period), L30 (an adoption's validity), L86 (end is a required field), L104, L106, L122 (the grant's window). One qualification is missing: supersession is not admitted (D2-06). |
| 15: C157 | Recorded in substance: "inventory arrived before the draft was written"; W-20. **Not labelled as a K8 deviation, and its effect is not stated** beyond "the independence claim rests on the Professor's statement only". No draft stamp exists. | WINDOW-NOTES L6; STAGE-EVENTS (inventory 17:55:11 inside the drafting interval 17:53:20–17:57:34); SETTLEMENT W-20. The record cannot establish what the draft took from the inventory. The whole section was checked at consolidation against sources at cited lines only (C, C2). |
| 15: C158 | Recorded, with its effect ("no remedy is required"). | A machine stamp supports the draft preceding the inventory: CHECK-REPORT 18:02:18, before the inventory at 18:02:40. |
| 15: C159 | Recorded. **No machine stamp shows the draft before the inventory (INT-04).** | First CHECK-REPORT 18:07:05, after the inventory at 18:06:52; reading stamps are batched (W-14). |
| 15: C160 | Recorded, with a primed-items list and with W-16 (the stamps do not support whole reading after A). **The primed list is incomplete:** "all three K4 against four documents" is in inventory A (L163) and in B, is not listed, and is wrong against S0586 L42 (D2-16). | Inventory B: sha256 `a3e03e63…681e8` matches SHA256-STEP1-B.txt (verified). Stage events show it commissioned at 18:24:30 after the draft and saved unopened at 18:28:06. REVIEW-REPORT L3 confirms B as the comparison base, by B's author. BRIEF-W-STEP1-B L21 and L39–40 bar the book, the review folders and inventory A. **Cannot establish** (no git history allowed): the commit `dff4e980b` before commissioning; that the Professor did not open B (his statement only); the draft's independence from A. B makes step 2 independent of A, not the draft. |
| 15: C161 | Recorded (W2-13). **The record is internally inconsistent (INT-03).** | WINDOW-NOTES L13 says "the draft was written before step 1 was dispatched", but last close is 18:16:33 and dispatch 18:16:50, 17 s apart. L6 ("before either inventory arrived") is consistent with the draft stamp (18:18:51 against W1 at 18:19:00, a 9 s margin, entered by hand). |
| 16a: S0578 L827–1192 against S0577 L1–366 | **Right; counted once.** | `diff <(sed -n '827,1192p' S0578) <(sed -n '1,366p' S0577)`: exit 0, no output. |
| 16b: S0585 L475–946 against L1–472 | **Right; counted once.** The book's "only the missing newline" omits a trailing space (D-19). | `diff`: exit 1. Only line 472 against 946 differs: a trailing space, and "No newline at end of file". |
| 16: second-line counting | **None found.** | `book_search` for citations of the duplicate ranges: no hits. §8.153 C2 and §8.154 C2 count each once. A search miss is not proof of absence. |

## 14. Concordance (K6, reviewer G)

| Term | Lines listed | Judged | Confirmed corrections |
|---|---|---|---|
| T01 measure | 205 | 205 | — |
| T02 regime | 183 | 183 | §8.149 L37 |
| T03 determinism | 121 | 121 | §8.130 L81 (modified) |
| T04 factive | 38 | 38 | — |
| T05 read visibility / read rule | 62 | 62 | "read rule" homonym note at §9.4 C1 (observation) |
| T06 architectural standing | 2 | 2 | — |
| T07 mechanism / policy | 4 | 4 | — |
| T08 not shown independent | 14 | 14 | — |
| T09 conditional expectation | 24 | 24 | — |
| T10 scale type | 17 | 17 | — |
| T11 validity window | 36 | 36 | §8.112 L8 |
| T12 Int step | 7 | 7 | — |
| **Total** | **713** (I re-ran the tool: 713) | **713** | **3 + 1 note** |

## 15. Coverage gaps (task 12; not filled)

- **Sources not on the allowed list** (GA, TR, DR-AB, AMS, IM, CF and the rest) were checked for internal consistency only, by A and B.
- **Sources not read whole:**
  - C: S0574, S0579, S0580, S0582, S0189 (checked only by the quote tool and the inventories);
  - C2: cited lines only;
  - D: S0581 in part; S0585's second half by spot check (now covered by my `diff`).
- **Homes listed as not verified:**
  - by C: §8.89 C4, §8.126 C1, §8.131 C1, §8.135 C1, §8.136 C3, §8.141 C2, §8.145 C1/C3, §8.149 C2/C3;
  - by D: §8.94 C1, §8.137 C3, §8.139 C2, §8.141 C2, §8.143 C1, §8.149 C3, §9.20 Th3/Th4 and others.
  
  I verified §8.139 C2, §8.141 C2, §8.143 C1 and §8.145 C3 only.
- **B:** §1.1–§1.12 were read for forward references only, which is by design. The T1-02 to T1-54 TODO rows were not re-checked one by one against Ch. 3–10.
- **Unchecked by design (SCOPE):** 08.SUMMARY blocks 1–10 except H's lines; 02–06, 09 and 10 summaries except H's lines; THEMES.md.
- **My own R3 leaves open:** T1-52's Problem column (A-16); §9.8 (F-B09); §9.12 I11 (F-B11).
- **Process records:** C161's REVIEW-REPORT-W1 was not opened, because no check required it. The W1, W2, C157, C158 and C159 inventories were not opened (their line counts only).
- **Concordance and inventories:** every concordance line was judged. No inventory item was left unjudged by both members of a pair. Every qualified claim in scope has a Part B table: §8.151 C4 and §8.153 C2 carry no restrictive qualifier, and §1.15–§1.17 have no claim heads.
- **Difference noticed, not resolved (D and H):** WORKING-INSTRUCTIONS-IN-FORCE says "Updated 2026-11-29" but holds rows dated 2026-12-01.

## 16. Access deviations (task 13)

**The reviewers' deviations, weighed:**
- **All minor (A6).** Directory listings: A, B, C, C2, D, D2, G. Discarded or one-off globs: A, C, C2, G, D, D2. Harness-saved outputs of their own commands were read by A, B, C and D.
- **C:** ran `cmp` on S0578 against S0577. That was barred then, and not relied on. My authorised `diff` now confirms the result.
- **C2:** made one `book_search` call without `--root`, which counts as a call on the working book. I sampled C2's findings on the copy: F-01–F-17 and the index-row location L166 all hold in the copy. **None rests on the working-book read.**
- **D:** read §8.138 in the copy. This is within the copy, so it is not a deviation.
- **D2:** a malformed grep showed a preview of the copy's §8.02 L-lines, unused.
- No reviewer reports opening a sealed, hold-out, quarantine or `00-access/` file or any git history.

**My own deviations:**
1. One command contained an unused glob over the copy's chapter_08 folder (`for f in …/08.144-*.md; do :; done`). Its expansion was discarded and not relied on.
2. Two large outputs were saved by the harness to its tool-results folder, outside the repository; I did not open them.
3. I ran the copy's `term_concordance.py` with the consolidation folder as the working directory, writing to scratch only.

Nothing in `00-access/` was opened, I used no git command, and nothing in the repository was changed.

## 17. Files opened

Paths below are relative to the lane root `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`. <copy> = `06-theory/manuscript/review/CONSOLIDATION-S0571-S0596/BOOK-UNDER-REVIEW/06-theory/`.

- **Consolidation folder:** INTEGRATION-COMMISSION.md, REVIEWER-NOTE.md, SCOPE.md, C3-TERMS.tsv, REPORT-A, -B, -C, -C2, -D, -D2, -G, -H.
- **Method and record files:** 03-methodology/REVIEWER-INSTRUCTIONS.md, WORKING-INSTRUCTIONS-IN-FORCE.md; review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md; review/CARRY-TO-S0571-S0595.md; 06-theory/HANDOVER-S0571.md.
- **Window folders:**
  - C157: WINDOW-NOTES, STAGE-EVENTS, SETTLEMENT, REVIEW-REPORT.
  - C158, C159: WINDOW-NOTES, STAGE-EVENTS, SETTLEMENT.
  - C160: WINDOW-NOTES, STAGE-EVENTS, SETTLEMENT, SHA256-STEP1-B.txt, BRIEF-W-STEP1-B.md; REVIEW-REPORT (grep); STEP1-INVENTORY.md and STEP1-INVENTORY-B.md (grep; sha256 of B).
  - C161: WINDOW-NOTES, STAGE-EVENTS, SETTLEMENT.
  - `wc -l` only: C157, C158 and C159 STEP1-INVENTORY; C161 STEP1-INVENTORY-W1, -W2 and REVIEW-REPORT-W1.
- **In <copy>:**
  - whole: manuscript/chapter_08/08.151–08.155;
  - 08.00-index L166–170 and filename greps of 08.00, 09.00, 01.00, 02.00, 00.00 and 10.00;
  - 08.99 L246–255;
  - THEORY-MAP L13, 17, 31, 32, 40, 41, 325–329, 504–505;
  - SUMMARIES/08.SUMMARY L21, 270–276, 282, 297–325; SUMMARIES/10.SUMMARY L5, 10–12, 18, 19, 21, 25, 28;
  - BOOK-OUTLINE L218;
  - CONCEPT-REGISTER rows CON-0013, 0014, 0015, 0018, 0019, 0020, 0163, 0186;
  - cited lines and claim heads of 09.04, 09.10, 09.13, 09.18, 09.20, 01.06, 01.07, 01.08, 01.11, 01.13, 01.14, 01.16, 01.17, 00.02, 00.07, 02.07, 10.01;
  - cited lines, claim heads and greps of 08.06, 08.28, 08.112, 08.121, 08.130, 08.139, 08.141, 08.142, 08.143, 08.144, 08.145, 08.146, 08.148, 08.149, 08.150;
  - grep for I-7(S0008) in 01.09 and 01.11.
- **Corpus** (all located through the allowed list `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`: head and awk lookups):

  | Source | Lines read |
  |---|---|
  | S0572 | L44–48, 82–106, 403–438, 998–1008 |
  | S0573 | L1–12, 44–64, 246–260, 1140–1166 |
  | S0574 | L138–146, 330–345, 374–380 |
  | S0575 | L360–376 |
  | S0576 | L798–818 |
  | S0577 | `diff` L1–366 |
  | S0578 | `diff` L827–1192; L825–826; last byte |
  | S0581 | L1–12, 195–240 |
  | S0583 | L284–318, 338–352 |
  | S0585 | `diff` of halves; L160–168, 181–194, 210–214, 256–260, 473–474 |
  | S0586 | L1–12, 33–74, 118–128 |
  | S0588 | L58–63 |
  | S0589 | L17–45 |
  | S0590 | L19–40 |
  | S0591 | L20–32 |
  | S0592 | L20–37 |
  | S0594 | L35–42, 77–82 |
  | S0580 | L148–157 |
  | S0528 | L945–954 |
  | S0028 | L32, 39, 149 |
  | S0017 | L36–39 |

## 18. Commands and searches

- `mkdir -p` of the scratch directory; `wc -l` on the listed files.
- `cat -n`, `sed -n`, `grep -n`/`-o`/`-c`, `cut`, `awk` on named files only; `sha256sum` of STEP1-INVENTORY-B.md.
- `python3 -I <lane>/tmp/tools/qualifier_check.py --root <copy> --section 08.151 … --section 08.155` → scratch qc.md.
- `python3 -I <lane>/tmp/tools/inbound_citations.py --root <copy>` (with a `--help` call first, also with `--root`):
  - on the 14 claims of §8.151–§8.155 → r3-815x.txt;
  - on 1.14.5-7, 1.14.5-14, 1.14.1-8, 1.14.1-7, 1.14.1-4, 1.13.1-3, 1.13.2-3, 1.13.3-4, 1.12-1, CON-0020, 0019, 0018, 0025, 0039, 0013, 0014, 0015, 0076, "§8.112 C1", "§8.130 C2", "§8.149 C1", "§9.4 C1" → r3-ch01.txt.
- `python3 -I <copy-root>/tmp/tools/book_search.py --help`; then searches for citations of S0578 L8xx–11xx, S0585 L48x–9xx, "second line" and "second reading".
- `python3 -I <copy-root>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md` (713 lines).
- Check 16 only: `diff` on S0578 L827–1192 against S0577 L1–366, and on S0585 L475–946 against L1–472; `tail -c 1 | od -c` on S0577 and S0578.

Scratch directory: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/b0d250d8-6877-4324-94c1-505e1b63cf08/scratchpad/cons-INT/` (qc.md, r3-815x.txt, r3-short.txt, r3-ch01.txt, c3-list.md).

No outside service was used. No repository file was created, changed or committed.
