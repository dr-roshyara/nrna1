C121 REVIEW REPORT

Window C121: S0437–S0439. Object: the draft §8.115, its index row (08.00 L130), STEP8-AND-CHECKS.md and STAGE-TIMES.md. Transition review under Rulebook v1.4.

Before starting I re-read my saved step-1 inventory, STEP1-INVENTORY.md. Independence is process independence, not personal independence.

## Summary (10 lines)

1. No critical findings. 19 findings in total: 3 high, 16 normal.
2. Two of C3's three new readings (W-01, W-02) go beyond their evidence; the third (W-08) needs qualifying.
   - RV-F1 is mainly the gap between check and act. The book already closes that gap by one serialised step (§8.86 C4; CON-0243; §9.15 K1 and K6). Law 12's refinement condition is only part of it.
   - The START "human" check ran on a test fixture whose human-act text the verifier supplied itself (S0439 L120–122, L367). It shows that the tool writes "human" for any caller's text (§8.82 C1), not that the estate reads `recordedBy` as origin.
3. C1 ("the book already follows this direction") states agreement more strongly than its evidence allows. S0437 contradicts itself on whether formalisation comes before or after testing. The book also declines S0437's top-priority content, typed relations between knowledge objects (D relates no two claims, §8.88 C2 (iii)).
4. C2's mappings are mostly right but miss the direct homes:
   - relational absence: §8.40 C1–C2 and §8.105 C1's absence paragraph;
   - truth versus standing: §8.40 C4 and §8.89 C4;
   - error: it has two senses, already split at §8.105 C1.
5. Role tags: two findings (W-15, W-16).
6. Checks:
   - The record of independence from theory turn 3 holds: no claim relies on how AoT is read.
   - K7 (mechanical checks): 77 references resolved, 0 unresolved, no duplicate section numbers.
   - R2 (undefined terms): no tier-A term; 34 tier-D words, none of which needs a definition.
   - R3 (inbound citations): only 08.99 L165 and 08.00 L130 cite §8.115.

## Findings

| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C3: RV-F1 is "law 12's refinement condition, observed failing"; "the book's law names exactly this" | S0439 L317 names two causes: ownership is taken from the fold "during *analysis*", and the write is "three separate non-atomic … appends". Even one atomic append fed by the earlier analysis would still write the stale predecessor. The settled homes left out: §8.86 C4 (a gap between check and act, which the book closes by one serialised step); CON-0243 (the interval between the last check and the act cannot be closed except by serialisation); §9.15 K1 ("writes between a check and an act are not covered") and K6 ("steps are serialised"); §8.101 C6 (check and append are one serialised step in D). Law 12's own second half is also omitted: "an assumption that steps are serialised (§1.16.7; §9.6's lost concurrent writes)" (§9.11 L48). Partial writes also occur without any concurrency, on injected refusals (S0439 L226–236) and before the repair (L128–147, already §8.101 C6). | Restate C3's head, the index row and the title as follows: "a check–act gap (§8.86 C4; CON-0243; K1) and law 12's two conditions, refinement and serialisation (K6), observed under a forced concurrent write. Partial writes also occur on injected refusals." Drop "exactly". | 08.99 L165; 08.00 L130 |
| W-02 | high | N | C3: "the estate's own verification reads `recordedBy` as origin, the reading R6 records" | The check at L211 is on S0439's hermetic fixture. The human-act text there is passed by the verifier as an argument (`--human-act='…'`, L120–122; L367). So the START says "human" when no human act occurred. The check confirms the tool's labelling, not origin. The direct home is §8.82 C1 (a capability that fills the human-decision port with an argument), with §8.114 C2 (the field hides the writer, L1b). S0439's own "No human authority is fabricated" (L367) holds only for the real record, not for the fixture. | Replace "What it shows" with: "the check confirms that the tool writes `human` for whatever text a caller passes; on the fixture no human acted. This is §8.82 C1's port filled with an argument, and §8.114 C2's hidden writer." | 08.99 L165; 08.00 L130 |
| W-03 | high | R | C1: "The book already follows this direction" | S0437 states the order both ways. Formal model before scenario testing: the title and L13–25. Scenarios first and "Mathematicalize only what survives … Don't start with mathematics": L319, L499–515 and L537 (inventory S0437 item 14). The book's kernel is derived formally from Req (§9.22), which matches only the first order. S0437's "highest-value" topic is typed epistemic relations between knowledge objects: five readings of A→B, and the difference between ⊢, ⊨ and "supports" (L111–237). The book declines it, since D relates no two claims (§8.88 C2 (iii)). The draft's "not with a new relation vocabulary" names this divergence but calls the whole "agreement". | Restate as: "agreement in method (stated premises, countermodels, falsification posed within D, no result from a lens), divergence in object (typed relations between claims declined); S0437 is inconsistent on order (source defect)". | 08.99 L165; 08.00 L130 |
| W-04 | normal | R | C1 and plain-language item 1: "leave the kernel alone. That is what the book has been doing"; home row: "the kernel untouched" | The book builds its kernel (§9.1 C6; §9.22; §9.23). S0437's "Kernel" is the estate's frozen candidate, as the draft's own homonym line (L9) says. Read in the book's sense, the agreement is a homonym slip. | Read it as "no principle taken from an extraction" (§8.93 C5; §8.101 C1), and qualify "kernel" as the estate's. | 08.00 L130 |
| W-05 | normal | R | C2: relational absence agrees with CON-0120, §2.8.1 and §5.4; "apparatus already read" | The book's direct home for Nyāya absence is §8.40: absence kinds read from S0231 (C1), and "no evidence found is not proof of absence" (C2). §8.105 C1 already read S0398's absence "with its counter-correlate" (S0398 L253–282) as restating §8.40. | Add §8.40 C1–C2 and §8.105 C1's absence paragraph. Absence was already read too, not only vyāpti. | — |
| W-06 | normal | R | C2: "Testimony is not truth restates §1.2" | S0438 L1457–1467 is about truth ("X is true"); §1.2 L44 is about standing. Truth's home is §8.40 C4 and §8.89 C4 (the kernel cannot establish truth). S0438's correspondence theory of truth (KOS-NYAYA-004, L254–284) is not mapped at all. | Cite "testimony ≠ truth" to §8.40 C4 and §8.89 C4, and "provenance ≠ standing" to §1.2, as two levels. Map 004 to §8.89 C4. | — |
| W-07 | normal | R | §8.115.3: "Error kept as history" maps to a refuting entry and the append-only history, "agreement" | This contradicts settled §8.105 C1 (its W-04). A content error (viparyaya; S0438 L360–362, shell for silver) has no counterpart within D, because the kernel decides standing, not truth. An erroneous recorded act is handled by annulment. | Split it into two senses: content error (no counterpart, §8.89 C4) and an erroneous act (annulment, §9.18.4). Agreement holds only for the second. | — |
| W-08 | normal | N | C3: "the appointee's own declaration, written after appointment"; "the value returns at the lane's first act" | S0435 L32 requires "record the declaration verbatim as its first act". S0439 discharges that in the report (L36), and the first act is not shown. The block also departs from S0428's form: "CURRENT AUTHORIZATION: AUTHORIZED" against S0428 L47's fixed "NOT AUTHORIZED"; WORK ITEM STATE is missing; "PRIOR PARTICIPATION: NONE" is added. The AUTHORIZED value shows the block was rendered after appointment. L65 says the declaration was produced before any source was read. Whether the pre-appointment declaration said PASS is not on record. | Restate as: "the declaration as rendered in the report, after appointment, says PASS; recording it verbatim as the first act is not shown". | — |
| W-09 | normal | N | C3: the declaration "can show 'not refuted on the bars'"; E-1 is cited only as a shared factor | Under §8.98 C1 (W-06 there), the injected memory disclosed at L56 is a recorded shared factor. It **refutes** independence in the factor sense for working context (CON-0127). S0439 L63 leaves that ruling to Governance, but the book already has the answer. | Add: "and its own disclosure (L56) refutes factor-independence for working context (§8.98 C1)". | — |
| W-10 | normal | N | C3: "re-established, not re-run … stronger than a re-run (§8.98 C2); agreement with §8.06 C1–C2" | S0439 uses three different methods. (a) Its own fixture, built through AST-015, plus its own proxy and race scripts (L103–147, §9, RV-F1): a different method, which adds independent information (§8.06 C4, CON-0128). (b) The producer's GO-26–30 run against pre-repair code (L151–159): this shows the tests discriminate, but they remain the producer's tests, and RV-F2 shows a blind spot they share (§8.06 C2). (c) A plain re-run of GO-01–30 and the regression suite (L185–191, L257–267): this shows only that the results reproduce (§8.98 C2). | Split (a), (b) and (c). Add the home §8.06 C4. "Stronger" applies to (a) and (b) only. | — |
| W-11 | normal | R | C2: the Justification object "is the warrant by another name" | Only its governing_relation field is the warrant (§8.106 C2; §8.113 C1). The object also carries application, and S0438 L597–643 adds reproducibility by another reasoner ("inference for another"); neither is the warrant fork. | Restate as: "its governing-relation field is the open warrant fork; the other fields have no kind in D". | — |
| W-12 | normal | R | Homonym line (L9) and §8.115.3: homonyms not recorded | "Invariant" has two senses in S0438: the vyāpti sense, an empirically established concomitance with a status (L438–541), and the DDD sense, an enforced rule (L1691–1705, L1745). L1676–1708 merges them, and the book's invariants are enforced or derived. S0438's two status lists, ValidityStatus (L343–349) and the epistemic statuses (L1403–1408), drift *within* the source, not only across the adviser's line. | Add both to the homonym line. On the ValidityStatus line, add "drift within S0438". | — |
| W-13 | normal | R | Coverage: S0439's qualified "fail-closed" | "The commit's fail-closed claim is TRUE" (L319) is said while an orphan is written. The book uses "fail-closed" in §9.15 R6 (L131–132) for Q1 marking or refusing answers. | Add a homonym note: S0439's "fail-closed" means "no false activation", not "no state change". | — |
| W-14 | normal | R | §8.115.4 coverage | Two points are not used. S0437 L275–299: a passing test supports a behavioural claim, not architectural truth (agreement with §8.06 C2 and §8.101 C6). S0439's risk 4 (L350): F-1's guard test is silently disarmed if the fold rule changes, which is the trivial-case family (§8.101 C6). | Add one line each in §8.115.3. | — |
| W-15 | normal | R/N (role) | C3 role tags: "the other mappings, supporting/viewpoint" | The PASS paragraph, the START paragraph and the RED judgement each judge one named estate object: S0439's declaration, AST-019's fixture START, and S0439's verification. Criterion 2 (object) comes before criterion 3, so these are **application**. The precedent is §8.114 C2, where the mapping of the appointment is tagged application. Only the restatements of R6 and CON-0127 are supporting. | Split: restatement supporting/viewpoint, judgement application. | 08.00 L130 |
| W-16 | normal | R (role) | §8.115.3 L57 (the K tuple) carries both "mapping, application" and "(supporting/viewpoint)" | Each part must carry one role. | Tag "application" for the mapping to the adviser's design candidate, or "supporting/viewpoint", but not both. | — |
| W-17 | normal | R | §8.115.3: RV-F2 homed to §8.100 C5 | RV-F2's null-owner failure fixtures are exactly the trivial case of §8.101 C6 ("a write path exercised only on its trivial case"). | Add §8.101 C6 as the main home. | — |
| W-18 | normal | R | Source defects not listed | S0439 says "three findings" (L30, L382) where §14 lists four items, with no RV-O1. O-5 is relied on (L63) though "expressly not touched" (L94, L366), and it is absent from the final open list (L399). S0437's contradiction on order (W-03). | List them in §8.115.4 as source defects. The theory relies only on the S0437 contradiction, via W-03. | — |
| W-19 | normal | R | §8.115.3: "Five bars named (L71) against four in S0431 and S0435" | S0428's own prompt names five bars, including the PO/ARB (L20–25), so S0439 follows S0428. The inconsistency lies between Governance's records (S0431 L45; S0435 L36–43) and its own prompt. | Add "as S0428 L20–25". | — |

**Counts:** R 13 (12 findings plus W-15's restatement half; W-15 is counted once below), N 5 (W-01, W-02, W-08, W-09, W-10). By finding: R = W-03–W-07, W-11–W-14, W-16–W-19 (13 including W-16), N = 5, plus W-15 mixed. Total 19. **Role-tag findings: 2** (W-15, W-16). Critical: 0. High: 3.

## Verdicts

- **C1: INVALID as stated, VALIDATED as restated** (W-03, W-04). Restated scope: agreement in method, divergence in object, one voice. "One voice" and "the weighting is the estate's planning, not evidence" hold.
- **C2: PROVISIONAL.** The mappings hold once W-05, W-06, W-07 and W-11 add §8.40 C1, C2 and C4, §8.89 C4 and §8.105 C1's error split, and narrow "warrant by another name". "One voice" holds.
- **C3: record VALIDATED** (I checked the quotes by hand). **Interpretation INVALID as stated** for "law 12 … exactly this" (W-01) and "reads `recordedBy` as origin" (W-02). It is PROVISIONAL for the PASS and RED paragraphs until W-08, W-09 and W-10 are corrected. The challenge answer in §8.115.5 ("both an engineering and a theory matter") holds, but it should cite §8.86 C4 and K6 rather than law 12 alone. Judged **inadequate**: it answers the rival on the wrong home.
- **§8.115.3 by source:**
  - S0437: holds apart from W-16.
  - S0438: holds apart from W-07 (distorted) and W-12 (homonyms missing). The other lines hold, including "D relates no two claims", generality against particularity, g1 existential and supersession outside D.
  - S0439: holds apart from W-17 and W-19. The searches line (CON-0120; "independent" = eight runs of one kind of check), F-5 against K1, and VERIFIED ≠ ADOPTED ≠ AUTHORIZED against §8.98 C2 hold.
- **Lineage:** the one-voice reading of S0437 and S0438 agrees with my inventory. S0439 is a separate line, the estate's verifiers, consistent with the draft.
- **Turn-3 independence (STAGE-TIMES, header):** it holds. C3 uses Question G only as undecided (§9.23.4) and does not rely on how AoT is read. *Observation only:* the window holds estate evidence relevant to Question G (one act written as three entries). The START written from an argument bears on origin's "the kernel never makes acts itself", but nothing here relies on it.

## Coverage against the inventory

- **COVERED:**
  - S0437 items 1–3, 10, 12, 13, partly 11.
  - S0438 items 1, 3 (in part), 5, 6, 7, 8, 9, 10, 11, 12, 13, 14.
  - S0439 items 1–3, 6, 7, 8, 9, 10, 11 (searches).
- **DISTORTED:**
  - S0437 item 14 (the order), through C1 (W-03).
  - S0438 item 5 (error) (W-07).
  - S0439 item 5 (the START check) (W-02).
- **MISSING:**
  - S0437 items 4–7 (typed relations; covered only as "no new relation vocabulary") and item 8 (W-14).
  - S0438 item 15 (validity and invariant homonyms; W-12; "validity" is covered in L9).
  - S0438 item 3's correspondence theory (W-06).
  - S0439 items 12 (risk 4; W-14), 13 (source defects; W-18) and 14 ("fail-closed"; W-13).
- **JUSTIFIABLY EXCLUDED:**
  - S0437's 50/35/15 weights (C1 says they are not evidence).
  - S0438's star table.
  - S0439's determinism by five runs (estate verification, reported).
- **New topic or fork:** none. The check–act gap is already the book's (§8.86 C4).

## Other checks

- **Quote check by hand** (all match in wording or as marked "in meaning"):
  - S0437 L5, L9, L374, L438, L460;
  - S0438 L466/L511 (in meaning), L1219–1224, L1457–1467, L679–687, L1993, L2144;
  - S0439 L13, L15, L42–44, L157, L211, L317, L351, L382.
- **R2:** 34 tier-D words in scope, judged one by one. All are ordinary English, or a source term inside a marked report ("invariable concomitance", L34). None needs a definition. Tier A: 0.
- **Limits:**
  - THEMES rows 15 and 18 were not checked: SUMMARIES/THEMES.md is not on the brief's allowed list (access).
  - S0440's line count (header) was not checked (not allowed).
  - §1.16 and §9.6 were not read; I relied on §9.11 L48's citation of them.

## Access deviation (disclosed)

I first called the three tools with `--help` in a loop, on the scratch copy. `undefined_terms.py` has no help flag, so it ran without `--no-corpus`.

- Its corpus root resolves to the scratch root (parents[5]), where no corpus source exists. It read the copied CORPUS-ALLOWED.tsv, and every corpus path failed with OSError and was skipped.
- So no corpus file was read, and its output was not used.
- I then ran `pkill -f` on that command line; it exited with 144. The background task later reported that it had completed.

I did not rely on that run. The R2 result above comes from the proper run with `--no-corpus`.

## Files opened

In place (repository):
1. …/06-theory/manuscript/review/C121-S0437-S0439/BRIEF-W-STEP2.md
2. …/review/C121-S0437-S0439/STEP1-INVENTORY.md
3. …/review/C121-S0437-S0439/STEP8-AND-CHECKS.md
4. …/review/C121-S0437-S0439/STAGE-TIMES.md
5. …/review/C121-S0437-S0439/COPY-LIST-STEP2.txt
6. …/06-theory/manuscript/chapter_08/08.115-…-not-atomic.md
7. …/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md
8. docs/knowledgeos/reviews/2026-08-24-…-REPAIR-001-RE-VERIFIER-CANDIDATE-DECLARATION-prompt.md (S0428, whole)
9. docs/knowledgeos/reviews/2026-08-24-…-REPAIR-001-RE-VERIFIER-APPOINTMENT-be8aecec.md (S0435, whole)
10. docs/knowledgeos/reviews/2026-08-24-…-REPAIR-001-IMPLEMENTATION-CLOSED-RE-VERIFICATION-OPENED.md (S0431, whole)
11. CORPUS-ALLOWED.tsv (grep on four S-IDs only)

S0437, S0438 and S0439 were not re-opened: the inventory plus my step-1 reading covered them. S0398 was not opened; I relied on §8.105 C1's report of it.

From the scratch copy (/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c121-w/root/…):
- read: 08.114 (whole); 09.23 (whole); 09.15 L120–141;
- grep or sed excerpts: 09.11; 09.22 (L95–115, L126, L154–175); 08.112; 08.101; 08.86 (L54–63); 08.98; 08.97; 08.06; 08.105 (L1–12, C1); 08.104 (C2); 08.113 (C1); 08.106 (C2); 08.100 (C5); 08.108; 08.40; 08.89; 08.82; 01.02; 02.08; 05.04 (head); 08.00-index (L130); CONCEPT-REGISTER.tsv (CON-0005, 0120, 0127, 0243, 0265); RESEARCH-PURPOSE.md; tmp/tools/undefined_terms.py (L134–146 and its argument lines); mechanical_checks.py and inbound_citations.py (argument lines).

## Commands and searches

1. A `while read` loop copying COPY-LIST-STEP2.txt to scratch, one file per line (277 files).
2. `grep -P "\tS0xxx\t"` on CORPUS-ALLOWED.tsv for S0398, S0428, S0431 and S0435 (all `match`); `wc -l` on those four paths.
3. `grep -n` / `sed -n` on the named scratch files listed above (law 12; K1, K6, R6; check/act; Question G; §8.98 C1–C2; §8.97 C3; §8.06 claims; §8.105 C1; §8.104 C2; §8.101 C1, C5, C6; §8.113 C1; §8.106 C2; §8.100 C5; §8.108; §8.40 C1, C2, C4; §8.89 C4; §1.2 L44; §2.8 L21; register rows; RESEARCH-PURPOSE deliverables).
4. A loop running `python3 -I <tool> --help` for undefined_terms, mechanical_checks and inbound_citations (scratch; see the deviation above), then `pkill -f` on that command (exit 144).
5. `python3 -I undefined_terms.py --root <scratch> --no-corpus --scope 08.115` → scratch …/c121-w/c121-w-r2.txt.
6. `python3 -I mechanical_checks.py --root <scratch> --files <08.115>` → c121-w-k7.txt.
7. `python3 -I inbound_citations.py --root <scratch> "§8.115 C1" "§8.115 C2" "§8.115 C3" "§8.115.3"` → c121-w-r3.txt.

No git history, no globs, no recursive search, no directory listing. Nothing in the repository was edited, and no text went to any outside service.
