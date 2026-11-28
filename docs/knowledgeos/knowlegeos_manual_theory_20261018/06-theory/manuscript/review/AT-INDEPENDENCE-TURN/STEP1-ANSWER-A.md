AT-INDEPENDENCE STEP 1 ANSWER A

*Reviewer A (kos-lane-reviewer, Opus), blind step 1, topic review. My independence from the Professor is in process only: I have not seen anything the Professor wrote for this turn. Labels: Ded (derivation), M (small-scope model, form only), [I] (my own judgement).*

## 0. Summary

- **Under the reading where the step appends the entry the input carries ("G-kind"), only two members of A_T are independent:** the transition map (TM) and the guard set (GS).
- **Derived from TM:** origin (in record form), P-loss, law 7, law 8, law 10a and law 6's edit ban.
- **Under the book's literal wording of Th1 step 7 ("appends an entry"):** origin is also independent. The forge is the model.
- **Origin's "standing" half, as stated, does not fit 𝒮 = R** (§1, row 2).
- **The three named candidate dependences:** law 8 follows from law 7. Law 10a follows from Th1's form (TM) but not from law 7. Law 4a's entry half and law 2 are independent of each other, but each follows from another member.

## 1. The members, checked

*Step = (ρ, x, ρ′), with ρ and ρ′ in D; a = act(x). Labels are assumed faithful.*

| # | Member (home) | Precise form used | Mis-statement or ambiguity found |
|---|---|---|---|
| 1 | **TM**, append-or-tombstone (§9.20 L78, Th1 step 7; tombstone §9.13 L47, L59–61) | **TM_k:** ρ′ = ρ·a; or, if a is a removal whose target e is in ρ, ρ′ = tomb_{e,a}(ρ)·a, where the tombstone keeps the identity, the kind, every field D requires, the position and the integrity result, adds a to removed_by, and drops the content; or ρ′ = ρ if a is already in ρ | (a) L78 says "appends **an** entry", not "the entry x carries". Origin follows only under the second wording (row 2). (b) Th1 has no stutter case, yet O1 accepts an act already in the record "idempotently", and the record does not change (§9.10 L109). Read strictly, TM conflicts with law 9a [I] |
| 2 | **Origin** (§9.1 L96) | **Record form** (§9.21 L12): every new entry is a, and every changed entry is named by a | **High [I].** As stated ("acts **and standing** change … only for what that act names"), the standing half fails over 𝒮 = R. An annulment or ending of g changes current authority of items whose adoptions cite g, and the act does not name them (§9.13 L122, L129). It covers **acts only**, so evidence (W) entries are outside it (§9.10 L115; §9.21 L12, L63) |
| 3 | **P-loss** (§9.11 L77; §9.10 L127) | H(ρ) ⊆ H(ρ′), where H is the set of grants consumed by uses, read from kind and required fields; tombstoned uses count (§9.16 L264) | The book already states that it follows: "P-loss follows" from tombstones (§9.16 L353, L363). §9.22 L58 still lists it as a member |
| 4 | **GS**, per F36 (§9.11 L96; §9.16 R3a, R6) | The step guard F36 puts in the kernel: refuse a use of single-use grant g if any use of g is in ρ (§9.13 L45). Law 18 (c) is NE (held acts are not in D). 22 (a) is a condition on the self-composed system. 26 and 20a take (b), with no kernel guard | **Normal.** The extent is not stated. Do §9.13.2's other append guards belong (removal T, owner check, transfer, designation)? They are not F36 decisions. The citation and integrity guards follow from P_S (D, by typing) |
| 5 | **Law 7** (H1′) | **L7_F30:** every entry of ρ is in ρ′, unchanged or tombstoned by a removal in ρ′ that targets it | Two statements exist. §9.8 L36 includes "No entry is changed". §9.11 L40 has the removal clause only. F30 (§9.8 L115–118) makes the recorded loss a tombstone |
| 6 | **Law 8** (§9.11 L41) | "Silently" means "without a recorded act": an entry of ρ that is absent or changed in ρ′ is named by a removal in ρ′ | — |
| 7 | **Law 10a** (§9.11 L44) | **Strong:** every surviving entry keeps its position, and the length does not shrink | "Only grow" also allows a **weak** reading (positions do not decrease), under which inserting entries in the middle is allowed [I] |
| 8 | **Law 6's edit ban** (§0.5 L13; §9.11 L39) | No field of an entry of ρ changes in ρ′, except by tombstoning | Supersession is not in D (§9.13 L52), so the ban is general. Tombstoning changes an entry in place (§9.20 L96), so the ban must be read modulo removal |
| — | Laws 4a and 2, across steps | **4a, entry half:** no act enters that x did not carry. **2, record form:** no entry bearing on authority changes without a recorded act naming it | §9.22 L112 puts law 2 across steps "on the origin premise". The forge satisfies law 2, so the premise is not needed (row 3 of §3) [I] |

**Membership itself is stated two ways:**
- §9.22 L58 lists four members.
- L18 and L160 add laws 7, 8, 10a and the edit ban.

By §2, the four added laws are consequences of TM, so the two lists agree in content and differ only in redundancy.

## 2. One row per member

**How it was checked (M, form only).** Script: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-A/at_indep.py` (runs `run1.txt` to `run4.txt`).
- **Toy D:** unique identifiers; citations of earlier, present entries only; every tombstone names a removal; every use cites its grant; W rule (c3).
- **Kinds:** root, grant (with a single-use flag), adoption, use, removal, evid; annulment in run 3.
- **K0:** TM_k appenders plus the single-use guard. It reaches 77 states (depth 5) and 212 steps, and breaks no member.
- **Each model** is K0 ∪ {m}, and every step stays in D.
- **Req per state** holds because observer correctness does not mention M (§9.1 L116). EF holds because K0 is contained in every model (L-mono).
- **Premise P0** (§9.22 L52): a Req-meeting K0 over the real D exists. This is not shown for KnowledgeOS.
- **Implication checks:** 5,738 in-D mutated steps, from states of at most 4 entries.

| Member | Outcome | Ground |
|---|---|---|
| **TM** | **Independent** | Three models each break TM_k only:<br>• **M-drop:** an accepted new act, as a step with ρ′ = ρ. 179 of the steps that keep every other member (run 2).<br>• **M-late:** e is tombstoned on a later step whose act names e, using a removal already recorded. 7 steps (run 3).<br>• **M-fev:** the kernel makes an evidence entry. Origin as stated still holds (run 1).<br>[I] M-drop differs from a refusal only on replies and runs, not on states. **If** a step that changes nothing is identified with refusal, removal and tombstone are tied to one step, and origin covers every entry, then no counterexample remains among the mutated steps: TM_k ⟺ OR_rec ∧ L7_F30 ∧ L10a_s ∧ "an accepted act is recorded" (run 2, bounded) |
| **Origin** | **Derived from TM_k** | **Ded:** every TM_k step adds only a and changes only target(a). 0 counterexamples. Uses faithful labels.<br>**Under TM-loose it is independent:** the forge (§9.1 L91) breaks origin and law 4a only, and TM-loose holds (run 1, 71 steps) |
| **P-loss** | **Derived from L7_F30, and so from TM** | **Ded:** a tombstone keeps kind and required fields (the grant, the cited bases), and appends only add, so H never shrinks. 0 counterexamples. It is not derived from law 8 (15 counterexamples: a use hard-deleted with a removal recorded) |
| **GS** | **Independent** | **M-2use:** a second use without the guard breaks GS only (21 steps). It stays in D, because the single-use guard "has no static counterpart in D" (§9.13 L63).<br>[I] The other append guards (unauthorized removal, owner, designation maximality) appear to be independent in the same way; not modelled. The held-act part is NE |
| **Law 7** | **Derived from TM** | **Ded:** the tombstone branch of TM is H1′ with F30. 0 counterexamples |
| **Law 8** | **Derived from law 7** | 0 counterexamples |
| **Law 10a** | **Derived from TM** | **Ded:** an append keeps positions, and a tombstone keeps its position, which is a premise (§9.13 L61; §9.16 L347; K5). 0 counterexamples |
| **Edit ban** | **Derived from L7_F30 and from TM** | 0 counterexamples each |

**Independent core:**
- Under TM_k: {TM, GS}.
- Under TM-loose: {TM, origin, GS}.

## 3. The three named candidate dependences

| Candidate | Outcome |
|---|---|
| **Law 8 with law 7** | **7 ⟹ 8 (Ded):** a tombstone and its removal are a recorded act naming the entry. 0 counterexamples.<br>**8 ⇏ 7:** in [r0, g1, a1] → [r0, g1, m1], the removal is recorded and a1 is hard-deleted (115 counterexamples).<br>If the removal act alone counts as the "recorded loss" (§9.11 L40, before F30), 7 and 8 coincide on these steps. Both follow from TM |
| **Law 10a from law 7, in Th1's form** | **Yes from TM (Th1 step 7)**, with the premise that a tombstone keeps its position.<br>**No from law 7 alone:** M-ins, which inserts a mid-record, keeps laws 7, 8, the edit ban, origin and P-loss, and breaks 10a_s and TM (522 counterexamples). Under the weak reading of 10a, insertion keeps 10a too |
| **Law 4a's entry half with law 2** | **Neither follows from the other:**<br>• 2 ⇏ 4a (1,921 counterexamples): the forge satisfies law 2.<br>• 4a ⇏ 2 (1,837): an in-place rewrite or deletion with no act.<br>Law 4a's entry half follows from origin (0) and from TM_k. Law 2 in record form follows from TM and from L7_F30, without origin [I] |

## 4. If origin is dropped (shown, not decided)

**Steps that use origin:**
- origin's own derivation from TM_k;
- law 4a's entry half from origin;
- the conditional collapse of TM in row TM of §2.

No derivation of laws 7, 8, 10a, the edit ban, P-loss, GS, law 2, or law 1 in answer form (§9.22 L90) uses origin.

**What changes:**
- **Under TM_k:** nothing changes in content. Origin and law 4a's entry half follow from TM_k, relative to faithful labels.
- **Under TM-loose:** the forge becomes admissible. Law 4a's entry half has no supporting member; "nothing the kernel makes up itself" (§9.22 L14) is lost for acts. Everything else stands.
- **Under either reading:** kernel-made W entries are not excluded by origin as stated (M-fev). Only TM_k excludes them [I].

## 5. Disproof: what would refute each answer

- **TM independent:** the type makes a step that changes nothing on a new act equal to a refusal (this removes M-drop); and D or TM requires a removal's tombstone in the removal's own step (this removes M-late); and origin covers W entries (this removes M-fev). Then TM would be derived, by run 2.
- **Origin derived:** TM is read as "appends **an** entry". The forge then separates origin.
- **P-loss derived:**
  - a tombstone that drops a required field and stays in D;
  - an admitted kind whose consumed identity is not a required field (§9.16 L353, "once such a kind is admitted");
  - a decision on F30's open part that allows identities to be dropped.
- **GS independent:** a static single-use clause in D. M-2use then leaves D, and GS follows from P_S.
- **Laws 7, 8, 10a and the edit ban derived:** a TM step that breaks one of them. For example, a tombstone that does not keep its position, which breaks 10a if K5's premise fails.
- **Candidate 3:** a reading of law 4a under which an in-place rewrite of a grant counts as "granting" [I]. Then 4a ⟹ 2 on rewrites.

## 6. Limits

- The models check form only: one toy D, bounded steps, no CE* evaluation. Law 2 and law 4a are encoded in record form [I].
- Req is modelled only per state and as EF through K0. O1's text ("after acceptance the act is in the record") is not part of Req's formal form; M-drop rests on that gap.
- Every result is relative to P0 and to faithful labels.
- Not read: RESEARCH-PURPOSE, THEORY-MAP, CONCEPT-REGISTER, BOOK-OUTLINE, TARGET-TOC, the other §9 sections, Ch. 1 (except 01.06), Ch. 3 and Ch. 5.
- Read in part: §9.13 (L1–262) and §9.16 (L170–409, plus one search).
- `tmp/tools/` was not run. No corpus source was consulted.

## Files opened, copied; commands and searches run

**Opened (Read):**
- …/06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-STEP1.md
- W/03-methodology/REVIEWER-INSTRUCTIONS.md
- W/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
- W/06-theory/manuscript/chapter_09/09.22-the-derivation-chain-unit-of-derivation-and-the-laws.md
- W/06-theory/manuscript/chapter_09/09.20-the-state-space.md
- W/06-theory/manuscript/chapter_09/09.01-kernel-scaffold.md
- W/06-theory/manuscript/chapter_09/09.11-kernel-type-from-req.md
- W/06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md
- W/06-theory/manuscript/chapter_09/09.10-required-capabilities.md
- W/06-theory/manuscript/chapter_09/09.13-the-evaluator.md (L1–262)
- W/06-theory/manuscript/chapter_09/09.16-reassessment.md (L170–409)
- W/06-theory/manuscript/chapter_00/00.05-the-invariants.md
- W/06-theory/manuscript/chapter_01/01.06-nothing-but-an-act-confers.md

**Copied:** none.

**Commands:**
1. `mkdir -p` the scratch directory t3-A, then `wc -l` on 09.22, 09.20, 09.01, 09.11, 09.08, 09.19, 09.21, REVIEWER-INSTRUCTIONS and WORKING-INSTRUCTIONS (each by full path).
2. `wc -l` on 09.10, 09.13, 09.16, 09.15, 09.17, 00.05 and 01.06 (each by full path).
3. `grep -n -i "P-loss|edit ban|I-7|append-only|append only|silently|law 6|law 4a|never grant|R5\b|R3a|R6"` on 09.16.
4. `grep -n -i "evid\b|ewdr|erst|origin|not an act|is an act|actor"` on 09.18 (first 40 lines of output) and `grep -n -i "batch|U3|stutter|idempot|G-kind"` on 09.21 (first 30 lines).
5. Wrote and ran four scripts in the scratch directory with `python3 -I`: at_indep.py, at_indep2.py, at_indep3.py and at_indep4.py, with outputs in run1.txt to run4.txt.

No git, glob, listing or recursive search. Nothing in the repository was edited.

Paths: W = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/ ; scratch = /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-A/
