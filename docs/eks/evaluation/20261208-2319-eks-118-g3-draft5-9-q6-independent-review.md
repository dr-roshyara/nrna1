# Focused independent review: EKS-118 G-3 Draft 5.9 (Q-6)

Reviewed: `S/draft59/draft59.md` (829 lines, SHA-256 `55686ad7e65bfd48e98f16087e4fc26f871f26ebdec388afe0b1eec5179d8d6d`), with `S/draft59/d58-59.diff`, `S/draft58/draft58.md`, the author's `full-report.md` (which I treated as explanation only), the Principal Reviewer's review files for Drafts 5.1 to 5.8, and the repository at **HEAD `87d8a517e70b3089fba40b811a38aa4d5e47d7cb`**. S = `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad`.

I wrote nothing to the repository or the scratchpad and ran no git write command. I used only `git show`, `git log`, `git rev-parse`, `git merge-base --is-ancestor`, `git grep` and `git diff --stat`.

---

## 1. Verdict

**ACCEPT WITH CONDITIONS.** I found no blocking defect. C-4 is correctly stated. I found no regression in C-1 to C-5 or in the curator-listed corrections, and no accidental grant of authority.

There are two conditions. Both can be met in the Principal's wording-approval and recording acts without a Draft 5.10, unless the Principal prefers text changes:

- **(a)** §16 and the "Citation of this draft" line do not clearly fit the sequence actually being followed: review first, then wording approval, then recording (finding N-1).
- **(b)** Draft 5.9 states two facts without saying as of which repository state: the "outstanding" status of incorporating the C-4 decision, and Q-6 as "AWAITING PRINCIPAL DECISION". If they are recorded word for word later, they could be false, which is the same class of defect Draft 5.9 was written to fix (N-2).

## 2. Independence disclosure

- **Reviewer:** Claude Opus 5.5 (`claude-opus-5-5`), a fresh read-only subagent with no earlier context on these drafts. I am not the author of Draft 5.9 and not the curator.
- **Launcher:** the curator (the EKS session), relaying the Principal's Q-6 decision "YES, curator relays". The Principal did not open this session.
- **Model family:** I share a model family with the author, the curator and earlier fresh-session reviewers. The Principal Reviewer (ChatGPT) is a different family.
- **Commission authorship:** the commission is the Principal Reviewer's text plus two curator scope additions, marked [CURATOR] and disclosed.
- **Commission preservation:** at HEAD the commission text exists only in the scratchpad, which is ephemeral. Commit `87d8a517e` records only a one-line summary in `.claude/sessions/2026-12-08.md`.
- **Exposure to the author's framing:** I read the author's full report, so I was exposed to how the author frames the changes. I did not rely on its verification.
- **Overall:** a fresh context is not institutional independence. This review is a fresh-context check, not an institutionally independent one.

## 3. C-4 findings

| # | Requirement | Location in Draft 5.9 | Evidence | Conclusion |
|---|---|---|---|---|
| 1 | Separate the EKS session-log record from incorporation into the G-3 decision record | header l.5; input row 6 (l.32); §5.2 "Recording status" (l.265–268); predecessor l.10 | The text says "recorded in the EKS session log … l.124, commit `25c1127a8…`" and "its incorporation into the G-3 Principal decision record … is outstanding". All three locations give the same two-part status. | **Met** |
| 2 | Recording Draft 5.9 does not imply amending the G-3 decision record | §5.2 l.268 | "recording this commission does not by itself amend that decision record." Nothing in §16 or §13.2 implies otherwise. | **Met** |
| 3 | The decision "Confirm curator reading" is preserved | §5.2 l.263; l.250–274 | The diff confirms the decision text and all C-4 substance are unchanged from 5.8. The content matches the curator reading (review of 5.6, curator note) and the session-log line. | **Met, with N-3** |
| 4 | A briefing-supplied retrieval locator is distinguished from a bare opaque identifier and flag | §5.2 l.250–253 | The text defines the two categories and states which is restricted and which is permitted. | **Met** |
| 5 | No link, path, URI, locator or excerpt for unresolved mixed or undetermined records | §5.2 l.255–261; §4.2 l.164; §4.4 l.193; §12 item 1; §17 | These are consistent across all five sections. | **Met, with N-4** |
| 6 | Critical-item visibility through the bare identifier and flag | §5.2 cases 1 and 2; l.253; l.272; §4.2 | The text says bare-identifier visibility "does not, on that ground alone, trigger the stop-and-return". The tension in earlier drafts between banning the identifier and requiring it is removed. | **Met** |
| 7 | Discloses independent searchability and that EKS is not access control | §5.2 l.253, l.271 | "the identifier remains independently searchable by anyone with repository access. EKS is not an access-control mechanism." | **Met in the commission text. Whether the briefing itself must state it is ambiguous (N-3).** |
| 8 | PKS keeps exclusive authority to classify, separate and resolve | §5.2 l.215–220, l.237, l.274, l.277; §14 | The text says "EKS gains no authority to classify, split, rewrite or resolve PKS records." | **Met** |

**[CURATOR] Repository verification, done by me at HEAD `87d8a517e`:**

- `git rev-parse 25c1127a8` gives `25c1127a80417231d9269949ffa96faf6276233d`. This matches the full hash in §5.2.
- `git merge-base --is-ancestor 25c1127a8 HEAD` succeeds, so the commit is an ancestor of HEAD.
- Commit `25c1127a8` is "docs(eks): session log line - Principal confirms C-4 reading; Draft 5.8 commissioned (EKS-118)". It changes one file, adds one line, and has hunk `@@ -121,3 +121,4 @@`.
- That line is l.124 both at that commit and at HEAD. It contains "**Principal decision (2026-12-08, answer to the curator's question): "Confirm curator reading"**".
- `git grep "Confirm curator reading" HEAD` finds only this session-log line.
- **G-3 decision record** (`docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`): its last commit is `a8b89af7b`, and it has no uncommitted changes. It contains no "curator reading", C-4 or locator text. **The decision has not been incorporated**, so Draft 5.9's status statement is accurate at this HEAD.
- **Note on l.124:** the working-tree copy of the session log has 57 uncommitted lines inserted, and the decision line sits at l.181 there. The citation is pinned to a commit, so it is correct. A bare line number in that file is fragile without its commit.

## 4. Regression matrix (C-1 to C-5 and the [CURATOR] items)

I read the full relevant sections, not only the diff. The diff shows that 5.8 to 5.9 changed only the draft-identity text, header l.5, l.10, l.21, row 6, the §2.1 Authorship row, §5.2 l.263–270, §11.1, Q-6 and §16 steps 1 and 5. I normalised the version numbers and compared the drafts to confirm this.

| Requirement | Location | Result | Evidence |
|---|---|---|---|
| C-1: selection, authority, measurement and provenance inputs kept separate | §7.1 (l.388–406); §7.2 register; §7.3 | Preserved | "exactly one primary purpose"; the only secondary purpose allowed is P; "No input combines two of S, A and M". |
| C-2: mixed and unclassified records handled safely; PKS classifies | §5.2 cases 1 and 2 and both restrictions; §4.2 l.164 | Preserved | EKS "reads a structured PKS marker; it never infers mixed status from prose". Case 2 treats the record "neither as mixed nor as proven clean". |
| C-3: pre-briefing needs, post-briefing needs and actual changed paths kept apart | IN-09, IN-10, IN-11; §7.3 l.449–453; §9.4 | Preserved | IN-10 is "never merged into IN-09". Neither IN-10 nor IN-11 may "reconstruct, tune or retrospectively improve" any arm. |
| C-4: locator restriction and bare-identifier visibility | §5.2, §4.2, §4.4, §12, §17 | Preserved | See section 3. |
| C-5: independence, workstreams, repeated tasks, clustering | §9.2 items 1–5; §9.3 last bullet; §9.6; §9.7 | Preserved | Correlated tasks are "not counted automatically". The one-workstream fact is disclosed (l.555). Q-2 is left open. |
| Current `--path` (IN-04a) vs proposed planned target paths (IN-04b); unproven IN-04b paths are never relevance inputs | §7.1 l.410–415; IN-04a and IN-04b rows; §7.3 l.452 | Preserved | The draft says `--path` "does **not** check that a path comes from an approved plan", and has the failure rule "**never** used as an item-relevance or ranking input". |
| `criticality_depends_on` conservative-superset fail-safe | §4.3 l.183–189 | Preserved | Items 1–3 are intact, including "no package item may be excluded on account of that condition". |
| Each arm has its own frozen rule identity; arms compared at one package version; package variants are not arms | §9.3 l.497–511; §9.5 l.533–534; IN-15 | Preserved | Each arm has its "own immutable, frozen rule identity". A package variant "is **not an executable validation arm**". |
| Complete reproducibility identity; a dirty or unidentified tool cannot be claimed reproducible | §6.4 l.333–359; §6.5 | Preserved | The draft says such a run "cannot be claimed reproducible from the pinned commit alone" and gives three ADR options. It prescribes no locking. |
| Recording needs a separate narrow Principal act; Q-5 not decided | §13.2; §16 step 2 | Preserved | "confers no broader G-3 write authority and does not decide Q-5". |
| Author and reviewer kept separate | header l.4, l.7; §11.1; §11.3 | Preserved | The author is "not a reviewer of its own text". Its matrices are self-assessments. |
| One primary contrast (baseline arm, comparison arm, direction) fixed before the first task | §9.2 l.478; §9.3 l.513–518; §9.6 | Preserved | "exactly one primary baseline arm and exactly one primary comparison arm". |
| One primary purpose per input (IN-06 / IN-07a / IN-07b split) | register l.429–431 | Preserved | IN-06 is "primary P only"; IN-07a and IN-07b are "primary A only"; IN-07a is "not derived by the tool from IN-06". |

**Consistency of main text, acceptance criteria, exclusions, open questions and sequence:** mostly consistent. Two editorial gaps:

- §17 has no criterion covering task-level independence (C-5) or IN-04b provenance (E-2).
- Q-6 is now stale (N-2).

Review 5.6's "point A" is carried only as "How the delivered arm relates to the primary pair is stated in the protocol" (l.516). That point says that if the delivered arm is not in the primary contrast, the report must say the primary inference compares counterfactual arms. The review of 5.7 told the author to leave this to the protocol or ADR, so leaving it there is compliant. I note it as E-3.

## 5. Authority-boundary check

Draft 5.9 does not authorise any of the following. The relevant text is §14 together with the Authority warning (l.39), §12 ("If, and only if"), §13.2 and §16:

- implementation, code or test changes;
- package curation, classification or promotion;
- a change to DEC-1 or its §7.2 contract;
- an amendment of the Session A charter;
- E-7, E-9 or EKS-122 S4–S6;
- PBDIGIT-430 replay;
- recording, staging, committing or pushing;
- design execution before the Principal's decisions.

The draft keeps these acts separate, each needing its own act:

- wording approval: "grants nothing further";
- recording: step 2;
- design authorisation: step 5;
- ADR acceptance, protocol acceptance and design adoption: step 7 and §13.5;
- implementation: §17 last line.

**No accidental grant found.** Two minor ambiguities:

- §16 step 2, "Alternatively, the Principal resolves Q-5 first and recording follows that decision", could be read as recording following automatically from Q-5. "No step is automatic" (l.808) works against that reading. This is editorial (E-4).
- §2.1 makes only the G-3 decision record governing. The C-4 decision lives only in the session log, and the commission does not state its precedence. There is no conflict, because the record is silent on locators. Incorporation (N-2) would remove the gap.

## 6. Process-sequence finding (§16)

**§16 does not clearly fit the sequence now being followed: independent review, then the Principal's wording approval, then separate recording authorisation.** It does not contradict that sequence in a way that grants authority.

- §16 numbers the re-review as **step 4**, after wording approval (step 1) and recording (step 2). Q-6 (l.775) asks only for review "before authorisation", and step 4 does come before step 5. Nothing says the steps may run in a different order, so a verbatim record would show an order different from what actually happened.
- The "Citation of this draft" line (l.21) says "any approval, authorisation **or review** of Draft 5.9 must cite it by the repository path and commit created if and when it is recorded". Read literally:
  - this review cannot comply, because no commit exists;
  - the step-1 wording approval cannot comply either, because it comes before recording by design.

  This tension predates 5.9; it is not a regression.
- The Principal's own process acts sit outside the commission's text: the Q-6 decision, and the review being launched by the curator rather than opened by the Principal. Under the draft's own §11.2 and §16 step 4, the Principal opens the review "or its launch commission is preserved". At HEAD it is not preserved in the repository.

I do not resolve this by assuming Principal authority. Section 7 gives the options.

## 7. Blocking findings

**None.**

## 8. Non-blocking findings

**N-1. Sequencing and citation (§16 steps 1–4; l.21). MATERIAL BUT NON-BLOCKING.** See section 6. Options for the Principal, without a new draft:

- in the wording-approval act, identify Draft 5.9 by its content identity, because no commit exists: SHA-256 `55686ad7e65bfd48e98f16087e4fc26f871f26ebdec388afe0b1eec5179d8d6d`, as I computed it on the scratchpad file;
- state there that the Q-6 review came before wording approval and recording;
- decide whether this review's commission is to be preserved in the repository, to satisfy §11.2 and §16 step 4.

The alternative is a narrow wording fix to l.21 and §16 step 4.

**N-2. Statements with no "as at" (§5.2 l.267; header l.5; row 6; Q-6 l.775). MATERIAL BUT NON-BLOCKING.**

- "Incorporation … is outstanding" is a fact that can change, and no HEAD is given for it. §10.3, by contrast, says "snapshot … re-verify". Line l.37, which lists the verification HEADs, was not updated for 5.9.
- Q-6 still reads "AWAITING PRINCIPAL DECISION" although the Principal decided YES (commit `87d8a517e`).
- If the C-4 decision is incorporated into the G-3 record before Draft 5.9 is recorded verbatim, the recorded text will be false. That is the same class of defect that Draft 5.8 was returned for.

Condition: either record before incorporation, or have the recording act or curator check note the status as at a named HEAD. Incorporating the C-4 and Q-6 decisions into the G-3 record is itself a separate Principal matter that no §16 step names.

**N-3. Where the searchability disclosure appears (§5.2 l.271). MATERIAL BUT NON-BLOCKING.** The two records of the decision differ:

- The curator reading that the Principal confirmed says "the **commission** discloses that the identifier remains resolvable…" (review of 5.6, curator note).
- The session-log line (l.124) and the paraphrase in the review of 5.7 say the **briefing** "states that the identifier stays searchable … and that EKS is not an access-control mechanism".
- Draft 5.9 puts this as a commission-level "Disclosure:". It requires the briefing to state only "unresolved / not established package knowledge / grants no permission" (l.259).

The draft follows the literal decision ("Confirm curator reading"), but an ADR could leave the disclosure out of the briefing output. Recommendation: the Principal states, when incorporating the decision, whether the briefing output must carry the disclosure. The ADR can carry it at no cost. This does not reopen the decision.

**N-4. The C-4 restriction versus sourced authority reporting (§5.2 l.258 vs §5.3 l.282 and IN-07b). MATERIAL BUT NON-BLOCKING; predates 5.9.**

- "The briefing provides no additional link, path, locator or excerpt" is worded at the level of the whole briefing.
- §5.3 requires task authority to be reported "with the source of each statement", and IN-07b reports the content of authority rows with a canonical path.
- A mixed record can be both a package item and the task's own authority row. D-491 is an example of that kind of row. For such a row the two channels conflict.

The safety net is §2.2: a change to an authority boundary stops the work and returns it to the Principal. The ADR should state that the restriction governs package dispositions, while the task's own authority is reported through the A channel. Otherwise it should return the question to the Principal. This mirrors point B in the review of 5.6, but in the other direction: authority reporting must not become a route around C-4, and C-4 must not suppress the task's own authority.

**Editorial:**

- **E-1:** the definition of "briefing-supplied retrieval locator" ("anything … that leads to … the record's content", l.252) could literally catch the identifier. The explicit carve-out at l.253 and l.272 resolves this.
- **E-2:** add C-5 independence and IN-04b provenance to the §17 acceptance criteria.
- **E-3:** the delivered-arm disclosure (point A in the review of 5.6) is left to the protocol, as instructed.
- **E-4:** wording of §16 step 2's "recording follows that decision" (see section 5).
- **E-5:** "baseline" means two things: the §9.3 baseline arm and the §10.1 PBDIGIT-430 baseline. The author's report records this, as instructed.
- **E-6:** row 6's "unrecorded" column now sits beside a decision that is recorded in the session log.
- **E-7:** the l.124 citation should always travel with its commit hash (section 3 note).

## 9. Final recommendation

Draft 5.9 is **ready for the Principal's wording decision**:

- its one factual correction is accurate at HEAD `87d8a517e`, as I verified independently;
- C-4 is precise and internally consistent;
- C-1 to C-5 and the curator-listed corrections are preserved;
- I found no grant of authority.

Before or at wording approval, the Principal should decide how to handle N-1 (sequencing and citation of an unrecorded draft) and N-2 (the time-dependent statements and the order of recording versus incorporation). The Principal should also note N-3 and N-4 for the incorporation step and the ADR.

None of these requires a Draft 5.10 unless the Principal chooses text fixes. This review approves nothing and authorises nothing. All approval, recording, design and implementation authority stays with the Principal.

Key paths:
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/sessions/2026-12-08.md` (l.124 at `25c1127a8` and HEAD)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` (last commit `a8b89af7b`; decision not incorporated)
- `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad/draft59/draft59.md`
