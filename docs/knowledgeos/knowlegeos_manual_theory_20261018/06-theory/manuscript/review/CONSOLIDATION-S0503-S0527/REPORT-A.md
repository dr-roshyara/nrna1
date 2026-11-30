CONSOLIDATION S0503–S0527: REPORT A

**Starting-context disclosure (D-T1)**
- **Instruction files given to me:** the user's global CLAUDE.md (model IDs, SDK notes); the project CLAUDE.md and .claude/CLAUDE.md (PublicDigit overview, EP-01 planning, DDD rules, session-log and commit rules, the "end of commission" checklist); my agent definition (independent reviewer, read-only); and the dispatch message. **Not used for content.** The project rules about session logs, CONTEXT, plans and commits were not followed, because this commission is read-only and has its own binding rules.
- **Repository state shown to me:** git status on branch election-flow-updated (many modified and untracked files, including `docs/knowledgeos/knowlegeos_manual_theory_20261018/tmp/corpus-reading/START-TIMES.tsv`). Not used.
- **Recent commit subjects shown to me:** f81834beb, 4ae7c32ce, 15c0a171d, 5f5a01960, e86422094. Not used.
- **Other injected text:** MCP server instructions (claude.ai docs, meetings and data; easel), a commit-attribution reminder, and background-task notifications. Not used.

**Access deviations (all minor; none touched `00-access/`, sealed or hold-out files, or git history)**
1. My first command ran `ls -la` on the consolidation folder. It showed file names, including COMMISSION-B to H, C3 files and INTEGRATION-COMMISSION. I opened none of them.
2. I wrote a numbered copy of §9.7 to scratch, then deleted it unread. The commission allows no copies.
3. My first call of `undefined_terms.py --root <copy> --help` ran a full whole-book R2 with a corpus scan, because the tool ignores `--help`. Its output was not used. I tried to stop it and the classifier refused, so it finished on its own.
4. A process listing (`ps`) showed the command line of another session's R2 run. Not used.

---

## Summary
- **Overall:** §9.1–§9.12 are well anchored. 125 quotations were checked and none failed. About 120 source lines were spot-checked by hand, and all support the text. The deductions in C1, C3, C6 results 3–5, R1, R4 and B1–B3 hold.
- **The main risk is stale text against later decisions.** It is not invalid theory.
- **Two high findings:**
  - **A-01:** §9.10's call-identity lines are still read across states. The Principal decided on 2026-11-27 that call identity is per state. Only §9.22 records this, and §9.10 carries no note.
  - **A-02:** for CON-0114, CON-0116 and CON-0118, the register's meaning column states the **valid** restricted form, while the status is INVALID.
- **Normal findings:**
  - Q4's reference is still called "absent" in four places, although U2 (a) decided it.
  - "S0167 not yet read in order" appears in two sections.
  - §9.9 T1 names a truster x on the left of its formula but not on the right.
  - §9.4 C6 says termination follows from finiteness; it does not.
  - §9.8's primitive question is now framed by the deliverable 1 decision (ii), without a note.
  - §9.1 L96's append-only example is now append-or-tombstone (AoT).
  - §9.6.6a item 3 is stronger than §9.16 R4 v3.
  - "soundness" and "completeness" are used in two senses each.
  - "Minimum Viable Kit" is a mis-expansion; the source has "Minimum Viable KnowledgeOS".
  - TODO, index and change-log format and status problems.
- **No critical finding.**
- **Concept verdicts:** 31 rows; every INVALID row stays INVALID (each is a refuted reading). Three INVALID rows need their meaning column restated (A-02).

**Process independence:** I am independent in process only. No other reviewer's report was available to me. I share the model family of the lane.

---

## 1. Findings

| ID | Section | Finding | Severity | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|
| A-01 | §9.10 Q1 L36–37; Q2 L47; §9.10.6 L214 | "Two calls are the same iff (k,x,t,s,u) are equal" and "the same call gets the same answer, unless a recorded loss has since removed…" are cross-state statements. The Principal decided per state on 2026-11-27, so the append-only laws are axioms (A_T), not forced by Req. §9.10 gives no notice of this; only §9.22 L160 says "L37 is read per state". | high | §9.22 L18, L60, L118, L122, L156–160 | R3 note at L36–37, L47, L214: "per state (the Principal, 2026-11-27; §9.22 L160): each reference is met state by state; stability across states rests on A_T, not on Req." | §9.22 L18/60/118/122/156/160: unchanged (already per state). §9.20 L78; §8.67 L73; §8.138 L92; §8.66 L153: unchanged (they hold within one state). §8.128 L68 and §8.131 L132 use "same call" for reuse or repeatability across time: **change** (base it on A_T); out of scope, flagged | note placed; §8.128/§8.131 dispositioned |
| A-02 | register CON-0114, 0116, 0118 | The status is INVALID, but the meaning column states the valid core. 0114's meaning repeats CON-0167's; 0116's is "a declared, not enforced, constraint"; 0118's is §9.5 C4's restricted Ded. Read as written, these rows show no demonstrated defect (W11). | high | register L115, L117, L119; §9.4 L29–31, L76–77; §9.5 C4, L144 | Restate each meaning as "as stated (INVALID): …; restated form: …", as CON-0148 and CON-0161 do. Give the valid forms of 0116 and 0118 their own row or status. | 09.00 L14; §9.4 L29, 50, 76, 77; §9.5 L32, L57 (file lines); THEORY-MAP L327–328; BOOK-OUTLINE L172: unchanged. Register L115/117/119: change | rows restated |
| A-03 | §9.10 L75, L179, L273; §9.11 L51 (row 15); 09.00 L20 | Q4's reference definition is still called "absent", with the "obstacle until a grading rule exists" and "Q4 still absent" wording. U2 (a) (2026-11-01) made Q4's grade g1's class, and §9.10 L174's own note says "the condition is met". The index row still names Q1 and Q3 as obstacles; both were settled at turn 4. | normal | §9.10 L75 note, L174 note; §9.19 L394ff (U2) | Notes at each line: "g1's class (U2 (a)); the relation to §3.1 and §1.3 stays open (F13)". Restate the index row. | only the passages themselves | notes placed |
| A-04 | §9.1 L141, L148; §9.10 L291 | "S0167 … not yet read in order" contradicts 09.00 L3 and §9.10 L206, which say it was read at §8.24 C8. | normal | 09.00 L3; §9.10 L206 | Restate as "read in order, §8.24 C8; five verbs tested §9.10.5 R3". | none found | edited |
| A-05 | §9.9 T1 L44 (CON-0160) | Trust_x is on the left, but the right side f_u(outcomes of a, identity of a, c) does not depend on x. L4's models (L60) need a policy and adjudicated outcomes specific to A. As written, every truster gets the same value, so model (a) cannot be built. | normal | §9.9 L44 vs L60 | Write f_{x,u}(outcomes of a in d up to t adjudicated or accepted by x, identity status of a at t, c). | §9.10 L98, 115, 157; §9.13 L278: unchanged (derivability holds) | formula restated |
| A-06 | §9.4 C6 L63 | "Termination … follows only because records are finite" is wrong. A finite record can hold a cycle of standing claims (A's standing assessed by B, B's by A), and such a regress ends in neither disclosure nor a human act. The book's own WF reading treats self-support as F (§8.51 L42). | normal | S0050 L98 asserts termination; it does not show it | "…follows only if the chain of standing claims is acyclic (well-founded); in a finite record a chain either ends or cycles." | THEORY-MAP L158; §8.51 L42: unchanged (consistent) | edited |
| A-07 | §9.8 result 2 L99 ("For the Principal"), result 4 L101 (CON-0149), §9.8.9 L123–124; 09.00 L18 | The open choices (is verifiability part of "authority" in the primitive list; should "history" be replaced by "the record") are now framed by deliverable 1 decided (ii) on 2026-11-27: the primitives are the record's kinds and fields with A_T, and concepts are an index. No note says so. | normal | §9.22 L161 | R3 notes: "superseded in frame by deliverable 1 (ii) (§9.22 L161); the concept-level question is no longer the primitive test". | §9.8 L101 and register L150: change. THEORY-MAP L359: flag (out of scope) | notes placed |
| A-08 | §9.1 C6 L96 | The I_T example "append-only (the record at s is contained in the record at s′)" fails under tombstones, which change an earlier entry in place. The kernel's law is now AoT. §9.22 L58 cites L96 as A_T's source. | normal | §9.20 L98; §9.13.2; §9.23 L1, L15 | R3 note: "since the tombstone decision, append-or-tombstone (§9.20 L98, §9.22 L58, §9.23)". | 09.00 L31; §9.19 L164; §9.21 L51; §9.22 L4, L58; §9.23 L23; THEORY-MAP L504: unchanged (they cite origin or A_T) | note placed |
| A-09 | §9.6.6a item 3 L216 | "the kernel must provide the serialization point for that constraint" is stronger than the settled §9.16 R4 v3: "who provides it is not derived … a kernel candidate, not a kernel duty"; ownership by contract is a rival. It is also stronger than the A-01 correction at §9.1 L101. | normal | §9.16 L202, L211–212 | "…coordination is needed for that constraint; whether the kernel provides it is not derived (§9.16 R4 v3; F22 = (C + O))". | Hits citing §9.6.6a: §9.16 L68, L202 consistent. §9.7 L3, L50, L132; §5.7 L82; §6.6 L26, L47; §8.09 L16, L68 cite the K3/R_s act (from section titles; not read line by line): unchanged | edited |
| A-10 | §9.12 I10 L28 | "covers(B, x) — **undefined**" has no turn-4 note. I11 has one, and §9.10 L61 says both became inputs of CE*; §9.13 L98 defines covers as a given relation. | normal | §9.13 L98 | Add a note like I11's. | §8.112 L34: unchanged | note placed |
| A-11 | §9.6 L55; register CON-0138 | CE is defined as answering "standing"; the register term is "standing evaluator". §9.10 L31 and §9.12 L11 (from §1.14.1-12) separate current authority from standing. Two meanings are merged. | normal | §9.10 L31; §9.12 L11 | Gloss: "standing read as current authority (§9.10 Q1 naming)". | §9.6 L55 and register L139: change. §9.7 L24 unchanged. Register CON-0143 ("standing"): check | glossed |
| A-12 | register basis column | Four errors: (a) CON-0116's basis says "extension of Ch. 1 §1.17.4", which §9.4 L52 denies; (b) CON-0169 carries the refuted basis "Ded from the sources' I-4" (§9.6 L247); (c) CON-0138, 0183, 0188, 0189 and 0190 say "not yet reviewed", while the reviewed column lists CONS-S0201-S0225; (d) no Ch. 9 row lists CONS-S0353-S0377, although Ch. 9 rotated there (SCOPE §2.1). I cannot verify (d). | normal | register rows | Correct the basis cells; settle (d) from the S0353 settlement. | register only | cells corrected |
| A-13 | §9.7 L113–114; §9.8 H4, H5 | Homonyms. "soundness" and "completeness" mean an implementation's conformance to CE (§9.7) and the record–world relation (H4, H5); "completeness up to the cut" is a third sense. None of these is in the 09.00 glossary. | normal | — | Add them to the glossary at 09.00 L41. | none | glossary line |
| A-14 | §9.10 L199 | "the minimum viable kit" mis-expands MVK. S0039 L190 has "Minimum Viable KnowledgeOS", as §9.2 L12 does; S0025 gives no expansion. That the test was of the kit is the book's own reading (Int). | normal | S0039 L190 | "the MVK (Minimum Viable KnowledgeOS, S0039 L190), read by the book as the kit (Int)". | §8.01 L5 quotes "Minimum Viable Kit" in quotation marks: **change**; out of scope, flagged | edited |
| A-15 | §9.3 index row (09.00 L13) | "governance observed as preventive at the instrumentation level (n = 1…)" misstates §9.3 C1. n = 1 is the **generative** back-edge at instrumentation level (S0041 L23); at canon level n = 0. | normal | §9.3 L57; S0041 L23 | "preventive in S0045 Run 1; one generative back-edge since at instrumentation level (n = 1), none at canon level". | THEORY-MAP L321 and BOOK-OUTLINE L171: unchanged (correct) | row restated |
| A-16 | §9.11 R1 step 3 (ii) L77, §9.11.6 L125 | P-loss is presented as an added premise and as the book's own. It has since been derived from AoT with D's tombstone clause (§9.16 L353; §9.23 T3). F30's identity-dropping part stays open. | normal | §9.23 L34, L52 | R3 note. | register CON-0189, BOOK-OUTLINE L175: unchanged | note placed |
| A-17 | §9.8 references | S0130 L28–29 is cited at L104 but missing from the references table. The lines support the text. | normal | S0130 L28–29 | Add the row. | — | row added |
| A-18 | format and status | (a) TODO T9-22's Status column says "Open", but the row is closed (Question O (c), 2026-11-11); (b) T9-02's next action still names T9-22 as open; (c) T9-03 has a 10th cell; (d) §9.11 row 10a has a 7th cell; (e) 09.99 L99 is a blank line that splits the table, so rows L100–120 do not render; (f) 09.00 L42 "§1.14 C4" is the one unresolved reference (mechanical check): it points at §1.14.1 L175's ω row tag "(C4)", not at a claim; write "§1.14.1 L175 (ω)". | normal | the lines named | as stated | — | fixed |

**Out of scope, one line each:**
- §9.16 L57 calls §9.6's K1–K4 "research questions"; 09.00 L40 says K1 and K2 are assumptions.
- §8.01 L5: see A-14.
- §8.128 L68 and §8.131 L132: see A-01.

## 2. Concept verdicts (§9.1–§9.12)

| ID | Verdict | Proposed status, INVALID rows (W11) | Reason | Role (W8) |
|---|---|---|---|---|
| 0099 | VALIDATED (2nd) | — | Closed reading: preservation is closed under subsets and ∅ is minimal. Checked step by step. | core |
| 0105 | VALIDATED (2nd) | — | S0039 L234 verified; the non-implication follows from {record} vs {record, grant}. | supporting/example + record (split) |
| 0111 | VALIDATED (2nd) | — | A definitional non-identity; S2834 L2128–2160 verified; not independent support. | supporting/notation |
| 0115 | VALIDATED (2nd) | — | S0049 L76 and S0050 L86–90 verified; a reported design rule. | record of the estate |
| 0167 | VALIDATED (2nd) | — | Conditional Ded sound; the selector premise is stated. | supporting/lens |
| 0169 | VALIDATED (2nd) | — | The split is the book's choice; one root shown by S0078 L63, L266 and S0072 L32. Basis cell wrong (A-12). | supporting/notation |
| 0177 | VALIDATED (2nd) | — | Lemma D is a conditional, definitional reduction with its premises (including the no-identity-dropping cut). | core |
| 0117 | VALIDATED | — | S0048 L51, L67 verified; the pin-versus-live reading is supported. Scope: one incident, one line. | record of the estate |
| 0138 | PROVISIONAL | — | Its necessity is definitional (§9.6.3); the definition merges standing and current authority (A-11); superseded in practice by CE*. | core |
| 0143 | PROVISIONAL | — | A stipulation that the Principal has not confirmed. | core |
| 0149 | PROVISIONAL | — | Hyp; its frame has been changed by deliverable 1 (ii) (A-07). | core |
| 0160 | PROVISIONAL | — | Conditional reduction, but the truster index is missing (A-05). | core |
| 0170 | VALIDATED | — | Its stated properties (unsatisfiable for A1 as fact, circular for ARCH-INV-1) are Ded and hold. | supporting (rival stipulation) |
| 0171 | PROVISIONAL | — | Drawn from one application instance (D1); the contract was restated at §9.16 R4 (iii) and F22 (C+O). | core |
| 0173 | PROVISIONAL | — | Step 4's joint-parameter gap is recorded as a sketch (A-11 at S0353). | core |
| 0182 | PROVISIONAL | — | Point 2 holds given §8.6 C3; the occurrence classification rests on §9.16 R7 (provisional). | core |
| 0183 | VALIDATED | — | As a form: results 3–5 are Ded with established references, 4 and 6 are counterexamples, 7 and 8 are added. Limits AE, HP, W and E are stated at §9.11 R2. A-08 note needed. | core |
| 0188 | PROVISIONAL | — | A stipulation plus a conditional derivation; stale against later decisions (A-01, A-03). | core |
| 0189 | VALIDATED | — | R1 proof steps checked; R4's L counterexample is valid (m₁/m₂ loop); scope is the selected laws. A-16 note needed. | core |
| 0190 | VALIDATED | — | B1's R1/R2 counterexample checked; B2's R0 and B3's denial record are sound under the named premises. A-10 note needed. | core |
| 0100 | INVALID | **INVALID** | Demonstrated: the deleting-record and forge models satisfy P∧Req and break the tested laws. Its state-invariant results stand. | core |
| 0110 | INVALID | **INVALID** | Refuted reading: S0041 L23 records a generative back-edge, and S0045's own fourth mechanism is not preventive. | record of the estate |
| 0114 | INVALID | **INVALID** for "vacuous"; restate the meaning (A-02) | Demonstrated: the default "weakest" has content. | supporting/lens |
| 0116 | INVALID | **INVALID** for "closes two channels"; restate the meaning, and give the valid form a status | Demonstrated: S0049 L126 shows the role channel is a practice. | record of the estate |
| 0118 | INVALID | **INVALID** for "inert whatever r says"; restate the meaning | Demonstrated: a clause for the unknown case can act. | supporting/lens |
| 0135 | INVALID | **INVALID** | Demonstrated: S0078 L63 puts human-act registration in both parts. | supporting/notation |
| 0136 | INVALID | **INVALID** | Demonstrated: as the decider it is unsatisfiable or circular. | supporting |
| 0137 | INVALID | **INVALID** | Demonstrated: not sufficient (S0234 L282) and not necessary (set union). | core |
| 0142 | INVALID | **INVALID** | Not only unsupported: the necessity claim is refuted by a countermodel (identical pinned copies agree, §9.7 L86). | core |
| 0148 | INVALID | **INVALID** | Demonstrated by M1–M3 under the book's definitions. | core |
| 0161 | INVALID | **INVALID** | Demonstrated: integrity and authenticity reduce to anchors. | core |

## 3. Coverage

**Pointers out of §9.0–§9.12:**
- The mechanical check resolved 1,189 references; one was unresolved (A-18 f).
- Line-anchored pointers checked against the copy, all landing as described: §9.13 L26, 34, 98, 270; §9.16 L57, 79, 93, 319, 353, 456; §9.19 L50, 61, 394; §9.20 L98; §9.22 L58, 122, 160, 161; §9.23 L15, 34, 52; §9.18 L248–258.
- Stale content found at those targets: A-01, A-03, A-07, A-08, A-09, A-10, A-16.

**TODO rows:**

| Row(s) | Status | Note |
|---|---|---|
| T9-01 | open | The §9.9.8 comparison is still not done |
| T9-02 | open, partly resolved | Its T9-22 reference is stale (A-18 b) |
| T9-03 | open | Field minimality in progress; A_T's independence answered by §9.23 |
| T9-04, 05, 06, 07, 11, 13, 14, 15, 18, 21, 23, 24 | open | not resolved anywhere in the copy |
| T9-08 | open | owned by §9.17 |
| T9-09, 10, 12, 16, 17, 19, 20 | resolved | the decisions are applied in the copy |
| T9-16 and T9-20 | — | "act-kind field on grants" and the display fork have no row of their own |
| T9-22 | resolved | Status column stale (A-18 a) |
| T9-25 | still open | §9.18.7 L250 is not scoped; home §9.18 and §9.16 |

**09.99 rows:**
- L7–98 and L100–120 are historical records. Sampled rows (L81, L94, L100, L105, L112, L120) match the copy, apart from line drift (L94's "L253" is now L251).
- L110 ("D-05 awaits") is superseded by L111; L114 ("under check") by L115; L117 (draft) by L118–119.
- Format: A-18 e.

**Sections read in full:** 09.00, 09.01–09.12, TODO.md, 09.99. All read in full; nothing skimmed.

## 4. R2 (`--scope 09.00-09.12,09.99`; 284 in-scope candidates, every one judged)
- **SE-3 (tier A): false positive.** It is a journal volume in a citation (§9.1 L156).
- **Defined or glossed in the book; no defect:**
  - context-ward, plane-ward: the (C) and (P) options of §9.6.6;
  - orchestrating: CR-w;
  - replaying, unpinned, pins: §1.16.6;
  - single-write-path, unattested: the I-5 row;
  - consumed-act, consume: §9.1 L97;
  - contract-time: §9.7 L86;
  - relocating, relocated: the relocation test;
  - faithful, faithfully, faithfulness, unfaithful, unfaithfulness: T-b;
  - antitone: §9.1 L117;
  - hyperproperty, noninterference, liveness, recoverability, safety, fairness: §9.11 L18–25;
  - idempotently: §9.10 L109;
  - mechanism-minimal, derivable, granularity: §9.1 C2, C5;
  - truster: §9.9 L26 (but see A-05);
  - vacuity: F-vac;
  - forge: §9.1 L91;
  - litmus: §9.2 L11;
  - authenticity: §9.9 L68;
  - atomically: §1.16.1;
  - doubtful: §5.5 C3;
  - assembled, assembly: §0.7;
  - expiry, lapse, headline: §1.14.1;
  - usable, well-founded: §0.1, §1.17.2;
  - observable: §9.10.2;
  - covering: covers;
  - incomparable, ties, untrusted: F26;
  - replies: §9.1 L98;
  - delegation, delegating: glossary L40;
  - reliability, trustworthiness: §9.9 L27;
  - weakest: S0049 L45;
  - functional: §9.4 L34;
  - serialise: §1.16.7;
  - axiom, falsifier, regress, adjudication: method words or forks;
  - establishes: §9.4;
  - ending: §1.13;
  - value-returning, state-changing, branching-time, transaction, told: Ext with references;
  - declared-only, concurrent-append, seam, subdomain: source terms, glossed.
- **Issue:**
  - **soundness** (and "completeness"): homonyms (A-13).
  - **authorised**/**authorized**: spelling variants of one meaning. Normal; harmonise.
- **Ordinary words, no definition needed:** the rest, each judged:
  - counter-model, obvious, over-generate, question-specific, recursive, trust-weighted, whole-set, wholly, happening, rescoped, triple;
  - finer, singular, unended, violating, accordingly, biased, branching, characterise, decrease, discusses, overwriting, reflect, separation-of-duties, unreliable;
  - approach, assemble, contrary, formalised, assesses, expresses, illustrate, individually, trap, alike, compliant, concerned, consistently, despite, satisfying;
  - interest, presenting, refutable, bullet, breaking, knew, learned, presupposed, reconstruct, believed, crosses, network, discharged, disprove, returning, safely;
  - organisational, rebuilt, single-operator, became, deleting, giving, breaches, proper, rely, restriction, scheme, separating, span, stood, entitled, offer, precisely, recoverable;
  - argue, asserting, needing, substance, duties, feed, implicit, recognise, relating, restore, maintain, prepared, wider, fire, numbered, registering, able, absolute, disclose, documented, gets, hypothetical, import, population, truthful;
  - classifies, provided, receive, security, signal, tied, whom, grounded, determined, discharge, residue, really, lexical, posed, issued, computation, speak, express, timestamp, followed, making, along, query, combined, arrive, serve, free, estimate, exceed;
  - implement, satisfy, classified, empirical, incomplete, compared, disclosure, legitimate, look, refusing, available, supplies, warn, choose, queries, violate, series, exit, weak, enumeration, happened, select, unique, chosen, gloss, deduction, notation, organisation, trial, claimed;
  - adding, well, themselves, compute, restricted, satisfies, specification, returned, though, provide, reaches, occurred, settle, anything, matches, finite, everything, deterministic, otherwise, judgement, evaluated, refute, appear, material, plus, together, derive, placed, merged, asked, qualified, define, adopt, unless, beyond, reached, built, challenge;
  - beside, restate, until, exactly, place, plain, once, leave, changed, rest, because, still, keep, agree.

## 5. Other checks
- **R1:** 244 rows, 0 flags.
- **Quotation check:** 125 found, 0 not found.
- **Manual source checks against the allowed list:** S0039, S0041, S0042, S0045, S0047–S0051, S0053, S0062, S0067, S0071, S0072, S0078, S0091, S0095, S0113, S0128–S0130, S0234, S0534, S0913, S0916, S0943, S0969, S0973, S0990, S1414, S1609, S2775, S2782, S2834. All support the text, except A-14 (MVK) and A-06 (the reasoning step, not the source).

**Limits:**
- I did not run `ce_model` or `kernel_type_model.py`. Their results are reported, not shown.
- I did not read the 68 inbound claim-citations of §9.1 C6 one by one. A-08 only adds a note.
- The S0353 verdicts (A-12 d) cannot be verified with the files allowed to me.

## Files opened (all by full path)
- **Review folder:** CONSOLIDATION-S0503-S0527/COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md.
- **Instructions:** 03-methodology/REVIEWER-INSTRUCTIONS.md, WORKING-INSTRUCTIONS-IN-FORCE.md; review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- **Copy, read in full:** chapter_09/09.00–09.12, TODO.md, 09.99.
- **Copy, line reads:** 09.13 (L26, 34, 98, 270); 09.16 (L57, 79, 84, 93, 195–215, 319, 345–356, 456; grep R4a, P-loss); 09.18 L248–260; 09.19 (L50, 61, 394); 09.20 L98 and "same call" lines; 09.22 (grep; L18, 58, 60, 118, 122, 156–161); 09.23 (grep; L34, 52); chapter_01/01.14 (grep; L175, 206); chapter_08/08.01 L5; 08.51 L42; 08.66, 08.67, 08.128, 08.131, 08.138 ("same call" lines); 08.112 L34; THEORY-MAP L158; CONCEPT-REGISTER.tsv (header and 31 rows).
- **Corpus (allowed list only):** CORPUS-ALLOWED.tsv; S0039, S0025 (grep only), S0045, S0041, S0042, S2834, S0049, S0050, S0051, S0047, S0048, S0091, S0113, S0078, S0072, S0234, S0071, S0067, S0062, S0128, S0130, S0095, S0129, S0913, S0973, S1414, S2775, S0916, S0969, S0943, S0990, S1609, S2782, S0534, S0053, each at the cited lines.
- **Tool sources (headers only):** tmp/tools/undefined_terms.py, corpus_quote_check.py, inbound_citations.py.

## Commands and searches run
- `ls -la` of the consolidation folder (deviation 1).
- `test -f` probes of six paths in the copy.
- `wc -l` on A's files.
- `book_search.py` (copy) for: "--help", "whole-or-nothing", "K5", "same call", "§9.10 L37", "§9.9 T1", "minimum viable kit", "Q4 still absent", "§9.1 L96", "§9.6.6a", "§9.4 C6", "kernel must provide the serialization point", "§9.12 L28", "§9.1 L141".
- `register_home_check.py --root <copy>`.
- `undefined_terms.py --root <copy> --help` (deviation 3); then `--no-corpus --scope 09.00-09.12,09.99`.
- `mechanical_checks.py --root <copy> --files` (15 files).
- `corpus_quote_check.py` on the 15 files.
- `inbound_citations.py --root <copy>` for: §9.10 Q1, Q2, Q4, §9.9 T1, §9.4 C6, §9.1 C6, §9.3 C1, §9.8 Lemma D, CON-0114, 0116, 0118, 0138, 0149, 0160, 0169, 0189.
- `grep`/`sed` on the named files above.
- `ps` (deviation 4); one `kill` attempt (denied).
- `rm` of my own scratch copy (deviation 2).

**Scratch outputs:** /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons0503-a/r1.txt, r2.txt, r3.txt, mech.txt, quotes.txt, bs.txt.

No working chapter files, `00-access/`, `02-FILES.jsonl` (read only by the tool), or git history were opened.
