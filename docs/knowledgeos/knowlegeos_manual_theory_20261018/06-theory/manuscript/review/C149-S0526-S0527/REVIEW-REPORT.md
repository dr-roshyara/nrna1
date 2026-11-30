C149 REVIEW REPORT

Window reviewer W (Opus 5.5). Transition review, step 2, of §8.143 (draft) and its 08.00-index row, with W10-DEPENDENCY, STEP8-AND-CHECKS and STAGE-TIMES. Before starting I re-read my saved step-1 inventory (`STEP1-INVENTORY.md`, sha256 c31dc274…e6b09fe3). Independence here means process independence, not personal independence.

## 0. Starting-context disclosure (D-T1)

- **Instruction files:** the user-level CLAUDE.md (SDK notes), the project CLAUDE.md (voting-platform overview) and the project `.claude/CLAUDE.md` (EP/DDD process, frozen methodology, session logs). **Not used.** The DDD vocabulary in §8.143 was judged only against the book's own role criteria (W8 proposal). I wrote no session log or plan, because I am read-only.
- **Agent prompt:** read-only reviewer role, binding order. **Used** for scope and access.
- **Coordinator message** naming BRIEF-W-STEP2. **Used** to start.
- **Git status snapshot** (branch `election-flow-updated`) and **recent commit subjects** (C148 settled, C149 drafted): **not used**. No git command was run. Commit ids quoted in this report are taken from the window files.
- **Other injected text** (commit attribution, MCP server notes, environment): **not used.**

## Findings

| W-nn | Sev | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | **high** | R | C1, plain language 1: "the class is computed for a stated purpose … which agrees with regimes reasoning outside"; "The class rule g1 is W's (§9.18 L151), its class T10-21 (5), open"; "where that evaluator and the evidence rule sit is still open" | g1 is "**placed in the kernel as Q4's reference** (the Principal, 2026-11-01, U2, §9.19.9)" (§9.18 L273). T10-20: "placement answered by U2". THEORY-MAP L267 and 08.00-index L108 record "§9.18.5 L151 ('The rule is W's') stale since U2". T10-21 (5) asks only for g1's *subdomain class* and display (ch10 TODO L26) | State it: the kernel also evaluates the evidential class (U2, §9.18 L273), so the divergence from "regimes reason" is **decided for the class**. It stays conditional only for standing's placement (F22). Cite L273, not stale L151. "The evidence rule sits open" → "its subdomain class is open (T10-21 (5))" | 08.143 L6, L14, L52, L67; 08.00-index L158; §8.142 C1 L82 (same wording, settled); THEORY-MAP L316 ("its placement open (T10-21 (5))") |
| W-02 | **high** | N | C2, UNKNOWN: "Unresolved conflict … agree[s] in form with U" | C1 in the same section: "conflict is the contested class, derived" (§9.18 L67). Contested is a **decided** class ("some refutation and some support are both surely live"), not U (L70). For standing, contradiction gives U (§8.35 C4) | "Unresolved conflict" maps to **contested** for evidence and to U only for the authority record (§8.35 C4) or where liveness is itself U. Keep "not derivable under regime" alone in form with U (as §8.142 C2's reading 8) | 08.143 L74, L82; 08.00-index L158 |
| W-03 | **high** | N | C3: acknowledgements and receipts "can be an evidence entry whose about is the announcement"; "a decision or announcement is an act with an act time (§9.20 Th4)" | evid = "a recorded claim that an item's **content** is supported or refuted", with polarity (§9.18 L111). A receipt or acknowledgement neither supports nor refutes the announcement's content: with polarity "supports" it would read as endorsement, which is the "attestation" homonym again. Th4 says act time is required for acts CE* orders; it does not say an announcement is an act. An announcement is not an admitted kind (§9.13.2 L27–52). S0527's claim is scoped "under the specified protocol" (L390), and §8.143 does not carry that scope | **In part, not in form.** An announcement is an act only as an admitted kind (for example an adoption), and only then does publishedAt map to its act time. An acknowledgement has no kind, since receipt is not polarity, so it needs a new kind or W's ruling. Shared knowledge stays outside D. Carry the protocol scope. Plain language 3 to match | 08.143 L1, L48, L54, L86, L92; 08.00-index L158 |
| W-04 | **high** | N | C1, "Reconstruction years later" agreed in form for S0527 L588 ("what was known, by whom … why the system could or could not answer") | C2: agents' ascribed or computable states "have no field in D". §8.35 C1: history holds for identity and D's fields, not content. Only Req's answers can be re-derived at a cut (§9.20 Th1, with given inputs) | Restrict it to "re-derive Req's answers at a past cut from the record and inputs accepted by a recorded step (T10-11)". "What was known, by whom" is outside D, as C2 says. Make C1 and C2 consistent | 08.143 L1, L52, L58, L69; 08.00-index L158 |
| W-05 | **high** | N | C2 headline "truth, ascribed and computable knowledge kept apart, agreed in direction" | S0527 asks KnowledgeOS to **preserve** these states: "exactly the kind of state KnowledgeOS needs to preserve" (L53–55); "the Kernel should preserve epistemic evidence and state" (L81). The book stores no epistemic state (§9.20 Th3; §8.126 C1). L79–83 is not routed anywhere (§8.143.4 lists only L65–77 as book reports) | Split it. Keeping the three apart is agreed in direction. Preserving agents' epistemic or computational states, and S0527 L81's "state", is **a divergence** (no field; Th3) | 08.143 L53, L74, L81; 08.00-index L158 |
| W-06 | **high** | N | C1, kernel boundary "the **minimum** preservation boundary" (S0526 L611); removal over episodes; earlier-use list cites only RESEARCH-PURPOSE | Settled home for this test: §8.139 C2 (title: "a non-redundancy test"). It covers "preservation alone admits the trivial kernel: ∅ is the only minimal set (CON-0099, VALIDATED)", escaped only through Req's must-dos (§9.20 L96). "The minimum" assumes uniqueness, which is open (T9-04). S0526 L450 "We already had the principle" restates S0511's Non-Redundant Work Principle (§8.139 L105): same origin, one line of support. A keep-everything kernel trivially meets "reconstructible" | Add §8.139 C2 and CON-0099 as homes. The boundary escapes triviality only relative to the episode's questions (the must-dos). "The minimum" is not shown unique (T9-04, open). Record the S0511 lineage | 08.143 L8, L58, L71, L115; 08.00-index L158 |
| W-07 | normal | N | "regime" used throughout C1 and §8.143.5 ("regimes reason outside", "what no regime overrides"), undefined; S0527's regimes routed as viewpoint (L103) | No register entry. The sources use it for a logic (Fagin), statistics, "rule-based" Pramāṇa (S0526 L234–238), "Pramāṇa epistemic regime" (S0527 L458), "Evidence" (L522), and a "Constitutional" regime (S0527 L111). Whether CE* or g1 count as regimes decides C1's agreement | Add a homonym line: "regime" (the source's: a theory of knowledge run over the record) is not the book's fixed, versioned rules (CE*, g1). The "Constitutional" regime is closest to A1/CE*, which sit in or with the kernel | 08.143 L38–42 |
| W-08 | normal | R | C1: "covers and the identity link are not versioned (§9.18 L58)" | §9.18 L58 says "**unrecorded** inputs (covers, θ, the identity link)". The version point is §9.20 L65 ("covers has no version parameter as θ has u"). θ is dropped | Use the home's words ("unrecorded"), add §9.20 L65 for versioning, and keep θ | 08.143 L69 |
| W-09 | normal | R | C2 and header: "A1 names a human (§1.6)" | A1 (§1.6 L13) names no human. The human rule is "Canon is human-made" (§1.6 L48–50, S0013). §8.142 C2 L98 says "under A1 authority is held by a human (§1.6)" | "§1.6 L48–50: canon only by a human act; whether a non-human producer can be authorised is not stated" | 08.143 L7, L83; §8.142 C2 L98 |
| W-10 | normal | R | C1: kernel services are "gates and records, never reasoners" (§8.51 C5), unattributed | The phrase is S0276 L68, quoted at §8.51 C5, which qualifies it: "the book's kernel, which evaluates and records (§9.13)" | Attribute it to S0276 via §8.51 C5 and add the qualification. Unqualified, it sits against CE* and g1 evaluating (W-01) | 08.143 L67; §8.142 C1 L82 |
| W-11 | normal | N | Lineage tension: "S0527 announces 'three different things' (L9–13) and adds awareness as a fourth (L149–153)" | S0527 L7: "at least three different things". Awareness is added to "knowledge ≠ information ≠ representation" (L141–155), not to A/B/C | Delete this tension, or restate it as two different lists | 08.143 L37 |
| W-12 | normal | N | Bookkeeping: W10 and STEP8 say "T10-11 (not in the record's tables)" and "CE's placement … Not listed"; header L23 "F22 … not reached" | W10-DEPENDENCY's second table lists "F15, F22, T10-11, T9-03". THEORY-MAP L141, cited by C1 for "CE's placement open", **is F22's row**. So F22 was listed and reached | T10-11 and F22: "listed; reached". Correct STEP8 and STAGE-TIMES likewise | 08.143 L14, L16, L23; STEP8 W10 bullet; STAGE-TIMES "not reached" list |
| W-13 | normal | N | Unmapped substrate items: C1 maps 13 of S0526's 16; C3's residue omits two | "source", "observation" and "assessment history" (S0526 L568, L574, L581) and "Something is observed" / "An assessment may be made" (S0527 L562, L570) have no line. Homes exist: observe kind withdrawn, behaviour is evidence outside D (§9.13 L49; §8.06 C6); recording assessments as settled at §8.138 (THEORY-MAP L313) | Add them with these homes. This also places the lineage tension at L36 | 08.143 L68, L94 |
| W-14 | normal | N | C2, UNKNOWN: "The rest are agents' or systems' states, with no field" | §1.5 L32–37 (Ded): an empty answer must distinguish "no knowledge / no carrier / not found". This is the book's own split, matching "not represented", "not accessible" and "not observed" | Cite §1.5 for those three: agreed in direction as distinctions, no field | 08.143 L82 |
| W-15 | normal | N | C1, removal mapped "in form for necessity" with episode A's "who, what, when, why superseded" (S0526 L465–469) | "Why" needs a reason field: I2's reason, no settled outcome (C-15; RESEARCH-PURPOSE L46, D-05). Supersession is not admitted (T9-21). The header says "no clause relies on an I2 field" | Note that episode A's "why" reaches D-05's I2 reason and T9-21. "In form" holds for who, what, when and evidence only | 08.143 L15, L71 |
| W-16 | normal | N | Coverage (§8.143.4 "Read whole", lineage) | Not used or not noted: quantifier drift "any" (S0526 L181) → "more than one" (L611) → "legitimate" (L701); "principle" (S0526 L376) raised to "invariant" (S0527 L267), which C1 calls "the same"; "Knowledge Space" retired (S0526 L261) then reused as umbrella (S0527 L26, L443); ε-common knowledge "not adopted" (S0526 L693) → "clearly relevant" (S0527 L352–354); "eight-way UNKNOWN" (L737) against seven codes (L519–526); "four books" (S0527 L471). Unrouted: S0526 L99–117, L121–175, L697–704; S0527 L396–420, L578–586 | Add them to lineage or §8.143.3 as one line each. The drift to "more than one" moves S0526 toward §8.142 C1's "relative to Req, not any regime" and is worth one line | 08.143 L33–37, L96–110 |
| W-17 | normal | N | Line ranges "L1–738", "L1–593" (lineage, References); quote "A selected view over those structures for a purpose" (L39) | `wc` gives 737 and 592, and both files end in a newline, so there is no line 738 or 593. The L39 quote is cut mid-sentence without an ellipsis (source L279 continues "…, topic, context or question.") | Use L1–737 and L1–592. Add "…" | 08.143 L30, L39, L121–122 |
| W-18 | normal (role) | N | C1 "the mappings, supporting/viewpoint" for the substrate mapping; C3 the same for the reduced-kernel and attestation mappings | Criterion 2 (object: true only of one design candidate) comes before criterion 3. Mapping the adviser's proposed kernel is application (precedent §8.137 C1, tag corrected at W-18 there; §8.126 C1). In C1 the lists themselves are tagged both "record" (the report) and "application", so one object carries two tags | Report = record. Mapping of the substrate list, the reduced kernel and the attestation chain = **application**. Other mappings = supporting/viewpoint | 08.143 L58, L86 |
| W-19 | normal (role) | N | C3: the Zero-lens residue (S0527 L561–571) has no role tag | The source offers it as "probably closer to the actual Kernel" (L574): a kernel candidate | Tag the report as record and its mapping as application | 08.143 L86 |
| W-20 | normal (role) | N | §8.143.3: S0527 L307–354 "the source's report of a book (record); a governance design, outside D" | L336–350 is the adviser's own proposal ("we should investigate"), not the book's report, and the line also judges ("outside D") | Split: L307–334 is the book report (record); L336–354 is the adviser's governance design (application, outside D) | 08.143 L104 |

**Counts:** R = 4 (W-01, W-08, W-09, W-10); N = 16. Role-tag findings: 3 (W-18, W-19, W-20). High: 6 (W-01 to W-06). Critical: 0.

## Checks against the step-8 record (re-run)

- **Arrow sites.** My script (`c149-w-arrows.py`) uses the stated arrows including `\rightarrow`, counts one site per fenced block and one per inline line, and finds **S0526 6 and S0527 11**. Every site and line range matches STEP8, and each routed place in §8.143 holds its line. The C3 record cites L369–381 for the block at L368–382; the content is inside the block.
- **Item counts** (16, 8 with one non-reason, 9, 13, 7, 11, 6 A–F) and their line ranges: correct.
- **Mechanical checks:**
  - `mechanical_checks.py --files` on §8.143 gives resolved 95, unresolved 0, other forms 7, 0 duplicates. The section is 123 lines. Both match the record.
  - R2 (`undefined_terms.py --no-corpus --scope 8.143`): tier A 0 in scope, as stated. Nothing to judge. I add "regime" by hand (W-07).
  - `register_home_check.py`: 0 flags.
- **Quote check by hand** on about 20 quotations, including the three hand-matched (S0526 L302, L327, L613): all verbatim, apart from W-17's cut quote.
- **"Must-nevers and the trivial case":** STEP8 checks only the "no truth engine" side. The opposite side (keep everything; ∅ under preservation alone, CON-0099) is missing (W-06).
- **W10:**
  - Item 3 (ii): independent. Nothing in §8.143 depends on it or contradicts it.
  - D-05: C1's episode question reaches I2's reason (W-15). No clause otherwise relies on an I2 field.
  - F22 was listed in W10 and is reached (W-12).
  - No §8.143 claim needs to wait on an open question once W-01 is applied: the class part is decided by U2, and standing stays conditional on F22.

## Verdicts

| Claim | Verdict | Reason · scope |
|---|---|---|
| C1 "Kernel preserves; regimes reason", direction | PROVISIONAL | Holds for truth and for choosing a theory of knowledge. The kernel evaluating the class is decided (U2), not conditional (W-01). "Regime" is undefined (W-07) |
| C1 substrate in part | PROVISIONAL | Three items unmapped (W-13). Mapping role wrong (W-18) |
| C1 reconstruction years later, in form | INVALID as stated | "What was known, by whom" is outside D. Valid only for Req's answers, given T10-11 (W-04) |
| C1 history and projections, in form | VALIDATED | For identity and D's fields (§8.35 C1). The status rise to "invariant" should be noted (W-16) |
| C1 removal, necessity test in form | PROVISIONAL | Correct relative to the episode's questions. Trivial case, uniqueness and §8.139 C2 missing (W-06). "Why" reaches D-05 (W-15) |
| C1 what no regime overrides | PROVISIONAL | As at §8.142 C1, waits on F36 |
| C2 truth, ascribed, computable kept apart | PROVISIONAL | Agreed for keeping apart. Preserving agents' states is a divergence (W-05) |
| C2 UNKNOWN in form with U for two members | INVALID as stated | Conflict is contested, not U (W-02). Regime member in form only |
| C2 participant against actor | VALIDATED | For standing (A1). Home wording (W-09) |
| C2 four spaces, projection a homonym | VALIDATED | CON-0260 is regeneration; S0526 L279 is a view |
| C3 epistemic attestation in form | INVALID as stated | Receipt is not evid's polarity; an announcement is not an admitted kind (W-03). In part at most |
| C3 what the reduced kernel removes | VALIDATED | §8.89 C4, §8.126 C1, §8.137 C3 |
| C3 reduced kernel and residue in part | PROVISIONAL | Mapping incomplete (W-13). Tags (W-18, W-19) |
| §8.143.3, S0526 lines | VALIDATED | Routes hold. Research plans tagged record (§8.128.3) |
| §8.143.3, S0527 lines | PROVISIONAL | The L307–354 line needs splitting (W-20). L79–83, L396–420 and L578–586 are unrouted (W-05, W-16) |
| §8.143.5 item 1 | PROVISIONAL | True for standing. Extend to the class (U2) (W-01) |
| §8.143.5 item 2 | VALIDATED | RESEARCH-PURPOSE L50 |

## Coverage against my inventory

- **COVERED:**
  - thesis and slogan; deletion test as placement versus necessity;
  - "answer available" in the UNKNOWN list; part of the kernel-list instability;
  - assessment history in the kernel (as a lineage tension); relayed support;
  - one voice and one line of support; participant against actor; S0527 marking attestation as its own synthesis.
- **MISSING:**
  - trivial case and uniqueness of "the minimum" (W-06);
  - quantifier drift; principle raised to invariant; Knowledge Space reused; ε-common-knowledge shift; seven codes against "eight-way"; "four books" (all W-16);
  - preserving epistemic state (W-05); §1.5's split (W-14).
- **DISTORTED:**
  - the three-versus-four tension (W-11);
  - conflict read as U (W-02).
- **Partly covered:**
  - WORLD TRUTH (F15 marked only "marginally"; the tension with the π exclusion is not stated);
  - authority as both kernel item and governance role (standing is covered; the tension is not named);
  - Pramāṇa in three categories (folded into W-07).
- **JUSTIFIABLY EXCLUDED:** the book's reports, which are unchecked (§8.143.4).
- **New fork or topic:** none required. "Regime" needs a homonym line (W-07). Receipt or acknowledgement as a possible new kind is input to F13 and G7, not a fork.

## Summary (10 lines at most)

1. §8.143's direction is sound: the book's kernel picks no theory of knowledge and does not establish truth.
2. Its main defect is inherited and stale: the kernel already evaluates the evidential class by U2 (§9.18 L273), so "regimes reason outside" diverges for the class unconditionally, and §9.18 L151 is a known stale home (W-01, also in §8.142 C1 and THEORY-MAP L316).
3. Three mappings overreach: conflict mapped to U where the section's own C1 says contested (W-02); acknowledgements read as evidence entries (W-03); reconstruction of "who knew what" (W-04).
4. C2 omits that S0527 wants agents' states preserved (W-05).
5. C1 omits the settled trivial-case and uniqueness results and S0511's lineage for the non-redundancy test (W-06).
6. The step-8 counts, arrows, mechanical checks and quotations all re-run correctly. W10 bookkeeping on F22 and T10-11 is wrong (W-12).
7. Three role tags are wrong. Mappings of the adviser's design candidates are application by criterion 2 (W-18 to W-20).
8. Limits:
   - The lineage claims about S0523 and S0525 (S0526 "accepting the review of S0525"; "quoted from S0525 (L181, L422)"; "correction of S0523") are unverifiable to me: those sources were not allowed.
   - The book's reports of the Fagin book were not checked.
   - §8.138 and §9.19.9 were not opened. They are known only through THEORY-MAP L313 and §9.18 L273.

## Files opened

All paths are under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`, except S0526 and S0527.

- **Review folder** (`06-theory/manuscript/review/C149-S0526-S0527/`): `BRIEF-W-STEP2.md`, `STEP1-INVENTORY.md`, `W10-DEPENDENCY.md`, `STEP8-AND-CHECKS.md`, `STAGE-TIMES.md`.
  - Also `COPY-LIST-STEP2.txt`, read as the brief's copy list; displayed once (the harness saved that long output to a tool-results file outside the repository) and searched with grep.
- **Role criteria:** `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- **Chapter 8:** `08.143-…` (whole). Partial reads or searches of `08.00-index.md`, `08.142-…`, `08.139-…`, `08.137-…`, `08.136-…`, `08.126-…`, `08.89-…`, `08.88-…`, `08.51-…`, `08.35-…`, `08.28-…`, `08.06-…`.
- **Chapter 9:** partial reads or searches of `09.18-evidence-in-the-record.md`, `09.13-the-evaluator.md`, `09.20-the-state-space.md`, `09.00-index.md`, `TODO.md`.
- **Chapter 10:** partial reads or searches of `10.00-index.md`, `10.99-change-log.md`, `TODO.md`.
- **Chapter 1:** partial reads or searches of `01.05-…`, `01.06-…`.
- **Top level:** `06-theory/THEORY-MAP.md`, `06-theory/RESEARCH-PURPOSE.md`, `06-theory/CONCEPT-REGISTER.tsv` (grep), `06-theory/manuscript/SUMMARIES/THEMES.md` (grep only, in the scratch copy).
- **Sources:** S0526 and S0527, processed by my arrow script and not re-read whole.
- Step 1 had opened `03-methodology/REVIEWER-INSTRUCTIONS.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md`. They were not reopened.
- No other review folder, `00-access/`, `02-FILES.jsonl`, sealed, hold-out or quarantine file was touched.

## Commands and searches run

1. `cat` and `wc` on COPY-LIST-STEP2.txt.
2. The brief's copy loop, which copies the listed files to the scratch directory `…/scratchpad/c149/`.
3. grep on the copy list for section filenames.
4. `wc` and `cat` of W10, STEP8 and STAGE-TIMES; `sha256sum` and Read of STEP1-INVENTORY.
5. `sed` of the role proposal.
6. `awk` and `grep` line extracts from §9.18 (L50–75, 105–115, 145–180, 225–240, 273), §9.13 (L1–70), §8.51 (C5), THEORY-MAP (L134–146, L141, L267, L316, L491), RESEARCH-PURPOSE (L40–60), ch10 and ch9 TODO, 10.00, 10.99, 09.00, the CONCEPT-REGISTER rows CON-0099 and CON-0260, §8.35, §8.89, §8.137, §8.28, §8.126, §8.139 (L102–114 and grep), §8.88, §8.136, §8.06, §8.142 (claim heads and grep), §9.20, §1.5, §1.6.
7. `ls` of the scratch tools folder.
8. In the scratch copy:
   - `inbound_citations.py --root <scratch> "§8.143 C1" "§8.143 C2" "§8.143 C3" "§8.142 C1" "§8.142 C2"`
   - `mechanical_checks.py --root <scratch> --files <§8.143 full path>` (two earlier attempts with a short name failed with file-not-found)
   - `undefined_terms.py --root <scratch> --no-corpus --scope 8.143`, with output to `scratchpad/c149-w-r2.txt`
   - `register_home_check.py --root <scratch>`
   - greps for "L151", "regime", "awareness", "S0526|S0527|C149" and "8.143" in named files
9. `python3 -I scratchpad/c149-w-arrows.py <S0526> <S0527>`, my arrow-site count.

No globs over repository corpus or book folders, no recursive search, no git command. Scratch files written: `c149-w-arrows.py`, `c149-w-r2.txt` and the copy tree `c149/`, all in the session scratch directory. Nothing was sent to an outside service.
