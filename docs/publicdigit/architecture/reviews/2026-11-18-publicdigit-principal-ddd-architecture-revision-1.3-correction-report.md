# Correction report: PublicDigit Principal DDD Architecture, Revision 1.3 (2026-11-18)

**Source of the corrections:** the Principal DDD architecture review of Revision 1.2.1 (2026-11-18). It contains findings 1–10, document problems A–B and the recommendation "a Revision 1.3 correction pass, not another broad architectural redesign". The Principal accepted that recommendation.
**By:** Claude (Session A). **Not an independent review.**
**Files:**
- new `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.3.md`;
- **Revision 1.2.1 unchanged** (SHA-256 `d4d56d289067133e…`).
- Diff: 76 lines added, 31 removed.

**Status:** working reference, not ratified (**D-290**). **Nothing is decided or authorised by this pass.**

## 1. Each finding: what was done

| Review item | Verified against the text? | Done in 1.3 |
|---|---|---|
| **A** precedence contradiction | **yes**: "The decision record wins wherever any of them differ" contradicted items 1–2 of the list | **CH-27**: obligations (law, the organisation's rules) separated from PublicDigit design authority (record → baseline → Product Principles → this document) |
| **B** "seven contradictions stay open" | **yes**: §26.1 itself shows C-4 not adopted, C-5 and C-7 settled | **CH-28**: four open (C-1, C-2, C-3, C-6), three settled |
| **1** former-member access too broad | **yes**: §10.5 "no forum reading, directory or newsletter" vs §14 "workers and guests read where placed" | **CH-31**: the End ends *member-capacity* access only; other capacities are evaluated separately |
| **2** standing, scope and authority conflated in §18.1 | **partly**: see §2 (disagreement) | **CH-32**: three questions with three owners, **keeping** the accepted delivery path |
| **3** "each step waits" overgeneralised | **yes** | **CH-29**: three classes of step; the classification of each step stays **OPEN A-1** |
| **4** G-1 … G-3 (requested-unit retention) | already open in §20.0.1 and §25 | **no change needed**: kept open for S4 tactical design; G-3 may need a decision under Q-207 |
| **5** legacy is a transition risk | **yes** | **CH-34**: X-8 is a transition decision; inventory the live behaviour first; nothing frozen or changed |
| **6** notification eligibility incomplete | already handled: N-1 names lapsed and suspended members, workers and guests; Q-158 is open | **no change needed** |
| **7** three ownerships not distinguished | **yes**: §6 [RAT] row vs §10.2 [PRO] | **CH-30**: application record [RAT], procedure versions [PRO A-1], step authority [RAT D-149] |
| **8** Finance scope consistency | **checked**: §6 labels it "ratified [DEF] · D-220 · [AGR] later"; diagrams 1 and 2 label Finance "DEF"; §13.1 keeps the roadmap [AGR] | **no change needed**: already consistent |
| **9** BR-5 outcome open | already open (Q-BR5) | **CH-35**: the architect's interim reading added, labelled **[PRO]**, not a decision |
| **10** legal per jurisdiction | already said "per organisation type and per jurisdiction" | **CH-36**: each answer is a per-capability release and design prerequisite |
| **§4** status out of date | **yes** (§27.4 as of 2026-11-17) | **CH-33**: D-276 … D-290; P-2 control accepted ≠ baseline signed |
| header | — | **CH-26**: D-290 status, authors, record range |

## 2. Disagreement (Finding 2), stated first in the reply to the Principal

The review asks that "the consuming context must obtain each answer from its actual owner" and that "K-4 must not become a substitute for Membership's membership facts".

- **Agreed:** standing, belonging and authority are **three questions** and must never collapse into one check.
- **Not adopted literally:** the accepted direction rules (**D-210 §4**, ratified with D-214) say **"Communication and Deliberation never read Membership"**. The accepted design delivers Membership's intervals **through Organisation's K-4 published language, forwarded unchanged**, and **the consumer computes `InForceUnrestricted`**; Organisation never computes it (D-177 §12, F-01).
  - "Obtain each answer from its actual owner" read as a direct Deliberation → Membership read would **reopen a ratified rule**.
  - CH-32 therefore separates the *owners* while keeping the *channel*.
  - **Reversing the channel would need a Principal decision.** It is not proposed.

## 3. Not changed, on purpose

- **No proposal was promoted, and no open item was answered.** That covers C-1, C-2, C-3, C-6, A-1, A-2, B-1, B-2, G-1 … G-3, N-1, N-2, A-5, Q-158, Q-207, Q-BR5 and X-8.
- **No new contract, aggregate or context.**
- §0.1 (register of proposals), §20 (coordination options) and §24 (business decisions) are unchanged.

## 4. Checks

- **Every changed passage was located by an exact, unique text match** before being replaced (20 replacements, each asserted unique).
- Diagram 3's note was changed (text only). **Mermaid was not rendered**, because no CLI is installed; it was checked for unchanged syntax. The other 10 diagrams are unchanged.
- **The real 1.2.1 hash is cited.** A first draft of the header carried an invented prefix; it was found and corrected before commit.

## 5. Addendum (later on 2026-11-18): CH-37, D-291 recorded

- **The Principal decided C-1 / A-2 (D-291).** CH-37 updates §1, §3.2 (T-06, T-08), §10.3, §12.3 (5), §25, §26.1, §26.2 R-2, §27 and the §28 checklist.
- **Not changed:**
  - D-167 (unchanged by the decision);
  - the [PRO] Governance model in §12.3 (2) and (4);
  - A-2b, which stays open.
- **Applied by the decision's own principle (2):** MBR-013 (T-06) is not a platform default either. If the Principal reads it otherwise, this line is to be corrected.

**Traceability:** D-149 · D-153 · D-167 · D-172 · D-177 §12 · D-207 · D-210 §4, §6 · D-214 · D-218 (3) · D-220 · D-276 … D-290 · X-8 · Q-BR5 · PBDIGIT-347 · PBDIGIT-385.
