# Rulebook v3.1 and instruction v3 — disposition of ChatGPT's review

| Field | Value |
|---|---|
| Input | `brainstorming/update_rules.md` (sha256 `1419273a…`; 768 lines, written by ChatGPT). A review of `Rules.md` v3 and of the deep-study instruction v2, with 14 prompt points (P-01 to P-14), 6 RPA points (RPA-01 to RPA-06) and 7 rulebook points (RB-01 to RB-07) |
| Instruction | The Principal (verbatim), 2026-11-28: "read …/brainstorming/update_rules.md and update the rules" |
| Authored by | Claude Code (RPA), 2026-11-28 |
| Result | `Rules.md` **v3.1**: Rules 20–28 revised and Rule 31.2 clarified; Rules 1–19, 29, 30 and 31.1, 31.3–31.7 unchanged. `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md` **v3**. Earlier versions are in `index/history/` |

## 1. Overall position

**I agree with the review's verdict:** keep the architecture, reopen neither Rules 1–16 nor the Protocol A/B split, and make targeted execution safeguards. Its five main concerns all hold:
- source isolation;
- source identity;
- evidence discipline;
- reconstructing a source on its own terms;
- K eligibility versus admission.

All 27 points are accepted. Four are refined; none is rejected.

## 2. Refinements (written first)

**RF-1. Verification needs separate fields, not a richer stage name (RPA-01, RPA-06).**
- The review proposes the statuses "completed", "completed with findings", "incomplete" and "blocked".
- "With findings" is not a status of the *process*. It is a property of the *result*, and mixing them repeats the overloading we removed earlier.
- **Applied (Rule 28.1a):**
  - **verification status:** *complete*, *incomplete* or *blocked*;
  - **verification result:** the highest severity found, with a count per severity.

  The stage is renamed "Verification complete, challenge pending". It can only be set when the status is *complete*.

**RF-2. Three readiness dimensions, as in RB-01, not two as in P-02.**
- P-02 put "technically impaired" under source condition. RB-01 separates it as its own dimension, which is the cleaner model.
- **Applied (Rule 20):** **reading coverage**, **source completeness** and **rendering or access condition**, each with its own values.

**RF-3. Source isolation has a live risk the review did not name: the ChatGPT conversation itself.**
- [V] The ChatGPT conversation the Principal has used so far has already seen archived workspace material: the RA001 analysis of S0083–S0086, the gap analyses, and earlier corpus files (S0066, S0083–S0086).
- Any S-study in that conversation risks importing them.
- **Applied:**
  - Rule 21.4: source isolation;
  - prompt v3 asks that **corpus study start in a fresh ChatGPT conversation**, and that the readiness declaration state whether the conversation has seen other corpus material.

  Rule 21.4 does not ask the model to pretend it has no prior knowledge (as P-04 says); it asks that any influence be declared.

**RF-4. What the RPA can and cannot check about coverage (P-01).**
- The RPA can check that the declared coverage matches the batch's extent, and that citations fall within it and are spread across it.
- **It cannot prove that the model read every line.**
- **Applied:** Rule 20 requires coverage to reflect actual reading, never inferred. Rule 27.2 makes the RPA's verification report state this limit, rather than certify coverage.

## 3. Disposition

| Point | Topic | Disposition | Where |
|---|---|---|---|
| P-01 | coverage must be actual, not inferred | accepted (RF-4) | Rule 20.3; prompt |
| P-02 | coverage vs completeness | accepted (RF-2) | Rule 20.4; prompt |
| P-03 | source-header boundaries | accepted | Rule 20.5; prompt |
| P-04 | cross-source and memory contamination | accepted (RF-3) | Rule 21.4; prompt |
| P-05 | readable evidence-layer labelling | accepted | Rule 22.4; prompt |
| P-06 | claim and support classifications coexist; "not established" ≠ false | accepted | Rule 22.2–22.3; prompt |
| P-07 | locator precision | accepted | Rule 23.2; prompt |
| P-08 | proportionate, question-driven external research; no invented references | accepted | Rule 24.2, 24.4; prompt |
| P-09 | external research is supplementary | accepted | Rule 24.1; prompt |
| P-10 | reconstruct on its own terms before critique | accepted | Rule 22.5; prompt |
| P-11 | completion is not certainty | accepted | Rule 25; prompt |
| P-12 | no K decisions in an R study | accepted | Rule 25.3; prompt |
| P-13 | a reference is not a substantive relationship | accepted | Rule 23.6; prompt |
| P-14 | diagrams, tables, code, notation | accepted | Rule 21.3; prompt |
| RPA-01 | the verification outcome is not implied by the stage | accepted (RF-1) | Rule 28.1, 28.1a |
| RPA-02 | explicit version convention | accepted | Rule 28.4 |
| RPA-03 | verification bound to an exact target | accepted | Rule 27.4 |
| RPA-04 | A → B → C sequence, no silent correction | accepted | Rule 26.2 |
| RPA-05 | the consolidated record preserves substance | accepted | Rule 26.3 |
| RPA-06 | failed or incomplete verification | accepted (RF-1) | Rule 28.1a |
| RB-01 | three readiness dimensions | accepted (RF-2) | Rule 20.4 |
| RB-02 | locator quality in the prompt | accepted | prompt; Rule 23.2 |
| RB-03 | citation identifiability, not a rigid format | accepted | Rule 24.3; prompt |
| RB-04 | eligibility vs admission for K | accepted | Rule 28.2; Rule 31.2 |
| RB-05 | keep the K synthesis method deferred | accepted; no change | Rule 31.7 |
| RB-06 | manual-theory exclusion in the prompt | accepted | prompt; Rule 17.6 unchanged |
| RB-07 | sha256 in the readiness declaration | accepted | Rule 20.2; prompt |

## References

### Primary sources
- `brainstorming/update_rules.md` (ChatGPT's review; sha256 `1419273a…`)

### Workspace records
- `Rules.md` (v3.1) · `index/history/Rules-v3-20261128.md` (sha256 `bca79fdb…`)
- `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md` (v3) · `index/history/CHATGPT-DEEP-STUDY-INSTRUCTION-v2-20261128.md`
- `index/decisions.md` (D-04) · `index/rulebook-v3-gap-disposition.md` (the earlier round)
