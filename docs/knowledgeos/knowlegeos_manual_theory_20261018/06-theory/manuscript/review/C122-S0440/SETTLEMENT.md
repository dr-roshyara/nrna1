# Window C122: settlement

*2026-11-28. The Professor. Report: `REVIEW-REPORT.md` (sha256 in `SHA256-REVIEW.txt`); inventory `STEP1-INVENTORY.md` (`SHA256-STEP1.txt`). High findings checked against the sources and the book before acceptance: S0440 L240–250, L602, L1649–1656, L3004–3011, L3328–3336, L3497–3498, L722–726, L1536–1541; §9.13 L59 (tombstone drops content); §2.11 (withdrawn, an act); §9.18.5 (ii), (iv); T9-14; CON-0175; §1.16 L29; §8.107 C1 (AuthorityBasis row); §9.23 L66 (the three claims now settled); THEMES row 18.*

| W-nn | Severity | R/N | Disposition | Where |
|---|---|---|---|---|
| W-01 | high | R | accepted: ingestion ≠ acceptance agreed; what confers acceptance diverges (evaluation vs an authorized act); L602 added; "accepted" homonym | C1; title; §8.116.1 item 1; homonyms; index |
| W-02 | high | N | accepted: unit of work meets the refinement condition; version check per versioned object; cross-object checks repeated at the effect or serialised (K6); CON-0243 PROVISIONAL stated | C2; title; §8.116.1 item 2; §8.116.5; index |
| W-03 | high | R | accepted: "history kept" agrees with laws 6 and 8; withdrawal is not the tombstone (content dropped); §2.11, §9.18.5 (ii); "withdrawal" homonym; filename kept, title restated | C3; title; §8.116.1 item 3; homonyms; index |
| W-04 | high | R | accepted: source authority has no field (§1.2; §9.18.5 (iv)); authority to act maps in part; "basis" to §8.107 C1's AuthorityBasis | C3; homonyms |
| W-05 | high | R | accepted: open forks (T9-14; CON-0175), not settled absence; inferred SUPERSEDED under CON-0175; the challenge's tier reading corrected | C3; §8.116.5 |
| W-06 | high | R | accepted: idempotent handlers contradict §8.22 C11 (check before effect); agreement only on keying | §8.116.3 |
| W-07 | high | R | accepted: producer authorisation (§9.18.5 (iv)) then g1, supported or contested; pointer corrected | C1 |
| W-08 | normal | R | accepted: re-quoted; retry = §1.16 L29's second branch | C2 |
| W-09 | normal | R | accepted: the §8.106 C1 citation dropped (its "split" is another sense) | C1 |
| W-10 | normal | R | accepted: R1's material (S0397 L281, L671–689), directly or through S0405; "withdrawal of a perspective" drift | lineage |
| W-11 | normal | R | accepted: §9.23.5's three claims are settled; THEMES row 18 covers S0403–S0426, the extension to S0440 marked Int. **Also corrected in §8.117's header (C123, W9), and in the Professor's report to the Principal** | header; C1 |
| W-12 | normal | R | accepted: index row aligned | index |
| W-13 | normal | R | accepted: "in meaning" | C3 |
| W-14 | normal | R | accepted: re-homed to T0-07, CON-0005 and §2.11 | C3 |
| W-15 | normal | R | accepted: (a) revision, (b) lenses not run, (c) graph softened, (d) commit-then-dispatch, (e) four-valued evaluation and valid_from/until | lineage; C1; C2; C3; §8.116.3; §8.116.4 |
| W-16 | normal | R | accepted: source defects listed | §8.116.4 |
| W-17 | normal | R (role) | accepted: AuthorityRelation mapping application | C3 heading |
| W-18 | normal | R (role) | accepted: Algorithm H and command/handler mappings application | C1, C2 headings |

**Counts:** R 17, N 1; high 7; **role-tag findings 2** (W-17, W-18), as at C121. **Errors the draft introduced:**
- agreement asserted on a point where the source diverges in what confers acceptance (W-01);
- a decided rule (g1, producer authorisation) restated without re-reading it (W-07), as C120's lesson warned;
- a mechanism stretched to cover a condition it does not meet (W-02);
- a homonym mapped to its namesake (withdrawal, authority) though the draft's own homonym line flagged one of them (W-03, W-04);
- open forks stated as settled absence (W-05);
- a contradiction recorded as agreement (W-06).

**Professor's defects:** decided rules (g1 and producer authorisation; the tombstone's content rule) not re-read; open-fork status not checked before "no kind"; a source algorithm's order not read. **For the next windows:** before writing "no kind in D", check T9-14, CON-0175 and the open forks; before mapping a source term to a D term flagged as a homonym, state the sense; re-read g1 and §9.18.5 (iv) whenever AI output or evidence is mapped.

**W's process notes:** none on access. W read S0397 for checking at named lines only.

**Where each finding was found (K5):** W-01–W-18 at the window review.

**Rework (W9):** §8.117 (C123), drafted during this review, carried two of the defects: its C1 cited g1 at §9.18 L55–60 without producer authorisation (W-07's form), and its header's status of §9.23.5 needed W-11's correction (it did not cite it). Corrected before C123's brief; time recorded in C123's STAGE-TIMES.

**Turn 3 and the AoT question:** the window's independence held (confirmed by W).
