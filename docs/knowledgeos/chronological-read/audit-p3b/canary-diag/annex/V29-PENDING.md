# v2.9 text: items carried from engineering reviews (G1, G-LOG-0110)

Items the v2.9 addendum text must contain, collected during engineering. Each names its source.

| # | Item | Source |
|---|---|---|
| P-1 | Cause-mapping entry for the new string `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` (class to be pre-registered; candidate S or D, since it indicates post-assembly tampering or an orchestrator defect) | H1AB-REVIEW M1; package v4.1 H3 "cause mapping" |
| P-2 | W5 text: the assembled batch is bound by the witness (assembly files = hashes printed at the last ASSEMBLED and FINAL-VALIDATED markers, checked at verify time), replacing the agent-attested S3-LINT binding. State the trust: the printed hashes are as honest as the orchestrator's marker command (same trust as units-validated and freeze-final) | H1(b) commit `51b5223f0`; H1AB-REVIEW §4 observation |
| P-3 | Optional engineering: compare the run-file input hashes printed at ASSEMBLED with the live run files at verify time (as already done for UNIT files) | H1AB-REVIEW M2 (optional) |
| P-4 | R7:630 reworded: acknowledgement tokens are checked on the reader trailer only; no agent field | H1(a) commit `117d9fa40` |
