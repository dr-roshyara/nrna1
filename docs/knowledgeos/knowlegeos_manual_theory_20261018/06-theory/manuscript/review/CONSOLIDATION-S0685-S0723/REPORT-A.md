CONSOLIDATION S0685–S0723: REPORT A

**Starting-context disclosure (D-T1).**
- **Instruction files shown to me:**
  - the user's global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (PublicDigit voting platform);
  - `.claude/CLAUDE.md` (the EP-01/EKS process, the methodology freeze, session-log and commit duties).

  I used none of them in the review. Their write duties (session logs, plans, commits) conflict with my read-only role, so I did not follow them.
- **Repository state shown:** a git status snapshot (branch `election-flow-updated`, many modified and untracked files) and five recent commit subjects, among them "consolidation S0685-S0723 frozen copy (339 files…)" and "check of the consolidation… Part A recorded". I did not use them as evidence.
- **Other injected text:** the system prompt (independent-reviewer role and its fixed limits: used, it binds me); MCP server instructions for artifacts, docs and meetings (not used); a commit-attribution reminder (not used: no commits).
- **This brief:** the dispatch message (used).

**Assessment (3 lines).** §9.1–§9.9 hold within their stated scopes. The anchors and quotations I checked are faithful, and the derivations are sound as scoped. The largest risk is propagation. §9.7 marks its own step 4 a sketch that needs an unstated premise (A-11), but that step's result is restated as shown in §9.7 itself, in the index, the map, the register (CON-0173, CON-0138) and the summary. In addition, the index row for §9.7 still carries two forms that §9.7.9 refutes.

## 1. Findings

| ID | § | Finding | Sev. | Found under | Class | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| A-01 | §9.7 L32, L94, L111, L133; index L17; map L433; register CON-0173, CON-0138 meanings; summary L16 | Step 4 (L86) is marked "a sketch under that unstated premise; without that premise only extensional equality follows", with a countermodel (θ = (a, b), answer by a ⊕ b). Yet L94 says "What is shown… each need a common, versioned value". Result 4 (L133), result item 1 (L111), the plain language L32 ("what is shown is that each needs…") and every restatement state the same as shown. CON-0138's meaning ("its definition and parameters need a common, versioned value") is also wider than A-04's "policy values shown to change answers". Ch. 10 already carries the qualification (§10.5 L246, L318; §9.20 L65, B-06 at S0378–S0402); the home section does not. | high | checklist: Derivations; Part B (restatements) | dropped qualifier | §9.7 L86 vs L94, L133; §10.5 L246 | State in L32, L94, L111, L133, index L17, map L433, CON-0173, CON-0138 and summary L16: "under K3, K5 and step 4's premise (each parameter's disagreement cases persist for every value of the others) each needs a common, versioned value; without it, only the same evaluator function on the records held". In CON-0138: "the policy values shown to change answers". | R3 CON-0173 (18 lines): §10.5 L246, L318 and §9.20 L65 are already qualified (no change); §10.2 L88, §10.4 L65, §8.104 L20/L64, §8.128 L36/L68 and §9.18 L273 cite the concept (read at correction; change only if they restate "shown"); §9.6 L255 and §9.7 L165 are history entries (no change); index L17, register L143/L174 and map L433 are to correct. R3 CON-0138 (8 lines): register L139 to correct; the others name CE (no change). | every listed restatement carries step 4's premise |
| A-02 | index L17; summary L16 | Index row 9.7 still says "execution delegable" and "not computable from the present record". §9.7.9 lists both as not holding ("Execution is delegable…", TT2 critical finding 2; "'Not computable'… uninformative, not uncomputable", finding 10). Summary L16 "its execution can be delegated" drops "once CE is defined" (now CE* on D for Θ_f, §9.13) and §9.7.5's four conditions. | high | step 1 (index), K3 summary check | other (contradicts its section) | §9.7.9 L152, L158; §9.7.5 L110–114 | Row and summary: "necessary (given the Principal's act; definitional); execution delegable only for a defined CE (CE* on D, Θ_f) under §9.7.5's four conditions; on the present record uninformative, not uncomputable". | no claim changes; restatements only | row and summary match §9.7.5, §9.7.9 |
| A-03 | §9.1 L92; register CON-0183; §9.20 L24 | The tuple (𝒮, X, M, G, I_S, I_T, I_R, Req) leaves out the reply map out : 𝒮 × X → Reply. L98 and result 8 list replies as a component of the type (and index row 9.11 says "replies added to the type"). It is unclear whether replies are inside the concept. | normal | step 3 (definition) | other | L92 vs L98, L120 | Write (𝒮, X, M, G, I_S, I_T, I_R, out, Req), or say that out is a component beside the tuple. | R3 "§9.1 C6": 68 claim, 9 concept and 83 section-only lines cite the type. Only §9.20 L24 and register L184 restate the tuple (change both); the others cite the type and need no change. | tuple and register list the reply map |
| A-04 | §9.1 L113 | "Condition (ii) is necessary." clear_used shows only that (ii) cannot be dropped from {(i), (ii), (iii), T3}. It does not show that every restoration of C3 needs (ii). L101's own correction (A-01: "sufficient, not necessary") turns on exactly this distinction. | normal | step 3 (proof checking); checklist: Derivations | other | L113 | "Condition (ii) cannot be dropped from these conditions (clear_used)". | no inbound line restates it (search of the R3 output) | worded as non-redundancy |
| A-05 | §9.9 L36–46; register CON-0160 | T1's formula uses f_{x,u} and "adjudicated **or accepted by x**". Premise (iv) gives a policy f_u that does not depend on x. Premise (vi) admits only adjudication by an act or by observation. The proof ("f is a function (iv)") therefore covers neither the truster index nor "accepted by x". The A-05 restatement (S0503–S0527) changed the formula only; the register still has f_u and no "accepted". | normal | checklist: Derivations (a premise missing) | other | L37–44, L46; CON-0160 meaning | (iv) "a versioned policy f_{x,u} of the relying party x"; (vi) add "or accepted by x under that policy (a premise)", or drop "accepted"; align the register meaning. | R3 CON-0160: index L19 and map L396 (no change; neither restates the formula); register L161 to correct | premises cover the formula |
| A-06 | §9.8 L50–54 | Lemma D's premise list omits the regress F31. Proof step 3 ("By H3, θ(u)… available") needs it, and L68 and result 1 (L98) name it as undischarged. CON-0177's register meaning has it. | normal | checklist: Derivations | other | L50, L58–59, L68, L98 | Add "θ(u) fixed by a stated meta-evaluator or root (F31)" to the Lemma's premises. | R3 CON-0177 (14 lines): register L178 and map L418 are fine; §8.131 L42/L67, §8.166 and §8.168 L36/L77 cite the concept (read at correction); index L18 see A-07 | premise list complete |
| A-07 | index L18; summary L18 | "history derived from record properties H1′, H2, H3" (index); "History is derived…, with Lemma D for cuts that cross no recorded loss" (summary). The section's result 1 is narrower: *state* history *decomposes* into H1′–H3 **and the evaluator**, conditional on CE (CE* on D, Θ_f), F26, F31 and losses that drop identities. Act history is not derived (F29). §9.8.10 also says "a decomposition, not a derivation from the six". | normal | Part B (restatement); K3 | dropped qualifier | §9.8 L98, L130 | "state history decomposes into H1′–H3 and the evaluator, conditional (CE*, F26, F31), for cuts crossing no recorded loss that drops identities". | restatements only | |
| A-08 | index L19; summary L19 | "trust as assessment" / "Trust is an assessment" drops the qualifier "in a source (T-a)". §9.9 has three senses, and T-b and T-c are not assessments (result 1). | normal | Part B | dropped qualifier | §9.9 L22, L122 | "trust in a source (T-a) as an assessment…" | restatements only | |
| A-09 | index L15 | "responses need a detectable state (provisional)" is CON-0118's INVALID title. It drops CON-0270's restriction to two-valued responses (§9.5 C4; §9.5.4: a rule with an "unknown" clause acts there). | normal | Part B | dropped qualifier | §9.5 L32–34, L57 | "a two-valued response cannot fire on an undecidable condition (CON-0270)". | restatement only | |
| A-10 | index L11; map L180; summary L8 | "Existence decided by one check" is stated without "closed reading", twice in the index and twice in the map. C3's scope (L40) and result 3 ("closed reading") restrict it. Summary L8 also drops CON-0100's INVALID status (as the kernel type) and C6's provisional status. | normal | Part B | dropped qualifier | §9.1 L40, L111 | Add "(closed reading)". In summary L8, mark C2 invalid as the kernel type and C6 a provisional proposal. | restatements only | |
| A-11 | §9.7 L13–15, L120 heading; §9.8 L15–16 | Brainstorm replies (S0916, S1414, S2775; S2775, S2782, S1609) are counted as "one further line… beside §1.14.1's" or "two lines of support", while a shared origin is "not excluded". §1.14.1's knowledge-transfer set is outside the reading. §8.6 C3 (L68): convergence whose independence "CANNOT BE ESTABLISHED… must NOT be counted as independent corroboration"; "a match with an unread source cannot be counted as a second line". (§9.8's case is weaker: its two lines do not converge on one claim.) | normal | checklist: Lineage | overstated lineage | §8.6 C3 L68 | "a further line, not shown independent of §1.14.1's (shared origin not excluded)"; for §9.7.6, "agreement with the brainstorm line", without "a second line". | lineage lines; no claim citers | lineage worded as not shown independent |
| A-12 | §9.9 L118; index L3; TODO T9-01 | "S0630 is beyond the reading position" and "others (S0630 among them) enter when read" are stale. S0630 was read in order at §8.166 (window C172, settled; C2, C3 hold its candidate table). T9-01 lists the §9.9.8 comparison as open for S0167 and S0357 only. | normal | coverage (pointers) | other (stale) | §8.166 L3, L52–53 | "S0630 read at §8.166 C2–C3; comparison with its list open (T9-01)". Add S0630 to T9-01's next action. | no claim citers | text matches reading position |
| A-13 | §9.1 L92 (carry item 8); §9.6 L75, L41, L127; §9.2 L34; map L141 | "Kernel candidate" has two senses, and neither is recorded. (1) §9.1 L92: a structure of the type, tested by Kernel′; defined there by display. (2) §9.6 L75: a capability that passes necessity and non-delegability (an "only if" test; "a plane is a kernel candidate", map F22). The index's forward terms (L38–43) record neither. | normal | carry item 8; checklist: Homonyms | other (homonym unrecorded) | as cited | Add to index L41: "kernel candidate (§9.1 C6, an instance of the type; §9.6.2, a capability necessary and not delegable)". | index only | entry added |
| A-14 | index L40; L38–43 | "K5 a stipulation, §9.6.4" points to the wrong place: K5 is at §9.7.4 L76, and §9.6.4 holds K1–K4. The forward terms also lack "EF" and "U5 (a)" (§9.5 L44), "A1 recognized" (§9.8 L46) and "P-loss" (§9.8 L118, which has no pointer). | normal | SEQ (index) | other | index L40; §9.7 L76 | Correct the pointer to §9.7.4. Add EF (§9.19), A1 recognized (§9.12), P-loss (with its home). | index only | |
| A-15 | §9.6 L188; map L432 | Option (C), "Holds if one application or several with no uniqueness", drops §9.6.4 step 1's premises: content-derived global identity (K2), and injectivity (S0353–S0377 A-16). Map L432 ("recording by set union… holds under F26(b) and F26(c)") also drops "unless K4" and K2. | normal | Part B | dropped qualifier | §9.6 L122, L126, L216 | Add "given an injective content-derived act identity (K2)" and, in the map, "unless K4". | restatements only | |
| A-16 | §9.4 C4 L54; CON-0269 | Source narrowed (a reconstruction miss). S0049 verified that the engine reads only transitions and grants today ("Verified against `workflow-state.php`… Inv I holds", S0049 L121). Its two latent channels are the Governance pen (a role practice, "by policy only", L126) and storage co-location (L127). The book says "the role co-location channel" (merging the two) and "neither is enforced", without the verified present holding. | normal | step 2 (source check) | home misapplied or source narrowed | S0049 L119–127 | "The input set holds in today's code (verified, S0049 L121) and is declared closed against change, not enforced; the two channels are the Governance pen (role practice) and storage co-location (placement)". | R3 CON-0269 (3 lines: §9.4 L51, register, index-type line): register meaning to align | |
| A-17 | register role column (W8) | (a) CON-0269 and CON-0270 are PROVISIONAL, reviewed now, and have no role. I propose application for CON-0269 (one engine's declared constraint, with a judgement on it) and supporting/example for CON-0270 (an instance of §2.8.3). (b) CON-0117 is tagged "record of the estate", but its meaning maps the record to §0.7 and §1.16.6 and derives a must-do. By the tie rule it should be split, record plus supporting/example, as CON-0105 is. (c) CON-0160 is tagged "core", but R3 finds no settled result citing it: only its own index row, section, register row and map line (explicit citations only). By the removal criterion that suggests supporting (lens). Medium confidence. | normal | role check (W8) | other (role tag) | criteria file §2; R3 outputs | as stated | R3 CON-0117 (8), CON-0160 (4), CON-0269/0270 (3 each) | tags set |
| A-18 | map L431 | "§1.14.1's CE is not yet a function for any θ" lacks the turn-4 restriction that §9.7.7 result 2 records (CE* on D for Θ_f is a function). The neighbouring lines carry their "since" notes. | normal | Part B (map) | other (stale) | §9.7 L131 | Add "restricted at turn 4: a function on D for Θ_f". | map only | |
| A-19 | §9.5 L51 | "kinds of nothing (E1–E10)" cites E9 and E10 without their status, candidate and provisional (CON-0082, CON-0083), which REVIEWER-NOTE 11 says must travel with them. | normal | checklist: carried qualifiers | dropped qualifier | §2.8 L261, L282 | "(E1–E8; E9, E10 candidates)". | one line | |

No perspective claim was found. The model checks in §9.1 C4/C6 and §9.7 L114 are offered with their scope ("one toy model", "illustrates"), not as proof.

## 2. Concept verdicts (30)

| CON | Verdict | Reason | Scope | Role |
|---|---|---|---|---|
| 0099 | VALIDATED (2nd) | Proof checked: every subset of a preserving set preserves, so ∅ is the unique minimal set | closed reading; Pres ∧ Min | core ✓ |
| 0105 | VALIDATED (2nd) | The {record} / {record, grant} counterexample is sound; S0039 L234, L275 checked | a non-implication | split ✓ |
| 0111 | VALIDATED (2nd) | S2834 L2128, L2132, L2154–2160 checked | a definitional non-identity | supporting/notation ✓ |
| 0115 | VALIDATED (2nd) | S0049 L76 and S0050 L86–88 checked | a reported design rule | record ✓ |
| 0117 | VALIDATED (2nd) | S0048 L51, L67 checked; the degenerate case is stated | record + mapping | wrong tag (A-17b) |
| 0167 | VALIDATED (2nd) | The Ded holds with its two limits (default content; functional selector) | read rules discharged by a total derivation | supporting/lens ✓ |
| 0169 | VALIDATED (2nd) | The split is stated as the book's own, and the sources' one root is kept (S0078 L63 checked; L266 and S0072 L32 not checked) | analytical | supporting/notation ✓ |
| 0177 | VALIDATED (2nd) | A conditional, near-definitional reduction whose premises are listed (F31 is to be added to the Lemma's statement, A-06) | CE* on D, Θ_f; cuts crossing no recorded loss that drops identities | core ✓ |
| 0138 | PROVISIONAL | Necessary as a role (definitional, given the act); as a function only as CE* (§9.13); the meaning is over-broad (A-01) | role; CE* on D | core ✓ |
| 0143 | PROVISIONAL | A coherent stipulation, not yet confirmed (§10.5 L226 "for the Principal to confirm") | stipulation | core ✓ |
| 0149 | PROVISIONAL | A Hyp with no independence model; deliverable 1 (ii) frames it by decision, which does not justify it | Hyp | core (cited by §8.166, §8.168) ✓ |
| 0160 | PROVISIONAL | A definitional reduction; the premises do not cover the formula (A-05) | conditional on (i)–(vi) and CE* | core doubtful (A-17c) |
| 0170 | PROVISIONAL (2nd, carry item 4) | Coherent for a fixed kernel. Its exclusion clause, "invariants that presuppose a placement" (L129), is undefined, and the register meaning omits it. Used nowhere after §9.6 (R3: 4 lines, all its own). Applied as a decider it would still depend on which capabilities are kernel. | a rival stipulation | supporting ✓ |
| 0171 | PROVISIONAL | The contract list predates F22 = (C + O). It lacks the owner-per-grant and use-chain clauses (§9.6 L217), and its sufficiency is not shown | delegated record | core ✓ |
| 0173 | PROVISIONAL | Its central step needs an unstated premise (A-01) | under K3, K5 and step 4's premise | core ✓ |
| 0182 | PROVISIONAL | The Ded holds as scoped ("this estate", §8.6 C3, single operator); the world-assumption classification rests on R7, which is a provisional Int | as scoped | core ✓ (cited by CON-0193) |
| 0183 | VALIDATED (2nd, carry item 4) | Results 3 and 5 are established prior work, applied correctly; the result 4 counterexample and result 7's choice are sound; premise of the type stated. Defects A-03 and A-04 are local and do not defeat it. | a form; closed reading; trace invariants only via (i)–(iii) | core ✓ |
| 0269 | PROVISIONAL | "Not enforced" omits the source's verified present holding (A-16) | one engine's declared constraint | none → application (A-17a) |
| 0270 | VALIDATED | A restricted Ded, true by construction: a two-valued rule cannot be correct on an undecidable c; a clause for "unknown" acts there | two-valued rules | none → supporting/example |
| INVALID: 0100, 0110, 0114, 0116, 0118, 0135, 0136, 0137, 0142, 0148, 0161 | checked as restated | Tags and "what does not hold" entries match the register. Exceptions: index L15 restates 0118's form (A-09) and index L17 keeps 0142's "execution delegable" (A-02). | — | blank, as for the other INVALID rows |

Cited but not homed here (use checked): CON-0057, 0059, 0081 (E1 vs E3 basis), 0102, 0108 and 0134/0141 are used correctly.

## 3. Coverage (pointers and TODO rows)

| Pointer / row | Status | Home |
|---|---|---|
| F26 "(b) at ties, §9.13 v8, L26" (§9.6, §9.7, §9.8) | correct | §9.13 L26 |
| §9.7.7 R2 → §9.13 L270 | correct | |
| §9.5 L44 → §9.19 L61, L394 (U5 (a) EF) | correct | |
| §9.1 L96 → §9.20 L98, §9.22 L58 | correct | |
| §9.8 L101, L123–124 → §9.22 L161 (deliverable 1 (ii)) | correct | |
| §9.4 L30 → §9.10 L44 | correct | |
| §9.3 L16 → §8.3 C3 (canon n = 0) | correct | S0041 L23 |
| §9.8 L104 → §8.17 C5, C9 | correct (basis act not on the record) | |
| §9.9 → §8.6 C3, §8.10 C7, C10 | correct | |
| §9.5 L15 → §8.12 C9 (S0102 L562), §8.10 C4 | correct | |
| §9.1 L141; §9.9 L118 → §8.24 C8, §8.83 C3, C5 | exist | |
| §9.7 L114 → E6 (§2.8.8 L258) | correct ("undecidable or unresolved"; time-out = E6 (b)) | |
| §9.9 L118, index L3 → S0630 | stale (A-12) | §8.166 |
| index L40 → §9.6.4 for K5 | wrong (A-14) | §9.7.4 |
| T9-01 | still open; S0630 missing from it (A-12) | |
| T9-02, T9-03, T9-04 | open or in progress, as their rows say | |
| T9-05, T9-06 | still open; consistent with §9.6–§9.9's "informal" notes and §9.6 L94 | |

Mechanical checks: 566 references resolved, 0 unresolved, 0 duplicates; no unresolved reference needed a reason.

## 4. Summary statements (09.SUMMARY L1–20)

| Line | Judgement |
|---|---|
| L3, L5 | restate |
| L8 | drops qualifiers: closed reading, CON-0100 INVALID, C6 provisional (A-10) |
| L10, L11, L13 | restate |
| L12 | restates; drops CON-0167's "the default has content" limit (minor) |
| L15 | restates (F22 = (C + O)) |
| L16 | adds and drops: "execution can be delegated" (A-02); result 4 without its premise (A-01) |
| L18 | drops "state", the evaluator and the conditions (A-07) |
| L19 | drops "in a source" (A-08) |

## 5. Qualifier check

- **Part A** (QUALIFIER-PART-A.txt, opened after my hand check). For my sections the tool lists only §9.03 ("Qualified claims: C5. Flags: 0."). There are no flags to dispose of.
- **Overlap:** none of my hand-found drops (A-01, A-07, A-08, A-09, A-10, A-15, A-19) was flagged by the tool.
- **Limit:** the tool did not treat the status labels in §9.1–§9.9 as qualifiers, and §9.6–§9.9 mostly have no "C"-numbered headers. Its coverage of these sections is therefore near zero, and the hand check stands alone.

**Part B (by hand). Outside = a finding.**

| Claim | Body sentence (quoted) | In / out |
|---|---|---|
| §9.1 C1 (Ded; closed reading) | "the existence question **for Pres ∧ Min** is trivially 'yes'… this does not settle existence as the direction poses it" | in |
| §9.1 C2 (proposal) | "∅ is not a kernel whenever some requirement in R is not met in the initial state" | in |
| §9.1 C3 | "*Scope:* the closed reading (C1)" | in (restatements out: A-10) |
| §9.1 C4 (one toy model) | "tests the **form**… not the **content**"; "Deliverable 5 stays open" | in |
| §9.1 C5 (Int) | "*the minimal kernel* is well posed only once A… is fixed" | in |
| §9.1 C6 | "C3 holds for state and transition invariants, closed reading"; "Condition (ii) is necessary" | first in; second **out** (A-04) |
| §9.2 C1, C2, C3 | "not counted as independent support"; "product-independent, not kernel"; "*Int*: reusability is… shown by a use" | in |
| §9.3 C1 (INVALID as stated) | "the count stays n = 0" | in |
| §9.3 C2 (Int) | "So the claim is an analogy only" | in |
| §9.3 C3, C4 | "undecided, not refuted"; "kept VALIDATED as a **definitional non-identity** only" | in |
| §9.3 C5 | "at most a lexical signal" | in |
| §9.4 C1 | "So the rule is not met by every total function" | in |
| §9.4 C2 | "Given the premise, the step to §1.16.7 is valid if…" | in |
| §9.4 C3 | "stated, not held (CON-0102)" | in |
| §9.4 C4 | "Both channels are declared closed; neither is enforced" | in as to the qualifier; source narrowed (A-16) |
| §9.4 C5, C6, C7 | "Whether… may be self-performed is open"; "termination is asserted, not shown"; "Which must-do it needs is open" | in |
| §9.5 C1 | "It is degenerate on its own" | in |
| §9.5 C2, C3 | "*Int:* an inherited path is a rule nobody adopted"; "not independent support" | in |
| §9.5 C4 | "Ded (restricted)… a two-valued rule…" | in (index L15 out: A-09) |
| §9.5 C5 | "The residue: whether INV-A3, if it were adopted…" | in |
| §9.6 Analysis 1 | "The necessity is **definitional**" | in |
| §9.6 Analysis 2 | "CR-a is delegable, given a content-derived global act identity" | in (L188 out: A-15) |
| §9.6 Analysis 3 result (Ded, given D1–D2) | "the failures as built do not, by themselves, decide placement" | in |
| §9.6.6a | "items 2–4 hold **only conditionally**" | in |
| §9.7 Analysis 1 | "So CE is necessary (Ded, given the act; definitional…)" | in |
| §9.7 Analysis 2 | "What is shown is narrower… each need a common, versioned value" | **out** (A-01) |
| §9.7 Analysis 3 (Ded) | "once CE is defined… provided that" | in |
| §9.7.6 | "The theorem gives sufficient conditions…" | in (heading lineage: A-11) |
| §9.8 Lemma D | "Its content is the list of premises" | in (F31 missing from the list: A-06) |
| §9.8 results 2–4 | "*This dependence holds by definition*"; "remains a *Hyp*" | in |
| §9.9 T1 | "A conditional reduction **by definition**" | in; formula/premise mismatch (A-05) |
| §9.9 L1–L5 | "*Ded, for non-determination*; *Hyp* as a law" | in |
| §9.9 T2 | "So in this estate occurrence rests on an assumption. ∎ *(Given §8.6 C3 and the single-operator setting.)*" | in |
| §9.9 M-T2 | "Whether any of them is a kernel primitive is **not shown**" | in |

Restatement lines checked by hand: index L3, L11–19, L38–43; THEORY-MAP L126, L137–139, L141, L145–146, L148–150, L153, L155, L158, L160–161, L180, L372, L378–379, L396, L418, L430–435; summary L1–19. The outside ones are A-01, A-02, A-07–A-10, A-15, A-18.

## 6. Checklist (REVIEWER-NOTE 11), per item

| Item | Result |
|---|---|
| Existing homes | §9.4 and §9.5 cite theirs; §9.1 L101 correction checked (no finding) |
| Divergence in method | none in scope |
| Carried qualifiers | A-19 (E10); "Kernel preserves", §8.189 C1 and CON-0080 are not cited |
| Homonyms | A-13 (kernel candidate); "unresolved" at §9.7 L114 = E6 (a), correct |
| Evidence classes | §9.3 C3's three outcomes, correct |
| Derivations | A-01, A-04, A-05, A-06; §9.7 step 5's "no least fixed point" is argued by oscillation, a sketch. Its conclusion holds by the incomparable fixed points (T, F) and (F, T) (my check, informal). Appendix item. |
| Source grade | no raise found (S2782 L923, S1609 L839–849 kept as "not proven") |
| Restatements | A-07–A-10, A-15, A-18 |
| What does not hold | §9.4.4, §9.5.4, §9.6.9, §9.7.9, §9.8.10, §9.9.11 follow from their claims |
| Lineage | A-11 |
| Standing | the Principal's acts (§9.6.6a, F22, F26, U5) are recorded acts; S0130's "adopted" carries "basis act not on the record" (§9.8 L104); no finding |
| Anchors | 75 line anchors checked in 18 sources (listed in §9), all matching, except that the S0049 L119–127 content is narrowed (A-16). Quote tool: 106 found, 0 not found. |

## 7. R2 (09.00–09.09, scoped)

| Candidate(s) | Judgement |
|---|---|
| Tier A, SE-3 (09.01 L156) | false positive: a journal volume label (IEEE TSE SE-3(2)) in an external reference |
| append-or-tombstone | homed at the §9.20 L98 / §9.22 L58 pointers |
| store-known | glossed at §9.18 L237 (index L42) |
| done-criteria | index L42, DC-n |
| mechanism-minimal | §9.1 C2 Minimal(M) |
| relocating, relocated | §9.6.2 relocation test |
| delegating, delegation | index L40, two senses |
| soundness | index L41 homonym |
| attestation family (unattested) | index L41 |
| faithful, unfaithful, unfaithfulness, faithfulness | T-b, §9.9 L29 |
| litmus | §9.2.2 |
| orchestrating | CR-w, §9.6 L52 |
| adjudication | §9.9 (vi); §6.5 C7 |
| headline | §1.14.1 L226, L230 |
| single-operator | §8.10 C7 |
| subdomain | §9.6 L154 |
| trust-weighted, truster | §9.9 L26, L61 |
| counter-model, single-write-path, concurrent-append, plane-ward, context-ward, declared-only, contract-time, question-specific, over-generate, whole-set, unpinned | self-glossing compounds, glossed in context |
| the other ~170 tier-D tokens (from "replaying, happening, obviou, rescoped, finer, wholly, violating, singular, assemble, biased, serialise, assesse…" to "…restate, replie, define, plain, reached, changed, once, rest, still, because, keep, agree") | ordinary English or stems; no definition needed; no defect |

No R2 finding.

## 8. Coverage of sections

| Read in full | Read in part |
|---|---|
| 09.00-index.md; 09.01–09.09; TODO.md; 09.SUMMARY L1–20 | only the lines listed in §9 from the other book files |

SEQ: the index and §9.1–§9.9 use later material only through explicit pointers. The gaps are A-13 and A-14. Within §9.8, M4 is used at L46 and defined at L92 (minor).

**Not checked:**
- the EXT-008 to EXT-014 brainstorm files (external, not opened);
- the anchors of S0091, S0113, S0071, S0072, S0129, S0916 (beyond those read), S0047, S0062, S0065, S0067, S0068, S0069, S0070, S0073, S0090, S0130, S0969, S1500, S1524 and S0042;
- the toy models (`kernel_model.py`, `kernel_type_model.py`, `ce_conformance_check.py`) were not re-run.

**Summary (≤15 lines).**
1. The theory in §9.1–§9.9 survives refutation within its scopes. No critical finding.
2. There are 2 high and 17 normal findings.
3. A-01: §9.7's result 4 is restated as shown, but its own step marks it a sketch under an unstated premise. Ch. 10 already qualifies it; the home section does not.
4. A-02: index row 9.7 keeps two forms that §9.7.9 refutes, and the summary repeats one of them.
5. Most normal findings are restatements (index, map, summary) dropping "closed reading", "state", "in a source" and the conditions.
6. One reconstruction miss (A-16): S0049's verified present holding of the input set was dropped, and its two channels were merged.
7. Carry item 4: CON-0170 PROVISIONAL; CON-0183 VALIDATED (form, closed reading) with two local corrections.
8. Carry item 8: "kernel candidate" has two unrecorded senses; neither is in the forward terms.
9. Stale: S0630 has been read at §8.166.
10. Role column: two rows are blank, one should be split, one "core" is doubtful.
11. Part A gave no flags here; the hand check is the only qualifier check of these sections.

**Process independence:** independence here is of process, not of person. I saw no other reader's report, and I opened no commission other than mine.

## 9. Files opened, commands and searches

**Reviewers' folder:**
- REVIEWER-NOTE.md, SCOPE.md, COMMISSION-A.md (Read, whole)
- QUALIFIER-PART-A.txt (`wc`, `head -30`, `grep` of headings and chapter_09 rows; after Part B)
- I also ran `ls` on the folder itself, which listed the other commission files by name. I opened none of them.

**Methodology:**
- `03-methodology/REVIEWER-INSTRUCTIONS.md` (whole)
- `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (whole; working lane; `test -f` also probed its absence in the copy)
- I did not open RULEBOOK-v1.6.md.

**Copy (`BOOK-UNDER-REVIEW/`):**
- `test -f` probes of candidate paths (no listing)
- Read whole: `06-theory/manuscript/chapter_09/09.00-index.md`, `09.01-kernel-scaffold.md`, `09.02-parts-and-whole.md`, `09.03-say-no-and-learn.md`, `09.04-invariants-that-cannot-fail.md`, `09.05-a-recorded-rule-must-reach-the-actor.md`, `09.06-boundary-test-authority-recording.md`, `09.07-boundary-test-the-evaluator.md`, `09.08-is-history-a-primitive.md`, `09.09-is-trust-a-primitive.md`, `TODO.md`
- `wc -l` of those files
- `06-theory/manuscript/SUMMARIES/09.SUMMARY.md` L1–20
- `06-theory/CONCEPT-REGISTER.tsv`: header and the rows of 30 + 7 concepts, by grep/awk
- `06-theory/THEORY-MAP.md`: grep for §9.1–§9.9 and the concept IDs; lines 141, 180–181, 396, 418, 428–435
- Ch. 9 lines by `sed`:
  - `09.13-the-evaluator.md` L26, L270
  - `09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md` L61, L394
  - `09.20-the-state-space.md` L65, L98
  - `09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md` L58, L161
  - `09.10-required-capabilities.md` L44
- Ch. 8 lines:
  - `08.03-does-it-govern.md` (grep of claim headings; L33–36)
  - `08.06-independence-of-a-check.md` (headings; L32–40, L55–73)
  - `08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md` (headings; L69–77, L99–110)
  - `08.10-what-adoption-establishes-and-how-authorship-is-shown.md` (headings; L44–48; grep in L88–92)
  - `08.12-provenance-settles-what-identity-could-not.md` (grep C9 and receipt)
  - `08.24-…provider-swap.md` (heading grep)
  - `08.83-…k1-k7.md` (heading grep)
  - `08.166-…independent-of.md` L1–6, L52–56
- `chapter_02/02.08-scope-silence-and-three-valued-applicability.md` (grep E6)
- `chapter_10/10.05-published-language.md` L225–226, L231, L246, L317–318
- `chapter_10/10.02-bounded-contexts.md` L88
- `tmp/tools/book_search.py` (L1–40)

**Lane tools (headers only):**
- `tmp/tools/inbound_citations.py` L1–40
- `tmp/tools/undefined_terms.py` (grep "help")
- `ls` of the five tools by name

**Corpus:**
- `CORPUS-ALLOWED.tsv`: header and the rows for the cited S-IDs and S0630, by awk/grep
- Numbered single lines (awk NR) from:

| Source | Lines |
|---|---|
| S0039 | L33, 210, 212, 234, 275, 326 |
| S0045 | L44–58, 64, 67, 69, 77 (plus grep) |
| S2834 | L1431, 1437, 2128, 2132, 2154, 2160 |
| S0041 | L23 |
| S0049 | L42, 45, 50, 54, 56, 76, 112, 118–128 |
| S0050 | L37, 86, 88, 98, 104–108, 120, 130, 132 |
| S0048 | L12, 51, 67 |
| S0234 | L20, 126, 228, 235, 264–266, 272, 282, 283 (plus grep) |
| S0078 | L63, 143, 206, 258, 294 |
| S0128 | L22, 45, 48, 49, 123, 171 |
| S1414 | L375, 463, 506, 508, 614, 616, 1162, 1165 |
| S2775 | L1121, 1149, 1602, 1603 |
| S0095 | L38, 141, 147, 149, 162, 218, 221 |
| S2782 | L947 |
| S1609 | L405, 415, 595 |
| S0913 | L197, 223, 732, 752, 781, 1399, 1421 |
| S0973 | L441, 1424, 1727, 1843, 1851 |
| S0167 | L1139 |

**Tools run (lane `tmp/tools`, cwd lane root, outputs in `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/A/`):**
- `register_home_check.py --root <copy>` → r1.txt (254 homes, 0 flags)
- `undefined_terms.py --help`. **Deviation:** this first call had no `--root`. By the tool's own code (K8) `--help` prints usage and runs nothing, but REVIEWER-NOTE item 4 counts it as a call on the working book.
- `undefined_terms.py --root <copy> --no-corpus --scope 09.00-09.09` → r2.txt
- `mechanical_checks.py --root <copy> --files <the ten files>` → mech.txt
- `corpus_quote_check.py <the ten files>` → quote.txt
- `inbound_citations.py --root <copy> "§9.1 C6" CON-0183 CON-0173 CON-0138 CON-0160 CON-0177 CON-0171 CON-0170 CON-0270 CON-0269 CON-0117` → r3.txt
- `inbound_citations.py --root <copy> CON-0149 CON-0182` → r3b.txt
- copy `book_search.py`:
  - "^# 8\.(3|03|6|06|8|08|10|12|17|24|83) "
  - "^# 2\.8 " "^# 8\.24 "
  - "E6\b.*(undecid|timeout|time.?out|unresolved)"
  - "S0630"
  - "CON-0143" "CON-0170" "kernel closure"
  - "\*\*headline\*\*|headline (value|answer)|the headline"
- greps/awks of my own scratch outputs

**Not reached:** no file in REVIEWER-NOTE item 5 (no working chapter files, map, register, outline or summaries; no 00-access; no git history; no `diff`/`cmp`). No sealed, hold-out or quarantine file, and no excluded or never-listed source.
