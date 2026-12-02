CONSOLIDATION S0622–S0647: REPORT D

## 0. Starting context (D-T1)

- **Instruction files I was given:**
  - the user-global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (the PublicDigit voting platform);
  - the project .claude/CLAUDE.md (EP-01, DDD discipline, session and commit rules).

  I used none of them for content. Their session-log and commit duties do not apply to a read-only reviewer.
- **Repository state shown to me:** git status on the branch election-flow-updated. Not used.
- **Recent commit subjects shown:** among them b601e575f "consolidation S0622–S0647 frozen copy" and 4293ca241 "…briefs; summary block 13; rotation row; counts". I used them only to know that the copy exists. They shaped no finding.
- **Other injected text:** the reviewer agent prompt and the dispatch (used as my commission); MCP server instructions and the attribution reminder (not used); and a coordinator message saying the usage limit had reset and asking me to continue (procedural only).

**Access deviations, disclosed:**
- (a) I ran `ls` on the copy root, on `BOOK-UNDER-REVIEW/06-theory` and on `06-theory/manuscript`. These were top-level directory listings of a book folder. They showed file names only; I opened nothing I may not open from them. The listing showed the name BASELINE-REVISIONS.md, which I did not open.
- (b) I opened S0916 L80–95 and ran one grep in it, to check the quotation in §8.176 L33. S0916 is "match" on the allowed list. Its S-ID lies in the range S0648–S1332, which SCOPE §2.4 lists under "Never". The wording there may confine that range to session1/session2 files; I could not decide this. **No finding relies on S0916's text:** F-04 rests on the tool's NOT FOUND and on §9.10.9 of the copy.
- (c) I read my own persisted tool output from the harness's tool-results folder.

Nothing in 00-access/ was opened. No git history was used. No other reviewer's report was seen. No working-book file was opened.

## 1. Summary (at most 15 lines)

1. All eight sections, §8.172–§8.179, were read in full. Each reconstruction is faithful to its source on the anchors I checked (about 150 line anchors across S0637–S0647, S0392, S0393, S0395, S0372, S0373, S0397 and S0611).
2. No critical finding.
3. One high finding, F-06. The §8.178 [Ded] concludes "neither necessary **nor sufficient**" for placement. The "not necessary" half does not follow, because the book's candidate rule is only-if. That half is restated in the title, the index row, the map line and the summary.
4. **Homonym misread (F-01).** §8.173 C1 says that S0638 (A) "also reads removal as placement". (A) says "a strong Kernel candidate" (L391). It is (B) that says "belongs in the Kernel" (L846). The window's own inventory recorded this difference.
5. **Wrong home pointer (F-02).** §8.175 C2 cites "§8.97 C1" for "the trivial case does not apply". That text is at §8.97.3 L76, a coverage subsection.
6. **Condition dropped (F-03).** The §8.175 C1 header and summary block 13 drop premise (iv), "if the ADR's kernel is the whole system's", which the title, index row and map line carry. The challenge line says the verdict holds "as written" regardless, which conflicts with the title's "if".
7. **Quotation (F-04).** §8.176 L33 quotes "knowledge time" [S0916 L87]. The quote tool reports NOT FOUND; per §9.10.9, L87 carries the question, not the term.
8. **Stale labels (F-05).** "(draft)" remains on §8.175 in §8.174 and on §8.178 in §8.176, both now settled. These are forward uses in SEQ order.
9. **Dropped qualifiers found by hand (F-07, F-08).** "in form" is dropped for expansion in the §8.176 index row and map line. Summary block 13 drops "over D" (§8.173) and "not yet adopted" (§8.176, §8.178). The tool found none of these.
10. **Home caveat not carried (F-09).** §8.179 refutes "most precise" with "S0231 typing more", without §8.40 C1's caveat that S0231's own lists disagree.
11. **Reconstruction miss (F-10).** §8.175.2 omits S0642's internal tension: removal is a "fifth formulation of the retraction question" (L60) and also "distinct from … retraction" (L86–87).
12. **Qualifier tool:** 43 flags; 1 confirmed in part, 42 false alarms. Six hand-found drops, none flagged by the tool.
13. **Mechanical checks:** 854 references resolved, 0 unresolved; no duplicate section numbers; quote check 1 NOT FOUND (F-04); R1 0 flags.
14. **Coverage:** no loss of theory. There are minor omissions: S0638 Track B and C; S0638 (B)'s substrate list without provenance; S0643 L35 and L317.
15. **Independence:** process independence only, from a reviewer of the same model family as the Professor. I did not see D2's report.

## 2. Findings

Fields of SCOPE §2.8 for every finding:
- **Window:** C178–C185, as in each row.
- **Source:** as stated in each row.
- **Text:** S = settlement text, D = draft text, as marked.
- **Place:** reconstruction subsection (§.2) or claims, as stated.
- **Role tags:** not assessed against the criteria file, which I did not open (budget). The tags as given look consistent with the sections' own role lists.

| ID | Section | Finding | Sev | Evidence | Correction | R3 | Window · source · text · place · class |
|---|---|---|---|---|---|---|---|
| F-01 | §8.173 C1 (L30, "(A) also reads removal as placement") | (A) says failure makes provenance "a strong Kernel candidate" (S0638 L391), not that it is placed in the kernel. In the book's sense, a candidate is "not yet adopted" (RESEARCH-PURPOSE L48–54). Only (A)'s negative branch, Θ ∉ Kernel (L404), is a placement. "Belongs in the Kernel" is (B)'s, at L846. §8.176 C1 L35 repeats the reading ("which §8.173 C1 reads as placement"). | normal | S0638 L391, L404, L846; C179 inventory item 6 and its table ("strong Kernel candidate" against "belongs in the Kernel") | "(A) reads failure as candidacy (L391), in direction with placement; it reads success as exclusion, Θ ∉ Kernel (L404); (B) reads failure as placement (L846)." Amend §8.176 L35 to match. | 15 claim lines. §8.176 L35: correct. §8.178 L36, L43, L44: unaffected (they cite the substrate and neutrality parts). Index and map rows: unaffected. | C179 · S0638 · S (W-05) · claims · homonym misread (the candidate sense) |
| F-02 | §8.175 C2 (L37; header "§8.97 C1"; change-log row L290 "§8.97 C1") | "As §8.97 C1 holds for S0373's programme ('the trivial case does not apply … since it names commands')": this text is at §8.97.3 L76 ("Coverage, and what this window does not use"). §8.97 C1 (L32–37) does not contain it. | normal | §8.97 L32–37 and L76 of the copy | Cite §8.97.3 (L76). Keep §8.97 C1 only for S0373 L42. | 10 claim lines on §8.97 C1. §8.175 L26 (S0373 L42): unaffected, correct home. L33, L37, title, index, map: correct the pointer. Change-log L137: unaffected. | C181 · S0642/S0393 · S (W-02) · claims · home misapplied (a pointer) |
| F-03 | §8.175 C1 header (L25); summary block 13 (L373 of 08.SUMMARY); challenge line L48 | The [Ded] needs premise (iv) (L27: "as written, and on premise (iv)"). The title, index row 190 and map L349 carry "if the ADR's kernel is the whole system's". The C1 header and the summary state the result unconditionally. L48 says "the verdict holds 'as written' because the question names no operation", which contradicts its own conditional. Note S0641 L76: "within KnowledgeCore". | normal | §8.175 L1, L25, L27, L48; S0395 L32–33; S0641 L76 | Add "on premise (iv)" to the C1 header and to the summary. Restate L48: "the verdict holds as written on premise (iv); under the rival it is not shown". | 3 claim lines (§8.176 L35 cites the "only-if reading"; §8.178 L31 carries "on premise (iv)"; change-log L293): unaffected. | C181 · S0641 · S · claims · dropped qualifier (a condition) and a derivation stated beyond its premise |
| F-04 | §8.176 C1 L33 | `"knowledge time" [S0916 L87]` fails the quote check (NOT FOUND). §9.10.9 (L260) quotes S0916 L87 as the question "When did the system become justified in accepting it?" and names the axis in prose. | normal | `corpus_quote_check.py` output; §9.10.9 L260 | Remove the quotation marks: "the corpus's third axis, knowledge time, recorded at §9.10.9 [S0916 L87]", or quote L87's question. | §8.176 C1: 1 claim line (§8.178 L1, title), unaffected. | C182 · S0916 via §9.10.9 · S (W-05–W-07) · claims · other (quotation) |
| F-05 | §8.174 L20, L27, L39; §8.176 L39, L65 | Stale text. "§8.175, draft" and "§8.178 (draft)" name sections now settled. §8.172 L3 shows the house form for this case ("a draft at drafting and settled since"). In SEQ terms these are forward uses: §8.174 uses §8.175's result in its falsifier; §8.176 uses §8.178's intersection. | normal | the copy's status lines of §8.175 and §8.178 ("settled") | Use the settled-since form, or drop the forward use from §8.176 L39. | §8.175 section-only lines L20, L27, L39 of §8.174: correct. | C180, C182 · S0639/40, S0643 · S · claims · other (stale text; SEQ) |
| F-06 | §8.178 C2 [Ded] (L44); title L1, index 193, map L352, .6 L66, summary L376 | "Neither necessary nor sufficient for placement in the book's sense of candidate". "Not sufficient" follows from premise (i): an element in the intersection may be delegable. "Not necessary" needs an element outside the intersection that is placed. Premise (i) is only-if (RESEARCH-PURPOSE L54; the only-if reading settled at §8.175 C1, as §8.176 L35 cites), so nothing in the premises establishes placement. The text itself concedes "though necessity is not placement (i)". The conclusion exceeds its steps. | high | §8.178 L44; RESEARCH-PURPOSE L48–54; §8.176 L35 | Restate as "not sufficient for placement; that the intersection is necessary is not shown either way, an element outside it may be necessary for Req (ii)". Or add an iff premise, which the book has not adopted. | 3 claim lines (§8.179 L1, L33, L40, all on "known by the system"): unaffected. Section lines §8.176 L39 ("as the intersection does at §8.178"): reassess. Map L352, index 193, summary L376, title, .6 L66: correct. | C184 · S0645 · S (W-03) · claims · derivation: conclusion beyond its steps |
| F-07 | Index row 191, THEORY-MAP L350 (§8.176) | "Expansion the append" drops the title's and body's "in form" (L1 "expansion in form an append"; L32 "EXPAND, in form an append"). Not flagged by the tool. | normal | §8.176 L1, L32 | "expansion in form an append" | — | C182 · S0643 · S · index/map · dropped qualifier |
| F-08 | 08.SUMMARY block 13, lines for §8.173, §8.176, §8.178 | (a) §8.173: "ill-posed for a participant's epistemic state" drops "over D" (body L30: "ill-posed over D"). This widens the scope. (b) §8.176 and §8.178: "in the book's sense of candidate [Ded]" drops "(RESEARCH-PURPOSE, not yet adopted)". "Not adopted" is in the K12 set, and the index and map rows carry it. (c) §8.177: "revocation the nearest act [Ded, in D_S]" attaches the Ded label to the wrong result; the [Ded] is "two record states in form". | normal | block 13 L371, L374, L376, L375 | Restore "over D", "(not yet adopted)" and "two record states in form [Ded, in D_S]". | summary lines only; not cited | C179/C182/C183/C184 · S · summary · dropped qualifier |
| F-09 | §8.179 C1 (L28) and .6 (L57) | "Most precise" is refuted by "S0231 typing more". The home §8.40 C1 carries a caveat: "the source's own lists disagree… Only 'never existed' and 'destroyed' are stable across the lists." More kinds is not more precision. "Every other document treats absence as one thing" is refuted soundly. The ranking "most precise" is only shown not to hold by count. | normal | §8.40 L36–37 (caveat W-07) | "'every other document' not holding (S0231 types absence, §8.40 C1); 'most precise' a ranking, not shown, S0231's typing inconsistent across its lists (§8.40 C1 caveat)". | §8.179 C1: 0 claim lines; map L353, index 194, outline L220 (section-only): correct the map and index wording. | C185 · S0646 · S (W-04) · claims · missed qualification of a home |
| F-10 | §8.175.2 (reconstruction, S0642) | It omits S0642's own tension. Removal is "a fifth formulation of the retraction question" (L60–62), yet its DDD reading calls it "distinct from withdrawal, supersession and retraction" (L86–87). The claims (L38) and the withdrawn .6 entry depend on L86–87, which the reconstruction never records. | normal | S0642 L60–62, L86–87; C181 inventory item 8 | Add L86–87 and the tension to §8.175.2 "Tensions within the sources". | none | C181 · S0642 · S · reconstruction · reconstruction miss: limitation or tension omitted |
| F-11 | §8.177 references (L65) against header (L3) and body | The body cites S0397 L797, L823, L825, L857 and L978, and the header names L945–1017. The references row lists "L776–870" and omits L945–1017, so L978 is outside the listed lines. | normal | §8.177 L3, L34, L65 | Add L945–1017 (and L1141, L2360 for the headings) to the references row. | none | C183 · S0397 · S · references · other |

**Out-of-scope observations, one line each:**
- BOOK-OUTLINE L220 names "the spot-check findings the Principal added (2026-12-02)", which SCOPE.md does not list. I could not verify it.
- BOOK-OUTLINE L188 heads the rotation section with v1.3/v1.4; v1.5 is now in force.
- BOOK-OUTLINE L220 states "read by two reviewers on different models" as fact. Rulebook §12 says conformance is not verified.

## 3. Coverage against the inventories

| Inventory item | State | Loss of theory |
|---|---|---|
| C178 1–13, 15 (lenses, branches, vote count, lineage, enforcer, lists, conditional exclusions, max bound, facts, ranking, re-assertion, new members) | covered | — |
| C178 14 (God-Service risk; lens roles) | justifiably excluded: records, §8.102.3 | none |
| C178 10, fact 2 (identity immutable) | missing, minor | none (§8.102 C3) |
| C179 1–7, 9, 12, 13, 15 | covered | — |
| C179 6 (candidate against belongs) | distorted (F-01) | small |
| C179 8 (bitemporal; whether A "knew" at 11:30) | covered in part (Q1 valid time and cut) | none |
| C179 10 (the filtration has no participant index); 5 ("P" a homonym) | missing; source defects | none |
| C179 11 (Track B knowledge space, Track C extraction concepts) | missing in .2 (only "five tracks") | minor |
| C179 14 ((B)'s substrate omits provenance, L815–822) | missing | minor |
| C180 1–6, 11, 12 | covered | — |
| C180 7–10 (thematic arcs and reversals in titles) | justifiably excluded: titles only, skim | none |
| C181 S0641 1–11, 13 | covered | — |
| C181 S0641 12 (KnowledgeCore against F007's Knowledge Context) | missing | minor |
| C181 S0642 1–14 | covered, except item 8's internal tension | F-10 |
| C182 1–14 | covered | — |
| C182 6 (common structure of knowledge across theories, L35) | missing | minor |
| C182 8 (L317, temporal databases as research) | missing | minor |
| C183 1–15 | covered; 14 (source count defect) covered in Tensions | — |
| C183 4 (adjacent to v1.1 "unknown ≠ absent ≠ false", L74–75) | missing | minor |
| C184 1–15 | covered (the L807–815 slip is in Tensions) | — |
| C185 S0646 1–13 | covered | — |
| C185 S0646 14 (seventh collision unaccounted) | missing; source defect | none |
| C185 S0646 15 (outside benchmark) | justifiably excluded (Ext not opened) | none |
| C185 S0647 1–15 | covered | — |
| C185 S0647 9 ("I draw none") | covered in part: §8.179 maps acknowledgment to adoption via §8.109.3 and notes that this changes the source's sense | none |

Each reconstruction subsection holds no book home. On window administration: §8.174.2's "(compared in this window)" and "(W, appendix A1)" are window administration inside a reconstruction, minor. The status lines carry draft hashes, which is house style (OQ-5 open).

## 4. Qualifier check

**Index rows and map lines, checked by hand before reading the tool:** rows 187–194 and map L346–353. Drops found: F-07 (row 191 and L350). All other qualifiers are carried, including the condition (iv) for §8.175 and "for Layer 1 only". Row and map L529 (counts): not checked (no read-only tool to confirm 608).

**Part A, disposition of the 43 flags:**

| Flags | Disposition | Reason |
|---|---|---|
| §8.173: 20 R flags (map L350, L352; summary L371; §8.176 L29, L35; §8.178 L1, L34, L36, L44) | false alarm ×20 | The map lines are other windows' lines matched by overlap. The summary omits the qualified results rather than restating them bare. §8.176 L35 carries "over D". The §8.178 lines cite other parts of §8.173 C1. (The real summary drop, "over D", was not flagged: F-08a.) |
| §8.175: 7 (summary L373 "not shown"; §8.178 L31 ×2; §8.177 L36; §8.179 L28 C; §8.179 L34) | false alarm ×7 | The summary omits "first" rather than restating it. §8.178 L31 carries "on premise (iv)" and "alone". §8.177 L36 cites the gloss. §8.179 L28 and L34 cite correctly. (The real drop, premise (iv) in the summary, was missed: F-03.) |
| §8.176: 2 ("for one lineage", summary L374 and §8.178 L34) | false alarm ×2 | Omitted, or carried "in direction". |
| §8.177: summary L375 "in form" | **confirmed, in part** | The [Ded, in D_S] label is attached to the wrong phrase, and "in form" is lost (F-08c). |
| §8.177: summary L375 "in direction" | false alarm | The phrase is omitted. |
| §8.178: 11 (summary L376 ×5; §8.179 L1, L33 ×3, L40) | false alarm ×11 | Results omitted, not restated. §8.179 carries "conditionally". |
| §8.179: summary L377 "in form" | false alarm | "Adding names, not tests" is §8.105 C1's verdict, correctly restated. |

**Tally:** 43 flags; 1 confirmed in part; 42 false alarms. Hand-found drops: 6 (F-03 summary, F-07 ×2, F-08a, F-08b ×2). The tool found 0 of them.

**Part B (for each qualified claim, its body sentences stating an agreement, existence, decision or scope, marked inside or outside the claim's qualifier):**

The table shows the key sentences of each qualified claim, not every sentence; full coverage was not possible within the budget.

| Claim | Body sentence (quoted) | In/out |
|---|---|---|
| §8.172 C1 | "Agreed in sense (a) of admission…" (L31) | inside |
| §8.172 C1 | "*Open, as §8.102 C2.*" (L30) | inside |
| §8.172 C1 | "*'Still without argument' holds of the source; a reason in the book, in direction.*" (L34) | inside |
| §8.172 C1 | "*A must-never; reported.*" (L36) | inside |
| §8.173 C1 | "*No counterpart; an agent's state; D's standing in the kernel conditionally on CE's placement.*" (L27) | inside |
| §8.173 C1 | "*In form for recorded acts and evidence, contested under the recording premise…*" (L28) | inside |
| §8.173 C1 | "*In part.*" (L29) | inside |
| §8.173 C1 | "*(i) in form, for D's questions…; (iii) holding for necessity relative to the rest kept…*" (L30) | inside |
| §8.173 C1 | "(A) also reads removal as placement" (L30) | **outside: F-01** |
| §8.173 C1 | "*In direction; the minimum not shown unique*" (L31) | inside |
| §8.175 C1 | "*agreement in form*" (L26) | inside |
| §8.175 C1 | "*The question names only preservation: as written, and on premise (iv), refuse-all meets it*" (L27) | inside |
| §8.175 C1 | "the verdict holds 'as written' because the question names no operation" (L48) | **outside: F-03** |
| §8.175 C1 | "*Agreement in direction*" (L28, L29) | inside |
| §8.175 C2 | "*'The corpus's own safeguard' agreed for Layer 1 only.*" (L35) | inside |
| §8.175 C2 | "*The slogan alone met by refuse-all; the tree not.*" (L37) | inside |
| §8.175 C2 | "*Agreement in direction* with S0642's 'distinct'" (L38) | inside |
| §8.175 C2 | "A record, *agreed*" and "*in part*" (L39) | inside |
| §8.176 C1 | "*Two have kinds of their own within D…*" (L32) | inside |
| §8.176 C1 | "*In part, on the authority axis, for standing only*" (L33) | inside |
| §8.176 C1 | "*does not follow in the book's sense of candidate*… sufficiency bounds a kernel from above only" (L35) | inside |
| §8.176 C1 | "*Agreement in direction*" (L36–38) | inside |
| §8.176 C1 | "agree in direction … for one lineage" (L39) | inside |
| §8.177 C1 | "*Agreed in part*" (L34) | inside |
| §8.177 C1 | "*In form, for revocation, the nearest act on a claim*" (L36) | inside |
| §8.177 C1 | "*Context in identity within D for entries, a divergence for items*" (L37) | inside |
| §8.177 C1 | "*Agreed in direction*" (L39, L40) | inside |
| §8.178 C1 | "*In direction with the 144 names only*" (L28) | inside |
| §8.178 C1 | "*Agreed in direction.*" (L30) | inside |
| §8.178 C2 | "*Agreement in direction* only that…" (L36) | inside |
| §8.178 C2 | "*A relation in form with evidence entries; its evaluation in a regime a divergence for the class.*" (L38) | inside |
| §8.178 C2 | "*In part*" (L39) | inside |
| §8.178 C2 | "*In form for Req's core, given recorded versions, except after a recorded loss.*" (L40) | inside |
| §8.178 C2 | "*neither necessary nor sufficient for placement*" (L44) | inside the qualifier; derivation defect F-06 |
| §8.179 C1 | "*Agreement in form*" (L26) | inside |
| §8.179 C1 | "agrees *in part*" (L27) | inside |
| §8.179 C1 | "agrees in direction" (L29, L30) | inside |
| §8.179 C2 | "*A must-never on any decision procedure, agreed in direction; decidable … within D for D's clauses, given its inputs; not enough alone.*" (L34) | inside |
| §8.179 C2 | "*In part*" (L37) | inside |
| §8.179 C2 | "*In form with an adoption given or withheld…*" (L40) | inside |

## 5. Checklist (REVIEWER-NOTE item 11)

| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| §8.172 C1 | No. Lineage uses the settled form ("not shown independent; a presumption of shared lineage", W-07). The homonyms (CON-0211; "boundary") are handled. | L30–33 |
| §8.173 C1 | One homonym (the candidate sense): F-01. The [Ded] premises are stated (W-12). Lineage is in the settled form. | L30, L33 |
| §8.174 C1 | No. Stale labels: F-05. | — |
| §8.175 C1/C2 | Wrong home pointer: F-02. Condition dropped: F-03. The removal against tombstone and end-of-standing homonym (§9.18.7) is handled with a rival. "Boring" is one voice, in the settled form. | L33–38 |
| §8.176 C1 | No missed home. Quotation: F-04. | — |
| §8.177 C1 | No. The withdrawal homonym is handled (§8.88 C5); lineage is in the settled form. | L34, L36 |
| §8.178 C2 | The [Ded] concludes beyond its steps: F-06. Neutrality is carried from §8.173 C1. | L43–44 |
| §8.179 C1 | The home's caveat is not carried: F-09. The counter-correlate homonym is handled. | L28 |
| §8.179 C2 | No. The trivial case is handled; standing is checked (THEORY-MAP L7). | L34 |

- **Standing:** no adviser's reply is given the standing of an act. "No act shown" is carried throughout.
- **Anchors:** about 150 line anchors were checked against their single sources. All hold, apart from F-04 and F-11.

## 6. R2 (`--scope 08.172-08.179`; 1 tier-A candidate and about 170 tier-D candidates, each judged)

- **Tier A, "Layer-1"** (§8.175 L19): S0642's own label (S0642 L39, L112), glossed in place as "observation instruments". Defined in context; no change.
- **Term-like tier-D words, each defined in place or by a cited home:**
  - *retraction* and *claimant*: the homonym of §8.88 C5, glossed at §8.175 L38;
  - *refuse-all*: §9.19 T7;
  - *delegability*: RESEARCH-PURPOSE test 3;
  - *knowledge-attribution*: F13a and S0638 L83;
  - *liveness*: §8.143 C2 and §9.18, cited homes, not opened by me;
  - *regime-neutral*, *anti-reasoner*, *counter-correlate*, *nine-family*, *union-type* (glossed at §8.178.4), *enforcer* (sense (a), §8.102 C1), *evidence-base*, *stratification*, *suffix* and *kernel-review*: each glossed in its section, mostly in the source's sense;
  - *satisfiability*, *substitutable*, *vacuity*, *locus-relative*, *belief-revision*, *belief-set*, *modal*, *testimony*, *safety*, *luck*, *epistemology* and *neutrality*: standard technical words, used in their ordinary technical sense.
- **All remaining tier-D candidates** (for example ability, agreeing, answering, circular, combine, comparison, demand, filename, hour, listing, maximum, objection, plain, stamp, vote, worklist): ordinary English words; no definition is needed.
- **Result:** no R2 finding.

## 7. Other items of the commission

- **THEORY-MAP L346–353:** each line restates its index row word for word. Defect: F-07 (L350). L529: not checked.
- **SUMMARIES/08.SUMMARY.md row 13 (L23):** correct. **Block 13:** defects F-03 and F-08. The block's lineage preamble is consistent with the sections.
- **BOOK-OUTLINE L220:** the rotation (Ch. 4 and Ch. 5, fourth cycle, last full review at S0453–S0477) and the design are stated correctly, with the out-of-scope notes in §2.
- **SEQ order of §8.163–§8.179:** in order, except the two forward uses in F-05.
- **Coverage of my sections:**
  - read in full: §8.172–§8.179; index rows 187–194; change-log rows 287–294; map L346–353; summary L23 and L355–377; outline L188–222.
  - not covered: the role-tag check against the criteria file (budget); every Part B sentence (only key sentences are tabled above).

## 8. Files opened

- **Commission files:**
  - REVIEWER-NOTE.md, SCOPE.md and COMMISSION-D.md (consolidation folder);
  - 03-methodology/REVIEWER-INSTRUCTIONS.md and RULEBOOK-v1.5.md;
  - the STEP1-INVENTORY-W1.md of C178, C179, C180, C181, C182, C183, C184 and C185.
- **In the copy (BOOK-UNDER-REVIEW/06-theory):**
  - chapter_08 sections 08.172 to 08.179 (whole);
  - 08.00-index.md (L170–196);
  - 08.99-change-log.md (L287–294);
  - 08.97 (grep, L3–102);
  - 08.40 (L30–38);
  - THEORY-MAP.md (L1–12, L345–354, L529);
  - RESEARCH-PURPOSE.md (L40–60);
  - SUMMARIES/08.SUMMARY.md (L23, L355–377);
  - manuscript/BOOK-OUTLINE.md (L188–222);
  - chapter_09/09.19 (grep T7/T9; L36);
  - chapter_09/09.18 (L36, L64–70, L111–114);
  - chapter_09/09.10 (L255–262).
- **Corpus (on the allowed list):**
  - S0637, S0638, S0641, S0642, S0643, S0644, S0645 (L1–262, L300–340, L430–500, L705–723, L767–772, L800–825, L996–1070), S0646 and S0647, read whole unless lines are given;
  - S0639 and S0640, by computation (counts, suffix);
  - S0392 (cited lines);
  - S0611 (L40–50);
  - S0393 (L5–79, L346–359);
  - S0395 (L20–101);
  - S0372 (L54–62);
  - S0373 (L40–44);
  - S0397 (cited lines and a URL count by part);
  - S0916 (L80–95 and one grep; see the disclosure in §0).
- **Other:** CORPUS-ALLOWED.tsv (greps); my own tool-output file in the harness tool-results folder.

## 9. Commands and searches run

- `ls` of the copy root, `06-theory` and `manuscript` (disclosed in §0).
- Tools on the copy, each with `--root` from its first call:
  - `register_home_check.py`;
  - `qualifier_check.py`, sections 08.172–08.179;
  - `undefined_terms.py --no-corpus --scope 08.172 …` (only the first scope was taken), then `--scope 08.172-08.179`;
  - `undefined_terms.py --help`;
  - `mechanical_checks.py --files` (the 8 files);
  - `corpus_quote_check.py` (the 8 files);
  - `inbound_citations.py` for "§8.173 C1", "§8.175 C1", "§8.175 C2", "§8.178 C2", "§8.176 C1", "§8.179 C1" and "§8.97 C1".
- `book_search.py` on the copy:
  - `--help`;
  - "^##+ *9\.19\.6", "^##+ *9\.18\.7", "trivial case does not apply", "^##+ *8\.97\.3";
  - "S0916";
  - "not reduced to its ingredients", "minimal record over which any epistemic regime", "superseded by the trajectory|composite of acts";
  - "prior, destroyed", "limitor";
  - "\*\*G6", "G6[^0-9]";
  - three regex searches on C4, C2 and "U only in the authority record".
- `grep` on CORPUS-ALLOWED.tsv for S-IDs and paths.
- `grep -n` in §8.97, §9.19 and S0916.
- `sed`, `awk` and `cat -n` over the files listed in §8.
- Python (`-I`) computations: the suffix and distinct-slug counts of S0639/S0640, a check of the listed names against the allowed list, and URL counts per part of S0397.
- `md5sum`, `wc` and `od` on S0639/S0640.
- Outputs in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/52b12e1f-879d-4d05-a010-cbb3cc50a6c7/scratchpad/consD/`: r1.txt, qual.txt, r2.txt, r2b.txt, mech.txt, quote.txt, inv2.txt, and r3-*.txt (the full R3 lines).
- No globs over book or corpus folders, no recursive search, no git, no edits, no commits, no outside services.

Independence: process independence only, from a reviewer of the same model family as the Professor.
