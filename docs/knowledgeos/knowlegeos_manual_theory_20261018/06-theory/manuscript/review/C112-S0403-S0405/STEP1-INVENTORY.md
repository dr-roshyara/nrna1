C112 STEP 1: BLIND INVENTORY

Window S0403–S0405 (3 sources, 3,872 lines). Each source checked against CORPUS-ALLOWED.tsv by full path (all three rows say "match"; line counts 1391 / 2152 / 329 agree with the brief) and read whole to its last line in consecutive parts. Notation: L = line. Items are ranked most important first. [I] marks my own judgement; everything else is what the source says or reports. Outside authors are referred to by role (for example "the S0403 book's author"). Eponymous terms (Gettier, Paul-Elder, MECE, RACI, SCQH, 5W2H) and Sanskrit or Chinese technical terms are kept unchanged.

Role tags (W8): the role vocabulary is defined in ROLE-CLASSIFICATION-PROPOSAL.md, which this brief does not let me open. So I have not applied formal role tags. Where it helps, items are marked informally as (device) for a supporting device or (application) for a claim outside the kernel. [I]

---

## S0403: an outside epistemology textbook as a lens; "knowledge is not one thing" (1391 lines)

**Depth: full.** It is a theory source: invariants, a kernel candidate and an exclusion list. It is not an operational source.

1. **Kernel claim: "Knowledge is produced by processes, grounded in evidence, transmitted through relations, distributed across systems, preserved through time, and assessed under conditions"** (L1387–1389). KnowledgeOS is "epistemic infrastructure", not a repository (L1304–1306). Method rule: "we do not implement epistemology. We extract domain truths" (L18). The book's three theories (foundationalism, coherentism, externalism) are treated as competing lenses, not as an architecture (L20, L421, L1385).
2. **Ten candidate invariants, KOS-EPI-01…10** (L1210–1248):
   - claim ≠ reality;
   - evidence ≠ truth;
   - basing;
   - process matters;
   - coherence ≠ truth;
   - provenance must be externalised;
   - historical evidence survives forgetting;
   - source reliability is a process property;
   - distributed cognition needs system-level provenance;
   - independent support needs awareness of lineage.
3. **Basing relation** (L156–244). Holding evidence is not enough: the claim must be *based on* it. Grounding/EvidenceBasis is therefore a semantic relation with a role and a rationale, not `evidenceIds[]`. The source calls this "the single most useful extraction" (L158).
4. **Separation chain:** Evidence ≠ Truth ≠ Claim ≠ Knowledge Status (L140–150). The pipeline is World → Observation → Claim → Assessment → Knowledge Status. It rejects both "Document → Truth" and "AI output → Knowledge" (L101–128).
5. **Grounding vs process assurance** (L427–510). The stopped-clock case is true, has good evidence and appropriate basing, yet the process is unreliable, so it is insufficient (L435–452). There are two questions: "why do we believe this?" and "why trust the process?" (L500–508). Applied to assurance: a PASS is meaningless without its method, inputs, version and environment (L968–1008).
6. **Coherence and lineage** (L250–335, L802–882). A coherent set can still be false. Claims an AI generates in one lineage are not independent confirmations. Independent support is distinguished from derived support. Source ("where it originated") is distinguished from Lineage ("through which transformations"). Example: five contributors but one primary empirical source (L882).
7. **Agent output is testimony or proposal** until KnowledgeOS assurance establishes it (L667–693).
8. **Temporal invariants.** "Persistence of a claim is not proof of persistence of its validity" (L567). The forgotten-evidence case leads to "KnowledgeOS externalizes epistemic memory" (L594–623). Source monitoring is unreliable, so provenance must be automatic, immutable and queryable (L627–655).
9. **Types of knowledge** (L24–71): Proposition, Understanding, Know-How, Knowledge-Wh. The central object is named "Knowledge Claim", not "Knowledge" (L69). Know-how can be performed without being articulated (L888), which points to a separate capability, "Practices/Procedures", outside claim aggregates (L911–932).
10. **Kernel of "approximately seven" concepts** (L1022–1162): KnowledgeClaim, Evidence, Grounding, Derivation, Source, Lineage, KnowledgeAssessment. Context, Time and Identity are cross-cutting (L1045–1051).
11. **EpistemicStatus is not a boolean** (L1166–1202). The listed states are Proposed, Supported, Assessed, Accepted, Challenged, Defeated, Superseded and Reinstated. The source itself says status is multi-dimensional (evidential, operational, governance, temporal) and keeps it "under investigation, not freeze the enum" (L1202).
12. **Exclusions from the kernel** (L1312–1333): confidence, truth or reliability scalars; Belief as the primary object; generic Trust; a universal KnowledgeGraph aggregate; aggregates for the philosophical schools. These are "lenses, policies, or infrastructure concerns".
13. **Distributed cognition** (L697–798). It is used as the reason why the AI Engineering Platform and KnowledgeOS are distinct cooperating bounded contexts (L770). Local understanding ≠ system-level understanding, which the source takes to support bounded contexts rather than one universal "context" (L782–798).
14. **Graph, not tree** (L385–423). The edges are grounding, derivation, support, contradiction, context, provenance and temporal. Every derivation chain should trace to originating grounds ("Primary Ground", L348–381).

Tensions and open points [I]:
- **Observation.** L962 calls Observation "a first-class domain object", but the §31 kernel puts Observation outside the kernel, in the platform (L1376).
- **Kernel contents.** The "seven" (L1022) leaves out EpistemicStatus, Provenance, Process/Method and Temporal Validity, yet the §31 diagram adds them (L1357–1367).
- **"Graph" in two senses.** L1329 excludes a universal KnowledgeGraph aggregate while L409 calls for a "KnowledgeGraph" of edges. This is a homonym: the graph as a relation structure vs the graph as an aggregate.
- **Source and lineage diagrams.** The L1134–1143 lineage diagram puts Source before Evidence, which merges the Source and Lineage concepts that L842–862 separates.
- **Validity of extraction.** Every paraphrase of the book is the session's report. Several citation markers are empty (for example after L20, L91, L134), so extraction fidelity cannot be checked from this file.
- **Claimed coverage.** §31 claims to integrate "Audi + Williamson + Shieber" (L1339), but this file shows no Williamson-derived content.

## S0404: a practical critical-thinking book; Question as a primitive (2152 lines)

**Depth: full.** It is a theory source: invariants, a kernel candidate and bounded-context splits.

1. **Question as the missing primitive** (L15–124). It has identity, subject, context, scope, purpose, origin and status. It is "a natural unit for KnowledgeOS collaboration" (L122–124). SCQH: the hypothesis is not the solution (L35–47).
2. **Epistemic transitions must be explicit** (L1694–1750; KOS-CT-11, L2055–2057). Observation ≠ Interpretation ≠ Hypothesis ≠ Conclusion ≠ Decision. Each transition needs its own operation:
   - Obs → Hyp needs inference;
   - Hyp → Claim needs Testing + Assessment;
   - Claim → Decision needs policy or authority.
   The source proposes it as a "constitutional principle".
3. **Hypothesis ≠ Claim** (L256–298). Not every hypothesis becomes a claim; "AI speculation must not automatically become knowledge". Hypothesis has identity, expected observation, test method and a lifecycle (L176–208).
4. **Rejected hypotheses are knowledge.** "Preserve epistemic alternatives, not only accepted conclusions" (L218–252).
5. **Assumption as first-class** (L302–381). Claims depend-on assumptions, and when an assumption changes, the impact on the claim is detected. Candidate invariant: "A claim inherits epistemic risk from unresolved assumptions on which it depends" (L379). Assumption has its own lifecycle (L368–375).
6. **Argument and Inference** (L385–533). The argument components follow Paul-Elder. Inference preserves "how the conclusion was obtained" (L476). ReasoningMethod is deductive or inductive. The source explicitly refuses to add abduction, which this book does not establish (L520–524).
7. **Test ≠ Verification** (L537–591). A test produces evidence relevant to a hypothesis; verification checks a condition against an established criterion.
8. **Evidence relations** (L595–634, L1258–1292). Evidence supports, contradicts, is neutral to, or contextualises a claim, and supports or refutes a hypothesis. CounterEvidence is first-class, because recording only supporting evidence hides what was ignored.
9. **Assessment is multi-dimensional; no universal confidence score** (L638–765). The Paul-Elder standards form a ReasoningAssessment vocabulary that is kept out of KnowledgeClaim (L670–725).
10. **Relevance is relational:** evidence is relevant *to a Question in a Context* (L769–814; KOS-CT-08). Context is not optional metadata; 5W2H is a lens, not an entity (L818–853).
11. **Correlation ≠ causation** (L1296–1392; KOS-CT-07). It calls for typed inferences. A causal ClaimType adds assessment requirements, but "how strict … is a policy question, not a kernel decision" (L1390).
12. **Contradiction is information** (L1754–1794; KOS-CT-10). Conflicting evidence gives a state of "contested", not "invalid". The proposed status set is Proposed, Supported, Contested, Refuted, Accepted, Superseded.
13. **Boundary rules:**
    - Knowledge ≠ Decision: "a decision uses knowledge; it does not become knowledge" (L1023–1048);
    - authorship ≠ authority, from RACI (L1080–1124);
    - a fallacy or bias is a defect in the reasoning or the inquiry, not in the claim, and does not falsify the conclusion (L1128–1227).
14. **Sufficiency and stop condition** (L1470–1546). One must avoid both premature judgement and paralysis. InquiryCompletionCriterion replaces the agent's own "I have enough".
15. **Lenses inspect domain objects; they do not redefine them** (L1890–1916). Assessment is the generic mechanism to which lenses apply (L1856–1886). The meta-distinction is Domain Truth ≠ Methodology ≠ Heuristic ≠ Implementation Preference (L1995–2007). Methodology items such as 3–7 grouping, power poses and 80/20 are rejected (L1974–1993).
16. **Definition (§47, L2146–2150):** "KnowledgeOS is not a knowledge repository and not a reasoning engine … an epistemic substrate that preserves the objects and relationships …". It is labelled "Kernel Candidate v0.2", not frozen (L2152).

Problem stays outside the kernel. The source's reason is "Not all knowledge work begins with a problem" (L898–936).

Contradictions and changes inside the source [I]:
- **Kernel membership changes across §20, §33, §37, §43 and §46.**
  - §33 kernel: Observation, Evidence, Question, Hypothesis, Argument, Inference, Claim, Assessment, Provenance (L1442–1453).
  - §37 kernel: Observation is dropped, and Argument and Inference also appear in the Reasoning Context (L1631–1666). Two contexts own the same terms, which gives an ownership homonym.
  - §43 relations use Inquiry and Test (L1961–1965), although §37 places both in the Inquiry Context, not the kernel.
- **Hypothesis lifecycle** (L199–208): Rejected sits under Supported, so a hypothesis apparently cannot be rejected without first being supported. This is a source defect if taken literally.
- **Grounding relation.** "Evidence grounds Argument" (L1955) differs from S0403's Grounding, Evidence → Claim (S0403 L1087–1095).
- **Status vocabulary** differs from S0403 (see the table below).
- **The source's own hedging.** KOS-CT-01 says "should … where inquiry is being performed" (L2017), and causal strictness is left to policy. The invariants are modal and graded, not absolute.
- **What it supersedes.** It claims to supersede the "previous model" (L19–27, L1619), whose Observation → Evidence → Claim → Assessment flow matches S0403's.

## S0405: integration of philosophical lenses (Chinese traditions, Tarka-Nyāya, the contemporary epistemology framework) (329 lines)

**Depth: full.** The file is short and gives theory: questions, distinctions and falsification targets.

1. **Self-declared scope:** "does NOT design the Kernel. It produces QUESTIONS, OBSERVATIONS, DISTINCTIONS, and FALSIFICATION TARGETS" (L11). The closing line says these are questions about the kernel's assumptions on the nature of knowledge, "not … missing capabilities" (L330).
2. **Tarka definition tests** (L41, L101): avyāpti (too narrow), ativyāpti (too wide) and asambhava (cannot apply). Proposed as tests of the kernel boundary definition; a boundary is defined partly by what it excludes (L123).
3. **Vyāpti tested both ways, anvaya and vyatireka**, for every claimed invariant (L45, L103, L322). A conclusion must not exceed its premises (L57, L107). Record an argument that changes shape during a debate (L109).
4. **Absence is typed and needs a counter-correlate (pratiyogi)** (L49, L59, L105, L250). The source's four types are absolute, prior, subsequent, and absence at a locus. It is applied to "retraction does not exist as a Kernel state", a premise quoted from an earlier debate this file does not contain.
5. **Doubt ≠ contradiction ≠ error ≠ ambiguity** (L53): the kernel should not merge them into one state. Representation ≠ truth (L51, L324).
6. **Contradiction is not necessarily error** (L25, L117, L182, L304), drawn from the Daoist perspectivalist text. Logical inconsistency is distinguished from perspectival difference.
7. **Context is constitutive, not external metadata** (L29, L95, L135, L242). The same claim can be true in one context and false in another.
8. **Identity is relational; continuity through transformation** (L21, L35, L89–91, L129, L226–228). The open question is the threshold for "no longer the same unit".
9. **Justification is practical (Mohist)** (L27, L97, L131, L236–238). Authority is relational, not a property of a source (L33, L234, L318).
10. **Contemporary epistemology items** (L63–81):
    - justification ≠ knowledge (Gettier);
    - several basic sources;
    - direct vs inferential knowledge;
    - prima facie justification with undermining and overriding defeaters;
    - knowledge without certainty;
    - internalism vs externalism ("the Kernel must decide where it stands", L73);
    - memory preserves knowledge but is generative for justification (L75);
    - testimony transmits knowledge, but testimonial justification can arise independently (L77);
    - coherence is insufficient (L79).
11. **Withdrawal ≠ absence; retraction as process vs event** (L37, L119, L192, L248, L310). "No longer exists" is distinguished from "no longer assertable" (L119).
12. **Tarka vs the anti-reasoner** (L155–170). "Tarka is an independent falsification lens, not an authority. It does not decide what goes inside" (L170). (device)
13. **Separation of grounds** (L254–290): historically grounded observation / philosophical interpretation / architectural inference / speculation.
14. **Explicit non-influence list** (L141–151), including ritual and the Mohist effort for impartiality. Part 8 lists what the Chinese traditions do not answer: formal modelling, time, persistence (L198–218).
15. **Challenges to DDD's assumptions** (L174–194): stable boundaries, identity in aggregates, stable names, contradiction as error, retraction as deletion.

Defects, contradictions and changes [I]:
- **Modal escalation.** Part 1 says "may need" (L29, L27). Part 4 says "must treat context as internal" and "Knowledge claims are justified by their consequences" (L131, L135). This turns an interpretation into a requirement, against the document's own L11 and Part 10.
- **Impartiality.** It is excluded from influence (L147) yet returns as final question 15 (L328).
- **Time.** Part 8 says the Chinese traditions give "no model of time" (L216), while observations 3 and 9 draw a claim about continuous change from them. Mild tension.
- **Duplication.** Part 2's questions recur almost word for word in Part 9 (1↔1, 2↔2, 4↔7, 8↔10). Part 1 is headed "10 Strongest Observations" but lists 30 (L15–81). Source defects.
- **Dangling references.** Part 6 cites attacks "T1–T10" and the "anti-reasoner", which are not defined in this file.
- **The DDD premises in Part 7 are asserted without support** (for example "DDD treats contradiction as an error"). Possible straw man.
- **Abhāva typology.** The source lists "absence at a particular locus" as a fourth type. The common Nyāya typology has mutual absence (anyonyābhāva) as the fourth. A possible source defect; this is my own recall, not checked against a text.

---

## Cross-source table

| Topic | S0403 | S0404 | S0405 | Relation [I] |
|---|---|---|---|---|
| Central object | KnowledgeClaim (L69) | Question added before Claim (L15, L1928) | knowledge as capacity, not possession (L121, L316) | S0405 challenges the possession model both others assume |
| Contradiction | contradiction edge; status Challenged/Defeated (L415, L1184) | "contested" state, contradiction is information (L1775) | perspectival difference vs logical inconsistency (L25) | progressively weaker "error" reading; S0405 adds a distinction neither earlier source makes |
| Status vocabulary | Proposed, Supported, Assessed, Accepted, Challenged, Defeated, Superseded, Reinstated (L1179–1188) | Proposed, Supported, Contested, Refuted, Accepted, Superseded (L1781–1788) | doubt ≠ contradiction ≠ error ≠ ambiguity (L53) | inconsistent enums; S0403 says do not freeze (L1202) |
| Context | cross-cutting (L1048) | not optional metadata; relevance relative to a question and context (L777, L818) | constitutive, internal (L29, L135) | convergent, strengthening; S0405's "must" exceeds its own scope |
| Coherence | ≠ truth (KOS-EPI-05) | not addressed directly | insufficient for justification (L79) | shared origin with S0403's book content (both read the outside literature) |
| Process / justification | process reliability is separate from grounding (L468–510) | Test ≠ Verification (L554) | internalism vs externalism undecided (L73); practical justification (L27) | S0403 leans externalist for assurance; S0405 says the kernel "must decide": open fork |
| Retraction / time | supersession, history retained (L571–582) | Revision, KOS-CT-12 (L2059) | retraction as process; typed absence (L248, L250) | S0405 questions discrete-state models used by both earlier sources |
| Decision / authority | governance outside the kernel (L1292) | Knowledge ≠ Decision; author ≠ authority (L1023, L1106) | authority relational (L234) | consistent |
| Scalar confidence | excluded (L1318) | excluded (L664) | certainty to be "calibrated carefully" (L71) | consistent |
| Kernel list | 7 concepts + cross-cutting (L1022–1051) | v0.2: Question, Hypothesis, Evidence, Claim, Argument, Inference, Assessment, Provenance (L1631–1642) | refuses to design (L11) | S0404 drops Grounding, Lineage, Source and Derivation from its kernel list without saying so; S0404 §46 restates them as "from the epistemology lens" (L2071–2079) |

## Lineage note [I]

- **S0403 and S0404 share one origin.** They share a voice and a structure: numbered sections with "DDD implication", invariant series named KOS-EPI and KOS-CT, and a "what I would not import" section. S0404 calls S0403's book "the previous book" / "the first book" (L1922, L2138) and labels its result "Kernel Candidate v0.2". Their agreements (no scalar confidence, Knowledge ≠ Decision, explicit transitions) count as one line of support, not two.
- **The outside literature does not count as independent confirmation either.** Each source reports what its book says. Where it repeats the book's argument (for example coherence ≠ truth), S0403 and S0405 rely on the same outside literature.
- **Earlier work is cited but absent.** S0403 cites an earlier extraction from the contemporary-epistemology framework and from a testimony-focused author (L1111, L1339). S0405 contains the former lens and refers to an earlier debate (anti-reasoner, T1–T10, "retraction does not exist as a Kernel state"). These point to earlier corpus sources I did not open (blind).
- **S0405's provenance.** Its style differs (Parts, executive summary, falsification framing). Its timestamp is one minute after S0404, which points to a separately produced document added to the folder, not a continuation of the S0403/S0404 conversation. That is inference only.
- **Over time** (00:04 → 00:10 → 00:11): the sequence moves from an object model (S0403) to a process/inquiry model (S0404) to questioning both models' assumptions (S0405).

## Limits

- I did not check the outside books, so every claim of the form "the book says" is reported, not verified.
- Role tags were not applied (see the note at the top).

## Files opened

1. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C112-S0403-S0405/BRIEF-W-STEP1.md
2. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md
3. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md
4. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv (header line plus a fixed-string grep for the three paths only)
5. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-000400-shieber-external-epistemic-lens-knowledge-is-not-one-thing.md (Read, L1–700 and L700–1392)
6. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-001005-critical-thinking-source-inquiry-and-question-primitive.md (Read, L1–720, L720–1439, L1440–2153)
7. /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-001108-knowledge-kernel-philosophical-lenses-integration-chinese-tarka-audi.md (Read, whole)

## Commands run

One Bash command:
- `head -1` on CORPUS-ALLOWED.tsv;
- `grep -F -e <path1> -e <path2> -e <path3>` on CORPUS-ALLOWED.tsv;
- `wc -l` on the three source files, each by full path.

No git commands, no globs, no recursive searches, no directory listings. No scratch files were written and nothing in the repository was changed. Nothing was sent to any outside service.

Independence: process independence only. I have not seen the Professor's draft for this window.
