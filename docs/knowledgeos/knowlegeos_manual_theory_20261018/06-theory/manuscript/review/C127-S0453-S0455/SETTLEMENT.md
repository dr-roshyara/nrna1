# C127 (S0453–S0455): settlement

*2026-11-28. The Professor. Inputs:*
- *REVIEW-REPORT.md (W, step 2; sha256 `fbafc419…d057`, SHA256-REVIEW.txt);*
- *STEP1-INVENTORY.md (sha256 `82f7bd65…9e24`).*

*Result: §8.121 v2 (settled).*

**Project-rule influence (D-T1):** none identified. No finding was accepted or declined on the project's CLAUDE.md or the methodology freeze.

## Dispositions

| W-nn | Sev | Disposition |
|---|---|---|
| W-01 | high | **Accepted.** Checked against §8.104 C2 L52, §9.16 L93 and §9.10 L33. C3 is restated in three parts (item and entry identity; "natural identity" in form only; status outside both), and the identity homonym is added. |
| W-02 | high | **Accepted.** Checked against S0397 L1250–1257. The lineage is restated: S0455 is one line with S0397's reply, and T9-14 gains no new voice. |
| W-03 | high | **Accepted.** Checked against §9.18 L66–70 and §8.39 C1. Agreement is kept on traceability only; noise is a divergence. Plain-language item 2 is restated. |
| W-04 | normal | Accepted: weighting is a divergence. |
| W-05 | high | **Accepted.** Checked against S0453 L1540–1546, L1806–1824, L2297–2306 and L779–783. A divergence is added to C1 (as §8.119 C1 and §8.120 C1). |
| W-06 | high | **Accepted.** Checked against §8.118 C2 L60–76. The hypothesis space is restated as a divergence: every rival is shown "supported". |
| W-07 | normal | Accepted. S0453's states map only where the other side has no live entry; UNKNOWN is given two readings. |
| W-08 | normal | Accepted. L2196 is routed to the display fork; S0453 L150 and L801–815 are routed to the P-field boundary (D-05). The header is restated. |
| W-09 | normal | Accepted: replication is a divergence in effect. |
| W-10 | normal | Accepted. The limits on revision and steering are added (§1.10 L35; §9.16 L139). |
| W-11 | normal | Accepted: the homonyms credence, probability, calibration, validity, evidence, Kernel and identity are added. |
| W-12 | normal | Accepted (role tags). The calibration profile is added to C1's application list; the HypothesisSet is moved to C2, which now carries "application". |
| W-13 | normal | Accepted: the three vocabularies are recorded as evidence for T0-07. |
| W-14 | normal | Accepted: residuals have no home. |
| W-15 | normal | Accepted. S0453's agreement is one voice confirming itself (L1534); S0454 and S0455 count as one line. |
| W-16 | normal | Accepted: "credence" is glossed. |
| Appendix | — | The tombstone qualifier is stated directly in C1. The note on the allowed list's date format is not a book matter and is recorded only. |
| Source defects | — | Listed in the lineage; the section relies on none of them. |

## R3 (inbound citations, after the changes)
- **§8.121 C2 and C3** are cited only by:
  - §8.122 (draft, C128), reworked to the settled wording (W9);
  - the 8.122 index row and THEORY-MAP line 296, both reworked;
  - change-log rows, which are historical and left as they are.
- No other section cites §8.121.

## Checks
- `mechanical_checks.py --files 08.121 08.122`: 189 references resolved, 0 unresolved; dups 0.
- `undefined_terms.py --no-corpus --scope 08.121`: no new tier A, B or C candidate from the section. "Credence" is now glossed.

## Lessons for the next windows
- Before mapping "identity", decide whether it is an item's or an entry's (§8.104 C2).
- g1 is existential and unweighted: never read it as a summary or as an average.
- Find every pipeline in which a source reaches knowledge without an act, not only the one named object.
- Count a restated reply with its origin (search by content, not only by word).
