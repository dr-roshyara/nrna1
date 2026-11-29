# Making EKS useful for PublicDigit development: analysis of the KnowledgeOS theory-extraction records

| Field | Value |
|---|---|
| **Status** | **ANALYSIS · NOT A DECISION.** Written at the Principal's request (2026-11-29): "read documents in `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/` and analyse the architecture and find how we can make eks useful for publicdigit development". Read-only towards that workspace (it has its own write boundary) |
| **Inputs** | the consolidated research records R0042, R0066, R0081, R0098, R0186, R0187, R0188, R0191, R0200 (R0188 and R0191 read in full by the author; the rest through a read-only digest). **Their own status:** "Verification is not acceptance"; only R0098 has a Principal disposition (accepted as a research record, D-16) |
| **Combined with** | this session's measured evidence: EKS-76 (operational gaps), EKS-100 (baseline), EKS-101 (LCOM4 study), EKS-102 (EKS–AI communication) |
| **Labels** | [V] verified (source named) · [I] inference · [H] hypothesis · [R] recommendation |
| **Placement** | EKS proposal convention; `doc-placement` exit 2 |

## 1. The answer in brief

**[I]** EKS is useful where it is **operating**, and nearly everything that operates is in the **KnowledgeOS research lane**, not in PublicDigit product work:
- **Operating, in the KnowledgeOS lane:**
  - the workflow-state engine;
  - 144 grants, each citing a human act;
  - the placement resolver;
  - the verification vocabulary.
- **Operating, in PublicDigit:**
  - the risk classifier;
  - the test-presence observer;
  - the Membership-only briefing.

**[V] The errors PublicDigit actually suffers** are cited decisions applied wrongly, and decisions in tension with each other (EKS-102: S4-1/D-405, S4-2/D-388 vs D-439). **The independent review catches them after implementation** (EKS-100 baseline: 4 confirmed contradictions, all caught by review, none at planning).

**[R] So the most useful thing EKS can do for PublicDigit is not to store or retrieve more knowledge.** It is to **strengthen the two moments where PublicDigit's errors are made and caught**, planning and review, with deterministic, provenance-carrying evidence that **records and never decides**. Three candidate steps (§6), in order of evidence. Nothing else should be built until those show value under EKS-100.

## 2. The architecture the records describe

| Component | What it is | Reality [V, from the records] |
|---|---|---|
| **Workflow-state engine** (`.claude/scripts/workflow-state.php`) | append-only transition log folded into state; START needs a handoff **and** a recorded human act; closure only by governance; refuses at the write path, prevents nothing | **operating** in the KnowledgeOS lane (R0098, R0186, R0187). EKS-76: **0 executions in product work** |
| **Grant / authority record** | Governance-only writer; every grant cites a human act | **operating:** 144/144 grants cite a human act (R0188, measured 2026-11-29) |
| **Doc placement resolver** | classification → location; PENDING = exit 2 | **operating** for roots; per-document classification not enforced (R0042) |
| **Knowledge portal** | single entry point | exists (R0066) |
| **Observation runtime** (`scripts/observations/`) | ChangeSet → runtime → collectors → recommendation → presentation | **implemented**. Only test presence runs continuously; the learning loop ran **once** (2026-08-04) (R0191) |
| **Verification vocabulary** (`Verdict.php`) | only 4 of 7 verdicts can be emitted mechanically; the others are reserved for human acts | **in code** (R0188) |
| **C4 components** (Session Manager, Knowledge Manager, Review Engine, Drafting Studio, Workbenches, …) | the proposed platform | **designed only:** no code under these names (R0081, R0188) |
| **Kernel** (governed work + lifecycle + authority + ownership/handoff) | the extraction candidate | **hypothesis.** Grade-A parts exist, but nothing is extraction-ready (R0187). Must be found **by convergence** with PKS, not extracted from EKS alone (R0191) |
| **Evidence chain** (observation → evidence → assessment → verdict → decision) | once claimed as the kernel core | **unsupported** (R0187) |
| **Fact-model measurement** (L3 → L5, LCOM4) | language-neutral metric | designed and partly implemented. EKS-101: three pipelines, none delivered to agents |

**[V] The laws the records establish (candidate theory, unratified):**
1. **The mechanism records authority; it does not grant it** (R0188: 144/144; `Verdict.php`).
2. **Implemented is not operating:** grade existence, execution, frequency, effectiveness and reuse separately (R0191).
3. **Measurement is not recommendation:** metric → observation → rule → recommendation are separate steps (R0191).
4. **Agent infrastructure consumes knowledge; it does not own it** (R0191, R0066), and directory placement establishes no ownership (R0042).
5. **A kernel is found by convergence across systems, not by extraction from one;** PKS has never been reconstructed in its own terms (R0191).
6. **No aggregate score may compensate for a broken invariant** (R0200).
7. **Strong in provenance, weak in time:** 2 of 274 transitions are dated; grants have no validity period (R0188).

## 3. Where this meets PublicDigit (combined evidence)

| PublicDigit engineering moment | What happens today [V] | EKS's contribution today |
|---|---|---|
| **Plan** | risk tier via the classifier (used 6 times in the window; recorded in every plan since the instruction); briefing only for Membership; knowledge gathered by **discovery subagents** (5 subagents, 141 calls) and grep | classifier: **useful**. Briefing: narrow (EKS-102) |
| **Decision** | the Principal's acts are rows in the product decision record (D-1 … D-444+), **in Git**, with no status column; amendments live in prose (78 rows with amend/supersede wording) | none: EKS does not read the decision record beyond 16 package items |
| **Implement** | TDD; edit-time reminders; the commit hook runs test presence (operating) and LCOM4 (computed, not delivered) | test presence: **operating**. LCOM4: **not usable** (EKS-74, EKS-101) |
| **Review** | an independent review subagent per slice; **it catches every confirmed contradiction of a decision** (EKS-100 baseline; S-4, GB-4) | **none.** The review gets no EKS support |
| **Accept** | Principal row "ACCEPTED for development and test" | none (correctly: acceptance is a human act) |

**[I] The gap in one line:** EKS's operating governance machinery serves the *research lane*. PublicDigit's governance runs through **plans + decision rows + independent review**, which EKS neither reads nor supports, except at the plan's first line.

## 4. What the research warns against (applied to PublicDigit)
- **Do not import the KnowledgeOS workflow engine into product work by decree.** It is one system's mechanism (R0191, law 5). PublicDigit's plan → decision row → review → acceptance flow has never been reconstructed in its own terms. Doing so is the convergence test R0191 says is missing.
- **Do not build the C4 platform components.** They are designed, not evidenced (R0081, R0188). Building them now would repeat "governance is ahead of software" (R0186).
- **Do not deliver scores as verdicts.** LCOM4 is an observation (EKS-101 §K; R0200 law 6).
- **Do not let a mechanism decide.** Retrieval may show what a decision says and which rows cite it; it must not judge whether code complies (law 1; EKS-102 C-3).
- **Do not claim "operating" from "implemented"** (law 2). The learning loop is the warning example.

## 5. Structural defects the records found that touch PublicDigit
| Defect | Effect on PublicDigit | Source |
|---|---|---|
| Platform mechanisms (workflow engine, session bootstrap) and project state (`.claude/CONTEXT.md`) live in **one agent's harness** | another agent (Codex) depends on Claude's directory; project state is agent memory | R0066, R0098, R0187 |
| **Governance records outside Git** (`.claude/runtime/` ignored) | the strongest governance evidence has no history or review; PublicDigit's decision record, by contrast, *is* in Git | R0188 |
| Rules hold **by refusal and discipline, not construction** | "mandatory" means instructed plus useful, not enforced; consistent with A′ being L1 | R0042, R0098 |
| The authority top is unadopted (ES-005, Standards Index PROPOSED; Decision Model DRAFT) | agents cite proposed documents as if governing | R0042, R0066 |
| Decision rows have no structured status or supersession | the D-388/D-439 conflict class; agents read amended rows without knowing | EKS-102 §5; S2 G-2 |

## 6. Recommended steps, ordered by evidence (each needs the Principal's authority; none is started)

### Step 1 [R]: support the review with the verbatim text of what the plan cites (smallest, best evidenced)
- **Problem [V]:** the confirmed errors were **cited decisions paraphrased lossily or applied in tension with another decision** (S4-1, S4-2). Review caught them **after** implementation.
- **Capability:**
  - given a plan (or a review commission), extract the decision ids it **cites**;
  - deliver each row **verbatim** with `file:line@commit`, the record's header status, and **the later rows that cite it**, showing their amend/supersede wording, **not interpreted**.
  - The reviewer, and the planning agent, then compare the plan's paraphrase with the source.
- **Why this one:**
  - it targets failure categories **4 and 5** (application, conflict) through the review that already catches them;
  - it needs **no package and no curation**;
  - it is deterministic and **records, never decides** (law 1);
  - it is product-independent (EKS reads a product-designated record path, R-101).
- **What it is not:**
  - not general retrieval (EKS-102 B): it is limited to ids **the plan already cites**;
  - not adjudication;
  - not a gate.
- **Evidence test:** EKS-100 rows. Do confirmed contradictions start to be caught at **planning** rather than at review (E-8, E-9)?
- **Shape:** Python EKS, test-first; one CLI command; no hook and no CLAUDE.md change at first (the reviewer is commissioned to use it).

### Step 2 [R]: deliver measurements as observations at review (after EKS-101 is decided)
- **Measurement:** LCOM4 per D-S3-4 (O-4): computed at the slice's commit for the changed classes, stamped with the contract version, collector and commit.
- **Delivered as:** "observation, never verdict"; no threshold; the cluster evidence once pipeline C conforms.
- **Also:** the test-presence result already exists and can be shown alongside.
- **Gives:** the Principal's LCOM4 gap closed **where a human judges it** (EKS-86, with EKS-84).

### Step 3 [R]: reconstruct PublicDigit's engineering governance in its own terms (research, not build)
- **What:** the plan → decision row → review → acceptance flow, measured like R0188 measured grants: counts, dates, who acts, what is recorded, what is in Git.
- **Gives:**
  - R0191's missing convergence evidence (does the KnowledgeOS work-item lifecycle converge with PublicDigit's real flow?);
  - the honest basis for any future "mandatory" step.
- **Bounded:** read-only; an EKS-100-adjacent analysis.

### Not recommended now
More packages; MCP or API; the C4 components; the kernel extraction; moving the workflow engine into product work; enforcement (L2/L3); any score-based gate.

### Already in flight (unchanged by this analysis)
- EKS-100: observation.
- EKS-101: decision pending; the LV fixes.
- The context-map proposal: after EKS-100.
- EKS-99: held.

## 7. How this answers "make EKS mandatory for software development"
- **[V]** The records show that EKS rules hold **by refusal and discipline, not by construction** (R0042, R0098).
- **[V]** Our evidence shows that an instruction is **followed when it returns a useful answer**:
  - the classifier was used every time;
  - the Membership briefing was cited;
  - dead-end briefings became ritual.
- **[I] Therefore "mandatory" should be earned in this order:**
  1. a step that returns something the agent or reviewer **needs** (Step 1);
  2. an L1 instruction to use it (a CLAUDE.md line, separate approval);
  3. EKS-100 evidence that it helps;
  4. only then any L2 check (EKS-62 … 64, blocked today).

  Making a step mandatory before it is useful produces compliance records, not better software.

## 8. Limits
- The research records are **unratified** (verification ≠ acceptance). Their laws are used here as candidate theory.
- Seven of the nine records were read through a digest.
- The PublicDigit evidence covers about 12 tasks (EKS-100 baseline and transition) and one product session (EKS-102).
- Step 1's benefit is a **hypothesis** until EKS-100 rows test it.

## Sources
- The workspace `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/`: `README.md`, `Rules.md` (Rule 16), `index/research-index.md`, `index/decisions.md`, and `research/R0042 … R0200/*.md`.
- `docs/eks/architecture/brainstorming/`:
  - `20261127-1610-eks-operational-gap-investigation.md` (EKS-76)
  - `20261128-1300-eks-ai-communication-investigation.md` (EKS-102)
  - `20261128-1900-eks-d-s3-4-canonical-lcom4-decision-proposal.md` (EKS-101)
- `docs/eks/evaluation/20261128-eks-impact-observation.md` (EKS-100).
