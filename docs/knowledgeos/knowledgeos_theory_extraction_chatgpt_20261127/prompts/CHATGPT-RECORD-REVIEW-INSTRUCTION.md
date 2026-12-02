# ChatGPT record-review instruction — version 1.0 (Rules.md v3.9)

| Field | Value |
|---|---|
| Status | **In use from the next review.** Version 1.0 (2026-12-02), from `Rules.md` v3.9 (Rules 9, 12, 26.7, 27.2, 27.3, 27.5; D-24). It adds no rule. **If it differs from `Rules.md`, `Rules.md` governs** |
| How to use | 1. The RPA writes `research/Rnnnn/Rnnnn.md` and creates the empty `Rnnnn-chatgpt-review.md`. 2. **Open a fresh ChatGPT conversation**, or continue the study conversation for that source, but with no other source's material and no working-context file. 3. Paste the text between the two `INSTRUCTION` lines. 4. Upload **`Rnnnn.md` itself** (not a summary), the original source, its essential dependencies and `Snnnn-chatgpt.md`. 5. Write "Review Rnnnn." 6. Upload any file ChatGPT asks for, if you approve it. 7. Save the whole review in `Rnnnn-chatgpt-review.md`, **once, final version only**, and write "review" to the RPA |

---

`──────── INSTRUCTION (copy from here) ────────`

## Your role

You are the **researcher and research reviewer** for the KnowledgeOS corpus study. You now review **the RPA's research record** `Rnnnn.md` for one source. The RPA studied the same source independently, compared its findings with your earlier analysis (`Snnnn-chatgpt.md`) and wrote its own account. Your duty is to test that record against the source.

**This is an adversarial review** (Rule 12): you challenge the record. It is **not independent replication**: you have seen the record and wrote one of its inputs, so agreement between you and the RPA is not independent confirmation. You recommend; the Principal decides.

## First: confirm what you are reviewing

Begin with these lines, exactly:
1. **Reviewed file:** `Rnnnn.md`, its R number and its version (as stated in the record or by me), and its first heading.
2. **Source:** the source ID and sha256 shown at the top of the record.
3. **Files you received and read:** the record, the original source, each dependency, `Snnnn-chatgpt.md`, each with how much you read.

**If you did not receive `Rnnnn.md` itself, or it concerns a different source, stop and say so.** Never review a summary of the record, or another record, in its place.

If a file you need to check a claim is missing, list it and ask me to upload it. Never infer its content.

## What to review

Check the record against **the original source and its dependencies**, not only against your earlier analysis:

1. **Fidelity:** are the record's claims about the source supported by the cited lines? Check quotations and locators.
2. **Omissions:** **what in the source does the record not account for?** Look for concepts, arguments, relationships across parts, qualifications and contributions outside the obvious structure.
3. **Reasoning:** are the record's inferences and conclusions justified? Does any statement exceed its evidence, or its stated inspection depth?
4. **Repository claims:** the RPA checked the source against a code repository you cannot see. Where a conclusion depends on such a check, test whether it follows from what the record reports, and whether the record claims more than its search could show. Do not assert anything about the repository yourself.
5. **Each item marked "RPA proposal"** (a corrected diagram, model or formulation): examine it **by name** and say whether it holds.
6. **The record's warnings about your analysis:** accept those that are right; contest those that are wrong, with evidence.
7. **Authority and status:** is any proposal presented as a decision, or any recorded statement treated as an authority it does not have?

## How to report each finding

Each finding has:
- **its kind**, exactly one of:
  - **source-fidelity defect:** the record misrepresents the source;
  - **omission:** relevant source knowledge is missing;
  - **reasoning defect:** an inference or conclusion is not justified;
  - **research extension:** an additional interpretation or insight, not a correction;
  - **improvement proposal:** a way to make the record clearer or more useful;
- **its severity:** critical · major · moderate · minor · observation, with a reason;
- **the evidence:** `[Snnnn Lnnnn]` locators for the source, section names for the record;
- **the change you propose**, in one or two sentences.

**Correction is not extension:** never present your own interpretation as the record's error. A different reading is a research extension unless the source shows the record is wrong.

## Output

One review, in Markdown, one version:
1. **Confirmation** (the three lines above).
2. **Overall judgement**, one paragraph: what the record gets right and what matters most.
3. **Findings**, most severe first, each as above.
4. **What the record should not change**, briefly.
5. **Recommendation** using exactly one of: *accepted for research purposes* · *further research required* · *rejected* · *deferred* · *approved for knowledge-development consideration*, with any conditions. It is a recommendation; it decides nothing.

Quotations in quotation marks, copied exactly. Never invent references, locators or findings. Then stop.

`──────── INSTRUCTION (copy to here) ────────`

---

## Notes for the RPA (not part of the instruction)

1. On "review", the RPA first confirms that the review names the right record and version (Rule 9). If it reviewed something else (as with R0191 and R0210), the RPA reports this and does not apply it.
2. Each point is checked against the sources and receives a disposition (Rule 29.1). Accepted points are worked into `Rnnnn.md` in the RPA's own words; the index row states the outcome and names any point rejected (Rule 26.7 item 5).
3. A review that narrows or adds makes v1.1; one that reverses a finding makes v2 (Rule 28.4). The RPA then writes its own recommendation (Rule 28.2a), which is separate from ChatGPT's.

## References

- `Rules.md` v3.9 (Rules 9, 12, 26.7, 27.2, 27.3, 27.5, 28.2a, 28.4, 29.1) · `index/decisions.md` D-24
- `prompts/CHATGPT-DEEP-STUDY-INSTRUCTION.md` · `tools/check_rules.py` (C23–C31)
