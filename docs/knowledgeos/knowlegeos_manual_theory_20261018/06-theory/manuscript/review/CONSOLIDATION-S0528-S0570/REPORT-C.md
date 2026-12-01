CONSOLIDATION S0528–S0570: REPORT C

## 0. Starting context (D-T1)
| Item | Content | Used? |
|---|---|---|
| Agent system prompt | Independent reviewer: read-only, open only allowed files, list every file and command | Yes: for my access conduct and the closing list |
| Global `~/.claude/CLAUDE.md` | Notes on the SDK and model IDs | No |
| Project `CLAUDE.md` and `.claude/CLAUDE.md` | Voting platform; EP/DDD process; methodology freeze; session, plan and commit duties | No. Those duties do not apply to a read-only reviewer, and I wrote nothing in the repository |
| Git status snapshot | Branch `election-flow-updated`; many modified files, including a lane `START-TIMES.tsv` | No |
| Recent commit subjects | Five (an access-record entry, PBDIGIT-433, EKS-119/120) | No |
| MCP server notes, attribution reminder, environment notes | Tool notes | No |
| Dispatch message | Commission path, copy, scratch directory | Yes: as the dispatch |

**Access deviation (A6, minor).** At the start I ran `ls` on the copy's root and on `<copy>/06-theory`. That is a directory listing over book folders, which the commission forbids. It showed only top-level names: 06-theory, tmp, CONCEPT-REGISTER.tsv, EXTERNAL-SOURCES.md, manuscript, PRINCIPAL-TESTIMONY.md, RESEARCH-PURPOSE.md, THEORY-MAP.md. I used none of it. After that I found every file only through the index, `book_search.py` hits or the allowed list. I reached nothing in `00-access/`, no sealed or working files, and ran no git command.

## 1. Findings
Every finding: severity **normal**. The source lines and book lines cited were checked by me in the source or in the copy unless marked otherwise.

| ID | Section | Finding | Evidence (verified) | Correction (recommendation) | R3 lines and disposition | Window | Source | Settlement or draft text | Provisional form and subsection | Role; tag right? |
|---|---|---|---|---|---|---|---|---|---|---|
| C-01 | §8.144 C1 L78 | "revocation, which ends a grant or adoption": a revocation has an **item** field and ends adoptions only. A grant ends by a **grant ending** or a consumption. | §9.13 L31 (revocation: actor, cited bases, item, scope, act time); L33 (grant ending: … grant …); L34 (consumption ends the grant) | "onto revocation, which ends an adoption's standing from its act time on (§9.13 L31), or for a grant a grant ending (§9.13 L33)" | 08.148 L38, L41: unaffected. Index L159, THEORY-MAP L318 ("contraction maps to revocation or ewdr"): unaffected | C150 | S0528 L329 | settlement (W-07–W-09) | no | mapping, application; right |
| C-02 | §8.145 C1 L84; homonym L49; §8.145.1 item 3 (L64); §8.145.6 L143 | The ways a standing ends are listed as revocation, annulment or lapse. Grant ending and consumption are missing, although C1 says most of S0534's examples take the **grant's** form (a holder's status). | §9.13 L33–34; §8.145 L81 | Add "for a holder's grant, a grant ending or a consumption (§9.13 L33–34)" | 08.147 L53, 08.149 L64: unaffected. THEORY-MAP L319: unaffected | C151 | S0534 L1133 | settlement (W-02) | no | [Int] supporting/viewpoint; right |
| C-03 | §8.144 C1 L69, C2 L85 | Role tag in the wrong claim: "S0528's … three-level architecture, application" sits in C1's tag. The three levels are claimed in C2 (L86, L94), and C2's tag leaves them out. | the two headings | Move "and three-level architecture" from C1's tag to C2's tag | none | C150 | S0528 L685–720 | settlement (W-25) | no | application; **wrong placement** |
| C-04 | §8.144 C3 heading L101; index L159; THEORY-MAP L318 | The label is weakened in the pointers: the section says "[Ded, with an Int step]" ("regime" read as u); the index says "[Ded, restricted]" and the map says "[Ded]". | L101, L110; index L159; map L318 | Add "with an Int step" to index L159 and to map L318 | none beyond these two | C150 | S0530 L150, L463 | settlement (W-02) | no | [Ded] supporting/viewpoint; right |
| C-05 | §8.146 title L1, C1 L36 and L39; §8.146.4 L57; index L161; THEORY-MAP L320 | (a) **Necessary is confused with sufficient.** The section says a strict reading of the ladder "diverges from A1". In every reading A1 is a necessity condition ("only by recorded acts"). A strict ladder adds a further necessary condition, which is consistent with A1. Only the sufficiency of an authorised act conflicts with it, and that sufficiency belongs to CE*/Q1, which L39 itself cites. (b) "the ladder's order not stated" (title, C1 heading, index): the order **is** stated by arrows. What is not stated is whether it is strict. | §9.12 L59 (all four readings of A1 are "only by"); §9.13 L129 (current-authority); S0554 L18 | Title and index: "whether the ladder's order is strict is not stated; read as strict, it adds a condition CE* (Q1) does not have, consistent with A1's necessity". Map L320: "would diverge from CE*'s sufficiency, not from A1" | R3 "§8.146 C1": 0 claim-level lines. The title, index L161, map L320 and §8.146.4 L57 to be amended as stated | C152 | S0554 L18, L21–22 | settlement (W-02, W-03) | yes; claims (C1) | mapping supporting/viewpoint; right |
| C-06 | §8.146 C2 L43; §8.146.1 item 2 (L10) | "If a producer records an entry with polarity 'supports' … g1 shows 'supported'" leaves out the condition that the **producer is authorised**. Under (c) only authorised producers' entries are live or counted. §8.147 C1 L37 states the condition. | §9.18 L155, L194 | "If an authorised producer records …" (L43; also L10) | R3 "§8.146 C2": 0 claim-level lines. Index L161 and map L320 say "may show": unaffected | C152 | S0556 L10–11 | settlement (W-01) | yes; claims (C2) | example of g1, supporting; right |
| C-07 | §8.147 L3; C1 L38 | (a) Window administration in a provisional-form section: "Drafted during C152's review (W9); §8.146 is cited as a draft." This is timing and process, which SCOPE §2.1 keeps outside the book. It is also stale: §8.146 is settled (index L161). (b) §8.147 cites §8.146 only by a window number: "as such lists were at C139, C141 and C152" (L38). Window numbers are used as homes. | L3, L38; index L148 (C139 = §8.133), L150 (C141 = §8.135), L161 (C152 = §8.146) | Delete the sentence at L3. At L38 write "at §8.133, §8.135 and §8.146 C3" | R3 "§8.147 C1": 08.148 L53, 08.149 L29, L51: unaffected | C153 | S0561 L1454–1461 | L3 draft text; L38 settlement (W-07) | yes; header and claims (C1) | n/a |
| C-08 | §8.147.2 L24, L30 | The reconstruction holds the book's lineage reading ("one adviser line … (one voice)"; "for one line of replies"), which is a book home by concept (§8.06 C1). That breaks the rule of no book home in the reconstruction, and §8.146 moved the same reading out of its .2 at review (L32, W-11). Also "continuing S0528–S0535" is a range that includes S0531–S0533, which are not on the allowed list and were not read. | §8.146 L32; SCOPE §2.1 | Move the lineage sentence to C1 with "(§8.06 C1)". Write "S0528–S0530, S0534–S0535" | R3 "§8.147.2": 0 lines | C153 | S0561 L579, L1555 | settlement (W-13 added text nearby) | yes; **reconstruction** | record; right |
| C-09 | §8.146.2 L27, L32 | (a) The reconstruction says more than the source: "with three subfolders for candidates, attacks and results [S0556 L3]". L3 opens "**Empty.**" and only names the three; it does not say they exist. (b) "the three-sentence rule": the shared block has four sentences (S0554 L21–23). | S0556 L3; S0554 L21–23 (cat -n) | "names three planned parts …"; "the four-sentence rule" | none | C152 | S0556, S0554 | settlement (W-11) | yes; **reconstruction** | record; right |
| C-10 | §8.147 C3 L53 | The direction of the relations is wrongly reported: "'entails', 'conflicts-with' and 'challenged-by' **between commitments**". In S0562 only conflicts-with joins two commitments; entails points to a Proposition and challenged-by to a Challenge. The conclusion (no kind) still stands. | S0562 L938–944 | "from a commitment to a proposition, another commitment and a challenge" | 08.148 L38, 08.149 L48: unaffected | C153 | S0562 | settlement (W-11) | yes; claims (C3) | mapping, supporting; right |
| C-11 | §8.145 L46, L116 (and L43, L92) | Outside authors' names reproduced. L46 (the "context C" homonym) uses the book author's surname in the possessive. L116 names the book list by two authors' surnames. This is against A7, SCOPE §2.4 and the section's own L33 ("referred to by role"). L43 quotes S0552's eponymous chain name (borderline: it is the source's own term). L92 quotes an example placeholder first name from S0534, which the window inventories do not reproduce. | grep of the four sections; §8.144, §8.146 and §8.147 contain only eponymous terms (Levi identity, Spohn rankings) | "the social-reality book's institutional context"; "S0534's book list (L5–12, L1394–1419)"; at L92 replace the name with "X" | none | C151 | S0534 | settlement (W-20, W-14) | no | n/a |
| C-12 | §8.144 (omission) | S0528 rejects a fundamental "status = UNKNOWN" (L198–204) because "epistemic status is regime-relative" (L232–234). The section records this only as a tension with S0529 (L40). It does not map it against the book's **U**, which is a fixed output value of Q1 and g1. The pair is a homonym (Kleene's undetermined against an epistemic status) and is input to T9-15. | S0528 L198–204, L232–234; §9.10 L34; §9.18 L70 | Add one line to C2 under "Missing against unknown": "S0528's no fundamental UNKNOWN: the book's U is a value of a fixed evaluator over the record, not an epistemic status; a homonym; T9-15" | R3 "§8.144 C2": 11 claim-level lines (08.145 L11, L110; 08.147 L49; 08.148 L42; 08.149 L38, L44, L46–48): an addition, all unaffected | C150 | S0528 | absent (omission) | no | would be supporting/notation |
| C-13 | §8.147 (omission) | Two points from the window inventory are not recorded. (1) S0562's concept as a network of inferential commitments, with an "inferential boundary" added to the boundaries (inventory C153, S0562 item 11; L364–438, L476–522). (2) Three "status" vocabularies in one line, a homonym: the ladder, S0561 L1454–1461 and S0562 L765–768 (inventory judgement d). The theory loss is low: there is no counterpart (F24). | C153 STEP1-INVENTORY | One line each in §8.147.5 | none | C153 | S0561, S0562 | absent | yes; claims and records | supporting/notation |
| C-14 | THEORY-MAP L321 | The window line carries review history: "(the draft's 'two scorekeepings' was invalid)". It adds no result, but it is administration, not a restatement of the settled section. | L321 against §8.147 C2 | Delete the parenthesis | none | C153 | — | map text | n/a | n/a |

**Difference between the instruction index and the scope (REVIEWER-NOTE item 2; reported, not resolved).** The index of working instructions has no row for the efficiency pilot; its change log of 2026-11-30 says the pilot is "accepted but not yet in force; it gets a row when it starts". SCOPE §2.1 (the Principal, 2026-11-30) and §8.146 L3 / §8.147 L3 ("the efficiency pilot, S-1"; "pilot E-2") say that C152–C156 ran under it. The labels "S-1" and "E-2" are not defined in the book.

## 2. Coverage against the inventories
| Inventory item | Status | Loss of theory |
|---|---|---|
| C150, S0528 items 1–2, 4–13 (commitment function, change kinds, transitions, entrenchment, minimal change, three levels, DELETE≠CONTRACT, boundary, language and truth, input as function, explanation, causality) | covered | — |
| C150, S0528 item 3 (no fundamental UNKNOWN; regime-relative status) | covered in part (as a tension only) | low to moderate: C-12 |
| C150, S0528 item 4 (supersession redefined as "no longer rational") | covered in part (the link has no kind, T9-21) | none |
| C150, S0528 item 14 (E(P\|A,C,T,R); the revised hypothesis) | covered by "level B, no counterpart"; v0.1 listed as not mapped | none |
| C150, S0529 items 1–6, 8–14, 16–17 | covered | — |
| C150, S0529 item 7 (a state is meaningless without its boundary; verification against reporting snapshots) | missing (scope x only implicit) | low |
| C150, S0529 item 15 (boundary and regime references in the kernel list, L605–613) | missing | low |
| C150, S0530 items 1–13, 15 | covered (tensions at L43) | — |
| C150 judgements 15–20 (tensions, symbol collisions) | covered (L38–44) | — |
| C151, S0534 items 1–3, 5–15 | covered | — |
| C151, S0534 item 4 (institutional boundary as a fourth boundary kind) | missing | low |
| C151, S0535 items 1–10 | covered | — |
| C151, S0552 items 1–12 | covered (the arrow-semantics point reworded as "independence asserted, not shown") | — |
| C151, S0553 items 1–3 | covered | — |
| C151, S0536 | covered (empty) | — |
| C152, S0554 items 1–12, except the open question on withdrawal or demotion of a status | covered; that question missing | low |
| C152, S0555 items 1–5, 8 | covered | — |
| C152, S0555 items 6–7 (chronology anomalies, response chains) | justifiably excluded (at §8.145 C3) | — |
| C152, S0556 items 1–6, 8 | covered | — |
| C152, S0556 item 7 (dates near the ruling) | justifiably excluded (speculative) | — |
| C152, S0557, S0558; tensions (a)–(c); lineage | covered (C-09 on (c)) | — |
| C153, S0559 and S0560 | covered | — |
| C153, S0560 item 7 (role anomalies bear on source weight) | covered in part (only the duplicate counted once) | low |
| C153, S0561 items 1–6, 8–13, 15, 18 | covered | — |
| C153, S0561 item 7 (17 → 13 kernel-list drift) | missing | low |
| C153, S0561 items 14, 16–17 (projection not knowledge; definition of KnowledgeOS) | covered in part | none |
| C153, S0561 judgement e (the earlier Fagin correction) | missing | none |
| C153, S0562 items 1–10, 12–15 | covered | — |
| C153, S0562 item 11 (inferential concept and boundary) | missing | low: C-13 |
| C153 judgements a, c, f, h | covered | — |
| C153 judgement b (factivity dropped in S0562's definition) | covered in part (S0562 as counter-evidence) | low |
| C153 judgements d, e (status vocabularies; L1052 against anti-luminosity) | missing | low: C-13 |

## 3. The provisional form (§8.146, §8.147)
- **§8.146.2:** faithful to each source on its own terms. I checked every line against the five READMEs, and the quote tool found 28 of 28 quotations. It holds no § home and no D vocabulary; the lineage reading was moved out at review (L32). Precision slips: C-09.
- **§8.147.2:** faithful in content (the quote tool found 30 of 30 quotations in the section; I checked the cited lines of S0561 and S0562). But it holds a book lineage concept and a range that includes unread sources: C-08.
- **Administration:** §8.146 L3 only points to the review folder, which is allowed. §8.147 L3 holds timing (C-07). Both sections keep a status line with finding counts ("W-01–W-13; 2 high"), which is review history beyond "sources, date, claims, R3 notes". It is the same as the index rows, so I record it as an observation, not a finding.
- **Theory lost by the form:** none found. The forks reached are still named in the claims (T9-15, T0-07, F13a, F24, T9-03, F9/F12). The omissions C-12 and C-13 are not caused by the form.
- §8.144 and §8.145 (C150, C151) are not in the provisional form. Their headers hold full window administration under the earlier format; that is not a defect.

## 4. THEORY-MAP L318–321
- L318: restates §8.144 except for the label C-04.
- L319: restates §8.145. It inherits the incomplete list of endings (C-02) only by "an ending the record determines", which is unaffected.
- L320: restates §8.146 but inherits the A1 error (C-05).
- L321: restates §8.147 and adds review history (C-14).
- None adds a result.

## 5. SEQ order
§8.144 → §8.145 → §8.146 → §8.147 holds: every cited home is earlier or in Ch. 1, 9 or the map. §8.147's only use of §8.146 is the window number "C152" (C-07).

## 6. Mechanical checks (run on the copy)
- R1: 254 rows, 0 flags.
- `mechanical_checks.py` on the four sections: 376 references resolved, 0 unresolved, no duplicates.
- Quote check: §8.146 28/0, §8.147 30/0. For §8.144 and §8.145 it reported "0 found, 0 not found": the tool did not recognise their "(Lnn)" citation form, so I checked their quotations by hand against S0528, S0529, S0530, S0534, S0535 and S0552 (about 70 lines). All checked lines match; one paraphrase is loose (§8.145 L38, "S0528 put truth outside the kernel's dynamics": S0528 L1100 says not to derive the dynamics from a single truth theory).

## 7. R2 (`--scope 08.144-08.147`; tier A 0, B 0, C 0; tier D 102, all judged)
| Word | Judgement |
|---|---|
| claim-right, correlative | glossed at 08.145 L82 ("need a correlative duty"); no defect |
| brute | glossed: "a body, a sheet of paper" (L63, L81); no defect |
| performative | glossed as constitutive speech (L65, L97); no defect |
| counts-a(s) | the source's formula, quoted; no defect |
| entitle | S0562's sense glossed "by reasons and evidence"; homonym recorded (C2); no defect |
| issuance, issued | grant issuance, an admitted kind (§9.13 L29); no defect |
| lapse, lapsed | glossed by P (§9.13 L87) at L84; no defect |
| ending | defined in the homonym line L49, but incomplete: C-02 |
| void | annulment's effect (§9.13 L82); no defect |
| surely | g1's "surely live" (§9.18 L66–68); no defect |
| refutation | a refuting entry (§9.18 L111); no defect |
| authorise, authorised | Q3; no defect |
| mtime | glossed "a save time"; no defect |
| device | W8's supporting device; no defect |
| capacitie(s) | homonym line L51; no defect |
| inferential, attack, duty, stipulate, reconcilable, surprise, query, election, counter-evidence | the source's or the book's own sense, clear in context; no defect |
| advanced, marriage, money, office, compose, recognising, refining, trying, ingredient, pull, effort, phenomenon, expressive, continued, continuing, claiming, social, down, flagged, companion, listing, network, capture, unlike, physical, classify, revise, asserting, calling, reconcile, refine, save, speak, conclude, influence, coexist, resting, refer, diverge, lose, holding, relevance, ones, referred, uploaded, relied, unchecked, else, adding, onto, people, occurred, repeat, compute, like, plus, replie(s), know, something, treat, define, beyond, built, restate, until, opened, maps, plain, place, once, because, still, keep, agree | ordinary English; no defect |

## 8. Coverage of sections
| Section | Read in full? |
|---|---|
| 08.144, 08.145, 08.146, 08.147 | yes |
| index L159–162 | yes |
| change log L231–239 | yes |
| THEORY-MAP L318–321 | yes |
| Cited homes | checked line by line where a claim rests on them: §9.10 L33–38, L44, L53–57, L93, L99, L105, L108–109; §9.12 L55–60, L75; §9.13 L24–36, L37, L45–47, L60–62, L82, L87 and the revocation lines; §9.18 L55–70, L79, L82, L91, L111–120, L155, L193–210, L227, L248, L258, L273; §9.20 L47, L63, L80, L113, L131–132; §1.16 L69; THEORY-MAP L136, L141 |
| Not checked | the remaining cited Ch. 8 homes (for example §8.120, §8.121, §8.125, §8.131, §8.134, §8.137, §8.141), checked only through the index |

## Summary
1. The four sections are sound within their stated scope. I found no critical or high finding; there are 14 normal findings.
2. The largest validity point is C-05: §8.146 reads a strict ladder as diverging from A1, which confuses a necessary condition with a sufficient one. It is repeated in the title, the index and the map.
3. Fact errors against Ch. 9: revocation does not end grants (C-01), and the endings list leaves out grant ending and consumption (C-02).
4. The provisional form held in §8.146. In §8.147 it slipped twice: lineage vocabulary inside the reconstruction (C-08), and timing plus window-number citations (C-07).
5. One g1 condition (an authorised producer) is missing in §8.146 C2 (C-06).
6. Outside authors' names appear in §8.145 (C-11).
7. Coverage omissions are of low weight. The most theory-relevant is the unmapped S0528 "no fundamental UNKNOWN" against the book's U (C-12).
8. One wrong role-tag placement (C-03), and one weakened label in the pointers (C-04).
9. The map lines add no result. L320 inherits C-05; L321 carries review history.
10. The instruction index has no row for the efficiency pilot under which C152–C156 ran (reported, not resolved).
11. What remains unproven: the Ch. 8 homes I did not open; the [Int] on reversibility of withdrawal (judged plausible, not modelled).

Process independence: this report was produced independently of reviewer C2 and the other reviewers. That is independence of process, not of person.

## Files opened (whole or in the stated lines)
- `.../review/CONSOLIDATION-S0528-S0570/COMMISSION-C.md`, `REVIEWER-NOTE.md`, `SCOPE.md`
- `.../03-methodology/REVIEWER-INSTRUCTIONS.md`, `.../03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
- `.../review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- `.../review/C150-S0528-S0530/STEP1-INVENTORY.md`, `C151-S0534-S0553/STEP1-INVENTORY.md`, `C152-S0554-S0558/STEP1-INVENTORY.md`, `C153-S0559-S0562/STEP1-INVENTORY.md`
- Copy, `chapter_08`: 08.144, 08.145, 08.146, 08.147 (whole); 08.00-index.md L150–169 and the grep hit at L148; 08.99-change-log.md L230–239; 08.148 L38, L41, L53 and 08.149 L29, L51, L64 (R3 inbound lines only)
- Copy, `chapter_09`: 09.10, 09.12, 09.13, 09.18, 09.20 (lines listed in §8); copy `chapter_01/01.16` L69; copy THEORY-MAP.md L136, L141, L318–321
- Corpus (allowed list rows 174–189 and 1753, disk "match"): S0528, S0529, S0530, S0534, S0535, S0552 (cited lines); S0553–S0560 (whole, via `cat -n`); S0561, S0562 (cited lines). `CORPUS-ALLOWED.tsv`: header and fixed-string greps only.
- Not reached: `00-access/`, working chapter files, `02-FILES.jsonl`, sealed, hold-out or quarantine files, git history. Deviation: the two `ls` listings described in §0.

## Commands and searches run
1. `ls <copy>; ls <copy>/06-theory` (the deviation above).
2. `wc -l -c` on the four section files, each named in full.
3. `head -1` and `grep -nF -e … ` (16 fixed source paths) on CORPUS-ALLOWED.tsv; `grep -nF -e "-160023-" -e "-160637-"` and `grep -nP "\tS0488\t|\tS0490\t"` on the same file.
4. `cat -n` on the eight README sources (S0553–S0560), each named.
5. `sed -n` on the cited lines of S0528, S0529, S0530, S0534, S0535, S0552, S0561 (including L1198–1217) and S0562.
6. `python3 -I <copy>/tmp/tools/book_search.py --help`; searches for "producer has no special right", "A root act cannot be annulled", "confers nothing"; "a report of an act is not the act", "C1 = constitute", "sufficient state for Req"; "Q1 \(standing", "Accept evidence and outcomes"; "rule \(A\)", "8\.146"; an A1 regex.
7. `sed -n` on the copy: 09.18, 09.13 (L24–36 and the cited lines), 09.10, 09.20, 09.12 (L55–60, L59, L75), 01.16 L69, THEORY-MAP (L136, L141 in two parts, L318–321), 08.99 L230–239, 08.148 and 08.149 inbound lines. `grep -n -i revocation` on 09.13; `grep -n "window C139"` on 08.00-index; `grep -n "8\.146"` on 08.147; a name grep over the four section files.
8. From the lane root, every tool with `--root <copy>`:
   - `register_home_check.py`;
   - `undefined_terms.py --help`;
   - `undefined_terms.py --no-corpus --scope 08.144-08.147`;
   - `corpus_quote_check.py` on the four files;
   - `mechanical_checks.py --files` on the four files;
   - `inbound_citations.py` for §8.144 C1, §8.144 C2, §8.144 C3, §8.145 C1, §8.146 C1, §8.146 C2, §8.146 C3, §8.147 C1, §8.147 C3, §8.147.2;
   - an `awk` summary of that output.
9. Outputs went only to `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons570-C/`: r1.txt, r2.txt, quote.txt, mech.txt, r3.txt.

I edited nothing in the repository and sent nothing to an outside service.
