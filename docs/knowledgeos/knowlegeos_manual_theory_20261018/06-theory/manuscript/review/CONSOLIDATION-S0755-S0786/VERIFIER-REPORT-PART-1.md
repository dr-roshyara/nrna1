S0755–S0786 PART 1 VERIFIER REPORT

Settlement verifier, stage 2 Part 1, consolidation S0755–S0786. Rulebook v1.7 §6.5 item 2.

## 0. Independence, starting context, State check

**Independence.** I am a fresh session. I am not the editor, I wrote none of the wording verified, I am not a reader or the integration reviewer of this consolidation, and I have verified no other Part or window. The independence is of process, not of person.

**Starting context.**
- Instruction files shown to me: the user's global CLAUDE.md (SDK and model IDs), the project CLAUDE.md (PublicDigit product, DDD, plans, sessions), and `.claude/CLAUDE.md` (EP-01/EP-03, UI, DDD discipline, documentation placement).
- A git-status snapshot, five recent commit subjects, a commit-attribution reminder and MCP-server instructions.
- Two commit subjects name this Part: the Part is committed before its verifier, and a verifier commission was written. They show no verdict and no count.
- I used none of this in any judgement.

**State check.** All 21 sha256 values match the commission's table. Method: `sha256sum` on the 21 full paths.

## 1. Edits table

Notation:
- "Cex" is my counter-evidence search. Every search is not exhaustive.
- Paths are under the lane root.
- "Home" means the book section or the source passage; I read each whole unless the Limits section says otherwise.

| # | Finding | Source or home read | Judgement | Phrase read | Counter-evidence search | Reason / fix |
|---|---|---|---|---|---|---|
| #1 | A-01 | §1.9 whole (L37, L39, L49, L51) | faithful | L39 "(It is a sufficient criterion; the code reserves more, by who performs the act.)"; L37 "'Confers standing' is a *sufficient* reason to reserve a value"; edit "an outcome that changes standing must be an act (the sufficient half)" | Searched §1.9 for "only if", "sufficient", "necessary", "reserve". Nothing contradicts. L39's "never those that confer standing" supports the half kept. | The marker (Professor's) is accurate. "(as the code reserves review outcomes, L37)" matches L37 (PASS AFTER CORRECTION, EMERGENT). |
| #2 | A-06 | §1.11 whole; §1.1 whole (L30–38); §0.3 whole (L5) | faithful | §0.3 L5 "Decision · Definition · Constraint · Description · Finding · Measurement (· Skill)"; edit "an executing part (the assessment pipeline) is a capability under I-11(RO), not a claim (§1.1; F11)"; "evidence is *Measurement* or *Finding* nature (§0.3 L5)"; "No new dimension is needed for the declarative parts, on this reading … **Int**" | Searched §1.1, §1.11 and §0.3 for "Observation", "assessment pipeline", "I-11(RO)", "F11". L11 lists the pipeline in "Method". §1.1 L30 keeps the line open ("Ded; open whether the corpus draws the line the same way"), and the edit cites F11. | The Professor added "the fail-closed rule" (an L11 item) to A's list of declarative parts. It is in L11, so I accept it. |
| #3 | A-02 | §1.4 whole (L26, L28, L29) | faithful | "only an act **closes** it (a decision question; a factual question on L26's reading; L28 open) (A1-recognized, §1.6)" | Searched §1.4 for "closes", "not settled". L28 is as the edit says. | None. |
| #4 | A-03 L35 | §1.6 whole (title, L13, L15–21) | faithful | title "Nothing but an act confers recognized standing"; L17 "A1-recognized"; edit "confers recognized standing (A1-recognized)" | Searched §1.6 for "confers standing", "only acts". One remnant is L46 (#5). | None. |
| #5 | A-03 L46 | §1.6 L13, L17 | faithful | "(A1-recognized: only a recorded act effects a recognized standing change; … was 'only acts change standing')" | Same as #4. | Matches L13 and L17. |
| #6 | A-15 | §1.2 L82–87; §1.6 L31; TODO Ch. 1 L54 | faithful | §1.2 L86 "grant authority: an actor's permission to act, through a grant that references an act (§1.13)"; edit "Grant authority (§1.2 L86) = act ∧ scope ∧ time (conditions, not T1-31's '×')" | Searched §1.2 L82–87 and §1.6 L31. The next sentence of L31 uses "current authority" (§9.13) and keeps it separate. T1-31 is about the "×" of provenance × standing, so the edit contrasts, it does not identify. | See Restatements for a map line that keeps the old form. |
| #7 | A-07 | §1.2 L14–53; §1.12 whole (1.12-2 L24–26) | faithful | 1.12-2 "valid if the acts occurred … verifiable if every act has a record of sufficient integrity"; edit "has checkable form only if … (necessary, not sufficient; 'verifiable' in 1.12-2's sense)" | Searched §1.2 and §1.12 for "valid", "verifiable". The older annotation at L53 ("Valid here is checkable form") stays consistent. | §9.08 L18 keeps "valid iff" (Part 5 input). |
| #8 | A-13 §1.9 | §1.9 L17, L68 | faithful | L17 "Independent check (Ind). I read the code"; edit "(Ind: the Professor's reading of the code, not execution; not re-checked in review …)" | Searched §1.9 for "verified". No other code-read claim is left unmarked. | None. |
| #9 | A-13 1.12-4 | §1.12 L45 | faithful | "(Ind: the Professor's reading of `scripts/lib/config-guard.sh` L6; not re-checked in review …)" and the same for `design-check.sh` L42–46 | Searched §1.12 for "verified". None is left; L36 of §1.2 already carries Ind. | None. |
| #10 | A-13 §1.12 L61 | §1.12 L59–62 | faithful | "platform code (Ind: the Professor's reading, not re-checked in review; … was 'verified')" | Same as #9. | The Professor's wording. It is consistent with #9. |
| #11 | A-18 | §1.9 L25; §2.10 L20 (opened) | **faithful in part** | edit "a label of the foundations with no definition or anchor in the book"; §2.10 L20 "the foundations' trust principle (enforced knowledge is trusted most, PK-P4)"; §1.9 L25 "the representation the foundations trust most (PK-P4, execution proximity)" | Searched the Ch. 0–1 files I may search for "PK-P4". It stands only at §1.9 L25 and §2.10 L20. | There is no source anchor, which is true. But "no definition" overstates: both lines gloss the label. The Professor adapted A's wording ("not dropped"). **F2.** |
| #12 | A-21 | §1.1 whole (L26–28, L36, L43) | faithful | L26 "Two running configurations change behaviour by their mere content"; edit "(two were found: L26–28, `design-rules.json` and `config/app.php`; … was 'see the bullet … and its neighbour')" | L36 is a further counterexample, but it is titled "this section did not cite", so "found" refers to the two at L26–28. | None. |
| #13 | CON-0186 note, §1.8 L3 | Integration §7; REPORT-A concept table; register CON-0186 | faithful | integration §7 "A: VALIDATED 'as a target', second | confirmed on report … 'one reviewer' note is now stale (A)"; edit "a second, independent verdict at the consolidation S0755–S0786, A, confirmed on report by the integration" | Searched §1.8 L3 and the register row. "As a target" is kept. | Wording is the integration's/Professor's. It follows the integration §7 phrase. |
| #14 | A-19 Ch. 1 | §1.2 L19, L49, L53; §1.3 L13; §1.6 L31; §1.10 L35; §1.11 L33; §1.12 L23 | faithful | note "A1 (§1.2 L19, from §1.6); §1.6 item 2 (§1.3 L13); §1.14.1 (§1.2 L49); Ch. 2 §2.8.2 (§1.11 L33) and §2.8.8 (1.12-4); Ch. 9 §9.13 (§1.2, §1.6, §1.10) and §9.15 (§1.2, 1.12-2)" | Each cited line checked. §9.13 occurs at §1.2 L53, §1.6 L31 and §1.10 L35. §9.15 occurs at §1.2 L53 and §1.12 L23. | None. |
| #15 | A-19 Ch. 0 | §0.6 L12–18; §0.1 L26–30; §0.2 L60; §0.7 L26, L28, L34 | faithful | "A1-recognized, grant scope and ι (§0.6 L12–14 …); … E1–E10 (§0.2 L60, §0.7 L26–34 …); promise (b), §10.1 and §9.18 (§0.1 L30, §0.6 L18)" | Each line cited is as described. | None. |
| #16 | A-20 | §0.2 L51–58, L55; register CON-0025 basis and history | **faithful in part** | edit "Its recorded faults are faults of support *(the earlier INVALID grade, re-graded PROVISIONAL … C-01, rested on them; …)*: (i) … (ii) … (iii)"; register history "stays INVALID: besides missing support …, a demonstrated consistency failure: the conflict with CON-0027's purpose … and S0032's contradiction of its own REV 2" | Searched the CON-0025 row for "C-01". The re-grade withdrew the consistency failure. | Two faults. (a) The INVALID grade did not rest on the support faults alone. (b) Item (ii) is presented as a current support fault, but its own note says it counts against CON-0027, not CON-0025. The Professor wrote this adaptation; the record says "the three items stay: they are the support faults that hold now". **F1.** |
| #17 | A-10 | §0.2 L58; S0032 L8–32 via CORPUS-ALLOWED | faithful | S0032 L25 "CLAUDE.md: 'determine whether it is a new dimension, an overloaded existing dimension, or merely another value.' INTENDED overloaded the evidence dimension."; edit "**Src:** the file applies the model-integrity test … to its own evidence scale, quoting the rule [S0032 L25]. *Int:* the first such case in the sources read so far (a search result)" | Searched S0032 L10–29. L27 supports "intent is derived". | "Model-integrity test" is the book's name for the quoted rule. The edit is accurate. The Professor expanded A's text slightly. |
| #18 | A-08 | §0.2 L59; S0032 L198; S0034 L14; §1.9 L59–62 | faithful | S0032 L198 "No capability or check in the repository **enforces** — every one is advisory"; S0034 L14 "18 enforced lint rules"; edit "conflicts with S0034's same-day '18 enforced lint rules', and with Ch. 1 §1.9's later census (SI, 2026-08-16) … as far as those checks existed on 2026-08-02 (not shown)" | Both sources are dated 2026-08-02 in CORPUS-ALLOWED. The census is "SI L206–231" (L59 header). Map L530 read. | None. |
| #19 | A-14 | §0.2 L61, L73; S0023 L44–52; S0026 L100–109 | faithful | S0023 L49 "provide a reusable engineering platform …"; L52 "the text is product-agnostic"; S0026 L106 "demonstrably improves PublicDigit delivery"; edit "two different wordings … product-agnostic (S0023) and PublicDigit-specific (S0026); they conflict under the product-neutral reading (F1, open for the mission)" | Map F1 (L123) read: "Open for the mission". | None. |
| #20 | A-16 L12 | §0.3 whole | faithful | before ";*(consolidation S0101–S0130), A R0-2)"; after "; consolidation S0101–S0130, A R0-2; stray markup removed …)" | None. | None. |
| #21 | A-16 L38 | §0.3 L33–38 | faithful | "(The next two sentences belong to the second weakness above, the values outside the declared lists, not to this note; …)" | L33–36 are the "second weakness". The two sentences are "Either the value lists are incomplete…" and "**Open, testable:** …". | The Professor's wording (in-place annotation, line-number guard). The record allowed it. |
| #22 | A-09 | §0.3 L7, L44; S0004 L30–41 | faithful | S0004 L36 "Candidate · Approved · Current · Deprecated · Historical · Retired · Superseded · Archived … lifecycle states of KNOWLEDGE, not documents"; edit "with Candidate, Approved, Current and Retired (no mapping of Candidate and Current to Draft and Canonical is stated)" | The source states no mapping. | None. |
| #23 | A-04 §0.6 | §10.1 L44–56, L76; §0.9 L6; map L131 | faithful | §10.1 L50 "Every row is at most S0"; L54 "That no non-specific solution provides it is a hypothesis"; L76 "row 1's non-substitutability is a hypothesis"; L55 cites T10-02; edit "S0, its non-substitutability a hypothesis, T10-02" | The record's "REPORT-A's L53 is the separator" is right: L53 is `|---|`. | None. |
| #24 | A-04 §0.8 | as #23 | faithful | "(core under promise (b); S0, its non-substitutability a hypothesis, T10-02; …)" | §10.1 L76 says row 1 is core under every option. "Under (b)" is narrower but true, and it matches §0.6 L18. | The Professor's adaptation (adds "core under promise (b)"). |
| #25 | A-05 | §0.9 L5; §5.4 L38; register CON-0080 | faithful | §5.4 L38 "`[CON-0080 · provisional]`"; register status PROVISIONAL; edit "its gap operator (CON-0080, provisional; …)" | None. | None. |
| #26 | A-17 | TODO Ch. 0 L39–43; register CON-0025, 0028, 0024, 0051 | faithful | each concept cell "PROVISIONAL (was INVALID …; re-graded …)"; register status of all four is PROVISIONAL | T0-17 (CON-0027) stays INVALID, as the register has it. | None. |
| #27 | A-11 | register CON-0018 basis and history; §1.2 L76; S0018 L75–97 | faithful | history "the defect is the merge of senses within the meaning ('how much to trust', evidential, with 'changed only by a governance act', authority)"; S0018 L81 "how much should I trust it? … by a GOVERNANCE ACT"; L94 | The old basis anchors for the "evidential" and "reusability" senses (L46, L105, L117) are gone from the basis. §1.2 L76 still holds them. I did not open S0018 L46, L105, L117 (limit). | Faithful to the C-06 wording. Optional: restore those anchors. |
| #28 | A-12 | ROLE-CLASSIFICATION §2; register 16 rows; §9.19 L183–223; §5.3 L40–46 | **faithful in part** | see §2 | see §2 | Fifteen tags follow. The CON-0016 tag cell says L192 "reads it", which is more than L192 and L209 show. **F3.** |
| #29 | CON-0186 register | register CON-0186; integration §7 | faithful | basis "a second, independent verdict at the consolidation S0755–S0786 (A, VALIDATED as a target; confirmed on report by the integration)" | Status VALIDATED unchanged. | The history entry puts "(A-12)" before both the role tag and the closed single-reviewer note. That is ambiguous; it is not unfaithful. |

## 2. Role tags table (record §6.2)

The tag cell names only the deciding criterion. For application and later criteria, the "no" of criterion 1 is plausible: none of these is a theorem, ruling, Req, clause of D, published-language item or deliverable answer.

| Concept | Tag | Criterion | Judgement | Reason |
|---|---|---|---|---|
| CON-0016 | core | 1 (removal) | **follows in part** | See below this table. |
| CON-0017 | record of the estate | 4 | follows | S0018's partition as stated; INVALID as a definition. |
| CON-0018 | record of the estate | 4 | follows | S0018's merged sense. |
| CON-0019 | supporting (notation) | 3 | follows | A's ground. The expiry clause is the book's addition (§9.13 L87), not a premise of a settled result. |
| CON-0020 | record of the estate | 4 | follows | "Only by refutation" is S0018's clause (register basis). |
| CON-0021 | record of the estate | 4 | follows | No home in the text; S0018's kind. |
| CON-0022 | record of the estate | 4 | follows | As CON-0021. |
| CON-0024 | supporting (lens) | 3 | follows | A test that generates questions about missions; built from one case. |
| CON-0025 | application | 2 | follows | The estate's enacted mission. |
| CON-0026 | application | 2 | follows | One organisation's three authority systems (register: n = 1). |
| CON-0027 | application | 2 | follows | Names the product (PublicDigit). |
| CON-0028 | application | 2 | follows | A design candidate (AI-native product). |
| CON-0076 | supporting (lens) | 3 (after 1 "no") | **follows; stated reason incomplete** | §5.3 L40 "(Ded, given the scope premise, which is Int)"; L42 "The scope premise (Int, the book's reading)". C2 is not on criterion 1's list, so 1 is "no". The tag cell does not state criterion 2 or why "lens". A left the core/lens choice open and did not argue criterion 2. Optional: add the criterion-2 answer to the tag cell. I do not rule on it. |
| CON-0084 | supporting (notation) | 3 | follows | The "adapter" senses split. The tag cell does not state criterion 2. |
| CON-0163 | supporting (notation) | 3 | follows | A name for the restated form. |
| CON-0186 | application | 2 | follows | The estate's generative tier model, a target. |

**CON-0016, detail.**
- §9.13 does not carry CON-0016. A grep for "CON-0016" in §9.13, §9.15, §9.18 and §10.1 finds nothing. Grepping §9.13 for "provenance" finds one unrelated line.
- §9.19 L192 cites CON-0016 only in the status column: "Authority | ~ (CON-0016, provisional; the row copied ✓ from BOOK-OUTLINE L13 …) | read (CE*) | removal model".
- The removal model itself (L209) is stated for "Authority (acts, grants)". CE* reads acts and grants, not the provenance × standing pair.
- §9.19 L185 says the status "is **not** evidence of necessity".
- So the tag rests on the book's own identification of the candidate primitive "Authority" with CON-0016, not on a result that reads the provenance and standing halves.
- The Ch. 2 index (L27) has a precedent for "not tagged: the reviewed evidence did not confirm a role" (CON-0056). Whether the tag stands is for the Principal; I do not rule.
- Fix: **F3**, which corrects the wording only.

## 3. VERIFY-FIRST table (A-02 to A-21 except A-06; the 19 findings accepted on A's evidence)

| Finding | Defect exists | Evidence |
|---|---|---|
| A-02 | yes | §1.4 L28 states an open point; L29 "only an act closes it" omits it. |
| A-03 | yes | §1.6 L35 and L46 omit "recognized". L13, L15 and the title carry it, and L15 says each use should name its reading. |
| A-04 | yes | §10.1 L50, L54 and L76 carry S0 and the hypothesis. §0.6 L18 and §0.8 L28 did not. |
| A-05 | yes | Register CON-0080 is PROVISIONAL. §0.9 L5 omitted it. |
| A-07 | yes | §1.2 L53 used "valid" for checkable form; 1.12-2 L24–26 uses "valid" for occurrence. |
| A-08 | yes | S0032 and S0034 are both dated 2026-08-02; §1.9's census is SI of 2026-08-16. |
| A-09 | yes | S0004 L36 lists Candidate. §0.3 L7 has no Candidate. |
| A-10 | yes | S0032 L25 quotes the rule and applies it. |
| A-11 | yes | The basis cell held the pre-C-06 wording. The history cell and §1.2 L76 hold C-06's. |
| A-12 | yes | The 16 role cells were empty. See the CON-0016 note in §2. |
| A-13 | yes | "verified" at the platform-code reads without Ind. §1.9 L17 shows the Ind form. |
| A-14 | yes | S0023 L49 is product-agnostic; S0026 L106 is PublicDigit-specific. |
| A-15 | yes | §1.6 L31 gave "Authority = act × scope × time" with no sense. §1.2 L82 says each use names one. |
| A-16 | yes | The stray "*(" at L12; the two sentences at L38 belong to L33–36. |
| A-17 | yes | The TODO concept cells said INVALID. The register says PROVISIONAL for CON-0025, 0028, 0024 and 0051. |
| A-18 | in part | No source anchor exists. "No definition" does not hold: §1.9 L25 and §2.10 L20 gloss the label. |
| A-19 | yes | The preamble notes did not cover the uses; each cited line exists. |
| A-20 | yes | The clause led with the superseded grade's reasons. |
| A-21 | yes | The "see the bullet … and its neighbour" pointer is ambiguous. L26–28 hold "Two running configurations". |

**Record statement "All confirmed. No non-edit disposition was needed."** Supported in part.
- A-18: "no definition" is not confirmed (see #11).
- A-12: CON-0016 was not confirmed against §9.13 as A asked. The Professor re-grounded it at §9.19 L192. The record's own §6.2 says so, but §6.3 says "All confirmed" without that exception.

## 4. Restatements

Each listed place was read at the cited line unless I say otherwise.

**Do not carry their claim, or still carry replaced wording**
- **THEORY-MAP L31** (A-15): "…§9.13 L87): authority = act × scope × time." It keeps the unlabelled "authority = … ×". The same line names the grant's scope and period, and A and the record judge it consistent. The record's "names the grant sense" is only partly true. Fix **F4**, optional.
- **THEORY-MAP L484**: "grant authority, an actor's permission (§1.6, §1.13: act × scope × time)". It names the sense and keeps "×". Consistent; no fix.
- **§1.14 L103** (A-15, Part 2's ground, listed): "With act × scope × time (§1.6)".
- **§1.14 L269, L337, L351, L362, L399 and L449** (A-03, Part 2's ground): R3 lists them. They restate "standing changes only by recorded acts (§1.6)" and similar. I read L269 only. It says "The axiom says **standing** changes only by recorded acts (§1.6)", without the reading. They are not named in the record's A-03 disposition. The record's search strings "only acts change standing" and "no property except an act" cannot find these variants.
- **Register CON-0025 basis** begins "invalid because (i) …". It is a PROVISIONAL concept. This is the wording A-20 replaced in §0.2 L51. The history cell carries the re-grade. Fix **F9**, optional.
- **§1.15 L30**: "| Observation | Measurement/Observation |". See the dispositions table. Fix **F5**, optional, in Part 2's scope.
- **Index rows 00.00 L27–35 and 01.00 L39–50**: titles only. They carry. §1.6's title "Nothing but an act confers recognized standing (given A1, stipulated)" matches.
- **Map L13, L32–L40, L111, L123, L131, L530 and L549**: they carry. L530 is consistent with #18.
- **Ch. 0 TODO and Ch. 1 TODO rows**: no remnant. T1-31 (L54) is about the provenance × standing "×".
- **Change log, four new rows**: match the edits (§5).

**Outside Ch. 0–1, needing the same change and not listed as a Part 5 input or checked in Part 2**

These were read at the R3 line, or at the line the record names. The Principal's Q3 named only A-01, A-03 and A-07; none of these is an input to Part 5.
- **A-03:** §5.01 L27 (`chapter_05/05.01-decision-docket.md`) "This is the axiom of Ch. 1 §1.6 (only acts by authorized humans change standing)". §8.38 L49 (`08.38-…md`) "2. Standing changes only by a recorded act; … | A1 (§1.6)". §8.142 L98 (`08.142-…md`) "Standing comes only from recorded acts of grant holders (A1)". §8.120 L53 states "Standing comes only from a recorded act (Q1); every standing transition points to an act (§1.6)"; I do not judge whether it names a reading. For §8.107 L50, the integration's R3 table lists it, and the proposal's Part 5 has it as S F3.
- **A-15:** §2.8 L33 "So authority is **act × scope × time**" and §9.07 L122 "§1.6's act × scope × time". The record carries these to Ch. 2's and Ch. 9's rotation. They are restatements of the corrected §1.6 L31.
- **A-13:** §2.8 L276 "verified `scripts/lib/config-guard.sh` L6". The record carries it. It is the same code read, and the line itself says "'Verified L6' confirms the rule's text, not the gate's behaviour".
- **A-18:** §2.10 L20 (carried by the record).
- Optional fixes: **F6, F7, F8, F10, F11, F12**.

## 5. Dispositions table (record §6.4, §8 and §7–§11)

| Item | Judgement | Phrase read | Reason |
|---|---|---|---|
| B's concepts CON-0013, 0014, 0015, 0023, 0266 "to Part 2" | **not supported** (the record's reading is stated; the Principal rules) | proposal §8 Part 1 "Roles (A-12, merged with B's tables 2 and 3): tag in the register the 16 untagged concepts homed in Ch. 0 and Ch. 1" | Proposal §0 Part 2 and §8 Part 2 list no role-tag item. So no Part carries the five tags in the proposal as written. The record states its reading as a reading (§0 "Reading of the proposal, stated for the verifier"). Settling reason (not mine to rule): "Part 2 is commissioned to tag CON-0013, CON-0014, CON-0015, CON-0023 and CON-0266, or the Principal rules that the proposal's 16 is A's count". After Part 1, five untagged homes remain (see §7). |
| §2.10 L20 (PK-P4) "carried to Ch. 2's rotation" | supported (scope) | "Q3 names only the copies of A-01, A-03 and A-07" | Outside Ch. 0–1. The line glosses the label (see #11). |
| No role marks in summaries | supported | "Q2 (ii) … no summary" | The record cites the Principal's Q2 (ii) "No, stays carried"; REPORT-A says Ch. 0–1 have no chapter summary. |
| Concept verdicts "recorded in SETTLEMENT.md" | supported in part | "recorded in SETTLEMENT.md as reached; no status change" | Status change: none (the diff shows every status cell unchanged). No SETTLEMENT.md is in the files I may open, and proposal §11 puts it after stage 2. Whether it exists is not shown. |
| §1.15 L30 "not affected by A-06" | **not supported** | "| Observation | Measurement/Observation |" under L21 "GKC's six natures are Decision · Definition · Constraint · Description · Finding · Measurement" | The same label, "Measurement/Observation", is not among GKC's six natures. It is another claim, but the same defect. The record's "recorded for Part 2's reader-B check" is the right carry, but "not affected" is too strong. Settling reason: "same label; carried to Part 2 for B's check". Optional text fix **F5**. |
| §8.105 L43 and index L120 "not affected" | supported | §8.105 L43 "In S0399 evidence defeats; in D only acts change standing"; "Within D standing at a cut is evaluated from the acts recorded up to it (§9.13.2)" | A statement within D. Index L120 reads "defeat by evidence not in D, only acts change standing (C2)". "In D" is only implied there. |
| §2.8 L33, §9.07 L122, §2.8 L276 "carried" | supported as scope dispositions | see §4 | They are named in §4 as restatements needing the change. |
| BASELINE-REVISIONS L33, L42, L56, L447 "not affected" | supported | L33 R1-3a "'only an act closes' (inconsistent)"; L447 "two incompatible ways"; L42 and L56 "verified" | Records of earlier corrections. |
| Record §6.2 "every register row has 14 fields; … the 16 tagged rows change" | supported | `csv` parse: 279 rows including the header, all 14 fields; the diff changes exactly 16 rows (CON-0016–0022, 0024–0028, 0076, 0084, 0163, 0186) | The commission's "plus CON-0018 and CON-0186" double counts: both are among the 16 (their basis, reviewed and history cells also changed). |
| Record §6 line counts | supported | diff: 47 removed, 51 added over 18 files; the 4 extra are the change-log rows | 17 files have added = removed. |
| Record §7 checks | supported in part | I reran `register_home_check.py` (254 rows, 0 flags, 5 untagged homes) and `corpus_quote_check.py` (28 / 1 / 3 / 1 / 6 found, 0 not found): identical. `mechanical_checks.py` on 15 files: 233 resolved, 0 unresolved. I did not rerun `claim_copies_check.py`. | None. |
| Record §10 deviations | supported as records | consistent with the files | I verified only the final state of the register, not the faulty first write. Acceptance is the Principal's. |
| Commit order (§5 and §11) | supported | §5 "Order note: proposal §11 item 6 said 'commits only after the verifier's judgements are resolved'. The GE's instruction … asks for the commit before the verifier." | Matches proposal §11 item 6 (L269) and the commission's State section. |
| Change log, the 4 rows (`01.99-change-log.md`) | supported | each row's list | Each row matches the edits in §6.1, and Ch. 0's edits are in row 3, as the record states. Precedent rows L54 and L56 confirm. |

## 6. R3

**Rerun.** `inbound_citations.py --root <lane>` on the 13 targets. Result: 0 claim lines, 0 concept lines, 874 section-only lines (926 output lines).
- The record says 911. I did not reproduce it, and the difference of 37 is unexplained. The kind of every line is the same.

**Does the disposition hold?** In part.
- It holds for A-01 (the §2.4/§2.10/SEQ lines), A-02, A-04, A-05, A-06, A-07 (§9.08 L18 is the only "valid iff" line), A-08, A-09, A-10, A-14, A-16, A-17, A-18 (the §1.9 uses), A-20 and A-21.
- **Sample read.** R3 lines §5.01 L27, §8.38 L49, §8.120 L53, §8.142 L98, §1.14 L103, L269, L442, L549, §2.8 L33, L276, §2.10 L20, §2.11 L29, §9.07 L122, §9.08 L18, §8.105 L43, index L120. In addition: keyword scans of the output ("valid iff", "only if an outcome", "only acts", "confers", "standing changes", "verified", "gap operator", "Measurement/Observation", "Constraint", "nature", "dimension", "PK-P4", "model-integrity").
- **It does not hold for A-03.** The record's strings find only two phrasings. Lines that vary the wording are undisposed: §5.01 L27, §8.38 L49, §8.142 L98 (and §8.120 L53, not judged), plus the §1.14 lines (Part 2's ground).
- **It does not hold fully for A-15.** THEORY-MAP L31 keeps the replaced form.
- **Limit.** The tool output truncates each line near 200 characters. I did not read the other roughly 800 lines whole.

## 7. Exact fixes

Each edits one line, so no line number moves. Quoted old strings are copied from the files as they stand now.

**F1 — `06-theory/manuscript/chapter_00/00.02-what-knowledgeos-names.md` (L51, #16)**
- Old: `faults of support *(the earlier INVALID grade, re-graded PROVISIONAL at the consolidation S0428–S0452, C-01, rested on them;`
- New: `faults of support, (i) and (iii) below; (ii) is recorded but counts against CON-0027 *(the earlier INVALID grade, re-graded PROVISIONAL at the consolidation S0428–S0452, C-01, rested on these and on a consistency failure that C-01 withdrew;`

**F2 — `06-theory/manuscript/chapter_01/01.09-how-a-principle-becomes-real.md` (L25, #11)**
- Old: `a label of the foundations with no definition or anchor in the book, consolidation S0755–S0786, A-18`
- New: `a label of the foundations, glossed here and at §2.10 L20 as a trust principle but with no source anchor in the book, consolidation S0755–S0786, A-18`

**F3 — `06-theory/CONCEPT-REGISTER.tsv` (CON-0016, role cell, #28)**
- Old: `core (removal: the authority row of §9.19's removal model, L192, reads it) (W8; consolidation S0755–S0786, A-12)`
- New: `core (removal: §9.19 L192 gives the candidate primitive Authority, CON-0016, a removal model, stated at L209 for acts and grants and read by CE*; that CE* reads the provenance and standing halves of CON-0016 is not shown there; criterion 1) (W8; consolidation S0755–S0786, A-12)`

**F4 — `06-theory/THEORY-MAP.md` (L31), optional**
- Old: `): authority = act × scope × time. Named readings`
- New: `): grant authority (§1.2 L86) = act ∧ scope ∧ time (conditions). Named readings`

**F5 — `06-theory/manuscript/chapter_01/01.15-the-pks-concept-vocabulary-tested.md` (L30), optional, Part 2's ground**
- Old: `| Observation | Measurement/Observation | |`
- New: `| Observation | Measurement or Finding (GKC's six natures, L21, have no "Observation") | |`

**F6 — `06-theory/manuscript/chapter_05/05.01-decision-docket.md` (L27), optional, for Part 5's verify-first**
- Old: `(only acts by authorized humans change standing)`
- New: `(A1-recognized: only a recorded act by an authorized human effects a recognized standing change)`

**F7 — `06-theory/manuscript/chapter_08/08.142-a-minimal-record-any-regime-can-run-over-agreed-in-direction-a-truth-oracle-and-a-possible-worlds-kernel-a-divergence-and-unknown-split-in-form.md` (L98), optional**
- Old: `Standing comes only from recorded acts of grant holders (A1)`
- New: `Recognized standing comes only from recorded acts of grant holders (A1-recognized)`

**F8 — `06-theory/manuscript/chapter_08/08.38-reliability-is-not-standing-one-chain-carries-four-axes-and-authority-has-three-meanings.md` (L49), optional**
- Old: `| 2. Standing changes only by a recorded act; correctness`
- New: `| 2. Recognized standing changes only if a recorded act effects it (A1-recognized); correctness`

**F9 — `06-theory/CONCEPT-REGISTER.tsv` (CON-0025, basis cell), optional**
- Old: `invalid because (i) no ratification record (MQ-1`
- New: `earlier graded invalid because (i) no ratification record (MQ-1`

**F10 — `06-theory/manuscript/chapter_02/02.08-scope-silence-and-three-valued-applicability.md` (L33), optional**
- Old: `So authority is **act × scope × time**:`
- New: `So grant authority (Ch. 1 §1.2 L86) is **act ∧ scope ∧ time**:`

**F11 — `06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md` (L122), optional**
- Old: `This is §1.6's act × scope × time and §1.14.1's act window.`
- New: `This is §1.6's conditions (act ∧ scope ∧ time, grant authority) and §1.14.1's act window.`

**F12 — `06-theory/manuscript/chapter_02/02.08-scope-silence-and-three-valued-applicability.md` (L276), optional**
- Old: `verified `scripts/lib/config-guard.sh` L6)`
- New: `Ind: the Professor's reading of `scripts/lib/config-guard.sh` L6; not re-checked in review)`

I did not run `line_ref_check.py` on these wordings: each adds no line reference except F2 ("§2.10 L20"), F3 ("L192", "L209") and F4/F10 ("§1.2 L86"), which I read.

## 8. Summary

- **Edits judged:** 29 (#1–#29).
- **Faithful:** 26.
- **Faithful in part:** 3 (#11, #16, #28).
- **Not faithful:** 0.
- **Dispositions not supported:** 2 (B's five concepts to Part 2; §1.15 L30 "not affected").
- **Dispositions supported in part:** 3 (the concept-verdicts record; the record's §7 check account; the VERIFY-FIRST statement "All confirmed").
- **Restatements:**
  - Carrying replaced wording: THEORY-MAP L31 (A-15); register CON-0025 basis.
  - Inside Ch. 1, Part 2's ground: §1.14 L103, L269 (and L337, L351, L362, L399, L449 as listed by R3, not read whole), §1.15 L30.
  - Outside Ch. 0–1, not listed as a Part 5 input: §5.01 L27, §8.38 L49, §8.142 L98 (A-03); §2.8 L33, §9.07 L122 (A-15); §2.8 L276 (A-13).
- **R3:** 874 section-only lines (the record says 911; the difference is unexplained); the A-03 and A-15 dispositions do not hold in full.
- **What I did not rule on:**
  - The Principal's reading of "the 16" (proposal §8 Part 1 "merged with B's tables 2 and 3"). The record's §0 states its reading and the reason. Part 1's edit #28 depends on it: five untagged homes remain in Ch. 1.
  - Whether CON-0016 stays core.
  - Whether any carried line is accepted.

## 9. My own deviations

1. One command began with `cd /tmp 2>/dev/null;` followed by a fixed-string search (an `cd` is not allowed).
2. One Bash call assigned a shell variable (`M=<path>`) and built several paths from it. The permission layer refused it before it ran; nothing was read through it. I re-issued each read with full literal paths.
3. One search named a guessed filename that does not exist (`01.10-ids-and-claim-identity.md`). Nothing was opened. I found the real name through the Ch. 1 index (`01.10-identity-of-knowledge-items-needs.md`).
4. Beyond the listed ranges: I read `SETTLEMENT-PROPOSAL.md` L1–122 (which covers §0–§4 plus part of §5–§7), L150–179, L224–235 and L258–297. I read the Rulebook's §6 at L179–211 only, not whole.
5. I opened or searched §9.13 (grep for "provenance", "§1.2", "CON-0016"), §9.15 and §9.18 (grep for "CON-0016") but not whole. I opened §0.7 by a fixed-string search for "§2.8.8" and "E3" only. I did not read S0018 L46, L105 or L117.
6. I used pipes (`head`, `cut`, `sort`, `uniq`, `grep -v`) and one `grep -E` regex on diff and scratch content, not for filenames. I used `python3 -I -c` for CSV parsing of the register, with the path written out.
7. I wrote scratch outputs only in my session scratchpad (`lrc.txt`, `r3.txt`).
8. No git command, no glob, no loop, no corpus or book text sent anywhere, no edit.

## 10. Files opened, and searches and commands run

Prefix: `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/` = D. Lane root = `D` + `knowlegeos_manual_theory_20261018/`.

**Opened (Read, whole unless noted)**
- Commission: `…/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-COMMISSION-PART-1.md`.
- `…/03-methodology/REVIEWER-INSTRUCTIONS.md`.
- `…/03-methodology/RULEBOOK-v1.7.md` (L179–211 only).
- Change record and diff: `STAGE2-PART-1.md`, `SETTLEMENT-DIFF-PART-1.txt`.
- `REPORT-A.md`.
- `INTEGRATION-REPORT.md` (L148–167, 190–230, 257–282, 541–593).
- `SETTLEMENT-PROPOSAL.md` (L1–122, 150–179, 224–235, 258–297).
- `…/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (L20–45).
- Book files: `00.03`, `00.06`, `00.08`, `00.09`, `00.01` (L24–32), `00.00-index.md` (L20–40), `01.00-index.md` (L36–52), `01.01`, `01.02` (L14–113), `01.04`, `01.06` (L1–30), `01.09`, `01.11`, `01.12`, `01.99-change-log.md` (L54–56), `chapter_01/TODO.md` L54.
- `THEORY-MAP.md` lines 13, 31, 32–40, 111, 123, 131, 484, 530, 549.
- `BASELINE-REVISIONS.md` lines 33, 42, 56, 447.
- Other chapters: `01.14` lines 103, 269, 442, 442, 549; `01.15` L14–40; `02.08` L33, L276; `02.10` L20; `02.11` L29; `05.03` L34–49; `05.04` L34–41; `05.01` L27; `08.38` L49; `08.105` L43; `08.120` L53; `08.142` L98; `09.07` L122; `09.08` L18; `09.19` L180–238; `10.01` L44–79.
- Corpus, through `D/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`: S0004 (L30–41), S0018 (L55–114), S0023 (L44–52), S0026 (L100–109), S0032 (L8–32, L190–204), S0034 (L8–19), all under `D`.

**Searches and commands run** (each with full literal paths)
- `sha256sum` on the 21 State files.
- `grep -F` on `CORPUS-ALLOWED.tsv` for S0004, S0018, S0023, S0026, S0032, S0034.
- `grep -F` on the chapter indexes `05.00`, `10.00`, `02.00`, `09.00`, `01.00`, `08.00` for section filenames.
- `grep -F` for "CON-0016", "provenance", "§1.2" in `09.13`, `09.19`, `09.15`, `09.18`, `10.01`.
- `grep -F` for "only acts change standing", "confers standing", "act × scope", "only acts" in `01.06`, `01.00`, `01.02`, `01.04`, `00.00`, `00.06`, `chapter_01/TODO.md`.
- `grep -F` for "valid iff", "Measurement/Observation", "No new dimension", "incompatible", "no check enforces", "Approved, Current", "PK-P4" and related strings in `THEORY-MAP.md`, `CONCEPT-REGISTER.tsv`, both TODO files.
- `grep -F` for "§9.13", "§9.15" in `01.10`, `01.12`, `01.02`, `01.06`; `grep -F` for "§1.6" in `01.03`; `grep -F` for "§2.8.8", "E3" in `00.07`.
- `grep -c -E '^\+'` and `'^-'` on the diff (51 added, 47 removed after the 18 header pairs).
- `python3 -I -c` CSV parse of `CONCEPT-REGISTER.tsv` (279 rows, 14 fields each; 16 role cells printed).
- Lane tools, `python3 -I`:
  - `inbound_citations.py --help` and `--root <lane>` on §1.9, §1.11, §1.4, §1.6, §1.2, §1.12, §0.2, §0.3, §0.6, §0.8, §0.9, §1.1, §1.8 (output to scratchpad `r3.txt`).
  - `line_ref_check.py --help` and on 9 changed files (output `lrc.txt`).
  - `register_home_check.py`.
  - `corpus_quote_check.py` on 00.02, 00.03, 01.06, 01.09, 01.11.
  - `mechanical_checks.py --help` and `--files` on 15 changed files.
- Scratch greps over `r3.txt` and `lrc.txt` for the strings listed under R3.

All scratch output is in `/tmp/claude-1891886374/s/725670629544/scratchpad/` (`lrc.txt`, `r3.txt`).
