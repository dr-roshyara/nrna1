CONSOLIDATION S0685–S0723: REPORT B

**Starting-context disclosure (D-T1).**
- **Instruction files I was given:**
  - the user's global `~/.claude/CLAUDE.md` (Anthropic SDK notes);
  - the project `CLAUDE.md` (the voting platform overview);
  - the project `.claude/CLAUDE.md` (the engineering process, documentation placement, and the session-log, plan and CONTEXT duties).
  - **Use:** none of their content was used. I did not follow the session-log, plan, CONTEXT or commit duties, because this commission is read-only.
- **Repository state:** a git-status snapshot (branch `election-flow-updated`; many modified and untracked files). Not used.
- **Recent commit subjects:** five subjects about this consolidation's frozen copy and the `line_ref_check.py` test. Not used.
- **Other injected text:**
  - the reviewer agent's role prompt and the dispatch message (both used, as binding);
  - MCP server instructions (not used).

**Assessment.**
- §9.10–§9.14 are reliable within their stated scopes.
- The two VALIDATED results survive my step-by-step checks:
  - CON-0191: R1 steps 1–8, R2, and the R3 lemma steps 0–8;
  - CON-0192: R1, R2, the interval proof, the threshold-with-forbidden-value formula on the listed orders, R4 and its tightness.
- The largest risk is **restatements and notes that lag the settled book**:
  - qualifiers dropped in the index and summary (realisability, "on D", "conditional", B1's lifting rule);
  - a wrong status in the summary;
  - stale "turn 7" pointers;
  - stale open questions and Q4 notes.
- One unsupported generalisation is in B1.
- **No critical finding.**

## 1. Findings (ranked)

| ID | § | Finding | Sev. | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| B-01 | 9.12 B1 (L47, L94) | "the readings coincide **exactly when** endings act per carrier" (L94), and the header's "under a per-carrier lifting rule they coincide" (L47). This is shown for **one** per-carrier rule ("revokes only the adoptions of that carrier"), with (A) aggregating by disjunction. The "iff", and the claim for every per-carrier rule, are unsupported. The condition "under disjunction" is dropped. | high (unsupported generalisation; the consequence is small, since F37 stays a fork) | step 3, derivations checklist | other (a conclusion beyond its steps) | L94 text; only R1/R2 and one alternative rule are examined | "For the per-carrier rule '…revokes only the adoptions of that carrier', (B) agrees with (A) under disjunction; whether every per-carrier rule coincides, and whether only such rules do, is not shown" | CON-0190 register meaning ("coinciding when endings act per carrier"): reassess. BOOK-OUTLINE L176 and §8.39 L21: unaffected. | L47 and L94 carry the scope shown; the register gloss is aligned |
| B-02 | 9.00 L22 | The index row says "the bearer readings differ on endings …, not the same information". It drops B1's condition "under a per-claim lifting rule" (added at S0353–S0377, B-F10). | normal | Part B | other (a condition outside the closed set) | §9.12 L47 against index L22 | add "under a per-claim lifting rule" | none beyond the row | row carries the condition |
| B-03 | 9.00 L24; 09.SUMMARY L26 | §9.14 R1's "(the converse under realisability)" is dropped in both. The summary also drops "for every base over the language" and "point by point". The summary thereby reads as the per-base "iff" that version 1 had refuted (§9.14 L13–16). | normal | Part B | other (a condition outside the closed set) | §9.14 L47, L161 against index L24 and summary L26 | restore the three items | §2.3 L68 carries them (unaffected). BOOK-OUTLINE L179 and §9.16 L84 drop realisability (reassess; out of my scope). §9.15 L67 and §8.32 L102 state the sufficiency direction only (unaffected). | both lines carry them |
| B-04 | 09.SUMMARY L25 | The line has "(R1, CON-0191, **provisional**)". The register and the section say VALIDATED (§9.13 L170; reviewed at S0201–S0225 and S0503–S0527). | normal | Part B (summary) | dropped qualifier (a wrong status word) | register row 192; §9.13 L170 | "validated" | Ch. 10 §10.5 L120, L307 say VALIDATED (unaffected). BOOK-OUTLINE L180 "provisional" (out of scope). | the status matches the register |
| B-05 | 09.SUMMARY L25 | "why U arises: an undefined covers pair, a negative cycle, or a tie" drops R2 (d)'s "**on D**". Outside D, a positive loop gives U under KK (§9.13 L211). | normal | Part B | other (scope) | §9.13 L194 | add "on D" | §8.31 L61 and §8.105 L45 also omit "on D" (Ch. 8; out of scope); §8.33 L43 carries it | the line carries "on D" |
| B-06 | 9.00 L20; 09.SUMMARY L22 | Both restate the core list (Q1–Q4, O1–O4) without §9.10.4's "(Ded, **conditional** on the readings above and on the Hyp in step 4)". | normal | Part B | dropped qualifier | §9.10 L160 | add "conditional on the readings of the central question and on T-c's Hyp" | CON-0188 register meaning: reassess. BOOK-OUTLINE L174: out of scope. | both carry it |
| B-07 | 9.10 L186, L194 | Each states that Q1 at a (past) cut is CE over Q2's entries "under §9.8 Lemma D's premises H1′, H2, H3 and F26". Two of Lemma D's premises are missing: "**the cut crosses no recorded loss that drops identities**" (added at S0353–S0377, A-04), and "CE defined and deterministic" (met only on D, Θ_f). | normal | checklist (existing home) | missed home | §9.8 L50 | add both premises; cite §9.8 L50 | §9.21 L142 and L151 cite L186/L194 for Q2's scope: unaffected (keep line positions) | L186 and L194 carry the premises |
| B-08 | 9.10 L200 | "E10 needs history (THEORY-MAP: 'Option A is unsatisfiable because E10 needs history')". The line cites a map line, not the home. It also drops two things: the fork the map line itself records (§8.17 C2: "unsatisfiable" holds under reading (ii) only), and the homonym. This E10 is S0164's / S0117's criterion, not Ch. 2 §2.8.8's E10 (CON-0083; §8.17 L47). | normal | checklist (homonyms, existing homes) | missed home | THEORY-MAP L465; §8.17 L34–47 | cite §8.15 C4–C5 and §8.17 C2; state the fork; mark the homonym | none cite L200 | the line cites the home, the fork and the homonym |
| B-09 | 9.10 L5, L230, L272; 9.12 L75; 9.13 L327 | Stale pointers to "turn 7" (and "conditional on F22") for kernel placement. Turn 7 placed no item (§9.10 L251's own note). Three settled results answer part of the question: F22 is decided (C + O); the kernel holds the contract, including the pinned CE* version, and evaluation at a cut is delegable (§9.16 L217–223); §9.19.4 places CE* for Q1, Q3's construction, Q2's return and Q4's g1 inside B. Per-item placement is otherwise still open under T9-01. | normal | coverage (pointers) | other (stale) | §9.16 R4a; §9.19 L149 | re-point to §9.16 R4a, §9.19.4 and T9-01 | §9.13 L327 is cited by §10.4 L94, L102, L130, §10.5 L246, L318 and §8.109 L13 for covers, θ and the identity link: unaffected if those items stay | no line names turn 7 as pending |
| B-10 | 9.11 L133 | The open question "§5.6's held-act rule: reading (i) or (ii)?" contradicts the same section's L96: F36 is adopted, with 18 → (c), reading (i) (§9.16 L366). | normal (a contradiction inside the section) | coverage | other (stale) | L96 against L133 | mark it decided | none cite §9.11.8. §9.16 L447 has the same stale question (reader C). | the question is marked decided |
| B-11 | 9.11 L51; 9.10 L174, L179 | Law 15's note says "Q4 still absent" next to "Q4's grade is g1's class since U2 (a)". §9.10 says the condition is met but never states the test's result. | normal | step 3 (stale) | other | §9.19 L338: "fails Q4 if G7 reads it as g1", and G7 is decided | state "fails (U2 (a); §9.19 L338)"; delete "still absent" | none | the cells state the result |
| B-12 | 9.11 R1 (L72, L80, L82) | CON-0189: the lead sentence states expressibility with no condition. The Result (L82) carries P-loss and sharing, but drops step 5's limit for law 16 (a past cut is an observer of the current state **only up to recorded losses**; replay needs Lemma D's premises). "Expressible" is also used in two senses: as I_R (L27), and as reducible to T conditions over the record (R1). | normal | derivations checklist | other (a conclusion beyond its steps) | L80 against L82 | the Result names law 16's limit and the sense of "expressible" | CON-0189 register row: reassess. BOOK-OUTLINE L175: out of scope. §10.3 L95 carries "R1's premises" (unaffected). §9.23 L24 and §9.16 L353 (P-loss): unaffected. | Result and register state law 16's limit |
| B-13 | 9.11 L120 | "the corpus states composition without that premise, … and its next experiment refutes it". S0990 states the rule **with** the premise "the composition rules establish S₁ ∧ S₂ ⇒ S" [S0990 L1938–1962]. "Refutes" is the corpus verifier's verdict [S1519 L214–215], an argument, here put in the book's voice. If Experiment 33's components are correct only "in isolation" [S0990 L1968–1976], it does not meet the rule's premise. S0990 itself goes on to require Contract(A,B) [L1986–2006]. | normal | checklist (standing; anchors) | other (a reconstruction miss: content misstated, S0990's premise) | numbered reads of S0990 L1925–2010 and S1519 L208–220 | "states composition with S₁ ∧ S₂ ⇒ S but no non-interference premise; S1519 reads Experiment 33 as a refutation (an argument)" | none | the row attributes "refutes" to S1519 and keeps the premise |
| B-14 | 9.11 L116, L119 | Absences claimed from a word scan, without the hedge §9.13 L308 and §9.14 L229 use: "It has no history or auxiliary variables (scan …, 5 files)"; "the corpus does not separate AE from L". | normal | checklist (a search miss treated as absence) | other | L116, L119 | add "a miss is a miss within that scope" | none | hedged |
| B-15 | 9.13 R2a L208 | "the **kernel** 'should return' NotDerivable … [S0875 L1700]". S0875's subject is **KnowledgeOS** ("KnowledgeOS should return", L1692). "should return" stands at L1692; L1700 holds only "rather than:". | normal | anchors and quotations; homonym "kernel" | other (anchors or quotations) | S0875 L1690–1704 | subject "KnowledgeOS"; anchor [S0875 L1690–1704] | none | anchor and subject corrected |
| B-16 | 9.13 L26 | "OrderingUncertain (S0969's experiment 15)" has no line anchor, and S0969 is not in §9.13's references table. | normal | anchors | other (anchors) | verified at [S0969 L1245–1258] | add the anchor and a references row | §8.117 L36 and §9.16 L349 cite L26 for order and positions: unaffected | anchored |
| B-17 | 9.10 L3; 9.11 L3; 9.12 L3; 9.13 L3–14; 9.14 L13 | Section headers carry first-version git hashes and v1–v14 version and review history. That is window administration inside sections. v1.6 §4 says such text is "brought into line at its chapter's rotation", and this is the rotation. | normal | step 3 (book form) | other | the header lines | move the history to `09.99-change-log.md` and keep the status line | none | headers hold theory status only |
| B-18 | 9.11 L7 (carry item 8) | "laws the book states for **kernel candidates**". Here the term means the book's own items proposed for the kernel (boundary question owed; the K? sense). Ch. 8's sense is a source's proposed kernel or its contents (§8.31 C6, §8.106). §9.6.4's is "a kernel candidate, not a kernel duty". The index homonym list (L41) does not record it. | normal | checklist (homonyms) | other | book_search "kernel candidate" (55 sections) | gloss at L7, or add to index L41 | none | the sense is recorded |
| B-19 | 9.13 L146 (carry item 8) | "the refusal reason" of a **U answer**. "Refuse" also means Q1's refusal of a record outside D (L53, L206) and the append guard's refusal of an entry (L37, L48; §9.10.3 E): three senses. "U with a refusal reason" is the Principal's wording (decision 3), so only a gloss is proposed. I did not see the S0651–S0684 observation itself; this is my own judgement of the line. | normal | checklist (homonyms) | other | L53, L146, L206 | gloss: a U is an answer, and its "refusal reason" names what it rests on; add to index L41 | none | gloss present |
| B-20 | 9.00 L38–43 (SEQ) | The forward-terms list misses terms that the R3 notes in §9.10–§9.11 use: A_T (§9.10 L36, L47), AoT (§9.11 L44, L77), g1 (§9.10 L75, L174, L179; §9.11 L51), U2 (a) and G7 (§9.10 L75, L174), Th1 (§9.11 L44). Each note carries a section pointer. | normal | SEQ | other | the index list | add the terms | none | listed |
| B-21 | 09.SUMMARY L22–26 | No role marks, against v1.6 §4 ("summaries and themes mark roles"). | normal | summary check | other (role tags) | block 2 | add "core" for each line (all five concepts are core) | none | marks present |
| B-22 | register CON-0188 | The gloss is stale: "reference definitions of Q1, Q3, Q4 partial or absent; kernel membership per item is turn 7". Against §9.10 L39 (Q1 on D), L62 (Q3's construction) and L75 (Q4 as g1's class). The section governs (v1.6 §4). | normal | concept check | other (stale) | register row 189 | update the gloss | BOOK-OUTLINE L174 has the same staleness (out of scope) | gloss matches |
| B-23 | 9.14 L117 | "(Ded, the reviewer's derivation, **checked by the Professor**)": the result is described as checked by the Professor's own check. It was in fact reviewed and corrected at C19, T1-13. | normal | perspective-claim check | other (a perspective claim) | L117 | "(Ded; derived by a reviewer at turn 7, B1-02; corrected at C19, T1-13)" | none | reworded |

## 2. Concept verdicts (SCOPE §2.2, §9.10–§9.14)

| CON | Verdict | Reason | Scope | Role (register: correct?) |
|---|---|---|---|---|
| CON-0188 | **PROVISIONAL** | A stipulation. The core list is Ded only conditional on Int readings and one Hyp (T-c's f as application policy). Q4's reference ties to F13 (open). Per-item placement is open (T9-01). | Req as (Q, O) for the three judgements | core: correct (Req is named in criterion 1) |
| CON-0189 (second verdict, carry 4) | **PROVISIONAL** | The classification is sound in the cases I checked. But R1's conclusion exceeds its steps for law 16 (B-12), step 3 (iii)'s "holds for the kernel's own mechanisms" is asserted, not shown, and it rests on CON-0183 (PROVISIONAL), so it is unverified. I differ from reader A's single VALIDATED at S0503–S0527. | the laws of §9.11.3, the record as history variable under P-loss | core: correct (§9.16 R6, §9.22 and §9.23 T3 use it) |
| CON-0190 (second verdict, carry 4) | **PROVISIONAL** | B1's counterexample (R1/R2), B2 (R0) and B3 hold; I checked each record. The "coincide when endings act per carrier" part is shown for one rule only (B-01). | CE's inputs I1–I15; A1's readings fix C1 and κ | core: correct (§9.13's inputs table rests on it) |
| CON-0191 | **VALIDATED** (second, independent) | Checked step by step: R1 steps 1–8 (monotone Φ, finite height, least fixed point, WF by the alternating fixpoint), R2 (forced T and F), and the R3 lemma steps 0–8 (an unfounded-set argument along the acyclic positive order). Step 2 correctly excludes the u and o atoms from unfounded sets. | D, Θ_f, finite records, the program reading | core: correct |
| CON-0192 | **VALIDATED** (second, independent) | Checked: R1 steps 1–7 (the converse needs realisability), R2 (on a full product), the interval Helly proof, h = max(2, sup over J of \|J\| + t(J)) recomputed for n values, ℕ, ℤ, dense orders, ℚ×{0,1} and {0,1}+ℚ, R4 and its tightness, and the d = 2 tightness witnesses. | mandatory effects, point by point, fixed representation; the converse for languages under realisability | core: correct (§9.15 G5 rests on it) |

**Other concepts cited in my sections, checked for correct use:**
- CON-0183 (§9.11 L3): correct.
- CON-0057 (§9.10 L199, F14's Tier-1 sense): correct.
- CON-0054 (§9.10 L131, in a history note): correct.
- CON-0243 (§9.13 L48): correct.

## 3. Coverage (pointers and TODO rows)

| Pointer or TODO row | Status | Home |
|---|---|---|
| T9-01 (§9.10 L3) | open, Under Research. Its row still says "kernel membership per item in turn 7" (out of scope: reader E) | §9.19; T9-01 |
| T9-02 (§9.10 L201; §9.11 L129) | open, partially resolved | §9.20 |
| T9-07 (§9.13 L43) | open; consistent with check 21's scope | §9.16 R4a–R4d |
| T9-12 (c), T9-16 (b), T9-17 (b), T9-19 (§9.10 L73, L120; §9.13 L356) | resolved; my lines are consistent | §9.18 |
| T9-21 (§9.10 L105) | open | — |
| T9-22 (§9.10 L46) | resolved (Question O (c)) | §9.21 |
| "turn 7" placement pointers | stale (B-09) | §9.16 R4a, §9.19.4 |
| §9.8 Lemma D (§9.10 L186, L194) | qualification dropped (B-07) | §9.8 L50 |
| THEORY-MAP E10 (§9.10 L200) | missed home and fork (B-08) | §8.15 C4–C5, §8.17 C2 |
| F36 (§9.11 L96) | consistent with §9.16 R6 and map row F36 | §9.16 R6 |
| §1.14.1 quotation (§9.12 L62) | found at §1.14.1 L129 | — |

All other § references: 443 resolved by `mechanical_checks.py`. Their content was not checked one by one. The 8 unresolved references are source-internal numbers (S1414 §196.19 and §196.47; S0922 §29.1, §29.25, §29.26 and §29.56). Reason: these are a source's own numbering, not book sections.

## 4. Summary statements (09.SUMMARY L21–27)

| Line | Judgement |
|---|---|
| L22 §9.10 | drops "conditional" (B-06); no role mark (B-21) |
| L23 §9.11 | restates correctly |
| L24 §9.12 | restates correctly ("within the kernel" kept) |
| L25 §9.13 | wrong status (B-04); drops "on D" (B-05) |
| L26 §9.14 | drops realisability, "every base over the language" and "point by point" (B-03) |

## 5. Qualifier check

- **Part A:** `QUALIFIER-PART-A.txt` lists **no section among §9.10–§9.14** and no restatement site in them. The tool parses only C-numbered claims, and mine are R-, B- or Q-numbered. There is no flag to dispose of.
- **Hand-found drops the tool also flagged:** none (B-02, B-03, B-04, B-05 and B-06 were all found by hand only).
- A clean Part A removes no check here; the tool's coverage of these sections is nil.

**Part B** (claims whose header carries a status label or qualifier; body sentences quoted in short form):

| Claim | Body sentence | In/out | Restatement lines checked by hand |
|---|---|---|---|
| §9.10 Req (Int, stipulation) L18 | "q is met iff … equals ref_q's answer"; "Rival … not adopted: EF decided" | in | index L20; summary L22 |
| §9.10.4 Result (Ded, conditional) L160 | "core: Q1–Q4; O1–O4"; "does not show where each item sits" | in | index L20 **out**; summary L22 **out** (B-06); register CON-0188 out |
| §9.10 L97 T-c (Hyp) | "the premise that f is application policy is **Hyp**" (L157) | in | — |
| §9.10 L144 criterion (Int, stipulation) | "delivering, presenting and acting are application" | in (L228, L233; §9.11 L38, L55, L68 cite §9.10.3 E or §9.10.4) | — |
| §9.10 L199 bootstrap (Int) | "a requirement of the kit, not an item here (Int)" | in (L250 points to §9.10.5) | — |
| §9.11 L27 (Ded) | "for H only inside C6 result 5's class …; not with guards; not for L" | in | index L21; summary L23 |
| §9.11 R1 (Ded) | "They are expressible over a state that contains the record" (L72) | **out** (no condition; B-12) | index L21 "under P-loss": out in part (drops the shared record); register CON-0189 in |
| §9.11 R1 Result L82 | "expressible … if P-loss holds and … one record is shared" | out in part (law 16's limit; B-12) | — |
| §9.11 R2, R4 (Ded) | "C3 does not hold for L in general"; "under the closed reading" | in | — |
| §9.12 B1 (Ded, premises) | "not the same information …, under a per-claim lifting rule"; "coincide exactly when …" (L94) | first in; L94 **out** (B-01) | index L22 **out** (B-02); register in part |
| §9.12 B2 (Ded; definitional) | "recognized and de jure fix C1 = constitute" | in | index L22; summary L24 in |
| §9.12 B3 (Ded) | "must answer U … not F" | in | index L22 in |
| §9.12 L39 (Hyp) | "It is Hyp that they name documents" | in | — |
| §9.13 L127 (Ded) | "Φ is Fitting's operator …" | in | — |
| §9.13 R1 (Ded) | "For every record in D and Θ_f: KK and WF exist and are unique" | in | index L23 in; summary L25 scope in, status **wrong** (B-04) |
| §9.13 R2 (Ded) | "every U on D rests on …" (L194) | in | summary L25 **out** (B-05); index L23 in |
| §9.13 R2a (Src; Int) | "the kernel 'should return' …" | in for its label, wrong in fidelity (B-15) | — |
| §9.13 R3 lemma (Ded) | "It also holds on every record without a citation cycle"; "probably known" | in | index L23 in |
| §9.13 R4 (Int), R5 | "located … not closed"; "decided on D, conditionally on it" | in | §9.10 L174, L179 in |
| §9.14 R1 (Ded; converse under realisability) | "(c) If h > 2 and 𝓔(L) is realisable …"; R5 (d) L161 | in | index L24 **out**; summary L26 **out** (B-03) |
| §9.14 R2 (Ded) | "Premise: X is the full product …" | in | index L24 in |
| §9.14 R3 (Ded; Int for placement), L104 (Int) | "How an example is placed depends on its representation (Int)" | in | index L24 in |
| §9.14 R4, R5 (Ded) | "provided single rules and pairs are tested point by point" | in | — |

Theory-map lines checked by hand: L126 (F4), L141 (F22), L145 and L432 (F26), L155 (F36), L156 (F37). All are consistent with my sections. The map has no line for §9.13 R1 or §9.14 R1; I searched "Helly|KK = WF|Kripke|CON-019[12]" and found nothing.

## 6. Checklist (REVIEWER-NOTE item 11)

| Claim | Item | Evidence |
|---|---|---|
| §9.10 L186, L194 | existing home's qualification dropped | B-07 |
| §9.10 L200 | homonym E10; the fork carried in the home | B-08 |
| §9.11 L120 | standing (an adviser verdict in the book's voice) | B-13 |
| §9.11 L116, L119 | an empty search taken as absence | B-14 |
| §9.11 R1 | [Ded] conclusion beyond its steps | B-12 |
| §9.12 B1 | [Ded] conclusion beyond its steps | B-01 |
| §9.13 R2a | homonym "kernel"; anchor span short | B-15 |
| §9.14 L117 | perspective claim | B-23 |

**Items checked with no finding:**
- **Divergence in method:** none in scope (no definition of knowledge is used).
- **Carried qualifiers:** E10 at §5.4 sense (CON-0083) is not cited, and E10 is used only in the S0164 sense (B-08). "Kernel preserves; regimes reason" is not cited. §8.189 C1 and the gap operator are not cited.
- **Evidence classes:** §9.10 L57 "not found ≠ unauthorized" is correct.
- **Lineage:** none stated.

**Anchors checked by numbered read:** S0053 L14–50; S0067 L72–78; S0167 L1135–1142; S0300 L1202–1206; S0875 L877–880, L1074–1080, L1690–1740; S0916 L75–92, L194–198, L1340–1362; S0922 (search); S0943 L1010–1042; S0969 L1236–1262; S0990 L1925–2010; S1498 L131–141; S1519 L208–220; S1539 L5–9, L108–118, L202–205; S1761 L94–98, L136–153; S0287 L42–54. The quotation check found 31 of 31 quotations.

## 7. R2 (`--scope 09.10-09.14`; tier D only, 0 of tiers A, B and C in scope)

| Word or words | Judgement |
|---|---|
| entrya, kernelguard | tool artefacts: book count 0, no such token at §9.13 L48; nothing to define |
| vacuity | defined (§9.10 L14, F-vac) |
| liveness, safety, recoverability, hyperproperty, noninterference, branching, branching-time | defined at §9.11 L18–23 and §9.10 L21 |
| realisability, realised | defined at §9.14 L43 |
| tight, tightness | two standard senses: a tight program (glossed at §9.13 L213, L233) and a tight bound (§9.14 L146). Standard; no finding |
| soundness, flagging, flagged | §9.14 L37 defines its "sound"; §9.13 L166 is local |
| currency | "currency clause" (§9.13 L35) is undefined: explain at L35 as current-authority's "every cited grant intact" conjunct (L129). A disposition, not a finding |
| idempotently, consumed-act, unended, issuance, grounded, walk, walking, pairwise-bounded, discrete, separation-of-duties, self-authorization | defined or explained in place (§9.10 L109; L127; L60; §9.13 L29; L133, L189; L147–150; §9.14 L137; L157; §1.17.3; §9.13 L236) |
| antitone, convexity, polyhedra, subfamily, singleton, superset, disjoint, incomparable, down-set, rooted, arcs, cyclic, empty-intersection, characterise, characterisation, algebraic, relation-based, variable-based, network, elementary, satisfiability, completion, converse, intersection, finite, edge, strongly | standard mathematics; no definition needed |
| Every other listed word (value-returning, state-changing, mistyped, rich, ensure, reflect, accordingly, depended, adjudicating, emptie(s), functional, tying, approach, availability, expresse(s), trap, formalised, indirect, unsafe, concerned, length, satisfying, obtained, faithfully, simple, disprove, forbidding, returning, became, lapse, usable, considered, compliant, scheme, atomically, guarded, precisely, rely, doubtful, dutie(s), maintain, rebuilt, recognise, relating, deleting, containing, hypothetical, took, expiry, documented, dropping, headline, coincide, logged, abstract, bullet, gets, really, maximal, suspension, able, covering, included, issued, receive, transaction, speak, told, serve, although, granularity, void, arrive, smaller, omit, annulled, followed, query, querie(s), refusing, supplie(s), observable, well-founded, violate, implement, unauthorized, yield, restored, classified, combined, choose, recommend, express, relie(s), weaker, exit, ones, citing, consume, correctly, useful, missed, checking, repaired, select, weak, lies, local, returned, confirmed, specification, compared, occurred, unique, organisation, passed, themselve(s), standard, even, matche(s), allow, though, otherwise, adding, like, compute, evaluated, reache(s), repeat, logical, falsifier, appear, cost, judgement, together, smallest, holding, strongest, puts, asked, derive, placed, authorised, built, beyond, unless, ending, until, exactly, replie(s), define, leave, place, changed, once, rest, still, because, keep, settlement, agree) | ordinary English or the book's domain words, used in their ordinary sense; no definition needed |

## 8. SEQ order of §9.10–§9.14

- The main derivations run in order: §9.10 → §9.11 (classes over Req) → §9.12 (inputs) → §9.13 (CE* on those inputs) → §9.14 (independent, on §2.3).
- Inside §9.13, §9.13.2 L65 uses KK and WF before §9.13.3 defines them, with a pointer to R3. This is acceptable.
- The forward terms in the notes are under-listed (B-20).
- I found no isolated or circular part.
- CON-0189 depends on CON-0183, which is PROVISIONAL, so CON-0189 is unverified.

## 9. Coverage of sections

| Item | Coverage |
|---|---|
| 09.10–09.14 and index rows L20–24 | read in full |
| 09.SUMMARY L21–27 | read in full (and L1–8 for the header) |
| TODO.md | rows L11–33 only |
| §9.16, §9.19, §9.8, §8.17, THEORY-MAP, BOOK-OUTLINE, the register | the cited lines only |

**Not done:** per-pointer content checks beyond those named in §3; Q3's construction (R5) is not modelled by the book, and I did not model it either.

## Summary (15 lines)
1. The five sections stand within their scopes. No critical finding.
2. 23 findings: 1 high (B-01) and 22 normal.
3. CON-0191 VALIDATED and CON-0192 VALIDATED (second, independent verdicts, with the proof steps checked).
4. CON-0188, CON-0189 and CON-0190: PROVISIONAL. On carry item 4, I differ from reader A's VALIDATED for CON-0189 and CON-0190.
5. All five roles are "core", which is correct.
6. Restatement drops: realisability (index L24, summary L26), "on D" (summary L25), "conditional" (index L20, summary L22), B1's lifting condition (index L22).
7. Summary L25 gives CON-0191 as provisional; the register says VALIDATED.
8. Stale text: "turn 7" placement pointers; §9.11 L133's decided question; the Q4 notes.
9. The E10 at §9.10 L200 is S0164's criterion, cited via the map, without §8.17 C2's fork.
10. §9.10 L186 drops Lemma D's no-identity-loss premise.
11. §9.11 L120 misstates S0990's composition rule and adopts S1519's "refutes" as the book's own.
12. Carry item 8: both lines carry unrecorded homonyms ("kernel candidate"; "refusal").
13. Part A has no flags in my sections, because the tool does not parse R- or B-numbered claims.
14. Out of scope, one line each:
    - BOOK-OUTLINE L174, L176, L179 and L180 are stale or drop qualifiers;
    - §9.16 L84 drops realisability, and §9.16 L447 has the same stale held-act question;
    - §8.31 L61 and §8.105 L45 cite R2 (d) without "on D";
    - TODO T9-01's "turn 7".
15. **Rules against the decision record:** I did not see the decision record and noticed no difference. One tool limit: `inbound_citations.py` refuses R- and B-numbered claims (§9.13 R1 and the like), so R3 was run on section and concept targets and filtered.

**Process independence:** process independence only. I saw no other reader's report. Independence of judgement from other readers of the same model family is not shown.

## Files opened (all read-only)
Under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`:

**Rules and commission:**
- `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/REVIEWER-NOTE.md`, `SCOPE.md`, `COMMISSION-B.md`, `QUALIFIER-PART-A.txt` (Part A opened after the hand check)
- `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole)
- `03-methodology/RULEBOOK-v1.6.md` (L1–300)
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`

**The copy (`BOOK-UNDER-REVIEW/06-theory/`):**
- `manuscript/chapter_09/`:
  - `09.00-index.md`, `09.10-required-capabilities.md`, `09.11-kernel-type-from-req.md`, `09.12-evaluator-inputs.md`, `09.13-the-evaluator.md`, `09.14-when-pairs-suffice.md` (whole)
  - `09.16-reassessment.md` (grep and L213–222)
  - `09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md` (grep and L140–152, L336–340)
  - `09.08-is-history-a-primitive.md` (grep)
  - `TODO.md` (grep rows)
- `manuscript/SUMMARIES/09.SUMMARY.md` (L1–8, L20–28)
- `CONCEPT-REGISTER.tsv` (rows parsed)
- `THEORY-MAP.md` (grep; L135, L155–156, L419–431, L465)
- `manuscript/BOOK-OUTLINE.md` (L174–180)
- `manuscript/chapter_08/08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md` (grep)
- `manuscript/chapter_02/02.03-what-a-conflict-is.md` (L68)
- `manuscript/chapter_08/08.32-what-the-estate-cannot-evaluate-the-book-takes-as-input.md` (L102)

**Allowed list and corpus (all on `CORPUS-ALLOWED.tsv`):**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`
- Corpus files under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/`, at the lines listed in §6: S0053, S0067, S0167, S0287, S0300, S0875, S0916, S0922, S0943, S0969, S0990, S1498, S1519, S1539, S1761.

**Harness file:**
- `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/25b0a06e-2f45-479e-a600-8087cb62bfd3/tool-results/bhepvaw8d.txt` (the harness's saved copy of my own `cat` of REVIEWER-NOTE, SCOPE and COMMISSION-B).

## Commands and searches run
- `ls` of the reviewers' folder.
- `wc` on the commission files and section files.
- `cat` of REVIEWER-NOTE, SCOPE and COMMISSION-B.
- Tools, all on the copy with `--root <copy>` from the first call; outputs in `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/B/`:
  - `register_home_check.py` → 0 flags;
  - `undefined_terms.py --help`, then `--no-corpus --scope 09.10-09.14`;
  - `corpus_quote_check.py` on the five section files → 31 found, 0 not found;
  - `mechanical_checks.py --files` on the five sections;
  - `inbound_citations.py --help`; then the targets "§9.14 R1", "§9.13 R1", "§9.13 R2", "§9.13 R2a", "§9.11 R1" and "§9.12 B1" (all refused, exit 2); then CON-0188, §9.10, §9.11, §9.12, §9.13, §9.14, CON-0189, CON-0190, CON-0191 and CON-0192 (filtered with grep);
  - the copy's `book_search.py`: `--help`, "kernel candidate", "missing evidence is never reported as missing authority".
- grep and sed on the named files above:
  - §9.13 L48 tokens; "currency clause";
  - §9.16 "F36|reading (i)|held act|§5.6" and "(C + O)";
  - §9.16 and §9.19 "kernel or application|…";
  - §9.8 "Lemma D";
  - THEORY-MAP "E10 needs history", "S0164", "§9.1[0-4]|CON-…", turn lines, F-rows;
  - §8.17 "unsatisfiable|E10";
  - TODO T9 IDs;
  - SUMMARY numbered lines;
  - an inline Python reader for register rows.
- awk lookups on `CORPUS-ALLOWED.tsv` by S-ID; awk and grep numbered reads of the corpus lines listed.
- **Deviations, disclosed:**
  - (1) One `ls` of the copy's root directory (two entries: `06-theory`, `tmp`), which is a directory listing over a book folder.
  - (2) One glob, `chapter_08/08.17-*`, in the copy, used to resolve §8.17's file name (the home that THEORY-MAP L465, cited by §9.10 L200, points to). It matched one file, which I then searched.
  - Nothing from `00-access/`, no working chapter files, no git history, no `diff` or `cmp`, no file outside the copy list except the allowed corpus.
  - Nothing was written in the repository.
