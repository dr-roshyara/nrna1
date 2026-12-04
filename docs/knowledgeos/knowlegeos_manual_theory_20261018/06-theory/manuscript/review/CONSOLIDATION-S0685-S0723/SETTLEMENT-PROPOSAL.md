# Consolidation S0685–S0723: settlement proposal

*2026-12-04. The Professor (session nrna1-e6). The Principal's authorisation: "Write the settlement proposal in this session." (2026-12-04T13:23:44Z; recorded in the decision record, addendum of that time, `481ac7d19`). Rulebook v1.6 is in force. This is its first consolidation.*

***A proposal, not a settlement.*** *Nothing in the working book changes because of it.*
- *There is no planted-gap test at this consolidation, so the edits (stage 2) are made on the working book. They are made in four Parts. The Governance Engineer commissions one independent fidelity verifier for each Part (§6.5), and each Part commits only after its verifier's judgement.*
- *Item-level dispositions are in `TRACEABILITY.tsv`, in this folder: 52 rows grouping 135 reviewer findings (P1–P7 counted), plus the integration's N-01 and N-02.*
- *Where this proposal differs from the decision record, Rulebook v1.6 or the reviewer instructions, those win.*
- *No source after S0723 was opened.*

## 0. Counts

| Group | Rows | APPLY | APPLY-MODIFIED | VERIFY-FIRST | Record / carry / question | Rejected / no change |
|---|---|---|---|---|---|---|
| Span §8.188–§8.194, records, passages, concordance (D, D2, G, H; integration I-01 to I-32) | 33 | 19 | 7 | 1 | 3 (T20, T29, T32) | 3 (T22, T30, T33) |
| Ch. 9, §9.00–§9.09 (A) | 5 | 3 | — | 2 (T37, T38) | — | — |
| Ch. 9, §9.10–§9.18 (B, C; N-01, N-02) | 6 | 4 | — | 2 (T41, T44) | — | — |
| Ch. 9, §9.19–§9.23 (E) | 5 | 4 | — | 1 (T49) | — | — |
| Register verdicts and records | 3 | — | — | — | 3 (T50, T51, T52) | — |
| **Total** | **52** | **30** | **7** | **6** | **6** | **3** |

- T13 (window administration) spans all four Parts. It is counted once, under the span.
- **VERIFY-FIRST** means the integration accepted the finding on the reader's evidence alone ([R]). Stage 2 judges each such finding against the copy, its source and its home before any edit.
- No finding is critical.
- **Highs:** nine. I checked each one myself (§2): I-01 (= H F-H1), A-01, A-02, B-01, C-01, C-02, E-01, E-05 and E-06.

## 1. Inputs

**Reports.**
- A, B, C, D, D2, E, G and H, saved verbatim with their sha256 files (`1c2386280`).
- INTEGRATION-REPORT (`59b7d0e3c`, sha256 `835728b5…137c`).
- The Governance Engineer verified all nine independently (GE-CHECK-BRIEFS.md § Reports received, `4c227874d`).

**Records.**
- DISPATCH-RECORD.md: models, times and harness usage.
- The Governance Engineer's Part A coverage record, with its correction (`954381de0`).
- The agreed items for this proposal (the GE, 2026-12-04; carried by the Principal's authorisation): (a) the integration's Ch. 9 coding deviation; (b) its two options; (c) the four items the integration did not verify; CON-0183; CON-0082 and CON-0083.

**What I read for this proposal.**
- The nine high sites in the copy, CON-0156's register row and §8.10 C2, and the rotation rows of BOOK-OUTLINE (L212–L222).
- The register statuses of every concept given a verdict.
- The list status of the eight unopened sources (CORPUS-ALLOWED.tsv, by ID).
- §8.188 C4's T5-08 citations.
- I opened no corpus source.

## 2. The nine high findings, checked against the copy

**I-01 (H F-H1), §8.188 C1: confirmed, high.**
- *What the text says:* L35 says "A normative reference changed by a new act is *not* CON-0156's case, which is for a world that changed after the finding and 'not I-7's link, which needs an act' (§8.10 C2, homonym note)."
- *The home:* CON-0156's meaning (register L157) is "a later act that changes the world supersedes the question, it does not falsify the answer". Its premises are a fixed record-relative time and no retroactive act. Its own case is an adoption decision: "a later decision changed the world, not the finding" (§8.10 C2 L33, quoting S0094 L77).
- *The homonym note:* it separates CON-0156's "superseded" (the changed world) from I-7's link between acts. It does not exclude worlds changed by acts. L35 reads it as if it did.
- *Proposed:* H's text, with "within its premises" and I-7's link kept apart. It is applied at §8.188 L29 and L35, §8.189 L51 and L54, index L204 and map L363, with a new change-log row (L318 is history and is not edited).
- *Also affected:* C3-TERMS col 4 (T09), my own preparation file, carries the same reading. It is part of the fixed review record, so it is not edited. SETTLEMENT records the correction (T52).

**A-01, §9.7 result 4: confirmed, high.**
- §9.7's step 4 (L86) is marked "a sketch under that unstated premise; without that premise only extensional equality follows", with a countermodel.
- L32, L94, L111 and L133 nonetheless state "what is shown … each need a common, versioned value", and so do the index, the map, CON-0173, CON-0138 and 09.SUMMARY L16.
- *Proposed:* the premise is stated in each restatement. Ch. 10 already carries the qualification (§10.5 L246, L318).

**A-02, index row 9.7: confirmed, high.**
- Index L17 keeps "execution delegable; not computable from the present record".
- §9.7.9 lists both as not holding (L152: "CE is not yet defined for any θ"; L158: "uninformative, not uncomputable").
- *Proposed:* A's text for index L17 and 09.SUMMARY L16.

**B-01, §9.12 B1: confirmed, high.**
- L94 says "the readings coincide exactly when endings act per carrier, not per claim".
- The search behind it examines one per-carrier rule ("revokes only the adoptions of that carrier") under disjunction.
- Neither the "iff" nor the claim for every per-carrier rule is shown.
- *Proposed:* L47 and L94 state the scope shown, and CON-0190's meaning is aligned.
- *Severity:* high, as the integration confirmed. The consequence is small, because F37 stays a fork.

**C-01, §9.15 R8 (c) and §9.16 R7: confirmed, high.**
- §9.15 L176 says "Whether occurrence is a kernel primitive … is still not decided. No primitive set is fixed."
- Deliverable 1 was decided as (ii) on 2026-11-27 (§9.22 L161): the primitives are the record's kinds and fields with A_T.
- §9.22 L66 says R7 (ii) "passes every candidate … and decides nothing".
- *Proposed:* C's text. It cites §9.22 L161 and names the primitive sense used.

**C-02, §9.16 R7 L380 and R1 L77: confirmed, high.**
- L380 says R7 is "undefined for a candidate read only by Q4, which has no reference definition yet", and L77 says "the obstacle stays".
- §9.19 L396 (U2 (a), 2026-11-01) says "R7 (ii) now applies to candidates read by g1".
- §9.10 L179 says the condition is met.
- *Proposed:* restate both lines under U2 (a).

**E-01, chapter_09/TODO.md T9-03: confirmed, high.**
- The row's note reads "AoT, origin and the guard set independent; the rest derived; §9.23.4".
- §9.23 L46 has origin "open (not shown under the decided reading)", restated at S0503–S0527 C-01 ("Was 'independent (model)'").
- *Proposed:* E's text.
- *Severity:* high, as raised and confirmed. The note restates CON-0277's invalid form.

**E-05, L-mono's premise: confirmed, high.**
- §9.22 L52 states "some Req-meeting system over D exists … That is not shown for KnowledgeOS; if no Req-meeting system exists, every law is forced vacuously."
- §9.23 L41 carries the premise.
- §9.22 L160 ("laws 7, 8 and 10a … are not forced by Req") and the restatements (index L32–33, map L569–570, 09.SUMMARY L39, CON-0276) do not.
- *Proposed:* the premise carried at each.
- *Severity:* high, not critical. The premise is stated at its home, so it is a missing premise in the restatements (§6.5's severity rule).

**E-06, CON-0274's meaning: confirmed, high.**
- The register says "for a fixed pool a minimal kernel exists (T1, T2)".
- §9.19 L238 (T1) says "a minimal kernel exists iff 𝒦 ≠ ∅".
- *Proposed:* E's text.

## 3. The integration's deviations from its commission

1. **Task 11, coding, done only in part for Ch. 9.**
   - INTEGRATION-COMMISSION L23 asks it to "code every confirmed finding of the scope" as first coder (v1.6 §10).
   - It coded the span's 32 findings (I-01 to I-32), each with a reason.
   - For Ch. 9 it gave one row, "as each reader coded it", with a spot-check ([R]; report L329). Those codes are the readers' codes, not a first coder's.
   - The choice of remedy is the Principal's (Q2).
2. **A denied write.** It attempted to write a helper script into its scratch directory. The permission layer denied it, and it used inline awk and grep instead. Weight: nil.
3. **A context compaction, disclosed** (its §0).
   - It says verification was essentially complete before the compaction. It resumed from its own summary and scratch notes, and ran three commands after resuming.
   - Its command list for the earlier part is "complete as to files", but flags are not always reproduced.
   - I checked its nine high verdicts myself (§2), and all nine stand.

## 4. What the integration did not verify (its §16)

These are open. Stage 2 or the verifiers take them up; the Governance Engineer has said it puts them in the verifiers' brief.

1. D2's S0687 anchors were not re-read. D's I-11 rests on the integration's own read of S0687 L113–121 and L205–212.
2. The .4 lines of §8.192–§8.194 were not re-verified against their sources.
3. Map L358 and L360 (the D-06 citers of S0651–S0684) were not checked.
4. JE S0685 [I]14 was not checked against S0685. It is marked "JE, provisional" (T33).
5. Ch. 9 findings accepted on reader evidence ([R]): A-03 to A-06, A-11 to A-13, A-15 to A-19; B-07 to B-09, B-11 to B-23; C-03 to C-05, C-07, C-09 to C-11, C-13 to C-17; E-02, E-04, E-07 to E-14, E-16 to E-22. They are VERIFY-FIRST rows (T37, T38, T41, T44, T49).

## 5. Access deviations, weighed

- **Readers, as each disclosed them and as the integration weighed them (its §17):**
  - directory listings of copy folders (B, D, D2, H);
  - one single-match glob (B, `chapter_08/08.17-*`);
  - a denied wildcard listing (D2);
  - `--help` without `--root` (A, D, E), which printed usage only;
  - two outputs that the harness saved outside D's scratch directory;
  - D2 read Part A L1–408 before its Part B, against REVIEWER-NOTE item 10.
- **Weight: low.**
  - Each touched only copy folders or lane tool files.
  - No reader reports opening an item-5 file, anything in `00-access/` or any git history.
  - The integration found no sampled finding resting on such a read.
  - D2's ordering weakens the independence of its Part B from the tool, not from D. None of D2's hand-found drops was flagged by the tool (its §8), so none was taken from it.
- **Recorded (A6); no finding is set aside.**

## 6. Dispositions (summary; detail in TRACEABILITY.tsv)

**6.1 Span §8.188–§8.194, records and passages (Part 4).**
- *The high:* I-01 (T01).
- *Carried qualifiers and homes:*
  - I-02, the Kernel-preserves divergences, a recurrence of C197's correction;
  - I-03, E10's status;
  - I-08, CON-0080;
  - I-25 and I-26, missed homes;
  - I-23, E1 against E2.
- *Restatements that dropped a qualifier, a label or a premise:*
  - I-04 to I-07, I-16, I-18, I-22 and I-24;
  - in index rows, map lines, 08.SUMMARY block 15 and the .1 items.
- *Order theory:* I-17 (⪯_det) is VERIFY-FIRST. It lies in settlement text (C196 E-11a/b) that V1 judged faithful, and it is a contested development (§9).
- *Records:*
  - I-09, T8-12 rewritten with the later inputs;
  - I-15, the change-log field count;
  - D2-11, one account per unopened source.
    - I checked that none of S0689, S0690, S0701, S0702, S0705, S0714, S0717 and S0722 is on CORPUS-ALLOWED.tsv.
    - The two accounts differ in their reasons, not in fact. The settled line gives "not on the allowed list" with each window record's reason cited.
- *D2-12, rejected (T22),* against the integration's I-21.
  - L222's key "S0675 (held at S0723: the tool's gate counts allowed sources)" is the rotation's nominal position, in the form every row L212–L221 uses ("S0650 (held at S0684 …)").
  - D judged the row correct. This is a non-edit disposition, judged by the verifier.
- *Administration in sections* (I-13; Ch. 9 B-17, C-17):
  - moved to the window's WINDOW-NOTES or the chapter change log, as at I23; one-line tags stay;
  - §8.189 L61's "C43" is replaced by its settled home;
  - §8.192 L40's "(the GE's check, 2026-12-03)" cites the record.
- *Outside authors' names* (I-14): named by role, under A7. Eponymous terms are kept.
- *Coverage misses* (I-28 to I-32): recorded as rows in chapter_08/TODO.md, unhomed and input to T8-12 where named. They are not edits to the claims. The JE rows (T33) need no change.
- *The passages left to this consolidation* (T31): as the integration's §15 gives them.
  - The S0721 anchors are extended; "branch BRANCH-01" and 05.04 L4 are updated.
  - 05.04 L66's referent is named as S0721's own State(d) list.
  - 05.04 L94 is marked [Int].
  - 05.04 L97 is rewritten from §8.194 C1.
  - No status changes. The [Int] questions on CON-0082 and CON-0083 are Q4.
- *Outside the span:* I-27, §8.173 L28.
- *Rejected* (T30), with the integration's reasons, accepted after a check: D F14 (§8.188 C4's header does carry "input to T5-08"), D F15, D F16, D2-01, D2-13, D2-14, D2-15 and G-06.

**6.2 Ch. 9, §9.00–§9.09 (Part 1):**
- A-01 and A-02 (§2);
- A-07 to A-10 and A-14, integration-verified;
- the rest VERIFY-FIRST;
- A-17's roles: (a) and (b) VERIFY-FIRST; (c), CON-0160 "core doubtful", carried to item 5.

**6.3 Ch. 9, §9.10–§9.18 (Part 2):**
- B-01, C-01 and C-02 (§2);
- B-02 to B-06, B-10, C-06, C-08 and C-12, integration-verified;
- N-01 (§9.16 L447) and N-02 (§9.16 L84), the integration's own findings;
- the rest VERIFY-FIRST.
- B-23 (a perspective claim at §9.14 L117) is reworded as B proposes.

**6.4 Ch. 9, §9.19–§9.23 and chapter_09/TODO.md (Part 3):**
- E-01, E-05 and E-06 (§2);
- E-03 and E-15, integration-verified;
- the rest VERIFY-FIRST.
- E-21 (a perspective claim at §9.21 L111) is reworded.

**6.5 Concept verdicts (T50, T51).**
- Single-reader verdicts are recorded as "one reviewer; not re-adjudicated by the integration", as at S0651–S0684.
- **Four carried single verdicts** (carry item 4), second verdicts now given:
  - CON-0170: PROVISIONAL (A), agreeing with the register.
  - CON-0189: PROVISIONAL (B), agreeing.
  - CON-0190: PROVISIONAL (B), agreeing.
  - CON-0183: VALIDATED (A), against the register's PROVISIONAL (Q3).
- **One further disagreement:** CON-0270, VALIDATED (A) against the register's PROVISIONAL (Q3).
- Every other verdict of A, B, C and E agrees with the register status (checked row by row).

## 7. The qualifier check

| Item | Result |
|---|---|
| Part A | 559 flags, all in §8.188–§8.194 (H 55, R 494, V 6, C 4); §9.03 has 0 |
| Flags confirmed | 0, by any reader or by the integration |
| Disposition | every flag has at least a group disposition; D2 left 389 section-R flags at group level |
| Hand-found drops | every confirmed dropped qualifier was found by hand; none was flagged by the tool |

**Coverage, in the Governance Engineer's corrected wording** (`954381de0`):
- `qualifier_check.py` parses only "**Cn." headers.
- In Ch. 9 that form holds in §9.01–§9.05 only; §9.03 is the only qualified header, with 0 flags.
- The other 18 of the 23 Ch. 9 sections were not parsed. For them the readers' hand Part B is the only qualifier check, which v1.6 makes authoritative.

**Tool fixes** (the tool parsing only "**Cn." headers; `inbound_citations.py` refusing R-, B- and T-ids and §-subsections; the quote check missing "(Lnn)" anchors) are the Governance Engineer's and go to the carry list (§10, item 9).

## 8. Settlement verification (v1.6 §10), as the integration measured it

**A lower bound: 4, or 5, confirmed defects lie in text that a verifier of C194–C200 had judged *faithful*.**

| Window | Count | Findings |
|---|---|---|
| C195 | 1 | I-01, in part (E-10a/b) |
| C196 | 1 | I-17 (E-11a/b) |
| C197 | 1 | I-24 (E-01b) |
| C200 | 1 (2 if I-04 lies within M-3) | I-12 (E-01e/E-19); I-04 probable |
| C194, C198, C199 | 0 | — |

- The figure counts only what this review read.
- G-05 lies in settlement text that V1 and V2 judged faithful in part, so it is not counted.

## 9. Developments and the development agenda

**Developments.** The span's [Ded] results are confirmed in substance, with two points contested: I-01 (CON-0156's scope) and I-17 (⪯_det). T8-12 was reviewed as a record, not in substance.

**Open candidates and gaps found in review,** for the Professor's synthesis and the Principal's priorities:
1. T8-12: the ideal state, with I-28 and I-30 and the three senses of completeness.
2. CON-0156 for act-caused changes (I-01).
3. E1 and E2 routing into T9-15 (I-23).
4. ⪯_det on states (I-17).
5. The naming paradox, UnknownDimension(D) (I-32; E10 limit 1).
6. "Only by search" (CON-0083) and "readable" (CON-0082) as the book's readings.
7. L-mono's premise, the existence of a Req-meeting system over D (E-05).
8. §9.7 step 4's premise (A-01).
9. B1's lifting rule (B-01; F37).
10. The two senses of "kernel candidate" (A-13, B-18).
11. T9-26, origin over R beyond AoT(b) (E's possible further result).

## 10. Carry list

A new `review/CARRY-TO-S0724-ONWARD.md` is written at the end of stage 2, its position named from `close_source.py --position`, run read-only. It carries:

1. **The review design and model record:** D2 dispatched on Sonnet, the rest on the session default; the dispatch record, not a verification of what ran.
2. **Item 2:** open, unchanged.
3. **Replaced** by the settlement-verification measure (§8).
4. **Single-reviewer verdicts.**
   - Ch. 9 verdicts at this consolidation, recorded as one reviewer each.
   - The four carried verdicts are now given second verdicts.
   - CON-0183 and CON-0270 stand as decided at Q3.
5. **Roles:** D2-14 (the citation check's role), A-17 (c) (CON-0160 core doubtful), and the empty roles of INVALID rows (E: 25 of 69).
6. **Unhomed:**
   - T8-07 to T8-11 still open;
   - I-28 to I-32, as TODO rows;
   - H's second ground for T16, a kernel's minimality posed without a requirement set.
7. **Not in scope;** unchanged.
8. **Closed for Ch. 9:** the pointers were read (A-13, B-18, B-19, C-08). The "kernel candidate" senses go to the development agenda.
9. **Records and tools** (the Governance Engineer):
   - the qualifier tool parsing only "**Cn.";
   - R3 refusing R-, B- and T-ids and §-subsections;
   - the quote check missing "(Lnn)" anchors;
   - `save_handback.py` reporting "2 candidates" on every save (each saved file checked by its marker and checksum);
   - the integration's compaction, and its incomplete coding at this size.
10. **Accepted on reader evidence:** the rows of §4 item 5 that stage 2 has not verified by the time it edits.
11. **Coverage not covered:** §4 items 1–4.
12. **Old item 12:** open, unchanged.
13. **The reading form:** in force.
14. **The Kernel-preserves recurrence** (I-02): a check at every citation, until a window shows none.

## 11. Stage 2, as proposed

Four Parts, in sequence, one writer at a time, all on the working book.

**Each Part:**
- verifies each VERIFY-FIRST finding against copy, source and home before editing;
- runs R3 (`inbound_citations.py`) on every accepted correction, falling back to section and concept targets where the tool refuses, and gives every output line a disposition;
- writes the change record (§6.5 item 1) for every settlement edit, with the home or source lines read before editing;
- records its non-edit dispositions with reasons;
- goes to its verifier, commissioned by the Governance Engineer, and commits only after the verifier's judgements are resolved.

**The Parts:**
- **Part 1:** §9.00–§9.09 (A); index L3–L19 and L38–L43; 09.SUMMARY L1–L20; register CON-0117, CON-0138, CON-0160, CON-0173, CON-0183, CON-0269 and CON-0270; the map lines for §9.1–§9.9 (L141, L180, L431–L433); T13 for these sections.
- **Part 2:** §9.10–§9.18 (B, C; N-01, N-02); index L20–L28; 09.SUMMARY L21–L32; register CON-0188, CON-0190, CON-0194 and CON-0273; map L550, L567 and L572; T13 for these sections.
- **Part 3:** §9.19–§9.23 (E); chapter_09/TODO.md; index L29–L33; 09.SUMMARY L33–L45; register CON-0274 and CON-0276; map L568–L570.
- **Part 4:** §8.188–§8.194 (D, D2, G, H; I-01 to I-32), as follows:
  - index L203–L209 and new change-log rows;
  - map L362–L368 and L552; 08.SUMMARY row 15 and block 15;
  - chapter_08/TODO.md: T8-12 and the coverage rows;
  - §8.173 L28;
  - the passages 02.08 L261–L262, 05.04 L4, L66, L91, L94 and L97, and register L83–L84;
  - the WINDOW-NOTES annotations for C194–C200.
  
  08.SUMMARY row 14 (§8.180–§8.187, "unchecked until reviewed") is the settlement's records item, as the Governance Engineer ruled before the freeze (GE-CHECK-BRIEFS point 7). Part 4 changes its status to reviewed at the consolidation S0651–S0684. Row 15 changes to reviewed at this consolidation.

**Then:**
1. the checks: `register_home_check.py`, `mechanical_checks.py --files` and `corpus_quote_check.py` on the changed sections;
2. SETTLEMENT.md;
3. the carry list;
4. BOOK-OUTLINE's rotation row marked done;
5. the development agenda;
6. the handover;
7. the session log and CONTEXT;
8. stop.

## 12. Questions for the Principal

| Q | Question | My recommendation |
|---|---|---|
| Q1 | Approve the dispositions as proposed, including the nine highs (§2), the rejection of D2-12 (T22) and the four stage-2 Parts? | Yes. |
| Q2 | The integration coded Ch. 9 only with the readers' own codes (§3 item 1). Either (i) a coder commissioned by the Governance Engineer codes Ch. 9's confirmed findings as first coder at settlement, or (ii) Ch. 9's codes are marked as reader codes and kept out of the measures that §10 compares. | (ii). v1.6 §10 names the integration review as the first coder and excludes the Professor as second coder; a first coder at settlement, by the Professor or by anyone else, is a role v1.6 does not define, so (i) would need a ruling. The Ch. 9 findings are still counted as findings; only their coded fields stay out of the compared measures, with the reason recorded. |
| Q3 | CON-0183 and CON-0270: reader A gives VALIDATED and the register has PROVISIONAL. Regrade, or keep PROVISIONAL? | Keep PROVISIONAL for both and record A's verdicts. For CON-0183, A's own A-03 and A-04 are open definitional defects, and the integration left it as a question. For CON-0270, one reviewer and no second verdict. |
| Q4 | CON-0082 ("readable") and CON-0083 ("detectable only by search"): mark these as the book's readings [Int] in the meaning, keeping PROVISIONAL, or revise the meanings? | Mark them [Int] and keep PROVISIONAL. The source says "malformed" (S0721 L479) and does not say "only by search" (D2-09; the integration's [V] in part). |
| Q5 | Whether X-1 continues and reading resumes at S0724, and under which rulebook. | Yours; no recommendation. |

## 13. K5

- **Findings dispositioned:** 135 reviewer findings in 52 rows: A 19, B 23, C 17, D 17 and P1–P7, D2 16, E 22, G 6, H 8. Also the integration's N-01 and N-02.
- **Highs:** 9, each checked by me (§2).
- **Rejected:** 9, comprising the integration's 8 (all accepted) and D2-12 against the integration (T22).
- **Accepted on reader evidence and verified first at stage 2:** 57 Ch. 9 findings (§4 item 5; B-17 and C-17 sit in T13).
- **Qualifier tool:** 0 of 559 flags confirmed. 18 of the 23 Ch. 9 sections were not parsed.
- **Settlement verification:** a lower bound of 4 or 5.
- **Concordance:** G judged 330 lines and H 334; 13 confirmed findings in total (G-01 to G-05, F-H1 to F-H8), with G-06 rejected.
