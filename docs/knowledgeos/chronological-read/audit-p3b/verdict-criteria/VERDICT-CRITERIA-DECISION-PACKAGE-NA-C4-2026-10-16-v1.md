# Decision package: failed, conflicting and repeated audits of J1/J3 rulings (open items N-a and C-4 of verdict criteria v1.8)

> # ⛔ DECISION PACKAGE — DECIDES NOTHING, CHANGES NO PROPOSAL VERSION

> **Review status (round 12a): NEEDS-REVISION** (material M1–M4). Superseded by v2 (same name without -v1), which was itself found NEEDS-REVISION in round 12b. Kept unchanged below this note as the reviewed version (sha256 before this note: `68f4c7b0…7888`).

| | |
|---|---|
| **Subject** | `VERDICT-CRITERIA-PROPOSAL-v1.8.md`, sha256 `469fddcabf196e5f89ffd51b39ecd01422620857e2ff09d3cb8f05068118a1d7` (W `9a220f613`); §22.3 rows N-a and C-4; §22.4 |
| **Why now** | The round-11 review found N-a with C-4 to be the **only open item that can push toward a false ROBUST or a false NCTF**. It must be decided before any S5 data (v1.8 §22.4; OP l.191) |
| **Authority** | G-LOG-0140 (drafting and review). This package changes no rule. Option (a) below would be a new mechanism and needs its own authorization; option (b) is an acceptance the Principal records |
| **Inputs** | v1.8 only (l.69 link graph and conflicts, l.75-76 E_close and ordering, l.88-96 dispositions, §6.2 N3/N6, §8.2 J1–J5, §22.3–22.4), and the formal restatement in `audit-p3b/20261016_S-SERIES-SYSTEM-ARCHITECTURE-C4-AND-STATUS.md` §5. No data of any kind |

Labels: **FACT** (cited by v1.8 line), **DERIVED**, **PROPOSAL**, **HUMAN**.

---

## 1. The problem, precisely

**FACT (what v1.8 says):**
- **Rulings.** Every J1 pair ruling is made during the recovery pass and frozen at E_close; no ruling made after E_close is used (l.69).
- **Conflicts.** Two conflicting rulings on the same pair "are escalated (J5) and the pair counts as unruled until resolved" (l.69). How a conflict is resolved, by whom, and how often, is not stated.
- **Audits.** J5 is "independent audit of every J1 and J3 ruling that a verdict relies on" (§8.2). "Relies on" is known only after the verdict computation, so the audit happens after E_close and, as written, after a §8.1 computation.
- **No failure effect.** The text states no effect of a failed audit (N-a). It also does not limit repeated audits or repeated conflict resolution (C-4).

**DERIVED (the defects):**

| # | Path | Direction |
|---|---|---|
| D1 | A J1 ruling fails its audit, but nothing removes it, so it still supports coherence (an L ruling) or a (c′) showing (an X ruling) | either: a **false ROBUST** or a **false NCTF** |
| D2 | A ruling is re-audited until an audit passes ("audit shopping") | either |
| D3 | A conflict is "resolved" by repeated new rulings until the wanted value appears | either |
| D4 | Audits are chosen and run after the outcome is visible, because "relied on" is computed from it, so an auditor can target the rulings that decide the outcome | either |
| D5 | A J3 concurrence (ground iii) fails audit and has no stated effect | toward a false disposal (NCTF) |

D1–D5 are the only open paths in v1.8 to a **wrong determinate** outcome. Every other open item forces at most OPEN (v1.8 §22.3; round-11 review).

## 2. A formal lens: pair data as three-valued leaves

**Encoding (DERIVED; architecture document §5).**
- Each pair p of a candidate T gets a Kleene value ℓ(p) ∈ {⊤, ⊥, ?}: linked, not linked, or unruled/conflicting.
- The strict graph (used for coherence (c)) has the edges with ℓ = ⊤. The optimistic graph (used for incoherence (c′)) has the edges with ℓ ≠ ⊥.
- So "S is connected" is a strong-Kleene formula over the leaves ℓ:
  - ⊤ if S is connected through ⊤-edges alone;
  - ⊥ if S is disconnected even when every ? counts as an edge;
  - ? otherwise.
- A J3 concurrence is a leaf as well: ground (iii) is available (⊤), refused (⊥), or not established (?).

**Information order.** Order the values by information: ? ⊑ ⊤ and ? ⊑ ⊥.

**Lemma A (downgrade safety; DERIVED).** The strong-Kleene connectives are monotone in the information order. So replacing a leaf value v ∈ {⊤, ⊥} by ? can move every derived value — disposition, disposal, outcome — only **down** the information order: from determinate to ?, never from ⊤ to ⊥ or back.
- For the verdict this means a downgrade can turn ROBUST into OPEN, or NCTF into OPEN, and **never** ROBUST into NCTF, NCTF into ROBUST, or OPEN into either.
- *Proof sketch.*
  - Coherence (c) uses only ⊤-edges, so removing one cannot create a coherent set.
  - Incoherence (c′) needs disconnection with ? counted as an edge, so turning ⊥ into ? cannot create an incoherence showing.
  - (a)/(a′) and (b)/(b′) do not involve ℓ.
  - ROBUST is an existential over coherent cores; NCTF is a universal over shown-incoherent sets. Both are monotone in their leaves. ∎

**Consequence.** The safe way to treat any doubtful ruling is to **downgrade its leaf to ?**. That is exactly v1.8's own convention for conflicts ("counts as unruled", l.69). The defects D1–D5 arise because doubtful rulings are *not* reliably downgraded (D1, D5), or because the downgrade can be undone selectively (D2–D4).

## 3. The options

### Option (a): one binding, pre-assigned, blind audit per ruling, before any verdict computation (PROPOSAL; a new mechanism)

| Element | Rule | Closes |
|---|---|---|
| a1 Scope | Every J1 ruling of every manifest candidate, and every J3 concurrence, is audited — **all of them**, not only those "relied on" | D4: no targeting, because the set is fixed by the manifest, not by the outcome |
| a2 Auditor | One auditor per ruling, **assigned before the ruling is seen**, recorded in the manifest at E_close, and never the ruler. The audit is made under the Blind J1 conditions (l.69) | D2: no auditor choice after the fact |
| a3 Timing | Audits are made after E_close and recorded, with a hash, **before the first §8.1 computation**. The ordering duty of l.76 extends to them | D4 |
| a4 Effect | The audit agrees → the leaf keeps its value. The audit disagrees, or is missing at the first §8.1 computation → the leaf becomes **?**. J3: ground (iii) is unavailable unless the audit agrees | D1, D5, by Lemma A only toward OPEN |
| a5 Finality | No re-audit and no re-ruling. A conflict existing at E_close stays ? (v1.8 already says so); conflicts are not "resolved" after E_close | D2, D3 |

**What (a) guarantees (DERIVED from Lemma A):**
- A wrong determinate outcome now needs the ruler **and** the auditor to be wrong in the same direction on the deciding pair.
- Every audit failure can move the outcome only toward OPEN.
- D1–D5 are closed as paths to a false ROBUST or NCTF.

**What (a) costs and leaves (DERIVED; declared):**
- **Effort.** It doubles the J1 effort: n(n−1)/2 audits per candidate, beside the same number of rulings (v1.8 l.96).
- **Lever toward OPEN.** An auditor who fails or skips audits forces OPEN for the affected sets. This is the same class as D-B/D-F: it can only force OPEN, and it is recorded.
- **Asymmetric effect, same form.** The rule is symmetric in form but not in effect, because ROBUST and NCTF rely on different numbers of rulings:
  - **ROBUST** needs one core, held together by at least k_min − 1 ⊤-edges (a spanning tree).
  - **NCTF via (c′)** needs **every** relied-on ⊥-ruling to survive. With k_min = 2, each pair of C\*(T) that is not shown incoherent by (a′)/(b′) relies on its own X ruling.
  - *Illustration, not a study:* suppose an auditor wrongly fails a correct ruling with probability δ, independently. A ROBUST core with 2 edges survives with probability (1 − δ)². A disposal relying on m X rulings survives with probability (1 − δ)^m. With δ = 0.02: about 0.96 for the core; for m = 190 (one candidate of 20 pairwise unlinked claims), 0.98^190 ≈ 0.02.
  - So under (a), **NCTF through disconnection becomes much harder to reach**; the extra failures turn into OPEN, never into the wrong determinate outcome.
  - This mirrors the logical asymmetry already in the criteria: NCTF is a universal statement and must be shown for every subset (OP l.174; v1.8 N3). (a) makes that cost explicit; it does not create it.
  - It is also a reason to prefer (a′) or (b′) disposals (UNSAT certificates, derived contradictions) over (c′) where possible. That is advice, not a rule.
- **Not independent.** If ruler and auditor are the same model, their errors are correlated and the double-error protection is weaker than the formula suggests. This must be disclosed. Whether J1/J5 are human, model or mixed is not settled anywhere (HUMAN, §5 Q-c).

**Equivalent form.** (a) is the same as **two independent blind rulings per pair, with agreement required**. Under that reading the "audit" is simply the second ruling. The analysis does not change.

### Option (b): accept N-a/C-4 as a final, pre-data limitation, with mandatory disclosure (HUMAN acceptance; no new rule)

| Element | Content |
|---|---|
| b1 | The adoption act names N-a and C-4 as final limitations, fixed before any S5 data (v1.8 §22.4) |
| b2 | Every permitted wording (§5.7, §6.5, §7.4) gains a disclosure slot: "J1/J3 rulings relied on whose audit failed, was repeated, or followed a conflict resolution: [list, with the full audit history]". This is a reporting correction, of the kind already made in R11-3 |
| b3 | The human weighs the list at J4, and may reject the computed outcome (`HUMAN-REJECTED` → OPEN) |

**What (b) leaves (DERIVED):**
- **False outcomes remain possible.** D1–D5 can still produce a false ROBUST or a false NCTF. Disclosure makes them visible; it does not prevent them.
- **The safeguard is applied after results.** The J4 human becomes the error filter, and acts **after** seeing the outcome. That is the kind of choice after results that OP l.191 restricts. J4 rejection exists anyway, but under (b) it carries a load the criteria themselves do not.
- **Cost.** No extra effort. Every audit and its history must still be recorded.

### Option (c), noted for completeness: defer the decision

This is not a real option for adoption. Settling the item after S5 data would be a rule change after results (OP l.191; v1.8 §11.10). A deferral therefore keeps v1.8 unadoptable.

## 4. Comparison

| Criterion | (a) binding blind audit | (b) accepted limitation |
|---|---|---|
| False ROBUST / false NCTF via D1–D5 | closed (needs a correlated double error) | open; disclosed |
| Moves outcomes only toward OPEN | yes (Lemma A) | — |
| Timing or targeting lever | closed (all audits pre-assigned, before computation) | open (D4) |
| Lever toward OPEN | yes (an auditor failing or skipping); recorded | none added |
| Effect on NCTF via (c′) | much harder; illustration (1 − δ)^m | unchanged |
| Effort | doubled J1 effort | none |
| New mechanism | yes: needs its own authorization and a full review, given the history of additive repairs | no |
| Consistent with v1.8's own convention ("conflict ⇒ unruled") | yes: it extends that convention to failed audits | — |
| Load on the human after results | none added | J4 becomes the error filter |

## 5. Recommendation and questions (none decided here)

**Recommendation (PROPOSAL): option (a).**
1. It is the only option that removes the paths to a false ROBUST or false NCTF.
2. It does so with one principle the criteria already use: doubt means ?.
3. By Lemma A, it cannot introduce a new path to a false determinate outcome, so its failure modes are confined to OPEN. That property is exactly what the earlier additive repairs lacked, and it is testable mechanically with the information-monotonicity test (architecture document §6.5).

Its real cost is that NCTF through disconnection becomes harder to reach, and that cost should be accepted knowingly.

**Questions for the Principal, one at a time:**
- **Q-a.** Option (a) or option (b)?
- **Q-b** (only if (a)): authorize drafting (a) into a v1.9, followed by a full, fresh adversarial review. The draft must use exactly a1–a5 and nothing else.
- **Q-c** (both options): who rules J1 and who audits J5 — humans, model sessions, or mixed? This decides how independent the "independent audit" is, and must be disclosed in every outcome's wording. It is not settled in any governing document.

Not affected: V-1…V-13 stay open; v1.8 is unchanged; nothing is adopted.

## 6. Boundaries

No corpus, S5 data, batch inputs, ledgers, archives, hold-out or seal-list material was read. No study was run: the probability figures in §3 are one-line arithmetic illustrations, not results. No governance act; no frozen artifact changed; nothing pushed.
