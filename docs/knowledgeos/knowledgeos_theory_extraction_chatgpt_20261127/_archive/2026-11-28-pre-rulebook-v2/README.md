# KnowledgeOS — Assisted Intellectual Reading, Theory Development and Strategic DDD Discovery workspace

| Field | Value |
|---|---|
| Status | **Set up 2026-11-28; strategic DDD discovery added the same day** (the Principal: "udpate the proposal first"). **A trial, not an adopted method.** The protocol, the roles and the discovery rules stay **PROPOSED** until the Principal adopts them in their own words (see `workspace_status.md`) |
| Location | `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/` (the Principal, 2026-11-28; renamed by the Principal the same day from `knowlegeos_theory_manual_extraction_20261127/`) |
| Write boundary | The Principal (verbatim): "You can only write inside this folder and make subfolders also". Nothing outside this folder is written from this workspace |

## Objective

**Problem-driven software development, with strategic DDD, theory and assisted intellectual exploration** (2026-11-28, the adviser's framing, accepted by the Principal). **Success is working software that solves a real problem.** Reading, theory, discovery records and documentation matter only insofar as they improve understanding, decisions and the solution.

How the work serves that:
1. **Extract the problem, the theory and the architecture from the KnowledgeOS corpus** (the Principal's main aim). For the product, the corpus is discovery evidence, not "a book" (`00_workspace_management/REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`).
2. **Apply and examine that knowledge in strategic DDD discovery,** using evidence from the domain itself.
3. **Read outside literature when a discovery question needs it,** and only as deep as necessary.

The documents here are the memory of that work, not its purpose. Neither reading volume nor document count measures success.

## Scope and boundaries

**This is a personal workspace.** It does **not** modify:
- the **manual-theory lane**, `docs/knowledgeos/knowlegeos_manual_theory_20261018/` (`MT/`): Rulebook v1.4, its book, its concept register and its records;
- the **S-Series** lane, `docs/knowledgeos/chronological-read/`;
- **F-Series** material;
- any other KnowledgeOS governance;
- any product's governed records, PublicDigit's included (ADRs, decision log, context maps, the Operating Loop).

**Conditions for reading** (proposed in `00_workspace_management/ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md`, D1–D4):
1. **Corpus access** (decided 2026-11-28, "approved as written", design §D5):
   - only files on `00_workspace_management/CORPUS-ALLOWED.tsv`, whose disk sha256 matches the list (drifted files wait for a ruling);
   - nothing sealed, held out, quarantined or in `MT/00-access/`;
   - corpus text goes to ChatGPT **in batches only, with provenance, and no onward sharing**;
   - `MT/`'s book, register and file summaries are never given to the reader (independent replication, never merged).
2. **No silent route into the book.** Nothing from here enters the lane's book except as an Ext row, a PT entry or a theory turn, carried in by the lane's own roles under that route's label. From here a finding can only be **proposed**. A record here is never evidence in the book.
3. **No lane text to outside services.** Lane book, register or corpus text is not given to an outside model such as ChatGPT without the Principal's decision.

The conditions for discovery are in "Strategic DDD discovery" below.

## Activities, kept apart

| Activity | Question it answers | Folder (created on first use) |
|---|---|---|
| Source | what was read | `01_sources/` |
| Reading analysis | what this source says, and what we make of it | `02_reading_analyses/` |
| Discussion | what we challenged and concluded together | `03_intellectual_discussions/` |
| Derived insight | what we may have derived or hypothesised | `04_derived_insights/` |
| Synthesis | what emerges across sources | `05_intellectual_synthesis/` |
| Theory development | what we can formulate, refine or defend theoretically | `06_theory_development/` |
| Manuscript | how mature knowledge is written up | `07_manuscripts/` |
| **Strategic DDD discovery** | **what this knowledge helps us discover, examine or model in a particular domain** | `08_ddd_strategic_discovery/` |

Also:
- `00_workspace_management/`: scope, decisions, assessments;
- `09_reference_material/`: bibliography, terminology;
- `10_archived/`: superseded, rejected and retired material.

**Folders are created when their first file is written.** Git does not track empty folders, so creating them in advance would leave nothing in version control.

**One home per kind of thing:**
- a derivation, proposition or hypothesis lives in `04_derived_insights/` while it is unaccepted;
- `06_theory_development/` holds only what the Principal has accepted for further development, linked back to its `04` file by ID;
- in discovery, a case holds its own drafts, `strategic_artifacts/` holds only accepted artifacts, and `discovery_synthesis/` holds only what spans more than one case.

### How the activities relate

```
 Source reading ──► Discussion ──► Derived insights ──► Theory development
        ▲                                  ▲                   │
        │                                  │                   ▼ informs (never evidence)
        └──── further questions ◄──────────┴──── Strategic DDD discovery
                                                       │  ▲
                                                       ▼  │
                                         Domain evidence and validation
                                                       │
                                                       ▼
                                              Strategic DDD findings
```

The relationship is **iterative, not a pipeline**. Discovery can expose problems that send the work back to theory, derivation or reading. A theoretical idea never becomes a domain model, bounded context, ubiquitous language or architecture decision on its own.

## Strategic DDD discovery (PROPOSED)

`08_ddd_strategic_discovery/` (its subfolders are also created on first use):

| Subfolder | Holds |
|---|---|
| `discovery_methodology/` | working notes on how this workspace runs discovery, **citing existing methods**. Never a competing methodology (D3 below) |
| `discovery_sessions/` | one record per session (`DS…`): objective, questions, evidence examined, sources of knowledge, findings, hypotheses, disagreements, open questions, next steps |
| `discovery_cases/` | one folder per domain or initiative (`CASE…`). Suggested documents, written **only when the case needs them**: context, stakeholders and actors, business goals, value streams, domain hypotheses, findings, domain classification, open questions |
| `strategic_artifacts/` | accepted strategic artifacts (`SA…`), each linked back to its case. Examples: domain overview, subdomain classification, capability landscape, bounded-context candidates, context-map hypotheses, strategic risks |
| `discovery_synthesis/` | patterns and questions across cases |
| `theory_to_discovery_traceability/` | traceability records (`TR…`) connecting readings and theory to discovery |

**Discovery boundary** (proposed in `00_workspace_management/ASSESSMENT-OF-DDD-STRATEGIC-DISCOVERY-EXTENSION-20261128.md`):
1. **Theory is not evidence.** Theoretical relevance never counts as business evidence. A core-domain candidate, for example, comes from examining the actual business, not from a book.
2. **Separate dimensions, never mixed** (revised 2026-11-28, `00_workspace_management/REVIEW-OF-WORKSPACE-VERIFICATION-SENIOR-DDD-ARCHITECT-20261128.md` D1):

   | Dimension | Values | Applies to | Set by |
   |---|---|---|---|
   | Kind of statement | evidence · observation · interpretation · hypothesis · question | every discovery statement | the author, checked in discussion |
   | Evidential status | unexamined · supported · contradicted · inconclusive | hypotheses | the examination, with the evidence cited |
   | Record status | Confirmed · Proposed · Unresolved · Unverified | every saved record | Confirmed only on the Principal's own words |

   Approval is a governance fact; evidential status is an epistemic fact. **The Principal's acceptance never changes a hypothesis's evidential status.**
3. **Every traceability record states its kind of link,** and records what the link produced, with that result's evidential status, separately:

   | Kind of link | Meaning |
   |---|---|
   | Source influence | a reading shaped how we approach discovery |
   | Analytical application | a theoretical idea was applied to examine a domain |
   | Discovery hypothesis | the application produced a hypothesis that needs domain evidence |

4. **"Validated finding" is a combination, not a value:** a hypothesis whose evidential status is **supported**, with the evidence cited, in a record whose status is **Confirmed**.
5. **Nothing here is an architecture decision.** For a domain governed in this repository, a validated finding is still only a proposal to that domain's governance (ADR, decision log, ARB). **The outcome is held by pointer, not as a status here.** The record carries `Proposed to: <governed record path or ID>`, and that record's state is authoritative.
6. **Point to governed records; never copy them (ES-005.4).** A case about a domain governed in this repository (PublicDigit, KnowledgeOS) cites that domain's records for what is already decided. It holds only new hypotheses and findings, and never restates or overrides a governed decision.
7. **No personal data.** No member, voter or other personal data enters this workspace or goes to an outside service.

## IDs

IDs are stable: when a title changes, the ID stays. They are chosen so that they cannot be confused with the lane's IDs (`S0001`, `CON-0001`, `D-nn`, `R3`).

| Artifact | ID | Example |
|---|---|---|
| Source (outside works) | `SRC001` | `01_sources/SRC001-author-short-title.md` |
| Reading analysis | `RA001` | `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md` |
| Discussion | `DSC001` | `03_intellectual_discussions/DSC001-short-title.md` |
| Derivation | `DER001` | `04_derived_insights/derivations/DER001_short-title.md` |
| Proposition | `PROP001` | `04_derived_insights/propositions/PROP001_short-title.md` |
| Hypothesis | `HYP001` | `04_derived_insights/hypotheses/HYP001_short-title.md` |
| Concept | `CPT001` | `06_theory_development/concepts/CPT001_short-title.md` |
| Manuscript | `MS001` | `07_manuscripts/…/MS001_short-title.md` |
| Discovery session | `DS001` | `08_ddd_strategic_discovery/discovery_sessions/DS001_short-title.md` |
| Discovery case | `CASE001` | `08_ddd_strategic_discovery/discovery_cases/CASE001-domain/` (a folder, because a case has companion files; each file inside starts with `CASE001-`) |
| Strategic artifact | `SA001` | `08_ddd_strategic_discovery/strategic_artifacts/SA001_short-title.md` |
| Corpus extraction item | `X-S0001-01` | inside `02_reading_analyses/corpus/BATCHnnn-reply.md`; it keeps the corpus `source_id`, the same source with one ID |
| Extraction batch | `BATCH001` | `batches/BATCH001.md` (generated, not committed) and a row in `02_reading_analyses/corpus/extraction_ledger.jsonl` |
| Traceability record | `TR001` | `08_ddd_strategic_discovery/theory_to_discovery_traceability/TR001_short-title.md` |

**Filenames are unique and start with the ID:** `<ID>-<slug>.md` (hyphens). A folder is used only when a record has companion files, and then every file in it starts with the same ID. Corpus sources keep their corpus ID (`S0083`) and are never copied; documents cite them by ID, path and sha256.

How records link:
- reading analyses cite sources;
- discussions cite reading analyses;
- derivations cite their premises' records;
- manuscripts cite every contributing record;
- discovery records cite their evidence, and their traceability records cite the readings or theory involved.

## Roles (PROPOSED)

| Who | Responsibility |
|---|---|
| **The Principal** | Direction, source selection, judgment, acceptance. **Domain authority in discovery.** **The only authority here** |
| **ChatGPT** | Reading, analysis, discussion, derivation and synthesis with the Principal. Discovery partner and analyst: it formulates, challenges and documents hypotheses. Prepares record content |
| **Claude Code** | Keeps the files: writes, indexes, links, checks quotations, inspects evidence in files when asked, verifies changes. Before saving, it checks provenance and the boundaries, and reports disagreements in writing. It judges no intellectual or domain content unless the Principal asks |

| Activity | The Principal | ChatGPT | Claude Code |
|---|---|---|---|
| Select reading | lead | assist | — |
| Read and analyse source | challenge, contribute | lead | file processing only if needed |
| Derivation, theory | judge | lead reasoning | save and maintain when instructed |
| Discovery | domain authority, direction | partner, analyst | workspace support |
| Domain evidence | provide or give access | analyse, challenge | inspect files when asked |
| Discovery hypotheses | judge, validate | formulate, challenge, document | save approved artifacts |
| Synthesis, manuscripts | review, approve direction | lead | save, organise, verify |

**Only what is written in this folder is Confirmed.** A conclusion that exists only in a chat is at most Proposed or Unverified.

## Workflows

**Reading and theory**
1. The Principal selects a source; it is registered (`SRC…`).
2. The source is read and analysed (`RA…`).
3. Discussion follows. Conclusions are accepted, rejected or left open; a discussion record (`DSC…`) is kept where the discussion was substantive.
4. Derivations are written only where the reasoning earns them (`DER…`, `PROP…`, `HYP…`).
5. Synthesis files are updated only when something changes.
6. Material the Principal accepts moves into theory development (`06`, `CPT…`).

**Strategic DDD discovery**
1. The Principal opens a case for a domain (`CASE…`). For a domain governed in this repository, the case first lists the governed records it points to.
2. Sessions (`DS…`) examine evidence and record findings with their labels.
3. Where theory shaped the work, a traceability record (`TR…`) states which kind of link it is.
4. Hypotheses are tested against domain evidence. The Principal validates findings in their own words.
5. Accepted artifacts go to `strategic_artifacts/` (`SA…`). For governed domains, they are proposed to that domain's governance.

**Every save:** a provenance header (`READING_PROTOCOL.md` §6), then `reading_index.md` and `workspace_status.md` are updated.

Full reading rules: `READING_PROTOCOL.md`.

## Documents and references (adopted 2026-11-28)

The Principal accepted the adviser's convention. Its application is reviewed in `00_workspace_management/REVIEW-OF-REFERENCES-CONVENTION-20261128.md`.

1. **Every Markdown document ends with `## References`**, grouped as:
   - **Primary sources**: what the document analyses;
   - **Related documents**;
   - **Workspace records**.

   Machine files (`.tsv`, `.jsonl`, generated `batches/` packs) have no such section; documents reference them. Existing documents get the section when they are next created or updated.
2. **Format:**
   - a corpus source is `Sxxxx · repository path · sha256 prefix`;
   - an outside source is a full citation;
   - a workspace record is `ID · workspace-relative filename`.

   Add **who examined** a source when that differs from the document's author.
3. **Cite only what was examined.** A source that was not read is not cited. A partly read source says which lines were read.
4. **No duplicate index.** List only what the document uses.
5. **What References lists, by document type:**

   | Type | References lists |
   |---|---|
   | reading analysis | its sources, related documents, prior analyses |
   | discussion | the RA, DER, PROP records and sources discussed |
   | derivation, proposition, hypothesis | premise and evidence records, supporting and contradicting |
   | concept | originating sources, derivations, discussions |
   | discovery session or case | evidence files, related sessions and cases |
   | strategic artifact | supporting cases and evidence |
   | traceability record | both sides of the link |
   | synthesis | every record it uses |
   | manuscript | corpus references and outside bibliography |

## References

### Workspace records
- `READING_PROTOCOL.md` · `reading_index.md` · `workspace_status.md`
- `00_workspace_management/` assessments and reviews: `ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md`, `ASSESSMENT-OF-DIVISION-OF-RESPONSIBILITIES-20261128.md`, `ASSESSMENT-OF-DDD-STRATEGIC-DISCOVERY-EXTENSION-20261128.md`, `REVIEW-OF-WORKSPACE-VERIFICATION-SENIOR-DDD-ARCHITECT-20261128.md`, `REVIEW-OF-PROBLEM-DRIVEN-REFRAMING-SENIOR-DDD-ARCHITECT-20261128.md`, `REVIEW-OF-REFERENCES-CONVENTION-20261128.md`
- `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` · `00_workspace_management/CORPUS-ALLOWED.tsv`

### Related documents (governed; pointed to, never copied)
- `docs/knowledgeos/knowlegeos_manual_theory_20261018/` (the manual-theory lane, `MT/`) · `docs/knowledgeos/IMPLEMENTATION-TRACK-STATE.md` · `engineering/governance/ES-005-Repository.md` (ES-005.4)

