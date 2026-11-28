# R0042 — RPA verification report, version 1

| Field | Value |
|---|---|
| Report | `research/R0042/rpa-verification.md`, **version 1**, 2026-11-28 |
| Author | Claude Code, as RPA (Rules 10, 27). The RPA's own words; it does not modify the analysis |
| **Target (Rule 27.4)** | R0042 · S0042 · source `docs/knowledgeos/README.md`, sha256 `aea26b96025d61b13c022f375b0c6f186c66e5d00910a4e6efc9ec9d230591b7`, as on `batches/CORPUS-ALLOWED.tsv` (list position 1) · **artefact verified: the original analysis** `research/R0042/S0042-chatgpt.md`, sha256 `ce6ab54ce79f39cc8ac3fa79b883df6b8ee6b746e415f1ca1bfc35add6e427dd` (404 lines) |
| Scope | the readiness declaration; all 22 locators and the quotation; every [A] statement against the source; omissions and alternative readings, from the RPA's own reading of all 19 lines; the related-document list; the completion assessment |
| **Verification status (Rule 28.1a)** | **complete** |
| **Verification result** | highest severity **Moderate**: Moderate 1 · Minor 3 · Observation 4 · no Critical or Major |

## 1. Method

1. The source's sha256 on disk was computed and matched against `batches/CORPUS-ALLOWED.tsv`.
2. The RPA read all 19 lines of the original file (line N is `LNNNN`).
3. Every locator `[S0042 L…]` was checked mechanically for range (22 locators; none outside L0001–L0019), then by reading for support. The quotation was compared character by character.
4. Each statement labelled [A] was compared with the cited lines. The analysis's [B] statements were read for unsupported upgrades (Rule 22.1).
5. **The RPA checked whether the three artifacts S0042 references exist in the repository and whether they are on the corpus list.** It did not study them, which would breach source isolation (Rule 21.4). They were checked only for existence and listing.

## 2. Confirmed findings

- **Identity and readiness are correct.** The sha256 matches the list; the extent is 19 lines; the coverage L0001–L0019 is consistent with the file. The three classifications (complete · apparently complete · fully accessible) fit the source: plain Markdown text and two tables, nothing unrendered. The "registry timestamp" `1785937493` and "match" agree with the list row.
- **Every [A] statement is supported by its cited lines:**
  - the canonical root (L0003);
  - the classification `scope: product-specific` · `domain: knowledgeos` (L0007);
  - the owner (L0008);
  - the internal layout owned by the domain, with no ADR amendment needed (L0009);
  - the policy, configuration and resolver references (L0015–L0017);
  - the principle and the instruction (L0019).
- **The quotation is verbatim** (see V-05 for formatting).
- **No claim is upgraded.** The possible motivations the analysis mentions in §2, such as "path duplication", are explicitly marked as not established by the source.
- **"No external research undertaken"** is stated, as Rule 24.4 requires.
- **No knowledge-development decision is made** (Rule 25.3).
- **No omission of substance.** The RPA's own reading finds no statement in S0042 that the analysis leaves out.

## 3. Findings

| ID | Severity | Finding | Rule | Reason for the severity |
|---|---|---|---|---|
| **V-01** | **Moderate** | **Source isolation was not achieved.** The analysis declares that the conversation "has previously seen KnowledgeOS corpus/workspace material and prior analyses". This is declared, as Rule 21.4 requires, and the analysis commits to the source as its "sole evidentiary basis". The RPA found no statement depending on outside material. But the condition the instruction asks for (a fresh conversation) was not met, and the RPA cannot rule out subtle influence | 21.4, 20.2(6) | it does not invalidate this analysis, which the RPA found fully source-supported. It weakens the independence the method relies on, and it will matter more for longer, more interpretive sources |
| **V-02** | Observation | **The Principal's previous message to ChatGPT described a different source.** The analysis says the uploaded file "is not the C4 / PlantUML Architecture Set README described in your previous message". It then correctly studied the uploaded file, whose identity matches the list. For the provenance record: what ChatGPT was told and what it received differed; it resolved this in favour of the listed source | 18, 20.2 | handled correctly by the researcher; recorded for traceability |
| **V-03** | Minor | **A layer label is too strong.** §5's six-step "source logic" is headed **[A] Source reconstruction**. The ordering of the steps and the link "a canonical root is associated with that classification" (step 2) are the analyst's reconstruction, not something S0042 states as a sequence. Rule 22.4 asks that such content be labelled [B], or labelled as mixed | 22.4 | every step is individually supported by a cited line; only the composition is analytical |
| **V-04** | Minor | **Locator precision.** The classification is cited as `[S0042 L0005–L0007]` (§3.2, Principle 2, §8.2). L0005–L0006 are an empty table header; the content is on L0007 alone. Similarly, `[S0042 L0007–L0009]` for owner and layout (§3.3) includes L0007 ("Holds"). Rule 23.2 asks for the smallest practical range | 23.2 | the cited ranges contain the support; they are only wider than needed |
| **V-05** | Observation | **The quotation drops formatting.** "Placement is derived, never chosen." appears in the source as `**Placement is derived, never chosen.**` (L0019). The words and punctuation are exact | 23.3 | no change of meaning |
| **V-06** | Minor | **"Related corpus documents" are not corpus documents.** [V] The three artifacts in §14 all **exist** in the repository, but **none is on `batches/CORPUS-ALLOWED.tsv`**: `docs/adr/ADR_20260801_1740_ Documentation Roots and Artifact Placement.md`, `docs/knowledge/schema/documentation-placement.yaml`, `scripts/doc-placement.php`. So they cannot be studied under Rule 17.1 unless the Principal decides otherwise, and they are not Corpus References in the Rule 15 sense. The relationship types the analysis gives (citation, configuration and resolver references, all provisional) are correct (Rule 23.6) | 15, 17.1, 23.6 | ChatGPT could not know the list; the classification of the relationships is right; only the heading is wrong |
| **V-07** | Observation | **An alternative reading of "this path".** L0019 says "Do not hard-code **this** path — resolve it." Read narrowly, "this path" is the location of the KnowledgeOS documentation root itself, which the resolver command on L0017 resolves for `--domain=knowledgeos`. The analysis reads it more broadly as "the documentation path" or "documentation placement must be resolved" (§1, §15). Both readings fit; the narrow one stays closer to the text, and "Placement is derived, never chosen" supplies the general principle | 22.5 | interpretive; both readings are defensible |
| **V-08** | Observation | **"Canonical" is used but not defined in the source** (L0003). The analysis notes this correctly (§3.1). Recorded as confirmation that the definitional gap is real, not an analysis error | 22.3 | none |

## 4. Limits of this verification (Rule 27.2)

- **Independence is of process, not of kind.** The RPA is also a language model, and it also persists the record.
- **The RPA cannot prove that ChatGPT read every declared line.** For a 19-line source whose locators span L0001–L0019, the coverage claim is highly plausible, but it is not proven.
- The referenced ADR, configuration and resolver were checked **only for existence and listing**, not for content (V-06). Nothing in this report asserts what they say.
- The RPA did not see ChatGPT's conversation. V-01 and V-02 rest on the analysis's own declarations.

## References

### Primary sources
- S0042 · `docs/knowledgeos/README.md` · sha256 `aea26b96…`. Read in full (L0001–L0019) by the RPA

### Workspace records
- `research/R0042/S0042-chatgpt.md` (the target; sha256 `ce6ab54c…`)
- `batches/CORPUS-ALLOWED.tsv` (the source of IDs and file names) · `index/source-ledger.jsonl`
- `Rules.md` v3.4 (Rules 10, 15, 17, 20–28)

### Related documents (existence and listing checked only; not studied)
- `docs/adr/ADR_20260801_1740_ Documentation Roots and Artifact Placement.md` · `docs/knowledge/schema/documentation-placement.yaml` · `scripts/doc-placement.php`. All exist; none is on the corpus list
