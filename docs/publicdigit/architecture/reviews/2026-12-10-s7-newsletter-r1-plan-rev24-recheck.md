# S-7 Newsletter R1 plan Rev 2.4: short independent re-check (summary record)

- **Object:** plan Rev 2.4 at `60bac8318`. **Reviewer:** independent, read-only subagent. **Verdict: VERIFIED WITH OBSERVATIONS.**
- **Confirmed:** the claim SQL makes a double claim impossible under READ COMMITTED (the subquery's `FOR UPDATE` re-check and the outer UPDATE's EvalPlanQual each suffice); no deadlock (row lock then advisory lock; the opt-out command only takes the advisory lock); no lost suppression (a later READ COMMITTED statement sees opt-outs committed before the lock).
- **Findings:** S7R24-1 (major, text) the draft/close default remained in §4 and AC-3; S7R24-2 §15 garbled; S7R24-3 token-clearing rule and sweep predicate; S7R24-4 every post-claim write compare-and-set, lease vs contact timeout; S7R24-5 `handed-to-provider` terminal under Q-14; S7R24-6 tidy-up; observations on the claim wording, the loop, the full outer guard, re-subscribe's lock.
- **Readiness:** ready for the Principal's decisions once S7R24-1 is fixed. **All applied in Rev 2.4.1** (plan §17f).
