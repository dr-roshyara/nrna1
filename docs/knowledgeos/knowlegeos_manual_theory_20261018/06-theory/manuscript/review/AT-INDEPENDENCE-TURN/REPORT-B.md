AT-INDEPENDENCE REVIEW REPORT B

Reviewer B (kos-lane-reviewer, Sonnet). Process independence only: I share no personal independence with the Professor's draft. I re-read my own step-1 answer first. Labels: [V] verified (read or run), [I] my judgment.

## Summary (10 lines)
1. The draft's outcomes mostly stand. Origin independent; the single-use guard independent; laws 7, 8, 10a, the edit ban and P-loss derived from AoT. All three named candidates are correctly resolved pairwise.
2. Its headline is wrong in one place: "AoT's granularity is independent, decided by G-kind" is not in the book. G-kind does not decide one entry per input. §9.21 L47–55 derives the exclusion of composites and batching from origin, whose status is a premise (L51), and only for act entries; non-act (W) entries stay undecided (L63; §9.19 L164). Granularity is derived from origin for act entries and open for W entries.
3. M-double is not an independence model against origin: the run shows origin ✓ because both entries carry the same act id. In the book's terms two entries are two acts, so origin fails.
4. The draft's origin ("every new entry records the input's own act") is too strong. It forbids evidence entries (act none; §9.10 L115; §9.21 L58). The run shows origin ✗ for an evidence entry.
5. "No member was found mis-stated" is wrong. Law 10a's stable-prefix content is not §9.8 H2 (L38: τ non-decreasing along positions). Law 6's edit ban is H1′'s first sentence (§9.8.3 L36), not I-7.
6. AoT as encoded rejects idempotent acceptance (ρ′ = ρ, §9.10 L109) and a later tombstone. The encoding also fixes "appends an entry" against "the entry the input carries", and origin's independence turns on that choice.
7. Basis (ii) is not minimal. Law 7 follows from 6 and 10a with D's tombstone clause, and law 8 from 6 and 7.
8. Law 2 across steps: the weak form needs only AoT; origin gives the strong form. P-loss: §9.16 L353 and L363 already say it follows from tombstones; the draft should cite them.
9. In two places my step 1 was wrong and the draft is right (see section 6).
10. Nothing in §9.23.6 is presented as decided that is the Principal's, except "one entry per input … decided" in §9.23.1 and §9.23.3.

## 1. Findings

| ID | Severity | Row or line | Finding | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| F1 | high | §9.23.1 pt 2–3; §9.23.2 note (ii); row T1; §9.23.6 first bullet; title | "One entry per input is G-kind, decided (§9.21)" is not in the book. U3 stays (b), G is not fixed by behaviour, and Question G is not needed (§9.21 L45, L126). The exclusion of composites and batching is a consequence of origin, "stated, not decided" (§9.21 L47–55, L51), and for acts only (L12, L58, L63). AoT's granularity is therefore derived from origin for act entries and open for W entries. The headline "three independent members: origin, the guard set, AoT's granularity" is not supported. | [V] §9.21 L12, L45–55, L63, L126; §9.19 L164. My step 1 (AOT1 from AoT plus 4a's entry half: True; from AoT alone: False). | Say: AoT's one-act-entry-per-step reading is derived from origin; for W entries it is open. Remove "decided" and "outside A_T". With origin dropped, M-double-type composites for acts re-enter. | §9.23.1, .2, .3, .6; §9.21 L51 |
| F2 | high | M-double; row T1 | M-double is not an independence model for AoT's granularity against origin. The run gives origin ✓ because both new entries carry act `a2` with `by_input`. In the book an entry is the act's record, so two entries from one input add an act the input did not carry (§9.21.3 (2) steps 3–4). | [V] run: M-double row, origin ✓. Cause: `origin()` tests only act id and by_input, not the number of entries. | Encode origin as "at most one new act entry, the input's", or give the two entries distinct acts and show origin ✗. | §9.23.3 |
| F3 | high | T2 (§9.23.2); `origin()` | The statement "every new entry records the input's own act" over-generalises. §9.1 L96 says "acts and standing change only on an input that carries an act". Evidence entries carry no act (§9.10 L115) and held acts are outside it (§9.21 L58–59). The "standing" half is not stated in T2; over 𝒮 = R it reduces to the record half, since standing is derived (Th1 step 1, §9.20 L156). | [V] variant run: an evidence entry with act none gives origin ✗, with AoT, law 7 and law 10a ✓. | State origin for act entries; note the standing half is derived over 𝒮 = R; say evidence entries are outside it. | §9.23.2 |
| F4 | high | T1 text; `aot()` | Three readings are fixed without being named. (a) "Appends one entry" against "appends the entry the input carries" (Th1 step 7 says "appends an entry", §9.20 L78). Under the second reading AoT contains origin's entry half, so the forge breaks AoT, and origin is no longer independent of AoT. M-forge is a model only on the first reading. (b) The tombstone in the same step as its removal entry matches §9.21 L57. A later tombstone by an already recorded removal fits Th1's wording and is rejected by the encoding. (c) O1's idempotent acceptance has ρ′ = ρ (§9.10 L109), and the encoding returns AoT ✗ for it. | [V] variant run: idempotent step AoT ✗; later tombstone AoT ✗, all others ✓; §9.10 L109; §9.20 L78. | State reading (a) as a choice and its effect on origin's independence. Allow ρ′ = ρ in AoT. Mark the later tombstone as an open reading. | §9.23.2 T1, §9.23.3 |
| F5 | high | §9.23.2 "No member was found mis-stated"; rows L10a, L6 | Law 10a: the text says "§9.8", but §9.8.3 H2 is "τ does not decrease along positions" (L38). The stable-prefix content ("every earlier position stays with its entry") is Th1 step 7's content (§9.20 L96). D does not require recording time (C-15, §9.20 L48). Law 6: the edit ban is H1′'s "No entry is changed" (§9.8.3 L36). I-7 is supersession, which §9.22 marks NE. The cited home "§9.22 L113" is wrong: row 6 is L117. | [V] §9.8 L36, L38; §9.11 L39, L44; §9.22 L117; §9.20 L48, L96. | Report both as home mismatches and list them under "members mis-stated". Fix the L113 pointer. | §9.23.2 |
| F6 | normal | row T3 | P-loss: §9.16 R5 already says "P-loss follows for kinds whose required fields carry what they consumed … once such a kind is admitted" (L353) and "P-loss follows from tombstones (R5)" (L363). The draft does not cite them, and §9.22 L58 lists P-loss as a member despite them. The condition "kinds whose required fields carry what they consumed" is the scope of the derivation. `ploss()` checks only the consumption kind. | [V] §9.16 L353, L363; `ploss()` L52. | Cite L353 and L363. State the scope as consumption and uses whose cited bases a tombstone keeps. F30's open part is also at §9.16 L350. | §9.23.3 T3 |
| F7 | normal | row T4; `guard_single_use()` | The encoded guard counts only live consumptions (`not e['tomb']`). The book counts every recorded use whatever its value (§9.13 L45, v13), and R6 ties 9b to P-loss through tombstones (§9.16 L363). In the run, a second consumption after the first was tombstoned passes the guard. This does not change the independence outcome (M-reuse still stands) but drops the guard–P-loss link. Law 18's reading (i) is not a kind of D (§9.16 L192). Laws 26 and 20a take no guard (§9.16 L365, L367). D's own append guards (citation, designation, owner, transfer) go beyond F36 (§9.13 L63, L73). | [V] variant run: second use after a tombstoned first use: guard ✓. | Count tombstoned uses. State the extent of "the guard set". Guards with a static clause in D follow from P_S [I]. | §9.23.3 T4, §9.23.6 |
| F8 | normal | rows L7, L8; M-erase; `law7()`, `law8()` | `law7()` treats "removed" as anything except a tombstone, and counts a non-tombstone field change as a removal, so law 7 includes the edit ban and the tombstone form. The H1′ text is wider ("recorded act, with a recovery pointer or a recorded loss", §9.8.3 L36); an excise with a recorded removal entry meets it on one reading. `law8()` only requires an act on the input, a very weak test. The outcome (8 from 7, not conversely) still holds. | [V] `law7()` L74–75; `law8()` L84; run: M-amend breaks 7 and 6 together. | Say the model encodes 7 as tombstone-form. Add a case that separates 8 from 7 independently of encoding: a silent replacement keeping the content under a new id (my step-1 witness). | §9.23.3, .4 |
| F9 | normal | §9.23.6 bases (i), (ii) | Basis (ii) is not minimal. Law 7 follows from 6 and 10a with D's tombstone clause, and law 8 from 6 and 7. In my model, law 7's minimal premises were {10a-prefix} alone. If law 7 is H1′ in full, law 6 is already its first sentence. Basis (ii) needs origin only because the draft's AoT is stricter (same-step, one entry). | [V] my step 1: minimal premises for law 7 and law 8. | Offer the smaller basis {10a, edit ban, origin, guard}; say which AoT reading makes origin needed. | §9.23.6 |
| F10 | normal | row L10a; M-renumber | M-renumber breaks origin too (row ✗), so it is a pairwise model only. With the act naming one of the moved entries, origin stays ✗ in the run (two positions change). | [V] run table; variant run. | Mark pairwise, or name both entries. | §9.23.3 |
| F11 | normal | §9.23.4 (3); row for law 2; §9.23.1 | Law 2 across steps: the weak form (a change of standing needs a newly recorded act entry) follows from AoT alone (standing is a function of the record, Th1 step 1; tombstones keep what CE* reads, §9.16 L349); the strong form (the input's act, naming what it changes) is origin. The draft marks "uses origin" for both. | [V] my step-1 model: law 2 weak derived from AoT. | Split into two forms, with the origin mark on the strong form only. | §9.23.4 |
| F12 | normal | §9.23.3 preamble | "Req per state holds by construction" is true of the encoding (each observer answers from the current record) and so shows nothing about Req. The real support is the book's own monotonicity argument (§9.22 L46–53) with its premise that a Req-meeting system exists (L52). | [V] `at_models.py` docstring L8–11. | State the premise. | §9.23.3 |

## 2. Verdict per row of §9.23.3

| Row | Draft | My verdict |
|---|---|---|
| T2 origin | independent | **Agree** (M-forge). Restate scope as acts (F3). |
| T4 guard set | independent through one guard | **Agree** for the single-use guard (F7). Rest: law 18 (i) and 22 open (NE); D's static guards derived from P_S [I]. |
| T1 AoT | independent only through granularity | **Disagree.** Derived: AoT ⇔ 10a ∧ edit ban, plus origin for one act entry per step. Granularity independent only for W entries (open) (F1, F2, F4). |
| L7 | derived from AoT | **Agree**, with the encoding caveat (F8). |
| L8 | derived from 7, not conversely | **Agree**; better separation (F8). |
| L10a | derived from AoT, not from law 7 alone | **Agree**; home mismatch (F5, F10). |
| L6 | derived from AoT | **Agree**; home mismatch (F5). |
| T3 P-loss | derived from AoT plus D's tombstone clause | **Agree**; cite R5; open F30 (the excise form) (F6). |

## 3. Verdict per named candidate (§9.23.4)
1. Law 8 with law 7: **agree**, derived one way.
2. Law 10a from law 7 in Th1's form: **agree**; derived from AoT, not from law 7 as H1′.
3. Law 4a's entry half with law 2: **agree**, neither from the other; both from origin (strong form of law 2). The weak form of law 2 needs no origin (F11).

## 4. Questions 3 and 4
- **AoT.** The statement "AoT and {6, 7, 10a} are mutually derivable given G-kind, D's tombstone clause and origin" is correct for the draft's own strict AoT. It is not "G-kind": the granularity comes from origin (F1). For Th1's wider wording, AoT ⇔ 10a ∧ 6 without origin (my step-1 model: minimal premises {10a, edit ban}). The readings:
  - "appends an entry": origin independent of AoT.
  - "appends the entry the input carries": AoT absorbs origin's entry half.
  - Same-step tombstone: matches §9.21 L57. A later tombstone: fits Th1's wording, is rejected by the encoding.
  - ρ′ = ρ: must be allowed (O1, §9.10 L109).
- **Law 2 across steps.** Origin is not needed for the weak form (F11).

## 5. §9.23.6
- Bases (i) and (ii) are correctly stated as derivable (modulo F9). The extra premise "one entry per input" is origin for acts, not an independent G-kind decision.
- Presented as decided but not the Principal's: "one entry per input is G-kind, decided" (§9.23.1, §9.23.2, §9.23.3 T1). The choice of basis is correctly left to the Principal.
- "Three independent members" in the title, §9.23.1 and §9.23.6 should read two independent members (origin and the use guard) plus an open granularity question for W entries.

## 6. Where my step 1 and the draft differ
- **AoT granularity:** the draft says independent via G-kind. Mine (derived from origin for acts) is right; the draft is right that W entries are open.
- **My step 1 was wrong in two places, and the draft is right:**
  - "Law 2 follows from 4a's entry half" is overstated. My own table showed independence of law 2 from the entry half alone. It follows from origin in full.
  - "The edit ban derived from origin" holds only on my stricter encoding (tombstone by a removal act only). The book's origin allows a named amendment, so M-amend (origin ✓, law 6 ✗) shows law 6 is not derived from origin.
- **Where the draft and I agree** about P-loss in the excise form (independent, F30 open) and about the use guard.
- **My model's limits** apply to every "derived" outcome here: ids ≤3, records ≤2 entries; none of it is general proof.

**Files opened.** All under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/ (W):
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-STEP2.md
- 06-theory/manuscript/chapter_09/09.23-the-independence-of-a-t.md
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/at_models.py
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/RESEARCH-QUESTION.md
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/STEP1-ANSWER-B.md (own, L1–30)
- 06-theory/manuscript/chapter_09/09.16-reassessment.md (L345–369)
- 06-theory/manuscript/chapter_09/09.13-the-evaluator.md (L326–339)
- Earlier in this run (step 1): the files listed in my step-1 answer.

**Files copied.** at_models.py to /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-B/at_models_copy.py.

**Commands run.** All in the t3-B scratch directory.
- `cp` of at_models.py to at_models_copy.py.
- `python3 -I at_models_copy.py > run_orig.txt` (output reproduces the draft's table); `cat run_orig.txt`.
- Created step2_variants.py by heredoc and ran it with `python3 -I`: idempotent step, evidence entry, M-renumber with a named target, a later tombstone, a second use after a tombstoned use.

**Searches.** None beyond reading the files. No corpus sources, no git history, no other reviewers' files.
