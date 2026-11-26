# S3-1d-4: GQ-3 and the Newsletter R1 temporal contract (Principal decision brief)

| | |
|---|---|
| **Status** | **DECISION BRIEF for the Principal. Decides nothing.** The draft wording in §10 is a proposal, not a decision |
| **Author** | Session A. **Interest disclosed:** Session A implemented S3-1d-1 and S3-1d-4, so it benefits if reading M is chosen. To let the Principal check the reasoning, every conclusion below quotes its source. No new technical verification was needed beyond the independent review (`2026-11-26-s3-1d-4-independent-review.md`); no test was run |
| **Inputs** | the independent review; the sources in §2, read directly |

## 1. Executive summary

- **GQ-3's original meaning is a shared mechanism (reading M), not identical values (reading S).**
  - GQ-3 was created to extend one rule, already written for T-1, to AuthorityCheck and K-7.
  - When it was written, every query **took τ as a parameter**. "At one τ" therefore fixed the knowledge state, and "one and the same `governanceClosedThrough`" named the per-organisation boundary every query uses (§3).
  - The sources never asked for identical boundary values across calls.
- **What D-357 actually removed is a shared knowledge moment across calls, not the mechanism.** That touches a **different** requirement: **D-73's "one shared τ per multi-context operation"**, as applied to the newsletter send (M-TDD-01 rev 4 §7; blueprint §5.1 step 6: K-7 "at τ"). This is the genuine open point, and it belongs to Newsletter R1, not to S3-1d-4.
- **The gap has no practical effect today:**
  - until S3-2 can record written rules, K-7 always returns the same platform default, so K-7 "now" equals K-7 "at τ" for any τ;
  - the editor check is, by the accepted sources, a re-check **at send time**, before τ is fixed (blueprint §5.1 steps 2–3; thin slice §6.4).
- **Recommendation:**
  1. Record reading M for GQ-3, reconciled with D-357; GQ-3's T-1 part stays open until S3-1d-3.
  2. Record the Newsletter R1 temporal contract (§5), with **a constraint on S3-2**: once written rules exist, K-7 must again answer for the send's τ.
  3. S3-1d-4 can then be **accepted for development and test with non-blocking notes**, with F5 and F6 fixed before the first consumer.

## 2. Authoritative chronology

| Source | When | What it requires | Later change | Reconciled? |
|---|---|---|---|---|
| D-73 (CR-01 rev 2) | before 2026-11-12 | **"one shared τ per multi-context operation"** (mandatory technical requirement) | — | stands |
| Governance thin slice §6.4 | 2026-11-10 | "**Every answer is 'at d, as known at τ'.** Release 1 typically uses d = τ = now"; "**The consumer re-checks at the act**: send time …" | — | stands |
| M-TDD-01 rev 4 §7 (accepted with conditions, D-210) | 2026-11-12 | "**One send = one τ (D-73):** 1. `send-newsletter(series)` Authorised for the actor **at send time** … 2. Audience = `MembersOfScopeAsAt(scope unit, τ)` … 3. Filter by the participation rule (K-7)" | — | stands |
| IR-R1C-01-R1 §3.4 | 2026-11-12 | problem: the shared boundary was "defined … only for `OfficeCoverageAsAt`"; correction: every Governance query "evaluated 'as known at τ' … **must use the same per-organisation `governanceClosedThrough`**"; proofs: "a τ within it **uses the same boundary**" | — | origin of GQ-3 |
| Blueprint rev 4 (accepted as written, **D-216**; the file's own header still says "PROPOSED") | 2026-11-12 | **G-Q1 (a):** "Every Governance query evaluated 'as known at τ' uses the same per-organisation `governanceClosedThrough`". **GQ-3:** "T-1, AuthorityCheck and K-7 **at one τ** read **one and the same** `governanceClosedThrough`". **§5.1:** step 2 AuthorityCheck "at send time"; step 3 "fix one τ for the send"; step 6 "K-7 `ParticipationRuleAsAt(τ)`" | — | — |
| D-216 (1), (4) | 2026-11-13 | (1) one completion point "**used by** `OfficeCoverageAsAt`, AuthorityCheck and K-7, close then read"; (4) build gates incl. GQ-1 … GQ-3 | — | — |
| D-357 (Q-S3D-2 = A) | 2026-11-23 | "Governance's queries answer **only for τ = the query moment** … a question about an earlier knowledge state is **refused** … **consumers store the answer they act on**" | removes the caller-supplied τ | **not reconciled** with GQ-3's wording or with blueprint §5.1 step 6 |
| S3-1d plan §6 | 2026-11-23 | "GQ-1, GQ-2 and GQ-3 are proven on PostgreSQL" | — | written before D-357's consequence was seen |
| S3-1d-1 (accepted, D-359) | 2026-11-23 | `asKnownNow` (close, then read); `asKnownAt(τ)` refuses τ earlier than the question's arrival | — | its docblock claims "asked together at one τ read one boundary" (overstated: review F2) |
| S3-1d-4 implementation and independent review | 2026-11-26 | first test of equal values **failed** (evidence 01); review: PRINCIPAL DECISION REQUIRED | — | this brief |

## 3. GQ-3: the two readings

| | **M: one mechanism** | **S: one value** |
|---|---|---|
| Wording for it | IR-R1C-01-R1 §3.4 ("must use the same per-organisation `governanceClosedThrough`"); G-Q1 (a); D-216 (1) ("used by … close then read") | GQ-3 ("at one τ … one and the same") |
| Wording against it | GQ-3's "at one τ" | IR-R1C-01-R1 §3.4's stated problem (the rule was missing for two queries, not a value mismatch); with a τ parameter, the knowledge was fixed by τ, so identical boundary values were never needed |
| Compatible with D-357 | yes | **no** for separate calls (each closes to its own moment) |
| Compatible with S3-1d-1 | yes | no (one close per question, no cache) |
| Implemented | yes: AuthorityCheck and K-7 close on the one head | no |
| Demonstrated | holding the head refuses both (review: real evidence); the monotonic part proves nothing (F3) | — |
| Needs a new capability | no | yes: one close answering several questions |
| T-1 part | open (S3-1d-3 not built) | open |

**Conclusion (INFERENCE from the quoted sources):** M is GQ-3's original meaning. S is a literal reading of words written when τ was a parameter. This is a finding about the sources, not a preference. **The Principal decides.**

## 4. Option comparison

| Dimension | **Option M** (record M; T-1 pending) | **Option S** (require identical values) | **Option D** (defer GQ-3 until the consumer is designed) |
|---|---|---|---|
| Source conformity | matches GQ-3's origin and G-Q1 (a), D-216 (1) | matches GQ-3's literal words only | neutral |
| D-357 | compatible | requires a combined query, or reverses D-357 | — |
| S3-1d-1 | unchanged | changed (a shared-close capability) | unchanged |
| GQ-3 | satisfied for AuthorityCheck and K-7 | not satisfied today | open |
| Newsletter R1 | handled separately (§5) | partly addressed (Governance side only; K-4 is Organisation's) | blocks nothing now, decides nothing |
| Implementation impact | test wording only (F2, F3) | a new Governance API | none |
| Risk | the D-73 send question could be forgotten; mitigated by §5 | a mechanism built for a requirement that may not exist | S3-1d-4 stays pending |

## 5. Newsletter R1 temporal contract

**Four different things:**
- **(A)** a query answering as known now;
- **(B)** an operation asking several questions separately;
- **(C)** an operation evaluating several answers against one fixed boundary;
- **(D)** a consumer recording the answers it acted on.

**What the accepted sources require for one send:**

| Answer | Required timing | Source | Possible under D-357? |
|---|---|---|---|
| editor AuthorityCheck | **at send time** (a re-check at the act), *before* τ is fixed | blueprint §5.1 steps 2–3; thin slice §6.4; M-TDD-01 §7 item 1 | yes: (A) plus (D) |
| K-4 audience (Organisation, from Membership C2) | **at τ** | §5.1 step 4; M-TDD-01 §7 item 2; D-73 | yes: Membership keeps history; C2 answers at τ ≤ its boundary |
| K-7 participation rule (Governance) | **at τ** | §5.1 step 6; D-73 | **no** for an earlier τ (refused). **But** until S3-2, K-7 is constant, so the answer "now" is the answer at any τ |
| snapshot | one τ, one transaction | M-TDD-01 §7; D-216 | yes (Communication) |

**Effects:**
- **Today (release 1, no written rules):** no inconsistency is possible. The editor check is at send time by design, and K-7 cannot differ between "now" and τ. D-357's "consumers store the answer they act on" (D) records both.
- **From S3-2 (written rules recordable):** K-7 "now" and K-7 "at τ" can differ. D-73's one shared τ then requires K-7 to answer for the send's τ. That needs either (C) a combined query or rule history (D-357 option B, for rules only). **This is a constraint on S3-2, not on S3-1d-4.**

## 6. S3-1d-4 acceptance implications

| Requirement | Status | Evidence | Open |
|---|---|---|---|
| K-7 rule (D-161, D-168) | met | review §4–5; tests reproduced | — |
| GQ-1 (AuthorityCheck beyond the boundary) | met in S3-1d-2 | earlier evidence | — |
| GQ-2 (K-7 beyond the boundary refused) | met | unit, PostgreSQL, mutant M1 | — |
| GQ-3 | **M:** met for AuthorityCheck and K-7 · **S:** not met | review §8; evidence 01 | the Principal's reading; T-1 part with S3-1d-3 |
| T-1 | not built | — | S3-1d-3 |
| Newsletter R1 readiness | not claimed | — | §5 constraint |
| Production | not authorised | — | — |

**Recommendation:** accept S3-1d-4 for development and test **if reading M is recorded**. Otherwise keep it pending (Option S or D).

## 7. Minor findings: disposition (no fixes now)

| Finding | Class |
|---|---|
| F2 overclaiming docblocks (also S3-1d-1) | documentation correction; before acceptance is cleanest, but not required |
| F3 monotonic assertion presented as GQ-3 proof | documentation and test labelling; with F2 |
| F5 refusal without an explicit verdict | **before the first consumer** |
| F6 standing versus belonging; `InForceUnrestricted` vocabulary | **before the first consumer** (documentation, possibly naming) |
| F7 stale guide status; unreachable `history-not-kept` | documentation correction |
| F9 thin mutation evidence | non-blocking observation (process) |
| F10 `day` is provenance only | non-blocking; relevant with S3-2 |

## 8. Authorisation-record discrepancy

- **The go:** the Principal's implementation go for S3-1d-4 was given in the session of 2026-11-26 ("Implementation GO: Governance S3-1d-4"). Its prompt forbade register edits, so **it is not in the decision register**.
- **Still stating "not authorised":**
  - plan `docs/plans/20261123-0904-…` §9, line 139 ("S3-1d-3, S3-1d-4 not authorised");
  - `.claude/CONTEXT-publicdigit.md` line 22;
  - `DEVELOPMENT-STATUS.md` (§G).
- **Committed:** the implementation, `3659a0785`.
- **Not reconciled here.** It needs a separate authorised documentation act.

## 9. Recommended Principal decision

1. **GQ-3:** Option M, reconciled with D-357; T-1's part open until S3-1d-3.
2. **Newsletter R1:** the temporal contract of §5, including the constraint on S3-2.
3. **S3-1d-4:** accepted for development and test, with non-blocking notes; F5 and F6 before the first consumer; F2, F3 and F7 as a documentation follow-up.
4. **Records:** authorise recording the go, the decisions above, and the plan/CONTEXT/status corrections.

## 10. Draft decision wording (for the Principal's consideration; not recorded)

> **D-[next] (GQ-3 reconciled with D-357).** GQ-3 ("T-1, AuthorityCheck and K-7 at one τ read one and the same `governanceClosedThrough`") means that every Governance query uses **the one per-organisation `governanceClosedThrough`, close then read** (G-Q1 (a); D-216 (1); IR-R1C-01-R1 §3.4). Under D-357 each query answers as known at its own moment. Identical boundary values across separate calls are **not** required. GQ-3 is proven for AuthorityCheck and K-7 by the shared-head refusal; its T-1 part is proven with S3-1d-3.
>
> **D-[next+1] (Newsletter R1 temporal contract).** In one send, the editor's AuthorityCheck is made **at send time** and stored with the issue (thin slice §6.4; blueprint §5.1 step 2). The audience (K-4) and the participation rule (K-7) apply **at the send's one τ** (D-73). While no written participation rule can be recorded, K-7's answer as known now is its answer at any τ. **S3-2 must not make written rules recordable unless K-7 can answer for the send's τ** (a combined query or rule history), so that D-73 holds.
>
> **D-[next+2] (S3-1d-4).** Governance S3-1d-4 (`ParticipationRuleAsAt`, commit `3659a0785`) is **accepted for development and test**, with the independent review's non-blocking notes. F5 and F6 are resolved before the first consumer; F2, F3 and F7 are corrected in a documentation follow-up. Not production.

**Traceability:** D-73, D-161, D-168, D-210, D-216, D-357, D-359 · thin slice §6.4 · M-TDD-01 rev 4 §7 · IR-R1C-01-R1 §3.4 · IR-R1C-01-R2 §3.3 · blueprint rev 4 G-Q1, GQ-3, §5.1 · S3-1d plan §6, §9 · review `2026-11-26-s3-1d-4-independent-review.md`.
