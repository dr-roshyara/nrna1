# Check: package v3.3 and decision sheet v2 (read-only; the package wins on conflict)

**Integrity.** v3.3 `f8a757d1…6a66d828` matches the request; v3.2 `cab66370…` is unchanged. Sheet v2 sha256: `69706f03f6555004f8f98e2b94baaba67823e97b71919e13c62bf8d58019b8d2`.
**VERDICTS.** Package v3.3: **PASS_WITH_LIMITATIONS**. Sheet v2: **PASS_WITH_LIMITATIONS**. **Overall: both can go to the human.** One line-number fix is recommended (L1); it decides nothing.
**v3.3 diff against v3.2.**
- Only three places changed: the header (l.3), a new change-log section (l.34–39), and the recommendation line (v3.2 l.100, now l.106). No number changed.
- "1a∨1b; (b-combine)" is coherent with the compatibility line, now at l.97 ("1a∨1b → (b-combine) only"). The original "1b" is disclosed, the line is still labelled INFERENCE, and the C-2 limit of 20 % is stated.
- INFO: choosing "1a∨1b" over "1b; (b-sub)" is the orchestrator's own, disclosed choice. It selects nothing for the human.
**Sheet v2: S1–S9 all RESOLVED** (sheet line numbers):
- S1: l.23 gives the full recommendation, labelled INFERENCE, "corrected in v3.3", with the 20 % limit.
- S2: l.23 "power 1.00 in two profiles" is correct (BASE and CEIL, H5 v1.1 :108).
- S3: l.33–35 "except 1c" matches the P1-5 condition and the 1c deferral.
- S4: restored options at l.29 (X-6 other), l.37 (P1-3 other), l.52 (X-5 defer) and l.47 (P3-7 per condition, validated first).
- S5: l.45 gives P3-2's α condition; l.49–51 limit P3-3 and P3-4 to D1 or D3.
- S6: l.39 says the Holm-level derivation is "open"; the old INFO item 4 is removed.
- S7: l.26 uses v3.2's wording.
- S8: l.67 names P1-2, P2-1, P2-7 and P3-6, and P2-7 and P3-6 are now in Tier 1.
- S9: l.7 is labelled INFERENCE; l.56 is marked "added by this sheet"; l.25 adds "by the frozen test".
**Faithfulness to v3.3.**
- All 24 §7 items are present. No listed option was added or dropped; P1-4, P2-3, P2-5, P2-6 and P3-8 are named without their options.
- No consequence is overstated or softened, and nothing that v3.3 leaves open is settled.
- The suggested order (l.64–69) only sequences items; it smuggles in no scientific choice.
**Findings.**
1. **L1 MINOR (line-number drift).** v3.3 inserted 6 lines (l.34–39), so every v3.2 line after l.33 moved down by 6.
   - Sheet l.5 says its references are "v3.2/v3.3", but they are v3.2 numbers. In v3.3, l.181 is the X-6 line (P1-6 is l.187), l.175 is X-5 (X-6 form is l.181), and refs l.80/49/51/170 are each off by 6.
   - v3.3's own new text drifts the same way: l.37 cites "l.91" (now l.97) and l.38 cites "l.49/l.170" (now l.55/l.176).
   - *Repair:* say "line numbers are v3.2's", or add 6 to each reference to a line after l.33.
2. **INFO (carried over, unrepaired by design).** Still stale: "re-check pending" (v3.3 l.55), "unreviewed" (l.176) and "v1→v1.2" (l.57). The header's "to be confirmed by the re-check" is now confirmed.
