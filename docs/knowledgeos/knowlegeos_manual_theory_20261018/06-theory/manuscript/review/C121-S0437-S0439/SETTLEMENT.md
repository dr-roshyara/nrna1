# Window C121: settlement

*2026-11-28. The Professor. Report: `REVIEW-REPORT.md` (sha256 in `SHA256-REVIEW.txt`); inventory `STEP1-INVENTORY.md` (`SHA256-STEP1.txt`). High findings checked against the sources before acceptance: S0439 L120–122, L226–236, L317, L367; S0437 L111–116, L319, L499–515, L537. Homes checked: §8.86 C4 (with its register citations CON-0243, CON-0265), §9.11 L48, §9.15 K1, K6, §8.82 C1, §8.40 C1, C2, C4, §8.89 C4, §8.98 C1 (E-1), §8.105 C1 (error), §8.06 C2, C4.*

| W-nn | Severity | R/N | Disposition | Where |
|---|---|---|---|---|
| W-01 | high | N | accepted: a check–act gap (§8.86 C4; K1) and law 12's two conditions (refinement; serialisation, K6); partial writes also on injected refusals; "exactly" dropped. CON-0243 cited as §8.86 C4 cites it (its own row is the K1 corollary); CON-0245 added | C3; title; §8.115.1 item 3; §8.115.5; index |
| W-02 | high | N | accepted: the START check ran on a fixture whose human-act text was an argument; §8.82 C1, §8.114 C2 | C3; §8.115.1 item 3 |
| W-03 | high | R | accepted: agreement in method, divergence in object; S0437's order inconsistent (source defect) | C1; title; §8.115.1 item 1; §8.115.4 |
| W-04 | normal | R | accepted: "Kernel" the estate's candidate; read as "no principle from an extraction" | C1; homonyms |
| W-05 | normal | R | accepted: §8.40 C1, C2 and §8.105 C1's absence paragraph | C2 |
| W-06 | normal | R | accepted in part: truth to §8.89 C4 (with KOS-NYAYA-004), standing to §1.2, two levels. **Not adopted:** §8.40 C4 as a home for truth (it is about standing without evidence) | C2 |
| W-07 | normal | R | accepted: error split as §8.105 C1 | §8.115.3 |
| W-08 | normal | N | accepted: the declaration as rendered, after appointment; first-act recording not shown | C3 |
| W-09 | normal | N | accepted: E-1 refutes factor-independence for working context (§8.98 C1) | C3 |
| W-10 | normal | N | accepted: three methods split; §8.06 C4 added | C3 |
| W-11 | normal | R | accepted: the governing-relation field is the warrant fork; the rest no kind | C2 |
| W-12 | normal | R | accepted: "invariant" two senses; ValidityStatus drift within S0438 | homonyms; §8.115.3 |
| W-13 | normal | R | accepted: "fail-closed" homonym | homonyms |
| W-14 | normal | R | accepted: S0437 L275–299; S0439 risk 4 | §8.115.3 |
| W-15 | normal | R/N (role) | accepted: the judgements application, the restatements supporting | C3 heading |
| W-16 | normal | R (role) | accepted: one role on the K-tuple line | §8.115.3 |
| W-17 | normal | R | accepted: §8.101 C6 as RV-F2's main home | §8.115.3 |
| W-18 | normal | R | accepted: source defects listed | §8.115.4 |
| W-19 | normal | R | accepted: five bars as S0428 L20–25; the inconsistency is Governance's | §8.115.3 |

**Counts:** R 13, N 5, mixed 1 (W-15); high 3; **role-tag findings 2** (W-15, W-16), up from 1 at C120. **Errors the draft introduced:**
- a mapping to one law where the source names two causes, and the book's direct home (§8.86 C4) not searched (W-01);
- a check read without reading its fixture (W-02);
- agreement asserted over a source that states its order both ways and whose main object the book declines (W-03);
- direct homes missed for absence, truth and error (W-05, W-06, W-07).

**Professor's defects:** the earlier homes for the check–act gap, absence and error not searched; a fixture not read. **For the next windows:** before mapping a defect to a law, search the book for the defect's form (check–act, absence, error) and read the setup of any check a source reports.

**W's process notes:** W ran `undefined_terms.py` once without `--no-corpus` on its scratch copy (no `--help` flag); no corpus file was in the copy, nothing was read, the output was not used; W stopped the run with `pkill -f`. The same note as C120; recorded, no effect. For the next brief: state that `undefined_terms.py` has no `--help` flag. W could not check THEMES rows 15 and 18 (not on its list): the next brief adds `SUMMARIES/THEMES.md`.

**Where each finding was found (K5):** W-01–W-19 at the window review.

**Rework (W9):** §8.116 (C122), drafted during this review, relied on §8.115 C3's mapping of RV-F1 to law 12 alone. It is corrected before C122's brief (C2's version-check paragraph: a check–act closure, §8.86 C4 and K6, with law 12's refinement). Rework time is recorded in C122's STAGE-TIMES.

**Turn 3 and the AoT question:** the window's independence held (confirmed by W). W's observation (not relied on): the START written from an argument bears on origin's "the kernel never makes acts itself", and the three appends are estate evidence for Question G.
