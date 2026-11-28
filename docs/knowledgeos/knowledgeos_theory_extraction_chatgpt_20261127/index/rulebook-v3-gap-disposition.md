# Rulebook v3 — disposition of ChatGPT's gap analysis (round 2)

| Field | Value |
|---|---|
| Input | ChatGPT, "KnowledgeOS Corpus Study Rulebook — Gap Analysis (Round 2)": 25 gaps, G-01 to G-25. Pasted by the Principal on 2026-11-28 with "read analyse and update the rule book". **Not saved verbatim.** Its content is summarised gap by gap below |
| Authored by | Claude Code (RPA), 2026-11-28 |
| Result | `Rules.md` **v3**: v2's Rules 1–16 unchanged, plus Part VII (operational rules 17–30, Protocol A, S → R), Part VIII (Rule 31, Protocol B, R → K) and Appendix (glossary). v2 is kept at `index/history/Rules-v2-20261128.md` |

## 1. Overall position

**I agree with the diagnosis:** v2 was conceptually sound but operationally incomplete, and two agents could follow it differently while both complying. I also agree with the analysis's own restraint: it warns against requiring all 18 R sections, mandatory claim registries, external research for every source, forced K contributions, quality scores, and rigid lifecycles. All of that is respected below.

## 2. Disagreements and refinements (written first)

**DR-1. "Do not formally approve the current rulebook yet" conflicts with a decision already made.**
- The Principal put v2 in force (`index/decisions.md` D-02) and has now said "update the rule book".
- **Applied:** v2 stays in force, and v3 is the controlled revision the analysis asks for. v3's new rules (17–31) take effect under the Principal's instruction. The Principal may strike or amend any of them; the RPA's drafting of their text is visible here.

**DR-2. Structure: append rather than renumber.**
- The analysis recommends reorganising into six stages.
- **Applied differently:** Rules 1–16 keep their numbers and text, so existing references stay valid. The new rules are appended (17–31), and a stage map at the head of Part VII gives the six-stage reading of the whole. Renumbering later remains possible; it would only cost reference churn now.

**DR-3. The readiness gate (G-01) is partly mechanical. The RPA can do that part, and ChatGPT must declare the rest.**
- Identity, sha256, line count and source boundaries are already checked when the batch is built (`tools/build_batch.py`).
- What only the reader knows is **how much it actually read**. A reading tool may silently truncate a large upload.
- **Applied (Rule 20):** ChatGPT must state its reading coverage per source as a line range against the source's extent, for example "L0001–L0090 of 90". The RPA checks that coverage claim and the citations against the batch.

**DR-4. Evidence locators (G-05): this corpus has a natural locator.**
- **Applied (Rule 23):** for corpus sources, the locator is `[Sxxxx Lnnnn]` or `[Sxxxx Lnnnn–Lnnnn]`, against the line-numbered batch. That makes every important claim mechanically checkable. Pages and sections are used only for sources without line structure.

**DR-5. Lifecycle (G-07) and Principal disposition (G-14) are two dimensions, not one list.**
- The analysis's stage 6, "Principal reviewed", is really a disposition.
- **Applied (Rule 28):** an R record has a **stage** (where it is in the process) and, separately, a **Principal disposition** (what the Principal decided). Neither field sets the other, so a record can be revised again after a disposition.

**DR-6. Version history (G-08) cannot rely on git in this workspace today.**
- [V] The workspace is uncommitted, and the RPA's session cannot commit, because its write guard blocks repository-changing git commands.
- **Applied (Rule 28.4):** history is kept **in the files**:
  - each R record carries a version number and a revision log;
  - a superseded version is copied to `research/R0001/history/R0001-vN.md` before it changes;
  - verification and challenge reports name the version they examined.

  Git history is welcome when the Principal commits, but no rule depends on it.

**DR-7. Verification independence (G-10) must state its limits honestly.**
- ChatGPT and the RPA are both language models, and the RPA both persists and verifies.
- **Applied (Rule 27):** the RPA's verification is **independent in process** (it reads the source itself), **not in kind**. It is never described as human verification or as proof, and each report states what the RPA could not inspect.

**DR-8. The K protocol (G-15 to G-20): define the governance now, defer the synthesis method.**
- No R record exists yet. Rule 14.5 itself warns against structuring K before the corpus is studied.
- **Applied (Rule 31):** the boundaries are cheap and protective, so they are defined now:
  - who proposes a domain and who approves it;
  - admission criteria;
  - preservation of contradictions;
  - verification;
  - status;
  - change control.

  **The detailed synthesis method is deferred** until the first K proposal, and will be refined from that evidence (Rule 31.7).

**DR-9. The glossary (G-25) goes in the rulebook, kept short.** A separate specification for about ten terms would be one more document to keep in sync. **Applied:** Appendix A.

## 3. Disposition of all 25 gaps

| Gap | Topic | Disposition | Where |
|---|---|---|---|
| G-01 | source access and completeness | **accepted, refined** (DR-3) | Rule 20 |
| G-02 | study completion criterion | accepted | Rule 25 |
| G-03 | sequential study of large sources | accepted | Rule 21 |
| G-04 | claim vs evidence | accepted ("when it matters", not a table per claim) | Rule 22 |
| G-05 | evidence locations | **accepted, refined** (DR-4) | Rule 23 |
| G-06 | external research method | accepted, including an explicit "none undertaken" | Rule 24 |
| G-07 | R lifecycle | **accepted, refined** (DR-5) | Rule 28 |
| G-08 | integrity and change control | **accepted, refined** (DR-6) | Rule 28.4 |
| G-09 | persistence vs intellectual change | accepted | Rule 26 |
| G-10 | verification independence | **accepted, refined** (DR-7) | Rule 27 |
| G-11 | severity classification | accepted | Rule 27.3 |
| G-12 | challenge dispositions | accepted | Rule 29 |
| G-13 | review stop conditions | accepted | Rule 29.3 |
| G-14 | Principal review outcomes | **accepted, refined** (DR-5) | Rule 28.2 |
| G-15 | K development protocol | **accepted in part** (DR-8) | Rule 31 |
| G-16 | K admission criteria | accepted | Rule 31.2 |
| G-17 | contradictions, no false consensus | accepted | Rule 31.3 |
| G-18 | K verification | accepted (proportionate) | Rule 31.4 |
| G-19 | K status | accepted | Rule 31.5 |
| G-20 | K evolution | accepted | Rule 31.6 |
| G-21 | source versions and edge cases | accepted, tied to the listed sha256 | Rule 18 |
| G-22 | study order | accepted | Rule 19 |
| G-23 | continuity and handover | accepted | Rule 30 |
| G-24 | data handling | accepted; it restates the corpus-access conditions already decided | Rule 17 |
| G-25 | glossary | **accepted, refined** (DR-9) | Appendix A |

**No gap is rejected.** Seven are accepted with refinements (DR-3 to DR-9), one is accepted in part (G-15), and DR-1 and DR-2 concern how the revision is made.

## 4. What changes beyond the rulebook

- **`prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md`** gains the coverage declaration (Rule 20), the locator format (Rule 23), the external-research record (Rule 24) and the completion assessment (Rule 25).
- **`index/research-index.md`** gains the stage and disposition columns (Rule 28).
- No R record exists yet, so nothing needs migrating.

## References

### Workspace records
- `Rules.md` (v3) · `index/history/Rules-v2-20261128.md` (sha256 `c289dfcc…`) · `index/decisions.md` (D-02, D-03)
- `tools/build_batch.py` (the mechanical readiness checks) · `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md`
