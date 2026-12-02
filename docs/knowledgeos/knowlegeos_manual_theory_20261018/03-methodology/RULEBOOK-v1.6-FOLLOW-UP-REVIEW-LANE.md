# Rulebook v1.6 corrected draft: follow-up review by reviewer L2 (lane reviewer: method and governance)

**Overall.** The correction round did a lot of what it promised. Of the 26 major findings, **18 are closed and 8 are partly closed; none is left open**. I found **no critical finding**. I found **12 new major findings, 10 minor ones and 3 recommendations**. Most of them sit in three places:
- the verification workflow of RQ-01;
- the new §10 codes, their owners and their boundary rules;
- the redesigned X-4 and X-5.

The corrections are present in the text, but in several places they do not yet work as method. **The Professor's correction report says 51 findings are closed. I do not agree with that figure for the findings I examined.** I do not recommend approval until N1–N11 are corrected, or the Principal accepts them explicitly as limitations.

Labels: [V] checked in the listed files · [I] my interpretation · [U] not established. Line numbers are the draft's (D Lnn) unless another file is named. (00-access) marks evidence taken from a `00-access/` file; see §1.

---

## 1. Disclosure of starting context and access deviation

**What I was given:**
- my agent definition;
- the Governance Engineer's task message;
- the commission;
- the user's global and project `CLAUDE.md` files (PublicDigit product and engineering process). I did not use them for any judgement;
- a git-status snapshot naming changed files, with five commit subjects, including "v1.6 follow-up review commissioned …" and "v1.6 correction round (D1-D7) …". I did not use it as evidence.

**Access deviation, disclosed (please weigh it).** The agent definition I received at runtime still says "**Never** open `00-access/`, sealed, hold-out or quarantine files …". It has no exception for named files.
- The GE's message told me the definition "now permits" named files.
- Check K30 passes. It reads `.claude/agents/kos-lane-reviewer.md` on disk and requires that the string `Never** open \`00-access/\`` is absent there. So the file on disk and the definition I ran under differ [V for my runtime text; on-disk content inferred from K30 only; cause U].
- I opened the three `00-access/` files that the commission names by full path. My grounds: the commission comes first in my definition's order of authority, and D7 (decision record L2146–2150, inside my permitted range) authorises exactly this.
- Strictly, this departs from the literal fixed limit I was given. Findings that rest on those files are marked (00-access). See N12.

**Other access, all within the commission:**
- The decision record was read only at lines 1883–2194 (offset and limit).
- I ran both permitted check scripts. They read some files internally: `.claude/agents/kos-lane-reviewer.md`, the SHA256 files and the matrices. They also run `git diff --quiet HEAD` on `RULEBOOK-v1.5.md` and `REVIEWER-INSTRUCTIONS.md`. That compares the working tree with HEAD; it is not history. I saw only their PASS lines.
- No git commands of my own. No glob, recursive search or directory listing. No corpus or book text. Nothing copied to scratch and nothing written to the repository.
- I did not look for or read reviewer T2's follow-up report.

**Model.** I run on Opus, in the same family (Claude) as reviewer T2, the GE, the Professor and the original reviewers. My independence is in process only ([P3]).

## 2. Closure of the 26 major findings

| Finding | Verdict | Where in the draft | Reasons |
|---|---|---|---|
| L-1 | closed | §6.5 control 2 (L192); §13 X-2 note (L301); §10 L219 | A dedicated verifier now checks before the settlement commits. The window's step-2 reviewer is excluded. The X-2 note now says "did not stop them". There is a standing measure. What remains wrong with the control is new (N1–N3), not L-1 |
| L-2 | closed | L192 | A verifier is named for all five settlement types. §2 step 9 is called "not the verification". The workflow gaps are new (N3) |
| L-3 | closed | L191 | Restored: the phrase read, the qualifier carried or why not, the origin of the wording, a mandatory editor note, and the rule that a non-consistent edit is corrected or withdrawn before commit. The note is stated to be a self-check |
| L-4 | closed | L191–192 | The verifier is neither the editor nor the author of any adopted wording. X-2's sentence that "a reviewer's proposed wording is a proposal" is carried |
| L-6 | closed | header L8 | Marks now cover nested items. `[open]` covers only its own brackets. Marked text is in force once v1.6 is. The `[proposed]` token is restored, and no `[open]` is left in RQ-01 or RQ-09. (The definition of the `[experiment]` mark is a new defect: N13) |
| L-7 | partly closed | §10 L221–229 | Present: boundary rules, the statistic, a blind second coder, census or random sample, single-coder results marked unreliable. But blinding cannot be achieved for class (N7); no coder is assigned (N4); the "detected by" field has no rules (N5); the missed-home rule contradicts §2 step 3 (N6) |
| L-8 | closed | L230, L303–304 | X-4 categories are mapped as views of the codes; X-5's criteria are a view. The mapping is not a partition (N14, minor) |
| L-9 | closed | L303 | Present: *Material*, incremental yield, a *Decision question*, and what the approval line must contain |
| L-10 | partly closed | L304 | The *same* sample, the items without a claim and the missed-home findings were added, and B-01 was dropped. But "marked *extends* or *different*" is ill-defined because §2 step 3's marks are given per search hit (L105). The groups overlap, and the missed-home group cannot yield anything new (N10) |
| L-11 | partly closed | L220, L242, L248, L303 | X-5 has its own reviewer, and the agenda is bounded. But X-4 still has "the integration review confirms each claimed omission" (L303), which contradicts the correction report's "X-4 and X-5 go to separately commissioned reviewers". The time split "where the harness separates it" is usually empty (N21) |
| L-12 | closed | L242 | Every MISSING or DISTORTED row gets a disposition, and "no theory content" is itself a recorded exclusion |
| L-13 | closed | §3 L143; §12b L267 | A chain starts only on a confirmed critical finding or the Principal's ruling, after stop-and-report. The extended trigger is in §12b. Matrix rows are marked *extended* |
| L-14 | closed | §13 L295; §0 L23; §10 L220 | The exception is recorded with its rationale, the series break and the baselines. The detection tag lacks rules (N5) |
| L-15 | partly closed | matrix `overlaps` column | The column is filled for the 20 binding and 2 experiment rows. Most cells name no owner. 14 modified or extended rows have an empty cell (K12, W7, §12b.4, N-18 and others) [V, my count]. Duties that will also be written into the reviewer instructions (A7) are not listed as overlaps with them, although the header says such overlaps are (N20) |
| T-1 | closed | as L-1 | as L-1 |
| T-2 | closed | as L-2 | as L-2 |
| T-3 | closed | as L-3 | as L-3 |
| T-4 | closed | §10 L219 | The measure exists. It has no denominator (N19) |
| T-8 | closed | as L-13 | as L-13 |
| T-9 | partly closed | §4 L166 (c) | Restricted to feasibility, dependence stated, no independent line. The claim it supports still has no label; that is the Principal's question (open issues §1.3) |
| T-10 | closed | §14 L364 | Observable duties, three things kept apart, the Professor's work never constitutes either control, and "verified" or "proved" are not used for a perspective. Residue: rejected findings (N23) |
| T-12 | partly closed | §10 | as L-7. Aspects, location and consequence now have rules, but these rules carry validity problems (N8) |
| T-14 | closed | L127, L183 | "Reviewer judgement independent of the tool"; no "human" left in §2 or §6 |
| T-16 | partly closed | L303 | Blinding is limited to "where the form allows", which conflicts with the stop condition "at once if … cannot be kept blind". Which version of the reconstruction is compared is not stated (N11) |
| T-17 | partly closed | L304 | as L-10. Double coding is addressed |
| T-18 | closed | L295, L220 | Break, tag, delayed start and decision are all present. The tag's definition is N5 |

## 3. New findings

| ID | Location | Finding | Severity | Evidence and reasoning | Recommended correction |
|---|---|---|---|---|---|
| N1 | §6.5 L190 (definition of a settlement edit) | **Two ambiguities let demonstrated defect types escape control 2.** (a) "verdict" has two meanings. "A verdict regrade is not a settlement edit" refers to the verdict-status rule (concept statuses). But claims also carry verdicts against their homes (agreed, in part, divergence; L28), and §10 L226 uses "the claim's verdict word". An editor can read a change from "agreed" to "agreed in part" as an exempt regrade. (b) Restatement lines (index rows, map lines, summary and block lines) are not "a claim's wording" and attribute nothing directly, yet that is where qualifiers are mostly lost | major | [V] GE audit row C166 W1-02 (MH, high): "agreed" → "agreed in part" (00-access). [V] S0597 settlement proposal §5: drops lie "mostly downstream … index rows, map lines, block 12, summaries" (00-access). [V] The coordination table (§2.2 there) shows settlement edits to map, index and block lines | Define a verdict regrade as a change to a concept's register status (VALIDATED, PROVISIONAL, INVALID) only. State that claim verdicts against homes, and every restatement line edited at a settlement, are settlement edits |
| N2 | L192 (what control 2 checks) | **Control 2 checks the edited text against the cited lines only.** So it cannot see the demonstrated mechanism "source narrowed by lines not read": a contradicting passage that was never cited stays invisible to the verifier. The copy list guarantees only "every cited source or home line" | major | [V] X-2 case analysis C2.4 (00-access): C2-02 ("S0361 L74, which states the distinction, is not" read) and D2-01 ("S0366 L235, which contradicts the restatement, is not among them"); C2.6: 10 of 19 defects lay outside the row fields | Have the verifier read each cited passage in its context (the source section, or the home claim whole) and judge whether the edit omits content that changes its meaning. Otherwise state this class as outside control 2 and track it in the §10 measure |
| N3 | L192; §14 L339 | **D1's workflow is incomplete.** (a) No one is named to commission and brief the verifier. If the editor does it, the editor chooses the copy list. (b) An edit corrected after *faithful in part* or *not faithful* is not re-verified, so a correction can again introduce a defect, which is the failure X-2 recorded. (c) The verifier's judgements are kept in `SETTLEMENT.md`, which the editor writes. Unlike reports (§6.3), they are not saved verbatim with a sha256. (d) The verifier's time is not among the per-window measures (L215: "the Professor's … and the reviewer's") | major | [V] D1: "The Governance Engineer must define the verification workflow". [V] §6.3 custody rule. [I] Without (a) to (c), independence and its record rest on the editor | Name who commissions the verifier (not the editor, or the editor with a GE check of the copy list). Re-verify corrected edits before commit. Save the verifier's report verbatim with its sha256, and have `SETTLEMENT.md` cite it. Add verifier time as its own category |
| N4 | §10 L221–224; L220 | **The coding duties have no owner.** Nothing says who the two coders are, who codes the reconstruction-miss class (v1.5 X-3 gave that to the integration reviewer; v1.6 names no one), who records "detected by", or when. The second coder's workload is not in the open issues | major | [V] v1.5 X-3: "the integration reviewer tags each …"; [V] draft L224 and L220 name no actor; [V] A7 says only "any reviewer who codes findings". An unassigned measurement duty is unlikely to be carried out | Assign the first coder (for example, the reviewer who raises the finding, for class and severity; the integration review for the rest), a separately commissioned blind second coder, and the timing (at the consolidation settlement). Record the workload as an open issue |
| N5 | L220 (detected by) | **The [P5] mitigation field is not defined well enough to code.** Its values overlap: Part B is part of window step 2 and of the paired readers' work. Values are missing: integration review, concordance (§12), planted-gap test, the Professor's own findings, the spot-check. There is no rule for one value or several, no boundary rule and no agreement requirement. Yet the field feeds reported yields, and D4 requires rules for "every coded field used in reported figures" | major | [V] D2 asks to "identify the duty or check responsible for detecting each finding". [V] S0622 settlement proposal §13 counts "G/H/integration 8" separately | Make "detected by" a §10 code with a complete, non-overlapping value list, a several-values rule (first detector and every detector) and a boundary rule; apply the agreement rules to it |
| N6 | L223 (class boundary) | **The missed-home rule contradicts the rulebook's own definition.** Missed home applies only when the claim "neither cites it nor carries its qualification". §2 step 3 (L105) defines the defect as re-deriving "without citing its home, **or** drops the home's qualification". §6.4 and the reviewer instructions' checklist say "home missed or its qualification dropped". Under the new rule, a claim that carries the qualification but does not cite the home becomes "other". A cited home whose non-closed-set qualifier was dropped also becomes "other" (for example, X-2's C2-26, "not a register verdict") | major | [V] L105, L184; `REVIEWER-INSTRUCTIONS.md` step 2. [I] Coders who follow §2 step 3 and coders who follow §10 will disagree systematically | Rewrite it as: missed home when a settled home exists and the claim does not cite it, or cites it but drops its qualification and the dropped item is outside the closed set. Then dropped qualifier covers closed-set items. State the precedence explicitly |
| N7 | L221 (blind second coder) | **The second coder cannot be blind for class as written.** The class is recorded in the window settlement and finding text the coder must read, so agreement on class is partly built in. The audit says so. Kappa with very uneven category counts (38 of 40 on class) and samples of 40 also needs a stated caveat | major | [V] GE audit §2: "Type for B is the settlement's recorded class, so type agreement is by construction" (00-access) | Have the second coder work from finding texts with the recorded codes removed, or label class agreement as not blind. Report raw counts, the category spread and the sample design (a stratified sample is allowed only if stated) beside kappa |
| N8 | L224–228 | **The boundary rules buy agreement at the cost of validity.** (a) Location is defined as "where the wrong text was", but its rules depend on what "the correction touched". The anchors rule depends on what "was wrong". The two keys are mixed. "Claims" absorbs any correction that also touched the reconstruction, so reconstruction defects are under-coded. (b) "Mechanism misread", "relationship missed" and "derivation overlooked" do not say where the item is missing (reconstruction or claims). The precedence rule (relationship missed before contribution not integrated) therefore codes integration failures as reconstruction misses. X-4 and X-5 are views of exactly these codes. (c) The consequence rule "verdict word itself" leaves the audit's one recorded borderline case ("agreed" → "agreed in part") undecided. (d) It is not said whether the aspect defaults by class are mandatory or only a "starting point" | major | [V] GE audit: the three location and two consequence disagreements, and the borderline C166 W1-02 (00-access). [V] Open issues §1.2: the rules are untested [I] | Key location to the defect. Give each reconstruction-miss class a locus (missing from the reconstruction, or present there but missing from the claims). Decide whether "in part" is a verdict word. Make the aspect defaults mandatory or remove them. Test the rules blind on the S0597 sample of 40 before approval |
| N9 | Proposed amendment A6 | **The proposed severity "boundary" redefines severity and weakens the critical stop.** (a) A critical finding now needs its dependants named, otherwise it is high. That raises the threshold of the trigger behind §3 stop (c) and the critical-path chain. (b) "Without a stated reason, the lower one applies" defaults against caution. (c) Tying high to "scope or qualifier" makes almost every dropped-qualifier fix high, against the reviewer instructions' "a local issue" for normal. (d) "Content added" appears on neither side. (e) Severity depends on a predicted settlement outcome. (f) "Coded once" conflicts with §10's two-coder rule for figures | major (could be read as critical if adopted unchanged: a weakened safeguard) | [V] `REVIEWER-INSTRUCTIONS.md` severity; A6 text; S0622 settlement proposal: 19 dropped qualifiers against 3 highs. A6's own label: "whether it reproduces past practice is not measured [U]" | Keep the critical test as the reviewer instructions state it (F1–F4 apply only to missing premises). Drop the default to the lower severity, or reverse it for critical against high. Tie high and normal to the reviewer instructions' terms, not to consequence codes. Assign "content added". Reconcile "coded once" with §10 |
| N10 | L304 (X-5) | **X-5's examined groups are ill-defined.** §2 step 3 marks each of the top-5 search hits (L105), so "every claim marked *extends* or *different*" covers nearly every claim. The groups overlap with the *same* sample, so counts "per examined group" double-count. The missed-home group consists of findings already made, so its "no other review found" count is 0 by construction (it would mean something only as a blind recall check, which is not stated). Who confirms a failed criterion is not stated. The real blind spot, claims where the search found no home, is not sampled | major | [V] L105 and L304. [I] As written, X-5 cannot measure yield on missed homes | Define the groups by each claim's final verdict against its homes (refinement, restatement, no counterpart), as disjoint groups. Add a sample of "no counterpart" claims. Either use the missed-home findings unlabelled as a recall check, or drop them. Name who confirms |
| N11 | L303 (X-4) | **X-4's blinding and stop condition conflict, and a key parameter is missing.** "Blind to which came from whom where the form allows" admits non-blind comparison, while the stop condition says "at once if … the comparison cannot be kept blind". The Professor's house form (anchors, *Across*) reveals who wrote it. Which reconstruction is compared (the draft, or the text after the window settlement) is not stated, and that choice changes incremental yield. Confirmation stays with the integration review, which knows the span's reports (also L-11) | major | [V] L303; [V] correction report L-11 row | Put both reconstructions into a neutral form before comparison, or delete "where the form allows". Fix which version is compared. Give confirmation to a separately commissioned reviewer, or say the integration does it and record the load |
| N12 | D7 implementation (agent definition, outside the draft) | **The D7 amendment did not reach this reviewer's runtime definition.** My runtime fixed limits still forbid all of `00-access/`. This is the conflict that kept reviewer L out of the evidence in the first round, and it recurs | major | [V] my runtime definition text; K30 passes on the disk file; cause [U] | The GE checks which definition text subagents actually load, and confirms D7 is effective before the next commission. Until then, name evidence by ID in a file outside `00-access/`, or ask the Principal for a per-commission grant |
| N13 | header L8 | The `[experiment]` mark is defined as "an approved, bounded trial", but X-4 and X-5 carry it without approval. Approving v1.6 could be read as approving them | minor | [V] L8, L303–304, L297 ("none starts by inclusion") | Define it as "a bounded trial (§13), approved only by its own approval line" |
| N14 | L230, L303 | The X-4 categories are not a partition. One omission can count both as "newly discovered knowledge" (by consequence) and as "missed relationships" (by reconstruction-miss class). Mechanism misread, derivation overlooked, home misapplied and contribution not integrated map to no category | minor | [V] L303 | State that each confirmed omission goes into exactly one category, by stated precedence, with "other" for the rest |
| N15 | §13 L297, L299, L301–302 | The status rules of the experiments are inconsistent. L297 makes the status of X-1, X-2 and X-3 "at v1.6's activation" the Principal's decision. X-2 "ends where v1.6 comes into force", and X-3 is confirmed "at approval" (D5 says at approval). X-1 keeps stale text: "Evidence so far: one span" and "Runs: the next two spans", which can now be read as counting from v1.6. Its approved run may itself have ended (S0622 settlement proposal Q9) | minor | [V] the lines cited; D5 | Give one rule: the status of each experiment is stated at approval. Bring X-1's evidence up to date and replace "next two spans" with the named spans |
| N16 | §10 L224 | The move of X-3's taxonomy dropped the qualifier "reviewers **of one model family**" from v1.5's X-3 limit ([P1], [P3]). K25 restored the "fixed taxonomy" anchor, not this one | minor | [V] v1.5 L272 against D L224 | Restore it |
| N17 | §10 L229 | "Its boundary rule is kept there" states as present what is only proposed text (A6), applied at synchronisation | minor | [V] proposed-amendments status line | "… is proposed there (A6), in force from synchronisation" |
| N18 | L191; §4 L150 | Before-and-after texts now live "in the chapter's change log" only. Edits to closed change logs (02.99 and 03.99) and to the map, index, summaries, register and TODO have no such log, so their before-and-after has no home (T-24's fix leaves this gap) | minor | [V] S0597 settlement proposal §2.2: "02.99 and 03.99 are closed" (00-access) | Name the home for those targets (for example the change record, or the register history) |
| N19 | §10 L219 | The settlement-edit fidelity measure has no denominator (edits verified, per type). Misses in edits made at a consolidation settlement surface only incidentally, at a later rotation, so the measure under-reads them | minor | [I] | Report the number of edits verified per type, and state the detection-lag limit |
| N20 | matrix `overlaps` column | Owners are mostly unnamed. 14 modified or extended rows are empty. Overlaps with the reviewer instructions for the new duties (verifier, coverage disposition, summary hand review, coding) are not listed | minor | [V] my count (Python over the TSV) | Fill these, naming the owner |
| N21 | L220; correction report §3 | The per-duty split of integration time brings in part of the deferred RQ-11 (workload measurement). The stated reason for doing no more cites RQ-13, which concerns reporting of knowledge developed, not time | minor | [V] register RQ-11; refinement RQ-13 | Ask the Principal to accept this partial import explicitly, or remove it. Correct the reason (cite RQ-11's deferral) |
| N22 | L192 | Verifier independence differs by settlement type. A window's step-2 reviewer is excluded outright (more than D1 decided). Any consolidation reader whose wording was not adopted may verify. Every reviewer of a theory turn is excluded. No principle is stated | minor | [V] L192; D1 text | State one principle (for example: not the editor, not an author of adopted wording, not a reviewer of the same scope) and apply it to every type |
| N23 | §6.5; §14 L364 | A finding the Professor rejects at a window settlement is closed by the editor alone. Control 2 covers edits only, so "settlements never constitute review" is not operational for rejections | minor | [V] S0597 settlement proposal §0 lists rejections (00-access); [I] | Give the verifier the rejected findings and their reasons, with a verdict on each |
| N24 | L223 | "Dropped qualifier only for the closed set" sends dropped labels ([Int], CANDIDATE, Speculative Hypothesis) to "other". Those were the commonest settlement-edit defects, so the class figures lose their information | recommendation | [V] X-2 case analysis C2.4 item 1 (00-access) | Consider adding a value "dropped label" |
| N25 | `check_rulebook_v16_draft.py` V14 | Check V14's label still reads "targeted human review authoritative". None of the K checks would detect N1–N11 (lexical checks, as already conceded) | recommendation | [V] script text | Correct the label; add probes for the "verdict" homonym and for one owner per coded field |
| N26 | §13 L295 | The [P5] exception does not name the new baseline, or how X-1 would be judged across the break if it continues | recommendation | [I] | Name the first v1.6 consolidation as the new baseline; state X-1's comparison rule |

## 4. Mandate items 2–6

**2. D1–D7 as implemented, against the decision text (L2092–2150).**
- **D1:** accurate (before commit; neither the editor nor the author of adopted wording; five types; §2 step 9 reconciled; the next-window position not reused). Incomplete: the workflow lacks who commissions the verifier, re-verification of corrected edits and custody of the verifier's report (N3). Slightly more than decided: the window's step-2 reviewer is excluded altogether (N22). Defensible.
- **D2:** accurate and complete: rationale in §13, series break, baselines, detection tag, comparison limits, X-4 and X-5 not before the second v1.6 span, at different consolidations, each by its own approval. But the detection tag is not codable as defined (N5).
- **D3:** accurate and complete.
- **D4:** complete in form (every listed item appears). Not complete in effect: blinding cannot be met for class (N7), coders are unassigned (N4), "detected by" has no rules (N5), the missed-home rule contradicts §2 step 3 (N6). Severity is kept in the reviewer instructions as decided, but A6 goes beyond a boundary rule (N9).
- **D5:** accurate. The timing language (approval against activation) is inconsistent (N15).
- **D6:** accurate and complete. Residue on rejected findings (N23).
- **D7:** not in my copy list. The effect I observed is N12.

**3. Defects introduced by the corrections.**
- New contradictions: N6, N11, N13, N15, and A6 against §10 (N9 f).
- Lost safeguard or qualifier: N16. Possible narrowing of a safeguard by ambiguity: N1. A6 would weaken the critical stop if adopted (N9).
- Duplicated or unhomed records: N18, N20.
- Added workload, not measured:
  - one verifier commission per window settlement (open issues §1.1);
  - two-coder coding at each consolidation (N4, not listed among the open issues);
  - dispositions for every coverage row;
  - hand review of summary lines;
  - under A6, more findings graded high.
- Deferred requirements brought in by content: a partial RQ-11 by way of the per-duty time split (N21). I found no import of RQ-12 or RQ-14; X-4's "missed relationships" remains a reporting category the refinement requires.

**4. The new rules on their merits.**
- **§10 codes:** the rules are deterministic, which helps agreement. But they conflict with §2 step 3 and §6.4 (N6), cannot be coded blind for class (N7), mix their keys and bias the codes away from reconstruction and integration (N8), and have no owners (N4). Two blind coders would agree more than before on location and consequence, but partly for the wrong reasons. On class, the agreement would not be blind at all. They should be tested on the S0597 sample of 40 before approval.
- **The verifier by settlement type:** placing verification before commit, with a dedicated verifier, is right and matches the X-2 evidence (C2.6 (1)–(3)). Its reach stops at the cited lines (N2), and its workflow and record are incomplete (N3).
- **X-4:** its decision question can be answered in principle (yield net of false positives against time). Its validity depends on fixing the blinding and stop conflict and the version compared (N11).
- **X-5:** as written it cannot answer its question for missed homes, because its groups are ill-defined (N10).
- **The [P5] exception:** sound as recorded. Its mitigating tag needs definition (N5), and a new baseline should be named (N26).
- **A6:** not acceptable as drafted (N9).

**5. Partial closures and proposals not taken.**
- **L-11:** the outcome is partly sound. The reason is not: RQ-13 is the wrong reason, and RQ-11's deferral is the right one. X-4's confirmation also still sits with the integration review (N21, N11).
- **L-20 / T-9:** sound to leave the label to the Principal. Recommend putting it to the Principal as a copy-ready choice with a default (for example, a claim supported only by linked evidence is labelled Int, "feasibility").
- **L-26:** sound. A path discloses no content, and D-T2 will cover the matrix.
- **T-13:** sound, because synchronisation is not authorised. But the present-tense wording in §10 is inaccurate (N17), and A6 has defects of substance (N9).
- **T-2** (the integration reviewer is not used as verifier): sound.
- **L-1** (a dedicated verifier chosen): sound.
- **L-10** (no propagation criterion): formally sound, since RQ-08 approved five criteria. But it leaves a demonstrated high-severity failure mode (B-01) with no measure at all. The Principal should accept that explicitly.

**6. What remains for the Principal before approval.**
1. Whether N1–N11 (and N12) are corrected before approval, through a further correction round with checks written first, or accepted as stated limitations.
2. Accepting the window-verifier cost and the cost of a second coder without RQ-11's measurement.
3. One status statement at approval for X-1, X-2 and X-3, including whether X-1 continues (N15; D5).
4. The label for linked implementation evidence (open issues §1.3).
5. A6: approve, amend or reject, in particular the critical threshold and the default to the lower severity.
6. Accepting that propagation of later-settled homes (B-01) stays unmeasured.
7. Confirming that D7 is effective at reviewer runtime (N12).
8. The independence limit: one model family throughout. No other family was available, so the Principal accepts or rejects that limit (decision §4).

## 5. Limitations of this review

- [V] Every closure verdict was checked against the draft text, not only the correction report. Both check scripts pass (K1–K33, V1–V26). They test presence, not method.
- [V] Matrix counts were taken by script: 207 rows; the overlaps of modified and extended rows as stated in N20.
- [I] N6, N8, N10 and N11 rest on my reading of rule wording. Another coder or reviewer might resolve the wording differently, and that difference is itself the defect I report.
- [I] I graded N9 major. If the Principal treats the critical-stop trigger as a safeguard under the commission's scale, it could be graded critical.
- [U] Whether the §10 rules raise agreement in practice. I did not run a two-coder test.
- [U] The cause of the runtime-definition mismatch (N12).
- [U] The 157 carried matrix rows were not re-verified.
- [U] REVIEWER-INSTRUCTIONS synchronisation text was not drafted (A7), so it was not reviewed.
- [V] (00-access) findings rest on files I opened under the disclosed deviation (§1).
- Independence is in process only. I share a model family with T2, the GE, the Professor and the original reviewers ([P3]).

## Files opened, commands and searches

**Files read (Read tool):**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-FOLLOW-UP-REVIEW-COMMISSION.md`
- `…/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `…/03-methodology/RULEBOOK-v1.6-DRAFT.md`
- `…/03-methodology/RULEBOOK-v1.6-REVIEW-LANE.md`
- `…/03-methodology/RULEBOOK-v1.6-REVIEW-THEORY.md`
- `…/03-methodology/RULEBOOK-v1.6-CORRECTION-REPORT.md`
- `…/03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md` (offset 1883, limit 312: lines 1883–2194 only)
- `…/03-methodology/RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md`
- `…/03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`
- `…/03-methodology/RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md`
- `…/03-methodology/RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md`
- `…/00-access/consolidations/S0597-S0621/GE-AUDIT-FINDINGS-ANALYSIS.md`
- `…/00-access/consolidations/S0597-S0621/X2-CASE-ANALYSIS.md`
- `…/00-access/consolidations/S0597-S0621/SETTLEMENT-PROPOSAL.md`
- `…/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/CLASSIFICATION-SAMPLE.md`
- `…/06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/PLANTED-GAP-RESULT.md`
- `…/06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/SETTLEMENT-PROPOSAL.md`

**Read through Bash:**
- `RULEBOOK-v1.5.md` (diff, grep, sed of lines 170–200 and the X-2 and X-3 lines)
- `RULEBOOK-v1.6-TRACEABILITY.tsv`
- `checks/check_rulebook_v16_correction.py` (whole)
- `checks/check_rulebook_v16_draft.py` (lines around V14)

`RULEBOOK-v1.5-TRACEABILITY.tsv` was read only internally by the check scripts.

**Commands (all read-only; run in the lane folder):**
1. `wc -l -c` on the copy-list files (twice).
2. `diff RULEBOOK-v1.5.md RULEBOOK-v1.6-DRAFT.md | grep '^<'`.
3. `grep` and `sed` of the v1.5 X-3 and X-2 lines and lines 170–200.
4. `python3 checks/check_rulebook_v16_correction.py` (33/33 PASS) and `python3 checks/check_rulebook_v16_draft.py` (26/26 PASS). Internally they read `.claude/agents/kos-lane-reviewer.md`, the SHA256 files and both matrices, and run `git diff --quiet HEAD` on `RULEBOOK-v1.5.md` and `REVIEWER-INSTRUCTIONS.md`.
5. `grep -n -A8 'V14'` on the draft check script, and `grep -n 'human'` on the draft.
6. `head -1` and `awk` over the v1.6 matrix: columns, counts by requirement, the non-carried rows, the N6 IDs.
7. A Python heredoc counting overlaps by row kind, and the rows naming REVIEWER-INSTRUCTIONS.
8. `grep -n -o -E` of key phrases in the draft, for line citations.
9. `sed -n 1,154p` of the correction check script.

No glob, recursive search or directory listing; no git commands of my own; nothing written to the repository or copied to scratch; no corpus or book text; nothing sent to any outside service.
