C161 W2 REVIEW REPORT

(Commission W2 of two: sources S0592–S0596, transition review, step 2. One reply, beginning here.)

## 0. Starting-context disclosure (D-T1)

| Context item | Used? |
|---|---|
| User global CLAUDE.md (Anthropic SDK notes) | Not used |
| Project CLAUDE.md (voting-platform overview) | Not used |
| Project `.claude/CLAUDE.md` (EP-01, DDD layers, methodology freeze, "the strongest statement must never exceed the evidence") | Not relied on. The strength judgements below rest on REVIEWER-INSTRUCTIONS L73 and L79 and on the book's own settled forms ("not shown independent", §8.152 C2) |
| Agent system prompt (independent reviewer; read-only) | Used for access discipline and the report frame |
| Git status snapshot and recent commit subjects (C157–C160) | Not used. The gate count was checked against the working book instead: §8.154 L3 says S0584 is not on the allowed list, so 4+3+5+3+10 = 25 |
| Commit-attribution reminder; MCP server instructions | Not applicable; no outside service contacted |
| My saved step-1 inventory | Re-read first. Its sha256 (`b6117d9f…434c5`) matches `SHA256-STEP1-W2.txt` |

Independence here is independence of process, not of person.

## 1. Findings

No critical findings. W-01 to W-05 are high.

| W | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C3 *Determinism* [Int]: "In D the first holds by construction … 'the same call gets the same answer' unless a recorded loss intervenes"; nothing in D claims execution determinism | **Missing premise.** CE* is a function of the record **and the inputs covers and the identity link** (§9.15 G1 L63). These inputs are unrecorded and unversioned: "Th1 holds with covers and the link as given inputs … if they change, DC-1 is met for Q1 at a past cut" (§9.20 L65; T10-11). A call (k,x,t,s,u) does not include them (§9.10 L36–37). **Settled form dropped.** "same input → same admissibility decision" is S0594's reconciliation wording. The book already recorded it as holding "only if the clock is part of the input", as "*agreement on condition*" (§8.84 L101, W-13), and mapped it to G1 (§8.83 L52, W-07). **Execution determinism understated.** The book does more than not claim it: §2.7 L19 scopes "identical inputs yield an identical result" to the formal analyser and calls it "false as stated" for an AI stage. That is in direction with S0594's Position B (S0594 L39) | Restate. Decision-level determinism in D holds on condition that covers, the identity link and the cut are given inputs (§9.15 G1; §9.20 L65; T10-11), as §8.84 records on condition. Execution determinism: the book scopes determinism to the formal analyser and denies it for AI stages (§2.7), in direction with Position B. Add T10-11 for C3 in 8.155.4 | 08.155 L1, L45, L48; THEORY-MAP L329 ("determinism of answers in D (§9.10 L37)"); 08.00-index L170; 08.99 L251 |
| W-02 | high | R | C3 *The boundary of "knowledge"*: "agrees with the book defining no knowledge (§8.137 C3) and keeping knowledge, evidence and observation apart (§8.137 C3, 'inference ≠ observation' for standing). *Agreed.*" | **Distorts S0592's central claim.** S0592 says the unclear boundary is "the question the entire Kernel programme exists to answer" (S0592 L23), more consequential than the overload of "Rule". The book's kernel answers standing and defines no knowledge. The book already met "Make Knowledge the Kernel primitive" with exactly that (§8.150 C2 L52). That is a **divergence** from S0592's elevation, not agreement. **Misstates the home.** §8.137 C3 says that for content "the book does not tell observation from inference" (§8.137 L106: a divergence). Observation ≠ Evidence is only "in direction" (L110). Knowledge cannot be "kept apart" from anything when it is undefined | Split. (a) The baseline's unclear boundary agrees with a book that defines no knowledge (§8.137 C3; §8.152 C2). (b) S0592's claim that this boundary is the question the Kernel exists to answer diverges: the book's kernel answers standing without a definition of knowledge (§8.150 C2, T-3). (c) Against S0592 L28, item by item: Document ≠ Knowledge with §1.5; Observation ≠ Evidence in direction with §9.18.5 (v); observation against inference a divergence for content (§8.137 L106, L110) | 08.155 L1 ("agreed with a book that defines none"), L45, L47 |
| W-03 | high | R | 8.155.5: "S0594's Unix-analogy ratings (L89–99): mechanism and policy separation as §8.28 C1 (supporting/viewpoint)" | §8.28 C1 is mechanism against **domain meaning** (§8.28 L37). The book recorded mechanism against **policy** ("Kernel provides mechanism, not policy", S0202 L1452–1456, L1602; "the Unix rule") as **a third sense of "mechanism"**, a homonym (§8.31 C5 L104, C38 W-12). The line merges two senses the book keeps apart | "S0594's Unix-analogy ratings (L89–99): the external review's ratings (record); 'mechanism, not policy' is the third sense of 'mechanism' that §8.31 C5 records from S0202, not §8.28 C1's (notation)" | 08.155 L60 |
| W-04 | high | R | C2 *Arrivals and rejection sets*: the documents are "of one evening and one programme (S0187, S0188, S0202, and the estate's law), which the book counts as one lineage (§8.28 L6; §8.31's title …). *Not independent.*" | **The homes do not say this.** §8.28 L6 joins S0187, S0191 and the reply appended to S0188 only; it puts S0188's body with S0189 (L8). S0202's lineage is the EP-01 study (§8.31 L14), not §8.28 L6. "§8.31's title" is the filename slug; the title reads "independence asserted for one pair, denied for another" (§8.31 L1), and the rule itself is §8.31 C4 L92. **Facts.** S0587's three arrivals are S0188's table, KCON-018 and KCON-013 (S0587 L52–54), not S0187, S0202 or the law. The law comes a day later than B (S0593 L81–82), not the same evening. **Strength.** "Not independent" exceeds the settled form "not shown independent; one programme and one day a presumption of shared lineage" (§8.152 C2, restated at C158 W-03; §8.06 C3; also §8.154's "five independent refutations, one adviser voice"). **Same pattern left unjudged:** S0594's "third independent arrival" at *over time* (L77–81; S1-F001 is S0188's line, and the "external" S0202 is EP-01 lineage), its "fourth arrival" (L98), and S0593's Rule Port reached "independently" (L82) | "Not shown independent: one programme within a day or two, a presumption of shared lineage (§8.06 C1, C3; §8.31 C4 and L14 for S0202; §8.152 C2), applied to S0587 L60, S0594 L77–81, L84–85, L98 and S0593 L82." Drop "§8.31's title" | 08.155 L39, L42 |
| W-05 | high | R | 8.155.2 S0596: "so the intersection 'is ill-typed' (L20)". Heading: "ill-typed as an intersection, agreed in direction". Map and index: "their intersection ill-typed" | S0596 L20 is conditional: the lists "**appear**" to differ in kind; "**If so**, … it is ill-typed". S0596's own "what this does not establish" (L56–58) is not reconstructed. The typing is contestable from S0593's own text. B's list puts Evidence second in an ordered sequence (S0593 L35), so Evidence may be a stage there and the match a match in name only. A's items are themselves "mechanics" (S0593 L29), a word the book holds as a homonym (§8.31 C5). The book needs no typing: two lists of one line already give one line of support (§8.28 L6; §8.06 C4) | Reconstruct the conditional and L56–58. Map: "the intersection counts one line (§8.28 L6; §8.06 C4); S0596's typing, offered as a reading (L68), is in direction with item-by-item mapping (§8.151 C1); 'ill-typed' not adopted." Correct the map and index wording | 08.155 L1, L28, L39, L41; THEORY-MAP L329; 08.00-index L170 |
| W-06 | normal | R | C2 heading: "the upward bias a record … the evidence hierarchy as §8.153 C3" | No body bullet treats either. S0595's "it always elevates" generalises from n = 2, from one reviewer and one corpus location (L58) | Add a bullet. "S0595's upward pattern (L50–58): two instances, one reviewer; an estate observation, no rate. The priority bands are the estate's hierarchy, a record on which no claim of the book rests (§8.153 C3 L70)" | 08.155 L39 |
| W-07 | normal | R | C2 *ChangeSet and the Rule Port*: "`implemented ≠ Kernel-authoritative`" (S0593 L72) "agrees in direction with standing only from recorded acts (A1)" | **"Standing" is a homonym here.** S0593 L72–74 is about *architectural* standing: kernel membership ("nothing follows about membership"). A1 is an item's standing from recorded acts. **Closer homes:** a litmus test is not a placement (§8.28 C1 L54; CON-0105); these very candidates "listed for T0-03, not assessed" (§8.28 C1 L55); implemented as current architecture, not as kernel (§8.28 C6; §8.26 C6). The book's own reading of S0191 L9's implementation claim, qualified by S0189, is at §8.28.3 L116. The rule port "rests on the 'Rule' homonym" (§8.28 C1 L55; §8.28.3 L115) | Re-home to §8.28 C1 L54–55, §8.28 C6 and §8.28.3 L115–116; route the candidates to T0-03b | 08.155 L43 |
| W-08 | normal | R (admin) | W10 record and 8.155.4: the open items reached | C2 reaches the S0187/S0191 kernel candidates and B's "actual relationship" question (S0593 L65–94). These are **T0-03b**, "kernel candidates listed, not assessed (C35)" (chapter_00/TODO.md L28), which neither W10 nor 8.155.4 lists. It is independent in fact (no membership is ruled), but missing | Add T0-03b to the W10 reached list and to 8.155.4 ("input; not assessed") | W10-DEPENDENCY L9–16; WINDOW-NOTES L10; 08.155 L53–54 |
| W-09 | normal | R | C2 *Report against record*: "agreed … with a summary not being evidence (§8.26) … *Agreed.*" | **Misses the book's stronger position.** S0595's second row, "not established by any artifact in either register" (L66–71), is true of the review registers. The book has established the substantive figure by its own census: validity, delegation and owner fields 0/144 (§1.13 L62; §8.28 C4 L76). **Home cited by slug.** "A summary is not evidence" is §8.26's slug. Its title and C2 say a summary "can misstate" its source (L1, L42); "adds no evidence" is at L40 | Add: "the class challenge holds; the figure itself is the book's census (§1.13.2)". Cite §8.26 L40 and C2 | 08.155 L40 |
| W-10 | normal | R | C2: "An intersection of two lists of one line counts no support (§8.06 C1)" | The counting rule is §8.06 C4 (CON-0128: corroboration in independent information). One line counts as one line, not zero | "adds no corroboration beyond one line (§8.06 C4)" | 08.155 L41 |
| W-11 | normal | R (admin) | 8.155.1 item 1: "five sources the book read long ago … and an early critique". Header L3: "§8.151–§8.154 are cited as settled" | WINDOW-NOTES L7 and THEORY-MAP L329 name four sources (S0187, S0188, S0191, S0202); the fifth is unidentified. §8.154 is cited nowhere in the section, and References L83 omits it | Name the fifth source or say four; cite §8.154's "one adviser voice" under W-04, or drop it from L3 | 08.155 L3, L9, L83 |
| W-12 | normal | R | C3 *The core* and C3/8.155.1–2 "an external research review" | The closer home for S0594 L67–68 is §8.31 C3, from the same S0202: "time as meaning, not storage", and its "What was considered authoritative at time T?" read as Q1 at a past cut needing act times (§8.31 L79–82). This bears on C1 as well. S0594's "P2, independent" label (L14) is not the book's: S0202 lies in the EP-01 lineage (§8.31 L14, C4) | Add §8.31 C3. Qualify "external": "self-declared external; in the book's lineage reading, within the programme (§8.31 L14)" | 08.155 L9, L21, L49 |
| W-13 | normal | R (admin) | STAGE-EVENTS and WINDOW-NOTES | STAGE-EVENTS shows: 10 sources read and closed in 91 s (L3–4); the draft "written and checked" 2 min 18 s after the last close and 16 s after a CHECK-REPORT run (L6–7); both inventories "received" within 2 min 21 s of dispatch (L5, L8–9). [I] These read as times of recording, not of the events, which limits K5's timing value. The brief says the K8 commit-order deviation is in WINDOW-NOTES; WINDOW-NOTES does not record it. STAGE-TIMES.md does not exist yet (generated at settlement, WINDOW-NOTES L3: consistent) | Record the K8 deviation in WINDOW-NOTES; state how STAGE-EVENTS times are taken | WINDOW-NOTES L6; STAGE-EVENTS L5–9 |
| W-14 | normal | R | 8.155.6 L67: "That two lists from one evening's line of reasoning are two independent proposals" | No source claims this. S0593 itself says "B is not an independent arrival" (L18) | Drop it, or replace with "that {Evidence, Provenance} is evidence for kernel membership (S0593 L51–55 denies it too; §8.06 C4)" | 08.155 L67 |
| W-15 | normal | R | Omissions against my inventory (losses of theory) | S0592 L35, L37: the table re-typed from a method finding to evidence about the subject matter. S0593 L112–113: neither list is justified by atomicity; home: a litmus test is not a placement (CON-0105; §8.28 C1 L54) and the three boundary questions (RESEARCH-PURPOSE). S0593 L47–48 / S0596 L44–48: authority absent from B; in D, authority as a recorded reference is in the kernel (§8.31 C6, C-1), the book's own answer. S0594 L70–75 rejection content (graph, event sourcing): "Lineage ≠ Event sourcing" (§8.31 C3 L79) | Add one line each (records and mappings) | 08.155 L39–49 |

**Counts:** 15 findings: R 14, N 1. 5 high, 0 critical. **Role-tag findings: 0.** I checked every tag in C2, C3, 8.155.5 and 8.155.6 that bears on S0592–S0596 against W8 rule (A) and the tie rule:
- ChangeSet and the Rule Port as application holds: the claim judges the candidate's evidence status.
- The determinism and boundary mappings as supporting/viewpoint hold: removing them changes no settled result.
- The 8.155.5 Unix line is mis-homed (W-03), not mis-tagged; split, it is a record plus notation.

## 2. Verdicts

| Claim | Verdict | Reason, scope |
|---|---|---|
| C1 | not judged here | Cites only S0587–S0591 (W1's). Spot check: §8.28 C4 L74–76, §1.13 L62 (0/144), §9.13 L106, §9.20 Th4 and L65 (T10-11) say what is claimed. Closer home omitted: §8.31 C3 L82 (W-12) |
| C2 | PROVISIONAL | Report ≠ record is justified (§8.28 C4). The lineage bullet is overstated and mis-homed (W-04); the typing is adopted unconditionally (W-05); A1 is a homonym mapping (W-07); two heading items have no body (W-06) |
| C3 | PROVISIONAL | Knowledge boundary INVALID as stated, "agreed" (W-02). Determinism PROVISIONAL: a premise is missing and a settled condition was dropped (W-01). Core VALIDATED in direction, with the closer home missing (W-12) |
| §8.155.3 by source | S0592: INVALID as mapped (W-02). S0593: PROVISIONAL (W-04, W-07, W-14). S0594: PROVISIONAL (W-01, W-03, W-12). S0595: VALIDATED for the report/record distinction, missing the book's census (W-09) and the bias bullet (W-06). S0596: PROVISIONAL (W-05) |
| 8.155.2 reconstruction (S0592–S0596) | faithful in quotation and free of book homes, except: S0596's conditional dropped (W-05); S0594's arrival counts and v1.1 comparison (L57–61, L77–81) and S0592 L35–37 not reconstructed |

## 3. Coverage (against my inventory)

| Source | COVERED | MISSING | DISTORTED | Justifiably excluded |
|---|---|---|---|---|
| S0592 | 1, 3, 9 | 4–7 (W-15) | 2 (W-02) | 8 (routing note) |
| S0593 | 1–3, 6, 7, 9 (reconstruction only), 13 | 5 (part), 8's "independently", 10, 11, 14 (W-04, W-07, W-08, W-15) | — | 12 (the estate's W:C items) |
| S0594 | 1, 2, 4, 5, 7, 13 | 3, 6 (part), 8, 9's content, 14 (W-04, W-12, W-15) | 10 (W-03); 15 (premise, W-01) | 11 (`_misc` scope note), 12 |
| S0595 | 1–3, 8, 11 | 5, 6, 10, 12, 13 (W-06, W-09) | — | 7 (the remedy sits in the estate's hierarchy, §8.153 C3) |
| S0596 | 1, 3, 6, 7, 9, 11 | 4, 8, 10, 12, 13 (W-05) | 2 (W-05) | — |

- **Gaps ranked by theoretical importance:** W-01, W-02, W-03, W-04, W-05.
- **New topic or fork:** none. T0-03b is reached but not recorded (W-08).
- **Source defects** (not relied on): S0595's n = 2 "always" (L58); S0593 L82's unsupported "independently".
- **R2, the 11 tier-D terms in scope** (unanswerable, long, moment, device, intersection, past, derive, define, ending, plain, agree): each is ordinary usage or homed ("ending", §9.13 L106). No correction needed. The real ubiquitous-language risks are "standing" (W-07) and "mechanism" (W-03).
- **Quote check:** 5 of 5 anchored quotes verified by hand. Both [S0596 L46] anchors match S0596 L46. [S0587 L21–22] matches.
- **R3:** see the table's last column (inbound_citations: THEORY-MAP L329 and 08.99 L251; 08.00-index L170 by filename).

**Item 3 (ii), T9-26 and D-05.** For S0592–S0596, nothing depends on them or contradicts them. 8.155.4 L54 holds for my half.

**D-T1:** WINDOW-NOTES' "none" is consistent with the text; I found no trace of project rules in the draft.

**Gate:** 25 of 25 is consistent (S0584 is excluded, §8.154 L3).

**W10:** no item it lists as independent constrains the draft. It omits T0-03b (W-08), and T10-11 is reached by C3 as well as C1 (W-01).

## 4. Summary

- The draft is reliable on what the S0592–S0596 findings report, and quotes them accurately.
- Its mappings agree too readily. The largest risk is W-02: S0592's main claim is a divergence from the book, filed as "agreed".
- W-01: determinism in D is stated without the covers and identity-link premise, and without the settled "on condition" form.
- W-03: the Unix line merges two senses of "mechanism" that the book keeps apart.
- W-04: lineage is asserted ("one lineage", "not independent") beyond what the cited homes say. C158 corrected the same overstatement earlier the same day.
- W-05: S0596's conditional typing has become fact in the heading, the map and the index.
- Each high finding has a cheap restatement; none stops dependent work.
- Limits: I did not judge C1's or W1's sources beyond context (S0587 L20–78 only). K9 similarity was not recomputed. The quote check was done by hand, because the sources are not on the copy list.

## Files opened

Brief and instructions:
1. `.../review/C161-S0587-S0596/BRIEF-W2-STEP2.md`
2. `.../review/C161-S0587-S0596/STEP1-INVENTORY-W2.md` (L1–30 read; sha256 checked)
3. `SHA256-STEP1-W2.txt`, `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`, `CHECK-REPORT.md`, `STAGE-EVENTS.tsv`, `COPY-LIST-STEP2.txt` (`STAGE-TIMES.md`: does not exist)
4. `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (step 1, same session)
5. `.../review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (grep; L14–33)

Working book:
6. Read in full or in part: 08.155 (in full); 08.28 (in full); 08.06 L1–45; 08.26 (in full); 08.31 (in full); 08.150 (in full); 08.151 (in full); 08.152 (in full); 08.153 L60–101; 08.137 L95–114; 08.143 L53–77.
7. Single lines, line ranges or claim headings: 09.10 L30–40; 09.20 (grep; L62–72, L92–95); 09.13 L106; 01.13 (grep); 08.84 L101; 08.83 L52; 02.07 L17–19; 09.15 (grep); 08.154 L1–6; 08.32 (claim headings); 08.00-index (grep); 08.99-change-log (grep); THEORY-MAP (grep); chapter_00/TODO.md (lines found by grep).

Sources (all on CORPUS-ALLOWED.tsv):
8. S0587 L20–78 (context; C2 cites it with S0594); S0592–S0596 (read whole at step 1).
9. CORPUS-ALLOWED.tsv (targeted grep for S0587).

## Commands and searches run

- `wc -l` on the step-2 files, the 08.155 draft and the home files; `sha256sum` of the inventory.
- `grep -nE` over COPY-LIST-STEP2.txt to find the home paths.
- `grep -n` for claim headings in 08.06, 08.26, 08.31, 08.32, 08.137, 08.143, 08.152, 08.153.
- `grep -n` for §8.155/C161 in THEORY-MAP, 08.00-index and 08.99. Greps in THEORY-MAP for item 3 (ii), T9-26, T9-28, D-05, T0-03, T10-11, F22. Grep in CONCEPT-REGISTER and BOOK-OUTLINE for T0-03.
- Built a list of the copy list's `manuscript/chapter_` lines, excluding `/review/` (scratch file `c161-w2-bookfiles.txt`, 276 files). Grepped those files one by one in a while loop for "T0-03" and for determinism terms.
- `sed -n` line reads as listed above. `grep -nF` S1-F002 against CORPUS-ALLOWED.tsv, and `sed -n '20,78p'` on S0587.
- Copied every file on COPY-LIST-STEP2.txt, each by its own path, into scratch `c161-w2-copy/`.
- In the scratch copy:
  - `python3 -I tmp/tools/undefined_terms.py --no-corpus --scope 08.155`, also saved to `c161-w2-r2.txt` (in scope: tier A 0, tier D 11);
  - `python3 -I tmp/tools/mechanical_checks.py --files <08.155>` (57 resolved, 0 unresolved, 0 duplicates);
  - `grep` of the argument lines in three tools and `sed -n 1,25p` of inbound_citations.py;
  - `python3 -I tmp/tools/inbound_citations.py --root <scratch W> "§8.155 C2" "§8.155 C3" "§8.155"`.
- No git command, no glob, no recursive search, no directory listing. No file in the repository was changed. Nothing was sent to any outside service.

Minor access note (A6): the book-file search ran over a list taken from the copy list. Each file was named by its full path, and `review/` paths were excluded.
