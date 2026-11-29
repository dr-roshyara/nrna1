CONSOLIDATION S0478–S0502: REPORT C

## 0. Starting context (D-T1)

| Item given to me | Used? |
|---|---|
| The user's global CLAUDE.md (Anthropic SDK and model notes) | No |
| The project CLAUDE.md (PublicDigit voting platform) and .claude/CLAUDE.md (engineering process, EKS, methodology freeze, documentation rules) | No. Nothing in this report rests on them. |
| The git status snapshot (branch election-flow-updated; modified files, including the lane's `tmp/corpus-reading/START-TIMES.tsv`) | No. I opened none of the files it names. |
| Recent commit subjects (EKS-103 diagnosis; "consolidation S0478–S0502 frozen copy"; access-record entries) | Only to note that the frozen copy exists. Nothing else rests on them. |
| The reviewer agent's system prompt (role, limits) | Yes, as binding. |
| MCP server instructions; the commit-attribution reminder | No |

## 1. Summary (at most 15 lines)

1. All of §8.20–§8.30 and `08.99` were read in full. R1 found 0 flags. The quote check found every bracketed quote (71 found, 0 not found). R2 listed 1 tier-A and 225 tier-D candidates in scope, judged below. The mechanical check found 3 unresolved references, all with a reason.
2. **High, C-01:** §8.29 C4 L71 says "That PKS is a second system **is decided** (T0-03b…)". The copy's T0-03b is "ambiguous · Open", the map's C35 line says "whether PKS and EKS are one system is open", and §8.28 C1 routes the question as open. This is a contradiction and a wrong status statement.
3. **High, C-02:** CON-0254 (ii) is VALIDATED, but it lacks the premise its source states. The source says closing after the switch is "the only one available **without atomicity**" (S0142 L232). A single step that writes both stores, or the evidence written in the same transaction, closes the follower with no switch. Nothing found rests on (ii), so this is not critical.
4. Normal findings:
   - stale text against later settled results: CON-0045 called INVALID (it was re-graded PROVISIONAL at S0428–S0452); §8.25 C2's "only" list of refusals at append omits transfers and W-breaking evidence entries;
   - superseded draft deductions left unmarked inside §8.20 C1, C2 and C15;
   - the recount puts an alias merge in the numerator only (5/12 should be 5/11);
   - incomplete reference tables (§8.21–§8.23, §8.27, §8.29, §8.30);
   - change-log gaps (a stale anchor; no row for the S0278–S0302 consolidation's change to §8.20);
   - register history and role columns not filled;
   - the forward-use note misses some Ch. 9 constructs used in §8.21–§8.29;
   - a stale header in §8.28.
5. Concept verdicts:
   - VALIDATED: CON-0251, 0253 and 0259;
   - CON-0254: (i) VALIDATED; (ii) PROVISIONAL until the atomicity premise is stated (C-02);
   - PROVISIONAL: CON-0250 and 0257;
   - INVALID, all with demonstrated defects, so they stay INVALID: CON-0252, 0255, 0256.
6. Largest risk: the two high findings. Both are local and are corrected by restating text, not by changing theory.

Process independence: I am independent in process, not as a person. I did not see the other reviewers' reports. I used the same frozen copy and tools as they did.

## 2. Findings

| ID | Section | Finding | Sev. | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|
| C-01 | §8.29 C4 L71 | "That PKS is a second system is decided (T0-03b; restated at C36 W-01)" contradicts the open fork. §8.29.4 itself marks "a second system" INVALID as stated. | high | Copy `chapter_00/TODO.md` L28: T0-03b "ambiguous … Open". THEORY-MAP L201 (C35 line): "is open". §8.28 C1 L53 (I-09, routed). | Read "is **not** decided (T0-03b, open; C36 W-01)". | 7 claim lines: §8.100 L3, L19, L78, L101; §8.101 L103, L126; map L274. All cite C4 for "specified is not realized" or the write path, not the PKS sentence: unaffected. | L71 agrees with T0-03b. |
| C-02 | §8.20 C6 (L94, L103); CON-0254 (ii) | (ii) omits the premise of no cross-store atomicity, and that evidence is appended after the write it describes. The source scopes its own claim this way (S0142 L232: "the only one available without atomicity"; DV-4 "describes it", L234). Countermodel: one atomic step copies an entry to the follower and writes its evidence to both stores; the follower is level with no switch. The source also uses "irreducible without atomicity" at L252. | high (wrong status; no dependant found, so not critical) | S0142 L220–234, read. Register CON-0254 VALIDATED "within its premises". | Add to (ii): "and no single step writes both stores (S0142 L232)". Keep VALIDATED once the premise is stated. | Index L36 (row 8.20): add the premise. §8.20 L94, L103, L248: amend. §9.17 L209 (uses (i) only): unaffected. §9.17 L216 (restates (ii) "as stated"): carry the premise (out of scope). Register L255: amend. Map L191, L490: amend L191. BOOK-OUTLINE L237 (i only), §8.46 L55 (i), §8.90 L5 (homonym note): unaffected. | Premise in §8.20, the register and the index. |
| C-03 | §8.21 C13 L145; §8.21.4 L201 | "CON-0045 … it is INVALID" is stale. The register has PROVISIONAL (re-graded at S0428–S0452, 2026-11-28; TODO T3-16 marks it). Withdrawing it as a home still holds, on subject grounds. | normal | Register CON-0045 history. | "it is about inert versus attested projection (PROVISIONAL since S0428–S0452)". At L201: "CON-0045 (a different subject) and CON-0085 (INVALID)". | §3.00 L20, §3.07 L44, TODO T3-16, register L46: unaffected. §8.21 L145, L201: correct. | Text matches the register. |
| C-04 | §8.25 C2 L55 | "only removals, designations and single-use uses are refused at append" is incomplete. Transfers are refused unless from the issuer and T (§9.13 L46, v12, earlier than C32; §10.5 L130). Since §9.18 check 35, an entry that breaks W's acceptance rule is also refused at append (§9.18.6 L217; §10.5 L249). | normal | Lines read in the copy. | "…removals, designations, transfers, single-use uses and (since §9.18) entries breaking W's acceptance rule…". The point that an F adoption is recorded stands. | No claim-level citations; 23 section-only lines, none citing this list by claim. | List matches §10.5. |
| C-05 | §8.20 C1 L46, C2 L58, C15 L177–182, plain language 4 (L34) | Draft deductions superseded by W-01, W-03, W-07 and A-05 stay unmarked, unlike C6 L98:<br>– C1 Int: "the negative half … exists by construction" against W-03 "D has neither half";<br>– C2 Int: "only if" without its premise, and "citations are the only order between entries that is not act time", against H2's recording time (G3 "two orders"; C2's own W-01 bullet);<br>– C15 Int: grades instead of the three axes;<br>– plain language 4: fresh plants "show that it detects new instances", against W-07 (rules-author planter, unsealed). | normal | §8.20 L46, L50, L58, L61, L177–185. | Mark each Int "(the draft, superseded by W-0n below)". Plain language 4: "…show detection of new instances only when planted blind by a non-author". | §8.19 L167, §8.21 L62, 08.99 L37, register L257–258 (C2); CON-0253 citations §8.21 L85, L133, §8.22 L20, L67–70 (C15): unaffected. | Marked. |
| C-06 | §8.20 C19 L214; §8.21 C10 L120 | The recount merges RD-7·a and DI-5 in the numerator but keeps 12 as the denominator. With the merge, 5/11 is about 45%, not 42% ("about 5 of 12" should be "5 of 11"). "No monotone trend shown" is unaffected. | normal | S0145 L42–46, read. | "about 42–45%"; "5 of 11". | §8.07 L63 (S0164's own count): unaffected. §8.21 L18, L118: unaffected. L120: correct. | Arithmetic consistent. |
| C-07 | Reference tables | Anchors cited in the text but missing from the tables (heuristic script, then checked by reading): §8.30 S0198 L50; S0199 L74, L97; S0200 L77–82, L86, L91–103, L166–172, L204–209, L313, L330, L336, L345, L356–388, L398–414, L444; S0300 L424, L438–443, L454, L474. §8.29 S0194 L122; S0195 L78, L92; S0196 L349, L548. §8.27 S0177 L89 (no row). §8.21 S0148 L150. §8.22 S0151 L632. §8.23 S0160 L578. This is the class C F-09 repaired at S0328–S0352, left incomplete. | normal | `reftable2.txt` (scratch). | Add the lines and rows. | Not applicable (tables only). | Tables complete. |
| C-08 | `08.99` L37; missing row | L37 anchors "§8.20 C2 (L59)"; the line is now L61. No row records the S0278–S0302 consolidation's change at §8.20 L249 ("graded … C-02"). L119 lists the other missing rows (C27, C28, S0151–S0181) but not this one. | normal | §8.20 L61, L249; L88 mentions S0278–S0302 only for §8.59. | L37 "(L61; was L59)". Add a row, or extend L119's note to S0278–S0302. | 08.99 only. | Log complete. |
| C-09 | Register CON-0250, 0251, 0257, 0259 | The meanings cite S0328–S0352 edits (C F-11, F-12, F-13, F-14), but `history` and `reviewed` do not record them. `role` is empty for all nine in-scope rows. | normal | Register rows (copy). | Add history entries; fill `role` as in §3. | Register only. | Columns filled. |
| C-10 | SEQ, 08.00 L152 | The forward-use note for §8.18–§8.38 does not list:<br>– §9.16 R2 (§8.22 C11);<br>– §9.17 R4 / CON-0265 (§8.21.3, §8.26 C4, §8.27 C4);<br>– model versions v9, v17–v20 and T9-10, T9-11 (§8.22 C2, §8.27 C2, §8.28 C2, §8.29 C4, C5);<br>– I-11 (§8.29 C4).<br>Within §8.20–§8.30 nothing else is used before it is introduced; forward pointers inside the sections are dated annotations. | normal | 08.00 L152. | Extend the note. | 08.00 only. | Note complete. |
| C-11 | §8.28 L3 | The header says "the C34 settlement is pending, and its changes go to C36's step 9", while C3 applies "C34 W-03" and log L47 records that the C34 settlement changed §8.28 C3. Historical but unmarked. | normal | §8.28 L3, L64; 08.99 L47. | Add "(C34 W-03 applied to C3 at the C34 settlement)". | Inbound to C3 (13 lines: §8.29 L53, L100; §8.71–§8.74): unaffected. | Header consistent. |
| C-12 | §8.21.3 L184 | "two necessary-condition forms" of the admission rule is stale in count: §8.24.3 L132 adds S0168's ten criteria as a third statement. | normal | Both lines. | "three statements (CON-0085, S0150, S0168 at §8.24.3)". | None found. | Updated. |

The 3 unresolved references from `mechanical_checks` each have a reason. §4.4 (§8.20 L44), §0.4.4 (§8.21 L68) and §7.5 (§8.21 L84) are the sources' own section numbers, inside a source quote or paraphrase (S0141, S0146). There is no duplicate section number.

## 3. Concept verdicts (§8.20–§8.30)

| ID | Verdict | Status proposed for INVALID rows | Reason (scope) | Role (W8) |
|---|---|---|---|---|
| CON-0250 | PROVISIONAL | — | The trivial case shows it: a hold that is never released satisfies every clause. No disposition path is required to exist, and the estate has none (no `DISPOSE`, S0142 L144). One lineage (S0141→S0142). The D clause is correct. | application (the K? placement question stays open, §8.20.3) |
| CON-0251 | VALIDATED within its premises | — | An established result (happened-before), adapted, with the premise of no shared order source stated. With "cites" read as information flow, the "only if" is close to definitional. Wording: "needs it to cite the event" should add "directly or through a chain". | core (decided rule T9-09 (a): "the old store's end is fixed by citation alone (CON-0251)", §9.17 L160; R3 (e)) |
| CON-0252 | INVALID, confirmed as restated | INVALID | Demonstrated defect: countermodel (a closing entry can describe a state that includes itself) and a misread source (the loop runs between two stores). | application (refuted; restated as CON-0254) |
| CON-0253 | VALIDATED (independent second verdict) | — | Reach versus detection, with at least three axes. Within scope (checkers of declared structure); "referenced somewhere" includes outside lists. | supporting device (lens): no settled result rests on it; §8.22 C4 is not a settled result |
| CON-0254 | (i) VALIDATED; (ii) PROVISIONAL until C-02's premise is stated | — | (i): the standard infeasibility assumption. (ii): countermodel with a single atomic step (C-02). | split: (i) core (premise of §9.17 R3 (d)); (ii) application (the estate's placement) |
| CON-0255 | INVALID, confirmed | INVALID | Demonstrated defect: "cannot fail" is false (small model, 2 of 4 cases); "closed before the act" is not necessary (counterexample). | application (refuted) |
| CON-0256 | INVALID, confirmed | INVALID | Demonstrated defect: a reference stored in the survivor but derived from the source meets the falsifier (the estate's own switch record, §8.20 C2, C8). The information reading is true, and it is CON-0257. | application (refuted) |
| CON-0257 | PROVISIONAL | — | Two boundary cases are undecided. (a) An in-place change checked against a pre-act snapshot of the same object: is that "independent of the checked content"? (b) "Cannot rewrite" against a reference that can be rewritten but shows tampering. The necessity of "cannot rewrite" is not shown. | core (§9.17 R4 L264–265: an aspect of CON-0265's gate, VALIDATED) |
| CON-0259 | VALIDATED within scope | — | It holds where the survivor was written after its last verification and the removal is irreversible. It is the operand aspect of CON-0265 (VALIDATED, §9.17 R4 L265). | core (aspect of CON-0265) |

## 4. Coverage (pointers and TODO rows)

| Pointer or TODO | Status | Home |
|---|---|---|
| §8.20.3 → §9.17 R3 (e), (d) | Resolved there; (d) should carry C-02's premise. | §9.17 L209–220 |
| §8.20.3 / §8.21.3, pending S0300 (DV-1; the compare object; DV author) | Resolved | §8.60 C1. §8.60 C1 cites "§8.20.3 (L248)", which is now L250 (one-line out-of-scope note). |
| §8.20.3 OPEN-M6, OPEN-M7, acceptance `ae451db9`; §8.21.3 Phase-1 adoption (S0148 L161) | Still open | §8.60 C1 "Still pending"; my search found no later resolution, which does not show that none exists. |
| §8.20.3 a positive hold state in D | Open | No home found by search |
| §8.21.3 → §9.17 R4 (CON-0265) | Resolved | §9.17 R4 |
| §8.21.3 admission-rule forms | Stale count (C-12) | §8.24.3 L132 |
| §8.22.3 / §8.23.3 T8-04 | Resolved, consistent | TODO T8-04 |
| T8-05 (coverage items §8.22–§8.26) | Open | Ch. 8 TODO L15 |
| §8.24.3 open tension (S0165 "determines"; §1.17) | Open | §8.24.3 |
| §8.24 C7 → the ruling of 2026-10-27 | Consistent | §9.13 L48 |
| §8.25, §8.26, §8.30 → T0-03 / T0-03a | Open | Ch. 0 TODO L26–27 |
| §8.27.3 / §8.28.3 → T8-03 | Open, instance recorded | Ch. 8 TODO L13 |
| §8.28 C2 → T9-11 (I-25) | Open | Ch. 9 TODO T9-11 |
| §8.28 C1, §8.29.3 → T0-03b | Open; contradicted by §8.29 C4 (C-01) | Ch. 0 TODO L28 |
| §8.21 C13 CON-0045 | Stale (C-03) | Register |
| §8.25 C2 refusals at append | Stale and incomplete (C-04) | §9.13 L46, §9.18.6, §10.5 |
| §8.22 C2 "since v19" | Consistent | Map L198 |

`08.99`, each row against its section:
- **§8.20–§8.30 rows** (L37–L51, L119, L157), read in full: W-ranges, dates and draft claims match the sections, except C-08 (one stale anchor; one consolidation row missing).
- **Rows L52–L210** (§8.31–§8.135): checked by script against each section's header window, date and W-range (`changelog_check.txt`). No section, window or date mismatch.
- **Draft hashes:** §8.27 and later sections do not carry the draft hash that their log row names. The log is the designated home for revision history, so this is not a defect.
- **W-range mismatches** flagged by the script (for example L54, L87, L96, L111, L161, L183–L199) count other windows' W-IDs cited inside the sections, so they establish no defect.
- **Not checked:** the text of each row's "Note removed / Now reads" columns for §8.31 onward, against its section.

## 5. R2 (scope 08.20–08.30, 08.99)

| Word(s) | Judgement |
|---|---|
| NEW-5 (tier A, §8.23 L124) | A finding ID from the source, glossed in place ("the open choice (NEW-5). In the parsing evaluation…"). Defined in context. |
| evidence-to-the-leader (§8.20 L94, a heading) | Undefined at first use. "Leader" and "follower" appear only in the body, L103 (ii). Gloss in the heading or at first use (normal). |
| idempotent (§8.22 L134; §8.23 L54), outbox (§8.22 L137), event sourcing / sourcing, strongly (consistent) (§8.26 L56), worktree (§8.27 L74), LCOM4 | Technical terms. Outbox, event sourcing and LCOM4 are glossed in place. "Idempotent", "strongly consistent" and "worktree" are used without a gloss; they are standard terms and change no claim. No defect. |
| test-oracle (§8.21 L59) | Prior work, cited (EXT-094). Adequate. |
| locator (§8.24 L102) | Defined by its source quote ("a locator, not a durable identity"). Adequate. |
| robot, translator, incumbent, claimant, ledger, rebinding, self-including, self-issued, back-test, checker, enumeration, erratum, quiet (row) | Defined or glossed by their own claim (§8.25 C1, C6; §8.22 C7; §8.21 C14; §8.24 C7; §8.20 C6; §8.21 L133; §8.20 C12, C16; §8.29 C3; §8.20 L154). Adequate. |
| The remaining ~200 tier-D tokens: ordinary English and inflections (for example neat, absorbing, triple, company, evening, thread, paper, plain, filename, dated, mention, sees, numbered, gaps, misstate, summarize, approve, happened) | Ordinary words, no technical sense. No defect. |

## 6. Coverage of my sections

| Section | Read |
|---|---|
| §8.20, §8.21, §8.22, §8.23, §8.24, §8.25, §8.26, §8.27, §8.28, §8.29, §8.30 | in full |
| `08.99` (L1–137, L138–211) | in full; rows outside §8.20–§8.30 checked by script only, as above |
| Sources | spot-checked only: S0141 not reopened; S0142 L220–254; S0145 L40–50, L119–121; S0165 L672–676; S0175 L102–104; S0179 L16–20, L39–40; S0185 L59–61; S0190 L62–64; S0194 L42, L122; S0196 L494; S0198 L39–52; S0200 L84–104. Every cited anchor except these was **not** re-read; the quote tool checks bracketed quotes only. |

## 7. Appendix

**Out of scope, one line each:**
- §8.60 C1 points to "§8.20.3 (L248)"; it is now L250.
- WORKING-INSTRUCTIONS-IN-FORCE row W8: "In force since 2026-11-03 (sent)", while its text says "approved 2026-11-11". This is a difference inside the index. The decision record was not in my list, so I did not compare and do not resolve it.
- §8.24 C4: "two lines later" should be "the next line" (S0165 L674–675).

**Not established:**
- C-02's countermodel shows that the premise is needed. It does not show that the estate could have had atomicity.
- The verdicts on CON-0251 and CON-0259 rest on reading the book, not on fresh checks against the sources.

**Process deviations (disclosed):**
- My first command was `ls -la` on the consolidation folder. It listed file names only, among them the other reviewers' commissions, which I did not open.
- I probed copy paths with `test -e`.
- No `00-access/` file, no working-book file, no git history, no diff, and no file outside the allowed list was opened or searched. S0194 L122 names `docs/knowledge_tranfer/` files; I did not open them.

## 8. Files opened, commands and searches run

**Files read (full or in part):**
- Folder `06-theory/manuscript/review/CONSOLIDATION-S0478-S0502/`: `REVIEWER-NOTE.md`, `COMMISSION-C.md`, `SCOPE.md`.
- `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Copy `BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/`:
  - in full: 08.20, 08.21, 08.22, 08.23, 08.24, 08.25, 08.26, 08.27, 08.28, 08.29, 08.30, 08.99;
  - by grep or lines: 08.00-index.md, TODO.md, 08.60 L40–50, 08.46 L55, 08.90 L5.
- Copy, lines only: `chapter_09/09.13-the-evaluator.md` (L45–48, L116 and others), `09.15-the-trust-boundary.md` (L10–11, L60–80, L105), `09.17-the-designated-record-and-its-anchors.md` (L64, 137, 158, 160, 209, 216, 264–265), `09.18-evidence-in-the-record.md` (L157, L217), `chapter_10/10.05-published-language.md` (L128–131, L249), `chapter_01/01.13-authority-as-a-recorded-reference.md` (L58, 62, 79), `chapter_00/TODO.md` (grep; L28), `chapter_09/TODO.md` (grep).
- Copy, other: `06-theory/THEORY-MAP.md` L195–205 (and lines quoted by the tools); `06-theory/CONCEPT-REGISTER.tsv` (rows CON-0250–0257, 0259, 0045, 0071, 0236 and a status list of about 40 cited concepts); `tmp/tools/book_search.py` (header).
- Lane tools (headers or grep): `tmp/tools/inbound_citations.py`, `tmp/tools/undefined_terms.py`.
- `CORPUS-ALLOWED.tsv` (header and rows for the cited sources).
- Corpus (allowed list, lines as listed in §6): S0142, S0145, S0165, S0175, S0179, S0185, S0190, S0194, S0196, S0198, S0200.

**Commands (W = lane folder, C = copy root, scratch = my scratch directory):**
1. `ls -la` of the consolidation folder; `cat` of REVIEWER-NOTE.md, COMMISSION-C.md, SCOPE.md and the three methodology and role files.
2. `test -e` probes of four copy paths.
3. `grep -n "08\.2[0-9]\|08\.30"` in the copy's 08.00-index.md; `wc -l` of the 12 in-scope files.
4. `python3 -I tmp/tools/register_home_check.py --root C` → `r1.txt`.
5. `python3 -I tmp/tools/mechanical_checks.py --root C --files <12 files>` → `mech.txt`.
6. `grep -n scope tmp/tools/undefined_terms.py`; `python3 -I tmp/tools/undefined_terms.py --root C --no-corpus --scope 08.20-08.30,08.99` → `r2.txt`, then awk and sed views of it.
7. `python3 -I tmp/tools/corpus_quote_check.py <12 files>` → `quote.txt`.
8. Copy `book_search.py` queries: "T0-03b"; "second system", "one system", "PKS.{0,20}(one|two|second) system"; "respects citations", "only by a recorded act, by tombstone", "with an outside commitment", "information order: U is below", "signed-as-other", "downstream of this mkdir", "lane that never ran"; "refused at append", "accepted only if T at append"; "0/144", "142 grants"; each of CON-0250, 0251, 0253, 0254, 0257, 0259; "OPEN-M7", "OPEN-M6", "ae451db9", "Phase.1.{0,40}adopt".
9. `sed` and `grep` line reads of the copy files listed above. Python extraction of append-refusal contexts and of CON-0254 contexts. Python print of the register rows (via `con.tsv` in scratch).
10. Grep for T0-03, T8-03, T8-04, T8-05, T9-11 and I-09 in the copy's chapter_08, 00 and 09 TODO files; `sed -n 28p` of chapter_00/TODO.md.
11. Python scripts in scratch: reference-table anchor checks → `reftable.txt`, `reftable2.txt`; change-log row check → `changelog_check.txt`.
12. awk and grep on CORPUS-ALLOWED.tsv; `sed` and `grep` line reads of the corpus sources listed in §6.
13. `python3 -I tmp/tools/inbound_citations.py --root C "§8.29 C4" "§8.20 C6" CON-0254 CON-0045 "§8.21 C13" "§8.25 C2" "§8.20 C2" "§8.20 C15" "§8.20 C19" "§8.21 C10" "§8.28 C3"` → `r3.txt`, summarised by a Python filter.

All outputs were written only to `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-S0478-S0502/C/`. I changed nothing in the repository.
