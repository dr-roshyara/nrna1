# S0651 coding test: execution readiness (package B)

| Field | Value |
|---|---|
| Status | **Preparation only; the test is not authorised.** Prepared by the Governance Engineer under the Principal's parallel readiness commission 2026-12-03T09:51:24Z, package B, with the GE's amendment 2: **every sheet is an empty template** until the item list is fixed, after the settlement is committed. No finding text has been stripped or entered |
| Goes with | `S0651-CODING-TEST-COMMISSION-DRAFT.md` (package A); the frozen baseline `RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md` (unchanged) |
| Labels | [V] checked · [I] the GE's interpretation · **Principal judges** reserved |

## 1. Test data inventory

| Source | What it gives the test | Where | State |
|---|---|---|---|
| Reviewer reports A, B, C, D, D2, E, E2, G, H | each finding's own text, site, evidence and correction, under the reviewer's ID | `06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/`, saved verbatim with sha256 (A `5362e832e`, B `bcc42954c`, C `ce755320f`, D `5a9b59f14`, D2 `f9eec9a2b`, E and E2 `39769425d`, G `a03e89f7f`, H `43846c1a4`) | fixed [V: committed] |
| Integration report | the integration's own codes (severity, checklist class, X-3 class): **reference only**, with the E/E2 rows of proposal §6.3 **unavailable** (decision 2026-12-03T09:34:38Z) | same folder, `26b54ffdb` | fixed |
| `TRACEABILITY.tsv` of the settlement | which findings are confirmed, merged or rejected; the item list | same folder | **after the settlement is committed** |
| `SETTLEMENT.md` and its change record | what settling each finding changed (the *consequence* field) | same folder | **after the settlement is committed** |
| Change logs and earlier settlements | origin of a defect (responsibility S and O) | named in the commission §7 | **only if the Principal grants them by name** |

## 2. Templates (empty; `03-methodology/coding-test-s0651/`)

| File | Columns | Filled by | When |
|---|---|---|---|
| `ITEM-LIST-TEMPLATE.tsv` | item · reviewer_ids · traceability_row · excluded · unavailable_reference | the GE | after the settlement; recorded with sha256 before any coder starts |
| `ITEMS-TEMPLATE.tsv` | item · text (the stripped item) | the GE | after the item list |
| `CODING-SHEET-TEMPLATE.tsv` | item · field · code · reason (several codes "; "-separated) | each coder, blind | at the test |
| `RECONCILIATION-SHEET-TEMPLATE.tsv` | item · field · code · reason (a coder's one change per disagreement) | each coder | in the one reconciliation round |

`item` is a neutral number assigned at random (seeded) from the item list, so that the order and the IDs do not carry the reviewer, the section or the integration's grouping [I].

## 3. Stripping procedure

1. For each item, the GE copies from the reviewer's own report the finding text, the site and the evidence, and from the settlement row the change made (for *consequence*).
2. **What is removed:** every recorded code or judgement of grade or kind: the severity grade; the class, checklist class and X-3 tags; the integration's verdict wording and confirmation remarks; the reviewer's name and the report it came from.
3. `coding_leak_check.py` is run on the item file. Every hit is shown; the GE strips it **by hand**, or records why the word is the finding's own wording (for example "a high-level claim"). The tool decides nothing on its own.
4. The item file and the item list are saved with their sha256 values, and their hashes are recorded before the coders start. No item text is changed after that.

## 4. Analysis procedure

- `tmp/tools/coding_agreement.py <coder-a.tsv> <coder-b.tsv> [<changes-a.tsv> <changes-b.tsv>]` computes what the baseline §10 defines and nothing more: raw agreement with counts, before reconciliation; the category spread per coder; Cohen's kappa for a one-code field only with at least 20 items coded and two values occurring, otherwise "withheld" with the reason; several-code fields per value, never identity of the sets; "unavailable" counted apart; the reconciled codes; the unresolved items with the figure under each coder's code. It refuses the untestable fields (detected by, Part B, first detector), unknown fields, differing item lists, a change to an agreed item and a second change to one item.
- Its tests (`tmp/tools/test_coding_agreement.py`, 15, synthetic data only, written first) pass; one of them asserts that its report contains no verdict word.
- The GE runs it on the coders' saved tables and changes no code; the output is saved with the report.

## 5. The report, each part separately

1. **Initial coder agreement**, per field, with counts and kappa or the reason it is withheld.
2. **Disagreements by field**, with the items.
3. **Reasons supplied or missing**, per coder.
4. **Reconciled codes**, after the one round.
5. **Unresolved differences**, with the figure under each coder's code.
6. **Known-defect effects**: items whose disagreement plausibly comes from V3-2, V3-8, V4-3 or V4-4 (commission §2), marked [I] and not attributed to the coders.
7. **Unavailable fields**: the untestable fields; S and O without a grant; the integration's E/E2 reference codes; items excluded under the planted-gap protocol.
8. **Limitations**: one model family; findings raised under v1.5; not proof of completeness or of causation.

## 6. Where the Principal judges (no threshold is proposed)

- Whether each field's agreement is sufficient: the **Principal judges** from the results (baseline §10: "a field whose agreement the Principal judges insufficient is reported as unreliable"). The GE proposes **no threshold**, in the report or the tool.
- Q-A1 to Q-A6 of the commission (population, coders, reasons, change logs, models, authorisation).
- Whether A6 is adopted, kept proposed or redrafted after its first test.
