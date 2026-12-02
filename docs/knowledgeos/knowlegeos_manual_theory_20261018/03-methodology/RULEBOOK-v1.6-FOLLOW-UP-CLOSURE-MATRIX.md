# Rulebook v1.6: closure matrix for the follow-up review findings (second correction round)

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T21:33:47Z (§11: "The response matrix must preserve the original reviewer positions, GE responses and reasons for any disagreement") |
| Sources | `RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md` (L2, Opus, sha256 `a5820c94…`) · `RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md` (T2, Sonnet, sha256 `518d7850…`). Both are unchanged; the reviewers' full text governs, and the "Reviewer position" column only points to it. The first round's `RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md` is unchanged |
| Status values | **corrected**: the draft (or record) now says what the decision requires · **corrected in part**: with a stated limit · **limitation accepted**: the decision accepts it as a limit · **for the Principal** · **not taken**: with the reason |
| Verification | Corrections are checked by `checks/check_rulebook_v16_correction2.py` (M1–M33, written first). Whether they work as method is for the follow-up verifier |

| Finding | Reviewer position (severity) | GE response | Status | Where |
|---|---|---|---|---|
| T2 N1 | the verifier's inputs are the editor's; misses uncited counter-evidence; no commissioner (major) | agree (theme A) | corrected | §6.5 control 2: GE commissions; inputs (i)–(iv); citations never proof |
| T2 N2 | corrections made on verifier findings are not re-verified (major) | agree | corrected | §6.5: second verifier, then withdraw or the Principal; no third |
| T2 N3 | the fidelity measure has no denominator; it is a lower bound (major) | agree | corrected | §10 settlement verification: five counts per type; lower bound and detection lag stated |
| T2 N4 | "verdict" in three senses; agreed → agreed in part unclassifiable (major) | agree (theme B) | corrected | §6.5 definition; §10 consequence |
| T2 N5 | coders cannot converge; location construct shifted; S/O need history; rules fitted to the GE's audit (major) | agree; validation on a fresh set (T2's proposal, against L2 N8's) | corrected in part | §10 location, consequence, responsibility, aspects; validation on S0622–S0647 (`RULEBOOK-v1.6-CODING-VALIDATION.md`) |
| T2 N6 | tie-break by list order; labels fall to "other" (minor) | agree | corrected | §10 class: primary cause first; labels under dropped qualifier |
| T2 N7 | which code enters a figure; kappa minimum; low agreement; detected by has no rule (major) | agree | corrected | §10 coded measurements (reconciliation, kappa ≥ 20 items, Principal judges sufficiency); detected by a code |
| T2 N8 | X-4 cannot answer its question: no comparator; material vacuous; blinding doubtful (major) | agree; state the limitation, no comparator (RQ-12 deferred) | corrected; no comparator = limitation accepted | §13 X-4 |
| T2 N9 | X-5: missed-home group zero; no frame; no mapping (major) | agree | corrected | §13 X-5: disjoint groups, no-counterpart sample, missed-home group dropped |
| T2 N10 | sample sizes fixed before the frames exist (minor) | agree | corrected | §13 X-4, X-5: rule fixed before reading; sample drawn once the frame exists |
| T2 N11 | A6 narrows critical; defaults lower; "coded once" (major) | agree | corrected | A6 redrafted: high/normal only (the Principal rejected the first draft) |
| T2 N12 | "pointer list only" goes beyond RQ-10; plant lesson not carried (minor) | agree | corrected | §2 step 8 Part A |
| T2 N13 | the Professor's role is thin; perspective claims undetected; rejections unreviewed (major) | agree (theme G) | corrected | §14 role; §6.5 non-edit dispositions |
| T2 N14 | "the Principal's choice" unsupported (minor) | agree; the GE's error | corrected | correction report erratum 1; the Principal decided Int, "feasibility" |
| T2 N15 | "both failed" overstates the X-2 evidence (minor) | agree; the GE's error | corrected | matrix N6-03; §13 X-2 note |
| T2 N16 | X-1's status at activation unresolved (minor) | agree (theme F) | for the Principal | §13; `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md` |
| T2 N17 | workload and duplicate class list (recommendation) | workload: agree as a limit; the class list stays in v1.5's per-window measure, the codes point to it | limitation accepted; not taken in part | open issues §3; §10 class points to the per-window list |
| L2 N1 | "verdict" ambiguity; restatement lines (major) | agree (theme B) | corrected | §6.5 definition |
| L2 N2 | control 2 checks cited lines only (major) | agree | corrected | §6.5 inputs (ii), (iv) |
| L2 N3 | no commissioner; no re-verification; no custody; no verifier time (major) | agree | corrected | §6.5; §10 verifier time |
| L2 N4 | the coding duties have no owner (major) | agree | corrected | §10 coded measurements: first and second coder |
| L2 N5 | detected by is not codable (major) | agree | corrected | §10 detected by |
| L2 N6 | the missed-home rule contradicts §2 step 3 (major) | agree; verified [V] | corrected | §10 class |
| L2 N7 | class cannot be coded blind (major) | agree | corrected | §10: second coder on stripped texts |
| L2 N8 | rules buy agreement at the cost of validity; test on the S0597 sample (major) | agree on the rules; **disagree** on the test set: those 40 items are the disagreements the rules were drafted from, so they cannot validate them | corrected; test set not taken | §10; validation on S0622–S0647 |
| L2 N9 | A6 weakens the critical stop (major) | agree | corrected | A6 redrafted |
| L2 N10 | X-5 groups ill-defined (major) | agree | corrected | §13 X-5 |
| L2 N11 | X-4 blinding against stop; version compared; confirmation (major) | agree | corrected | §13 X-4 |
| L2 N12 | D7 not effective at runtime (major) | agree; verified that it is now effective [V: probe after 21:33:47Z]; cause [I] | corrected | decision record addendum 21:33:47Z, clarification 2 |
| L2 N13 | the [experiment] mark reads as approval (minor) | agree | corrected | header status marks |
| L2 N14 | X-4 categories not a partition (minor) | agree | corrected | §13 X-4: one category each, by precedence |
| L2 N15 | experiment status rules inconsistent; X-1 text stale (minor) | agree | corrected; status for the Principal | §13 experiments line; X-1 note |
| L2 N16 | "of one model family" lost (minor) | agree; verified [V] | corrected | §10 reconstruction-miss class |
| L2 N17 | "kept there" states proposed text as present (minor) | agree | corrected | §10 severity |
| L2 N18 | before/after for closed logs has no home (minor) | agree | corrected | §6.5 control 1 |
| L2 N19 | the measure has no denominator (minor) | agree | corrected | as T2 N3 |
| L2 N20 | overlaps without owners; 14 rows empty (minor) | agree | corrected *(erratum, `RULEBOOK-v1.6-VERIFICATION-2.md` NEW-4, confirmed [V]: not corrected. The empty cells were filled, but 32 of the 50 changed rows still name no owner; status: open)* | matrix overlaps (check M27) |
| L2 N21 | the per-duty time split imports RQ-11; wrong reason cited (minor) | agree | corrected | split removed; correction report erratum 2 |
| L2 N22 | verifier independence differs by type, beyond D1 (minor) | agree on one principle; disagree in part that excluding the window's step-2 reviewer was unfounded, because its findings drive the edits | corrected | §6.5: one principle ("not a reviewer of the same scope"), decided by the Principal |
| L2 N23 | rejected findings close by the editor alone (minor) | agree (theme G) | corrected | §6.5 non-edit dispositions |
| L2 N24 | dropped labels fall to "other" (recommendation) | agree; labels placed under dropped qualifier, not a new class | corrected | §10 class |
| L2 N25 | V14 label; lexical checks (recommendation) | agree on the label; checks stay lexical (a stated limitation) | corrected; limitation stated | check V14; open issues §3 |
| L2 N26 | no new baseline named (recommendation) | agree | corrected | §13 [P5] exception |
