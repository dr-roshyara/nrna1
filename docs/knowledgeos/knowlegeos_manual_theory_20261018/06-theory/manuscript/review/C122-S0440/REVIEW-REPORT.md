C122 REVIEW REPORT

*Window C122 (S0440). Object: §8.116 (draft) and its row in 08.00-index. Reviewer W (Opus), transition review, step 2. I re-read my saved step-1 inventory first. This review is independent of the Professor's process; I share no working context with the Professor's process.*

## Summary
- **No critical finding.**
- **Seven high findings.**
  - C1 claims full agreement with §1.2, but S0440 has acceptance conferred by epistemic evaluation, not by an authorized act (W-01).
  - C1 misstates the decided class rule g1 (W-07).
  - C2's "a version check meets law 12's two conditions" mixes up two mechanisms and leaves out a scope (W-02).
  - C3 has three mapping defects:
    - S0440's withdrawal keeps the assertion, while the tombstone drops content (W-03);
    - S0440's "authority" is a source's epistemic authority, which §8.116 itself says is not Q3's, yet C3 maps it to the grant (W-04);
    - "no kind in D" is stated where the book has open forks (T9-14, CON-0175), and the Tier B/C answer misreads the source's own tiers (W-05).
  - §8.116.3 calls S0440's idempotent handlers an agreement; their algorithm is the check-before-effect order that §8.22 C11 records as contradicting §1.16.1 (W-06).
- **Independence:** C1–C3 do not use any §9.23 claim marked new at settlement. The window's statement that it is independent of the open AoT-reading question holds.
- **Two role-tag findings** (W-17, W-18).

## Findings

| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | R | C1 "Agreement with §1.2" | In S0440, the ingestion pipeline ends "Epistemic Evaluation → Claim Aggregate → Commit" (L1747–1751). Acceptance is a state reached through ValidateClaim (L240–250, L842–850). The invariant "Claim cannot be accepted without epistemic basis" (L602) ties standing to evidence. In D, standing comes from an authorized recorded act and needs no evidence (§1.2 pt 4; A1; g1 is separate). | Restate as: agreement that ingestion is not acceptance; divergence on what confers acceptance (S0440: evaluation; D: an authorized act, Q1). S0440's "accepted" is a homonym of D's adoption. Add L602 as divergence. | 08.00 L131; 08.99 L166 (section only) |
| W-02 | high | N | C2: "a version check is one way to close the check–act gap and meet law 12's two conditions"; plain-language item 2; challenge C2 | Law 12 has two conditions: refinement (one act is one type step) and serialised steps (§9.11 L48). Atomicity comes from the unit of work, not from a version check; §8.115 C3 separates the two causes ("even one atomic append … would write the stale predecessor"). An expected-version check covers only the versioned aggregate's own state. S0440 has one aggregate per repository and no global aggregate (L516–518, L556), so a check on another object, such as a grant (§1.16 L29, the authority case), is not covered. "Only serialisation closes it" is CON-0243, which is PROVISIONAL (§8.86 C4); its status is not stated. | Restate: the unit of work meets the refinement condition. A version check gives serialisable commits **per versioned object** and closes the gap only for checks on that object. Cross-object checks need the check repeated at the effect, or one serialised step (K6). State CON-0243's status. | 08.00 L131 |
| W-03 | high | R | C3 "withdrawal without deletion is the tombstone"; plain-language item 3; title; index row | A tombstone keeps identity, kind and required fields and **drops content** (§9.13 L59; §9.15 L136). S0440's withdrawal "Preserve[s] historical assertion" and changes "current applicability", which may be temporary or jurisdiction-specific (L3330–3335). §2.11 L20, which C3 itself cites, treats withdrawn as a standing state reached by an act. The book's withdrawal is the purpose-scoped evidence withdrawal (§9.18.5 (ii); THEORY-MAP L263 "ewdr"). | Split: "never delete; history kept" agrees with laws 6 and 8. The withdrawal itself maps to revocation or a grant ending, and for evidence to W's purpose-scoped withdrawal, **not** to the tombstone. Add the homonym "withdrawal" to the lineage. Retitle. | 08.00 L131; filename/title |
| W-04 | high | R | C3 "relational authority is the grant" | S0440's AuthorityRelation answers "Source … reliability = 0.95" (L3004–3011). That is a source's epistemic authority (O2's "trusted (source)", §9.10 L116), not authority to act. §8.116's own lineage says "Its 'authority' is not Q3's current authority" (L13), yet C3 answers it with Q3. Also, "basis" is said to have no field, but §8.107 C1 maps AuthorityBasis to the cited bases. | Restate: the mapping holds only for authority to act. Source authority has no field in D: provenance confers nothing (§1.2), and the producer's authorisation decides counting (§9.18.5 (iv)). Correct "basis". | 08.00 L131 |
| W-05 | high | R | C3 "no kind in D" for the lineage graph and semantic continuity; challenge C3's answer | An item's identity through change is open (T9-14; §8.101 C2 L58; THEORY-MAP L265). Supersession's kind is open (CON-0175, PROVISIONAL, "inferring one is not evidence"; THEORY-MAP L263). S0440 puts **Context (13) and Lineage (14) in Tier A** (L3497–3498), not B/C. | Restate: open (T9-14; CON-0175), not settled absence. Note that S0440's inferred SUPERSEDED (L3693) falls under CON-0175's "inferring is not evidence". The challenge answer is **inadequate** (it misreads the tiers). | — |
| W-06 | high | R | §8.116.3 idempotent handlers · *agreement* | Algorithm E checks `already_processed`, then runs the handler, then calls `record_processed` (L1649–1654); Algorithm F does the same (L1671–1676). This is the order §8.22 C11 recorded as **contradicting** §1.16.1. O1's idempotence (§9.10 L109–110) is atomic with acceptance. | Change to "contradiction (§8.22 C11; §1.16 L29)"; agreement only with keying by event identity (L1361–1368). | — |
| W-07 | high | R | C1 "AI output as support": "counts … only when its support is surely live and no refutation is possibly live" | That is the condition for the class **supported**. Under g1 a live support also counts towards **contested** (§9.18.5, g1 rule). Decided T9-12 (c): only **authorised producers'** entries count (§9.18.5 (iv)), which is the condition that matters for AI output. The pointer "§9.18 L55–60" is the function-of list, not g1. | Restate: an AI producer's entry is accepted and shown; it counts only if the producer is authorised; it then enters g1 (supported or contested). Point to §9.18.5 (iv) and the g1 rule. | — |
| W-08 | normal | R | C2 "L700 … is §1.16 L29's 'check and effect in one atomic change'" | Not verbatim in §1.16 L29; that is §8.22 L27's wording. S0440's retry recomputes against the new state (L722–726), which is L29's **second** branch: "the check must be repeated at the effect". | Re-quote; map the retry to the second branch. | — |
| W-09 | normal | R | C1 "§8.106 C1 found the same split between ingestion and acceptance" | §8.106 C1's "split" means acceptance placed inconsistently within each candidate (L42). | Restate as: route through governance agrees (sense (b), §8.95 C4). | — |
| W-10 | normal | R | Lineage "S0397's commission wording (L152, L281)"; "not established (Obs)" | L152 is the commission (P, L1–234). L281 is **R1**'s Scope Notes (R1 = L238–775, §8.104). S0440 L2413 matches L281 verbatim. S0440 L2599–2610 lists R1's ten observations in R1's order (S0397 L671–689). R1 L689 and L721 say "withdrawal **of a perspective**", which S0440 turns into withdrawal of a claim. | Identify the material as R1's, directly or through S0405's merge; record the drift in "withdrawal". | — |
| W-11 | normal | R | Header: the evidence-entry gap "marked 'new at settlement, under check'"; C1 "adviser's line through S0403–S0440 (THEMES row 18)" | §9.23.5 now reads "They are now settled" (the reading question is still open). THEMES row 18 says S0403–S0426. | Update the status; mark the extension to S0440 as Int. | — |
| W-12 | normal | R | 08.00 row 8.116 | Still reads "a version check one implementation of law 12", which C2's correction removed. | Align with the corrected C2 (and with W-02, W-03). | 08.00 L131 |
| W-13 | normal | R | Quotes at L3018–3028 and L3045–3051 | Reformatted from lines into a run-on string inside quotation marks, with no "in meaning". | Mark them "in meaning". | — |
| W-14 | normal | R | C3 "(§8.115.3, ValidityStatus line)" for "no kinds of their own beyond removal and validity" | That line maps to the status lists T0-07 and CON-0005 and to drift; it does not support this claim. | Re-home to T0-07 and §2.11. | — |
| W-15 | normal | R | Coverage omissions | (a) Reply 2's verdict revises reply 1 (L4130–4142), and §8.116.4 calls it "restating". (b) Lenses 4–5 are declared (L2426–2427) but never run, yet Tier A "survive[s] all lenses" (L3480): convergence counted within one voice (§8.101 C1; THEMES 18). (c) The graph's status is softened (L3785–3799). (d) "Commit, then dispatch" (L1538–1540) agrees with §1.16 L29's publish-after-commit. (e) The four-valued contextual evaluation (L2872–2876) is set against g1, and valid_from/until (L3750–3751) is D's adoption validity. | Add one line each to §8.116.3 or .4. | — |
| W-16 | normal | R | Source defects, not listed | The kinds of identity number 3 at L2779 and 2 at L3613. Two classifiers (L3227–3255 vs L3666–3695). TemporalDifference is not in the taxonomy (L2990 vs L2950). Two withdrawal lists (L3282–3288 vs L3297–3311). "Last ten" covers eleven items (A15–A25, L3849). ClaimRejected and ClaimAccepted are not in the event list. | List as source defects; the theory relies on none. | — |
| W-17 | normal (role) | R | C3 mapping tagged supporting/viewpoint | The relational-authority mapping concerns one design candidate (S0440's AuthorityRelation). Criterion 2 comes before 3, and the settled §8.107 C1 tags the same kind of mapping "application, to one design candidate". | Re-tag as application. | — |
| W-18 | normal (role) | R | C1 and C2 mappings tagged supporting/viewpoint | They map components of the "architecture I would now propose" (L1815): the pipeline (Algorithm H), and command and handler. These are application by criterion order (as §8.106 C1). | Re-tag as application, or state why criterion 2 fails. | — |

**Counts:** R 17, N 1 (W-02). Role-tag findings: 2. Critical: 0. High: 7. Normal: 11.

## Verdicts
- **C1: PROVISIONAL.** "Ingestion ≠ acceptance" and "graph = projection" are justified (§1.2; §1.16 L65). The agreement on what confers acceptance (W-01) and the g1 statement (W-07) are defective.
- **C2: PROVISIONAL.** "One act, one atomic change" against law 12 is VALIDATED (§1.16 L17; §9.11 row 12). The version-check paragraph needs the scope and split of W-02. Command and event, and the outbox, are VALIDATED within D.
- **C3: INVALID as stated.** Defects: the tombstone mapping (W-03), the homonym of authority (W-04), and open forks stated as "no kind" (W-05). "Multi-dimensional validity in part" is VALIDATED.
- **§8.116.3, reply 1: PROVISIONAL** (W-06). **Reply 2: VALIDATED** as records, with W-10.
- **Challenges:** C2's answer is adequate in direction, but its premise needs W-02's split. C3's answer is **inadequate** (W-05).

## Coverage against my inventory
COVERED: items 1 (in part), 5, 6, 9, 13 (with defects), 17, 18, 19, 20. DISTORTED: 8 (L602; W-01), 14 (W-03), the authority part of 13 (W-04). MISSING: 2 (W-15a), 3 and 4 (identity count, classifiers, T9-14; W-05, W-16), 7's retry (W-08), 11 (W-15e), 12 (W-16), 16's "survive all lenses" (W-15b). JUSTIFIABLY EXCLUDED: the details of the implementation patterns. Contradictions a–i are in W-15 and W-16. No new topic for the map. Fork: T9-14 and CON-0175 receive S0440 as one-voice evidence.

## Checks
- **R2 (`undefined_terms.py --no-corpus --scope 08.116`):** no tier A, B or C candidates. I judged all 24 tier-D candidates as plain words or source terms: "optimistic" is the source's own term (L51); "outbox" has its home in §8.22 C11; "transaction" is qualified by the atomic-change law in the same paragraph. No defect.
- **K7 (`mechanical_checks.py` on 08.116 and 08.00):** 397 resolved, 0 unresolved; 0 duplicates.
- **Quote check by hand:** every S0440 quote is verbatim except W-13, and §1.16's in W-08.
- **R3 (`inbound_citations.py` for §8.116 C1, C2, C3 and §8.116.3):** only 08.99 L166 (section only). The index row 08.00 L131 cites by filename.

## Limits
- I did not open S0405 (not allowed), so whether the material came through R1 directly or through S0405 stays undecided.
- I read §9.15 and §9.13 only at the cited lines.
- I did not re-run any models.

## Files opened
- In W: `06-theory/manuscript/review/C122-S0440/BRIEF-W-STEP2.md`, `STEP1-INVENTORY.md` (top lines), `STEP8-AND-CHECKS.md`, `STAGE-TIMES.md`, `COPY-LIST-STEP2.txt`; `03-methodology/REVIEWER-INSTRUCTIONS.md` and `WORKING-INSTRUCTIONS-IN-FORCE.md` (in step 1); `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Book: `chapter_08/` 08.116, 08.00-index (grep), 08.115, 08.86 (L54–66), 08.22 (C11), 08.107 (C1), 08.106 (header, C1), 08.101 (C1–C2), 08.88 (grep "(iii)"), 08.104 (L5–9); `chapter_01/` 01.16 (L1–80), 01.02 (L1–60); `chapter_02/02.11` (grep); `chapter_09/` 09.18 (L45–70, L125–212), 09.11 (L40–52), 09.22 (grep row 12), 09.15 (grep K1, K6, L74), 09.23 (headings, L57–99, grep), 09.13 (L27–36, grep tombstone), 09.10-required-capabilities (L107–116).
- `SUMMARIES/THEMES.md` (rows 15, 18); `THEORY-MAP.md` and `CONCEPT-REGISTER.tsv` (grep); BOOK-OUTLINE (grep).
- Corpus: S0440 (in step 1; line references from it); S0397 `docs/knowledgeos/brainstorming/kernel/20260823-233040-research-commission-chinese-philosophical-lenses-for-knowledge-kernel.md` (L150–153, L275–282, L669–690; grep for three phrases); `CORPUS-ALLOWED.tsv` (grep for S0397).
- Scratch copies of the COPY-LIST files and their tool sources (tool headers read).

## Commands and searches run
- `cat` of the step-2 folder files; `grep -n -v "chapter_"` and other targeted greps on the copy list; a copy loop over COPY-LIST-STEP2.txt into the scratch folder `…/scratchpad/c122`.
- `sed`/`grep` on the named book files as listed above.
- `grep -P "\tS0397\t"` on CORPUS-ALLOWED.tsv.
- Tools, all with `--root` on the scratch copy: `mechanical_checks.py --files 08.116 08.00`; `undefined_terms.py --no-corpus --scope 08.116`; `inbound_citations.py "§8.116 C1" "§8.116 C2" "§8.116 C3" "§8.116.3"`.
- `grep` for "8.116", "S0440", "T9-14" and "CON-0175" over THEORY-MAP, CONCEPT-REGISTER, THEMES and BOOK-OUTLINE.

No globs, recursive searches, directory listings or git commands; nothing in the repository was edited; no scratch report written. The tools glob internally, but only over the scratch copy.
