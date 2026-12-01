CONSOLIDATION S0571–S0596: REPORT D2

Reviewer D2 on the frozen copy. Sections: §8.154 and §8.155, their index rows (L169–170), the change-log rows naming them (L250, 251, 254, 255), THEORY-MAP L328–329 and L505, BOOK-OUTLINE L218, SUMMARIES/08.SUMMARY.md row 11 and block 11, and the SEQ order of §8.151–§8.155.

## 0. Starting-context disclosure (D-T1)

| Item given to me | Used? | Where |
|---|---|---|
| Agent system prompt (independent reviewer, read-only, listed files, report format) | Yes | Governed access and report format throughout |
| User-global CLAUDE.md (SDK and model notes) | No | |
| Project CLAUDE.md and `.claude/CLAUDE.md` (voting platform, EP-01, DDD discipline, frozen methodology, session-log rules) | No | Their plan, session-log and commit rules do not bind a read-only reviewer. I wrote nothing to the repository. |
| git status snapshot (branch election-flow-updated; many modified and untracked files, truncated) | No | I opened none of the listed files. |
| Five recent commit subjects (S-5 Step 3.4 plan; D-464; consolidation S0571–S0596 frozen copy and briefs) | No | |
| Commit and PR attribution reminder; MCP server instructions; the commission message | Attribution and MCP text not used. The commission was used throughout. | |

Access deviations (REVIEWER-NOTE item 8; no-globs rule):
1. My first call listed the copy root and tried a chapter folder. This is a directory listing over the book. It showed only `06-theory` and `tmp`.
2. One malformed command ran `ls` on the chapter_08 folder (output discarded by `head -0`) and then a `grep` over many chapter_08 files named by an index row with an empty variable. I saw only the first ~2 KB preview (lines of 08.02) and used none of it. The harness saved the full output outside the repository (`.../tool-results/b2dvkkmfy.txt`). I did not open it.
3. I read BOOK-OUTLINE L200–217 as table context for L218. I read S0581 only at L9, L1425–1455 and L1495–1515, and S0552 L14–18 and S0553 README L14–18 by line. All three are on the allowed list.
4. I reached nothing in item 5 of REVIEWER-NOTE (working chapters, working map, 02-FILES.jsonl, git history) and nothing in `00-access/`. I ran no `diff` or `cmp`.

## 1. Verified facts, reported results, interpretations

- **Verified.**
  - Every line cited in §8.154.2 and §8.155.2 for S0583, S0585 (L1–472) and S0586, and for S0587–S0596, was checked against the source text, with the exceptions below.
  - The five refutation files named at §8.154 C1 are S0569, S0572, S0575, S0576 and S0578, by filename timestamps on the allowed list. The T-4 sources (S0455, S0514, S0517) and T-1's source (S0162, L118) also check.
  - The arithmetic in C2 (interval-scale comparison of means; ordinal φ; the constant map) is correct as written.
  - Every home I opened resolves, except the defects below. SEQ is sound.
- **Reported by tools.** R1: 254 rows, 0 flags. Mechanical checks: 200 references resolved, 0 unresolved, 18 other forms not checked. Quote check: 2 of 2 found in §8.154, 5 of 5 in §8.155 (it covers only quotes with source-ID line anchors). R3: no claim-level inbound citations of §8.154 C1–C2 or §8.155 C1–C3, only 4 section-only lines each.
- **Not checked.**
  - S0585 L481–946 (the repeat); I compared the tails L466–472 and L940–946 by eye only.
  - S0577, S0571 and S0570 (not on my list).
  - The schema of the estate's grant records.
  - S0583 and S0586 line-for-line outside cited lines.
  - Block 11 beyond the §8.151–§8.155 bullets.

## 2. Findings (1 high, 20 normal, 0 critical)

All findings are in settlement text (marked at review) unless stated. "C" means the claims, "R" the reconstruction subsection. Role tags are right in every finding unless stated.

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines | Window · source | Class |
|---|---|---|---|---|---|---|---|---|
| D2-01 | §8.155 C1 "0/20" (C) | Cited home contradicts the sentence. "S0589's two kinds of zero (L33) are the book's 'not represented' kept from 'not attested' (§8.148 C1)". §8.148 C1 maps the adviser's "not represented" in form with "not attested" (L1, L31, L35: no live entry). That is S0589's second kind, absence of a value. S0589's first kind, absence of the means of expression, is nearest D's "no kind or field" cases (§8.148 C3 "a lifecycle-status axis with no field"; "not applicable" in form). | high | §8.148 L31, L35; S0589 L33 | Restate: absence of the means of expression ↔ what D has no kind or field for (§8.148 C3), kept from "not attested" (an admitted kind with no live entry, §9.18 L69). §8.148 C1 maps "not represented" to "not attested". | none cite this sentence. Index L170, map L329, Block 11 say only "census, not a rate": stay true. | C161 · S0589 | other (home misapplied) |
| D2-02 | §8.155 C2 "Report against record"; header; index; map; Block 11 | "The figure itself is established by the book's own census (§1.13.2)". The book's census is 0/144 on the current record. §1.13.2-2 says AMS's 08-16 counts "cannot be independently re-verified"; §1.13.2-3 says the 144 "very likely include AMS's 20, so this is not an independent replication". S0588's 0/20 is that snapshot. | normal | §1.13.2-2, §1.13.2-3 L73 | "The book's census re-found the absence in 144 records; S0588's 0/20 (AMS's snapshot of 2026-08-16) cannot be re-verified." | L40 (header), L41, index L170, map L329, Block 11 (§8.155 bullet 2). Change-log L255 is history: stays. | C161 · S0595, S0588 | dropped qualifier (home's limit) |
| D2-03 | Index L170; Block 11 | Both state "the boundary of 'knowledge' agreed", dropping "unclear" and "with a book that defines none". The section keeps both (header; C3 verdict). Map L329 is right. | normal | §8.155 header, L51 | Index: "the unclear boundary of 'knowledge' agreed with a book that defines none; its elevation a divergence". Same for Block 11. | index L170; Block 11 | C161 · S0592 | dropped qualifier |
| D2-04 | §8.155 C1 verdict; index L170; Block 11 | The verdict line "Recorded bounds, computed answers; both sides time-indexed in D" is outside the header's "within T10-11". The body sentence before it carries the limit. Index L170 and Block 11 drop the limit; §8.155.6 and map L329 keep it. | normal | §8.155 L36, L71; §9.20 L65 | Add "within T10-11" to the verdict line, index and Block 11. | L36 verdict; index L170; Block 11 (§8.155 bullet 1) | C161 | dropped qualifier |
| D2-05 | §8.155 C1 "Three temporal questions" | "S0590's independence test is therefore met by D's fields". It holds for the recorded fields only. The answers are coupled: current-authority conjoins the adoption's validity with each cited grant's period and endings ("every cited grant of y intact at t"), and annulments are retroactive (§9.13 L129 and the P row; §9.20 Th3 M4). S0590's "authority may lapse while the claim's validity is unchanged" gives a different answer in D. | normal | §9.13 L129; §9.20 Th3 | "Three separate recorded things; the answers are not independent: CE* conjoins them." | body only; headline lines say "three things in D" and stay true | C161 · S0590 | dropped qualifier / derivation |
| D2-06 | §8.155 C1 "both sides time-indexed"; index; map | The claim side in S0591 is TemporalValidity (valid-from, valid-until, superseded-by). D has no supersession (σ = none; §8.31 C6, row C-5). D's evidence entries carry an act time and no validity period (§8.39 C2 L65; §9.18.4). So "both sides time-indexed" holds for grants and adoptions, not for the claim side as S0591 means it. | normal | §9.13 σ row; §8.39 L65; S0591 L22 | "…for grants and adoptions; supersession is not admitted and evidence entries have no validity period". | index L170; map L329; §8.155 C1 body | C161 · S0591 | missed home / dropped qualification |
| D2-07 | §8.155 C3 "Determinism"; header; index; map; Block 11 | "Execution determinism is denied, not merely unclaimed … (§2.7)". §2.7 L19 says the requirement "is false as stated" for an AI stage, marks it "Int, general machine-learning knowledge, not verified in this project", and adds that deterministic decoding "can make repeated runs agree". "In direction with Position B" extends to knowledge systems generally (S0594 L39). The book holds the property for the formal analyser. | normal | §2.7 L19; S0594 L39 | Carry the Int mark and the decoding caveat. Say Position B is wider than the book's AI-stage scope. | L52; header; index L170; map L329; Block 11 | C161 · S0594 | dropped qualifier (home) |
| D2-08 | §8.155 C3 (c), "The boundary of knowledge" | "observation against evidence in direction with §9.18.5 (v)": (v) is a completeness rule for "not attested". The book's statement that an observation is one kind of evidence entry is §9.10 O2 (via §9.18 L91). "Observation against inference a divergence for content (§8.137 C3)": S0592 L28 names no inference, so the divergence has no source counterpart. | normal | S0592 L28; §9.18 L91 | Re-cite §9.10 O2; delete or re-source the inference clause. | none restate it | C161 · S0592 | other (home misapplied) |
| D2-09 | §8.155 C2 "Authority and atomicity" | The atomicity point (S0593 L112–113, KCON-012) meets "a litmus test is not a placement" (CON-0105). The atomicity criterion itself is settled at §1.16.1, §8.139 C2 and §8.154 C1 T-1 (S0162's criterion), the same span. | normal | §8.23 L82; §8.154 C1 | Add §1.16.1 and §8.139 C2; keep CON-0105 for the placement point. | none | C161 · S0593 | missed home |
| D2-10 | §8.155 C2 "Arrivals" | "S0594's 'third independent arrival' … joins S1-F001 … and S0202". S0594 L77–81 names S1-F001 and "the Phase 2 temporal thread". The arrival itself is S0202's (S0594's 2351 source). The thread is omitted. | normal | S0594 L77–81; §8.31 L14 | "…S0202's arrival joins S1-F001 and the Phase 2 temporal thread; none is shown independent." | none | C161 · S0594 | overstated lineage / attribution |
| D2-11 | §8.154 C1, T-5 | "S0510's neighbour 110525's Interpretation entity". 110525 is S0508 and 103542 is S0507 (allowed list). S0510 is 113243, T-1's third arrival. | normal | CORPUS-ALLOWED rows | "S0508 (110525)". | none | C160 · S0586 | other (ID) |
| D2-12 | §8.154 C1, T-4 side A | "context changes the value, not the identity (§8.121 C3; §8.141 C2)". The phrase is §8.121 C3's. §8.141 C2 reads S0519 (identity not reducible to the same properties) and holds no such phrase. | normal | §8.121 L97; §8.141 L88 | Delete "§8.141 C2" or cite its own content. | none (map L328 cites §8.121 C3 only) | C160 · S0586, S0455 | other |
| D2-13 | §8.154 C1 "Empty folders" | "…and with a search miss not being an absence" has no home. The Rulebook is not a home (§8.150 L52, D2-04). The book has §8.04 ("Claims of novelty and claims of absence"; not read in full). | normal | `book_search` hit | Cite §8.04, or drop the clause. | none | C160 | missed home |
| D2-14 | §8.154 header, C1, index L169, map L328, Block 11 | The census's headline is for `kernel/`, 141 documents. S0583 L300–302 says the 99 root-level documents "have never been censused". The restatements say "the unlinked corpus". | normal | S0583 L300–302, L314–317 | "the kernel corpus is almost unlinked (1 of 141); the 99 root documents not censused". Out of scope: §8.145 C3 carries the same scope. | index L169; map L328; Block 11 (§8.154 bullet 1) | C160 · S0583 | dropped qualifier |
| D2-15 | §8.154.2 "Across the three" (R); map L328; Block 11 preface | "One classification effort with S0552, S0570, S0571 and S0577 (shared T-numbering, K-levels and strata)". The sources of this window support S0552 (S0583 L309) and S0570 (S0586 L6, companions). They name neither S0571 nor S0577. "K-levels" collides with S0577's K-1…K-11 conception labels (§8.152 C2, K-11). §8.152 C2 itself says "nothing shows one working context" for S0577's arrivals. | normal | S0583 L309; S0586 L6; §8.152 L58 | Restrict to "S0552 and S0570, named companions". Say S0571 and S0577 are placed by §8.152 (their phases), not shown from S0583 or S0586. | map L328; Block 11 preface | C160 | overstated lineage |
| D2-16 | §8.154 C1 "Slips" | "says 'all three K4' beside four documents (S0586 L42)" is not a slip. The three K4 documents are the three kernel-corpus ones. The fourth, `205757`, lies outside the kernel corpus and has no K-level (S0586 L44–46). | normal | S0586 L35, L42–46 | Delete the clause (the other slips check). | none | C160 | other |
| D2-17 | §8.154.2 and C2 "weaker inverse claim" | "Weaker" has no stated referent. The stronger claim ("same knowledge … similar information histories", S0585 L185–187) is nowhere in the section. The proof ("the constant map") assumes the class of transformations includes arbitrary maps, which the source leaves open. With a restricted class the claim is not vacuous but uses undefined "rational and transparent". | normal | S0585 L183–193 | Quote the stronger claim in §8.154.2. Add "if the transformations are unrestricted" to C2. | header; index L169; map L328; Block 11: stay true | C160 · S0585 | other (R2; hidden premise) |
| D2-18 | Index L169; index L170; map L328; Block 11 | Qualifiers dropped in restatements. "In part against Q1's authorization" (index L169, Block 11; map L328 keeps the pointer §8.146 C1). "In direction" on S0596's typing (index L170, map L329, Block 11). "Right for unequal totals; equal-measure totals" in the ratio-scale verdict (index L169, map L328, Block 11). "In direction" in Block 11's "measurement equivalence kept from identity for items" (§8.151 C2). The closing verdict of the "Status by act" bullet also omits "in part". | normal | §8.154 L41, L53; §8.155 L43; §8.151 C2 header | Restore each. | index L169–170; map L328–329; Block 11 | C160, C161 | dropped qualifier |
| D2-19 | §8.155.2 "Across the ten" (R); §8.155 header; index L170; map L329 | The reconstruction says the sources were "read in order at windows C35 and C38": a book home plus administration inside a subsection that must hold none. "The consolidation gate reaches 25 of 25" is window administration; it is repeated in the header, index and map (L505 holds the counts). | normal | §8.155 L3, L30 | Delete both phrases from the section, index and map. | index L170; map L329; change-log L251 is history | C161 | other (form) |
| D2-20 | §8.154.1 item 3 (R/plain language) | "Plural readings … have no kind in the book; its earlier homonyms are the same". The referent of the second clause is unclear. | normal | §8.154 L11 | Rewrite: "the four collisions are homonyms the book has already recorded". | none | C160 | other |
| D2-21 | Restated-at-review lists, §8.155 and §8.154 | §8.155 C3's list omits W2-03, which marks L54. C1's list names W2-12 but C1 has no such marker. W1-12 and W2-13 (inside the status ranges) have no marker anywhere in §8.155. §8.154 has no marker for W-16, W-17. I cannot tell from my files whether these were applied elsewhere. | normal | marker count over the files | Reconcile lists and markers, or note where applied. | R3-note bookkeeping only | C160, C161 | other |

Not findings, for the record:
- Role tags are right at the main-role level. For the [Ded] results of C2, "supporting/viewpoint" is arguable. They are derivations (nearer "supporting/example", instances of §8.151 C2), but the main role (Replacement test) is right.
- Label "Ded" is right in §8.154 C2. Labels in §8.155 are right.
- Status lines with finding counts follow the book's settled pattern.

## 3. Coverage against the inventories

| Inventory item | Status | Loss of theory |
|---|---|---|
| B/S0583: standing, ladder, structure decision, method limits, four dimensions, temptation register, measure thread, self-attack, duplicate and count drift, Phase B headline | covered | none |
| B/S0583 [I]: dimension D mixes relevance (K0–K3) with stance (K4) on one ordinal scale | missing | small; an estate-scheme point |
| B/S0583: T-4 row says "both K3/K4" but `115235` is K2; 14 duplicate entries versus 12; the census was not updated for the map (S0583 L304–312) | missing | none (source defects; nothing rests on them) |
| B/S0583: 99 root documents uncensused | missing | scope qualifier (D2-14) |
| B/S0585: thesis, three-way distinction, layers, minimalism, positive-core gap, scale-type claims, "operates on", strongest formulation, two regime lists, verdicts, Zero Lens, Election E, omissions | covered | none |
| B/S0585: four core–regime options (extend, interpret, operate on, presuppose); Decision/Action layer | missing | none |
| B/S0585 [I]: the differentiation claim ("must be a differentiable manifold") imprecise | missing (reconstructed, not judged) | none for D; the section judges every other mathematical claim |
| B/S0585 [I]: "Invariant" here means stable under regime change (homonym with a DDD invariant); endorsement is self-confirmation within one conversation (L22, L42–46, L456–464); L464 factive and primary aligns with T-3 position C | missing (reading given in C2; homonym and lineage note absent) | small; a lineage note |
| B/S0586: charter, schema, T-1…T-8, collisions, provenance, totals | covered | none |
| B/S0586: T-6 weighs pre-152415 Zero conclusions; "Phase B final artifact" versus the census's "complete list" | missing | none |
| W1/S0587: all [C] items | covered | none |
| W1/S0587 [I]: corpus anticipated its collisions four days earlier; v1.1 §15 CONSISTENT | missing | none for D |
| W1/S0588: grants table, claims, NOT ADDRESSED | covered | none |
| W1/S0588: temporal question reframed from philosophical to answerable; "independently arrived at" with KCON-017 (L60–62); baseline versus target model; no requirement named | missing | small; the KCON-017 independence claim is absent from the lineage paragraph |
| W1/S0589, S0590, S0591 | covered (D2-05, D2-06 on the mapping) | none |
| W2/S0592: central claim, adjacent rows, re-typing, extension status | covered | none |
| W2/S0592 [I]: row order weak evidence | missing | none |
| W2/S0593: divergence, caution, candidates, method, KCON-012 | covered (D2-09) | none |
| W2/S0593 [I]: "generic evidence mechanics" matched silently to "Evidence" | partly covered (via "mechanics") | small |
| W2/S0594: no category, contradiction, reconciliation not accepted, core, exclusions, Unix | covered (D2-07, D2-10) | none |
| W2/S0594: consequence "every kernel property must be justified internally"; "no evidence supports Knowledge System = Knowledge Graph" | missing | small |
| W2/S0595: class challenge, pattern, two-row distinction | covered | none |
| W2/S0595 [I]: evidence-class lattice needs report/verified split and an access cap | missing | small |
| W2/S0596: typing, objection, what it does not establish, rival typing | covered | none |

## 4. Provisional form (task 3)

- **Faithfulness.** Both reconstructions match their sources on every line I checked. Defects: one non-slip listed as a slip (D2-16); the lineage line with unverifiable members (D2-15); the S0594 third-arrival description (D2-10, in a claim); the garbled sentence in the plain-language text (D2-20).
- **Book homes in a reconstruction.** §8.154.2 holds none. §8.155.2 "Across the ten" holds one: "windows C35 and C38" (D2-19).
- **Administration.** Both Status lines carry review history, as in settled sections. Beyond that, §8.155 holds "25 of 25" (D2-19). §8.154's "S0584 … not opened" is an access note, not administration.
- **Loss by the form.** None for D. The source claims omitted are in §3 above.

## 5. THEORY-MAP, SUMMARY, OUTLINE, SEQ (tasks 4–6)

- **THEORY-MAP L328.** It adds no result. It drops "right for unequal totals" and "in part", and keeps the lineage claim with S0571 and S0577 (D2-15, D2-18).
- **THEORY-MAP L329.** It restates §8.155 faithfully. It keeps "within T10-11" and "agreed with a book that defines none". It drops "in direction" on S0596's typing and carries D2-02, D2-06, D2-07 and D2-19.
- **THEORY-MAP L505.** The window gate count (25 of 25) is consistent with SCOPE (26 numbers less S0584). I could not verify "558" or the tool's figures. The line says the tool "reports 8 and lists the same 13 names, stale as before" without explanation.
- **SUMMARY row 11.** Right.
- **Block 11, §8.151–§8.153 statements.** They restate the headers, with one qualifier drop (D2-18).
- **Block 11, §8.154.** It carries D2-14, D2-15, D2-17 and D2-18.
- **Block 11, §8.155.** It carries D2-02, D2-03, D2-04 and D2-07.
- **BOOK-OUTLINE L218.** The rotation and design are stated correctly. The fourth cycle starts at Ch. 0 and Ch. 1, last reviewed at S0403–S0427, and the L-3 (b) two-model design, Part A and Part B, and the carry file are right. "Prepared; not started" will need updating at settlement.
- **SEQ.** Sound. §8.151 cites no later section. §8.152 cites §8.151. §8.153 cites §8.151–§8.152. §8.154 cites §8.151–§8.153 and earlier. §8.155 cites §8.150–§8.153 (§8.154 only in its header line "cited as settled"). No object is used before it is introduced.

## 6. Qualifier check

**Part A: tool flags (12 flags, 4 qualified claims)**

| Flag | Disposition | Reason |
|---|---|---|
| H §8.154 C1 "in part" (L40) | confirmed, minor | The body states it. The "Status by act" bullet's closing verdict, "Agreed in direction", omits it. |
| V §8.154 C1 "for plurality" (L45) | false alarm | Same scope as the header (contradiction half agreed; plurality in direction). |
| R §8.154 C1 index L169 "in part" | confirmed, minor | "No grant named" is kept; "in part against Q1's authorization" is not. |
| R §8.154 C1 map L328 "in part" | false alarm | The qualification is conveyed by "no grant named (§8.146 C1)", which carries it. The words "in part" are absent. |
| H §8.154 C2 "only" (L51) | false alarm | The "only" belongs to the source's quoted claim. The verdict "too strong for means; right for unequal totals" states the scope. |
| R §8.154 C2 map L328 "only" | false alarm for "only"; a different drop confirmed by hand | The map drops "right for unequal totals" (D2-18). |
| R §8.155 C2 index L170 "in direction" | confirmed, minor | Reads as "not adopted" only; this understates the agreement. |
| R §8.155 C2 map L329 "in direction" | confirmed, minor | Same. |
| V §8.155 C3 "for the unclear boundary" (L51) | false alarm | The header carries both scopes in other words. |
| V §8.155 C3 "for the elevation" (L51) | false alarm | Same. |
| R §8.155 C3 index L170 "in direction" | false alarm | The qualifier concerns agreement with S0594, which the index does not claim. |
| R §8.155 C3 map L329 "in direction" | false alarm | Same. |

Count: 4 confirmed (all minor), 8 false alarms.

**Hand check of index rows and theory-map lines**
- **Index L169:** drops "in part" (D2-18); "the unlinked corpus" (D2-14); "its ratio-scale claim too strong for means" drops "right for unequal totals".
- **Index L170:** drops "within T10-11" (D2-04), "unclear" (D2-03) and "in direction"; carries D2-02, D2-06 and D2-07.
- **Map L328:** D2-14, D2-15, D2-18.
- **Map L329:** D2-02, D2-06, D2-07.
- **Map L505:** no qualifier.

**Part B: body sentences in the qualified claims, by claim**

| Claim · header qualifier | Body sentence (quoted) | Inside / outside |
|---|---|---|
| §8.154 C1 · "in part" (no grant named) | "…restates S0553's status ladder … with the qualification that no grant is named, so it holds in part against Q1's authorization (§8.146 C1)" | inside |
| | closing line "*Agreed in direction.*" | outside the "in part" (D2-18) |
| §8.154 C1 · "agreed in direction" | "agrees in direction with missing evidence not being negative evidence for evidence (§8.127 C1) and with a search miss not being an absence. *Agreed in direction.*" | inside (the home for the second clause is missing, D2-13) |
| §8.154 C1 · "[Int]" (five refutations) | "Under the book's independence rule (§8.06 C1) they are one line of support; 'none imported' (L350) holds in that they are generated within the conversation." | inside (§8.150–§8.153 give "where they agree" as one line) |
| §8.154 C1 · plural half "in direction" | "plural readings meet difference kept from contradiction, in direction, and in form for one item (§8.150 C1)" | inside |
| §8.154 C1 · attribution "in direction" | "agrees in direction with the book's reading of S0564's model … *In direction, with the source's limit.*" | inside |
| §8.154 C1 · "the collisions agreed" | "'agent' … agrees in direction with agents defined by participation … *Agreed.*" | inside |
| §8.154 C2 · "too strong for means" | "Integration … 'only … on a ratio scale' (L166) is too strong for comparisons of means, or of totals over domains of equal measure … *Too strong for means; right for unequal totals.*" | inside (body wider than header; mathematically right) |
| §8.154 C2 · "right for meaningfulness" | "has a valid reading through meaningfulness … *Right for meaningfulness; the list confused.*" | inside |
| §8.154 C2 · "empty" | "the constant map sending everything to h₂ maps h₁ to h₂, so the claim holds of all pairs whatever their knowledge … *Empty as stated.*" | inside as stated; premise on the class of maps unstated (D2-17) |
| §8.154 C2 · "in direction"; "input to F36" | "agrees in direction with 'kernel preserves; regimes reason', with the divergence for the evidential class … and conditionally for standing (§8.143 C1) … *In direction; input to F36 through OQ-1.*" | inside |
| §8.155 C1 · "within T10-11" | "within the limit that covers and the identity link carry no version at a past cut (T10-11). So D records a validity bound on both sides of an admission and computes validity at a time." | first sentence inside; second and the verdict "Recorded bounds, computed answers; both sides time-indexed in D" outside (D2-04) |
| §8.155 C1 · "census … schema not read" | "…was not read. *Not a rate; absent from every counted record; the schema not read.*" | inside |
| §8.155 C1 · "three things in D" | "S0590's independence test is therefore met by D's fields." | outside (D2-05) |
| §8.155 C2 · "agreed"; "the figure the book's census" | "the figure itself is established by the book's own census (§1.13.2) … *Agreed; the figure the book's.*" | outside (D2-02) |
| §8.155 C2 · "in direction; not adopted" | "It agrees in direction with the book's practice of mapping candidate lists item by item …; 'ill-typed' is not adopted." | inside |
| §8.155 C2 · "not shown independent" | "None is shown independent: one programme within a day or two gives a presumption of shared lineage (§8.06 C1, C3; §8.31 C4; §8.152 C2). *Not shown independent.*" | inside (the settled form) |
| §8.155 C3 · "on condition" | "In D, decision-level determinism holds on condition: … only when those inputs are given" | inside |
| §8.155 C3 · "denied for AI stages … in direction with Position B" | "Execution determinism is denied, not merely unclaimed …, in direction with S0594's Position B (L39)." | outside §2.7's Int mark and caveat (D2-07) |
| §8.155 C3 · "for the unclear boundary" | "*Agreed for the unclear boundary; a divergence for the elevation.*" | inside |
| §8.155 C3 · "under C1" | "…so the rule holds as 'no grant without a recorded external act' … *Agreed, under C1.*" | inside |

## 7. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §8.154 C1 empty folders | missed home §8.04 | D2-13 |
| §8.154 C1 five refutations | none overstated; "where they agree" not carried | §8.151 L49; §8.152 L39 |
| §8.154 C1 / map "one effort" | overstated for S0571 and S0577 | D2-15 |
| §8.154 T-1 arrivals | "not shown independent" in settled form | none |
| §8.154 headline "unlinked corpus" | dropped scope | D2-14 |
| §8.155 C1 both sides time-indexed | home qualification dropped | D2-06; §8.39 L65; §9.13 σ |
| §8.155 C1 "0/20" | home misapplied | D2-01 |
| §8.155 C2 atomicity | missed §1.16.1, §8.139 C2 | D2-09 |
| §8.155 C2 arrivals | S0594 third arrival misdescribed | D2-10 |
| §8.155 C2 figure | §1.13.2-2 dropped | D2-02 |
| §8.155 C3 determinism | §2.7 qualifier dropped | D2-07 |
| §8.155 C3 boundary (c) | mis-cites | D2-08 |

## 8. R2 (every candidate)

**08.154:**
- measure-theory, ratio-scale, meaningfulness: standard mathematical terms, used in the source's sense; meaningfulness is also settled at §8.151 C2 (OK).
- unlinked: defined by use (1 of 141 cites another by ID) (OK; scope in D2-14).
- plural: the source's term, glossed by its quotations; one gloss sentence would help (OK).
- thinking, sort, description, attack, refutation, keep, plain, unsupported: ordinary English; "unsupported" means a phrase search with the source's stated limit (OK).
- inverse, weaker: referent missing (D2-17).
- device: the W8 role term (OK).

**08.155:**
- time-indexing: S0591's term, defined by the body (OK).
- decision-level: defined by the body (OK).
- elevation: two senses in one section (S0592's promotion of a row; S0595's raising of an evidence class); each is clear from context (OK, low).
- unanswerable, typing, past, long, moment, figure, compute, agree, plain: ordinary or defined by use. "Past … at a cut" in the header conflates valid time t with cut s (body is exact) (OK, low).
- denied: see D2-07.
- device: OK.

## 9. R3 for proposed corrections

Run: `inbound_citations.py --root <copy> "§8.154 C1" "§8.154 C2" "§8.155 C1" "§8.155 C2" "§8.155 C3"`. No line cites any claim by exact reference. Only section-only lines appear: change-log L250–251, L254–255; map L328–329; BOOK-OUTLINE L218; §8.155 L3. Dispositions for those lines:
- Change-log rows L250 and L251 are drafts. They are history and stay.
- Change-log row L250 states "aggregation and continuity claims too strong". Row L254 corrects it. Both stay.
- Change-log rows L254 and L255 are history and stay.
- Map L328 follows D2-14, D2-15 and D2-18.
- Map L329 follows D2-02, D2-06, D2-07 and D2-19.
- BOOK-OUTLINE L218 states no claim and stays.
- Index, map and Block 11 lines follow as listed in each finding's R3 column.

## 10. Out-of-scope observations (one line each)
- §8.145 C3's "the corpus records almost no links" carries the same kernel-only scope as D2-14.
- THEORY-MAP L505: "tool reports 8 and lists the same 13 names, stale" is unexplained.
- BOOK-OUTLINE L218 status will need an update at settlement.

## 11. Summary
1. §8.154 and §8.155 are mostly sound. Every cited source line I checked is right (D2-16 and D2-15 aside). The mathematics of C2 is correct. SEQ is sound. R1 and the mechanical checks are clean.
2. One high finding (D2-01): the cited home §8.148 C1 maps "not represented" with "not attested", not apart from it, so the sentence about S0589's two kinds of zero contradicts its home.
3. The largest cluster is dropped qualifiers in restatements:
   - the "within T10-11" limit (D2-04);
   - "unclear" in "boundary of knowledge" (D2-03);
   - the book's census as a re-check of AMS's snapshot, not an independent replication (D2-02);
   - §2.7's Int mark on the AI-stage claim (D2-07);
   - the kernel-only scope of "unlinked" (D2-14).
4. D's mapping needs two more qualifiers: independence holds for the recorded fields, not the answers (D2-05), and D has no supersession and no validity on evidence entries (D2-06).
5. Four attribution and ID errors: S0508 for 110525 (D2-11), §8.141 C2 (D2-12), the S0594 arrivals (D2-10) and a non-slip listed as a slip (D2-16).
6. Missed homes: §1.16.1 (D2-09), §8.04 (D2-13).
7. The "weaker inverse claim" has no stated referent and its proof has a hidden premise (D2-17).
8. Tool Part A: 12 flags, 4 confirmed (all minor), 8 false alarms. Part B found 4 outside sentences; hand checks found drops the tool missed.
9. Role tags are right at the main-role level. Labels are right.
10. No critical finding.
Process independence: I saw no other reviewer's report; independence is of process, not of person.

## 12. Files opened and commands run

**Files opened (full paths under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/ unless shown; "…/review/" = knowlegeos_manual_theory_20261018/06-theory/manuscript/review/; "…/book/" = knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0571-S0596/BOOK-UNDER-REVIEW/06-theory/manuscript/; "…/tools/" = knowlegeos_manual_theory_20261018/tmp/tools/)**
- …/review/CONSOLIDATION-S0571-S0596/{COMMISSION-D2.md, REVIEWER-NOTE.md, SCOPE.md}; knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md; …/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md.
- Inventories: …/review/C160-S0583-S0586/STEP1-INVENTORY-B.md; …/review/C161-S0587-S0596/STEP1-INVENTORY-W1.md and STEP1-INVENTORY-W2.md.
- Book sections: …/book/chapter_08/08.154-…md, 08.155-…md (full); 08.00-index.md (rows by grep, L169–170 by sed); 08.99-change-log.md (L250–251, L254–255); chapter_08 files for §8.06, §8.23, §8.26, §8.28, §8.31, §8.39, §8.84, §8.94, §8.121, §8.127, §8.137, §8.139, §8.140, §8.141, §8.142, §8.143, §8.144, §8.145, §8.146, §8.148, §8.149, §8.150, §8.151, §8.152, §8.153 (headers, selected lines, grep); chapter_01 01.13 and 01.16; chapter_09 09.10, 09.13, 09.15, 09.18, 09.20; chapter_02 02.07 (grep and selected lines); THEORY-MAP.md (L326–329, L505); BOOK-OUTLINE.md (L200–218); SUMMARIES/08.SUMMARY.md (L21, L297–360).
- Sources: brainstorming/kernel/00_CENSUS.md; brainstorming/kernel/classification/contradiction-map.md; brainstorming/kernel/20260825-192931-critical-analysis-of-the-senior-mathematical-judgment.md (L1–480; L466–472 and L940–946); reviews/kernel/session1/S1-F001, S1-F002, S1-F003, S1-F004; reviews/kernel/session2/S2-F001, S2-F002, S2-F003, S2-F004, S2-F006, S2-F007 (all whole).
- Selected lines only: 20260825-192351-relational-logical-structure-…md (S0581: L9, L1425–1455, L1495–1515); kernel/classification/dependency-map.md (S0552 L14–18); kernel/synthesis/README.md (S0553, grep); 20260819-205757-ddd-correction-verification-verdict.md (S0162, grep for L118).
- knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (head, grep and awk by S-ID and filename).
- Not opened: the harness-persisted output file of the malformed command.

**Commands and searches**
- `ls` on the copy root and a chapter path (deviation 1); the malformed `ls | head -0` and multi-file grep (deviation 2).
- Tools, all with `--root <copy>` from the first call: `qualifier_check.py --section 08.154 --section 08.155`; `register_home_check.py`; `undefined_terms.py --no-corpus --scope 08.154`, then `--scope 08.155` (a second `--scope` in one call did not take); `corpus_quote_check.py` on the two section files; `mechanical_checks.py --files` the two section files; `inbound_citations.py` on the five claims; `book_search.py` for "8.154", "8.155", "§8.154", "§8.155", "§8.151", "§8.152", "§8.153", "search miss". Outputs are in /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/b0d250d8-6877-4324-94c1-505e1b63cf08/scratchpad/cons-D2/ (qual.txt, r1.txt, r2.txt, r2b.txt, quote.txt, mech.txt, r3.txt, names.txt, f806, f828, f831).
- `grep`, `sed -n`, `cat -n`, `cut` and `awk` on the named files above, one file at a time, with no recursive search.
- A marker-count loop (`grep -n -o`) over the §8.155 file for W1-nn and W2-nn.
- No git commands, no outside service, no edits.
