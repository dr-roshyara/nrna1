# Theory turn 3 (the independence of A_T): commission, step 1 (blind)

*2026-11-28. Three reviewers, independently: **A** (kos-lane-reviewer, Opus), **B** (kos-lane-reviewer, Sonnet), **C** (kos-theory-reviewer), as the Principal dispatched ("three blind-first reviewers (two kos-lane-reviewer on different models, one kos-theory-reviewer; none on an outside service)").*
- *Mode: **topic review** (`03-methodology/REVIEWER-INSTRUCTIONS.md`), for a theory turn that reads no new corpus source.*
- *Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`. Where it differs from the Principal's decision record, the record wins.*
- *W = `docs/knowledgeos/knowlegeos_manual_theory_20261018/`. Every file you may open is named below by its full name; you need no listing, glob or probe.*

## Step 1 only: your own answer, before you see the Professor's

There are no new sources, so the blind step is **your own answer to the turn's question**, written from the files listed below, before you open anything the Professor wrote for this turn. Hand it back and stop. You will receive step 2 after your step-1 answer has been saved with its sha256.

**The research question (verbatim from the turn's committed question):**

> **For each member of A_T, and for each step law held in A_T: is there an independence model — a system meeting Req (per state) and every other member, but not this one? Where there is none, from which members does it follow, and by what derivation?**

**The members, as the book states them** (§9.22 L58; check them yourself and report any member you find mis-stated): append-or-tombstone, the transition map (§9.20.4, Th1 step 7); origin (§9.1 L96; a premise, not decided); P-loss (§9.11 L77); the guard set as decided per law (F36); and the step laws held in A_T (Req per state, decided 2026-11-27; §9.22 L18, L160): law 7 (H1′), law 8 (I-1(GKC)), law 10a (positions only grow), law 6's edit ban; with law 4a and law 2 across steps where needed.

**The three candidate dependences named in the book, none shown** (§9.22 L168): law 8 with law 7; law 10a from law 7, in Th1's form; law 4a's entry half with law 2. Each needs an outcome.

**Method already in the book:** P-axiom's test is an independence model, a system meeting Req and every other axiom but not this one (§9.22 L69); instances of the form: §9.8 M1–M3; §9.1 L89–91 (the deleting record, the forge).

**Decided premises you may use:** C1 = constitute; D and its kinds; W's kinds (T9-19); the kernel type §9.1 C6; Req v3 with U2 (a), U5 (a) EF, U6 (a); §9.20's record as the state; §9.21 (settled v2); Question O (c); Req's call identity **per state** (2026-11-27); deliverable 1 as option (ii) (2026-11-27); D-05 as clarified (2026-11-28). **Origin is a premise, not decided:** mark every step that uses it.

**Limits:** nothing is removed from A_T; a member you find derived is reported, not dropped.

## What to write (about 2–3 pages, tables preferred)

1. **The members, checked:** each stated precisely (as a condition on steps, states or runs), with its home; any mis-statement reported.
2. **One row per member:** **independent** (an independence model: a small state space with transitions, meeting Req per state and every other member, breaking this one; say how you checked it), **derived** (the derivation, with premises and lines), or **open** (what you tried, and why it failed).
3. **The three named candidate dependences**, each with an outcome.
4. **What follows if origin is dropped** (shown, not decided).
5. **Disproof:** what would refute each of your answers.
6. Your own judgments marked [I]; never state more than the lines support.

## Files you may open at this step (only these, each by its full path under W)

- `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; this brief.
- `06-theory/RESEARCH-PURPOSE.md`; `06-theory/THEORY-MAP.md`; `06-theory/CONCEPT-REGISTER.tsv`; `06-theory/manuscript/BOOK-OUTLINE.md`; `06-theory/manuscript/TARGET-TOC.md`.
- `06-theory/manuscript/chapter_09/`:
  - 09.01-kernel-scaffold.md, 09.02-parts-and-whole.md, 09.03-say-no-and-learn.md, 09.04-invariants-that-cannot-fail.md;
  - 09.05-a-recorded-rule-must-reach-the-actor.md, 09.06-boundary-test-authority-recording.md, 09.07-boundary-test-the-evaluator.md;
  - 09.08-is-history-a-primitive.md, 09.09-is-trust-a-primitive.md, 09.10-required-capabilities.md, 09.11-kernel-type-from-req.md;
  - 09.12-evaluator-inputs.md, 09.13-the-evaluator.md, 09.14-when-pairs-suffice.md, 09.15-the-trust-boundary.md, 09.16-reassessment.md;
  - 09.17-the-designated-record-and-its-anchors.md, 09.18-evidence-in-the-record.md;
  - 09.19-req-and-a-when-a-minimal-kernel-is-well-posed.md, 09.20-the-state-space.md, 09.21-the-interface-granularity-batching-and-output-forms.md, 09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md (settled; it states A_T).
- `06-theory/manuscript/chapter_00/`: 00.05-the-invariants.md.
- `06-theory/manuscript/chapter_01/`: 01.06-nothing-but-an-act-confers.md, 01.07-visibility-derivation-may-narrow-never.md, 01.12-a-record-of-an-act.md, 01.13-authority-as-a-recorded-reference.md, 01.14-state-is-not-authority-roles.md, 01.16-consistency-boundaries-time-and-reproducibility.md.
- `06-theory/manuscript/chapter_03/`: 03.06-relationships.md, 03.08-four-orders.md.
- `06-theory/manuscript/chapter_05/`: 05.05-who-executed-who-authorized.md, 05.06-what-an-act-covers.md.
- W's tools in `tmp/tools/`, run on a scratch copy only.
- **Not at this step:** `chapter_09/09.00-index.md`, `09.99-change-log.md`, `TODO.md`; any file in this review folder other than this brief; any `chapter_09/09.23-*` file.
- **Never:**
  - `00-access/`; `02-FILES.jsonl`;
  - any other review folder; any other file under `03-methodology/`;
  - S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S2444; `docs/knowledge_tranfer/*`;
  - sealed, hold-out or quarantine files; `_batch_input*`; `docs/knowledgeos/chronological-read/*`; `.env*`;
  - application code.
- No corpus source is needed. If you consult one, it must be on `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`, and you say so.
- If a file is refused or not allowed, record it and continue.

## Files you may copy to your scratch directory (only these)

The files listed above, **each by its own path**; `tmp/tools/*.py`, `tmp/tools/*.tsv` and `tmp/tools/QUOTE-BASELINE.txt`, each by its own path. No directory copy. Copy nothing else.

## Rules (the Principal)

- Keep verified facts, interpretations and recommendations apart; never state more than the evidence supports.
- **No git history:** no `git log`, `git show`, `git diff`, `git blame` or any command that reads earlier versions or lists a commit's files.
- **No globs, listings or probes:** every search, read or copy names its files one by one by full path. All names you need are above.
- Edit nothing in the repository. Your scratch directory is named in your dispatch; run scripts with `python3 -I`. No corpus or book text to any outside service.
- **The outside-authors rule:** persons named as people in prose are referred to by role; eponymous technical terms and bibliographic citations of external works stay unchanged.

## Hand-back

Begin with "AT-INDEPENDENCE STEP 1 ANSWER <A, B or C>". End with every file you opened, every file you copied, and every command and search you ran.
