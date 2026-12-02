# Decisions — the Principal's words and what they settle

*Append-only. Each entry quotes the Principal verbatim, then states its effect. The RPA records decisions here; it makes none.*

## D-01 · 2026-11-28 · Restart under the rulebook

- **The Principal:** "we have to work from start. first read the rule book : …/Rules.md", then "read and update accordingly", with the revised rulebook (version 2).
- **Effect:** `Rules.md` replaced by version 2. Version 1 is kept at `_archive/2026-11-28-pre-rulebook-v2/00_workspace_management/history/Rules-v1-20261128-superseded.md`.

## D-02 · 2026-11-28 · Rulebook in force; archive; RPA recommendations adopted

- **The Principal:** "yes, in force; archive old contents; follow your recommendations".
- **Effect:**
  1. **`Rules.md` (version 2) is in force for this workspace.**
  2. **The old contents are archived, not deleted,** in `_archive/2026-11-28-pre-rulebook-v2/`: 35 files, including RA001, the tier-1 design and prompts, the old tools and BATCH001–004 at about 3,500 lines. They are history only and not part of the current method.
  3. **The RPA's recommendations, adopted:**
     - **Rulebook heading:** "Rules 1–14" corrected to "Rules 1–16", the number of rules the text contains. No rule text changed.
     - **Layout:** one folder per research record, `research/R0001/`, holding the four Rule 11 artefacts:
       - `chatgpt-analysis.md` (A);
       - `rpa-verification.md` (B);
       - `R0001.md`, the consolidated record, with the source and provenance record (C and D) in its first section;
       - `challenge-NN.md` and `revision-NN.md` for each review round.

       Also `batches/` (generated), `index/` (allowed list, batch ledger, research index, decisions) and `knowledge/` (the K-series, created only when the first K document is justified, per Rule 14.5).
     - **Work across sources:** an R record covers only its own source (Rule 7). Analysis that spans several sources goes into a **cross-source research record, `RX0001`, in `research/cross-source/`**. It keeps its own provenance and never replaces the per-source R records. This is the RPA's proposal, recorded for the Principal's review; Rule 7 does not cover it.
     - **Batch files** are not committed (`.gitignore`). They copy corpus text that is already in the repository; the ledger records their sha256.
     - **Missing metadata (Rule 2):** recorded as "not available", never guessed. The allowed list supplies ID, path, sha256 and a timestamp.

## D-03 · 2026-11-28 · Rulebook version 3

- **The Principal:** "read analyse and update the rule book", with ChatGPT's "Gap Analysis (Round 2)", G-01 to G-25.
- **Effect:**
  - `Rules.md` is now **version 3**: Rules 1–16 unchanged, plus Part VII (Rules 17–30, Protocol A: S → R), Part VIII (Rule 31, Protocol B: R → K) and Appendix A (glossary);
  - version 2 is kept at `index/history/Rules-v2-20261128.md`;
  - all 25 gaps are dispositioned in `index/rulebook-v3-gap-disposition.md`: none rejected; seven accepted with refinements and one in part, via the RPA's refinements DR-1 to DR-9;
  - **the Principal may strike or amend any new rule;**
  - the ChatGPT instruction is now version 2, and the research index has stage and disposition columns.

## D-04 · 2026-11-28 · Rulebook version 3.1 and instruction version 3

- **The Principal:** "read …/brainstorming/update_rules.md and update the rules". That file is ChatGPT's review of `Rules.md` v3 and of the instruction v2.
- **Effect:**
  - `Rules.md` is now **v3.1**: Rules 20–28 revised and Rule 31.2 clarified; all other rules unchanged (checked against v2 and v3);
  - the ChatGPT instruction is now **v3**, which asks for a fresh ChatGPT conversation for corpus study;
  - all 27 review points are accepted, four with refinements (RF-1 to RF-4), in `index/rulebook-v3.1-review-disposition.md`;
  - v3 of the rulebook and v2 of the instruction are kept in `index/history/`.

## D-05 · 2026-11-28 · One source end to end first: S0001 → R0001 → K0001

- **The Principal:** "our aim ws SOOO1->R0001->K0001", after asking "why do we need BATCH001 now ?".
- **Effect:**
  1. **The first cycle takes S0001 through the whole pipeline:** Protocol A (R0001: analysis, verification, consolidation, challenge, revision, Principal disposition), then Protocol B (K0001).
  2. **ChatGPT is given only the source under study.** `batches/BATCH001-S0001.md` is an exact extract of BATCH001 (90 lines; content sha256 checked against the header and the ledger). BATCH001 stays the packaging record under Rule 1. Instruction v3's "How to use" says this.
  3. **K0001 from a single R record (RPA note on the rules).** This is allowed, but it needs these steps:
     - R0001 must first receive the disposition "Approved for knowledge-development consideration" (Rule 28.2);
     - K0001 is then proposed with its evidence and boundary, and the Principal approves its creation (Rule 31.1);
     - its contributions are assessed (Rule 31.2);
     - **its status will be "initial synthesis", from one source**, because Rule 14.3 expects K documents to synthesise several R records over time (Rules 14.5, 31.5).

     The detailed K method deferred by Rule 31.7 is written at that point, from this first case, for the Principal's approval.

## D-06 · 2026-11-28 · Order follows the allowed list; numbers are lineage keys

- **The Principal:** "one thing we dont have  the batch file starting form S0001 but the notation is random. so R and K notation is also random  same as S." The Principal attached the list's first row (`S0042 · docs/knowledgeos/README.md`) and copied the original list to `batches/CORPUS-ALLOWED.tsv`. That copy is identical to `index/CORPUS-ALLOWED.tsv`; `batches/` is not committed.
- **Finding:**
  - [V] `CORPUS-ALLOWED.tsv` is **chronological**, sorted by date and then source ID, as its generator states. It starts with S0042; S0001 is the 1,405th row.
  - The RPA's first BATCH001 had re-sorted by source ID. **That was wrong.**
- **Effect:**
  1. The source-ID-ordered BATCH001, its S0001 extract and its ledger row are **archived** in `_archive/2026-11-28-batch001-source-id-order/`.
  2. `tools/build_batch.py` now **keeps the list's order** (tested). **BATCH001 is rebuilt:** 9 sources, 2,503 lines, sha256 `21f6c486…`: S0042, S0066, S0081, S0083, S0086, S0085, S0084, S0098, S0186.
  3. New `tools/extract_source.py`, which makes checked single-source extracts. **`batches/BATCH001-S0042.md`** has 19 lines.
  4. **`Rules.md` v3.2:** Rule 19 sets the order to the list's own order; the new Rule 31.8 makes numbers **lineage keys** (S0042 → R0042 → K0042) with a cardinality rule:
     - an R record founds at most one K domain;
     - more topics from that record are `K0042.01` and so on;
     - contributions to other domains do not renumber them.
  5. **D-05's first cycle is now S0042 → R0042 → K0042.**
- **RPA notes:**
  - S0042 is the corpus `README.md` (19 lines). It is a small first source, but it is the list's first.
  - **BATCH001 includes S0066 and S0083–S0086,** which an earlier ChatGPT conversation has already analysed (archived RA001). Those studies must take place in a fresh conversation (Rule 21.4).

## D-07 · 2026-11-28 · Follow the source, one at a time; no batches; the original list

- **The Principal:** "we must follow the source.", then "remove BATCH001 we dont need that", then "keep …/batches/CORPUS-ALLOWED.tsv ias orginal source of source id".
- **Effect:**
  1. **One source at a time, in the list's order**, starting with S0042 (Rule 19, `Rules.md` v3.3).
  2. **BATCH001 is removed.** Its file and the S0042 extract were deleted; they were generated and can be rebuilt. The batch tools (`build_batch.py`, `extract_source.py`, their test) and the batch ledger are archived in `_archive/2026-11-28-batches-removed/`; the earlier source-ID-ordered build is in `_archive/2026-11-28-batch001-source-id-order/`.
  3. **New tool `tools/package_source.py`** (4 tests). It packages the next source in list order, or a named one, as `batches/Sxxxx.md`, checked against the list's sha256, and records it in `index/source-ledger.jsonl`. **S0042 is packaged**: 19 lines, package sha256 `3516fd71…`.
  4. **`batches/CORPUS-ALLOWED.tsv` is the original source-ID list,** the single copy the workspace uses. The RPA's duplicate `index/CORPUS-ALLOWED.tsv` (byte-identical) was removed. `.gitignore` keeps the list in git and keeps the generated packages out.
  5. **Rulebook v3.3:** Rule 19.4 (one-source packages) and Rules 17.1, 20 and 23.1 now refer to the package and the original list. Rule 1's multi-source batch is not used; it is a "normally" provision, and the Principal directs otherwise. **Instruction v3.1** asks for the one source package.

## D-08 · 2026-11-28 · ChatGPT receives the original source file

- **The Principal:** "chatgpt has only webbased access. so we must upload the orgianl file docs/knowledgeos/README.md", then "you must underestand that chatgpt does not have access to computer . its web based system we must upload docs/knowledgeos/README.md".
- **Effect:**
  - for each source, the Principal **uploads the original file**, unchanged, to ChatGPT, and types the **source identification line**: `Sxxxx · path · sha256 …`;
  - ChatGPT cites the file's own line numbers (line N is `LNNNN`);
  - the RPA keeps the line-numbered package `batches/Sxxxx.md` **locally, for verification only**. Its line N is line N of the original (checked for S0042: identical after removing the prefixes);
  - instruction v3.2 says this; Rules 19.4, 20 and 23 stand, the package being the RPA's verification copy.

## D-09 · 2026-11-28 · No copies: the original file, issued one at a time

- **The Principal:** "if you want to write S0001.md in the batch, you must write yourself. but why do we need it ?", then "update all prompt and everything yourself …/batches/CORPUS-ALLOWED.tsv is the source of ids and file name".
- **Effect:**
  1. **No source copies.** `batches/S0042.md` was deleted (generated). `tools/package_source.py`, its test and the package ledger are archived in `_archive/2026-11-28-source-packages-removed/`.
  2. **New tool `tools/next_source.py`** (5 tests). It issues the next source in the order of `batches/CORPUS-ALLOWED.tsv`, or a named one, checks the original file's sha256, records it in `index/source-ledger.jsonl`, and prints **the file to upload** and **the identification line to type**. **S0042 is issued.**
  3. **`batches/CORPUS-ALLOWED.tsv` is the single source of source IDs and file names.**
  4. **The RPA verifies against the original file:** line N is `LNNNN`, after its sha256 is confirmed against the list.
  5. **`Rules.md` v3.4** (Rules 17.3, 18.2, 19.4, 20.1, 20.2, 20.5, 20.6, 23.1, 27.4, Appendix A) and **instruction v3.3** say this; the README and research index are updated. Earlier versions are in `index/history/`.

## D-10 · 2026-11-28 · Source dependency gate

- **The Principal:** "analyse and update the rule for chatgpt", with ChatGPT's failure analysis (it studied a README without its four essential diagrams) and its proposed gate.
- **Effect:**
  - `Rules.md` **v3.5**: new Rule 20.0, the dependency gate (identify, classify, locate; stop if an essential artifact is missing; or a limited study by direction), and Rule 20.2 item 7;
  - instruction **v3.4**: the gate comes before the readiness declaration;
  - **RPA refinement:** an essential artifact may be another corpus source (it keeps its own S and R identity, and its use is recorded in both) or lie outside the list (it needs the Principal's decision, Rule 17.1).

## D-11 · 2026-11-28 · The Principal saves ChatGPT's output

- **The Principal:** "you create the file name S00042-chatgpt.md, i save the output in it and say you continue. so that you dont have to verify and save the content." The RPA reads "S00042" as S0042.
- **Effect:**
  - Rule 26.1 (v3.6) and the instruction's RPA notes changed accordingly;
  - `tools/next_source.py` creates the empty `research/Rnnnn/Snnnn-chatgpt.md` when it issues a source;
  - R0042's `chatgpt-analysis.md` is renamed to `S0042-chatgpt.md`, with its content unchanged.

## D-12 · 2026-11-28 · Two files per source

- **The Principal:** "S00042-chatgpt.md is chatgpt file. R00042.md is your file. … if you need find the difference then you compare both. so we can remove rpa-verification.md".
- **Effect:**
  - per source: `Snnnn-chatgpt.md` (ChatGPT's) and `Rnnnn.md` (the RPA's own work, not restating ChatGPT's);
  - `rpa-verification.md` is removed (kept in `history/`);
  - **R0042 rewritten as v2**, about 40 lines; v1 is in `research/R0042/history/`;
  - Rules 26.3 (v3.7) and the instruction's RPA notes changed accordingly.

## D-13 · 2026-11-28 · Entry points, source discovery, knowledge over inventory

- **The Principal:** "read , analyse and follow the prompts , update the rules accordingly", with ChatGPT's correction prompt.
- **Effect:**
  - `Rules.md` **v3.8**: Rule 20.0 gains the entry-point rule and the mandatory sequence A–E, in which the RPA locates and reads the referenced files itself; Rule 23.7 adds multi-artifact locators; Rule 26.6 adds "knowledge, not inventory", proposal status, and the C4 compliance test;
  - instruction **v3.5** has the same rules for ChatGPT, which asks for the files because it cannot reach the repository;
  - **the prompt names the C4 README "S0042"; it is S0081.**

## D-14 · 2026-11-28 · S0083–S0086 closed under R0081; next S0098

- **The Principal** (pasting ChatGPT's closure assessment, in answer to the RPA's question): "Record S0083–S0086 as completed under R0081 and proceed to S0098."
- **Effect:**
  - S0083, S0086, S0085 and S0084 are recorded in `index/source-ledger.jsonl` with `covered_by: R0081`; they get no separate R records;
  - R0081 is kept as the accepted research record, **not as architecture ratification**;
  - its v2 design hypotheses go to a separate architecture review and PO/ARB process;
  - **S0098 is issued** (list position 8).

## D-15 · 2026-11-28 · What "next" means

- **The Principal:** "next means you create Sxxxx-chatgpt.md file and display the name of file here."
- **Corrected by the Principal, same day:** "not the name of S0098-chatgpt.md but the original corpus file name."
- **Effect:** on "next", the RPA runs `tools/next_source.py`, which creates the next empty `research/Rnnnn/Snnnn-chatgpt.md` in list order, and **shows the original corpus file name**: the path to upload, from `batches/CORPUS-ALLOWED.tsv`.

## D-16 · 2026-11-28 · R0098 closed; research index completed

- **ChatGPT's review of R0098** (pasted by the Principal): "R0098 — ACCEPTED AS A RESEARCH RECORD"; no reopening; add R0066 to the research index; wait for the instruction before S0186.
- **Effect:**
  1. R0098 is closed as a research record. It establishes theory candidates, not ratified architecture, not authorisation to change the workflow engine, and not Increment 2 enforcement.
  2. Law 8 (layers of authority) is kept as a conceptual model only; no layered, component or bounded-context architecture is derived from it.
  3. *Authority is recorded, never inferred* (R0042, R0066, R0098) stays a candidate theory, to be tested against later sources.
  4. R0066 is added to `index/research-index.md`; its findings are unchanged.
  5. S0186 is not issued until the Principal says "next".

## D-17 · 2026-11-28 · "next" commits the last research folder first

- **The Principal:** "add in the rule that when i write next first you commit the last folder Rxxxx then create next"
- **Effect (Rule 19.4):** on "next", the RPA first commits the previous `research/Rnnnn/` folder with the index and decision files it changed (workspace only), then runs `tools/next_source.py`. If the last record is not yet written, the RPA writes it before committing.
- **Note:** the workspace had never been committed. The first such commit therefore carries the whole workspace (rules, prompts, tools, index, R0042, R0066, R0081, R0098, R0186).

## D-18 · 2026-11-28 · ChatGPT reviews each record; "review" updates it

- **The Principal:** "after you create Rxxxx.md , you do one more thing. create Rxxxx-chatgpt-review.md file and I save the review there. then i write you the word review after saving the review. you read the review and update your Rxxxx.md based on the review."
- **Effect (Rule 26.7):** three files per source. After writing `Rnnnn.md`, the RPA creates the empty `Rnnnn-chatgpt-review.md`; on "review", it reads the review, checks it against the sources, and updates `Rnnnn.md` (accepted points worked in; rejected points explained to the Principal).

## D-19 · 2026-11-28 · The RPA commits; the write guard gets one narrow exception

- **The Principal:** "you should commit the previous reserach folder yourself before we start the next"; chose "Amend the guard".
- **Effect:** `.claude/scripts/session-write-guard.py` allows `git add` / `git commit` only as `git add|commit … -- <paths>` with every path inside this workspace; `-a`, `-A`, `-u`, `--amend`, `-C` and paths outside stay denied, as do all other git writes. Tested on 11 cases.
- The RPA commits the last research folder itself on "next" (Rule 19.4).

## D-20 · 2026-12-02 · Rulebook v3.9: one artefact model

- **The Principal:** "analyse what chatgpt wrote and follow prompt instructions and suggestions if you agree … implementation is always tdd first approach", with ChatGPT's evaluation of v3.8.
- **Effect:** only P0, as ChatGPT recommends. Rule 11 maps logical artefacts to files. Rules 9, 10, 26.3, 26.7, 28.1, 28.4 and Appendix A agree with it; sub-rules are put in numeric order.
- **Test first:** `tools/check_rules.py` failed 9 of 9 checks on v3.8 and passes 9 of 9 on v3.9. Only the ten intended lines were removed.
- **Open for the Principal:** P1-3, P1-4, P1-6, P2-5 and P2-8, and the dispositions of the 17 records that have none. See `index/rulebook-v3.8-review-disposition.md`. Version 3.8 is in `index/history/Rules-v3.8-20261128.md`.

## D-21 · 2026-12-02 · Knowledge extraction is the primary objective (Rulebook v3.9)

- **The Principal:** the same instruction as D-20, with two further replies from ChatGPT: "is the rulebook research-oriented" and "is knowledge extraction the duty of the Professor and the RPA".
- **Effect:** v3.9 states the primary objective of corpus study after the fundamental principle, adds ChatGPT's primary duty and the RPA's corresponding duty to Rule 9, and removes no existing duty.
- **Changed from ChatGPT's wording:** the role is still called "ChatGPT", not "Professor", because the manual-theory lane already uses "Professor" for another role. Verification and critique "serve" the objective, and the rule adds that they "remain required (Rules 10, 12)", so the principle cannot be read as making them optional.
- **Not adopted:** methods for empirical experimentation and formal hypothesis testing. A corpus study reconstructs documents and runs no experiments. The theory candidates are tested by later sources and the repository, as the records already do.
- **Test first:** `tools/check_rules.py` C10–C12 failed first and now pass, with 12 of 12 checks passing.

## D-22 · 2026-12-02 · The RPA has three responsibilities; the RPA recommendation (Rulebook v3.9)

- **The Principal:** the same instruction as D-20, with ChatGPT's reply "The RPA must have three distinct responsibilities: Researcher, Independent Verifier and Principal Reviewer".
- **Effect:** Rule 9 gives the RPA three responsibilities: researcher, independent verifier and overall reviewer. New Rule 28.2a adds the RPA recommendation, a separate field that never sets the disposition. `index/research-index.md` gets an "RPA recommendation" column, with "—" for all 18 existing rows.
- **Changed from ChatGPT's proposal:**
  1. **"Overall reviewer", not "Principal Reviewer".** A role whose name contains "Principal" invites the inference that it carries the Principal's authority. That is the collapse the corpus warns against (authority is recorded, never inferred; UM-25). `tools/check_rules.py` C14 guards the name.
  2. **No self-certification.** The RPA's overall review covers the whole outcome, but it cannot independently review its own record. ChatGPT's review covers that record (Rule 26.7), and the recommendation states the limit. This follows ChatGPT's own P1-4 (the verifier also designs) and EP-02 ("never accepts its own work").
  3. **No new vocabulary.** The recommendation uses the disposition values of Rule 28.2 plus a stated condition. "Conditional acceptance" is not added as a value.
- **Test first:** C13, C15 and C16 failed and now pass; C14 passed before the edit and guards the name. 16 of 16 checks pass.

## D-23 · 2026-12-02 · ChatGPT's v3.8 recommendations (Rulebook v3.9)

- **The Principal:** the same instruction as D-20, with ChatGPT's "recommendations in priority order" on v3.8. ChatGPT had reviewed v3.8, not v3.9.
- **Adopted:**
  - **Rule 3:** ChatGPT is the "researcher and research reviewer"; the word "Principal" is reserved for the Principal. The old role name is in the deep-study instruction, and ChatGPT repeats it in 22 of its own files (11 analyses, 11 reviews). README and the instruction (v3.5.1) are changed with the rule.
  - **Rule 20.0:** a dependency that matters but is not studied becomes an open question.
  - **Rule 25.1:** two new questions, on relationships across a source's parts and on contributions outside its obvious structure.
  - **Rule 27.5:** the kind of each finding, which keeps correction apart from extension.
  - **Rule 27.6:** the blind reconstruction test, on the Principal's selection.
  - **Rule 31.7:** failure cases are written down before the first K document.
- **Not adopted:**
  1. **A separate verification report and "RPA persists ChatGPT's output"** (its §1). This reverses the Principal's D-11 and D-12. Rule 11's v3.9 map already keeps origins distinct.
  2. **The RPA as persistence and verification only** (its §2). This contradicts ChatGPT's own later reply, adopted as D-22, that the RPA is also a researcher.
  3. **A "reconstruction coverage" measure** (its §3). A source's knowledge has no denominator, so the questions are added to Rule 25 instead of a measure.
  4. **A new minimum K method** (its §5). Rules 31.1–31.4 already require its items; the missing safeguard was a set of failure cases.
- **Test first:** C17–C22 failed and now pass. 22 of 22 checks pass.

## D-24 · 2026-12-02 · ChatGPT's instructions follow Rulebook v3.9

- **The Principal:** "write prompt instructions now for chatgpt to follow v3.9".
- **Effect:**
  - `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md` **v4.0** adds: knowledge extraction as the primary duty; the new role name; unstudied dependencies as open questions; completion questions 8–9; correction kept apart from extension; one analysis, one version; no working-context file.
  - **New:** `prompts/CHATGPT-RECORD-REVIEW-INSTRUCTION.md` **v1.0**, for the review of `Rnnnn.md` (Rule 26.7). The review first confirms the file and version it reviews (Rule 9; evidence: R0191, R0210). Each finding names its kind and severity (Rules 27.3, 27.5). It asks what the record does not account for (P1-3), examines each "RPA proposal" by name (P1-4), states that it is an adversarial review and not independent replication (P2-5), and ends with a recommendation that decides nothing.
- **Note:** the review-prompt items for P1-3, P1-4 and P2-5 sit in the instruction, not in a rule. The Principal may strike them.
- **Test first:** `tools/check_rules.py` C23–C31 failed 9 of 9 and now pass; 31 of 31 checks pass. v3.5.1 is in `index/history/`.

## References

### Workspace records
- `Rules.md` (version 3.9, in force) · `index/rulebook-v3.8-review-disposition.md` · `batches/CORPUS-ALLOWED.tsv` · `index/rulebook-v3.1-review-disposition.md` · `index/rulebook-v3-gap-disposition.md` · `index/history/Rules-v2-20261128.md` · `README.md` · `index/research-index.md` · `index/source-ledger.jsonl`
- `_archive/2026-11-28-pre-rulebook-v2/` (the pre-rulebook workspace)
