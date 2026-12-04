CONSOLIDATION S0685–S0723: REPORT E

**Starting-context disclosure (D-T1)**
- **Instruction files I was given:**
  - the user's global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (the PublicDigit platform);
  - `.claude/CLAUDE.md` (the EP-01 process, plans, session logs, the end-of-commission checklist).
  
  I did not use any of them. They govern engineering work, and I am a read-only reviewer: I wrote no plan, no session log and no commit.
- **Other text I was given:**
  - the git status, and recent commit subjects (the freeze of 00b11f64f; Part A ready). I did not use them and ran no git command.
  - the reviewer system prompt (fixed limits). I used it; it binds this report.
  - MCP server instructions (artifacts, docs, meetings). I did not use them.
  - the commit-attribution reminder. I did not use it.
  - the environment paths. I used them for paths only.
- **Process slip:** I called `tmp/tools/undefined_terms.py --help` once without `--root`. REVIEWER-NOTE item 4 counts that as a call on the working book. It printed only the tool's usage text, and nothing from it is used. Every call after it carried `--root <copy>`.

## 1. Assessment
- **Is it reliable?** Within their stated premises, the results of §9.19–§9.23 hold. I re-checked the proof tables of T1, T3, T4, T5, T7, T9 and T10, Th1–Th4, the stage induction of law 1, and the consequence of Question O (c). I found no invalid step.
- **Largest risk:** restatements that drop a premise the book itself calls "not shown". That premise is that some system meeting Req over D exists (L-mono, §9.22 L52). §9.23's independence results and A_T's placement rest on it. The index, the map, the summary and the register state those results without it.
- **Other drift:** stale text after later settlements: the TODO row T9-03, Th4's act-time scope, "minimal" used without "state".

## 2. Findings (ranked)

| ID | § | Finding | Sev | Found under | Class | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|---|---|
| E-01 | TODO T9-03 (L13, last cell) | The R3 note says "AoT, origin and the guard set independent". Origin's independence has been open since C-01 (S0503–S0527): §9.23 L46, L59, L62; T9-26. Stating origin as independent repeats CON-0277, which is INVALID as stated. Change-log L120 (C-01) does not list T9-03, so the note was missed. | high | coverage (TODO rows); restatements | other (stale text restating an INVALID form) | §9.23 L46 "open"; register rows L277–278 | "AoT (M-late; re-check under (b), T9-26) and the guard set (M-reuse) independent; origin's independence open under (b) (T9-26); the rest derived" | R3 on §9.23 (59 lines): nothing cites this note; RESEARCH-PURPOSE L46 is correct on origin | the note is restated |
| E-05 | §9.22 L14, L160; index L32; map L569; §9.23 L14, L59, L62; index L33; summary L39; map L570; CON-0276 meaning | L-mono's premise is dropped: "some Req-meeting system over D exists … not shown for KnowledgeOS" (§9.22 L52). Its "sketch" status is also dropped from the index and the map. §9.23's models meet Req only "by the book's monotonicity argument, with its premise … not shown" (§9.23 L41), yet "AoT/the guard set independent" and "laws 7, 8, 10a not forced" are restated unconditionally. Without the premise, Req is unsatisfiable and every law is forced vacuously. | high | Checklist (derivations); Part B | dropped qualifier | §9.22 L52; §9.23 L41 | Add "given a Req-meeting system over D (not shown)" to each restatement. The integration should judge whether the consequence at L160 is a [Ded] missing its premise under F4 (the book states the premise not shown, and A_T's placement and §9.23 depend on it) | CON-0276 (4 lines); §9.22 (73 lines) and §9.23 (59 lines): the Ch. 8 uses of A_T (§8.114–§8.146) cite placement, not independence; not read one by one | each restatement carries the premise |
| E-06 | register CON-0274 (L275) | The meaning says "for a fixed pool a minimal kernel exists (T1, T2)". T1 says a minimal kernel exists **iff** 𝒦 ≠ ∅ (§9.19 L238), and 𝒦 can be empty. Separately, the basis "only for toy pools" understates the results: T1, T3, T9 and T10 hold in general for finite pools (L317). | high | concept verdicts | dropped qualifier | §9.19 L238, L317 | "for a fixed pool a minimal kernel exists iff a kernel exists (T1); existence by one check under T2's hypotheses" | CON-0274: §9.19 L228 and register L275 only | the register is restated |
| E-02 | §9.20 L51; Th4 header L94 | "For roots and grants required by D only (M6)" is stale. A delegated grant's act time is read: basis(g₁, g₂) tests t_x against g₁'s window (§9.13 L122; §9.21.4 row 2). The R3 notes of §9.21.6 reached L48 and L106, not L51 or L94. | normal | step 3 (later results) | other (stale scope) | §9.13 L122; §9.21 L99 | "for roots and grants based on a root, by D only (M6); a delegated grant's act time is read (§9.21.4)" | §9.20's Th4 inbound lines (§8.91 L17, L54; §8.96 L18; §8.97 L19; §8.103 L16, L57; §8.104 L19, L55; §8.106 L121; §8.132 L72; §8.142 L85) stay true, because the correction strengthens "act time required" | the notes are placed |
| E-03 | index 09.00 L29 | "Uniqueness iff the kernels are closed under ∩ (T3)" drops "only if under H-down, H-mono" (D-07; §9.19 L29, L354). "Composites … break uniqueness" drops "under T5's conditions". | normal | Part B | dropped qualifier | §9.19 L29, L253–256 | as at L29 and L358 | none outside 09.00 | restated |
| E-04 | §9.19 L36, L356 | T4's premise "s₀ without kind i" is dropped. §8.189 L60 and L65 carry it. | normal | Part B | dropped qualifier | §9.19 L246, L293 | add "s₀ without kind i" | §8.189 L60, L65 are already correct | restated |
| E-07 | index L30 (R3 note), L31; §9.20 L121 | "Minimal for (Req's) core" is written without "state". D-05 (2026-11-28) separates state minimality (settled by Q-O (c)) from field minimality (P-field's test, in progress). The map (L568) and TODO T9-22 correctly say "minimal state". | normal | Checklist (homonyms) | dropped qualifier | §9.22 L161, L164 | "a minimal state for Req's core" | none further | restated |
| E-10 | §9.21 L125; TODO T9-04 L14 | "T10's condition holds and the minimal kernel is unique within that pool" omits T10's premise P(E). Without P(E), 𝒦 = ∅ and there is no minimal kernel. | normal | Checklist (derivations) | dropped qualifier | §9.19 L274, L313 | add "and P(E)" | none | restated |
| E-11 | §9.20 L89 | The quotation of §9.8 L69, "rests on CON-0134", truncates "in its restated form". CON-0134 as stated is INVALID. | normal | anchors and quotations | dropped qualifier | §9.08 L69; register L135 | quote the whole phrase | CON-0134 (32 lines) is unaffected | restated |
| E-12 | §9.20 L13, L90, L92 | Homonym: "standing" means CE*'s value at these lines, while §9.20.7 L136 marks "standing (Ch. 1 label 3)" as **Open** and current authority as Δ. The 09.00 glossary has no entry. Inbound (reader D's scope): §8.191 L39, L42, L46 read the organisation's adopted standing as "derived from the record (§9.20 Th3)". | normal | Checklist (homonyms) | other | §9.20 L136; §9.10 Q1 quoted there | "current authority (CE*'s value)" at L13, L90, L92; a glossary line | §8.191 L39, L42, L46 then need a note | restated |
| E-13 | §9.19 L71 | "How to establish a capability (S0164 D5 E1–E10)" is classed as "not addressed by Req; routed with T9-01" without the book's settled home of the same criteria. §8.23 C11 L117 homes S0164 L2235–2264 at §8.15 C4–C5 (CON-0217, CON-0224) and §8.17 C2, where a fork is held. S0117, the C-10 D5 proposal that S0164 reviews, is one line with it. CON-0153 (VALIDATED, capability existence vs category) also applies. The anchor is verified: E10 is at S0164 L2246, "C-10 ESTABLISHED" at L2264. | normal | Checklist (existing homes) | missed home | §8.23 L117; S0117 L97, L204–236 | cite §8.15 C4–C5 and §8.17 C2 and the fork | none | home cited |
| E-14 | summary L34 | Th1 is stated without "definitional" and without its scope. Th4's act-time scope is dropped. The outcome "partially resolved" is missing. | normal | K3; Part B | dropped qualifier | §9.20 L69, L84, L117 | as in index L30 | — | restated |
| E-15 | summary L45 | "The chain §9.21–§9.23 is complete" can be read as the derivation chain being complete. It is not: law 1 alone is derived end to end (§9.22 L169), origin is open (T9-26), D-05 is in progress, Question G is open (T9-27). | normal | K3; Checklist ("complete") | other (homonym) | §9.22 L169 | "the three commissioned turns are settled" | — | restated |
| E-16 | summary L41–45 | The "Open (Ch. 9 TODO)" list omits the open rows T9-01, T9-03–T9-08, T9-11, T9-13, T9-15, T9-18, T9-23 and T9-24. | normal | K3 | other (omission) | TODO | list them, or "selected" | — | restated |
| E-17 | summary L33 | T7 "covers the trivial cases" drops "only at s₀; the one-witness system is not excluded" (L264). "For a fixed pool" drops the cut and reading of Req (L238). "No minimal kernel of KnowledgeOS stated" (L35, L386) is missing. | normal | K3; Part B | dropped qualifier | §9.19 L238, L264 | add these | — | restated |
| E-18 | §9.23 L15, L59; index L33; map L570 | "Laws 6, 7, 8, 10a follow from AoT" drops law 8's "on the Int reading of 'silently'" (L49). In the index and map, "law 2 across steps from AoT without origin" drops "in record-label form" (L73, L80). | normal | Part B | dropped qualifier | §9.23 L49, L73, L80 | add both | §9.22 row 2's note is already correct | restated |
| E-19 | §9.23 L20–29; §9.20 L5; TODO T9-26 | Turn-local labels not in the 09.00 glossary: T1–T4 (against §9.19's T1–T10), L6/L7/L8/L10a (against line references), M1–M6 (against §9.8's M1–M3 at §9.22 L69, L165) | normal | Checklist (homonyms) | other (notation) | 09.00 L42 | glossary lines | — | added |
| E-20 | §9.19 L185, L192 | "The book's current status": Authority "✓ (CON-0016)", but the register says PROVISIONAL (both factors INVALID as stated). The row is copied from BOOK-OUTLINE L13. | normal | cited concepts | other (status) | register CON-0016 | "~ (CON-0016 provisional)" or "status there" | CON-0016 (23 lines); §9.22 L41 follows | restated |
| E-21 | §9.21 L111 | "Ded, the Professor, checked as the decision asks" offers the Professor's own check as meeting the Principal's stop condition: a perspective claim. My check: the Ded holds (under (c), any field difference is visible in Q2 at the first cut containing it, whatever the identity reading). The finding is the wording. | normal | perspective claim | other | §9.21 L111 | "Ded (the Professor's), for review" | none | relabelled |
| E-08 | §9.20 L15 | The pointer "§9.20 L106" should read §9.21 L106 (and §9.21.5 L111). | normal | coverage (pointers) | other | §9.21 L106 | fix | — | fixed |
| E-09 | §9.22 L117 | "Law 6's edit ban as used at L18 and L160": L18 does not use it; L158 and L160 do. | normal | coverage (pointers) | other | §9.22 L18, L158 | L158 and L160 | — | fixed |
| E-22 | TODO T9-02 L12; index L32 | Stale status. T9-02's status cell still says "minimality open (three output forms)" (settled since by Q-O (c) and D-05). Index 9.22 says "independence of A_T (open)", but §9.23 answered it in part (§9.22 L165's own note). | normal | coverage | other (stale) | §9.21.5; §9.23.4 | annotate both | — | annotated |

No finding is a reconstruction miss: §9.19–§9.23 are book-only turns, and no source was read for them.

## 3. Concept verdicts (second, independent)

| CON | Verdict | Reason | Scope | Role |
|---|---|---|---|---|
| 0274 | VALIDATED | The proof steps of T1, T3 (a)/(b), T4, T5, T7, T8, T9, T10 are sound. The register meaning needs restating (E-06). | finite pool; fixed (B, G, Req's cut); closed reading; EF; nothing about KnowledgeOS's pool | core: correct |
| 0275 | VALIDATED | Th1 is definitional. Th2 follows from Q2's output. Th3 is sound. Th4 holds, and more strongly (E-02). | Th1's premises; D; G-kind | core: correct |
| 0276 | PROVISIONAL (stays) | M-late is not re-checked under (b); origin is open; the results rest on L-mono's premise, which is not shown (E-05) | A_T over R | core: correct |
| 0277 | INVALID, checked as restated | The restated form is consistent across §9.23 L46, CON-0276, T9-26, map L570, index L33 and summary L39, except TODO T9-03 (E-01) | — | The role is empty. 25 of 69 INVALID rows are empty; the criteria do not say whether INVALID rows carry a role. Recorded, not a finding. |
| 0278 | VALIDATED | The stage induction terminates (§9.13 L170); the existential form follows; the universal form is refuted. The follow_up "T9-22" is unrelated to law 1 (appendix A4). | D, Θ_f, C1 = constitute | core: correct |

**Cited concepts, checked for use:**
- correct: 0003 and 0006 (invalid); 0064; 0141; 0171; 0173 and 0183 (stated as provisional);
- wrong: 0016 (E-20); 0134 (E-11).

## 4. Coverage

**Every TODO row, against the copy:**
- **Open:**
  - T9-01: S0357's capacities still "to record"; not checked in §8.83;
  - T9-02: E-22;
  - T9-03: E-01;
  - T9-04: E-10;
  - T9-05, T9-06, T9-07, T9-08, T9-11 (S0190 L93, L163–165 verified, in meaning), T9-13, T9-14, T9-15, T9-21, T9-23;
  - T9-18: B-07 repair pending (§9.16 L93 note);
  - T9-24: an open question, unhomed;
  - T9-26: still open.
- **Resolved:** T9-09, T9-10, T9-12, T9-16, T9-17, T9-19, T9-20 (the display fork open, with G7), T9-22 (closed by Q-O (c)), T9-25 (§9.18.7 not re-read; reader C).
- **Awaiting Human Decision:** T9-27, T9-28.
- **Unhomed and open:** T9-24, T9-26, T9-27, T9-28.

**Change log:**
- Rows L93–L123 (§9.19–§9.23) are consistent with their sections. Rows L113, L117, L119 and L120 match the current anchors; L120's omission of T9-03 explains E-01.
- Rows L7–L92 were read but not checked against §9.1–§9.18 (readers A–C).

**Pointers checked, and found correct:**
- §10.5 L246; §2.8 L114; RESEARCH-PURPOSE L46;
- §9.13 L34, 45, 52, 57, 60, 63, 69, 83, 87, 104, 109, 110, 118–123, 129, 135, 137–138, 170, 255;
- §9.10 L20, 34–37, 45–50, 60–62, 70, 105, 109–110, 115, 161, 186, 194, 201, 229;
- §9.16 L81, 93, 170, 183–184, 192, 346–353, 363, 383;
- §9.1 L11, 89–99, 116, 124; §9.8 L36–37, L69; §9.11 L33–34, 44, 48, 54, 77, 96;
- the internal §9.19–§9.23 line references.

Wrong pointers: E-08, E-09. Not checked: BOOK-OUTLINE L44 and L181; §1.3, §3.1, §1.14.1 L175, §1.16 L171, §5.6 L70, §6.5; THEORY-MAP L134, L136, L156.

**Corpus anchors checked:**
- S0896 L815 ("subject to authorization");
- S0164 L2221–2267;
- S0039 L210;
- S0190 L93 and L163–165.

All hold. The quotation tool found 1 quote and 0 not found.

## 5. Summary statements (09.SUMMARY L33–45)

| Line | Verdict |
|---|---|
| L33 | drops qualifiers (E-17) |
| L34 | drops qualifiers (E-14) |
| L36–37 | restate correctly |
| L38 | restates correctly |
| L39 | drops L41's premise (E-05) |
| L41–45 | adds "complete" (E-15); omits open rows (E-16) |

## 6. Qualifier check

**Part B (by hand, done first).** In each row the body is inside its qualifier unless the row says "outside".

| Claim (label) | Body sentence | Inside or outside; restatements checked |
|---|---|---|
| T1 (Ded) | "For fixed (B, G, Req) … exists iff 𝒦 ≠ ∅" | inside. L28 inside; index L29 / summary L33 outside on the cut (E-17); register outside (E-06) |
| T3 (Ded) | "(b) Under H-down and H-mono, the converse holds" | inside. L29, L354, summary L33, TODO T9-04 inside; index L29 outside (E-03) |
| T4 (Ded; s₀ …) | "Every M ∈ 𝒦 contains … a mechanism that appends kind i" | inside. L36 and L356 outside (E-04) |
| T5 (with conditions) | "both {c_E} and E are minimal" | inside. L31 and L358 inside; index L29 outside (E-03) |
| T7 (Ded) | "∅, refuse-all and noop each satisfy P and fail Req_O" | inside. Summary L33 outside (E-17) |
| T9 (ii) | "Under T3's hypotheses … unique iff ⋂𝒦 ∈ 𝒦" | The proof widens it beyond the stated hypothesis; correct, see appendix A3 |
| T10 (Ded) | "E is the unique minimal kernel" (H-down, P(E)) | inside. §9.21 L125 and T9-04 outside (E-10) |
| Task 1 (Ded from tables, Int) | "All six claims are answered in part" | inside; index L29 inside |
| E1, N1 (Ded/Int) | "Necessary for the T reading only"; "Delegable under that condition" | inside |
| Th1 (Ded; definitional) | "two states that are the same record give the same answer" | inside; L118 and index L30 inside; summary L34 outside (E-14) |
| Th2, Th3 (Ded) | "any sufficient state must determine … the sequence of entries" | inside |
| Th4 (Ded) | "Act time is required … by D only" | stale (E-02); index L30 and summary L34 drop the scope |
| §9.21 (1)–(4) | "G is fixed … only up to case-split regrouping"; "(2) … acts only" | inside; L12, index L31, map L568 inside |
| Q-O consequence (Ded) | "the record is a minimal state for Req's core over every field" | inside; index L30 and L31 drop "state" (E-07) |
| L-mono (Ded, sketch) | "Hence Req forces no law that excludes a step between valid states" + premise L52 | inside. L14, L160, index L32, map L569 outside (E-05) |
| Law 1 (Ded, definitional) | the statement (i)–(ii) | inside; index L32, map L569, summary L38 inside |
| §9.23 outcomes (model / Ded / Int) | "independent (model)"; "derived from law 7 (… Int …)" | inside under L41. L14, L15, L59, L62, index L33, map L570, summary L39 outside (E-05, E-18) |
| §9.23.5 items 1–2 (Ded sketch; Int step iv) | "origin's record half for acts follows from AoT"; "law 2 … follows" | inside; index L33 and map L570 drop "record-label form" (E-18) |

Lines checked by hand: index 09.00 L29–33; THEORY-MAP L568–570; summary L33–45; TODO L12–14, L32, L36–38; register L275–279.

**Part A (afterwards).** QUALIFIER-PART-A.txt has no flag in my sections: §9.19–§9.23 are absent, only §9.03 (0 flags) and §8.188–§8.194 appear. The tool reads only claims numbered "Cn", and these sections have none. So there is nothing to dispose of, and the tool flagged none of my hand-found drops (E-03, E-04, E-05, E-06, E-07, E-10, E-14, E-17, E-18).

## 7. Checklist (non-routine items)
- Existing homes: E-13.
- Divergence in method: none in these sections. They are the home that §8.188–§8.194 cite. §9.19.8 is used correctly at §8.188 L64–65 and §8.189 L38–65.
- Carried qualifiers: my sections cite none of E10, §8.189 C1, CON-0080 or "Kernel preserves; regimes reason".
- Homonyms: E-12, E-15, E-19.
- Derivations: E-05, E-10, A3.
- Restatements: E-03, E-04, E-07, E-14, E-17, E-18.
- Standing: the decisions quoted carry the dates of the decision record; E-21.
- Anchors and quotations: E-11; the corpus anchors hold.
- Lineage: S0164 and S0117 are one line (E-13).

## 8. R2 (undefined_terms, scope 09.19–09.23)
100 candidates, all tier D, tier A 0. I judged each one; none is a finding.
- **Defined or glossed in place:**
  - in §9.19: appender (L160), derivable (L173), countermodel (L205), granularity and coarse (L159–162), augmentation (L254), kernel-read (L399);
  - in §9.20 and §9.21: quotient (§9.20 L5, L104), unversioned (§9.20 L65), branche (F37, §9.20 L159), case-split and regrouping (§9.21 L42), snapshot, sequential, observable and unobservable (§9.21 L64–71), whole-entry (§9.21 L83–88), join (§9.21 L94);
  - in §9.22 and §9.23: degeneracy (§9.22 L67), axiom (§9.22 L69; homonym already noted there), universal (§9.22 L92), append-or-tombstone (§9.23 L8, L22);
  - elsewhere in the book: earlier-only (§9.13 L57), idempotent (§9.10 L109).
- **Undefined, but recoverable from use:** behaviour-relevant (K3, §9.22 L33; its meaning follows from L42).
- **Ordinary English or mathematical words:**
  - commonly, exhibited, falsifiable, grain, outline, remember, scanned, terminate, behave, inventing, forget, tried, expect, induction, formalise, remainder, credited, replacing, expose;
  - guarded, meeting, recognise, resume, adequate, bring, coincide, omitted, differing, unnamed, refine, based, keys, addendum, edited, applying, short;
  - separated, converse, addressed, judged, task, wait, routed, worked, returned, confirmed, onto, draw, heading, standard, longer, everything, together, smallest;
  - intersection, asked, derive, placed, exclude, started, necessity, something, said, maps, until, replie, plain, come, leave, changed, once, rest, still, keep.

**Other tools:**
- R1: 254 rows, 0 flags.
- mechanical_checks: 1063 references resolved, 0 unresolved, 0 duplicates. The 693 references in other forms were not checked by the tool; I checked some by hand (§4).

## 9. SEQ order, architecture view, coverage of sections
- **SEQ:** turn order holds. There are three forward uses, each with a pointer or a dated R3 note: H-down and H-mono at §9.19 L29 and L105; B-07 at §9.21 L17; AoT in §9.22 L58's notes.
- **Architecture:** the chain runs D's type → Req's references → A_T as premises → law 1 derived; the step laws are premises; independence is shown in part.
  - Unsupported foundation: the existence of a Req-meeting system over D (E-05).
  - Isolated from KnowledgeOS: T1–T10, because the pool is unfixed (Question G, T9-27).
  - No circularity found.
  - Possible further result (Int, for T9-26): §9.23.5 items 1–2 may leave origin no content over R beyond AoT(b).
- **Read in full:** §9.19, §9.20, §9.21, §9.22, §9.23, TODO.md, 09.99-change-log.md, the index rows L29–33 (and all of 09.00-index), summary L33–45.

## Summary
1. I found no invalid derivation in §9.19–§9.23. CON-0274, CON-0275 and CON-0278 are VALIDATED on a second verdict; CON-0276 stays PROVISIONAL; CON-0277's restated form is consistent everywhere except TODO T9-03.
2. Three high findings: TODO T9-03 restates origin as independent (E-01); L-mono's premise is dropped across §9.22 and §9.23 and their restatements (E-05); CON-0274's meaning claims existence where T1 gives "iff" (E-06).
3. Stale scope after later settlements: Th4's act time (E-02), "minimal" without "state" (E-07), the status of T9-02 and of index 9.22 (E-22).
4. Restatements drop qualifiers: T3's "only if" (E-03), T4's s₀ (E-04), T10's P(E) (E-10), law 8's Int and law 2's record-label form (E-18), and summary L33–34 (E-14, E-17).
5. One missed home: S0164's establishment criteria are already homed at §8.15 and §8.17 (E-13).
6. Homonyms: "standing" (E-12), "complete" (E-15), turn-local labels (E-19).
7. Part A had no flags in these sections; the hand check found 9 drops.

**Process independence:** I saw no other reviewer's report or settlement text. Independence here is process independence, on the same frozen copy.

## Appendix (lower priority)
- **A1.** §9.19 L174's "one direction" is true trivially: in a pool with no composite, every mechanism is underivable. §9.21 L117 and TODO T9-03 restate it as a result.
- **A2.** §9.20 L76 keeps "the two lines disagree: a book defect" after §9.10 L60's repair, which is noted in the same cell.
- **A3.** §9.19 T9 (ii) is stated "under T3's hypotheses", yet its proof drops them. "Premise not used: T10's H-down" sits under T9; T10's statement (L274) and L355 still list H-down.
- **A4.** CON-0278's follow_up points to T9-22 (closed, unrelated to law 1).
- **Out of scope, one line each:**
  - BOOK-OUTLINE L13: ✓ against CON-0016 PROVISIONAL;
  - RESEARCH-PURPOSE L46: "AoT … shown independent" lacks the M-late re-check (H item 10);
  - THEORY-MAP L571: "9 (§9.1–9.22)" omits §9.23;
  - §8.192 L31: "the book's state is the record, sufficient for Req's core (§9.20 Th1)" drops "definitionally, scoped";
  - §8.191 L39, L42, L46: E-12.
- **Limits:**
  - RULEBOOK-v1.6.md: not read (line count only); class codes taken from REVIEWER-NOTE item 12.
  - Change-log rows L7–L92: not checked against §9.1–§9.18.
  - The pointers listed as not checked in §4.
  - The Ch. 8 inbound lines: not read one by one.
  - The models (`req_a_model.py`, `t902_state_model.py`, `at_models.py`): not run.

## Files opened
**Lane, outside the copy:**
- `.../knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `.../review/CONSOLIDATION-S0685-S0723/` REVIEWER-NOTE.md, SCOPE.md, COMMISSION-E.md, QUALIFIER-PART-A.txt (head, grep, tail)
- `.../review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- `03-methodology/RULEBOOK-v1.6.md`: `wc` only, content not read

**Frozen copy (`.../BOOK-UNDER-REVIEW/06-theory/`):**
- Read in full: manuscript/chapter_09/09.00-index.md, 09.19, 09.20, 09.21, 09.22, 09.23 (full filenames above), TODO.md, 09.99-change-log.md; manuscript/SUMMARIES/09.SUMMARY.md.
- Ch. 9 lines only: 09.13, 09.10, 09.16, 09.01, 09.08, 09.11 (the lines named in §4).
- Ch. 8: 08.00-index.md L203–209; §8.188–§8.194, scanned for lines citing §9.19–§9.23; 08.15 L65; 08.17 L47; 08.23 L110–122; 08.114 and 08.139, scanned for "origin … independent".
- Elsewhere in the copy: THEORY-MAP.md (grep; L566–571); CONCEPT-REGISTER.tsv (rows for the concepts cited); RESEARCH-PURPOSE.md (L44–47); manuscript/BOOK-OUTLINE.md (grep).

**Corpus** (from CORPUS-ALLOWED.tsv, which I read):
- S0896 (L798–816), S0164 (L2221–2267), S0039 (grep), S0190 (L93, L163–165), S0117 (grep).

No item-5 file opened, no `00-access/`, no git.

## Commands and searches run (all read-only; outputs in /tmp/claude-1891886374/s/115116713397/scratchpad/readers/E/)
1. `wc -l` on the four binding files; `mkdir` of my scratch directory.
2. Read attempt on `BOOK-UNDER-REVIEW/chapter_09/09.00-index.md`: the path does not exist.
3. `wc -lc` on my eight files, RULEBOOK-v1.6.md and QUALIFIER-PART-A.txt.
4. `register_home_check.py --root <copy>` → r1.txt.
5. `undefined_terms.py --help` (without `--root`: the slip disclosed above).
6. `undefined_terms.py --root <copy> --no-corpus --scope 09.19-09.23` → r2.txt; awk and sed on the output.
7. `mechanical_checks.py --root <copy> --files` on my 7 files → mech.txt.
8. `corpus_quote_check.py` on the same 7 files → quote.txt.
9. THEORY-MAP: `ls` of three copy files; grep for §9.19–§9.23, AoT, Question O, Req/A, "T9-02 turn", "state space"; sed L566–571.
10. Ch. 8 index: sed L203–209 | grep for the filenames.
11. On §8.188–§8.194: a ugrep regex (failed, complexity limit), then a python regex scan for §9.1x and §9.2x.
12. On CONCEPT-REGISTER: head and grep for CON-0274–0278; an awk count of INVALID rows with an empty role; awk for the cited concepts and for CON-0134, CON-0016, CON-0153, CON-0199.
13. `wc` and read of ROLE-CLASSIFICATION-PROPOSAL.md.
14. BOOK-OUTLINE: `ls` at a wrong path (error), then `ls` and grep of the right path for CON-0016 and CON-0064.
15. CORPUS-ALLOWED.tsv: head, grep and awk for S0896, S0164, S0039, S0190, S0117.
16. On the sources: grep and awk on S0896, S0164, S0039, S0190; grep on S0117.
17. A python print of the named lines of 09.13, 09.10, 09.16, 09.01, 09.08, 09.11.
18. On QUALIFIER-PART-A.txt: head; grep for 09.x, chapter_09 and summary paths; grep "^## "; tail.
19. `inbound_citations.py --root <copy>` on:
    - "§9.20 Th4": refused;
    - "§9.19.6", "§9.19.8", "§9.20.4", "§9.20.3", "§9.20.1", "§9.21.5", "§9.22.3", "§9.23.3", "§9.23.4", "§9.23.5", "§9.23.2", "§9.22.5", "T9-03": refused;
    - CON-0274, CON-0275, CON-0276, CON-0278, CON-0134, CON-0016;
    - "§9.19", "§9.20", "§9.21", "§9.22", "§9.23".
    
    Then cat, cut and grep on the outputs.
20. A python scan for "origin … independent" in 08.114, RESEARCH-PURPOSE, TODO, THEORY-MAP and 08.139.
21. awk of RESEARCH-PURPOSE L44–47.
22. The copy's `book_search.py`: `--help`; then the patterns "versioned value of each is needed", "names two different things", "establish", "S0164" and "E1.E10".
23. awk of 08.15 L65, 08.17 L47 and 08.23 L110–122, with a grep for D5, E1, establish and S0117.
