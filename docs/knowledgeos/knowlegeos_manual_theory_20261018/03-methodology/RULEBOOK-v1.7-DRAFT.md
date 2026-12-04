# Rulebook v1.7: draft (change set against v1.6)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's draft**, on the Principal's decision of 2026-12-04T11:11:05Z ("open the S0723 consolidation, decide class B on the draft"). It **decides nothing**: class A changes are drafted as the agenda placed them; class B changes are proposals awaiting the Principal's decision on this draft; A6 is drafted as decided on 2026-12-04T10:55:30Z (option B). Rulebook v1.6 stays in force until v1.7 is **approved, synchronised and activated** |
| Form | A **change set**: each entry names its v1.6 location, quotes the v1.6 text it changes (verbatim, checked), gives the proposed text and its evidence. The integrated v1.7 text is written only after the Principal's class-B decisions and the independent review, so that it is written once. v1.6's **section numbers** are kept, so citations in the book and records stay valid |
| Sources | `RULEBOOK-v1.6.md`; `RULEBOOK-v1.7-CANDIDATES.md`; `RULEBOOK-v1.7-AGENDA-20261204.md` (corrected `e5c8045b3`); Phase A `RETROSPECTIVE-v1.6-PHASE-A-20261204.md` (`51c73bf1f`); window-size note (`6dcb6ed49`); A6 brief (`b45bf36e3`) |
| Check | `03-methodology/checks/check_rulebook_v17_draft.py` (D1–D7), committed before this draft (`d41d34e2b`; its ID collection corrected `22c4c1b0c`, before the draft) |

**Labels.** **[V]** from the records · **[I]** interpretation · **[U]** not established. Proposed text is in quotation blocks (`> `).

## 1. Class A: drafted changes

### C-01 (V17-08, class A): one authoritative home per claim
- **v1.6 location:** §4 (writing), after "Qualifiers travel with the claim"; §6.5 item 1 (change record).
- **v1.6 now:** "a body sentence, index row, map line or summary line that restates a qualified claim carries the qualifier."
- **Evidence [V]:** Phase A (`51c73bf1f`): 67 of 113 correction rows in C197–C200 changed a restatement or a record, not a claim; the corrections stage was the largest timed stage in C195–C198. V17-04's five windows; C200 V1 22 of 67 rows in part, mostly restatements (`6381bb0b7`).
- **Proposed text (§4, new bullet):**
> **One home per claim** *(v1.7: V17-08)*. A claim's **home** is its numbered header and body in its section. Every other appearance is a **copy**: the section title, the .1 plain-language items, .5 and .6, the chapter index row, the theory-map line, the change-log row, chapter and block summaries. A copy either **points** to the home (claim ID and §) or restates it; a restating copy carries every qualifier, condition, modal, quantifier and scope its home carries. `SETTLEMENT.md` §1 and §3 **point** to claims by ID and do not restate their wording. A settlement correction is made **in the home first**; each copy is then brought into line, and the copies check (`claim_copies_check.py`) lists, for every claim in scope, each copy and the qualifying words of the home it lacks. The check runs before every review and before every settlement commit, with its output in the window's check report. It is an **aid**: it stays advisory until an acceptance test with planted drops has shown its recall and precision, as for qualifier check Part A (§2 step 8); Part B (§6.4) is unchanged and stays authoritative.
- **Proposed text (§6.5 item 1, added sentence):**
> A correction that changes a claim records the home edit once; the copies brought into line with it are listed by the copies check's output, not as separate rows, unless a copy needs wording of its own.
- **Tooling:** `claim_copies_check.py`, new, built test-first on the settled windows C194–C200 (their V1 and V2 restatement findings as labelled cases).
- **[I]** Pointers in SETTLEMENT §1/§3 remove the record rows without any tool; the tool addresses the book's own copies. Part B is not narrowed: no recall is measured yet.

### C-02 (V17-13, with V17-09 and V17-10 merged, class A): mechanical checks before a wording is applied
- **v1.6 location:** §6.5 item 1 (change record); §2 step 8.
- **v1.6 now:** "A reviewer's proposed wording is a proposal, checked against the home like draft text."
- **Evidence [V]:** Phase A (`51c73bf1f`): V2 found 8 of 94 rows carrying V1's wording in part and 5 of 12 carrying the Professor's own wording (one-sided Fisher p 0.0062). *(Note after review T-12, response matrix `8a60d5102`, added after verification `6b206a2c0`: the Fisher figure treats rows as independent although they cluster by window and claim, and the wording's origin is confounded with the kind of row; it overstates certainty.)* V17-09: C197 V1's minimum fix carried a new defect (`ba78db318`). V17-10: C198's "corrected" line reference was wrong (`9d84c8bae`); C200 X-26's lines blank or markup (`719f6c046`). The GE's string checks written before fixes caught status and wording errors in every window C197–C200 (e.g. `2d844dd36`, `b34aae537`).
- **Proposed text (§6.5 item 1, added after the sentence quoted):**
> **Before any correction wording is applied**, whoever wrote it (the editor, a reviewer or a verifier) *(v1.7: V17-13, V17-09)*: (a) every line reference it adds or changes is checked by tool against the source or home line (`line_ref_check.py`: the line exists, is not blank or markup, and holds the cited words where the wording quotes or names them); (b) every quotation it adds is checked by the quote check; (c) the Governance Engineer writes a string check of the expected wording before the fix is applied, and the fix is committed only when it passes. A tool result is evidence of strings, never of fidelity; the verifier's judgement (item 2) is unchanged.
- **Proposed text (§2 step 8, added to the mechanical checks):**
> **Line references** *(v1.7: V17-10)*: `line_ref_check.py` runs over every line reference a changed section adds or changes; a flag is corrected or explained before the review.
- **Tooling:** `line_ref_check.py`, new, test-first (C198's L341/L342 and C200's X-26 lines as cases).
- **[I]** The priority is wording no verifier gave; the check applies to all wording because it costs no judgement.

### C-03 (V17-12, class A): a generated rulebook extract per role
- **v1.6 location:** §6 (opening paragraph); §14 (dependencies).
- **v1.6 now:** "The reviewer works under **`REVIEWER-INSTRUCTIONS.md`** (in `03-methodology/`), which is the one home of how a review is done"
- **Evidence [V]:** time and tokens note (`5c1016940`): each reviewer and verifier reads the method files whole; C200 V1 about 2.0 M and V2 about 1.0 M weighted tokens (agenda, `5b009323d`).
- **Proposed text (§6, added after the opening paragraph):**
> **Role extracts** *(v1.7: V17-12, experiment until its trial reports)*: a commission may give a reviewer or verifier the **extract for its role** (`EXTRACT-<role>.md`) in place of this rulebook, beside `REVIEWER-INSTRUCTIONS.md`. An extract is **generated** by `rulebook_extract.py` from the marked paragraphs of this rulebook and the reviewer instructions, verbatim, with the source line of each; it adds and changes nothing, and this rulebook governs. The full rulebook stays on every copy list. The extract is used only after a trial on one window shows its tokens saved and no finding the role misses for want of the full text (§13, X-6).
- **Tooling:** `rulebook_extract.py`, new, test-first (every extract line found verbatim in its source).

### C-04 (V17-14, class A): a cheaper model for bounded tasks, after a trial
- **v1.6 location:** §13 (experiments).
- **v1.6 now:** "| — | — | *(none yet)* | — |"
- **Evidence:** the Principal's decision 2026-12-04T07:29:14Z (`d5b8dff37`); no prices or quality measured [U].
- **Proposed text (§13, new experiment):**
> **X-6, cheaper model and role extracts on settled windows** [experiment] *(v1.7: V17-12, V17-14)*. *Purpose:* to learn whether a bounded task (a second verifier on corrected rows; a blind inventory) done by a cheaper model, or with a role extract, finds what the existing reports found. *Design:* on settled windows only, never a live one: the task is rerun from the same commission, and its findings are compared with the saved report, row by row, by the Governance Engineer, who does not judge fidelity. *Measures:* rows judged alike and unlike; findings missed and added (each confirmed against the source by a reviewer on the stronger model); tokens. *Stop:* after three windows, or earlier by the Principal. *Use in live windows:* only by a later decision of the Principal on the measures. *Limitations:* counts on a purposive sample; one model family.

### C-05 (V17-15, class A): a larger window, as a trial with a stop rule
- **v1.6 location:** §3 (the window).
- **v1.6 now:** "at most **5**, within **about 4,000 lines**"
- **Evidence [V]:** window-size note (`6dcb6ed49`): v1.6 span 7 windows for 25 sources; fixed cost per window; with up to 8 sources within about 6,000 lines the same span would fit in about 4–5 windows (about 30–40 % fewer tokens) [I, extrapolated beyond 5,700 lines]. Phase A (`51c73bf1f`): verifier runs about 11 % of elapsed time; per-window stages dominate.
- **Proposed text (§3, replacing the quoted words):**
> at most **8**, within **about 6,000 lines** *(v1.7: V17-15, experiment X-7)*
- **Proposed text (§13, new experiment):**
> **X-7, larger windows** [experiment] *(v1.7: V17-15)*. *Design:* the window limits of §3 as amended; everything else in §3 unchanged. *Measures:* tokens per source and per 1,000 lines; V1's and V2's share of rows faithful in part; rows not faithful. *Stop rule:* after each of the first three larger windows, V1's share in part at most 32 % and V2's at most 40 %, and no row not faithful; if two of three exceed this, or any row is not faithful, the Governance Engineer reports to the Principal, who may return to 5 sources within about 4,000 lines. *Limitation:* it starts in the same span as other v1.7 changes and X-1's continuation, so its measures judge the combination, not the window size alone.

### C-06 (V17-17, class A): the direct line, and questions that never block
- **v1.6 location:** §14 (roles).
- **v1.6 now:** "**the Governance Engineer** prepares, checks and records decisions"
- **Evidence [V]:** decisions 2026-12-04T07:15:22Z (`16d68bae1`) and 08:16:57Z (`1384ec8a5`); C199 and C200 run with routine items relayed directly. C200: about 92 minutes lost when a question to the Principal was asked before routine steps (agenda §3, `5b009323d`).
- **Proposed text (§14, after the roles):**
> **The direct line** *(v1.7: V17-17)*: the Governance Engineer and the Professor exchange routine items session to session, each message logged with its time; each new session sends its name first. Decisions, and anything a rule reserves to the Principal, go to the Principal. **A question to the Principal never blocks a routine step already possible** (saving a report, sending it, running a check); it is asked after those steps are done.

### C-07 (A6, decided 2026-12-04T10:55:30Z): the high/normal boundary
- **v1.6 location:** §6.5 (severity); `REVIEWER-INSTRUCTIONS.md` § Severity (synchronisation).
- **v1.6 now:** "severity: critical, high, normal, as `REVIEWER-INSTRUCTIONS.md` defines"
- **Evidence [V]:** A6 brief (`b45bf36e3`); S0651 coding test under A6 (122/135, kappa 0.808).
- **Decided (option B):** A6 as drafted in `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` §A6, with one added line: "A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim's verdict, scope, status or home." The critical grade, F1–F4 and the critical stop stay **unchanged**.
- **Proposed text (§6.5, the severity bullet, added):**
> , with the boundary between high and normal as that document states it (A6, decided 2026-12-04T10:55:30Z); the first span under v1.7 reports its severity figures under v1.7 beside the v1.6 figures.

## 2. Class B: proposals for the Principal's decision on this draft

### B-01 (V17-04, class B): restatements outside the qualifier checks
- **Evidence [V]:** five windows C194–C198 (register); C200 (`6381bb0b7`); Phase A restatement 17 and record 50 of 113 rows (`51c73bf1f`).
- **Options:** enter v1.7 (extend qualifier check Part A to SETTLEMENT §1 and the change log) · tooling only · wait.
- **GE recommends:** **no separate text if C-01 is adopted**: C-01's pointers remove SETTLEMENT §1/§3 restatements and its copies check covers the change log. If C-01 is not adopted: enter v1.7 as the Part A extension.
- **Principal's decision: open.**

### B-02 (V17-05, class B): a blind role's starting context without outcomes
- **v1.6 location:** §6.3.
- **v1.6 now:** "Every report opens with its starting context (instruction files, repository state, commit subjects, other prompts) and whether any was used"
- **Evidence [V]:** C194 V2 and C195 W1 (register); C200 V2 saw commit subjects naming the string check's result (`719f6c046`).
- **Proposed text:**
> Commit subjects of drafts, reports and checks carry **no outcomes or counts** while a blind role of the same scope is still to run; the commission of a blind role states what its starting context may show *(v1.7: V17-05)*.
- **Options:** enter v1.7 · tooling only (a commit-subject check) · wait.
- **GE recommends:** **enter v1.7**: it protects the independence the verifiers rest on and costs nothing.
- **Principal's decision: open.**

### B-03 (V17-07, class B): a derived window status
- **Evidence [V]:** six occurrences C194–C197 (register); C200's scope check S3 (`e7a04d0a7`).
- **Proposed text (§4, one sentence):**
> A status line states only what has already happened; where `window_status.py` exists it writes every status place of a window from the settlement's head *(v1.7: V17-07)*.
- **Options:** enter v1.7 · tooling only · wait.
- **GE recommends:** **tooling only**, with the one sentence above entered if the Principal wants the duty stated; the tool removes the class.
- **Principal's decision: open.**

### B-04 (V17-11, class B): text similarity measured at the draft
- **v1.6 location:** §10 (measures); §3 (order of work).
- **v1.6 now:** "per source, its highest **text similarity** to an earlier-read source, measurement only, input to §2 step 3a (working instruction K9);"
- **Evidence [V]:** C198 (`5841d1e96`): S0718's near-copy unseen through draft and review; practised at the draft since.
- **Proposed text (§10, added):**
> measured **at the draft**, before the step-1 inventory *(v1.7: V17-11)*.
- **Options:** enter v1.7 · tooling only · wait.
- **GE recommends:** **enter v1.7**, as practised.
- **Principal's decision: open.**

### B-05 (V17-18, class B): minor access deviations on lane files
- **v1.6 location:** §6 item 6.
- **v1.6 now:** "touches only lane book files or allowed corpus already read"
- **Evidence [V]:** C200's grep on `02-FILES.jsonl` (decision 2026-12-04T10:33:02Z, `ed81e7c01`).
- **Proposed text (replacing the quoted words):**
> touches only lane book files, allowed corpus already read, or a lane file outside the book and the corpus that is not on the stop list (§7) and whose content did not reach the session *(v1.7: V17-18)*
- **Options:** enter v1.7 · tooling only · wait.
- **GE recommends:** **wait** for a second case: one case, decided by analogy without dispute; the analogy route works meanwhile.
- **Principal's decision: open.**

## 3. Unchanged in v1.7

- **Class C, wait for a second span:** V17-03 (separate count of computational finds).
- **Class D, not ripe:** V17-01 (reproducibility of each computational use; 0 cases), V17-02 (never-embed rule; 0 breaches), V17-06 (question-driven spans; a change of direction, the Principal's strategic choice).
- **Done without rule text:** V17-16 (`window_checks.py --sources`, fixed `a64183595`).

## 4. The [P5] question [I]

v1.7 again brings several changes in at one span boundary, against [P5]'s "one change at a time where it can be isolated". The GE proposes the same treatment as the v1.6 transition (§13, the [P5] exception of 2026-12-02T21:06:50Z), narrowed: C-02, C-06 and C-07 change records and severity coding, not reading; C-01 changes where corrections are recorded; X-6 runs on settled windows only, so it touches no live series; X-7 changes the window. Findings-based series are declared broken at the v1.7 boundary, and the first v1.7 consolidation is the new baseline. **This needs the Principal's decision** with the class-B decisions.

## Synchronisation

At synchronisation, before activation, as for v1.6: `REVIEWER-INSTRUCTIONS.md` (A6 with the added line; C-02's duty for verifiers to give exact wording that passes the line check; the extract's existence); `CONSOLIDATION-BRIEF-TEMPLATE.md` (C-01's pointers in SETTLEMENT §1/§3); tools, each test-first: `claim_copies_check.py`, `line_ref_check.py`, `rulebook_extract.py`, `window_status.py` (if B-03 is tooling), `close_source.py` (the window limits of C-05), `window_checks.py` (the new checks in the report); the start-gate check; `RULEBOOK-v1.7-TRACEABILITY.tsv` for each change.

## Path to activation

1. The Principal decides B-01 to B-05 and the [P5] question on this draft.
2. The GE writes the integrated `RULEBOOK-v1.7.md` text from the decided changes, with the check extended.
3. An independent review of the integrated text (as v1.6 had a lane and a theory review), its findings corrected and verified.
4. The Principal approves v1.7.
5. Synchronisation (above), its target checks passing.
6. Activation at a clean span boundary named in the Principal's activation decision; the GE's proposal: **S0724**, after the S0685–S0723 consolidation settles under v1.6. Rules apply forward only.

## Limits

- The evidence comes from one span (C194–C200) under v1.6, seven windows; Phase A's figures are elapsed times and label-proxy classes.
- The three new tools do not exist yet; C-01 and C-02 depend on them for their mechanical part, and C-01's tool is advisory until its acceptance test.
- X-6 and X-7 are trials: their savings are estimates [I], and the window-size estimate extrapolates beyond the largest window read.
- This draft is not independently reviewed. The quoted v1.6 text is checked verbatim by D6; the proposed text is the GE's and decides nothing.
