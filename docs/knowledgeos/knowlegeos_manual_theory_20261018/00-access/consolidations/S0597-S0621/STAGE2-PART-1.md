# Consolidation S0597–S0621, stage 2, Part 1: record of application (working book)

*2026-12-02. Base: HEAD `2397e47af`; settlement proposal `SETTLEMENT-PROPOSAL.md` (commit `d8ffe6716`), approved as proposed by the Principal with the Professor's recommendations on Q1–Q9. Applied to the working book only (`06-theory/…`), never to the frozen copy. Not committed. Edits made by Read/Edit, one site at a time; no scripted replacement on book text (one exception: see Deviation D-6, a whitespace repair of three register rows).*

## 1. Summary

- **Applied:** 55 Part 1 items (A 15 counting A-13a/b, B 23, G 8, H 7, plus the two concept-verdict records CV-A and CV-B). 37 working-book files changed.
- **Not applied (by disposition):** A-04, A-16, G-01, G-13, G-16, G-17, G-18, CV-INV (no change); G-15 (rejected).
- **Handed to Parts 2/3 (not mine; untouched):** G-03 (§8.160 L9–10), G-04 (§8.162 L10), G-05 (§8.158 title), G-11 (map 330). The guarded sites stay unchanged: §2.4 L53 (A-04), §8.158 L45 (G-01).
- **R3:** 26 targets run with `python3 -I tmp/tools/inbound_citations.py` before editing; 650 lines (claim 84, concept 75, section-only 491). Claim and concept lines: 22 corrected, 135 unaffected, 2 reassess (one handed to Part 2, one carried). Section-only lines: a class disposition (§3).
- **X-2:** 22 rows (§5), 22 consistent, 0 not consistent.
- **Deviations:** six (§4).

## 2. Applied corrections

Line numbers are those before the edit. "Inline" = the edit carries an inline consolidation note (Ch. 2–3: 02.99 and 03.99 are closed, so the note and this record are the log).

| ID | File:line | Applied (summary) | R3 (targets; lines and dispositions in §3) | Change-log row |
|---|---|---|---|---|
| A-01 | 02.00a L50; 02.10 L18 | machine-read norms "of RM-1's form"; whether any is a rule depends on a recorded adopting act (§2.10); §2.10: owned is not authorized (§2.2 L46), no adopting act recorded | §2.10 (section-only 20), §2.0 (10) | inline |
| A-02 | 02.08 L120; map L50 | an author's order at rest forbidden; precedence enacted by the competent authority on a recorded conflict is a resolution by act (§2.5) | section-only class | inline; map row in this record |
| A-03 | 02.03 L70 | class list restated against §9.14 R5 (c), v5 | section-only class | inline |
| A-05 | 02.04 L48 | heading "A candidate conflict … (S0025; RC-66, RC-66a)" | CON-0062 02.04:48 corrected | inline |
| A-06 | 02.05 L19 | S0021's "independently" quoted as its words; neither document read here, independence not shown | CON-0040 02.05:19 corrected | inline |
| A-07 | 02.09 L84 | not shown independent; presumption of shared lineage (S0021 2026-08-02, S0008 2026-08-03; S0008 L38 "the discovered layer"); old note kept | §3.9 C4 02.09:76 unaffected | inline |
| A-08 | 02.05 L28 | narrow/wider reading stated | section-only class | inline |
| A-09 | map L53–55 | Ded / SC-2 / E1–E7 and E8 (Hyp) labelled | section-only class | this record |
| A-10 | 02.SUMMARY L15, L21, L22, L27; header | four statements corrected; header "Checked at the consolidation S0597–S0621 (A)" | — | this record |
| A-11 | 02.00-index L24 | three forward uses added | §2.0 (10) | inline |
| A-12 | 02.04 L20, L32; 02.08 L189; 02.09 L12 | "as V3/SD records; the act is not seen"; RS marker | section-only class | inline (see D-2) |
| A-13a | 02 TODO SEQ-0001 | CON-0084 PROVISIONAL, status corrected | — | inline |
| A-13b | 02 TODO T2-04 | read at S0597–S0621 (A, B) with no finding; dimensions unvalidated | — | inline |
| A-14 | 02.00-index after the sources block | one line: RM, RS, SC, … AMS outside the allowed list (§2.0 L30, §2.10 L24 note it locally) | §2.0 (10) | inline |
| A-15 | 02.08 L234 | two conditions and the "all"-symbol limit | §2.8.4a (0) | inline |
| B-01 | 03.09 L83, L162; map L132; register CON-0095; 03.SUMMARY L20 | runs(runtime, artifact) in the run sense only; interim scope explicit knowledge; F11's act sense not decided | §3.9 C2, CON-0095: 4 corrected | inline; register history |
| B-02 + B-13 | 03.09 L104 (header), L111 | earlier home Ch. 2 §2.9 Connection 1, T2-05; S1052 for the instruction case and enforcement-point bullet; "Enforcement (blocking sense; …)" | CON-0092 03.09:104 corrected | inline (see D-3) |
| B-03 | map L26; register CON-0064 basis | impact questions: H (§3.8 C3), not shown; at most reachability over a union oriented by propagation | §3.8 C3, CON-0064: 2 corrected | register history |
| B-04 | 03.04 L5; map L22 | the deletion statement scoped (§3.8 C6) | §3.8 C6 03.04:5 corrected | inline |
| B-05 | 03.10 L106; map L130; 03.SUMMARY L21 | forest, not tree | §3.10 C6 map:130 corrected | inline |
| B-06 | 03.06 L24; 03.07 L48 | "only provisional here" | section-only class | inline |
| B-07 | 03.07 L15 | used so at Ch. 8 index L8 and map L115 | section-only class | inline |
| B-08 | 03.08 L113 | hosting [S0026 L74, the source's P-8] | section-only class | inline |
| B-09 | 03.09 L118, L148, L179; map L489 | S1052 L836 added | section-only class | inline |
| B-10 | 03.01 L113; 03.09 L94 | GKC attribution note | section-only class | inline |
| B-11 | 03.10 L42 | not shown independent | section-only class | inline |
| B-12 | 03.10 L143 | two premises made explicit | section-only class | inline |
| B-14 | 03.09 L80, L100 | "These five sources"; "can depend … (C-018), not only on" | section-only class | inline |
| B-15 | 03.00-index L35, L36; 03.SUMMARY L19 | four orders on S0026's listed edges; CON-0092 and CON-0093 validated, the rest provisional | §3.9 C4 03.00:36 unaffected (already) | inline |
| B-16 | 03.06 L110 | (Ch. 6 §6.1 C4) | section-only class | inline |
| B-17 | 03.01 L91 | see §9.20.7–§9.20.8; F37 neutral for F/Δ; DB-5 open | section-only class | inline |
| B-18 | 03 TODO T3-21 | resolved as to its criterion (§3.2, S0131–S0150 A-13; confirmed here); order dependence open at T3-21a | — | inline |
| B-19 | 03 TODO T3-04, 06, 07, 08, 11, 12, 16, 24 | status led "PROVISIONAL (was INVALID[, partly valid])" | — | inline |
| B-20 | 03.00-index L19–20; register CON-0011 role and history | re-tagged *supporting (notation)* (Q1) | CON-0011: 2 corrected | inline; register history |
| B-21 | 03.00-index L8 | §3.5 L46 and §3.8 C7 forward dependencies | section-only class | inline |
| B-22 | 03.06 L91 | "read up to S0021" | section-only class | inline |
| B-23 | 03.SUMMARY L14; header | subject mismatch only (§3.5's grading); header "Checked … (B); four statements corrected" | — | this record (see D-1) |
| CV-A | register, 9 Ch. 2 rows | `reviewed` + "consolidation S0597–S0621 (reviewer A)"; CON-0034 "(reviewers A and B)"; CON-0056, CON-0063 + "one reviewer; not re-adjudicated by the integration" with a history entry (Q2, carry item 4) | — | register |
| CV-B | register, 48 Ch. 3 rows | `reviewed` + "(reviewer B)"; 14 INVALID "(reviewer B; consistent as restated)"; CON-0047, CON-0064, CON-0092, CON-0093 as CV-A's VALIDATED (Q2); no status changed | — | register |
| G-02 | 01.03 L29 | an independence test, each varied with the other held fixed; the removal test decides necessity (RESEARCH-PURPOSE L50) | §1.3: claim 0, concept 0, section-only 49 | 01.99 row |
| G-06 | 08.158 L42 | "another level … (S0604's sense; not S0601's altitudes, §8.156 C2)" | §8.151 C1 08.158:42 corrected | 08.99 row (G) |
| G-07 | 08.158 L61 | the book's removal test is RESEARCH-PURPOSE test 1 (L50); (B)'s invariant-half version at §8.87 C5 | §8.158 C2 (section-only class) | 08.99 row (G) |
| G-08 | 08.159 L36; 08.161 L43; 08.154 L48 | count replaced by a list including §8.91 C6; whether §8.91 C6 is §8.148.2's second operation not decided | §8.154 C1, §8.151 C1/C2, §8.149 C3, §8.159 C2: 6 corrected | 08.99 row (G) (see D-4) |
| G-09 | 08.160 L29; idx 175; map 334 | "not traced by S0617" | §8.160 C1 (section-only class) | 08.99 row (G) (see D-5) |
| G-10 | map L265 | "[Int; the prompt not shown]" | — | 08.99 row (G) |
| G-12 | 08.157 L68 | ": not shown independent" | §8.157 C1: 3 unaffected | 08.99 row (G) |
| G-14 | 08.160 L12 | "one conversation [Int]" | §8.160 C1 (section-only class) | 08.99 row (G) |
| H-F1 | 08.154 L45 | grade with §8.94's scope; inline note | §8.154 C1: 12 lines, none restates the grade except 08.158:46 (Part 2's F6) | 08.99 row (H) |
| H-F2 | 08.151 L69 | agrees for what is stored, the magnitude a measure outside D (§8.149 C2) | §8.151 C2: 8 lines unaffected or corrected by G-08 | 08.99 row (H) |
| H-F3 | 08.151 L60 | §8.139 C1 and §8.138 C1 added beside §8.89 C4 | §8.151 C1 | 08.99 row (H) |
| H-F4 | 08.154 L41; 08.155 L49 | "a design candidate or a rival definition, none adopted" | §8.149 C3: 3 corrected, 08.150:52 carried | 08.99 row (H) |
| H-F5 | 08.151 L99 | a regime's method, outside D (§8.149 C2); D keeps no single score | §8.151 C1 | 08.99 row (H) |
| H-F6 | 08.SUMMARY L232 | "supersession required and not admitted" | map 329, idx 170 unaffected (§8.155's own claim) | 08.99 row (H) |
| H-F7 | 08.SUMMARY L227; map L315 | "second part (L702–1107)" | found by R3 at map L315, corrected | 08.99 row (H) |

**Records:** BOOK-OUTLINE L219 (the S0600 rotation row) updated with Ch. 2–3's outcome (A 16, B 23 and their dispositions; register; summaries; carry item 8), leaving Ch. 8 §8.156–§8.162 to the settlement's other parts. Carry item 8 (`review/CARRY-TO-S0597-S0621.md`) marked closed, as approved. 02.SUMMARY and 03.SUMMARY marked checked.

## 3. R3 output and dispositions

**Section-only lines (491), as a class:** each cites the target section only; a phrase search for each corrected clause (e.g. "removal test of grade", "three senses of the Zero", "never as a definition", "second half", "graded falsified", "union reachability", "not traced") found no restatement outside the lines below and the edited sites. Disposition: *unaffected* (section citation; no corrected clause restated). This is a class judgement, not 491 individual reads.

**Claim and concept lines (159), one by one:**

| Target | Kind | File:line | Text (start) | Disposition |
|---|---|---|---|---|
| §3.9 C2 | claim | chapter_01/01.01:32 | **The line is drawn four ways (three placements and §3.9 C2's convention; a contradiction  … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | claim | chapter_01/01.01:37 | - **Status:** recorded under F11, not settled. Ch. 3 §3.9 C2 draws the line by a further c … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | claim | chapter_03/03.04:7 | ## The split `[CON-0010 · provisional]` (Src) — **re-verdicted PROVISIONAL at the consolid … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | claim | THEORY-MAP.md:132 | \| F11 \| What "execute" means. **Open.** Trial T1 (§3.9) mapped the uses: two activities, * … | corrected (B-01: F11 row carries the run-sense scope) |
| §3.9 C2 | claim | THEORY-MAP.md:500 | - A capability is stipulated to be "that which executes" (SEQ-0012, **not reduced**: conso … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | concept | chapter_03/03.00:20 | - *supporting:* CON-0007 (§3.2); CON-0008 (§3.3, lens); CON-0033, CON-0260 (§3.5); CON-003 … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | concept | chapter_03/03.00:36 | \| 3.9 \| `03.09-what-executes.md` \| what "execute" means: two activities in two modes, and  … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | concept | chapter_03/TODO.md:44 | \| **T3-25** \| **CON-0091 runs(runtime, artifact): INVALID** \| refuted as stated \| §3.9; CO … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | concept | CONCEPT-REGISTER.tsv:92 | CON-0091	runs(runtime, artifact)	in the run sense execution is a relation between a runtim … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C2 | concept | CONCEPT-REGISTER.tsv:96 | CON-0095	a governed capability is not an artifact (convention)	proposed convention: runs(r … | corrected (B-01) |
| CON-0095 | concept | chapter_03/03.00:20 | - *supporting:* CON-0007 (§3.2); CON-0008 (§3.3, lens); CON-0033, CON-0260 (§3.5); CON-003 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0095 | concept | chapter_03/03.00:36 | \| 3.9 \| `03.09-what-executes.md` \| what "execute" means: two activities in two modes, and  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0095 | concept | chapter_03/03.04:7 | ## The split `[CON-0010 · provisional]` (Src) — **re-verdicted PROVISIONAL at the consolid … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0095 | concept | chapter_03/03.09:85 | **C2. A proposed convention: a runtime processes an artifact, and a governed capability is … | unaffected (the home; "scope: running only" already stated) |
| CON-0095 | concept | chapter_03/TODO.md:44 | \| **T3-25** \| **CON-0091 runs(runtime, artifact): INVALID** \| refuted as stated \| §3.9; CO … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0095 | concept | CONCEPT-REGISTER.tsv:92 | CON-0091	runs(runtime, artifact)	in the run sense execution is a relation between a runtim … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0095 | concept | CONCEPT-REGISTER.tsv:96 | CON-0095	a governed capability is not an artifact (convention)	proposed convention: runs(r … | corrected (B-01: meaning carries the scope) |
| CON-0095 | concept | THEORY-MAP.md:132 | \| F11 \| What "execute" means. **Open.** Trial T1 (§3.9) mapped the uses: two activities, * … | corrected (B-01) |
| §3.9 C4 | claim | chapter_02/02.09:76 | **What a DP-n is (S0008; revision RC-13; resolves T2-06).** The corpus's meaning ledger de … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | claim | chapter_02/02.10:42 | **Int (qualified after review C4 F-07; RC-60a):** the 41 enforced items are **tool permiss … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | claim | chapter_02/02.10:44 | **One measurement, counted once.** The table (deny × 19, ask × 22, 16 advisory) appears in … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | claim | chapter_02/TODO.md:28 | \| **T2-05** \| **"Advisory" vs "enforced"** \| inconsistent \| T2-04; Ch. 3 §3.1 L40, §3.9 C4 … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | claim | THEORY-MAP.md:487 | - **Enforcement point ≠ authority boundary** (S0043 L48 against S1052 L1133): a distinctio … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_03/03.00:22 | - **not tagged** (the reviewed evidence did not confirm a role): CON-0001, CON-0002, CON-0 … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_06/06.04:34 | - This is the same distinction as maturity ≠ enforcement (Ch. 2 §2.10, CON-0056) and runni … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_06/06.04:36 | - **Its own invariant I-3** is "One authoritative document per topic + context", called "O … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_06/06.04:59 | - This refines running ≠ enforcing (CON-0092): to enforce, a check must also have a decida … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_06/06.06:25 | \| Ch. 3 §3.9, running ≠ enforcing; executable ≠ executed (CON-0092, CON-0093) \| same famil … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_06/06.06:56 | **C4. Authorized, implemented, verified and completed are four states (Src; the family of  … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | chapter_08/08.03:30 | - **Ded:** a count of uses supports "it ran"; it does not support "it changed the result". … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | CONCEPT-REGISTER.tsv:93 | CON-0092	running a rule is not sufficient for enforcing it	enforcement = running + a block … | unaffected (as CON-0092 row) |
| §3.9 C4 | concept | CONCEPT-REGISTER.tsv:109 | CON-0108	enforceability requires a decidable verdict set	a check can block automatically w … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | CONCEPT-REGISTER.tsv:113 | CON-0112	the governs-claim splits into five parts	constrained · prevented (shown by cases) … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | THEORY-MAP.md:132 | \| F11 \| What "execute" means. **Open.** Trial T1 (§3.9) mapped the uses: two activities, * … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.9 C4 | concept | BOOK-OUTLINE.md:34 | \| Running ≠ enforcing; executable ≠ executed \| §3.9 (CON-0092, CON-0093) \| ✓ \| … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_02/02.10:44 | **One measurement, counted once.** The table (deny × 19, ask × 22, 16 advisory) appears in … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_03/03.00:22 | - **not tagged** (the reviewed evidence did not confirm a role): CON-0001, CON-0002, CON-0 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_03/03.09:104 | **C4. Running a rule is not sufficient for enforcing it (Src + Ded).** `[CON-0092 · valida … | corrected (B-02, B-13: header carries §2.9 Connection 1 and the blocking sense) |
| CON-0092 | concept | chapter_06/06.04:34 | - This is the same distinction as maturity ≠ enforcement (Ch. 2 §2.10, CON-0056) and runni … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_06/06.04:36 | - **Its own invariant I-3** is "One authoritative document per topic + context", called "O … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_06/06.04:59 | - This refines running ≠ enforcing (CON-0092): to enforce, a check must also have a decida … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_06/06.06:25 | \| Ch. 3 §3.9, running ≠ enforcing; executable ≠ executed (CON-0092, CON-0093) \| same famil … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_06/06.06:56 | **C4. Authorized, implemented, verified and completed are four states (Src; the family of  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | chapter_08/08.03:30 | - **Ded:** a count of uses supports "it ran"; it does not support "it changed the result". … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | CONCEPT-REGISTER.tsv:93 | CON-0092	running a rule is not sufficient for enforcing it	enforcement = running + a block … | unaffected (meaning already "running + a block"; reviewed/history entry added, Q2) |
| CON-0092 | concept | CONCEPT-REGISTER.tsv:109 | CON-0108	enforceability requires a decidable verdict set	a check can block automatically w … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | CONCEPT-REGISTER.tsv:113 | CON-0112	the governs-claim splits into five parts	constrained · prevented (shown by cases) … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | THEORY-MAP.md:132 | \| F11 \| What "execute" means. **Open.** Trial T1 (§3.9) mapped the uses: two activities, * … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0092 | concept | BOOK-OUTLINE.md:34 | \| Running ≠ enforcing; executable ≠ executed \| §3.9 (CON-0092, CON-0093) \| ✓ \| … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | claim | THEORY-MAP.md:24 | - **Relations per type, not one hierarchy** `[CON-0064 ✓, scoped]`: authority · production … | unaffected (already H) |
| §3.8 C3 | concept | chapter_03/03.00:20 | - *supporting:* CON-0007 (§3.2); CON-0008 (§3.3, lens); CON-0033, CON-0260 (§3.5); CON-003 … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | concept | chapter_06/06.04:46 | - **In the book's terms:** the platform is the source of **rules** for the product, while  … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | concept | chapter_09/09.19:194 | \| Relationships (citations) \| ✓ (CON-0064, scoped) \| read where CE* reads citations \| remo … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | concept | CONCEPT-REGISTER.tsv:65 | CON-0064	four relation orders (authority, production, realization, containment)	one order  … | corrected (B-03) |
| §3.8 C3 | concept | CONCEPT-REGISTER.tsv:105 | CON-0104	knowledge flow vs authority flow	rules flow platform → product; the criterion for … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | concept | THEORY-MAP.md:434 | - **"Authority" has at least six senses:** the authority field (§1.2); the provenance × st … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C3 | concept | BOOK-OUTLINE.md:15 | \| **Relationships** \| §3.6 relationships; §3.8 four orders \| ✓ (CON-0064, scoped; impact c … | unaffected (already "impact clause H") |
| CON-0064 | concept | chapter_03/03.00:20 | - *supporting:* CON-0007 (§3.2); CON-0008 (§3.3, lens); CON-0033, CON-0260 (§3.5); CON-003 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0064 | concept | chapter_03/03.08:52 | **C3. What combining the relations does (Ded; one clause H).** `[CON-0064 · validated]` (r … | unaffected (the home; "one clause H" already stated) |
| CON-0064 | concept | chapter_06/06.04:46 | - **In the book's terms:** the platform is the source of **rules** for the product, while  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0064 | concept | chapter_09/09.19:194 | \| Relationships (citations) \| ✓ (CON-0064, scoped) \| read where CE* reads citations \| remo … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0064 | concept | CONCEPT-REGISTER.tsv:65 | CON-0064	four relation orders (authority, production, realization, containment)	one order  … | corrected (B-03: basis's impact clause restated as H) |
| CON-0064 | concept | CONCEPT-REGISTER.tsv:105 | CON-0104	knowledge flow vs authority flow	rules flow platform → product; the criterion for … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0064 | concept | THEORY-MAP.md:24 | - **Relations per type, not one hierarchy** `[CON-0064 ✓, scoped]`: authority · production … | unaffected (already "the impact clause … is H (§3.8 C3)") |
| CON-0064 | concept | THEORY-MAP.md:434 | - **"Authority" has at least six senses:** the authority field (§1.2); the provenance × st … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0064 | concept | BOOK-OUTLINE.md:15 | \| **Relationships** \| §3.6 relationships; §3.8 four orders \| ✓ (CON-0064, scoped; impact c … | unaffected (already "impact clause H") |
| §3.8 C6 | claim | chapter_03/03.04:5 | A rule and the document that writes it down are two different things. Deleting the documen … | corrected (B-04) |
| §3.8 C6 | claim | chapter_03/03.04:7 | ## The split `[CON-0010 · provisional]` (Src) — **re-verdicted PROVISIONAL at the consolid … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.8 C6 | claim | CONCEPT-REGISTER.tsv:11 | CON-0010	engineering artifact (carrier)	an artifact CARRIES knowledge in a representation  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0062 | concept | chapter_02/02.00:26 | > **Roles (W8, tagged at the consolidation S0428–S0452; criteria: `review/CONSOLIDATION-S0 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0062 | concept | chapter_02/02.04:48 | **A conflict that is real: two closed vocabularies (S0025; revision RC-66).** The bootstra … | corrected (A-05: heading restated) |
| CON-0062 | concept | chapter_02/TODO.md:35 | \| **T2-12** \| **CON-0062 closed-vocabulary collision: INVALID (partly valid)** *(R3, conso … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0062 | concept | chapter_02/TODO.md:41 | \| **SEQ-0004** \| **Sequence gap (SQ-1): inconsistent order** \| inconsistent order \| Ch. 2  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0062 | concept | chapter_02/TODO.md:42 | \| **SEQ-0005** \| **Sequence gap (SQ-1): missing link** \| missing link \| Ch. 2 §2.4 RC-66 v … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0062 | concept | CONCEPT-REGISTER.tsv:63 | CON-0062	closed-vocabulary collision	two sets both declared closed, differing in membershi … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0040 | concept | chapter_02/02.00:26 | > **Roles (W8, tagged at the consolidation S0428–S0452; criteria: `review/CONSOLIDATION-S0 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0040 | concept | chapter_02/02.05:19 | **A constitutional override (S0021; revision RC-47).** The Relationship Ontology lists amo … | corrected (A-06: independence not shown) |
| CON-0040 | concept | chapter_02/TODO.md:31 | \| **T2-08** \| **CON-0040 "void-overriding" constitutional principle: INVALID (TODO — MEANI … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0040 | concept | CONCEPT-REGISTER.tsv:41 | CON-0040	constitutional principle is void-overriding (I-10)	"a lower artifact conflicting  … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0040 | concept | THEORY-MAP.md:59 | - **Constitutional override** `[CON-0040 ~]` (partly valid; PROVISIONAL since the consolid … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | chapter_03/03.00:19 | - *application:* CON-0011 (§3.3); CON-0041, CON-0042, CON-0057 (§3.6); CON-0043, CON-0044  … | corrected (B-20 per Q1: moved to *supporting (notation)*) |
| CON-0011 | concept | chapter_03/03.03:49 | ## The knowledge space `[CON-0011 · provisional]` (Src) … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | chapter_03/03.06:63 | 2. The table **permits** a space to contain other spaces [L91]; the same file says "contai … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | chapter_03/03.10:29 | \| **S1, container** \| a set of artifacts with a declared boundary, an owner and a governin … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | chapter_03/TODO.md:14 | \| **T3-04** \| **CON-0011 knowledge space: INVALID (partly valid)** *(R3, consolidation S04 … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | CONCEPT-REGISTER.tsv:12 | CON-0011	knowledge space (container)	"a set of artifacts with a declared boundary, an owne … | corrected (B-20: role column and history) |
| CON-0011 | concept | CONCEPT-REGISTER.tsv:43 | CON-0042	PKS (product knowledge space, container)	a product-scoped knowledge space that co … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | CONCEPT-REGISTER.tsv:97 | CON-0096	"three senses of ""knowledge space"""	S1 container (artifact set with declared bo … | unaffected (cites or tags the target; restates no corrected clause) |
| CON-0011 | concept | CONCEPT-REGISTER.tsv:98 | CON-0097	five criteria for one space being inside another	"five criteria for ""inside"" (m … | unaffected (cites or tags the target; restates no corrected clause) |
| §3.10 C6 | claim | THEORY-MAP.md:130 | \| F8 \| Knowledge spaces: nested or adjacent (H-3)? **Open, narrowed by review (T2, §3.10). … | corrected (B-05: forest, not tree) |
| §3.10 C7 | claim | chapter_03/03.05:46 | The design policy DP-2 of **CAP-002**, a capability that was **DEFERRED** [S0020 L100], de … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.00:173 | \| 8.158 \| `08.158-ten-kernel-review-findings-on-sources-the-book-read-composite-files-read … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.155:44 | - *Authority and atomicity* *(added at review, W2-15)*. Authority absent from B (S0593 L47 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.157:34 | - *Arrivals.* KCON-012's "4 independent arrivals" (L314; L146–148) are S0162, S0361, S0459 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.157:44 | - *Status.* "No row may reach FORMALLY_ACCEPTED here — only the formal architecture can pr … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.158:43 | - *Persistence of a position (S0605).* S0205 is an AI reply in one chat line (§8.32 lineag … | unaffected (persistence; the grade not restated); §8.158 is Part 2's |
| §8.154 C1 | claim | chapter_08/08.158:46 | - *S0603's temporal "fourth arrival"* (S0603 L114–115; S0607 L66–83). Its four items are:  … | reassess, handed to Part 2 (F6 = Part 2's; grade not restated here) |
| §8.154 C1 | claim | chapter_08/08.159:30 | - *Lineage* [Int]. "throughout this conversation" (L185) places the warning inside the Pha … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.159:36 | - *The Zero Lens step.* "Apply Zero Lens … Formalize the admission test" (L148; L219) name … | corrected (G-08) |
| §8.154 C1 | claim | chapter_08/08.160:38 | - *One lineage (S0618 Part 4), and further.* Three unargued exclusions from one prompt lin … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | chapter_08/08.161:43 | - *Whose draft.* The draft (A) reviews formalises a ten-part signature with K (L49–63): S0 … | corrected (G-08) |
| §8.154 C1 | claim | THEORY-MAP.md:332 | - **Window C164** (§8.158, settled): no new concept. Ten findings of the estate's kernel r … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.154 C1 | claim | THEORY-MAP.md:333 | - **Window C165** (§8.159, settled): no new concept. S0613, an adviser reply [Int] in the  … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.00:176 | \| 8.161 \| `08.161-a-phase-1-redefined-agreed-in-direction-a-removal-test-that-needs-its-re … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.153:48 | - *A relational core* [Int]. "sets + relations + temporal structure + logical constraints" … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.153:57 | - *Restated material, one line each* *(added at review, W-10)*. Epistemic transitions EXPA … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.153:84 | - S0581's rejections of the earlier synthesis's complete-metric-space Knowledge Space and  … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.154:48 | - *Further content, one line each* *(added at review, W-11)*. S0585's Zero Lens as a five- … | corrected (G-08; the measurement-gate clause "as §8.151 C2" unaffected) |
| §8.151 C2 | claim | chapter_08/08.159:28 | - *Measure theory's place.* "NOT the foundation of the core … YES a powerful external regi … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.161:34 | - *Out of the core.* Confidence and reliability as regime assessments (L162–252; L751–775) … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C2 | claim | chapter_08/08.161:39 | - *The invariants S1–S8* (L1429–1467). S1, "append-only/immutable" (L1435): append-only ag … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.00:171 | \| 8.156 \| `08.156-three-ways-independence-is-overstated-agreed-a-proposal-and-an-observati … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.152:54 | - *Further corrections, one line each* *(added at review, W-12)*. S0576's Ω_D and Ω_E (L12 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.152:65 | - *UNKNOWN.* Whether UNKNOWN is a state of an identified object or an absence (L279–284) m … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.152:76 | - S0575's projection by regime, Π^R = Projection_R(H, A, C, M_R) (L1023–1085), and S0576's … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.153:57 | - *Restated material, one line each* *(added at review, W-10)*. Epistemic transitions EXPA … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.153:58 | - *"Projection", another sense* *(added at review, W-08)*. S0581's "Knowledge Projection", … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.153:77 | - Nothing here depends on, or contradicts, item 3 (ii) or T9-26; D-05, T9-13 and T9-21 rec … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.154:48 | - *Further content, one line each* *(added at review, W-11)*. S0585's Zero Lens as a five- … | corrected (G-08; the homonym clause unaffected) |
| §8.151 C1 | claim | chapter_08/08.155:43 | - *The two kernel lists* *(restated at review, W2-05, W2-10)*. S0593's lists are S0187 and … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.156:44 | **C3. A type match before findings are intersected, contradicted or counted: agreed in dir … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.156:45 | - *The requirement.* S0600's type match before a cross-finding operation (L56, L66) agrees … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | chapter_08/08.158:42 | - *No measure (S0604).* [Ded] A count of hits that never charges a miss or an extra cannot … | corrected (G-06; the §8.151 C1 citation itself unaffected) |
| §8.151 C1 | claim | chapter_08/TODO.md:16 | \| **T8-06** \| **One rule for combining claims over a common subject?** \| open (question of … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.151 C1 | claim | THEORY-MAP.md:330 | - **Window C162** (§8.156, settled, W-01–W-15): no new concept. Five findings of the estat … | unaffected for §8.151 C1; the line is Part 2's (G-11, F1) |
| §8.149 C3 | claim | chapter_08/08.150:43 | - *The coverage gap and selection.* A gap against "the declared requirement" (S0568 L489)  … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.150:52 | - *The temptation map* *(restated at review, W-03)*. T-2, "Add an eighth epistemic state"  … | reassess, carried (out of scope; pointer for §8.150's rotation, proposal §4) |
| §8.149 C3 | claim | chapter_08/08.151:61 | - *Knowledge and KnowledgeOS.* The combined definition (L670, L847) is another rival defin … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.151:101 | - S0573's capacity vector (L1219–1226): input to the rival definitions of knowledge as cap … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.152:52 | - *Capacity.* "**Capacity does not equal knowledge.**" [S0576 L873] agrees with the line's … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.152:57 | - *No single definition.* "The corpus contains no single definition of Knowledge" (S0577 L … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.153:57 | - *Restated material, one line each* *(added at review, W-10)*. Epistemic transitions EXPA … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.153:67 | - *C-K1.* Understanding against relationship (S0580 L110–127) is another pair of rival def … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.154:41 | - *Status by act* *(restated at review, W-02)*. "Status advances only by a recorded act."  … | corrected (H-F4) |
| §8.149 C3 | claim | chapter_08/08.154:48 | - *Further content, one line each* *(added at review, W-11)*. S0585's Zero Lens as a five- … | corrected (G-08; "a rival (§8.149 C3)" consistent with H-F4) |
| §8.149 C3 | claim | chapter_08/08.155:49 | - *Vocabulary* *(restated at review, W1-08)*. Preserving the seven senses of "Rule" rather … | corrected (H-F4) |
| §8.149 C3 | claim | chapter_08/08.157:33 | - *KnowledgeProduct's origin* *(added at review, W-01)*. The ledger logs DOC-10, `20260819 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.149 C3 | claim | chapter_08/08.157:39 | - *C-K1 three-way and C-K2* are further rival definitions and two production chains (§8.14 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.155 C3 | claim | chapter_08/08.99:259 | \| 2026-12-01 \| consolidation S0571–S0596 (Ch. 8 lines outside the span): §8.112 L8, S0429' … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.155 C3 | claim | chapter_08/08.156:38 | - *The book's route.* D's own position separates two senses: decision-level determinism in … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.155 C3 | claim | chapter_08/08.156:41 | - *Two altitudes* (S0601; "altitude" in S0601's sense, whose altitudes carry S0600's quest … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.155 C3 | claim | chapter_08/08.157:38 | - *Determinism, the kernel category, the core* (KCON-015, KCON-019 to KCON-022, C-K3) are  … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.159 C2 | claim | chapter_08/08.00:176 | \| 8.161 \| `08.161-a-phase-1-redefined-agreed-in-direction-a-removal-test-that-needs-its-re … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.159 C2 | claim | chapter_08/08.99:265 | \| 2026-12-02 \| §8.161 settled (review C167, W1-01–W1-22, W2-01–W2-20; 7 high): title resta … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.159 C2 | claim | chapter_08/08.161:35 | - *knows, certification and factivity* [Ded]. knows "as a semantic relation" (L284) and Ce … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.159 C2 | claim | chapter_08/08.161:42 | **C2. (A)'s stronger Zero Lens and revised core: "a checklist rather than a discriminating … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.159 C2 | claim | chapter_08/08.161:43 | - *Whose draft.* The draft (A) reviews formalises a ten-part signature with K (L49–63): S0 … | corrected (G-08) |
| §8.159 C2 | claim | chapter_08/08.161:64 | - F13a: knows, Certifies_R and epistemic states without degrees (L239–316; L786) reach it  … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.158 C2 | claim | chapter_08/08.159:30 | - *Lineage* [Int]. "throughout this conversation" (L185) places the warning inside the Pha … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.158 C2 | claim | chapter_08/08.161:57 | - *Lineage* [Int]. Both replies belong to the Phase 2 measure-theory conversation. (A)'s s … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.158 C2 | claim | chapter_08/TODO.md:16 | \| **T8-06** \| **One rule for combining claims over a common subject?** \| open (question of … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.157 C1 | claim | chapter_08/08.158:33 | - *S0603 on S0205.* The method order and "do not choose a mathematical model yet" are §8.3 … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.157 C1 | claim | chapter_08/08.159:27 | - *The order.* "Building a beautiful mathematical structure that does not fit the phenomen … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.157 C1 | claim | THEORY-MAP.md:446 | - **What the kernel manages** (R_K): knowledge object, claim, organizational knowledge, kn … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.160 C1 | claim | chapter_00/TODO.md:32 | \| **T0-07** \| **The eight knowledge states (Candidate … Archived)** \| ambiguous \| T1-01, C … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.160 C1 | claim | chapter_08/08.158:52 | - *What it changes* [Int]. "Opposed directions, same week, unreconciled" (S0610 L112) sets … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.160 C1 | claim | chapter_08/08.162:31 | - *Same provenance.* The table's three files are S0367 (`113410`), S0365 (`112155`) and S0 … | unaffected (Part 3's section; the same-provenance reading does not restate C1's trace) |
| §8.160 C1 | claim | chapter_08/08.162:44 | - *Whose hedge.* S0621 and S1-F013 call (B) "the project's"; the book reads (B) as an advi … | unaffected (cites or tags the target; restates no corrected clause) |
| §8.160 C1 | claim | chapter_08/TODO.md:17 | \| **T8-07** \| **History ≠ Provenance ≠ Audit Log (unhomed)** \| unhomed (§2 step 1b) \| §8.1 … | unaffected (cites or tags the target; restates no corrected clause) |

## 4. Deviations

- **D-1 (B-23 header count).** The proposal's 03.SUMMARY header says "five statements corrected" for B-01, B-05, B-15, B-23; four lines were changed. Applied as "four statements corrected".
- **D-2 (A-12 at 02.08 L29).** L29 holds no ARB "refined" sentence (only L189 does). Applied at L189 only; L29 unchanged.
- **D-3 (B-13 with B-02).** Both edit the §3.9 C4 header (L104). Merged into one header edit; the inner note uses plain parentheses to avoid nested italics.
- **D-4 (G-08 at §8.154 L48).** The proposal's list names "S0585's five-way question (§8.154 C1)", but L48 is that question's own line. Applied as "one of several senses of the Zero Lens, among them §8.91 C6 (what is absent), §8.148.2's operations and the removal test of §8.153 C1 (whether … not decided)": the same list without the self-citation. If the Principal wants the proposal's wording verbatim, it is a one-line change.
- **D-5 (G-09, L33's closing verdict).** §8.160 L33 ends "*A record; the commission's source not traced.*" while its body traces it (S0365 L1777) and says S0617 does not. G-09 names L29, idx 175 and map 334 only; L33 was not changed (not in the approved item). Handed to Part 3 (§8.160's owner) as the same defect.
- **D-6 (register whitespace).** The Edit tool trims trailing whitespace from a replacement, which removed (i) the trailing tab of three rows whose last cell (role) is empty (CON-0056, CON-0092, CON-0093), (ii) one field-separating tab after `reviewed` in CON-0033, CON-0040, CON-0044, and (iii) a space at the edge of four cells (CON-0083 follow_up, CON-0090 and CON-0098 history, CON-0258 follow_up). Found by a cell-by-cell comparison with HEAD; (ii) and (iii) repaired by Edit; (i) by a guarded three-line script that appends only the tab (assertions on row ID, ending and field count). Final state: every row has 14 fields; every changed cell is HEAD's text plus an appended entry, except the four intended changes (CON-0011 role, CON-0064 basis, CON-0095 meaning, and the appended histories). A whitespace scan of every changed markdown line found no loss there.

## 5. X-2 rows (items that add or re-home a citation)

| Item | Cited home or source line | Phrase read | Verdict |
|---|---|---|---|
| A-01 | §2.2 L46; §2.10 L7–9 | "owned is not authorized"; no adopting act for machine checks | consistent |
| A-02 | §2.5 (02.05 L17) | precedence by a recorded act of the competent authority | consistent |
| A-03 | §9.14 L152–157 R5 (c), L170 (v5) | the class list of R5 (c) as v5 states it | consistent |
| A-06 | S0021 L114 | "`Round39-MC` and `Round47-00`, independently" | consistent (quoted as S0021's words; independence not shown) |
| A-07 | S0008 L38; S0021 L114 | "✅ KEEP — *the discovered layer*" | consistent (shared lineage presumed, not asserted as shown) |
| A-09 | 02.08 L29, L53, L189, L260 | the labels Ded / SC-2 / E1–E7, E8 Hyp at their homes | consistent |
| A-14 | §2.0 L30; §2.10 L24 | the local "outside the allowed list" notes | consistent |
| B-02 | §2.9 L30–34 (Connection 1); T2-05 | "an executable check need not block" | consistent |
| B-04 | §3.8 C6 | the deletion clause's scope | consistent |
| B-07 | Ch. 8 index L8; map L115 | the use cited | consistent |
| B-08 | S0026 L74 | "P-8 — the runtime HOSTS the work" | consistent |
| B-09 | S1052 L836, L844 | "The external system is authoritative for its actual runtime state."; "knows what repositories actually exist." | consistent |
| B-10 | §3.10 L28 | the GKC attribution | consistent |
| B-12 | §1.11; §6.1 | the two premises | consistent |
| B-16 | §6.1 C4 | the note "refuted as a necessary condition" (heading pointer carried, proposal §4) | consistent |
| B-17 | §9.20.7–§9.20.8 | F13, F37 neutral for F/Δ, DB-5 open | consistent |
| B-18 | §3.2 L9; T3-21a | the criterion; order dependence open | consistent |
| G-02 | RESEARCH-PURPOSE L50 | "This is the removal test … It decides necessity, not placement." | consistent |
| G-06 | §8.156 C2 L41 | "altitude" in S0601's sense, MECHANISM and PURPOSE | consistent |
| G-07 | RESEARCH-PURPOSE L50; §8.87 C5 L55 | "the removal test with only its invariant half" | consistent |
| G-08 | §8.91 C6 L86; §8.148.2; §8.153 C1 | "C6. The Zero lens: what is absent" | consistent (identity with §8.148.2's operation left undecided, as written) |
| H-F1–F5 | §8.94 L1; §8.149 C2 L41; §8.149 L51; §8.139 C1 L71; §8.138 C1 L73; §8.126 C1 L46 | "graded falsified, which within D holds for the derived part"; "agreed for what is stored … a divergence for where the class is computed"; "rival general definitions or design candidates"; "truth-status inside the kernel, a divergence"; "truth assessments … a producer's content"; "No single score" | consistent |

G-09, G-12, G-14 and H-F6, H-F7 add no citation (G-09's "by S0617" restates §8.160 L33's own trace, read: "S0617 does not trace"; H-F7's L702–1107 is §8.141 L33's, read).

## 6. Left for the other parts and the settlement record

- Parts 2/3: G-03, G-04, G-05, G-11 untouched; §8.158 L46 (F6, R3 line) and §8.160 L33's closing verdict (D-5). Part 3 edits idx 175 and map 334 after G-09: those lines now read "not traced by S0617".
- Carry list: §8.150 L52 "never as a definition" (H-F4's source phrase); the pointers of proposal §4; six single-reviewer VALIDATED concepts to carry item 4 (CON-0047, 0056, 0063, 0064, 0092, 0093). Carry item 8's text also named TODO rows T1-02–T1-54 and the summaries of Ch. 4–6, 9, 10; it is closed as approved, and those parts are not covered by H's reading: the Professor may wish to carry them.
