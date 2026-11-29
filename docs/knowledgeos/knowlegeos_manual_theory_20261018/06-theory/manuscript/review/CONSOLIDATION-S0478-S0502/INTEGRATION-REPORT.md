CONSOLIDATION S0478–S0502: INTEGRATION REPORT

**Starting context (D-T1, K10)**
- **Instruction files given to me:** the user's global CLAUDE.md (notes on models and the SDK), the project CLAUDE.md (an overview of the voting platform) and the project .claude/CLAUDE.md (engineering process, DDD rules, rules for session logs, plans and commits). None of them was used as evidence. Their duties to write plans, logs and commits were not applied, because I am read-only. The .claude rule "the strongest statement must not exceed the evidence" duplicates REVIEWER-INSTRUCTIONS; I relied only on the latter.
- **Repository state shown to me:** a git status snapshot (branch election-flow-updated; many modified and untracked files; truncated) and five commit subjects (EKS-104 and EKS-103, R0203 knowledgeos). I did not use them. The part shown named no `00-access/` file.
- **Other injected text:** my reviewer role prompt and the dispatch, both binding and both used; a commit-attribution reminder and MCP-server notes, not used.

**Access disclosure (minor, A6; I relied on none of it)**
- My first command was `ls -la` plus `wc -l *.md` on the consolidation folder. That is a listing and a glob. It returned the line counts of COMMISSION-A to F.md; I did not open them.
- Three more globs over copy folders: `wc -l $C6/*.md`, with output discarded; `sed` on `chapter_10/10.02*.md` and on `10.03*.md`, both with no output.
- One output displayed an outside author's name from S0502 L493. It is not reproduced here.
- I did not reach any of the following: an item-5 file, `00-access/`, git, diff, a reviewer's scratch files, or the COMMISSION files.

## Summary (10 lines)
1. **No critical finding.** Six findings are confirmed **high**:
   - A-01: the meanings recorded for INVALID rows CON-0119 and CON-0122 are their valid cores;
   - A-02: CON-0085 and CON-0086 should be PROVISIONAL under W11;
   - B-01: CAP-01's "refutation" is kept beside the book's own note that its premise is unshown;
   - B-02: CON-0180 is still called "a continuation", which S0105 marks NOT ATTESTED;
   - C-01: §8.29 C4 says "is decided" against T0-03b, which is Open;
   - C-02: CON-0254 (ii) lacks S0142's "without atomicity" premise.
2. Every other finding is normal. Modified: A-12, B-11, C-04, C-06, C-08, D-03, and F's inconsistency, which I downgrade to ambiguous.
3. Corrections that touch the same lines:
   - A-02 with C-03 and C-12 (§8.21 L184, L201);
   - A-10, C-10 and D's appendix (the 08.00 L152 note);
   - B-02 with B-04 (CON-0180).
4. R3 adds lines the reviewers missed: §8.15 L136 (B-01); §8.21 L201 and §4.3 L31 (A-02).
5. Upgrades proposed without being flagged: A (CON-0058, 0059, 0060, 0164, 0166), B (CON-0156), C (CON-0251, 0259). I confirm all of them, with the scopes stated below.
6. One role is wrong: CON-0151 proposed as core. No settled result cites it, so it is supporting/notation.
7. Carried items: 3, 4, 9 and 10 are confirmed on the copy. In item 2, A1, A2, A4 and A5 were left unjudged. Item 1: F's selection of 676 lines reproduces exactly, and the rise from 455 lines is explained only in part.
8. Coverage gaps:
   - nobody checked §8.132–§8.135 against the window inventories (SCOPE §2.3);
   - 08.00 L51–139 was read by no one;
   - 266 concordance lines are unjudged (E sampled), including about 16 lines in 08.99, which E treated as outside the areas it judged in full although 08.99 is in rotation.
9. Summaries: Ch. 6 and Ch. 8 block 1 are due at this settlement, judged by practice (carry item 5 shows the precedent) [Int].
10. No finding rests on a read outside the copy (sample checked).

**Process independence:** this is independence of process, not of person. I wrote none of the work under review and none of A–F; I share the model family and the estate with them.

## 1. Findings
V = confirmed, M = modified, R = rejected. The last three columns are filled for §8.132–§8.135 only.

| ID(s) | V | Sev | Ch. | Evidence (checked by me) | Correction | Window | Source | Settl./draft |
|---|---|---|---|---|---|---|---|---|
| A-01 | V | high | 8 (reg.) | Register L120 and L123: status INVALID, but the meaning is the valid core; §8.4 L15, L55 and §8.5 L33, L82 tag the as-stated forms | Restore the as-stated meanings and give each valid core its own ID (preferred, as done for CON-0164, 0166). The W11 re-grade alternative is rejected, because the as-stated forms are refuted | | | |
| A-02 | V | high | 6 | §6.2 L14–24: "only if" is a necessary condition, and the rival reading (within-rater inconsistency) is not separated. §6.3 L13, L33, L69: the source's own n=1 downgrade, and the readings are open. Neither row shows a demonstrated defect | CON-0085 and CON-0086 → PROVISIONAL, with W11 notes | | | |
| A-03 | V | normal | 6 | mechanical_checks: unresolved; no §6.12 exists | "§6.2 C1" (pointer stale) | | | |
| A-04 | V | normal | 6 | §1.8 L27: CON-0076's three conditions include no lifecycle condition | As A proposes | | | |
| A-05 | V | normal | 6 | S0028 L210 is G-3 and L211 is G-4 | L210; also the reference row | | | |
| A-06 | V | normal | 6 | §9.20 L118–124 (F13 classified at §9.20.7); L170 (retyped by the ruling of 2026-11-02) | Forward note; Q2 "partly answered"; amend the register L141 meaning | | | |
| A-07 | V | normal | 8 | §8.11 L66–76 has no E_ρ(o) wording; §8.9.4 L104 records the replacement | Pointer stale, not missing content | | | |
| A-08, A-09, A-11, A-13 | V | normal | 6/8 | "trio" has no antecedent (S0037 L239 has it); S0913 L1351–1366 is real and has no reference row; 08.00 L18 names CON-0106; the basis pointers say C5, while the content is in §6.1.2 and C3 | As A proposes | | | |
| A-10 + C-10 + D app. | V (merged) | normal | 6/8 | 06.00 L23; 08.00 L152, whose note starts at §8.18 and stops at §8.105 | One extension of the 08.00 L152 note (§8.1–§8.17, §8.22–§8.29, §8.132–§8.135) and of 06.00 L23 | | | |
| A-12 | M | normal | 8 (reg.) | The counterexample is right for the observed pair, (1,1). The same model breaks the product at (1,0): 0.75 against 1.0. So "only" fails pointwise; whether it fails as an identity over all outcomes is not shown | "multiply under (sufficient) conditional independence" | | | |
| A app. (i)–(iv) | not checked | normal | 6/8 | Lower-priority points, reported only | — | | | |
| B-01 | V | high | 8 | S0117 L161–169: E6 excludes "one instance repeated by re-running the same act"; L242 credits E6. §8.15 L66 and §8.17 L48 against L69 | As B proposes. Restate the CON-0218 basis: ground 1 is the invalid step "not at an instant, so permanently", whose conclusion holds only under reading (ii) (C H2); W-2 not demonstrated. Also §8.15 L136 (R3) | | | |
| B-02 + B-04 | V (merged) | high | 8 | S0105 L91–93 (continuation and fork NOT ATTESTED; compaction NO), L112, L33 (ERRATUM `1f86623e` AUTHORED by 4858c37c) | One restatement of CON-0180's term and meaning, the §8.11 C1 heading and MAP L340. "Unchecked" is scoped to S0097–S0100 | | | |
| B-03 | V | normal | 8 | S0099 L44 (Q5: by 2da45a86), L76–80 | As B proposes | | | |
| B-05, B-06, B-07, B-08, B-09, B-10, B-12, B-13, B-14 | V | normal | 8 | Checked on the copy: §8.15 L38; §8.12 L135 against L200; §8.17 L1, L23 against 08.00 L33; §9.11 L56–57 and §10.3 L169; §9.18 L136–139; S0114 L78 ("candidate triggers, recorded not decided"); S0127 and S0117 missing from the reference tables; §8.16 L52–59; §8.11 L64 | As B proposes | | | |
| B-11 | M | normal | 8 | "also only if" is not garbled: it reads as making the condition necessary within D. It is unclear | Align with §9.15 L74's wording, for clarity | | | |
| C-01 | V | high | 8 | §8.29 L71 against chapter_00/TODO L28 (T0-03b "Open"), MAP L201 and §8.29 L108 | "is not decided" | | | |
| C-02 | V | high | 8 | S0142 L232: "the only one available without atomicity"; L252. A dual atomic write meets the register's own premise that the follower holds the evidence. §9.17 L216 adds nothing that rests on (ii) | Add the no-atomicity premise to (ii) in §8.20, the register, 08.00 L36 and MAP L191 | | | |
| C-03 | V | normal | 8 | Register CON-0045 is PROVISIONAL since S0428–S0452 | As C proposes, but **without** reasserting "CON-0085 (INVALID)" (see the conflicts) | | | |
| C-04 | M | normal | 8 | §9.13 L46 (transfers); §10.5 L128–131 (consumptions, v14); PL-2 and §9.18 L217 | Align the list with §10.5 L128–131 plus check 35 | | | |
| C-05, C-07, C-09, C-11 | V | normal | 8 | §8.20 L34, L46, L58, L175–186; §8.27 S0177 L89 has no row; the register history column lacks the S0328–S0352 entries and the role column is empty; §8.28 L3 against 08.99 L47 | As C proposes | | | |
| C-06 | M | normal | 8 | S0145 L42–46: a merge in the numerator must also reduce the denominator | "about 42–45% (5 of 11)" at §8.20 L214 and §8.21 L120 | | | |
| C-08 | M | normal | 8 | 08.99 L37 anchors L59, now L61; §8.20 L249 | L37 is a dated row: annotate it, do not rewrite it; add a row for the S0278–S0302 change | | | |
| C-12 | V | normal | 8 | §8.24 L132 | Combined with A-02 at §8.21 L184 | | | |
| D-01 | V | normal | 8 | S0490 has no "replac…": L76 reads "migrated". "Replaced by" is S0492 L138, the content of C₂; S0492 L152–154 gives the transition [Int: object level against item level] | As D proposes | C140 | S0490, S0492 | draft (L6, L60, L75) |
| D-02 | V | normal | 8 | S0488 L290: "unless the authority relationship itself is appropriately reliable" | As D proposes | C139 | S0488 | draft (record bullet L98) |
| D-03 | M | normal (trivial) | 8 | S0502 L96 uses the name in prose, not as a lens label; it is still an eponymous or citation use, which A7 allows | Precision only: drop L96 from the lens-label list | C141 | S0502 | settlement (W-15) |
| E: §8.14 L20 | V | normal | 8 (rotated; missed by B) | §8.14 C3 L41–42; §9.18 L117–122: annulment is for every purpose | As E proposes | | | |
| E: §8.132 L35 | V | normal | 8 (missed by D) | W-18 restated L69, L173 and L185, but not the homonym line | As E proposes | C138 | S0479 | draft (homonym line; supporting/notation) |
| E: §8.49 L46, §8.51 L75, §8.112 L70 | V | normal | 8 (out of rotation) | The §10.2 G7 row (L220) leaves open "a field or a ruling that none is needed"; §9.18 L76, L82 say only "not carried" | As E proposes | | | |
| E: ambiguous uses (§8.132 L34; MAP L305; §8.134 L97; §8.46 L76; §8.131 L116) and drift ("the fold"; "source kind" merging two dimensions, seen in the G7 row L220) | V as observations | normal | 8/10 | Read on the copy | Homonym or sense notes at their homes | §8.132, §8.134: C138, C140 | S0479, S0493 | draft |
| F: §8.14 L43 | M (inconsistent → ambiguous) | normal | 8 | S0114 L67's own table says "objective, **act-independent**", whose act: BC-1; L55 defines supersession by a governed act. The book relays the source's wording without its qualifier; it does not misquote | A shorter qualifier: "act-independent, i.e. needs no act on the receipt; supersession itself is BC-1's governed act (S0114 L55)" | | | |
| F: "superseded" homonym (CON-0156) and "voice" homonym | V | normal | 8 | §8.10 L31–35; §8.86 L1, L5 | Homonym notes at §8.10 C2 and at §8.06 C1 | | | |
| F: 6 ambiguous lines | V (3 sampled: §6.5 L84, §1.2 L98, §2.9 L84) | normal | 1/2/6/8 | Read on the copy | "Overtaken by"; state the lineage ground | | | |
| D carried items, MAP L485 counts | V | normal | map | L485 is still at S0477 (462) | Update at settlement | | | |

**References to claims that do not exist (task 3):**
- §6.12 (A-03): the pointer is stale; the content is at §6.2 C1.
- §8.9 C2's "used verbatim in §8.11 C7" (A-07): the pointer is stale.
- 08.99 L37 "(L59)" and the 47 + 9 anchors of carry item 9: stale by two lines; the content is present at +2.
- "The record is about itself" (item 10): the content is missing at §9.18.5 (v) and has no home anywhere; re-home to C1 = constitute (§9.13 L81).
- §8.07 L40 §0.5.2, §8.20 L44 §4.4, §8.21 L68 §0.4.4, §8.21 L84 §7.5 and §8.42 L38 §4.4: these are the sources' own section numbers, not book references; no defect.

## 2. R3 (correction · inbound lines · disposition)
I ran `inbound_citations.py --root <copy>` on 43 targets and read the contexts. "Unaffected" means the line cites the claim or concept for a point the correction does not touch.

| Correction | Inbound lines → disposition |
|---|---|
| A-01 | §8.4 L15, L55; §8.5 L33, L82: stay true. Register L120, L123: need the change. MAP L321: stays true. MAP L325: recheck when the meaning is restored |
| A-02 | Need the same status-word change: §6.2 L9, L24; §6.3 L13; §4.3 L31; §8.21 L20, L184; §10.2 L20; register L86–87; MAP L84, L89; OUTLINE L134–135. §8.21 L201 (a dated settlement note): annotate only. Not affected: §8.21 L175, L177; §8.23 L105; §8.24 L132; §6.3 L22, L33, L69. Under the re-grade, §10.2 L25, L60, L62 (CON-0085 "≥ 1" as a grid criterion) stay true |
| A-03, A-05, A-08, A-09 | No inbound line (A-03, A-09). For A-05, chapter_06/TODO L13: unaffected. For A-08, 8 claim lines of §6.4 C3: unaffected |
| A-04 | Register L104 (CON-0103, same subject as CON-0076): stays true. MAP L182 and OUTLINE L139: unaffected |
| A-06 | Register L141: needs a different change (the meaning is scoped to agent state artifacts, not F13 items). MAP L383: stays true |
| A-07 | 17 claim lines and 17 concept lines of §8.9 C2: unaffected. None repeats "verbatim" |
| A-12 | 34 concept lines: unaffected. §8.6 L65 already reads "holds when". Register L129: needs the change |
| B-01 | Register L219, L225: need the change. **§8.15 L136: needs the same change (missed by B).** §8.17 L48: already qualified. §8.17 L16, L34, L108; §8.23 L117; §8.105 L42; 08.00 L31, L33; MAP L398, L506: unaffected (checked for CAP-01 or repetition: none) |
| B-02 + B-04 | Register L181 and MAP L340: need the change. §8.11 L28 (heading) and L98: need the change. §8.12 L26, L86–87, L179, L197; §1.14 L318, L554; 01.99 L51, L53; §8.105 L3, L14, L53; §9.9 L18; register L158, L196: unaffected |
| B-03, B-05, B-07, B-10, B-11 | The 15, 6, 7, 13 and 11 claim lines (§8.10 C7, §8.15 C2, §8.17 C7, §8.14 C3, §8.17 C5): unaffected. 08.00 L33 already carries B-07's restriction |
| B-06 | Register L199: needs the change. 08.00 L28, §8.12 L129: unaffected |
| B-08 | §9.11 L56–57; §9.9 L79, L81; MAP L152: stay true. MAP L152 also lacks the pointer (out of scope) |
| B-13 | Register L228: needs the change. §8.16 L42, L112; 08.00 L32; register L231: unaffected |
| C-01 | §8.100 L3, L19, L78, L101; §8.101 L103, L126; MAP L274: unaffected (none cites the PKS sentence) |
| C-02 | Need the change: 08.00 L36; §8.20 L94, L103, L248; register L255; MAP L191. §9.17 L216: needs the same premise ("(ii) under PREMISE 2 and no atomic dual write"). Unaffected: §9.17 L209 (uses (i)) and the other §9.17 lines (they cite CON-0251 or 0253); §8.46 L55; §8.90 L5; OUTLINE L237; MAP L490 (a dated count) |
| C-03, C-12 | §8.21 L145, L184, L201 (see the conflicts). §3.00 L20, §3.07 L44, T3-16, register L46 and L261: unaffected |
| C-04 | 23 section-only lines; no claim-level citation. Unaffected |
| C-05, C-06, C-08, C-11 | §8.19 L167, §8.21 L62, register L257–258 (C2); CON-0253 lines; §8.07 L63; §8.21 L18, L118: unaffected. §8.21 L120: needs the same change (C-06) |
| D-01 | Need the same change: §8.134 L6, L47, L60, L75; 08.00 L149; SUMMARY L199. MAP L308 ("'replaced by' **is** supersession"): needs the change, more strongly |
| D-02 | §8.133 L98: needs the change. L108: unaffected |
| E (§8.14 L20) | All 13 claim lines and 27 concept lines of §8.14 C3: unaffected (they cite C3's two-operation cut) |
| E (§8.132 L35) | §8.133 L43, L87; §8.134 L97; §8.135 L3: unaffected |
| E (G7 "required") | §8.49 C2, §8.51 C5, §8.112 C1: no inbound line repeats "required"; unaffected |
| F (§8.14 L43) | Register L215: needs a different change (add "(declared by a governed act, S0114 L55)"). The other lines (as F lists them): unaffected |
| F (§8.10 C2 homonym) | §8.11 L57: needs a different change (CON-0156 applied to a commit). Register L157 and MAP L344: optional note. 08.00 L164 and OUTLINE L155: unaffected |

## 3. Conflicts
| Pair | Resolution | Reason |
|---|---|---|
| A-02 against C-03 (§8.21 L201) and C-12 (§8.21 L184) | Combine. At L184, C-12's "three statements" goes together with A-02's status word in one edit. At L201, annotate the dated note; do not write "CON-0085 (INVALID)" anew | Both corrections touch the same lines; the A-02 re-grade is recommended |
| A-10, C-10, D appendix (08.00 L152) | One merged extension | The same note text |
| B-02 and B-04 (CON-0180) | One restatement | The same register row and the same heading |
| B-01 and the book's C H2 ("a fork, not a defect") over CON-0218 | Stays INVALID. The defect is the invalid step as stated ("not at an instant ⇒ permanently" without the reading-(ii) premise); W-2 is not demonstrated | W11: a demonstrated logical defect of the stated inference; refuted readings stay INVALID |
| D-01 against F (which judged the "supersession" uses at §8.134 L6 and L75 consistent) | Both stand | F judges the sense of the term, and I-7's sense is used correctly. D judges what is mapped to it: a world-level content sentence and a misattributed source |
| A (Ch. 6 summary and block 1 not decidable) against D (due) | Due at settlement [Int] | K3 sets no timing. Carry item 5 shows the summaries of rotated chapters were written at the last two settlements |
| F's §8.14 L43 correction and B-10 at L39 (both in §8.14 C3) | Compatible; apply both | Different sentences |
| B's CON-0156 → VALIDATED and F's homonym note | VALIDATED, scoped to premises (i)–(ii), with the homonym note | The homonym note is notation; it does not defeat the claim |

## 4. Rotated chapters (Ch. 6, §8.00–§8.30)
- **Confirmed defects.**
  - Ch. 6: A-02 through A-06, A-08, A-09, A-10 and A-13.
  - Ch. 8 §8.00–§8.30, high: A-01, B-01, B-02, C-01, C-02.
  - Ch. 8 §8.00–§8.30, normal: A-07, A-11, A-12, B-03 through B-14, C-03 through C-12, E's §8.14 L20, F's §8.14 L43 (modified), F's §8.10 C2 homonym.
- **New defects found while checking:**
  - §8.15 L136 repeats B-01's unqualified refutation;
  - C-04's list also omits consumptions;
  - §8.21 L201 and §4.3 L31 carry CON-0085 and CON-0086 status words (A-02 R3);
  - CON-0151's proposed core role (see the next table).
- **CON-0076's second home:** used correctly in §6.1 C1 and C5; misdescribed in §6.4 C4 (A-04, confirmed).

**Concept verdicts, statuses and roles.** Of the 119 rows, all were reviewed (A 44, B 66, C 9). I confirm each reviewer's verdict and role except as listed here.

| Row(s) | Reviewer's proposal | Integration |
|---|---|---|
| CON-0058, 0059, 0060, 0164, 0166 (PROVISIONAL) | A: V. Not flagged as upgrades | Confirmed VALIDATED. This is the independent verdict that S0100's "self-review only" downgrade lacked. CON-0058 is scoped as a method definition; its fidelity to the experiment is not verifiable (T8-01) |
| CON-0085, 0086 (INVALID) | A: → PROVISIONAL | Confirmed (W11: faults of scope or support) |
| CON-0119, 0122 | A: INVALID as stated | Confirmed; restore the meanings (A-01) |
| CON-0073, 0074, 0088, 0133, 0134, 0139, 0146, 0106, 0112 | Stay INVALID | Confirmed |
| CON-0128 | A: P, V once A-12 is fixed | Confirmed |
| CON-0151 role | A: core (F32, F35) | **Rejected → supporting/notation.** 0 Ch. 9 or Ch. 10 citations (R3); F32 and F35 are open forks, not settled results |
| CON-0156 | B: → VALIDATED, scoped | Confirmed, with F's homonym note |
| CON-0180 | B: P; restate | Confirmed (B-02 + B-04) |
| CON-0218, 0227 | B: stay INVALID; restate the bases | Confirmed (see the conflicts; B-13) |
| CON-0242 role | B: core, "borderline" | Undecided: §10.2.3 sits within the candidates' analysis; the role goes to settlement |
| B's other 13 INVALID rows | Stay | Confirmed |
| CON-0251, 0259 (PROVISIONAL) | C: VALIDATED within premises. Not flagged as upgrades | Confirmed. Both are Ded with their premises stated in the meaning; C did not re-check the sources, which is acceptable for Ded content |
| CON-0254 | C: (i) V, (ii) P until the premise is stated | Confirmed: VALIDATED once C-02's premise is added. Split roles: (i) core, (ii) application |
| CON-0250, 0257 P; CON-0253 V (supporting); CON-0252, 0255, 0256 INVALID | C | Confirmed |
| Role column | Empty for all 119 rows (R1: 5 untagged homes, information) | Fill it with the proposed roles at settlement |

## 5. Carried items
| Item | Verdict |
|---|---|
| 1 (F) | **Coverage complete as reported: 676 lines selected, 676 judged** (verdict file not opened by me). I regenerated the list on the copy: 874 lines; selection T04 394, T12 282, exactly as F reports. Rise from 455: synonyms account for 129 lines and §8.132–§8.135 for 30 lines (T04 5, T12 25); about 62 lines remain unexplained (T04 +33; T12 exact form +30) [my computation]. I spot-checked 4 of F's verdicts on the copy; the inconsistency is modified (above) |
| 2 (D) | Confirmed: every passage D judged stays unapplied. MAP L505 moved to L509–510 (checked). **A1, A2, A4 and A5 were not judged**: a gap |
| 3 (D) | Confirmed by sample: §10.4 L111; §9.20 L121 against L113 "Decided since"; §9.15 L65 against §9.13 L60; §9.10 L132; §1.10 L35; §10.2 L140 (G10 exists at L223); §8.11 L20 against §5.7 L24; §8.42 L38 is a source's own §4.4 |
| 4 (D) | Confirmed. §9.22 L164 lists the item's kind as an exception, although "recorded as open" counts as an outcome. A tension, [Int] |
| 9 (D) | Confirmed. §9.20 rows 7, the frame, the conclusion, tombstones, L65, L140, L157 are each +2 (read). Six sites sampled on the copy (MAP L304; §8.131 L37; §8.128 L36; §8.94 L52; §9.11 L44; §8.96 L3) |
| 10 (D) | Confirmed. §9.18 L172–177 lacks the phrase; §8.131 L113 and L140 need it re-homed (C1 = constitute, §9.13 L81) |

## 6. §8.132–§8.135 per-finding fields
Confirmed as D gave them:
- D-01: C140; S0490, S0492; draft; record (the report) and supporting/viewpoint (the mapping); tag right.
- D-02: C139; S0488; draft; record; tag right.
- D-03: C141; S0502; settlement (W-15); record; tag right.

Added from E: §8.132 L35: C138; S0479; draft; supporting/notation (homonym split); D missed it. §8.134 L97 (ambiguous): C140; S0493; draft. No wrong role tag was found.

## 7. Concordance (term · confirmed corrections)
| Term | Confirmed corrections or notes |
|---|---|
| T03 governed identifier | §8.132 L35 |
| T06 the fold | A homonym note at §8.126 C1 (the BC-7 work-state fold) |
| T09 source kind | §8.49 L46, §8.51 L75, §8.112 L70; the two dimensions to be split at the G7 row; §8.46 L76 note |
| T11 annulment | §8.14 L20 |
| T01, T02 | Notes at §8.132 L34 and MAP L305 (ambiguous) |
| T12 uncertainty, T04, T05, T07, T08, T10 (E list) | None |
| Follow-up T04 supersession | §8.14 L43 (modified); "overtaken by" at §6.5 L84, L106 and §8.70 L130; homonym note at §8.10 C2; §8.11 L57 |
| Follow-up T12 one voice | Lineage ground to be stated at §1.2 L98 and §2.9 L84; "voice" homonym note |

## 8. Coverage gaps (reported; not filled)
- **Window inventories (SCOPE §2.3):** no reviewer checked §8.132–§8.135 against the four STEP1 inventories (D: "not required by my tasks").
- **08.00:** L51–139 was read by no one. A read L1–50 and L151–168, B L1–60, D L140–155; the rest was checked for form by script only.
- **Concordance:** 266 of E's 763 lines are unjudged (T03 30, T05 18, T06 19, T07 53, T11 82, T12 64). SCOPE §2.6 asks for every use. Whether commission E allowed sampling cannot be checked from my files.
  - E treated 08.99 (19 lines, in rotation) as outside the areas it judged in full. The 16 lines of sampled terms there were judged only in part.
  - E's 136 sample judgements were not re-checked by me.
- **Item 2:** A1, A2, A4 and A5 were not judged.
- **Source checks** were sampled by A, B and C. "In meaning" paraphrases were not checked line by line (A about 120 lines; B and C spot checks). The rows "Note removed / Now reads" of 08.99 for §8.31 onward were not checked (C).
- **Summaries:** blocks 1–3, Ch. 2–5, 9, 10 and THEMES were not checked (as SCOPE lists). Ch. 6 has no summary yet.
- **Working-instructions index:** C noted that W8 reads "in force 2026-11-03 (sent)" while its text says "approved 2026-11-11". Recorded, not resolved; the decision record is not in my list.

## 9. Access deviations of A–F (weighed, not re-run)
- **All minor (A6):**
  - listings or globs: A, B, D, E, F, and myself;
  - A's `--help` run of R2 on the working book, output never seen;
  - D's killed R2 corpus scan;
  - D's `pgrep`, which showed another reviewer's command line; D says unused. A small risk to independence, with no sign of use.
- **Reads outside the copy:** D's working CARRY file (permitted by dispatch) and A's unseen run. I checked D's items 2, 3, 9 and 10 on the copy, and each verdict holds there. **No finding rests on a read outside the copy.**
- No reviewer reached `00-access/`, git, a sealed file or a working chapter.

## Files opened
- **Consolidation folder:** REVIEWER-NOTE.md, INTEGRATION-COMMISSION.md, SCOPE.md, C3-TERMS.tsv, C3-TERMS-FOLLOWUP.tsv, REPORT-A to REPORT-F.md.
- **Methodology and review files:** 03-methodology/REVIEWER-INSTRUCTIONS.md and WORKING-INSTRUCTIONS-IN-FORCE.md; review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md (L1–120); review/CARRY-TO-S0478-S0502.md (working copy, permitted).
- **Allowed list:** CORPUS-ALLOWED.tsv (header, rows by awk).
- **Copy, in full:** 06.02, chapter_06/TODO.md, chapter_08/TODO.md.
- **Copy, Ch. 6 at lines:** 06.00 L23; 06.01 (grep, L100–111); 06.03 L1–75; 06.04 L5, L28–45; 06.05 L84; 06.06 L58–64, L83, L88–102.
- **Copy, Ch. 8 at lines:**
  - 08.00 (L18, L31, L33, L36, L149–155, filename grep); 08.02, 08.04, 08.05 (lines above); 08.07 L40; 08.09 L39, L104;
  - 08.10 L70, L91; 08.11 L7, L20, L24–34, L66–76; 08.12 L1, L86–88, L133–136, L200; 08.14 L18–22, L39–45, L76, L80;
  - 08.15 L38–42, L62–70, L136; 08.16 L44–60; 08.17 L1, L16, L23, L34, L48, L75, L82, L86, L108;
  - 08.20 L32, L34, L46, L50, L58–67, L92–106, L175–186, L214, L249; 08.21 L68, L84, L120, L145, L184, L201; 08.23 L117; 08.24 L132; 08.25 L55; 08.27 (L86, refs, grep); 08.28 L3; 08.29 L71, L100–110;
  - 08.38, 08.42, 08.49, 08.51, 08.88, 08.94, 08.96, 08.105, 08.112, 08.128, 08.131 at the cited lines;
  - 08.132 L1–8, L30–36 and grep; 08.133 L96–99; 08.134 L6, L47, L60, L75; 08.135 L28; 08.99 L37, L47, L119.
- **Copy, other chapters at lines:** 09.00 L30; 09.10 L93, L132; 09.11 L44, L56–57; 09.13 L46, L59–60, L81; 09.15 L65; 09.17 L207–220; 09.18 L76, L82, L117–123 (grep), L136–139, L172–177, L217; 09.20 L47–48, L63–157 (selected), L116–124, L168–171; 09.22 L164; 01.02 L98; 01.08 L25–29; 01.10 L35; 02.09 L84; 05.07 L24; 10.01 L12; 10.02 L140, L220; 10.04 L21, L111; 10.05 L128–131, L249; chapter_00/TODO.md L28.
- **Copy, map, register and summaries:** CONCEPT-REGISTER.tsv (header; in-scope rows; L104); THEORY-MAP.md (L182, L201, L304, L308, L398, L484–485, L505–510); BOOK-OUTLINE.md L139; SUMMARIES/08.SUMMARY.md L199.
- **Corpus (allowed list), cited lines only:** S0028 L209–212; S0037 L239; S0913 L1351–1375; S0099 L40–46, L76–80; S0105 L28–36, L88–112; S0114 L53–70, L78; S0117 L157–180, L240–243; S0142 L220–254; S0145 L40–50; S0488 L272–292; S0490 grep "replac", L74–78; S0492 L126–156; S0502 L92–100, L493 (capitalised words masked).
- **Item-5 files reached:** none.

## Commands and searches run
- **Shell:** `ls -la`, `wc -l *.md` (consolidation folder; disclosed); `cat` of the folder files; `ls` on named copy files.
- **Filenames:** grep of the copy's register, map and 08.00 for filenames.
- **Lane tools (from W, `--root <copy>`):**
  - `register_home_check.py`: 242 rows, 0 flags;
  - `mechanical_checks.py --files <47 scope files>`: 3,842 references resolved, 5 unresolved, 0 duplicates;
  - `inbound_citations.py` on CON-0254 and CON-0080, on 26 concept IDs (role check), and on 43 correction targets (r3_all.txt).
- **Copy tool:** `term_concordance.py` on C3-TERMS.tsv (763 lines) and on C3-TERMS-FOLLOWUP.tsv (874 lines), run from inside the copy (one failed `--help`).
- **Scratch scripts, outputs in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/I/`:**
  - `env.sh` (path helper) and `cx.py` (line-context printer);
  - inline Python: the register extractions, the concordance area counts, and the R3 summarisers (r3_summary.txt, r3_ctx.txt);
  - other outputs: r1.txt, mech.txt, c3.md, c3f.md, src.tsv, scope_concepts.tsv, r3c_*.txt.
- **Reads:** `sed -n`, `grep`, `awk` on named copy files and corpus files.
- **Not run:** git, diff or cmp; no recursive search. Nothing in the repository was edited.
