C164 W2 REVIEW REPORT

## Starting-context disclosure (D-T1)
- **Instruction files:** the global user CLAUDE.md and two project CLAUDE.md files (PublicDigit product, EP/EKS process, DDD layering, session rules). Not used.
- **Git status snapshot and recent commit subjects:** these name C164 notes and draft commits, D-470/D-471 and C162/C163. Not used. Commit IDs that I quote come from WINDOW-NOTES and STAGE-EVENTS, not from git.
- **Other injected text:** the agent role prompt, MCP server instructions, environment details and an attribution reminder. Not used.
- **The coordinator's step-2 message:** it pointed me to this brief and to my saved inventory. I re-read the inventory first; its sha256 `99a33f62…` matches SHA256-STEP1-W2.txt.
- **Draft content outside §8.158:** I read THEORY-MAP L332 and L334, and §8.159 and §8.160 (both drafts under W9). I used them only for R3 and as supporting evidence in W2-05, where I mark them as drafts.
- Independence here is process independence (same reviewer as step 1), not personal independence.

## Findings

| W2-nn | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| 01 | high | N | other (anchors) | 8.158.2, C1, C3, .5, .6 line references for S0609, S0610, S0612 | Every line number is off by a constant (table below). S0609 has 119 lines but L217 is cited; S0610 has 129, L346 cited; S0612 has 145, L285 cited. The quoted words are right: I found each one by fixed-string grep. The offsets equal the lengths of the preceding files in a concatenated read ([S0608,S0609,S0610], [S0611,S0612]). S0608 and S0611 lines are right. [I] Outside my share, the same pattern appears in W1's sources by arithmetic against the W10 counts: S0604 cited to L198 of 77 lines, S0606 to L143 of 90, S0607 to L230 of 87. I did not open those sources. The quote check cannot catch any of this, because the quotes are in house form. | Subtract the offsets: S0609 −98, S0610 −217, S0612 −140. Have W1 recheck S0604/S0606/S0607. | None outside §8.158; the reference table's ranges are correct. |
| 02 | high | R | home misapplied or source narrowed | C1 "S0608 on S0321": "holds for layer A only; layer B disputes it"; repeated in the header, .6 bullet 2, C3 ("S0321 B's refusal" as a rebuttal), index L173 and map L332 | S0321 L606–622 (read): layer B declines knowledge-base dependence *by default* because "entropy can change when the KnowledgeOS knowledge base changes" — the same consequence S0608 draws (L46–49). B renames the quantity "contextual interpretation uncertainty" and conditions it on a context C. §8.70 C2 (cited in the same bullet) says the coupling is "moved, not removed", and removed only if C excludes KnowledgeOS state; layer C allows "context changes" (S0321 L1251, at §8.70). So S0608's consequence (context-relative, no absolute weight) holds for B's H_I too. The bullet's conclusion contradicts its own preceding sentence, and .4 item 4 agrees with §8.70 C2, not with C1. Also, "interpretation probability is not confidence *agrees*" is unqualified, while the verdict says "in direction". | Replace with: "Knowledge-base dependence by default is layer A's; layer B declines it and conditions on a context C whose boundary is open (§8.70 C2), so S0608's context-relativity holds for B's quantity as well, and whether KnowledgeOS state lies in C is S0608's own open question (L93–94)." Narrow .6 bullet 2 to "that knowledge-base dependence *by default* is the file's position". In C3, drop S0321 from the "rebuttals". Carry "in direction" into the body. | index L173; THEORY-MAP L332; .4 item 4 (consistent) |
| 03 | high | R | home misapplied or source narrowed (unhomed not recorded) | C1 header and S0609 bullet: "History ≠ Provenance ≠ Audit Log already in the book (§9.15 L239)"; index and map | §9.15 L239 is a row of §9.15's *source table*: "S0361, S0627 \| history, provenance and audit log kept apart". It records that the same underlying file says so; it is not a distinction the book holds. The register has provenance (CON-0016; CON-0017 INVALID) and no audit-log concept. WINDOW-NOTES L42 says the lexical search found nothing. So the "home" is the book's record of the very file S0609 reads: circular. | State: "recorded as S0361's own position (§9.15 L239); no book distinction". Record it as an unhomed entry in Ch. 8 TODO.md (§2 step 1b), or homed as an open question beside the forward-only record and provenance (CON-0016). Correct WINDOW-NOTES "unhomed: none". | index L173; THEORY-MAP L332 |
| 04 | normal | R | home misapplied or source narrowed | C1: Adjudication ≠ Execution "is the book's gap between check and act, closed by one serialised step (§8.86 C4)" | §8.86 C4: (A)'s "MOVE OUT" split is what *opens* the gap; the book closes it by making check and append one step. §8.88 C4: in the book application and recording are one, and for most kinds it records first and evaluates afterwards. The book separates evaluating from recording (§8.86 C2 Int). | "Agreed in part: evaluation is kept apart from recording (§8.86 C2); a separate executor diverges where a check precedes the append (§8.86 C4; §8.88 C3–C4)." | index L173; map L332 |
| 05 | high | N | overstated lineage | C3 header, title, .1 item 1, map L332, .6 bullet 3: "voices of one conversation", so not "separate positions in tension" | (a) F007/F008: being in one file is shown. I verified that S0362 equals S0361 L1139–end with `cmp`. But (A) and (C) are different providers (§8.86 C1) and *disagree* (§8.86 C5, "two halves that disagree"). The opposition stands; only its independence is in question. (b) F009/F010: one conversation is Int. §8.88's lineage says "whether (A) answers S0363's prompt is not shown". §8.102 places S0392 between S0363 and S0364 "by content, against … filename order (22:50 vs 11:16)". §8.160 C1 (draft, map L334) reads the pair as "different questions … 'one prompt' not shown". S0364 (B) calls first-transition "a significant refinement of our previous model" (S0364 L617), so a position change is real. Neither S0610 nor S0612 claims that the pair are independent. The [Int] in the body ("What it changes") is missing from the header, title and map. | Header: "…two 'opposed directions' in one file and a 'position change' read as one conversation [Int]: disagreement and instability within one line (§8.86 C5; §8.87.3; §8.89–§8.90 lineage), not two lines of support". Delete .6 bullet 3, or restate it as "that they are two independent lines (not claimed by the sources)". Reconcile with §8.160 C1's "scope difference". | title; .1 item 1; map L332; §8.160 L34 (pointer; reassess) |
| 06 | normal | R | dropped qualifier | C1 "S0612 on S0364": "(A) answers that prompt (§8.88 lineage; §8.102 C2)" | Both homes give this as Int, by content, against the filename stamps (§8.102 lineage). | Add "[Int; against filename order]". | — |
| 07 | high | R | home misapplied or source narrowed (missed contradiction) | C1, title, index, map: S0612's "two causes of de-admission agreed in direction" | In the book an evidential change never de-admits. §1.6 L46 and §8.88 C1 name (A)'s evidence-triggered transitions in one machine as the defect. §8.88 C2 (i) reads INSUFFICIENT_EVIDENCE as an assessment that changes no standing (§9.18.6 (c2)). S0612's path ADMITTED → INSUFFICIENT_EVIDENCE (S0612 L91–92) is that defect. | "Keeping retraction and evidence invalidation apart: agreed in direction. The evidential de-admission diverges: an evidential change grades and does not de-admit (§8.88 C1, C2 (i))." | index L173; map L332 |
| 08 | normal | R | missed home | C1: the three-way confidence split "in direction with §8.68 C2's three uncertainties" | §8.68 C2's triad (semantic, representational and epistemic uncertainty) holds no Evidence and no "confidence". The book has no confidence concept (§8.87 C4), and its class and standing are not a degree of confidence (§8.70 C2 homonym note, consolidation S0503–S0527, H). The nearer home is the same file: §8.86 C5 ((A) L50, L317; the halves compatible on confidence). | Re-home to §8.86 C5 and §8.87 C4; keep §8.68 C2 "in direction", with the homonym note. | — |
| 09 | normal | R | missed home | C1 S0610 / C3 | The substance of the F007↔F008 opposition (evidence admission and justification sufficiency) is §8.86 C5, which C3 does not cite (it cites C1–C2). Also unmapped: S0610's JustificationPath ownership split ((C) L1165, §8.86 C5); contract-conformance MUST EXIST (§8.87.3, against S0363's verification "SUPPORTING"); Authority absent from the map (§8.155 C2; §8.31 C6, as for list B). | Add these mappings, one line each. | — |
| 10 | normal | R | missed home | C1 S0612 | Not mapped: the rival state set (home T0-07 and F6, per §8.88 C1, "further evidence on F6 and T0-07"; W10 lists both as "mapped if reached"); the pre-admission states (§8.86 C5 F-4; T9-12 (c)); "no longer part of KnowledgeOS (though its history remains)" (§8.88 C5: no counterpart; the parenthesis agrees). | Add to C1 and .4. | — |
| 11 | normal | R | missed home | C1 S0608 | S0608 L57–59: canonical-form (URDNA2015) equality is equality of a canonicalisation, not identity. This is §8.70 C2's own title point ("fingerprint equality is representation equality"; §8.53 C1; §8.56 C1). The measures sit at mechanism altitude with no kernel role (layer A "Do not design the kernel", §8.70). Both are omitted. | Add as "agreed (§8.70 C2)". | — |
| 12 | normal | R | dropped qualifier (home's) | C1 S0611 / C3 "rebuttal" | §8.87 C5: (B)'s removal test is "only its invariant half"; the refuse-all kernel passes it. §8.102 C2: a list of responsibilities alone does not show an owner too large. | "Disputed in its own file, by a test the book finds insufficient on its own (§8.87 C5)." | — |
| 13 | normal | N | other (re-read) | references "consulted earlier in a branch" | §10.1 L28 used S0612 L1–36 ("unsettled in the corpus itself (S0612)"). Rulebook §3 requires a re-read against the source, but §8.158 gives no result. [I] It holds (S0612 L24–40). | One line: "§10.1 L28's use of S0612 holds". | §10.1 L28 unaffected |
| 14 | normal | N | other (fidelity) | .6 bullet 1: "That S0362 has no counterpart and is unique" | S0610 L18 says no *md5-identical* counterpart in `kernel/`, which is true (I checked: the md5 sums differ). It marks the label's meaning as UNCERTAIN, and treats the content as unique as an operating choice. | "That S0362's content is unique, and that '-duplicate' names a counterpart outside the folder or is stale: it is S0361 L1139–1483." | — |
| 15 | normal | N | other (Ded premise) | C3 part copy [Ded] | "Equal hashes only if byte-identical" assumes no collision. md5 is not collision-resistant against an adversary; an accidental collision is negligible. The premise is unstated. | State the premise. | — |
| 16 | normal | N | other (role tag) | C3's [Ded] tagged supporting/viewpoint | "Viewpoint" means "a reading of a source that produced no new result" (role criteria L28). A general result about a hash test is not a reading of a source. | "Supporting (no sub-type fits)", listed for the criteria's next revision (Rulebook §4). | — |
| 17 | normal | N | other (extraction missing, §2 step 1a) | 8.158.2 on S0608–S0612 | Missing (each is in my inventory): S0611's INCLUDES/EXCLUDES table and its two risks, the projection exclusion, "nothing (or a rejection event)", and its invariant list. S0612's INSUFFICIENT_EVIDENCE state, its pre-admission states, the "history remains" tension, and claim validity kept apart from the authority's validity (L128–130). S0610's ownership split and open questions. S0609's "only the Knowledge Context" and the capability-enumeration critique turned on the project's own lists (L100–103). S0608's canonical form, the stack and "earliest document". The ⟦C⟧/⟦INFERENCE⟧ split is merged in the S0608 bullet. | Add, compactly. | — |
| 18 | normal | R | other | L3, L5, L33 (twice), L93: §8.157 cited "draft" | §8.157 is settled (v2). The citations hold: KCON-025 = §8.32 C5 (§8.157 L38); KCON-024 / list C → T0-03b (§8.157 L38, L55). | Cite as settled. | — |
| 19 | normal | R | other (X-2) | C163 X-2 rows W-09–W-17 | **Verified** against each cited home: §8.153 C1 L47, Ch. 0 TODO L28, §8.28 L84–86, §9.10 L114 (body L117: "an observation" is an evidence entry), §8.156 L64, §8.25 L91 (body: a synthesis's own additions are "a separate source"), S0202 L506. All phrases are correct, and each correction is the one its row records. **Wrong:** row W-09 says "[Int]" was carried, but §8.157 L38 carries "in direction" only. **Citation edits with no row:** W-11 (DOC-8 = S0165, §8.24 L9; list B = S0191, §8.28 L6), W-12 (index: KCON-001–005 via §8.153 C3), W-13 (§8.156 C1 → §8.06 C3; L30 read), W-16 (T8-05 item (1), S0160; R_K). All four are consistent in substance, so "24 rows" omits four items. Also editorial: §8.157 L39 has a sentence beginning in lowercase, "the book defines…". | Add "[Int]" at §8.157 L38, or correct the row; add the four rows as errata. | — |
| 20 | normal | N | other (administration) | W10 / STAGE-EVENTS / WINDOW-NOTES | Verified: 1,067 = the sum of the W10 counts; W1 436 + W2 631; the gate of 16/25 agrees with the brief's 23. W10 marks §8.157 "independent; input only", yet C1 relies on it (harmless: it held at settlement). Reading is logged as 48 s for 1,067 lines (23:18:55–23:19:43). [I] That is consistent with a batched, concatenated read, the likely cause of W2-01. | Annotate. | — |

**Line-offset table (W2-01):**
- **S0609:** L113–115 → 15–17; 134–135 → 36–37; 146–151 → 48–53; 161–166 → 63–68; 174 → 76; 180 → 81–82; 217 → 119; 144–151 → 46–53.
- **S0610:** L235 → 18; 242 → 25; 250–262 → 33–45; 268–274 → 51–57; 289–297 → 72–80; 299–301 → 82–84; 311–312 → 94–95; 329 → 112; 346 → 129.
- **S0612:** L156–157 → 16–17; 170 → 30; 175–177 → 35–37; 177 → 37; 186–196 → 46–56; 188–192 → 48–52; 194–196 → 54–56; 214–217 → 74–77; 223–229 → 83–89; 231–240 → 91–100; 238–240 → 98–100; 285 → 145.

**Counts:** 20 findings (high 5: W2-01, 02, 03, 05, 07; normal 15). R 12, N 8. Role-tag findings: 1 (W2-16).

**Source defects, listed separately (the theory does not rely on them; §8.158 records none):**
- S0610 L82 and L113: "four" new capabilities, where its own table (L76) shows five (Justification included).
- S0611 L18: 110950 is said to sit "between" 110248 and 110305 by timestamp; it is later than both.
- S0611 L115: "not independent" is inferred from date order alone.
- S0608 L48: "participant/context-relative", while L93 leaves open whose knowledge base it is.

## Concept verdicts (my share)

| Item | Verdict | Reason and scope |
|---|---|---|
| C1, S0608 bullet | INVALID as stated | "Layer A only" is contradicted by S0321 L606–622 and §8.70 C2 (W2-02). |
| C1, S0609 bullet | PROVISIONAL | The records are right. The H≠P≠AL home is circular (W2-03); A≠E holds in part (W2-04). |
| C1, S0610 bullet | VALIDATED as a record | Mappings are incomplete (W2-09). |
| C1, S0611 bullet | VALIDATED in direction | "Disputed" needs §8.87 C5's limit (W2-12). |
| C1, S0612 bullet | PROVISIONAL | The homonym is right. The two-causes verdict overstated (W2-07); the lineage Int is dropped (W2-06). |
| C3, five of six | VALIDATED for S0608–S0612 | Checked against the sources and homes. S0603 not checked (not on my access list). |
| C3, part-copy [Ded] | VALIDATED | With the no-collision premise added (W2-15). Facts verified by `cmp` and `md5sum`. |
| C3, "voices of one conversation, so not positions in tension" | INVALID as stated | W2-05. Within one file is shown for F007/F008; for F009/F010 it is Int only. |
| C3, the S0606 bullet | not assessed | S0605–S0607 are not on my access list. |
| .5 lines (mine) | VALIDATED as records | Anchors wrong (W2-01). S0611's seven acts also have a home at §8.87.3 L68. |
| .6 bullet 1 | PROVISIONAL | Narrowed (W2-14). |
| .6 bullet 2 | PROVISIONAL | Narrow it (W2-02). |
| .6 bullet 3 | INVALID | W2-05. |
| .6 bullet 4 | VALIDATED | One reply; "Admitted" carries three meanings (§8.88.3). |

## Qualifier check, Part B (hand check before the QC flags)
- **Index row L173:** the S0608 claim carries "only" (inside); the S0612 claim carries "in direction [Int]" (inside); the C3 summary carries no "voices" consequence (n/a).
- **Map L332:** "only" inside, and "in direction … [Int]" inside. "So 'opposed directions' and a 'position change' are voices of one conversation" has no [Int]: **outside** (W2-05). The same holds for the title and the C3 header.
- **C1 body (mine):**
  - "holds for layer A only" — inside, but wrong in substance (W2-02);
  - "interpretation probability … agrees" — **outside** the verdict's "in direction" (W2-02);
  - "two causes … agree in direction … [Int]" — inside;
  - "agreed in direction" — inside;
  - "agrees with the book in shape" — inside (the home's word).
- **C3 body:** "agree in direction … do not state it" and "Agreed in direction" — inside.
- **QC flags:** 0 is right mechanically. The tool reads header qualifiers only, so it cannot see the [Int] that is present in the body and missing from the header, title and map. The tool found none of my 2 hand-found drops.
- **R2 tier D (my share):** part-copied and whole-file are explained in C3; unable is ordinary; rebuttal is ordinary, but misapplied to S0321 B (W2-02).
- **Quote check:** 0 anchored quotes. I checked every house-form quote in my share by fixed-string grep in the sources: all present, anchors wrong per W2-01. S0321 L606–622, S0363 L1011/L1013, S0361 L14/L1183 and S0364 L617 also verified.

## Coverage against my inventory
- **Covered:** all S0610 items except ownership, the count and open questions; all S0611 items except table-carried content, invariants and defects; the S0612 core (reversal, WITHDRAWN, guard, three derivations).
- **Distorted:** the S0608 consequence (W2-02); the S0609 H≠P≠AL home (W2-03).
- **Missing:** W2-09, 10, 11, 17; the source defects above.
- **No new topic or fork.** Bearing on open items: T0-07/F6 are reached but not mapped (W2-10). T0-03b is consistent (.4). Nothing depends on or contradicts D-05 (P-field) in my share. T8-06 is W1's share.

## Summary
§8.158's central observation holds for S0608–S0612: Session 1 reads composite files as single documents, and a whole-file hash cannot find a part copy. I verified both against the sources. Its consequences are stated beyond the evidence:
- being one file or one conversation removes *independence*, not the *opposition* or the *position change*, which the book's own homes record (§8.86 C5; §8.87.3; S0364 L617);
- S0608 is narrowed against §8.70 C2;
- H≠P≠AL is "homed" only in a record of the same file;
- S0612's evidential de-admission is agreed where the book diverges.

Every line anchor into S0609, S0610 and S0612 is shifted by a concatenated read. C163's X-2 rows are correct in substance, but one row's qualifier is wrong and four citation edits have no row. **Largest risk:** the .6 refutation of the F007/F008 and F009/F010 tensions would enter the book as settled.

## Limits
- **Not opened:** S0603–S0607 (not on my access list), so C2, the S0603 part of C1 and the S0606 bullet of C3 were not assessed. S0205, S0581, S0187, S0191 and S0602 (allowed at named lines, not needed). v1.1 (not on the allowed list).
- **No tools rerun:** I made no scratch copy and ran no tool. R1, R2, Q, M and QC come from CHECK-REPORT (reported, not shown).
- **R3 was done by hand,** with fixed-string grep over THEORY-MAP, the Ch. 8 index, Ch. 8 TODO, §8.159, §8.160, BOOK-OUTLINE and THEMES. It did not cover the whole book.

## Files opened
- Review folder: BRIEF-W2-STEP2.md; STEP1-INVENTORY-W2.md; SHA256-STEP1-W2.txt; W10-DEPENDENCY.md; WINDOW-NOTES.md; CHECK-REPORT.md; STAGE-EVENTS.tsv.
- Methodology and records: REVIEWER-INSTRUCTIONS.md and RULEBOOK-v1.5.md (opened in step 1, not reopened); C163-S0602/SETTLEMENT.md; CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- Ch. 8: §8.158; 08.00-index.md; §8.86, §8.87, §8.88, §8.157 in full. Parts of §8.70 (L1–12 plus grep), §8.68 C2, §8.22 C1, §8.102 L1–8 and C2, §8.89 L3–6, §8.90 L3–6, §8.153 L47, §8.156 L64 (grep L30), §8.28 L84–86 (grep L6), §8.25 C7, §8.24 (grep).
- Ch. 8 TODO.md (grep); Ch. 0 TODO.md L28 (grep T0-07).
- Other chapters: §9.15 L230–245; §9.13 L27–31; §9.10 L114–122; §10.1 L26–29; §1.6 L44–47; the indices of Ch. 1, 9, 10 (grep); §8.159 and §8.160 (grep).
- 06-theory: THEORY-MAP.md (grep); CONCEPT-REGISTER.tsv (grep); BOOK-OUTLINE.md and SUMMARIES/THEMES.md (grep, no hits).
- Window sources: S0608 and S0611 (step 1; not reopened); S0609, S0610, S0612 (grep).
- Other sources: S0321 L1–16, L318–330, L596–626; S0361 L12–16, L1180–1185 and L1139–end via `cmp`; S0362 (`cmp`, `md5sum`); S0363 L238–248, L355–372, L996–1024; S0364 L1–8, L612–620; S0392 L1298–1304; S0202 L504–507.
- CORPUS-ALLOWED.tsv: one fixed-string grep per S-ID.

## Commands run
- `head`, `wc -l`, `cat` and `sha256sum` on the saved inventory and its hash file.
- `wc -l` on the allowed review files; `cat -n` on W10-DEPENDENCY.md, WINDOW-NOTES.md, STAGE-EVENTS.tsv, CHECK-REPORT.md and the C163 SETTLEMENT.md.
- `grep -noE` over the Ch. 8, 9, 10 and 1 indices for section filenames.
- `grep -nF` for the quoted phrases in S0609, S0610, S0612.
- `grep -F "<tab>Snnnn<tab>"` over CORPUS-ALLOWED.tsv, once for each of eleven S-IDs.
- `sed -n` and `awk` reads of the named lines and claims; `tail -n +1139 S0361 | cmp - S0362`; `md5sum S0361 S0362`.
- `grep` in CONCEPT-REGISTER.tsv (CON-0214, audit log, provenance), THEORY-MAP.md (8.158, D-05, R_K), Ch. 8 TODO.md (T8-05, T8-06, 8.158), Ch. 0 TODO.md (T0-07), §8.159, §8.160, BOOK-OUTLINE.md and THEMES.md.
- No git history, globs, recursive search, directory listing, scratch copy or tool run. Nothing was edited.
