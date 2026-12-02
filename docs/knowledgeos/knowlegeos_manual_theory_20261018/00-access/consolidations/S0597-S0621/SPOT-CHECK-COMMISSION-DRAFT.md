# Spot-check commission, consolidation S0597–S0621: DRAFT for the Principal's review

| Field | Value |
|---|---|
| Status | **DRAFT by the Governance Engineer, 2026-12-02. Not approved, not dispatched; no reviewer commissioned.** Five decision points (§A) are the Principal's |
| Rule | `03-methodology/EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md` §2a (with its revision of 2026-12-02T09:27:47Z) |
| Draw | `SPOT-CHECK-DRAW.md` (commit `4cfe64918`): S0601, S0613, S0620 |
| Labels | [V] checked · [I] interpretation · [U] not established · [P] proposed |

## A. Decision points for the Principal (before dispatch)

| # | Point | GE recommendation | Why |
|---|---|---|---|
| A1 | **Reviewer model.** §2a: "a model other than the one that drafted the sections". [U] The Professor's model for C162–C168 is not on record in the files read (handover, rulebook, access record) | The Principal names the Professor's model and starts the reviewer on another one (if the Professor ran on Opus: Sonnet, as C2 and D2 did) | §2a requires it; the GE cannot verify the model |
| A2 | **Frozen copies or the live working book.** §2a: the sections "in the working book (after the consolidation's settlement, before any later window)". [V] The three sections are unchanged since `cf8d2853a`; [V] S0622's session has started (untracked `review/C169-S0622-S0623/`), and later windows can annotate or correct settled sections | **[P] Frozen copies:** at dispatch the GE writes the three sections from `git show cf8d2853a:` into `SPOT-CHECK/book/` and checks each against the sha256 in `SPOT-CHECK-DRAW.md` §3 | This keeps the "before any later window" state of §2a's words while S0622 runs |
| A3 | **Order of reading.** §2a does not fix one | **[P] Source first:** for each source, read it whole and write the reviewer's own list of what it carries (by the kinds of step 1a), then open the section | This keeps the comparison direct (§2a's "not 'does it look plausible'") and gives a record of the reviewer's reading before it sees the reconstruction. No file is added |
| A4 | **Mode.** None of REVIEWER-INSTRUCTIONS' four modes fits: "Extraction check" has no blind step and is "non-independent"; "What you read" there includes the theory map, register and dependent chapters, which §2a excludes | **[P]** The commission names its own mode, "§2a spot-check", and states that **its reading list governs** where REVIEWER-INSTRUCTIONS lists more; verdicts, labels and working rules apply as written | §2a's "Not" list must hold |
| A5 | **Homes.** The reviewer reads no home outside the three sections, so "placed in the wrong home" can be judged only from what the section itself shows | **[P]** Keep §2a's reading list; the reviewer reports a home as *wrong* only when the section shows it, otherwise as *doubtful* with the reason. The GE records this as a verification limit, not a finding | Widening the list would change §2a after the draw |

## B. Commission text (to be sent once A1–A5 are decided)

> **Commission: independent spot-check of reconstruction, consolidation S0597–S0621 (EXTRACTION-ASSESSMENT-PLAN §2a)**
>
> **Role.** You are an independent reviewer in a fresh session. You compare three corpus sources directly with the book's reconstruction of them. You do not edit any file. Return your report as text in this session.
>
> **What this is.** A **diagnostic sample**. Three sources can show failures; they cannot show that the other sources are reconstructed correctly. Do not generalise beyond the three.
>
> **What you may open (only these; no listing, search or wildcard outside them):**
> 1. The sources, each whole:
>    - S0601 `docs/knowledgeos/reviews/kernel/session2/S2-F011-altitude-test-on-determinism-two-results.md` (62 lines)
>    - S0613 `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_where-to-concentrate-measure-theory-vs-knowledgeos-definition.md` (278 lines)
>    - S0620 `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-210750_phase-1-redefinition-what-phase-1-should-accomplish.md` (1,776 lines; read it in consecutive parts of this file alone, never in one listing with another file, so that the line numbers are the file's own)
> 2. The book, as settled: `docs/knowledgeos/knowlegeos_manual_theory_20261018/00-access/consolidations/S0597-S0621/SPOT-CHECK/book/` — §8.156 (S0601 is one of its five sources), §8.159 (S0613), §8.161 (S0620). Read in each the reconstruction subsection (.2, including its closing "Across" paragraph where it has one: §8.156 and §8.161 do, §8.159 does not) and the claims (.3). The rest of the section only where a claim points to it.
> 3. `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md` L87–89 (§2 step 1a, the list of what extraction covers, and Across) and L100–106 (§2 step 3).
> 4. `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`, whole. Its verdicts, labels and working rules apply. **Where it lists more reading (theory map, register, dependent chapters), this commission's list governs.** Mode: "§2a spot-check", none of its four modes.
>
> **Do not open:** any other book file; the theory map, concept register or TODO files; window reviews, settlements, consolidation reports or briefs; the Professor's analyses; the Governance Engineer's audits or records (anything else under `00-access/`); git history; any other corpus file. If a source names another document, do not open it: report what the reconstruction says about it only as far as these files show.
>
> **Order.** For each source: (1) read the source whole; (2) write your own list of what it carries, by the kinds of step 1a (concepts and definitions; claims; mechanisms; models; arguments as connected; relationships among its parts; derivations; assumptions and conditions; qualifiers, exceptions and boundaries; contradictions and tensions; refinements and alternatives; implications; and the rest of that list); (3) only then open the section and compare.
>
> **Task.** Compare source and reconstruction directly, not by whether the reconstruction looks plausible. Report concrete cases of each:
> - **correctly reconstructed** (a sample of the important cases, not every line);
> - **omitted** (a contribution the source carries that the reconstruction and claims lack);
> - **distorted or narrowed** (stated wrongly, or with a qualifier, condition or scope lost or added);
> - **unsupported** (a derivation or interpretation the source does not support at the cited lines);
> - **wrong home** (a claim's stated home that the section itself shows does not fit; otherwise *home doubtful*, with the reason; you do not read homes outside these sections);
> - **relationships lost** (a link among the source's parts that the reconstruction breaks or drops).
>
> For §8.156, judge only what concerns S0601: its part of the reconstruction, Across where it speaks of S0601, and the claims that cite S0601 or should.
>
> **Report** (tables; say so if more is needed):
> 1. Per source: your step-(2) list (short, one line per item, with source lines).
> 2. One table of cases: source, source lines, section and line, category (above), kind (step 1a), what the source says against what the book says (in your words; short quotations only where wording decides), importance (high / normal), label [V] / [I] / [U].
> 3. Per source, one line: the kinds the source carries that the reconstruction does not represent at all.
> 4. What you could not judge, and why.
> 5. Access record: every file you opened, with line ranges; any deviation from this list.
> 6. Start and end time (UTC) of your work.
>
> **Rules.** No corpus or book text to any outside service. Do not edit, create or move files. A case counts only with its source lines and section lines.

## C. After the report (GE, for the record)

The GE saves the reply verbatim as `SPOT-CHECK/REPORT.md` with its sha256, checks the access record against §B's list, and feeds the cases into the extraction assessment (§2, §2b, §3 of the plan) and the v1.6 register (RQ-03, RQ-08, RQ-14), labelled as a diagnostic sample. Under §7 option (a) the report does not go to the adviser; counts and the GE's description may.
