CONSOLIDATION S0597–S0621: REPORT C

**Starting-context disclosure (D-T1)**

| Item given to me | Used? |
|---|---|
| The user's global CLAUDE.md (model IDs, SDK notes) | Not used. |
| The project CLAUDE.md (the voting-platform overview) | Not used. |
| The project .claude/CLAUDE.md (EP/EKS process, DDD rules, session, plan and commit rules) | Not used. The session, plan and commit obligations do not apply to a read-only reviewer. |
| The reviewer agent system prompt | Used for its access limits, read-only limits and report form. |
| The dispatch message | Used. It named my commission, the copy and the scratch directory. |
| The git status snapshot (branch election-flow-updated) | Not used. It names `00-access/consolidations/S0597-S0621/TIME-TABLE.tsv` as modified; I did not open it. |
| Recent commit subjects (access record entries, the S0597–S0621 preparation record, a decision record, the frozen copy) | Not used. |
| Commit-attribution reminder, hand-back reminder, MCP server instructions | Not used, apart from the hand-back reminder, which only says how to deliver this report. |

## Summary (15 lines)

1. All four sections, their index rows, the change-log rows, T8-06, T8-07 and THEORY-MAP L330–333 were read in full. The sources were checked line by line where the sections cite them.
2. **One high finding (F1).** §8.156 says S0202 puts "deterministic assurance" inside its trustworthy core (L624). This is in the title, .1, C2 (twice), the index row and the map line. In fact L624 is a row of S0202's §27 "Evidence Matrix". S0202's own core lists (§25 at L510–589; L948–957; L1049; L1561) do not include it. The verdict against S0601 still holds on L37 and L443–452.
3. **Stale text.**
   - §8.158 still calls §8.160 a draft whose C1 is "to be reconciled at C166's settlement" (L3, L52, L100). §8.160 is settled, and the scope-difference reading is in its C2.
   - §8.156 C3 still says S0607 is "not yet read".
4. **Three dropped qualifiers, found by hand. Part A did not flag any of them.**
   - §8.154 C1's [Int] on "one adviser voice" is dropped in §8.158 C2's header and body, the index row and the map line.
   - §8.158 C2's "the bound LR ≤ 1" rests on an unargued premise, and the restatements drop that condition. The same paragraph also misdefines "likelihood".
   - T8-06 states K5's [Int] reading as a requirement of the book.
5. **Missed or misapplied homes.**
   - §8.157 C1's "claim sense with no counterpart in D" misses §8.91 C6.
   - "The book has provenance (CON-0016)" (§8.158 C1 and .4, and T8-07) cites the authority pair. The register's provenance concept is CON-0017, INVALID as stated.
6. **Lineage.** §8.159 C1 places S0585 "in the same conversation", which is beyond §8.154's "a later save or a parallel critique".
7. **Coverage** is good. One relationship is missing: S0600 and S0601 each answer a "Commissioned question" (L11). The book applies framing inheritance to S0202 but never to the window's own commissioned findings.
8. **Part A, the qualifier tool:** 33 flags. 0 confirmed, 29 false alarms, and 4 not disposed because they fall on SUMMARIES lines I may not open.
9. **R1:** 0 flags. **Mechanical checks:** 0 unresolved references. They cannot see the stale claim number in F3. **Quote check:** 4 of 4 anchored quotes found. Most quotations here carry "(Lnn)" anchors, which the tool does not check; I checked about 70 of those by hand.
10. **The reconstruction subsections** hold no book homes. One Across sentence holds a lineage reading (F19). The status lines hold window administration (F16).
11. **Process independence:** this review is independent in process only. I saw no other reviewer's report, and my model and its family are those named in the harness.

## Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 | Window | Source | Settlement / draft | Recon. / claims | Class | Role, tag right? |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| F1 | §8.156 title, L11, C2 L38, L39, L41; index L171; map L330 | "Deterministic assurance" is placed "inside its trustworthy core / core table (L624)". L624 is in §27 "Evidence Matrix" (heading at L611). The core is §25 (L510–589: eight candidates, the eighth "Integrity Constraints"). S0202's own core lists (L948–957, L1049, L1561) omit determinism. The matrix also carries rows S0202 places outside the core (L626 "Not universally required", L627, L628). | high | S0202 L510, L581–589, L611–628, L948–957, L1049 | Read L624 as a row of S0202's evidence matrix, rated High in all three rating columns, with "Integrity" as its implication. At most it is in direction with core candidate 8 [Int]. Drop "in its core" from the title, .1, C2, index and map. Keep the verdict on L37 and L443–452, adding L948–957. | §8.156 C2: 6 claim lines unaffected; index L171 and map L330 corrected; 28 section-only lines unaffected | C162 | S0202 (via S0601) | settlement (W-03, W-15) | claims and .1 | other: source misread | supporting/notation (senses): right |
| F2 | §8.156 C2 L39; map L330 | The quote "No universal winner exists." is anchored at L501–505. It is at L506. | normal | S0202 L506 | Anchor L501–506. | as F1: all unaffected; map L330 corrected | C162 | S0202 | settlement (W-03) | claims | other: anchor | — |
| F3 | §8.158 L3, C3 L52, refs L100 | Stale. §8.160 is called "a draft in review", and "§8.160 C1 … to be reconciled at C166's settlement" is cited. §8.160 is settled, and its reading is at C2 L41 ("reconciled with §8.158 C3": "a refinement within one line [Int]"). §8.158 C3 still says the change "is real", calls it "instability", and never states the result. Per REVIEWER-NOTE item 7: the pointer is stale; no content is missing. | normal | §8.160 L29, L36, L41; map L334 | Cite §8.160 C2 as settled. State the reconciled reading: a refinement within one line [Int], not a reversal. Remove "draft". | §8.158 C3: 10 claim lines. 08.160:41 and 08.162:33 reassess the wording only. The other 8 are unaffected. | C164 | S0612, S0364 | settlement text, stale since C166 | claims | other: stale / between sections | record, and [Ded] no sub-type fits: right |
| F4 | §8.156 C3 L46 | "S2-F012 is a source not yet read in order (S0607)" is stale. §8.158 C2 L47 adds a pointer but leaves this text unchanged. | normal | §8.158 L47 | Add "(read at §8.158 C2; supports the type reading for S2-F012 in part)". | §8.156 C3: 6 claim lines unaffected | C162 | S0600, S0607 | draft text | claims | other: stale | supporting/viewpoint: right |
| F5 | §8.158 C1 L35, .4 L60; T8-07 | "The book has provenance (CON-0016)". In the register (copy L17–18), CON-0016 is "authority (provenance x standing)" and is PROVISIONAL only as "two independent questions". Provenance is CON-0017, INVALID as stated. The citation hides that INVALID status. | normal | CONCEPT-REGISTER CON-0016 and CON-0017; BOOK-OUTLINE L115 | "provenance (CON-0017, INVALID as stated; the factor of the authority pair, CON-0016)". | CON-0016: 20 lines. 08.158:35, :60, :100 and TODO:17 corrected. §10.03 L148 ("provenance is CON-0016") is reassessed at Ch. 10's rotation. The other 15 are unaffected. | C164 | S0609, S0361 | settlement (T8-07 added) | claims and .4 | home misapplied | — |
| F6 | §8.158 C2 header, L43, L46; index L173; map L332 | §8.154 C1 reads the five refutations as "one adviser voice **[Int]**". §8.158 restates this as a fact ("already read as one voice"; "one adviser voice, one line of support"). L46 also widens it to "the Phase 2 thread". | normal | §8.154 L40; §8.159 L30 carries the [Int] | Add [Int] in the header, at L43 and L46, and in the index and map. Write "the five refutations" at L46. | §8.158 C2: 08.159:30, 08.161:57 and TODO:16 unaffected; the section's own index and map rows corrected | C164 | S0605, S0603 | settlement header; draft body | claims | dropped qualifier (Int step) | — |
| F7 | §8.158 C2 L45; header; index L173; map L332 | (a) "the derivable bound" LR ≤ 1 holds only if P(gap given need) ≤ P(gap given no need). That premise is S0607's own L24 ("no better than") and is not argued. The header, index and map present it as derived, while neutrality alone is marked "an assumption". (b) "where likelihood is the probability that X matters" is a misdefinition: a likelihood is P(evidence given hypothesis). | normal | S0607 L24; §8.06 C4 | "the bound LR ≤ 1 on the premise that a gap is no more probable when X is needed (S0607 L24), neutrality the equality case; both assumptions". Fix the definition. | §8.158 C2: 3 claim lines unaffected; own header, index and map corrected | C164 | S0607 | settlement (change log: "LR ≤ 1 the bound") | claims | dropped qualifier (on condition) and a derivation | [Int] supporting/viewpoint (see F17) |
| F8 | §8.157 title, .1 item 2, C3 header and L49; index L172; map L331 | "Filename stamps the ledger rates 'medium'". The "medium" rating is the front matter's `timestamp_confidence` of mtime-derived timestamps, which only 26 documents carry. The ledger reports that "the corpus itself rates" them (L48–49). It does not rate filename stamps, and it does not rate them itself. | normal | S0602 L28, L40, L48–50 | "filename stamps, which the book does not use to order texts (§8.23 C10; §8.27 C7; §8.24 L9); the corpus's front matter rates its mtime timestamps 'medium' (L48–50)". | §8.157 C3: 0 claim lines; 8 section-only lines unaffected | C163 | S0602 | settlement (W-02, W-08) | claims | other: misattribution | record: right |
| F9 | §8.157 C1 L35; header; index L172; map L331 | "The claim sense with no counterpart in D" misses §8.91 C6. Within D, "no claim" (out of scope) is kept apart from "a claim without standing" (in scope, F), and "no longer known" from both, by scope and Q2 (§8.91 L88–91). §8.31 C2 gives F for missing knowledge. So v1.1's unknown ≠ absent ≠ false has a partial counterpart: unknown ≠ absent by scope, and unknown/false collapsed to F by decision. This is REVIEWER-NOTE item 11's named pair. | normal | §8.91 C6 L86–92; §8.31 C2 | "the claim sense in part met within D (unknown ≠ absent by scope, §8.91 C6), unknown ≠ false a divergence (F by decision, §8.31 C2)". | §8.157 C1: 08.158:33, 08.159:27 and map 446 unaffected; own index and map rows corrected | C163 | S0602 | settlement (W-03) | claims | missed existing home | mapping supporting/viewpoint: right |
| F10 | §8.157 C1 L32 | The header is restricted ("as far as its documents are identified"), but the body says "The ledger adds no evidence about the domain" without that restriction. The ledger relays DOC-13 and DOC-14 (L108–109; not on the allowed list), so it does carry content the book holds nowhere else, as a relay. | normal | S0602 L106–109, L172–178 | "adds no line of evidence as far as its documents are identified; DOC-13/14's content reaches the book only as the ledger's relay". | as F9: unaffected | C163 | S0602 | settlement (W-11, W-15) | claims | dropped qualifier (Part B outside) | record: right |
| F11 | §8.159 C1 L30 | "The same conversation holds S0585". §8.154 L36 says only "a later save of that critique or a parallel one", and §8.154 C2 says "one exchange or a parallel critique [Int]". S0585 also sits in a different folder (`kernel/`, not `phase_measure_theory/`). | normal | §8.154 L36, L51–52; allowed-list paths | "S0585, a later save of that critique or a parallel one (§8.154.2; §8.154 C2 [Int])". | §8.159 C1: 08.161:57 reassess (it repeats "the critic's"); the other 4 unaffected | C165 | S0613, S0585 | settlement (change log C165) | claims | overstated lineage | record: right |
| F12 | §8.156.2, C1, C3 | Missing relationship. S0600 and S0601 each answer a "Commissioned question" (L11), and S0600's "Yes — and systematically" answers a question that already presumes the conflation. The book applies framing inheritance to S0202 but not to the window's own findings. | normal | S0600 L11, L18; S0601 L11 | Record the commissions in .2. In C1/C3: S0600's diagnosis, framing inheritance not excluded [Int]. Possible T8-06 note. | §8.156 C3 as F4; TODO:16 reassess | C162 | S0600, S0601 | draft (omission) | reconstruction and claims | other: relationship missed | — |
| F13 | §8.158 C1 L34 | The book accepts S0608's step from "relative to 𝒦/C" to "carries no absolute weight" without the premise it needs: that 𝒦 or C varies between the parties. A value under a fixed, shared 𝒦 could still carry weight. S0608's own open question (L93–94) is that premise. | normal | S0608 L44–50, L93–94 | "holds where the conditioning context varies between parties; under a fixed shared context, not shown". | §8.158 C1: 6 claim lines unaffected | C164 | S0608, S0321 | settlement | claims | other: derivation, premise missing | mappings supporting/viewpoint: right |
| F14 | §8.158 C1 L34, closing verdict | "the knowledge-base dependence layer A's by default only" reads as if layer A's dependence were "by default only". The header says layer B declines it by default. | normal | §8.158 L32; S0321 L608 | "knowledge-base dependence layer A's; layer B declines it by default only". | as F13 | C164 | S0321 | settlement | claims | other: wording that changes meaning | — |
| F15 | §8.159.2 L18 | An outside author's surname is reproduced inside the quotation "Complete (…)". The same subsection replaces the other two authors by role. Whether the bibliographic-citation exception covers a bare surname in a source table is not clear to me; I am not deciding it. | normal | Ch. 8 index header (names rule); S0613 L21 | "Complete ([analysis text])", as the section does for the other two, or a ruling. | no claim affected | C165 | S0613 | draft | reconstruction | other: A7 | — |
| F16 | §8.156 L5; §8.158 L3, L5; §8.159 L3, L5 | Window administration in sections: draft commit hashes, "committed before step 1", and the concatenated-read offsets note at §8.158 L5 (drafting history). OQ-5 leaves review designations open, but hashes and drafting history are not R3 notes. | normal | Rulebook v1.5 §4 | Move to `review/C16x/`. | none | C162–C165 | none | settlement | status lines | other: form | — |
| F17 | §8.156 C1, C2; §8.158 C2 | Derivations ([Ded], for example the copy model, the counts and set monotonicity) are tagged "supporting/viewpoint". The criteria define a viewpoint as "a reading of a source that produced no new result". §8.158 C3 tags a like [Ded] "no sub-type fits", which is the tag the known gap prescribes. | normal | role criteria L28; Rulebook §4 known gap | Tag the [Ded] items "supporting (no sub-type fits)", or "example" where they are instances of §8.06 C4. | none | C162, C164 | none | settlement (W-12) | claims | other: role | wrong tag |
| F18 | T8-06 (TODO L16) | "The book requires a common subject … one standing per item, scope, time and axis". §8.156 C3 marks K5's common tuple as [Int]. The row states it as a requirement. | normal | §8.156 L45 | "(K5, [Int])". | §8.156 C3 R3: unaffected | C162 | S0600 | settlement | TODO | dropped qualifier | — |
| F19 | §8.156.2 Across L24 | "S0597's 'two independent reasons' (L35) are the reviewer's own two arguments" and "All five are one reviewer's readings" are lineage readings inside the reconstruction, which Rulebook §2 step 1a puts in the claims. | normal | Rulebook §2.1a, Across | Move the reading to the C1 Lineage paragraph. | none | C162 | S0597 | settlement (W-06) | reconstruction | other: form | — |
| F20 | §8.158 C2 L44, .5 L72 | S0606's heading "could not have shrunk" is read as contradicting the body's monotonicity ("can only shrink"). The heading restates the empirical "near-guaranteed" claim (L9, L13: "could barely have changed"), not a set law. The tension is "could not" against "could barely". | normal | S0606 L1, L9, L13, L30 | Restate the slip as L1 against L13. | §8.158 C2: unaffected | C164 | S0606 | draft | claims | other: misread slip | — |
| F21 | T8-07; §8.158 .4 | "No section keeps the three apart" and "no home" are reached without citing the book's homes on history (§9.08, "Is history a primitive?", CON-0148 INVALID) or provenance (CON-0017). Whether these can host the distinction is not established by me. | normal | book_search "audit log"; --meaning hits | Cite §9.08 and CON-0017 as nearest homes, or give the reason they do not fit. | TODO:17 (with F5) | C164 | S0609 | settlement | .4 / TODO | missed home (possible) | — |

**Out of scope, one line each:**
- §10.03 L148 identifies "provenance" with CON-0016 (Ch. 10).
- S0202 is itself a composite file: an adviser's commentary begins near L860. §8.31 is the place to check whether the book recorded this.

## Coverage against the inventories

| Inventory item | State | Loss of theory |
|---|---|---|
| C162 S0597 1–8, 10–12; [I] 13 (the unstated subclass premise) | covered (13 as §8.156 C2's "on condition") | — |
| S0597 9 (non-claim L35) | justifiably excluded | none |
| S0598 1–12 | covered (the general "moods" rule in .6) | — |
| S0598 [I] "needs no inference" is itself interpretive | missing | slight |
| S0599 1–14 | covered | — |
| S0599 15 (title against slug) | justifiably excluded | none |
| S0600 1–11, 13 | covered (5 as W-10) | — |
| S0600 12 (S0597 and S0600 diagnose F1/F2 differently) | missing | slight |
| S0601 1–9, 11–12 | covered | — |
| S0601 10 (remedy L54) | missing | slight |
| S0601 13 (how mood, altitude and type axes relate) | covered in part (C2 "near S0600's question-types") | slight |
| C162 lineage: the commissioned questions as framing inheritance | missing (F12) | yes, small |
| C163 1–14 | covered | — |
| C163 11b (Evidence a separate bounded context) and 13b ("versions follow accumulated evidence", L412) | in .2 only, unmapped | slight |
| C163 15 slips (C-K1 "all P1" against B's P6; DOC-6 "P6+P2") | missing; source defects | none |
| C164 W1 S0603 1–13, 15 | covered | — |
| S0603 14 (four against three days) | missing; source defect | none |
| S0604 1–14 | covered | — |
| S0605 1–8, 10–13 | covered | — |
| S0605 9 | missing | none |
| S0606 1–15 | covered (F20 on the heading) | — |
| S0607 1–2, 4–13 | covered | — |
| S0607 3 (one schema fact twenty times) | missing | slight |
| S0607 14 (double "second"; n = 2 generalisation) | missing | slight |
| C164 W2 S0608 1–11 | covered | — |
| S0608 12 (participant against open 𝒦) | missing | slight |
| S0608 13 (logical gap) | distorted (F13) | yes |
| S0609 1–12 | covered | — |
| S0609 13–14 | missing | none |
| S0610 1–13 | covered (13 via §8.86 C5) | — |
| S0610 14 | missing | none |
| S0611 1–15 | covered | — |
| S0611 16 (internal tensions) | covered in part | slight |
| S0612 1–15 | covered | — |
| C165 S0613 1–14 and tensions (a)–(d) | covered | — |

## Qualifier check, Part A (33 flags; my hand check came first)

| Flag | Disposition | Reason |
|---|---|---|
| 156 V C1 "for the mechanism" L31 | false alarm | The header carries "the third arrival's commission not read". |
| 156 R C1 "in direction" at SUMMARY:325; R C3 "in direction" and "in part" at SUMMARY:325; 158 R C2 "in direction" at SUMMARY:325 (4 flags) | not disposed | The summary is outside my files (reviewer D). |
| 156 R C1 "in direction" at 157:34, 157:50, 158:43, 158:46 | false alarm ×4 | These cite undeclared descent or "not shown independent", not the remedy's strength. |
| 156 R C1 "not shown" at 158:80 | false alarm | The line carries "in the copy model only"; "opposite" is not restated. |
| 156 R C2 "on condition" at MAP:332 | false alarm | This is the C164 line (measured absence). L330 carries "on condition". |
| 156 R C2 "only" and "on condition" at 157:38 | false alarm ×2 | A pointer; no verdict is restated. |
| 156 C C2 at 157:71 and 160:43 | false alarm ×2 | These restate the unqualified segments (mood, altitude). |
| 156 R C3 "in part" at 158:42 | false alarm | "In separate places, nowhere as one rule" is the content of "in part". |
| 156 R C3 "not adopted" at 158:47 | false alarm | The S2-F012 instance, not S0596's typing. |
| 156 R C3 "in direction" and "in part" at 160:43 | false alarm ×2 | "Further instances"; no agreement is restated. |
| 157 H C2 "only" | false alarm | "Only from the formal architecture" is the source's content; the verdict's "in direction" is carried. |
| 158 V C1 "for layer B's" L34; V C1 "for the two" L38 | false alarm ×2 | The header carries the first; the second is not restated anywhere. |
| 158 R C1 "in part" at 160:31; C C1 at 160:44 | false alarm ×2 | Other topics. |
| 158 R C2 "only" at MAP:333, MAP:334, 159:30, 161:57 | false alarm ×4 | These restate lineage; "presumption of shared lineage" is carried. |
| 158 V C3 "only" and "not shown" L52 | false alarm ×2 | Not dropped qualifiers. The line is stale (F3). |
| 158 C C3 at 160:34 and 160:87 | false alarm ×2 | Accurate, or a references-table row. |
| 159 C C1 at 161:55 | false alarm | The "settled" segment is unqualified; "no act" is carried. |

The drops I found by hand were F6, F7, F18 and F10, plus the [Int] of F6 in index L173 and map L332. The tool found none of them.

The other index rows L171–174 and map lines L330–333 carry their headers' qualifiers. Inherited content defects: F1 (L171 and L330), F8 and F9 (L172 and L331), F6 and F7 (L173 and L332).

## Part B (claims with a restrictive qualifier; the verdict sentences quoted)

| Claim | Body sentence | Inside / outside |
|---|---|---|
| 156 C1 | "*Agreed* (… the copy case valid)" | inside |
| 156 C1 | "agrees in direction with the copy case" | inside |
| 156 C1 | "*Agreed.*" (descent) | inside |
| 156 C1 | "*Agreed for the mechanism; the commission not read.*" | inside |
| 156 C1 | "So S0599 L95's … does not hold." | inside |
| 156 C1 | "*In direction; L29 states more than L21 and L45 support.*" | inside |
| 156 C1 | "*In the copy model, no weight; … not shown, not refuted.*" | inside |
| 156 C1 | "*Not shown independent.*" | inside |
| 156 C2 | "So A and B are not contradictory, as S0598 holds." | inside |
| 156 C2 | "*Agreed; the burden on execution only.*" | inside (narrower than the header) |
| 156 C2 | "*Agreed in a likelihood frame, on condition.*" | inside |
| 156 C2 | "… holds for relevance, not for every one-sided test." | inside |
| 156 C2 | "*Agreed; the conditional reading not holding.*" | inside (ground: F1) |
| 156 C2 | "agreed in form with CON-0229" | inside |
| 156 C3 | "*In direction, in part; no single rule.*" | inside |
| 156 C3 | "*A reading, S0596's typing not adopted; one cause not shown.*" | inside |
| 156 C3 | "*Recorded; input to T8-06.*" | inside |
| 157 C1 | "*A record, as far as its documents are identified.*" | inside |
| 157 C1 | "The ledger adds no evidence about the domain" | **outside (F10)** |
| 157 C1 | "*Source defects shown; R_K input; PS-1 agreed in direction.*" | inside |
| 157 C1 | "*Not shown independent; KCON-013 and KCON-018 agreed with §8.06 C3.*" | inside |
| 157 C1 | "*Agreed in form for applicability only …; the claim sense with no counterpart in D.*" | inside (home: F9) |
| 157 C1 | "*As §8.25 C5; supersession agreed with §2.2 …*" | inside |
| 157 C1 | "*Agreed in direction.*" (PS-2) | inside |
| 157 C1 | "KCON-023 … agrees in direction … for a discrete record and relational answers" | inside |
| 157 C2 | "*Agreed in direction.*" ×2 | inside |
| 157 C2 | "*Consistent, not corroboration.*" | inside |
| 157 C2 | "*In form with the C23 rule; the default a gloss.*" | inside |
| 157 C3 | "So 'same day' is not shown for S0168 and not refuted." | inside |
| 157 C3 | "*… a shared upstream record likely for KCON-018; independence not shown …*" | inside |
| 158 C1 | "holds in direction, in part"; "*A record; agreed in direction, in part.*" | inside |
| 158 C1 | "*So S0608's consequence … holds for layer B's quantity as well*" | inside the header (premise: F13) |
| 158 C1 | "*Agreed in direction; the knowledge-base dependence layer A's by default only.*" | inside (wording: F14) |
| 158 C1 | "*agreed in part*" (Adjudication ≠ Execution) | inside |
| 158 C1 | "*So the equilibrium … is disputed in its own file …*" | inside |
| 158 C1 | "… the two causes kept apart, agreed in direction; the evidential de-admission diverges." | inside |
| 158 C2 | "*Agreed; the type audit in direction with T8-06 …*" | inside |
| 158 C2 | "*'Not shown independent'; S0605's 'one author' not shown.*" | inside |
| 158 C2 | "the book has read as one adviser voice, one line of support (§8.154 C1)" | **outside the home's [Int] (F6)** |
| 158 C2 | "*The [Ded] agreed; S0606's empirical claim not shown; the typing a reading, not adopted.*" | inside |
| 158 C2 | "*Agreed in a likelihood frame only: the bound LR ≤ 1 …*" | inside the header; the condition is missing (F7) |
| 158 C2 | "*Not shown independent; one measured zero not an arrival.*" | inside |
| 158 C3 | "*Disagreement and instability within one line …*" | inside (stale: F3) |
| 158 C3 | "*Agreed in direction; an observation of the estate's method …*" | inside |
| 159 C1 | "*Agreed in direction.*" (order) | inside |
| 159 C1 | "restates S0581's relational core …, agreed in direction [Int]" and its verdict "*… for a discrete record and relational answers [Int] …*" | inside (the qualifier is in the same bullet) |
| 159 C1 | "*An argument; no act shown.*" | inside |
| 159 C1 | "the same conversation holds S0585" | **outside the home's evidence (F11)** |
| 159 C1 | "*Not shown independent; a presumption of shared lineage*" | inside |

## Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| 156 C1 | none. §8.06 C1/C3/C4 and §8.155 C2 are cited. The quotes (S0599, S0091 L715, S0164 L1789, S0202 L10) are verified. | sources read |
| 156 C2 | no home missed. Anchors: F1, F2. Standing: the citation bars are well placed. | S0202 |
| 156 C3 | F4, F12 | — |
| 157 C1 | F9 (§8.91 C6 with §8.31 C2); F10 | §8.91 L86–92 |
| 157 C2 | none | — |
| 157 C3 | F8. The S0164 L384–401 and S0152 G-4 match is verified. | S0164; S0152 L134 |
| 158 C1 | F5, F21, F13 | register |
| 158 C2 | F6 (lineage stated beyond its home's label) | §8.154 L40 |
| 158 C3 | none. The form "one file removes independence, not opposition" matches item 11. S0363 L1011–1013 and S0364 L617 are verified. | sources |
| 159 C1 | F11. Standing is right: "settled" is an adviser's argument, and THEORY-MAP L7 is applied. | §8.154 |
| 159 C2 | none | §8.153 C1 |

## R2 (`--scope 08.156-08.159`; tier A 0; 84 tier-D candidates)

| Word | Judgement |
|---|---|
| descent | Undefined in a heading. §8.156 C1 itself notes "not a defined term", and it is used in S0599's sense. A one-line gloss is advisable; no finding. |
| arrival, undeclared, inheritance, framing, restatement, overstated, stating | S0599's terms, glossed in .1 and mapped to §8.06 C1/C3/C4. Explained. |
| likelihood | §8.06 C4's frame. Misdefined at §8.158 L45 (F7). |
| neutrality, irrelevance | Defined in place (P equality; LR = 1). |
| neighbouring | S0597's "category's neighbours". Explained. |
| deterministic, contradict, contradictory | The senses are enumerated in §8.156 C2. Explained. |
| factivity | Homed at §8.153 C1. |
| functor | The source's word, quoted. |
| closeness, closer | S0604/S0603's words, quoted. |
| whole-file, part-copied | Explained in §8.158 C3. |
| intersected, contrasted, combined, intersection, together | Ordinary words, listed in §8.156 C3. |
| ledger, checker, manufacture, emit, audience, triple, kernel-platform, simplification, election, geometry, urgency, effort, week, estimate, wasted, unjustified, advanced, formalise, warning | Source vocabulary in the reconstructions. Ordinary. |
| mislabelled, holding, corroborating, appearing, earliest, early, opposition, unable, defining, called, want, instead, prove, recommend, judgement, empirical, weak, local, rank, stamp, timestamp, filename, something, keep, agree | Ordinary. |
| device, plain | Subsection headings ("supporting devices" is the role-criteria term). Ordinary. |
| arrivalstranslation, provenanceby, ubiquitou, themselve, mathematic | Tokeniser artefacts. No term. |

Information only: VC-1 and URDNA2015 are used here but first used elsewhere.

## T8-06, T8-07 and the map lines

- **T8-06** restates §8.156 C3 and §8.158 C2 apart from F18. It adds no result.
- **T8-07** restates §8.158 C1 and .4. It inherits F5 and F21 and adds no result.
- **Map L330–333** restate their sections. Their content defects are inherited: F1 (L330), F8 and F9 (L331), F6 and F7 (L332). L333 is correct; it is even more cautious than §8.159 on S0585.

## Coverage of sections

| Section | Read in full? |
|---|---|
| §8.156, §8.157, §8.158, §8.159 | yes |
| Index L171–174; change-log L260–263; TODO L16–17; map L330–333 | yes |

**Sources:**
- Read whole: S0597–S0601, S0603–S0607.
- Read in cited ranges plus context: S0602 (about 200 of 412 lines), S0608–S0612, S0613 (L15–278), S0202, S0321, S0363, S0364, S0164, S0152.
- Not read whole, so a reconstruction miss outside the inventories cannot be excluded: S0602, S0608–S0612, S0202.

## Files opened (all absolute)

**Review folder and methodology:**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/COMMISSION-C.md`
- `…/CONSOLIDATION-S0597-S0621/REVIEWER-NOTE.md`
- `…/CONSOLIDATION-S0597-S0621/SCOPE.md`
- `…/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `…/03-methodology/RULEBOOK-v1.5.md`
- `…/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- `…/review/C162-S0597-S0601/STEP1-INVENTORY-W1.md` and `…/review/C163-S0602/STEP1-INVENTORY-W1.md`. Both were read through one `cat`, whose output the harness saved outside the repository at `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/tool-results/bzap8sz5a.txt`, which I then read.
- `…/review/C164-S0603-S0612/STEP1-INVENTORY-W1.md`, `…/STEP1-INVENTORY-W2.md`
- `…/review/C165-S0613/STEP1-INVENTORY-W1.md`

**The copy** (`…/CONSOLIDATION-S0597-S0621/BOOK-UNDER-REVIEW/06-theory/`):
- `manuscript/chapter_08/` 08.156, 08.157, 08.158 and 08.159 (whole).
- `08.00-index.md` (L1–12, L165–178, and a grep for file names).
- `08.99-change-log.md` (L260–263).
- `TODO.md` (L1–5, L16–17).
- `THEORY-MAP.md` (L1–10, L330–334).
- 08.160 (L29, L31, L34, L36, L41–44, L87–88, via grep).
- 08.161 (L55, L57).
- 08.06 (L32–40, L55–73).
- 08.32 (claim headers, L91–100).
- 08.153 and 08.154 (claim headers; 08.154 L36, L40–41, L44, L48, L52).
- 08.31 (C2 header).
- 08.91 (L86–92). Not cited by my sections; opened because REVIEWER-NOTE item 11 names §8.91 C6.
- `chapter_09/09.08-is-history-a-primitive.md` (grep only). A book-search hit, **not cited by my sections**; disclosed as a possible deviation from "parts the sections cite". F21 rests on it only as a pointer.
- `CONCEPT-REGISTER.tsv` (header; CON-0016 and CON-0017 rows).

**Tools read** (read-only): `…/knowlegeos_manual_theory_20261018/tmp/tools/qualifier_check.py` (L1–70); `undefined_terms.py` (grep for "scope").

**Corpus (all on the allowed list):**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (head -2 and fixed-string greps by S-ID).
- S0597–S0601 and S0603–S0607 (`docs/knowledgeos/reviews/kernel/session1|session2/…`, the paths as in the section references).
- S0602 `docs/knowledgeos/brainstorming/synthesis/EXTRACTION-LEDGER.md`.
- S0608–S0612.
- S0613 `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_…md`.
- S0202 `docs/knowledgeos/brainstorming/20260821-2351-independent-external-research-review-organizational-knowledge-systems.md`.
- S0321, S0363, S0364 (`docs/knowledgeos/brainstorming/kernel/…`).
- S0164 `docs/knowledgeos/brainstorming/20260821-120810-kos-governance-role-cost-optimization.md` (L384–401).
- S0152 `docs/knowledgeos/brainstorming/20260821-120633-kos-state-durability-assurance-integration.md` (grep).

Nothing in `00-access/` was opened. No working chapter file, working map, register or summary was opened. No SUMMARIES file and no git history was used.

## Commands and searches run (no globs, no recursion)

- `wc -l`, `sed -n`, `awk 'NR…'`, `cat -n` and `grep -n` on the named files above.
- `grep -P "\tSnnnn\t"` on CORPUS-ALLOWED.tsv for S0597–S0613, S0202, S0321, S0361, S0363, S0364, S0149, S0152, S0164, S0168, S0188, S0187, S0191, S0205, S0581, S0585, S0162, S0172, S0189, S0165, S0091, S0124, S0167.
- `grep -i 'determinis|smallest|trustworthy core|^2[0-9]\. '` on S0202.
- `qualifier_check.py --root <copy> --section 08.156 … 08.159`. A first call with `--section 8.156` failed on an assertion and produced no output.
- `undefined_terms.py --root <copy> --no-corpus --scope 08.156 08.157 08.158 08.159`, which scoped 08.156 only, then rerun with `--scope 08.156-08.159`.
- `register_home_check.py --root <copy>`.
- `mechanical_checks.py --root <copy> --files <the four sections>`.
- `corpus_quote_check.py <the four copy sections>`.
- `inbound_citations.py --root <copy>` for "§8.156 C2", "§8.156 C3", "§8.157 C1", "§8.157 C3", "§8.158 C1", "§8.158 C2", "§8.158 C3", "§8.159 C1" and "CON-0016".
- The copy's `book_search.py` (`--help`; `'audit[ -]log'`; `--meaning "history … provenance … audit log"`).
- Tool outputs were written only to the scratch directory, as `qual.txt`, `quote.txt`, `r2.txt`, `r2b.txt`, `mech.txt`, `r1.txt`, `r3.txt` and `bs_audit.txt`: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-c/`.

Nothing in the repository was edited.
