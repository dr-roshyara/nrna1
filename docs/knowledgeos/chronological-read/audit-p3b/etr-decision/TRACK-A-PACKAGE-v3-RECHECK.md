# Recheck: TRACK-A-AUTHORIZATION-PACKAGE-v3.md (independent, read-only, 2026-10-11)

**VERDICT: PASS_WITH_LIMITATIONS.** All six v2 errors (E1–E6) and all five PARTIAL v1 findings are now resolved. None of the leftover problems below changes what the human is deciding. They can be fixed in place or shown to the human as limitations. Same boundaries as before: no corpus, ledger data, hold-out, reviews/** or F-Series content was read.
**Status**
- E1 RESOLVED: P3b l.465-468 confirms S5 BATCHES → S5a cross-object pass → S5b corpus pass → S5c.
- E2 RESOLVED: GL:403 confirms OMQ-14 was decided as per-label; O3a and O3b state the reversal.
- E3 RESOLVED: O3a is now the P3b-amendment route, independent of Decision A; O3b is the v1.2 route.
- E4 RESOLVED: the text now says "may reduce", and feasibility is marked unverified.
- E5 RESOLVED: caveats added; the act text says the schema extends §13.6 and `p3b_read_source.py` stays unchanged.
- E6 RESOLVED: D-ETR-0 is now a separate yes/no; O1 and O4 differ only in the record, and v3 says so.
- v1 findings RESOLVED: #1 (S5a/S5b plus D-04), #6 (all four channels plus the conditional H-19 step), #9 (§9E.1/§9E.2 apply in O3a), #10 (D-ETR-3 scopes 2C; O3a has act text), #11 (ledger lines attributed; F-lane overlap disclosed as not inspected).
**Citations**
- Accurate: P3b l.465-468, GL:403, ARCH:109, RESEARCH-LEDGER l.8 and l.43.
- DA l.27-30 is one line short. It holds the heading plus DEFER, A and B. Option C, which v3 also cites ("B/C adopt v1.2"), is at l.31. Repair: l.27-31.
**Residual limitations (minor)**
1. Ledger row 23 is tagged FACT but is broader than its source.
   - l.8 is scoped to the pass-0 material (20 S4 objects), not to "unaudited material" generally.
   - l.43 says an entry reaches HYPOTHESIS only when all its fields are filled. So the OBSERVED/EXPLORATORY cap applies only to entries with missing fields, which is DERIVED.
   - Repair: tag the row DERIVED and narrow its wording.
2. Row 21 says Phase 2 starts "from a **Phase-1** theory object, thread or cluster". RA-13 (ARCH:365) only says such an object "exists". The "Phase-1" qualifier is inference. It is harmless, because row 22 is already marked DERIVED.
3. The D-ETR-0 act text allows work in PROD's `.git` outside run-3 windows ("nothing in PROD's `.git` during run-3 windows"). That is weaker than the isolation in v1 §5.7. G-LOG-0117 also lists separating engineering checkouts from PROD's `.git` as an open G3 item (GL:1905). Repair: "outside PROD's `.git`" without the time qualifier.
4. O3b has no act text. That is acceptable, because it is not recommended and depends on the separate Decision A package.
**Can each decision be made independently?**
- **D-ETR-0:** yes. One coupling should be stated: O3a and O3b list "the ETR reader (D-ETR-0)" as a prerequisite, so choosing O3 implies D-ETR-0 = yes.
- **D-ETR-1:** yes; it is a single choice among O1, O3a, O3b and O4.
- **D-ETR-2:** not cleanly separable. O3a's definition already includes "the firewall of §3", so D-ETR-2 = no contradicts O3a. Repair: either drop the firewall from the O3a row, or make D-ETR-2 "confirm, as a condition of O3".
- **D-ETR-3 and D-ETR-4:** yes, as decisions conditional on O3. D-ETR-4 carries its own feasibility precondition.
**Overclaims:** none material. "The gain is time, not evidence" and "low-risk … modest value" are labelled INFERENCE. The recommendation (D-ETR-0 narrowly; D-ETR-1 = O1) follows from the cited facts.
