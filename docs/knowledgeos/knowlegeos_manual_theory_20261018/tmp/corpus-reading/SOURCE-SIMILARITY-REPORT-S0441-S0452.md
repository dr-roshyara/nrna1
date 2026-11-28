# Source similarity, S0441–S0452: distribution (for the S0428–S0452 consolidation)

*The Professor, 2026-11-28. The Principal's instruction: "From the next window, record for each source its highest text similarity to an earlier-read source (by a tool, as a percentage, naming that source). Measurement only; reading and review are unchanged. Report the distribution at the S0428–S0452 consolidation." Kept outside the review folders.*

**Tool and measure.** `tmp/tools/source_similarity.py`, word 5-shingle **containment** of the source in each earlier-read source (full, skim or topic-full rows of the read log, logged before the source), as a percentage; Jaccard alongside. Every file is checked against CORPUS-ALLOWED.tsv and the deny list before it is opened; none was skipped. Validation run (not a record): S0405 → 38.0% in S0397 (the edited merge §8.106 found by comparison).

**Scope.** From C123 (S0441) to C126 (S0452): 11 sources. S0447 is not on the allowed list and has no row. S0440 (C122) was drafted before the instruction and is not recorded.

## The rows (from `SOURCE-SIMILARITY.tsv`)

| Source | Window | Kind | Highest containment | In | Jaccard | Next |
|---|---|---|---|---|---|---|
| S0441 | C123 | adviser reply (RAG extraction) | 0.3% | S0440 | 0.1% | 0.2% S0412 |
| S0442 | C123 | Governance decision preparation | 10.4% | S0439 | 3.2% | 5.3% S0431 |
| S0443 | C123 | adviser reply (human–AI extraction) | 0.5% | S0441 | 0.2% | 0.4% S0429 |
| S0444 | C123 | Governance authorization record | 10.7% | S0442 | 3.9% | 6.2% S0439 |
| S0445 | C123 | Governance adoption record | 24.4% | S0442 | 10.9% | 10.1% S0444 |
| S0446 | C124 | adviser reply (statistics) | 0.5% | S0404 | 0.2% | 0.5% S0430 |
| S0448 | C125 | adviser reply (two replies) | 0.3% | S0429 | 0.1% | 0.2% S0412 |
| S0449 | C125 | adviser reply (causal inference) | 0.5% | S0412 | 0.2% | 0.4% S0448 |
| S0450 | C126 | adviser reply | 0.4% | S0449 | 0.2% | 0.3% S0430 |
| S0451 | C126 | adviser reply (Book of Evidence) | 0.3% | S0399 | 0.2% | 0.3% S0402 |
| S0452 | C126 | adviser reply | 0.5% | S0429 | 0.1% | 0.3% S0416 |

## Distribution

- **n = 11.** Minimum 0.3%, maximum 24.4%, median 0.5%.
- **Bimodal by kind** (Obs):
  - the 8 adviser replies: 0.3–0.5% (all ≤ 0.5%); the highest match is usually a reply of the same line (S0440, S0441, S0449) or an unrelated reply at noise level;
  - the 3 Governance records: 10.4–24.4%; each one's highest match is the record it continues (S0442 → S0439, the re-verification; S0444 and S0445 → S0442, the decision preparation).
- **What the numbers show, and what they do not.** High containment here marks reused wording within one Governance line (S0445 restates S0442's reasoning nearly verbatim, as C123's W found by reading). Low containment does **not** show independence: the adviser replies share vocabulary, method and examples across S0440–S0452 and are one voice (§8.116–§8.120 lineage) while sharing almost no 5-word sequences. *Text similarity measures copying, not dependence.*
- **No source above 25%;** none approaches the 38% of the validation pair. No edited merge of the S0405 kind in this range.

## Limits

- Containment is asymmetric (share of the new source's shingles); a short source copied into a long one scores high, the reverse low.
- Shingles are lower-cased word 5-grams; markdown structure and code blocks count as words; diagrams contribute little.
- Earlier-read sources include topic-full and skim rows; branch consultations and scans are excluded.
