AT-INDEPENDENCE STEP 1 ANSWER C

*Reviewer C (kos-theory-reviewer). Blind step 1, written before seeing anything the Professor wrote for this turn. Independence here means process independence, not personal independence. Labels: Ded = derivation; Model = finite check (form only); [I] = my own judgment. **(O)** marks every step that uses the origin premise.*

## 0. Summary

1. **A_T as listed in §9.22 L58 and L160 is redundant.** Only three of its members stand independently: append-or-tombstone (AT), origin, and the guard set (the guards that have no static counterpart in D).
2. Everything else follows:
   - from AT, using D's decided tombstone clause: P-loss, law 7, law 8, law 10a, law 6's edit ban, and law 2 in its record-label form;
   - from origin: law 4a's entry half **(O)**.
3. AT is independent of the others only because origin, as §9.1 L96 states it, constrains acts and standing and nothing else. If origin is restated over the record (every appended entry is what the input carries), then AT follows from law 7, law 10a and the restated origin **(O)**.
4. Five members are stated imprecisely (§1).
5. Model: `t3-C/at_indep.py`, sha256 `c4382f17…71db0`. Run output: `run.txt`, sha256 `e7c0315b…71db0`.

## 1. The members, checked

| Member | Precise statement (a condition on a step (ρ, x, ρ′)) | Home | Mis-statement found [I] |
|---|---|---|---|
| **AT** | ρ′ = ρ·e, where e is one new entry. If e is a removal act, its target in ρ is replaced in place by its tombstone, which has the same id, kind and required fields, the same position, content dropped, and removed_by ∋ e | §9.20.4 Th1 step 7; tombstone: §9.13 L59–61 | (a) "appends an entry **or** tombstones an earlier one" is an exclusive or. The decided removal regime needs both changes in one step, or allows a tombstone step whose removal act was appended earlier; which one is not fixed. (b) O1's idempotence ("presenting the same act again changes nothing", §9.10 L109) is an accepted input with ρ′ = ρ, which "each accepted input appends" forbids, unless a duplicate counts as a refusal. (c) "One entry" rests on G-kind, but U3 (b) leaves granularity unfixed. (d) "The tombstone keeps its position" is a separate premise (§9.13 L61), not part of Th1's text |
| **Origin** (a premise, not decided) | Acts and standing change only on an input that carries an act, and only for what that act names | §9.1 L96 | It is stated over C4's toy state, where standing is a component. That state was rejected as a candidate for 𝒮 (§9.20.4 L88). Over R, the standing clause is derived. It **does not cover non-act entries**: W's evid, ewdr and erst ("not an act in A1's sense", §9.10 O2; §9.18 L222) and O3's absences. So a kernel that makes up evidence meets origin as stated. It holds relative to faithful labels (§9.1 L109) |
| **P-loss** | H(ρ) ⊆ H(ρ′), where H is the set of consumed-act identities | §9.11 L77; §9.10 L127 | The book already derives it: "P-loss follows for kinds whose required fields carry what they consumed … once such a kind is admitted" (§9.16 R5 L353). Consumption is admitted (§9.13 v8, v14). Listing it as an axiom in §9.22 L58 misstates its status |
| **Guard set (F36)** | G contains the decided guards: single use prevented (9b, 24), unauthorized removal refused, owner and transfer checks, designation guards, and W's G8 | §9.11 L96; §9.16 R6; §9.13 v9–v20; §9.18 G8 | F36 alone does not define this set. Of F36's laws, only 9b and 24 are guards. 26 is detected, not prevented; 20a sits in applications; 22 is self-composition; 18 (c) concerns held acts, which are not a kind of D (NE). The removal, owner, transfer and designation guards come from §9.13, not from F36. The citation guard equals D's static rule (§9.13 L63), so it follows from P_S and is not an A_T member |
| **Law 7** (H1′) | No entry is deleted, and none is changed except by a tombstone that names a recorded removal | §9.8 L36; §9.11 row 7; F30 partial answer (§9.8 L115) | Two forms. §9.8's form: "recovery pointer or recorded loss", any loss record. The tombstone form follows the decision on F30. The derivations below differ by form |
| **Law 8** (I-1(GKC)) | No entry's information disappears without a recorded act naming it | §0.5 I-1; §9.11 row 8 | "Silently" read as "without a recorded act", and "knowledge" read as entries: both are readings (§9.11 row 8) |
| **Law 10a** | Prefix stability: \|ρ′\| ≥ \|ρ\|, and the entry ids at positions < \|ρ\| are unchanged | §9.11 row 10a ("H2, §9.8"); §9.22 row 10a ("stable prefix") | **Its home does not state it.** §9.8 L37's H2 is about two orders, with τ non-decreasing along positions. τ, the recording time, is no field of D (§9.13 L110; C-15), so H2's own content cannot be expressed over D. Only the prefix reading is |
| **Law 6's edit ban** | No in-place change of an entry other than a tombstone | §0.5 I-7 | Only the "never an edit" half can be expressed; supersession is outside D (NE) |
| **Law 4a, entry half** | Every appended root, grant, adoption or use is the act x carries | §1.14.2-1; §9.11 row 4a | — |
| **Law 2, across steps** | If a CE* value changes across the step, some entry appended in that step is an act | §9.11 row 2; §9.22 row 2 | §9.22 attributes it to "the origin premise". I find it follows from AT, not from origin (§3) |

## 2. One row per member

**Model and method.**
- **State space:** a fragment of D: unique ids, citations of earlier present entries only, a tombstone names a present removal, a use carries its grant. Kinds: root, a single-use grant, two uses, adoption, annulment, authorized and unauthorized removal, evid.
- **Base system:** honest appenders with the single-use and removal guards. Each independence model is that base plus one deviant mechanism (L-mono's construction).
- **Search:** breadth-first search to depth 6, about 500–2,300 states per model, 11,389 steps in all.
- **What was checked:** every state lies in the fragment (leftD = 0 in every model), and every kind is reachable, which is EF for the inputs. Observers are set equal to their references, so Req per state (C6 result 7 (a)) holds by construction.
- **Laws:** each member's condition is evaluated on every step.

| Member | Outcome | Ground |
|---|---|---|
| **AT** | **independent, relative to origin as stated** | **forge_evid:** the honest step, plus an evid entry the kernel makes up. It breaks only AT (and origin over R). Every other member holds, origin as stated included. **two_step_tomb:** the removal is appended first and tombstoned later on an input that carries nothing. It breaks only AT, under the same-step reading of AT. **Derived** if origin is restated over R: 7 ∧ 10a ∧ origin-R ⇒ AT (Ded: 10a gives an unchanged prefix plus a suffix; 7 makes the only in-place changes tombstones; origin-R makes the suffix the carried entry and the tombstone its target; up to the idempotent case). No counterexample in 11,389 steps **(O)** |
| **Origin** | **independent** | **forge** (§9.1 L91): the kernel appends a well-formed grant citing the root. The state stays in D. It breaks only origin and 4a; AT, 7, 8, 10a, 6, P-loss, the guards and law 2 hold. The forge's act is a recorded act, so law 2 holds |
| **P-loss** | **derived** from AT (or from law 7 in tombstone form) together with D's clause "tombstones keep every field D requires" (Principal, §9.13 L60) | Ded: appends only add to H. A tombstone keeps kind and required fields. H reads only the consumed grant, which is a required field of a consumption and a cited basis of a use. No counterexample. **Independent of law 7 in §9.8's form:** delete_with_removal breaks P-loss while 8 and 6 hold. This is the book's own run, §9.11 L77 |
| **Guards** | **independent** for each guard without a static counterpart in D | **no_su_guard:** a second recorded use. D admits it (C19 T1-02); it breaks only the guards. **no_rm_guard:** a tombstone made by a removal whose value is F. In D and marked (§9.13 L60); it breaks only the guards. Owner, transfer and designation-maximality: the same construction [I, not modelled]. The citation guard is derived from P_S |
| **Law 7** | **derived** from AT, given the definition of a tombstone | Ded. No counterexample |
| **Law 8** | **derived** from law 7, and so from AT, under the "silently" reading | Ded. 7 ⇒ 8 held on every step |
| **Law 10a** | **derived** from AT plus "a tombstone keeps its position" (§9.13 L61) | Ded. **Not from law 7:** swap (two entries, neither citing the other, swapped on an empty input) breaks only AT and 10a |
| **Law 6 edit ban** | **derived** from AT, and from law 7 | Ded. 6 ⇏ 7: delete_with_removal |
| **Law 4a, entry half** | **derived** from origin **(O)** | It is origin restricted to the kinds that confer authority. origin ⇒ 4a never failed |
| **Law 2, across steps** | **derived** from AT plus §9.16 R5 (a tombstone changes no value) plus "Φ reads only acts" | Ded: any change in value comes from the one appended entry, and that entry is an act. **Not from origin:** apply_unrecorded (the kernel applies an annulment by deleting its target, without recording the annulment) meets origin as stated and breaks law 2 on 46 steps |

Pairwise, with AT left out: 7 and 10a are mutually independent (swap; recorded_edit). 6 and 8 are mutually independent (recorded_edit; silent_delete). 8 ⇏ 7 (recorded_edit). 6 ⇏ 7 (delete_with_removal).

## 3. The three named candidate dependences

| Candidate | Outcome |
|---|---|
| Law 8 with law 7 | **8 follows from 7** (Ded, under the "silently" reading). **7 does not follow from 8:** recorded_edit (a removal is appended, and its target's content is rewritten instead of dropped) breaks 7 and 6 while 8 holds. Both follow from AT |
| Law 10a from law 7, in Th1's form | **10a follows from Th1's form** (AT plus position-keeping, §9.13 L61), **not from law 7** (swap) |
| Law 4a's entry half with law 2 | **They are not one law, and neither follows from the other.** The forge meets law 2 and breaks 4a; silent_delete meets 4a and breaks law 2. 4a's entry half follows from origin **(O)**. Law 2, in its record-label form, follows from AT; it needs origin only in its faithful-label form. So §9.22 row 2's "on the origin premise" names the wrong premise for the record-label form [I] |

## 4. If origin is dropped (shown, not decided)

- **Unaffected:** AT, the derivations of P-loss, 7, 8, 10a and 6, the guards' models, law 2 in record-label form, and law 1 (§9.22 L90).
- **Lost:** 4a's entry half has no ground in A_T. The forge meets every remaining member, as §9.1 L91 says. Law 2's faithful-label form is also lost, and so is the route that derives AT from 7, 10a and origin-R. AT stays independent: forge_evid and two_step_tomb break none of the remaining members.
- **Irredundant core then:** {AT, the guards}, with P_S.
- **With origin kept and restated over R:** two equivalent irredundant bases, {AT, origin-R, the guards} or {7, 10a, origin-R, the guards}. Which members count as "independent" depends on the basis chosen [I].

## 5. What would refute each answer

| Answer | Refutation |
|---|---|
| AT independent | G8 or attestation refuses evidence the kernel makes up, or W's kinds are read as acts (origin then covers them; forge_evid breaks origin), **and** AT is read as allowing a separate tombstone step |
| Origin independent | A decided guard or D clause excludes kernel-made acts. D's recorder and status rule does not: "signed-as-other" and "unsigned" are allowed values |
| P-loss derived | A consumed identity that is not a required field, or F30's open part decided to allow dropping identities |
| Guards independent | D excludes a second recorded use, or a tombstone whose removal is F, statically. The book says it does not (C19 T1-02; §9.13 L60) |
| 7, 8, 6 derived | An in-place update kind admitted to D; or "silently" read as something other than "without a recorded act" |
| 10a derived | Tombstones allowed to move or compact positions |
| Law 2 from AT | An entry that is not an act but that Φ reads; or the literal reading of R5 (L351), under which a tombstone changes values |
| 4a from origin | 4a read to cover deletions that restore authority; it then follows from AT, not origin |

## 6. Limits

- The model is a toy fragment, not D: no act times or ties; a simplified CE (an annulment voids its target); content is not checked by D; held acts and the kinds outside D are absent.
- Req is met only in its per-state, observer = reference form, plus EF over the toy kinds. §9.22 L52's premise, that some Req-meeting system over D exists, is not shown for KnowledgeOS, because the O1 kinds outside D have no clauses (U6).
- Passing runs do not prove the derivations; the Ded lines are the arguments.
- The owner, transfer and designation guards were not modelled.

## Files opened (all under W)

- **Read whole:** `06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-STEP1.md`; `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; `chapter_09/09.22-…laws.md`; `chapter_09/09.20-the-state-space.md`; `chapter_09/09.01-kernel-scaffold.md`; `chapter_09/09.11-kernel-type-from-req.md`; `chapter_09/09.08-is-history-a-primitive.md`; `chapter_00/00.05-the-invariants.md`.
- **Read in part:** `chapter_09/09.13-the-evaluator.md` (L1–262); `chapter_09/09.10-required-capabilities.md` (L1–130); `chapter_01/01.14-state-is-not-authority-roles.md` (L1–346); `chapter_09/09.16-reassessment.md` (L340–379, plus grep); `chapter_09/09.21-…output-forms.md` (L105–115, plus grep).
- **Grep only:** `chapter_09/09.19-req-and-a-…well-posed.md`; `chapter_09/09.18-evidence-in-the-record.md`.

## Files copied

None.

## Commands and searches run

1. `mkdir -p <scratch>/t3-C/`, run twice.
2. Searches, each on one named file, with `wc -l` beforehand:
   - `grep -n -E "R3a|R5\b|\*\*R5|R6|guard set|tombstone|P-loss|F36"` on 09.16;
   - `grep -n -E "^#|U5|H-mono|U3|U6|U2"` on 09.19;
   - `grep -n -E "^#|Question O|\(c\)|step relation|pools"` on 09.21, then `sed -n 105,115p` on 09.21;
   - `grep -n -E "not an act|is an act|G8|evid\b|ewdr|erst|origin"` on 09.18.
3. Wrote `<scratch>/t3-C/at_indep.py` by heredoc and ran `python3 -I at_indep.py` three times. Between runs, two patches were applied by `python3 -I -` on stdin, editing that scratch file only. The final run's output is saved to `run.txt`.
4. `sha256sum at_indep.py run.txt`.

The first grep command began with a harmless `cd /tmp &&`. No git commands were run, and no file in the repository was edited.

Scratch files:
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-C/at_indep.py (sha256 c4382f17e5450c5fa2d08bc1d300e83c75f9e76f44c013cd086dc140b799b7ca)
- /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-C/run.txt (sha256 e7c0315babeb3da06035bebb6d3b6be3668477d5777d046e5fd8703e67171db0)
