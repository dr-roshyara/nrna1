# Decision package v2: failed, conflicting and repeated audits of J1/J3 rulings (open items N-a and C-4 of verdict criteria v1.8)

> # ⛔ DECISION PACKAGE — DECIDES NOTHING, CHANGES NO PROPOSAL VERSION

> **Review status (round 12b): NEEDS-REVISION.** Material finding N1: the audit freeze in (a5-ii) is not ordered before the verdict computation, so audits can be recorded after the outcome is visible; this reopens D4, and the §4 claim "timing lever: closed" is false. Minor: conforming edits still incomplete (M4/m2); the l.69 and l.94 conflict readings are fused; there is no code for an unaudited pair; the audit-close stopping rule has no fallback; audit timing versus E_close and Kind P rulings is unstated. Lemma A holds under C1–C4. **Not revised further; see the review record, round 12.**

| | |
|---|---|
| **Subject** | `VERDICT-CRITERIA-PROPOSAL-v1.8.md`, sha256 `469fddcabf196e5f89ffd51b39ecd01422620857e2ff09d3cb8f05068118a1d7` (W `9a220f613`); §22.3 rows N-a and C-4; §22.4 |
| **Version** | v2. It answers the independent review of v1 (`…-2026-10-16-v1.md`, sha256 `68f4c7b0…7888`; NEEDS-REVISION: material M1–M4, minor m1–m7). v1 is kept unchanged. The review record is `VERDICT-CRITERIA-REVIEW.md`, round 12 |
| **Why now** | Round 11 found N-a with C-4 to be the only open item that can push a **frozen candidate's** verdict to a false ROBUST or a false NCTF through its link graph. It must be decided before any S5 data (v1.8 §22.4; OP l.191) |
| **Authority** | G-LOG-0140 (drafting and review). This package changes no rule. Option (a) would be a new mechanism and needs its own authorization; option (b) is an acceptance the Principal records |
| **Inputs** | v1.8 only, plus the formal restatement in `audit-p3b/20261016_S-SERIES-SYSTEM-ARCHITECTURE-C4-AND-STATUS.md` §5. No data of any kind |

Labels: **FACT** (quoted or cited by v1.8 line), **DERIVED**, **PROPOSAL**, **HUMAN**.

---

## 1. The problem

**FACT (quoted from v1.8):**
- l.69: "every J1 pair ruling is made during the recovery pass and hashed into the manifest; a pair unruled or conflicted at E_close stays unruled for the verdict, and no ruling made after E_close is used."
- l.69: "Two conflicting rulings on the same pair are escalated (J5) and the pair counts as **unruled** until resolved."
- l.270: `INSTRUMENT` fires on "conflicting J1 pair rulings". Its resolving evidence includes "the J5 resolution".
- l.313: "J5: independent audit of every J1 and J3 ruling that a verdict relies on …, and the resolution of any conflicting rulings".
- §5.8 (l.171) and N6 (l.221): the reproduction "audits every J1–J3 ruling the verdict relies on (J5)".
- l.78: Kind P candidates are registered before any S5 data with their GL hash. Their J1 rulings conflict with "made during the recovery pass" (open item N-b).
- No sentence states the effect of a **failed** audit, or limits repeated audits or repeated conflict resolution.

**DERIVED:**
- "Relied on" is known only once the verdict is computed. So as written, J5 audits take place after a §8.1 computation.
- There is an internal tension: l.69 freezes a conflicted pair at E_close, while l.270 and l.313 speak of a J5 "resolution". That tension is where D3 comes from.

| # | Path inside a frozen candidate's link graph | Direction |
|---|---|---|
| D1 | A J1 ruling fails its audit, but nothing removes it | a false ROBUST (an L ruling) or a false NCTF (an X ruling) |
| D2 | A ruling is re-audited until an audit passes | either |
| D3 | A conflict is "resolved" (l.270, l.313) by new rulings until the wanted value appears | either |
| D4 | Audits run after the outcome is visible, so the auditor can target the rulings that decide it | either |
| D5 | A J3 concurrence (ground iii) fails its audit with no stated effect | toward a false disposal |

**Scope (corrected from v1, finding M1).** D1–D5 are the open paths to a wrong determinate outcome **inside the frozen link graphs of manifest candidates**. They are **not** the only open paths overall. Other open items can also change which determinate outcome is reached:
- the candidate-generation window (V-13, B-5, v1.8 §11.11: "an omitted candidate can ease NCTF or hide a ROBUST candidate");
- non-deterministic steps (N-c: "acceptance by chance");
- adoption timing (C-1).

**Generation is not repaired by any post-close audit.** Counterexample (INFERENCE):
- Claims a and b truly form a coherent theory.
- During the pass, {a, b} is wrongly ruled "not linked", and the procedure emits T₁ = {a} and T₂ = {b}.
- With k_min = 2, both are disposed vacuously, so the result is NCTF.
- No manifest candidate contains the pair, and by locality (l.68) no audit after E_close can change either verdict.

Rulings that shape generation can be protected only **before E_close**, inside the procedure. That is part of the V-13 window and the N2 (d) test, not of this decision.

## 2. A formal lens and its conditions

**Encoding (DERIVED; architecture document §5).**
- Each pair p of a frozen candidate gets a Kleene leaf ℓ(p) ∈ {⊤, ⊥, ?}: linked, not linked, or unruled/conflicting.
- Coherence (c) uses the edges with ℓ = ⊤; incoherence (c′) uses the edges with ℓ ≠ ⊥.
- A J3 concurrence is a leaf too. In v1.8 it is effectively two-valued, because "refused" and "not established" have the same effect on C\*(T).

**Outcome order (definition, finding m1).** OPEN ⊑ ROBUST and OPEN ⊑ NCTF. ROBUST and NCTF are incomparable. "Moving down" means moving to OPEN.

**Lemma A (downgrade safety; DERIVED).**
- **Claim.** Under conditions C1–C4 below, replacing one J1 or J3 leaf value ⊤ or ⊥ by ? moves the computed outcome only down the outcome order: ROBUST → OPEN or NCTF → OPEN, never between ROBUST and NCTF, and never from OPEN to either.
- **Conditions:**
  - **C1:** the manifest is fixed; downgrades never feed back into candidate generation (generation is not monotone; see §1).
  - **C2:** checkers are sound.
  - **C3:** the outcome order above.
  - **C4:** a leaf is rewritten only by an **evidence event** (a recorded ruling, audit or conflict), never by a clock, ordering or operator event.
- **Proof sketch:**
  - (i) ⊤ → ? removes a coherence edge, so coherence can only be lost. ⊥ → ? adds an incoherence edge, so (c′) can only be lost. (a)/(a′) and (b)/(b′) do not involve ℓ.
  - (ii) A J3 downgrade returns a claim to C\*(T). That only adds subsets that must be shown incoherent, or ends a vacuous disposal. It cannot create a ROBUST core, because the claim still fails CA-3.
  - (iii) ROBUST is an existential over coherent cores, so it can only be lost.
  - (iv) NCTF needs N3 (a universal, can only be lost), N4, and N5, a negated existential over cores that alone would become *easier*. But N3 implies N5 through exclusivity (v1.8 l.224), which rests on C2. So NCTF can only be lost.
  - (v) N1, N2 and N4 do not involve ℓ. ∎
- **Verified** by the independent review of v1 (round 12): it could not break the lemma, and confirmed it holds with C1–C4.

**Consequence.** The safe treatment of a doubtful ruling is to downgrade its leaf to ?, as v1.8 already does for conflicts. **Condition C4 constrains every option:** no rule may make "missing" or "late" itself rewrite a leaf. v1 broke C4 (finding M2).

## 3. The options

### Option (a-narrow), as v1.8 §22.4 (a) words it: one binding J5 audit per **relied-on** ruling; a failed audit makes the pair unruled

**Dominated (DERIVED).**
- The audited set ("relied on") is known only after the outcome is computed, so the auditor can target the deciding rulings (D4).
- It does not settle D2 or D3.

Shown here so the choice is visible (finding m3).

### Option (a): binding blind audit of every ruling (PROPOSAL; a new mechanism)

| Element | Rule | Closes |
|---|---|---|
| a1 Scope | Every J1 ruling of every manifest candidate, every Kind P pre-data ruling, and every J3 concurrence is audited | D4 (no targeting); N-b's rulings included |
| a2 Assignment | The auditor of each ruling is fixed **before that ruling is made**, by one of: **(a2-i)** a deterministic assignment rule hashed in the charter before the pass (e.g. by claim-pair id), or **(a2-ii)** a per-pair assignment entered as a hash in GL before the ruling. The auditor is never the ruler. **Choice: HUMAN, Q-a1** | D2 |
| a3 Blindness | The auditor rules the pair **without seeing the ruler's value**, under the Blind J1 conditions (l.69). An audit is thus a second, independent blind ruling | anchoring (finding m2) |
| a4 Effect | **A leaf is determinate (⊤ or ⊥) only when the ruling and its audit agree.** Disagreement → a **conflict**, which v1.8 already treats as unruled (?) with code `INSTRUMENT` (l.69, l.94, l.270). An audit not yet recorded leaves the leaf at ?, because the agreement that would make it determinate is absent. This is missing evidence, like a missing ruling at E_close (l.69), **not a rewrite**. J3: ground (iii) is available only on agreement | D1, D5. Leaves gain information only through evidence events (C4 holds); by Lemma A, disagreements move outcomes only toward OPEN |
| a5 Completion (C4-safe) | Under a4 no event rewrites a leaf (finding M2); what remains to fix is **which audits count**. Two forms; **choice: HUMAN, Q-a2**. **(a5-i) block:** no verdict is computed until every audit is recorded. A §8.1 computation before that is a recorded deviation with no effect (as l.76 says for early computations), and an audit recorded after any §8.1 computation is recorded as unblinded and disclosed. An auditor who never audits keeps the **whole programme** at OPEN (`STAGE`): a global lever, toward OPEN only, recorded. **(a5-ii) audit freeze:** a fixed audit-close event, declared in the charter before the pass with its own stopping rule, freezes the set of audits exactly as E_close freezes the rulings. A pair still unaudited then stays ? as missing evidence. An auditor who never audits forces OPEN **only for the sets containing that pair**: a local lever, toward OPEN only, recorded | the v1 clock defect |
| a6 Finality | No re-audit; no "resolution" of a conflict after E_close. A conflict existing at E_close, or created by an audit, stays ? (`INSTRUMENT`), now **terminal** for that registration | D2, D3 |

**Conforming edits that a v1.9 drafting (a) must include (finding M4).** Without them v1.9 would contradict itself:
- l.69: "until resolved" → no resolution after E_close; audits as in a1–a6.
- l.94 and l.270: `INSTRUMENT` for conflicts becomes terminal; remove "the J5 resolution" as resolving evidence.
- l.313: J5 becomes the a1–a6 audit of all rulings, not only those "relied on".
- §5.8 (l.171) and N6 (l.221): the reproduction **checks the recorded audits**; it does not perform a second audit.
- §8.3: fields for the assignment record, audit values and timing.
- The register rows D-B, D-F and C-4: **D-F becomes terminal** (a dispute filed by an auditor fixes the pair at ?). Declared as a consequence of (a).
- N2 (d) / V-9 (l.204, l.401): the sensitivity test must run the audit as part of the "exact … J1 criteria" (finding m7).

**What (a) guarantees (DERIVED, under C1–C4):**
- Inside frozen link graphs, a wrong determinate outcome needs ruler **and** auditor to agree on the same wrong value for a deciding pair.
- Every audit disagreement moves the outcome only toward OPEN.
- It does **not** protect generation (§1), and it gives no independence beyond what the two rulers actually have (Q-c).

**What (a) costs (DERIVED; corrected per finding m4):**
- **Effort:** the J1 effort doubles.
- **Lever toward OPEN:** an auditor who disagrees, or never audits, forces OPEN for the affected sets. It is recorded, and it is in the OPEN direction only.
- **A new failure source that mainly hurts NCTF through (c′).** v1 wrongly said (a) "does not create" this cost.
  - ROBUST needs one core with at least k_min − 1 agreeing ⊤ edges. Redundant edges make it more robust still.
  - NCTF through disconnection needs every relied-on ⊥ ruling to be agreed. With k_min = 2, each pair of C\*(T) not shown incoherent by (a′)/(b′) relies on its own agreed X ruling; for k_min > 2 the count differs.
  - *Illustration, not a study:* with an independent auditor false-disagreement rate δ, a two-edge core survives with probability (1 − δ)²; a disposal relying on m X rulings with (1 − δ)^m. For δ = 0.02: 0.96 versus 0.98^190 ≈ 0.02 (m = 190).
  - **The benefit side:** under (b), a single wrong ruling with error rate ε can decide a determinate outcome. Under (a), it must also survive an independent blind second ruling.
  - So (a) trades true NCTFs lost to OPEN against false determinate outcomes prevented. No values for ε or δ are proposed.
- **Not independent if same model.** If ruler and auditor are the same model, errors correlate and the protection is weaker than the formulas suggest (Q-c).

### Option (b): accept N-a/C-4 as a final, pre-data limitation, with mandatory disclosure (HUMAN acceptance; no new mechanism)

| Element | Content |
|---|---|
| b1 | The adoption act names N-a and C-4 as final limitations, fixed before any S5 data (v1.8 §22.4) |
| b2 | Every permitted wording (§5.7, §6.5, §7.4) gains a disclosure slot: "J1/J3 rulings relied on whose audit failed, was repeated, or followed a conflict resolution: [list, with full audit history]". This is a reporting correction, of the kind made in R11-3 |
| b3 | The human weighs the list at J4 and may reject (`HUMAN-REJECTED` → OPEN) |

**What (b) leaves (DERIVED; corrected per finding m5):**
- D1–D5 can still produce a false ROBUST or a false NCTF. Disclosure makes them visible; it does not prevent them.
- Error filtering is placed at J4, a discretionary step taken after results. That step exists inside the rules (v1.8 §8.1 step 6) and can only move toward OPEN. This is not a violation of OP l.191, but it makes the human, after seeing the result, the only safeguard against these paths.
- The internal tension between l.69 and l.270/l.313 (§1) remains and should at least be disclosed.

### Deferral

Not an option for adoption. Settling the item after S5 data would be a rule change after results (OP l.191; v1.8 §11.10).

## 4. Comparison

| Criterion | (a) with a2/a5 chosen | (b) |
|---|---|---|
| False determinate outcome via D1–D5 (inside frozen graphs) | needs a same-direction double error | open; disclosed |
| False outcome via generation, N-c or C-1 | not affected | not affected |
| Failures only toward OPEN | yes (Lemma A, C1–C4) | — |
| Targeting or timing lever | closed (all rulings; pre-fixed assignment; C4-safe completion) | open (D4) |
| Lever toward OPEN | yes, recorded (an auditor who disagrees or never audits) | none added |
| NCTF through (c′) | much harder (the (1 − δ)^m factor) | unchanged |
| Effort | J1 doubled | none |
| Conforming edits in v1.9 | §3 list (l.69, l.94, l.171, l.221, l.270, l.313, §8.3, register, N2 (d)) | one disclosure slot per wording |
| New mechanism | yes: own authorization and a full fresh review | no |

## 5. Recommendation and questions (none decided here)

**Recommendation (PROPOSAL): option (a), with (a2-i) and (a5-ii).**
- (a) is the only option that closes D1–D5. It does so by extending a convention v1.8 already uses (doubt ⇒ ?, l.69).
- Under C1–C4, its failures can only produce OPEN, and this is mechanically testable.
- (a2-i) needs no per-ruling governance entries.
- Both a5 forms keep C4, because under a4 no event rewrites a leaf. (a5-ii) is preferred because it keeps **locality** (v1.8 l.68): a missing audit affects only the sets containing that pair, whereas under (a5-i) one missing audit stalls the whole programme. It mirrors E_close instead of adding a new kind of rule; its cost is one more pre-declared event in the charter.
- The costs: NCTF through disconnection becomes harder, J1 effort doubles, and an auditor can force OPEN. All three should be accepted knowingly.
- **Caution, stated plainly:** v1 of this package itself added a clock-keyed rule, the same defect class as NM-2. Any v1.9 must therefore get a full, fresh review, and the information-monotonicity check (Lemma A, C4) should be part of that review.

**Questions for the Principal, one at a time:**
- **Q-a.** Option (a) or option (b)? ((a-narrow) is shown as dominated.)
- **Q-a1** (if (a)): how auditors are assigned: (a2-i) a deterministic rule hashed in the charter, or (a2-ii) a per-pair GL hash before each ruling.
- **Q-a2** (if (a)): how audit completion is handled: (a5-i) block the computation (global effect of a missing audit), or (a5-ii) a pre-declared audit freeze (local effect).
- **Q-b** (if (a)): authorize drafting a v1.9 with a1–a6, the chosen a2/a5 forms and **the conforming edits of §3**, followed by a full, fresh adversarial review. No other change.
- **Q-c** (both options): who makes J1 rulings and who does the audits — human, model sessions, or mixed? This decides how independent the second ruling is, and must be disclosed in every outcome's wording.

**Unaffected:**
- V-1…V-13 stay open; V-12, V-13 and H-B1 are not touched.
- v1.8 is unchanged.
- The generation-window risk (§1) stays with V-13 and N2 (d).

## 6. Boundaries

No corpus, S5 data, batch inputs, ledgers, archives, hold-out or seal-list material was read. No study was run: the figures in §3 are one-line arithmetic illustrations. No governance act; no frozen artifact changed; nothing pushed.
