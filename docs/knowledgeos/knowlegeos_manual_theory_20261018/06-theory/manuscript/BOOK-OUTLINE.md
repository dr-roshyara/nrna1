# Book outline: the sections arranged by what the book must deliver

*Rulebook §4, METHOD-VERSIONS entry 44 (Principal, 2026-10-19). Arranges the existing sections by the five deliverables of `06-theory/RESEARCH-PURPOSE.md`, and shows what is missing. Section numbers (§) are stable; files are listed in each chapter's index (`chapter_NN/NN.00-index.md`; Ch. 0–2 split into section files on 2026-10-19). Updated at every consolidation review; new sections are placed here when they are written. First version 2026-10-19; updated after the C9 settlement, and at the consolidation review S0036–S0065.*

**Status marks:** ✓ holds (has VALIDATED concepts) · ~ provisional · ✗ mostly refuted (see the section's "What does not hold") · — missing.

## 1. The kernel's primitives

| Candidate primitive | Where the book treats it | State | Missing |
|---|---|---|---|
| **Knowledge object and identity** | §0.3 the knowledge model; §1.5 knowledge is not its carrier; §1.10 identity needs governed names; §3.1 dimensions; §3.3 kinds; §3.4 knowledge ≠ artifact | ~ | one attribute table for a knowledge item (F13); identity (I-0) has no concept ID |
| **Lifecycle** | §0.4 how knowledge moves; §2.11 exceptions and the rule lifecycle; §4.1–4.3 change, the improvement cycle, the observed recommendation lifecycle | ~ | the four kinds of change (Ch. 4 plan) not written; retirement unobserved |
| **Authority** | §1.2 provenance and standing; §1.6 A1, a stipulated definition of recognized standing, with named readings; §1.12–1.14 record ≠ act, grants, roles; §5.5 who executed, who authorized; §6.5 record ≠ act as a context boundary (T3) | ✓ (CON-0016, scoped) | "authority" in three senses not yet split into three IDs (consolidation review); a fourth use, "authoritative" as the canonical home of knowledge (S0066, §6.6 C3), C12 |
| **Evidence** | §1.3 grading claims; §4.1 from observation to pattern; §8.3 usage ≠ outcome | ~ | the evidence scales are not related to one another |
| **Relationships** | §3.6 relationships; §3.8 four orders | ✓ (CON-0064, scoped; impact clause H) | "realization" in two senses; acyclicity only on S0026's edges |
| **Application (as a recorder)** *(candidate, added at the consolidation S0101–S0130, I-08)* | §9.16 R4a (owner application); §9.15 L10 (authenticated recording application); §9.13 (`app` field) | — | no Ch. 0–1 primitive or identity rule covers it: I-0 covers claims only. Either a primitive or a defined input, with its identity rule (I-0 extended, or L10 named as its only ground) |
| **Policy (rules)** | Ch. 2 §2.0–2.11; §9.5 a recorded rule must reach the actor | ~ | no concept ID for policy as a primitive |
| **History** | §1.13.2 record integrity; §5.5 C5; **§9.8 (theory turn 3)**: state history decomposes into record properties H1′ (every change an entry), H2 (two orders), H3a/H3b (policy as entries; pinned evaluator) and the evaluator, conditional (D); truthful history needs H4 (soundness) and H5 (completeness or marked absence), not checkable inside the record; "History ≠ Reconstruction Guess" (S0129 L102); R-CONFLICT **adopted** since S0130 (no silent side, no deleted or rewritten history; its basis act not on record; §9.8.6 item 7); loss detectable only where something surviving points to it (§9.15 K1) | ~ | whether history is a separate primitive or part of authority (§1.2 checkability, §1.16.2) and policy (RM-3): **for the Principal**; "the record" as a primitive has no independence model (Hyp); forks F29–F31 |
| *Candidates added by the corpus* | visibility §1.7; standing §1.2 (CON-0018 ✗) | ~ | — |
| **Trust** (F23) | **§9.9 (theory turn 4)**: three senses; trust in a source a conditional, definitional reduction (premises: faithful outcome records, adjudication with a root, F34); trust in a knowledge item Hyp; trust in the record: integrity and authenticity reduce to anchors; occurrence A1's bridge premise relative to A1-as-fact; relative to A1-as-form one of several record-to-world assumptions, a primitive not shown | ~ | the root of source assessments (F34); whether Req needs source or item trust; occurrence as an explicit axiom (for the Principal) |
| **Conflict over claims** (F24) | §9.4 C3 (one current claim + supersession) against S0913 (preserve, "Unresolved" terminal). *(R-CONFLICT is a record-merge rule, not claim-level evidence, and bans only a silent side, so it does not oppose §9.4 C3; consolidation S0101–S0130, A-09, I-02)* | — | the tension is recorded, not settled |
| **Requirement / contract** | §5.4 (EC_t, Sat, Δ); §9.1 (Req's inputs: reachable states; questions: observers, C6 result 7); **§9.10 (Req as questions and inputs to accept)**. Two objects, one word | ~ | §9.10 keeps the contract gap (Q7) as a candidate only |

## 2. The laws between them

| Law (kind) | Where | State |
|---|---|---|
| Only an act confers recognized standing (A1-recognized) | §1.6, §1.14.2 | axiom *(consolidation S0755–S0786, P5-09, A-03: was "Only an act confers standing (A1)")* |
| Record ≠ act; the residual trust assumption | §1.12 | ~ |
| Role laws: recorder ≠ decider, producer ≠ verifier | §1.14.3; §5.5 C1–C2; §9.4 C3 | ~ |
| Derivation may narrow visibility, never widen it, unless widened by a recorded act | §1.7 | ~ |
| Uniqueness needs a serialization point | §1.16.7; §9.4 C2 | ~ |
| A policy receives its inputs; gate inputs are closed | §1.17.4; §9.4 C4 | ~ |
| Running ≠ enforcing; executable ≠ executed | §3.9 (CON-0092, CON-0093) | ✓ |
| Stated ≠ distributed ≠ held ≠ enforced | §6.4 C3 (CON-0102); §9.5 C1 | ✓ / ~ |
| A deferred rule cannot bind at t | §2.8.3 (CON-0063) | ✓ |
| Rule applicability is three-valued | §2.8 | ~ |
| A gap is a set of unmet requirements, relative to a contract | §5.4 | ~ |
| The object of an act: it may include its argument; an acceptance of a deliverable covers only the delivered, pinned version (consolidation S0622–S0647, B-06); the interpretive act (F21) | §5.6 (CON-0123 ~; CON-0124 ✗ as a law) | ~ |
| A subject-blind authorization check cannot enforce a rule about subjects, where the check is the only enforcement point and the caller supplies the scope (consolidation S0622–S0647, B-06) | §5.5 C6 (CON-0131) | ✓ (T3) |
| Differential testing reports at least the symmetric difference of blind sets, never the shared blind set; corroboration counts independent information | §8.6 C2, C4 (CON-0126 ✓ for common-mode failures; CON-0128 ~) | ✓ / ~ (T3) |
| Renumbering is safe for identifiers no outside reference binds (a sufficient condition) | §8.7 C2 (CON-0129, as a sufficient condition) | ✓ (T3) |
| A claim must declare the layer it holds at (neutrality, conformance) | — (S0164 L1276–1323, L1485) | missing (consolidation S0036–S0065) |
| *Missing:* the derivation from primitives to laws as one chain. *(Theory turn 2, §9.22 v2, 2026-11-11: begun. The laws derive from three components: the record's type (S laws, D's clauses), Req's references (O and R laws), and step axioms A_T held as premises, not derived (L-mono); law 1 derived end to end; the 36 rows marked Fd/Fs/C/NE/I; a question to the Principal on Req's call identity.)* **Both consolidation reviewers (S0036–S0065):** the sections in scope add cases to Ch. 1 laws and derive nothing from primitives; minimality of the primitives was never tested *(Req/A turn, §9.19, settled v2: minimality is now stated relative to (A, Req): existence, a uniqueness criterion and a sufficient condition, necessity by kind and as an intersection, and uniqueness shown to depend on the granularity, batching and Req's cut; no minimal kernel of KnowledgeOS, since its pool is not fixed (T9-02). The derivation chain is still missing)* | §9.19 (form only) | — |

## 3. The boundary: kernel and application

| Question | Where | State |
|---|---|---|
| The three boundary questions (necessary? must the kernel provide it? delegable?) | RESEARCH-PURPOSE | stated, not tested |
| Product independence (the litmus) is not placement | §9.2 C2 | ✓ (CON-0105) |
| Method, binding and evidence | §1.11; §6.1 | ✓ (CON-0072, CON-0075) |
| Capabilities are not kernel operators | §9.3 C4 (CON-0111) | ✓ (restricted) |
| "Kernel" as a homonym (F14) | §6.1 C4; §6.4 C6 | recorded |
| **"Not built" as a homonym (D-4, consolidation S0403–S0427; convention recorded before the S0428–S0452 consolidation, for its check):** "not implemented in the estate" (§8.26 C6) against "no operation or field in D" (§8.104 C3) | §8.26 C6; §8.104 C3; §8.105 L32 (the qualified form, for "no counterpart") | **convention:** new text writes "not built in the estate" or "not built in D" (or "no field in D"), as in §8.112–§8.120; for an item that Req or an invariant requires and D has no clause for, "required and not admitted" (as for supersession, I-7; §9.10 L105; T9-21) *(added at the consolidation S0453–S0477, carry item 2; the Principal's answer 5)*; settled lines are not swept (a sweep needs its own commission) |
| Contexts, types, splits, admission | §6.2–6.4 | ~ |
| No second authoritative home (CON-0139 ✗ as "never copies"); the direction law: applications → kernel only | §6.6 C1, C8 | ~ (C12; direction law a candidate for deliverable 3) |
| Owned vs preserved invariants: a candidate test for boundary question 2 | §6.5 C2 (CON-0132) | ~ (T3) |
| **Plane or context (F22):** the authority-record machinery as a kernel plane (§1.14.3) or an application context BC-7 (§6.5 C0) | §1.14.2–1.14.3; §6.5 C0; **§9.16 R4a–R4d** | **decided by the Principal (2026-10-21): (C + O), closed for now as a design sketch**; protocol questions in Ch. 9 T9-07 |
| **First boundary test (theory turn 1): recording authority, F22** | §9.6 (revised after review TT1): CR-a necessary iff R_s ∈ Req; the evaluator CE also necessary (its rule common and versioned, its home open, §9.7.9); placement decided by K3 (several independent applications?) and K4 (uniqueness across them); BC-7 as built fails I-1 (lost writes), the roles law and one-write-path; a delegation contract stated | ~ (Principal's act 2026-10-19: K3 = several applications, R_s ∈ Req; open on K4; CE tested in theory turn 2 (§9.7): kernel home not shown) |
| **Second boundary test (theory turn 2): the evaluator CE** | §9.7 (revised after review TT2): an evaluator is necessary; §1.14.1's CE not yet a function; order of acts a uniqueness where act times are absent, tied or untrusted (F26, three options); K5 with a time axis; a common, versioned value for definition, coverage, root and policy values (one home only with §1.10's premise); delegation needs a declared cut and a must-do | ~ (missing: a total, monotone definition of CE; F26; K5 and F27 for the Principal; recording time; versioning of θ) |
| **Architecture views (window C15)** | §6.7: the C4 views draw no kernel line; testing the direction law needs a partition and identifiable dependencies (CON-0147); an output-only check confirms its inputs exactly when the fibre is a singleton (CON-0146 restated); S0084's adapter/core line | ~ (missing: a kernel-level view with typed relations; where verification meets acceptance) |
| *Missing:* further capabilities tested by all three boundary questions | — | — |

## 3a. Kernel, application and observation marks (Int; proposals, untested)

*The only home of these marks (the Principal, 2026-10-20: no register column). A mark says where a concept or law would sit if it holds; it is not a boundary-test result. Chapters not listed have no marks yet (Ch. 2–5, Ch. 9).*

### Ch. 0–1

Each law or concept of Ch. 0 and Ch. 1 is classed by **form** (prohibition: what must never happen; must-do: what must be possible or done; definition or stipulation; observation) and given a **proposed mark**: **K?** a kernel candidate (not tested by the boundary test of RESEARCH-PURPOSE), **A** application, **O** an observation about the estate, **D** a definition or convention, **P** a purpose. Every mark is a proposal of this book. The must-do items in the last column are the inputs Ch. 0–1 give to the kernel's required capabilities (Req, Ch. 9 TODO T9-01). A prohibition with no must-do partner is satisfied by a system that does nothing (Ch. 9 §9.1 C1).

| Law or concept | Home | Form | Mark | Must-do partner (input to Req) |
|---|---|---|---|---|
| I-1(GKC) knowledge never silently disappears | §0.5 | prohibition | K? | retire only by a recorded act (staged retirement) |
| I-2 status changes explicit, reasoned, visible | §0.5 | must-do + prohibition | K? | record the act with its reason; show status where knowledge is found |
| I-3 every claim carries provenance | §0.5 | must-do | K? | attach provenance at creation |
| I-4 contradictions stay visible | §0.5 | must-do | K? (rest) / A (resolution at use) | report a proven conflict with its region (Ch. 2 §2.3) |
| I-5 authority is scoped | §0.5 | prohibition | K? | evaluate scope with each act (§1.6 condition 2) |
| I-6 freshness visible | §0.5 | must-do | A (half-life is domain policy) | show freshness at use |
| I-7 supersession is a link, never an edit | §0.5 | prohibition + must-do | K? | record supersession as a link |
| I-8 no second maintaining population | §0.5 | prohibition | A (an organisational rule) | — |
| I-9 quality evidenced, never asserted | §0.5 | prohibition | K? | grade claims by recorded evidence (§1.3) |
| I-10 representation changes deliberate | §0.5 | prohibition | K? | record a representation change as an act |
| I-11(GKC) the telos | §0.5 | purpose | P | — |
| context assembly, working context, pin | §0.7 | must-do | A (the sources' "candidate kernel" lead, §0.9 Q2, is open) | assemble, pin, evaluate (§0.7) |
| usable(k, t) = current ∧ well-founded ∧ visible | §0.1 | definition | K? | compute current (§1.14.1); show both values |
| knowledge does not execute, I-11(RO) | §1.1 | definition | D (fork F11) | — |
| provenance immutable; standing by acts | §1.2 | prohibition | K? | — (A1's must-do is the evaluator) |
| N-2 no created → authoritative edge | §1.2 | prohibition | K? | — |
| three labels (provenance, grade, standing) | §1.3 | definition | K? (attribute set, F13) | — |
| closing criteria for open questions | §1.4 | must-do | A | state a closing criterion per question |
| knowledge ≠ carrier | §1.5 | definition | K? (bearer, F37) | — |
| A1 (readings named) | §1.6 | stipulation | K? (reading: DB-1) | evaluate standing from recorded acts (§1.14.1) |
| two keys (no decree of evidential progression) | §1.6 | prohibition | K? | — |
| vis(d) ⊆ ∩ vis(sᵢ), widened only by an act | §1.7 | prohibition | K? | a declassification act; a rule for k = 0 |
| the generative reading (target) | §1.8 | observation / target | O | — |
| LA-4 responsibility vs component | §1.8 | definition | D | — |
| the realization ladder | §1.9 | observation | O | — |
| identity needs governed names (I-0) | §1.10 | must-do | K? | assign a governed identity per claim |
| ownership, method/binding split | §1.11 | definition | A | — |
| a record of an act is not the act | §1.12 | definition | K? | — |
| the grant holds a reference | §1.13 | must-do | K? | register grants by reference to an act |
| current authority derived (CE) | §1.14.1 (history); **§9.13 (CE\*, the one home)** | must-do | K? (Ch. 9 §9.7, §9.13) | done as CE\* on D for Θ_f |
| ARCH-INV-1 records, never grants | §1.14.2 | prohibition | K? | — |
| INV-A1 … A4 | §1.14.2 | prohibition; INV-A3 must-do | K? | STOP · REPORT · ESCALATE on absence (INV-A3) |
| five roles; role laws | §1.14.3 | definition | A? (plane or context, F22) | — |
| P-8 representations gain no authority | §1.14.4 | prohibition | K? | — |
| P-E, gates follow ratification | §1.14.5 | prohibition (not adopted) | K? | name the act behind each block |
| PKS concept vocabulary | §1.15 | definition | A | — |
| atomic change; pinning; reproducibility | §1.16 | must-do | K? | record act and transitions atomically; pin references |
| who may reject; who may read (OQ-25) | §1.17 | open | K? | a read-access rule (open) |
| CON-0012 decision-readiness · CON-0013 engineer decision · CON-0014 governance decision | §1.17.1 | definition | A (0013; register role supporting (notation), consolidation S0755–S0786, Q1) / K? (0014; register role supporting (notation), same) / — (0012 PROVISIONAL; consolidation S0428–S0452, I-02) | — |
| CON-0015 freeze · CON-0023 qualification | §1.14.5, §1.14.4 | definition (INVALID) | — | — |
| CON-0016 authority pair · CON-0017 provenance · CON-0018 standing | §1.2 | definition | K? | — |
| CON-0019 governance-act progression · CON-0020 / CON-0163 evidential progression | §1.6 | definition | K? | — |
| CON-0024 mission vs constraint · CON-0025 enacted mission · CON-0027, CON-0028 identities · CON-0051 platform-cost metric | §0.2 | observation (CON-0027 INVALID; CON-0024, 0025, 0028, 0051 PROVISIONAL, consolidation S0428–S0452) | O | — |
| CON-0026 authority system · CON-0044 external authority | §1.11 | definition | A | — |
| CON-0054 genesis (gap) | §1.14.1 Genesis bullet | definition (PROVISIONAL, as the register has it; not disproved, B-05; consolidation S0755–S0786, integration §15: was "INVALID") | — | none: genesis is an evidence prerequisite (CON-0266) *(consolidation S0403–S0427, C3-09: was "CON-0054 genesis | §1.14.1 root acts | … | K? (root acts) | a recorded root act; CON-0054 keeps the gap, B-04")* |
| root acts | §1.14.1 Root-acts bullet | stipulation | K? | a recorded root act (O4) |
| CON-0076 responsibility vs component | §1.8 | definition | D | — |
| CON-0084 runtime adapter | §1.5 | definition (PROVISIONAL; consolidation S0428–S0452, C-04) | A | — |

### Ch. 6

*A mark says where a concept would sit if it holds; it is not a boundary-test result (RESEARCH-PURPOSE's relocation test has been run only for §9.6 and §9.7). **Platform engineering** is the reusable engineering kit, which the corpus also calls a "kernel" (F14 homonym); **parked** means no mark can yet be given, with the reason.*

| Concept | § | Status | Mark | Reason |
|---|---|---|---|---|
| CON-0057 kernel admission (Tier-1) | §6.1 | invalid | platform engineering | the engineering kit's admission rule (F14), not the knowledge kernel |
| CON-0072 product binding | §6.1 | validated | platform engineering | the input contract of a reusable method |
| CON-0073 method · binding · evidence | §6.1 | invalid | platform engineering | a decomposition of reusable artifacts |
| CON-0074, CON-0075 portability ladder, lattice | §6.1 | invalid, validated | platform engineering | portability of artifacts |
| CON-0085 context admission criteria | §6.2 | provisional (D-2, consolidation S0478–S0502) | platform engineering | a modelling method for products' contexts |
| CON-0086 context type | §6.3 | provisional (D-2, consolidation S0478–S0502) | platform engineering | the type is platform knowledge, each instance product-side |
| CON-0087 boundary through a concept | §6.3 | validated | parked | a modelling form; §6.5 C1 uses it for the record/act split, whose placement is F22 |
| CON-0088 two reuse tests | §6.3 | invalid | platform engineering | reuse of responsibilities and artifacts |
| CON-0089 core/supporting relative to a product | §6.3 | validated | platform engineering | a strategic class; it does not decide placement (§9.6, D1) |
| CON-0102, CON-0103, CON-0104, CON-0108 | §6.4 | as tagged | parked | ownership and enforceability concepts used by both sides; no boundary test run |
| CON-0132, CON-0133, CON-0134 | §6.5 | as tagged | parked | the record of authority: plane or context is F22, open on K4 (§9.6.6a) |
| CON-0139, CON-0172 linked, not copied | §6.6 | invalid as stated, provisional | application | a rule for applications that use the knowledge |
| CON-0146, CON-0176 output-only checks | §6.7 | invalid as stated, provisional | parked | a verification result; its home is Ch. 8's theory of checks |
| CON-0147 testing the direction law | §6.7 | provisional | parked | it needs the kernel/application partition it would test |

### Ch. 8

| Claim | Mark | Reason |
|---|---|---|
| §8.1–§8.5 (methods and their limits) | observation (method) | ways the corpus tests claims; not parts of KnowledgeOS |
| §8.6 C2, C3 (differential testing; independence refutable, not establishable, on the record) | kernel candidate | a property of any record the kernel keeps (§9.8 H4) |
| §8.6 C6 (automation produces evidence, not standing) | kernel candidate | an instance of A1-recognized *(consolidation S0755–S0786, P6-51: was "instance of A1")* |
| §8.8 C1 (stored is not true; non-consultation, CON-0141) | kernel candidate | a premise of §9.8 |
| §8.9 C2 (recusal; E_ρ(o)) | application | an assurance policy of the estate; F32, F35 |
| §8.9 C7 (a shared contract changes only by an act of a third authority; consolidation S0651–S0684, A-06) | kernel candidate (Hyp) | the kernel/application boundary |
| §8.10 C2 (a true finding stays true of its time) | kernel candidate | history (§9.8) |
| §8.10 C7 (the candidate law) | open | kernel law or estate policy (§8.10 C7) |
| §8.11 C4 (a barred process should not record on the barred lane) | kernel candidate | record soundness (§9.8 H4) |
| other claims of §8.6–§8.11 | observation | instances in one estate |

## 4. The open forks

The fork table lives in `06-theory/THEORY-MAP.md` (F1 … F37, F13a; F35–F37 added at S0100 stage 2). New at the consolidation S0036–S0065: F23 (trust), F24 (conflicting claims). Sections that state a fork: §3.9 (F11), §3.10 (F8), §5.4 C8 (F15), §9.1 (F16, F17, F36), §5.5 (F13a).

## 5. The kernel's type and existence

| Part | Where | State |
|---|---|---|
| The scaffold, its degeneracy, the repair, existence by one check | §9.1 | ✓ (CON-0099, scoped) / ✗ (CON-0100 as the kernel type; its state-invariant results kept) |
| The kernel type: transition and trace invariants, input origin, guards; existence by one check only for state and transition invariants | §9.1 C6 | ✗ (CON-0100 as the type) / ~ (CON-0183) |
| Parts and whole | §9.2 | ✓ (CON-0105) |
| Preventive and generative halves | §9.3 | ✗ as stated (CON-0110), analogy kept |
| Invariants that cannot fail | §9.4 | ✗ as first stated (CON-0114, 0116); valid cores kept |
| Distribution as a candidate required capability | §9.5 (failure case of §0.7, §1.16.6) | ~ (CON-0117) |
| **Req, the kernel's required capabilities** (theory turn 1) | §9.10 | ~ (CON-0188; turn 1 settled): core questions Q1–Q4 and inputs O1–O4, Q5 by I-4, seven candidates; reference definitions of Q1, Q3, Q4 partial or absent (the documented obstacle) |
| **The kernel type from Req** (theory turn 2): 31 laws classified; whole histories carried by the record under P-loss (and, for uniqueness across applications, one shared record suffices; a split act space also does: A-01); C6 cannot express recoverability or hyperproperties; C3 does not reach guards, liveness or AE | §9.11 | ~ (CON-0189; turn 2 settled) |
| **The evaluator's inputs** (theory turn 3): I1–I15 (I15 adds no value; consolidation S0353–S0377 B-F4); bearer readings differ on endings; A1's readings fix C1 and κ; as fact reads occurrence evidence | §9.12 | ~ (CON-0190; turn 3 settled; C1 for the Principal) |
| **The trust boundary** (theory turn 6): guarantees on kernel assumptions K1–K7; occurrence, attribution and completeness are legitimacy assumptions L1a–L11 (L1–L7 at turn 6; L8–L11 added since; consolidation S0353–S0377 C-F12), located by recording mode | §9.15 | ~ (CON-0193; v2 settled at turn 6, provisional) |
| **The designated record and its carriers** (theory turn 8, settled): K2 restated as a designated record; membership by acceptance, classified across a carrier change; the carrier-change gate (architecture) | §9.17 | ~ (CON-0261, 0264, 0265; CON-0262, 0263 INVALID as stated) |
| **When pairs suffice** (theory turn 5): for every base over a language, set-wise conflict reduces to pairs iff the language's effect class has Helly number ≤ 2; the book's rule classes classified (h of the union of forms per attribute; full product premise) | §9.14 | ✓ (CON-0192; v2 settled at turn 5; validated at the consolidation S0201–S0225, within its scope; status corrected at the consolidation S0278–S0302, A-F1) |
| **The evaluator CE\*** (theory turn 4): total on D for Θ_f; on D (citations of earlier entries only) KK = WF, every T and F forced; every U with a refusal reason; the Principal's turn-4 decisions applied | §9.13 | ~ (CON-0191; v4 settled at turn 5, provisional) |
| *Missing (narrowed by the Req/A turn, §9.19.2, settled v2; Req itself is defined at §9.10 and the six claims are mapped there):* all six claims are answered **in part** (residues: law 31 open; the `authorized` homonym; no evidence requirement on adoption; establishment and four other O1 kinds outside D; no reference for "latest adopted"; EF against enabledness); none needs a new capability under EF; Zero reachable tested and not admitted (Q7 a candidate, T5-08); "how to establish a capability" is a method item Req does not address; still missing: the form of O (U5), O1's cut and D clauses (U6), Q4's grading rule (G7; decided since, U2 (a): Q4's grade is g1's class, in the kernel; G7's F13 part open; consolidation S0353–S0377 D-02), kernel membership per item (T9-01), the pool (T9-02; *the state space partially resolved by §9.20 v2, 2026-11-02: the record sufficient, minimality open; the pool still needs G, U3*). *(v1 of this line said "five of the six answered": withdrawn at settlement, A-01–A-03, B F1–F2, C-01–C-03.)* *As first written:* the required capabilities of KnowledgeOS itself (T9-01), **the load-bearing undefined object**: six claims defer to it (§5.5 C3, §6.5 C1, §9.3, §9.4 C7, §9.5 C1, C5); candidates in scope: distribution (§9.5), bootstrap (§9.2), the record and fold (§6.5), Zero-all(EC) reachable or Zero-blocking(EC) reachable (§5.4; which one is open); how to establish a capability (S0164 D5 E1–E10); the state space (F13, T9-02) | — | — |

## Chapters that serve method, not a deliverable directly

- **Ch. 0** foundations (§0.1–0.9) and **Ch. 8** validation (§8.1–8.45; its scope, validation or assurance governance, is decision brief DB-4): how the theory is tested. §8.5 (verification by a different method, CON-0121 ✓; calibration of grades); §8.6 independence of a check and §8.7 correction chains (T3, provisional).
- **Ch. 5 §5.1–5.3** decisions and deferral: how decisions about knowledge are prepared.

## Rotation of older chapters (Rulebook v1.3 §12, entry 57; v1.4 §12 in force since 2026-10-24)

*Recorded 2026-10-23, at the consolidation due at S0125 (held after C24). Each consolidation reviews one or two older chapters in full, those reviewed longest ago first, so that each chapter is reviewed in full about once per 100–150 sources.*

**Last full review of every chapter (as of 2026-10-23; the table below records later rotations; consolidation S0253–S0277, C-15):** the whole-book review S0100 (2026-10-19/20). Since then:
- Ch. 8 (§8.12–§8.17) and Ch. 9 (§9.8, §9.13–§9.16) were reviewed section by section, in windows, turns and commissions;
- Ch. 0–6 were changed only at the S0100 stage 2 and by pointers.

All chapters therefore tie on their last full review. The order breaks the tie by chapter number, with Ch. 8 and Ch. 9 last, since their newest sections were reviewed most recently.

| Consolidation | Chapters reviewed in full | Status |
|---|---|---|
| S0125 (held after C24, S0101–S0130) | **Ch. 0, Ch. 1** | **done** (defects found: Ch. 0 12, Ch. 1 18, union of both reviewers; see the settlement) |
| S0150 | Ch. 2, Ch. 3 | **done** (consolidation S0131–S0150) |
| S0175 (held at S0181: the tool's gate counts allowed sources) | Ch. 4, Ch. 5 | **done** (consolidation S0151–S0181; defects: Ch. 4 9, Ch. 5 16, union of both reviewers, plus 3 found by the integration review) |
| S0200 | Ch. 6, Ch. 8 | **done** (consolidation S0182–S0200, settled in two stages) |
| S0225 | Ch. 9 | **done** (consolidation S0201–S0225; reviewers A, B, C and a two-part integration) |
| S0250 (held at S0252: the tool's gate counts allowed sources) | Ch. 10 | **done** (consolidation S0226–S0252; defects: Ch. 10 14, reviewer A 12 plus 2 found by the integration review; settled in two stages) |
| S0275 (held at S0277: the tool's gate counts allowed sources) | Ch. 0, Ch. 1 | **done** (consolidation S0253–S0277; defects: Ch. 0 6, Ch. 1 29, union of A and B; settled in two parts with the Principal's answers Q-A, Q-B, Q-C; the second cycle: those reviewed longest ago first; Ch. 0 and Ch. 1 at S0125) |
| S0300 (held at S0302: the tool's gate counts allowed sources) | Ch. 2, Ch. 3 | **done** (consolidation S0278–S0302, a planted-gap test, blind 3 of 4; defects: Ch. 2 17, Ch. 3 17; settled in two stages; CON-0001 → PROVISIONAL) |
| S0325 (held at S0327: the tool's gate counts allowed sources) | Ch. 4, Ch. 5 | **done** (consolidation S0303–S0327; defects: Ch. 4 11, Ch. 5 12, reviewer A, confirmed by the integration; no register status change) |
| S0350 (held at S0352: the tool's gate counts allowed sources) | Ch. 6, Ch. 8 §8.00–§8.30 | **done** (consolidation S0328–S0352; defects: Ch. 6 8, Ch. 8 §8.00–§8.30 36 (A 11, B 10, C 15), plus 6 found by the integration review; the second cycle continues with the chapters rotated together at S0200; Ch. 8's rotated part is the span reviewed at S0200, its later sections having been reviewed at their own consolidations) |
| S0375 (held at S0377: the tool's gate counts allowed sources) | Ch. 9; with Ch. 8 §8.82–§8.98 and the T9-02 turn (§9.20), written in this span | **done** (consolidation S0353–S0377; six reviewers and an integration; Ch. 9 defects: A 17, B 11, C 15, D 14 (D-13 rejected: this row was due at settlement), plus 4 found by the integration review; one critical, C-F2, §9.16 R2 (a), scope narrowed; no register status change) |
| S0400 (held at S0402: the tool's gate counts allowed sources) | **Ch. 10** (the second cycle: last reviewed in full at S0226–S0252; with the Ch. 10 changes of 2026-11-03, consequences 1–6 and plan steps 1–2); with Ch. 8 §8.100–§8.105, written in this span | **done** (consolidation S0378–S0402, a planted-gap check, blind 2 of 4; Ch. 10 defects: A 16 (A-01 a plant), B 19 (B-11 merged with B-01), plus 3 found by the integration review; one question to the Principal, A-02; Ch. 8 §8.100–§8.105: C 12, D 13 (D-01 a plant), plus 1; settled 2026-11-06) |
| S0425 (held at S0427: the tool's gate counts allowed sources) | **Ch. 0, Ch. 1** (the third cycle: last reviewed in full at S0253–S0277); with Ch. 8 §8.106–§8.111, written in this span, the Principal's decisions of 2026-11-27 as applied, and the W-01 repair | **done** (consolidation S0403–S0427, no planted-gap test; four reviewers and an integration; Ch. 0 defects 5, Ch. 1 defects 24 (A 3, B 21); Ch. 8 §8.106–§8.111: C 10 (C-11 rejected), D 15; integration I-01–I-06; W-01 repaired on 24 lines, 7 of them missed by W's list; register: CON-0054 split (CON-0266), CON-0236 restricted, no status change; two questions for the Principal (D-05, B-05)) |
| S0450 (held at S0452: the tool's gate counts allowed sources) | **Ch. 2, Ch. 3** (the third cycle: last reviewed in full at S0278–S0302); with Ch. 8 §8.112–§8.120, written in this span, the Ch. 0–1 re-grade (Rulebook v1.4 L119), the AoT ruling and the Principal's item 3 answer as applied | **done** (consolidation S0428–S0452; reviewers A–E and an integration; 60 findings at the consolidation, none critical; 18 concepts → PROVISIONAL; W8 role column added and Ch. 2–3 tagged; K3 summaries of Ch. 2–3 written, unchecked; settled 2026-11-28) |
| S0475 (held at S0477: the tool's gate counts allowed sources) | **Ch. 4, Ch. 5** (the third cycle: last reviewed in full at S0303–S0327); with Ch. 8 §8.121–§8.131, written in this span, and the items carried to this consolidation (`review/CARRY-TO-S0453-S0477.md`, 1–13) | **done** (consolidation S0453–S0477, settled 2026-11-28; reviewers A–E and an integration; Ch. 4 and Ch. 5: 15 defects found by A and 1 by the integration, all confirmed; CON-0050, 0052, 0053, 0145 → PROVISIONAL; `review/CONSOLIDATION-S0453-S0477/SETTLEMENT.md`) |
| S0500 (held at S0502: the tool's gate counts allowed sources) | **Ch. 6, Ch. 8 §8.00–§8.30** (the third cycle: last reviewed in full at S0328–S0352); with Ch. 8 §8.132–§8.135, written in this span, and the items carried to this consolidation (`review/CARRY-TO-S0478-S0502.md`, 1–10) | **done** (consolidation S0478–S0502, settled 2026-11-29; `review/CONSOLIDATION-S0478-S0502/SETTLEMENT.md`) |
| S0525 (held at S0527: the tool's gate counts allowed sources) | **Ch. 9** (the third cycle: last reviewed in full at S0353–S0377); with Ch. 8 §8.136–§8.143, written in this span, and the items carried to this consolidation (`review/CARRY-TO-S0503-S0527.md`, 1–10) | **done** 2026-11-30 (opened that day on the Principal's instruction; no planted-gap test; settled, `review/CONSOLIDATION-S0503-S0527/SETTLEMENT.md`) |
| S0550 (held at S0570: the tool's gate counts allowed sources) | **Ch. 10** (the third cycle: last reviewed in full at S0378–S0402); with Ch. 8 §8.144–§8.150, written in this span (each section read by two reviewers on different models, the Principal's L-3 (b)), and the items carried to this consolidation (`review/CARRY-TO-S0528-S0552.md`) | **done** (consolidation S0528–S0570, a planted-gap test, blind 3 of 4; Ch. 10 defects: A 11, B 10, plus 2 found by the integration (I-01, the unlabelled forward use), with A-05 and G-C1 plants; Ch. 8 §8.144–§8.150: about 55 confirmed findings of C, C2, D, D2 and G (D-01 = D2-01 a plant); settled in two stages, 2026-12-01) |
| S0575 (held at S0596: the tool's gate counts allowed sources) | **Ch. 0, Ch. 1** (the fourth cycle: last reviewed in full at S0403–S0427); with Ch. 8 §8.151–§8.155, written in this span (each section read by two reviewers on different models, the Principal's L-3 (b)), the qualifier check (K12, Parts A and B), and the items carried to this consolidation (`review/CARRY-TO-S0571-S0595.md`) | **done** (consolidation S0571–S0596; Ch. 0–1 defects: A 25, B 18, three high (A-01, A-02, F-B01); Ch. 8 §8.151–§8.155: 68 confirmed findings of C, C2, D and D2 plus INT-01 and INT-02, one high (D-01 = D2-01, introduced at window settlement); G 3 corrections and a note; H 12; settled 2026-12-01, `review/CONSOLIDATION-S0571-S0596/SETTLEMENT.md`) |
| S0600 (held at S0621: the tool's gate counts allowed sources) | **Ch. 2, Ch. 3** (the fourth cycle: last reviewed in full at S0428–S0452); with Ch. 8 §8.156–§8.162, written in this span (each section read by two reviewers on different models, the Principal's L-3 (b)), the qualifier check (K12, Parts A and B), and the items carried to this consolidation (`review/CARRY-TO-S0597-S0621.md`) | **settled in stage 2, 2026-12-02** (consolidation S0597–S0621, opened 2026-12-02 on the Principal's instruction; briefs in `review/CONSOLIDATION-S0597-S0621/`; Ch. 2 and Ch. 3 read in full; defects in the rotated chapters: A 16 (14 applied; A-04 no change, the working book already reads "(§2.5)"; A-16 no change, 02.99 closed), B 23 (all applied; B-20 by the Principal's answer: CON-0011 re-tagged *supporting (notation)*); 56 register rows reviewed, no status change, six VALIDATED by one reviewer, not re-adjudicated by the integration (carry item 4); summaries of Ch. 2–3 checked; carry item 8 closed by H F1–F7; Ch. 8 §8.156–§8.162: the settlement's other parts) |
| S0625 (held at S0647: the tool's gate counts allowed sources) | **Ch. 4, Ch. 5** (the fourth cycle: last reviewed in full at S0453–S0477); with Ch. 8 §8.163–§8.179, written in this span (each section read by two reviewers, the second dispatched on a different model (dispatch record; not verified); consolidation S0622–S0647, OUT-1, the Principal's answer Q3), the qualifier check (K12, Parts A and B), the items carried to this consolidation (`review/CARRY-TO-S0622-S0646.md`) and the spot-check findings the Principal added (2026-12-02) | **settled in stage 2, 2026-12-02** (consolidation S0622–S0647, opened 2026-12-02 on the Principal's instruction; no planted-gap test; briefs in `review/CONSOLIDATION-S0622-S0647/`; proposal `0567d6547` approved as written with Q1–Q9; Ch. 4 and Ch. 5 read in full: A 22 applied (A-23 a question, carried), B 16 applied (B-01, B-02 high); §8.163–§8.179: 53 corrections applied (I48 high), D2-09 recorded; G/H 6 outside the span; the Principal's spot-check findings B5, B7, C1, C4, B4 applied after verification; concept verdicts of Ch. 4–5 one reviewer, not re-adjudicated by the integration; stage 2 in three Parts `c2885029c`, `3f86bb2e8`, `6f6f604ba`; `review/CONSOLIDATION-S0622-S0647/SETTLEMENT.md`) |
| S0650 (held at S0684: the tool's gate counts allowed sources) | **Ch. 6, Ch. 8 §8.00–§8.30** (the fourth cycle: last reviewed in full at S0478–S0502); with Ch. 8 §8.180–§8.187, written in this span (each section read by two reviewers, the second dispatched on a different model (dispatch record; not verified); consolidation S0651–S0684, E2 F18), the qualifier check (K12, Parts A and B), the term concordance (K6) and the items carried to this consolidation (`review/CARRY-TO-S0651-ONWARD.md`) | **settled in stage 2, 2026-12-03** (consolidation S0651–S0684, opened 2026-12-03 on the Principal's commission; under Rulebook v1.5; planted-gap test blind 3 of 4, `f34d724a1`, plant sites unchanged; briefs in `review/CONSOLIDATION-S0651-S0684/`; proposal `45aa7e4f9` approved as proposed (Q1–Q6; Q7 not decided); Ch. 6 and §8.00–§8.09: A 25 applied (A-01, A-02 high); §8.10–§8.30: B and C 42 applied; §8.180–§8.187: 53 rows applied (E-01 high); G/H 4 outside the span; concept verdicts one reviewer, not re-adjudicated by the integration; stage 2 in three Parts `1db77dea3`, `6666071e1`, `1d55b44d8`; `review/CONSOLIDATION-S0651-S0684/SETTLEMENT.md`) |
| S0675 (held at S0723: the tool's gate counts allowed sources) | **Ch. 9** (the fourth cycle: last reviewed in full at S0503–S0527), read in four parts, one full reader each; with Ch. 8 §8.188–§8.194, written in this span (each section read by two readers, the second blind to the first and dispatched on a different model (dispatch record; not verified)), the qualifier check (Part A run by the Governance Engineer, Part B by every reader), the term concordance (K6) and the items carried to this consolidation (`review/CARRY-TO-S0685-ONWARD.md`) | **settled in stage 2, 2026-12-04** (consolidation S0685–S0723, opened 2026-12-04 on the Principal's authorisation of the commission, 2026-12-04T11:43:59Z; no planted-gap test; the first consolidation under Rulebook v1.6; proposal approved, Q1, 2026-12-04T13:49:20Z; stage 2 in three Parts, one verifier each: Part 1 `73b4d0415`, Part 2 (Parts 2 and 3 merged) `4f1223e6b`, Part 4 `4d87879f7`; T13 carried under option (c); `review/CONSOLIDATION-S0685-S0723/SETTLEMENT.md`; carried: `review/CARRY-TO-S0724-ONWARD.md`) |
| S0700 (held at S0754: the tool's gate counts allowed sources) | **Ch. 10** (the fourth cycle: last reviewed in full at S0528–S0570), read in two parts, one full reader each; with Ch. 8 §8.195–§8.198, written in this span (each section read by two readers, the second blind to the first and dispatched on a different model (dispatch record; not verified)), the qualifier check (Part A run by the Governance Engineer, Part B by every reader), the term concordance (K6) and the items carried to this consolidation (`review/CARRY-TO-S0724-ONWARD.md`) | **settled in stage 2, 2026-12-05** (consolidation S0724–S0754, opened 2026-12-05 on the Principal's authorisation of the commission, 2026-12-05T07:39:54Z; the first consolidation under Rulebook v1.7; `review/CONSOLIDATION-S0724-S0754/SCOPE.md`; planted-gap test, blind 3 of 4; proposal approved, Q1, 2026-12-05T13:39:11Z; stage 2 in four Parts, one verifier each: Part 1 `b0edb3e3b`, Part 2 `cc6ce1c1b`, Part 3 `5d3a7c074`, Part 4 `5369a271a`; `review/CONSOLIDATION-S0724-S0754/SETTLEMENT.md`; carried: `review/CARRY-TO-S0755-ONWARD.md`) |
| S0725 (held at S0786: the Professor's interval of 30 for the span after S0754, `review/CONSOLIDATION-INTERVAL.tsv`) | **Ch. 0, Ch. 1** (the fifth cycle: last reviewed in full at S0571–S0596), read in two parts, one full reader each; with Ch. 8 §8.199–§8.204, written in this span (split in two halves, C205–C207 and C208–C210, each half read by two readers, the second blind to the first and dispatched on a different model (dispatch record; not verified)), the qualifier check (Part A run by the Governance Engineer, Part B by every reader), the term concordance (K6) and the items carried to this consolidation (`review/CARRY-TO-S0755-ONWARD.md`) | **in preparation** (consolidation S0755–S0786; the Principal's decisions on the proposed commission, 2026-12-07T15:32:19Z; the second consolidation under Rulebook v1.7; no planted-gap test; `review/CONSOLIDATION-S0755-S0786/SCOPE.md`; no reader starts before the Governance Engineer's G1–G8 check passes) |

Ch. 7 is retired (DB-6). The inherited quote failures of the baseline are worked through with the chapter of their rotation (entry 60). Ch. 1 had six (in §1.2, §1.6, §1.8, §1.11); at the consolidation S0201–S0225 the quote check finds none left there (§1.2 7/0, §1.6 3/0, §1.8 9/0, §1.11 6/0; C F-05).

### Ch. 8 §8.12–§8.17 and the kernel/application marks (added at the consolidation S0101–S0130, B-02)

*Proposals (Int) from both reviewers, merged by the Professor. They are **not** boundary-test results: the three boundary questions (necessary? must the kernel provide it? can an application provide it without breaking kernel invariants?) have been run only for F22 and single use.*

| Mark | Concepts |
|---|---|
| **K?** (kernel candidate; boundary test owed) | CON-0201, 0203, 0206, 0211, 0212, 0214, 0221, 0222, 0228, 0231, 0236, 0237, 0238 |
| **A / O** (estate method or observation of one estate) | CON-0195, 0196, 0199, 0200, 0204, 0207, 0208, 0209, 0213, 0215, 0216, 0217, 0219, 0224, 0226, 0229, 0230, 0232, 0233 |
| **D** (a definition or vocabulary) | CON-0223, 0225 |

### Ch. 8 §8.18–§8.21 and the kernel/application marks (added at the consolidation S0131–S0150, A-24 = B-11)

*Proposals (Int) from reviewers A and B and the integration reviewer, merged by the Professor; not boundary-test results.*

| Mark | Concepts |
|---|---|
| **K?** (kernel candidate; boundary test owed) | CON-0239 (record identity, an assumption), 0243 (core, a K1 corollary), 0245 (L9 with K6, K1), 0250 (a positive hold state), 0251 (a K2 corollary) |
| **A / O** (estate method or observation of one estate) | CON-0240, 0241, 0242, 0244, 0248, 0249, 0253, 0257, 0259 |
| **D** (a definition or a known fact) | CON-0254 (i) |

**Boundary tests owed** (for the theory turns): the failed-read input for Q1 (CON-0212); a correction kind for attribution (§8.13 C7); an act's force as a field (CON-0236); purpose or claim partition (CON-0214); a dispute as a mark or an act (CON-0211). *(From §8.18–§8.21:)* the identity of the record (CON-0239); a positive hold state (CON-0250); L9 with K6 and K1 (CON-0245); the anchor's cut (CON-0243).
