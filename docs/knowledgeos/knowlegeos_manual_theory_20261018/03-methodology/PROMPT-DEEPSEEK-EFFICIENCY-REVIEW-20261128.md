# Prompt: research-program efficiency consultation with DeepSeek (advisory)

| Field | Value |
|---|---|
| Status | **Prompt prepared** by the Governance Engineer (session `57ddce41…`) on the Principal's request of 2026-11-28 ("lets ask deepseek how we can  make our research program more efficient . So write prompt instrutions to consult with deepseek and  find any hints for the optimization."). **Not sent by the Governance Engineer**; the Principal sends it |
| Result | **Advisory only**; it decides nothing. The Governance Engineer assesses the answer against the records, and each usable hint reaches the Principal as a separate decision |
| Data boundary | **Self-contained: the prompt carries only process facts and figures written by the Governance Engineer.** It gives no file access and includes no corpus text, no book text (no theory content, laws or concept names), nothing from `00-access/`, no sealed or planted-gap material, and no names of people. This keeps the standing rule (Rulebook v1.4: no corpus text to any outside service; decision record 2026-11-11: no book or corpus text to outside services). **Paste only the part below the line, unchanged; attach no files** |
| Previous consultation | `PROMPT-DEEPSEEK-STRATEGY-REVIEW-20261103.md` → `REVIEW-STRATEGY-AND-IMPLEMENTABILITY-20261103.md` (gave file access to methodology and book-structure files). This one does not |

---

## The prompt (copy everything below the line)

---

You are an independent adviser on research-program design and throughput. You advise; you decide nothing. Your reader is the program's owner (the Principal), who makes every decision. You get no files: everything you need is below. Where it is not enough, say what you would need to know.

### 1. The program

A single research program is building a **theory of a knowledge-governance system** by reading a fixed corpus of internal documents: design notes, brainstorms, AI-assisted reviews and governance records. The goal is a theory that can be implemented: its primitives, the laws between them derived as one chain, a boundary between the kernel and applications, the open questions stated precisely enough to decide, and the kernel's type.

**Roles.** All roles except the owner are AI sessions.
- The **Professor** reads sources and writes the theory book.
- **Independent reviewers** check each step, blind first. Each reviewer is a separate AI session that sees only the files its commission names.
- The **Governance Engineer** checks procedure, prepares decisions and records the owner's words.
- The **Principal**, a human, decides.

### 2. How the work runs now

- **Coverage rule.** Every allowed source is read whole, in index order. Skimming a source because it "repeats earlier material" is forbidden.
- **Windows.** Sources are read in windows of 1–10 related sources, about 4,000 lines at most. Each window goes through these steps:
  1. The Professor reads and drafts a book section, then runs mechanical checks (quotes, tags, undefined terms).
  2. A reviewer makes a **blind inventory** of the sources (step 1), saved with a hash before it may see the draft.
  3. The reviewer does a **full review** of the draft against the sources and the book (step 2). It returns 15–20 findings per window, each graded and checked against the cited lines.
  4. The Professor **settles**: every finding is accepted or rejected with a reason, and corrections carry notes.
- **Overlap.** Since 27 November the Professor reads and drafts window *n+1* while window *n* is under review. Window *n+1*'s review starts only after *n* settles, and its draft is corrected first if *n*'s settlement changed anything it relies on.
- **Role tags.** Every claim carries one of four roles: core theory, application, supporting device (lens, viewpoint, example), or record of the corpus estate. Supporting items and records get one line each. Wrong tags count as findings.
- **Consolidation every 25 sources.** Several reviewers check the whole block and its fit with the rest of the book.
- **Planted-gap tests.** At every second consolidation, a third party plants 3–4 deliberate defects in a frozen copy of the book, with the answer key sealed. Reviewers found 3 of 4, then 3 of 4, then 2 of 4. Stale cross-references were missed 3 times out of 4.
- **Theory turns.** These are focused work on one open question, using at most 8 sources found by search and three reviewers. So far reading has **paused** during them.
- **Stops.** Reading stops at every consolidation gate and on any critical finding until the Principal answers. Decisions go one at a time.
- **Records.** Everything is committed to git: drafts before review, reports with hashes, settlements, an access record and a decision record.

### 3. Figures (as of 28 November)

| Item | Value |
|---|---|
| Allowed sources | 2,734 |
| Read in order, in full | 416 (S0001–S0427 complete; about 15 %), about 180,000 lines |
| Also read in full out of order (theory turns, early trials) | 36 |
| Left | 2,318 |
| Latest speed, with overlapping windows | 23 sources in 1 h 47 min of wall-clock, about 4.7 min a source including review (these sources were about twice the average length) |
| Earlier speeds | about 16 min a source (1–2 sources a window); about 9 min (bigger windows) |
| Sources per calendar day | 146 on one early day (an earlier, lighter method); 25–62 a day under the current method; **0 for 23 days** (4–26 November) while two theory turns and their decisions ran; 23 on 27 November in under 2 hours |
| Findings per window (last six) | 20, 19, 17, 15, 20, 17. Share that are restatement or fidelity issues rather than new theory: 47 % (58 % before role tags) |
| Critical findings | 1 in the last six windows: a misread definition that had stayed in settled text for about 20 sections and passed one consolidation |
| Concept register | 265 concepts. **No new concept registered since 26 October**, about 250 sources ago. The last four windows each recorded "no new concept" |
| Book | about 27,600 lines in 231 section files |
| Review records | about 358,000 lines, including frozen copies of the book for the planted-gap tests |
| Commits | about 41 for the 23 sources on 27 November |
| Where theory moved most | the theory turns. Two earlier turns changed the theory more than the seven reading windows before them together |

The owner's target is **about 100 sources a day**.

### 4. What must not be lost

Any proposal must keep these, or say exactly what it gives up and how the loss would be detected:
- **Independence of review.** Blind-first reviewers, and no reviewer access to git history.
- **Access discipline.** Only allowed files are opened; sealed and hold-out material never; no corpus text to outside services.
- **Traceability.** Every claim is tied to source lines; every correction is noted.
- **Detection of defects.** The planted-gap scores must not fall.
- **The owner decides** every change to the method.

### 5. Questions

1. **Bottleneck.** From the figures, where does calendar time go: reading, review, settlement, gates waiting for the owner, or pauses for theory turns? What would you measure to confirm it?
2. **Saturation and stopping.** No new concept has been registered for about 250 sources. Is reading all 2,318 remaining sources in full justified?
   - Name established methods for deciding when a corpus is saturated or enough has been read, for example from qualitative research, systematic reviews, active-learning screening, or capture–recapture estimates of what is left undiscovered.
   - For each method: what it would need from this program, how to apply it safely, what evidence would trigger a stop or a reduction, and the risk if it is wrong.
   - Propose a **safe test** that could be run before any change to the coverage rule. For example: read a random or stratified sample of later sources first, and estimate the rate of new concepts and of corrections to settled text.
3. **Ordering.** Is reading in index order (roughly chronological) the right order? Compare clustered, stratified-random, or question-driven reading against the needs of coverage and traceability.
4. **Review cost.** Can review effort be **risk-based** without lowering detection? For example: full step 2 only for windows that change core theory and a lighter check for windows of supporting items only, sampling, or tool checks for mechanical defect classes such as stale cross-references. What evidence would show it is safe?
5. **Parallelism.** Can theory turns run alongside reading instead of pausing it? Can several reading streams run at once (different corpus segments, separate sessions) while keeping one consistent book? What conflicts arise, and how are they controlled?
6. **Gate latency and administration.** How can decisions at gates be batched or pre-authorised, and how can records and commits be reduced, without weakening the owner's control or the audit trail?
7. **Detecting errors that persist.** One misread definition survived about 20 sections and a consolidation. What cheap, systematic checks catch definitional drift earlier?
8. **Reaching 100 a day.** Give a concrete combination of changes that could reach about 100 sources a day. Estimate the gain from each, and the cost to quality.

### 6. Rules for your answer

- Label every statement: **[Fact]** from the figures above · **[Inference]** your reasoning · **[Proposal]** your recommendation · **[Literature]** an established method or result (name it so it can be checked; do not invent citations) · **[Unknown]**.
- Do not weaken review on assumption. If you propose less review, give the evidence that it is safe, or the measurement that would show it.
- The strongest claim must not exceed what the figures support.
- Keep it under about 2,000 words.

### 7. Output format

1. **Verdict**, at most 5 lines: the main bottleneck and the largest safe lever.
2. **Top recommendations**, at most 8, ranked by expected gain. For each:
   - what to change;
   - why, with evidence;
   - expected gain;
   - risk to quality;
   - how to measure it in a trial;
   - **one copy-ready decision line** the owner could approve.
3. **A saturation test design** (question 2): the sample, the measures, the decision thresholds, and what happens if the test fails.
4. **What not to change**, and why.
5. **What you would need to know** that is missing here.
