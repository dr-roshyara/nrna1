# TRIAL-8196 delta-verification plan, revision 5 (preparation only)

*Governance Engineer (nrna1-ba), 2026-12-09, under the Principal Reviewer's R5 instruction pasted by the Principal and recorded at 2026-12-09T05:16:28Z (`3ac686d79`). Immediate predecessor: **R4** (`a100a3378`), with its redacted copy; before it R3 (`f27281b1c`), R2 (`821adfe43`), R1 (`214a452f8`) and the first plan (`8e0b3eec7`). **Preparation of R5 only:** nothing has been sent, created or run.*

**This revision supersedes R4 for the purpose of authorisation.** R4 and its redacted copy, R3 and its redacted copy, R2, R1 and the first plan are not edited. Everything in R4 is kept except the corrections listed in §13, the correction log of R5. §0 is new; R4's analysis is carried as §0a, R3's as §0b, R2's as §0c and R1's as §1. The 59 matrix rows are byte-identical to R4's. **`TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md` (unredacted) is the authoritative local execution plan; its redacted copy, `TRIAL-8196-DELTA-VERIFICATION-PLAN-R5-REDACTED.md`, is for external review only and must never be used as the execution plan.**

Labels:
- **[V]** verified by the GE against a file or commit;
- **[I]** the GE's interpretation;
- **[U]** an unresolved question;
- **[R]** the GE's recommendation.

"F L…" means a line of the final `TRIAL-ENTRIES.md`.

**Baselines (immutable evidence) [V]:**

| Record | Commit |
|---|---|
| Final trial entries | `dc3360b0d` |
| V-01–V-45 | `63997aa88` |
| Verifier inventory | `4ab095ee2`, sha256 89b285aa… |
| Trial report | `df8d23f07` |
| First plan | `8e0b3eec7` |
| R1 | `214a452f8` |
| R2 | `821adfe43` |
| R3 and its redacted copy | `f27281b1c` |
| R4 (predecessor) and its redacted copy | `a100a3378` |

The plan's check confirms that all of them are unchanged.

## 0. Analysis of the reviewer's R4 assessment

**I agree, and follow it, on all five issues:**
1. **Provenance of the redacted copy [V], my error.** The R4 copy's header named R3, not R4, as the authoritative plan, and seven more places sent readers to R3's unredacted text. The cause was that my redaction script carried R3 wording forward. Reading the whole R4 copy, as instructed, also showed a second defect of mine: the script's single-quote pattern matched apostrophes, so text lying between two possessive apostrophes was replaced by the withheld marker, garbling the sentence. Both are fixed in the R5 copy, and the R5 check tests the whole copy for both.
2. **The session-log procedure [V].** The reviewer is right that checking the shared-index entry does not make the working-tree append race-free. Another session can edit or rewrite the file, or stage it, between my check and my append or index update; my post-operation comparison would detect some of that, not prevent it. I withdraw the special procedure for new commits. The uncertainty about my earlier resets stays recorded and is not resolved.
3. **Redaction check revalidation.** The R5 check was written in full and committed before R5 existed. It lists its three exemptions with their reasons, and it is not to be changed after its final run without rerunning it completely. The final run is made against the committed files, and its identities are reported.
4. **AC7 input identity.** §5a now binds the audit to the register at `dc3360b0d`: path, full sha256, line range. Any other input needs a new specification and explicit authorisation, and the verifier validates the identity first.
5. **Approval.** §5a now says outright that the approved commission for the Professor's responses is not blanket approval of the resulting entries or revisions.

**Where I disagree, or flag a conflict:**
1. **The standing session-log rule.** The Principal's standing rule is "Session log by the blob method". Following this instruction, I commit no session-log line until the Principal decides how they may be committed safely, so the two rules now conflict. I report the conflict and do not resolve it myself. The lines not committed are kept in the R5 preparation report, so nothing is lost. **The Principal decides.**
2. **The same race exists, in principle, for my other lane files** (the decision record, checks, plans). I commit those only when their pre-operation state is clean, by the execution procedure. The window between check and commit is short but not atomic: a concurrent edit would be detected by the post-operation comparison, not prevented. I state this limit (§7b) rather than claim the procedure is race-proof.


## 0a. Analysis of the reviewer's R3 assessment (carried from R4 unchanged; superseded where §0, §5a and §7b say otherwise)

**I agree, and follow it, on:**
- **Issue 1, AC7 audit completeness.** Reviewing only exceptions could let a systematic misclassification pass. §5a now requires every one of the 264 lines to be accounted for, a mutually exclusive class scheme with a precedence rule, deterministic output with a checksum, and an independent check of every mapping in both directions, not only exceptions. **The terminology point is right, and it was my error:** R3 said a revision line "authorises" an object. A revision record records or traces a change; it does not establish approval. §5a keeps traceability, substantive correctness and authority or approval apart.
- **Issue 2, the reset step.** Right, and it bears on my own past commits. R3 §7b ended with an unconditional reset of each committed path in the shared index. On a path another session had staged, that would drop the staged state. §7b now updates a shared-index entry only where it equalled the old HEAD, and resets nothing. The facts about my earlier use of the step are in §7b.
- **Issue 3, redaction validation.** The comparison set now includes the frozen book's chapters and concept register, the verifier report and the inventory. §7c states the methods, matches, treatment and limitations, and does not call the copy proof of anything.
- **Refinements:** the AC9 calculation is specified for reproduction (§5b); the search tool is checked (§7d); the package gets an independent completeness check before sending (§7a); the delta verification and the AC7 audit are two independent work packages.

**Where I qualify or disagree:**
1. **Session-log commits are a different case from execution commits.** The instruction says to stop if an intended path has unstaged changes. For the commission files, which are new, I adopt that. For the shared, append-only session log I disagree: other sessions' unstaged lines are normal there, and the blob method exists to commit only the GE's line and leave theirs untouched. §7b states a separate rule for that case: stop if the file is staged differently from HEAD; otherwise commit HEAD plus the GE's line and append only that line to the working copy.
2. **Paraphrase detection is not mechanical.** The redaction checks can find shared word runs, not close paraphrase. The paraphrase check rests on my own reading, which is not independent. §7c says so.
3. **The search-tool facts were established now,** by reading the script, because reading is preparation and the facts shape the commission. The same check is repeated at execution (§7d).


## 0b. Analysis of the reviewer's R2 assessment (carried from R3 unchanged; superseded where §0 and §5a, §7b say otherwise)

**I agree, and follow it, on:**
- **AC7, the blocking issue [V].** R2's closure rule overreached, and that was my error. It said AC7's evidence would be complete when the prefix evidence stood and the verifier met no untraced change in the 59 items, while admitting that the 106 revision lines were not audited. A check of two errata and of what the verifier happens to meet cannot establish "100% of changes after verification traceable; 0 silent changes". R3 states what the prefix evidence establishes and what it does not, keeps AC7 **open / not fully verified** after the delta, forbids the verifier to declare it satisfied, and proposes a separate exhaustive audit (§5a), not commissioned.
- **The commission package (A).** R2 promised to commit the commission "exactly as sent" but called the evidence tables attachments. R3 defines one sent file containing the commission and both attachments verbatim, a manifest with sha256 values, and a byte check before sending (§7a).
- **AC8 (B).** The verifier cannot see the GE's residual list. R3 splits the responsibility: verifier, GE, Principal (§5).
- **AC9 (C).** R3 adds a measurement procedure (§5). I choose the second option: the GE derives active time from the verifier's tool record by M7.2, as in the trial report. The verifier is not asked to estimate its own time, which it cannot observe reliably.
- **Access and independence (D):** wording kept.
- **Operational safeguards.** The session-log incident is mine; the procedure for any future commit is in §7b.

**Where I qualify or disagree:**
1. **The audit unit for AC7 should be every appended line, not only the 106 revision lines [I].** The prefix evidence shows every post-verification change lies in the 264 appended lines. A silent change would be an appended object with no revision line, which a reconciliation starting from the revision lines would not find. §5a therefore reconciles in both directions over all 264 lines. This is wider than the reviewer's wording, not narrower.
2. **On confidentiality.** The reviewer writes that the upload "appears to have crossed that handling boundary". The standing rule, as given to me, binds the GE: "Nothing from the corpus or the book goes to an outside service." Sharing by the Principal is the Principal's own decision. I record only the facts (§7c) and make no finding of a breach. I follow the rest: no further unredacted excerpts from me, and a redacted copy for the external review.
3. **The redacted copy is prepared now,** not left conditional, because the next step named by the reviewer is its own review of R3.


## 0c. Analysis of the reviewer's R1 assessment (carried from R2 unchanged; its qualification 3 on AC7 is superseded by §0, §5 and §5a)

**I agree with all four findings and follow them:**
- **R1-01 is right [V].** R1 put M-54 under AC7 but said AC7 was affected only by a future Professor response. Both cannot hold. AC7's measure in the package (`b382eb27a`, line 94) is "100% of changes after verification traceable; 0 silent changes", and it applies to the changes that already exist. R-105 corrects a cross-reference between revision lines (R-023 and R-042 pointed to R-052 for E153; it is at R-059), so it is a traceability correction and belongs under AC7 now. M-55 (R-106) also bears on AC7: it records a tag removal (RI-S0731-9) that R-030 had not listed. The AC7 row is corrected (§5).
- **R1-02 is right.** A concept tag is an assignment of an entry to a register meaning, not a directed edge with type and destination, so the relation protocol did not fit. A dedicated protocol is added (§3b).
- **R1-03 is right.** For all five new entries, comparison is relevant, and §3a requires it. The four levels of "new" are separated.
- **R1-04 is right.** The M-57 limitation is kept, stated more strongly, and repeated in the commission and the AC8 row.

**Where I qualify or disagree:**
1. **The reviewer's table answers the open questions** (new file, M-57, Opus). I carry them into R2 as the proposed baseline, but they are the reviewer's recommendations: **the Principal confirms them** when deciding on authorisation (§9).
2. **On M-59:** R1 already asked "consistent or inconsistent, with reason" and presumed nothing. I add the reviewer's explicit no-presumption rule anyway.
3. **AC7's existing evidence is not redone.** The byte-identical prefix of the initial state inside the final state was established mechanically in the trial report. The verifier is not asked to repeat it; it checks M-54 and M-55 and reports any silent change it meets. A full independent traceability audit of all 106 revision lines is not commissioned; I record that as a limit, not a closure.

## 1. Analysis of the earlier assessment (carried from R1 unchanged)

**I agree with all six findings and follow them:**
1. The commission was narrower than the inventory.
2. Relation changes need two judgements each.
3. V-02 needs separate questions and must not be forced into a category.
4. AC6 needs a closed list of inferential claims.
5. The verifier must disclose its own access.
6. R-040, R-041 and R-047 are included.

I also agree that the commission must be one complete text, and that it should be committed as an immutable record before it is sent. I already did that for the trial's earlier commissions.

**My own correction, found while building the matrix [V]:** the prior plan said "concept-tag edits on 9 entries". That repeated the Professor's closing figure without checking it.
- By the initial Concepts fields, tags were removed on **10** entries:
  - CON-0237 on RI-S0731-8, RI-S0731-9 (the erratum R-106), RI-S0733-15 and RI-S0733-16;
  - CON-0241 on RI-S0734-9;
  - CON-0064 on RI-S0734-11 and RI-S0734-12;
  - CON-0001 on RI-S0733-5;
  - CON-0086 on RI-S0734-13;
  - CON-0228 on RI-S0734-24.
- One annotation: CON-0109 on RI-S0734-4.
- **RI-S0733-4 still carries CON-0064** after the tag was removed elsewhere as unsupported. This is not a change, but it is a consistency question, so it gets a row (M-59).
- **"C1" duplicated an item:** it was the same object as revised item RI-S0734-5r1. It is counted once (M-37).

**Where I disagree, or qualify:**
1. **Transcript concern on Sonnet.** I did not describe Sonnet as strong validation: the prior plan said "some model diversity (still one family)". I adopt the reviewer's wording anyway, *limited model variation within the same model family*, because it is more exact.
2. **The instruction names the current plan as immutable and also asks for a "revised" plan.** I read the two together as: a new file, with the old one kept. If the Principal meant an in-place edit with git history as the preserved version, that is a one-line change. **The Principal decides.**
3. **One substantive check cannot be done inside the permitted files.** In M-57 (R-019), whether S0735 is the first occurrence "in index order" needs the corpus index, which is outside any reasonable delta permission list. The plan excludes that part explicitly instead of widening access (§2, exclusions).

## 2. Master verification matrix (every post-verification change) [V]

**Column key:**
- **Type:** add · repl · narrow · withdr · rev (content revision) · tag · annot · count · errat.
- **Status** is "not independently verified" for every row.
- **Incl.:** whether the row is in the proposed commission.
- **Original** names the entry in the initial file (`0788f3bc9`) that held the original object.
- **Required evidence** is a starting pointer: source lines the register itself cites for the item. The verifier reads what each revision line cites, not only this column.

| ID | Revised object (F L…) | Original object | Finding / item | Type | AC | Required evidence | Method | Incl. |
|---|---|---|---|---|---|---|---|---|
| M-01 | RI-S0731-18 (L1865) | none; RI-S0731-5 | I-S0731-20 | add | AC3, AC4 | S0731 L115–133 | adequacy vs item; SF; label; comparison (§3a) | yes |
| M-02 | RI-S0731-19 (L1876) | none; E017 | I-S0731-22 | add | AC3, AC4 | S0731 L124, L180, L192 | adequacy; SF; label; comparison (§3a) | yes |
| M-03 | RI-S0731-20 (L1887) | none | I-S0731-23 | add | AC3, AC4 | S0731 L53–71 | adequacy; SF; label; comparison (§3a) | yes |
| M-04 | RI-S0733-39 (L1918) | none | I-S0733-38; V-02 | add | AC3, AC4 | S0733 L381, L1596–1606, L1626–1636 | adequacy; SF; label; comparison (§3a) | yes |
| M-05 | RI-S0733-40 (L1928) | none | I-S0733-43; V-02 | add | AC3, AC4 | S0733 L1675–1689, L1933 | adequacy; SF; label; comparison (§3a) | yes |
| M-06 | E151 (L2037) | none | I-S0734-27; V-32 | add (edge) | AC3, AC4 | S0733 L869–911; S0734 L1077–1125 | relation protocol (§3) | yes |
| M-07 | E152 (L2041) | none | I-S0735-15; V-32 | add (edge) | AC3, AC4 | S0731 L424–435; S0735 L63–75 | relation protocol | yes |
| M-08 | E153 (L2045) | none | V-23; V-32 | add (edge) | AC4 | frozen §8.195 C1; S0731 L14, L32, L426 | relation protocol | yes |
| M-09 | E154 (L1903) | E095 kept | I-S0734-33 | add (edge) | AC4 | S0733 L1241; S0734 L595 | relation protocol | yes |
| M-10 | E155 (L1869) | none | with M-01 | add (edge) | AC4 | S0731 L118, L124 | relation protocol | yes |
| M-11 | E156 (L1880) | none | with M-02 | add (edge) | AC4 | S0731 L124, L192 | relation protocol | yes |
| M-12 | E157 (L1892) | none | with M-03 | add (edge) | AC4 | S0731 L71; S0733 L40, L915–953 | relation protocol | yes |
| M-13 | E158 (L1893) | none | with M-03 | add (edge) | AC4 | S0731 L71; S0735 L63–75 | relation protocol | yes |
| M-14 | E159 (L1922) | none | with M-04 | add (edge) | AC4 | S0733 L381, L383, L1598 | relation protocol | yes |
| M-15 | E160 (L1933) | none | with M-05 | add (edge) | AC4 | S0733 L1686, L1933 | relation protocol | yes |
| M-16 | E161 (L1934) | none | with M-05 | add (edge) | AC4 | frozen target as cited at F L1934; S0733 L1686 | relation protocol | yes |
| M-17 | E062r2 (L1980) | none | V-17 | add (edge) | AC4 | CON-0156 register row; S0733 L1058–1092 | relation protocol | yes |
| M-18 | E026r1 (L2002) | E026, RI-S0731-14 | V-22; R-040 | repl | AC4 | frozen §8.193 L20, L37, L43; S0731 L323–350 | relation protocol, both edges | yes |
| M-19 | E047r1 (L2012) | E047, RI-S0733-13 | V-25 | repl | AC4 | CON-0217 row; S0733 L576–626 | relation protocol, both | yes |
| M-20 | E055r1 (L1984) | E055, RI-S0733-20 | V-18 | repl | AC4, AC6 | frozen §8.195 C2 (L47) | relation protocol, both; the quoted [Ded] | yes |
| M-21 | E062r1 (L1979) | E062, RI-S0733-26 | V-17 | repl | AC4 | frozen §8.190 C3 (L50); CON-0156 row | relation protocol, both | yes |
| M-22 | E076r1 (L2016) | E076, RI-S0733-38 | V-26 | repl | AC4 | frozen §8.190 C4, §1.1; S0733 L1693–1701 | relation protocol, both | yes |
| M-23 | E091r1 (L1992) | E091 §2.4 part, RI-S0734-9 | V-19 | repl | AC4 | frozen §2.4; S0734 L449–501 | relation protocol, both | yes |
| M-24 | E092r1 (L2020) | E092, RI-S0734-10 | V-27 | repl | AC4 | frozen §8.192 C1; S0734 L537–551 | relation protocol, both | yes |
| M-25 | E094r1 (L1988) | E094, RI-S0734-11 | V-18 | repl | AC4 | frozen §8.195 C2 | relation protocol, both | yes |
| M-26 | E119r1 (L2025) | E119, RI-S0734-27 | V-29 | repl (reason) | AC4 | S0733 L98, L1279–1317; S0734 L1215–1311 | relation protocol, both | yes |
| M-27 | E124r1 (L2006) | E124, RI-S0735-1 | V-22; R-041 | repl | AC4 | frozen §8.193 L20, L37, L43; S0735 L1–15, L212 | relation protocol, both | yes |
| M-28 | E014r1 (R-031, L1975) | E014, RI-S0731-8 | V-16 | narrow | AC4 | frozen §8.189 C4; CON-0237 row | narrowing justified? | yes |
| M-29 | E049r1 (R-032, L1976) | E049, RI-S0733-15 | V-16 | narrow | AC4 | frozen §8.189 C4; CON-0237 row | narrowing justified? | yes |
| M-30 | E091, CON-0241 part removed (R-037, L1994) | E091, RI-S0734-9 | V-19 | narrow | AC4 | CON-0241 row | narrowing justified? | yes |
| M-31 | E050 withdrawn (E050r1, L1973) | E050, RI-S0733-16 | V-15 | withdr | AC4 | CON-0237 row; S0733 L737–779; frozen §8.189 C4, §9.18 L67 | was a genuine relation lost? | yes |
| M-32 | E096 withdrawn (R-038, L1995) | E096, RI-S0734-12 | V-20 | withdr | AC4 | CON-0064 row; S0734 L595–646 | was a genuine relation lost? | yes |
| M-33 | E145 withdrawn (E145r1, L1998) | E145, RI-S0735-12 | V-21 | withdr | AC4 | frozen §8.153 L82, §8.135 L9; S0735 L641–657 | was a genuine relation lost? | yes |
| M-34 | RI-S0731-2r1 (L1951) | RI-S0731-2 own words, assessment | V-08 | rev | AC5 | S0731 L14, L32, L426 | SF; fixes the finding; no new error | yes |
| M-35 | RI-S0731-3r1 (L1955) | RI-S0731-3 assessment | V-09 | rev | AC5 | S0731 L53–71, L191, L408, L443 | SF; fixes the finding | yes |
| M-36 | RI-S0733-3r1 (L2056) | RI-S0733-3 assessment sentence | V-35 | rev | AC6 | S0733 L94–110 | LOG on the [Ded, under that premise] | yes |
| M-37 | RI-S0734-5r1 (L1960) (was "C1") | RI-S0734-5 quotation | V-11 | rev | AC5 | S0734 L296 | quotation exact | yes |
| M-38 | RI-S0734-9r1 (L1964) | RI-S0734-9 claim | V-12 | rev | AC5 | S0734 L449–501 | SF | yes |
| M-39 | RI-S0734-20r1 (L2052) | RI-S0734-20 assessment | V-34 | rev | AC6 | S0734 L933–972 | LOG | yes |
| M-40 | RI-S0734-28r1 (L2060) | RI-S0734-28 assessment | V-36 | rev | AC6 | S0734 L1315–1323 | LOG | yes |
| M-41 | B1r1 (L1914) | S0733 part map B1 (F L377) | V-02 | rev (part map) | AC2 | S0733 L1513–1965, whole | boundary and rationale | yes |
| M-42 | CON-0237 off RI-S0731-8 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-43 | CON-0237 off RI-S0731-9 (R-106) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-44 | CON-0237 off RI-S0733-15 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-45 | CON-0237 off RI-S0733-16 (R-030) | Concepts field | V-15 | tag | AC4 | CON-0237 row | concept-tag protocol (§3b) | yes |
| M-46 | CON-0241 off RI-S0734-9 (R-037) | Concepts field | V-19 | tag | AC4 | CON-0241 row | concept-tag protocol (§3b) | yes |
| M-47 | CON-0064 off RI-S0734-11 (R-038) | Concepts field | V-20 | tag | AC4 | CON-0064 row | concept-tag protocol (§3b) | yes |
| M-48 | CON-0064 off RI-S0734-12 (R-038) | Concepts field | V-20 | tag | AC4 | CON-0064 row | concept-tag protocol (§3b) | yes |
| M-49 | CON-0001 off RI-S0733-5 (R-053) | Concepts field | V-31 | tag | AC4 | CON-0001 row | concept-tag protocol (§3b) | yes |
| M-50 | CON-0086 off RI-S0734-13 (R-054) | Concepts field | V-31 | tag | AC4 | CON-0086 row | concept-tag protocol (§3b) | yes |
| M-51 | CON-0228 off RI-S0734-24 (R-055) | Concepts field | V-31 | tag | AC4 | CON-0228 row | concept-tag protocol (§3b) | yes |
| M-52 | CON-0109 annotated on RI-S0734-4 (R-056) | Concepts field | V-31 | annot | AC4 | CON-0109, CON-0165 rows | concept-tag protocol (§3b) | yes |
| M-53 | R-016, count to five (L1939) | F L352, F L948 | V-02 | count | AC5 | §4 bundle | V-02 questions 1–6 | yes |
| M-54 | R-105 erratum (L2112) | R-023, R-042 pointers | — | errat | AC7 | F L1949, L2008, L2043, R-059 (F L2043 context) | pointer correct; traceability: the corrected pointer resolves to the line that records E153 | yes |
| M-55 | R-106 erratum (L2113) | R-030 | V-15 | errat | AC4, AC7 | with M-43; R-030 (F L1971) | completes R-030 correctly; the RI-S0731-9 removal is now traceable | yes |
| M-56 | R-025, note withdrawn in RI-S0733-11 (L1957) | RI-S0733-11 assessment note | V-10 | rev (withdrawal of a note) | AC5 | S0733 L548–572 | withdrawal justified | yes |
| M-57 | R-019, premise stated (L1942) | S0735 lineage remark | V-04 | rev | AC8 | S0735 record | premise accurately stated; index-order fact excluded (§2) | yes, **in part** (see exclusions) |
| M-58 | F-T1 line (a) now cites RI-S0731-20 (R-003) | F-T1 (F L1778) | I-S0731-23 | rev (fork) | AC3, AC4 | with M-03 | citation consistent with the entry | yes |
| M-59 | RI-S0733-4 still tagged CON-0064 (not a change) | Concepts field | consistency with M-47/M-48 | — | AC4 | CON-0064 row; RI-S0733-4 | concept-tag protocol (§3b); no presumption of inconsistency | yes |

**Totals [V]:**
- 5 new entries;
- 12 new edges;
- 10 replacements;
- 3 narrowings (the 2 recorded, plus E091's CON-0241 part, which the prior plan grouped with B3);
- 3 withdrawals;
- 9 content revisions (the 8 recorded, plus the R-025 note);
- 10 tag removals and 1 annotation;
- 1 count change;
- 2 errata;
- 1 fork citation;
- 1 consistency question.

That is **59 rows**.

**Explicit exclusions:**
- **M-57, in part.** The fact "first occurrence in index order" is excluded.
  - Reason: it needs the corpus index, which is not on the permitted list, and widening access for one remark is disproportionate.
  - Criteria: it affects no criterion except AC8, under which it stays listed as unresolved.
  - Evidence: R-019 itself marks it "unresolved, until checked against the index".
  - Who accepts the exclusion: **the Principal decides** (the reviewer recommends acceptance with the limitation retained).
  - **Retained limitation:** the corpus index is outside the permitted files, and no wider access is authorised for this single check. The verifier may check whether R-019 accurately states the premise found in S0735; it must not claim to have independently established the index-order fact. That fact remains unresolved, AC8 reports it as unresolved, and the delta verification does not close it.
- **Nothing else is excluded.**

## 3. Protocol for relation edges (M-06 to M-33)

Every relation item receives **two judgements**:
1. Is the new or revised object supported by the source (SF) and by the frozen copy (CMP)?
2. Did the change keep the right type, direction, scope, qualification and destination?

**By change type:**
- **Replacement:** assess both the removed and the replacing edge.
- **Narrowing:** is the narrower scope justified?
- **Withdrawal:** was a genuine relation lost, not merely "was it deleted"?

Tag changes are not edges; they follow §3b.

**On every relation item**, the reviewer instruction's Step 2 check applies:
- a settled home missed or its qualification dropped;
- a home misapplied or a source narrowed.

**"A search miss is not absence":** a search that finds nothing is reported as such, never as evidence that no relation exists.

## 3a. Comparison scope for M-01 to M-05 (the five new entries)

Each new entry is checked for adequacy against its inventory item, source fidelity, its classification and label, and whether it represents the source's argument or meaning. **Comparison is relevant to all five** [I], so it is required:

| Row and entry | Frozen book | Existing register claims | Recorded alternatives or contradictions |
|---|---|---|---|
| M-01: RI-S0731-18 (ideal state = the Knower, against the Knower's perspective) | required: a settled home on the Knower and the ideal state, missed or its qualification dropped | required: RI-S0731-5 and E155 | required: fork F-T1 |
| M-02: RI-S0731-19 (Ω equated with the Knower's perspective) | required, as for M-01 | required: RI-S0731-5, E156, E017 | required: F-T1 |
| M-03: RI-S0731-20 (system = Knower) | required, as for M-01 | required: RI-S0733-22, RI-S0735-2, E157, E158 | required: F-T1 line (a) (M-58) |
| M-04: RI-S0733-39 (Fact and Reason "Newly defined") | required: settled definitions of fact and reason | required: RI-S0733-8, E159 | required: any recorded on RI-S0733-8 |
| M-05: RI-S0733-40 (Truth = correspondence with reality) | required: E161's target, §8.195 C3, and any other settled home on truth | required: RI-S0733-31, E160 | required: any recorded on RI-S0733-31 |

The frozen-book comparison uses `book_search.py` on the frozen copy and the Step 2 home check; a search miss is reported as a miss, not as absence.

**Four levels of "new", kept apart:**
- **new to this trial register:** true of all five by construction (they were absent from the initial state); **this alone is not a contribution**;
- **new relative to the frozen book:** checkable, within the frozen copy and the search's limits;
- **new relative to the examined source set:** checkable against S0731, S0733–S0736 only;
- **potentially novel beyond the KnowledgeOS corpus:** not checkable here. The verifier must not claim it, and must not claim universal or academic originality from this limited delta check.

## 3b. Concept-tag protocol (M-42 to M-52, M-59)

A concept tag assigns an entry to a meaning in the concept register (`BOOK-FROZEN-B/06-theory/CONCEPT-REGISTER.tsv`). For each affected entry the verifier establishes:
1. what the concept-register row means;
2. whether the source claim or the register entry actually expresses that concept;
3. whether the removal (or, for M-52, the annotation) is justified;
4. whether the entry's remaining concept assignments are semantically consistent;
5. whether the register definition and the entry's meaning support the final assignment.

**M-59 specifically:** is RI-S0733-4 keeping CON-0064 consistent with its removal from RI-S0734-11 and RI-S0734-12? Assess each entry's meaning and context independently. **Do not presume inconsistency merely because the tag was removed elsewhere.**

**Outcomes for tag items:** supported assignment · unsupported assignment · justified removal · unjustified removal · inconsistent application · inconclusive evidence.

Every tag row (M-42–M-52, M-59) stays in the matrix.

## 4. V-02 evidence bundle [V] (unchanged in substance from the prior plan §3)

| Element | Exact text and location |
|---|---|
| Source record of S0733 (F L352) | "It differs from Part A in three places (RI-S0733-37, RI-S0733-38)." |
| RI-S0733-37 claim (F L948) | "Part B departs from Part A twice: (i) its revised knowledge … (L1716–1721), and its insight at L1622 … (ii) it presents the Knower lens as a third lens … (L1880–1881, L1911–1917) …" |
| RI-S0733-38 claim (F L964) | "Knowledge ≠ Action: … Action requires **decision** and **will**" (L1693–1701); "Part B only; 'will' is not in Part A" |
| Original part-map row B1 (F L377) | "RI-S0733-37, -38 for its departures; otherwise **no claim** …" |
| V-02 (`VERIFIER-REPORT.md` L226–232) | "… The register is inconsistent with itself." · "Classification: confirmed source-fidelity error in the rationale and the count." |
| R-012 (F L1912) | rationale accepted; B1r1 |
| R-016 (F L1939) | "I disagree that the two are inconsistent. … RI-S0733-37's 'twice' covers its own (i) and (ii), and RI-S0733-38 is the third. … with RI-S0733-39 and RI-S0733-40, Part B departs in five places." · "disagreement open on the inconsistency (both positions kept); count corrected to five." |
| Source passages | S0733 L1513 separator. Part B departures: L1598 and L1628 (Fact and Reason "Newly defined"); L1622 and L1716–1721 (knowledge); L1664–1669 (short definitions); L1686 (Truth); L1693–1701 ("will"); L1854, L1880–1881 and L1911–1917 (the Knower lens). Part A comparators: L381, L921–953, L1227, L1365–1367. |
| Counting rule | [V] none in the schema extract (D1, D2), the package or the commissions |

**[U] The six questions** (the reviewer's, adopted):
1. What does L352 mean in its local context?
2. What does RI-S0733-37's "twice" mean in its local context?
3. Is there a genuine inconsistency, or can both be correct under a defensible counting reading?
4. Is there an identifiable counting rule in the governing schema or commission?
5. Does R-016's count to five resolve the substantive issue?
6. Does an ambiguity remain because L352 and L948 stand under append-only?

**Classification:**
- The categories are: confirmed source-fidelity error · confirmed comparison error · difference of interpretation · insufficient evidence to decide · unresolved disagreement · *none of these fits*, with explicit reasons.
- Both positions are tested.
- **The Principal decides** what the result means for AC5.

## 5. AC1–AC9 evidence coverage

| AC | Affected by the delta? | Rows | Evidence that would close it | Who decides |
|---|---|---|---|---|
| AC1 | no | — | unchanged: attestations and access audit | — |
| AC2 | yes | M-41 | B1r1's boundary and rationale supported against S0733 L1513–1965 | Principal |
| AC3 | yes | M-01–M-07, M-58 | each of the seven items adequately represented, one outcome each | Principal |
| AC4 | yes | M-06–M-33, M-42–M-52, M-55, M-58, M-59; R-040, R-041, R-047 | both judgements on every relation item; withdrawals tested for loss. [U] The GE's §8.196 comparison stays unverified: the verifier does not read §8.196 | Principal |
| AC5 | yes | M-34, M-35, M-37, M-38, M-53, M-56; the V-02 bundle | each content correction supported; V-02's six answers and classification | **The Principal decides** whether AC5 is satisfied |
| AC6 | yes | M-20, M-36, M-39, M-40, and any inferential claim the verifier identifies in M-01–M-59 | premise-to-conclusion analysis, with a step table where multi-step; descriptive statements excluded | Principal |
| AC7 | yes, now; **open / not fully verified** after this delta verification | M-54, M-55 | **What the existing evidence establishes [V]:** the initial state (`0788f3bc9`, 1,853 lines) is a byte-identical prefix of the final state (`dc3360b0d`, 2,117 lines): 264 lines added, 0 deleted. So no initial entry, edge or field was rewritten or deleted in place, and every post-verification change lies in F L1854–L2117. **What it does not establish:** that every appended object is authorised by a revision line; that every change a revision line states is actually recorded; that the pointers between them are right; that the round's closing count is right. **The delta verifier** checks M-54 and M-55 and reports any traceability issue it meets within its commissioned items; it must not declare AC7 satisfied. **Closure:** only by the separate exhaustive audit of §5a, completed and accepted; otherwise AC7 stays open. A future Professor response would need a new prefix check against `dc3360b0d`. | The Principal decides AC7 |
| AC8 | yes, as a listing | M-57 (excluded part) | **The verifier** checks only whether R-019 accurately states the premise found in S0735. It does not establish the index-order fact, is not given the GE's post-run evidence file, and does not assess AC8 as a whole. **The GE** prepares the residual-items listing in its post-run evidence file: every residual route of the package's §10, every open disposition, every item the verifier reports as unchecked, AC7's open status, and the M-57 fact, listed as: the index-order fact remains unresolved. **The Principal** assesses that listing; the Principal decides AC8. No wider verifier access is granted. | Principal |
| AC9 | yes, as a report | — | **Measurement (GE):** from the verifier's tool record (the subagent transcript's event timestamps), by M7.2: consecutive events 300 s or less apart count as active; reported under M7.11 category 3, conceptual verification. Elapsed session duration is reported separately; active time is not inferred from elapsed duration. The verifier is not asked to estimate its time. The method is the trial report's; the full calculation specification is §5b. **Limitation:** timestamps mark messages and tool calls only, so reasoning inside a gap over 300 s is not counted and an idle gap of 300 s or less is; this limitation is stated with the figure. The GE's own active time is reported the same way. Not a pass condition. | — |

## 5a. Proposed separate exhaustive AC7 audit (NOT COMMISSIONED; a separate work package; needs the Principal's explicit authorisation)

**Two independent work packages.** This audit and the 59-item delta verification do not wait for each other. The delta verification cannot close AC7.

**Scope:** all 264 lines of the final register, F L1854–L2117. The prefix evidence confines every post-verification change to them.

**Input identity (immutable):**

| Element | Value |
|---|---|
| Commit | `dc3360b0d` |
| Repository path | `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md` |
| sha256 of the file at that commit | `a8764bf8a084a08eab6d0e000205e0ec58751032a876ab5cefbc57e7e41ef882` |
| Total lines | 2,117 |
| Audited range | F L1854–L2117 (264 lines) |

Any different input commit or checksum requires a new audit specification and explicit authorisation. The audit script and the verifier both read the file from that commit (`git show dc3360b0d:<path>`), not from the working tree. The verifier validates the input identity (commit, path, sha256, line count, range) before it checks the classification and reconciliation.

**Three questions, kept apart:**
- **traceability:** is every change recorded, and every record matched to its change? This audit.
- **substantive correctness:** is the change right? The delta verification's 59 items; not repeated here.
- **authority or approval:** was the change approved? Neither package establishes it. A revision record records or traces a change; its presence does not establish the Principal's approval. The only approval evidence is the Principal-approved commission for the Professor's responses (`40b343b1e`), cited, not audited. That commission approved the Professor's task of responding; it is not blanket approval of every resulting entry or revision.

**1. Exhaustive classification (GE, mechanical).** A script, committed before it runs, assigns every line in the range to exactly one class:

| Class | Lines |
|---|---|
| CNT | the round's closing count line |
| REV | a revision record (a line opening `- **R-nnn`) and its continuation lines |
| SUP | a supersession or revision block of an entry or part map (`…r1`, `B1r1`) and its lines |
| ENT | a new entry block (its heading and field lines) |
| EDG | a new or superseding edge line outside an ENT or SUP block |
| STR | structural or explanatory material: headings, separators, blank lines, notes not part of an object |
| OTH | anything else; every OTH line is listed individually |

The classes are **mutually exclusive**. A line matching more than one pattern takes the first class in the order CNT, REV, SUP, ENT, EDG, STR, OTH. An edge written inside an entry's Relations field is an ENT line; it is also listed as an edge *object* in step 2. That overlap between a line's class and the object list is defined here and is not a double classification.

**Outputs:**
- the total line count, which must be 264;
- the count in each class;
- the exact line numbers in each class;
- the unclassified lines and the multiply classified lines, both of which must be empty, or the run fails;
- the output in a deterministic form (sorted, no timestamps), with its checksum (sha256) and the script's sha256.

No line may disappear from the accounting.

**2. Object list.** Every substantive object in the classified lines, with its ID and line span: each new entry, edge, supersession and revision record.

**3. Reconciliation in both directions.**
- (a) Every substantive object → the revision record or records that document its introduction or change.
- (b) Every revision record → the object or objects it documents.
- Where the revision record is itself the record of the change (a tag removal, a withdrawal with no replacement edge, a count change), it is marked SELF, with the reason.
- Every one-to-many and many-to-one mapping is listed and justified; for example R-003 documents RI-S0731-20, E157 and E158.
- Unresolved mappings are listed.

**4. Pointers.** Every cross-reference between revision records, and between revision records and objects, resolves to the line it names (the R-105 kind of error).

**5. Count.** The round's closing line is compared with the table.

**6. Independent verification** by a fresh read-only verifier under its own commission, separate from the 59-item commission. Its review covers the whole range, **not only exceptions**. It:
- validates the input identity first, and stops if it differs;
- establishes that all 264 lines are accounted for, re-counting from the register rather than from the script's output;
- assesses the class scheme and its application to every line;
- validates every mapping in both directions;
- inspects all unmapped, ambiguous and multiply mapped items;
- checks every pointer and the closing count;
- reports every omission, misleading record and unresolved mapping.

There is no silent sampling: if the volume prevents a full check, the verifier names the lines not checked, and AC7 stays open. It does not repeat the content checks of the 59-item commission.

**AC7 outcome:**
- AC7 stays open after the delta verification.
- It can be considered for closure only after this audit is completed, independently verified and accepted by the Principal.
- No result is predeclared.

**[R]** If the Principal approves the package, its commission is prepared as a separate plan.

## 5b. AC9 calculation specification (GE; reproducible)

**Input:** the verifier subagent's transcript (JSONL), using each record's `timestamp` field (ISO 8601, UTC).

**Calculation:**
1. **Events:** every record with a parseable timestamp. A record with a missing or malformed timestamp is excluded and counted; the count is reported.
2. **Order:** events are sorted ascending, and identical timestamps are kept. Several concurrent tool calls give several events. Events are points, not intervals, so overlapping intervals cannot arise and nothing is double-counted: time is summed over the gaps between consecutive sorted events, each gap once.
3. **Boundaries:** the first event is the first record of the verifier session (the commission prompt); the last event is its last record (the final reply).
4. **Gaps:** a gap of 300 s or less counts as active. A gap of exactly 300 s counts as active. A longer gap is idle and excluded entirely: there is no partial credit.
5. **Figures:** active time is the sum of active gaps; elapsed time is last minus first; idle time is elapsed minus active.

**Reported, so another reviewer can reproduce the figure:**
- the first and last event timestamps;
- the number of events and of excluded records;
- the number and total of active gaps and of idle gaps;
- active, elapsed and idle time;
- the script's sha256 and the transcript file's sha256.

The figure is reported under M7.11 category 3, conceptual verification. The trial report used the same 300-second rule.

**Limitation:** events mark messages and tool calls only. Reasoning between recorded events is not measured separately, a gap over 300 s is not counted even if work happened in it, and an idle gap of 300 s or less is counted.

## 6. Reviewer-instruction impact assessment (carried from the prior plan §4, unchanged) [V], [I]

**Facts [V]:**
- The agent definition binds, in this order: the commission; `03-methodology/REVIEWER-INSTRUCTIONS.md`; a REVIEWER-NOTE.
- The Stage 1 commission (`caf1fbc67`) permitted only the five sources, and the package's Stage 2 list omitted the instructions file. The verifier said so and did not open it. No compliance is claimed for either stage.

**Possible effect [I]:**
- **Stage 1:** small. The commission set the categories. "Invariants" and "knowledge carried by a table or count" were not asked, and the ~10–15-line ranked format was not used.
- **Stage 2:** material. The check for "a settled home missed or its qualification dropped" was not applied, and that is the class of loss later found against §8.196. Proof-step tables were not produced.
- Homonym reporting and "search miss is not absence" were applied anyway.

**For the delta:** the file is read in full. The commission governs where the two differ. The Step 2 home check, the search-miss rule and the proof-depth rule are stated explicitly (§7). The file holds no §8.196 content.

## 7. Proposed verifier commission (NOT SENT; requires the Principal's separate authorisation)

**Before sending, if authorised, the GE will:**
1. report the working-tree and index state and follow §7b;
2. create the empty working directory `/tmp/claude-1891886374/delta-verifier-8196/`;
3. build and commit the commission package of §7a, through §7b's private index;
4. check that the text to be sent has the committed file's sha256;
5. send exactly that text to a fresh `kos-lane-reviewer` session, and nothing else.

**Model:** Opus, proposed (the agent definition's default; the reviewer recommends it; the Principal confirms). Sonnet would be only **limited model variation within the same model family**, not independent validation; neither choice is independent model-family validation.

**After the run, the GE will:**
- write the report unchanged to `06-theory/manuscript/review/TRIAL-8196/DELTA-VERIFIER-REPORT.md`;
- record its sha256;
- audit the tool record.

> **TRIAL-8196 delta verification: commission**
>
> You are an independent verifier. You did not write the work you check and took no part in TRIAL-8196. This is a **delta verification**: check only the 59 items listed below and the three disagreement checks. Do not repeat the trial, re-read the sources for new claims, or review any other part of the book.
>
> **Read first, in full:** `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`. Where it differs from this commission, **this commission's checks and outcome scale govern**. From it, three rules apply to every relation item:
> - its Step 2 check, "an existing settled home missed or its qualification dropped; home misapplied or source narrowed";
> - "never treat a search miss as absence";
> - proof checking at the depth the claim needs.
>
> **Permitted files.** Let L = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018`, and S = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory`. You may open only:
> - S0731 `S/20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md`;
> - S0733 `S/20260826-122156_most-important-discovery-of-the-round.md`;
> - S0734 `S/20260826-122435_remaining-undefined-things-in-the-model.md`;
> - S0735 `S/20260826-123719_cleaner-formulation-for-knowledgeos.md`;
> - S0736 `S/20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md`;
> - `L/06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md` (state `dc3360b0d`);
> - `L/06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md` (`63997aa88`);
> - `L/06-theory/manuscript/review/TRIAL-8196/INVENTORY.md` (`4ab095ee2`), only for items I-S0731-20, -22, -23, I-S0733-38, -43, I-S0734-27, -33, I-S0735-15;
> - `L/06-theory/manuscript/review/TRIAL-8196/SCHEMA-D1-D2.md`;
> - `L/06-theory/manuscript/review/TRIAL-8196/BOOK-FROZEN-B/` (base `6a8a08ff6`), including `06-theory/CONCEPT-REGISTER.tsv` and the tool `tmp/tools/book_search.py`;
> - the instructions file above.
>
> Open nothing else: not the live book, the trial report, any plan, record, log or `00-access` file, any other corpus file, or git history. Write scratch files only in `/tmp/claude-1891886374/delta-verifier-8196/`. You are read-only: change nothing in the repository.
>
> **Search tool.** Run it only as `python3 -I L/06-theory/manuscript/review/TRIAL-8196/BOOK-FROZEN-B/tmp/tools/book_search.py <terms>`, never the lane's live `L/tmp/tools/book_search.py`, which reads the live book. Disclose every exact command and its search terms. If any command reads a path outside the permitted list, stop and disclose it.
>
> **Do not:** settle disagreements for the Principal; write theory; reconcile differences; set out to find an error or to defend the Professor. Test both positions.
>
> **Items.** Line numbers are of `TRIAL-ENTRIES.md`. For each item, the type tells you the check:
> - **add:** adequacy against its inventory item, SF, classification and label, and the comparison scope below;
> - **add (edge), repl, narrow, withdr:** the relation protocol below;
> - **rev:** SF; does it fix its finding; does it introduce a new error;
> - **tag or annot:** the concept-tag protocol below;
> - **count:** the V-02 questions;
> - **errat:** is the pointer or completion correct, and is the corrected change now traceable (AC7).
>
> M-01 RI-S0731-18 (L1865) add, I-S0731-20 · M-02 RI-S0731-19 (L1876) add, I-S0731-22 · M-03 RI-S0731-20 (L1887) add, I-S0731-23 · M-04 RI-S0733-39 (L1918) add, I-S0733-38 · M-05 RI-S0733-40 (L1928) add, I-S0733-43 · M-06 E151 (L2037) add (edge), I-S0734-27 · M-07 E152 (L2041) add (edge), I-S0735-15 · M-08 E153 (L2045) add (edge) · M-09 E154 (L1903) add (edge), I-S0734-33 · M-10 E155 (L1869) · M-11 E156 (L1880) · M-12 E157 (L1892) · M-13 E158 (L1893) · M-14 E159 (L1922) · M-15 E160 (L1933) · M-16 E161 (L1934) · M-17 E062r2 (L1980) (M-10–M-17 add (edge)) · M-18 E026r1 (L2002) repl · M-19 E047r1 (L2012) repl · M-20 E055r1 (L1984) repl, with its quoted [Ded] · M-21 E062r1 (L1979) repl · M-22 E076r1 (L2016) repl · M-23 E091r1 (L1992) repl · M-24 E092r1 (L2020) repl · M-25 E094r1 (L1988) repl · M-26 E119r1 (L2025) repl · M-27 E124r1 (L2006) repl · M-28 E014r1 (L1975) narrow · M-29 E049r1 (L1976) narrow · M-30 E091's CON-0241 part removed (L1994) narrow · M-31 E050 withdrawn (L1973) · M-32 E096 withdrawn (L1995) · M-33 E145 withdrawn (L1998) · M-34 RI-S0731-2r1 (L1951) rev · M-35 RI-S0731-3r1 (L1955) rev · M-36 RI-S0733-3r1 (L2056) rev, LOG · M-37 RI-S0734-5r1 (L1960) rev, quotation exact · M-38 RI-S0734-9r1 (L1964) rev · M-39 RI-S0734-20r1 (L2052) rev, LOG · M-40 RI-S0734-28r1 (L2060) rev, LOG · M-41 B1r1 (L1914) rev, the S0733 part map: boundary and rationale against S0733 L1513–1965 read whole · M-42–M-45 CON-0237 removed from RI-S0731-8, RI-S0731-9, RI-S0733-15, RI-S0733-16 (tag) · M-46 CON-0241 removed from RI-S0734-9 (tag) · M-47, M-48 CON-0064 removed from RI-S0734-11, RI-S0734-12 (tag) · M-49 CON-0001 removed from RI-S0733-5 (tag) · M-50 CON-0086 removed from RI-S0734-13 (tag) · M-51 CON-0228 removed from RI-S0734-24 (tag) · M-52 CON-0109 annotated on RI-S0734-4 (annot) · M-53 R-016, count to five (L1939) (count) · M-54 R-105 (L2112) errat · M-55 R-106 (L2113) errat · M-56 R-025, note withdrawn in RI-S0733-11 (L1957) rev · M-57 R-019 (L1942) rev, **only whether the premise found in S0735 is accurately stated**; the index-order fact is out of scope: you have no access to the corpus index, you must not claim to have independently established that fact, and it remains unresolved · M-58 F-T1 line (a) citing RI-S0731-20 rev · M-59 RI-S0733-4 still tagged CON-0064 (not a change): the concept-tag protocol; assess its meaning independently and do not presume inconsistency because the tag was removed elsewhere.
>
> **Comparison scope for M-01–M-05.** For each new entry, compare with (a) the frozen book: is there a settled home it misses or whose qualification it drops; (b) the register's existing claims named in its row of the plan's §3a table (attached); (c) recorded alternatives, contradictions and the fork F-T1 where named. Keep apart: new to this trial register (true of all five, and not by itself a contribution) · new relative to the frozen book · new relative to the examined source set · potentially novel beyond the KnowledgeOS corpus (not checkable here: do not claim it, and claim no universal or academic originality).
>
> **Concept-tag protocol (M-42–M-52, M-59).** For each entry establish: 1 what the concept-register row means; 2 whether the claim or entry expresses that concept; 3 whether the removal or annotation is justified; 4 whether the remaining assignments are semantically consistent; 5 whether the register definition and the entry's meaning support the final assignment. For M-59, judge RI-S0733-4 on its own meaning; do not presume inconsistency. The result for a tag item is one of: supported assignment · unsupported assignment · justified removal · unjustified removal · inconsistent application · inconclusive evidence.
>
> **Relation protocol (edges only).** Give two judgements for each relation item:
> 1. Is the new or revised object supported by the source (SF) and by the frozen copy (CMP)?
> 2. Did the change keep the right type, direction, scope, qualification and destination?
>
> By change type:
> - **Replacement:** assess both the removed and the new edge.
> - **Narrowing:** is the narrower scope justified?
> - **Withdrawal:** was a genuine relation lost?
>
> Apply the Step 2 home check to each.
>
> **V-02.** Use the evidence bundle at the end of this commission. Answer separately:
> 1. What does L352 mean in its local context?
> 2. What does RI-S0733-37's "twice" (L948) mean in its local context?
> 3. Is there a genuine inconsistency, or can both be correct under a defensible counting reading?
> 4. Is there an identifiable counting rule in the schema or the commissions?
> 5. Does R-016's count to five resolve the substantive issue?
> 6. Does an ambiguity remain because L352 and L948 stand under append-only?
>
> Then classify the matter as one of: confirmed source-fidelity error · confirmed comparison error · difference of interpretation · insufficient evidence to decide · unresolved disagreement · or say that none of these fits, with your reasons. State the counting reading you use. Do not choose the nearest category without saying why.
>
> **Deductions (AC6).** In M-01–M-59, identify every genuinely inferential claim that was introduced or materially changed; M-20, M-36, M-39 and M-40 at least. Distinguish it from:
> - a direct source statement;
> - an interpretation;
> - a comparison;
> - a relation label;
> - a recommendation.
>
> For each deduction give a premise-to-conclusion analysis, with a step table where it has several steps. Do not turn descriptive statements into proof exercises.
>
> **The three disagreement checks, each a separate finding and narrowly scoped:**
> - **R-040:** frozen §8.193, lines 20, 37 and 43. Is S0720's witness in §8.193 Ω only, or also a Knower-witness of the knowledge state?
> - **R-041:** the same lines, for E124r1.
> - **R-047:** frozen `08.155` line 1. Does the heading line contain "three things in D"?
>
> Read only those lines and what is needed to understand them.
>
> **Outcomes and findings.** For each check, state its object, evidence, scope, result and limitations. Tag items use the tag outcomes above; any other result is one of: supported within the stated scope · unsupported by the presented evidence · reasoning or derivation invalid · contradicted by identified evidence · inconclusive · partially verified.
> - Number findings DV-01, DV-02, ….
> - If the volume exceeds what you can check with care, say so and list exactly which items you did not check. Never sample silently.
>
> **Disclosure.** End your reply with:
> - counts by item type and outcome;
> - one line on independence: process independence, not model independence;
> - every file actually opened (not intended paths), and every command and search run with its exact search terms;
> - **every blocked access attempt and any unexpected access**;
> - any reliance on material outside the permitted list.
>
> **AC7.** Report any traceability issue you meet within these items: an object with no revision line, a revision line whose change you cannot find, a pointer to the wrong line. You must not declare AC7 satisfied: your scope cannot establish it.
>
> **AC8.** You are not given the GE's residual-items listing. Do not assess AC8 as a whole.
>
> **Time.** Do not estimate your time. The GE measures it from the tool record.
>
> **Return.** Begin your reply with "# DELTA-VERIFIER-REPORT". The GE writes it unchanged to file and records its sha256.
>
> **Attachments.** A1, the V-02 evidence table, and A2, the comparison table for M-01–M-05, follow this commission in the same text, verbatim. Nothing else is attached.

## 7a. Commission package manifest (built only after authorisation)

**One sent file** is the whole package: `00-access/trials/TRIAL-8196/COMMISSION-DELTA-VERIFIER-SENT.md`. It contains, in order:
1. **the commission:** the §7 block of R4, with the quotation markers removed and every "…" replaced by the full path;
2. **A1:** the V-02 evidence table, §4 of R4, verbatim, headed "A1 (from R4 `<commit>` §4)";
3. **A2:** the comparison table, §3a of R4, verbatim, headed "A2 (from R4 `<commit>` §3a)".

**The manifest** `00-access/trials/TRIAL-8196/COMMISSION-DELTA-VERIFIER-MANIFEST.md`, committed in the same commit, records:

| Item | Recorded |
|---|---|
| Sent file | path; sha256 of its bytes |
| Commission part | source: R4 commit, §7; sha256 of the part |
| A1 | source: R4 commit, §4; sha256 of the part |
| A2 | source: R4 commit, §3a; sha256 of the part |
| Commit | the commit that records both files |
| Permitted files | each with its version as named in the commission (they are opened by the verifier, not attached) |

**Before sending,** the GE computes the sha256 of the exact prompt text and compares it with `git show <commit>:<sent file> | sha256sum`; any difference stops the send. The verifier receives that text and nothing else. A text-only record is never claimed to hold anything it does not contain.

**Independent completeness check before sending:** the GE extracts the commission, A1 and A2 from the committed sent file and compares each with its source section of R4 by sha256. It confirms that A1 has every row of §4 and A2 all five rows of §3a. Any difference stops the send.

## 7b. Operational safeguards for commits in the shared repository (apply at execution; not used now to commit any commission)

**History [V]:**
- On 2026-12-08 two of the GE's session-log commits used `git commit -- <path>`, which takes the working-tree file, and so committed 57 lines of other sessions. The GE restored the file (`eab9dc13a`).
- R3's tidy step, an unconditional reset of each committed path in the shared index, is **withdrawn**. On a path another session had staged, it would drop that staged state; the working-tree content would remain.
- The GE used that step after its own commits:
  - on the session logs (`eab9dc13a`, `dc9da32cc`, `e3c0e829f`), without first checking their staged state, so it cannot exclude that another session's staged entry for those files was unstaged;
  - on R3's paths (`f27281b1c`), where no path was staged by anyone beforehand.

  Since the R4 instruction, the GE's commits use step 7 below.

**For an execution commit** (new files: the sent commission and its manifest):
1. **Capture and report:** HEAD; `git status --porcelain` (staged, unstaged and untracked paths); and `git ls-files -s`, saved to a scratch file.
2. **Name** the exact intended paths.
3. **Overlap check:**
   - for each intended path, the shared-index entry (`git ls-files -s -- <path>`) equals HEAD's (`git ls-tree HEAD -- <path>`), or both are absent;
   - the working-tree file holds only the GE's own content;
   - no other session is editing it.

   **Any overlap or uncertainty: stop.** Do not overwrite, reset, discard or commit another session's work.
4. **Private index:** `GIT_INDEX_FILE=<scratch>/idx git read-tree HEAD`; `git update-index --add --cacheinfo` for exactly the intended paths; `git write-tree`; `git commit-tree -p <old HEAD>`.
5. **Compare-and-swap:** `git update-ref HEAD <new> <old>`; if it refuses, stop.
6. **Verify the commit:** `git show --stat` lists exactly the intended paths, and their sha256 values match the manifest.
7. **Shared index, conditionally:**
   - Only for an intended path whose shared entry equalled the old HEAD's, or was absent, in step 3: set that one entry to the new blob with `git update-index --add --cacheinfo`.
   - No other entry is touched, and the GE never `git reset`s any path.
   - If the condition does not hold, the entry is left as it is and reported.
8. **Verify that everything else is unchanged:** `git ls-files -s` and `git status --porcelain` outside the intended paths must equal the step 1 capture. Any difference is reported: it may be another session acting meanwhile.

**Shared session-log lines: the special procedure is withdrawn, not used for new commits.**
- R4's special procedure for the shared, append-only session log is not used for new commits. The shared-index check does not make the working-tree append race-free: another session can edit, rewrite or stage the file between the GE's check and its append or index update. The post-operation comparison would detect some of that, not prevent it.
- The GE does not overwrite, reset, discard or reconstruct another session's content, and does not treat an index check as proof of working-tree safety.
- Until the Principal decides how session-log lines may be committed safely, a session-log line is not committed. The GE reports each such line, and keeps its text in the preparation report of the step.
- **Uncertainty, kept and not resolved:** the GE's earlier unconditional resets (`eab9dc13a`, `dc9da32cc`, `e3c0e829f`) may have unstaged another session's staged entry for those session logs. It cannot be determined now.

**The limit of the execution procedure:** the window between the overlap check (step 3) and the compare-and-swap (step 5) is short but not atomic. A concurrent edit of an intended path in that window would be detected by step 8, not prevented. If step 8 shows any difference, the GE stops and reports.

## 7c. Confidentiality (recorded factually)

**[V] Facts:**
- R1 and R2 contain short quotations from S0733 (in the V-02 evidence) and wording from the trial register.
- The Principal Reviewer's reviews of R1 and R2 quote and cite those plans as attachments, so their text reached that external conversation.
- The lane's standing rule given to the GE: "Nothing from the corpus or the book goes to an outside service." The GE first raised this after R2 (session line `dc9da32cc`).
- The GE makes no claim about the extent or consequences of that sharing.

**[U]** The GE knows no lane information-handling procedure beyond the standing rule. How to handle the earlier sharing is the Principal's decision.

**Redacted copy of R5:** `03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R5-REDACTED.md`, committed with R5. Its header names the source path, R5's full sha256 and R4 as the immediate predecessor, and states that `TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md` (unredacted) is the authoritative local execution plan. The copy is for external review only and must never be used as the execution plan. The whole copy is checked for wording that contradicts this.
- **Withheld and marked:**
  - quotations matching the restricted set below;
  - the §4 evidence texts (locations kept);
  - the §3a entry descriptions;
  - the source file names, which carry the documents' titles, and the corpus folder path;
  - one paraphrase of register content (R-040).
- **Also changed:** absolute repository paths are shortened to `<repo>/`.
- **Kept:** the structure, IDs, line references, the frozen book's section numbers (references, not content), the protocols, the criteria and the commission's checks.

**Local validation by the check `03-methodology/checks/check_trial_8196_delta_plan_r5.py`:**
- **Files compared:**
  - the five sources;
  - `TRIAL-ENTRIES.md`, `VERIFIER-REPORT.md` and `INVENTORY.md`;
  - the frozen book's `06-theory/CONCEPT-REGISTER.tsv`;
  - every chapter file of the frozen book (`06-theory/manuscript/chapter_*/*.md`).

  The check prints a single identity for this comparison set.
- **Tests:**
  - no six-word run shared with the set, outside the exemptions;
  - no quoted string of four or more words sharing a four-word run with the set;
  - no contradicting authority wording and no apostrophe artefacts, anywhere in the copy.
- **Exemptions, each with its reason** (identical in the check):
  - **E1, IDs and structural words:** register IDs, line references and the structural vocabulary the register shares with the plan carry no content.
  - **E2, repository-path words:** the segments of repository paths named in the plan are locations, not content.
  - **E3, one ordinary English phrase, listed individually:** *the next step named by the*. It is carried plan prose and occurs in the restricted set by coincidence.
- **Further checks by the GE:** a scan for the lane's theory vocabulary, and the GE's reading of every remaining descriptive phrase for close paraphrase.
- **Counts and treatment:** in the R5 preparation report, without reproducing passages.
- **The history of the checks:**
  - the R3 check was changed twice after its RED commit;
  - the R4 check was changed three times (the breach exemption, E2 and E3);
  - all of these changes were disclosed.

  The rule for the R5 check: it is not changed after its final run without rerunning it completely. Any change after its RED commit is listed in the preparation report.
- **These limitations apply:**
  - the word-run tests are a mechanical indicator only;
  - close paraphrase is checked only by the GE's own reading, which is not independent;
  - the section references reveal the book's structure;
  - this is not independent redaction validation, and not proof that no restricted information is disclosed.
- No finding of breach or non-breach is made.

## 7d. Frozen-book search tool: GE pre-execution check

**Facts established now, read-only [V]:**
- The script is `06-theory/manuscript/review/TRIAL-8196/BOOK-FROZEN-B/tmp/tools/book_search.py`: 179 lines, sha256 40c0e002e8b2f458…, last changed in commit `e4a8cab08`.
- Its root is computed from its own location, `pathlib.Path(__file__).resolve().parents[2]`, which is the BOOK-FROZEN-B directory. It takes no root argument.
- It reads only, under that root, `06-theory/manuscript/chapter_*/*.md`, `06-theory/CONCEPT-REGISTER.tsv` and the sibling `book_synonyms.tsv`.
- `find BOOK-FROZEN-B -type l` finds no symlink.

Run by its frozen path, therefore, it does not read the live book. The lane also has a live `tmp/tools/book_search.py`, which does read the live book, so the commission names only the frozen path and forbids the live one.

**At execution the GE repeats the check and stops on any difference:**
- the script's sha256;
- no symlink in BOOK-FROZEN-B;
- `git status --porcelain -- BOOK-FROZEN-B` is empty.

**The verifier** runs the tool only by its full frozen path. It discloses each exact command with its search terms and every file actually opened, and stops and discloses if any command touches an unpermitted path. Afterwards, the GE audits every command and path in the tool record.

## 8. Independence and access controls

**Kept:**
- a fresh verifier session, read-only;
- its own working directory, outside the GE's scratch folder, shared with no other session;
- a strict list of permitted files;
- the original inventory and findings unchanged;
- the report saved unchanged and fingerprinted (sha256);
- the verifier's own access disclosure, plus the GE's audit of the tool record afterwards.

**Not provided [V]:** technical isolation.
- The verifier shares the file system and permission layer with the GE and other sessions.
- The working directory is a **procedural separation, not technical isolation**.
- The permission layer did deny two of the Professor's attempts in the trial, which is the only technical boundary available.
- There is no model-family independence; see §7 on Sonnet.

## 9. Decisions reserved for the Principal

1. Authorise the delta verification on this plan (R5), or return it.
2. Confirm the M-57 exclusion with its retained limitation (the reviewer recommends acceptance).
3. Confirm the verifier's model: Opus is proposed (the reviewer recommends it); Sonnet would be limited model variation within the same model family.
4. Confirm the new-file approach (the reviewer recommends it): R1 and the first plan stay unchanged.
5. After the run:
   - whether any delta finding needs a Professor response, which needs separate approval;
   - whether AC5 is satisfied;
   - AC7 (open unless the §5a audit is completed and accepted) and AC8 (on the GE's listing);
   - the Stage B decision on the trial.
6. Whether to commission the exhaustive AC7 audit of §5a, as a separate work package that does not block the delta verification.
7. How to handle the earlier external sharing (§7c), and whether the redacted copy is the one to use for external review.
8. How session-log lines may be committed safely, given the standing rule and the withdrawn procedure (§7b). Until then the GE commits none.

**Execution boundary.** Nothing has been sent, created or run:
- The delta verification is not yet authorised.
- The commission is NOT SENT, and it has not been committed as sent.
- There is no verifier directory: no verifier directory has been created.
- No verifier: no verifier has been started.
- Verification: no delta verification has been run.
- AC7 audit: no AC7 audit has been commissioned or run, and no AC7 audit package has been created. AC7 remains open.
- Outcomes: no criterion or outcome has been declared, and the register has no authority.
- No Rulebook, canonical theory, retrieval system or corpus state has been changed.
- The trial entries, report, inventory, findings, the first plan, R1, R2, R3, R4 and their redacted copies are unchanged.
- The hold on S0755–S0786 remains in force, and S0787 remains closed.
- Nothing has been pushed or published.

## 10. Correction log of R2 against R1 `214a452f8` (carried from R2 unchanged)

| # | Where | Change | Reason |
|---|---|---|---|
| C-01 | title, header, baselines | revision 2; R1 added as an unchanged baseline | new file; R1 preserved |
| C-02 | §0 (new) | analysis of the R1 assessment, agreements and qualifications | instruction §9 |
| C-03 | §1 heading | marked as carried from R1 unchanged | traceability |
| C-04 | matrix M-01–M-05 | method adds "label; comparison (§3a)" (M-04 and M-05 also gain "label") | R1-03 |
| C-05 | matrix M-42–M-52 | method now "concept-tag protocol (§3b)" | R1-02 |
| C-06 | matrix M-54 | evidence and method state the AC7 traceability check; criterion stays AC7 | R1-01 |
| C-07 | matrix M-55 | criterion AC4 → AC4, AC7; traceability of the RI-S0731-9 removal | R1-01 (found while resolving it) |
| C-08 | matrix M-57 | method names the excluded fact | R1-04 |
| C-09 | matrix M-59 | method: concept-tag protocol; no presumption of inconsistency | R1-02 |
| C-10 | §2 exclusions | retained limitation stated in full | R1-04 |
| C-11 | §3 | renamed to relation edges (M-06–M-33); the tag bullet replaced by a pointer to §3b | R1-02 |
| C-12 | §3a (new) | comparison scope for M-01–M-05 and the four levels of "new" | R1-03 |
| C-13 | §3b (new) | concept-tag protocol and its six outcomes | R1-02 |
| C-14 | §5 AC7 row | "only if a Professor response" → affected now; evidence, closure rule, limit, future response | R1-01 |
| C-15 | §5 AC8 row | M-57 fact unresolved and not closed by the delta | R1-04 |
| C-16 | §7 model line | Opus proposed, reviewer's recommendation, Principal confirms | reviewer's table |
| C-17 | §7 commission | add, tag and errat check rules; M-57 and M-59 item texts; comparison scope and concept-tag protocol paragraphs; tag outcomes; bundle now cites R2 and the §3a table | R1-01 to R1-04 |
| C-18 | §9 | decisions restated as confirmations of the reviewer's recommendations | §0 qualification 1 |
| C-19 | §9 stop | R1 named as unchanged; working directory and commission state | instruction §8 |
| C-20 | §10 (new) | this log | instruction §7 item 8 |

**Unchanged from R1:** all 59 matrix rows and their order; the permitted files and versions; the two-judgement relation protocol with its replacement, narrowing and withdrawal checks; the settled-home check; the search-miss rule; the V-02 bundle, six questions and "none of these fits"; the AC6 analysis; R-040, R-041 and R-047; the access and blocked-access disclosure; the fresh read-only session; the separate working directory; the report preservation and sha256; procedural separation, not technical isolation; §6.

## 11. Correction log of R3 against R2 `821adfe43` (carried from R3 unchanged)

| # | Where | Change | Reason |
|---|---|---|---|
| D-01 | title, header, baselines | revision 3; R2 named as predecessor and as an unchanged baseline | new file; R2 preserved |
| D-02 | §0 (new) | analysis of the R2 assessment, agreements and qualifications | instruction §8 |
| D-03 | §0a heading | R2's §0 carried; its AC7 qualification marked superseded | traceability |
| D-04 | §5 AC7 row | open / not fully verified; what the evidence establishes and does not; verifier must not declare it; closure only by §5a | AC7 instruction (§1) |
| D-05 | §5a (new) | proposed exhaustive AC7 audit over all 264 appended lines, not commissioned | AC7 instruction (§1); §0 disagreement 1 |
| D-06 | §5 AC8 row | responsibility split: verifier, GE, Principal | instruction §3 |
| D-07 | §5 AC9 row | measurement by the GE from the tool record, M7.2, limitation stated | instruction §4 |
| D-08 | §7 pre-send steps | state report, §7a package, §7b procedure, byte check | instructions §2, §6 |
| D-09 | §7 commission | AC7, AC8 and time paragraphs; attachments paragraph replaces the R2 bundle line | instructions §1–§4 |
| D-10 | §7a (new) | package manifest | instruction §2 |
| D-11 | §7b (new) | operational safeguards | instruction §6 |
| D-12 | §7c (new) | confidentiality facts; redacted copy | instruction §7 |
| D-13 | §9 | R3 named; AC7, AC8, the §5a audit and the sharing question added | instruction §8 |
| D-14 | §9 stop | R2 named as unchanged; no AC7 audit run | instruction §6 |
| D-15 | §10 heading | marked as R2's log, carried | traceability |
| D-16 | §11 (new) | this log | instruction §8 |
| D-17 | new file | `TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md` | instruction §7 |

**Unchanged from R2:** all 59 matrix rows, byte for byte, and their order; §1–§4 apart from the headings named above; the relation-edge and concept-tag protocols; the M-01–M-05 comparison requirements; the V-02 bundle, six questions and "none of these fits"; the M-57 exclusion and its limitation; R-040, R-041 and R-047; the permitted files and the read-only restrictions; the disclosure of files, commands, searches, blocked and unexpected access and outside reliance; the fresh session, procedural separation, report preservation and sha256; §6 and §8.

## 12. Correction log of R4 against R3 `f27281b1c` (carried from R4 unchanged)

| # | Where | Change | Reason |
|---|---|---|---|
| E-01 | title, header, baselines | revision 4; R3 and its redacted copy named as predecessor and baselines; authoritative-plan statement | new file; R3 preserved |
| E-02 | §0 (new) | analysis of the R3 assessment | instruction §7 |
| E-03 | §0a, §0b headings | R3's and R2's analyses carried, marked superseded where R4 differs | traceability |
| E-04 | §5a (rewritten) | exhaustive, mutually exclusive classification with precedence; outputs with checksum; object list; two-way reconciliation with SELF and justified one-to-many mappings; pointers; count; independent check of every line and mapping, no silent sampling; three questions kept apart; "authorises" removed | Issue 1 |
| E-05 | §5 AC9 row | points to §5b | refinement |
| E-06 | §5b (new) | AC9 calculation specification and its limitation | refinement |
| E-07 | §7 commission | search-tool paragraph; disclosure of files actually opened and exact search terms | refinement |
| E-08 | §7a | sources now R4; independent completeness check before sending | refinement |
| E-09 | §7b (rewritten) | history including the GE's own use of the withdrawn reset; execution-commit procedure with capture, overlap stop, compare-and-swap, conditional index update, unchanged-state verification; separate rule for the append-only session log | Issue 2; §0 disagreement 1 |
| E-10 | §7c | redacted R4 copy; broadened comparison set; methods, treatment and limitations | Issue 3 |
| E-11 | §7d (new) | frozen-book search-tool facts and the pre-execution check | refinement |
| E-12 | §9 | R4 named; the AC7 audit as a separate work package | instruction §7 |
| E-13 | §9 stop | R3 and its redacted copy named as unchanged; §7b not used for a commission | instruction §8 |
| E-14 | §11 heading | marked as R3's log, carried | traceability |
| E-15 | §12 (new) | this log | instruction §7 |
| E-16 | new file | `TRIAL-8196-DELTA-VERIFICATION-PLAN-R4-REDACTED.md` | instruction §7 |

**Redaction matches and their treatment, for the R4 copy (counts only; no passage is reproduced):**
- **Withheld:**
  - 23 quotations matched the restricted set;
  - 5 source file names, which carry the documents' titles;
  - 1 corpus folder path;
  - 1 paraphrase of register content (R-040).
- **Replaced by location references:** 9 cells of the §4 evidence table and the 5 §3a entry descriptions.
- **Shortened:** 2 absolute repository paths, to `<repo>/`.
- **Six-word runs still shared after treatment:** only repository-path runs and one ordinary English phrase. Both are exempted in the check's J18, each listed there.
- **Vocabulary scan:** no theory term remains.
- **Close paraphrase:** the GE's reading found none. This is not an independent check.

**Unchanged from R3:** all 59 matrix rows, byte for byte, and their order; the relation-edge and concept-tag protocols; the M-01–M-05 comparison requirements; the V-02 bundle, six questions and "none of these fits"; the M-57 exclusion and its limitation; R-040, R-041 and R-047; the AC7 row and AC7's open status after the delta verification; the AC8 split; the 59-item commission scope; the permitted-file list; Opus as the proposed model; the new-file approach; the read-only and disclosure requirements; §6 and §8.

## 13. Correction log of R5 against R4 `a100a3378`

| # | Where | Change | Why it was necessary |
|---|---|---|---|
| F-01 | title, header, baselines | revision 5; R4 and its redacted copy named as predecessor and baselines; authority statement naming the unredacted R5 file | instruction §1, §7 |
| F-02 | §0 (new); §0a–§0c headings | analysis of the R4 assessment; earlier analyses carried and renamed | traceability |
| F-03 | §5a | immutable input identity (commit, path, sha256, line count, range); new specification rule; the verifier validates identity first; the audit reads from the commit | instruction §3 |
| F-04 | §5a | approved commission not blanket approval | instruction §3 |
| F-05 | §7b | session-log procedure withdrawn for new commits; uncertainty kept unresolved; non-atomic window of the execution procedure stated | instruction §2 |
| F-06 | §7c | R5 redacted copy provenance; R5 check named; tests; exemptions with reasons; history of check changes; rule against changing the check after its final run; limitations | instructions §1, §4 |
| F-07 | §9 | R5 named; decision 8 on session-log lines | instruction §2 |
| F-08 | §9 stop → execution boundary | every boundary statement of instruction §6 | instruction §6 |
| F-09 | §12 heading | marked as R4's log, carried | traceability |
| F-10 | §13 (new) | this log | instruction §7 |
| F-11 | new file | `TRIAL-8196-DELTA-VERIFICATION-PLAN-R5-REDACTED.md`, built by a corrected redaction script (authority wording, apostrophe handling) | instruction §1; §0 issue 1 |

**Unchanged from R4:** all 59 matrix rows, byte for byte, and their order; the relation-edge and concept-tag protocols; the M-01–M-05 comparison requirements; the V-02 bundle, six questions and "none of these fits"; the M-57 exclusion and its limitation; R-040, R-041 and R-047; the AC1–AC9 mapping; AC7's open status; the AC8 split; the 59-item commission scope; the permitted-file list and source versions; the read-only and disclosure requirements; Opus as the proposed model, subject to the Principal; the new-file approach; §5b, §6, §7, §7a, §7d and §8.
