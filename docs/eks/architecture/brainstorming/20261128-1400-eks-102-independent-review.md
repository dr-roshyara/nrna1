# EKS-102 — investigation report: independent review (verbatim)

- **Recorded by:** the report's author, verbatim from the reviewer's returned text. The reviewer was read-only and wrote no repository file.
- **Reviewer:** a fresh-context `kos-theory-reviewer` subagent. It is the same model family as the author, not a human, and was not given the session transcripts.
- **Subject:** `docs/eks/architecture/brainstorming/20261128-1300-eks-ai-communication-investigation.md`, commit `38b4f658b`.
- **Verdict:** **ACCEPT WITH CHANGES.** 7 MAJOR (CR-1 … CR-7), 8 MINOR, 2 NIT, no BLOCKER.
  - **Decidable now:** the diagnosis; no new EKS capability; EKS-101 next; the "not recommended" list; D in principle, with corrected scope.
  - **Not decidable as written:** E and the §8 B thresholds.
- **Author's spot-checks** (confirmed against the sources):
  - **CR-1:** `bounded-contexts.yaml` maps `app/Contexts/Elections` and `app/Domain/Election`, not `app/Contexts/Election`, which exists.
  - **CR-6:** `app/Contexts/Organisation/Application/PersonRecord.php` does not exist.
  - **CR-2:** S-4 plan l.22 cites and paraphrases D-388.
- **The author's disagreements:** none.
  - The review corrects the report's central example: D-388 and D-405 were cited by the plan and misapplied. That is **application fidelity**, not a retrieval failure.
  - Recommendation E would remove the refusal record that EKS-100's E-4 and the EKS-99 hold depend on.
- **Commission rule:** stop after the investigation and review. **No revision of the report was started.**
- **Harness note:** the reviewer's returned text was flagged by the tool harness for an instruction-shaped pattern, because it mentions parsing `.claude/settings.json` (read-only). It contains no directive to the author, and the text below is unchanged.

---

## Independent review: EKS-102 investigation report (`docs/eks/architecture/brainstorming/20261128-1300-eks-ai-communication-investigation.md`, commit `38b4f658b`)

### 1. Verdict: ACCEPT WITH CHANGES

The report's main diagnosis holds up, and on the evidence it is if anything stronger than the report says:
- EKS is not the channel through which the agent gets architectural knowledge.
- `--ref` only answers for decisions held in a package (confirmed in the code and by re-running the probes).
- No new EKS capability is justified yet.

The three recommendations the Principal is asked to act on are weaker than the diagnosis:
- **D** understates its own scope. Five of the 15 `app/Contexts` folders are unmapped, not four (`Election` is missing), and the fix is a context-map decision, not a simple data fix.
- **E**, as written, removes the briefing log's refusal record. EKS-100's column E-4 and the Principal's EKS-99 hold criterion both depend on that record.
- **§8, the threshold for B:**
  - Leg (a) cannot be measured with the approved column E-12(f).
  - Leg (b) counts the wrong thing. Both misapplied decisions (D-388, D-405) were already cited in the S-4 plan, so they were not retrieval failures. Leg (b) may also already be met by the S-4 transition row.

**What the Principal can decide now:**
- "No new EKS capability yet."
- "EKS-101 next."
- "Not recommended: more packages as the general answer, MCP/API, L3."
- D in principle, once its scope is corrected.

**Not decidable as written:** E and the §8 thresholds. There is no BLOCKER; the corrections are bounded.

### 2. Evidence verification

| Claim (report §) | Result | Evidence |
|---|---|---|
| Briefing ids and outcomes: a367257c ok, 0aa6f90f ok, 7b0bfc6f MISSING_PACKAGE, 4a871d5c UNRESOLVED_PATH (§2.1) | **Verified** | `briefing.jsonl` has 6 lines. Two of them (21:07:43Z) were written before A′ was activated. The report's times differ from the log by 1 s (log: 21:54:22, 07:17:53, 10:09:01) |
| The plans' `Engineering briefing:` lines (§2.1) | **Verified** | 2247 l.6, 2254 l.6, 0818 l.6, 0838 l.8 (same refused id), 1103 l.6 (skip: "not a product change … no package covers Deliberation") |
| The plan was written 52 s / 55 s after each briefing | **Consistent** | The plans are named 22:47 and 22:54 (+01:00); the commits were 22:47:56 and 22:55:24 |
| A′ activated at 21:43Z | **Verified** | `a589db3f8` at 22:43:16 +01:00 |
| The reminder hook fired at 07:18 and 07:39 | **Consistent** | The hook's matcher is ExitPlanMode or Write; the plans were created at 07:18Z and 07:38Z |
| S-3 was refused `UNRESOLVED_PATH` | **Verified, but see CR-6** | The requested path, `app/Contexts/Organisation/Application/PersonRecord.php`, does not exist. This was a probe run during Q&A, not a plan gate |
| 15 folders under `app/Contexts`; Identity, Organisation, Platform and ReferenceGeography have no `code_path` (§2.4, §6 D) | **Wrong** | `app/Contexts/Election` (100 PHP files) is also unmapped. The schema has `Elections` and `app/Domain/Election` only. The log line at 21:07:43 already shows `app/Contexts/Election/X.php` refused with UNRESOLVED_PATH, and my probe reproduces it. So 5 of 15 are unmapped and 10 are mapped |
| 11 mapped contexts (§7) | **Verified** | 11 entries have a `code_path`. One of them is `app/Domain/Election`, so only 10 are `app/Contexts` folders |
| Decision record: 444 rows (D-1…D-444) | **Mostly verified** | 444 numbered rows at `b43fa9c1c`, plus 4 suffixed rows (D-1a, D-1b, D-1c, D-84a) = 448 |
| "Uniform `\| D-n \| text \| basis \|`" | **Partly wrong** | The §1 table has 4 columns. The third column's header varies (Capacity / date, Source, Provenance). 13 rows have extra cells |
| 1 682 references between rows | **Wrong** | That number counts every `D-\d+` substring in the rows, including each row's own id and the endings of PD-, GD- and TDD- tokens. Cross-row references are about 1 117 (word-bounded, own-id cell excluded) |
| 78 rows with amend/supersede/replace/withdraw/revoke wording | **Verified as a wording count** | My regex gives 78. §5 overstates it (CR-11) |
| 26 say DEFERRED | **Verified only case-insensitively** | 5 rows have upper-case "DEFERRED"; 26 contain "deferred" in any case |
| Header "PROPOSED … Not accepted, not ratified" (K-1) | **Verified** | Line 3 |
| P3b-1 authorised by D-425, deferred by D-426 | **Verified** | |
| Pilot package holds 16 decisions; D-388 and D-405 absent | **Verified** | The critical list in `briefing.jsonl` has 16 ids. Neither D-388 nor D-405 appears anywhere in the package (43 D-ids are mentioned in its text) |
| The package is 16 record commits behind | **Stale** | 16 is copied from the EKS-99 rev-3 review (E-16, at D-442). At the baseline `b43fa9c1c` it is 19 commits and 19 rows behind (pinned at `4d165e7d9` = D-425) |
| `--ref` resolves only decisions held in a package | **Verified in code and by re-running** | `domain/briefing.py:204` (`holds` matches item ids only) and :414-438. My probes: D-388 and D-405 → UNRESOLVED_REFERENCE; `--context governance` → MISSING_PACKAGE; Organisation and Identity paths → UNRESOLVED_PATH; D-160 → briefing |
| D-388 was misapplied (S4-2), confirmed by D-440 (1) | **Verified, but the report misses context (CR-2)** | S4-2 itself says "the tension lies between D-439 and D-388". The S-4 plan cites D-388 at l.22, 36 and 45 |
| 16 hooks; no `.mcp.json` | **Verified** | 16 commands under 11 matchers; `.mcp.json` is absent and no file with "mcp" in its name is tracked |
| ReferenceIntegrity reads markdown table rows behind a port (PHP) | **Verified** | `Application/DocumentTableReader.php`, `Infrastructure/MarkdownTableReader.php` |
| 141 subagent calls; 11 questions; 0 lookups; developer excerpt | **Not verifiable (transcripts)** | 22+25+24+35+35 = 141 adds up. The times do not contradict the repository. The "0 lookups" classification is a judgement (CR-7) |
| Window ends "~11:20Z" | **Inconsistent** | The report was committed at 10:25:08Z, so this is probably local time (CR-13) |

### 3. Assessment of §4, §5, §6 and §8

**§4, the case classification:**
- **GB-4 as coverage:** correct.
- **Forum as a correct skip:** correct.
- **S-3 as PKS routing:** correct, but it is a probe, not a gate.
- **D-388 as retrieval/coverage: misclassified.** The S-4 plan quotes and paraphrases D-388 (l.22: "add only for members with no recorded membership…"). The "held, different facts" outcome was lost in that paraphrase and in D-439 T-4, a decision row the Principal approved. That makes it an application-fidelity problem (a lossy paraphrase and a conflict between decisions), not a retrieval failure. It was caught by independent review. The report's own [H] half-concedes this.
- **S4-1 is missing from the report.** D-405 says "Consumers (S-4) carry the reason unchanged". The S-4 plan cites D-405 at l.22 and l.38, and the implementation still dropped the reason (confirmed by D-440 (3) and D-441). This is the same class of problem.
- **"Process cost: repeated attempts" is overstated (CR-6).** Only one dead-end attempt required by A′ was observed (GB-4). The same refusal id was then reused in two plans.

**§5, the test of why packages exist (C-6):**
- The recorded rationale is correctly sourced: S2 says there is no status column, supersession is prose only, and K-1 is unresolved.
- "[V] the data confirms this risk: 78 rows amend or supersede" overstates what was measured. 78 is a count of wording, and S2 (row 5) itself records a false positive from exactly this kind of textual scan, concluding "prose detection is unreliable". The window also contains no observed case of an agent misled by an amended or deferred row. So the data shows the precondition, not harm that occurred.
- The [I] that the rationale "does not argue against lookup if lookup shows status and citing rows" is reasonable. Two caveats: the rows that cite a decision are not the rows that supersede it, and the observed errors happened while the agent had the decision in hand. Lookup does not address that failure mode.

**§6, the options comparison: mostly fair, with a slight tilt against A.**
- The D-388 case is cited against A, but it is just as much evidence of a curation gap: a Membership decision the Membership package left out.
- The "revisions 1…3.5" cost is the first-ever contract and package (a learning cost), not the cost of each later package.
- B's "evidence for" leans on the D-388 case, which CR-2 removes.
- "No new capability yet" is **supported, not evasive**, and arguably more strongly than the report argues.
- D's "no knowledge gained by itself" is correct for briefing content. A schema change would let knowledge cards be tagged with these contexts, and turns S-3-type refusals into MISSING_PACKAGE refusals that name the context. Under E those refusals would never occur (CR-5), which removes D's stated benefit.

**§8, the recommendations:**
- **D:** the scope is wrong (5 folders, not 4). It is also not just data: three homes for "election" (`Election`, `Elections`, `app/Domain/Election`) need a context-map decision. It is not "needed under any option": lookup by decision id or text does not need path routing.
- **E: conflicts with approved instruments.**
  - It conflicts with EKS-100's E-4 column (source: `briefing.jsonl`) and with EKS-100 plan A-5: "Task rows will show whether MISSING_PACKAGE actually hurt (E-4)". That is the evidence the EKS-99 hold depends on.
  - It replaces a refusal recorded by the machine with a skip asserted by the agent, against the report's own §2.2 finding that self-reports are unreliable.
  - It requires the agent to resolve the context itself. The S-3 case shows the agent can get the reason wrong.
  - It drops A′ step 3's guard, "do not invent architectural answers for that scope; ask, or consult the governing record". GB-4 plan l.10 visibly honoured that guard.
  - It saves about one CLI call per uncovered task.
- **B, threshold (a):** E-12(f) as approved is "only if the plan or review states it; otherwise not available". The S-4 transition row records (f) = not available, although the report says two discovery subagents ran for it. (f) also cannot isolate "decision lookup". As written, (a) can essentially never be met.
- **B, threshold (b):** it counts misreadings, which retrieval would not prevent. It does not say whether transition rows count. If they do, S4-1 and S4-2 together already make two confirmed misreadings of decisions outside any package.

**Constraints:** respected. Nothing was enacted, and my probes wrote only to the scratch observation file. Retrieval, proposal and decision are kept apart. Feedback never writes authority.

### 4. Findings register

| ID | Sev. | Class | Finding |
|---|---|---|---|
| CR-1 | MAJOR | factual error | 5 of 15 `app/Contexts` folders are unmapped, not 4: `app/Contexts/Election` (100 PHP files) is also unmapped. Shown by the `briefing.jsonl` refusal at 21:07:43 and by re-running the probe. Affects §2.4, §6 D and §8.1. The error is inherited from plan §0 |
| CR-2 | MAJOR | architectural deficiency | The D-388 case is classified as retrieval/coverage, but the S-4 plan cites and paraphrases D-388 (l.22, 36, 45). S4-2 itself places the tension between D-439 T-4 and D-388. The correct class is application fidelity or a decision conflict, caught by review. This removes B's main "evidence for" |
| CR-3 | MAJOR | inconsistency | S4-1 (D-405, outside any package, cited in the S-4 plan at l.22 and l.38, confirmed by D-440 (3) and D-441) is not mentioned. Together with S4-2, threshold (b) is arguably already met by the S-4 transition row. The report does not say whether transition rows count |
| CR-4 | MAJOR | architectural deficiency | Threshold (a) cannot be measured with the approved E-12(f) column: it is plan- or review-stated only, and the S-4 row = "not available" despite the subagents. (f) does not distinguish decision lookup. The denominator and the decision point are unstated |
| CR-5 | MAJOR | architectural deficiency | E would erase the `briefing.jsonl` refusals that EKS-100 E-4 and the EKS-99 hold criterion depend on. Changing it during the observation would confound the cohort. It relies on an agent-asserted context and reason, drops A′ step 3's "do not invent; consult the governing record", and leaves D's refusal benefit unused |
| CR-6 | MAJOR | factual error / overclaim | The process-cost evidence is overstated. There was one dead-end attempt required by A′ (GB-4), with its id reused in two plans. The Forum case was a skip. The S-3 refusal was a probe during Q&A on a non-existent path, and the S-3 plan is outside the window. "Repeated attempts", "3 of 4 product contexts" and §1's "four attempts in real work" overstate this |
| CR-7 | MAJOR | labelling | "[V] no question a knowledge system could have answered" is the AI's classification of the Principal's questions. That is the judgement EKS-100 reserves for the Principal (P-6, "never filled by the AI"). It should be [I], marked for Principal confirmation. It is load-bearing in §6 and §7 |
| CR-8 | MINOR | factual error | "1 682 references between rows": about 1 117 cross-row references. The larger figure includes each row's own id and PD-, GD- and TDD- substrings |
| CR-9 | MINOR | factual error | "16 record commits behind" is a stale figure. It is 19 at `b43fa9c1c` (D-425 → D-444) |
| CR-10 | MINOR | factual error | 444 rows plus 4 suffixed rows (D-84a "Amends D-84"). The table form is not uniform (4-column §1, varying third-column header). "26 say DEFERRED": 5 in upper case, 26 case-insensitive |
| CR-11 | MINOR | overclaim | §5 "[V] 78 rows amend or supersede others" is a wording count. S2 records a false positive from such a scan, and no harm was observed in the window. It should be [I] |
| CR-12 | MINOR | overclaim | §2.2: exactly two subagents were described as "Inventory", both after the 09:02 summary, and the developer counted two. Only "every attempt was refused or skipped" is shown wrong |
| CR-13 | MINOR | factual error | The window end "~11:20Z" is after the report's own commit (10:25:08Z). It is probably local time |
| CR-14 | MINOR | overclaim | D is called a "data change" that is "needed under any option". It is in fact a context-map decision (the three election homes, Platform, ReferenceGeography) that also changes the knowledge-lint vocabulary, and B does not need it |
| CR-15 | MINOR | optional improvement | Option A is slightly tilted against: the D-388 omission is also a curation gap, and the revision count reflects a first-time cost |
| CR-16 | NIT | inconsistency | §2.1 times differ from `briefing.jsonl` by 1 s. The report should say which clock it uses |
| CR-17 | NIT | labelling | "Instructions that give answers are used" (the classifier) is [I]. The mandated briefing was also invoked every time it was required |

### 5. Draft Principal decision text (enacts nothing)

> **Principal decision on EKS-102 (draft).**
> (1) The investigation's diagnosis is accepted. EKS is not the agent's knowledge channel today. `--ref` is limited to package-held decisions. **No new EKS capability is commissioned.**
> (2) **D is accepted in principle.** The author corrects the scope to five unmapped folders (Identity, Organisation, Platform, ReferenceGeography, **Election**). The schema change is prepared as a context-map proposal (owner, key and code_path per folder, including the Election/Elections/`app/Domain/Election` question) for a separate decision. It is not applied now.
> (3) **E is not adopted while EKS-100 is running.** The A′ attempt and its refusal record stay, because E-4 and the EKS-99 hold depend on them. Any A′ change is reconsidered at EKS-100's close and must keep the step-3 guard ("do not invent; consult the governing record").
> (4) **The B thresholds go back for re-specification** using only EKS-100's approved columns. (a) is replaced by a measurable criterion, for example E-10 or E-12(b) entries for decision lookup plus P-6 = yes from the Principal. (b) counts only confirmed misreadings of decisions **the plan did not cite** (a retrieval failure, from E-5 and the plan text). The report must state whether transition rows count, and the cohort size at which B is decided.
> (5) The report corrects CR-1 … CR-13 in a revision and records this review verbatim.
> (6) EKS-101 proceeds next, as ordered.

### 6. Independence declaration

- I am Claude (Opus 5.5), the same model family as the report's author, and not human. I hold no stake in the report.
- I worked read-only. I made no repository writes and ran no state-changing git commands. Scratch files are only under `/tmp/eks102-review/` (`obs.jsonl`, the record snapshots `rec-*.md`, `count.py`).
- The repository's `briefing.jsonl` still has 6 lines. The `test-presence.jsonl` modification was already there before I started.
- **Commands run:**
  - `git log`, `show`, `rev-list` and `ls-files`;
  - grep, sed and `python3` counting over the decision record at `b43fa9c1c` and `38b4f658b`;
  - `eks_path.py briefing` with `--observations /tmp/eks102-review/obs.jsonl`: 7 probes;
  - parsing of `.claude/settings.json`.
- **Read:**
  - the report, its plan and backlog item;
  - the EKS-100 plan (§11, §12) and the observation document §4;
  - the five plans in the report's traceability, plus the 1130 plan header;
  - `bounded-contexts.yaml`, the pilot package, the S4 review, the D-388/405/425/426/440 rows and the record header;
  - the S2 contract excerpts;
  - `domain/briefing.py`, `briefing_reminder.py` and `plan_briefing.py`;
  - EKS-76 OG-1 and OG-6;
  - the ReferenceIntegrity listing.
- **Not read:** session transcripts, `.env*`, keys or credentials, `storage/**`, `P3B-HOLDOUT-*`, KnowledgeOS sealed, hold-out or quarantine lanes. Every transcript-based claim was judged only for consistency with the repository.
